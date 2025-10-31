<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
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
  width: 220px;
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
include "function_file/function_cookies.php"; 

$starttime = ewrpt_microtime();// Get page start time
$keico_username="auto";
$conn = ewrpt_Connect();// Open connection to the database
define("EW_REPORT_TABLE_VAR", "Training_Eval", TRUE);// Table level constants
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "Daily_Report_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "Daily_Report_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "Daily_Report_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "Daily_Report_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "Daily_Report_orderby", TRUE);

// ECHO $_DIVISI
$divid=str_replace("%20"," ",$_GET['divisionid']);
$deptid=str_replace("%20"," ",$_GET['deptid']);
$posid=str_replace("%20"," ",$_GET['posid']);

$divid=str_replace("-amp-","&",$divid);
$deptid=str_replace("-amp-","&",$deptid);
$posid=str_replace("-amp-","&",$posid);
$wa=$_GET['wa'];
$empid_lama ='';

	if(!isset($where)){
		$where="";
	}
	if(!isset($where2)){
		$where2="";
	}


if(($_GET['chkpresent']=="on") && ($_GET['chknotworking']=="on") && ($_GET['chkabsent']=="on") && ($_GET['chkleave']=="on")){
	if($_GET['empid']<>""){
		$where=" and `rpt_dailytsa_fix`.`empid`='$_GET[empid]'";
		$where2=" and [rpt_dailytsa].[empid]='$_GET[empid]'";
	}
}else{
	$check="";
	if($_GET['empid']<>""){
		$where.=" and (`rpt_dailytsa_fix`.`empid`='$_GET[empid]') and (";
		$where2.=" and ([rpt_dailytsa].[empid]='$_GET[empid]') and (";
	}else{
		$where=" and (";
		$where2=" and (";
	}

	if($_GET['chkpresent']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`timein`<>'' or `timeout`<>'')";
		$check2.="([timein]<>'' or [timeout]<>'')";
	}

	if($_GET['chknotworking']<>""){
		if(($check<>"") ||($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`day` <> '0')";
		$check2.="([day] <> '0')";
	}
	
	if($_GET['chkabsent']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`timein`='' and `timeout`='') and (`day`='0') and (`leaveid`='')";
		$check2.="([timein]='' and [timeout]='')";
	}
	
	if($_GET['chkleave']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`leaveid`<>'')";
		$check2.="([leaveid]<>'')";
	}
	
	$where.=$check." )";
	$where2.=$check2 . " )";
	
}


if($divid<>""){
	$where.=" and `tbempinfa`.`divisionid`='$divid'";
}

if($deptid<>""){
	$where.=" and `tbempinfa`.`deptid`='$deptid'";
}

if($posid<>""){
	$where.=" and `tbempinfa`.`positionid`='$posid'";
}
		
if($wa<>""){
	$where.=" and `tbempinfa`.`placeofjob`='$wa'";
}
	


$EW_REPORT_TABLE_SQL_FROM = "`tbtrarequesta_eval`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_FROM2 = "[dbo].[rpt_dailytsa] inner join [dbo].[tbempinfa] on [tbempinfa].[empid]=[rpt_dailytsa].[empid] and [rpt_dailytsa].[username]='$keico_username' where [rpt_dailytsa].[datem] between '$_GET[datepicker]' and '$_GET[datepicker2]' ".$where2."";
$EW_REPORT_TABLE_SQL_SELECT2="SELECT [rpt_dailytsa].[leaveid], [tbempinfa].[empid], 
[tbempinfa].[firstname],[tbempinfa].[midname],[tbempinfa].[lastname],
SUBSTRING([tbempinfa].[companyid], CHARINDEX(',',[tbempinfa].[companyid]) + 1, 50) AS [companyid],
SUBSTRING([tbempinfa].[deptid], CHARINDEX(',',[tbempinfa].[deptid]) + 1, 50) AS [deptid],
substring([tbempinfa].[titleid], CHARINDEX(',',[tbempinfa].[titleid]) + 1, 50) as [titleid],
[rpt_dailytsa].[datem],
[rpt_dailytsa].[datem_out],
[rpt_dailytsa].[day],
[rpt_dailytsa].[shiftid],
[rpt_dailytsa].[timein],
[rpt_dailytsa].[timeout],
[rpt_dailytsa].[breakin],
[rpt_dailytsa].[breakout],
[rpt_dailytsa].[temp5],
[rpt_dailytsa].[totalworking],
[rpt_dailytsa].[normalhour],
[rpt_dailytsa].[late],
[rpt_dailytsa].[splin],
[rpt_dailytsa].[splout],
[rpt_dailytsa].[hour_ot1],
[rpt_dailytsa].[hour_ot2],
[rpt_dailytsa].[hour_ot3],
[rpt_dailytsa].[hour_ot4], 
[rpt_dailytsa].[descr],
[rpt_dailytsa].[overtime]
 FROM " . $EW_REPORT_TABLE_SQL_FROM2;

