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
	$cc=$_GET["cc"];	
	if ($process==1){ // Process = Salary
		$processpay="sly";
	}else if($process==2){ // Process = THR
		$processpay="thr";
	}else if($process==3){ // Process = Bonus
		$processpay="bns";
	}else if($process==4){ // Process = Overtime
		$processpay="ovr";
	}
	
	GetCuttOFF($from_years,$from_month,$process,$category,$cc);
	$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	

    list($Y1, $M1, $D1)=explode("-", $datepicker);
    list($Y2, $M2, $D2)=explode("-", $datepicker2);
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);

   
	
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

	$query="SELECT * FROM `tbpayprocessa_thr` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
			a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2'";	
	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	
	$query .= " AND (b.`empcatid`='$category')";
	$query .= " AND (b.`empstsid`<>'5,Expatriate' AND b.`empstsid`<>'6,Outsourcing' AND b.`empstsid`<>'3,Not Active')";
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`deptid`,b.`firstname`";
	
	// echo $query;exit;
	// 1DD+++++++++-----TTTT--
	// 1DD+++++++++-----TTTT---
	// echo $query;exit;

	$total_byDept_THR=0;
	$total_byDept_PPH21=0;
	$total_byDept_THRS=0;
	$Gtotal_byDept_THR=0;
	$Gtotal_byDept_PPH21=0;
	$Gtotal_byDept_THRS=0;

	//echo $query;die;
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
		
		HEADER_rep();
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			if ($r['ammount_thr']!='0'){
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
				if($dr){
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
				
				
				if ($vslry == "c" && $viewgroup == "c"){
					$ordpage++;					
					if (($BAG_DEP<>$r['deptid'] && $BAG_DEP<>"")){						
						// echo "202=====================================>FOOTER <br><br>";					
						FOOTER_rep();
						
						$total_byDept_THR=0;
						$total_byDept_PPH21=0;
						$total_byDept_THRS=0;

						$noUrut=1;
						$pdf->AddPage();
						HEADER_rep();
					}
					cetak();
				}
				
				$BAG_DEP=$r['deptid'];
			}
		}
		
		FOOTER_rep();
		
		//grand total
		$pdf->Ln();
		$pdf->SetFont('Arial','B','8');		
		
		$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
		$pdf->Cell(104, 5, "GRAND TOTAL", 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($Gtotal_byDept_THR), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($Gtotal_byDept_PPH21), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($Gtotal_byDept_THRS), 0, '.', ','), 'TRB', 0, 'C', false);

		$pdf->Output();
		$pdf->Close();
		
	}
	
	function FOOTER_rep(){		
		
		global $pdf;
		global $total_byDept_THR;
		global $total_byDept_PPH21;
		global $total_byDept_THRS;
		
	
		
		$pdf->Ln();
		$pdf->SetFont('Arial','B','8');		
		
		$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
		$pdf->Cell(104, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($total_byDept_THR), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($total_byDept_PPH21), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($total_byDept_THRS), 0, '.', ','), 'TRB', 0, 'C', false);
		
	}

	function HEADER_rep(){
		
		global $username;	
		global $pdf;
		global $r;
		global $companyids;	
		global $simbol;
		global $category;
		global $simbol;		
		
		
		
		$pdf->SetFont('Arial','B','8');		
		// Garis
		$w=10;			
		
		$pdf->SetMargins($w, 10);
		
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Arial','B','8');
		list($codec,$namac)=explode(",",$companyids);
		//$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
		$pdf->Cell(5, 8, $namac, '0', 0, 'L', false);
		$pdf->Ln();

		$pdf->Cell(80, 8, "THR TAHUN :".$r['yearpay'], '0', 0, 'L', false);
		$pdf->Cell(80, 8, "PERIODE : ".date("d M y",strtotime($r['datefr']))." s/d ".date("d M y",strtotime($r['datetl'])), '0', 0, 'L', false);
		$pdf->Cell(250, 8, "HARIAN ATM", '0', 0, 'L', false);
		
		$pdf->Ln();		
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
		$pdf->Cell(9, 5, "No", 'TR', 0, 'C', false);
		$pdf->Cell(20, 5, "Nik", 'TR', 0, 'L', false);
		$pdf->Cell(40, 5, "Nama", 'TR', 0, 'L', false);
		$pdf->Cell(20, 5, "Tgl Join", 'TR', 0, 'C', false);
		$pdf->Cell(15, 5, "TH/BL", 'TR', 0, 'C', false);
		$pdf->Cell(20, 5, "THR", 'TR', 0, 'C', false);
		$pdf->Cell(20, 5, "PPH21", 'TR', 0, 'L', false);
		$pdf->Cell(20, 5, "TOTAL THR", 'TR', 0, 'L', false);
		$pdf->Cell(20, 5, "PARAF", 'TR', 0, 'C', false);
		
	}
	
	function cetak(){		
		global $pdf;
		global $r;
		global $noUrut;
		global $total_byDept_THR;
		global $total_byDept_PPH21;
		global $total_byDept_THRS;
		global $Gtotal_byDept_THR;
		global $Gtotal_byDept_PPH21;
		global $Gtotal_byDept_THRS;

		
		// Garis
		$w=145;			
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empcatid']);
		$tax=explode(",",$r['maritalsts']);

		if ($noUrut==1){
			$dept=explode(",",$r['deptid']);
			$pdf->SetFont('Arial','B','8');
			$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
			$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
			$pdf->Cell(184, 5, $dept[1]." (".$empst[1].")", 'TRB', 0, 'L', false);	
			//$pdf->Cell(20, 5, "", 'LT', "0", 'R', false);
			$pdf->Ln();
		}
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
		$pdf->Cell(9, 5, $noUrut, 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, $r['empid'], 'TRB', 0, 'L', false);
		$pdf->SetFont('Arial','','6');
		$pdf->Cell(40, 5, $r['firstname']." ".$r['midname'], 'TRB', 0, 'L', false);

		$pdf->SetFont('Arial','','8');
		$pdf->Cell(20, 5, $r['hiredate'], 'TRB', 0, 'C', false);

		$arr_mk=explode(",",$r['masa_kerja']);
		$thn_mk=0;
		$bulan_mk=0;
		$tahun_mk=0;

		if ($arr_mk[0]!=""){
			$bulan_mk=stripos($arr_mk[0],"Bulan");
			$tahun_mk=stripos($arr_mk[0],"Tahun");
			
			if ($tahun_mk!=0){
				$thn_mk=intval(substr($arr_mk[0],0,2));	
			}

			if ($bulan_mk!=0){
				$thn_mk=0;
				$bln_mk=intval(substr($arr_mk[0],0,2));	
			}
		}

		if ($arr_mk[1]!=""){
			$bln_mk=intval(substr($arr_mk[1],0,2));
		}

		$pdf->Cell(15, 5, $thn_mk."/".$bln_mk, 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, number_format(floatval($r['ammount_thr']), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, $r['ammount_pph21'], 'TRB', 0, 'C', false);
		$sisa_thr=$r['ammount_thr']-$r['ammount_pph21'];
		$pdf->Cell(20, 5, number_format(floatval($sisa_thr), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(20, 5, "", 'TRB', 0, 'C', false);
		
		$total_byDept_THR+=$r['ammount_thr'];
		$total_byDept_PPH21+=$r['ammount_pph21'];
		$total_byDept_THRS+=$sisa_thr;

		$Gtotal_byDept_THR+=$r['ammount_thr'];
		$Gtotal_byDept_PPH21+=$r['ammount_pph21'];
		$Gtotal_byDept_THRS+=$sisa_thr;

	}
