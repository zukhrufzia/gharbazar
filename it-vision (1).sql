-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 10, 2025 at 08:41 AM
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
-- Database: `it-vision`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `category_id`, `title`, `image`, `description`, `content`, `created_at`) VALUES
(1, 0, 'How to Style Your Home with Simple Decor', 'blog1.jpeg', '1. Start with Neutral Colors\r\nChoose whites, beige, or soft pastels as a base.\r\nNeutral walls make your room feel brighter and more spacious.\r\n\r\n2. Add Greenery\r\nPlace indoor plants like snake plant, aloe vera, or money plant.\r\nSmall pots on shelves or hanging baskets add freshness.\r\n\r\n3. Use Wall Art & Frames\r\nHang simple art prints or family photos.\r\nGallery walls are a stylish yet affordable option.\r\n\r\n4. Layer with Textiles\r\nAdd cushions, throws, and rugs to create a warm feel.\r\nMix textures like cotton, wool, and velvet.\r\n\r\n5. Declutter & Organize\r\nKeep only what you need and love.\r\nUse baskets or boxes to hide extra items neatly.\r\n', 'Creating a beautiful home doesn’t always require expensive furniture or luxury décor items. \r\nWith simple and affordable ideas, you can transform your living space into a cozy, modern, \r\nand stylish environment. Whether you’re living in a small apartment or a family house, \r\nminimal and thoughtful décor can make your space feel more inviting and personal.\r\n', '2025-09-05 07:06:24'),
(2, 0, 'Latest Fashion Trends in 2025', 'blog4.jpeg', '1. Focus on Attractive Product Presentation\r\nYour product is the first thing buyers notice, so make it shine.\r\n- Upload clear, high-resolution images from different angles.\r\n- Use neutral backgrounds to make your products pop.\r\n- For clothing, display items in seasonal colors like pastels in spring, bright tones in summer, and earthy shades in winter.\r\n\r\n2. Highlight Current Trends\r\nFashion and décor buyers love what’s trending.\r\n- Clothing: Offer outfits in trendy colors (emerald green, lavender, beige, etc.) and popular styles like oversized shirts or modest wear.\r\n- Home Décor: Minimalist pieces, wooden accents, and handmade items are in high demand.\r\n- Food: Organic snacks, homemade pickles, and baked goods attract loyal customers.\r\n\r\n3. Write Clear & Engaging Descriptions\r\nDon’t just list features—sell an experience.\r\n- Instead of “Cotton Shirt,” write “Soft Cotton Shirt – Perfect for Summer Comfort.”\r\n- Use simple, engaging language.\r\n- Mention sizes, colors, and benefits clearly.\r\n\r\n4. Offer Discounts & Bundle Deals\r\nBuyers love a good bargain.\r\n- Create bundle offers like “Buy 2 Get 1 Free” or “Family Pack Discounts.”\r\n- Run limited-time offers during Eid, Ramadan, or wedding seasons.\r\n- Highlight deals with bold titles like “Flash Sale” or “Best Price Today.”\r\n\r\n5. Build Trust with Customers\r\nTrust = repeat buyers.\r\n- Respond quickly to messages.\r\n- Deliver on time and keep packaging neat.\r\n- Encourage happy customers to leave positive reviews on your store.\r\n\r\n6. Market Your Store Outside GharBazaar\r\nDon’t wait for customers to come to you—reach them where they are.\r\n- Share your GharBazaar store link on Instagram, Facebook, and WhatsApp.\r\n- Use reels and short videos showing your products in action.\r\n- Post styling tips (for fashion), décor ideas (for home items), or recipes (for food).\r\n\r\n7. Stay Consistent & Keep Updating\r\n- Add new arrivals regularly so your store always looks fresh.\r\n- Update images if old ones look dull.\r\n- Follow seasonal themes—winter clothing, Eid home décor, festive food packs.', 'Selling on GharBazaar gives you access to thousands of buyers who are always searching for unique clothing, stylish home décor, and delicious food products. To maximize your sales and stand out from the competition, you need to focus on presentation, customer service, and smart marketing.', '2025-09-05 07:12:24'),
(3, 0, 'How to Boost Your Sales as a GharBazaar Seller', 'blog7.jpeg', '1. Focus on Attractive Product Presentation\r\nUpload high-quality images with clear backgrounds.\r\nShow multiple angles and seasonal color trends.\r\n\r\n2. Highlight Current Trends\r\nOffer fashion in trendy colors like emerald green, lavender, or beige.\r\nPromote minimalist décor and handmade home items.\r\nFood sellers can add organic or homemade specialties.\r\n\r\n3. Write Clear & Engaging Descriptions\r\nUse simple language that sells an experience, not just features.\r\nAlways mention sizes, colors, and unique benefits.\r\n\r\n4. Offer Discounts & Bundle Deals\r\nRun seasonal offers like “Buy 2 Get 1 Free” or festive packs.\r\nHighlight deals with strong titles like “Flash Sale” or “Today’s Best Price.”\r\n\r\n5. Build Trust with Customers\r\nRespond to messages quickly and deliver on time.\r\nUse neat packaging and request customer reviews.\r\n\r\n6. Market Your Store Outside GharBazaar\r\nPromote your store link on Instagram, Facebook, and WhatsApp.\r\nCreate short videos or reels showing products in action.\r\n\r\n7. Stay Consistent & Keep Updating\r\nAdd new products regularly to keep your store fresh.\r\nUpdate product images and follow seasonal themes.\r\n', 'Selling on GharBazaar gives you access to thousands of buyers who are always searching \r\nfor unique clothing, stylish home décor, and delicious food products. To maximize your \r\nsales and stand out from the competition, you need to focus on presentation, customer \r\nservice, and smart marketing strategies.\r\n\r\nYour products should not only look appealing but also connect with customers emotionally. \r\nShoppers remember the experience of buying, so when you present items attractively, \r\ncommunicate clearly, and provide excellent service, they are more likely to return and \r\nrecommend your store. Consistency is the key—stay active, keep your store updated, \r\nand never stop engaging with your buyers.\r\n', '2025-09-05 07:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `booking_date` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `buyer_id`, `product_id`, `quantity`, `added_date`) VALUES
(19, 15, 55, 1, '2025-08-08 22:43:59'),
(34, 1, 51, 1, '2025-08-11 15:17:11');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`, `created_at`, `updated_at`) VALUES
(6, 'Men\'s Clothing', NULL, '2025-10-01 11:13:22', '2025-10-01 11:13:22');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, '[zukhruf', 'zukhruf5432@gmail.com', '12345', ' xkc  vkv nkvvfgf', '2025-08-08 11:06:11'),
(2, 'zukhruf', 'zukhruf5432@gmail.com', '12345', ' xkc  vkv nkvvfgf', '2025-08-08 11:07:43'),
(3, 'ali', 'ali@gmail.com', 'xxcnc', 'zbjxbxbxbkxbkb', '2025-09-19 19:12:03');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `txn_id` varchar(100) DEFAULT NULL,
  `order_date` datetime NOT NULL,
  `status` enum('pending','approved','shipped','completed','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `fullname`, `email`, `phone`, `address`, `payment_method`, `txn_id`, `order_date`, `status`) VALUES
(1, 32, 'amna', 'amna@gmail.com', '123567', 'clifton', 'COD', '', '2025-10-01 22:24:28', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `seller_status` enum('pending','in process','delivered','rejected') NOT NULL DEFAULT 'pending',
  `status` enum('pending','processing','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `seller_id`, `product_name`, `price`, `quantity`, `seller_status`, `status`, `payment_status`) VALUES
(1, 1, 1, 0, 'Classic Black Shirt', 1000.00, 1, 'delivered', 'pending', 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `seller_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,0) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','blocked') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id` int(11) NOT NULL,
  `condition` enum('New','Second Hand') NOT NULL DEFAULT 'New',
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`seller_id`, `name`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `id`, `condition`, `category_id`, `subcategory_id`) VALUES
(31, 'Classic Black Shirt', 'A stylish and versatile black shirt made from premium cotton blend. Perfect for casual outings or formal wear. Lightweight, comfortable, and easy to pair with jeans or trousers.', 1000, 0, 's2.jpeg', 'approved', '2025-10-01 11:36:09', 1, 'New', 6, 1),
(31, 'Denim Shirt', 'A stylish denim shirt made from high-quality cotton blend. Comfortable, durable, and perfect for casual as well as semi-formal wear. Designed with button-down closure and two chest pockets for a trendy look.', 1500, 0, 's1.jpeg', 'approved', '2025-10-01 12:06:11', 2, 'New', 6, 1),
(31, 'Classic White Shirt', 'A crisp and versatile white shirt, perfect for formal and casual occasions. Made from premium cotton for comfort and style.', 1200, 0, 's.jpeg', 'approved', '2025-10-01 12:11:49', 3, 'New', 6, 1),
(31, 'Check Shirt', 'This premium cotton check shirt is designed for both comfort and style. Made from high-quality breathable fabric, it ensures all-day comfort whether you’re at work, at a casual outing, or traveling. The modern slim-fit cut complements every body type, while the classic check pattern never goes out of fashion. Pair it with jeans for a casual look or with trousers for a smart semi-formal style. Durable stitching and soft texture make it a perfect addition to your wardrobe', 1500, 0, 'shirt2.jpeg', 'approved', '2025-10-03 10:59:09', 4, 'New', 6, 1),
(31, 'Slim Fit Blue Denim Jeans', 'Elevate your everyday style with our Slim Fit Blue Denim Jeans — crafted from high-quality stretchable fabric for maximum comfort and flexibility. Featuring a modern slim-fit cut, mid-rise waist, and classic five-pocket design, these jeans are perfect for both casual and semi-formal looks. The durable stitching and soft denim texture ensure a long-lasting, comfortable wear that complements any outfit. Pair it with a t-shirt or casual shirt for a stylish, confident appearance.', 3300, 0, 'j2.jpeg', 'approved', '2025-10-08 11:33:21', 6, 'New', 6, 2),
(31, 'Black Slim Fit Jeans', 'Upgrade your everyday look with these stylish Black Slim Fit Jeans, crafted from premium stretch denim for all-day comfort. Designed with a modern tapered fit, classic five-pocket styling, and durable stitching, these jeans pair perfectly with t-shirts, shirts, or hoodies for a versatile casual look.', 2499, 0, 'j.jpeg', 'approved', '2025-10-09 11:15:07', 7, 'New', 6, 2),
(31, 'Grey Regular Fit Jeans', 'Crafted from high-quality denim, these Grey Regular Fit Jeans provide a classic, timeless look. With a comfortable straight-leg design, button closure, and subtle wash effect, they’re perfect for everyday wear. Style them with sneakers and a casual shirt for a relaxed vibe.', 2500, 0, 'j1.jpeg', 'approved', '2025-10-09 11:17:12', 8, 'New', 6, 2);

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `subcategory_name`, `created_at`, `updated_at`) VALUES
(1, 6, 'Shirts', '2025-10-01 11:14:01', '2025-10-01 11:14:01'),
(2, 6, 'Jeans', '2025-10-08 11:07:27', '2025-10-08 11:07:27');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `review` text NOT NULL,
  `image` varchar(225) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`id`, `customer_name`, `review`, `image`, `created_at`) VALUES
