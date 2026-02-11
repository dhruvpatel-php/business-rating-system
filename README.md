
# Business Listing & Rating System

A simple Business Listing & Rating System built using Core PHP, MySQL, jQuery, AJAX, Bootstrap, and Raty jQuery Plugin.

This system supports full CRUD operations and real-time rating updates without page refresh.

---

## Tech Stack

- Core PHP (No Framework)
- MySQL
- jQuery
- AJAX
- Bootstrap 5
- Raty jQuery Plugin

---

##  Project Structure

business_rating/
│
├── config/
│   └── db.php
│
├── ajax/
│   ├── fetch_businesses.php
│   ├── save_business.php
│   ├── delete_business.php
│   ├── get_business.php
│   ├── save_rating.php
│
├── assets/
│   ├── css/
│   │   └── bootstrap.min.css
│   ├── js/
│   │   ├── jquery.min.js
│   │   ├── bootstrap.bundle.min.js
│   │   └── jquery.raty.js
│
├── index.php
└── README.md

---

##  Database Setup

### Step 1: Create Database

```sql
CREATE DATABASE business_rating;

## import DB into PHPMYADMIN

# Configuration
Open:
config/db.php

Update database credentials:
$host = "localhost";
$db   = "business_rating";
$user = "root";
$pass = "";

 # How To Run Locally
Install XAMPP
Start Apache & MySQL
Place project inside:
htdocs/

#Open browser:
http://localhost/business_rating/

# Features
Business CRUD
Add business (Bootstrap modal + AJAX)
Edit business (Prefilled modal + AJAX)
Delete business (Confirmation + AJAX)
No page refresh
Rating System
Raty jQuery Plugin
Half-star support (0 – 5 scale)
Rating modal submission
Read-only average rating display
Overwrite Logic
If same Email OR Phone exists for the same business, rating is updated
If new user, a new rating is inserted
Real-Time UI Update
Average rating recalculated instantly
Table updates without refresh

# Security
PDO Prepared Statements used
SQL Injection protected
Proper separation of frontend & backend

#Author: DHRUV PATEL
Developed as part of Test Submission to NADSOFT.