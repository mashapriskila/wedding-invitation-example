<?php
header('Content-Type: application/json');

require_once '../config.php';
require_once '../functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_name = isset($_POST['guest_name']) ? trim($_POST['guest_name']) : '';
    $wish_text = isset($_POST['wish_text']) ? trim($_POST['wish_text']) : '';
    
    // Validation
    if (empty($guest_name) || empty($wish_text)) {
        echo json_encode([
            'success' => false,
            'message' => 'Nama dan ucapan harus diisi'
        ]);
        exit;
    }
    
    if (strlen($guest_name) > 100) {
        echo json_encode([
            'success' => false,
            'message' => 'Nama terlalu panjang (maksimal 100 karakter)'
        ]);
        exit;
    }
    
    if (strlen($wish_text) > 1000) {
        echo json_encode([
            'success' => false,
            'message' => 'Ucapan terlalu panjang (maksimal 1000 karakter)'
        ]);
        exit;
    }
    
    // Add wish to database
    if (addWish($guest_name, $wish_text)) {
        echo json_encode([
            'success' => true,
            'message' => 'Ucapan Anda telah berhasil ditambahkan!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menambahkan ucapan. Silakan coba lagi.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
}
?>
