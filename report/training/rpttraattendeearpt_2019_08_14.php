<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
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
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$dirpay=explode("payroll_report.php",$_SERVER['SCRIPT_FILENAME']);
	
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	
	$email=$_GET['email'];
	
	
	//echo "dept ".$_GET['deptid'];
	//exit;
	$titleid=str_replace("*","",$_GET['titleid']);
	$companyids=$_GET["companyid"];
	$category=$_GET["category"];
	$periode=$_GET["periode"];
	$process=$_GET['process'];
	$from_month=$_GET["from_month"];
	$from_years=$_GET['from_years'];
	$grpreport=$_GET['grpreport'];
	
	$from_month= sprintf("%02d", $_POST['from_month']);
	$from_years=$_POST['from_years'];
	
	// ECHO "53 =>".$from_month."<br/>";
	// echo "54 =>".$from_years."<br/>";
		
	
	
	if (strtolower($category) == "2,daily"){
		if ($periode=="1"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
		}else if ($periode=="2"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
		}else{
			$datepicker="0000-00-00";
			$datepicker2="0000-00-00";
		}
	}else if (strtolower($category) == "1,monthly" || strtolower($category) == "4,expatriat"){
		$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid` like'%$deptid%'";}
	if ($titleid!=""){$mytitle=" and b.`titleid`='$titleid'";}
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$query="SELECT * FROM `tbempinfa` WHERE `companyid`='$companyids' AND `divisionid`='DKA,Divisi Keuangan dan Administrasi' 
			AND `positionid`='MG,Manager'";
	$q=sql_query($query);
	$r=sql_fetch_array($q,MYSQLI_ASSOC);
	$advisorName=trim(trim($r["firstname"]." ".$r["midname"])." ".$r["lastname"]);
	$advisorSign=$r["imagesignature"];
	

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`firstname`";
	
	//echo $query;exit;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	
	$ordpage=0;
	
	$pdf = new FPDF('P','mm', 'A4');		
		
		
	$S="SELECT * FROM `tbtrarequesta` WHERE substring(`datefr`,1,7)='".$from_years."-".$from_month."'";
	// echo $S."<br/>";
	$Q=sql_query($S);
		
	// while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
		$noletter=$D['norequest'];
		$topic=$D['topic'];
		$mentor=$D['mentorid'];
		$date_training=$D['datefr'];
		$location=$D['location'];
		$typetra=$D['typetra'];
		$attendee=$D['attendee'];
		cetak();
	// }
		
		// exit;
	if ($email==''){
		$pdf->Output();
		$pdf->Close();
	}
		
	function cetak(){
		global $username;	
		global $pdf;
		global $r;
		global $kolomA1;
		global $kolomB1;
		global $kolomC1;
		global $kolomA2;
		global $kolomB2;
		global $kolomC2;
		global $ttlA;
		global $ttlB;
		global $ttlC;
		global $ttlAB;
		global $namecompany;
		global $ordpage;
		global $idmoney;
		global $idmoneyter;
		global $ttlter;
		global $datepicker;
		global $datepicker2;
		global $empid;
		global $category;
		global $paygroup;
		global $gp;
		global $otid;
		global $vslry;
		global $arrholiday;
		global $work_day;
		global $gaji;
		global $empcatid;
		global $empgrade;
		global $companyids;
		global $ttlAB_1;
		global $simbol;
		global $cut1;
		global $cut2;
		global $from_years;
		global $process;
		global $advisorSign;
		global $advisorName;
		global $rapel;
		global $iurantht;
        global $bpjsTK;
        global $bpjsT37;
		global $mnth;
		global $arrmnth;
		global $positionid;
		global $TRA;
		global $TRB;
		global $email;
		global $simbol;
		global $kursvalue;
		global $noletter;
		global $topic;
		global $mentor;
		global $date_training;
		global $location;
		global $typetra;
		global $attendee;
		
		
		
        $gtotal_bjabatan=0;
		
		$fname="status/config_payroll.dat";
		if(file_exists($fname)){	
			$fo=@fopen($fname, "r");
			$fr=@fread($fo, filesize($fname));
			@fclose($fo);
			
			if($fr){
				$values=explode("\n", $fr);
				$FINPROC=str_replace("Final Process: ", "", $values[2]) == "true"? 1: 0;
			}
		}
		
		$pdf->AddPage();
		if ($email=='yes'){
			$pdf->AddPage();
		}else{
			if ($ordpage % 2 != 0){
				$pdf->AddPage();
			}
		}
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Arial','B','7');
		
		// Garis
		$w=145;			
		
		$pdf->SetMargins(35, 10);
		$pdf->Cell(1, 3, "", 0, 1, 'L');		
		//$pdf->Ln();
		$pdf->Cell(1, 5, "", 0, 1, 'L');	
		//$pdf->Ln();
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(1, 3, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Arial','B','10');
		list($codec,$namac)=explode(",",$companyids);
		
		$pdf->Cell(55, 8, "", '0', 0, 'R', false);
		$pdf->Ln();
		$pdf->SetFont('Arial','B','14');
		list($compid,$compname)=explode(",",$companyids);
		
		$pdf->Cell(113, 5, $compname, '0', 1, 'R', false);
		$pdf->SetFont('Arial','','10');
		$pdf->Ln();
		$pdf->Cell(89, 3, "Attendance Training", '0', 1, 'R', false);
		
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Arial','','10');
		
		
		$pdf->Cell(13, 2, "Full Name", '0', 0, 'R', false);
		$pdf->Cell(77, 2, ": ".$noletter, '0', 0, 'L', false);
		$pdf->Cell(15, 2, "Date", '0', 0, 'L', false);
		$pdf->Cell(15, 2, ": ".date("d M Y",strtotime($date_training)), '0', 0, 'L', false);
		$pdf->Cell(15, 2, "", '0', 0, 'L', false);
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(13, 2, "Division", '', 0, 'L', false);
		$pdf->Cell(77, 2, ": ".$topic, '0', 0, 'L', false);
		$pdf->Cell(15, 2, "Location", '0', 0, 'L', false);
		$pdf->Cell(15, 2, ": ".$location, '0', 0, 'L', false);
		$pdf->Cell(15, 2, "", '0', 0, 'L', false);
		
		$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(13, 2, "", '0', 0, 'L', false);
		$pdf->Cell(77, 2, " ".$mentor, '0', 0, 'L', false);
		$pdf->Cell(15, 2, "Type", '0', 0, 'L', false);
		$pdf->Cell(15, 2, ": ".substr($D['typetraining'],0,26), '0', 0, 'L', false);
		$pdf->Cell(15, 2, "", '0', 0, 'L', false);
		 
		 
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(155, 2, "", 'B', 0, 'L', false);
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(10,2,"No", '0',0, 'L', false);
		$pdf->Cell(25,2,"Full Name", '0',0, 'L', false);
		$pdf->Cell(35,2,"Division", '0',0, 'L', false);
		$pdf->Cell(35,2,"Department", '0',0, 'L', false);
		$pdf->Cell(35,2,"Position", '0',0, 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(155, 2, "", 'B', 0, 'L', false);
		$pdf->SetFont('Arial','','8');
		$jumlah_attendee=explode(",",$attendee);
		$no=0;
		for($x=0;$x<count($jumlah_attendee);$x++){
			$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$jumlah_attendee[$x]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			$Fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
			list($divid,$divname)=explode(",",$D['divisionid']);
			list($depid,$depname)=explode(",",$D['deptid']);
			list($poid,$poname)=explode(",",$D['positionid']);
			$no++;
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(10,4,$no, 'B',0, 'L', false);
			$pdf->Cell(25,4,substr($Fullname,0,15), 'B',0, 'L', false);
			$pdf->Cell(35,4,strtolower($divname), 'B',0, 'L', false);
			$pdf->Cell(35,4,strtolower($depname), 'B',0, 'L', false);
			$pdf->Cell(50,4,strtolower($poname), 'B',0, 'L', false);
		}
	
	}
