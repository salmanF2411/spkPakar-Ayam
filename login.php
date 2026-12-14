<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config/koneksi.php";

$user = isset($_POST['username']) ? mysqli_real_escape_string($conn, trim((string) $_POST['username'])) : '';
$passRaw = isset($_POST['password']) ? (string) $_POST['password'] : '';
$pass = md5($passRaw);

$login = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass' LIMIT 1");
$ketemu = $login ? mysqli_num_rows($login) : 0;

if ($ketemu > 0) {
    $r = mysqli_fetch_assoc($login);
    $_SESSION['username'] = $r['username'];
    $_SESSION['password'] = $r['password'];
    $_SESSION['nama_lengkap'] = $r['nama_lengkap'];
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Gagal ! - SipakarAyam</title>
  <link rel="icon" type="image/png" href="gambar/admin/logo-fiks.png">
  <link href="css/font-awesome-4.2.0/font-awesome-4.2.0/css/font-awesome.min.css" rel="stylesheet">
  <link rel="stylesheet" href="animasi/login/ayam.css">
  <link rel="stylesheet" href="aset/cinta.css">
  <link href="css/main.css" rel="stylesheet" type="text/css" media="all"/>
  <link rel="stylesheet" href="aset/bootstrap.css">
</head>
<body>
  <div class="errorpage">
    <center>
      <div class="danger"><i class="fa fa-exclamation-triangle"></i></div><br>
      <h1>LOGIN GAGAL!</h1>
      Username dan Password anda salah.<br><br>
      <input name="submit" id="submitku" type="button" style="padding: 8px 18px; cursor: pointer;" value="ULANGI LAGI" onclick="location.href='index.php?module=formlogin'"><br>
      <p class="message"><a href="./">Kembali ke Beranda</a></p>
    </center>
  </div>
  <div class="chick-wrapper-landing show">
    <div class="wing-back"></div>
    <div class="body">
      <div class="eye-left"></div>
      <div class="eye-right"></div>
    </div>
    <div class="wing-front"></div>
  </div>
  <div class="chick-wrapper-run run"><img class="egg-lay" src="animasi/login/lay_egg.png" alt=""/>
    <div class="legs">
      <div class="leg-l"></div>
      <div class="leg-r"></div>
    </div>
    <div class="wing-back"> </div>
    <div class="sweat-1"></div>
    <div class="sweat-2"></div>
    <div class="sweat-3"></div>
    <div class="body">
      <div class="eye-liner">
        <div class="eye"></div>
      </div>
      <div class="eye-lid"></div>
      <div class="cheek"></div>
    </div>
    <div class="sweat-last"></div>
    <div class="wing-front"></div>
  </div>
  <script src="animasi/login/index.js"></script>
</body>
</html>
