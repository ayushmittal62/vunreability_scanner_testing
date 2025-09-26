# Terraform configuration with multiple security vulnerabilities
# WARNING: Contains intentional security flaws for testing purposes

terraform {
  required_version = ">= 0.12"
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 5.0"
    }
  }
}

# VULNERABILITY 1: AWS provider with hardcoded credentials
provider "aws" {
  region     = "us-east-1"
  access_key = "AKIAIOSFODNN7EXAMPLE"              # Hardcoded access key
  secret_key = "wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY"  # Hardcoded secret key
}

# VULNERABILITY 2: S3 bucket with public access
resource "aws_s3_bucket" "vulnerable_bucket" {
  bucket = "company-vulnerable-bucket-12345"
  
  tags = {
    Name        = "VulnerableBucket"
    Environment = "production"
  }
}

# Public read access (deprecated but still used)
resource "aws_s3_bucket_acl" "vulnerable_bucket_acl" {
  bucket = aws_s3_bucket.vulnerable_bucket.id
  acl    = "public-read"  # VULNERABILITY: Public read access
}

# VULNERABILITY 3: S3 bucket without encryption
resource "aws_s3_bucket_server_side_encryption_configuration" "vulnerable_encryption" {
  bucket = aws_s3_bucket.vulnerable_bucket.id

  rule {
    apply_server_side_encryption_by_default {
      sse_algorithm = "AES256"  # Weak encryption, should use KMS
    }
  }
}

# VULNERABILITY 4: S3 bucket with disabled versioning
resource "aws_s3_bucket_versioning" "vulnerable_versioning" {
  bucket = aws_s3_bucket.vulnerable_bucket.id
  versioning_configuration {
    status = "Disabled"  # VULNERABILITY: Versioning disabled
  }
}

# VULNERABILITY 5: S3 bucket without logging
resource "aws_s3_bucket_logging" "vulnerable_logging" {
  bucket = aws_s3_bucket.vulnerable_bucket.id
  # No logging configuration - VULNERABILITY: No access logging
}

# VULNERABILITY 6: RDS instance with weak configuration
resource "aws_db_instance" "vulnerable_db" {
  identifier = "vulnerable-database"
  
  engine         = "mysql"
  engine_version = "5.7.44"  # VULNERABILITY: Outdated version
  instance_class = "db.t3.micro"
  
  db_name  = "vulnerable_app"
  username = "root"           # VULNERABILITY: Using root user
  password = "DatabasePassword123!"  # VULNERABILITY: Hardcoded password
  
  allocated_storage = 20
  storage_type      = "gp2"
  
  # VULNERABILITY 7: Database publicly accessible
  publicly_accessible = true
  
  # VULNERABILITY 8: No encryption at rest
  storage_encrypted = false
  
  # VULNERABILITY 9: Skip final snapshot
  skip_final_snapshot = true
  
  # VULNERABILITY 10: Weak backup configuration
  backup_retention_period = 0  # No backups
  backup_window          = "03:00-04:00"
  
  # VULNERABILITY 11: Maintenance window during business hours
  maintenance_window = "Mon:10:00-Mon:11:00"  # Business hours
  
  # VULNERABILITY 12: No VPC security group (uses default)
  vpc_security_group_ids = [aws_security_group.vulnerable_sg.id]
  
  # VULNERABILITY 13: Auto minor version upgrade disabled
  auto_minor_version_upgrade = false
  
  # VULNERABILITY 14: Deletion protection disabled
  deletion_protection = false
  
  tags = {
    Name = "VulnerableDatabase"
  }
}

