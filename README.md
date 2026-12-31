# Outfit Clothing

A PHP + MySQL e-commerce web application for an online clothing store, built to run on XAMPP (Apache + MySQL).

## Features

- **Storefront** — browse products by category: Men, Women, Kids, and Accessories
- **Product details** — dedicated product detail pages
- **Cart** — add to cart and checkout flow (`cart.php`, `cart_process.php`, `order_process.php`)
- **User accounts** — signup, login, logout, and profile pages with hashed passwords (`password_hash`)
- **Admin dashboard** — manage products (CRUD) and view/delete orders
- **Support pages** — FAQ, Contact Us, Privacy Policy, and offers/promotions

## Tech Stack

- PHP (procedural, `mysqli`)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- XAMPP (Apache + PHP + MySQL)

## Project Structure

```
├── index.php / index.html        # Homepage
├── men.php, women.php, kids.php, accessories.php   # Category pages
├── productDetails.php            # Product detail view
├── cart.php, cart_process.php, order_process.php    # Cart & checkout
├── login.php, signup.php, logout.php, profile.php   # Authentication
├── admin_dashboard.php, admin_orders.php, product_crud.php  # Admin tools
├── faq.php, contactus.html, privacy_pol.html         # Info pages
├── db.php                        # Database connection
├── css/                          # Stylesheets
├── images/                       # Product & UI images
└── videos/                       # Media assets
```

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack)

### Setup

1. Clone the repository into your XAMPP `htdocs` folder:
   ```bash
   git clone https://github.com/rvinduattanayake/Outfit-Clothing.git
   ```
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Create a database named `outfit_clothing` in phpMyAdmin.
4. Update database credentials if needed in `db.php` (defaults to XAMPP's `root` user with no password).
5. Set the admin password. This prints a new random password for the `admin` login:
   ```bash
   C:\xampp\php\php.exe reset_admin_password.php
   ```
   Log in with it, then change it on the admin profile page.
6. Visit `http://localhost/Outfit-Clothing/` (or `Outfit _Clothing`, matching your folder name) in your browser.

## License

This project is currently unlicensed.
