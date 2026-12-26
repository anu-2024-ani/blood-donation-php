# BloodLink: Blood Donation Camp Website (PHP + MySQL)

A multi-page website where people can learn about blood donation, register as donors, log in and see a personal dashboard.
Built with PHP, MySQL, HTML and CSS.


![Home page](docs/home.png)
![Registration form](docs/register.png)
Take screenshots (`Win+Shift+S`): home page, registration form and dashboard. Save them in a new `docs/` folder as `home.png`, `register.png`, `dashboard.png`. Don't show real emails or phone numbers.

## Features

- Home, About and Gallery pages about blood donation
- Donor registration: name, email, password, blood group, phone and city
- Passwords are hashed with PHP's `password_hash()`; they are never stored as plain text
- Duplicate email check at registration
- Login with sessions; the dashboard is only available to logged-in users
- Logout that destroys the session
- Show/hide password toggle and a password-match check in the browser
- Responsive layout with a dark gradient theme

## Tech stack

| Part | Technology |
| --- | --- |
| Backend | PHP 8 (mysqli) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, a little JavaScript |
| Local server | XAMPP (Apache + MySQL) |

## Project structure

```
blood-donation-camp/
├── home.php            landing page
├── about.php           about blood donation
├── gallery.php         photo gallery
├── bloodRegform.php    registration form
├── connect.php         handles registration (saves the donor)
├── login.php           login page and login check
├── dashboard.php       page for logged-in donors
├── db.php              same details live in one place
├── logout.php          ends the session
├── database/
└── blood.sql       creates the database and table
└── README.md
```

## Database

Database `blood`, table `blood donation`:

| Column | Type | Notes |
| --- | --- | --- |
| id | INT | Primary key, auto increment |
| Fullname | VARCHAR(100) | Required |
| Email | VARCHAR(120) | Required, unique |
| Password | VARCHAR(255) | Hashed password |
| Bloodgroup | VARCHAR(3) | A+, A-, B+, B-, AB+, AB-, O+, O- |
| Ph_Number | VARCHAR(15) | Required |
| City | VARCHAR(60) | Required |

## Run it locally (XAMPP)

1. Install XAMPP and start **Apache** and **MySQL** from its control panel.
2. Copy this folder into `C:\xampp\htdocs\` and rename it to `blood` (so the path is `C:\xampp\htdocs\blood`).
3. Open **http://localhost/phpmyadmin**, go to the **Import** tab, choose `database/blood.sql` and click **Import**.
4. Open **http://localhost/blood/home.php** in your browser.

The code connects to MySQL as `root` with an empty password, which is XAMPP's default. If your MySQL has a password, change the `mysqli_connect(...)` line in `connect.php` and `login.php`.

> This project is meant for local use and learning. It is not production-ready.

## What I learned

- Building a registration and login system with PHP sessions
- Hashing passwords with `password_hash()` and checking them with `password_verify()`
- Connecting PHP to MySQL with `mysqli` and writing INSERT and SELECT queries
- Protecting a page so only logged-in users can open it
- Writing responsive CSS with flexbox and a gradient theme

## Known issues and roadmap


- [ ] Use prepared statements for every query
- [ ] Escape output (`htmlspecialchars`) on the dashboard
- [ ] Move the database connection into one `db.php` file
- [ ] Add server-side validation for phone, blood group and password length
- [ ] Add a page to search for donors by blood group and city
- [ ] Share the CSS in one `style.css` instead of repeating it in every page
