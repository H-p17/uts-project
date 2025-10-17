<?php
$koneksi = mysqli_connect("localhost", "root", "", "project_uts");

// Cek koneksi
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
