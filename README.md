# Library Management System

A Laravel-based web application for managing a library collection, registered members, and book borrowing transactions. The project provides an authenticated workspace for library staff and administrators, with database-backed dashboards, search, book cover uploads, and borrowing history.

## Project Description

The Library Management System is designed to help a library organize its physical book records and manage day-to-day circulation activities in one application. It addresses common manual-process problems such as maintaining book information, identifying available books, recording members, tracking due dates, and recording returns.

The system is intended for academic demonstration and can be configured for a local MySQL/MariaDB database.

## Features

The following features are implemented in the current source code:

- User registration, login, logout, and session protection.
- User roles with administrator and staff values.
- Authenticated dashboard with database-backed statistics.
- Monthly borrowing summary and most-borrowed book information.
- Recent borrowing activities and overdue monitoring.
- Book CRUD operations.
- Book title, author, year, and category information.
- Book cover image upload, replacement, display, and fallback handling.
- Book search by title or author, including live suggestions.
- Category records associated with books.
- Member creation, listing, searching, editing, and details pages.
- Unique member number generation and active/inactive member status.
- Borrowing transactions linked to individual books and members.
- Issue-book workflow for active members and available books.
- Return-book workflow with return-date validation.
- Borrowed, returned, and dynamically calculated overdue statuses.
- Borrowing search, status filters, pagination, and transaction details.
- Protection against borrowing an unavailable book more than once.
- Protection against deleting books with borrowing history.
- Responsive dark charcoal and crimson user interface.
- Keyboard- and mouse-friendly autocomplete controls for book and issue-book searches.

The current application does not expose separate Reports, Settings, or Category Management CRUD pages. Category records are used by the book module, but category administration routes are not currently implemented.

## Technology Stack

- PHP 8.5.10 in the current development environment; the project requires PHP `^8.3`.
- Laravel Framework 13.32.0 in the current installation; Composer requires Laravel `^13.17`.
- Blade templates for server-rendered views.
- Vite 8 for frontend asset bundling.
- Tailwind CSS 4 through `@tailwindcss/vite`, together with project-specific CSS.
- Vanilla JavaScript for the sidebar, autocomplete, and interactive UI behavior.
- Instrument Sans font configured through the Laravel Vite font plugin.
- Eloquent ORM and Laravel migrations.
- MySQL/MariaDB-compatible database connection (`mysql` in the current `.env`).
- PHPUnit 12 and Laravel’s test runner for automated tests.

## System Requirements

- PHP 8.3 or newer.
- Composer.
- Node.js and npm.
- MySQL or MariaDB. The current local environment uses MySQL-compatible connection settings.
- A web server or the PHP/Laravel development server.
- PHP extensions required by the installed Laravel dependencies, including PDO, PDO_MySQL for MySQL/MariaDB, OpenSSL, Mbstring, Fileinfo, XML, Ctype, JSON, Tokenizer, and related standard extensions.

Check the local environment with:

```bash
php -v
composer --version
node --version
npm --version
php -m
```

## Installation Guide

### 1. Clone the repository

```bash
git clone https://github.com/yadreii/library-management-system.git
cd library-management-system
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

macOS/Linux/Git Bash:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Edit `.env` and set the connection values for the database you created. For a local MySQL or MariaDB database, use values similar to:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

The committed `.env.example` currently specifies SQLite as Laravel’s template default. Change it to `mysql` when using the MySQL/MariaDB setup described above. Do not commit the real `.env` file.

### 6. Run migrations

For a new, empty development database:

```bash
php artisan migrate
```

The migrations create users, sessions, cache/job tables, books, categories, members, and borrowings. They also add book categories, cover paths, availability, and user roles through later migrations.

### 7. Seed sample development data when appropriate

The `DatabaseSeeder` creates development users, categories, and sample books. Run it only against a new or disposable development database:

```bash
php artisan db:seed
```

The seeder source contains the sample account names and roles, but this README intentionally does not publish passwords or claim default credentials. Set or verify credentials in your own local environment before signing in.

Do not run `migrate:fresh` or destructive reset commands against a database containing project data.

### 8. Install frontend dependencies and build assets

```bash
npm install
npm run build
```

For frontend development with Vite:

```bash
npm run dev
```

### 9. Start the application

```bash
php artisan serve
```

Open the URL shown by Artisan, normally `http://127.0.0.1:8000`.

