<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "../../function_file/function_cookies.php";
	include "../../common/function/function.php";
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
	$username=getMyCookies("keico_username");
	$company=getMyCookies("company_graphics");
	$divid=$_GET['division'];
	$deptid=$_GET['deptid'];
	list($a,$b)=explode(",",$deptid);
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$month++;
	$n=0;
	$where="";
	
	/*if(!empty($company)){
		if(!empty($where))$where.=" AND ";
		$where.=" `companyid`='$company' ";
	}
	
	if($divid!=''){
		if(!empty($where))$where.=" AND ";
		$where.=" `branchfrid`='$divid' ";
	}
	
	if($deptid!=''){
		if(!empty($where))$where.=" AND ";
		$where.=" deptid='$a'";
	}
	
	if(!empty($where))$where=" where ".$where;		 
			   
	$query="select * from `tbtdepta` ".$where;*/
	$query = "SELECT distinct(`deptid`) FROM `rep_sum_daily` where `username`='$username'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$temp_dept.="`deptname`='".$r['deptid']."' or ";
	}
	$datadept=substr($temp_dept,0,strlen($temp_dept)-3);
	
	
	$query="select * from `tbtdepta` where ".$datadept;
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		list($a, $b)=explode(",", $r["branchfrid"]);
		$dept[$n]=$r['deptname'] . " (".$b.")";
		$deptname[$n]=$r['deptname'];
		$query = "SELECT sum(`tdk_masuk`) as `total` FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	
		$query2 = "SELECT sum(CONVERT(INT, [tdk_masuk])) as [total] FROM [rep_sum_daily] ";
		$query2 .= "where [username]='$username' and [deptid]='".$r['deptname']."'";	
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute,MYSQLI_ASSOC);
		$ttl[$n]=$row['total'];
		
		$query = "SELECT count(*) as `ttlemp` FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	
		$execute=sql_query($query);
		$row=sql_fetch_array($execute,MYSQLI_ASSOC);
		$ttlemp[$n]=$row['ttlemp'];//jumlah employee					
			
		//lalu cari jumlah hari dalam bulannya
		$query = "SELECT * from `tbtstandardworka` where `companyid` = ";
		$query .= "'$company' and `yearfr`='$tgl'";	
		convert_query($query);
	
		$execute=sql_query($query);
		$row=sql_fetch_array($execute,MYSQLI_ASSOC);
		$ttlwork=intval($row[$month]) * $ttlemp[$n];
		
		if ($ttlwork==0 || intval($ttl)==0){
			$value[$n]=0;
		}else{
			$value[$n]=(intval($ttl[$n]) * 100) / $ttlwork;
		}
		$avrg[$n]=intval($ttl[$n]/$ttlemp[$n]);	
		$n++;
	}		
	
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
	
	echo "<graph caption='Percentage Of Not Present' xAxisName='Attendance Record' yAxisName='Percentase' numberPrefix=''>";
	
	for ($i=0;$i<=$n;$i++) {
		echo "<set name='$deptname[$i]' value='$avrg[$i]' color='$colors[$i]' />";
	}
	  
	echo "</graph>";
?>
