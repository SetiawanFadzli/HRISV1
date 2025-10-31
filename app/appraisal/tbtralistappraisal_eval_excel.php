<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	set_time_limit(3600);
	include "function_file/function_cookies.php";
	require "function_file/function_CekAccess.php";
	require ("function_file/function_crypt.php");		
	
	$empid=$_GET['empid'];		
	$aprid=$_GET['id'];		
	//echo "apri: ".$aprid." - empid: ".$empid."<br/>";//exit;
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysqli_connect($server, $user, $pass);
	$pilih_db=@mysqli_select_db("hr_hrms_bahtera", $koneksi);		
	
	require ("function_file/function_cutoff.php");
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";

	$fileType = 'Excel5';
	$fileName = 'Appraisal_format_contract.xls';
	
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);	
	$objPHPExcel->getSheetByName('Sheet1');
	
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('F5', "");
	
	
	
	
	$filename='Appraisal_format.xls'; //just some random filename
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'.$filename.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
	$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
	 
	
?>
