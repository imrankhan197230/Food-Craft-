-- =========================================================
-- Food Craft - database schema (structure only, no data)
-- =========================================================
--
-- Derived from the original phpMyAdmin 4.5.1 export
-- (MariaDB 10.1.10 / PHP 5.6). All rows have been removed.
-- Optional fictional demo data is provided in seed.sql.
--
-- Expected database name: `food_finder`
--   This is the database the application connects to
--   (DB_NAME in inc/db.php, see inc/db.example.php).
--
-- Usage:
--   1. Create an empty database named food_finder (utf8mb4 or latin1).
--   2. Import this file into it.
--   3. Optionally import seed.sql afterwards.
--
-- Relationships (logical only):
--   The original schema defines no FOREIGN KEY constraints and none have
--   been added here. The application relies on these relationships:
--     services.user_id               -> users.user_id  (seller who owns the dish)
--     services_order.user_id         -> users.user_id  (buyer who placed the order)
--     services_order.service_user_id -> users.user_id  (seller who receives the order)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `services_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `services_image` varchar(255) NOT NULL,
  `services_name` varchar(255) NOT NULL,
  `services_category` varchar(255) NOT NULL,
  `services_delivery_time` varchar(255) NOT NULL,
  `services_price` varchar(255) NOT NULL,
  `services_delivery_price` varchar(255) NOT NULL,
  `services_address` varchar(255) NOT NULL,
  `services_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `views` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `services_order`
--

CREATE TABLE `services_order` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_user_id` int(11) NOT NULL,
  `order_choose_dish` varchar(255) NOT NULL,
  `order_choose_drink` varchar(255) NOT NULL,
  `order_quantity` varchar(255) NOT NULL,
  `order_user_name` varchar(255) NOT NULL,
  `order_delivery_address` varchar(255) NOT NULL,
  `order_delivery_status` varchar(255) NOT NULL,
  `order_prize` varchar(255) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_category` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_birth` varchar(255) NOT NULL,
  `user_number` varchar(255) NOT NULL,
  `user_gender` varchar(255) NOT NULL,
  `user_image` varchar(255) NOT NULL,
  `user_status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`services_id`);

--
-- Indexes for table `services_order`
--
ALTER TABLE `services_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `services_id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `services_order`
--
ALTER TABLE `services_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
