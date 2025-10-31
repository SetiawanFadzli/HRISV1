<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	session_start();
	
	function cekCutOffStart($month,$year){
		$strq = "select * from `hr_pay`.`tbpaycutoffhis` where `month` = '$month' and `year`='$year'";
		$r=sql_query($strq);
		$data=sql_fetch_array($r, MYSQLI_ASSOC);
		
		if ($data){
			$cutin = $data['datefr'];
		}else{
			$cutin = '';
		}
		return $cutin;
	}
	
	function cekCutOffEnd($month,$year){
		$strq = "select * from `hr_pay`.`tbpaycutoffhis` where `month` = '$month' and `year`='$year'";
		$r=sql_query($strq);
		$data=sql_fetch_array($r, MYSQLI_ASSOC);
		
		if ($data){
			$cutout = $data['datetr'];
		}else{
			$cutout = '';
		}
		return $cutout;
	}
?>
