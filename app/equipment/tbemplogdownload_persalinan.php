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
		
		$pdf->SetMargins(55, 10);
			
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
		
		$pdf->SetFont('Arial','','10');		
		$pdf->Ln();
		
		$pdf->Cell(-30, 4, "", '0', "0", 'L', false);
		$pdf->Cell(10, 4, "Bapak/Ibu Pimpinan Perusahaan", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "PT.Mulia Knitting Factory", '0', "0", 'L', false);
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(1, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "Perihal : Permohonan Bantuan Biaya Persalinan", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'L', false);
		$pdf->Cell(10, 4, "Dengan hormat,", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "Saya yang bertandatangan di bawah ini :", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "Nama", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, $r['firstname']." ".$r['midname']." ".$r['lastname'], '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "NIK", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, $r['NIK'], '0', "0", 'L', false);
		$pdf->Ln();
		list($deptid,$deptname)=explode(",",$r['deptid']);
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "Bagian", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, $deptname, '0', "0", 'L', false);
		$pdf->Ln();
		$tmk= hitung_umur($r['hiredate']);
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "TMK", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, $tmk, '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "Status Peserta BPJS Kesehatan", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, "Perusahaan/Mandiri (Pribadi)/Peserta Penerima Bantuan Iuran", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "", '0', "0", 'L', false);
		$pdf->Cell(2, 4, "", '0', "0", 'L', false);
		$pdf->Cell(2, 4, "(KIS)/Non BPJS Kesehatan *)", '0', "0", 'L', false);
		$pdf->Ln();
		
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(53, 4, "Status persalinan", '0', "0", 'L', false);
		$pdf->Cell(2, 4, ":", '0', "0", 'L', false);
		$pdf->Cell(2, 4, "Normal/Operasi Caesar *)", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "Dengan ini saya mengajukan permohonan bantuan biaya pengobatan saya akibat sakit…………………….", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "……………………………………………………………………………………………………………….................", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "Demikian surat permohonan ini saya buat dengan sebenar-benarnya, dan apabila di kemudian hari ternyata", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "saya memberikan keterangan yang tidak sesuai dengan data sebenarnya, maka saya bersedia menerima", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "sanksi dalam bentuk apapun sesuai dengan Peraturan Perusahaan dan Hukum yang berlaku.", '0', "0", 'L', false);
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(55, 3, "", '0', "0", 'R', false);
		$dtnow=date("Y-m-d");
		$dtnow= date("d-M-Y",strtotime($dtnow));
		$pdf->Cell(42, 3, "Jakarta, ".$dtnow, '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-8, 3, "", '0', "0", 'R', false);
		$pdf->Cell(42, 3, "Mengetahui,", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(32, 3, "Kepala Bagian,", '0', "0", 'L', false);
		$pdf->Cell(53, 3, "Manager", '0', "0", 'L', false);
		$pdf->Cell(42, 3, "Yang mengajukan permohonan", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(32, 3, "( ____________ )", '0', "0", 'L', false);
		$pdf->Cell(53, 3, "( ____________ )", '0', "0", 'L', false);
		$pdf->Cell(32, 3, "( _________________ )", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(24, 3, "", '0', "0", 'R', false);
		$pdf->Cell(32, 3, "Dokter Perusahaan,", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(24, 4, "", '0', "0", 'R', false);
		$pdf->Cell(32, 4, "( ______________ )", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(-30, 4, "", '0', "0", 'R', false);
		$pdf->Cell(10, 4, "Catatan:", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-25, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "1.", '0', "0", 'L', false);
		$pdf->Cell(10, 4, "	*) = coret yang tidak perlu", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-25, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "2.", '0', "0", 'L', false);
		$pdf->Cell(10, 4, "Harap melampirkan :", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "a.", '0', "0", 'L', false);
		$pdf->Cell(5, 4, "Surat Permohonan", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "b.", '0', "0", 'L', false);
		$pdf->Cell(5, 4, "Kuitansi asli dan surat keterangan dari dokter/RS yang merawat.", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "c.", '0', "0", 'L', false);
		$pdf->Cell(5, 4, "Foto copy ID Card", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-20, 4, "", '0', "0", 'R', false);
		$pdf->Cell(5, 4, "d.", '0', "0", 'L', false);
		$pdf->Cell(5, 4, "Foto copy KTP", '0', "0", 'L', false);
		$pdf->Ln();
		$pdf->Cell(-25, 3, "", '0', "0", 'R', false);
		$pdf->Cell(5, 3, "3.", '0', "0", 'L', false);
		$pdf->Cell(10, 3, "Bantuan hanya diberikan kepada karyawan yang bukan peserta BPJS Kesehatan", '0', "0", 'L', false);
		$numA=0; $numB=0;
		$totalalw=0;
		
		
		// $THP=(getAmount($totalbs)+getAmount($totalalw))-getAmount($totalded);
		$THP = decrypt($r['netto']);
		$pdf->Ln();
		$pdf->Cell(124, 3, "", '0', 0, 'R', false);
		$pdf->Cell(10, 3, "", '0', 0, 'R', false);
		$pdf->Cell(30, 3," ", '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Ln();
		// $pdf->Ln();
		$pdf->Ln();
		// $pdf->Cell(4, 0, "", 1, 0, 'R', false);
		$pdf->Cell(-15, 0, "", 0, 0, 'R', false);
		$pdf->Cell(-15, 0, "", 0, 0, 'R', false);
		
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
