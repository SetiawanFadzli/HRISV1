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
	
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\"  style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">TANGGAL</td>
				<td align=\"center\"  style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">NAMA PEMAKAI</td>
			</tr>";
	$toolid=$_GET['toolid'];		
	$query="SELECT * FROM `tbtpemakaia` WHERE `toolid`='$toolid'";
	$noUrut=0;		
	$mysql=mysqli_query($konprocess,$query);
	
	while($r=mysqli_fetch_array($mysql,MYSQLI_ASSOC)){
		$noUrut++;
		
		$S_pemakai_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$r['empid']."'";
		$Q_pemakai_empid=mysqli_query($konprocess,$S_pemakai_empid);
		$D_pemakai_empid=mysqli_fetch_array($Q_pemakai_empid,MYSQLI_ASSOC);
		$name_pemakai=$D_pemakai_empid['firstname']." ".$D_pemakai_empid['midname']." ".$D_pemakai_empid['lastname'];
		
		if(trim($name_pemakai)==""){
			if($D_pemakai_empid['divisionid']<>""){
				$name_pemakai=$D_pemakai_empid['divisionid'];
			}
			if($D_pemakai_empid['deptid']<>""){
				$name_pemakai=$D_pemakai_empid['deptid'];
			}
			if($D_pemakai_empid['positionid']<>""){
				$name_pemakai=$D_pemakai_empid['positionid'];
			}
			if($D_pemakai_empid['category']<>""){
				$name_pemakai=$D_pemakai_empid['category'];
			}
			
			if($D_pemakai_empid['divisionid']=="" && $D_pemakai_empid['deptid']=="" && $D_pemakai_empid['positionid']=="" && $D_pemakai_empid['category']==""){
				$name_pemakai="ALL";
			}
		}
		
		$output.="
			<tr>
				<td align=\"middle\" style=\"$brtbs $fs\">".strtoupper($r['date_pemakai'])."</td>
				<td align=\"middle\" style=\"$brtbs $fs\">".strtoupper($name_pemakai)."</td>
			</tr>";
	}
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	$S_equipment="SELECT * FROM `tbequipment` WHERE `toolid`='".$toolid."'";
	$mysql=mysqli_query($konprocess,$S_equipment);
	$data_equipment=mysqli_fetch_array($mysql,MYSQLI_ASSOC);
	
	header("Content-Disposition: attachment; filename=PEMAKAI-" . $data_equipment['toolname'] . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
	

