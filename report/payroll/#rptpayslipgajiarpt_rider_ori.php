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
	require_once ("report/fpdf16/fpdf_protection.php");3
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

    // JHT 3,7%
    $arr1=array(1 => "jht [3,7%]", "jamsostek [3,7%]", "bpjs (t) [3,7%]");

    // JHT 2%
    $arr2=array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]");

    // BPJS Pensiun 1%
    $arr3=array(1 => "pensiun [1%]", "pension [1%]", "bpjs (tp) [1%]");

    // BPJS Kesehatan 1%
    $arr4=array(1 => "bpjs [1%]", "jht (k) [1%]", "bpjs (k) [1%]");
	// exit;
	//baca holiday
	$sqlR="SELECT * FROM `tbtholidaya` WHERE `holidaydate` BETWEEN '$datepicker' AND '$datepicker2' ORDER BY `holidaydate` ASC";
	// echo $sqlR;exit;
	$RqueryR=sql_query($sqlR);	
	while ($data=sql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 			
		if ($data["calculation"] <= 1){
			$intholiday++;	
			$arrholiday[$intholiday]=array("holidaydate" => $data["holidaydate"], 
										   "reoccurrence" => $data["reoccurrence"], 
										   "calculation" => $data["calculation"], 
										   "descr" => $data["descr"],
										   "index" => $intholiday);
		}else{				
			for ($calc=1; $calc <= $data["calculation"]; $calc++){				
				$intholiday++;						
				$tgl = $data[holidaydate];
				$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
				$newdate = date('Y-m-d', $newdate);	
				$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $data["reoccurrence"], 
											   "calculation" => $data["calculation"], "descr" => $data["descr"], 
											   "index" => $intholiday);
				$intd++	;	
			}//end for
		}//endif
	}//end while
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	$query="SELECT * FROM `tbtstandardworka` WHERE `yearfr` = '".$_POST['from_years']."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$ttlwork=$r[$_POST['from_month'] + 0];
	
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
	$query.=" AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active')";		
	//$query.=" AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and (b.`resigndate` BETWEEN '$datepicker' AND '$datepicker2' )	)";		
			// echo $query;
	

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	$query .= $myemp . $mydept . $mytitle;
	$query.=" ORDER BY b.`firstname`";
	
	// echo $query;exit;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		//$pdf = new FPDF('P','mm', 'A3');		
		//$pdf = new FPDF('L','mm', 'a4');
		if ($email==""){
			//$pdf = new FPDF('P','mm',array(210,157.05));//ini yang diapakai
			// $pdf = new FPDF('P','mm',array(210,190.05));//ini yang diapakai
			$pdf = new FPDF('P','mm', 'A4');		
		}
		//$pdf = new FPDF('P','mm',array(147,240));
		//$pdf = new FPDF('P','in',array(11,9.5));
		$pdf->AddPage();
		$noUrut=0;
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			// for($jyk=1;$jyk<=6;$jyk++){ //For ini hanya untuk mengetes pengulangan, hapus saja jika sudah tidak terpakai
			$namecompany="";
			$empid=$r['empid'];
			$positionid=$r['positionid'];
			$noUrut++;
			
			if ($email<>""){
				//get tgl lahir
				$sqlqp ="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
				
				$sqlp = sql_query ($sqlqp);
				$rp= sql_fetch_array($sqlp,MYSQLI_ASSOC);
				if ($rp){
					list($thn,$bln,$tgl)=explode("-",$rp['birthday']);
					$passpay=$thn."".$bln."".$tgl;
				}else{
					$passpay='';
				}
				$passpay.=substr($empid,-4);
				$pdf = new FPDF('P','mm',array(210,157.05));//ini yang diapakai
				$pdf=new FPDF_Protection();
				$pdf->SetProtection(array('print'), $passpay);	
			}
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

                    $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='$empid' AND `datefr`='$dt1' AND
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
					
					// if ($idmoney != ""){
						// if(strtolower($idmoney) != "rp") {							
							// $vals=convertOther($idmoney, $value, $r['datetl']); 
							// $value=$vals[1];
							// $simbol=$vals[3];
							// $kursvalue=$vals[2];
							// $kursrp=0;
						// }	
					// }
					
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
			// exit;
				//tambahan untuk e-Pay tgl 19 aug 2016
				if ($email=='yes'){
					$namauser=$r['name'];
					$bulanpay=$arrmnth[$mnth];
					//echo "masuk";exit;
					//baca tbnotihosta
					$sql="select * from `tbnotihosta` limit 1";
					$Rquery=sql_query($sql);
					$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
					if ($data){
						$host=$data['host'];
						$port=$data['port'];
						$emailfrom=$data['emailfrom'];
						$password=decrypt($data['password']);
						$fromname=$data['name'];
					}
					
					/*$fromname='emipersero.hrms';
					$password="monginsidi";
					$host="ssl://smtp.gmail.com";
					$port=465;*/
					$fn="epay_".$empid."_".$r['datetl'].".pdf";
					//Output the document					
					$dir_fix=$dirpay[0] ."report/payroll/ePay/";
					$pdf->Output($dir_fix.$fn,'F');
					
					$pdf->Close();
					$mail = new PHPMailer();
					
					$mail->IsSMTP();                                // Set mailer to use SMTP
					$mail->SMTPDebug = 0;
					$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
					$mail->Port = $port;                              // Set the SMTP port
					$mail->SMTPAuth = true;                         // Enable SMTP authentication*/
					
					
					$mail->Username = $fromname;                   // SMTP username
					$mail->Password = $password;                   // SMTP password
					$mail->SMTPSecure = 'ssl';                      // Enable encryption, 'ssl' also accepted
					$mail->From = $fromname;
					$mail->FromName = $emailfrom;
					$mail->AddAddress($r['email'], '');  // Add a recipient 
					$mail->IsHTML(true);                             // Set email format to HTML

					$mail->Subject = 'KeicoHRMS ePaySlip';//
					$mail->Body    = 'Yang Terhormat Bapak/ibu '.$namauser.', <br><br> Bersama ini kami sampaikan ePay Slip anda bulan '.$bulanpay.' '.date("Y").' terlampir dalam attachment dengan password yyyymmddxxxx (contoh: 199002021234)<br><br>- yyyy: Empat digit tahun lahir, contoh 1990 <br>- mm: Dua digit bulan lahir dalam angka, contoh Februari ditulis 02 <br>- dd: Dua digit tanggal lahir, tanggal 2 ditulis 02 <br>- xxxx: Empat digit terakhir nomor EmployeeID anda,contoh 1234 <br><br> Ini dikirim otomatis dari software KeicoHRMS.<br><br> Demikian kami sampaikan. Mohon Anda tidak membalas melalui alamat email ini. Pertanyaan atau saran dapat dikirimkan melalui: sglhrd@sgl.co.id atau hubungi HRD Department di ext.421<br><br> Terima kasih<br>HRD Department PT. SGL Indonesia';
					$mail->AltBody = 'KeicoHRMS ePaySlip';
					$mail->AddAttachment($dir_fix.$fn, $empid);  

					if(!$mail->Send()) {
					   echo 'Message could not be sent :'.$r['email'].'<br>';
					   echo 'Mailer Error: ' . $mail->ErrorInfo;
					   exit;
					}
					echo 'Message has been sent to :'.$r['email'].'<br>';
					unlink($dir_fix.$fn);
				}
			}
			
			// }//Tes pengulangan
			// echo "304 ->".$hasil280."<br/>";
			// exit;
		}
		// exit;
		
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
		
		$pdf->SetFont('Arial','B','10');
		list($codec,$namac)=explode(",",$companyids);
		
		$pdf->Cell(35, 8, strtoupper($namac), '0', 0, 'R', false);
		$pdf->Cell(55, 8, "*** SLIP GAJI ***", '0', 0, 'R', false);
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(70, 8, "BAG : ".$dept[1], '0', 0, 'R', false);		
		$pdf->Ln();
		
		$pdf->SetFont('Arial','','8');
		$pdf->Cell(2, 8, "NIK : ".$r['empid'], '0', 0, 'R', false);
		$pdf->Cell(33, 8, "NAMA : ".$r['name'], '0', 0, 'L', false);
		$pdf->Cell(55, 8, "TGL MASUK : ".date('d/m/Y',strtotime($r['hiredate'])), '0', 0, 'R', false);
		$pdf->Cell(75, 8, "PERIODE : ".date('d-M-Y',strtotime($datepicker))." s/d ".date('d-M-Y',strtotime($datepicker2)), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(1, 10, "ABSENSI", '0', 0, 'R', false);
		$pdf->Cell(25, 10, "UPAH", '0', 0, 'R', false);
		$pdf->Cell(55, 10, "KELEBIHAN JAM KERJA", '0', 0, 'R', false);
		$pdf->Cell(35, 10, "PREMI", '0', 0, 'R', false);
		$pdf->Cell(35, 10, "POTONGAN", '0', 0, 'R', false);		
		$pdf->Ln();
		
		$pdf->Cell(-13, 3, "I/A : ".$r['countizin']." / ".$r['countalpha'], '0', 0, 'R', false);
		$pdf->Cell(38, 3, $r['desc1'], '0', 0, 'R', false);
		$pdf->Cell(6, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(14, 3, number_format(decrypt($r['amount1']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(22, 3, "JAM LMB", '0', 0, 'R', false);
		$pdf->Cell(18, 3, "TARIF", '0', 0, 'R', false);
		$pdf->Cell(20, 3, "JML LMB", '0', 0, 'R', false);
		
		$pdf->Cell(8, 3, $r['desc6'], '0', 0, 'R', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount6']),0, '.', ','), '0', 0, 'R', false);
		
		
		$pdf->Cell(18, 3, $r['desc12'], '0', 0, 'R', false);
		$pdf->Cell(10, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount12']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(10, 3, "HD/S/CT/LN : ".$r['counthadir']." / ".$r['countsakit']." / ".$r['countcuti']." / ".$r['countln'], '0', 0, 'R', false);
	
		$pdf->Cell(15, 3, $r['desc2'], '0', 0, 'R', false);
		$pdf->Cell(6, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(14, 3, number_format(decrypt($r['amount2']),0, '.', ','), '0', 0, 'R', false);
		
		
		$pdf->Cell(22, 3, $r['desc4'].":", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "0.00", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount4']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(20, 3, "0", '0', 0, 'R', false);
		
		$pdf->Cell(8, 3, $r['desc7'], '0', 0, 'R', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount7']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(21, 3, $r['desc15'], '0', 0, 'R', false);
		$pdf->Cell(7, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount15']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(10, 3, "", '0', 0, 'R', false);
		$pdf->Cell(18, 3, $r['desc3'], '0', 0, 'R', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(14, 3, number_format(decrypt($r['amount3']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(22, 3, $r['desc5'].":", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "0.00", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount5']),0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(20, 3, "0", '0', 0, 'R', false);
		
		$pdf->Cell(8, 3, $r['desc8'], '0', 0, 'R', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount8']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(23, 3, $r['desc13'], '0', 0, 'R', false);
		$pdf->Cell(5, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount13']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(10, 3, "", '0', 0, 'R', false);
		$pdf->Cell(13, 3, $r['desc11'], '0', 0, 'R', false);
		$pdf->Cell(8, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(14, 3, number_format(decrypt($r['amount11']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(10, 3, "", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "", '0', 0, 'R', false);
		$pdf->Cell(8, 3, "", '0', 0, 'R', false);
		
		
		$pdf->Cell(14, 3, "", '0', 0, 'R', false);
		$pdf->Cell(13, 3, $r['desc9'], '0', 0, 'R', false);
		$pdf->Cell(2, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount9']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(10, 3, "", '0', 0, 'R', false);
		$pdf->Cell(13, 3, "Pinj Prsh", '0', 0, 'R', false);
		$pdf->Cell(5, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount14']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(-11, 3, "No Urut : ".$noUrut, '0', 0, 'R', false);
		
		$pdf->Cell(123, 3, $r['desc10'], '0', 0, 'R', false);
		$pdf->Cell(4, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount10']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Cell(25, 3, $r['desc16'], '0', 0, 'R', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount16']), 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Cell(4, 3, "Tgl cetak : ".date("d M Y"), '0', 0, 'R', false);
		$pdf->Cell(143, 3, $r['desc22'], '0', 0, 'R', false);
		$pdf->Cell(7, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(10, 3, number_format(decrypt($r['amount22']), 0, '.', ','), '0', 0, 'R', false);
		
		$numA=0; $numB=0;
		 $totalalw=0;
		/* for ($u=0;$u<=49;$u++){
			if ($kolomA1[$u]!=""){
				// echo "idx ".$u." desc ".$kolomA1[$u]."<br>";
				if($u==0){
					$kolomA1[$u]="";
					$kolomA2[$u]="";
				}elseif($u>=1){
					ECHO "TOTAL ALW =>".getAmount($kolomA2[$u])." --  desc ".$kolomA1[$u]."<br/>";
					$totalalw+=preg_replace("[^0-9]", "", getAmount($kolomA2[$u]));//getAmount($kolomA2[$u]);//str_replace(',','',$kolomA2[$u]);					
					// $totalalw+=getAmount($kolomA2[$u]);
					// echo "dd ".getAmount($kolomA2[$u])." total ".$totalalw."<br>";
					$numA++;
					
				}
			}
		}
		
		$totalded=0;
		 for ($u=0;$u<=49;$u++){			
			if ($kolomB1[$u]!=""){				
				echo "TOTAL DED =>".getAmount($kolomB2[$u])."<br/>";
				$totalded+=preg_replace("[^0-9]", "", getAmount($kolomB2[$u]));//getAmount($kolomB2[$u]);//str_replace(',','',$kolomB2[$u]);					
				$numB++;			
				
			}
		 }*/
		 // exit;
		
		
		// $THP=(getAmount($totalbs)+getAmount($totalalw))-getAmount($totalded);
		$THP = decrypt($r['netto']);
		$pdf->Ln();
		$pdf->Cell(124, 3, "Gaji Yang Diterima", '0', 0, 'R', false);
		$pdf->Cell(10, 3, ":", '0', 0, 'R', false);
		$pdf->Cell(30, 3," RP ". number_format($THP, 0, '.', ','), '0', 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Ln();
		// $pdf->Ln();
		$pdf->Ln();
		// $pdf->Cell(4, 0, "", 1, 0, 'R', false);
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
		
		$pdf->Ln();
		
		
			if ($email=='yes'){
			
			$pdf->AddPage();
		}else{
			// $tyty=25 % 5;
			// echo "643 =>".$tyty;
			// exit;
			if (($ordpage % 4 == 0)){				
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
