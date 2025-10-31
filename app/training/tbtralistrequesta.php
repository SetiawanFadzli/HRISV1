<?php  //header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Training";
		
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		// header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistgetforma.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtrarequesta.php';</script>";
	}else if($_GET["action"]=="edit"){
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		clearMyCookies("form");
		setMyCookies("form", "request");
		$norequest=$_GET["id"];
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtrarequesta.php&action=edit&norequest=$norequest'</script>";
	}else if($_POST["Delete"]){
		clearCOOKIES();
		$yes=0;$no=0;
		
		for($i = 1; $i <= intval($_POST["num"]); $i++){
			$id=$_POST["trainingid".$i];
			
			if($_POST["chk".$i] == "on"){	
				// echo "66 =>".$id."<br/>";
				$S="SELECT * FROM `tbtrarequesta` WHERE `norequest`='$id'";
				// echo "68 =>".$S."<br/>";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$budget=$D['cost'];
				$tratype=$D['typetra'];
				
				if(strtolower(getMyCookies("keico_username"))=="admin"){
					$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$tratype'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					
					$budget=$D['totalbudget'] + $budget;
					
					sql_query("UPDATE `tbtratypea` SET `totalbudget`='$budget' WHERE `idx_data`='$tratype'"); //Kembalikan budget nya
					
					sql_query("DELETE `tbttraininghista` WHERE `id_training`='$id'"); //HAPUS HISTORY 
					
					sql_query("DELETE `tbemptraininga` WHERE `idtraining`='$id'");// Hapus di log employee nya
					
					$S="delete from `tbtrarequesta` where `norequest`='$id'";
					
					$hasil=sql_query($S);
				}else{
					if($D['approved']=="c" || $D['approved2']=="c"){
						
					}else{
						$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$tratype'";
						$Q=sql_query($S);
						$D=sql_fetch_array($Q,MYSQLI_ASSOC);
						
						$budget=$D['totalbudget'] + $budget;
						
						sql_query("UPDATE `tbtratypea` SET `totalbudget`='$budget' WHERE `idx_data`='$tratype'");
						
						$S="delete from `tbtrarequesta` where `norequest`='$id'";
						
						$hasil=sql_query($S);
					}
				}
				// $hasil=sql_query("");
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
	$border1="border:1px solid #CCCCCC; border-right:0;";
	$border2="border:1px solid #CCCCCC;";
	$border3="border:1px solid #CCCCCC; border-top:0; border-right:0;";
	$border4="border:1px solid #CCCCCC; border-top:0;";
	$padding="padding-top:5px; padding-bottom:5px;";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -&gt; List Request Training</title>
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
<p class="title_top_content">Training Request</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistrequesta.php&page=1">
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
								<strong>No Request</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>StartDate</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Days</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>Hour</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Cost</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Type Training</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Count Attendee</strong>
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
							$id_training_self=getMyCookies("keico_empid");
							$WH_TRAINING=" where `empid`='$id_training_self' OR `empid` in (SELECT `empid` from `tbempinfa` WHERE `supervisor`='$id_training_self')";
						}else{
							$WH_TRAINING="";
						}
						
						
						
						if($_GET['ntf']=="pending"){
							if($WH_TRAINING<>""){
								$WH_TRAINING.=" AND ";
							}else{
								$WH_TRAINING.=" WHERE ";
							}
							$WH_TRAINING.=" (((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND
							(`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
							(`tbtrarequesta`.`approved`='c' AND (`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
							((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND `tbtrarequesta`.`approved2`='c'))";
						}
						
						
						
						$S="SELECT * FROM `tbtrarequesta`".$WH_TRAINING;
						// echo $S."<br/>";
						$Q=sql_query($S);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<a href="?menu=tbtralistrequesta.php&action=edit&id=<?php echo $D['norequest'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['norequest'];?>
									<input type="hidden" name="trainingid<?php echo $i;?>" value="<?php echo $D['norequest'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo $D['name'];?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									
										<?php
											echo date("d M Y",strtotime($D['datefr']));
										?>
									
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['days'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
										echo $D['hour'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										echo number_format($D['cost'],2,",",".");
										// echo ;
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php 
										$S2="SELECT * FROM `tbtratypea` WHERE `idx_data`='".$D['typetra']."'";
										$Q2=sql_query($S2);
										$D2=sql_fetch_array($Q2,MYSQLI_ASSOC);
										echo $D2['typetraining'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										$count_attendee=explode(",",$D['attendee']);
										echo count($count_attendee)." person";
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved']=="c"){
											$S_apv="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['approvedby']."'";
											$Q_apv=sql_query($S_apv);
											$D_apv=sql_fetch_array($Q_apv,MYSQLI_ASSOC);
											echo "Approved By ".$D_apv['firstname']." ".$D_apv['midname']." ".$D_apv['lastname'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved2']=="c"){
											echo "Verification By".$D['acc2'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
									// if(($D['approved2']=="c") || ($D['approved']=="c")){
									?>
										<a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistrequesta_excel.php&id=<?php echo $D['norequest'];?> " target="_blank">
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
	if ($fnmc=='c' || strtolower($keico_username)=="admin"){
	?>
	<input type="submit" name="Add" id="Add" value="Add" onClick="window.location='<?php echo $uri; ?>?menu=tbtrarequesta.php'" class="button_Add">	
	<?php
	}
	
	if ($fnmd=='c'){
	?>
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_delete">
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
