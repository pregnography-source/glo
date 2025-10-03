<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>PO <?php echo $array["idlap"]; ?></title>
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
            <div class="invoice-col right">
                <strong style="font-size: 18px !important;">Purchase order (PO)</strong>
            </div>
            <div class="invoice-col">
               <strong>Pembeli</strong>
               <address class="small-text">
                  ( <?php echo $array["npsn"]; ?> )
                  <?php echo $array["nama"]; ?><br />
                  <?php echo $array["alamat"] .', '. $array["kec"]. '<br />'. $array["kab"] . ', '. $array["prop"] . ' ,'. $array["pos"]; ?>
               </address>
            </div>
         </div>
         <div class="row">
            <div class="invoice-col right">
                <strong>No PO</strong><br>
               <span class="small-text">
               NO : PO<?php echo $array["idlap"]; ?><br><br>
               </span>
            </div>
            <div class="invoice-col">
               <strong>Tanggal PO</strong><br>
               <span class="small-text">
               <?php echo $array["tgl_po"]; ?><br><br>
               </span>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h3 class="panel-title"><strong>Item Pesanan</strong></h3>
            </div>
            <div class="panel-body">
               <div class="table-responsive">
                  <table class="table table-condensed">
                     <thead>
                        <tr>
                           <td><strong>No</strong></td>

                           <td><strong>Nama Barang</strong></td> 
                           
                           <td><strong>Merek</strong></td>

                           <td><strong>Qty</strong></td>

                           <td><strong>Harga</strong></td>

                           <td width="10%" class="text-right"><strong>Jumlah</strong></td>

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
                           
                           <td><?php echo $datatable[$i]["MEREK"];?></td>
                           
                           <td><?php echo $datatable[$i]["QTY"];?></td>

                           <td><?php echo number_format($datatable[$i]["HARGA"],0,',','.');?></td>

                           <td width="10%" class="text-right"><?php echo number_format($datatable[$i]["JUMLAH"],0,',','.');?></td>
                        </tr>
                        <?php
               }
                  
               ?>
               
               <?php
                        
                        if(!empty($array["ppn"])){
                            
                            $ppn = preg_replace("/[^0-9]/", "", $array["ppn"]);
                            
                            
                        };
                            
                        if(!empty($array["pph"])){
                                
                            $pph = preg_replace("/[^0-9]/", "", $array["pph"]);
                            
                        };
                        
                        ?>

                        <tr>
                           <td class="total-row text-right" colspan="5"><strong>Sub Total</strong></td>
                           <td class="total-row text-right"><strong>Rp.<?php echo number_format(($jumlah - $ppn),0,',','.');?></strong></td>
                        </tr>
                        
                        <?php if(!empty($ppn)){
                        ?>
                        <tr>
                           <td class="total-row text-right" colspan="5"><strong>PPN</strong></td>
                           <td class="total-row text-right"><strong>Rp.<?php echo number_format($ppn,0,',','.');?></strong></td>
                        </tr>
                        <?php
                        
                        }; ?>
                        
                        <?php if(!empty($pph)){
                        ?>
                        <tr>
                           <td class="total-row text-right" colspan="5"><strong>PPh</strong></td>
                           <td class="total-row text-right"><strong>Rp.<?php echo number_format($pph,0,',','.');?></strong></td>
                        </tr>
                        <?php
                        
                        }; ?>
                        
                        <tr>
                           <td class="total-row text-right" colspan="5"><strong>Ongkos Kirim</strong></td>
                           <td class="total-row text-right"><strong>Rp. 0,00</strong></td>
                        </tr>
                        <tr>
                           <td class="total-row text-right" colspan="5"><strong>Total</strong></td>
                           <td class="total-row text-right"><strong>Rp.<?php echo number_format($jumlah,0,',','.');?></strong></td>
                        </tr>
                        <tr>
                           <td class="total-row text-right" colspan="6"><strong>Terbilang: <b><?php echo ucwords(terbilang($jumlah));?></strong></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <hr>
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
                        <td class="text-center" style="width: 33%;"><u><?php echo $array["pic"]; ?></u></td>
                     </tr>
                     <tr>
                        <td class="text-center" style="width: 33%;"><?php echo $array["pj"]; ?></td>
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