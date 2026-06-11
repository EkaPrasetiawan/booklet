<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand ml-5" href="">
    <div class="logo-image">
      <img src="../img/logo1.png" class="img-fluid">
    </div>
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="home.php">Cek Booklet</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="vocherV.php">Voucher</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="pOnline.php">Pengunjung Online</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="closing.php">Closing</a>
      </li>
    </ul> 
  </div>
  <div class="ml-auto mr-5 d-flex align-items-center">
    <span class="navbar-text font-weight-bold text-dark">
      Hai, <?= htmlspecialchars($_SESSION['name'] ?? 'User'); ?>
    </span>
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="../asset/logout.php"><i data-feather="log-out"></i></a>
      </li>
    </ul>
  </div>
</nav>