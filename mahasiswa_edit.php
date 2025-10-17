<?php
include 'koneksi.php';

// Ambil data mahasiswa berdasarkan ID
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id"));

// Ambil daftar jurusan dari database
$jurusan_query = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
$jurusan_list = [];
while ($row = mysqli_fetch_assoc($jurusan_query)) {
  $jurusan_list[] = $row['nama_jurusan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Mahasiswa</title>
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
    }
    .card:hover {
      box-shadow: 0 0 25px #00ffff70;
    }

    h4 {
      color: #fff;
      text-shadow: 0 0 5px #00ffff, 0 0 10px #ff00ff;
      letter-spacing: 0.5px;
      text-align: center;
      margin-bottom: 25px;
    }

    label {
      font-weight: 500;
      color: #ddd;
    }

    .form-control, .form-select {
      background-color: #1a1a3d;
      border: 1px solid #00ffff60;
      color: #fff;
      border-radius: 10px;
    }

    .form-control:focus, .form-select:focus {
      border-color: #00ffff;
      box-shadow: 0 0 10px #00ffff80;
      background-color: #20204a;
      color: #fff;
    }

    option { color: #000; }

    .btn-primary {
      background: linear-gradient(90deg, #00ffea, #00aaff);
      border: none;
      color: #000;
      font-weight: 600;
      box-shadow: 0 0 10px #00ffea, 0 0 20px #00aaff;
      transition: all 0.3s;
      border-radius: 10px;
    }
    .btn-primary:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px #00ffea, 0 0 30px #00aaff;
    }

    .btn-secondary {
      background: linear-gradient(90deg, #ff0055, #ff0000);
      border: none;
      color: #fff;
      font-weight: 600;
      box-shadow: 0 0 10px #ff0055, 0 0 20px #ff0000;
      border-radius: 10px;
    }
    .btn-secondary:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px #ff0055, 0 0 30px #ff0000;
    }

    .footer {
      text-align: center;
      margin-top: 30px;
      color: #888;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.php">🎓 Data Mahasiswa</a>
    </div>
  </nav>

  <!-- FORM EDIT -->
  <div class="container mt-5">
    <div class="card p-4">
      <h4>✏️ Edit Data Mahasiswa</h4>
      <form action="mahasiswa_action.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Umur</label>
          <input type="number" name="umur" value="<?= $data['umur'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Jurusan</label>
          <select name="jurusan" class="form-select" required>
            <option value="">Pilih Jurusan</option>
            <?php foreach ($jurusan_list as $j): ?>
              <option value="<?= htmlspecialchars($j) ?>" <?= ($data['jurusan'] == $j) ? 'selected' : '' ?>>
                <?= htmlspecialchars($j) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="text-center">
          <button type="submit" name="save" class="btn btn-primary px-4 me-2">💾 Simpan</button>
          <a href="index.php" class="btn btn-secondary px-4">⬅️ Kembali</a>
        </div>
      </form>
    </div>

    <div class="footer">
      © <?= date('Y'); ?> Sistem Data Mahasiswa
    </div>
  </div>
</body>
</html>
