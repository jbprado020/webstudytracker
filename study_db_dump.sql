-- Study Tracker database dump
-- Create database and table for import
CREATE DATABASE IF NOT EXISTS `study_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `study_db`;

-- Table structure for table `studies`
CREATE TABLE IF NOT EXISTS `studies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `study_date` date NOT NULL,
  `duration` int NOT NULL COMMENT 'duration in minutes',
  `notes` text,
  `image` varchar(512) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO `studies` (`title`, `subject`, `study_date`, `duration`, `notes`, `image`) VALUES
('Intro to Algebra', 'Mathematics', '2026-05-10', 60, 'Reviewed linear equations and practice problems.', NULL),
('Cell Biology Notes', 'Biology', '2026-05-11', 45, 'Read chapter on cell structure and made flashcards.', NULL),
('Spanish Vocab', 'Languages', '2026-05-12', 30, 'Memorized 50 new words.', NULL);

-- End of dump
