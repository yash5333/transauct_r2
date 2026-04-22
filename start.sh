#!/bin/bash
set -e

echo "==> Starting MySQL..."
service mariadb start || service mysql start

echo "==> Waiting for MySQL to be ready..."
sleep 5

echo "==> Creating database and user..."
mysql -u root << 'SQLEOF'
CREATE DATABASE IF NOT EXISTS transauct;
CREATE USER IF NOT EXISTS 'transauct_user'@'localhost' IDENTIFIED BY 'TransAuct2024!';
GRANT ALL PRIVILEGES ON transauct.* TO 'transauct_user'@'localhost';
FLUSH PRIVILEGES;
SQLEOF

echo "==> Importing schema and seed data..."
mysql -u root transauct < /var/www/html/database.sql

echo "==> Database ready!"

echo "==> Starting Apache..."
apache2-foreground
