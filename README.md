<div align="center">

# 🪟 PardeSara — Curtain Shop Management System

**A luxury RTL Persian curtain shop management application built with PHP 8, MySQL/MariaDB Stored Procedures, JSON order items, and Bootstrap 5.**

**سامانه جامع مدیریت پرده‌سرا (پرده‌فروشی) با رابط کاربری راست‌چین و تم زرشکی و طلایی، ساخته‌شده با PHP 8، رویه‌های ذخیره‌شده MySQL/MariaDB و بوت‌استرپ ۵.**

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL / MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3%20RTL-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=for-the-badge)](LICENSE)

[English](#-english-documentation) • [فارسی](#-مستندات-فارسی)

</div>

---

## 📸 Visual Showcase / پیش‌نمایش تصویری

<p align="center">
  <img src="assets/screenshots/landing.png" alt="PardeSara Landing Page" width="88%" />
</p>

<p align="center">
  <img src="assets/screenshots/curtains.png" alt="Curtains Catalog Management" width="88%" />
</p>

<details>
  <summary>🧾 View Orders, Payments & ER Diagram / مشاهده مدیریت سفارش‌ها، پرداخت‌ها و نمودار ER</summary>
  <p align="center">
    <img src="assets/screenshots/orders.png" alt="Curtain Shop Orders" width="88%" />
  </p>
  <p align="center">
    <img src="assets/screenshots/payments.png" alt="Curtain Shop Payments" width="88%" />
  </p>
  <p align="center">
    <img src="docs/ER.png" alt="Curtain Shop ER Diagram" width="75%" />
  </p>
</details>

---

## 🇬🇧 English Documentation

### Overview & Key Features

**PardeSara (Curtain Shop)** is an end-to-end management system tailored for bespoke curtain retailers, combining an animated luxury landing page (`index.html`) with 6 cohesive CRUD modules backed by MySQL/MariaDB Stored Procedures.

- **Animated Brand Landing Page (`index.html`):** Luxury burgundy-and-gold storefront entry with opening curtain reveal animation and direct navigation to all management modules.
- **Full Relational CRUD Modules (24 Stored Procedures):**
  - **Persons (`person.php`):** Base contact records shared across staff and clients.
  - **Employees (`employee.php`):** Staff roles and salaries linked via foreign key to `person`.
  - **Customers (`customer.php`):** Delivery/installation addresses and join dates.
  - **Curtains Catalog (`curtain.php`):** Track curtain type/model, color, fabric material, dimensions, and pricing.
  - **Payments (`peyment.php`):** Track payment methods (`کارتخوان`, `انتقال بانکی`, `نقدی`, `چک`), amounts, and descriptions.
  - **Multi-Curtain Orders (`order.php`):** Links customer, employee, payment, and multiple selected curtains via JSON arrays parsed inside `AddOrder` / `EditOrder` stored procedures (`order` + `order_curtain`).
- **Security & Maintainability:**
  - `.env`-driven database connection (`db_connect.php`) with `utf8mb4` encoding.
  - Session-backed CSRF protection on all state-changing forms and strict HTML escaping (`e()`).
  - Unified Burgundy & Gold admin stylesheet (`style.css`), shared sidebar layout (`includes/layout.php`), and live client-side table filtering (`script.js`).
  - Portable SQL schema (`curtaindb.sql`) free of hardcoded `DEFINER` clauses + optional sample data (`seed.sql`).

### Tech Stack

- **Backend:** PHP 8.1+ (`mysqli`, strict types, sessions)
- **Database:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB, JSON functions, 24 Stored Procedures)
- **Frontend:** Bootstrap 5.3 RTL, Bootstrap Icons, Vazirmatn typography, Vanilla JavaScript

### Getting Started

#### Prerequisites
- PHP **8.1+** with `mysqli` extension
- MySQL **8.0+** or MariaDB **10.6+**

#### Installation & Running Locally

```bash
# 1. Clone the repository
git clone https://github.com/eh3anm/curtainshop.git
cd curtainshop

# 2. Import schema & stored procedures
mysql -u root -p < project/curtaindb.sql

# 3. (Optional) Load sample Persian curtain shop data
mysql -u root -p < project/seed.sql

# 4. Configure environment variables
cp .env.example .env

# 5. Start the local PHP server
php -S 127.0.0.1:8000 -t project
```

Open `http://127.0.0.1:8000` in your browser.

### Usage Walkthrough

