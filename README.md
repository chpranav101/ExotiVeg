# 🥦 ExotiVeg – Online E-Commerce Platform for Exotic & Premium Vegetables

ExotiVeg is a full-stack web-based e-commerce platform developed for selling exotic and premium vegetables online.

The platform provides a complete shopping experience for customers and a dedicated administration panel for managing products, categories, orders, users, inventory, and customer messages.

---

## 📌 Project Overview

ExotiVeg is designed as an online marketplace where customers can browse and purchase exotic and premium vegetables through a simple and user-friendly web interface.

The system provides two main modules:

### 👤 Customer Module
Customers can register, login, browse products, search and filter vegetables, manage their cart and wishlist, place orders, manage their profile, change their password, view order history, cancel eligible orders, and contact the ExotiVeg team.

### 🛠️ Admin Module
Administrators can manage products, categories, users, inventory, customer orders, order statuses, and customer contact messages through a dedicated admin panel.

---

## 🎯 Project Objectives

The main objectives of the ExotiVeg project are:

- To develop a user-friendly online vegetable shopping platform.
- To provide customers with an easy way to browse and purchase exotic vegetables.
- To implement secure user authentication.
- To provide shopping cart and wishlist functionality.
- To manage customer orders digitally.
- To provide an administration panel for managing the e-commerce system.
- To maintain product inventory and stock quantities.
- To manage customer enquiries through the Contact Us system.
- To demonstrate practical implementation of PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.

---

## 🚀 Features

## 👤 Customer Features

- User Registration
- User Login
- User Logout
- Profile Management
- Change Password
- Product Browsing
- Product Search
- Category Filtering
- Product Details
- Shopping Cart
- User-Specific Cart
- Wishlist
- Add to Cart
- Update Cart Quantity
- Remove Cart Items
- Clear Cart
- Checkout
- Order Placement
- Order History
- Order Status Tracking
- Order Cancellation
- Contact Us Form

---

## 🛠️ Admin Features

- Admin Login
- Admin Dashboard
- Sales Analytics Dashboard
- Monthly and yearly revenue summaries
- 12-month revenue trend and order status chart
- Top-selling product report
- Product Management
- Add Products
- Edit Products
- Delete Products
- Product Status Management
- Category Management
- Add Categories
- Edit Categories
- Delete Categories
- Order Management
- Order Status Management
- User Management
- Inventory Management
- Stock Monitoring
- Contact Message Management
- View Customer Messages
- Update Message Status
- Delete Customer Messages

---

## 📦 Order Management

The system supports the following order statuses:

- Pending
- Processing
- Shipped
- Delivered
- Cancelled

Customers can cancel orders while they are in eligible statuses.

When an order is cancelled, the associated product stock is restored.

---

## 💬 Contact Message Management

Customers can contact the ExotiVeg team using the Contact Us form.

The following information can be submitted:

- Name
- Email
- Phone Number
- Subject
- Message

Administrators can manage customer messages from the Admin Panel.

Message statuses include:

- New
- Read
- Replied

---

## 💻 Technologies Used

### Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3.3
- Bootstrap Icons

### Backend

- PHP
- PDO

### Database

- MySQL

### Development Environment

- XAMPP
- Apache
- MySQL
- phpMyAdmin
- Visual Studio Code

---

## 🏗️ System Architecture

The project follows a simple web application architecture:

