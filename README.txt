NEHA — ART PORTFOLIO + CREATIVE COLLABORATIONS
================================================

A PHP/MySQL portfolio website built with HTML5, CSS3, JavaScript, jQuery, AJAX and PHP.
It presents the artist's handmade thread bangles and accepts collaboration enquiries.

PUBLIC PAGES
- index.php: Home page
- gallery.php: Gallery showing all 11 provided artwork photographs together
- about.php: About the artist
- profile.php: Artist name, email address and photo area
- collaborate.php: Collaboration enquiry form (AJAX submission)

PRIVATE ADMIN PAGE
- admin.php: Admin login, enquiry list and Pending/Accepted/Rejected status updates.
- admin_config.php: Change the demo admin password before public hosting.
- Default demo password: ChangeThisAdmin123!
- Open http://localhost/neha_art_portfolio/admin.php to manage enquiries.

PROFILE PHOTO
The profile page currently displays a designed placeholder because no portrait photo was provided.
When ready, place your portrait in the images folder and name it exactly: neha-profile.jpg
The profile page will display it automatically. Use a photo you are comfortable publishing.

LOCAL SETUP (XAMPP)
1. Copy the extracted neha_art_portfolio folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin/ and import database.sql.
   The SQL creates/uses profile_website and adds the status field to collaboration_messages.
   It does not delete the older applications table.
4. Open http://localhost/neha_art_portfolio/
5. Submit a test message using Collaborate, then sign in at /admin.php to view and update it.

DATABASE
includes/db.php defaults to localhost / profile_website / root / blank password.
Change these settings if your local MySQL credentials differ.

CONTACT
rnehasree@gmail.com

NOTE
This is an academic mini-project. The admin login is a basic demonstration, not production-grade
account management. Change the demo password, use HTTPS and secure database credentials before
publishing publicly. No real payments are collected.
