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
	if(isset($_GET['datefr'])){
		$startdate=$_GET['datefr'];
	}else{
		$startdate='';
	}
	if(isset($_GET['datetl'])){
		$enddate=$_GET['datetl'];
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
	define("EW_REPORT_TABLE_VAR", "rptarecapitulationarpt", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptarecapitulationarpt_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptarecapitulationarpt_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "rptarecapitulationarpt_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptarecapitulationarpt_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptarecapitulationarpt_orderby", TRUE);

	$fh = @fopen("empid_report_recap_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_recap_".getMyCookies('keico_username').".txt"));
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

	// echo "43 =>".$Juml_arr."<br/>";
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

	$EW_REPORT_TABLE_SQL_FROM = "`tbempinfa`  ";
	
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT tbempinfa.empid,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
	As `fullname`,tbempinfa.NIK,tbempinfa.hiredate,
	SUBSTRING(tbempinfa.companyid, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,
	SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,
	substring(tbempinfa.titleid,instr(tbempinfa.titleid,',')+1) as titleid,
	substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,
	substring(tbempinfa.empcatid,instr(tbempinfa.empcatid,',')+1) as empcatid,
	substring(tbempinfa.empstsid,instr(tbempinfa.empstsid,',')+1) as empstsid 
	FROM " . $EW_REPORT_TABLE_SQL_FROM;

	$EW_REPORT_TABLE_SQL_WHERE = "(`tbempinfa`.Resigndate ='') AND (`tbempinfa`.`empactive`='Active') ".$where;
	$EW_REPORT_TABLE_SQL_GROUPBY = "";
	$EW_REPORT_TABLE_SQL_HAVING = "";
	$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.`deptid`,`tbempinfa`.`firstname`";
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
								<?php	echo "Attendance -> RECAPITULATION REPORT"; ?>
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php	echo "<b>Periode : " . $_GET['datefr'] . "&nbsp; &nbsp; To &nbsp; &nbsp;" . $_GET['datetl'] . "</b>";
								?>
							</span>
							
							<?php 	if (@$sExport == "") { ?>
										&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=excel&datefr=<?php echo $_GET['datefr'];?>&datetl=<?php echo $_GET['datetl'];?>">Export to Excel</a>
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
													
													$n=0;
													$ttlpsrx=0; $ttlpshx=0; $ttlclatex=0; $ttltdkmskx=0; $ttlshift2x=0; $ttlshift3x=0;
													$query="Select * from `tbtleavea` order by `tbtleavea`.`leaveid` asc";
													$mysql=sql_query($query); 
													while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
														$n++;
														$ketleave[$n]=$row['leaveid'];	
														$ketname[$n]=$row['leavename'];	
														$ttllvx[$i]=0;									
													}

													while (($rs && !$rs->EOF) || $bShowFirstHeader) {
														
														$query="SELECT `empid`, 
																	SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `ttlworking`, 
																	SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttlnormal`, 
																	SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttlLate`, 
																	SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late_real`, time)))) as `ttlLatereal`, 				
																	SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`overtime`, time)))) AS `ttlot` 
																FROM `rpt_dailytsa_fix` 
																WHERE 
																	`empid` ='$x_empid' and `datem` BETWEEN '$startdate' and '$enddate'";
														
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlwork=$row['ttlworking'];$len=strlen($ttlwork);$ttlwork=substr($ttlwork,0,$len-3);
														$ttlnormal=$row['ttlnormal'];$len=strlen($ttlnormal);$ttlnormal=substr($ttlnormal,0,$len-3);
														$ttlLatereal=$row['ttlLatereal'];$len=strlen($ttlLatereal);$ttlLatereal=substr($ttlLatereal,0,$len-3);
														$ttlLate=$row['ttlLate'];$len=strlen($ttlLate);$ttlLate=substr($ttlLate,0,$len-3);
														$ttlLate=($ttlLate=="00:00")?"":$ttlLate;
														$ttlot=$row['ttlot'];$len=strlen($ttlot);$ttlot=substr($ttlot,0,$len-3);
														$ttlot=($ttlot=="00:00")?"":$ttlot;
														//masuk dihari biasa
														$query="SELECT `empid`, COUNT(`empid`) AS `ttlpsr` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND `timein`<>'' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlpsr=$row['ttlpsr'];
														//masuk coret jadi berapa x di hari libur
														$query="SELECT `empid`, COUNT(`empid`) AS `ttlpsh` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND `day`<>'0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlpsh=$row['ttlpsh'];$ttlpsh=($ttlpsh=="0")?"":$ttlpsh;
														//terlambat di hari biasa
														$query="SELECT `empid`, COUNT(`empid`) AS `ttlclate` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND `late`<>'00:00' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlclate=$row['ttlclate'];//$ttlclate=($ttlclate=="0")?"":$ttlclate;
														//tidak masuk di hari biasa
														$query="SELECT `empid`, COUNT(`empid`) AS `ttltdkmsk` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND `descr`='Record Not Found' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttltdkmsk=$row['ttltdkmsk'];//$ttltdkmsk=($ttltdkmsk=="0")?"":$ttltdkmsk;
														//echo "449 ".$query."<br/>";
														
														//SHIFT 2
														$scari_emp="select * from `tbempinfa` where `empid`='$x_empid'";
														$qcari_emp=sql_query($scari_emp);
														$dcari_emp=sql_fetch_array($qcari_emp,1);
														$shift_al=$dcari_emp['tunjangankendaraan'];
														$spay_shift="select * from `tbpayshift` where `shiftpaygrp`='$shift_al'";
														$qpay_shift=sql_query($spay_shift);
														$dpay_shift=sql_fetch_array($qpay_shift,1);
														$arr_shift2=$dpay_shift['shift2'];
														$arr_shift3=$dpay_shift['shift3'];
														$ex_shift2=explode(",",$arr_shift2);
														$ex_shift3=explode(",",$arr_shift3);
														$whereshift2="";
														$whereshift3="";
														for($idx_shift2=0;$idx_shift2<count($ex_shift2);$idx_shift2++){
															if($whereshift2<>""){
																$whereshift2.=" or ";
															}
															$whereshift2.="(`shiftid`='".$ex_shift2[$idx_shift2]."')";
														}
														for($idx_shift3=0;$idx_shift3<count($ex_shift3);$idx_shift3++){
															if($whereshift3<>""){
																$whereshift3.=" or ";
															}
															$whereshift3.="(`shiftid`='".$ex_shift3[$idx_shift3]."')";
														}
														
														$query="SELECT `empid`, COUNT(`empid`) AS `ttlshift2` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND (".$whereshift2.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$startdate' AND '$enddate'";	
														//echo "492 shift2 ".$query."<br/>";
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlshift2=$row['ttlshift2'];//$ttlshift2=($ttlshift2=="0")?"":$ttlshift2;
														
														$query="SELECT `empid`, COUNT(`empid`) AS `ttlshift3` FROM `rpt_dailytsa_fix` 
																WHERE `empid` ='$x_empid' AND (".$whereshift3.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$startdate' AND '$enddate'";	
														//echo "499 shift3 ".$query."<br/>";
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttlshift3=$row['ttlshift3'];//$ttlshift3=($ttlshift3=="0")?"":$ttlshift3;
																																									
														for ($i=1;$i<=$n;$i++)	{
															//leave di hari biasa
															//$squery="SELECT SUM(`during`) AS `ttllv` FROM `tbaleavea` 
															$squery="SELECT count(*) AS `ttllv` FROM `tbaleavea`
																	WHERE `empid` ='$x_empid' AND `leaveid`='" . $ketleave[$i] . "," . $ketname[$i] . "' AND `datet` BETWEEN '$startdate' AND '$enddate'";														
															//echo "476 ".$squery."<br/>";
															$smysql=sql_query($squery);
															$sr=sql_fetch_array($smysql,MYSQLI_ASSOC);
															$ttllv[$i]=$sr['ttllv'];
														}
														//jumlah hari libur saat active date ada, dan bukan masuk
														$query="SELECT `rpt_dailytsa_fix`.`empid`, COUNT(`rpt_dailytsa_fix`.`empid`) AS `ttllbr` FROM `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.`empid` = `tbempinfa`.`empid`
																WHERE `rpt_dailytsa_fix`.`empid` ='$x_empid' AND `rpt_dailytsa_fix`.`timein`='' AND `rpt_dailytsa_fix`.`day`<>'0' AND `rpt_dailytsa_fix`.`datem` BETWEEN '$startdate' AND '$enddate'
																AND `rpt_dailytsa_fix`.`datem` <='$x_activedate'";
														//echo "521 ".$query."<br/>";		
														$mysql=sql_query($query);
														$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
														$ttllbr=$row['ttllbr'];//$ttllbr=($ttllbr=="0")?"":$ttllbr;
														//tidak masuk di tambah nw tanpa in berdasarkan active date
														$ttltdkmsk=$ttltdkmsk+$ttllbr;
														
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
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Working</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Normal</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Real Late</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Late</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Overtime</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">PSR</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">NW</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">LT</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">A</td>
																	
														<?php 	} else { ?>
																	<td align="center" class="ewTableHeader">No</td>
																	<td align="center" class="ewTableHeader">USERID</td>
																	<td align="center" class="ewTableHeader">NIK</td>
																	<td align="center" class="ewTableHeader">Name</td>
																	<td align="center" class="ewTableHeader">Department</td>
																	<td align="center" class="ewTableHeader">Category</td>
																	<td align="center" class="ewTableHeader">Status</td>
																	<td align="center" class="ewTableHeader">Working</td>
																	<td align="center" class="ewTableHeader">Normal</td>
																	<td align="center" class="ewTableHeader">Real Late</td>
																	<td align="center" class="ewTableHeader">Late</td>
																	<td align="center" class="ewTableHeader">Overtime</td>
																	<td align="center" class="ewTableHeader">PSR</td>
																	<td align="center" class="ewTableHeader">NW</td>
																	<td align="center" class="ewTableHeader">LT</td>
																	<td align="center" class="ewTableHeader">A</td>
																																
														<?php 	} ?>
														<?php 
																for ($i=1;$i<=$n;$i++)	{
																	if (@$sExport <> "") { 
														?>
																		<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;"><?php echo $ketleave[$i];?></td>
														<?php 		}	else {	?>
																			<td align="center" class="ewTableHeader"><?php echo $ketleave[$i];?></td>
														<?php 		}
																}
																
																if (@$sExport <> "") {
																?>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Shift 2</td>
																	<td align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Shift 3</td>
																<?php
																}else{
														?>
															<td align="center" class="ewTableHeader">Shift 2</td>
															<td align="center" class="ewTableHeader">Shift 3</td>
														<?php
																}
														?>
													</tr>
												</thead>
												
												<tbody>
													<?php
														$bShowFirstHeader = FALSE;
														
														} //$bShowFirstHeader
														
														$nRecCount++;
														//if($nRecCount==11){
														//	exit;
														//}
		
														$sItemRowClass = " class=\"ewTableRow\""; // Set row color
														
														if ($nRecCount % 2 <> 1)
															$sItemRowClass = " class=\"ewTableAltRow\""; // Display alternate color for rows
													?>
													
													<tr>
														<td align="center" style="border:solid 1px silver;"<?php echo $sItemRowClass; ?>><?php echo $nRecCount; ?></td>
														<td style="border:solid 1px silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empid) ?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_NIK); ?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_fullname);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_deptid);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empcatid);?></td>
														<td style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empstsid);?></td>		
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlwork; ?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlnormal; ?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlLatereal;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlLate;?></td>		
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlot;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlpsr;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlpsh;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlclate;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttltdkmsk;?></td>
														<?php
															for ($i=1;$i<=$n;$i++){
														?>
																<td align="center" style="align=center;border:solid 1px silver;"<?php echo $sItemRowClass; ?> ><?php $ttllv[$i]=($ttllv[$i]=="0")?"":$ttllv[$i]; $ttllvx[$i]=$ttllvx[$i]+$ttllv[$i]; echo $ttllv[$i]; ?></td>
														<?php
															}
														?>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlshift2;?></td>
														<td align="center" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlshift3;?></td>
													</tr> 
													
												<?php		
														$ttlpsrx=$ttlpsrx+$ttlpsr; $ttlpshx=$ttlpshx+$ttlpsh; $ttlclatex=$ttlclatex+$ttlclate; $ttltdkmskx=$ttltdkmskx+$ttltdkmsk; 
														$ttlshift2x=$ttlshift2x+$ttlshift2; $ttlshift3x=$ttlshift3x+$ttlshift3;
														AccumulateSummary(); // Accumulate page summary
														GetRow(2); // Get next record
														$nGrpCount++;
													} // End while
													
													//$ttlpsrx=($ttlpsrx=="0")?"":$ttlpsrx; $ttlpshx=($ttlpshx=="0")?"":$ttlpshx; $ttlclatex=($ttlclatex=="0")?"":$ttlclatex;
													//$ttltdkmskx=($ttltdkmskx=="0")?"":$ttltdkmskx; $ttlshift2x=($ttlshift2x=="0")?"":$ttlshift2x; $ttlshift3x=($ttlshift3x=="0")?"":$ttlshift3x;
												?>
													<tr>
														<td colspan="12" align="center" class="ewTableHeader" style="border:solid 1px silver;"<?php echo $sItemRowClass; ?>><?php echo "TOTAL"; ?></td>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlpsrx;?></td>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlpshx;?></td>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlclatex;?></td>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttltdkmskx;?></td>
														<?php
															for ($i=1;$i<=$n;$i++){
														?>
																<td align="center" class="ewTableHeader" style="align=center;border:solid 1px silver;"<?php echo $sItemRowClass; ?> ><?php  echo $ttllvx[$i]; //$ttllvx[$i]=($ttllvx[$i]=="0")?"":$ttllvx[$i];?></td> 
														<?php
															}
														?>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlshift2x;?></td>
														<td align="center" class="ewTableHeader" style="border: 1px solid silver;"<?php echo $sItemRowClass; ?>><?php echo $ttlshift3x;?></td>
													</tr> 
													
												</tbody>
												<tfoot></tfoot>
											</table>
										</div>
										
											<div class="ewGridLowerPanel">
												<br />
												<table width="700" border="0" cellspacing="2" cellpadding="2">
													<tr style="font-size:10px; border:0;">
													<td width="40" style="border:0;"><strong>PSR</strong></td>
														<td width="10" style="border:0;">=</td>
														<td width="150" style="border:0;"><strong>Present In Regular Day</strong></td>
														<td width="40" style="border:0;"><strong>PSH</strong></td>
														<td width="10" style="border:0;">=</td>
														<td width="150" style="border:0;"><strong>Present In Holiday</strong></td>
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
														if($k==1){
															echo "<tr style='font-size:10px; border:0;'>";
														}
																echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
																echo "<td style='border:0;'>=</td>";
																echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
														if($k==3){
															echo "</tr>"; $k=1;
														}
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
													}	//for
										?>
												</table><br />
									
											<?php 	if (@$sExport == "") { ?>
									
												<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&page=1&datefr=<?php echo $_GET['datefr']?>&datetl=<?php echo $_GET['datetl']?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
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
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->FirstButton->Start ?>&datefr=<?php echo $_GET['datefr']?>&datetl=<?php echo $_GET['datetl']?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--previous page button-->
																				<?php 
																						if ($Pager->PrevButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->PrevButton->Start ?>&datefr=<?php echo $_GET['datefr']?>&datetl=<?php echo $_GET['datetl']?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--current page number-->
																					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
																					<!--next page button-->
																				<?php 	if ($Pager->NextButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->NextButton->Start ?>&datefr=<?php echo $_GET['datefr']?>&datetl=<?php echo $_GET['datetl']?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
																				<?php 	} else { ?>
																							<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
																				<?php 	} ?>
																					<!--last page button-->
																				<?php 	if ($Pager->LastButton->Enabled) { ?>
																							<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->LastButton->Start ?>&datefr=<?php echo $_GET['datefr']?>&datetl=<?php echo $_GET['datetl']?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
												<?php
												}
												?>
											</div>
											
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
		$GLOBALS['x_activedate'] = $rs->fields('hiredate');		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_fullname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_positionid'];
		$val[7] = $GLOBALS['x_NIK'];
		$val[8] = $GLOBALS['x_empcatid'];
		$val[9] = $GLOBALS['x_empstsid'];
		$val[10] = $GLOBALS['x_activedate'];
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
		$GLOBALS['x_activedate']="";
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
			$_SESSION["sort_rptarecapitulationarpt_username"] = "";
			$_SESSION["sort_rptarecapitulationarpt_empid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_name"] = "";
			$_SESSION["sort_rptarecapitulationarpt_titleid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_deptid"] = "";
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
