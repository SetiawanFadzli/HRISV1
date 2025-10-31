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
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	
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
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$company=explode(',',$companyids);	
	
	list($compaid,$companame)=explode(",",$companyids);
	$S="SELECT * FROM `tbtcompanya` WHERE `companyid`='$compaid'";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	$companylogo=$D['imagedir'];
	
   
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
			a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2' AND a.`processpay`='$processpay'";
	// $query.=" AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active')";		
	$query.=" AND (b.`empactive`='Active')";		
	

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`deptid`,b.`firstname`";
	
	// echo $query;exit;
	$nourut=0;
	$dept_name='';
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{		
		$ordpage=0;
		//$pdf = new FPDF('P','mm', 'A3');		
		//$pdf = new FPDF('L','mm', 'a4');
		if ($email==""){			
			$pdf = new FPDF('P','mm', 'a4');
		}
		// echo "169 awal page<br>";
		$pdf->AddPage();
		$sql = sql_query ($query);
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
			$data=sql_fetch_array($mysql);
			$num=sql_num_rows($mysql,MYSQLI_ASSOC);
			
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
			$idmoney="";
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
                    $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='$empid' AND `datefr`='$dt1' AND
                         `datetl`='$dt2' AND `processpay`='sly'";
                    $exec = sql_query($query);
                    $rs = sql_fetch_array($exec);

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
			
			for($i=1; $i <= 50; $i++){				
				if ($r['desc'.$i] != "" && $vslry == 'c'){
					$value=floatval(decrypt($r['amount'.$i]));	 
					if ($idmoney != ""){
						if(strtolower($idmoney) != "rp") 
							$value=convertOther($idmoney, $value, $r['datetl']); 
					}
					
					//if (strtolower($r['desc'.$i])<>'tunjangan pph21'){							
						if (substr($r['pnarr'], $i, 1)=="+" && (substr($r['disparr'], $i, 1)=="c")){
						
							if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
								if(strtolower($r['desc'.$i])<>'thr'){
									$kolomA1[$n1]=$r['desc'.$i]; 	
									//echo "desc ".strtolower($r['desc'.$i])." pnar ".substr($r['pnarr'], $i, 1)."<br>";
								}
							}
							$val=floatval(round($value));
							if($val < 0){
								$val=str_replace("-", "", $val);
								if($val != 0)
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]="(" . $simbol . number_format(round(floatval($val)), 0, '.', ',') . ")";	
										}
									}
								else
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  0;
										}
									}
							} else {
								if($value != 0)
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  number_format(round(floatval($value)), 0, '.', ',');
										}
									}
								else
									if (strtolower($r['desc'.$i])<>'tunjangan pph21'){
										if (strtolower($r['desc'.$i])<>'thr'){
											$kolomA2[$n1]=$simbol .  0;
										}
									}
							}
							
							$ttlA=$val+$ttlA;							
							$n1++;
						}else if(substr($r['pnarr'], $i, 1)=="-" && (substr($r['disparr'], $i, 1)=="c")){							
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
							
						}else if(strtolower(substr($r['pnarr'], $i, 1)) == "t" && substr($r['disparr'], $i, 1) == "c"){							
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
			// echo "446 cek ".$vslry ."== c && ".$viewgroup ."== c<br>";
			if ($vslry == "c" && $viewgroup == "c"){
				$ordpage++;
				
				if ($dept_name!=$r['deptid']){
					$nourut=0;
				}
				$nourut++;
                $bpjsT37+=$jht1;
                $bpjsTK+=$jht2 + $jht3 + $jht4;

				cetak();
			}
			$dept_name=$r['deptid'];
		}
		
		$pdf->Output();
		$pdf->Close();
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
		global $companylogo;
		global $nourut;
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
		
		
		// Garis
		$w=145;			
		$pdf->SetMargins(15, 5);		
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->SetLineWidth(0.25);
		
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(22);
		$pdf->Cell(30, 4, $namecompany, 0, 0, 'C');
		
		$pdf->Cell(22);
		$pdf->Cell(58, 4, "*** S L I P G A J I ***", 0, 0, 'C');
		
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(9);
		$pdf->Cell(20, 4, "Tgl Cetak : ".date('d M Y'), 0, 0, 'C');
		
		$pdf->Ln();
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$yeartl=substr($r['datetl'],0,4);
		
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
		
		if ($email=='yes'){
			$nmpt="P.T. MULIA KNITTING FACTORY";			
			if(!empty($companylogo)){$pdf->Image($companylogo,12,14,20,20);}
			$pdf->SetFont('Times','B','14');
			$pdf->Cell(10,2,"");
			$pdf->Cell(70,3, $nmpt);
		}
		// Baris 1 Isi 3 Kolom		
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(10);
		$pdf->Cell(15, 0, "NIK (NAMA)", '0', 1, 'L', false);
		$pdf->Cell(40);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(42);
		$pdf->Cell(150, 0, $r['NIK']." (".$r['name'].")", '0', 1, 'L', false);	
		
		$pdf->Cell(115);		
		$pdf->Cell(25, 0, "PERIODE", '0', 1, 'L', false);
		$pdf->Cell(131);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(133);
		$pdf->Cell(30, 0,  date('d M y',strtotime($cut1)) ." - ".date('d M y',strtotime($cut2)), '0', 1, 'L', false);
		
		
		// Break Baris 1
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		$pdf->Cell(10);
		$pdf->Cell(0, 0, "TGL. MASUK", '0', 1, 'L', false);				
		$pdf->Cell(40);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(42);
		$pdf->Cell(50, 0, date('d/m/Y',strtotime($r['hiredate'])), '0', 1, 'L', false);	
		$pdf->Cell(115);		
		
		$pdf->Cell(25, 0, "BAGIAN", '0', 1, 'L', false);
		$pdf->Cell(131);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(133);
		$pdf->Cell(30, 0,  $dept[1], '0', 1, 'L', false);
		
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(10);
		$pdf->Cell(15, 0, $r['desc1'], '0', 1, 'L', false);
		$pdf->Cell(40);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(42);
		$pdf->Cell(150, 0, decrypt($r['amount1']), '0', 1, 'L', false);	
		
		$pdf->Cell(115);		
		$pdf->Cell(25, 0, "UPAH/HARI", '0', 1, 'L', false);
		$pdf->Cell(131);
		$pdf->Cell(10, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(133);
		$pdf->Cell(30, 0,  number_format(floatval(decrypt($r['amount2'])), 0, '.', ','), '0', 1, 'L', false);
		
		// Isi data		
		
		// $pdf->Cell(0, 3, "", '0', 1, 'L');			
		$pdf->Ln();	
		$pdf->Cell(82,5,"","R",0,'R',false);
		$pdf->Ln();
		$pdf->SetFont('Arial', 'B', '8');
		$pdf->Cell(50, 0,  "P E N D A P A T A N", 'R', 1, 'C', false);
		$pdf->Cell(90,0,"","",0,'R',false);
		$pdf->Cell(30, 0,  "P O T O N G A N", '0', 1, 'R', false);
		
		$pdf->Cell(82,2,"","R",0,'R',false);
		$pdf->Ln();
		$pdf->Cell(10);
		$pdf->Cell($w,0,"",1,0,'R',false);
		$pdf->Ln();
		$numA=0; $numB=0;
		$pdf->SetFont('Arial','','8');
		for ($u=0;$u<=49;$u++){
			// echo "idx ".$u." kolom A ".$kolomA1[$u]." kolm B ".$kolomB1[$u]."<br>";
			if ($kolomA1[$u]!=""){					
				$pdf->Cell(10);				
				$pdf->Cell(50, 4, $kolomA1[$u], 0, 0, 'L', false);
				$pdf->Cell(22, 4, $kolomA2[$u], "R", 0, 'R', false);					
				$numA++;
			}
				
			if ($kolomB1[$u]!=""){				
				$pdf->Cell(3);						
				$pdf->Cell(65,12, $kolomB1[$u], 0, 0, 'L', false);	
				$pdf->Cell(2, 12, $kolomB2[$u], 0, 0, 'R', false);
				$pdf->Cell(2, 4, "", 0, 0, 'R', false);						
				$numB++;			
			}
			if ($kolomA1[$u]!="" || $kolomB1[$u]!=""){	
			$pdf->Ln();	
			}
		}
		
		//kalkulasi salary		
		$pdf->Cell(10);
		$pdf->Cell($w, 0, "",1, 0, 'L');
		$pdf->Ln();		
		$pdf->Cell(82, 2, "", "R", 1, 'L');
		$pdf->Cell(10);
		$pdf->Cell(50, 3, "Total Pendapatan (A)",0, 0, 'L');
		$pdf->Cell(22, 3, $simbol . number_format($TRA, 0, '.', ','), "R", 0, 'R', false);
		$pdf->Cell(60, 3, "Total Potongan (B)",0, 0, 'L');		
		$pdf->Cell(0, 3, $ttlB, 0, 0, 'L', false);
		$pdf->Ln();	
		$pdf->Cell(82, 1, "", "R", 1, 'L');
		$pdf->Cell(10);
		$pdf->Cell(50, 3, "THP   (A-B) ",0, 0, 'L');
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(22, 3, "======= >>>>" , "R", 0, 'L', false);		
		$pdf->Cell(60, 3, "GAJI YANG DITERIMA Rp.",0, 0, 'L');
		$pdf->Cell(22,3, $ttlAB, 0, 0, 'L', false);
		$pdf->Ln();	
		$pdf->Cell(10);
		$pdf->Cell($w, 0, "",1, 0, 'L');		
		$pdf->Cell(0, 3, "", '0', 1, 'L');
		
				
		$pdf->Cell(10);
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(8, 3, "Attendance Detail",0, 0, 'L');		
		$pdf->Ln();	
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(10);
		$pdf->Cell(15, 3, "I/A",0, 0, false);
		$pdf->Cell(5);
		$pdf->Cell(1, 3, ":",0, 0, false);
		$pdf->Cell(1);
		$pdf->Cell(10, 3, $r['countizin']."/".$r['countalpha'],0, 0, false);
		
		$pdf->Cell(50);		
		$pdf->Cell(10, 3, "Shift 2 :",0, 0, 'L');
		$pdf->Cell(15, 3, $r['shift2count']." Day", 0, 0, 'L', false);
		
		
		$pdf->Ln();	
		$pdf->Cell(10);		
		$pdf->Cell(15, 3, "HD/S/CT/LN",0, 0, false);
		$pdf->Cell(5);
		$pdf->Cell(1, 3, ":",0, 0, false);
		$pdf->Cell(1);
		$pdf->Cell(10, 3, $r['counthadir']."/".$r['countsakit']."/".$r['countcuti']."/".$r['countln'],0, 0, false);
		
		$pdf->Cell(50);		
		$pdf->Cell(10, 3, "Shift 3 :",0, 0, 'L');
		$pdf->Cell(15, 3, $r['shift3count']." Day", 0, 0, 'L', false);
		
		$pdf->Cell(37);	
		$pdf->SetFont('Arial','B','8');			
		$pdf->Cell(12, 3, "No Urut :",0, 0, 'L');
		$pdf->Cell(15, 3, $nourut, 0, 0, 'L', false);
	
		$pdf->Ln();	
		$pdf->Ln();	
		$pdf->Ln();	
		
		
		$pdf->Cell(-15, 0, "", 0, 0, 'R', false);
		$pdf->Cell(-15, 0, "", 0, 0, 'R', false);
		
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
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		
		// $pdf->Cell(0, 4, "", '0', 1, 'L');
		// $pdf->Ln();	
		
		$cek=$ordpage % 3;	
		if ($cek == 0){
			$pdf->AddPage();
		}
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