<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pendonor') {
    header('Location: pendonor-login.php');
    exit;
}

$id_pendonor = $_SESSION['id_pendonor'] ?? 0;
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_riwayat'])) {
    if ($id_pendonor > 0) {
        $tanggal_donor = mysqli_real_escape_string($koneksi, $_POST['tanggal_donor']);
        $lokasi_donor = mysqli_real_escape_string($koneksi, $_POST['lokasi_donor']);
        $jumlah_donor = mysqli_real_escape_string($koneksi, $_POST['jumlah_donor']);
        $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

        $query = "INSERT INTO riwayat_donor (id_pendonor, tanggal_donor, lokasi_donor, jumlah_donor, keterangan) VALUES ($id_pendonor, '$tanggal_donor', '$lokasi_donor', '$jumlah_donor', '$keterangan')";
        if (mysqli_query($koneksi, $query)) {
            $message = '<div class="alert alert-success">Riwayat donor berhasil ditambahkan.</div>';
        } else {
            $message = '<div class="alert alert-danger">Terjadi kesalahan.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Profil pendonor belum lengkap atau belum divalidasi.</div>';
    }
}

$q_riwayat = false;
if ($id_pendonor > 0) {
    $q_riwayat = mysqli_query($koneksi, "SELECT * FROM riwayat_donor WHERE id_pendonor=$id_pendonor ORDER BY tanggal_donor DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Update Riwayat Donor</title>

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
        <h4 class="fw-bold mb-0">Update Riwayat Donor</h4>
        <small class="text-muted">Panel pendonor untuk mengelola profil dan riwayat donor</small>
      </div>
      <span class="badge text-bg-success rounded-pill px-3 py-2">Pendonor Aktif</span>
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card-soft p-4">
          <h5 class="fw-bold mb-3">Tambah Riwayat Donor</h5>
          <form class="d-grid gap-3" method="POST" action="">
            <?= $message ?>
            <div><label class="form-label">Tanggal Donor</label><input type="date" class="form-control" name="tanggal_donor" required></div>
            <div><label class="form-label">Lokasi Donor</label><input type="text" class="form-control" name="lokasi_donor" placeholder="PMI / rumah sakit / kegiatan" required></div>
            <div><label class="form-label">Jumlah Donor</label><select class="form-select" name="jumlah_donor"><option>250 ml</option><option>350 ml</option><option>450 ml</option></select></div>
            <div><label class="form-label">Keterangan</label><textarea class="form-control" rows="3" name="keterangan" placeholder="Catatan donor"></textarea></div>
            <button type="submit" name="tambah_riwayat" class="btn btn-red">Simpan Riwayat</button>
          </form>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card-soft p-3 table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr><th>Tanggal</th><th>Lokasi</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
            <tbody>
              <?php if($q_riwayat && mysqli_num_rows($q_riwayat) > 0): 
                  while($row = mysqli_fetch_assoc($q_riwayat)):
              ?>
              <tr>
                <td><?= htmlspecialchars($row['tanggal_donor']) ?></td>
                <td><?= htmlspecialchars($row['lokasi_donor']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_donor']) ?></td>
                <td><?= htmlspecialchars($row['keterangan']) ?></td>
              </tr>
              <?php endwhile; ?>
              <?php else: ?>
              <tr><td colspan="4" class="text-center">Belum ada riwayat donor</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
