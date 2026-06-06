<?php
$db_host = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "edusafe_ai";

$conn = mysqli_connect($db_host, $db_user, $db_password);

if (!$conn) {
    die("Kết nối database thất bại. Hãy bật MySQL trong XAMPP: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

mysqli_query(
    $conn,
    "CREATE DATABASE IF NOT EXISTS `$db_name`
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci"
);

if (!mysqli_select_db($conn, $db_name)) {
    die("Không thể chọn database $db_name: " . mysqli_error($conn));
}

$schema_queries = [
    "CREATE TABLE IF NOT EXISTS surveys (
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
    )",
    "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS form_id INT NULL AFTER id",
    "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS isolated VARCHAR(10) AFTER bullying_seen",
    "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS need_support VARCHAR(10) AFTER isolated",
    "CREATE TABLE IF NOT EXISTS survey_forms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        target_group VARCHAR(100),
        public_token VARCHAR(64) NOT NULL UNIQUE,
        status VARCHAR(20) DEFAULT 'active',
        admin_feedback TEXT,
        created_by VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS schools (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        address VARCHAR(255),
        contact_email VARCHAR(120),
        contact_phone VARCHAR(40),
        status VARCHAR(20) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        school_id INT NULL,
        name VARCHAR(80) NOT NULL,
        teacher_name VARCHAR(120),
        school_year VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        class_id INT NULL,
        student_code VARCHAR(50),
        full_name VARCHAR(120),
        gender VARCHAR(20),
        status VARCHAR(20) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS safety_locations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        risk_level VARCHAR(30) DEFAULT 'Theo dõi',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS peer_mentors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_code VARCHAR(50),
        full_name VARCHAR(120),
        class_name VARCHAR(50),
        strengths VARCHAR(255),
        status VARCHAR(30) DEFAULT 'Sẵn sàng',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS chatbot_conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        conversation_id INT NULL,
        student_code VARCHAR(50),
        message TEXT,
        emotion VARCHAR(50),
        risk_score INT DEFAULT 0,
        bot_reply TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS chatbot_threads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_code VARCHAR(50) NOT NULL,
        class_name VARCHAR(50),
        title VARCHAR(160) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    "ALTER TABLE chatbot_conversations ADD COLUMN IF NOT EXISTS conversation_id INT NULL AFTER id",
    "CREATE TABLE IF NOT EXISTS risk_assessments (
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
    )",
    "CREATE TABLE IF NOT EXISTS alerts (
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
    )",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS assessment_id INT NULL AFTER source_id",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS student_id INT NULL AFTER assessment_id",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS student_code VARCHAR(50) AFTER student_id",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS class_name VARCHAR(50) AFTER student_code",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS risk_score INT DEFAULT 0 AFTER class_name",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS alert_level VARCHAR(30) AFTER risk_score",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS verified_by VARCHAR(80) NULL AFTER status",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS verified_at TIMESTAMP NULL AFTER verified_by",
    "ALTER TABLE alerts ADD COLUMN IF NOT EXISTS review_note TEXT NULL AFTER verified_at",
    "CREATE TABLE IF NOT EXISTS reports (
        id INT AUTO_INCREMENT PRIMARY KEY,
        class_name VARCHAR(50),
        area VARCHAR(100),
        content TEXT,
        severity VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS area_marks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        class_name VARCHAR(50),
        area VARCHAR(100),
        reason TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS peer_support_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_code VARCHAR(50),
        class_name VARCHAR(50),
        topic VARCHAR(100),
        preferred_support VARCHAR(100),
        content TEXT,
        severity VARCHAR(50),
        status VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS simulation_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_code VARCHAR(50),
        class_name VARCHAR(50),
        scenario TEXT,
        choice_text TEXT,
        empathy_score INT,
        feedback TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50),
        password VARCHAR(255),
        role VARCHAR(30) DEFAULT 'admin',
        full_name VARCHAR(120) NULL,
        email VARCHAR(120) NULL,
        school_id INT NULL,
        class_id INT NULL
    )",
    "ALTER TABLE admins ADD COLUMN IF NOT EXISTS role VARCHAR(30) DEFAULT 'admin'",
    "ALTER TABLE admins ADD COLUMN IF NOT EXISTS full_name VARCHAR(120) NULL AFTER role",
    "ALTER TABLE admins ADD COLUMN IF NOT EXISTS email VARCHAR(120) NULL AFTER full_name",
    "ALTER TABLE admins ADD COLUMN IF NOT EXISTS school_id INT NULL AFTER full_name",
    "ALTER TABLE admins ADD COLUMN IF NOT EXISTS class_id INT NULL AFTER school_id",
    "UPDATE admins SET email = CONCAT(username, '@edusafe.local') WHERE email IS NULL OR email = ''",
    "CREATE TABLE IF NOT EXISTS password_reset_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(120) NOT NULL,
        role VARCHAR(30) NULL,
        status VARCHAR(20) DEFAULT 'pending',
        requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        processed_at TIMESTAMP NULL,
        processed_by VARCHAR(80) NULL,
        note TEXT NULL
    )",
    "CREATE TABLE IF NOT EXISTS account_notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        recipient_id INT NOT NULL,
        sender_username VARCHAR(80),
        title VARCHAR(150) NOT NULL,
        message TEXT NOT NULL,
        status VARCHAR(20) DEFAULT 'unread',
        read_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "UPDATE admins SET role = 'admin' WHERE role IS NULL OR role = ''"
];

foreach ($schema_queries as $query) {
    if (!mysqli_query($conn, $query)) {
        die("Lỗi khởi tạo database: " . mysqli_error($conn));
    }
}

$admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM admins"))["total"] ?? 0;
if (intval($admin_count) === 0) {
    mysqli_query(
        $conn,
        "INSERT INTO admins(username, password, role) VALUES
        ('admin', MD5('123456'), 'admin'),
        ('superadmin', MD5('super123'), 'super_admin'),
        ('student', MD5('student123'), 'student')"
    );
}
?>
