# ISM Summit Registration System

## 1. Project Overview

The **ISM Summit Registration System** is a Symfony-based web application developed for the Web Engineering project.  
The application supports guest registration for one active ISM summit event, such as the **ISM Data Science Institute Summit** at the ISM Campus Hamburg.

The system allows users to log in, view event information, register for the summit, receive a ticket with a QR code, and print/save the ticket.  
A protected admin backend allows administrators to manage registrations, edit guest data, delete registrations, sort the list, and export registration data in an Excel-compatible CSV file.

This project follows the task requirement to create a Symfony web application with MySQL storage, Twig templates, Bootstrap styling, Doctrine ORM, MVC structure, GitHub version control, and README documentation.

---

## 2. Technology Stack

- **Symfony** – PHP web framework
- **PHP** – Backend programming language
- **MySQL / MariaDB** – Database
- **Doctrine ORM** – Database mapping and entity management
- **Twig** – Template engine
- **Bootstrap** – Frontend styling and responsive layout
- **HTML / CSS** – Page structure and design
- **Git / GitHub** – Version control and repository hosting
- **XAMPP** – Local Apache/MySQL environment

---

## 3. Main Features

### User Features

- User login before accessing the application
- Event information / welcome page
- Registration form for summit guests
- Collection of guest data:
  - First name
  - Last name
  - Email
  - Phone number
  - Company / university
  - Meal preference
  - Newsletter consent
  - Data protection agreement
- Capacity check for available seats
- Duplicate email prevention
- Ticket number generation
- Ticket page with QR code
- Print / Save ticket as PDF using browser print

### Admin Features

- Separate admin login
- Protected admin dashboard
- View all registrations
- Sort registration list
- Edit registration data
- Delete registrations
- Export registrations as CSV / Excel-compatible file
- Admin-only navigation access

---

## 4. Login Credentials

### Normal User

```text
Username: nerddd
Password: user123

adminusername : daddyofthewebsite
Password: exterminator

