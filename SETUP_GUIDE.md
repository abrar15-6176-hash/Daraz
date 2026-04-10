# SETUP INSTRUCTIONS FOR DARAZ E-COMMERCE PLATFORM

## Quick Setup (5 Steps)

### Step 1: Start XAMPP
```
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
```

### Step 2: Create Database
```
1. Open browser: http://localhost/phpmyadmin
2. Click "New" (left sidebar)
3. Database name: daraz_ecommerce | Collation: utf8_general_ci | Click Create
4. Click on daraz_ecommerce database
5. Click "Import" tab
6. Choose File: database.sql (from project folder)
7. Click Go
```

### Step 3: Copy Project Folder
```
1. Copy "Daraz" folder to: C:\xampp\htdocs\
2. Ensure structure is: C:\xampp\htdocs\Daraz\
```

### Step 4: Access Website
```
1. Open Browser
2. Go to: http://localhost/Daraz/
3. You'll be redirected to login/register
```

### Step 5: Test Features
```
1. Register new account
2. Check "Remember me" and login
3. Browse products
4. Add to cart
5. Proceed to checkout
6. View orders
```

---

## File Locations

```
Project Root: C:\Users\ASUS\Desktop\Daraz\

Key Files:
├── database.sql          ← Import this to MySQL
├── config/
│   ├── database.php      ← Database connection (change if needed)
│   └── auth.php          ← Authentication logic
├── pages/
│   ├── login.php         ← Login with Remember Me
│   ├── register.php      ← User registration
│   ├── index.php         ← Product dashboard
│   └── ... (other pages)
```

---

## Database Configuration

### File: config/database.php

Current settings:
```php
DB_HOST: localhost
DB_USER: root
DB_PASS: (empty)
DB_NAME: daraz_ecommerce
```

**To change credentials:**
1. Open `config/database.php`
2. Edit these lines:
   ```php
   define('DB_HOST', 'your_host');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'your_database');
   ```

---

## Remember Me Feature

### How to Use:
1. Go to Login page
2. Enter email/phone and password
3. **Check "Remember me" checkbox**
4. Click Login
5. Next time, your email will be pre-filled
6. Token valid for 30 days

### Technical Details:
- Tokens stored in: `remember_tokens` table
- Cookie name: `remember_token` & `remember_email`
- Expiration: 30 days
- Security: HttpOnly cookies, database-backed

---

## Sample Test Data

After database import, these are available:

### Users:
Create your own via registration page

### Products:
```
1. Smartphone XYZ - ৳25,000
2. Laptop Pro - ৳75,000
3. T-Shirt Cotton - ৳500
4. Running Shoes - ৳3,500
5. Science Book - ৳250
6. Bed Sheet Set - ৳1,200
7. Face Cream - ৳800
8. Wall Clock - ৳600
```

### Categories:
- Electronics
- Fashion
- Home
- Beauty
- Sports
- Books

---

## Main Features

### ✅ Authentication
- Register → Login → Logout
- Password hashing (bcrypt)
- Session management
- CSRF protection

### ✅ Shopping
- Browse products
- View details
- Add to cart
- Update quantities
- Remove items
- Checkout

### ✅ Orders
- Place orders
- Choose delivery method
- Select payment option
- View order history
- Track orders

### ✅ Account
- View profile
- Update information
- Change details
- Security settings

### ✅ Security
- Remember me tokens
- Session authentication
- SQL injection prevention
- Input validation
- Password hashing

---

## Troubleshooting

### Issue: "Connection failed"
```
Solution:
1. Check MySQL is running
2. Verify database credentials in config/database.php
3. Ensure database is created
```

### Issue: "Page not found"
```
Solution:
1. Verify project folder is in C:\xampp\htdocs\
2. Check URL: http://localhost/Daraz/pages/login.php
3. Restart Apache
```

### Issue: "Remember Me not working"
```
Solution:
1. Enable cookies in browser
2. Check remember_tokens table exists
3. Verify token hasn't expired (30 days)
4. Clear browser cache and cookies
```

### Issue: "Can't add to cart"
```
Solution:
1. Ensure you're logged in
2. Check cart table exists in database
3. Verify product exists
4. Try logging out and in again
```

---

## User Roles

### 1. Buyers
- Register/Login
- Browse products
- Shop & checkout
- Track orders

### 2. Sellers (Ready for implementation)
- Manage products
- View sales
- Process orders
- Update inventory

### 3. Admin (Ready for implementation)
- Manage all users
- View reports
- System settings
- Approve sellers

---

## Navigation URLs

| Page | URL |
|------|-----|
| Home | http://localhost/Daraz/ |
| Login | http://localhost/Daraz/pages/login.php |
| Register | http://localhost/Daraz/pages/register.php |
| Dashboard | http://localhost/Daraz/pages/index.php |
| Cart | http://localhost/Daraz/pages/cart.php |
| Checkout | http://localhost/Daraz/pages/checkout.php |
| Orders | http://localhost/Daraz/pages/orders.php |
| Profile | http://localhost/Daraz/pages/profile.php |

---

## Database Tables

```sql
1. users                - User registration data
2. sellers             - Seller information
3. categories          - Product categories
4. products            - Product listings
5. cart                - Shopping cart items
6. orders              - Customer orders
7. order_items         - Items in each order
8. remember_tokens     - Remember me tokens
9. reviews             - Product reviews
10. wishlist           - Saved items
```

---

## Database Backups

### To Backup:
```
1. phpMyAdmin → daraz_ecommerce
2. Export → Go
3. Save as database_backup.sql
```

### To Restore:
```
1. phpMyAdmin → daraz_ecommerce
2. Import → Choose backup file
3. Click Go
```

---

## Security Checklist

- ✅ Passwords hashed (bcrypt)
- ✅ SQL injection prevented
- ✅ CSRF tokens enabled
- ✅ Session management
- ✅ Cookie security
- ✅ Input validation
- ✅ Error handling

---

## Next Steps

### Phase 2 Features:
1. Admin panel
2. Seller dashboard
3. Product reviews
4. Wishlist
5. Search functionality
6. Advanced filters
7. Email notifications
8. Payment gateway
9. Analytics
10. Mobile app

---

## Contact

For issues or questions, edit the respective PHP files or check database schema.

**Structure Last Updated:** 2024
