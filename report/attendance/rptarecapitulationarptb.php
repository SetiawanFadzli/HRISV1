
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
  width: 520px;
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
// session_start();
ob_start();
if(isset($_GET['empid'])){
	$empid=$_GET['empid'];
}else{
	$empid='';
}
if(isset($_GET['companyid'])){
	$companyid=$_GET['companyid'];
}else{
	$companyid='';
}
if(ISSET($_GET['divisionid'])){
	$divisionid=$_GET['divisionid'];
	$divisionid=str_replace("_", "&", $_GET["divisionid"]);		
}else{
	$divisionid='';
}
if(isset($_GET['deptid'])){
	$deptid=$_GET['deptid'];
	$deptid=str_replace("_", "&", $_GET["deptid"]);
}else{
	$deptid='';
}
if(isset($_GET['periode'])){
	$periode=$_GET['periode'];
}else{
	$periode='';
}
if(isset($_GET['startdate'])){
	$startdate=$_GET['startdate'];
}else{
	$startdate='';
}
if(isset($_GET['enddate'])){
	$enddate=$_GET['enddate'];
}else{
	$enddate='';
}
if(isset($_GET['startdateprev'])){
	$startdateprev=$_GET['startdateprev'];
}else{
	$startdateprev='';
}
if(isset($_GET['enddateprev'])){
	$enddateprev=$_GET['enddateprev'];
}else{
	$enddateprev='';
}
if(isset($_GET['wa'])){	
	$wa=$_GET['wa'];
}else{
	$wa='';
}
		
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_cookies.php"; ?>
<?php
  $keico_username=getMyCookies("keico_username");

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptarecapitulationarpt", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptarecapitulationarpt_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptarecapitulationarpt_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptarecapitulationarpt_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptarecapitulationarpt_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptarecapitulationarpt_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`rep_sum_daily` INNER JOIN `tbempinfa` on `rep_sum_daily`.`empid`=`tbempinfa`.`empid`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "`rep_sum_daily`.`username`='$keico_username' AND (`tbempinfa`.Resigndate ='') AND (`tbempinfa`.`empactive`='Active') ";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`empstsid`";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;

?>
<?php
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

// Initialize common variables
// Paging variables

$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 10; // Groups per page
$nGrpRange = 10;

// Clear field for ext filter
$sClearExtFilter = "";

// Non-Text Extended Filters
// Text Extended Filters
// Custom filters

$ewrpt_CustomFilters = array();

;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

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

// Set up if accumulation required
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);

// echo $sSql."<br/>";exit;

//convert_query($sSql);
$nTotalGrps = GetCnt($sSql);
//convert_query($sSql);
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
<?php if (@$sExport == "") { ?>
<!-- Table Container (Begin) -->
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } ?>
<span style="font-weight: bold;	color: #900; font-size:12px">Attendance -> Recapitulation Report</span>
<br /><br /><br />
<?php
	echo "<b>Periode : " . $_SESSION["date1"] . "&nbsp; &nbsp; To &nbsp; &nbsp;" . $_SESSION["date2"] . "</b>";
?>
<br /><br /><br />
<?php if (@$sExport == "") { ?>
&nbsp;&nbsp;<!--<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=html">Printer Friendly</a>-->
&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<!--<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=word">Export to Word</a>-->

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?php
	if(strtolower($keico_username)<>"everyone"){
?>
<a  href="javascript:Popup('<?php echo $uri;?>?menu=rptabsentaddrpt.php&empid=<?php echo $empid;?>&companyid=<?php echo $companyid;?>&divisionid=<?php echo $divisionid;?>&deptid=<?php echo $deptid;?>&periode=<?php echo $periode;?>&startdate=<?php echo $startdate;?>&enddate=<?php echo $enddate;?>&startdateprev=<?php echo $startdateprev;?>&enddateprev=<?php echo $enddateprev;?>&wa=<?php echo $wa;?>')" >Absent</a>
&nbsp;&nbsp;&nbsp;&nbsp;<a  href="javascript:Popup('<?php echo $uri;?>?menu=rptlateinaddrpt.php&empid=<?php echo $empid;?>&companyid=<?php echo $companyid;?>&divisionid=<?php echo $divisionid;?>&deptid=<?php echo $deptid;?>&periode=<?php echo $periode;?>&startdate=<?php echo $startdate;?>&enddate=<?php echo $enddate;?>&startdateprev=<?php echo $startdateprev;?>&enddateprev=<?php echo $enddateprev;?>&wa=<?php echo $wa;?>')" >Late IN</a>
&nbsp;&nbsp;&nbsp;&nbsp;<a  href="javascript:Popup('<?php echo $uri;?>?menu=rptawhaddrpt.php&empid=<?php echo $empid;?>&companyid=<?php echo $companyid;?>&divisionid=<?php echo $divisionid;?>&deptid=<?php echo $deptid;?>&periode=<?php echo $periode;?>&startdate=<?php echo $startdate;?>&enddate=<?php echo $enddate;?>&startdateprev=<?php echo $startdateprev;?>&enddateprev=<?php echo $enddateprev;?>&wa=<?php echo $wa;?>')" >Work Hour</a>
<?php
	}
?>
<?php } ?>
<br /><br />
<?php if (@$sExport == "") { ?>
</div></td></tr>
<!-- Top Container (End) -->
<tr>
	<!-- Left Container (Begin) -->
	<td valign="top"><div id="ewLeft" class="phpreportmaker">
	<!-- Left slot -->
	</div></td>
	<!-- Left Container (End) -->
	<!-- Center Container - Report (Begin) -->
	<td valign="top" class="ewPadding"><div id="ewCenter" class="phpreportmaker">
	<!-- center slot -->
<?php } ?>
<!-- summary report starts -->
<div id="report_summary">
<table class="ewGrid" cellspacing="0"><tr>
	<td class="ewGridContent">
<!-- Report Grid (Begin) -->
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0">
<?php

// Set the last group to display if not export all
if (EW_REPORT_EXPORT_ALL && @$sExport <> "") {
	$nStopGrp = $nTotalGrps;
} else {
	$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
}

// Stop group <= total number of groups
if (intval($nStopGrp) > intval($nTotalGrps))
	$nStopGrp = $nTotalGrps;
$nRecCount = 0;

