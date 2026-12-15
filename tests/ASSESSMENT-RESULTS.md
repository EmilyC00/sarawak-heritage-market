# Assessment test execution

Run: 15 December 2026. Environment: isolated MySQL 9.7.4, PHP 8.3.37; no production orders used. Local SMTP sink captured mail; this is not public email delivery.

## F1 — Functional — Pass

Requirement: Catalogue filter, sort and pagination

Preconditions: Seeded 20 products

Steps: Fetch category/price/sort/page JSON

Data: Rattan, max RM 100, low/high, pages 1–3

Expected: Matching available items in correct order and paginated

Actual: 5 matches; sorting correct; 20 items over 3 pages

Evidence: automated isolated HTTP and SQL assertions, console output for F1.

## F2 — Functional — Pass

Requirement: Registration, login, profile, logout and hash

Preconditions: New account

Steps: Register; sign in; edit profile; inspect hash; sign out

Data: qa1797304209800@example.test

Expected: Profile saved; password securely hashed; logout effective

Actual: Registered, logged in, updated profile, hash present, signed out

Evidence: automated isolated HTTP and SQL assertions, console output for F2.

## F3 — Functional — Pass

Requirement: Guest cart and checkout authentication

Preconditions: Guest, product #1

Steps: Add quantity 2, update to 1, remove, re-add, checkout then sign in

Data: Product 1

Expected: Totals correct; redirected; cart retained

Actual: RM 379.80 → RM 189.90 → empty; checkout redirected and cart retained

Evidence: automated isolated HTTP and SQL assertions, console output for F3.

## F4 — Functional — Pass

Requirement: Payment, stock, receipt and test email

Preconditions: Signed-in member with one item; local SMTP sink

Steps: Approve payment; check SQL, receipt and mailbox

Data: Product #1, quantity 1

Expected: Confirmed order and payment; stock -1; receipt and captured email

Actual: Order #1 confirmed; stock 5→4; test SMTP captured receipt

Evidence: automated isolated HTTP and SQL assertions, console output for F4.

## F5 — Functional — Pass

Requirement: Admin changes and audit

Preconditions: Confirmed test order; member promoted in isolated DB

Steps: Change price/stock then confirmed→processing; inspect audit and member receipt

Data: Product #1, price 199.90, stock 7

Expected: Changes and 3 audit entries visible

Actual: Price, stock and status audited; receipt retained RM 189.90

Evidence: automated isolated HTTP and SQL assertions, console output for F5.

## V1 — Boundary — Pass

Requirement: Password length

Preconditions: Guest

Steps: Submit short password

Data: Abcdef1!x

Expected: Reject

Actual: Short password rejected

Evidence: automated isolated HTTP and SQL assertions, console output for V1.

## V2 — Boundary — Pass

Requirement: Cart stock limit

Preconditions: Guest, product #2

Steps: Submit qty > stock

Data: 9999

Expected: Reject without cart addition

Actual: Quantity 9999 rejected

Evidence: automated isolated HTTP and SQL assertions, console output for V2.

## V3 — Boundary — Pass

Requirement: Price validation

Preconditions: Admin

Steps: Save product at zero price

Data: 0

Expected: Reject and preserve value

Actual: RM 0 rejected; database price unchanged

Evidence: automated isolated HTTP and SQL assertions, console output for V3.

## S1 — Security — Pass

Requirement: CSRF protection

Preconditions: Guest session

Steps: Submit cart POST without CSRF

Data: Missing token

Expected: 403

Actual: HTTP 403

Evidence: automated isolated HTTP and SQL assertions, console output for S1.

## S2 — Security — Pass

Requirement: Order ownership

Preconditions: Another registered member

Steps: Open first member receipt

Data: Order #1

Expected: No details returned

Actual: Foreign order not found

Evidence: automated isolated HTTP and SQL assertions, console output for S2.

## S3 — Security — Pass

Requirement: Admin authorization

Preconditions: Non-admin member

Steps: Submit admin product action

Data: Valid member CSRF

Expected: 403

Actual: HTTP 403 for member admin request

Evidence: automated isolated HTTP and SQL assertions, console output for S3.

## T1 — Transaction — Pass

Requirement: Concurrent overselling prevention

Preconditions: Two separate users, stock 1

Steps: Send simultaneous payment to two independent PHP workers

Data: Product #20, quantity 1

Expected: Exactly one confirmed; stock 0

Actual: Two simultaneous requests; 1 success; stock 0

Evidence: automated isolated HTTP and SQL assertions, console output for T1.

## T2 — Business rule — Pass

Requirement: Invalid order transition

Preconditions: Processing order #1

Steps: Attempt processing→confirmed

Data: confirmed

Expected: Reject without audit entry

Actual: Processing→confirmed rejected; no audit change

Evidence: automated isolated HTTP and SQL assertions, console output for T2.

## E1 — Failure — Pass

Requirement: Rollback on payment insertion error

Preconditions: Fresh cart in disposable DB

Steps: Install test trigger, checkout, compare stock/orders, drop trigger

Data: Injected SQL error

Expected: No order, payment or stock change

Actual: Injected failure; order count 2, stock 6, cart preserved

Evidence: automated isolated HTTP and SQL assertions, console output for E1.

## E2 — Failure — Pass

Requirement: Mail transport failure after commit

Preconditions: Valid cart; local SMTP port deliberately unavailable

Steps: Request successful payment with unavailable transport in isolated test app

Data: Dead local SMTP port

Expected: Order committed; sent_at remains null

Actual: Order #4 confirmed; sent_at NULL after SMTP connection failure

Evidence: automated isolated HTTP and SQL assertions, console output for E2.

