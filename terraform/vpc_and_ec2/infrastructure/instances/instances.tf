terraform {
  backend "s3" {
    
  }
}

data "terraform_remote_state" "networking_configuration"{
    backend = "s3"
    config = {
        region = var.region
        key = var.key_name
        bucket = var.bucket_name
    }
 
}

data "aws_ami" "aws_ami"{
    most_recent = true
    owners = ["amazon"]

    filter {
      name   = "name"
      values = ["al2023-ami-2023.*-x86_64"]
    }
}


#Security Group para el ALB (Público)

resource "aws_security_group" "sg_elb"{
    name        = "App-Safe-ELB-SG"
    description = "Permitir trafico HTTP publico hacia el ALB"
    vpc_id      = data.terraform_remote_state.networking_configuration.outputs.vpc_id

    ingress {
        from_port   = 80
        to_port     = 80
        protocol    = "tcp"
        cidr_blocks = ["0.0.0.0/0"]
    }

    egress {
        from_port   = 0
        to_port     = 0
        protocol    = "-1"
        cidr_blocks = ["0.0.0.0/0"]
    }
}

# Security Group para los Nodos Swarm (Privados)
resource "aws_security_group" "sg_app_safe" {
    name        = "App-Safe-SG"
    description = "Reglas de trafico para Swarm y SSH"
    vpc_id      = data.terraform_remote_state.networking_configuration.outputs.vpc_id

    ingress {
        from_port   = 22
        to_port     = 22
        protocol    = "tcp"
        cidr_blocks = ["179.1.196.115/32"]
    }

    ingress {
        from_port   = 2377
        to_port     = 2377
        protocol    = "tcp"
        self=true
    }

    ingress {
        from_port   = 7946
        to_port     = 7946
        protocol    = "tcp"
        self=true
    }

    ingress {
        from_port   = 7946
        to_port     = 7946
        protocol    = "udp"
        self=true
    }

    ingress {
        from_port   = 4789
        to_port     = 4789
        protocol    = "udp"
        self=true
    }

    ingress {
        from_port   = 80
        to_port     = 80
        protocol    = "tcp"
        security_groups = [aws_security_group.sg_elb.id]
    }

    egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
    }
}

#balanceador de carga
resource "aws_lb" "app-sabe-alb" {
    name               = "App-Safe-ALB"
    internal           = false
    load_balancer_type = "application"
    security_groups    = [aws_security_group.sg_elb.id]
    subnets            = [
        data.terraform_remote_state.networking_configuration.outputs.public_subnet1_id,
        data.terraform_remote_state.networking_configuration.outputs.public_subnet2_id,
        data.terraform_remote_state.networking_configuration.outputs.public_subnet3_id
    ]
}

#grupo de destino del ALB
resource "aws_lb_target_group" "app-safe-tg" {
    name     = "App-Safe-TG"
    port     = 80
    protocol = "HTTP"
    vpc_id   = data.terraform_remote_state.networking_configuration.outputs.vpc_id
    target_type = "instance"
    ip_address_type = "ipv4"

    health_check {
        path                = "/"
        protocol            = "HTTP"
        matcher             = "200-399"
        interval            = 30
        timeout             = 5
        healthy_threshold   = 2
        unhealthy_threshold = 2
    }

    lifecycle {
    create_before_destroy = true
    }
}

# Listener HTTP para el ALB
resource "aws_lb_listener" "listener_app_safe" {
  load_balancer_arn = aws_lb.app-sabe-alb.arn
  port              = 80
  protocol          = "HTTP"

  default_action {
    type             = "forward"
    target_group_arn = aws_lb_target_group.app-safe-tg.arn
  }
}



resource "aws_s3_object" "stack_yaml" {
  bucket = var.bucket_name
  key    = "docker/stack.yaml"
  source = "${path.module}/stack.yaml"
  etag   = filemd5("${path.module}/stack.yaml")
}

resource "aws_s3_object" "deploy_script" {
  bucket = var.bucket_name
  key    = "docker/deploy.sh"
  source = "${path.module}/deploy.sh"
  etag   = filemd5("${path.module}/deploy.sh")
}

resource "aws_s3_object" "env_file" {
  bucket = var.bucket_name
  key    = "docker/.env"
  source = "${path.module}/.env"
  etag   = filemd5("${path.module}/.env")
}

