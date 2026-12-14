<?php
declare(strict_types=1);

/*
  Update these values to match your local MySQL installation.
  Keep this file private when uploading your project to hosting.
*/
$DB_HOST = '127.0.0.1';
$DB_NAME = 'registration_db';
$DB_USER = 'root';
$DB_PASS = 'Zoro#044';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS application_records (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            application_code VARCHAR(32) NOT NULL UNIQUE,
            full_name VARCHAR(120) NOT NULL,
            date_of_birth DATE NOT NULL,
            gender VARCHAR(30) NOT NULL,
            father_name VARCHAR(120) NOT NULL,
            mother_name VARCHAR(120) NOT NULL,
            nationality VARCHAR(80) NOT NULL,
            email VARCHAR(160) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            alternate_mobile VARCHAR(20) DEFAULT NULL,
            address TEXT NOT NULL,
            city VARCHAR(80) NOT NULL,
            state VARCHAR(80) NOT NULL,
            pin_code VARCHAR(12) NOT NULL,
            qualification VARCHAR(100) NOT NULL,
            institution VARCHAR(180) NOT NULL,
            university_board VARCHAR(160) NOT NULL,
            course_branch VARCHAR(120) NOT NULL,
            passing_year VARCHAR(10) NOT NULL,
            percentage VARCHAR(20) NOT NULL,
            application_category VARCHAR(80) NOT NULL,
            purpose VARCHAR(180) NOT NULL,
            skills_interests TEXT NOT NULL,
            additional_comments TEXT DEFAULT NULL,
            declaration_accepted TINYINT(1) NOT NULL DEFAULT 0,
            submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (PDOException $e) {
    http_response_code(500);
    exit(
        '<h2>Database connection failed</h2>' .
        '<p>Check the MySQL service and the database details in <code>config.php</code>.</p>' .
        '<p>Technical message: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
    );
}
