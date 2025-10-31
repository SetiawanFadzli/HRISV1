<?php
	include "function_file/function_cookies.php";
	$myFile = "syshrms.dat";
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
	$dept=getMyCookies("department_graphics");
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	
	$divid=$_GET['divisionid'];
	$deptid=$_GET['deptid'];
	$empid=$_GET['empid'];
	list($a,$b)=explode(",",$deptid);
	//$empid = getMyCookies("empid_graphics");
	$month++;
	$n=0; 
	
	
	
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
	
	$query="select * from `tbtdepta` ".$where;	*/
	
	$query = "SELECT count(`empid`) as ttlemp FROM `rep_sum_daily` where `username`='$username'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);	
	$ttlemp_=$r['ttlemp'];//jumlah employee	
	
	$query = "SELECT distinct(`deptid`) FROM `rep_sum_daily` where `username`='$username'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$temp_dept.="`deptname`='".$r['deptid']."' or ";
	}
	$datadept=substr($temp_dept,0,strlen($temp_dept)-3);
	
	$dept=array();
	$query="select `deptid`, `deptname`,`branchfrid` from `tbtdepta` where ".$datadept." ORDER BY deptname";
	
	if($empid<>""){
		$S1="select * from `tbempinfa` WHERE `empid`='$empid'";
		// echo $S1."<BR/>";
		$Q1=sql_query($S1);
		$D1=sql_fetch_array($Q1,MYSQLI_ASSOC);
		$FULLNAME=$D1['firstname']." ".$D1['midname']." ".$D1['lastname'];
		$query="select `deptid`, `deptname`,`branchfrid` from `tbtdepta` where ".$datadept." AND `branchfrid`='".$D1['divisionid']."' ORDER BY deptname";
	}
	
	
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$n++;
		$dept[$n]=$r['deptid'];
		$deptname[$n]=$r['deptname'];
		$division[$n]=$r['branchfrid'];
		list($xvid,$xvname)=explode(",",$r['branchfrid']);
		$query = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`tot_jam_kerja`, time)))) as total FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."' and `divisionid`='".$xvname."'";	
		
		// echo "74 =>".$query."<br/>";
		
		
		$query2="select SUM(DATEPART(second,[tot_jam_kerja]) + 60 * datepart(minute,[tot_jam_kerja]) + 3600 * datepart(hour,[tot_jam_kerja])) as [total] from [rep_sum_daily] where [username]='$username' and 
				[deptid]='".$r['deptname']."'";		
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute,MYSQLI_ASSOC);
		$ttl=$row['total'];	
		
		if($DBTYPE=="sql server"){
			$ttl=gmdate("H:i",$row['total']);
		}
		
		$ttl=explode(":", $ttl);	
		$ttl_perdept[$n]=$ttl[0];
		$value[$n]=$ttl[0];
		if (empty($value[$n])){$value[$n]=0;}
		if ($value[$n]=="00"){$value[$n]=0;}
		
		$query_cekEmp="SELECT count(empid) as total_emp FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."' and substring(tot_jam_kerja,1,2) > '0'  and `divisionid`='".$xvname."'";	
		
		$query_cekEmp2="SELECT count([empid]) as [total_emp] FROM [rep_sum_daily] where [username]='$username' and [deptid]='".$r['deptname']."' and substring([tot_jam_kerja],1,2) > '00' and `divisionid`='".$xvname."'";	
		
		$query_exec=sql_query($query_cekEmp, $query_cekEmp2);
		$hasil=sql_fetch_array($query_exec,MYSQLI_ASSOC);
		$jml_emp=$hasil['total_emp'];
		$ttl_emp[$n]=$jml_emp;
	}
	// exit;
	$cek=0;
	for ($i=1;$i<=$n;$i++){	
		if ($value[$i]+0>0){$cek=1;}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<?php echo $grabber; ?>
</head>

<body>
<p class='title_top_content'>Graphics -&gt; Working Hour</p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for all department.</b></p>";
	}else{
?>
<center>
    <?php
		echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))." &nbsp;&nbsp;&nbsp;&nbsp; To &nbsp;&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "900",
		height: "400",		
		type: "Column3D",		
		data: "graphic/attendance/viewgraphworkhoura.php?valmonth=<?php echo $month;?>&companyid=<?php echo $_GET["companyid"];?>&division=<?php echo $_GET['divisionid'];?>&deptid=<?php echo $_GET['deptid'];?>",
		dataFormat: "URIData"
	});
	
	$(document).ready(function () {     
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
	});
	var stile = "top=150, left=250, width=500, height=800,scrollbars=1";
	  function Popup(apri) {
		window.open(apri, "", stile);
    }
	</script>
    
     </br></br>
    <table width="500" height="100" border="1">
    
   <?php
   // echo "159 =>".$n."<br/>";
    if(empty($empid)){
		echo "<tr bgcolor=\"#F3F3F3\">
        <td style=\"color:#000; font-weight:bold; width:20px\">No</td>
        <td style=\"color:#000;font-weight:bold\">Division</td>
        <td style=\"color:#000;font-weight:bold\">Department</td>
		 <td style=\"color:#000;font-weight:bold\">Employee Total</td>
        <td style=\"color:#000;font-weight:bold\">Count</td>
   		</tr>";
		$j=0;

		for ($i=1;$i<=$n;$i++){	
			// echo "170 =>".$i."<br/>";
			// if($ttl_perdept[$i] > 0){
				$j++;
				$total+=$ttl_emp[$i];
				$total2+=$ttl_perdept[$i];
				list($dvid,$dvname)=explode(",",$division[$i]);
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td>$j</td>
						<td>$dvname</td>
						<td>$deptname[$i]</td>
						<td  align=\"center\">$ttl_emp[$i]</td>
						<td  align=\"center\"><a class=\"iframe\" href=\"attendance_graphic.php?menu=viewlistworkhour.php&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username\">$ttl_perdept[$i]</a> Hours</td>
				</tr>";
			// }
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td  align=\"center\" colspan=\"2\">Total</td>
						<td  align=\"center\">".$total." </td>
						<td  align=\"center\">".$total2." Hours</td>
				</tr>";
				
			}
		}
	}else {
		echo "<tr bgcolor=\"#F3F3F3\">
        <td style=\"color:#000; font-weight:bold; width:20px\">No</td>
        <td style=\"color:#000;font-weight:bold\">Empid</td>
        <td style=\"color:#000;font-weight:bold\">Name</td>
        <td style=\"color:#000;font-weight:bold\">Count</td>
   		</tr>";
		$j=0;

		for ($i=1;$i<=count($value);$i++){
			
			if($value[$i] > 0){
				$j++;
				$total+=$ttl_perdept[$i];
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td>$j</td>
						<td>$empid</td>
						<td>$FULLNAME</td>
						<td><a class=\"iframe\" href=\"attendance_graphic.php?menu=viewlistworkhour.php&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username\">$ttl_perdept[$i]</a> Hours</td>
				</tr>";
			}
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td colspan=\"3\" align=\"center\">Total</td>
						<td>".$total." Hours</td>
				</tr>";
				
			}
		}
		
	}
  	
   ?>
    
    </table>
	</center>
<?php
	}
?>
</body>
</html>
