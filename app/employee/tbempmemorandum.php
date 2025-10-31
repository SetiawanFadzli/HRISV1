
<?php
	error_reporting(0);
	include "function_file/function_CekAccess.php";
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbempmemorandum.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	//buat dapetin company..
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	clearMyCookies("code");
	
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
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempmemorandum.php");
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
	
		
	if($_GET["action"]=="add"){
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempmemoranduma.php'</script>";
	
	}else if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempmemoranduma.php&action=edit&empid=".$_GET['empid']."&nomemo=".$_GET['nomemo']."'</script>";
	
	}else if($_POST["Delete"]){
		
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
				list($empid,$nomemo)=explode("^_^",$txtContent[$i]);
				// $id=$txtContent[$i];
				
				if(isset($_POST["chk".$i])){				
				}else{
					$_POST["chk".$i]="";
				}

				// if($_POST["chk".$i] == "on"){
					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					/*$S="delete from `tbempinfa` where `empid`='$id'";
					echo "133=>".$S."<br/>";
					exit;*/
					// echo "131=>"."delete from `tbempmemorandum` where `empid`='$empid' AND `nomemo`='$nomemo'";
					
					$hasil=sql_query("delete from `tbempmemorandum` where `empid`='$empid' AND `nomemo`='$nomemo'");
					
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
				// }
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}/*else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}*/
	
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
<title>Employee -> Master Employee</title>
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
		"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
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

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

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
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);
		/*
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
		*/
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
</script>
</head>

