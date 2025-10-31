<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	
	getSystem();
	
	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
<?php
	$toprocess=$_POST["toprocess"];
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==2){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}
	
	if($_POST["download1"]){
		echo "37 =>".$_POST['toprocess']."<br/>";
		
		if($_POST['toprocess']==1){
			$myfile="common/bin/Example Format Master Car Allowance.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}
		
		if($_POST['toprocess']==2){
			$myfile="common/bin/Example Format Master Communication Allowance.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}
		
		if($_POST['toprocess']==3){
			$myfile="common/bin/Example Format Master Transport Allowance.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}
		
		if($_POST['toprocess']==4){
			echo "masuk sini";
			$myfile="common/bin/A.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}exit;
	}else if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		$yes=0;
		$no=0;
		$onlyinsert= $_POST['check_in'];
		if (isset($_POST["check_in"])) {
			$onlyinsert = "1";	
		}else {
			$onlyinsert = "0";
		}		
		//echo "insert : ".$onlyinsert;exit;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			$n=0;
			$arr=array();
			$arr1=array();
			$arr2=array();
			$arr3=array();
			$arr4=array();
			$arr5=array();
			$arr6=array();
			$arr7=array();
			$arr8=array();
			$arr9=array();
			$arr10=array();
			$arr11=array();
			$arr12=array();
			$arr13=array();
			$arr14=array();
			$arr15=array();
			
			//companylist
			$query="select * from `tbtcompanya`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr1["id"][$n]=strtolower($r["companyid"]);
				$arr1["name"][$n]=strtolower($r["companyname"]);
				$arr1["full"][$n]=$r["companyid"] . "," . $r["companyname"];
				$arr1["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
			}// End Company List
			
			// Division List
			$query="select * from `tbtdivisiona`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr2["id"][$n]=strtolower($r["divisionid"]);
				$arr2["name"][$n]=strtolower($r["divisionname"]);
				$arr2["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
				$arr2["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);	
			}// End Division List
			
			// Dept List
			$query="select * from `tbtdepta`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr3["id"][$n]=strtolower($r["deptid"]);
				$arr3["name"][$n]=strtolower($r["deptname"]);
				$arr3["full"][$n]=$r["deptid"] . "," . $r["deptname"];
				$arr3["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
			}// End Department List				
			
			// position list
			$query="select * from `tbtpositiona`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr4["id"][$n]=strtolower($r["positionid"]);
				$arr4["name"][$n]=strtolower($r["descr"]);
				$arr4["full"][$n]=$r["positionid"] . "," . $r["descr"];
				$arr4["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
			}// End Position List
			
			// Title List
			$query="select * from `tbttitlea`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr5["id"][$n]=strtolower($r["titleid"]);
				$arr5["name"][$n]=strtolower($r["titlename"]);
				$arr5["full"][$n]=$r["titleid"] . "," . $r["titlename"];
				$arr5["str"][$n]=strtolower($r["titleid"] . "," . $r["titlename"]);
			}// End Title List
			
			// Employee Status List
			$stids=array(1=>"1","2","3","4","5");
			$stnames=array(1=>"Contract","Permanent","Not Active", "Probation", "Expatriate");				
			for ($i=1;$i<=5;$i++){
				$arr6["id"][$i]=strtolower($stids[$i]);
				$arr6["name"][$i]=strtolower($stnames[$i]);
				$arr6["full"][$i]=$stids[$i] . "," . $stnames[$i];
				$arr6["str"][$i]=strtolower($stids[$i] . "," . $stnames[$i]);
			}// End Employee Status List
			
			// Employee Category List
			$catids=array(1=>"1","2","3","4");
			$catnames=array(1=>"Monthly","Daily","Honorer","Expatriat");					
			for ($i=1;$i<=4;$i++){
				$arr7["id"][$i]=strtolower($catids[$i]);
				$arr7["name"][$i]=strtolower($catnames[$i]);
				$arr7["full"][$i]=$catids[$i] . "," . $catnames[$i];
				$arr7["str"][$i]=strtolower($catids[$i] . "," . $catnames[$i]);
			}// End Employee Category List
			
			$relid=array(1 => "1", "2", "3", "4", "5");//religion list
			$relnm=array(1 => "Islam", "Christian", "Catholic", "Hindu", "Buddha");
			for($i=1;$i<=5;$i++){
				$arr8["id"][$i]=strtolower($relid[$i]);
				$arr8["name"][$i]=strtolower($relnm[$i]);
				$arr8["full"][$i]=$relid[$i] . "," . $relnm[$i];
				$arr8["str"][$i]=strtolower($relid[$i] . "," . $relnm[$i]);
			}
			
			$genid=array(1 => "1", "2");//Genre List
			$gennm=array(1 => "Male", "Female");
			for($i=1;$i<=2;$i++){
				$arr9["id"][$i]=strtolower($genid[$i]);
				$arr9["name"][$i]=strtolower($gennm[$i]);
				$arr9["full"][$i]=$genid[$i] . "," . $gennm[$i];
				$arr9["str"][$i]=strtolower($genid[$i] . "," . $gennm[$i]);
			}
			
			$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
			$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
			for($i=1;$i<=10;$i++){
				$arr10["id"][$i]=strtolower($eduid[$i]);
				$arr10["name"][$i]=strtolower($eduname[$i]);
				$arr10["full"][$i]=$eduid[$i] . "," . $eduname[$i];
				$arr10["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
			}
			
			$otid=array(1 => "1", "2", "3");//Overtime List
			$otnm=array(1 => "No", "SPL", "Auto");
			for($i=1;$i<=3;$i++){
				$arr11["id"][$i]=strtolower($otid[$i]);
				$arr11["name"][$i]=strtolower($otnm[$i]);
				$arr11["full"][$i]=$otid[$i] . "," . $otnm[$i];
				$arr11["str"][$i]=strtolower($otid[$i] . "," . $otnm[$i]);
			}

			//currencylist
			$query="select * from `tbtcurrencya`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr12["id"][$n]=strtolower($r["currid"]);
				$arr12["name"][$n]=strtolower($r["currname"]);
				$arr12["full"][$n]=$r["currid"] . "," . $r["currname"];
				$arr12["str"][$n]=strtolower($r["currid"] . "," . $r["currname"]);
			}// End currencylist
				
			//Banklist
			$query="select * from `tbtbanka`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr13["id"][$n]=strtolower($r["bankid"]);
				$arr13["name"][$n]=strtolower($r["bankname"]);
				$arr13["full"][$n]=$r["bankid"] . "," . $r["bankname"];
				$arr13["str"][$n]=strtolower($r["bankid"] . "," . $r["bankname"]);
			}// End Banklist
				
			//tax List
			$taxid=array(1 => "1", "2", "3", "4", "5", "6", "7", "8");
			$taxnm=array(1 => "K0", "K1", "K2", "K3", "TK0","TK1", "TK2", "TK3");
			for($i=1;$i<=8;$i++){
				$arr14["id"][$i]=strtolower($taxid[$i]);
				$arr14["name"][$i]=strtolower($taxnm[$i]);
				$arr14["full"][$i]=$taxid[$i] . "," . $taxnm[$i];
				$arr14["str"][$i]=strtolower($taxid[$i] . "," . $taxnm[$i]);
			}

			//tax methode 
			$tax2id=array(1 => "1", "2", "3");
			$tax2nm=array(1 => "gross", "Gross Up", "Nett");
			for($i=1;$i<=3;$i++){
				$arr15["id"][$i]=strtolower($tax2id[$i]);
				$arr15["name"][$i]=strtolower($tax2nm[$i]);
				$arr15["full"][$i]=$tax2id[$i] . "," . $tax2nm[$i];
				$arr15["str"][$i]=strtolower($tax2id[$i] . "," . $tax2nm[$i]);
			}
			
			$reliid=array(1 => "1", "2", "3", "4", "5");//religi List
			$reliname=array(1 => "Islam", "Kristen", "Khatolik", "Hindu", "Budha");
			for($i=1;$i<=5;$i++){
				$arr["id"][$i]=strtolower($reliid[$i]);
				$arr["name"][$i]=strtolower($reliname[$i]);
				$arr["full"][$i]=$reliid[$i] . "," . $reliname[$i];
				$arr["str"][$i]=strtolower($reliid[$i] . "," . $reliname[$i]);
			}

					// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
					
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="1"){//Car Allowance
					$query="";
					$hal="Car Allowance Employee";				
					$maxdata=readMax();
						
					for ($j=0;$j<=8;$j++){
						switch ($j) {
							case 1: //nik
								$carName=trim($value[$j]);
								break;
							case 2://
								$dateStart=trim($value[$j]);
								break;
							case 3:
								$dateEnd=trim($value[$j]);
								break;
							case 4:
								$amount=trim($value[$j]);
								break;
							case 5:
								$descr=trim($value[$j]);
								break;
							default: 
								break;									
						}
					}
					
					$S="SELECT * FROM `tbpaycaralwa` WHERE `carname`='$carName'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					
					if($D){
						$S="UPDATE `tbpaycaralwa` SET `datefr`='$dateStart', `datetl`='$dateEnd', `ammount`='$amount', `descr`='$descr' WHERE `carname`='$carName'";
					}else{
						$S="INSERT INTO `tbpaycaralwa` (`carname`, `datefr`, `datetl`, `ammount`, `descr`) VALUES ('$carName','$dateStart','$dateEnd','$amount', '$descr')";
						$Q=sql_query($S);
					}
					
					if($Q){
						$yes++;
					}
				}
				
				if ($toprocess=="2"){ //Communication Allowance
					$query="";
					$hal="Import Data Master Employee Salary";				
					
					for ($j=0;$j<=6;$j++){
						switch ($j) {
							case 1: //nik
								$comname=trim($value[$j]);
								break;
							case 2:	//tahun
								$dateStart=formatDate($value[$j]);
								break;
							case 3: //Grade Salary
								$dateEnd=formatDate($value[$j]);
								break;
							case 4:
								$comAmount=trim($value[$j]);
								break;
							default: 
								break;									
						}
					}
					
					$S="SELECT * FROM `tbpaycomalwa` WHERE `comname`='$comname'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					
					if($D){
						$S="UPDATE `tbpaycomalwa` SET `datefr`='$dateStart', `datetl`='$dateEnd', `ammount`='$comAmount'";
					}else{
						$S="INSERT INTO `tbpaycomalwa` (`comname`, `datefr`, `datetl`, `ammount`) VALUES ('$comname','$dateStart','$dateEnd','$comAmount')";
					}
					
					$Q=sql_query($S);
					
					if($Q){
						$yes++;
					}
				}
				
				if ($toprocess=="3"){ //Transport Allowance
					$query="";
					$hal="Import Data Master Employee Contract";				
					
					for ($j=0;$j<=10;$j++){
						switch ($j) {
							case 1: //nik
								$transName=trim($value[$j]);
								break;
							case 2://in kontrak
								$dateStart=formatDate($value[$j]);
								break;
							case 3:	//out kontrak
								$dateEnd=formatDate($value[$j]);
								break;
							case 4:
								$basedonpresent=trim($value[$j]);
								break;
							case 5:
								$amountBased=trim($value[$j]);
								break;
							case 6:
								$fix=trim($value[$j]);
								break;
							case 7:
								$amountFix=trim($value[$j]);
								break;
							case 8:
								$descr=trim($value[$j]);
								break;
							default: 
								break;									
						}
					}
					
					$S="SELECT * FROM `tbpaytransa` WHERE `transgrp`='$transName'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					
					if($D){ 
						$S="UPDATE `tbpaytransa` SET `datefr`='$dateStart', `datetl`='$dateEnd', `based`='$basedonpresent', `basedamount`='$amountBased', `fixmonth`='$fix', `fixamount`='$amountFix', `descr`='$descr' WHERE `transgrp`='$transgrp'";
					}else{
						$S="INSERT INTO `tbpaytransa` (`transgrp`, `datefr`, `datetl`, `based`, `basedamount`, `fixmonth`, `fixamount`, `descr`) VALUES ('$transName', '$dateStart', '$dateEnd', '$basedonpresent', '$amountBased', '$fix', '$amountFix', '$descr')";
					}
					
					$Q=sql_query($S);
					
					if($Q){
						$yes++;
					}
				}
				
				if ($toprocess=="4"){ //Attendance Project
					
					$query="";
					$hal="Import Data Attendance Project";				
					
					for ($j=0;$j<=10;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://Month
								$month=trim($value[$j]);
								break;
							case 3:	//out kontrak
								$year=trim($value[$j]);
								break;
							case 4:
								$type=trim($value[$j]);
								break;
							case 5:
								$presentCount=trim($value[$j]);
								break;
							case 6:
								$descr=trim($value[$j]);
								break;
							default: 
								break;									
						}
					}
					
					$S="SELECT * FROM `tbpayprojecta` WHERE `empid`='$empid' AND `month`='$month' AND `year`='$year'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					
					if($D){ 
						$S="UPDATE `tbpayprojecta` SET `type`='$type', `presentCount`='$presentCount', `descr`='$descr' WHERE `empid`='$empid' AND `month`='$month' AND `year`='$year'";
					}else{
						$S="INSERT INTO `tbpayprojecta` (`empid`, `presentcount`, `month`, `descr`, `year`, `type`) VALUES ('$empid', '$presentCount', '$month', '$descr', '$year', '$type')";
					}
					
					// echo $S."<br/>";
					$Q=sql_query($S);
					
					if($Q){
						$yes++;
					}
				}
				
			}//end for
			$prc=1; 
		}
	}
	
	function save() {
		global $keico_username;global $now;global $empid;global $namefamily;global $yes;					
		global $datepicker;global $status;global $status;global $fndmenu;global $isi;
		
		$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
		$q=sql_query($s);
		$r=sql_fetch_array($q,MYSQLI_ASSOC);
		if($r){
			$sql="select * from tbemppersinfa where `empid`='$empid'";
			$quary=sql_query($sql);
			$rw=sql_fetch_array($quary,MYSQLI_ASSOC);
			if($rw){ $sex=$rw['genderid'];}
			
			if ($isi==1) {
				switch ($sex) {
					case "1,Male": $status="Wife";break;
					default: $status="Husband";break;
				}
			} else { $status="Children"; }
										
			$query1="select * from `tbempfamilya` where `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status2'";
			$sql=@sql_query($query1);
			$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
			if(!$r){						 
				$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `born`,`updated`,`username`, `tgl_input`) VALUES ('$empid', '$namefamily', '$status', '$datepicker', '$now','$keico_username', '$now')";
				
				//echo $query."<br/>";exit;
				$hasil = @sql_query($query);
			}else{
				$query="UPDATE `tbempfamilya` SET `updated`='$now', `username`='$keico_username', `empid` = '$empid', `name_family`='$namefamily', `status_family`='$status', `born`='$datepicker', `tgl_input`='$now' WHERE `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status' ";
				
				//echo $query."<br/>";exit;
				$hasil = @sql_query($query); 
			}

			// jika proses insert data sukses, maka counter $sukses bertambah
			// jika gagal, maka counter $gagal yang bertambah 
			if ($hasil){
				$yes++;
			}//hasil
			
		}//jika di employee ada
	} //save

	function findArray($value, $arr=""){
		$str=strtolower($value);
		if(is_array($arr)) {
            $find = array_search($str, $arr["id"]);
            if ($find > 0) {
                if ($find > 0) $str = $arr["full"][$find];
            } else {
                $find = array_search($str, $arr["name"]);
                if ($find > 0) {
                    if ($find > 0) $str = $arr["full"][$find];
                } else {
                    $find = array_search($str, $arr["str"]);
                    if ($find > 0) $str = $arr["full"][$find]; else $str = $value;
                }
            }
        }
		
		return $str;
	}
	
	function UPDATE_TAX_STATUS($empid,$taxstatus,$datetaxstatus){
		global $keico_username;
		
		if(strtolower($taxstatus)=="k0"){
			$taxstatus="1,K0";
		}
		if(strtolower($taxstatus)=="s0"){
			$taxstatus="2,S0";
		}
		if(strtolower($taxstatus)=="k1"){
			$taxstatus="3,K1";
		}
		if(strtolower($taxstatus)=="k2"){
			$taxstatus="4,K2";
		}
		if(strtolower($taxstatus)=="tk0"){
			$taxstatus="5,TK0";
		}
		if(strtolower($taxstatus)=="tk1"){
			$taxstatus="6,TK1";
		}
		if(strtolower($taxstatus)=="tk2"){
			$taxstatus="7,TK2";
		}
		if(strtolower($taxstatus)=="tk3"){
			$taxstatus="8,TK3";
		}
		if(strtolower($taxstatus)=="k3"){
			$taxstatus="9,K3";
		}
		$S="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$empid' AND `datet`='$datetaxstatus'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		$now=date("Y-m-d");
		if($D){
			sql_query("UPDATE `tbemptaxstatusa` SET `maritalcid`='$taxstatus' WHERE `empid`='$empid' AND `datet`='$datetaxstatus'");
		}else{
			sql_query("INSERT INTO `tbemptaxstatusa` (`empid`, `maritalcid`, `datet`, `updated`, `username`) VALUES ('$empid', '$taxstatus', '$datetaxstatus', '$now', '$keico_username')");
		}
	
	}
	
	function formatDate($value){
		if($value<>"" && $value<>"0000-00-00" & $value<>"0"){
			$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
			return $value;
		}
	}

	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="100" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input style="width:550px" type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										// $arr=array(1 => "Employee Master","Employee Salary","Log Contract", "Log Family", "Log Alowance", "Log TaxSts", "Log Training","Employee Shift","Transport Allowance","Employee Religion","Employee Education","Employee Hp","Employee leave Public3", "Employee Payroll Component", "Employee Schedule");
										$arr=array(1 => "Car Allowance","Communication Allowance","Transport Allowance","Attendance Project");
										
										for ($i=1; $i <= count($arr); $i++){//
											$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
											echo "<option value=\"$i\" $ya> $arr[$i]</option>";
										}//
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td> </td>
							<td> <input type="checkbox" name="check_in" value="Check In"  /> Insert Only (for employee) </td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input type="submit" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
		</body>
		<!--END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>
