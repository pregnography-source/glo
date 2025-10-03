<?php
	 if ($_SERVER['REQUEST_METHOD'] != 'POST') {
	   exit;
	 }

	if(isset($_POST['data']) && $_POST['data']!='') {

        header('Content-Type: text/plain');

		  $data = $_POST['data'];

		  file_put_contents($data['idpel'].'.json', json_encode($data));

		  $jsonFile = file_get_contents($data['idpel'].'.json');

		  $array = json_decode($jsonFile, true);

		  $a = array('idpel' => $array['idpel'], 'nama' => $array['nama']);

		  $json = json_encode($a);

		  print($json);

		  exit();

    } else {

        exit;
    }

  

?>