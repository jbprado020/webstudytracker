<?php
require_once __DIR__ . '/db_connection.php';

$db = getDB();

$sql = "CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    study_date DATE NOT NULL,
    duration INT NOT NULL COMMENT 'duration in minutes',
    notes TEXT,
    image VARCHAR(512),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($db->query($sql) === TRUE) {
    echo "Table 'studies' created or already exists.";
} else {
    echo "Error creating table: " . $db->error;
}
