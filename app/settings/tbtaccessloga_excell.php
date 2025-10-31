<?php
	
//error_reporting(0);
set_time_limit(0);
$konprocess=mysqli_connect("localhost","root","");
mysqli_select_db($konprocess,'hr_hrms_rider');

	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="border: 1px solid #666; $bbs";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$bgtd="background: #EDBB99;";
	$bgtdtotal="background: #C0C0C0;";
	$bgtdbatas="background: #FFFFFF;";
	#FFFFFF
	
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";

	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">USER ID</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">NIK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw height: 25px;\">Full Name</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Division</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Department</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Category</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Date</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Time</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">FK</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Mode</td>	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">NID</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Update</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Username</td>
				
			</tr>";
			$fh = @fopen("empid_export_accesslg_".getMyCookies('keico_username').".txt", 'r');
			$theData = @fread($fh, @filesize("empid_export_accesslg_".getMyCookies('keico_username').".txt"));
			@fclose($fh);
		
if(!empty($theData)){
	$num=0;
	$max_receive="";
}

// echo "90 =>".$theData."<br/>";
//EXPLODE TANGGAL
$date_ex=explode(">_<",$theData);
$theData=trim($date_ex[0]);

$Arr_ex=explode(",",$theData);
$Arr_Uniq=array_unique($Arr_ex);
$Juml_arr=max(array_keys($Arr_Uniq));

//echo "90 =>".$Juml_arr."<br/>";

$emp_arr="`tbempinfa`.`empid` IN ( ";
// echo count($Juml_arr);
for($AA=1;$AA<=$Juml_arr;$AA++){
	if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
		$emp_arr.=",";
	}
	$empidx=$Arr_Uniq[$AA];
	
	list($empid,$datet,$timet,$fk,$mode,$nid,$updateid,$username)=explode("v",$empidx);
	//echo "97 =>".$empid." ".$datet." ".$timet." ".$fk." ".$mode." ".$nid."<br/>";
	$emp_arr.="'".$empid."'";
//}
//$emp_arr.=")";
	
			
	$query="SELECT * FROM `tbempinfa` WHERE empid=".$empid." ORDER BY `deptid` ASC,`firstname` ASC";
	
	//echo $query;//exit;
	$mysql=mysqli_query($konprocess,$query);
	while($r=mysqli_fetch_array($mysql,MYSQLI_ASSOC)){
		$noUrut++;
		list($dvid,$dvname)=explode(",",$r["divisionid"]);
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($poid,$poname)=explode(",",$r["positionid"]);
		list($ctid,$ctname)=explode(",",$r["empcatid"]);
		list($stsid,$stsname)=explode(",",$r['empstsid']);
		list($taxid,$taxname)=explode(",",$r['maritalcid']);
		$empid=$r["empid"];		
		// echo "98 ->".$empid."<br/>";
		
		$output.="
			<tr>
				<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
				<td align=\"middle\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				<td align=\"middle\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["firstname"]." ".$r["midname"]." ".$r["lastname"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $dvname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $dpname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $ctname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $datet. "</td>
				<td align=\"left\" style=\"$brtb\">" . $timet. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $fk. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $mode. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $nid. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $updateid. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $username. "</td>
			</tr>";
		//}
	}	

}
$emp_arr.=")";
	
	//$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	//header("Content-Disposition: attachment; filename=Access log" . $timefile . ".xls");
	header("Content-Disposition: attachment; filename=Access log.xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;

