-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 05:41 PM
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
-- Database: `evotepakistan`
--

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL,
  `province` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`district_id`, `district_name`, `province`) VALUES
(1, 'Lahore', 'Punjab'),
(2, 'Rawalpindi', 'Punjab'),
(3, 'Faisalabad', 'Punjab'),
(4, 'Multan', 'Punjab'),
(5, 'Karachi Central', 'Sindh'),
(6, 'Karachi East', 'Sindh'),
(7, 'Karachi South', 'Sindh'),
(8, 'Hyderabad', 'Sindh'),
(9, 'Peshawar', 'KPK'),
(10, 'Mardan', 'KPK'),
(11, 'Quetta', 'Balochistan'),
(12, 'Gwadar', 'Balochistan'),
(13, 'Muzaffarabad', 'AJK'),
(14, 'Gilgit', 'Gilgit Baltistan');

-- --------------------------------------------------------

--
-- Table structure for table `mna_candidates`
--

CREATE TABLE `mna_candidates` (
  `id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `candidate_name` varchar(100) NOT NULL,
  `party_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mna_candidates`
--

INSERT INTO `mna_candidates` (`id`, `district_id`, `candidate_name`, `party_name`) VALUES
(1, 1, 'Ahmed Khan', 'PML-N'),
(2, 1, 'Ali Raza', 'PTI'),
(3, 1, 'Usman Tariq', 'PPP'),
(4, 2, 'Hassan Malik', 'PTI'),
(5, 2, 'Noman Ali', 'PML-N'),
(6, 3, 'Bilal Ahmed', 'PPP'),
(7, 3, 'Shahzad Khan', 'PTI'),
(8, 4, 'Aamir Shah', 'PML-N'),
(9, 5, 'Farhan Siddiqui', 'MQM-P'),
(10, 6, 'Zeeshan Ahmed', 'PPP'),
(11, 7, 'Imran Hussain', 'PTI'),
(12, 8, 'Naeem Shaikh', 'MQM-P'),
(13, 9, 'Asad Khan', 'PTI'),
(14, 10, 'Shah Faisal', 'ANP'),
(15, 11, 'Abdul Qadir', 'BAP'),
(16, 12, 'Akbar Baloch', 'BAP'),
(17, 13, 'Sajid Hussain', 'PML-N'),
(18, 14, 'Adeel Khan', 'PTI');

-- --------------------------------------------------------

--
-- Table structure for table `mpa_candidates`
--

CREATE TABLE `mpa_candidates` (
  `id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `candidate_name` varchar(100) NOT NULL,
  `party_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mpa_candidates`
--

INSERT INTO `mpa_candidates` (`id`, `district_id`, `candidate_name`, `party_name`) VALUES
(1, 1, 'Hamza Ali', 'PML-N'),
(2, 1, 'Salman Ahmad', 'PTI'),
(3, 1, 'Abdul Rehman', 'PPP'),
(4, 2, 'Rizwan Malik', 'PTI'),
(5, 2, 'Sohail Ahmed', 'PML-N'),
(6, 3, 'Usman Tariq', 'PPP'),
(7, 3, 'Awais Khan', 'PTI'),
(8, 4, 'Bilal Qureshi', 'PML-N'),
(9, 5, 'Faizan Siddiqui', 'MQM-P'),
(10, 6, 'Kamran Ahmed', 'PPP'),
(11, 7, 'Asif Hussain', 'PTI'),
(12, 8, 'Adnan Shaikh', 'MQM-P'),
(13, 9, 'Yasir Khan', 'PTI'),
(14, 10, 'Waqar Ali', 'ANP'),
(15, 11, 'Abdul Basit', 'BAP'),
(16, 12, 'Jamal Baloch', 'BAP'),
(17, 13, 'Ahsan Mir', 'PML-N'),
(18, 14, 'Imtiaz Khan', 'PTI');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `cnic` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `vote_status` enum('Not Casted','Casted') DEFAULT 'Not Casted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `cnic`, `password`, `age`, `vote_status`, `created_at`) VALUES
(1, 'Aqsa Shafiq', '35403-0642737-2', '$2y$10$6Nro1wIHCOp.RyHnYkxGMOEyoJ2EQaNRFUjR/71E/4WXM777BLDrK', 20, 'Not Casted', '2026-06-29 15:07:39'),
(2, 'Muhammad Shafique', '35403-3739273-9', '$2y$10$UfOaP6.uWVCgbqE.ydVun..eftFXuMCjgxL5Qqz9AfTLpdR1NAdDW', 51, 'Casted', '2026-06-29 15:10:22');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `mna_id` int(11) NOT NULL,
  `mpa_id` int(11) NOT NULL,
  `vote_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `user_id`, `district_id`, `mna_id`, `mpa_id`, `vote_time`) VALUES
(1, 2, 1, 1, 1, '2026-06-29 15:38:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `mna_candidates`
--
ALTER TABLE `mna_candidates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `district_id` (`district_id`);

--
-- Indexes for table `mpa_candidates`
--
ALTER TABLE `mpa_candidates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `district_id` (`district_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cnic` (`cnic`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `mna_id` (`mna_id`),
  ADD KEY `mpa_id` (`mpa_id`),
  ADD KEY `fk_vote_district` (`district_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `mna_candidates`
--
ALTER TABLE `mna_candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `mpa_candidates`
--
ALTER TABLE `mpa_candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mna_candidates`
--
ALTER TABLE `mna_candidates`
  ADD CONSTRAINT `mna_candidates_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`district_id`);

--
-- Constraints for table `mpa_candidates`
--
ALTER TABLE `mpa_candidates`
  ADD CONSTRAINT `mpa_candidates_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`district_id`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_vote_district` FOREIGN KEY (`district_id`) REFERENCES `districts` (`district_id`),
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`mna_id`) REFERENCES `mna_candidates` (`id`),
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`mpa_id`) REFERENCES `mpa_candidates` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
