# Extendable Order and Payment Management API

Laravel-based REST API for managing orders and payments. The payment layer uses a strategy-style gateway contract so a new gateway can be added by creating one class and registering it in configuration.

## Features

- JWT authentication with registration, login, profile, and logout endpoints.
- Order creation, update, delete, show, and paginated listing.
- Order status filtering: `pending`, `confirmed`, `cancelled`.
- Automatic order total calculation from submitted items.
- Payment processing for confirmed orders only.
- Payment listing by all payments or `order_id`.
- Config-driven payment gateways.
- Feature and unit tests for core API behavior and gateway resolution.
- Interactive browser-based test client at `/api-client.html`.

## Requirements

- PHP >= 8.2
- Composer
- SQLite (default) **or** MySQL/PostgreSQL

## Setup

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 3. Create the database

**SQLite (quickest — no server needed):**

```bash
# Linux / macOS
touch database/database.sqlite

# Windows (PowerShell)
New-Item database/database.sqlite -ItemType File
```

**MySQL** — update these values in `.env` before continuing:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Run migrations and seed demo data

```bash
php artisan migrate --seed
```

This creates all tables and loads:

| Data | Count |
|---|---|
| Demo users | 2 |
| Pending orders | 5 |
| Confirmed orders with payments | 8 |
| Confirmed orders awaiting payment | 3 |
| Cancelled orders | 3 |

**Demo credentials:**

| Email | Password |
|---|---|
| `demo@example.com` | `password` |
| `admin@example.com` | `password` |

### 5. Start the development server

```bash
php artisan serve
```

The API is now available at `http://127.0.0.1:8000`.

### 6. Open the test client

Navigate to `http://127.0.0.1:8000/api-client.html` in your browser.

- Click **Authentication** in the sidebar.
- Click `demo@example.com` to pre-fill credentials, then click **Login & Save Token**.
- The green dot in the top-right confirms you are authenticated.
- All pages (Dashboard, Orders, Payments, Raw Request) are now fully functional.

## Running Tests

```bash
php artisan test
```

## Authentication

All order and payment endpoints require:

```http
Authorization: Bearer <access_token>
Accept: application/json
```

Register:

```http
POST /api/auth/register
```

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Login:

```http
POST /api/auth/login
```

```json
{
  "email": "jane@example.com",
  "password": "password123"
}
```

## Main Endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/api/auth/register` | Register user and return JWT |
| POST | `/api/auth/login` | Login and return JWT |
| GET | `/api/auth/me` | Current authenticated user |
| POST | `/api/auth/logout` | Invalidate JWT |
| GET | `/api/orders?status=confirmed&per_page=15` | Paginated order list |
| POST | `/api/orders` | Create order |
| GET | `/api/orders/{order}` | Show order |
| PUT/PATCH | `/api/orders/{order}` | Update order |
| DELETE | `/api/orders/{order}` | Delete order if it has no payments |
| GET | `/api/payments?order_id=1&per_page=15` | Paginated payment list |
| POST | `/api/payments` | Process payment |
| GET | `/api/payments/{payment}` | Show payment |

## Order Payload

```json
{
  "customer_name": "John Buyer",
  "customer_email": "john@example.com",
  "customer_phone": "+201000000000",
  "status": "confirmed",
  "items": [
    {
      "product_name": "Keyboard",
      "quantity": 2,
      "price": 50
    },
    {
      "product_name": "Mouse",
      "quantity": 1,
      "price": 25.5
    }
  ]
}
```

The API calculates `total` as `sum(quantity * price)`.

## Payment Payload

```json
{
  "order_id": 1,
  "method": "credit_card"
}
```

Supported methods are configured in `config/payment_gateways.php`: `credit_card`, `paypal`, and `bank_transfer`.

Business rules:

- Payments can only be processed for orders with status `confirmed`.
- Orders with associated payments cannot be deleted.

## Adding a Payment Gateway

1. Create a class implementing `App\Services\Payments\PaymentGateway`.

```php
namespace App\Services\Payments\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Payments\GatewayResult;
use App\Services\Payments\PaymentGateway;

class StripeGateway implements PaymentGateway
{
    public function process(Order $order, array $config = []): GatewayResult
    {
        return new GatewayResult(
            status: PaymentStatus::Successful,
            transactionReference: 'stripe_'.$order->id,
            payload: ['provider' => 'stripe']
        );
    }
}
```

2. Register it in `config/payment_gateways.php`.

```php
'stripe' => [
    'driver' => App\Services\Payments\Gateways\StripeGateway::class,
    'secret' => env('PAYMENT_STRIPE_SECRET'),
],
```

3. Add the secret to `.env`.

```env
PAYMENT_STRIPE_SECRET=...
```

No controller or route changes are needed because validation reads available methods from configuration and processing resolves the gateway through `GatewayManager`.

## Documentation

The Postman collection is available at `docs/postman/order-payment-api.postman_collection.json`.

## Assumptions

- Payment processing is simulated and intentionally deterministic for tests.
- `bank_transfer` returns a `pending` payment to show that gateways can map to different outcomes.
- The API is user-authenticated but orders are not scoped to a specific user because the assessment did not require ownership rules.
