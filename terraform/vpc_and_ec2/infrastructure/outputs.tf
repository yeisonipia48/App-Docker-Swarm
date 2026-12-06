output "vpc_id" {
  value = aws_vpc.vpc_app_safe.id
}

output "public_subnet1_id" {
  value = aws_subnet.public_subnet1_app_safe.id
}

output "public_subnet2_id" {
  value = aws_subnet.public_subnet2_app_safe.id
}

output "public_subnet3_id" {
  value = aws_subnet.public_subnet3_app_safe.id
}
output "private_subnet1_id" {
  value = aws_subnet.private_subnet1_app_safe.id
}
output "private_subnet2_id" {
  value = aws_subnet.private_subnet2_app_safe.id
}
output "private_subnet3_id" {
    value = aws_subnet.private_subnet3_app_safe.id
}
