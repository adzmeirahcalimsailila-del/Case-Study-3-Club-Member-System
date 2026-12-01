
# Club Member Information System

## Project Information

- Project Name: Club Member Information System
- Technology: HTML, PHP, MySQL, and PDO
- Database Name: club_member_db
- Main Table: members

## Setup Instructions

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Place the club-member-system folder inside the htdocs directory.
4. Open phpMyAdmin at http://localhost/phpmyadmin.
5. Import the database.sql file.
6. Open config.php and set the correct MySQL credentials.
7. Open the system in your browser:

   http://localhost/club-member-system/index.php

## Features

- Create new member records.
- Display all registered members.
- View complete member details.
- Edit existing member information.
- Delete member records with confirmation.
- Validate required fields.
- Validate email addresses using filter_var().
- Restrict membership levels to 1, 2, 3, and 4.
- Use PDO prepared statements for database operations.

## Sample Records

The database includes three fictional sample members:

1. Dakota Flores
2. Liam Smith
3. Ella Johnson
