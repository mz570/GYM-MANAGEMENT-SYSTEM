-- Complete updated database schema
CREATE DATABASE IF NOT EXISTS gym_management;
USE gym_management;

-- Members table
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    date_of_birth DATE,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    membership_type ENUM('Basic', 'Premium', 'Student') DEFAULT 'Basic',
    status ENUM('Active', 'Inactive', 'Suspended') DEFAULT 'Active'
);

-- Trainers table
CREATE TABLE trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    specialization VARCHAR(100),
    hire_date DATE,
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

-- Classes table
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    trainer_id INT,
    schedule_time TIME,
    schedule_day ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    duration_minutes INT,
    max_capacity INT,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id)
);

-- Class registrations table
CREATE TABLE class_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    class_id INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id),
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

-- Payments table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    amount DECIMAL(10,2),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_type ENUM('Membership', 'Class', 'Personal Training') DEFAULT 'Membership',
    status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending',
    FOREIGN KEY (member_id) REFERENCES members(id)
);

-- Equipment table
CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    purchase_date DATE,
    maintenance_date DATE,
    status ENUM('Available', 'In Use', 'Maintenance') DEFAULT 'Available'
);

-- Admin table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Insert sample data
INSERT INTO trainers (name, email, phone, specialization, hire_date) VALUES
('John Smith', 'john.smith@gym.com', '555-0101', 'Weight Training', '2023-01-15'),
('Sarah Johnson', 'sarah.johnson@gym.com', '555-0102', 'Yoga & Pilates', '2023-02-20'),
('Mike Davis', 'mike.davis@gym.com', '555-0103', 'Cardio & HIIT', '2023-03-10'),
('Emily Wilson', 'emily.wilson@gym.com', '555-0104', 'Dance & Aerobics', '2023-01-30');

INSERT INTO members (name, email, phone, address, date_of_birth, membership_type) VALUES
('Alice Brown', 'alice.brown@email.com', '555-0201', '123 Main St', '1995-05-15', 'Premium'),
('Bob Miller', 'bob.miller@email.com', '555-0202', '456 Oak Ave', '1998-08-22', 'Student'),
('Carol White', 'carol.white@email.com', '555-0203', '789 Pine Rd', '1990-12-10', 'Basic'),
('David Lee', 'david.lee@email.com', '555-0204', '321 Elm St', '1993-03-30', 'Premium');

INSERT INTO classes (name, description, trainer_id, schedule_time, schedule_day, duration_minutes, max_capacity) VALUES
('Morning Yoga', 'Gentle yoga for all levels', 2, '07:00:00', 'Monday', 60, 20),
('HIIT Blast', 'High-intensity interval training', 3, '18:00:00', 'Tuesday', 45, 15),
('Weight Training', 'Strength and conditioning', 1, '17:00:00', 'Wednesday', 60, 25),
('Zumba Dance', 'Fun dance workout', 4, '19:00:00', 'Thursday', 50, 30),
('Evening Yoga', 'Relaxing yoga session', 2, '20:00:00', 'Friday', 60, 20);

INSERT INTO payments (member_id, amount, payment_type, status) VALUES
(1, 59.99, 'Membership', 'Completed'),
(2, 29.99, 'Membership', 'Completed'),
(3, 39.99, 'Membership', 'Pending'),
(4, 59.99, 'Membership', 'Completed'),
(1, 25.00, 'Class', 'Completed');

INSERT INTO equipment (name, description, purchase_date, maintenance_date, status) VALUES
('Treadmill Pro', 'Commercial grade treadmill', '2023-01-10', '2024-01-10', 'Available'),
('Dumbbell Set', '5-50 lbs rubber dumbbells', '2023-01-15', '2024-01-15', 'Available'),
('Yoga Mats', 'Premium non-slip yoga mats', '2023-02-01', '2024-02-01', 'In Use'),
('Stationary Bike', 'Magnetic resistance bike', '2023-01-20', '2024-01-20', 'Maintenance'),
('Bench Press', 'Adjustable weight bench', '2023-01-25', '2024-01-25', 'Available');

-- Insert default admin (password: admin123)
INSERT INTO admins (username, email, password, full_name, role) VALUES 
('admin', 'admin@gym.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');