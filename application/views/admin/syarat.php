<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/mt_header');?>
</head>
<body>

<?php $this->load->view('admin/mt_navbar');?>

  <div class="wrapper">
    <!-- Sidebar -->
   
    <?php $this->load->view('admin/mt_sidebar');?>
    <!-- Content -->
    <div class="content">
      <h2>Syarat</h2>
    
            <div class="container-fluid">
                <div class="row">
                    <div class="card border-0 shadow-sm rounded"> 
                        <div class="col-12">
                            <div class="p-3 bg-white">  <h5>Syarat dan Ketentuan</h5>  </div>
                            <a href="<?php echo base_url();?>admin/syarat/tambah" class="btn btn-primary float-end  m-3">Tambah Syarat</a>
                            <div class="clearfix"></div>
                                <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <th>No</th>
                                        <th>Syarat</th>
                                        <th>Deskripsi</th>
                                        <th>Action</th>
                                    </tr>

                                    <?php 
                                        $no = 1;
                                        foreach($syarat as $s) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $s->syarat; ?></td>
                                        <td><?php echo $s->deskripsi; ?></td> 
                                        <td>
                                            <a href="<?php echo base_url();?>admin/syarat/edit/<?php echo $s->id;?>" class="btn btn-success btn-sm">Edit</a>
                                            <a href="<?php echo base_url();?>admin/syarat/delete/<?php echo $s->id;?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php } ?>                  
                                </table>
                            </div>
                        </div><!--end col-12-->
                    </div><!-- End card -->
                </div><!-- End row -->
            </div><!-- End container-fluid -->
      </div><!-- End content -->
  </div><!-- End wrapper -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
