<!-- STUDIES: Form Edit (UPDATE) -->
<?php
if (!isset($_SESSION['MEMBER'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock me-2"></i>Anda harus <a href="index.php?hal=login">login</a> terlebih dahulu.</div>';
    return;
}

$id          = intval($_GET['id'] ?? 0);
$obj_studies = new Studies();
$row         = $obj_studies->getById($id);

if (!$row) {
    echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
    return;
}

$obj_level = new Level();
$rs_level  = $obj_level->index();
$ar_level  = [];
foreach ($rs_level as $lv) { $ar_level[] = $lv; }
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-pencil-fill text-warning me-2"></i>Edit Riwayat Studi</h3>
  <a href="index.php?hal=studies_list" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-warning text-dark">
    <i class="bi bi-journal-pen me-2"></i>Form Edit Studi
  </div>
  <div class="card-body p-4">
    <form method="POST" action="controller/studies.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">
            Nama Sekolah/Universitas <span class="text-danger">*</span>
          </label>
          <input type="text" class="form-control" name="nama"
                 value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">
            Jenjang Pendidikan <span class="text-danger">*</span>
          </label>
          <select class="form-select" name="idlevel" required>
            <option value="">-- Pilih Jenjang --</option>
            <?php foreach ($ar_level as $lv): ?>
            <option value="<?= $lv['id'] ?>"
              <?= $lv['id'] == $row['idlevel'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($lv['nama']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Keterangan</label>
          <textarea class="form-control" name="keterangan" rows="3"><?= htmlspecialchars($row['keterangan'] ?? '') ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Tahun Lulus</label>
          <input type="number" class="form-control" name="tahun_lulus"
                 min="1990" max="<?= date('Y') + 5 ?>"
                 value="<?= htmlspecialchars($row['tahun_lulus'] ?? '') ?>"
                 placeholder="Kosongkan jika masih aktif">
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Foto Sekolah</label>
          <?php
          $foto = $row['foto_sekolah'];
          $path = 'uploads/foto_sekolah/' . $foto;
          if ($foto && file_exists($path)):
          ?>
          <div class="mb-2">
            <img src="<?= $path ?>" class="img-sekolah" alt="Foto saat ini">
            <small class="text-muted ms-2">Foto saat ini</small>
          </div>
          <?php endif; ?>
          <input type="file" class="form-control" name="foto_sekolah" accept="image/*">
          <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</div>
        </div>
      </div>
      <hr>
      <div class="d-flex justify-content-end gap-2">
        <a href="index.php?hal=studies_list" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-warning" name="proses" value="update">
          <i class="bi bi-check-circle me-1"></i>Perbarui Data
        </button>
      </div>
    </form>
  </div>
</div>
