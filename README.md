<<<<<<< HEAD
# ☕ Cafelio — Cafe Management System

A complete, fully-functional cafe management system built with **HTML, CSS, JavaScript (AJAX)** on the frontend and **PHP & MySQL** on the backend. 

## 🚀 Getting Started

1. Import the `database.sql` file into your MySQL database (e.g., using phpMyAdmin) to create the `cafe_db` database and populate it with sample data.
2. Ensure the project folder is hosted on a local web server with PHP support (like XAMPP, WAMP, or MAMP) inside the `htdocs` or `www` directory.
3. Open `index.html` in your browser via the local server URL (e.g., `http://localhost/sudarshan/index.html`).

### Demo Credentials
| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Admin |
| sarah | sarah123 | Barista |
| raj | raj123 | Cashier |
| priya | priya123 | Manager |

---

## 📦 Features

### 🔐 Authentication
- Login / Register with form validation
- Secure PHP session management
- "Remember me" via browser cookies (30-day expiry)
- Role-based access (Admin, Manager, Barista, Cashier)

### 📊 Dashboard
- Live stats: orders today, revenue, pending orders, total customers
- Day-over-day comparison
- Recent orders feed
- Top selling items of the day
- Quick action buttons

### 🧾 Orders
- View all orders with filter tabs (All / Pending / Preparing / Ready / Completed)
- Detailed order view with status update
- Delete orders
- Pending badge count in sidebar

### 🛒 Point of Sale (POS)
- Browse menu by category with search
- Add items to cart, adjust quantities
- Select customer (or walk-in)
- Choose order type: Dine-in / Takeaway / Delivery
- Payment method: Cash / Card / UPI
- 5% tax calculation
- Place order and save securely to the database

### 🍽️ Menu Management
- Full CRUD — Add / Edit / Delete items
- Toggle availability on/off
- Category and text search filters
- Tags system
- Emoji icons per category

### 👥 Customers
- Add / Edit / Delete customers
- Phone, email, address, notes
- Order count and total spend tracking (auto-updated on order)

### 👤 Staff Management
- Add / Edit / Delete staff
- Role badges (Admin, Manager, Barista, Cashier)
- Username-based login credentials

### 📈 Reports
- Period selector: Today / This Week / This Month
- Revenue summary stats
- Daily revenue bar chart (7 days)
- Top-selling items
- Revenue by category (pie chart)
- Payment method breakdown
- Order type breakdown

---

## 🏗️ Architecture

```text
cafe-management/
├── index.html          # Main single-page app
├── database.sql        # MySQL database schema and seed data
├── api/                # PHP Backend Endpoints
│   ├── db.php          # PDO Database connection
│   ├── auth.php        # Authentication & Sessions
│   ├── analytics.php   # Dashboard and reports data
│   ├── customers.php   # Customer CRUD
│   ├── menu.php        # Menu CRUD
│   ├── orders.php      # Orders CRUD
│   └── users.php       # Staff CRUD
├── css/
│   └── style.css       # Full custom CSS
└── js/
    ├── db.js           # AJAX wrapper for the PHP API
    ├── auth.js         # Login / Register / Sessions
    ├── app.js          # App init, routing, helpers, toast
    ├── dashboard.js    # Dashboard stats and widgets
    ├── orders.js       # Order list, filter, detail, status update
    ├── pos.js          # Point-of-sale, cart management
    ├── menu.js         # Menu CRUD with category filter
    ├── customers.js    # Customer CRUD
    ├── users.js        # Staff CRUD
    └── reports.js      # Analytics and charts
```

## 🎨 Design

- **Fonts**: Playfair Display (headings) + DM Sans (body) + DM Mono (numbers/code)
- **Palette**: Warm espresso browns, caramel gold, sage green accents
- **Aesthetic**: Warm editorial cafe — refined, inviting, professional
- **Responsive**: Mobile-friendly with collapsible sidebar

## 🔄 Data Persistence

Data is persistently stored in a **MySQL database** and accessed securely via **PHP APIs (AJAX)**.

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, Vanilla JS (ES8 Async/Await)
- **Backend API**: PHP 8+
- **Database**: MySQL (PDO)
- **Libraries**: Bootstrap 5.3 (Modal/Utilities), Bootstrap Icons, jQuery 3.7
- **Typography**: Google Fonts
=======
# Cafelio-Cafe-Management-System-
A web-based Cafe Management System built using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap for managing orders, menu items, customers, and billing.
>>>>>>> 0a5773a1e27c8d5b1182a3d0af2257bbea377fac
