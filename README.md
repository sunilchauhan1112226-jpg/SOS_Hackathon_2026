# LIFE LINK --- Blood Donation Management System

LIFE LINK is a Laravel-based blood donation management application
intended to connect people who need blood with donors and supporting
hospitals. The project includes separate donor and receiver experiences,
hospital-side donor request management, and Filament-powered
administration panels.

> **Project status:** This README is based on the supplied project
> structure. Exact production configuration, credentials, and the
> complete feature workflow should be verified in the application before
> deployment.

## Overview

The codebase is organized around these main areas:

-   **Public website:** Home page, blood request page, blog listing and
    blog details.
-   **Donor experience:** Donor registration and login views, plus a
    donor dashboard.
-   **Receiver experience:** Receiver registration and login views, plus
    a receiver dashboard.
-   **Hospital panel:** Filament resource for managing donor requests.
-   **Admin panel:** Filament resources for users, blood requests,
    blogs, blog categories, and contact submissions.
-   **Blood donor matching:** A dedicated `DonorMatchingService`.
-   **Role and status handling:** Enums for user roles, user statuses,
    blood groups, and request statuses.

## Technology

The supplied project structure indicates the following stack:

-   PHP
-   Laravel
-   Laravel Blade
-   Filament
-   JavaScript
-   CSS
-   SQLite database file included in the project

Check `composer.json`, `package.json`, and the environment configuration
in your local copy for the exact installed versions and dependencies.

## Main application areas

### Public pages

The Blade views include:

-   `welcome.blade.php` --- public landing page
-   `request-blood.blade.php` --- blood request page
-   `blog.blade.php` --- blog listing
-   `blog-show.blade.php` --- individual blog page
-   Shared header, footer, and layout components

### Donor and receiver

Authentication views are located in `resources/views/auth/`:

-   Donor login and registration
-   Receiver login and registration

Dashboard views are located in `resources/views/dashboard/`:

-   Donor dashboard
-   Receiver dashboard

Authentication controllers are separated by role under
`app/Http/Controllers/Auth/`.

### Filament panels

The project contains two panel providers:

-   `AdminPanelProvider.php`
-   `HospitalPanelProvider.php`

The admin resources cover:

-   Users
-   Blood requests
-   Blogs
-   Blog categories
-   Contact messages

The hospital resources include donor request management.

Panel URLs and access rules are defined by the Filament panel
configuration and should be checked in the providers before use.

## Project structure

``` text
app/
├── Enums/                  # Blood group, role, status enums
├── Filament/
│   ├── Admin/Resources/    # Admin management resources
│   └── Hospital/Resources/ # Hospital donor request resource
├── Http/
│   ├── Controllers/
│   │   ├── Auth/           # Donor and receiver authentication
│   │   └── Receiver/       # Receiver dashboard controller
│   └── Middleware/         # Role access middleware
├── Models/                 # Eloquent models
├── Providers/Filament/     # Admin and hospital panel providers
└── Services/
    └── DonorMatchingService.php

database/
├── migrations/
├── seeders/
└── database.sqlite

resources/
├── css/
├── js/
└── views/
    ├── auth/
    ├── components/
    ├── dashboard/
    └── public page views

routes/
└── web.php
```

The repository also contains the usual Laravel `bootstrap`, `config`,
`public`, `storage`, `tests`, and `vendor` directories.

## Getting started

### Requirements

Install the runtime and tools required by the versions declared in your
project's dependency files:

-   PHP and the PHP extensions required by Laravel and the installed
    packages
-   Composer
-   Node.js and npm (for frontend asset workflows)
-   A database supported by the application's Laravel configuration

### Installation

1.  Clone the repository:

    ``` bash
    git clone <repository-url>
    cd blood-donation
    ```

2.  Install PHP dependencies:

    ``` bash
    composer install
    ```

3.  Create your environment file:

    ``` bash
    cp .env.example .env
    ```

    On Windows PowerShell, use:

    ``` powershell
    Copy-Item .env.example .env
    ```

4.  Generate the application key:

    ``` bash
    php artisan key:generate
    ```

5.  Configure the database in `.env`.

    The project tree includes `database/database.sqlite`. If you want to
    use SQLite, ensure the file exists and configure the database
    connection accordingly. Otherwise, configure the database
    credentials for your chosen supported database.

6.  Run migrations:

    ``` bash
    php artisan migrate
    ```

7.  Install and build frontend assets if the project uses the npm build
    workflow:

    ``` bash
    npm install
    npm run build
    ```

8.  Start the development server:

    ``` bash
    php artisan serve
    ```

Open the local URL shown by Artisan, usually `http://127.0.0.1:8000`.

## Database seeders

The project contains:

-   `DatabaseSeeder.php`
-   `AdminSeeder.php`
-   `Demoseeder.php`

Review these seeder files before running them to understand what records
they create. If appropriate for your local environment, run:

``` bash
php artisan db:seed
```

Do not assume default login credentials. Check the seeder implementation
or create a user through the intended registration/admin workflow.

## Useful Laravel commands

``` bash
# Run database migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Clear cached application files
php artisan optimize:clear

# List registered routes
php artisan route:list

# Run automated tests
php artisan test
```

## Important implementation areas

  -----------------------------------------------------------------------------------------------------
  Area                                Location
  ----------------------------------- -----------------------------------------------------------------
  User roles and statuses             `app/Enums/`

  Donor authentication                `app/Http/Controllers/Auth/DonorAuthController.php`

  Receiver authentication             `app/Http/Controllers/Auth/ReceiverAuthController.php`

  Receiver dashboard                  `app/Http/Controllers/Receiver/ReceiverDashboardController.php`

  Blood request handling              `app/Http/Controllers/BloodRequestController.php`

  Role middleware                     `app/Http/Middleware/EnsureRole.php`

  Donor matching logic                `app/Services/DonorMatchingService.php`

  Admin panel setup                   `app/Providers/Filament/AdminPanelProvider.php`

  Hospital panel setup                `app/Providers/Filament/HospitalPanelProvider.php`

  Web routes                          `routes/web.php`

  Database migrations                 `database/migrations/`
  -----------------------------------------------------------------------------------------------------

## Development notes

-   Keep donor, receiver, hospital, and administrator permissions
    separated.
-   Validate blood request and donor information on the server, not only
    in browser-side JavaScript.
-   Protect personal information and restrict access to donor and
    receiver records.
-   Verify matching rules and request status transitions with test data
    before using the system operationally.
-   Never commit `.env`, real user data, credentials, or production
    database backups to a public repository.

## Testing

Run the existing test suite with:

``` bash
php artisan test
```

The supplied project structure includes example feature and unit tests.
Add tests for authentication, role authorization, blood request
workflows, donor matching, and hospital/admin access as those workflows
are developed.

## License

No license information was included in the supplied project structure.
Add a `LICENSE` file before distributing or publishing the project, and
specify the terms under which it may be used.
