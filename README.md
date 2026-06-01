<div align="center">
  <img src="https://as2.ftcdn.net/v2/jpg/06/68/38/09/1000_F_668380954_3krhgtwcZr7nGROtEYJgzdQgOkd20APK.jpg" alt="Imperial Rost Aesthetic Coffee" width="100%" style="border-radius: 15px; border: 2px solid #cba258; margin-bottom: 20px;">
  
  <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=00704A,1e3932,cba258&height=250&section=header&text=IMPERIAL_ROST_&fontSize=70&fontColor=ffffff&fontAlignY=35&desc=PREMIUM%20COFFEE%20ECOSYSTEM&descAlignY=55&descAlign=50" alt="Banner" width="100%" style="border-radius: 15px;">
  
  <br><br>

  <h1 align="center" style="color: #00704A;">IMPERIAL ROST // ENTERPRISE EDITION</h1>
  <p align="center" style="color: #6c757d; font-size: 16px;">
    <strong>NEXT-GEN COFFEE E-COMMERCE & MANAGEMENT SYSTEM</strong>
    <br>
    <i>Premium Aesthetics • High-Speed Performance • Robust Backend</i>
  </p>

  <p align="center">
    <a href="#-system-overview" style="color: #cba258; text-decoration: none;"><b>Overview</b></a> •
    <a href="#-core-modules" style="color: #cba258; text-decoration: none;"><b>Modules</b></a> •
    <a href="#-deep-code-analysis" style="color: #cba258; text-decoration: none;"><b>Deep Analysis</b></a> •
    <a href="#-tech-stack" style="color: #cba258; text-decoration: none;"><b>Stack</b></a> •
    <a href="#-initialization-protocol" style="color: #cba258; text-decoration: none;"><b>Deploy</b></a> •
    <a href="#%EF%B8%8F-database-setup--query" style="color: #cba258; text-decoration: none;"><b>Database</b></a>
  </p>

  <hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

  <p align="center">
    <img src="https://img.shields.io/badge/PHP_8.x-00704A?style=for-the-badge&logo=php&logoColor=cba258" alt="PHP" />
    <img src="https://img.shields.io/badge/MySQL-00704A?style=for-the-badge&logo=mysql&logoColor=cba258" alt="MySQL" />
    <img src="https://img.shields.io/badge/Bootstrap_5-00704A?style=for-the-badge&logo=bootstrap&logoColor=cba258" alt="Bootstrap" />
    <img src="https://img.shields.io/badge/JavaScript-00704A?style=for-the-badge&logo=javascript&logoColor=cba258" alt="JS" />
  </p>
</div>

<br>

## <span style="color: #00704A;">🏢 SYSTEM OVERVIEW</span>

Welcome to **Imperial Rost**—a digital-first, premium coffee shop architecture. Engineered to provide an elite, buttery-smooth user experience while maintaining a robust, high-performance administrative core for enterprise management.

<hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

## <span style="color: #00704A;">⚙️ CORE MODULES</span>

<table>
  <tr>
    <td width="50%" valign="top">
      <h3 style="color: #00704A;">🛒 USER INTERFACE</h3>
      <ul>
        <li><b>Dynamic Rendering:</b> Real-time grid structures for immersive product browsing.</li>
        <li><b>Smart State Cart:</b> Persistent session-based cart operations with AJAX.</li>
        <li><b>Reservation Matrix:</b> Advanced UI for precise table plotting and booking.</li>
        <li><b>Live Telemetry:</b> Track order state changes instantly.</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3 style="color: #cba258;">🛡️ ADMIN DASHBOARD</h3>
      <ul>
        <li><b>Data Analytics:</b> High-level dashboard for sales and user metrics.</li>
        <li><b>Inventory Override:</b> Full CRUD permissions for menu augmentation.</li>
        <li><b>Order Routing:</b> One-click state manipulation for active orders.</li>
        <li><b>Role-Based Access:</b> Secure pathways protecting administrative systems.</li>
      </ul>
    </td>
  </tr>
</table>

<hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

## <span style="color: #00704A;">📊 DEEP CODE ANALYSIS</span>

> *Technical insights extracted from the core engine files (`cart.php`, `checkout.php`, `dashboard.php`, `rewards.php`).*