// Get first row
if ($nTotalGrps > 0) {
	GetRow(1);
	$nGrpCount = 1;
}
while (($rs && !$rs->EOF) || $bShowFirstHeader) {
	$n=0;
	$query="Select * from `tbtleavea` order by `tbtleavea`.`leaveid` asc";
	$mysql=sql_query($query);
  
	while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$n++;
		$ketleave[$n]=$row['leaveid'];	
		$ketname[$n]=$row['leavename'];	  
	}
  
	// Show header
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">USERID</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>USERID</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">NIK</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>NIK</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Name</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Name</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Department</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Department</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Catergory</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Category</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Status</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Status</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="right" class="ewTableHeader">Working</td>
<?php } else { ?>
		<td rowspan="2" align="right" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Working</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Normal</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Normal</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Real Late</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Real Late</td></tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td  align="center" class="ewTableHeader">Late</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Late</td></tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" align="center">Overtime</td>
<?php } else { ?>
		<td class="ewTableHeader" >
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td align="center">Overtime</td></tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">PSR</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>PSR</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">PSH</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>PSH</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">NC</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>NC</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">CH</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>CH</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">LT</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>LT</td></tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">A</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td>A</td></tr></table>
		</td>
<?php } 
  for ($i=1;$i<=$n;$i++){
	if (@$sExport <> "") { 
?>
		<td valign="bottom" class="ewTableHeader"><?php echo $ketleave[$i];?></td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr><td><?php echo $ketleave[$i];?></td></tr></table>
		</td>
<?php 
	}
  }
?>
	</tr>
	</thead>
	<tbody>
