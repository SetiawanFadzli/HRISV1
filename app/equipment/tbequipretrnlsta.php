<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tbequipretrnlsta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Return Equipment";

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipreturna.php");
		exit;
	}

	/*if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipretrnlsta.php");
		exit;
	}*/	
	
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipreturna.php&id=".$_GET['id']."'</script>";

	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Performance Assessment</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript">
$(document).ready( function () {
			
			$( "#datepicker" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker2" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			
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

function checkall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = true;
	}
}

function uncheckall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = false;
	}
}

function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["frmEMP"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipretrnlsta.php&action=delete'; 
			document.forms["frmEMP"].submit();
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">Returned Equipment List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmEMP" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipretrnlsta.php&page=1">
	
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
					
						<?php	
						$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
						$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
						$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
						$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
						$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
						// Pendifinisian variable pencarian	
						$FROM="`tbempinfa`";	
	
						//	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
						$SQLNAME=" CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
						$WHERE="((".$division.") AND (".$dept.")) ";
						$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
						
						if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
						}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
						}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
						}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
						}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
						}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
						}

						// akhir pendifinisian 
						// $WHERE.="and (`empstsid`<>'3,Not Active')";
						$now=date("Y-m-d");
						$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
						$query="select `empid`, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) ";
						$query.="As `fullname`, `positionid`, `divisionid`, `deptid`, `companyid` from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
									
						$Q=sql_query($query);
						$i=0;
						
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							
							if($D['empactive']=="Not Active"){
								$bgColor="Style='color:red;'";
							}else{
								$bgColor="";
							}
							
						
							?>
								<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										
										<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
										<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
										<a href="?menu=tbequipretrnlsta.php&action=edit&id=<?php echo $D['empid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
											echo $D['fullname'];//
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											list($posid,$posname)=explode(",",$D['positionid']);
											echo $posname;
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											list($divid,$divname)=explode(",",$D['divisionid']);
											echo $divname;
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											list($depid,$depname)=explode(",",$D['deptid']);
											echo $depname;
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
	
  <div class="quest">
    <?php  
	/*$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";	
	
//	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	$SQLNAME=" CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";

	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
	  	$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}else{		


	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
//		echo $WHERE;
	}

	// akhir pendifinisian
	$WHERE.="and (`empstsid`<>'3,Not Active')";
  	$query="select `empid`, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) ";
	$query.="As `fullname`, `positionid`, `divisionid`, `deptid`, `companyid` from ".$FROM." where ".$WHERE;
	
	
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("employee id, full name, position, division, department, company");
	$listview->print_list();*/

?>

</form>
</body>
</html>
