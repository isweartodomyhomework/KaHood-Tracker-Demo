-- Import into an empty `kahoodtracker` database. No account or order data is included.

CREATE TABLE `kahoodtracker_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin` varchar(255) NOT NULL,
  `password` varchar(64) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kahoodtracker_cashier` (
  `storeID` int(11) NOT NULL,
  `userID` int(11) NOT NULL AUTO_INCREMENT,
  `userName` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  PRIMARY KEY (`userID`),
  KEY `storeID` (`storeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kahoodtracker_food` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `storeID` int(11) NOT NULL,
  `food` varchar(25) NOT NULL,
  `foodDesc` int(11) NOT NULL,
  `price` float(11,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `foodID` (`storeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kahoodtracker_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `storeID` int(11) NOT NULL,
  `orderID` int(30) NOT NULL DEFAULT 1,
  `food` varchar(100) NOT NULL,
  `price` float(11,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` float(11,2) NOT NULL,
  `status` varchar(50) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `giveStar` int(11) NOT NULL,
  `foodETA` int(64) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `orderID` (`storeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kahoodtracker_qr` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `storeID` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE `kahoodtracker_store` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `storeName` varchar(255) NOT NULL,
  `storeID` int(11) NOT NULL,
  `aboutStore` varchar(255) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `open_close` varchar(255) NOT NULL,
  `time_open` varchar(255) NOT NULL,
  `time_close` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `storeID` (`storeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `kahoodtracker_cashier`
  ADD CONSTRAINT `n_cashier_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_store` (`storeID`);

ALTER TABLE `kahoodtracker_food`
  ADD CONSTRAINT `n_food_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_store` (`storeID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `kahoodtracker_order`
  ADD CONSTRAINT `n_order_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_store` (`storeID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `kahoodtracker_store`
  ADD CONSTRAINT `n_store_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_cashier` (`userID`);
