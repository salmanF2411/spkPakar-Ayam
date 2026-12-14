<?php
$module = isset($_GET['module']) ? $_GET['module'] : '';
?>
<li><a <?php if ($module == "") echo 'class="active"'; ?> href="./"><i class="fa fa-home"></i> <span>Beranda</span></a></li>
  <?php
  if (isset($_SESSION['username']) && isset($_SESSION['password'])) {
      ?>
    <li><a <?php if ($module == "admin") echo 'class="active"'; ?> href="?module=admin"><i class="fa fa-user"></i> <span>Admin</span></a></li>
    <li><a <?php if ($module == "penyakit") echo 'class="active"'; ?> href="?module=penyakit"><i class="fa fa-bug"></i> <span>Penyakit</span></a></li>
    <li><a <?php if ($module == "gejala") echo 'class="active"'; ?> href="?module=gejala"><i class="fa fa-eyedropper"></i> <span>Gejala</span></a></li>
    <li><a <?php if ($module == "pengetahuan") echo 'class="active"'; ?> href="?module=pengetahuan"><i class="fa fa-flask"></i> <span>Pengetahuan</span></a></li>
    <li><a <?php if ($module == "post") echo 'class="active"'; ?> href="?module=post"><i class="fa fa-file-text"></i> <span>Post Keterangan</span></a></li>
    <li><a <?php if ($module == "password") echo 'class="active"'; ?> href="?module=password"><i class="fa fa-edit"></i> <span>Ubah Password</span></a></li>
      <?php
  }else {
      ?>
    <li><a <?php if ($module == "diagnosa") echo 'class="active"'; ?> href="?module=diagnosa"><i class="fa fa-search-plus"></i> <span>Diagnosa</span></a></li>
    <li><a <?php if ($module == "riwayat") echo 'class="active"'; ?> href="?module=riwayat"><i class="fa fa-clock-o"></i> <span>Riwayat</span></a></li>
    <li><a <?php if ($module == "keterangan") echo 'class="active"'; ?> href="?module=keterangan"><i class="fa fa-commenting-o"></i> <span>Keterangan</span></a></li>
      <?php
  }
  ?>
<li><a <?php if ($module == "tentang") echo 'class="active"'; ?> href="?module=tentang"><i class="fa fa-info-circle"></i> <span>Tentang</span></a></li>