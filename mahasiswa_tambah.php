<?php
include 'koneksi.php';

// Ambil semua jurusan dari database
$jurusan_query = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");

// Cek jika form disubmit
if (isset($_POST['submit'])) {
  $nama   = trim($_POST['nama']);
  $umur   = trim($_POST['umur']);
  $jurusan = trim($_POST['jurusan']);

  if (!empty($nama) && !empty($umur) && !empty($jurusan)) {
    $query = "INSERT INTO mahasiswa (nama, umur, jurusan) VALUES ('$nama', '$umur', '$jurusan')";
    $result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

    if ($result) {
      echo "<script>alert('Data mahasiswa berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
      echo "<script>alert('Gagal menambahkan data!');</script>";
    }
  } else {
    echo "<script>alert('Semua field wajib diisi!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #0d0d1a;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
    }
    .navbar {
      background: linear-gradient(90deg, #ff00ff, #00ffff);
      box-shadow: 0 2px 15px rgba(0,0,0,0.7);
      border-bottom: 2px solid #00ffff;
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      text-shadow: 0 0 5px #ff00ff, 0 0 10px #00ffff;
    }
    .card {
      background-color: #11112b;
      border: 1px solid #00ffff60;
      border-radius: 15px;
      box-shadow: 0 0 15px #00ffff40;
      color: #fff;
    }
    .btn-success {
      background: linear-gradient(90deg, #00ffea, #00aaff);
      border: none;
      color: #000;
      font-weight: 600;
      box-shadow: 0 0 10px #00ffea, 0 0 20px #00aaff;
    }
    .btn-success:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px #00ffea, 0 0 30px #00aaff;
    }
    .btn-secondary {
      background: linear-gradient(90deg, #888, #555);
      border: none;
      color: #fff;
      font-weight: 600;
    }
    .btn-secondary:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px #999;
    }
    .form-label {
      color: #fff !important;
    }
    .form-control, .form-select {
      background: #1a1a3a;
      border: 1px solid #00ffff60;
      color: #fff !important;
      border-radius: 10px;
      box-shadow: 0 0 10px #00ffff20 inset;
    }
    .form-control::placeholder {
      color: #ccc;
    }
    .form-select option {
      background: #1a1a3a;
      color: #fff;
    }
    .form-control:focus, .form-select:focus {
      border-color: #00ffff;
      box-shadow: 0 0 10px #00ffff50;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">🎓 Tambah Mahasiswa</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="card p-4 mx-auto" style="max-width: 500px;">
    <h4 class="mb-4 text-center">✨ Form Tambah Mahasiswa</h4>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Nama Mahasiswa</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa..." required>
      </div>

      <div class="mb-3">
        <label class="form-label">Umur</label>
        <input type="number" name="umur" class="form-control" placeholder="Masukkan umur..." required>
      </div>

      <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan" class="form-select" required>
          <option value="">-- Pilih Jurusan --</option>
          <?php while ($row = mysqli_fetch_assoc($jurusan_query)) { ?>
            <option value="<?= htmlspecialchars($row['nama_jurusan']); ?>">
              <?= htmlspecialchars($row['nama_jurusan']); ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
        <button type="submit" name="submit" class="btn btn-success">+ Tambah</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