$EW_REPORT_TABLE_SQL_WHERE = "";

if($_GET['empid']<>""){
	$EW_REPORT_TABLE_SQL_WHERE .= " `empid`='".$_GET['empid']."'";
}

if($_GET['year']<>""){
	if($EW_REPORT_TABLE_SQL_WHERE<>""){
		$EW_REPORT_TABLE_SQL_WHERE .=" AND ";
	}
	$EW_REPORT_TABLE_SQL_WHERE .= " `date` LIKE '%".$_GET['year']."%'";
}

$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
$EW_REPORT_TABLE_SQL_ORDERBY2 = "[tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname], [rpt_dailytsa].[datem] ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";
$af_empid = NULL; // Popup filter for rctid
$af_firstname = NULL; // Popup filter for firstname
$af_deptid = NULL; // Popup filter for midname
$af_titleid = NULL; // Popup filter for lastname
$af_datem = NULL; // Popup filter for companyid
$af_timein = NULL; // Popup filter for divisionid
$af_timeout = NULL; // Popup filter for deptid
$af_projectid = NULL; // Popup filter for titleid
$af_remark = NULL; // Popup filter for provider
$sExport = @$_REQUEST["export"]; // Load export request

if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
}

if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
}

// Initialize common variables
// Paging variables
$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 50; // Groups per page
$nGrpRange = 50;
$sClearExtFilter = "";// Clear field for ext filter
// Non-Text Extended Filters
// Text Extended Filters
// Custom filters
$ewrpt_CustomFilters = array();
$x_empid = NULL;// Field variables
$x_firstname = NULL;
$x_deptid = NULL;
$x_titleid = NULL;
$x_datem = NULL;
$x_timein = NULL;
$x_timeout = NULL;
$x_projectid = NULL;
$x_remark = NULL;
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;// Detail variables
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_timein = NULL; $t_timein = NULL; $ft_timein = 200; $rf_timein = NULL; $rt_timein = NULL;
$o_timeout = NULL; $t_timeout = NULL; $ft_timeout = 200; $rf_timeout = NULL; $rt_timeout = NULL;
$o_projectid = NULL; $t_projectid = NULL; $ft_projectid = 200; $rf_projectid = NULL; $rt_projectid = NULL;
$o_normalhour = NULL; $t_normalhour = NULL; $ft_normalhour = 200; $rf_normalhour = NULL; $rt_normalhour = NULL;
$o_overtime = NULL; $t_overtime = NULL; $ft_overtime = 200; $rf_overtime = NULL; $rt_overtime = NULL;
$o_remark = NULL; $t_remark = NULL; $ft_remark = 200; $rf_remark = NULL; $rt_remark = NULL;
$sFilter = ""; // Filter
// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);// Set up if accumulation required

SetUpDisplayGrps();// Set up groups per page dynamically
SetupPopup();// Set up popup filter


$sExtendedFilter = "";// Extended filter
$sPopupFilter = GetPopupFilter();// Build popup filter


if ($sPopupFilter <> "") {//echo "popup filter: " . $sPopupFilter . "<br>";
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}

