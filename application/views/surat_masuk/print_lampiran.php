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
            width:1000px;
            min-height:600px;
            margin:0 auto;
            padding:80px 10px;
            font-size:23px;
            background-color: #FFF;
        }
        table tr td{
            font-size:23px;
        }
        #box-ttd{
            width: 40%;
            height:auto;
            bottom: 200px;
            right: 10px;
            position: absolute;
            line-height:25px;
        }

        .right-content{
            width: 50%;
            height:auto;
            float:right;
            clear:right;
            line-height:25px;
            background-color: #FFF;
        }
    </style>

</head>

<body>
     <div class="container">
     <?php
                  $tanggal_dari   = $surtug[0]->tanggal_dari;
                  $tanggal_sampai = $surtug[0]->tanggal_sampai;
                  $created_at = $surtug[0]->created_at;
                  $id             = $surtug[0]->id;

                  $jmlh_peserta = $surtug[0]->jmlh_peserta;
                  $ttd = $surtug[0]->ttd;

                ?>
       <div class="right-content">
             <table>
                    <tr>
                        <td width="120" valign="top">Lampiran</td>
                        <td valign="top" width="20">:</td>
                        <td colspan="3">Surat Tugas Kepala Puskesmas Cilincing       </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>Nomor</td>
                        <td>:</td>
                        <td> <?php echo  $surtug[0]->no_surat;?></td>
                    </tr>
                    <tr>
                    <td></td>
                    <td></td>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td><?php echo formatTanggalIndo($created_at);?></td>
                    </tr>
                </table>
                

       </div>

       <div style="clear:both"></div>
            

<p></p>
    <br>
        <center>
                <div style="max-width: 98%; font-weight:bold">
                    <?php echo strtoupper($surtug[0]->judul);?> 
                </div>
        </center>
         <p></p><br>
            


            <table>
         
            

                    <ol>
                    <?php
                    for ($i=0; $i < count($peserta) ; $i++) { 
                    $nama_peserta = $peserta[$i]->nama;

                    echo ' <li>'.$nama_peserta.'</li>  ';
                    }

                    ?>
                    </ol>

                <div id="box-ttd">
                       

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