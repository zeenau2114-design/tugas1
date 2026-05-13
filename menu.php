<!-- MENU: Navbar Bootstrap -->
<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">
      <i class="bi bi-person-badge-fill me-1"></i> Portofolio
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPortofolio">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarPortofolio">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=home">
            <i class="bi bi-house me-1"></i>Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=about">
            <i class="bi bi-person me-1"></i>About Me
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=contact">
            <i class="bi bi-envelope me-1"></i>Contact Me
          </a>
        </li>

        <!-- Dropdown My Studies -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-mortarboard me-1"></i>My Studies
          </a>
          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item" href="index.php?hal=level_list">
                <i class="bi bi-list-ol me-2"></i>Level
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="index.php?hal=studies_list">
                <i class="bi bi-journal-bookmark me-2"></i>Studies
              </a>
            </li>
          </ul>
        </li>

        <?php if (!isset($_SESSION['MEMBER'])): ?>
          <!-- Tampil Login jika belum login -->
          <li class="nav-item">
            <a class="nav-link" href="index.php?hal=login">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
          </li>
        <?php else: ?>
          <!-- Tampil nama user + role jika sudah login -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-check-fill me-1"></i>
              <?= htmlspecialchars($_SESSION['MEMBER']['username']) ?>
              <span class="badge bg-warning text-dark ms-1" style="font-size:.7rem;">
                <?= htmlspecialchars($_SESSION['MEMBER']['role']) ?>
              </span>
            </a>
            <ul class="dropdown-menu">
              <li>
                <h6 class="dropdown-header">
                  Halo, <?= htmlspecialchars($_SESSION['MEMBER']['nama']) ?>!
                </h6>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="logout.php">
                  <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
