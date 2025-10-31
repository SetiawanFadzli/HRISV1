
<?php
	session_start();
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
	include "function_file/function_getsys.php"; 

	getSystem();
	// Get page start time
	$starttime = ewrpt_microtime();
	
	$fh = @fopen("empid_report_empfamily_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_report_empfamily_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
			
	if(!empty($theData)){
		$num=0;
		$max_receive="";
		// $lines=@explode("", $theData);
	}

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
	

	// Open connection to the database
	$conn = ewrpt_Connect();

	// Table level constants
	define("EW_REPORT_TABLE_VAR", "rptempmeetingrooma", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptempfamilya_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptempfamilya_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "rptempfamilya_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptempfamilya_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptempfamilya_orderby", TRUE);

	
	$roomname=$_GET['roomname'];
	$WHERE="";
	
	if($roomname<>""){
		$WHERE=" (`idx_data`='$roomname')";
	}
	// Table level SQL
	$EW_REPORT_TABLE_SQL_FROM = "`tbequipmeetingroom`";
	$EW_REPORT_TABLE_SQL_SELECT = "SELECT *  FROM " . $EW_REPORT_TABLE_SQL_FROM;
	
	if($WHERE<>""){
		$EW_REPORT_TABLE_SQL_SELECT = "SELECT *  FROM " . $EW_REPORT_TABLE_SQL_FROM." WHERE ".$WHERE;
	}
	// $EW_REPORT_TABLE_SQL_WHERE = getMyCookies("queryemp");
	
	$EW_REPORT_TABLE_SQL_WHERE = "";
	
	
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
	
	// echo "150->".$sSql."<br/>";
	// echo "118 ".$sSql;exit;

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
<?php if (@$sExport == "") { ?>
<script type="text/javascript">
var EW_REPORT_DATE_SEPARATOR = "-";
if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
</script>
<script type="text/javascript" src="phprptjs/ewrpt.js"></script>
<?php } ?>
<?php if (@$sExport == "") { ?>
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

// popup fields
</script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<!-- Table Container (Begin) -->
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } ?>
<span class="organization" style="font-size:12px">Room Name Report</span><br /><br />
<?php if (@$sExport == "") { ?>
<!--<a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&export=html">Printer Friendly</a>-->
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptequipmentmeetingroom.php&export=excel&&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>">Export to Excel</a>
<!--&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&export=word">Export to Word</a>-->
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
	$x_maritalx=@explode(",", $x_marital); 
	$x_maritala=$x_maritalx[1];
	if(substr(strtolower($x_maritala), 0, 1) == "t"){
		$maritalid="Single";
	}else{
		$maritalid="Married";
	}								
	$query="SELECT `status_family` FROM `tbempfamilya` WHERE `empid`='{$x_empid}'";
	
	$mysql=sql_query($query);
	$parents=0; $siblings=0; $spouse=0; $childrens=0; $total_family=0;
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$status=strtolower($r["status_family"]);
		if($status == "father" || $status == "mother"):
			$parents++;
		elseif($status == "siblings"):
			$siblings++;
		elseif($status == "husband" || $status == "wife"):
			$spouse++;
		elseif($status == "children"):
			$childrens++;
		endif;	
		
		$total_family++;
	}
	
	if(@$sExport <> ""){
		$border1="background-color:#ACB5FD; border:1px solid #000;"; 
		$border2="border:1px solid #000;";
		$fs="mso-number-format:\@";
	}else{		
		$border1=""; 
		$border2="";	
	}
	
	// Show header
	if ($bShowFirstHeader) {
	?>
		<thead>
			<tr>
				<?php if (@$sExport <> "") { ?>
					<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
						No.
					</td>
				<?php } else { ?>
					<td class="ewTableHeader">
						<table cellspacing="0" class="ewTableHeaderBtn">
							<tr>
								<td>No.</td>
							</tr>
						</table>
					</td>
				<?php } ?>
			
				<?php if (@$sExport <> "") { ?>
					<td colspan="7" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
						Room Name
					</td>
				<?php } else { ?>
					<td colspan="7" class="ewTableHeader">
						<table cellspacing="0" class="ewTableHeaderBtn">
							<tr>
								<td>Room Name</td>
							</tr>
						</table>
					</td>
				<?php } ?>
			
			</tr>
		</thead>
		<tbody>
			<?php
				$bShowFirstHeader = FALSE;
			}
			$nRecCount++;
			// Set row color
				$sItemRowClass = " class=\"ewTableRow\"";

				if (@$sExport <> "") {
					$ncolor++;
					if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
				}
				
				if ($nRecCount % 2 <> 1)$sItemRowClass = " class=\"ewTableAltRow\"";// Display alternate color for rows
			?>
			<tr>
				<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>"><?php echo $nRecCount ?></td>
				<td colspan="7"<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>"><?php echo ewrpt_ViewValue($x_roomname) ?></td>
				
			</tr>
			<?php 
			$select = "select * from `tbequipreqmeetingroom` WHERE `id_meetingroom`='$x_roomid'";
			$qselect = sql_query($select);
			$dselect = sql_fetch_array($qselect,1);
			$attendee=$dselect['empid_req'];
			$pecah_attendee=explode(",",trim($attendee));
			$count_attendee=count($pecah_attendee)-1;
			// echo "356=>".$count_attendee."<br/>";
			
			$count = sql_num_rows($qselect);
			
			if($count > 0){
			?>
				<tr>
					
					<td style="<?php echo $border2.' '.$color.' '.$fs;?> background: #F0F0F0; border: none;" rowspan="<?php echo ($count + 3);?>">&nbsp;</td>
					<?php if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Empid
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Empid</td>
								</tr>
							</table>
						</td>
					<?php }
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Fullname
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Fullname</td>
								</tr>
							</table>
						</td>
					<?php } 
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Divisi
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Divisi</td>
								</tr>
							</table>
						</td>
					<?php }
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Date
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Date</td>
								</tr>
							</table>
						</td>
					<?php } 
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Start Hour
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Start Hour</td>
								</tr>
							</table>
						</td>
					<?php } 
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							End Hour
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>End Hour</td>
								</tr>
							</table>
						</td>
					<?php } 
					
					if (@$sExport <> "") { ?>
						<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
							Description
						</td>
					<?php } else { ?>
						<td class="ewTableHeader">
							<table cellspacing="0" class="ewTableHeaderBtn">
								<tr>
									<td>Description</td>
								</tr>
							</table>
						</td>
					<?php } ?>
					
				</tr>
			<?php 
			} 
			$nn=0;
			$datepicker=$_GET['datepicker'];
			$datepicker2=$_GET['datepicker2'];
			$hourin=$_GET['hourin'];
			$hourout=$_GET['hourout'];
			
		
			
			$select = "select * from `tbequipreqmeetingroom` WHERE `id_meetingroom`='$x_roomid'";
			
			if($datepicker<>"" || $datepicker2<>""){
				$select .= " and `id_meetingroom`='$x_roomid' AND `datet` between '$datepicker' and '$datepicker2'";
			}
			
			if($hourin<>"" || $hourout<>""){
				$select.=" AND `starth`>='$hourin' AND `endh`<='$hourout'";
			}
			
			$qselect = sql_query($select);
			WHILE($dselect = sql_fetch_array($qselect,1)){
			$attendee=$dselect['empid_req'];
			$pecah_attendee=explode(",",trim($attendee));
			$count_attendee=count($pecah_attendee)-1;
	
			// while($list = sql_fetch_array($qselect,MYSQLI_ASSOC)){
			for($idx_att=0;$idx_att<=$count_attendee;$idx_att++){
				$nn++;
				if($pecah_attendee[$idx_att]<>""){
					$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$pecah_attendee[$idx_att]."'";
					$Q_empid=sql_query($S_empid);
					$D_empid=sql_fetch_array($Q_empid,1);
					$fullname=$D_empid['firstname']." ".$D_empid['midname']." ".$D_empid['lastname'];
					list($divid,$divname)=explode(",",$D_empid['divisionid']);
				?>
				<tr>
					
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php echo $pecah_attendee[$idx_att];?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php echo $fullname;?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php
						echo $divname;
						?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php
						echo date("d-M-Y",strtotime($dselect['datet']));
						?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php
						echo substr($dselect['starth'],0,5);
						?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php
						echo substr($dselect['endh'],0,5);
						?>
					</td>
					<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
						<?php
						echo $dselect['descr'];
						?>
					</td>
				</tr>
			<?php 
				}
			}
			}
		
			if($count > 0){
				?>
				<tr>
					<td style="background: #F0F0F0; height: 5px; border: none;" colspan="10"></td> 
				</tr>
			<?php
			}
			AccumulateSummary();// Accumulate page summary
			GetRow(2);// Get next record
			$nGrpCount++;
			?>
		</tbody>
	<?php
	} // End while
	?>
	<tfoot></tfoot>