## Database Configuration

Database settings are read from `.env` through Laravel’s database configuration. The application supports Laravel’s configured SQLite and MySQL/MariaDB drivers, while the current local project environment uses:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

The principal database relationships are:

- A category has many books.
- A book belongs to an optional category.
- A book has many borrowing records.
- A member has many borrowing records.
- A borrowing belongs to one book and one member.
- A borrowing may reference the user who issued it and the user who recorded its return.

Run pending migrations with:

```bash
php artisan migrate
```

Use `php artisan db:seed` only when sample development data is appropriate. The project does not include a separate production-data import process in the current source.

## Usage Guide

1. Configure the application environment and database.
2. Run the migrations and build the frontend assets.
3. Start the Laravel development server.
4. Register an account or use an account configured in your own database.
5. Sign in to access the authenticated workspace.
6. Use the dashboard to review book, member, borrowing, and overdue information.
7. Add and manage books, including optional cover images and categories.
8. Add members and maintain their active or inactive status.
9. Issue available books to active members from the borrowing module.
10. Record returns and review borrowing history and overdue records.

The application validates member and book availability on the server. A selected autocomplete item does not replace server-side validation.

## Project Structure

```text
app/
├── Http/Controllers/       Request handling for authentication and modules
├── Http/Requests/          Validation rules for books, members, and borrowings
├── Models/                 Eloquent models and relationships
└── Providers/              Application service providers

database/
├── factories/              Model factories used by tests and development
├── migrations/             Versioned database schema changes
└── seeders/                Optional development seed data

resources/
├── css/                    Application styles
├── js/                     Application JavaScript
└── views/                  Blade layouts, authentication, and module pages

routes/
└── web.php                 Web routes and authentication middleware groups

public/
├── images/                 Public image assets such as the login background
└── build/                  Generated Vite assets after building

storage/
└── app/public/             Public-disk files such as uploaded book covers

tests/
├── Feature/                HTTP and database-backed feature tests
└── Unit/                   Unit tests
```

## Testing

Run the automated test suite with:

```bash
php artisan test
```

The Composer test script also clears the configuration cache before running tests:

```bash
composer test
```

For platform verification:

```bash
composer check-platform-reqs
```

## Screenshots

Screenshots can be added here for the academic submission. Suggested captures include:

1. Login page
2. Dashboard
3. Books listing and book details
4. Add/edit book form
5. Members listing and member details
6. Borrowing records
7. Issue-book form
8. Returned or overdue transaction details

> Screenshot placeholders are intentionally left without generated images. Add project screenshots to the repository when they are ready.

## System Screenshots

**Login Page**

![Library Management System login page](screenshots/01-login.png)

**Dashboard**

![Library Management System dashboard](screenshots/02-dashboard.png)

**Books Management**

![Books management listing](screenshots/03-books.png)

**Members Management**

![Members management listing](screenshots/04-members.png)

**Borrowing Transactions**

![Borrowing transactions listing](screenshots/05-borrowings.png)

**Issue Book Form**

![Issue book form](screenshots/06-issue-book.png)

## Security Notes

- Never commit `.env`, passwords, API keys, database credentials, or other application secrets.
- Each developer or deployment should configure its own environment variables and application key.
- Use a strong, unique `APP_KEY` generated with `php artisan key:generate`.
- Set `APP_DEBUG=false` in production.
- Use a database account with only the permissions required by the deployment.
- Do not publish development seed credentials as production credentials.
- Keep uploaded files and environment-specific storage configuration protected according to the deployment environment.

## Academic Project Information

This repository is prepared as an academic Library Management System project.

| Item | Details |
| --- | --- |
| Student / Developer | Sean Andrei V. Makabenta |
| Student ID | 2024-03371 |
| Course / Program | BS Information Technology |
| Institution | Eastern Visayas State University (EVSU) |
| Instructor / Adviser | OGRIMEN, VIENMAR S. |
| Academic Year | 2026–2027 |
| Repository | [https://github.com/yadreii/library-management-system](https://github.com/yadreii/library-management-system) |

## License

This project currently retains the Laravel application’s MIT license declaration. Confirm the intended academic-project license and attribution requirements before public redistribution.