# Rol de IAM para que las EC2 lean S3 y se conecten a SSM
resource "aws_iam_role" "ec2_role" {
  name = "App-Safe-EC2-Role"

  assume_role_policy = jsonencode({
    Version = "2012-10-17"
    Statement = [{
      Action    = "sts:AssumeRole"
      Effect    = "Allow"
      Principal = { Service = "ec2.amazonaws.com" }
    }]
  })
}

resource "aws_iam_role_policy_attachment" "ssm_policy" {
  role       = aws_iam_role.ec2_role.name
  policy_arn = "arn:aws:iam::aws:policy/AmazonSSMManagedInstanceCore"
}

resource "aws_iam_role_policy_attachment" "s3_readonly" {
  role       = aws_iam_role.ec2_role.name
  policy_arn = "arn:aws:iam::aws:policy/AmazonS3ReadOnlyAccess"
}

# Adjuntar permisos de lectura de ECR a las instancias EC2
resource "aws_iam_role_policy_attachment" "ecr_readonly" {
  role       = aws_iam_role.ec2_role.name
  policy_arn = "arn:aws:iam::aws:policy/AmazonEC2ContainerRegistryReadOnly"
}

resource "aws_iam_instance_profile" "ec2_profile" {
  name = "App-Safe-EC2-Profile"
  role = aws_iam_role.ec2_role.name
}


resource "aws_launch_template" "lt_swarm_nodes" {
  name_prefix   = "app-safe-swarm-lt-"
  image_id      = data.aws_ami.aws_ami.id
  instance_type = var.instance_type
  key_name      = var.key_pair_name

  iam_instance_profile {
    name = aws_iam_instance_profile.ec2_profile.name
  }
  network_interfaces {
    associate_public_ip_address = false
    security_groups             = [aws_security_group.sg_app_safe.id]
  }

  user_data = base64encode(<<-EOF
    #!/usr/bin/env bash
    set -e

    # Instalar Docker y AWS CLI
    dnf update -y
    dnf install -y docker aws-cli
    systemctl enable --now docker
    usermod -aG docker ec2-user

    # Configurar variables del entorno para AWS
    echo "AWS_REGION=${var.aws_region}" >> /etc/environment
    echo "AWS_ACCOUNT_ID=${var.aws_account_id}" >> /etc/environment
    export AWS_REGION="${var.aws_region}"
    export AWS_ACCOUNT_ID="${var.aws_account_id}"

    # Inicializar Swarm en la IP privada de la EC2
    int=$(ip route | grep default | awk '{print $5}')
    ip=$(ip addr show $int | grep 'inet ' | awk '{print $2}' | cut -d/ -f1 | head -n 1)
    docker swarm init --advertise-addr $ip || true

    # Descargar los archivos desde S3 a la EC2
    mkdir -p /home/ec2-user/app && cd /home/ec2-user/app
    aws s3 cp s3://${var.bucket_name}/docker/stack.yaml ./stack.yaml
    aws s3 cp s3://${var.bucket_name}/docker/deploy.sh ./deploy.sh
    aws s3 cp s3://${var.bucket_name}/docker/.env ./.env

    # Dar permisos y ejecutar el despliegue
    chmod +x ./deploy.sh
    ./deploy.sh
  EOF
  )

  tag_specifications {
    resource_type = "instance"
    tags = {
      Name = "App-Safe-Swarm-Node"
    }
  }
}

resource "aws_autoscaling_group" "asg_swarm_nodes" {
  name                = "app-safe-swarm-asg"
  min_size            = var.min_size
  max_size            = var.max_size
  desired_capacity    = var.desired_capacity
  health_check_type   = "EC2" #ELB para que tome las métricas del ALB
  force_delete        = true

  #Tiempo de gracia de 5 minutos (300s) para dar tiempo a que user_data levante Docker
  health_check_grace_period = 300
  
  target_group_arns = [aws_lb_target_group.app-safe-tg.arn]
  
  # Distribución del quórum entre las 3 subredes privadas
  vpc_zone_identifier = [
    data.terraform_remote_state.networking_configuration.outputs.private_subnet1_id,
    data.terraform_remote_state.networking_configuration.outputs.private_subnet2_id,
    data.terraform_remote_state.networking_configuration.outputs.private_subnet3_id
  ]

  launch_template {
    id      = aws_launch_template.lt_swarm_nodes.id
    version = "$Latest"
  }

  lifecycle {
    create_before_destroy = true
  }
}