</table>
</div>
<?php if (@$sExport == "") { ?>
<div class="ewGridLowerPanel">
<form action="equipment_report.php?menu=rptequipmentmeetingroom.php&page=1&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptequipmentmeetingroom.php&start=<?php echo $Pager->FirstButton->Start ?>&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptequipmentmeetingroom.php&start=<?php echo $Pager->PrevButton->Start ?>&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptequipmentmeetingroom.php&start=<?php echo $Pager->NextButton->Start ?>&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptequipmentmeetingroom.php&start=<?php echo $Pager->LastButton->Start ?>&roomname=<?php echo $_GET['roomname'];?>&datepicker=<?php echo $_GET['datepicker'];?>&datepicker2=<?php echo $_GET['datepicker2'];?>&hourin=<?php echo $_GET['hour_ina'];?>&hourout=<?php echo $_GET['hour_outa'];?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<!--<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>-->
	<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> of <?php echo $Pager->PageCount ?></span>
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

	//echo "sql (GetCnt): " . convert_query($sql) . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
 //convert_query($wrksql);
	//echo "wrksql: (rsgrp)" . convert_query($sSql) . "<br>";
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
		$GLOBALS['x_roomid'] = $rs->fields('idx_data');
		$GLOBALS['x_roomname'] = $rs->fields('name_room');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_positionid'] = $rs->fields('positionid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_nik'] = $rs->fields('NIK');
		$GLOBALS['x_marital'] = $rs->fields('maritalcid');
		$val[1] = $GLOBALS['x_toolid'];
		$val[2] = $GLOBALS['x_toolname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_divisionid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_positionid'];
		$val[7] = $GLOBALS['x_empcatid'];
		$val[8] = $GLOBALS['x_empstsid'];
		$val[9] = $GLOBALS['x_nik'];
		$val[10] = $GLOBALS['x_marital'];
	} else {
		$GLOBALS['x_toolid'] = "";
		$GLOBALS['x_fullname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_divisionid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_positionid'] = "";
		$GLOBALS['x_empcatid'] = "";
		$GLOBALS['x_empstsid'] = "";
		$GLOBALS['x_nik'] = "";
		$GLOBALS['x_marital'] = "";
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
			// $nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		// $nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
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
			$_SESSION["sort_rptempfamilya_empid"] = "";
			$_SESSION["sort_rptempfamilya_fullname"] = "";
			$_SESSION["sort_rptempfamilya_companyid"] = "";
			$_SESSION["sort_rptempfamilya_divisionid"] = "";
			$_SESSION["sort_rptempfamilya_deptid"] = "";
			$_SESSION["sort_rptempfamilya_titleid"] = "";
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