<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Memorandum List</div>
	<?php 
	if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";
	?>
	<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempmemorandum.php&page=1">
		<table width="1200" border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td height="30" colspan="3">
					<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
						<thead>
							<tr bgcolor="#F3F3F3">
								<th width="50" height="30" align="center" style="<?php echo $border1;?>">
									<strong>Action</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>USER ID</strong>
								</th>
								
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Full name</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>division</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>department</strong>
								</th>
								<th width="100" align="center" style="<?php echo $border2;?>">
									<strong>No Memo</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Jenis Memo</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Tanggal</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Isi</strong>
								</th>
							</tr>
						</thead>
						<tbody>
							<?php
							
							// if ($arrmenuwrt[$fndmenu]=="c"){
							$comp= explode(",",$companyids);
							$i=1;
					
							if (!empty($companyids)){
								$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
							}else{
								$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
							}
							
							
							
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
							
							// echo "278 =>".$division."<br/>";
							
							$FROM="`tbempmemorandum` INNER JOIN `tbempinfa` on `tbempmemorandum`.`empid` =`tbempinfa`.`empid`";		// Pendifinisian variable pencarian	
							$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
							
							if(!isset($_GET["spdate"])){
								$_GET["spdate"]="";
							}
							
							if($_GET["spdate"] != ""){
								$filterDate="AND `tbempmemorandum`.`tgl` = '" . $_GET["spdate"] . "'";	
							}else{
								$filterDate="";	
							}
							
							if(!isset($_GET["descr"])){
								$_GET["descr"]="";
							}
							
							if($_GET["descr"] != ""){
								$filterValue="AND `tbempmemorandum`.`isi` = '" . $_GET["descr"] . "'";	
							}else{
								$filterValue="";	
							}
							
							if(!isset($viewallemployee)){
								$viewallemployee="";
							}
							
							if(!isset($viewnotcomplete)){
								$viewnotcomplete="";
							}
							if(!isset($tfind)){
								$tfind="";
							}
							
							if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){		
								if($filterDate == "" && $filterValue == ""){	
									$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
									$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
											OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
											'%$tfind%')";
								} else {
									$VALUE="{$filterDate} {$filterValue}";
									$WHERE.=substr($VALUE, 3, strlen($VALUE));
								}
							} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
								// echo "320 <br/>";
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";	
								
								if($filterDate == "" && $filterValue == ""){
									$WHERE.=" AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
									$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
											OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
											'%$tfind%')";
								} else {
									$WHERE.="{$filterDate} {$filterValue}";
								}
							} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){
								// echo "336 <br/>";
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";
								
								if($filterDate == "" && $filterValue == ""){
									$WHERE.=" AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
									$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
											OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
											'%$tfind%') {$filterDate} {$filterValue}";
								} else {
									$WHERE.="{$filterDate} {$filterValue}";
								}
							}else{
								// echo "352 <br/>";
								
								
								if($keico_username=="everyone"){
									$WHERE="(`tbempinfa`.`empid` = '".getMyCookies("keico_empid")."' ) ";
								}else{
									$WHERE="((".$company.") AND (".$division.") AND (".$dept.")) ";
								}
								
								if($filterDate == "" && $filterValue == ""){
									// echo "356 <br/>";
									$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
									$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' OR 
											`tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE '%$tfind%' 
											OR `tbempmemorandum`.`tgl` LIKE '%$tfind%' OR `tbempmemorandum`.`isi` LIKE '%$tfind%')";
									
									// echo "364 =>".$WHERE."<br/>";
									
								} else {
									// echo "364 <br/>";
									$WHERE.="{$filterDate} {$filterValue}";
								}
							}
					
							if (strtolower($tfind)=="pending"){
								$WHERE.= " OR `tbempmemorandum`.`approved`=''";
							}elseif ((strtolower($tfind)=="accept")){
								$WHERE.= " OR `tbempmemorandum`.`approved`='c'";
							}elseif ((strtolower($tfind)=="reject")){
								$WHERE.= " OR `tbempmemorandum`.`approved`='u'";
							}elseif ((strtolower($tfind)=="")){
								$WHERE.= "";	
							}	
					
							if(!empty($WHERE)) $WHERE=" where  ".$WHERE;

							if(isset($_GET['Mainfill'])){
								$WHERE="WHERE `flag`='1'";
							}else{
								$WHERE=$WHERE;
							}
							
							if($order == "") $order="`tbempmemorandum`.`nomemo` ASC";
							
							$query="select `tbempmemorandum`.`nomemo`,`tbempmemorandum`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', 
							`tbempinfa`.`midname`, ' ' , `tbempinfa`.`lastname`) As `fullname`,  `tbempmemorandum`.`jenismemo`, 
							`tbempmemorandum`.`tgl`, `tbempmemorandum`.`isi`, `tbempmemorandum`.`flag2` FROM ".$FROM.$WHERE;
						
							$Q=sql_query($query);
							$i=0;
						
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
								
								if($D['empactive']=="Not Active"){
									$bgColor="Style='color:red;'";
								}else{
									$bgColor="";
								}
								
								$s_infa="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
								$q_infa=sql_query($s_infa);
								$d_infa=sql_fetch_array($q_infa,1);
								
								$pecah_division=explode(",",$d_infa['divisionid']);
								$division=$pecah_division[1];
								
								$pecah_deptid=explode(",",$d_infa['deptid']);
								$dept=$pecah_deptid[1];
								?>
								<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['nomemo'];?>"/>
										<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['nomemo'];?>" style="display:none;"/>
										<a href="?menu=tbempmemorandum.php&action=edit&empid=<?php echo $D['empid'];?>&nomemo=<?php echo $D['nomemo'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['fullname'];//
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $division;
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $dept;
										?>
									</td>
									<td width="100" align="center" style="<?php echo $border2;?>">
										<?php
											echo $D['nomemo'];
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['jenismemo'];
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['tgl'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['isi'];
										?>
									</td>
								</tr>
								<?php
							}
							?>
						</tbody>
						
						<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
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
					<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				</td>
				<td>
					<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='employee.php?menu=tbempmemorandum.php&&action=add'">	
				</td>
				<td>
					<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
				</td>
				<!--<td>
					<input type="submit" name="Export" style="float:left;" id="Export" value="Export to Excel" class="button_other">	
				</td>-->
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
		<?php
		if(!isset($msg)){
			$msg="";
		}
	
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
				<div class="boxErr"><?php 
				if(isset($msgErr)){	
				}else{
					$msgErr="";
				}
				
				echo $msgErr; ?></div>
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