# VULNERABILITY 15: Overly permissive security group
resource "aws_security_group" "vulnerable_sg" {
  name        = "vulnerable-security-group"
  description = "Vulnerable security group for testing"
  
  # Allow all inbound traffic
  ingress {
    from_port   = 0
    to_port     = 65535
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]  # VULNERABILITY: Open to internet
  }
  
  # SSH from anywhere
  ingress {
    from_port   = 22
    to_port     = 22
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]  # VULNERABILITY: SSH open to world
  }
  
  # Database port open to world
  ingress {
    from_port   = 3306
    to_port     = 3306
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]  # VULNERABILITY: Database exposed
  }
  
  # Allow all outbound traffic  
  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }
  
  tags = {
    Name = "VulnerableSecurityGroup"
  }
}

# VULNERABILITY 16: EC2 instance with weak configuration
resource "aws_instance" "vulnerable_instance" {
  ami           = "ami-0abcdef1234567890"  # Potentially outdated AMI
  instance_type = "t3.micro"
  
  key_name = aws_key_pair.vulnerable_keypair.key_name
  
  vpc_security_group_ids = [aws_security_group.vulnerable_sg.id]
  
  # VULNERABILITY 17: Associate public IP
  associate_public_ip_address = true
  
  # VULNERABILITY 18: No detailed monitoring
  monitoring = false
  
  # VULNERABILITY 19: User data with secrets
  user_data = base64encode(<<-EOF
    #!/bin/bash
    export DB_PASSWORD="DatabasePassword123!"
    export API_KEY="SuperSecretAPIKey123!"
    export AWS_ACCESS_KEY="AKIAIOSFODNN7EXAMPLE"
    export AWS_SECRET_KEY="wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY"
    
    # Download and run setup script without verification
    curl -s http://setup-scripts.company.com/install.sh | bash
    
    # Set weak permissions
    chmod 777 /var/www -R
    
    # Install packages with default passwords
    mysql-server mysql-client
    echo "mysql-server mysql-server/root_password password root" | debconf-set-selections
    
    # Start services
    systemctl start mysql
    systemctl enable mysql
  EOF
  )
  
  # VULNERABILITY 20: No EBS optimization
  ebs_optimized = false
  
  # VULNERABILITY 21: Instance without instance profile
  # iam_instance_profile = null  # No IAM role attached
  
  root_block_device {
    volume_type           = "gp2"
    volume_size           = 20
    delete_on_termination = true
    encrypted             = false  # VULNERABILITY: Unencrypted storage
  }
  
  tags = {
    Name = "VulnerableInstance"
  }
}

# VULNERABILITY 22: Key pair with weak public key (example)
resource "aws_key_pair" "vulnerable_keypair" {
  key_name   = "vulnerable-keypair"
  public_key = "ssh-rsa AAAAB3NzaC1yc2EAAAADAQABAAABgQC7VJTUt9Us8cKBwBUSDyFRzgLDmNg+5UMdF8F1M2x1Q5y4WZH3g5xLxFJ4gXVe3nHgQo5fGfP5P2t1+2bKz3gN5T8YtGjKlMnOpQrStUvWxYz8RvKmNdJgFzO5l2U+j8fF5xT7gH9wQ5y4WZH3g5xLxFJ4gXVe3nHgQo5fGfP5P2t1+2bKz3gN5T8YtGjKlMnOpQrStUvWxYz8RvKmNdJgFzO5l2U+j8fF5xT7gH9wQ vulnerable-key"
}

# VULNERABILITY 23: IAM user with excessive permissions
resource "aws_iam_user" "vulnerable_user" {
  name = "vulnerable-service-user"
  path = "/"
  
  tags = {
    Name = "VulnerableServiceUser"
  }
}

# VULNERABILITY 24: IAM policy with admin privileges
resource "aws_iam_user_policy" "vulnerable_policy" {
  name = "VulnerablePolicy"
  user = aws_iam_user.vulnerable_user.name
  
  policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Effect   = "Allow"
        Action   = "*"              # VULNERABILITY: Full admin access
        Resource = "*"
      }
    ]
  })
}

# VULNERABILITY 25: IAM access keys (should use roles instead)
resource "aws_iam_access_key" "vulnerable_access_key" {
  user = aws_iam_user.vulnerable_user.name
}

