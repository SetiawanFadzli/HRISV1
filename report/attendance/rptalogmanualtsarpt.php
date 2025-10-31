<?php
$_SESSION["countprocess"] = 0;

include "function_file/function_getsys.php";
include "function_file/function_paging.php";
include "function_file/function_processa_auto.php";
// include "function_file/function_processa.php";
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
	echo "<script>window.open('attendance_report.php?menu=rptalogmanualtsarpt.php','_blank');</script>";
}

if ($_POST['process']) {
	$start = microtime(true);

	// $empid = "200600071";

	$Arr_ex = explode(",", $_POST['txtContent']);
	$Arr_Uniq = array_unique($Arr_ex);
	$Juml_arr = max(array_keys($Arr_Uniq));

	// echo "43 =>".$Juml_arr."<br/>";
	$emp_arr = "(";
	for ($AA = 1; $AA <= $Juml_arr; $AA++) {
		if ($emp_arr <> "(") {
			$emp_arr .= ",";
			$ngy_arr .= "_";
		}
		$empid = trim($Arr_Uniq[$AA]);
		$emp_arr .= "'" . $empid . "'";
		$ngy_arr .= $empid;
	}
	$emp_arr .= ")";

	$empid = $Arr_Uniq[$AA];

	// $empid = str_replace("*", "", $_POST['empid']);
	$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);
	$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);

	if (($_POST['datepicker'] == "") && ($_POST['datepicker2'] == "")) {
		$datepicker = getMyCookies("datepicker");
		$datepicker2 = getMyCookies("datepicker2");
	} else {
		$datepicker = $_POST['datepicker'];
		$datepicker2 = $_POST['datepicker2'];

		setMyCookies("datepicker", $datepicker);
		setMyCookies("datepicker2", $datepicker2);
	}

	if ($empid <> "") {
		$whj = " AND `empid`='$empid'";
	} else {
		$whj = "";
	}

	
	// $SQ="delete from `rpt_dailytsa_fix` where `datem` between '$datepicker' and '$datepicker2'".$whj;
	// sql_query($SQ);
	$PROC = "";
	$PROC2 = "";
	getLockAtt($datepicker);

	if ($Lock == 0) {
		$PROC = "1";
	} else {
		$PROC = "";
	}

	getLockAtt($datepicker2);

	if ($Lock == 0) {
		$PROC2 = "1";
	} else {
		$PROC2 = "";
	}

	// echo "105=>".$PROC;

	if ($PROC == "1" && $PROC2 == "1") {
		ExecuteData("daily");
		//exit;
		$end = microtime(true);
		$time = $end - $start;

		// $FF="insert into `tbinfomanuala` (`data`,`datefr`,`datetl`,`username`, `datetime`) VALUES ('$ngy_arr', '$datepicker', '$datepicker2', '".getMyCookies('keico_username')."', '".date('Y-m-d H:i:s')."')";

		// echo "105 =>".$FF."<br/>";
		// exit;

		sql_query("insert into `tbinfomanuala` (`data`,`datefr`,`datetl`,`username`, `datetime`) VALUES ('$ngy_arr', '$datepicker', '$datepicker2', '" . getMyCookies('keico_username') . "', '" . date('Y-m-d H:i:s') . "')");

		// $msg="Proses absensi memakan waktu sebanyak <u>" . round($time, 3) . "</u> microseconds.";
	} else {
		echo "<script type='text/javascript'>alert('Empid  Cannot Delete, Attendance has been locked (".$DATEFRLOCK." S/D ".$DATETLLOCK.")');</script>";
	}
	//exit;
	// echo "<script type='text/javascript'>alert('Process Success');document.location.href='?menu=tbaprocessa.php'</script>";
	echo "<script language='javascript'>alert('Save process success');</script>";
} else if ($_POST["clear"]) {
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

	// echo "74 =>".$divisionid."<br/>";
	// echo "75 ->".$empid."<br/>";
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
			url: "app/attendance/loadDataLogManualProses.php",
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

	/*function inptotext(varCount){
		var OldText=$('#txtContent').val().trim();
		 	
		for (i=1;i<=varCount;i++){
			var chk = document.getElementById("empid_up"+i).value;	
			var box=document.getElementById("active_p("+i+")").checked;
			
			
			if (box == true){
				var CHK2=OldText + "," + chk;
				$('#txtContent').val(CHK2);
			}
		}
	}*/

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
					// $('#'+varObj+"("+i+")").trigger('click');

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
	<p class="title_top_content">Log Attendance Process</p>

	<form method="POST" action="<?php echo $uri; ?>?menu=tbaprocessa.php" name="frmTAS">
		<div id='container' style="float:left">

			<!--<div style="float:left; width:500px;">-->
			<frame>
			
				<div >
					

					Filter &nbsp;&nbsp;
					Year :
					<select onChange="keyUp()" id="filterdiv">
						<option></option>
						<?php
						
						FOR($k=date("Y")-2;$k<=date("Y");$k++){
						?>
							<option value="<?php echo $k; ?>"><?php echo $k; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Month :
					<select onChange="keyUp()" id="dptFilter">
						<option></option>
						<?php
						$ARR_MONTH=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
						
						for($j=1;$j<=11;$j++) {
							$month=$ARR_MONTH[$j];
						?>
							<option value="<?php echo $j; ?>"><?php echo $month; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Date :
					<select onChange="keyUp()" id="filtercat">
						<option></option>
						<?php
						
						for ($i = 1; $i <= 31; $i++) {
							
						?>
							<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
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
							<div class="tableFixHead" id="tbodymytable2">

							</div>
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
	<form name="frmsearch" action="<?php echo $uri; ?>?menu=tbaprocessa.php&action=findemp" method="post">
		<?php printListEmp("frmsearch"); ?>
	</form>
	<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>