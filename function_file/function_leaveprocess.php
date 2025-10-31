
<?php
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");

function leaveprocess(){
	$now=date('Y-m-d');	
	
	$sql="select* from tbempinfa where `resigndate`>='$skr' and (`leaveupdate` is null or `leaveupdate`<='$skr')";	
	$mysql=mysql_query($sql);			
	while($rr=mysql_fetch_array($mysql, MYSQLI_ASSOC)){			
		if(substr($rr['hiredate'],5,5)==substr($skr,5,5)){//ulang tahun			
			$strsql="select datediff('$datelastyear', `hiredate`) as `selisih`, `empid`, `hiredate`, 
				`leavecredits`, `leaveupdate`, `maxcredits`	from `tbempinfa` where empid='".$rr['empid']."'";			
			calculationleave();
		}
		
	}
	
}
function calculationleave(){
	global $strsql;
	global $datelastyear;
	global $awaltahun;
	
	$mysql=mysql_query($strsql);		
	
	while($r=mysql_fetch_array($mysql, MYSQLI_ASSOC)){	
		  $leavecredit=0;
		  $leaveadd=0;		 
          
		  If (!empty($r["hiredate"])){		
			  if (($r["selisih"]/365) >= 1){//kalau sudah dapat setahun baru dapat hak cuti					
				  if ($r["leaveupdate"]<=$datelastyear){//update untuk yang bulanan juga ya				
					$empid=$r["empid"];
					
					$leavecredit = $r['leavecredits'];					
					$leaveupdate=$r['leaveupdate']==''?"2003-01-01":$r['leaveupdate'];
					$jd2 = date("Y")."-".date("m")."-".date("d"); //Shiroi before
					$monthdiff=floor(dateDiff("-",$leaveupdate,$jd2)/30);
					
					//set default
					$annualeave = $r["annualeave"]==''?"12":$r["annualeave"];
					$maxcredits=$r["maxcredits"]==''?"24":$r["maxcredits"];
					
					// If ($monthdiff >= 12) {
					if ($awaltahun=='yes'){
						$leaveadd = $annualeave;
						$leavecredit = $leavecredit + $leaveadd;
					/*}else{				  
						$leavecredit = $leavecredit + $monthdiff;*/
					}
					
					If ($leavecredit > $maxcredits) {
						$leavecredit = $maxcredits;
					}
					
					// echo "empid ".$empid." nn ".$annualeave." lc ".$leavecredit." monthdiff ".$monthdiff." awalatahun ".$awaltahun."<br>";
					
					if ($awaltahun=='yes'){
						//pindahkan leavecredit yang sekarang ke old
						$str="update tbempinfa set `leavecreditsold`='".$r['leavecredits']."' where `empid`='$empid'";
						// echo $str."<br>";
						$hasil=mysql_query($str);   
					}
					If ($leavecredit != $r["leavecredits"]) {//edit
						$strsql="update `tbempinfa` set `leavecredits`='$leavecredit',	`leaveupdate`=now(), 
								`annualleave`='$annualeave', `maxcredits`='$maxcredits' where `empid`='$empid'";						
						$hasil=mysql_query($strsql);   
					}else{
						$strsql="update `tbempinfa` set `tbempinfa`.`leaveupdate`=now() where 
								`tbempinfa`.`empid`='$empid'";							
						$hasil=mysql_query($strsql);   
					}//endif		 
				  }//endif
			  }//endif
		   }//endif
	}//end while
}
function dateDiff($dformat,  $beginDate,$endDate){
	$date_parts1=explode($dformat, $beginDate);
	$date_parts2=explode($dformat, $endDate);
	$start_date =gregoriantojd($date_parts1[1],$date_parts1[2], $date_parts1[0]);
	$end_date=gregoriantojd($date_parts2[1],$date_parts2[2], $date_parts2[0]);
	
	return $end_date - $start_date; 
}
