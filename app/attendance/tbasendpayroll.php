<?php
//ob_end_clean();
$_SESSION["countprocess"] = 0;

include "function_file/function_getsys.php";
include "function_file/function_paging.php";
include "function_file/function_history.php";
include "function_file/function_getcomponent.php";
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

$from_years = ((getMyCookies("from_years") == "") ? date("Y") : getMyCookies("from_years"));
$from_years2 = ((getMyCookies("from_years2") == "") ? date("Y") : getMyCookies("from_years2"));
// Pendefinisian tgl	
if (empty($from_month)) $from_month = date("m");
if (empty($from_years)) $from_years = date("Y");

$proc2 = 0;
if ($_GET["action"] == "change") {			
	
	$category = str_replace("*", "", ($_POST['category']));
	$from_month = $_POST['from_month'];
	$from_years = $_POST['from_years'];
	$from_years2 = $_POST['from_years2'];
	$month_dump = $from_month;
	$years_dump = $from_years;
	$process = $_POST['process'];
	$category = $_POST['category'];
	$stsemp= $_POST['stsemp'];
	$filtercat=$category;

	
	if (isset($_POST['cutoff'])) {
		$cutoff = $_POST['cutoff'];
	}	
}

if ($_POST['processp']=="Send To Payroll") {	
	$start = microtime(true);

	//cek jika ada yg proses tahan, jika tidak simpen log dulu
	$adax=0;
	$s="Select * from `tbinfomanuala` WHERE id=1";
	$mys = sql_query($s);
	$r = sql_fetch_array($mys, MYSQLI_ASSOC);
	if ($r){
		$adax=1;
		$usrx=$r['username'];
		$dtstartx=$r['dtstart'];
		echo "<script type='text/javascript'>alert('Proses Sedang digunakan oleh Username (".$usrx." mulai ".$dtstartx."), Tunggu Proses ini selesai dulu !!');</script>";
	}else{

		// $empid = "200600071";
		$category = str_replace("*", "", ($_POST['category']));
		$from_month = $_POST['from_month'];
		$from_years = $_POST['from_years'];
		$from_years2 = $_POST['from_years2'];
		$month_dump = $from_month;
		$years_dump = $from_years;
		$process = $_POST['process'];
		$category = $_POST['category'];
		$stsemp= $_POST['stsemp'];
		

		if (isset($_POST['cutoff'])) {
			$cutoff = $_POST['cutoff'];
		}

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
			$empid = $Arr_Uniq[$AA];
			
			$emp_arr .=  "'".trim($empid)."'";		
			$ngy_arr .= $empid;
		}
		$emp_arr .= ")";
		$empid = $emp_arr;

		if ($category=='' || $empid=="()"){//jika belum di setting maka jangan di proses
			if ($category==''){
				echo "<script language='javascript'>alert('Please select Category');</script>";	
			}elseif($empid=="()"){
				echo "<script language='javascript'>alert('Please select User want to send');</script>";		
			}
					
		}else{
			// $empid = str_replace("*", "", $_POST['empid']);
			$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['filterdiv']);
			$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['dptFilter']);
			$filtercat =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['filtercat']);

			GetCuttOFF($from_years,$from_month,$process,$category,$cutoff);
			GetLock_Payroll($cut1,$cut2,$process,'',$category);//baca lock payroll
				
			if ($field_lock_pay > 0){	
				echo "<script language='javascript'>alert('Cant Send Data because data payroll has been Locked..');</script>";
				$msg="Can't Process because data has been Locked";
			}else{
				//processnya disini
				//echo "EMPID ".$empid."<br>";
				if (file_exists('errorsendpayroll.txt')) {
					unlink('errorsendpayroll.txt');
				}
				
				global $datacutoff;
				cek_susulan_Overtime_by_cuttoff("1", $empid, $cut1, $cut2,'sendatt');

				$cekdata="delete from rpt_dailytsa_fix_payroll where empid IN ".$empid." and datem between '".$cut1."' and '". $cut2."'".$datacutoff;		
				//echo $cekdata."<br>";
				$Rcek = sql_query($cekdata);

				
				

				$sqlquery="INSERT INTO rpt_dailytsa_fix_payroll select * from rpt_dailytsa_fix where empid IN ".$empid." and datem between '".$cut1."' and '".$cut2."'".$datacutoff;	
				echo $sqlquery;//die;
				$Rcek = sql_query($sqlquery);

				//buat lognya 
				$idx_data=date('YmdHis').getMyCookies('keico_username');
				$divid=explode(",",$divisionid);	
				$depid=explode(",",$deptid);
				$catid=explode(",",$category);

				$empid=substr($empid,1,strlen($empid));	
				$empid=substr_replace($empid,'',strlen($empid)-1);	

				//echo "awal ".$empid."<br>";
				$empid=explode("'",$empid);
				$empidx="";
				for ($i=1;$i<=count($empid);$i++){
					//echo "cek idx ".$i." nilai ".$empid[$i]."<br>";
					/*if ($i>1){
						$empidx.=",";	
					}*/
					$empidx.=$empid[$i];
					//echo "list ".$empidx."<br>";
				}
				
				$monthp=$from_month."-".$from_years;
				$updatelog="insert into tbalogsendpayroll(`idx_data`,`division`,`deptid`,`send_process`,`send_month`,`cat_emp`,`empid`,`send_datestart`,`send_dateend`,`send_date`,`send_by`) values('".$idx_data."','".$divid[1]."','".$depid[1]."',
				'".$process."','".$monthp."','".$catid[1]."','".$empidx."','".$cut1."','".$cut2."','".date('Y-m-d H:i:s')."','".getMyCookies('keico_username')."')";
				//echo $updatelog;die;
				sql_query($updatelog);

				$_POST['txtContent']="";

				$end = microtime(true);
				$time = $end - $start;
				
				if($adadataerror=='1'){
					echo "<script>window.open('errorsendpayroll.txt','_blank');</script>";			
				}
				echo "<script language='javascript'>alert('Send Data Attendance finished');</script>";
				$filtercat=$category;
			}
			
		}
		
	} // gak tahan deh
	
} else if ($_POST["clear"]) {
	$empid = "*";
	$name = "*";
	$deptid = "";
	$divisionid = "";
}elseif ($_POST['view']) {
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$start = microtime(true);
	$Arr_ex = explode(",", $_POST['txtContent']);
	$Arr_Uniq = array_unique($Arr_ex);
	$Juml_arr = max(array_keys($Arr_Uniq));
	$emp_arr = "(";
	for ($AA = 1; $AA <= $Juml_arr; $AA++) {
		if ($emp_arr <> "(") {
			$emp_arr .= ",";
			$ngy_arr .= "_";
		}
		$empid = $Arr_Uniq[$AA];
		
		$emp_arr .=  "'".$empid."'";		
		$ngy_arr .= $empid;
	}
	$emp_arr .= ")";
	$empid = $emp_arr;
	
	
	$category = str_replace("*", "", ($_POST['category']));
	$from_month = $_POST['from_month'];
	$from_years = $_POST['from_years'];
	$from_years2 = $_POST['from_years2'];
	$month_dump = $from_month;
	$years_dump = $from_years;
	$process = $_POST['process'];
	$category = $_POST['category'];
	
	
	
	if (isset($_POST['cutoff'])) {
		$cutoff = $_POST['cutoff'];
	}

	if ($category=='' || $empid=="()"){//jika belum di setting maka jangan di proses
		if ($category==''){
			echo "<script language='javascript'>alert('Please select Category');</script>";	
		}elseif($empid=="()"){
			echo "<script language='javascript'>alert('Please select User want to send');</script>";		
		}
				
	}else{
		GetCuttOFF($from_years,$from_month,$process,$category,$cutoff);

		// $empid = str_replace("*", "", $_POST['empid']);
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);

		
		$startdate=$cut1;
		$enddate=$cut2;
		$txtContent=$_POST['txtContent'].">_<".$startdate.">+<".$enddate;
		
		
		if(!file_exists("empid_report_payroll_".$keico_username.".txt")){
			$fh = fopen("empid_report_payroll_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_report_payroll_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script>window.open('$uri?menu=rptadailytsarpt_pdf_payroll.php&datepicker=$startdate&datepicker2=$enddate','_blank');</script>";
	}	
}elseif(isset($_POST['viewerror'])){	
	if (file_exists('errorsendpayroll.txt')) {
		unlink('errorsendpayroll.txt');
	}
	$adadataerror=0;

	$category = str_replace("*", "", ($_POST['category']));
	$from_month = $_POST['from_month'];
	$from_years = $_POST['from_years'];
	$from_years2 = $_POST['from_years2'];
	$month_dump = $from_month;
	$years_dump = $from_years;
	$process = $_POST['process'];
	$category = $_POST['category'];

	if (isset($_POST['cutoff'])) {
		$cutoff = $_POST['cutoff'];
	}

	
	$Arr_ex = explode(",", $_POST['txtContent']);
	$Arr_Uniq = array_unique($Arr_ex);
	$Juml_arr = max(array_keys($Arr_Uniq));
	$emp_arr = "(";
	for ($AA = 1; $AA <= $Juml_arr; $AA++) {
		if ($emp_arr <> "(") {
			$emp_arr .= ",";
			$ngy_arr .= "_";
		}
		$empid = $Arr_Uniq[$AA];
		
		$emp_arr .=  "'".$empid."'";		
		$ngy_arr .= $empid;
	}
	$emp_arr .= ")";
	$empid = $emp_arr;

	

	if ($category=='' || $empid=="()"){//jika belum di setting maka jangan di proses
		if ($category==''){
			echo "<script language='javascript'>alert('Please select Category');</script>";	
		}elseif($empid=="()"){
			echo "<script language='javascript'>alert('Please select User want to send');</script>";		
		}
	}else{
		GetCuttOFF($from_years,$from_month,$process,$category,$cutoff);
	
		$startdate=$cut1;
		$enddate=$cut2;
		
		$str="select  empid,datem from rpt_dailytsa_fix_payroll where empid in ".$empid." and datem between '".$startdate."' and '".$enddate."' order by empid asc,datem asc";	
		$cek = sql_query($str);
		while($r = sql_fetch_array($cek, MYSQLI_ASSOC)){
			$empidisi[$r['empid']][$r['datem']][]='1';	
		}

		//echo $empid1;die;		
		//echo "awal ".$empid."<br>";
		$empid=explode("'",$empid);
		$empidx="";
		for ($i=1;$i<=count($empid);$i++){
			$empidx.=$empid[$i];
		}

		$empid=substr($empidx,1,strlen($empidx));	
		$empid=substr_replace($empidx,'',strlen($empidx)-1);	

		
		$arr_empid=explode(",",$empid);
		//print_r($arr_empid);
		//echo "<br><br>";
		// Loop between timestamps, 1 day at a time 
		$startTime = strtotime($datepicker); 
		$endTime = strtotime($datepicker2); 
		$fnd=0;
		do {		
			$dd=date('Y-m-d',$startTime);
			for ($ij=0;$ij<count($arr_empid);$ij++){			
				$UID=$arr_empid[$ij];
				//$UID=substr_replace($UID,'',strlen($UID)-1);	
				//echo "CEK ".$UID." TGL ".$dd."<br>";
				if(!isset($empidisi[$UID][$dd])){
					$empidisi[$UID][$dd]="";
				}
				$fnd = $empidisi[$UID][$dd]; 
				if ($fnd==0){					
					$adadataerror='1';					

					$content = "Empid ".$UID." DATE ".date('Y-m-d',$startTime)." NOT FOUND IN REPORT ATTENDANCE";								
					$fh = fopen("errorsendpayroll.txt", 'a');
					fwrite($fh,"\n". $content);
					fclose($fh);			
				}
			}
			$startTime = strtotime('+1 day',$startTime); 
		} while ($startTime <= $endTime); //tanggal
		
		if($adadataerror=='1'){
			echo "<script>window.open('errorsendpayroll.txt','_blank');</script>";			
		}else{
			echo "<script language='javascript'>alert('Not Found Error, Please process Payroll..');</script>";
		}
	}
}elseif($_POST['viewsend']){
		echo "<script>window.open('attendance_report.php?menu=rptalogsendpayroll.php','_blank');</script>";	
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

<?php //$grabber= setScriptPayroll();
echo $grabber;
?>

<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>


<link rel="stylesheet" href="plugins/select2/select2.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<script src="plugins/select2/select2.full.min.js"></script>
<script type="text/javascript" src="vendor/notify.js"></script>
<script type="text/javascript" src="vendor/notify.min.js"></script>





<script language="javascript">
	$(function() {
		$(".select2").select2();
		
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

		$("#datestart").datepicker({
			changeYear: true,
			changeMonth: true,
			dateFormat: 'yy-mm-dd'
		});
		$("#datestart").datepicker("option", "showAnim", "slideDown");

		$("#dateend").datepicker({
			changeYear: true,
			changeMonth: true,
			dateFormat: 'yy-mm-dd'
		});
		$("#dateend").datepicker("option", "showAnim", "slideDown");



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
		var process = $("#process").val().trim();
		var cutt_off = $("#cutoff").val();
		var sts_emp = $("#stsemp").val();
		
	
		var txt = $('#txtContent').val().trim();

		$.ajax({
			type: "POST",
			url: "app/attendance/loadDataSendPayroll2.php",
			data: "filterdiv=" + filterdiv + "&dptFilter=" + dptFilter + "&filtercat=" + filtercat + "&txtarea=" + txt+ "&process=" + process+ "&cutoff=" + cutt_off+ "&stsemp=" + sts_emp,
			success: function(data) {
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}

	$(document).on( "click","#btndeletepr", function() {	
		$("#myModal").modal('show');	
		$('.modal-title').html("Delete attendance from Payroll");		
		
		
		$("#empidselect").select2('val', '');
		$("#del_start").val("");
		$("#del_end").val("");	
		$("#del_reason").val("");	
		$("#empidselect").focus();		
	});

	$(document).on( "click","#btn_del", function() {			
		var del_startdate=$("#del_start").val();	
		var del_enddate=$("#del_end").val();	
		var del_reason=$("#del_reason").val();
		var empid =$("#empidselect").val();
		
		if (empid=='' || empid==null){
			$.notify("Please fill Employee want to delete!", "warn");
			$("#empidselect").focus();
			return false;
		}

		if (del_startdate==''){
			$.notify("Please fill Start date!", "warn");
			$("#del_startdate").focus();
			return false;
		}
		if (del_enddate==''){
			$.notify("Please fill End date!", "warn");
			$("#del_end").focus();
			return false;
		}
		if (del_reason==''){
			$.notify("Delete reason can't Empty!", "warn");
			$("#del_reason").focus();
			return false;
		}

		if (del_startdate>del_enddate){
			$.notify("Start date and end date cant smaller!", "warn");
			$("#del_end").focus();
			return false;
		}
		

		var value = {			
			empid:empid,
			del_startdate:del_startdate,
			del_enddate:del_enddate,
			del_reason:del_reason,
			method : "delete_empid_payroll"
		};
		$("#btn_del").prop('disabled', true);		
		$.ajax(
		{
			url : "app/attendance/tbasendpayroll_delete.php",
			type: "POST",
			data : value,
			success: function(data, textStatus, jqXHR)
			{
			$("#btn_del").prop('disabled', false);			
			var data = jQuery.parseJSON(data);			
				if(data.result == true){
					$.notify("Data deleted","success");					
					$("#myModal").modal('hide');
				}else{
					$.notify("Failed : "+data.error,"error");						
					$("#myModal").modal('hide');
				}
			
			},
			error: function(jqXHR, textStatus, errorThrown)
			{
			$("#btn_del").prop('disabled', false);
			
			}
		});
		});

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
	//            tabel lookup employee
	$(function () {	
		$('#lookup').DataTable({			
			"order": [[ 1, "asc" ], [2, "asc" ]]
			}
		);
	});
	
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
	<p class="title_top_content">Send Attendance To Payroll</p>

	<form method="POST" action="<?php echo $uri; ?>?menu=tbasendpayroll.php&action=change" name="frmTAS">
		<div id='container' style="float:left">

			<!--<div style="float:left; width:500px;">-->
			<frame>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;

					Filter &nbsp;&nbsp;
					Division :
					<select onChange="keyUp()" id="filterdiv" name="filterdiv">
						<option></option>
						<?php
						$S = "select * from `tbtdivisiona` ORDER BY divisionname";
						$Q = sql_query($S);
						while ($D = sql_fetch_array($Q, 1)) {
							$dpta = $D['divisionid'] . "," . $D['divisionname'];
						?>
							<option value="<?php echo $dpta; ?>"><?php echo $D['divisionname']; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Dept :
					<select onChange="keyUp()" id="dptFilter" name="dptFilter">
						<option></option>
						<?php
						$S = "select * from `tbtdepta` ORDER BY deptname";
						$Q = sql_query($S);
						while ($D = sql_fetch_array($Q, 1)) {
							$dpt = $D['deptid'] . "," . $D['deptname'];
						?>
							<option value="<?php echo $dpt; ?>"><?php echo $D['deptname']; ?></option>
						<?php
						}
						?>
					</select>&nbsp;&nbsp;
					Category :
					<select onChange="keyUp()" id="filtercat" name="filtercat" disabled>
						<option></option>
						<?php
						$arrCategory = array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
						for ($i = 1; $i <= count($arrCategory); $i++) {
							$arrCategory_e = explode(",", $arrCategory[$i]);
							$arrCategory_name = $arrCategory_e[1];

							$ya=(strtolower($arrCategory[$i]) == strtolower($filtercat))?"selected":"";
								echo "<option value='$arrCategory[$i]' $ya>".$arrCategory_name."</option>";	

							
						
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
			<?php
			if($_GET['action']=="change"){
				// $_POST['txtContent']="";
			}
			?>
			<textarea id="txtContent" name="txtContent" style="display:none">

			<?php echo $_POST['txtContent']; ?>
		</textarea>

			<div style="border:1px solid #CCC; width:899px; overflow:auto; margin-top:20px;">
				<table width="899" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="25" colspan="2" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>



					<tr style="display:none">
						<td width="123" height="27"><strong>Employee ID</strong></td>
						<td width="713">
							<?php
							if (strtolower($keico_username) != "everyone") {
							?>
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
								<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
							<?php
							} else {
							?>
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
							<?php
							}
							?>
						</td>
					</tr>
					<tr style="display:none">
						<td height="27"><strong>Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name; ?>" style="background:#FFF;">
							<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
						</td>
					</tr>

					<tr style="display:none">
						<td height="27"><strong>Division</strong></td>
						<td>
							<?php
							if (strtolower($keico_username) == "everyone") {
							?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
							} else {
								// echo "206 =>".$divisionid."<br/>";
							?>
								<select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
									$Rquery = sql_query($sqlquery);
									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$divName = $data['divisionname'];
										$divs = $data['divisionid'] . ',' . $data['divisionname'];
										$ya = (strtolower($divs) == strtolower($divisionid)) ? "selected" : "";
										echo "<option value='$divs' $ya> " . $data['divisionname'] . "</option>";
									}
									?>
								</select>
							<?php
							}
							?>
						</td>
					</tr>

					<tr style="display:none">
						<td height="27"><strong>Department</strong></td>
						<td>
							<?php
							if (strtolower($keico_username) == "everyone") {
							?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
							} else {
							?>
								<select name="deptid" id="deptid" onChange="frmTAS.submit();">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ";
									$Rquery = sql_query($sqlquery);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$deptName = $data['deptname'];
										$depts = $data['deptid'] . ',' . $data['deptname'];
										$ya = (strtolower($depts) == strtolower($deptid)) ? "selected" : "";
										echo "<option value='$depts' $ya> " . $data['deptname'] . "</option>";
									}
									?>
								</select>
							<?php
							}
							?>
						</td>
					</tr>
					
					<!--<tr>
						<td height="27"><strong>Data Attendance available from </strong></td>
						<td>
							<?php
								$q="SELECT MIN(datem) AS mindate FROM rpt_dailytsa_fix";
								$s = sql_query($q);
								$rr = sql_fetch_array($s, MYSQLI_ASSOC);
								$mindate=date('d-M-Y',strtotime($rr['mindate']));

								$q="SELECT MAX(datem) AS maxdate FROM rpt_dailytsa_fix";
								$s = sql_query($q);
								$rr = sql_fetch_array($s, MYSQLI_ASSOC);
								$maxdate=date('d-M-Y',strtotime($rr['maxdate']));

							?>
							<?php echo $mindate;?>&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;<?php echo $maxdate;?>
							
						</td>
					</tr> -->

					<!--<tr>
						<td height="27"><strong>Periode</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker; ?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'>
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2; ?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>-->


					<tr>
						<td width="123" height="27" scope="row"><strong>Category</strong></td>
						<td width="713"><select name="category" id="category" onChange="frmTAS.submit();"><!--onChange="changePeriode();">-->
						<option value="">==Select One==</option>
						<?php																	
							$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
							for ($i=1; $i <= count($arrcat); $i++){
								$categoryid=$arrcat[$i];
								$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
								echo "<option value='$categoryid' $ya>".$categoryid."</option>";	
							}
						?>
						</select>

						<span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
						</td>
					</tr>
					<tr>
					<td height="27" scope="row"><strong>Process</strong></td>
					<td>						
						<select class="textbox" name="process" id="process" onChange="frmTAS.submit();">
					<?php
					$processes=array(1 => "Salary Slip","THR","Bonus","Overtime");
					for ($i=1;$i<=4;$i++){
						$ya=($process==$i)?"selected":"";
						echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
					}
				?>
					</select class="textbox">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;					
				</tr>
				
				<tr>
					<td height="27" scope="row"><strong>Date</strong></td>
					<td><select class="textbox" name="from_month" onChange="frmTAS.submit();">
					<?php
					for($i=1;$i<=12;$i++){
						if($i==$from_month) $ya="selected"; else $ya="";
						echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
					}
				?>
					</select class="textbox">
					<select class="textbox" name="from_years" onChange="frmTAS.submit();">
						<?php
					for($i=1995;$i<=date("Y") + 1;$i++){
						if($i==$from_years) $ya="selected"; else $ya="";
						echo "<option value=\"$i\" $ya> $i</option>";			
					}
				?>
					</select class="textbox"></td>
				</tr>
				
				<tr>
					<td height="27" scope="row"><strong>Cut OFF</strong></td>
					<td><select class="textbox" name="cutoff" id="cutoff" onChange="frmTAS.submit();">
					<?php
					
						$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years'";
						
						$RCek=sql_query($qq);
						while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
							$idx=$datac['idx_data'];
							$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']))." (".$datac['divisionid'].")";
							$ya=($cutoff==$idx)?"selected":"";
							echo "<option value=\"$idx\" $ya> ".$cc."</option>";
						}
				?>
					</select class="textbox">         
				</tr>

				<tr>
					<td width="123" height="27" scope="row"><strong>Status</strong></td>
					<td width="713"><select name="stsemp" id="stsemp" onChange="frmTAS.submit();"><!--onChange="changePeriode();">-->
						<option value="">==Select One==</option>
						<?php																	
							$arrsts=array(1 => "Active", "Not Active");
							for ($i=1; $i <= count($arrsts); $i++){
								$stsid=$arrsts[$i];
								$ya=(strtolower($stsemp) == strtolower($stsid))?"selected":"";
								echo "<option value='$stsid' $ya>".$stsid."</option>";	
							}
						?>
						</select>
						</td>
				</tr>
				<tr>
					<td colspan="2"><span style="color:red;">* Setelah Klik Send To Payroll Checklist Otomatis Reset</span></td>
				</tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
	  
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:899px; overflow:hidden">
				<table width="899" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2"></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="processp" id="processp" class="button_add" value="Send To Payroll" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="submit" name="view" id="view" class="button_other" value="View Data Payroll" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="submit" name="viewerror" id="viewerror" class="button_delete" value="View Data Error" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="submit" name="viewsend" id="viewsend" class="button_add" value="View Log Send Data" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="reset" name="clear" id="clear" class="button_other" value="Clear" />
							<?php
							if ($msg != "") {
								echo "<br /><p style=\"padding-left: 10px; color: red; font-size: 10px;\"><b><i>$msg</i></b></p>";
							}
							?>

							<button type="button"  class="btn btn-danger " id="btndeletepr" name="btndeletepr"><i class="fa fa-delete"></i> Delete Att Payroll</button>
							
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
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
      				<div class="modal-header">
        				<button type="button" class="close" data-dismiss="modal">×</button>
        				<h4 class="modal-title">Delete Attendance From Payroll</h4>						
						<div class="alert alert-info">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>	
							To see the data sent to payroll in detail, please look at button "View Data Payroll"
						</div>						
      				</div>
      				<!--modal header-->	  	
      				<div class="modal-body">
        				<div class="form-horizontal">  															
								<div class="form-group"> <label class="col-sm-3  control-label">Employee</label>
									<div class="col-sm-8">
										<?php
										$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);			
										$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
										$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
										$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
										$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");		
										$FROM="`tbempinfa`";			
										$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
										
										
										if($deptid<>""){
											$dept="`deptid`='".$deptid."'";
										}
											
										$WHERE="((".$division.") AND (".$dept.")) ";
										$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
										$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
										$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
										$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
									
										$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
										$sort="ASC";
										
										
										if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
											$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
										}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
											$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
										}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
											$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
										}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
											$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
										}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
											$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
										}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
											$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
										}
										
										// echo "712 ->".$WHERE."<BR/>";

										$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, 
										`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE." order by ".$order;
										
										// exit;
										$mysql=sql_query($query);
										?>
										<select name="empidselect" id="empidselect" class="form-control select2" multiple="multiple" data-placeholder="Select Employee" style="width: 100%;" >
										<?php while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
										?>	
										<option value=<?php echo $r['empid'];?>><?php echo $r['NIK']." ".$r['fullname'];?></option>
									<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group"> <label class="col-sm-3  control-label">Start Date</label>
									<div class="col-sm-4"><input type='date' name="del_start" id="del_start" class="form-control" placeholder="YYYY-MM-DD"/></div>
								</div>
								<div class="form-group"> <label class="col-sm-3  control-label">End Date</label>
									<div class="col-sm-4"><input type='date' name="del_end" id="del_end" class="form-control" placeholder="YYYY-MM-DD"  /></div>
								</div>

								<div class="form-group"> <label class="col-sm-3  control-label">Reason Delete</label>
									<div class="col-sm-8">
										<textarea class="form-control text-uppercase" id="del_reason" name="del_reason" value="" rows="5" placeholder="Please fill Reason Delete" ></textarea>							
									</div>
								</div>
				
								<div class="form-horizontal">
									<div class="box-body">
										<div class="form-group">   
											<label class="col-sm-3  control-label"></label>
											<div class="col-sm-6">
												<button type="submit" class="btn btn-danger" id="btn_del" name="btn_del"><i class="fa fa-delete"></i> Delete</button>
											</div>  
										</div>
									</div>
								</div>           
							
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
							</div>
						</div>
					</div>				
				</div>
			</div>
		</div>



	</form>
	<form name="frmsearch" action="<?php echo $uri; ?>?menu=tbasendpayroll.php&action=findemp" method="post">
		<?php printListEmp("frmsearch"); ?>
	</form>
	<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>