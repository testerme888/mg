-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 08, 2025 at 08:01 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u979094544_moneygenerator`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`u979094544_moneygenerator`@`127.0.0.1` PROCEDURE `calc_level_counts` (IN `root_id` INT)   BEGIN
    DECLARE done INT DEFAULT 0;

    -- Recursive helper function
    DROP TEMPORARY TABLE IF EXISTS queue;
    CREATE TEMPORARY TABLE queue (
        user_id INT,
        lvl INT
    );

    -- Initialize queue with root
    INSERT INTO queue(user_id, lvl) VALUES(root_id, 1);

    WHILE EXISTS (SELECT 1 FROM queue) DO
        -- Pick one user from queue
        SELECT user_id, lvl INTO @uid, @lvl FROM queue LIMIT 1;
        DELETE FROM queue WHERE user_id = @uid AND lvl = @lvl LIMIT 1;

        -- Increment count for this level
        INSERT INTO level_count(lvl, cnt)
            VALUES(@lvl, 1)
            ON DUPLICATE KEY UPDATE cnt = cnt + 1;

        -- Get children of this user
        SELECT left_user, right_user INTO @l, @r
        FROM star_user
        WHERE userid = @uid
        LIMIT 1;

        -- Add children to queue if exist
        IF @l IS NOT NULL THEN
            INSERT INTO queue(user_id, lvl) VALUES(@l, @lvl + 1);
        END IF;

        IF @r IS NOT NULL THEN
            INSERT INTO queue(user_id, lvl) VALUES(@r, @lvl + 1);
        END IF;

    END WHILE;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `add_fund`
--

CREATE TABLE `add_fund` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `amount` varchar(100) DEFAULT NULL,
  `crypto_type` char(100) DEFAULT NULL,
  `proof_of_payment` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT 'pending',
  `date_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `unique_id` int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `add_power`
--

CREATE TABLE `add_power` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) DEFAULT NULL,
  `business` varchar(100) NOT NULL,
  `position` varchar(50) NOT NULL,
  `description` varchar(250) DEFAULT NULL,
  `is_applied` tinyint(1) DEFAULT 0,
  `is_stopped` tinyint(1) DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `stream_power_id` int(11) DEFAULT NULL,
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `date` date NOT NULL DEFAULT current_timestamp(),
  `applied_at` datetime DEFAULT NULL,
  `stopped_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_fund_self`
--

