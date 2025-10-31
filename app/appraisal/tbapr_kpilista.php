<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbapr_kpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	$fndmenu=intval(array_search($menu,$_SESSION['arrmenu_'.$username]));
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Employee Performance Assessment";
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
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:".$uri."?menu=tbapr_kpia.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		header("location:".$uri."?menu=tbapr_kpilista.php");
		exit;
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbapr_kpia.php';</script>";
	}else if($_GET["action"]=="edit"){
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		clearMyCookies("form");
		setMyCookies("form", "request");
		$aprid=$_GET["id"];
		$empid=$_GET["empid"];
		echo "<script language='javascript'>window.location='{$uri}?menu=tbapr_kpia.php&action=edit&aprid=$aprid&empid=$empid'</script>";
	}else if($_POST["Delete"]){
		clearCOOKIES();
		$yes=0;$no=0;
			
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
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}

	$border1="border:1px solid #CCCCCC; border-right:0;";
	$border2="border:1px solid #CCCCCC;";
	$border3="border:1px solid #CCCCCC; border-top:0; border-right:0;";
	$border4="border:1px solid #CCCCCC; border-top:0;";
	$padding="padding-top:5px; padding-bottom:5px;";

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Performance Assessment</title>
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
</script>
</head>

<body>
<p class="title_top_content">KPI - Key Performance List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbapr_kpilista.php&page=1">
	<div>
	
	</div>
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
								<strong>KPI No</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Departement</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>KPI Name</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>KPI Descr</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Supervisor Name</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Evaluation Periode</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval Status</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Verification Status</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Download</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						if(strtolower(getMyCookies("keico_username"))=="everyone"){
							// echo "masuk sini";
							$id_aprisal_self=getMyCookies("keico_empid");
							$WH_APPRAISAL=" where `empid`='$id_aprisal_self' OR `empid` in (SELECT `empid` from `tbempinfa` WHERE `supervisor`='$id_aprisal_self')";
						}else{
							$WH_APPRAISAL="";
						}
						$S="SELECT * FROM `tbapredita`".$WH_APPRAISAL;
						// echo $S."<br/>";
						$Q=sql_query($S);
						$i=0;
						while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
							$i++;
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<a href="?menu=tbapr_kpilista.php&action=edit&id=<?php echo $D['aprid'];?>&empid=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['aprid'];?>
									<input type="hidden" name="trainingid<?php echo $i;?>" value="<?php echo $D['aprid'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo $D['name'];?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
										<?php
											if(stristr($D['divisionid'], ',') == TRUE) {
												$divx=explode(",",$D['divisionid']);
												$div=$divx[1];
											}else{
												$div=$D['divisionid'];
											}
											echo $div;
										?>
									
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										if(stristr($D['deptid'], ',') == TRUE) {
											$deptx=explode(",",$D['deptid']);
											$dept=$deptx[1];
										}else{
											$dept=$D['deptid'];
										}
										echo $dept;
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
										echo $D['aprname'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['aprdescr'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php 
										echo $D['spvname'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['durationid'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['spvaprov']=="c"){
											echo "Accept By ".$D['spvname'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['nextspvaprov']=="c"){
											echo "Accept By ".$D['nextspvname'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
									// if(($D['approved2']=="c") || ($D['approved']=="c")){
									?>
										<a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistappraisal_excel.php&id=<?php echo $D['aprid'];?>&empid=<?php echo $D['empid'];?> " target="_blank">
											<strong>Download</strong>
										</a>
									<?php
									// }
									?>
								</td>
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
	<?php
	if ($fnmc=='c'){
	?>
	<input type="submit" name="Add" id="Add" value="Add" onClick="window.location='<?php echo $uri; ?>?menu=tbapr_kpia.php'" class="button_Add">	
	<?php
	}
	
	if ($fnmd=='c'){
	?>
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbapr_kpilista.php'" class="button_delete">
	<?php
	}
	?>
</form>
</body>
</html>

<?php
function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
}
?>
