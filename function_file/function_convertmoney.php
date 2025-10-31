<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
  	function convertRp($idmoney, $valmoney, $dateconv){
	  	// $query="select `conversi`, `currvalue` from `tbtcurrencya` where `datefr` <= '$dateconv' 
				// and `datetl` >= '$dateconv' and `currid`='$idmoney'";
				
		$query="select * from tbtcurrencya where currid='".$idmoney."' and '".$dateconv."' between `datefr` and `datetl` order by datefr desc";
	  	$query2="select [conversi], [currvalue] from [dbo].[tbtcurrencya] where [datefr] <= '$dateconv' 
				and [datetl] >= '$dateconv' and [currid]='$idmoney'";
				
				// echo "cek ".$query."<br>";
	  	$consql=sql_query($query);
	  	$rcon=sql_fetch_array($consql, MYSQLI_ASSOC);
		if($rcon){
			$valmoney=($valmoney / $rcon['conversi']) * $rcon['currvalue'];
			$kursvalue=$rcon['simbol']." ".$rcon['conversi']." = Rp ".$rcon['currvalue'];	
			$kurssimbol=$rcon['simbol'].'.   ';
	  	}else{
		  $valmoney=0;  
		  $kursvalue=0;
		  $kurssimbol='Rp.';
	  	}
	    $stat[1]=$valmoney;
		$stat[2]=$kursvalue;
		$stat[3]=$kurssimbol;
	 	return $stat;
  	}
  
  	function convertOther($idmoney, $valmoney, $dateconv){
	  	// $query="select `conversi`, `currvalue` from `tbtcurrencya` where `datefr` <= '$dateconv' 
				// and `datetl` >= '$dateconv' and `currid`='$idmoney'";
				
		$query="select * from tbtcurrencya where currid='".$idmoney."' and '".$dateconv."' between `datefr` and `datetl` order by datefr desc";
		// echo $query."<br>";
	  	$query2="select [conversi], [currvalue] from [dbo].[tbtcurrencya] where [datefr] <= '$dateconv' 
				and [datetl] >= '$dateconv' and [currid]='$idmoney'";
	  	$consql=sql_query($query);
	  	$rcon=sql_fetch_array($consql, MYSQLI_ASSOC);
	  	if($rcon){
			// echo "hitung ".$rcon['conversi'] ."* ( ".$valmoney ."/". $rcon['currvalue'].")<br>";
		  	$valmoney=$rcon['conversi'] * ($valmoney / $rcon['currvalue']);
			// echo "hasil ".$valmoney ."<br>";
			
			$kursvalue=$rcon['simbol']." ".$rcon['conversi']." = Rp ".$rcon['currvalue'];	
			$kurssimbol=$rcon['simbol'].'.   ';
	  	}else{
		  	$valmoney=0; 
			$kursvalue=0;	
			$kurssimbol='Rp.';
	  	}
	  
	 	$stat[1]=$valmoney;
		$stat[2]=$kursvalue;
		$stat[3]=$kurssimbol;
	 	return $stat;
  	}
?>
