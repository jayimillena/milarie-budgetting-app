# Milarie Ipon

A lightweight, personal savings ("ipon") and goal-tracking web application built on the Laravel framework. Designed to help users log deposits, set financial targets, and monitor their saving milestones effortlessly.

---

## Tech Stack

* **Backend:** PHP 8.2+, Laravel
* **Database:** MySQL / MariaDB
* **Frontend:** Blade / Tailwind CSS / Alpine.js *(update according to your frontend setup)*
* **Local Environment:** File-based sessions & cache, synchronous queue driver

---

## Prerequisites

Ensure you have the following installed on your local machine before getting started:

* **PHP** (>= 8.2 recommended) with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, and `xml` extensions
* **Composer**
* **Node.js & NPM** (for compiling frontend assets)
* **MySQL** (via XAMPP, Laragon, Herd, or standalone MySQL server)

---

## Installation & Local Setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/your-username/milarie-ipon.git
   cd milarie-ipon
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Install & build frontend assets**

   ```bash
   npm install
   npm run build
   ```

   *(Use `npm run dev` during active development for hot-reloading).*

4. **Configure environment variables** Copy the example environment file and configure your local settings:

   ```bash
   cp .env.example .env
   ```

   Ensure your `.env` matches the local configuration below:

   ```env
   APP_NAME="Milarie Ipon"
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   APP_TIMEZONE=Asia/Manila
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=milarie-ipon-app
   DB_USERNAME=root
   DB_PASSWORD=
   
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   LOG_CHANNEL=stack
   ```

5. **Generate the application key**

   ```bash
   php artisan key:generate
   ```

   *(This automatically populates `APP_KEY` in your `.env` file).*

6. **Create the database & run migrations** Create an empty MySQL database named `milarie-ipon-app` (using `utf8mb4_unicode_ci` collation), then run:

   ```bash
   php artisan migrate
   ```

   *(Optional: If you have seeders configured, run `php artisan db:seed`).*

7. **Start the local development server**

   ```bash
   php artisan serve
   ```

   Access the application in your browser at **<http://localhost:8000>**.

---

## Key Features

* **Savings Goals & Challenges:** Create custom *ipon* targets with deadlines and target amounts.
* **Deposit & Withdrawal Logs:** Track every contribution with timestamps localized to `Asia/Manila`.
* **Progress Overview:** Visual progress indicators showing percentage completed and remaining balance.
* **Category Tagging:** Organize funds into dedicated buckets (e.g., Emergency Fund, Travel, Gadgets, Bills).

---

## License

This project is open-source and available under the [MIT License](LICENSE).