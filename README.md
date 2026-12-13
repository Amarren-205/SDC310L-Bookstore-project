# The Cornucopious Catalog

## Project Description
The Cornucopious Catalog is a PHP and MySQL bookstore web application that allows customers to browse books, add items to a shopping cart, update quantities, remove items, and complete purchases.

The application uses a Model-View-Controller (MVC) structure to organize its code and separate database operations, application logic, and webpage presentation.

## Technologies Used
- PHP
- MySQL
- phpMyAdmin
- HTML
- CSS
- XAMPP
- Visual Studio Code / Visual Studio

## Project Structure

```text
Bookstore/
│
├── models/
│   ├── database.php
│   ├── Book.php
│   ├── Cart.php
│   └── Order.php
│
├── controllers/
│   ├── BookController.php
│   └── CartController.php
│
├── views/
│   ├── catalog.php
│   ├── cart.php
│   └── checkout.php
│
├── index.php
├── styles.css
├── bookstore.sql
└── README.md
```

## Installation and Setup

1. Install and open XAMPP.
2. Start the Apache and MySQL services.
3. Copy the Bookstore project folder into the XAMPP `htdocs` directory.
4. Open phpMyAdmin by visiting `http://localhost/phpmyadmin/`.
5. Import the provided `bookstore.sql` file to create the bookstore database and its tables.
6. Verify that the database connection settings in `models/database.php` match your local MySQL configuration.
7. Open the application by visiting:

   `http://localhost/Bookstore/`

## Database Information

The application uses a MySQL database named `bookstore`.

The database contains four tables:

- **Books:** Stores book information, prices, descriptions, and inventory quantities.
- **Customers:** Stores customer names, email addresses, and shipping information.
- **Orders:** Stores customer orders, dates, order totals, and order statuses.
- **Order_Items:** Stores the individual books and quantities associated with each order.

## Application Features

- Displays available books from the database.
- Allows customers to add books to their shopping cart.
- Allows customers to update item quantities and remove items.
- Calculates the order subtotal, 5% sales tax, and shipping and handling charges equal to 10% of the subtotal.
- Provides a checkout form for customer and shipping information.
- Saves customer information and completed orders to the database.
- Updates book inventory after successful purchases.
- Uses PHP sessions to maintain shopping cart information.
- Includes a purple-themed design with responsive styling.

## Project Summary

The Cornucopious Catalog was developed as a PHP and MySQL bookstore application using the Model-View-Controller (MVC) design pattern. The project progressed from creating the initial website infrastructure and database to implementing database connectivity, organizing the application into MVC components, and completing the shopping cart and checkout functionality.

The finished application allows customers to browse books, manage their shopping carts, enter shipping information, and place orders. Customer information, order details, and purchased items are stored in the MySQL database, while inventory quantities are updated after successful purchases.

This project demonstrates the use of PHP, MySQL, database integration, session management, and MVC organization in a functional web application.
