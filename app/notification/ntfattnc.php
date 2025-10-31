<?php
	error_reporting(0);
	set_time_limit(0);
?>
	<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js">
		google.charts.load("current", {packages:["corechart"]});
									  google.charts.setOnLoadCallback(drawChart);
	</script>
	<script type="text/javascript">
		var stile = "top=150, left=50, width=1100, height=500";
			
		function Popup(apri) {
			window.open(apri, "", stile);
		}
	</script>	
	
	<style>
		.dropbtn {
		  background-color: #4CAF50;
		  color: white; 
		  font-size: 10px;
		  border: none;
		  width:80px;
		  height:15px;
		}

		.dropdown {
		  position: relative;
		  display: inline-block;
		}

		.dropdown-content {
		  display: none;
		  opacity:0;
		  position: absolute;
		  background-color: #f1f1f1;
		  min-width: 160px;
		  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
		  z-index: 1;
		  
		}

		@-webkit-keyframes show {
		  0%   { opacity: 0; }
		  100% { opacity: 1; }
		}

		.dropdown-content a {
		  color: black;
		  padding: 12px 16px;
		  text-decoration: none;
		  display: block;
		}

		.dropdown-content a:hover {background-color: #ddd;}

		.dropdown:hover .dropdown-content {
			display: block;
			-webkit-animation: show 1s forwards;
		}

		.dropdown:hover .dropbtn {background-color: #3e8e41;}

		.tooltip {
		  position: relative;
		  display: inline-block;
		  border-bottom: 1px dotted black;
		}

		.tooltip .tooltiptext{ 
		  visibility: hidden;
		  width: 250px;
		  background-color: #B0C4DE;
		  color: #fff;
		  text-align: center;
		  border-radius: 6px;
		  padding: 0px 0;
		  position: absolute;
		  z-index: 1;
		  top: -5px;
		  left: 80%; 
		}

		.tooltip .tooltiptext::after {
		  content: "";
		  position: absolute;
		  top: 50%;
		  right: 100%;
		  margin-top: -5px;
		  
		  border-width: 5px;
		  border-style: solid;
		  border-color: transparent black transparent transparent;
		}

		.tooltip:hover .tooltiptext {
		  visibility: visible;
		  opacity: 1;
		  -webkit-animation: show 1s forwards;
		}

	</style>

<?php
	include "function_file/function_getsys.php";
	getSystem();	
	ob_start();
	
	$dtnow=date("Y-m-d");
	$dttgl = @$_GET['dttgl'];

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
	include "function_file/function_cookies.php"; 

	$keico_username=getMyCookies("keico_username");

	// Get page start time
	$starttime = ewrpt_microtime();

	// Open connection to the database
	$conn = ewrpt_Connect();

	// Table level constants
	define("EW_REPORT_TABLE_VAR", "ntfattnc", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "ntfattnc_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "ntfattnc_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "ntfattnc_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "ntfattnc_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "ntfattnc_orderby", TRUE);
	
	$company = Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
	$division = Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
	$dept = Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
	$pos = Cek_Access_ListPos("`tbempinfa`.`positionid`");

	$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON 
							`rpt_dailytsa_fix`.`empid` = `tbempinfa`.`empid`  ";
	
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT tbempinfa.empid,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
	As `fullname`,tbempinfa.NIK,`rpt_dailytsa_fix`.`shiftid`,`rpt_dailytsa_fix`.`datem`,
	SUBSTRING(tbempinfa.companyid, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,
	SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,
	substring(tbempinfa.titleid,instr(tbempinfa.titleid,',')+1) as titleid,
	substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,
	substring(tbempinfa.empcatid,instr(tbempinfa.empcatid,',')+1) as empcatid,
	substring(tbempinfa.empstsid,instr(tbempinfa.empstsid,',')+1) as empstsid,
	`rpt_dailytsa_fix`.`timein`,`rpt_dailytsa_fix`.`datem_out`,`rpt_dailytsa_fix`.`timeout`,
	`rpt_dailytsa_fix`.`totalworking`,`rpt_dailytsa_fix`.`normalhour`
	FROM " . $EW_REPORT_TABLE_SQL_FROM;

	$EW_REPORT_TABLE_SQL_WHERE = " (`rpt_dailytsa_fix`.`datem` >='$dttgl') AND 
	(`rpt_dailytsa_fix`.`descr` like '%Data Not Complete%') AND (`rpt_dailytsa_fix`.`leaveid`='') AND 
	(`rpt_dailytsa_fix`.`datem`<>'$dtnow') AND ($division) AND ($dept) ";
	$EW_REPORT_TABLE_SQL_GROUPBY = "";
	$EW_REPORT_TABLE_SQL_HAVING = "";
	$EW_REPORT_TABLE_SQL_ORDERBY = "`rpt_dailytsa_fix`.`datem`,`tbempinfa`.`empcatid`";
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

	if(isset($_POST['btn_fix'])){
		if($_POST['btn_fix']){
			$s="";
		}
	}

	$nRecCount = 0; // Record count
	$nStartGrp = 0; // Start group
	$nStopGrp = 0; // Stop group
	$nTotalGrps = 0; // Total groups
	$nGrpCount = 0; // Group count
	$nDisplayGrps = 10; // Groups per page
	$nGrpRange = 10;

	$sClearExtFilter = "";
	$ewrpt_CustomFilters = array();
	$sFilter = "";

	$nDtls = 107;
	$nGrps = 1;
	$val = ewrpt_InitArray($nDtls, 0);
	$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$grandsmry = ewrpt_InitArray($nDtls, 0);
	$grandmn = ewrpt_InitArray($nDtls, NULL);
	$grandmx = ewrpt_InitArray($nDtls, NULL);

	$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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

	//echo $sSql;

	$nTotalGrps = GetCnt($sSql);
	//echo "311 ".$nTotalGrps." - ".$nDisplayGrps."<br/>";
	
	if ($nDisplayGrps <= 0) // Display all groups
		$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;
	//$nStartGrp = $nDisplayGrp;
	
	$bShowFirstHeader = ($nTotalGrps > 0);

	if (EW_REPORT_EXPORT_ALL && @$sExport <> "")
		$nDisplayGrps = $nTotalGrps;
	else
		SetUpStartGroup(); 

	$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);

?>

<?php include "report/phprptinc/header.php"; ?>
<?php 
if (@$sExport == "") { 
?>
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
	</script>
<?php 
}
 ?>
 
<?php	if (@$sExport == "") {	?>
			<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
				<tr>
					<td colspan="3">
						<div id="ewTop" class="phpreportmaker">
							<a name="top"></a>
<?php 	} 	?>
							<span style="font-weight: bold; font-size:12px">
								<?php $now=date("Y-m-d"); echo "Attendance -> Data Not Complete From ".$dttgl." to ".$now; ?>
							</span>
							
							<?php 	if (@$sExport == "") { ?>
										&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&export=excel&dttgl=<?php echo $_GET['dttgl'];?>">Export to Excel</a>
										<br />
								
							<?php 	} 	?>
							<br /><br />
							
							<?php 	if (@$sExport == "") { ?>
						</div>
					</td>
				</tr>

				<tr>
					<td valign="top"><div id="ewLeft" class="phpreportmaker"></div></td>
					<td valign="top" class="ewPadding">
						<div id="ewCenter" class="phpreportmaker">
							<?php 	} 	?>
						<div id="report_summary">
							<table class="ewGrid" cellspacing="0">
								<tr>
									<td class="ewGridContent">
										<div class="ewGridMiddlePanel">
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
													
													while (($rs && !$rs->EOF) || $bShowFirstHeader) {
																											  
														if ($bShowFirstHeader) {	//Show header
												?>
												<thead>
													<tr class="ewTableHeader">
														<?php 	if (@$sExport <> "") { ?>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">No</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">USERID</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">NIK</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Name</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Department</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Catergory</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Status</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Shift</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Date In</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">In</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Date Out</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Out</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Working</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Normal</td>
																	
														<?php 	} else { ?>
																	<td align="center" class="ewTableHeader">No</td>
																	<td align="center" class="ewTableHeader">USERID</td>
																	<td align="center" class="ewTableHeader">NIK</td>
																	<td align="center" class="ewTableHeader">Name</td>
																	<td align="center" class="ewTableHeader">Department</td>
																	<td align="center" class="ewTableHeader">Category</td>
																	<td align="center" class="ewTableHeader">Status</td>
																	<td align="center" class="ewTableHeader">Shift</td>
																	<td align="center" class="ewTableHeader">Date In</td>
																	<td align="center" class="ewTableHeader">In</td>
																	<td align="center" class="ewTableHeader">Date Out</td>
																	<td align="center" class="ewTableHeader">Out</td>
																	<td align="center" class="ewTableHeader">Working</td>
																	<td align="center" class="ewTableHeader">Normal</td>
																																
														<?php 	} ?>

													</tr>
												</thead>
												
												<tbody>
													<?php
														$bShowFirstHeader = FALSE;
														
														} //$bShowFirstHeader
														
														$nRecCount++;
		
														$sItemRowClass = " class=\"ewTableRow\""; // Set row color
														
														if ($nRecCount % 2 <> 1)
															$sItemRowClass = " class=\"ewTableAltRow\""; // Display alternate color for rows
													?>
													
													<tr>
														<td style="border:solid 1px silver;"<?php echo $sItemRowClass; ?>><?php echo $nRecCount; ?></td>
														<td style="border:solid 1px silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empid); ?></td>														
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_NIK); ?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_fullname);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_deptid);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empcatid);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empstsid);?></td>	
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_shiftid);?></td>								
														
														<td style="<?php echo $color2 . $border2 ;?> text-align:left;">
																<div class="tooltip"><?php echo date("d M Y", strtotime(ewrpt_ViewValue($x_datein))) ?>
																	
																	<?php
																	if (@$sExport == "") { 
																	?>
																		<span class="tooltiptext"><?php
																			list($c, $a, $b) = explode("-", $x_datein);
																			$dtbfr = date("Y-m-d", mktime(0, 0, 0, $a, $b-1, $c));
																			$dtafr = date("Y-m-d", mktime(0, 0, 0, $a, $b+1, $c));
																		
																			//cek tbarawdata where tgl
																			$S_dep="SELECT * FROM tbarawdata where empid='$x_empid' AND datet between '$dtbfr' AND '$dtafr' order by datet,time";																																						
																			$Q_dep=sql_query($S_dep);
																			?>
																			<table>
																				<tr>
																				  <th>No</th>
																				  <th>Date</th>
																				  <th>Time</th>
																				  <th>ID</th>
																				  <th>FK</th>
																				</tr>
																				<?php
																					$no=0;	
																					$otoutside='';			
																					while($dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC)){
																						$no++;
																						?>
																						<tr>
																							<td><?php echo $no;?></td>
																							<td><?php echo date('d-M-Y',strtotime($dty['datet']));?></td>
																							<td><?php echo $dty['time'];?></td>
																							<td><?php echo $dty['nodeid'];?></td>
																							<td><?php echo $dty['fk'];?></td>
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
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $x_timein; ?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php $x_dateout=($x_timeout=="")?"":$x_dateout; echo $x_dateout; ?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $x_timeout;?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php $x_work=($x_work=="00:00")?"":$x_work; echo $x_work;?></td>		
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $x_normal;?></td>
													</tr> 
													
												<?php		
														AccumulateSummary(); // Accumulate page summary
														GetRow(2); // Get next record
														$nGrpCount++;
													} // End while
												?>
												</tbody>
												<tfoot></tfoot>
											</table>
										</div>
										
								<?php 	if (@$sExport == "") { 
											//$n=0;
								?>
											<div class="ewGridLowerPanel">
												<br />
									
												<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&page=1&dttgl=<?php echo $_GET['dttgl']?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
													<table border="0" cellspacing="0" cellpadding="0">
														<tr>
															<td nowrap>
																<?php 
																	if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
																	<?php 
																		if ($Pager->RecordCount > 0) { ?>
																			<table border="0" cellspacing="0" cellpadding="0">
																				<tr>
																					<td><span class="phpreportmaker">Page&nbsp;</span></td>
																					<!--first page button-->
																				<?php 
																						if ($Pager->FirstButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&start=<?php echo $Pager->FirstButton->Start ?>&dttgl=<?php echo $_GET['dttgl']?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--previous page button-->
																				<?php 
																						if ($Pager->PrevButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&start=<?php echo $Pager->PrevButton->Start ?>&dttgl=<?php echo $_GET['dttgl']?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--current page number-->
																					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
																					<!--next page button-->
																				<?php 	if ($Pager->NextButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&start=<?php echo $Pager->NextButton->Start ?>&dttgl=<?php echo $_GET['dttgl']?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--last page button-->
																				<?php 	if ($Pager->LastButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=ntfattnc.php&start=<?php echo $Pager->LastButton->Start ?>&dttgl=<?php echo $_GET['dttgl']?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
																				</tr>
																			</table>
															</td>	
															<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td>
																<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
																<?php 	
																		} else { 
																?>
																	<?php 	if ($sFilter == "0=101") { ?>
																				<span class="phpreportmaker">Please enter search criteria</span>
																	<?php 	} else { ?>
																				<span class="phpreportmaker">No records found</span>
																	<?php 	} ?>
																	
																<?php 	} ?>
															</td>
															
												<?php 	if ($nTotalGrps > 0) { ?>
															<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td align="right" valign="top" nowrap>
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
		
												<?php 	} ?>
											
														</tr>
													</table>
												</form>
											</div>

								<?php 	} ?>
									</td>
								</tr>
							</table>
						</div>

						
			<?php 	if (@$sExport == "") { ?> <!-- Summary Report Ends -->
						</div><br />
					</td>	
					<td valign="top"><div id="ewRight" class="phpreportmaker"></div></td>
				</tr>
				<tr>
					<td colspan="3"><div id="ewBottom" class="phpreportmaker"></div><br /></td>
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

	// echo "wrksql: (rsgrp)" . $wrksql . "<br>";
	// echo $wrksql."<br>";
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
		$GLOBALS['x_fullname'] = $rs->fields('fullname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_NIK'] = $rs->fields('NIK');	
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_shiftid'] = $rs->fields('shiftid');
		$GLOBALS['x_datein'] = $rs->fields('datem');
		$GLOBALS['x_timein'] = $rs->fields('timein');
		$GLOBALS['x_dateout'] = $rs->fields('datem_out');
		$GLOBALS['x_timeout'] = $rs->fields('timeout');
		$GLOBALS['x_work'] = $rs->fields('totalworking');
		$GLOBALS['x_normal'] = $rs->fields('normalhour');
		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_fullname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_positionid'];
		$val[7] = $GLOBALS['x_NIK'];
		$val[8] = $GLOBALS['x_empcatid'];
		$val[9] = $GLOBALS['x_empstsid'];
		$val[10] = $GLOBALS['x_shiftid'];
		$val[11] = $GLOBALS['x_datein'];
		$val[12] = $GLOBALS['x_timein'];
		$val[13] = $GLOBALS['x_dateout'];
		$val[14] = $GLOBALS['x_timeout'];
		$val[15] = $GLOBALS['x_work'];
		$val[16] = $GLOBALS['x_normal'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_fullname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_positionid'] = "";
		$GLOBALS['x_NIK'] = "";
		$GLOBALS['x_empcatid'] = "";
		$GLOBALS['x_empstsid'] = "";
		$GLOBALS['x_shiftid'] = "";
		$GLOBALS['x_datein'] = "";
		$GLOBALS['x_timein'] = "";
		$GLOBALS['x_dateout'] = "";
		$GLOBALS['x_timeout'] = "";
		$GLOBALS['x_work'] = "";
		$GLOBALS['x_normal'] = "";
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
	global $nDisplayGrps, $nStartGrp, $nTotalGrps;
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	if ($sWrk <> "") {
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = $nTotalGrps;//50; // Non-numeric, load default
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
			$nDisplayGrps = $nTotalGrps;//50; // Load default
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
			$_SESSION["sort_ntfattnc_username"] = "";
			$_SESSION["sort_ntfattnc_empid"] = "";
			$_SESSION["sort_ntfattnc_name"] = "";
			$_SESSION["sort_ntfattnc_titleid"] = "";
			$_SESSION["sort_ntfattnc_deptid"] = "";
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
