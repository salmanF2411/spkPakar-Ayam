<title>Beranda - SipakarAyam</title>
<?php 
  $htgejala=mysqli_query($conn,"SELECT count(*) as total from gejala");
	$dtgejala=mysqli_fetch_assoc($htgejala); ?>
	<div class='row'>
        <div class='col-lg-3 col-xs-6'>
          <!-- small box -->
          <div class='small-box bg-aqua'>
            <div class='inner'>
              <h3><?php echo $dtgejala["total"]; ?></h3>
              <p>Total Gejala</p>
            </div>
            <div class='icon'>
              <i class='ion ion-thermometer'></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
<?php 
	$htpenyakit=mysqli_query($conn,"SELECT count(*) as total from penyakit");
	  $dtpenyakit=mysqli_fetch_assoc($htpenyakit); ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?php echo $dtpenyakit["total"]; ?></h3>
              <p>Total Penyakit</p>
            </div>
            <div class="icon">
              <i class="ion ion-bug"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
<?php 
	$htpengetahuan=mysqli_query($conn,"SELECT count(*) as total from basis_pengetahuan");
	  $dtpengetahuan=mysqli_fetch_assoc($htpengetahuan); ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo $dtpengetahuan["total"]; ?></h3>
              <p>Total Pengetahuan</p>
            </div>
            <div class="icon">
              <i class="ion ion-erlenmeyer-flask"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
<?php 
	$htadmin=mysqli_query($conn,"SELECT count(*) as total from admin");
	  $dtadmin=mysqli_fetch_assoc($htadmin); ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
             <h3><?php echo $dtadmin["total"]; ?></h3>
              <p>Total Admin Pakar</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
      </div>

<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                  <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                  <li data-target="#carousel-example-generic" data-slide-to="1" class=""></li>
                </ol>
                <div class="carousel-inner">
                  <div class="item active">
                    <img src="aset/banner/banner1.jpeg" alt="SipakarAyam - Sistem Pakar Diagnosa Penyakit Ayam">
                    <div class="carousel-caption">
                    </div>
                  </div>
                  <div class="item">
                    <img src="aset/banner/banner2.jpeg" alt="SipakarAyam - Expert System Diagnosis For Chickens">
                    <div class="carousel-caption">
                    </div>
                  </div>
                </div> 
                <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                  <span class="fa fa-angle-left"></span>
                </a>
                <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                  <span class="fa fa-angle-right"></span>
                </a>
              </div>

              <div class="sp-cta-banner">
                <div>
                  <h3>Deteksi Dini Penyakit Ayam Secara Cepat &amp; Akurat</h3>
                  <p>Gunakan metode Certainty Factor (CF) untuk menganalisis gejala dan memperoleh saran penanganan terbaik.</p>
                </div>
                <?php if (isset($_SESSION['username']) && isset($_SESSION['password'])) { ?>
                  <a href="?module=pengetahuan" class="sp-cta-btn"><i class="fa fa-flask"></i> Kelola Basis Pengetahuan</a>
                <?php } else { ?>
                  <a href="?module=diagnosa" class="sp-cta-btn"><i class="fa fa-search-plus"></i> Mulai Diagnosa Sekarang</a>
                <?php } ?>
              </div>

            <div class="row sp-features-row">
                <div class="col-sm-4 text-center padding wow fadeIn animated" data-wow-duration="1000ms" data-wow-delay="300ms">
                    <div class="single-service">
                        <div class="sp-service-icon">
                            <img src="aset/banner/icon3.png" alt="Aplikasi Responsif">
                        </div>
                        <h2>Aplikasi Responsif</h2>
                        <p>Aplikasi sistem pakar ini dapat menyesuaikan ukuran perangkat anda, jadi walaupun diakses melalui perangkat mobile tetap nyaman digunakan.</p>
                    </div>
                </div>
                <div class="col-sm-4 text-center padding wow fadeIn animated" data-wow-duration="1000ms" data-wow-delay="600ms">
                    <div class="single-service">
                        <div class="sp-service-icon">
                            <img src="aset/banner/icon2.png" alt="Sahabat Peternak">
                        </div>
                        <h2>Sahabat Peternak</h2>
                        <p>Sistem pakar ini terus disesuaikan perhitungan diagnosanya, supaya akurasi terhadap penyakit yang diderita lebih tepat dan menjadi acuan peternak.</p>
                    </div>
                </div>
                <div class="col-sm-4 text-center padding wow fadeIn animated" data-wow-duration="1000ms" data-wow-delay="900ms">
                    <div class="single-service">
                        <div class="sp-service-icon">
                            <img src="aset/banner/icon1.png" alt="Admin Pakar">
                        </div>
                        <h2>Admin Pakar</h2>
                        <p>Terdapat fitur admin pakar untuk mengatur basis pengetahuan dan nilai CF pakar dengan tampilan rapi sehingga memudahkan pengelolaan aplikasi.</p>
                    </div>
                </div>
            </div>
