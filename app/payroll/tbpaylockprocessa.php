<?php
include "function_file/function_getsys.php";
include "function_file/function_paging.php";
require("function_file/function_getcomponent.php");
require("function_file/function_convertmoney.php");
require("function_file/function_crypt.php");
require("function_file/function_Pembulatan.php");
// require ("function_file/function_cutoff.php");

getSystem();
//buat dapetin company
$companyid = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys
//============================	

// Akhir Pendefinisian tgl
$ArrComp = Cek_Access_Comp($keico_username);
if (!empty($companyid)) {
	$query_company = " and companyid='$companyid'";
}

$valuemenu = "tbpaylockprocessa.php";
$fndmenu = intval(array_search($valuemenu, $arrmenu));
$hal = "Payroll Lock Process";

$myurls = explode("/", $_SERVER["PHP_SELF"]);
$uris = explode("?", $myurls[count($myurls) - 1]);
$uri = $uris[0];

if ($arrmenuread[$fndmenu] != "c") {
	echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
	exit();
}

$now = date("Y-m-d H:i:s");
$username = getMyCookies("keico_username");
$load = "onLoad='changePeriode();'";

$from_years2 = ((getMyCookies("from_years2") == "") ? date("Y") : getMyCookies("from_years2"));
$proc2 = 0;
if (!isset($_GET["action"])) {
	$_GET["action"] = "";
}

if (strtolower($_GET["action"]) == "findemp") {
	$findid = $_POST["findid"];
	$load = "onLoad='showFind(); changePeriode();'";
}
if ($_GET['action'] == 'selectmonth') {
	$divid = array();
	$category = $_GET['category'];
	$periode = $_GET['periode'];
	$from_month = $_GET['month'];
	$from_year = $_GET['year'];
	$process = $_GET['process'];
	$cutoff = $_GET['idx_cutoff'];
}

if ($_GET["action"] == "change") {
	clearMyCookies("from_years2");
	$proc2 = $_POST['proc2'];
	$category = str_replace("*", "", ($_POST['category']));
	$from_month = $_POST['from_month'];
	$from_years = $_POST['from_years'];
	$from_years2 = $_POST['from_years2'];
	$month_dump = $from_month;
	$years_dump = $from_years;
	$process = $_POST['process'];
	$category = $_POST['category'];

	if (isset($_POST['cutoff'])) {
		$cc = $_POST['cutoff'];
	}
	//$data['divisionid']=",".$data['divisionid'];
	//$divid=explode(",",$data['divisionid']);

	setMyCookies("from_years2", $from_years2);
}

