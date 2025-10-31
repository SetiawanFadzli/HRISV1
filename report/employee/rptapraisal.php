<style>
	.hide-row {
		display: none;
	}

	.show-row {
		display: table-row
	}
</style>
<?php

error_reporting(0);
include "function_file/function_getsys.php";
include "function_file/function_paging.php";

global $process;
getSystem();
set_time_limit(0);
ini_set('memory_limit', '-1');


//buat dapetin company
$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys
$myurls = explode("/", $_SERVER["PHP_SELF"]);
$uris = explode("?", $myurls[count($myurls) - 1]);
$uri = $uris[0];
//============================

if(!isset($_POST["empid"])){
	$_POST['empid']='';
}

$empid = str_replace("*", "", $_POST["empid"]);

$load = "onLoad='changePeriode()'";

if (strtolower($_GET["action"]) == "findemp") {
	$findid = $_POST["tfind"];

	$load = "onLoad='showFind(); changePeriode();'";
} else if (strtolower($_GET["action"]) == "selected") {
	$empid = $_GET["empid"];
	$from_month = $_POST["from_month"];
	$from_years = $_POST["from_years"];
	$category = $_POST["category"];
	$deptid = $_POST['deptid'];
	$titleid = $_POST['titleid'];
	$companyid = $_POST['companyid'];
	$page = 1;
} else if ($_GET['action'] == "change" || $_POST['view'] ) {
	$empid = $_POST["empid"];
	$from_years = $_POST["from_years"];
	$category = $_POST["category"];


	$deptid = $_POST['deptid'];
	$titleid = $_POST['titleid'];
	$companyid = $_POST['companyid'];
	$process = $_POST['process'];
	


	if ($_POST['view']) {
		echo "<script>window.open('$uri?menu=rptapraisalrpt.php&empid=$empid&year=$from_years&deptid=$deptid&posid=$titleid&category=$category','_blank');</script>";
	}

	
} else {
	$deptid = getMyCookies('deptidpay');
	$titleid = getMyCookies('titleidpay');
	$date_slip = getMyCookies("date_payslip");
	$category = getMyCookies("categorypay");

	$from_month = substr($date_slip, 5, 2);
	$from_years = substr($date_slip, 0, 4);

}


if ($empid != '*' and $empid != '') {
	$query = "select * from `tbempinfa` where `empid`='$empid'";
	$sql = sql_query($query);
	$r = sql_fetch_array($sql, MYSQLI_ASSOC);
	$name = $r['firstname'];
	$name .= (!empty($r['midname'])) ? " " . $r['midname'] : "";
	$name .= (!empty($r['lastname'])) ? " " . $r['lastname'] : "";
	$deptid = $r['deptid'];
	$titleid = $r['titleid'];
	$category = $r['empcatid'];
}

if (strtolower($keico_username) == "everyone") {
	$empid = getMyCookies("keico_empid");
	$query = "SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql = sql_query($query);
	$r = sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name = $r['firstname'];
	$name .= (!empty($r['midname'])) ? " " . $r['midname'] : "";
	$name .= (!empty($r['lastname'])) ? " " . $r['lastname'] : "";
	$companyids = $r['companyid'];
	$companyid = $r['companyid'];
	$divisionid = $r['divisionid'];
	$deptid = $r['deptid'];
	$titleid = $r['titleid'];
}
if (empty($empid)) {
	$empid = "*";
	$name = "*";
}
if (empty($from_month)) $from_month = date("m");
if (empty($from_years)) $from_years = date("Y");

