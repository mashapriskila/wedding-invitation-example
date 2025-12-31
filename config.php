<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wedding_invitation');

// Wedding Details
define('GROOM_NAME', 'Nama Pengantin Laki-laki');
define('BRIDE_NAME', 'Nama Pengantin Perempuan');
define('WEDDING_DATE', '2026-06-15'); // Format: YYYY-MM-DD
define('WEDDING_TIME', '14:00'); // Format: HH:MM
define('WEDDING_LOCATION', 'Gedung Pernikahan ABC, Jalan Contoh No. 123, Kota, Indonesia');

// Create Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    // Create database if not exists
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database
    $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $conn->select_db(DB_NAME);
    
    // Create tables
    // Wishes Table
    $wishes_table = "CREATE TABLE IF NOT EXISTS wishes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        guest_name VARCHAR(100) NOT NULL,
        wish_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($wishes_table);
    
    // Gallery Table
    $gallery_table = "CREATE TABLE IF NOT EXISTS gallery (
        id INT PRIMARY KEY AUTO_INCREMENT,
        image_filename VARCHAR(255) NOT NULL,
        image_caption VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($gallery_table);
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
