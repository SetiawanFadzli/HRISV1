<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbnotistslstsma.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="SMS STATUS";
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
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:".$uri."?menu=tbnotistsa.php");
		exit;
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["empid"]);
		setMyCookies("identiccookies", $_GET["identic"]);
		setMyCookies("subjectcookies", $_GET["subject"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbnotistsa.php'</script>";


	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Performance Assessment</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(function () {	
	$('#lookup').DataTable({			
		"order": [[ 1, "asc" ], [2, "asc" ]]
		}
	);
});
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
<p class="title_top_content">SMS STATUS</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmEMP" method="post" action="<?php echo $uri; ?>?menu=tbnotistslstsma.php&page=1">
	<div id='container'>
		<div class="modal-body">
			<table id="lookup" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th>Employee Id</th>
						<th>Full Name</th>									
						<th>Status</th>
						<th>Sending Date</th>
						<th>Subject</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i=0;
					
					$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
						$grpmenuaccessa=$data['grpmenuaccessa'];
						$grpcompaccessa=$data['grpcompaccessa'];
						$viewnotcomplete= $data['viewnotcomplete'];
						$viewallemployee= $data['viewallemployee'];
					}
					
					$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
					$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
						if ($data['sectionstatus']=="company") {
							$icompany++; 
							if ($icompany > 1) {$company=$company." OR ";}
							$company=$company." `tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%'";
						} else if ($data['sectionstatus']=="division") {
							$idivision++; 
							if ($idivision > 1) {$division=$division." OR ";}
							$division=$division." `tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%'";
						} else if ($data['sectionstatus']=="dept") {
							$idept++; 
							if ($idept > 1) {$dept=$dept." OR ";}
							$dept=$dept." `tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%'";
						} else if ($data['sectionstatus']=="title") {
							$ititle++; 
							if ($ititle > 1) {$title=$title." OR ";}
							$title=$title." `tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%'";
						} 
					}
					
				//***************************************************************************************
								$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
								$Rquery=sql_query($sqlquery);
								$n=0;
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
									$n++;
									$arrPos[$n]=$data['positionid'].",".$data['descr'];
								}
				//***************************************************************************************

					for($i=1;$i<=count($arrPos);$i++){ 
						if ($i > 1) {$pos=$pos." OR ";}
						$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
					}
					
					// Pendifinisian variable pencarian	
					$FROM="`tbnotisendsmsa` INNER JOIN `tbempinfa` ON `tbempinfa`.`empid`=`tbnotisendsmsa`.`empid`";	
					
					$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
					
					//echo $division." dept ".$dept." title ".$title." pos ".$position."<br>";
					if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
						$WHERE="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbnotisendsmsa`.`dateexecuted` LIKE '%$tfind%' OR `tbnotisendsmsa`.`subject` LIKE '%$tfind%'";
					} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
						$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
						$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
						$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
						$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%') OR ";
						$WHERE.="`tbnotisendsmsa`.`dateexecuted` LIKE '%$tfind%' OR `tbnotisendsmsa`.`subject` LIKE '%$tfind%'";
					} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
						$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
						$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
						$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
						$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%') OR ";
						$WHERE.="`tbnotisendsmsa`.`dateexecuted` LIKE '%$tfind%' OR `tbnotisendsmsa`.`subject` LIKE '%$tfind%'";
					}else{		
						$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$position."))) ";
						$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%') OR ";
						$WHERE.="`tbnotisendsmsa`.`dateexecuted` LIKE '%$tfind%' OR `tbnotisendsmsa`.`subject` LIKE '%$tfind%'";
					}
					// akhir pendifinisian
					
					$query="select `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
					$query.="As `fullname`, CASE WHEN `tbnotisendsmsa`.`sent` = '1' THEN 'Sending' ELSE 'Pending' END AS `status`, `tbnotisendsmsa`.`dateexecuted`, `tbnotisendsmsa`.`subject` from ".$FROM." where ".$WHERE;
					
					$sql = sql_query ($query);
					
					while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
						$i++;
						?>
						<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
						dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" divisionid="<?php echo $key['divisionid']; ?>">
							<td>
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['eduid'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['eduid'];?>" style="display:none;"/>
								
								<a href="?menu=tbnotistslstsma.php&action=edit&empid=<?php echo $key['empid'];?>&identic=<?php echo $key['identic'];?>&subject=<?php echo $key['subject'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['empid']; ?></td>
							<td><?php echo $key['fullname']; ?></td>										
							<td><?php echo $key['status']; ?></td>
							<td><?php echo $key['dateexecuted']; ?></td>
							<td><?php echo $key['subject']; ?></td>
						</tr>
						<?php
					}
					?>
				</tbody>
			</table>  
		</div>
	</div>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	
<?php
  	/*
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("empid" => "empid", "identic" => "identic", "subject" => "subject"));
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("employee id, full name, status, sending date, subject");
	$listview->print_list();*/
?>
</form>
</body>
</html>
