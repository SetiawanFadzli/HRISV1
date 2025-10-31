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
	$fileName = 'Appraisal_format.xls';
	
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);	
	$objPHPExcel->getSheetByName('Sheet1');
	
	$str="select * from `tbaprkpia_b` where `idkpi`='$aprid'";
	$q=mysqli_query($str);			
	$r=mysqli_fetch_array($q, MYSQLI_ASSOC);	
	if ($r){
		$countkpi=$r['count_kpi'];
		$countkpiw=$r['weight_kpi'];
		$countcomp=$r['count_competency'];
		$countcompw=$r['weight_competency'];
		//echo "kpi ".$countkpi." - ".$countcomp."<br/>";
	}
	
	$i=0;
	$k=0;
	$query="select * from `tbaprkpia_b_kpi` where `idkpi`='$aprid' order by `seqno` asc";	
	$mysql=mysqli_query($query);	
	while($r=mysqli_fetch_array($mysql, MYSQLI_ASSOC)){
		$i++;
		$kpiindicator[$i]=$r["kpi_indicator"];
		$kpitype[$i]=$r["kpi_type"];
		$kpiweight[$i]=$r["kpi_weight"];
		$kpitarget[$i]=$r["kpi_target"];
		$kpiunit[$i]=$r["kpi_polarity"];
		if ($kpitype[$i]=="Main") {
			$l++;
		}else{
			$k++;
			if ($k==1){$s=$i;}
			$k=$i;
		}
	}
	//echo "l: ".$l. " k: ".$k." s: ".$s;exit;
	
	$j=0;
	$queryb="select * from `tbaprkpia_b_competency` where `idkpi`='$aprid' order by `seqno` asc";
	$mysqlb=mysqli_query($queryb);	
	while($rb=mysqli_fetch_array($mysqlb, MYSQLI_ASSOC)){
		$j++;
		$kpiindicatorc[$j]=$rb["comp_indicator"];	
		$kpiweightc[$j]=$rb["comp_weight"];
		$kpitargetc[$j]=$rb["comp_target"];
		$kpiunitc[$j]=$rb["comp_polarity"];
		//echo "J: ".$j." ".$kpiindicatorc[$j]."<br>";
	}
	
	$S="SELECT * FROM `tbapredita` WHERE `empid`='$empid' AND `aprid`='$aprid'";
	$Q=mysqli_query($S);
	$D=mysqli_fetch_array($Q, MYSQLI_ASSOC);
	if ($D){	
		$name=$D['name'];
		$pos=$D['positionid'];
		$divname=$D['divisionid'];
		$depname=$D['deptid'];
		$duration=$D['durationid'];
		$spvname=$D['spvname'];
		$spvpos=$D['spvpos'];
		$nextspvname=$D['nextspvname'];
		$nextspvpos=$D['nextspvpos'];
		$work="";
		$dev1=$D['devarea'];
		$dev2=$D['devmethod'];
		$comen1=$D['empidcmt'];
		$comen2=$D['spvcmt'];
		$dtcomen1=$D['empidcmt_dt'];
		$dtcomen2=$D['spvcmt_dt'];
		
		$dtsignempid=$D['empidaprov_dt'];
		$dtsignspv=$D['spvaprov_dt'];
		$dtsignnextspv=$D['nextspvaprov_dt'];
		
		$signempid="";
		$signspv="";
		$signnextspv="";
		
		$kpiact=explode(",",$D['kpi_actual']);
		$kpiach=explode(",",$D['kpi_achiev']);
		$kpisco=explode(",",$D['kpi_score']);
		for ($i=1;$i<=$countkpi;$i++){				
			$kpiactual[$i]=$kpiact[$i-1];
			$kpiachiev[$i]=$kpiach[$i-1];
			$kpiscore[$i]=$kpisco[$i-1];
		}
		$compact=explode(",",$D['comp_actual']);
		$compach=explode(",",$D['comp_achiev']);
		$compsco=explode(",",$D['comp_score']);
		for ($i=1;$i<=$countcomp;$i++){
			$kpiactualc[$i]=$compact[$i-1];
			$kpiachievc[$i]=$compach[$i-1];
			$kpiscorec[$i]=$compsco[$i-1];
		}
	}
	
	$Sa="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Qa=mysqli_query($Sa);
	$Da=mysqli_fetch_array($Qa, MYSQLI_ASSOC);
	$join=$Da['hiredate'];

	//echo "ada ".$name."<br/>";exit;
	$objPHPExcel->setActiveSheetIndex(0)
	//LEFT
	->setCellValue('F6', $name)
	->setCellValue('F8', $empid)
	->setCellValue('F10',$pos)
	->setCellValue('F12',$join)
	->setCellValue('F14',$depname)
	->setCellValue('F16',$divname)
	//RIGHT
	->setCellValue('N6',$duration)
	->setCellValue('N8',$spvname)
	->setCellValue('N10',$spvpos)
	->setCellValue('N12',$nextspvname)
	->setCellValue('N14',$nextspvpos)
	->setCellValue('N16',$work);
	
	
	//MAIN
	$rw=19;

	for ($i=1;$i<=$l;$i++){	
		$rw++;
		$baris="'"."C".$rw."'";
		$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('C'.$rw,$kpiindicator[$i])
		->setCellValue('K'.$rw,$kpitarget[$i])
		->setCellValue('L'.$rw,$kpiweight[$i])
		->setCellValue('M'.$rw,$kpiactual[$i])
		->setCellValue('N'.$rw,$kpiunit[$i])
		->setCellValue('O'.$rw,$kpiachiev[$i])
		->setCellValue('P'.$rw,$kpiscore[$i]);
	}
	//SHARE
	$rw=31;
	for ($i=$s;$i<=$k;$i++){
		$rw++;
		$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('C'.$rw,$kpiindicator[$i])
		->setCellValue('K'.$rw,$kpitarget[$i])
		->setCellValue('L'.$rw,$kpiweight[$i])
		->setCellValue('M'.$rw,$kpiactual[$i])
		->setCellValue('N'.$rw,$kpiunit[$i])
		->setCellValue('O'.$rw,$kpiachiev[$i])
		->setCellValue('P'.$rw,$kpiscore[$i]);
	}
	
	//COMPETENCY
	$rw=37;
	for ($j=1;$j<=$countcomp;$j++){
		$rw++;
		$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('C'.$rw,$kpiindicatorc[$j])
		->setCellValue('K'.$rw,$kpitargetc[$j])
		->setCellValue('L'.$rw,$kpiweightc[$j])
		->setCellValue('M'.$rw,$kpiactualc[$j])
		->setCellValue('N'.$rw,$kpiunitc[$j])
		->setCellValue('O'.$rw,$kpiachievc[$j])
		->setCellValue('P'.$rw,$kpiscorec[$j]);
	}
	
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('B57',$dev1) //DEVELOP LEFT	
	->setCellValue('J57',$dev2) //DEVELOP RIGHT	
	->setCellValue('B65',$comen1) //COMMENT LEFT	
	->setCellValue('J65',$comen2) //COMMENT RIGHT
	->setCellValue('B69',"Date: ".$dtcomen1) //DATE COMMENT LEFT	
	->setCellValue('J69',"Date: ".$dtcomen2) //DATE COMMENT RIGHT
	
	->setCellValue('B69',$signempid) //approval LEFT	
	->setCellValue('B69',"Date: ".$dtsignempid) //datre approval LEFT	
	->setCellValue('J69',$signspv) //approval MID
	->setCellValue('B69',"Date: ".$dtsignspv) //date approval MID	
	->setCellValue('B69',$signnextspv) //approval RIGHT	
	->setCellValue('J69',"Date: ".$dtsignnextspv); //date approval RIGHT
	
	$filename='Appraisal_format.xls'; //just some random filename
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'.$filename.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
	$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
	 
	
?>
