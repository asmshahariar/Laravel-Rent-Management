# RentHub - Home Rental Platform for Sylhet, Bangladesh

A comprehensive Laravel 10-based home rental marketplace designed specifically for Sylhet, Bangladesh.

## Features

### For Tenants
- Property search & filtering
- Favorites system (5 free, unlimited Pro)
- Contact owners (3 messages/month free, unlimited Pro)
- Subscription plans

### For Property Owners/Agents
- Property management
- Free (2 listings) and Pro (unlimited) plans
- Featured listings
- Analytics dashboard

### For Administrators
- Filament admin panel
- User & property management
- Payment monitoring
- Analytics & reports

## Technology Stack

- **Framework**: Laravel 10
- **Frontend**: Blade + Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Admin Panel**: Filament
- **Payments**: Stripe, SSLCommerz, bKash, Nagad

## Quick Start

```bash
# Clone and install
git clone <repository-url>
cd renthub
composer install
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Create admin user
php artisan make:filament-user

# Start server
php artisan serve
```

## Test Accounts

- Admin: `admin@example.com` / `password`
- Owner: `owner@example.com` / `password`
- Tenant: `tenant@example.com` / `password`

## Deployment

See `DEPLOYMENT.md` for detailed deployment instructions.

## License

Proprietary software. All rights reserved.# Laravel-Rent-Management
# Laravel-Rent-Management
