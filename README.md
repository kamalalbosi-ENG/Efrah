# Efrah - Web Order Management System

Efrah is a powerful and elegant web application built using the [Laravel](https://laravel.com) framework.

## Project Overview

This project was designed to streamline web order management with a focus on ease of use and performance.

## Prerequisites

- PHP >= 8.1
- Composer

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/kamalalbosi-ENG/Efrah.git
   ```

2. Install dependencies. You can use the local `composer.phar` (not included in the repository) or your global composer:
   ```bash
   php composer.phar install
   # OR
   composer install
   ```

3. Copy the environment file:
   ```bash
   cp .env.example .env
   ```

4. Generate the application key:
   ```bash
   php artisan key:generate
   ```

5. Run migrations:
   ```bash
   php artisan migrate
   ```

## Development

Run the development server:
```bash
npm install
npm run dev
php artisan serve
```

---
*Note: `composer.phar` is required for dependency management but is excluded from this repository to follow Git best practices. Ensure you have it in your project root or installed globally.*

