<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pendonor') {
    header('Location: pendonor-login.php');
    exit;
}

$id_pendonor = $_SESSION['id_pendonor'] ?? 0;

$q_pendonor = mysqli_query($koneksi, "SELECT * FROM pendonor WHERE id_pendonor='$id_pendonor'");
$pendonor = mysqli_fetch_assoc($q_pendonor);

$q_relevant = false;
if ($pendonor) {
    $q_relevant = mysqli_query($koneksi, "SELECT * FROM permintaan_darah WHERE golongan_darah='".$pendonor['golongan_darah']."' AND rhesus='".$pendonor['rhesus']."' AND status_permintaan IN ('menunggu', 'diproses') ORDER BY id_permintaan DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Permintaan Darah Sesuai</title>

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
        <h4 class="fw-bold mb-0">Permintaan Darah Sesuai</h4>
        <small class="text-muted">Panel pendonor untuk mengelola profil dan riwayat donor</small>
      </div>
      <span class="badge text-bg-success rounded-pill px-3 py-2">Pendonor Aktif</span>
    </div>

    <div class="alert alert-danger-subtle border-0 rounded-4">Daftar berikut menampilkan contoh permintaan darah yang sesuai dengan golongan darah pendonor.</div>
    <div class="card-soft p-3 table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Pasien</th><th>Pemohon</th><th>Golongan</th><th>Kantong</th><th>Rumah Sakit</th><th>Urgensi</th><th>Kontak</th></tr></thead>
        <tbody>
          <?php if($q_relevant && mysqli_num_rows($q_relevant) > 0): 
              while($row = mysqli_fetch_assoc($q_relevant)):
                $u_class = ($row['tingkat_urgensi'] == 'sangat mendesak') ? 'danger' : (($row['tingkat_urgensi'] == 'mendesak') ? 'warning' : 'secondary');
          ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
            <td><?= htmlspecialchars($row['nama_pemohon']) ?></td>
            <td><?= $row['golongan_darah'].$row['rhesus'] ?></td>
            <td><?= $row['jumlah_kantong'] ?></td>
            <td><?= htmlspecialchars($row['rumah_sakit']) ?></td>
            <td><span class="badge text-bg-<?= $u_class ?>"><?= ucwords($row['tingkat_urgensi']) ?></span></td>
            <td><?= htmlspecialchars($row['kontak_pemohon']) ?></td>
          </tr>
          <?php endwhile; ?>
          <?php else: ?>
          <tr><td colspan="7" class="text-center">Belum ada permintaan yang relevan dengan golongan darah Anda atau lengkapi profil Anda.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
