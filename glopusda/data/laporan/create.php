<?php
	 if ($_SERVER['REQUEST_METHOD'] != 'POST') {
	   exit;
	 }

	if(isset($_POST['data']) && $_POST['data']!='') {

        header('Content-Type: text/plain');

		  $data = $_POST['data'];

		  file_put_contents($data['idlap'].'.json', json_encode($data));

		  $jsonFile = file_get_contents($data['idlap'].'.json');

		  $array = json_decode($jsonFile, true);

		  $a = array('idlap' => $array['idlap'], 'nama' => $array['nama']);

		  $json = json_encode($a);

		  print($json);

		  exit();

    } else {

        exit;
    }

  

?>