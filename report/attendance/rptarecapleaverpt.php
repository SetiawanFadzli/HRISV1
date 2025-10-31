<?php
	
	error_reporting(0);
	set_time_limit(0);
	
	include "function_file/function_getsys.php";
	include "function_file/function_cookies.php"; 
	include "report/phprptinc/ewrcfg3.php"; 
	include "report/phprptinc/ewmysql.php"; 
	include "report/phprptinc/ewrfn3.php"; 

	getSystem();
	
	ob_start();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
	header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
	header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache"); // HTTP/1.0

	$starttime = ewrpt_microtime();
	$keico_username=getMyCookies("keico_username");
	$conn = ewrpt_Connect();
	
	
	// Table level constants
	define("EW_REPORT_TABLE_VAR", "rptarecapleaverpt", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptarecapleaverpt_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptarecapleaverpt_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "rptarecapleaverpt_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptarecapleaverpt_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptarecapleaverpt_orderby", TRUE);
	
	if(isset($_GET['from_years'])){
		$from_years=$_GET['from_years'];
	}else{
		$from_years='';
	}

	$fh = @fopen("empid_report_recapleave_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_recapleave_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
		
	if(!empty($theData)){
		$num=0;
		$max_receive="";
	}

	//EXPLODE TANGGAL
	$date_ex=explode(">_<",$theData);
	$theData=$date_ex[0];

	$Arr_ex=explode(",",$theData);
	$Arr_Uniq=array_unique($Arr_ex);
	$Juml_arr=max(array_keys($Arr_Uniq));

	$emp_arr="`tbempinfa`.`empid` IN ( ";
	$JUMLAH_EMP=1;
	for($AA=1;$AA<=$Juml_arr;$AA++){
		if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
			$emp_arr.=",";
			$JUMLAH_EMP++;									
		}
		// echo $Arr_Uniq[$AA]."<br/>";
		$empid=trim($Arr_Uniq[$AA]);
		$emp_arr.="'".$empid."'";
	}
	$emp_arr.=")";

	$where.=" AND ".$emp_arr;

	$EW_REPORT_TABLE_SQL_FROM = " `tbempinfa` ";
	
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT `tbempinfa`.`empid`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
	As `fullname`,`tbempinfa`.`NIK`, `tbempinfa`.`empactive`,`tbempinfa`.`hiredate`,`tbempinfa`.`pointofdate`,
	SUBSTRING(tbempinfa.companyid, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,
	SUBSTRING(tbempinfa.divisionid, INSTR(tbempinfa.divisionid, ',' ) +1 ) AS divisionid,
	SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,
	substring(tbempinfa.titleid,instr(tbempinfa.titleid,',')+1) as titleid,
	substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,
	substring(tbempinfa.empcatid,instr(tbempinfa.empcatid,',')+1) as empcatid,
	substring(tbempinfa.empstsid,instr(tbempinfa.empstsid,',')+1) as empstsid
	FROM " . $EW_REPORT_TABLE_SQL_FROM;

$EW_REPORT_TABLE_SQL_WHERE = " ((`tbempinfa`.`Resigndate` ='') AND (`tbempinfa`.`empactive`='Active')) ".$where;
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empstsid`,`tbempinfa`.`pointofdate`,`tbempinfa`.`hiredate`";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";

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
$nDisplayGrps = 10; // Groups per page
$nGrpRange = 10;

// Clear field for ext filter
$sClearExtFilter = "";

$sFilter = "";

$nDtls = 14;
$nGrps = 1;
$val = ewrpt_InitArray($nDtls, 0);
$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$grandsmry = ewrpt_InitArray($nDtls, 0);
$grandmn = ewrpt_InitArray($nDtls, NULL);
$grandmx = ewrpt_InitArray($nDtls, NULL);

// Set up if accumulation required
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

// Set up groups per page dynamically
SetUpDisplayGrps();

// Set up popup filter
SetupPopup();

// Extended filter
$sExtendedFilter = "";

// Build popup filter
$sPopupFilter = GetPopupFilter();

//echo "popup filter: " . $sPopupFilter . "<br>";
if ($sPopupFilter <> "") {
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}

// No filter
$bFilterApplied = FALSE;

// Get sort
$sSort = getSort();

// Get total count
if(strtolower($DBTYPE)=="sql server"){
	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT_SQL, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, 
	$EW_REPORT_TABLE_SQL_ORDERBY_SQL, $sFilter, @$sSort); 
}else{
	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, 
	$EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort); 
}
//echo $sSql . "<br>";//exit;

$nTotalGrps = GetCnt($sSql);
if ($nDisplayGrps <= 0) // Display all groups
	$nDisplayGrps = $nTotalGrps;
$nStartGrp = 1;

// Show header
$bShowFirstHeader = ($nTotalGrps > 0);

//$bShowFirstHeader = TRUE; // Uncomment to always show header
// Set up start position if not export all

if (EW_REPORT_EXPORT_ALL && @$sExport <> "")
    $nDisplayGrps = $nTotalGrps;
else
    SetUpStartGroup(); 

// Get current page records
$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);
?>

<?php include "report/phprptinc/header.php"; ?>
<?php	if (@$sExport == "") { ?>
			<script type="text/javascript">
				var EW_REPORT_DATE_SEPARATOR = "-";
				if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; 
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
<?php 	} ?>

<?php	if (@$sExport == "") { ?>
			<table width="1158" border="0" cellpadding="0" cellspacing="0" id="ewContainer">	
				<tr>
					<td colspan="3">
						<div id="ewTop" class="phpreportmaker">
							<a name="top"></a>
<?php 	} ?>
							<span style="font-weight: bold; font-size:12px">
								<?php	echo "Attendance -> RECAPITULATION LEAVE REPORT"; ?>
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php	echo "<b>Periode : " . $_GET['from_years'] . "</b>";
								?>
							</span>

							<?php 	if (@$sExport == "") { ?>
										&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										&nbsp;&nbsp;<a href="attendance_report.php?menu=rptarecapleaverpt.php&export=excel&from_years=<?php echo $_GET['from_years'];?>">Export to Excel</a>
										<br /><br />
							<?php 	} ?>
<?php 	if (@$sExport == "") { ?>

						</div>
					</td>
				</tr>
				<tr>	
					<td width="6" valign="top"><div id="ewLeft" class="phpreportmaker"></div></td>
					<td width="1500" valign="top" class="ewPadding">
						<div id="ewCenter" class="phpreportmaker">
<?php 	} ?>
							<div id="report_summary">
								<table width="1500" cellspacing="0" class="ewGrid"><tr>
									<td width="1401" class="ewGridContent">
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
													// echo "266 =>".$x_empstsid."<br/>";
													if($x_empstsid<>"Harian Lepas"){
														if($x_empstsid=="Permanent") { 
															$joindt=$x_activedate;//$rs['hiredate'];
															$hire=substr($joindt,-5,5);
															// echo "271 ->".$x_activedate."<br/>";		
														}elseif($x_empstsid=="Contract") {
															$joindt=$x_joindate;//$rs['pointofdate'];
															$hire=substr($joindt,-5,5);
														}
														
														//masa kerja karyawan
														$now=date("Y-m-d");
														$mk=0;
														if(!isset($joindt)){$joindt="";}
														if($joindt<>""){
															$diff  = date_diff(date_create($joindt), date_create($leavedt));
															$mk=$diff->y;
														}
														
														if($x_empstsid=="Contract" && $mk<10) {
														}else{
															
															//terbit cuti
															$leavedt2=$from_years-2 ."-".$hire;  //misal 2020-2 = 2018
															$leavedt1=$from_years-1 ."-".$hire;  //misal 2020-1 = 2019
															$leavedt=$from_years ."-".$hire; //misal 2020 = 2019
															// echo "re->".$leavedt;
															//expired cuti 2018
															$leavedtold=$from_years-2 ."-".$hire;
															list($c, $a, $b) = explode("-", $leavedtold);
															$leaveexpr2 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
															//expired cuti 2019
															$leavedtold=$from_years-1 ."-".$hire;
															list($c, $a, $b) = explode("-", $leavedtold);
															$leaveexpr1 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
															//expired cuti 2020
															$leavedtold=$from_years ."-".$hire;
															list($c, $a, $b) = explode("-", $leavedtold);
															$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
															
															//cuti tahun sekarang
															If($leavedt<=$now){
																$leavenow=6;
															}else{
																$leavenow=0;
															}
															
															//history tabel 1-2thn lalu 2018
															for ($i=0;$i<=2;$i++){
																//echo "308 ".$i."<br/>";
																$dtold=$from_years-$i;
																$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$x_empid' And yearlv='$dtold' ";
																$exc_sql2 = sql_query($str);
																$dtleave2 = sql_fetch_array($exc_sql2,MYSQLI_ASSOC);
																$leaver[$i]=$dtleave2['rest'];
																$updatel=$dtleave2['update'];
																if(!isset($leaver[$i])){$leaver[$i]="0";}
																if($i==0){$leaver[$i]=$leavenow;}
																//echo "315 ".$leaver[$i]."<br/>";
															}
														}
													}
													
													if(@$sExport <> ""){
														$border1="background-color:#ACB5FD; border:1px solid #000;"; 
														$border2="border:1px solid #000;";
													}else{		
														$border1=""; 
														$border2="";	
													}

													// Show header
													if ($bShowFirstHeader) {
?>
														<thead>
														<tr>
													<?php	if (@$sExport <> "") { ?>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">No</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">UserID</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">NIK</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Name</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Division</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Department</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Status</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Category</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Join Date</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">MK</td>
																<td align="center" colspan="3" class="ewTableHeader" style="<?php echo $border1;?>">Tahun Timbul dan akhir cuti</td>
																<td align="center" colspan="3" class="ewTableHeader" style="<?php echo $border1;?>">Tahun Sisa Cuti</td>
																<td align="center" rowspan="2" class="ewTableHeader" style="<?php echo $border1;?>">Update</td>
																
													<?php 	} else { ?>
																<td rowspan="2" align="center" class="ewTableHeader">No</td>
																<td rowspan="2" align="center" class="ewTableHeader">UserID</td>
																<td rowspan="2" align="center" class="ewTableHeader">NIK</td>
																<td rowspan="2" align="center" class="ewTableHeader">Name</td>
																<td rowspan="2" align="center" class="ewTableHeader">Division</td>
																<td rowspan="2" align="center" class="ewTableHeader">Department</td>
																<td rowspan="2" align="center" class="ewTableHeader">Status</td>
																<td rowspan="2" align="center" class="ewTableHeader">Category</td>
																<td rowspan="2" align="center" class="ewTableHeader">Join Date</td>
																<td rowspan="2" align="center" class="ewTableHeader">MK</td>
																<td colspan="3" align="center" class="ewTableHeader">Tahun Timbul dan akhir cuti</td>
																<td colspan="3" align="center" class="ewTableHeader">Tahun Sisa Cuti</td>
																<td rowspan="2" align="center" class="ewTableHeader">Update</td>
																
													<?php 	} ?>

														</tr>
														<tr>
														<?php	for ($i=1;$i<=2;$i++){
																	if (@$sExport <> "") { ?>
																		<td align="center" class="ewTableHeader" style="<?php echo $border1;?>"><?php echo $from_years-2;?> </td>
																		<td align="center" class="ewTableHeader" style="<?php echo $border1;?>"><?php echo $from_years-1;?> </td>
																		<td align="center" class="ewTableHeader" style="<?php echo $border1;?>"><?php echo $from_years;?> </td>
														<?php 		} else { ?>
																		<td align="center" class="ewTableHeader"><?php echo $from_years-2;?> </td>
																		<td align="center" class="ewTableHeader"><?php echo $from_years-1;?> </td>
																		<td align="center" class="ewTableHeader"><?php echo $from_years;?> </td>
														<?php 		} 
																}	
														?>
														</tr>
														</thead>
														<tbody>
												<?php
														$bShowFirstHeader = FALSE;
													}
													
													$nRecCount++;
													$sItemRowClass = " class=\"ewTableRow\""; // Set row color
		
													if (!isset($ncolor)){
														$ncolor="";
													}
													if (@$sExport <> "") {
														$ncolor++;
														if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
													}

													// Display alternate color for rows
													if ($nRecCount % 2 <> 1)
														$sItemRowClass = " class=\"ewTableAltRow\"";
												?>
														<tr>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo $nRecCount; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_empid) ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_NIK) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_fullname) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_divisionid) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_deptid) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_empstsid) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_empcatid) ?></td>	
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_joindate) ?></td>		
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo $mk; ?></td>		
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php 
																if($x_empstsid=="Contract" && $mk>=10){echo formatTanggal($leavedt2) . " | " . formatTanggal($leaveexpr2);} 
																
																if($x_empstsid=="Permanent"){echo formatTanggal($leavedt2) . " | " . formatTanggal($leaveexpr2);} 
															?>
															</td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
															<?php 
																if($x_empstsid=="Contract" && $mk>=10){echo formatTanggal($leavedt1) . " | " . formatTanggal($leaveexpr1);} 
																
																
																if($x_empstsid=="Permanent"){echo formatTanggal($leavedt1) . " | " . formatTanggal($leaveexpr1);} 
															?>
															</td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php 
																if($x_empstsid=="Contract" && $mk>=10){echo formatTanggal($leavedt)  . " | " . formatTanggal($leaveexpr);}
																
																if($x_empstsid=="Permanent"){echo formatTanggal($leavedt)  . " | " . formatTanggal($leaveexpr);}

																?>
															</td>
															<?php 	for ($i=2;$i>=0;$i--){ ?>
																		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php if($leaver[$i]==0){$lv="";}else{$lv=$leaver[$i];}echo $lv; ?></td>	
															<?php	} ?>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo $updatel; ?></td>
														</tr>
<?php

		// Accumulate page summary
		AccumulateSummary();

		// Get next record
		GetRow(2);
	$nGrpCount++;
} // End while
?>
	</tbody>
	<tfoot>
	</tfoot>
</table>
</div>
<?php if (@$sExport == "") {
		if (!isset($Pager)){
			$Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps);
		}
		if (!isset($_GET['titleid'])){
			$_GET['titleid']="";
		}

?>
<div class="ewGridLowerPanel">
<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapleaverpt.php&page=1&from_years=<?php echo $_GET['from_years']?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapleaverpt.php&start=<?php echo $Pager->FirstButton->Start ?>&from_years=<?php echo $_GET['from_years']?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapleaverpt.php&start=<?php echo $Pager->PrevButton->Start ?>&from_years=<?php echo $_GET['from_years']?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapleaverpt.php&start=<?php echo $Pager->NextButton->Start ?>&from_years=<?php echo $_GET['from_years']?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapleaverpt.php&start=<?php echo $Pager->LastButton->Start ?>&from_years=<?php echo $_GET['from_years']?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($sFilter == "0=101") { ?>
	<span class="phpreportmaker">Please enter search criteria</span>
	<?php } else { ?>
	<span class="phpreportmaker">No records found</span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($nTotalGrps > 0) { ?>
		<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td align="right" valign="top" nowrap><span class="phpreportmaker">Records Per Page&nbsp;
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
		</span></td>
<?php } ?>
	</tr>
</table>
</form>
</div>
<?php } ?>
</td></tr></table>
</div>
<!-- Summary Report Ends -->
<?php if (@$sExport == "") { ?>
	</div><br /></td>
	<!-- Center Container - Report (End) -->
	<!-- Right Container (Begin) -->
	<td width="113" valign="top"><div id="ewRight" class="phpreportmaker">
	<!-- Right slot -->
	</div></td>
	<!-- Right Container (End) -->
</tr>
<!-- Bottom Container (Begin) -->
<tr><td colspan="3"><div id="ewBottom" class="phpreportmaker">
	<!-- Bottom slot -->
	</div><br /></td></tr>
<!-- Bottom Container (End) -->
</table>
<!-- Table Container (End) -->
<?php } ?>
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
		$GLOBALS['x_NIK'] = $rs->fields('NIK');	
		$GLOBALS['x_fullname'] = $rs->fields('fullname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_active'] = $rs->fields('empactive');
		$GLOBALS['x_activedate'] = $rs->fields('hiredate');	
		$GLOBALS['x_joindate'] = $rs->fields('pointofdate');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_fullname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_positionid'];
		$val[7] = $GLOBALS['x_NIK'];
		$val[8] = $GLOBALS['x_empcatid'];
		$val[9] = $GLOBALS['x_empstsid'];
		$val[10] = $GLOBALS['x_divisionid'];
		$val[11] = $GLOBALS['x_active'];
		$val[12] = $GLOBALS['x_activedate'];
		$val[13] = $GLOBALS['x_joindate'];
	} else {		
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_fullname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_positionid']="";
		$GLOBALS['x_NIK']="";
		$GLOBALS['x_empcatid']="";
		$GLOBALS['x_empstsid']="";
		$GLOBALS['x_divisionid']="";
		$GLOBALS['x_divisionid']="";
		$GLOBALS['x_active']="";
		$GLOBALS['x_activedate']="";
		$GLOBALS['x_joindate']="";
		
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
				$nDisplayGrps = $nTotalGrps;//10; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = -1; // Save to session

		// Reset start position (reset command)
		$nStartGrp = 1;
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = $nTotalGrps;//10; // Load default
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
			$_SESSION["sort_rptarecapleaverpt_empid"] = "";
			$_SESSION["sort_rptarecapleaverpt_firstname"] = "";
			$_SESSION["sort_rptarecapleaverpt_deptid"] = "";
			$_SESSION["sort_rptarecapleaverpt_titleid"] = "";
			$_SESSION["sort_rptarecapleaverpt_datem"] = "";
			$_SESSION["sort_rptarecapleaverpt_shiftid"] = "";			
			$_SESSION["sort_rptarecapleaverpt_late"] = "";			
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

function formatTanggal($date){
 // ubah string menjadi format tanggal
 return date('d-m-Y', strtotime($date));
}
?>
