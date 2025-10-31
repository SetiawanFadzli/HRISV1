<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	set_time_limit(3600);
	include "function_file/function_cookies.php";
	require "function_file/function_CekAccess.php";
	require ("function_file/function_crypt.php");	
	// include "function_file/function_getsys.php";
	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	// echo "18 =>".$server."<br/>";
	// echo "19 =>".$user."<br/>";
	// echo "20 =>".$pass."<br/>";
	
	// echo "23 =>".$server."<br/>";
	
	
	// echo "masuk sini";
	
	// echo "disini";	
	require ("function_file/function_cutoff.php");
	//include PHPExcel library 
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";
// getSystem();
	$koneksi=mysqli_connect($server, $user, $pass,"hr_hrms_bahtera");
	
	// mysqli_select_db($koneksi,"hr_hrms_bahtera");
	$S="SELECT * FROM `tbtrarequesta_eval` WHERE `id`='".$_GET['id']."'";
	$Q=mysqli_query($koneksi,$S);
	$D=mysqli_fetch_array($Q,MYSQLI_ASSOC);
	$pelatihan=$D['pelatihan'];
	$perusahaan=$D['perusahaan'];
	$dateql=$D['date'] ."-".$D['datetl'];
	$ins1=$D['instruktur1'];
	$ins2=$D['instruktur2'];
	$taskA1=$D['taskA1'];
	$taskB1=$D['taskB1'];
	$taskA2=$D['taskA2'];
	$taskB2=$D['taskB2'];
	$taskA3=$D['taskA3'];
	$taskB3=$D['taskB3'];
	$taskA4=$D['taskA4'];
	$taskB4=$D['taskB4'];
	$taskA5=$D['taskA5'];
	$taskB5=$D['taskB5'];
	$mutumateri=$D['mutu_materi'];
	$mutuworkshop=$D['mutu_workshop'];
	$benefit=$D['common_value1'];
	$overall=$D['common_value2'];
	$advantage=$D['advantages'];
	$deficiency=$D['deficiency'];
	$next_training=$D['next_training'];
	$recomendation=$D['recomendation'];
	$empid_rec=$D['empid_rec'];
	
	$S_rec="SELECT * FROM `tbempinfa` WHERE `empid`='".$empid_rec."'";
	$Q_rec=mysqli_query($koneksi,$S_rec);
	$D_rec=mysqli_fetch_array($Q_rec,MYSQLI_ASSOC);
	$name_rec=$D_rec['firstname']." ".$D_rec['midname']." ".$D_rec['lastname'];
	list($posid,$posname)=explode(",",$D_rec['positionid']);
	list($depid,$depname)=explode(",",$D_rec['deptid']);
	
	$fileType = 'Excel5';
	$fileName = 'Formulir Evaluasi Lembaga Pelatihan.xls';
	// $fileName = 'sgl_bonus.xls';
	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$objPHPExcel->getSheetByName('Sheet1');
	
	$arr_colomn=array("1"=>"F","G","H","I","J","K","L","M","N","O");
	
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('C8', $pelatihan)
	->setCellValue('C10',$perusahaan)
	->setCellValue('G8',$dateql)
	->setCellValue('G9',$ins1)
	->setCellValue('G10',$ins2);
	
	for($z=1;$z<=10;$z++){
		if($taskA1==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'14', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskB1==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'16', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskA2==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'19', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskB2==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'21', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskA3==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'24', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskB3==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'26', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskA4==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'29', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskB4==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'31', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskA5==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'34', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($taskB5==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'36', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($mutumateri==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'40', "v");
		}
	}
	
	for($z=1;$z<=10;$z++){
		if($mutuworkshop==$z){
			$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue($arr_colomn[$z].'42', "v");
		}
	}
	
	if($benefit=="yes"){
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('G46', "v");
	}else{
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue($arr_colomn[$z].'L46', "v");
	}
	
	if($overall=="yes"){
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('G48', "v");
	}else{
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue($arr_colomn[$z].'L48', "");
	}
	
	$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('A51', $advantage);
		
	$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('E51', $deficiency);	
		
	$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('E56', $next_training);
		
	if($recomendation=="yes"){
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('G59', "v");
	}else{
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue($arr_colomn[$z].'L59', "");
	}

	$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue("D64", $posname);
	
	$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue("D65", $depname);
	
	$filename='Training.xls'; //just some random filename
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'.$filename.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
	$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
	 
	// if(!empty($sign1)){unlink($sign1);}
	// if(!empty($sign2)){unlink($sign2);}
	// exit; 
	
	
?>
