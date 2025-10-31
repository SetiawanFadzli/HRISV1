<?php	
	
	require_once ("report/fpdf16/fpdf.php");	
	require_once ("report/fpdf16/fpdf_protection.php");

	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con, "hr_hrms_rider");
		
	error_reporting(0);
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
		
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	$sc="SELECT * FROM `tbtcompanya`";
	// echo "52=>".$sc."<br/>";
	$sqc = mysqli_query($con,$sc);
	$rc= mysqli_fetch_array($sqc,MYSQLI_ASSOC);
	$compaddrs=$rc['address1'];
	// echo "51=>".$compaddrs."<br/>";
	
	$fh = @fopen("empid_report_recap_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_recap_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
			
	if(!empty($theData)){
		$num=0;
		$max_receive="";
	}
	
	//EXPLODE TANGGAL
	$date_ex=explode(">_<",$theData);
	$theData=$date_ex[0];

	$Arr_ex=explode(",",$theData);
	$Arr_Uniq=array_unique($Arr_ex);
	$Juml_arr=max(array_keys($Arr_Uniq));

	// echo "43 =>".$Juml_arr."<br/>";
	$emp_arr="`tbempinfa`.`empid` IN ( ";
	for($AA=1;$AA<=$Juml_arr;$AA++){
		if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
			$emp_arr.=",";
		}
		$empid=trim($Arr_Uniq[$AA]);
		$emp_arr.="'".$empid."'";
	}
	$emp_arr.=")";
	
	$where="";
	$where.=" AND ".$emp_arr;

	$dtstart=$_GET['datefr'];
	$dtend=$_GET['datetl'];

	$query="SELECT tbempinfa.empid,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
	As `fullname`,tbempinfa.NIK,tbempinfa.hiredate,
	SUBSTRING(tbempinfa.companyid, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,
	SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,
	substring(tbempinfa.titleid,instr(tbempinfa.titleid,',')+1) as titleid,
	substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,
	substring(tbempinfa.empcatid,instr(tbempinfa.empcatid,',')+1) as empcatid,
	substring(tbempinfa.empstsid,instr(tbempinfa.empstsid,',')+1) as empstsid  
	FROM `tbempinfa` where (`tbempinfa`.Resigndate ='') AND (`tbempinfa`.`empactive`='Active') ".$where." ORDER BY deptid,fullname ASC";
	
	$n=0;
	$ni=0;
	$nx=0;
	$sql = mysqli_query($con,$query);
	$r= mysqli_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		// echo "139 => <br/>";
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
				
		$pdf = new FPDF('P','mm', 'A4');		
				
		$pdf->AddPage();
		$noUrut=0;
		
		$n=1;
		$ni=0;
		$nx=1;
		$nleave=0;
		$n=0;
		$ttlpsrx=0; $ttlpshx=0; $ttlclatex=0; $ttltdkmskx=0; $ttlshift2x=0; $ttlshift3x=0;
		$queryx="Select * from `tbtleavea` order by `tbtleavea`.`leaveid` asc";
		$mysqlx=mysqli_query($con,$queryx); 
		while($row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC)){
			$nleave++;
			$n++;
			$ketleave[$n]=$row['leaveid'];	
			$ketname[$n]=$row['leavename'];	
			$ttllvx[$i]=0;									
		}
		headerrep();
		
		
		
		
		$empid_lama="";
		$mnth_lama="";
		$sql = mysqli_query ($con,$query);
		while($r = mysqli_fetch_array($sql,MYSQLI_ASSOC)){
			$empid=$r['empid'];
			$x_activedate=$r['hiredate'];
			$noUrut++;
			
			$queryx="SELECT `empid`, 
						SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `ttlworking`, 
						SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttlnormal`, 
						SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttlLate`, 
						SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late_real`, time)))) as `ttlLatereal`, 				
						SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`overtime`, time)))) AS `ttlot` 
					FROM `rpt_dailytsa_fix` 
					WHERE 
						`empid` ='$empid' and `datem` BETWEEN '$dtstart' and '$dtend'";
			
			// echo $queryx;
			// exit;
			
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,1);
			$ttlwork=$row['ttlworking'];$len=strlen($ttlwork);$ttlwork=substr($ttlwork,0,$len-3);
			$ttlnormal=$row['ttlnormal'];$len=strlen($ttlnormal);$ttlnormal=substr($ttlnormal,0,$len-3);
			// echo "133->".$row['ttlLatereal']."<br/>";
			$ttlLatereal=$row['ttlLatereal'];$len=strlen($ttlLatereal);$ttlLatereal=substr($ttlLatereal,0,$len-3);
			// echo "134 =>".$ttlLatereal."<br/>";
			// exit;
			$ttlLate=$row['ttlLate'];$len=strlen($ttlLate);$ttlLate=substr($ttlLate,0,$len-3);
			$ttlLate=($ttlLate=="00:00")?"":$ttlLate;
			$ttlot=$row['ttlot'];$len=strlen($ttlot);$ttlot=substr($ttlot,0,$len-3);
			$ttlot=($ttlot=="00:00")?"":$ttlot;
			//masuk dihari biasa
			$queryx="SELECT `empid`, COUNT(`empid`) AS `ttlpsr` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND `timein`<>'' AND `day`='0' AND `datem` BETWEEN '$dtstart' AND '$dtend'";														
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttlpsr=$row['ttlpsr'];
			//masuk coret jadi berapa x di hari libur
			$queryx="SELECT `empid`, COUNT(`empid`) AS `ttlpsh` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND `day`<>'0' AND `datem` BETWEEN '$dtstart' AND '$dtend'";			
			// echo $queryx."<br/>";
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,1);
			$ttlpsh=$row['ttlpsh'];$ttlpsh=($ttlpsh=="0")?"":$ttlpsh;
			// echo "157=>".$ttlpsh."<br/>";
			// exit;
			//terlambat di hari biasa
			$query="SELECT `empid`, COUNT(`empid`) AS `ttlclate` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND `late`<>'00:00' AND `day`='0' AND `datem` BETWEEN '$dtstart' AND '$dtend'";														
			$mysqlx=mysqli_query($con,$query);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttlclate=$row['ttlclate'];$ttlclate=($ttlclate=="0")?"":$ttlclate;
			//tidak masuk di hari biasa
			$queryx="SELECT `empid`, COUNT(`empid`) AS `ttltdkmsk` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND `descr`='Record Not Found' AND `day`='0' AND `datem` BETWEEN '$dtstart' AND '$dtend'";														
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttltdkmsk=$row['ttltdkmsk'];$ttltdkmsk=($ttltdkmsk=="0")?"":$ttltdkmsk;
			//echo "449 ".$query."<br/>";
			
			//SHIFT 2
			$scari_emp="select * from `tbempinfa` where `empid`='$empid'";
			$qcari_emp=mysqli_query($con,$scari_emp);
			$dcari_emp=mysqli_fetch_array($qcari_emp,1);
			$shift_al=$dcari_emp['tunjangankendaraan'];
			$spay_shift="select * from `tbpayshift` where `shiftpaygrp`='$shift_al'";
			$qpay_shift=mysqli_query($con,$spay_shift);
			$dpay_shift=mysqli_fetch_array($qpay_shift,1);
			$arr_shift2=$dpay_shift['shift2'];
			$arr_shift3=$dpay_shift['shift3'];
			$ex_shift2=explode(",",$arr_shift2);
			$ex_shift3=explode(",",$arr_shift3);
			$whereshift2="";
			$whereshift3="";
			
			for($idx_shift2=0;$idx_shift2<count($ex_shift2);$idx_shift2++){
				if($whereshift2<>""){
					$whereshift2.=" or ";
				}
				$whereshift2.="(`shiftid`='".$ex_shift2[$idx_shift2]."')";
			}
			for($idx_shift3=0;$idx_shift3<count($ex_shift3);$idx_shift3++){
				if($whereshift3<>""){
					$whereshift3.=" or ";
				}
				$whereshift3.="(`shiftid`='".$ex_shift3[$idx_shift3]."')";
			}
			
			$queryx="SELECT `empid`, COUNT(`empid`) AS `ttlshift2` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND (".$whereshift2.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$dtstart' AND '$dtend'";	
			//echo "492 shift2 ".$query."<br/>";
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttlshift2=$row['ttlshift2'];$ttlshift2=($ttlshift2=="0")?"":$ttlshift2;
			
			$queryx="SELECT `empid`, COUNT(`empid`) AS `ttlshift3` FROM `rpt_dailytsa_fix` 
					WHERE `empid` ='$empid' AND (".$whereshift3.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$dtstart' AND '$dtend'";	
			//echo "499 shift3 ".$query."<br/>";
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttlshift3=$row['ttlshift3'];$ttlshift3=($ttlshift3=="0")?"":$ttlshift3;
																														
			for ($i=1;$i<=$n;$i++)	{
				//leave di hari biasa
				$squeryx="SELECT SUM(`during`) AS `ttllv` FROM `tbaleavea` 
						WHERE `empid` ='$empid' AND `leaveid`='" . $ketleave[$i] . "," . $ketname[$i] . "' AND `datet` BETWEEN '$dtstart' AND '$dtend'";														
				//echo "476 ".$squery."<br/>";
				$smysqlx=mysqli_query($con,$squeryx);
				$sr=mysqli_fetch_array($smysqlx,MYSQLI_ASSOC);
				$ttllv[$i]=$sr['ttllv'];
			}
			//jumlah hari libur saat active date ada, dan bukan masuk
			$queryx="SELECT `rpt_dailytsa_fix`.`empid`, COUNT(`rpt_dailytsa_fix`.`empid`) AS `ttllbr` FROM `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.`empid` = `tbempinfa`.`empid`
					WHERE `rpt_dailytsa_fix`.`empid` ='$empid' AND `rpt_dailytsa_fix`.`timein`='' AND `rpt_dailytsa_fix`.`day`<>'0' AND `rpt_dailytsa_fix`.`datem` BETWEEN '$dtstart' AND '$dtend'
					AND `rpt_dailytsa_fix`.`datem` <='$x_activedate'";
			//echo "521 ".$query."<br/>";		
			$mysqlx=mysqli_query($con,$queryx);
			$row=mysqli_fetch_array($mysqlx,MYSQLI_ASSOC);
			$ttllbr=$row['ttllbr'];$ttllbr=($ttllbr=="0")?"":$ttllbr;
			//tidak masuk di tambah nw tanpa in berdasarkan active date
			$ttltdkmsk=$ttltdkmsk+$ttllbr;

			
			if (($nx>80) &&($ni==0)) { 
				legend();
				$pdf->Ln();
				headerrep();
				$ni=0;
				$nx=0;
			}
			$ordpage++;
 			cetak();
			$n++;
			$nx++;			
			$empid_lama=$empid;
			$mnth_lama=substr($r['datem'],5,2);
			$ttlpsrx=$ttlpsrx+$ttlpsr;
			$ttlpshx=$ttlpshx+$ttlpsh;
			$ttlclatex=$ttlclatex+$ttlclate;
			 $ttltdkmskx=$ttltdkmskx+$ttltdkmsk; 
			 $ttlshift2x=$ttlshift2x+$ttlshift2; 
			 $ttlshift3x=$ttlshift3x+$ttlshift3;
		}
		
		footer();
		legend();
		if ($n>0){$pdf->Output();}//$pdf->Output();
		$pdf->Close();
		
	}
	
	function headerrep(){
		
		global $username;global $pdf;global $r;global $companyids;global $compaddrs;global $dtstart;
		global $dtend;global $empid; global $ketleave; global $nleave;
		
		list($codec,$namac)=explode(",",$companyids);

		$pdf->SetMargins(35, 5);		
		$pdf->SetLineWidth(0.25);			
						
		$pdf->SetFont('Arial','B','9');
		$pdf->Cell(50, 2, "Recapitulation ATTENDANCE REPORT", '0', "0", 'L', false);
		$pdf->Cell(50, 2, $namac, '0', 0, 'C', false); 
		$pdf->Cell(50, 2, "Periode : ".$dtstart." to ".$dtend, '0', 0, 'C', false);		
		$pdf->Ln();
		
		
		$pdf->Ln();
		$pdf->SetFont('Arial','B','6');
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		
		$pdf->Cell(4, 3, "No", 'LTR', 0, 'C', false);
		$pdf->Cell(12, 3, "Userid", 'TR', 0, 'C', false);
		$pdf->Cell(12, 3, "NIK", 'TR', 0, 'C', false);
		$pdf->Cell(29, 3, "Name", 'TR', 0, 'C', false);
		$pdf->Cell(27, 3, "Department", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Category", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Status", 'TR', 0, 'C', false);
		
		// $pdf->Cell(7, 3, "R Late", 'TR', 0, 'C', false);
		// $pdf->Cell(7, 3, "Late", 'TR', 0, 'C', false);
		// $pdf->Cell(8, 3, "OT", 'TR', 0, 'C', false);
		
		$pdf->Cell(7, 3, "PSR", 'TR', 0, 'C', false);
		$pdf->Cell(8, 3, "NW", 'TR', 0, 'C', false);
		$pdf->Cell(7, 3, "LT", 'TR', 0, 'C', false);	
		$pdf->Cell(5, 3, "A", 'TR', 0, 'C', false);
		
		for ($i=1;$i<=$nleave;$i++)	{
			if((strtolower($ketleave[$i])<>"ca1") && (strtolower($ketleave[$i])<>"cm")){
				$pdf->Cell(5, 3, $ketleave[$i], 'TR', 0, 'C', false);
			}
		/*$pdf->Cell(5, 3, "C", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "CA1", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "CB", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "CDT", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "CK", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "I", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "I/P", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "S", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "TL", 'TR', 0, 'C', false);*/
		}
		$pdf->Cell(7, 3, "S 2", 'TR', 0, 'C', false);
		$pdf->Cell(7, 3, "S 3", 'TR', 0, 'C', false);
		
	}
	
	function cetak(){
		global $username;global $pdf;global $r;global $companyids;global $compaddrs;global $dtstart;
		global $dtend;global $ttlwork;global $ttlnormal;global $ttlLatereal;global $ttlLate;global $ttlot;
		global $ttlpsr;global $ttlpsh;global $ttlclate;global $ttltdkmsk;global $ttlshift2;
		global $ttlshift3;global $noUrut;global $ordpage;global $empid;global $nleave;
		global $ttllv; global $ttllvx; global $ketleave;
		
		$pdf->Ln();		
		$pdf->SetFont('Arial','','6');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		
		$pdf->Cell(4, 3, $noUrut, 'LTRB', 0, 'C', false);
		$pdf->Cell(12, 3, $empid, 'TRB', 0, 'C', false);
		$pdf->Cell(12, 3, $r['NIK'], 'TRB', 0, 'C', false);
		$pdf->Cell(29, 3, $r['fullname'], 'TRB', 0, 'L', false);
		$pdf->Cell(27, 3, $r['deptid'], 'TRB', 0, 'L', false);
		$pdf->Cell(15, 3, $r['empcatid'], 'TRB', 0, 'L', false);
		$pdf->Cell(15, 3, $r['empstsid'], 'TRB', 0, 'L', false);
		
		// $pdf->Cell(7, 3, $ttlLatereal, 'TRB', 0, 'C', false);
		// $pdf->Cell(7, 3, $ttlLate, 'TRB', 0, 'C', false);
		// $pdf->Cell(8, 3, $ttlot, 'TRB', 0, 'C', false);
		
		$pdf->Cell(7, 3, $ttlpsr, 'TRB', 0, 'C', false);
		$pdf->Cell(8, 3, $ttlpsh, 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, $ttlclate, 'TRB', 0, 'C', false);	
		$pdf->Cell(5, 3, $ttltdkmsk, 'TRB', 0, 'C', false);
		
		for ($i=1;$i<=$nleave;$i++){
			$ttllv[$i]=($ttllv[$i]=="0")?"":$ttllv[$i]; 
			$ttllvx[$i]=$ttllvx[$i]+$ttllv[$i];
			// echo $ttllv[$i];
			if((strtolower($ketleave[$i])<>"ca1") && (strtolower($ketleave[$i])<>"cm")){
				$pdf->Cell(5, 3, $ttllv[$i], 'TRB', 0, 'C', false);
			}
		/*$pdf->Cell(5, 3, "C", 'TRB', 0, 'C', false);
		$pdf->Cell(9, 3, "CA1", 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, "CB", 'TRB', 0, 'C', false);
		$pdf->Cell(9, 3, "CDT", 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, "CK", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "I", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "I/P", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "S", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "TL", 'TRB', 0, 'C', false);*/
		}
		$pdf->Cell(7, 3, $ttlshift2, 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, $ttlshift3, 'TRB', 0, 'C', false);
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
		global $nleave;
		global $ttlpsrx;
		global $ttlpshx;
		global $ttlclatex;
		global $ttltdkmskx;
		global $ttllvx;
		global $ttlshift2x;
		global $ttlshift3x;
		global $ketleave;
		
		$pdf->Ln();		
		$pdf->SetFont('Arial','','4');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		
		$pdf->Cell(4, 3, "", 'LTB', 0, 'C', false);
		$pdf->Cell(12, 3, "", 'TB', 0, 'C', false);
		$pdf->Cell(12, 3, "", 'TB', 0, 'C', false);
		$pdf->Cell(29, 3, "", 'TB', 0, 'L', false);
		$pdf->Cell(27, 3, "", 'TB', 0, 'L', false);
		$pdf->Cell(15, 3, "", 'TB', 0, 'L', false);
		$pdf->Cell(15, 3, "", 'TB', 0, 'L', false);
		
		// $pdf->Cell(7, 3, "", 'TB', 0, 'C', false);
		// $pdf->Cell(7, 3, "", 'TB', 0, 'C', false);
		// $pdf->Cell(8, 3,"", 'TRB', 0, 'C', false);
		
		$pdf->Cell(7, 3, $ttlpsrx, 'TRB', 0, 'C', false);
		$pdf->Cell(8, 3, $ttlpshx, 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3,$ttlclatex, 'TRB', 0, 'C', false);	
		$pdf->Cell(5, 3, $ttltdkmskx, 'TRB', 0, 'C', false);
		
		for ($i=1;$i<=$nleave;$i++)	{
			if((strtolower($ketleave[$i])<>"ca1") && (strtolower($ketleave[$i])<>"cm")){
				$pdf->Cell(5, 3, $ttllvx[$i], 'TRB', 0, 'C', false);
			}
		/*$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(9, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(9, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(6, 3, "", 'TRB', 0, 'C', false);*/
		}
		
		$pdf->Cell(7, 3, $ttlshift2x, 'TRB', 0, 'C', false);
		$pdf->Cell(7, 3, $ttlshift3x, 'TRB', 0, 'C', false);
	}
	
	function legend(){		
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
		global $nleave;
		global $ttlpsrx;
		global $ttlpshx;
		global $ttlclatex;
		global $ttltdkmskx;
		global $ttllvx;
		global $ttlshift2x;
		global $ttlshift3x;
		
		$pdf->Ln();	
		$pdf->Ln();
		$pdf->Ln();		
		$pdf->SetFont('Arial','','5');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		
		$pdf->Cell(4, 3, "OTL", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Overtime Letter", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "PSR", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Present In Regular Day", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "PSH", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Present In Holiday", '', 0, 'L', false);
		// $pdf->Ln();
		// $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "LT", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Late", '', 0, 'L', false);
		// $pdf->Ln();
		// $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "A", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Absent", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "C", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Cuti", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "CA1", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Cuti Banjir", '', 0, 'L', false);
		
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "CB", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Cuti Bersalin", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "CDT", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Potong Gaji", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "CK", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Cuti Khusus", '', 0, 'L', false);
		
		// $pdf->Ln();
		// $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "CM", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Cuti Masal/cuti bersama", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "I", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Ijin keluar", '', 0, 'L', false);
		
		// $pdf->Ln();
		// $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "I/P", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Ijin pulang awal", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "I/T", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Ijin datang telat", '', 0, 'L', false);
		
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(4, 3, "S", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Sakit", '', 0, 'L', false);
		
		$pdf->Cell(4, 3, "TL", '', 0, 'L', false);
		$pdf->Cell(3, 3, "=", '', 0, 'L', false);
		$pdf->Cell(21, 3, "Tugas Luar", '', 0, 'L', false);
		
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		
	}


