<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("location:login-user.php");
  exit;
}
include_once "backend/koneksi.php";

// Tentukan langkah saat ini (nilai, minat, atau aktivitas)
$step = $_GET['step'] ?? 'nilai';

$page_title = "";
$kriteria = [];

switch ($step) {
  case 'minat':
    $page_title = "Tahap 2: Kuesioner Minat";
    $sql = "SELECT kode_minat as kode, nama_kriteria FROM kriteria_minat ORDER BY kode_minat";
    $result = mysqli_query($connect, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      $kriteria[] = $row;
    }
    break;
  case 'aktivitas':
    $page_title = "Tahap 3: Kuesioner Aktivitas";
    $sql = "SELECT kode_aktivitas as kode, nama_kriteria FROM kriteria_aktivitas ORDER BY kode_aktivitas";
    $result = mysqli_query($connect, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      $kriteria[] = $row;
    }
    break;
  case 'nilai':
  default:
    $page_title = "Tahap 1: Input Nilai Mata Kuliah";
    $sql = "SELECT kode_nilai as kode, mata_kuliah FROM kriteria_nilai ORDER BY kode_nilai";
    $result = mysqli_query($connect, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      $kriteria[] = $row;
    }
    $step = 'nilai'; // pastikan step adalah nilai
    break;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Form Konsultasi - FindPath</title>
  <link href="assets/img/icon.png" rel="icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    .progress-container {
      margin-bottom: 2rem;
    }

    .progress-step {
      text-align: center;
      font-weight: bold;
      color: #adb5bd;
    }

    .progress-step.active {
      color: #324e7b;
    }
  </style>
</head>

<body>
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center mb-4">
          <a href="index.php">
            <img src="image/icon.png" alt="FindPath Logo" width="72">
          </a>
          <h1 class="mt-3">Konsultasi Penjurusan</h1>
          <p class="lead">Hai <?php echo htmlspecialchars($_SESSION['user_nama']); ?>, ikuti 3 tahap berikut untuk mendapatkan rekomendasi.</p>
        </div>

        <!-- Progress Bar -->
        <div class="row progress-container">
          <div class="col-4 progress-step <?php echo ($step == 'nilai') ? 'active' : ''; ?>">1. Nilai</div>
          <div class="col-4 progress-step <?php echo ($step == 'minat') ? 'active' : ''; ?>">2. Minat</div>
          <div class="col-4 progress-step <?php echo ($step == 'aktivitas') ? 'active' : ''; ?>">3. Aktivitas</div>
        </div>

        <div class="card">
          <div class="card-header">
            <?php echo $page_title; ?>
          </div>
          <div class="card-body p-4">
            <form action="backend/proses-konsultasi.php" method="POST">
              <!-- Hidden inputs untuk menyimpan data dari step sebelumnya -->
              <?php
              if ($step == 'minat' || $step == 'aktivitas') {
                foreach ($_POST as $key => $value) {
                  if (is_array($value)) {
                    foreach ($value as $k => $v) {
                      echo '<input type="hidden" name="' . htmlspecialchars($key) . '[' . htmlspecialchars($k) . ']" value="' . htmlspecialchars($v) . '">';
                    }
                  } else {
                    echo '<input type="hidden" name="' . htmlspecialchars($key) . '" value="' . htmlspecialchars($value) . '">';
                  }
                }
              }
              ?>
              <input type="hidden" name="step" value="<?php echo $step; ?>">

              <?php if ($step == 'nilai') : ?>
                <p class="text-muted">Masukkan nilai akhir (skala 1.00 - 10.00) untuk mata kuliah berikut.</p>
                <?php foreach ($kriteria as $item) : ?>
                  <div class="mb-3 row">
                    <label for="nilai_<?php echo $item['kode']; ?>" class="col-sm-8 col-form-label"><?php echo htmlspecialchars($item['mata_kuliah']); ?></label>
                    <div class="col-sm-4">
                      <input type="number" class="form-control" id="nilai_<?php echo $item['kode']; ?>" name="nilai[<?php echo $item['kode']; ?>]" min="1.00" max="10.00" step="0.01" required>
                    </div>
                  </div>
                <?php endforeach; ?>
                <div class="d-grid">
                  <button type="submit" class="btn btn-primary btn-lg">Lanjut ke Kuesioner Minat</button>
                </div>

              <?php elseif ($step == 'minat') : ?>
                <p class="text-muted">Pilih "Ya" jika Anda setuju dengan pernyataan berikut, jika tidak pilih "Tidak".</p>
                <?php foreach ($kriteria as $item) : ?>
                  <div class="mb-3 p-3 border rounded">
                    <p class="mb-2"><?php echo htmlspecialchars($item['nama_kriteria']); ?></p>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="minat[<?php echo $item['kode']; ?>]" id="minat_ya_<?php echo $item['kode']; ?>" value="1" required>
                      <label class="form-check-label" for="minat_ya_<?php echo $item['kode']; ?>">Ya</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="minat[<?php echo $item['kode']; ?>]" id="minat_tidak_<?php echo $item['kode']; ?>" value="0">
                      <label class="form-check-label" for="minat_tidak_<?php echo $item['kode']; ?>">Tidak</label>
                    </div>
                  </div>
                <?php endforeach; ?>
                <div class="d-grid">
                  <button type="submit" class="btn btn-primary btn-lg">Lanjut ke Kuesioner Aktivitas</button>
                </div>

              <?php elseif ($step == 'aktivitas') : ?>
                <p class="text-muted">Pilih "Ya" jika Anda setuju dengan pernyataan berikut, jika tidak pilih "Tidak".</p>
                <?php foreach ($kriteria as $item) : ?>
                  <div class="mb-3 p-3 border rounded">
                    <p class="mb-2"><?php echo htmlspecialchars($item['nama_kriteria']); ?></p>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="aktivitas[<?php echo $item['kode']; ?>]" id="aktivitas_ya_<?php echo $item['kode']; ?>" value="1" required>
                      <label class="form-check-label" for="aktivitas_ya_<?php echo $item['kode']; ?>">Ya</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="aktivitas[<?php echo $item['kode']; ?>]" id="aktivitas_tidak_<?php echo $item['kode']; ?>" value="0">
                      <label class="form-check-label" for="aktivitas_tidak_<?php echo $item['kode']; ?>">Tidak</label>
                    </div>
                  </div>
                <?php endforeach; ?>
                <div class="d-grid">
                  <button type="submit" class="btn btn-success btn-lg">Lihat Hasil Rekomendasi</button>
                </div>
              <?php endif; ?>

            </form>
          </div>
        </div>
        <div class="text-center mt-3">
          <a href="backend/logout-user.php" class="text-danger">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>