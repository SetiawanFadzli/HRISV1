<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbpaylistloanorda.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msg1='';
	$tfind='';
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
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbpaylistloanorda.php");
	}	
	
	if(!isset($_GET["page"])){
		$_GET["page"]="";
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
		
		setMyCookies("order", $orde);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
		
	if($_GET["action"]=="add"){
		// echo "masuk sini";
		// exit;
		clearCOOKIES();
		//echo "masuk";exit;
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayloanorda.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("letternumpay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayloanorda.php';</script>";
	}else if($_POST["Delete"]){
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id=$txtContent[$i];
				
								
				$select_ada = "select * from `tbpayloanorda` where `letternum`='$id' and `flags` = 'c'";
				$cek_ada = sql_query($select_ada);
				$ada = sql_num_rows($cek_ada);
				if($ada){
					$no++;
					$msg1="records fail, because data has been process in Loan Transaction...";	
				}else{
					$hasil=sql_query("delete from `tbpayloanorda` where `letternum`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
					
			}
			$yes=$yes-1;
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no $msg1";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind='';
		if(isset($_POST["tfind"])){
			$tfind=$_POST["tfind"];
		}
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if($_POST["Approve"]){
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia/admin
		
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $authorized = 1;
			
			$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			if($authorized == 0){
				$ACCESS=getAccess();
				if(strtolower($ACCESS["useraccess"]) == "admin"){ 
					$authorized = 1;
					$username = $ACCESS["fullname"];
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
			// echo $_POST["txtContent"];
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				$id=$txtContent[$i];
				// echo "171 =>".$id."--".$i."<br/>";
				// if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek, MYSQLI_ASSOC);
					
					if($num == 0){		
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek, MYSQLI_ASSOC);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbpayloanorda` SET `approved`='c', `notapproved`='u', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql, MYSQLI_ASSOC);
							$query = "SELECT RTRIM(CONCAT(RTRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) AS `fullname` 
									  FROM `tbempinfa` WHERE `empid` = '{$row["supervisor"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql,MYSQLI_ASSOC);
							
							if($r["acc"] != $row["fullname"] && $row["fullname"] != $username){
								$success=false;
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Should this employee's supervisor who approve.";
							} else {
								$query="UPDATE `tbpayloanorda` SET `approved2`='c', `acc2`='".$username."', `date_acc2`='$now' 
										WHERE `letternum`='$id'";
							}
						}
						
						// echo $query."<br/>";
						
						$hasil=sql_query($query);
						if ($hasil){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					}
				$yes=$yes;
				$msg="Approve Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_POST["Reject"]){
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7') AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $authorized = 1;
			
			$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			if($authorized == 0){
				$ACCESS=getAccess();
				if(strtolower($ACCESS["useraccess"]) == "admin"){ 
					$authorized = 1;
					$username = $ACCESS["fullname"];
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized==1){
			$yes=0;
			$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				$id=$txtContent[$i];
				
				
					$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					// echo $select."<br/>";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek, MYSQLI_ASSOC);
					// echo "267=".$num."<br/>";
					if($num == 0){			
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek, MYSQLI_ASSOC);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbpayloanorda` SET `approved`='u', `notapproved`='c', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql, MYSQLI_ASSOC);
							$query = "SELECT RTRIM(CONCAT(RTRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) AS `fullname` 
									  FROM `tbempinfa` WHERE `empid` = '{$row["supervisor"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql, MYSQLI_ASSOC);
							if($r["acc"] != $row["fullname"] && $row["fullname"] != $username){
								$success=false;
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Should this employee's supervisor who reject.";
							} else {
								$query="UPDATE `tbpayloanorda` SET `approved2`='u', `acc2`='".$username."', `date_acc2`='$now' 
										WHERE `noletter`='$id'";
							}
						}
						// echo $query;
						
						$hasil=sql_query($query);
					
						if ($hasil){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					} else {
						$no++;	
						if($msgErr != "") $msgErr.="<br />";
						$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. This employee's has your reject before.";
					}
				
				
				$msg="Reject Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to reject data..";	
		}
	}else{
		$tfind='';
		if(getMyCookies("tfindcookies")!=''){
			$tfind=getMyCookies("tfindcookies");
		}
	}
	
	function clearCOOKIES(){
		clearMyCookies("letternumpay");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Loan Order</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php 
$grabber= setScriptPayroll();
echo $grabber;
?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
	$(function () {			
		$('#lookup').DataTable({
			
			}
		);
	});
		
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
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Loan Request List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistloanorda.php&page=1">
	<div id='container'>
	<div class="modal-body">
		<table id="lookup" class="table table-bordered table-hover table-striped">
			<thead>
				<tr>
					<th>Action</th>
					<th>Letter Number</th>
					<th>Employee ID</th>									
					<th>Fullname</th>									
					<th>Type</th>									
					<th>Starting Payment</th>									
					<!--<th>Grade</th>-->
					
				</tr>
			</thead>
			<tbody>
				<?php
				$APPROVE=0;
	
				$FROM="`tbpayloanorda` INNER JOIN `tbempinfa` on `tbpayloanorda`.`empid`=`tbempinfa`.`empid`";// Pendifinisian variable pencarian	
				$WHERE="(`tbpayloanorda`.`letternum` like '%$tfind%' or `tbpayloanorda`.`loantype` like '%$tfind%' or ";
				$WHERE.="`tbpayloanorda`.`approved` like '%$tfind%' or `tbpayloanorda`.`dtstartpay` like '%$tfind%' or ";
				$WHERE.="`tbpayloanorda`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
				$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%')";
				
				if(strtolower($keico_username) != 'everyone'){
					$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
					$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
					$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
					$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
					$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
					
					if(!empty($WHERE)) $WHERE.=" AND ";
					$WHERE.=" ((".$division.") AND (".$dept.") AND (".$pos.")) ";
				} else {
					$userid=getMyCookies("keico_empid");
					
					$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbpayloanorda`.`empid` LIKE '$userid'))";
					
					$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
							a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					if($r) $APPROVE = 1;
				}
				
				if(strtolower($keico_username)=="admin"){
					$APPROVE=1;
				}
				
				if($order=="letternum") $ORDER="``tbpayloanorda`.`letternum`";
				if($order=="empid") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid`";
				if($order=="fullname") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbempinfa`.`name`";
				if($order=="loantype") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`loantype`";
				if($order=="dtstartpay") $ORDER="`tbpayloanorda`.`dtstartpay`";
				if(!empty($ORDER)){ 
					$ORDER=" ORDER BY ".$ORDER." ".$sort;
				}else{
					$ORDER=" ORDER BY `tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid` ASC";
				}
				
				$query="SELECT `tbpayloanorda`.`letternum`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbpayloanorda`.`loantype`, `tbpayloanorda`.`dtstartpay` FROM ".$FROM." WHERE ".$WHERE;
					
				$sql = sql_query ($query);
				while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
					dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" divisionid="<?php echo $key['divisionid']; ?>">
						<td>
							<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['letternum'];?>"/>
							<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['letternum'];?>" style="display:none;"/>
							
							<a href="benefit.php?menu=tbpaylistloanorda.php&action=edit&id=<?php echo $key['letternum'];?>">
								<img src="image/edit.gif" width="20">
							</a>
						</td>
						<td><?php echo $key['letternum']; ?></td>
						<td><?php echo $key['empid']; ?></td>										
						<td><?php echo $key['fullname']; ?></td>
						<td><?php echo $key['loantype']; ?></td>
						<td><?php echo $key['dtstartpay']; ?></td>

							
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>  
		</div>
	</div>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='benefit.php?menu=tbpaylistloanorda.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistloanorda.php'" class="button_delete">
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Approve" style="float:left;" id="Approve" value="Approve" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistloanorda.php'" class="button_other">
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Reject" style="float:left;" id="Reject" value="Reject" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistloanorda.php'" class="button_other">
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
<?php	
	/*$APPROVE=0;
	
	$FROM="`tbpayloanorda` INNER JOIN `tbempinfa` on `tbpayloanorda`.`empid`=`tbempinfa`.`empid`";// Pendifinisian variable pencarian	
	$WHERE="(`tbpayloanorda`.`letternum` like '%$tfind%' or `tbpayloanorda`.`loantype` like '%$tfind%' or ";
	$WHERE.="`tbpayloanorda`.`approved` like '%$tfind%' or `tbpayloanorda`.`dtstartpay` like '%$tfind%' or ";
	$WHERE.="`tbpayloanorda`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
	$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%')";
	
	if(strtolower($keico_username) != 'everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE)) $WHERE.=" AND ";
		$WHERE.=" ((".$division.") AND (".$dept.") AND (".$pos.")) ";
	} else {
		$userid=getMyCookies("keico_empid");
		
		$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbpayloanorda`.`empid` LIKE '$userid'))";
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r) $APPROVE = 1;
	}
	
	if(strtolower($keico_username)=="admin"){
		$APPROVE=1;
	}
	
	if($order=="letternum") $ORDER="``tbpayloanorda`.`letternum`";
	if($order=="empid") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid`";
	if($order=="fullname") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbempinfa`.`name`";
	if($order=="loantype") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`loantype`";
	if($order=="dtstartpay") $ORDER="`tbpayloanorda`.`dtstartpay`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid` ASC";
	}
	
  	$query="SELECT `tbpayloanorda`.`letternum`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbpayloanorda`.`loantype`, `tbpayloanorda`.`dtstartpay` FROM ".$FROM." WHERE ".$WHERE;
	
	// echo "411 =>".$query."<br/";
	
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("letternum");
	$listview->keyapproval("status", "Accept, reject");
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, type, Starting Payment");
	$listview->print_list();*/
?>
</form>
</body>
</html>
