# Stripe Checkout Demo

A lightweight PHP and MariaDB/MySQL demo showcasing a direct **EUR Stripe Checkout** payment flow, payment record logging, a payment confirmation page, and a basic admin panel backed by `demostripecheckout_db`.

This repository is a minimal sandbox demo and companion preview to the full **Stripe Payment Suite** by **4webHUB** (`https://stripesuite.4webhub.com/`).

---

## Features

* **Front Page (`index.html`):** Overview of the demo sandbox, database structure, and navigation to the checkout flow, demo admin panel, and full suite demo.
* **Stripe Checkout Flow (`core/stripe_checkout.php`):** Validates the submitted EUR amount, converts it to integer cents, creates a Stripe Checkout Session (`mode => 'payment'`, `currency => 'eur'`), records the payment in `payments`, and redirects to Stripe Checkout.
* **Payment Confirmation (`success.php`):** Verifies the Stripe Checkout Session ID (`cs_...`), confirms `payment_status === 'paid'`, updates the `payments` record, and displays a payment summary.
* **Basic Admin Panel (`admin/`):** Session-protected admin dashboard (`admin/index.php`) to view payments, mark pending payments as paid, delete records, and read about the full suite (`admin/about.php`).
* **SQL Dump Included (`demostripecheckout_db.sql`):** Pre-structured database schema for `demostripecheckout_db` (`admins` and `payments` tables).

---

## Project Structure (Typical Layout)

```text
demostripecheckout/
├── admin/
│   ├── index.php           # Admin payments dashboard
│   ├── about.php           # Demo vs. Stripe Payment Suite overview
│   ├── login.php           # Admin login
│   └── logout.php          # Session logout
├── config/
│   └── config.php          # DB & Stripe API configuration (keep out of git)
├── core/
│   └── stripe_checkout.php # Creates Stripe Checkout Session & inserts payment row
├── db/
│   └── db.php              # PDO database connection
├── vendor/                 # Composer dependencies (stripe/stripe-php)
├── demostripecheckout_db.sql # Database schema & sample dump
├── index.html              # Landing / overview page
├── pay.php                 # Checkout amount form
├── success.php             # Post-checkout verification & receipt view
└── cancel.php              # Cancelled checkout view
