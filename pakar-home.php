<?php
session_start();
// Periksa apakah pakar sudah login
if (!isset($_SESSION['user_pakar'])) {
  // Jika belum, redirect ke halaman login
  header("location:loginpakar.php");
  exit; // Hentikan eksekusi script
}

include_once "backend/koneksi.php";
if (isset($_POST['simpan_fakta'])) {
  $fakta = $_POST['fakta'];
  $solusi = $_POST['solusi'];
  $oleh = "pakar";
  $status = "setuju";

  // Menggunakan prepared statement untuk mencegah SQL Injection
  $sql1 = "INSERT INTO tb_kesimpulan (solusi, fakta, oleh, status) VALUES (?, ?, ?, ?)";
  $stmt = mysqli_prepare($connect, $sql1);
  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssss", $solusi, $fakta, $oleh, $status);
    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Berhasil memasukan fakta baru!'); window.location=('pakar-home.php');</script>";
    } else {
      echo "<script>alert('Gagal memasukan fakta baru!');</script>";
    }
    mysqli_stmt_close($stmt);
  }
  exit; // Hentikan eksekusi setelah memproses form
}

// Fungsi helper untuk mendapatkan jumlah baris dari sebuah query
function get_count($connect, $query)
{
  $result = mysqli_query($connect, $query);
  return mysqli_fetch_assoc($result)['total'] ?? 0;
}

// Ambil data untuk kartu statistik sesuai dengan struktur DB baru
$total_pengguna = get_count($connect, "SELECT COUNT(*) as total FROM tb_users");
$total_konsultasi = get_count($connect, "SELECT COUNT(*) as total FROM tb_riwayat");

$total_kriteria_aktivitas = get_count($connect, "SELECT COUNT(*) as total FROM kriteria_aktivitas");
$total_kriteria_minat = get_count($connect, "SELECT COUNT(*) as total FROM kriteria_minat");
$total_kriteria_nilai = get_count($connect, "SELECT COUNT(*) as total FROM kriteria_nilai");
$total_kriteria = $total_kriteria_aktivitas + $total_kriteria_minat + $total_kriteria_nilai;

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="image/icon.png">

  <title>Dashboard Pakar</title>

  <!-- Bootstrap core CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Custom styles for this template -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>

  <?php include 'navbar-pakar.php'; ?>

  <div class="container-fluid">
    <div class="row">
      <?php include 'pakar-sidebar.php'; ?>

      <main role="main" class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 70px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Dashboard</h1>
        </div>

        <div class="alert alert-info">
          <h4 class="alert-heading">Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_pakar']); ?>!</h4>
          <p>Anda berada di halaman dashboard pakar. Di sini Anda dapat mengelola basis pengetahuan sistem.</p>
        </div>

        <!-- Kartu Statistik -->
        <div class="row mb-4">
          <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
              <div class="card-body d-flex align-items-center">
                <i class="bi bi-people-fill fs-1 me-3"></i>
                <div>
                  <h5 class="card-title"><?php echo $total_pengguna; ?> Pengguna</h5>
                  <p class="card-text">Total pengguna terdaftar.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
              <div class="card-body d-flex align-items-center">
                <i class="bi bi-file-earmark-text-fill fs-1 me-3"></i>
                <div>
                  <h5 class="card-title"><?php echo $total_konsultasi; ?> Konsultasi</h5>
                  <p class="card-text">Total sesi konsultasi dilakukan.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
              <div class="card-body d-flex align-items-center">
                <i class="bi bi-list-check fs-1 me-3"></i>
                <div>
                  <h5 class="card-title"><?php echo $total_kriteria; ?> Total Kriteria</h5>
                  <p class="card-text">Data untuk perhitungan SPK.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Bootstrap core JavaScript
    ================================================== -->
  <!-- Placed at the end of the document so the pages load faster -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>

  <!-- Icons -->
  <script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>
  <script>
    feather.replace()
  </script>
</body>

</html>