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
	$selectopt=$_GET["selectopt"];	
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
	
	
	if ($selectopt=="1"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
						a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and a.total_ot<>'0'";
		$query .= " AND (b.`empcatid`='$category')";
	}elseif ($selectopt=="2"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
		a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and (a.day_meal<>'0' or a.day_transport<>'0')";
		$query .= " AND (b.`empcatid`='$category')";
	}elseif ($selectopt=="3"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` INNER JOIN `tbemppersinfa` c ON a.`empid`=c.`empid` WHERE
		a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and (a.shift2<>'0' or a.shift3<>'0' or a.shift1n2sabtu<>'0')";
		$query .= " AND (b.`empcatid`='$category' OR (b.`empcatid`='3,Harian Lepas' AND b.`deptid`='STPM,SATPAM' AND c.`genderid`='2,Female'))";
	}

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	
	
	$query .= " AND (b.`empactive`='Active')";
	$query .= $myemp . $mydept . $mytitle;

	if ($selectopt=="3"){
		$query.=" ORDER BY b.`deptid`,b.`empcatid`,b.`firstname`";
	}else{
		$query.=" ORDER BY b.`deptid`,b.`firstname`";
	}
	
	//echo $query."<br>";
	//exit;
	// 1DD+++++++++-----TTTT--
	// 1DD+++++++++-----TTTT---
	// echo $query;exit;

	$buat_phl=0;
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
		
		$cekdata=0;
		$cekdata1=0;
		$cekdata2=0;
		HEADER_rep();
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			if ($selectopt=="1"){
				$cekdata=$r['total_ot'];
			}elseif ($selectopt=="2"){
				$cekdata=$r['day_meal'];
				$cekdata1=$r['day_transport'];
			}elseif ($selectopt=="3"){
				$cekdata=$r['shift2'];
				$cekdata1=$r['shift3'];
				$cekdata2=$r['shift1n2sabtu'];
			}
			//echo $cekdata."!=0 || ".$cekdata1."!=0 || ".$cekdata2."!=0<br>";
			if ($cekdata!=0 || $cekdata1!=0 || $cekdata2!=0){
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
					cetak();
				}
				
				$BAG_DEP=$r['deptid'];
			}
		}
		//die;
		FOOTER_rep();
		$pdf->Output();
		$pdf->Close();
		
	}
	
	function FOOTER_rep(){	
		global $pdf;
		global $gtot_record;
		global $selectopt;

		$pdf->Ln();
		$pdf->SetFont('Arial','B','8');		
		
		if ($selectopt=="1"){
			$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
			$pdf->Cell(2, 5, "", 'BLT', "0", 'R', false);
			$pdf->Cell(162, 5, "GRAND TOTAL", 'TRB', 0, 'C', false);		
			$pdf->Cell(20, 5, number_format(floatval($gtot_record), 0, '.', ','), 'TRB', 0, 'C', false);
		}elseif ($selectopt=="2"){
			$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
			$pdf->Cell(2, 5, "", 'BLT', "0", 'R', false);
			$pdf->Cell(150, 5, "GRAND TOTAL", 'TRB', 0, 'C', false);		
			$pdf->Cell(25, 5, number_format(floatval($gtot_record), 0, '.', ','), 'TRB', 0, 'C', false);
		}elseif ($selectopt=="3"){
			$pdf->Cell(-1, 5, "", '0', "0", 'R', false);
			$pdf->Cell(2, 5, "", 'BLT', "0", 'R', false);
			$pdf->Cell(156, 5, "GRAND TOTAL", 'TRB', 0, 'C', false);		
			$pdf->Cell(25, 5, number_format(floatval($gtot_record), 0, '.', ','), 'TRB', 0, 'C', false);
		}
	}

	function HEADER_rep(){
		
		global $username;	
		global $pdf;
		global $r;
		global $companyids;	
		global $simbol;
		global $category;
		global $simbol;		
		global $selectopt;
		global $buat_phl;
		
		

		if ($selectopt=="1"){
			$pdf->SetFont('Arial','B','8');				
			$w=10;			
			$pdf->SetMargins($w, 10);
			
			$pdf->SetLineWidth(0.25);
			$pdf->Cell(0, 3, "", 0, 1, 'L');				
			$pdf->SetFont('Arial','B','8');
			list($codec,$namac)=explode(",",$companyids);
			//$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
			$pdf->Cell(5, 8, $namac, '0', 0, 'L', false);
			$pdf->Ln();

			$pdf->Cell(140, 8, "INSENTIF", '0', 0, 'L', false);
			$pdf->Cell(80, 8, "PERIODE : ".date("d M y",strtotime($r['datestart']))." s/d ".date("d M y",strtotime($r['dateend'])), '0', 0, 'L', false);
			
			
			$pdf->Ln();		
			$pdf->SetFont('Arial','B','7');
			
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
			$pdf->Cell(5, 3, "", 'TR', 0, 'L', false);
			$pdf->Cell(25, 3, "", 'TR', 0, 'R', false);
			$pdf->Cell(30, 3, "", 'TR', 0, 'R', false);
			$pdf->Cell(102, 3, "INSENTIF", 'TR', 0, 'C', false);
			$pdf->Cell(20, 3, "", 'TR', 0, 'R', false);
			$pdf->Cell(10, 3, "", 'TR', 0, 'R', false);

			$pdf->Ln();
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'L', "0", 'R', false);
			$pdf->Cell(5, 3, "NO", 'R', 0, 'C', false);
			$pdf->Cell(25, 3, "BAGIAN", 'R', 0, 'C', false);
			$pdf->Cell(30, 3, "NAMA", 'R', 0, 'C', false);
			
			$pdf->Cell(34, 3, "<20JAM", 'TR', 0, 'C', false);
			$pdf->Cell(34, 3, "20-50JAM", 'TR', 0, 'C', false);
			$pdf->Cell(34, 3, ">50JAM", 'TR', 0, 'C', false);
			$pdf->Cell(20, 3, "TOTAL", 'R', 0, 'C', false);
			$pdf->Cell(10, 3, "TTD", 'R', 0, 'C', false);
			$pdf->Ln();

			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
			$pdf->Cell(5, 3, "", 'B', 0, 'C', false);
			$pdf->Cell(25, 3, "", 'LBR', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'BR', 0, 'C', false);
			
			

			$pdf->Cell(17, 3, "JUMLAH", 'TBR', 0, 'C', false);
			$pdf->Cell(17, 3, "(Rp.)", 'TBR', 0, 'C', false);
			$pdf->Cell(17, 3, "JUMLAH", 'TBR', 0, 'C', false);
			$pdf->Cell(17, 3, "(Rp.)", 'TBR', 0, 'C', false);
			$pdf->Cell(17, 3, "JUMLAH", 'TBR', 0, 'C', false);
			$pdf->Cell(17, 3, "(Rp.)", 'TBR', 0, 'C', false);
			$pdf->Cell(20, 3, "", 'BR', 0, 'C', false);
			$pdf->Cell(10, 3, "", 'BR', 0, 'C', false);
		}elseif ($selectopt=="2"){
			$pdf->SetFont('Arial','B','8');				
			$w=10;			
			$pdf->SetMargins($w, 10);
			
			$pdf->SetLineWidth(0.25);
			$pdf->Cell(0, 3, "", 0, 1, 'L');				
			$pdf->SetFont('Arial','B','8');
			list($codec,$namac)=explode(",",$companyids);
			//$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
			$pdf->Cell(5, 8, $namac, '0', 0, 'L', false);
			$pdf->Ln();

			$pdf->Cell(140, 8, "INSENTIF", '0', 0, 'L', false);
			$pdf->Cell(80, 8, "PERIODE : ".date("d M y",strtotime($r['datestart']))." s/d ".date("d M y",strtotime($r['dateend'])), '0', 0, 'L', false);
			//$pdf->Cell(250, 8, "HARIAN ATM", '0', 0, 'L', false);
			
			
			$pdf->Ln();
			$pdf->SetFont('Arial', '', '7');
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
			$pdf->Cell(5, 3, "", 'TR', 0, 'L', false);
			$pdf->Cell(25, 3, "", 'TR', 0, 'R', false);
			$pdf->Cell(30, 3, "", 'TR', 0, 'R', false);
			$pdf->Cell(90, 3, "INSENTIF", 'TR', 0, 'C', false);		
			$pdf->Cell(25, 3, "TOTAL", 'TR', 0, 'C', false);
			$pdf->Cell(15, 3, "TTD", 'TR', 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'L', "0", 'R', false);
			$pdf->Cell(5, 3, "NO", 'R', 0, 'C', false);
			$pdf->Cell(25, 3, "BAGIAN", 'R', 0, 'C', false);
			$pdf->Cell(30, 3, "NAMA", 'R', 0, 'C', false);
			
			$pdf->Cell(30, 3, "", 'B', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'B', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'R', 0, 'C', false);
			$pdf->Cell(25, 3, "", 'R', 0, 'C', false);
			$pdf->Cell(15, 3, "", 'R', 0, 'C', false);

			$pdf->Ln();
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
			$pdf->Cell(5, 3, "", 'BR', 0, 'C', false);
			$pdf->Cell(25, 3, "", 'BR', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'BR', 0, 'C', false);
			
			

			$pdf->Cell(20, 3, "MAKAN", 'TBR', 0, 'C', false);
			$pdf->Cell(25, 3, "(Rp.10000/Hari)", 'TBR', 0, 'C', false);
			$pdf->Cell(20, 3, "TRANSPORT", 'TBR', 0, 'C', false);
			$pdf->Cell(25, 3, "(Rp.20000/Hari)", 'TBR', 0, 'C', false);
			$pdf->Cell(25, 3, "(Rp.)", 'BR', 0, 'C', false);
			$pdf->Cell(15, 3, "", 'BR', 0, 'C', false);
		}elseif ($selectopt=="3"){
			if ($buat_phl==1){
				$pdf->Ln();
				$pdf->Ln();
				$pdf->SetFont('Arial', '', '7');
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
				$pdf->Cell(5, 3, "", 'TR', 0, 'L', false);
				$pdf->Cell(25, 3, "", 'TR', 0, 'R', false);
				$pdf->Cell(30, 3, "", 'TR', 0, 'R', false);
				
				$pdf->Cell(32, 3, "SABTU", 'TR', 0, 'C', false);	
				$pdf->Cell(25, 3, "TOTAL", 'TR', 0, 'C', false);
				$pdf->Cell(15, 3, "TTD", 'TR', 0, 'C', false);

				$pdf->Ln();
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'L', "0", 'R', false);
				$pdf->Cell(5, 3, "NO", 'R', 0, 'C', false);
				$pdf->Cell(25, 3, "BAGIAN", 'R', 0, 'C', false);
				$pdf->Cell(30, 3, "NAMA", 'R', 0, 'C', false);			
				
				$pdf->Cell(32, 3, "", 'R', 0, 'C', false);
				$pdf->Cell(25, 3, "", 'R', 0, 'C', false);
				$pdf->Cell(15, 3, "", 'R', 0, 'C', false);
				$pdf->Ln();
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
				$pdf->Cell(5, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(25, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(30, 3, "", 'BR', 0, 'C', false);
				

				$pdf->Cell(15, 3, "SHIFT I & II", 'TBR', 0, 'C', false);
				$pdf->Cell(17, 3, "(Rp.6000/Hari)", 'TBR', 0, 'C', false);
				$pdf->Cell(25, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(15, 3, "", 'BR', 0, 'C', false);
			}else{
				$pdf->SetFont('Arial','B','8');				
				$w=10;			
				$pdf->SetMargins($w, 10);
				
				$pdf->SetLineWidth(0.25);
				$pdf->Cell(0, 3, "", 0, 1, 'L');				
				$pdf->SetFont('Arial','B','8');
				list($codec,$namac)=explode(",",$companyids);
				//$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
				$pdf->Cell(5, 8, $namac, '0', 0, 'L', false);
				$pdf->Ln();

				$pdf->Cell(140, 8, "INSENTIF SHIFT", '0', 0, 'L', false);
				$pdf->Cell(80, 8, "PERIODE : ".date("d M y",strtotime($r['datestart']))." s/d ".date("d M y",strtotime($r['dateend'])), '0', 0, 'L', false);
				$pdf->Ln();
				$pdf->SetFont('Arial', '', '7');
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
				$pdf->Cell(5, 3, "", 'TR', 0, 'L', false);
				$pdf->Cell(25, 3, "", 'TR', 0, 'R', false);
				$pdf->Cell(30, 3, "", 'TR', 0, 'R', false);
				$pdf->Cell(64, 3, "INSENTIF", 'TR', 0, 'C', false);		
				$pdf->Cell(32, 3, "SABTU", 'TR', 0, 'C', false);	
				$pdf->Cell(25, 3, "TOTAL", 'TR', 0, 'C', false);
				$pdf->Cell(15, 3, "TTD", 'TR', 0, 'C', false);

				$pdf->Ln();
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'L', "0", 'R', false);
				$pdf->Cell(5, 3, "NO", 'R', 0, 'C', false);
				$pdf->Cell(25, 3, "BAGIAN", 'R', 0, 'C', false);
				$pdf->Cell(30, 3, "NAMA", 'R', 0, 'C', false);			
				$pdf->Cell(4, 3, "", 'B', 0, 'C', false);
				$pdf->Cell(30, 3, "", 'B', 0, 'C', false);
				$pdf->Cell(30, 3, "", 'R', 0, 'C', false);
				$pdf->Cell(32, 3, "", 'R', 0, 'C', false);

				$pdf->Cell(25, 3, "", 'R', 0, 'C', false);
				$pdf->Cell(15, 3, "", 'R', 0, 'C', false);

				$pdf->Ln();
				$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
				$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
				$pdf->Cell(5, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(25, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(30, 3, "", 'BR', 0, 'C', false);
				
				

				$pdf->Cell(15, 3, "SHIFT II", 'TBR', 0, 'C', false);
				$pdf->Cell(17, 3, "(Rp.2000/Hari)", 'TBR', 0, 'C', false);
				$pdf->Cell(15, 3, "SHIFT III", 'TBR', 0, 'C', false);
				$pdf->Cell(17, 3, "(Rp.3000/Hari)", 'TBR', 0, 'C', false);

				$pdf->Cell(15, 3, "SHIFT I & II", 'TBR', 0, 'C', false);
				$pdf->Cell(17, 3, "(Rp.6000/Hari)", 'TBR', 0, 'C', false);
				$pdf->Cell(25, 3, "", 'BR', 0, 'C', false);
				$pdf->Cell(15, 3, "", 'BR', 0, 'C', false);
			}
		}
		$pdf->Ln();
		
	}
	
	function cetak(){		
		global $pdf;
		global $r;
		global $noUrut;
		global $gtot_record;
		global $selectopt;
		global $temp_empcatid;
		global $buat_phl;

		$dept=explode(",",$r['deptid']);		
		if ($selectopt=="1"){
			$total_record=$r['val_krsama20jam_ot']+$r['val_20smpai50jam_ot']+$r['val_lbih50jam_ot'];
			$gtot_record+=$total_record;
			$pdf->SetFont('Arial','','7');		
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'BLT', "0", 'R', false);
			$pdf->Cell(5, 3, $noUrut, 'BTR', 0, 'L', false);
			$pdf->Cell(25, 3, $dept[1], 'BTR', 0, 'L', false);
			$pdf->Cell(30, 3, $r['firstname']." ".$r['midname'], 'BTR', 0, 'L', false);
			$pdf->Cell(17, 3, $r['krsama20jam_ot'], 'BTR', 0, 'L', false);
			$pdf->Cell(17, 3, number_format(floatval($r['val_krsama20jam_ot']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(17, 3, $r['20smpai50jam_ot'], 'BTR', 0, 'L', false);
			$pdf->Cell(17, 3, number_format(floatval($r['val_20smpai50jam_ot']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(17, 3, $r['lbih50jam_ot'], 'BTR', 0, 'L', false);
			$pdf->Cell(17, 3, number_format(floatval($r['val_lbih50jam_ot']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(20, 3, "Rp ".number_format(floatval($total_record), 0, '.', ','), 'BTR', 0, 'L', false);
			$pdf->Cell(10, 3, "", 'BTR', 0, 'L', false);
		}elseif ($selectopt=="2"){
			$total_record=$r['val_all_meal']+$r['val_all_transport'];
			$gtot_record+=$total_record;
			$pdf->SetFont('Arial','','7');		
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'BLT', "0", 'R', false);
			$pdf->Cell(5, 3, $noUrut, 'BTR', 0, 'L', false);
			$pdf->Cell(25, 3, $dept[1], 'BTR', 0, 'L', false);
			$pdf->Cell(30, 3, $r['firstname']." ".$r['midname'], 'BTR', 0, 'L', false);
			$pdf->Cell(20, 3, $r['day_meal'], 'BTR', 0, 'C', false);
			$pdf->Cell(25, 3, number_format(floatval($r['val_all_meal']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(20, 3, $r['day_transport'], 'BTR', 0, 'C', false);
			$pdf->Cell(25, 3, number_format(floatval($r['val_all_transport']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(25, 3, number_format(floatval($total_record), 0, '.', ','), 'BTR', 0, 'C', false);			
			$pdf->Cell(15, 3, "", 'BTR', 0, 'L', false);
		}elseif ($selectopt=="3"){
			$total_record=$r['val_all_shift2']+$r['val_all_shift3']+$r['val_all_shift1n2sabtu'];
			$gtot_record+=$total_record;
			if ($noUrut>1){
				if ($temp_empcatid!=$r['empcatid']){
					$buat_phl=1;
					HEADER_rep();
					$noUrut=1;
				}
			}
			
			$pdf->SetFont('Arial','','7');		
			$pdf->Cell(-1, 3, "", '0', "0", 'R', false);
			$pdf->Cell(2, 3, "", 'BLT', "0", 'R', false);
			$pdf->Cell(5, 3, $noUrut, 'BTR', 0, 'L', false);
			$pdf->Cell(25, 3, $dept[1], 'BTR', 0, 'L', false);
			$pdf->Cell(30, 3, $r['firstname']." ".$r['midname'], 'BTR', 0, 'L', false);
			if($buat_phl==0){
				$pdf->Cell(15, 3, $r['shift2'], 'BTR', 0, 'C', false);
				$pdf->Cell(17, 3, number_format(floatval($r['val_all_shift2']), 0, '.', ','), 'BTR', 0, 'C', false);
				$pdf->Cell(15, 3, $r['shift3'], 'BTR', 0, 'C', false);
				$pdf->Cell(17, 3, number_format(floatval($r['val_all_shift3']), 0, '.', ','), 'BTR', 0, 'C', false);
			}
			$pdf->Cell(15, 3, $r['shift1n2sabtu'], 'BTR', 0, 'C', false);
			$pdf->Cell(17, 3, number_format(floatval($r['val_all_shift1n2sabtu']), 0, '.', ','), 'BTR', 0, 'C', false);
			$pdf->Cell(25, 3, number_format(floatval($total_record), 0, '.', ','), 'BTR', 0, 'C', false);			
			$pdf->Cell(15, 3, "", 'BTR', 0, 'L', false);
			$temp_empcatid=$r['empcatid'];
		}
		$pdf->Ln();
		if ($noUrut==90){
			$pdf->AddPage();
			HEADER_rep();
		}
	}