### <span style="color: #cba258;">1. Advanced Cart & Checkout Engine</span>
- **AJAX-Driven Updates:** Cart quantities dynamically scale via asynchronous `fetch` protocols. Subtotals, an automatic **8% tax bracket**, and grand totals recalculate instantaneously.
- **Payment Gateway Matrix:** Comprehensive support—*Cash on Delivery*, *Credit/Debit Card*, and *Online Payment*.
- **Seamless Database Pipeline:** Translates ephemeral `$_SESSION['cart']` arrays directly into secure relational SQL ledgers (`orders`, `order_items`) upon execution.

### <span style="color: #cba258;">2. Admin Analytics Engine</span>
- **Live Vitals Tracking:** Instantly calculates and projects core metrics: Inventory, Lifetime Orders, Active Operatives, Gross Sales, and Reservations.
- **Automated Priority Alerts:** Employs dynamic warning banners when pending orders or reservations require immediate operative intervention.
- **Time-Aware Rendering:** Features custom `time_ago()` and `format_price()` algorithms for relative transaction timelines and localized currency projections.

### <span style="color: #cba258;">3. Customer Loyalty Program</span>
- **Algorithmic Point Economics:** Users organically earn **1 Reward Point per ₹10 spent**.
- **Tiered Progression Perks:** Professional timeline mechanism detailing "Birthday Rewards" and "Exclusive Access." Active sessions dynamically cross-reference the database to display real-time point balances.

<hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

## <span style="color: #00704A;">💻 TECH STACK // VERSIONS</span>

> **Frontend Pipeline:** HTML5 | CSS3 | JS (ES6+) | Bootstrap 5  
> **Backend Server:** PHP 8.x  
> **Data Layer:** MySQL (Relational Mapping)  
> **Security Protocol:** Bcrypt Hashing | PDO Prepared Statements  

<hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

## <span style="color: #00704A;">🚀 INITIALIZATION PROTOCOL</span>

Deploying **Imperial Rost** on local environments:

```bash
# [1] CLONE REPOSITORY TO LOCAL SERVER
git clone https://github.com/Param-vadher/imperial-rost.git

# [2] ACTIVATE APACHE & MYSQL SERVICES
# Via XAMPP, WAMP, or MAMP Control Interface
# Move repository into C:\xampp\htdocs\Imperial_Rost

# [3] EXECUTE DATABASE BUILD
# Navigate to http://localhost/phpmyadmin and initialize database logic.
```

### 🔑 ROOT ACCESS // ADMIN
| Access Level | Email | Password |
| :--- | :--- | :--- |
| **System Admin** | `admin@coffeeshop.com` | `admin123` |

<hr style="border: 1px solid #E0E0E0; margin: 20px 0;">

## <span style="color: #00704A;">🗄️ DATABASE SETUP & QUERY</span>

You can import the `coffee_shop.sql` file directly, or copy and paste the raw schema generation script below into your MySQL terminal or phpMyAdmin to instantly build the database architecture.

<details>
<summary><b style="color: #00704A; cursor: pointer;">[ CLICK TO EXPAND RAW SQL SETUP SCRIPT ]</b></summary>
<br>

```sql
-- 1. Create and Use Database
CREATE DATABASE IF NOT EXISTS imperial_rost;
USE imperial_rost;

-- 2. Build Core Tables
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    profile_picture VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled') DEFAULT 'Pending',
    payment_method ENUM('Cash', 'Card', 'Online') DEFAULT 'Cash',
    delivery_address TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    number_of_guests INT NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Insert Default Admin Data (Password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@coffeeshop.com', '$2y$10$5nsm9Cabd/Ks7n1cpVEPhufXbzIZqBkOVBVdwRuTNpn4xtZq29/L6', 'admin');
```
</details>

<br><br>

<div align="center">
  <h3 style="color: #00704A; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    Engineered with passion and ☕ by <b style="color: #cba258;">Param Vadher</b>
  </h3>
  
  <br>
  
  <p>
    <a href="mailto:paramvadher04@gmail.com">
      <img src="https://img.shields.io/badge/Email-00704A?style=for-the-badge&logo=gmail&logoColor=cba258" alt="Email">
    </a>
    &nbsp;&nbsp;
    <a href="https://github.com/Param-vadher">
      <img src="https://img.shields.io/badge/GitHub-00704A?style=for-the-badge&logo=github&logoColor=cba258" alt="GitHub">
    </a>
    &nbsp;&nbsp;
    <a href="https://www.linkedin.com/in/param-vadher-b1a9b7333">
      <img src="https://img.shields.io/badge/LinkedIn-00704A?style=for-the-badge&logo=linkedin&logoColor=cba258" alt="LinkedIn">
    </a>
  </p>
</div>