# Shopspree (July 2025 - October 2025)

Shopspree is a PHP and MySQL web application for an online shopping platform. It allows users to register, log in, browse products by category, add products to their shopping cart, place orders, submit feedback, and manage their accounts. The system also provides an administrator interface for managing products, categories, customer orders, and users.

## Project Structure

```text
.
|-- index.php
|-- php/
|-- css/
|-- images/
`-- uploads/
```

- **index.php** redirects visitors to the login page.
- **php/** contains all PHP pages, form handlers, database connection files, and application logic.
- **css/** contains all stylesheet files.
- **images/** contains images used throughout the website.
- **uploads/** contains uploaded product images.

## Main Pages

- **php/LoginPage.php** - user login page.
- **php/RegisterPage.php** - user registration page.
- **php/HomePage.php** - main homepage displaying products.
- **php/ProductPage.php** - product catalogue.
- **php/ProductDetailsPage.php** - displays detailed information for each product.
- **php/CartPage.php** - shopping cart page.
- **php/CheckoutPage.php** - checkout and order confirmation.
- **php/ProfilePage.php** - user profile page.
- **php/FeedbackPage.php** - customer feedback page.
- **php/AdminDashboard.php** - administrator dashboard.
- **php/ProductManagement.php** - add, edit, and delete products.
- **php/CategoryManagement.php** - manage product categories.
- **php/OrderManagement.php** - manage customer orders.

## Main Features

- User registration with password hashing.
- Secure user login with session handling.
- Product browsing and category filtering.
- Product search functionality.
- Shopping cart management.
- Order placement.
- Customer feedback submission.
- Administrator dashboard.
- Product management (add, edit, update, and delete).
- Category management.
- Order management.
- User account management.
- Organized PHP and CSS folders with updated relative paths.

## Database

The project connects to a MySQL database named **ShopspreeDB** using:

```php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'ShopspreeDB';
```

The database connection is defined in **php/DatabaseConnection.php**.

The project uses the following database tables:

- **user** - stores registered user accounts and login information.
- **product** - stores product information.
- **category** - stores product categories.
- **cart** - stores products added to users' shopping carts.
- **orders** - stores customer order information.
- **feedback** - stores customer feedback submitted through the website.

## How To Run

1. Start Apache and MySQL in XAMPP.
2. Create a MySQL database named **ShopspreeDB**.
3. Import the provided SQL database file into **ShopspreeDB**.
4. Place the project folder inside the **htdocs** directory.
5. Visit the project folder in your browser.
6. **index.php** will redirect to the login page.

Example local URL:

```
http://localhost/Shopspree/
```
