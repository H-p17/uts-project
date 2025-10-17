<?php
include 'koneksi.php';

// Hapus data mahasiswa
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Pastikan ID valid
    if (!empty($id)) {
        $query = "DELETE FROM mahasiswa WHERE id='$id'";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>alert('Data mahasiswa berhasil dihapus!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ID tidak valid!'); window.history.back();</script>";
    }
}

// Tambah data mahasiswa
elseif (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $umur = trim($_POST['umur']);
    $jurusan = trim($_POST['jurusan']);

    if (!empty($nama) && !empty($umur) && !empty($jurusan)) {
        $query = "INSERT INTO mahasiswa (nama, umur, jurusan) VALUES ('$nama', '$umur', '$jurusan')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>alert('Data mahasiswa berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data mahasiswa!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
    }
}

// Edit (update) data mahasiswa
elseif (isset($_POST['save'])) {
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $umur = trim($_POST['umur']);
    $jurusan = trim($_POST['jurusan']);

    if (!empty($id) && !empty($nama) && !empty($umur) && !empty($jurusan)) {
        $query = "UPDATE mahasiswa SET nama='$nama', umur='$umur', jurusan='$jurusan' WHERE id='$id'";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>alert('Data mahasiswa berhasil diperbarui!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
    }
}

// Jika tidak ada aksi dikenali
else {
    echo "<script>alert('Aksi tidak dikenali!'); window.location='index.php';</script>";
}
?>
