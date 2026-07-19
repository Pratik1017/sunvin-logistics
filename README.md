# AGC Xpress

Fast. Reliable. Delivered.

A production-grade logistics and cargo platform built with Laravel, MySQL, TailwindCSS, Alpine.js, and modern JavaScript.

## Modules
- Public marketing website
- Client portal
- Admin operations dashboard
- Shipment tracking with timeline
- Billing and GST invoicing
- Warehouse, driver, and vehicle management
- Notifications (email/SMS/WhatsApp ready)
- Analytics and reports

## Quick Start
1. Install PHP 8.2+, Composer, MySQL, Node.js.
2. `composer install`
3. `cp .env.example .env`
4. Configure database in `.env`
5. `php artisan key:generate`
6. `php artisan migrate`
7. `php artisan db:seed` (if seeders are added)
8. `php artisan serve`

## Tracking ID
Format: `AGC-CITYCODE-000001`  
Examples:
- `AGC-PNQ-000321`
- `AGC-MUM-000876`
- `AGC-BLR-000442`

## User Roles
- Super Admin
- Operations Manager
- Hub Manager
- Driver
- Customer

## Security
- Authentication and role-based middleware
- CSRF protection on web routes
- Request validation on all key forms
- API token auth ready via Sanctum

## Brand
- Company: AGC Xpress
- Tagline: Fast. Reliable. Delivered.
- Head Office: Chakan, Pune, India
- Email: info@agcxpress.com
