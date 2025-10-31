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
	
	
	//echo "dept ".$_GET['deptid'];
	//exit;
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

	// echo "43 =>".$Juml_arr."<br/>";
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
	
	// echo "81 =>".$emp_arr."<br/>";
	
	
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	
	$query="SELECT * FROM `tbempinfa` where `empactive`='Active'";	
	if (!empty($companyids))$query .= " AND `companyid`='$companyids'";
	
	
	$query.=" AND `tbempinfa`.`empid`='".$_GET['empid']."'";
	$query.=" ORDER BY deptid,`firstname`";
	
	// echo $query;exit;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;	
		
		if ($email==""){
			$pdf = new FPDF('P','mm', 'A4');		
		}
		$pdf->AddPage();
		$noUrut=0;
		
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			// for($jyk=1;$jyk<=6;$jyk++){ //For ini hanya untuk mengetes pengulangan, hapus saja jika sudah tidak terpakai
				//echo $empid." nomor urut ".$noUrut."<br>";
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
		}
		//exit;
		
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
	
		//echo "325 no urut ".$noUrut."<br>";
		
		$pdf->SetFont('Arial','B','7');
		
		// Garis
		$w=145;			
		
		$pdf->SetMargins(65, 10);
			
		//$pdf->Ln();
		
		//$pdf->Ln();
		
		$pdf->SetLineWidth(0.25);
				
		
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
		
		$pdf->SetFont('Arial','','8');		
		$pdf->Ln();
		
		$pdf->Cell(1, 3, "", '0', "0", 'R', false);
		$pdf->SetFont('Arial','','14');	
		$pdf->Cell(10, 3, "BUKTI PENGELUARAN KAS REALISASI", '0', "0", 'L', false);
		$pdf->SetFont('Arial','','8');	
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Tgl Pengeluaran Kas Sementara", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		$pdf->Cell(90, 3, "", 'B', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Tgl Beban/Pembelian akan dilakukan *", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		$pdf->Cell(90, 3, "", 'B', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Tgl Realisasi ke Finance **", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		$pdf->Cell(90, 3, "", 'B', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Diberikan kepada/Divisi", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		list($divid,$divname)=explode(",",$r['deptid']);
		// $dtnow=date("Y-m-d");
		$dtnow=$r['pointofdate'];
		$dtnow= date("d-M-Y",strtotime($dtnow));
		$pdf->SetFont('Arial','b');
		$pdf->Cell(90, 3, trim(strtoupper($r['firstname'])." ".strtoupper($r['midname'])." ".strtoupper($r['lastname']))." / ".$r['NIK']." / ".strtoupper($divname)." / ".$dtnow."", 'B', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Uang Sejumlah ", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		$S="SELECT * FROM `tbequipdonation` WHERE `donationgrp`='".$_GET['category']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		
		
		$SDONATION="SELECT * FROM `tbequipdonationemp` WHERE `empid`='".$r['empid']."' AND `datet`='".$_GET['datet']."' AND `donationgrp`='".$_GET['category']."'";
		// echo $SDONATION;
		// exit;
		$QDONATION=sql_query($SDONATION);
		$DDONATION=sql_fetch_array($QDONATION,1);
		$NOMINAL=$DDONATION['nominal'];
		
		$pdf->SetFont('Arial','b');
		$pdf->Cell(90, 3, "Rp. ".$NOMINAL."", 'B', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','i');
		$pdf->Cell(50, 3, "Terbilang", '0', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Cell(1, 3, ":", '0', "0", 'L', false);
		// $NOMINAL="1,500,000";
		$NOMINAL=str_replace(",","",$NOMINAL);
		// echo $NOMINAL;
		// EXIT;
		// $NOMINAL="1500000";
		$terbilang=trim(penyebut($NOMINAL));
		$pdf->SetFont('Arial','b');
		$pdf->Cell(90, 3, "#".$terbilang." RUPIAH#", 'B', "0", 'L', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'L', false);
		$pdf->Cell(50, 3, "", '0', "0", 'L', false);
		$pdf->Cell(1, 3, "", '0', "0", 'L', false);
		$pdf->Cell(90, 3, "", 'B', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Arial','b');
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "NO", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "KETERANGAN", '1', "0", 'C', false);
		$pdf->Cell(36, 5, "JUMLAH (RP)", '1', "0", 'C', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "Tunjangan ".$_GET['category'], '1', "0", 'L', false);
		$pdf->SetFont('Arial','b');
		$pdf->Cell(36, 5, $DDONATION['nominal'], '1', "0", 'C', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$tmk= hitung_umur($r['pointofdate']);
		
		$SDONATION="SELECT * FROM `tbequipdonationemp` WHERE `empid`='".$r['empid']."' AND `datet`='".$_GET['datet']."' AND `donationgrp`='".$_GET['category']."'";
		// echo $SDONATION;
		// exit;
		$QDONATION=sql_query($SDONATION);
		$DDONATION=sql_fetch_array($QDONATION,1);
		
		$keterangan=$DDONATION['descr'];
		$pdf->Cell(90, 5, $keterangan, '1', "0", 'L', false);
		
		$pdf->Cell(36, 5, "", '1', "0", 'C', false);
		$pdf->Ln();
		
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "Masa Kerja ± ".$tmk, '1', "0", 'L', false);
		$pdf->Cell(36, 5, "", '1', "0", 'C', false);
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "", '1', "0", 'C', false);
		$pdf->Cell(36, 5, "", '1', "0", 'C', false);
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "", '1', "0", 'C', false);
		$pdf->Cell(36, 5, "", '1', "0", 'C', false);
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", '1', "0", 'C', false);
		$pdf->Cell(90, 5, "", '1', "0", 'C', false);
		$pdf->SetFont('Arial','b');
		$pdf->Cell(36, 5,  $DDONATION['nominal'], '1', "0", 'C', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->SetFont('Arial','bi');
		$pdf->Cell(105, 5, "Sesudah Realisasi", '1', "0", 'C', false);
		$pdf->SetFont('Arial');
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "", 'LTR', "0", 'C', false);
		$pdf->Cell(19, 5, "", 'LTR', "0", 'C', false);
		$pdf->Cell(20, 5, "Atasan terkait", 'LTR', "0", 'C', false);
		$pdf->Cell(26, 5, "", 'LTR', "0", 'C', false);
		$pdf->Cell(25, 5, "Diserahkan", 'LTR', "0", 'C', false);
		$pdf->Ln();
		$pdf->Cell(-30, 5, "", '0', "0", 'L', false);
		$pdf->Cell(15, 5, "Direksi", 'LRB', "0", 'C', false);
		$pdf->Cell(19, 5, "GM/Manager", 'LRB', "0", 'C', false);
		$pdf->Cell(20, 5, "***", 'LRB', "0", 'L', false);
		$pdf->Cell(26, 5, "Kasir ***", 'LRB', "0", 'C', false);
		$pdf->Cell(25, 5, "Oleh", 'LRB', "0", 'C', false);
		$pdf->Ln();
		$pdf->Cell(-30, 16, "", '0', "0", 'L', false);
		$pdf->Cell(15, 16, "", 'LRB', "0", 'C', false);
		$pdf->Cell(19, 16, "", 'LRB', "0", 'C', false);
		$pdf->Cell(20, 16, "", 'LRB', "0", 'L', false);
		$pdf->Cell(26, 16, "", 'LRB', "0", 'C', false);
		$pdf->Cell(25, 16, "", 'LRB', "0", 'C', false);
		$pdf->SetFont('Arial','i','5');
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(10, 3, "*pengajuan dilakukan utk pembayaran yg akan dilakukan max 2 hari kedepan", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(10, 3, "**realisasi pengeluaran uang sementara max 3 hari kerja", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(10, 3, "***wajib di ttd oleh atasan terkait jika bukti/jumlah realisasi tdk sesuai standar agar dikoordinasikan & selesai dlm wkt 3 hari", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(10, 3, "****kasir tdk akan mengeluarkan uang jika pengambilan uang yg sebelumnya belum direalisasikan/lebih dr plafond", '0', "0", 'L', false);
		
		
		
		/*$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);*/
		
		$pdf->Ln();		
		
		if ($email=='yes'){			
			$pdf->AddPage();
		}else{
			// $tyty=25 % 5;
			// echo "643 =>".$tyty;
			// exit;
			if (($ordpage % 6 == 0)){				
				$pdf->AddPage();
			}
		}
		
		
		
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

function hitung_umur($tanggal_lahir) {
    list($year,$month,$day) = explode("-",$tanggal_lahir);
    $year_diff  = date("Y") - $year;
    $month_diff = date("m") - $month;
    $day_diff   = date("d") - $day;
    
	if ($month_diff < 0){
		$month_diff=date("m")+ 12;
		$month_diff = $month_diff-$month;
		$year_diff--;
	}elseif (($month_diff==0) && ($day_diff < 0)){
		$year_diff--;
	}
    return $year_diff." Tahun ".$month_diff. " Bulan";
}

function penyebut($nilai) {
	$nilai = abs($nilai);
	$huruf = array("", "SATU", "DUA", "TIGA", "EMPAT", "LIMA", "ENAM", "TUJUH", "DELAPAN", "SEMBILAN", "SEPULUH", "SEBELAS");
	// echo $nilai;
	// exit;
	$temp = "";
	if ($nilai < 12) {
		$temp = " ". $huruf[$nilai];
	} else if ($nilai <20) {
		$temp = penyebut($nilai - 10). " BELAS";
	} else if ($nilai < 100) {
		$temp = penyebut($nilai/10)." PULUH". penyebut($nilai % 10);
	} else if ($nilai < 200) {
		$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
		$temp = penyebut($nilai/100) . " RATUS" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
		$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
		$temp = penyebut($nilai/1000) . " RIBU" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
		$temp = penyebut($nilai/1000000) . " JUTA" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
		$temp = penyebut($nilai/1000000000) . " MILYAR" . penyebut(fmod($nilai,1000000000));
	} else if ($nilai < 1000000000000000) {
		$temp = penyebut($nilai/1000000000000) . " TRILYUN" . penyebut(fmod($nilai,1000000000000));
	}     
	return $temp;
}
