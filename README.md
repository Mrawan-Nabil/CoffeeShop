# <div align="center"><img src="images/_d2922b66-030f-4c46-b69c-c9c3682448b5.png" alt="Elkaif Logo" width="160" height="auto"><br>☕ Elkaif (Elkeif)</div>

<div align="center">
  <h3>Bespoke Artisanal Coffee Storefront & Dynamic Transaction Engine</h3>
  <p><em>Where traditional coffee craft meets highly responsive, animation-driven digital commerce.</em></p>
</div>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL Database">
  <img src="https://img.shields.io/badge/Herd-Compatible-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Herd Compatible">
  <img src="https://img.shields.io/badge/Vanilla_CSS-3D_Animations-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="Vanilla CSS Animations">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📖 Hero & Core Value Proposition

**Elkaif** (الكييف - meaning *the connoisseur of mood and fine coffee*) is a custom-engineered web portal designed specifically for boutique coffee houses, micro-roasteries, and artisanal bakeries. 

### The Problem It Solves
Traditional ordering platforms are heavy, clinical, and disconnected from the warm, sensory experience of visiting a real coffee shop. They require bulky Javascript frameworks that add unnecessary load times and break the immersion of the user journey.

### Why Elkaif Exists
Elkaif is crafted to bridge the gap between premium coffee craftsmanship and digital convenience. By leveraging lightweight native PHP page controllers combined with state-of-the-art vanilla CSS 3D perspectives, Elkaif delivers a fast, immersive storefront that feels tactile, warm, and highly interactive. It allows patrons to seamlessly explore specialty blends, configure detailed culinary preferences, and bundle orders securely under atomic transactional checkpoints.

---

## 📸 Interactive Visual Showcase

<div align="center">
  <table>
    <tr>
      <td width="50%">
        <p align="center"><strong>🏠 Home Storefront</strong></p>
        <img src="assets/screenshots/home.png" alt="Home Storefront Screen" width="100%"/>
        <p align="center"><em>Immersive product display with micro-animation hover grids.</em></p>
      </td>
      <td width="50%">
        <p align="center"><strong>🔐 3D Authentication</strong></p>
        <img src="assets/screenshots/auth.png" alt="Authentication Flip Card" width="100%"/>
        <p align="center"><em>Seamless double-sided 3D card flipping registration & login.</em></p>
      </td>
    </tr>
    <tr>
      <td width="50%">
        <p align="center"><strong>☕ Order Customization</strong></p>
        <img src="assets/screenshots/orders.png" alt="Order Placement Console" width="100%"/>
        <p align="center"><em>Real-time menu validations and custom preference specifications.</em></p>
      </td>
      <td width="50%">
        <p align="center"><strong>🧾 Transactional Receipts</strong></p>
        <img src="assets/screenshots/receipts.png" alt="Transactional Cart and Receipt View" width="100%"/>
        <p align="center"><em>Atomically compiled receipt records ready for barista fulfillment.</em></p>
      </td>
    </tr>
  </table>
</div>

---

## 🌟 Key Features

*   🎭 **Dual-Sided 3D Card Flipping UI**: Fully responsive CSS `perspective: 1000px` and `rotateY(180deg)` transformations power the authentication portal and transaction boards, replacing traditional, jarring page refreshes.
*   🛒 **Pending Cart & Checkout Workflow**: Patrons can stage multiple customized beverages or pastries, modify/remove items on the fly, and execute a single consolidated checkout action.
*   🔐 **Secure Password Cryptography**: Hardened credential defense using PHP's native `PASSWORD_DEFAULT` algorithm via secure `password_hash()` and `password_verify()` interfaces.
*   ⚡ **Atomic MySQL Transactions**: All checkout checkouts employ InnoDB transaction wrapping (`begin_transaction()`, `commit()`, `rollback()`) to completely prevent partial orders or orphaned records.
*   🛡️ **Deep Input Sanitization**: Rigid type coercion, validation filters (e.g. `FILTER_VALIDATE_EMAIL`, `FILTER_VALIDATE_INT`), and special character rendering defense (`FILTER_SANITIZE_FULL_SPECIAL_CHARS`) eliminate XSS vulnerabilities.
*   🎨 **Sleek Warm Palette**: Designed around custom coffee-tuned tone variables (`#735431`, `#b39068`, `#3d230d`) utilizing smooth transitions and micro-interactions.

---

## 💾 Technical Stack

