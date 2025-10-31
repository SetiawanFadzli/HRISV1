<?php
	error_reporting(0);
	set_time_limit(0);
	include "function_file/function_getsys.php";
	include "function_file/function_cookies.php";
	include "report/phprptinc/ewmysql.php";
	include "report/phprptinc/ewrcfg3.php";
	include "report/phprptinc/ewrfn3.php";
	
	getSystem();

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

	$starttime = ewrpt_microtime();

	$conn = ewrpt_Connect();
	$username = getMyCookies("keico_username");//

	define("EW_REPORT_TABLE_VAR", "weekly_report", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "weekly_report_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "weekly_report_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "weekly_report_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "weekly_report_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "weekly_report_orderby", TRUE);

	$fh = @fopen("empid_report_weekly_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_weekly_".getMyCookies('keico_username').".txt"));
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
	As `fullname`,tbempinfa.NIK,
	SUBSTRING(tbempinfa.companyid, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,
	SUBSTRING(tbempinfa.divisionid, INSTR(tbempinfa.divisionid, ',' ) +1 ) AS divisionid,
	SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,
	substring(tbempinfa.titleid,instr(tbempinfa.titleid,',')+1) as titleid,
	substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,
	substring(tbempinfa.empcatid,instr(tbempinfa.empcatid,',')+1) as empcatid,
	substring(tbempinfa.empstsid,instr(tbempinfa.empstsid,',')+1) as empstsid 
	FROM " . $EW_REPORT_TABLE_SQL_FROM;

	$EW_REPORT_TABLE_SQL_WHERE = " (`tbempinfa`.Resigndate ='') AND (`tbempinfa`.`empactive`='Active') ".$where;
	$EW_REPORT_TABLE_SQL_GROUPBY = "";
	$EW_REPORT_TABLE_SQL_HAVING = "";
	$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";
	$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
	$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;

	$sExport = @$_REQUEST["export"]; // Load export request

	if ($sExport == "html") {}// Printer friendly}
	if ($sExport == "excel") {
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
	}
	if ($sExport == "word") {
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
	}

	$nRecCount = 0; 
	$nStartGrp = 0;
	$nStopGrp = 0;
	$nTotalGrps = 0; 
	$nGrpCount = 0; 
	$nDisplayGrps = 50; 
	$nGrpRange = 10;
	$sClearExtFilter = "";
	$ewrpt_CustomFilters = array();
	$sFilter = "";

	$nDtls = 23;
	$nGrps = 1;
	$val = ewrpt_InitArray($nDtls, 0);
	$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
	$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
	$grandsmry = ewrpt_InitArray($nDtls, 0);
	$grandmn = ewrpt_InitArray($nDtls, NULL);
	$grandmx = ewrpt_InitArray($nDtls, NULL);

	$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
	if ($nDisplayGrps <= 0) // Display all groups
		$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;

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
			<script type="text/javascript" src="report/phprptjs/ewrpt.js"></script>
			<script src="report/phprptjs/popup.js" type="text/javascript"></script>
			<script src="report/phprptjs/ewrptpop.js" type="text/javascript"></script>
			<script src="report/FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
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

 <?php	if (@$sExport == "") { ?>
			<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
				<tr>
					<td colspan="3">
						<div id="ewTop" class="phpreportmaker">
							<a name="top"></a>
<?php	} ?>
							<span style="font-weight: bold;	color: #900; font-size:12px">Attendance -> Weekly Report</span>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<?php	
								$dtawal =$_GET['datefr'];
								list($dtfrY,$dtfrM,$dtfrD)=explode("-", $_GET['datefr']);
								$dtakhir = mktime(0, 0, 0, $dtfrM, $dtfrD + 6, $dtfrY);
								$dtakhir = date("Y-m-d",$dtakhir);
								echo "<b>Periode : " . $dtawal . "&nbsp; &nbsp; To &nbsp; &nbsp;" . $dtakhir . "</b>";
							?>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<?php	if (@$sExport == "") { ?>
										<a href="<?php echo $uri;?>?menu=rptaweeklytsarpt.php&export=excel&datefr=<?php echo $_GET["datefr"]; ?>">Export to Excel</a> &nbsp;&nbsp;
							<?php 	} ?>
						<br />
						</div>
					</td>
				</tr>
				<tr>
					<td valign="top">
						<div id="ewLeft" class="phpreportmaker"></div>
					</td>
					<td valign="top" class="ewPadding">
						<div id="ewCenter" class="phpreportmaker">
							<div id="report_summary">
								<table class="ewGrid" cellspacing="0">
									<tr>
										<td class="ewGridContent">
											<div class="ewGridMiddlePanel">
												<table class="ewTable ewTableSeparate" cellspacing="0" style="width: 1300px;">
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
	
															$query="SELECT `empid`, 
																		SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `ttlworking`, 
																		SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttlnormal`, 
																		SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttlLate`, 
																		SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late_real`, time)))) as `ttlLatereal`, 				
																		SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`overtime`, time)))) AS `ttlot` 
																	FROM `rpt_dailytsa_fix` 
																	WHERE 
																		`empid` ='$x_empid' and `datem` BETWEEN '$dtawal' and '$dtakhir'";
															//echo $nGrpCount." ".$query."<br/>";
															$mysql=sql_query($query);
															$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
															$ttlwork=$row['ttlworking'];$len=strlen($ttlwork);$ttlwork=substr($ttlwork,0,$len-3);
															$ttlnormal=$row['ttlnormal'];$len=strlen($ttlnormal);$ttlnormal=substr($ttlnormal,0,$len-3);
															$ttlLatereal=$row['ttlLatereal'];$len=strlen($ttlLatereal);$ttlLatereal=substr($ttlLatereal,0,$len-3);
															$ttlLate=$row['ttlLate'];$len=strlen($ttlLate);$ttlLate=substr($ttlLate,0,$len-3);
															$ttlot=$row['ttlot'];$len=strlen($ttlot);$ttlot=substr($ttlot,0,$len-3);
	
															$timeinx=array("");
															$timeoutx=array("");
															$dari=$dtawal;
															$i=1;
															while (strtotime($dari) <= strtotime($dtakhir)) {
																$today = date("d",strtotime($dari));
																$tgl[$i]=$dari;//$today;
																//echo "$today<br/>";
																$str="	SELECT empid,datem,timein,timeout,day ,leaveid
																		FROM `rpt_dailytsa_fix` 
																		WHERE `empid` ='$x_empid' and `datem`='$dari'";
																$mys=sql_query($str);
																$s=sql_fetch_array($mys,MYSQLI_ASSOC);
																$in=trim($s['timein']);
																$out=trim($s['timeout']);
																$hari=intval(trim($s['day']));
																$leaveid=trim($s['leaveid']);
																	
																if (trim($in) == "" || $in == "-----"){		
																	if($hari == 2 || $hari == 1){
																		$timein="NW";
																	} else if($hari == 0) {
																		if ($leaveid != ""){
																			list($leave, $descr_temp)=explode(',', $leaveid);
																			$timein=$leave;
																		} else {
																			$timein="A";
																		}
																	}
																} else {
																	$timein=$in;
																}
																
																$timeinx[$i]=$timein;
																	
																if (trim($out) == "" || $out == "-----"){			
																	if($hari == 2 || $hari == 1){
																		$timeout="NW";
																	} else if($hari == "0") {
																		if ($leaveid != ""){
																			list($leave, $descr_temp)=explode(',', $leaveid);
																			$timeout=$leave;
																		}else{
																			$timeout="A";
																		}
																	}
																} else {
																	$timeout=$out;
																}
																
																$timeoutx[$i]=$timeout;
																
																
																$dari = date ("Y-m-d", strtotime("+1 day", strtotime($dari)));//looping tambah 1 date
																$i++;
															}

															if ($bShowFirstHeader) {
													?>
													<thead>
														<tr>
															<?php	if (@$sExport <> "") { ?>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">USERID</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">NIK</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Name</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Division</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Dept</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Category</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Status</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Normal</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Working</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Overtime</td>
																		<td rowspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;">Late</td>
																		<?php	for ($i=1;$i<=7;$i++){ ?>
																					<td colspan="2" align="center" class="ewTableHeader" style="border:solid 1px black;background: #CCC;"><?php echo $tgl[$i]; ?></td>
																						
																		<?php	}	?>
																		
																		
															<?php 	} else { ?>
																		<td rowspan="2" class="ewTableHeader" style="width: 100px;">USERID</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 100px;">NIK</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 400px;">Name</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 200px;">Division</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 400px;">Dept</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 300px;">Category</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 175px;">Status</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 55px;">Normal</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 55px;">Working</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 55px;">Overtime</td>
																		<td rowspan="2" class="ewTableHeader" style="width: 55px;">Late</td>
																		<?php	for ($i=1;$i<=7;$i++){ ?>
																					<td colspan="2" class="ewTableHeader" align="center" ><?php echo $tgl[$i]; ?></td>
																						
																		<?php 	}	?>
																		
															<?php 	} ?>	
														</tr>
														<tr>
															<?php	for ($i=1;$i<=7;$i++){
																		if (@$sExport <> "") { ?>
																			<td width="100" valign="bottom" class="ewTableHeader" style="border:solid 1px black;background: #CCC;"><?php echo  "in"; ?></td>
																			<td width="100" valign="bottom" class="ewTableHeader" style="border:solid 1px black;background: #CCC;"><?php echo "out"; ?></td>
															<?php		} else { ?>
																			<td width="100" class="ewTableHeader" align="center"><?php echo "in"; ?></td>
																			<td width="100" class="ewTableHeader" align="center"><?php echo "out"; ?></td>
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
	
															if ($nRecCount % 2 <> 1)// Display alternate color for rows
																$sItemRowClass = " class=\"ewTableAltRow\"";
														?>
														<tr>		
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empid) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_NIK) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_fullname) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_divisionid) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_deptid) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?>><?php echo ewrpt_ViewValue($x_empcatid) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>"><?php echo ewrpt_ViewValue($x_empstsid) ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php echo $ttlnormal; ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php if($ttlwork=="00:00"){$ttlwork="";} echo $ttlwork; ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php if($ttlot=="00:00"){$ttlot="";} echo $ttlot; ?></td>
															<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php if($ttlLate=="00:00"){$ttlLate="";} echo $ttlLate; ?></td>
		
															<?php	for ($i=1;$i<=7;$i++){ ?>
																		<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php echo $timeinx[$i]; ?></td>
																		<td style="border: 1px solid silver;" <?php echo $sItemRowClass; ?> align="center" ><?php echo $timeoutx[$i]; ?></td>
															<?php	}  ?>
															
														</tr>
														<?php		
															AccumulateSummary(); // Accumulate page summary		
															GetRow(2); // Get next record
															$nGrpCount++;
														} // End while
														?>
													</tbody>
													<tfoot>
														<?php
															// Get total count from sql directly
															$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT_COUNT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
															// echo $sSql;exit;
															$rstot = $conn->Execute($sSql);
															
															if ($rstot)
																$rstotcnt = ($rstot->RecordCount()>1) ? $rstot->RecordCount() : $rstot->fields[0];
															else
																$rstotcnt = 0;

															// Get total from sql directly
															$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT_AGG, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
															$sSql = $EW_REPORT_TABLE_SQL_AGG_PFX . $sSql . $EW_REPORT_TABLE_SQL_AGG_SFX;

															//echo "sql: " . $sSql . "<br>";
															$rsagg = $conn->Execute($sSql);
															if ($rsagg) {
																
															}
															else {

																// Accumulate grand summary from detail records
																$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, "", "");
																$rs = $conn->Execute($sSql);
																if ($rs) {
																	GetRow(1);
																	while (!$rs->EOF) {
																		AccumulateGrandSummary();
																		GetRow(2);
																	}
																}
															}
														 
															if ($nTotalGrps > 0) { 
																	?>
																<!-- tr><td colspan="22"><span class="phpreportmaker">&nbsp;<br /></span></td></tr -->
																<tr>
																	<td colspan="25">
																		<table width="900" border="0" cellspacing="2" cellpadding="2">
																			<tr style="font-size:10px; border:0;">
																				<td width="22" style="border:0;"><strong>NW</strong></td>
																				<td width="22" style="border:0;">=</td>
																				<td width="155" style="border:0;"><strong>Current Holiday / Holiday</strong></td>
																				<td width="22" style="border:0;"><strong></strong></td>
																				<td width="22" style="border:0;"><strong></strong></td>
																				<td width="155" style="border:0;"><strong></strong></td>
																				<td width="19" style="border:0;"><strong>A</strong></td>
																				<td width="19" style="border:0;"><strong>=</strong></td>
																				<td style="border:0;"><strong>Absent</strong></td>
																			</tr>
																			<?php
																				$n=0;
																				$j3=0;
																				
																				$query="select leaveid,leavename from `tbtleavea` order by `leavename` asc";
																				$mysql=sql_query($query);
																				
																				while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
																					$n++;
																					
																					$leaveidx[$n]=$r['leaveid'];
																					$equal[$n]="=";
																					$leavename[$n]=$r['leavename'];
																				}
																		
																				$loop=($n % 3 == 0)?0:1;
																		
																				for($i=1;$i <= (intval($n / 3) + $loop);$i++){
																					$j=$j3 + 1;
																					$j2=$j + 1;
																					$j3=$j2 + 1;
																			?>
																					<tr style="font-size:10px; border:0;">
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j])) echo $leaveidx[$j];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j])) echo $equal[$j];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j])) echo $leavename[$j];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j2])) echo $leaveidx[$j2];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j2])) echo $equal[$j2];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j2])) echo $leavename[$j2];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j3])) echo $leaveidx[$j3];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j3])) echo $equal[$j3];?></td>
																						<td style="border:0; font-weight:bold"><?php if(!empty($leaveidx[$j3])) echo $leavename[$j3];?></td>
																					</tr>
																			<?php
																				}
																			?>
																		</table>
																		<p>Grand Total (<?php echo $nGrpCount; ?> Detail Records)</p>
																	</td>
																</tr>
													<?php 
															} 
													?>
													</tfoot>
												</table>
											</div>
											
											<div class="ewGridLowerPanel">
												<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&datefr=<?php echo $_GET["datefr"]; ?> name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
													<table border="0" cellspacing="0" cellpadding="0">
														<tr>
															<td nowrap>
																<?php	if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
																<?php 	if ($Pager->RecordCount > 0) { ?>
																			<table border="0" cellspacing="0" cellpadding="0">
																				<tr>
																					<td>
																						<span class="phpreportmaker">Page&nbsp;</span>
																					</td>
																						<?php	if ($Pager->FirstButton->Enabled) { ?>
																					<td>
																						<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->FirstButton->Start ?>&datefr=<?php echo $_GET["datefr"]; ?>">
																							<img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0">
																						</a>
																					</td>
																						<?php 	} else { ?>
																					<td>
																						<img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0">																					</td>
																						<?php 	} ?>
																						<?php 	if ($Pager->PrevButton->Enabled) { ?>
																					<td>
																						<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->PrevButton->Start ?>&datefr=<?php echo $_GET["datefr"]; ?>">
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
																						<?php	if ($Pager->NextButton->Enabled) { ?>
																					<td>
																						<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->NextButton->Start ?> &datefr=<?php echo $_GET["datefr"]; ?>">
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
																						<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->LastButton->Start ?> &datefr=<?php echo $_GET["datefr"]; ?>">
																							<img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0">
																						</a>
																					</td>	
																						<?php 	} else { ?>
																					<td>
																						<img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0">
																					</td>
																						<?php 	} ?>
																					<td>
																						<span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span>
																					</td>
																				</tr>
																			</table>
															</td>	
															<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td>
																<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
																<?php 	} else { ?>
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
																<span class="phpreportmaker">Groups Per Page&nbsp;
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
										</td>
									</tr>
								</table>
							</div>
						</div>
						<br />
					</td>
					<td valign="top">
						<div id="ewRight" class="phpreportmaker">
						</div>
					</td>
				</tr>
				<tr>
					<td colspan="3">
						<div id="ewBottom" class="phpreportmaker"></div>
						<br />
					</td>
				</tr>
			</table>
			
<!-- Table Container (End) -->
<?php
$conn->Close();

// display elapsed time
if (defined("EW_REPORT_DEBUG_ENABLED"))
	echo ewrpt_calcElapsedTime($starttime);
?>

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

	// echo "sql (GetCnt): " . $sql . "<br>";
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
		$GLOBALS['x_fullname'] = $rs->fields('fullname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_NIK'] = $rs->fields('NIK');	
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');		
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
			$_SESSION["sort_weekly_report_empid"] = "";
			$_SESSION["sort_weekly_report_name"] = "";
			$_SESSION["sort_weekly_report_titleid"] = "";
			$_SESSION["sort_weekly_report_deptid"] = "";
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
