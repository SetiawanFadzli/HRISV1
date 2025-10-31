<?php	
	
	require ("function_file/function_convertmoney.php");	
	include "function_file/function_cookies.php"; 
	require ("function_file/function_terbilang.php");	
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");	
	require ("function_file/function_CekAccess.php");		
	require ("function_file/function_cutoff.php");
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	require ("function_file/function_Pembulatan.php");
	
	require_once ("report/fpdf16/fpdf.php");	
	require_once ("report/fpdf16/fpdf_protection.php");
	// require('report/fpdf16/dash.php');
	
	// error_reporting(0);
	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con, "hr_hrms_rider");
	
	
	error_reporting(0);
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	
	setMyCookies("deptidpay", $deptid);
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");	
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid` like'%$deptid%'";}
	
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	// $sc="SELECT * FROM `tbtcompanya` WHERE companyname='$companyids'";
	$sc="SELECT * FROM `tbtcompanya`";
	// echo "52=>".$sc."<br/>";
	$sqc = mysqli_query($con,$sc);
	$rc= mysqli_fetch_array($sqc,MYSQLI_ASSOC);
	$compaddrs=$rc['address1'];
	// echo "51=>".$compaddrs."<br/>";
	
	$fh = @fopen("empid_report_daily_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_daily_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
			
	if(!empty($theData)){
		$num=0;
		$max_receive="";
		
		// $lines=@explode("", $theData);
	}
	
	//EXPLODE TANGGAL
	$date_ex=explode(">_<",$theData);
	$theData=$date_ex[0];

	$Arr_ex=explode(",",$theData);
	$Arr_Uniq=array_unique($Arr_ex);
	$Juml_arr=max(array_keys($Arr_Uniq));

	// echo "43 =>".$Juml_arr."<br/>";
	$emp_arr="`b`.`empid` IN ( ";
	for($AA=1;$AA<=$Juml_arr;$AA++){
		if($emp_arr<>"`b`.`empid` IN ( "){
			$emp_arr.=",";
		}
		$empid=trim($Arr_Uniq[$AA]);
		$emp_arr.="'".$empid."'";
	}
	$emp_arr.=")";
	
	// echo "78 =>".$emp_arr."<br/>";
	
	$where="";
	// $empid="31001645";
	// $where.=" and (a.`empid`='$empid')";
	$where.=" AND ".$emp_arr;
	
	/*if($_GET['empid']<>""){
		$where.=" and (a.`empid`='$_GET[empid]')";
		
	}*/
	
	if($_GET['category']<>""){
		
		$where.=" and (b.`empcatid`='".$_GET['category']."')";
	}
	
	if(isset($divid)){
		if($divid<>""){
			$where.=" and b.`divisionid`='$divid'";
		}
	}

	if($deptid<>""){
		$where.=" and b.`deptid`='$deptid'";
	}
	
	if(isset($posid)){
		if($posid<>""){
			$where.=" and b.`positionid`='$posid'";
		}
	}
	
	if(isset($wa)){
		if($wa<>""){
			$where.=" and b.`placeofjob`='$wa'";
		}
	}
	
	if(strtolower($_GET['active'])=="active"){
		$where.=" AND (b.`empactive`='Active') ";
	}else{
		$where.=" AND (b.`empactive`='Not Active') ";
	}
	$dtstart=$_GET['datepicker'];
	$dtend=$_GET['datepicker2'];

	$query="SELECT a.`empid`,a.`datem`,b.Resigndate,b.`empactive`,b.NIK,b.`firstname`, b.`midname`, b.`lastname`, 
	b.`empcatid`,b.`divisionid`,b.`deptid`,b.`positionid`,a.`datem_out`,a.`shiftid`,a.`timein`,a.`timeout`,
	a.`totalworking`,a.`normalhour`,a.`late`,a.`splin_early`,a.`splout_early`,a.`splin`,a.`splout`,a.`overtime`,
	a.descr,a.day,b.`empstsid`,a.projectid,a.leaveid,a.`totalworking_bck` 
	FROM ";


	// $query.=" `rpt_dailytsa_fix` a inner join `tbempinfa` b on b.`empid`=a.`empid` where a.`datem` between '$_GET[datepicker]' and '$_GET[datepicker2]'";
	$query.=" `rpt_dailytsa_fix` a inner join `tbempinfa` b on b.`empid`=a.`empid` where a.`datem` between '$dtstart' and '$dtend'";

	$query.="AND ((b.Resigndate ='') OR (b.Resigndate >='$_GET[datepicker]')) ".$where;
	
	$query.=" ORDER BY b.divisionid,b.`deptid`, b.`empid`, a.`datem` ASC";
	
	//echo "130 =>".$query."<br/>";
	// exit;
	// exit;
	
	/*$RS="select * from `tbempinfa`";
	$SS=mysqli_query($con,$RS);
	$QQ=mysqli_fetch_array($SS);
	echo "144=>".$QQ['empid']."<br/>";*/
	
	$sql = mysqli_query($con,$query);
	$r= mysqli_fetch_array($sql,MYSQLI_ASSOC);
	// echo "138=>".$r['empid']."<br/>";
	if ($r['empid']==""){
		// echo "139 => <br/>";
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
				
		$pdf = new FPDF('L','mm', 'A4');		
				
		$pdf->AddPage();
		$noUrut=0;
		
		HEADER_rep();
		
		$sql = mysqli_query ($con,$query);
		$empid_lama="";
		$mnth_lama="";
		while($r = mysqli_fetch_array($sql,MYSQLI_ASSOC)){
			$empid=$r['empid'];
			$noUrut++;
			// echo "149 =>".$empid."<br/>";
			
			$ordpage++;
 			cetak();
			$empid_lama=$empid;
			$mnth_lama=substr($r['datem'],5,2);
			
		}
		footer();
		//echo "98 ".$query."<br>";
	 //exit;
		$pdf->Output();
		$pdf->Close();
		
	}
	
	function HEADER_rep(){
		
		global $username;	
		global $pdf;
		global $r;
		global $companyids;
		global $compaddrs;
		global $dtstart;
		global $dtend;
		
		$pdf->SetMargins(35, 5);
		
		$pdf->SetLineWidth(0.25);			
				
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		
		list($codec,$namac)=explode(",",$companyids);
		list($divid,$divname)=explode(",",$r['divisionid']);
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($ctid,$ctname)=explode(",",$r['empcatid']);
		list($stsid,$stsname)=explode(",",$r['empstsid']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Times','B','9');
		$pdf->Cell(80, 1, "DAILY ATTENDANCE REPORT", '0', "0", 'L', false);
		$pdf->SetFont('Times','B','14');
		$pdf->Cell(50, 3, $namac, '0', 0, 'C', false); 
		$pdf->Ln();
		// $pdf->Cell(50, 3, $compaddrs, '0', 0, 'C', false);		
		$pdf->Ln();
		$pdf->SetFont('Times','B','9');
		// $pdf->Cell(20, 5, "DAILY ATTENDANCE REPORT", '0', "0", 'R', false);
		// $pdf->Ln();
		$pdf->SetFont('Times','B','9');
		$pdf->Cell(-28, 3, "", '0', "0", 'L', false);
		$pdf->Cell(7, 3, "NIK", '0',0, 'L', false);
		$pdf->Cell(10, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(15, 3, $r['NIK'], '0', 0, 'L', false);
		$pdf->Cell(60, 3, "", '0', 0, '', false);
		$pdf->Cell(7, 3, "Division", '0',0, 'L', false);
		$pdf->Cell(20, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(15, 3, $divname, '0', 0, 'L', false);
		$pdf->Cell(60, 3, "", '0', 0, '', false);
		$pdf->Cell(7, 3, "Status", '0',0, 'L', false);
		$pdf->Cell(20, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(15, 3, $stsname, '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-28, 3, "", '0', "0", 'L', false);
		$pdf->Cell(7, 3, "Empid", '', 0, 'L', false);
		$pdf->Cell(10, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(15, 3, $r['empid'], '', 0, 'L', false);
		$pdf->Cell(60, 3, "", '0', 0, '', false);
		$pdf->Cell(7, 3, "Departement", '0',0, 'L', false);
		$pdf->Cell(20, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(15, 3, $dpname, '0', 0, 'L', false);
		$pdf->Cell(60, 3, "", '0', 0, '', false);
		$pdf->Cell(7, 3, "Periode", '0',0, 'L', false);
		$pdf->Cell(20, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(15, 3, $dtstart." to ".$dtend, '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-28, 3, "", '0', "0", 'L', false);
		$pdf->Cell(7, 3, "Name", '', 0, 'L', false);
		$pdf->Cell(10, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(15, 3, $r['firstname']." ".$r['midname'], '', 0, 'L', false);
		$pdf->Cell(60, 3, "", '0', 0, '', false);
		$pdf->Cell(7, 3, "Category", '0',0, 'L', false);
		$pdf->Cell(20, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(15, 3, $ctname, '0', 0, 'L', false);
		
		$pdf->Ln();
		$pdf->SetFont('Times','B','7');
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
		$pdf->Cell(15, 3, "Shift", 'TR', 0, 'C', false);
		$pdf->Cell(10, 3, "Day", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "Datein", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "In", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "DateOut", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Out", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Working", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Normal", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Late", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "Early IN", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "Early OUT", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "After IN", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "After OUT", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "Real OT", 'TR', 0, 'C', false);
		$pdf->Cell(55, 3, "Description", 'TR', 0, 'C', false);	
		$pdf->Cell(15, 3, "Pay", 'TR', 0, 'C', false);
		
	}
	
	function cetak(){
		global $username;	
		global $pdf;
		global $r;
		global $datepicker;
		global $datepicker2;
		global $empid;
		GLOBAL $ordpage;
		global $empid_lama;
		global $mnth_lama;
		global $ARR_SHIFT_TOTAL;
		global $TOTAL_LATE;
		global $TOTAL_OVERTIME;
		
		// if ((($empid_lama <> $empid) && ($ordpage<>1)) || ($ordpage % 30 == 0)){
		
		if (((trim($empid_lama) <> trim($empid)) && ($ordpage<>1))){
			$ordpage=1;
		}
		
		$mnth=substr($r['datem'],5,2);
		//echo "314=>".$empid_lama." - ".$ordpage." - ".$empid;
		//exit;
		// if ((($empid_lama <> $empid) && ($ordpage<>1)) || ($mnth_lama<>$mnth) && ($ordpage<>1)){
		if ((trim($empid_lama) <> trim($empid)) && (trim($empid_lama)<>"")){
		// if ((($empid_lama <> $empid) && ($empid_lama<>"")) || ($ordpage % 32 == 0)){
		// if ((($empid_lama <> $empid) && ($empid_lama<>"")) || ($ordpage % 32 == 0)){
		// if ((($empid_lama <> $empid)) || ($ordpage % 32 == 0)){
			footer();
			$pdf->AddPage();
			HEADER_rep();
			$TOTAL_LATE='';
			$arr_late_total_hour=0;
			$arr_late_total_minute=0;
		}
				
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
				
		$clr=0;
		$shiftid=$r['shiftid'];
		if($r['day']<>"0"){
			$shiftid="NW";
			$clr=255;
		}
		
		$pdf->SetTextColor(0,0,$clr);
		$pdf->SetFont('Times','','9');
		$pdf->Cell(-30, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LTB', "0", 'R', false);
		$pdf->Cell(15, 5,  $shiftid, 'TRB', 0, 'C', false);
		// $pdf->Cell(15, 5,  $empid_lama."-".$empid, 'TRB', 0, 'C', false);
		
		if($r['timein']<>"" && $r['timeout']<>""){
			$ARR_SHIFT_TOTAL=$ARR_SHIFT_TOTAL.",".$shiftid;
		}
		
		$pdf->Cell(10, 5, $r['day'], 'TRB', 0, 'C', false);
		$pdf->Cell(18, 5, $r['datem'], 'TRB', 0, 'C', false);
		$pdf->Cell(13, 5, $r['timein'], 'TRB', 0, 'C', false);
		$pdf->Cell(18, 5, $r['datem_out'], 'TRB', 0, 'C', false);
		$pdf->Cell(13, 5, $r['timeout'], 'TRB', 0, 'C', false);
		$pdf->SetTextColor(99,99,$clr);
		$pdf->Cell(13, 5, $r['totalworking_bck'], 'TRB', 0, 'C', false); //$r['totalworking']
		$pdf->SetTextColor(0,0,$clr);
		$pdf->Cell(13, 5, $r['normalhour'], 'TRB', 0, 'C', false);
		
		if($r['late']<>"00:00"){
			$pdf->SetTextColor(194,8,8);
		}
		
		$pdf->Cell(13, 5, $r['late'], 'TRB', 0, 'C', false);
		
		$explode_late=explode(":",$r['late']);
																	 
		//if($r['late']>"00:06"){
			$arr_late_hour=$explode_late[0];
			$arr_late_minute=$explode_late[1];
			 
			$explode_late_total=explode(":",$TOTAL_LATE);
			$arr_late_total_hour=$explode_late_total[0];
			$arr_late_total_minute=$explode_late_total[1];
			 
			$arr_late_total_hour+=$arr_late_hour;
			$arr_late_total_minute+=$arr_late_minute;
			if ($arr_late_total_minute>=60) {
				$arr_late_total_hour+=1;
				$arr_late_total_minute=$arr_late_total_minute-60;
			}
			$TOTAL_LATE=sprintf("%02d",$arr_late_total_hour) .":".sprintf("%02d",$arr_late_total_minute);
		//}
		
		$pdf->SetTextColor(0,0,$clr);
		$pdf->Cell(18, 5, $r['splin_early'], 'TRB', 0, 'C', false);
		$pdf->Cell(18, 5, $r['splout_early'], 'TRB', 0, 'C', false);	
		$pdf->Cell(18, 5, $r['splin'], 1, 0, 'C', false);
		$pdf->Cell(18, 5, $r['splout'], 1, 0, 'C', false);
		$pdf->Cell(18, 5, $r['overtime'], 1, 0, 'C', false);
		
		$explode_ovt=explode(":",$r['overtime']);
		$arr_ovt_hour=$explode_ovt[0];
		$arr_ovt_minute=$explode_ovt[1];
		 
		$explode_ovt_total=explode(":",$TOTAL_OVERTIME);
		$arr_ovt_total_hour=$explode_ovt_total[0];
		$arr_ovt_total_minute=$explode_ovt_total[1];
		 
		$arr_ovt_total_hour+=$arr_ovt_hour;
		$arr_ovt_total_minute+=$arr_ovt_minute;
		$TOTAL_OVERTIME=sprintf("%02d",$arr_ovt_total_hour) .":".sprintf("%02d",$arr_ovt_total_minute);
		
		if($r['leaveid']<>""){
			$Kdlvid=explode(",",$r['leaveid']);
			$pdf->Cell(55, 5, "(".$Kdlvid[0].") ".$r['descr'], 1, 0, 'L', false);
		}else{
			$pdf->Cell(55, 5, $r['descr'], 1, 0, 'L', false);
		}
		
		

		$leaves = @explode(",", $r['leaveid']);
		$x_pay=$r['projectid'];
		
		if(($x_pay=="1")) {//|| (strtolower($leaves[0])=="cdt") || (strtolower($leaves[0])=="c") || (strtolower($leaves[0])=="s")){
			$x2pay="No (".$leaves[0].")";
		}else{
			$x2pay="";//"Yes (".$leaves[0].")";
		}
		echo $x2pay;
		$pdf->Cell(15, 5, $x2pay, 'TRB', 0, 'C', false);
		
		// if (($ordpage % 10 == 0)){
		$BAG_DEP=$r['deptid'];
		
	}
	
	function footer(){
		
		global $username;	
		global $pdf;
		global $r;
		global $datepicker;
		global $datepicker2;
		global $empid;
		GLOBAL $ordpage;
		global $empid_lama;
		global $mnth_lama;
		global $ARR_SHIFT_TOTAL;
		global $TOTAL_LATE;
		global $TOTAL_OVERTIME;
		
		// if ((($empid_lama <> $empid) && ($ordpage<>1)) || ($ordpage % 30 == 0)){
		
		$mnth=substr($r['datem'],5,2);
		
		
		
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
		
		
		
		$shiftid=$r['shiftid'];
		if($r['day']<>"0"){
			$shiftid="NW";
		}
		
		
		$pdf->SetFont('Times','','8');
		$pdf->Cell(-30, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LTB', "0", 'R', false);
		$Arr_ex=explode(",",$ARR_SHIFT_TOTAL);
		$Arr_Uniq=array_unique($Arr_ex);
		// print_r($Arr_Uniq)."<br/>";
		$Juml_arr=max(array_keys($Arr_Uniq));
		for($AA=1;$AA<=$Juml_arr;$AA++){
			$JUMLAH_SHIFT_ARR=0;
			
			for($BB=0;$BB<=count($Arr_ex);$BB++){
				IF($Arr_ex[$BB]==$Arr_Uniq[$AA]){
					$JUMLAH_SHIFT_ARR++;
				}
			}
			if($Arr_Uniq[$AA]<>""){
				$Arr_Cetak_Shift.= "      ".trim($Arr_Uniq[$AA])." : ".$JUMLAH_SHIFT_ARR."         ";
			}
		}
		$ARR_SHIFT_TOTAL="";
		$pdf->Cell(100, 5,  "Total :".$Arr_Cetak_Shift, 'TRB', 0, 'L', false);
		
		
		
		
		
		$pdf->SetTextColor(99,99,99);
		
		$pdf->SetTextColor(0,0,0);
		$pdf->Cell(13, 5, "", 'TRB', 0, 'C', false);
		
		if($r['late']<>"00:00"){
			$pdf->SetTextColor(194,8,8);
		}
		
		$pdf->Cell(13, 5, $TOTAL_LATE, 'TRB', 0, 'C', false);
		$pdf->SetTextColor(0,0,0);
		$pdf->Cell(18, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(18, 5, "", 'TRB', 0, 'C', false);	
		$pdf->Cell(18, 5, "", 1, 0, 'C', false);
		$pdf->Cell(18, 5, "", 1, 0, 'C', false);
		
	
		if($TOTAL_OVERTIME<>"00:00"){
			// echo $TOTAL_OVERTIME;
			$pecah_menit=explode(":",$TOTAL_OVERTIME);
			$pmenit=$pecah_menit[1] / 60;
			$sisahasilbagimenit=$pecah_menit[1] - (floor($pmenit) * 60);
			$pjam=$pecah_menit[0] + floor($pmenit);
			
			$CETAK_OVT= sprintf("%02d",$pjam).":".sprintf("%02d",$sisahasilbagimenit);
			
			// echo $sisahasilbagimenit."<br/>";
			// echo floor($pmenit);
		}
		$TOTAL_OVERTIME="";
																
		
		$pdf->Cell(18, 5, $CETAK_OVT, 1, 0, 'C', false);
		$pdf->Cell(70, 5, "", 1, 0, 'L', false);
		
		
				
		// if (($ordpage % 10 == 0)){
		
		
		
		$BAG_DEP=$r['deptid'];
	}


