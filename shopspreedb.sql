-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 04:19 PM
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
-- Database: `shopspreedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `CartID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `ProductID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Price` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CategoryID` int(11) NOT NULL,
  `Name` text DEFAULT NULL,
  `Photo` text DEFAULT NULL,
  `ParentID` int(11) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CategoryID`, `Name`, `Photo`, `ParentID`, `Description`) VALUES
(1, 'Clothing', '[{\"src\":\"uploads/1759512140-59146.jpg\",\"thumb\":\"uploads/thumb_1759512140-59146.jpg\"}]', 0, 'Category for top, bottom, dress, outer wear, etc...'),
(2, 'Shoe', '[{\"src\":\"uploads/1759512201-16726.jpg\",\"thumb\":\"uploads/thumb_1759512201-16726.jpg\"}]', 0, 'Category for sneaker, boot, formal shoe, etc...'),
(3, 'Hat', '[{\"src\":\"uploads/1759512527-37763.jpg\",\"thumb\":\"uploads/thumb_1759512527-37763.jpg\"}]', 0, 'Category for hat only.'),
(4, 'Bag', '[{\"src\":\"uploads/1759512687-36549.jpg\",\"thumb\":\"uploads/thumb_1759512687-36549.jpg\"}]', 0, 'Category for handbag, backpack, laptop bag, etc...'),
(5, 'Jewelry', '[{\"src\":\"uploads/1759512792-90487.jpg\",\"thumb\":\"uploads/thumb_1759512792-90487.jpg\"}]', 0, 'Category for necklace, ring, earring, watch, etc...'),
(6, 'Electronic Devices', '[{\"src\":\"uploads/1759551593-60286.jpg\",\"thumb\":\"uploads/thumb_1759551593-60286.jpg\"}]', 0, 'Category for smartwatch, headphone, gaming console, etc...'),
(7, 'Furniture', '[{\"src\":\"uploads/1759551647-35319.jpg\",\"thumb\":\"uploads/thumb_1759551647-35319.jpg\"}]', 0, 'Category for home decorations, chair, table, lighting, etc...'),
(8, 'Beauty', '[{\"src\":\"uploads/1759551727-44444.jpg\",\"thumb\":\"uploads/thumb_1759551727-44444.jpg\"}]', 0, 'Category for skincare, haircare, makeup, hygiene product, etc...'),
(9, 'Toys & Entertainment', '[{\"src\":\"uploads/1759551814-13279.jpg\",\"thumb\":\"uploads/thumb_1759551814-13279.jpg\"}]', 0, 'Category for board games, puzzles, kid toys, etc...');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FeedbackID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `Subject` varchar(255) DEFAULT NULL,
  `Message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`FeedbackID`, `UserID`, `Subject`, `Message`) VALUES
(1, 1, 'Great Website and Excellent Shopping Experience', 'I really enjoyed shopping on your website! The layout is clean, easy to navigate, and the checkout process was smooth. I especially liked how quickly I received my order confirmation. It would be great if you could add more payment options in the future. Keep up the good work!');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `Payment` text DEFAULT NULL,
  `TotalAmount` float DEFAULT NULL,
  `Status` text DEFAULT NULL,
  `Shipping_Address` text DEFAULT NULL,
  `Cart` text DEFAULT NULL,
  `OrderDate` varchar(255) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `Payment`, `TotalAmount`, `Status`, `Shipping_Address`, `Cart`, `OrderDate`, `UserID`) VALUES
(1, '\"Cash On Delivery\"', 126.62, 'Shipping', '\"221B Baker Street, Marylebone, London, United Kingdom\"', '[{\"CartID\":\"8\",\"Quantity\":\"3\",\"ProductID\":\"15\",\"Name\":\"Soft Cow Slippers\",\"Selling_Price\":\"9\",\"Photos\":[{\"src\":\"uploads\\/1759552888-50001.png\",\"thumb\":\"uploads\\/thumb_1759552888-50001.png\"},{\"src\":\"uploads\\/1759552893-19799.png\",\"thumb\":\"uploads\\/thumb_1759552893-19799.png\"},{\"src\":\"uploads\\/1759552895-70594.png\",\"thumb\":\"uploads\\/thumb_1759552895-70594.png\"},{\"src\":\"uploads\\/1759552899-81050.png\",\"thumb\":\"uploads\\/thumb_1759552899-81050.png\"}]},{\"CartID\":\"9\",\"Quantity\":\"2\",\"ProductID\":\"10\",\"Name\":\"Elastic Waists Wide Leg Pant\",\"Selling_Price\":\"32.55\",\"Photos\":[{\"src\":\"uploads\\/1759549732-83979.jpg\",\"thumb\":\"uploads\\/1759549732-83979.jpg\"},{\"src\":\"uploads\\/1759549732-39458.jpg\",\"thumb\":\"uploads\\/1759549732-39458.jpg\"},{\"src\":\"uploads\\/1759549732-91452.jpg\",\"thumb\":\"uploads\\/1759549732-91452.jpg\"},{\"src\":\"uploads\\/1759549732-37125.jpg\",\"thumb\":\"uploads\\/1759549732-37125.jpg\"}]},{\"CartID\":\"10\",\"Quantity\":\"1\",\"ProductID\":\"6\",\"Name\":\"High Waist Thin A-line Ruffled Skirts\",\"Selling_Price\":\"34.52\",\"Photos\":[{\"src\":\"uploads\\/1759549132-31135.jpg\",\"thumb\":\"uploads\\/1759549132-31135.jpg\"},{\"src\":\"uploads\\/1759549132-67945.jpg\",\"thumb\":\"uploads\\/1759549132-67945.jpg\"},{\"src\":\"uploads\\/1759549132-14432.jpg\",\"thumb\":\"uploads\\/1759549132-14432.jpg\"},{\"src\":\"uploads\\/1759549132-25222.jpg\",\"thumb\":\"uploads\\/1759549132-25222.jpg\"}]}]', '1759638613', 1),
(2, '\"Cash On Delivery\"', 208.65, 'Cancelled', '\"Inazuma\"', '[{\"CartID\":\"19\",\"Quantity\":\"1\",\"ProductID\":\"11\",\"Name\":\"Back To School Pencil Case\",\"Selling_Price\":\"2.53\",\"Photos\":[{\"src\":\"uploads\\/1759550375-12429.jpg\",\"thumb\":\"uploads\\/thumb_1759550375-12429.jpg\"},{\"src\":\"uploads\\/1759550375-71043.jpg\",\"thumb\":\"uploads\\/thumb_1759550375-71043.jpg\"},{\"src\":\"uploads\\/1759550376-57724.jpg\",\"thumb\":\"uploads\\/thumb_1759550376-57724.jpg\"},{\"src\":\"uploads\\/1759550376-49912.jpg\",\"thumb\":\"uploads\\/thumb_1759550376-49912.jpg\"}]},{\"CartID\":\"20\",\"Quantity\":\"3\",\"ProductID\":\"7\",\"Name\":\"Square Neck Long Sleeve Max Dress\",\"Selling_Price\":\"45.74\",\"Photos\":[{\"src\":\"uploads\\/1759549239-28796.jpg\",\"thumb\":\"uploads\\/1759549239-28796.jpg\"},{\"src\":\"uploads\\/1759549239-80687.jpg\",\"thumb\":\"uploads\\/1759549239-80687.jpg\"},{\"src\":\"uploads\\/1759549239-98651.jpg\",\"thumb\":\"uploads\\/1759549239-98651.jpg\"}]},{\"CartID\":\"21\",\"Quantity\":\"1\",\"ProductID\":\"9\",\"Name\":\"Single Breasted Blazer Mujer with Belt\",\"Selling_Price\":\"50.58\",\"Photos\":[{\"src\":\"uploads\\/1759549685-42414.jpg\",\"thumb\":\"uploads\\/1759549685-42414.jpg\"},{\"src\":\"uploads\\/1759549685-61534.jpg\",\"thumb\":\"uploads\\/1759549685-61534.jpg\"},{\"src\":\"uploads\\/1759549685-96859.jpg\",\"thumb\":\"uploads\\/1759549685-96859.jpg\"},{\"src\":\"uploads\\/1759549685-11052.jpg\",\"thumb\":\"uploads\\/1759549685-11052.jpg\"},{\"src\":\"uploads\\/1759549685-72680.jpg\",\"thumb\":\"uploads\\/1759549685-72680.jpg\"},{\"src\":\"uploads\\/1759549685-18117.jpg\",\"thumb\":\"uploads\\/1759549685-18117.jpg\"}]},{\"CartID\":\"22\",\"Quantity\":\"1\",\"ProductID\":\"4\",\"Name\":\"Hiphop Elastic Waists Pocket Straight Pants\",\"Selling_Price\":\"18.32\",\"Photos\":[{\"src\":\"uploads\\/1759548829-53691.jpg\",\"thumb\":\"uploads\\/1759548829-53691.jpg\"},{\"src\":\"uploads\\/1759548829-93157.jpg\",\"thumb\":\"uploads\\/1759548829-93157.jpg\"},{\"src\":\"uploads\\/1759548829-50049.jpg\",\"thumb\":\"uploads\\/1759548829-50049.jpg\"},{\"src\":\"uploads\\/1759548829-20573.jpg\",\"thumb\":\"uploads\\/1759548829-20573.jpg\"},{\"src\":\"uploads\\/1759548829-79947.jpg\",\"thumb\":\"uploads\\/1759548829-79947.jpg\"},{\"src\":\"uploads\\/1759548829-27525.jpg\",\"thumb\":\"uploads\\/1759548829-27525.jpg\"}]}]', '1760508292', 2),
(3, '\"Cash On Delivery\"', 89.33, 'Shipping', '\"221B Baker Street, Marylebone, London, United Kingdom\"', '[{\"CartID\":\"13\",\"Quantity\":\"2\",\"ProductID\":\"16\",\"Name\":\"Ankle Boot\",\"Selling_Price\":\"35.2\",\"Photos\":[{\"src\":\"uploads\\/1759553137-41815.png\",\"thumb\":\"uploads\\/thumb_1759553137-41815.png\"},{\"src\":\"uploads\\/1759553140-91497.png\",\"thumb\":\"uploads\\/thumb_1759553140-91497.png\"},{\"src\":\"uploads\\/1759553143-98369.png\",\"thumb\":\"uploads\\/thumb_1759553143-98369.png\"},{\"src\":\"uploads\\/1759553146-46170.png\",\"thumb\":\"uploads\\/thumb_1759553146-46170.png\"}]},{\"CartID\":\"15\",\"Quantity\":\"2\",\"ProductID\":\"14\",\"Name\":\"Metal Body Chain Belt\",\"Selling_Price\":\"8.2\",\"Photos\":[{\"src\":\"uploads\\/1759552653-62327.png\",\"thumb\":\"uploads\\/thumb_1759552653-62327.png\"},{\"src\":\"uploads\\/1759552657-95387.png\",\"thumb\":\"uploads\\/thumb_1759552657-95387.png\"}]},{\"CartID\":\"16\",\"Quantity\":\"1\",\"ProductID\":\"11\",\"Name\":\"Back To School Pencil Case\",\"Selling_Price\":\"2.53\",\"Photos\":[{\"src\":\"uploads\\/1759550375-12429.jpg\",\"thumb\":\"uploads\\/thumb_1759550375-12429.jpg\"},{\"src\":\"uploads\\/1759550375-71043.jpg\",\"thumb\":\"uploads\\/thumb_1759550375-71043.jpg\"},{\"src\":\"uploads\\/1759550376-57724.jpg\",\"thumb\":\"uploads\\/thumb_1759550376-57724.jpg\"},{\"src\":\"uploads\\/1759550376-49912.jpg\",\"thumb\":\"uploads\\/thumb_1759550376-49912.jpg\"}]}]', '1760511193', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ProductID` int(11) NOT NULL,
  `Name` text DEFAULT NULL,
  `Buying_Price` float DEFAULT NULL,
  `Selling_Price` float DEFAULT NULL,
  `Photos` text DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ProductID`, `Name`, `Buying_Price`, `Selling_Price`, `Photos`, `Description`, `CategoryID`, `UserID`) VALUES
(1, 'Ruched Flare Sleeve V-neck Cardigan', 6.21, 14.79, '[{\"src\":\"uploads/1759513544-31249.jpg\",\"thumb\":\"uploads/1759513544-31249.jpg\"},{\"src\":\"uploads/1759513544-96783.jpg\",\"thumb\":\"uploads/1759513544-96783.jpg\"},{\"src\":\"uploads/1759513544-32943.jpg\",\"thumb\":\"uploads/1759513544-32943.jpg\"}]', '2025 Flounce Chiffon Sunscreen Shirt Women Summer Ice Silk Solid Thin Sweet Ruched Flare Sleeve V-neck Cardigans Female', 1, 1),
(2, 'Fairy Style Solid Cardigan', 6.18, 14.37, '[{\"src\":\"uploads/1759513593-94424.jpg\",\"thumb\":\"uploads/1759513593-94424.jpg\"},{\"src\":\"uploads/1759513593-53320.jpg\",\"thumb\":\"uploads/1759513593-53320.jpg\"},{\"src\":\"uploads/1759513593-63113.jpg\",\"thumb\":\"uploads/1759513593-63113.jpg\"}]', '2025 Fairy Style Solid Cardigan Women Summer New Long Sleeve Sunscreen Sweet Beading V-neck Basics Loose Chiffon Cardigan', 1, 1),
(3, 'Back Puff Sleeve Shirts', 8.14, 22.59, '[{\"src\":\"uploads/1759513953-69982.jpg\",\"thumb\":\"uploads/1759513953-69982.jpg\"},{\"src\":\"uploads/1759513953-58191.jpg\",\"thumb\":\"uploads/1759513953-58191.jpg\"},{\"src\":\"uploads/1759513953-69253.jpg\",\"thumb\":\"uploads/1759513953-69253.jpg\"},{\"src\":\"uploads/1759513953-77844.jpg\",\"thumb\":\"uploads/1759513953-77844.jpg\"},{\"src\":\"uploads/1759513953-99419.jpg\",\"thumb\":\"uploads/1759513953-99419.jpg\"},{\"src\":\"uploads/1759513953-86267.jpg\",\"thumb\":\"uploads/1759513953-86267.jpg\"}]', 'Back Puff Sleeve Shirts Women Autumn French Bow Bandage Blouses 2025 New Black Pink Square Neck Cropped Tops Female', 1, 1),
(4, 'Hiphop Elastic Waists Pocket Straight Pants', 8.06, 18.32, '[{\"src\":\"uploads/1759548829-53691.jpg\",\"thumb\":\"uploads/1759548829-53691.jpg\"},{\"src\":\"uploads/1759548829-93157.jpg\",\"thumb\":\"uploads/1759548829-93157.jpg\"},{\"src\":\"uploads/1759548829-50049.jpg\",\"thumb\":\"uploads/1759548829-50049.jpg\"},{\"src\":\"uploads/1759548829-20573.jpg\",\"thumb\":\"uploads/1759548829-20573.jpg\"},{\"src\":\"uploads/1759548829-79947.jpg\",\"thumb\":\"uploads/1759548829-79947.jpg\"},{\"src\":\"uploads/1759548829-27525.jpg\",\"thumb\":\"uploads/1759548829-27525.jpg\"}]', '2025 Korean Fashion Wide Leg Pant Women Loose Casual Striped High Waist Woman Hiphop Elastic Waists Pocket Straight Pants', 1, 1),
(5, 'Oversize Hooded Sweater', 14.07, 30.58, '[{\"src\":\"uploads/1759549001-11241.jpg\",\"thumb\":\"uploads/1759549001-11241.jpg\"},{\"src\":\"uploads/1759549001-15635.jpg\",\"thumb\":\"uploads/1759549001-15635.jpg\"},{\"src\":\"uploads/1759549001-38658.jpg\",\"thumb\":\"uploads/1759549001-38658.jpg\"},{\"src\":\"uploads/1759549001-17706.jpg\",\"thumb\":\"uploads/1759549001-17706.jpg\"},{\"src\":\"uploads/1759549001-55268.jpg\",\"thumb\":\"uploads/1759549001-55268.jpg\"},{\"src\":\"uploads/1759549001-80201.jpg\",\"thumb\":\"uploads/1759549001-80201.jpg\"}]', 'Oversize Hooded Sweater Women Vintage Loose Design Sense Colorful Letter Pullover Hoodies', 1, 1),
(6, 'High Waist Thin A-line Ruffled Skirts', 13.81, 34.52, '[{\"src\":\"uploads/1759549132-31135.jpg\",\"thumb\":\"uploads/1759549132-31135.jpg\"},{\"src\":\"uploads/1759549132-67945.jpg\",\"thumb\":\"uploads/1759549132-67945.jpg\"},{\"src\":\"uploads/1759549132-14432.jpg\",\"thumb\":\"uploads/1759549132-14432.jpg\"},{\"src\":\"uploads/1759549132-25222.jpg\",\"thumb\":\"uploads/1759549132-25222.jpg\"}]', 'New 2024 Irregular Splicing PU Leather Skirts Women Autumn Elegant Solid High Waist Thin A-line Ruffled Skirts Female', 1, 1),
(7, 'Square Neck Long Sleeve Max Dress', 20.13, 45.74, '[{\"src\":\"uploads/1759549239-28796.jpg\",\"thumb\":\"uploads/1759549239-28796.jpg\"},{\"src\":\"uploads/1759549239-80687.jpg\",\"thumb\":\"uploads/1759549239-80687.jpg\"},{\"src\":\"uploads/1759549239-98651.jpg\",\"thumb\":\"uploads/1759549239-98651.jpg\"}]', '2024 Spring New Jacquard Fake Two Piece Dress Women Vintage Sweet Square Neck Long Sleeve Max Dresses Female', 1, 1),
(8, 'Floral High Waist Long Skirt', 11.83, 25.72, '[{\"src\":\"uploads/1759549597-35911.jpg\",\"thumb\":\"uploads/1759549597-35911.jpg\"},{\"src\":\"uploads/1759549597-48436.jpg\",\"thumb\":\"uploads/1759549597-48436.jpg\"},{\"src\":\"uploads/1759549597-93298.jpg\",\"thumb\":\"uploads/1759549597-93298.jpg\"}]', 'Vintage Corduroy Skirt Women Autumn Winter New Loose Embroidery Floral High Waist Long Skirts Female', 1, 1),
(9, 'Single Breasted Blazer Mujer with Belt', 16.76, 50.58, '[{\"src\":\"uploads/1759549685-42414.jpg\",\"thumb\":\"uploads/1759549685-42414.jpg\"},{\"src\":\"uploads/1759549685-61534.jpg\",\"thumb\":\"uploads/1759549685-61534.jpg\"},{\"src\":\"uploads/1759549685-96859.jpg\",\"thumb\":\"uploads/1759549685-96859.jpg\"},{\"src\":\"uploads/1759549685-11052.jpg\",\"thumb\":\"uploads/1759549685-11052.jpg\"},{\"src\":\"uploads/1759549685-72680.jpg\",\"thumb\":\"uploads/1759549685-72680.jpg\"},{\"src\":\"uploads/1759549685-18117.jpg\",\"thumb\":\"uploads/1759549685-18117.jpg\"}]', 'Original Design Blazer Women Fashion New Loose Spliced Pocket Korean Shrug Notched Single Breasted Blazer Mujer Female with Belt', 1, 1),
(10, 'Elastic Waists Wide Leg Pant', 14.65, 32.55, '[{\"src\":\"uploads/1759549732-83979.jpg\",\"thumb\":\"uploads/1759549732-83979.jpg\"},{\"src\":\"uploads/1759549732-39458.jpg\",\"thumb\":\"uploads/1759549732-39458.jpg\"},{\"src\":\"uploads/1759549732-91452.jpg\",\"thumb\":\"uploads/1759549732-91452.jpg\"},{\"src\":\"uploads/1759549732-37125.jpg\",\"thumb\":\"uploads/1759549732-37125.jpg\"}]', 'High Waist Flare Pants Women Fairycore Lace Sexy Cut Out Graphic Sense Spliced Pocket Lacework Elastic Waists Wide Leg Pant', 1, 1),
(11, 'Back To School Pencil Case', 1.14, 2.53, '[{\"src\":\"uploads/1759550375-12429.jpg\",\"thumb\":\"uploads/thumb_1759550375-12429.jpg\"},{\"src\":\"uploads/1759550375-71043.jpg\",\"thumb\":\"uploads/thumb_1759550375-71043.jpg\"},{\"src\":\"uploads/1759550376-57724.jpg\",\"thumb\":\"uploads/thumb_1759550376-57724.jpg\"},{\"src\":\"uploads/1759550376-49912.jpg\",\"thumb\":\"uploads/thumb_1759550376-49912.jpg\"}]', 'Back To School Pencil Case INS Pink Sweetheart Bow Aesthetic Oxford Stationery Bag Pouch Stationery Kawaii School Supplies', 4, 1),
(12, 'Gold Wire Sun Shaped Hair Rings', 2.16, 2.8, '[{\"src\":\"uploads/1759552122-23026.png\",\"thumb\":\"uploads/thumb_1759552122-23026.png\"},{\"src\":\"uploads/1759552125-13631.png\",\"thumb\":\"uploads/thumb_1759552125-13631.png\"},{\"src\":\"uploads/1759552128-85186.png\",\"thumb\":\"uploads/thumb_1759552128-85186.png\"}]', '43pcs Gold Wire Sun Shaped Hair Rings Mixed Set', 5, 1),
(13, 'Unisex Skeleton Stud Earrings', 0.9, 1.3, '[{\"src\":\"uploads/1759552313-70198.png\",\"thumb\":\"uploads/thumb_1759552313-70198.png\"},{\"src\":\"uploads/1759552316-51018.png\",\"thumb\":\"uploads/thumb_1759552316-51018.png\"},{\"src\":\"uploads/1759552319-60583.png\",\"thumb\":\"uploads/thumb_1759552319-60583.png\"}]', '1 Pair Unisex Skeleton Stud Earrings, Suitable For Halloween', 5, 1),
(14, 'Metal Body Chain Belt', 0.87, 8.2, '[{\"src\":\"uploads/1759552653-62327.png\",\"thumb\":\"uploads/thumb_1759552653-62327.png\"},{\"src\":\"uploads/1759552657-95387.png\",\"thumb\":\"uploads/thumb_1759552657-95387.png\"}]', '1pc Women Fashion Metal Body Chain Belt, Vintage Bohemian , Matching Dresses And Suits', 5, 1),
(15, 'Soft Cow Slippers', 4.25, 9, '[{\"src\":\"uploads/1759552888-50001.png\",\"thumb\":\"uploads/thumb_1759552888-50001.png\"},{\"src\":\"uploads/1759552893-19799.png\",\"thumb\":\"uploads/thumb_1759552893-19799.png\"},{\"src\":\"uploads/1759552895-70594.png\",\"thumb\":\"uploads/thumb_1759552895-70594.png\"},{\"src\":\"uploads/1759552899-81050.png\",\"thumb\":\"uploads/thumb_1759552899-81050.png\"}]', 'Soft Cow Slippers For Women (Cozy Cotton Animal Themed) Home Shoes Fluffy Winter Shoes For Women', 2, 1),
(16, 'Ankle Boot', 21.55, 35.2, '[{\"src\":\"uploads/1759553137-41815.png\",\"thumb\":\"uploads/thumb_1759553137-41815.png\"},{\"src\":\"uploads/1759553140-91497.png\",\"thumb\":\"uploads/thumb_1759553140-91497.png\"},{\"src\":\"uploads/1759553143-98369.png\",\"thumb\":\"uploads/thumb_1759553143-98369.png\"},{\"src\":\"uploads/1759553146-46170.png\",\"thumb\":\"uploads/thumb_1759553146-46170.png\"}]', 'Style With Tops,Women Black Fashion Ankle Boots', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `FName` varchar(50) DEFAULT NULL,
  `LName` varchar(50) DEFAULT NULL,
  `Username` varchar(100) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Password` text DEFAULT NULL,
  `PhNum` varchar(100) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`UserID`, `FName`, `LName`, `Username`, `Email`, `Password`, `PhNum`, `Address`) VALUES
(1, 'Yun', 'Oo', 'Yun', 'yunaeindaryoo@gmail.com', '$2y$10$0wC54BYPx4h1k1juAsWlIeekA449fau87PtMSh7MGtDifpbPvzuL.', '091237846', '221B Baker Street, Marylebone, London, United Kingdom'),
(2, 'Yume', 'Mizuki', 'Mizuki', 'mizuki@gmail.com', '$2y$10$m3HyjoJl72yn21w32V87xuDqvnMlnnoiQiVOgXUD5b9oHcIeK.Lh.', '0932525453', 'Inazuma');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`CartID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FeedbackID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `CartID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
