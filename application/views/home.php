<!DOCTYPE html>
<!-- Template by Quackit.com -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>Solusi Pinjaman</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url();?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom CSS: You can use this stylesheet to override any Bootstrap styles and/or apply your own styles -->
    <link href="<?php echo base_url();?>assets/css/custom.css" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->


    <style>

      body{
        padding: 0;
      }

        .navbar-sky {
            background-color:rgb(253, 253, 253); /* biru langit */
          }
          .navbar-sky .nav-link,
          .navbar-sky .navbar-brand {
            color: #fff;
          }
          .navbar-sky .nav-link:hover,
          .navbar-sky .navbar-brand:hover {
            color:rgb(48, 121, 194);
            opacity: 0.8;
          }


          .nav-item .nav-link{
          font-size: 16px;  
          color:rgb(116, 119, 126);
        }

        .nav-item a{
          font-size: 16px;  
          color:rgb(77, 119, 197);
        }

        .nav-item .nav-link.active{
          color:rgb(24, 68, 112);
        }
          
      .jumbotron{
        padding-top: 0;
        padding-bottom: 5px;
        margin-top: 0;
      }

      .footer-blurb{
        background-color: #f5faff;
      }

      .footer-blurb-item p{
        font-size: 16px;
        color: #666;
      }

      ol li{
        margin-bottom: 10px;
        font-size: 16px;
        color: #666;
      }

      .navbar-custom {
        background-color: #003366;
        border-color: #003366;
      }
      .navbar-custom li a{
        font-size: 16px;
        color:#ccd7eb;
      
      }

      .title-info{
        color: #003366;
        font-weight: bold;
      }
      
      .btn-wa{
        background-color: #2bdd66ff;
        color: #FFF;
        padding: 15px 20px;
        border-radius: 10px;
        text-decoration: none;
      }
        .btn-wa:hover{
        background-color: #2bdd66ff;
         text-decoration: none;
           color: #daeedfff;

      }
    </style>
</head>

<body>

 
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-sky">
    <div class="container">
      <a class="navbar-brand fw-bold text-info" href="#">
        <img src="<?php echo base_url();?>assets/images/logo.png" alt="" width="150">
      </a>
      <!-- Toggle button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="#">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Tentang Kami</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Kontak</a>
          </li>
          <!-- Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              Lainnya
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">FAQ</a></li>
              <li><a class="dropdown-item" href="#">Testimoni</a></li>
              <li><a class="dropdown-item" href="#">Blog</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>



	<div class="jumbotron feature">
		<div class="container">
      <img src="<?php echo base_url();?>assets/images/banner-generator.png" alt="" width="100%" height="550">
			<!-- <h1>Dramatically Engage</h1>
			<p>Objectively innovate empowered manufactured products whereas parallel platforms.</p>
			<p><a class="btn btn-primary" href="#">Engage Now</a></p> -->
		</div>
	</div>

  <div class="footer-blurb">
    <!-- Content -->
    <div class="container mb-3">

        <!-- Page Intro -->
        <div class="row page-intro">
            <div class="col-lg-4">
                <div class="card text-start shadow border-0 rounded-3 p-2">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-4">
                        <img src="<?php echo base_url();?>assets/images/fast.jpeg" alt="" width="100">
                      </div>
                      <div class="col-8">
                          <h3 class="card-title title-info">PROSES CEPAT</h3>
                          <p class="card-text fs-4">Jangan Khawatir Kita hanya Membutuhkan Proses 2 -3 Hari.</p>
                      </div>
                    </div>
                    
                  </div>
                </div>
            </div>  
                
            <div class="col-lg-4">
            <div class="card text-start shadow border-0 rounded-3  p-2">
                  <div class="card-body">

                  <div class="row">
                      <div class="col-4">
                        <img src="<?php echo base_url();?>assets/images/no_fee.png" alt="" width="70">
                      </div>
                      <div class="col-8">
                      <h3 class="card-title title-info">TIDAK ADA POTONGAN</h3>
                      <p class="card-text fs-4">Tenang Tidak Akan Ada Potongan Dari Pencairan.</p>
                      </div>
                    </div>

                  
                
                  </div>
                </div>
            </div>  

            <div class="col-lg-4">

                <div class="card text-start shadow border-0 rounded-3 p-2">
                      <div class="card-body">
                        <div class="row">
                          <div class="col-4">
                            <img src="<?php echo base_url();?>assets/images/network.png" alt=""  width="70">
                          </div>
                          <div class="col-8">
                          <h3 class="card-title title-info">JARINGAN LUAS</h3>
                          <p class="card-text fs-4">Lebih Dari 200 Cabang Di Seluruh Indonesia.</p>
                          </div>
                        </div>
                        
                      </div>
                    </div>
                    
                    </div>
      
        </div>
      </div>
  </div>
        <!-- /.row -->
        <div class="container mb-3">
        <!-- Feature Row -->
        <div class="row">
            <div class="col-md-6 p-4 fs-2  text-dark">
                <?php echo $about[0]->deskripsi;?>
              </div>

              <div class="col-md-6 p-4 fs-2 text-dark">
               <h2>Hubungi Kami</h2><br>

                  Email: <?php echo $contact[0]->email;?> <br>
                  Tlp / WA: <?php echo $contact[0]->no_hp;?>


            <br>
            <br>
                  <a href="https://wa.me/<?php echo $contact[0]->no_hp;?>" class="btn-wa" target="_blank">
                     <img src="<?php echo base_url();?>assets/images/wa-icon.png" alt="" width="30"> Whatsapp Sekarang</a>
              </div>
            
        </div>
        <!-- /.row -->


    </div>
    <!-- /.container -->

    <br><br>
	
	<footer>
		<div class="footer-blurb">
			<div class="container">
				<div class="row">
          
        <div class="col-md-12">
         <h1>Syarat Pengajuan</h1>

        </div>


           <?php 
                $no = 1;
                foreach($syarat as $s) {
            ?>
            	<div class="col-sm-4 footer-blurb-item">
					
						<h3><?php echo $s->syarat; ?></h3>

           
              <div style="text-align: left;" class="fs-4">
                 <?php echo $s->deskripsi; ?>

              </div>
					
					</div>
            <?php } ?>   

            
				


				</div>
				<!-- /.row -->	
			</div>
        </div>
        
        <div class="small-print">
        	<div class="container">
        		<p><a href="#">Terms &amp; Conditions</a> | <a href="#">Privacy Policy</a> | <a href="#">Contact</a></p>
        		<p>Copyright &copy; Example.com 2015 </p>
        	</div>
        </div>
	</footer>

	
    <!-- jQuery -->
    <script src="<?php echo base_url();?>assets/js/jquery-1.11.3.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
	
	<!-- IE10 viewport bug workaround -->
	<script src="<?php echo base_url();?>assets/js/ie10-viewport-bug-workaround.js"></script>
	
	<!-- Placeholder Images -->
	<script src="<?php echo base_url();?>assets/js/holder.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	
</body>

</html>
