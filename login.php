<!-- LOGIN -->
<?php
if (isset($_SESSION['MEMBER'])) {
    header('Location: index.php?hal=home');
    exit;
}
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow mt-2">
      <div class="card-header bg-primary text-white text-center py-3">
        <h5 class="mb-0"><i class="bi bi-lock-fill me-2"></i>Login</h5>
        <small>Masuk untuk mengelola data</small>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="controller/member.php">
          <div class="mb-3">
            <label class="form-label fw-semibold">
              <i class="bi bi-person me-1"></i>Username
            </label>
            <input type="text" class="form-control" name="username"
                   placeholder="Masukkan username" required>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">
              <i class="bi bi-lock me-1"></i>Password
            </label>
            <div class="input-group">
              <input type="password" class="form-control" id="pwdInput"
                     name="password" placeholder="Masukkan password" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePwd">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
          </button>
        </form>
      </div>
      <div class="card-footer text-center bg-light">
        <small class="text-muted">
          <i class="bi bi-info-circle me-1"></i>
          Default: <strong>admin</strong> / <strong>admin123</strong>
        </small>
      </div>
    </div>
  </div>
</div>
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
  const pwd  = document.getElementById('pwdInput');
  const icon = document.getElementById('eyeIcon');
  if (pwd.type === 'password') {
    pwd.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    pwd.type = 'password';
    icon.className = 'bi bi-eye';
  }
});
</script>
