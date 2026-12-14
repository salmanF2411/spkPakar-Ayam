<?php include_once "config/fungsi_gambar.php"; ?>
<h2 class='text text-primary'>Keterangan Penyakit Ayam</h2>
<hr>
<div class="row">

  <?php
  $hasil = mysqli_query($conn,"SELECT * FROM post ORDER BY kode_post");
  $idx = 0;
  while ($r = mysqli_fetch_array($hasil)) {
      $idx++;
      ?>

      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" data-aos="fade-right">
        <div class="sp-disease-card text-center">
          <div class="sp-disease-img-wrap">
            <img src="<?php echo 'gambar/' . rawurlencode($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['nama_post'], ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <h3 class="bg-keterangan"><?php echo $r['nama_post']; ?></h3>
          <div class="sp-disease-actions">
            <a class="btn bg-maroon btn-flat margin" href="#" data-toggle="modal" data-target="#modal<?php echo $r['kode_post']; ?>"><i class="fa fa-puzzle-piece" aria-hidden="true"></i> Detail</a>
            <a class="btn bg-olive btn-flat margin" href="#" data-toggle="modal" data-target="#modaltindakan<?php echo $r['kode_post']; ?>"><i class="fa fa-quote-right" aria-hidden="true"></i> Saran</a>
          </div>
        </div>
      </div>

      <?php if ($idx % 3 == 0) { ?>
        <div class="clearfix visible-md-block visible-lg-block"></div>
      <?php } ?>
      <?php if ($idx % 2 == 0) { ?>
        <div class="clearfix visible-sm-block"></div>
      <?php } ?>

      <!-- Modal Detail -->
      <div class="modal fade" id="modal<?php echo $r['kode_post'];?>" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header detail-ket">
              <button type="button" class="close" data-dismiss="modal" style="opacity: .99;color: #fff;">&times;</button>
              <h4 class="modal-title text text-ket"><i class="fa fa-puzzle-piece" aria-hidden="true"></i> Detail Untuk <?php echo $r['nama_post']; ?></h4>
            </div>
            <div class="modal-body" style="text-align: justify;text-justify: inter-word;">
              <?php echo sp_fix_post_images($r['det_post']); ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>

        </div>
      </div>
      
      <!-- Modal Saran -->
      <div class="modal fade" id="modaltindakan<?php echo $r['kode_post'];?>" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header saran-ket">
              <button type="button" class="close" data-dismiss="modal" style="opacity: .99;color: #fff;">&times;</button>
              <h4 class="modal-title text text-ket"><i class="fa fa-quote-right" aria-hidden="true"></i> Saran Untuk <?php echo $r['nama_post']; ?></h4>
            </div>
            <div class="modal-body" style="text-align: justify;text-justify: inter-word;">
              <?php echo sp_fix_post_images($r['srn_post']); ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>

        </div>
      </div>

  <?php } ?>

</div>
