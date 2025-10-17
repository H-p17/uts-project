<?php
include 'koneksi.php';

// Jika form disubmit
if (isset($_POST['submit'])) {
  $nama_jurusan = trim($_POST['nama_jurusan']);

  if (!empty($nama_jurusan)) {
    $query = "INSERT INTO jurusan (nama_jurusan) VALUES ('$nama_jurusan')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
      echo "<script>alert('Jurusan berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
      echo "<script>alert('Gagal menambahkan jurusan!');</script>";
    }
  } else {
    echo "<script>alert('Nama jurusan tidak boleh kosong!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Jurusan</title>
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
      letter-spacing: 0.5px;
      text-shadow: 0 0 5px #ff00ff, 0 0 10px #00ffff;
    }

    .card {
      background-color: #11112b;
      border: 1px solid #00ffff60;
      border-radius: 15px;
      box-shadow: 0 0 15px #00ffff40;
      transition: all 0.3s;
      color: #fff;
    }
    .card:hover {
      box-shadow: 0 0 25px #00ffff70;
    }

    h4 {
      color: #fff;
      text-shadow: 0 0 5px #00ffff, 0 0 10px #ff00ff;
      letter-spacing: 0.5px;
    }

    .form-label {
      color: #fff !important;
      font-weight: 500;
    }

    .form-control {
      background: #1a1a3a;
      border: 1px solid #00ffff60;
      color: #fff !important;
      border-radius: 10px;
      box-shadow: 0 0 10px #00ffff20 inset;
    }
    .form-control::placeholder {
      color: #ccc;
    }
    .form-control:focus {
      background: #1a1a3a;
      border-color: #00ffff;
      box-shadow: 0 0 10px #00ffff50;
      color: #fff;
    }

    .btn-success {
      background: linear-gradient(90deg, #00ffea, #00aaff);
      border: none;
      color: #000;
      font-weight: 600;
      box-shadow: 0 0 10px #00ffea, 0 0 20px #00aaff;
      transition: all 0.3s;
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
      transition: 0.3s;
    }
    .btn-secondary:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px #999;
    }

    .footer {
      text-align: center;
      margin-top: 30px;
      color: #aaa;
      font-size: 14px;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">🎓 Tambah Jurusan</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="card p-4 mx-auto" style="max-width: 500px;">
    <h4 class="mb-4 text-center">✨ Form Tambah Jurusan</h4>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Jurusan</label>
        <input type="text" name="nama_jurusan" class="form-control" placeholder="Masukkan nama jurusan..." required>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
        <button type="submit" name="submit" class="btn btn-success">+ Tambah</button>
      </div>
    </form>
  </div>

  <div class="footer">
    © <?= date('Y'); ?> Sistem Data Mahasiswa
  </div>
</div>
</body>
</html>
