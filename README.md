# 🇮🇳 🏪 thrumble.kirana (`₹`)

![Made in India](https://img.shields.io/badge/Made%20in-India%20%F0%9F%87%AE%F0%9F%87%B3-FF9933?style=flat-square)
![Currency INR](https://img.shields.io/badge/Currency-INR%20(%E2%82%B9)-138808?style=flat-square)
![GST Ready](https://img.shields.io/badge/GST-Ready-000080?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4.x-FB70A9?style=flat-square)

A lightweight, compact, production-oriented **Kirana Store Management & POS Billing Software** built with **Laravel, MySQL, Livewire, and Tailwind CSS** for Indian grocery shops (किराना स्टोर), mini supermarkets, and local retail businesses. 🛒🌾

---

## ✨ Key Features

- 🧾 **Fast POS Billing (`F2`)**: Barcode scanner support, search by name/SKU/barcode, decimal quantities (`kg`/`g`/`L`/`ml`), item & bill-level discounts, GST calculation, **Cash / UPI / Card / Bank / Udhaar / Split** payments, Hold/Resume bills, and **80mm thermal & A4** invoice printing.
- 📊 **Dashboard**: Real-time today's sales, purchases, estimated gross profit, Cash vs. UPI collection, customer Udhaar & supplier payables, low-stock & near-expiry alerts, and monthly sales chart.
- 🌾 **Products & Categories**: 15 default Indian kirana categories (Rice & Grains, Pulses & Dal, Cooking Oil, Spices, Dairy, etc.), multiple units (`pc`, `pkt`, `kg`, `g`, `l`, `ml`, `box`, `dz`, `bdl`), GST rates, MRP/Selling/Purchase price, and low-stock thresholds.
- 📦 **Inventory & Auditable Stock Ledger**: Stock valuation, batch & expiry tracking, damaged/expired/count adjustments, and complete `stock_movements` audit log.
- 🚚 **Purchases & Suppliers**: Multi-item inward bills, freight & discounts, automatic stock receiving, partial/full supplier payments, and double-entry supplier ledger.
- 📒 **Customers & Udhaar / Khata**: Digital Khata register (उधार / खाता), customer ledger statements, partial/full repayments, and 1-click **WhatsApp** payment reminders.
- ↩️ **Returns Management**: Sales returns (restock good items or mark damaged, cash/UPI/credit note refunds) and supplier purchase returns.
- 💸 **Expenses & Payments**: Store operating expenses and unified daily Cash/UPI/Bank transaction register.
- 📈 **Reports & Exports**: Product-wise & category-wise sales, gross profit margin, expenses, and CSV exports.
- 👥 **Users & Settings**: Role-based access (`admin`, `manager`, `cashier`, `inventory`), shop GSTIN/invoice settings, and profile security.

---

## 🔐 Demo Credentials

| Role | Email | Password |
| :--- | :--- | :--- |
| 👑 **Administrator** | `admin@kirana.com` | `password` |
| 🧑‍💼 **Manager** | `manager@kirana.com` | `password` |
| 🧾 **Cashier** | `cashier@kirana.com` | `password` |
| 📦 **Inventory Staff** | `inventory@kirana.com` | `password` |

---

## 🚀 Local Installation (XAMPP / Standard PHP)

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/attrixtech/kirana.git
   cd kirana
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configure Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL database credentials (`DB_DATABASE=kirana_db`, `DB_USERNAME=root`, `DB_PASSWORD=`).

4. **Run Migrations & Demo Seeder**:
   ```bash
   php artisan migrate --seed
   ```

5. **Start the Application**:
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` in your browser.

---

## 🐳 Docker Setup

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```
The app will be available at `http://localhost:8080`.

---

## 🧪 Running Tests

```bash
php artisan test
```

---

## 🙌 Credits

- **Development**: [Attrix Technologies](https://www.attrixtech.com)
- **Marketing**: [Infusionn](https://www.infusionn.in)

---

<p align="center">
  🇮🇳 <strong>thrumble.kirana</strong> &bull; Built with ❤️ for Indian Kirana Stores & Local Retailers
</p>
