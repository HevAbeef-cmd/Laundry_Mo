# Laundry shop Management System

A web-based **Laundry Shop Management & Order Tracking System** built to streamline daily laundry shop operations—from customer registration and dynamic order intake to payment tracking, printable QR claim stubs, automated SMS notifications, and sales reporting.

---

## What Is This Project?

**Laundry** replaces manual logbooks and paper tracking with an integrated digital portal for **Shop Owners**, **Cashiers/Staff**, and **Customers**:
    
- **Order Intake & Dynamic Pricing:** Supports multiple pricing models (`base_plus_excess`, `per_kg_with_min`, `per_piece`, `fixed_per_load`, and `fixed_addon`), express rush surcharges, discounts with required reason tracking, and instant total/balance computation.
- **Workflow & Status Tracking:** Tracks every order through its full lifecycle (`Received` → `In Progress` → `Ready for Pickup` → `Claimed` / `Cancelled`) with a complete timestamped audit trail.
- **QR Code Claim Stubs & Public Tracker:** Generates printable receipts embedded with an SVG QR code. Customers can scan the QR code or enter their order number and the last 4 digits of their phone number on the public tracker (`/track`) to check real-time laundry progress without logging in.
- **Automated SMS Notifications:** Integrates with the **TextBee** SMS gateway to automatically notify customers when orders are received or ready for pickup, with full delivery logs and manual resend support.
- **Customer Directory & Payments:** Fast live customer search, SMS consent tracking, partial/full payment recording (Cash, GCash, Maya, Bank Transfer), and outstanding balance monitoring.
- **Reports & Role-Based Access:** Separate permissions for **Owner** and **Staff** accounts, plus daily sales, monthly sales, service mix, unpaid balances, and SMS usage reports.
- **Modern Monochrome UI:** Clean black-and-white interface with reversed dark mode, subtle color hints, responsive touch targets, and interactive button feedback.

--- https://laundry-shop-ni-em.vercel.app/

## Languages & Technologies Used

### Backend
- **PHP (`^8.3` / 8.5)** — Core server-side programming language.
- **Laravel (`^13.17`)** — Full-stack PHP web framework handling routing, MVC architecture, Eloquent ORM, authentication, validation, and caching.
- **PostgreSQL (SQL)** — Relational database storing users, customers, services, orders, line items, payments, status history, SMS logs, settings, and activity logs.

### Frontend
- **HTML5 & Blade Templates** — Server-rendered views and reusable components.
- **CSS3** — Custom design tokens, `light-dark()` theme switching, responsive layouts, and micro-interaction animations.
- **JavaScript (Vanilla JS)** — Live customer search, real-time order price calculator, theme toggling, and UI interactions.
- **Bootstrap 5.3 & Bootstrap Icons** — Responsive grid system, tables, modals, and iconography.

### Libraries, APIs & Testing
- **`chillerlan/php-qrcode`** — Generates SVG QR codes for printable customer claim stubs.
- **TextBee SMS API** — Cellular SMS gateway for automated customer notifications.
- **PHPUnit (`^12.5`)** — Automated unit and feature testing.

---

## Project Structure

- `example-app/` — Main Laravel application directory
  - `app/Http/Controllers/` — Order, Customer, Payment, Receipt, Report, Service, Setting, SMS, Staff, and Tracking controllers
  - `app/Models/` — Eloquent models (`Order`, `OrderItem`, `Customer`, `Service`, `Payment`, `SmsLog`, `Setting`, `User`, etc.)
  - `app/Services/` — Business logic services (`PricingService`, `QrCodeService`, `SmsService`)
  - `database/migrations/` — PostgreSQL database schema definitions
  - `resources/views/` — Blade UI templates
  - `tests/` — Automated PHPUnit feature and unit tests

---

## Running Locally

```bash
cd example-app
composer install
php artisan migrate --seed
php artisan serve
```

Run the automated test suite:

```bash
cd example-app
php artisan test
```

---

## Database Schema

