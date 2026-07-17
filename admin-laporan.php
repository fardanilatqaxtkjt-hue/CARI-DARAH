<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: admin-login.php');
    exit;
}

$stat_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendonor WHERE status_ketersediaan='tersedia'"))['total'];
$stat_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM permintaan_darah WHERE status_permintaan='selesai'"))['total'];
$stat_riwayat_bulan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM riwayat_donor WHERE MONTH(tanggal_donor) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_donor) = YEAR(CURRENT_DATE())"))['total'];

$q_rekap = mysqli_query($koneksi, "SELECT s.golongan_darah, s.rhesus, s.jumlah_kantong, 
    (SELECT COUNT(*) FROM pendonor p WHERE p.golongan_darah = s.golongan_darah AND p.rhesus = s.rhesus) as jml_pendonor,
    (SELECT COUNT(*) FROM permintaan_darah pd WHERE pd.golongan_darah = s.golongan_darah AND pd.rhesus = s.rhesus AND pd.status_permintaan IN ('menunggu', 'diproses')) as jml_permintaan
    FROM stok_darah s");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Laporan dan Rekap Data</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout-wrapper">
<aside class="sidebar">
  <div class="brand">🩸 Admin Cari Darah</div>
  <nav class="nav flex-column">
    <a class="nav-link" href="admin-dashboard.php">Dashboard</a>
    <a class="nav-link" href="admin-pendonor.php">Data Pendonor</a>
    <a class="nav-link" href="admin-permintaan.php">Permintaan Darah</a>
    <a class="nav-link" href="admin-riwayat-donor.php">Riwayat Donor</a>
    <a class="nav-link" href="admin-laporan.php">Laporan</a>
    <a class="nav-link text-danger mt-auto" href="../logout.php">Logout</a>
    <a class="nav-link" href="../index.php">Kembali ke Front End</a>
  </nav>
</aside>
  <main class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h4 class="fw-bold mb-0">Laporan dan Rekap Data</h4>
        <small class="text-muted">Panel pengelolaan data aplikasi Cari Darah</small>
      </div>
      <span class="badge text-bg-danger rounded-pill px-3 py-2">Admin</span>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-4"><div class="card-soft p-4"><h6 class="text-muted">Pendonor Aktif</h6><h2 class="fw-bold text-red mb-0"><?= $stat_aktif ?></h2></div></div>
      <div class="col-md-4"><div class="card-soft p-4"><h6 class="text-muted">Permintaan Selesai</h6><h2 class="fw-bold text-red mb-0"><?= $stat_selesai ?></h2></div></div>
      <div class="col-md-4"><div class="card-soft p-4"><h6 class="text-muted">Riwayat Bulan Ini</h6><h2 class="fw-bold text-red mb-0"><?= $stat_riwayat_bulan ?></h2></div></div>
    </div>
    <div class="card-soft p-4">
      <h5 class="fw-bold mb-3">Rekap Data Golongan Darah</h5>
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead><tr><th>Golongan</th><th>Rhesus</th><th>Jumlah Pendonor</th><th>Permintaan Aktif</th><th>Stok Contoh</th></tr></thead>
          <tbody>
            <?php while($row = mysqli_fetch_assoc($q_rekap)): ?>
            <tr>
              <td><?= htmlspecialchars($row['golongan_darah']) ?></td>
              <td><?= htmlspecialchars($row['rhesus']) ?></td>
              <td><?= $row['jml_pendonor'] ?></td>
              <td><?= $row['jml_permintaan'] ?></td>
              <td><?= $row['jumlah_kantong'] ?> kantong</td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($q_rekap) == 0): ?>
            <tr><td colspan="5" class="text-center">Data stok tidak tersedia</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
