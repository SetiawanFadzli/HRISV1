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

   echo "masuk sini";exit;
	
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

	$query="SELECT * FROM `tbpayprocessa` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
			a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2'";	
	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	
	$query .= " AND (b.`empcatid`='$category')";
	$query .= " AND (b.`empactive`='Active')";
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`deptid`,b.`firstname`";
	
	// echo $query;exit;
	// 1DD+++++++++-----TTTT--
	// 1DD+++++++++-----TTTT---
	// echo $query;exit;
	$addpagebreak=0;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
		if ($email==""){			
			//$pdf = new FPDF('L','mm', 'A3');				
			$pdf = new FPDF('P','mm',array(353,280));			
		}

		$pdf->AddPage();
		$addpagebreak++;
		$pdf->AcceptPageBreak();
		HEADER_rep();

		$noUrut=0;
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
				// echo "200 urutan ".$ordpage." Dept memory ".$BAG_DEP."<> DB ".$r['deptid']." empid ".$r['empid']."<br>";	
				if (($BAG_DEP<>$r['deptid'] && $BAG_DEP<>"")){
					// echo "202=====================================>FOOTER <br><br>";					
					FOOTER_rep();
					$total_income=0;
					$total_deduction=0;
					$SUBTOTAL_BRUTO+=$JUMLAH_UPAH;
					$SUBTOTAL_POTONGAN+=$JUMLAH_UPAH;
					$noUrut=1;
					$TOTAL_JUMLAH_UPAH=0;
					$TOTAL_JUMLAH_SHIFT=0;
					$TOTAL_HADIR=0;
					$TOTAL_PRODUKSI=0;
					$TOTAL_LAIN_LAIN=0;
					$TOTAL_SPSI=0;
					$TOTAL_BPJS_3=0;
					$TOTAL_KOPERASI=0;
					$TOTAL_PNJ_PRSH=0;
					$TOTAL_BPJS_1=0;
					$TOTAL_PPH21=0;
					$TOTAL_TOTAL=0;
					$GRAND_TOTAL=0;
					$totalS2=0;
					$totalS3=0;
					$total_off=0;
					for($f=1;$f<=50;$f++){
						$total_bawah[$f]=0;
					}
					for($f=1;$f<=50;$f++){
						$total_bawah_deduc[$f]=0;
					}
					
					$pdf->AddPage();
					$addpagebreak++;
					$pdf->AcceptPageBreak();
					HEADER_rep();
				}elseif($noUrut % 45 == 0){								
					$pdf->AddPage();
					$addpagebreak++;
					$pdf->AcceptPageBreak();
					HEADER_rep();
				}
				cetak();
			}
			
			$BAG_DEP=$r['deptid'];
			// echo "241 Dept memory ".$BAG_DEP."= DB ".$r['deptid']." empid ".$r['empid']."<br>";
		}
		//die;
		FOOTER_rep();
		
		$pdf->Output();
		$pdf->Close();
		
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
		global $addpagebreak;
		

		
		$cat_emp=explode(",",$category);			
		$pdf->SetFont('Arial','B','7');		
		// Garis
		$w=145;			
		
		/*if ($addpagebreak>=1){
			$pdf->SetMargins(35, -10,0,0);
		}else{*/
			$pdf->SetMargins(35, 5,0,0);
		//}
		$pdf->Cell(0, 1, "", 0, 1, 'L');		
		//$pdf->Ln();
		$pdf->Cell(0, 5, "", 0, 1, 'L');	
		//$pdf->Ln();
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 1, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$pdf->SetFont('Arial','','8');
		list($codec,$namac)=explode(",",$companyids);
		$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
		$pdf->Cell(55, 8, $namac, '0', 0, 'L', false);
		list($ddid,$ddname)=explode(",",$r['deptid']);
		$pdf->Cell(85, 8, "PERINCIAN GAJI BAGIAN : ".$ddname, '0', 0, 'L', false);
		$pdf->Cell(25, 8, "HARIAN ATM", '0', 0, 'L', false);
		$pdf->Cell(65, 8, "PERIODE : ".date("d M y",strtotime($r['datefr']))." s/d ".date("d M y",strtotime($r['datetl'])), '0', 0, 'L', false);

		$pdf->Cell(20, 8, "TGL CETAK : ".date("d M y"), '0', 0, 'L', false);
		
		$pdf->SetFont('Arial','','8');
		
		$pdf->Ln();
		
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(-22, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LT', "0", 'R', false);
		$pdf->Cell(6, 5, "No", 'TR', 0, 'L', false);
		$pdf->Cell(15, 5, "Empid", 'TR', 0, 'L', false);
		$pdf->Cell(23, 5, "Name", 'TR', 0, 'L', false);
		$pdf->Cell(14, 5, "Tgl Masuk", 'TR', 0, 'L', false);
		$pdf->Cell(5, 5, "HD", 'TR', 0, 'R', false);
		$pdf->Cell(5, 5, "S", 'TR', 0, 'C', false);
		$pdf->Cell(5, 5, "C", 'TR', 0, 'C', false);
		$pdf->Cell(5, 5, "LN", 'TR', 0, 'C', false);
		$pdf->Cell(5, 5, "I", 'TR', 0, 'C', false);
		$pdf->Cell(5, 5, "A", 'TR', 0, 'C', false);
		$pdf->Cell(16, 5, "Upah sehari", 'TR', 0, 'C', false);
		
		
		
		
		$S2="select * from `tbpayleveltrka`  WHERE `leveltrk` like '%".$cat_emp[1]."%'";//='MK01,PT Mulia Knitting Factory'";
		// echo $S2;
		// exit;
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 					
					if (substr($D2['parr'], $i, 1)=="+" && (substr($D2['disparr'], $i, 1)=="c")){	
						if (strtolower($D2['desc'.$i])<>"lembur 1" and strtolower($D2['desc'.$i])<>"lembur 2" and strtolower($D2['desc'.$i])<>"s1"){							
							if (strtolower($D2['desc'.$i])=="s2"){
								$pdf->Cell(8, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
								$pdf->Cell(10, 5, "T. ".$D2['desc'.$i], 'TR', 0, 'C', false);
							}elseif (strtolower($D2['desc'.$i])=="s3"){
								$pdf->Cell(8, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
								$pdf->Cell(10, 5, "T. ".$D2['desc'.$i], 'TR', 0, 'C', false);
							}elseif (strtolower($D2['desc'.$i])=="lain-2"){
								$pdf->Cell(10, 5, $D2['desc'.$i], 'TRB', 0, 'C', false);															
							}else{
								$pdf->Cell(15, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
								if (strtolower($D2['desc'.$i])=="jml upah"){
									//setelah jumlah upah ditambahkan komponen OFF
									$pdf->Cell(8, 5, "OFF", 'TR', 0, 'C', false);
								}
							}
						}
						
					}
				}
		}
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					if (trim($D2['desc'.$i]) !="Lain-4"){
						$value=floatval(decrypt($D2['amount'.$i]));	 
						//echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
						if (substr($D2['parr'], $i, 1)=="-" && (substr($D2['disparr'], $i, 1)=="c")){						
							if (strlen($D2['desc'.$i])>8){
								$pdf->Cell(19, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
							}else{
								$pdf->Cell(16, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
							}
							
						}
					}
				}
		}
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					if (trim($D2['desc'.$i]) !="Lain-4"){
						//echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
						$value=floatval(decrypt($D2['amount'.$i]));	 					
						if (substr($D2['parr'], $i, 1)=="t" && (substr($D2['disparr'], $i, 1)=="c")){
							if (strlen($D2['desc'.$i])>8){
								$pdf->Cell(19, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
							}else{
								$pdf->Cell(16, 5, $D2['desc'.$i], 'TR', 0, 'C', false);
							}						
						}
					}
				}
		}
		$pdf->Cell(10, 5, "PPH21", 'TR', 0, 'C', false);
		$pdf->Cell(16, 5, "Total", 'TR', 0, 'C', false);
		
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
		
        $gtotal_bjabatan=0;
		// Garis
		$w=145;			
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
	
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(-22, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LTB', "0", 'R', false);

		
		$pdf->Cell(6, 5, $noUrut, 'TRB', 0, 'L', false);
		$pdf->Cell(15, 5, $r['NIK'], 'TRB', 0, 'L', false);
		$pdf->SetFont('Arial','','6');
		$pdf->Cell(23, 5, $r['firstname']." ".$r['midname'], 'TRB', 0, 'L', false);

		$pdf->SetFont('Arial','','7');
		$pdf->Cell(14, 5, $r['hiredate'], 'TRB', 0, 'L', false);
		$pdf->Cell(5, 5, $r['counthadir'], 'TRB', 0, 'R', false);
		$pdf->Cell(5, 5, $r['countsakit'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, $r['countcuti'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, $r['countln'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, $r['countizin'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, $r['countalpha'], 'TRB', 0, 'C', false);
		$pdf->Cell(16, 5, number_format(floatval(decrypt($r['amount2'])), 0, '.', ','), 'TRB', 0, 'C', false);
		// $total_income+=floatval(decrypt($r['amount2']));
		$TOTAL_JUMLAH_UPAH+=floatval(decrypt($r['amount3']));
		
		$TOTAL = $jumlahshift + floatval(decrypt($r['amount9'])) + floatval(decrypt($r['amount10'])) + floatval(decrypt($r['amount11'])) + floatval(decrypt($r['amount12'])) + floatval(decrypt($r['amount21'])) + floatval(decrypt($r['amount13'])) + floatval(decrypt($r['amount14'])) + floatval(decrypt($r['amount16'])) + floatval(decrypt($r['amount22']));
		
		$TOTAL_JUMLAH_SHIFT+=$jumlahshift;
		$TOTAL_HADIR+=floatval(decrypt($r['amount9']));
		$TOTAL_PRODUKSI+=floatval(decrypt($r['amount10']));
		$TOTAL_LAIN_LAIN+=floatval(decrypt($r['amount11']));
		$TOTAL_SPSI+=floatval(decrypt($r['amount12']));
		$TOTAL_BPJS_3+=floatval(decrypt($r['amount21']));
		$TOTAL_KOPERASI+=floatval(decrypt($r['amount13']));
		$TOTAL_PNJ_PRSH+=floatval(decrypt($r['amount14']));
		$TOTAL_BPJS_1+=floatval(decrypt($r['amount16']));
		$TOTAL_PPH21+=floatval(decrypt($r['amount22']));
		$TOTAL_TOTAL+=$TOTAL;
		
		$total_income2=0;
		$total_deduction2=0;
		for($i=1; $i <= 50; $i++){
			if ($r['desc'.$i] != ""){
				if (substr($r['pnarr'], $i, 1)=="+" && (substr($r['disparr'], $i, 1)=="c")){
					if (strtolower($r['desc'.$i])<>"lembur 1" and strtolower($r['desc'.$i])<>"lembur 2" and strtolower($r['desc'.$i])<>"s1"){
						$value=number_format(floatval(decrypt($r['amount'.$i])), 0, '.', ',');	
						if (strtolower($r['desc'.$i])=="s2"){
							$pdf->Cell(8, 5, $r['shift2count'], 'TRB', 0, 'C', false);	
							$totalS2+=$r['shift2count'];	
							$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);		
						}elseif (strtolower($r['desc'.$i])=="s3"){
							$pdf->Cell(8, 5, $r['shift3count'], 'TRB', 0, 'C', false);											
							$totalS3+=$r['shift3count'];
							$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);	
						}elseif (strtolower($r['desc'.$i])=="lain-2"){
							$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);															
						}else{
							$pdf->Cell(15, 5, $value, 'TRB', 0, 'C', false);	
						}
						
						

						if (strtolower($r['desc'.$i])=="jml upah"){
							//setelah jumlah upah ditambahkan komponen OFF
							$pdf->Cell(8, 5, $r['count_off'], 'TRB', 0, 'C', false);
							$total_off+=$r['count_off'];
						}
								
						$total_income+=floatval(decrypt($r['amount'.$i]));
						$total_income2+=floatval(decrypt($r['amount'.$i]));
						$total_bawah[$i]+=floatval(decrypt($r['amount'.$i]));	
						
					}
				}
				
			}
		}
		
		for($i=1; $i <= 50; $i++){			
			if ($r['desc'.$i] != "" && $r['desc'.$i] != "Lain-4"){
				if (substr($r['pnarr'], $i, 1)=="-"){
					$value=number_format(floatval(decrypt($r['amount'.$i])), 0, '.', ',');
					if (strlen($r['desc'.$i])>8){
						$pdf->Cell(19, 5, $value, 'TRB', 0, 'C', false);	
					}elseif($r['desc'.$i]=="PPH21"){
						$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);						
					}else{
						$pdf->Cell(16, 5, $value, 'TRB', 0, 'C', false);	
					}
					$total_deduction+=floatval(decrypt($r['amount'.$i]));
					$total_deduction2+=floatval(decrypt($r['amount'.$i]));
					$total_bawah_deduc[$i]+=floatval(decrypt($r['amount'.$i]));
				}
				
			}
		}
		
		$TOTAL_SAMPING=$total_income2 - $total_deduction2;
		$GRAND_TOTAL+=$TOTAL_SAMPING;
		$pdf->Cell(16, 5, number_format($TOTAL_SAMPING, 0, '.', ','), 'TRB', 0, 'C', false);
		
		
		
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
		$datenow=$r['datetl'];
		// echo "562 =>".$datenow."<br/>";
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		$pdf->Ln();
		$pdf->SetFont('Arial','','7');
		$pdf->Cell(-22, 5, "", '0', "0", 'R', false);
		$pdf->Cell(2, 5, "", 'LTB', "0", 'R', false);

	
		$pdf->Cell(6, 5, "", 'TRB', 0, 'L', false);
		$pdf->Cell(15, 5, "", 'TRB', 0, 'L', false);
		$pdf->Cell(23, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(14, 5, "", 'TRB', 0, 'L', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'R', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 5, "", 'TRB', 0, 'C', false);
		$pdf->Cell(16, 5, "", 'TRB', 0, 'C', false);
		
		
		
		$S2="select * from `tbpayleveltrka`  WHERE  `leveltrk` like '%".$cat_emp[1]."%'";//`companyid`='MK01,PT Mulia Knitting Factory'";
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 					
					if (substr($D2['parr'], $i, 1)=="+" && (substr($D2['disparr'], $i, 1)=="c")){
						if (strtolower($D2['desc'.$i])<>"lembur 1" and strtolower($D2['desc'.$i])<>"lembur 2" and strtolower($D2['desc'.$i])<>"s1"){
							$value=number_format($total_bawah[$i], 0, '.', ',');	
							

							if (strtolower($D2['desc'.$i])=="s2"){
								$pdf->Cell(8, 5, $totalS2, 'TRB', 0, 'C', false);	
								$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);		
							}elseif (strtolower($D2['desc'.$i])=="s3"){
								$pdf->Cell(8, 5, $totalS3, 'TRB', 0, 'C', false);											
								$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);								
							}elseif (strtolower($D2['desc'.$i])=="lain-2"){
								$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);															
							}else{
								//echo "cek ".$D2['desc'.$i]."br>";
								$pdf->Cell(15, 5, $value, 'TRB', 0, 'C', false);
							}
						
							
							
							if (strtolower($D2['desc'.$i])=="jml upah"){
								//setelah jumlah upah ditambahkan komponen OFF
								$pdf->Cell(8, 5, $total_off, 'TRB', 0, 'C', false);	
							}
						}
						
					}
				}
		}
		//die;
		
		$S2="select * from `tbpayleveltrka`  WHERE `leveltrk` like '%".$cat_emp[1]."%'";//`companyid`='MK01,PT Mulia Knitting Factory'";
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
			 //echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					if (trim($D2['desc'.$i]) !="Lain-4"){						
						$value=floatval(decrypt($D2['amount'.$i]));	 
						
						if (substr($D2['parr'], $i, 1)=="-" && (substr($D2['disparr'], $i, 1)=="c")){						
							$value=number_format($total_bawah_deduc[$i], 0, '.', ',');	

							if (strlen($D2['desc'.$i])>8){
								$pdf->Cell(19, 5, $value, 'TRB', 0, 'C', false);							
							}else{								
								$pdf->Cell(16, 5, $value, 'TRB', 0, 'C', false);
							}
							$idx_total_deduc=$i;
						}
					}
				}
		}
		//die;
		$value=number_format($total_bawah_deduc[$idx_total_deduc + 1], 0, '.', ',');			
		$pdf->Cell(10, 5, $value, 'TRB', 0, 'C', false);
		
		
		$pdf->Cell(16, 5, number_format($GRAND_TOTAL, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->SetFont('Arial','','8');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(62, 5, "Sub Total", '0', 0, 'L', false);
		$pdf->Cell(40, 5, "Total Upah Kotor (Bruto) ", '0', 0, 'L', false);
		$pdf->Cell(12, 5, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 5, number_format($total_income, 0, '.', ','), '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(62, 5, "", '0', 0, 'C', false);
		$pdf->Cell(40, 5, "Total Potongan ", '0', 0, 'L', false);
		$pdf->Cell(12, 5, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 5, number_format($total_deduction, 0, '.', ','), '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(62, 5, "", '0', 0, 'C', false);
		$pdf->Cell(40, 5, "Total Upah bersih (Netto) :", '0', 0, 'L', false);
		$pdf->Cell(12, 5, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 5, number_format($GRAND_TOTAL, 0, '.', ','), '0', 0, 'L', false);
		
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
