
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistannualleave.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Annual Leave";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistannualleave.php");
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
		setMyCookies("amountlvatts", "");
		setMyCookies("yearlvatts", "");
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtannualleave.php';</script>";
	
	}else if($_GET["action"]=="edit"){
		//echo "61 ".$_GET["yr"]."<br/>";exit;
		setMyCookies("yearlvatts", $_GET["yr"]);
		setMyCookies("amountlvatts", $_GET["lvr"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtannualleave.php';</script>";
	
	}else if($_POST["Delete"]){ //if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			$yearlvx=explode(",",$_POST["txtContent"]);
			$txtc=$_POST["txtContent"];

			for($i=1; $i <= count($txtc);$i++){
				$yearlv=$yearlvx[$i];

				//sebelum hapus cek dulu di hostory ada tidak jika ada tdk bole delete
				$ann="Select yearlv from tbempleavehis WHERE yearlv='$yearlv'";
				$ada=sql_query($ann);
				$jum=sql_num_rows($ada);
				if($jum>0){
					echo "<script language='javascript'>alert('Delete Canceled, Data is still in use ...!');</script>";					
				}else{
					$sqr="DELETE FROM `tbtannualleave` WHERE `yearlv`='$yearlv'";
					//echo "83 ".$sqr."<br/>";exit;
					$hasil=sql_query($sqr);
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $yearlv);	
					}else{
						$no++;
					}
				}
			}//
			
			if($yes>0 || $no>0){
				$page=1;
				echo '<script language="javascript">alert("Delete process: '.$yes.' success, '.$no.' fail");window.close();</script>';	
				//$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			}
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
		setMyCookies("amountlvatts", "");
		clearMyCookies("amountlvatts");
		setMyCookies("yearlvatts", "");
		clearMyCookies("yearlvatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -&gt; Annual Leave Employee</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php $grabber= setScriptPayroll();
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
				"order": [[ 1, "asc" ]]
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


	function checkAllb(varObj, varCount) {
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContentb').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContentb').val(CHK2);
				}
			}
			var ty = 1;
		}
	}
	function uncheckAllb(varObj, varCount) {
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
	
	function inptotextb(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContentb').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContentb").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContentb").value = rep;
		}
	}
		
</script>
</head>

<body>
<p class="title_top_content">ANNUAL LEAVE LIST</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistannualleave.php&page=1">
<div id='container'>
	<div class="modal-body" class="modal-body" style="width:900px;height:400px; overflow:auto;">
		<table id="lookup" class="table table-bordered table-hover table-striped">
			<thead>
				<tr>
					<th width="50px">Action</th>
					<th>Annual Leave</th>
					<th>Year</th>									
					<th>Description</th>
					
				</tr>
			</thead>
			<tbody>
				<?php
				$i=0;
				
				$FROM="`tbtannualleave`";	
				$WHERE="(`tbtannualleave`.`amountlv` like '%$tfind%' or `tbtannualleave`.`descr` like '%$tfind%' or `tbtannualleave`.`yearlv` ";
				$WHERE.="like '%$tfind%')";
				if($order=="id") $ORDER="`tbtannualleave`.`amountlv`";
				if($order=="descr") $ORDER="`tbtannualleave`.`descr`";
				if($order=="year") $ORDER="`tbtannualleave`.`yearlv`";
				if(!empty($ORDER)){ 
					$ORDER=" ORDER BY ".$ORDER." ".$sort;
				}else{
					$ORDER=" ORDER BY `yearlv` DESC";
				}
				
				$query="SELECT amountlv,yearlv,descr FROM ".$FROM." WHERE ".$WHERE.$ORDER;	
				//echo "249 ".$query."<br>";
				$sql = sql_query ($query);
				while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr >
						<td ">
							<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['yearlv'];?>"/>
							<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['yearlv'];?>" style="display:none;"/>
							
							<a href="?menu=tbtlistannualleave.php&action=edit&yr=<?php echo $key['yearlv'];?>&lvr=<?php echo $key['amountlv'];?>">
								<img src="image/edit.gif" width="18">
							</a>
						</td>
						<td><?php echo $key['amountlv']; ?></td>
						<td><?php echo strtoupper($key['yearlv']); ?></td>										
						<td><?php echo strtoupper($key['descr']); ?>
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
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
				</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbtlistannualleave.php&&action=add'">	
			</td>
				<td style="width:10px">
				</td>
				<td>	
					<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistannualleave.php'" class="button_delete">
				</td>
				
			</tr>
		</table>
				
<?php
 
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
<?php } ?>
</form>
</body>
</html>
