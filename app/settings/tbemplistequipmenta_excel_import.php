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
	$wd4="width: 350px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	// $fd="mso-number-format:\@";
	$username=getMyCookies('keico_username');
	$periode=getMyCookies('periode');
	$grpreport=getMyCookies('grpreport');
	
	
	
	// echo "empi ".$empid;exit;
	
	
	
	// echo $DT1."--".$DT2;
	// EXIT;
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">USER ID</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">NIK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw height: 25px;\">Full Name</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Division</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Department</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Position</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Category</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Status</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Bpjs Tk</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Bpjs Ks</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Insurance</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Jshk</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Percent JHT</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd4 $fw\">Multiplier JHT (ex: UMR / KABAG)</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Percent JP</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd4 $fw\">Multiplier JP (ex: UMR / KABAG)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Percent Kes</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd4 $fw\">Multiplier kes (ex: UMR / KABAG)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd4 $fw\">Date Active (format: MM-YYYY)</td>
			</tr>";
	$now=date("Y-m-d");
	$WHERE="  (`resigndate`>='$now' OR`resigndate`='')";
	$query="SELECT * FROM `tbempinfa` where ".$WHERE;
	
	
	echo $query;exit;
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
		list($stid,$stname)=explode(",",$r['empstsid']);
		$output.="
			<tr>
				
				<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				<td align=\"right\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["firstname"]." ".$r["midname"]." ".$r["lastname"] . "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dvname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dpname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $poname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $ctname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $stname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r["jamsostek"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r["bpjs"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r['Asuransi']. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r['JSHK']. "</td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb\"></td>
				<td align=\"middle\" style=\"$brtb $fs\"></td>
			</tr>";
		
	}	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=Master Insurance.xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
