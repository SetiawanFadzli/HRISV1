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
	
	
	$query="SELECT * FROM `tbempinfa` where `empactive`='Active'";	
	if (!empty($companyids))$query .= " AND `companyid`='$companyids'";
	
	
	$query.=" AND ".$emp_arr;
	$query.=" ORDER BY deptid,`firstname`";
	 
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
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
				if ($vslry == "c" && $viewgroup == "c"){				
					if ($r['jamsostek']!='' || $r['bpjs']!=''){					
						$ordpage++;
						$noUrut++;
						Hitung_BPJS();
						if ($download==''){							
							cetak();
						}else{
							//excell
							cetak_excel();
						}	
					}		
				}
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
	function Hitung_BPJS(){
		global $r;global $monthyear; global $bpjstk_jht; global $mul_bpjstk_jht; global	$bpjstk_jp;
		global $mul_bpjstk_jp; global $bpjs_kes; global $mul_bpjs_kes; global $pengali;
		global $hasil_bpjstk_jht; global $hasil_bpjstk_jp; global $hasil_bpjs_kes; global $TotalBPJS;
		global $pengaliawal;

		$pengaliawal=0;
		$hasil_bpjstk_jht=0;
		$hasil_bpjstk_jp=0;
		$hasil_bpjs_kes=0;
		$query="select * from `tbempgradebpjs_detail` where empid='".$r['empid']."' and `monthyear`<='".$monthyear."' order by monthyear desc";		
		//echo $query."<br>";die;
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql,MYSQLI_ASSOC);	
		
		if ($r['jamsostek']!=''){	
			$bpjstk_jht=$row['bpjstk_jht'];
			$mul_bpjstk_jht=$row['mul_bpjstk_jht'];
			
			if ($bpjstk_jht==''){ 
				$bpjstk_jht=0;
			}	

		
			Get_salary_Pengali($mul_bpjstk_jht);		
			$hasil_bpjstk_jht=round($pengali * ($bpjstk_jht/100));

			
			
			$bpjstk_jp=$row['bpjstk_jp'];
			$mul_bpjstk_jp=$row['mul_bpjstk_jp'];		
			if ($bpjstk_jp==''){ 
				$bpjstk_jp=0;
			}		
			Get_salary_Pengali($mul_bpjstk_jp);		
			$hasil_bpjstk_jp=round($pengali * ($bpjstk_jp/100));		
		}	
		
		
		
		if ($r['bpjs']!=''){	
			$bpjs_kes=$row['bpjs_kes'];
			$mul_bpjs_kes=$row['mul_bpjs_kes'];		
			if ($bpjs_kes==''){ 
				$bpjs_kes=0;
			}		
		
		
			Get_salary_Pengali($mul_bpjs_kes);		
			$hasil_bpjs_kes=round($pengali * ($bpjs_kes/100));
		}
		
		
		$TotalBPJS=$hasil_bpjstk_jht+$hasil_bpjstk_jp+$hasil_bpjs_kes;
		//echo "237 hasil jht ".$bpjstk_jht." mul jht ".$mul_bpjstk_jht." hasil ".$hasil_bpjstk_jht." jp ".$bpjstk_jp." mul jp ".$mul_bpjstk_jp." hasil ".$hasil_bpjstk_jp." kes ".$bpjs_kes." mul kes ".$mul_bpjs_kes." hasil ".$hasil_bpjs_kes."<br>";
		
		
	}
	
	function Get_salary_Pengali($id){
		global $pengali; global $pengaliawal;
		
		$pengali='';
		//echo "246 id ".$id."<br>";
		//cek Pengalinya
		if ($id!=''){
			$cekstrg="select * from tbempgradebpjs where gradeid='".$id."'";	
			//echo "asdas ".$cekstrg."<br>";	
			$rcekg=sql_query($cekstrg);	
			$dcekg=sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$grade=$dcekg['gradename'];
			$pengali=$dcekg['ammount'];
		}else{
			//ambil grade default		
			$scr="SELECT * FROM `tbempgradebpjs` where def_salary='1'";
			$sqls = sql_query($scr);
			$rds= sql_fetch_array($sqls,MYSQLI_ASSOC);
			$grade=$rds['gradename'];
			$pengali=$rds['ammount'];			
		}
		
		if ($pengali==''){
			$pengali=3940980;
		}
		
		if ($pengaliawal==0){
			$pengaliawal=$pengali;//diambil yang awal aja
		}
		 //echo "Pengali ".$pengali."<br>";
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
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);		
		$pdf->SetFont('Arial','','8');		
		$pdf->Ln();
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(180, 3, $namac, '0', "0", 'C', false);
		
		$pdf->SetFont('Arial','','7');
		
		$pdf->Ln();
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(180, 3, "POTONGAN BPJS KETENGAKERJAAN & KESEHATAN KARYAWAN BULANAN", '0', "0", 'C', false);
		
		$pdf->SetFont('Arial','','7');
		
		$pdf->Ln();
		$ARR_MONTH=array("1"=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(180, 3, "PERIODE BULAN : ".$ARR_MONTH[ceil($_GET['from_month'])]." ".$_GET['from_years'], '0', "0", 'C', false);
		
		$pdf->SetFont('Arial','','7');
		
		
		$pdf->Ln();
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LT', "0", 'R', false);
		$pdf->Cell(13, 3, "NO", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "NAMA KARYAWAN", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "BAGIAN", 'TR', 0, 'C', false);
		$pdf->Cell(20, 3, "UMP", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "BPJSTK", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "BPJS", 'TR', 0, 'C', false);
		$pdf->Cell(30, 3, "TOTAL POT.", 'TR', 0, 'C', false);	
		$pdf->Cell(35, 3, "", 'R', 0, 'C', false);	
		$pdf->Ln();
		
		
		
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
		$pdf->Cell(13, 3, "", 'B', 0, 'C', false);
		$pdf->Cell(30, 3, "", 'LBR', 0, 'C', false);
		$pdf->Cell(30, 3, "", 'BR', 0, 'C', false);
		$pdf->Cell(20, 3, "", 'BR', 0, 'C', false);
		$pdf->Cell(15, 3, "JHT", 'TBR', 0, 'C', false);
		$pdf->Cell(15, 3, "JP", 'TBR', 0, 'C', false);
		$pdf->Cell(30, 3, "KES", 'TBR', 0, 'C', false);
		$pdf->Cell(30, 3, "BPJS", 'TBR', 0, 'C', false);	
		
		$pdf->Ln();
		
		list($dpid,$dpname)=explode(",",$r['deptid']);
		
		$TOTAL_BPJS = floatval(decrypt($r['amount15'])) + floatval(decrypt($r['amount21'])) + floatval(decrypt($r['amount16']));
		//$poss=explode(",",$r['DEPTID']);
		$pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		$pdf->Cell(2, 3, "", 'LB', "0", 'R', false);
		$pdf->Cell(13, 3, $noUrut, 'B', 0, 'C', false);
		$pdf->Cell(30, 3, $r['firstname']." ".$r['midname']." ".$r['lastname'], 'LBR', 0, 'L', false);
		$pdf->Cell(30, 3, $dpname, 'BR', 0, 'C', false);
		
		$pdf->Cell(20, 3, number_format(floatval($pengaliawal), 0, '.', ','), 'BR', 0, 'C', false);
		$pdf->Cell(15, 3, number_format(floatval($hasil_bpjstk_jht), 0, '.', ','), 'TBR', 0, 'C', false);
		$pdf->Cell(15, 3, number_format(floatval($hasil_bpjstk_jp), 0, '.', ','), 'TBR', 0, 'C', false);
		$pdf->Cell(30, 3, number_format(floatval($hasil_bpjs_kes), 0, '.', ','), 'TBR', 0, 'C', false);		
		$pdf->Cell(30, 3, number_format($TotalBPJS, 0, '.', ','), 'TBR', 0, 'C', false);	
		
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
