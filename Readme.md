# TechHub Inventory Management System

## Quick Setup Guide

### Prerequisites
- XAMPP or WAMP installed
- PHP 7.4 or higher
- MySQL installed and running

---

## Step 1: Database Setup

1. **Open phpMyAdmin**
   - Go to `http://localhost/phpmyadmin`

2. **Initialize Database**
   - Navigate to: `http://localhost/iti-project/config/init_db.php`
   - You should see: "✓ Database initialized successfully!"
   - This creates all tables and adds default users

---

## Step 2: File Structure


---

## Step 3: Access the Application

### Start XAMPP
1. Open XAMPP Control Panel
2. Start Apache and MySQL

### Access Application
- **Home Page**: `http://localhost:8080/iti-project/`
- **Admin Dashboard**: `http://localhost/iti-project/index.php?page=dashboard`

---

## Step 4: Default Login Credentials

### Demo Accounts:

**Admin Account**
- Username: `admin`
- Password: `admin123`
- Role: Full access to everything

**Product Manager**
- Username: `manager`
- Password: `manager123`
- Role: Can add products, view orders

**Customer Account**
- Username: `john_customer`
- Password: `customer123`
- Role: Can place orders, view their orders

---

## Step 5: LAN Access (For Other Laptops)

### Find Your Server IP Address

**On Windows (Server Laptop):**
1. Open Command Prompt
2. Type: `ipconfig`
3. Look for "IPv4 Address" (usually 192.168.x.x)

**Example**: `192.168.1.10`

### Access from Other Laptops

From any laptop on the same network, open browser and go to:


Replace `192.168.1.10` with your actual server IP address.

---

## User Roles & Permissions

### 🔒 Admin
- ✅ View Dashboard
- ✅ Add Products
- ✅ Approve/Reject Orders
- ✅ Manage Users
- ✅ Change order status

### 📦 Manager
- ✅ View Dashboard
- ✅ Add Products
- ✅ View Orders
- ❌ Cannot approve orders
- ❌ Cannot manage users

### 👤 Customer
- ✅ Browse Products
- ✅ Place Orders
- ✅ View Own Orders
- ✅ Track Order Status
- ❌ Cannot add products
- ❌ Cannot approve orders

---

## Key Features

### 🏠 Home Page
- Hero section with call-to-action
- Featured products showcase
- How it works section
- System statistics
- Professional design

### 📦 Product Management
- Browse all products with search and filter
- 10 pre-loaded products (Electronics, Accessories, etc.)
- Product images (placeholder images)
- Stock tracking
- Low stock warnings

### 🛒 Order Management
- Add products to cart
- Place orders with notes
- View order history
- Track order status
- Admin approval workflow

### 👥 User Management
- Customer registration
- Role-based access control
- User profiles
- Password management

### 📊 Dashboard
- Real-time statistics
- Recent orders table
- Recent products table
- Order completion rate
- Quick actions

---

## Pre-loaded Products (10 items)

1. **Dell Laptop Pro** - $1,299.99 (15 stock) - Electronics
2. **Apple Magic Mouse** - $79.99 (45 stock) - Accessories
3. **USB-C Hub Adapter** - $49.99 (120 stock) - Accessories
4. **Mechanical Keyboard RGB** - $129.99 (35 stock) - Peripherals
5. **4K Monitor 27"** - $399.99 (22 stock) - Electronics
6. **Wireless Headphones** - $199.99 (60 stock) - Audio
7. **Portable SSD 1TB** - $89.99 (80 stock) - Storage
8. **Phone Stand Adjustable** - $19.99 (200 stock) - Accessories
9. **Webcam 4K Pro** - $149.99 (40 stock) - Electronics
10. **Laptop Cooling Pad** - $39.99 (95 stock) - Accessories

---

## Order Workflow

### For Customers:
1. Login or Register
2. Browse Products (Inventory page)
3. Add items to cart (Place Order page)
4. Submit order with optional notes
5. Order appears as "Pending"
6. Wait for admin approval
7. Track order status

### For Admin:
1. Login as Admin
2. Go to "Approve Orders"
3. Review pending orders
4. Click ✅ to approve or ❌ to reject
5. Update order status (Approved → Shipped → Completed)
6. Customer sees updates in real-time

---

## Networking Setup

### Cisco Packet Tracer Integration
The project is designed to work with:
- **Server Laptop IP**: 192.168.1.10
- **Client Laptops**: 192.168.1.11, 192.168.1.12, etc.
- **Subnet Mask**: 255.255.255.0
- **Router**: Cisco Router configured with DHCP or Static IPs

### Testing Network Access:
1. From client laptop: `ping 192.168.1.10`
2. If ping successful, try: `http://192.168.1.10/iti-project/`
3. If page doesn't load, check firewall settings

### Firewall Configuration:
- Allow HTTP (port 80)
- Allow HTTPS (port 443)
- Allow MySQL (port 3306) if accessing from network

---

## Important Notes

### 1. Database Initialization
- Run `config/init_db.php` only ONCE
- This creates all tables and adds default users
- If you need to reset: Delete database and run again

### 2. Session Management
- Sessions are stored server-side (PHP default)
- Logout clears session
- Each user can only be logged in once

### 3. Image URLs
- Products use placeholder images from `via.placeholder.com`
- You can replace with real image URLs
- Format: `https://via.placeholder.com/300x200?text=Product+Name`

### 4. Security Notes (for local use):
- Passwords are hashed with bcrypt
- SQL injection is prevented with prepared statements
- Use HTTPS when deploying to public

---

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify credentials in `config/db.php`
- Ensure database is created

### Page Not Found
- Check file path in `index.php`
- Verify `router.php` is in root directory
- Clear browser cache

### LAN Access Not Working
- Verify server IP: `ipconfig` on server
- Check firewall: Allow HTTP traffic
- Try: `ping server_ip` from client laptop
- Check if XAMPP is running

### Login Not Working
- Verify credentials (case-sensitive for username)
- Check if user exists in database
- Clear browser cookies and try again

---

## Next Steps

### To Customize:
1. Modify colors in `includes/header.php` (CSS variables)
2. Add more products through the Add Product page
3. Customize product categories
4. Update footer information

### To Deploy:
1. Use IIS or Apache web server
2. Configure DNS or IP address
3. Set up SSL certificate (HTTPS)
4. Create regular database backups

### To Scale:
1. Optimize database queries
2. Add caching layer
3. Implement API endpoints
4. Add more user roles

---

## File Descriptions

| File | Purpose |
|------|---------|
| `index.php` | Main router - handles all page requests |
| `config/db.php` | Database connection and query helpers |
| `config/init_db.php` | Creates database and tables |
| `includes/header.php` | Navigation bar and styling |
| `includes/footer.php` | Footer and closing HTML |
| `auth/login.php` | Login form and authentication |
| `auth/register.php` | New user registration |
| `pages/home.php` | Landing page with hero section |
| `pages/dashboard.php` | Admin statistics and overview |
| `pages/inventory.php` | Product browsing |
| `pages/place-order.php` | Order creation with cart |
| `pages/my-orders.php` | Customer order history |
| `pages/approve-orders.php` | Admin order approval interface |

---

## Support

For issues or questions, check:
1. Browser console (F12) for errors
2. PHP error logs
3. MySQL error logs
4. This README file

---

**Version**: 1.0  
**Last Updated**: 2026-05-12  
**Developed For**: ITI Project - Inventory Management System
