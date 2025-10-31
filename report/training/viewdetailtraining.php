<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php	
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	
	$WHERE='';
	$typetraining=$_GET["typetra"];
	$dt=$_GET['dt'];
	$cal=$_GET['cal'];
	$empidt=$_GET['empid'];
	$filtertraining=$_GET['ff'];
	$deptidt=getMyCookies("deptid_x");
	
	//dapatkan ada berapa department yang dipilih
	//kalau hanya 1 department tampilkan grapicknya perorang
	$temp_d=explode(";",$deptidt);
	$count_dept=count($temp_d);
	
	// echo "jumlah dept ".$count_dept."<br>";
	//antisipasi jika nama department ada tanda "&"
	//lakukan ini dulu
	//gak gunakan strpos karena tidak sempurna
	// echo "deptd ".$deptidt."<br>";
	$temp_x='';
	$hasil="";
	for ($i=0;$i<=strlen($deptidt);$i++){
		$a=substr($deptidt,$i,1);
		if ($a=="_"){
			$a="&";
		}
		if ($a==";"){
			$a=",";
		}
		$temp_x.=$a;
	}
	$deptidt=$temp_x;
	//end process
	
	// echo "test ".$deptidt."<br>";
	
	if ($cal=='Year'){
		$where=" substring(`datefr`,1,4)='".$dt."'";
	}else{
		$where=" substring(`datefr`,1,7)='".$dt."'";
		$years=substr($dt,0,4);
	}
	
	$query="select * from `tbtrarequesta` where typetra='".$typetraining."' and ".$where." and `approved`='c' and `approved2`='c'";		
	$sql=sql_query($query);
	$ttl=sql_num_rows($sql);
	
	if($ttl<0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";		
		$exe=sql_query($query);
		$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$compn[1]."' ORDER BY `branchfr`";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		}
		
		$companyid=$row['companyid'];
		$company=$row['companyname'];
		$temp="";
		if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
		
		//filter department and empid
		if ($empidt==''){
			$intY='';
			$sql="select * from tbempinfa where deptid IN(".$deptidt.")";
			//echo $sql."<br>";
			$sql2=sql_query($sql);		
			while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
				$intY++;
				$arrempid[$intY]=$r['empid'];
			}			
		}else{
			$arrempid[1]=$empidt;
		}
		// print_r($arrempid);
		// echo "<br>EMPID ".$empid."<br>";
		//end filter
		
		if ($filtertraining=='1'){		
			$idx=0;
			$totalemp=0;
			$querys="select * from `tbtrarequesta` where typetra='".$typetraining."' and ".$where." and `approved`='c' and `approved2`='c' order by datefr";						
			
			$sqls=sql_query($querys);		
			while($rs=sql_fetch_array($sqls,MYSQLI_ASSOC)){
				$idx++;
				$y=substr($rs['datefr'], 0, 4);
				$m=substr($rs['datefr'], 5, 2);
				$d=substr($rs['datefr'], 8, 2);
				$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
				
				$empid=@explode(",", $rs['attendee']);
				$names=@explode(",", $rs['names']);
				
				$datet[$idx]=$date;
				$topic[$idx]=$rs['topic'];
				$provider[$idx]=$rs['provider'];
				$location[$idx]=$rs['location'];
				// echo "79 ".$rs['attendee']."<br>";
				for($i=0;$i<=count($empid);$i++){
					// echo "117 cek ".$empid[$i]."<br>";
					if (in_array($empid[$i], $arrempid)) {														
						$totalemp++;
						$s="select `positionid`,`divisionid`,`deptid` from `tbempinfa` where `empid`='$empid[$i]'";
						// echo $s."<br>";
						$q=sql_query($s);
						$d=sql_fetch_array($q,MYSQLI_ASSOC);
						list($posid,$posname)=explode(",",$d['positionid']);
						list($deptids,$deptname)=explode(",",$d['deptid']);
						list($divs,$divsname)=explode(",",$d['divisionid']);
						
						$empid_emp[$idx][$totalemp]=$empid[$i];
						$name_emp[$idx][$totalemp]=$names[$i];
						$divid[$idx][$totalemp]=$divsname;
						$deptid[$idx][$totalemp]=$deptname;
						$positon[$idx][$totalemp]=$posname;
						// echo "93 idx ".$i." dept ".$deptname." nama ".$names[$i]."<br>";
						//break;
					}					
				}	
				
				/*if ($cal=='Year'){
					if ($count_dept=="1"){ //tampilkan perorang jika hanya 1 department							
						$jumempid=count($empid_emp[$idx]);
						for ($ic=1;$ic<=count($arrempid);$ic++){
							$ketemu=1;		
									
							for ($cek1=1;$cek1<=$jumempid;$cek1++){
								// echo "152 ".$empid_emp[$idx][$cek1]."!=".$arrempid[$ic]."<br>";
								if ($empid_emp[$idx][$cek1]!=$arrempid[$ic]){
									$ketemu=0;
									// echo "KETEMU<br>";
								}
								
							}
							
							
							if ($ketemu=='0'){
								$totalemp++;
								$s="select `firstname`,`midname`,`lastname`,`positionid`,`divisionid`,`deptid` from `tbempinfa` where `empid`='$arrempid[$ic]'";
								//echo $s."<br>";
								$q=sql_query($s);
								$d=sql_fetch_array($q,MYSQLI_ASSOC);
								list($posid,$posname)=explode(",",$d['positionid']);
								list($deptids,$deptname)=explode(",",$d['deptid']);
								list($divs,$divsname)=explode(",",$d['divisionid']);
								
								$empid_emp[$idx][$totalemp]=$arrempid[$ic];
								$name_emp[$idx][$totalemp]=$d['firstname']." ".$d['midname']." ".$d['lastname'];
								$divid[$idx][$totalemp]=$divsname;
								$deptid[$idx][$totalemp]=$deptname;
								$positon[$idx][$totalemp]=$posname;
							}
						}					
					}
				}*/
			}
			
			//process untuk tampil di graphic
			$rrc=0;
			for ($a=1;$a<=$idx;$a++){	
				$isigraphic[$a]='';
				$isidetail[$a]='';
				$b=0;
				$ddf=array_unique($deptid[$a]);
				for ($s=0;$s<=$totalemp;$s++){
					if ($ddf[$s]!=''){
						$b++;
						$deptidselected[$b]=$ddf[$s];
					}
				}
				//get employee from department
				$isigraphic[$a]="['Date'";	
				if ($isidetail[$a]!=''){ $isidetail[$a].=",";}
				$isidetail[$a].="['".$datet[$a]."'";
				
				for($cx=1;$cx<=count($deptidselected);$cx++){	
					$isigraphic[$a].=",'".$deptidselected[$cx]."'";
					
					$rrc=0;
					for ($c=0;$c<=count($empid);$c++){				
						if ($deptidselected[$cx]==$deptid[$a][$c]){
							$rrc++;
							$hasil_dept[$a][$cx]=$deptidselected[$cx];
							$hasil_employee[$a][$cx]=$name_emp[$a][$c];
							$hasil_div[$a][$cx]=$divid[$a][$c];
							$hasil_pos[$a][$cx]=$positon[$a][$c];
							//echo "HASIL ".$rrc." deptid ".$deptid[$a][$c]." nama ".$name_emp[$a][$c]."<br>";
						}
					}
					$isidetail[$a].=",".$rrc."";
				}	
				$isigraphic[$a].="],";	
				$isidetail[$a].="]"; 		
				$gabung[$a]=$isigraphic[$a]." ".$isidetail[$a];
			}
		}else{//budget
			$idx=0;			
			$querys="select * from `tbtrarequesta` where typetra='".$typetraining."' and ".$where." and `approved`='c' and `approved2`='c' order by datefr";						
			//echo $querys."<br>";
			$sqls=sql_query($querys);		
			while($rs=sql_fetch_array($sqls,MYSQLI_ASSOC)){
				$idx++;
				$y=substr($rs['datefr'], 0, 4);
				$m=substr($rs['datefr'], 5, 2);
				$d=substr($rs['datefr'], 8, 2);
				$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
				
				$empid=@explode(",", $rs['attendee']);
				$names=@explode(",", $rs['names']);
				
				$datet[$idx]=$date;
				$mandays[$idx]=$rs['days'];
				$manhours[$idx]=$rs['hour'];
				$topic[$idx]=$rs['topic'];
				$provider[$idx]=$rs['provider'];
				$location[$idx]=$rs['location'];
				$cost[$idx]=$rs['cost'];
				$persons[$idx]=count($empid);
				//cari budget sebelumnya
				$sqlh="select * from `tbttraininghista` where `id_training`='".$rs['norequest']."'";
				$sqlh=sql_query($sqlh);		
				$rsh=sql_fetch_array($sqlh,MYSQLI_ASSOC);
				$prev_budget[$idx]=$rsh['prev_budget'];
				$sisa_budget[$idx]=$rsh['current_budget'];
				
				//lihat budget aslinya
				$sqlh="select * from `tbtratypea` where `idx_data`='".$rs['typetra']."'";
				$sqlh=sql_query($sqlh);		
				$rsh=sql_fetch_array($sqlh,MYSQLI_ASSOC);
				$now_budget[$idx]=$rsh['totalbudget'];
				$trainingname[$idx]=$rsh['typetraining'];
				
			}
			
			//filter type training yang sudah terpakai
			//get tye training	
			$rec_detail='';
			$idxtra=0;	
			$i_temp=0;			
			$sql="select * from `tbtratypea` order by idx_data";	
			$sql2=sql_query($sql);		
			
			while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
				$i_temp++;				
				$trainingname[$i_temp]=$r['typetraining'];
				$trainingkode[$i_temp]=$r['idx_data'];
				
				if ($rec_detail!=''){ $rec_detail.=",";}
				$rec_detail.="['".$r['typetraining']."'";		
				$querys="select * from `tbtrarequesta` where typetra='".$r['idx_data']."' and substring(`datefr`,1,4)='".substr($dt,0,4)."' and `approved`='c' and `approved2`='c' order by datefr";						
				// echo $querys."<br>";
				$sqls=sql_query($querys);		
				while($rs=sql_fetch_array($sqls,MYSQLI_ASSOC)){				
					$cost_b[$i_temp]+=$rs['cost'];
					// echo "biaya ".$rs['cost']." total ".$cost_b[$i_temp]."<br>";
					
					//lihat budget aslinya
					$sqlh="select * from `tbtratypea` where `idx_data`='".$rs['typetra']."'";
					$sqlh=sql_query($sqlh);		
					$rsh=sql_fetch_array($sqlh,MYSQLI_ASSOC);
					$now_budget_b[$i_temp]=$rsh['totalbudget'];					
					// echo "budgtenow ".$now_budget_b[$i_temp]."<br>";
					// echo "masuk ".$i_temp."==>".$rsh['typetraining']."<br>";		
				}	
				
				$budgetawal=$now_budget_b[$i_temp]+	$cost_b[$i_temp];
				$remain_budget=$budgetawal-$cost_b[$i_temp];
				// echo "budget awal ".$budgetawal." sisa ".$remain_budget."<br><br>";
				
				$rec_detail.=",".$budgetawal.",".$cost_b[$i_temp].",".$remain_budget."]";
			}
			$header="['Type Training','Budget','Used','Remain'],";
			$gabung=$header." ".$rec_detail;	
		}
	}
	
	
	// echo $gabung;
	/*print_r ($isigraphic[1]);
	echo "<br>";
	print_r($isidetail[1]);
	echo "<br><br>";
	
	print_r ($isigraphic[2]);
	echo "<br>";	
	print_r($isidetail[2]);
	echo "<br>";	
	
	echo "count ".count($isidetail);*/
	

