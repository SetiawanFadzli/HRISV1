
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylisttransa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Transport Allowance";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylisttransa.php");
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
		
	if($_POST["Add"]){
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaytransa.php';</script>";
	}else if($_GET["action"]=="edit"){		
		setMyCookies("grptrans", $_GET["id"]);	
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaytransa.php';</script>";
	}
	
	if($_POST["Delete"]){
		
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
				$id	=	$txtContent[$i];
				
				// if($_POST["chk".$i] == "on"){
					
					$hasil=sql_query("delete from `tbpaytransa` where `transid`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				// }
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
		clearMyCookies("grptrans");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Transport Allowance</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(document).ready( function () {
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
	
	$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
} );
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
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
<p class="title_top_content">Transport Allowance List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylisttransa.php&page=1">
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Group Transport</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>DateStart</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>DateEnd</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Ammount</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Descr</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Default_Transport</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Count Employee</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								Manage
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$FROM="`tbpaytransa`";	
	$WHERE="`tbpaytransa`.`transid` like '%$tfind%' or `tbpaytransa`.`transgrp` like '%$tfind%' or `tbpaytransa`.`descr` ";
	$WHERE.="like '%$tfind%'";
	// akhir pendifinisian
	
  	$query="select `transid`,`transgrp`,`datefr`,`datetl`,`fixamount`,`descr`,`def_transa` from ".$FROM." where ".$WHERE;
						$Q=sql_query($query);
						$i=0;
						// echo $query;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
						?>
							<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
									<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['transid'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['transid'];?>" style="display:none;"/>
									<a href="?menu=tbpaylisttransa.php&action=edit&id=<?php echo $D['transid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['transgrp'];?>
									<input style="display:none" name="transid<?php echo $i;?>" value="<?php echo $D['transid'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['datefr'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo $D['datetl'];?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['fixamount'];
									?>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['def_transa'];
									?>
								</td>
								<?php
									$SQ="SELECT Count(`transportid`) AS `ttl` FROM `tbempinfa` WHERE `transportid`='".$D['transid']."'";
									// echo "253 =>".$SQ."<br/>";
									$QQ=sql_query($SQ);
									$DQ=sql_fetch_array($QQ,1);
								?>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=setEmployeeTrans.php&id=<?php echo $D['transid'];?>&view=on" title="">
									<?php
										echo $DQ['ttl'];
									?>
									</a>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=setEmployeeTrans.php&id=<?php echo $D['transid'];?>" title="">
										Set To Employee
									</a>
								</td>
							</tr>
							<?php
						}
					?>
					</tbody>
					<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td>
				<input type="submit" name="Add" id="Add" value="Add" onClick="#" class="button_Add">	
			</td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="#" class="button_delete">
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
	</table>
<?php
  	// Pendifinisian variable pencarian	
	/*$FROM="`tbpaytransa`";	
	$WHERE="`tbpaytransa`.`transid` like '%$tfind%' or `tbpaytransa`.`transgrp` like '%$tfind%' or `tbpaytransa`.`descr` ";
	$WHERE.="like '%$tfind%'";
	// akhir pendifinisian
	
  	$query="select `transid`,`transgrp`,`datefr`,`datetl`,`fixamount`,`descr` from ".$FROM." where ".$WHERE;
	
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("transid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("ID, Group Transport, DateStart, DateEnd, Ammount, Descr");
	$listview->print_list(); */
?>
</form>
</body>
</html>