$ArrComp = Cek_Access_Comp($keico_username);
$ArrDiv = Cek_Access_Div($keico_username);
$ArrDept = Cek_Access_Dept($keico_username);
$ArrTitle = Cek_Access_Title($keico_username);
if (!empty($companyids)) {
	$companyid = $companyids;
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Attendance -> Appraisal Performance</title>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
	<script type="text/javascript" src="js/jquery351.min.js"></script>
	<script type="text/javascript" src="js/bootstrap341.min.js"></script>
	<?php 
	$grabber= setScriptPayroll();
	echo $grabber;
	?>
	<script language="javascript">
		//tabel lookup employee
		$(function () {			
			$('#lookup').DataTable({
				"order": [[ 1, "asc" ]]
				}
			);
		});
		//lookup
		$(document).on('click', '.pilih', function (e) {
			// alert('Tes');
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');
			document.getElementById("deptid").value=$(this).attr('dept');
			document.getElementById("titleid").value=$(this).attr('postid');
			document.getElementById("category").value=$(this).attr('empcatid');
			$('#myModal').modal('hide');
		});
		//lookup

		function changeBG(varID, varEvent) {
			var IDBG = document.getElementById(varID);

			if (parseInt(varEvent) == 1) {
				IDBG.style.background = "#F5F5F5";
			} else {
				IDBG.style.background = "#FFFFFF";
			}
		}

		function showWait() {
			var wait = document.getElementById("wait").style;
			var container = document.getElementById("container").style;
			wait.display = "block";
			wait.top = "75px";
			container.display = "none";
		}

		function showBack() {
			var wait = document.getElementById("wait").style;
			var container = document.getElementById("container").style;
			wait.display = "none";
			container.display = "block";
		}

		function showDefault() {
			document.getElementById("container").style.display = "block";
			document.getElementById("srcEMP").style.display = "none";
			document.getElementById("wait").style.display = "none";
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
	</script>
</head>

<body id="content" <?php echo $load; ?>>
	<p class="title_top_content">Appraisal Performance Report</p>
	<form name="frmAtt" action="<?php echo $uri; ?>?menu=rptapraisal.php&action=change" method="post">
		<div id='container'>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Employee ID</strong></td>
						<td width="713">
							<?php
							if (strtolower($keico_username) != "everyone") {
							?>
								<input id="empid" name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
								<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
								<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
							<?php
							} else {
							?>
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
							<?php
							}
							?>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name; ?>" style="background:#FFF">
						</td>
					</tr>
					<tr>
						<td height="27" valign="middle"><strong>Company</strong></td>
						<td>
							<?php
							if (strtolower($keico_username) == "everyone") {
							?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
							<?php
							} else {
							?>
								<select name="companyid" id="companyid" onChange="frmAtt.submit();">
									<?php
									$comp = explode(",", $companyids);

									/*if (!empty($companyids)){
												$query="SELECT * FROM `tbtcompanya` where `companyid`='$comp[0]'";
											}else{*/
									$query = "SELECT * FROM `tbtcompanya`";
									/*echo "<option value=\"\" >*</option>";
											}*/
									$Rquery = sql_query($query);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$compName = $data['companyname'];
										$companys = $data['companyid'] . ',' . $data['companyname'];										
										$ya = (strtolower($companys) == strtolower($companyid)) ? " selected" : "";
										echo "<option value='$companys'{$ya}>$compName</option>";
										// }
									}
									?>
								</select>
							<?php
							}
							?>
						</td>
					</tr>
					<?php
					if (getMyCookies("keico_username") <> "everyone") {
					?>
						<tr>
							<td height="27" valign="middle"><strong>Department</strong></td>
							<td>
								<select name="deptid" id="deptid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
									$Rquery = sql_query($sqlquery);
									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$key = $data['deptid'] . ',' . $data['deptname'];

										$ya = (strtolower($key) == strtolower($deptid)) ? " selected" : "";

										echo "<option value='$key'{$ya}>$key</option>";
									}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Position</strong></td>
							<td>
								<select name="titleid" id="titleid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
									$Rquery = sql_query($sqlquery);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$key = $data['positionid'] . ',' . $data['descr'];
										$ya = (strtolower($key) == strtolower($titleid)) ? " selected" : "";
										echo "<option value='$key'{$ya}>$key</option>";
									}
									?>
								</select>
							</td>
						</tr>
					<?php
					}
					?>
					<tr>
						<td width="123" height="27" scope="row"><strong>Category</strong></td>
						<td width="713"><select name="category" id="category">
								
								<option value="">*</option>
								<?php
								$arrcat = array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
								for ($i = 1; $i <= count($arrcat); $i++) {
									$categoryid = $arrcat[$i];
									$ya = (strtolower($category) == strtolower($categoryid)) ? "selected" : "";
									echo "<option value=\"$categoryid\" $ya>$categoryid</option>";
								}
								?>
							</select>							
						</td>
					</tr>

				
					<tr>
						<td height="27" scope="row"><strong>Date</strong></td>
						<td>							
							<select class="textbox" name="from_years">
								<?php
								for ($i = 2018; $i <= date("Y") + 1; $i++) {
									if ($i == $from_years) $ya = "selected";
									else $ya = "";
									echo "<option value=\"$i\" $ya> $i</option>";
								}
								?>
							</select class="textbox">
						</td>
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
							<input type="submit" name="view" id="view" class="button_add" value="View Report" />							
							<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptapraisal.php';">
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</div>
		
		
		
		
		
		<!-- Modal -->
		<div class="modal fade" id="myModal" role="dialog">
    		<div class="modal-dialog" style="width:800px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Look UP Employee</h4>
					</div>

					<div class="modal-body">
						<table id="lookup" class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>

										<td><?php 
											$post=explode(",",$key['positionid']);
											echo $post[1]; ?>
										</td>
										
										<td><?php 
											$empc=explode(",",$key['empcatid']);
											echo $empc[1]; ?>
										</td>			
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>  
					</div>


					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				  </div>
			</div>
		</div>
		<!--- end modal -->
		
		
		
		
	</form>
	<!-- <span style="color:red;">
	* For Demo, January and February.
</span> -->
	<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptapraisal.php&action=findemp" method="post">
		<?php printListEmp("frmsearch"); ?>
	</form>
	<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>

</html>