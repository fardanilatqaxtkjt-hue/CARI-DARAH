<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Cari Pendonor Darah</title>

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
  <div class="row justify-content-center mb-4">
    <div class="col-lg-9 text-center">
      <span class="badge bg-danger-subtle text-red mb-2">Pencarian Pendonor</span>
      <h1 class="section-title">Cari Pendonor Darah</h1>
      <p class="text-muted">Gunakan filter golongan darah, rhesus, dan lokasi untuk menemukan pendonor yang sesuai.</p>
    </div>
  </div>

  <div class="card-soft p-4 mb-4">
    <form class="row g-3" method="GET" action="cari-darah.php">
      <div class="col-md-3">
        <label class="form-label">Golongan Darah</label>
        <select class="form-select" name="golongan">
          <option>Semua</option>
          <option value="A" <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'A') ? 'selected' : '' ?>>A</option>
          <option value="B" <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'B') ? 'selected' : '' ?>>B</option>
          <option value="AB" <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'AB') ? 'selected' : '' ?>>AB</option>
          <option value="O" <?= (isset($_GET['golongan']) && $_GET['golongan'] == 'O') ? 'selected' : '' ?>>O</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Rhesus</label>
        <select class="form-select" name="rhesus">
          <option>Semua</option>
          <option value="Positif" <?= (isset($_GET['rhesus']) && $_GET['rhesus'] == 'Positif') ? 'selected' : '' ?>>Positif (+)</option>
          <option value="Negatif" <?= (isset($_GET['rhesus']) && $_GET['rhesus'] == 'Negatif') ? 'selected' : '' ?>>Negatif (-)</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Lokasi</label>
        <input type="text" class="form-control" name="lokasi" placeholder="Kecamatan, kota, atau provinsi" value="<?= isset($_GET['lokasi']) ? htmlspecialchars($_GET['lokasi']) : '' ?>">
      </div>
      <div class="col-md-2 d-grid align-items-end">
        <button class="btn btn-red" type="submit">Cari</button>
      </div>
    </form>
  </div>

  <div class="alert alert-info border-0 rounded-4">Menampilkan data pendonor berdasarkan pencarian Anda.</div>

  <div class="table-responsive card-soft p-3">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Nama</th><th>Golongan</th><th>Rhesus</th><th>Lokasi</th><th>Status</th><th>Kontak</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $where = ["1=1"];
        if (isset($_GET['golongan']) && $_GET['golongan'] != 'Semua') {
            $gol = mysqli_real_escape_string($koneksi, $_GET['golongan']);
            $where[] = "golongan_darah = '$gol'";
        }
        if (isset($_GET['rhesus']) && $_GET['rhesus'] != 'Semua') {
            $rh = ($_GET['rhesus'] == 'Positif') ? '+' : '-';
            $where[] = "rhesus = '$rh'";
        }
        if (isset($_GET['lokasi']) && $_GET['lokasi'] != '') {
            $lokasi = mysqli_real_escape_string($koneksi, $_GET['lokasi']);
            $where[] = "(kota LIKE '%$lokasi%' OR kecamatan LIKE '%$lokasi%' OR provinsi LIKE '%$lokasi%')";
        }
        
        $where_clause = implode(" AND ", $where);
        $query = "SELECT * FROM pendonor WHERE $where_clause ORDER BY id_pendonor DESC";
        $result = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($result) > 0):
          while($row = mysqli_fetch_assoc($result)):
            $status_class = 'secondary';
            if ($row['status_ketersediaan'] == 'tersedia') $status_class = 'success';
            elseif ($row['status_ketersediaan'] == 'menunggu verifikasi') $status_class = 'warning';
        ?>
        <tr>
          <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
          <td><span class="badge text-bg-danger"><?= htmlspecialchars($row['golongan_darah']) ?></span></td>
          <td><?= htmlspecialchars($row['rhesus']) ?></td>
          <td><?= htmlspecialchars($row['kota']) ?></td>
          <td><span class="badge text-bg-<?= $status_class ?> status-badge"><?= ucwords($row['status_ketersediaan']) ?></span></td>
          <td><?= htmlspecialchars($row['no_hp']) ?></td>
        </tr>
        <?php endwhile; ?>
        <?php else: ?>
        <tr><td colspan="6" class="text-center">Data pendonor tidak ditemukan</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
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
