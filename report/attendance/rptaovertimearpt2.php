<?php
	error_reporting(0);
	set_time_limit(0);

	include "function_file/function_getsys.php";
	getSystem();
?>

<style>
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 200px;
  background-color: #B0C4DE;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  position: absolute;
  z-index: 1;
  bottom: 125%;
  left: 50%;
  margin-left: -60px;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}


</style>
<?php
	//session_start();
	ob_start();

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
	header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
	header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache"); // HTTP/1.0

	include "report/phprptinc/ewrcfg3.php"; 
	include "report/phprptinc/ewmysql.php"; 
	include "report/phprptinc/ewrfn3.php"; 
	include "function_file/function_crypt.php"; 
	include "function_file/function_cookies.php"; 

	// Get page start time
	$starttime = ewrpt_microtime();

	// Open connection to the database
	$conn = ewrpt_Connect();

	// Table level constants
	define("EW_REPORT_TABLE_VAR", "rptaovertimea", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptaovertimea_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptaovertimea_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "rptaovertimea_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptaovertimea_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptaovertimea_orderby", TRUE);

	$xl=$_POST["countcheck"];
	if($_POST["btn_add"]){
		for($i=1;$i<=intval($xl);$i++){
			$id=$_POST["empid".$i];
			$tgl=$_POST["datet".$i];
			$yes="";
			if($_POST["chk".$i] == "on"){
				$yes="Y";
			}
				$str="SELECT * FROM `tbaovertimea` WHERE `empid`='$id' and `startdate`='$tgl'";
				$mysql=sql_query($str);
				$r=sql_fetch_array($mysql,1);
				if($r){
					$qry="UPDATE `tbaovertimea` set `cek` = '$yes' WHERE `empid`='$id' and `startdate`='$tgl'";
					//echo "99 ".$qry."<br/>";exit;
					$hasil=sql_query($qry);
				}
		}
	}
	
	// Table level SQL
	$EW_REPORT_TABLE_SQL_FROM = "`rptaovertimea` INNER JOIN `tbempinfa` on `rptaovertimea`.`empid`=`tbempinfa`.`empid`";
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
	$EW_REPORT_TABLE_SQL_WHERE = "`rptaovertimea`.`username`='".getMyCookies("keico_username")."'";
	$EW_REPORT_TABLE_SQL_GROUPBY = "";
	$EW_REPORT_TABLE_SQL_HAVING = "";
	$EW_REPORT_TABLE_SQL_ORDERBY = "`rptaovertimea`.`name`,`rptaovertimea`.`datet`";
	$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
	$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;

	$sExport = @$_REQUEST["export"]; // Load export request
	if ($sExport == "html") {

		// Printer friendly
	}
	if ($sExport == "excel") {
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
	}
	if ($sExport == "word") {
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
	}

	$nRecCount = 0; // Record count
	$nStartGrp = 0; // Start group
	$nStopGrp = 0; // Stop group
	$nTotalGrps = 0; // Total groups
	$nGrpCount = 0; // Group count
	$nDisplayGrps = 50; // Groups per page
	$nGrpRange = 50;

	$sClearExtFilter = "";
	$ewrpt_CustomFilters = array();
	$sFilter = "";

	$nDtls = 10;
	$nGrps = 1;
	$val = ewrpt_InitArray($nDtls, 0);
	$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$grandsmry = ewrpt_InitArray($nDtls, 0);
	$grandmn = ewrpt_InitArray($nDtls, NULL);
	$grandmx = ewrpt_InitArray($nDtls, NULL);

	$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

	SetUpDisplayGrps();
	SetupPopup();
	$sExtendedFilter = "";
	$sPopupFilter = GetPopupFilter();

	if ($sPopupFilter <> "") {
		if ($sFilter <> "")
			$sFilter = "($sFilter) AND ($sPopupFilter)";
		else
			$sFilter = $sPopupFilter;
	}

	$bFilterApplied = FALSE;
	$sSort = getSort();

	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
	//echo "147 ".$sSql ."<br>";
	$nTotalGrps = GetCnt($sSql);
	if ($nDisplayGrps <= 0) // Display all groups
		$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;

	$bShowFirstHeader = ($nTotalGrps > 0);

	//$bShowFirstHeader = TRUE; // Uncomment to always show header
	// Set up start position if not export all

	if (EW_REPORT_EXPORT_ALL && @$sExport <> "")
		$nDisplayGrps = $nTotalGrps;
	else
		SetUpStartGroup(); 

	// Get current page records
	// echo $sSql;exit;
	$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);
	
