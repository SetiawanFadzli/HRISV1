<?php
	error_reporting(0);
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
  width: 300px;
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
define("EW_REPORT_TABLE_VAR", "Daily_Report", TRUE);// Table level constants
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "Daily_Report_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "Daily_Report_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "Daily_Report_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "Daily_Report_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "Daily_Report_orderby", TRUE);



$fh = @fopen("empid_report_daily.txt", 'r');
$theData = @fread($fh, @filesize("empid_report_daily.txt"));
@fclose($fh);
		
if(!empty($theData)){
	$num=0;
	$max_receive="";
	
	// $lines=@explode("", $theData);
}

$Arr_ex=explode(",",$theData);
$Arr_Uniq=array_unique($Arr_ex);
$Juml_arr=max(array_keys($Arr_Uniq));

// echo "43 =>".$Juml_arr."<br/>";
$emp_arr="`tbempinfa`.`empid` IN ( ";
for($AA=1;$AA<=$Juml_arr;$AA++){
	if($emp_arr<>"`tbempinfa`.`empid` IN ( "){
		$emp_arr.=",";
	}
	$empid=$Arr_Uniq[$AA];
	$emp_arr.="'".$empid."'";
}
$emp_arr.=")";


// ECHO $_DIVISI
$empid=str_replace("%20"," ",$_GET['empid']);
$divid=str_replace("%20"," ",$_GET['divisionid']);
$deptid=str_replace("%20"," ",$_GET['deptid']);
$posid=str_replace("%20"," ",$_GET['posid']);

$empid=str_replace("-amp-","&",$empid);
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

if(!isset($_GET['update_raw'])){
	$_GET['update_raw']="";
}
if(!isset($_GET['category'])){
	$_GET['category']="";
}

if($_GET['update_raw']==1){
	if(!isset($_POST['idx_data'])){
		$_POST['idx_data']="";
	}
	if($_POST['btn_update']=="false"){
		$fk_upd="-1";
	}else{
		$fk_upd="10";
	}
	$idxdata=$_POST['idx_data'];
	$S="UPDATE `tbarawdata` SET `fk`='$fk_upd' WHERE `idx_data`='$idxdata'";
	sql_query($S);
	// ECHO "101".$idxdata;
}

/*if(($_GET['chkpresent']=="on") && ($_GET['chknotworking']=="on") && ($_GET['chkabsent']=="on") && ($_GET['chkleave']=="on") && ($_GET['chknotcomplete']=="on")){*/



if(($_GET['chkpresent']=="on") && ($_GET['chknotworking']=="on") && ($_GET['chkabsent']=="on") && ($_GET['chkleave']=="on") && ($_GET['chknotcomplete']=="on")){
	if($_GET['empid']<>""){
		$where=" and `rpt_dailytsa_fix`.`empid`='$_GET[empid]'";
		$where2=" and [rpt_dailytsa].[empid]='$_GET[empid]'";
	}
}else{
	$check="";
	$check2="";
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
	
	if($_GET['chknotcomplete']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="((`timein`='' and `timeout`<>'') || (`timein`<>'' and `timeout`=''))";
		$check2.="(([timein]='' and `timeout`<>'') || ([timein]<>'' and `timeout`=''))";
	}
	
	$where.=$check." )";
	$where2.=$check2 . " )";
	
}

