<?php
session_start();
include "koneksi.php"; // Ambil koneksi ke db

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $identifier = $_POST['identifier']; // Bisa NIM atau Email
  $password = $_POST['password'];

  $debug_log = __DIR__ . '/login_debug_user.log';
  $t_start = microtime(true);

  // Gunakan prepared statement untuk mencegah SQL Injection
  // Cari pengguna berdasarkan NIM atau Email
  $query = "SELECT * FROM tb_users WHERE nim = ? OR email = ?";
  $stmt = mysqli_prepare($connect, $query);
  mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
  $t_after_bind = microtime(true);
  mysqli_stmt_execute($stmt);
  $t_after_execute = microtime(true);
  $result = mysqli_stmt_get_result($stmt);
  $t_after_getresult = microtime(true);
  $user = mysqli_fetch_assoc($result);
  $t_after_fetch = microtime(true);

  // Memeriksa apakah pengguna ditemukan
  if ($user) {
    // Verifikasi password yang dimasukkan dengan password hash di database
    if (password_verify($password, $user['password'])) {
      // Password cocok, buat session
      $_SESSION['user_id'] = $user['user_id']; // Simpan user_id string (mhsXXX)
      $_SESSION['user_nim'] = $user['nim'];
      $_SESSION['user_nama'] = $user['nama'];
      $t_after_verify = microtime(true);
      $log = sprintf("[%s] USER LOGIN SUCCESS id=%s ident=%s ip=%s times:bind=%.4f exec=%.4f getres=%.4f fetch=%.4f verify=%.4f total=%.4f\n",
        date('Y-m-d H:i:s'), $user['user_id'] ?? 'unknown', $identifier, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $t_after_bind - $t_start,
        $t_after_execute - $t_after_bind,
        $t_after_getresult - $t_after_execute,
        $t_after_fetch - $t_after_getresult,
        $t_after_verify - $t_after_fetch,
        $t_after_verify - $t_start
      );
      @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
      // close session write before redirect to avoid blocking
      session_write_close();
      // Redirect ke halaman dashboard atau konsultasi pengguna (misal: user-dashboard.php)
      // Arahkan ke halaman konsultasi yang baru
      header('location:../konsultasi-form.php');
      exit;
    } else {
      // Password salah
      $t_after_verify = microtime(true);
      $log = sprintf("[%s] USER LOGIN FAIL(auth) ident=%s ip=%s times:bind=%.4f exec=%.4f getres=%.4f fetch=%.4f verify=%.4f total=%.4f\n",
        date('Y-m-d H:i:s'), $identifier, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $t_after_bind - $t_start,
        $t_after_execute - $t_after_bind,
        $t_after_getresult - $t_after_execute,
        $t_after_fetch - $t_after_getresult,
        $t_after_verify - $t_after_fetch,
        $t_after_verify - $t_start
      );
      @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
      echo "<script>alert('Maaf, NIM/Email atau Password Anda salah!'); window.location=('../login-user.php');</script>";
      exit;
    }
  } else {
    // Pengguna tidak ditemukan
    $t_after_fetch = microtime(true);
    $log = sprintf("[%s] USER LOGIN FAIL(nouser) ident=%s ip=%s times:bind=%.4f exec=%.4f getres=%.4f fetch=%.4f total=%.4f\n",
      date('Y-m-d H:i:s'), $identifier, $_SERVER['REMOTE_ADDR'] ?? 'unknown',
      $t_after_bind - $t_start,
      $t_after_execute - $t_after_bind,
      $t_after_getresult - $t_after_execute,
      $t_after_fetch - $t_after_getresult,
      $t_after_fetch - $t_start
    );
    @file_put_contents($debug_log, $log, FILE_APPEND | LOCK_EX);
    echo "<script>alert('Maaf, NIM/Email atau Password Anda salah!'); window.location=('../login-user.php');</script>";
    exit;
  }
}
