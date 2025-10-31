<?php
error_reporting(0);
include ("../../function_file/function_cookies.php");
// $_GET['user']=getMyCookies("keico_empid");
// $_GET['userac']=getMyCookies("keico_username");
	$konprocess=mysqli_connect("localhost","root","");
	
	if (mysqli_select_db($konprocess,'hr_hrms_rider')) {
		$user=$_POST['user'];
		$userac=$_POST['userac'];
		
		if($user==""){
			$user=$userac;
		}
		$date=$_POST['datepicker'];
		$descr=$_POST['desc'];
		mysqli_query($konprocess,"delete from `event_calendar` WHERE `id`='".$_GET['id']."'");
	
		echo "<script>alert('Delete Success');document.location.href='../../php-event-calendar/index.php?user=".getMyCookies("keico_empid")."&userac=".getMyCookies("keico_username")."'</script>";
	
	}

?>