if (isset($_POST['save'])) {
	// Pendefinisian variable dari data yang dikirim melalui form

	$category = str_replace("*", "", ($_POST['category']));
	$from_month = $_POST['from_month'];
	$from_years = $_POST['from_years'];
	$from_years2 = $_POST['from_years2'];
	$month_dump = $from_month;
	$years_dump = $from_years;
	$process = $_POST['process'];
	$category = $_POST['category'];
	$cc = '';
	if (isset($_POST['cutoff'])) {
		$cc = $_POST['cutoff'];
	}

	if (isset($_POST['periode'])) {
		$periode = $_POST['periode'];
	} else {
		$periode = '';
	}
	$type = $_POST['type'];
	$code = $_POST['code'];



	GetCuttOFF($from_years, $from_month, $process, $category, $cc);

	$datepicker = $cut1; //date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2 = $cut2; //date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));

	$to_month = substr($datepicker2, 5, 2);
	// Pendefinisian tanggal pemrosessan
	// $year_process=substr($datepicker2, 0, 4) + 0;
	// $month_process=substr($datepicker2, 5, 2) + 0;
	// $day_process=substr($datepicker2, 8, 2) + 0;

	if ($code <> "") {
		//masukkan datanya ke tabel
		$str = "SELECT * FROM `tbpaylockprocessa` where `category`='$category' and `periode`='$periode' 
			and `month_periode`='$monthprocesssal' and `year_periode`='$yearprocesssal' 
			and `datefr`='$cut1' and `datetl`='$cut2' and `process`='$process'" . $query_company;

		// echo $str."<br>";
		$cek = sql_query($str);
		// echo $str;exit;
		$data = sql_fetch_array($cek, MYSQLI_ASSOC);
		if ($data) {
			//ada di update 				
			if (strtolower($data['type']) != strtolower($type)) {
				//cek codenya apakah sama?				
				if (decrypt($data['code']) == $code) {
					//lakukan delete
					$str = "DELETE FROM `tbpaylockprocessa` where `category`='$category' and `periode`='$periode' 
						and `month_periode`='$monthprocesssal' and `year_periode`='$yearprocesssal' and `code`='" . encrypt($code) . "'
						and `datefr`='$cut1' and `datetl`='$cut2' and `process`='$process'" . $query_company;
					// echo $str;
					sql_query($str);
				} else {
					$msg = "Sorry your code not same..";
				}
			} else {
				$msg = "The data has Already Lock..";
			}
		} else {
			if ($type == 2) {
				$msg = "No data for to UnLock";
			} else {
				if ($process == "4") {
					if ($category=="1,Staff"){
						$str = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` where `datestart`='$datepicker' and `dateend`='$datepicker2'";
					}else{	
						$str = "SELECT * FROM `tbpayprocessa_overtime` where `datestart`='$datepicker' and `dateend`='$datepicker2'";
					}
				} else {
					//cek dulu di tbpayprocessa kalau ada datanya baru bisa di lock, klo tidak ada ya tidak bisa
					$str = "SELECT * FROM `tbpayprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2'";
				}
				// echo $str."<br>";exit;
				//convert_query($str);
				$mys = sql_query($str);
				while ($d = sql_fetch_array($mys, MYSQLI_ASSOC)) {
					$empid = $d['empid'];
				}
				$cek = sql_num_rows($mys);
				if ($cek > 0) {
					$str = "INSERT INTO `tbpaylockprocessa`(category,periode,idx_cutoff,datefr,datetl,month_periode,year_periode,
					    process,type,code,updated,username,companyid)values('$category','$periode','$cc','$datepicker','$datepicker2',
						'$monthprocesssal','$yearprocesssal','$process','$type','" . encrypt($code) . "','$now','$username','$companyid')";
					sql_query($str);
					$msg = "Lock Finished..";
				} else {
					$msg = "No data Process and then cant lock the data..";
				}
			}
		}

		Log_User("Add/Update", $hal, "-----");
	} else {
		$msg = "Password cant empty...";
	}
}



// Pendefinisian tgl	
if (empty($from_month)) $from_month = date("m");
if (empty($from_years)) $from_years = date("Y");
?>
<html>

