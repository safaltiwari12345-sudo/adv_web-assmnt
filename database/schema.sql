PRAGMA foreign_keys = ON;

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

CREATE TABLE system_settings (
    settings_id INTEGER PRIMARY KEY CHECK (settings_id = 1),
    gym_name TEXT NOT NULL,
    support_email TEXT NOT NULL,
    support_phone TEXT NOT NULL,
    address TEXT NOT NULL,
    receipt_prefix TEXT NOT NULL,
    announcement TEXT NOT NULL DEFAULT '',
    currency_symbol TEXT NOT NULL DEFAULT '$'
);

CREATE TABLE staff_accounts (
    staff_id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('Admin', 'Manager', 'Front Desk')),
    password_hash TEXT NOT NULL,
    is_active INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at TEXT
);

CREATE INDEX idx_staff_accounts_role ON staff_accounts (role, is_active);

CREATE TABLE members (
    member_id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT NOT NULL,
    gender TEXT NOT NULL CHECK (gender IN ('Female', 'Male', 'Non-binary', 'Prefer not to say')),
    date_of_birth TEXT,
    emergency_contact TEXT,
    profile_image TEXT,
    join_date TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'Active' CHECK (status IN ('Active', 'Frozen', 'Inactive')),
    notes TEXT
);

CREATE INDEX idx_members_status ON members (status);

CREATE TABLE trainers (
    trainer_id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    specialty TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT NOT NULL,
    profile_image TEXT,
    status TEXT NOT NULL DEFAULT 'Active' CHECK (status IN ('Active', 'On Leave'))
);

CREATE TABLE membership_plans (
    plan_id INTEGER PRIMARY KEY AUTOINCREMENT,
    plan_name TEXT NOT NULL UNIQUE,
    duration_weeks INTEGER NOT NULL CHECK (duration_weeks > 0),
    price NUMERIC NOT NULL CHECK (price >= 0),
    access_level TEXT NOT NULL,
    perks TEXT NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE memberships (
    membership_id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER NOT NULL,
    plan_id INTEGER NOT NULL,
    start_date TEXT NOT NULL,
    end_date TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'Active' CHECK (status IN ('Active', 'Pending Renewal', 'Expired', 'Cancelled')),
    FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES membership_plans (plan_id) ON DELETE RESTRICT,
    CHECK (date(end_date) >= date(start_date))
);

CREATE INDEX idx_memberships_member_status ON memberships (member_id, status);

CREATE TABLE class_sessions (
    class_id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    class_date TEXT NOT NULL,
    start_time TEXT NOT NULL,
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes BETWEEN 15 AND 240),
    room_name TEXT NOT NULL,
    capacity INTEGER NOT NULL CHECK (capacity BETWEEN 1 AND 80),
    level TEXT NOT NULL CHECK (level IN ('Beginner', 'Intermediate', 'Advanced')),
    trainer_id INTEGER NOT NULL,
    image_url TEXT,
    description TEXT NOT NULL,
    FOREIGN KEY (trainer_id) REFERENCES trainers (trainer_id) ON DELETE RESTRICT
);

CREATE INDEX idx_class_sessions_schedule ON class_sessions (class_date, start_time);

CREATE TABLE bookings (
    booking_id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER NOT NULL,
    class_id INTEGER NOT NULL,
    booking_date TEXT NOT NULL,
    attendance_status TEXT NOT NULL DEFAULT 'Booked' CHECK (attendance_status IN ('Booked', 'Attended', 'Cancelled', 'No Show')),
    notes TEXT,
    UNIQUE (member_id, class_id),
    FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES class_sessions (class_id) ON DELETE CASCADE
);

CREATE INDEX idx_bookings_class ON bookings (class_id);

CREATE TABLE payments (
    payment_id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER NOT NULL,
    membership_id INTEGER,
    amount NUMERIC NOT NULL CHECK (amount > 0),
    payment_method TEXT NOT NULL CHECK (payment_method IN ('Card', 'Cash', 'Bank Transfer')),
    payment_date TEXT NOT NULL,
    due_date TEXT NOT NULL,
    reference_code TEXT NOT NULL UNIQUE,
    status TEXT NOT NULL DEFAULT 'Completed' CHECK (status IN ('Completed', 'Pending', 'Refunded')),
    receipt_number TEXT UNIQUE,
    invoice_number TEXT NOT NULL UNIQUE,
    notes TEXT,
    FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    FOREIGN KEY (membership_id) REFERENCES memberships (membership_id) ON DELETE SET NULL
);

CREATE INDEX idx_payments_status_due ON payments (status, due_date);
CREATE INDEX idx_payments_member_date ON payments (member_id, payment_date);

