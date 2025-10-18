<?php
session_start();
include "koneksi.php"; //ambil koneksi ke db

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

// debug log path (appendable)
$debug_log = __DIR__ . '/login_debug.log';

  $username = $_POST['username'];
  $password = $_POST['password'];

  // Gunakan prepared statement untuk mencegah SQL Injection

  // start timing
  $t_start = microtime(true);

  // Ambil password hash dari database berdasarkan username
  $query = "SELECT * FROM tb_admin WHERE username = ?";
  $stmt = mysqli_prepare($connect, $query);
  mysqli_stmt_bind_param($stmt, "s", $username);
  $t_after_prepare = microtime(true);
  mysqli_stmt_execute($stmt);
  $t_after_bind = microtime(true);
  $result = mysqli_stmt_get_result($stmt);
  $t_after_execute = microtime(true);
  $row = mysqli_fetch_assoc($result);
  $t_after_getresult = microtime(true);

  $t_after_fetch = microtime(true);
  // Memeriksa apakah username ditemukan
  if ($row) {
    // Verifikasi password yang dimasukkan dengan password hash di database
    if (password_verify($password, $row['password'])) {
      // Password cocok, buat session
      $_SESSION['user_pakar'] = $row['username']; //menyimpan session username
      $t_after_verify = microtime(true);
      // write debug log (no password)
      $log = sprintf("[%s] LOGIN SUCCESS user=%s ip=%s times:prepare=%.4f bind=%.4f exec=%.4f getres=%.4f fetch=%.4f verify=%.4f total=%.4f\n",
        date('Y-m-d H:i:s'), $username, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $t_after_prepare - $t_start,
        $t_after_bind - $t_after_prepare,
        $t_after_execute - $t_after_bind,
        $t_after_getresult - $t_after_execute,
        $t_after_fetch - $t_after_getresult,
        $t_after_verify - $t_after_fetch,
        $t_after_verify - $t_start
      );
      @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
      header('location:../pakar-home.php'); // Perbaiki path redirect
      exit;
    } else {
      $t_after_verify = microtime(true);
      $log = sprintf("[%s] LOGIN FAIL(user) user=%s ip=%s times:prepare=%.4f bind=%.4f exec=%.4f getres=%.4f fetch=%.4f verify=%.4f total=%.4f\n",
        date('Y-m-d H:i:s'), $username, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $t_after_prepare - $t_start,
        $t_after_bind - $t_after_prepare,
        $t_after_execute - $t_after_bind,
        $t_after_getresult - $t_after_execute,
        $t_after_fetch - $t_after_getresult,
        $t_after_verify - $t_after_fetch,
        $t_after_verify - $t_start
      );
      @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
      // Password salah
      echo "<script>alert('Maaf, Username atau Password anda salah!'); window.location=('../loginpakar.php');</script>";
      exit;
    }
  } else {
    $t_after_fetch = microtime(true);
    $log = sprintf("[%s] LOGIN FAIL(nouser) user=%s ip=%s times:prepare=%.4f bind=%.4f exec=%.4f getres=%.4f fetch=%.4f total=%.4f\n",
      date('Y-m-d H:i:s'), $username, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
      $t_after_prepare - $t_start,
      $t_after_bind - $t_after_prepare,
      $t_after_execute - $t_after_bind,
      $t_after_getresult - $t_after_execute,
      $t_after_fetch - $t_after_getresult,
      $t_after_fetch - $t_start
    );
    @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
    // Username tidak ditemukan
    echo "<script>alert('Maaf, Username atau Password anda salah!'); window.location=('../loginpakar.php');</script>";
    exit;
  }
}
