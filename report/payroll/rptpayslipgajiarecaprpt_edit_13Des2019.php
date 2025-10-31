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

	$query="SELECT * FROM `tbpayprocessa` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
			a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2'";
	$query.=" AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active')";		
	//$query.=" AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and (b.`resigndate` BETWEEN '$datepicker' AND '$datepicker2' )	)";		
			// echo $query;
	

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	
	$query .= " AND (b.`empcatid`='2,Operator')";
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`deptid`,b.`firstname`";
	
	// echo $query;exit;
	// 1DD+++++++++-----TTTT--
	// 1DD+++++++++-----TTTT---
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;		
		if ($email==""){			
			$pdf = new FPDF('P','mm', 'A3');		
		}		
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
            if($process == 1) {
                for ($n = ($M2 + 0 - 1); $n >= 1; $n--) {
                    $dt1 = date("Y-m-d", mktime(0, 0, 0, $n - 1, $D1, $Y1));
                    $dt2 = date("Y-m-d", mktime(0, 0, 0, $n, $D2, $Y2));

                    $query = "SELECT * FROM `tbpayprocessa_overtime` WHERE `empid`='$empid' AND `datefr`='$dt1' AND
                         `datetl`='$dt2' AND `processpay`='sly'";
						 // echo $query."<br>";
                    $exec = sql_query($query);
                    $rs = sql_fetch_array($exec,MYSQLI_ASSOC);

                    for ($j = 1; $j <= 50; $j++) {
                        $value = floatval(decrypt($rs['amount' . $j]));

                        if (array_search(strtolower($rs['desc' . $j]), $arr1) > 0) $jht1 += $value;
                        if (array_search(strtolower($rs['desc' . $j]), $arr2) > 0) $jht2 += $value;
                        if (array_search(strtolower($rs['desc' . $j]), $arr3) > 0) $jht3 += $value;
                        if (array_search(strtolower($rs['desc' . $j]), $arr4) > 0) $jht4 += $value;
                    }
                }
            }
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
			for($i=1; $i <= 50; $i++){				
				if ($r['desc'.$i] != "" && $vslry == 'c'){
					// echo "desc ".$r['desc'.$i]." pnar ".substr($r['pnarr'], $i, 1)."==+ && (".substr($r['disparr'], $i, 1)."==c<br>";
					$value=floatval(decrypt($r['amount'.$i]));	 					
					
					if ($kursrp==1){
						$simbol="";
					}
					
					// echo "idx ".$i." desc ".$r['desc'.$i]." disp ".substr($r['disparr'], $i, 1)."<br>";
					//if (strtolower($r['desc'.$i])<>'tunjangan pph21'){							
						if (substr($r['pnarr'], $i, 1)=="+" && (substr($r['disparr'], $i, 1)=="c")){
							// echo "masuksini<br>";
							if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
								if(strtolower($r['desc'.$i])<>'thr'){
									$kolomA1[$n1]=$r['desc'.$i]; 	
									// echo "desc ".strtolower($r['desc'.$i])." pnar ".substr($r['pnarr'], $i, 1)."<br>";
								}
							}
							$val=floatval(round($value));
							
							if($val < 0){
								$val=str_replace("-", "", $val);
								if($val != 0){
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]="(" . $simbol . number_format(round(floatval($val)), 0, '.', ',') . ")";	
										}
									}else{
										// echo "mmmm<br>";
									}
								}else{
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  0;
										}
									}
								}
							} else {
								if($value != 0){
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  number_format(round(floatval($value)), 0, '.', ',');
										}
									}else{ //tunjangan PPH21
										$kolomA1[$n1]='Tax (PPh 21)';//$r['desc'.$i]; 	
										$kolomA2[$n1]=$simbol. number_format(round(floatval($value)), 0, '.', ',');
										$kolomB1[$n1]='Tax (PPh 21)';//$r['desc'.$i]; 	
										$kolomB2[$n1]=$simbol. number_format(round(floatval($value)), 0, '.', ',');
										
									}
								}else{
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  0;
										}
									}
								}
							}
							
							$ttlA=$val+$ttlA;	
							// echo "hasil ".$ttlA."=".$val."+".$ttlA."<br>";		
							$n1++;
						}else if(substr($r['pnarr'], $i, 1)=="-" && (substr($r['disparr'], $i, 1)=="c")){	
							// echo "masuk2<br>";
							if (strtolower($r['desc'.$i])!='pph21'){
								if (substr($r['ptdarr'], $i, 1) == "c"){							
									$kolomB1[$n2]=$r['desc'.$i]; 
									if(strtolower($r['desc'.$i])=="bpjs (t) [3,7%]" || strtolower($r['desc'.$i])=="jht & pensiun"){								
										$bpjsT37 = round($value);
									}elseif(strtolower($r['desc'.$i])=="bpjs (t) [2%]" || strtolower($r['desc'.$i])=="bpjs (k) [1%]" ||
											strtolower($r['desc'.$i])=="bpjs (tp) [1%]"){
										$bpjsTK+=round($value);}
									$kolomB2[$n2]=$simbol . number_format(floatval($value), 0, '.', ',');
									$ttlB+=round($value);
								}else if(strtolower($r['desc'.$i])=="rapel jamsostek [3,7%]" || 
										 strtolower($r['desc'.$i]) == "rapel jamsostek [2%]" || 
										 strtolower($r['desc'.$i])=="rapel pph21 paid"){
									$rapel=1;
								}else{
									if(stristr(strtolower($r['desc'.$i]), "reimburse") != ""){
										$kolomB1[$n2]=$r['desc'.$i]; 
										if($value != 0)
											$kolomB2[$n2]=$simbol .  number_format(floatval($value), 0, '.', ',');
										else
											$kolomB2[$n2]=$simbol .  0;
										
										$ttlB-=round($value);
									}else{								
										$kolomB1[$n2]=$r['desc'.$i]; 
										if($value != 0)
											$kolomB2[$n2]=$simbol . number_format(floatval($value), 0, '.', ',');
										else 
											$kolomB2[$n2]=$simbol .  0;
											
										$ttlB+=round($value);
									}							
								}
								$n2++;						
							}
							
						}else if(strtolower(substr($r['pnarr'], $i, 1)) == "t" && substr($r['disparr'], $i, 1) == "c"){	
								// echo "masuk3<br>";
								$kolomA1[$n1]=$r['desc'.$i]; 	
								$kolomB1[$n2]=$r['desc'.$i]; 
								
								if($value != 0){
									$kolomA2[$n1]=$simbol .  number_format(floatval($value), 0, '.', ',');	
									$kolomB2[$n2]= $simbol . number_format(floatval($value), 0, '.', ',');
								} else {
									$kolomA2[$n1]=$simbol .  0;
									$kolomB2[$n2]=$simbol .  0;
								}
								$n1++; $n2++;
								$ttlA=$value+$ttlA;
								$ttlB=$value+$ttlB;
						}else if(strtolower(substr($r['pnarr'], $i, 1)) == "t" && substr($r['disparr'], $i, 1) == "c"){	
							// echo "masuk4<br>";
								//pph21 mbss tampilkan saja meskipun net
								$kolomA1[$n1]=$r['desc'.$i]; 	
								$kolomB1[$n2]=$r['desc'.$i]; 
								
								if($value != 0){
									$kolomA2[$n1]=$simbol .  number_format(floatval($value), 0, '.', ',');	
									$kolomB2[$n2]= $simbol . number_format(floatval($value), 0, '.', ',');
								} else {
									$kolomA2[$n1]=$simbol .  0;
									$kolomB2[$n2]=$simbol .  0;
								}
								$n1++; $n2++;
						} else if (substr($r['ptdarr'], $i, 1) == "c"){							
							if(strtolower($r['desc'.$i])=="bpjs (t) [3,7%]")
								$bpjsT37 = round($value);
							elseif(strtolower($r['desc'.$i])=="bpjs (t) [2%]" || strtolower($r['desc'.$i])=="bpjs (k) [1%]" ||
								strtolower($r['desc'.$i])=="bpjs (tp) [1%]")
								$bpjsTK+=round($value);
						}
					//}//end tunjangan pph21 tidak dimunculkan 
				}
				
				$ttlA=floatval($ttlA);
				$ttlB=floatval($ttlB);
				
				$TRA=intval($ttlA - floatval(decrypt($r['amount1'])));
				$TRB=$ttlB;
				
				$ttlAB_1=number_format(($ttlA - $ttlB), 0,'.',',')."";
				$ttlAB=($ttlA - $ttlB);//pembulatan($ttlA - $ttlB);	
			}//end for
			
			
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

                $bpjsT37+=$jht1;
                $bpjsTK+=$jht2 + $jht3 + $jht4;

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
			FOOTER_rep();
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
		$pdf->Cell(2, 3, "", 'LTB', "0", 'R', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'L', false);
		$pdf->Cell(10, 3, "", 'TRB', 0, 'L', false);
		$pdf->Cell(16, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'R', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, "", 'TRB', 0, 'C', false);
		
		
		
		$S2="select * from `tbpayleveltrka`  WHERE `companyid`='MK01,PT Mulia Knitting Factory'";
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 
					
					if (substr($D2['parr'], $i, 1)=="+" && (substr($D2['disparr'], $i, 1)=="c")){
						$value=number_format($total_bawah[$i], 0, '.', ',');	
						$pdf->Cell(10, 3, $value, 'TRB', 0, 'C', false);
						
					}
				}
		}
		
		$S2="select * from `tbpayleveltrka`  WHERE `companyid`='MK01,PT Mulia Knitting Factory'";
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 
					
					if (substr($D2['parr'], $i, 1)=="-" && (substr($D2['disparr'], $i, 1)=="c")){
						$value=number_format($total_bawah_deduc[$i], 0, '.', ',');	
						$pdf->Cell(12, 3, $value, 'TRB', 0, 'C', false);
						$idx_total_deduc=$i;
					}
				}
		}
		$value=number_format($total_bawah_deduc[$idx_total_deduc + 1], 0, '.', ',');	
		$pdf->Cell(12, 3, $value, 'TRB', 0, 'C', false);
		
		
		$pdf->Cell(12, 3, number_format($GRAND_TOTAL, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->SetFont('Arial','','8');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(62, 3, "Sub Total", '0', 0, 'L', false);
		$pdf->Cell(40, 3, "Total Upah Kotor (Bruto) ", '0', 0, 'L', false);
		$pdf->Cell(12, 3, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 3, number_format($total_income, 0, '.', ','), '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(62, 3, "", '0', 0, 'C', false);
		$pdf->Cell(40, 3, "Total Potongan ", '0', 0, 'L', false);
		$pdf->Cell(12, 3, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 3, number_format($total_deduction, 0, '.', ','), '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(62, 3, "", '0', 0, 'C', false);
		$pdf->Cell(40, 3, "Total Upah bersih (Netto) :", '0', 0, 'L', false);
		$pdf->Cell(12, 3, ": ", '0', 0, 'L', false);
		$pdf->Cell(12, 3, number_format($GRAND_TOTAL, 0, '.', ','), '0', 0, 'L', false);
		// $pdf->SetFont('Arial','','8');
		/*$pdf->Cell(12, 3, number_format($TOTAL_JUMLAH_UPAH, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(12, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(12, 3, "", 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format($TOTAL_JUMLAH_SHIFT, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format($TOTAL_HADIR, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(18, 3, number_format($TOTAL_PRODUKSI, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_LAIN_LAIN, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(10, 3, number_format($TOTAL_SPSI, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format($TOTAL_BPJS_3, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_KOPERASI, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_PNJ_PRSH, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_BPJS_1, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_PPH21, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL_TOTAL, 0, '.', ','), 'TRB', 0, 'C', false);*/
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
		// $pdf->Cell(150, 5, $namecompany, 0, 0, 'C');
		// $pdf->Ln();
		// $pdf->Cell(150, 5, $judul, 0, 0, 'C');
		// $pdf->Ln();
		
		// Garis
		$w=145;			
		
		$pdf->SetMargins(35, 10);
		$pdf->Cell(0, 3, "", 0, 1, 'L');		
		//$pdf->Ln();
		$pdf->Cell(0, 5, "", 0, 1, 'L');	
		//$pdf->Ln();
		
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
		
		$pdf->SetFont('Arial','','8');
		list($codec,$namac)=explode(",",$companyids);
		$pdf->Cell(-23, 3, "", '0', "0", 'R', false);
		$pdf->Cell(55, 8, "PT. MULIA KNITTING FACTORY ", '0', 0, 'L', false);
		list($ddid,$ddname)=explode(",",$r['deptid']);
		$pdf->Cell(85, 8, "PERINCIAN GAJI BAGIAN : ".$ddname, '0', 0, 'L', false);
		$pdf->Cell(25, 8, "HARIAN ATM", '0', 0, 'L', false);
		$pdf->Cell(20, 8, "PERIODE : ".date("d M y",strtotime($r['datefr']))." s/d ".date("d M y",strtotime($r['datetl'])), '0', 0, 'L', false);
		
		$pdf->SetFont('Arial','','8');
		
		$pdf->Ln();
		
		$pdf->SetFont('Arial','','4/');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
		$pdf->Cell(5, 3, "No", 'TR', 0, 'L', false);
		$pdf->Cell(10, 3, "Empid", 'TR', 0, 'L', false);
		$pdf->Cell(16, 3, "Name", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Tgl Masuk", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "HD", 'TR', 0, 'R', false);
		$pdf->Cell(5, 3, "S", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "C", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "LN", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "I", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "A", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Upah sehari", 'TR', 0, 'C', false);
		
		
		
		
		$S2="select * from `tbpayleveltrka`  WHERE `companyid`='MK01,PT Mulia Knitting Factory'";
		// echo $S2;
		// exit;
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 
					
					if (substr($D2['parr'], $i, 1)=="+" && (substr($D2['disparr'], $i, 1)=="c")){
						
								$pdf->Cell(10, 3, $D2['desc'.$i], 'TR', 0, 'C', false);
						
						}
				}
		}
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 
					
					if (substr($D2['parr'], $i, 1)=="-" && (substr($D2['disparr'], $i, 1)=="c")){
						
								$pdf->Cell(12, 3, $D2['desc'.$i], 'TR', 0, 'C', false);
						
						}
				}
		}
		
		for($i=1; $i <= 50; $i++){
			// echo "735 =>".$D2['desc'.$i]."==".substr($D2['pnarr'], $i, 1)."<br/>";
				if ($D2['desc'.$i] != ""){
					$value=floatval(decrypt($D2['amount'.$i]));	 
					
					if (substr($D2['parr'], $i, 1)=="t" && (substr($D2['disparr'], $i, 1)=="c")){
						
							$pdf->Cell(12, 3, $D2['desc'.$i], 'TR', 0, 'C', false);
						
					}
				}
		}
		$pdf->Cell(12, 3, "PPH21", 'TR', 0, 'C', false);
		$pdf->Cell(12, 3, "Total", 'TR', 0, 'C', false);
		
		
		
		
		
		
		
		
		/*$pdf->Cell(12, 3, "Jml Upah", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "Off", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "S2", 'TR', 0, 'C', false);
		$pdf->Cell(12, 3, "Tarif S2", 'TR', 0, 'C', false);
		$pdf->Cell(5, 3, "S3", 'TR', 0, 'C', false);
		$pdf->Cell(12, 3, "Tarif S3", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Jumlah Shift", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "Premi Hadir", 'TR', 0, 'C', false);
		$pdf->Cell(18, 3, "Premi Produksi", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Lain-lain", 'TR', 0, 'C', false);
		$pdf->Cell(10, 3, "SPSI", 'TR', 0, 'C', false);
		$pdf->Cell(15, 3, "BPJS [3%]", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Koperasi", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Pinj Prsh", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "BPJS [1%]", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "PPH21", 'TR', 0, 'C', false);
		$pdf->Cell(13, 3, "Total", 'TR', 0, 'C', false);*/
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
		// $pdf->Cell(150, 5, $namecompany, 0, 0, 'C');
		// $pdf->Ln();
		// $pdf->Cell(150, 5, $judul, 0, 0, 'C');
		// $pdf->Ln();
		
		// Garis
		$w=145;			
		
		// $pdf->SetMargins(35, 10);
				
		$pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
	
		
		$pdf->SetFont('Arial','','5');
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LTB', "0", 'R', false);
		$pdf->Cell(5, 3, $noUrut, 'TRB', 0, 'L', false);
		$pdf->Cell(10, 3, $r['empid'], 'TRB', 0, 'L', false);
		$pdf->SetFont('Arial','','4');
		$pdf->Cell(16, 3, $r['firstname']." ".$r['midname'], 'TRB', 0, 'L', false);
		$pdf->Cell(13, 3, $r['hiredate'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['counthadir'], 'TRB', 0, 'R', false);
		$pdf->Cell(5, 3, $r['countsakit'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['countcuti'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['countln'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['countizin'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['countalpha'], 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format(floatval(decrypt($r['amount2'])), 0, '.', ','), 'TRB', 0, 'C', false);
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
					$value=number_format(floatval(decrypt($r['amount'.$i])), 0, '.', ',');	
					$pdf->Cell(10, 3, $value, 'TRB', 0, 'C', false);
					$total_income+=floatval(decrypt($r['amount'.$i]));
					$total_income2+=floatval(decrypt($r['amount'.$i]));
					$total_bawah[$i]+=floatval(decrypt($r['amount'.$i]));
				}
				
			}
		}
		
		for($i=1; $i <= 50; $i++){
			if ($r['desc'.$i] != ""){
				if (substr($r['pnarr'], $i, 1)=="-"){
					$value=number_format(floatval(decrypt($r['amount'.$i])), 0, '.', ',');
					$pdf->Cell(12, 3, $value, 'TRB', 0, 'C', false);	
					$total_deduction+=floatval(decrypt($r['amount'.$i]));
					$total_deduction2+=floatval(decrypt($r['amount'.$i]));
					$total_bawah_deduc[$i]+=floatval(decrypt($r['amount'.$i]));
				}
				
			}
		}
		
		$TOTAL_SAMPING=$total_income2 - $total_deduction2;
		$GRAND_TOTAL+=$TOTAL_SAMPING;
		$pdf->Cell(12, 3, number_format($TOTAL_SAMPING, 0, '.', ','), 'TRB', 0, 'C', false);
		// EXIT;
		/*for($i=1; $i <= 50; $i++){
			if ($r['desc'.$i] != ""){
					$value=floatval(decrypt($r['amount'.$i]));	 
					
				if (substr($r['pnarr'], $i, 1)=="t" && (substr($r['disparr'], $i, 1)=="c")){
					
					$pdf->Cell(12, 3, number_format(floatval(decrypt($r['amount'.$i])), 0, '.', ','), 'TRB', 0, 'C', false);
					
				}
			}
		}*/
		
		/*$pdf->Cell(12, 3, number_format(floatval(decrypt($r['amount3'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['countmasuklibur'], 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['shift2count'], 'TRB', 0, 'C', false);
		$pdf->Cell(12, 3, number_format(floatval(decrypt($r['shift2allw'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(5, 3, $r['shift3count'], 'TRB', 0, 'C', false);
		$pdf->Cell(12, 3, number_format(floatval(decrypt($r['shift3allw'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$jumlahshift = ($r['shift2count'] * decrypt($r['shift2allw'])) + ($r['shift3count'] * decrypt($r['shift3allw']));
		
		$pdf->Cell(15, 3, number_format($jumlahshift, 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format(floatval(decrypt($r['amount9'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(18, 3, number_format(floatval(decrypt($r['amount10'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format(floatval(decrypt($r['amount11'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(10, 3, number_format(floatval(decrypt($r['amount12'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(15, 3, number_format(floatval(decrypt($r['amount21'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format(floatval(decrypt($r['amount13'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format(floatval(decrypt($r['amount14'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format(floatval(decrypt($r['amount16'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format(floatval(decrypt($r['amount22'])), 0, '.', ','), 'TRB', 0, 'C', false);
		$pdf->Cell(13, 3, number_format($TOTAL, 0, '.', ','), 'TRB', 0, 'C', false);*/
		// $pdf->Ln();
		
		
		$numA=0; $numB=0;
		 $totalalw=0;
		
		echo "1070 =>".$ordpage."<br/>";
		if (($ordpage % 120 == 0) || ($BAG_DEP<>$r['deptid'] && $BAG_DEP<>"")){
			FOOTER_rep();
			$total_income=0;
			$total_deduction=0;
			$SUBTOTAL_BRUTO+=$JUMLAH_UPAH;
			$SUBTOTAL_POTONGAN+=$JUMLAH_UPAH;
			$noUrut=0;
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
			for($f=1;$f<=50;$f++){
				$total_bawah[$f]=0;
			}
			for($f=1;$f<=50;$f++){
				$total_bawah_deduc[$f]=0;
			}
			
			$pdf->AddPage();
			HEADER_rep();
		}
		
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
