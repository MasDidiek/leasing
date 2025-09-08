<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('master/header');?>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/custom.css" />
	<style>
	
	</style>
</head>

<body>
	<div class="wrapper">
		    
	<?php
		$nama_user = $this->session->userdata('userName');
		$this->load->view('master/sidebar');

		?>
		   <div id="snackbar">  <img src="<?php echo base_url();?>assets/img/sample-loading.gif" width="50">  Menyimpan data...</div>


		<div class="main">
		 <?php $this->load->view('master/topbar');?>

			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3">Surat Masuk</h1>

				        	<?php
                     
                     $id = $surat_masuk[0]->id;
                     $no = $surat_masuk[0]->no;
                     $pengirim = $surat_masuk[0]->pengirim;
                     $tanggal = $surat_masuk[0]->tanggal;
       
                     $no_surat = $surat_masuk[0]->no_surat;
                     $tanggal_surat = $surat_masuk[0]->tanggal_surat;
                     $perihal = $surat_masuk[0]->perihal;
       
                     $file_name = $surat_masuk[0]->file_name;
                     $disposisi = $surat_masuk[0]->disposisi;
                     $tgl_disposisi = $surat_masuk[0]->tgl_disposisi;
                     $keterangan = $surat_masuk[0]->keterangan;
                     $created_at = $surat_masuk[0]->created_at;
     
                     $jenis = $surat_masuk[0]->jenis;
     
                     $kategori_permintaan = $surat_masuk[0]->kategori_permintaan;
                     
                     if($jenis==1){
                       $jns_surat = 'Undangan';
                      }else if($jenis==2){
                       $jns_surat = 'Permintaan ('.$kategori_permintaan.')';
                      }else if($jenis==3){
                       $jns_surat = 'Laporan Kerusakan ('.$kategori_permintaan.')';
                      }else if($jenis==4){
                       $jns_surat = 'Permohonan';
                      }else{
                       $jns_surat = 'Lain-lain';
                      }
     
                   
                      $msg =  $this->session->flashdata('success');

                      if($disposisi=='' || $disposisi=='-'){
                        $status_disposisi = '<span class="badge badge-warning-light">Belum didisposisi</span>
                         <button type="button" class="btn btn-warning ms-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
                               Disposisi Surat <i class="align-middle" data-feather="external-link"></i> 
                              </button>';
                      }else{
                        $status_disposisi = $disposisi.' <button type="button" class="btn btn-info ms-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
                              Ubah  Disposisi <i class="align-middle" data-feather="edit"></i> 
                              </button>';
                      }


                      $arrayDispo = array();
                      for ($i=0; $i < count($mst_dispo) ; $i++) { 
                        $nama_pj = $mst_dispo[$i]->nama;

                         array_push($arrayDispo, $nama_pj);
                      }


                      $dispo = json_encode($arrayDispo);
                      ?>

							<div class="row">
							<div class="col-12">
								<div class="card">
								<div class="card-body m-sm-3 m-md-5">
									<div class="mb-4">
									<h2><?php echo $perihal;?> </h2> 
                
									</div>

									<div class="row">
                      <div class="col-md-6">
                        <div class="text-muted"> No. Surat</div>
                        <strong><?php echo $no_surat;?></strong>
                      </div>
                      <div class="col-md-6 text-md-end">
                        <div class="text-muted">Created at </div>
                        <strong><?php echo $surat_masuk[0]->created_at;?></strong>
                      </div>
									</div>

									  <hr class="my-4">

                     <div class="row mb-4">
                          <div class="col-md-8">

                            <table>
                              <tr>
                                <td width="200">Jenis Surat </td>
                                <td width="20">:</td>
                                <th><?php echo $jns_surat;?> </th>
                              </tr>
                              <tr>
                                <td>Pengirim</td>
                                <td>:</td>
                                <th>  <?php echo $pengirim;?> </th>
                              </tr>
                              <tr height="80">
                                <td>Disposisi</td>
                                <td>:</td>
                                <th><?php echo  $status_disposisi;?> <br>
                              
                              </th>
                              </tr>
                            </table>

                            <!-- Button trigger modal -->
                             

                              <!-- Modal -->
                              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                 
                                    <div class="modal-content">
                                       <form autocomplete="off" method="post" action="<?php echo base_url();?>surat_masuk/update_disposisi" id="updateDisposisi">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Disposisi Surat</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                                <input type="hidden" name="id_surat" value="<?php echo $id;?>" id="id_surat">
                                                <div class="autocomplete" style="width:300px;">
                                                  <input id="myInput" type="text" required name="disposisi" value="<?php echo $disposisi;?>" class="form-control" placeholder="cari PJ....">
                                                </div>
                                              
                                          
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                          </div>

                                          </form>
                                    </div>
                                
                                </div>
                              </div>

                            
                      
										</div>
									</div>

                  <table class="table table-sm">
										<thead>
											<tr>
												<th>Deskripsi Lengkap</th>
											
											</tr>
										</thead>
										<tbody>
											<tr>
												<td>  <?php  echo $surat_masuk[0]->deskripsi_detail;?></td>
											
											</tr>
											
										</tbody>
									</table>

								
								<div class="text-center">
									<p class="text-sm">
                    <?php echo  $keterangan;?>
                  </p>


									<br><br>
                    <a href="<?php echo base_url();?>surat_masuk/index" class="btn btn-light">
                      <i class="align-middle me-1" data-feather="arrow-left"></i> Kembali
                      </a>

                    <a href="<?php echo base_url();?>surat_masuk/delete/<?php echo $id;?>" class="btn btn-danger" onClick="return confirm('Hapus surat tugas ini?');">
                      <i class="align-middle" data-feather="x"></i>   Hapus
                    </a>
                    <a href="<?php echo base_url();?>surat_masuk/edit/<?php echo $id;?>" class="btn btn-success me-4">
                        <i class="align-middle" data-feather="edit"></i>  Ubah
                    </a>

                    <button type="button" class="btn btn-primary ms-4" data-bs-toggle="modal" data-bs-target="#uploadModal">
                       <i class="align-middle" data-feather="upload"></i> Upload File Undangan 
                      </button>
                  
									</div>
								</div>
								</div>
						</div>
					</div>


          <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModal" aria-hidden="true">
              <div class="modal-dialog">
            
                  <div class="modal-content">
                      <form autocomplete="off" method="post" action="<?php echo base_url();?>surat_masuk/upload_file/<?php echo $id;?>" id="upload_file_undangan"  enctype="multipart/form-data">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel">Upload File Undangan</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            
                            
                              <strong>Upload File</strong> <br><br>
                              <input type="file" name="filedocs" id="filedocs">
                              <button type="submit" class="btn btn-sm btn-success" >Upload</button>
                              <br> <br>
                              File yang diizinkan  :   <strong>PDF</strong> <br>
                              Max Ukuran file :  <strong>5 MB</strong>
                         
                            
                        
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>

                        </form>
                  </div>
              
              </div>
            </div>

                         
				
				</div>
			</main>

      <?php $this->load->view('master/footer');?>
		</div>
	</div>


	


	<script src="<?php echo base_url();?>assets/js/app.js"></script>
	<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
	<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
	<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>


