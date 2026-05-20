#!/bin/bash

# Setup script for Efrah Platform on Linux/macOS
# Author: Antigravity AI

echo "--- Efrah Platform: Linux/macOS Setup ---"

# 1. Detect OS and Package Manager
if [[ "$OSTYPE" == "linux-gnu"* ]]; then
    PKG_MANAGER="apt"
elif [[ "$OSTYPE" == "darwin"* ]]; then
    PKG_MANAGER="brew"
fi

# 2. Install PHP
if ! command -v php &> /dev/null; then
    echo "PHP not found. Installing..."
    if [ "$PKG_MANAGER" == "apt" ]; then
        sudo apt update && sudo apt install -y php php-cli php-mysql php-xml php-mbstring php-curl unzip
    elif [ "$PKG_MANAGER" == "brew" ]; then
        brew install php
    fi
else
    php -v | head -n 1
fi

# 3. Install Composer
if ! command -v composer &> /dev/null; then
    echo "Composer not found. Installing..."
    curl -sS https://getcomposer.org/installer | php
    sudo mv composer.phar /usr/local/bin/composer
else
    echo "Composer is already installed."
fi

# 4. Project Setup
echo "Configuring project..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "@ Created .env from .env.example"
fi

composer install
php artisan key:generate

echo "--- Setup Completed ---"
echo "Run 'php artisan serve' to start the server."
echo "Run 'php scripts/db_export.php' to backup your database."
