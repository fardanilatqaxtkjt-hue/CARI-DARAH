<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pendonor') {
    header('Location: pendonor-login.php');
    exit;
}

$id_pendonor = $_SESSION['id_pendonor'] ?? 0;
$q_pendonor = mysqli_query($koneksi, "SELECT * FROM pendonor WHERE id_pendonor='$id_pendonor'");
$pendonor = mysqli_fetch_assoc($q_pendonor);

$nama = $pendonor ? $pendonor['nama_lengkap'] : $_SESSION['nama'];
$golongan = $pendonor ? $pendonor['golongan_darah'] : '-';
$rhesus = $pendonor ? $pendonor['rhesus'] : '';
$kota = $pendonor ? $pendonor['kota'].', '.$pendonor['provinsi'] : '-';
$status = $pendonor ? $pendonor['status_ketersediaan'] : 'menunggu verifikasi';
$status_class = ($status == 'tersedia') ? 'success' : (($status == 'menunggu verifikasi') ? 'warning' : 'secondary');

$total_donor = 0;
$donor_terakhir = '-';
if ($pendonor) {
    $q_riwayat = mysqli_query($koneksi, "SELECT COUNT(*) as total, MAX(tanggal_donor) as terakhir FROM riwayat_donor WHERE id_pendonor='$id_pendonor'");
    if ($row = mysqli_fetch_assoc($q_riwayat)) {
        $total_donor = $row['total'];
        $donor_terakhir = $row['terakhir'] ? date('d M Y', strtotime($row['terakhir'])) : '-';
    }
}

$q_relevant = false;
if ($pendonor) {
    $q_relevant = mysqli_query($koneksi, "SELECT * FROM permintaan_darah WHERE golongan_darah='".$pendonor['golongan_darah']."' AND rhesus='".$pendonor['rhesus']."' AND status_permintaan IN ('menunggu', 'diproses') ORDER BY id_permintaan DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Dashboard Pendonor</title>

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
        <h4 class="fw-bold mb-0">Dashboard Pendonor</h4>
        <small class="text-muted">Panel pendonor untuk mengelola profil dan riwayat donor</small>
      </div>
      <span class="badge text-bg-success rounded-pill px-3 py-2">Pendonor Aktif</span>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-4"><div class="card-soft p-4"><div class="profile-avatar mb-3"><?= $golongan.$rhesus ?></div><h5 class="fw-bold"><?= htmlspecialchars($nama) ?></h5><p class="text-muted mb-2"><?= htmlspecialchars($kota) ?></p><span class="badge text-bg-<?= $status_class ?> status-badge"><?= ucwords($status) ?></span></div></div>
      <div class="col-md-8">
        <div class="row g-4">
          <div class="col-md-4"><div class="card stat-card p-4"><div class="icon mb-3">🩸</div><h3 class="fw-bold mb-0"><?= $total_donor ?></h3><p class="text-muted mb-0">Total Donor</p></div></div>
          <div class="col-md-4"><div class="card stat-card p-4"><div class="icon mb-3">📅</div><h3 class="fw-bold mb-0" style="font-size:1.5rem;"><?= $donor_terakhir ?></h3><p class="text-muted mb-0">Donor Terakhir</p></div></div>
          <div class="col-md-4"><div class="card stat-card p-4"><div class="icon mb-3">✅</div><h3 class="fw-bold mb-0">Layak</h3><p class="text-muted mb-0">Status Contoh</p></div></div>
        </div>
        <div class="alert alert-danger-subtle border-0 rounded-4 mt-4 mb-0">Update riwayat donor agar status kelayakan dan ketersediaan tetap akurat.</div>
      </div>
    </div>
    <div class="card-soft p-4">
      <h5 class="fw-bold mb-3">Permintaan Darah yang Relevan</h5>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Pasien</th><th>Golongan</th><th>Rumah Sakit</th><th>Urgensi</th><th>Kontak</th></tr></thead>
          <tbody>
            <?php if($q_relevant && mysqli_num_rows($q_relevant) > 0): 
                while($row = mysqli_fetch_assoc($q_relevant)):
                  $u_class = ($row['tingkat_urgensi'] == 'sangat mendesak') ? 'danger' : (($row['tingkat_urgensi'] == 'mendesak') ? 'warning' : 'secondary');
            ?>
            <tr>
              <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
              <td><?= $row['golongan_darah'].$row['rhesus'] ?></td>
              <td><?= htmlspecialchars($row['rumah_sakit']) ?></td>
              <td><span class="badge text-bg-<?= $u_class ?>"><?= ucwords($row['tingkat_urgensi']) ?></span></td>
              <td><?= htmlspecialchars($row['kontak_pemohon']) ?></td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr><td colspan="5" class="text-center">Belum ada permintaan yang relevan dengan golongan darah Anda</td></tr>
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
