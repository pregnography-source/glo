
<!DOCTYPE html>
<head>
  <title>Cetak Laporan | CV RAYYAN FARIZ ABADI</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="icon" href="../../dk.png">

  <style type="text/css">
    .panel-default {
        max-width: 50%;
        margin-left: auto;
        margin-right: auto;
        min-width: 400px;
    }
  </style>
</head>
<body> 
 
<div class="container">
  <h2 class="text-center"><i class="fas fa-print"></i> Cetak laporan</h2>

  <div class="panel panel-default">
    <br>
    <?php 

          if(isset($_GET['id']) && $_GET['id']!='') {

            $id = $_GET['id'];

            if(file_exists($id.'.json') && is_file($id.'.json') && is_readable($id.'.json')) {

              $jsonFile = file_get_contents($id.'.json');

              $array = json_decode($jsonFile, true);

              $datatable = $array['order'];

              $jumlah = 0;

          for ($i=0; $i < count($datatable); $i++) {

            $jumlah = $jumlah+$datatable[$i]["JUMLAH"];
            
          }

              ?>
        <ul>
          <li>
            <p class="text-left">ID : <?php echo $array["idlap"]; ?></p>
          </li>
          <li>
            <p class="text-left"><?php echo $array["nama"]; ?></p>
          </li>
          <li>
            <p class="text-left">Jumlah : Rp. <?php echo number_format($jumlah,0,',','.'); ?></p>
          </li>
        </ul>
  
  <hr>
    <div class="panel-body">
      <div class="list-group">
        
              <!--<a href='<?php echo '#print.php?spj=kwi&id='.$id ?>' class="list-group-item list-group-item-action" target="_blank"><i class="fas fa-print"></i> Kwitansi</a>-->
              <a href='<?php echo 'print.php?spj=po&id='.$id ?>' class="list-group-item list-group-item-action" target="_blank"><i class="fas fa-print"></i> Purchase Order</a>
              <a href="<?php echo 'print.php?spj=inv&id='.$id ?>" class="list-group-item list-group-item-action" target="_blank"><i class="fas fa-print"></i> Invoice</a>
              <a href="<?php echo 'print.php?spj=spk&id='.$id ?>" class="list-group-item list-group-item-action" target="_blank"><i class="fas fa-print"></i> SPK</a>
              <a href="<?php echo 'print.php?spj=bast&id='.$id ?>" class="list-group-item list-group-item-action" target="_blank"><i class="fas fa-print"></i> BAST</a>

              <?php

            }

          }

        ?>
      
    </div>
    </div>
  </div>
</div>

</body>
</html>