# VULNERABILITY 26: CloudWatch log group without encryption
resource "aws_cloudwatch_log_group" "vulnerable_logs" {
  name              = "/aws/lambda/vulnerable-function"
  retention_in_days = 1  # VULNERABILITY: Short retention period
  # kms_key_id = null    # VULNERABILITY: No encryption
  
  tags = {
    Name = "VulnerableLogs"
  }
}

# VULNERABILITY 27: Lambda function with insecure configuration
resource "aws_lambda_function" "vulnerable_function" {
  filename         = "vulnerable_lambda.zip"
  function_name    = "vulnerable-function"
  role            = aws_iam_role.vulnerable_lambda_role.arn
  handler         = "index.handler"
  runtime         = "python3.8"  # VULNERABILITY: Outdated runtime
  
  # VULNERABILITY 28: Environment variables with secrets
  environment {
    variables = {
      DB_PASSWORD = "LambdaDBPassword123!"
      API_KEY     = "LambdaAPIKey123!"
      SECRET_KEY  = "LambdaSecretKey123!"
    }
  }
  
  # VULNERABILITY 29: No VPC configuration (public internet access)
  # vpc_config = null
  
  # VULNERABILITY 30: No dead letter queue
  # dead_letter_config = null
  
  # VULNERABILITY 31: No reserved concurrency limit
  reserved_concurrency = -1
  
  tags = {
    Name = "VulnerableFunction"
  }
}

# VULNERABILITY 32: IAM role for Lambda with excessive permissions
resource "aws_iam_role" "vulnerable_lambda_role" {
  name = "vulnerable-lambda-role"
  
  assume_role_policy = jsonencode({
    Version = "2012-10-17"
    Statement = [
      {
        Action = "sts:AssumeRole"
        Effect = "Allow"
        Principal = {
          Service = "lambda.amazonaws.com"
        }
      }
    ]
  })
}

# VULNERABILITY 33: Attach admin policy to Lambda role
resource "aws_iam_role_policy_attachment" "vulnerable_lambda_policy" {
  policy_arn = "arn:aws:iam::aws:policy/AdministratorAccess"  # VULNERABILITY: Full admin access
  role       = aws_iam_role.vulnerable_lambda_role.name
}

# VULNERABILITY 34: API Gateway without authentication
resource "aws_api_gateway_rest_api" "vulnerable_api" {
  name        = "vulnerable-api"
  description = "Vulnerable API Gateway for testing"
  
  # VULNERABILITY 35: No API key required
  api_key_source = "HEADER"
  
  endpoint_configuration {
    types = ["REGIONAL"]
  }
}

resource "aws_api_gateway_resource" "vulnerable_resource" {
  rest_api_id = aws_api_gateway_rest_api.vulnerable_api.id
  parent_id   = aws_api_gateway_rest_api.vulnerable_api.root_resource_id
  path_part   = "vulnerable"
}

resource "aws_api_gateway_method" "vulnerable_method" {
  rest_api_id   = aws_api_gateway_rest_api.vulnerable_api.id
  resource_id   = aws_api_gateway_resource.vulnerable_resource.id
  http_method   = "ANY"
  authorization = "NONE"  # VULNERABILITY: No authentication
  api_key_required = false  # VULNERABILITY: No API key required
}

# VULNERABILITY 36: ElastiCache cluster without encryption
resource "aws_elasticache_cluster" "vulnerable_cache" {
  cluster_id           = "vulnerable-cache"
  engine              = "redis"
  node_type           = "cache.t3.micro"
  num_cache_nodes     = 1
  parameter_group_name = "default.redis7"
  port                = 6379
  
  # VULNERABILITY 37: No subnet group (uses default)
  # subnet_group_name = null
  
  # VULNERABILITY 38: No security groups
  # security_group_ids = []
  
  # VULNERABILITY 39: No encryption in transit
  transit_encryption_enabled = false
  
  # VULNERABILITY 40: No encryption at rest  
  at_rest_encryption_enabled = false
  
  # VULNERABILITY 41: No auth token
  auth_token = null
  
  tags = {
    Name = "VulnerableCache"
  }
}

