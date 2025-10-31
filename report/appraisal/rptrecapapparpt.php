<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	//session_start();
	ob_start();

	$aprid=$_GET['aprid'];
	//echo "masuk ".$aprid;exit;

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // hiredate in the past
	header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
	header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache"); // HTTP/1.0

	include "report/phprptinc/ewrcfg3.php"; 
	include "report/phprptinc/ewmysql.php"; 
	include "report/phprptinc/ewrfn3.php"; 
//echo "masuk2 ".$aprid;exit;
	// Get page start time
	$starttime = ewrpt_microtime();

	// Open connection to the database
	$conn = ewrpt_Connect();

	// Table level constants
	define("EW_REPORT_TABLE_VAR", "rptrecapapparpt", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrecapapparpt_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrecapapparpt_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrecapapparpt_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrecapapparpt_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrecapapparpt_orderby", TRUE);
	
	// Table level SQL
	$EW_REPORT_TABLE_SQL_FROM = "tbaprkpia_b";
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
	$EW_REPORT_TABLE_SQL_WHERE = " idkpi='".$aprid."'";
	$EW_REPORT_TABLE_SQL_GROUPBY = "";
	$EW_REPORT_TABLE_SQL_HAVING = "";
	$EW_REPORT_TABLE_SQL_ORDERBY = "";
	$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
	$EW_REPORT_TABLE_SQL_CHART_BASE = "";

	$sExport = @$_REQUEST["export"]; // Load export request
	if ($sExport == "html") {

		// Printer friendly
	}
	if ($sExport == "excel") {
		header('Content-resigndate: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
	}
	if ($sExport == "word") {
		header('Content-resigndate: application/vnd.ms-word');
		header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
	}

	$nRecCount = 0; // Record count
	$nStartGrp = 0; // Start group
	$nStopGrp = 0; // Stop group
	$nTotalGrps = 0; // Total groups
	$nGrpCount = 0; // Group count
	$nDisplayGrps = 100; // Groups per page
	$nGrpRange = 10;

	// Clear field for ext filter
	$sClearExtFilter = "";

	$ewrpt_CustomFilters = array();

	// Filter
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
	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
	//echo $sSql;exit;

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

<?php	include "report/phprptinc/header.php"; ?>
<?php	if (@$sExport == "") { ?>
			<script resigndate="text/javascript" src="report/phprptjs/ewrpt.js"></script>
			<script src="report/phprptjs/popup.js" resigndate="text/javascript"></script>
			<script src="report/phprptjs/ewrptpop.js" resigndate="text/javascript"></script>
			<script src="report/FusionChartsFree/JSClass/FusionCharts.js" resigndate="text/javascript"></script>
			<script resigndate="text/javascript">
				var EW_REPORT_hiredate_SEPARATOR = "-";
				if (EW_REPORT_hiredate_SEPARATOR == "") EW_REPORT_hiredate_SEPARATOR = "/"; // Default hiredate separator
				var EW_REPORT_POPUP_ALL = "(All)";
				var EW_REPORT_POPUP_OK = "  OK  ";
				var EW_REPORT_POPUP_CANCEL = "Cancel";
				var EW_REPORT_POPUP_FROM = "From";
				var EW_REPORT_POPUP_TO = "To";
				var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
				var EW_REPORT_POPUP_NO_VALUE = "No value selected!";
			</script>
<?php	}	 ?>

<?php	if (@$sExport == "") { ?>
			<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
				<tr>
					<td colspan="3">
						<div id="ewTop" class="phpreportmaker"><a name="top"></a>
<?php 	} 
			$strq="SELECT * FROM tbaprkpia_b WHERE idkpi='".$aprid."'";
			//echo "masuka ".$strq."<br/>";
			$mysql=sql_query($strq);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			if ($r){
				$kpiname=$r['kpiname'];
				$kpidescr=$r['kpi_descr'];
				$startdt=$r['startdate'];
				$startdt=date("d-M-Y",strtotime($startdt));
				$enddt=$r['enddate'];
				$enddt=date("d-M-Y",strtotime($enddt));
			}

?>
							<span class="organization" style="font-size:12px;"><b>APRAISAL RECAPITULATION REPORT<b/></span><br />
							<span class="organization" style="font-size:12px;"><b><?php echo $kpiname; ?>, Periode <?php echo $startdt; ?> \ <?php echo $enddt; ?><b/></span><br />
<?php 	if (@$sExport == "") { ?>
							<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&export=html&aprid=<?php echo $_GET['aprid'];?>">Printer Friendly</a>
							&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&export=excel&aprid=<?php echo $_GET['aprid'];?>">Export to Excel</a>
							&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&export=word&aprid=<?php echo $_GET['aprid'];?>">Export to Word</a>
<?php 	} ?>	<br />
<?php 	if (@$sExport == "") { ?>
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
													if(@$sExport <> ""){
														$border1="background-color:#ACB5FD; border:1px solid #000;"; 	
														$border2="border:1px solid #000;"; 
													}else{		
														$border1=""; 
														$border2="";	
													}
													
													while (($rs && !$rs->EOF) || $bShowFirstHeader) {
														$lists=@explode(",", $r['attendee']);
														
														if ($bShowFirstHeader) {															
?>
															<thead>
																<tr>
															<?php 	if (@$sExport <> "") { ?>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">No.</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">NIK</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Name</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Target</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Weighted</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Polarity</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Actual</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Achievement</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="<?php echo $border1;?> text-align:center">Score</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center"></td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Target</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Weighted</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Polarity</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Actual</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Achievement</td>
																		<td valign="center" class="ewTableHeader" colspan="<?php echo $x_countcomp; ?>" style="<?php echo $border1;?> text-align:center">Score</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center"></td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Performance Score</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Competency Score</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Total Score</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Performance Classification</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Competency Classification</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Total Score Achievement</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Nine Box Analysis</td>
																		<td valign="center" class="ewTableHeader" rowspan="2" style="<?php echo $border1;?> text-align:center">Grading Poin</td>
															<?php 	} else { ?>
																		<td class="" rowspan="2" style="text-align:center">No.</td>    
																		<td class="" rowspan="2" style="text-align:center">NIK</td>  
																		<td class="" rowspan="2" style="text-align:center">Name</td>  
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Target</td> 
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Weighted</td>  
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Polarity</td> 
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Actual</td>  																		
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Achievement</td>  
																		<td class="ewTableHeader" colspan="<?php echo $x_countkpi; ?>" style="text-align:center">Score</td>  
																		<td class="" rowspan="2" style="text-align:center"></td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Target</td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Weighted</td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Polarity</td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Actual</td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Achievement</td>  
																		<td class="" colspan="<?php echo $x_countcomp; ?>" style="text-align:center">Score</td>  																		 
																		<td class="" rowspan="2" style="text-align:center"></td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Performance Score</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Competency Score</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Total Score</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Performance Classification</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Competency Classification</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Total Score Achievement</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Nine Box Analysis</td> 
																		<td class="ewTableHeader" rowspan="2" style="text-align:center">Grading Poin</td> 
																		
															<?php 	} ?>

																</tr>
															<?php 	if (@$sExport <> "") { 
																		for($i=1;$i<=$x_countkpi;$i++){ ?>
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>			
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																			
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td valign="center" class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td valign="center" class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
															
															<?php 	} } else { 
																		for($i=1;$i<=$x_countkpi;$i++){ ?>
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>			
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																			
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countkpi;$i++){	?>
																			<td class="ewTableHeader" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
																<?php 	} 
																		for($i=1;$i<=$x_countcomp;$i++){	?>
																			<td class="" style="<?php echo $border1;?> text-align:center"><?php echo $i; ?></td>
															<?php 	}} ?>
																<tr>
																</tr>
															</thead>
															<tbody>
<?php
															$bShowFirstHeader = FALSE;
														}
														$nRecCount++;
														$sItemRowClass = " class=\"ewTableRow\""; // Set row color
																												
														$n=0;
														$lists=@explode(",", $x_attendee);
														for($i=0;$i<count($lists);$i++){
															$s1[$i]=$lists[$i];
															$empid=$s1[$i];
															$n++;
															
															$strq="SELECT empid,firstname,lastname FROM tbempinfa WHERE empid=$empid";
															//echo "masuka ".$strq."<br/>";
															$mysql=sql_query($strq);
															$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
															$name=$r['firstname'];
															$name.=(!empty($r['midname']))?" ".$r['midname']:"";
															$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
															

															if (@$sExport <> "") {
																$ncolor++;
																if($ncolor % 2 == 0) { $color="background:#F9F9F9;"; }else { $color="background:#FFF;"; }
															}	
															if ($n % 2 <> 1) { // Display alternate color for rows
																$sItemRowClass = " class=\"ewTableAltRow\"";
															}
?>
														<tr>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $n; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $empid; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $name; ?></td>
														<?php
															$strq="SELECT * FROM tbaprkpia_b_kpi WHERE idkpi='".$aprid."' ORDER BY seqno";
															// echo "masuka ".$strq."<br/>";
															$mysql=sql_query($strq);
															while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
																$j=$r['seqno'];
																$kpitarget[$j]=$r['kpi_target'];
																$kpiweight[$j]=$r['kpi_weight'];
																$kpipolary[$j]=$r['kpi_polarity'];
															}
															
															$strq="SELECT * FROM tbapredita WHERE empid='".$empid."' AND aprid='".$aprid."' ";
															echo "masuka ".$strq."<br/>";
															$mysql=sql_query($strq);
															$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
															if ($r){														
																$kpiact=explode(",",$r['kpi_actual']);																
																$kpiach=explode(",",$r['kpi_achiev']);
																$kpisco=explode(",",$r['kpi_score']);																
																for ($i=1;$i<=$x_countkpi;$i++){				
																	$kpiactual[$i]=$kpiact[$i-1];
																	$kpiachiev[$i]=$kpiach[$i-1];
																	$kpiscore[$i]=$kpisco[$i-1];
																}
															}
															for($j=1;$j<=$x_countkpi;$j++){															
														?>
																<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpitarget[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countkpi;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiweight[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countkpi;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpipolary[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countkpi;$j++){ ?>			
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiactual[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countkpi;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiachiev[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countkpi;$j++){ ?>			
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiscore[$j]; ?></td>
													<?php	} ?>	
															
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo ""; ?></td>

														<?php
															$strq="SELECT * FROM tbaprkpia_b_competency WHERE idkpi='".$aprid."' ORDER BY seqno";
															//echo "masuka ".$strq."<br/>";
															$mysql=sql_query($strq);
															while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
																$j=$r['seqno'];
																$comptarget[$j]=$r['comp_target'];
																$compweight[$j]=$r['comp_weight'];
																$comppolary[$j]=$r['comp_polarity'];
															}
															$strq="SELECT * FROM tbapredita WHERE empid='".$empid."' AND aprid='".$aprid."' ";
															//echo "masuka ".$strq."<br/>";
															$mysql=sql_query($strq);
															$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
															if ($r){														
																$compact=explode(",",$r['comp_actual']);
																$compach=explode(",",$r['comp_achiev']);
																$compsco=explode(",",$r['comp_score']);
																for ($i=1;$i<=$x_countcomp;$i++){				
																	$kpiactualc[$i]=$compact[$i-1];
																	$kpiachievc[$i]=$compach[$i-1];
																	$kpiscorec[$i]=$compsco[$i-1];
																}
																$kpirec_score=$r['kpirec_score'];
																$comprec_score=$r['comprec_score'];
																$ttl_score=$r['ttl_score'];
																$kpirec_descr=$r['kpirec_descr'];
																$comprec_descr=$r['comprec_descr'];
																$ttl_descr=$r['ttl_descr'];
															}

															for($j=1;$j<=$x_countcomp;$j++){															
														?>
																<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $comptarget[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countcomp;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $compweight[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countcomp;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $comppolary[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countcomp;$j++){ ?>			
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiactualc[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countcomp;$j++){ ?>
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiachievc[$j]; ?></td>
													<?php	}	for($j=1;$j<=$x_countcomp;$j++){ ?>			
																	<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpiscorec[$j]; ?></td>
													<?php	} ?>	
															
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo ""; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpirec_score; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $comprec_score; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $ttl_score; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $kpirec_descr; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $comprec_descr; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo $ttl_descr; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo ""; ?></td>
															<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?> "><?php echo ""; ?></td>
														</tr>
<?php
														}
														AccumulateSummary();
														GetRow(2);
														$nGrpCount++;
													} // End while
?>															</tbody><tfoot>	</tfoot>
												</table>
											</div>
											
									<?php 	if (@$sExport == "") { ?>
										<div class="ewGridLowerPanel">
											<form action="<?php echo $uri;?>?menu=rptrecapapparpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
												<table border="0" cellspacing="0" cellpadding="0">
													<tr>
														<td nowrap>
													<?php 	if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
													<?php 	if ($Pager->RecordCount > 0) { ?>
																<table border="0" cellspacing="0" cellpadding="0">
																	<tr>
																		<td><span class="phpreportmaker">Page&nbsp;</span></td>
																		<!--first page button-->
															<?php 	if ($Pager->FirstButton->Enabled) { ?>
																		<td>
																			<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&start&aprid=$aprid=<?php echo $Pager->FirstButton->Start ?>">
																			<img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a>
																		</td>
															<?php 	} else { ?>
																		<td>
																			<img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0">
																		</td>
															<?php 	} ?>
																			<!--previous page button-->
															<?php 	if ($Pager->PrevButton->Enabled) { ?>
																		<td>
																			<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&start&aprid=$aprid=<?php echo $Pager->PrevButton->Start ?>">
																			<img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a>
																		</td>
															<?php 	} else { ?>
																		<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
															<?php 	} ?>
																		<!--current page number-->
																		<td><input resigndate="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
																		<!--next page button-->
															<?php 	if ($Pager->NextButton->Enabled) { ?>
																		<td>
																			<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&start&aprid=$aprid=<?php echo $Pager->NextButton->Start ?>">
																			<img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a>
																		</td>	
															<?php 	} else { ?>
																		<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
															<?php 	} ?>
																	<!--last page button-->
															<?php 	if ($Pager->LastButton->Enabled) { ?>
																		<td>
																			<a href="<?php echo $uri;?>?menu=rptrecapapparpt.php&start&aprid=$aprid=<?php echo $Pager->LastButton->Start ?>">
																			<img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a>
																		</td>	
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
													
													<?php 	} else { ?>
													<?php 		if ($sFilter == "0=101") { ?>
																	<span class="phpreportmaker">Please enter search criteria</span>
													<?php 		} else { ?>
																	<span class="phpreportmaker">No records found</span>
													<?php 		} ?>
													<?php 	} ?>
														</td>
														
												<?php 	if ($nTotalGrps > 0) { ?>
															<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td align="right" valign="top" nowrap>
																<span class="phpreportmaker">Records Per Page&nbsp;
																	<select name="<?php echo EW_REPORT_TABLE_GROUP_PER_PAGE; ?>" onChange="this.form.submit();" class="phpreportmaker">
																		<option value="4"<?php if ($nDisplayGrps == 4) echo " selected" ?>>4</option>
																		<option value="1"<?php if ($nDisplayGrps == 1) echo " selected" ?>>1</option>
																		<option value="2"<?php if ($nDisplayGrps == 2) echo " selected" ?>>2</option>
																		<option value="3"<?php if ($nDisplayGrps == 3) echo " selected" ?>>3</option>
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

					<?php 	if (@$sExport == "") { ?>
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
	if (defined("EW_REPORT_DEBUG_ENABLED"))
		echo ewrpt_calcElapsedTime($starttime);
?>
<?php include "report/phprptinc/footer.php"; ?>

<?php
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
		$GLOBALS['x_idkpi'] = $rs->fields('idkpi');
		$GLOBALS['x_kpiname'] = $rs->fields('kpiname');
		$GLOBALS['x_kpi_descr'] = $rs->fields('kpi_descr');
		$GLOBALS['x_countkpi'] = $rs->fields('count_kpi');
		$GLOBALS['x_countcomp'] = $rs->fields('count_competency');
		$GLOBALS['x_attendee'] = $rs->fields('attendee');
		$val[1] = $GLOBALS['x_idkpi'];
		$val[2] = $GLOBALS['x_kpiname'];
		$val[3] = $GLOBALS['x_kpi_descr'];
		$val[4] = $GLOBALS['x_countkpi'];
		$val[5] = $GLOBALS['x_countcomp'];
		$val[6] = $GLOBALS['x_attendee'];
	} else {
		$GLOBALS['x_idkpi'] = "";
		$GLOBALS['x_kpiname'] = "";
		$GLOBALS['x_kpi_descr'] = "";
		$GLOBALS['x_countkpi'] = "";
		$GLOBALS['x_countcomp'] = "";
		$GLOBALS['x_attendee'] = "";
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
				$nDisplayGrps = 100; // Non-numeric, load default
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
			$nDisplayGrps = 100; // Load default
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
			$_SESSION["sort_rptrecaparpt_idkpi"] = "";
			$_SESSION["sort_rptrecaparpt_kpiname"] = "";
			$_SESSION["sort_rptrecaparpt_kpi_descr"] = "";
			$_SESSION["sort_rptrecaparpt_count_kpi"] = "";
			$_SESSION["sort_rptrecaparpt_count_competency"] = "";
		}

	// Check for an Order parameter
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_resigndate]) > 0) {
			$sOrderresigndate = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_resigndate];
		} else {
			$sOrderresigndate = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
