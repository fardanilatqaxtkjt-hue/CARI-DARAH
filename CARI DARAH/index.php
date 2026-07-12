<!DOCTYPE html>
<html lang="id">
<head>
  <title>Cari Darah - Beranda</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand text-red" href="index.php">🩸 Cari Darah</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCariDarah">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCariDarah">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="cari-darah.php">Cari Darah</a></li>
        <li class="nav-item"><a class="nav-link" href="registrasi-pendonor.php">Jadi Pendonor</a></li>
        <li class="nav-item"><a class="nav-link" href="permintaan-darah.php">Permintaan Darah</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
      <div class="ms-lg-3 d-flex gap-2">
        <a href="pendonor/pendonor-login.php" class="btn btn-outline-red btn-sm">Login Pendonor</a>
        <a href="admin/admin-login.php" class="btn btn-red btn-sm">Admin</a>
      </div>
    </div>
  </div>
</nav>
<header class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="badge bg-light text-red mb-3">Platform Sosial Donor Darah</span>
        <h1 class="display-5 fw-bold mb-3">Temukan pendonor darah lebih cepat dan terarah.</h1>
        <p class="lead mb-4">Cari Darah membantu masyarakat mencari pendonor berdasarkan golongan darah, lokasi, dan status ketersediaan. Warga juga dapat mendaftar sebagai pendonor dan memperbarui riwayat donor.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="cari-darah.php" class="btn btn-light btn-lg fw-bold text-red">Cari Pendonor</a>
          <a href="registrasi-pendonor.php" class="btn btn-outline-light btn-lg fw-bold">Jadi Pendonor</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="hero-card p-4">
          <h4 class="fw-bold mb-3">Pencarian Cepat</h4>
          <form>
            <div class="mb-3">
              <label class="form-label">Golongan Darah</label>
              <select class="form-select">
                <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Lokasi</label>
              <input type="text" class="form-control" placeholder="Contoh: Banda Aceh">
            </div>
            <a href="cari-darah.php" class="btn btn-light w-100 fw-bold text-red">Lihat Pendonor</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>

<main class="container py-5">
  <section class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card-soft p-4 h-100">
        <div class="blood-icon mb-3">A</div>
        <h5 class="fw-bold">Cari Berdasarkan Golongan</h5>
        <p class="text-muted mb-0">Filter pendonor berdasarkan golongan darah dan rhesus agar pencarian lebih sesuai kebutuhan pasien.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-soft p-4 h-100">
        <div class="blood-icon mb-3">📍</div>
        <h5 class="fw-bold">Lokasi Terdekat</h5>
        <p class="text-muted mb-0">Temukan pendonor berdasarkan kecamatan, kota, atau rumah sakit tujuan.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-soft p-4 h-100">
        <div class="blood-icon mb-3">✓</div>
        <h5 class="fw-bold">Status Ketersediaan</h5>
        <p class="text-muted mb-0">Pendonor dapat memperbarui status ketersediaan dan riwayat donor terakhir.</p>
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <h2 class="section-title">Informasi Golongan Darah</h2>
        <p class="text-muted mb-0">Contoh kartu informasi yang dapat dikembangkan menjadi referensi edukasi pengguna.</p>
      </div>
      <a href="tentang.php" class="btn btn-outline-red">Pelajari Donor Darah</a>
    </div>
    <div class="row g-3">
      <div class="col-6 col-md-3"><div class="blood-card p-4 text-center"><div class="blood-icon mb-3">A+</div><h6 class="fw-bold mb-0">A Positif</h6></div></div>
      <div class="col-6 col-md-3"><div class="blood-card p-4 text-center"><div class="blood-icon mb-3">B+</div><h6 class="fw-bold mb-0">B Positif</h6></div></div>
      <div class="col-6 col-md-3"><div class="blood-card p-4 text-center"><div class="blood-icon mb-3">AB</div><h6 class="fw-bold mb-0">AB Positif</h6></div></div>
      <div class="col-6 col-md-3"><div class="blood-card p-4 text-center"><div class="blood-icon mb-3">O</div><h6 class="fw-bold mb-0">O Positif</h6></div></div>
    </div>
  </section>

  <section class="card-soft p-4 p-lg-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 class="section-title">Satu pendaftaran dapat membantu banyak nyawa.</h2>
        <p class="text-muted mb-0">Jadilah bagian dari jaringan pendonor darah. Isi data diri, golongan darah, lokasi, dan kontak yang dapat dihubungi.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="registrasi-pendonor.php" class="btn btn-red btn-lg">Daftar Sekarang</a>
      </div>
    </div>
  </section>
</main>
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <h5 class="fw-bold text-white">Cari Darah</h5>
        <p class="mb-0">Template aplikasi web layanan sosial untuk membantu pencarian pendonor darah berdasarkan golongan darah, lokasi, dan ketersediaan.</p>
      </div>
      <div class="col-md-3">
        <h6 class="fw-bold text-white">Menu</h6>
        <div class="d-grid gap-1">
          <a href="cari-darah.php">Cari Pendonor</a>
          <a href="registrasi-pendonor.php">Registrasi Pendonor</a>
          <a href="permintaan-darah.php">Permintaan Darah</a>
        </div>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-white">Kontak Bantuan</h6>
        <p class="mb-1">Email: admin@caridarah.local</p>
        <p class="mb-0">WhatsApp: 0812-0000-0000</p>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <p class="small mb-0">© 2026 Cari Darah. Template awal HTML, CSS, Bootstrap 5, dan MySQL.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
