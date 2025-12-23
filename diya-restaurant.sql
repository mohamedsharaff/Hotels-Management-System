-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 02:55 PM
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
-- Database: `diya-restaurant`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `contact` int(11) NOT NULL,
  `address` varchar(1000) NOT NULL,
  `restaurant` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `food` varchar(300) NOT NULL,
  `image` text NOT NULL,
  `details` varchar(500) NOT NULL,
  `restaurant` varchar(300) NOT NULL,
  `location` varchar(300) NOT NULL,
  `price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `food`, `image`, `details`, `restaurant`, `location`, `price`) VALUES
(11, 'Hayderabadi Dum', '1766440995_Hyderabadi_Dum_Biryani_.jpg', 'Hayderabadi dum buriyani', 'KFC', 'Batticaloa', 1800),
(12, 'Pepsi', '1766441047360_F_303980198_G2TzNSk73Av3YIQ0W7EmoILxOaKDSrXZ.jpg', 'Pespsi drink', 'KFC', 'Kalmunai', 280),
(13, 'Chicken Biriyani', '17664414391200-by-1200-images-2.jpg', 'Chicken Biriyani spiecy', 'EFC', 'Nintavur', 1658),
(14, 'Chiken Shawarma', '17664414782819.webp', 'Chiken Shawarma Develed Medium', 'EFC', 'Nintavur', 1000),
(15, 'Cheese Shawarma', '176644151152407-chicken-shawarma-VAT-003-4x3-01-3189bab443d14bf282ffcc3b87bcf55a.jpg', 'Included cheese with chicken', 'EFC', 'Batticaloa', 1600),
(16, 'Pot Buriyani', '1766441544Biryani.webp', 'Pot Buriyani with gravy', 'EFC', 'Batticaloa', 1750),
(17, 'Chicken Burger', '1766446065Chicken Biryani 4.jpg', 'Hot Deal burger', 'EFC', 'Colombo', 1420),
(18, 'Coke ', '1766447333drink-462776_640.jpg', 'Coke 500ml', 'Pillawoos', 'Batticaloa', 600),
(19, 'Chicken Fried Rice', '1766447396eod-fried-rice-9-2.webp', 'Chicken mix', 'Pillawoos', 'Batticaloa', 1256),
(20, 'Hydrabadi', '17664477081200-by-1200-images-2.jpg', 'Hydrabadi Veg Buriyani', 'மாப்பிள்ளை விருந்து', 'Kalmunai', 780),
(21, 'Burger', '1766489154images.jpg', 'Chicken Burger with Spiecy', 'thaj', 'Batticaloa', 1750),
(22, 'Sawarma', '1766489207istockphoto-171589530-612x612.jpg', 'Mixed Shawarma ', 'thaj', 'Batticaloa', 1850),
(23, 'Smash Burger', '1766489411MSG-Smash-Burger-FT-RECIPE0124-d9682401f3554ef683e24311abdf342b.jpg', 'Hot smash burger with cheese', 'Burger King', 'Colombo', 2200),
(24, 'Sambal Burger', '1766489464SambalFriedChickenBurger1.webp', 'Sambal fried chicken burger', 'Burger King', 'Colombo', 1520),
(25, 'Mack Burgrer', '1766489523The-Mack-Burger-recipe-scaled.jpg', 'The Mack Burger recipe ', 'Burger King', 'Colombo', 1780),
(26, 'Pan Pizza', '17664900475283d81c664b43c5f57a3a186d273063.jpeg', 'Pan Pizza Chicken Medium', 'Pizza Hut', 'Kalmunai', 4000),
(27, 'Thanthoori Pizza', '1766490101220126081833-pizza-hut-spicy-lover.jpg', 'Chicken mix thanthoori pizza', 'Pizza Hut', 'Batticaloa', 2500),
(28, 'Cheese Pizza', '17664901611690024087256.jpg', 'Pizza with cheese', 'Pizza Hut', 'Ampara', 3700),
(29, 'Offer', '1766490231banner_mobile_8654e90a-cf39-f0d1-fc6a-7f5ba8d379d9.jpeg', 'Buy One Get one pan pizza', 'Pizza Hut', 'Batticaloa', 2000),
(30, 'Chocolate Puff', '1766490337Baklava-5-1108x739.webp', 'Milk and Chocolate Puff', 'canny', 'Colombo', 1582),
(31, 'Crepes', '1766490394Crepes-7.jpg', 'Strawberry Crepes', 'canny', 'Nintavur', 1850),
(32, 'White Cake ', '1766490442PannaCotta_RECIPE_04142022_9822_final.webp', 'Fruit Mix', 'canny', 'Batticaloa', 1500),
(33, 'Japanese Rice', '1766490665Japanese-fried-rice-1200.jpg', 'Japanese Chicken Fried rice', 'Apple Bees', 'Nintavur', 1855),
(34, 'Mutton Biryani', '1766490722MuttonBiryani.jpg', 'Mutton Biryani , Beef Biriyani', 'Apple Bees', 'Nintavur', 1500),
(35, 'Veg Fried Rice', '1766490780veg-fried-rice.jpg', 'veg-fried-rice', 'Apple Bees', 'Nintavur', 750),
(36, 'Spaghetti bolognese', '1766490837Spaghetti-bolognese-1ae09a5.jpg', 'Spaghetti-bolognese-1ae09a5 Noodles', 'Apple Bees', 'Nintavur', 1400),
(37, 'Box Pizza', '1766490959pizzahut.jpg', 'Lorem ipusm dollar', 'dominos', 'Colombo', 2500),
(38, 'Tandoori Paneer', '1766491009tandoori-paneer-ultimate-cheese.bcc0e7134fa86daa1ac30816ed1d8c21.1.jpg', 'tandoori-paneer-ultimate-cheese.bcc0e7134fa86daa1ac30816ed1d8c21.1', 'dominos', 'Batticaloa', 3000),
(39, 'yum com', '1766491053yum-com-24-product-PH.jpg', 'yum com pizza', 'dominos', 'Ampara', 1000),
(40, 'Lamb Shawarma', '1766491096lambshawarma.jpeg', 'Combo Pack', 'dominos', 'Sammanturai', 6500),
(41, 'Baked Brakefast', '1766493130Baked-breakfast-hash-sausage-potatoes_4.webp', 'Egg Recipe with veg', 'Dinemore', 'Batticaloa', 1450),
(42, 'Butter naan', '1766493168Fish-Tacos-1337495.jpg', 'Butter naan with fish', 'Dinemore', 'Colombo', 1780),
(43, 'Chicken Pot Buriyani ', '1766494216Chicken Biryani 4.jpg', 'Chicken Pot Buriyani with egg', 'Ricorn', 'Colombo', 2500);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `username` varchar(300) NOT NULL,
  `contact` int(11) NOT NULL,
  `address` varchar(300) NOT NULL,
  `restaurant` varchar(300) NOT NULL,
  `price` double NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `time` time NOT NULL DEFAULT current_timestamp(),
  `o_status` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `food_id`, `username`, `contact`, `address`, `restaurant`, `price`, `date`, `time`, `o_status`) VALUES
(11, 11, 'divya', 778945612, '103 Main St. Batticaloa', 'KFC', 1800, '2025-12-23', '05:03:33', 'ordered'),
(12, 12, 'divya', 778945612, '103 Main St. Batticaloa', 'KFC', 280, '2025-12-23', '05:03:33', 'ordered'),
(13, 19, 'alben', 2147483647, 'Main Street Nintavur', 'Pillawoos', 1256, '2025-12-23', '05:30:53', 'ordered'),
(14, 20, 'alben', 2147483647, 'Main Street Nintavur', 'மாப்பிள்ளை விருந்து', 780, '2025-12-23', '05:30:53', 'ordered'),
(15, 35, 'diya', 778945612, '103 Main St. Batticaloa', 'Apple Bees', 750, '2025-12-23', '17:30:12', 'Ready'),
(16, 40, 'diya', 778945612, '103 Main St. Batticaloa', 'dominos', 6500, '2025-12-23', '17:30:12', 'ordered'),
(17, 34, 'diya', 778945612, '103 Main St. Batticaloa', 'Apple Bees', 1500, '2025-12-23', '17:30:12', 'Cooking'),
(18, 29, 'vinoth', 1147852369, 'Main St. Colombo', 'Pizza Hut', 2000, '2025-12-23', '17:57:01', 'Cooking'),
(19, 16, 'vinoth', 1147852369, 'Main St. Colombo', 'EFC', 1750, '2025-12-23', '17:57:01', 'Out for delivey'),
(22, 42, 'A Lavanya', 778945612, 'Main Street batticaloa', 'Dinemore', 1780, '2025-12-23', '18:17:10', 'ordered'),
(23, 41, 'A Lavanya', 778945612, 'Main Street batticaloa', 'Dinemore', 1450, '2025-12-23', '18:17:10', 'ordered'),
(26, 38, 'A Lavanya', 778945612, 'Main Street batticaloa', 'dominos', 3000, '2025-12-23', '18:21:36', 'ordered'),
(27, 32, 'A Lavanya', 778945612, 'Main Street batticaloa', 'canny', 1500, '2025-12-23', '18:21:36', 'Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(300) NOT NULL,
  `contact` varchar(300) NOT NULL,
  `address` varchar(300) NOT NULL,
  `location` varchar(300) NOT NULL,
  `role` varchar(300) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `contact`, `address`, `location`, `role`, `password`) VALUES
(1, 'EFC', '0123456789', '207 Ground Road Nintavur 24', 'Nintavur', 'merchant', 'efc'),
(2, 'diya', '0778945612', '103 Main St. Batticaloa', 'Batticaloa', 'user', 'diya'),
(3, 'KFC', '0115469875', 'Hospitel Square Fort Colombo 01', 'Colombo', 'merchant', 'kfc'),
(4, 'Pillawoos', '741258963', '154 Main St. Batticaloa', 'Batticaloa', 'merchant', 'pillawoos'),
(5, 'மாப்பிள்ளை விருந்து', '123558558', 'Main St. Kalmuani', 'Kalmunai', 'merchant', 'mv'),
(6, 'alben', '7894569658', 'Main Street Nintavur', 'Nintavur', 'user', 'alben'),
(7, 'thaj', '789456231', '758 Main St. Batticaloa', 'Batticaloa', 'merchant', 'thaj'),
(8, 'Burger King', '147852369', 'Galle Road Bambalapity', 'Colombo', 'merchant', 'burger king'),
(9, 'Pizza Hut', '7878787878', 'Main St. Mailgaikadu', 'Kalmunai', 'merchant', 'pizza hut'),
(10, 'canny', '789456123', 'Maradana Road Borella CMB - 08', 'Colombo', 'merchant', 'canny'),
(11, 'Apple Bees', '4855855825', 'Theater road nintavur', 'Nintavur', 'merchant', 'apple bees'),
(12, 'dominos', '65454545', 'Main St Colombo', 'Colombo', 'merchant', 'dominos'),
(13, 'vinoth', '01147852369', 'Main St. Colombo', 'Colombo', 'user', 'vinoth'),
(14, 'Dinemore', '789456123', 'galle road colombo', 'Colombo', 'merchant', 'dinemore'),
(15, 'A Lavanya', '0778945612', 'Main Street batticaloa', 'Batticaloa', 'user', 'lavanya'),
(16, 'Ricorn', '0778945621', 'Deens road Maradana', 'Colombo', 'merchant', 'ricorn');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
