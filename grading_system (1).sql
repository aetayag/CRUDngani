-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 21, 2025 at 06:11 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grading_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

DROP TABLE IF EXISTS `sections`;
CREATE TABLE IF NOT EXISTS `sections` (
  `section` varchar(50) NOT NULL,
  `grade_level` varchar(50) NOT NULL,
  `school_year` varchar(9) NOT NULL,
  PRIMARY KEY (`section`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`section`, `grade_level`, `school_year`) VALUES
('Lily', 'G9', '2024-2025'),
('Rose', 'G9', '2024-2025');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `student_id` int NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `section` varchar(50) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  KEY `fk_student_section` (`section`),
  KEY `fk_student_subject` (`subject_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `fullname`, `section`, `gender`, `age`, `birthdate`, `subject_id`) VALUES
(1001, 'Rayzel', 'G9-Lily', 'Female', 21, '2004-01-20', 1),
(1002, 'Kevin', 'G9-Rose', 'Male', 19, '2006-05-12', 2);

--
-- Triggers `students`
--
DROP TRIGGER IF EXISTS `auto_assign_subject`;
DELIMITER $$
CREATE TRIGGER `auto_assign_subject` BEFORE INSERT ON `students` FOR EACH ROW BEGIN
    -- Example: automatically assign the first subject
    IF NEW.subject_id IS NULL THEN
        SET NEW.subject_id = (
            SELECT subject_id FROM subjects ORDER BY subject_id LIMIT 1
        );
    END IF;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `auto_match_subject`;
DELIMITER $$
CREATE TRIGGER `auto_match_subject` BEFORE INSERT ON `students` FOR EACH ROW BEGIN
  IF NEW.subject_id IS NULL THEN
    SET NEW.subject_id = (
      SELECT subject_id 
      FROM subjects 
      WHERE section = NEW.section
      LIMIT 1
    );
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `student_subjects`
--

DROP TABLE IF EXISTS `student_subjects`;
CREATE TABLE IF NOT EXISTS `student_subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `subject_id` (`subject_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

DROP TABLE IF EXISTS `subject`;
CREATE TABLE IF NOT EXISTS `subject` (
  `subject_id` int NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `section` varchar(50) DEFAULT NULL,
  `teacher_id` int DEFAULT NULL,
  PRIMARY KEY (`subject_id`),
  KEY `section_id` (`section`),
  KEY `teacher_id` (`teacher_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_name`, `section`, `teacher_id`) VALUES
(1, 'math', 'Lily', 2208654),
(2, 'English', 'Rose', 2208654),
(3, 'Science', 'G8-rose', 225841);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `teacher_id` int NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `section` varchar(50) DEFAULT NULL,
  `contact_no` varchar(12) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `advisory_class` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`teacher_id`),
  KEY `fk_teacher_section` (`section`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `fullname`, `email`, `birthdate`, `gender`, `section`, `contact_no`, `password`, `advisory_class`) VALUES
(2208654, 'Juan Dela Cruz', 'abbatesteron@example.com', '1985-03-15', 'Male', '1', '09171234567', 'ae`11', 'G9 Sampaguita'),
(225841, 'arianne paula tayag esteron', 'ae@gmail.com', '2000-01-11', 'Female', 'Sunflower', '0984651320', '$2y$10$/LErxdvyx51NYmBvZ9ftcelfL4pCySlLfe1xTeRhC0qFYVBf6M2BG', 'G9-Lily');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subject_section`
--

DROP TABLE IF EXISTS `teacher_subject_section`;
CREATE TABLE IF NOT EXISTS `teacher_subject_section` (
  `teacher_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `section` varchar(50) NOT NULL,
  `schedule_day` varchar(50) DEFAULT NULL,
  `schedule_time` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`teacher_id`,`subject_id`,`section`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teacher_subject_section`
--

INSERT INTO `teacher_subject_section` (`teacher_id`, `subject_id`, `section`, `schedule_day`, `schedule_time`) VALUES
(2208654, 1, 'G8-Lily', 'Tuesday', '8:00- 9:00'),
(2208654, 2, 'G8-rose', 'Monday', '10:00- 11:00'),
(225841, 3, 'G8-rose', 'Monday', '1:00-2:00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
