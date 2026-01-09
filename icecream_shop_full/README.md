# Ice Cream Shop — Extended (Cart + Orders + Auth + Coupons + Reports)

This package keeps your original functionality and **adds**:
- Add to Cart, Update Cart, Apply Coupon
- Checkout, Place Order, Order Success + HTML Invoice (print/download PDF via browser)
- User Registration/Login/Logout and Order History
- Admin: Orders list, View/Update Status, Coupons CRUD, Messages, Reports (Chart.js)
- Optional Custom Ice Cream Builder

## 1) Prerequisites
- PHP 7.4+
- MySQL (e.g., XAMPP/MAMP/LAMP)
- Place this project folder under your web root, e.g. `htdocs/icecream_shop_full`

## 2) Database Setup
1. Create DB and original tables you already had:
```sql
CREATE DATABASE icecream_shop;
USE icecream_shop;
CREATE TABLE flavors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(5,2),
  image VARCHAR(255)
);
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  message TEXT
);
```
2. (Optional) Insert sample flavors/messages you used earlier.
3. Run **schema updates** from `schema_updates.sql` to add users/orders/coupons tables.

## 3) Configure DB
Edit `connect.php` with your MySQL username/password if needed.

## 4) Usage
- Public pages: `index.php`, `menu.php`, `contact.php`
- Cart: `cart.php` → `checkout.php` → `place_order.php` → `order_success.php` → `invoice.php?id=...`
- User: `user_register.php`, `user_login.php`, `profile.php`, `user_logout.php`
- Admin: `admin_login.php` (admin/12345), `admin.php` → Orders/Coupons/Messages/Reports

## 5) Notes
- Images go in `/images`. Use the same filenames as in DB (e.g., `vanilla.jpg`).
- To test coupons: use `ICE10` or `WELCOME15`.
- Reports page uses Chart.js via CDN; it requires internet when viewing that page.
- Security: Public demo uses simple escaping and `password_hash`. For production, prefer prepared statements and CSRF protection.

Enjoy! 🍦
