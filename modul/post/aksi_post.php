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

if ($module == 'post' && $act == 'hapus') {
    $id = (int) ($_GET['id'] ?? 0);
    mysqli_query($conn, "DELETE FROM post WHERE kode_post = $id");
    header('Location: ../../index.php?module=' . urlencode($module));
    exit();
} elseif ($module == 'post' && $act == 'input') {
    $nama_post = mysqli_real_escape_string($conn, $_POST['nama_post'] ?? '');
    $det_post = mysqli_real_escape_string($conn, $_POST['det_post'] ?? '');
    $srn_post = mysqli_real_escape_string($conn, $_POST['srn_post'] ?? '');
    $rawName = isset($_FILES['gambar']['name']) ? basename((string) $_FILES['gambar']['name']) : '';
    $fileName = mysqli_real_escape_string($conn, $rawName);
    if ($rawName !== '' && !empty($_FILES['gambar']['tmp_name'])) {
      move_uploaded_file($_FILES['gambar']['tmp_name'], "../../gambar/" . $rawName);
    }
    mysqli_query($conn, "INSERT INTO post(nama_post, det_post, srn_post, gambar) VALUES('$nama_post', '$det_post', '$srn_post', '$fileName')");
    header("Location: ../../index.php?module=" . urlencode($module));
    exit();
} elseif ($module == 'post' && $act == 'update') {
    $nama_post = mysqli_real_escape_string($conn, $_POST['nama_post'] ?? '');
    $det_post = mysqli_real_escape_string($conn, $_POST['det_post'] ?? '');
    $srn_post = mysqli_real_escape_string($conn, $_POST['srn_post'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $rawName = isset($_FILES['gambar']['name']) ? basename((string) $_FILES['gambar']['name']) : '';
    $fileName = mysqli_real_escape_string($conn, $rawName);
    if ($rawName !== '' && !empty($_FILES['gambar']['tmp_name'])) {
      move_uploaded_file($_FILES['gambar']['tmp_name'], "../../gambar/" . $rawName);
      mysqli_query($conn, "UPDATE post SET nama_post = '$nama_post', det_post = '$det_post', srn_post = '$srn_post', gambar = '$fileName' WHERE kode_post = $id");
    } else {
      mysqli_query($conn, "UPDATE post SET nama_post = '$nama_post', det_post = '$det_post', srn_post = '$srn_post' WHERE kode_post = $id");
    }
    header('Location: ../../index.php?module=' . urlencode($module));
    exit();
}
?>
