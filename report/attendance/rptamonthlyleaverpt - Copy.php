
<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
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

	include "report/phprptinc/ewrcfg3.php"; 
	include "report/phprptinc/ewmysql.php"; 
	include "report/phprptinc/ewrfn3.php"; 
	include "function_file/function_crypt.php"; 
	include "function_file/function_cookies.php"; 

	$starttime = ewrpt_microtime();
	$keico_username=getMyCookies("keico_username");
	$db="`rpt_leavetsa_".$keico_username."`";

	$db_SQL="[dbo].[rpt_leavetsa_".$keico_username."]";

	// Open connection to the database
	$conn = ewrpt_Connect();

	// Table level constants
	define("EW_REPORT_TABLE_VAR", "rptamonthlyleaverpt", TRUE);
	define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "comelate_report_grpperpage", TRUE);
	define("EW_REPORT_TABLE_SESSION_START_GROUP", "comelate_report_start", TRUE);
	define("EW_REPORT_TABLE_SESSION_SEARCH", "comelate_report_search", TRUE);
	define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "comelate_report_childuserid", TRUE);
	define("EW_REPORT_TABLE_SESSION_ORDER_BY", "comelate_report_orderby", TRUE);

$EW_REPORT_TABLE_SQL_FROM = "$db INNER JOIN `tbempinfa` ON `tbempinfa`.`empid`=`rpt_leavetsa_".$keico_username."`.`emp_id`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, `tbempinfa`.`maxcredits`,
SUBSTRING(`tbempinfa`.`companyid`, INSTR(`tbempinfa`.`companyid`, ',' ) +1 ) AS `companyid`, 
SUBSTRING(`tbempinfa`.`deptid`, INSTR(`tbempinfa`.`deptid`, ',' ) +1 ) AS `deptid`, 
substring(`tbempinfa`.`titleid`, instr(`tbempinfa`.`titleid`,',')+1) as `titleid`, 
`rpt_leavetsa_".$keico_username."`.`annual_leave`, `rpt_leavetsa_".$keico_username."`.`max_credit`,
`rpt_leavetsa_".$keico_username."`.`leave_credit`,`rpt_leavetsa_".$keico_username."`.`name`";
$str="SELECT * FROM `tbtleavea` order by leaveid ASC";

$EW_REPORT_TABLE_SQL_FROM_SQL = "$db_SQL INNER JOIN [dbo].[tbempinfa] ON [tbempinfa].[empid]=[rpt_leavetsa_".$keico_username."].[emp_id]";
$EW_REPORT_TABLE_SQL_SELECT_SQL = "SELECT [tbempinfa].[empid], [tbempinfa].[firstname], 
	SUBSTRING([tbempinfa].[companyid], CHARINDEX(',',[tbempinfa].[companyid]) + 1, 50) AS [companyid],
	SUBSTRING([tbempinfa].[deptid], CHARINDEX(',',[tbempinfa].[deptid]) + 1, 50) AS [deptid],
	substring([tbempinfa].[titleid], CHARINDEX(',',[tbempinfa].[titleid]) + 1, 50) as [titleid],
	[rpt_leavetsa_".$keico_username."].[annual_leave], [rpt_leavetsa_".$keico_username."].[max_credit],[rpt_leavetsa_".$keico_username."].[leave_credit]";

$str_SQL="SELECT * FROM [dbo].[tbtleavea] order by [leaveid] ASC";
$dr=sql_query($str);
while($data=sql_fetch_array($dr,MYSQLI_ASSOC)){
	$EW_REPORT_TABLE_SQL_SELECT.=",`rpt_leavetsa_".$keico_username."`.`$data[leavename]`";
}
$EW_REPORT_TABLE_SQL_SELECT.=" FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_SELECT_SQL.=" FROM " . $EW_REPORT_TABLE_SQL_FROM_SQL;

$EW_REPORT_TABLE_SQL_WHERE = "";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`rpt_leavetsa_".$keico_username."`.`emp_id` ASC";
$EW_REPORT_TABLE_SQL_ORDERBY_SQL = "[rpt_leavetsa_".$keico_username."].[emp_id] ASC";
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

<?php 	if (@$sExport == "") { ?>
			&nbsp;&nbsp;<a href="attendance_report.php?menu=rptamonthlyleaverpt.php&export=excel">Export to Excel</a>
			<br /><br />
<?php 	} ?>
<?php 	if (@$sExport == "") { ?>

						</div>
					</td>
				</tr>
				<tr>	
					<td width="6" valign="top"><div id="ewLeft" class="phpreportmaker"></div></td>
					<td width="902" valign="top" class="ewPadding">
						<div id="ewCenter" class="phpreportmaker">
<?php 	} ?>
							<div id="report_summary">
								<table width="1150" cellspacing="0" class="ewGrid"><tr>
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
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Employee ID</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Name</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Company</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Department</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Position</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Annual Leave</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Max Leave</td>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Leave Credit</td>
																
													<?php 	} else { ?>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Employee ID</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Name</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Company</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Department</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Position</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Annual Leave</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Max Leave</td></tr></table></td>
																<td class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn"><tr><td>Leave Credit</td></tr></table></td>
																
													<?php 	} ?>
													
