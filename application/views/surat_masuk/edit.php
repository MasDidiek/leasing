<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('master/header');?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
    <link href="<?php echo base_url();?>assets/vendor/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css">
   
	<link rel="stylesheet" href="<?php echo base_url();?>assets/summernote/summernote-bs5.css" />

	<style>
		/* .deskripsi-permintaan, .kategori-permintaan, .deskripsi-perihal{
			display: none;
		} */
	</style>
</head>

<body>
	<div class="wrapper">
		    
	<?php
		$nama_user = $this->session->userdata('userName');
		$this->load->view('master/sidebar');
		?>

		<div class="main">
		  <?php $this->load->view('master/topbar');?>

			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3">Surat Masuk</h1>

					<?php
                        $message = $this->session->flashdata('message'); 
                        $status  = $this->session->flashdata('status'); 
                        $id = $surat_masuk[0]->id;
                        $no = $surat_masuk[0]->no;
                        $pengirim = $surat_masuk[0]->pengirim;
                        $tanggal = $surat_masuk[0]->tanggal;
          
                        $no_surat = $surat_masuk[0]->no_surat;
                        $tanggal_surat = $surat_masuk[0]->tanggal_surat;
                        $perihal = $surat_masuk[0]->perihal;
          
                        $disposisi = $surat_masuk[0]->disposisi;
                        $keterangan = $surat_masuk[0]->keterangan;
                        $created_at = $surat_masuk[0]->created_at;
          
                        $jenis = $surat_masuk[0]->jenis;
                        $kategori_permintaan = $surat_masuk[0]->kategori_permintaan;
						$deskripsi_detail = $surat_masuk[0]->deskripsi_detail;
                                            
                        $mst_dispo = masterDisposisi();
                     
                        $kategori =  arrayKategori();
                      
                        $arr_jns = array('Undangan', 'Permintaan', 'Kerusakan', 'Permohonan', 'Lainnya');
         
						$kategori =  arrayKategori();
						?>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h4 class=" mb-3">  Input Surat Masuk</h4>

									
									<div class="card-body">
                                    <form action="<?php echo base_url();?>surat_masuk/update/<?php echo $surat_masuk[0]->id;?>" method="post" name="form_surat_tugas">
                  


                                        <div class="row mb-2">
												<div class="col-md-6">
														
														<div class="row mb-2">
															<div class="col-md-4">
																<div class="form-group">
																<label for="select2Multiple">No</label>
																<input type="text" name="no" id="no" value="<?php echo $no;?>" readonly class="form-control">
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group" id="simple-date1">
																	<label for="simpleDataInput">Tanggal</label>
																	<div class="input-group date">
																		<div class="input-group-prepend">
																			<span class="input-group-text bg-gray-100 text-dark"><i class="ri-calendar-2-line"></i></span>
																		</div>
																		<input type="text" name="tgl" class="form-control" value="<?php echo format_view($tanggal);?>" id="tgl">
																	</div>
																</div>
															</div>
														</div>

												
														<div class="form-group  mb-2">
															<label for="select2Multiple">Pengirim</label>
															<input type="text" name="pengirim" id="pengirim" value="<?php echo $pengirim;?>" required class="form-control">

														</div>

														<div class="form-group  mb-2">
															<label for="jenis">Jenis Surat</label>
														
															<select name="jenis" class="form-control" id="jenis">
                                                                 <?php
                                             
                                                                            for($j= 0; $j < count($arr_jns); $j++){
                                                                                
                                                                                $id_jenis = $j+1;
                                                                                
                                                                                if( $id_jenis==$jenis){
                                                                                    $sel = 'selected';
                                                                                }else{
                                                                                    $sel = '';
                                                                                }
                                                                                echo '<option value="'.$id_jenis.'" '.$sel.'>'.$arr_jns[$j].'</option>';
                                                                            }
                                                                        ?>
															</select>

														</div>

														<br>
														<div class="form-group  kategori-permintaan mb-2">
															

															<table>
																<tr>
																	<th valign="top" width="100"><label for="kategori">Kategori </label></th>
																	<td width="200">
																		<?php
																		for ($j=0; $j < 5 ; $j++) { 

                                                                            if($kategori[$j]==$kategori_permintaan){
                                                                                $check = 'checked';
                                                                            }else{
                                                                                 $check = '';
                                                                            }


																			echo '
																		
																			<label class="form-check ">
																				<input class="form-check-input" type="radio" name="kategori" id="kategori_'.$kategori[$j].'" value="'.$kategori[$j].'" '.$check.'>
																				<span class="form-check-label">
																					<label for="kategori_'.$kategori[$j].'"  class="me-4" >
																					'.$kategori[$j].'
																					</label> 
																				</span>
																			</label>
																			';
																		}
																		?>
																	</td>

																	<td>
																		<?php
																		for ($j=5; $j < 9 ; $j++) { 

                                                                            if($kategori[$j]==$kategori_permintaan){
                                                                                $check = 'checked';
                                                                            }else{
                                                                                 $check = '';
                                                                            }

																			echo '
																		
																			<label class="form-check ">
																				<input class="form-check-input" type="radio" name="kategori" id="kategori_'.$kategori[$j].'" value="'.$kategori[$j].'" '.$check .'>
																				<span class="form-check-label">
																					<label for="kategori_'.$kategori[$j].'"  class="me-4" >
																					'.$kategori[$j].'
																					</label> 
																				</span>
																			</label>
																			';
																		}
																		?>
																	</td>
																</tr>
															</table>
															
																


													</div>

													<div class="form-group mt-4  mb-2 deskripsi-permintaan">
														<label for="tempat">Deskripsi Lengkap Permintaan</label>
														<textarea name="deskripsi_permintaan" id="deskripsi" class="form-control summernote" rows="4"><?php echo $deskripsi_detail;?></textarea>
													</div>
														
											 	</div>	
												<div class="col-md-6">
													
												<div class="border p-2 mt-4">
															<h6 class="alert alert-info p-2">Surat Masuk</h6>

															<div class="row mb-2">
																	<div class="col-md-6">
																		<div class="form-group">
																		<label for="select2Multiple">No Surat</label>
																		<input type="text" name="no_surat" id="no_surat" required value="<?php echo $no_surat;?>" class="form-control">
																		</div>
																	</div>


																	<div class="col-md-6">
																		<div class="form-group" id="simple-date1">
																			<label for="simpleDataInput">Tanggal Surat </label>
																			<div class="input-group date">
																				<div class="input-group-prepend">
																					<span class="input-group-text bg-gray-100 text-dark"><i class="ri-calendar-2-line"></i></span>
																				</div>
																				<input type="text" name="tgl_surat" class="form-control" value="<?php echo format_view($tanggal_surat);?>" id="tgl_surat">
																			</div>
																		</div>
																	</div>
																</div>


																<div class="form-group  mb-2">
																	<label for="tempat">Perihal</label>
																	<input type="text" name="perihal" id="perihal" class="form-control" value="<?php echo $perihal;?>">
																</div>

																<div class="form-group deskripsi-perihal mb-2">
																	<label for="tempat">Deskripsi Lengkap</label>
																	<textarea name="deskripsi_surat" id="deskripsi" class="form-control summernote" rows="4"><?php echo $deskripsi_detail;?></textarea>
																</div>
															</div>

														
															
															<div class="form-group  mb-2 mt-4">
																<label for="tempat">Keterangan Tambahan</label>
																<textarea name="keterangan" id="ket" class="form-control " rows="2"><?php echo $keterangan;?></textarea>
															</div>
												</div>



                                            </div><!--row-->

                                          
                                        </div>

                                        <div class="col-md-12 mt-4 text-center">
                                            <a href="<?php echo base_url();?>surat_masuk/detail/<?php echo $id;?>" class="btn btn-light">
                                            <i class="align-middle me-1" data-feather="arrow-left"></i> Kembali
                                            </a>
                                            <button class="btn btn-success">
                                            <i class="align-middle me-1" data-feather="check"></i>  Simpan Perubahan
                                            </button>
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
	
    <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/select2/dist/js/select2.min.js"></script>
    <script src="<?php echo base_url();?>assets/vendor/clock-picker/clockpicker.js"></script>

	
    <script src="<?php echo base_url();?>assets/summernote/summernote-bs5.js"></script>
    <script src="<?php echo base_url();?>assets/summernote/summernote-es-ES.js"></script>