$bFilterApplied = FALSE;// No filter
$sSort = getSort();// Get sort

$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);

// echo "220 =>".$EW_REPORT_TABLE_SQL_FROM;

// echo $sSql."<br/>";

$nTotalGrps = GetCnt($sSql);
// echo "ttl ".$nTotalGrps."<br/>";

if ($nDisplayGrps <= 0){ // Display all groups
	$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;
}


$bShowFirstHeader = ($nTotalGrps > 0);// Show header


if (EW_REPORT_EXPORT_ALL && @$sExport <> ""){// Set up start position if not export all
	 SetUpStartGroup(); 
}else{
    SetUpStartGroup(); 
}



$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);// Get current page records


include "report/phprptinc/header.php";

if (@$sExport == "") { ?>
	<script type="text/javascript">
		var EW_REPORT_DATE_SEPARATOR = "-";
		if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
	</script>
<?php 
}

if (@$sExport == "") { ?>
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
		var EW_REPORT_POPUP_NO_VALUE = "No value selected!";// popup fields
	</script>
<?php 
} 

if (@$sExport == "") { 
?>
	<table width="1200" border="0" cellpadding="0" cellspacing="0" id="ewContainer"><!-- Table Container (Begin) -->
		<tr>
			<td colspan="3">
				<div id="ewTop" class="phpreportmaker"><!-- Top Container (Begin) -->
					<a name="top"></a><!-- top slot -->
<?php 
} 

