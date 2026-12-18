-- ============================================================
-- Migration V2: Hospitals, Doctor Locations, New Doctors (Idempotent)
-- Run this AFTER the initial doctor_system.sql import
-- ============================================================

USE doctor_system;

-- ============================================================
-- Add gender column to doctors table
-- ============================================================
ALTER TABLE `doctors` ADD COLUMN IF NOT EXISTS `gender` ENUM('Male','Female') DEFAULT 'Male' AFTER `name`;

-- Update existing doctors with gender
UPDATE doctors SET gender='Male'   WHERE name IN ('Dr. Rajesh Kumar','Dr. Amit Sharma','Dr. Rohit Verma');
UPDATE doctors SET gender='Female' WHERE name IN ('Dr. Priya Singh','Dr. Sneha Patel','Dr. Meena Joshi');

-- ============================================================
-- Table: hospitals
-- ============================================================
CREATE TABLE IF NOT EXISTS `hospitals` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(200) NOT NULL,
  `address`    TEXT DEFAULT NULL,
  `phone`      VARCHAR(20) DEFAULT NULL,
  `type`       ENUM('hospital','clinic') DEFAULT 'hospital',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: doctor_locations
-- Links doctors to hospitals/clinics with day & time info
-- ============================================================
CREATE TABLE IF NOT EXISTS `doctor_locations` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `doctor_id`     INT(11) NOT NULL,
  `hospital_id`   INT(11) NOT NULL,
  `day`           ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time`    TIME NOT NULL,
  `end_time`      TIME NOT NULL,
  `slot_duration`  INT(3) DEFAULT 30,
  `is_available`   TINYINT(1) DEFAULT 1,
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`doctor_id`)   REFERENCES `doctors`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`hospital_id`) REFERENCES `hospitals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- New Departments (Specializations)
-- ============================================================
INSERT INTO `departments` (`name`, `description`)
SELECT * FROM (
  SELECT 'Psychiatry' AS name, 'Mental health and behavioral disorder specialists' AS description UNION ALL
  SELECT 'ENT', 'Ear, Nose and Throat specialists' UNION ALL
  SELECT 'Urology', 'Urinary tract and male reproductive system specialists' UNION ALL
  SELECT 'Oncology', 'Cancer diagnosis and treatment specialists' UNION ALL
  SELECT 'Pulmonology', 'Lung and respiratory system specialists' UNION ALL
  SELECT 'Dental', 'Oral health, teeth and gum specialists'
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM departments WHERE name = tmp.name
);

-- ============================================================
-- Seed: Hospitals & Clinics
-- ============================================================
INSERT INTO `hospitals` (`name`, `address`, `phone`, `type`)
SELECT * FROM (
  SELECT 'Apollo Multispeciality Hospital' AS name, '21 Greams Road, Chennai, Tamil Nadu' AS address, '044-28290200' AS phone, 'hospital' AS type UNION ALL
  SELECT 'City Care Hospital', '15 MG Road, Bengaluru, Karnataka', '080-41234567', 'hospital' UNION ALL
  SELECT 'Lifeline Medical Centre', '8 Park Street, Kolkata, West Bengal', '033-22456789', 'hospital' UNION ALL
  SELECT 'Dr. Rajesh Kumar Cardiology Clinic', '45 Sector 12, Dwarka, New Delhi', '011-28001001', 'clinic' UNION ALL
  SELECT 'Dr. Priya Singh Neuro Clinic', '78 Banjara Hills, Hyderabad, Telangana', '040-23456001', 'clinic' UNION ALL
  SELECT 'Dr. Amit Sharma Ortho Care', '33 FC Road, Pune, Maharashtra', '020-25001001', 'clinic' UNION ALL
  SELECT 'Dr. Sneha Patel Child Care Clinic', '12 SG Highway, Ahmedabad, Gujarat', '079-26001001', 'clinic' UNION ALL
  SELECT 'Dr. Rohit Verma Skin & Hair Clinic', '56 Civil Lines, Jaipur, Rajasthan', '0141-2700101', 'clinic' UNION ALL
  SELECT 'Dr. Meena Joshi Family Clinic', '90 Anna Nagar, Chennai, Tamil Nadu', '044-26001001', 'clinic'
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM hospitals WHERE name = tmp.name
);