<head>
	<title>Payroll -> Process Lock Payroll</title>
	<?php echo $grabber; ?>
	<link rel="stylesheet" href="plugins/select2/select2.min.css">
	<script src="plugins/select2/select2.full.min.js"></script>
	<script language="javascript">
		function tanya() {
			var a = document.getElementById("category").value.replace(" ", "");
			var ty = document.getElementById("type").value;

			if (ty == 1) {
				b = "Lock";
			} else {
				b = "UnLock";
			}
			if (a != "") {
				if (confirm("Are you sure want to " + b + " process records ?!")) {
					return showWait();
				} else {
					return false;
				}
			} else {
				alert("Require is empty..");
				return false;
			}
		}

		function showWait() {
			var wait = document.getElementById("wait").style;
			var content = document.getElementById("content").style;
			var container = document.getElementById("container").style;
			wait.visibility = "visible";
			wait.top = "75px";
			content.visibility = "hidden";
			container.visibility = "hidden";
		}

		function showDefault() {
			document.getElementById("container").style.display = "block";
			document.getElementById("srcEMP").style.display = "block";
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

		function changePeriode() {
			var value = document.getElementById("category").value;
			var frame = document.getElementById("periode");
			if (value == "2,Daily") {
				frame.innerHTML = " &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";
			} else if (value == "") {
				frame.innerHTML = "<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";
			} else {
				frame.innerHTML = "";
			}
		}

		function changeBG(varID, varEvent) {
			var BG = document.getElementById(varID);

			if (parseInt(varEvent) == 1) {
				BG.style.background = "#F5F5F5";
			} else {
				BG.style.background = "#FFFFFF";
			}
		}

		function gotoLink(varLink) {
			window.location = varLink;
		}

		$(function() {
			$(".select2").select2();
		});
	</script>
</head>

<body id="content" <?php echo $load; ?>>
	<p class="title_top_content">Payroll Lock / Unlock</p>
	<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpaylockprocessa.php&action=change" runat="server" method="post">
		<div id="container">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Process Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<td width="123" height="27"><strong>Company</strong></td>
					<td width="713">
						<?php
						if (strtolower(getMyCookies("keico_username")) == "everyone") {
						?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $companyid; ?>" name="companyid" id="companyid" readonly="readonly" size="34" />
						<?php
						} else {
						?>
							<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
								<?php
								
								$comp = explode(",", $companyid);
								$i = 0;
								$sqlquery = "SELECT * FROM `tbtcompanya`";
								$Rquery = sql_query($sqlquery);
								while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
									$compName = $data['companyname'];
									$companys = $data['companyid'] . ',' . $data['companyname'];									
									$ya = (strtolower($companys) == strtolower($companyid)) ? "selected" : "";
									echo "<option value='$companys' $ya> $compName</option>";
									
								}
								?>
							</select>
						<?php
						}
						?>
					</td>
					<tr>
						<td width="123" height="27" scope="row"><strong>Category</strong></td>
						<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();">
								<option value="">==Select One==</option>
								<?php
								$arrcat = array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");

								for ($i = 1; $i <= count($arrcat); $i++) {
									$categoryid = $arrcat[$i];
									$ya = (strtolower($category) == strtolower($categoryid)) ? "selected" : "";
									echo "<option value=\"$categoryid\" $ya>$categoryid</option>";
								}
								?>
							</select> <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
						</td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Date</strong></td>
						<td><select class="textbox" name="from_month" onChange="frmPayroll.submit();">
								<?php
								for ($i = 1; $i <= 12; $i++) {
									if ($i == $from_month) $ya = "selected";
									else $ya = "";
									echo "<option value=\"$i\" $ya> " . date('F', mktime(0, 0, 0, $i, 1)) . "</option>";
								}
								?>
							</select class="textbox">
							<select class="textbox" name="from_years">
								<?php
								for ($i = 1995; $i <= date("Y") + 1; $i++) {
									if ($i == $from_years) $ya = "selected";
									else $ya = "";
									echo "<option value=\"$i\" $ya> $i</option>";
								}
								?>
							</select class="textbox"> </td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Process</strong></td>
						<td><select class="textbox" name="process" onChange="frmPayroll.submit();">
								<?php
								$processes = array(1 => "Salary Slip", "THR", "Bonus", "Overtime");
								for ($i = 1; $i <= 4; $i++) {
									$ya = ($process == $i) ? "selected" : "";
									echo "<option value=\"$i\" $ya> " . $processes[$i] . "</option>";
								}
								?>
							</select>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Cut OFF</strong></td>
						<td><select class="textbox" name="cutoff">
								<?php

								$qq = "SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years'";
								$RCek = sql_query($qq);
								while ($datac = sql_fetch_array($RCek, MYSQLI_ASSOC)) {
									$idx = $datac['idx_data'];
									$cc = date('d-M-Y', strtotime($datac['datefr'])) . " to " . date('d-M-Y', strtotime($datac['datetl']));
									$ya = ($cutoff == $idx) ? "selected" : "";
									echo "<option value=\"$idx\" $ya> " . $cc . "</option>";
								}
								?>
							</select>
					</tr>

					<tr>
						<td height="27" scope="row"><strong>Type</strong></td>
						<td><select class="textbox" name="type" id="type">
								<?php
								$type = array(1 => "Lock", "UnLock");
								for ($i = 1; $i <= 2; $i++) {
									$ya = ($type == $i) ? "selected" : "";
									echo "<option value=\"$i\" $ya> " . $type[$i] . "</option>";
								}
								?>
							</select class="textbox">
							--&gt;<strong>Password
								<input type="password" name="code" id="code">
							</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
			</div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box2">Locked Payroll List</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<table>
						<tr>
							<td width="42" height="27" scope="row"><strong>Year</strong></td>
							<td width="100"><select class="textbox" name="from_years2" onChange="frmPayroll.submit();">
									<?php
									for ($i = 1995; $i <= date("Y") + 1; $i++) {
										if ($i == $from_years2) $ya = "selected";
										else $ya = "";
										echo "<option value=\"$i\" $ya> $i</option>";
									}
									?>
								</select class="textbox">
							</td>

							<td width="42" height="27" scope="row"><strong>Process</strong></td>
							<td width="794">
								<select class="textbox" name="proc2" onChange="frmPayroll.submit();">
									<?php
									$processes = array(0 => "", "Salary Slip", "THR", "Bonus", "Overtime");
									for ($i = 0; $i <= 4; $i++) {
										$ya = ($proc2 == $i) ? "selected" : "";
										echo "<option value=\"$i\" $ya> " . $processes[$i] . "</option>";
									}
									?>
								</select class="textbox">
							</td>
						</tr>
					</table>
					<tr>
						<td colspan="2" scope="row"><?php
													$n = 0;
													$arrmonth = array(
														1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November',
														'December'
													);
													$arrprocess = array(1 => 'Salary Slip', 'THR', 'Bonus', 'Overtime');
													echo "<table border='1' cellpadding='0' cellspacing='0' style='border-collapse: collapse;'><tr bgcolor='#F3F3F3'>
			<th height='25' style='min-width: 200px; padding: 5px;'>Company</th>
			<th style='min-width: 105px; padding: 5px;'>Category</th>
			
			<th style='min-width: 75px; padding: 5px;'>Process</th>
			<th style='min-width: 75px; padding: 5px;'>CutOFF</th>
			<th style='min-width: 75px; padding: 5px;'>Month</th>
			<th style='min-width: 55px; padding: 5px;'>Year</th></tr>";
													if ($proc2 == 0) {
														$str = "SELECT * FROM `tbpaylockprocessa` where `year_periode`='$from_years2'" . $query_company . "  ORDER BY datetl DESC";//month_periode desc,year_periode asc";
													} else {
														$str = "SELECT * FROM `tbpaylockprocessa` where `year_periode`='$from_years2' and `process`='$proc2' " . $query_company . " ORDER BY datetl DESC";// order by month_periode desc,year_periode asc";
													}
													// echo $str."<br>";
													$sql = sql_query($str);
													while ($data = sql_fetch_array($sql, MYSQLI_ASSOC)) {
														$n++;
														$prd = $data['periode'] == "" ? "--" : $data['periode'];
														$month = $data['month_periode'];
														$proc = $data['process'];
														$cutoff = date('d-M-Y', strtotime($data['datefr'])) . " to " . date('d-M-Y', strtotime($data['datetl']));
														$link = "$uri?menu=tbpaylockprocessa.php&action=selectmonth&category=" . $data['category'] . "&periode=" . $data['periode'] . "&month=" . $month . "&year=" . $data['year_periode'] . "&process=" . $proc . "&idx_cutoff=" . $data['idx_cutoff'];
													?>
					<tr id="list<?php echo $n; ?>" onMouseOver="changeBG('list<?php echo $n; ?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n; ?>', 0)" onClick="gotoLink('<?php echo $link; ?>');">
						<?php
														echo "<td height='25' style='padding: 5px;'>$data[companyid]</td>
					<td style='padding: 5px;'>$data[category]</td>
					
					<td style='padding: 5px;'>$arrprocess[$proc]</td>
					<td style='padding: 5px;'>$cutoff</td>
					<td style='padding: 5px;'>$arrmonth[$month]</td>
					<td style='padding: 5px;'>$data[year_periode]</td>
				</tr>";
													}
													echo "</table>";
						?>&nbsp;</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2"></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" id="process" value="Process" onClick="return tanya();" class="button_add" />
							<input type="submit" name="clear" id="clear" value="Clear" class="button_delete" />
							<?php if (!empty($msg)) {
								echo "<script language='javascript'>alert('$msg');</script>";
							} ?>
							<br /><br />
							<span style="color:#F00; font-weight:bold;">* = Require</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</div>
		<?php printListEmp("frmPayroll"); ?>
	</form>
	<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>

</html>