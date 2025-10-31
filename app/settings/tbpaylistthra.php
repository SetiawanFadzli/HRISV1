<?php
	include "function_file/function_getsys.php";

	getSystem();

    $companyids	=	getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu	=	"tbpaylistthra.php";
	$fndmenu	=	intval(@array_search($valuemenu,$arrmenu));
    $module		=	"Payroll";
    $menu		=	"Bonus Table";
	clearMyCookies("thrgrp");
		clearMyCookies("datepay");
		clearMyCookies("leveltrk");
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistthra.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaythra.php'</script>";
	}else if($_GET["action"]=="edit"){
		list($id,$id2)	=	explode(" ",$_GET["id"]);
		
		setMyCookies("thrgrp", $_GET["id"]);
		
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaythra.php'</script>";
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
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id	=	$txtContent[$i];
			
				// if($_POST["chk".$i] == "on"){
					
					$hasil	=	sql_query("delete from `tbpaythra` where `idx`='$id'");
					$hasil2	=	sql_query("delete from `tbpaymultithra` where `idx_thr`='$id'");
					// echo "delete from `tbpaythra` where `thrgrp`='$thrgrp' and `datepay`='$datepay' and `leveltrk`='$leveltrk'";
					if ($hasil){
						$yes++;

                        Log_User($module, $menu, $keico_username, "Delete", $id . "-" . $id2 . "-" . $id3);
					}else{
						$no++;

                        $msg	=	" &bull; Delete <strong>\"$id\"</strong> fail, Query no respawn.";
					}
				// }	
			}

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
		clearMyCookies("datefr");
        clearMyCookies("datetl");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		clearMyCookies("month");
		clearMyCookies("year");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> THR Table</title>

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
		<p class="title_top_content">THR List</p>
		<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistthra.php&page=1">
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
									<strong>THR Group</strong>
								</th>
								<th width="174" align="center" style="<?php echo $border1;?>">
									<strong>Date Pay</strong>
								</th>
								<th width="181" align="center" style="<?php echo $border1;?>">
									<strong>Description</strong>
								</th>

								<th width="181" align="center" style="<?php echo $border1;?>">
									<strong>Count Employees</strong>
								</th>
								
								<th width="185" align="center" style="<?php echo $border1;?>">
									Manage
								</th>
							</tr>
						</thead>
						<tbody>
							<?php
							

							$FROM="`tbpaythra`";
							$WHERE=" WHERE  `thrgrp` like '%$tfind%' or `strdesc` like '%$tfind%'";
							$query="select `thrgrp`, `datepay`,`strdesc`, `leveltrk`, `idx` from ".$FROM.$WHERE." ORDER BY thrgrp,datepay DESC";


							$Q=sql_query($query);
							$i=0;
							// echo $query;
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
							?>
								<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<!--<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)"  onClick="inptotext(this.id);" value="<?php echo $D['idx'];?>"/>-->
										<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['idx'];?>"/>
										<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['idx'];?>" style="display:none;"/>
										
										<a href="?menu=tbpaylistthra.php&action=edit&id=<?php echo $D['idx'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td  style="<?php echo $padding.';'.$border4;?>">
										<?php echo $D['thrgrp'];?>
										<input type="hidden" name="thrgrp<?php echo $i;?>" value="<?php echo $D['thrgrp'];?>"/>
									</td>
									<td width="174" align="center" style="<?php echo $border4;?>">
										<?php echo date('d-M-Y',strtotime($D['datepay']));?>
									</td>									
									<td width="185" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['strdesc'];
										?>
									</td>
									<?php
										$SQ="SELECT Count(`paythrid`) AS `ttl` FROM `tbempinfa` WHERE `paythrid`='".$D['thrgrp']."'";
										$QQ=sql_query($SQ);
										$DQ=sql_fetch_array($QQ,1);
									?>
									<td width="185" align="center" style="<?php echo $border1;?>">
										<a class='iframe' href="settings.php?menu=setEmployeeTHR.php&id=<?php echo $D['thrgrp'];?>&view=on" title="">
										<?php
											echo $DQ['ttl'];
										?>
										</a>
									</td>
									<td width="185" align="center" style="<?php echo $border1;?>">
										<a class='iframe' href="settings.php?menu=setEmployeeTHR.php&id=<?php echo $D['thrgrp'];?>" title="">
											Set To Employee
										</a>
									</td>
								</tr>
								<?php
							}
						?>
						</tbody>
						<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</table>
				</td>
			</tr>
		</table>
		<table>
			<tr>
				<td>
					<input type="button" name="Add" id="Add" value="Add" onClick="window.location='settings.php?menu=tbpaylistthra.php&&action=add'" class="button_Add">	
				</td>
				<td>
					<input type="submit" name="Delete"  id="Delete" value="Delete" onClick="window.location='settings.php?menu=tbpaylistthra.php" class="button_delete">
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
		
		<!--<input type="submit" name="Delete" id="Delete" value="Delete" onClick="#" class="button_delete">-->
		
		
		</form>
</body>
</html>
