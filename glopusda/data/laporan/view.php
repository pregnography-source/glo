<?php 
header("Content-Type: text/html");
?>

<!DOCTYPE html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">
<link rel="icon" href="../../dk.png">
<style type="text/css">
  
  body {margin-left: 2em;} 

</style>

<title>Laporan Offline | CV. Bisma Indonesia</title>
  </head>

  <body>
    
    

<div class="container">
  <h2>CV. Bisma Indonesia</h2>
  <hr>
  <p>Laporan Offline CV. Bisma Indonesia</p>                                             
  <div class="table-responsive">          
  <table class="table">
    <thead>
      <tr>
        <th>#</th>
        <th>Id Laporan</th>
        <th>Nama Sekolah</th>
        <th>Tanggal Pembuatan</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>

    <?php

      $dir = ".";

      chdir($dir);

      array_multisort(array_map('filemtime', ($files = glob("*.{json}", GLOB_BRACE))), SORT_DESC, $files);

      $i = 1;

      foreach($files as $filename)
      {

        $jsonFile = file_get_contents($filename);

        $array = json_decode($jsonFile, true);

        $datatable = $array['order'];

        ?>

      <tr>
        <td><?php echo $i++;?></td>
        <td><?php echo "<a target=_blank href=cetak.php?id=".substr($filename, 0,-5).">".substr($filename, 0,-5)."</a>"?></td>
        <td style="word-wrap: break-word; white-space: normal; min-width: 200px;max-width: 200px;"><?php echo $array["nama"] ?></td>
        <td><?php echo date("d F Y", filemtime($filename)) ?></td>
        <td>Selesai</td>
      </tr>
        <?php
      }  
    ?>
<tfoot>
      <tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
      </tr>
    </tfoot>
      
    </tbody>
  </table>
  </div>
</div>

</body>
</html>

  </body>
  </html>