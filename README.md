# Subscription Tracker API

A modern, production-grade Subscription Tracker Backend built with **Laravel 11**, **PHP 8.3**, and **Sanctum**. 

This application allows users to manually track their recurring subscriptions (SaaS, streaming services, etc.), provides dashboard insights into spending, and automatically sends reminders before upcoming charges.

---

## 🚀 Key Features

- **Auth**: Token-based authentication using Laravel Sanctum.
- **Subscription Management**: Track name, cost, billing cycle (monthly/yearly), next billing date, and status.
- **Spending Dashboard**:
    - **Total Monthly Spend**: Normalizes yearly costs to a monthly average.
    - **Total Yearly Spend**: Normalizes monthly costs to a yearly total.
    - **Active Count**: Real-time count of active subscriptions.
    - **7-Day Forecast**: Lists upcoming payments for the next week.
- **Notification System**:
    - Automatic email and database notifications sent **3 days** before the next charge.
    - Intelligent logic to prevent double-notifications for the same billing cycle.
- **Architecture**:
    - **Service Layer**: Decoupled business logic in `SubscriptionService`.
    - **Form Requests**: Strict input validation.
    - **API Resources**: Consistent JSON response formatting.
    - **Policies**: Granular authorization for subscription owners.
- **CI/CD**: Fully automated pipeline with **Linting (PHPCS)**, **Static Analysis (PHPStan)**, and **Testing (Pest)**.

---

## 🛠 Tech Stack

- **Framework**: Laravel 11
- **Language**: PHP 8.3
- **Authentication**: Laravel Sanctum
- **Database**: MySQL (or SQLite for local)
- **Queue**: Redis (Recommended)
- **Testing**: Pest v3
- **Static Analysis**: PHPStan (Larastan)
- **Linting**: PHP_CodeSniffer (PSR-12)

---

## ⚙️ Installation

### 1. Prerequisites
- PHP 8.3+
- Composer
- MySQL/SQLite
- Redis (for queues)

### 2. Setup
```bash
# Clone the repository
git clone <repo-url>
cd subscription-tracker-backend

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure your database and mail settings in .env
# DB_DATABASE=subscription_tracker

# Run migrations
php artisan migrate

# Start the local server
php artisan serve
```

---

## 🧪 Testing & Quality Control

### Run All Checks (CI Simulation)
```bash
# Run Linting
./vendor/bin/phpcs

# Run Static Analysis
./vendor/bin/phpstan analyze

# Run Feature & Unit Tests
./vendor/bin/pest
```

---

## 📮 API Endpoints

### Authentication
- `POST /api/register`: Create a new account.
- `POST /api/login`: Authenticate and receive a token.
- `POST /api/logout`: Revoke active token.

### Dashboard
- `GET /api/dashboard`: Get spending totals and upcoming payments.

### Subscriptions
- `GET /api/subscriptions`: List all user's subscriptions.
- `POST /api/subscriptions`: Create a new subscription.
- `GET /api/subscriptions/{id}`: View specific subscription.
- `PUT /api/subscriptions/{id}`: Update subscription details.
- `DELETE /api/subscriptions/{id}`: Delete a subscription.

---

## ⏰ Scheduled Tasks

The system runs a daily check for upcoming subscriptions. Ensure your server has a cron entry for the Laravel scheduler:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Or run manually for testing:
```bash
php artisan subscriptions:send-reminders
```

---

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
