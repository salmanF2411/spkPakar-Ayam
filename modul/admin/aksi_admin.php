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

if ($module === 'admin' && $act === 'hapus') {
  $id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
  mysqli_query($conn, "DELETE FROM admin WHERE username='" . $id . "'");
  header('location:../../index.php?module=' . $module);
  exit();
} elseif ($module === 'admin' && $act === 'input') {
  $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
  $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap'] ?? '');
  $pass = md5($_POST['password'] ?? '');
  mysqli_query($conn, "INSERT INTO admin(username, password, nama_lengkap) VALUES('$username', '$pass', '$nama_lengkap')");
  header('location:../../index.php?module=' . $module);
  exit();
} elseif ($module === 'admin' && $act === 'update') {
  $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
  $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap'] ?? '');
  $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
  mysqli_query($conn, "UPDATE admin SET username = '$username', nama_lengkap = '$nama_lengkap' WHERE username = '$id'");
  header('location:../../index.php?module=' . $module);
  exit();
}
?>