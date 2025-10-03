<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Kwitansi <?php echo $array["idlap"]; ?></title>
      <link rel="icon" href="../../dk.png">
      <link href="css/all.min.css?v=28c19f" rel="stylesheet">
      <link href="css/invoice.css" rel="stylesheet">
      <script src="js/scripts.min.js"></script>
   </head>
   <body>
      <div class="pull-right btn-group btn-group-sm hidden-print" style="margin-left: 90%; margin-right: auto; position: fixed;">
         <a href="javascript:window.print()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>
         <a href="javascript:window.open('','_self').close();" class="btn btn-default"><i class="fas fa-download"></i> Close</a>
      </div>
      <div class="container-fluid invoice-container">
         <div class="row invoice-header">
            <div class="invoice-col">
               <img src="logo.jpeg" title="invoice" style="float: left; margin-right:15px;"/>
               <p style="white-space: nowrap;">
                  <b style="font-size: large;">CV. BISMA INDONESIA</b><br>
                  JL. Basuki Rahmad Kaliwates Jember<br>
                  cvbismaindonesia@yahoo.com<br>
                  Tlp. 08113668801
               </p>
            </div>
            <div class="invoice-col text-center">
               <div class="invoice-status">
                  <h2>Kwitansi</h2>
               </div>
            </div>
         </div>
         <hr style="margin-top: 0px !important;">
         
         <div class="panel panel-default">
            <div class="panel-heading">
               <h3 class="panel-title"><strong>No Kwitansi : BI/KWI/<?php echo $array["idlap"]; ?></strong></h3>
            </div>
            <div class="panel-body">

               <?php

               $jumlah = 0;

               for ($i=0; $i < count($datatable); $i++) {

                  $jumlah = $jumlah+$datatable[$i]["JUMLAH"];

               }
                  
               ?>

               <div class="table-responsive">
                  <table class="table table-condensed">
                     <tbody>
                        <tr>
                           <td>Diterima Dari <pre style="white-space: normal;"> <?php echo $array["nama"]; ?></pre> </td>
                        </tr>
                        <tr>
                           <td>Uang Sejumlah <pre style="white-space: normal;"> <?php echo ucwords(terbilang($jumlah));?></pre> </td>
                        </tr>
                        <tr>
                           <td>Untuk Pembayaran <pre style="white-space: normal;"><?php echo $array["tran"]; ?></pre> </td>
                        </tr>
                        <tr>
                           <td>.<pre> <b style="font-weight: 900;font-size: x-large;">Rp.<?php echo number_format($jumlah,0,',','.');?></b></pre> </td>
                        </tr>

                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="transactions-container">
            <div class="table-responsive">
               <table border="0" style="width: 100%;">
                  <thead>
                     <tr>
                        <td class="text-center" style="width: 33%;"><strong>Setuju dibayar</strong>
                           <br />
                           Kepala Sekolah
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           
                        </td>
                        <td class="text-center" style="width: 33%;"><strong>
                            <?php 
                           $tgl = $array["tgl_bast"];
                           if(empty($tgl)){ ?>
                              Lunas Dibayar. . . . . . . . . . /20 . . . 
                            <?php } else {
                                 list($hari, $bulan, $tahun) = explode('/', $tgl); ?>
									Lunas dibayar pada hari <?= TanggalIndonesia(date( "Y-m-d", strtotime( $tahun.'-'.$bulan.'-'.$hari) )) ?>
							<?php } 
						?>
                            </strong>
                           <br />
                           Bendahara
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                           <br />
                        </td>
                        <td class="text-center" style="width: 33%;"><strong>Yang Menerima,</strong>
                           <br />
                           CV. BISMA INDONESIA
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
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["pic"]; ?></u></td>
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["bend"]; ?></u></td>
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["nama_pj"]; ?></u></td>
                     </tr>
                     <tr>
                        <td class="text-center" style="width: 33%;">
                        <?php if(empty($array["nip"])){
                                
                                echo '';
                            
                            } else {
                                
                                echo "NIP. ".$array["nip"];
                            
                            }?>
                        </td>
                        <td class="text-center" style="width: 33%;">
                            <?php if(empty($array["nip_bend"])){
                                
                                echo '. . . . . . . . . . . . .';
                            
                            } else {
                                
                                echo "NIP. ".$array["nip_bend"];
                            
                            }?>
                            </td>
                        <td class="text-center" style="width: 33%;"><?php echo $array["pj"]; ?></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <hr>
         <div class="text-center"> 
    <i style="font-size: smaller;">Dokumen ini di cetak melalui <b id="url" style="color: red !important"> </b></i>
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