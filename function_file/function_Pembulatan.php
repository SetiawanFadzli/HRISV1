<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	function Pembulatan($angka){
	   	$kelipatan = 100;
	   	$sisa = $angka % $kelipatan;
	   	if ($sisa < 50) {
			$hasilBulat = $angka - $sisa;
	   	} else {
			$kekurangan = $kelipatan - $sisa;
			$hasilBulat = $angka + $kekurangan;
	  	}
	   
	  	floor($hasilBulat);
	  
	 	 return $hasilBulat;
	} 