<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";

		// Display alternate color for rows
		if ($nRecCount % 2 <> 1)
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		<td <?php echo $sItemRowClass; ?>>
			<?php
			if (@$sExport == "") {
			?>
			<div class="dropdown">
			  <button class="dropbtn"><?php echo ewrpt_ViewValue($x_empid) ?></button>
			  <div class="dropdown-content">				
				<div class="tooltip"><a href="#">Daily Report </a>
					<span class="tooltiptext"><?php
						//cek tbarawdata where tgl
						
						$S_dep="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem` between '".$startdate."' and '".$enddate."' order by `datem` asc";
						// echo $S_dep."<br>";
						$Q_dep=sql_query($S_dep);
						?>
						<table>
							<tr>
							  <th>No</th>
							  <th>Date</th>
							  <th>IN</th>
							  <th>OUT</th>
							  <th>Late</th>
							  <th>Total Working</th>
							  <th>Normal Hour</th>
							  <th>Description</th>
							</tr>
							<?php
								$no=0;																				
								while($dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC)){
									$no++;
									$kode='';
									if ($dty['day']<>'0'){
										$kode="Style='background-color:red;'";
									}
									?>
									<tr <?php echo $kode;?>>
										<td><?php echo $no;?></td>
										<td><?php echo date('d-M-Y',strtotime($dty['datem']));?></td>
										<td><?php echo $dty['timein'];?></td>
										<td><?php echo $dty['timeout'];?></td>
										<td><?php echo $dty['late'];?></td>
										<td><?php echo $dty['totalworking'];?></td>
										<td><?php echo $dty['normalhour'];?></td>
										<td><?php echo $dty['descr'];?></td>
									</tr>
									<?php
								}
								
							?>
							<tr>
							  <th colspan="4">Total</th>
							  
							  <th><?php echo $x_tot_terlambat;?></th>
							  <th><?php echo $x_tot_jam_kerja;?></th>
							  
							  <th><?php echo $x_tot_normal;?></th>
							</tr>
						</table>
					</span>
				</div>
				<div class="tooltip"><a href="#">Weekly </a>
					<!--<span class="tooltiptext">
						<?php
						// echo "start ".$startdate." end ".$enddate."<br>";
						$awaltgl=$startdate;
						$strdata='';
						$minggu=0;
						for ($p=1;$p<=5;$p++){
							$format = $awaltgl;
							$seminggu = abs(6*86400);
							$awal = strtotime($format);
							$akhir = strtotime($format)+$seminggu;							
							if ($format>$enddate){
								break;
							}
									
							$minggu = $minggu + 1;
								$strdata.="<table>
										<tr><td colspan='8' style='text-align:center'>Week ".$minggu."</td></tr>
										<tr>
											<th>Date</th>
											<th>Days</th>
											<th>IN</th>
											<th>OUT</th>
											<th>Late</th>
											<th>Total Working</th>
											<th>Normal Hour</th>
										</tr>";
							
							$latejam_a=0;
							$latejam_b=0;
							$wrkjam_a=0;
							$wrkjam_b=0;
							$nrmljam_a=0;
							$nrmljam_b=0;

							$latejam_ax=0;
							$latejam_bx=0;
							$wrkjam_ax=0;
							$wrkjam_bx=0;
							$nrmljam_ax=0;
							$nrmljam_bx=0;
							
							for($i=$awal; $i <=$akhir;$i+=86400)
							{	
								$break='';
								$tempdate=date('Y-m-d', $i);
								$days  =  date('D', strtotime($tempdate));

								if($days == 'Sun')
								{
									if ($tempdate>$enddate){
										// $strdata.="</table>";
										$break='1';
									}
									
									$S_dep1="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem`='$tempdate' order by `datem` asc";								
									$break='1';
								}else{
									$S_dep1="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem`='$tempdate' order by `datem` asc";																	
								}
								
								if ($tempdate>$enddate){										
									$break='1';
								}else{
									// echo $S_dep."<br>";
									$Q_dep1=sql_query($S_dep1);
									$dty1=sql_fetch_array($Q_dep1,MYSQLI_ASSOC);		

									$kode='';
									if ($dty1['day']<>'0'){
										$kode="Style='background-color:red;'";
									}
									
									$strdata.="
									<tr $kode>									
										<td>".date('d-M-Y',strtotime($dty1['datem']))."</td>
										<td>".date('D', strtotime($dty1['datem']))."</td>
										<td>".$dty1['timein']."</td>
										<td>".$dty1['timeout']."</td>
										<td>".$dty1['late']."</td>
										<td>".$dty1['totalworking']."</td>
										<td>".$dty1['normalhour']."</td>									
									</tr>";
									if(isset($dty1['late'])){
										list($a,$b)=explode(":",$dty1['late']);
									}else{
										$a=0;
										$b=0;
									}
									$latejam_a+=$a;
									$latejam_b+=$b;
									
									if(isset($dty1['totalworking'])){
										list($a1,$b1)=explode(":",$dty1['totalworking']);
									}else{
										$a1=0;
										$b1=0;
									}
									$wrkjam_a+=$a1;
									$wrkjam_b+=$b1;
									
									if(isset($dty1['normalhour'])){
										list($a2,$b2)=explode(":",$dty1['normalhour']);
									}else{
										$a2=0;
										$b2=0;
									}
									$nrmljam_a+=$a2;
									$nrmljam_b+=$b2;
									
								}
								if ($break=='1'){
									$menitulang=0;									
									while ($latejam_b>60){
										$menitulang++;
										$latejam_b=$latejam_b-60;
									}
									$totallate=sprintf("%02d",($latejam_a + $menitulang)).":".sprintf("%02d",$latejam_b);
									
									$menitulang=0;									
									while ($wrkjam_b>60){
										$menitulang++;
										$wrkjam_b=$wrkjam_b-60;
									}
									$totalwork=sprintf("%02d",($wrkjam_a + $menitulang)).":".sprintf("%02d",$wrkjam_b);
									
									$menitulang=0;									
									while ($nrmljam_b>60){
										$menitulang++;
										$nrmljam_b=$nrmljam_b-60;
									}
									$totalnrml=sprintf("%02d",($nrmljam_a + $menitulang)).":".sprintf("%02d",$nrmljam_b);
									
									
									
									$strdata.="
										<tr>
											<td colspan='4'>Total</td>
											<td>".$totallate."</td>
											<td>".$totalwork."</td>
											<td>".$totalnrml."</td>
										</tr>";
									
									
									if(isset($totallate)){
										list($a,$b)=explode(":",$totallate);
									}else{
										$a=0;
										$b=0;
									}
									$latejam_ax+=$a;
									$latejam_bx+=$b;
									
									if(isset($totalwork)){
										list($a1,$b1)=explode(":",$totalwork);
									}else{
										$a1=0;
										$b1=0;
									}
									$wrkjam_ax+=$a1;
									$wrkjam_bx+=$b1;
									
									if(isset($totalnrml)){
										list($a2,$b2)=explode(":",$totalnrml);
									}else{
										$a2=0;
										$b2=0;
									}
									$nrmljam_ax+=$a2;
									$nrmljam_bx+=$b2;
																		
									$totallate=0;
									$totalwork=0;
									$totalnrml=0;
									$latejam_a=0;
									$latejam_b=0;
									$wrkjam_a=0;
									$wrkjam_b=0;
									$nrmljam_a=0;
									$nrmljam_b=0;
									break;
								}
								
							}
							$strdata.="</table><br/>";
							$awaltgl=date('Y-m-d', strtotime('+1 days', strtotime($tempdate)));							
							if ($awaltgl>$enddate){
								break;
							}
							
						}
						
						//hitung grand total
						$menitulang=0;									
						while ($latejam_bx>60){
							$menitulang++;
							$latejam_bx=$latejam_bx-60;
						}
						$gtotallate=sprintf("%02d",($latejam_ax + $menitulang)).":".sprintf("%02d",$latejam_bx);
						
						$menitulang=0;									
						while ($wrkjam_bx>60){
							$menitulang++;
							$wrkjam_bx=$wrkjam_bx-60;
						}
						$gtotalwork=sprintf("%02d",($wrkjam_ax + $menitulang)).":".sprintf("%02d",$wrkjam_bx);
						
						$menitulang=0;									
						while ($nrmljam_bx>60){
							$menitulang++;
							$nrmljam_bx=$nrmljam_bx-60;
						}
						$gtotalnrml=sprintf("%02d",($nrmljam_ax + $menitulang)).":".sprintf("%02d",$nrmljam_bx);
									
						echo $strdata;
						
						echo "Total Late : ".$gtotallate."<br>";
						echo "Total Work : ".$gtotalwork."<br>";
						echo "Total Normal : ".$gtotalnrml."<br>";
						
						$latejam_ax=0;
						$latejam_bx=0;
						$wrkjam_ax=0;
						$wrkjam_bx=0;
						$nrmljam_ax=0;
						$nrmljam_bx=0;
						$gtotallate=0;
						$gtotalwork=0;
						$gtotalnrml=0;
						?>
					</span>-->
				</div>	

				<div class="tooltip"><a href="#">Detail Late </a>
					<span class="tooltiptext"><?php
						//cek tbarawdata where tgl
						
						$S_dep="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem` between '".$startdate."' and '".$enddate."' and `late`<>'00:00' order by `datem` asc";
						// echo $S_dep."<br>";
						$Q_dep=sql_query($S_dep);
						?>
						<table>
							<tr>
							  <th>No</th>
							  <th>Date</th>
							  <th>IN</th>
							  <th>OUT</th>
							  <th>Late</th>
							</tr>
							<?php
								$no=0;																				
								while($dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC)){
									$no++;
									?>
									<tr>
										<td><?php echo $no;?></td>
										<td><?php echo date('d-M-Y',strtotime($dty['datem']));?></td>
										<td><?php echo $dty['timein'];?></td>
										<td><?php echo $dty['timeout'];?></td>
										<td><?php echo $dty['late'];?></td>										
									</tr>
									<?php
								}
								
							?>
							<tr>
							  <th colspan="4">Total</th>							  
							  <th><?php echo $x_tot_terlambat;?></th>							  
							</tr>
						</table>
					</span>
				</div>	
			
				<div class="tooltip"><a href="#">Detail Leave </a>
					<span class="tooltiptext"><?php
						//cek tbarawdata where tgl
						
						// $S_dep="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem` between '".$startdate."' and '".$enddate."' and `leaveid`<>'' order by `datem` asc";
						$thncek=substr($startdate,0,4);
						
						// echo "tahun ".$thncek;
						$S_dep="SELECT * FROM `rpt_dailytsa_fix` where `empid`='$x_empid' AND `datem` between '".$thncek."-01-01' and '".$enddate."' and `leaveid`<>'' order by `datem` asc";
						// echo $S_dep."<br>";
						$Q_dep=sql_query($S_dep);
						?>
						<table>
							<tr>
							  <th>No</th>
							  <th>Date</th>
							  <th>Leave Code</th>
							  <th>Leave Name</th>
							  <th>Description</th>
							</tr>
							<?php
								$no=0;																				
								while($dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC)){
									$no++;
									list($kode,$nama)=explode(",",$dty['leaveid']);
									?>
									<tr>
										<td><?php echo $no;?></td>
										<td><?php echo date('d-M-Y',strtotime($dty['datem']));?></td>										
										<td><?php echo $kode;?></td>
										<td><?php echo $nama;?></td>										
										<td><?php echo $dty['descr'];?></td>										
									</tr>
									<?php
								}
								
								
								//cek annualleave karyawan
								
								$cek="select * from `tbempinfa` where empid='$x_empid'";
								$Q_dep=sql_query($cek);																					
								$dty=sql_fetch_array($Q_dep,MYSQLI_ASSOC);
								$annualleave=$dty['annualleave'];
								$leavecredit=$dty['leavecredits'];
							?>		
							<tr>
							  <th colspan="2">Annual Leave</th>							  
							  <th><?php echo $annualleave;?></th>							  
							</tr>	
							<tr>
							  <th colspan="2">Leave Credit</th>							  
							  <th><?php echo $leavecredit;?></th>							  
							</tr>	
							
							<tr>
							  <th colspan="2">Total Leave Used</th>							  
							  <th><?php echo $no;?></th>							  
							</tr>
						</table>
					</span>
				</div>	
			  </div>
			</div>
			<?php
			}
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_NIK) ?></td>
		<td <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_name) ?></td>
		<td<?php echo $sItemRowClass; ?>>
			<?php
				$deptid = explode(",",ewrpt_ViewValue($x_deptid));
				echo $deptid[1];
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				$empcatid = explode(",",ewrpt_ViewValue($x_empcatid));
				echo $empcatid[1];
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
			<?php 
				$empstatus = explode(",",ewrpt_ViewValue($x_empstsid));
				echo $empstatus[1]; 
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				$recj=strlen($x_tot_jam_kerja)-3;
				$x_tot_jam_kerja=substr($x_tot_jam_kerja,0,$recj);
				echo $x_tot_jam_kerja; 
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				$recj=strlen($x_tot_normal)-3;
				$x_tot_normal=substr($x_tot_normal,0,$recj);
				echo $x_tot_normal; 
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				if($x_latereal=="00:00"){
					$x_latereals="";
				}else{
					$x_latereals=$x_latereal;
				}
				echo $x_latereals;
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				if($x_tot_terlambat=="00:00"){
					$x_tot_terlambats="";
				}else{
					$x_tot_terlambats=$x_tot_terlambat;
				}
				echo  $x_tot_terlambats;
				//echo ewrpt_ViewValue($x_tot_terlambat) 
			?>
		</td>		
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				if($x_tot_overtime=="00:00"){
					$x_tot_overtimes="";
				}else{
					$x_tot_overtimes=$x_tot_overtime;
				}
				echo  $x_tot_overtimes;
				//echo ewrpt_ViewValue($x_tot_overtime) 
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_masuk) ?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_masuklibur) ?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_tdk_lengkap) ?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_lbr_kerja) ?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php 
				if($x_late=="00:00"){
					$x_lates="";
				}else{
					$x_lates=$x_late;
				}
				echo  $x_lates;
			?>
		</td>
		<td <?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_tdk_masuk) ?>
		</td>
		<?php
		  for ($i=1;$i<=$n;$i++){
		?>
			<td <?php echo $sItemRowClass; ?> >
				<?php 
				if ($i==1){echo ewrpt_ViewValue($x_leave1);}
				if ($i==2){echo ewrpt_ViewValue($x_leave2);}
				if ($i==3){echo ewrpt_ViewValue($x_leave3);}
				if ($i==4){echo ewrpt_ViewValue($x_leave4);}
				if ($i==5){echo ewrpt_ViewValue($x_leave5);}
				if ($i==6){echo ewrpt_ViewValue($x_leave6);}
				if ($i==7){echo ewrpt_ViewValue($x_leave7);}
				if ($i==8){echo ewrpt_ViewValue($x_leave8);}
				if ($i==9){echo ewrpt_ViewValue($x_leave9);}
				if ($i==10){echo ewrpt_ViewValue($x_leave10);}
				if ($i==11){echo ewrpt_ViewValue($x_leave11);}
				if ($i==12){echo ewrpt_ViewValue($x_leave12);}
				if ($i==13){echo ewrpt_ViewValue($x_leave13);}
				if ($i==14){echo ewrpt_ViewValue($x_leave14);}
				if ($i==15){echo ewrpt_ViewValue($x_leave15);}
				if ($i==16){echo ewrpt_ViewValue($x_leave16);}
				if ($i==17){echo ewrpt_ViewValue($x_leave17);}
				if ($i==18){echo ewrpt_ViewValue($x_leave18);}
				if ($i==19){echo ewrpt_ViewValue($x_leave19);}
				if ($i==20){echo ewrpt_ViewValue($x_leave20);}
				if ($i==21){echo ewrpt_ViewValue($x_leave21);}
				if ($i==22){echo ewrpt_ViewValue($x_leave22);}
				if ($i==23){echo ewrpt_ViewValue($x_leave23);}
				if ($i==24){echo ewrpt_ViewValue($x_leave24);}
				if ($i==25){echo ewrpt_ViewValue($x_leave25);}
				?>
			</td>
		<?php
		  }
		?>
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
	//$n=0;?>
