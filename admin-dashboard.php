<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: admin-login.php');
    exit;
}

$stat_pendonor = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendonor"))['total'];
$stat_permintaan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM permintaan_darah WHERE status_permintaan IN ('menunggu', 'diproses')"))['total'];
$stat_tersedia = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendonor WHERE status_ketersediaan='tersedia'"))['total'];
$stat_riwayat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM riwayat_donor"))['total'];

$q_recent = mysqli_query($koneksi, "SELECT * FROM permintaan_darah ORDER BY id_permintaan DESC LIMIT 5");

$gA = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pendonor WHERE golongan_darah='A'"))['c'];
$gB = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pendonor WHERE golongan_darah='B'"))['c'];
$gAB = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pendonor WHERE golongan_darah='AB'"))['c'];
$gO = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pendonor WHERE golongan_darah='O'"))['c'];
$total_g = $gA + $gB + $gAB + $gO;
$pA = $total_g > 0 ? round(($gA / $total_g) * 100) : 0;
$pB = $total_g > 0 ? round(($gB / $total_g) * 100) : 0;
$pAB = $total_g > 0 ? round(($gAB / $total_g) * 100) : 0;
$pO = $total_g > 0 ? round(($gO / $total_g) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Dashboard Admin</title>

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
        <h4 class="fw-bold mb-0">Dashboard Admin</h4>
        <small class="text-muted">Panel pengelolaan data aplikasi Cari Darah</small>
      </div>
      <span class="badge text-bg-danger rounded-pill px-3 py-2">Admin</span>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-3"><div class="card stat-card p-4"><div class="icon mb-3">👥</div><h3 class="fw-bold mb-0"><?= $stat_pendonor ?></h3><p class="text-muted mb-0">Total Pendonor</p></div></div>
      <div class="col-md-3"><div class="card stat-card p-4"><div class="icon mb-3">🩸</div><h3 class="fw-bold mb-0"><?= $stat_permintaan ?></h3><p class="text-muted mb-0">Permintaan Aktif</p></div></div>
      <div class="col-md-3"><div class="card stat-card p-4"><div class="icon mb-3">✅</div><h3 class="fw-bold mb-0"><?= $stat_tersedia ?></h3><p class="text-muted mb-0">Pendonor Tersedia</p></div></div>
      <div class="col-md-3"><div class="card stat-card p-4"><div class="icon mb-3">📊</div><h3 class="fw-bold mb-0"><?= $stat_riwayat ?></h3><p class="text-muted mb-0">Riwayat Donor</p></div></div>
    </div>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card-soft p-4">
          <h5 class="fw-bold mb-3">Permintaan Darah Terbaru</h5>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Pasien</th><th>Golongan</th><th>RS</th><th>Urgensi</th><th>Status</th></tr></thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($q_recent)): 
                    $u_class = ($row['tingkat_urgensi'] == 'sangat mendesak') ? 'danger' : (($row['tingkat_urgensi'] == 'mendesak') ? 'warning' : 'secondary');
                ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                  <td><?= $row['golongan_darah'].$row['rhesus'] ?></td>
                  <td><?= htmlspecialchars($row['rumah_sakit']) ?></td>
                  <td><span class="badge text-bg-<?= $u_class ?>"><?= ucwords($row['tingkat_urgensi']) ?></span></td>
                  <td><?= ucwords($row['status_permintaan']) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php if(mysqli_num_rows($q_recent) == 0): ?>
                <tr><td colspan="5" class="text-center">Belum ada permintaan darah</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card-soft p-4">
          <h5 class="fw-bold mb-3">Komposisi Golongan</h5>
          <div class="d-grid gap-3">
            <div><div class="d-flex justify-content-between"><span>A</span><strong><?= $pA ?>%</strong></div><div class="progress"><div class="progress-bar bg-danger" style="width:<?= $pA ?>%"></div></div></div>
            <div><div class="d-flex justify-content-between"><span>B</span><strong><?= $pB ?>%</strong></div><div class="progress"><div class="progress-bar bg-danger" style="width:<?= $pB ?>%"></div></div></div>
            <div><div class="d-flex justify-content-between"><span>AB</span><strong><?= $pAB ?>%</strong></div><div class="progress"><div class="progress-bar bg-danger" style="width:<?= $pAB ?>%"></div></div></div>
            <div><div class="d-flex justify-content-between"><span>O</span><strong><?= $pO ?>%</strong></div><div class="progress"><div class="progress-bar bg-danger" style="width:<?= $pO ?>%"></div></div></div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
