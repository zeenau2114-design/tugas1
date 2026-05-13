<!-- HERO -->
<section class="hero mb-5">
  <div class="row align-items-center">
    
    <div class="col-lg-7">
      <h1 class="fw-bold mb-3">
        Halo, Saya <span class="text-gradient">Zidan Naufal Aziz</span> 👋
      </h1>
      <h5 class="text-muted mb-3">Mahasiswa Sistem Informasi • Web Developer</h5>

      <p class="mb-4 text-muted">
        Saya fokus pada pengembangan web modern dan teknologi informasi.
        Senang membangun project, belajar hal baru, dan mengembangkan skill
        untuk siap berkarier di dunia IT.
      </p>

      <a href="index.php?hal=about" class="btn btn-primary px-4 me-2">
        Tentang Saya
      </a>
      <a href="index.php?hal=contact" class="btn btn-outline-primary px-4">
        Hubungi Saya
      </a>
    </div>

    <div class="col-lg-5 text-center mt-4 mt-lg-0">
      <img src="img/foto1.jpeg" class="hero-img">
    </div>

  </div>
</section>


<!-- QUICK INFO -->
<div class="card info-card mb-5">
  <div class="card-body">
    <div class="row text-center">

      <div class="col-md-3">
        <div class="info-item">
          📍
          <h6>Bogor</h6>
          <small>Jawa Barat</small>
        </div>
      </div>

      <div class="col-md-3">
        <div class="info-item">
          🎂
          <h6>21 Juli 2006</h6>
          <small>Tanggal Lahir</small>
        </div>
      </div>

      <div class="col-md-3">
        <div class="info-item">
          🎓
          <h6>Sistem Informasi</h6>
          <small>Mahasiswa</small>
        </div>
      </div>

      <div class="col-md-3">
        <div class="info-item">
          ✉️
          <h6>Email</h6>
          <small>zinau45@gmail.com</small>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- SKILLS -->
<h3 class="fw-bold mb-4">⚡ Keahlian</h3>

<div class="row g-4 mb-5">

  <div class="col-md-4">
    <div class="card skill-card text-center">
      <div class="card-body">
        <div class="skill-icon">💻</div>
        <h5>Web Development</h5>
        <p class="small text-muted">PHP, HTML, CSS, JavaScript, Bootstrap</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card skill-card text-center">
      <div class="card-body">
        <div class="skill-icon">🗄️</div>
        <h5>Database</h5>
        <p class="small text-muted">MySQL, SQL, PDO, Relasi Database</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card skill-card text-center">
      <div class="card-body">
        <div class="skill-icon">🤝</div>
        <h5>Soft Skills</h5>
        <p class="small text-muted">Teamwork, Problem Solving, Adaptif</p>
      </div>
    </div>
  </div>

</div>


<!-- CTA -->
<div class="card cta-card text-center">
  <div class="card-body">
    <h4 class="fw-bold mb-2">Tertarik bekerja sama?</h4>
    <p class="text-muted mb-3">Terbuka untuk project & kolaborasi.</p>
    <a href="index.php?hal=contact" class="btn btn-light px-4">
      Hubungi Saya 🚀
    </a>
  </div>
  <div class="card-footer text-white small">
    Update terakhir: <?= date('d F Y') ?>
  </div>
</div>


<style>
.hero{
  background:linear-gradient(135deg,#0d6efd,#6f42c1);
  padding:60px 40px;
  border-radius:20px;
  color:white;
}
.hero-img{
  width:200px;
  height:200px;
  object-fit:cover;
  border-radius:50%;
  border:6px solid rgba(255,255,255,0.3);
}
.text-gradient{
  background:linear-gradient(45deg,#fff,#ffd);
  -webkit-background-clip:text;
  color:transparent;
}

.info-card{
  border-radius:16px;
  border:0;
  box-shadow:0 4px 16px rgba(0,0,0,0.08);
}
.info-item h6{margin-top:8px;margin-bottom:0}

.skill-card{
  border:0;
  border-radius:16px;
  box-shadow:0 4px 14px rgba(0,0,0,0.08);
  transition:.25s;
}
.skill-card:hover{
  transform:translateY(-6px);
  box-shadow:0 10px 24px rgba(0,0,0,0.15);
}
.skill-icon{
  font-size:40px;
  margin-bottom:10px;
}

.cta-card{
  border-radius:20px;
  background:linear-gradient(135deg,#0d6efd,#6610f2);
  color:white;
  border:0;
}
.cta-card .card-footer{
  background:transparent;
  border:0;
}
</style>