<div class="ewGridLowerPanel">
  <br />
  <table width="700" border="0" cellspacing="2" cellpadding="2">
    <tr style="font-size:10px; border:0;">
      <td width="40" style="border:0;"><strong>OTL</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Overtime Letter</strong></td>
      <td width="40" style="border:0;"><strong>PSR</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Regular Day</strong></td>
      <td width="40" style="border:0;"><strong>PSH</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Holiday</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>NC</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Not Complete</strong></td>
      <td style="border:0;"><strong>CH</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Current Holiday</strong></td>
      <td style="border:0;"><strong>LT</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Late</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>A</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Absent</strong></td>
      <?php
	  for ($i=1;$i<=2;$i++){
		 if (!empty($ketleave[$i])){
           echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
		   echo "<td style='border:0;'>=</td>";
		   echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
		 }else{
		   echo "<td style='border:0;'></td>";
		   echo "<td style='border:0;'></td>";
		   echo "<td style='border:0;'></td>";
		 }
	  }
	?>
    </tr>
    <?php
	  if ($n>2){
		$k=0;
	    for ($i=3;$i<=$n;$i++){
		  $k++;
		  if($k==1){echo "<tr style='font-size:10px; border:0;'>";}
		  echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
		  echo "<td style='border:0;'>=</td>";
		  echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
		  if($k==3){echo "</tr>"; $k=1;}
		}	
		
		if ($k==1){
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "</tr>";
		}else if($k==2){
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "</tr>";
		}
	  }
	?>
  </table><br />
  <form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		
		<!--<td>&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" name="btn_fix" value="Save To Fix Report"/></td>-->
