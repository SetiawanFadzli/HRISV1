
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	clearMyCookies("idForm");
	$valuemenu="tbtlistprintidcrad.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	$hal="Employee External";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistprintidcard.php");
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
	
	if($_POST['print']){
		$txtContent=$_POST['txtContent'];
		
		if(!file_exists("empid_report_printid_".$keico_username.".txt")){
			$fh = fopen("empid_report_printid_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_report_printid_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script>window.open('$uri?menu=rptempprintta.php','_blank');</script>";
		
		// header("location:".$uri."?menu=rptempprintta.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc");
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtprintidcard.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("idForm", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtuploadidcard.php';</script>";
	
	}
	
	if($_POST["delete"]){
		clearCOOKIES();
		
		$txtContent=$_POST['txtContent'];
		
		$Arr_ex=explode(",",$txtContent);
		$Arr_Uniq=array_unique($Arr_ex);
		$Juml_arr=max(array_keys($Arr_Uniq));
		$yes=0;$no=0;
			
		for($i = 1; $i <= intval($Juml_arr); $i++){
			$id=$Arr_Uniq[$i];
			$hasil=sql_query("delete from `tbtprintidcard` where `id`='$id'");
			
			if ($hasil){ 
				$yes++;						
				Log_User("Delete", $hal, $id);	
			}else{
				$no++;
			}
			
		}
		// exit;
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			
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
		clearMyCookies("skillidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee -&gt; Print Id</title>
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
				
				$("#hris_search").val("<?php echo $hris_search;?>");
				$("#hris_search").trigger("keyup");
			} );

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
			
			function inptotext(varCount){
				// alert(varCount);
				var T=document.getElementById(varCount).value;
				var Chk = document.getElementById(varCount).checked;
				// alert(Chk);
				var OldText=$('#txtContent').val().trim();
				var CHK2=OldText + "," + T
				
				if(Chk==true){
					document.getElementById("txtContent").value=CHK2;
				}else{
					var rep = OldText.replace(","+T, "");
					document.getElementById("txtContent").value=rep;
				}
			}
			
			function checkAll(varObj, varCount){
				// alert(varCount);
				for (i=1;i<=varCount;i++){
					if (document.getElementById(varObj+"("+i+")")){	
						var box=document.getElementById(varObj+"("+i+")").checked;
						// alert(box);
						
						if (box == false){
							// alert(box);
							document.getElementById(varObj+"("+i+")").checked = true;
							var chk = document.getElementById("id_"+i).value;	
							var OldText=$('#txtContent').val().trim();
							var CHK2=OldText + "," + chk;
							$('#txtContent').val(CHK2);
							
							
						}
					}
					var ty=1;
				}
			}

	function uncheckAll_ex(varObj, varCount){
		// alert('Tes');
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);
		/*
		for (i=1;i<=varCount;i++){
				
			var box=document.getElementById(varObj+"("+i+")").checked;
			// alert(box);
			if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
		*/
	}
			
		</script>
		<link href="style/table.css" rel="stylesheet" type="text/css">
	</head>

<body>
<p class="title_top_content">Print ID Card List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistprintidcard.php&page=1">
	
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="20" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Name</strong>
							</th>
							<th width="80" align="center" style="<?php echo $border1;?>">
								<strong>Template</strong>
							</th>
							<!--<th width="20" align="center" style="<?php echo $border1;?>">
								<strong>View</strong>
							</th>-->
						</tr>
					</thead>
					<tbody>
					<?php
						$query="SELECT * FROM `tbtprintidcard` ORDER BY id";	
						//echo "223 ".$query."<br/>";
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
							$Q_empid=sql_query($S_empid);
							$D_empid=sql_fetch_array($Q_empid,1);
							$fullname=$D_empid['firstname']." ".$D_empid['midname']." ".$D_empid['lastname'];
							
							$S_template="SELECT * FROM `tbtuploadidcard` WHERE `id`='".$D['templateid']."'";
							$Q_template=sql_query($S_template);
							$D_template=sql_fetch_array($Q_template,1);
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php
										// echo "291 =>".$_POST['txtContent']."<br/>";
										$Arr_ex=explode(",",trim($_POST['txtContent']));
										$Arr_Uniq=array_unique($Arr_ex);
										
										if(array_search($D['id'],$Arr_Uniq)==true){
											$ya_check="checked='checked'";
										}else{
											$ya_check="";
										}
									?>
								
									<input id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>" <?php echo $ya_check;?>  type="checkbox" name="chk_up<?php echo $i;?>" class="ckbox"/>
									
									<a href="?menu=tbtprintidcard.php&action=edit&id=<?php echo $D['id'];?>&empid=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
									<input type="text" style="display:none" id="id_<?php echo $i;?>" name="id_<?php echo $i;?>" value="<?php echo $D['id'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="200" align="center" style="<?php echo $border4;?>">
									<?php echo $fullname;?>
								</td>
								<td width="80" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D_template['formname'];
									?>
								</td>
								<!--<td width="100" align="center" style="<?php echo $border4;?>">
									<a class='iframe' href="settings.php?menu=viewimgidcard2.php&id=<?php echo $D['templateid'];?>&empid=<?php echo $D['empid'];?>" title="">
										<img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View card">
									</a>
								</td>-->
							</tr>
					<?php
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<textarea id="txtContent" name="txtContent" style="display:none">
	<!--<textarea id="txtContent" name="txtContent">-->
		<?php echo $_POST['txtContent'];?>
	</textarea>
	
	<table>
		<tr>
			<td>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>				
				
			</td>
			<td>
				<div onClick="uncheckAll_ex('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left;width:80%; ">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistprintidcard.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="delete" id="delete" value="delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistuploadidcard.php'" class="button_delete">
			</td>
			<td>
				<input type="submit" name="print" id="print" value="print" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistuploadidcard.php'" class="button_other">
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

