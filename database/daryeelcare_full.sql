-- database/daryeelcare_db.sql
-- DaryeelCare · Phase 1: the database and the first two tables (users, patients)
-- Import in phpMyAdmin: Import > Choose file > Go   (or paste in the SQL tab)

CREATE DATABASE IF NOT EXISTS daryeelcare_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE daryeelcare_db;

-- 1. users: everyone who logs in (admin, doctor, patient)
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  phone         VARCHAR(20)  NOT NULL UNIQUE,          -- used to log in
  email         VARCHAR(100) NULL,
  password_hash VARCHAR(255) NOT NULL,                 -- from password_hash(), never the real password
  role          ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
  is_active     TINYINT(1)   NOT NULL DEFAULT 1,       -- 0 = account blocked
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. patients: extra details for users with role 'patient' (1 user : 1 patient)
CREATE TABLE patients (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL UNIQUE,
  gender        ENUM('male','female') NOT NULL,
  date_of_birth DATE NULL,
  address       VARCHAR(150) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- First accounts (password for both: Daryeel@2026)
INSERT INTO users (full_name, phone, email, password_hash, role) VALUES
('Amina Hassan',     '0907000001', 'admin@daryeelcare.so', '$2y$10$ezdz58UNZMnFe3kOYEuh1eAtQXc6TgqhWYXlIMNBoGXolEKKKLXei', 'admin'),
('Dr. Abdi Warsame', '0907000002', 'abdi@daryeelcare.so',  '$2y$10$ezdz58UNZMnFe3kOYEuh1eAtQXc6TgqhWYXlIMNBoGXolEKKKLXei', 'doctor');


-- =============================================
-- NEXT PHASE
-- =============================================

-- database/phase2_departments.sql
-- DaryeelCare · Phase 2 (Chapter 8 CRUD): departments and doctors
-- Run it once in phpMyAdmin: click daryeelcare_db > SQL tab > paste > Go

USE daryeelcare_db;

-- 3. departments: the sections of the clinic
CREATE TABLE departments (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(80)  NOT NULL UNIQUE,      -- two departments cannot have the same name
  description VARCHAR(255) NULL,
  is_active   TINYINT(1)   NOT NULL DEFAULT 1,   -- 1 = active, 0 = deactivated
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. doctors: extra details for users with role 'doctor' (1 user : 1 doctor)
CREATE TABLE doctors (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NOT NULL UNIQUE,
  department_id  INT NOT NULL,
  specialization VARCHAR(100) NULL,
  FOREIGN KEY (user_id)       REFERENCES users(id),
  FOREIGN KEY (department_id) REFERENCES departments(id)
) ENGINE=InnoDB;

-- First departments
INSERT INTO departments (name, description) VALUES
('General Medicine', 'Common illnesses, check-ups and first treatment'),
('Paediatrics',      'Medical care for babies and children'),
('Maternity',        'Pregnancy check-ups and care for mothers');

-- Dr. Abdi (user 2 from Phase 1) works in General Medicine
INSERT INTO doctors (user_id, department_id, specialization)
SELECT id, 1, 'General practitioner' FROM users WHERE phone = '0907000002';


-- =============================================
-- NEXT PHASE
-- =============================================

-- database/phase3_tables.sql
-- DaryeelCare · Part B: the last four tables. Run once: daryeelcare_db > SQL tab > paste > Go

USE daryeelcare_db;

-- 5. doctor_schedules: the days and hours each doctor works
CREATE TABLE doctor_schedules (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  doctor_id    INT NOT NULL,
  day_of_week  TINYINT NOT NULL,              -- 1 = Monday ... 7 = Sunday (same as PHP date('N'))
  start_time   TIME NOT NULL,                 -- e.g. 08:00
  end_time     TIME NOT NULL,                 -- e.g. 12:00
  slot_minutes TINYINT NOT NULL DEFAULT 20,   -- length of one appointment
  UNIQUE (doctor_id, day_of_week),            -- one schedule per doctor per day
  FOREIGN KEY (doctor_id) REFERENCES doctors(id)
) ENGINE=InnoDB;

-- 6. appointments: every booking
CREATE TABLE appointments (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  patient_id       INT NOT NULL,
  doctor_id        INT NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  reason           VARCHAR(255) NULL,
  status           ENUM('booked','completed','cancelled','no_show') NOT NULL DEFAULT 'booked',
  cancel_reason    VARCHAR(255) NULL,
  slot_active      TINYINT(1) NULL DEFAULT 1,  -- 1 = time is taken, NULL = cancelled (time is free again)
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (doctor_id, appointment_date, appointment_time, slot_active),   -- no double booking (BR-2)
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (doctor_id)  REFERENCES doctors(id)
) ENGINE=InnoDB;

-- 7. visits: what the doctor recorded (one visit per appointment)
CREATE TABLE visits (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL UNIQUE,
  diagnosis      VARCHAR(255) NOT NULL,
  prescription   TEXT NULL,
  notes          TEXT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id)
) ENGINE=InnoDB;

-- 8. lab_results: tests of a visit, with an optional file
CREATE TABLE lab_results (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  visit_id   INT NOT NULL,
  test_name  VARCHAR(100) NOT NULL,
  result     VARCHAR(255) NULL,
  file_path  VARCHAR(255) NULL,               -- random file name inside uploads/
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (visit_id) REFERENCES visits(id)
) ENGINE=InnoDB;
