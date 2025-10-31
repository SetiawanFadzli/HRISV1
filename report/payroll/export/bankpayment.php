<?php	
	set_time_limit(3600);
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";
	
	
	$fileType = 'Excel5';
	$fileName = 'exportbca.xls';	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);	
	$objPHPExcel->setActiveSheetIndexbyName('Payroll');

	
	ob_end_clean();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$username=getMyCookies("keico_username");
	
		
	
		
	$NO=0;	
	$baris=1;
	$query="SELECT * FROM `rptpayinstbanka_".$keico_username."`";// order by deptid";	
	// echo $query;exit;
	$sql1=sql_query($query);
	while($r=sql_fetch_array($sql1,MYSQLI_ASSOC)){		
		$NO++;		
		$baris++;
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		// echo "nama ".strtoupper($r["accname"])." nilai ".decrypt($r["bankamount"])."<br>";
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A'.$baris, $NO)
			->setCellValue('B'.$baris, $r["accnumber"])
			->setCellValue('C'.$baris, decrypt($r["bankamount"]))
			->setCellValue('D'.$baris, $r["empid"])
			->setCellValue('E'.$baris, strtoupper($r["accname"]))
			->setCellValue('F'.$baris, $r["deptid"])
			->setCellValue('G'.$baris, date('d-M-Y'));
	}
	// exit;
	$filename="BCAExport".mt_rand(1,100000).'.xls'; //just some random filename
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'.$filename.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
	$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
	 

	exit; 