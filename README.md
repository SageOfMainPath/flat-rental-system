# Flat Rental System

A web-based flat rental management system built with PHP and MySQL. Designed for the Bangladesh rental market, it allows vendors to post flat advertisements and tenants to search and review available flats.

## Features

- **Role-based access** — Separate dashboards for Vendors and Tenants
- **Flat Listings** — Vendors can post flat ads with images, location, rent, and advance details
- **Search** — Tenants can search flats by title, location, or description
- **Reviews** — Tenants can submit star ratings and written reviews with optional images
- **Authentication** — Secure login with hashed passwords and session management

## Tech Stack

| Layer    | Technology          |
|----------|---------------------|
| Backend  | PHP 8+              |
| Database | MySQL               |
| Frontend | Bootstrap 5.3       |
| Server   | Apache (XAMPP/WAMP) |

## Project Structure

```
flat_rental_system/
├── index.php               # Landing page with search bar
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Session logout
├── dashboard_vendor.php    # Vendor dashboard
├── dashboard_tenant.php    # Tenant dashboard
├── add_advertisement.php   # Vendor: post a new flat
├── add_review.php          # Tenant: submit a review
├── search.php              # Flat search results
├── view_reviews.php        # Vendor: view all reviews
├── db.php                  # Database connection
├── flat_rental_db.sql      # Database schema + sample data
├── assets/
│   └── css/style.css       # Custom styles
└── uploads/                # Uploaded images (gitignored)
```

## Setup Instructions

### Prerequisites
- XAMPP / WAMP / LAMP stack (PHP 8+, MySQL, Apache)
- A web browser

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/SageOfMainPath/flat-rental-system.git
   cd flat-rental-system
   ```

2. **Copy files to your web server root**
   - XAMPP: `C:/xampp/htdocs/flat_rental_system/`
   - WAMP: `C:/wamp64/www/flat_rental_system/`

3. **Create the database**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
   - Click **Import** and select `flat_rental_db.sql`
   - This creates the `flat_rental_db` database with tables and sample data

4. **Configure database connection** (if needed)
   - Open `db.php` and update credentials:
     ```php
     $servername = "localhost";
     $username   = "root";
     $password   = "";        // your MySQL password
     $dbname     = "flat_rental_db";
     ```

5. **Run the application**
   - Visit `http://localhost/flat_rental_system/`

### Sample Login Credentials

> **Note:** These are for the sample data inserted by the SQL file. Since passwords are now hashed, register a new account to log in, or update the sample passwords using `password_hash()`.

| Role   | Email                | Password |
|--------|----------------------|----------|
| Vendor | vendor@example.com   | pass123  |
| Tenant | tenant@example.com   | pass123  |

> To use these sample accounts, run this PHP snippet once to hash and update the passwords in your DB, or simply register a new account.

## Database Schema

```
Advertisement  — Flat listings
User           — Registered users (Vendor / Tenant)
Review         — Tenant reviews with rating and image
Application    — Rental applications (future use)
Type_of_Apartments — Apartment categories
Cost           — Cost details per advertisement
Has            — Links reviews to advertisements
```

## Security

- Passwords hashed with PHP `password_hash()` (bcrypt)
- All database queries use prepared statements (PDO/MySQLi) to prevent SQL injection
- Session-based role authorization on all protected pages
- User input escaped with `htmlspecialchars()` before display

## License

This project is open source and available under the [MIT License](LICENSE).
