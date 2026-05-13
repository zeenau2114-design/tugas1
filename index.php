<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio - Personal Home Page</title>
  <!-- Bootswatch Flatly -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/flatly/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    .carousel-item img   { height: 300px; object-fit: cover; }
    .carousel-caption    { background: rgba(0,0,0,0.5); border-radius: 8px; padding: 10px 16px; }
    .sidebar-card        { position: sticky; top: 16px; }
    .img-sekolah         { width: 70px; height: 55px; object-fit: cover; border-radius: 4px; }
    footer .alert        { border-radius: 0; margin-bottom: 0; }
  </style>
</head>
<body>

<?php
  include_once 'koneksi.php';
  include_once 'models/Member.php';
  include_once 'models/Level.php';
  include_once 'models/Studies.php';
?>

<div class="container-fluid px-0">

  <!-- HEADER: 12 grid + Carousel -->
  <div class="row g-0">
    <div class="col-12">
      <?php include_once 'header.php'; ?>
    </div>
  </div>

  <!-- MENU: 12 grid + Navbar -->
  <div class="row g-0">
    <div class="col-12">
      <?php include_once 'menu.php'; ?>
    </div>
  </div>

  <div class="container mt-4">
    <div class="row">

      <!-- SIDEBAR -->
      <div class="col-md-3">
        <?php include_once 'sidebar.php'; ?>
      </div>

      <div class="col-md-9">
        <?php
          if (isset($_GET['hal'])) {
            $hal = $_GET['hal'];
            //halaman yang boleh diakses
            $allowed = [
              'home','about','contact','login',
              'level_list','level_form','level_edit',
              'studies_list','studies_form','studies_edit'
            ];
            if (in_array($hal, $allowed)) {
              include_once $hal . '.php';
            } else {
              include_once 'home.php';
            }
          } else {
            include_once 'home.php';
          }
        ?>
      </div>

    </div>
  </div>

  <!-- FOOTER-->
  <div class="row g-0 mt-5">
    <div class="col-12">
      <?php include_once 'footer.php'; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>