<?php
session_start();
if (!isset($_SESSION['user_pakar'])) {
  header("location:loginpakar.php");
  exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="image/icon.png">

  <title>Riwayat Konsultasi</title>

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
          <h1 class="h2">Riwayat Konsultasi Pengguna</h1>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr class="text-center">
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>NIM</th>
                    <th>Tanggal Konsultasi</th>
                    <th>Skor RPL (%)</th>
                    <th>Skor SK (%)</th>
                    <th>Hasil Rekomendasi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  include_once "backend/koneksi.php";
                  $sql = "SELECT u.nama, u.nim, r.tanggal_konsultasi, r.skor_rpl, r.skor_sk, r.hasil_rekomendasi 
                          FROM tb_riwayat AS r 
                          JOIN tb_users AS u ON r.user_id = u.user_id 
                          ORDER BY r.tanggal_konsultasi DESC";
                  $data = mysqli_query($connect, $sql);
                  $nomor = 1;
                  while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr>";
                    echo '<td class="text-center">' . $nomor++ . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['nim']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars(date('d M Y, H:i', strtotime($row['tanggal_konsultasi']))) . '</td>';

                    // Hitung persentase
                    $total_skor = $row['skor_rpl'] + $row['skor_sk'];
                    $persen_rpl = 0;
                    $persen_sk = 0;
                    if ($total_skor > 0) {
                      $persen_rpl = round(($row['skor_rpl'] / $total_skor) * 100, 2);
                      $persen_sk = round(($row['skor_sk'] / $total_skor) * 100, 2);
                    }
                    echo '<td class="text-center">' . $persen_rpl . '</td>';
                    echo '<td class="text-center">' . $persen_sk . '</td>';
                    echo '<td class="text-center"><span class="badge bg-primary">' . htmlspecialchars($row['hasil_rekomendasi']) . '</span></td>';
                    echo "</tr>";
                  }
                  if (mysqli_num_rows($data) == 0) {
                    echo '<tr><td colspan="7" class="text-center">Belum ada riwayat konsultasi.</td></tr>';
                  }
                  ?>
                </tbody>
              </table>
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