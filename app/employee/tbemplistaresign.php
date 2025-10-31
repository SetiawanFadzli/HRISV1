
<?php
error_reporting(0);
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbemplistaresign.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistaresign.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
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
	
	if(!isset($_GET["action"])){
		$_GET['action']="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_POST['import']){
		echo "82 <br/>";
		exit;
	}
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","rsign");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php&from=empresign'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["empid".$i];
				
				if(isset($_POST["chk".$i])){				
				}else{
					$_POST["chk".$i]="";
				}

				if($_POST["chk".$i] == "on"){					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					$hasil=sql_query("delete from `tbempinfa` where `empid`='$id'");
					
					if ($hasil){ 
						$yes++;
						
						save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$id);
						$hasil=sql_query("delete from `tbemppersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Master Employee AND Master Personal", $id);	
						}
						
						@unlink($r["imagedir"]);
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
<title>Employee -> Master Employee Resign</title>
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
});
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Resign Data List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistaresign.php&page=1">

<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">

</div>
<br />
<?php
	}
?>	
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
								<strong>User Id</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Resign</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Active</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					
					<?php	
							if(!isset($viewempstf)){
		$viewempstf="";
	}		
	if(!isset($viewempopr)){
		
		$viewempopr="";
	}
	if(!isset($viewemphl)){
		$viewemphl="";
	}
	if(isset($tfind)){	
	}else{
		$tfind="";
	}
	
	$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	if($r){
		$viewempstf=$r['viewempstf'];
		$viewempopr=$r['viewempopr'];
		$viewemphl=$r['viewemphl'];
	}

	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
		$company2="[tbempinfa].[companyid] LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$company2=Cek_Access_ListComp("[tbempinfa].[companyid]",$keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$division2=Cek_Access_ListDiv("[tbempinfa].[divisionid]",$keico_username);
	
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$dept2=Cek_Access_ListDept("[tbempinfa].[deptid]",$keico_username);
	
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$title2=Cek_Access_ListTitle("[tbempinfa].[titleid]",$keico_username);
	
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	$pos2=Cek_Access_ListPos("[tbempinfa].[positionid]");
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa` ";
	
	$FROM2="[dbo].[tbempinfa]";
	
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	$SQLNAME2="RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname])";

	$WHERE="((".$division.") AND (".$dept.")) AND ";
	$WHERE.="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%'  OR `tbempinfa`.`paygrpid` LIKE ";
	$WHERE.="'%$tfind%' OR `tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
	$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
	$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR `tbempinfa`.`taxid` LIKE '%$tfind%' OR `tbempinfa`.`jamsostek` LIKE '%$tfind%' OR `tbempinfa`.`paygrpid` LIKE '%$tfind%' OR `tbempinfa`.`currid` LIKE '%$tfind%')";
	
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

	$now=date("Y-m-d");
	// $WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
	$WHERE.=" and (`resigndate`<='$now' and `resigndate`<>'')";
	
	if(!isset($WHERE2)){
		$WHERE2="";
	}
	
	$WHERE2.=" and [empstsid] <>'3,Not Active'";
	
	if(empty($order)){
		$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		$order2="RTRIM(RTRIM([tbempinfa].[firstname]+ ' ' + [tbempinfa].[midname])+ ' '+ [tbempinfa].[lastname])";
		$sort="ASC";
	}else{
		switch ($order){
			case "empid":
				$order="`tbempinfa`.`empid`";
				$order2="[tbempinfa].[empid]";
				$sort=$sort;
				break;
			case "fullname":
				$order="`tbempinfa`.`firstname`";
				$order2="[tbempinfa].[firstname]";
				$sort=$sort;
				break;
			case "taxid":
				$order="`tbempinfa`.`taxid`";
				$order2="[tbempinfa].[taxid]";
				$sort=$sort;
				break;
			case "jamsostek":
				$order="`tbempinfa`.`jamsostek`";
				$order2="[tbempinfa].[jamsostek]";
				$sort=$sort;
				break;
			case "paygrpid":
				$order="`tbempinfa`.`paygrpid`";
				$order2="[tbempinfa].[paygrpid]";
				$sort=$sort;
				break;
			case "currid":
				$order="`tbempinfa`.`currid`";
				$order2="[tbempinfa].[currid]";
				$sort=$sort;
				break;
			case "companyid":
				$order="`tbempinfa`.`companyid`";
				$order2="[tbempinfa].[companyid]";
				$sord=$sort;
				break;
		}
	}
	
  	$query="select `tbempinfa`.`empid`,`tbempinfa`.`NIK`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`tbempinfa`.`divisionid`, INSTR(`tbempinfa`.`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`tbempinfa`.`deptid`, INSTR(`tbempinfa`.`deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`tbempinfa`.`positionid`, INSTR(`tbempinfa`.`positionid`,',') + 1) as `positionid`,  SUBSTRING(`tbempinfa`.`empcatid`, INSTR(`tbempinfa`.`empcatid`,',') + 1) as `empcatid`,  
			SUBSTRING(`tbempinfa`.`empstsid`, INSTR(`tbempinfa`.`empstsid`,',') + 1) as `empstsid`,
			`tbempinfa`.`taxid`,`tbempinfa`.`jamsostek`,`tbempinfa`.`bpjs`,`tbempinfa`.`resigndate`	
			 from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
			//echo $query;			
			$Q=sql_query($query);
			$i=0;
						
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$i++;
				
				?>
					<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									
									<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
									<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<a href="?menu=tbemplistaresign.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php
										echo $D['NIK'];//
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['fullname'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['divisionid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['deptid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['positionid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['empcatid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['maritalcid'];
										
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['resigndate'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['empstsid'];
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
	<a href="?menu=tbemplistresigna_excel.php">Export to Excel</a>
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<!--<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php&&action=add'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">-->
	
	<?php
	/*$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	
	$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, UserId, NIK,full name, date, Length, descr,removed");//
	$listview->print_list();*/

	?>
	<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<tr>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Import Data Insurance From MS. Excel</strong>
			</td>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
			</td>
		</tr>
		<tr > 
			<td width="30%" height="60" valign="center">
				<input style="width:550px" type="file" name="files" id="files" >
			</td>					
			<td width="30%" height="60" valign="center">
				<input type="submit" name="import" id="import" class="button_add" value="import" />
				<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
			</td>
			</tr>
	</table>
	
</form>
</body>
</html>
