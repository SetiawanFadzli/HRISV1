<?php
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";

	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	require_once 'PHPWord.php';
	
	ini_set('memory_limit', '-1');
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	$valuemenu="tbequipdonationlist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Request Donation From";
	
	$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$q=sql_query($s);
	$d=sql_fetch_array($q, MYSQLI_ASSOC);
	$acesemp=$d['grpcompaccessa'];
	$acesmen=$d['grpmenuaccessa'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
	$keico_empid=getMyCookies("keico_empid");
	$fstatus=$_GET['ntf'];
	if ($fsatus=="") {
		$fstatus="Pending";
		// echo "36 =>".$fstatus."<br/>";
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		echo "<script language='javascript'>window.location='".$uri."?menu=tbequipdonationemp.php';</script>";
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
			$sort="asc";//
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		
		header("location:".$uri."?menu=tbequipdonationemp.php");
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("emmpidcookies", $_GET["id"]);
		setMyCookies("datetcookies", $_GET["tgl"]);
		setMyCookies("donationtcookies", $_GET["donation"]);
		
		header("location:".$uri."?menu=tbequipdonationemp.php");
		
	}else if ($_GET["action"] == "publish"){
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$id=$_POST["empid".$i];
			$tgl=$_POST["datet".$i];
			$donation=$_POST["donationgrp".$i];


			if($_POST["chk".$i] == "on"){
				$S="SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q, MYSQLI_ASSOC);
				//$donationgrp=$D['donationgrp'];
				
				$query = "UPDATE `tbequipdonationemp` SET `approved`='', `acc`='',
								`date_acc`='' WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
			
				$hasil=sql_query($query);
				$empid=$id;
				$datet=$tgl;
			}
		}
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["empid".$i];
				$tgl=$_POST["datet".$i];
				$donation=$_POST["donationgrp".$i];
				
				if($_POST["chk".$i] == "on"){	
					$approv=0;
					$query="SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					if($r['approved']==""){											
						//baru dihapus						
						$hasil=sql_query("DELETE FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'");
						
						if ($hasil){							
							$yes++;						
							Log_User("Delete", $hal, $id);	
							
							list($year, $month, $day)=explode("-", $tgl);
						}else{
							$no++;
						}
						echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
					}else{
						echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
					}
				}
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
		
	} else if($_POST["import"]){	
		import();
		
	}
	
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}
	
	if ($_GET["action"] == "change"){
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fstatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	
	if($_POST['Delete']){

		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				list($id,$tgl,$donation)=explode("^_^",$txtContent[$i]);
				// $id=$_POST["empid".$i];
				// $tgl=$_POST["datet".$i];
				// $donation=$_POST["donationgrp".$i];
				
				// if($_POST["chk".$i] == "on"){	
					$approv=0;
					$query="SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
										
					if($r['approved']=="" && $r['approved2']==""){
						//baru dihapus						
						$hasil=sql_query("DELETE FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'");
						
						if ($hasil){
							$yes++;						
							Log_User("Delete", $hal, $id);	
							
							list($year, $month, $day)=explode("-", $tgl);
						}else{
							$no++;
						}
						echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
					}else{
						echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
					}
				// }
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}
	
	if($_POST["Reject"]){
        $action="reject";      
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];

		$S="SELECT * FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa`='$acesmen' AND  `modulename` =  'attendance' AND submenu =  'leave permit'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		
		$ACCESS_APPROVAL=$D['approval'];
		$ACCESS_DELETE=$D['delete'];
		
		if($keico_username != "admin"){
			$authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){
				$authorized = 1;

				$username=$keico_username;
			}else{
				$userid=getMyCookies("keico_empid");
				$query="SELECT `firstname`, `midname`, `lastname` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r) $authorized = 1;

				$username=$userid;

				if($authorized == 0){
					$username=$keico_username;

					if ($fndmenu>0){
						if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				}
			}
		} else {
			$authorized = 1;

			$username=$keico_username;
		}

        $fullname=getMyCookies("keico_name");
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
	
            $app="u";
            $napp="c";
			$type_app=$_POST['type_app'];
            $txtContent=explode(",",$_POST["txtContent"]);
			
            for($i=1; $i < count($txtContent);$i++){
				list($id,$tgl,$donation)=explode("^_^",$txtContent[$i]);
				// $id=$_POST["empid".$i];
				// $tgl=$_POST["datet".$i];
				// $donation=$_POST["donationgrp".$i];

                // if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					$mysql = sql_query($query);
					$num = sql_num_rows($mysql);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

					$donationgrp=$r['donationgrp'];
					$descr=$r['descr'];
					$success=false;
					
					if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
						$query = "UPDATE `tbequipdonationemp` SET `approved`='u', `acc`='".$username."',
									`date_acc`=NOW(),`approved2`='u', `acc2`='".$username."',
									`date_acc2`=NOW() WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					}else{
						if($type_app==1){
							$query = "UPDATE `tbequipdonationemp` SET `approved`='u', `acc`='".$username."',
									`date_acc`=NOW() WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
						}else{
							$query = "UPDATE `tbequipdonationemp` SET `approved2`='u', `acc2`='".$username."',
									`date_acc2`=NOW() WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
						}
					}
					$success=true;
                    
                    $hasil=sql_query($query);
					
					if ($hasil && $success) {
                        $yes++;

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
				// }
				
				$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
			}
		} else {
            $msgErr = "You don't have access to $aaction data..";
        }
		$datepicker="";
	}
	
	if($_POST["Pending"]){
		// Dibutuhkan 2 user untuk pending hasil approve request
		// 1. GM; 2. Direksi

 		//echo "472 approve "."<br/>";//exit;
		$hal="Pending Request Donation Form";
        $action="pending";
		
		$keico_username=strtolower($keico_username);
		$query="SELECT * FROM `tbsecapprovala` Where (`type`='Donation') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
		$qapp=sql_query($query);
		$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
		$useraprov1=strtolower($dtapp['approval1']);
		$useraprov2=strtolower($dtapp['approval2']);
		
		$approved="";$approved2="";
		$date_acc="";$date_acc2="";
		$acc="";$acc2="";
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
				$authorized = 1;
				if($useraprov1=="$keico_username"){
					$acc=$useraprov1;
					$approved="";
					$date_acc=date("Y-m-d");
				}
				if($useraprov2=="$keico_username"){
					$acc2=$useraprov2;
					$approved2="";
					$date_acc2=date("Y-m-d");
				}
			}
		}else{
			$authorized = 0;
		}
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
            for($i=1; $i < count($txtContent);$i++){
				list($id,$tgl,$donation)=explode("^_^",$txtContent[$i]);
				// $id=$_POST["empid".$i];
				// $tgl=$_POST["datet".$i];
				// $donation=$_POST["donationgrp".$i];

                // if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					//echo "518 ".$query."<br/>";//exit;
					$mysql = sql_query($query);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					
					$app1=$r['approved'];
					$dtapp1=$r['date_acc'];
					$usrapp1=$r['acc'];
					$app2=$r['approved2'];
					$descr=$r['descr'];
					$success=1;
					if(($app1=="" && $approved=="") || ($app2=="" && $approved2=="")){
						echo "<script language='javascript'>alert('Data has been pending !');</script>";
						$success=0;
					}
					if($app2=="c" && $approved==""){
						echo "<script language='javascript'>alert('second approval must be pending first !');</script>";
						$success=0;
					}
					if($app1=="c"){
						$approved=$app1;
						$acc=$usrapp1;
						$date_acc=$dtapp1;
					}
						
					
					if($success==1){
						$query = "UPDATE `tbequipdonationemp` SET `approved`='$approved', `acc`='$acc',
						`date_acc`='$date_acc', `approved2`='$approved2', `acc2`='$acc2',
						`date_acc2`='$date_acc2' WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
						//echo "527 ".$query."<br/>";exit;
						$hasil=sql_query($query);
					
						if ($hasil) {
							$yes++;

							Log_User("Update", $hal, $id);
							echo "<script language='javascript'>alert('Pending data success ...');</script>";
							
						} else {
							$no++;

							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
								echo "<script language='javascript'>alert('Pending data Fail !!!');</script>";
							}
						}
					}//success=0
				// }
				
				$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
				
			}
		} else {
			echo "<script language='javascript'>alert('You dont have access to Pending data..');</script>";
        }
	}else{		
		$tfind=getMyCookies("tfindtas");
	}
	
	if($_POST["Approve"]){
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. GM 2. Direksi
		
		//echo "472 approve "."<br/>";//exit;
		$hal="Approve Request Donation Form";
        $action="approve";
		
		$keico_username=strtolower($keico_username);
		$query="SELECT * FROM `tbsecapprovala` Where (`type`='Donation') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
		//echo "465 ".$query."<br/>";
		$qapp=sql_query($query);
		$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
		$useraprov1=strtolower($dtapp['approval1']);
		$useraprov2=strtolower($dtapp['approval2']);
		
		$approved="";$approved2="";
		$date_acc="";$date_acc2="";
		$acc="";$acc2="";
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
				$authorized = 1;
				if($useraprov1=="$keico_username"){
					$acc=$useraprov1;
					$approved="c";
					$date_acc=date("Y-m-d");
				}
				if($useraprov2=="$keico_username"){
					$acc2=$useraprov2;
					$approved2="c";
					$date_acc2=date("Y-m-d");
				}
			}
		}else{
			$authorized = 0;
		}
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				// $id=$txtContent[$i];
				list($id,$tgl,$donation)=explode("^_^",$txtContent[$i]);
				// $id=$_POST["empid".$i];
				// $tgl=$_POST["datet".$i];
				// $donation=$_POST["donationgrp".$i];

                // if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbequipdonationemp` WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
					//echo "518 ".$query."<br/>";//exit;
					$mysql = sql_query($query);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					
					$app1=$r['approved'];
					$dtapp1=$r['date_acc'];
					$usrapp1=$r['acc'];
					$app2=$r['approved2'];
					$descr=$r['descr'];
					$success=1;
					if(($app1=="c" && $approved=="c") || ($app2=="c" && $approved2=="c")){
						echo "<script language='javascript'>alert('Data has been approved !');</script>";
						$success=0;
					}
					if(($app1=="") && ($approved2=="c") && ($useraprov1<>$useraprov2)){
						echo "<script language='javascript'>alert('First approval must be approved first !');</script>";
						$success=0;
					}
					if($app1=="c"){
						$approved=$app1;
						$acc=$usrapp1;
						$date_acc=$dtapp1;
					}
						
					
					if($success==1){
						$query = "UPDATE `tbequipdonationemp` SET `approved`='$approved', `acc`='$acc',
						`date_acc`='$date_acc', `approved2`='$approved2', `acc2`='$acc2',
						`date_acc2`='$date_acc2' WHERE `empid`='$id' AND `datet`='$tgl' AND `donationgrp`='$donation'";
						//echo "527 ".$query."<br/>";//exit;
						$hasil=sql_query($query);
					
						if ($hasil) {
							$yes++;

							Log_User("Update", $hal, $id);
							echo "<script language='javascript'>alert('Approve data success ...');</script>";
							
						} else {
							$no++;

							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
								echo "<script language='javascript'>alert('Approve data Fail !!!');</script>";
							}
						}
					}//success=0
				// }
				
				$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
				
			}
		} else {
			//echo "551";
            //$msgErr = "You don't have access to Approve data..";
			echo "<script language='javascript'>alert('You dont have access to Approve data..');</script>";
        }
		//$datepicker="";
	}else{		
		$tfind=getMyCookies("tfindtas");
	}
	
	if(empty($datepicker)) {
		$datepicker=date("Y-m-d"); 
		list($c, $a, $b) = explode("-", $datepicker);
		$datepicker = date("Y-m-d", mktime(0, 0, 0, $a, $b-30, $c));
	}
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
		
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Equipment -> Request Donation List</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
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
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select><option value=""></option></select>')
							.appendTo( $(column.footer()).empty() )
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex(
									$(this).val()
								);
		 
								column
									.search( val ? '^'+val+'$' : '', true, false )
									.draw();
							});
						
						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});
			
			$("#hris_search").val("<?php echo $hris_search;?>");
			$("#hris_search").trigger("keyup");
		} );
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
	// alert(varObj);
	// alert(document.getElementById("active_p(2)").checked);
	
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
		// alert('Tes');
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
	}	
    </script>
