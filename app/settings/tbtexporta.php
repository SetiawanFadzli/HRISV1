<?php	
	// set_time_limit(36000);
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");		
	require ("function_file/function_cutoff.php");	
	require_once('vendor/phpspreadsheet/vendor/autoload.php');
	
	use PhpOffice\PhpSpreadsheet\Spreadsheet;
	use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = new Spreadsheet();

//Specify the properties for this document


//Adding data to the excel sheet
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A1', 'Empid')
    ->setCellValue('B1', 'Name')
    ->setCellValue('C1', 'Date')
    ->setCellValue('D1', 'Department');
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(30);


$spreadsheet->getActiveSheet()->getStyle('A1')
    ->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('A1')
    ->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('A1')
    ->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('A1')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

$spreadsheet->getActiveSheet()->getStyle('B1')
    ->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('B1')
    ->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('B1')
    ->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('B1')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

$spreadsheet->getActiveSheet()->getStyle('C1')
    ->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('C1')
    ->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('C1')
    ->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('C1')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);

$spreadsheet->getActiveSheet()->getStyle('D1')
    ->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('D1')
    ->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('D1')
    ->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
$spreadsheet->getActiveSheet()->getStyle('D1')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
	
$S="SELECT * FROM `tbpayleveltrka` WHERE `companyid`='MK01,PT Mulia Knitting Factory'";
$Q=sql_query($S);
$D=sql_fetch_array($Q,1);

$ARRSTR="ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$ARRSTR2="AAABACADAEAFAGAHAIAJAKALAMANAOAPAQARASATAUAVAWAXAYAZ";
$CHAR=3;	
for($x=1;$x<=35;$x++){
	
	if($D['stmnt'.$x]=="other"){
		$CHAR++;
		$GET_COL=substr($ARRSTR,$CHAR,1);
		$spreadsheet->setActiveSheetIndex(0)
			->setCellValue($GET_COL.'1', $D['desc'.$x]);
			
		$spreadsheet->getActiveSheet()->getStyle($GET_COL.'1')
			->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
		$spreadsheet->getActiveSheet()->getStyle($GET_COL.'1')
			->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
		$spreadsheet->getActiveSheet()->getStyle($GET_COL.'1')
			->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
		$spreadsheet->getActiveSheet()->getStyle($GET_COL.'1')
			->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
	}
}

/*$GET_COL=substr($ARRSTR,$CHAR + 1,1);
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue($GET_COL.'1', 'Divisi');

$GET_COL=substr($ARRSTR,$CHAR + 2,1);
$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue($GET_COL.'1', 'Department');*/

$S="SELECT * FROM `tbempinfa` WHERE `tbempinfa`.`empstsid` <> '3,Not Active' ORDER By `firstname` Asc";
$Q=sql_query($S);
$Row=1;
while($D=sql_fetch_array($Q,1)){
	$Row++;
	LIST($dpid,$dpname)=explode(",",$D['deptid']);
	$spreadsheet->setActiveSheetIndex(0)
    ->setCellValue('A'.$Row, $D['empid'])
    ->setCellValue('B'.$Row, $D['firstname']." ".$D['midname']." ".$D['lastname'])
    ->setCellValue('D'.$Row, $dpname);
}


$writer = IOFactory::createWriter($spreadsheet, "Xlsx"); //Xls is also possible
$writer->save("other_transaction.xls");
echo "<script type='text/javascript'>
window.open('other_transaction.xls');
</script>";
	// require_once "common/function/PHPExcel/IOFactory.php";
	// require_once "common/function/phpexcelfunction.php";
	

