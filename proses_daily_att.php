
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
	
$dtawal = mktime(0, 0, 0, date("m"), date("d")-28, date("Y"));
$datepicker=date("Y-m-d",$dtawal);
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
			$usrx=$r['username'];
			$dtstartx=$r['dtstart'];
			echo "<script type='text/javascript'>alert('Proses Sedang digunakan oleh Username (".$usrx." mulai ".$dtstartx."), Tunggu Proses ini selesai dulu !!');</script>";
		}else{
			
			//cari di table leave
			$s1="Select * from `tbaleavea` WHERE fproc=1";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['datet'];
				$datepicker2=$r1['datet'];				
				//echo "102 ".$datepicker2." ".$r1['datet']."<br/>";//exit;
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				//echo "109 =>".$menu."<br/>";
				ExecuteData("daily");	
				//exit;
				
				$query="UPDATE `tbaleavea` SET fproc='' WHERE empid='$empid' AND datet='$startdate'";
				$hasil=sql_query($query);
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
				
			}

			//cari di table shift change
			$s1="Select * from `tbashfchga` WHERE fproc=1";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['datet'];
				$datepicker2=$r1['datet'];				
				//echo "102 ".$datepicker2." ".$r1['datet']."<br/>";//exit;
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				//echo "129 =>".$menu." ".$empid." ".$datepicker."<br/>";
				ExecuteData("daily");
				//echo "131 =>".$menu." ".$empid." ".$startdate."<br/>";				
				//exit;
				
				$queryx="UPDATE `tbashfchga` SET fproc='' WHERE empid='$empid' AND datet='$startdate'";
				//echo "135 =>".$queryx."<br/>";
				sql_query($queryx);
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
				
			}
			//exit;
			//cari di table overtime
			$s1="Select * from `tbaovertimea` WHERE fproc=1";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['startdate'];
				$datepicker2=$r1['startdate'];				
				//echo "102 ".$datepicker2." ".$r1['datet']."<br/>";//exit;
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				//echo "109 =>".$menu."<br/>";
				ExecuteData("daily");	
				//exit;
				
				$queryx="UPDATE `tbaovertimea` SET fproc='' WHERE empid='$id' AND startdate='$startdate'";
				//echo "168 =>".$queryx."<br/>";
				$hasil=sql_query($queryx);
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
				
			}

			//cari di table manual rawdata
			$s1="Select * from `tbarawdata` WHERE fproc=1";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['datet'];
				$datepicker2=$r1['datet'];				
				//echo "102 ".$datepicker2." ".$r1['datet']."<br/>";//exit;
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				//echo "109 =>".$menu."<br/>";
				ExecuteData("daily");	
				//exit;
				
				$queryx="UPDATE `tbarawdata` SET fproc='' WHERE empid='$id' AND datet='$startdate'";
				//echo "168 =>".$queryx."<br/>";
				$hasil=sql_query($queryx);
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
				
			}

			//cari di table Late permit
			$s1="Select * from `tbalatepermita` WHERE fproc=1";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['datet'];
				$datepicker2=$r1['datet'];				
				//echo "102 "."<br/>";
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				ExecuteData("daily");	
				//exit;
				
				$query="UPDATE `tbalatepermita` SET fproc='' WHERE empid='$empid' AND datet='$startdate'";
				sql_query($query);

				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
			}

			//cari di table delete
			$s1="Select * from `tbahistoryleavea`";
			$mys1 = mysqli_query($konprocess,$s1);
			while ($r1 = mysqli_fetch_array($mys1, MYSQLI_ASSOC)) {
				$empid=$r1['empid'];
				$datepicker=$r1['date'];
				$datepicker2=$r1['date'];				
				//echo "102 "."<br/>";
				$startdate=$datepicker;
				$enddate=$datepicker2;

				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				// exit;
				ExecuteData("daily");	
				//exit;
				
				$query="DELETE FROM `tbahistoryleavea` WHERE empid='$id' AND date='$startdate'";
				//echo "227 ".$query."<br/>";exit;
				sql_query($query);

				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
			}

			$dtendx=date('Y-m-d H:i:s');
			//mysqli_query($konprocess,"update `tbinfomanuala` set `id`='',`datetime`='$dtendx' where `username`='Auto' AND `dtstart`='$dtstartx'");
		
		}
	}
	
}


?>