</head>

<body>
<p class="title_top_content">Request Donation List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbequipdonationlist.php&&action=change" enctype="multipart/form-data">
<?php 
if ($arrmenuwrt[$fndmenu]=="c"){
?>
<div class="quest">
Status : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
		<?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
	
	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
</div>
<br />
<?php 
	}
?>

	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="80" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>date</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Donation Name</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>Descr</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Create User</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Create Date</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Status 1</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval 1</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Status 2</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval 2</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Attachment</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						if(strtolower(getMyCookies("keico_username")) != "everyone"){
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
						}
						
						$FROM="`tbequipdonationemp` INNER JOIN `tbempinfa` ON `tbequipdonationemp`.`empid` = `tbempinfa`.`empid`";	
						
						$WHERE="(`tbequipdonationemp`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
						$WHERE.="`tbequipdonationemp`.`datet` like '%$tfind%' or `tbequipdonationemp`.`donationgrp` like '%$tfind%')";

						// echo "718 =>".$fstatus."<br/>";
						
						if (strtolower($fstatus) == "approval"){
							$WHERE.=" AND (`tbequipdonationemp`.`approved`='c' OR `tbequipdonationemp`.`approved2`) ";
						}else if (strtolower($fstatus) == "pending"){
							$WHERE.=" AND  (`tbequipdonationemp`.`approved`='' OR `tbequipdonationemp`.`approved` IS NULL OR `tbequipdonationemp`.`approved2`='' OR `tbequipdonationemp`.`approved2` IS NULL)";
						}else if (strtolower($fstatus) == "rejected"){
							$WHERE.=" AND (`tbequipdonationemp`.`approved`='u' OR `tbequipdonationemp`.`approved`='u')";
						}
						if(!($_GET['ntf'])){
							$WHERE.=" and ((`tbequipdonationemp`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
						}
												
						if($order=="id") $ORDER="`tbequipdonationemp`.`datet` DESC, `tbequipdonationemp`.`empid`";
						if($order=="name") $ORDER="`tbequipdonationemp`.`datet` DESC, `tbempinfa`.`firstname`";
						if($order=="date") $ORDER="`tbequipdonationemp`.`datet`";
						if($order=="donationgrp") $ORDER="`tbequipdonationemp`.`datet` DESC, `tbequipdonationemp`.`donationgrp`";
						
						if(!empty($ORDER)){ 
							$ORDER=" ORDER BY ".$ORDER." ".$sort;
						}else{
							$ORDER=" ORDER BY `tbequipdonationemp`.`empid` ASC, `tbequipdonationemp`.`datet` DESC";
						}
						
						$query="SELECT `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
						`tbequipdonationemp`.`datet`, `tbequipdonationemp`.`donationgrp`,`tbempinfa`.`NIK`,
						SUBSTRING(tbequipdonationemp.descr, INSTR(tbequipdonationemp.descr, ',' ) +1 ) AS descr,
						`tbequipdonationemp`.`updateid`, `tbequipdonationemp`.`username`,
						`tbequipdonationemp`.`approved`, `tbequipdonationemp`.`acc`,  `tbequipdonationemp`.`date_acc`,  
						`tbequipdonationemp`.`approved2`, `tbequipdonationemp`.`acc2`,  `tbequipdonationemp`.`date_acc2` FROM ".$FROM." WHERE ".$WHERE;
						
						echo $query;						
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;

					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php
										//kalau login admin selalu muncul ceklisnya
										if(getMyCookies("keico_username")<>"everyone"){	
										//if (strtolower(getMyCookies("keico_username"))=="admin"){ ?>
											<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>"/>
											<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>" style="display:none;"/>
									<?php
										}else{
											if($D['approved']=="c" && $D['approved2']=="c"){	
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";									
											}elseif($D['approved']=="" && $D['approved2']==""){
												?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>" style="display:none;"/>
												<?php
											}elseif($D['approved']=='c' && $D['approved2']==''){
												if ($type_app="1"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>" style="display:none;"/>
													<?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app2="1"){?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['donationgrp'];?>" style="display:none;"/>
											<?php }else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
											}
										}
									?>
									<a href="?menu=tbequipdonationemp.php&action=edit&id=<?php echo $D['empid'];?>&tgl=<?php echo $D['datet'];?>&donation=<?php echo $D['donationgrp'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['empid'];?>
									<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="80" align="center" style="<?php echo $border4;?>">
									<?php echo $D['fullname'];?>
								</td>
								<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php	echo $D['datet'];	?>
									<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $D['datet'];?>"/>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php echo $D['donationgrp']; ?>
									<input type="hidden" name="donationgrp<?php echo $i;?>" value="<?php echo $D['donationgrp'];?>"/>
								</td>
								<td width="150" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
								<td width="200" align="left 	" style="<?php echo $border2;?>">
									<?php
										echo $D['username'];
									?>
								</td>
								<td width="70" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['updateid'];
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<strong>
										<?php
											if($D['approved']==""){
												echo "Pending";
											}else{
												if($D['approved']=="c"){
													echo "Approved";
												}else{
													echo "Rejected";
												}
											}
										?>
									</strong>
								</td>
								<td width="100" align="Left" style="<?php echo $border1;?>">
									<?php
										if($D['acc']==""){
											echo "";
										}else{
											 echo $D['acc'];?><br/>
											<?php 
											echo $D['date_acc'];
										}
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<strong>
									<?php
										if($D['approved2']==""){
											echo "Pending";
										}else{
											if($D['approved2']=="c"){
												echo "Approved";
											}else{
												echo "Rejected";
											}
										}
									?>
									</strong>
								</td>
								<td width="172" align="left" style="<?php echo $border1;?>">
									<?php
										if($D['acc2']==""){
											echo "";
										}else{
											echo $D['acc2'];?><br/>
											<?php 
											echo $D['date_acc2'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved']=="c" && $D['approved2']=="c"){
											if(strtolower($D['donationgrp'])=="kacamata"){
												echo "<a  target='_blank' href='equipment.php?menu=tbemplogdownload2.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."'>Download</a> || ";
											}
											if(strtolower($D['donationgrp'])=="pengobatan"){
												echo "<a  target='_blank' href='equipment.php?menu=tbemplogdownload_pengobatan.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."'>Download</a> || ";
											}
											if(strtolower($D['donationgrp'])=="persalinan"){
												echo "<a target='_blank' href='equipment.php?menu=tbemplogdownload_persalinan.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."'>Download</a> || ";
											}
											if(strtolower($D['donationgrp'])=="pernikahan"){
												echo "<a target='_blank' href='equipment.php?menu=tbemplogdownload_pernikahan.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."'>Download</a> || ";
											}
											if(strtolower($D['donationgrp'])=="kematian"){
												echo "<a target='_blank' href='equipment.php?menu=tbemplogdownload_kematian.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."'>Download</a> || ";
											}
											echo "<a target='_blank' href='equipment.php?menu=tbemplogdownload3.php&&empid=".$D['empid']."&&category=".$D['donationgrp']."&&datet=".$D['datet']."&&dtapprove=".$D['date_acc2']."'>Kwitansi</a>";
										}else{
											echo "";
										}
									?>
								</td>
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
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
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="       Add       " name="btn_add" onClick="window.open('<?php echo $uri; ?>?menu=tbequipdonationlist.php&&action=add','_blank')" >	
			</td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="       Delete       " onClick="window.location='<?php echo $uri; ?>?menu=tbequipdonationlist.php'" class="button_delete">
			</td>
			<?php
				//if(($APPROVE==1) || (strtolower(getMyCookies("keico_username")))){
				if(getMyCookies("keico_username")<>"everyone"){
			?>
				<td>
					<input type="submit" name="Approve" id="Approve" value="       Approve       "  class="button_approval">	
				</td>
				<td>
					<input type="submit" name="Reject" id="Reject" value="       Reject       " class="button_other">	
				</td>
				<td>
					<input type="submit" name="Pending" id="Pending" value="       Pending       " class="button_pending">
				</td>
			<?php
				}
			?>
		</tr>
	</table>
	<?php
	if($msgErr != ""){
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
<?php } ?>

</form>
</body>
</html>
