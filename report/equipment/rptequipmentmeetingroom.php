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
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$dirpay=explode("payroll_report.php",$_SERVER['SCRIPT_FILENAME']);
	
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	
	$email=$_GET['email'];
	
	$titleid=str_replace("*","",$_GET['titleid']);
	$companyids=$_GET["companyid"];
	$category=$_GET["category"];		
	$from_month=$_GET["from_month"];
	$from_years=$_GET['from_years'];
	
	$monthyear=$from_years."-".$from_month."-01";
	// echo "tit ".$titleid." comp ".$companyids." cat ".$category." month ".$from_month." year ".$from_years;exit;
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	$fh = @fopen("empid_report_bpjs_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_bpjs_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
			
	if(!empty($theData)){
		$num=0;
		$max_receive="";
		
		// $lines=@explode("", $theData);
	}

	$Arr_ex=explode(",",$theData);
	$Arr_Uniq=array_unique($Arr_ex);
	$Juml_arr=max(array_keys($Arr_Uniq));

	$emp_arr="`tbempinfa`.`empid` IN ( ";
	$JUMLAH_EMP=1;
	
	for($AA=1;$AA<=$Juml_arr;$AA++){
		if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
			$emp_arr.=",";
			$JUMLAH_EMP++;									
		}
		// echo $Arr_Uniq[$AA]."<br/>";
		$empid=trim($Arr_Uniq[$AA]);
		$emp_arr.="'".$empid."'";
	}
	$emp_arr.=")";
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	
	$roomname=$_GET['roomname'];
	$WHERE="";
	
	if($roomname<>""){
		$WHERE=" (`idx_data`='$roomname')";
	}
	// Table level SQL
	$EW_REPORT_TABLE_SQL_FROM = "`tbequipmeetingroom`";
	$query = "SELECT *  FROM " . $EW_REPORT_TABLE_SQL_FROM;
	$roomname=$_GET['roomname'];
	
	if($roomname<>""){
		$WHERE=" (`idx_data`='$roomname')";
	}
	
	if($WHERE<>""){
		$query = "SELECT *  FROM " . $EW_REPORT_TABLE_SQL_FROM." WHERE ".$WHERE;
	}
	
	// echo $query;exit;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	$datepicker=$_GET['datepicker'];
	$datepicker2=$_GET['datepicker2'];
	$hourin=$_GET['hourin'];
	$hourout=$_GET['hourout'];
	
	if ($r['idx_data']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;	
		if ($email==""){
			$pdf = new FPDF('P','mm', 'A4');		
		}
		$pdf->AddPage();
		$noUrut=0;
		$nx=1;
		$sql = sql_query ($query);
		$First=1;
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			$namecompany="";
			$empid=$r['empid'];
			$positionid=$r['positionid'];
			
			if ($cekcompany!=0){
				$companys=(!empty($r['companyid']))?$r['companyid']:"";				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}else{
				$companys=$r['companyid'];				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}
				
			//baca groupnya			
			if (strtolower($username) == "admin") $viewgroup="c";
			
			$viewgroup="c";
			$ordpage++;
			$noUrut++;
			
			cetak();
			$First=1;
		}
		
		if ($email==''){			
			$pdf->Output();
			$pdf->Close();
		}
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
	global $datepicker;
	global $datepicker2;
	global $empid;
	global $category;
	global $paygroup;
	global $gp;
	global $otid;
	global $vslry;
	global $arrholiday;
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
	global $hasil_bpjstk_jht; global $hasil_bpjstk_jp; global $hasil_bpjs_kes;global $pengali; global $TotalBPJS;
	global $pengaliawal;
	global $nx;
	global $hourin;
	global $hourout;
	global $First;
	
	$pdf->SetFont('Arial','B','7');
	
	// Garis
	$w=145;			
	
	$pdf->SetMargins(35, 10);
	$pdf->SetLineWidth(0.25);
			
	$datenow=$r['datetl'];
	$yearfr=substr($r['datefr'],0,4);
	$dept=explode(",",$r['deptid']);
	$ttl=explode(",",$r['titleid']);
	$empst=explode(",",$r['empsts']);
	$tax=explode(",",$r['maritalsts']);
		
	// Baris 1 Isi 3 Kolom
	//$pdf->Ln();
	
	
	list($codec,$namac)=explode(",",$companyids);
	
	$pdf->SetFont('Arial','','8');		
	
	
	// headera();
	
	$select = "select * from `tbequipreqmeetingroom` WHERE `id_meetingroom`='".$r['idx_data']."'";
	if($datepicker<>"" || $datepicker2<>""){
		$select .= " and `datet` between '$datepicker' and '$datepicker2'";
	}
	
	if($hourin<>"" || $hourout<>""){
		$select.=" AND `starth`>='$hourin' AND `endh`<='$hourout'";
	}
	$select.=" ORDER BY `datet` ASC ";
	$qselect = sql_query($select);
	
	WHILE($dselect = sql_fetch_array($qselect,1)){
		$attendee=$dselect['empid_req'];
		$pecah_attendee=explode(",",trim($attendee));
		$count_attendee=count($pecah_attendee)-1;
		
		for($idx_att=0;$idx_att<=$count_attendee;$idx_att++){
			$nn++;
			
			if($pecah_attendee[$idx_att]<>""){
				$nx++;
				$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$pecah_attendee[$idx_att]."'";
				$Q_empid=sql_query($S_empid);
				$D_empid=sql_fetch_array($Q_empid,1);
				$fullname=$D_empid['firstname']." ".$D_empid['midname']." ".$D_empid['lastname'];
				list($divid,$divname)=explode(",",$D_empid['divisionid']);
				
				if ($nx%53==0) {
					$pdf->AddPage();
					// $First=2;
					
					headera();
					$nx=1;
				
				}
				
				if($First==1){
					
					headera();
					$First=2;
				}
				
				$pdf->Ln();
				$pdf->Cell(-30, 5, "", '0', "0", 'R', false);
				$pdf->Cell(15, 5, $D_empid['empid'], '1', "0", 'L', false);
				$pdf->Cell(40, 5, $fullname, '1', "0", 'L', false);
				$pdf->Cell(40, 5, $divname, '1', "0", 'L', false);
				$datet= date("d-M-Y",strtotime($dselect['datet']));
				$pdf->Cell(19, 5, $datet, '1', "0", 'L', false);
				$tstarth= substr($dselect['starth'],0,5);
				$tendh=substr($dselect['endh'],0,5);
				$pdf->Cell(15, 5, $tstarth, '1', "0", 'L', false);
				$pdf->Cell(15, 5, $tendh, '1', "0", 'L', false);
				
				if($dselect['status_rm']==1){
					$status="Canceled";
				}else{
					$status="Booked";
				}
				
				$pdf->Cell(14, 5, $status, '1', "0", 'L', false);
				$pdf->Cell(45, 5, substr($dselect['descr'],0,30), '1', "0", 'L', false);
			}
		}
	}
	
	$pdf->Ln();		
	
	if (($ordpage % 6 == 0)){				
		$pdf->AddPage();
	}
	
}
	
