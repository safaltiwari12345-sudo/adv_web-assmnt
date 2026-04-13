CREATE DATABASE IF NOT EXISTS pulsefit_gym
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pulsefit_gym;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS attendance_records;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS class_sessions;
DROP TABLE IF EXISTS memberships;
DROP TABLE IF EXISTS membership_plans;
DROP TABLE IF EXISTS trainers;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS staff_accounts;
DROP TABLE IF EXISTS system_settings;
DROP TABLE IF EXISTS schema_metadata;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE schema_metadata (
    metadata_id TINYINT UNSIGNED NOT NULL,
    schema_version INT NOT NULL,
    applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (metadata_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE system_settings (
    settings_id TINYINT UNSIGNED NOT NULL,
    gym_name VARCHAR(150) NOT NULL,
    support_email VARCHAR(150) NOT NULL,
    support_phone VARCHAR(40) NOT NULL,
    address VARCHAR(255) NOT NULL,
    receipt_prefix VARCHAR(10) NOT NULL,
    announcement TEXT NOT NULL,
    currency_symbol VARCHAR(5) NOT NULL DEFAULT '$',
    PRIMARY KEY (settings_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE staff_accounts (
    staff_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    role ENUM('Admin', 'Manager', 'Front Desk') NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at DATETIME NULL,
    PRIMARY KEY (staff_id),
    UNIQUE KEY uq_staff_accounts_email (email),
    KEY idx_staff_accounts_role (role, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE members (
    member_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    gender ENUM('Female', 'Male', 'Non-binary', 'Prefer not to say') NOT NULL,
    date_of_birth DATE NULL,
    emergency_contact VARCHAR(150) NULL,
    profile_image VARCHAR(255) NULL,
    join_date DATE NOT NULL,
    status ENUM('Active', 'Frozen', 'Inactive') NOT NULL DEFAULT 'Active',
    notes TEXT NULL,
    PRIMARY KEY (member_id),
    UNIQUE KEY uq_members_email (email),
    KEY idx_members_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trainers (
    trainer_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    specialty VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    profile_image VARCHAR(255) NULL,
    status ENUM('Active', 'On Leave') NOT NULL DEFAULT 'Active',
    PRIMARY KEY (trainer_id),
    UNIQUE KEY uq_trainers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE membership_plans (
    plan_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    plan_name VARCHAR(120) NOT NULL,
    duration_weeks SMALLINT UNSIGNED NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    access_level VARCHAR(150) NOT NULL,
    perks TEXT NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (plan_id),
    UNIQUE KEY uq_membership_plans_plan_name (plan_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE memberships (
    membership_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    plan_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('Active', 'Pending Renewal', 'Expired', 'Cancelled') NOT NULL DEFAULT 'Active',
    PRIMARY KEY (membership_id),
    KEY idx_memberships_member_status (member_id, status),
    CONSTRAINT fk_memberships_member FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    CONSTRAINT fk_memberships_plan FOREIGN KEY (plan_id) REFERENCES membership_plans (plan_id) ON DELETE RESTRICT,
    CONSTRAINT chk_memberships_dates CHECK (end_date >= start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE class_sessions (
    class_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    class_date DATE NOT NULL,
    start_time TIME NOT NULL,
    duration_minutes SMALLINT UNSIGNED NOT NULL,
    room_name VARCHAR(80) NOT NULL,
    capacity SMALLINT UNSIGNED NOT NULL,
    level ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
    trainer_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(255) NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (class_id),
    KEY idx_class_sessions_schedule (class_date, start_time),
    CONSTRAINT fk_class_sessions_trainer FOREIGN KEY (trainer_id) REFERENCES trainers (trainer_id) ON DELETE RESTRICT,
    CONSTRAINT chk_class_duration CHECK (duration_minutes BETWEEN 15 AND 240),
    CONSTRAINT chk_class_capacity CHECK (capacity BETWEEN 1 AND 80)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
    booking_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    booking_date DATE NOT NULL,
    attendance_status ENUM('Booked', 'Attended', 'Cancelled', 'No Show') NOT NULL DEFAULT 'Booked',
    notes TEXT NULL,
    PRIMARY KEY (booking_id),
    UNIQUE KEY uq_bookings_member_class (member_id, class_id),
    KEY idx_bookings_class (class_id),
    CONSTRAINT fk_bookings_member FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_class FOREIGN KEY (class_id) REFERENCES class_sessions (class_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payments (
    payment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    membership_id INT UNSIGNED NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Card', 'Cash', 'Bank Transfer') NOT NULL,
    payment_date DATE NOT NULL,
    due_date DATE NOT NULL,
    reference_code VARCHAR(40) NOT NULL,
    status ENUM('Completed', 'Pending', 'Refunded') NOT NULL DEFAULT 'Completed',
    receipt_number VARCHAR(40) NULL,
    invoice_number VARCHAR(40) NOT NULL,
    notes TEXT NULL,
    PRIMARY KEY (payment_id),
    UNIQUE KEY uq_payments_reference_code (reference_code),
    UNIQUE KEY uq_payments_receipt_number (receipt_number),
    UNIQUE KEY uq_payments_invoice_number (invoice_number),
    KEY idx_payments_status_due (status, due_date),
    KEY idx_payments_member_date (member_id, payment_date),
    CONSTRAINT fk_payments_member FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_membership FOREIGN KEY (membership_id) REFERENCES memberships (membership_id) ON DELETE SET NULL,
    CONSTRAINT chk_payments_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE attendance_records (
    attendance_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NULL,
    attendance_date DATE NOT NULL,
    attendance_type ENUM('Gym Check-in', 'Class Attendance') NOT NULL,
    status ENUM('Present', 'Late', 'Absent') NOT NULL,
    recorded_by INT UNSIGNED NULL,
    notes TEXT NULL,
    PRIMARY KEY (attendance_id),
    KEY idx_attendance_member_date (member_id, attendance_date),
    CONSTRAINT fk_attendance_member FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    CONSTRAINT fk_attendance_class FOREIGN KEY (class_id) REFERENCES class_sessions (class_id) ON DELETE SET NULL,
    CONSTRAINT fk_attendance_staff FOREIGN KEY (recorded_by) REFERENCES staff_accounts (staff_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO schema_metadata (metadata_id, schema_version) VALUES
    (1, 1);

INSERT INTO system_settings (
    settings_id,
    gym_name,
    support_email,
    support_phone,
    address,
    receipt_prefix,
    announcement,
    currency_symbol
) VALUES (
    1,
    'PulseFit Gym Management System',
    'support@pulsefit.local',
    '+61 8 9000 1200',
    '24 Wellness Avenue, Perth WA 6000',
    'RCT',
    'Welcome to PulseFit. Remember to review overdue payments and renew memberships before their end date.',
    '$'
);

INSERT INTO staff_accounts (
    full_name,
    email,
    phone,
    role,
    password_hash,
    is_active,
    last_login_at
) VALUES
    ('Aisha Khan', 'admin@pulsefit.local', '0400 900 111', 'Admin', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, NOW() - INTERVAL 1 DAY),
    ('Jordan Miles', 'manager@pulsefit.local', '0400 900 222', 'Manager', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, NOW() - INTERVAL 2 DAY),
    ('Sophie Lin', 'frontdesk@pulsefit.local', '0400 900 333', 'Front Desk', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, NOW() - INTERVAL 4 HOUR);

INSERT INTO members (
    first_name,
    last_name,
    email,
    phone,
    gender,
    date_of_birth,
    emergency_contact,
    profile_image,
    join_date,
    status,
    notes
) VALUES
    ('Ava', 'Thompson', 'ava.thompson@pulsefit.demo', '0400 111 111', 'Female', '1996-03-14', 'Grace Thompson - 0400 555 111', 'assets/images/member-female-1.svg', DATE_SUB(CURDATE(), INTERVAL 180 DAY), 'Active', 'Prefers early morning strength sessions.'),
    ('Liam', 'Carter', 'liam.carter@pulsefit.demo', '0400 222 222', 'Male', '1992-08-22', 'Mia Carter - 0400 555 222', 'assets/images/member-male-1.svg', DATE_SUB(CURDATE(), INTERVAL 140 DAY), 'Active', 'Interested in athletic performance coaching.'),
    ('Mia', 'Fernandez', 'mia.fernandez@pulsefit.demo', '0400 333 333', 'Female', '1998-01-09', 'Luis Fernandez - 0400 555 333', 'assets/images/member-female-2.svg', DATE_SUB(CURDATE(), INTERVAL 90 DAY), 'Active', 'Attends yoga and mobility programs.'),
    ('Noah', 'Wilson', 'noah.wilson@pulsefit.demo', '0400 444 444', 'Male', '1989-12-18', 'Emma Wilson - 0400 555 444', 'assets/images/member-male-2.svg', DATE_SUB(CURDATE(), INTERVAL 60 DAY), 'Frozen', 'Membership temporarily frozen due to travel.'),
    ('Chloe', 'Singh', 'chloe.singh@pulsefit.demo', '0400 555 555', 'Female', '2000-06-11', 'Raj Singh - 0400 555 555', 'assets/images/member-female-1.svg', DATE_SUB(CURDATE(), INTERVAL 45 DAY), 'Active', 'Likes class-based training and nutrition support.'),
    ('Ethan', 'Brooks', 'ethan.brooks@pulsefit.demo', '0400 666 666', 'Male', '1994-02-05', 'Ruby Brooks - 0400 555 666', 'assets/images/member-male-1.svg', DATE_SUB(CURDATE(), INTERVAL 240 DAY), 'Inactive', 'Previous starter member; currently inactive.');

INSERT INTO trainers (
    full_name,
    specialty,
    email,
    phone,
    profile_image,
    status
) VALUES
    ('Sofia Ray', 'Strength and conditioning', 'sofia.ray@pulsefit.demo', '0411 101 101', 'assets/images/trainer-strength.svg', 'Active'),
    ('Marcus Lee', 'HIIT and performance coaching', 'marcus.lee@pulsefit.demo', '0411 202 202', 'assets/images/trainer-hiit.svg', 'Active'),
    ('Priya Nair', 'Yoga and mobility', 'priya.nair@pulsefit.demo', '0411 303 303', 'assets/images/trainer-yoga.svg', 'Active'),
    ('Daniel Cho', 'Boxing fundamentals', 'daniel.cho@pulsefit.demo', '0411 404 404', 'assets/images/trainer-boxing.svg', 'On Leave');

INSERT INTO membership_plans (
    plan_name,
    duration_weeks,
    price,
    access_level,
    perks,
    description
) VALUES
    ('Monthly Starter', 4, 39.99, 'Gym floor access', 'Basic induction, cardio area access, locker usage', 'Entry-level plan designed for new members who want flexible access to the gym floor.'),
    ('Quarterly Plus', 12, 99.00, 'Gym plus selected classes', 'Gym floor access, two group classes per week, wellness newsletter', 'Balanced plan that suits most members and includes access to popular classes.'),
    ('Half-Year Premium', 24, 189.00, 'All classes and wellness sessions', 'Unlimited classes, body composition scan, nutrition check-in', 'Best-value option for members who want broader access across the full timetable.'),
    ('Annual Athlete', 52, 349.00, 'Unlimited access with performance support', 'Unlimited access, testing sessions, coaching consultation, priority booking', 'Comprehensive plan for committed members who want year-round training support.');

INSERT INTO memberships (
    member_id,
    plan_id,
    start_date,
    end_date,
    status
) VALUES
    (1, 3, DATE_SUB(CURDATE(), INTERVAL 120 DAY), DATE_ADD(CURDATE(), INTERVAL 48 DAY), 'Active'),
    (2, 2, DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_ADD(CURDATE(), INTERVAL 24 DAY), 'Active'),
    (3, 4, DATE_SUB(CURDATE(), INTERVAL 200 DAY), DATE_ADD(CURDATE(), INTERVAL 164 DAY), 'Active'),
    (4, 1, DATE_SUB(CURDATE(), INTERVAL 42 DAY), DATE_SUB(CURDATE(), INTERVAL 14 DAY), 'Expired'),
    (5, 2, DATE_SUB(CURDATE(), INTERVAL 35 DAY), DATE_ADD(CURDATE(), INTERVAL 49 DAY), 'Pending Renewal'),
    (6, 1, DATE_SUB(CURDATE(), INTERVAL 90 DAY), DATE_SUB(CURDATE(), INTERVAL 62 DAY), 'Cancelled');

INSERT INTO class_sessions (
    title,
    class_date,
    start_time,
    duration_minutes,
    room_name,
    capacity,
    level,
    trainer_id,
    image_url,
    description
) VALUES
    ('Strength Foundations', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '06:30:00', 60, 'Studio A', 12, 'Beginner', 1, 'assets/images/class-strength.svg', 'Introductory strength class focused on safe lifting technique and confidence.'),
    ('Lunch Break HIIT', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '12:15:00', 45, 'Studio B', 16, 'Intermediate', 2, 'assets/images/class-hiit.svg', 'Fast circuit-based session built for busy members who want a strong midday workout.'),
    ('Evening Flow Yoga', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '18:00:00', 60, 'Zen Room', 20, 'Beginner', 3, 'assets/images/class-yoga.svg', 'Low-impact yoga session that supports mobility, breathing, and recovery.'),
    ('Boxing Basics', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:00:00', 50, 'Studio C', 14, 'Intermediate', 4, 'assets/images/class-boxing.svg', 'Technique-driven boxing class covering stance, combos, and pad work.'),
    ('Recovery Mobility', DATE_ADD(CURDATE(), INTERVAL 4 DAY), '17:30:00', 45, 'Zen Room', 18, 'Beginner', 3, 'assets/images/class-mobility.svg', 'Mobility session to improve movement quality and reduce soreness.'),
    ('Performance HIIT', DATE_SUB(CURDATE(), INTERVAL 2 DAY), '17:30:00', 45, 'Studio B', 18, 'Advanced', 2, 'assets/images/class-hiit.svg', 'High-intensity interval training session for confident members.');

INSERT INTO bookings (
    member_id,
    class_id,
    booking_date,
    attendance_status,
    notes
) VALUES
    (1, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Booked', 'Needs coaching on squat depth.'),
    (1, 3, CURDATE(), 'Booked', 'Prefers a mat near the front.'),
    (2, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Booked', 'Wants to focus on cardio endurance.'),
    (2, 6, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Attended', 'Completed all stations.'),
    (3, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Booked', 'Interested in increasing load next session.'),
    (3, 4, CURDATE(), 'Booked', 'First boxing class.'),
    (3, 3, CURDATE(), 'Booked', 'Enjoys flexibility work.'),
    (5, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Booked', 'Returning after study break.'),
    (5, 5, CURDATE(), 'Booked', 'Needs shoulder-friendly modifications.'),
    (1, 6, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Attended', 'Strong effort throughout the session.');

INSERT INTO attendance_records (
    member_id,
    class_id,
    attendance_date,
    attendance_type,
    status,
    recorded_by,
    notes
) VALUES
    (2, 6, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Class Attendance', 'Present', 2, 'Completed all stations and maintained pace.'),
    (1, 6, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Class Attendance', 'Present', 2, 'Strong effort throughout the session.'),
    (4, NULL, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Gym Check-in', 'Absent', 3, 'Membership frozen so no gym floor check-in.'),
    (3, NULL, CURDATE(), 'Gym Check-in', 'Present', 3, 'Visited gym floor for strength training.'),
    (5, 5, CURDATE(), 'Class Attendance', 'Late', 3, 'Arrived 10 minutes after warm-up.');

INSERT INTO payments (
    member_id,
    membership_id,
    amount,
    payment_method,
    payment_date,
    due_date,
    reference_code,
    status,
    receipt_number,
    invoice_number,
    notes
) VALUES
    (1, 1, 189.00, 'Card', DATE_SUB(CURDATE(), INTERVAL 80 DAY), DATE_SUB(CURDATE(), INTERVAL 80 DAY), 'PAY-1001', 'Completed', 'RCT-1001', 'INV-1001', 'Half-year premium plan activation.'),
    (2, 2, 99.00, 'Card', DATE_SUB(CURDATE(), INTERVAL 55 DAY), DATE_SUB(CURDATE(), INTERVAL 55 DAY), 'PAY-1002', 'Completed', 'RCT-1002', 'INV-1002', 'Quarterly plan renewal.'),
    (3, 3, 349.00, 'Bank Transfer', DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'PAY-1003', 'Completed', 'RCT-1003', 'INV-1003', 'Annual athlete plan payment.'),
    (4, 4, 39.99, 'Cash', DATE_SUB(CURDATE(), INTERVAL 44 DAY), DATE_SUB(CURDATE(), INTERVAL 44 DAY), 'PAY-1004', 'Completed', 'RCT-1004', 'INV-1004', 'Starter plan purchase before account freeze.'),
    (5, 5, 99.00, 'Bank Transfer', DATE_SUB(CURDATE(), INTERVAL 12 DAY), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'PAY-1005', 'Completed', 'RCT-1005', 'INV-1005', 'Quarterly membership payment.'),
    (1, 1, 25.00, 'Card', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'PAY-1006', 'Completed', 'RCT-1006', 'INV-1006', 'Private mobility consultation.'),
    (2, 2, 35.00, 'Cash', DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'PAY-1007', 'Completed', 'RCT-1007', 'INV-1007', 'Nutrition workshop add-on.'),
    (5, 5, 15.00, 'Card', DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'PAY-1008', 'Pending', NULL, 'INV-1008', 'Smoothie bar credit top-up; reminder needed.'),
    (3, 3, 40.00, 'Card', DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'PAY-1009', 'Completed', 'RCT-1009', 'INV-1009', 'Athlete testing session.'),
    (1, 1, 12.00, 'Cash', DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'PAY-1010', 'Refunded', 'RCT-1010', 'INV-1010', 'Cancelled towel service fee refund.');
