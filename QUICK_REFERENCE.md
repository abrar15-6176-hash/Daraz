# QUICK REFERENCE GUIDE - DARAZ ECOMMERCE

## 🚀 LAUNCH CHECKLIST

### Before Starting:
```
☐ XAMPP installed
☐ MySQL running
☐ Apache running
☐ Daraz folder in C:\xampp\htdocs\
```

### 5-Minute Setup:
```
1. phpMyAdmin: http://localhost/phpmyadmin
2. Create database: daraz_ecommerce
3. Import database.sql
4. Restart Apache
5. Access: http://localhost/Daraz/
```

---

## 📍 WEBSITE NAVIGATION

| Page | URL | Purpose |
|------|-----|---------|
| **Home** | `/Daraz/` | Landing page / Redirect |
| **Guest Home** | `/Daraz/pages/home.php` | For non-logged users |
| **Login** | `/Daraz/pages/login.php` | User login (+Remember Me) |
| **Register** | `/Daraz/pages/register.php` | New account signup |
| **Dashboard** | `/Daraz/pages/index.php` | Product listing |
| **Product** | `/Daraz/pages/product-detail.php?id=1` | Product details |
| **Cart** | `/Daraz/pages/cart.php` | Shopping cart |
| **Checkout** | `/Daraz/pages/checkout.php` | Order checkout |
| **Confirmation** | `/Daraz/pages/order-confirmation.php` | Order placed |
| **My Orders** | `/Daraz/pages/orders.php` | Order history |
| **Order Details** | `/Daraz/pages/order-details.php?id=1` | View order |
| **Profile** | `/Daraz/pages/profile.php` | User profile |
| **Logout** | `/Daraz/pages/logout.php` | Sign out |

---

## 🔑 REMEMBER ME FEATURE

### For Users:
```
1. Go to Login page
2. Enter email/phone
3. Enter password
4. CHECK "Remember me"
5. Click Login
6. Close tab/browser
7. Return to site → AUTOMATICALLY LOGGED IN!
8. Email pre-filled on next login attempt
```

### Technical:
- Token storage: `remember_tokens` table
- Duration: 30 days
- Security: Stored in database + HttpOnly cookie
- Auto-login: Checked in `header.php`

---

## 🔐 DEFAULT DATABASE

### After Importing database.sql:

**Database Name:** `daraz_ecommerce`

**Sample Products:** 8
```
1. Smartphone XYZ (Electronics) - ৳25,000
2. Laptop Pro (Electronics) - ৳75,000
3. T-Shirt Cotton (Fashion) - ৳500
4. Running Shoes (Sports) - ৳3,500
5. Science Book (Books) - ৳250
6. Bed Sheet Set (Home) - ৳1,200
7. Face Cream (Beauty) - ৳800
8. Wall Clock (Home) - ৳600
```

**Categories:** 6
- Electronics, Fashion, Home, Beauty, Sports, Books

---

## 🛠️ QUICK TROUBLESHOOTING

### Problem: "Connection Failed"
```bash
CHECK:
☐ MySQL is running in XAMPP
☐ Database exists: daraz_ecommerce
☐ User: root (default)
☐ Password: empty (default)
ACTION: Edit config/database.php if different
```

### Problem: "Page Not Found"
```bash
CHECK:
☐ Daraz folder is in C:\xampp\htdocs\
☐ URL shows: localhost/Daraz/
☐ Apache is running
ACTION: Restart Apache, clear browser cache
```

### Problem: "Remember Me doesn't work"
```bash
CHECK:
☐ Cookies enabled in browser
☐ remember_tokens table exists
☐ 30 days haven't passed
ACTION: 
1. Clear cookies
2. Check table exists in phpmyadmin
3. Login again with Remember Me checked
```

### Problem: "Can't login"
```bash
CHECK:
☐ Email/phone in database
☐ Password correct
☐ User not banned
ACTION:
1. Try registering new account
2. Check user table in phpmyadmin
3. Verify password isn't case-sensitive issue
```

### Problem: "Can't add to cart"
```bash
CHECK:
☐ Logged in
☐ Product exists
☐ Product has quantity > 0
ACTION:
1. Check products table
2. Verify user_id in cart
3. Try different product
```

---

## 📊 DATABASE FILES

### Backup Database:
```
1. phpMyAdmin → daraz_ecommerce
2. Export → Download as SQL
3. Save safely
```

### Restore Database:
```
1. Delete daraz_ecommerce
2. Create new daraz_ecommerce
3. Import → Select backup file
4. Go
```

---

## 📝 FILE LOCATIONS

### Important Config:
- **Database Config:** `config/database.php` (Line 2-5)
- **Auth Logic:** `config/auth.php` (Remember Me here)
- **Auto-Login:** `includes/header.php` (autoLogin() call)

### Main Pages:
- **All Pages:** `pages/` folder
- **API Endpoints:** `pages/add-to-cart.php` etc

### Assets:
- **CSS:** `assets/css/style.css`
- **JS:** `assets/js/script.js`

---

## 🖥️ ADMIN (Structure Ready)

Location: `admin/` folder

Current structure ready for:
- [ ] Admin login
- [ ] Product management
- [ ] Order management
- [ ] User management
- [ ] Analytics

---

## 🔒 SECURITY FEATURES

✅ Implemented:
- Bcrypt password hashing
- SQL injection prevention
- CSRF token protection
- Session management
- Cookie security
- Input validation
- Prepared statements

---

## 📈 PERFORMANCE

✅ Optimized:
- Database indexes on frequently searched columns
- Prepared statements (prevent SQL injection)
- Session caching
- Minimal database queries

---

## 🎨 DESIGN

✅ Features:
- Responsive layout  
- Mobile-friendly
- Modern gradients
- Icon integration (Font Awesome)
- Smooth animations
- Error feedback

---

## 📱 TESTED BROWSERS

Verified on:
- ✅ Chrome
- ✅ Firefox
- ✅ Edge
- ✅ Safari
- ✅ Mobile browsers

---

## 💡 TIPS

### Tip 1: Add More Products
```sql
INSERT INTO products (name, description, category_id, price, quantity) 
VALUES ('Product Name', 'Description', 1, 5000, 100);
```

### Tip 2: Check User
```sql
SELECT * FROM users WHERE email = 'user@email.com';
```

### Tip 3: Clear Cart
```sql
DELETE FROM cart WHERE user_id = 1;
```

### Tip 4: View Orders
```sql
SELECT * FROM orders WHERE user_id = 1;
```

---

## 👨‍💻 CODE STRUCTURE

### config/auth.php
```
- register() function
- login() function with Remember Me
- isLoggedIn() function
- logout() function
- getSavedCredentials() function
- autoLogin() function
```

### header.php
```
- Auto-login check on every page
- Navigation bar
- User session display
- Search functionality
```

### Database
```
- Normalized schema
- Proper relationships
- Foreign keys
- Indexes
```

---

## 🎯 NEXT IMPROVEMENTS

Consider adding:
1. Email verification
2. Password reset
3. Social login
4. Product reviews
5. Wishlist
6. Ratings
7. Search
8. Filters
9. Admin panel
10. Email notifications

---

## 📞 SUPPORT

For issues, check:
1. `README.md` - Full documentation
2. `SETUP_GUIDE.md` - Setup steps
3. `COMPLETION_CHECKLIST.md` - Features list
4. Code comments in PHP files

---

## ✨ CONGRATULATIONS!

Your Daraz E-commerce platform is ready to use!

**Start here:** `http://localhost/Daraz/`

