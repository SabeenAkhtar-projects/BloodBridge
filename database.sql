-- ============================================
-- BloodBridge Donor Network - Database Schema
-- Import in phpMyAdmin OR: mysql -u root < database.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS bloodbridge_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bloodbridge_db;

-- Donors (registered users)
CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
    city VARCHAR(60) NOT NULL,
    age INT NOT NULL,
    weight DECIMAL(5,2) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    last_donation_date DATE NULL,
    is_available TINYINT(1) DEFAULT 1,
    total_donations INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Emergency / normal blood requests
CREATE TABLE IF NOT EXISTS blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    blood_group ENUM('A+','A-','B+','B-','O+','O-','AB+','AB-') NOT NULL,
    units_needed INT NOT NULL,
    hospital VARCHAR(120) NOT NULL,
    city VARCHAR(60) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    urgency ENUM('Normal','Urgent','Critical') DEFAULT 'Normal',
    status ENUM('Open','Fulfilled','Closed') DEFAULT 'Open',
    needed_by DATE NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blood donation camps
CREATE TABLE IF NOT EXISTS camps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    venue VARCHAR(150) NOT NULL,
    city VARCHAR(60) NOT NULL,
    camp_date DATE NOT NULL,
    start_time TIME NOT NULL,
    organizer VARCHAR(120) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Camp volunteer registrations
CREATE TABLE IF NOT EXISTS camp_volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    camp_id INT NOT NULL,
    donor_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_volunteer (camp_id, donor_id),
    FOREIGN KEY (camp_id) REFERENCES camps(id) ON DELETE CASCADE,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
);

-- Donation history log
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    donation_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
);

-- Admin user (default: admin@bloodbridge.pk / admin123 - change after login!)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admins (email, password)
VALUES ('admin@bloodbridge.pk', '$2b$10$5DsoUPGFjFtI0iWz17DSMu0UG5ZOpFbVV1KxHHWwEI8FibEduZ2pO') -- bcrypt hash of "admin123"
ON DUPLICATE KEY UPDATE email = email;

-- Sample camps
INSERT INTO camps (title, venue, city, camp_date, start_time, organizer, contact_phone) VALUES
('Mega Blood Donation Camp', 'City Community Hall', 'Lahore', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '09:00:00', 'BloodBridge Team', '0300-1234567'),
('University Blood Drive', 'Main Auditorium, UOS', 'Sargodha', DATE_ADD(CURDATE(), INTERVAL 12 DAY), '10:00:00', 'Red Crescent Society', '0321-7654321');

-- ============================================
-- SAMPLE DATA (demo ke liye)
-- Saare sample donors ka password: password
-- ============================================
INSERT INTO donors (full_name, email, password, phone, blood_group, city, age, weight, gender, last_donation_date, is_available, total_donations) VALUES
('Ahmed Raza',    'ahmed@test.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0301-1111111', 'O+',  'Lahore',    25, 70, 'Male',   '2026-06-15', 1, 7),
('Fatima Khan',   'fatima@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0321-2222222', 'B+',  'Lahore',    28, 60, 'Female', '2026-11-20', 1, 3),
('Usman Tariq',   'usman@test.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0333-3333333', 'O+',  'Sargodha',  30, 75, 'Male',   NULL,         1, 0),
('Ayesha Siddiqui','ayesha@test.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0345-4444444', 'A-',  'Karachi',   24, 58, 'Female', '2026-03-10', 1, 5),
('Bilal Hussain', 'bilal@test.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0300-5555555', 'AB+', 'Islamabad', 32, 82, 'Male',   '2026-10-05', 1, 2),
('Zainab Noor',   'zainab@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0322-6666666', 'O-',  'Multan',    27, 62, 'Female', '2025-12-01', 1, 11),
('Hassan Ali',    'hassan@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0308-7777777', 'B-',  'Faisalabad',29, 71, 'Male',   '2026-08-22', 1, 4),
('Maryam Aslam',  'maryam@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0311-8888888', 'A+',  'Lahore',    23, 55, 'Female', NULL,         1, 0),
('Omar Farooq',   'omar@test.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0309-9999999', 'AB-', 'Karachi',   35, 78, 'Male',   '2026-05-30', 0, 6),
('Hira Shahid',   'hira@test.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0334-1010101', 'O+',  'Sargodha',  26, 59, 'Female', '2026-09-14', 1, 1);

-- Sample blood requests
INSERT INTO blood_requests (patient_name, blood_group, units_needed, hospital, city, contact_phone, urgency, status, needed_by, notes) VALUES
('Ali Hassan',  'O+', 2, 'City Hospital',       'Lahore',   '0300-1212121', 'Critical', 'Open',      DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Accident case — urgent'),
('Sana Malik',  'B-', 1, 'DHQ Hospital',        'Sargodha', '0322-3434343', 'Urgent',   'Open',      DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Surgery scheduled'),
('Imran Sheikh','A-', 3, 'Shaukat Khanum',      'Lahore',   '0301-5656565', 'Normal',   'Open',      DATE_ADD(CURDATE(), INTERVAL 6 DAY), 'Thalassemia patient'),
('Nadia Bibi',  'O+', 2, 'Civil Hospital',      'Karachi',  '0321-7878787', 'Urgent',   'Fulfilled', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Donor found — completed');

-- Sample donation history (donor_id upar wale order se 1-10)
INSERT INTO donations (donor_id, donation_date, location) VALUES
(1, '2026-06-15', 'City Blood Camp, Lahore'),
(1, '2026-02-20', 'Services Hospital, Lahore'),
(2, '2026-11-20', 'University Blood Drive'),
(4, '2026-03-10', 'Jinnah Hospital, Karachi'),
(6, '2025-12-01', 'Nishtar Hospital, Multan'),
(7, '2026-08-22', 'Allied Hospital, Faisalabad');

-- Sample camp volunteers
INSERT INTO camp_volunteers (camp_id, donor_id) VALUES (1, 1), (1, 3), (2, 10);
