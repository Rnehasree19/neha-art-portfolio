Rnehasree19
neha-art-portfolio
Repository navigation
Code
Issues
Pull requests
Agents
Actions
Projects
Wiki
Security and quality
Insights
Settings
Rnehasree19
neha-art-portfolio
Public
Go to file
t
T
Rnehasree19
Rnehasree19
Update README.txt
f2ed088
 · 
30 seconds ago
Name		
assets
Initial commit - Neha Art Portfolio
7 minutes ago
images
Initial commit - Neha Art Portfolio
7 minutes ago
includes
Initial commit - Neha Art Portfolio
7 minutes ago
.gitignore
Initial commit - Neha Art Portfolio
7 minutes ago
Dockerfile
Initial commit - Neha Art Portfolio
7 minutes ago
README.txt
Update README.txt
30 seconds ago
about.php
Initial commit - Neha Art Portfolio
7 minutes ago
admin.php
Initial commit - Neha Art Portfolio
7 minutes ago
admin_config.php
Initial commit - Neha Art Portfolio
7 minutes ago
admin_config_local.php
Initial commit - Neha Art Portfolio
7 minutes ago
collaborate.php
Initial commit - Neha Art Portfolio
7 minutes ago
database.sql
Initial commit - Neha Art Portfolio
7 minutes ago
gallery.php
Initial commit - Neha Art Portfolio
7 minutes ago
index.php
Initial commit - Neha Art Portfolio
7 minutes ago
profile.php
Initial commit - Neha Art Portfolio
7 minutes ago
submit_contact.php
Initial commit - Neha Art Portfolio
7 minutes ago
Repository files navigation
README
# neha.ART & Creative Work
### Art Portfolio and Creative Collaboration Platform

A personal art portfolio website created to showcase handmade thread bangles, introduce the artist, and provide a platform for creative collaboration enquiries.

---

## About the Project

**neha.ART & Creative Work** is a web-based art portfolio developed to present handmade thread bangle creations in an elegant and organized way.

The website allows visitors to explore the artist's work, learn about the artist, and submit collaboration enquiries through an online form.

It also includes an admin dashboard where submitted enquiries can be viewed and their status can be updated.

This project was developed as an individual Web Technology Lab mini project.

## Features

- Responsive and visually appealing user interface.
- Gallery showcasing handmade thread bangle creations.
- Artist introduction and profile page.
- Collaboration enquiry form.
- Client-side and server-side form validation.
- AJAX-based form submission without page reload.
- MySQL database integration using PHP PDO.
- Prepared statements for secure database operations.
- Admin dashboard to view collaboration enquiries.
- Ability to update enquiry status:
  - Pending
  - Accepted
  - Rejected
- Session-based admin authentication.
- CSRF protection for admin actions.

## Website Pages

| Page | Description |
|---|---|
| Home | Introduction to the artist and portfolio. |
| Gallery | Displays handmade thread bangle creations. |
| About | Provides information about the artist and creative work. |
| Collaborate | Allows visitors to submit collaboration enquiries. |
| Artist Profile | Displays the artist's profile information. |
| Admin Dashboard | Allows the administrator to view enquiries and update their status. |

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive layout |
| JavaScript | Client-side interactions |
| PHP | Backend functionality |
| MySQL | Database management |
| PDO | PHP–MySQL database connectivity |
| AJAX | Asynchronous form submission |
| XAMPP | Local development environment |

## Database Design

**Database Name:** `profile_website`

**Table Name:** `collaboration_messages`

| Column | Description |
|---|---|
| id | Unique enquiry ID |
| name | Visitor's name |
| email | Visitor's email address |
| purpose | Purpose of collaboration |
| message | Enquiry message |
| status | Current enquiry status |
| created_at | Date and time of submission |

## Project Structure

```text
neha-art-portfolio/
│
├── assets/
│   └── style.css
│
├── images/
│   └── Artwork and artist profile images
│
├── includes/
│   ├── db.php
│   ├── header.php
│   └── footer.php
│
├── index.php
├── gallery.php
├── about.php
├── collaborate.php
├── profile.php
├── admin.php
├── admin_config.php
├── submit_contact.php
│
├── database.sql
├── Dockerfile
├── .gitignore
└── README.md
```

## Installation and Setup

Follow these steps to run the project locally.

### 1. Install XAMPP

Install XAMPP and start the following services:

- Apache
- MySQL

### 2. Clone the Repository

Open the terminal and execute:

```bash
git clone https://github.com/Rnehasree19/neha-art-portfolio.git
```

### 3. Move the Project

Copy the project folder into:

```text
C:\xampp\htdocs\
```

The project folder should be named:

```text
neha_art_portfolio
```

### 4. Create the Database

1. Open phpMyAdmin.
2. Go to the SQL tab.
3. Open the project's `database.sql` file.
4. Copy and execute the SQL commands.

This creates the `profile_website` database and the `collaboration_messages` table.

### 5. Configure Database Connection

The default local configuration in `includes/db.php` uses:

```text
Host: localhost
Database: profile_website
Username: root
Password: (empty)
```

If your MySQL configuration is different, update the connection settings accordingly.

### 6. Configure Admin Password

Create a file named `admin_config.local.php` in the project root.

Add the following:

```php
<?php
$adminPassword = 'YOUR_OWN_ADMIN_PASSWORD';
?>
```

Replace the placeholder with your chosen password.

**Important:** This is a local configuration file. Do not upload it to GitHub or share your password.

### 7. Run the Website

Open your browser and visit:

```text
http://localhost/neha_art_portfolio/
```

To access the admin dashboard:

```text
http://localhost/neha_art_portfolio/admin.php
```

Log in using the password configured in `admin_config.local.php`.

## Testing

The following functionalities were tested:

| Test Case | Expected Result | Status |
|---|---|---|
| Open website pages | Pages load correctly | Passed |
| Submit valid enquiry | Data saved in MySQL | Passed |
| Submit empty form | Validation prevents submission | Passed |
| Submit enquiry using AJAX | Success message appears without page reload | Passed |
| View enquiries in admin dashboard | Submitted enquiries are displayed | Passed |
| Update enquiry status | Updated status remains after refresh | Passed |
| Database operations | Prepared statements execute successfully | Passed |
| Responsive layout | Website adjusts to different screen sizes | Passed |

## Security Measures

- Prepared statements are used for database queries.
- Server-side validation checks submitted data.
- Password verification is used for admin authentication.
- Session-based access control protects the admin dashboard.
- CSRF tokens protect admin actions.
- HTML output is escaped to reduce cross-site scripting risks.
- Local admin credentials are excluded from version control.

## Future Enhancements

- Email notifications for new collaboration enquiries.
- Image upload functionality for managing artwork.
- Search and pagination in the admin dashboard.
- Enhanced admin authentication and password management.

## Project Information

**Project Name:** neha.ART & Creative Work  
**Project Type:** Individual Web Technology Lab Mini Project  
**Developer:** Neha Sree  
**Email:** rnehasree@gmail.com  

**Development Environment:** XAMPP (Localhost)

**Deployment Status:** Not deployed. The project is developed and tested locally.

---

*Created to showcase handmade art and encourage creative connections.*
About

Personal Art Portfolio and Creative Collaboration Website

Resources
Readme
Activity
Stars
0 stars
Watchers
0 watching
Forks
0 forks
Releases
No releases published
Create a new release
Packages
No packages published
Publish your first package
Contributors
1
 (1)
@Rnehasree19
Rnehasree19
