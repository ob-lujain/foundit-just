CREATE DATABASE IF NOT EXISTS found_it CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE found_it;

CREATE TABLE `users` (
  `user_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(16) DEFAULT NULL,
  `contact_method` enum('Email','Phone') NOT NULL DEFAULT 'Email',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`contact_method` <> 'Phone' or `phone` is not null),
  CONSTRAINT `CONSTRAINT_2` CHECK (`phone` is null or `phone` regexp '^[+]?[0-9]{8,15}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `items` (
  `item_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `report_type` enum('Lost','Found') NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `location` varchar(120) NOT NULL,
  `event_date` date NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('Active','Resolved') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`item_id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`,`item_id`),
  CONSTRAINT `items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
