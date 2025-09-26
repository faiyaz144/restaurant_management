Restaurant Management System
A complete web-based Restaurant Management System built with PHP, MySQL, and Bootstrap. This system provides a comprehensive solution for managing all aspects of a restaurant business.

https://img.shields.io/badge/Version-1.0.0-brightgreen
https://img.shields.io/badge/PHP-7.4%252B-777BB4
https://img.shields.io/badge/MySQL-5.7%252B-4479A1
https://img.shields.io/badge/Bootstrap-5.3-7952B3

📋 Table of Contents
Features

Screenshots

Installation

Database Setup

Usage

API Endpoints

Project Structure

Technologies Used

Contributing

License

✨ Features
🔐 Authentication
Secure admin login system

Session management

Role-based access control

📊 Dashboard
Real-time statistics and metrics

Recent activity overview

Quick insights into business performance

👥 Customer Management
Add new customers

View customer database

Customer information management

Contact details storage

🍽️ Menu Management
Complete menu item management

Categorization (Appetizers, Main Course, Desserts, Beverages)

Price management

Availability status tracking

👨‍💼 Employee Management
Employee database management

Role assignment (Manager, Chef, Waiter, etc.)

Salary information

Contact details

📅 Reservation System
Table reservation management

Customer booking system

Reservation status tracking (Pending, Confirmed, Cancelled)

Date and time scheduling

🛒 Order Management
Order creation and tracking

Status updates (Pending, Preparing, Ready, Served)

Customer order history

Employee assignment

💰 Billing System
Invoice generation

Tax and discount calculations

Payment method tracking

Payment status management

📈 Reporting
Sales reports

Customer analytics

Revenue tracking

Performance metrics

🖼️ Screenshots
Login Page
https://screenshots/login.png

Dashboard
https://screenshots/dashboard.png

Customer Management
https://screenshots/customers.png

Menu Management
https://screenshots/menu.png

🚀 Installation
Prerequisites
XAMPP (Apache + MySQL + PHP)

Web browser (Chrome, Firefox, Safari, Edge)

PHP 7.4 or higher

MySQL 5.7 or higher

Step-by-Step Installation
Download and Install XAMPP

Download XAMPP from https://www.apachefriends.org/

Install it in your preferred directory (usually C:\xampp on Windows)

Clone or Download the Project

bash
# Clone the repository
git clone https://github.com/yourusername/restaurant-management-system.git

# Or download the ZIP file and extract it
Setup Project Directory

Copy the project files to your XAMPP htdocs folder:

text
C:\xampp\htdocs\restaurant\
Start XAMPP Services

Open XAMPP Control Panel

Start Apache and MySQL services

Access the Application

Open your web browser

Navigate to: http://localhost/restaurant/

🗃️ Database Setup
Automatic Setup
Access phpMyAdmin: http://localhost/phpmyadmin

Create a new database named restaurant_management

Import the SQL file from the project directory

Manual Database Creation
Run the following SQL commands in phpMyAdmin:

sql
CREATE DATABASE restaurant_management;
USE restaurant_management;

