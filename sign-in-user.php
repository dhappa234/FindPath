<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Sign In - FindPath</title>
  <meta name="description" content="Website Sistem Pakar Rekomendasi Penjurusan Menggunakan Metode Forward Chaining">

  <!-- Favicons -->
  <link href="assets/img/icon.png" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400,500,700&family=Raleway:wght@400,500,600,700&family=Ubuntu:wght@400,500,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="css/style.css" rel="stylesheet">

  <style>

  </style>

</head>

<body>
  <div class="container d-flex justify-content-center align-items-center min-vh-100" style="background-color: #5068A9;">
    <form class="bg-white p-4 p-md-5 rounded-3 shadow-lg" style="max-width: 480px; width: 100%; background-color: #F8F8F8;" action="backend/proses-registrasi-user.php" method="POST">
      <a href="index.php">
        <img class="mb-4 d-block mx-auto" src="image/icon.png" alt="" width="72" height="72">
      </a>
      <h1 class="h3 mb-4 fw-bold text-center">Registrasi Akun</h1>

      <div class="form-floating mb-3">
        <input type="text" name="nim" class="form-control" id="inputNIM" placeholder="NIM" required autofocus>
        <label for="inputNIM">NIM</label>
      </div>

      <div class="form-floating mb-3">
        <input type="text" name="nama" class="form-control" id="inputNama" placeholder="Nama Lengkap" required>
        <label for="inputNama">Nama Lengkap</label>
      </div>

      <div class="form-floating mb-3">
        <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Email" required>
        <label for="inputEmail">Email</label>
      </div>

      <div class="form-floating mb-3">
        <input type="text" name="angkatan" class="form-control" id="inputAngkatan" placeholder="Angkatan" required>
        <label for="inputAngkatan">Angkatan</label>
      </div>

      <div class="form-floating mb-3">
        <input type="password" name="password" class="form-control" id="inputPassword" placeholder="Password" required>
        <label for="inputPassword">Password</label>
      </div>

      <button class="w-100 btn btn-lg btn-primary mb-2" type="submit">Daftar</button>
      <a href="login-user.php" class="w-100 btn btn-lg btn-secondary mt-2">Kembali ke Login</a>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

</html>