terraform {
  backend "s3" {
    
  }
}

resource "aws_vpc" "vpc_app_safe" {
  cidr_block = var.vpc_cidr
  enable_dns_support = true
  enable_dns_hostnames = true
  tags = {
    Name = "App-Safe-VPC"
  }
}

resource "aws_internet_gateway" "igw_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  tags = {
    Name = "App-Safe-IGW"
  }
}


resource "aws_subnet" "public_subnet1_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.public_subnet1_cidr
  availability_zone = "us-east-2a"
    tags = {
        Name = "App-Safe-Subnet1"
    }
}

resource "aws_subnet" "public_subnet2_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.public_subnet2_cidr
  availability_zone = "us-east-2b"
    tags = {
        Name = "App-Safe-Subnet2"
    }
}

resource "aws_subnet" "public_subnet3_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.public_subnet3_cidr
  availability_zone = "us-east-2c"
    tags = {
        Name = "App-Safe-Subnet3"
    }
}

resource "aws_subnet" "private_subnet1_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.private_subnet1_cidr
  availability_zone = "us-east-2a"
    tags = {
        Name = "App-Safe-Private-Subnet1"
    }
}

resource "aws_subnet" "private_subnet2_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.private_subnet2_cidr
  availability_zone = "us-east-2b"
    tags = {
        Name = "App-Safe-Private-Subnet2"
    }
}

resource "aws_subnet" "private_subnet3_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  cidr_block = var.private_subnet3_cidr
  availability_zone = "us-east-2c"
    tags = {
        Name = "App-Safe-Private-Subnet3"
    }
}

resource "aws_route_table" "rt_public_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  route {
    cidr_block = "0.0.0.0/0"
    gateway_id = aws_internet_gateway.igw_app_safe.id
  }
  tags = {
    Name = "App-Safe-RT"
  }
}

resource "aws_route_table_association" "rta_public_subnet1" {
  subnet_id = aws_subnet.public_subnet1_app_safe.id
  route_table_id = aws_route_table.rt_public_app_safe.id
}

resource "aws_route_table_association" "rta_public_subnet2" {
  subnet_id = aws_subnet.public_subnet2_app_safe.id
  route_table_id = aws_route_table.rt_public_app_safe.id
}

resource "aws_route_table_association" "rta_public_subnet3" {
  subnet_id = aws_subnet.public_subnet3_app_safe.id
  route_table_id = aws_route_table.rt_public_app_safe.id
}

resource "aws_eip" "nat_eip" {
  domain     = "vpc"
  depends_on = [aws_internet_gateway.igw_app_safe]

  tags = {
    Name = "App-Safe-NAT-EIP"
  }
}

resource "aws_nat_gateway" "nat_app_safe" {
  allocation_id = aws_eip.nat_eip.id
  subnet_id     = aws_subnet.public_subnet1_app_safe.id #Se ubica en subred pública

  tags = {
    Name = "App-Safe-NAT"
  }
}


resource "aws_route_table" "rt_private_app_safe" {
  vpc_id = aws_vpc.vpc_app_safe.id
  route {
    cidr_block = "0.0.0.0/0"
    nat_gateway_id = aws_nat_gateway.nat_app_safe.id
  }
  tags = {
    Name = "App-Safe-Private-RT"
  }
}

resource "aws_route_table_association" "rta_private_subnet1" {
  subnet_id      = aws_subnet.private_subnet1_app_safe.id
  route_table_id = aws_route_table.rt_private_app_safe.id
}

resource "aws_route_table_association" "rta_private_subnet2" {
  subnet_id      = aws_subnet.private_subnet2_app_safe.id
  route_table_id = aws_route_table.rt_private_app_safe.id
}

resource "aws_route_table_association" "rta_private_subnet3" {
  subnet_id      = aws_subnet.private_subnet3_app_safe.id
  route_table_id = aws_route_table.rt_private_app_safe.id
}