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
	
	$thn2=date("Y")-2;
	$thn1=date("Y")-1;
	$thn=date("Y");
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
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Active</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Terbit Cuti</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">MK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Sisa Cuti $thn2 </td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Sisa Cuti $thn1 </td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Sisa Cuti $thn </td>
			</tr>";
			
	$now=date("Y-m-d");
	$WHERE="  (`resigndate`>='$now' OR `resigndate`='') AND (`empstsid`<>'3,Harian Lepas') AND (`empactive`='Active')";
	$query="SELECT * FROM `tbempinfa` where ".$WHERE;
		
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
		
		$empid=$r["empid"];
		list($dvid,$dvname)=explode(",",$r["divisionid"]);
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($poid,$poname)=explode(",",$r["positionid"]);
		list($ctid,$ctname)=explode(",",$r["empcatid"]);
		list($stid,$stname)=explode(",",$r['empstsid']);
		
		$empsts=$r['empstsid'];
		$empstsidx=explode(",",$r['empstsid']);
		$empstsid=$empstsidx[1];
		//$hire=substr($r['hiredate'],-5,5);
		if($empstsid=="Permanent") { 
			$joindt=$r['hiredate']; //
			$hire=substr($joindt,-5,5);
							
		}elseif($empstsid=="Contract") {
			$joindt=$r['pointofdate'];
			$hire=substr($joindt,-5,5);
			$leavedt=date('Y')."-".$hire;	
		}
		
		//masa kerja karyawan
		$mk=0;
		if(!isset($joindt)){$joindt="";}
		if($joindt<>""){
			$diff  = date_diff(date_create($joindt), date_create($leavedt));
			$mk=$diff->y;
		}
			
		$dtold=date("Y")-2;
		$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
		//echo "543 ".$str."<br>";
		$sql=mysqli_query($konprocess,$str);
		$data=mysqli_fetch_array($sql,MYSQLI_ASSOC);
		$leavelast2yearremainnow=$data['rest']; //sisa cuti 2tahun lalu
		$leavelast2yearremainnow=($leavelast2yearremainnow<0)?"":$leavelast2yearremainnow;
		
		$dtold=date("Y")-1;
		$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
		//echo "543 ".$str."<br>";
		$sql=mysqli_query($konprocess,$str);
		$data=mysqli_fetch_array($sql,MYSQLI_ASSOC);
		$leavelast1yearremainnow=$data['rest']; //sisa cuti di tahun lalu
		$leavelast1yearremainnow=($leavelast1yearremainnow<0)?"":$leavelast1yearremainnow;
		
		$dtold=date("Y");
		$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
		//echo "564 ".$str."<br>";
		$sql=mysqli_query($konprocess,$str);
		$data=mysqli_fetch_array($sql,MYSQLI_ASSOC);
		$leavethisyearremainnow=$data['rest'];//6-$leavethisyearbeused;
		$leavethisyearremainnow=($leavethisyearremainnow<0)?"":$leavethisyearremainnow;
		
		$output.="
			<tr>
				
				<td align=\"right\" style=\"$brtb $fs\">" . $empid . "</td>
				<td align=\"right\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["firstname"]." ".$r["midname"]." ".$r["lastname"] . "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dvname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dpname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $poname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $ctname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $stname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $r["empactive"]. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $leavedt. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $mk. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $leavelast2yearremainnow. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $leavelast1yearremainnow. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $leavethisyearremainnow. "</td>
			</tr>";
		
	}	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=Master Leave" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
