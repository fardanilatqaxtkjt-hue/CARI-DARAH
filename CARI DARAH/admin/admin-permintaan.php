<?php
include '../koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: admin-login.php');
    exit;
}

$where = ["1=1"];
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where[] = "(nama_pasien LIKE '%$search%' OR nama_pemohon LIKE '%$search%' OR rumah_sakit LIKE '%$search%')";
}
if (isset($_GET['urgensi']) && $_GET['urgensi'] != 'Semua Urgensi') {
    $urgensi = strtolower(mysqli_real_escape_string($koneksi, $_GET['urgensi']));
    $where[] = "tingkat_urgensi = '$urgensi'";
}
if (isset($_GET['status']) && $_GET['status'] != 'Semua Status') {
    $status = strtolower(mysqli_real_escape_string($koneksi, $_GET['status']));
    $where[] = "status_permintaan = '$status'";
}
$where_clause = implode(' AND ', $where);
$query = "SELECT * FROM permintaan_darah WHERE $where_clause ORDER BY id_permintaan DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kelola Permintaan Darah</title>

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
        <h4 class="fw-bold mb-0">Kelola Permintaan Darah</h4>
        <small class="text-muted">Panel pengelolaan data aplikasi Cari Darah</small>
      </div>
      <span class="badge text-bg-danger rounded-pill px-3 py-2">Admin</span>
    </div>

    <div class="card-soft p-4 mb-4">
      <form class="row g-3" method="GET" action="">
        <div class="col-md-4"><input type="text" class="form-control" name="search" placeholder="Cari pasien, pemohon, atau rumah sakit" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"></div>
        <div class="col-md-3">
          <select class="form-select" name="urgensi">
            <option>Semua Urgensi</option>
            <option <?= (isset($_GET['urgensi']) && $_GET['urgensi'] == 'Normal') ? 'selected' : '' ?>>Normal</option>
            <option <?= (isset($_GET['urgensi']) && $_GET['urgensi'] == 'Mendesak') ? 'selected' : '' ?>>Mendesak</option>
            <option <?= (isset($_GET['urgensi']) && $_GET['urgensi'] == 'Sangat Mendesak') ? 'selected' : '' ?>>Sangat Mendesak</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="status">
            <option>Semua Status</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
            <option <?= (isset($_GET['status']) && $_GET['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
          </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-red" type="submit">Filter</button></div>
      </form>
    </div>
    <div class="card-soft p-3 table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Pasien</th><th>Pemohon</th><th>Golongan</th><th>Kantong</th><th>Rumah Sakit</th><th>Urgensi</th><th>Status</th></tr></thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): 
              $u_class = ($row['tingkat_urgensi'] == 'sangat mendesak') ? 'danger' : (($row['tingkat_urgensi'] == 'mendesak') ? 'warning' : 'secondary');
          ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
            <td><?= htmlspecialchars($row['nama_pemohon']) ?></td>
            <td><?= $row['golongan_darah'].$row['rhesus'] ?></td>
            <td><?= $row['jumlah_kantong'] ?></td>
            <td><?= htmlspecialchars($row['rumah_sakit']) ?></td>
            <td><span class="badge text-bg-<?= $u_class ?>"><?= ucwords($row['tingkat_urgensi']) ?></span></td>
            <td><?= ucwords($row['status_permintaan']) ?></td>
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
