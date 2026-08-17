# Multi-Tenant Management System

A Laravel-based multi-tenant management system that provides isolated databases for individual tenants while supporting both **Central Staff** and **Branch Staff**.

The application uses a **database-per-tenant architecture**, where each tenant has its own database. Tenant/branch context is resolved through middleware before tenant-specific requests are processed.

---

## Features

* Multi-tenant architecture
* Database isolation between tenants
* Central Staff management
* Branch Staff management
* Branch/Tenant-aware request handling
* Dynamic database connection switching
* API versioning
* Authentication with Laravel Sanctum
* Trusted-device support
* OTP-based authentication
* MySQL database support
* Redis support

---

## Architecture

The application is divided into two major contexts.

### Central Context

The Central system manages platform-level data and operations.

```text
Central Database
├── Central Staff
├── Tenants
├── Branches
├── User Devices
├── OTPs
└── Other platform-level data
```

### Tenant Context

Each tenant has a dedicated database.

```text
Tenant A → Database A
Tenant B → Database B
Tenant C → Database C
```

Tenant data is never stored together in a shared tenant table. Instead, each tenant operates on its own database.

This provides database-level isolation between tenants.

---

## How Tenant Resolution Works

Tenant-specific requests pass through the tenant/branch middleware.

```text
Client Request
      │
      ▼
Authentication
      │
      ▼
Tenant / Branch Middleware
      │
      ├── Identify tenant/branch
      ├── Validate context
      └── Switch database connection
      │
      ▼
Controller
      │
      ▼
Service
      │
      ▼
Tenant Database
```

The middleware establishes the appropriate tenant context before the request reaches tenant-specific application logic.

This means controllers and services do not need to manually determine which tenant database should be queried for every request.

---

# Requirements

Before installing the project, make sure your system has the following installed:

* PHP 8.2+
* Composer
* MySQL 8+
* Node.js 18+
* npm
* Redis
* Git

You can verify your installations with:

```bash
php -v
composer -V
mysql --version
node -v
npm -v
redis-server --version
git --version
```

---

# Installation

## 1. Clone the Repository

Clone the project from GitHub:

```bash
git clone <repository-url>
```

Enter the project directory:

```bash
cd multi-tenant-project
```

---

## 2. Install PHP Dependencies

Run:

```bash
composer install
```

---

## 3. Install JavaScript Dependencies

Run:

```bash
npm install
```

---

## 4. Create the Environment File

Copy the example environment file:

### Linux / macOS

```bash
cp .env.example .env
```

### Windows PowerShell

```powershell
Copy-Item .env.example .env
```

---

## 5. Generate the Application Key

Run:

```bash
php artisan key:generate
```

---

# Database Configuration

This application requires a **Central Database** and one or more **Tenant Databases**.

For example:

```text
MySQL Server
│
├── multi_tenant_central
│
├── tenant_company_a
│
├── tenant_company_b
│
└── tenant_company_c
```

The Central Database contains platform-level information.

Each Tenant Database contains data belonging exclusively to that tenant.

---

## 6. Configure the Central Database

Update your `.env` file with your central database credentials.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multi_tenant_central
DB_USERNAME=root
DB_PASSWORD=
```

Use your own database name, username, and password.

---

## 7. Create the Central Database

Create the database in MySQL:

```sql
CREATE DATABASE multi_tenant_central;
```

You can also create it using tools such as:

* MySQL Workbench
* phpMyAdmin
* Laravel Herd
* Laragon
* Docker

---

## 8. Run Central Migrations

Run the migrations responsible for the central database:

```bash
php artisan migrate
```

The exact migration configuration may vary depending on your environment.

---

# Tenant Databases

Each tenant requires its own database.

For example:

```sql
CREATE DATABASE tenant_company_a;
```

Another tenant:

```sql
CREATE DATABASE tenant_company_b;
```

The application can then associate each tenant/branch with its corresponding database.

Example:

```text
Tenant: Company A
Database: tenant_company_a

Tenant: Company B
Database: tenant_company_b
```

When a request is made for Company A, the application switches to `tenant_company_a`.

When a request is made for Company B, the application switches to `tenant_company_b`.

---

# Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

The API will normally be available at:

```text
http://127.0.0.1:8000
```

For frontend asset development, run:

```bash
npm run dev
```

If Redis is required by your environment, make sure the Redis server is running.

---

# API

The API is currently versioned under:

```text
/api/v1
```

For example:

```text
GET /api/v1/...
POST /api/v1/...
```

API endpoints are divided according to their context.

```text
/api/v1/central/...
/api/v1/branch/...
```

---

# Central Staff vs Branch Staff

## Central Staff

Central Staff operate within the central application context.

They can perform platform-level operations such as:

* Managing tenants
* Managing branches
* Managing central users
* Authentication
* Device management
* OTP operations
* Platform configuration

---

## Branch Staff

Branch Staff operate within a tenant's context.

Their requests are associated with a specific branch/tenant and are executed against that tenant's database.

For example:

```text
Branch Staff
     │
     ▼
Branch Context
     │
     ▼
Tenant Database
     │
     ▼
Tenant Data
```

---

# Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── v1/
│   │       ├── Branch/
│   │       └── Central/
│   │
│   └── Middleware/
│       ├── SwitchBranch.php
│       └── TrustDeviceMiddleware.php
│
├── Models/
│   ├── Branch/
│   └── Central/
│
└── Services/
    └── BranchConnectionService.php

database/
└── migrations/
    ├── Branch/
    └── Central/

routes/
└── api.php
```

---

# Development

After installation, you can use the following commands during development.

Run the application:

```bash
php artisan serve
```

Run the queue worker:

```bash
php artisan queue:work
```

Run tests:

```bash
php artisan test
```

Build frontend assets:

```bash
npm run build
```

---

# Troubleshooting

### Composer dependencies fail

Make sure you are running a supported PHP version:

```bash
php -v
```

Then try:

```bash
composer install
```

### Application key error

Run:

```bash
php artisan key:generate
```

### Database connection error

Check your `.env` database configuration and make sure MySQL is running.

### Redis connection error

Make sure Redis is running and verify the Redis configuration in `.env`.

### Tenant database connection error

Check that:

1. The tenant database exists.
2. The database credentials are correct.
3. The tenant is correctly associated with its database.
4. The tenant/branch context is present in the request.
5. The tenant-switching middleware is being executed.

---

# Contributing

Contributions are welcome.

To contribute:

```bash
git clone <repository-url>
cd multi-tenant-project
composer install
npm install
```

Create a new branch:

```bash
git checkout -b feature/your-feature
```

Make your changes, test them, and submit a pull request.

Please ensure that existing functionality is not broken before submitting a pull request.

---

# Security

If you discover a security vulnerability, please do not create a public GitHub issue containing sensitive information.

Instead, contact the project maintainer privately with details about the vulnerability.

---

# License

This project is open source and available under the terms of the license included in this repository.


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
