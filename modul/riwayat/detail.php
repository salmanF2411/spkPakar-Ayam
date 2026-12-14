<title>Detail Riwayat - SipakarAyam</title>
<?php
$idHasilPdf = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($idHasilPdf > 0) {
  $arcolor = array('#ffffff', '#cc66ff', '#019AFF', '#00CBFD', '#00FEFE', '#A4F804', '#FFFC00', '#FDCD01', '#FD9A01', '#FB6700');
  date_default_timezone_set("Asia/Jakarta");

  $arkondisitext = array();
  $sqlkondisi = mysqli_query($conn, "SELECT * FROM kondisi ORDER BY id+0");
  if ($sqlkondisi) {
    while ($rkondisi = mysqli_fetch_array($sqlkondisi)) {
      $arkondisitext[$rkondisi['id']] = $rkondisi['kondisi'];
    }
  }

  $arpkt = array();
  $ardpkt = array();
  $arspkt = array();
  $argpkt = array();
  $sqlpkt = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit+0");
  if ($sqlpkt) {
    while ($rpkt = mysqli_fetch_array($sqlpkt)) {
      $arpkt[$rpkt['kode_penyakit']] = $rpkt['nama_penyakit'];
      $ardpkt[$rpkt['kode_penyakit']] = $rpkt['det_penyakit'];
      $arspkt[$rpkt['kode_penyakit']] = $rpkt['srn_penyakit'];
      $argpkt[$rpkt['kode_penyakit']] = $rpkt['gambar'];
    }
  }

  $arpenyakit = array();
  $argejala = array();
  $sqlhasil = mysqli_query($conn, "SELECT * FROM hasil WHERE id_hasil = $idHasilPdf LIMIT 1");
  $found = false;
  if ($sqlhasil && ($rhasil = mysqli_fetch_array($sqlhasil))) {
    $found = true;
    $unP = @unserialize($rhasil['penyakit']);
    $unG = @unserialize($rhasil['gejala']);
    if (is_array($unP)) $arpenyakit = $unP;
    if (is_array($unG)) $argejala = $unG;
  }

  if (!$found || empty($arpenyakit)) {
    echo "<div class='content'><div class='alert alert-danger'><h4><i class='icon fa fa-ban'></i> Data Tidak Ditemukan</h4>Data detail riwayat diagnosa tidak tersedia.</div><a href='?module=riwayat' class='btn bg-olive'><i class='fa fa-arrow-left'></i> Kembali ke Riwayat</a></div>";
  } else {
    echo "<div class='content'>
    <h2 class='text text-primary'>Hasil Diagnosis &nbsp;&nbsp;<a id='print' href='cetak_pdf.php?id=" . $idHasilPdf . "' target='_blank' data-toggle='tooltip' data-placement='right' title='Buka laporan hasil diagnosa dalam format PDF'><i class='fa fa-file-pdf-o'></i> Cetak PDF</a> <a class='sp-btn-unduh-pdf' href='cetak_pdf.php?id=" . $idHasilPdf . "&download=1' data-toggle='tooltip' data-placement='right' title='Unduh langsung file PDF hasil diagnosa'><i class='fa fa-download'></i> Unduh PDF</a></h2>
        <hr><table class='table table-bordered table-striped diagnosa'> 
            <tr><th width=8%>No</th>
            <th width=10%>Kode</th>
            <th>Gejala yang dialami (keluhan)</th>
            <th width=20%>Pilihan</th>
            </tr>";
    $ig = 0;
    foreach ($argejala as $key => $value) {
      $kondisi = (int) $value;
      $ig++;
      $kodeG = (int) $key;
      $sql4 = mysqli_query($conn, "SELECT * FROM gejala WHERE kode_gejala = $kodeG");
      $r4 = $sql4 ? mysqli_fetch_array($sql4) : null;
      $kodeStr = 'G' . str_pad((string) ($r4['kode_gejala'] ?? $kodeG), 3, '0', STR_PAD_LEFT);
      $namaGejala = $r4['nama_gejala'] ?? '';
      $warnaKondisi = $arcolor[$kondisi] ?? '#ffffff';
      $teksKondisi = $arkondisitext[$kondisi] ?? '-';
      echo '<tr><td>' . $ig . '</td>';
      echo '<td>' . $kodeStr . '</td>';
      echo '<td><span class="hasil text text-primary">' . $namaGejala . "</span></td>";
      echo '<td><span class="kondisipilih" style="color:' . $warnaKondisi . '">' . $teksKondisi . "</span></td></tr>";
    }
    $idpkt = array();
    $nmpkt = array();
    $vlpkt = array();
    $np = 0;
    foreach ($arpenyakit as $key => $value) {
      $np++;
      $idpkt[$np] = $key;
      $nmpkt[$np] = $arpkt[$key] ?? '';
      $vlpkt[$np] = $value;
    }
    if (!empty($argpkt[$idpkt[1]])) {
      $gambar = 'gambar/penyakit/' . rawurlencode($argpkt[$idpkt[1]]);
    } else {
      $gambar = 'gambar/noimage.png';
    }
    echo "</table><div class='well well-small'><img class='card-img-top img-bordered-sm' style='float:right; margin-left:15px;' src='" . $gambar . "' height=200><h3>Hasil Diagnosa</h3>";
    echo "<div class='callout callout-default'>Jenis penyakit yang diderita adalah <b><h3 class='text text-success'>" . $nmpkt[1] . "</b> / " . round((float) $vlpkt[1] * 100, 2) . " % (" . $vlpkt[1] . ")<br></h3>";
    echo "</div></div><div class='box box-info box-solid'><div class='box-header with-border'><h3 class='box-title'>Detail</h3></div><div class='box-body'><h4>";
    echo $ardpkt[$idpkt[1]] ?? '-';
    echo "</h4></div></div>
            <div class='box box-warning box-solid'><div class='box-header with-border'><h3 class='box-title'>Saran</h3></div><div class='box-body'><h4>";
    echo nl2br($arspkt[$idpkt[1]] ?? '-');
    echo "</h4></div></div>
            <div class='box box-danger box-solid'><div class='box-header with-border'><h3 class='box-title'>Kemungkinan lain:</h3></div><div class='box-body'>";
    if (count($idpkt) >= 2) {
      for ($ipl = 2; $ipl <= count($idpkt); $ipl++) {
        echo "<h4><i class='fa fa-caret-square-o-right'></i> " . $nmpkt[$ipl] . " / " . round((float) $vlpkt[$ipl] * 100, 2) . " % (" . $vlpkt[$ipl] . ")</h4>";
      }
    } else {
      echo "<h4>Tidak ada kemungkinan penyakit lain yang terdeteksi.</h4>";
    }
    echo "</div></div>
        </div>";
  }
} else {
  echo "<div class='content'><div class='alert alert-danger'>ID riwayat diagnosa tidak valid.</div></div>";
}
?>
