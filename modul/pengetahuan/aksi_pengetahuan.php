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

if ($module === 'pengetahuan' && $act === 'hapus') {
  $id = (int) ($_GET['id'] ?? 0);
  mysqli_query($conn, "DELETE FROM basis_pengetahuan WHERE kode_pengetahuan = $id");
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
} elseif ($module === 'pengetahuan' && $act === 'input') {
  $kode_penyakit = (int) ($_POST['kode_penyakit'] ?? 0);
  $kode_gejala = (int) ($_POST['kode_gejala'] ?? 0);
  $mb = (float) str_replace(',', '.', (string) ($_POST['mb'] ?? '0'));
  $md = (float) str_replace(',', '.', (string) ($_POST['md'] ?? '0'));
  mysqli_query($conn, "INSERT INTO basis_pengetahuan(kode_penyakit, kode_gejala, mb, md) VALUES($kode_penyakit, $kode_gejala, $mb, $md)");
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
} elseif ($module === 'pengetahuan' && $act === 'update') {
  $kode_penyakit = (int) ($_POST['kode_penyakit'] ?? 0);
  $kode_gejala = (int) ($_POST['kode_gejala'] ?? 0);
  $mb = (float) str_replace(',', '.', (string) ($_POST['mb'] ?? '0'));
  $md = (float) str_replace(',', '.', (string) ($_POST['md'] ?? '0'));
  $id = (int) ($_POST['id'] ?? 0);
  mysqli_query($conn, "UPDATE basis_pengetahuan SET kode_penyakit = $kode_penyakit, kode_gejala = $kode_gejala, mb = $mb, md = $md WHERE kode_pengetahuan = $id");
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
}
?>
