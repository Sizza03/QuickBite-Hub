\# QUICKBITE HUB – FEATURES DOCUMENTATION



\## 1. Customer Registration

Customers create accounts by providing their name, email, phone number and password. Passwords are securely hashed before storage.



\## 2. Customer Login

Registered customers authenticate using their email and password. Successful login creates a session and redirects the customer to the dashboard.



\## 3. Login Security

The login system includes:

\- Password verification.

\- Failed login attempt tracking.

\- Five-attempt threshold.

\- Temporary 15-second lockout.

\- Disabled login fields during lockout.



\## 4. Food Menu

The menu retrieves available food items and prices from the MySQL database. Customers can browse meals before ordering.



\## 5. Food Ordering

Customers select a food item and quantity. The server validates the selection, retrieves the actual database price and calculates the order total before saving it.



\## 6. Customer Dashboard

The dashboard displays the logged-in customer's order information, including items, quantities, totals, dates and order statuses.



\## 7. Payment Recording



\### Cash on Delivery

Records the selected payment method with an initial status of \*\*Awaiting collection\*\*.



\### M-Pesa

The website can record an M-Pesa payment as Pending. Actual STK Push processing and payment confirmation are still under development.



\### Credit/Debit Cards

Card payment integration is planned through a secure payment gateway.



\## 8. Database Management

MySQL stores customer information, menu items, orders, payments and login security records.



\## 9. Website Interface

The interface uses HTML, CSS and JavaScript. Its design uses cream, pale green, navy and coral colours, with responsive layouts for smaller screens.



\## 10. Future Enhancements

\- Automated M-Pesa payment confirmation.

\- Secure card payment processing.

\- Order tracking.

\- Administrative management.

\- Customer contact management.

