<?php
session_start();
if (!isset($_SESSION['user_pakar'])) {
  header("location:../loginpakar.php");
  exit;
}
include_once "koneksi.php";

$aksi = $_REQUEST['aksi'] ?? '';
$jenis = $_REQUEST['jenis'] ?? '';
$kode = $_REQUEST['kode'] ?? '';

$table_name = '';
$pk_name = '';
$redirect_url = '';

switch ($jenis) {
  case 'aktivitas':
    $table_name = 'kriteria_aktivitas';
    $pk_name = 'kode_aktivitas';
    $redirect_url = '../pakar-kriteria-aktivitas.php';
    break;
  case 'minat':
    $table_name = 'kriteria_minat';
    $pk_name = 'kode_minat';
    $redirect_url = '../pakar-kriteria-minat.php';
    break;
  case 'nilai':
    $table_name = 'kriteria_nilai';
    $pk_name = 'kode_nilai';
    $redirect_url = '../pakar-kriteria-nilai.php';
    break;
  default:
    die("Jenis kriteria tidak valid.");
}

switch ($aksi) {
  case 'simpan':
    if ($jenis == 'aktivitas' || $jenis == 'minat') {
      $sql = "INSERT INTO $table_name ($pk_name, nama_kriteria, bobot_persen, pro_rpl_poin, pro_sk_poin) VALUES (?, ?, ?, ?, ?)";
      $stmt = mysqli_prepare($connect, $sql);
      mysqli_stmt_bind_param($stmt, "ssddd", $_POST['kode'], $_POST['nama_kriteria'], $_POST['bobot_persen'], $_POST['pro_rpl_poin'], $_POST['pro_sk_poin']);
    } elseif ($jenis == 'nilai') {
      // Sesuaikan query untuk kriteria nilai
      $sql = "INSERT INTO $table_name ($pk_name, mata_kuliah, arah_penjurusan, bobot_persen, nilai_batas_atas, skor_max, skor_min) VALUES (?, ?, ?, ?, ?, ?, ?)";
      $stmt = mysqli_prepare($connect, $sql);
      mysqli_stmt_bind_param($stmt, "sssiiii", $_POST['kode'], $_POST['mata_kuliah'], $_POST['arah_penjurusan'], $_POST['bobot_persen'], $_POST['nilai_batas_atas'], $_POST['skor_max'], $_POST['skor_min']);
    }

    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Data berhasil disimpan!'); window.location='$redirect_url';</script>";
    } else {
      echo "<script>alert('Gagal menyimpan data: " . mysqli_error($connect) . "'); window.history.back();</script>";
    }
    break;

  case 'update':
    $kode_lama = $_POST['kode_lama'];
    if ($jenis == 'aktivitas' || $jenis == 'minat') {
      $sql = "UPDATE $table_name SET nama_kriteria=?, bobot_persen=?, pro_rpl_poin=?, pro_sk_poin=? WHERE $pk_name=?";
      $stmt = mysqli_prepare($connect, $sql);
      mysqli_stmt_bind_param($stmt, "sddds", $_POST['nama_kriteria'], $_POST['bobot_persen'], $_POST['pro_rpl_poin'], $_POST['pro_sk_poin'], $kode_lama);
    } elseif ($jenis == 'nilai') {
      // Sesuaikan query untuk kriteria nilai
      $sql = "UPDATE $table_name SET mata_kuliah=?, arah_penjurusan=?, bobot_persen=?, nilai_batas_atas=?, skor_max=?, skor_min=? WHERE $pk_name=?";
      $stmt = mysqli_prepare($connect, $sql);
      mysqli_stmt_bind_param($stmt, "ssiiiss", $_POST['mata_kuliah'], $_POST['arah_penjurusan'], $_POST['bobot_persen'], $_POST['nilai_batas_atas'], $_POST['skor_max'], $_POST['skor_min'], $kode_lama);
    }

    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Data berhasil diperbarui!'); window.location='$redirect_url';</script>";
    } else {
      echo "<script>alert('Gagal memperbarui data: " . mysqli_error($connect) . "'); window.history.back();</script>";
    }
    break;

  case 'hapus':
    $sql = "DELETE FROM $table_name WHERE $pk_name = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "s", $kode);

    if (mysqli_stmt_execute($stmt)) {
      // Tidak perlu alert, langsung redirect
      header("Location: $redirect_url");
      exit;
    } else {
      echo "<script>alert('Gagal menghapus data: " . mysqli_error($connect) . "'); window.location='$redirect_url';</script>";
    }
    break;

  default:
    echo "<script>alert('Aksi tidak valid.'); window.location='$redirect_url';</script>";
    break;
}

if (isset($stmt)) {
  mysqli_stmt_close($stmt);
}
mysqli_close($connect);
