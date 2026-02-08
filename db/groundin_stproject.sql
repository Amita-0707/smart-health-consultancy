-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 28, 2023 at 12:18 PM
-- Server version: 10.3.38-MariaDB-cll-lve
-- PHP Version: 8.1.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `groundin_stproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_table`
--

CREATE TABLE `admin_table` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `admin_table`
--

INSERT INTO `admin_table` (`id`, `username`, `password`) VALUES
(1, 'amita-12', 'smarthealth');

-- --------------------------------------------------------

--
-- Table structure for table `diet`
--

CREATE TABLE `diet` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `discrip` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `diet`
--

INSERT INTO `diet` (`id`, `title`, `discrip`, `date`, `time`) VALUES
(8, 'Best Indian Diet for Weight Loss', '<p style=\"margin-top: 0px; margin-bottom: 1.25em; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; font-size: 16px; line-height: inherit; font-family: Roboto, Helvetica, Arial, sans-serif; text-rendering: optimizelegibility; letter-spacing: normal; text-align: start; background-color: rgb(255, 255, 255);\"><span style=\"font-weight: 400;\">All you need to do is start eating right food. However, in India, this can feel like an insurmountable challenge, given our food culture and dietary habits. For instance, a typical Indian meal is high in carbohydrates and sugar â€“ we eat a lot of potatoes, rice, and sweets.</span></p><p style=\"margin-top: 0px; margin-bottom: 1.25em; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; font-size: 16px; line-height: inherit; font-family: Roboto, Helvetica, Arial, sans-serif; text-rendering: optimizelegibility; letter-spacing: normal; text-align: start; background-color: rgb(255, 255, 255);\"><span style=\"font-weight: 400;\">We also love our snacks and canâ€™t imagine a day without our fix of namkeens and bhujias. Even we encourage our friends and family into eating more, as a sign of hospitality and affection, and consider refusing, an extra helping a rebuff.</span></p><p style=\"margin-top: 0px; margin-bottom: 1.25em; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; font-size: 16px; line-height: inherit; font-family: Roboto, Helvetica, Arial, sans-serif; text-rendering: optimizelegibility; letter-spacing: normal; text-align: start; background-color: rgb(255, 255, 255);\"><img src=\"https://www.healthifyme.com/blog/wp-content/uploads/2023/01/shutterstock_1478169152-1-750x375.jpg\" alt=\"Best Indian Diet for Weight Loss\"></p><p style=\"margin-top: 0px; margin-bottom: 1.25em; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; font-size: 16px; line-height: inherit; font-family: Roboto, Helvetica, Arial, sans-serif; text-rendering: optimizelegibility; letter-spacing: normal; text-align: start; background-color: rgb(255, 255, 255);\"><span style=\"font-weight: 400;\">To top it all, weâ€™ve never embraced physical exercise as essential. So, it isnâ€™t a surprise that India is battling with a growing problem of obesity.</span></p>', '2023-04-27', '08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `age` int(11) NOT NULL,
  `sex` text NOT NULL,
  `specialization` text NOT NULL,
  `degree` text NOT NULL,
  `dob` date NOT NULL,
  `address` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`id`, `name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time`, `password`) VALUES
