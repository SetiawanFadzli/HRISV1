
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	error_reporting(0);
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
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

		$attgrup=$_POST['schset'];
		$yes=0;$no=0;
		
		for($i=1;$i<=$_POST['count'];$i++){
			$id=$_POST["empid".$i];
			if($_POST["chk".$i] == "on"){
				$s="UPDATE `tbempinfa` SET `groupid`='$attgrup' where `empid`='$id'";
				//echo "51 =>".$s."<br/>";//exit;
				$hasil=sql_query($s);
				
				if ($hasil){ 
					$yes++;						
					Log_User("Save", $hal, $id);
				}else{					
					$no++;
				}
			}
		}
		
		$page=1;
		echo '<script language="javascript">alert("Update schedule: '.$yes.' Success, '.$no.' failed ...!");window.close();</script>';
		//$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";

	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
		$filter_sch=$_GET['filtersch'];
		$filter_schset=$_GET['groupid'];
	}

	if($_GET['action']=="change"){		
		$filter_division=$_POST['filterdiv'];
		$filter_dept=$_POST['dptFilter'];
		$filter_sch=$_POST['filtersch'];
		$filter_cat=$_POST['filtercat'];
		$filter_schset=$_POST['schset'];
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
<title>Attendance -> Shift Shedule Employee</title>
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
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistschempa.php&action=change">
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
			
					<div>
						FILTER &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						Division :
						<select onChange="myFRM.submit();" id="filterdiv" name="filterdiv" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$S="select * from `tbtdivisiona` ORDER BY divisionname";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$dpta=$D['divisionid'].",".$D['divisionname'];
									
									if($dpta==$filter_division){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $dpta;?>" <?php echo $ya;?>><?php echo $D['divisionname'];?></option>
							<?php
								}
							?>
						</select>&nbsp;&nbsp;
						Dept :
						<select onChange="myFRM.submit();" id="dptFilter" name="dptFilter" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$S="select * from `tbtdepta` ORDER BY deptname";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$dpt=$D['deptid'].",".$D['deptname'];
									if($dpt==$filter_dept){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $dpt;?>" <?php echo $ya;?>><?php echo $D['deptname'];?></option>
							<?php
								}
							?>
						</select>&nbsp;
						Category :
						<select onChange="myFRM.submit();" id="filtercat" name="filtercat" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
								
								for($i=1; $i <= count($arrCategory); $i++){
									$arrCategory_e=explode(",",$arrCategory[$i]);
									$arrCategory_name=$arrCategory_e[1];
									
									if($filter_cat==$arrCategory[$i]){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $arrCategory[$i];?>" <?php echo $ya;?>><?php echo $arrCategory_name;?></option>
							<?php
								}
							?>
						</select> &nbsp;&nbsp;
						Scedule :
						<select onChange="myFRM.submit();" id="filtersch" name="filtersch" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$S="select DISTINCT(`groupid`) from `tbashfscha` ORDER BY groupid";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$schnm=$D['groupid'];
									if($schnm==$filter_sch){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $schnm;?>" <?php echo $ya;?>><?php echo $D['groupid'];?></option>
							<?php
								}
							?>
						</select>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;					
						Schedule Changes :
						<select id="schset" name="schset">
							<option></option>
							<?php 
								$S="select DISTINCT(`groupid`) from `tbashfscha` ORDER BY groupid";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$schnmx=$D['groupid'];
									if($schnmx==$filter_schset){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $schnmx;?>" <?php echo $ya;?>><?php echo $D['groupid'];?></option>
							<?php
								}
							?>
						</select> 
					</div>	
					</div>	

				<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="25" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="25" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Divisi</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Scedule</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
						<?php
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);	
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);	
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);	
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//
							$FROM="`tbempinfa`";
							$WHERE="((".$division.") AND (".$dept.")) ";
							$now=date("Y-m-d");
							$WHERE.=" AND (`resigndate`>='$now' OR`resigndate`='')";
							
							if($_POST['filterdiv']<>""){
								$_POST['filterdiv']=str_replace("_","&",$_POST['filterdiv']);
								$WHERE.=" AND (`divisionid`='".$_POST['filterdiv']."')";
							}else{
								$WHERE.="";
							}

							if($_POST['dptFilter']<>""){
								$_POST['dptFilter']=str_replace("_","&",$_POST['dptFilter']);
								$WHERE.=" AND (`deptid`='".$_POST['dptFilter']."')";
							}else{
								$WHERE.="";
							}
							
							if($_POST['filtercat']<>""){
								$WHERE.=" AND (`empcatid`='".$_POST['filtercat']."')";
							}else{
								$WHERE.="";
							}

							if($_POST['filtersch']<>"") {
								$WHERE.=" AND (`groupid`='".$_POST['filtersch']."')";
							}else{
								if($_GET['filtersch']<>""){
									$WHERE.=" AND (`groupid`='".$_GET['filtersch']."')";
								}else{
									$WHERE.="";
								}
							}
							$query="select `empid`, `NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
									As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
									SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
									SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`,`hiredate` ,`pointofdate`, `groupid`  			
									from ".$FROM." where ".$WHERE;
							$query=$query." ORDER BY `divisionid`,`deptid`,`empstsid`,`firstname`";
						
							$Q=sql_query($query);
							$i=0;
							//echo "352 ".$_GET['filtersch']." - ".$_GET['view']."<br/>";
							//echo $query;//exit;
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
								?>
								<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<?php
											if($D['groupid']==$_GET['id']){
												$ya="checked='checked'";
											}else{
												$ya="";
											}
									
											if($_GET['view']=="on"){
												$ya="";
											}
											// }ELSE{
										?>
												<input <?php echo $ya;?> type="checkbox" name="chk<?php echo $i;?>" id="chk<?php echo $i;?>"/>
											<?php // } ?>
									
									</td>
									<td  style="<?php echo $padding.';'.$border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="100" align="Left" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="100" align="Left" style="<?php echo $border1;?>">
										<?php echo $D['divisionid'];?>
									</td>
									<td width="100" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['deptid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['empcatid'];
										?>
									</td>
									<td width="100" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['groupid'];
										?>
									</td>
								</tr>
							<?php
							}
							?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="text" style="display:none" name="count" value="<?php echo $i;?>"/>
					<!--<input type="text" style="display:none" value="<?php echo $_GET['filtersch'];?>" name="attgrup"/>-->
				</table>
			</td>
		</tr>
	</table>
	<br />
	<table>
		<tr>
			<td width="90px">
				<div onClick="checkAll('chk', '<?php echo $i;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
					<img src='image/check.jpg' width='20' align='top' />
				</div>	
				Check All
			</td>
			<td width="120px">
				<div onClick="uncheckAll('chk', '<?php echo $i;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%; text-align:right;">
					<img src='image/uncheck.gif' width='18' align='top' />
				</div>
				Uncheck All
			</td>
			<td width="200px">
				<?PHP
					if($_GET['view']=="on"){
						$val_but="Unset";
					}else{
						$val_but="Set";
					}
				?>
				<input type="submit" name="Add" id="Add" value="<?php echo $val_but;?>" onClick="#" class="button_Add">
			</td>
		</tr>
	</table>
	
	
	<?php	
	// }
	?>

	
	

</form>
</body>
</html>
