-- =========================================================
-- Food Craft - fictional demo data
-- =========================================================
--
-- Import AFTER schema.sql, into the `food_finder` database.
--
-- Everything in this file is fictional:
--   * people and dishes use generic "Demo ..." names
--   * e-mail addresses use the reserved example.com domain
--   * phone numbers are all-zero placeholders
--   * addresses use "Demo City"
--
-- The demo accounts CANNOT be used to log in: their user_password value is a
-- placeholder that can never match an MD5 hash, so no known credentials ship
-- with the project. Create your own Buyer/Seller accounts with the Sign up form.
--
-- The dish images referenced below are expected in uploads/
-- (dish2.jpg, dish3.jpg, dish4.jpg, dish9.jpg, dish11.jpg, dish12.jpg).
-- To find the demo dishes with the address search, search for: Demo City

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

--
-- Demo users (1 and 3 are sellers, 2 and 4 are buyers)
--

INSERT INTO `users` (`user_id`, `user_category`, `user_name`, `user_email`, `user_password`, `user_birth`, `user_number`, `user_gender`, `user_image`, `user_status`) VALUES
(1, 'Seller', 'Demo Seller One', 'demo.seller1@example.com', '!demo-account-login-disabled', '2000-01-01', '00000000001', 'Male', '', '0'),
(2, 'Buyer', 'Demo Buyer One', 'demo.buyer1@example.com', '!demo-account-login-disabled', '2000-01-01', '00000000002', 'Female', '', '0'),
(3, 'Seller', 'Demo Seller Two', 'demo.seller2@example.com', '!demo-account-login-disabled', '2000-01-01', '00000000003', 'Female', '', '0'),
(4, 'Buyer', 'Demo Buyer Two', 'demo.buyer2@example.com', '!demo-account-login-disabled', '2000-01-01', '00000000004', 'Male', '', '0');

--
-- Demo dishes (services.user_id -> seller users.user_id)
--

INSERT INTO `services` (`services_id`, `user_id`, `services_image`, `services_name`, `services_category`, `services_delivery_time`, `services_price`, `services_delivery_price`, `services_address`, `services_date`, `views`) VALUES
(1, 1, 'dish9.jpg', 'Demo Sushi Bar', 'Japanese, Seafood', '30 MIN', '650', '150', 'Demo City', '2020-01-01 12:00:00', 5),
(2, 1, 'dish2.jpg', 'Demo Grill House', 'Grill, Fast Food', '45 MIN', '900', '150', 'Demo City', '2020-01-01 12:05:00', 3),
(3, 1, 'dish3.jpg', 'Demo Biryani Corner', 'Biryani, Rice', '40 MIN', '450', '100', 'Demo City', '2020-01-01 12:10:00', 8),
(4, 3, 'dish12.jpg', 'Demo Pizza and Burger Combo', 'Pizza, Burger, Fries', '50 MIN', '1500', '120', 'Demo City', '2020-01-01 12:15:00', 2),
(5, 3, 'dish4.jpg', 'Demo Burger with Fries', 'Burger, Fries', '25 MIN', '700', '80', 'Demo City', '2020-01-01 12:20:00', 4),
(6, 3, 'dish11.jpg', 'Demo Dessert Cafe', 'Desserts, Coffee', '35 MIN', '350', '100', 'Demo City', '2020-01-01 12:25:00', 1);

--
-- Demo orders (user_id -> buyer, service_user_id -> seller of the ordered dish)
-- order_prize follows order.php: price x quantity (+ delivery price when
-- "Deliver By Food Craft" is chosen).
--

INSERT INTO `services_order` (`order_id`, `user_id`, `service_user_id`, `order_choose_dish`, `order_choose_drink`, `order_quantity`, `order_user_name`, `order_delivery_address`, `order_delivery_status`, `order_prize`, `order_date`) VALUES
(1, 2, 1, 'Demo Biryani Corner', 'Coke', '2', 'Demo Buyer One', 'Demo Street 1, Demo City', 'Deliver By Food Craft', '1000', '2020-01-02 13:00:00'),
(2, 4, 3, 'Demo Burger with Fries', 'Sprite', '3', 'Demo Buyer Two', 'Demo Street 2, Demo City', 'Deliver By Yourself', '2100', '2020-01-02 13:30:00');
