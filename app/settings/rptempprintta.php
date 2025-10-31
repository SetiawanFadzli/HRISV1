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
	
	
	$empid=$_GET['empid'];
	$divisionid=$_GET['divisionid'];
	$deptid=$_GET['deptid'];
	
	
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

	$query="SELECT * FROM `tbattacha` a inner join `tbempinfa` b ON a.`empid`=b.`empid`";
	
	
	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if($empid<>""){
		$query.=" AND (b.`empid`='$empid')";
	}
	
	if($divisionid<>""){
		$query.=" AND (b.`divisionid`='$divisionid')";
	}
	
	if($deptid<>""){
		$query.=" AND (b.`deptid`='$divisionid')";
	}
	
	$query.=" ORDER BY b.`firstname`";
	
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		$pdf = new FPDF('L','mm', 'A4');		
		$pdf->AddPage();
		$noUrut=0;
		
		// HEADER_rep();
		
		$top_img=1;
		$top_img2=30;
		$sql = sql_query ($query);
		
		$fh = @fopen("empid_report_printid_".getMyCookies('keico_username').".txt", 'r');
		$theData = @fread($fh, @filesize("empid_report_printid_".getMyCookies('keico_username').".txt"));
		@fclose($fh);
				
		if(!empty($theData)){
			$num=0;
			$max_receive="";
			
			// $lines=@explode("", $theData);
		}

		//EXPLODE TANGGAL
		$date_ex=explode(">_<",$theData);
		$theData=$date_ex[0];

		$Arr_ex=explode(",",$theData);
		$Arr_Uniq=array_unique($Arr_ex);
		$Juml_arr=max(array_keys($Arr_Uniq));
		
		// $emp_arr="`tbempinfa`.`empid` IN ( ";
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
		
		// echo "172=>".$Arr_Uniq[2];
		// exit;
		
		$row_arr=1;
		$hy=$Juml_arr / 5;
		$jumlahx=$Juml_arr;
		$INDEX_ARRAY=0;
		$INDEX_ARRAY_empid=0;
		$INDEX_ARRAY_name=0;
		$INDEX_ARRAY_NIK=0;
		$INDEX_ARRAY_DIV=0;
		$INDEX_ARRAY++;
			$INDEX_ARRAY_empid++;
			$INDEX_ARRAY_name++;
			$INDEX_ARRAY_NIK++;
			$INDEX_ARRAY_DIV++;
		for($tt=1;$tt<=ceil($hy);$tt++){
			
			cetak();
			if($tt %2==0){
				$pdf->AddPage();
				$top_img=1;
				$top_img2=30;
			}
			
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				// $pdf->Ln();
				$var_new_page=1;
			$jumlahx-=5;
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
		global $top_img;
		global $top_img2;
		global $Juml_arr;
		global $jumlahx;
		global $Arr_Uniq;
		global $INDEX_ARRAY;
		global $INDEX_ARRAY_empid;
		global $INDEX_ARRAY_name;
		global $INDEX_ARRAY_NIK;
		global $INDEX_ARRAY_DIV;
		global $var_new_page;
		
        $pdf->SetFont('Arial','B','17');
		
		// Garis
		$w=145;			
		// $pdf->Ln();
		$datenow=$r['datetl'];
		$yearfr=substr($r['datefr'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		//$pdf->Ln();
		
		$S_data="SELECT * FROM `tbempinfa` WHERE `empid`='".$r['empid']."'";
		$Q_data=sql_query($S_data);
		$D_data=sql_fetch_array($Q_data,1);
		list($divisiid,$divisi)=explode(",",$D_data['divisionid']);
		list($depid,$dept)=explode(",",$D_data['deptid']);
		list($empcatid,$category)=explode(",",$D_data['empcatid']);
	
		
		$pdf->SetFont('Arial','','7');
		// $pdf->Cell(-30, 3, "", '0', "0", 'R', false);
		
		$IMG=trim('image\picture\attachment\ '). $r['img'];
		$col_arr=5;
		
		if($col_arr>=$jumlahx){
			$col_arr=$jumlahx;
			
			if($var_new_page==1){
				$var_new_page=0;
			}
		}
		$left_img=1;
		$left_img2=20;
		// echo "300-".$Juml_arr;
		// exit;
		$pdf->cell(12,3,"",0,0);
		for($X=1;$X<=$col_arr;$X++){
			$S="SELECT * FROM `tbtprintidcard` where `id`='".$Arr_Uniq[$INDEX_ARRAY]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			$S_EMP="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			if($D_EMP['imagedir']==""){
				$foto_emp="images/BckMain 2.jpg";
			}else{
				$foto_emp=$D_EMP['imagedir'];
			}
			
			$S_TEMPLATE="SELECT * FROM `tbtuploadidcard` WHERE `id`='".$D['templateid']."'";
			// echo $S_TEMPLATE;
			$Q_TEMPLATE=sql_query($S_TEMPLATE);
			$D_TEMPLATE=sql_fetch_array($Q_TEMPLATE,1);
			
			if($D_TEMPLATE['attach']<>""){
				
				// $pdf->cell(2,3,"tes",1,1,"");
				// $pdf->cell(32,3,"",0,0);
				
				$pdf->Image("image/form/".$D_TEMPLATE['attach'],$left_img,$top_img,59,95);
				$pdf->Image($foto_emp,$left_img2,$top_img2,30,35);
				
				$left_img+=59;
				$left_img2+=59;
				$INDEX_ARRAY++;
			}
		}
		
		
		for($X=1;$X<=$col_arr;$X++){
			$S="SELECT * FROM `tbtprintidcard` where `id`='".$Arr_Uniq[$INDEX_ARRAY_empid]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			$S_EMP="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			
			$pdf->cell(5,3,"",0,0,"");
			$pdf->cell(10,-12,$D_EMP['empid'],0,0,'L');
			$pdf->cell(45,3,"",0,0,"");
			
			$INDEX_ARRAY_empid++;	
		}
		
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
		$pdf->Ln();
		
		
		
		
		$pdf->cell(15,3,"",0,0,"");
		for($X=1;$X<=$col_arr;$X++){
			$S="SELECT * FROM `tbtprintidcard` where `id`='".$Arr_Uniq[$INDEX_ARRAY_name]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			$S_EMP="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			
			$pdf->cell(5,3,"",0,0,"");
			$pdf->SetFont('Arial','B','9');
			
			// $fname=$D_EMP['firstname']." ".$D_EMP['midname']." ".$D_EMP['lastname'];
			// $cntname=strlen($fname);
			// if($cntname>=
			
			$pdf->cell(11,3,$D_EMP['firstname']." ".$D_EMP['midname'],0,0,'C');
			$pdf->SetFont('Arial','','7');
			$pdf->cell(43,3,"",0,0,'C');
			
			$INDEX_ARRAY_name++;	
		}
		$pdf->Ln();
		
		$pdf->cell(15,3,"",0,0,"");
		for($X=1;$X<=$col_arr;$X++){
			$S="SELECT * FROM `tbtprintidcard` where `id`='".$Arr_Uniq[$INDEX_ARRAY_NIK]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			$S_EMP="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			
			$pdf->cell(5,3,"",0,0,"");
			$pdf->SetFont('Arial','B','9');
			$pdf->cell(11,3,$D_EMP['NIK'],0,0,'C');
			$pdf->SetFont('Arial','','7');
			$pdf->cell(43,3,"",0,0,'C');
			$INDEX_ARRAY_NIK++;	
		}
		$pdf->Ln();
		
		$pdf->cell(15,3,"",0,0,"");
		for($X=1;$X<=$col_arr;$X++){
			$S="SELECT * FROM `tbtprintidcard` where `id`='".$Arr_Uniq[$INDEX_ARRAY_DIV]."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			$S_EMP="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			LIST($DIVID,$DIVNAME)=explode(",",$D_EMP['divisionid']);
			$pdf->cell(5,3,"",0,0,"");
			if($DIVNAME==""){
				$pdf->cell(11,3,"",0,0);
			}else{
				$pdf->SetFont('Arial','','8');
				$pdf->cell(11,3,strtoupper($DIVNAME)." DIV",0,0,'C');
				$pdf->SetFont('Arial','','7');
			}
			$pdf->cell(43,3,"",0,0,'C');
			$INDEX_ARRAY_DIV++;	
		}
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		
		$top_img+=95;
		$top_img2+=95;
		
	}