| Category | Technology | Badge |
| :--- | :--- | :--- |
| **Backend Core** | PHP 8.0+ | ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white) |
| **Database** | MySQL / MariaDB (InnoDB) | ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white) |
| **Styling** | Vanilla CSS3 (3D Transitions) | ![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white) |
| **Interactivity** | Vanilla ES6+ Javascript | ![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black) |
| **Dev Environment** | Laravel Herd / Laragon / XAMPP | ![Laravel Herd](https://img.shields.io/badge/Laravel_Herd-FF2D20?style=flat-square&logo=laravel&logoColor=white) |

---

## 📂 Architecture & Directory Structure

Elkaif employs a modular file structure to segregate layouts, styles, database configurations, and request handling logic:

```text
coffeshop/
├── inc/                        # Modular Global Includes
│   ├── config.php              # Secure MySQLi connection initialization
│   ├── header.php              # Global page header, session states, and stylesheet loading
│   └── footer.php              # Global footer, social integrations, and copyright info
├── images/                     # Optimized visual product assets & patterns
├── social icons/               # Navigation footer brand assets
├── coffeshop.php               # Customer storefront, catalog, and service highlight grid
├── log_in.php                  # Double-sided 3D Login and Signup interface
├── orders.php                  # Cart manager, order customization forms, and receipt histories
├── server.php                  # Central state controller (Auth, Cart, Orders, Receipts)
├── errors.php                  # Global array-driven validation error renderer
├── test.php                    # Development sandbox and testing utilities
├── coffeshop.css               # Global application stylesheet
├── log_in.css                  # Custom 3D CSS animation matrix for authentication
├── order.css                   # Layout matrix for checkout tables and receipt views
└── README.md                   # System Documentation
```

---

## 🗄️ Database Architecture

The relational schema is engineered to guarantee data consistency. Foreign keys are mapped to cascade deletions when a customer account is purged, ensuring zero database bloat.

### Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        VARCHAR id PK "Generated using secure mt_rand()"
        VARCHAR username UK "Unique patron handle"
        VARCHAR email "Patron communication email"
        VARCHAR password "Hashed Bcrypt credentials"
    }
    RECEIPTS {
        INT id PK "Auto Incrementing Identifier"
        VARCHAR user_id FK "Reference to patron account"
        TIMESTAMP date "Checkout execution time"
        VARCHAR status "Order state (submitted / preparing / complete)"
    }
    ORDERS {
        INT id PK "Auto Incrementing Identifier"
        INT receipt_id FK "Reference to compiled receipt (NULL if pending)"
        VARCHAR user_id FK "Reference to patron creator"
        VARCHAR item_name "Product catalog name"
        VARCHAR item_type "Category (Coffee, Pastry, Beans)"
        VARCHAR size "Portion specification (Small, Medium, Large)"
        INT quantity "Volume ordered"
        TEXT preferences "Bespoke preparation details"
        VARCHAR status "Fulfillment state (ready / unready)"
    }
    USERS ||--o{ RECEIPTS : "issues"
    USERS ||--o{ ORDERS : "places"
    RECEIPTS ||--o{ ORDERS : "consolidates"
```

<details>
<summary>🔑 Click to View SQL Schema Definitions (DDL)</summary>

```sql
CREATE DATABASE IF NOT EXISTS coffeshop;
USE coffeshop;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(255) PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Receipts Table
CREATE TABLE IF NOT EXISTS receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(255) NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'submitted',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_id INT NULL,
    user_id VARCHAR(255) NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    item_type VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL,
    quantity INT NOT NULL,
    preferences TEXT NULL,
    status VARCHAR(50) DEFAULT 'unready',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receipt_id) REFERENCES receipts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```
</details>

---

## 🔌 API & Request Controller Endpoints

While Elkaif is page-controller based, its central state-machine (`server.php`) exposes highly-structured POST endpoints. 

### 🔐 Auth Endpoint (`/log_in.php`)

*   **`POST /register`**
    *   **Description**: Registers a new customer account.
    *   **Payload (Form Data)**:
        ```json
        {
          "username": "coffeelover",
          "email": "patron@elkaif.com",
          "password": "securepassword123",
          "password2": "securepassword123",
          "register": "1"
        }
        ```
    *   **Outcomes**:
        *   `Success`: User session initialized, database insertion with `mt_rand(100000, 999999)` ID, JavaScript alert welcome message, redirect to `coffeshop.php`.
        *   `Failure`: Errors appended to `$reerrors`, toggle-switch sets signup active, inputs marked `is-invalid`.

*   **`POST /login`**
    *   **Description**: Authenticates existing credentials.
    *   **Payload (Form Data)**:
        ```json
        {
          "username": "coffeelover",
          "password": "securepassword123",
          "login": "1"
        }
        ```
    *   **Outcomes**:
        *   `Success`: Session cookies set, redirect to `coffeshop.php`.
        *   `Failure`: `$formERR` loaded, invalid-feedback indicators highlighted on the login card.

---

### 🛒 Transaction & Cart Endpoint (`/orders.php`)

*   **`POST /make_order`**
    *   **Description**: Places a custom configuration into the customer's pending cart.
    *   **Payload**:
        ```json
        {
          "type": "Coffee",
          "order": "Spanish Latte",
          "size": "medium",
          "qty": 2,
          "pref": "Extra hot, oat milk",
          "make_order": "1"
        }
        ```
    *   **Behavior**: Validates data ranges, executes prepared statement insertion under `receipt_id = NULL`, redirects with query parameter `?added=1`.

*   **`POST /delete_order`**
    *   **Description**: Deletes a specific pending item.
    *   **Payload**:
        ```json
        {
          "delete_order_id": 42,
          "delete_order": "1"
        }
        ```
    *   **Security Validation**: Constrained using `WHERE id = ? AND user_id = ? AND receipt_id IS NULL`. Prevents users from deleting historic checkouts or accessing other customers' orders.

*   **`POST /submit_receipt`**
    *   **Description**: Finalizes cart items, compiling them into a single receipt using transactional block protection.
    *   **Flow**: Initiates session check -> creates `receipts` row -> updates pending orders matching `user_id` setting `receipt_id` to new insert id -> commits atomic sequence.

---

## 🛠️ Installation & Setup

Elkaif is optimized to run smoothly on multiple local environments (Laravel Herd, XAMPP, or Laragon).

### Prerequisites
*   **PHP**: Version 8.0 or newer
*   **MySQL**: Version 8.0 or newer (InnoDB support enabled)

### Step-by-Step Installation

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/Mrawan-Nabil/CoffeeShop.git
    cd CoffeeShop
    ```

2.  **Environment Setup (`.env` Configuration)**
    While the current application directly defines settings in `inc/config.php`, we recommend initializing a mock environment variable context. Copy `inc/config.php` and configure database connection parameters:
    ```php
    // inc/config.php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'your_mysql_username');
    define('DB_PASS', 'your_mysql_password');
    define('DB_NAME', 'coffeshop');
    ```

3.  **Execute Database Migrations**
    Open your database CLI or GUI client (e.g. phpMyAdmin, TablePlus) and run the full SQL queries found in the [Database DDL section](#-database-schema).

4.  **Launch the Application**

    *   **Via Laravel Herd (Highly Recommended)**:
        *   Launch Laravel Herd, navigate to `Paths`, and link the repository folder.
        *   Open your browser and navigate to `http://coffeshop.test/coffeshop.php`.

    *   **Via XAMPP / Laragon**:
        *   Copy the repository directory inside `C:/xampp/htdocs/` or `C:/laragon/www/`.
        *   Ensure the Apache and MySQL services are active in your manager control panel.
        *   Open your browser and navigate to `http://localhost/coffeshop/coffeshop.php`.

---

## 🔄 User Workflow Flowchart

```mermaid
graph TD
    A[Anonymous Patron] -->|Browse Store| B[Browse Catalog - coffeshop.php]
    A -->|Navigate to Orders| C{Session Active?}
    C -->|No| D[3D Sign In / Register Card]
    C -->|Yes| E[Order Selection Page - orders.php]
    D -->|Auth Success| B
    E -->|Select Type, Item, Size & Qty| F[Submit make_order]
    F -->|Validation Checks Passed| G[Appended to Cart as receipt_id=NULL]
    G -->|Option: Manage| H[Edit or Delete Pending Item]
    G -->|Option: Finalize| I[Submit Cart Checkout]
    I -->|Transaction Starts| J[Insert Receipt record]
    J -->|Assign IDs| K[Bind Pending Orders to Receipt ID]
    K -->|Transaction Commits| L[Display Generated Printable Receipt]
    L -->|Barista Interface| M[Admin Fulfillment Board]
```

---

## 🧠 AI Conceptual Architecture (Future Roadmap)

While Elkaif is a lightweight transactional system with no active AI dependencies, we have designed a blueprint to implement a **Generative AI Barista & Recommender Engine** using open-source tools:

```mermaid
flowchart LR
    A[Patron Flavor Inputs] --> B[Gemini 1.5 Flash API]
    B --> C{Context Match}
    C -->|Query DB| D[(MySQL Product Vector Embeddings)]
    D -->|Semantic Match| E[Personalized Bean/Pastry Match]
    E -->|Interactive Chat UI| F[Instant Add to Cart Form]
```

### Proposed AI Flow
1.  **AI Barista Chatbot**: Integrated on `orders.php`, allowing users to type: *"I want something chocolatey, medium roasted, with a fruity finish."*
2.  **Semantic Recommendations**: An embedded system converting product profiles (roasted level, origin, sensory notes) into vectors stored in a helper Vector DB (e.g. pgvector or Qdrant) or processed directly via the Gemini API using structured JSON schema prompts.
3.  **Autonomous Carting**: The model generates a structured order response payload which automatically autofills the `make_order` endpoint form inputs via JS, letting users checkout with one-click recommendation acceptance.

---

## 🛡️ Engineering Challenges & Solutions

### 1. The "Dual-Sided 3D Card Flipping" Error Handling State
*   **The Challenge**: Traditional server-side validation error refreshes redirect the page and lose state, forcing the user back to the front-face login instead of displaying validation errors on the back-face signup.
*   **The Solution**: We integrated dynamic inline state-evaluation on compile. The slider checkboxes inspect `$reerrors` and inject a `.flipped` class directly into the markup wrapper at template runtime. This ensures that validation failures on registration instantly present the active sign-up card containing relevant context indicators without losing historical client-side inputs.

### 2. Transaction Safety in Single-Cart Consolidations
*   **The Challenge**: A race condition during checkout where a user attempts to compile their cart while simultaneously editing or deleting an item from another browser tab could lead to database inconsistency or orphaned order lines.
*   **The Solution**: We implemented raw MySQL InnoDB atomic isolation blocks:
    ```php
    $conn->begin_transaction();
    try {
        $sql = $conn->prepare("INSERT into receipts (user_id, status) values (?, 'submitted')");
        // ...
        $sql = $conn->prepare("UPDATE orders set receipt_id=?, status='submitted' where user_id=? and receipt_id is NULL");
        // ...
        $conn->commit();
    } catch(Exception $e) {
        $conn->rollback();
    }
    ```
    This guarantees that the receipts and orders tables are mutated in a singular, secure clock-cycle, maintaining total referential integrity.

### 3. Session Strict Context Validation
*   **The Challenge**: Preventing malicious parameter tampering (e.g., users modifying URL queries or IDs to delete checkout records belonging to other registered customers).
*   **The Solution**: We structured all DELETE queries with multi-clause strict checks:
    `delete from orders where id=? and user_id=? and receipt_id is NULL`.
    By matching both the active session `user_id` and asserting that `receipt_id IS NULL`, we guarantee that completed histories cannot be modified, and users can never delete items belonging to another session.

---

## 🚀 Future Roadmap

- [ ] **Modern MVC Migration**: Refactor spaghetti code controllers into an structured MVC design using Laravel or Slim frameworks.
- [ ] **Real-Time Barista Dashboard**: Implement WebSockets (via Laravel Reverb or Node-Socket.io) to instantly push incoming orders to a kitchen display board.
- [ ] **Secure .env Variable Support**: Transition database credentials completely out of version-controlled config files into secure environmental structures.
- [ ] **Integrated Stripe Payment Checkout**: Add seamless Stripe Elements support to instantly process card payments before committing receipt creations.
- [ ] **Interactive Admin Inventory Board**: Enable restaurant managers to add products, adjust coffee bean prices, and toggle out-of-stock options from a dashboard UI.

---

## 🤝 Contributors

Elkaif is actively maintained and designed by:

*   **Mrawan Nabil** — *Lead Architect & Fullstack Engineer* — [@Mrawan-Nabil](https://github.com/Mrawan-Nabil)

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## ✉️ Contact & Support

*   **GitHub Repository**: [Mrawan-Nabil/CoffeeShop](https://github.com/Mrawan-Nabil/CoffeeShop)
*   **Developer Contact**: [@Mrawan-Nabil](https://github.com/Mrawan-Nabil)
*   **Support Channels**: Access the Facebook, Twitter, and WhatsApp nodes integrated in the platform footer!

---
<div align="center">
  <sub>Developed with ☕ and passion. &copy; 2026 Mrawan Nabil. All rights reserved.</sub>
</div>