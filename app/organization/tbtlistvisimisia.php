<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistvisimisia.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Visi Misi";
	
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
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:{$uri}?menu=tbtlistvisimisia.php");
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
		$_GET["action"]="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtvisimisia.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("companyidatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtvisimisia.php'</script>";
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("companyidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organisasi -> Visi Misi</title>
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
</script>
</head>

<body>
<p class="title_top_content">Vision &amp; Mission List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlistvisimisia.php&page=1">
	<div id='container'>
		<div class="modal-body">
			<table id="lookup" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th width="120">Company ID</th>
						<th width="150">Company Name</th>	
						<th >Vision</th>
						<th>Mision</th>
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
					if(!isset($grpcompaccessa)){
						$grpcompaccessa="";
					}
					$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
						if ($data['active']=='c'){
							if ($data['sectionstatus']=="company") {
								$icompany++; 
								if ($icompany > 1) {$company=$company." OR ";}
								$company=$company." (`tbtvisimisia`.`companyid` like '%".$data['sectionname']."%')";
								
							} 
						}
					}
					
					$company=Cek_Access_ListComp("a.`companyname`",$keico_username);
					
					$FROM="`tbtcompanya` a LEFT JOIN `tbtvisimisia` b ON CONCAT(a.`companyid`, ',', ";
					$FROM.="a.`companyname`) = b.`companyid`";	
					$WHERE="(a.`companyid` like '%$tfind%' or a.`companyname` like '%$tfind%' or b.`visi` ";
					$WHERE.="like '%$tfind%' or b.`misi` like '%$tfind%')";
					if(!empty($WHERE))$WHERE.=" AND ";
					$WHERE.="(". $company .")";
					
					$query="SELECT a.`companyid`, a.`companyname`, b.`visi`, b.`misi` FROM ".$FROM." where ".$WHERE;
					$query_sql="SELECT b.companyid, b.companyname FROM [dbo].[tbtvisimisia] a INNER JOIN 
								[dbo].[tbtcompanya] b ON a.companyid= b.companyid + ',' + b.companyname";
				
					$sql = sql_query($query);
					while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
						$i++;
						?>
						<tr class="pilih" >
							<td>
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['companyid'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['companyid'];?>" style="display:none;"/>
								
								<a href="?menu=tbtlistvisimisia.php&action=edit&id=<?php echo $key['companyid'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['companyid']; ?></td>
							<td><?php echo $key['companyname']; ?></td>										
							<td><?php echo $key['visi']; ?></td>	
							<td><?php echo $key['misi']; ?></td>	
							</td>

								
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
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="     Add     " name="btn_add" onClick="window.location='organization.php?menu=tbtlistvisimisia.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<!--<input type="submit" name="Delete" style="float:left;" id="Delete" value="     Delete     " onClick="window.location='<?php echo $uri; ?>?menu=tbtlistskilla.php'" class="button_delete">-->
			</td>
			
		</tr>
	</table>
<?php
	$msg=($msg)?? '';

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
			<div class="boxErr"><?php echo $msgErr; ?></div>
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
<?php 	} ?>

		</form>
	</body>
</html>
