<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
include "function_file/function_leaveprocess.php";
mysql_connect("localhost","root","hastings");
mysql_select_db("hr_hrms_bahtera");


	$skr=date('Y-m-d');	
	$strleaveprocess="01-01";//perhitungan cuti setiap 1 januari setiap tahunnya
	$strdayprocess=substr($strleaveprocess,0,strlen($strleaveprocess)-strlen(strstr($strleaveprocess,"-")));
    $strdayprocess =sprintf("%02d", $strdayprocess);
    $strmonthprocess = substr($strleaveprocess,3,3);
    $datelastyear =date('Y-m-d');	
	$datbefyear= date("Y-m-d",mktime(0, 0, 0, date("m")-1 , date("d"), date("Y")));
	
	//Perhitungan lahir cuti tahunan / annual leave birth calculation	
	$awaltahun='no';
	$sql="select* from tbempinfa where `resigndate`>='$skr' and (`leaveupdate` is null or `leaveupdate`<='$skr')";	
	$mysql=mysql_query($sql);			
	while($rr=mysql_fetch_array($mysql, MYSQLI_ASSOC)){			
		if(substr($rr['hiredate'],5,5)==substr($skr,5,5)){//ulang tahun			
			$strsql="select datediff('$datelastyear', `hiredate`) as `selisih`, `empid`, `hiredate`, 
				`leavecredits`, `leaveupdate`, `maxcredits`	from `tbempinfa` where empid='".$rr['empid']."'";			
			calculationleave();
		}
		
	}
	
	If (substr($datelastyear,5,5) =="01-01") {//Update jatah cuti hanya awal tahun saja 1 januari
		$awaltahun='yes';
		// echo "masuk cek JNAUARY<br>";
		$strsql="select datediff('$datelastyear', `hiredate`) as `selisih`, `empid`, `hiredate`, 
				`leavecredits`, `leaveupdate`, `maxcredits`	from `tbempinfa`";
		calculationleave();
	}
	
	If (substr($datelastyear,5,5) =="07-01") {//Update reset cuti tahun lalu
		//cek yang mengurangi cuti
		$cuti='';
		$sql="select * from tbtleavea where reduceleave='1'";
		$mysql=mysql_query($sql);			
		while($rr=mysql_fetch_array($mysql, MYSQLI_ASSOC)){			
			if ($cuti<>''){
				$cuti.=" or ";
			}
			$cuti.="`leaveid`='".$rr['leaveid'].",".$rr['leavename']."'";
		}
		
		$sql="select* from tbempinfa where `resigndate`>='$skr' and (`leaveupdate` is null or `leaveupdate`<='$skr')";	
		$mysql=mysql_query($sql);			
		while($rr=mysql_fetch_array($mysql, MYSQLI_ASSOC)){			
			$during=0;
			$sqlcek="select* from tbaleavea where `empid`='".$rr['empid']."' and `datet` between '".date('Y')."-01-01' and '".date('Y')."-06-30' and (".$cuti.") and `approved`='c' and `approved2`='c'";				
			$mysqlc=mysql_query($sqlcek);						
			while($rrc=mysql_fetch_array($mysqlc, MYSQLI_ASSOC)){			
				$during+=$rrc['during'];	
			}
			
			if ($during<=$rr['leavecreditsold']){
				$hasila=$rr['leavecreditsold']-$during;			
			}
			
			$updleave=$rr['leavecredits']-$hasila;						
			$str="update tbempinfa set `leavecredits`='".$updleave."',`leavecreditsold`='' where `empid`='".$rr['empid']."'";			
			$mysql1=mysql_query($str);		
		}	
	}
	
	
?>
