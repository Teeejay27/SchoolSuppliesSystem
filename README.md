# School Supplies Management System

A Laravel 12 web application for managing school supplies, customer orders, inventory, feedback, and user accounts.

## Features

- Role-based access for administrators, staff, and customers
- Product and inventory management
- Customer cart and order history
- Staff order processing
- Administrator user management
- Feedback submission and administration
- Responsive Tailwind CSS interface

## Technology

- PHP 8.2+
- Laravel 12
- MySQL
- Blade
- Tailwind CSS
- Vite

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- MySQL 8 or a compatible MySQL server
- Git

## Local Setup

1. Clone the repository:

   ```bash
   git clone <repository-url>
   cd SchoolSuppliesSystem
   ```

2. Install PHP and JavaScript dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the environment file:

   ```bash
   copy .env.example .env
   ```

   On macOS/Linux, use `cp .env.example .env`.

4. Update `.env` with the application's name and MySQL credentials:

   ```env
   APP_NAME="School Supplies Management System"
   APP_URL=http://localhost

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=schoolsuppliessystem
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Create an empty MySQL database named `schoolsuppliessystem`.

6. Generate the application key and initialize the database:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   npm run build
   ```

7. Start the application:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000`.

For a complete role and workflow guide, see [User Guide](docs/USER_GUIDE.md).

## Default Accounts

The seeder creates these accounts for local development:

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@school.com` | `password` |
| Staff | `staff@school.com` | `password` |
| Customer | `customer@school.com` | `password` |

Change these passwords before deploying the application.

## Useful Commands

```bash
php artisan serve       # Start the Laravel server
npm run dev             # Start Vite development assets
npm run build           # Build production assets
php artisan migrate     # Apply database migrations
php artisan db:seed     # Seed initial users and products
php artisan test        # Run tests
```

## Repository Structure

```text
app/              Application controllers, middleware, and models
database/         Migrations, seeders, and factories
docs/             System and repository documentation
public/           Public web root
resources/views/  Blade templates
routes/           Web routes
tests/            Automated tests
```

## GitHub Setup

1. Create a new empty repository on GitHub. Do not initialize it with a README or license if this repository will be pushed to it.
2. In the project directory, initialize Git:

   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin <repository-url>
   git push -u origin main
   ```

3. Never commit `.env`, `vendor/`, `node_modules/`, or database credentials. This project's `.gitignore` already excludes them.

## Contributing

See [Contributing](CONTRIBUTING.md) for the recommended branch and pull-request process.

## License

This project is provided for educational use.