CREATE TABLE attendance_records (
    attendance_id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER NOT NULL,
    class_id INTEGER,
    attendance_date TEXT NOT NULL,
    attendance_type TEXT NOT NULL CHECK (attendance_type IN ('Gym Check-in', 'Class Attendance')),
    status TEXT NOT NULL CHECK (status IN ('Present', 'Late', 'Absent')),
    recorded_by INTEGER,
    notes TEXT,
    FOREIGN KEY (member_id) REFERENCES members (member_id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES class_sessions (class_id) ON DELETE SET NULL,
    FOREIGN KEY (recorded_by) REFERENCES staff_accounts (staff_id) ON DELETE SET NULL
);

CREATE INDEX idx_attendance_member_date ON attendance_records (member_id, attendance_date);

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
    ('Aisha Khan', 'admin@pulsefit.local', '0400 900 111', 'Admin', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, datetime('now', '-1 day')),
    ('Jordan Miles', 'manager@pulsefit.local', '0400 900 222', 'Manager', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, datetime('now', '-2 day')),
    ('Sophie Lin', 'frontdesk@pulsefit.local', '0400 900 333', 'Front Desk', '$2y$10$AwG.hCAi4fm1U1Vvp9gIr.vOPKTwhlORPeTwSFWr7PfEJVryAFZu.', 1, datetime('now', '-4 hour'));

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
    ('Ava', 'Thompson', 'ava.thompson@pulsefit.demo', '0400 111 111', 'Female', '1996-03-14', 'Grace Thompson - 0400 555 111', 'assets/images/member-female-1.svg', date('now', '-180 day'), 'Active', 'Prefers early morning strength sessions.'),
    ('Liam', 'Carter', 'liam.carter@pulsefit.demo', '0400 222 222', 'Male', '1992-08-22', 'Mia Carter - 0400 555 222', 'assets/images/member-male-1.svg', date('now', '-140 day'), 'Active', 'Interested in athletic performance coaching.'),
    ('Mia', 'Fernandez', 'mia.fernandez@pulsefit.demo', '0400 333 333', 'Female', '1998-01-09', 'Luis Fernandez - 0400 555 333', 'assets/images/member-female-2.svg', date('now', '-90 day'), 'Active', 'Attends yoga and mobility programs.'),
    ('Noah', 'Wilson', 'noah.wilson@pulsefit.demo', '0400 444 444', 'Male', '1989-12-18', 'Emma Wilson - 0400 555 444', 'assets/images/member-male-2.svg', date('now', '-60 day'), 'Frozen', 'Membership temporarily frozen due to travel.'),
    ('Chloe', 'Singh', 'chloe.singh@pulsefit.demo', '0400 555 555', 'Female', '2000-06-11', 'Raj Singh - 0400 555 555', 'assets/images/member-female-1.svg', date('now', '-45 day'), 'Active', 'Likes class-based training and nutrition support.'),
    ('Ethan', 'Brooks', 'ethan.brooks@pulsefit.demo', '0400 666 666', 'Male', '1994-02-05', 'Ruby Brooks - 0400 555 666', 'assets/images/member-male-1.svg', date('now', '-240 day'), 'Inactive', 'Previous starter member; currently inactive.');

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
    (1, 3, date('now', '-120 day'), date('now', '+48 day'), 'Active'),
    (2, 2, date('now', '-60 day'), date('now', '+24 day'), 'Active'),
    (3, 4, date('now', '-200 day'), date('now', '+164 day'), 'Active'),
    (4, 1, date('now', '-42 day'), date('now', '-14 day'), 'Expired'),
    (5, 2, date('now', '-35 day'), date('now', '+49 day'), 'Pending Renewal'),
    (6, 1, date('now', '-90 day'), date('now', '-62 day'), 'Cancelled');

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
    ('Strength Foundations', date('now', '+1 day'), '06:30', 60, 'Studio A', 12, 'Beginner', 1, 'assets/images/class-strength.svg', 'Introductory strength class focused on safe lifting technique and confidence.'),
    ('Lunch Break HIIT', date('now', '+1 day'), '12:15', 45, 'Studio B', 16, 'Intermediate', 2, 'assets/images/class-hiit.svg', 'Fast circuit-based session built for busy members who want a strong midday workout.'),
    ('Evening Flow Yoga', date('now', '+2 day'), '18:00', 60, 'Zen Room', 20, 'Beginner', 3, 'assets/images/class-yoga.svg', 'Low-impact yoga session that supports mobility, breathing, and recovery.'),
    ('Boxing Basics', date('now', '+3 day'), '19:00', 50, 'Studio C', 14, 'Intermediate', 4, 'assets/images/class-boxing.svg', 'Technique-driven boxing class covering stance, combos, and pad work.'),
    ('Recovery Mobility', date('now', '+4 day'), '17:30', 45, 'Zen Room', 18, 'Beginner', 3, 'assets/images/class-mobility.svg', 'Mobility session to improve movement quality and reduce soreness.'),
    ('Performance HIIT', date('now', '-2 day'), '17:30', 45, 'Studio B', 18, 'Advanced', 2, 'assets/images/class-hiit.svg', 'High-intensity interval training session for confident members.');

INSERT INTO bookings (
    member_id,
    class_id,
    booking_date,
    attendance_status,
    notes
) VALUES
    (1, 1, date('now', '-1 day'), 'Booked', 'Needs coaching on squat depth.'),
    (1, 3, date('now'), 'Booked', 'Prefers a mat near the front.'),
    (2, 2, date('now', '-1 day'), 'Booked', 'Wants to focus on cardio endurance.'),
    (2, 6, date('now', '-3 day'), 'Attended', 'Completed all stations.'),
    (3, 1, date('now', '-1 day'), 'Booked', 'Interested in increasing load next session.'),
    (3, 4, date('now'), 'Booked', 'First boxing class.'),
    (3, 3, date('now'), 'Booked', 'Enjoys flexibility work.'),
    (5, 2, date('now', '-1 day'), 'Booked', 'Returning after study break.'),
    (5, 5, date('now'), 'Booked', 'Needs shoulder-friendly modifications.'),
    (1, 6, date('now', '-4 day'), 'Attended', 'Strong effort throughout the session.');

INSERT INTO attendance_records (
    member_id,
    class_id,
    attendance_date,
    attendance_type,
    status,
    recorded_by,
    notes
) VALUES
    (2, 6, date('now', '-2 day'), 'Class Attendance', 'Present', 2, 'Completed all stations and maintained pace.'),
    (1, 6, date('now', '-2 day'), 'Class Attendance', 'Present', 2, 'Strong effort throughout the session.'),
    (4, NULL, date('now', '-1 day'), 'Gym Check-in', 'Absent', 3, 'Membership frozen so no gym floor check-in.'),
    (3, NULL, date('now'), 'Gym Check-in', 'Present', 3, 'Visited gym floor for strength training.'),
    (5, 5, date('now'), 'Class Attendance', 'Late', 3, 'Arrived 10 minutes after warm-up.');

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
    (1, 1, 189.00, 'Card', date('now', '-80 day'), date('now', '-80 day'), 'PAY-1001', 'Completed', 'RCT-1001', 'INV-1001', 'Half-year premium plan activation.'),
    (2, 2, 99.00, 'Card', date('now', '-55 day'), date('now', '-55 day'), 'PAY-1002', 'Completed', 'RCT-1002', 'INV-1002', 'Quarterly plan renewal.'),
    (3, 3, 349.00, 'Bank Transfer', date('now', '-40 day'), date('now', '-40 day'), 'PAY-1003', 'Completed', 'RCT-1003', 'INV-1003', 'Annual athlete plan payment.'),
    (4, 4, 39.99, 'Cash', date('now', '-44 day'), date('now', '-44 day'), 'PAY-1004', 'Completed', 'RCT-1004', 'INV-1004', 'Starter plan purchase before account freeze.'),
    (5, 5, 99.00, 'Bank Transfer', date('now', '-12 day'), date('now', '-12 day'), 'PAY-1005', 'Completed', 'RCT-1005', 'INV-1005', 'Quarterly membership payment.'),
    (1, 1, 25.00, 'Card', date('now', '-5 day'), date('now', '-5 day'), 'PAY-1006', 'Completed', 'RCT-1006', 'INV-1006', 'Private mobility consultation.'),
    (2, 2, 35.00, 'Cash', date('now', '-3 day'), date('now', '-3 day'), 'PAY-1007', 'Completed', 'RCT-1007', 'INV-1007', 'Nutrition workshop add-on.'),
    (5, 5, 15.00, 'Card', date('now', '-2 day'), date('now', '-1 day'), 'PAY-1008', 'Pending', NULL, 'INV-1008', 'Smoothie bar credit top-up; reminder needed.'),
    (3, 3, 40.00, 'Card', date('now', '-1 day'), date('now', '-1 day'), 'PAY-1009', 'Completed', 'RCT-1009', 'INV-1009', 'Athlete testing session.'),
    (1, 1, 12.00, 'Cash', date('now', '-1 day'), date('now', '-1 day'), 'PAY-1010', 'Refunded', 'RCT-1010', 'INV-1010', 'Cancelled towel service fee refund.');

PRAGMA user_version = 2;
