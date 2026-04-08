# Mousetrap B2B Business Website

A Laravel-based B2B business website for mousetrap products, designed to showcase products and receive customer inquiries.

## Features

- **Responsive Frontend**: Adapts to various device sizes for a great user experience
- **Product Management**: Supports product categories, product listings, and detailed product pages
- **Admin Panel**: Complete backend management system including product management, category management, message management, and page view statistics
- **SEO Optimization**: Each page has independent meta tags, supporting SEO settings for products and categories
- **Message System**: Allows customers to submit inquiries, which can be viewed and exported in the admin panel
- **Page View Statistics**: Records website browsing history and provides data statistics
- **Docker Support**: Provides Docker configuration for easy deployment and running

## Technology Stack

- **Framework**: Laravel 10
- **Frontend**: Bootstrap 5
- **Database**: MySQL
- **Containerization**: Docker

## Quick Start

### Method 1: Using Docker (Recommended)

1. Ensure Docker is installed and running
2. In the project root directory, execute:
   ```bash
   docker-compose up -d
   ```
3. Access: http://localhost

### Method 2: Local Run

1. Ensure PHP 8.1+ and MySQL are installed
2. Execute:
   ```bash
   composer install
   ```
3. Configure database connection in `.env` file
4. Execute:
   ```bash
   php artisan migrate
   ```
5. Execute:
   ```bash
   php artisan serve
   ```
6. Access: http://localhost:8000

## Admin Panel

- **Login URL**: http://localhost/admin/login
- **Default Account**: admin@example.com
- **Default Password**: password

## Project Structure

```
├── app/             # Application code
│   ├── Http/        # Controllers and middleware
│   └── Models/      # Data models
├── resources/       # Views and resources
│   └── views/       # View files
│       ├── frontend/ # Frontend views
│       └── admin/    # Admin views
├── database/        # Database migrations and seeds
├── public/          # Public files
├── storage/         # Storage files
├── docker-compose.yml # Docker configuration
└── Dockerfile       # Dockerfile
```

## Notes

- Database migration is required on first run
- Uploaded product images are stored in the `storage/app/public/products` directory
- The default admin account is for testing purposes only, please change the password in production environment

## License

MIT