The application uses a normalized **PostgreSQL** relational database consisting of 10 core domain tables.

### Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ orders : "creates (created_by)"
    users ||--o{ payments : "receives (received_by)"
    users ||--o{ order_status_history : "updates (changed_by)"
    users ||--o{ activity_logs : "performs (user_id)"

    customers ||--o{ orders : "places (customer_id)"
    customers ||--o{ sms_logs : "receives (customer_id)"

    orders ||--|{ order_items : "contains (order_id)"
    orders ||--o{ payments : "settled by (order_id)"
    orders ||--o{ order_status_history : "tracks (order_id)"
    orders ||--o{ sms_logs : "triggers (order_id)"

    services ||--o{ order_items : "referenced in (service_id)"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string phone
        boolean active
    }
    customers {
        bigint id PK
        string name
        string phone
        text address
        boolean sms_consent
        timestamp consent_at
        text notes
    }
    services {
        bigint id PK
        string name
        string pricing_type
        decimal base_price
        decimal min_qty
        decimal excess_rate
        decimal rate
        string unit_label
        boolean includes_supplies
        boolean active
        integer sort_order
    }
    orders {
        bigint id PK
        string order_no UK
        bigint customer_id FK
        bigint created_by FK
        string status
        decimal total_weight
        decimal subtotal
        decimal express_fee
        decimal discount
        string discount_reason
        decimal total
        decimal amount_paid
        timestamp due_at
        text notes
        string tracking_token UK
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint service_id FK
        string description
        string pricing_type
        decimal qty
        decimal unit_price
        decimal excess_qty
        decimal excess_rate
        decimal amount
    }
    payments {
        bigint id PK
        bigint order_id FK
        decimal amount
        string method
        string reference_no
        bigint received_by FK
        timestamp paid_at
        text notes
    }
    order_status_history {
        bigint id PK
        bigint order_id FK
        string status
        bigint changed_by FK
        timestamp changed_at
        text note
    }
    sms_logs {
        bigint id PK
        bigint order_id FK
        bigint customer_id FK
        string phone
        string template_key
        text message
        string status
        string provider
        string provider_ref
        text error
        integer attempts
        timestamp last_attempt_at
        timestamp sent_at
    }
    settings {
        bigint id PK
        string key UK
        longtext value
    }
    activity_logs {
        bigint id PK
        bigint user_id FK
        string action
        string entity
        bigint entity_id
        json meta
    }
```

### Core Tables Summary

| Table | Purpose | Key Relationships |
| :--- | :--- | :--- |
| **`users`** | Shop owner and staff login accounts (`owner`, `staff`) | Referenced by `orders`, `payments`, `order_status_history`, `activity_logs` |
| **`customers`** | Customer profiles, phone numbers, and SMS consent | `1:N` with `orders` and `sms_logs` |
| **`services`** | Laundry service catalog and pricing rules | `1:N` with `order_items` |
| **`orders`** | Order headers, weights, totals, status, and QR `tracking_token` | Belongs to `customers` & `users`; `1:N` with `order_items`, `payments`, `order_status_history`, `sms_logs` |
| **`order_items`** | Individual service line items and computed amounts per order | Belongs to `orders` (`CASCADE`) and `services` (`SET NULL`) |
| **`payments`** | Partial or full payments (`cash`, `gcash`, `maya`, `bank_transfer`) | Belongs to `orders` (`CASCADE`) and `users` (`SET NULL`) |
| **`order_status_history`** | Timestamped audit trail of order status transitions | Belongs to `orders` (`CASCADE`) and `users` (`SET NULL`) |
| **`sms_logs`** | Automated and manual SMS dispatch logs (TextBee gateway) | Belongs to `orders` and `customers` (`CASCADE`) |
| **`settings`** | Key-value shop configuration (shop name, address, SMS credentials) | Standalone (`key` unique) |
| **`activity_logs`** | System-wide audit log of staff/owner actions | Belongs to `users` (`SET NULL`) |