if (@$sExport == "") { 
?>
	<a href="<?php echo $uri;?>?menu=rpttrarequesta_eval_rpt.php&export=html&getreport=<?php echo $_GET['getreport']?>&empid=<?php echo $_GET['empid']?>&year=<?php echo $_GET['year']?>">Printer Friendly</a>&nbsp;&nbsp;
	<a href="<?php echo $uri;?>?menu=rpttrarequesta_eval_rpt.php&export=excel&getreport=<?php echo $_GET['getreport']?>&empid=<?php echo $_GET['empid']?>&year=<?php echo $_GET['year']?>">Export to Excel</a>&nbsp;&nbsp;
	<a href="<?php echo $uri;?>?menu=rpttrarequesta_eval_rpt.php&export=word&getreport=<?php echo $_GET['getreport']?>&empid=<?php echo $_GET['empid']?>&year=<?php echo $_GET['year']?>">Export to Word</a>
	<?php
		if($_GET['rollback']==1){
	?>
	&nbsp;&nbsp;&nbsp;&nbsp;<button><a href="<?php echo $uri;?>?menu=rpttrarequesta_eval_rpt.php&fix=fix_report&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Save To Fix Report</a></button>
	<?php
		}
	?>
	<br /><br />
<?php
} 

 if (@$sExport == "") { 
 ?>
				</div>
			</td>
		</tr>
		<tr><!-- Top Container (End) -->
			<td width="6" valign="top">
				<div id="ewLeft" class="phpreportmaker"><!-- Left Container (Begin) -->
				</div><!-- Left slot -->
			</td>
			<td width="902" valign="top" class="ewPadding">
				<div id="ewCenter" class="phpreportmaker"><!-- Left Container (End) --><!-- Center Container - Report (Begin) -->
				<!-- center slot -->
<?php 
}
?>
					<div id="report_summary"><!-- summary report starts -->
						<table width="1800" cellspacing="0" class="ewGrid">
							<tr>
								<td width="1401" class="ewGridContent">
									<div class="ewGridMiddlePanel"><!-- Report Grid (Begin) -->
										<table class="ewTable ewTableSeparate" cellspacing="0">
											<?php
											if(EW_REPORT_EXPORT_ALL && @$sExport <> ""){// Set the last group to display if not export all
												$nStopGrp = $nTotalGrps;
											}else{
												$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
											}

											if (intval($nStopGrp) > intval($nTotalGrps)){// Stop group <= total number of groups
												$nStopGrp = $nTotalGrps;
												$nRecCount = 0;
											}

											if ($nTotalGrps > 0) {// Get first row
												GetRow(1);
												$nGrpCount = 1;
											}
											$r=0;
											
											// while (($rs && !$rs->EOF) || $bShowFirstHeader) {
											while (($rs && !$rs->EOF) || $bShowFirstHeader){
												// echo "sql=>".$sSql."<br/>";
												if(@$sExport <> ""){
													$border1="background-color:#ACB5FD; border:1px solid #000;"; 
													$border2="border:1px solid #000;";
												}else{		
													$border1=""; 
													$border2="";	
												}
												
												if ($bShowFirstHeader) {// Show header
												?>
													<thead>
														<tr>
															<?php 
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Timestamp
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Timestamp</td>
																		</tr>
																	</table>
																</td>
															<?php
															} 
															 
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Nama Pelatihan
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Nama Pelatihan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Lembaga penyelenggara pelatihan
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Lembaga penyelenggara pelatihan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Tanggal Awal Pelatihan
																</td>
															<?php 
															} else { 
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Tanggal Awal Pelatihan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Tanggal Akhir Pelatihan
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Tanggal Akhir Pelatihan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Instruktur 1
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Instruktur 1</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Instruktur 2
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Instruktur 2</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Pengetahuan umum mengenai bahan pelatihan (Instruktur 1)
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Pengetahuan umum mengenai bahan pelatihan (Instruktur 1)</td>
																		</tr>
																	</table>
																</td>
															<?php
															} 
															
															if(@$sExport <> ""){
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Pengetahuan umum mengenai bahan pelatihan (Instruktur 2)
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Pengetahuan umum mengenai bahan pelatihan (Instruktur 2)</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Kejelasan penyampaian materi (Instruktur 1)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Kejelasan penyampaian materi (Instruktur 1)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Kejelasan penyampaian materi (Intruktur 2)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Kejelasan penyampaian materi (Intruktur 2)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Cara penyampaian (Menarik atau membosankan) (Instruktur 1)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Cara penyampaian (Menarik atau membosankan) (Instruktur 1)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Cara penyampaian (Menarik atau membosankan) (Instruktur 2)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Cara penyampaian (Menarik atau membosankan) (Instruktur 2)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Respon terhadap pertanyaan dari peserta (Instruktur 1)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Respon terhadap pertanyaan dari peserta (Instruktur 1)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Respon terhadap pertanyaan dari peserta (Instruktur 2)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Respon terhadap pertanyaan dari peserta (Instruktur 2)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Pengaturan waktu yang baik (Instruktur 1)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Pengaturan waktu yang baik (Instruktur 1)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Pengaturan waktu yang baik (Instruktur 2)
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader">
																		<table cellspacing="0" class="ewTableHeaderBtn">
																			<tr>
																				<td>Pengaturan waktu yang baik (Instruktur 2)</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Mutu Materi Pelatihan
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Mutu Materi Pelatihan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Mutu Workshop / Studi Kasus
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Mutu Workshop / Studi Kasus</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Apakah pelatihan ini bermanfaat untuk Anda?
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Apakah pelatihan ini bermanfaat untuk Anda?</td>
																		</tr>
																	</table>
																</td>
															<?php 
															}
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Apakah Akomodasi yang disediakan menarik bagi Anda?
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Apakah Akomodasi yang disediakan menarik bagi Anda?</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Secara Keseluruhan, apakah pelatihan ini memenuhi ekspektasi Anda
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Secara Keseluruhan, apakah pelatihan ini memenuhi ekspektasi Anda</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Kelebihan dari pelatihan ini
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Kelebihan dari pelatihan ini</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Kekurangan dari pelatihan ini
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Kekurangan dari pelatihan ini</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Pelatihan-pelatihan apa yang anda ingin ikuti?
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Pelatihan-pelatihan apa yang anda ingin ikuti?</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Apakah anda ingin merekomendasikan pelatihan ini kepada rekan anda
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Apakah anda ingin merekomendasikan pelatihan ini kepada rekan anda</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Nama
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Nama</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Jabatan
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Jabatan</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Departement
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Departement</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Jika tidak, sebutkan alasannya
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Jika tidak, sebutkan alasannya</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$bShowFirstHeader = FALSE;
												}
														$nRecCount++;
														$sItemRowClass = " class=\"ewTableRow\"";// Set row color
		
														if (!isset($ncolor)){
															$ncolor="";
														}
														if (@$sExport <> "") {
															$ncolor++;
															if($ncolor % 2 == 0){
																$color="background:#F9F9F9;";
															}else{
																// $color="background:#FFF;";
															}
														}
														
														if ($nRecCount % 2 <> 1)// Display alternate color for rows
															$sItemRowClass = " class=\"ewTableAltRow\"";
														
														$color2="";
														
														$out=ewrpt_ViewValue($x_timeout);
														$day=ewrpt_ViewValue($x_day);
														
														if (strlen($out) == 5){
															if($out <= '14:45' && $day == 0) $color2="color: orange; ";
														} //
														
														if (ewrpt_ViewValue($x_late) != '00:00'){
															$color2="color: red; "; 
														}
														
														if($empid_lama<>$x_empid){
															$compx="";
															$deptx="";
															$post="";
														}
														
														$empid_lama=$x_empid;
														
														?>
														<tr>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo ewrpt_ViewValue($id) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $pelatihan; ?>
															</td>	
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php
																	echo $perusahaan;
																?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php
																	echo $date;
																?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php
																	echo $datetl;
																?>
															</td>		
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php
																	echo $instruktur1;
																?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php 
																	echo $instruktur2;
																?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $taskA1; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskB1; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskA2; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskB2; ?>
															</td>
															 <td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskA3; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskB3; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskA4; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskB4; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $taskA5; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $taskB5; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $mutu_materi; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $mutu_workshop; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $common_value1; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $common_value2; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $advantages; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $deficiency; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $next_training; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $recomendation; ?>
															</td>
															<?php
																$S_rec="SELECT * FROM `tbtrarequesta_eval` WHERE `empid`='$empid_recomendation'";
																$Q_rec=sql_query($S_rec);
																$D_rec=sql_fetch_array($Q_rec);
																list($posid,$posname)=explode(",",$D_rec['positionid']);
																list($depid,$depname)=explode(",",$D_rec['deptid']);
															?>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $empid_recomendation; ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $posname; ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $depname; ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $reason_reject; ?>
															</td>
															
														</tr>
														<?php
														
														AccumulateSummary();// Accumulate page summary

														GetRow(2);// Get next record
														
														$nGrpCount++;
											} // End while
											?>
													</tbody>
													<tfoot>
													</tfoot>
										</table>
									</div>
									<?php 
									if(@$sExport == ""){
										if (!isset($Pager)){
											$Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps);
										}
										if (!isset($_GET['getreport'])){
											$_GET['getreport']="";
										}
										if (!isset($_GET['titleid'])){
											$_GET['titleid']="";
										}
									?>
										<div class="ewGridLowerPanel">
											<form action="<?php echo $uri;?>?menu=rptadailytsarpt.php&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=0&divisionid=<?php echo $_GET['divisionid']?>&deptid=<?php echo $_GET['deptid']?>&posid=<?php echo $_GET['titleid']?>&wa=<?php echo $_GET['wa']?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
												<table border="0" cellspacing="0" cellpadding="0">
													<tr>
														<td nowrap>
															<?php
															
															if ($Pager->RecordCount > 0) { 
															?>
																<table border="0" cellspacing="0" cellpadding="0">
																	<tr>
																		<td>
																			<span class="phpreportmaker">Page&nbsp;</span>
																		</td>
																		<?php 
																		if ($Pager->FirstButton->Enabled) {
																		?><!--first page button-->
																			<td>
																				<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&start=<?php echo $Pager->FirstButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=0&divisionid=<?php echo $_GET['divisionid']?>&deptid=<?php echo $_GET['deptid']?>&posid=<?php echo $_GET['titleid']?>&wa=<?php echo $_GET['wa']?>">
																					<img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0">
																				</a>
																			</td>
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0">
																			</td>
																		<?php 
																		}
																		
																		if ($Pager->PrevButton->Enabled) { 
																		
																		?>
																			<td><!--previous page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&start=<?php echo $Pager->PrevButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=0&divisionid=<?php echo $_GET['divisionid']?>&deptid=<?php echo $_GET['deptid']?>&posid=<?php echo $_GET['titleid']?>&wa=<?php echo $_GET['wa']?>">
																					<img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0">
																				</a>
																			</td>
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0">
																			</td>
																		<?php
																		}
																		?>
																		<td><!--current page number-->
																			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4">
																		</td>
																		<?php
																		
																		if ($Pager->NextButton->Enabled) {
																		
																		?>
																			<td><!--next page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&start=<?php echo $Pager->NextButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=0&divisionid=<?php echo $_GET['divisionid']?>&deptid=<?php echo $_GET['deptid']?>&posid=<?php echo $_GET['titleid']?>&wa=<?php echo $_GET['wa']?>">
																					<img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0">
																				</a>
																			</td>	
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0">
																			</td>
																		<?php 
																		} 
																		
																		if ($Pager->LastButton->Enabled) { 
																		?>
																			<td><!--last page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&start=<?php echo $Pager->LastButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=0&divisionid=<?php echo $_GET['divisionid']?>&deptid=<?php echo $_GET['deptid']?>&posid=<?php echo $_GET['titleid']?>&wa=<?php echo $_GET['wa']?>">
																					<img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0">
																				</a>
																			</td>	
																		<?php
																		} else {
																		?>
																			<td>
																				<img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0">
																			</td>
																		<?php 
																		} 
																		?>
																			<td>
																				<span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span>
																			</td>
																	</tr>
																</table>
														</td>	
														<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
														<td>
															<span class="phpreportmaker"> 
																<?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?>
															</span>
															<?php 
															} else { 
															
																if ($sFilter == "0=101") { 
															?>
																	<span class="phpreportmaker">Please enter search criteria</span>
																<?php 
																}else{
																?>
																	<span class="phpreportmaker">No records found</span>
																<?php 
																}
																?>
															<?php 
															} 
															?>
														</td>
														<?php
														if ($nTotalGrps > 0) {
														?>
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
															<td>
																<?php
																if($_GET['rollback']==1){
																?>
																	&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" name="btn_fix" value="Save To Fix Report"/>
																<?php
																}
																?>
															</td>
														<?php 
														} 
														?>
													</tr>
												</table>
											</form>
										</div>
									<?php 
									}
									?>
								</td>
							</tr>
						</table>
					</div>
					<?php 
					if(@$sExport == ""){
					?><!-- Summary Report Ends -->
						</div><br />
						</td>
						<td width="113" valign="top">
							<div id="ewRight" class="phpreportmaker">
							</div>
						</td><!-- Right slot -->
					</tr><!-- Right Container (End) -->
					<tr><!-- Bottom Container (Begin) -->
						<td colspan="3">
							<div id="ewBottom" class="phpreportmaker">
							</div>
							<br />
						</td><!-- Bottom slot -->
					</tr>
				</table><!-- Bottom Container (End) --><!-- Table Container (End) -->

<?php 
} 
$conn->Close();