<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>
<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>
<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>
<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>
<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>

<?php if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>

<?php 
	if (@$sExport <> "") { ?>
		
<?php } else { ?>
		
<?php } ?>
<?php 
	$str="SELECT * FROM `tbtleavea` order by leaveid ASC";
	$dr=sql_query($str);
	while($data=sql_fetch_array($dr,MYSQLI_ASSOC)){		
		if (@$sExport <> "") { ?>
			<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
				<?php echo $data["leavename"];	?>
			</td>
  <?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td><?php echo $data["leavename"];	?></td>
			</tr></table>
		</td>
<?php } }?>

	</tr>
	</thead>
	<tbody>
<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";
		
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
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_firstname) ?>
</td>	
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				$S_comp="SELECT * FROM `tbemptransfera` where `empid`='$x_empid' AND (`type_transfer`='Mutasi' or `type_transfer`='transfer') AND `approved`='C' ORDER BY `date_active` DESC";
				$Q_comp=sql_query($S_comp);
				$D_comp=sql_fetch_array($Q_comp,MYSQLI_ASSOC);
				if($D_comp){
					list($comp_xid,$comp_name)=explode(",",$D_comp['new_deptid']);
					$compx=$comp_name;
				}else{
					if(!isset($comp_xid)){
						$comp_xid="";
					}
					$compx=$comp_xid;
				}
				//$companys=explode(",",$D_comp['new_companyid']);
				echo $compx;
			?>
		</td>
	
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				$S_dep="SELECT * FROM `tbemptransfera` where `empid`='$x_empid' AND `type_transfer`='Mutasi' AND `approved`='C' ORDER BY `date_active` DESC";
				$Q_dep=sql_query($S_dep);
				$D_dep=sql_fetch_array($Q_dep,MYSQLI_ASSOC);
				if($D_dep){
					list($dep_xid,$dep_name)=explode(",",$D_dep['new_deptid']);
					$deptx=$dep_name;
				}else{
					$deptx=$x_deptid;
				}
				//$depts=explode(",",$D_comp['new_deptid']);
				echo $deptx;
			?>
			
		</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
		<?php
			/*$S_pos="SELECT * FROM `tbemptransfera` where `empid`='$x_empid' AND `type_transfer`<>'Mutasi' AND `approved`='C' ORDER BY `date_active` DESC";
			$Q_pos=sql_query($S_pos);
			$D_pos=sql_fetch_array($Q_pos,MYSQLI_ASSOC);
			if($D_pos){
				list($pos_xid,$pos_xname)=explode(",",$D_pos['new_positionid']);
				$post=$pos_xname;
			}else{*/
				$post=$x_positionid;
			// }
			//$posts=explode(",",$D_comp['new_positionid']);
			echo $post;
		?>

</td>		
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_annual_leave) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_max_leave) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_leave_credit) ?>
</td>		

	<?php $str="SELECT * FROM `tbtleavea` order by `leaveid` ASC";
	$dr=sql_query($str);
	while($data=sql_fetch_array($dr,MYSQLI_ASSOC)){
		$str="select * from ".$db." where `emp_id`='".ewrpt_ViewValue($x_empid)."'";
		// echo $str."<br/>";
		$str2="select * from ".$db_SQL." where [emp_id]='".ewrpt_ViewValue($x_empid)."'";
		$dr1=sql_query($str, $str2);
		$data1=sql_fetch_array($dr1,MYSQLI_ASSOC);
		
		?><td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $data1[$data['leavename']]; ?></td>	
	<?php }?>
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
<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptamonthlyleaverpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptamonthlyleaverpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptamonthlyleaverpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptamonthlyleaverpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptamonthlyleaverpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		$GLOBALS['x_firstname'] = $rs->fields('firstname')." ".$rs->fields('midname')." ".$rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_annual_leave'] = $rs->fields('annual_leave');		
		$GLOBALS['x_max_leave'] = $rs->fields('maxcredits');		
		$GLOBALS['x_leave_credit'] = $rs->fields('leave_credit');	
		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_annual_leave'];		
		$val[7] = $GLOBALS['x_max_leave'];		
		$val[8] = $GLOBALS['x_leave_credit'];
				
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_annual_leave'] = "";
		$GLOBALS['x_max_leave'] = "";
		$GLOBALS['x_leave_credit']="";
		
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
				$nDisplayGrps = 10; // Non-numeric, load default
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
			$nDisplayGrps = 10; // Load default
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
			$_SESSION["sort_comelate_Report_empid"] = "";
			$_SESSION["sort_comelate_Report_firstname"] = "";
			$_SESSION["sort_comelate_Report_deptid"] = "";
			$_SESSION["sort_comelate_Report_titleid"] = "";
			$_SESSION["sort_comelate_Report_datem"] = "";
			$_SESSION["sort_comelate_Report_shiftid"] = "";			
			$_SESSION["sort_comelate_Report_late"] = "";			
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
