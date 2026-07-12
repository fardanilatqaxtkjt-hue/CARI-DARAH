<?php
include 'koneksi.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_registrasi'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $golongan_darah = mysqli_real_escape_string($koneksi, $_POST['golongan_darah']);
    $rhesus = ($_POST['rhesus'] == 'Positif') ? '+' : '-';
    $berat_badan = (float)$_POST['berat_badan'];
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $kecamatan = mysqli_real_escape_string($koneksi, $_POST['kecamatan']);
    $kota = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $provinsi = mysqli_real_escape_string($koneksi, $_POST['provinsi']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE email='$email'");
    $cek2 = mysqli_query($koneksi, "SELECT id_pendonor FROM pendonor WHERE nik='$nik'");
    
    if (mysqli_num_rows($cek) > 0) {
        $message = '<div class="alert alert-danger">Email sudah terdaftar.</div>';
    } elseif (mysqli_num_rows($cek2) > 0) {
        $message = '<div class="alert alert-danger">NIK sudah terdaftar.</div>';
    } else {
        mysqli_begin_transaction($koneksi);
        try {
            $q_user = "INSERT INTO users (nama, email, password, role, status) VALUES ('$nama', '$email', '$password', 'pendonor', 'menunggu')";
            mysqli_query($koneksi, $q_user);
            $id_user = mysqli_insert_id($koneksi);

            $q_pendonor = "INSERT INTO pendonor (id_user, nama_lengkap, nik, jenis_kelamin, tanggal_lahir, golongan_darah, rhesus, berat_badan, no_hp, kecamatan, kota, provinsi, alamat, status_ketersediaan) 
                           VALUES ($id_user, '$nama', '$nik', '$jenis_kelamin', '$tanggal_lahir', '$golongan_darah', '$rhesus', $berat_badan, '$no_hp', '$kecamatan', '$kota', '$provinsi', '$alamat', 'menunggu verifikasi')";
            mysqli_query($koneksi, $q_pendonor);

            mysqli_commit($koneksi);
            $message = '<div class="alert alert-success">Registrasi berhasil! Silakan menunggu verifikasi admin.</div>';
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $message = '<div class="alert alert-danger">Terjadi kesalahan: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Registrasi Pendonor Darah</title>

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
      <span class="badge bg-danger-subtle text-red mb-2">Registrasi Pendonor</span>
      <h1 class="section-title">Daftar sebagai Pendonor Darah</h1>
      <p class="text-muted">Isi data berikut agar admin dapat memverifikasi profil pendonor dan menampilkan data sesuai kebutuhan masyarakat.</p>
      <div class="card-soft p-4">
        <h5 class="fw-bold">Syarat Umum</h5>
        <ul class="text-muted mb-0">
          <li>Dalam kondisi sehat.</li>
          <li>Memiliki berat badan yang memenuhi syarat donor.</li>
          <li>Mengisi kontak yang dapat dihubungi.</li>
          <li>Mengupdate tanggal donor terakhir.</li>
        </ul>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card-soft p-4">
        <?= $message ?>
        <form class="row g-3" method="POST" action="registrasi-pendonor.php">
          <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" class="form-control" name="nama" placeholder="Nama pendonor" required></div>
          <div class="col-md-6"><label class="form-label">NIK</label><input type="text" class="form-control" name="nik" placeholder="Nomor induk kependudukan" required></div>
          <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" placeholder="email@example.com" required></div>
          <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password" placeholder="Password akun" required></div>
          <div class="col-md-6"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin"><option>Laki-laki</option><option>Perempuan</option></select></div>
          <div class="col-md-6"><label class="form-label">Tanggal Lahir</label><input type="date" class="form-control" name="tanggal_lahir" required></div>
          <div class="col-md-4"><label class="form-label">Golongan Darah</label><select class="form-select" name="golongan_darah"><option>A</option><option>B</option><option>AB</option><option>O</option></select></div>
          <div class="col-md-4"><label class="form-label">Rhesus</label><select class="form-select" name="rhesus"><option>Positif</option><option>Negatif</option></select></div>
          <div class="col-md-4"><label class="form-label">Berat Badan</label><input type="number" class="form-control" name="berat_badan" placeholder="Kg" required min="40"></div>
          <div class="col-md-6"><label class="form-label">No. HP</label><input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" required></div>
          <div class="col-md-6"><label class="form-label">Kecamatan</label><input type="text" class="form-control" name="kecamatan" placeholder="Kecamatan" required></div>
          <div class="col-md-6"><label class="form-label">Kota/Kabupaten</label><input type="text" class="form-control" name="kota" placeholder="Kota atau kabupaten" required></div>
          <div class="col-md-6"><label class="form-label">Provinsi</label><input type="text" class="form-control" name="provinsi" value="Aceh" required></div>
          <div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3" placeholder="Alamat lengkap" required></textarea></div>
          <div class="col-12 d-grid"><button type="submit" name="submit_registrasi" class="btn btn-red btn-lg">Daftar Pendonor</button></div>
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
