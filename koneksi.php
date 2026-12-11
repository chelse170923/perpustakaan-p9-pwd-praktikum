<?php
// Sesuaikan jika user/password MySQL berbeda
try {
    $db = new PDO('mysql:host=localhost;dbname=perpustakaan;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Koneksi gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.');
}
