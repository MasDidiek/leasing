<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tugas</title>
    <style>
        html{
            font-family: Arial, Helvetica, sans-serif
        }
        .container{
            width:900px;
            height:auto;
            margin:0 auto;
            padding:20px 100px;
            font-size:23px;
        }
        table tr td{
            font-size:23px;
        }
        #box-ttd{
            width: 40%;
            height:auto;
            float:right;
            clear:right;
            line-height:25px;
        }
    </style>
</head>
<body onload="print();">
     <div class="container">
        <center>
            <img src="<?php echo base_url();?>assets/images/logo_jakarta.png" width="160">
            <p></p><br>
                <div style="font-size:24px">
                 <strong> PUSAT KESEHATAN MASYARAKAT CILINCING </strong><br>                                                
                        DINAS KESEHATAN <br>       
                        PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA

                        <br><p></p>
                  <strong> SURAT  &nbsp;&nbsp;  TUGAS   </strong> <br>
                        No :  &nbsp; &nbsp;  <?php echo  $surtug[0]->no_surat;?>

                        <p></p><br>
                    
                        <strong>  TENTANG <br><br>
                        <div style="max-width: 98%;">
                         <?php echo strtoupper($surtug[0]->judul);?> 
                        </div>
                    </strong>

                    
                </div>


         </center>

         <p>  
            Kepala Pusat Kesehatan Masyarakat Cilincing Suku Dinas Kesehatan Kota Administrasi Jakarta Utara, dengan ini :
        </p>

        <center>
          <strong  style="font-size:24px">  MENUGASKAN </strong> <br><br>
        </center>
        <?php
                  $tanggal_dari   = $surtug[0]->tanggal_dari;
                  $tanggal_sampai = $surtug[0]->tanggal_sampai;
                  $id             = $surtug[0]->id;
                  $created_at     = $surtug[0]->created_at;

                  $jmlh_peserta = $surtug[0]->jmlh_peserta;
                  $ttd = $surtug[0]->ttd;

                   if($tanggal_dari==$tanggal_sampai){
                    //tugas hanya sehari
   
                      $tgl  = formatTanggalIndo($tanggal_dari);
                      $hari = format_hari($tanggal_dari);
                    }else{
                        $hari = getHariTugas($tanggal_dari, $tanggal_sampai);
                        $tgl = getTglTugas($tanggal_dari, $tanggal_sampai);

                    }



                ?>


            <table>
            <?php


                    if($jmlh_peserta==1){
                        echo '  
                                <tr>
                                    <td width="120">Kepada</td>
                                    <td width="15">:</td>
                                    <td width="150">Nama</td>
                                    <td width="15">:</td>
                                    <td>'.$peserta[0]->nama.'</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td width="150">NIP</td>
                                    <td width="15">:</td>
                                    <td>'.$peserta[0]->nip.'</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td width="150">Jabatan</td>
                                    <td width="15">:</td>
                                    <td>'.$peserta[0]->jabatan.'</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td width="150">Unit Kerja</td>
                                    <td width="15">:</td>
                                    <td>'.$peserta[0]->tempat_tugas.'</td>
                                </tr>



                            ';
                    }else{
                        echo '
                        <tr>
                            <td width="120">Kepada</td>
                            <td width="15">:</td>
                            <td></td>
                            <td>Tim dengan susunan terlampir</td>
                            <td></td>
                            <td></td>
                        </tr>';
                    }
            ?>

            </table>
      
        <br>
        

        <table class="margin-top:20px">
            
             <tr>
                <td width="120" valign="top">Untuk</td>
                <td width="15" valign="top">:</td>
                <td colspan="3"><?php echo  $surtug[0]->untuk;?> pada : </td>
            </tr>

            <tr height="20">
                <td colspan="5">&nbsp;</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td width="150">hari</td>
                <td width="15">:</td>
                <td><?php echo  $hari;?></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td width="150">tanggal</td>
                <td width="15">:</td>
                <td><?php echo  $tgl;?></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td width="150">jam</td>
                <td width="15">:</td>
                <td><?php echo  $surtug[0]->jam;?></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td width="150" valign="top">tempat</td>
                <td width="15" valign="top">:</td>
                <td><?php echo  $surtug[0]->tempat;?></td>
            </tr>
        </table>

        <br>
        <p>Demikian surat tugas ini dibuat, agar dilaksanakan dengan sebaik baiknya  dan penuh tanggung jawab.  </p>
                 
        <div id="box-ttd">
            Dikeluarkan di	: Jakarta <br>
            Pada Tanggal	: <?php echo formatTanggalIndo($created_at);?>

            <?php

            $kapus = KAPUS;
            $ktu = KTU;

            if($ttd==1){
                //ttd kapus
                $xpld = explode("/", $kapus);
                
                echo '<p>Kepala Puskesmas Cilincing </p>
                      <p>&nbsp;</p><br><br>

                    <p>'.$xpld[0].'<br> NIP '.$xpld[1].'</p> ';
            }else{
                //ttd kasubbag tu

                $xpld = explode("/", $ktu);
                echo '<p>a.n.Kepala Puskesmas Cilincing<br>
                    Ka.Sub.Bag.Tata Usaha
                    </p>
                    
                    <p>&nbsp;</p><br><br>
                    <p>'.$xpld[0].'<br> NIP '.$xpld[1].'</p> ';
            }
            
            ?>


          

         


        </div>
        <div style="clear:both"></div>

     </div>
</body>
</html>