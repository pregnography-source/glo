<?php
	 if ($_SERVER['REQUEST_METHOD'] != 'POST') {
	   exit;
	 }

	if(isset($_POST['data']) && $_POST['data']!='') {

        header('Content-Type: text/plain');

		  $data = $_POST['data'];
		  
            If (unlink($data.'.json')) {
                
              print('Data pelanggan '.$data.' berhasil dihapus!');
              
            } else {
                
             print('Error : Gagal menghapus data');
             
            }

		  exit();

    } else {

        exit;
    }

  

?>