1. Open `index.html` for the storefront portal and select any management section.
2. Register base entries in **اشخاص (`person.php`)**, then assign roles in **کارمندان (`employee.php`)** and **مشتریان (`customer.php`)**.
3. Add fabrics and models in **پرده‌ها (`curtain.php`)** and record payment receipts in **پرداخت‌ها (`peyment.php`)**.
4. Combine customer, employee, payment, and multiple curtains into an order in **سفارش‌ها (`order.php`)**.

### Project Structure

```text
curtainshop/
├── assets/
│   └── screenshots/
│       ├── curtains.png
│       ├── landing.png
│       ├── orders.png
│       └── payments.png
├── docs/
│   └── ER.png                   # Entity-Relationship diagram
├── project/
│   ├── includes/layout.php      # Shared Burgundy & Gold sidebar layout
│   ├── curtaindb.sql            # Full database schema & 24 stored procedures
│   ├── seed.sql                 # Optional sample Persian dataset
│   ├── db_connect.php           # .env loader, mysqli connection & CSRF helpers
│   ├── index.html               # Animated luxury landing page
│   ├── person.php               # Persons CRUD
│   ├── employee.php             # Employees CRUD
│   ├── customer.php             # Customers CRUD
│   ├── curtain.php              # Curtains catalog CRUD
│   ├── peyment.php              # Payments CRUD
│   ├── order.php                # Multi-curtain JSON Orders CRUD
│   ├── style.css                # Unified admin theme stylesheet
│   └── script.js                # Table filter & modal helpers
├── .env.example
├── LICENSE                      # MIT License
└── README.md
```

---

<div dir="rtl">

## 🇮🇷 مستندات فارسی

### معرفی و ویژگی‌های کلیدی

پروژه **پرده‌سرا (Curtain Shop)** یک سامانه کامل مدیریت فروشگاه پرده با رابط کاربری راست‌چین و طراحی هماهنگ زرشکی و طلایی است که با **PHP 8** و **۲۴ رویه ذخیره‌شده MySQL/MariaDB** کار می‌کند.

- **صفحه فرود تعاملی (`index.html`):** دارای انیمیشن بازشدن پرده، معرفی بخش‌ها و دسترسی سریع به پنل‌های مدیریتی.
- **۶ ماژول کامل مدیریتی (CRUD):**
  - **اشخاص (`person.php`):** ثبت اطلاعات پایه افراد.
  - **کارمندان (`employee.php`):** مدیریت سمت و حقوق پرسنل.
  - **مشتریان (`customer.php`):** مدیریت نشانی و تاریخ عضویت مشتریان.
  - **پرده‌ها (`curtain.php`):** مدیریت نوع پرده، رنگ، جنس پارچه، ابعاد و قیمت.
  - **پرداخت‌ها (`peyment.php`):** ثبت روش پرداخت، مبلغ و توضیحات تراکنش‌ها.
  - **سفارش‌ها (`order.php`):** اتصال مشتری، کارمند، پرداخت و چند پرده به‌صورت آرایه JSON از طریق رویه‌های `AddOrder` و `EditOrder`.
- **امنیت و استانداردسازی:** تنظیمات از طریق `.env`، محافظت CSRF روی همه فرم‌ها، جلوگیری از XSS، جستجوی آنی در جداول و اسکریپت SQL قابل اجرا روی هر سرور MySQL/MariaDB به همراه فایل داده نمونه (`seed.sql`).

### راه‌اندازی و اجرا

</div>

```bash
# ۱. کلون کردن مخزن
git clone https://github.com/eh3anm/curtainshop.git
cd curtainshop

# ۲. ایجاد پایگاه داده و رویه‌های ذخیره‌شده
mysql -u root -p < project/curtaindb.sql

# ۳. (اختیاری) افزودن داده‌های نمونه فارسی
mysql -u root -p < project/seed.sql

# ۴. کپی تنظیمات محیطی
cp .env.example .env

# ۵. اجرای سرور داخلی PHP
php -S 127.0.0.1:8000 -t project
```

---

## 📄 License & Author / مجوز و نویسنده

- **License:** Distributed under the **MIT License**. See [`LICENSE`](LICENSE) for full details.
- **مجوز:** این پروژه تحت مجوز **MIT** منتشر شده است. برای جزئیات بیشتر فایل [`LICENSE`](LICENSE) را مطالعه کنید.
- **Author / نویسنده:** [Ehsan Khodadust (`@eh3anm`)](https://github.com/eh3anm)