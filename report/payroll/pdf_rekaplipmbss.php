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
	require_once ("report/fpdf16/fpdf_protection.php");//
	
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
	$Region=str_replace("*","",$_GET['region']);
	
	$email=$_GET['email'];
	
	
	//echo "dept ".$_GET['deptid'];
	//exit;
	$titleid=str_replace("*","",$_GET['titleid']);
	$companyids=$_GET["companyid"];
	$category=$_GET["category"];
	$periode=$_GET["periode"];
	$process=1;
	$from_month=$_GET["month"];
	$from_years=$_GET['thn'];
	$grpreport=$_GET['grpreport'];
		
	if ($process==1){ // Process = Salary
		$processpay="sly";
	}else if($process==2){ // Process = THR
		$processpay="thr";
	}else if($process==3){ // Process = Bonus
		$processpay="bns";
	}
	GetCuttOFF($from_years,$from_month,$process);
	
	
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
	}else{
		$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}
	
	// echo "79 =>".$datepicker."<br/>";
	// echo "80 =>".$datepicker2."<br/>";
	

    list($Y1, $M1, $D1)=explode("-", $datepicker);
    list($Y2, $M2, $D2)=explode("-", $datepicker2);
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);

    // JHT 3,7%
    $arr1=array(1 => "jht [3,7%]", "jamsostek [3,7%]", "bpjs (t) [3,7%]");

    // JHT 2%
    $arr2=array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]");

    // BPJS Pensiun 1%
    $arr3=array(1 => "pensiun [1%]", "pension [1%]", "bpjs (tp) [1%]");

    // BPJS Kesehatan 1%
    $arr4=array(1 => "bpjs [1%]", "jht (k) [1%]", "bpjs (k) [1%]");
	// exit;
	//baca holiday
	$sqlR="SELECT * FROM `tbtholidaya` WHERE `holidaydate` BETWEEN '$datepicker' AND '$datepicker2' ORDER BY `holidaydate` ASC";
	$RqueryR=sql_query($sqlR);	
	while ($data=sql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 			
		if ($data["calculation"] <= 1){
			$intholiday++;	
			$arrholiday[$intholiday]=array("holidaydate" => $data["holidaydate"], 
										   "reoccurrence" => $data["reoccurrence"], 
										   "calculation" => $data["calculation"], 
										   "descr" => $data["descr"],
										   "index" => $intholiday);
		}else{				
			for ($calc=1; $calc <= $data["calculation"]; $calc++){				
				$intholiday++;						
				$tgl = $data[holidaydate];
				$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
				$newdate = date('Y-m-d', $newdate);	
				$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $data["reoccurrence"], 
											   "calculation" => $data["calculation"], "descr" => $data["descr"], 
											   "index" => $intholiday);
				$intd++	;	
			}//end for
		}//endif
	}//end while
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	$query="SELECT * FROM `tbtstandardworka` WHERE `yearfr` = '".$_POST['from_years']."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$ttlwork=$r[$_POST['from_month'] + 0];
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid` like'%$deptid%'";}
	if ($titleid!=""){$mytitle=" and b.`titleid`='$titleid'";}
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$query="SELECT * FROM `rptrekap_".$username."`";
	
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	
	if ($r['Emp_ID']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		$pdf = new FPDF('L','mm', 'A3');
		
		if ($email==""){
			$pdf = new FPDF('P','mm', 'A4');		
		}
		
		cetak_header();
		
		$sql = sql_query ($query);		
		while($r = sql_fetch_array($sql,MYSQLI_BOTH)){
			$namecompany="";
			$empid=$r['empid'];
			$positionid=$r['positionid'];
			cetak();
		}
		
		cetak_footer();
		
		$pdf->Output();
		$pdf->Close();
		
	}	
	
	function cetak(){
		global $pdf; global $r; global $datepicker; global $datepicker2;
		global $TOTAL_SALARY; global $TOTAL_TRANSPORT; global $TOTAL_CAR; global $TOTAL_COMM; global $TOTAL_OTHER;
		global $Jum_Row; GLOBAL $TOTAL_THP;
		
		if($Jum_Row%2==0){
			$pdf->SetFillColor(204,232,255);
		}else{
			$pdf->SetFillColor(255,255,255);
		}
		$pdf->Ln();
		$pdf->Cell(20, 5, $r['Name'], '0', 0, 'L', true);
		
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$r['Emp_ID']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		
		LIST($posid,$posname)=explode(",",$D['positionid']);
		
		$pdf->Cell(10, 5, $D['region'], '0', 0, 'L', true);//
		$pdf->Cell(28, 5, $posname, '0', 0, 'L', true);
		$pdf->Cell(7, 5, $D['empgrade'], '0', 0, 'L', true);
		$pdf->Cell(27, 5, $D['deptid'], '0', 0, 'L', true);
		
		$TOTAL_SALARY+=floatval(decrypt($r[9]));
		$TOTAL_TRANSPORT+=floatval(decrypt($r[10]));
		$TOTAL_CAR+=floatval(decrypt($r[11]));
		$TOTAL_COMM+=floatval(decrypt($r[12]));
		$TOTAL_OTHER+=floatval(decrypt($r[13]));
		
		$pdf->Cell(15, 5, number_format(floatval(decrypt($r[9])),  0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format(floatval(decrypt($r[10])), 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format(floatval(decrypt($r[11])), 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format(floatval(decrypt($r[12])), 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format(floatval(decrypt($r[13])), 0, '.', ','), '0', 0, 'L', true);
		
		/*GetCuttOFF($from_years,intval($from_month),'1');
		$datepicker=$cut1;
		$datepicker2=$cut2;*/
		
		$S="SELECT * FROM `tbpayprocessa` WHERE `empid`='".$r['Emp_ID']."' AND `datefr` = '$datepicker' AND `datetl` = '$datepicker2' AND `processpay` = 'sly'";
		// echo $S."<br/>";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		
		$TOTAL_THP+=floatval(decrypt($D['bankamount']));
		
		$pdf->Cell(17, 5, number_format(floatval(decrypt($D['bankamount'])), 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(17, 5, number_format(floatval(decrypt($D['bankamount'])), 0, '.', ','), '0', 0, 'L', true);
		$Jum_Row++;
		
	}
	
	function cetak_footer(){
		global $pdf; global $r; global $datepicker; global $datepicker2;
		global $TOTAL_SALARY; global $TOTAL_TRANSPORT; global $TOTAL_CAR; global $TOTAL_COMM; global $TOTAL_OTHER; global $TOTAL_THP;
		global $arrmnth; global $from_month;
		
		
		$pdf->SetFillColor(251,215,191);
		
		$pdf->Ln();
		$pdf->Cell(20, 5, "", '0', 0, 'L', true);
		
		$pdf->Cell(10, 5, "", '0', 0, 'L', true);//
		$pdf->Cell(28, 5, "", '0', 0, 'L', true);
		$pdf->Cell(7, 5, "", '0', 0, 'L', true);
		$pdf->Cell(27, 5, "", '0', 0, 'L', true);
		$pdf->Cell(15, 5, "Total : ".number_format($TOTAL_SALARY,  0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format($TOTAL_TRANSPORT, 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format($TOTAL_CAR, 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format($TOTAL_COMM, 0, '.', ','), '0', 0, 'L', true);
		$pdf->Cell(10, 5, number_format($TOTAL_OTHER, 0, '.', ','), '0', 0, 'L', true);
		
		$pdf->Cell(17, 5, number_format($TOTAL_THP, 0, '.', ','), '0', 0, 'L', true); 
		$pdf->Cell(17, 5, number_format($TOTAL_THP, 0, '.', ','), '0', 0, 'L', true);
		
		$pdf->Ln();
		$pdf->Cell(17,2,"Jakarta, ".date("d")." ".$arrmnth[ceil($from_month)]." ".date("Y"),'0',0,'L',false);
		$pdf->Ln();
		$pdf->Cell(87,10,"Prepared by,",'0',0,'L',false);
		$pdf->Cell(67,10,"Checked by,",'0',0,'L',false);
		$pdf->Cell(17,10,"Approved by,",'0',0,'L',false);
		$pdf->Ln();
		$pdf->Cell(87,9,"Henry Rezekinta Barus",'0',0,'L',false);
		$pdf->Cell(67,9,"Sri Wahyuningsih",'0',0,'L',false);
		$pdf->Cell(17,9,"Lucas Djunaedi",'0',0,'L',false);
		
		
	}
	
	function cetak_header(){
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
		global $Region;
		
		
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
	
		if ($ordpage % 2 != 0){
			$pdf->AddPage();
		}
		
		
		// $pdf->Cell(150, 5, "Testestes", 0, 0, 'C');
		// $pdf->Ln();
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Arial','B','5');
		
		// $pdf->Cell(150, 5, $namecompany, 0, 0, 'C');
		// $pdf->Ln();
		// $pdf->Cell(150, 5, $judul, 0, 0, 'C');
		// $pdf->Ln();
		
		// Garis
		$w=145;			
	
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Arial','B','6');
		list($codec,$namac)=explode(",",$companyids);
		
		$pdf->Cell(15,3, "Payroll ".$from_years, '0',0,'L',false);
		$pdf->Ln();
		$pdf->Cell(15,3, strtoupper($Region), '0',0,'L',false);
		
		
		$pdf->SetFont('Arial','B','4');
		$pdf->Ln();
		$pdf->Cell(20, 3, "NAME", '1', 0, 'L', false);
		$pdf->Cell(10, 3, "COMPANY", '1', 0, 'L', false);
		$pdf->Cell(28, 3, "POSITION", '1', 0, 'L', false);
		$pdf->Cell(7, 3, "GRADE", '1', 0, 'L', false);
		$pdf->Cell(27, 3, "DEPT", '1', 0, 'L', false);
		$pdf->Cell(15, 3, "SALARY", '1', 0, 'L', false);
		$pdf->Cell(10, 3, "TRANSPORT", '1', 0, 'L', false);
		$pdf->Cell(10, 3, "CAR", '1', 0, 'L', false);
		$pdf->Cell(10, 3, "COMM", '1', 0, 'L', false);
		$pdf->Cell(10, 3, "OTHER", '1', 0, 'L', false);
		$pdf->Cell(17, 3, "THP", '1', 0, 'L', false);
		$pdf->Cell(17, 3, "AMMOUNT", '1', 0, 'L', false);
		$pdf->Ln();
	}
	
function getAmount($money){
	
    $cleanString = preg_replace('/([^0-9\.,])/i', '', $money);
    $onlyNumbersString = preg_replace('/([^0-9])/i', '', $money);

    $separatorsCountToBeErased = strlen($cleanString) - strlen($onlyNumbersString) - 1;

    $stringWithCommaOrDot = preg_replace('/([,\.])/', '', $cleanString, $separatorsCountToBeErased);
    $removedThousendSeparator = preg_replace('/(\.|,)(?=[0-9]{3,}$)/', '',  $stringWithCommaOrDot);

    return (float) str_replace(',', '.', $removedThousendSeparator);
}
	
function selisihnormal($jam_masuk, $jam_keluar) {  
	global $datenow;

	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($H,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$H;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	//pulang pagi	
	if($dtAkhir < $dtAwal){
		$totaljam=date("H:s",(mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir - $dtAwal;	
	}

	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60)- $jam[0];	
	$sisamenit2=abs($sisamenit*60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);
		
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisih($jam_masuk, $jam_keluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2)<2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1, $m1, $s1, substr($tglmasuk, 5, 2), substr($tglmasuk, 8, 2), substr($tglmasuk, 0, 4));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, substr($tglkeluar, 5, 2),substr($tglkeluar, 8, 2), substr($tglkeluar, 0, 4));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function setholiday($tgl){
	global $datenow; global $work_day; global $arrholiday;	
	
	for ($inth=1; $inth <= count($arrholiday); $inth++){		
		if ($arrholiday[$inth]["holidaydate"] == $tgl){		
			$work_day=2;
		}//endif
	}//end for 
}//function holiday
