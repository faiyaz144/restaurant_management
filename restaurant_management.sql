-- Create Database
CREATE DATABASE IF NOT EXISTS restaurant_management;
USE restaurant_management;

-- Admin Table
CREATE TABLE IF NOT EXISTS Admin (
    Admin_ID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Role VARCHAR(50) DEFAULT 'Administrator',
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customer Table
CREATE TABLE IF NOT EXISTS Customer (
    Customer_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Phone VARCHAR(20),
    Email VARCHAR(100),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Employee Table
CREATE TABLE IF NOT EXISTS Employee (
    Employee_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Role VARCHAR(50),
    Salary DECIMAL(10,2),
    Contact VARCHAR(20),
    Email VARCHAR(100),
    Hire_Date DATE DEFAULT CURDATE(),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu Table
CREATE TABLE IF NOT EXISTS Menu (
    Menu_ID INT AUTO_INCREMENT PRIMARY KEY,
    Item_Name VARCHAR(100) NOT NULL,
    Category VARCHAR(50),
    Price DECIMAL(10,2) NOT NULL,
    Description TEXT,
    Available BOOLEAN DEFAULT TRUE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reservation Table
CREATE TABLE IF NOT EXISTS Reservation (
    Reservation_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT,
    Date DATE NOT NULL,
    Time TIME NOT NULL,
    Table_No INT,
    Guests INT DEFAULT 2,
    Status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    Notes TEXT,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID) ON DELETE SET NULL
);

-- Order Table
CREATE TABLE IF NOT EXISTS `Order` (
    Order_ID INT AUTO_INCREMENT PRIMARY KEY,
    Customer_ID INT,
    Employee_ID INT,
    Order_Date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Status ENUM('Pending', 'Preparing', 'Ready', 'Served', 'Cancelled') DEFAULT 'Pending',
    Notes TEXT,
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID) ON DELETE SET NULL,
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS Order_Item (
    Order_Item_ID INT AUTO_INCREMENT PRIMARY KEY,
    Order_ID INT,
    Menu_ID INT,
    Quantity INT NOT NULL DEFAULT 1,
    Special_Instructions TEXT,
    FOREIGN KEY (Order_ID) REFERENCES `Order`(Order_ID) ON DELETE CASCADE,
    FOREIGN KEY (Menu_ID) REFERENCES Menu(Menu_ID) ON DELETE CASCADE
);

-- Bill Table
CREATE TABLE IF NOT EXISTS Bill (
    Bill_ID INT AUTO_INCREMENT PRIMARY KEY,
    Order_ID INT,
    Amount DECIMAL(10,2) NOT NULL,
    Tax DECIMAL(10,2) DEFAULT 0,
    Discount DECIMAL(10,2) DEFAULT 0,
    Total DECIMAL(10,2) NOT NULL,
    Payment_Method VARCHAR(50),
    Payment_Status ENUM('Pending', 'Paid', 'Refunded') DEFAULT 'Pending',
    Payment_Date TIMESTAMP NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Order_ID) REFERENCES `Order`(Order_ID) ON DELETE CASCADE
);

-- Insert default admin
INSERT INTO Admin (Username, Password, Role) VALUES 
('admin', 'admin123', 'Administrator');

-- Insert sample data
INSERT INTO Customer (Name, Phone, Email) VALUES 
('John Smith', '(555) 123-4567', 'john@example.com'),
('Sarah Johnson', '(555) 987-6543', 'sarah@example.com');

INSERT INTO Employee (Name, Role, Salary, Contact, Email) VALUES 
('Robert Wilson', 'Manager', 5000.00, '(555) 111-2222', 'robert@example.com'),
('Lisa Garcia', 'Chef', 4500.00, '(555) 333-4444', 'lisa@example.com');

INSERT INTO Menu (Item_Name, Category, Price, Description) VALUES 
('Margherita Pizza', 'Main Course', 12.99, 'Classic pizza with tomato sauce and mozzarella'),
('Caesar Salad', 'Appetizer', 8.99, 'Fresh romaine lettuce with Caesar dressing'),
('Grilled Salmon', 'Main Course', 18.99, 'Salmon fillet with lemon butter sauce'),
('Chocolate Cake', 'Dessert', 6.99, 'Rich chocolate cake with ganache');