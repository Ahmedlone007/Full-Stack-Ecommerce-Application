# PHP E-commerce Website

A complete e-commerce solution with customer and admin interfaces.

## Features
- Product Management
- Category Management
- Order Processing
- Customer Management
- Payment Integration (Stripe)
- Shopping Cart
- Admin Dashboard

## Requirements
- PHP 7.4+
- MySQL 5.7+
- Composer
- Apache/Nginx

## Installation

1. Clone the repository
```bash
git clone https://github.com/yourusername/ecommerce-php.git
```

2. Install dependencies
```bash
composer install
```

3. Configure environment
```bash
cp .env.example .env
# Edit .env with your configuration
```

4. Import database
- Find database schema in `DATABASE FILE` folder
- Import using phpMyAdmin or MySQL command line

5. Set up web server
- Point document root to project's public directory
- Enable mod_rewrite for Apache

## Configuration
1. Database settings in `.env`
2. Stripe API keys in `.env`
3. SMTP settings for email in `.env`

## Directory Structure
```
├── admin/         # Admin panel
├── assets/        # Public assets
├── includes/      # PHP includes
├── payment/       # Payment integration
├── vendor/        # Dependencies
└── public/        # Public files
```

## Security
- All sensitive credentials should be in `.env`
- Keep uploads directory outside web root
- Use prepared statements for queries
- Implement CSRF protection
- Regular security updates

## Contributing
Please read CONTRIBUTING.md for details on our code of conduct.

## License
This project is licensed under the MIT License.