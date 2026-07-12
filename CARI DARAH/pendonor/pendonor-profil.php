<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pendonor') {
    header('Location: pendonor-login.php');
    exit;
}

$id_pendonor = $_SESSION['id_pendonor'] ?? 0;
$id_user = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $golongan_darah = mysqli_real_escape_string($koneksi, $_POST['golongan_darah']);
    $rhesus = ($_POST['rhesus'] == 'Positif') ? '+' : '-';
    $berat_badan = (float)$_POST['berat_badan'];
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $status_ketersediaan = strtolower(mysqli_real_escape_string($koneksi, $_POST['status_ketersediaan']));
    $kecamatan = mysqli_real_escape_string($koneksi, $_POST['kecamatan']);
    $kota = mysqli_real_escape_string($koneksi, $_POST['kota']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    mysqli_begin_transaction($koneksi);
    try {
        mysqli_query($koneksi, "UPDATE users SET nama='$nama', email='$email' WHERE id_user=$id_user");
        if ($id_pendonor > 0) {
            mysqli_query($koneksi, "UPDATE pendonor SET nama_lengkap='$nama', golongan_darah='$golongan_darah', rhesus='$rhesus', berat_badan=$berat_badan, no_hp='$no_hp', status_ketersediaan='$status_ketersediaan', kecamatan='$kecamatan', kota='$kota', alamat='$alamat' WHERE id_pendonor=$id_pendonor");
        }
        mysqli_commit($koneksi);
        $message = '<div class="alert alert-success">Profil berhasil diperbarui.</div>';
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $message = '<div class="alert alert-danger">Gagal memperbarui profil.</div>';
    }
}

$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user=$id_user"));
$pendonor = false;
if ($id_pendonor > 0) {
    $pendonor = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pendonor WHERE id_pendonor=$id_pendonor"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Profil Pendonor</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout-wrapper">
<aside class="sidebar">
  <div class="brand">🩸 Panel Pendonor</div>
  <nav class="nav flex-column">
    <a class="nav-link" href="pendonor-dashboard.php">Dashboard</a>
    <a class="nav-link" href="pendonor-profil.php">Profil Saya</a>
    <a class="nav-link" href="pendonor-riwayat.php">Riwayat Donor</a>
    <a class="nav-link" href="pendonor-permintaan.php">Permintaan Sesuai</a>
    <a class="nav-link text-danger mt-auto" href="../logout.php">Logout</a>
    <a class="nav-link" href="../index.php">Kembali ke Front End</a>
  </nav>
</aside>
  <main class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h4 class="fw-bold mb-0">Profil Pendonor</h4>
        <small class="text-muted">Panel pendonor untuk mengelola profil dan riwayat donor</small>
      </div>
      <span class="badge text-bg-success rounded-pill px-3 py-2">Pendonor Aktif</span>
    </div>

    <div class="card-soft p-4">
      <?= $message ?>
      <form class="row g-3" method="POST" action="">
        <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Golongan Darah</label>
          <select class="form-select" name="golongan_darah">
            <option <?= ($pendonor && $pendonor['golongan_darah'] == 'A') ? 'selected' : '' ?>>A</option>
            <option <?= ($pendonor && $pendonor['golongan_darah'] == 'B') ? 'selected' : '' ?>>B</option>
            <option <?= ($pendonor && $pendonor['golongan_darah'] == 'AB') ? 'selected' : '' ?>>AB</option>
            <option <?= ($pendonor && $pendonor['golongan_darah'] == 'O') ? 'selected' : '' ?>>O</option>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Rhesus</label>
          <select class="form-select" name="rhesus">
            <option <?= ($pendonor && $pendonor['rhesus'] == '+') ? 'selected' : '' ?>>Positif</option>
            <option <?= ($pendonor && $pendonor['rhesus'] == '-') ? 'selected' : '' ?>>Negatif</option>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Berat Badan</label><input type="number" class="form-control" name="berat_badan" value="<?= $pendonor ? $pendonor['berat_badan'] : '' ?>" required></div>
        <div class="col-md-6"><label class="form-label">No HP</label><input type="text" class="form-control" name="no_hp" value="<?= $pendonor ? htmlspecialchars($pendonor['no_hp']) : '' ?>" required></div>
        <div class="col-md-6"><label class="form-label">Status Ketersediaan</label>
          <select class="form-select" name="status_ketersediaan">
            <option <?= ($pendonor && $pendonor['status_ketersediaan'] == 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
            <option <?= ($pendonor && $pendonor['status_ketersediaan'] == 'tidak tersedia') ? 'selected' : '' ?>>Tidak Tersedia</option>
            <option <?= ($pendonor && $pendonor['status_ketersediaan'] == 'menunggu verifikasi') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Kecamatan</label><input type="text" class="form-control" name="kecamatan" value="<?= $pendonor ? htmlspecialchars($pendonor['kecamatan']) : '' ?>" required></div>
        <div class="col-md-6"><label class="form-label">Kota/Kabupaten</label><input type="text" class="form-control" name="kota" value="<?= $pendonor ? htmlspecialchars($pendonor['kota']) : '' ?>" required></div>
        <div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3" required><?= $pendonor ? htmlspecialchars($pendonor['alamat']) : '' ?></textarea></div>
        <div class="col-12 d-grid"><button type="submit" name="update_profil" class="btn btn-red btn-lg">Simpan Perubahan</button></div>
      </form>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
