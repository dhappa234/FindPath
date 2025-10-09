<header id="header" class="header fixed-top">
    <nav id="navmenu" class="navbar navbar-expand-md p-0">
        <div class="container-fluid container-xxxl">

            <a href="index.php" class="navbar-brand d-flex align-items-center me-auto">
                <img src="image/icon.png" height="50" class="d-inline-block align-top me-2" alt="FindPath">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#hero">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#team">Team</a>
                    </li>
                </ul>
                <a class="btn btn-sm btn-primary ms-md-3" href="loginpakar.php">Login Pakar</a>
            </div>
        </div>
    </nav>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const navbar = document.getElementById('navmenu');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) { // Ganti 50 dengan tinggi scroll yang Anda inginkan
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    });
</script>