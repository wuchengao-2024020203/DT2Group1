# User Manual for Campus Second-hand Flea Market System

## 1. System Overview
This system is a second-hand commodity trading platform for campus users, supporting two roles: buyers and sellers. It implements core functions such as publishing, browsing, purchasing of second-hand commodities, and order management. The interface is concise and beautiful, adapted to campus scenarios, and the operation is simple and easy to understand.

Core functions: User registration/login, seller's commodity management (publish/edit/delete), buyer's commodity browsing/add to cart/checkout, order management (buyers view orders, sellers view orders). All operations are subject to permission control to ensure data security.

## 2. Environment Preparation

### 2.1 Running Environment
- Server: PHP
- Database: MySQL (database name: flea)
- Browser: Lenovo Browser
- Others: Need to create an "uploads" folder (used to store commodity images; no need to upload files manually, the system generates them automatically)

### 2.2 Database Configuration
1. Open the database connection file `db.php` and confirm that the following configurations are consistent with the local MySQL environment:
```php
// Core configuration of db.php
$host = 'localhost';       // Database address (no modification required for local default)
$dbname = 'flea';          // Database name (need to create a database named flea in MySQL in advance)
$user = 'root';            // MySQL username (default: root)
$pass = '';                // MySQL password (default: empty; fill in if there is a local password)
```

2. Manually create database tables (4 core tables). The SQL statements are as follows (can be executed directly in MySQL):
```sql
-- 1. User table (users): stores user registration information
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL UNIQUE,
    studentID VARCHAR(10) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL -- Role: buyer, seller
);

-- 2. Commodity table (goods): stores commodity information
CREATE TABLE goods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    content VARCHAR(500) NOT NULL,
    img VARCHAR(255), -- Commodity image path
    userName VARCHAR(50) NOT NULL, -- Commodity publisher (seller)
    seller VARCHAR(50) NOT NULL, -- Seller account (consistent with userName)
    sold TINYINT(1) DEFAULT 0 -- 0: Unsold, 1: Sold
);

-- 3. Shopping cart table (cart): stores buyer's shopping cart information
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL, -- Buyer to whom the shopping cart belongs
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- 4. Order table (orders): stores order information
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    seller VARCHAR(50) NOT NULL, -- Seller account
    buyer VARCHAR(50) NOT NULL, -- Buyer account
    address VARCHAR(255) NOT NULL, -- Shipping address
    phone VARCHAR(20) NOT NULL, -- Contact phone number
    status VARCHAR(20) NOT NULL DEFAULT 'Paid' -- Order status (default: Paid)
);
```

## 3. System Functions and Operation Steps

### 3.1 General Operations: Registration and Login
All users must register an account first, select a role (buyer/seller), and log in to use the corresponding functions.

1. Open the system homepage `index.php` and click the "Register" button. Fill in the registration information (name, 10-digit student ID, password) and select a role (buyer/seller).
2. Registration verification: The system will check that the name is not empty, the student ID is 10 digits long and not duplicated. The password will be stored in the database in encrypted form. After successful registration, a prompt will pop up to jump to the login page.
3. Login operation: Enter the student ID and password, select the corresponding role. After successful login, jump to the main page of the corresponding role (buyer → commodity browsing page, seller → commodity publishing page).

### 3.2 Seller Operation Process

#### 3.2.1 Publish Commodities
1. After the seller logs in, they will be automatically redirected to the commodity publishing page `seller.php`.
2. Fill in commodity information: commodity name, price, description, and optionally upload a commodity image (if not uploaded, a default "no image" icon will be displayed).
3. Click the "Upload" button. The commodity information will be stored in the database, and the page will jump to the "My Commodities" page to complete the release.

#### 3.2.2 View/Edit/Delete Commodities
1. On the commodity publishing page or any page, click the "← Back" button in the upper left corner or the relevant jump button to enter the "My Commodities" page `view_my_goods.php`.
2. View commodities: The page displays all commodities published by the current seller in pages, including commodity images, names, prices, descriptions. Sold commodities will be marked with "✅ SOLD".
3. Edit commodities: Click the "edit" button on the right side of the commodity to enter the edit page `edit_goods.php`. You can modify the commodity name, price, description, and upload a new image (if not uploaded, the original image will be retained). After modification, click "Save Changes" to jump back to the "My Commodities" page.
4. Delete commodities: Click the "delete" button on the right side of the commodity, a confirmation prompt will pop up. Click "Confirm" to delete the commodity, and the page will refresh automatically after deletion.

