# Doctor Appointment Management System

A web-based Doctor Appointment Management System built with PHP and MySQL. The project is designed to manage doctor appointments, schedules, and patient-related interactions through a web interface.

## Project Overview

The Doctor Appointment Management System aims to simplify the process of booking and managing doctor appointments. It provides a structured way to handle appointment requests, manage schedules, and access appointment-related information.

## Features

Based on the project structure, the system includes pages and modules related to:

- **User Registration** — Register users through a web interface.
- **Appointment Booking** — Submit doctor appointment requests.
- **Doctor Schedule** — Access doctor schedule information.
- **Dashboard** — Access the application's dashboard.
- **Appointment History** — View previous appointment-related records.
- **Admin Module** — Administrative pages and management functionality.
- **Database Integration** — Connect the PHP application to a MySQL database.

##  Technologies Used

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, and any additional technologies used in the source files
- **Development Environment:** XAMPP or another PHP/MySQL-compatible environment
- **Version Control:** Git and GitHub


## Installation and Setup

### Prerequisites

Make sure you have installed:

- PHP
- MySQL 
- Apache web server
- Git
- XAMPP, or another compatible local development environment

### Set Up the Database

1. Start Apache and MySQL from your local development environment.
2. Open phpMyAdmin in your browser.
3. Inspect the `sql/` directory for the database schema or SQL import file.
4. Create the database required by the application.
5. Import the provided SQL file, if available.

Use the actual database name specified by the SQL file or application configuration.

###  Configure the Database Connection

Open `db_connect.php` and configure the database credentials according to your local environment.

Example configuration:

```php
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database connection failed.");
}
?>
```

**Important:** This is an example only. Keep the existing connection logic if the project uses a different configuration, and never commit real database passwords to GitHub.

###  Run the Application

For XAMPP, place the project directory inside `htdocs` and start Apache and MySQL.

Open the following URL:

```text
http://localhost/doctors_appointments/
```


##  Usage

1. Open the application in your browser.
2. Register or access the available user interface.
3. Explore the appointment booking page.
4. View doctor schedule information.
5. Access the dashboard and previous appointment records where supported.


##  Project Objectives

- Simplify doctor appointment management.
- Organize appointment-related information.
- Provide a web-based interface for users.
- Practice PHP, MySQL, and full-stack web development concepts.

##  Author

**Inzamull Haque**

GitHub: [@Inzamull](https://github.com/Inzamull)

Project Repository: [doctors_appointments](https://github.com/Inzamull/doctors_appointments)

If you find this project useful for learning PHP and MySQL, feel free to explore the source code and suggest improvements.
