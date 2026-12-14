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

if ($module == 'penyakit' && $act == 'hapus') {
  $id = (int) ($_GET['id'] ?? 0);
  mysqli_query($conn, "DELETE FROM penyakit WHERE kode_penyakit = $id");
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
} elseif ($module == 'penyakit' && $act == 'input') {
  $nama_penyakit = mysqli_real_escape_string($conn, $_POST['nama_penyakit'] ?? '');
  $det_penyakit = mysqli_real_escape_string($conn, $_POST['det_penyakit'] ?? '');
  $srn_penyakit = mysqli_real_escape_string($conn, $_POST['srn_penyakit'] ?? '');
  $rawName = isset($_FILES['gambar']['name']) ? basename((string) $_FILES['gambar']['name']) : '';
  $fileName = mysqli_real_escape_string($conn, $rawName);
  if ($rawName !== '' && !empty($_FILES['gambar']['tmp_name'])) {
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../../gambar/penyakit/" . $rawName);
  }
  mysqli_query($conn, "INSERT INTO penyakit(nama_penyakit, det_penyakit, srn_penyakit, gambar) VALUES('$nama_penyakit', '$det_penyakit', '$srn_penyakit', '$fileName')");
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
} elseif ($module == 'penyakit' && $act == 'update') {
  $nama_penyakit = mysqli_real_escape_string($conn, $_POST['nama_penyakit'] ?? '');
  $det_penyakit = mysqli_real_escape_string($conn, $_POST['det_penyakit'] ?? '');
  $srn_penyakit = mysqli_real_escape_string($conn, $_POST['srn_penyakit'] ?? '');
  $id = (int) ($_POST['id'] ?? 0);
  $rawName = isset($_FILES['gambar']['name']) ? basename((string) $_FILES['gambar']['name']) : '';
  $fileName = mysqli_real_escape_string($conn, $rawName);
  if ($rawName !== '' && !empty($_FILES['gambar']['tmp_name'])) {
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../../gambar/penyakit/" . $rawName);
    mysqli_query($conn, "UPDATE penyakit SET nama_penyakit = '$nama_penyakit', det_penyakit = '$det_penyakit', srn_penyakit = '$srn_penyakit', gambar = '$fileName' WHERE kode_penyakit = $id");
  } else {
    mysqli_query($conn, "UPDATE penyakit SET nama_penyakit = '$nama_penyakit', det_penyakit = '$det_penyakit', srn_penyakit = '$srn_penyakit' WHERE kode_penyakit = $id");
  }
  header('Location: ../../index.php?module=' . urlencode($module));
  exit();
}
?>