function headera(){
	global $r;
	global $nx;
	global $pdf;
	global $datepicker;
	global $datepicker2;
	global $hourin;
	global $hourout;
	
	$nx++;
	$pdf->Ln();
	$pdf->Cell(-30, 5, "", '0', "0", 'R', false);
	$pdf->Cell(50, 5, $r['name_room'], '', "0", 'L', false);
	$dtp=date('d-M-Y',strtotime($datepicker));
	$dtp2=date('d-M-Y',strtotime($datepicker2));
	$htp=$hourin;
	$htp2=$hourout;
	
	if($datepicker<>"" && $datepicker2<>""){
		$pdf->Cell(60, 5, "Periode : ".$dtp." s/d ".$dtp2, '', "0", 'L', false);
	}
	// if($htp
	if($hourin<>"" && $hourout<>""){
		$pdf->Cell(50, 5, "Time : ".$htp." s/d ".$htp2, '', "0", 'L', false);
	}
	
	$nx++;
	$pdf->Ln();
	$pdf->Cell(-30, 5, "", '0', "0", 'R', false);
	$pdf->Cell(15, 5, "Empid", '1', "0", 'C', false);
	$pdf->Cell(40, 5, "Fullname", '1', "0", 'C', false);
	$pdf->Cell(40, 5, "Divisi", '1', "0", 'C', false);
	$pdf->Cell(19, 5, "Date", '1', "0", 'C', false);
	$pdf->Cell(15, 5, "Start Hour", '1', "0", 'C', false);
	$pdf->Cell(15, 5, "End Hour", '1', "0", 'C', false);
	$pdf->Cell(14, 5, "Status", '1', "0", 'C', false);
	$pdf->Cell(45, 5, "Description", '1', "0", 'C', false);
}
