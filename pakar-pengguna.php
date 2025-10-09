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
  <link rel="icon" href="image/icon.png">

  <title>Manajemen Pengguna</title>

  <!-- Bootstrap core CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
          <h1 class="h2">Manajemen Pengguna</h1>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr class="text-center">
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Angkatan</th>
                    <th>Status Konsultasi</th>
                    <th>Tanggal Daftar</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  include_once "backend/koneksi.php";
                  $sql = "SELECT nim, nama, email, angkatan, status_rekomendasi, created_at FROM tb_users ORDER BY created_at DESC";
                  $data = mysqli_query($connect, $sql);
                  $nomor = 1;
                  while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr>";
                    echo '<td class="text-center">' . $nomor++ . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['nim']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['angkatan']) . '</td>';
                    echo '<td class="text-center">';
                    if ($row['status_rekomendasi'] == 1) {
                      echo '<span class="badge bg-success">Sudah Konsultasi</span>';
                    } else {
                      echo '<span class="badge bg-danger">Belum Konsultasi</span>';
                    }
                    echo '</td>';
                    echo '<td class="text-center">' . htmlspecialchars(date('d M Y', strtotime($row['created_at']))) . '</td>';
                    echo "</tr>";
                  }
                  if (mysqli_num_rows($data) == 0) {
                    echo '<tr><td colspan="7" class="text-center">Belum ada pengguna yang terdaftar.</td></tr>';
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>