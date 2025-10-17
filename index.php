<?php
include 'koneksi.php';

// Query langsung dari tabel mahasiswa (tanpa join karena kolom jurusan sudah teks)
$result = mysqli_query($koneksi, "SELECT id, nama, umur, jurusan FROM mahasiswa");

// Cek kalau query gagal
if (!$result) {
  die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Mahasiswa</title>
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

    .table {
      color: #fff;
      border-radius: 10px;
      overflow: hidden;
      background: #151533;
      border: 1px solid #00ffff40;
      box-shadow: 0 0 8px #00ffff25;
    }

    .table thead {
      background: #0d0d24;
      color: #00ffff;
      font-weight: 600;
      border-bottom: 2px solid #00ffff50;
    }

    .table-striped > tbody > tr:nth-of-type(odd) {
      background: #1a1a3a;
    }
    .table-striped > tbody > tr:nth-of-type(even) {
      background: #1f1f45;
    }
    .table-striped > tbody > tr:hover {
      background: #00ffff22;
      transition: 0.3s;
      box-shadow: 0 0 10px #00ffff40 inset;
    }

    .btn-custom {
      font-weight: 600;
      border: none;
      transition: all 0.3s;
      box-shadow: 0 0 10px #00ffea, 0 0 20px #00aaff;
      color: #000;
    }

    .btn-success {
      background: linear-gradient(90deg, #00ffea, #00aaff);
    }
    .btn-success:hover {
      transform: scale(1.1);
      box-shadow: 0 0 20px #00ffea, 0 0 30px #00aaff;
    }

    .btn-warning {
      background: linear-gradient(90deg, #ffdd00, #ff7300);
      color: #000;
      box-shadow: 0 0 10px #ffdd00, 0 0 20px #ff7300;
    }
    .btn-warning:hover {
      transform: scale(1.1);
      box-shadow: 0 0 20px #ffdd00, 0 0 30px #ff7300;
    }

    .btn-danger {
      background: linear-gradient(90deg, #ff0055, #ff0000);
      color: #fff;
      box-shadow: 0 0 10px #ff0055, 0 0 20px #ff0000;
    }
    .btn-danger:hover {
      transform: scale(1.1);
      box-shadow: 0 0 20px #ff0055, 0 0 30px #ff0000;
    }

    h4 {
      color: #fff;
      text-shadow: 0 0 5px #00ffff, 0 0 10px #ff00ff;
      letter-spacing: 0.5px;
    }

    .footer {
      text-align: center;
      margin-top: 30px;
      color: #888;
      font-size: 14px;
    }

    /* ✅ Tambahan spacing & perataan tombol */
    .action-buttons {
      display: flex;
      gap: 12px;
    }

    @media (max-width: 576px) {
      .action-buttons {
        flex-direction: column;
        width: 100%;
      }
      .action-buttons a {
        width: 100%;
      }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">🎓 Data Mahasiswa</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
      <h4 class="m-0">📋 Daftar Mahasiswa</h4>
      <div class="action-buttons mt-3 mt-md-0">
        <a href="mahasiswa_tambah.php" class="btn btn-success btn-custom">+ Tambah Mahasiswa</a>
        <a href="jurusan_tambah.php" class="btn btn-success btn-custom">+ Tambah Jurusan</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead>
          <tr>
            <th width="50">No</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jurusan</th>
            <th width="160">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if (mysqli_num_rows($result) > 0) {
            $no = 1;
            while ($data = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$no}</td>
                      <td>{$data['nama']}</td>
                      <td>{$data['umur']}</td>
                      <td>{$data['jurusan']}</td>
                      <td>
                        <a href='mahasiswa_edit.php?id={$data['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='mahasiswa_action.php?delete={$data['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus?');\">Hapus</a>
                      </td>
                    </tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data mahasiswa</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="footer">
    © <?= date('Y'); ?> Sistem Data Mahasiswa
  </div>
</div>
</body>
</html>
