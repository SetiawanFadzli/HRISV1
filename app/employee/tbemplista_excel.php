<?php
	
error_reporting(0);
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
	$username=getMyCookies('keico_username');
	$periode=getMyCookies('periode');
	$grpreport=getMyCookies('grpreport');
	
	
	
	// echo "empi ".$empid;exit;
	
	
	
	// echo $DT1."--".$DT2;
	// EXIT;
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">USER ID</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">NIK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw height: 25px;\">Full Name</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Division</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Department</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Position</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Category</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Status</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Active</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Join Date</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Active Date</td>	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Gender</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Mariage Sts</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Child</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Birth Date</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Birth Place</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Religion</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Permanent Address</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">KTP</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">NPWP</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Tax Sts</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS TK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS KES</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Length of Service</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Age</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Current Address</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">No HP</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Email</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">JSHK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Asuransi</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Foto</td>
				
			</tr>";
			$fh = @fopen("empid_export_alldata_".getMyCookies('keico_username').".txt", 'r');
			$theData = @fread($fh, @filesize("empid_export_alldata_".getMyCookies('keico_username').".txt"));
			@fclose($fh);
		
if(!empty($theData)){
	$num=0;
	$max_receive="";
	
	// $lines=@explode("", $theData);
}

// echo "90 =>".$theData."<br/>";
//EXPLODE TANGGAL
$date_ex=explode(">_<",$theData);
$theData=trim($date_ex[0]);

$Arr_ex=explode(",",$theData);
$Arr_Uniq=array_unique($Arr_ex);
$Juml_arr=max(array_keys($Arr_Uniq));

// echo "43 =>".$Juml_arr."<br/>";
$emp_arr="`tbempinfa`.`empid` IN ( ";
for($AA=1;$AA<=$Juml_arr;$AA++){
	if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
		$emp_arr.=",";
	}
	$empid=$Arr_Uniq[$AA];
	$emp_arr.="'".$empid."'";
}
$emp_arr.=")";
	
			
	$query="SELECT * FROM `tbempinfa` WHERE ".$emp_arr." ORDER BY `deptid` ASC,`firstname` ASC";
	
	// echo "101 =>".$query."<br/>";
// exit;	
	// echo $query;exit;
	$gt_perrecord=0;	
	$deptidfilter="";	
	$gtot_ot=0;
	$gtot_val_ot=0;
	$gtot_day_tran=0;
	$gtot_val_tran=0;
	$gtot_day_meal=0;
	$gtot_val_meal=0;
	$gtot_gt_record=0;
	$noUrut=0;		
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
		$npwp=$r["taxid"];
		$bpjstk=$r["jamsostek"];
		$bpjskes=$r["bpjs"];
		
		$sqlquery="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
		$Rquery=mysqli_query($konprocess,$sqlquery);
		$data=mysqli_fetch_array($Rquery,MYSQLI_ASSOC);
		list($jkid,$jkname)=explode(",",$data["genderid"]);
		list($stsid,$stsname)=explode(",",$data["maritalid"]);
		list($religid,$religname)=explode(",",$data["relid"]);
		$child=$data["numofchild"];
		$birthplace=$data["hometown"];
		$birthdate=$data["birthday"];
		$address=$data["address1"];
		$ktp=$data["citizenid"];
		list($stid,$stname)=explode(",",$r['empstsid']);
		
		if(file_exists("image/picture/employee/".$empid.".jpg")){
			$adafoto="Available";
		}else{
			$adafoto="Not Available";
		}
		
		$output.="
			<tr>
				<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
				<td align=\"middle\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				<td align=\"middle\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["firstname"]." ".$r["midname"]." ".$r["lastname"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $dvname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $dpname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $poname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $ctname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $stname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["empactive"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r["pointofdate"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r["hiredate"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $jkname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $stsname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $child. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $birthdate. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $birthplace. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $religname. "</td>
				<td align=\"left\" style=\"$brtb\">" . $address. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $ktp. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $npwp. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $taxname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $bpjstk. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $bpjskes. "</td>
				<td align=\"middle\" style=\"$brtb\">" . hitung_umur($r["hiredate"]). "</td>
				<td align=\"middle\" style=\"$brtb\">" . hitung_umur($data["birthday"]). "</td>
				<td align=\"middle\" style=\"$brtb\">" . $data['address2']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $data['homehp']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $data['email']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r['JSHK']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r['Asuransi']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $adafoto. "</td>
			</tr>";
		
	}	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=Master Employee" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
	
function hitung_umur($tanggal_lahir) {
	if($tanggal_lahir=="0000-00-00" || $tanggal_lahir==""){
		return "";
	}else{
		list($year,$month,$day) = explode("-",$tanggal_lahir);
		$year_diff  = date("Y") - $year;
		$month_diff = date("m") - $month;
		$day_diff   = date("d") - $day;
		
		if ($month_diff < 0){
			$month_diff=date("m")+ 12;
			$month_diff = $month_diff-$month;
			$year_diff--;
		}elseif (($month_diff==0) && ($day_diff < 0)){
			$year_diff--;
		}
		return $year_diff." Years ".$month_diff. " Months";
	}
}