(2, 'aaaaaaaaaaaa', 'amitaschavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-21', '05:51:38', ''),
(3, 'aaaaaaaaaaaa', 'amitaschavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-24', '01:11:52', ''),
(4, 'AMITA SHARAD CHAVAN', 'amitaschavan.07@gmail.com', '09767107130', 99, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '06:12:36', ''),
(5, 'monika', 'amitaschavan.07@gmail.com', '07066042612', 44, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:47:58', ''),
(6, 'monika', 'amitaschavan.07@gmail.com', '07066042612', 99, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:49:30', ''),
(7, 'mmmm', 'chavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:51:52', ''),
(8, 'mmmm', 'chavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:54:01', ''),
(9, 'mmmm', 'chavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:54:24', ''),
(10, 'mmmm', 'chavan.07@gmail.com', '07066042612', 22, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:54:37', ''),
(11, 'moni', 'amitaschavan.07@gmail.com', '7066042612', 33, 'male', '', '', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:58:38', ''),
(12, 'piii', 'chavan.07@gmail.com', '07066042612', 33, 'male', 'Skin Care', 'MD', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:59:11', ''),
(13, 'piii', 'chavan.07@gmail.com', '07066042612', 33, 'male', 'Skin Care', 'MD', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '10:00:27', ''),
(14, 'muk', 'amitaschavan.07@gmail.com', '07066042612', 11, 'male', 'Cardiology', 'MS', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-26', '09:34:30', ''),
(15, 'rrr', 'rr@gmail.com', '07066042612', 44, 'male', 'Diagnosis', 'BNYS', '0000-00-00', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-26', '11:28:53', ''),
(18, 'ddd', 'dddd@ddd', 'dddd', 0, 'male', 'Numerology', 'MD', '0000-00-00', 'dddd', '2023-04-27', '12:02:54', ''),
(21, 'Mike', 'dfgdfgdfg@fgfgfg', '8795857485', 4554, 'male', 'Heart Surgery', 'MS', '2023-05-04', 'fdgfdgdfg', '2023-04-27', '09:23:37', '123');

-- --------------------------------------------------------

--
-- Table structure for table `exe`
--

CREATE TABLE `exe` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `discrip` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `exe`
--

INSERT INTO `exe` (`id`, `title`, `discrip`, `date`, `time`) VALUES
(27, 'dfgdg', 'dfgdfgdfg dgdfgdfg 7777777777777777777', '2023-04-27', '09:00:00'),
(28, 'dfgdg', 'dfgdfgdfg', '2023-04-27', '09:00:00'),
(26, 'Exercise: 7 benefits of regular physical activity', '<h3 style=\"-webkit-font-smoothing: antialiased; box-sizing: inherit; clear: both; font-family: \" proxima=\"\" nova\",=\"\" \"proxima=\"\" nova=\"\" fallback\",=\"\" sans-serif;=\"\" font-weight:=\"\" bold;=\"\" font-size:=\"\" 26px;=\"\" line-height:=\"\" 30px;=\"\" margin-bottom:=\"\" 20px;=\"\" margin-top:=\"\" 35px;=\"\" font-style:=\"\" normal;=\"\" font-variant-ligatures:=\"\" font-variant-caps:=\"\" letter-spacing:=\"\" normal;\"=\"\"><font color=\"#000000\">1. Lunges</font></h3><p style=\"-webkit-font-smoothing: antialiased; box-sizing: inherit; margin-bottom: 25px; margin-top: 25px; font-size: 18px; font-family: \" proxima=\"\" nova\",=\"\" \"proxima=\"\" nova=\"\" fallback\",=\"\" sans-serif;=\"\" font-style:=\"\" normal;=\"\" font-variant-ligatures:=\"\" font-variant-caps:=\"\" font-weight:=\"\" 400;=\"\" letter-spacing:=\"\" text-align:=\"\" start;\"=\"\"><font color=\"#000000\">Challenging your balance is an essential part of a well-rounded exercise routine. Lunges do just that, promoting functional movement while also increasing strength in your legs and&nbsp;<a href=\"https://www.healthline.com/health/exercise-fitness/how-to-stretch-glutes\" class=\"content-link css-5r4717\" style=\"-webkit-font-smoothing: antialiased; box-sizing: inherit; cursor: pointer; border-color: currentcolor;\">glutes</a>.<img src=\"https://www.jagranimages.com/images/newimg/29082022/29_08_2022-lungs_detoxification_exercises_f_23017492.jpg\" alt=\"Lungs Detoxification: à¤«à¥‡à¤«à¤¡à¤¼à¥‹à¤‚ à¤•à¥‹ à¤ªà¥‚à¤°à¥€ à¤¤à¤°à¤¹ à¤¸à¥‡ à¤¸à¤¾à¤« à¤”à¤° à¤¹à¥‡à¤²à¥à¤¦à¥€ à¤•à¤° à¤¦à¥‡à¤‚à¤—à¥€ à¤¯à¥‡  à¤à¤•à¥à¤¸à¤°à¤¸à¤¾à¤‡à¤œà¥‡à¤¸ - Lungs Detoxification These exercises will make the lungs  completely clean and healthy\" style=\"font-family: \" proxima=\"\" nova\",=\"\" \"proxima=\"\" nova=\"\" fallback\",=\"\" sans-serif;=\"\" font-size:=\"\" 18px;=\"\" font-style:=\"\" normal;=\"\" font-variant-ligatures:=\"\" font-variant-caps:=\"\" font-weight:=\"\" 400;\"=\"\"></font></p><p style=\"-webkit-font-smoothing: antialiased; box-sizing: inherit; margin-bottom: 25px; margin-top: 25px; font-size: 18px; font-family: \" proxima=\"\" nova\",=\"\" \"proxima=\"\" nova=\"\" fallback\",=\"\" sans-serif;=\"\" font-style:=\"\" normal;=\"\" font-variant-ligatures:=\"\" font-variant-caps:=\"\" font-weight:=\"\" 400;=\"\" letter-spacing:=\"\" text-align:=\"\" start;\"=\"\"><font color=\"#ffffff\"><br></font></p>', '2023-04-27', '08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `meeting`
--

CREATE TABLE `meeting` (
  `id` int(255) NOT NULL,
  `doctor_id` varchar(255) DEFAULT NULL,
  `patient_id` varchar(255) DEFAULT NULL,
  `topic` text DEFAULT NULL,
  `start_date` text DEFAULT NULL,
  `duration` text DEFAULT NULL,
  `type` text DEFAULT NULL,
  `password` text DEFAULT NULL,
  `meeting_id` text DEFAULT NULL,
  `join_url` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meeting`
--

INSERT INTO `meeting` (`id`, `doctor_id`, `patient_id`, `topic`, `start_date`, `duration`, `type`, `password`, `meeting_id`, `join_url`, `created_at`) VALUES
(1, '8795857485', '7066042612', 'test', '2023-04-28 07:52:00', '30', '2', 'SmG01Y', '87320698999', 'https://us05web.zoom.us/j/87320698999?pwd=MGVpUG5UbzBSaEI2VFlZTGhkUGdUdz09', '2023-04-28 10:22:27'),
(2, '09767107130', '7066042610', 'Abc', '2023-04-28 04:05:00', '12', '2', 'pZ8qSG', '83739674400', 'https://us05web.zoom.us/j/83739674400?pwd=YXczZ21yVDhxTG5QSU9NaFUrdWZ2QT09', '2023-04-28 10:35:22'),
(3, '8795857485', '7066042610', 'test 3', '2023-04-28 08:09:00', '30', '2', '7dEhqc', '83570871615', 'https://us05web.zoom.us/j/83570871615?pwd=SHI5dVhQb3NyM1M5a1d4LytCUGlTdz09', '2023-04-28 10:39:28');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `dob` date NOT NULL,
  `gender` text NOT NULL,
  `phone` text NOT NULL,
  `address` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`id`, `name`, `email`, `password`, `dob`, `gender`, `phone`, `address`, `date`, `time`) VALUES
(1, 'aaaaaaaaaaaa', 'amitaschavan.07@gmail.com', '1234', '2023-03-01', 'female', '7066042610', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-14', '06:31:42'),
(2, 'mmmm', 'chavan.07@gmail.com', 'hhhhh', '2023-03-01', 'female', '7066042612', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-24', '01:15:50'),
(3, 'aarti', 'chavan.07@gmail.com', 'sssss', '2023-03-13', 'female', '7066042612', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:13:07'),
(4, 'monika', 'amitaschavan.07@gmail.com', '1234', '2023-03-16', 'female', '7066042612', 'PLOT 7A GURU KRUPA SMRUTI VIHAR NEAR NEW RTO OFFICE', '2023-03-25', '09:40:22'),
(5, 'dddd', 'ddd@ddd.co', 'dfdf', '2023-04-18', 'other', '1234567899', 'dsfsdfsdf', '2023-04-27', '12:09:50'),
(6, 'dddd', 'ddd@ddd.co', 'dfdf', '2023-04-18', 'other', '1234567899', 'dsfsdfsdf', '2023-04-27', '12:10:08'),
(7, 'dddd', 'ddd@ddd.co', 'dfdf', '2023-04-18', 'other', '1234567899', 'dsfsdfsdf', '2023-04-27', '12:10:20'),
(8, 'Ttt', 'errr@ghh.com', 'pass', '2023-04-28', 'female', '1234567899', 'Fhghh', '2023-04-28', '04:00:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_table`
--
ALTER TABLE `admin_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diet`
--
ALTER TABLE `diet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exe`
--
ALTER TABLE `exe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meeting`
--
ALTER TABLE `meeting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_table`
--
ALTER TABLE `admin_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `diet`
--
ALTER TABLE `diet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `exe`
--
ALTER TABLE `exe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `meeting`
--
ALTER TABLE `meeting`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
