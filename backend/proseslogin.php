<?php
session_start();
include "koneksi.php"; //ambil koneksi ke db

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Gunakan prepared statement untuk mencegah SQL Injection
  // Ambil password hash dari database berdasarkan username
  $query = "SELECT * FROM tb_admin WHERE username = ?";
  $stmt = mysqli_prepare($connect, $query);
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($result);

  // Memeriksa apakah username ditemukan
  if ($row) {
    // Verifikasi password yang dimasukkan dengan password hash di database
    if (password_verify($password, $row['password'])) {
      // Password cocok, buat session
      $_SESSION['user_pakar'] = $row['username']; //menyimpan session username
      header('location:../pakar-home.php'); // Perbaiki path redirect
      exit;
    } else {
      // Password salah
      echo "<script>alert('Maaf, Username atau Password anda salah!'); window.location=('../loginpakar.php');</script>";
      exit;
    }
  } else {
    // Username tidak ditemukan
    echo "<script>alert('Maaf, Username atau Password anda salah!'); window.location=('../loginpakar.php');</script>";
    exit;
  }
}
