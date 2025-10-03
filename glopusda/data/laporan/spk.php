<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>SPK <?php echo $array["idlap"]; ?> </title>
      <link href="css/all.min.css?v=28c19f" rel="stylesheet">
      <link href="css/invoice.css" rel="stylesheet">
      <script src="js/scripts.min.js"></script>
      <link rel="icon" href="../../dk.png">
   </head>
   <body>
      <div class="pull-right btn-group btn-group-sm hidden-print" style="margin-left: 90%;margin-right: auto; position: fixed;">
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
                  <b style="line-height: 1em; font-weight: bold; font-size: 15px; color: blue  !important;">CV. Global Pusaka Persada</b><br>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">Jl. mangli Panti Serut<br></span>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">Kec. Panti Kab. Jember (68153)<br></span>
                  <span style="font-size: 10px; min-width: 20px; font-style: oblique;">globalpustakapersada@gmail.com</span>
               </span>
               </div>
            </div>
         </div>
         <hr style="margin-bottom: 10px !important; margin-top: 0px !important;">
         <table class="table table-bordered">
            <tbody class="bg-default">
               <tr> 
                  <th class="text-center" rowspan="3" colspan="2" style="vertical-align: middle;"> <h4><b>SURAT PERINTAH KERJA (SPK)</b></h4></th> 
                  <td class="text-left" colspan="4">Nama Lembaga: <b><?php echo $array["nama"]; ?></td> 
               </tr>
               <tr> 
                  <td class="text-left" colspan="4">Nomor SPK: <b>SPK/<?php echo $array["idlap"]; ?></b></td> 
               </tr> 
                  <tr><td class="text-left" colspan="4">Tanggal SPK: <?php echo $array["tgl_spk"]; ?></td> 
               </tr>
               <tr> 
                  <td class="text-left" rowspan="2" colspan="2"> Paket Pekerjaan: <br><?php echo $array["tran"]; ?> </td> 
                  
               </tr>
               <tr>  
                  <td class="text-left" colspan="4">SPK ini mulai berlaku efektif terhitung sejak tanggal ditetapkan dan penyelesaian keseluruhan pekerjaan sebagaimana dimaksud dalam SPK ini.</td> 
               </tr>
               <tr>  
                  <td class="text-left" colspan="6">
                     Waktu pelaksanaan pekerjaan: <?php echo $array["tgl_spk"]; ?>
                  </td>  
               </tr>
               <tr> 
                  <th class="text-center" colspan="6">RINCIAN PEKERJAAN</th>  
               </tr>
               <tr>
                  <th class="text-center">NO</th>
                  <th class="text-center">NAMA BARANG</th>
                  <th class="text-center">MEREK</th>
                  <th class="text-center" width="150">HARGA SATUAN</th>
                  <th class="text-center" width="150">JUMLAH (QTY)</th>
                  <th class="text-center" width="150">TOTAL</th>
               </tr>
            </tbody>
            <tbody>
               <?php

               $jumlah = 0;

               for ($i=0; $i < count($datatable); $i++) {

                  $jumlah = $jumlah+$datatable[$i]["JUMLAH"];

                  ?>
               
                 <tr>
                        <td class="text-center"><?php echo $i+1;?></td>
                        <td> <?php echo $datatable[$i]["NAMA BARANG"];?><br></td>
                        <td> <?php echo $datatable[$i]["MEREK"];?><br></td>
                        <td class="text-right"><?php echo number_format($datatable[$i]["HARGA"],0,',','.');?></td>
                        <td class="text-center"><?php echo $datatable[$i]["QTY"];?></td>
                        <td class="text-right"><?php echo number_format($datatable[$i]["JUMLAH"],0,',','.');?></td>
                     </tr>
                     <?php
               }
                  
               ?>
                     
            
         </tbody>
         <tfoot class="bg-default">
                <?php
                        
                        if(!empty($array["ppn"])){
                            
                            $ppn = preg_replace("/[^0-9]/", "", $array["ppn"]);
                            
                            
                        };
                            
                        if(!empty($array["pph"])){
                                
                            $pph = preg_replace("/[^0-9]/", "", $array["pph"]);
                            
                        };
                        
                        ?>
         <tfoot class="bg-default">
                           <tr>
                  <th colspan="4"> 
               </th>
                  <th class="text-right">Sub Total</th>
                  <th class="text-right">Rp.<?php echo number_format(($jumlah - $ppn),0,',','.');?></th>
               </tr>


               
                       <?php if(!empty($ppn)){
                                ?>
                                <tr>
                                  <th colspan="4"> 
                               </th>
                                  <th class="text-right">PPN</th>
                                  <th class="text-right">Rp.<?php echo number_format($ppn,0,',','.');?></th>
                               </tr>
                        
                        <?php
                        
                        }; ?>
                        
                        <?php if(!empty($pph)){
                        ?>
                        
                        <tr>
                                  <th colspan="4"> 
                               </th>
                                  <th class="text-right">PPh</th>
                                  <th class="text-right">Rp.<?php echo number_format($pph,0,',','.');?></th>
                               </tr>
                             
                        <?php
                        
                        }; ?>
               
                <tr>
                  <th colspan="4"> 
               </th>
                  <th class="text-right">Ongkos Kirim</th>
                  <th class="text-right">Rp.0</th>
               </tr>
                           <tr>
                  <th colspan="4"> 
                                 Terbilang : <br/> <b><?php echo ucwords(terbilang($jumlah));?></b>
               </th>
                  <th class="text-right">Total</th>
                  <th class="text-right">Rp.<?php echo number_format($jumlah,0,',','.');?></th>
               </tr>
             
         <tr>
            <td colspan="6"><b>INSTRUKSI PEMBELI </b>  <br>
Penagihan dilakukan setelah penyelesaian pekerjaan yang diperintahkan dalam SPK ini dan dibuktikan dengan <b>Berita Acara Serah Terima.</b></td> 
</tr>
         <tr>
            <td colspan="3" style="width: 50%;" class="text-center"><b>Penjual</b><br>CV. Global Pusaka Persada
               <br>
               <br>
               <br>
               <br>
               <br>
               <br>
               <br>
               <br>
               <u><?php echo $array["nama_pj"]; ?></u><br><?php echo $array["pj"]; ?></td>
            <td colspan="3" style="width: 50%;" class="text-center"><b>Pembeli</b><br/><?php echo $array["nama"]; ?>
               <br>
               <br>
               <br>
               <br>
               <br>
               <br>
               <br>
               <u><?php echo $array["pic"]; ?></u><br>
                            <?php if(empty($array["nip"])){
                                
                                echo $array["jabatan"];
                            
                            } else {
                                
                                echo "NIP. ".$array["nip"];
                            
                            }?>
               </td>
          </tr>

         </tfoot>
      </table>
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