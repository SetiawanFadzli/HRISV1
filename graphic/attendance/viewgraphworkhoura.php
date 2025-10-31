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
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$divid=$_GET['division'];
	$deptid=$_GET['deptid'];
	list($a,$b)=explode(",",$deptid);
	
	$n=0;
	$ttt='';	
	/*if(!empty($company)){
		if(!empty($where))$where.=" AND ";
		$where.=" `companyid`='$company' ";
		$ttt=$divid;
	}
	
	if($divid!=''){
		if(!empty($where))$where.=" AND ";
		$where.=" `branchfrid`='$divid' ";
		$ttt.='div';
	}
	
	if($deptid!=''){
		if(!empty($where))$where.=" AND ";
		$where.=" deptid='$a'";
		$ttt.='dept';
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
	// echo "asdsad ";
	// echo $query."<br>";
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		
		$n++;
		list($a, $b)=explode(",", $r['branchfrid']);
		$dept[$n]=$r['deptname'] . " (" . $b . ")";
		$deptname[$n]=$r['deptname'];
		// echo " n ".$n." nama ".$dept[$n]."<br>";
		$query = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`tot_jam_kerja`, time)))) as total FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	

		$query2="select SUM(DATEPART(second,[tot_jam_kerja]) + 60 * datepart(minute,[tot_jam_kerja]) + 3600 * datepart(hour,[tot_jam_kerja])) AS 
				[total] from [rep_sum_daily] where [username]='$username' and 
				[deptid]='".$r['deptname']."'";
				
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute,MYSQLI_ASSOC);
		$ttl=$row['total'];	
		$ttl=explode(":", $ttl);	
		$ttl_perdept[$n]=$ttl[0];
		$value[$n]=$ttl[0];
		if (empty($value[$n])){$value[$n]=0;}
		if ($value[$n]=="00"){$value[$n]=0;}
		
		$query_cekEmp="SELECT count(empid) as total_emp FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."' and substring(tot_jam_kerja,1,2) > '0' ";
		
		$query_cekEmp2="SELECT count([empid]) as [total_emp] FROM [rep_sum_daily] where [username]='$username' and [deptid]='".$r['deptname']."' and substring([tot_jam_kerja],1,2) > '00'";
		
		$query_exec=sql_query($query_cekEmp, $query_cekEmp2);
		$hasil=sql_fetch_array($query_exec,MYSQLI_ASSOC);
		$jml_emp=$hasil['total_emp'];
		$ttl_emp[$n]=$jml_emp;
	}
		
		
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			  
	echo "<graph caption='Working Hour' xAxisName='Department ID' yAxisName='Hours' numberPrefix=''>";
	
	for ($i=0;$i<=$n;$i++) {
		echo "<set name='$deptname[$i]' value='$value[$i]' color='$colors[$i]' />";
	}
			  
	echo "</graph>";
?>