<?php } ?>
	</tr>
</table>

</form>
</div>

<?php } ?></td></tr></table>
</div>

<!-- Summary Report Ends -->
<?php if (@$sExport == "") { ?>
	</div><br /></td>
	<!-- Center Container - Report (End) -->
	<!-- Right Container (Begin) -->
	<td valign="top"><div id="ewRight" class="phpreportmaker">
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
		$GLOBALS['x_username'] = $rs->fields('username');
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_vt_normal'] = $rs->fields('vt_normal');
		$GLOBALS['x_tot_normal'] = $rs->fields('tot_normal');
		$GLOBALS['x_vt_jam_kerja'] = $rs->fields('vt_jam_kerja');
		$GLOBALS['x_tot_jam_kerja'] = $rs->fields('tot_jam_kerja');
		$GLOBALS['x_vt_terlambat'] = $rs->fields('vt_terlambat');
		$GLOBALS['x_tot_terlambat'] = $rs->fields('tot_terlambat');
		$GLOBALS['x_vt_ot1'] = $rs->fields('vt_ot1');
		$GLOBALS['x_tot_ot1'] = $rs->fields('tot_ot1');
		$GLOBALS['x_vt_ot2'] = $rs->fields('vt_ot2');
		$GLOBALS['x_tot_ot2'] = $rs->fields('tot_ot2');
		$GLOBALS['x_vt_ot3'] = $rs->fields('vt_ot3');
		$GLOBALS['x_tot_ot3'] = $rs->fields('tot_ot3');
		$GLOBALS['x_vt_ot4'] = $rs->fields('vt_ot4');
		$GLOBALS['x_tot_ot4'] = $rs->fields('tot_ot4');
		$GLOBALS['x_vt_overtime'] = $rs->fields('vt_overtime');
		$GLOBALS['x_real_overtime'] = $rs->fields('real_overtime');
		$GLOBALS['x_tot_overtime'] = $rs->fields('tot_overtime');
		$GLOBALS['x_vt_srtlbr'] = $rs->fields('vt_srtlbr');
		$GLOBALS['x_tot_srtlbr'] = $rs->fields('tot_srtlbr');
		$GLOBALS['x_masuk'] = $rs->fields('masuk');
		$GLOBALS['x_masuklibur'] = $rs->fields('masuklibur');
		$GLOBALS['x_tdk_lengkap'] = $rs->fields('tdk_lengkap');
		$GLOBALS['x_tdk_masuk'] = $rs->fields('tdk_masuk');
		$GLOBALS['x_lbr_kerja'] = $rs->fields('lbr_kerja');
		$GLOBALS['x_hari_libur'] = $rs->fields('hari_libur');
		$GLOBALS['x_late'] = $rs->fields('late');
		$GLOBALS['x_latereal'] = $rs->fields('tot_late_real');
		$GLOBALS['x_v_bulan'] = $rs->fields('v_bulan');
		$GLOBALS['x_bulan'] = $rs->fields('bulan');
		$GLOBALS['x_day_1'] = $rs->fields('day_1');
		$GLOBALS['x_day_2'] = $rs->fields('day_2');
		$GLOBALS['x_day_3'] = $rs->fields('day_3');
		$GLOBALS['x_day_4'] = $rs->fields('day_4');
		$GLOBALS['x_day_5'] = $rs->fields('day_5');
		$GLOBALS['x_day_6'] = $rs->fields('day_6');
		$GLOBALS['x_day_7'] = $rs->fields('day_7');
		$GLOBALS['x_day_8'] = $rs->fields('day_8');
		$GLOBALS['x_day_9'] = $rs->fields('day_9');
		$GLOBALS['x_day_10'] = $rs->fields('day_10');
		$GLOBALS['x_day_11'] = $rs->fields('day_11');
		$GLOBALS['x_day_12'] = $rs->fields('day_12');
		$GLOBALS['x_day_13'] = $rs->fields('day_13');
		$GLOBALS['x_day_14'] = $rs->fields('day_14');
		$GLOBALS['x_day_15'] = $rs->fields('day_15');
		$GLOBALS['x_day_16'] = $rs->fields('day_16');
		$GLOBALS['x_day_17'] = $rs->fields('day_17');
		$GLOBALS['x_day_18'] = $rs->fields('day_18');
		$GLOBALS['x_day_19'] = $rs->fields('day_19');
		$GLOBALS['x_day_20'] = $rs->fields('day_20');
		$GLOBALS['x_day_21'] = $rs->fields('day_21');
		$GLOBALS['x_day_22'] = $rs->fields('day_22');
		$GLOBALS['x_day_23'] = $rs->fields('day_23');
		$GLOBALS['x_day_24'] = $rs->fields('day_24');
		$GLOBALS['x_day_25'] = $rs->fields('day_25');
		$GLOBALS['x_day_26'] = $rs->fields('day_26');
		$GLOBALS['x_day_27'] = $rs->fields('day_27');
		$GLOBALS['x_day_28'] = $rs->fields('day_28');
		$GLOBALS['x_day_29'] = $rs->fields('day_29');
		$GLOBALS['x_day_30'] = $rs->fields('day_30');
		$GLOBALS['x_day_31'] = $rs->fields('day_31');
		$GLOBALS['x_day_32'] = $rs->fields('day_32');
		$GLOBALS['x_day_33'] = $rs->fields('day_33');
		$GLOBALS['x_day_34'] = $rs->fields('day_34');
		$GLOBALS['x_day_35'] = $rs->fields('day_35');
		$GLOBALS['x_day_36'] = $rs->fields('day_36');
		$GLOBALS['x_day_37'] = $rs->fields('day_37');
		$GLOBALS['x_day_38'] = $rs->fields('day_38');
		$GLOBALS['x_day_39'] = $rs->fields('day_39');
		$GLOBALS['x_day_40'] = $rs->fields('day_40');
		$GLOBALS['x_day_41'] = $rs->fields('day_41');
		$GLOBALS['x_day_42'] = $rs->fields('day_42');
		$GLOBALS['x_day_43'] = $rs->fields('day_43');
		$GLOBALS['x_day_44'] = $rs->fields('day_44');
		$GLOBALS['x_day_45'] = $rs->fields('day_45');
		$GLOBALS['x_day_46'] = $rs->fields('day_46');
		$GLOBALS['x_day_47'] = $rs->fields('day_47');
		$GLOBALS['x_day_48'] = $rs->fields('day_48');
		$GLOBALS['x_day_49'] = $rs->fields('day_49');
		$GLOBALS['x_day_50'] = $rs->fields('day_50');
		$GLOBALS['x_day_51'] = $rs->fields('day_51');
		$GLOBALS['x_day_52'] = $rs->fields('day_52');
		$GLOBALS['x_day_53'] = $rs->fields('day_53');
		$GLOBALS['x_day_54'] = $rs->fields('day_54');
		$GLOBALS['x_day_55'] = $rs->fields('day_55');
		$GLOBALS['x_day_56'] = $rs->fields('day_56');
		$GLOBALS['x_day_57'] = $rs->fields('day_57');
		$GLOBALS['x_day_58'] = $rs->fields('day_58');
		$GLOBALS['x_day_59'] = $rs->fields('day_59');
		$GLOBALS['x_day_60'] = $rs->fields('day_60');
		$GLOBALS['x_day_61'] = $rs->fields('day_61');
		$GLOBALS['x_day_62'] = $rs->fields('day_62');
		$GLOBALS['x_temp1'] = $rs->fields('temp1');
		$GLOBALS['x_temp2'] = $rs->fields('temp2');
		$GLOBALS['x_temp3'] = $rs->fields('temp3');
		$GLOBALS['x_temp4'] = $rs->fields('temp4');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_leave1'] = $rs->fields('leave1');
		$GLOBALS['x_leave2'] = $rs->fields('leave2');
		$GLOBALS['x_leave3'] = $rs->fields('leave3');
		$GLOBALS['x_leave4'] = $rs->fields('leave4');
		$GLOBALS['x_leave5'] = $rs->fields('leave5');
		$GLOBALS['x_leave6'] = $rs->fields('leave6');
		$GLOBALS['x_leave7'] = $rs->fields('leave7');
		$GLOBALS['x_leave8'] = $rs->fields('leave8');
		$GLOBALS['x_leave9'] = $rs->fields('leave9');
		$GLOBALS['x_leave10'] = $rs->fields('leave10');
		$GLOBALS['x_leave11'] = $rs->fields('leave11');
		$GLOBALS['x_leave12'] = $rs->fields('leave12');
		$GLOBALS['x_leave13'] = $rs->fields('leave13');
		$GLOBALS['x_leave14'] = $rs->fields('leave14');
		$GLOBALS['x_leave15'] = $rs->fields('leave15');
		$GLOBALS['x_leave16'] = $rs->fields('leave16');
		$GLOBALS['x_leave17'] = $rs->fields('leave17');
		$GLOBALS['x_leave18'] = $rs->fields('leave18');
		$GLOBALS['x_leave19'] = $rs->fields('leave19');
		$GLOBALS['x_leave20'] = $rs->fields('leave20');
		$GLOBALS['x_leave21'] = $rs->fields('leave21');
		$GLOBALS['x_leave22'] = $rs->fields('leave22');
		$GLOBALS['x_leave23'] = $rs->fields('leave23');
		$GLOBALS['x_leave24'] = $rs->fields('leave24');
		$GLOBALS['x_leave25'] = $rs->fields('leave25');
		$GLOBALS['x_NIK'] = $rs->fields('NIK');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$val[1] = $GLOBALS['x_username'];
		$val[2] = $GLOBALS['x_empid'];
		$val[3] = $GLOBALS['x_name'];
		$val[4] = $GLOBALS['x_titleid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_vt_normal'];
		$val[7] = $GLOBALS['x_tot_normal'];
		$val[8] = $GLOBALS['x_vt_jam_kerja'];
		$val[9] = $GLOBALS['x_tot_jam_kerja'];
		$val[10] = $GLOBALS['x_vt_terlambat'];
		$val[11] = $GLOBALS['x_tot_terlambat'];
		$val[12] = $GLOBALS['x_real_overtime'];
		$val[13] = $GLOBALS['x_tot_overtime'];
		$val[14] = $GLOBALS['x_tot_srtlbr'];
		$val[15] = $GLOBALS['x_masuk'];
		$val[16] = $GLOBALS['x_masuklibur'];
		$val[17] = $GLOBALS['x_tdk_lengkap'];
		$val[18] = $GLOBALS['x_tdk_masuk'];
		$val[19] = $GLOBALS['x_late'];
		$val[20] = $GLOBALS['x_day_1'];
		$val[21] = $GLOBALS['x_day_2'];
		$val[22] = $GLOBALS['x_day_3'];
		$val[23] = $GLOBALS['x_day_4'];
		$val[24] = $GLOBALS['x_day_5'];
		$val[25] = $GLOBALS['x_day_6'];
		$val[26] = $GLOBALS['x_day_7'];
		$val[27] = $GLOBALS['x_day_8'];
		$val[28] = $GLOBALS['x_day_9'];
		$val[29] = $GLOBALS['x_day_10'];
		$val[30] = $GLOBALS['x_day_11'];
		$val[31] = $GLOBALS['x_day_12'];
		$val[32] = $GLOBALS['x_day_13'];
		$val[33] = $GLOBALS['x_day_14'];
		$val[34] = $GLOBALS['x_day_15'];
		$val[35] = $GLOBALS['x_day_16'];
		$val[36] = $GLOBALS['x_day_17'];
		$val[37] = $GLOBALS['x_day_18'];
		$val[38] = $GLOBALS['x_day_19'];
		$val[39] = $GLOBALS['x_day_20'];
		$val[40] = $GLOBALS['x_day_21'];
		$val[41] = $GLOBALS['x_day_22'];
		$val[42] = $GLOBALS['x_day_23'];
		$val[43] = $GLOBALS['x_day_24'];
		$val[44] = $GLOBALS['x_day_25'];
		$val[45] = $GLOBALS['x_day_26'];
		$val[46] = $GLOBALS['x_day_27'];
		$val[47] = $GLOBALS['x_day_28'];
		$val[48] = $GLOBALS['x_day_29'];
		$val[49] = $GLOBALS['x_day_30'];
		$val[50] = $GLOBALS['x_day_31'];
		$val[51] = $GLOBALS['x_day_32'];
		$val[52] = $GLOBALS['x_day_33'];
		$val[53] = $GLOBALS['x_day_34'];
		$val[54] = $GLOBALS['x_day_35'];
		$val[55] = $GLOBALS['x_day_36'];
		$val[56] = $GLOBALS['x_day_37'];
		$val[57] = $GLOBALS['x_day_38'];
		$val[58] = $GLOBALS['x_day_39'];
		$val[59] = $GLOBALS['x_day_40'];
		$val[60] = $GLOBALS['x_day_41'];
		$val[61] = $GLOBALS['x_day_42'];
		$val[62] = $GLOBALS['x_day_43'];
		$val[63] = $GLOBALS['x_day_44'];
		$val[64] = $GLOBALS['x_day_45'];
		$val[65] = $GLOBALS['x_day_46'];
		$val[66] = $GLOBALS['x_day_47'];
		$val[67] = $GLOBALS['x_day_48'];
		$val[68] = $GLOBALS['x_day_49'];
		$val[69] = $GLOBALS['x_day_50'];
		$val[70] = $GLOBALS['x_day_51'];
		$val[71] = $GLOBALS['x_day_52'];
		$val[72] = $GLOBALS['x_day_53'];
		$val[73] = $GLOBALS['x_day_54'];
		$val[74] = $GLOBALS['x_day_55'];
		$val[75] = $GLOBALS['x_day_56'];
		$val[76] = $GLOBALS['x_day_57'];
		$val[77] = $GLOBALS['x_day_58'];
		$val[78] = $GLOBALS['x_day_59'];
		$val[79] = $GLOBALS['x_day_60'];
		$val[80] = $GLOBALS['x_day_61'];
		$val[81] = $GLOBALS['x_day_62'];
		$val[82] = $GLOBALS['x_leave1'];
		$val[83] = $GLOBALS['x_leave2'];
		$val[84] = $GLOBALS['x_leave3'];
		$val[85] = $GLOBALS['x_leave4'];
		$val[86] = $GLOBALS['x_leave5'];
		$val[87] = $GLOBALS['x_leave6'];
		$val[88] = $GLOBALS['x_leave7'];
		$val[89] = $GLOBALS['x_leave8'];
		$val[90] = $GLOBALS['x_leave9'];
		$val[91] = $GLOBALS['x_leave10'];
		$val[92] = $GLOBALS['x_leave11'];
		$val[93] = $GLOBALS['x_leave12'];
		$val[94] = $GLOBALS['x_leave13'];
		$val[95] = $GLOBALS['x_leave14'];
		$val[96] = $GLOBALS['x_leave15'];
		$val[97] = $GLOBALS['x_leave16'];
		$val[98] = $GLOBALS['x_leave17'];
		$val[99] = $GLOBALS['x_leave18'];
		$val[100] = $GLOBALS['x_leave19'];
		$val[101] = $GLOBALS['x_leave20'];
		$val[102] = $GLOBALS['x_leave21'];
		$val[103] = $GLOBALS['x_leave22'];
		$val[104] = $GLOBALS['x_leave23'];
		$val[105] = $GLOBALS['x_leave24'];
		$val[106] = $GLOBALS['x_leave25'];
		$val[107] = $GLOBALS['x_NIK'];
		$val[108] = $GLOBALS['x_divisionid'];
		$val[109] = $GLOBALS['x_empcatid'];
		$val[110] = $GLOBALS['x_empstsid'];
		$val[111] = $GLOBALS['x_latereal'];
	} else {
		$GLOBALS['x_username'] = "";
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_vt_normal'] = "";
		$GLOBALS['x_tot_normal'] = "";
		$GLOBALS['x_vt_jam_kerja'] = "";
		$GLOBALS['x_tot_jam_kerja'] = "";
		$GLOBALS['x_vt_terlambat'] = "";
		$GLOBALS['x_tot_terlambat'] = "";
		$GLOBALS['x_vt_ot1'] = "";
		$GLOBALS['x_tot_ot1'] = "";
		$GLOBALS['x_vt_ot2'] = "";
		$GLOBALS['x_tot_ot2'] = "";
		$GLOBALS['x_vt_ot3'] = "";
		$GLOBALS['x_tot_ot3'] = "";
		$GLOBALS['x_vt_ot4'] = "";
		$GLOBALS['x_tot_ot4'] = "";
		$GLOBALS['x_vt_overtime'] = "";
		$GLOBALS['x_real_overtime'] = "";
		$GLOBALS['x_tot_overtime'] = "";
		$GLOBALS['x_vt_srtlbr'] = "";
		$GLOBALS['x_tot_srtlbr'] = "";
		$GLOBALS['x_masuk'] = "";
		$GLOBALS['x_masuklibur'] = "";
		$GLOBALS['x_tdk_lengkap'] = "";
		$GLOBALS['x_tdk_masuk'] = "";
		$GLOBALS['x_lbr_kerja'] = "";
		$GLOBALS['x_hari_libur'] = "";
		$GLOBALS['x_late'] = "";
		$GLOBALS['x_v_bulan'] = "";
		$GLOBALS['x_bulan'] = "";
		$GLOBALS['x_day_1'] = "";
		$GLOBALS['x_day_2'] = "";
		$GLOBALS['x_day_3'] = "";
		$GLOBALS['x_day_4'] = "";
		$GLOBALS['x_day_5'] = "";
		$GLOBALS['x_day_6'] = "";
		$GLOBALS['x_day_7'] = "";
		$GLOBALS['x_day_8'] = "";
		$GLOBALS['x_day_9'] = "";
		$GLOBALS['x_day_10'] = "";
		$GLOBALS['x_day_11'] = "";
		$GLOBALS['x_day_12'] = "";
		$GLOBALS['x_day_13'] = "";
		$GLOBALS['x_day_14'] = "";
		$GLOBALS['x_day_15'] = "";
		$GLOBALS['x_day_16'] = "";
		$GLOBALS['x_day_17'] = "";
		$GLOBALS['x_day_18'] = "";
		$GLOBALS['x_day_19'] = "";
		$GLOBALS['x_day_20'] = "";
		$GLOBALS['x_day_21'] = "";
		$GLOBALS['x_day_22'] = "";
		$GLOBALS['x_day_23'] = "";
		$GLOBALS['x_day_24'] = "";
		$GLOBALS['x_day_25'] = "";
		$GLOBALS['x_day_26'] = "";
		$GLOBALS['x_day_27'] = "";
		$GLOBALS['x_day_28'] = "";
		$GLOBALS['x_day_29'] = "";
		$GLOBALS['x_day_30'] = "";
		$GLOBALS['x_day_31'] = "";
		$GLOBALS['x_day_32'] = "";
		$GLOBALS['x_day_33'] = "";
		$GLOBALS['x_day_34'] = "";
		$GLOBALS['x_day_35'] = "";
		$GLOBALS['x_day_36'] = "";
		$GLOBALS['x_day_37'] = "";
		$GLOBALS['x_day_38'] = "";
		$GLOBALS['x_day_39'] = "";
		$GLOBALS['x_day_40'] = "";
		$GLOBALS['x_day_41'] = "";
		$GLOBALS['x_day_42'] = "";
		$GLOBALS['x_day_43'] = "";
		$GLOBALS['x_day_44'] = "";
		$GLOBALS['x_day_45'] = "";
		$GLOBALS['x_day_46'] = "";
		$GLOBALS['x_day_47'] = "";
		$GLOBALS['x_day_48'] = "";
		$GLOBALS['x_day_49'] = "";
		$GLOBALS['x_day_50'] = "";
		$GLOBALS['x_day_51'] = "";
		$GLOBALS['x_day_52'] = "";
		$GLOBALS['x_day_53'] = "";
		$GLOBALS['x_day_54'] = "";
		$GLOBALS['x_day_55'] = "";
		$GLOBALS['x_day_56'] = "";
		$GLOBALS['x_day_57'] = "";
		$GLOBALS['x_day_58'] = "";
		$GLOBALS['x_day_59'] = "";
		$GLOBALS['x_day_60'] = "";
		$GLOBALS['x_day_61'] = "";
		$GLOBALS['x_day_62'] = "";
		$GLOBALS['x_temp1'] = "";
		$GLOBALS['x_temp2'] = "";
		$GLOBALS['x_temp3'] = "";
		$GLOBALS['x_temp4'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_leave1'] = "";
		$GLOBALS['x_leave2'] = "";
		$GLOBALS['x_leave3'] = "";
		$GLOBALS['x_leave4'] = "";
		$GLOBALS['x_leave5'] = "";
		$GLOBALS['x_leave6'] = "";
		$GLOBALS['x_leave7'] = "";
		$GLOBALS['x_leave8'] = "";
		$GLOBALS['x_leave9'] = "";
		$GLOBALS['x_leave10'] = "";
		$GLOBALS['x_leave11'] = "";
		$GLOBALS['x_leave12'] = "";
		$GLOBALS['x_leave13'] = "";
		$GLOBALS['x_leave14'] = "";
		$GLOBALS['x_leave15'] = "";
		$GLOBALS['x_leave16'] = "";
		$GLOBALS['x_leave17'] = "";
		$GLOBALS['x_leave18'] = "";
		$GLOBALS['x_leave19'] = "";
		$GLOBALS['x_leave20'] = "";
		$GLOBALS['x_leave21'] = "";
		$GLOBALS['x_leave22'] = "";
		$GLOBALS['x_leave23'] = "";
		$GLOBALS['x_leave24'] = "";
		$GLOBALS['x_leave25'] = "";
		$GLOBALS['x_NIK'] = "";
		$GLOBALS['x_divisionid'] = "";
		$GLOBALS['x_empcatid'] = "";
		$GLOBALS['x_empstsid'] = "";
		$GLOBALS['x_latereal'] = "";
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
			$_SESSION["sort_rptarecapitulationarpt_username"] = "";
			$_SESSION["sort_rptarecapitulationarpt_empid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_name"] = "";
			$_SESSION["sort_rptarecapitulationarpt_titleid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_deptid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_normal"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_normal"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_jam_kerja"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_jam_kerja"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_terlambat"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_terlambat"] = "";
			$_SESSION["sort_rptarecapitulationarpt_real_overtime"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_overtime"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_srtlbr"] = "";
			$_SESSION["sort_rptarecapitulationarpt_masuk"] = "";
			$_SESSION["sort_rptarecapitulationarpt_masuklibur"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tdk_lengkap"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tdk_masuk"] = "";
			$_SESSION["sort_rptarecapitulationarpt_late"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_1"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_2"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_3"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_4"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_5"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_6"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_7"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_8"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_9"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_10"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_11"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_12"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_13"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_14"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_15"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_16"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_17"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_18"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_19"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_20"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_21"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_22"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_23"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_24"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_25"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_26"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_27"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_28"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_29"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_30"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_31"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_32"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_33"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_34"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_35"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_36"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_37"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_38"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_39"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_40"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_41"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_42"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_43"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_44"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_45"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_46"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_47"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_48"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_49"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_50"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_51"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_52"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_53"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_54"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_55"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_56"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_57"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_58"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_59"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_60"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_61"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_62"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave1"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave2"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave3"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave4"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave5"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave6"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave7"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave8"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave9"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave10"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave11"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave12"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave13"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave14"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave15"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave16"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave17"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave18"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave19"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave20"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave21"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave22"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave23"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave24"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave25"] = "";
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
