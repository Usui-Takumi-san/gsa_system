-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 05:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grocerydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `x` float DEFAULT NULL,
  `y` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `x`, `y`) VALUES
(1, 'Entrance', 10, 90),
(2, 'Aisle 1 Freezer 1', 22, 88),
(3, 'Aisle 1 Chiller 1', 22, 72.5),
(4, 'Aisle 2 Shelf 1', 34.2, 85.5),
(5, 'Aisle 2 Shelf 2', 35.4, 43.8),
(6, 'Aisle 3 Shelf 1\r\n', 46.8, 88),
(7, 'Aisle 3 Shelf 2', 39, 62.5),
(8, 'Aisle 3 Shelf 3', 43.8, 47.6),
(9, 'Aisle 4 Shelf 1', 52, 38.5),
(10, 'Aisle 4 Shelf 2', 52, 33.5),
(11, 'Aisle 5 Shelf 1', 59.05, 59.48),
(12, 'Aisle 5 Shelf 2', 59.05, 54),
(13, 'Aisle 5 Shelf 3', 59.05, 49),
(14, 'Aisle 6 Shelf 1\r\n', 62.7, 59.48),
(15, 'Aisle 6 Shelf 2', 62.7, 54),
(16, 'Aisle 6 Shelf 3', 62.7, 49),
(17, 'Aisle 7 Shelf 1', 69.5, 59.48),
(18, 'Aisle 7 Shelf 2', 69.5, 54),
(19, 'Aisle 7 Shelf 3', 69.5, 49),
(20, 'Aisle 8 Shelf 1', 73.2, 59.48),
(21, 'Aisle 8 Shelf 2', 73.2, 54),
(22, 'Aisle 8 Shelf 3', 73.2, 49),
(23, 'Aisle 9 Shelf 1', 80.5, 63.8),
(24, 'Aisle 9 Shelf 2', 80.5, 57.5),
(25, 'Aisle 9 Shelf 3', 80.5, 52.5),
(26, 'Aisle 1 Chiller 2', 22, 63),
(27, 'Aisle 1 Shelf 1', 22, 53.5),
(28, 'Aisle 1 Shelf 2', 22, 44),
(29, 'Aisle 1 Chiller 3', 22, 34.5),
(30, 'Aisle 1 Chiller 4', 22, 25.5),
(31, 'Aisle 2 Shelf 3', 35.4, 39.2),
(32, 'Aisle 2 Shelf 4', 34.5, 34),
(33, 'Aisle 2 Shelf 5', 34.5, 28.7),
(34, 'Aisle 2 Shelf 6', 34.5, 23.6),
(35, 'Aisle 2 Freezer 2', 31.87, 41.3),
(36, 'Aisle 3 Shelf 4', 46.5, 41),
(37, 'Aisle 3 Shelf 5\r\n', 46.5, 36),
(38, 'Aisle 3 Shelf 6', 46.5, 31.2),
(39, 'Aisle 4 Shelf 3', 52, 27.8),
(40, 'Aisle 4 Shelf 4', 52, 17),
(41, 'Aisle 4 Shelf 5', 52, 11.2),
(42, 'Aisle 4 Shelf 6', 52, 6),
(43, 'Aisle 5 Shelf 4', 59.05, 38.5),
(44, 'Aisle 5 Shelf 5', 59.05, 33.5),
(45, 'Aisle 5 Shelf 6', 59.05, 27.8),
(46, 'Aisle 5 Shelf 7', 59.05, 17),
(47, 'Aisle 5 Shelf 8', 59.05, 11.2),
(48, 'Aisle 5 Shelf 9', 59.05, 6),
(49, 'Aisle 6 Shelf 4', 62.7, 38.5),
(50, 'Aisle 6 Shelf 5', 62.7, 33.5),
(51, 'Aisle 6 Shelf 6', 62.7, 27.8),
(52, 'Aisle 6 Shelf 7', 62.7, 17),
(53, 'Aisle 6 Shelf 8', 62.7, 11.2),
(54, 'Aisle 6 Shelf 9', 62.7, 6),
(55, 'Aisle 7 Shelf 4', 69.5, 38.5),
(56, 'Aisle 7 Shelf 5', 69.5, 33.5),
(57, 'Aisle 7 Shelf 6', 69.5, 27.8),
(58, 'Aisle 7 Shelf 7', 69.5, 17),
(59, 'Aisle 7 Shelf 8', 69.5, 11.2),
(60, 'Aisle 7 Shelf 9', 69.5, 6),
(61, 'Aisle 8 Shelf 4', 73.2, 38.5),
(62, 'Aisle 8 Shelf 5', 73.2, 33.5),
(63, 'Aisle 8 Shelf 6', 73.2, 27.8),
(64, 'Aisle 8 Shelf 7', 73.2, 17),
(65, 'Aisle 8 Shelf 8', 73.2, 11.2),
(66, 'Aisle 8 Shelf 9', 73.2, 6),
(67, 'Aisle 9 Shelf 4', 80.5, 46.8),
(68, 'Aisle 9 Shelf 5', 80.5, 41),
(69, 'Aisle 9 Shelf 6', 80.5, 34.8),
(70, 'Aisle 9 Shelf 7', 80.5, 28.2),
(71, 'Aisle 9 Shelf 8', 80.5, 21.4),
(72, 'Aisle 9 Shelf 9', 80.5, 14.4),
(73, 'Aisle 9 Shelf 10', 80.5, 7.8);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `quantity`, `location_id`) VALUES
(1, 'Barley 1kg - Nature Grain', 'Grains', 20, 2),
(2, 'Amaranth 500g - Healthy Choice', 'Grains', 0, 3),
(3, 'Farro 1kg - Organic Valley', 'Grains', 12, 2),
(4, 'Teff 500g - Ancient Harvest', 'Grains', 10, 3),
(5, 'Millet Flakes 400g - Sunrise Farms', 'Grains', 18, 2),
(6, 'Grapeseed Oil 1L - Gourmet Gold', 'Cooking Essentials', 12, 26),
(7, 'Walnut Oil 250ml - Nutra Oil', 'Cooking Essentials', 8, 26),
(8, 'Rice Bran Oil 2L - Healthy Choice', 'Cooking Essentials', 20, 26),
(9, 'Truffle Oil 100ml - Delizie', 'Cooking Essentials', 15, 26),
(10, 'Pumpkin Seed Oil 250ml - Green Earth', 'Cooking Essentials', 10, 26),
(11, 'Buffalo Milk 1L - Alpine Farms', 'Dairy', 10, 27),
(12, 'Parmesan 200g - Galbani', 'Dairy', 12, 4),
(13, 'Mascarpone 250g - Lurpak', 'Dairy', 15, 30),
(14, 'Kefir Drink 200ml - Chobani', 'Dairy', 18, 5),
(15, 'Condensed Milk 400ml - Nestle', 'Dairy', 20, 17),
(16, 'Focaccia 400g - Italian Bakery', 'Bakery', 10, 28),
(17, 'Pumpernickel 500g - Nordic Loaf', 'Bakery', 12, 28),
(18, 'Brioche Rolls 6pcs - Sweet Loaf', 'Bakery', 8, 28),
(19, 'Naan Bread 4pcs - Eastern Bakery', 'Bakery', 15, 28),
(20, 'Bagel 4pcs - New York Bakery', 'Bakery', 10, 28),
(21, 'Rabbit Legs 500g - Farm Fresh', 'Meat', 12, 35),
(22, 'Veal Roast 500g - Butcher Choice', 'Meat', 10, 56),
(23, 'Chicken Wings 1kg - Tyson', 'Meat', 20, 55),
(24, 'Beef Ribs 1kg - Angus Premium', 'Meat', 15, 56),
(25, 'Salmon Steak 500g - Ocean Catch', 'Meat', 12, 58),
(26, 'Pork Chops 1kg - Smith Farm', 'Meat', 18, 57),
(27, 'Swiss Chard 250g - Organic Greens', 'Vegetables', 18, 60),
(28, 'Red Cabbage 1kg - Farm Fresh', 'Vegetables', 20, 20),
(29, 'Okra 500g - Green Valley', 'Vegetables', 12, 8),
(30, 'Butternut Squash 1kg - Golden Farm', 'Vegetables', 15, 21),
(31, 'Beetroot 500g - Fresh Harvest', 'Vegetables', 18, 9),
(32, 'Iceberg Lettuce 1pc - Green Leaf', 'Vegetables', 20, 9),
(33, 'Passion Fruit 1kg - Tropicana', 'Fruits', 15, 36),
(34, 'Gooseberries 125g - Berry Fresh', 'Fruits', 10, 62),
(35, 'Currants 125g - Berry Farm', 'Fruits', 12, 61),
(36, 'Dragon Fruit 1pc - Tropicana', 'Fruits', 8, 64),
(37, 'Tangerines 1kg - Yellow Farm', 'Fruits', 18, 37),
(38, 'Grapefruit 1kg - Green Farm', 'Fruits', 12, 38),
(39, 'Frozen Carrots 500g - Green Valley', 'Frozen', 15, 65),
(40, 'Frozen Pineapple 500g - Arctic', 'Frozen', 10, 65),
(41, 'Frozen Haddock 400g - Ocean Catch', 'Frozen', 12, 23),
(42, 'Frozen Blueberries 250g - Berry Fresh', 'Frozen', 8, 39),
(43, 'Frozen Gelato 1L - Ben & Jerry\'s', 'Frozen', 12, 40),
(44, 'Frozen Veggie Lasagna 400g - Dr. Oetker', 'Frozen', 10, 41),
(45, 'Frozen Chicken Strips 500g - Tyson', 'Frozen', 15, 42),
(46, 'Rice Milk 1L - Blue Diamond', 'Beverages', 20, 13),
(47, 'Oat Milk 1L - Oatly', 'Beverages', 18, 13),
(48, 'Cold Brew Coffee 500ml - Starbucks', 'Beverages', 22, 68),
(49, 'Ginger Ale 1.5L - Schweppes', 'Beverages', 30, 11),
(50, 'Sparkling Water 1.5L - Perrier', 'Beverages', 25, 12),
(51, 'Mocha Coffee 200g - Starbucks', 'Beverages', 2, 43),
(52, 'Chamomile Tea 20bags - Pukka', 'Beverages', 20, 67),
(53, 'Strawberry Milk 250ml - Nestle', 'Beverages', 28, 66),
(54, 'Vitamin Water 500ml - Glaceau', 'Beverages', 25, 24),
(55, 'Chocolate Granola 400g - Nature Valley', 'Breakfast & Cereal', 18, 45),
(56, 'Honey Granola 500g - Bob\'s Red Mill', 'Breakfast & Cereal', 15, 46),
(57, 'Oat Porridge 500g - Quaker', 'Breakfast & Cereal', 20, 46),
(58, 'Frosted Flakes 1kg - Kellogg\'s', 'Breakfast & Cereal', 18, 70),
(59, 'Cocoa Muesli 400g - Nestle', 'Breakfast & Cereal', 16, 46),
(60, 'Linguine 500g - Barilla', 'Pantry', 25, 47),
(61, 'Pasta Sauce 200g - Mutti', 'Pantry', 15, 48),
(62, 'Canned Lentils 400g - S&W', 'Pantry', 20, 48),
(63, 'Penne 500g - De Cecco', 'Pantry', 18, 47),
(64, 'Alfredo Sauce 500g - Ragu', 'Pantry', 18, 48),
(65, 'Canned Mackerel 155g - King Oscar', 'Canned Food', 18, 14),
(66, 'Canned Sweet Corn 400g - Del Monte', 'Canned Food', 20, 10),
(67, 'Canned Pineapple Slices 400g - Dole', 'Canned Food', 15, 10),
(68, 'Canned Black Beans 400g - Heinz', 'Canned Food', 22, 15),
(69, 'Canned Vegetable Soup 400g - Campbell\'s', 'Canned Food', 20, 16),
(70, 'Dishwashing Liquid 500ml - Fairy', 'Household Essentials', 12, 50),
(71, 'Toilet Paper 6 rolls - Angel Soft', 'Household Essentials', 20, 49),
(72, 'Fabric Softener 2L - Downy', 'Household Essentials', 15, 51),
(73, 'Floor Cleaner 1.5L - Mr Muscle', 'Household Essentials', 10, 11),
(74, 'Window Cleaner 500ml - Windex', 'Household Essentials', 14, 11),
(75, 'Shampoo 400ml - Pantene', 'Personal Care', 18, 12),
(76, 'Body Wash 500ml - Nivea', 'Personal Care', 15, 12),
(77, 'Hand Sanitizer 250ml - Dettol', 'Personal Care', 20, 12),
(78, 'Toothpaste 150g - Sensodyne', 'Personal Care', 25, 53),
(79, 'Deodorant 150ml - Axe', 'Personal Care', 15, 12),
(80, 'Conditioner 400ml - Pantene', 'Personal Care', 16, 12),
(81, 'Shaving Gel 200ml - Nivea Men', 'Personal Care', 10, 12),
(82, 'Barley 1kg - Nature Grain', 'Grains', 20, 2),
(83, 'Farro 1kg - Organic Valley', 'Grains', 12, 2),
(84, 'Millet Flakes 400g - Sunrise Farms', 'Grains', 18, 2),
(85, 'Amaranth 500g - Healthy Choice', 'Grains', 15, 3),
(86, 'Teff 500g - Ancient Harvest', 'Grains', 4, 3),
(87, 'Buckwheat 500g - Nature Choice', 'Grains', 15, 3),
(88, 'Wild Rice 1kg - Harvest Gold', 'Grains', 12, 2),
(89, 'Oat Bran 400g - Healthy Start', 'Grains', 10, 3),
(90, 'Sorghum 1kg - Organic Valley', 'Grains', 18, 2),
(91, 'Quinoa 500g - Natures Best', 'Grains', 15, 3),
(92, 'Brown Rice 2kg - Organic Farm', 'Grains', 0, 2),
(93, 'Bulgur 500g - Mediterranean', 'Grains', 12, 3),
(94, 'Red Rice 1kg - Sunrise Farms', 'Grains', 14, 2),
(95, 'Cornmeal 500g - Golden Harvest', 'Grains', 20, 3),
(96, 'Pearl Barley 1kg - Health Grain', 'Grains', 15, 2),
(97, 'Freekeh 500g - Ancient Grains', 'Grains', 10, 3),
(98, 'Mozzarella 250g - Galbani', 'Dairy', 14, 4),
(99, 'Ricotta 200g - Galbani', 'Dairy', 12, 4),
(100, 'Goat Milk 1L - Alpine Farms', 'Dairy', 10, 5),
(101, 'Greek Yogurt 500g - Chobani', 'Dairy', 18, 5),
(102, 'Cream Cheese 250g - Philadelphia', 'Dairy', 15, 6),
(103, 'Ghee 250g - Amul', 'Dairy', 12, 6),
(104, 'Whipping Cream 300ml - Anchor', 'Dairy', 10, 7),
(105, 'Sliced Cheese 10pcs - Lurpak', 'Dairy', 16, 7),
(106, 'Butter 200g - Kerrygold', 'Dairy', 0, 4),
(107, 'Evaporated Milk 400ml - Carnation', 'Dairy', 20, 5),
(108, 'Condensed Milk 395g - Nestle', 'Dairy', 18, 6),
(109, 'Buttermilk 1L - Organic Valley', 'Dairy', 10, 7),
(110, 'Bell Peppers 500g - Green Valley', 'Vegetables', 25, 8),
(111, 'Zucchini 1kg - Farm Fresh', 'Vegetables', 20, 8),
(112, 'Asparagus 500g - Green Valley', 'Vegetables', 12, 8),
(113, 'Spinach Bunch 250g - Organic Greens', 'Vegetables', 18, 9),
(114, 'Carrots 1kg - Sweet Harvest', 'Vegetables', 15, 9),
(115, 'Radish 500g - Fresh Fields', 'Vegetables', 20, 9),
(116, 'Lettuce Romaine 1pc - Green Leaf', 'Vegetables', 18, 9),
(117, 'Cucumber 1kg - Green Valley', 'Vegetables', 25, 8),
(118, 'Kale 250g - Organic Greens', 'Vegetables', 15, 9),
(119, 'Green Beans 500g - Farm Fresh', 'Vegetables', 22, 8),
(120, 'Canned Chickpeas 400g - Goya', 'Canned Food', 20, 10),
(121, 'Canned Kidney Beans 400g - Heinz', 'Canned Food', 18, 10),
(122, 'Canned Tomato Soup 400g - Campbell\'s', 'Canned Food', 22, 10),
(123, 'Canned Black Beans 400g - Eden', 'Canned Food', 15, 10),
(124, 'Canned Carrots 400g - Del Monte', 'Canned Food', 18, 10),
(125, 'Dish Soap 500ml - Joy', 'Household Essentials', 12, 11),
(126, 'Window Cleaner 500ml - Windex', 'Household Essentials', 14, 11),
(127, 'Laundry Detergent 2kg - Ariel', 'Household Essentials', 18, 11),
(128, 'Paper Towels 6rolls - Bounty', 'Household Essentials', 15, 11),
(129, 'Glass Cleaner 500ml - Method', 'Household Essentials', 10, 11),
(130, 'Cola 1.5L - Pepsi', 'Beverages', 25, 11),
(131, 'Orange Soda 1.5L - Fanta', 'Beverages', 20, 11),
(132, 'Tonic Water 1L - Schweppes', 'Beverages', 18, 11),
(133, 'Lemonade 1L - Minute Maid', 'Beverages', 22, 11),
(134, 'Iced Tea 1L - Nestea', 'Beverages', 20, 11);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','staff','admin') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin_Aisy', 'admin123', 'admin'),
(2, 'admin_Sofea', 'admin123', 'admin'),
(3, 'admin_Izzatie', 'admin123', 'admin'),
(4, 'staff_Adam', 'staff123', 'staff'),
(5, 'staff_Hawa', 'staff123', 'staff'),
(6, 'staff_Shan', 'staff123', 'staff'),
(7, 'customer_Arif', 'cust123', 'customer'),
(8, 'customer_Lim', 'cust123', 'customer'),
(9, 'customer_Deva', 'cust123', 'customer'),
(10, 'customer_Hana', 'cust123', 'customer'),
(11, 'customer_Azizah', 'cust123', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