</body>


<script>

    function myFunction() {
      var x = document.getElementById("snackbar");
      x.className = "show";
      setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
    }


   
$(document).ready(function(){
  
        
    var msg = '<?php echo $msg ;?>';
    if(msg !=''){
        $("#snackbar").html(msg);
        myFunction();
    }

          
});

function autocomplete(inp, arr) {
  /*the autocomplete function takes two arguments,
  the text field element and an array of possible autocompleted values:*/
  var currentFocus;
  /*execute a function when someone writes in the text field:*/
  inp.addEventListener("input", function(e) {
      var a, b, i, val = this.value;
      /*close any already open lists of autocompleted values*/
      closeAllLists();
      if (!val) { return false;}
      currentFocus = -1;
      /*create a DIV element that will contain the items (values):*/
      a = document.createElement("DIV");
      a.setAttribute("id", this.id + "autocomplete-list");
      a.setAttribute("class", "autocomplete-items");
      /*append the DIV element as a child of the autocomplete container:*/
      this.parentNode.appendChild(a);
      /*for each item in the array...*/
      for (i = 0; i < arr.length; i++) {
        /*check if the item starts with the same letters as the text field value:*/
        if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
          /*create a DIV element for each matching element:*/
          b = document.createElement("DIV");
          /*make the matching letters bold:*/
          b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
          b.innerHTML += arr[i].substr(val.length);
          /*insert a input field that will hold the current array item's value:*/
          b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
          /*execute a function when someone clicks on the item value (DIV element):*/
          b.addEventListener("click", function(e) {
              /*insert the value for the autocomplete text field:*/
              inp.value = this.getElementsByTagName("input")[0].value;
              /*close the list of autocompleted values,
              (or any other open lists of autocompleted values:*/
              closeAllLists();
          });
          a.appendChild(b);
        }
      }
  });
  /*execute a function presses a key on the keyboard:*/
  inp.addEventListener("keydown", function(e) {
      var x = document.getElementById(this.id + "autocomplete-list");
      if (x) x = x.getElementsByTagName("div");
      if (e.keyCode == 40) {
        /*If the arrow DOWN key is pressed,
        increase the currentFocus variable:*/
        currentFocus++;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 38) { //up
        /*If the arrow UP key is pressed,
        decrease the currentFocus variable:*/
        currentFocus--;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 13) {
        /*If the ENTER key is pressed, prevent the form from being submitted,*/
        e.preventDefault();
        if (currentFocus > -1) {
          /*and simulate a click on the "active" item:*/
          if (x) x[currentFocus].click();
        }
      }
  });
  function addActive(x) {
    /*a function to classify an item as "active":*/
    if (!x) return false;
    /*start by removing the "active" class on all items:*/
    removeActive(x);
    if (currentFocus >= x.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = (x.length - 1);
    /*add class "autocomplete-active":*/
    x[currentFocus].classList.add("autocomplete-active");
  }
  function removeActive(x) {
    /*a function to remove the "active" class from all autocomplete items:*/
    for (var i = 0; i < x.length; i++) {
      x[i].classList.remove("autocomplete-active");
    }
  }
  function closeAllLists(elmnt) {
    /*close all autocomplete lists in the document,
    except the one passed as an argument:*/
    var x = document.getElementsByClassName("autocomplete-items");
    for (var i = 0; i < x.length; i++) {
      if (elmnt != x[i] && elmnt != inp) {
        x[i].parentNode.removeChild(x[i]);
      }
    }
  }
  /*execute a function when someone clicks in the document:*/
  document.addEventListener("click", function (e) {
      closeAllLists(e.target);
  });
}

/*An array containing all the country names in the world:*/
var countries = <?php echo $dispo;?>;

/*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/
autocomplete(document.getElementById("myInput"), countries);

</script>
</html>