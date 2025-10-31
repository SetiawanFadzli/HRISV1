<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	set_time_limit(3600);
	include "function_file/function_cookies.php";
	require "function_file/function_CekAccess.php";
	require ("function_file/function_crypt.php");	
	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	// echo "masuk sini";
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_hrms_bahtera", $koneksi);
	// echo "disini";	
	require ("function_file/function_cutoff.php");
	//include PHPExcel library 
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";

	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$dd=explode(",",$companyids);	

	$query="select * from `tbtcompanya` where `companyid`='$dd[0]'";
	$exe=mysql_query($query);
	$row=mysql_fetch_array($exe);
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	$fileType = 'Excel5';
	$fileName = 'Aprisal_format.xls';	// $fileName = 'sgl_bonus.xls';
	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$objPHPExcel->getSheetByName('KPI');

	
	$baris=1;
	$ID=$_GET['id'];
	$emp=$_GET['emp'];
	$S="SELECT * FROM `tbapredita` WHERE `aprid`='$ID' AND `empid='$emp' ";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q);
	
	$startdate=$D['durationid'];
	$name=$D['name'];
	$empid=$D['empid'];
		
	$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q);
	list($divid,$diviname)=explode(",",$D['divisionid']);
	list($deptid,$deptname)=explode(",",$D['deptid']);
	list($posisid,$posisiname)=explode(",",$D['positionid']);
	$join=date("d M Y",strtotime($D['hiredate']));
	$spvempid=$D['supervisor'];
	$spvempidnext=$D['notif-name'];
	
	$S_posisi_akun="SELECT * FROM `tbempinfa` WHERE `empid`='$spvempid'";
	$Q_posisi_akun=mysql_query($S_posisi_akun);
	$D_posisi_akun=mysql_fetch_array($Q_posisi_akun);
	list($posisiakunid,$posisiakunname)=explode(",",$D_posisi_akun['positionid']);
	$spvname=$D_posisi_akun['firstname']." ".$D_posisi_akun['midname']." ".$D_posisi_akun['lastname'];
	
	$S_approve="SELECT * FROM `tbempinfa` WHERE `empid`='$spvempidnext'";
	$Q_approve=mysql_query($S_approve);
	$D_approve=mysql_fetch_array($Q_approve);
	list($posisiapproveid,$posisiapprovename)=explode(",",$D_approve['positionid']);
	$spvnamenext=$D_approve['firstname']." ".$D_approve['midname']." ".$D_approve['lastname'];
	$spvworknext=$D_approve['region'];
		
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('E4', "Periode  : ".$startdate)
	->setCellValue('F6',$name)
	->setCellValue('F8',$empid)
	->setCellValue('F10',$posisiname)
	->setCellValue('F12',$join)
	->setCellValue('F14',$deptname)
	->setCellValue('F16',$diviname)
	
	->setCellValue('N6',$startdate)
	->setCellValue('A21',"Nama/ Name: ".$name)
	->setCellValue('A22',"Jabatan/Position : ".$posisiname)
	
	->setCellValue('C20',"Tanggal: ".date("d M Y",strtotime($verivikasi_date)))
	->setCellValue('C21',"Nama/ Name: ".$D_akun['fullname'])
	->setCellValue('C22',"Jabatan/Position : ".$posisiakunname)
	
	->setCellValue('H20',"Tanggal: ".date("d M Y",strtotime($approve_date)))
	->setCellValue('H21',"Nama/ Name: ".$D_approve['firstname']." ".$D_approve['midname']." ".$D_approve['lastname'])
	->setCellValue('H22',"Jabatan/Position :".$posisiapprovename);
	
	$filename='Training.xls'; //just some random filename
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'.$filename.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
	$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
	 
	if(!empty($sign1)){unlink($sign1);}
	if(!empty($sign2)){unlink($sign2);}
	// exit; 
	
	
?>
