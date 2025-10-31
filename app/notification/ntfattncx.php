
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$dtfrom = @$_GET['dttgl'];
	
	// hitung total halaman
	$Rlimit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $Rlimit)-$Rlimit+1;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Notification -> Attendance Not Complete</title>
		<?php echo $grabber; ?>
		<style type="text/css">
			td{
				font-family: Tahoma,"Trebuchet MS",Consolas;
				font-size: 11px;
			}
			
			td a:link, td a:visited{
				text-decoration:none;
				color:#00F;
				font-weight:700;
			}
			
			td a:hover{
				text-decoration:none;
				color:#306;
			}
			
			.listheader2{
				background: url("images/header.png")repeat scroll 0% 0% transparent;
				height: 39px;
				color: rgb(255, 255, 255);
				width: 98.7%;
				border-radius: 7px 7px 0px 0px;
				text-align: right;
				padding-top: 1.5%;
				padding-right: 1.3%;

			}
			.listbawah2 {
			height: 59px;
			width: 100%;
			background: url("images/bawah.png") repeat scroll 0% 0% transparent;
			border-radius: 0px 0px 10px 10px;
		}
		</style>
	</head>
	<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Attendance No Complete</div>
	<table width="1200"  cellpadding="0" cellspacing="0" id="ntfattnc" style="margin-top:20px;">
		<tbody>
			<tr>
				<td>
					<div id="listluar">
						<table>
							<tbody>
								<tr>
									<td>
										<div class="listheader2">
											<table width="100%" cellspacing="0" cellpadding="1" border="0">
												<tbody>
													<tr>
														<td width="450"></td>
														<td width="450"></td>
														<td width="450"></td>
													</tr>
												</tbody>
											</table>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
						<table width="100%" cellspacing="0" cellpadding="0">
							<tr bgcolor="#116B8D">
									<td class="fieldlisth" width="50" height="25">Empid</td>
									<td class="fieldlisth" width="50">NIK</td>
									<td class="fieldlisth" width="150">Full Name</td>
									<td class="fieldlisth" width="150">Department</td>
									<td class="fieldlisth" width="100">Category</td>
									<td class="fieldlisth" width="100">Status</td>
									<td class="fieldlisth" width="50">Shift</td>
									<td class="fieldlisth" width="100">Date In</td>
									<td class="fieldlisth" width="50">In</td>
									<td class="fieldlisth" width="100">Date Out</td>
									<td class="fieldlisth" width="50">Out</td>
									<td class="fieldlisth" width="50">Working</td>
									<td class="fieldlisth" width="50">Normal</td>
							</tr>
							<?php
							$now=date("m-d");
							$query="SELECT * FROM `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON 
							`rpt_dailytsa_fix`.`empid` = `tbempinfa`.`empid` WHERE `rpt_dailytsa_fix`.`datem` >='$dtfrom' 
							AND `rpt_dailytsa_fix`.`descr` like '%Data Not Complete%' ORDER BY `rpt_dailytsa_fix`.`datem`,
							`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`";
							//echo $query."<br/>";
							$mysql=sql_query($query);
							while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
								$name=$r['firstname'];
								if($r['midname']!=""){$name.=" ".$r['midname'];}
								if($r['lastname']!=""){$name.=" ".$r['lastname'];}
								
								$empid=$r['empid'];
								$nik=$r['NIK'];
								$positions=@explode(",", ($r["positionid"]));
								$position=$positions[1];
								$departments=@explode(",", ($r["deptid"]));
								$department=$departments[1];
								$categorys=@explode(",", ($r["empcatid"]));
								$category=$categorys[1];
								$statuss=@explode(",", ($r["empstsid"]));
								$status=$statuss[1];
							?>
								<tr>
									<td class="fieldvalue" align="center" width="50" height="25"><?php echo $empid."<br />";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $nik."<br />";?></td>
									<td class="fieldvalue" align="center" width="150"><?php echo $name."<br />";?></td>
									<td class="fieldvalue" align="center" width="150"><?php echo $department."<br />";?></td>
									<td class="fieldvalue" align="center" width="100"><?php echo $category."<br />";?></td>
									<td class="fieldvalue" align="center" width="100"><?php echo $status."<br/>";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $r['shiftid']."<br/>";?>
									<td class="fieldvalue" align="center" width="100"><?php echo $r['datem']."<br/>";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $r['timein']."<br/>";?></td>
									<td class="fieldvalue" align="center" width="100"><?php echo $r['datem_out']."<br/>";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $r['timeout']."<br/>";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $r['totalworking']."<br/>";?></td>
									<td class="fieldvalue" align="center" width="50"><?php echo $r['normalhour']."<br/>";?></td>
								</tr>
						  <?php
							}
							?>
							<tr>

		<td colspan="8">
			<div class="listbawah2">
				<div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
				<div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
				<div style="clear: both;"></div>
			</div>
		</td>

	</tr>
						</table>
						
					</div>
				</td>
			</tr>
		</tbody>
	  
	</table>
<?php
	if($_GET['ut']=="ulangtahun"){
?>
<div style="line-height:50px;">
<a href="javascript:window.close()" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'"></a>
</div>
<?php
	}
?>
</body>
</html>
