
         <?php
         
         $kategori =  arrayKategori();
         ?>
         <div id="costumModal20" class="modal" data-easein="slideDownBigIn"  tabindex="-1" role="dialog" aria-labelledby="costumModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" >
                 <form action="<?php echo base_url();?>surat_masuk/insert" method="post" name="form_surat_tugas">
                  <div class="modal-content">
                        <div class="modal-header">
                            <h5>
                             Input Surat Masuk
                            </h5>
                        </div>
                  
                        <div class="modal-body">
                             <div class="row">

                              <div class="col-md-5">

                                        <div class="row mb-2">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label for="select2Multiple">No</label>
                                                <input type="text" name="no" id="no" value="<?php echo $last_no;?>" readonly class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group" id="simple-date1">
                                                    <label for="simpleDataInput">Tanggal</label>
                                                    <div class="input-group date">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-gray-100 text-dark"><i class="ri-calendar-2-line"></i></span>
                                                        </div>
                                                        <input type="text" name="tgl" class="form-control" value="<?php echo date('d-m-Y');?>" id="simpleDataInput">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group  mb-2">
                                            <label for="select2Multiple">Pengirim</label>
                                            <input type="text" name="pengirim" id="pengirim" required class="form-control">

                                        </div>

                                        <div class="form-group  mb-2">
                                            <label for="jenis">Jenis Surat</label>
                                        
                                            <select name="jenis" class="form-control" id="jenis">
                                                <option value="1">Undangan</option>
                                                <option value="2">Permintaan</option>
                                                <option value="3">Kerusakan</option>
                                                <option value="4">Permohonan</option>
                                                <option value="5">Lainnya</option>
                                            </select>

                                        </div>

                                        <div class="form-group  mb-2">
                                        <label for="kategori">Kategori Permintaan</label>
                                        <p>
                                             <?php
                                            for ($j=0; $j < count($kategori) ; $j++) { 
                                                echo '<input type="checkbox" name="kategori" id="kategori_'.$kategori[$j].'" value="'.$kategori[$j].'">
                                                <label for="kategori_'.$kategori[$j].'">'.$kategori[$j].'</label> <br>';
                                            }
                                             ?>
                                          
                                        </p>
                                        


                                        </div>


                            </div>
                            <div class="col-md-7">
                               <div class="border p-2 mt-4">
                                 <h6 class="alert alert-info p-2">Surat Masuk</h6>

                                  <div class="row mb-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <label for="select2Multiple">No Surat</label>
                                            <input type="text" name="no_surat" id="no_surat" required value="" class="form-control">
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group" id="simple-date1">
                                                <label for="simpleDataInput">Tanggal Surat </label>
                                                <div class="input-group date">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-gray-100 text-dark"><i class="ri-calendar-2-line"></i></span>
                                                    </div>
                                                    <input type="text" name="tgl_surat" class="form-control" value="<?php echo date('d-m-Y');?>" id="simpleDataInput">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group  mb-2">
                                        <label for="tempat">Perihal</label>
                                        <textarea name="perihal" id="perihal" class="form-control" rows="4"></textarea>
                                    </div>
                                </div>

                            
                                
                                <div class="form-group  mb-2 mt-4">
                                    <label for="tempat">Keterangan Tambahan</label>
                                    <textarea name="keterangan" id="ket" class="form-control" rows="2"></textarea>
                                </div>
                           </div>

                         </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default text-dark" data-dismiss="modal" aria-hidden="true">
                                Close
                            </button>
                            <button class="btn btn-success">
                                Simpan
                            </button>
                        </div>
                     </div>
                                  </form>
                  </div>
              </div>
        <!--****************-->