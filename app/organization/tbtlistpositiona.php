<?php
	//error_reporting(0);
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistpositiona.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Position";
	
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
		
		header("location:{$uri}?menu=tbtlistpositiona.php");
	}
	$_GET['page']=$_GET['page']?? '';
	$_GET['action']=$_GET['action']?? '';
	$_POST["go"]=$_POST["go"]??'';
	$_POST["Delete"]=$_POST["Delete"]?? '';
	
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtpositiona.php';</script>";
	
	}else if($_GET["action"]=="edit"){
		setMyCookies("positionidatts", $_GET["id"]);		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtpositiona.php&action=edit';</script>";
	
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
			
			for($i=1; $i < count($txtContent);$i++){
				$_POST["chk".$i]=$_POST["chk".$i]?? '';
				$id=$txtContent[$i];
				$hasil=sql_query("delete from `tbtpositiona` where `positionid`='$id'");
				if ($hasil){ 
					sql_query("delete from `tbttitlea` where `titleid` = '$id'");
					$yes++;						
					Log_User("Delete", $hal, $id);	
				}else{
					$no++;
				}
			}			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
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
		clearMyCookies("positionidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Organization -> Position</title>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
		<script type="text/javascript" src="js/jquery351.min.js"></script>
		<script type="text/javascript" src="js/bootstrap341.min.js"></script>
		<?php 
			$grabber= setScriptPayroll();echo $grabber;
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
		<p class="title_top_content">Position List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlistpositiona.php&page=1">
			<div id='container'>
				<div class="modal-body">
					<table id="lookup" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th>Action</th>
								<th>Position ID</th>
								<th>Position Name</th>	
							</tr>
						</thead>
						<tbody>
						<?php
							$tfind=($tfind)?? '';$i=0;
							
							$FROM="`tbtpositiona`";	
							$WHERE="`tbtpositiona`.`positionid` like '%$tfind%' or `tbtpositiona`.`descr` like '%$tfind%' or `tbtpositiona`.`grade` like '%$tfind%'";
							
							$query="SELECT `positionid`, `descr` FROM ".$FROM." WHERE ".$WHERE;
							$sql = sql_query ($query);
							while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
								$i++;
						?>
								<tr class="pilih" >
									<td>
										<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['positionid'];?>"/>
										<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['positionid'];?>" style="display:none;"/>								
										<a href="?menu=tbtlistpositiona.php&action=edit&id=<?php echo $key['positionid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td><?php echo $key['positionid']; ?></td>
									<td><?php echo $key['descr']; ?></td>											
								</tr>
					<?php	}	?>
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
						<input type="button" class="button_add" style="float:left;" value="     Add     " name="btn_add" onClick="window.location='organization.php?menu=tbtlistpositiona.php&&action=add'">	
					</td>
					<td style="width:10px">
					
					</td>
					<td>
						<input type="submit" name="Delete" style="float:left;" id="Delete" value="     Delete     " onClick="window.location='<?php echo $uri; ?>?menu=tbtlistpositiona.php'" class="button_delete">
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
<?php 	} ?>

		</form>
	</body>
</html>
