<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('location:index.php');
    exit();
}
?>
<script type="text/javascript">
function Blank_TextField_Validator()
{
if (text_form.nama_gejala.value == "")
{
   alert("Nama Gejala tidak boleh kosong !");
   text_form.nama_gejala.focus();
   return (false);
}
return (true);
}
function Blank_TextField_Validator_Cari()
{
if (text_form.keyword.value == "")
{
   alert("Isi dulu keyword pencarian !");
   text_form.keyword.focus();
   return (false);
}
return (true);
}
</script>
<?php
include "config/fungsi_alert.php";
$aksi="modul/gejala/aksi_gejala.php";
$act = isset($_GET['act']) ? $_GET['act'] : '';
$keyword = isset($_POST['keyword']) ? trim((string) $_POST['keyword']) : '';
$go = isset($_POST['Go']);
switch ($act) {
  default:
    $offset = isset($_GET['offset']) ? max(0, (int) $_GET['offset']) : 0;
    $limit = 15;
    $tampil = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");
    echo "<form method='POST' action='?module=gejala' name='text_form' onsubmit='return Blank_TextField_Validator_Cari()'>
          <br><br><table class='table table-bordered'>
          <tr><td><input class='btn bg-olive margin' type='button' name='tambah' value='Tambah Gejala' onclick=\"window.location.href='?module=gejala&act=tambahgejala';\"><input type='text' name='keyword' style='margin-left: 10px;' placeholder='Ketik dan tekan cari...' class='form-control' value='" . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . "' /> <input class='btn bg-olive margin' type='submit' value='   Cari   ' name='Go'></td> </tr>
          </table></form>";
    $baris = mysqli_num_rows($tampil);
    if ($go) {
      $kw = mysqli_real_escape_string($conn, $keyword);
      $numrows = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gejala WHERE nama_gejala LIKE '%" . $kw . "%'"));
      if ($numrows > 0) {
        echo "<div class='alert alert-success alert-dismissible'>
                <h4><i class='icon fa fa-check'></i> Sukses!</h4>
                Gejala yang anda cari di temukan.
              </div>";
        echo " <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Gejala</th>
              <th width='21%'>Aksi</th>
            </tr>
          </thead>
          <tbody>";
        $hasil = mysqli_query($conn, "SELECT * FROM gejala WHERE nama_gejala LIKE '%" . $kw . "%' " );
        $no = 1;
        $counter = 1;
        while ($r = mysqli_fetch_array($hasil)) {
          $warna = ($counter % 2 == 0) ? 'dark' : 'light';
          echo "<tr class='" . $warna . "'>
             <td align=center>$no</td>
             <td>" . $r['nama_gejala'] . "</td>
             <td align=center><a type='button' class='btn btn-success margin' href='?module=gejala&act=editgejala&id=" . $r['kode_gejala'] . "'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah </a> &nbsp;
              <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=gejala&act=hapus&id=" . $r['kode_gejala'] . "','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
             </td></tr>";
          $no++;
          $counter++;
        }
        echo "</tbody></table>";
      } else {
        echo "<div class='alert alert-danger alert-dismissible'>
                <h4><i class='icon fa fa-ban'></i> Gagal!</h4>
                Maaf, Gejala yang anda cari tidak ditemukan , silahkan inputkan dengan benar dan cari kembali.
              </div>";
      }
    } else {
      if ($baris > 0) {
        echo " <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Gejala</th>
              <th width='21%'>Aksi</th>
            </tr>
          </thead>
          <tbody>
          ";
        $hasil = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala LIMIT " . $offset . "," . $limit);
        $no = 1 + $offset;
        $counter = 1;
        while ($r = mysqli_fetch_array($hasil)) {
          $warna = ($counter % 2 == 0) ? 'dark' : 'light';
          echo "<tr class='" . $warna . "'>
             <td align=center>$no</td>
             <td>" . $r['nama_gejala'] . "</td>
             <td align=center>
             <a type='button' class='btn btn-success margin' href='?module=gejala&act=editgejala&id=" . $r['kode_gejala'] . "'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah </a> &nbsp;
              <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=gejala&act=hapus&id=" . $r['kode_gejala'] . "','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
             </td></tr>";
          $no++;
          $counter++;
        }
        echo "</tbody></table>";
        echo "<div class=paging>";
        if ($offset != 0) {
          $prevoffset = max(0, $offset - $limit);
          echo "<span class=prevnext> <a href=index.php?module=gejala&offset=$prevoffset>Back</a></span>";
        } else {
          echo "<span class=disabled>Back</span>";
        }
        $halaman = intval($baris / $limit);
        if ($baris % $limit) {
          $halaman++;
        }
        for ($i = 1; $i <= $halaman; $i++) {
          $newoffset = $limit * ($i - 1);
          if ($offset != $newoffset) {
            echo "<a href=index.php?module=gejala&offset=$newoffset>$i</a>";
          } else {
            echo "<span class=current>" . $i . "</span>";
          }
        }
        if (!(($offset / $limit) + 1 == $halaman) && $halaman != 1) {
          $newoffset = $offset + $limit;
          echo "<span class=prevnext><a href=index.php?module=gejala&offset=$newoffset>Next</a>";
        } else {
          echo "<span class=disabled>Next</span>";
        }
        echo "</div>";
      } else {
        echo "<br><b>Data Kosong !</b>";
      }
    }
    break;
  case "tambahgejala":
    echo "<form name=text_form method=POST action='$aksi?module=gejala&act=input' onsubmit='return Blank_TextField_Validator()'>
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Gejala</td><td><input type=text autocomplete='off' placeholder='Masukkan gejala baru...' class='form-control' name='nama_gejala' size=30></td></tr>
		  <tr><td></td><td><input class='btn btn-success' type=submit name=submit value='Simpan' >
		  <input class='btn btn-danger' type=button name=batal value='Batal' onclick=\"window.location.href='?module=gejala';\"></td></tr>
          </table></form>";
     break;
    
  case "editgejala":
    $idEsc = (int) ($_GET['id'] ?? 0);
    $edit=mysqli_query($conn,"SELECT * FROM gejala WHERE kode_gejala=$idEsc");
    $r=mysqli_fetch_array($edit);
	
    $gId = (int) ($r['kode_gejala'] ?? 0);
    $gNama = htmlspecialchars((string) ($r['nama_gejala'] ?? ''), ENT_QUOTES, 'UTF-8');
    echo "<form name=text_form method=POST action='$aksi?module=gejala&act=update' onsubmit='return Blank_TextField_Validator()'>
          <input type=hidden name=id value='$gId'>
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Gejala</td><td><input autocomplete='off' type=text class='form-control' name='nama_gejala' size=30 value=\"$gNama\"></td></tr>
          <tr><td></td><td><input class='btn btn-success' type=submit name=submit value='Simpan' >
		  <input class='btn btn-danger' type=button value='Batal' onclick=\"window.location.href='?module=gejala';\"></td></tr>
          </table></form>";
    break;  
}
?>
<?php ?>
