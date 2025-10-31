<?php	
	include "function_file/function_getsys.php";
	require "function_file/function_CekAccess.php";
	include "function_file/function_setsearch.php";
	
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	
	
	
	//buat dapetin company
	$companyids	=	getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	clearCOOKIES();

	$valuemenu	=	"tbapr_complista.php";
	$fndmenu	=	intval(@array_search($valuemenu,$arrmenu));
	$module		=	"Appraisal";
	$menu		=	"Employee Performance Assessment";
	
	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];
	
	$sql="ALTER TABLE `tbaprcompa` ADD `approve1` varchar(1)";
	$hasil=sql_query($sql);
	$sql="ALTER TABLE `tbaprcompa` ADD `acc1` varchar(50)";
	$hasil=sql_query($sql);
	$sql="ALTER TABLE `tbaprcompa` ADD `date_acc1` date";
	$hasil=sql_query($sql);
	$sql="ALTER TABLE `tbaprcompa` ADD `approve2` varchar(1)";
	$hasil=sql_query($sql);
	$sql="ALTER TABLE `tbaprcompa` ADD `acc2` varchar(50)";
	$hasil=sql_query($sql);
	$sql="ALTER TABLE `tbaprcompa` ADD `date_acc2` date";
	$hasil=sql_query($sql);
	$sql="UPDATE `tbaprcompa` set `approve1`='c',`approve2`='c' WHERE `year`<'2018'";
	$hasil=sql_query($sql);
	
	if($_POST['export']){
		// header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistinsurancea_excel_import.php");
		// exit;
		header("location:".$uri."?menu=importapraeemp.php");
	}
	
	if($_POST['import']){
		import();
	}
		 
	if($arrmenuread[$fndmenu]!="c"){
		echo "
			<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
				You don't have access this page..<br />Please contact your administrator, if you want to access this page..
			</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbapr_complista.php");
		exit;
	}	
	
	if(intval($_GET["page"])>0){
		$page	=	intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page	=	(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		
		$order	=	strtolower($_GET["order"]);
		
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort	=	(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort	=	"asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
		
	}else{
		
		$order		=	getMyCookies("order");
		$sort		=	getMyCookies("sort");

		if ($fstatus=="") {
			if(empty(getMyCookies("fstatus"))){			
				setMyCookies("fstatus", $fstatus);
			}ELSE{
				$fstatus=getMyCookies("fstatus");
				setMyCookies("fstatus", $fstatus);
			}
		}
	}
	
	if($_GET["action"]=="add"){
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbapr_compa.php'</script>";
	
	}elseif($_GET["action"]=="edit"){
		
		setMyCookies("empidcookies", $_GET["empid"]);
		setMyCookies("apridcookies", $_GET["keyid"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbapr_compa.php'</script>";
	
	}else if($_POST["go"]){
		
		$tfind	=	$_POST["tfind"];
		// echo "116 =>".$tfind."<br/>";
		$yeari = $_POST['yeari'];
		$iMonth = $_POST['iMonth'];
		$divisionid = $_POST['divisionid'];
		$deptid = $_POST['deptid'];
		
		$order	=	"";
		$sort	=	"";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);

	}else if($_GET["action"]=="approved" || $_GET["action"] == "rejected"){ 
	
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
			$action=$_GET["action"];
			if($action == "approved"){
				$sts="c";
			} else {
				$sts=" ";
			}
			
			$authorized2=0;
			//cek dulu autorisasi approval dengan login
			$qr="SELECT * FROM `tbslyapprova`";
			$myqr=sql_query($qr);			
			while($r=sql_fetch_array($myqr)){
				$app1=$r['approve'];
				if (strtolower($keico_username)==strtolower($app1)) {
					$authorized2=1;
					$levela=$r["level"];
					$typea=$r["type"];
				}
			}		

		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["idcomp".$i];
				if($_POST["chk".$i] == "on"){	
					$sql = sql_query("select * from `tbaprcompa` where `idcomp` = '$id'");
					$ada = sql_fetch_array($sql);
					$empid = $ada['empid'];
					
					$acc1=$ada["acc1"];
					$acc2=$ada["acc2"];
					
					$diapproved1=0;
					$diapproved2=0;
					
					if ((strtolower($keico_username)==strtolower($acc1)) || ($acc1<>'')) {
						$diapproved1=1;
					}
					if ((strtolower($keico_username)==strtolower($acc2)) || ($acc2<>'')){
						$diapproved2=1;
					}
					
					if ($authorized2==1){
						if ($levela==1) {
							$str1="UPDATE `tbaprcompa` set `approve1`='$sts',`acc1`='$keico_username',
							date_acc1='".date('Y-m-d')."' WHERE `empid`='$empid' and idcomp='$id'";
							$diapproved1=1;
							
							//echo $str1."<br>";//exit;
							$hasil=sql_query($str1);
						/*	
						}elseif (($levela==1) && (($acc1<>"") || (strtolower($keico_username)<>strtolower($acc1)))){
								$diapproved1=0;
								echo "<script type='text/javascript'>alert('Failed .. Different Approval Level 1 user data !..'); </script>";				
						*/
						}
						
						if ($levela==2){
							$str2="UPDATE `tbaprcompa` set `approve2`='$sts',`acc2`='$keico_username',
							date_acc2='".date('Y-m-d')."' WHERE `empid`='$empid' and idcomp='$id'";
							$diapproved2=1;
							
							//echo $str2."<br>";//exit;
							$hasil=sql_query($str2);
						/*	
						}elseif (($levela==2) && (($acc2<>"") || (strtolower($keico_username)<>strtolower($acc2)))){
								$diapproved2=0;
								echo "<script type='text/javascript'>alert('Failed .. Different Approval Level 2 user data !..'); </script>";				
						*/
						}
						
						if ((strtolower($typea)==strtolower('Priority')) && ($acc1=='') && ($acc2=='')){
							$str1="UPDATE `tbaprcompa` set `approve1`='$sts',`acc1`='$keico_username',
							date_acc1='".date('Y-m-d')."',`approve2`='$sts',`acc2`='$keico_username',
							date_acc2='".date('Y-m-d')."' WHERE `empid`='$empid' and idcomp='$id'";
							$diapproved2=1;
							$diapproved2=1;
							
							//echo $str1."<br>";//exit;
							$hasil=sql_query($str1);
						}
						
						//echo "stop ".$diapproved1." ".$diapproved2."<br>";//exit;

						if ($hasil){ 														
							$yes++;						
							Log_User($module, $menu, $keico_username, "Approve", $id);	
						}else{
							$no++;
						}
					}else{
						echo "<script type='text/javascript'>alert('You dont have access to Approve data..'); </script>";
					}					
				}
			}
			if ($yes >=1){
				$page=1;
				echo "<script type='text/javascript'>alert('Approve $yes records success..'); </script>";
			}
		}else{
			echo "<script type='text/javascript'>alert('You dont have access to Approve data..'); </script>";			
		}

		if(empty(getMyCookies("divisionid"))){			
			$divisionid=$_POST["divisionid"];
			setMyCookies("divisionid", $divisionid);
		}ELSE{
			$divisionid=getMyCookies("divisionid");
		}
		
		if(empty(getMyCookies("deptid"))){			
			$deptid=$_POST["deptid"];
			setMyCookies("deptid", $deptid);
		}ELSE{
			$deptid=getMyCookies("deptid");
		}

		if(empty(getMyCookies("yeari"))){			
			$yeari=$_POST["yeari"];
			setMyCookies("yeari", $yeari);
		}ELSE{
			$yeari=getMyCookies("yeari");
		}
		
		if(empty(getMyCookies("iMonth"))){
			$iMonth=$_POST["iMonth"];
			setMyCookies("iMonth", $datetl);
		}else{
			$iMonth=getMyCookies("iMonth");
		}			
		
	}
	
	if($_POST['Delete']){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}

		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){	
				// if($_POST["chk".$i] == "on"){	
				
					$id=$txtContent[$i];
					// $empid=$_POST["empid".$i];
					// $app1=$_POST["approve1".$i];
					// $app1=($app1=="Accept")?"c":"";
					// $app2=$_POST["approve2".$i];
					// $app2=($app2=="Accept")?"c":"";
					
					if (($app1=="c") ||($app2=="c")){
						$authorized2=0;
					}else{
						$authorized2=1;	
					}//
					
					if ($authorized2==1){
						$hasil=sql_query("DELETE FROM `tbaprcompa` WHERE `idcomp`='$id'");
						
						if ($hasil){ 
							$yes++;						
							Log_User($module, $menu, $keico_username, "Delete", $id);	
						}else{
							$no++;
						}
					}else{
						$no++;
						//$msg="&nbsp;&nbsp;&nbsp;&nbsp;You don't have access to delete data..";	
						echo "<script type='text/javascript'>alert('You dont have access to delete data..'); </script>";
					}

				// }
			}
			$yesnotif=$yes-1;
			$page=1;
			//$msg.="<br/>&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			echo "<script type='text/javascript'>alert('Delete $yesnotif records success...Delete $no records fail..'); </script>";
		}else{
			//$msg="You don't have access to delete data..";	
			echo "<script type='text/javascript'>alert('You dont have access to delete data..'); </script>";
		}

		if(empty(getMyCookies("divisionid"))){			
			$divisionid=$_POST["divisionid"];
			setMyCookies("divisionid", $divisionid);
		}ELSE{
			$divisionid=getMyCookies("divisionid");
		}
		
		if(empty(getMyCookies("deptid"))){			
			$deptid=$_POST["deptid"];
			setMyCookies("deptid", $deptid);
		}ELSE{
			$deptid=getMyCookies("deptid");
		}//

		if(empty(getMyCookies("yeari"))){			
			$yeari=$_POST["yeari"];
			setMyCookies("yeari", $yeari);
		}ELSE{
			$yeari=getMyCookies("yeari");
		}
		
		if(empty(getMyCookies("iMonth"))){
			$iMonth=$_POST["iMonth"];
			setMyCookies("iMonth", $iMonth);
		}else{
			$iMonth=getMyCookies("iMonth");
		}			
		
	}else{
		$tfind="";
		$page=(intval($page) == 0)?1:$page;
		$yeari = $_POST['yeari'];
		$iMonth = $_POST['iMonth'];
	}
	
	if ($_GET["action"] == "change"){
		$yeari = $_POST['yeari'];
		setMyCookies("selectfor",$yeari);
		$iMonth = $_POST['iMonth'];		
		setMyCookies("selectfor",$iMonth);
		
		$fstatus=$_POST['fstatus'];
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];
		$deptid = $_POST['deptid'];
		// echo "a";
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("divisionid", $divisionid);
		setMyCookies("deptid", $deptid);

	} else{
		// echo "371 <br/>";
		$tfind=$_POST['tfind'];
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
		
		if(empty(getMyCookies("yeari"))){			
			//$yeari=date("Y");
			$yeari = $_POST['yeari'];
			setMyCookies("yeari", $yeari);
		}ELSE{
			//$yeari=getMyCookies("yeari");
			$yeari = $_POST['yeari'];
			clearMyCookies("yeari");
		}
		
		if(empty(getMyCookies("iMonth"))){			
			$iMonth = $_POST['iMonth'];
			setMyCookies("iMonth", $iMonth);
		}ELSE{
			$iMonth=$_POST['iMonth']; 	
			clearMyCookies("iMonth");
		}

		$fstatus=$_POST['fstatus'];
		$deptid = $_POST['deptid'];
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];
		
	}

	$ArrComp=Cek_Access_Comp($keico_username);
	$arrdiv=Cek_Access_Div($keico_username);
	
	$arrdept=Cek_Access_Dept($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	//if(empty(getMyCookies("yeari"))){$yeari=date("Y");}
	
	function clearCOOKIES(){
		
		clearMyCookies("empidcookies");
		clearMyCookies("apridcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		clearMyCookies("fstatus");
		
	}
	
	function import(){
		
		
		if(!isset($_FILES['files']['tmp_name'])){
			$_FILES['files']['tmp_name']="";
		}
		if(!isset($_FILES['files']['type'])){
			$_FILES['files']['type']="";
		}
		
		$path			=	$_FILES['files']['tmp_name'];
		$type			=	$_FILES['files']['type'];
		$date			=	date("Y-m-d");
		$user			=	str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company		=	getMyCookies("companyselect_" . $user);
		$keico_username	=	trim(getMyCookies('keico_username'));
		$now			=	date("Y-m-d");
		$yes			=	0;
		$no				=	0;
		
		if (($path<>"") || $type=="application/vnd.ms-excel"){
			// echo "420 <br/>";
		// exit;
			$objPHPExcel 		= PHPExcel_IOFactory::load($path);
			$objWorksheet	 	= $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns 			= ord($highestColumn) - 64;
			$outofrange			=	"";
			
			for ($i=2; $i<=$highestRow; $i++){
				// echo "451";
				$value	=	array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell 	= $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}

				$query		=	"";
				$hal="Import Data Apraisal";		
				
				for ($j=0;$j<=5;$j++){
					switch ($j) {
						case 0:	//empid
							$EMPID				=	$value[$j];
							$S_emps	=	"SELECT * FROM `tbempinfa` WHERE `empid`='$EMPID'";
							$Q_emps	=	sql_query($S_emps);
							$D_emps	=	sql_fetch_array($Q_emps,1);
							if($D_emps['empid']==""){
								$S_emps	=	"SELECT * FROM `tbempinfa` WHERE `NIK`='$EMPID'";
								$Q_emps	=	sql_query($S_emps);
								$D_emps	=	sql_fetch_array($Q_emps,1);
								$EMPID	=	$D_emps['empid'];
							}
							break;									
						case 4://name
							$MONTH_ARR=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
							$MONTH=$MONTH_ARR[$value[$j]]; 
							break;
						case 5://score
							$YEAR=$value[$j]; 
							break;//
						case 6://score
							$SCORE=$value[$j]; 
							break;//
						/*case 5://training_need
							$TRAINING_NEED=$value[$j]; 
							break;*/
						default: 
							break;									
					}
				}//
				
				// echo "484 =>".$EMPID."<br/>";
				// echo "485 =>".$MONTH."<br/>";
				// echo "486 =>".$YEAR."<br/>";
				// echo "487 =>".$TRAINING_NEED."<br/>";
				
				if($EMPID<>"" && $MONTH<>"" && $YEAR<>""){
					
					$idComp			=	date("YmdHi") + $i;
					$created_date	=	date("Y-m-d");
					$created_user	=	getMyCookies("keico_username");
					$mod_date		=	date("Y-m-d");
					$mod_user		=	getMyCookies("keico_username");
					
					$S_apt			=	"SELECT (Min(`low_value`)) as `low_value`, (Max(`high_value`)) as `high_value` FROM `tbaprparamconca` WHERE `dtyear`='$YEAR'";
					$Q_apt			=	sql_query($S_apt);
					$D_apt			=	sql_fetch_array($Q_apt,1);
					
					if($SCORE>=$D_apt['low_value'] && $SCORE<=$D_apt['high_value']){
						$S_apr			=	"SELECT * FROM `tbaprcompa` WHERE `empid`='$EMPID' AND `month`='$MONTH' AND `year`='$YEAR'";
						$Q_apr			=	sql_query($S_apr);
						$C_apr			=	sql_fetch_array($Q_apr,1);
					
						if($C_apr){
								$query="UPDATE `tbaprcompa` SET `score`='$SCORE', `mod_date`='$mod_date', `mod_user`='$mod_user'";
							$query.=" WHERE `empid`='$EMPID' AND `month`='$MONTH' AND `year`='$YEAR'";
							
							$hasil 		= 	@sql_query($query); 
							
						}else{
							$query="INSERT INTO `tbaprcompa`(`idcomp`, `empid`, `month`, `year`, `training_need`, `created_date`,`created_user`, `mod_date`, `mod_user`,  ";
							$query.="`score`) VALUES ('$idComp', ";
							$query.="'$EMPID', '$MONTH', '$YEAR', '$TRAINING_NEED', '$created_date', '$created_user', '$mod_date', '$mod_user', '$SCORE') ";
							//echo $query;exit;
							$hasil = @sql_query($query);
						}
						if ($hasil){
							$yes++;
						}else{
							$no++;
						}
					}else{
						$no++;
						$outofrange++;
					}
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				if($outofrange<>""){
					echo "Out of range : ".$outofrange."<br/>";
				}
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbapr_complista.php'>Click Me</a> if you want go to page ''Import '' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import

	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Competency Performance List</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<script language="javascript">
			$(document).ready( function () {
				$('#myTable').DataTable({
					"bSort" : false,
					initComplete: function () {
						this.api().columns().every(function () {
							var column = this;
							var select = $('<select><option value="">'+$(column.header()).html()+'</option></select>')
								.appendTo( $(column.header()).empty() )
								.on( 'change', function () {
									var val = $.fn.dataTable.util.escapeRegex(
										$(this).val()
									);
			 
									column
										.search( val ? '^'+val+'$' : '', true, false )
										.draw();
								});
							
							
							column.data().unique().each( function ( d, j ) {
								select.append( '<option value="'+d+'">'+d+'</option>' )
							});
						});
					}
				});
			});
			
			function inptotext(varCount) {
				
				var T = document.getElementById(varCount).value;
				// var T = document.getElementById("active_p(3)").value;
				var Chk = document.getElementById(varCount).checked;
				// alert(Chk);
				var OldText = $('#txtContent').val().trim();
				var CHK2 = OldText + "," + T
				// alert(T);
				// exit;
				if (Chk == true) {
					document.getElementById("txtContent").value = CHK2;
				} else {
					var rep = OldText.replace("," + T, "");
					document.getElementById("txtContent").value = rep;
				}
			}
				
			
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
			
			function inptotext(varCount) {
				// alert(varCount);
				var T = document.getElementById(varCount).value;
				var Chk = document.getElementById(varCount).checked;
				// alert(Chk);
				var OldText = $('#txtContent').val().trim();
				var CHK2 = OldText + "," + T

				if (Chk == true) {
					document.getElementById("txtContent").value = CHK2;
				} else {
					var rep = OldText.replace("," + T, "");
					document.getElementById("txtContent").value = rep;
				}
			}

		function checkAll(varObj, varCount) {
			// alert(varObj + "ssss" + varCount);
				for (i = 1; i <= varCount; i++) {
					if (document.getElementById(varObj + "(" + i + ")")) {
						var box = document.getElementById(varObj + "(" + i + ")").checked;
						

						if (box == false) {
							// alert(box);
							document.getElementById(varObj + "(" + i + ")").checked = true;
							var chk = document.getElementById("empid_up" + i).value;
							var OldText = $('#txtContent').val().trim();
							var CHK2 = OldText + "," + chk;
							$('#txtContent').val(CHK2);
							// $('#'+varObj+"("+i+")").trigger('click');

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
				
				/*
				for (i = 1; i <= varCount; i++) {

					var box = document.getElementById(varObj + "(" + i + ")").checked;
					// alert(box);
					if (box == true) {
						// alert(box);
						$('#txtContent').val('');
						document.getElementById(varObj + "(" + i + ")").checked = false;
						// if(varObj != "active") checkAuto(i); else parentClick(i);
					}
				}
				*/
			}	
		</script>
	</head>
	<body>
		<p class="title_top_content">Competency Performance List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbapr_complista.php&page=1" enctype="multipart/form-data">
			<?php if ($arrmenuwrt[$fndmenu]=="c"){ ?>
				<div class="quest">
					<!--Status :
					<select name="fstatus" id="fstatus" onChange="myFRM.submit();">
					<?php
						$arrStatus=array(1=>"All", "Pending", "Approval", "Rejected");
						for ($i=1; $i <= count($arrStatus); $i++){
							$ya=(strtolower($arrStatus[$i]) == strtolower($fstatus))?" selected": "";
							echo "<option value='" . $arrStatus[$i] . "'{$ya}>" . $arrStatus[$i] . "</option>";
						}
					?>
					</select> &nbsp;-->
					Month :
					<select name="iMonth" id="iMonth" onChange="myFRM.submit();">
					<option></option>
					<?php
						$MONTH=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
						for ($i=1; $i <= count($MONTH); $i++){
							$ya=(strtolower($MONTH[$i]) == strtolower($iMonth))?" selected": "";
							echo " month ".$MONTH[$i]." - ".$iMonth."<br/>";
							echo "<option value='" . $MONTH[$i] . "'{$ya}>" . $MONTH[$i] . "</option>";
						}
					?>
					</select> &nbsp;
					Year :
					<select name="yeari" id="yeari" onChange="myFRM.submit();">
					<option></option>
					<?php
						for($a=2019;$a<=date("Y")+2;$a++){ 
							$YEAR	=	$a;
							
							if($YEAR==$yeari){
								$selected	=	"selected='selected'";
							}else{
								$selected	=	"";
							}
							$ya=(strtolower($YEAR) == strtolower($yeari))?" selected": "";
							echo "<option value='" . $YEAR . "'{$ya}>" . $YEAR . "</option>";
						}
					?>
					</select> &nbsp;

					Division :
					<select name="divisionid" id="divisionid" onChange="myFRM.submit();">
						<option value="">*</option>
						<?php
						$sqlquery="SELECT * FROM `tbtdivisiona`";
						//echo "d2: ".$sqlquery."<br/>";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,1)){
							$key=$data['divisionid'] . ',' . $data['divisionname'];
							$find=array_search($data['divisionname'], $arrdiv);
							if($find){
								$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";
								echo "<option value='$key'{$ya}>$key</option>";
							}
						}
						?>
					</select>
					&nbsp;
					Department :
					<select name="deptid" id="deptid" onChange="myFRM.submit();">
						<option value="">*</option>
						<?php
						$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' ORDER BY `deptid`";
						//echo "dp2: ".$sqlquery."<br/>";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,1)){
							$key=$data['deptid'] . ',' . $data['deptname'];
							$find=array_search($data['deptname'], $arrdept);
							if($find){
								$ya=(strtolower($key) == strtolower($deptid))? " selected": "";
								echo "<option value='$key'{$ya}>$key</option>";
							}
						}
						?>
					</select>
				</div>
				
			<?php } ?>
			
			
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="50" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>APR ID</strong>
									</th>
									<th width="50" align="center" style="<?php echo $border1;?>">
										<strong>DATE PERIODE</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>EMPID</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>NAME</strong>
									</th>
									<th width="150" align="center" style="<?php echo $border1;?>">
										<strong>SCORE</strong>
									</th>
								</tr>
							</thead>
							<tbody>
								<?php
									if ($deptid=="" && $divisionid<>""){
										if(strtolower($keico_username) !='everyone'){
											$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
											if ($divisionid=="") {
												$divisionid=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
											}
											$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
										}
									
										$search=searchData3($empid, $companyids, $divisionid, $deptid, "");
										$search=" AND (`tbempinfa`.`divisionid`='$divisionid')";
										// echo "637 ".$search."<br/>";
									}elseif ($deptid==""){
										
										$search="";
									}else{
										$search=" AND (`tbempinfa`.`deptid`='$deptid')";
									}
									// echo "767 =>".$iMonth."<br/>";
									$FROM="`tbaprcompa` INNER JOIN `tbempinfa` on `tbaprcompa`.`empid`=`tbempinfa`.`empid`";		
									$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
									// echo "650=>".$yeari."<br/>";
									$WHERE	=	"WHERE (`tbaprcompa`.`month` like '%$tfind%' OR `tbaprcompa`.`year` LIKE '%$tfind%' OR `tbempinfa`.`firstname` LIKE '%$tfind%' OR `tbempinfa`.`midname` LIKE '%$tfind%' OR `tbempinfa`.`lastname` LIKE '%$tfind%' OR `tbaprcompa`.`score` LIKE '%$tfind%')";
									if(!empty($yeari))$WHERE.=" AND `tbaprcompa`.`year`='$yeari'";
									if(!empty($iMonth))$WHERE.=" AND `tbaprcompa`.`month`='$iMonth'";
								
									if (strtolower($fstatus)== "approval"){		
										if(!empty($fstatus))$WHERE.=" AND ";
										$WHERE.=" (`tbaprcompa`.`approve1`='c' OR `tbaprcompa`.`approve2`='c') ";
									}else if (strtolower($fstatus)== "pending"){
										if ($WHERE<>""){
											if(!empty($fstatus))$WHERE.=" AND ";
										}
										$WHERE.=" (`tbaprcompa`.`approve1`='' OR `tbaprcompa`.`approve1` IS NULL) OR (`tbaprcompa`.`approve2`='' OR `tbaprcompa`.`approve2` IS NULL)";
									}else if (strtolower($fstatus)== "rejected"){
										if(!empty($fstatus))$WHERE.=" AND ";
										$WHERE.=" (`tbaprcompa`.`approve1`='u' OR `tbaprcompa`.`approve2`='u') ";
									}

								// if($disable_payroll==1){

									// echo " WHERE ".$WHERE;"<br/>";
									$WHERE.=$search;
									// ECHO $WHERE;
									if(!empty($order)){ 
										$sortlist=" ".$order." ".$sort;
									}else{
										$sortlist=" `tbaprcompa`.`year` DESC,`tbaprcompa`.`month` DESC,`tbempinfa`.`deptid` ASC,`tbempinfa`.`firstname` ASC ";
									}
									$query="SELECT `tbaprcompa`.`idcomp`, `tbaprcompa`.`month`,`tbaprcompa`.`year`,";
									$query.="`tbaprcompa`.`empid`,".$SQLNAME."  As `fullname`,";
									$query.="`tbaprcompa`.`score`";
									
									$query.=" FROM ".$FROM.$WHERE;
		
								// }else{
									
									// $query="SELECT `tbaprcompa`.`idcomp`,CONCAT(`tbaprcompa`.`month`, ' ' , `tbaprcompa`.`year`),`tbaprcompa`.`empid`,  CONCAT(`tbempinfa`.`firstname`, ' ' , `tbempinfa`.`midname`), `tbaprcompa`.`score`, `tbaprcompa`.`training_need` FROM `tbaprcompa` INNER JOIN `tbempinfa` ON `tbaprcompa`.`empid`=`tbempinfa`.`empid`".$WHERE;
								// }
								
								// echo $query;"<br/>";
								/*$order="firstname";
								$listview	=	new listview();
								$listview->query($query);
								$listview->keylist(array("empid"=>"empid","keyid"=>"idcomp","app1"=>"approve1", "app1"=>"approve1", "app2"=>"approve2"));
								$listview->hiddenlist("0,0,0,0,0,0");
							
								$listview->sortlist($order . " " . $sort);
								$listview->captionlist("Aprid, Date Periode, Empid, Name, Score");
								$listview->actionlist(true,true,true);
								
								$listview->print_list();*/
								$Q=sql_query($query);
								$i=0;
											
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
									$i++;
							?>
									<tr  id="tr_<?php echo $i;?>">
										<td>
											<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['idcomp'];?>"/>
											<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['idcomp'];?>" style="display:none;"/>
											
											
											<a href="?menu=tbapr_complista.php&action=edit&keyid=<?php echo $D['idcomp'];?>&empid=<?php echo $D['empid'];?>">
												<img src="image/edit.gif" width="20">
											</a>
										</td>
										<td width="50" align="center" style="<?php echo $border4;?>">
											<?php echo $D['idcomp'];?>
										</td>
										<td width="50" align="center" style="<?php echo $border4;?>">
											<?php echo $D['month']." ".$D['year'];//?>
										</td>
										<td width="50" align="center" style="<?php echo $border4;?>">
											<?php
												echo $D['empid'];//
											?>
										</td>
										<td width="50" align="center" style="<?php echo $border4;?>">
											<?php
												echo $D['fullname']
											?>
										</td>
										<td width="50" align="center" style="<?php echo $border4;?>">
											<?php
												echo $D['score']
											?>
										</td>
									</tr>
								<?php	
								}
								?>
							</tbody>
							<textarea id="txtContent" name="txtContent" style="display:none">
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
						<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.open('<?php echo $uri; ?>?menu=tbapr_complista.php&&action=add','_blank')" >	
					</td>
					<td>
						<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbapr_complista.php'" class="button_delete">			
					</td>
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
				</tr>
			</table>
						
		
			<table width="91%" border="0" cellospacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Leave From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<input type="submit" name="export" id="export" class="button_other" value="Download Template"/>
						<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
					</td>
					</tr>
			</table>
	</form>
	</body>
</html>
<?php
//LAST EDITED 2016 JUNE 20
//BY Shiroi Qiliq
//Custom SGL
?>