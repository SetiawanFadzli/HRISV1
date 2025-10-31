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
	$row=mysql_fetch_array($exe,MYSQLI_ASSOC);
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	$fileType = 'Excel5';
	$fileName = 'Training_format.xls';
	// $fileName = 'sgl_bonus.xls';
	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$objPHPExcel->getSheetByName('F2 IURAN');

	
	$baris=1;
	$ID=$_GET['id'];
	$S="SELECT * FROM `tbtrarequesta` WHERE `norequest`='$ID'";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q,MYSQLI_ASSOC);
	
	$typetra=$D['typetra'];
	$location=$D['location'];
	$startdate=$D['datefr'];
	$name=$D['name'];
	$empid=$D['empid'];
	$verivikasi_date=$D['date_acc2'];
	$verivikasi_by=$D['acc2'];
	$approve_date=$D['approveddate'];
	$approve_by=$D['approvedby'];
	$descr=$D['descr'];
	$provider=$D['provider'];
	$topic=$D['topic'];
	$attendee=explode(",",$D['attendee']);
	
	
	
	
	$S_akun="SELECT * FROM `tbsecusernamea` WHERE `username`='".$verivikasi_by."'";
	$Q_akun=mysql_query($S_akun);
	$D_akun=mysql_fetch_array($Q_akun,MYSQLI_ASSOC);
	$empid_akun=$D_akun['empid'];
	
	$S_posisi_akun="SELECT * FROM `tbempinfa` WHERE `empid`='$empid_akun'";
	$Q_posisi_akun=mysql_query($S_posisi_akun);
	$D_posisi_akun=mysql_fetch_array($Q_posisi_akun,MYSQLI_ASSOC);
	list($posisiakunid,$posisiakunname)=explode(",",$D_posisi_akun['positionid']);
	
	$S_approve="SELECT * FROM `tbempinfa` WHERE `empid`='$approve_by'";
	$Q_approve=mysql_query($S_approve);
	$D_approve=mysql_fetch_array($Q_approve,MYSQLI_ASSOC);
	list($posisiapproveid,$posisiapprovename)=explode(",",$D_approve['positionid']);
	
	
	$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q,MYSQLI_ASSOC);
	$typeTraining=$D['typetraining'];
	
	$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q,MYSQLI_ASSOC);
	list($posisid,$posisiname)=explode(",",$D['positionid']);
	
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('A5', "Nomor Number MSR  : ".$_GET['id'])
	->setCellValue('B11',$topic)
	->setCellValue('G11',$startdate)
	->setCellValue('H11',$location)
	
	->setCellValue('A20',"Tanggal: ". date("d M Y",strtotime($startdate)))
	->setCellValue('A21',"Nama/ Name: ".$name)
	->setCellValue('A22',"Jabatan/Position : ".$posisiname)
	
	->setCellValue('C11',$provider)
	->setCellValue('C20',"Tanggal: ".date("d M Y",strtotime($verivikasi_date)))
	->setCellValue('C21',"Nama/ Name: ".$D_akun['fullname'])
	->setCellValue('C22',"Jabatan/Position : ".$posisiakunname)
	->setCellValue('D11',count($attendee))
	->setCellValue('E11',"Orang")
	->setCellValue('F7',$descr)
	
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
