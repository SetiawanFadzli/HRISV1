<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "../../common/function/function.php";	
	include "../../function_file/function_cookies.php";	
	include "../../function_file/function_CekAccess.php";	
	$myFile = "../../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);

	$company=getMyCookies("companyid");
	$criteria=getMyCookies("criteria");	
	$keico_username=getMyCookies("keico_username");
	$n=0;	
	
				
	$kode[1]="M";
	$dept[1]="Male";
	$query = "SELECT count(`genderid`) as `total` FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
	$query .= " AND `genderid`='1,Male'";	
			
			

		echo "<graph caption='Percentage By Gender' xAxisName='Gender' yAxisName='Percentase' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<=$n;$i++) {
			echo "<set name='a' value='100' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>
