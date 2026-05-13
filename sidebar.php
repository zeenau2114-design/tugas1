<?php
$obj_level   = new Level();
$obj_studies = new Studies();
$rs_level    = $obj_level->index();
$rs_studies  = $obj_studies->index();

$total_level   = 0;
$total_studies = 0;
$ar_level = [];

foreach ($rs_level as $lv){ $ar_level[]=$lv; $total_level++; }
foreach ($rs_studies as $st){ $total_studies++; }
?>

<div class="sidebar-modern">

  <!-- PROFILE -->
  <div class="profile-card text-center mb-4">
    <img src="img/foto1.jpeg" alt="Foto Portfolio" class="profile-avatar mb-3">
    <h6 class="fw-bold mt-2 mb-0">My Portfolio</h6>
    <small>Web Developer</small>
  </div>

  <!-- MENU -->
  <div class="menu-card mb-4">
    <h6 class="sidebar-heading">Menu</h6>

    <a href="index.php?hal=home" class="menu-item">🏠 Home</a>
    <a href="index.php?hal=about" class="menu-item">👤 About</a>
    <a href="index.php?hal=contact" class="menu-item">✉️ Contact</a>
    <a href="index.php?hal=level_list" class="menu-item">📚 Level</a>
    <a href="index.php?hal=studies_list" class="menu-item">🎓 Studies</a>
  </div>

  <!-- STATISTICS -->
  <div class="stats-card mb-4">
    <h6 class="sidebar-heading">Statistik</h6>

    <div class="stat-modern">
      <span>📚 Total Level</span>
      <b><?= $total_level ?></b>
    </div>

    <div class="stat-modern">
      <span>🎓 Total Sekolah</span>
      <b><?= $total_studies ?></b>
    </div>
  </div>

  <!-- LEVEL LIST -->
  <div class="jenjang-card mb-4">
    <h6 class="sidebar-heading">Jenjang</h6>

    <?php foreach ($ar_level as $lv): ?>
      <div class="jenjang-item">• <?= htmlspecialchars($lv['nama']) ?></div>
    <?php endforeach; ?>
  </div>

  <!-- DATE -->
  <div class="date-card text-center">
    <?= date('d F Y') ?>
  </div>

</div>


<style>
.sidebar-modern{
  font-size:14px;
}

/* profile */
.profile-card{
  background:linear-gradient(135deg,#0d6efd,#6f42c1);
  color:white;
  padding:25px 15px;
  border-radius:18px;
  box-shadow:0 6px 18px rgba(0, 0, 0, 0.15);
}
.profile-avatar{
  width:84px;
  height:84px;
  object-fit:cover;
  border-radius:50%;
  border:3px solid rgba(255,255,255,0.9);
  box-shadow:0 8px 18px rgba(0,0,0,0.18);
}
.profile-big{
  font-size:50px;
}

/* cards */
.menu-card,.stats-card,.jenjang-card{
  background:white;
  padding:18px;
  border-radius:16px;
  box-shadow:0 4px 16px rgba(0,0,0,.08);
}

.sidebar-heading{
  font-weight:600;
  margin-bottom:12px;
  color:#0d6efd;
}

/* menu */
.menu-item{
  display:block;
  padding:10px 12px;
  border-radius:10px;
  text-decoration:none;
  color:#333;
  margin-bottom:6px;
  transition:.2s;
}
.menu-item:hover{
  background:#eef4ff;
  transform:translateX(5px);
}

/* stats */
.stat-modern{
  display:flex;
  justify-content:space-between;
  padding:8px 0;
  border-bottom:1px solid #eee;
}
.stat-modern:last-child{border:none}

/* jenjang */
.jenjang-item{
  padding:6px 0;
  color:#555;
}

/* date */
.date-card{
  background:#f1f5ff;
  padding:12px;
  border-radius:12px;
  color:#555;
  font-size:13px;
}
</style>