```text
                    ┌──────────────────────┐
                    │       Customer       │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │    ExotiVeg Website  │
                    │   HTML/CSS/Bootstrap  │
                    │     JavaScript       │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │      PHP Backend     │
                    │       + PDO          │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │      MySQL Database  │
                    │    exotiveg_db       │
                    └──────────────────────┘


                    ┌──────────────────────┐
                    │        Admin         │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │     Admin Panel      │
                    │      PHP + Bootstrap  │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │      MySQL Database  │
                    └──────────────────────┘


📂 Project Structure

ExotiVeg/
│
├── index.php
├── products.php
├── product-details.php
├── categories.php
├── about.php
├── contact.php
├── login.php
├── register.php
├── cart.php
├── checkout.php
├── orders.php
├── wishlist.php
├── profile.php
├── logout.php
├── cancel-order.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── images/
│   ├── broccoli.jpg
│   ├── asparagus.jpg
│   ├── zucchini.jpg
│   ├── mushrooms.jpg
│   └── cherry-tomatoes.jpg
│
├── includes/
│   ├── db.php
│   ├── header.php
│   ├── footer.php
│   └── auth.php
│
├── admin/
│   ├── index.php
│   ├── products.php
│   ├── categories.php
│   ├── orders.php
│   ├── users.php
│   ├── inventory.php
│   ├── messages.php
│   │
│   └── includes/
│       ├── admin_header.php
│       └── admin_footer.php
│
├── uploads/
│
├── database/
│   └── exotiveg.sql
│
└── README.md


🗄️ Database

Database Name:

exotiveg_db

The project uses MySQL for storing users, products, categories, orders, inventory, and customer messages.

📊 Main Database Tables
1. users

Stores customer and administrator account information.

Main fields include:

id
name
email
password
phone
role
created_at
2. products

Stores information about vegetables available on the platform.

Main fields include:

id
category_id
name
description
price
unit
stock_quantity
origin
shelf_life
image
status
created_at
3. categories

Stores product categories.

Current categories include:

Leafy Greens
Premium Vegetables
Root Vegetables
Mushrooms
Salad Vegetables
4. orders

Stores customer order information.

Main information includes:

Order ID
User ID
Customer Name
Customer Email
Customer Phone
Address
City
State
Pincode
Total Amount
Order Status
Payment Method
Order Date
5. order_items

Stores individual products associated with each order.

It connects orders with the products purchased by customers.

6. contact_messages

Stores messages submitted through the Contact Us form.

Main fields include:

id
name
email
phone
subject
message
status
created_at

Message statuses:

New
Read
Replied
🔐 Security Features

The project implements several basic security practices:

Password hashing using PHP password_hash()
Password verification using password_verify()
PDO prepared statements
Session-based authentication
Role-based admin authentication
User-specific cart management
User-specific order access
Server-side validation
HTML output escaping using htmlspecialchars()
Protected admin pages
Protected customer account pages
🛒 Customer Workflow
                ┌──────────────┐
                │    Register  │
                └──────┬───────┘
                       │
                       ▼
                ┌──────────────┐
                │     Login    │
                └──────┬───────┘
                       │
                       ▼
              ┌─────────────────┐
              │ Browse Products │
              └────────┬────────┘
                       │
                       ▼
              ┌─────────────────┐
              │ Search / Filter │
              └────────┬────────┘
                       │
                       ▼
             ┌──────────────────┐
             │ Product Details  │
             └─────────┬────────┘
                       │
                       ▼
                ┌────────────┐
                │ Add to Cart│
                └──────┬─────┘
                       │
                       ▼
                ┌────────────┐
                │  Checkout  │
                └──────┬─────┘
                       │
                       ▼
                ┌────────────┐
                │ Place Order│
                └──────┬─────┘
                       │
                       ▼
                ┌────────────┐
                │ View Order │
                └────────────┘
👨‍💼 Admin Workflow
                 ┌──────────────┐
                 │ Admin Login   │
                 └──────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │ Admin Dashboard│
                └───────┬───────┘
                        │
        ┌───────────────┼────────────────┐
        │               │                │
        ▼               ▼                ▼
   ┌─────────┐    ┌───────────┐    ┌───────────┐
   │Products │    │ Categories│    │ Inventory │
   └─────────┘    └───────────┘    └───────────┘
        │
        ▼
   ┌─────────┐
   │ Orders  │
   └────┬────┘
        │
        ▼
   ┌─────────┐
   │  Users  │
   └────┬────┘
        │
        ▼
   ┌──────────┐
   │ Messages │
   └──────────┘
🔄 Order Status Workflow
Pending
   │
   ▼
Processing
   │
   ▼
Shipped
   │
   ▼
Delivered

An eligible order can also be cancelled:

Pending / Processing
          │
          ▼
       Cancelled
⚙️ Installation & Setup
Step 1 – Install XAMPP

Install XAMPP with the following components:

Apache
MySQL
phpMyAdmin
Step 2 – Copy the Project

Copy the ExotiVeg folder into:

C:\xampp\htdocs\

The final project location should be:

C:\xampp\htdocs\ExotiVeg
Step 3 – Start XAMPP

Open XAMPP Control Panel and start:

Apache
MySQL

Both services should be running.

Step 4 – Create the Database

Open:

http://localhost/phpmyadmin/

Create a new database named:

exotiveg_db
Step 5 – Import Database

Select the exotiveg_db database and import:

database/exotiveg.sql

This will create the required tables and database structure.

Step 6 – Configure Database Connection

Open:

includes/db.php

Make sure the database connection settings match your local MySQL configuration.

Typical local configuration:

Host: localhost
Database: exotiveg_db
Username: root
Password: 

The password depends on your local XAMPP/MySQL configuration.

Step 7 – Run the Project

Open the following URL in your browser:

http://localhost/ExotiVeg/
🌐 Important URLs
Customer Website
http://localhost/ExotiVeg/
Products
http://localhost/ExotiVeg/products.php
Login
http://localhost/ExotiVeg/login.php
Register
http://localhost/ExotiVeg/register.php
Profile
http://localhost/ExotiVeg/profile.php
Cart
http://localhost/ExotiVeg/cart.php
Orders
http://localhost/ExotiVeg/orders.php
Contact
http://localhost/ExotiVeg/contact.php
Admin Panel
http://localhost/ExotiVeg/admin/
🧪 Testing

The project has been tested across the major application workflows.

Customer Testing
Registration
Login
Logout
Profile Update
Phone Number Update
Password Change
Product Browsing
Product Search
Category Filtering
Product Details
Add to Cart
Update Cart Quantity
Remove Cart Item
Clear Cart
Wishlist
Checkout
Order Placement
Order History
Order Cancellation
Contact Form
Admin Testing
Admin Authentication
Dashboard
Product Management
Category Management
Order Management
User Management
Inventory Management
Contact Message Management
Order Status Updates
Customer Message Status Updates
Message Deletion
📱 Responsive Design

The project uses Bootstrap 5.3.3 to provide a responsive interface for different screen sizes.

The interface is designed to work across:

Desktop
Laptop
Tablet
Mobile
🧩 Current Product Categories

The system currently includes the following categories:

Category	Examples
Leafy Greens	Fresh leafy vegetables
Premium Vegetables	Broccoli, Asparagus, Zucchini
Root Vegetables	Premium root vegetables
Mushrooms	Exotic mushrooms
Salad Vegetables	Cherry tomatoes and salad vegetables
🥦 Sample Products

The current product database includes examples such as:

Product	Price	Unit	Stock
Broccoli	₹180	kg	25
Asparagus	₹320	kg	15
Zucchini	₹160	kg	20
Exotic Mushrooms	₹450	kg	10
Cherry Tomatoes	₹220	kg	30
📈 Future Enhancements

The following features can be added in future versions:

Online Payment Gateway
UPI Payment Integration
Email Notifications
SMS Notifications
Order Tracking
Product Reviews and Ratings
Coupon and Discount System
Advanced Sales Reports
Customer Analytics
Automated Invoice Generation
REST API Integration
Advanced Product Image Management
Production Server Deployment
Cloud Database Integration
🎓 Academic Project

ExotiVeg was developed as an MCA web development project to demonstrate practical implementation of modern web application concepts.

The project demonstrates knowledge of:

Web Application Development
Frontend Development
Backend Development
PHP Programming
MySQL Database Management
CRUD Operations
Authentication
Authorization
Session Management
E-Commerce Workflow
Inventory Management
Order Management
Form Validation
Responsive Web Design
Bootstrap
Database Connectivity
📚 Learning Outcomes

Through this project, the following practical skills were demonstrated:

Designing a complete web application
Creating and managing a relational database
Connecting PHP applications with MySQL
Using PDO prepared statements
Implementing user authentication
Managing PHP sessions
Creating CRUD operations
Implementing shopping cart functionality
Managing customer orders
Managing inventory
Creating an admin panel
Implementing role-based access
Building responsive web pages
Handling form submissions
Validating user input
Implementing password hashing
Managing customer communication
👨‍💻 Author

Pranav Chougule

MCA Student
Software Development & Data Analytics

📌 Project Information

Project Name: ExotiVeg

Project Type: E-Commerce Web Application

Domain: Online Grocery / Exotic Vegetables

Backend: PHP

Database: MySQL

Frontend: HTML, CSS, JavaScript, Bootstrap

Development Environment: XAMPP