?>

<?php include "report/phprptinc/header.php"; ?>
<?php	if (@$sExport == "") { ?>
			<script type="text/javascript">
				var EW_REPORT_DATE_SEPARATOR = "/";
				if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
			</script>
			<script type="text/javascript" src="phprptjs/ewrpt.js"></script>
				<script src="phprptjs/popup.js" type="text/javascript"></script>
				<script src="phprptjs/ewrptpop.js" type="text/javascript"></script>
				<script src="FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
				<script type="text/javascript">
					var EW_REPORT_POPUP_ALL = "(All)";
					var EW_REPORT_POPUP_OK = "  OK  ";
					var EW_REPORT_POPUP_CANCEL = "Cancel";
					var EW_REPORT_POPUP_FROM = "From";
					var EW_REPORT_POPUP_TO = "To";
					var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
					var EW_REPORT_POPUP_NO_VALUE = "No value selected!";

					function checkAll(varObj, varCount){
						
						for (i=1;i<=varCount;i++){
							if (document.getElementById(varObj+"("+i+")")){	
								var box=document.getElementById(varObj+"("+i+")").checked;
								//alert(box);
								
								if (box == false){
									// alert(box);
									document.getElementById(varObj+"("+i+")").checked = true;
								}
							}
							var ty=1;
						}		
					}

					function uncheckAll(varObj, varCount){
						for (i=1;i<=varCount;i++){
								
							var box=document.getElementById(varObj+"("+i+")").checked;
							// alert(box);
							if (box == true){
								// alert(box);
								$('#txtContent').val('');
								document.getElementById(varObj+"("+i+")").checked = false;
								// if(varObj != "active") checkAuto(i); else parentClick(i);
							}
						}
					}

				</script>
<?php 	} 

	if (@$sExport == "") { ?>
			<table id="ewContainer" cellspacing="0" cellpadding="0" border="0" width="1300">
				<tr>
					<td colspan="3">
						<div id="ewTop" class="phpreportmaker">
							<a name="top"></a>
<?php 	} ?>
							<link href="phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
							<style type="text/css">
								.organization {
									font-weight: bold;
									color: #900;
									font-size:12px;
									font-family:Tahoma, "Trebuchet MS", Arial;
								}
							</style>
							<div style="padding-right:10px;">
								<p><span class="organization">Overtime History (Details)</span></p>
								<p style="font-size:10px"><strong>Periode : <?php echo decrypt($_COOKIE["datefrot"])." &nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp; ".decrypt($_COOKIE["datetlot"]);?></strong></p>
							</div>
							
							<?php	if (@$sExport == "") { ?>
										&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php&export=excel">Export to Excel</a>
										<br /><br />
							<?php 	} 

							if (@$sExport == "") { 
							?>
						</div>
					</td>
				</tr>
				<tr>
					<td valign="top"><div id="ewLeft" class="phpreportmaker"></div></td>
					<td valign="top" class="ewPadding">
						<div id="ewCenter" class="phpreportmaker">
							<?php 	} ?>
							<div id="report_summary">
								<table class="ewGrid" cellspacing="0">
									<tr>
										<td class="ewGridContent">
											<div class="ewGridMiddlePanel">
											<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
												<table class="ewTable ewTableSeparate" cellspacing="0">
													<?php
														if (EW_REPORT_EXPORT_ALL && @$sExport <> "") {
															$nStopGrp = $nTotalGrps;
														} else {
															$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
														}
														
														if (intval($nStopGrp) > intval($nTotalGrps))
															$nStopGrp = $nTotalGrps;
														$nRecCount = 0;

														if ($nTotalGrps > 0) {
															GetRow(1);
															$nGrpCount = 1;
														}
														
														if(!isset($ncolor)){
															$ncolor="";
														}
														
														while (($rs && !$rs->EOF) || $bShowFirstHeader) {
															$i++;
															
															if(@$sExport <> ""){
																$border1="background-color:#ACB5FD; border:1px solid #000;"; 	
																$border2="border:1px solid #000;"; 
															}else{		
																$border1=""; 
																$border2="";	
															}
															
															if($bShowFirstHeader){
													?>
																<thead>
																	<tr>
																		<?php if (@$sExport <> "") { ?>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">USERID</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">NIK</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Name</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Department</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Category</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Status</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Date</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Shift</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Real Overtime</td>
																					<td colspan="3" align="center" class="ewTableHeader" style="<?php echo $border1;?>">SPL Early</td>
																					<td colspan="3" align="center" class="ewTableHeader" style="<?php echo $border1;?>">SPL After</td>
																					<td rowspan="2" align="center" class="ewTableHeader" style="<?php echo $border1;?>">Descr</td>
																		<?php 	} else { ?>
																					<td rowspan="2" align="center" class="ewTableHeader">USERID</td>
																					<td rowspan="2" align="center" class="ewTableHeader">NIK</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Name</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Department</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Category</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Status</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Date</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Shift</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Real Overtime</td>
																					<td colspan="3" align="center" class="ewTableHeader">SPL Early</td>
																					<td colspan="3" align="center" class="ewTableHeader">SPL After</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Descr</td>
																					<td rowspan="2" align="center" class="ewTableHeader">Cek</td>
																		<?php 	} ?>
																	</tr>
																	<tr>
																		<?php	if (@$sExport <> "") { ?>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">IN</td>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">OUT</td>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">Break</td>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">IN</td>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">OUT</td>
																					<td align="center" class="ewTableHeader" style="<?php echo $border1;?>">Break</td>
																		<?php 	} else { ?>
																					<td align="center" class="ewTableHeader">IN</td>
																					<td align="center" class="ewTableHeader">OUT</td>
																					<td align="center" class="ewTableHeader">Break</td>
																					<td align="center" class="ewTableHeader">IN</td>
																					<td align="center" class="ewTableHeader">OUT</td>
																					<td align="center" class="ewTableHeader">Break</td>
																		<?php 	} ?>
																	</tr>
																</thead>
																<tbody>
														<?php
																	$bShowFirstHeader = FALSE;
															}
																	$nRecCount++;

																	$sItemRowClass = " class=\"ewTableRow\"";
																	
																	if (@$sExport <> "") {
																		$ncolor++;
																		if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
																	}
																	
																	if ($nRecCount % 2 <> 1)
																		$sItemRowClass = " class=\"ewTableAltRow\"";
														?>
																	<tr>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php echo ewrpt_ViewValue($x_empid) ?>
																			<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $x_empid;?>"/>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php echo ewrpt_ViewValue($x_NIK) ?>
																		</td>
																		<td width="150" <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php echo ewrpt_ViewValue($x_name) ?>
																		</td>
																		<td width="150" <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php
																				$deptid = explode(",",ewrpt_ViewValue($x_deptid));
																				echo $deptid[1];
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				$empcatid = explode(",",ewrpt_ViewValue($x_empcatid));
																				echo $empcatid[1];
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				$empstatus = explode(",",ewrpt_ViewValue($x_empstsid));
																				echo $empstatus[1]; 
																			?>
																		</td>
																		<td width="80" <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																					<div class="tooltip"><?php echo date("d M Y", strtotime(ewrpt_ViewValue($x_datet))) ?>
																					<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $x_datet;?>"/>
																	<?php
																	if (@$sExport == "") { 
																	?>
																		<span class="tooltiptext"><?php
																			//cek tbarawdata where tgl
																			$S_dep="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND datem='$x_datet' ";																																						
																			$Q_dep=sql_query($S_dep);
																			?>
																			<table>
																				<tr>
																				  <th>No</th>
																				  <th>Date</th>
																				  <th>Time In</th>
																				  <th>Time Out</th>
																				  
																				</tr>
																				<?php
																					$no=0;	
																					$otoutside='';			
																					while($dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC)){
																						$no++;
																						
																						?>
																						<tr>
																							<td><?php echo $no;?></td>
																							<td><?php echo date('d-M-Y',strtotime($dty['datem']));?></td>
																							<td><?php echo $dty['timein'];?></td>
																							<td><?php echo $dty['timeout'];?></td>
																						</tr>
																						<?php
																					}	
																				?>
																			</table>
																		</span>
																	<?php
																	}
																	?>
																</div>
																		
																	
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				if($x_day<>"0"){
																					$x_shiftidx="NW";
																				}
																				echo $x_shiftidx;
																				//echo ewrpt_ViewValue($x_shiftid) 
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php echo ewrpt_ViewValue($x_overtime) ?>
																		</td>
																		
																		<?php
																			$S="SELECT * FROM `tbaovertimea` WHERE `empid`='$x_empid' and `startdate`='$x_datet'";
																			$Q=sql_query($S);
																			$D=sql_fetch_array($Q,1);
																		?>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				if($D['hour_in_early']=="00:00"){
																					echo "";
																				}else{
																					echo $D['hour_in_early']; 
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php
																				if($D['hour_out_early']=="00:00"){
																					echo "";
																				}else{
																					echo $D['hour_out_early']; 
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php
																				if($D['cutbreake']=="" || $D['cutbreake']=="0"){
																					echo "";
																				}else{
																					echo $D['cutbreake']; 
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				if($D['hour_in']=="00:00"){
																					echo "";
																				}else{
																					echo $D['hour_in'];
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php 
																				if($D['hour_out']=="00:00"){
																					echo "";
																				}else{
																					echo $D['hour_out']; 
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php
																				if($D['cutbreak']=="" || $D['cutbreak']=="0"){
																					echo "";
																				}else{
																					echo $D['cutbreak']; 
																				}
																			?>
																		</td>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																			<?php echo $D['descr']; ?>
																		</td>
																		
																		<?php	if (@$sExport == "") { ?>
																			<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
																				<?php if($D['cek']=="Y"){ ?>
																					<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" checked="checked"/>
																				<?php } else { ?>
																					<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" />
																				<?php } ?>	
																			</td>
																	
																		<?php	} ?>
																	</tr>
																<?php
																	AccumulateSummary();
																	GetRow(2);
																	$nGrpCount++;
														} // End while
?>
																</tbody>
																<tfoot></tfoot>
												</table>
											</div>
											
								<?php	if (@$sExport == "") { ?>
											<div class="ewGridLowerPanel">
												
													<input style="display:none" name="countcheck" value="<?php echo $i;?>"/>
													<table border="0" cellspacing="0" cellpadding="0">
														<tr>
															<td nowrap>
																<?php	if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
																<?php 	
																if ($Pager->RecordCount > 0) { 
																?>
																			<table border="0" cellspacing="0" cellpadding="0">
																				<tr>
																					<td>
																						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																						<span class="phpreportmaker">Page&nbsp;</span>
																					</td>
																				<?php 	if ($Pager->FirstButton->Enabled) { ?>
																					<td>
																						<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php&start=<?php echo $Pager->FirstButton->Start ?>">
																							<img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0">
																						</a>
																					</td>
																				<?php 	} else { ?>
																					<td>
																						<img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0">
																					</td>
																				<?php 	} ?>
																				<?php 	if ($Pager->PrevButton->Enabled) { ?>
																							<td>
																								<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php&start=<?php echo $Pager->PrevButton->Start ?>">
																									<img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0">
																								</a>
																							</td>
																				<?php 	} else { ?>
																							<td>
																								<img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0">
																							</td>
																				<?php 	} ?>
																					<td>
																						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4">
																					</td>
																				<?php 	if ($Pager->NextButton->Enabled) { ?>
																							<td>
																								<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php&start=<?php echo $Pager->NextButton->Start ?>">	
																									<img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0">
																								</a>
																							</td>	
																				<?php 	} else { ?>
																							<td>
																								<img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0">
																							</td>
																				<?php 	} ?>
																				<?php 	if ($Pager->LastButton->Enabled) { ?>
																							<td>
																								<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaovertimearpt2.php&start=<?php echo $Pager->LastButton->Start ?>">
																									<img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0">
																								</a>
																							</td>	
																				<?php 	} else { ?>
																							<td>
																								<img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0">
																							</td>
																				<?php 	} ?>
																					<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
																				</tr>
																			</table>
															</td>	
															<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td>
																<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
																<?php	} else { ?>
																<?php		if ($sFilter == "0=101") { ?>
																				<span class="phpreportmaker">Please enter search criteria</span>
																<?php 		} else { ?>
																				<span class="phpreportmaker">No records found</span>
																<?php 		} ?>
																<?php 	} ?>
															</td>
															
															<?php 	
															if ($nTotalGrps > 0) { 
															?>
																<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
																<td align="right" valign="top" nowrap>
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																	<span class="phpreportmaker">Records Per Page&nbsp;
																		<select name="<?php echo EW_REPORT_TABLE_GROUP_PER_PAGE; ?>" onChange="this.form.submit();" class="phpreportmaker">
																			<option value="1"<?php if ($nDisplayGrps == 1) echo " selected" ?>>1</option>
																			<option value="2"<?php if ($nDisplayGrps == 2) echo " selected" ?>>2</option>
																			<option value="3"<?php if ($nDisplayGrps == 3) echo " selected" ?>>3</option>
																			<option value="4"<?php if ($nDisplayGrps == 4) echo " selected" ?>>4</option>
																			<option value="5"<?php if ($nDisplayGrps == 5) echo " selected" ?>>5</option>
																			<option value="10"<?php if ($nDisplayGrps == 10) echo " selected" ?>>10</option>
																			<option value="20"<?php if ($nDisplayGrps == 20) echo " selected" ?>>20</option>
																			<option value="50"<?php if ($nDisplayGrps == 50) echo " selected" ?>>50</option>
																			<option value="ALL"<?php if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] == -1) echo " selected" ?>>All</option>
																		</select>
																	</span>
																</td>
															<?php 	
															} 
															?>
															
															<td align="right" width="450">
																<input type="submit" class="button_other" value="Save Check" name="btn_add" >	
															</td>
															<td>
															<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
																&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
															</div>	
															</td>
															<td>															
															<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; text-align:right;">
																<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
															</div>
															</td>
														</tr>
													</table>
												</form>
											</div>
								<?php 	} ?>
								
										</td>
									</tr>
								</table>
							</div>
							
	<?php 	if (@$sExport == "") { ?>
						</div><br />
					</td>
					<td valign="top">
						<div id="ewRight" class="phpreportmaker"></div>
					</td>
				</tr>
				<tr>
					<td colspan="3">
						<div id="ewBottom" class="phpreportmaker"></div><br />
					</td>
				</tr>
			</table>
	<?php 	} ?>
	
<?php
$conn->Close();

// display elapsed time
if (defined("EW_REPORT_DEBUG_ENABLED"))
	echo ewrpt_calcElapsedTime($starttime);
?>
<?php include "report/phprptinc/footer.php"; ?>
<?php

// Accummulate summary
function AccumulateSummary() {
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

					// skip
				} else {
					$smry[$ix][$iy] += $valwrk;
					if (is_null($mn[$ix][$iy])) {
						$mn[$ix][$iy] = $valwrk;
						$mx[$ix][$iy] = $valwrk;
					} else {
						if ($mn[$ix][$iy] > $valwrk) $mn[$ix][$iy] = $valwrk;
						if ($mx[$ix][$iy] < $valwrk) $mx[$ix][$iy] = $valwrk;
					}
				}
			}
		}
	}
	$cntx = count($smry);
	for ($ix = 1; $ix < $cntx; $ix++) {
		$cnt[$ix][0]++;
	}
}