if($_GET['category']<>""){
	$where=" and (`tbempinfa`.`empcatid`='".$_GET['category']."')";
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
	
if($empid<>""){
	$where.=" and `tbempinfa`.`empid`='$empid'";
}
 
//$where.=" AND ((`tbempinfa`.Resigndate ='') OR (`tbempinfa`.Resigndate >='$_GET[datepicker]')) AND (`tbempinfa`.`empactive`='Active') ";

$where.=" AND ".$emp_arr;

$datepicker=$_GET['datepicker'];
$datepicker2=$_GET['datepicker2'];

$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa_fix` inner join `tbempinfa` on 
`tbempinfa`.`empid`=`rpt_dailytsa_fix`.`empid` and 
`rpt_dailytsa_fix`.`username`='$keico_username' where 
`rpt_dailytsa_fix`.`datem` between '$_GET[datepicker]' and '$_GET[datepicker2]' ".$where."";

$EW_REPORT_TABLE_SQL_SELECT = "SELECT *
FROM " . $EW_REPORT_TABLE_SQL_FROM;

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

$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.NIK,`tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` ASC";
$EW_REPORT_TABLE_SQL_ORDERBY2 = "[tbempinfa].[NIK],[tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname], [rpt_dailytsa].[datem] ASC";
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
$nDisplayGrps = -1; // Groups per page
$nGrpRange = -1;
$sClearExtFilter = "";// Clear field for ext filter
// Non-Text Extended Filters
// Text Extended Filters
// Custom filters
$ewrpt_CustomFilters = array();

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

// echo $sSql."<br/>";exit;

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
	<!--<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&export=html&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=<?php echo $_GET['rollback'];?>&divisionid=<?php echo $_GET['divisionid'];?>&deptid=<?php echo $_GET['deptid'];?>&posid=<?php echo $_GET['posid'];?>&wa=<?php echo $_GET['wa'];?>">Printer Friendly</a>&nbsp;&nbsp;-->
	<!--<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&export=excel&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=<?php echo $_GET['rollback'];?>&divisionid=<?php echo $_GET['divisionid'];?>&deptid=<?php echo $_GET['deptid'];?>&posid=<?php echo $_GET['posid'];?>&wa=<?php echo $_GET['wa'];?>">Export to Excel</a>&nbsp;&nbsp;-->
	<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&export=excel&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=<?php echo $_GET['rollback'];?>&divisionid=<?php echo $_GET['divisionid'];?>&deptid=<?php echo $_GET['deptid'];?>&posid=<?php echo $_GET['posid'];?>&wa=<?php echo $_GET['wa'];?>&category=<?php echo $_GET['category'];?>">Export to Excel</a>&nbsp;&nbsp;
	<!--<a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&export=word&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>&rollback=<?php echo $_GET['rollback'];?>&divisionid=<?php echo $_GET['divisionid'];?>&deptid=<?php echo $_GET['deptid'];?>&posid=<?php echo $_GET['posid'];?>&wa=<?php echo $_GET['wa'];?>">Export to Word</a>-->
	<?php
		if($_GET['rollback']==1){
	?>
	&nbsp;&nbsp;&nbsp;&nbsp;<button><a href="<?php echo $uri;?>?menu=rptadailytsarpt.php&fix=fix_report&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Save To Fix Report</a></button>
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
						<?php
						// echo "481 =>".$sSql."<br/>";
						$constant_empid="";
						$selDaily = sql_query($sSql);
						while($data = sql_fetch_array($selDaily,1)){
								
							$empid = $data['empid'];
							// echo "486 =>".$empid."<br/>";
							$selEmpHM = sql_query("Select * from `tbempinfa` where `empid` = '".$data['empid']."'");
							$dataEmpHM = sql_fetch_array($selEmpHM,1);
							$name=$dataEmpHM['firstname'];
							$name.=(!empty($dataEmpHM['midname']))?" ".$dataEmpHM['midname']:"";
							$name.=(!empty($dataEmpHM['lastname']))?" ".$dataEmpHM['lastname']:"";				
							
							$pos = explode(',',$dataEmpHM['positionid']);
							$position = $pos[1];										

							$div = explode(',',$dataEmpHM['divisionid']);
							$division = $div[1];
							
							if($division==""){
								$division=$div[0];
							}
							$level = "-";	
							$month = date("M-y", mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2),substr($datepicker,0,4)));
							
							if($constant_empid<>$data['empid']){
					?>	
							<table border = "0" width = "1200">
								<tr>
									<td width = "100"></td>
									<td width = "300" style = "text-align: left;"></td>
									<td rowspan = "8" style = "width:500px;">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
									</td>														
									<td rowspan = "8">
									</td>
									<td rowspan = "8">
										<?php
											if (@$sExport == ""){
										?>
										<!--<img src="<?php echo $compimg; ?>" alt="Company Logo" style="width:150px; float:right; margin-top:-30px;" />-->
										<?php
										}
										?>
										<table>
											<tr>
												<td>
												</td>
											</tr>
											<tr>
												<td>
												
											<?php
										
											if (@$sExport <> ""){
											?>
											<!--<img src="<?php echo $urlLogo;?>" alt="Company Logo" style="height:50px; width:60px;" />-->
											<?php } ?>														
												</td>
											</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td>Name</td>
									<td style = "text-align: left;">&nbsp;<?php echo $name;?></td>
								</tr>
								<tr>
									<td>Position Title</td>
									<td style = "text-align: left;">&nbsp;<?php echo $position;?></td>
								</tr>
								
								<tr>
									<td>Division</td>
									<td style = "text-align: left;">&nbsp;<?php echo $division;?></td>
								</tr>
								<tr>
									<td>Month</td>
									<td style = "text-align: left;">&nbsp;<?php echo $month;?></td>
								</tr>
								
							</table>
							<?php
							}
							?>
							
							<table width="1200" cellspacing="0" class="ewGrid">
								<tr>
									<td width="1401" class="ewGridContent">
										<div class="ewGridMiddlePanel"><!-- Report Grid (Begin) -->
											<table class="ewTable ewTableSeparate" cellspacing="0">
											<?php
											if($constant_empid<>$data['empid']){
											?>
												<tr>
													<?php 
													if (@$sExport <> ""){
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															No.
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>No.</td>
																</tr>
															</table>
														</td>
													<?php
													}
							
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Date In
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Date In</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") {
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Time In
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Time In</td>
																</tr>
															</table>
														</td>
													<?php 
													} 
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Late
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Late</td>
																</tr>
															</table>
														</td>
													<?php
													}
													
													if(@$sExport <> ""){
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Date Out
														</td>
													<?php
													}else{
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Date Out</td>
																</tr>
															</table>
														</td>
													<?php 
													}
												
													if(@$sExport <> ""){ 
													?>
													<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
														Time Out
													</td>
													<?php 
													}else{
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Time Out</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { ?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Shift
														</td>
													<?php 
													}else{
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn"><tr>
															<td>Shift</td>
															</tr></table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") {
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Working
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn"><tr>
															<td>Working</td>
															</tr></table>
														</td>
													<?php 
													}

													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Normal Hour
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Normal Hour</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															SPL IN Early
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>SPL IN Early</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															SPL Out Early
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>SPL Out Early</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															SPL In
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>SPL In</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															SPL Out
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>SPL Out</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Real OT
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Real OT</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													
													if (@$sExport <> "") { 
													?>
														<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
															Description
														</td>
													<?php 
													} else {
													?>
														<td class="ewTableHeader">
															<table cellspacing="0" class="ewTableHeaderBtn">
																<tr>
																	<td>Description</td>
																</tr>
															</table>
														</td>
													<?php 
													}
													?>
												</tr>
												<?php
											}
												?>
												
												<?php
												// echo "Select * from `rpt_dailytsa_fix` where `empid` = '".$empid."' and `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by datem <br/>";
												$sql 	= 	sql_query("Select * from `rpt_dailytsa_fix` where `empid` = '".$empid."' and `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by datem");
							
												/*if($empid2 <> $empid){
													$no	=	0;
												}*/
												$no=0;
												// while($record = sql_fetch_array($sql,1)){
													$no++;
													
													if (@$sExport <> "") { 
														$border2 = "border:1px solid #000;";
													}
												?>
										
													<tr>
														<td>
															<?php
																echo $no;
															?>
														</td>
														
														<td >
															<?php echo $data['datem'];?>
														</td>															
														<td   align="center">
															<?php echo $data['timein'];?>
														</td>
														<td  align="center">
															<?php echo $data['late'];?>
														</td>
														<td  align="center">
															<?php echo $data['datem_out'];?>
														</td>
														<td  align="center">
															<?php echo $data['timeout'];?>
														</td>
														<td  align="center">
															<?php echo $data['shiftid'];?>
														</td>
														<td  align="center">
															<?php echo $data['totalworking'];?>
														</td>
														<td  align="center">
															<?php echo $data['normalhour'];?>
														</td>
														<td  align="left">
															<?php echo $data['splin_early'];?>
														</td>
														<td align="left">
															<?php echo $data['splout_early'];?>
														</td>
														<td  align="left">
															<?php echo $data['splin'];?>
														</td>
														<td align="left">
															<?php echo $data['splout'];?>
														</td>
														<td  align="left">
														
														</td>
														<td  style="<?php echo $color2 . $border2.' '.$color;?> " align="left">
															<?php echo $data['descr'];?>
														</td>
													</tr>
												<?php
												
													AccumulateSummary();// Accumulate page summary

													GetRow(2);// Get next record
													
													$nGrpCount++;
												// }//end while 
												?>
											</table>
										</div>
									</td>
								</tr>		
							</table>
						<?php
							$constant_empid=$data['empid'];
						}
						$empid2 = $data['empid'];
						?>
					</div>
				</div>
			</td>
		</tr>
	</table>
	<?php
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
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_datem'] = $rs->fields('datem');
		$GLOBALS['x_datem_out'] = $rs->fields('datem_out');
		$GLOBALS['x_day'] = $rs->fields('day');
		$GLOBALS['x_shiftid'] = $rs->fields('shiftid');
		$GLOBALS['x_timein'] = $rs->fields('timein');
		$GLOBALS['x_timeout'] = $rs->fields('timeout');
		$GLOBALS['x_breakout'] = $rs->fields('breakout');
		$GLOBALS['x_breakin'] = $rs->fields('breakin');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_totalworking'] = $rs->fields('totalworking');
		$GLOBALS['x_normalhour'] = $rs->fields('normalhour');
		$GLOBALS['x_late'] = $rs->fields('late');	
		$GLOBALS['x_overtime'] = $rs->fields('overtime');	
		$GLOBALS['x_hour_ot1'] = $rs->fields('hour_ot1');	
		$GLOBALS['x_hour_ot2'] = $rs->fields('hour_ot2');	
		$GLOBALS['x_hour_ot3'] = $rs->fields('hour_ot3');	
		$GLOBALS['x_hour_ot4'] = $rs->fields('hour_ot4');	
		$GLOBALS['x_totalot'] = $rs->fields('totalot');	
		$GLOBALS['x_descr'] = $rs->fields('descr');	
		$GLOBALS['x_splin_early'] = $rs->fields('splin_early');	
		$GLOBALS['x_splout_early'] = $rs->fields('splout_early');
		$GLOBALS['x_splin'] = $rs->fields('splin');	
		$GLOBALS['x_splout'] = $rs->fields('splout');	
		//$GLOBALS['x_OV1'] = $rs->fields('OV1');
		//$GLOBALS['x_OV2'] = $rs->fields('OV2');
		//$GLOBALS['x_OV3'] = $rs->fields('OV3');
		//$GLOBALS['x_OV4'] = $rs->fields('OV4');
		$GLOBALS['x_nikid'] = $rs->fields('NIK');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_datem'];
		$val[7] = $GLOBALS['x_day'];
		$val[8] = $GLOBALS['x_shiftid'];
		$val[9] = $GLOBALS['x_timein'];
		$val[10] = $GLOBALS['x_timeout'];
		$val[11] = $GLOBALS['x_breakout'];
		$val[12] = $GLOBALS['x_breakin'];
		$val[13] = $GLOBALS['x_temp5'];
		$val[14] = $GLOBALS['x_totalworking'];
		$val[15] = $GLOBALS['x_normalhour'];
		$val[16] = $GLOBALS['x_late'];		
		$val[17] = $GLOBALS['x_overtime'];		
		$val[18] = $GLOBALS['x_hour_ot1'];		
		$val[19] = $GLOBALS['x_hour_ot2'];		
		$val[20] = $GLOBALS['x_hour_ot3'];		
		$val[21] = $GLOBALS['x_hour_ot4'];		
		$val[22] = $GLOBALS['x_totalot'];		
		$val[23] = $GLOBALS['x_descr'];
		$val[24] = $GLOBALS['x_datem_out'];
		//$val[25] = $GLOBALS['x_OV1'];
		//$val[26] = $GLOBALS['x_OV2'];
		//$val[27] = $GLOBALS['x_OV3'];
		//$val[28] = $GLOBALS['x_OV4'];
		$val[25] = $GLOBALS['x_nikid'];
		$val[26] = $GLOBALS['x_empstsid'];
		$val[27] = $GLOBALS['x_empcatid'];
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
		$GLOBALS['x_nikid']="";
		$GLOBALS['x_empstsid']="";
		$GLOBALS['x_empcatid']="";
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
