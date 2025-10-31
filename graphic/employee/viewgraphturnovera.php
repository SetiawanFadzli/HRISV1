<?php	
	include "function_file/function_getsys.php";
	

	getSystem();

	
	$username=getMyCookies("keico_username");
	$company=getMyCookies("companyid");
	
	$query="select min(`hiredate`) as `tahunmin` from `tbempinfa`";
	if(strtolower($DBTYPE)=="sql server"){
		$query = convert_query($query, 1);
	}else{
		$query = $query;	
	}
	
	$mysql=sql_query($query);	
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	if ($r){
		$min_thn=substr($r['tahunmin'],0,4);
	}
	
	
	/*$tahun=$_GET['thn'];
	$to=$_GET['to'];
	for($i=1;$i<=count($tahun);$i++){		
		$thn[$i]=$tahun[$i];
		$turnover[$i]=$to[$i];
	}
	*/
	
	
	$max_thn=date('Y');
	$min_thn=2017;//$max_thn - 7;
	
	$n=0;
	
	
	
	for($i=$min_thn;$i<=$max_thn;$i++){		
		$n++;
		$thn[$n]=$i;		
		$thn_prev=$i - 1;
		
		//tahun sebelumnya
		if ($n==1){
			$ttlemp_prev_thn[$n]=438;//$drcheck['totaljoin'];
		}else{
			$ttlemp_prev_thn[$n]=$totalemp[$n-1];// - $ttlemp_exit_thn[$n-1];
		}
		
		//total join karyawan
		$str="SELECT empid,hiredate from `tbempinfa` where date_format(`hiredate`,'%Y')='$i'";			
		$str="SELECT count(*) as total from `tbempinfa` where date_format(`hiredate`,'%Y')='$i'";	
		
		$dr=sql_query($str);
		$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);

		if ($drcheck['total']>0){
			$ttlemp_join_thn[$n]=$drcheck['total'];
		}
		//echo "join ".$str." JUMLAH ".$ttlemp_join_thn[$n]."<br>";		
		/*
		while($drcheck=sql_fetch_array($dr,MYSQLI_ASSOC)){
			//cek ke tabel tbpayprocessa
			$sql="select count(*) as total from tbpayprocessa where empid='".$drcheck['empid']."' AND (DATE_FORMAT(`datefr` ,  '%Y' ) =  '$i' or DATE_FORMAT(`datetl` ,  '%Y' ) =  '$i')";
			 //echo $sql."<br>";
			
			$cek1=sql_query($sql);
			$far1=sql_fetch_array($cek1,MYSQLI_ASSOC);
			
			if ($far1['total']>0){
				$ttlemp_join_thn[$n]++;
			}
		}
		*/

		//resign		
		//$str="SELECT empid,resigndate from `tbempinfa` where date_format(`resigndate`,'%Y')='$i'";			
		$str="SELECT count(*) as total from `tbempinfa` where date_format(`resigndate`,'%Y')='$i'";			
		$dr=sql_query($str);
		$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
		if ($drcheck['total']>0){
			$ttlemp_exit_thn[$n]=$drcheck['total'];
			// echo "==>total ".$far1['total']." jumlahnya ".$ttlemp_join_thn[$n]."<br>";
		}
		//echo "resign ".$str." JUMLAH ".$ttlemp_exit_thn[$n]."<br>";		
		/*
		while($drcheck=sql_fetch_array($dr,MYSQLI_ASSOC)){
			//cek ke tabel tbpayprocessa
			$sql="select count(*) as total from tbpayprocessa where empid='".$drcheck['empid']."' AND (DATE_FORMAT(`datefr` ,  '%Y' ) =  '$i' or DATE_FORMAT(`datetl` ,  '%Y' ) =  '$i')";
			// echo $sql;
			$sql2='';
			$cek1=sql_query($sql);
			$far1=sql_fetch_array($cek1,MYSQLI_ASSOC);
			
			if ($far1['total']>0){
				$ttlemp_exit_thn[$n]++;
				// echo "==>total ".$far1['total']." jumlahnya ".$ttlemp_join_thn[$n]."<br>";
			}
		}*/
		
		
		$totalemp[$n]=($ttlemp_prev_thn[$n] + $ttlemp_join_thn[$n]) - $ttlemp_exit_thn[$n];
		
		if ($totalemp[$n] == 0 && $ttlemp_exit_thn[$n] == 0){
			$turnover[$n]=0;
		}else{
			$turnover[$n]=round((intval($ttlemp_exit_thn[$n]) * 100) / $ttlemp_prev_thn[$n]);//$totalemp[$n]);
		}

		//echo "niali ".$n." to ".$turnover[$n]."<br>";
		$retention[$n]=100-$turnover[$n];
	}
	//die;
	
	$cek=0;
	for ($i=1; $i <=$n; $i++){			
		if (($turnover[$i]+0) > 0){
			$cek=1;			
		} 
	}
	
	
	echo "<graph caption='Percentage Of Employees Turnover' xAxisName='Year' yAxisName='Percentase' numberPrefix=''>";
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
		
	for ($i=1;$i<=$n;$i++) {		
		echo "<set name='$thn[$i]' value='$turnover[$i]' color='$colors[$i]' />";
	}
			  
	echo "</graph>";
?>