<?php
// File ini hanya untuk membuat hash password.
// Setelah mendapatkan hash, file ini bisa dihapus untuk keamanan.

// 1. Ganti 'password_admin_anda' dengan password yang Anda inginkan.
$password_plaintext = 'admin123'; // <-- Ganti ini

// 2. Kode ini akan membuat hash yang aman.
$hash = password_hash($password_plaintext, PASSWORD_DEFAULT);

// 3. Tampilkan hash agar bisa Anda salin.
echo "Password Anda: " . htmlspecialchars($password_plaintext) . "<br>";
echo "Hash untuk Disimpan di Database: <br>";
echo "<strong>" . htmlspecialchars($hash) . "</strong>";
