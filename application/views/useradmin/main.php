<!DOCTYPE html>
<html lang="en">

<head>
 <?php $this->load->view('master/header');?>

</head>
   <div class="layout has-sidebar fixed-sidebar fixed-header">
      <aside id="sidebar" class="sidebar break-point-lg has-bg-image">
        <a id="btn-collapse" class="sidebar-collapser"><i class="ri-arrow-left-s-line"></i></a>
        <div class="image-wrapper">
          <img src="assets/images/sidebar-bg.jpg" alt="sidebar background" />
        </div>
        <div class="sidebar-layout">
          <div class="sidebar-header">
            <div class="pro-sidebar-logo">
              <div>P</div>
              <h5 class="text-white">SISURAT</h5>
            </div>
          </div>

          <?php $this->load->view('master/sidebar');?>

        </div>
      </aside>
    
      <div class="layout">
         
      <?php $this->load->view('master/topbar');?>


        <main class="content">
          <div id="overlay"></div>
          <div>
            <a id="btn-toggle" href="#" class="sidebar-toggler break-point-lg">
              <i class="ri-menu-line ri-xl"></i>
            </a>
            <h3 style="margin-bottom: 0">Data Users</h3><br>
            <!-- <span style="display: inline-block; margin-bottom: 10px">
              Responsive layout with advanced sidebar menu built with SCSS and vanilla Javascript
            </span> -->
            
          </div>
          <div class="main-content shadow-sm">

      
          <div class="clearfix"></div>
            <!-- <h4>Surat Tugas</h4> -->
            <table id="example" class="table ">

                  <thead class="thead-light">
                    
                  </thead>
                  
                  <tbody>


                  </tbody>
             
           </table>


          
          </div>
          
          <footer class="footer">
            <small style="margin-bottom: 20px; display: inline-block">
              © 2023 made with
              <span style="color: red; font-size: 18px">&#10084;</span> by -
              <a target="_blank" href="https://azouaoui.netlify.com"> Mohamed Azouaoui </a>
            </small>
            <br />
            <div class="social-links">
              <a href="https://github.com/azouaoui-med" target="_blank">
                <i class="ri-github-fill ri-xl"></i>
              </a>
              <a href="https://twitter.com/azouaoui_med" target="_blank">
                <i class="ri-twitter-fill ri-xl"></i>
              </a>
              <a href="https://codepen.io/azouaoui-med" target="_blank">
                <i class="ri-codepen-fill ri-xl"></i>
              </a>
              <a href="https://www.linkedin.com/in/mohamed-azouaoui/" target="_blank">
                <i class="ri-linkedin-box-fill ri-xl"></i>
              </a>
            </div>
          </footer>
        </main>
        <div class="overlay"></div>
      </div>
    </div>
  </body>

    <script src='//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
    <script src='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/velocity/1.2.2/velocity.min.js'></script>
    <!-- <script src='https://cdnjs.cloudflare.com/ajax/libs/velocity/1.2.2/velocity.ui.min.js'></script> -->
    <script src="<?php echo base_url();?>assets/js/script.js"></script>

    <script src="<?php echo base_url();?>assets/js/main.js"></script>


    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

 
 <script>
    new DataTable('#example');

  </script>
</html>
