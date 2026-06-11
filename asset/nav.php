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
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="../users/home.php">Home<span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../users/internal.php">Pengunjung</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
          Agency
        </a>
        <div class="dropdown-menu">
          <a class="nav-link" href="../users/inputAgency.php">Agency</a>
          <a class="nav-link" href="../users/inputSales.php">Sales Agency</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
          Booklet
        </a>
        <div class="dropdown-menu">
          <a class="nav-link" href="../users/cek.php">Cek Booklet</a>
          <a class="nav-link" href="../users/expired.php">Edit Expired</a>
          <a class="nav-link" href="../users/void.php">Void</a>
          <a class="nav-link" href="../users/pengambilan.php">Pengambilan</a>
          <a class="nav-link" href="../users/noBooklet.php">Nomor Booklet</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../users/vocher.php">Voucher</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../users/tOnline.php">Tiket Online</a>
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