// Reset level summary
function ResetLevelSummary($lvl) {
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	// Clear summary values
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy] = 0;
			if ($col[$iy]) {
				$smry[$ix][$iy] = 0;
				$mn[$ix][$iy] = NULL;
				$mx[$ix][$iy] = NULL;
			}
		}
	}
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnt[$ix][0] = 0;
	}

	// Clear old values
	// Reset record count

	$nRecCount = 0;
}

// Accummulate grand summary
function AccumulateGrandSummary() {
	global $cnt, $col, $val, $grandsmry, $grandmn, $grandmx;
	@$cnt[0][0]++;
	for ($iy = 1; $iy < count($grandsmry); $iy++) {
		if ($col[$iy]) {
			$valwrk = $val[$iy];
			if (is_null($valwrk) || !is_numeric($valwrk)) {

				// skip
			} else {
				$grandsmry[$iy] += $valwrk;
				if (is_null($grandmn[$iy])) {
					$grandmn[$iy] = $valwrk;
					$grandmx[$iy] = $valwrk;
				} else {
					if ($grandmn[$iy] > $valwrk) $grandmn[$iy] = $valwrk;
					if ($grandmx[$iy] < $valwrk) $grandmx[$iy] = $valwrk;
				}
			}
		}
	}
}

// Get count
function GetCnt($sql) {
	global $conn;

	//echo "sql (GetCnt): " . $sql . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);

	//echo "wrksql: (rsgrp)" . $sSql . "<br>";
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}

