# Daraz E-commerce Platform - Complete Setup Guide

## Project Overview
Daraz is a fully functional e-commerce platform built with PHP, MySQL, HTML, CSS, and JavaScript. It includes authentication, session management, cookies, "Remember Me" functionality, shopping cart, checkout system, and more.

## Features Implemented

### 1. Authentication & Security
- ✅ User Registration with validation
- ✅ Secure Login with password hashing (bcrypt)
- ✅ Session Management
- ✅ Cookie-based Authentication
- ✅ **Remember Me** functionality (30-day token)
- ✅ CSRF Token Protection
- ✅ Automatic login via remember token
- ✅ User logout with session/cookie clearing

### 2. User Features
- ✅ User Profile Management
- ✅ Shopping Cart (Add, Update, Remove items)
- ✅ Product Browsing with categories
- ✅ Product Details View
- ✅ Checkout & Order Placement
- ✅ Order Tracking
- ✅ Order History

### 3. E-commerce Features
- ✅ Product Catalog (8+ sample products)
- ✅ Category System (Electronics, Fashion, Home, Beauty, Sports, Books)
- ✅ Product Filtering
- ✅ Shopping Cart Management
- ✅ Checkout Process
- ✅ Payment Method Selection (Cash on Delivery, Cards, bKash, Nagad, Rocket)
- ✅ Order Confirmation
- ✅ Price Display & Currency Formatting

### 4. Database Features
- ✅ Complete MySQL Database Schema
- ✅ User Table with password hashing
- ✅ Products Table
- ✅ Cart Table
- ✅ Orders & Order Items Tables
- ✅ Remember Tokens Table
- ✅ Sellers & Categories Tables
- ✅ Reviews & Wishlist Tables (structure ready)

## Installation Steps

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

### Step 2: Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "New" at the top left
3. Create New Database: `daraz_ecommerce`
4. Import the database.sql file:
   - Go to the daraz_ecommerce database
   - Click "Import"
   - Select `database.sql` from `c:\Users\ASUS\Desktop\Daraz\database.sql`
   - Click "Go"

### Step 3: Project Setup
1. Copy the Daraz folder to your XAMPP htdocs folder:
   - `C:\xampp\htdocs\Daraz`
2. Make sure all files are in the correct location

### Step 4: Access the Application
- **Home Page:** http://localhost/Daraz/pages/home.php
- **Login:** http://localhost/Daraz/pages/login.php
- **Register:** http://localhost/Daraz/pages/register.php
- **Dashboard:** http://localhost/Daraz/pages/index.php

## File Structure

```
Daraz/
├── config/
│   ├── database.php          # Database connection & configuration
│   └── auth.php              # Authentication class with Remember Me
├── includes/
│   ├── header.php            # Navigation header
│   └── footer.php            # Footer
├── pages/
│   ├── home.php              # Home page (unauthenticated)
│   ├── login.php             # Login page with Remember Me
│   ├── register.php          # Registration page
│   ├── index.php             # Dashboard (product listing)
│   ├── product-detail.php    # Product details page
│   ├── cart.php              # Shopping cart
│   ├── checkout.php          # Checkout page
│   ├── order-confirmation.php # Order confirmation
│   ├── order-details.php     # Order details view
│   ├── orders.php            # My orders page
│   ├── profile.php           # User profile
│   ├── logout.php            # Logout
│   ├── add-to-cart.php       # Cart API
│   ├── update-cart.php       # Cart update API
│   └── remove-from-cart.php  # Cart remove API
├── assets/
│   ├── css/
│   │   └── style.css         # Styling
│   ├── js/
│   │   └── script.js         # JavaScript functions
│   └── images/               # Images folder
├── admin/                    # Admin panel (structure ready)
├── database.sql              # Database schema
└── README.md                 # This file
```

## Default Test Credentials

After importing the database, you can create your own account or use sample data.

### Sample Database includes:
- 6 Product Categories
- 8 Sample Products
- Pre-configured sellers table

## Remember Me Implementation

### How It Works:
1. User checks "Remember me" checkbox during login
2. A secure token is generated and stored in database
3. Token is also stored in browser cookie (30 days)
4. On next visit, if token exists and is valid, user is automatically logged in
5. Token expires after 30 days

### Files Involved:
- `config/auth.php` - Remember token creation, verification
- `pages/login.php` - Remember me checkbox & saved credentials
- `includes/header.php` - Auto-login on every page load

## Security Features

1. **Password Security**
   - Passwords hashed with bcrypt (PASSWORD_BCRYPT)
   - Secure password verification

2. **Session Security**
   - Session tokens for CSRF protection
   - Sessions stored server-side

3. **Cookie Security**
   - HttpOnly flag on remember tokens
   - Secure flag for HTTPS (can enable)
   - SameSite protection

4. **Input Validation**
   - Email validation
   - Phone number format validation
   - SQL injection prevention (prepared statements)

5. **SQL Injection Prevention**
   - All queries use prepared statements with parameterized queries
   - No direct SQL concatenation

## Important Database Tables

### users
- Stores user registration data
- Email and phone are unique
- Password is hashed

### cart
- User shopping cart items
- Links users to products
- Quantity tracking

### orders
- Order history
- Payment method & address
- Order status tracking

### remember_tokens
- Tokens for "Remember Me" functionality
- Expiration date for security
- Links to user ID

### products
- Product information
- Category and seller relationships
- Price and stock info

## How to Add Products

1. Open phpMyAdmin
2. Go to `daraz_ecommerce` database
3. Click on `products` table
4. Click "Insert" to add new products

Example Product Data:
```
name: "Product Name"
description: "Product description"
category_id: 1-6 (Electronics=1, Fashion=2, etc.)
price: 5000
quantity: 100
rating: 4.5 (optional)
reviews: 50 (optional)
```

## Troubleshooting

### Database Connection Error
- Make sure MySQL is running in XAMPP
- Check database.php for correct credentials
- Verify database was created correctly

### Login Issues
- Clear browser cookies and cache
- Check if user exists in database
- Verify password is entered correctly

### Remember Me Not Working
- Check cookies are enabled in browser
- Verify remember_tokens table exists
- Check token hasn't expired

###404 Not Found
- Ensure folder structure matches
- Verify paths in configuration files
- Check XAMPP is serving from correct directory

## Next Steps to Enhance

1. Add Admin Panel for product management
2. Implement payment gateway integration
3. Add email notifications
4. Create seller dashboard
5. Implement product reviews and ratings
6. Add wishlist functionality
7. Implement search functionality
8. Add social login (Facebook, Google)
9. Mobile app development
10. Analytics and reporting

## Contact & Support

For issues or questions, please refer to the code comments or check the database schema.

---

**Version:** 1.0  
**Last Updated:** 2024  
**Created for:** Daraz Bangladesh E-commerce Platform
