-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 01:37 AM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `barrowed`
--

CREATE TABLE `barrowed` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `borrow_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barrowed`
--

INSERT INTO `barrowed` (`id`, `user_id`, `book_id`, `book_title`, `quantity`, `borrow_date`) VALUES
(1, 9, 3, 'Web Development with HTML & CSS', 1, '2025-03-30 19:10:57'),
(2, 9, 4, 'Data Structures and Algorithms', 1, '2025-03-30 19:11:05'),
(3, 9, 8, 'Inorganic Chemistry', 1, '2025-03-30 19:38:22'),
(4, 9, 4, 'Data Structures and Algorithms', 5, '2025-03-30 19:39:13'),
(5, 20, 7, 'Physical Chemistry', 1, '2025-03-30 21:18:03'),
(6, 20, 2, 'Understanding Python', 1, '2025-03-30 21:21:40'),
(7, 9, 3, 'Web Development with HTML & CSS', 1, '2025-03-31 03:16:35');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `published_year` int(11) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `description`, `image`, `author`, `published_year`, `isbn`) VALUES
(1, 'The Great Gatsby', NULL, '', NULL, NULL, NULL),
(2, '1984', NULL, '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `borrow_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed_books`
--

INSERT INTO `borrowed_books` (`id`, `user_id`, `book_id`, `quantity`, `borrow_date`) VALUES
(13, 18, 1, 1, '2025-03-26 11:27:50');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `synopsis` text NOT NULL,
  `author` varchar(100) NOT NULL,
  `published` year(4) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `image` varchar(255) NOT NULL,
  `tags` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `synopsis`, `author`, `published`, `isbn`, `image`, `tags`) VALUES
