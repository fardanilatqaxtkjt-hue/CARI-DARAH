<?php 
include 'koneksi.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_permintaan'])) {
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $nama_pemohon = mysqli_real_escape_string($koneksi, $_POST['nama_pemohon']);
    $golongan_darah = mysqli_real_escape_string($koneksi, $_POST['golongan_darah']);
    $rhesus = ($_POST['rhesus'] == 'Positif') ? '+' : '-';
    $jumlah_kantong = (int) $_POST['jumlah_kantong'];
    $tingkat_urgensi = strtolower(mysqli_real_escape_string($koneksi, $_POST['urgensi']));
    $rumah_sakit = mysqli_real_escape_string($koneksi, $_POST['rumah_sakit']);
    $kontak_pemohon = mysqli_real_escape_string($koneksi, $_POST['kontak_pemohon']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);

    $query = "INSERT INTO permintaan_darah 
              (nama_pasien, nama_pemohon, golongan_darah, rhesus, jumlah_kantong, rumah_sakit, lokasi, kontak_pemohon, tingkat_urgensi) 
              VALUES 
              ('$nama_pasien', '$nama_pemohon', '$golongan_darah', '$rhesus', $jumlah_kantong, '$rumah_sakit', '$lokasi', '$kontak_pemohon', '$tingkat_urgensi')";
    
    if (mysqli_query($koneksi, $query)) {
        $message = '<div class="alert alert-success">Permintaan darah berhasil dikirim. Menunggu proses admin.</div>';
    } else {
        $message = '<div class="alert alert-danger">Terjadi kesalahan: ' . mysqli_error($koneksi) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Permintaan Darah</title>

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
  <div class="row justify-content-center mb-4">
    <div class="col-lg-8 text-center">
      <span class="badge bg-danger-subtle text-red mb-2">Permintaan Darah</span>
      <h1 class="section-title">Form Permintaan Darah</h1>
      <p class="text-muted">Isi data pasien, golongan darah, rumah sakit, dan kontak pemohon agar admin dapat membantu menghubungkan dengan pendonor.</p>
    </div>
  </div>
  <div class="card-soft p-4 p-lg-5">
    <?= $message ?>
    <form class="row g-3" method="POST" action="permintaan-darah.php">
      <div class="col-md-6"><label class="form-label">Nama Pasien</label><input type="text" class="form-control" name="nama_pasien" placeholder="Nama pasien" required></div>
      <div class="col-md-6"><label class="form-label">Nama Pemohon</label><input type="text" class="form-control" name="nama_pemohon" placeholder="Nama keluarga atau pemohon" required></div>
      <div class="col-md-3"><label class="form-label">Golongan Darah</label><select class="form-select" name="golongan_darah"><option>A</option><option>B</option><option>AB</option><option>O</option></select></div>
      <div class="col-md-3"><label class="form-label">Rhesus</label><select class="form-select" name="rhesus"><option>Positif</option><option>Negatif</option></select></div>
      <div class="col-md-3"><label class="form-label">Jumlah Kantong</label><input type="number" class="form-control" name="jumlah_kantong" placeholder="Contoh: 2" required min="1"></div>
      <div class="col-md-3"><label class="form-label">Urgensi</label><select class="form-select" name="urgensi"><option>Normal</option><option>Mendesak</option><option>Sangat Mendesak</option></select></div>
      <div class="col-md-6"><label class="form-label">Rumah Sakit</label><input type="text" class="form-control" name="rumah_sakit" placeholder="Nama rumah sakit" required></div>
      <div class="col-md-6"><label class="form-label">Kontak Pemohon</label><input type="text" class="form-control" name="kontak_pemohon" placeholder="Nomor WhatsApp" required></div>
      <div class="col-12"><label class="form-label">Lokasi / Catatan Tambahan</label><textarea class="form-control" rows="4" name="lokasi" placeholder="Alamat rumah sakit, ruangan, atau informasi tambahan" required></textarea></div>
      <div class="col-12 d-grid"><button type="submit" name="submit_permintaan" class="btn btn-red btn-lg">Kirim Permintaan</button></div>
    </form>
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
