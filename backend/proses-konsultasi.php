<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("location:../login-user.php");
  exit;
}
include_once "koneksi.php";

// Set timezone ke Waktu Indonesia Barat (WIB)
date_default_timezone_set('Asia/Jakarta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $step = $_POST['step'];

  // Jika step adalah nilai, teruskan ke step minat
  if ($step == 'nilai') {
    // Teruskan semua data POST ke halaman berikutnya
    echo '<form id="redirect" action="../konsultasi-form.php?step=minat" method="post">';
    foreach ($_POST as $a => $b) {
      if (is_array($b)) {
        foreach ($b as $key => $val) {
          echo '<input type="hidden" name="' . htmlspecialchars($a) . '[' . htmlspecialchars($key) . ']" value="' . htmlspecialchars($val) . '">';
        }
      } else {
        echo '<input type="hidden" name="' . htmlspecialchars($a) . '" value="' . htmlspecialchars($b) . '">';
      }
    }
    echo '</form>';
    echo '<script type="text/javascript">document.getElementById("redirect").submit();</script>';
    exit;
  }

  // Jika step adalah minat, teruskan ke step aktivitas
  if ($step == 'minat') {
    // Teruskan semua data POST ke halaman berikutnya
    echo '<form id="redirect" action="../konsultasi-form.php?step=aktivitas" method="post">';
    foreach ($_POST as $a => $b) {
      if (is_array($b)) {
        foreach ($b as $key => $val) {
          echo '<input type="hidden" name="' . htmlspecialchars($a) . '[' . htmlspecialchars($key) . ']" value="' . htmlspecialchars($val) . '">';
        }
      } else {
        echo '<input type="hidden" name="' . htmlspecialchars($a) . '" value="' . htmlspecialchars($b) . '">';
      }
    }
    echo '</form>';
    echo '<script type="text/javascript">document.getElementById("redirect").submit();</script>';
    exit;
  }

  // Jika step adalah aktivitas, lakukan perhitungan akhir
  if ($step == 'aktivitas') {
    $user_id = $_SESSION['user_id'];
    $nilai_input = $_POST['nilai'];
    $minat_input = $_POST['minat'];
    $aktivitas_input = $_POST['aktivitas'];

    $total_skor_rpl = 0;
    $total_skor_sk = 0;

    // 1. Hitung Skor dari Nilai
    $sql_nilai = "SELECT kode_nilai, arah_penjurusan, bobot_persen, nilai_batas_atas, skor_max, skor_min FROM kriteria_nilai";
    $result_nilai = mysqli_query($connect, $sql_nilai);
    while ($k = mysqli_fetch_assoc($result_nilai)) {
      // Ambil nilai dari input (skala 1-10) dan konversi ke skala 0-100
      $nilai_skala_10 = $nilai_input[$k['kode_nilai']] ?? 1;
      $nilai_skala_100 = $nilai_skala_10 * 10;
      $skor = 0;
      if ($nilai_skala_100 >= $k['nilai_batas_atas']) {
        $skor = $k['skor_max'];
      } else {
        // Asumsi nilai terendah yang dapat skor adalah 0
        $skor = $k['skor_min'] + (($nilai_skala_100 / $k['nilai_batas_atas']) * ($k['skor_max'] - $k['skor_min']));
      }
      $skor_akhir = ($skor / 100) * $k['bobot_persen'];

      if ($k['arah_penjurusan'] == 'RPL') {
        $total_skor_rpl += $skor_akhir;
      } else {
        $total_skor_sk += $skor_akhir;
      }
    }

    // 2. Hitung Skor dari Minat
    $sql_minat = "SELECT kode_minat, bobot_persen, pro_rpl_poin, pro_sk_poin FROM kriteria_minat";
    $result_minat = mysqli_query($connect, $sql_minat);
    while ($k = mysqli_fetch_assoc($result_minat)) {
      if (isset($minat_input[$k['kode_minat']]) && $minat_input[$k['kode_minat']] == 1) {
        $total_skor_rpl += ($k['pro_rpl_poin'] / 100) * $k['bobot_persen'];
        $total_skor_sk += ($k['pro_sk_poin'] / 100) * $k['bobot_persen'];
      }
    }

    // 3. Hitung Skor dari Aktivitas
    $sql_aktivitas = "SELECT kode_aktivitas, bobot_persen, pro_rpl_poin, pro_sk_poin FROM kriteria_aktivitas";
    $result_aktivitas = mysqli_query($connect, $sql_aktivitas);
    while ($k = mysqli_fetch_assoc($result_aktivitas)) {
      if (isset($aktivitas_input[$k['kode_aktivitas']]) && $aktivitas_input[$k['kode_aktivitas']] == 1) {
        $total_skor_rpl += ($k['pro_rpl_poin'] / 100) * $k['bobot_persen'];
        $total_skor_sk += ($k['pro_sk_poin'] / 100) * $k['bobot_persen'];
      }
    }

    // 4. Tentukan Hasil Rekomendasi
    $hasil_rekomendasi = ($total_skor_rpl >= $total_skor_sk) ? 'RPL' : 'SK';

    // 5. Buat riwayat_id baru dan simpan ke tb_riwayat
    $result_max_id = mysqli_query($connect, "SELECT MAX(CAST(SUBSTRING(riwayat_id, 4) AS UNSIGNED)) as max_id FROM tb_riwayat");
    $row_max_id = mysqli_fetch_assoc($result_max_id);
    $next_id = ($row_max_id['max_id'] ?? 0) + 1;
    $riwayat_id = "rwy" . $next_id;

    $tanggal = date('Y-m-d H:i:s');
    $stmt_riwayat = mysqli_prepare($connect, "INSERT INTO tb_riwayat (riwayat_id, user_id, skor_rpl, skor_sk, hasil_rekomendasi, tanggal_konsultasi) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_riwayat, "ssddss", $riwayat_id, $user_id, $total_skor_rpl, $total_skor_sk, $hasil_rekomendasi, $tanggal);
    mysqli_stmt_execute($stmt_riwayat);
    mysqli_stmt_close($stmt_riwayat);

    // 6. Simpan jawaban detail untuk audit
    // Simpan jawaban nilai
    $stmt_j_nilai = mysqli_prepare($connect, "INSERT INTO jawaban_nilai (riwayat_id, kode_nilai, nilai_input) VALUES (?, ?, ?)");
    foreach ($nilai_input as $kode => $nilai) {
      mysqli_stmt_bind_param($stmt_j_nilai, "ssd", $riwayat_id, $kode, $nilai);
      mysqli_stmt_execute($stmt_j_nilai);
    }
    mysqli_stmt_close($stmt_j_nilai);

    // Simpan jawaban minat
    $stmt_j_minat = mysqli_prepare($connect, "INSERT INTO jawaban_minat (riwayat_id, kode_minat, jawaban) VALUES (?, ?, ?)");
    foreach ($minat_input as $kode => $jawaban) {
      mysqli_stmt_bind_param($stmt_j_minat, "ssi", $riwayat_id, $kode, $jawaban);
      mysqli_stmt_execute($stmt_j_minat);
    }
    mysqli_stmt_close($stmt_j_minat);

    // Simpan jawaban aktivitas
    $stmt_j_aktivitas = mysqli_prepare($connect, "INSERT INTO jawaban_aktivitas (riwayat_id, kode_aktivitas, jawaban) VALUES (?, ?, ?)");
    foreach ($aktivitas_input as $kode => $jawaban) {
      mysqli_stmt_bind_param($stmt_j_aktivitas, "ssi", $riwayat_id, $kode, $jawaban);
      mysqli_stmt_execute($stmt_j_aktivitas);
    }
    mysqli_stmt_close($stmt_j_aktivitas);

    // 7. Update status pengguna di tb_users
    $update_user_stmt = mysqli_prepare($connect, "UPDATE tb_users SET status_rekomendasi = 1 WHERE user_id = ?");
    mysqli_stmt_bind_param($update_user_stmt, "s", $user_id);
    mysqli_stmt_execute($update_user_stmt);
    mysqli_stmt_close($update_user_stmt);

    // 8. Redirect ke halaman hasil
    header("Location: ../hasil-konsultasi.php?id=" . $riwayat_id);
    exit;
  }
} else {
  header("Location: ../konsultasi-form.php");
  exit;
}
