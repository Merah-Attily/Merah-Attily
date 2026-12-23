-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 16, 2026 at 11:21 PM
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
-- Database: `db`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `UserID` int(5) NOT NULL,
  `placeID` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`UserID`, `placeID`) VALUES
(1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `placeID` int(5) NOT NULL,
  `placeName` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`placeID`, `placeName`, `description`, `image`) VALUES
(1, 'Shinjuku Gyeon National Garden', 'A spacious, beautifully landscaped garden with multiple cherry blossom varieties, offering a calm and elegant hanami experience.', 'DBImages/Shinjuku_Gyoen_National_Garden.jpg'),
(2, 'Ghibli Museum', 'A whimsical, nature-inspired museum surrounded by greenery and seasonal blossoms, offering a calm and magical atmosphere.', 'DBImages/Ghibli_Museum.jpeg'),
(3, 'Aoyama Flower Market Tea House', 'A serene, greenhouse-style cafe in Omotesnado where tables are surrounded by lush seasonal flowers, creating a peaceful and visually stunning urban escape. ', 'DBImages/Aoyama_Flower_Market_Tea_House.jpeg'),
(4, 'Ueno Park', 'A lively yet scenic park with over 1,000 cherry trees, blending nature with cultural attractions and museums. ', 'DBImages/Ueno_Park.jpeg'),
(5, 'Ginza District', 'Tokyo\'s most elegant shopping district, where modern luxury meets seasonal beauty-especially charming during sakura season near nearby parks.', 'DBImages/Ginza_District.jpg'),
(6, 'Bills Omotesando', 'Famous for its airy, modern interior and \"best pancakes in Tokyo\" with large windows letting in natural light-minimalist, chic, and relaxing.', 'DBImages/Bills_Omotesando.jpeg'),
(7, 'Chidorigafuchi Park', 'A tranquil walkway along the Imperial Palace moat, famous for its dreamy sakura views and peaceful boat rides under cherry blossoms.', 'DBImages/Chidorigafuchi_Park.jpeg'),
(8, 'Happo-en Garden Restaurant', 'A serene traditional garden restaurant where you can dine surrounded by seasonal cherry blossoms and koi ponds-perfect for a peaceful sakura experience.', 'DBImages/Happo-en_Garden_Restaurant.jpeg'),
(9, 'Tokyo National Museum', 'Japan\'s oldest museum, located in Ueno Park, where you can combine art, history, and peaceful sakura walks in one visit.', 'DBImages/Tokyo_National_Museum.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `UserID` int(5) NOT NULL,
  `placeID` int(5) NOT NULL,
  `reviewID` int(20) NOT NULL,
  `review` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`UserID`, `placeID`, `reviewID`, `review`) VALUES
(1, 4, 2, 'Very scenic <3'),
(1, 9, 3, 'Very historical...'),
(1, 1, 4, 'Really enjoyed the walks here');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(5) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Name`, `Email`, `Password`) VALUES
(1, 'merah', 'merah@gmail.com', '$2y$10$tjPyzFkc7SEzeL0gF.s.6uRocw7iuNfj9e75c0by0GwVIzfdoVSNm'),
(2, 'lana', 'lana@gmail.com', '$2y$10$1uySvELdykBXRe0tWzGWAeyboeGg0a9H6psqDQmywptSaj3B4fQmO'),
(3, 'layan', 'layan@gmail.com', '$2y$10$h38p4QcW7fe/nzbaLniHquNzIV0ZVYkmkpcWXBEFRcoZR0HC.mkc.'),
(4, 'Omar Ahmad', 'omar@gmail.com', '$2y$10$OQwObdSdFLXKk9FVflpDOOSzfBlx9Y/VrxFHEi3BukQHlxuoalYn2'),
(5, 'Leen Attily', 'leen@gmail.com', '$2y$10$XjVXAWM8w5cKpMlJyqVVK.jq9SttpPXKuQisoXUYHzysYhCKsC9k6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`UserID`,`placeID`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`placeID`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviewID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `placeID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviewID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
