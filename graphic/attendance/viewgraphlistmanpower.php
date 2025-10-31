<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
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
	
	$criteria=getMyCookies("criteria");		
	$keico_username=getMyCookies("keico_username");

	$data=$_GET['data'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">List of <?php echo $criteria;?></p>
	<table width="625" height="100" border="0">
	<?php

		switch (strtolower($criteria)){
			case "division":	
				if($data<>"NULL"){
					$strsql="SELECT * from `tbtdivisiona` where divisionid='$data'";	
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, `divisionid` FROM `tbempinfa` ";
					$query .= "where `divisionid`='".$dr['divisionid'].",".$dr['divisionname']."'";	
				}else{
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, `divisionid` FROM `tbempinfa` ";
					$query .= "where `divisionid`='' or divisionid is null";	
				}
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Division</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[divisionid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "department":	
				if($data<>"NULL"){
					$strsql="SELECT * from `tbtdepta` where deptid='$data'";				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='".$dr['deptid'].",".$dr['deptname']."'";	
				}else{
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='' or deptid is null";	
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Department</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[deptid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "title":	
				if($data<>"NULL"){
					$strsql="SELECT * from `tbttitlea` where titleid='$data'";				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='".$dr['titleid'].",".$dr['titlename']."'";	
				}else{
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='' or titleid is null";	
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Title</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[titleid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "gender":	
				if($data<>"NULL"){					
					//cek ke employee
					$query = "SELECT `tbemppersinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,`tbemppersinfa`.`genderid` FROM `tbemppersinfa` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` ";
					$query .= "where substr(`genderid`,3,1)='$data'";	
				}else{
					//cek ke employee
					$query = "SELECT `tbemppersinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,`tbemppersinfa`.`genderid` FROM `tbemppersinfa` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` ";
					$query .= "where (`genderid` is null or `genderid`='')";
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Gender</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[genderid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "present":	
				if($data<>"NULL"){
					$strsql="SELECT * from `tbtdepta` where deptid='$data'";				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='".$dr['deptid'].",".$dr['deptname']."'";	
					
					$db=sql_query($query);
					$c_emp=0;
					$totalmasuk=0;
					$totalmasuklibur=0;
					while ($row=sql_fetch_array($db,MYSQLI_ASSOC)){						
						//baca jumlah masuk dari database rpt
						$sql="SELECT * FROM `rep_sum_daily` where empid='$row[empid]' and username='$keico_username'";
						
						$db1=sql_query($sql);
						$data=sql_fetch_array($db1,MYSQLI_ASSOC);						
						if ($data){
							$c_emp++;
							$empid[$c_emp]=$row['empid'];
							$nama[$c_emp]=$row['firstname']." ". $row['midname']." ". $row['lastname'];
							$jum_masuk[$c_emp]=$data['masuk'];
							$jum_masuklibur[$c_emp]=$data['masuklibur'];	
							
							$totalmasuk=$totalmasuk+intval($data['masuk']);
							$totalmasuklibur=$totalmasuklibur+intval($data['masuklibur']);
						}
						
					}						
				}else{
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='' or deptid is null";
					//baca jumlah masuk dari database rpt
					$sql="SELECT * FROM `rep_sum_daily` where empid='$row[empid]' and username='$keico_username'";
					
					$db1=sql_query($sql);
					$data=sql_fetch_array($db1,MYSQLI_ASSOC);						
					if ($data){
						$c_emp++;
						$empid[$c_emp]=$row['empid'];
						$nama[$c_emp]=$row['firstname']." ". $row['midname']." ". $row['lastname'];
						$jum_masuk[$c_emp]=$data['masuk'];
						$jum_masuklibur[$c_emp]=$data['masuklibur'];	
						
						$totalmasuk=$totalmasuk+intval($data['masuk']);
						$totalmasuklibur=$totalmasuklibur+intval($data['masuklibur']);
					}
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Department</td>
                        <td>Present Reguler</td>
                        <td>Present Holiday</td>
                    </tr>
				<?php
				$n=0;
				$datashowgrpemp="['Employee','Masuk','Masuk Libur'],"; 
				$datashowdet='';
				$ttlkolom=2;
				for ($n=1;$n<=$c_emp;$n++){					
					$datashowdet.="['".$empid[$n]."',".$jum_masuk[$n].",".$jum_masuklibur[$n]."],";
					echo "<tr>
							<td>$n</td>
							<td>$empid[$n]</td>
							<td>$nama[$n]</td>
							<td>$dr[deptid]</td>
							<td>$jum_masuk[$n]</td>
							<td>$jum_masuklibur[$n]</td>
						</tr>";
				}
				$n--;
				if ($n==$c_emp){					
				echo "<tr bgcolor=#999999>
					<td colspan=4><center>Total</center></td>
					<td >$totalmasuk</td>	
					<td >$totalmasuklibur</td>	
				</tr>";	
				
				
				echo "<div id='chart_div' style='width: 900px; height: 500px;'></div>";	
				}
				
				?></table><?php	
					$showdetail=substr($datashowdet,0,strlen($datashowdet)-1);
					$tampilchart="[".$datashowgrpemp.$showdetail."]";
					
				break;
			case "absent":	
				if($data<>"NULL"){
					$strsql="SELECT * from `tbtdepta` where deptid='$data'";				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='".$dr['deptid'].",".$dr['deptname']."'";						
					$db=sql_query($query);
					$c_emp=0;
					while ($row=sql_fetch_array($db,MYSQLI_ASSOC)){						
						//baca jumlah tidak masuk dari database rpt
						$sql="SELECT * FROM `rep_sum_daily` where `empid`='$row[empid]' and `username`='$keico_username'";
						$db1=sql_query($sql);
						$data=sql_fetch_array($db1,MYSQLI_ASSOC);						
						if ($data){
							$c_emp++;
							$empid[$c_emp]=$row['empid'];
							$nama[$c_emp]=$row['firstname']." ". $row['midname']." ". $row['lastname'];
							$jum_tidak_masuk[$c_emp]=$data['tdk_masuk'];
							$jum_libur_kerja[$c_emp]=$data['lbr_kerja'];
							$jum_hari_libur[$c_emp]=$data['hari_libur'];
							
							$jum_masuk[$c_emp]=$data['masuk'];
							$jum_masuklibur[$c_emp]=$data['masuklibur'];							
							$totaltidakmasuk+=intval($data['tdk_masuk']);
							$totalliburkerja+=intval($data['lbr_kerja']);
							$totalharilibur+=intval($data['hari_libur']);
						}						
					}	
					
					//cek flag leave
					$cl=0;
					$sql="select * from `tbtleavea`";
					$db=sql_query($query);
					while ($row=sql_fetch_array($db,MYSQLI_ASSOC)){	
						$cl++;
						$leave[$cl]=$row['leavename'];
						//lalu cari ke rptdailytsa
						$sqlquery="SELECT * FROM `rep_sum_daily` WHERE `empid`='$row[empid]' and `username`='$keico_username'";
					}
				}else{
					//cek ke employee
					$query = "SELECT `empid`, `firstname`, `midname`, `lastname`, deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='' or deptid is null";
					//baca jumlah masuk dari database rpt
					$sql="SELECT * FROM `rep_sum_daily` where `empid`='$row[empid]' and `username`='$keico_username'";
					$db1=sql_query($sql);
					$data=sql_fetch_array($db1,MYSQLI_ASSOC);						
					if ($data){
						$c_emp++;
						$empid[$c_emp]=$row['empid'];
						$nama[$c_emp]=$row['firstname']." ". $row['midname']." ". $row['lastname'];
						$jum_masuk[$c_emp]=$data['masuk'];
						$jum_masuklibur[$c_emp]=$data['masuklibur'];	
													
						$totaltidakmasuk+=intval($data['tdk_masuk']);
						$totalliburkerja+=intval($data['lbr_kerja']);
						$totalharilibur+=intval($data['hari_libur']);
					}
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Department</td>
                        <td>Not Present Reguler</td>
                        <td>Not Work</td>
                        <td>Holiday</td>
                    </tr>
				<?php
				$n=0;
				$datashowgrpemp="['Employee','Absent','Current Holiday','Holiday'],"; 
				$datashowdet='';
				$ttlkolom=3;
				for ($n=1;$n<=$c_emp;$n++){
					$datashowdet.="['".$empid[$n]."',".$jum_tidak_masuk[$n].",".$jum_libur_kerja[$n].",".$jum_hari_libur[$n]."],";
					echo "<tr>
							<td>$n</td>
							<td>$empid[$n]</td>
							<td>$nama[$n]</td>
							<td>$dr[deptid]</td>
							<td>$jum_tidak_masuk[$n]</td>
							<td>$jum_libur_kerja[$n]</td>
							<td>$jum_hari_libur[$n]</td>
						</tr>";
				}
				$n--;
				if ($n==$c_emp){
				echo "<tr bgcolor=#999999>
					<td colspan=4><center>Total</center></td>
					<td>$totaltidakmasuk</td>	
					<td>$totalliburkerja</td>	
					<td>$totalharilibur</td>	
				</tr>";	
				
				echo "<div id='chart_div' style='width: 900px; height: 500px;'></div>";	
				}
				
				?></table><?php		
					$showdetail=substr($datashowdet,0,strlen($datashowdet)-1);
					$tampilchart="[".$datashowgrpemp.$showdetail."]";				
				break;
		}
	?>
	</table><br><br><br>
    <!--<input type="button" name="btnclose" id="btnclose" class="button_delete" onClick="window.close();" value="Close" />-->
	
	<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
	<script type="text/javascript">
	  google.charts.load('current', {'packages':['corechart']});
	  google.charts.setOnLoadCallback(drawVisualization);

	  function drawVisualization() {
		// Some raw data (not necessarily accurate)
		var data = google.visualization.arrayToDataTable(<?php echo $tampilchart;?>);

		var options = {
		  title : '<?php echo strtoupper($criteria);?> BY EMPLOYEE',
		  vAxis: {title: 'Total'},
		  hAxis: {title: 'Employee'},
		  seriesType: 'bars',
		  series: {<?php echo $ttlkolom;?>: {type: 'line'}}
		};
		var chart = new google.visualization.ComboChart(document.getElementById('chart_div'));
		chart.draw(data, options);						
	  }
	</script>
</body>
</html>
