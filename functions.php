<?php
require_once 'config.php';

// Add Wish
function addWish($guest_name, $wish_text) {
    global $conn;
    
    $guest_name = htmlspecialchars($conn->real_escape_string($guest_name));
    $wish_text = htmlspecialchars($conn->real_escape_string($wish_text));
    
    $sql = "INSERT INTO wishes (guest_name, wish_text) VALUES ('$guest_name', '$wish_text')";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Get All Wishes
function getAllWishes() {
    global $conn;
    
    $sql = "SELECT * FROM wishes ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $wishes = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $wishes[] = $row;
        }
    }
    
    return $wishes;
}

// Get Gallery Images
function getGalleryImages() {
    global $conn;
    
    $sql = "SELECT * FROM gallery ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $images = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }
    }
    
    return $images;
}

// Add Image to Gallery
function addImageToGallery($filename, $caption = '') {
    global $conn;
    
    $filename = htmlspecialchars($conn->real_escape_string($filename));
    $caption = htmlspecialchars($conn->real_escape_string($caption));
    
    $sql = "INSERT INTO gallery (image_filename, image_caption) VALUES ('$filename', '$caption')";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Format date in Indonesian
function formatDateIndonesian($date) {
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    
    $timestamp = strtotime($date);
    $day_name = $days[date('w', $timestamp)];
    $day = date('j', $timestamp);
    $month = $months[date('n', $timestamp) - 1];
    $year = date('Y', $timestamp);
    
    return "$day_name, $day $month $year";
}
?>
