<?php
	error_reporting(E_ALL);
	ini_set('display_errors', 1);
	include "function_file/function_CekAccess.php";
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";

	getSystem();

	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	$hal="Master Employee";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	clearMyCookies("code");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET['action']="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if(isset($_POST['Export'])){
		$txtContent=$_POST['txtContent'];
		//echo "94 ".$txtContent."<br>";exit;
		if(!file_exists("empid_export_alldata_".$keico_username.".txt")){
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbemplista_excel.php','_blank')</script>";
	}
		
	if($_GET["action"]=="add"){	
		$query="SELECT * FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
		$query_sql="SELECT * FROM [tbempinfa] WHERE LEFT([empstsid], 1) <> '3'";		
		$mysql=sql_query($query, $query_sql);
		$num=sql_num_rows($mysql);
				
		if(($num + 1) > $maxdata):
			echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";
		else:	
			clearCOOKIES();
			
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
		endif;
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
	
	}else if(isset($_POST["Delete"])){
		
		//clearCOOKIES();
		
		if ($fndmenu>0){
			if($fnmd=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		//echo "129 ".$authorized."<br/>";exit;
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval(@$_POST["num"]); $i++){
				
				
				if(isset($_POST["chk".$i])){				
				}else{
					$_POST["chk".$i]="";
				}
				
				if($_POST["chk".$i] == "on"){
					$id=$_POST["empid".$i];
					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					//echo "145 ".$query."<br/>";exit;
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					$hasil=sql_query("delete from `tbempinfa` where `empid`='$id'");
					
					if ($hasil){ 
						$yes++;
						
						save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$id);
						$hasil=sql_query("delete from `tbemppersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Master Employee AND Master Personal", $id);	
						}
						
						@unlink($r["imagedir"]);
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}/*else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}*/
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	if(isset($_POST["import"])){
		
		import();
	}
	
	function import(){
		//datda diambil dari export data
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;
		$tahun=array();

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

		$query="select * from `tbtdivisiona`"; // Division List
		$sql=@sql_query($query);				
		while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
			$n++;
			$arr["id"][$n]=strtolower($r["divisionid"]);
			$arr["name"][$n]=strtolower($r["divisionname"]);
			$arr["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
			$arr["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);	
		}		
		$query="select * from `tbtdepta`"; // Dept List
		$sql=@sql_query($query);				
		while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
			$n++;
			$arr1["id"][$n]=strtolower($r["deptid"]);
			$arr1["name"][$n]=strtolower($r["deptname"]);
			$arr1["full"][$n]=$r["deptid"] . "," . $r["deptname"];
			$arr1["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
		}								
		$query="select * from `tbtpositiona`"; // position list
		$sql=@sql_query($query);					
		while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
			$n++;
			$arr2["id"][$n]=strtolower($r["positionid"]);
			$arr2["name"][$n]=strtolower($r["descr"]);
			$arr2["full"][$n]=$r["positionid"] . "," . $r["descr"];
			$arr2["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
		}			
		$catids=array(1=>"1","2","3"); // Employee Category List
		$catnames=array(1=>"Staff","Operator","Harian Lepas");//,"Honorer","Expatriat");					
		for ($i=1;$i<=3;$i++){
			$arr3["id"][$i]=strtolower($catids[$i]);
			$arr3["name"][$i]=strtolower($catnames[$i]);
			$arr3["full"][$i]=$catids[$i] . "," . $catnames[$i];
			$arr3["str"][$i]=strtolower($catids[$i] . "," . $catnames[$i]);
		}			
		$stids=array(1=>"1","2","3"); // Employee Status List
		$stnames=array(1=>"Contract","Permanent","Harian Lepas");//,"PHL","Not Active", "Probation", "Expatriate");				
		for ($i=1;$i<=4;$i++){
			$arr4["id"][$i]=strtolower($stids[$i]);
			$arr4["name"][$i]=strtolower($stnames[$i]);
			$arr4["full"][$i]=$stids[$i] . "," . $stnames[$i];
			$arr4["str"][$i]=strtolower($stids[$i] . "," . $stnames[$i]);
		}
		$genid=array(1 => "1", "2");//Genre List
		$gennm=array(1 => "Male", "Female");
		for($i=1;$i<=2;$i++){
			$arr5["id"][$i]=strtolower($genid[$i]);
			$arr5["name"][$i]=strtolower($gennm[$i]);
			$arr5["full"][$i]=$genid[$i] . "," . $gennm[$i];
			$arr5["str"][$i]=strtolower($genid[$i] . "," . $gennm[$i]);
		}
		$maritalid=array(1 => "1", "2");//marital List
		$maritalnm=array(1 => "Single", "Married");
		for($i=1;$i<=2;$i++){
			$arr6["id"][$i]=strtolower($maritalid[$i]);
			$arr6["name"][$i]=strtolower($maritalnm[$i]);
			$arr6["full"][$i]=$maritalid[$i] . "," . $maritalnm[$i];
			$arr6["str"][$i]=strtolower($maritalid[$i] . "," . $maritalnm[$i]);
		}
		$reliid=array(1 => "1", "2", "3", "4", "5");//religi List
		$reliname=array(1 => "Islam", "Kristen", "Katolik", "Hindu", "Budha");
		for($i=1;$i<=5;$i++){
			$arr7["id"][$i]=strtolower($reliid[$i]);
			$arr7["name"][$i]=strtolower($reliname[$i]);
			$arr7["full"][$i]=$reliid[$i] . "," . $reliname[$i];
			$arr7["str"][$i]=strtolower($reliid[$i] . "," . $reliname[$i]);
		}
		$taxid=array(1 => "1", "2", "3", "4", "5", "6", "7", "8");
		$taxnm=array(1 => "K0", "K1", "K2", "K3", "TK0","TK1", "TK2", "TK3");
		for($i=1;$i<=8;$i++){
			$arr8["id"][$i]=strtolower($taxid[$i]);
			$arr8["name"][$i]=strtolower($taxnm[$i]);
			$arr8["full"][$i]=$taxid[$i] . "," . $taxnm[$i];
			$arr8["str"][$i]=strtolower($taxid[$i] . "," . $taxnm[$i]);
		}
			
		if (!empty($path) || $type=="application/vnd.ms-excel"){

			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();				 
				}
				$hal="Import Data Leave History";		
				//echo "322 ".$i."<br/>";
				for ($j=0;$j<=30;$j++){
					switch ($j) {
						//0 no,1 userid,2 nik,3 fullname,4 division,5 departement,6 position,7 category, 
						//8 status,9 active,10 join date,11 active date,12 gender,13 mariage,14 child,
						//15 birthdt,16 birthplace,17 religion,18 addressper,19 ktp, 20, npwp, 21 tax,
						//22 bpjstk,23 bpjskes,24 mk,25 age,26 addrescur,27 hp,28 email,29 jshk,30 asuransi,
						//31 foto.
						case 1:	
							$empid=trim($value[$j]);	//empid=userid	
							break;		
						case 2:
							$nik=trim($value[$j]);							
							break;
						case 3:
							list($fistnm,$midnm,$lastnm)=explode(" ",trim($value[$j]));
							break;
						case 4:
							$divisi=findArray(strtolower(trim($value[$j])), $arr);
							break;
						case 5:
							$dept=findArray(strtolower(trim($value[$j])), $arr1);break;
						case 6:
							$posisi=findArray(strtolower(trim($value[$j])), $arr2);break;
						case 7:
							$ktg=findArray(strtolower(trim($value[$j])), $arr3);break;							
						case 8:
							$stsemp=findArray(strtolower(trim($value[$j])), $arr4);break;
						case 9:
							$aktif=trim($value[$j]);break;
						case 10:
							$joindt=formatDate($value[$j]);
							break;
						case 11:
							$aktifdt=formatDate($value[$j]);
							break;
						case 12:
							$sex=findArray(strtolower(trim($value[$j])), $arr5);break;
						case 13:
							$marital=findArray(strtolower(trim($value[$j])), $arr6);break;
						case 14:
							$child=trim($value[$j]);break;
						case 15:
							$birthdt=formatDate($value[$j]);
							break;
						case 16:
							$birthplc=trim($value[$j]);break;
						case 17:
							$religix=str_replace('h','',strtolower(trim($value[$j])));
							$religix=findArray($religix, $arr7);break;
						case 18:
							$fixaddrs=trim($value[$j]);break;
						case 19:
							$ktp=trim($value[$j]);break;
						case 20:
							$npwp=trim($value[$j]);break;
						case 21:
							$tax=findArray(strtolower(trim($value[$j])), $arr8);break;
						case 22:
							$bpjstk=trim($value[$j]);break;
						case 23:
							$bpjsks=trim($value[$j]);break;
						case 26:
							$curraddrs=trim($value[$j]);break;
						case 27:
							$hp=trim($value[$j]);break;
						case 28:
							$email=trim($value[$j]);break;
						case 29:
							$jshk=trim($value[$j]);break;
						case 30:
							$asuransi=trim($value[$j]);break;
						default: 
							break;									
					}
				}//end for
				//echo "406 ".$empid."<br/>";
				if($empid<>""){							
					$now=date("Y-m-d");	
					//update data master
					$str="SELECT * FROM tbempinfa WHERE empid='$empid'";
					$sq=sql_query($str);
					$r=sql_fetch_array($sq,MYSQLI_ASSOC);
					if($r){
						$qry="UPDATE `tbempinfa` SET `nik`='$nik',`firstname`='$fistnm',`midname`='$midnm',
						`lastname`='$lastnm',`divisionid`='$divisi',`deptid`='$dept',`positionid`='$posisi',
						`empcatid`='$ktg',`empstsid`='$stsemp',`empactive`='$aktif',`pointofdate`='$joindt',
						`hiredate`='$aktifdt',`maritalcid`='$tax',`taxid`='$npwp',`jamsostek`='$bpjstk',
						`bpjs`='$bpjsks',`email`='$email',`JSHK`='$jshk',`Asuransi`='$asuransi',`updated`='$now',";
						$qry.="`username`='$keico_username' WHERE empid='$empid'";
						
						//echo "421 ".$qry."<br/>";//exit;
						$hasil=sql_query($qry);
					
					}
					
					$query="select * from `tbemppersinfa` where `empid`='$empid'";
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
					if($r){
						$s="UPDATE `tbemppersinfa` SET `numofchild`='$child',`genderid`='$sex',`maritalid`='$marital',
						`birthday`='$birthdt',`hometown`='$birthplc',`relid`='$religix',`address1`='$fixaddrs',
						`citizenid`='$ktp',`address2`='$curraddrs',`homehp`='$hp',`personalemail`='$email', ";
						$s.="`updated`='$now',`username`='$keico_username' WHERE `empid`='$empid'";
						//echo "439 ".$s."<br/>";//exit;
						sql_query($s);	
					}
					//echo "443 ".$empid." ".$tax."<br/>";
					if($tax<>""){
						$sdate=date('Y').'-01-01';
						$query2="select * from `tbemptaxstatusa` where `empid`='$empid' and `datet`='$sdate'";
						$sql2=@sql_query($query2);
						$r2=@sql_fetch_array($sql2,MYSQLI_ASSOC);
						if($r2){
							$s2="UPDATE `tbemptaxstatusa` SET `maritalcid`='$tax',`username`='$keico_username',`updated`='$now' ";
							$s2.=" WHERE `empid`='$empid' and `datet`='$sdate'";
							//echo "451 ".$s2."<br/>";//exit;
							sql_query($s2);	
						}else{
							$s2="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) ";
							$s2.=" VALUES('$empid','$tax','$sdate','$now','$keico_username')";	
							//echo "457 ".$s2."<br/>";//exit;
							sql_query($s2);										
						}					
					}
										
					if ($hasil){
						$yes++;
					}else{
						$no++;
					}	
					
				} //jika empid tidak kosong 
			} 
		}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbemplista.php'>Click Me</a> if you want go to page ''Import Employee '' again.. <br/>";
				echo $msgErr."<br/>";
			}

	} //end func import
	
	function formatDate($value){
		if($value<>"" && $value<>"0000-00-00" & $value<>"0"){
			$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
			return $value;
		}
	}
	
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
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee ->Employee Data</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<style type="text/css">
			img{border:0;}
			.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
		</style>
		<script language="javascript">
			$(document).ready( function () {					
					
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
						
				$('#myTable').DataTable({
					"processing":true,
					"serverSide":true,
					"ajax":{
						"url": "app/employee/data.php?menu=employeedata&&username=<?php echo $keico_username;?>"
					},
					"pageLength": 15,
					"order": [[0, "asc"]],
					"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
					"oSearch": {
						"bSmart": false, 
						"bRegex": true,
						"sSearch": ""                
					}
				});
			} );
				
			function changeBG(varID, eventMouse){
				if (eventMouse == 1){
					window.document.getElementById(varID).style.background="#F5F5F5";
				}else{
					window.document.getElementById(varID).style.background="#FFFFFF";	
				}
			}

			function clickIMG(linkdirect){
				window.location=linkdirect;
			}

			function checkAll(varObj, varCount) {

				for (i = 1; i <= varCount; i++) {
					if (document.getElementById(varObj + "(" + i + ")")) {
						var box = document.getElementById(varObj + "(" + i + ")").checked;
						if (box == false) {
							document.getElementById(varObj + "(" + i + ")").checked = true;
							var chk = document.getElementById("empid_up" + i).value;
							var OldText = $('#txtContent').val().trim();
							var CHK2 = OldText + "," + chk;
							$('#txtContent').val(CHK2);
						}
					}
					var ty = 1;
				}

			}

			function uncheckAll(varObj, varCount) {
				var myclassname="ckbox";
				var count = $('.' + myclassname).length;
				$('#txtContent').val('');
				$('.' + myclassname).attr('checked', false);
			}
				
			function inptotext(varCount) {
				var T = document.getElementById(varCount).value;
				var Chk = document.getElementById(varCount).checked;
				var OldText = $('#txtContent').val().trim();
				var CHK2 = OldText + "," + T

				if (Chk == true) {
					document.getElementById("txtContent").value = CHK2;
				} else {
					var rep = OldText.replace("," + T, "");
					document.getElementById("txtContent").value = rep;
				}
			}
		</script>
	</head>

	<body>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data List</div>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&page=1" enctype="multipart/form-data">
			<table width="1200" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>USER ID</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>NIK</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>Full name</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>division</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>department</strong>
									</th>
									<th width="100" align="center" style="<?php echo $border2;?>">
										<strong>position</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>Category</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>status</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>active</strong>
									</th>
									<th width="80" align="center" style="<?php echo $border1;?>">
										<strong>Join Date</strong>
									</th>
									<th width="80" align="center" style="<?php echo $border1;?>">
										<strong>Active Date</strong>
									</th>
									<th width="80" align="center" style="<?php echo $border1;?>">
										<strong>Foto</strong>
									</th>
								</tr>
							</thead>
							
							
							<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
							<textarea id="txtContent" name="txtContent">
							</textarea>
							<input type="hidden" name="num" value="<?php echo $i;?>"/>
							<input type="hidden" name="count" value="<?php echo $i;?>"/>
						</table>
					</td>
				</tr>
			</table>
			<table>
			<tr>
				<td>
					<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>
				</td>
				<td>
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
				</td>
				<td></td>
				<td>
					<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				</td>
				<td>
					<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='employee.php?menu=tbemplista.php&&action=add'">	
				</td>
				<td>
					<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbemplista.php'" class="button_delete">
				</td>
				<td></td>
				<td>
					<input type="submit" name="Export" style="float:left;" id="Export" value="Export to Excel" class="button_other">	
				</td>
				<td></td>
				<td></td>
				<td valign="center">
					<input type="submit" name="import" id="import" class="button_add" value="Import to HRIS" />
					<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
				</td>
				<td valign="left">
					<input style="width:550px" type="file" name="files" id="files" >
				</td>					
			</tr>
		</table>
		<?php
		if(!isset($msg)){
			$msg="";
		}
	
		if($msg != ""){
		?>
		<style>
			.close{
				position: absolute; 
				top: 18px; 
				left: 95%; 
				border-radius: 50%; 
				-moz-border-radius: 50%; 
				-webkit-border-radius: 50%; 
				-khtml-border-radius: 50%; 
				border: 1px solid #e3e3e3;
				padding: 2px 7px 3px; 
				font-size: 16px; 
				font-family: arial; 
				background: #e5e5e5; 
				color: #fff;	
			}

			.close:hover{
				background: #c3c3c3; 
				color: #fff;	
				cursor: pointer;
			}

			.boxErr{
				resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
			}

			.boxMark{
				display: block; 
				opacity: 0.75; 
				height: 100%; 
				width: 100%; 
				position: absolute; 
				top: 0; 
				left: 0; 
				background: #fff;
			}

			.boxDialog{
				display: block; 
				height: 350px; 
				width: 700px; 
				position: absolute; 
				top: 50px; 
				left: 20%; 
				background: #fff; 
				border: 2px double #e3e3e3; 
				box-shadow: 7px 7px 4px #888888;
				-moz-box-shadow: 7px 7px 4px #888888;
				-webkit-box-shadow: 7px 7px 4px #888888;
				-khtml-box-shadow: 7px 7px 4px #888888;
				border-radius: 10px; 
				-moz-border-radius: 10px; 
				-webkit-border-radius: 10px; 
				-khtml-border-radius: 10px; 
				padding: 5px 20px;
			}
		</style>
		<div class="boxMark"></div>
		<div class="boxDialog">
			<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
			<div class="boxErr"><?php 
			if(isset($msgErr)){	
			}else{
				$msgErr="";
			}
			
			echo $msgErr; ?></div>
			<div class="close" style="">x</div>
		</div>
		<script>
			$(document).ready(function(e) {
				$(".close, .boxMark").click(function(){
					closeMeDialog();
				});
			});

			function closeMeDialog(){
				$(".boxMark").fadeOut("slow");
				$(".boxDialog").fadeOut("slow");
			}
		</script>
	<?php
		}
	?>
</form>
</body>
</html>
