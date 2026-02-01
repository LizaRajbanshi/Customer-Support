Customer Support Ticketing System
1. Project Overview

This project is a Customer Support Ticketing System developed using PHP and MySQL following the MVC (Model–View–Controller) architectural pattern.
The system allows users to submit support tickets and administrators to manage, update, and resolve them.
It demonstrates CRUD operations, authentication, authorization, secure coding practices, and database interaction, simulating a real-world helpdesk system.

2. Technologies Used
PHP (MVC Architecture)
MySQL (Database)
HTML5, CSS3
JavaScript (AJAX)
Apache Server (XAMPP / College Server)

3. Features Implemented
User Features
User Registration
Login using username or email
Secure password storage using password_hash
Create support tickets
View submitted tickets
Search tickets by keyword
View ticket status with color indicators
Admin Features
Admin login
View all user tickets
Edit ticket details
Update ticket status
Delete tickets
Status color-coded for easy identification
Ticket Status Colors
Open → Green
On Hold → Yellow
Solved → Red
Closed → Blue

4. Security Measures
SQL Injection prevention using prepared statements
XSS protection using htmlspecialchars()
Password hashing using password_hash() and password_verify()
Role-based access control (Admin / User)

5. Database Information
DB name: np02cs4s250017
username: np02cs4s250017
Table: User
Table: Ticket

6. Setup Instructions
Place the project folder inside: htdocs/Customer-Support/

Create database in phpMyAdmin: np02cs4s250017

Import the provided SQL file (or create tables manually).


Update database credentials in:
config/db.php

Run the project: http://localhost/Customer-Support/public/index.php


7. Default Login Credentials
Admin Account
Email: admin@support.com
Password: password

User Accounts
Email: lizarajbanshi1@gmail.com
Password: Rajbanshi


8. Notes
Ticket IDs are auto-incremented by MySQL.

For testing purposes, IDs can be reset using:
TRUNCATE TABLE ticket;


AJAX is used for live ticket status updates.

The system is designed to be extendable for file uploads and email notifications.


9. Future Enhancements
File attachment support
Email notifications for ticket updates
Pagination for large ticket lists
Admin analytics dashboard


10. Conclusion
This project fulfills all the requirements of the assignment by implementing a secure, functional, and well-structured Customer Support Ticketing System using PHP and MySQL with MVC architecture.