<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('Location: ../../index.php');
    exit();
}
include "../../config/koneksi.php";

$module = $_GET['module'] ?? '';
$act = $_GET['act'] ?? '';

if ($module === 'gejala' && $act === 'hapus') {
  $id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
  mysqli_query($conn, "DELETE FROM gejala WHERE kode_gejala='" . $id . "'");
  header('location:../../index.php?module=' . $module);
  exit();
} elseif ($module === 'gejala' && $act === 'input') {
  $nama_gejala = mysqli_real_escape_string($conn, $_POST['nama_gejala'] ?? '');
  mysqli_query($conn, "INSERT INTO gejala(nama_gejala) VALUES('$nama_gejala')");
  header('location:../../index.php?module=' . $module);
  exit();
} elseif ($module === 'gejala' && $act === 'update') {
  $nama_gejala = mysqli_real_escape_string($conn, $_POST['nama_gejala'] ?? '');
  $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
  mysqli_query($conn, "UPDATE gejala SET nama_gejala = '$nama_gejala' WHERE kode_gejala = '$id'");
  header('location:../../index.php?module=' . $module);
  exit();
}
?>