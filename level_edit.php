<!-- LEVEL: Form Edit (UPDATE) -->
<?php
if (!isset($_SESSION['MEMBER'])) {
    echo '<div class="alert alert-danger"><i class="bi bi-lock me-2"></i>Anda harus <a href="index.php?hal=login">login</a> terlebih dahulu.</div>';
    return;
}

$id  = intval($_GET['id'] ?? 0);
$obj = new Level();
$row = $obj->getById($id);

if (!$row) {
    echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
    return;
}
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-pencil-fill text-warning me-2"></i>Edit Level</h3>
  <a href="index.php?hal=level_list" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-dark">
        <i class="bi bi-bookmark-fill me-2"></i>Form Edit Level
      </div>
      <div class="card-body p-4">
        <form method="POST" action="controller/level.php">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <div class="mb-3">
            <label class="form-label fw-semibold">
              Nama Jenjang <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="nama"
                   value="<?= htmlspecialchars($row['nama']) ?>"
                   required autofocus>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <a href="index.php?hal=level_list" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-warning" name="proses" value="update">
              <i class="bi bi-check-circle me-1"></i>Perbarui
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
