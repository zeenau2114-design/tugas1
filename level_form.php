<!-- LEVEL: Form Tambah (CREATE) -->
<?php
if (!isset($_SESSION['MEMBER'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock me-2"></i>Anda harus <a href="index.php?hal=login">login</a> terlebih dahulu.</div>';
    return;
}
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-plus-circle text-success me-2"></i>Tambah Level</h3>
  <a href="index.php?hal=level_list" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        <i class="bi bi-bookmark-plus me-2"></i>Form Tambah Level
      </div>
      <div class="card-body p-4">
        <form method="POST" action="controller/level.php">
          <div class="mb-3">
            <label class="form-label fw-semibold">
              Nama Jenjang <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="nama"
                   placeholder="Contoh: TK, SD, SMP, SMA, S1..."
                   required autofocus>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <a href="index.php?hal=level_list" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-success" name="proses" value="simpan">
              <i class="bi bi-check-circle me-1"></i>Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
