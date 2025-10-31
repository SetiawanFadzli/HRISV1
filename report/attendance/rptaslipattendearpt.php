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
    
    

	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");	
	
	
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

    // echo "90 =>".$theData."<br/>";
    //EXPLODE TANGGAL
    $date_ex=explode(">_<",$theData);
    $theData=trim($date_ex[0]);

    $Arr_ex=explode(",",$theData);
    $Arr_Uniq=array_unique($Arr_ex);
    $Juml_arr=max(array_keys($Arr_Uniq));

    // echo "43 =>".$Juml_arr."<br/>";
    $emp_arr="`empid` IN ( ";
    for($AA=1;$AA<=$Juml_arr;$AA++){
        if($emp_arr<>"`empid` IN ( "){
            $emp_arr.=",";
        }
        $empid=$Arr_Uniq[$AA];
        $emp_arr.="'".$empid."'";
    }
    $emp_arr.=")";
	
	
	
	$where="";
	// $empid="31001645";
	// $where.=" and (a.`empid`='$empid')";
	$where.=" AND ".$emp_arr;
	

	$dtstart=$_GET['datepicker'];
	$dtend=$_GET['datepicker2'];
	list($yy,$mm,$dd)=explode("-",$dtend);
	$namabulan=strtoupper($arrmnth[intval($mm)])." ".$yy;

	list($p1,$p2,$p3)=explode("-",$dtstart);
	$periode1=$p3." ".$arrmnth[intval($p2)]." " .$p1;

	list($p4,$p5,$p6)=explode("-",$dtend);
	$periode2=$p6." ".$arrmnth[intval($p5)]." " .$p4;

	
	$query="SELECT * FROM `tbempinfa`";
	$query.=" where ((Resigndate ='') OR (Resigndate >='$_GET[datepicker]')) ".$where." AND (empactive='Active') ";
	$query.=" ORDER BY divisionid,`deptid`, `firstname`,`midname` ASC";
	
	

	 //echo $query;die;
	$sql = mysqli_query($con,$query);
	$r= mysqli_fetch_array($sql,MYSQLI_ASSOC);
	// echo "138=>".$r['empid']."<br/>";
	if ($r['empid']==""){
		// echo "139 => <br/>";
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
				
		$pdf = new FPDF('P','mm', 'A4');		
				
		$pdf->AddPage();		
		$sql = mysqli_query ($con,$query);
		$empid_lama="";
		$mnth_lama="";
		$totallate=0;		
		$noUrut=0;
		
		while($r = mysqli_fetch_array($sql,MYSQLI_ASSOC)){
			$noUrut++;

			
			HEADER_rep();
			$totallate="00:00:00";
			$countizin=0;
			$totalx=0;
			$bdh=0;
			$mmn=0;

			
			$empid=$r['empid'];
			$nama=$r['firstname']." ".$r['midname']." ".$r['lastname'];

			list($kdb,$namab)=explode(",",$r['divisionid']);
			list($kdd,$namad)=explode(",",$r['deptid']);
			$bagian=$namab."/".$namad;

			//total late
			$cek="SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(late))) AS totallate FROM rpt_dailytsa_fix WHERE 
				empid='".$empid."' AND datem BETWEEN '".$dtstart."' AND '".$dtend."'";
			//echo $cek;die;	
			$sql1 = mysqli_query ($con,$cek);
			$rcek = mysqli_fetch_array($sql1,MYSQLI_ASSOC);
			$totallate=$rcek['totallate'];
			list($hr,$mnt,$dtk)=explode(":",$totallate);

			$totallate=$hr.":".$mnt;

			$bdh=$hr * 3600;
			$mmn=$mnt * 60;
			$totalx=$bdh+$mmn;

			if ($totalx<3600){
				$totallate='';
			}

			//total izin
			$cekstr = "select SUM(DURING) as total from tbaleavea where empid='" . $empid . "' and `datet` 
			between '" . $dtstart . "' and '" . $dtend . "' and ((`leaveid` like 'CDT%') and `leaveid`<>'' or (`letter`='u'  )) and `approved2`='c'";			
			//echo $cekstr;die;
			$rcekg = mysqli_query($con,$cekstr);
			$dcekg = mysqli_fetch_array($rcekg, MYSQLI_ASSOC);
			$countizin = $dcekg['total'];


			//record not founda tambah ijin juga
			$cek="SELECT count(*) AS totalalpha FROM rpt_dailytsa_fix WHERE `descr`='Record Not Found' and 
				empid='".$empid."' AND datem BETWEEN '".$dtstart."' AND '".$dtend."'";
			//echo $cek;die;	
			$sql1 = mysqli_query ($con,$cek);
			$rcek = mysqli_fetch_array($sql1,MYSQLI_ASSOC);
			$countizin+=$rcek['totalalpha'];

			
			cetak();			
			//footer();
			if ($noUrut % 6 == 0){
				//echo "tambahpage<br>";
				$pdf->AddPage();
			}
		}
		
		// echo "98 ".$query."<br>";
		// exit;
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
		global $namabulan;
		global $periode1;
		global $periode2;
		global $noUrut;
		//global $ttt;

		$pdf->SetMargins(40, 5);		
		$pdf->SetLineWidth(0.25);			
		
		
		//$ttt=$noUrut % 7;

		list($codec,$namac)=explode(",",$companyids);
		$pdf->Ln();
		
		$pdf->Ln();
		$pdf->SetFont('Times','B','8');			
		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(185, 3.5, $namac, 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(185, 3.5, "", 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->SetFont('Times','','8');	
		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(185, 3.5, "Bulan : ".$namabulan. " (Periode ".$periode1." - ".$periode2.")", 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->SetFont('Times','B','8');			
		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(185, 3.5, "SLIP POTONGAN GAJI KARYAWAN STAFF (Bulanan)", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(100, 3.5, "", 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 			
		$pdf->Cell(20, 3.5, "Total Absen", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 		
		$pdf->Cell(63, 3.5, "Total Jam Terlambat", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(100, 3.5, "", 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Cell(20, 3.5, "Ijin", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 		
		$pdf->Cell(63, 3.5, "@Jam 1/173 x Gaji/Bulan", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

			
		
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
		global $totallate;
		global $countizin;
		global $nama;
		global $bagian;
		// if ((($empid_lama <> $empid) && ($ordpage<>1)) || ($ordpage % 30 == 0)){
		
		
		
		$pdf->SetFont('Times','','8');
		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(100, 3.5, "Nama   : ".$nama, 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Cell(20, 3.5, $countizin, 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 		
		$pdf->Cell(63, 3.5, $totallate, 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(100, 3.5, "NIK      : ".$r['NIK'], 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Cell(20, 3.5, "", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 		
		$pdf->Cell(63, 3.5, "", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();

		$pdf->Cell(-30, 3.5, "", 'B', "0", 'R', false);
		$pdf->Cell(1, 3.5, "", 'LTB', 0, 'C', false); 		
		$pdf->Cell(100, 3.5, "Bagian  : ".$bagian, 'TB', 0, 'L', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Cell(20, 3.5, "", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 		
		$pdf->Cell(63, 3.5, "", 'TB', 0, 'C', false); 
		$pdf->Cell(1, 3.5, "", 'TRB', 0, 'C', false); 
		$pdf->Ln();
		
		$pdf->SetFont('Times','','7');
		$pdf->Cell(-30, 3.5, "", '0', "0", 'R', false);
		$pdf->Cell(185, 3.5, "Keterangan : Total Potongan di seseuaikan dengan Jumlah Operasional masing-masing karyawan", 'LTB', "0", 'L', false);
		$pdf->Cell(2, 3.5, "", 'TRB', 0, 'C', false); 
		
		$pdf->Ln();
		$pdf->Ln();
		// $pdf->Cell(4, 0, "", 1, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);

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
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Ln();
		$pdf->Ln();
		// $pdf->Cell(4, 0, "", 1, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);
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
		
		$pdf->SetFont('Times','','7');
		$pdf->Cell(-30, 3.5, "", '0', "0", 'R', false);
		$pdf->Cell(185, 3.5, "Keterangan : Total Potongan di seseuaikan dengan Jumlah Operasional masing-masing karyawan", 'LTB', "0", 'L', false);
		$pdf->Cell(2, 3.5, "", 'TRB', 0, 'C', false); 
		
		$pdf->Ln();
		$pdf->Ln();
		// $pdf->Cell(4, 0, "", 1, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);
		$pdf->Cell(-15, 1, "", 0, 0, 'R', false);
		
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
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);*/
		// $pdf->Cell(2, 0, "", 1, 0, 'R', false);
		// $pdf->Cell(2, 0, "", 0, 0, 'R', false);
		// $pdf->Cell(2, 0, "", 1, 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(2, 2, "", 0, 0, 'R', false);
		$pdf->Ln();
		
		
		
	}


