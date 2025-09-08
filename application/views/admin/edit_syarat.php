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
      <h2>Syarat</h2>
    
            <div class="container-fluid">
                <div class="row">
                    <div class="card border-0 shadow-sm rounded"> 
                        <div class="col-12 p-4">
                            <div class="py-3 bg-white">  <h5>Ubah Syarat dan Ketentuan</h5>  </div>

                            <form method="post" action="<?php echo base_url();?>admin/syarat/update/<?php echo $syarat[0]->id;?>">
                                <div class="mb-3">
                                        <label for="judul" class="form-label">Judul</label>
                                        <input type="text" class="form-control" id="syarat" name="syarat" value="<?php echo $syarat[0]->syarat; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="syarat" class="form-label">Syarat dan Ketentuan</label>
                                        <input type="hidden" id="deskripsi" name="deskripsi" value='<?php echo $syarat[0]->deskripsi; ?>'>

                                        <div id="snow-editor" style="height: 300px;">
                                             
                                        </div>


                                      

                                    </div>
                                    <a href="<?php echo base_url();?>admin/syarat" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                    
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

  var quill = new Quill('#snow-editor', {
      theme:"snow",modules:{toolbar:[[{font:[]},{size:[]}],["bold","italic","underline","strike"],[{color:[]},{background:[]}],[{script:"super"},{script:"sub"}],[{header:[!1,1,2,3,4,5,6]},"blockquote","code-block"],[{list:"ordered"},{list:"bullet"},{indent:"-1"},{indent:"+1"}],["direction",{align:[]}],["link","image","video"],["clean"]]}
    });


    // set initial value dari database ke quill
    quill.root.innerHTML = document.getElementById('deskripsi').value;

    // sebelum submit, copy isi editor ke hidden input
    document.querySelector('form').onsubmit = function() {
        document.getElementById('deskripsi').value = quill.root.innerHTML;
    };
  </script>
</body>
</html>
