<?php
include("koneksi.php");

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Ambil data dari form
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $angkatan = $_POST['angkatan'];
  $password_plain = $_POST['password'];

  // 1. Cek apakah NIM atau Email sudah ada
  $check_query = "SELECT nim, email FROM tb_users WHERE nim = ? OR email = ?";
  $check_stmt = mysqli_prepare($connect, $check_query);
  mysqli_stmt_bind_param($check_stmt, "ss", $nim, $email);
  mysqli_stmt_execute($check_stmt);
  $result = mysqli_stmt_get_result($check_stmt);

  if (mysqli_num_rows($result) > 0) {
    $existing_user = mysqli_fetch_assoc($result);
    if ($existing_user['nim'] == $nim) {
      echo "<script>alert('Registrasi gagal: NIM sudah terdaftar.'); window.location=('../sign-in-user.php');</script>";
    } elseif ($existing_user['email'] == $email) {
      echo "<script>alert('Registrasi gagal: Email sudah terdaftar.'); window.location=('../sign-in-user.php');</script>";
    }
    exit;
  }
  mysqli_stmt_close($check_stmt);

  // 2. Jika belum ada, lanjutkan proses registrasi
  $password_hash = password_hash($password_plain, PASSWORD_DEFAULT); // Hash password untuk keamanan

  // Dapatkan ID berikutnya untuk membuat user_id
  $result_max_id = mysqli_query($connect, "SELECT MAX(CAST(SUBSTRING(user_id, 4) AS UNSIGNED)) as max_id FROM tb_users");
  $row_max_id = mysqli_fetch_assoc($result_max_id);
  $next_id = ($row_max_id['max_id'] ?? 0) + 1;
  $user_id = "mhs" . $next_id;

  $insert_query = "INSERT INTO tb_users (user_id, nim, nama, email, angkatan, password) VALUES (?, ?, ?, ?, ?, ?)";
  $insert_stmt = mysqli_prepare($connect, $insert_query);

  if ($insert_stmt) {
    mysqli_stmt_bind_param($insert_stmt, "ssssss", $user_id, $nim, $nama, $email, $angkatan, $password_hash);

    if (mysqli_stmt_execute($insert_stmt)) {
      echo "<script>alert('Registrasi berhasil! Silakan login dengan NIM atau Email Anda.'); window.location=('../login-user.php');</script>";
    } else {
      echo "<script>alert('Error saat registrasi: " . mysqli_error($connect) . "'); window.location=('../sign-in-user.php');</script>";
    }
    mysqli_stmt_close($insert_stmt);
  } else {
    echo "<script>alert('Error menyiapkan statement: " . mysqli_error($connect) . "'); window.location=('../sign-in-user.php');</script>";
  }
} else {
  // Jika diakses langsung tanpa POST, redirect kembali ke halaman registrasi
  header('location:../sign-in-user.php');
  exit;
}

mysqli_close($connect);
