<?php
session_start();
if (!isset($_SESSION['user_pakar'])) {
  header("location:../loginpakar.php");
  exit;
}
include_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_SESSION['user_pakar'];
  $password_lama = $_POST['password_lama'];
  $password_baru = $_POST['password_baru'];
  $konfirmasi_password = $_POST['konfirmasi_password'];

  // 1. Ambil hash password saat ini dari database
  $stmt = mysqli_prepare($connect, "SELECT password FROM tb_admin WHERE username = ?");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $user = mysqli_fetch_assoc($result);

  if (!$user) {
    echo "<script>alert('Terjadi kesalahan: User tidak ditemukan.'); window.location=('../pakar-profil.php');</script>";
    exit;
  }

  // 2. Verifikasi password lama
  if (!password_verify($password_lama, $user['password'])) {
    echo "<script>alert('Password lama yang Anda masukkan salah.'); window.location=('../pakar-profil.php');</script>";
    exit;
  }

  // 3. Pastikan password baru dan konfirmasi cocok
  if ($password_baru !== $konfirmasi_password) {
    echo "<script>alert('Password baru dan konfirmasi password tidak cocok.'); window.location=('../pakar-profil.php');</script>";
    exit;
  }

  // 4. Hash password baru dan update ke database
  $hash_password_baru = password_hash($password_baru, PASSWORD_DEFAULT);
  $update_stmt = mysqli_prepare($connect, "UPDATE tb_admin SET password = ? WHERE username = ?");
  mysqli_stmt_bind_param($update_stmt, "ss", $hash_password_baru, $username);

  if (mysqli_stmt_execute($update_stmt)) {
    echo "<script>alert('Password berhasil diperbarui.'); window.location=('../pakar-profil.php');</script>";
  } else {
    echo "<script>alert('Gagal memperbarui password. Silakan coba lagi.'); window.location=('../pakar-profil.php');</script>";
  }
}
