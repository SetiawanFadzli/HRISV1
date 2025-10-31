<?php
	
	error_reporting(0);
	set_time_limit(0);

	$konprocess=mysqli_connect("localhost","root","");
	mysqli_select_db($konprocess,'hr_hrms_rider');

	if(isset($_GET['dt1'])){
		$startdate=$_GET['dt1'];
	}else{
		$startdate='';
	}
	if(isset($_GET['dt2'])){
		$enddate=$_GET['dt2'];
	}else{
		$enddate='';
	}

	//echo "20 ".$startdate." - ".$enddate."<br>";exit;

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
			
			
	$query="SELECT * FROM `tbempinfa` INNER JOIN `tbarawdata` on 
	`tbempinfa`.`empid` = `tbarawdata`.`empid` WHERE `tbarawdata`.`datet` BETWEEN '$startdate' AND '$enddate' 
	ORDER BY `tbarawdata`.`datet` desc, `tbarawdata`.`time` desc";
	
	//echo $query;exit;
	$mysql=mysqli_query($konprocess,$query);
	while($r=mysqli_fetch_array($mysql,MYSQLI_ASSOC)){
		$noUrut++;
		list($dvid,$dvname)=explode(",",$r["divisionid"]);
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($poid,$poname)=explode(",",$r["positionid"]);
		list($ctid,$ctname)=explode(",",$r["empcatid"]);
		list($stsid,$stsname)=explode(",",$r['empstsid']);
		list($taxid,$taxname)=explode(",",$r['maritalcid']);
		$datet=$r["datet"];
		$timet=$r["time"];
		$fk=$r["fk"];
		$mode=$r["mode"];
		$nid=$r["nodeid"];
		$updateid=$r['updateid'];
		$username=$r['username'];
		switch ($mode) {
			case 0:
				$mode	=	"by CD2";
				break;
			case 1:
				$mode	=	"by ID";
				break;
			case 2:
				$mode	=	"by CD";
				break;
			case 3:
				$mode	=	"by ID&CD";
				break;
			case 4:
				$mode	=	"by FP";
				break;
			case 5:
				$mode	=	"by ID&FP";
				break;
			case 6:
				$mode	=	"by CD&FP";
				break;
			case 7:
				$mode	=	"by ID&CD&FP";
				break;
			case 8:
				$mode	=	"Access by Limit Time";
				break;
			case 9:
				$mode	=	"Anti pass back";
				break;
			case 10:
				$mode	=	"Time Zone";
				break;
			case 11:
				$mode	=	"Area";
				break;
		}
		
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


	
	//$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	//header("Content-Disposition: attachment; filename=Access log" . $timefile . ".xls");
	header("Content-Disposition: attachment; filename=Access log.xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;

