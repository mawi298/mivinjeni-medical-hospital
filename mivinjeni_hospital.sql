CREATE DATABASE IF NOT EXISTS mivinjeni_hospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mivinjeni_hospital;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS audit_logs, messages, payments, invoices, medication_admin, lab_results, lab_orders, prescriptions, vitals, medical_records, appointments, departments, nurses, doctors, patients, users, contact_messages, announcements;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(64) NOT NULL,
  role ENUM('patient','doctor','nurse','admin','billing','lab') NOT NULL,
  related_id INT NULL,
  last_login DATETIME NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE patients (
  patient_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  dob DATE,
  gender VARCHAR(20),
  blood_group VARCHAR(5),
  address VARCHAR(255),
  phone VARCHAR(40),
  email VARCHAR(120),
  emergency_contact VARCHAR(120),
  emergency_phone VARCHAR(40),
  insurance_provider VARCHAR(120),
  insurance_number VARCHAR(80),
  registration_date DATE,
  INDEX (user_id)
) ENGINE=InnoDB;

CREATE TABLE doctors (
  doctor_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  specialization VARCHAR(120),
  license_number VARCHAR(80),
  department VARCHAR(120),
  phone VARCHAR(40),
  email VARCHAR(120),
  consultation_fee DECIMAL(12,2) DEFAULT 0,
  INDEX (user_id)
) ENGINE=InnoDB;

CREATE TABLE nurses (
  nurse_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  department VARCHAR(120),
  shift VARCHAR(40),
  license_number VARCHAR(80),
  INDEX (user_id)
) ENGINE=InnoDB;

CREATE TABLE departments (
  dept_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  head_doctor_id INT NULL,
  floor VARCHAR(40),
  extension VARCHAR(20)
) ENGINE=InnoDB;

CREATE TABLE appointments (
  appointment_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  department_id INT NOT NULL,
  appointment_date DATE,
  appointment_time TIME,
  reason VARCHAR(255),
  status ENUM('scheduled','completed','cancelled','no-show') DEFAULT 'scheduled',
  notes TEXT,
  INDEX (patient_id),
  INDEX (doctor_id)
) ENGINE=InnoDB;

CREATE TABLE medical_records (
  record_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  visit_date DATE,
  diagnosis VARCHAR(180),
  subjective_notes TEXT,
  objective_notes TEXT,
  assessment TEXT,
  plan TEXT,
  follow_up_date DATE,
  INDEX (patient_id),
  INDEX (doctor_id)
) ENGINE=InnoDB;

CREATE TABLE vitals (
  vital_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  nurse_id INT NOT NULL,
  recorded_at DATETIME,
  temperature DECIMAL(4,1),
  blood_pressure_systolic INT,
  blood_pressure_diastolic INT,
  heart_rate INT,
  respiratory_rate INT,
  oxygen_saturation INT,
  weight_kg DECIMAL(5,2),
  height_cm DECIMAL(5,2),
  notes TEXT,
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE prescriptions (
  prescription_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  drug_name VARCHAR(140),
  dosage VARCHAR(80),
  frequency VARCHAR(80),
  duration VARCHAR(80),
  instructions TEXT,
  prescribed_date DATE,
  status ENUM('active','completed','discontinued') DEFAULT 'active',
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE lab_orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  test_name VARCHAR(140),
  test_category VARCHAR(120),
  ordered_date DATE,
  status ENUM('pending','collected','processing','completed') DEFAULT 'pending',
  urgency VARCHAR(40),
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE lab_results (
  result_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  patient_id INT NOT NULL,
  result_value VARCHAR(80),
  unit VARCHAR(40),
  normal_range_low DECIMAL(8,2),
  normal_range_high DECIMAL(8,2),
  is_abnormal TINYINT(1) DEFAULT 0,
  result_date DATE,
  file_path VARCHAR(255),
  technician_notes TEXT,
  INDEX (order_id),
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE medication_admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  prescription_id INT NOT NULL,
  patient_id INT NOT NULL,
  nurse_id INT NOT NULL,
  administered_at DATETIME,
  dosage_given VARCHAR(80),
  notes TEXT,
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE invoices (
  invoice_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  total_amount DECIMAL(12,2),
  amount_paid DECIMAL(12,2),
  balance DECIMAL(12,2),
  status ENUM('pending','partial','paid','overdue') DEFAULT 'pending',
  issued_date DATE,
  due_date DATE,
  description TEXT,
  INDEX (patient_id)
) ENGINE=InnoDB;

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL,
  patient_id INT NOT NULL,
  amount DECIMAL(12,2),
  payment_method VARCHAR(60),
  transaction_ref VARCHAR(120),
  payment_date DATE,
  received_by INT,
  INDEX (invoice_id)
) ENGINE=InnoDB;

CREATE TABLE messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,
  sender_id INT NOT NULL,
  recipient_id INT NOT NULL,
  subject VARCHAR(180),
  body TEXT,
  sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  is_read TINYINT(1) DEFAULT 0,
  INDEX (recipient_id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(120),
  ip_address VARCHAR(80),
  timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
  details TEXT,
  INDEX (user_id)
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
  contact_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  phone VARCHAR(40),
  email VARCHAR(120),
  message TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE announcements (
  announcement_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160),
  content TEXT,
  is_active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
