-- ============================================================
-- Online Doctor Appointment Management System
-- Database: doctor_system
-- Created for: BCA Final Year Project
-- ============================================================

CREATE DATABASE IF NOT EXISTS doctor_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE doctor_system;

-- ============================================================
-- Table: admins
-- Stores admin login credentials
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,          -- bcrypt hashed
  `phone`      VARCHAR(20) DEFAULT NULL,
  `image`      VARCHAR(255) DEFAULT 'default.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: departments
-- Medical specializations / departments
-- ============================================================
CREATE TABLE IF NOT EXISTS `departments` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: doctors
-- Stores doctor information linked to a department
-- ============================================================
CREATE TABLE IF NOT EXISTS `doctors` (
  `id`              INT(11) NOT NULL AUTO_INCREMENT,
  `department_id`   INT(11) NOT NULL,
  `name`            VARCHAR(100) NOT NULL,
  `email`           VARCHAR(100) NOT NULL UNIQUE,
  `password`        VARCHAR(255) NOT NULL,
  `phone`           VARCHAR(20) DEFAULT NULL,
  `specialization`  VARCHAR(150) DEFAULT NULL,
  `qualification`   VARCHAR(200) DEFAULT NULL,
  `experience`      INT(3) DEFAULT 0,           -- years
  `fee`             DECIMAL(10,2) DEFAULT 0.00,
  `image`           VARCHAR(255) DEFAULT 'default.png',
  `bio`             TEXT DEFAULT NULL,
  `status`          ENUM('active','inactive') DEFAULT 'active',
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: doctor_schedules
-- Stores available timings set by doctors
-- ============================================================
CREATE TABLE IF NOT EXISTS `doctor_schedules` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `doctor_id`  INT(11) NOT NULL,
  `day`        ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time`   TIME NOT NULL,
  `slot_duration` INT(3) DEFAULT 30,            -- minutes per slot
  `is_available`  TINYINT(1) DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: patients
-- Stores patient registration data
-- ============================================================
CREATE TABLE IF NOT EXISTS `patients` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `email`       VARCHAR(100) NOT NULL UNIQUE,
  `password`    VARCHAR(255) NOT NULL,
  `phone`       VARCHAR(20) DEFAULT NULL,
  `dob`         DATE DEFAULT NULL,
  `gender`      ENUM('Male','Female','Other') DEFAULT NULL,
  `blood_group` VARCHAR(5) DEFAULT NULL,
  `address`     TEXT DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT 'default.png',
  `status`      ENUM('active','inactive') DEFAULT 'active',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: appointments
-- Core appointment booking table
-- ============================================================
CREATE TABLE IF NOT EXISTS `appointments` (
  `id`             INT(11) NOT NULL AUTO_INCREMENT,
  `doctor_id`      INT(11) NOT NULL,
  `patient_id`     INT(11) NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `reason`         TEXT DEFAULT NULL,
  `status`         ENUM('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
  `admin_note`     TEXT DEFAULT NULL,
  `doctor_note`    TEXT DEFAULT NULL,
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`doctor_id`)  REFERENCES `doctors`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  -- Prevent duplicate booking: same doctor, date, time
  UNIQUE KEY `no_duplicate` (`doctor_id`, `appointment_date`, `appointment_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: prescriptions
-- Prescriptions written by doctors for appointments
-- ============================================================
CREATE TABLE IF NOT EXISTS `prescriptions` (
  `id`             INT(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` INT(11) NOT NULL,
  `doctor_id`      INT(11) NOT NULL,
  `patient_id`     INT(11) NOT NULL,
  `medicines`      TEXT DEFAULT NULL,
  `instructions`   TEXT DEFAULT NULL,
  `diagnosis`      TEXT DEFAULT NULL,
  `file_path`      VARCHAR(255) DEFAULT NULL,   -- uploaded PDF if any
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`)      REFERENCES `doctors`(`id`)      ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`)     REFERENCES `patients`(`id`)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: feedback
-- Patient feedback / reviews for doctors
-- ============================================================
CREATE TABLE IF NOT EXISTS `feedback` (
  `id`             INT(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` INT(11) NOT NULL,
  `doctor_id`      INT(11) NOT NULL,
  `patient_id`     INT(11) NOT NULL,
  `rating`         TINYINT(1) NOT NULL DEFAULT 5,  -- 1 to 5 stars
  `message`        TEXT DEFAULT NULL,
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`)      REFERENCES `doctors`(`id`)      ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`)     REFERENCES `patients`(`id`)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin (password: Admin@123)
INSERT INTO `admins` (`name`, `email`, `password`, `phone`) VALUES
('System Admin', 'admin@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210');

-- Departments
INSERT INTO `departments` (`name`, `description`) VALUES
('Cardiology',      'Heart and cardiovascular system specialists'),
('Neurology',       'Brain, spine and nervous system specialists'),
('Orthopedics',     'Bone, joint and muscle specialists'),
('Pediatrics',      'Child health and development specialists'),
('Dermatology',     'Skin, hair and nail specialists'),
('General Medicine','Primary care and general health specialists'),
('Gynecology',      'Female reproductive health specialists'),
('Ophthalmology',   'Eye care specialists');

-- Doctors (password: Doctor@123)
INSERT INTO `doctors` (`department_id`, `name`, `email`, `password`, `phone`, `specialization`, `qualification`, `experience`, `fee`, `bio`) VALUES
(1, 'Dr. Rajesh Kumar',    'rajesh@medislot.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000001', 'Cardiologist',   'MBBS, MD (Cardiology)', 12, 800.00,  'Expert in interventional cardiology with 12 years of experience.'),
(2, 'Dr. Priya Singh',     'priya@medislot.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000002', 'Neurologist',    'MBBS, DM (Neurology)',  10, 900.00,  'Specialist in epilepsy, stroke and movement disorders.'),
(3, 'Dr. Amit Sharma',     'amit@medislot.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000003', 'Orthopedic',     'MBBS, MS (Ortho)',      8,  700.00,  'Specializes in joint replacement and sports injuries.'),
(4, 'Dr. Sneha Patel',     'sneha@medislot.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000004', 'Pediatrician',   'MBBS, MD (Pediatrics)', 6,  500.00,  'Dedicated to child health from newborn to adolescence.'),
(5, 'Dr. Rohit Verma',     'rohit@medislot.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000005', 'Dermatologist',  'MBBS, DVD',             5,  600.00,  'Expert in skin disorders, cosmetic dermatology and hair loss.'),
(6, 'Dr. Meena Joshi',     'meena@medislot.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000006', 'General Physician','MBBS, MD',            15, 400.00,  'Primary care physician focused on preventive medicine.');

-- Doctor Schedules
INSERT INTO `doctor_schedules` (`doctor_id`, `day`, `start_time`, `end_time`, `slot_duration`) VALUES
(1, 'Monday',    '09:00:00', '17:00:00', 30),
(1, 'Wednesday', '09:00:00', '17:00:00', 30),
(1, 'Friday',    '09:00:00', '13:00:00', 30),
(2, 'Tuesday',   '10:00:00', '18:00:00', 30),
(2, 'Thursday',  '10:00:00', '18:00:00', 30),
(3, 'Monday',    '08:00:00', '14:00:00', 30),
(3, 'Tuesday',   '08:00:00', '14:00:00', 30),
(3, 'Saturday',  '09:00:00', '12:00:00', 30),
(4, 'Monday',    '09:00:00', '16:00:00', 30),
(4, 'Wednesday', '09:00:00', '16:00:00', 30),
(4, 'Friday',    '09:00:00', '16:00:00', 30),
(5, 'Tuesday',   '11:00:00', '19:00:00', 30),
(5, 'Thursday',  '11:00:00', '19:00:00', 30),
(5, 'Saturday',  '10:00:00', '15:00:00', 30),
(6, 'Monday',    '08:00:00', '20:00:00', 15),
(6, 'Tuesday',   '08:00:00', '20:00:00', 15),
(6, 'Wednesday', '08:00:00', '20:00:00', 15),
(6, 'Thursday',  '08:00:00', '20:00:00', 15),
(6, 'Friday',    '08:00:00', '20:00:00', 15);

-- Patients (password: Patient@123)
INSERT INTO `patients` (`name`, `email`, `password`, `phone`, `dob`, `gender`, `blood_group`, `address`) VALUES
('Arjun Mehta',   'arjun@patient.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9111111101', '1995-06-15', 'Male',   'B+',  'Mumbai, Maharashtra'),
('Kavya Reddy',   'kavya@patient.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9111111102', '1998-03-22', 'Female', 'O+',  'Hyderabad, Telangana'),
('Suresh Nair',   'suresh@patient.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9111111103', '1990-11-07', 'Male',   'A+',  'Kochi, Kerala');

-- Sample Appointments
INSERT INTO `appointments` (`doctor_id`, `patient_id`, `appointment_date`, `appointment_time`, `reason`, `status`) VALUES
(1, 1, '2026-05-05', '10:00:00', 'Chest pain and shortness of breath',      'approved'),
(2, 2, '2026-05-06', '11:00:00', 'Frequent headaches and dizziness',         'pending'),
(6, 3, '2026-05-04', '09:15:00', 'Routine check-up and fever',               'completed'),
(3, 1, '2026-04-28', '08:30:00', 'Knee pain after sports injury',            'completed'),
(5, 2, '2026-05-08', '12:00:00', 'Skin rash and itching',                    'pending');

-- Sample Prescriptions
INSERT INTO `prescriptions` (`appointment_id`, `doctor_id`, `patient_id`, `medicines`, `instructions`, `diagnosis`) VALUES
(3, 6, 3, 'Paracetamol 500mg (TDS), Cetirizine 10mg (OD)', 'Take after meals. Rest for 2 days. Drink plenty of water.', 'Viral fever with mild cold'),
(4, 3, 1, 'Diclofenac Sodium 50mg (BD), Omeprazole 20mg (OD)', 'Apply ice pack 3 times daily. Avoid strenuous activity for 2 weeks.', 'Grade 1 ligament sprain - left knee');

-- Sample Feedback
INSERT INTO `feedback` (`appointment_id`, `doctor_id`, `patient_id`, `rating`, `message`) VALUES
(3, 6, 3, 5, 'Excellent doctor! Very thorough and patient. Explained everything clearly.'),
(4, 3, 1, 4, 'Good experience. Treatment was effective. Slight wait time.');
