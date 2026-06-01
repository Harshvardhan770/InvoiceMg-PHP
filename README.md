# InvoiceMg-PHP

A full-featured, web-based **Invoice Management System** built with PHP and MySQL. It allows businesses to create and manage invoices, quotes, and receipts, track customers and products, manage system users, and export invoice data — all through a clean AdminLTE-powered dashboard UI.

---

## Features

- **Authentication** — Secure login system with session-based access control; passwords stored as MD5 hashes.
- **Dashboard** — At-a-glance stats: total sales amount, total invoices, pending (open) bills, due amount, total products, total customers, and paid bills.
- **Invoice Management**
  - Create invoices, quotes, or receipts
  - Auto-incremented invoice numbers with configurable prefix
  - Set invoice date, due date, type, and status (open/paid)
  - Add multiple line items per invoice (product name, quantity, price, discount)
  - Subtotal, discount, shipping, optional VAT/Tax, and total calculation
  - Additional notes field
  - Edit and delete invoices
  - View/print individual invoice
  - Export all invoice data to CSV
- **Customer Management**
  - Add, edit, and delete customers
  - Full billing and shipping address support
  - Select existing customers when creating invoices
- **Product Management**
  - Add, edit, and delete products
  - Products include name, description, and price
  - Select products from a modal when building invoice line items
- **User Management**
  - Add, edit, and delete system users
  - Username, name, email, phone, and password fields
- **Email Support** — Includes PHPMailer integration (`class.phpmailer.php`) for sending invoices via email.
- **Multi-language Support** — `languages/` directory for i18n/localization.
- **Responsive UI** — Built on AdminLTE + Bootstrap 3, with sidebar navigation, DataTables for sortable/searchable lists, and Bootstrap DateTimePicker for date inputs.

---

## Tech Stack

| Layer      | Technology                              |
|------------|-----------------------------------------|
| Backend    | PHP (procedural, MySQLi)               |
| Database   | MySQL                                   |
| Frontend   | HTML, CSS, JavaScript, Bootstrap 3      |
| UI Theme   | AdminLTE                                |
| Tables     | jQuery DataTables                       |
| Email      | PHPMailer                               |
| Date Picker| Bootstrap DateTimePicker + Moment.js    |
| Icons      | Font Awesome 4, Ionicons 2              |

---

## Project Structure

```
InvoiceMg-PHP/
│
├── index.php               # Login page
├── dashboard.php           # Main dashboard with summary stats
│
├── invoice-create.php      # Create new invoice/quote/receipt
├── invoice-edit.php        # Edit an existing invoice
├── invoice-list.php        # List all invoices (with DataTables)
├── invoice.php             # View/print a single invoice
│
├── customer-add.php        # Add a new customer
├── customer-edit.php       # Edit a customer
├── customer-list.php       # List all customers
│
├── product-add.php         # Add a new product
├── product-edit.php        # Edit a product
├── product-list.php        # List all products
│
├── user-add.php            # Add a system user
├── user-edit.php           # Edit a system user
├── user-list.php           # List all system users
│
├── response.php            # AJAX handler for all POST actions (CRUD + login + CSV)
├── functions.php           # Reusable PHP functions (render tables, populate dropdowns, get invoice ID)
├── session.php             # Session/auth check (redirects to login if not authenticated)
├── login.php               # Login redirect logic
├── logout.php              # Session destroy / logout
│
├── header.php              # Main layout header with sidebar navigation (auth-protected)
├── header-login.php        # Minimal header for the login page
├── header_main.php         # Alternate/shared header partial
├── footer.php              # Common footer
│
├── class.phpmailer.php     # PHPMailer library for email sending
│
├── includes/
│   └── config.php          # App configuration (DB credentials, invoice prefix, currency, VAT, date format, etc.)
│
├── DATABASE FILE/          # SQL dump(s) for database setup
├── css/                    # Stylesheets (AdminLTE, Bootstrap, custom styles, DateTimePicker)
├── js/                     # JavaScript files (Bootstrap, DataTables, Moment.js, app scripts)
├── fonts/                  # Web fonts
├── images/                 # UI images (e.g., profile.jpg, company logo)
├── invoices/               # Generated invoice files (PDF/print output storage)
├── downloads/              # CSV export output directory
└── languages/              # Language/localization files
```

---

## Database Schema

The application uses five main tables:

