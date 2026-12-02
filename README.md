# Fabrice Corner Restaurant Website

A responsive restaurant website built with HTML, CSS, JavaScript, PHP and MySQL.

## Pages and features
- Home, Menu, About, Reservations and Contact.
- Menu items and photos are loaded from MySQL.
- Search and category filtering on the menu page.
- Reservation and contact forms save records in MySQL.
- Mobile-friendly layout and click-to-call / WhatsApp contact: **+250 782 728 905**.

## Run locally with XAMPP
1. Extract the `Savanna_Bites_Restaurant` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Fresh installation: import `database/restaurant_db.sql` in phpMyAdmin.
4. Existing installation: select the `restaurant_db` database in phpMyAdmin, choose **Import**, and import `database/update_iced_lemon_mint.sql`. This updates only the Iced Lemon Mint image path; it does not delete or replace other records.
5. Check `includes/db_connect.php` if your MySQL username/password differ from default XAMPP (`root` with an empty password).
6. Open `http://localhost/Savanna_Bites_Restaurant/`.

## Menu photos
The Iced Lemon Mint photo is stored locally in `images/iced-lemon-mint.png`, so it does not depend on an external image website. Other menu photos continue using their existing image URLs.

## GitHub and hosting
Upload the extracted project files (not only the ZIP) to your GitHub repository. GitHub is for source-code storage and does not run PHP/MySQL through GitHub Pages. To host this PHP/MySQL website, use a PHP/MySQL hosting provider, configure the production database credentials, import the SQL schema, enable HTTPS, and test the forms before launch.

## Before going live
- Confirm restaurant address, opening hours and prices.
- Set up a business email and secure hosting/database credentials.
- Test reservations and contact messages before launch.
