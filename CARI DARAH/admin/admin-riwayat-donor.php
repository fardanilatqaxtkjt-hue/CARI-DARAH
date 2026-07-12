<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: admin-login.php');
    exit;
}

$where = ["1=1"];
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where[] = "(p.nama_lengkap LIKE '%$search%' OR r.lokasi_donor LIKE '%$search%')";
}
if (isset($_GET['tanggal']) && $_GET['tanggal'] != '') {
    $tanggal = mysqli_real_escape_string($koneksi, $_GET['tanggal']);
    $where[] = "r.tanggal_donor = '$tanggal'";
}
if (isset($_GET['jumlah']) && $_GET['jumlah'] != 'Semua') {
    $jumlah = mysqli_real_escape_string($koneksi, $_GET['jumlah']);
    $where[] = "r.jumlah_donor = '$jumlah'";
}
$where_clause = implode(' AND ', $where);
$query = "SELECT r.*, p.nama_lengkap FROM riwayat_donor r JOIN pendonor p ON r.id_pendonor = p.id_pendonor WHERE $where_clause ORDER BY r.tanggal_donor DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kelola Riwayat Donor</title>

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
        <h4 class="fw-bold mb-0">Kelola Riwayat Donor</h4>
        <small class="text-muted">Panel pengelolaan data aplikasi Cari Darah</small>
      </div>
      <span class="badge text-bg-danger rounded-pill px-3 py-2">Admin</span>
    </div>

    <div class="card-soft p-4 mb-4">
      <form class="row g-3" method="GET" action="">
        <div class="col-md-5"><input type="text" class="form-control" name="search" placeholder="Cari nama pendonor atau lokasi donor" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"></div>
        <div class="col-md-3"><input type="date" class="form-control" name="tanggal" value="<?= isset($_GET['tanggal']) ? htmlspecialchars($_GET['tanggal']) : '' ?>"></div>
        <div class="col-md-2">
          <select class="form-select" name="jumlah">
            <option>Semua</option>
            <option <?= (isset($_GET['jumlah']) && $_GET['jumlah'] == '250 ml') ? 'selected' : '' ?>>250 ml</option>
            <option <?= (isset($_GET['jumlah']) && $_GET['jumlah'] == '350 ml') ? 'selected' : '' ?>>350 ml</option>
            <option <?= (isset($_GET['jumlah']) && $_GET['jumlah'] == '450 ml') ? 'selected' : '' ?>>450 ml</option>
          </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-red" type="submit">Filter</button></div>
      </form>
    </div>
    <div class="card-soft p-3 table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Pendonor</th><th>Tanggal Donor</th><th>Lokasi</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_donor']) ?></td>
            <td><?= htmlspecialchars($row['lokasi_donor']) ?></td>
            <td><?= htmlspecialchars($row['jumlah_donor']) ?></td>
            <td><?= htmlspecialchars($row['keterangan']) ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($result) == 0): ?>
          <tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
