
<?php
	include "function_file/function_getsys.php";

	getSystem();

    $companyids	=	getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu	=	"tbpaylistbonusa.php";
	$fndmenu	=	intval(@array_search($valuemenu,$arrmenu));
    $module		=	"Payroll";
    $menu		=	"Bonus Table";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistbonusa.php");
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
		$order	=	getMyCookies("order");
		$sort	=	getMyCookies("sort");
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaybonusa.php'</script>";
	}else if($_GET["action"]=="edit"){	
		clearCOOKIES();	
		setMyCookies("bonusgrp", $_GET["id"]);
		setMyCookies("datepay", $_GET["datepay"]);
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaybonusa.php'</script>";
	}else if($_POST["Delete"]){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){
				$authorized	=	1;
			}else{
				$authorized	=	0;
			}
		}else{
			$authorized	=	0;
		}
		
		if ($authorized==1){
			$yes	=	0;
			$no		=	0;
			//list($id,$id2)	=	explode(" ",$_POST["monthpay".$i]);
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id=explode("^_^",$txtContent[$i]);
				
				//$hasil=sql_query("delete from `tbpaybonusa` where `month`='$id' and `year`='$id2'");				
				$hasil=sql_query("delete from `tbpaybonusa` where `bonusgrp`='$id[0]' and `datepay`='$id[1]'");
				if ($hasil){ 
					$yes++;						
					Log_User("Delete", $hal, $id[0]);	
				}else{
					$no++;
				}
				
			}
			$yes=$yes-1;


            if($yes > 0 || $fail > 0){
                $msg	=	"Yes : $yes<br />No : $no<br />";

                if($no > 0) {
					$msg.="Details Process:<br />" . $msg;
				}
            }
		}else{
			$msg	=	"You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind	=	$_POST["tfind"];
		$order	=	"";
		$sort	=	"";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind	=	getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){		
		clearMyCookies("bonusgrp");
		clearMyCookies("datepay");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Bonus Table</title>

<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php 
$grabber= setScriptPayroll();
echo $grabber;
?>

<script language="javascript">
function clickIMG(linkdirect){
	window.location=linkdirect;
}

$(function () {			
	$('#lookup').DataTable({
		
		}
	);
});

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
</script>
</head>
	<body>
		<p class="title_top_content">Bonus List</p>
		<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistbonusa.php&page=1">
			<div class="modal-body">
				<table id="lookup" class="table table-bordered table-hover table-striped">
					<thead>
						<tr>
							<th>Action</th>
							<th>Bonus Group</th>
							<th>Date Pay</th>	
						</tr>
					</thead>
					<tbody>
						<?php
						$i=0;
						
						// Pendifinisian variable pencarian	
						$FROM="`tbpaybonusa`";						
						$query="select `bonusgrp`, `datepay` from ".$FROM;

						$sql = sql_query ($query);
						while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
							$i++;
							?>
							<tr class="pilih" data-empid="<?php echo $key['bonusgrp']; ?>">
								<td>
									<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['bonusgrp'];?>^_^<?php echo $key['datepay'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['bonusgrp'];?>" style="display:none;"/>
									
									<a href="?menu=tbpaylistbonusa.php&action=edit&id=<?php echo $key['bonusgrp'];?>&datepay=<?php echo $key['datepay'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td><?php echo $key['bonusgrp']; ?></td>
								<td><?php echo date('d-M-Y',strtotime($key['datepay'])); ?></td>										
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
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbpaylistbonusa.php&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistlanga.php'" class="button_delete">
			</td>
			
			<td>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
		</tr>
	</table>
		</form>
</body>
</html>
