\# QUICKBITE HUB – DATABASE DESIGN



\## 1. Overview



QuickBite Hub uses MySQL to store and manage customer accounts, food items, orders, payments and authentication records.



\*\*Database name:\*\* `quickbite`



\## 2. Database Tables



| Table | Purpose |

|---|---|

| users | Stores customer account information |

| items | Stores food names, descriptions, prices and images |

| orders | Stores customer food orders |

| payments | Stores payment records and transaction details |

| contacts | Stores customer enquiries |

| login\_attempts | Records failed login attempts |

| login\_limits | Manages temporary login restrictions |



\## 3. Main Table Structures



\### users

\- `id` – Primary key.

\- `name` – Customer name.

\- `email` – Unique email address.

\- `phone` – Customer phone number.

\- `password` – Hashed password.

\- `created\_at` – Registration timestamp.



\### items

\- `id` – Primary key.

\- `name` – Food item name.

\- `description` – Food description.

\- `price` – Item price.

\- `image` – Image location.



\### orders

\- `id` – Primary key.

\- `user\_id` – References the customer.

\- `item` – Ordered food name.

\- `quantity` – Number of items.

\- `total` – Total order cost.

\- `status` – Order status.

\- `order\_date` – Order timestamp.



\### payments

\- `id` – Primary key.

\- `user\_id` – Customer making payment.

\- `order\_id` – Related order.

\- `amount` – Payment amount.

\- `payment\_method` – Selected payment method.

\- `transaction\_reference` – Payment reference.

\- `status` – Payment status.

\- `created\_at` – Payment timestamp.



\### login\_attempts

Records failed login attempts using email, IP address and attempt timestamp.



\### login\_limits

Stores failed attempt counts and temporary account lockout expiry times.



\### contacts

Stores customer names, email addresses, messages and submission timestamps.



\## 4. Relationships



\- One customer can place many orders.

\- One customer can have multiple payment records.

\- Each order belongs to a customer.

\- Payment records are associated with customers and may reference an order.



The `users.id` field is referenced by the `orders.user\_id` and `payments.user\_id` foreign keys.



\## 5. Data Integrity and Security



\- Primary keys uniquely identify records.

\- Foreign keys maintain relationships between customers, orders and payments.

\- Email addresses are unique in the users table.

\- Prepared SQL statements are used for database operations.

\- Passwords are stored as hashes rather than plain text.

\- Payment credentials must be stored outside publicly accessible source code.



\## 6. Database Management



The database is managed through phpMyAdmin during local development using XAMPP.



Production deployment will require secure database credentials, backups and appropriate access permissions.

