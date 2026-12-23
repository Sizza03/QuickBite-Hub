\# QUICKBITE HUB – INSTALLATION AND SETUP



\## 1. Requirements



Before installation, ensure you have:



\- Windows, Linux or macOS.

\- XAMPP or another PHP/MySQL development environment.

\- PHP with MySQLi enabled.

\- MySQL or MariaDB.

\- Git.

\- A web browser.



\## 2. Downloading the Project



Clone the GitHub repository:



```bash

git clone https://github.com/Sizza03/QuickBite-Hub.git

```



For XAMPP on Windows, place the project inside:



`C:\\xampp\\htdocs\\quickbite`



\## 3. Starting XAMPP



1\. Open the XAMPP Control Panel.

2\. Start Apache.

3\. Start MySQL.



\## 4. Creating the Database



1\. Open `http://localhost/phpmyadmin`.

2\. Create a database named `quickbite`.

3\. Import the project database structure if an SQL backup is available.

4\. Insert the required menu items.



The database should contain the tables documented in `DATABASE\_DESIGN.md`.



\## 5. Configuring the Database Connection



1\. Open the project folder.

2\. Copy `db.example.php`.

3\. Rename the copy to `db.php`.

4\. Enter the correct database host, username, password and database name.

5\. Save the file.



Do not upload `db.php` or real database credentials to GitHub.



\## 6. Running the Website



Open your browser and visit:



`http://localhost/quickbite/`



The homepage should load if Apache, MySQL and the database connection are configured correctly.



\## 7. Troubleshooting



\- \*\*Database connection error:\*\* Check the credentials in `db.php`.

\- \*\*Page not found:\*\* Confirm the project is inside the XAMPP `htdocs` directory.

\- \*\*Database missing:\*\* Confirm that the `quickbite` database exists.

\- \*\*Apache not starting:\*\* Check whether another application is using its port.



\## 8. Production Deployment



For public hosting, configure the production database, enable HTTPS, protect credentials and test all important features before launch.

