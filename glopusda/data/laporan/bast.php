<?php 
header("Content-Type: text/html");
?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>BAST <?php echo $array["idlap"]; ?></title>
      <link rel="icon" href="../../dk.png">
      <link href="css/all.min.css?v=28c19f" rel="stylesheet">
      <link href="css/invoice.css" rel="stylesheet">
      <script src="js/scripts.min.js"></script>
   </head>
   <body>
      <div class="pull-right btn-group btn-group-sm hidden-print" style="position: absolute;margin-left: 90%;margin-right: auto; position: fixed;">
         <a href="javascript:window.print()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>
         <a href="javascript:window.open('','_self').close();" class="btn btn-default"><i class="fas fa-download"></i> Close</a>
      </div>
      <div class="container-fluid invoice-container">
         <div class="row invoice-header">
            <div class="invoice-col">
               <img src="logo.jpeg" title="invoice" style="float: left; margin-right:15px;margin-bottom: 4px;margin-top: -20px;"/>
            </div>
            <div class="invoice-col text-right">
               <div class="invoice right">
                 <span style="white-space: nowrap;">
                  <b style="line-height: 1em; font-weight: bold; font-size: 15px; color: blue  !important;">CV. Global Pustaka Persada</b><br>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">Jl. Mangli Panti Serut<br></span>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">Kec. Panti Kab. Jember (68153)<br></span>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">globalpustakapersada@gmail.com</span>
               </span>
               </div>
            </div>
         </div>
         <hr style="margin-top: 0px !important;">
         <div class="row">
            <div class="invoice-col text-center" style="width: 100%; margin-bottom: 10px;"><b>BERITA ACARA SERAH TERIMA DAN PEMERIKSAAN BARANG</b><br />
               <p>No BAST/<?php echo $array["idlap"]; ?></p></div>

            <div class="invoice-col" style="width: 100%; margin-bottom: 10px;">
               <table class="tabel-label">
                  <tbody>
                     <tr>
                        <td colspan="6">
                        <?php 
                           $tgl = $array["tgl_bast"];
                           if(empty($tgl)){ ?>
                               Pada hari ini, . . . . . . . . . tanggal . . . . . . . . bulan . . . . . . . tahun . . . . . . ., sesuai dengan 
                                <p>Kode pesanan <?php echo "P0/".$array["idlap"]; ?> :</p>
                            <?php } else {
                                 list($hari, $bulan, $tahun) = explode('/', $tgl); ?>
									Pada hari ini, <?= TanggalIndonesia(date( "Y-m-d", strtotime( $tahun.'-'.$bulan.'-'.$hari) )) ?> , sesuai dengan:
									<p>Kode pesanan <?php echo "P0".$array["idlap"]; ?> : </p>
							<?php } 
						?>
                            
                     </td>
                     </tr>
                     <tr>
                        <td></td>
                     </tr>
                     <tr>
                        <td colspan="3">Yang bertandatangan di bawah ini:</td>
                     </tr>
                  </tbody>
               </table>
               <table class="tabel-label">
                   <colgroup>
                        <col style="width:0%">
                        <col style="width:20%">
                        <col style="width:0%">
                    </colgroup>
                  <tbody>
                     <tr>
                     <td rowspan="5" valign="top">1. </td>
                     <td><b>Nama</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td> <?php echo $array["nama_pj"]; ?> </td>
                  </tr>
                  <tr>
                     <td><b>Jabatan</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td> <?php echo $array["pj"]; ?></td>
                  </tr>
                  <tr>
                     <td><b>Penyedia</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td>CV. Global Pustaka Persada</td>
                  </tr>
                  <tr>
                     <td><b>Alamat</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td>Jl. Mangli Panti Serut, Panti Jember (68153) </td>
                  </tr>
                  <tr>
                     <td><b>No Telpon</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td>0881036779031</td>
                  </tr>
                  <tr>
                     <td colspan="4">Selanjutnya disebut <b><i>PIHAK PERTAMA</i></b>.</td> 
                  </tr> 
                  <tr>
                     <td colspan="3">.</td> 
                  </tr> 
                  <tr>
                     <td rowspan="6" valign="top">2. </td>
                     <td><b>Nama</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td> <?php echo $array["pic"]; ?></td>
                  </tr>
                  <tr>
                     <td><b>Jabatan</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td><?php echo $array["jabatan"]; ?></td>
                  </tr>
                  <tr>
                     <td><b>Nama Lembaga</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td><?php echo $array["nama"]; ?> </td>
                  </tr>
                  <tr>
                     <td><b>Alamat Sekolah</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td><?php echo $array["alamat"] .', '. $array["kec"].', '.  $array["kab"] .', '.  $array["prop"] . ', '. $array["pos"]; ?></td>
                  </tr>
                  <tr>
                     <td><b>No Telepon</b></td>
                     <td style="padding-left: 10px;padding-right: 10px;">:</td>
                     <td><?php echo $array["telp"]; ?></td>
                  </tr>
                  <tr>
                     <td colspan="3">Selanjutnya disebut <b><i>PIHAK KEDUA</i></b>.</td> 
                  </tr>
                  </tbody>
               </table> 
               <div class="col-xs-12">
               <br>
                <b><i>PIHAK PERTAMA</i></b> menyerahkan hasil pekerjaan pengiriman barang atas kegiatan jual-beli kepada <b><i>PIHAK KEDUA</i></b>, dan <b><i>PIHAK KEDUA</i></b> menyatakan telah menerima barang dari <b><i>PIHAK PERTAMA</i></b> dalam jumlah yang lengkap dan kondisi yang baik sesuai dengan rincian berikut:  
               <br>
            </div> 
               
            </div>
         </div>

         <div class="panel panel-default">
            <div class="panel-heading">
               <h3 class="panel-title"><strong>Item Pesanan</strong></h3>
            </div>
            <div class="panel-body">
               <div class="table-responsive">
                  <table class="table table-condensed" style="margin-bottom: 0px;">
                     <thead>
                        <tr>
                           <td><strong>No</strong></td>

                           <td><strong>Nama Barang</strong></td>
                           
                           <td><strong>Merek</strong></td>

                           <td class="text-center"><strong>Jumlah Dipesan</strong></td>

                           <td class="text-center"><strong>Jumlah Diterima</strong></td>

                           <td class="text-center"><strong>Baik</strong></td>

                           <td class="text-center"><strong>Rusak</strong></td>

                        </tr>
                     </thead>
                     <tbody>
                        <?php

               $jumlah = 0;

               for ($i=0; $i < count($datatable); $i++) {

                  $jumlah = $jumlah+$datatable[$i]["JUMLAH"];

                  ?>

                        <tr>
                           <td><?php echo $i+1;?></td>

                           <td><?php echo $datatable[$i]["NAMA BARANG"];?></td>
                           
                           <td class="text-center"><?php echo $datatable[$i]["MEREK"];?></td>

                           <td class="text-center"><?php echo $datatable[$i]["QTY"];?></td>

                           <td></td>

                           <td></td>

                           <td></td>

                        </tr>
                              <?php
                                             }
                              
                           ?>

                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="panel-body">
               <p class="small-text">Berita Acara Serah Terima ini berfungsi sebagai bukti serah terima hasil pekerjaan kepada PIHAK KEDUA.<br />Demikian Berita Acara Serah Terima ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana seharusnya.</p>
            </div>
         </div>

         <div class="transactions-container">
            <div class="table-responsive">
               <table border="0" style="width: 100%;">
                  <thead>
                     <tr>
                        <td class="text-center" style="width: 33%;"><strong>Pihak Pertama</strong>
                           <br />
                           CV. Global Pustaka Persada
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           
                        </td>
                        <td class="text-center" style="width: 33%;"><strong>Pemeriksa</strong>
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                        </td>
                        <td class="text-center" style="width: 33%;"><strong>Pihak Kedua</strong>
                           <br />
                           <?php echo $array["nama"]; ?>
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />

                        </td>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["nama_pj"]; ?></u></td>
                        <td class="text-center" style="width: 33%;"><u>. . . . . . . . . . . . . . . . . .</u></td>
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["pic"]; ?></u></td>
                     </tr>
                     <tr>
                        <td class="text-center" style="width: 33%;"><?php echo $array["pj"]; ?></td>
                        <td class="text-center" style="width: 33%;"></td>
                        <td class="text-center" style="width: 33%;">
                            
                            <?php if(empty($array["nip"])){
                                
                                echo $array["jabatan"];
                            
                            } else {
                                
                                echo "NIP. ".$array["nip"];
                            
                            }?>
                            
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <hr>
         <div class="text-center"> 
    <i style="font-size: 9px;">Dokumen ini di cetak melalui <b id="url" style="color: red !important"> </b></i>
</div>
      </div>
      <script>
        window.onload = function() {
            viewUrl();
            function viewUrl() {
              document.getElementById("url").innerHTML = window.location.href;
            }
        }
</script>

   </body>
</html>