// Get row values
function GetRow($opt) {
	global $rs, $val;
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_datet'] = $rs->fields('datet');
		$GLOBALS['x_shiftidx'] = $rs->fields('shiftids');
		$GLOBALS['x_overtime'] = $rs->fields('overtime');
		$GLOBALS['x_ov1'] = $rs->fields('OV1');
		$GLOBALS['x_ov2'] = $rs->fields('OV2');
		$GLOBALS['x_ov3'] = $rs->fields('OV3');
		$GLOBALS['x_ov4'] = $rs->fields('OV4');
		$GLOBALS['x_username'] = $rs->fields('username');
		$GLOBALS['x_NIK'] = $rs->fields('NIK');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_day'] = $rs->fields('otday');
			
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_name'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_datet'];
		$val[7] = $GLOBALS['x_shiftidx'];
		$val[8] = $GLOBALS['x_overtime'];
		$val[10] = $GLOBALS['x_username'];
		$val[11] = $GLOBALS['x_ov1'];
		$val[12] = $GLOBALS['x_ov2'];
		$val[13] = $GLOBALS['x_ov3'];
		$val[14] = $GLOBALS['x_ov4'];
		$val[15] = $GLOBALS['x_NIK'];
		$val[16] = $GLOBALS['x_positionid'];
		$val[17] = $GLOBALS['x_empcatid'];
		$val[18] = $GLOBALS['x_empstsid'];
		$val[19] = $GLOBALS['x_day'];
		
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_datet'] = "";
		$GLOBALS['x_shiftidx'] = "";
		$GLOBALS['x_overtime'] = "";
		$GLOBALS['x_username'] = "";
		$GLOBALS['x_ov1'];
		$GLOBALS['x_ov2'];
		$GLOBALS['x_ov3'];
		$GLOBALS['x_ov4'];
		$GLOBALS['x_NIK'];
		$GLOBALS['x_positionid'];
		$GLOBALS['x_empcatid'];
		$GLOBALS['x_empstsid'];
		$GLOBALS['x_day'];
	}
}