(1, 'Java Essentials', 'Your ultimate guide to mastering the fundamentals of Java programming. From the basics of syntax to advanced concepts such as object-oriented programming, this book covers everything you need to become proficient in Java. Dive into hands-on examples and exercises designed to enhance your coding skills, and unlock the potential of the Java platform in building modern applications.', 'John Doe', '2023', '978-1-234-56789-0', 'css/img/java.jfif', 'Programming, Education, Technology'),
(2, 'Understanding Python', 'A comprehensive guide to understanding the core concepts of Python programming language, including data structures, algorithms, and real-world applications.', 'Jane Smith', '2022', '978-0-9876543-2-1', 'css/img/python.jpg', 'Programming, Technology, Python'),
(3, 'Web Development with HTML & CSS', 'Learn how to build responsive and accessible websites using HTML and CSS, step by step.', 'Alice Johnson', '2021', '978-1-234-56789-1', 'css/img/webdev.jpg', 'Web Development, HTML, CSS'),
(4, 'Data Structures and Algorithms', 'Data Structures and Algorithms provides comprehensive coverage of data structures and algorithms, essential for every programmer. This book introduces both basic and advanced concepts and includes real-world applications and coding examples.', 'Jane Smith', '2023', '978-1-234-56789-1', 'css/img/data.jpg', 'Programming, Education, Technology'),
(6, 'Organic Chemistry', 'Organic Chemistry explores the fundamental concepts of organic chemistry, including structure, nomenclature, reaction mechanisms, and stereochemistry. It provides a comprehensive overview essential for understanding advanced topics in chemistry.', 'Johnathan Adams', '2023', '978-1-234-56789-2', 'css/img/ORGANIC1.jpg', 'Chemistry, Education, Science'),
(7, 'Physical Chemistry', 'Physical Chemistry provides an in-depth understanding of the principles of thermodynamics, kinetics, and quantum mechanics. This book combines theory with practical applications, including topics such as chemical equilibrium, phase behavior, and reaction mechanisms.', 'Emily Turner', '2023', '978-1-234-56789-3', 'css/img/phchm1.jfif', 'Chemistry, Education, Science'),
(8, 'Inorganic Chemistry', 'Inorganic Chemistry covers the fundamentals of chemical reactions and properties of inorganic compounds, including coordination chemistry, organometallics, and bioinorganic chemistry. This book is an essential resource for students and professionals exploring the diversity of inorganic materials.', 'Rachel Green', '2023', '978-1-234-56789-4', 'css/img/inoro1.jpg', 'Chemistry, Education, Science'),
(9, 'Analytical Chemistry', 'Analytical Chemistry focuses on the techniques and methodologies used in the analysis of chemical compounds. Coverage includes qualitative and quantitative analysis, spectroscopy, chromatography, and electrochemical analysis, equipping readers with essential tools for chemical research.', 'Michael Johnson', '2023', '978-1-234-56789-5', 'css/img/ana1.jpg', 'Chemistry, Education, Science'),
(10, 'Management Information Systems', 'Management Information Systems provides a comprehensive understanding of how information systems are used in business environments. This book explores the strategic use of technology, information management, and the role of MIS in decision-making processes.', 'Laura Smith', '2023', '978-1-234-56789-6', 'css/img/mangment.jfif', 'Business, Management, Information Technology'),
(11, 'Business Analysis', 'Business Analysis introduces the core concepts and techniques necessary for successful business analysis. This book discusses the role of business analysts, requirements gathering, and the use of business analysis tools to drive effective decision making.', 'George Thompson', '2023', '978-1-234-56789-7', 'css/img/buss.jpg', 'Business, Analysis, Management'),
(12, 'Information Technology for Managers', 'Information Technology for Managers covers the essentials of IT management, including data management, software development, and the impact of technology on business.', 'Sandra Wilson', '2023', '978-1-234-56789-8', 'css/img/it.jpg', 'Information Technology, Management, Business'),
(13, 'Database Management Systems', 'Database Management Systems provides an in-depth understanding of database design, implementation, and management, covering SQL, database architecture, and data modeling.', 'William Brown', '2023', '978-1-234-56789-9', 'css/img/database.jfif', 'Database, Information Technology, Computer Science');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(9, 'admin', 'admin@gmail.com', '$2y$10$FyhJmeqpCgsa0/.GIWdZmOuYCtDpniWg7PYW//qcOgB0GZ05gHI7C'),
(10, 'admin', 'admin@gmail.com', '$2y$10$1RhGdVcm9vawrPyos.nI4uyzhAlO2xSbLZFyCKEAh/tSOMopr.aAG'),
(11, 'admin', 'admin@gmail.com', '$2y$10$93aX.THwyMjc825wcLwj7.tRbiqccBnsGfroDBH410Eg5z8VtT7Rq'),
(12, 'admin', 'admin@gmail.com', '$2y$10$oHoQlTO7mnSHepyLM5qmrel8UczlD7E5h20u/a/CknzQoIfCWhXyS'),
(13, 'ss', 'losh950@gmail.com', '$2y$10$fRKQtTblIRm/cy6oUhkRx.GVDItjunVpU78y5ok9sd1aEIs7Z8bWm'),
(14, 'rot', 'losh950@gmail.com', '$2y$10$xjosyX81zCJ3AbUF5H3buu2GIoVL7vxRqMJaES2Og7VinUxJ0ltmq'),
(15, 'john_doe', '', ''),
(16, 'jane_doe', '', ''),
(17, 'as', '', ''),
(18, '', '', ''),
(19, 'aa', 'losh950@gmail.com', '$2y$10$pVSAGi5NhwlFnVnXudHmA.Xlrt.HHZ4E9zlTpFJpssCtY9EeKOQiu'),
(20, 'Mazz', 'a@a.com', '$2y$10$1okWqh.ptxWSeGSfdT0FheL5D3nzC40dncV3MqCk3ROkumtCmWgaK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barrowed`
--
ALTER TABLE `barrowed`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `barrowed`
--
ALTER TABLE `barrowed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barrowed`
--
ALTER TABLE `barrowed`
  ADD CONSTRAINT `barrowed_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `barrowed_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    submission_date DATETIME NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    admin_notes TEXT
);