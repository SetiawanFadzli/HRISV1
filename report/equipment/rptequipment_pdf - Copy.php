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
	
	
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="border: 1px solid #666; $bbs";		
	$brtb=$br . " " . $bt . " " . $bb;
	
	$bg="background: #CCC;";		
	$fw="font-weight: bold;";		
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$dirpay=explode("payroll_report.php",$_SERVER['SCRIPT_FILENAME']);
	
	$output="";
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
	$download=$_GET['download'];
	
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
	
	$GT_BPJS=0;
	$deptdetail="";
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$category=$_GET['category'];
	$ownership=$_GET['ownership'];
	$toolid=$_GET['toolid'];
	$WHERE_EQUIP="";
	
	if($category<>""){
		$WHERE_EQUIP="(`category`='$category')";
	}
	if($ownership<>""){
		if($WHERE_EQUIP<>""){
			$WHERE_EQUIP.=" AND ";
		}
		$WHERE_EQUIP.="(`ownership`='$ownership')";
	}
	if($toolid<>""){
		if($WHERE_EQUIP<>""){
			$WHERE_EQUIP.=" AND ";
		}
		$WHERE_EQUIP.="(`toolid`='$toolid')";
	}
	
	if($WHERE_EQUIP<>""){
		$WHERE=" WHERE ".$WHERE_EQUIP;
	}
	
	$query="SELECT * FROM `tbequipment`".$WHERE;	
	
	
	$sql = sql_query($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['toolid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		if ($download==''){
			$ordpage=0;	
			if ($email==""){
				$pdf = new FPDF('P','mm', 'A4');		
			}
			$pdf->AddPage();
		}else{			
			Create_Header_XLS();
		}
			$noUrut=0;
			
			$sql = sql_query ($query);
			while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){			
				list($deptid, $deptname)=explode(",", $r["deptid"]);	
				$deptdetail=$deptname;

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
				$viewgroup="c";
				
				if(strtolower(getMyCookies("keico_username")) == "everyone" && getMyCookies("keico_empid") == $r["empid"]){
					$viewgroup="c";
					$vslry="c";
				}
				// if ($vslry == "c" && $viewgroup == "c"){				
										
					$ordpage++;
					$noUrut++;
					
					if ($download==''){	
						if(($idx_toolid<>"")&&($idx_toolid<>$r['toolid'])){
							$pdf->AddPage();
						}
						
						cetak();
						$idx_toolid=$r['toolid'];
					}else{
						//excell
						cetak_excel();
					}	
						
				// }
			}	
		
			if ($download==''){
				if ($email==''){			
					$pdf->Output();
					$pdf->Close();
				}
			}else{				
				$output.="</tr>";
				$output.="<tr>				
				<td align=\"center\" colspan=\"8\" style=\"$bg $brtbs width: 100px; $fw\">TOTAL</td>";
				$output.="<td align=\"center\" style=\"$bg $brtbs $fw\">".number_format(floatval($GT_BPJS), 0, '.', ',')."</td></tr>";

				$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
				
				header("Content-Disposition: attachment; filename=BPJS" . $timefile . ".xls");	
				header("Content-Type: application/vnd.ms-excel");
				
				echo $output;
				exit;
			}
	}	
	function cetak_excel(){
		global $output;
		global $companyids;
		global $r;
		global $noUrut;
		global $hasil_bpjstk_jht; global $hasil_bpjstk_jp; global $hasil_bpjs_kes;global $pengali; global $TotalBPJS;
		global $pengaliawal;
		global $GT_BPJS;

		list($dpid,$dpname)=explode(",",$r['deptid']);				
		$GT_BPJS +=$TotalBPJS;
		$output.="
					<tr>
						<td align=\"left\" >$noUrut</td>
						<td align=\"center\" valign=\"middle\" >".$r['empid']."</td>
						<td align=\"left\" valign=\"middle\" >".$r['firstname']." ".$r['midname']." ".$r['lastname']."</td>
						<td align=\"left\" valign=\"middle\" >".$dpname."</td>
						<td align=\"center\" valign=\"middle\" >".number_format(floatval($pengaliawal), 0, '.', ',')."</td>
						<td align=\"center\" valign=\"middle\" >".number_format(floatval($hasil_bpjstk_jht), 0, '.', ',')."</td>
						<td align=\"center\" valign=\"middle\" >".number_format(floatval($hasil_bpjstk_jp), 0, '.', ',')."</td>
						<td align=\"center\" valign=\"middle\" >".number_format(floatval($hasil_bpjs_kes), 0, '.', ',')."</td>
						<td align=\"center\" valign=\"middle\" >".number_format($TotalBPJS, 0, '.', ',')."</td>";

	}
	function Create_Header_XLS(){
		global $output;
		global $companyids;


		
		$br="border-right: 1px solid #666;";
		$bt="border-top: 1px solid #666;";
		$bb="border-bottom: 1px solid #666;";
		$bbs="border-bottom: 1px double #666;";
		$brtb="border: 1px solid #666;";
		$brtbs="border: 1px solid #666; $bbs";		
		$brtb=$br . " " . $bt . " " . $bb;
		
		$bg="background: #CCC;";		
		$fw="font-weight: bold;";		


		list($codec,$namac)=explode(",",$companyids);
		
		$ARR_MONTH=array("1"=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");

		$output="<style>*{ margin: 0; padding: 0; font-family: arial; font-size: 12px; }</style>";
		$output.="<span style=\"font-size: 14px; font-weight: bold;\">$namac</span><br />";
		$output.="<span style=\"font-size: 12px; font-weight: bold;\">POTONGAN BPJS KETENAGAKERJAAN & KESEHATAN KARAYWAN BULANAN</span><br />";
		$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE BULAN: ".$ARR_MONTH[ceil($_GET['from_month'])]." ".$_GET['from_years']."</span><br /><br />";
		
		$output.="<table cellpadding=\"0\" cellspacing=\"0\">
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 80px; $fw\">NIK</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 300px; $fw\">Nama Karyawan</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 200px; $fw\">Bagian</td>				
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 100px; $fw\">UMP</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">BPJS TK JHT</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">BPJS TK JP</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">BPJS KES</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">TOTAL BPJS</td>
				</tr>";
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
		
		$pdf->SetMargins(35, 10);
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
		$pdf->SetFont('Arial','B','10');
		
		list($codec,$namac)=explode(",",$companyids);
				
		$pdf->SetFont('Arial','','8');		
	
		
		$pdf->SetFont('Arial','','7');
		
		$ARR_MONTH=array("1"=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
		
		
		$pdf->SetFont('Arial','','7');
		
		
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "KATEGORI", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['category'], '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "EQUIPMENT NAME", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['toolname'], '0', 0, 'L', false);
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "NO. POLISI", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['stnk'], '0', 0, 'L', false);
			$pdf->Ln();
		}
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "NAMA PEMILIK", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['storepurc'], '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "ALAMAT PEMILIK", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['addresspurc'], '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "MERK / TYPE", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['pricepurc'], '0', 0, 'L', false);
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "NO. RANGKA", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['bpkb'], '0', 0, 'L', false);
			$pdf->Ln();
		}
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "NOMOR MESIN", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['platenumber'], '0', 0, 'L', false);
			$pdf->Ln();
		
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "WARNA", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['colorEquip'], '0', 0, 'L', false);
			$pdf->Ln();
		
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);//
			$pdf->Cell(30, 3, "TANGGAL STNK", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->SetFont('Arial','',8);
			$pdf->Cell(10, 3, date("d-m-Y",strtotime($r['date_stnk'])), '0', 0, 'L', false);
			$pdf->SetFont('Arial','',7);
			$pdf->Ln();
		}
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "TAHUN PEMBUATAN", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['waranty'], '0', 0, 'L', false);
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "BPKB DISIMPAN", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['bpkb_disimpan'], '0', 0, 'L', false);
			$pdf->Ln();
		}
		
		/*$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(30, 3, "MERK", '0', 0, 'L', false);
		$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
		$pdf->Cell(10, 3, $r['pricepurc'], '0', 0, 'L', false);
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "NOMOR RANGKA", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['bpkb'], '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "BPKB DISIMPAN", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, $r['bpkb_disimpan'], '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "TANGGAL STNK", '0', 0, 'L', false);
			$pdf->Cell(3, 3, ":", '0', 0, 'C', false);
			$pdf->Cell(10, 3, date("d F Y",strtotime($r['date_stnk'])), '0', 0, 'L', false);
			$pdf->Ln();
		}
		
		$pdf->Ln();*/
		$pdf->Ln();
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(8, 3, "STNK", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "Perpanjangan", 'LTRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tahun", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tanggal Perpanjangan", 'TRB', 0, 'C', false);
			$pdf->Ln();
			
			$S_stnk="SELECT * FROM `tbtstnka` WHERE `toolid`='".$r['toolid']."' order by year";
			$Q_stnk=sql_query($S_stnk);
			while($D_stnk=sql_fetch_array($Q_stnk,1)){
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
				$pdf->Cell(30, 3, $D_stnk['no_stnk'], 'LTRB', 0, 'C', false);
				$pdf->Cell(30, 3, $D_stnk['year'], 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',8);
				$pdf->Cell(30, 3, date("d-m-Y",strtotime($D_stnk['date_stnk'])), 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',7);
				$pdf->Ln();
			}
			
			
			$pdf->Ln();
			$pdf->Ln();
		
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(8, 3, "Pajak / Ganti Plat", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "Perpanjangan", 'LTRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tahun", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tanggal Perpanjangan", 'TRB', 0, 'C', false);
			$pdf->Ln();
			
			$S_plat="SELECT * FROM `tbtplata` WHERE `toolid`='".$r['toolid']."' order by date_plat";
			$Q_plat=sql_query($S_plat);
			while($D_plat=sql_fetch_array($Q_plat,1)){
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
				$pdf->Cell(30, 3, $D_plat['no_stnk'], 'LTRB', 0, 'C', false);
				$pdf->Cell(30, 3, date("Y",strtotime($D_plat['date_plat'])), 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',8);
				$pdf->Cell(30, 3, date("d-m-Y",strtotime($D_plat['date_plat'])), 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',7);
				$pdf->Ln();
			}
			$pdf->Ln();
			$pdf->Ln();
		
		
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(150, 3, "Asuransi", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "Jenis Asuransi", 'LTRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Nomor Asuransi", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tanggal Asuransi", 'TRB', 0, 'C', false);
			$pdf->Cell(90, 3, "Nama Asuransi", 'TRB', 0, 'C', false);
			$pdf->Ln();
			
			$S_asuransi="SELECT * FROM `tbtasuransia` WHERE `toolid`='".$r['toolid']."' order by date_asuransi";
			$Q_asuransi=sql_query($S_asuransi);
			
			while($D_asuransi=sql_fetch_array($Q_asuransi,1)){
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
				$pdf->Cell(30, 3, $D_asuransi['jenis_asuransi'], 'LTRB', 0, 'C', false);
				$pdf->Cell(30, 3, $D_asuransi['no_asuransi'], 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',8);
				$pdf->Cell(30, 3, date("d-m-Y",strtotime($D_asuransi['date_asuransi'])), 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',7);
				$pdf->Cell(90, 3, $D_asuransi['nama_asuransi'], 'TRB', 0, 'C', false);
				$pdf->Ln();
			}
			$pdf->Ln();
			$pdf->Ln();
		}
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(180, 3, "Pemakai", '0', 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(25, 3, "Tanggal", 'LTRB', 0, 'C', false);
		$pdf->Cell(43, 3, "Nama Pemakai", 'TRB', 0, 'C', false);
		$pdf->Cell(28, 3, "Divisi", 'TRB', 0, 'C', false);
		$pdf->Cell(28, 3, "Department", 'TRB', 0, 'C', false);
		$pdf->Cell(28, 3, "Position", 'TRB', 0, 'C', false);
		$pdf->Cell(28, 3, "Category", 'TRB', 0, 'C', false);
		$pdf->Ln();
		
		$S_pemakai="SELECT * FROM `tbtpemakaia` WHERE `toolid`='".$r['toolid']."' order by date_pemakai";
		$Q_pemakai=sql_query($S_pemakai);
		$pdf->SetFont('Arial','','6');
		while($D_pemakai=sql_fetch_array($Q_pemakai,1)){
			$S_cari_nama="SELECT * FROM `tbempinfa` WHERE `empid`='".$D_pemakai['empid']."'";
			$Q_cari_nama=sql_query($S_cari_nama);
			$D_cari_nama=sql_fetch_array($Q_cari_nama,1);
			$fulll_cari_nama=$D_cari_nama['firstname']." ".$D_cari_nama['midname']." ".$D_cari_nama['lastname'];
			
			list($cdivid,$cdivname)=explode(",",$D_pemakai['divisionid']);
			list($cdepid,$cdepname)=explode(",",$D_pemakai['deptid']);
			list($cposid,$cposname)=explode(",",$D_pemakai['positionid']);
			list($ccatid,$ccatname)=explode(",",$D_pemakai['category']);
			
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->SetFont('Arial','',8);
			$pdf->Cell(25, 3,date("d m Y",strtotime($D_pemakai['date_pemakai'])), 'LTRB', 0, 'C', false);
			$pdf->SetFont('Arial','',7);
			$pdf->Cell(43, 3, $fulll_cari_nama, 'TRB', 0, 'C', false);
			$pdf->Cell(28, 3, $cdivname, 'TRB', 0, 'C', false);
			$pdf->Cell(28, 3, $cdepname, 'TRB', 0, 'C', false);
			$pdf->Cell(28, 3, $cposname, 'TRB', 0, 'C', false);
			$pdf->Cell(28, 3, $ccatname, 'TRB', 0, 'C', false);
			$pdf->Ln();
		}
		$pdf->SetFont('Arial','','7');
		
		$pdf->Ln();
		$pdf->Ln();
		
		if(strtolower($r['category'])=="vehicle"){
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(90, 3, "KIR", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "Perpanjangan", 'LTRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tahun", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Tanggal Perpanjangan", 'TRB', 0, 'C', false);
			$pdf->Ln();
			
			$S_kir="SELECT * FROM `tbtkira` WHERE `toolid`='".$r['toolid']."' order by date_kir";
			$Q_kir=sql_query($S_kir);
			while($D_kir=sql_fetch_array($Q_kir,1)){
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
				$pdf->Cell(30, 3, $D_kir['no_kir'], 'LTRB', 0, 'C', false);
				$pdf->Cell(30, 3, $D_kir['year'], 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',8);
				$pdf->Cell(30, 3, date("d-m-Y",strtotime($D_kir['date_kir'])), 'TRB', 0, 'C', false);
				$pdf->SetFont('Arial','',7);
				$pdf->Ln();
			}
			
			$pdf->Ln();
			$pdf->Ln();
		
		
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(180, 3, "SERVICE", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(18, 3, "Tanggal", 'LTRB', 0, 'C', false);
			$pdf->Cell(43, 3, "Tempat Service", 'TRB', 0, 'C', false);
			$pdf->Cell(20, 3, "Kategory", 'TRB', 0, 'C', false);
			$pdf->Cell(40, 3, "Item", 'TRB', 0, 'C', false);
			$pdf->Cell(15, 3, "Km", 'TRB', 0, 'C', false);
			$pdf->Cell(10, 3, "Qty", 'TRB', 0, 'C', false);
			$pdf->Cell(18, 3, "Unit Price", 'TRB', 0, 'C', false);
			$pdf->Cell(18, 3, "Amount", 'TRB', 0, 'C', false);
			
			$pdf->Ln();
			$GRAND_TOTAL=0;
			$TOTAL_total=0;
			$S_service="SELECT * FROM `tbtservicea` WHERE `toolid`='".$r['toolid']."' order by tanggal_service,nama_pekerjaan,id";
			$Q_service=sql_query($S_service);
			$tgl_service="";
			$tmpt_service="";
			$km_service="";
			$workname='';
			$idx_bil=0;
			$pdf->SetFont('Arial','','6');
			while($D_service=sql_fetch_array($Q_service,1)){								
				$idx_bil++;				
				if($tgl_service<>$D_service['tanggal_service'] && $tgl_service<>""){
					$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
					$pdf->Cell(20, 3, "TOTAL", 'LTB', 0, 'C', false);
					$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
					$pdf->Cell(15, 3, "", 'TB', 0, 'C', false);
					$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
					$pdf->Cell(41, 3, "", 'TRB', 0, 'C', false);
					$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
					$pdf->Cell(16, 3, number_format(round(floatval($TOTAL_total)), 0, '.', ','), 'TRB', 0, 'R', false);
					$pdf->Ln();
					$TOTAL_total=0;
				}
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);				
				if($tgl_service<>$D_service['tanggal_service']){
					$pdf->SetFont('Arial','',8);
					$pdf->Cell(18, 3, date("d-m-Y",strtotime($D_service['tanggal_service'])), 'LTR', 0, 'C', false);
					$pdf->SetFont('Arial','',7);
				}else{
					$pdf->Cell(18, 3, "", 'LR', 0, 'C', false);
				}
				
				if($tmpt_service<> $D_service['tempat_service']){
					$pdf->Cell(43, 3, $D_service['tempat_service'], 'TR', 0, 'C', false);
				}else{
					$pdf->Cell(43, 3, "", 'R', 0, 'C', false);
				}

				if($workname<> $D_service['nama_pekerjaan']){
					if ($D_service['nama_pekerjaan']=='1'){
						$pdf->Cell(20, 3, 'Nama Pekerjaan', 'TR', 0, 'L', false);
					}elseif($D_service['nama_pekerjaan']=='2'){
						$pdf->Cell(20, 3, 'Barang-Barang', 'TR', 0, 'L', false);
					}
					
				}else{
					$pdf->Cell(20, 3, "", 'R', 0, 'C', false);
				}

				$panjang_descr="";
				$pdf->Cell(40, 3, substr($D_service['descr'],0,25), 'TRB', 0, 'L', false);
			/*	$x = $pdf->GetX();
$y = $pdf->GetY();

$col1="PILOT REMARKS\n\n";
$pdf->MultiCell(18, 10, $col1, 1, 1);

$pdf->SetXY($x + 18, $y);

$col2="Pilot's Name and Signature\n".$name;
$pdf->MultiCell(63, 10, $col2, 1);
$pdf->Ln(0);
$col3="Date Prepared\n".$date;
$pdf->MultiCell(63, 10, $col3, 1);*/

				$panjang_descr=strlen($D_service['descr']);
				
				
				
				$D_service['kilometer']=str_replace(".","",$D_service['kilometer']);
				if($km_service<> $D_service['kilometer']){
					$pdf->Cell(15, 3, number_format($D_service['kilometer'], 0, '.', ','), 'TR', 0, 'C', false);
				}else{
					$pdf->Cell(15, 3, "", 'R', 0, 'C', false);
				}
				$pdf->Cell(10, 3, $D_service['jumlah'], 'TRB', 0, 'C', false);
				$pdf->Cell(18, 3, number_format(round(floatval($D_service['harga_satuan'])), 0, '.', ','), 'TRB', 0, 'R', false);
				$pdf->Cell(18, 3, number_format(round(floatval($D_service['total'])), 0, '.', ','), 'TRB', 0, 'R', false);
				$pdf->Ln();
				$TOTAL_total+=$D_service['total'];
				
				
				$workname= $D_service['nama_pekerjaan'];
				$tgl_service=$D_service['tanggal_service'];
				$tmpt_service=$D_service['tempat_service'];
				$km_service=$D_service['kilometer'];
				
				$GRAND_TOTAL+=$D_service['total'];
				
			}
			$pdf->SetFont('Arial','','7');
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(20, 3, "TOTAL", 'LTB', 0, 'L', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'L', false);
			$pdf->Cell(15, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(41, 3, "", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(16, 3, number_format(round(floatval($TOTAL_total)), 0, '.', ','), 'TRB', 0, 'R', false);
			$pdf->Ln();
			
			
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(20, 3, "GRAND TOTAL", 'LTB', 0, 'L', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'L', false);
			$pdf->Cell(15, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(41, 3, "", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "", 'TB', 0, 'C', false);
			$pdf->Cell(16, 3, number_format(round(floatval($GRAND_TOTAL)), 0, '.', ','), 'TRB', 0, 'R', false);
			
			$pdf->Ln();
			$pdf->Ln();
			
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(90, 3, "Log Perubahan Jenis", '0', 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
			$pdf->Cell(30, 3, "Waktu Perubahan", 'LTRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Username", 'TRB', 0, 'C', false);
			$pdf->Cell(30, 3, "Jenis Kendaraan", 'TRB', 0, 'C', false);
			
			$pdf->Ln();
			
			$S_log="SELECT * FROM `tbtjeniskendaraan` WHERE `toolid`='".$r['toolid']."' order by createdate DESC";
			// echo $S_log."<br/>";
			$Q_log=sql_query($S_log);
			while($D_log=sql_fetch_array($Q_log,1)){
				$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
				$pdf->SetFont('Arial','',8);
				$pdf->Cell(30, 3, date("d-m-Y H:i:s",strtotime($D_log['createdate'])), 'LTRB', 0, 'C', false);
				$pdf->SetFont('Arial','',7);
				$pdf->Cell(30, 3, $D_log['createby'], 'TRB', 0, 'C', false);
				$pdf->Cell(30, 3, $D_log['jenis_kendaraan'], 'TRB', 0, 'C', false);
				
				$pdf->Ln();
			}
			$pdf->Ln();
			
		}
		//die;
		list($dpid,$dpname)=explode(",",$r['deptid']);
		
		$TOTAL_BPJS = floatval(decrypt($r['amount15'])) + floatval(decrypt($r['amount21'])) + floatval(decrypt($r['amount16']));
		//$poss=explode(",",$r['DEPTID']);
		
		
		$pdf->Ln();
		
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
		
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
		$pdf->Cell(2, 0, "", 1, 0, 'R', false);
		$pdf->Cell(2, 0, "", 0, 0, 'R', false);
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
