# MULTIPLEX Cinema

A full-stack cinema management and ticket booking web
application developed by Aleksa Spahić.

## Features

### Customers
- Account registration, login and logout
- Browse movies and screening schedules
- View movie descriptions, genres and release years
- Select and purchase multiple seats
- View and cancel purchased tickets
- Automatic occupied-seat detection
- Premium seat pricing and tax calculation

### Managers
- Manage movies, screenings, cinemas and auditoriums
- Manage seats and staff
- View customers and purchased tickets
- Import movies using the OMDb API
- Prevent overlapping screenings
- Protect screenings with existing bookings

## Technologies

- HTML5
- Tailwind CSS
- Vanilla JavaScript
- PHP and FlightPHP
- MySQL / MariaDB
- Composer
- JWT authentication
- Monolog
- Swagger / OpenAPI
- OMDb API

## Architecture

The application uses a Single Page Application (SPA)
frontend and a REST API backend.

Backend architecture:

Routes -> Controllers -> Services -> DAO -> Database

Middleware handles authentication, authorization,
request logging and error handling.

## Database

The database contains eight entities:

- Movies
- Users
- Cinemas
- Auditoriums
- Screenings
- Seats
- Staff
- Ticket

Each existing auditorium contains 60 seats, including
eight premium seats.

## Pricing

- Standard seats use the screening's base price.
- Premium seats have a 15% surcharge.
- A 17% tax is applied after the premium surcharge.
- The backend independently calculates and stores
  the final ticket price.

## Installation

1. Install XAMPP, Composer and Node.js.
2. Place the project in the XAMPP htdocs directory
   under the folder name Web-Project-Final.
3. Start Apache and MySQL.
4. Create a MULTIPLEX database in phpMyAdmin.
5. Import MULTIPLEX.sql into the new database.
6. Run `composer install` in the project root.
7. Run `npm install` if modifying the Tailwind CSS.
8. Copy Backend/config/Config.example.php to
   Backend/config/Config.php.
9. Configure the database connection, JWT secret and
   OMDb API key.

Generate a local JWT secret using:

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

## Running the Application

Frontend:
http://localhost/Web-Project-Final/Frontend/index.html

API documentation:
http://localhost/Web-Project-Final/Backend/docs/index.html

To rebuild Tailwind CSS:

```bash
npx @tailwindcss/cli -i ./Frontend/css/index.css -o ./Frontend/css/output.css
```

## Security

- Password hashing and verification
- JWT-based authentication
- Role-based authorization
- Customer ownership validation
- Parameterized database queries
- Duplicate-seat protection
- Transaction-based multiple-seat purchases
- Request and error logging

Sensitive configuration files and generated logs are
excluded from version control.

## Documentation

- API specification: Backend/openapi.yaml
- Entity relationship diagram: docs/ERD.md
- AI assistance documentation: docs/AI_LOG.md