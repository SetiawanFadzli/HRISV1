
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbseclistapprovala.php";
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
		
		header("location:".$uri."?menu=tbseclistapprovala.php");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		// echo "masuk";exit;
		echo "<script language='javascript'>window.location='".$uri."?menu=tbsecapprovala.php';</script>";
	
	}
	
	if($_POST["Delete"]){
		clearCOOKIES();
		// echo "66";
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["idx_data".$i];
				// echo "77 =>".$_POST["idx_data".$i]."<br/>";
				// echo "77 =>".$id."<br/>";
				if($_POST["chk".$i] == "on"){					
					
					
					$hasil=sql_query("delete from `tbsecapprovala` where `id`='$id'");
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
	}
	
	function clearCOOKIES(){
		clearMyCookies("idx_data");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin -> Setting Approval</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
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

$(function() {
			
	$('#myTable').DataTable({
		"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		"oSearch": {
            "bSmart": false, 
            "bRegex": true,
            "sSearch": ""                
        },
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

});

function checkAll(varObj, varCount) {
		// alert(varCount);
		for (i = 0; i <= varCount; i++) {
			if (document.getElementById(varObj + i )) {
				var box = document.getElementById(varObj + i).checked;
				// alert(box);

				if (box == false) {
					// alert(box);
					document.getElementById(varObj +  i ).checked = true;
					// var chk = document.getElementById("empid_up" + i).value;
					// alert(chk);
					// var OldText = $('#txtContent').val().trim();
					// var CHK2 = OldText + "," + chk;
					// $('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		// alert('tes');
		for (i = 0; i <= varCount; i++) {
			if (document.getElementById(varObj + i )) {
				var box = document.getElementById(varObj + i).checked;
				// alert(box);

				if (box == true) {
					// alert(box);
					document.getElementById(varObj +  i ).checked = false;
					// var chk = document.getElementById("empid_up" + i).value;
					// alert(chk);
					// var OldText = $('#txtContent').val().trim();
					// var CHK2 = OldText + "," + chk;
					// $('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}
	}

</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Seting List Approval</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="?menu=tbseclistapprovala.php">
	<br />
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">							
							<th align="center"><strong>Action</strong></th>
							<th align="center"><strong>Type</strong></th>
							<th align="center" style="display:none"><strong>Attendee</strong></th>
							<th align="center"><strong>Approval 1</strong></th>
							<th align="center"><strong>Approval 2</strong></th>							
						</tr>
					</thead>
					<tbody>
						<?php
						$query="SELECT * FROM `tbsecapprovala` ORDER BY `type`";
						$mysql=sql_query($query);
		
						while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
							$n++;
					?>
							<tr  id="tr_<?php echo $i;?>">
								<input type="hidden" name="idx_data<?php echo $n;?>" value="<?php echo $r['id'];?>"/>
								<td style="width:3px" align="center" valign="top">
									<a href="?menu=tbsecapprovala.php&&id=<?php echo $r['id'];?>"><img src="image/edit.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></a>
									<input type="checkbox" id="chk<?php echo $n;?>" name="chk<?php echo $n;?>">
								</td>								
								<td align="left" valign="top"><?php echo $r['type'];?></td>
								
								<td align="center" style="display:none">
									<a class='iframe' href="admin.php?menu=setEmployeeApp.php&id=<?php echo $r['id'];?>&view=on" title="">
										<?php 
										$arr_attendee_ex=explode(",",$r['attendee']);
										echo count($arr_attendee_ex);
										?>
									</a>
								</td>								
								<td align="center"><?php echo $r['approval1'];?></td>
								<td align="center"><?php echo $r['approval2'];?></td>								
							</tr>
					<?php
						}
					?>
					</tbody>
						<tfoot>
							<tr bgcolor="#F3F3F3">
								<th width="50" height="30" align="center" style="<?php echo $border1;?>">
									<strong>Action</strong>
								</th>
								
								<th width="100" align="center" style="<?php echo $border1;?>">
									Type
								</th>
								<th width="100" align="center" style="display:none">
									Attendee
								</th>
								<th width="100" align="center" style="<?php echo $border1;?>">
									<strong>Approval 1</strong>
								</th>
								<th width="100" align="center" style="<?php echo $border1;?>">
									<strong>Approval 2</strong>
								</th>
							</tr>
						</tfoot>
					
					<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
				</table>
				<table>
					<tr>
						<td>
							
						</td>
						<td width="50px">
							<div onClick="checkAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
								<img src='image/check.jpg' width='15' align='top' />
							</div>	
							Check All
						</td>
						<td width="80px">
							<div onClick="uncheckAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
								<img src='image/uncheck.gif' width='14' align='top' />
							</div>
							Uncheck All
						</td>
						<td></td><td></td><td></td><td></td>
						<td>
							<input type="button" class="button_add" value="       Add       " name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbseclistapprovala.php&&action=add'" />
						</td>
						<td></td><td></td><td></td><td></td>
						<td>						
							<input type="submit" class="button_delete" value="       Delete       " name="Delete" id="Delete"  onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta_eval.php'" >
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</form>
</body>
</html>
