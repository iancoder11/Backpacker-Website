-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 27, 2026 at 03:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `west_mountains`
--

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `location` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `title`, `location`, `image_url`, `description`) VALUES
(1, 'West Mountain Trek', 'ALASKA', 'https://images.unsplash.com/photo-1544198365-f5d60b6d8190?q=80&w=800', NULL),
(2, 'West Mountains Park', 'NEPAL', 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=800', NULL),
(3, 'West Mountains Sail', 'ICELAND', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `journal`
--

CREATE TABLE `journal` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `author` varchar(50) DEFAULT NULL,
  `date_posted` date DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `journal`
--

INSERT INTO `journal` (`id`, `title`, `author`, `date_posted`, `image_url`, `content`) VALUES
(1, 'The Peak of Silence', 'Steve Parker', '2022-01-15', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b', 'The mountains were calling and I had to go. Standing at 4000m, the air was thin but my heart was full...'),
(2, 'The Misty Valley', 'Elena Rose', '2022-02-10', 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606', 'Walking through the clouds in the valley below. The mist felt like a cold blanket on my skin...'),
(3, 'Midnight Horizon', 'John Doe', '2022-03-05', 'https://images.unsplash.com/photo-1419242902214-272b3f66ee7a', 'Watching the stars from the highest camp. The universe felt so close yet so far away...'),
(4, 'River of Glass', 'Sarah Smith', '2022-04-12', 'https://images.unsplash.com/photo-1439853949127-fa647821eba0', 'The lake was so still it looked like glass. I could see my reflection and the mountains behind me...'),
(5, 'The Golden Summit', 'Mike Hunt', '2022-05-20', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'The sunrise at the summit turned everything into gold. This is why we climb, this is why we live.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal`
--
ALTER TABLE `journal`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `journal`
--
ALTER TABLE `journal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
