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
	
	$dirpay=explode("payroll_report.php",$_SERVER['SCRIPT_FILENAME']);
	
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	
	
	
	
	//echo "dept ".$_GET['deptid'];
	//exit;

	
	
	setMyCookies("deptidpay", $deptid);
	

   
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid` like'%$deptid%'";}
	
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$query="SELECT * FROM `tbempinfa` WHERE `companyid`='$companyids' AND `divisionid`='DKA,Divisi Keuangan dan Administrasi' 
			AND `positionid`='MG,Manager'";
	$q=sql_query($query);
	$r=sql_fetch_array($q,MYSQLI_ASSOC);
	$advisorName=trim(trim($r["firstname"]." ".$r["midname"])." ".$r["lastname"]);
	$advisorSign=$r["imagesignature"];
	$where="";
	if($_GET['empid']<>""){
		$where.=" and (`rpt_dailytsa_fix`.`empid`='$_GET[empid]')";
		
	}
	
	if($_GET['category']<>""){
		
		$where.="and (`tbempinfa`.`empcatid`='".$_GET['category']."')";
	}
	
	if($divid<>""){
		$where.=" and `tbempinfa`.`divisionid`='$divid'";
	}

	if($deptid<>""){
		$where.=" and `tbempinfa`.`deptid`='$deptid'";
	}

	if($posid<>""){
		$where.=" and `tbempinfa`.`positionid`='$posid'";
	}
			
	if($wa<>""){
		$where.=" and `tbempinfa`.`placeofjob`='$wa'";
	}
		

	$query="SELECT *
FROM ";


	$query.=" `rpt_dailytsa_fix` inner join `tbempinfa` on 
`tbempinfa`.`empid`=`rpt_dailytsa_fix`.`empid` where 
`rpt_dailytsa_fix`.`datem` between '$_GET[datepicker]' and '$_GET[datepicker2]'";

	$query.="AND ((`tbempinfa`.Resigndate ='') OR (`tbempinfa`.Resigndate >='$_GET[datepicker]')) AND (`tbempinfa`.`empactive`='Active')".$where;
	
	$query.=" ORDER BY `tbempinfa`.NIK,`tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, `rpt_dailytsa_fix`.`datem` ASC";
	
	
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
				
			$pdf = new FPDF('P','mm', 'A3');		
				
		$pdf->AddPage();
		$noUrut=0;
		
		HEADER_rep();
		
		// echo $query."<br/>";
		
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			// for($jyk=1;$jyk<=6;$jyk++){ //For ini hanya untuk mengetes pengulangan, hapus saja jika sudah tidak terpakai
			$namecompany="";
			$empid=$r['empid'];
			$positionid=$r['positionid'];
			$noUrut++;
			if ($cekcompany!=0){
				$companys=(!empty($r['companyid']))?$r['companyid']:"";				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}else{
				$companys=$r['companyid'];				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}

			$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";
			$mysql=sql_query($query);
			$dr=sql_fetch_array($mysql,MYSQLI_ASSOC);
			if($r){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}
			
			$query="SELECT * FROM `tbsecdenyviewa` a INNER JOIN `tbsecusernamea` b ON a.`grpdenyviewa` = b.`grpdenyviewa`
                    WHERE a.`empid`='$r[empid]' AND b.`username` = '$username' AND b.`viewsalary`='c'";
			$mysql=sql_query($query);
			$data=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$num=sql_num_rows($mysql);
			if(strtolower($vslry) == "c"){ 
				if($num > 0){ 
					if(($data['empid'] == $r['empid']) && strtolower($username) != "admin")
						$vslry="c"; 	
					else
						$vslry="u"; 
				}else{
					  $vslry="c"; 
				}
			}
			
			//baca groupnya			
			if (strtolower($username) == "admin") $viewgroup="c";			
			if ($grpreport != ""){
				$str="select * from `tbempinfa` where `empid` = '$r[empid]'";
				$mys=sql_query($str);
				$f=sql_fetch_array($mys,MYSQLI_ASSOC);
				if (strtolower($f['grpreport']) == $username)
					$viewgroup="c";
				else
					$viewgroup="u";
			}else{
				$viewgroup="c";
			}

			if(strtolower(getMyCookies("keico_username")) == "everyone" && getMyCookies("keico_empid") == $r["empid"]){
				$viewgroup="c";
				$vslry="c";
			}
			
			$mysql=sql_query("select * from `tbempinfa` where empid='".$r['empid']."'");
			$row=sql_fetch_array($mysql,MYSQLI_ASSOC);					
			$paygroup=$row['paygrpid'];
			$otid=$row['otid'];
			$gp =$row['astekcalc'];
			$gaji=decrypt($row['salary']);
			$empcatid=$row['empcatid'];
			$empgrade=$row['empgrade'];
			$idmoneys=explode(",", $row['currid']);
			$idmoney=$idmoneys[0];
			
			$ynarr=$LVL[$row["paygrpid"]]["ynarr"];
			
			$idmoneyter=$idmoneys[1];
			//sgl rp nya dihilangkan saja
			
			$simbol="";
			
			$rapel=0;
            $jht1=0;
            $jht2=0;
            $jht3=0;
            $jht4=0;
			$start280=microtime(true);
           
			$end280=microtime(true);
			// Kosongkan Array pada data kolom
			for($i=0; $i < 50; $i++){
				$kolomA1[$i]=""; $kolomA2[$i]="0"; 
				$kolomB1[$i]=""; $kolomB2[$i]=""; 
			}
			
			// Isikan Array pada data kolom
			$n1=0; $n2=0; $n3=0;			
			$iurantht=0; $bpjsTK=0; $bpjsT37=0;
			$ttlA=0; $ttlB=0; $ttlAB=0; 
			$start316=microtime(true);
			
			$kursrp=1;
			$kursvalue='';
			
			
			
			$hasil280=$end280 - $start280;
			$end316=microtime(true);
			$hasil316= $end316 - $start316;
			// echo "438 =>".$hasil316."<br/>";
			// exit;
			
			$ttlter=$ttlAB;
			$ttlAB=$simbol .  number_format($ttlAB, 0, '.', ',');
			if ($ttlA < $ttlB){
				$ttlAB="(" . $sttlAB . ")"; 
				$ttlAB=str_replace("-","",$ttlAB);
			}
			
			$ttlA=$simbol . ". " . number_format($ttlA, 0, '.', ','); 
			if($ttlB <= 0){
				$ttlB=$ttlB * (-1);
				$ttlB=$simbol .  number_format($ttlB, 0, '.', ',');
			}else{
				$ttlB= $simbol .  number_format($ttlB, 0, '.', ',');
			}
			
			if ($vslry == "c" && $viewgroup == "c"){
				$ordpage++;

                

				cetak();
			}
			
			// if($noUrut % 120==0){
				// FOOTER_rep();
			// }
			// }//Tes pengulangan
			// echo "304 ->".$hasil280."<br/>";
			// exit;
		}
		// exit;
		// if (($ordpage % 120 == 0)){	
			// FOOTER_rep();
		// }
		
		
		
		
			// exit;
		$pdf->Output();
		$pdf->Close();
		
	}
	
	function FOOTER_rep(){
		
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
		global $noUrut;
		global $TOTAL_JUMLAH_UPAH;
		global $TOTAL_JUMLAH_SHIFT;
		global $TOTAL_HADIR;
		global $TOTAL_PRODUKSI;
		global $TOTAL_LAIN_LAIN;
		global $TOTAL_SPSI;
		global $TOTAL_BPJS_3;
		global $TOTAL_KOPERASI;
		global $TOTAL_PNJ_PRSH;
		global $TOTAL_BPJS_1;
		global $TOTAL_PPH21;
		global $TOTAL_TOTAL;
		global $total_bawah;
		global $total_bawah_deduc;
		global $GRAND_TOTAL;
		global $total_deduction;
		global $total_income;
		global $totalS2;
		global $totalS3;
		global $total_off;
		
		$cat_emp=explode(",",$category);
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
		
		
	
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Arial','B','7');
		
		// Garis
		$w=145;			
		
		$pdf->SetMargins(35, 10);
		
		$pdf->SetLineWidth(0.25);
		// $pdf->Cell(0, 0, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		// echo "562 =>".$datenow."<br/>";
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		$pdf->Ln();
		
		
		
		$pdf->SetFont('Arial','','4');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 1, "0", 'R', false);
		$pdf->Cell(5, 3, "", 1, 0, 'L', false);
		$pdf->Cell(10, 3, "", 1, 0, 'L', false);
		$pdf->Cell(16, 3, "", 1, 0, 'C', false);
		$pdf->Cell(13, 3, "", 1, 0, 'C', false);
		$pdf->Cell(5, 3, "", 1, 0, 'R', false);
		$pdf->Cell(5, 3, "", 1, 0, 'C', false);
		$pdf->Cell(5, 3, "", 1, 0, 'C', false);
		$pdf->Cell(5, 3, "", 1, 0, 'C', false);
		$pdf->Cell(5, 3, "", 1, 0, 'C', false);
		$pdf->Cell(5, 3, "", 1, 0, 'C', false);
		$pdf->Cell(15, 3, "", 1, 0, 'C', false);
		
		
		$pdf->Cell(12, 3, $value, 1, 0, 'C', false);
		
		
		$pdf->Cell(12, 3, "", 1, 0, 'C', false);
		$pdf->SetFont('Arial','','8');
		$pdf->Ln();
		$pdf->Ln();
		
		
	}

	function HEADER_rep(){
		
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
		global $noUrut;
		
		
		$cat_emp=explode(",",$category);
		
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
		
		
	
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Arial','B','7');
		
		
		// Garis
		$w=145;			
		
		$pdf->SetMargins(35, 10);
		$pdf->Cell(0, 3, "", 0, 1, 'L');		
		//$pdf->Ln();
		$pdf->Cell(0, 5, "", 0, 1, 'L');	
		//$pdf->Ln();
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
		
		
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Arial','','8');
		list($codec,$namac)=explode(",",$companyids);
		$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
		$pdf->Cell(55, 8, $namac, '0', 0, 'L', false);
		list($ddid,$ddname)=explode(",",$r['deptid']);
		
		
		
		$pdf->SetFont('Arial','','8');
		
		$pdf->Ln();
		
		$pdf->SetFont('Arial','','4/');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
		$pdf->Cell(15, 3, "USER ID", 'TR', 0, 'L', false);
		$pdf->Cell(10, 3, "NIK", 'TR', 0, 'L', false);
		$pdf->Cell(16, 3, "Name", 'TR', 0, 'C', false);
		$pdf->Cell(20, 3, "Department", 'TR', 0, 'C', false);
		$pdf->Cell(10, 3, "Category", 'TR', 0, 'R', false);
		$pdf->Cell(10, 3, "Status", 'TR', 0, 'C', false);
		$pdf->Cell(10, 3, "Date", 'TR', 0, 'C', false);
		$pdf->Cell(10, 3, "Date Out", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "Shift", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "In", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "Out", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Working", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Normal Hour", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Late", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "SPL IN Early", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "SPL OUT Early", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "SPL IN", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "SPL OUT", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Real OT", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "Description", 'TR', 0, 'C', false);
		
		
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
		global $noUrut;
		GLOBAL $TOTAL_JUMLAH_UPAH;
		global $TOTAL_JUMLAH_SHIFT;
		global $TOTAL_HADIR;
		global $TOTAL_PRODUKSI;
		global $TOTAL_SPSI;
		global $TOTAL_BPJS_3;
		global $TOTAL_KOPERASI;
		global $TOTAL_PNJ_PRSH;
		global $TOTAL_BPJS_1;
		global $TOTAL_PPH21;
		global $TOTAL_TOTAL;
		global $BAG_DEP;
		global $total_bawah;
		global $total_bawah_deduc;
		global $GRAND_TOTAL;
		global $total_deduction;
		global $total_income;
		global $totalS2;
		global $totalS3;
		global $total_off;
		global $emp_temp;
		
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
		
		if ((($ordpage % 120 == 0) || ($emp_temp<>$r['empid'])) && ($ordpage<>1) ){
			
			
			$pdf->AddPage();
			HEADER_rep();
		}
	
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Arial','B','7');
		
		// Garis
		$w=145;			
		
		
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		
		
	
		
		$pdf->SetFont('Arial','','5');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LTB', "0", 'R', false);
		$pdf->Cell(15, 3, $r['empid'], 'TRB', 0, 'L', false);
		$pdf->Cell(10, 3, $r['NIK'], 'TRB', 0, 'L', false);
		$pdf->SetFont('Arial','','4');
		$pdf->Cell(16, 3, $r['firstname']." ".$r['midname'], 'TRB', 0, 'L', false);
		
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($ctid,$ctname)=explode(",",$r['empcatid']);
		list($stsid,$stsname)=explode(",",$r['empstsid']);
		
		$pdf->Cell(20, 3, $dpname, 'TRB', 0, 'C', false);
		$pdf->Cell(10, 3, $ctname, 'TRB', 0, 'R', false);
		$pdf->Cell(10, 3, $stsname, 'TRB', 0, 'C', false);
		$pdf->Cell(10, 3, $r['datem'], 'TRB', 0, 'C', false);
		$pdf->Cell(10, 3, $r['datem_out'], 'TRB', 0, 'C', false);
		
		if($r['day']<>"0"){
			$shiftid="NW";
		}
		
		$pdf->Cell(5, 3, $r['shiftid'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['timein'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['timeout'], 'TRB', 0, 'C', false);
		
		
		
		$pdf->Cell(15, 3, $r['totalworking'], 'TRB', 0, 'C', false);	
							
		$pdf->Cell(15, 3, $r['normalhour'], 'TRB', 0, 'C', false);											
						
						
		$pdf->Cell(15, 3, $r['late'], 'TRB', 0, 'C', false);	

		$pdf->Cell(15, 3, $r['splin_early'], 'TRB', 0, 'C', false);
						
		
		$pdf->Cell(15, 3, $r['splout_early'], 'TRB', 0, 'C', false);	
		$pdf->Cell(15, 3, $r['splin'], 1, 0, 'C', false);
		$pdf->Cell(15, 3, $r['splout'], 1, 0, 'C', false);
		$pdf->Cell(15, 3, $r['overtime'], 1, 0, 'C', false);
		$pdf->Cell(30, 3, $r['descr'], 1, 0, 'C', false);
		
		
		$numA=0; $numB=0;
		 $totalalw=0;
		 
		
		// echo "1070 =>".$ordpage."<br/>";
		
		$emp_temp=$r['empid'];
		
		$BAG_DEP=$r['deptid'];
		
	}
function getAmount($money)
{
	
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
