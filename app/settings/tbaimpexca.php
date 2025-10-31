
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaimpexca.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Import Excell";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Attendance -> Import Data Excell</title>
		<?php echo $grabber; ?>
	</head>
<?php
	
	$toprocess=$_POST["criteria"];
	
	if ($_POST["process"]){		
		if (empty($toprocess) || $toprocess==1){
			$ya1="selected"; $ya2=""; $ya3="";
			$ya4="";$ya5="";
		}else if($toprocess==2){
			$ya1=""; $ya2="selected"; $ya3="";
			$ya4=""; $ya5=""; $ya5="";
		}else if($toprocess==3){
			$ya1=""; $ya2=""; $ya3="selected";
			$ya4=""; $ya5=""; $ya6="";
		}else if($toprocess==4){
			$ya1=""; $ya2=""; $ya3="";
			$ya4="selected"; $ya5=""; $ya6="";
		}else if($toprocess==5){
			$ya1=""; $ya2=""; $ya3="";
			$ya4=""; $ya5="selected"; $ya6="";
		}else if($toprocess==6){
			$ya1=""; $ya2=""; $ya3="";
			$ya4="";$ya5="";$ya6="selected";
		}
	}
	
	if($_POST["download"]){// Download Example Format
		$criteria=$_POST['criteria'];

		switch ($criteria){
			case "1":
				header("location:common/bin/Example Shift Schedule.xls");//Format Shift Schedule 
				break;
			case "2" :
				header("Location:common/bin/Leave Permit Example.xls");//Format Leave Permit
				break;
			case "3":
				header("location:common/bin/Example Format Import Overtime Letter.xls");//Format Overtime Permit
				// header("location:common/bin/Late Permit Example.xls");//Format Late Permit
				break;
			case "4":
				header("location:common/bin/Early Out Permit Example.xls");//Format Early Out Permit
				break;
			case "5":
				header("location:common/bin/Holiday Permit Example.xls");//Format Holiday Pemit
				break;
			case "5":
				echo "<script>alert('Nothing template for Raw Data');</script>";
				break;
		}
	}elseif($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
	
		$yes=0;
		$no=0;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		$FILES=explode(".", $path);
		$EXTENSION=strtolower($FILES[count($FILES)]);
	
		if (!empty($path) && $type=="application/vnd.ms-excel" && $toprocess < 6){
			$arr=array();
			$n=0;
			
			if($toprocess == 4){
				// leave List
				$query="select * from `tbtleavea`";
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
					$n++;
					$arr["id"][$n]=strtolower($r["leaveid"]);
					$arr["name"][$n]=strtolower($r["leavename"]);
					$arr["full"][$n]=$r["leaveid"] . "," . $r["leavename"];
					$arr["str"][$n]=strtolower($r["leaveid"] . "," . $r["leavename"]);	
				}// End leave List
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
			$importschedule=0;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="1"){// Process Shift Scedule===================================
					$query="";
					$hal="Import Data Shift Schedule";
					
					
					
					if(!empty($value[0])){
						$datet=formatDate($value[1]);
						
						$query="select * from `tbashfscha` where `groupid`='".trim($value[0])."' AND `datet`= '".$datet."' ";
						// echo "scedule ".$query."<br>";
						// exit;
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						
						if(!$r){						
							$query="INSERT INTO `tbashfscha` (`groupid`, `datet`, `d_01`, `d_02`, ";// setelah data dibaca, sisipkan ke dalam tabel	
							$query.="`d_03`, `d_04`, `d_05`, `d_06`, `d_07`, `d_08`,`d_09`, `d_10`, `d_11`,`d_12`, ";
							$query.="`d_13`, `d_14`, `d_15`,`d_16`, `d_17`, `d_18`, `d_19`, `d_20`, `d_21`, `d_22`, ";
							$query.="`d_23`, `d_24`, `d_25`, `d_26`, `d_27`, `d_28`, `d_29`, `d_30`, `d_31`, ";
							$query.="`updateid`, `username`, `flagcopy`, `monthflag`, `countshift`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=32;$j++){
							if ($ket==0){//Input groupid
								if($j==1){
									$value[$j]=formatDate($value[$j]);
								}else{
									if($j<>0){
										$value[$j].="/}";
									}
								}
								$query.="'".$value[$j]."', ";
							}
						}
						
						
						if ($ket==0){
							$monthFlag=date("Y-m-d");
							$query.="'$now', '$keico_username', '0', '$monthFlag', '')";
						}elseif($ket==1){
							$query="update `tbashfscha` set `groupid`='".$value[0]."', ";
							$query.="`datet`='".formatDate($value[1])."',";
							$query.="`updateid`='$now',";
							
							for($a=1;$a<=31;$a++){
								$field=ceil($a);
							$query.="`d_".sprintf("%02d",$a)."`='".$value[$a + 1]."/}',";
							}
							$query.=" `username`='$keico_username' WHERE `groupid`='".$value[0]."' AND `datet`= '".$datet."' ";
						}
						// echo "scedule ".$query."<br>";exit;
						$hasil = @sql_query($query);
						// echo $query;
						// exit;
						if($hasil){
							$importschedule++;
						}
					}
				}elseif($toprocess=="2"){//Proses Import Data Early Out Permit=============================================================
					//Proses Import Leave Permit==================================================================
					$query="";
					$hal="Import Data Leave Permit";
					
					if(!empty($value[0])){
						$query="select * from `tbaleavea` where `tbaleavea`.`empid`='".trim($value[0])."' AND `tbaleavea`.`datet`='".formatdate($value[1])."'";
						// echo $query."<br/>";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						
						if(!$r){						
							$query="INSERT INTO `tbaleavea` (`noletter`, `empid`, `datet`, `during`, `descr`, `leaveid`";// setelah data dibaca, sisipkan ke dalam tabel	
							$query.=", `updateid`, `username`, `tgl_input`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=7;$j++){
							if($j==0){
								// $value[$j]=formatDate($value[$j]);
								$value[$j]=trim($value[$j]);
							}
							
							if($j==1){
								$value[$j]=formatdate($value[$j]);//Datet
							}
							
							if($j==2){
								$value[$j]=trim($value[$j]);//During
							}
							
							if($j==3){
								$value[$j]=trim($value[$j]);//Description
							}
							
							if($j==4){
								$value[$j]=trim($value[$j]);//leaveid
								
								$S_leave="SELECT * FROM `tbtleavea` WHERE `leavename` LIKE '%".$value[$j]."%'";
								// echo "rr =>".$S_leave."<br/>";
								$Q_leave=sql_query($S_leave);
								$D_leave=sql_fetch_array($Q_leave,MYSQLI_ASSOC);
								$leaveid=$D_leave['leaveid'].",".$D_leave['leavename'];
							}
						}
						$noletter=date("YmdHis").$value[0].$i;
						
						if ($ket==0){
							$query.="'$noletter', '".$value[0]."', '".$value[1]."', '".$value[2]."', '".$value[3]."', '".$leaveid."','$now', '$keico_username', '$now')";
						}elseif ($ket==1){
							$now=date("Y-m-d");
							$query="update `tbaleavea` set ";
							$query.="`during`='".$value[2]."',";
							$query.="`descr`='".$value[3]."',";
							$query.="`leaveid`='".$leaveid."',";
							$query.="`updateid`='".$now."',";
							$query.="`username`='".$keico_username."'";
							$query.=" WHERE  `tbaleavea`.`empid`='".trim($value[0])."' AND `tbaleavea`.`datet`='".$value[1]."'";
						}
						// echo $query."<br/>";
						$hasil = @sql_query($query);
					}
				}elseif($toprocess=="3"){//Proses Import Data Late Permit====================================================================
					$query="";
					$hal="Import Data Overtime Permit";
					
					if(!empty($value[0])){
						$query="select * from `tbaovertimea` where `empid`='".trim($value[0])."' AND `startdate`='".formatdate($value[2])."'";
						// echo $query;
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						$noletter=date("YmdHis").$value[0].$i;
						if(!$r){						
							$query="INSERT INTO `tbaovertimea` (`noletter`, `empid`, `startdate`, `hour_in`, `hour_out`, `cutbreak` ,`descr`, 
								 `updated`, `username`) VALUES ('".$noletter."',";// setelah data dibaca, sisipkan ke dalam tabel	
							
							$ket=0;
						}else{
							$ket=1;
						}
						// $value[0]=date("YmdHis").$value[0].$i;
						for ($j=0;$j<=6;$j++){
							
							if($j==2){
								$value[$j]=formatDate($value[$j]);
							}
							if($j<>1){
								if ($ket==0){//Input tbempinfa Name
									$query.="'".$value[$j]."', ";
								}
							}							
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}elseif ($ket==1){
							$now=date("Y-m-d");
							$query="update `tbalatepermita` set, ";
							$query.="`during`='".$value[3]."',";
							$query.="`descr`='".$value[4]."',";
							$query.="`updated`='".$now."',";
							$query.="`username`='".$keico_username."'";
							$query.=" WHERE `empid`='".$value[0]."' AND `startdate`='".$value[2]."'";
						}
						// echo "295 =>".$query."<br/>";
						$hasil = @sql_query($query);
					}
				}elseif($toprocess=="4"){
					$query="";
					$hal="Import Data Early Out Permit";
					
					if(!empty($value[0])){
						$query="select * from `tbaoutpermita` where `tbaoutpermita`.`noletter`='".trim($value[0])."'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						
						if(!$r){						
							$query="INSERT INTO `tbaoutpermita` (`noletter`, `empid`, `datet`, `during`, `descr`, ";// setelah data dibaca, sisipkan ke dalam tabel	
							$query.="`updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=4;$j++){
							if($j==2){
								$value[$j]=formatDate($value[$j]);
							}
							
							if ($ket==0){//Input tbempinfa Name
								$query.="'".$value[$j]."', ";
							}		
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}elseif ($ket==1){
							$now=date("Y-m-d");
							$query="update `tbaoutpermita` set `noletter`='".$value[0]."', ";
							$query.="`empid`='".$value[1]."',";
							$query.="`datet`='".$value[2]."',";
							$query.="`during`='".$value[3]."',";
							$query.="`descr`='".$value[4]."',";
							$query.="`updated`='".$now."',";
							$query.="`username`='".$keico_username."'";
							$query.=" WHERE `noletter`='".$value[0]."'";
						}
						
						$hasil = @sql_query($query);
					}
				}elseif($toprocess=="5"){//Proses Import Holiday=======================================================
					$query="";
					$hal="Import Data Holiday";
					
					$value[0]=formatDate($value[0]);
							
					if(!empty($value[0])){
						$query="select * from `tbtholidaya` WHERE `descr`='".trim($value[1])."' or `holidaydate`='".$value[0]."'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						
						if(!$r){						
							$query="INSERT INTO `tbtholidaya` (`holidaydate`, `descr`, `calculation` ";// setelah data dibaca, sisipkan ke dalam tabel	
							$query.=", `updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=2;$j++){
							if($j==0){
								$value[$j]=formatDate($value[$j]);
							}
							if ($ket==0){//Input tbempinfa Name
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}elseif ($ket==1){
							$now=date("Y-m-d");
							$query="update `tbtholidaya` set `holidaydate`='".$value[0]."', ";
							$query.="`descr`='".$value[1]."',";
							$query.="`calculation`='".$value[2]."',";
							$query.="`updated`='".$now."',";
							$query.="`username`='".$keico_username."'";
							$query.=" WHERE `descr`='".trim($value[1])."' or `holidaydate`='".$value[0]."'";
						}
						$hasil = @sql_query($query);
					}
				}
			}
		} else if($toprocess == 6 && ($type == "text/plain")){
			
			$nodeid=(strlen($nodeids[1]) < 7)?substr("0000000",0,7 - strlen($nodeids[1])) . $nodeids[1]: $nodeids[1];
			
			$fh=fopen($path, 'r');
			$n=0;
			
			while (!feof($fh)) {
				$lines = explode("\t", fgets($fh));
				if (empty($lines[0])){
					$n--;
					break;
				}else{
					$col0[$n]=$lines[0];
					$col1[$n]=$lines[1];
					$col2[$n]=$lines[2];
					$col3[$n]=$lines[4];
					$col4[$n]=$lines[5];
					$col5[$n]=($lines[6]=="40")?-1:$lines[6];
					$datetime=explode(" ",$lines[8]);
					$col6[$n]=(empty($datetime[0]))?"":$datetime[0];
					$col7[$n]=(empty($datetime[1]))?"00:00":substr($datetime[1],0,5);
				}
				
				$n++;
			}
			fclose($fh);
			
			$errdata="";
			
			for ($i=0;$i<=$n;$i++){
				
				if ($col1[$i]!="-1"){
					$emp1=$col1[$i];
					$emp2="0".$col1[$i];
					$emp3="00".$col1[$i];
					$emp4="000".$col1[$i];
					$query="SELECT * FROM `tbempinfa` WHERE `userid`='$emp1' OR `userid`='$emp2' OR 
							`userid`='$emp3' OR `userid`='$emp4'";

					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if ($r) $empid=$r['empid']; else $empid=$col1[$i];
					
					$col7[$i]=(substr($col7[$i], -1, 1) == ":"? substr($col7[$i], 0, strlen($col7[$i]) - 1): $col7[$i]) . ":00";	
					
					// echo $col6[$i]."<br/>";
					if (isDate($col6[$i]) == false && !isTime($col7[$i]) == false){
						
						
						$errdata.=$col0[$i].", ".$col1[$i].", ".$col2[$n].", ".$col3[$i].", ".$col4[$i].", ".$col5[$i].", ".$col6[$i];
						$errdata.=" ".", ".$col7[$i]."=> Datetime Error \n";
					}else{
						
						$query="select * from `tbarawdata` where `tbarawdata`.empid='$empid' and ";
						$query.="`tbarawdata`.datet='".$col6[$i]."' and `tbarawdata`.time='".$col7[$i]."' and ";
						$query.="`tbarawdata`.fk='".$col5[$i]."' and `tbarawdata`.trans='0' and ";
						$query.="`tbarawdata`.nodeid='$nodeid' and `tbarawdata`.event='E104' and ";
						$query.="`tbarawdata`.mode='".$col4[$i]."' and `tbarawdata`.proc='0'";
						
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
						if (!$r){	
							$query="INSERT INTO `tbarawdata` VALUES ('$empid', '".$col6[$i]."', '".$col7[$i]."', 
									'".$col5[$i]."', '0', '$nodeid', 'E104', '".$col4[$i]."', '0', '".$now."', 
									'" . $keico_username . "', 'c', 'u', '" . $now . "', 'System', 'c', 'System', 
									'" . $now . "', 'c', '', '" . $now . "', '')";
									
							Sql_query($query);
							Log_User("Add", $hal, $empid." | ".$nodeid." | ".$col4[$i]);
						}
					}		
				}
			}
			
			if (!empty($errdata)){
				$filetext="C:/log_".$namafile;
				$fh=fopen($filetext, 'w');
				if($fh==false){
					die("Unabled to create file");
				}else{
					fwrite($fh, $errdata);
				}
				
				fclose($fh);
			}
			
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
		} else if($toprocess == 7 && trim($type) == "text/plain"){
			$fh=fopen($path, 'r');
			$n=0;
			$date=array();
			$time=array();
			while (!feof($fh)) {
				$lines = explode("\t", fgets($fh));
				if (empty($lines[0])){
					$n--;
					break;
				}else{
					$userid[$n]=str_replace(" ", "", $lines[1]);
					$col3[$n]=$lines[3]; // no machine
					$col4[$n]=$lines[4]; // $mode
					$col5[$n]=$lines[5]; 
					$col6[$n]=$lines[6]; // fk
					list($dt, $tm)=explode(" ", $lines[8]);
					list($y, $m, $d)=explode(":", $dt);
					$time[$n]=$tm;
					$date[$n]=$y . "-" . sprintf("%02d", $m) . "-" . sprintf("%02d", $d);
				}
				
				$n++;
			}
			fclose($fh);
			
			$errdata="";
			
			for ($i=0; $i <= $n; $i++){
				if ($col1[$i]!="-1"){
					$emp1=$userid[$i];
					$emp2="0".$userid[$i];
					$emp3="00".$userid[$i];
					$emp4="000".$userid[$i];
					
					$query="SELECT * FROM `tbempinfa` WHERE `userid`='$emp1' OR `userid`='$emp2' OR 
							`userid`='$emp3' OR `userid`='$emp4'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if ($r) $empid=$r['empid']; else $empid=$userid[$i];
					
					$col7[$i]=(substr($col7[$i], -1, 1) == ":"? substr($col7[$i], 0, strlen($col7[$i]) - 1): $col7[$i]) . ":00";	
					if (isDate($date[$i]) == false && !isTime($time[$i]) == false){
						$errdata.=$userid[$i].", ".$date[$i]." ".$time[$n].", ".$col3[$i].", ".$col4[$i].", ".$col5[$i].", ".$col6[$i];
						$errdata.=" => Datetime Error \n";
					}else{
						$query="SELECT * FROM `tbarawdata` WHERE `empid`='$empid' AND `datet`='".$date[$i]."' AND 
								`time`='".$time[$i]."' AND `fk`='".$col6[$i]."' AND `trans`='0' AND `nodeid`='0000001' 
								AND `event`='E104' AND `mode`='".$col4[$i]."' AND `proc`='0'";						
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
						if (!$r){	
							$query="INSERT INTO `tbarawdata` VALUES ('$empid', '".$date[$i]."', '".$time[$i]."', 
									'".$col6[$i]."', '0', '0000001', 'E104', '".$col4[$i]."', '0', '".$now."', 
									'" . $keico_username . "', 'c', 'u', '" . $now . "', 'System', 'c', 'System', 
									'" . $now . "', 'c', '', '" . $now . "', '')";
							sql_query($query);
							Log_User("Add", $hal, $empid." | 0000001 | ".$col4[$i]);
						}
					}		
				}
			}
			
			$namafile="GLOG_import_" . date("Ymd");
			if (!empty($errdata)){
				$filetext="C:/log_".$namafile;
				$fh=fopen($filetext, 'w');
				if($fh==false){
					die("Unabled to create file");
				}else{
					fwrite($fh, $errdata);
				}
				
				fclose($fh);
			}
			
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
		} 
		echo $importschedule." Data File Has Been Process...<b/><br/>";
	}
		
	function findArray($value){
		global $arr;
		
		$str=strtolower($value);
		
		$find=array_search($str, $arr["id"]);
		if($find > 0){
			if($find > 0) $str=$arr["full"][$find];
		} else {
			$find=array_search($str, $arr["name"]);
			if($find > 0){
				if($find > 0) $str=$arr["full"][$find];
			} else {
				$find=array_search($str, $arr["str"]);				
				if($find > 0) $str=$arr["full"][$find]; else $str=$value;
			}
		}
		
		return $str;
	}
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
	function isDate($str){
		// $stamp = strtotime($str);
		// if (!is_numeric($stamp)){return FALSE;}
		list($stampm,$stampd,$stampy)=explode(":",$str);
		  
		$month = date( 'm', $stampm );
		$day   = date( 'd', $stampd );
		$year  = date( 'Y', $stampy );
		 
		if (checkdate($month, $day, $year)){
			return TRUE;
		}else{
			return FALSE;
		} 
	}
	
	function isTime($str){
		$dates=date("Y-m-d")." ".$str;
		if (strtotime($dates) !== FALSE && strtotime($dates) <> -1){
			return TRUE;
		}else{
			return FALSE;
		} 
	}
?>
<body>
	<p class="title_top_content">Import Data From MS. Excel</p>
	<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaimpexca.php" method="post" name="frmRead" enctype="multipart/form-data">
		<div style="border:1px solid #CCC; width:850px; overflow:hidden">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box1">Data Selector</td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
				<tr>
					<td>
						<table width="800" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td width="125" height="30"><strong>Import File</strong></td>
								<td valign="top">
									<input type="file" name="files" id="files" size="40" />
								</td>
							</tr>
							<tr>
								<td height="30"><strong>Import To</strong></td>
								<td>
									<select name="criteria" id="criteria" style="width:150px;">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										$arr=array(1 =>"Shift Schedule", "Leave Permit", "Overtime Permit","Holiday", "Raw Data");
										for ($i=1; $i <= count($arr); $i++){
											$ya=(strtolower($criteria) == strtolower($arr[$i]))?"selected":"";
											echo "<option value=\"$i\" $ya> $arr[$i]</option>";
										}
									?>
									</select>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td height="5"></td>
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
				<input type="submit" name="process" id="process" class="button_add" value="Process" onClick="return validData();" />
				<input type="submit" name="download" id="download" class="button_other" value="Download Format Example"/>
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
</html>
