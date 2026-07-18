<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kontak Cari Darah</title>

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
<main class="container py-5">
  <div class="row g-4">
    <div class="col-lg-5">
      <span class="badge bg-danger-subtle text-red mb-2">Kontak Bantuan</span>
      <h1 class="section-title">Hubungi Admin Cari Darah</h1>
      <p class="text-muted">Gunakan form berikut untuk mengirim pertanyaan, laporan data, atau kebutuhan bantuan terkait pencarian darah.</p>
      <div class="card-soft p-4">
        <p class="mb-2"><strong>Email:</strong> admin@caridarah.local</p>
        <p class="mb-2"><strong>WhatsApp:</strong> 0812-0000-0000</p>
        <p class="mb-0"><strong>Alamat:</strong> Banda Aceh, Aceh</p>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card-soft p-4">
        <form class="row g-3">
          <div class="col-md-6"><label class="form-label">Nama</label><input type="text" class="form-control" placeholder="Nama lengkap"></div>
          <div class="col-md-6"><label class="form-label">Email / No. HP</label><input type="text" class="form-control" placeholder="Kontak aktif"></div>
          <div class="col-12"><label class="form-label">Subjek</label><input type="text" class="form-control" placeholder="Judul pesan"></div>
          <div class="col-12"><label class="form-label">Pesan</label><textarea class="form-control" rows="5" placeholder="Tulis pesan"></textarea></div>
          <div class="col-12 d-grid"><button type="button" class="btn btn-red btn-lg">Kirim Pesan</button></div>
        </form>
      </div>
    </div>
  </div>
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
