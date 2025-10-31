<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbemplistgradebpjs.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Grade";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbemplistgradebpjs.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbempgradebpjs.php';</script>";
	}
	
	if($_GET["action"]=="edit"){
		setMyCookies("gradeid", $_GET["id"]);	
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbempgradebpjs.php';</script>";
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
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["gradeid".$i];
				
				if($_POST["chk".$i] == "on"){
					
					$hasil=sql_query("delete from `tbempgradebpjs` where `gradeid`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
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
		clearMyCookies("gradeid");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Salary BPJS</title>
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
</script>
</head>

<body>
<p class="title_top_content">LIST Salary BPJS</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistgradebpjs.php&page=1">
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
								<strong>ID</strong>
							</th>
							
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Grade Name</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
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
								<strong>Default_sal</strong>
							</th>
							<!--
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Count Employee BPJSTK JHT</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Count Employee BPJSTK JP</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Count Employee BPJSTK KES</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Manage</strong>
							</th>-->
						</tr>
					</thead>
					<tbody>
						<?php
						// $WHERE="`tbpayattendance`.`transgrp` like '%$tfind%' or `tbpayattendance`.`strdesc` like '%$tfind%'";
						$WHERE="`tbempgradebpjs`.`gradeid` like '%$tfind%' or `tbempgradebpjs`.`gradename` like '%$tfind%' or `tbempgradebpjs`.`descr` ";
						$WHERE.="like '%$tfind%'";
						// $FROM="`tbpayattendance`";
						$FROM="`tbempgradebpjs`";
						// $query="select `transgrp`,`datefr`,`datetl`,`fixamount`,`strdesc` from ".$FROM." where ".$WHERE;
						$query="select `gradeid`,`gradename`,`datefr`,`datetl`,`ammount`,`descr`,`def_salary` from ".$FROM." where ".$WHERE;
						$Q=sql_query($query);
						$i=0;
						// echo $query;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
						?>
							<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<a href="?menu=tbemplistgradebpjs.php&action=edit&id=<?php echo $D['gradeid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<!--$query="select `gradeid`,`gradename`,`datefr`,`datetl`,`ammountfr`,`ammountl`,`descr`,`def_salary` from ".$FROM." where ".$WHERE;
								$listview->captionlist("ID, Grade Name, DateStart, DateEnd, AmmountStart, AmmountEnd, Descr, Default_sal");-->
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['gradeid'];?>
									<input type="hidden" name="gradeid<?php echo $i;?>" value="<?php echo $D['gradeid'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['gradename'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo $D['datefr'];?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['datetl'];
									?>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['ammount'];
									?>
								</td>
								
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['def_salary'];
									?>
								</td>
								<?php
									$SQ="SELECT Count(DISTINCT(`tbempgradebpjs_detail`.`empid`)) as `ttl` FROM `tbempgradebpjs_detail`
									WHERE `mul_bpjstk_jht`='".$D['gradeid']."'
									";
									
									$QQ=sql_query($SQ);
									$DQ=sql_fetch_array($QQ,1);
									
								?>
								<!--
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=viewEmployeeGradeBPJS.php&id=<?php echo $D['gradeid'];?>&view=on" title="">
										<?php
											echo $DQ['ttl'];
										?>
									</a>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=viewEmployeeGradeBPJS2.php&id=<?php echo $D['gradeid'];?>&view=on" title="">
										<?php
											$SQ="SELECT Count(DISTINCT(`tbempgradebpjs_detail`.`empid`)) as `ttl` FROM `tbempgradebpjs_detail`
											WHERE `mul_bpjstk_jp`='".$D['gradeid']."'
											";
											
											$QQ=sql_query($SQ);
											$DQ=sql_fetch_array($QQ,1);
											echo $DQ['ttl'];
										?>
									</a>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=viewEmployeeGradeBPJS3.php&id=<?php echo $D['gradeid'];?>&view=on" title="">
										<?php
											$SQ="SELECT Count(DISTINCT(`tbempgradebpjs_detail`.`empid`)) as `ttl` FROM `tbempgradebpjs_detail`
											WHERE `mul_bpjs_kes`='".$D['gradeid']."'
											";
											
											
											$QQ=sql_query($SQ);
											$DQ=sql_fetch_array($QQ,1);
											echo $DQ['ttl'];
										?>
									</a>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=setEmployeeGradeBPJS.php&id=<?php echo $D['gradeid'];?>" title="">
										Set To Employee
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
	
	<input type="submit" name="Add" id="Add" value="Add" onClick="#" class="button_Add">	
	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="#" class="button_delete">
	


<?php
  	// Pendifinisian variable pencarian	
	/*$FROM="`tbempgradebpjs`";	
	$WHERE="`tbempgradebpjs`.`gradeid` like '%$tfind%' or `tbempgradebpjs`.`gradename` like '%$tfind%' or `tbempgradebpjs`.`descr` ";
	$WHERE.="like '%$tfind%'";
	// akhir pendifinisian
	
  	$query="select `gradeid`,`gradename`,`datefr`,`datetl`,`ammountfr`,`ammountl`,`descr`,`def_salary` from ".$FROM." where ".$WHERE;
	// echo $query;
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("gradeid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("ID, Grade Name, DateStart, DateEnd, AmmountStart, AmmountEnd, Descr, Default_sal");
	$listview->print_list(); */
?>
</form>
</body>
</html>