-- ============================================================
-- New Doctors (password: password → same bcrypt hash)
-- ============================================================
INSERT INTO `doctors` (`department_id`, `name`, `gender`, `email`, `password`, `phone`, `specialization`, `qualification`, `experience`, `fee`, `bio`)
SELECT * FROM (
  SELECT (SELECT id FROM departments WHERE name='Psychiatry') AS department_id, 'Dr. Ananya Gupta' AS name, 'Female' AS gender, 'ananya@medislot.com' AS email, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' AS password, '9000000007' AS phone, 'Psychiatrist' AS specialization, 'MBBS, MD (Psychiatry)' AS qualification, 8 AS experience, 750.00 AS fee, 'Specializes in anxiety, depression and cognitive behavioral therapy.' AS bio UNION ALL
  SELECT (SELECT id FROM departments WHERE name='ENT'), 'Dr. Vikram Rao', 'Male', 'vikram@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000008', 'ENT Specialist', 'MBBS, MS (ENT)', 10, 650.00, 'Expert in sinus surgery, hearing disorders and tonsillectomy.' UNION ALL
  SELECT (SELECT id FROM departments WHERE name='Urology'), 'Dr. Sanjay Mehta', 'Male', 'sanjay@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000009', 'Urologist', 'MBBS, MCh (Urology)', 12, 900.00, 'Specialist in kidney stones, prostate issues and minimally invasive surgery.' UNION ALL
  SELECT (SELECT id FROM departments WHERE name='Oncology'), 'Dr. Kavitha Nair', 'Female', 'kavitha@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000010', 'Oncologist', 'MBBS, DM (Oncology)', 15, 1200.00, 'Leading oncologist with expertise in breast cancer and immunotherapy.' UNION ALL
  SELECT (SELECT id FROM departments WHERE name='Pulmonology'), 'Dr. Arjun Desai', 'Male', 'arjund@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000011', 'Pulmonologist', 'MBBS, MD (Pulmonology)', 7, 700.00, 'Specialist in asthma, COPD, sleep apnea and respiratory infections.' UNION ALL
  SELECT (SELECT id FROM departments WHERE name='Dental'), 'Dr. Neha Sharma', 'Female', 'neha@medislot.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9000000012', 'Dentist', 'BDS, MDS (Orthodontics)', 6, 500.00, 'Expert in braces, dental implants, root canals and cosmetic dentistry.'
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM doctors WHERE email = tmp.email
);

