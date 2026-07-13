-- Cafe Management System Database Schema

CREATE DATABASE IF NOT EXISTS cafe_db;
USE cafe_db;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','barista','cashier') NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`name`, `username`, `password`, `role`, `phone`) VALUES
('Admin User', 'admin', 'admin123', 'admin', '+91 98765 00001'),
('Sarah Barista', 'sarah', 'sarah123', 'barista', '+91 98765 00002'),
('Raj Cashier', 'raj', 'raj123', 'cashier', '+91 98765 00003'),
('Priya Manager', 'priya', 'priya123', 'manager', '+91 98765 00004');

CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `available` tinyint(1) DEFAULT 1,
  `prep_time` int(11) DEFAULT 5, /* in minutes */
  `tags` varchar(255) DEFAULT NULL,
  `emoji` varchar(10) DEFAULT '☕',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `menu` (`name`, `category`, `price`, `description`, `available`, `prep_time`, `tags`, `emoji`) VALUES
('Espresso', 'Coffee', 80.00, 'Strong, concentrated coffee shot', 1, 3, 'hot,strong,classic', '☕'),
('Cappuccino', 'Coffee', 160.00, 'Espresso with steamed milk foam', 1, 5, 'hot,bestseller,milk', '☕'),
('Latte', 'Coffee', 180.00, 'Smooth espresso with lots of steamed milk', 1, 5, 'hot,milk,smooth', '☕'),
('Cold Brew', 'Cold Drinks', 200.00, 'Slow-steeped cold coffee', 1, 2, 'cold,strong,refreshing', '🧋'),
('Iced Latte', 'Cold Drinks', 190.00, 'Espresso over ice with cold milk', 1, 4, 'cold,iced,milk', '🥤'),
('Masala Chai', 'Tea', 80.00, 'Spiced Indian tea with milk', 1, 6, 'hot,spiced,indian', '🍵'),
('Green Tea', 'Tea', 100.00, 'Premium loose-leaf green tea', 1, 4, 'hot,healthy,green', '🍵'),
('Croissant', 'Food', 120.00, 'Buttery, flaky French pastry', 1, 2, 'bakery,buttery,breakfast', '🥐'),
('Club Sandwich', 'Food', 220.00, 'Triple-decker with chicken and veggies', 1, 10, 'sandwich,filling,lunch', '🥪'),
('Chocolate Brownie', 'Desserts', 150.00, 'Rich fudgy chocolate brownie', 1, 1, 'sweet,chocolate,dessert', '🍫'),
('Cheesecake Slice', 'Desserts', 180.00, 'New York style baked cheesecake', 1, 1, 'sweet,creamy,dessert', '🍰'),
('Samosa (2 pcs)', 'Snacks', 60.00, 'Crispy fried pastry with spiced filling', 1, 3, 'snack,hot,indian', '🥟'),
('Mocha', 'Coffee', 200.00, 'Espresso, chocolate and steamed milk', 1, 6, 'hot,chocolate,coffee', '☕'),
('Mango Smoothie', 'Cold Drinks', 160.00, 'Thick mango smoothie', 1, 5, 'cold,fruity,healthy', '🥭'),
('Avocado Toast', 'Food', 250.00, 'Sourdough with avocado, egg and chilli flakes', 0, 8, 'brunch,healthy,breakfast', '🥑');

CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text,
  `notes` text,
  `total_orders` int(11) DEFAULT 0,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`name`, `phone`, `email`, `address`, `notes`) VALUES
('Amit Sharma', '+91 98765 11111', 'amit@email.com', '12 FC Road, Pune', 'Regular; loves cappuccino'),
('Priya Patel', '+91 98765 22222', 'priya@email.com', '5 Koregaon Park, Pune', 'Allergic to nuts'),
('Rahul Verma', '+91 98765 33333', 'rahul@email.com', '88 MG Road, Pune', ''),
('Sneha Joshi', '+91 98765 44444', 'sneha@email.com', 'Viman Nagar, Pune', 'Prefers oat milk');

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL UNIQUE,
  `customer_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT 'Walk-in',
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','ready','completed','cancelled') DEFAULT 'pending',
  `type` enum('dine-in','takeaway','delivery') DEFAULT 'dine-in',
  `payment` enum('cash','card','upi') DEFAULT 'cash',
  `notes` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
