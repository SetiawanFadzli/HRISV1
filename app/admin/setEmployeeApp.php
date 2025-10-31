
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylistmeala.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Meal Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	clearCOOKIES();	
	
	
	
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	/*if($_POST["Add"]){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=setEmployee.php");
	}*/
	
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
		
	if($_GET["action"]=="edit"){	
		$mealgrp=$_GET['id'];
		// echo "m2 ".$mealgrp."<br/>";exit;
	
		setMyCookies("mealgrp", $mealgrp);	
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayattendancea.php';</script>";
	
	}
	
	if($_POST["Add"]){
		
		clearCOOKIES();		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=$_POST['count'];$i++){
				$id=$_POST["empid".$i];
				$mealgrup=$_POST['mealgrup'];
				$tview=$_POST['tview'];
				if($_POST["chk".$i] == "on"){
					// echo "84 =>".$id."<br/>";
					if($tview=="on"){
						$hasil=sql_query("UPDATE `tbempinfa` SET `mealid`='' where `empid`='$id'");
					}else{
						$hasil=sql_query("UPDATE `tbempinfa` SET `mealid`='$mealgrup' where `empid`='$id'");
					}
					
					if ($hasil){ 
						$yes++;						
						Log_User("Save", $hal, $id);
						echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
						</script>";
					}else{
						$no++;
					}
				}else{
					$S="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,1);
					
					if((strtolower($D['mealid'])=="") || (strtolower($D['mealid'])==strtolower($mealgrup))){
						// $hasil=sql_query("UPDATE `tbempinfa` SET `mealid`='' where `empid`='$id'");
					}
					echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
						</script>";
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
		clearMyCookies("mealgrp");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Employee</title>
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
		"paging": false,
		initComplete: function () {
			this.api().columns().every( function () {
				var column = this;
				
				
				column.data().unique().sort().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				} );
			} );
		}
	});
	
} );

function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function checkAll(varObj, varCount){
	// alert(varCount);
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+i);
		// alert(box);
		if (box != null){
			document.getElementById(varObj+i).checked = true;
			// if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}

function uncheckAll(varObj, varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+i);
		if (box != null){		
			document.getElementById(varObj+i).checked = false;	
			// if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">Employee List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=setEmployeeMeal.php&page=1">
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Divisi</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
						<input type="text" name="tview" value="<?php echo $_GET['view'];?>" style="display:none;"/>
						<?php
						
						$query="SELECT * FROM `tbsecapprovala` WHERE `id`='".$_GET['id']."'";
						// echo $query;
						$Q=sql_query($query);
						$i=0;
						$D_e=sql_fetch_array($Q,MYSQLI_ASSOC);
						$jum_attendee=explode(",",$D_e['attendee']);
						// echo count($jum_attendee);
						for($i=0;$i<=count($jum_attendee);$i++){
							
							$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$jum_attendee[$i]."'";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,1);
						?>
							<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $jum_attendee[$i];?>
								</td>
								<td width="174" align="Left" style="<?php echo $border4;?>">
									<?php echo $D['firstname']." ".$D['midname']." ".$D['lastname'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php
										list($dvid,$dvname)=explode(",",$D['divisionid']);
										echo $dvname;
									?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									<?php
										list($dpid,$dpname)=explode(",",$D['deptid']);
										echo $dpname;
									?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									<?php
										list($ctid,$ctname)=explode(",",$D['empcatid']);
										echo $ctname;
									?>
								</td>
								
							</tr>
							<?php
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="text" style="display:none" name="count" value="<?php echo $i;?>"/>
					<input type="text" style="display:none" value="<?php echo $_GET['id'];?>" name="mealgrup"/>
				</table>
			</td>
		</tr>
	</table>
	
	

</form>
</body>
</html>
