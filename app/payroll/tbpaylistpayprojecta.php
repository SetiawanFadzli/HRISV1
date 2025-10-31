<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	// echo strtotime("2018-01-01 19:10");
	// echo "<br/>";
	// echo strtotime("2018-01-02 07:10");

	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbpaylistpayprojecta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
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
		
		header("location:".$uri."?menu=tbpaylistpayprojecta.php");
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
		clearCOOKIES();
		//echo "masuk";exit;
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayprojecta.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("id", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayprojecta.php';</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["id".$i];	
				
				if($_POST["chk".$i] == "on"){					
					$select_ada = "select * from `tbpayprojecta` where `id`='$id'";
					$cek_ada = sql_query($select_ada);
					$ada = sql_num_rows($cek_ada);
					
					
					$hasil=sql_query("delete from `tbpayprojecta` where `id`='$id'");
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
					
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no $msg1";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if($_GET["action"] == "approved"){
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia/admin
							
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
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
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["letternum".$i];	
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek,MYSQLI_ASSOC);
					
					if($num == 0){		
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek,MYSQLI_ASSOC);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbpayloanorda` SET `approved`='c', `notapproved`='u', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql,MYSQLI_ASSOC);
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
						if ($hasil && $success){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					} else {
						$no++;	
						if($msgErr != "") $msgErr.="<br />";
						$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. This employee's has your approve before.";
					}
				}
				
				$msg="Approve Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_GET["action"]=="reject"){
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7') AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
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
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];	
				
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek,MYSQLI_ASSOC);
					
					if($num == 0){			
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek,MYSQLI_ASSOC);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbaovertimea` SET `approved`='u', `notapproved`='c', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql,MYSQLI_ASSOC);
							$query = "SELECT RTRIM(CONCAT(RTRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) AS `fullname` 
									  FROM `tbempinfa` WHERE `empid` = '{$row["supervisor"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql,MYSQLI_ASSOC);
							if($r["acc"] != $row["fullname"] && $row["fullname"] != $username){
								$success=false;
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Should this employee's supervisor who reject.";
							} else {
								$query="UPDATE `tbpayloanorda` SET `approved2`='u', `acc2`='".$username."', `date_acc2`='$now' 
										WHERE `noletter`='$id'";
							}
						}
						
						$hasil=sql_query($query);
					
						if ($hasil && $success){ 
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
				}
				
				$msg="Reject Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to reject data..";	
		}
	}else{
		$tfind=getMyCookies("tfindcookies");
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
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Attendance Project</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistpayprojecta.php&page=1">
<?php	
	$APPROVE=0;
	
	$FROM="`tbpayprojecta` INNER JOIN `tbempinfa` on `tbpayprojecta`.`empid`=`tbempinfa`.`empid`";// Pendifinisian variable pencarian	
	$WHERE="(";
	$WHERE.="`tbpayprojecta`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
	$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%')";
	
	if(strtolower($keico_username) != 'everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE)) $WHERE.=" AND ";
		$WHERE.=" ((".$division.") AND (".$dept.")) ";
	} else {
		$userid=getMyCookies("keico_empid");
		
		$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbpayprojecta`.`empid` LIKE '$userid'))";
	}
	
	/*
	if(strtolower($keico_username)=="admin"){
		$APPROVE=1;
	}
	
	if($order=="letternum") $ORDER="``tbpayloanorda`.`letternum`";
	if($order=="empid") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid`";
	if($order=="fullname") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, M`tbempinfa`.`name`";
	if($order=="loantype") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`loantype`";
	if($order=="dtstartpay") $ORDER="`tbpayloanorda`.`dtstartpay`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid` ASC";
	}*/
	
  	$query="SELECT `tbpayprojecta`.`id`, `tbpayprojecta`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbpayprojecta`.`presentCount`, (CASE WHEN `tbpayprojecta`.`month` ='1' THEN 'Januari' WHEN `month`='2' THEN 'Febuari' WHEN `month`='3' THEN 'Maret' WHEN `month`='4'  THEN 'April' WHEN `month`='5' THEN 'Mei' WHEN `month`='6' THEN 'Juni' WHEN `month`='7' THEN 'Juli' WHEN `month`='8' THEN 'Agustus' WHEN `month`='9' THEN 'September' WHEN `month`='10' THEN 'Oktober' WHEN `month`='11' THEN 'November' WHEN `month`='12' THEN 'Desember' END) AS `Month` , `tbpayprojecta`.`descr` FROM ".$FROM." WHERE ".$WHERE;
	
	// echo $query;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("id");
	$listview->keyapproval("status", "Accept, reject");
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Id, employee id, full name, Present Count, Month , Descr");
	$listview->print_list();
?>
</form>
</body>
</html>