| Table             | Description                                              |
|-------------------|----------------------------------------------------------|
| `users`           | System login accounts (id, name, username, email, phone, password) |
| `invoices`        | Invoice records (invoice #, dates, subtotal, shipping, discount, vat, total, notes, type, status) |
| `customers`       | Per-invoice billing & shipping address snapshot          |
| `store_customers` | Master customer address book (reusable across invoices)  |
| `invoice_items`   | Line items per invoice (product, qty, price, discount, subtotal) |
| `products`        | Product catalog (product_id, product_name, product_desc, product_price) |

---

## Installation & Setup

### Prerequisites

- PHP 7.x or 8.x
- MySQL 5.7+ or MariaDB
- A web server: Apache (XAMPP/WAMP/LAMP) or Nginx
- The `downloads/` and `invoices/` directories must be writable by the web server

### Steps

1. **Clone the repository**

   ```bash
   git clone https://github.com/Harshvardhan770/InvoiceMg-PHP.git
   cd InvoiceMg-PHP
   ```

2. **Create the database**

   In your MySQL client (phpMyAdmin or CLI), create a new database and import the SQL file from the `DATABASE FILE/` folder:

   ```sql
   CREATE DATABASE invoice_db;
   USE invoice_db;
   SOURCE "DATABASE FILE/<filename>.sql";
   ```

3. **Configure the application**

   Open `includes/config.php` and update the following constants to match your environment:

   ```php
   define('DATABASE_HOST', 'localhost');
   define('DATABASE_USER', 'your_db_user');
   define('DATABASE_PASS', 'your_db_password');
   define('DATABASE_NAME', 'invoice_db');

   define('INVOICE_PREFIX', 'INV-');      // e.g. INV-1001
   define('INVOICE_INITIAL_VALUE', 1001); // Starting invoice number

   define('CURRENCY', '$');               // Currency symbol
   define('DATE_FORMAT', 'DD/MM/YYYY');   // Date format

   define('ENABLE_VAT', true);            // Enable/disable VAT/Tax
   define('VAT_RATE', 20);               // VAT percentage
   define('VAT_INCLUDED', false);         // Whether VAT is included in price

   define('COMPANY_LOGO', 'images/logo.png'); // Path to your company logo
   ```

4. **Set directory permissions**

   ```bash
   chmod 777 downloads/
   chmod 777 invoices/
   ```

5. **Place files in your web server root**

   Copy the project folder into your server's document root (e.g., `htdocs/` for XAMPP, `www/` for WAMP).

6. **Access the application**

   Open your browser and navigate to:
   ```
   http://localhost/InvoiceMg-PHP/
   ```

7. **Log in**

   Use the credentials stored in the `users` table of your database. If the SQL dump includes a default user, check the dump file. Otherwise, insert a user manually:

   ```sql
   INSERT INTO users (name, username, email, phone, password)
   VALUES ('Admin', 'admin', 'admin@example.com', '0000000000', MD5('yourpassword'));
   ```

---

## Usage Overview

After logging in you will be taken to the **Dashboard**.

**Creating an Invoice:**
1. Go to Invoices → Create Invoice in the sidebar.
2. Fill in the invoice number (auto-populated), dates, type (Invoice/Quote/Receipt), and status.
3. Enter customer billing and shipping details, or click "Select Existing Customer" to pick from your customer list.
4. Add line items — type a product description or use "select a product" to pick from the product catalog.
5. Enter quantities, prices, and optional discounts per line.
6. Optionally add shipping cost and notes.
7. Click "Create Invoice".

**Exporting to CSV:**
- Go to Invoices → Download CSV from the sidebar. The file is saved to the `downloads/` folder and a download link is provided.

---

## Known Limitations / Notes

- Passwords are hashed with **MD5**, which is not considered secure for production use. Consider upgrading to `password_hash()` / `password_verify()` for deployment.
- The `create_invoice` action in `response.php` uses string interpolation in multi-query SQL (not prepared statements). This should be refactored to use prepared statements for all invoice/item inserts before production use.
- The `downloads/` directory stores exported CSV files publicly; consider adding access controls.
- No built-in role-based access control — all logged-in users have full admin access.

---

## License

This project is open source. No explicit license file is included in the repository; refer to the repository owner for usage terms.

---

## Author

**Harshvardhan770** — [GitHub Profile](https://github.com/Harshvardhan770)