-- ============================================================
-- Doctor-Location Assignments (Hospital + Personal Clinic)
-- ============================================================
INSERT INTO `doctor_locations` (`doctor_id`, `hospital_id`, `day`, `start_time`, `end_time`, `slot_duration`)
SELECT * FROM (
  -- Dr. Rajesh Kumar (email: rajesh@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='rajesh@medislot.com') AS doctor_id, (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital') AS hospital_id, 'Monday' AS day, '09:00:00' AS start_time, '17:00:00' AS end_time, 30 AS slot_duration UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='rajesh@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Wednesday', '09:00:00', '17:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='rajesh@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Rajesh Kumar Cardiology Clinic'), 'Friday', '09:00:00', '13:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='rajesh@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Rajesh Kumar Cardiology Clinic'), 'Saturday', '10:00:00', '14:00:00', 30 UNION ALL
  
  -- Dr. Priya Singh (email: priya@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='priya@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Tuesday', '10:00:00', '18:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='priya@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Thursday', '10:00:00', '18:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='priya@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Priya Singh Neuro Clinic'), 'Saturday', '09:00:00', '13:00:00', 30 UNION ALL
  
  -- Dr. Amit Sharma (email: amit@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='amit@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Monday', '08:00:00', '14:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='amit@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Tuesday', '08:00:00', '14:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='amit@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Amit Sharma Ortho Care'), 'Saturday', '09:00:00', '12:00:00', 30 UNION ALL
  
  -- Dr. Sneha Patel (email: sneha@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='sneha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Monday', '09:00:00', '16:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='sneha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Wednesday', '09:00:00', '16:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='sneha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Friday', '09:00:00', '16:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='sneha@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Sneha Patel Child Care Clinic'), 'Saturday', '10:00:00', '14:00:00', 30 UNION ALL
  
  -- Dr. Rohit Verma (email: rohit@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='rohit@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Tuesday', '11:00:00', '19:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='rohit@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Thursday', '11:00:00', '19:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='rohit@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Rohit Verma Skin & Hair Clinic'), 'Saturday', '10:00:00', '15:00:00', 30 UNION ALL
  
  -- Dr. Meena Joshi (email: meena@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Monday', '08:00:00', '20:00:00', 15 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Tuesday', '08:00:00', '20:00:00', 15 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Wednesday', '08:00:00', '20:00:00', 15 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Thursday', '08:00:00', '20:00:00', 15 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Friday', '08:00:00', '20:00:00', 15 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='meena@medislot.com'), (SELECT id FROM hospitals WHERE name='Dr. Meena Joshi Family Clinic'), 'Saturday', '09:00:00', '14:00:00', 15 UNION ALL
  
  -- Dr. Ananya Gupta (email: ananya@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='ananya@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Monday', '10:00:00', '17:00:00', 45 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='ananya@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Wednesday', '10:00:00', '17:00:00', 45 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='ananya@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Friday', '10:00:00', '16:00:00', 45 UNION ALL
  
  -- Dr. Vikram Rao (email: vikram@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='vikram@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Tuesday', '09:00:00', '17:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='vikram@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Thursday', '09:00:00', '17:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='vikram@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Saturday', '09:00:00', '13:00:00', 30 UNION ALL
  
  -- Dr. Sanjay Mehta (email: sanjay@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='sanjay@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Monday', '09:00:00', '16:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='sanjay@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Wednesday', '09:00:00', '16:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='sanjay@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Friday', '09:00:00', '14:00:00', 30 UNION ALL
  
  -- Dr. Kavitha Nair (email: kavitha@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='kavitha@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Monday', '09:00:00', '17:00:00', 45 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='kavitha@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Tuesday', '09:00:00', '17:00:00', 45 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='kavitha@medislot.com'), (SELECT id FROM hospitals WHERE name='Apollo Multispeciality Hospital'), 'Wednesday', '09:00:00', '17:00:00', 45 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='kavitha@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Thursday', '10:00:00', '16:00:00', 45 UNION ALL
  
  -- Dr. Arjun Desai (email: arjund@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='arjund@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Tuesday', '10:00:00', '18:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='arjund@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Thursday', '10:00:00', '18:00:00', 30 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='arjund@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Saturday', '09:00:00', '13:00:00', 30 UNION ALL
  
  -- Dr. Neha Sharma (email: neha@medislot.com)
  SELECT (SELECT id FROM doctors WHERE email='neha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Monday', '09:00:00', '17:00:00', 20 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='neha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Wednesday', '09:00:00', '17:00:00', 20 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='neha@medislot.com'), (SELECT id FROM hospitals WHERE name='City Care Hospital'), 'Friday', '09:00:00', '17:00:00', 20 UNION ALL
  SELECT (SELECT id FROM doctors WHERE email='neha@medislot.com'), (SELECT id FROM hospitals WHERE name='Lifeline Medical Centre'), 'Saturday', '10:00:00', '15:00:00', 20
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM doctor_locations 
    WHERE doctor_id = tmp.doctor_id 
      AND hospital_id = tmp.hospital_id 
      AND day = tmp.day 
      AND start_time = tmp.start_time
);

-- ============================================================
-- Alter appointments table to support hospital association
-- ============================================================
ALTER TABLE `appointments` ADD COLUMN IF NOT EXISTS `hospital_id` INT(11) DEFAULT NULL AFTER `doctor_id`;

-- Stored Procedure to safely add foreign key constraint if it does not exist
DELIMITER //
CREATE PROCEDURE AddFKConstraint()
BEGIN
    IF NOT EXISTS (
        SELECT 1 
        FROM information_schema.table_constraints 
        WHERE table_schema = 'doctor_system' 
          AND table_name = 'appointments' 
          AND constraint_name = 'appointments_ibfk_3'
    ) THEN
        ALTER TABLE `appointments` 
        ADD CONSTRAINT `appointments_ibfk_3` 
        FOREIGN KEY (`hospital_id`) REFERENCES `hospitals`(`id`) ON DELETE SET NULL;
    END IF;
END //
DELIMITER ;

CALL AddFKConstraint();
DROP PROCEDURE AddFKConstraint;

-- ============================================================
-- Done! Verify with: SELECT * FROM hospitals; SELECT * FROM doctor_locations;
-- ============================================================
