--
-- Database: `medicine_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Add a default admin user (password is 'admin123')
--
INSERT INTO `users` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$I0S.hW8n5zGpbS6n5Cg7N.dKupkCEhJ4uI/d5vDey8LdCg0u8xGkS');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `medicine_products`
--
CREATE TABLE `medicine_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `stock_batches`
--
CREATE TABLE `stock_batches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `batch_number` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `purchase_price_per_unit` decimal(10,2) NOT NULL,
  `expiry_date` date NOT NULL,
  `purchase_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `idx_expiry_date` (`expiry_date`),
  KEY `idx_quantity` (`quantity`),
  CONSTRAINT `chk_quantity_positive` CHECK (`quantity` >= 0),
  CONSTRAINT `stock_batches_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `medicine_products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_batches_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sell_transactions`
--
CREATE TABLE `sell_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sell_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_name` varchar(255) DEFAULT 'Walk-in',
  `total_amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sell_items`
--
CREATE TABLE `sell_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) NOT NULL,
  `batch_id` int(11) NOT NULL,
  `quantity_sold` int(11) NOT NULL,
  `sell_price_per_unit` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `batch_id` (`batch_id`),
  CONSTRAINT `chk_sell_quantity_positive` CHECK (`quantity_sold` > 0),
  CONSTRAINT `sell_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `sell_transactions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sell_items_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `stock_batches` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




ALTER TABLE `medicine_products` 
ADD `low_stock_threshold` INT(11) NOT NULL DEFAULT 50 AFTER `description`;