//  Set up starting group
function SetUpStartGroup() {
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	// Exit if no groups
	if ($nDisplayGrps == 0)
		return;

	// Check for a 'start' parameter
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {
		$nStartGrp = $_REQUEST[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_REQUEST["pageno"] != "") {
		$nPageNo = $_REQUEST["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartGrp = ($nPageNo-1)*$nDisplayGrps+1;
			if ($nStartGrp <= 0) {
				$nStartGrp = 1;
			} elseif ($nStartGrp >= intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1) {
				$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1;
			}
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
		} else {
			$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
	}

	// Check if correct start group counter
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter
		$nStartGrp = 1; // Reset start group counter
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (intval($nStartGrp) > intval($nTotalGrps)) { // Avoid starting group > total groups
		$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to last page first group
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (($nStartGrp-1) % $nDisplayGrps <> 0) {
		$nStartGrp = intval(($nStartGrp-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to page boundary
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	}
}

// Set up popup
function SetupPopup() {
	global $conn, $sFilter;

	// Initialize popup
	// Process post back form

	if (count($_POST) > 0) {
		$sName = @$_POST["popup"]; // Get popup form name
		if ($sName <> "") {
		$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				if (trim($arValues[0]) == "") // Select all
					$arValues = EW_REPORT_INIT_VALUE;
				$_SESSION["sel_$sName"] = $arValues;
				$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
				$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
				ResetPager();
			}
		}

	// Get 'reset' command
	} elseif (@$_REQUEST["cmd"] <> "") {
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}

	// Load selection criteria to array
}

// Reset pager
function ResetPager() {

	// Reset start position (reset command)
	global $nStartGrp, $nTotalGrps;
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}
?>
<?php

// Set up number of groups displayed per page
function SetUpDisplayGrps() {
	global $nDisplayGrps, $nStartGrp;
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	if ($sWrk <> "") {
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 50; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session

		// Reset start position (reset command)
		$nStartGrp = 1;
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 50; // Load default
		}
	}
}
?>
<?php

// Return poup filter
function GetPopupFilter() {
	$sWrk = "";
	return $sWrk;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort()
{

	// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_rptaovertimea_empid"] = "";
			$_SESSION["sort_rptaovertimea_name"] = "";
			$_SESSION["sort_rptaovertimea_companyid"] = "";
			$_SESSION["sort_rptaovertimea_deptid"] = "";
			$_SESSION["sort_rptaovertimea_titleid"] = "";
			$_SESSION["sort_rptaovertimea_datet"] = "";
			$_SESSION["sort_rptaovertimea_shiftid"] = "";
			$_SESSION["sort_rptaovertimea_overtime"] = "";
			$_SESSION["sort_rptaovertimea_username"] = "";
		}

	// Check for an Order parameter
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