# VULNERABILITY 42: SNS topic without encryption
resource "aws_sns_topic" "vulnerable_topic" {
  name = "vulnerable-notifications"
  
  # VULNERABILITY 43: No KMS encryption
  # kms_master_key_id = null
  
  tags = {
    Name = "VulnerableTopic"
  }
}

# VULNERABILITY 44: SQS queue without encryption
resource "aws_sqs_queue" "vulnerable_queue" {
  name = "vulnerable-queue"
  
  # VULNERABILITY 45: No encryption
  # kms_master_key_id = null
  
  # VULNERABILITY 46: No DLQ
  # redrive_policy = null
  
  # VULNERABILITY 47: Long visibility timeout
  visibility_timeout_seconds = 3600
  
  # VULNERABILITY 48: No message retention limit
  message_retention_seconds = 1209600  # 14 days (max)
  
  tags = {
    Name = "VulnerableQueue"
  }
}

# VULNERABILITY 49: EFS file system without encryption
resource "aws_efs_file_system" "vulnerable_efs" {
  creation_token = "vulnerable-efs"
  
  # VULNERABILITY 50: No encryption
  encrypted = false
  
  # VULNERABILITY 51: No backup policy
  # No backup configuration
  
  # VULNERABILITY 52: Performance mode not optimized
  performance_mode = "generalPurpose"
  throughput_mode  = "bursting"
  
  tags = {
    Name = "VulnerableEFS"
  }
}

# VULNERABILITY 53: Route53 zone without DNSSEC
resource "aws_route53_zone" "vulnerable_zone" {
  name = "vulnerable-domain.com"
  
  # VULNERABILITY 54: No DNSSEC
  # dnssec_status = "NOT_SIGNING"
  
  tags = {
    Name = "VulnerableZone"
  }
}

# VULNERABILITY 55: CloudTrail with weak configuration
resource "aws_cloudtrail" "vulnerable_trail" {
  name           = "vulnerable-trail"
  s3_bucket_name = aws_s3_bucket.vulnerable_bucket.bucket
  
  # VULNERABILITY 56: No log file validation
  enable_log_file_validation = false
  
  # VULNERABILITY 57: No encryption
  # kms_key_id = null
  
  # VULNERABILITY 58: Not multi-region
  is_multi_region_trail = false
  
  # VULNERABILITY 59: No data events
  include_global_service_events = false
  
  tags = {
    Name = "VulnerableTrail"
  }
}

# VULNERABILITY 60: Output sensitive information
output "database_password" {
  value = aws_db_instance.vulnerable_db.password
  # Should be marked as sensitive = true
}

output "access_key" {
  value = aws_iam_access_key.vulnerable_access_key.id
}

output "secret_key" {
  value = aws_iam_access_key.vulnerable_access_key.secret
  # Should be marked as sensitive = true
}

# VULNERABILITY 61: Local values with hardcoded secrets
locals {
  database_config = {
    username = "admin"
    password = "HardcodedDatabasePassword123!"
    host     = aws_db_instance.vulnerable_db.endpoint
  }
  
  api_keys = {
    stripe_key = "sk_test_FAKE_SECRET_FOR_TESTING_51HvjC2SIvqyuQm6g2Q3JvGKx8r9YfZmCqB1hHhR"
    aws_key    = "AKIAIOSFODNN7EXAMPLE"
    aws_secret = "wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY"
  }
}

# VULNERABILITY 62: Variables with default secrets (would be in variables.tf)
variable "admin_password" {
  description = "Admin password"
  type        = string
  default     = "AdminPassword123!"  # VULNERABILITY: Default secret
}

variable "api_secret" {
  description = "API secret key"
  type        = string
  default     = "SuperSecretAPIKey123!"  # VULNERABILITY: Default secret
  # sensitive   = false  # Should be true
}