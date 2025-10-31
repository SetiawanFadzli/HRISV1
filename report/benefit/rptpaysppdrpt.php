<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	set_time_limit(3600);
	include "function_file/function_getsys.php";
	include "function_file/function_cookies.php";
	require("function_file/function_crypt.php");
	require_once ("report/fpdf16/fpdf.php");
	//

	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$db=$data[4];
	
	// echo $db;
	
	
	// $koneksi=sql_connect($server, $user, $pass,$db );
	// $pilih_db=sql_select_db("hr_hrms_bahtera", $koneksi);

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$query="select * from `tbtcompanya` where `companyid`='$companyids'";
	
	
	$exe=sql_query($query);
	$row=sql_fetch_array($exe,MYSQLI_ASSOC);
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	$pdf = new FPDF('P','mm','A4');
	
	$id=$_GET['empid'];
	$STARTDATE=$_GET['startdate'];
	$ENDDATE=$_GET['enddate'];
	$DATE=$YEARS."-".$MONTH;
	$WHERE = " WHERE ";
	
	if($id<>"*"){
		$WHERE.=" `empid`='$id' AND";
	}
	
	$WHERE.=" `datet` >= '$STARTDATE' AND `datet`<='$ENDDATE'";
	
	$S="select * from `tbpayreimsppda`".$WHERE;
	
	// echo $S;
	
	$Q=sql_query($S);
	
	while($r=sql_fetch_array($Q,MYSQLI_ASSOC)){
		$pdf->AddPage();
		$pdf->SetFont('Arial','B',10);
		$id=$_GET['id'];
		$date=$_GET['date'];
		$empid=$r['empid'];
		
		$datet=$r['datet'];
		$datet1=$r['datet1'];
		$dinas=$r['dinas'];
		$clockout=$r['clockout'];
		$clockin=$r['clockin'];
		$dest=$r['dest'];
		$need=$r['need'];
		$transportation=$r['transportation'];
		$spv=$r['immediatespv'];
		$mengetahuiAtasan=$r['mengetahuiAtasan'];
		$mengetahuiHrd=$r['mengetahuiHrd'];
		$mengetahuiGA=$r['mengetahuiGa'];
	
		$sql=sql_query("select * from `tbtcompanya` where `companyid`='$dd[0]'");		
		$tt=sql_fetch_array($sql,MYSQLI_ASSOC);
			
		if(!empty($tt['imagedir'])){
			// $image = ImageCreateFromString($tt['imagedir']); 
			$sign1 = 'logocompany1.jpg'; 
			// ImageJPEG($image,$sign1,75); 		
		}
	

		//sign2
		$sign2="";
		$spv2="";
	
		$spv2=$r['acc2'];
		$sql=sql_query("select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'");
		$tt=sql_fetch_array($sql,MYSQLI_ASSOC);
		
		if(!empty($tt['imagesignature'])){
			// $image1 = ImageCreateFromString($tt['imagesignature']); 
			$sign2 = 'logocompany2.jpg'; 
			// ImageJPEG($image1,$sign2,75); 
		}		
	
		//informasi employee detail
		$mysql=sql_query("select * from `tbempinfa` where `empid`='$empid'");
		$rd=sql_fetch_array($mysql,MYSQLI_ASSOC);	
		$name=$rd['firstname'];
		$name.=(!empty($rd['midname']))?" ".$rd['midname']:"";
		$name.=(!empty($rd['lastname']))?" ".$rd['lastname']:"";
		$div_=explode(",",$rd['divisionid']);
		$supervisor=$rd['supervisor'];
		//$bag_=explode(",",$rd['deptid']);
		//echo "select * from `hr_emp`.`tbempinfa` where `empid`='$supervisor'";
	
		//buat atasan langsung
		//echo "select * from `hr_emp`.`tbempinfa` where `empid`='$spv'";exit;
		$qry=sql_query("select * from `tbempinfa` where `empid`='$spv'");
		$rt=sql_fetch_array($qry,MYSQLI_ASSOC);
		$namaa=$rt['firstname']." ".$rt['midname']." ".$rt['lastname'];
	
		
		$w=185;	
	
	
	
		$dd=explode(",",$companyids);
		//get image company	
		
		$sql=sql_query("select * from `tbtcompanya` where `companyid`='$dd[0]'");
		$tt=sql_fetch_array($sql,MYSQLI_ASSOC);	
		$logo_comp = $tt['imagedir']; 
	
		$pdf->Image($logo_comp,13,10,45,20);
	
		$pdf->SetLineWidth(0.25);
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->SetFont('Arial','',10);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');	
		$pdf->Cell((60),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((40),4, "Kode Dok", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((35),4, " FRM-GAS-04-01", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
	
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');	
		$pdf->Cell((60),4, "FORMULIR", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->SetFont('Arial','',10);
		$pdf->Cell((40),4, "Revisi", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((35),4, "", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
	
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');	
		$pdf->Cell((60),4, $dinas, 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->SetFont('Arial','',10);
		$pdf->Cell((40),4, "Tanggal Terbit", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((35),4, date('d-M-Y'), 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');	
		$pdf->Cell((60),4, "", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((40),4, "Halaman", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((35),4, "1/1", 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');	
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();	
	
		$pdf->SetY(35);	
		$pdf->Cell(185,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Nama", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $name, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Divisi", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $div_[1], 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Hari/tanggal", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((40),4, date("d-M-Y", strtotime($datet)), 0, 0, 'L',false);	
		$pdf->Cell((33),4, "Sampai dengan   :", 0, 0, 'L',false);
		$pdf->Cell((62),4, date("d-M-Y", strtotime($datet1)), 0, 0, 'L',false);	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Jam Keluar", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $clockout, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Jam Kembali", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $clockin, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Tujuan", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $dest, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Keperluan", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->MultiCell((135),4, $need, 1, 'L');
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		//$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Transportasi", 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((135),4, $transportation, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		
		$pdf->SetFont('Arial','',10);
		$pdf->SetY(84);	
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((42.5),4, "Pemohon", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((42.5),4, "Atasan langsung", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		
		$pdf->Cell((50),4, "HRD", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "GA", 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	// echo "masuk sini <br/>";
		for ($i=1;$i<=4;$i++){
			$pdf->Cell(0.05,5, "", 1, 0, 'L');
			//$pdf->Image($sign2,12,90,39,20);
			$pdf->Cell((42.5),4, "", 0, 0, 'C',false);
			$pdf->Cell(0.05,5, "", 1, 0, 'L');
			
			if(empty($sign2)){
				$pdf->Cell((42.5),4, "", 0, 0, 'C',false);
			}else{
				$pdf->Image($sign2,12,90,39,20);
				$pdf->Cell((42.5),4, "", 0, 0, 'C',false);
			}
			$pdf->Cell(0.05,5, "", 1, 0, 'L');
			$pdf->Cell((50),4, "", 0, 0, 'C',false);
			$pdf->Cell(0.05,5, "", 1, 0, 'L');
			$pdf->Cell((50),4, "", 0, 0, 'C',false);
			$pdf->Cell(0.05,5, "", 1, 0, 'L');			
			$pdf->Ln();
		}
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		$pdf->SetFont('Arial','',8);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((42.5),4, "Nama  : ".$name, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((42.5),4, "Nama  : ".$namaa, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
	
		if ($mengetahuiHrd==""){
			$mengetahuiHrd="";
		}else{
			$mengetahuiHrd=$mengetahuiHrd;
		}
	
	
		if($mengetahuiGA==""){
			$mengetahuiGA="";
		}
	
		
		$pdf->Cell((50),4, "Nama  : ".$mengetahuiHrd, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((50),4, "Nama  : ".$mengetahuiGA, 0, 0, 'L',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		
		$pdf->Ln();
		// echo "masuk sini <br/>";
	 
	}
	$pdf->Output();	
	$pdf->Close();
	if(!empty($sign1)){unlink($sign1);}
	if(!empty($sign2)){unlink($sign2);}
	exit; 


?>
