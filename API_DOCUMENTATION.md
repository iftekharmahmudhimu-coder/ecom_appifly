# API Documentation (Phase 1-4)

Base URL: `/api/v1`

Authentication: `Bearer <token>` using Laravel Sanctum personal access tokens.

## Setup

1. Install dependencies (already added): `laravel/sanctum`
2. Run migrations:
   - `php artisan migrate`
3. Ensure API routes are loaded:
   - `bootstrap/app.php` includes `api: routes/api.php`

## Response Format

Success:
```json
{
  "success": true,
  "message": "OK",
  "data": {},
  "meta": {}
}
```

Error:
```json
{
  "success": false,
  "message": "Request failed",
  "errors": {}
}
```

## Phase 1-2: Auth (Sanctum)

### POST `/auth/register`
Body:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "01700000000",
  "password": "secret123",
  "password_confirmation": "secret123"
}
```

### POST `/auth/login`
Body:
```json
{
  "email": "john@example.com",
  "password": "secret123",
  "device_name": "android"
}
```

### GET `/auth/me` (auth)
### POST `/auth/logout` (auth)
### POST `/auth/logout-all` (auth)

## Phase 3: Catalog + Account + Orders

### Catalog (public)
- GET `/catalog/products?search=&category_id=&brand_id=&per_page=20`
- GET `/catalog/products/{id}`
- GET `/catalog/categories`
- GET `/catalog/brands`

### Account (auth)
- GET `/account/profile`
- PUT `/account/profile`
- GET `/account/addresses`
- POST `/account/addresses`
- PUT `/account/addresses/{id}`
- DELETE `/account/addresses/{id}`

### Orders (auth)
- GET `/orders`
- GET `/orders/{id}`
- POST `/orders`
- POST `/orders/{id}/cancel`

Order create body:
```json
{
  "customer_address_id": 1,
  "payment_method": "cod",
  "currency": "USD",
  "promo_code": "SAVE10",
  "discount_amount": 0,
  "notes": "Deliver quickly",
  "items": [
    {"product_id": 10, "quantity": 2},
    {"product_id": 11, "quantity": 1}
  ]
}
```

## Phase 4: Checkout + Payment

### Checkout (auth)
- POST `/checkout/summary`
- POST `/checkout/apply-promo`
- POST `/checkout/confirm`

Summary body:
```json
{
  "items": [{"product_id": 10, "quantity": 2}],
  "promo_code": "SAVE10",
  "discount_amount": 0
}
```

### Payments (auth for init/status, callback open)
- POST `/payments/init`
- GET `/payments/{order}/status`
- POST `/payments/callback/{gateway}`

Init body:
```json
{
  "order_id": 101,
  "gateway": "sslcommerz",
  "return_url": "https://your-app.com/payment-return"
}
```

Callback body:
```json
{
  "order_id": 101,
  "status": "paid",
  "reference": "TXN-12345"
}
```

## Notes

- Orders are tied to the authenticated user.
- Cancel allowed only for `pending` and `processing`.
- Checkout confirms stock before creating order.
- Promo validation checks active, date range, and minimum amount.
