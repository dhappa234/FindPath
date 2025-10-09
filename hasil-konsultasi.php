<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("location:login-user.php");
  exit;
}
include_once "backend/koneksi.php";

$riwayat_id = $_GET['id'] ?? 0;

$sql = "SELECT r.skor_rpl, r.skor_sk, r.hasil_rekomendasi, r.tanggal_konsultasi, u.nama 
        FROM tb_riwayat r 
        JOIN tb_users u ON r.user_id = u.user_id 
        WHERE r.riwayat_id = ? AND r.user_id = ?";

$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "ss", $riwayat_id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "Hasil tidak ditemukan atau Anda tidak memiliki akses.";
  exit;
}

$persen_rpl = round(($data['skor_rpl'] / ($data['skor_rpl'] + $data['skor_sk'])) * 100, 2);
$persen_sk = round(($data['skor_sk'] / ($data['skor_rpl'] + $data['skor_sk'])) * 100, 2);

?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Hasil Konsultasi - FindPath</title>
  <link href="assets/img/icon.png" rel="icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-4">
          <img src="image/icon.png" alt="FindPath Logo" width="72">
          <h1 class="mt-3">Hasil Rekomendasi Penjurusan</h1>
          <p class="lead">Berikut adalah hasil konsultasi untuk <strong><?php echo htmlspecialchars($data['nama']); ?></strong></p>
        </div>

        <div class="card">
          <div class="card-header">
            Detail Hasil
          </div>
          <div class="card-body p-4">
            <p>Berdasarkan jawaban yang telah Anda berikan, berikut adalah rincian skor kecocokan Anda:</p>
            <div class="row text-center my-4">
              <div class="col-6">
                <h5>Rekayasa Perangkat Lunak (RPL)</h5>
                <h2 class="text-primary fw-bold"><?php echo $persen_rpl; ?>%</h2>
              </div>
              <div class="col-6">
                <h5>Sistem Komputer (SK)</h5>
                <h2 class="text-info fw-bold"><?php echo $persen_sk; ?>%</h2>
              </div>
            </div>
            <hr>
            <div class="alert alert-success text-center">
              <h4 class="alert-heading">Rekomendasi Untuk Anda</h4>
              <p class="display-6 fw-bold"><?php echo ($data['hasil_rekomendasi'] == 'RPL') ? 'Rekayasa Perangkat Lunak' : 'Sistem Komputer'; ?></p>
            </div>
            <div class="d-grid gap-2 mt-4">
              <a href="konsultasi-form.php" class="btn btn-secondary">Ulangi Konsultasi</a>
              <a href="backend/logout-user.php" class="btn btn-outline-danger">Selesai & Logout</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>