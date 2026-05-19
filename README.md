# Currency Rates App

Laravel 11 application for storing and displaying currency exchange rates with historical data visualization.

---

## Tech Stack

- PHP 8.2+
- Laravel 11
- MySQL / MariaDB
- Filament Admin Panel
- Chart.js
- Tailwind CSS
- JavaScript (Fetch API)
- Vite
- Docker

---

## Architecture

The application follows a layered architecture:

Controller → FormRequest → Service → Model

### Principles:
- Controllers handle HTTP layer only
- FormRequests handle validation
- Services contain business logic
- Models handle data persistence

External API communication is handled exclusively in services.  
No business logic is placed in controllers or seeders.  
All operations are designed to be reusable and testable.

---

## Error Handling & Reliability

- External API failures are logged and do not break synchronization process
- Sync process is idempotent and safe to re-run
- Failed requests do not interrupt execution of remaining data synchronization

---

## Features

- Currency management
- Exchange rate synchronization from external API
- Historical exchange rates storage
- Interactive dashboard with charts
- Currency filtering
- Period filtering
- REST API
- Filament admin panel
- Service Layer architecture
- Form Request validation
- Eloquent relationships
- Seeders and migrations
- Scheduler support
- API response caching for currencies endpoint
- Docker support
- Postman collection

---

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd currency-rates-app
```

Install backend dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

## Environment Configuration

Update database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=currency_rates_app
DB_USERNAME=root
DB_PASSWORD=
```

Exchange rates API configuration:

```env
# External API used for fetching current and historical exchange rates
EXCHANGE_RATE_API_URL=https://api.frankfurter.dev/v1
```

---

## Database Setup

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Default seeded currencies:

- USD
- EUR
- GBP
- UAH

---

## Create Admin User

Create Filament admin user:

```bash
php artisan make:filament-user
```

Admin panel URL:

```text
http://127.0.0.1:8000/admin
```

---

## Run Application

Start Laravel development server:

```bash
php artisan serve
```

Start Vite development server:

```bash
npm run dev
```

Open application:

```text
http://127.0.0.1:8000
```

---

## Docker

Build and start containers:

```bash
docker compose up -d --build
```

---

## Exchange Rates Synchronization

Sync latest exchange rates:

```bash
php artisan exchange-rates:sync
```

Sync rates for the last 14 days:

```bash
php artisan exchange-rates:sync --days=14
```

---

## Scheduler

The application contains scheduled exchange rate synchronization.

List scheduled tasks:

```bash
php artisan schedule:list
```

Run scheduler manually:

```bash
php artisan schedule:run
```

Production cron example:

```bash
php artisan schedule:run >> storage/logs/scheduler.log 2>&1
```

---

## REST API

### Get Active Currencies

```http
GET /api/currencies
```

### Get Exchange Rates

```http
GET /api/exchange-rates
```

### Query Parameters

| Parameter   | Description               |
| ----------- | ------------------------- |
| currency_id | Currency identifier       |
| days        | Number of days to display |

Example:

```http
GET /api/exchange-rates?currency_id=1&days=7
```

---

## Postman

Postman collection and environment files are located in:

```text
postman/
```

---

## Notes

Exchange rates are loaded from Frankfurter API.

Some currencies may be unavailable in the provider response for historical dates. The application stores only rates returned by the external API.

---

## Project Structure

Important files and directories:

```text
app/
├── Console/Commands/SyncExchangeRates.php
├── Http/Controllers/Api/
├── Http/Requests/ExchangeRateFilterRequest.php
├── Models/
├── Services/ExchangeRateService.php

resources/
├── js/dashboard.js
├── views/dashboard.blade.php

routes/
├── api.php
├── console.php
├── web.php

postman/
docker/
```