<?php
session_start();
if (!isset($_SESSION['user_pakar'])) {
  header("location:loginpakar.php");
  exit;
}
include_once "backend/koneksi.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" href="image/icon.png">
  <title>Manajemen Kriteria Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
          <h1 class="h2">Manajemen Kriteria Aktivitas</h1>
          <a href="pakar-form-kriteria.php?jenis=aktivitas" class="btn btn-primary">
            Tambah Kriteria
          </a>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead class="text-center">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria (Pertanyaan)</th>
                    <th>Bobot (%)</th>
                    <th>Poin RPL</th>
                    <th>Poin SK</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT * FROM kriteria_aktivitas ORDER BY kode_aktivitas ASC";
                  $data = mysqli_query($connect, $sql);
                  while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr>";
                    echo '<td>' . htmlspecialchars($row['kode_aktivitas']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['nama_kriteria']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['bobot_persen']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['pro_rpl_poin']) . '</td>';
                    echo '<td class="text-center">' . htmlspecialchars($row['pro_sk_poin']) . '</td>';
                    echo '<td class="text-center">
                            <a class="btn btn-sm btn-warning" href="pakar-form-kriteria.php?jenis=aktivitas&kode=' . $row['kode_aktivitas'] . '">Edit</a>
                            <a class="btn btn-sm btn-danger" href="backend/proses-crud-kriteria.php?aksi=hapus&jenis=aktivitas&kode=' . $row['kode_aktivitas'] . '" onclick="return confirm(\'Apakah Anda yakin ingin menghapus kriteria ini?\')">Hapus</a>
                          </td>';
                    echo "</tr>";
                  }
                  if (mysqli_num_rows($data) == 0) {
                    echo '<tr><td colspan="6" class="text-center">Belum ada data kriteria aktivitas.</td></tr>';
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
  <script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>
  <script>
    feather.replace()
  </script>
</body>

</html>