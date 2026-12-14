<?php
$act = isset($_GET['act']) ? $_GET['act'] : '';
switch ($act) {

  default:
    if (isset($_POST['submit'])) {
      $arcolor = array('#ffffff', '#cc66ff', '#019AFF', '#00CBFD', '#00FEFE', '#A4F804', '#FFFC00', '#FDCD01', '#FD9A01', '#FB6700');
      date_default_timezone_set("Asia/Jakarta");
      $inptanggal = date('Y-m-d H:i:s');

      $arbobot = array('0', '1', '0.8', '0.6', '0.4', '-0.2', '-0.4', '-0.6', '-0.8', '-1');
      $argejala = array();

      $kondisiPost = isset($_POST['kondisi']) && is_array($_POST['kondisi']) ? $_POST['kondisi'] : array();
      for ($i = 0; $i < count($kondisiPost); $i++) {
        $arkondisi = explode("_", (string) $kondisiPost[$i]);
        if (count($arkondisi) >= 2 && strlen((string) $kondisiPost[$i]) > 1) {
          $kodeG = (int) $arkondisi[0];
          $kodeK = (int) $arkondisi[1];
          if ($kodeG > 0 && $kodeK > 0) {
            $argejala[$kodeG] = (string) $kodeK;
          }
        }
      }

      if (empty($argejala)) {
        echo "<div class='content'>
          <h2 class='text text-primary'>Hasil Diagnosis</h2><hr>
          <div class='alert alert-danger'>
            <h4><i class='icon fa fa-exclamation-triangle'></i> Belum Ada Gejala Dipilih</h4>
            Silakan pilih minimal satu gejala beserta tingkat keyakinannya terlebih dahulu sebelum memproses diagnosa.
          </div>
          <a href='?module=diagnosa' class='btn bg-olive'><i class='fa fa-arrow-left'></i> Kembali ke Diagnosa</a>
        </div>";
        break;
      }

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

      // -------- perhitungan certainty factor (CF) ---------
      // --------------------- START ------------------------
      $sqlpenyakit = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit");
      $arpenyakit = array();
      if ($sqlpenyakit) {
        while ($rpenyakit = mysqli_fetch_array($sqlpenyakit)) {
          $kodePkt = (int) $rpenyakit['kode_penyakit'];
          $sqlgejala = mysqli_query($conn, "SELECT * FROM basis_pengetahuan WHERE kode_penyakit = $kodePkt");
          $cflama = 0.0;
          if ($sqlgejala) {
            while ($rgejala = mysqli_fetch_array($sqlgejala)) {
              $kodeGjl = (int) $rgejala['kode_gejala'];
              if (isset($argejala[$kodeGjl])) {
                $idxBobot = (int) $argejala[$kodeGjl];
                $bobotUser = isset($arbobot[$idxBobot]) ? (float) $arbobot[$idxBobot] : 0.0;
                $cf = ((float) $rgejala['mb'] - (float) $rgejala['md']) * $bobotUser;
                if (($cf >= 0) && ($cf * $cflama >= 0)) {
                  $cflama = $cflama + ($cf * (1 - $cflama));
                } elseif ($cf * $cflama < 0) {
                  $denom = 1 - min(abs($cflama), abs($cf));
                  $cflama = ($denom != 0) ? (($cflama + $cf) / $denom) : 0.0;
                } elseif (($cf < 0) && ($cf * $cflama >= 0)) {
                  $cflama = $cflama + ($cf * (1 + $cflama));
                }
              }
            }
          }
          if ($cflama > 0) {
            $arpenyakit[$kodePkt] = number_format($cflama, 4);
          }
        }
      }

      arsort($arpenyakit);

      if (empty($arpenyakit)) {
        echo "<div class='content'>
          <h2 class='text text-primary'>Hasil Diagnosis</h2><hr>
          <div class='alert alert-danger'>
            <h4><i class='icon fa fa-info-circle'></i> Penyakit Tidak Teridentifikasi</h4>
            Berdasarkan kombinasi gejala dan tingkat keyakinan yang Anda pilih, belum ditemukan kecocokan penyakit dengan nilai Certainty Factor positif.
          </div>
          <a href='?module=diagnosa' class='btn bg-olive'><i class='fa fa-refresh'></i> Ulangi Diagnosa</a>
        </div>";
        break;
      }

      $inpgejala = serialize($argejala);
      $inppenyakit = serialize($arpenyakit);

      $idpkt1 = array();
      $vlpkt1 = array();
      $np1 = 0;
      foreach ($arpenyakit as $key1 => $value1) {
        $np1++;
        $idpkt1[$np1] = (int) $key1;
        $vlpkt1[$np1] = (string) $value1;
      }

      $escTanggal = mysqli_real_escape_string($conn, $inptanggal);
      $escGejala = mysqli_real_escape_string($conn, $inpgejala);
      $escPenyakit = mysqli_real_escape_string($conn, $inppenyakit);
      $topHasilId = isset($idpkt1[1]) ? (int) $idpkt1[1] : 0;
      $topHasilNilai = isset($vlpkt1[1]) ? mysqli_real_escape_string($conn, $vlpkt1[1]) : '0.0000';

      mysqli_query($conn, "INSERT INTO hasil(
                  tanggal,
                  gejala,
                  penyakit,
                  hasil_id,
                  hasil_nilai
				  ) 
	        VALUES(
                '$escTanggal',
                '$escGejala',
                '$escPenyakit',
                $topHasilId,
                '$topHasilNilai'
				)");
      $id_hasil_baru = mysqli_insert_id($conn);
      // --------------------- END -------------------------

      echo "<div class='content'>
	<h2 class='text text-primary'>Hasil Diagnosis &nbsp;&nbsp;<a id='print' href='cetak_pdf.php?id=" . $id_hasil_baru . "' target='_blank' data-toggle='tooltip' data-placement='right' title='Buka laporan hasil diagnosa dalam format PDF'><i class='fa fa-file-pdf-o'></i> Cetak PDF</a> <a class='sp-btn-unduh-pdf' href='cetak_pdf.php?id=" . $id_hasil_baru . "&download=1' data-toggle='tooltip' data-placement='right' title='Unduh langsung file PDF hasil diagnosa'><i class='fa fa-download'></i> Unduh PDF</a></h2>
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
    } else {
      echo "
	 <h2 class='text text-primary'>Diagnosa Penyakit</h2>  <hr>
	 <div class='alert alert-success alert-dismissible'>
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <h4><i class='icon fa fa-exclamation-triangle'></i>Perhatian !</h4>
                Silahkan memilih gejala sesuai dengan kondisi ayam anda, anda dapat memilih kepastian kondisi ayam dari pasti tidak sampai pasti ya, jika sudah tekan tombol proses (<i class='fa fa-search-plus'></i>)  di bawah untuk melihat hasil.
              </div>
		<form name=text_form method=POST action='index.php?module=diagnosa' >
           <table class='table table-bordered table-striped konsultasi'><tbody class='pilihkondisi'>
           <tr><th>No</th><th>Kode</th><th>Gejala</th><th width='20%'>Pilih Kondisi</th></tr>";

      $sql3 = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");
      $kondisiOpts = array();
      $qKondisiAll = mysqli_query($conn, "SELECT * FROM kondisi ORDER BY id");
      if ($qKondisiAll) {
        while ($rw = mysqli_fetch_array($qKondisiAll)) {
          $kondisiOpts[] = $rw;
        }
      }

      $i = 0;
      if ($sql3) {
        while ($r3 = mysqli_fetch_array($sql3)) {
          $i++;
          echo "<tr><td class=opsi>$i</td>";
          echo "<td class=opsi>G" . str_pad((string) $r3['kode_gejala'], 3, '0', STR_PAD_LEFT) . "</td>";
          echo "<td class=gejala>{$r3['nama_gejala']}</td>";
          echo '<td class="opsi"><select name="kondisi[]" id="sl' . $i . '" class="opsikondisi"><option data-id="0" value="0">Pilih jika sesuai</option>';
          foreach ($kondisiOpts as $rw) {
            echo '<option data-id="' . $rw['id'] . '" value="' . $r3['kode_gejala'] . '_' . $rw['id'] . '">' . $rw['kondisi'] . '</option>';
          }
          echo '</select></td>';
          echo "</tr>";
        }
      }
      echo "
		  <input class='float' type=submit data-toggle='tooltip' data-placement='top' title='Klik disini untuk melihat hasil diagnosa' name=submit value='&#xf00e;' style='font-family:Arial, FontAwesome'>
          </tbody></table></form>";
      ?>
      <script type="text/javascript">
        $(document).ready(function () {
          var arcolor = ['#ffffff', '#cc66ff', '#019AFF', '#00CBFD', '#00FEFE', '#A4F804', '#FFFC00', '#FDCD01', '#FD9A01', '#FB6700'];
          function updateSelectColor($sel) {
            var idx = parseInt($sel.find(':selected').data('id'), 10) || 0;
            $sel.css('background-color', arcolor[idx] || '#ffffff');
          }
          $('select.opsikondisi').each(function () {
            updateSelectColor($(this));
          });
          $('.pilihkondisi').on('change', 'select.opsikondisi', function () {
            updateSelectColor($(this));
          });
        });
      </script>
      <?php
    }
    break;
}
?>
