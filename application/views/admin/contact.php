<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/mt_header');?>
    <link href="<?php echo base_url();?>assets/css/quill.core.css" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url();?>assets/css/quill.snow.css" rel="stylesheet" type="text/css" />

</head>
<body>

<?php $this->load->view('admin/mt_navbar');?>

  <div class="wrapper">
    <!-- Sidebar -->
   
    <?php $this->load->view('admin/mt_sidebar');?>
    <!-- Content -->
    <div class="content">
      <h2>Contact</h2>
    
      <?php
        $message = $this->session->flashdata('message');
      ?>

            <div class="container-fluid">
                <div class="row">
                    <div class="card border-0 shadow-sm rounded"> 
                         <div class="col-4 p-4">
                              <?php
                                if($message != ''){
                                  echo '  <div class="alert alert-success">'.$message.'</div>';
                                }
                              ?>


                            <form method="post" action="<?php echo base_url();?>admin/contact/update/<?php echo $contact[0]->id;?>">
                               
                                    <div class="mb-3">
                                        <label for="syarat" class="form-label">No Tlp</label>
                                        <input type="text" name="no_tlp" class="form-control" value="<?php echo $contact[0]->no_tlp;?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="syarat" class="form-label">No HP / WA</label>
                                        <input type="text" name="no_hp" class="form-control" value="<?php echo $contact[0]->no_hp;?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="syarat" class="form-label">Email</label>
                                        <input type="text" name="email" class="form-control" value="<?php echo $contact[0]->email;?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="syarat" class="form-label">IG</label>
                                        <input type="text" name="ig" class="form-control" value="<?php echo $contact[0]->ig;?>">
                                    </div>


                                    <a href="<?php echo base_url();?>admin/syarat" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                    
                                </form>
                            
                        </div><!--end col-12-->


                    </div><!-- End card -->
                </div><!-- End row -->
            </div><!-- End container-fluid -->
      </div><!-- End content -->
  </div><!-- End wrapper -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

                                                              <!-- quill js -->
<script src="<?php echo base_url();?>assets/js/quill.min.js"></script>
<!-- quill Init js-->
<script src="<?php echo base_url();?>assets/js/demo.quilljs.js"></script>
                                                        


  <script>
    const sidebar = document.getElementById('sidebarMenu');
    const toggleBtn = document.getElementById('sidebarToggle');

    function checkScreen() {
      if (window.innerWidth < 992) {
        sidebar.classList.add('collapsed'); // auto hide di mobile
      } else {
        sidebar.classList.remove('collapsed'); // show di desktop
      }
    }

    // jalankan saat load
    checkScreen();

    // jalankan saat resize
    window.addEventListener('resize', checkScreen);

    // toggle manual pakai tombol ☰
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
    });


  </script>
</body>
</html>
