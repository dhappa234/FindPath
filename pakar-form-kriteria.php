<?php
session_start();
if (!isset($_SESSION['user_pakar'])) {
  header("location:loginpakar.php");
  exit;
}
include_once "backend/koneksi.php";

$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$kode = isset($_GET['kode']) ? $_GET['kode'] : '';
$is_edit = !empty($kode);
$data = [];

$page_title = $is_edit ? "Edit" : "Tambah";
$table_name = '';
$pk_name = '';

switch ($jenis) {
  case 'aktivitas':
    $page_title .= " Kriteria Aktivitas";
    $table_name = 'kriteria_aktivitas';
    $pk_name = 'kode_aktivitas';
    break;
  case 'minat':
    $page_title .= " Kriteria Minat";
    $table_name = 'kriteria_minat';
    $pk_name = 'kode_minat';
    break;
  case 'nilai':
    $page_title .= " Kriteria Nilai";
    $table_name = 'kriteria_nilai';
    $pk_name = 'kode_nilai';
    break;
  default:
    echo "Jenis kriteria tidak valid.";
    exit;
}

if ($is_edit) {
  $stmt = mysqli_prepare($connect, "SELECT * FROM $table_name WHERE $pk_name = ?");
  mysqli_stmt_bind_param($stmt, "s", $kode);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($result);
  if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
  }
} else {
  // Logika untuk membuat kode otomatis saat menambah data baru
  $prefix = '';
  switch ($jenis) {
    case 'aktivitas':
      $prefix = 'AK';
      break;
    case 'minat':
      $prefix = 'MN';
      break;
    case 'nilai':
      $prefix = 'NL';
      break;
  }
  $sql_max = "SELECT MAX(CAST(SUBSTRING($pk_name, 3) AS UNSIGNED)) as max_num FROM $table_name";
  $result_max = mysqli_query($connect, $sql_max);
  $next_num = (mysqli_fetch_assoc($result_max)['max_num'] ?? 0) + 1;
  $data[$pk_name] = $prefix . sprintf('%02d', $next_num);
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" href="image/icon.png">
  <title><?php echo $page_title; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-md navbar-light fixed-top bg-white p-0 shadow">
    <a class="navbar-brand col-sm-3 col-md-2 me-0 px-3" href="pakar-home.php">Dashboard Pakar</a>
    <ul class="navbar-nav px-3 ms-auto align-items-center">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_pakar']); ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
          <li><a class="dropdown-item" href="pakar-profil.php">Profil</a></li>
        </ul>
      </li>
      <li class="nav-item text-nowrap ms-2">
        <a class="btn btn-sm btn-outline-danger" href="backend/proseslogout.php"><i class="bi bi-box-arrow-right me-1"></i> Log Out</a>
      </li>
    </ul>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <?php include 'pakar-sidebar.php'; ?>

      <main role="main" class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 70px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2"><?php echo $page_title; ?></h1>
        </div>
        <div class="card">
          <div class="card-body">
            <form action="backend/proses-crud-kriteria.php" method="POST">
              <input type="hidden" name="jenis" value="<?php echo $jenis; ?>">
              <input type="hidden" name="kode_lama" value="<?php echo htmlspecialchars($kode); ?>">

              <div class="mb-3">
                <label for="kode" class="form-label">Kode</label>
                <input type="text" class="form-control" id="kode" name="kode" value="<?php echo htmlspecialchars($data[$pk_name] ?? ''); ?>" required readonly>
              </div>

              <?php if ($jenis == 'aktivitas' || $jenis == 'minat') : ?>
                <div class="mb-3">
                  <label for="nama_kriteria" class="form-label">Nama Kriteria (Pertanyaan)</label>
                  <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" value="<?php echo htmlspecialchars($data['nama_kriteria'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="bobot_persen" class="form-label">Bobot (%)</label>
                  <input type="number" step="0.01" class="form-control" id="bobot_persen" name="bobot_persen" value="<?php echo htmlspecialchars($data['bobot_persen'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="pro_rpl_poin" class="form-label">Poin RPL</label>
                  <input type="number" class="form-control" id="pro_rpl_poin" name="pro_rpl_poin" value="<?php echo htmlspecialchars($data['pro_rpl_poin'] ?? '0'); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="pro_sk_poin" class="form-label">Poin SK</label>
                  <input type="number" class="form-control" id="pro_sk_poin" name="pro_sk_poin" value="<?php echo htmlspecialchars($data['pro_sk_poin'] ?? '0'); ?>" required>
                </div>
              <?php elseif ($jenis == 'nilai') : ?>
                <div class="mb-3">
                  <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                  <input type="text" class="form-control" id="mata_kuliah" name="mata_kuliah" value="<?php echo htmlspecialchars($data['mata_kuliah'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="arah_penjurusan" class="form-label">Arah Penjurusan</label>
                  <select class="form-select" id="arah_penjurusan" name="arah_penjurusan" required>
                    <option value="RPL" <?php echo ($data['arah_penjurusan'] ?? '') == 'RPL' ? 'selected' : ''; ?>>RPL</option>
                    <option value="SK" <?php echo ($data['arah_penjurusan'] ?? '') == 'SK' ? 'selected' : ''; ?>>SK</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="bobot_persen" class="form-label">Bobot (%)</label>
                  <input type="number" step="0.01" class="form-control" id="bobot_persen" name="bobot_persen" value="<?php echo htmlspecialchars($data['bobot_persen'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="nilai_batas_atas" class="form-label">Nilai Batas Atas (untuk Skor Maksimal)</label>
                  <input type="number" class="form-control" id="nilai_batas_atas" name="nilai_batas_atas" value="<?php echo htmlspecialchars($data['nilai_batas_atas'] ?? '80'); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="skor_max" class="form-label">Skor Maksimal</label>
                  <input type="number" class="form-control" id="skor_max" name="skor_max" value="<?php echo htmlspecialchars($data['skor_max'] ?? '75'); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="skor_min" class="form-label">Skor Minimal</label>
                  <input type="number" class="form-control" id="skor_min" name="skor_min" value="<?php echo htmlspecialchars($data['skor_min'] ?? '5'); ?>" required>
                </div>
              <?php endif; ?>

              <button type="submit" name="aksi" value="<?php echo $is_edit ? 'update' : 'simpan'; ?>" class="btn btn-primary">Simpan</button>
              <a href="pakar-kriteria-<?php echo $jenis; ?>.php" class="btn btn-secondary">Batal</a>
            </form>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>