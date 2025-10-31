
<?php
date_default_timezone_set("Asia/Jakarta");
include "function_file/function_processa_auto.php";

// mysqli_select_db($konprocess,"hr_hrms_bahtera");

$start=microtime(true);
if(isset($_POST['empid'])){	
	$empid = str_replace("*", "", $_POST['empid']);
}else{
	$empid='';
}
if (isset($_POST['name'])){
	$firstname = $_POST['name'];
}else{
	$firstname='';
}
if(isset($_POST['deptid'])){
	$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
}else{
	$deptid='';
}
if(isset($_POST['titleid'])){
	$titleid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['titleid']);	
}else{
	$titleid='';
}
if(isset($_POST['companyid'])){
	$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
}else{
	$companyid='';
}
if(isset($_POST['divisionid'])){
	$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
}else{
	$divisionid='';
}
if(isset($_POST['posting'])){
	$posting=$_POST['posting'];
}else{
	$posting='';
}
if(isset($_POST['chkpresent'])){
	$chkpresent=$_POST['chkpresent'];
}else{
	$chkpresent='';
}
if(isset($_POST['chkabsent'])){
	$chkabsent=$_POST['chkabsent'];
}else{
	$chkabsent='';
}
if(isset($_POST['chknotworking'])){
	$chknotworking=$_POST['chknotworking'];
}else{
	$chknotworking='';
}
if(isset($_POST['chkleave'])){
	$chkleave=$_POST['chkleave'];
}else{
	$chkleave='';
}
	
// $datepicker=date("Y-m-d");
$dtawal = mktime(0, 0, 0, date("m"), date("d")-1, date("Y"));
$datepicker=date("Y-m-d",$dtawal);
// $empid="21000057";
// $datepicker="2020-02-11";
$datepicker2=date("Y-m-d");
// $datepicker2="2020-02-11";

$konprocess=mysqli_connect("localhost","root","");
if (!$konprocess) {   
	die("Unable to connect to MySQL: " . mysqli_error()); 
}else{
	if (mysqli_select_db($konprocess,'hr_hrms_rider')) {  		
		// mysqli_query($konprocess,"delete from `rpt_dailytsa_fix` where `datem` between '$datepicker' and '$datepicker2'");

		$startdate=$datepicker;
		$enddate=$datepicker2;

		$id=$empid;
		$dept=$deptid;
		$title=$titleid;
		$company=$companyid;
		$division=$divisionid;
		// exit;
		ExecuteData("daily");	

		$empid=$id;
		$deptid=$dept;
		$titleid=$title;
		$companyid=$company;
		$divisionid=$division;
	}
}
?>
