# ✈️ Aviora – Airline Reservation System

<p align="center">
  A Web-Based Airline Reservation and Flight Booking Platform
</p>

<p align="center">
  <strong>PHP | MySQL | HTML5 | CSS3 | JavaScript | Tailwind CSS</strong>
</p>

---

## 📌 Project Overview

**Aviora** is a web-based Airline Reservation System designed to simplify and streamline the flight booking process. The platform provides users with an interactive interface to search for available flights, manage traveller information, select seats, choose meals, complete the payment workflow and generate booking tickets.

The system aims to provide a convenient and organized airline reservation experience while demonstrating practical implementation of full-stack web development and database management concepts.

This project was developed as an academic project to gain hands-on experience in web application development, backend programming and database integration.

## 🎯 Project Objectives

- Develop a user-friendly airline reservation platform.
- Implement flight searching and booking functionality.
- Manage traveller information and reservations.
- Provide interactive seat and meal selection.
- Implement a payment and booking confirmation workflow.
- Generate electronic flight tickets.
- Maintain booking records through a centralized database.

## 🚀 Key Features

### 👤 User Management
- User Registration
- Secure Login and Logout
- User Profile Management
- Dashboard

### ✈️ Flight Management
- Search Available Flights
- Search Flights by Source and Destination
- Flight Search Results
- Flight Information Display
- Airport Search

### 🎫 Booking Management
- Flight Booking
- Traveller Details
- Booking Confirmation
- My Bookings
- My Trips
- Booking History

### 💺 Seat Selection
- Interactive Seat Selection
- Window Seat Selection
- Aisle Seat Selection
- Seat Pricing

### 🍽️ Meal Selection
- Meal Selection During Booking
- Meal Preference Management

### 💳 Payment Management
- Payment Workflow
- Payment Processing
- Net Banking Interface
- Wallet Payment
- OTP Verification

### 🎟️ Ticket Management
- Booking Success Page
- Electronic Ticket Generation
- Ticket Information
- Check-in Functionality

### 🎁 Additional Features
- Rewards Management
- Wallet Management
- User Profile Dashboard

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend Development |
| MySQL | Database Management |
| HTML5 | Web Page Structure |
| CSS3 | Styling |
| Tailwind CSS | UI Styling |
| JavaScript | Frontend Interactions |
| XAMPP | Local Development Environment |
| phpMyAdmin | Database Administration |
| AviationStack API | Flight Data Integration |

## 🔄 Application Workflow

The airline reservation process follows these steps:

1. User Registration / Login
2. Search for Flights
3. Select Available Flight
4. Enter Traveller Information
5. Select Preferred Seat
6. Choose Meal Preference
7. Proceed to Payment
8. Complete Payment Workflow
9. Confirm Flight Booking
10. Generate Electronic Ticket

## 🗂️ Project Structure

```text
Airline-Reservation-System/
│
├── assets/
├── images/
├── uploads/
│
├── book_flight.php
├── check-in.php
├── config.php
├── confirm_booking.php
├── dashboard.php
├── db.php
├── fetch_flights.php
├── getFlights.php
├── header.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── search.php
├── search_flights.php
├── search_results.php
├── seat.php
├── seat-selection.php
├── payment.php
├── process_payment.php
├── success.php
├── ticket.php
│
└── README.md
```

*Note: This is a representative structure. Refer to the repository for the complete list of files.*

## ⚙️ Installation and Setup

Follow these steps to run the project locally.

### Prerequisites

Make sure you have installed:

- XAMPP Server
- PHP
- MySQL
- Web Browser
- Code Editor (VS Code recommended)

### Step 1: Clone the Repository

```bash
git clone https://github.com/Bharatputta/Airline-Reservation-System-.git
```

### Step 2: Move the Project

Copy the project folder into your XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open your browser.
2. Navigate to:

```text
http://localhost/phpmyadmin
```

3. Create a new database named:

```text
airline_reservation
```

### Step 5: Import the SQL Database

1. Select the `airline_reservation` database.
2. Click on the Import tab.
3. Select the SQL database file included in this repository.
4. Click Import / Go.
5. Wait for the database import to complete.

### Step 6: Configure Database Connection

Update the database connection settings in the appropriate configuration file.

Example:

```php
<?php

$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "airline_reservation";
$port = 3307;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Database connection failed");
}

?>
```

**Important:** Adjust the connection settings according to your local MySQL configuration. Keep actual credentials and API keys private.

### Step 7: Run the Application

Open your browser and navigate to:

```text
http://localhost/airline_api/
```

The application should now be accessible on your local server.

## 🔌 API Integration

The project uses AviationStack API for flight data integration.

API integration supports retrieving flight-related information for the application.

**Note:** An API key may be required. Configure your own API key privately and do not publish it in the repository.

## 🗄️ Database

The project uses MySQL to manage application data.

The database is named:

```text
airline_reservation
```

Database operations include:

- User Information
- Flight Information
- Booking Records
- Traveller Details
- Seat Selection
- Meal Preferences
- Payment Records
- Ticket Information

The SQL database export is included in the repository for local setup.

## 🔐 Security Considerations

- Keep database credentials private.
- Never expose API keys publicly.
- Validate user inputs.
- Use secure password hashing.
- Protect sensitive user information.
- Use secure session management.
- Avoid storing real payment credentials.

## 📸 Project Screenshots

Screenshots of the application interface and booking workflow can be added here.

Suggested screenshots:

- Homepage
- Login and Registration
- Flight Search
- Flight Search Results
- Traveller Details
- Seat Selection
- Meal Selection
- Payment Page
- Booking Confirmation
- Generated Ticket
- User Dashboard

## 🔮 Future Enhancements

- Integration with real payment gateways.
- Improved flight availability management.
- Enhanced authentication and authorization.
- Email booking confirmations.
- Advanced booking management.
- Improved mobile responsiveness.
- Additional security enhancements.

## 📚 Learning Outcomes

Through this project, I gained practical experience in:

- PHP backend development.
- MySQL database connectivity.
- CRUD operations.
- Frontend web development.
- API integration.
- User authentication.
- Session management.
- Database-driven application development.
- Building end-to-end web application workflows.

## 👨‍💻 Developer

**Bharat Putta**

GitHub: [@Bharatputta](https://github.com/Bharatputta)

Project Repository:

[Airline Reservation System – GitHub](https://github.com/Bharatputta/Airline-Reservation-System-)

---

<p align="center">
  <strong>Aviora – Making Flight Reservations Simpler! ✈️</strong>
</p>

<p align="center">
  ⭐ Thank you for visiting this repository!
</p>