if (defined("EW_REPORT_DEBUG_ENABLED")){// display elapsed time
	echo ewrpt_calcElapsedTime($starttime);
}

include "report/phprptinc/footer.php"; 

function AccumulateSummary() {// Accummulate summary
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

				} else {// skip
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


function ResetLevelSummary($lvl) {// Reset level summary
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	
	$cntx = count($smry);// Clear summary values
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


function AccumulateGrandSummary() {// Accummulate grand summary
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


function GetCnt($sql) {// Get count
	global $conn;
	
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	//echo "koneksi".	$cnt."<br>";
	return $cnt;
}


function GetRs($sql, $start, $grps) {// Get rs
	global $conn;
	
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}


function GetRow($opt) {// Get row values
	global $rs, $val;
	
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['id'] = $rs->fields('input_date');
		$GLOBALS['pelatihan'] = $rs->fields('pelatihan');
		$GLOBALS['perusahaan'] = $rs->fields('perusahaan');
		$GLOBALS['instruktur1'] = $rs->fields('instruktur1');
		$GLOBALS['instruktur2'] = $rs->fields('instruktur2');
		$GLOBALS['taskA1'] = $rs->fields('taskA1');
		$GLOBALS['taskB1'] = $rs->fields('taskB1');
		$GLOBALS['taskA2'] = $rs->fields('taskA2');
		$GLOBALS['taskB2'] = $rs->fields('taskB2');
		$GLOBALS['taskA3'] = $rs->fields('taskA3');
		$GLOBALS['taskB3'] = $rs->fields('taskB3');
		$GLOBALS['taskA4'] = $rs->fields('taskA4');
		$GLOBALS['taskB4'] = $rs->fields('taskB4');
		$GLOBALS['taskA5'] = $rs->fields('taskA5');
		$GLOBALS['taskB5'] = $rs->fields('taskB5');
		$GLOBALS['mutu_materi'] = $rs->fields('mutu_materi');
		$GLOBALS['mutu_workshop'] = $rs->fields('mutu_workshop');
		$GLOBALS['common_value1'] = $rs->fields('common_value1');
		$GLOBALS['common_value2'] = $rs->fields('common_value2');
		$GLOBALS['advantages'] = $rs->fields('advantages');
		$GLOBALS['deficiency'] = $rs->fields('deficiency');	
		$GLOBALS['next_training'] = $rs->fields('next_training');	
		$GLOBALS['recomendation'] = $rs->fields('recomendation');	
		$GLOBALS['empid_recomendation'] = $rs->fields('empid_recomendation');	
		$GLOBALS['reason_reject'] = $rs->fields('reason_reject');
		$GLOBALS['date']=$rs->fields('date');
		$GLOBALS['datetl']=$rs->fields('datetl');
			
		//$GLOBALS['x_OV1'] = $rs->fields('OV1');
		//$GLOBALS['x_OV2'] = $rs->fields('OV2');
		//$GLOBALS['x_OV3'] = $rs->fields('OV3');
		//$GLOBALS['x_OV4'] = $rs->fields('OV4');
		
		$val[1] = $GLOBALS['id'];
		$val[2] = $GLOBALS['pelatihan'];
		$val[3] = $GLOBALS['perusahaan'];
		$val[4] = $GLOBALS['instruktur1'];
		$val[5] = $GLOBALS['instruktur2'];
		$val[6] = $GLOBALS['taskA1'];
		$val[7] = $GLOBALS['taskB1'];
		$val[8] = $GLOBALS['taskA2'];
		$val[9] = $GLOBALS['taskB2'];
		$val[10] = $GLOBALS['taskA3'];
		$val[11] = $GLOBALS['taskB3'];
		$val[12] = $GLOBALS['taskA4'];
		$val[13] = $GLOBALS['taskB4'];
		$val[14] = $GLOBALS['taskA5'];
		$val[15] = $GLOBALS['taskB5'];
		$val[16] = $GLOBALS['mutu_materi'];		
		$val[17] = $GLOBALS['mutu_workshop'];		
		$val[18] = $GLOBALS['common_value1'];		
		$val[19] = $GLOBALS['common_value2'];		
		$val[20] = $GLOBALS['advantages'];		
		$val[21] = $GLOBALS['deficiency'];		
		$val[22] = $GLOBALS['next_training'];		
		$val[23] = $GLOBALS['recomendation'];
		$val[24] = $GLOBALS['empid_recomendation'];
		$val[25] = $GLOBALS['reason_reject'];
		//$val[25] = $GLOBALS['x_OV1'];
		//$val[26] = $GLOBALS['x_OV2'];
		//$val[27] = $GLOBALS['x_OV3'];
		//$val[28] = $GLOBALS['x_OV4'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_datem'] = "";
		$GLOBALS['x_day'] = "";
		$GLOBALS['x_shiftid'] = "";
		$GLOBALS['x_timein'] = "";
		$GLOBALS['x_timeout'] = "";
		$GLOBALS['x_breakout'] ="";
		$GLOBALS['x_breakin'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_totalworking'] = "";
		$GLOBALS['x_normalhour']="";
		$GLOBALS['x_late']="";	
		$GLOBALS['x_overtime']="";	
		$GLOBALS['x_hour_ot1']="";	
		$GLOBALS['x_hour_ot2']="";	
		$GLOBALS['x_hour_ot3']="";	
		$GLOBALS['x_hour_ot4']="";	
		$GLOBALS['x_totalot']="";
		$GLOBALS['x_descr'] = "";	
		$GLOBALS['x_datem_out']="";
		//$GLOBALS['x_OV1']="";
		//$GLOBALS['x_OV2']="";
		//$GLOBALS['x_OV3']="";
		//$GLOBALS['x_OV4']="";
	}
}


function SetUpStartGroup() {//  Set up starting group
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	
	if ($nDisplayGrps == 0)// Exit if no groups
		return;

	
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {// Check for a 'start' parameter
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

	
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter // Check if correct start group counter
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


function SetupPopup() {// Set up popup
	global $conn, $sFilter;

	if (count($_POST) > 0) {// Initialize popup	// Process post back form
		$sName = @$_POST["popup"]; // Get popup form name
		
		if ($sName <> "") {
			$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				
				if (trim($arValues[0]) == ""){ // Select all
					$arValues = EW_REPORT_INIT_VALUE;
					$_SESSION["sel_$sName"] = $arValues;
					$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
					$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
					ResetPager();
				}
			}
		}
	} elseif (@$_REQUEST["cmd"] <> "") {// Get 'reset' command
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}
}// Load selection criteria to array


function ResetPager() {// Reset pager
	global $nStartGrp, $nTotalGrps;// Reset start position (reset command)
	
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}

function SetUpDisplayGrps() {// Set up number of groups displayed per page
	global $nDisplayGrps, $nStartGrp;
	
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	
	if ($sWrk <> "") {
		
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 100; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session
		$nStartGrp = 1;// Reset start position (reset command)
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 50; // Load default
		}
	}
}

function GetPopupFilter() {// Return poup filter
	$sWrk = "";
	return $sWrk;
}


//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort(){
		if(!isset($_REQUEST['cmd'])){
			$_REQUEST['cmd']="";
		}
	echo $_REQUEST['cmd'];// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_Daily_Report_empid"] = "";
			$_SESSION["sort_Daily_Report_firstname"] = "";
			$_SESSION["sort_Daily_Report_deptid"] = "";
			$_SESSION["sort_Daily_Report_titleid"] = "";
			$_SESSION["sort_Daily_Report_datem"] = "";
			$_SESSION["sort_Daily_Report_day"] = "";
			$_SESSION["sort_Daily_Report_shiftid"] = "";
			$_SESSION["sort_Daily_Report_timein"] = "";
			$_SESSION["sort_Daily_Report_timeout"] = "";
			$_SESSION["sort_Daily_Report_breaout"] = "";
			$_SESSION["sort_Daily_Report_breakin"] = "";
			$_SESSION["sort_Daily_Report_temp5"] = "";
			$_SESSION["sort_Daily_Report_totalworking"] = "";
			$_SESSION["sort_Daily_Report_normalhour"] = "";
			$_SESSION["sort_Daily_Report_late"] = "";			
			$_SESSION["sort_Daily_Report_overtime"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot1"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot2"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot3"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot4"] = "";			
			$_SESSION["sort_Daily_Report_totalot"] = "";			
			$_SESSION["sort_Daily_Report_remark"] = "";
			//$_SESSION["sort_Daily_Report_OV1"] = "";	
			//$_SESSION["sort_Daily_Report_OV2"] = "";	
			//$_SESSION["sort_Daily_Report_OV3"] = "";	
			//$_SESSION["sort_Daily_Report_OV4"] = "";	
		}
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {// Check for an Order parameter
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
