CREATE DATABASE IF NOT EXISTS edusafe_ai
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE edusafe_ai;

CREATE TABLE IF NOT EXISTS surveys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NULL,
    student_code VARCHAR(50),
    class_name VARCHAR(50),
    mood_score INT,
    safety_score INT,
    stress_score INT,
    respect_score INT,
    bullying_seen VARCHAR(10),
    isolated VARCHAR(10),
    need_support VARCHAR(10),
    note TEXT,
    risk_score INT,
    risk_level VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS classroom_climate_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    period_label VARCHAR(50),
    participation_score INT DEFAULT 0,
    attention_score INT DEFAULT 0,
    isolation_signal VARCHAR(30) DEFAULT 'Thap',
    conflict_signal VARCHAR(30) DEFAULT 'Thap',
    harmony_score INT DEFAULT 0,
    engagement_score INT DEFAULT 0,
    people_count INT DEFAULT 0,
    gesture_summary JSON NULL,
    source_type VARCHAR(100) DEFAULT 'YOLO Pose + OpenCV',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS classroom_camera_sources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    camera_name VARCHAR(100) NOT NULL,
    source_url VARCHAR(255) NOT NULL,
    source_type VARCHAR(30) DEFAULT 'DroidCam',
    ai_service_url VARCHAR(255) DEFAULT 'http://127.0.0.1:8000',
    status VARCHAR(30) DEFAULT 'active',
    last_connected_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE surveys ADD COLUMN IF NOT EXISTS form_id INT NULL AFTER id;
ALTER TABLE surveys ADD COLUMN IF NOT EXISTS isolated VARCHAR(10) AFTER bullying_seen;
ALTER TABLE surveys ADD COLUMN IF NOT EXISTS need_support VARCHAR(10) AFTER isolated;

CREATE TABLE IF NOT EXISTS survey_forms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    target_group VARCHAR(100),
    public_token VARCHAR(64) NOT NULL UNIQUE,
    status VARCHAR(20) DEFAULT 'active',
    admin_feedback TEXT,
    created_by VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS schools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    address VARCHAR(255),
    contact_email VARCHAR(120),
    contact_phone VARCHAR(40),
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NULL,
    name VARCHAR(80) NOT NULL,
    teacher_name VARCHAR(120),
    school_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NULL,
    student_code VARCHAR(50),
    full_name VARCHAR(120),
    gender VARCHAR(20),
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS safety_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    risk_level VARCHAR(30) DEFAULT 'Theo dõi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS peer_mentors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    full_name VARCHAR(120),
    class_name VARCHAR(50),
    strengths VARCHAR(255),
    status VARCHAR(30) DEFAULT 'Sẵn sàng',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS chatbot_conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    message TEXT,
    emotion VARCHAR(50),
    risk_score INT DEFAULT 0,
    bot_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS risk_assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source_type VARCHAR(50) NOT NULL,
    source_id INT NULL,
    student_code VARCHAR(50),
    class_name VARCHAR(50),
    content_excerpt TEXT,
    negative_score INT DEFAULT 0,
    stress_score INT DEFAULT 0,
    bullying_score INT DEFAULT 0,
    suicide_score INT DEFAULT 0,
    risk_score INT DEFAULT 0,
    alert_level VARCHAR(30),
    factors TEXT,
    recommendation TEXT,
    review_status VARCHAR(30) DEFAULT 'Cho xac minh',
    reviewed_by VARCHAR(80) NULL,
    reviewed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source_type VARCHAR(50),
    source_id INT NULL,
    assessment_id INT NULL,
    student_id INT NULL,
    student_code VARCHAR(50),
    class_name VARCHAR(50),
    risk_score INT DEFAULT 0,
    alert_level VARCHAR(30),
    title VARCHAR(150),
    severity VARCHAR(30),
    recommendation TEXT,
    status VARCHAR(30) DEFAULT 'Cho xac minh',
    verified_by VARCHAR(80) NULL,
    verified_at TIMESTAMP NULL,
    review_note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50),
    area VARCHAR(100),
    content TEXT,
    severity VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS area_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50),
    area VARCHAR(100),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS peer_support_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    class_name VARCHAR(50),
    topic VARCHAR(100),
    preferred_support VARCHAR(100),
    content TEXT,
    severity VARCHAR(50),
    status VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS simulation_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    class_name VARCHAR(50),
    scenario TEXT,
    choice_text TEXT,
    empathy_score INT,
    feedback TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role VARCHAR(30) DEFAULT 'admin',
    full_name VARCHAR(120) NULL,
    email VARCHAR(120) NULL,
    phone VARCHAR(40) NULL,
    profile_background VARCHAR(255) NULL,
    school_id INT NULL,
    class_id INT NULL
);

ALTER TABLE admins ADD COLUMN IF NOT EXISTS role VARCHAR(30) DEFAULT 'admin';
ALTER TABLE admins ADD COLUMN IF NOT EXISTS full_name VARCHAR(120) NULL AFTER role;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS email VARCHAR(120) NULL AFTER full_name;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS phone VARCHAR(40) NULL AFTER email;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS profile_background VARCHAR(255) NULL AFTER phone;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS school_id INT NULL AFTER profile_background;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS class_id INT NULL AFTER school_id;

CREATE TABLE IF NOT EXISTS account_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT NOT NULL,
    sender_username VARCHAR(80),
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'unread',
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

UPDATE admins SET role = 'admin' WHERE role IS NULL OR role = '';

INSERT INTO admins(username, password, role)
SELECT 'admin', MD5('123456'), 'admin'
WHERE (SELECT COUNT(*) FROM admins) = 0;

INSERT INTO admins(username, password, role)
SELECT 'superadmin', MD5('super123'), 'super_admin'
WHERE (SELECT COUNT(*) FROM admins) = 1
  AND EXISTS (SELECT 1 FROM admins WHERE username = 'admin');

INSERT INTO admins(username, password, role)
SELECT 'student', MD5('student123'), 'student'
WHERE (SELECT COUNT(*) FROM admins) = 2
  AND EXISTS (SELECT 1 FROM admins WHERE username = 'admin')
  AND EXISTS (SELECT 1 FROM admins WHERE username = 'superadmin');
