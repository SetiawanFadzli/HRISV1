<?php
include "../../../common/function/function.php";
$myFile = "../../../syshrms.dat";
$fh = @fopen($myFile, 'r');
$data = @explode("^=^", @fread($fh, @filesize($myFile)));

@fclose($fh);
$nama_server=$data[0];
$nama_user=$data[1];
$DB=$data[4];
$passmy=$data[2];
$DBTYPE=$data[3];

class DBConnection{
	function getConnection(){
		global $nama_server; global $nama_user; global $passmy; global $DBTYPE; global $DB;
	  //change to your database server/user name/password
	  	if(strtolower($DBTYPE)=="mysql"){
			$link=mysqli_connect($nama_server,  $nama_user, $passmy);
			$rs=mysqli_select_db($DB, $link);			
		}else{
			$link=mssql_connect($nama_server,  $nama_user, $passmy);
			$rs=mssql_select_db($DB, $link);						
		}
	}
}
?>