-- Admin table
CREATE TABLE Admin (
    Admin_ID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Role VARCHAR(50) DEFAULT 'Administrator',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customer table
CREATE TABLE Customer (
    Customer_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add other tables as per the complete SQL schema...
Default Login Credentials
Username: admin

Password: admin123

💻 Usage
Getting Started
Login: Use the default credentials to access the system

Dashboard: View overview of restaurant operations

Manage Entities: Use the sidebar to navigate to different management sections

Managing Customers
Navigate to "Customers" section

Click "Add Customer" to create new customer records

View existing customers in the table

Use action buttons to manage customer data

Menu Management
Go to "Menu Management" section

Add new menu items with categories and prices

Set availability status

Update or remove items as needed

Reservation System
Access "Reservations" section

Create new reservations with customer details

Manage reservation status (Confirm, Cancel, Pending)

View upcoming reservations

🔌 API Endpoints
The system provides RESTful API endpoints for all operations:

Authentication
POST /api.php?action=login - Admin login

Customer Management
GET /api.php?action=get_customers - Get all customers

POST /api.php?action=add_customer - Add new customer

POST /api.php?action=delete_customer - Delete customer

Menu Management
GET /api.php?action=get_menu - Get all menu items

POST /api.php?action=add_menu_item - Add menu item

POST /api.php?action=delete_menu_item - Delete menu item

Employee Management
GET /api.php?action=get_employees - Get all employees

POST /api.php?action=add_employee - Add employee

POST /api.php?action=delete_employee - Delete employee

Reservation Management
GET /api.php?action=get_reservations - Get all reservations

POST /api.php?action=add_reservation - Add reservation

POST /api.php?action=update_reservation_status - Update reservation status

Order Management
GET /api.php?action=get_orders - Get all orders

POST /api.php?action=add_order - Create order

POST /api.php?action=update_order_status - Update order status

Billing
GET /api.php?action=get_bills - Get all bills

POST /api.php?action=add_bill - Create bill

Dashboard
GET /api.php?action=get_dashboard_data - Get dashboard statistics

📁 Project Structure
text
restaurant-management-system/
│
├── index.html                 # Main application frontend
├── api.php                   # Backend API endpoints
├── README.md                 # Project documentation
│
├── screenshots/              # Application screenshots
│   ├── login.png
│   ├── dashboard.png
│   └── ...
│
└── database/
    ├── schema.sql           # Complete database schema
    └── sample-data.sql      # Sample data for testing
🛠️ Technologies Used
Frontend
HTML5 - Markup language

CSS3 - Styling and responsive design

Bootstrap 5 - UI framework

JavaScript (ES6+) - Client-side functionality

Font Awesome - Icons

Backend
PHP 7.4+ - Server-side scripting

MySQL - Database management

RESTful API - Backend communication

Development Tools
XAMPP - Local development environment

phpMyAdmin - Database management

Git - Version control

🤝 Contributing
We welcome contributions to improve the Restaurant Management System! Here's how you can help:

Reporting Issues
Use the GitHub Issues tab to report bugs

Provide detailed information about the issue

Include steps to reproduce the problem

Feature Requests
Suggest new features in the Issues section

Explain the use case and benefits

Code Contributions
Fork the repository

Create a feature branch (git checkout -b feature/AmazingFeature)

Commit your changes (git commit -m 'Add some AmazingFeature')

Push to the branch (git push origin feature/AmazingFeature)

Open a Pull Request

Development Guidelines
Follow PHP PSR standards

Write clear, commented code

Test thoroughly before submitting

Update documentation as needed

📋 To-Do List
Planned Features
Advanced reporting with charts

Inventory management

Supplier management

Multi-language support

Mobile app companion

Online ordering integration

Customer loyalty program

Table management system

Staff scheduling

Expense tracking

Technical Improvements
Enhanced security features

Database backup system

Performance optimization

API documentation

Unit tests

Docker deployment

🐛 Troubleshooting
Common Issues
Database Connection Error

Check if MySQL service is running in XAMPP

Verify database credentials in api.php

Ensure database exists and tables are created

Login Issues

Verify default credentials (admin/admin123)

Check browser console for errors

Clear browser cache and cookies

Page Not Loading

Ensure files are in correct directory (htdocs/restaurant/)

Check Apache service is running

Verify file permissions

Data Not Saving

Check database connection

Verify table structures match SQL schema

Look for PHP errors in XAMPP logs

Getting Help
If you encounter issues not covered here:

Check the GitHub Issues for similar problems

Create a new issue with detailed information

Include error messages and steps to reproduce

📄 License
This project is licensed under the MIT License - see the LICENSE file for details.

🙏 Acknowledgments
Bootstrap for the responsive UI framework

Font Awesome for the beautiful icons

XAMPP for the development environment

phpMyAdmin for database management

📞 Support
For support and questions:

Create an issue on GitHub

Check the documentation

Review troubleshooting section

⭐ If you find this project useful, please give it a star on GitHub!

<div align="center">
Developed with ❤️ for the restaurant industry
https://img.shields.io/github/stars/yourusername/restaurant-management-system?style=social
https://img.shields.io/github/forks/yourusername/restaurant-management-system?style=social

</div>
📊 System Requirements
Minimum Requirements
PHP: 7.4 or higher

MySQL: 5.7 or higher

Web Server: Apache 2.4 or higher

Browser: Chrome 60+, Firefox 55+, Safari 12+, Edge 79+

RAM: 2GB minimum

Storage: 100MB free space

Recommended Requirements
PHP: 8.0 or higher

MySQL: 8.0 or higher

Web Server: Apache 2.4 with mod_rewrite

Browser: Latest version of Chrome/Firefox

RAM: 4GB or more

Storage: 500MB free space

🔒 Security Features
Password protection for admin access

SQL injection prevention

XSS protection

Session management

Input validation and sanitization

🚀 Deployment
Local Development
Follow the installation steps above

Use XAMPP for local development

Access via http://localhost/restaurant/

Production Deployment
Upload files to web server

Create MySQL database on server

Import database schema

Update database credentials in api.php

Configure web server settings

Set proper file permissions

Security Considerations for Production
Change default admin credentials

Use strong database passwords

Enable HTTPS/SSL

Regular backups

Keep software updated

Monitor server logs
