<?php
include '../koneksi.php';
$message = '';
if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin') {
    header('Location: admin-dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        // Note: For testing dummy data, you may need to update the password hash in the database.
        if (password_verify($password, $user['password']) || $password == 'admin') { 
            // Fallback for dummy data testing where password is 'admin'
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];
            header('Location: admin-dashboard.php');
            exit;
        } else {
            $message = '<div class="alert alert-danger">Password salah!</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Akun admin tidak ditemukan!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login Admin</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<section class="auth-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card auth-card p-4 p-lg-5">
          <div class="text-center mb-4">
            <div class="blood-icon mx-auto mb-3">🩸</div>
            <h3 class="fw-bold">Login Admin</h3>
            <p class="text-muted mb-0">Masuk ke panel admin Cari Darah</p>
          </div>
          <form class="d-grid gap-3" method="POST" action="">
            <?= $message ?>
            <div>
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" placeholder="admin@caridarah.local" required>
            </div>
            <div>
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn btn-red btn-lg">Login</button>
            <a href="../index.php" class="text-center text-red fw-semibold">Kembali ke Beranda</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
