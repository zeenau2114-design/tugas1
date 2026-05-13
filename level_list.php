<!-- LEVEL: CARD LIST -->
<?php
$obj_level = new Level();
$rs        = $obj_level->index();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="fw-bold">🎓 Level Pendidikan</h3>
  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=level_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle me-1"></i>Tambah Level
  </a>
  <?php endif; ?>
</div>

<div class="row g-3">
<?php
$no = 1;
$ada = false;
foreach ($rs as $row):
  $ada = true;
?>

  <div class="col-md-6 col-lg-4">
    <div class="card level-card h-100 border-0">
      <div class="card-body d-flex justify-content-between align-items-center">

        <div>
          <span class="badge bg-primary mb-2">Level <?= $no++ ?></span>
          <h5 class="mb-0"><?= htmlspecialchars($row['nama']) ?></h5>
        </div>

        <?php if (isset($_SESSION['MEMBER'])): ?>
        <div class="text-end">
          <a href="index.php?hal=level_edit&id=<?= $row['id'] ?>" 
             class="btn btn-warning btn-sm mb-1">
            <i class="bi bi-pencil-fill"></i>
          </a>
          <a href="controller/level.php?act=hapus&id=<?= $row['id'] ?>"
             class="btn btn-danger btn-sm"
             onclick="return confirm('Yakin hapus level \'<?= htmlspecialchars(addslashes($row['nama'])) ?>\'?')">
            <i class="bi bi-trash-fill"></i>
          </a>
        </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

<?php endforeach; ?>

<?php if (!$ada): ?>
  <div class="col-12">
    <div class="card text-center p-5 border-0 shadow-sm">
      <i class="bi bi-inbox fs-1 text-muted"></i>
      <h5 class="mt-3">Belum ada data level</h5>
      <p class="text-muted small">Silakan tambahkan data baru</p>
    </div>
  </div>
<?php endif; ?>
</div>

<?php if (!isset($_SESSION['MEMBER'])): ?>
<div class="alert alert-info mt-4 text-center">
  🔒 <a href="index.php?hal=login" class="alert-link">Login</a> untuk mengelola data.
</div>
<?php endif; ?>


<style>
.level-card{
  border-radius:16px;
  box-shadow:0 4px 14px rgba(0,0,0,0.08);
  transition:0.25s;
}
.level-card:hover{
  transform:translateY(-5px);
  box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
</style>