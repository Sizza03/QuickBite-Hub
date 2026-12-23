\# QuickBite Hub



\*\*A PHP and MySQL Food Ordering and Management System\*\*



\## 1. Project Overview



QuickBite Hub is a web-based food ordering platform designed to allow customers to browse available meals, place orders and manage their orders online.



The system is being developed using PHP, MySQL, HTML, CSS and JavaScript.



\## 2. Technologies Used



\- PHP – Server-side development

\- MySQL – Database management

\- HTML5 – Web page structure

\- CSS3 – Website styling

\- JavaScript – Client-side interactions

\- XAMPP – Local development environment

\- Git and GitHub – Version control and collaboration



\## 3. Main Features



\- Customer registration and login

\- Secure password hashing

\- Login attempt tracking and temporary account lockout

\- Food menu retrieved from the database

\- Online food ordering

\- Order totals calculated on the server

\- Customer dashboard

\- Cash on Delivery payment recording

\- M-Pesa payment integration – In development

\- Credit/debit card payments – Planned



\## 4. Project Structure



```text

QuickBite-Hub/

│

├── index.php

├── register.php

├── login.php

├── logout.php

├── menu.php

├── order.php

├── dashboard.php

├── style.css

├── db.example.php

├── .gitignore

├── README.md

│

└── docs/

```



\## 5. Installation and Setup



1\. Install XAMPP.

2\. Start Apache and MySQL.

3\. Clone or download this repository into `C:\\xampp\\htdocs\\`.

4\. Create a MySQL database named `quickbite`.

5\. Import the required database tables.

6\. Copy `db.example.php` to `db.php`.

7\. Update `db.php` with your local database credentials.

8\. Open `http://localhost/quickbite/` in your browser.



\## 6. Database



The application uses MySQL to store customer accounts, food items, orders and payment records.



The database includes:



\- users

\- items

\- orders

\- payments

\- contacts

\- login\_attempts

\- login\_limits



\## 7. Security



Security measures include:



\- Password hashing using PHP password functions

\- Prepared SQL statements

\- Session management

\- CSRF protection on implemented forms

\- Login attempt monitoring

\- Temporary login lockout

\- Server-side order validation



\## 8. Payment Methods



The project supports Cash on Delivery payment recording. M-Pesa integration through Safaricom Daraja Sandbox is under development. Card payment integration is planned.



\## 9. Development Status



QuickBite Hub is actively under development. Features and documentation will be updated as development progresses.



\## 10. Repository



GitHub: https://github.com/Sizza03/QuickBite-Hub



\---



\*\*QuickBite Hub – Good Food. Great Moments.\*\*

