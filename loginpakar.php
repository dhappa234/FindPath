<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>AdminLogin - FindPath</title>
    <meta name="description" content="Website Sistem Pakar Rekomendasi Penjurusan Menggunakan Metode Forward Chaining">
    <meta keywords="sistem pakar, forward chaining, penjurusan">

    <!-- Favicons -->
    <link href="assets/img/icon.png" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS File -->
    <link href="css/style.css" rel="stylesheet"> <!-- Modern Custom Styling -->
    <link href="css/loginpakar.css" rel="stylesheet">


</head>

<body class="login-page">

    <div class="container login-container d-flex justify-content-center align-items-center min-vh-100">
        <form class="form-login-modern login-card bg-white p-4 p-md-5 rounded-3 shadow-lg" action="backend/proseslogin.php" method="POST">
            <a href="index.php">
                <img class="mb-4" src="image/icon.png" alt="" width="72" height="72">
            </a>
            <h1 class="h3 mb-4 fw-bold">Login Pakar</h1>

            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="inputUsername" placeholder="Username" required autofocus>
                <label for="inputUsername">Username</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control" id="inputPassword" placeholder="Password" required>
                <label for="inputPassword">Password</label>
            </div>

            <button class="w-100 btn-signin btn btn-lg btn-primary" type="submit">Sign in</button>

            <a href="index.php" class="w-100 btn-back btn btn-lg btn-secondary mt-2" style="padding-top: 5px;">Kembali ke Beranda</a>
            <p class="mt-4 mb-3 text-muted text-center">&copy; 2025 FindPath</p>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eI3M28C5U" crossorigin="anonymous"></script>
</body>

</html>