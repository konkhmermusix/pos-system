# LS Tech Group Cambodia — POS & Inventory Management System

A web-based **Point of Sale (POS) and Inventory Management System** developed by **LS Tech Group Cambodia** using **Laravel 12**, **Bootstrap 5**, and **MySQL**, featuring a **Khmer-language UI** (`Kantumruy Pro`) and **dual-currency support (USD `$` & KHR `៛`)**.

---

## Key Features

- **Role-Based Dashboard**
  - Daily sales revenue (USD & KHR), invoice count, low-stock alerts, and user/customer totals.
  - Interactive **7-day sales revenue line chart** powered by Chart.js.
  - Inventory summary, top-selling products, and recent transactions table.
- **Point of Sale (POS)**
  - Fast split-screen checkout interface with AJAX live search and category filtering.
  - **Barcode scanning** support (`/pos/scan-product`) with active & stock validation.
  - Customer selection, percentage discounts, received/change calculation, and payment method tracking.
  - Transactional checkout that automatically deducts product stock and generates a printable receipt.
- **Inventory & Purchasing Management**
  - **Products**: Barcode, cost price, selling price, stock quantity, low-stock alert threshold, product image upload, and status (`active`/`inactive`).
  - **Categories & Suppliers**: Full CRUD management.
  - **Purchases & Purchase Items**: Track supplier purchase orders and incoming stock items.
- **Sales Reports & Invoices**
  - Summary metrics for total sales, revenue in KHR, products, and customers.
  - Paginated sales history and detailed invoice view.
- **Users, Roles & System Settings**
  - Role-based access control (**Admin**, **Cashier**, **Stock**).
  - User management with **Excel import** (`maatwebsite/excel`).
  - Store configuration: shop name, phone, email, address, USD-to-KHR exchange rate, invoice prefix, and default stock alert threshold.
  - Personal profile management for logged-in users.

---

## Tech Stack

| Layer                     | Technology                                                   |
| ------------------------- | ------------------------------------------------------------ |
| **Backend**         | PHP 8.2+, Laravel 12, Laravel Sanctum                        |
| **Database**        | MySQL (`web_development_2`)                                |
| **Frontend**        | Blade Templates, Bootstrap 5.3, jQuery 3.6, Font Awesome 6.4 |
| **Charts & Alerts** | Chart.js, SweetAlert2, Toastify.js                           |
| **Build & Styling** | Vite 7, Tailwind CSS 4                                       |
| **Packages**        | `maatwebsite/excel` (Excel import)                         |

---

## User Roles & Permissions

| Role                                | Access Scope                                                                             |
| ----------------------------------- | ---------------------------------------------------------------------------------------- |
| **Admin** (`role_id = 1`)   | Full access: Dashboard, POS, Inventory, Customers, Sales Reports, Users, Roles, Settings |
| **Cashier** (`role_id = 2`) | Dashboard, POS terminal, receipts & invoices, profile                                    |
| **Stock** (`role_id = 3`)   | Dashboard, Products, Categories, Suppliers, Purchases, Purchase Items, profile           |

---

## Installation & Setup

### Prerequisites

- PHP `>= 8.2`
- Composer
- Node.js & npm
- MySQL (or MariaDB)

### Step-by-Step Setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/<your-username>/pos-system.git
   cd pos-system
   ```
2. **Install PHP & Node dependencies**

   ```bash
   composer install
   npm install
   ```
3. **Configure environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` with your MySQL database credentials:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_development_2
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Run migrations and seeders**

   ```bash
   php artisan migrate --seed
   ```
5. **Build frontend assets and start the server**

   ```bash
   npm run build
   php artisan serve
   ```

   Or run the combined development command (server + queue + Vite):

   ```bash
   composer run dev
   ```
6. Open your browser and visit `http://127.0.0.1:8000`.

---

## Default Seeded Accounts

After running `php artisan db:seed` (`DatabaseSeeder`), you can sign in with:

| Role              | Email                 | Password   |
| ----------------- | --------------------- | ---------- |
| **Admin**   | `admin@gmail.com`   | `123456` |
| **Stock**   | `stock@gmail.com`   | `123456` |
| **Cashier** | `cashier@gmail.com` | `123456` |

> **Note:** Remember to change the default passwords before deploying to production.

---

## Project Structure

```text
├── app/
│   ├── Http/Controllers/   # Auth, Dashboard, POS, Products, Purchases, Reports, Users, Settings
│   ├── Http/Middleware/    # Role & admin access middleware
│   └── Models/             # Product, Category, Supplier, Purchase, Sale, Customer, User, Role, Setting
├── database/
│   ├── migrations/         # Database schema migrations
│   └── seeders/            # RoleSeeder & UserSeeder
├── resources/views/
│   ├── auth/               # Login view
│   ├── layouts/            # Admin layout (app) & POS layout (apppos)
│   └── pages/              # Dashboard, POS, Inventory, Purchases, Reports, Users, Settings
└── routes/
    └── web.php             # Web & POS routes
```

---

## Running Tests

```bash
composer test
```

---

## Author

Developed by **LS Tech Group Cambodia**.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