#### 3.2.3 View Received Orders
1. On the "My Commodities" page, click the "My Orders" button to enter the seller's order page `seller_orders.php`.
2. The page displays all orders received by the current seller, including commodity name, price, buyer account, shipping address, contact phone number, and order status.
3. Click the "← Back" button in the upper left corner to return to the commodity publishing page.

### 3.3 Buyer Operation Process

#### 3.3.1 Browse Commodities
1. After the buyer logs in, they will be automatically redirected to the commodity browsing page `buyer.php`.
2. Commodities are displayed in pages (6 per page), with the latest published commodities at the top. Sold commodities are marked with "SOLD" and cannot be purchased.
3. Image enlargement: Click the commodity image to view it in full screen; click anywhere to close the enlarged window.
4. Top buttons: Click "🛒 Cart" to enter the shopping cart, click "Orders" to enter my orders.

#### 3.3.2 Add to Cart and Checkout
1. Add to cart: On the commodity browsing page, click the "Add to Cart" button below the unsold commodity to add the commodity to the current buyer's shopping cart.
2. View shopping cart: Click "🛒 Cart" at the top to enter the shopping cart page `cart.php`, which displays all commodities added to the shopping cart.
3. Delete shopping cart commodities: Click the "Delete" button on the right side of the commodity, confirm to delete the commodity, and the page will refresh automatically.
4. Checkout: On the shopping cart page, fill in the shipping address and contact phone number, and click the "Checkout" button to submit the order.
5. After checkout: The system automatically generates the order, marks the commodity as sold, clears the shopping cart, pops up a prompt, and jumps to the "My Orders" page.

#### 3.3.3 View My Orders
1. On the commodity browsing page or shopping cart page, click the "Orders" button at the top to enter the buyer's order page `orders.php`.
2. The page displays all orders of the current buyer, including commodity name, price, shipping address, contact phone number, and order status.
3. Click the "← Back" button in the upper left corner to return to the previous page.

## 4. Common Problems and Notes

### 4.1 Common Problems
- Problem 1: Commodity images cannot be displayed?
  Solution: Confirm that the "uploads" folder has been created and has read/write permissions; check if the image path is correct (the system processes the path automatically, no manual modification is required).

- Problem 2: Unable to delete/edit commodities?
  Solution: The system only allows sellers to delete and edit commodities they have published. Check if the logged-in account is consistent with the commodity publisher's account.

### 4.2 Notes
- During registration, the student ID must be 10 digits long and cannot be duplicated. The password will be stored in encrypted form to ensure account security.
- When sellers publish commodities, it is recommended to select clear images for buyers to view.
- When buyers check out, they need to fill in the accurate shipping address and contact phone number to facilitate sellers to contact them.
- Once a commodity is sold, the system will automatically mark it as "Sold", and it cannot be added to the cart or purchased again.
- When exiting the system, click the "Select Identity" button on the homepage to clear session information and exit safely.

## 5. System File Description
| File Name | Function Description |
|---|---|
| index.php | System homepage, providing login and registration entrances, and role selection |
| register.php | User registration page, implementing registration verification and encrypted password storage |
| User.class.php | User tool class, handling login verification and student ID duplication check |
| db.php | Database connection file, configuring database connection information |
| seller.php | Seller's commodity publishing page |
| view_my_goods.php | Seller's page for viewing/editing/deleting commodities |
| edit_goods.php | Seller's commodity editing page |
| delete_goods.php | Backend processing file for sellers to delete commodities |
| seller_orders.php | Seller's page for viewing received orders |
| buyer.php | Buyer's page for browsing all commodities |
| cart.php | Buyer's shopping cart page, implementing add to cart, delete, and checkout |
| orders.php | Buyer's page for viewing their own orders |
| add_cart.php | Backend processing file for buyers to add commodities to cart |