CREATE TABLE `admin_fund_self` (
  `id` int(10) NOT NULL,
  `amount` float(10,2) DEFAULT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_fund_self`
--

INSERT INTO `admin_fund_self` (`id`, `amount`, `created_at`) VALUES
(1, 60.00, '2025-11-05'),
(2, 1000.00, '2025-11-07');

-- --------------------------------------------------------

--
-- Table structure for table `app_config`
--

CREATE TABLE `app_config` (
  `id` int(11) NOT NULL,
  `joining_percentage` int(11) DEFAULT NULL,
  `star_joining_pkg` int(11) DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `cut_point` float DEFAULT NULL,
  `status` varchar(10) DEFAULT 'inactive',
  `booster_amount` float NOT NULL DEFAULT 0,
  `booster_profit` int(11) NOT NULL DEFAULT 55,
  `company_email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_config`
--

INSERT INTO `app_config` (`id`, `joining_percentage`, `star_joining_pkg`, `logo`, `cut_point`, `status`, `booster_amount`, `booster_profit`, `company_email`) VALUES
(1, 5, 498, NULL, NULL, 'active', 0, 0, 'info@moneygenerator.io');

-- --------------------------------------------------------

--
-- Table structure for table `autopool_user`
--

CREATE TABLE `autopool_user` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `left_user` int(11) NOT NULL DEFAULT 0,
  `right_user` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `business_setup`
--

CREATE TABLE `business_setup` (
  `id` int(100) NOT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `category_commission` int(11) DEFAULT 0,
  `product_commission` int(11) DEFAULT 0,
  `franchise_commission` int(11) DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `phone` bigint(100) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `time_zone` varchar(255) DEFAULT NULL,
  `time_format` varchar(255) DEFAULT NULL,
  `currency_symbol` varchar(255) DEFAULT NULL,
  `business_unit` varchar(10) NOT NULL DEFAULT 'BV',
  `id_prefix` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` int(11) NOT NULL,
  `footer_text` text DEFAULT NULL,
  `tax_amount` varchar(255) DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `fav_icon` varchar(500) DEFAULT NULL,
  `opening_time` varchar(255) DEFAULT NULL,
  `closing_time` varchar(255) DEFAULT NULL,
  `opening_day` varchar(255) DEFAULT NULL,
  `closing_day` varchar(255) DEFAULT NULL,
  `mlm_plan_type` varchar(20) DEFAULT NULL,
  `pending_user_all_page_access` varchar(50) DEFAULT 'Inactive',
  `e_sign` varchar(50) DEFAULT NULL,
  `web_url` varchar(50) NOT NULL,
  `roi_percent` float NOT NULL,
  `bfi_percent` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `business_setup`
--

INSERT INTO `business_setup` (`id`, `business_name`, `category_commission`, `product_commission`, `franchise_commission`, `email`, `phone`, `country`, `time_zone`, `time_format`, `currency_symbol`, `business_unit`, `id_prefix`, `address`, `city`, `state`, `zip`, `footer_text`, `tax_amount`, `logo`, `fav_icon`, `opening_time`, `closing_time`, `opening_day`, `closing_day`, `mlm_plan_type`, `pending_user_all_page_access`, `e_sign`, `web_url`, `roi_percent`, `bfi_percent`) VALUES
(1, 'Moneygenerator', 0, 0, 0, 'info@moneygenerator.cloud', 1010101010, 'India', 'Asia/Kolkata', 'h:i:s', '$', 'BP', 'MG', 'lko', 'Lucknow', 'Uttar Pradesh', 226301, 'Moneygenerator', '980', 'LOGO_1762175955.png', 'FAV_1762175968.png', 'BP', '8797', '90', '908', 'binary', 'active', 'E_Sign_1762031015.png', 'www.moneygenerator.io', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `carry_forward`
--

CREATE TABLE `carry_forward` (
  `id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) DEFAULT NULL,
  `left_carry` float NOT NULL DEFAULT 0,
  `right_carry` float NOT NULL DEFAULT 0,
  `left_business` int(11) NOT NULL DEFAULT 0,
  `right_business` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carry_forward`
--

INSERT INTO `carry_forward` (`id`, `type`, `user_id`, `package_id`, `left_carry`, `right_carry`, `left_business`, `right_business`, `created_at`, `updated_at`) VALUES
(1, 'team_matching', 2, 1, 550, 250, 600, 300, '2025-11-07 04:05:44', '2025-11-08 12:15:16'),
(2, 'team_matching', 3, 1, 500, 50, 500, 50, '2025-11-07 09:03:28', '2025-11-08 12:15:16'),
(3, 'team_matching', 5, 1, 350, 0, 400, 50, '2025-11-07 09:10:33', '2025-11-08 11:51:22'),
(4, 'team_matching', 6, 1, 350, 0, 350, 0, '2025-11-07 09:18:04', '2025-11-08 11:51:22'),
(5, 'team_matching', 8, 1, 300, 0, 300, 0, '2025-11-07 09:21:15', '2025-11-08 11:51:22'),
(6, 'team_matching', 9, 1, 250, 0, 250, 0, '2025-11-07 09:26:13', '2025-11-08 11:51:22'),
(7, 'team_matching', 10, 1, 200, 0, 200, 0, '2025-11-07 09:29:39', '2025-11-08 11:51:22'),
(8, 'team_matching', 11, 1, 150, 0, 150, 0, '2025-11-07 09:52:05', '2025-11-08 11:51:22'),
(9, 'team_matching', 12, 1, 100, 0, 100, 0, '2025-11-07 09:56:07', '2025-11-08 11:51:22'),
(10, 'team_matching', 4, 1, 0, 250, 0, 250, '2025-11-07 13:06:07', '2025-11-07 14:30:42'),
(11, 'team_matching', 14, 1, 0, 200, 0, 200, '2025-11-07 13:10:20', '2025-11-07 14:30:42'),
(12, 'team_matching', 15, 1, 0, 150, 0, 150, '2025-11-07 13:58:08', '2025-11-07 14:30:42'),
(13, 'team_matching', 16, 1, 0, 100, 0, 100, '2025-11-07 14:25:29', '2025-11-07 14:30:42'),
(14, 'team_matching', 17, 1, 0, 50, 0, 50, '2025-11-07 14:30:42', '2025-11-07 09:00:42'),
(15, 'team_matching', 13, 1, 50, 0, 50, 0, '2025-11-08 11:51:22', '2025-11-08 06:21:22');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city`, `state_id`) VALUES
(1, 'North and Middle Andaman', 32),
(2, 'South Andaman', 32),
(3, 'Nicobar', 32),
(4, 'Adilabad', 1),
(5, 'Anantapur', 1),
(6, 'Chittoor', 1),
(7, 'East Godavari', 1),
(8, 'Guntur', 1),
(9, 'Hyderabad', 1),
(10, 'Kadapa', 1),
(11, 'Karimnagar', 1),
(12, 'Khammam', 1),
(13, 'Krishna', 1),
(14, 'Kurnool', 1),
(15, 'Mahbubnagar', 1),
(16, 'Medak', 1),
(17, 'Nalgonda', 1),
(18, 'Nellore', 1),
(19, 'Nizamabad', 1),
(20, 'Prakasam', 1),
(21, 'Rangareddi', 1),
(22, 'Srikakulam', 1),
(23, 'Vishakhapatnam', 1),
(24, 'Vizianagaram', 1),
(25, 'Warangal', 1),
(26, 'West Godavari', 1),
(27, 'Anjaw', 3),
(28, 'Changlang', 3),
(29, 'East Kameng', 3),
(30, 'Lohit', 3),
(31, 'Lower Subansiri', 3),
(32, 'Papum Pare', 3),
(33, 'Tirap', 3),
(34, 'Dibang Valley', 3),
(35, 'Upper Subansiri', 3),
(36, 'West Kameng', 3),
(37, 'Barpeta', 2),
(38, 'Bongaigaon', 2),
(39, 'Cachar', 2),
(40, 'Darrang', 2),
(41, 'Dhemaji', 2),
(42, 'Dhubri', 2),
(43, 'Dibrugarh', 2),
(44, 'Goalpara', 2),
(45, 'Golaghat', 2),
(46, 'Hailakandi', 2),
(47, 'Jorhat', 2),
(48, 'Karbi Anglong', 2),
(49, 'Karimganj', 2),
(50, 'Kokrajhar', 2),
(51, 'Lakhimpur', 2),
(52, 'Marigaon', 2),
(53, 'Nagaon', 2),
(54, 'Nalbari', 2),
(55, 'North Cachar Hills', 2),
(56, 'Sibsagar', 2),
(57, 'Sonitpur', 2),
(58, 'Tinsukia', 2),
(59, 'Araria', 4),
(60, 'Aurangabad', 4),
(61, 'Banka', 4),
(62, 'Begusarai', 4),
(63, 'Bhagalpur', 4),
(64, 'Bhojpur', 4),
(65, 'Buxar', 4),
(66, 'Darbhanga', 4),
(67, 'Purba Champaran', 4),
(68, 'Gaya', 4),
(69, 'Gopalganj', 4),
(70, 'Jamui', 4),
(71, 'Jehanabad', 4),
(72, 'Khagaria', 4),
(73, 'Kishanganj', 4),
(74, 'Kaimur', 4),
(75, 'Katihar', 4),
(76, 'Lakhisarai', 4),
(77, 'Madhubani', 4),
(78, 'Munger', 4),
(79, 'Madhepura', 4),
(80, 'Muzaffarpur', 4),
(81, 'Nalanda', 4),
(82, 'Nawada', 4),
(83, 'Patna', 4),
(84, 'Purnia', 4),
(85, 'Rohtas', 4),
(86, 'Saharsa', 4),
(87, 'Samastipur', 4),
(88, 'Sheohar', 4),
(89, 'Sheikhpura', 4),
(90, 'Saran', 4),
(91, 'Sitamarhi', 4),
(92, 'Supaul', 4),
(93, 'Siwan', 4),
(94, 'Vaishali', 4),
(95, 'Pashchim Champaran', 4),
(96, 'Bastar', 36),
(97, 'Bilaspur', 36),
(98, 'Dantewada', 36),
(99, 'Dhamtari', 36),
(100, 'Durg', 36),
(101, 'Jashpur', 36),
(102, 'Janjgir-Champa', 36),
(103, 'Korba', 36),
(104, 'Koriya', 36),
(105, 'Kanker', 36),
(106, 'Kawardha', 36),
(107, 'Mahasamund', 36),
(108, 'Raigarh', 36),
(109, 'Rajnandgaon', 36),
(110, 'Raipur', 36),
(111, 'Surguja', 36),
(112, 'Diu', 29),
(113, 'Daman', 29),
(114, 'Central Delhi', 25),
(115, 'East Delhi', 25),
(116, 'New Delhi', 25),
(117, 'North Delhi', 25),
(118, 'North East Delhi', 25),
(119, 'North West Delhi', 25),
(120, 'South Delhi', 25),
(121, 'South West Delhi', 25),
(122, 'West Delhi', 25),
(123, 'North Goa', 26),
(124, 'South Goa', 26),
(125, 'Ahmedabad', 5),
(126, 'Amreli District', 5),
(127, 'Anand', 5),
(128, 'Banaskantha', 5),
(129, 'Bharuch', 5),
(130, 'Bhavnagar', 5),
(131, 'Dahod', 5),
(132, 'The Dangs', 5),
(133, 'Gandhinagar', 5),
(134, 'Jamnagar', 5),
(135, 'Junagadh', 5),
(136, 'Kutch', 5),
(137, 'Kheda', 5),
(138, 'Mehsana', 5),
(139, 'Narmada', 5),
(140, 'Navsari', 5),
(141, 'Patan', 5),
(142, 'Panchmahal', 5),
(143, 'Porbandar', 5),
(144, 'Rajkot', 5),
(145, 'Sabarkantha', 5),
(146, 'Surendranagar', 5),
(147, 'Surat', 5),
(148, 'Vadodara', 5),
(149, 'Valsad', 5),
(150, 'Ambala', 6),
(151, 'Bhiwani', 6),
(152, 'Faridabad', 6),
(153, 'Fatehabad', 6),
(154, 'Gurgaon', 6),
(155, 'Hissar', 6),
(156, 'Jhajjar', 6),
(157, 'Jind', 6),
(158, 'Karnal', 6),
(159, 'Kaithal', 6),
(160, 'Kurukshetra', 6),
(161, 'Mahendragarh', 6),
(162, 'Mewat', 6),
(163, 'Panchkula', 6),
(164, 'Panipat', 6),
(165, 'Rewari', 6),
(166, 'Rohtak', 6),
(167, 'Sirsa', 6),
(168, 'Sonepat', 6),
(169, 'Yamuna Nagar', 6),
(170, 'Palwal', 6),
(171, 'Bilaspur', 7),
(172, 'Chamba', 7),
(173, 'Hamirpur', 7),
(174, 'Kangra', 7),
(175, 'Kinnaur', 7),
(176, 'Kulu', 7),
(177, 'Lahaul and Spiti', 7),
(178, 'Mandi', 7),
(179, 'Shimla', 7),
(180, 'Sirmaur', 7),
(181, 'Solan', 7),
(182, 'Una', 7),
(183, 'Anantnag', 8),
(184, 'Badgam', 8),
(185, 'Bandipore', 8),
(186, 'Baramula', 8),
(187, 'Doda', 8),
(188, 'Jammu', 8),
(189, 'Kargil', 8),
(190, 'Kathua', 8),
(191, 'Kupwara', 8),
(192, 'Leh', 8),
(193, 'Poonch', 8),
(194, 'Pulwama', 8),
(195, 'Rajauri', 8),
(196, 'Srinagar', 8),
(197, 'Samba', 8),
(198, 'Udhampur', 8),
(199, 'Bokaro', 34),
(200, 'Chatra', 34),
(201, 'Deoghar', 34),
(202, 'Dhanbad', 34),
(203, 'Dumka', 34),
(204, 'Purba Singhbhum', 34),
(205, 'Garhwa', 34),
(206, 'Giridih', 34),
(207, 'Godda', 34),
(208, 'Gumla', 34),
(209, 'Hazaribagh', 34),
(210, 'Koderma', 34),
(211, 'Lohardaga', 34),
(212, 'Pakur', 34),
(213, 'Palamu', 34),
(214, 'Ranchi', 34),
(215, 'Sahibganj', 34),
(216, 'Seraikela and Kharsawan', 34),
(217, 'Pashchim Singhbhum', 34),
(218, 'Ramgarh', 34),
(219, 'Bidar', 9),
(220, 'Belgaum', 9),
(221, 'Bijapur', 9),
(222, 'Bagalkot', 9),
(223, 'Bellary', 9),
(224, 'Bangalore Rural District', 9),
(225, 'Bangalore Urban District', 9),
(226, 'Chamarajnagar', 9),
(227, 'Chikmagalur', 9),
(228, 'Chitradurga', 9),
(229, 'Davanagere', 9),
(230, 'Dharwad', 9),
(231, 'Dakshina Kannada', 9),
(232, 'Gadag', 9),
(233, 'Gulbarga', 9),
(234, 'Hassan', 9),
(235, 'Haveri District', 9),
(236, 'Kodagu', 9),
(237, 'Kolar', 9),
(238, 'Koppal', 9),
(239, 'Mandya', 9),
(240, 'Mysore', 9),
(241, 'Raichur', 9),
(242, 'Shimoga', 9),
(243, 'Tumkur', 9),
(244, 'Udupi', 9),
(245, 'Uttara Kannada', 9),
(246, 'Ramanagara', 9),
(247, 'Chikballapur', 9),
(248, 'Yadagiri', 9),
(249, 'Alappuzha', 10),
(250, 'Ernakulam', 10),
(251, 'Idukki', 10),
(252, 'Kollam', 10),
(253, 'Kannur', 10),
(254, 'Kasaragod', 10),
(255, 'Kottayam', 10),
(256, 'Kozhikode', 10),
(257, 'Malappuram', 10),
(258, 'Palakkad', 10),
(259, 'Pathanamthitta', 10),
(260, 'Thrissur', 10),
(261, 'Thiruvananthapuram', 10),
(262, 'Wayanad', 10),
(263, 'Alirajpur', 11),
(264, 'Anuppur', 11),
(265, 'Ashok Nagar', 11),
(266, 'Balaghat', 11),
(267, 'Barwani', 11),
(268, 'Betul', 11),
(269, 'Bhind', 11),
(270, 'Bhopal', 11),
(271, 'Burhanpur', 11),
(272, 'Chhatarpur', 11),
(273, 'Chhindwara', 11),
(274, 'Damoh', 11),
(275, 'Datia', 11),
(276, 'Dewas', 11),
(277, 'Dhar', 11),
(278, 'Dindori', 11),
(279, 'Guna', 11),
(280, 'Gwalior', 11),
(281, 'Harda', 11),
(282, 'Hoshangabad', 11),
(283, 'Indore', 11),
(284, 'Jabalpur', 11),
(285, 'Jhabua', 11),
(286, 'Katni', 11),
(287, 'Khandwa', 11),
(288, 'Khargone', 11),
(289, 'Mandla', 11),
(290, 'Mandsaur', 11),
(291, 'Morena', 11),
(292, 'Narsinghpur', 11),
(293, 'Neemuch', 11),
(294, 'Panna', 11),
(295, 'Rewa', 11),
(296, 'Rajgarh', 11),
(297, 'Ratlam', 11),
(298, 'Raisen', 11),
(299, 'Sagar', 11),
(300, 'Satna', 11),
(301, 'Sehore', 11),
(302, 'Seoni', 11),
(303, 'Shahdol', 11),
(304, 'Shajapur', 11),
(305, 'Sheopur', 11),
(306, 'Shivpuri', 11),
(307, 'Sidhi', 11),
(308, 'Singrauli', 11),
(309, 'Tikamgarh', 11),
(310, 'Ujjain', 11),
(311, 'Umaria', 11),
(312, 'Vidisha', 11),
(313, 'Ahmednagar', 12),
(314, 'Akola', 12),
(315, 'Amrawati', 12),
(316, 'Aurangabad', 12),
(317, 'Bhandara', 12),
(318, 'Beed', 12),
(319, 'Buldhana', 12),
(320, 'Chandrapur', 12),
(321, 'Dhule', 12),
(322, 'Gadchiroli', 12),
(323, 'Gondiya', 12),
(324, 'Hingoli', 12),
(325, 'Jalgaon', 12),
(326, 'Jalna', 12),
(327, 'Kolhapur', 12),
(328, 'Latur', 12),
(329, 'Mumbai City', 12),
(330, 'Mumbai suburban', 12),
(331, 'Nandurbar', 12),
(332, 'Nanded', 12),
(333, 'Nagpur', 12),
(334, 'Nashik', 12),
(335, 'Osmanabad', 12),
(336, 'Parbhani', 12),
(337, 'Pune', 12),
(338, 'Raigad', 12),
(339, 'Ratnagiri', 12),
(340, 'Sindhudurg', 12),
(341, 'Sangli', 12),
(342, 'Solapur', 12),
(343, 'Satara', 12),
(344, 'Thane', 12),
(345, 'Wardha', 12),
(346, 'Washim', 12),
(347, 'Yavatmal', 12),
(348, 'Bishnupur', 13),
(349, 'Churachandpur', 13),
(350, 'Chandel', 13),
(351, 'Imphal East', 13),
(352, 'Senapati', 13),
(353, 'Tamenglong', 13),
(354, 'Thoubal', 13),
(355, 'Ukhrul', 13),
(356, 'Imphal West', 13),
(357, 'East Garo Hills', 14),
(358, 'East Khasi Hills', 14),
(359, 'Jaintia Hills', 14),
(360, 'Ri-Bhoi', 14),
(361, 'South Garo Hills', 14),
(362, 'West Garo Hills', 14),
(363, 'West Khasi Hills', 14),
(364, 'Aizawl', 15),
(365, 'Champhai', 15),
(366, 'Kolasib', 15),
(367, 'Lawngtlai', 15),
(368, 'Lunglei', 15),
(369, 'Mamit', 15),
(370, 'Saiha', 15),
(371, 'Serchhip', 15),
(372, 'Dimapur', 16),
(373, 'Kohima', 16),
(374, 'Mokokchung', 16),
(375, 'Mon', 16),
(376, 'Phek', 16),
(377, 'Tuensang', 16),
(378, 'Wokha', 16),
(379, 'Zunheboto', 16),
(380, 'Angul', 17),
(381, 'Boudh', 17),
(382, 'Bhadrak', 17),
(383, 'Bolangir', 17),
(384, 'Bargarh', 17),
(385, 'Baleswar', 17),
(386, 'Cuttack', 17),
(387, 'Debagarh', 17),
(388, 'Dhenkanal', 17),
(389, 'Ganjam', 17),
(390, 'Gajapati', 17),
(391, 'Jharsuguda', 17),
(392, 'Jajapur', 17),
(393, 'Jagatsinghpur', 17),
(394, 'Khordha', 17),
(395, 'Kendujhar', 17),
(396, 'Kalahandi', 17),
(397, 'Kandhamal', 17),
(398, 'Koraput', 17),
(399, 'Kendrapara', 17),
(400, 'Malkangiri', 17),
(401, 'Mayurbhanj', 17),
(402, 'Nabarangpur', 17),
(403, 'Nuapada', 17),
(404, 'Nayagarh', 17),
(405, 'Puri', 17),
(406, 'Rayagada', 17),
(407, 'Sambalpur', 17),
(408, 'Subarnapur', 17),
(409, 'Sundargarh', 17),
(410, 'Karaikal', 27),
(411, 'Mahe', 27),
(412, 'Puducherry', 27),
(413, 'Yanam', 27),
(414, 'Amritsar', 18),
(415, 'Bathinda', 18),
(416, 'Firozpur', 18),
(417, 'Faridkot', 18),
(418, 'Fatehgarh Sahib', 18),
(419, 'Gurdaspur', 18),
(420, 'Hoshiarpur', 18),
(421, 'Jalandhar', 18),
(422, 'Kapurthala', 18),
(423, 'Ludhiana', 18),
(424, 'Mansa', 18),
(425, 'Moga', 18),
(426, 'Mukatsar', 18),
(427, 'Nawan Shehar', 18),
(428, 'Patiala', 18),
(429, 'Rupnagar', 18),
(430, 'Sangrur', 18),
(431, 'Ajmer', 19),
(432, 'Alwar', 19),
(433, 'Bikaner', 19),
(434, 'Barmer', 19),
(435, 'Banswara', 19),
(436, 'Bharatpur', 19),
(437, 'Baran', 19),
(438, 'Bundi', 19),
(439, 'Bhilwara', 19),
(440, 'Churu', 19),
(441, 'Chittorgarh', 19),
(442, 'Dausa', 19),
(443, 'Dholpur', 19),
(444, 'Dungapur', 19),
(445, 'Ganganagar', 19),
(446, 'Hanumangarh', 19),
(447, 'Juhnjhunun', 19),
(448, 'Jalore', 19),
(449, 'Jodhpur', 19),
(450, 'Jaipur', 19),
(451, 'Jaisalmer', 19),
(452, 'Jhalawar', 19),
(453, 'Karauli', 19),
(454, 'Kota', 19),
(455, 'Nagaur', 19),
(456, 'Pali', 19),
(457, 'Pratapgarh', 19),
(458, 'Rajsamand', 19),
(459, 'Sikar', 19),
(460, 'Sawai Madhopur', 19),
(461, 'Sirohi', 19),
(462, 'Tonk', 19),
(463, 'Udaipur', 19),
(464, 'East Sikkim', 20),
(465, 'North Sikkim', 20),
(466, 'South Sikkim', 20),
(467, 'West Sikkim', 20),
(468, 'Ariyalur', 21),
(469, 'Chennai', 21),
(470, 'Coimbatore', 21),
(471, 'Cuddalore', 21),
(472, 'Dharmapuri', 21),
(473, 'Dindigul', 21),
(474, 'Erode', 21),
(475, 'Kanchipuram', 21),
(476, 'Kanyakumari', 21),
(477, 'Karur', 21),
(478, 'Madurai', 21),
(479, 'Nagapattinam', 21),
(480, 'The Nilgiris', 21),
(481, 'Namakkal', 21),
(482, 'Perambalur', 21),
(483, 'Pudukkottai', 21),
(484, 'Ramanathapuram', 21),
(485, 'Salem', 21),
(486, 'Sivagangai', 21),
(487, 'Tiruppur', 21),
(488, 'Tiruchirappalli', 21),
(489, 'Theni', 21),
(490, 'Tirunelveli', 21),
(491, 'Thanjavur', 21),
(492, 'Thoothukudi', 21),
(493, 'Thiruvallur', 21),
(494, 'Thiruvarur', 21),
(495, 'Tiruvannamalai', 21),
(496, 'Vellore', 21),
(497, 'Villupuram', 21),
(498, 'Dhalai', 22),
(499, 'North Tripura', 22),
(500, 'South Tripura', 22),
(501, 'West Tripura', 22),
(502, 'Almora', 33),
(503, 'Bageshwar', 33),
(504, 'Chamoli', 33),
(505, 'Champawat', 33),
(506, 'Dehradun', 33),
(507, 'Haridwar', 33),
(508, 'Nainital', 33),
(509, 'Pauri Garhwal', 33),
(510, 'Pithoragharh', 33),
(511, 'Rudraprayag', 33),
(512, 'Tehri Garhwal', 33),
(513, 'Udham Singh Nagar', 33),
(514, 'Uttarkashi', 33),
(515, 'Agra', 23),
(516, 'Allahabad', 23),
(517, 'Aligarh', 23),
(518, 'Ambedkar Nagar', 23),
(519, 'Auraiya', 23),
(520, 'Azamgarh', 23),
(521, 'Barabanki', 23),
(522, 'Badaun', 23),
(523, 'Bagpat', 23),
(524, 'Bahraich', 23),
(525, 'Bijnor', 23),
(526, 'Ballia', 23),
(527, 'Banda', 23),
(528, 'Balrampur', 23),
(529, 'Bareilly', 23),
(530, 'Basti', 23),
(531, 'Bulandshahr', 23),
(532, 'Chandauli', 23),
(533, 'Chitrakoot', 23),
(534, 'Deoria', 23),
(535, 'Etah', 23),
(536, 'Kanshiram Nagar', 23),
(537, 'Etawah', 23),
(538, 'Firozabad', 23),
(539, 'Farrukhabad', 23),
(540, 'Fatehpur', 23),
(541, 'Faizabad', 23),
(542, 'Gautam Buddha Nagar', 23),
(543, 'Gonda', 23),
(544, 'Ghazipur', 23),
(545, 'Gorkakhpur', 23),
(546, 'Ghaziabad', 23),
(547, 'Hamirpur', 23),
(548, 'Hardoi', 23),
(549, 'Mahamaya Nagar', 23),
(550, 'Jhansi', 23),
(551, 'Jalaun', 23),
(552, 'Jyotiba Phule Nagar', 23),
(553, 'Jaunpur District', 23),
(554, 'Kanpur Dehat', 23),
(555, 'Kannauj', 23),
(556, 'Kanpur Nagar', 23),
(557, 'Kaushambi', 23),
(558, 'Kushinagar', 23),
(559, 'Lalitpur', 23),
(560, 'Lakhimpur Kheri', 23),
(561, 'Lucknow', 23),
(562, 'Mau', 23),
(563, 'Meerut', 23),
(564, 'Maharajganj', 23),
(565, 'Mahoba', 23),
(566, 'Mirzapur', 23),
(567, 'Moradabad', 23),
(568, 'Mainpuri', 23),
(569, 'Mathura', 23),
(570, 'Muzaffarnagar', 23),
(571, 'Pilibhit', 23),
(572, 'Pratapgarh', 23),
(573, 'Rampur', 23),
(574, 'Rae Bareli', 23),
(575, 'Saharanpur', 23),
(576, 'Sitapur', 23),
(577, 'Shahjahanpur', 23),
(578, 'Sant Kabir Nagar', 23),
(579, 'Siddharthnagar', 23),
(580, 'Sonbhadra', 23),
(581, 'Sant Ravidas Nagar', 23),
(582, 'Sultanpur', 23),
(583, 'Shravasti', 23),
(584, 'Unnao', 23),
(585, 'Varanasi', 23),
(586, 'Birbhum', 24),
(587, 'Bankura', 24),
(588, 'Bardhaman', 24),
(589, 'Darjeeling', 24),
(590, 'Dakshin Dinajpur', 24),
(591, 'Hooghly', 24),
(592, 'Howrah', 24),
(593, 'Jalpaiguri', 24),
(594, 'Cooch Behar', 24),
(595, 'Kolkata', 24),
(596, 'Malda', 24),
(597, 'Midnapore', 24),
(598, 'Murshidabad', 24),
(599, 'Nadia', 24),
(600, 'North 24 Parganas', 24),
(601, 'South 24 Parganas', 24),
(602, 'Purulia', 24),
(603, 'Uttar Dinajpur', 24),
(1, 'North and Middle Andaman', 32),
(2, 'South Andaman', 32),
(3, 'Nicobar', 32),
(4, 'Adilabad', 1),
(5, 'Anantapur', 1),
(6, 'Chittoor', 1),
(7, 'East Godavari', 1),
(8, 'Guntur', 1),
(9, 'Hyderabad', 1),
(10, 'Kadapa', 1),
(11, 'Karimnagar', 1),
(12, 'Khammam', 1),
(13, 'Krishna', 1),
(14, 'Kurnool', 1),
(15, 'Mahbubnagar', 1),
(16, 'Medak', 1),
(17, 'Nalgonda', 1),
(18, 'Nellore', 1),
(19, 'Nizamabad', 1),
(20, 'Prakasam', 1),
(21, 'Rangareddi', 1),
(22, 'Srikakulam', 1),
(23, 'Vishakhapatnam', 1),
(24, 'Vizianagaram', 1),
(25, 'Warangal', 1),
(26, 'West Godavari', 1),
(27, 'Anjaw', 3),
(28, 'Changlang', 3),
(29, 'East Kameng', 3),
(30, 'Lohit', 3),
(31, 'Lower Subansiri', 3),
(32, 'Papum Pare', 3),
(33, 'Tirap', 3),
(34, 'Dibang Valley', 3),
(35, 'Upper Subansiri', 3),
(36, 'West Kameng', 3),
(37, 'Barpeta', 2),
(38, 'Bongaigaon', 2),
(39, 'Cachar', 2),
(40, 'Darrang', 2),
(41, 'Dhemaji', 2),
(42, 'Dhubri', 2),
(43, 'Dibrugarh', 2),
(44, 'Goalpara', 2),
(45, 'Golaghat', 2),
(46, 'Hailakandi', 2),
(47, 'Jorhat', 2),
(48, 'Karbi Anglong', 2),
(49, 'Karimganj', 2),
(50, 'Kokrajhar', 2),
(51, 'Lakhimpur', 2),
(52, 'Marigaon', 2),
(53, 'Nagaon', 2),
(54, 'Nalbari', 2),
(55, 'North Cachar Hills', 2),
(56, 'Sibsagar', 2),
(57, 'Sonitpur', 2),
(58, 'Tinsukia', 2),
(59, 'Araria', 4),
(60, 'Aurangabad', 4),
(61, 'Banka', 4),
(62, 'Begusarai', 4),
(63, 'Bhagalpur', 4),
(64, 'Bhojpur', 4),
(65, 'Buxar', 4),
(66, 'Darbhanga', 4),
(67, 'Purba Champaran', 4),
(68, 'Gaya', 4),
(69, 'Gopalganj', 4),
(70, 'Jamui', 4),
(71, 'Jehanabad', 4),
(72, 'Khagaria', 4),
(73, 'Kishanganj', 4),
(74, 'Kaimur', 4),
(75, 'Katihar', 4),
(76, 'Lakhisarai', 4),
(77, 'Madhubani', 4),
(78, 'Munger', 4),
(79, 'Madhepura', 4),
(80, 'Muzaffarpur', 4),
(81, 'Nalanda', 4),
(82, 'Nawada', 4),
(83, 'Patna', 4),
(84, 'Purnia', 4),
(85, 'Rohtas', 4),
(86, 'Saharsa', 4),
(87, 'Samastipur', 4),
(88, 'Sheohar', 4),
(89, 'Sheikhpura', 4),
(90, 'Saran', 4),
(91, 'Sitamarhi', 4),
(92, 'Supaul', 4),
(93, 'Siwan', 4),
(94, 'Vaishali', 4),
(95, 'Pashchim Champaran', 4),
(96, 'Bastar', 36),
(97, 'Bilaspur', 36),
(98, 'Dantewada', 36),
(99, 'Dhamtari', 36),
(100, 'Durg', 36),
(101, 'Jashpur', 36),
(102, 'Janjgir-Champa', 36),
(103, 'Korba', 36),
(104, 'Koriya', 36),
(105, 'Kanker', 36),
(106, 'Kawardha', 36),
(107, 'Mahasamund', 36),
(108, 'Raigarh', 36),
(109, 'Rajnandgaon', 36),
(110, 'Raipur', 36),
(111, 'Surguja', 36),
(112, 'Diu', 29),
(113, 'Daman', 29),
(114, 'Central Delhi', 25),
(115, 'East Delhi', 25),
(116, 'New Delhi', 25),
(117, 'North Delhi', 25),
(118, 'North East Delhi', 25),
(119, 'North West Delhi', 25),
(120, 'South Delhi', 25),
(121, 'South West Delhi', 25),
(122, 'West Delhi', 25),
(123, 'North Goa', 26),
(124, 'South Goa', 26),
(125, 'Ahmedabad', 5),
(126, 'Amreli District', 5),
(127, 'Anand', 5),
(128, 'Banaskantha', 5),
(129, 'Bharuch', 5),
(130, 'Bhavnagar', 5),
(131, 'Dahod', 5),
(132, 'The Dangs', 5),
(133, 'Gandhinagar', 5),
(134, 'Jamnagar', 5),
(135, 'Junagadh', 5),
(136, 'Kutch', 5),
(137, 'Kheda', 5),
(138, 'Mehsana', 5),
(139, 'Narmada', 5),
(140, 'Navsari', 5),
(141, 'Patan', 5),
(142, 'Panchmahal', 5),
(143, 'Porbandar', 5),
(144, 'Rajkot', 5),
(145, 'Sabarkantha', 5),
(146, 'Surendranagar', 5),
(147, 'Surat', 5),
(148, 'Vadodara', 5),
(149, 'Valsad', 5),
(150, 'Ambala', 6),
(151, 'Bhiwani', 6),
(152, 'Faridabad', 6),
(153, 'Fatehabad', 6),
(154, 'Gurgaon', 6),
(155, 'Hissar', 6),
(156, 'Jhajjar', 6),
(157, 'Jind', 6),
(158, 'Karnal', 6),
(159, 'Kaithal', 6),
(160, 'Kurukshetra', 6),
(161, 'Mahendragarh', 6),
(162, 'Mewat', 6),
(163, 'Panchkula', 6),
(164, 'Panipat', 6),
(165, 'Rewari', 6),
(166, 'Rohtak', 6),
(167, 'Sirsa', 6),
(168, 'Sonepat', 6),
(169, 'Yamuna Nagar', 6),
(170, 'Palwal', 6),
(171, 'Bilaspur', 7),
(172, 'Chamba', 7),
(173, 'Hamirpur', 7),
(174, 'Kangra', 7),
(175, 'Kinnaur', 7),
(176, 'Kulu', 7),
(177, 'Lahaul and Spiti', 7),
(178, 'Mandi', 7),
(179, 'Shimla', 7),
(180, 'Sirmaur', 7),
(181, 'Solan', 7),
(182, 'Una', 7),
(183, 'Anantnag', 8),
(184, 'Badgam', 8),
(185, 'Bandipore', 8),
(186, 'Baramula', 8),
(187, 'Doda', 8),
(188, 'Jammu', 8),
(189, 'Kargil', 8),
(190, 'Kathua', 8),
(191, 'Kupwara', 8),
(192, 'Leh', 8),
(193, 'Poonch', 8),
(194, 'Pulwama', 8),
(195, 'Rajauri', 8),
(196, 'Srinagar', 8),
(197, 'Samba', 8),
(198, 'Udhampur', 8),
(199, 'Bokaro', 34),
(200, 'Chatra', 34),
(201, 'Deoghar', 34),
(202, 'Dhanbad', 34),
(203, 'Dumka', 34),
(204, 'Purba Singhbhum', 34),
(205, 'Garhwa', 34),
(206, 'Giridih', 34),
(207, 'Godda', 34),
(208, 'Gumla', 34),
(209, 'Hazaribagh', 34),
(210, 'Koderma', 34),
(211, 'Lohardaga', 34),
(212, 'Pakur', 34),
(213, 'Palamu', 34),
(214, 'Ranchi', 34),
(215, 'Sahibganj', 34),
(216, 'Seraikela and Kharsawan', 34),
(217, 'Pashchim Singhbhum', 34),
(218, 'Ramgarh', 34),
(219, 'Bidar', 9),
(220, 'Belgaum', 9),
(221, 'Bijapur', 9),
(222, 'Bagalkot', 9),
(223, 'Bellary', 9),
(224, 'Bangalore Rural District', 9),
(225, 'Bangalore Urban District', 9),
(226, 'Chamarajnagar', 9),
(227, 'Chikmagalur', 9),
(228, 'Chitradurga', 9),
(229, 'Davanagere', 9),
(230, 'Dharwad', 9),
(231, 'Dakshina Kannada', 9),
(232, 'Gadag', 9),
(233, 'Gulbarga', 9),
(234, 'Hassan', 9),
(235, 'Haveri District', 9),
(236, 'Kodagu', 9),
(237, 'Kolar', 9),
(238, 'Koppal', 9),
(239, 'Mandya', 9),
(240, 'Mysore', 9),
(241, 'Raichur', 9),
(242, 'Shimoga', 9),
(243, 'Tumkur', 9),
(244, 'Udupi', 9),
(245, 'Uttara Kannada', 9),
(246, 'Ramanagara', 9),
(247, 'Chikballapur', 9),
(248, 'Yadagiri', 9),
(249, 'Alappuzha', 10),
(250, 'Ernakulam', 10),
(251, 'Idukki', 10),
(252, 'Kollam', 10),
(253, 'Kannur', 10),
(254, 'Kasaragod', 10),
(255, 'Kottayam', 10),
(256, 'Kozhikode', 10),
(257, 'Malappuram', 10),
(258, 'Palakkad', 10),
(259, 'Pathanamthitta', 10),
(260, 'Thrissur', 10),
(261, 'Thiruvananthapuram', 10),
(262, 'Wayanad', 10),
(263, 'Alirajpur', 11),
(264, 'Anuppur', 11),
(265, 'Ashok Nagar', 11),
(266, 'Balaghat', 11),
(267, 'Barwani', 11),
(268, 'Betul', 11),
(269, 'Bhind', 11),
(270, 'Bhopal', 11),
(271, 'Burhanpur', 11),
(272, 'Chhatarpur', 11),
(273, 'Chhindwara', 11),
(274, 'Damoh', 11),
(275, 'Datia', 11),
(276, 'Dewas', 11),
(277, 'Dhar', 11),
(278, 'Dindori', 11),
(279, 'Guna', 11),
(280, 'Gwalior', 11),
(281, 'Harda', 11),
(282, 'Hoshangabad', 11),
(283, 'Indore', 11),
(284, 'Jabalpur', 11),
(285, 'Jhabua', 11),
(286, 'Katni', 11),
(287, 'Khandwa', 11),
(288, 'Khargone', 11),
(289, 'Mandla', 11),
(290, 'Mandsaur', 11),
(291, 'Morena', 11),
(292, 'Narsinghpur', 11),
(293, 'Neemuch', 11),
(294, 'Panna', 11),
(295, 'Rewa', 11),
(296, 'Rajgarh', 11),
(297, 'Ratlam', 11),
(298, 'Raisen', 11),
(299, 'Sagar', 11),
(300, 'Satna', 11),
(301, 'Sehore', 11),
(302, 'Seoni', 11),
(303, 'Shahdol', 11),
(304, 'Shajapur', 11),
(305, 'Sheopur', 11),
(306, 'Shivpuri', 11),
(307, 'Sidhi', 11),
(308, 'Singrauli', 11),
(309, 'Tikamgarh', 11),
(310, 'Ujjain', 11),
(311, 'Umaria', 11),
(312, 'Vidisha', 11),
(313, 'Ahmednagar', 12),
(314, 'Akola', 12),
(315, 'Amrawati', 12),
(316, 'Aurangabad', 12),
(317, 'Bhandara', 12),
(318, 'Beed', 12),
(319, 'Buldhana', 12),
(320, 'Chandrapur', 12),
(321, 'Dhule', 12),
(322, 'Gadchiroli', 12),
(323, 'Gondiya', 12),
(324, 'Hingoli', 12),
(325, 'Jalgaon', 12),
(326, 'Jalna', 12),
(327, 'Kolhapur', 12),
(328, 'Latur', 12),
(329, 'Mumbai City', 12),
(330, 'Mumbai suburban', 12),
(331, 'Nandurbar', 12),
(332, 'Nanded', 12),
(333, 'Nagpur', 12),
(334, 'Nashik', 12),
(335, 'Osmanabad', 12),
(336, 'Parbhani', 12),
(337, 'Pune', 12),
(338, 'Raigad', 12),
(339, 'Ratnagiri', 12),
(340, 'Sindhudurg', 12),
(341, 'Sangli', 12),
(342, 'Solapur', 12),
(343, 'Satara', 12),
(344, 'Thane', 12),
(345, 'Wardha', 12),
(346, 'Washim', 12),
(347, 'Yavatmal', 12),
(348, 'Bishnupur', 13),
(349, 'Churachandpur', 13),
(350, 'Chandel', 13),
(351, 'Imphal East', 13),
(352, 'Senapati', 13),
(353, 'Tamenglong', 13),
(354, 'Thoubal', 13),
(355, 'Ukhrul', 13),
(356, 'Imphal West', 13),
(357, 'East Garo Hills', 14),
(358, 'East Khasi Hills', 14),
(359, 'Jaintia Hills', 14),
(360, 'Ri-Bhoi', 14),
(361, 'South Garo Hills', 14),
(362, 'West Garo Hills', 14),
(363, 'West Khasi Hills', 14),
(364, 'Aizawl', 15),
(365, 'Champhai', 15),
(366, 'Kolasib', 15),
(367, 'Lawngtlai', 15),
(368, 'Lunglei', 15),
(369, 'Mamit', 15),
(370, 'Saiha', 15),
(371, 'Serchhip', 15),
(372, 'Dimapur', 16),
(373, 'Kohima', 16),
(374, 'Mokokchung', 16),
(375, 'Mon', 16),
(376, 'Phek', 16),
(377, 'Tuensang', 16),
(378, 'Wokha', 16),
(379, 'Zunheboto', 16),
(380, 'Angul', 17),
(381, 'Boudh', 17),
(382, 'Bhadrak', 17),
(383, 'Bolangir', 17),
(384, 'Bargarh', 17),
(385, 'Baleswar', 17),
(386, 'Cuttack', 17),
(387, 'Debagarh', 17),
(388, 'Dhenkanal', 17),
(389, 'Ganjam', 17),
(390, 'Gajapati', 17),
(391, 'Jharsuguda', 17),
(392, 'Jajapur', 17),
(393, 'Jagatsinghpur', 17),
(394, 'Khordha', 17),
(395, 'Kendujhar', 17),
(396, 'Kalahandi', 17),
(397, 'Kandhamal', 17),
(398, 'Koraput', 17),
(399, 'Kendrapara', 17),
(400, 'Malkangiri', 17),
(401, 'Mayurbhanj', 17),
(402, 'Nabarangpur', 17),
(403, 'Nuapada', 17),
(404, 'Nayagarh', 17),
(405, 'Puri', 17),
(406, 'Rayagada', 17),
(407, 'Sambalpur', 17),
(408, 'Subarnapur', 17),
(409, 'Sundargarh', 17),
(410, 'Karaikal', 27),
(411, 'Mahe', 27),
(412, 'Puducherry', 27),
(413, 'Yanam', 27),
(414, 'Amritsar', 18),
(415, 'Bathinda', 18),
(416, 'Firozpur', 18),
(417, 'Faridkot', 18),
(418, 'Fatehgarh Sahib', 18),
(419, 'Gurdaspur', 18),
(420, 'Hoshiarpur', 18),
(421, 'Jalandhar', 18),
(422, 'Kapurthala', 18),
(423, 'Ludhiana', 18),
(424, 'Mansa', 18),
(425, 'Moga', 18),
(426, 'Mukatsar', 18),
(427, 'Nawan Shehar', 18),
(428, 'Patiala', 18),
(429, 'Rupnagar', 18),
(430, 'Sangrur', 18),
(431, 'Ajmer', 19),
(432, 'Alwar', 19),
(433, 'Bikaner', 19),
(434, 'Barmer', 19),
(435, 'Banswara', 19),
(436, 'Bharatpur', 19),
(437, 'Baran', 19),
(438, 'Bundi', 19),
(439, 'Bhilwara', 19),
(440, 'Churu', 19),
(441, 'Chittorgarh', 19),
(442, 'Dausa', 19),
(443, 'Dholpur', 19),
(444, 'Dungapur', 19),
(445, 'Ganganagar', 19),
(446, 'Hanumangarh', 19),
(447, 'Juhnjhunun', 19),
(448, 'Jalore', 19),
(449, 'Jodhpur', 19),
(450, 'Jaipur', 19),
(451, 'Jaisalmer', 19),
(452, 'Jhalawar', 19),
(453, 'Karauli', 19),
(454, 'Kota', 19),
(455, 'Nagaur', 19),
(456, 'Pali', 19),
(457, 'Pratapgarh', 19),
(458, 'Rajsamand', 19),
(459, 'Sikar', 19),
(460, 'Sawai Madhopur', 19),
(461, 'Sirohi', 19),
(462, 'Tonk', 19),
(463, 'Udaipur', 19),
(464, 'East Sikkim', 20),
(465, 'North Sikkim', 20),
(466, 'South Sikkim', 20),
(467, 'West Sikkim', 20),
(468, 'Ariyalur', 21),
(469, 'Chennai', 21),
(470, 'Coimbatore', 21),
(471, 'Cuddalore', 21),
(472, 'Dharmapuri', 21),
(473, 'Dindigul', 21),
(474, 'Erode', 21),
(475, 'Kanchipuram', 21),
(476, 'Kanyakumari', 21),
(477, 'Karur', 21),
(478, 'Madurai', 21),
(479, 'Nagapattinam', 21),
(480, 'The Nilgiris', 21),
(481, 'Namakkal', 21),
(482, 'Perambalur', 21),
(483, 'Pudukkottai', 21),
(484, 'Ramanathapuram', 21),
(485, 'Salem', 21),
(486, 'Sivagangai', 21),
(487, 'Tiruppur', 21),
(488, 'Tiruchirappalli', 21),
(489, 'Theni', 21),
(490, 'Tirunelveli', 21),
(491, 'Thanjavur', 21),
(492, 'Thoothukudi', 21),
(493, 'Thiruvallur', 21),
(494, 'Thiruvarur', 21),
(495, 'Tiruvannamalai', 21),
(496, 'Vellore', 21),
(497, 'Villupuram', 21),
(498, 'Dhalai', 22),
(499, 'North Tripura', 22),
(500, 'South Tripura', 22),
(501, 'West Tripura', 22),
(502, 'Almora', 33),
(503, 'Bageshwar', 33),
(504, 'Chamoli', 33),
(505, 'Champawat', 33),
(506, 'Dehradun', 33),
(507, 'Haridwar', 33),
(508, 'Nainital', 33),
(509, 'Pauri Garhwal', 33),
(510, 'Pithoragharh', 33),
(511, 'Rudraprayag', 33),
(512, 'Tehri Garhwal', 33),
(513, 'Udham Singh Nagar', 33),
(514, 'Uttarkashi', 33),
(515, 'Agra', 23),
(516, 'Allahabad', 23),
(517, 'Aligarh', 23),
(518, 'Ambedkar Nagar', 23),
(519, 'Auraiya', 23),
(520, 'Azamgarh', 23),
(521, 'Barabanki', 23),
(522, 'Badaun', 23),
(523, 'Bagpat', 23),
(524, 'Bahraich', 23),
(525, 'Bijnor', 23),
(526, 'Ballia', 23),
(527, 'Banda', 23),
(528, 'Balrampur', 23),
(529, 'Bareilly', 23),
(530, 'Basti', 23),
(531, 'Bulandshahr', 23),
(532, 'Chandauli', 23),
(533, 'Chitrakoot', 23),
(534, 'Deoria', 23),
(535, 'Etah', 23),
(536, 'Kanshiram Nagar', 23),
(537, 'Etawah', 23),
(538, 'Firozabad', 23),
(539, 'Farrukhabad', 23),
(540, 'Fatehpur', 23),
(541, 'Faizabad', 23),
(542, 'Gautam Buddha Nagar', 23),
(543, 'Gonda', 23),
(544, 'Ghazipur', 23),
(545, 'Gorkakhpur', 23),
(546, 'Ghaziabad', 23),
(547, 'Hamirpur', 23),
(548, 'Hardoi', 23),
(549, 'Mahamaya Nagar', 23),
(550, 'Jhansi', 23),
(551, 'Jalaun', 23),
(552, 'Jyotiba Phule Nagar', 23),
(553, 'Jaunpur District', 23),
(554, 'Kanpur Dehat', 23),
(555, 'Kannauj', 23),
(556, 'Kanpur Nagar', 23),
(557, 'Kaushambi', 23),
(558, 'Kushinagar', 23),
(559, 'Lalitpur', 23),
(560, 'Lakhimpur Kheri', 23),
(561, 'Lucknow', 23),
(562, 'Mau', 23),
(563, 'Meerut', 23),
(564, 'Maharajganj', 23),
(565, 'Mahoba', 23),
(566, 'Mirzapur', 23),
(567, 'Moradabad', 23),
(568, 'Mainpuri', 23),
(569, 'Mathura', 23),
(570, 'Muzaffarnagar', 23),
(571, 'Pilibhit', 23),
(572, 'Pratapgarh', 23),
(573, 'Rampur', 23),
(574, 'Rae Bareli', 23),
(575, 'Saharanpur', 23),
(576, 'Sitapur', 23),
(577, 'Shahjahanpur', 23),
(578, 'Sant Kabir Nagar', 23),
(579, 'Siddharthnagar', 23),
(580, 'Sonbhadra', 23),
(581, 'Sant Ravidas Nagar', 23),
(582, 'Sultanpur', 23),
(583, 'Shravasti', 23),
(584, 'Unnao', 23),
(585, 'Varanasi', 23),
(586, 'Birbhum', 24),
(587, 'Bankura', 24),
(588, 'Bardhaman', 24),
(589, 'Darjeeling', 24),
(590, 'Dakshin Dinajpur', 24),
(591, 'Hooghly', 24),
(592, 'Howrah', 24),
(593, 'Jalpaiguri', 24),
(594, 'Cooch Behar', 24),
(595, 'Kolkata', 24),
(596, 'Malda', 24),
(597, 'Midnapore', 24),
(598, 'Murshidabad', 24),
(599, 'Nadia', 24),
(600, 'North 24 Parganas', 24),
(601, 'South 24 Parganas', 24),
(602, 'Purulia', 24),
(603, 'Uttar Dinajpur', 24);

-- --------------------------------------------------------

--
-- Table structure for table `club_achiver_user`
--

CREATE TABLE `club_achiver_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level_no` int(11) NOT NULL,
  `rank_name` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `club_level`
--

CREATE TABLE `club_level` (
  `id` int(11) NOT NULL,
  `club_name` varchar(50) NOT NULL,
  `target_business` int(11) NOT NULL DEFAULT 0,
  `percent` int(11) NOT NULL DEFAULT 0,
  `power_leg_percent` int(11) NOT NULL DEFAULT 40,
  `week_leg_percent` int(11) NOT NULL DEFAULT 60,
  `time_duration` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CountryCodes`
--

CREATE TABLE `CountryCodes` (
  `name` varchar(44) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `dial_code` varchar(6) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `code` varchar(2) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `CountryCodes`
--

INSERT INTO `CountryCodes` (`name`, `dial_code`, `code`) VALUES
('Israel', '+972', 'IL'),
('Afghanistan', '+93', 'AF'),
('Albania', '+355', 'AL'),
('Algeria', '+213', 'DZ'),
('AmericanSamoa', '+1 684', 'AS'),
('Andorra', '+376', 'AD'),
('Angola', '+244', 'AO'),
('Anguilla', '+1 264', 'AI'),
('Antigua and Barbuda', '+1268', 'AG'),
('Argentina', '+54', 'AR'),
('Armenia', '+374', 'AM'),
('Aruba', '+297', 'AW'),
('Australia', '+61', 'AU'),
('Austria', '+43', 'AT'),
('Azerbaijan', '+994', 'AZ'),
('Bahamas', '+1 242', 'BS'),
('Bahrain', '+973', 'BH'),
('Bangladesh', '+880', 'BD'),
('Barbados', '+1 246', 'BB'),
('Belarus', '+375', 'BY'),
('Belgium', '+32', 'BE'),
('Belize', '+501', 'BZ'),
('Benin', '+229', 'BJ'),
('Bermuda', '+1 441', 'BM'),
('Bhutan', '+975', 'BT'),
('Bosnia and Herzegovina', '+387', 'BA'),
('Botswana', '+267', 'BW'),
('Brazil', '+55', 'BR'),
('British Indian Ocean Territory', '+246', 'IO'),
('Bulgaria', '+359', 'BG'),
('Burkina Faso', '+226', 'BF'),
('Burundi', '+257', 'BI'),
('Cambodia', '+855', 'KH'),
('Cameroon', '+237', 'CM'),
('Canada', '+1', 'CA'),
('Cape Verde', '+238', 'CV'),
('Cayman Islands', '+ 345', 'KY'),
('Central African Republic', '+236', 'CF'),
('Chad', '+235', 'TD'),
('Chile', '+56', 'CL'),
('China', '+86', 'CN'),
('Christmas Island', '+61', 'CX'),
('Colombia', '+57', 'CO'),
('Comoros', '+269', 'KM'),
('Congo', '+242', 'CG'),
('Cook Islands', '+682', 'CK'),
('Costa Rica', '+506', 'CR'),
('Croatia', '+385', 'HR'),
('Cuba', '+53', 'CU'),
('Cyprus', '+537', 'CY'),
('Czech Republic', '+420', 'CZ'),
('Denmark', '+45', 'DK'),
('Djibouti', '+253', 'DJ'),
('Dominica', '+1 767', 'DM'),
('Dominican Republic', '+1 849', 'DO'),
('Ecuador', '+593', 'EC'),
('Egypt', '+20', 'EG'),
('El Salvador', '+503', 'SV'),
('Equatorial Guinea', '+240', 'GQ'),
('Eritrea', '+291', 'ER'),
('Estonia', '+372', 'EE'),
('Ethiopia', '+251', 'ET'),
('Faroe Islands', '+298', 'FO'),
('Fiji', '+679', 'FJ'),
('Finland', '+358', 'FI'),
('France', '+33', 'FR'),
('French Guiana', '+594', 'GF'),
('French Polynesia', '+689', 'PF'),
('Gabon', '+241', 'GA'),
('Gambia', '+220', 'GM'),
('Georgia', '+995', 'GE'),
('Germany', '+49', 'DE'),
('Ghana', '+233', 'GH'),
('Gibraltar', '+350', 'GI'),
('Greece', '+30', 'GR'),
('Greenland', '+299', 'GL'),
('Grenada', '+1 473', 'GD'),
('Guadeloupe', '+590', 'GP'),
('Guam', '+1 671', 'GU'),
('Guatemala', '+502', 'GT'),
('Guinea', '+224', 'GN'),
('Guinea-Bissau', '+245', 'GW'),
('Guyana', '+595', 'GY'),
('Haiti', '+509', 'HT'),
('Honduras', '+504', 'HN'),
('Hungary', '+36', 'HU'),
('Iceland', '+354', 'IS'),
('India', '+91', 'IN'),
('Indonesia', '+62', 'ID'),
('Iraq', '+964', 'IQ'),
('Ireland', '+353', 'IE'),
('Israel', '+972', 'IL'),
('Italy', '+39', 'IT'),
('Jamaica', '+1 876', 'JM'),
('Japan', '+81', 'JP'),
('Jordan', '+962', 'JO'),
('Kazakhstan', '+7 7', 'KZ'),
('Kenya', '+254', 'KE'),
('Kiribati', '+686', 'KI'),
('Kuwait', '+965', 'KW'),
('Kyrgyzstan', '+996', 'KG'),
('Latvia', '+371', 'LV'),
('Lebanon', '+961', 'LB'),
('Lesotho', '+266', 'LS'),
('Liberia', '+231', 'LR'),
('Liechtenstein', '+423', 'LI'),
('Lithuania', '+370', 'LT'),
('Luxembourg', '+352', 'LU'),
('Madagascar', '+261', 'MG'),
('Malawi', '+265', 'MW'),
('Malaysia', '+60', 'MY'),
('Maldives', '+960', 'MV'),
('Mali', '+223', 'ML'),
('Malta', '+356', 'MT'),
('Marshall Islands', '+692', 'MH'),
('Martinique', '+596', 'MQ'),
('Mauritania', '+222', 'MR'),
('Mauritius', '+230', 'MU'),
('Mayotte', '+262', 'YT'),
('Mexico', '+52', 'MX'),
('Monaco', '+377', 'MC'),
('Mongolia', '+976', 'MN'),
('Montenegro', '+382', 'ME'),
('Montserrat', '+1664', 'MS'),
('Morocco', '+212', 'MA'),
('Myanmar', '+95', 'MM'),
('Namibia', '+264', 'NA'),
('Nauru', '+674', 'NR'),
('Nepal', '+977', 'NP'),
('Netherlands', '+31', 'NL'),
('Netherlands Antilles', '+599', 'AN'),
('New Caledonia', '+687', 'NC'),
('New Zealand', '+64', 'NZ'),
('Nicaragua', '+505', 'NI'),
('Niger', '+227', 'NE'),
('Nigeria', '+234', 'NG'),
('Niue', '+683', 'NU'),
('Norfolk Island', '+672', 'NF'),
('Northern Mariana Islands', '+1 670', 'MP'),
('Norway', '+47', 'NO'),
('Oman', '+968', 'OM'),
('Pakistan', '+92', 'PK'),
('Palau', '+680', 'PW'),
('Panama', '+507', 'PA'),
('Papua New Guinea', '+675', 'PG'),
('Paraguay', '+595', 'PY'),
('Peru', '+51', 'PE'),
('Philippines', '+63', 'PH'),
('Poland', '+48', 'PL'),
('Portugal', '+351', 'PT'),
('Puerto Rico', '+1 939', 'PR'),
('Qatar', '+974', 'QA'),
('Romania', '+40', 'RO'),
('Rwanda', '+250', 'RW'),
('Samoa', '+685', 'WS'),
('San Marino', '+378', 'SM'),
('Saudi Arabia', '+966', 'SA'),
('Senegal', '+221', 'SN'),
('Serbia', '+381', 'RS'),
('Seychelles', '+248', 'SC'),
('Sierra Leone', '+232', 'SL'),
('Singapore', '+65', 'SG'),
('Slovakia', '+421', 'SK'),
('Slovenia', '+386', 'SI'),
('Solomon Islands', '+677', 'SB'),
('South Africa', '+27', 'ZA'),
('South Georgia and the South Sandwich Islands', '+500', 'GS'),
('Spain', '+34', 'ES'),
('Sri Lanka', '+94', 'LK'),
('Sudan', '+249', 'SD'),
('Suriname', '+597', 'SR'),
('Swaziland', '+268', 'SZ'),
('Sweden', '+46', 'SE'),
('Switzerland', '+41', 'CH'),
('Tajikistan', '+992', 'TJ'),
('Thailand', '+66', 'TH'),
('Togo', '+228', 'TG'),
('Tokelau', '+690', 'TK'),
('Tonga', '+676', 'TO'),
('Trinidad and Tobago', '+1 868', 'TT'),
('Tunisia', '+216', 'TN'),
('Turkey', '+90', 'TR'),
('Turkmenistan', '+993', 'TM'),
('Turks and Caicos Islands', '+1 649', 'TC'),
('Tuvalu', '+688', 'TV'),
('Uganda', '+256', 'UG'),
('Ukraine', '+380', 'UA'),
('United Arab Emirates', '+971', 'AE'),
('United Kingdom', '+44', 'GB'),
('United States', '+1', 'US'),
('Uruguay', '+598', 'UY'),
('Uzbekistan', '+998', 'UZ'),
('Vanuatu', '+678', 'VU'),
('Wallis and Futuna', '+681', 'WF'),
('Yemen', '+967', 'YE'),
('Zambia', '+260', 'ZM'),
('Zimbabwe', '+263', 'ZW'),
('land Islands', NULL, 'AX'),
('Antarctica', NULL, 'AQ'),
('Bolivia, Plurinational State of', '+591', 'BO'),
('Brunei Darussalam', '+673', 'BN'),
('Cocos (Keeling) Islands', '+61', 'CC'),
('Congo, The Democratic Republic of the', '+243', 'CD'),
('Cote d\'Ivoire', '+225', 'CI'),
('Falkland Islands (Malvinas)', '+500', 'FK'),
('Guernsey', '+44', 'GG'),
('Holy See (Vatican City State)', '+379', 'VA'),
('Hong Kong', '+852', 'HK'),
('Iran, Islamic Republic of', '+98', 'IR'),
('Isle of Man', '+44', 'IM'),
('Jersey', '+44', 'JE'),
('Korea, Democratic People\'s Republic of', '+850', 'KP'),
('Korea, Republic of', '+82', 'KR'),
('Lao People\'s Democratic Republic', '+856', 'LA'),
('Libyan Arab Jamahiriya', '+218', 'LY'),
('Macao', '+853', 'MO'),
('Macedonia, The Former Yugoslav Republic of', '+389', 'MK'),
('Micronesia, Federated States of', '+691', 'FM'),
('Moldova, Republic of', '+373', 'MD'),
('Mozambique', '+258', 'MZ'),
('Palestinian Territory, Occupied', '+970', 'PS'),
('Pitcairn', '+872', 'PN'),
('Réunion', '+262', 'RE'),
('Russia', '+7', 'RU'),
('Saint Barthélemy', '+590', 'BL'),
('Saint Helena, Ascension and Tristan Da Cunha', '+290', 'SH'),
('Saint Kitts and Nevis', '+1 869', 'KN'),
('Saint Lucia', '+1 758', 'LC'),
('Saint Martin', '+590', 'MF'),
('Saint Pierre and Miquelon', '+508', 'PM'),
('Saint Vincent and the Grenadines', '+1 784', 'VC'),
('Sao Tome and Principe', '+239', 'ST'),
('Somalia', '+252', 'SO'),
('Svalbard and Jan Mayen', '+47', 'SJ'),
('Syrian Arab Republic', '+963', 'SY'),
('Taiwan, Province of China', '+886', 'TW'),
('Tanzania, United Republic of', '+255', 'TZ'),
('Timor-Leste', '+670', 'TL'),
('Venezuela, Bolivarian Republic of', '+58', 'VE'),
('Viet Nam', '+84', 'VN'),
('Virgin Islands, British', '+1 284', 'VG'),
('Virgin Islands, U.S.', '+1 340', 'VI');

-- --------------------------------------------------------

--
-- Table structure for table `crypto_transaction`
--

CREATE TABLE `crypto_transaction` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(256) DEFAULT NULL,
  `metadata` varchar(1000) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `withdrawal_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `crypto_type`
--

CREATE TABLE `crypto_type` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crypto_type`
--

INSERT INTO `crypto_type` (`id`, `name`, `image`, `address`, `created_at`) VALUES
(4, 'USDT BEP20', 'USDT_1747736678.jpg', '0x-------------------------', '2023-06-19 13:20:45');

-- --------------------------------------------------------

--
-- Table structure for table `dapp_settings`
--

CREATE TABLE `dapp_settings` (
  `id` int(10) NOT NULL,
  `setting_key` varchar(250) DEFAULT NULL,
  `setting_value` varchar(1000) DEFAULT NULL,
  `last_updated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dapp_settings`
--

INSERT INTO `dapp_settings` (`id`, `setting_key`, `setting_value`, `last_updated`) VALUES
(1, 'sender_address', '0xl---------------------------', '2025-02-06 12:23:55'),
(2, 'private_key', '0x-----------------------', '2025-02-06 12:23:55'),
(3, 'reciever_address', '0x--------------------', '2025-02-06 12:23:59');

-- --------------------------------------------------------

--
-- Table structure for table `direct_income`
--

CREATE TABLE `direct_income` (
  `id` int(250) NOT NULL,
  `income_type` varchar(250) NOT NULL,
  `fixed_amount` int(255) NOT NULL,
  `status` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `direct_income`
--

INSERT INTO `direct_income` (`id`, `income_type`, `fixed_amount`, `status`) VALUES
(1, 'flat', 0, '0');

-- --------------------------------------------------------

--
-- Table structure for table `email_theme`
--

CREATE TABLE `email_theme` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `contact` int(255) NOT NULL,
  `quote` varchar(255) NOT NULL,
  `header` varchar(255) NOT NULL,
  `footer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_theme`
--

INSERT INTO `email_theme` (`id`, `email`, `message`, `contact`, `quote`, `header`, `footer`) VALUES
(15, 'info@moneygenerator.io', 'We\'re here to help !', 0, '', 'Welcome to Moneygenerator', 'To talk with one of our email marketing experts,');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_transactions`
--

CREATE TABLE `failed_transactions` (
  `id` int(10) NOT NULL,
  `user_id` int(10) DEFAULT NULL COMMENT 'payer id',
  `error_json` varchar(5000) DEFAULT NULL,
  `failed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forget_image`
--

CREATE TABLE `forget_image` (
  `id` int(20) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forget_image`
--

INSERT INTO `forget_image` (`id`, `image`) VALUES
(1, 'https://panel.moneygenerator.io/public/assets/login_1762032641.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `franchise_product`
--

CREATE TABLE `franchise_product` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fund_request`
--

CREATE TABLE `fund_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` varchar(100) NOT NULL,
  `crypto_type` varchar(100) NOT NULL,
  `proof_of_payment` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fund_transfer_history`
--

CREATE TABLE `fund_transfer_history` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `description` varchar(200) DEFAULT NULL,
  `amount` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gift_request`
--

CREATE TABLE `gift_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `global_star_plan`
--

CREATE TABLE `global_star_plan` (
  `id` int(10) NOT NULL,
  `rank_name` varchar(200) NOT NULL,
  `helping_amount` decimal(10,6) NOT NULL COMMENT 'per_id helping amount\r\n',
  `sponser_income` decimal(10,8) NOT NULL,
  `level_income` decimal(10,8) NOT NULL COMMENT 'per_id / every id',
  `helping_times` varchar(100) NOT NULL,
  `total_helping_amount` int(10) NOT NULL,
  `upper_level_given_id` int(11) NOT NULL DEFAULT 0,
  `profit_amount` decimal(10,8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `idcard_setting`
--

CREATE TABLE `idcard_setting` (
  `id` int(200) NOT NULL,
  `theme` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `idcard_setting`
--

INSERT INTO `idcard_setting` (`id`, `theme`) VALUES
(123, '../public/assets/images/theme/8.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `id_card_themes`
--

CREATE TABLE `id_card_themes` (
  `id` int(10) NOT NULL,
  `image` varchar(200) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `id_card_themes`
--

INSERT INTO `id_card_themes` (`id`, `image`, `created_at`) VALUES
(1, 'idthemes/8NbWH4cu7xNrNLWsBKQvYt7GMPHsDQGVNA7Sxcty.jpg', '2024-07-29'),
(2, 'idthemes/GR7XVsBApJXpukJC5TnaKacaPJbtEqDxxiLBNVEk.png', '2024-07-29'),
(3, 'idthemes/BFvCL0Sdb4Z7mGNRdbQC2W9jxqtWWmgtIxSz7bVV.jpg', '2024-07-29');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `p_id` int(255) NOT NULL,
  `image` varchar(250) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income_history`
--

CREATE TABLE `income_history` (
  `id` int(11) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `level_no` int(11) DEFAULT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `total_achiver` int(11) NOT NULL DEFAULT 0,
  `total_collection` int(11) NOT NULL DEFAULT 0,
  `laps_amount` double NOT NULL,
  `invest_amount` int(11) NOT NULL DEFAULT 0,
  `roi_percent` float NOT NULL,
  `profit` decimal(10,8) NOT NULL DEFAULT 0.00000000,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `joined_user` int(11) DEFAULT NULL,
  `received_user` int(11) DEFAULT NULL,
  `help_sender_id` int(11) DEFAULT NULL,
  `matching_history_id` int(10) DEFAULT NULL,
  `income_self_id` int(10) NOT NULL DEFAULT 0,
  `roi_status` varchar(20) NOT NULL DEFAULT 'pending',
  `rank_id` int(10) DEFAULT NULL,
  `credit_debit` varchar(50) DEFAULT NULL,
  `discription` varchar(50) DEFAULT NULL,
  `total_months` int(10) DEFAULT NULL,
  `months_paid` int(11) DEFAULT NULL,
  `paid_status` varchar(150) NOT NULL DEFAULT 'pending',
  `withdrawal_status` varchar(30) NOT NULL DEFAULT 'pending',
  `user_package_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `last_business_history`
--

CREATE TABLE `last_business_history` (
  `id` int(10) NOT NULL,
  `last_business_amount` float DEFAULT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int(11) NOT NULL,
  `level_no` varchar(255) DEFAULT NULL,
  `percent` float NOT NULL,
  `direct` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_image`
--

CREATE TABLE `login_image` (
  `id` int(20) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_image`
--

INSERT INTO `login_image` (`id`, `image`) VALUES
(25, 'login_1722072652.gif'),
(26, 'login_1722072658.gif'),
(27, 'login_1722072666.gif'),
(28, 'login_1722072672.gif'),
(29, 'login_1722072682.gif'),
(31, 'login_1722072737.gif'),
(32, 'login_1722073513.jpg'),
(35, 'login_1722073679.webp'),
(36, 'login_1722074006.gif'),
(37, 'login_1722074011.gif'),
(38, 'login_1722074016.gif'),
(40, 'login_1722074214.gif'),
(41, 'login_1722074221.gif'),
(42, 'login_1722074232.jpg'),
(43, 'login_1722074452.gif'),
(44, 'login_1722238489.jpg'),
(45, 'login_1722240076.jpg'),
(46, 'login_1722665174.jpg'),
(47, 'login_1722665251.jpg'),
(48, 'login_1722665263.jpg'),
(49, 'login_1722665270.jpg'),
(50, 'login_1722665278.jpg'),
(51, 'login_1722665285.jpg'),
(52, 'login_1722666014.webp'),
(53, 'login_1722671293.jpg'),
(54, 'login_1723443983.jpg'),
(55, 'login_1723447956.jpg'),
(56, 'login_1738600899.webp'),
(57, 'login_1738603849.gif'),
(60, 'login_1738604780.webp'),
(61, 'login_1738605268.jpg'),
(62, 'login_1750515174.webp'),
(64, 'login_1762032350.jpg'),
(65, 'login_1762032641.jpg'),
(66, 'login_1762033557.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `login_theme`
--

CREATE TABLE `login_theme` (
  `id` int(20) NOT NULL,
  `image_id` int(20) NOT NULL,
  `image` varchar(200) NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `updated_at` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_theme`
--

INSERT INTO `login_theme` (`id`, `image_id`, `image`, `created_at`, `updated_at`) VALUES
(1, 65, 'https://panel.moneygenerator.io/public/assets/login_1762032641.jpg', '0000-00-00 00:00:00.000000', '0000-00-00 00:00:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `madeline_token`
--

CREATE TABLE `madeline_token` (
  `id` int(11) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `token_amount` varchar(150) NOT NULL,
  `activation_date` date NOT NULL,
  `created_at` datetime(6) NOT NULL,
  `updated_at` timestamp(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `madeline_token_release`
--

CREATE TABLE `madeline_token_release` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `token_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `percent_released` double DEFAULT 1,
  `release_month` char(7) NOT NULL,
  `token_released` double NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mail_config`
--

CREATE TABLE `mail_config` (
  `id` int(10) NOT NULL,
  `mailer_name` varchar(255) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `driver` varchar(255) DEFAULT NULL,
  `port` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `encryption` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mail_config`
--

INSERT INTO `mail_config` (`id`, `mailer_name`, `host`, `driver`, `port`, `username`, `email`, `encryption`, `password`) VALUES
(1, '7am mail', 'mail.7amtech.com', 'smtp', '587', 'info@7amtech.com', 'info@7amtech.com', 'tls', 'swasoft');

-- --------------------------------------------------------

--
-- Table structure for table `matching_history`
--

CREATE TABLE `matching_history` (
  `id` int(10) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `user_id` int(10) DEFAULT NULL,
  `amount` float NOT NULL DEFAULT 0,
  `left_business` int(10) NOT NULL DEFAULT 0,
  `right_business` int(10) NOT NULL DEFAULT 0,
  `total_left_user` int(10) NOT NULL DEFAULT 0,
  `total_right_user` int(10) NOT NULL DEFAULT 0,
  `paid_status` tinyint(1) NOT NULL DEFAULT 0,
  `payout_count` int(11) DEFAULT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `matching_history`
--

INSERT INTO `matching_history` (`id`, `type`, `user_id`, `amount`, `left_business`, `right_business`, `total_left_user`, `total_right_user`, `paid_status`, `payout_count`, `date`, `created_at`, `updated_at`) VALUES
(1, 'team_matching', 2, 100, 50, 50, 0, 0, 0, NULL, '2025-11-07', '2025-11-07 09:01:49', '2025-11-07 03:31:49'),
(2, 'team_matching', 5, 100, 50, 50, 0, 0, 0, NULL, '2025-11-07', '2025-11-07 09:11:56', '2025-11-07 03:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `userid` int(255) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `status` enum('seen','unseen') DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `msg_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_11_11_073038_add_column_to_user_table', 2),
(6, '2025_06_25_184841_create_jobs_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Active','Inactive') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`id`, `description`, `status`) VALUES
(1, 'Welcome to The Money Generator', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT 'NA',
  `cost` int(11) DEFAULT NULL,
  `roi_percent` float NOT NULL,
  `roi_amount` int(10) NOT NULL,
  `roi_count` int(10) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `img` varchar(1000) DEFAULT NULL,
  `total_matching_count` int(10) DEFAULT NULL,
  `matching_perday_amount` int(10) DEFAULT NULL,
  `matching_capping` int(10) DEFAULT NULL,
  `level_distribution` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`id`, `name`, `cost`, `roi_percent`, `roi_amount`, `roi_count`, `status`, `img`, `total_matching_count`, `matching_perday_amount`, `matching_capping`, `level_distribution`) VALUES
(1, 'Basic', 60, 0, 0, 0, 0, '1703059562.jpg', 60, 0, 4000, 0);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payout_report`
--

CREATE TABLE `payout_report` (
  `id` int(11) NOT NULL,
  `total_achiver` varchar(110) DEFAULT NULL,
  `per_user_income` varchar(100) NOT NULL DEFAULT '0',
  `total_collection` varchar(100) NOT NULL DEFAULT '0',
  `total_distribution` varchar(100) NOT NULL DEFAULT '0',
  `total_business` float DEFAULT 0,
  `type` varchar(100) NOT NULL,
  `date_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plan_setting`
--

CREATE TABLE `plan_setting` (
  `id` int(11) NOT NULL,
  `Compensation` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `updated_date` datetime NOT NULL,
  `created_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plan_setting`
--

INSERT INTO `plan_setting` (`id`, `Compensation`, `status`, `updated_date`, `created_date`) VALUES
(1, 'Matching Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 'Level Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 'Rank Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 'Roi Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 'Referral Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 'Matching Bonus', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 'Autopool Bonus', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 'Repurchase Bonus', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 'Rewards', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 'Level Roi Income', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 'Cashback Bonus', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 'Matrix Commission', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `ptop_transefer`
--

CREATE TABLE `ptop_transefer` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `total_amount` varchar(100) DEFAULT '0',
  `deduction_amount` float(10,2) DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `description` varchar(200) DEFAULT NULL,
  `amount` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ptop_transefer`
--

INSERT INTO `ptop_transefer` (`id`, `sender_id`, `receiver_id`, `total_amount`, `deduction_amount`, `date`, `description`, `amount`) VALUES
(1, 1, 2, '1000', NULL, '2025-11-07 00:00:00', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `rank_achivers`
--

CREATE TABLE `rank_achivers` (
  `id` int(10) NOT NULL,
  `rank_id` int(10) DEFAULT NULL,
  `userid` int(200) DEFAULT NULL,
  `rank_status` enum('pending','achieved','','') DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rank_table`
--

CREATE TABLE `rank_table` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `has_royality` tinyint(1) NOT NULL DEFAULT 0,
  `matching_pair` int(10) NOT NULL,
  `daily_amount` int(10) NOT NULL,
  `duration` int(10) NOT NULL,
  `duration_unit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `register_image`
--

CREATE TABLE `register_image` (
  `id` int(20) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `register_image`
--

INSERT INTO `register_image` (`id`, `image`) VALUES
(1, 'https://panel.moneygenerator.io/public/assets/login_1762032350.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reward_achieved_user`
--

CREATE TABLE `reward_achieved_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level_no` int(11) NOT NULL DEFAULT 0,
  `reward_name` varchar(50) NOT NULL,
  `delivery_status` varchar(20) NOT NULL DEFAULT 'pending',
  `is_amount_paid` int(10) DEFAULT 0,
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `amount_pay_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reward_vip`
--

CREATE TABLE `reward_vip` (
  `id` int(11) NOT NULL,
  `rank_name` varchar(50) DEFAULT NULL,
  `target_business` int(11) NOT NULL DEFAULT 0,
  `power_leg_percent` int(11) NOT NULL DEFAULT 40,
  `week_leg_percent` int(11) NOT NULL DEFAULT 60,
  `reward_name` varchar(50) DEFAULT NULL,
  `reward_amount` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `value` varchar(100) DEFAULT NULL,
  `days` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name`, `value`, `days`, `start_date`, `end_date`, `status`) VALUES
(1, 'welcome_image', 'LOGO_1762176047.jpg', '', NULL, '2024-10-22', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(100) NOT NULL,
  `slider_image` varchar(250) NOT NULL,
  `description` varchar(500) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sms_config`
--

CREATE TABLE `sms_config` (
  `id` int(10) NOT NULL,
  `sid` varchar(255) DEFAULT NULL,
  `messaging_service_sid` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `from_twilio` varchar(255) DEFAULT NULL,
  `otp_template_twilio` varchar(255) DEFAULT NULL,
  `api_key_nexmo` varchar(255) DEFAULT NULL,
  `api_secret` varchar(255) DEFAULT NULL,
  `from_nexmo` varchar(255) DEFAULT NULL,
  `otp_template_nexmo` varchar(255) DEFAULT NULL,
  `api_key_factor` varchar(255) DEFAULT NULL,
  `template_id_msg` varchar(255) DEFAULT NULL,
  `auth_key` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sms_config`
--

INSERT INTO `sms_config` (`id`, `sid`, `messaging_service_sid`, `token`, `from_twilio`, `otp_template_twilio`, `api_key_nexmo`, `api_secret`, `from_nexmo`, `otp_template_nexmo`, `api_key_factor`, `template_id_msg`, `auth_key`) VALUES
(1, '1372', 'test', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9', 'Swa', '#OTP#', 'test', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9', 'Swa', '#OTP#', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9', '1234', 'ffREfdse12345');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int(5) NOT NULL,
  `name` varchar(100) NOT NULL,
  `social_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `star_user`
--

CREATE TABLE `star_user` (
  `id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `left_user` int(11) DEFAULT 0,
  `center_user` int(11) NOT NULL DEFAULT 0,
  `right_user` int(11) DEFAULT 0,
  `left_count` int(11) NOT NULL DEFAULT 0,
  `right_count` int(11) NOT NULL DEFAULT 0,
  `matching_count` int(10) NOT NULL DEFAULT 0,
  `is_active` int(1) NOT NULL DEFAULT 1 COMMENT '0=>inactive, 1=>active',
  `activation_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `star_user`
--

INSERT INTO `star_user` (`id`, `userid`, `package_id`, `created_at`, `left_user`, `center_user`, `right_user`, `left_count`, `right_count`, `matching_count`, `is_active`, `activation_date`) VALUES
(1, 2, NULL, '2025-11-06 10:02:16', 3, 0, 4, 0, 0, 0, 1, '2025-11-06'),
(2, 3, NULL, '2025-11-06 22:13:01', 5, 0, 20, 0, 0, 0, 1, '2025-11-06'),
(3, 4, NULL, '2025-11-07 03:07:05', 0, 0, 14, 0, 0, 0, 1, '2025-11-07'),
(4, 5, NULL, '2025-11-07 03:12:30', 6, 0, 7, 0, 0, 0, 1, '2025-11-07'),
(5, 6, NULL, '2025-11-07 03:37:29', 8, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(6, 7, NULL, '2025-11-07 03:39:12', 0, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(7, 8, NULL, '2025-11-07 03:47:17', 9, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(8, 9, NULL, '2025-11-07 03:50:39', 10, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(9, 10, NULL, '2025-11-07 03:55:05', 11, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(10, 11, NULL, '2025-11-07 03:58:52', 12, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(11, 12, NULL, '2025-11-07 04:12:43', 13, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(12, 13, NULL, '2025-11-07 04:24:11', 19, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(13, 14, NULL, '2025-11-07 07:35:34', 0, 0, 15, 0, 0, 0, 1, '2025-11-07'),
(14, 15, NULL, '2025-11-07 07:39:01', 0, 0, 16, 0, 0, 0, 1, '2025-11-07'),
(15, 16, NULL, '2025-11-07 07:42:47', 0, 0, 17, 0, 0, 0, 1, '2025-11-07'),
(16, 17, NULL, '2025-11-07 08:54:11', 0, 0, 18, 0, 0, 0, 1, '2025-11-07'),
(17, 18, NULL, '2025-11-07 08:59:22', 0, 0, 0, 0, 0, 0, 1, '2025-11-07'),
(18, 19, NULL, '2025-11-08 06:16:50', 0, 0, 0, 0, 0, 0, 1, '2025-11-08'),
(19, 20, NULL, '2025-11-08 06:43:57', 0, 0, 0, 0, 0, 0, 1, '2025-11-08');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `state_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `state_name`) VALUES
(1, 'ANDHRA PRADESH'),
(2, 'ASSAM'),
(3, 'ARUNACHAL PRADESH'),
(4, 'BIHAR'),
(5, 'GUJRAT'),
(6, 'HARYANA'),
(7, 'HIMACHAL PRADESH'),
(8, 'JAMMU & KASHMIR'),
(9, 'KARNATAKA'),
(10, 'KERALA'),
(11, 'MADHYA PRADESH'),
(12, 'MAHARASHTRA'),
(13, 'MANIPUR'),
(14, 'MEGHALAYA'),
(15, 'MIZORAM'),
(16, 'NAGALAND'),
(17, 'ORISSA'),
(18, 'PUNJAB'),
(19, 'RAJASTHAN'),
(20, 'SIKKIM'),
(21, 'TAMIL NADU'),
(22, 'TRIPURA'),
(23, 'UTTAR PRADESH'),
(24, 'WEST BENGAL'),
(25, 'DELHI'),
(26, 'GOA'),
(27, 'PONDICHERY'),
(28, 'LAKSHDWEEP'),
(29, 'DAMAN & DIU'),
(30, 'DADRA & NAGAR'),
(31, 'CHANDIGARH'),
(32, 'ANDAMAN & NICOBAR'),
(33, 'UTTARANCHAL'),
(34, 'JHARKHAND'),
(35, 'CHATTISGARH');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `image` text NOT NULL,
  `subcategory_name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`id`, `name`, `userid`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'SUPER_ADMIN\r\n', 'SUPER001', 'super@gmail.com', '$2y$14$xSMONXeL8p5Q/k9wzxWoTeSifXoRm9eo1RK1iL6yYkBHGE69YUX6C', '2024-01-18 07:47:52', '2025-06-24 15:19:33');

-- --------------------------------------------------------

--
-- Table structure for table `SupportMessage`
--

CREATE TABLE `SupportMessage` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','resolved','reject','processing') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reply` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team_wallet`
--

CREATE TABLE `team_wallet` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `current_team_wallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `incentive_wallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `count` int(11) NOT NULL DEFAULT 1,
  `group_id` int(11) NOT NULL DEFAULT 0,
  `distribution_status` int(11) NOT NULL DEFAULT 0,
  `roi_status` varchar(30) DEFAULT NULL,
  `created_at` date DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `id` int(11) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `text_transaction`
--

CREATE TABLE `text_transaction` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `tron_addres` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `id` int(11) NOT NULL,
  `amount` float DEFAULT NULL,
  `recieve_amount` varchar(100) DEFAULT NULL,
  `transaction_type` varchar(100) DEFAULT NULL,
  `wallet_type` varchar(100) DEFAULT NULL,
  `to_wallet` varchar(110) DEFAULT NULL,
  `from_id` int(11) DEFAULT NULL,
  `to_id` int(11) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tree_setting`
--

CREATE TABLE `tree_setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `theme` varchar(200) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tree_setting`
--

INSERT INTO `tree_setting` (`id`, `theme`, `status`, `created_at`, `updated_at`) VALUES
(1, 'tree-assets/Themes/south-street/jquery-ui-1.10.4.custom.min.css', 'active', '2024-01-27 13:37:37', '2024-03-09 13:37:01');

-- --------------------------------------------------------

--
-- Table structure for table `usdt_update_history`
--

CREATE TABLE `usdt_update_history` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `change_by` varchar(200) NOT NULL,
  `old_usdt` varchar(255) DEFAULT NULL,
  `new_usdt` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `userid` varchar(100) NOT NULL DEFAULT 'None',
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `contact` varchar(11) DEFAULT NULL,
  `referal` varchar(50) DEFAULT NULL,
  `parent` varchar(255) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `binary_level` int(11) DEFAULT NULL,
  `email` varchar(50) NOT NULL DEFAULT 'NA',
  `password` text DEFAULT NULL,
  `global_key` longtext NOT NULL DEFAULT '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2',
  `decrypted_password` varchar(200) NOT NULL,
  `api_key` text DEFAULT NULL,
  `access_token` text DEFAULT NULL,
  `role` varchar(50) DEFAULT 'user',
  `company_role` varchar(10) NOT NULL DEFAULT 'no',
  `image` varchar(100) DEFAULT NULL,
  `pan` varchar(100) DEFAULT NULL,
  `pan_img` varchar(100) DEFAULT NULL,
  `nomini_name` varchar(100) DEFAULT NULL,
  `nomini_relation` varchar(100) DEFAULT NULL,
  `nomini_contact` varchar(50) DEFAULT NULL,
  `nomini_email` varchar(100) DEFAULT NULL,
  `about` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `saving_wallet` double NOT NULL DEFAULT 0 COMMENT 'fund_wallet',
  `withdrawl_wallet` double DEFAULT 0,
  `block_withdrawl_wallet` tinyint(1) NOT NULL DEFAULT 0,
  `incentive_wallet` double NOT NULL DEFAULT 0,
  `current_team_wallet` double NOT NULL DEFAULT 0,
  `reward_wallet` double NOT NULL DEFAULT 0,
  `user_tron_aadress` varchar(1000) DEFAULT NULL,
  `user_upi_address` varchar(100) DEFAULT NULL,
  `your_tokens` double NOT NULL DEFAULT 0,
  `push_notification_code` varchar(255) DEFAULT NULL,
  `hold_booster_wallet` float DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(250) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `city` varchar(250) DEFAULT NULL,
  `aadhar_no` varchar(100) DEFAULT NULL,
  `tron_address` varchar(200) NOT NULL,
  `bank_name` varchar(250) DEFAULT NULL,
  `ifsc_code` varchar(250) DEFAULT NULL,
  `account_no` varchar(250) DEFAULT NULL,
  `account_holder_name` varchar(250) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `g_pay` varchar(255) DEFAULT NULL,
  `paytm_no` varchar(255) DEFAULT NULL,
  `branch_detail` varchar(255) DEFAULT NULL,
  `profile` varchar(255) DEFAULT NULL,
  `upi_address` varchar(255) DEFAULT NULL,
  `usdt_address` varchar(150) DEFAULT NULL,
  `upi_image` varchar(255) DEFAULT NULL,
  `usdt_image` varchar(255) DEFAULT NULL,
  `create_date` date NOT NULL DEFAULT current_timestamp(),
  `update_date` date NOT NULL DEFAULT current_timestamp(),
  `phone_pay` varchar(100) DEFAULT NULL,
  `global_star_status` enum('yes','no') DEFAULT NULL,
  `user_status` varchar(100) DEFAULT NULL,
  `transaction_password` int(11) NOT NULL DEFAULT 654321,
  `passbook_image` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `userid`, `first_name`, `last_name`, `name`, `contact`, `referal`, `parent`, `position`, `binary_level`, `email`, `password`, `global_key`, `decrypted_password`, `api_key`, `access_token`, `role`, `company_role`, `image`, `pan`, `pan_img`, `nomini_name`, `nomini_relation`, `nomini_contact`, `nomini_email`, `about`, `created_at`, `updated_at`, `saving_wallet`, `withdrawl_wallet`, `block_withdrawl_wallet`, `incentive_wallet`, `current_team_wallet`, `reward_wallet`, `user_tron_aadress`, `user_upi_address`, `your_tokens`, `push_notification_code`, `hold_booster_wallet`, `country`, `state`, `address`, `city`, `aadhar_no`, `tron_address`, `bank_name`, `ifsc_code`, `account_no`, `account_holder_name`, `gender`, `area`, `zip`, `company_email`, `g_pay`, `paytm_no`, `branch_detail`, `profile`, `upi_address`, `usdt_address`, `upi_image`, `usdt_image`, `create_date`, `update_date`, `phone_pay`, `global_star_status`, `user_status`, `transaction_password`, `passbook_image`) VALUES
(1, 'MG001', 'Admin', NULL, 'Admin', '0000000000', NULL, NULL, NULL, 0, 'test@gmail.com', '$2y$10$tsPFODZP55o637eEY//4YeyPwJyvLAsUjptASeykOotEqF3PRdlJG', '$2y$10$tsPFODZP55o637eEY//4YeyPwJyvLAsUjptASeykOotEqF3PRdlJG', '123456', NULL, NULL, 'admin', 'no', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 11:56:17', '2025-11-03 11:56:17', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Uttar Pradesh', 'Bareli', 'Bareli', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '226301', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', '0000-00-00', NULL, 'yes', NULL, 123456, ''),
(2, 'MG002', 'Shree002', 'Abhay', 'User', '6394860988', 'MG001', 'MG001', 'left', 0, 'bajrangi.bajrangi@gmail.com', '$2y$10$tsPFODZP55o637eEY//4YeyPwJyvLAsUjptASeykOotEqF3PRdlJG', '$2y$10$tsPFODZP55o637eEY//4YeyPwJyvLAsUjptASeykOotEqF3PRdlJG', '123456', '$2y$10$CZ2tUrJYLgtDkjhTRfW5neWZAhCIV4oNMGXh.lv.I1IeBWxx8lveq', NULL, 'user', 'yes', 'IMG_1762471106.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-06 10:02:16', '2025-11-07 09:39:00', 1000, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'UTTAR PRADESH', 'Malow Choubeypur', 'Kanpur nagar', '132465789012', '', NULL, NULL, NULL, NULL, NULL, NULL, '208020', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-06', '2025-11-06', NULL, 'yes', NULL, 15393340, 'PASS_1723186220.jpg'),
(3, 'MG34255', 'Neeraj', 'Gupta', NULL, '9335351097', 'mg002', NULL, 'left', NULL, 'ng9335@gmail.com', '$2y$10$D9MyPjru7ZMoSSOtrA756OALfYY5FFcD3ADYJ0/r7dn25nL9Yxq.C', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '112233', '$2y$10$nMs87lCKa0AO8j5mJ4X8Qe9bKUmuYqfRFvVJdOU9wIx5PNUL2om9O', NULL, 'user', 'no', 'IMG_1762499940.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-06 22:13:01', '2025-11-07 12:57:18', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Uttar pradesh', 'Flat 3340 keshavpuram', 'Kanpur', '123456789123', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-06', '2025-11-06', NULL, NULL, NULL, 123123, ''),
(4, 'MG06070', 'Ptps', 'Abhay', NULL, '6394860988', 'MG002', NULL, 'right', NULL, 'abhay.lovely100@gmail.com', '$2y$10$f95yariQq4NHG3L.2HnUpescAxn4nDtNeL859sPaw7PhxnPSa/3De', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', 'neeraj@123', '$2y$10$otMxAkPwlj8NNpapa1o4ouYd7KW5CtxTWuefBCFim1V1VDODankP6', NULL, 'user', 'no', 'IMG_1762500758.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:07:05', '2025-11-07 03:07:05', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Kanpur', '3332 EWS, Panki Rd', 'Kanpur', '208017', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 588355, ''),
(5, 'MG46171', 'Dentist', 'Doctor', NULL, '9936626054', 'MG002', NULL, 'left', NULL, 'abcd@gmail.com', '$2y$10$H4zR6qzEGpEdOEK0iOHWIOzXWoFI15p.lJx2L/U6elkFxa1izkdTG', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123456', '$2y$10$yt4dTfnUEAqfdDHqoVvGEuFhx8fZr67eyvRG7ZYQmHxvKN/OBJoU.', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:12:30', '2025-11-07 03:12:30', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 903645, ''),
(6, 'MG65260', 'Dentist1', 'Doctor', NULL, '9936626054', 'mg46171', NULL, 'left', NULL, 'abcd@gmail.com', '$2y$10$QZyuftT1scqPUNSGrFKuHedVZOorA.95YCziNyy5/DET50G4X4uD6', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123456', '$2y$10$xs9Tvg0LiCu7fBnwaP84Du1zBlJWsaE3AcE1R6PNlNDnh4rULSKEy', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:37:29', '2025-11-07 03:37:29', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 580526, ''),
(7, 'MG27044', 'Dentist2', 'Doctor', NULL, '9936626054', 'Mg46171', NULL, 'right', NULL, 'abcd@gmail.com', '$2y$10$BleVW2lM8dC1W9ban7Iohe25vKRd.MyWfLJByTkAlX19E7iA9OhI.', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123456', '$2y$10$/srUHymZvCZlHcZ.3UBkXeKZQP3rjQKZcT8Dr7jfWT8LsxyWpClLq', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:39:12', '2025-11-07 03:39:12', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 411568, ''),
(8, 'MG05276', 'Zsquare', 'Ayushi', NULL, '8840197971', 'Mg65260', NULL, 'left', NULL, 'ayushib422@gmail.com', '$2y$10$fqnO.g64mGOwATmDY1OQa.vL.m4YaqElADksGUY4SLRJlEzbd.iDK', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123456', '$2y$10$WvXHUvFadd1h2AXDRFGjv.k37ZNfnZphng3iyr778tyv98Q9bQj.S', NULL, 'user', 'no', 'IMG_1762496901.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:47:17', '2025-11-07 03:47:17', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Utter pradesh', '128/38 h1 block', 'Kanpur', '123456789101', '', NULL, NULL, NULL, NULL, NULL, NULL, '208011', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 516865, ''),
(9, 'MG64066', 'Makeover', 'Prerna', NULL, '8700016883', 'MG05276', NULL, 'left', NULL, 'make@gmail.com', '$2y$10$9baMFpIloa5olZs.OUJeFudlb48Gf28s9gwB/lgmwoKdEftDPSCri', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '726565', '$2y$10$titKb8ND8udXreB9UM2IruJvxvMgM6FrUdSQ6qJ.XqXo9EbDo5vUu', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:50:39', '2025-11-07 14:55:23', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 726565, ''),
(10, 'MG93105', 'Makwana', 'Dinesh', NULL, '9510719216', 'Mg64066', NULL, 'left', NULL, 'd6314875@gmail.com', '$2y$10$NX.BH1xH8MhhAVkCLxB3GuuTJ3enFDrtJ.GpqT8d/GSVuEt64TfTC', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', 'Dh228622@', '$2y$10$92PYaLdkKb3VbxM3iZzQveC6OvlH/kZqhU7BIUjldsbx5nM4xE5Ni', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:55:05', '2025-11-07 09:54:05', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 0, ''),
(11, 'MG57441', 'Actress', 'Suparna', NULL, '9635975767', 'MG93105', NULL, 'left', NULL, 'act@gmail.com', '$2y$10$cpxorYOZLBCsoDMYwiD.G.6Wev.K/V68lodAkwtKeFI56zzobjteu', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '555555', '$2y$10$KMq0TkxX6btnWhNfaFjMkeG4eXLRpp4cDRQ0rIlPSJ6icYpNBhckq', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 03:58:52', '2025-11-07 03:58:52', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 184140, ''),
(12, 'MG48590', 'Guruji', 'Rajesh', NULL, '9810747120', 'MG57441', NULL, 'left', NULL, 'rajeshpherwani15@gmail.com@gmail.com', '$2y$10$EKZuafC.Re4k5JN8/ZhegerKXiV1KxGC2lclnjgmyCqgC0znQqKAi', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$3apbQHWuh9GBxS9VMDh88.m7DynVLBMTbf7iEO6jUcgKIXIBLnUfi', NULL, 'user', 'no', 'IMG_1762526407.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 04:12:43', '2025-11-07 20:12:02', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Delhi', 'D-14 kirti nagar', 'New delhi', '123456789', '', NULL, NULL, NULL, NULL, NULL, NULL, '110015', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 0, ''),
(13, 'MG91793', 'Bangkok', 'Bhati ji', NULL, '9411859939', 'Mg48590', NULL, 'left', NULL, 'abcd@gmail.com', '$2y$10$8UUo9Tei6tdl1i9QF7EfruBIr0DJR9o2eURQTciPUU6E00pb.Y7fe', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$iMHF7zRsGVgIhWdmdU2tgu4dWrnHEYxnCoBAyPsaZNN5PINScAW/K', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 04:24:11', '2025-11-07 04:24:11', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 552297, ''),
(14, 'MG13557', 'Police', 'Sonu', NULL, '6394860988', 'Mg06070', NULL, 'right', NULL, 'yadav114455@gmail.com', '$2y$10$2xlf2LoUGZRS4kTiJA8Lk.2hYg9a3iso6gGTh8oTtm1YbqOJjG/9i', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$8EsPcrTk21uJrsXkw6mlsOCAp1rNWr6ffJK4ZebAwm8UcRCiWps.i', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 07:35:34', '2025-11-07 07:35:34', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 712697, ''),
(15, 'MG97773', 'Simar', 'Bindra', NULL, '7081254545', 'Mg13557', NULL, 'right', NULL, 'chandnibindra8@gmail.com', '$2y$10$6XyiWqDL6MmgcZpg9Vx9iOr2DL9XIqRgL1kd0/uhszi0bcOJM7WDO', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$YQzymCeoThFLMYRIyqJZTekTDWkhfNgyJAZE5tsTPP8jIVRZ/JyXq', NULL, 'user', 'no', 'IMG_1762502985.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 07:39:01', '2025-11-07 07:39:01', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Uttar pradesh', '40/5 industrial colony govind nagar kanpur', 'Kanpur', '687001982996', '', NULL, NULL, NULL, NULL, NULL, NULL, '208006', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 150156, ''),
(16, 'MG62569', 'Rati', 'Ratanika', NULL, '8840054381', 'Mg97773', NULL, 'right', NULL, 'ratanikasinghrsp@gmail.com', '$2y$10$gH.xcby8oy.eIbHeM.gSfuxTp.vkG1vSdUYE07qPzgxCR6Wo4eNo.', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$L.BO8hrMN0Fr0DgPxxavuONMlqh0Bo1JiIR/inZDbToBv1qISe/D6', NULL, 'user', 'no', 'IMG_1762503235.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 07:42:47', '2025-11-07 07:42:47', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Uttarpradesh', '127/569 Saket nagar', 'Kanpur', '536009853314', '', NULL, NULL, NULL, NULL, NULL, NULL, '208014', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 599565, ''),
(17, 'MG87889', 'Patrakar', 'Sandeep', NULL, '1234567890', 'Mg62569', NULL, 'right', NULL, 'sp1878931@gmail.com', '$2y$10$bG0gq4Aka0BHHVQN0EJ4geqVV7VrPuEfJhn1nugztd4CHbA4mWGH6', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$pUneDTyKXYp08yYebFFClOpbVsTKZsxka9Afl2EqBbbSSGUfof2tq', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 08:54:11', '2025-11-07 08:54:11', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 828655, ''),
(18, 'MG46542', 'Suppu', 'Supriya', NULL, '6306843906', 'MG87889', NULL, 'right', NULL, 'supriyapal822@gmail.com', '$2y$10$v/GA.8Tofy8WA3Z118MRXeLbj4uI0PnUrwyXYF/ItANNzbptAkg3a', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '624R042', '$2y$10$avF25WLjh0frJjkmIRG79OF3tgK6CpuGbi9KlVFxHNrCH1eq3pzCy', NULL, 'user', 'no', 'IMG_1762516848.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07 08:59:22', '2025-11-07 08:59:22', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 'India', 'Uttar Pradesh', 'Happy home bamrauli Air force', 'Prayagraj', '378616281574', '', NULL, NULL, NULL, NULL, NULL, NULL, '211012', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-07', '2025-11-07', NULL, NULL, NULL, 776085, ''),
(19, 'MG69143', 'Saxena', 'Ravi', NULL, '9555079411', 'MG34255', NULL, 'left', NULL, 'teamindia7777@gmail.com', '$2y$10$EDweC0MySuna6cWFkx2oJeBhw4eRQtN7VwgkUVmTnwUnjEiD.wQlm', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$aSMl03MDl6y3C1OGdbBHN.yaGL7S0dhT2tTo5NsAtP1dj3g3BOddu', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-08 06:16:50', '2025-11-08 06:16:50', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-08', '2025-11-08', NULL, NULL, NULL, 491007, ''),
(20, 'MG29602', 'Saxena', 'Ravi', NULL, '9555079411', 'MG34255', NULL, 'right', NULL, 'teamindia7777@gmail.com', '$2y$10$r8YSt68Mts8kC8oEh8PVN.M6ho.1Yr34HWunFgVFZW3FrU1sWBvN2', '$2y$10$2sORb.7Hge.X0sGrwYUUMO0yF0Z5jx0H4iFNXGVv3GQr9o7E4HcR2', '123123', '$2y$10$cRJnR5Of4bgr6xd0emYZzuJZLg9MG38B3.ihLhKpqqOTxtJgCHd4W', NULL, 'user', 'no', '', '', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-08 06:43:57', '2025-11-08 06:43:57', 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-08', '2025-11-08', NULL, NULL, NULL, 411938, '');

-- --------------------------------------------------------

--
-- Table structure for table `user_background`
--

CREATE TABLE `user_background` (
  `id` int(20) NOT NULL,
  `image_id` int(20) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_background`
--

INSERT INTO `user_background` (`id`, `image_id`, `image`) VALUES
(1, 64, 'https://panel.moneygenerator.io/public/assets/login_1762032350.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_clicks`
--

CREATE TABLE `user_clicks` (
  `id` int(11) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `up_id` int(11) DEFAULT 0,
  `click_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_package`
--

CREATE TABLE `user_package` (
  `id` int(11) NOT NULL,
  `user_id` int(10) DEFAULT NULL,
  `package_id` int(11) DEFAULT 1,
  `amount` int(11) NOT NULL DEFAULT 11,
  `recived_roi_percent` varchar(20) NOT NULL DEFAULT '0',
  `status` enum('pending','approved') NOT NULL DEFAULT 'pending',
  `singup_time` varchar(10) NOT NULL DEFAULT 'no',
  `payment_type` varchar(30) DEFAULT NULL,
  `active_status` int(11) NOT NULL DEFAULT 1,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `matching_status` varchar(10) NOT NULL DEFAULT 'pending',
  `transaction_wallet_address` varchar(255) DEFAULT NULL,
  `transaction_hash` varchar(255) DEFAULT NULL,
  `proof_image` varchar(190) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `activated_by` int(11) DEFAULT NULL,
  `roi_percent` float(10,1) DEFAULT NULL,
  `activated_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at2` date NOT NULL DEFAULT current_timestamp(),
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `description` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_package`
--

INSERT INTO `user_package` (`id`, `user_id`, `package_id`, `amount`, `recived_roi_percent`, `status`, `singup_time`, `payment_type`, `active_status`, `payment_status`, `matching_status`, `transaction_wallet_address`, `transaction_hash`, `proof_image`, `upi_id`, `activated_by`, `roi_percent`, `activated_date`, `created_at`, `created_at2`, `date_time`, `description`) VALUES
(1, 2, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-06 22:12:32', '2025-11-06 22:12:32', '2025-11-06', '2025-11-06 22:12:32', NULL),
(2, 3, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-06 22:35:44', '2025-11-06 22:35:44', '2025-11-06', '2025-11-06 22:35:44', NULL),
(3, 4, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:31:49', '2025-11-07 03:31:49', '2025-11-07', '2025-11-07 03:31:49', NULL),
(4, 2, 1, 100, '0', 'approved', 'no', 'activation_wallet', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 2, NULL, '2025-11-07 09:01:49', '2025-11-07 03:31:49', '2025-11-07', '2025-11-07 03:31:49', NULL),
(5, 5, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:33:28', '2025-11-07 03:33:28', '2025-11-07', '2025-11-07 03:33:28', NULL),
(6, 6, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:40:33', '2025-11-07 03:40:33', '2025-11-07', '2025-11-07 03:40:33', NULL),
(7, 7, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:41:56', '2025-11-07 03:41:56', '2025-11-07', '2025-11-07 03:41:56', NULL),
(8, 5, 1, 100, '0', 'approved', 'no', 'activation_wallet', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 5, NULL, '2025-11-07 09:11:56', '2025-11-07 03:41:56', '2025-11-07', '2025-11-07 03:41:56', NULL),
(9, 8, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:48:04', '2025-11-07 03:48:04', '2025-11-07', '2025-11-07 03:48:04', NULL),
(10, 9, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:51:15', '2025-11-07 03:51:15', '2025-11-07', '2025-11-07 03:51:15', NULL),
(11, 10, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:56:13', '2025-11-07 03:56:13', '2025-11-07', '2025-11-07 03:56:13', NULL),
(12, 11, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 03:59:39', '2025-11-07 03:59:39', '2025-11-07', '2025-11-07 03:59:39', NULL),
(13, 12, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 04:22:05', '2025-11-07 04:22:05', '2025-11-07', '2025-11-07 04:22:05', NULL),
(14, 13, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 04:26:07', '2025-11-07 04:26:07', '2025-11-07', '2025-11-07 04:26:07', NULL),
(15, 14, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 07:36:07', '2025-11-07 07:36:07', '2025-11-07', '2025-11-07 07:36:07', NULL),
(16, 15, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 07:40:20', '2025-11-07 07:40:20', '2025-11-07', '2025-11-07 07:40:20', NULL),
(17, 16, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 08:28:08', '2025-11-07 08:28:08', '2025-11-07', '2025-11-07 08:28:08', NULL),
(18, 17, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 08:55:29', '2025-11-07 08:55:29', '2025-11-07', '2025-11-07 08:55:29', NULL),
(19, 18, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-07 09:00:42', '2025-11-07 09:00:42', '2025-11-07', '2025-11-07 09:00:42', NULL),
(20, 19, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-08 06:21:22', '2025-11-08 06:21:22', '2025-11-08', '2025-11-08 06:21:22', NULL),
(21, 20, 1, 60, '0', 'approved', 'no', 'Cash', 1, 'pending', 'pending', NULL, NULL, NULL, NULL, 1, NULL, '2025-11-08 06:45:16', '2025-11-08 06:45:16', '2025-11-08', '2025-11-08 06:45:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `website_setting`
--

CREATE TABLE `website_setting` (
  `id` int(255) NOT NULL,
  `header_color` varchar(255) NOT NULL,
  `sidebar_color` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_setting`
--

INSERT INTO `website_setting` (`id`, `header_color`, `sidebar_color`) VALUES
(1, 'color-header headercolor2', 'color-sidebar sidebarcolor2');

-- --------------------------------------------------------

--
-- Table structure for table `welcome_letter_images`
--

CREATE TABLE `welcome_letter_images` (
  `id` int(20) NOT NULL,
  `image` varchar(250) NOT NULL,
  `content_id` int(10) NOT NULL DEFAULT 1,
  `is_applied` tinyint(4) NOT NULL DEFAULT 0,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `welcome_letter_images`
--

INSERT INTO `welcome_letter_images` (`id`, `image`, `content_id`, `is_applied`, `timestamp`) VALUES
(28, 'themes/Y9xqhoC9ZhEOgPFE9dfwN8cDdtdDvz0FbMxzrcnd.jpg', 1, 0, '2024-07-29 06:17:32'),
(30, 'themes/Fd6stacf7tNxJr7thRxEFtZr68lBju2J80zlwTic.png', 1, 0, '2024-07-29 06:35:01'),
(35, 'themes/RvD0kaDfKeztL9kx6qy2XE80ZfqWHtnPj2FxKznH.jpg', 1, 1, '2024-07-29 08:30:38'),
(37, 'themes/OCB3JXAYuyO7Vfhua0rJImf4RhprMg6kHCnJKJNr.jpg', 1, 0, '2024-08-16 12:15:47');

-- --------------------------------------------------------

--
-- Table structure for table `welcome_letter_setting`
--

CREATE TABLE `welcome_letter_setting` (
  `id` int(250) NOT NULL,
  `content` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `welcome_letter_setting`
--

INSERT INTO `welcome_letter_setting` (`id`, `content`) VALUES
(1, '<p>We are thrilled to welcome you to the Moneygenerator</p><p>Your decision to join us marks the beginning of an exciting journey into the world of Trade Industries and blockchain technology. At Moneygenerator, we are committed to empowering our members through innovative projects and opportunities in the rapidly evolving trade industries and block chain technology.</p><p>As a member of the Moneygenerator, you will enjoy numerous benefits, including:</p><p>Exclusive Access: Be among the first to participate in our Trade Industries initiatives and projects, gaining a competitive edge in the market.</p><p>Networking Opportunities: Connect with a Moneygeneratorcommunity of like-minded individuals who are passionate about blockchain technology and cryptocurrency.</p><p>&nbsp;Thank you for choosing Moneygenerator. Together, we are building a brighter &nbsp;future in the world of Trade Industries and beyond. &nbsp;&nbsp;</p><p>Warm regards</p><p>Moneygenerator</p>');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawl_history`
--

CREATE TABLE `withdrawl_history` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `previous_amount` float NOT NULL,
  `amount` float NOT NULL,
  `after_amount` float NOT NULL,
  `credit_debit` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawl_request`
--

CREATE TABLE `withdrawl_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `sender_id` int(11) NOT NULL DEFAULT 0,
  `amount` float DEFAULT NULL,
  `amount_inr` varchar(100) NOT NULL DEFAULT '0',
  `paying_amount_dollor` varchar(100) DEFAULT '0',
  `paying_amount_inr` varchar(100) NOT NULL DEFAULT '0',
  `message` varchar(1100) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `wallet_type` varchar(30) DEFAULT NULL,
  `transaction_hash` varchar(255) DEFAULT NULL,
  `track_id` int(11) DEFAULT NULL,
  `currency_type` varchar(30) NOT NULL,
  `cut_point` float DEFAULT NULL,
  `pay_in` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawl_to_fund`
--

CREATE TABLE `withdrawl_to_fund` (
  `id` int(10) NOT NULL,
  `userid` int(255) DEFAULT NULL,
  `amount` int(255) DEFAULT NULL,
  `date` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_fund`
--
ALTER TABLE `add_fund`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_power`
--
ALTER TABLE `add_power`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_fund_self`
--
ALTER TABLE `admin_fund_self`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `app_config`
--
ALTER TABLE `app_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `autopool_user`
--
ALTER TABLE `autopool_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `USER RELATION_fot_auto` (`userid`);

--
-- Indexes for table `business_setup`
--
ALTER TABLE `business_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carry_forward`
--
ALTER TABLE `carry_forward`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`user_id`);

--
-- Indexes for table `club_achiver_user`
--
ALTER TABLE `club_achiver_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuser_id` (`user_id`),
  ADD KEY `clevel_no` (`level_no`);

--
-- Indexes for table `club_level`
--
ALTER TABLE `club_level`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crypto_transaction`
--
ALTER TABLE `crypto_transaction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crypto_type`
--
ALTER TABLE `crypto_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dapp_settings`
--
ALTER TABLE `dapp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `direct_income`
--
ALTER TABLE `direct_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_theme`
--
ALTER TABLE `email_theme`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `failed_transactions`
--
ALTER TABLE `failed_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forget_image`
--
ALTER TABLE `forget_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `franchise_product`
--
ALTER TABLE `franchise_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fund_request`
--
ALTER TABLE `fund_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asdf` (`user_id`);

--
-- Indexes for table `fund_transfer_history`
--
ALTER TABLE `fund_transfer_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rftgyuy` (`sender_id`),
  ADD KEY `rdfsgh` (`receiver_id`);

--
-- Indexes for table `gift_request`
--
ALTER TABLE `gift_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global_star_plan`
--
ALTER TABLE `global_star_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idcard_setting`
--
ALTER TABLE `idcard_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `id_card_themes`
--
ALTER TABLE `id_card_themes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_history`
--
ALTER TABLE `income_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `joined_user` (`joined_user`),
  ADD KEY `received_user` (`received_user`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `last_business_history`
--
ALTER TABLE `last_business_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_image`
--
ALTER TABLE `login_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_theme`
--
ALTER TABLE `login_theme`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `madeline_token`
--
ALTER TABLE `madeline_token`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `madeline_token_release`
--
ALTER TABLE `madeline_token_release`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_month` (`user_id`,`release_month`);

--
-- Indexes for table `mail_config`
--
ALTER TABLE `mail_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `matching_history`
--
ALTER TABLE `matching_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package`
--
ALTER TABLE `package`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payout_report`
--
ALTER TABLE `payout_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plan_setting`
--
ALTER TABLE `plan_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ptop_transefer`
--
ALTER TABLE `ptop_transefer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rftgyuy` (`sender_id`),
  ADD KEY `rdfsgh` (`receiver_id`);

--
-- Indexes for table `rank_achivers`
--
ALTER TABLE `rank_achivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rankuserid` (`userid`);

--
-- Indexes for table `rank_table`
--
ALTER TABLE `rank_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register_image`
--
ALTER TABLE `register_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reward_achieved_user`
--
ALTER TABLE `reward_achieved_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ruserid` (`user_id`);

--
-- Indexes for table `reward_vip`
--
ALTER TABLE `reward_vip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_config`
--
ALTER TABLE `sms_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `star_user`
--
ALTER TABLE `star_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_relation` (`userid`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `super_admin`
--
ALTER TABLE `super_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `super_admin_userid_unique` (`userid`);

--
-- Indexes for table `SupportMessage`
--
ALTER TABLE `SupportMessage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `team_wallet`
--
ALTER TABLE `team_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `text_transaction`
--
ALTER TABLE `text_transaction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fromid` (`from_id`),
  ADD KEY `toid` (`to_id`);

--
-- Indexes for table `tree_setting`
--
ALTER TABLE `tree_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usdt_update_history`
--
ALTER TABLE `usdt_update_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `userid` (`userid`);

--
-- Indexes for table `user_background`
--
ALTER TABLE `user_background`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_clicks`
--
ALTER TABLE `user_clicks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_package`
--
ALTER TABLE `user_package`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_user_package_fkey` (`user_id`),
  ADD KEY `ere` (`activated_by`),
  ADD KEY `packid` (`package_id`);

--
-- Indexes for table `website_setting`
--
ALTER TABLE `website_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `welcome_letter_images`
--
ALTER TABLE `welcome_letter_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `welcome_letter_setting`
--
ALTER TABLE `welcome_letter_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawl_history`
--
ALTER TABLE `withdrawl_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sdf` (`userid`);

--
-- Indexes for table `withdrawl_request`
--
ALTER TABLE `withdrawl_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userwithd` (`user_id`);

--
-- Indexes for table `withdrawl_to_fund`
--
ALTER TABLE `withdrawl_to_fund`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_fund`
--
ALTER TABLE `add_fund`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `add_power`
--
ALTER TABLE `add_power`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_fund_self`
--
ALTER TABLE `admin_fund_self`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `app_config`
--
ALTER TABLE `app_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `autopool_user`
--
ALTER TABLE `autopool_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_setup`
--
ALTER TABLE `business_setup`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `carry_forward`
--
ALTER TABLE `carry_forward`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `club_achiver_user`
--
ALTER TABLE `club_achiver_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `club_level`
--
ALTER TABLE `club_level`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crypto_transaction`
--
ALTER TABLE `crypto_transaction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crypto_type`
--
ALTER TABLE `crypto_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dapp_settings`
--
ALTER TABLE `dapp_settings`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `direct_income`
--
ALTER TABLE `direct_income`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_theme`
--
ALTER TABLE `email_theme`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_transactions`
--
ALTER TABLE `failed_transactions`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `forget_image`
--
ALTER TABLE `forget_image`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `franchise_product`
--
ALTER TABLE `franchise_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fund_request`
--
ALTER TABLE `fund_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fund_transfer_history`
--
ALTER TABLE `fund_transfer_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gift_request`
--
ALTER TABLE `gift_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `global_star_plan`
--
ALTER TABLE `global_star_plan`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `idcard_setting`
--
ALTER TABLE `idcard_setting`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `id_card_themes`
--
ALTER TABLE `id_card_themes`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `income_history`
--
ALTER TABLE `income_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `last_business_history`
--
ALTER TABLE `last_business_history`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_image`
--
ALTER TABLE `login_image`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `login_theme`
--
ALTER TABLE `login_theme`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `madeline_token`
--
ALTER TABLE `madeline_token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `madeline_token_release`
--
ALTER TABLE `madeline_token_release`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail_config`
--
ALTER TABLE `mail_config`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `matching_history`
--
ALTER TABLE `matching_history`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `package`
--
ALTER TABLE `package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `payout_report`
--
ALTER TABLE `payout_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plan_setting`
--
ALTER TABLE `plan_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `ptop_transefer`
--
ALTER TABLE `ptop_transefer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rank_achivers`
--
ALTER TABLE `rank_achivers`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rank_table`
--
ALTER TABLE `rank_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `register_image`
--
ALTER TABLE `register_image`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reward_achieved_user`
--
ALTER TABLE `reward_achieved_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reward_vip`
--
ALTER TABLE `reward_vip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_config`
--
ALTER TABLE `sms_config`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `star_user`
--
ALTER TABLE `star_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `SupportMessage`
--
ALTER TABLE `SupportMessage`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team_wallet`
--
ALTER TABLE `team_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test`
--
ALTER TABLE `test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=318;

--
-- AUTO_INCREMENT for table `text_transaction`
--
ALTER TABLE `text_transaction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tree_setting`
--
ALTER TABLE `tree_setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usdt_update_history`
--
ALTER TABLE `usdt_update_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `user_background`
--
ALTER TABLE `user_background`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_clicks`
--
ALTER TABLE `user_clicks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_package`
--
ALTER TABLE `user_package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `website_setting`
--
ALTER TABLE `website_setting`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `welcome_letter_images`
--
ALTER TABLE `welcome_letter_images`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `welcome_letter_setting`
--
ALTER TABLE `welcome_letter_setting`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `withdrawl_history`
--
ALTER TABLE `withdrawl_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `withdrawl_request`
--
ALTER TABLE `withdrawl_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `withdrawl_to_fund`
--
ALTER TABLE `withdrawl_to_fund`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `autopool_user`
--
ALTER TABLE `autopool_user`
  ADD CONSTRAINT `USER RELATION_fot_auto` FOREIGN KEY (`userid`) REFERENCES `user` (`id`);

--
-- Constraints for table `carry_forward`
--
ALTER TABLE `carry_forward`
  ADD CONSTRAINT `userid` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `income_history`
--
ALTER TABLE `income_history`
  ADD CONSTRAINT `joined_user` FOREIGN KEY (`joined_user`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `received_user` FOREIGN KEY (`received_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `ptop_transefer`
--
ALTER TABLE `ptop_transefer`
  ADD CONSTRAINT `rdfsgh` FOREIGN KEY (`receiver_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `rftgyuy` FOREIGN KEY (`sender_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `rank_achivers`
--
ALTER TABLE `rank_achivers`
  ADD CONSTRAINT `rankuserid` FOREIGN KEY (`userid`) REFERENCES `user` (`id`);

--
-- Constraints for table `reward_achieved_user`
--
ALTER TABLE `reward_achieved_user`
  ADD CONSTRAINT `ruserid` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `star_user`
--
ALTER TABLE `star_user`
  ADD CONSTRAINT `user_relation` FOREIGN KEY (`userid`) REFERENCES `user` (`id`);

--
-- Constraints for table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `fromid` FOREIGN KEY (`from_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `toid` FOREIGN KEY (`to_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `user_package`
--
ALTER TABLE `user_package`
  ADD CONSTRAINT `ere` FOREIGN KEY (`activated_by`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `package_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `packid` FOREIGN KEY (`package_id`) REFERENCES `package` (`id`);

--
-- Constraints for table `withdrawl_history`
--
ALTER TABLE `withdrawl_history`
  ADD CONSTRAINT `sdf` FOREIGN KEY (`userid`) REFERENCES `user` (`id`);

--
-- Constraints for table `withdrawl_request`
--
ALTER TABLE `withdrawl_request`
  ADD CONSTRAINT `userwithd` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