?>
<html>
  <head>
	<style>
	table {
	  border-collapse: collapse;
	  border-spacing: 0;
	  width: 100%;
	  border: 1px solid #ddd;
	}

	th, td {
	  text-align: left;
	  padding: 8px;
	}

	tr:nth-child(even){background-color: #f2f2f2}
	</style>

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>	
    <script type="text/javascript">
		google.charts.load('current', {'packages':['bar']});
	<?php 
		if ($filtertraining=='1'){
		for ($ulang=1;$ulang<=count($isidetail);$ulang++){ ?>
			google.charts.setOnLoadCallback(drawChart<?php echo $ulang;?>);	
			
			function drawChart<?php echo $ulang;?>() {
				var data = google.visualization.arrayToDataTable([
				  <?php
					echo $gabung[$ulang];
				  ?>
				]);

				var options = {
				  chart: {
					//title: 'Training By Month',
					subtitle: 'Graphic By Department',
				  }
				};

				var chart = new google.charts.Bar(document.getElementById('columnchart_material<?php echo $ulang;?>'));

				chart.draw(data, google.charts.Bar.convertOptions(options));
			}
	<?php } 
		}else{ ?>		
			google.charts.setOnLoadCallback(drawChart);	
			
			function drawChart() {
				var data = google.visualization.arrayToDataTable([
				  <?php
					echo $gabung;
				  ?>
				]);

				var options = {
				  chart: {
					title: 'Budget Training Type',
					subtitle: 'By Item',
				  }
				};

				var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

				chart.draw(data, google.charts.Bar.convertOptions(options));
			}
	<?php } 
		?>			
    </script>
	<script>
		 var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
	</script>
  </head>
  <body>
	<?php	
		if ($filtertraining=='1'){
			for ($c=1;$c<=count($isidetail);$c++){ ?>
				<table>
					<th>No</th>
					<th>Date</th>
					<th>Topic</th>
					<th>Provider</th>
					<th>Location</th>
					
					<tr>
						<td><?php echo $c;?> </td>
						<td><?php echo $datet[$c];?></td>
						
						<td><?php echo $topic[$c];?></td>
						<td><?php echo $provider[$c];?></td>
						<td><?php echo $location[$c];?></td>
					</tr>
				</table>
				</br>
				<div id="columnchart_material<?php echo $c;?>" style="width: 800px; height: 500px;"></div>	
				<br>
				<table>
					<th>No</th>
					<th>Empid</th>
					<th>Name</th>
					<th>Division</th>
					<th>Department</th>
					<th>Position</th>
					<?php
						$idx_i=0;
						for ($emp=0;$emp<=$totalemp;$emp++){							
							if ($empid_emp[$c][$emp]!=''){
								$idx_i++;
								$empidxx=$empid_emp[$c][$emp];
								//$hreff="<a href=\"javascript:Popup('training_report.php?menu=viewdetailtraining_bydeptempid.php&typetra=$typetraining&uid=$empidxx&dt=$dt')\">";
								?>
							<tr>
								<td><?php echo $idx_i;?> </td>
								<td><?php echo $hreff;?><?php echo $empid_emp[$c][$emp];?></a></td>							
								<td><?php echo $name_emp[$c][$emp];?></td>
								<td><?php echo $divid[$c][$emp];?></td>
								<td><?php echo $deptid[$c][$emp];?></td>
								<td><?php echo $positon[$c][$emp];?></td>
							</tr>
				<?php	
							}
						}
					?>
					
				</table>
				
				<br>
		
		<?php  } //end for
		}else{ ?>
			<div id="columnchart_material" style="width: 800px; height: 500px;"></div>	
			<br>
			<table>
				<th>No</th>
				<th>Datet</th>
				<th>Type Training</th>
				<th>Topic</th>
				<th>Provider</th>
				<th>Location</th>
				<th>Days</th>
				<th>Hour</th>
				<th>Persons</th>
				<th>Prev_budget</th>
				<th>Budget/Cost</th>
				<th>Remain Budget</th>
				<th>Now Budget</th>
				<?php
					$no=0;
					for($c=1;$c<=$idx;$c++){
						$no++; 
				?>
						<tr>
							<td><?php echo $no;?> </td>
							<td><?php echo $datet[$c];?></td>							
							<td><?php echo $trainingname[$c];?></td>
							<td><?php echo $topic[$c];?></td>
							<td><?php echo $provider[$c];?></td>
							<td><?php echo $location[$c];?></td>
							<td><?php echo $mandays[$c];?></td>
							<td><?php echo $manhours[$c];?></td>
							<td><?php echo $persons[$c];?></td>
							<td><?php echo number_format(round(floatval($prev_budget[$c])), 0, '.', ',');?></td>
							<td><?php echo number_format(round(floatval($cost[$c])), 0, '.', ',');?></td>
							<td><?php echo number_format(round(floatval($sisa_budget[$c])), 0, '.', ',');?></td>
							<td><?php echo number_format(round(floatval($now_budget[$c])), 0, '.', ',');?></td>
						
						</tr>
						
			<?php	}
				?>
			</table>
<?php	}?>
  </body>
</html>
