<?php
session_start();
include "koneksi.php"; // Ambil koneksi ke db

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $identifier = $_POST['identifier']; // Bisa NIM atau Email
  $password = $_POST['password'];

  // Gunakan prepared statement untuk mencegah SQL Injection
  // Cari pengguna berdasarkan NIM atau Email
  $query = "SELECT * FROM tb_users WHERE nim = ? OR email = ?";
  $stmt = mysqli_prepare($connect, $query);
  mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $user = mysqli_fetch_assoc($result);

  // Memeriksa apakah pengguna ditemukan
  if ($user) {
    // Verifikasi password yang dimasukkan dengan password hash di database
    if (password_verify($password, $user['password'])) {
      // Password cocok, buat session
      $_SESSION['user_id'] = $user['user_id']; // Simpan user_id string (mhsXXX)
      $_SESSION['user_nim'] = $user['nim'];
      $_SESSION['user_nama'] = $user['nama'];
      // Redirect ke halaman dashboard atau konsultasi pengguna (misal: user-dashboard.php)
      // Arahkan ke halaman konsultasi yang baru
      header('location:../konsultasi-form.php');
      exit;
    } else {
      // Password salah
      echo "<script>alert('Maaf, NIM/Email atau Password Anda salah!'); window.location=('../login-user.php');</script>";
      exit;
    }
  } else {
    // Pengguna tidak ditemukan
    echo "<script>alert('Maaf, NIM/Email atau Password Anda salah!'); window.location=('../login-user.php');</script>";
    exit;
  }
}