</body>

  <script>



		$( "#tgl" ).datepicker({
			defaultDate: "+1w",
			dateFormat:"dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			numberOfMonths: 1
		});

		$( "#tgl_surat" ).datepicker({
			defaultDate: "+1w",
			dateFormat:"dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			numberOfMonths: 1
		});
      
		

		$(document).ready(function () {

            jenis_surat = $("#jenis").val();


            if(jenis_surat==2){
                $(".deskripsi-perihal").hide();
                $(".deskripsi-permintaan").show();
                $(".kategori-permintaan").show();
            }else if(jenis_surat==3){
                $(".deskripsi-perihal").hide();
                $(".deskripsi-permintaan").show();
                $(".kategori-permintaan").show();
            }else{
                $(".deskripsi-perihal").show();
                $(".deskripsi-permintaan").hide();
                $(".kategori-permintaan").hide();
            }

				$('.summernote').summernote({
					// options here
					height: 200,
				});



				$("#jenis").change(function(){
					var jenis = $(this).val();

					if(jenis== 1 || jenis==4){
						$(".deskripsi-perihal").slideDown();
						$(".deskripsi-permintaan").slideUp();
						$(".kategori-permintaan").slideUp();
						
					}else if(jenis== 2 || jenis==3){
						$(".deskripsi-perihal").slideUp();
						$(".deskripsi-permintaan").slideDown();
						$(".kategori-permintaan").slideDown();
					
					}else{
						$(".deskripsi-perihal").slideUp();
						$(".deskripsi-permintaan").slideDown();
					}

				});

				$(".form-check-input").click(function(){

					var kategori = $(this).val();
					var jenis  = $("#jenis").val();
					
					if(jenis==2){
						var jenis_surat = 'Permintaan '+kategori;
					}else if(jenis==3){
						var jenis_surat = 'Laporan kerusakan '+kategori;
					}else{
						var jenis_surat = 'Undangan';
					}

					$("#perihal").val(jenis_surat);

				});
				

		});
  </script>

</html>