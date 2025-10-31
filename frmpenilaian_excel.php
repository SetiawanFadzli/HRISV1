<?php
	set_time_limit(0);
	//error_reporting(0);
	require 'vendor/autoload.php';
	use PhpOffice\PhpSpreadsheet\Spreadsheet;
	use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
	//include "../../common/function/PHPExcel.php";
	//include "../../common/function/PHPExcel/IOFactory.php";
	//require_once "../../PHPExcel/Classes/PHPExcel/IOFactory.php";		
	
	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con, "hr_hrms_rider");
		
	$empid=$_GET['empid'];
	$datet=$_GET['date1'];
	$dt1=$_GET['date2'];
	$dt2=$_GET['date3'];
	
	$str="select empid,nik,TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) as `name`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`
	from `tbempinfa` WHERE `empid`='$empid' ";
	//echo "20 ".$str."<br/>";exit;
	$mysql=mysqli_query($con, $str);
	$r=mysqli_fetch_array($mysql,MYSQLI_ASSOC);
	if($r){
		$nik=$r['nik'];
		$name=$r['name'];
		$bagian=$r['deptid'];
	}
	//echo "28 ".$nik." ".$name." ".$bagian." ".$datet."<br/>";
	/*
	$fileType = 'Excel5';
	$fileName = '../../DraftSK/Form Penilaian Karyawan.xls';
	
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	$objPHPExcel->getSheetByName('form Penilaian ');
	$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('B16', $name)
		->setCellValue('E16', $nik)			
		->setCellValue('F16', $bagian)	
		->setCellValue('I16', $datet)
		->setCellValue('K16', $dt1." ".$dt2)		
	*/
	$spreadsheet = new Spreadsheet();
	$sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('B16', $name);
    $sheet->setCellValue('E16', $nik);
    $sheet->setCellValue('F16', $bagian);
    $sheet->setCellValue('I16', $datet);
    $sheet->setCellValue('K16', $dt1." ".$dt2);    
	
?>