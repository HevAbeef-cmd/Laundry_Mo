# Laundry Shop Management System

## Project Plan — SMS Notification and Order Tracking

| Item | Details |
| --- | --- |
| **Project** | Web-based Laundry Shop Management System with SMS Notification and Order Tracking |
| **Program** | BSIT Capstone / Research Project |
| **Academic year** | 2026–2027 |
| **Plan date** | November 16, 2026 |
| **Status** | Draft for adviser review |
| **Recommended stack** | Laravel + Bootstrap + Postgresql |
| **SMS gateway** | TextBee / Semaphore (Philippines) |
| **Deployment** | Vercel + PostgreSQL Database |

> **How to use this document:** This is a working plan covering the build, thesis documentation, and ISO/IEC 25010 evaluation. Dates are sample dates. Adjust them to your school calendar and defense schedule.

---

## Table of Contents

1. [Project Summary](#1-project-summary)
2. [Scope and Limitations](#2-scope-and-limitations)
3. [Recommended Technology Stack](#3-recommended-technology-stack)
4. [MVP Modules and User Roles](#4-mvp-modules-and-user-roles)
5. [Core Workflows](#5-core-workflows)
6. [Data Model](#6-data-model)
7. [Pricing Engine](#7-pricing-engine)
8. [SMS Notification Design](#8-sms-notification-design)
9. [Receipt and Printing](#9-receipt-and-printing)
10. [Reports and Dashboard](#10-reports-and-dashboard)
11. [Testing and ISO/IEC 25010 Evaluation](#11-testing-and-isoiec-25010-evaluation)
12. [Timeline](#12-timeline)
13. [High-Level Sprint Backlog](#13-high-level-sprint-backlog)
14. [Deliverables](#14-deliverables)
15. [Thesis Documentation Alignment](#15-thesis-documentation-alignment)
16. [Risks and Mitigations](#16-risks-and-mitigations)
17. [Budget Estimate](#17-budget-estimate)
18. [Immediate Next Steps](#18-immediate-next-steps)
19. [Open Decisions](#19-open-decisions)
- [Appendix A — SMS Templates](#appendix-a--sms-templates)
- [Appendix B — Functional Test Checklist](#appendix-b--functional-test-checklist)
- [Appendix C — ISO/IEC 25010 Questionnaire Outline](#appendix-c--isoiec-25010-questionnaire-outline)
- [Appendix D — Defense Preparation Questions](#appendix-d--defense-preparation-questions)
- [Appendix E — Definition of Done](#appendix-e--definition-of-done)

---

## 1. Project Summary

### 1.1 Problem

Small laundry shops commonly rely on handwritten claim stubs, notebooks, and manual computation. This leads to:

- misplaced or mixed-up orders,
- incorrect weight-based charges,
- incomplete daily sales records,
- repeated customer inquiries about order status,
- disputes and lost staff time,
- inaccurate revenue reporting.

### 1.2 Proposed solution

A web-based Laundry Shop Management System that:

- records customers and orders,
- computes charges automatically based on weight, service type, and add-ons,
- prints receipts with an order number and QR code,
- tracks order status from receiving to pickup,
- sends SMS notifications when the status changes,
- provides a public order tracking page,
- generates daily and monthly sales reports.

### 1.3 General objective

To develop a Laundry Shop Management System with SMS notification and order tracking for a small laundry business.

### 1.4 Specific objectives

1. Identify the tools and technologies for project development, including the programming language, database, and SMS gateway service.
2. Design and develop the system with modules for customer and order management, automatic price computation, order status tracking, SMS notification, and sales reporting.
3. Conduct system design testing, including functionality testing and user acceptance testing with the shop owner, staff, and customers, using ISO/IEC 25010 as the evaluation basis.

### 1.5 Success criteria

| Criterion | Target |
| --- | --- |
| MVP modules completed | 100% of must-have features |
| Price computation accuracy | 100% match with manual computation during the parallel run |
| SMS sending | Queued or sent within 1 minute of a status change |
| SMS delivery success during testing | At least 95% of test messages accepted by the gateway |
| Functional testing | No critical or high-severity defects open at turnover |
| UAT overall weighted mean | At least 4.00; confirm with adviser whether 4.21 is required |
| Security | No critical vulnerabilities in the security checklist |
| Compatibility | Works on Chrome, Edge, Firefox, Android, iOS, and a 58 mm thermal printer |
| Performance | Main pages load in under 3 seconds on the shop's connection |

---

## 2. Scope and Limitations

### 2.1 In scope

- Staff-managed customer registration and records
- Order encoding with per-kilogram and per-piece services
- Automatic price computation, including minimum weight, express surcharge, and discounts
- Printable receipt with order number and QR code
- Order status workflow and status history
- Public order tracking page using order number and phone verification
- SMS notifications on selected status changes
- Cash and partial payment recording, with balance tracking
- Daily and monthly sales reports
- User roles for owner/administrator and staff
- Basic audit trail and SMS logs
- One laundry shop as the pilot site

### 2.2 Out of scope

- Online payment or payment gateway integration
- Delivery or pickup route management
- Integration with washing machines, dryers, or digital scales
- Separate mobile application
- Customer self-service booking or customer login portal
- Multi-branch management
- Inventory management for supplies
- Payroll, accounting, or full financial statements
- BIR-registered official receipts
- Loyalty programs, promotions engine, or SMS marketing campaigns
- Two-way SMS chatbot

### 2.3 Limitations to state in the paper

- SMS delivery depends on the gateway, mobile network, and available credits.
- The system requires an internet connection for cloud deployment and SMS.
- The study covers only one laundry shop, so results may not generalize to all laundry businesses.
- The receipt is an internal claim stub, not a BIR official receipt.
- Weight is entered manually from the shop's weighing scale; there is no machine integration.
- Sales reports are management reports, not audited financial statements.

### 2.4 Assumptions

- The shop has a stable enough internet connection or mobile data backup.
- The owner and staff have basic computer or tablet literacy.
- The shop uses a standard 58 mm thermal printer or is willing to use A4/PDF receipts.
- Customers have mobile numbers and consent to receive SMS updates.
- The shop can provide a permission letter and test transactions for the pilot.

---

## 3. Recommended Technology Stack

### 3.1 Recommendation

Use **Next.js + TypeScript + PostgreSQL (Prisma ORM) + Tailwind CSS**, deployed on **Vercel**, with **TextBee / Semaphore** for SMS.

This stack uses **PostgreSQL** as a pure Relational Database Management System (RDBMS) paired with **Prisma ORM** for type-safe schema definitions, versioned migrations, and relational integrity — avoiding third-party Backend-as-a-Service (BaaS) platforms as required for academic capstone defenses.

### 3.2 Stack details

| Layer | Choice | Purpose |
| --- | --- | --- |
| App framework | Next.js (App Router) + TypeScript | UI, server actions, route handlers |
| UI | Tailwind CSS + shadcn/ui | Responsive, accessible, print-friendly screens |
| Forms and validation | React Hook Form + Zod | Consistent validation and error messages |
| Database | PostgreSQL (RDBMS) | Relational ACID database for orders, payments, and reports |
| ORM \& Migrations | Prisma ORM | Type-safe schema, relational models, and versioned migrations |
| Authentication | Session / JWT Auth | Owner and staff role-based access control |
| SMS Gateway | TextBee (Free Android SIM) / Semaphore | Automatic cellular notifications without manual dialing |
| QR code | `qrcode` npm package | Receipt-to-tracking link |
| Dates | `date-fns` | Due dates, reports, formatting |
| Charts | Recharts | Sales dashboard |
| Unit tests | Vitest | Pricing engine and business rule testing |
| Hosting | Vercel + PostgreSQL Database | Scalable deployment with zero BaaS lock-in |

### 3.3 Architecture

Keep the system as **one application**. Do not build a separate React SPA and Express API.

```
Staff / Owner
    │
    ▼
Next.js on Vercel
    ├── Server Actions / Route Handlers
    ├── Prisma Client (PostgreSQL ORM)
    ├── SMS Gateway (TextBee / Semaphore)
    └── Sales Reports & Live Dashboard
            │
            ▼
    PostgreSQL Database
            ▲
            │
Customer ───┘
    /track/[token]  (public page, no login)
```

### 3.4 Why this stack fits

- **Pure Relational Database (RDBMS):** Fully satisfies university defense requirements (no BaaS shortcuts like Supabase/Firebase).
- **Prisma Migrations:** Version-controlled database schema changes documented directly in Chapter 3 \& 4.
- **CRUD-heavy system:** Most screens are forms, tables, and reports. Next.js server actions and Prisma are productive for this.
- **SMS without manual dialing:** Automatic HTTP dispatch via TextBee (Android SIM) or Semaphore.
- **Receipt printing is browser-based:** Print CSS works with standard 58 mm thermal printers.
- **Public tracking is a server-rendered route:** No customer accounts needed.
- **TypeScript and Zod reduce pricing and status bugs.**

### 3.5 Alternative stack

Use **Laravel + MySQL + Blade + Bootstrap** if:

- the adviser specifically requires PHP/MySQL, or
- the shop will use cheap shared cPanel hosting.

### 3.6 Deployment notes

- Connect to PostgreSQL using standard connection string (`postgresql://...`).
- Run `npx prisma migrate deploy` during deployment.
- Take a `pg_dump` backup before the defense and keep a local copy.
- Use environment variables for `DATABASE_URL` and SMS API keys.

---

## 4. MVP Modules and User Roles

### 4.1 User roles

| Role | Access |
| --- | --- |
| **Owner / Administrator** | Full access: dashboard, orders, customers, services, payments, reports, SMS logs, staff accounts, settings, audit log |
| **Staff** | Create and update orders, register customers, record payments, update statuses, print receipts, view limited reports |
| **Customer** | No login; receives SMS and accesses the public tracking page |

### 4.2 Module breakdown

| Module | Must-have features | Acceptance criteria |
| --- | --- | --- |
| **Authentication** | Login, logout, owner-created staff accounts, role checks | Only active users can log in; staff cannot open owner-only pages |
| **Customers** | Create, edit, search, view order history, SMS consent | Duplicate phone numbers are detected; phone numbers are normalized to PH format |
| **Services and prices** | Per-kg and per-piece services, minimum weight, add-ons, active/inactive | Changing a service does not change past orders |
| **Orders** | Create order, add items, enter weight/pieces, compute total, set pickup date, notes | Total is computed server-side; staff cannot type the total directly |
| **Receipts** | Print 58 mm receipt, reprint, QR code | Receipt shows order number, items, total, balance, pickup date, and QR |
| **Status tracking** | Received, In Progress, Ready for Pickup, Claimed, Cancelled; history | Invalid transitions are blocked; every change is logged with user and time |
| **SMS notifications** | Templates, send on status change, logs, retry, resend, test mode | SMS is sent or queued after the status update; failure does not block the order update |
| **Public tracking** | Lookup by order number + phone last four digits; token link | Wrong phone digits do not reveal order details; rate limiting is enabled |
| **Payments** | Record cash/partial payments, compute balance, payment history | Overpayment is blocked or flagged; balance updates correctly |
| **Reports** | Daily sales, monthly sales, service mix, unpaid orders, SMS usage | Totals reconcile with orders and payments; export to CSV and print |
| **Dashboard** | Orders today, in progress, ready, claimed, sales today, SMS failures | Counts and totals match the underlying records |
| **Settings and audit** | Shop details, receipt footer, SMS triggers, activity log | Only the owner can change settings; changes are logged |

### 4.3 Scope decisions to protect the timeline

- No customer login portal. Staff manage customer records; customers use the public tracking page.
- No online payments. Record cash and partial payments only.
- No separate mobile app. The system is responsive and browser-based.
- No washing machine or scale integration. Weight is entered manually.
- No complex queue service. Use `sms_logs`, retries, and a manual resend button.
- No multi-branch support.
- No delivery or pickup scheduling.

---

## 5. Core Workflows

### 5.1 Order intake

1. Staff searches for an existing customer by name or phone.
2. If the customer is new, staff registers the name, phone number, address, and SMS consent.
3. Staff selects services and enters the weight from the scale or the piece count.
4. The system computes each line and the grand total automatically.
5. Staff adds an optional express surcharge, discount, or notes.
6. Staff records an optional downpayment.
7. The system generates an order number and saves the order with a price snapshot.
8. Staff prints the receipt with a QR code.
9. The system queues the “Order received” SMS.

### 5.2 Status lifecycle

```
Received ──► In Progress ──► Ready for Pickup ──► Claimed
    │              │                  │
    └──────────────┴──────────────────┴──────► Cancelled
```

Rules:

- Only valid transitions are allowed.
- Every transition writes to `order_status_history`.
- The user and timestamp are recorded.
- SMS is triggered only for configured statuses.
- Cancelling a paid order requires an owner note; refund handling is out of scope.
- A claimed order cannot be edited except by the owner, and all edits are logged.

### 5.3 Public order tracking

Two ways to track:

1. **Manual lookup:** `/track` with order number and the last four digits of the customer's phone.
2. **QR link:** `/track/[token]` with a random token generated per order.

The tracking page shows:

- order number,
- masked customer name,
- status timeline,
- items and weight,
- total, amount paid, and balance,
- pickup date,
- shop contact details.

It does **not** show the full phone number, full address, or other customers' data. Add rate limiting to prevent brute-force lookups.

### 5.4 Payments

- Record cash payments at intake or pickup.
- Allow partial payments.
- Compute the balance automatically.
- Show payment history on the order page.
- Exclude cancelled orders from sales totals.
- No online payment, refund API, or e-wallet integration. E-wallet payments may be recorded manually as a payment method with a reference number if the shop wants.

### 5.5 Daily operations

- Staff see a queue of orders by status.
- Ready orders are highlighted for pickup.
- Owner sees daily totals, unpaid balances, and SMS failures.
- Reports can be printed or exported at closing time.

---

## 6. Data Model

### 6.1 Tables

| Table | Purpose | Key fields |
| --- | --- | --- |
| `profiles` | Staff and owner accounts | `id` (references `auth.users`), `full_name`, `role`, `active`, `created_at` |
| `customers` | Customer records | `id`, `name`, `phone`, `address`, `sms_consent`, `consent_at`, `notes`, `created_at`, `updated_at` |
| `services` | Service catalog and rates | `id`, `name`, `pricing_type`, `base_price`, `min_qty`, `excess_rate`, `rate`, `unit_label`, `includes_supplies`, `active`, `sort_order` |
| `orders` | Order header | `id`, `order_no`, `customer_id`, `created_by`, `status`, `total_weight`, `subtotal`, `express_fee`, `discount`, `total`, `amount_paid`, `due_at`, `notes`, `tracking_token`, `created_at`, `updated_at` |
| `order_items` | Order lines with price snapshot | `id`, `order_id`, `service_id`, `description`, `pricing_type`, `qty`, `unit_price`, `excess_qty`, `excess_rate`, `amount` |
| `payments` | Payment records | `id`, `order_id`, `amount`, `method`, `reference_no`, `received_by`, `paid_at`, `notes` |
| `order_status_history` | Status audit trail | `id`, `order_id`, `status`, `changed_by`, `changed_at`, `note` |
| `sms_logs` | SMS audit and retry queue | `id`, `order_id`, `customer_id`, `phone`, `template_key`, `message`, `status`, `provider`, `provider_ref`, `error`, `attempts`, `last_attempt_at`, `created_at`, `sent_at` |
| `settings` | Shop configuration | `key`, `value` (JSONB) |
| `activity_logs` | User activity audit | `id`, `user_id`, `action`, `entity`, `entity_id`, `meta`, `created_at` |

### 6.2 Relationships

```
erDiagram
    PROFILES ||--o{ ORDERS : creates
    CUSTOMERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    SERVICES ||--o{ ORDER_ITEMS : priced_as
    ORDERS ||--o{ PAYMENTS : has
    ORDERS ||--o{ ORDER_STATUS_HISTORY : logs
    ORDERS ||--o{ SMS_LOGS : notifies
    CUSTOMERS ||--o{ SMS_LOGS : receives
    PROFILES ||--o{ ACTIVITY_LOGS : performs
```

### 6.3 Data integrity rules

- Phone numbers are stored in `+639XXXXXXXXX` format.
- Money uses `numeric(10,2)`; weights use `numeric(6,2)`.
- `order_no` is unique and generated atomically in a Postgres function or sequence. Do not use `COUNT(*) + 1`.
- `tracking_token` is a random UUID or a cryptographically random string.
- `order_items` stores a snapshot of the service name, pricing type, and unit price.
- `orders.status` uses a database enum or a check constraint.
- `payments.amount` must be greater than zero.
- `orders.amount_paid` is updated in the same transaction as the payment insert.
- Deleting customers or orders is soft-delete or disabled; use cancellation instead.
- Add indexes on `orders(order_no)`, `orders(status)`, `orders(created_at)`, `customers(phone)`, and `sms_logs(status)`.
- Use `timestamptz` for all timestamps.

---

## 7. Pricing Engine

### 7.1 Service types

| Type | Pricing Model | Unit | Base / Rate | Rules \& Inclusions |
| --- | --- | --- | --- | --- |
| **Full Service (Wash-Dry-Fold)** | `base_plus_excess` | per kg | Base: ₱200.00 for up to 7 kg<br>Excess: ₱30.00/kg | Includes detergent and fabric conditioner. Weights under 7 kg are charged the ₱200 base. |
| **Bulky Items (Comforters, Heavy Blankets)** | `per_kg_with_min` | per kg | ₱60.00/kg<br>Minimum: 3 kg | Heavy items requiring dedicated drum cycles. Minimum charge is ₱180.00. |
| **Wash Only** | `fixed_per_load` | per load | ₱70.00 / load (up to 7 kg) | Customer takes wet laundry; excludes detergent/fabcon unless purchased. |
| **Dry Only** | `fixed_per_load` | per load | ₱70.00 / load (up to 7 kg) | Customer brings wet laundry to dry. |
| **Iron / Press Only** | `per_piece` | per piece | ₱25.00 / piece | Per-piece ironing/pressing service. |
| **Dry Clean** | `per_piece` | per piece | ₱120.00 / piece | Formal wear, suits, barongs, delicate fabrics. |
| **Add-ons** | `fixed` or `per_item` | per item | Extra soap/fabcon sachet: ₱15.00<br>Bleach: ₱15.00 | Optional supplies added to order. |
| **Discounts** | percentage or fixed | per order | Senior Citizen / PWD (20%), Promos | Requires discount reason; owner-approved or documented. |

### 7.2 Formula

```
1. For base_plus_excess (e.g., Full Service):
   if actual_weight <= min_qty:
       line_amount = base_price
   else:
       line_amount = base_price + ((actual_weight - min_qty) * excess_rate)

2. For per_kg_with_min (e.g., Bulky items):
   line_amount = max(actual_weight, min_qty) * rate

3. For per_piece / fixed_per_load:
   line_amount = quantity * rate

subtotal    = sum of all line amounts
express_fee = fixed amount or percentage of subtotal (e.g., +20%)
discount    = fixed amount or percentage of subtotal (with reason)
total       = subtotal + express_fee + add_ons - discount
balance     = total - amount_paid
```

Rules:

- The server computes the total. Staff cannot type it directly.
- Round only the final total to the nearest peso. Keep two decimals internally.
- Store the unit snapshot (base price, excess rate, min weight, rate, line amount) at the time of order creation.
- If a service rate changes later, old orders keep their original prices.
- Any manual adjustment requires a reason and is logged.
- Minimum weight applies to the total weight of that service line, not the whole order.

### 7.3 Worked example

| Item | Computation | Amount |
| --- | --- | --- |
| 8.5 kg Full Service (₱200 base for 7 kg + ₱30/kg excess) | ₱200.00 + (1.5 kg × ₱30.00) | ₱245.00 |
| 4.2 kg Bulky Items (Comforter at ₱60/kg) | 4.2 × ₱60.00 | ₱252.00 |
| Subtotal | 245.00 + 252.00 | ₱497.00 |
| Express +20% | 497.00 × 0.20 | ₱99.40 |
| **Total** | 497.00 + 99.40 | **₱596.00** (₱596.40 internal) |

### 7.4 Edge cases to test

- Weight below 7 kg for Full Service (e.g. 4.5 kg must charge exact base ₱200.00)
- Weight exactly 7.00 kg (must charge exact base ₱200.00)
- Weight with decimal excess, e.g. 8.35 kg (₱200 + 1.35 × ₱30 = ₱240.50)
- Bulky items below minimum weight (e.g. 2.1 kg comforter charged at 3.0 kg min = ₱180.00)
- Zero or negative weight / quantity
- Mixed order with Full Service + Bulky Items + Add-ons
- Express surcharge on discounted order
- Discount greater than subtotal
- Partial payment and balance updates
- Overpayment prevention
- Cancelled order with recorded payment
- Service deactivated after order was created
- Price rate change after order was created

---

## 8. SMS Notification Design

### 8.1 Provider

Use **Semaphore** (Philippines) as the primary gateway.

- REST API with an API key.
- Sender name must be registered and approved.
- Delivery reports are available depending on the account and setup.
- Pay-as-you-go credits.
- Confirm current rates before budgeting.

Fallback providers: Movider, or a local aggregator recommended by the shop. Keep the SMS code behind a small provider interface so it can be swapped.

### 8.2 Triggers

| Status | SMS by default? | Reason |
| --- | --- | --- |
| Received | Yes | Confirms the order and sets expectations |
| In Progress | Optional | Useful but adds cost |
| Ready for Pickup | Yes | The most important notification |
| Claimed | Optional | Thank-you message; nice but not essential |
| Cancelled | Optional | Explains the cancellation |

Make triggers configurable in settings. Show the estimated SMS cost per order.

### 8.3 Reliability

- Save the status change first, then queue the SMS.
- Never block the order update if the gateway is down.
- Insert a row in `sms_logs` with status `pending`.
- Send the SMS via the provider API and update the log to `sent` or `failed`.
- Retry failed messages up to 3 times with backoff (for example, 1 minute, 5 minutes, 15 minutes).
- Use a protected cron endpoint or Supabase scheduled function for retries.
- Add an admin **Resend** button.
- Prevent duplicate messages by checking for an existing `sent` log for the same order and status.
- Store the provider reference number and error message.
- Show SMS failures on the dashboard.

### 8.4 Cost control

- Default to two messages per order: Received and Ready for Pickup.
- Keep messages under 160 characters.
- Use **“P” instead of “₱”** to avoid Unicode SMS charges.
- Avoid emojis and special characters.
- Show SMS credits used and estimated cost in the admin dashboard.
- Use test mode during development so no credits are consumed.
- Monitor the SMS log for duplicate or failed sends.

### 8.5 Privacy and consent

- Ask for SMS consent at customer registration.
- Store `sms_consent` and `consent_at`.
- Include an opt-out instruction in the first message or in the shop's privacy notice.
- Do not include full addresses, full phone numbers, or sensitive notes in SMS.
- Follow the Data Privacy Act of 2012 (RA 10173).
- Limit access to customer data to authorized staff.
- Mask phone numbers in logs where full numbers are not needed.

---

## 9. Receipt and Printing

### 9.1 Receipt contents

- Shop name, address, and contact number
- Order number
- Date and time received
- Customer name
- Items, service type, weight or quantity, unit price, and amount
- Subtotal, express fee, discount, total
- Amount paid and balance
- Pickup date
- QR code for tracking
- Short message: “Please keep this stub and bring it when claiming your laundry.”
- Optional: “This is not a BIR official receipt.”

### 9.2 Printing approach

- Build a receipt page with `@media print`.
- Use `@page { size: 58mm auto; margin: 0; }`.
- Provide a **Print Receipt** button that calls `window.print()`.
- Test on the actual thermal printer early.
- Keep an A4/PDF fallback for shops without a thermal printer.
- Allow reprinting from the order page.
- Log reprints if the owner wants an audit trail.

### 9.3 QR code

- Encode the tracking URL: `/track/[token]`.
- Generate the QR server-side or at print time.
- Keep the token random and unguessable.
- Do not encode the customer's phone number or other personal data in the QR.

---

## 10. Reports and Dashboard

### 10.1 Dashboard

- Orders received today
- Orders in progress
- Orders ready for pickup
- Orders claimed today
- Sales today
- Outstanding balances
- SMS failures
- Low SMS credit warning (manual setting)

### 10.2 Reports

| Report | Contents | Filters |
| --- | --- | --- |
| Daily sales | Orders, gross sales, payments collected, balances, cancellations | Date |
| Monthly sales | Total sales, order count, average order value, service mix | Month |
| Service mix | Revenue and volume by service | Date range |
| Unpaid orders | Ready or claimed orders with balances | Status, date |
| Customer history | Orders and payments per customer | Customer |
| SMS usage | Messages sent, failed, retried, estimated cost | Date range |
| Staff activity | Orders encoded, payments received, status changes | Staff, date range |

### 10.3 Report rules

- Distinguish **sales** (orders created) from **payments collected**.
- Exclude cancelled orders from sales.
- Show both gross and net figures where discounts apply.
- Export to CSV and print to PDF.
- Keep report queries in SQL views or functions for consistency.
- Reconcile report totals with order and payment records before UAT.

---

## 11. Testing and ISO/IEC 25010 Evaluation

### 11.1 Test levels

| Level | What to test | Tool or method |
| --- | --- | --- |
| Unit | Pricing engine, phone normalization, order number format, balance computation | Vitest |
| Integration | Database writes, payment transactions, SMS logging | Test database and SMS test mode |
| End-to-end | Login, create order, print receipt, update status, track order, record payment, view report | Playwright and manual tests |
| Functional | All user stories and edge cases | Test case spreadsheet |
| Performance | Page load, order save, report generation, concurrent users | Browser tools and timing logs |
| Security | Role checks, RLS, IDOR, input validation, secrets | Security checklist and manual tests |
| Compatibility | Browsers, devices, thermal printer | Compatibility matrix |
| UAT | Owner, staff, and customer acceptance | ISO/IEC 25010 questionnaire |

### 11.2 Functional test coverage

Prepare at least **60 test cases** covering:

- Authentication and roles
- Customer registration and duplicate detection
- Service setup and price changes
- Order creation, editing, and cancellation
- Price computation and edge cases
- Receipt printing and reprinting
- Status transitions and history
- SMS sending, failure, retry, and resend
- Public tracking and privacy
- Payments and balances
- Daily and monthly reports
- Settings and audit logs

See [Appendix B](#appendix-b--functional-test-checklist) for a sample checklist.

### 11.3 ISO/IEC 25010 mapping

Use the 8-characteristic 2011 model unless the adviser specifies the 2023 version. The 2023 version adds **Safety**; confirm with your adviser.

| Characteristic | How to evaluate | Evidence |
| --- | --- | --- |
| **Functional suitability** | Functional test cases, unit tests for pricing, parallel run with manual computation | Test report, discrepancy log |
| **Performance efficiency** | Page load time, order save time, report generation, 10 concurrent users | Timing results |
| **Compatibility** | Chrome, Edge, Firefox, Android, iOS, 58 mm thermal printer | Compatibility matrix |
| **Usability** | Task-based tests and Likert survey with owner, staff, and customers | UAT results |
| **Reliability** | SMS retry, backup/restore, two-week pilot, uptime observation | Logs and incident report |
| **Security** | Role-based access, RLS, IDOR, XSS, input validation, audit trail, consent | Security checklist |
| **Maintainability** | TypeScript, modular code, documentation, code review, tests | Technical documentation |
| **Portability** | Deploy on Vercel and run locally; environment-based configuration | Deployment guide |

### 11.4 UAT design

**Respondents:**

- 1 shop owner
- 2–3 staff members
- 30–50 customers (purposive sampling)

**Procedure:**

1. Prepare a consent form and privacy notice.
2. Brief the respondents on the system and the tasks.
3. Let them perform representative tasks:
    - register a customer,
    - create an order,
    - check the computed price,
    - print a receipt,
    - update the status,
    - receive/track the SMS,
    - view the tracking page,
    - record a payment,
    - view a report.
4. Ask them to complete the ISO/IEC 25010 questionnaire.
5. Collect comments and suggestions.
6. Fix critical issues and conduct a short re-test if needed.

**Questionnaire:** 5-point Likert scale (1 = Strongly Disagree, 5 = Strongly Agree). Include 3–5 statements per characteristic. See [Appendix C](#appendix-c--isoiec-25010-questionnaire-outline).

### 11.5 Statistical treatment

Use the weighted mean:

```
Weighted Mean = Σ(f × w) / N
```

Where:

- `f` = frequency of responses
- `w` = weight of the response (1–5)
- `N` = total number of respondents

**Interpretation scale:**

| Range | Interpretation |
| --- | --- |
| 4.21–5.00 | Excellent / Very Acceptable |
| 3.41–4.20 | Very Good / Acceptable |
| 2.61–3.40 | Good / Fair |
| 1.81–2.60 | Fair / Poor |
| 1.00–1.80 | Poor / Not Acceptable |

**Target:** Overall weighted mean of at least **4.00**, with no characteristic below **3.41**. If the panel requires “Very Acceptable,” target **4.21**.

### 11.6 Pilot and parallel run

- Run the system alongside the manual process for **1–2 weeks**.
- Encode the same orders in both the system and the notebook.
- Compare computed totals, weights, and payments daily.
- Log every discrepancy and its cause.
- Use the discrepancy log as evidence for functional suitability.
- Get customer consent before sending test SMS messages.

### 11.7 Security and privacy checklist

- \[ \] Passwords are hashed by Supabase Auth; no plain-text passwords.
- \[ \] Owner-only routes are protected on the server, not just hidden in the UI.
- \[ \] RLS is enabled on all tables that contain customer or order data.
- \[ \] Public tracking does not use the service role key.
- \[ \] Public tracking returns limited fields only.
- \[ \] Rate limiting is enabled on login and tracking endpoints.
- \[ \] Inputs are validated with Zod on the server.
- \[ \] SQL queries use parameterized queries or the Supabase client.
- \[ \] Secrets are stored in environment variables, not in the repository.
- \[ \] Activity logs record sensitive actions.
- \[ \] SMS consent is stored and respected.
- \[ \] Customer data is masked in screenshots and appendix materials.
- \[ \] Backups are taken before the defense and before major changes.
- \[ \] The team has tested with an anonymous/public session and a staff session.

---

## 12. Timeline

**20 working weeks (22 calendar weeks including the December holiday break).** Dates are samples starting November 23, 2026.

| Phase | Working weeks | Sample dates | Key output | Milestone |
| --- | --- | --- | --- | --- |
| Requirements and groundwork | 1–2 | Nov 23 – Dec 6, 2026 | Shop observation, final requirements, SMS account, ERD, wireframes, test plan outline | Requirements sign-off |
| Foundation | 3–4 | Dec 7 – 20, 2026 | Auth, roles, customers, services, settings, layout | Foundation demo |
| Holiday break | — | Dec 21, 2026 – Jan 3, 2027 | No sprint; optional reading and documentation | — |
| Orders and pricing | 5–6 | Jan 4 – 17, 2027 | Order creation, price engine, receipt, QR, order list | Order + pricing demo |
| Status and tracking | 7–8 | Jan 18 – 31, 2027 | Status workflow, history, public tracking, rate limiting | Tracking demo |
| SMS integration | 9–10 | Feb 1 – 14, 2027 | Templates, send on status, logs, retry, resend, test mode | SMS working end-to-end |
| Payments and reports | 11–12 | Feb 15 – 28, 2027 | Payments, balances, daily/monthly reports, CSV export, dashboard | Reports demo |
| QA and security | 13–14 | Mar 1 – 14, 2027 | Unit tests, functional tests, security fixes, performance checks | QA pass |
| UAT and ISO 25010 | 15–16 | Mar 15 – 28, 2027 | UAT sessions, survey, interviews, revisions | UAT results |
| Deployment and documentation | 17–18 | Mar 29 – Apr 11, 2027 | Hosting, training, user manual, technical docs, final paper | Deployment and turnover |
| Buffer and defense | 19–20 | Apr 12 – 25, 2027 | Contingency, demo rehearsal, final defense preparation | Final defense |

**Milestone checklist:**

- \[ \] M1: Requirements, ERD, and wireframes approved
- \[ \] M2: Auth, customers, and services working
- \[ \] M3: Order creation and price computation working
- \[ \] M4: Status workflow and public tracking working
- \[ \] M5: SMS sending and logging working
- \[ \] M6: Payments and reports working
- \[ \] M7: QA and security checks passed
- \[ \] M8: UAT and ISO 25010 results complete
- \[ \] M9: System deployed and users trained
- \[ \] M10: Final defense passed

---

## 13. High-Level Sprint Backlog

| Sprint | User stories | Acceptance criteria |
| --- | --- | --- |
| **Sprint 1** — Requirements | As a team, we need approved requirements, an ERD, wireframes, and a working repo. | Shop permission secured; SMS account created; requirements signed off; repo runs locally |
| **Sprint 2** — Foundation | As an owner, I can log in and manage staff accounts. As a staff member, I can register and search customers. As an owner, I can set up services and prices. | Role checks work; customer duplicate detection works; services can be created and deactivated |
| **Sprint 3** — Orders | As a staff member, I can create an order, enter weight or pieces, and print a receipt. | Price is computed server-side; receipt prints; QR opens the tracking page; order list filters by status |
| **Sprint 4** — Tracking | As a staff member, I can update an order's status. As a customer, I can track my order without logging in. | Valid transitions only; history is recorded; public tracking masks personal data; rate limiting works |
| **Sprint 5** — SMS | As an owner, I can configure SMS triggers and view delivery logs. As a customer, I receive an SMS when my order is received and ready. | SMS is sent or queued; failures are logged and retryable; no duplicate messages; test mode works |
| **Sprint 6** — Payments and reports | As a staff member, I can record a payment. As an owner, I can view daily and monthly sales. | Balance updates correctly; reports reconcile; CSV export works; cancelled orders are excluded |
| **Sprint 7** — QA | As a team, we need functional, unit, security, and performance tests. | At least 60 functional cases executed; pricing tests pass; no critical defects; security checklist complete |
| **Sprint 8** — UAT | As a team, we need acceptance results from the owner, staff, and customers. | UAT sessions completed; ISO 25010 means computed; critical feedback addressed |
| **Sprint 9** — Deployment | As a shop, we need a deployed system, a user manual, and training. | Production deployment works; backups configured; owner and staff trained; turnover package complete |
| **Sprint 10** — Defense | As a team, we need a reliable demo and final documentation. | Demo rehearsal completed; backup demo video/screenshots ready; final paper complete |

---

## 14. Deliverables

### 14.1 Software

- \[ \] Working web application
- \[ \] Source code repository with README
- \[ \] Database migrations and seed data
- \[ \] Deployed staging/production environment
- \[ \] Sample data for demonstration
- \[ \] Backup and restore procedure

### 14.2 Documentation

- \[ \] Chapters 1–3 of the research paper
- \[ \] System architecture diagram
- \[ \] Use case diagram and use case descriptions
- \[ \] ERD and data dictionary
- \[ \] DFD Level 0 and Level 1
- \[ \] Screen mockups or wireframes
- \[ \] Test plan and test cases
- \[ \] Functional test results
- \[ \] Security checklist
- \[ \] ISO/IEC 25010 questionnaire
- \[ \] UAT consent forms and results
- \[ \] User manual for owner and staff
- \[ \] Technical documentation and deployment guide
- \[ \] Chapters 4–5 after testing
- \[ \] Final defense slides and demo script

### 14.3 Turnover package

- \[ \] Source code and repository access
- \[ \] Database dump
- \[ \] Environment variable template
- \[ \] Deployment instructions
- \[ \] Admin account and password reset procedure
- \[ \] SMS gateway account ownership and credits
- \[ \] User manual
- \[ \] Warranty/hypercare period agreement, if required by the school

---

## 15. Thesis Documentation Alignment

| Chapter | Contents | Project inputs |
| --- | --- | --- |
| **Chapter 1** | Introduction, problem, objectives, scope, significance, definition of terms | Problem statement, objectives, scope, limitations |
| **Chapter 2** | Review of related literature and studies | Laundry management systems, SMS notification studies, ISO/IEC 25010, Philippine SMS gateways, data privacy |
| **Chapter 3** | Research methodology | Developmental research design, Agile/Scrum, respondents, instruments, data gathering, statistical treatment, ISO 25010 |
| **Chapter 4** | Results and discussion | Functional test results, UAT results, ISO 25010 weighted means, screenshots, discrepancy log |
| **Chapter 5** | Summary, findings, conclusions, recommendations | Findings, limitations, future work |
| **Appendices** | Supporting documents | Permission letter, consent forms, questionnaire, test cases, user manual, code snippets |

**Notes:**

- ISO/IEC 25010 is an evaluation model, not a development methodology. Pair it with **Agile/Scrum** or another development approach in Chapter 3.
- Explain why the chosen stack fits the project: team proficiency, development speed, cost, deployment, and suitability.
- Include a **parallel run** and **discrepancy log** as evidence for functional suitability.
- Mask personal data in screenshots and appendices.
- Keep a copy of the SMS logs and test results for the panel.

---

## 16. Risks and Mitigations

| Risk | Likelihood | Impact | Mitigation |
| --- | --- | --- | --- |
| SMS sender name approval is delayed | Medium | High | Apply in week 1; use test mode; prepare a fallback provider |
| SMS credits run out | Medium | Medium | Budget for credits; default to two messages per order; monitor usage |
| SMS delivery failures | Medium | Medium | Log, retry, show failures, allow resend; explain gateway limitations |
| Shop internet is unreliable | Medium | High | Use mobile data backup; design SMS to queue; test during pilot |
| Thermal printer compatibility issues | Medium | Medium | Test the actual printer early; keep PDF/A4 fallback |
| Supabase free tier pauses | Medium | Medium | Keep the project active; use local Supabase for defense; paid plan if needed |
| Vercel Hobby commercial-use limit | Low | Medium | Use for the study; move to a VPS or paid plan if the shop adopts it |
| Free-tier limits change | Low | Medium | Document limits; keep a migration path |
| Scope creep | High | High | Freeze the MVP; use a change-request log; defer extras to future work |
| Data privacy incident | Low | High | Consent, RLS, server-only keys, access control, masked data, audit logs |
| RLS misconfiguration | Medium | High | Test with anonymous, staff, and owner sessions; security checklist |
| Duplicate SMS | Medium | Low | Idempotency check per order and status |
| Duplicate orders or customers | Medium | Medium | Search by phone; duplicate detection; confirmation step |
| Wrong phone number | High | Medium | Validate PH format; read the number back to the customer |
| Order number race condition | Low | High | Generate atomically in a database function or sequence |
| Price change alters old orders | Medium | High | Store price snapshots in `order_items` |
| Team skill gaps | Medium | Medium | Pair programming; code review; choose the familiar stack |
| Single-shop limitation | Certain | Low | Acknowledge in the paper; recommend multi-shop testing as future work |
| Defense demo failure | Medium | High | Rehearse; prepare screenshots and a backup video; test the day before |
| Panel asks “why not existing software?” | Medium | Medium | Prepare a comparison: local fit, SMS, cost, single-shop workflow, customization |

---

## 17. Budget Estimate

Estimates only. Confirm current prices before purchasing.

| Item | Estimated cost | Notes |
| --- | --- | --- |
| Domain name | ₱600–1,500/year | Optional; a free Vercel URL is enough for the study |
| Hosting | ₱0 for the study | Vercel + Supabase free tiers; production may cost ₱3,000–6,000/year or a $5–10/month VPS |
| SMS credits | ₱1,000–2,000 | At roughly ₱0.50–0.70 per SMS; confirm current rates |
| Thermal printer | ₱1,500–2,500 | Only if the shop does not have one |
| SSL certificate | ₱0 | Included with Vercel/Supabase |
| Miscellaneous | ₱1,000 | Printing, transportation, contingency |
| **Total** | **\~₱4,000–10,000** | Excluding the printer if already available |

**SMS cost example:** 30 orders/day × 2 messages × ₱0.60 = ₱36/day, or about ₱1,080/month. Monitor actual usage during the pilot.

---

## 18. Immediate Next Steps

### This week

- \[ \] Confirm the adviser's required stack, methodology, and defense dates.
- \[ \] Decide between the Next.js + Supabase stack and the Laravel fallback.
- \[ \] Secure the partner laundry shop and a letter of permission.
- \[ \] Interview the owner about services, rates, minimum weights, status names, and SMS preferences.
- \[ \] Create a Semaphore account and apply for a sender name.
- \[ \] Create the GitHub repository and a Next.js project.
- \[ \] Create the Supabase project in the Singapore region.
- \[ \] Draft the ERD, use case diagram, and 5–6 key wireframes.
- \[ \] Draft the Chapter 1–3 outline.

### Next two weeks

- \[ \] Finalize the requirements and get sign-off.
- \[ \] Build the pricing engine and its unit tests.
- \[ \] Set up authentication and role-based routing.
- \[ \] Build customer and service management.
- \[ \] Prepare the functional test case spreadsheet.
- \[ \] Prepare the ISO/IEC 25010 questionnaire and consent form.
- \[ \] Procure or borrow a 58 mm thermal printer for testing.

---

## 19. Open Decisions

| Decision | Options | Recommendation |
| --- | --- | --- |
| Development stack | Next.js + Supabase vs. Laravel + MySQL | Choose based on team skill; Next.js for this team |
| Customer login | Yes vs. No | No; staff-managed records + public tracking |
| SMS triggers | Received + Ready vs. all statuses | Default to Received + Ready; make In Progress optional |
| Payment methods | Cash only vs. cash + manual e-wallet reference | Cash + manual e-wallet reference; no online payment |
| Order number format | `LDR-2026-000123` vs. daily sequence | Daily or yearly sequence generated atomically |
| Minimum weight and rates | ₱200 base for 7 kg + ₱30/kg excess; ₱60/kg bulky items (3 kg min) | Confirmed: Philippine provincial laundry model with supplies included |
| UAT sample size | 30 vs. 50 customers | 30–50, depending on access and adviser guidance |
| UAT target mean | 4.00 vs. 4.21 | Confirm with the adviser |
| ISO 25010 version | 2011 (8 characteristics) vs. 2023 (adds Safety) | Confirm with the adviser; use 2011 by default |
| Production hosting | Free tiers vs. low-cost VPS | Free tiers for the study; VPS/paid plans for commercial use |
| Customer booking page | Include vs. exclude | Exclude from the MVP; list as future work |
| Delivery management | Include vs. exclude | Exclude; list as future work |

---

## Appendix A — SMS Templates

Keep messages under 160 characters. Use “P” instead of “₱”. Avoid emojis and special characters.

### A.1 Order received

```
Hi {name}, {shop} received order #{order_no}. {weight}kg, total P{total}. Pickup: {date}. Track: {link}
```

### A.2 In progress (optional)

```
Hi {name}, order #{order_no} is now in progress. We will text you when it is ready. - {shop}
```

### A.3 Ready for pickup

```
Hi {name}, order #{order_no} is ready for pickup. Balance: P{balance}. Please bring your stub. - {shop}
```

### A.4 Claimed (optional)

```
Thank you, {name}! Order #{order_no} has been claimed. We hope to see you again. - {shop}
```

### A.5 Cancelled (optional)

```
Hi {name}, order #{order_no} has been cancelled. Please contact {shop} at {phone} for questions.
```

### A.6 Template rules

- Replace placeholders with validated values.
- Truncate long names gracefully.
- Do not include full addresses or full phone numbers.
- Include the shop name for recognition.
- Include the tracking link only if it fits within the message budget.
- Log the exact message sent for audit.

---

## Appendix B — Functional Test Checklist

Sample test cases. Expand to at least 60.

| ID | Module | Test case | Expected result |
| --- | --- | --- | --- |
| TC-AUTH-01 | Auth | Log in with valid owner credentials | Dashboard opens with owner menu |
| TC-AUTH-02 | Auth | Log in with invalid password | Error message; no session |
| TC-AUTH-03 | Auth | Staff opens an owner-only page | Access denied |
| TC-CUST-01 | Customers | Create a new customer with a valid PH number | Customer saved and searchable |
| TC-CUST-02 | Customers | Create a customer with a duplicate phone | Duplicate warning shown |
| TC-CUST-03 | Customers | Enter an invalid phone format | Validation error |
| TC-SVC-01 | Services | Create a per-kg service with a minimum weight | Service appears in order intake |
| TC-SVC-02 | Services | Deactivate a service | Service is hidden from new orders; old orders unchanged |
| TC-ORD-01 | Orders | Create an order with 8.5 kg full service | Total computes as ₱200 base + (1.5 kg × ₱30) = ₱245.00 |
| TC-ORD-02 | Orders | Enter full service weight below 7 kg (e.g. 4.5 kg) | Charged exact base price of ₱200.00 |
| TC-ORD-02b | Orders | Create bulky item order below 3 kg min (e.g. 2.0 kg comforter) | Charged minimum 3.0 kg × ₱60.00 = ₱180.00 |
| TC-ORD-03 | Orders | Create a mixed per-kg and per-piece order | Subtotal equals the sum of lines |
| TC-ORD-04 | Orders | Apply an express surcharge | Total includes the surcharge |
| TC-ORD-05 | Orders | Apply a discount without a reason | Validation error or owner approval required |
| TC-ORD-06 | Orders | Print a receipt | Receipt shows all required fields |
| TC-ORD-07 | Orders | Scan the receipt QR | Tracking page opens |
| TC-STAT-01 | Status | Move Received → In Progress | Status updates; history records user and time |
| TC-STAT-02 | Status | Try an invalid transition | Transition blocked |
| TC-STAT-03 | Status | Cancel an order | Status becomes Cancelled; excluded from sales |
| TC-SMS-01 | SMS | Mark an order Received with SMS enabled | SMS log created; message sent or queued |
| TC-SMS-02 | SMS | Simulate a gateway failure | Log marked failed; resend available |
| TC-SMS-03 | SMS | Resend a failed message | New attempt logged; no duplicate if already sent |
| TC-TRACK-01 | Tracking | Look up with correct order number and phone digits | Status page opens |
| TC-TRACK-02 | Tracking | Look up with wrong phone digits | No order details shown |
| TC-TRACK-03 | Tracking | Open a token link | Status page opens with masked data |
| TC-PAY-01 | Payments | Record a partial payment | Balance decreases correctly |
| TC-PAY-02 | Payments | Record a full payment | Balance becomes zero |
| TC-PAY-03 | Payments | Attempt an overpayment | Blocked or flagged |
| TC-REP-01 | Reports | Generate a daily sales report | Totals match the day's orders |
| TC-REP-02 | Reports | Generate a monthly report | Totals match the month's orders |
| TC-REP-03 | Reports | Export CSV | File opens and matches the report |
| TC-SEC-01 | Security | Public user queries the customer table | Access denied |
| TC-SEC-02 | Security | Staff opens owner settings | Access denied |
| TC-PERF-01 | Performance | Load the order list with 100 orders | Loads within 3 seconds |
| TC-COMP-01 | Compatibility | Print on a 58 mm thermal printer | Layout is readable and not clipped |
| TC-COMP-02 | Compatibility | Open on Android Chrome | Main flows work |
| TC-BACK-01 | Backup | Restore a database dump | Data is intact |

---

## Appendix C — ISO/IEC 25010 Questionnaire Outline

Use a 5-point Likert scale:

- 5 = Strongly Agree
- 4 = Agree
- 3 = Neutral
- 2 = Disagree
- 1 = Strongly Disagree

### C.1 Functional suitability

1. The system performs the order management functions correctly.
2. The computed charges match the shop's price rules.
3. The system provides the features needed for daily operations.
4. The reports show accurate sales and payment totals.

### C.2 Performance efficiency

1. The system responds quickly during order encoding.
2. Pages load fast enough for daily use.
3. The system remains usable when several staff members are working.
4. Reports are generated within a reasonable time.

### C.3 Compatibility

1. The system works on the browsers and devices we use.
2. The receipt prints correctly on our printer.
3. The system works on both computers and mobile devices.
4. The system can be accessed from different locations.

### C.4 Usability

1. The system is easy to learn.
2. The screens are clear and easy to understand.
3. Staff can complete an order without difficulty.
4. Error messages are helpful.
5. The tracking page is easy for customers to use.

### C.5 Reliability

1. The system works consistently without losing data.
2. SMS notifications are sent reliably.
3. The system recovers well from errors.
4. Order and payment records remain accurate after daily use.

### C.6 Security

1. Only authorized users can access sensitive data.
2. Customer information is protected.
3. The system prevents unauthorized changes to orders and payments.
4. The audit trail helps track who made changes.

### C.7 Maintainability

1. The system is organized in a way that is easy to update.
2. The documentation is sufficient for future maintenance.
3. New features can be added without disrupting existing data.
4. The code is readable and well-structured.

### C.8 Portability

1. The system can be deployed on different hosting environments.
2. The system can run locally for testing.
3. The system can be moved to another server with minimal changes.
4. The system works across different browsers and screen sizes.

### C.9 Open-ended questions

1. What do you like most about the system?
2. What problems did you encounter?
3. What features would you like to add?
4. Would you recommend the system to other laundry shops? Why or why not?

---

## Appendix D — Defense Preparation Questions

### D.1 Technology choices

**Why did you choose Next.js and PostgreSQL with Prisma ORM?**

- The team chose **PostgreSQL** as a pure Relational Database Management System (RDBMS) paired with **Prisma ORM**.
- It avoids Backend-as-a-Service (BaaS) platforms like Supabase or Firebase, providing full control over relational integrity, ACID transactions, foreign keys, and versioned schema migrations.
- Prisma ORM generates type-safe database queries and migrations that are version-controlled in the repository and documented in Chapter 3 and Chapter 4.
- Next.js server actions process pricing calculations, orders, and sales reports securely on the server.

**Why not use PHP/MySQL?**

- PHP/MySQL is a valid choice, and Laravel would also fit the system.
- The team chose the stack it can deliver fastest and most reliably.
- The study focuses on the system and its evaluation, not on a specific language.

**Why not use existing laundry software?**

- Existing systems may be expensive, require subscriptions, or not fit the shop's local workflow and SMS needs.
- The proposed system is customized for the pilot shop and the study's objectives.
- It can be extended in future work.

### D.2 System design

**How do you ensure accurate pricing?**

- The server computes all totals.
- Staff cannot type the total directly.
- Unit prices are snapshotted in `order_items`.
- Unit tests cover minimum weight, rounding, discounts, and mixed orders.
- The parallel run compares system totals with manual totals.

**How do you prevent duplicate orders or customers?**

- Search by phone before creating a customer.
- Duplicate phone detection.
- Confirmation step before saving an order.
- Unique order numbers generated atomically.

**How do you handle price changes?**

- Past orders keep their price snapshot.
- New orders use the current service rate.
- Changes are logged in the activity log.

**How do you handle cancelled orders?**

- Cancelled orders are excluded from sales.
- Payments on cancelled orders are flagged for owner review.
- Refund processing is out of scope and listed as future work.

### D.3 SMS and reliability

**What happens if the SMS gateway is down?**

- The order update still saves.
- The SMS is logged as failed.
- The system retries and allows manual resend.
- The dashboard shows SMS failures.

**How do you prevent duplicate SMS?**

- Check for an existing sent log for the same order and status.
- Use idempotency checks before sending.

**How do you handle SMS costs?**

- Default to two messages per order.
- Keep messages under 160 characters.
- Use ASCII text and avoid emojis.
- Show usage and estimated cost in the dashboard.

### D.4 Security and privacy

**How do you protect customer data?**

- Supabase Auth and role-based access.
- RLS on sensitive tables.
- Server-only service role key.
- Limited public tracking fields.
- Consent and privacy notice.
- Audit logs.

**How do you handle data privacy law compliance?**

- Follow RA 10173 principles: consent, purpose limitation, access control, and retention.
- Mask personal data in the paper and screenshots.
- Allow customers to opt out of SMS.

### D.5 Evaluation

**Why ISO/IEC 25010?**

- It is a recognized international standard for software product quality.
- It covers functional suitability, performance, compatibility, usability, reliability, security, maintainability, and portability.
- It provides a structured basis for UAT.

**How do you measure success?**

- Functional test results.
- Price discrepancy log from the parallel run.
- SMS delivery logs.
- UAT weighted means per characteristic and overall.
- Security checklist and performance timings.

**Why only one shop?**

- The study is a pilot implementation.
- A single shop allows deeper observation and a realistic workflow.
- Multi-shop validation is recommended as future work.

---

## Appendix E — Definition of Done

A user story is done when:

- \[ \] The acceptance criteria are met.
- \[ \] The code is reviewed by at least one team member.
- \[ \] Unit or functional tests pass.
- \[ \] The feature works on the staging deployment.
- \[ \] Role and permission checks are verified.
- \[ \] Error and empty states are handled.
- \[ \] The relevant test case is updated and executed.
- \[ \] Documentation or user manual notes are updated.
- \[ \] No critical or high-severity defect remains open.
- \[ \] The adviser or shop owner has seen and accepted the feature, where applicable.

---

**End of plan.**
