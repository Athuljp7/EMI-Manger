# EMI Manager

Laravel application for managing **loan details** and generating a wide **EMI allocation** matrix per client. It uses **MySQL**, **Blade + Breeze** authentication, and a **repository + service** architecture.

---

## Requirements

- PHP **8.3+**
- Composer
- MySQL **5.7+** / **8.x**
- Node.js **18+** and npm (for Vite / front-end assets)

---

## Project setup

1. **Clone the repository** and enter the project directory.

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Environment file**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   In `.env`, configure MySQL (example):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=emi_manager
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

   Create the database in MySQL if it does not exist.

4. **Run migrations and seeders**

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

   This creates `users`, `loan_details`, and related tables, and loads sample loans plus a developer user (see [Seeded data](#seeded-data)).

5. **Install and build front-end assets**

   ```bash
   npm install
   npm run build
   ```

   For local development with hot reload:

   ```bash
   npm run dev
   ```

6. **Start the application**

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000` (or the URL shown in the terminal).

Optional one-shot setup (installs deps, copies `.env` if missing, generates key, migrates, builds assets — **does not seed** by default):

```bash
composer run setup
```

After that, run `php artisan db:seed` if you need sample data.

---

## Seeded data

After `php artisan db:seed`:

| Type | Value |
|------|--------|
| **Email** | `dev@example.com` |
| **Password** | `Test@Password123#` |
| **Display name** | `developer` (stored in `users.name`) |

**Loan details** (`loan_details`): three sample rows (clients `1001`, `1003`, `1005`) with payment counts, dates, and amounts as defined in `database/seeders/LoanDetailSeeder.php`.

---

## User flow (from first visit to EMI)

The flow below matches the routes in `routes/web.php` and the dashboard built in `resources/views/dashboard.blade.php`.

### 1. Open the app (`GET /`)

- If you are **not** logged in, you see a short **loading** screen (`resources/views/loading.blade.php`), then the browser is sent to **`/login`**. The loading screen is **not** shown on `/login` itself.
- If you are **already** logged in, you are redirected straight to **`/dashboard`**.

### 2. Log in (`GET /login`, `POST /login`)

- Sign in with the seeded email and password (or any user you create via registration, if enabled).
- Laravel Breeze redirects you to **`/dashboard`** after a successful login.

### 3. Dashboard (`GET /dashboard`)

Authenticated and email-verified users land on a single **Dashboard** that contains everything:

1. **Loan details**  
   - Table of all rows from `loan_details` (client ID, number of payments, first/last payment dates, loan amount).  
   - **Process Data** submits `POST /loans/process` to rebuild EMI data.

2. **EMI allocation** (below the loan table)  
   - Before processing: an empty state explains that you need to run **Process Data**.  
   - After **Process Data**: the app reads the dynamically created `emi_details` table and renders a wide grid (one row per client, one column per month in the global date range).  
   - The EMI block uses a **horizontal scrollbar** (`.emi-allocation-scroll` in `resources/css/app.css`) so all month columns stay reachable on smaller screens.

### 4. Process Data (`POST /loans/process`)

When you click **Process Data**:

- **`LoanRepository`** supplies all loans and the min/max dates across `first_payment_date` / `last_payment_date`.
- **`EmiService`** (see `app/Services/EmiService.php`):
  - Builds month column names in the form `YYYY_Mmm` (e.g. `2019_Feb`).
  - Drops and recreates the **`emi_details`** table with **`DB::statement`** (raw SQL): fixed `clientid` column plus one decimal column per month.
  - Computes EMI per loan (rounded installments with a final adjustment so totals match `loan_amount` exactly), then inserts one row per client.

You are redirected back to **`/dashboard`** with a success flash message; the **EMI allocation** section updates on the same page.

### 5. Profile and logout

- **Profile** and **Log out** use the usual Breeze routes under `/profile` and `POST /logout`.

Legacy URLs **`/loans`** and **`/loans/emi-results`** redirect to **`/dashboard`**.

---

## Architecture (high level)

| Layer | Role |
|--------|------|
| **`LoanRepositoryInterface` / `LoanRepository`** | Reads `loan_details` (`getAllLoans`, `getMinDate`, `getMaxDate`). Bound in `AppServiceProvider`. |
| **`EmiService`** | Month range, raw SQL table rebuild, EMI math, inserts into `emi_details`, helpers to read results for the dashboard. |
| **`LoanController`** | `dashboard()` builds the view; `process()` runs the service and redirects to the dashboard. |

---

## Testing and code style

```bash
php artisan test
vendor/bin/pint
```

> Note: the default PHPUnit config may use SQLite in memory. Ensure the `pdo_sqlite` PHP extension is enabled, or adjust testing to use MySQL if you prefer.

---

## License

This project inherits the [MIT license](https://opensource.org/licenses/MIT) used by Laravel.
# EMI-Manger
