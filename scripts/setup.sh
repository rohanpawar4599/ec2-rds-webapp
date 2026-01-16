#!/bin/bash

# Update system
sudo yum update -y

# Install Apache
sudo yum install httpd -y
sudo systemctl start httpd
sudo systemctl enable httpd

# Install PHP and MySQL client
sudo amazon-linux-extras enable php8.0
sudo yum install php php-mysqlnd mariadb -y

# Set permissions
sudo chown -R ec2-user:ec2-user /var/www/html
sudo chmod -R 755 /var/www/html

# Restart Apache
sudo systemctl restart httpd

echo "EC2 Web Server Setup Complete"
