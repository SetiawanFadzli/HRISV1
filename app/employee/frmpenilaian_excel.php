<?php
	set_time_limit(0);
	error_reporting(0);
	include "function_file/function_getsys.php";
	getSystem();
	
	require_once 'PHPWord.php';// memasukan library PHPWord	
	/*
	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con, "hr_hrms_rider");		
	*/
	
	$empid=$_GET['empid'];
	$datet=$_GET['date1'];
	$dt1=$_GET['date2'];
	$dt2=$_GET['date3'];
	$dtnow=date('Y-m-d'); //jika diklik sekarang periode akhirnya berdasarkan sekarang soalnya yg end x belum diproses
	
	if($dtnow>$dt2){
		$dtnow=$dt2;		
	}
	
	$str="SELECT empid,nik,TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) as `name`, 
	SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`,hiredate
	FROM `tbempinfa` WHERE `empid`='$empid' ";
	//echo "20 ".$str."<br/>";//exit;
	$mysql=sql_query($str);
	$r=sql_fetch_array($mysql,1);
	if($r){
		$nik=$r['nik'];
		$name=$r['name'];
		$bagian=$r['deptid'];
		$dtactive=$r['hiredate'];
	}
	//echo "28 ".$nik." ".$name." ".$bagian." ".$datet." - ".$dtactive."<br/>";exit;
	
	$six=""; //S,Sakit
	$permit=""; //I/P,Ijin pulang awal - I/T,Ijin datang telat - I,Ijin keluar - CDT,Potong Gaji
	$late="";
	$alpha="";
	
	$sql="SELECT SUM(A.`during`) AS TOTAL FROM `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
	 WHERE A.`empid`='$empid'  AND  A.leaveid='S,Sakit'  AND (A.`approved`='c' AND A.`approved2`='c') AND 
	 (datet BETWEEN '$dt1' AND '$dtnow')";
	//echo "38 ".$sql."<br/>";//exit;
	$msql = sql_query($sql);
	$ra = sql_fetch_array($msql,MYSQLI_ASSOC);
	$six = $ra['TOTAL'];
	$sql="SELECT SUM(A.`during`) AS TOTAL FROM `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
	 WHERE A.`empid`='$empid'  AND  (A.leaveid='CDT,Potong Gaji')
	 AND (A.`approved`='c' AND A.`approved2`='c') AND (datet BETWEEN '$dt1' AND '$dtnow')";
	//echo "44 ".$sql."<br/>";//exit;
	$msql = sql_query($sql);
	$ra = sql_fetch_array($msql,MYSQLI_ASSOC);
	$permit = $ra['TOTAL']; 
	$sql="SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `TOTAL` FROM `rpt_dailytsa_fix` WHERE `empid`='$empid'
	 AND (datem BETWEEN '$dt1' AND '$dtnow')";
	//echo "53 ".$sql."<br/>";//exit;
	$msql = sql_query($sql);
	$ra = sql_fetch_array($msql,MYSQLI_ASSOC);
	$late = $ra['TOTAL']; 
	$len=strlen($late);$late=substr($late,0,$len-3);

	$sql="SELECT count(*) AS TOTAL FROM `rpt_dailytsa_fix` WHERE `empid`='$empid' AND (`descr` like '%Record Not Found%')
	 AND (datem BETWEEN '$dt1' AND '$dtnow')";
	//echo "53 ".$sql."<br/>";exit;
	$msql = sql_query($sql);
	$ra = sql_fetch_array($msql,MYSQLI_ASSOC);
	$alpha = $ra['TOTAL']; 
	
	//echo "66 ".$six." ".$permit." ".$late." ".$alpha."<br/>";exit; 
	//list($c, $a, $b) = explode("-", $datet);//c=tahun a=bulan  b=hari
	list($c, $a, $b) = explode("-", $dtactive);
	$dateta= date("d-m-Y", mktime(0, 0, 0, $a , $b, $c));
	list($c, $a, $b) = explode("-", $dt1);//c=tahun a=bulan  b=hari
	$dt1a= date("d-m-Y", mktime(0, 0, 0, $a , $b, $c));
	list($c, $a, $b) = explode("-", $dt2);//c=tahun a=bulan  b=hari
	$dt2b= date("d-m-Y", mktime(0, 0, 0, $a , $b, $c));
	
	$six=($six=="")?"0":$six;
	$permit=($permit=="")?"0":$permit;
	$late=($late=="")?"0":$late;
	
	$templateword="DraftSK/Form Penilaian Karyawan.docx";
	$PHPWord = new PHPWord(); // membuat objek PHPWord		
	$template = $PHPWord->loadTemplate($templateword); // membuka template
	
	//load Excel template file
	$template->setValue('namex',$name);
	$template->setValue('nik',$nik);
	$template->setValue('bagian', $bagian);		
	$template->setValue('join', $dateta);
	$template->setValue('cutoff', $dt1a." / ".$dt2b);
	$template->setValue('six', $six);
	$template->setValue('permit', $permit);
	$template->setValue('late', $late);
	$template->setValue('alpha', $alpha);

	$file_hasil ="Form Penilaian Karyawan ".$empid.".docx";
	$template->save($file_hasil);
	header('Content-type: application/msword');
	header('Content-Disposition: attachment; filename="'.$file_hasil.'"');
	readfile($file_hasil);

?>