-- =============================================
-- FUUAST Faculty Management System
-- Database Setup Script
-- Run this in phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS faculty_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faculty_db;

-- ─────────────────────────────────────────────
-- Table: users
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      ENUM('teacher','student','hod','dean','admin') NOT NULL DEFAULT 'student',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- Table: departments
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS departments (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL,
    icon          VARCHAR(10)  NOT NULL DEFAULT '🏫',
    programs      VARCHAR(255) NOT NULL DEFAULT '',
    faculty_count INT          NOT NULL DEFAULT 0,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- Table: faculty
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS faculty (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    department   VARCHAR(150) NOT NULL,
    designation  VARCHAR(100) NOT NULL DEFAULT 'Lecturer',
    skills       TEXT,
    education    TEXT,
    courses      TEXT,
    publications TEXT,
    avatar_initials VARCHAR(3) NOT NULL DEFAULT '',
    avatar_color    VARCHAR(7)  NOT NULL DEFAULT '#0f2545',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- Table: facilities
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS facilities (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    icon        VARCHAR(10)  NOT NULL DEFAULT '🏛️',
    description TEXT,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
-- SEED DATA
-- ─────────────────────────────────────────────

-- Default admin user  (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Dr. Dean', 'admin@faculty.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Dr. Ayesha Khan', 'ayesha@faculty.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'),
('Prof. M. Raza', 'raza@faculty.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hod');

-- Departments
INSERT INTO departments (name, icon, programs, faculty_count) VALUES
('Computer Science',   '💻', 'BS · MS · PhD', 12),
('Electronics Eng.',   '⚡', 'BS · MS',        9),
('Telecom Eng.',       '📡', 'BS · MS',         8),
('Software Eng.',      '🖥️', 'BS · MS',         7),
('Cyber Security',     '🔒', 'BS',              5),
('Artificial Intelligence', '🤖', 'MS · PhD',   7);

-- Faculty
INSERT INTO faculty (name, department, designation, skills, education, courses, publications, avatar_initials, avatar_color) VALUES
('Dr. Ayesha Khan',  'Computer Science',   'Associate Professor',
 'Machine Learning,Data Science,Python,Research,TensorFlow',
 'PhD — NUST 2015,MS — FAST 2010,BS — UET 2008',
 'Machine Learning,Data Structures,Algorithms',
 'Deep Learning in NLP (2023),CNN for Image Classification (2022),Transformer Models (2021)',
 'AK','#0f2545'),

('Prof. M. Raza',    'Electronics Eng.',   'Professor / HoD',
 'Circuit Design,FPGA,MATLAB,Signal Processing',
 'PhD — IIT Lahore 2011,MS — GIKI 2006,BS — UET 2004',
 'Circuit Analysis,Digital Electronics,VLSI Design',
 'FPGA-based DSP Systems (2022),Low Power VLSI (2020)',
 'MR','#7c3aed'),

('Dr. Sara Ahmed',   'Telecom Eng.',       'Assistant Professor',
 'Wireless Networks,5G,OFDM,Antenna Design',
 'PhD — NUST 2018,MS — LUMS 2013,BS — FAST 2011',
 'Wireless Communications,Network Design,Antenna Theory',
 '5G Channel Estimation (2023),OFDM for IoT (2021)',
 'SA','#065f46'),

('Mr. Usman Farooq', 'Computer Science',   'Lecturer',
 'Web Development,PHP,MySQL,JavaScript,Laravel',
 'MS — COMSATS 2019,BS — PUCIT 2017',
 'Web Engineering,Database Systems,OOP',
 NULL,
 'UF','#92400e'),

('Dr. Bilal Sheikh', 'Artificial Intelligence', 'Assistant Professor',
 'Deep Learning,NLP,Computer Vision,PyTorch',
 'PhD — TU Berlin 2020,MS — FAST 2015,BS — UET 2013',
 'AI Fundamentals,Deep Learning,Computer Vision',
 'BERT Fine-tuning for Urdu NLP (2023)',
 'BS','#1e40af'),

('Ms. Nadia Pervaiz','Cyber Security',     'Lecturer',
 'Ethical Hacking,Network Security,Kali Linux,Penetration Testing',
 'MS — NUCES 2021,BS — COMSATS 2019',
 'Cyber Security,Ethical Hacking,Cryptography',
 NULL,
 'NP','#065f46');

-- Facilities
INSERT INTO facilities (name, icon, description) VALUES
('Computer Lab A',   '💻', '50 workstations · Intel Core i7 · Windows 11 · 24/7 Access'),
('Electronics Lab',  '⚡', 'Oscilloscopes · Signal generators · 30 workbenches'),
('Telecom Lab',      '📡', 'Fiber optic training kits · Network simulators'),
('Library',          '📚', '8,000+ books · Journals · Digital resources · Quiet study zones'),
('AI Research Lab',  '🤖', 'GPU Cluster · NVIDIA A100s · High-speed NVMe storage'),
('Seminar Hall',     '🎤', '200-seat auditorium · Smart projector · Video conferencing');
