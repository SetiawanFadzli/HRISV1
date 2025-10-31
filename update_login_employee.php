<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_crypt.php";
	mysql_connect("localhost","root","123");
	mysql_select_db("hr_hrms_bahtera");
	
	$str="select * from tbempinfa order by empid";
	$mys=mysql_query($str);
	while ($rr=mysql_fetch_array($mys, MYSQLI_ASSOC)){
		// echo "encrypt ".$rr['empid']."==>".encrypt($rr['empid'])."<br>";
		$ss="update tbempinfa set passid='".encrypt($rr['empid'])."' where empid='".$rr['empid']."'";
		echo $ss."<br>";
		$upd=mysql_query($ss);
		
	}
	
	
?>
