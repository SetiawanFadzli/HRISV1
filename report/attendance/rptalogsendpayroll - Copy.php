<?php
$_SESSION["countprocess"] = 0;

include "function_file/function_getsys.php";
include "function_file/function_paging.php";
include "function_file/function_processa_auto.php";
getSystem();


//buat dapetin company
$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys
//if (!empty($companyids)){$companyid=$companyids;}
//===========================
$myurls = explode("/", $_SERVER["PHP_SELF"]);
$uris = explode("?", $myurls[count($myurls) - 1]);
$uri = $uris[0];

if (strtolower($_GET["action"]) == "findemp") {
	$findid = $_POST["tfind"];
	$load = "onLoad='showFind();'";
} else if (strtolower($_GET["action"]) == "selected") {
	$empid = $_GET["empid"];
	$page = 1;
}

$query = "select * from `tbempinfa` where `empid`='$empid'";
$mysql = sql_query($query);
$r = sql_fetch_array($mysql, MYSQLI_ASSOC);
$name = $r['firstname'];
$name .= (trim($r['midname']) != "") ? " " . $r['midname'] : "";
$name .= (trim($r['lastname']) != "") ? " " . $r['lastname'] : "";

if (empty($empid) || trim($empid) == "*") {
	$name = "*";
	$empid = "*";
}

if($_POST['view']){
	echo "<script>window.open('attendance_report.php?menu=rptalogsendpayroll.php','_blank');</script>";
}

if ($_POST["clear"]) {
	$empid = "*";
	$name = "*";
	$deptid = "";
	$divisionid = "";
} else {
	if (empty($datepicker)) {
		$datepicker = date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));
	}
	if (empty($datepicker2)) {
		$datepicker2 = date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));
	}

	$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);
	$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);

	if ($empid != '' && $empid <> "*") {
		$sqlquery = "SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$Rquery = sql_query($sqlquery);

		$data = sql_fetch_array($Rquery, MYSQLI_ASSOC);
		$divisionid = $data['divisionid'];
		$deptid = $data['deptid'];
	}
}

// Pendefinisian tgl
// if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
$datepicker = date("Y-m-d");
// if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
$datepicker2 = date("Y-m-d");
$empid = "";
?>

