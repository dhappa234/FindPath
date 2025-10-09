<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="website sistem pakar">
    <meta name="author" content="mr k">
    <link rel="icon" href="../assets/img/icon.png">

    <title>Sistem Pakar - Konsultasi</title>

    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom styles for this template -->
    <link href="../css/main.css" rel="stylesheet">
</head>

<body>
    <?php include('../navbar.php'); // Path sudah benar 
    ?>

    <main class="container" style="padding-top: 120px;">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg mb-5">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Pertanyaan Konsultasi</h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        <?php
                        include('koneksi.php'); // Path sudah benar
                        session_start();
                        if (!isset($_SESSION['nama'])) { // Jika sesi tidak ada, redirect ke index
                            header('location:../index.php');
                        }
                        echo "<p class='lead'>Hai, <strong>" . htmlspecialchars($_SESSION['nama']) . "</strong> (" . htmlspecialchars($_SESSION['umur']) . " th)</p>";

                        $kode = isset($_GET['kode']) ? $_GET['kode'] : 'm1';

                        $sql = "SELECT * from tb_pertanyaan WHERE kode_pertanyaan=?";
                        $stmt = mysqli_prepare($connect, $sql);
                        mysqli_stmt_bind_param($stmt, "s", $kode);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        $row = mysqli_fetch_assoc($result);
                        ?>
                        <h3 class="my-4"><?php echo htmlspecialchars($row['isi_pertanyaan']); ?></h3>

                        <div class="mt-4">
                            <?php
                            include "fungsi.php"; // Path sudah benar
                            answer($kode);
                            ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap core JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eI3M28C5U" crossorigin="anonymous"></script>
</body>

</html>