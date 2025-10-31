<?php
$_SESSION["countprocess"] = 0;

include "function_file/function_getsys.php";
include "function_file/function_paging.php";
include "function_file/function_processa_auto.php";
getSystem();

$TES="71001797,71002009,71002058,71001950,71002057,71001493,71001420,71001483,71001478,71002048,71002049,71002060,71001724,71001170,71001886,71002061,71001959";
$pecah_tes=explode(",",$TES);
// echo count($pecah_tes);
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
								// echo "451=>".$query."<br/>";
								$Q_compile=sql_query($query);
								WHILE($D_compile=sql_fetch_array($Q_compile,1)){
									$Jumlah_employee=explode(",",$D_compile['empid']);
									$count_compile= count($Jumlah_employee);
									// echo "455=>".$count_compile."<br/>";
									$ARRAY_COMPILE[substr($D_compile['send_date'],0,10)][$D_compile['send_month']]+=$count_compile;
								}
								// echo "455=>".$ARRAY_COMPILE["2021-03-09"]."<br/>";
								// exit;
								// $query="SELECT * FROM `tbalogsendpayroll`".$WHERE." ORDER BY `send_date` DESC";
								$query="SELECT DISTINCT(LEFT(`send_date`,10)) as `send_date`,`send_month` FROM `tbalogsendpayroll`".$WHERE." ORDER BY `send_date` DESC";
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

											
											<th align="center" style="<?php echo $border1;?>" colspan="17">
												<strong>Tanggal Kirim</strong>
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
													<!--<a href="attendance_report.php?menu=rptalogsendpayrolldetailtsarpt.php&datepicker3=<?php echo $D['send_date'];?>" target="_blank">
													-->
													<?php
														echo $ARRAY_COMPILE[$D['send_date']][$D['send_month']];
													?>
													<!--</a>-->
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
												
												<td width="100" align="center" style="<?php echo $border1;?>" colspan="17">
													<?php
														echo date('d-M-Y',strtotime($D['send_date']));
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
														<strong>Cut Off</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Type</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Department</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Category</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Jam</strong>
													</th>
													<th align="center" style="<?php echo $border1;?>" colspan="3">
														<strong>Oleh</strong>
													</th>
												<?php
												
												$S_emp="SELECT * FROM `tbalogsendpayroll` WHERE `send_date` LIKE '%".$D['send_date']."%' AND `send_month`='".$D['send_month']."' ORDER BY `send_date` ASC";
												$Q_emp=sql_query($S_emp);
												$COMPILE_ALL="";
												
												while($D_emp=sql_fetch_array($Q_emp,1)){
													$Jumlah_employee=explode(",",$D_emp['empid']);
													$hour=$D_emp['send_date'];
													$cutoffemp=date("d F Y",strtotime($D_emp['send_datestart'])) ." s/d ".date("d F Y",strtotime($D_emp['send_dateend']));
													$ARRAYHOUR[$hour]=array("Jumlah Karyawan"=>count($Jumlah_employee),"Cut Off"=>$cutoffemp,"Type"=>$D_emp['send_process'],"Jam"=>substr($D_emp['send_date'],11,8),"Oleh"=>$D_emp['send_by']);
													$tmp_send_date="";
													$tmp_dpt="";
													
													for($pecah_emp=0;$pecah_emp<count($Jumlah_employee);$pecah_emp++){
														$dpt=CariDept($Jumlah_employee[$pecah_emp]);
														$arrcountemp[$D_emp['idx_data']][$dpt][$Jumlah_employee[$pecah_emp]][$D_emp['send_date']]=array("a"=>"ada");
														
														// echo "591 ->".$Jumlah_employee[$pecah_emp]."-->".$tmp_send_date."-->".$tmp_dpt."<br/>";
														if($tmp_dpt<>$dpt || ($tmp_dpt==$dpt && $tmp_send_date<>$D_emp['send_date'])){
															// echo "590 => if(".$tmp_dpt."<>".$dpt ."|| (".$tmp_dpt."==".$dpt ."&&". $tmp_send_date."<>".$D_emp['send_date'].")){ <br/>";
															$COMPILE_ALL=count($Jumlah_employee)."+_+". $cutoffemp ."+_+".$D_emp['send_date']."+_+".$dpt."+_+".$D_emp['idx_data']."+_+".$D_emp['send_by']."+_+".$D_emp['send_process']."+_+".$D_emp['cat_emp']."%_%".$COMPILE_ALL;
														}
														$tmp_send_date=$D_emp['send_date'];
														$tmp_dpt=$dpt;
													}
												}
												$pecah_compile_all=explode("%_%",$COMPILE_ALL);
												$arr_compile_all=array_unique($pecah_compile_all);
												$arr_compile_all2=array_keys($arr_compile_all);
												$jumlah_pecah_hour=count($pecah_hour) - 1;
												$jumlah_compile_all=count($arr_compile_all) - 1;
												
												for($row_hour=0;$row_hour<$jumlah_compile_all;$row_hour++){
													// echo $arr_compile_all[$arr_compile_all2[$row_hour]]."<br/>";
													$pecah_compile=explode("+_+",$arr_compile_all[$arr_compile_all2[$row_hour]]);
													// echo count($arrcountemp[$pecah_compile[4]][$pecah_compile[3]])."<br/>";
													// echo count($arrcountemp["20210310103305admin"]["GD2,GUDANG 2"]);
														?>
															<Tr>
																<td align="center">
																									
																</td>
																<td align="center" colspan="2">
																	<a href="attendance_report.php?menu=rptalogsendpayrolldetailtsarpt.php&datepicker3=<?php echo $pecah_compile[2];?>&dept=<?php echo $pecah_compile[3];?>" target="_blank">
																		<?php
																		echo count($arrcountemp[$pecah_compile[4]][$pecah_compile[3]]);
																		?>
																	</a>
																</td>
																<td align="center" colspan="3">
																	<?php
																		echo $pecah_compile[1];
																	?>
																</td>
																<td align="center" colspan="3">
																	<?php
																		
																		if($pecah_compile[6]=="1"){
																			echo "Salary Slip";
																		}elseif($pecah_compile[6]=="2"){
																			echo "THR";
																		}elseif($pecah_compile[6]=="3"){
																			echo "Bonus";
																		}elseif($pecah_compile[6]=="4"){
																			echo "Overtime";
																		}
																	?>
																</td>
																<td align="center" colspan="3">
																	<?php
																		list($compile_deptid,$compile_deptname)=explode(",",$pecah_compile[3]);
																		echo $compile_deptname;
																	?>
																</td>
																<td align="center" colspan="3">
																	<?php
																		echo $pecah_compile[7];
																	?>
																</td>
																<td align="center" colspan="3">
																	<?php
																		echo substr($pecah_compile[2],11,8);
																	?>
																</td>
																<td align="center" colspan="3">
																	<?php
																		echo $pecah_compile[5];
																	?>
																</td>
															</tr>
														<?php
													// }
												}
												?>
											</tr>
											<tr>
												<td colspan="19"><hr/></td>
											</tr>
											<?php
											}
											?>
												<tr style="position:fixed; top:30px; left:750px;">
													<!--<Td colspan="2">Jumlah Record : </td>
													<td><?php echo $i;?></td>-->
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