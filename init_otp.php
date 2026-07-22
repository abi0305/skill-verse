<?php
// init_otp.php – ensures OTP related DB structures exist.
require_once 'db.php';
// Add email_verified column to udemy_users if not present
$addCol = "ALTER TABLE udemy_users ADD COLUMN IF NOT EXISTS email_verified TINYINT DEFAULT 0";
$conn->query($addCol); // safely adds column if missing
// Create email_otps table if not exists
$createTable = "CREATE TABLE IF NOT EXISTS email_otps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    email VARCHAR(255) NOT NULL,
    otp_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    is_used TINYINT DEFAULT 0,
    INDEX (user_id),
    INDEX (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($createTable);
// Ensure the is_used column exists (for older tables)
$conn->query("ALTER TABLE email_otps ADD COLUMN IF NOT EXISTS is_used TINYINT DEFAULT 0");
?>
