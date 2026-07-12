<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: admin-login.php');
    exit;
}

$where = ["1=1"];
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where[] = "(nama_lengkap LIKE '%$search%' OR no_hp LIKE '%$search%')";
}
if (isset($_GET['golongan']) && $_GET['golongan'] != 'Semua Golongan') {
    $golongan = mysqli_real_escape_string($koneksi, $_GET['golongan']);
    $where[] = "golongan_darah = '$golongan'";
}
if (isset($_GET['status']) && $_GET['status'] != 'Semua Status') {
    $status = strtolower(mysqli_real_escape_string($koneksi, $_GET['status']));
    $where[] = "status_ketersediaan = '$status'";
}
$where_clause = implode(' AND ', $where);
$query = "SELECT * FROM pendonor WHERE $where_clause ORDER BY id_pendonor DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kelola Data Pendonor</title>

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
        <h4 class="fw-bold mb-0">Kelola Data Pendonor</h4>
        <small class="text-muted">Panel pengelolaan data aplikasi Cari Darah</small>
      </div>
      <span class="badge text-bg-danger rounded-pill px-3 py-2">Admin</span>
    </div>

    <div class="card-soft p-4 mb-4">
      <form class="row g-3" method="GET" action="">
        <div class="col-md-4"><input type="text" class="form-control" name="search" placeholder="Cari nama atau nomor HP" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"></div>
        <div class="col-md-3">
          <select class="form-select" name="golongan">
            <option>Semua Golongan</option>
            <option <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'A') ? 'selected' : '' ?>>A</option>
            <option <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'B') ? 'selected' : '' ?>>B</option>
            <option <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'AB') ? 'selected' : '' ?>>AB</option>
            <option <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'O') ? 'selected' : '' ?>>O</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="status">
            <option>Semua Status</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Tersedia') ? 'selected' : '' ?>>Tersedia</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Tidak Tersedia') ? 'selected' : '' ?>>Tidak Tersedia</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Menunggu Verifikasi') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
          </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-red" type="submit">Filter</button></div>
      </form>
    </div>
    <div class="card-soft p-3 table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Nama</th><th>NIK</th><th>Golongan</th><th>No HP</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): 
              $s_class = 'secondary';
              if ($row['status_ketersediaan'] == 'tersedia') $s_class = 'success';
              elseif ($row['status_ketersediaan'] == 'menunggu verifikasi') $s_class = 'warning';
          ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= $row['golongan_darah'].$row['rhesus'] ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= htmlspecialchars($row['kota']) ?></td>
            <td><span class="badge text-bg-<?= $s_class ?>"><?= ucwords($row['status_ketersediaan']) ?></span></td>
            <td><button class="btn btn-sm btn-outline-red">Detail</button></td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($result) == 0): ?>
          <tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
