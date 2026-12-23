\# QUICKBITE HUB – SYSTEM ARCHITECTURE



\## 1. Introduction



QuickBite Hub uses a client-server architecture. Customers interact with the website through a web browser, while PHP processes requests and communicates with the MySQL database.



\## 2. Architecture Overview



The system consists of three main layers:



\### 2.1 Presentation Layer

This is the part customers interact with.



Technologies:

\- HTML5

\- CSS3

\- JavaScript



Responsibilities:

\- Display website pages.

\- Present food items.

\- Provide registration and login forms.

\- Allow customers to submit orders.

\- Display dashboard information.



\### 2.2 Application Layer



PHP handles the server-side operations.



Responsibilities:

\- Process customer registration.

\- Authenticate users.

\- Validate submitted information.

\- Retrieve food items.

\- Process customer orders.

\- Calculate order totals.

\- Record payment information.

\- Manage customer sessions.



\### 2.3 Database Layer



MySQL stores the application's information.



Responsibilities:

\- Store customer accounts.

\- Store food items.

\- Store customer orders.

\- Store payment records.

\- Record failed login attempts.

\- Maintain login lockout information.



\## 3. System Communication



The general communication process is:



1\. A customer opens QuickBite Hub in a browser.

2\. The browser requests a PHP page from the Apache web server.

3\. PHP processes the request.

4\. PHP communicates with MySQL when database information is required.

5\. MySQL returns the requested information.

6\. PHP generates the response.

7\. The browser displays the result.



\## 4. Main System Components



| Component | Responsibility |

|---|---|

| index.php | Homepage |

| register.php | Customer registration |

| login.php | Customer authentication |

| logout.php | Customer logout |

| menu.php | Display available meals |

| order.php | Process food orders |

| dashboard.php | Display customer orders |

| style.css | Website appearance |

| db.php | Database connection |



\## 5. Payment Architecture



QuickBite Hub records payment information in MySQL.



\### Cash on Delivery

The system records the payment as Awaiting collection.



\### M-Pesa

The planned integration uses Safaricom Daraja API. The application will initiate an STK Push and receive payment confirmation through a callback.



\### Credit/Debit Cards

A secure payment gateway integration is planned. Card details will be handled by the payment provider rather than stored directly in QuickBite Hub.



\## 6. Security Architecture



The system incorporates:

\- Password hashing.

\- Prepared SQL statements.

\- Session management.

\- CSRF protection on implemented forms.

\- Login attempt tracking.

\- Temporary account lockout.

\- Server-side input validation.



\## 7. Deployment Architecture



During development:

\- XAMPP provides Apache and MySQL.

\- PHP executes on the local server.

\- Customers' browsers access the website through localhost.



Production deployment will require a compatible PHP hosting environment, a production MySQL database, HTTPS and secure configuration of payment credentials.



\## 8. Future Improvements



\- Administrative management dashboard.

\- Improved order tracking.

\- Payment callback verification.

\- Production payment integrations.

\- More comprehensive automated testing.

