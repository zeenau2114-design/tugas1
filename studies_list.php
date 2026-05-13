<!-- STUDIES: CARD TIMELINE -->
<?php
$obj_studies = new Studies();
$rs          = $obj_studies->index();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="fw-bold">🏫 Riwayat Pendidikan</h3>
  <?php if (isset($_SESSION['MEMBER'])): ?>
  <a href="index.php?hal=studies_form" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle me-1"></i>Tambah Studi
  </a>
  <?php endif; ?>
</div>

<div class="row g-4">
<?php
$no  = 1;
$ada = false;
foreach ($rs as $row):
  $ada = true;
  $foto = $row['foto_sekolah'];
  $path = 'uploads/foto_sekolah/' . $foto;
?>

<div class="col-md-6 col-lg-4">
  <div class="card studies-card border-0 h-100">

    <!-- FOTO -->
    <?php if ($foto && file_exists($path)): ?>
      <img src="<?= $path ?>" class="paud.png">
    <?php else: ?>
      <div class="studies-img d-flex align-items-center justify-content-center bg-light">
        <i class="bi bi-building fs-1 text-muted"></i>
      </div>
    <?php endif; ?>

    <div class="card-body">

      <span class="badge bg-primary mb-2">
        <?= htmlspecialchars($row['nama_level']) ?>
      </span>

      <h5 class="fw-bold"><?= htmlspecialchars($row['nama']) ?></h5>

      <div class="mb-2">
        <?php if ($row['tahun_lulus']): ?>
          <span class="badge bg-success">Lulus <?= $row['tahun_lulus'] ?></span>
        <?php else: ?>
          <span class="badge bg-warning text-dark">Masih Studi</span>
        <?php endif; ?>
      </div>

      <p class="small text-muted mb-3">
        <?= htmlspecialchars($row['keterangan'] ?? 'Tidak ada keterangan') ?>
      </p>

      <?php if (isset($_SESSION['MEMBER'])): ?>
      <div class="d-flex justify-content-end gap-2">
        <a href="index.php?hal=studies_edit&id=<?= $row['id'] ?>" 
           class="btn btn-warning btn-sm">
           <i class="bi bi-pencil-fill"></i>
        </a>
        <a href="controller/studies.php?act=hapus&id=<?= $row['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data ini?')">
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
    <i class="bi bi-mortarboard fs-1 text-muted"></i>
    <h5 class="mt-3">Belum ada riwayat pendidikan</h5>
    <p class="text-muted small">Tambahkan data studi kamu</p>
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
.studies-card{z`
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 4px 14px rgba(0,0,0,0.08);
  transition:0.25s;
}
.studies-card:hover{
  transform:translateY(-6px);
  box-shadow:0 12px 26px rgba(0,0,0,0.15);
}
.studies-img{
  height:170px;
  width:100%;
  object-fit:cover;
}
</style>