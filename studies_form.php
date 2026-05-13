<!-- STUDIES: Form Tambah (CREATE) -->
<?php
if (!isset($_SESSION['MEMBER'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock me-2"></i>Anda harus <a href="index.php?hal=login">login</a> terlebih dahulu.</div>';
    return;
}

$obj_level = new Level();
$rs_level  = $obj_level->index();
$ar_level  = [];
foreach ($rs_level as $lv) { $ar_level[] = $lv; }
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-plus-circle text-success me-2"></i>Tambah Riwayat Studi</h3>
  <a href="index.php?hal=studies_list" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white">
    <i class="bi bi-journal-plus me-2"></i>Form Tambah Studi
  </div>
  <div class="card-body p-4">
    <form method="POST" action="controller/studies.php" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">
            Nama Sekolah/Universitas <span class="text-danger">*</span>
          </label>
          <input type="text" class="form-control" name="nama"
                 placeholder="Contoh: SMA Negeri 1 Depok" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">
            Jenjang Pendidikan <span class="text-danger">*</span>
          </label>
          <select class="form-select" name="idlevel" required>
            <option value="">-- Pilih Jenjang --</option>
            <?php foreach ($ar_level as $lv): ?>
            <option value="<?= $lv['id'] ?>"><?= htmlspecialchars($lv['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Keterangan</label>
          <textarea class="form-control" name="keterangan" rows="3"
                    placeholder="Ceritakan pengalaman atau prestasi di sekolah ini..."></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Tahun Lulus</label>
          <input type="number" class="form-control" name="tahun_lulus"
                 min="1990" max="<?= date('Y') + 5 ?>"
                 placeholder="Kosongkan jika masih aktif">
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Foto Sekolah</label>
          <input type="file" class="form-control" name="foto_sekolah" accept="image/*">
          <div class="form-text">Format: JPG, PNG, WEBP. Maks: 2MB.</div>
        </div>
      </div>
      <hr>
      <div class="d-flex justify-content-end gap-2">
        <a href="index.php?hal=studies_list" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-success" name="proses" value="simpan">
          <i class="bi bi-check-circle me-1"></i>Simpan Data
        </button>
      </div>
    </form>
  </div>
</div>
