<nav class="navbar navbar-expand-md navbar-light fixed-top bg-white p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 me-0 px-3" href="pakar-home.php">Dashboard Pakar</a>
  <ul class="navbar-nav px-3 ms-auto align-items-center">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_pakar']); ?>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="pakar-profil.php">Profil</a></li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li><a class="dropdown-item text-danger" href="backend/proseslogout.php"><i class="bi bi-box-arrow-right me-1"></i> Log Out</a></li>
      </ul>
    </li>
  </ul>
</nav>