<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript">
	$(function() {
		$('#time1').timepicker();
		$('#time2').timepicker();
		$("#datepicker").datepicker({
			changeYear: true,
			changeMonth: true,
			dateFormat: 'yy-mm-dd'
		});

		$("#datepicker").datepicker("option", "showAnim", "slideDown");

		$("#datepicker2").datepicker({
			changeYear: true,
			changeMonth: true,
			dateFormat: 'yy-mm-dd'
		});

		$("#datepicker2").datepicker("option", "showAnim", "slideDown");
		
		$("#datepicker3").datepicker({
			changeYear: true,
			changeMonth: true,
			dateFormat: 'yy-mm-dd'
		});

		$("#datepicker3").datepicker("option", "showAnim", "slideDown");



		$('#myTable').DataTable({
			"searching": false,
			"paging": false,
			initComplete: function() {
				this.api().columns().every(function() {
					var column = this;
					var select = $('<select><option value=""> ' + $(column.header()).html() + '</option></select>')
						.appendTo($(column.footer()).empty())
						.on('change', function() {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);


						});

					column.data().unique().sort().each(function(d, j) {
						select.append('<option value="' + d + '">' + d + '</option>')
					});
				});
			}
		});

		keyUp();
	});


	function keyUp() {

		var dptFilter = $("#dptFilter").val().trim();
		var filterdiv = $("#filterdiv").val().trim();
		var filtercat = $("#filtercat").val().trim();

		var txt = $('#txtContent').val().trim();

		$.ajax({
			type: "POST",
			url: "app/attendance/loadDataLogSendPayroll.php",
			data: "filterdiv=" + filterdiv + "&dptFilter=" + dptFilter + "&filtercat=" + filtercat + "&txtarea=" + txt,
			success: function(data) {
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}


	function cekDate(varID, varID2) {
		var re = /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el = document.getElementById(varID);
		var el2 = document.getElementById(varID2);
		var M = el.value.match(re);
		var M2 = el2.value.match(re);
		if (!M) {
			alert('Date not valid..');
			return false;
		}
		if (!M2) {
			alert('Date not valid..');
			return false;
		}
		return compareDate("datepicker", "datepicker2");
	}

	function compareDate(varID, varID2) {
		if (document.getElementById(varID).value > document.getElementById(varID2).value) {
			alert('Cek date from and date until..');
			return false;
		}

		return showWait();
	}

	function showWait() {
		var wait = document.getElementById("wait").style;
		var content = document.getElementById("content").style;
		var container = document.getElementById("container").style;
		wait.display = "block";
		wait.top = "75px";
		wait.background = "#FFF";
		container.display = "none";
		//		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		//		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}

	function showDefault() {
		document.getElementById("container").style.display = "block";
		document.getElementById("srcEMP").style.display = "none";
		var likeslide = $(function() {
			$("#container").show("drop", {
				direction: "down"
			}, 1000);
		});
		var likeslide = $(function() {
			$("#srcEMP").hide("drop", {
				direction: "down"
			}, 1000);
		});
	}

	function showFind() {
		document.getElementById("container").style.display = "none";
		document.getElementById("srcEMP").style.display = "block";
		var likeslide = $(function() {
			$("#container").hide("drop", {
				direction: "down"
			}, 1000);
		});
		var likeslide = $(function() {
			$("#srcEMP").show("drop", {
				direction: "down"
			}, 1000);
		});
	}


	function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		for (i = 1; i <= varCount; i++) {

			var box = document.getElementById(varObj + "(" + i + ")").checked;
			// alert(box);
			if (box == true) {
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
</script>
<style>
	.tableFixHead {
		overflow-y: auto;
		height: 250px;
	}

	< !--.tableFixHead thead th {
		position: sticky;
		top: 0;
	}

	-->.tableFixHead table tfoot th {
		position: fixed;
		top: 35px;
		left: 800px;
	}

	/* Just common table stuff. Really. */
	table {
		border-collapse: collapse;
		width: 100%;
	}

	th,
	td {
		padding: 8px 16px;
	}

	th {
		background: #eee;
	}
</style>

<body id="content" <?php echo $load; ?>>
	<p class="title_top_content">Log Send Payroll</p>

	<form method="POST" action="<?php echo $uri; ?>?menu=rptalogsendpayroll.php&action=change" name="frmTAS">
		<div id='container' style="float:left">
			<!--<div style="float:left; width:500px;">-->
			<frame>
				<div >
					Filter &nbsp;&nbsp;
					Year :
					<select onChange="frmTAS.submit()" id="filterdiv" name="year">
						<option></option>
						<?php
						if($_GET['action']=="change"){
							$year=$_POST['year'];
						}else{
							$year=date("Y");
						}
						
						FOR($k=2019;$k<=date("Y");$k++){
							if($k==$year){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
						?>
							<option value="<?php echo $k; ?>" <?php echo $ya;?>><?php echo $k; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Month :
					
					<select onChange="frmTAS.submit()" id="dptFilter" name="month">
						<option></option>
						<?php
						if($_GET['action']=="change"){
							
							$month=$_POST['month'];
						}else{
							$month=sprintf("%02d",date("m"));
							
						}
						
						$ARR_MONTH=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
						
						for($j=1;$j<=12;$j++) {
							if($j==$month){
								$yas="selected='selected'";
							}else{
								$yas="";
							}
							$montha=$ARR_MONTH[$j];
							
							
						?>
							<option value="<?php echo $j; ?>" <?php echo $yas;?>><?php echo $montha; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Date :
					<select onChange="frmTAS.submit()" id="filtercat" name="day">
						<option></option>
						<?php
						if($_GET['action']=="change"){
							
							$day=$_POST['day'];
						}
						
						for ($i = 1; $i <= 31; $i++) {
							if($i==$day){
								$yas="selected='selected'";
							}else{
								$yas="";
							}
						?>
							<option value="<?php echo $i; ?>" <?php echo $yas;?>><?php echo $i; ?></option>
						<?php
						}
						?>
					</select>
				</div>
			</frame>

			<!--<div style="height:300px; width:900px; overflow:auto;">-->
			<div style="height:270px; width:900px;">
				<table width="900" border="0" cellpadding="0" cellspacing="0">
					<tr>
						<td height="30" colspan="3">
							<!--AWAL LOAD TABLE-->
							<?php
								$FROM="`tbempinfa`";
								$now=date("Y-m-d");
								$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`","admin");	
								$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`","admin");	
								$kyear=$year;
								$kmoth=$month;
								$kday=$_POST['day'];
								
								if($kyear<>""){
									if($WHERE<>""){
										$WHERE.=" AND  ";
									}ELSE{
										$WHERE=" WHERE  ";
									}
										$WHERE.="  (LEFT(`send_date`,4)='".$kyear."')";
								}else{
									$WHERE.="";
								}

								if($kmoth<>""){
									if($WHERE<>""){
										$WHERE.=" AND  ";
									}ELSE{
										$WHERE=" WHERE  ";
									}
									$kmoth=sprintf("%02d",$kmoth);
									$WHERE.=" (MID(`send_date`,6,2)='".$kmoth."')";
								}else{
									$WHERE.="";
								}

								if($kday<>""){
									if($WHERE<>""){
										$WHERE.=" AND  ";
									}ELSE{
										$WHERE=" WHERE  ";
									}
									$kday=sprintf("%02d",$kday);
									$WHERE.=" (MID(`send_date`,9,2)='".$kday."')";
								}else{
									$WHERE.="";
								}


								$query="SELECT * FROM `tbalogsendpayroll`".$WHERE." ORDER BY `send_date` DESC";
								$Q=sql_query($query);
								$i=0;
								?>
								<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
									<thead>
										<tr bgcolor="#F3F3F3">
											<th align="center" style="<?php echo $border1;?>">
												<strong>Jumlah Employee</strong>
											</th>

											<th align="center" style="<?php echo $border1;?>">
												<strong>Bulan/Tahun</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Process</strong>
											</th>

											<th align="center" style="<?php echo $border1;?>">
												<strong>Memproses Tanggal</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Diproses Oleh</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Diproses Tanggal</strong>
											</th>
										</tr>
									</thead>
									<tbody>
										<?php
										while($D=sql_fetch_array($Q,1)){
											$i++;
											
											if(strtolower($D['empactive'])=="not active"){
												$bgcolor="style='color:red;'";
											}else{
												$bgcolor="";
											}
											?>
											<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
												<td width="100" align="center" style="<?php echo $border4;?>">
													<a href="attendance_report.php?menu=rptalogsendpayrolldetailtsarpt.php&datepicker3=<?php echo $D['send_date'];?>" target="_blank">
													<?php
														$Jumlah_employee=explode(",",$D['empid']);
														echo count($Jumlah_employee);
													?>
													</a>
												</td>
												<td width="80" align="center" style="<?php echo $border4;?>">
													<?php 
														$mmdy=explode("-",$D['send_month']);
														if ($mmdy[0]=='1'){
															$bulan ="Januari";
														}elseif ($mmdy[0]=='2'){
															$bulan ="Februari";
														}elseif ($mmdy[0]=='3'){
															$bulan ="Maret";
														}elseif ($mmdy[0]=='4'){
															$bulan ="April";
														}elseif ($mmdy[0]=='5'){
															$bulan ="Mei";
														}elseif ($mmdy[0]=='6'){
															$bulan ="Juni";
														}elseif ($mmdy[0]=='7'){
															$bulan ="Juli";
														}elseif ($mmdy[0]=='8'){
															$bulan ="Agustus";
														}elseif ($mmdy[0]=='9'){
															$bulan ="September";
														}elseif ($mmdy[0]=='10'){
															$bulan ="Oktober";
														}elseif ($mmdy[0]=='11'){
															$bulan ="November";
														}elseif ($mmdy[0]=='12'){
															$bulan ="Desember";
														}	
														
														echo $bulan." ".$mmdy[1];
													?>
												</td>
												<td width="80" align="center" style="<?php echo $border4;?>">
													<?php 
														if ($D['send_process']=='1'){
															$procs='Salary';
														}elseif ($D['send_process']=='2'){
															$procs='THR';
														}elseif ($D['send_process']=='3'){
															$procs='Bonus';
														}elseif ($D['send_process']=='4'){
															$procs='Overtime';
														}

														echo $procs;
													?>
												</td>
												<td width="80" align="center" style="<?php echo $border4;?>">
													<?php echo date("d-F-Y",strtotime($D['send_datestart']))." S/D ".date("d-F-Y",strtotime($D['send_dateend']));?>
												</td>
												<td width="200" align="center" style="<?php echo $border1;?>">
													<?php
														echo $D['send_by'];
													?>
												</td>
												<td width="100" align="left" style="<?php echo $border1;?>">
													<?php
														echo date('d-M-Y H:i:s',strtotime($D['send_date']));
													?>
												</td>
											</tr>

											<tr bgcolor="#F3F3F3">
													<th align="center" style="<?php echo $border1;?>">
																						
													</th>

													<th align="center" style="<?php echo $border1;?>" colspan="2">
														<strong>Count</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Dept</strong>
													</th>
												<?php
												$Jumlah_employee=explode(",",$D['empid']);
												$dptemp="";
												
												for($pecah_emp=0;$pecah_emp<count($Jumlah_employee);$pecah_emp++){
													$dpt=CariDept($Jumlah_employee[$pecah_emp]);
													$dptemp.=$dpt."^_^";
													$arrcountemp[$D['idx_data']][$dpt][$Jumlah_employee[$pecah_emp]]=array("a"=>"ada");
												}
												$pecah_dept=explode("^_^",$dptemp);
												
												$arr_dept_unique=array_unique($pecah_dept);
												$arr_dept_unique2=array_keys($arr_dept_unique);
												$jumlah_dept=count($arr_dept_unique2)-1;
												
												for($row_dept=0;$row_dept<$jumlah_dept;$row_dept++){
												?>
													<Tr>
														<td align="center">
																							
														</td>
														<td align="center" colspan="2">
															<a href="attendance_report.php?menu=rptalogsendpayrolldetailtsarpt.php&datepicker3=<?php echo $D['send_date'];?>&dept=<?php echo $arr_dept_unique[$arr_dept_unique2[$row_dept]];?>" target="_blank">
																<?php
																echo count($arrcountemp[$D['idx_data']][$arr_dept_unique[$arr_dept_unique2[$row_dept]]]);
																?>
															</a>
														</td>
														<td align="center" colspan="3">
															<?php
															$pecah_koma_dept=explode(",",$arr_dept_unique[$arr_dept_unique2[$row_dept]]);
															echo $pecah_koma_dept[1];
															?>
														</td>
													</tr>
												<?php
												}
												?>
											</tr>
											<tr>
												<td colspan="6"><hr/></td>
											</tr>
											<?php
											}
											?>
												<tr style="position:fixed; top:30px; left:750px;">
													<Td colspan="2">Jumlah Record : </td>
													<td><?php echo $i;?></td>
												</tr>
											</tbody>
												<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
												<input type="hidden" name="count" value="<?php echo $i;?>"/>
											</table>

						
						
						<!--AKHIR LOAD TABLE-->
							<!--<div class="tableFixHead" id="tbodymytable2">

							</div>-->
						</td>
					</tr>
				</table>
			</div>
			<!--</div>-->
			<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
			<textarea id="txtContent" name="txtContent" style="display:none">

			<?php echo $_POST['txtContent']; ?>
		</textarea>

			
			<div style="clear:both; height:10px;"></div>
			
		</div>
	</form>
	<form name="frmsearch" action="<?php echo $uri; ?>?menu=tbasendpayroll.php&action=findemp" method="post">
		<?php printListEmp("frmsearch"); ?>
	</form>
	<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>

<?php
function CariDept($empid){
		global $con;
		$S_cari_dept="SELECT `empid`,`deptid` FROM `tbempinfa` WHERE `empid`='".$empid."'";
		$Q_cari_dept=sql_query($S_cari_dept);
		$D_cari_dept=sql_fetch_array($Q_cari_dept,1);
		
		return $D_cari_dept['deptid'];
	}
?>