(1, 'Amna ahmed', '“Great quality products, very satisfied!\'', '1759350952_testimon1.jpeg', '2025-10-01 20:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('seller','buyer','admin') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) DEFAULT NULL,
  `allowed_category` varchar(100) DEFAULT NULL,
  `status` enum('pending','approved','rejected','blocked','unblocked') NOT NULL DEFAULT 'pending',
  `shop_name` varchar(150) DEFAULT NULL,
  `shop_category` varchar(100) DEFAULT NULL,
  `second_hand` enum('yes','no') NOT NULL DEFAULT 'no',
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `created_at`, `password`, `allowed_category`, `status`, `shop_name`, `shop_category`, `second_hand`, `balance`) VALUES
(19, 'Admin', 'admin@gmail.com', 'admin', '2025-08-12 20:54:40', '$2y$10$l2ZSgMDWu8EGpovm2kU5Oe.1.6bbFJfRvTdrI7DIfwEtWs1wkbUQ2', NULL, '', NULL, NULL, 'no', 0.00),
(31, 'Ali', 'ali@gmail.com', 'seller', '2025-10-01 11:08:23', '$2y$10$tQ0f.Pn23GW7pZOE8i38lOPUSjCGRRHlfyenjXHk3mbtkDYJYMwuC', NULL, 'approved', 'BazaarThreadz', NULL, 'no', 1000.00),
(32, 'Amna Ahmed', 'amna@gmail.com', 'buyer', '2025-10-01 12:13:14', '$2y$10$XxewJRzQIwfmGFgIoWsjo.XbOoZSU25NixeQkUGkAAW1oViLeSbaG', NULL, 'approved', NULL, NULL, 'no', 0.00),
(34, 'zara', 'zara@gmail.com', 'seller', '2025-10-09 11:23:50', '$2y$10$oOsNJIdHlmcEoe8oyyUTC.6iHbjihYI01lld7uU2npny6CP8WyoGK', NULL, 'approved', 'ElectroMart', NULL, 'no', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_subcategory_category` (`category_id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `fk_subcategory_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
