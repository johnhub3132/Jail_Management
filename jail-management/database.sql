-- Database creation
CREATE DATABASE IF NOT EXISTS `jail_management`;
USE `jail_management`;

-- Users table (for admin login)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password is md5 for 'admin123' as an example, but we'll use a simple plain text or hash depending on preference. Let's use MD5 for some basic security or simple string for beginner friendliness. Prompt says default username: admin, default password: admin123. We will just store it plainly or using password_hash. Let's use MD5 just to be slightly better than plain text, or plain text if it's super beginner friendly. Let's use plain text since it's a beginner presentation, but ideally password_hash. Let's use password_hash in PHP, which means we generate the hash. To make it simple for the sql, let's insert MD5 and in PHP we will use md5() to verify, OR just plain text. I'll use plain text for absolute simplicity in explanation to beginners: admin123)
INSERT INTO `users` (`username`, `password`) VALUES ('admin', 'admin123');

-- Officers table
CREATE TABLE IF NOT EXISTS `officers` (
  `officer_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `rank` varchar(50) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`officer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert dummy data for officers
INSERT INTO `officers` (`officer_id`, `full_name`, `rank`, `phone_number`, `email`) VALUES
('OFF-001', 'John Doe', 'Captain', '555-0101', 'jdoe@jail.local'),
('OFF-002', 'Jane Smith', 'Lieutenant', '555-0102', 'jsmith@jail.local'),
('OFF-003', 'Mike Johnson', 'Sergeant', '555-0103', 'mjohnson@jail.local'),
('OFF-004', 'Emily Davis', 'Corporal', '555-0104', 'edavis@jail.local'),
('OFF-005', 'Robert Wilson', 'Officer', '555-0105', 'rwilson@jail.local');

-- Prisoners table
CREATE TABLE IF NOT EXISTS `prisoners` (
  `prisoner_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `age` int(11) NOT NULL,
  `crime_committed` text NOT NULL,
  `sentence_duration` varchar(100) NOT NULL,
  `date_admitted` date NOT NULL,
  `release_date` date NOT NULL,
  `status` enum('Active','Released') NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`prisoner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert dummy data for prisoners
INSERT INTO `prisoners` (`prisoner_id`, `full_name`, `gender`, `age`, `crime_committed`, `sentence_duration`, `date_admitted`, `release_date`, `status`) VALUES
('PR-001', 'James Brown', 'Male', 35, 'Robbery', '5 Years', '2022-01-15', '2027-01-15', 'Active'),
('PR-002', 'Maria Garcia', 'Female', 28, 'Fraud', '2 Years', '2023-05-20', '2025-05-20', 'Active'),
('PR-003', 'William Jones', 'Male', 42, 'Assault', '3 Years', '2021-11-10', '2024-11-10', 'Active'),
('PR-004', 'Linda Martinez', 'Female', 31, 'Embezzlement', '4 Years', '2020-02-14', '2024-02-14', 'Released'),
('PR-005', 'David Miller', 'Male', 50, 'Tax Evasion', '1 Year', '2023-08-01', '2024-08-01', 'Active'),
('PR-006', 'Susan Taylor', 'Female', 25, 'Vandalism', '6 Months', '2024-01-10', '2024-07-10', 'Active'),
('PR-007', 'Richard Anderson', 'Male', 45, 'Burglary', '4 Years', '2021-03-22', '2025-03-22', 'Active'),
('PR-008', 'Jessica Thomas', 'Female', 38, 'Identity Theft', '3 Years', '2022-09-05', '2025-09-05', 'Active'),
('PR-009', 'Charles Jackson', 'Male', 29, 'Grand Theft Auto', '5 Years', '2019-12-01', '2024-12-01', 'Active'),
('PR-010', 'Sarah White', 'Female', 33, 'Shoplifting', '1 Year', '2023-04-18', '2024-04-18', 'Released');
