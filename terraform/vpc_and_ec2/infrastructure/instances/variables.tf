variable "key_name" {
  description = "Key name that remote state"
}

variable "bucket_name" {
  description = "Bucket name that remote state"

}

variable "region" {
  description = "Region that remote state"
}

variable "instance_type" {
  description = "The type of instance to create"
}

variable "key_pair_name" {
    description = "The name of the key pair to use for the instance"
}

variable "min_size" {
    description = "The minimum number of instances to launch in the Auto Scaling group"
}

variable "max_size" {
    description = "The maximum number of instances to launch in the Auto Scaling group"
}

variable "desired_capacity" {
    description = "The desired number of instances to launch in the Auto Scaling group"
}

variable "aws_region" {
  description = "The AWS region where the resources will be created"
}

variable "aws_account_id" {
  description = "The AWS account ID where the resources will be created"
}