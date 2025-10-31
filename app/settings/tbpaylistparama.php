<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";

	getSystem();
	
	$valuemenu="tbpaylistparama.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Cutt OFF";
		
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistparama.php");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayparama.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("taxid", $_GET["id"]);
		setMyCookies("datefr", $_GET["datefr"]);
		setMyCookies("datetl", $_GET["datetl"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayparama.php'</script>";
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
				$pecahtxtcontent=explode("^_^",$txtContent[$i]);
				$id=$pecahtxtcontent[0];
				$datefr = $pecahtxtcontent[1];
				$datetl=$pecahtxtcontent[2];
				// if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbpayparama` where `taxarea`='$id' and `datefr`='$datefr' and `datetl`='$datetl'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				// }	
			}
			$yes=$yes-1;
			$page=1;
			if (empty($dat)){
				$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			}else{ $msg = $msg1;}
			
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
		clearMyCookies("taxid");
		clearMyCookies("datefr");
		clearMyCookies("datetl");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> PPh21 Parameter</title>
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
<p class="title_top_content">Group PPh21 Parameter List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistparama.php&page=1">
	<div id='container'>
		<div class="modal-body">
			<table id="lookup" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th>Group Tax</th>
						<th>Description</th>	
						<th>Date From</th>	
						<th>Date Until</th>	
					</tr>
				</thead>
				<tbody>
					<?php
					$i=0;
					
					$FROM="`tbpayparama`";	
					$WHERE="( `tbpayparama`.`datefr` like '%$tfind%' or `tbpayparama`.`datetl` like '%$tfind%' or `tbpayparama`.`desc` ";	
					$WHERE.="like '%$tfind%' or `tbpayparama`.`taxarea` like '%$tfind%' or `tbpayparama`.`city` like '%$tfind%' or ";
					$WHERE.="`tbpayparama`.`province` like '%$tfind%')";
					// akhir pendifinisian
					
					$query="select `taxarea`, `desc`, `datefr`, `datetl` from ".$FROM." where ".$WHERE;
	
					$sql = sql_query ($query);
					while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
						$i++;
						?>
						<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
						dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" divisionid="<?php echo $key['divisionid']; ?>">
							<td>
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['taxarea'];?>^_^<?php echo $key['datefr'];?>^_^<?php echo $key['datetl'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['taxarea'];?>" style="display:none;"/>
								
								<a href="?menu=tbpaylistparama.php&action=edit&id=<?php echo $key['taxarea'];?>&datefr=<?php echo $key['datefr'];?>&datetl=<?php echo $key['datetl'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['taxarea']; ?></td>
							<td><?php echo $key['desc']; ?></td>										
							<td><?php echo $key['datefr']; ?></td>										
							<td><?php echo $key['datetl']; ?></td>										
							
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
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbpaylistparama.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistparama.php'" class="button_delete">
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
	// Pendifinisian variable pencarian	
	/*$FROM="`tbpayparama`";	
	$WHERE="( `tbpayparama`.`datefr` like '%$tfind%' or `tbpayparama`.`datetl` like '%$tfind%' or `tbpayparama`.`desc` ";	
	$WHERE.="like '%$tfind%' or `tbpayparama`.`taxarea` like '%$tfind%' or `tbpayparama`.`city` like '%$tfind%' or ";
	$WHERE.="`tbpayparama`.`province` like '%$tfind%')";
	// akhir pendifinisian
	
  	$query="select `taxarea`, `desc`, `datefr`, `datetl` from ".$FROM." where ".$WHERE;
	
	if($order == "") $order="`desc` ASC, `datefr` DESC, `datetl`"; $sort="DESC";
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "taxarea", "datefr" => "datefr", "datetl" => "datetl"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Group Tax, Description, Date From, Date Until");
	$listview->print_list(); */
?>
</form>
</body>
</html>
