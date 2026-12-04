# GlowWell Beauty Clinic Management System

A web-based booking and management system for GlowWell Beauty Clinic, which offers facials, massages, hair treatments and wellness services. Customers can book appointments online, and clinic staff and the admin can manage bookings, staff schedules and reports from one place.

This was built as a coursework project for my Systems Development studies at Boston City Campus.

## Features

- Customer registration and login
- Online booking of clinic services (facials, massages, hair treatments, wellness)
- Customer and staff information stored securely in a normal MySQL database
- Fixed weekly staff working hours used to control availability
- Admin dashboard to view and manage bookings
- Staff schedule management
- Reports for the admin
- Input validation and secure backend handling

## Technologies Used

- PHP (CRUD operations and backend logic)
- MySQL (normal database and SQL queries)
- HTML5, CSS3 and JavaScript (user interface)
- VS Code and XAMPP (local development)

## How to Run Locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** from the control panel.
2. Copy this project folder into the `htdocs` folder (usually `C:\xampp\htdocs`).
3. Open `http://localhost/phpmyadmin` and create a new database named `glowwell`.
4. Click **Import**, choose the `.sql` file from this project, and click **Go**. This creates the tables and adds sample data.
5. Make a copy of `config.example.php`, rename the copy to `config.php`, and enter your own database details (host, username, password and database name).
6. Open `http://localhost/glowwell` in your browser.
 
## Admin Login (for testing)

- Username / email: `admin@glowwell.com`
- Password: ` admin123 `

These are sample credentials for local testing only.

## Screenshots

![Home page](screenshots/home.png)
![Booking page](screenshots/booking.png)
![Admin dashboard](screenshots/dashboard.png)

## Author

**Sanele**
Systems Development student, Boston City Campus
GitHub: https://github.com/khoza-224