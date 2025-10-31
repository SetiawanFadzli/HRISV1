<?php
date_default_timezone_set("Asia/Jakarta");
include "function_file/function_processa_auto.php";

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
	
$datepicker=date("Y-m-d");
$datepicker2=date("Y-m-d");

$konprocess=mysqli_connect("localhost","root","");
if (!$konprocess) {   
	die("Unable to connect to MySQL: " . mysqli_error()); 
}else{
	if (mysqli_select_db($konprocess,'hr_hrms_rider')) {  		

		//cek jika ada yg proses tahan, jika tidak simpen log dulu
		$adax=0;
		$s="Select * from `tbinfomanuala` WHERE id=1";
		$mys = mysqli_query($konprocess,$s);
		$r = mysqli_fetch_array($mys, MYSQLI_ASSOC);
		if ($r){
			//echo "77 "."<br/>";
			//$adax=1;
			//$usrx=$r['username'];
			//$dtstartx=$r['dtstart'];
			//echo "<script type='text/javascript'>alert('Proses Sedang digunakan oleh Username (".$usrx." mulai ".$dtstartx."), Tunggu Proses ini selesai dulu !!');</script>";
		}else{
			$startdate=$datepicker;
			$enddate=$datepicker2;

			$id=$empid;
			$dept=$deptid;
			$title=$titleid;
			$company=$companyid;
			$division=$divisionid;
			//echo "91 "."<br/>";

			//simpen log awal beri flag=1, jika belum selesai yg lain tidak boleh proses.
			$dtstartx=date('Y-m-d H:i:s');
			mysqli_query($konprocess,"insert into `tbinfomanuala` (`id`,`data`,`datefr`,`datetl`,`username`, `dtstart`) VALUES ('1','Auto', '$startdate', '$enddate', 'Auto', '$dtstartx')");

			ExecuteData("daily");	

			//simpen log akhir beri flag='', tanda proses selesai, yg lain boleh masuk.
			$dtendx=date('Y-m-d H:i:s');
			mysqli_query($konprocess,"update `tbinfomanuala` set `id`='',`datetime`='$dtendx' where `username`='Auto' AND `dtstart`='$dtstartx'");

			$empid=$id;
			$deptid=$dept;
			$titleid=$title;
			$companyid=$company;
			$divisionid=$division;
		}
	}
}
?>
