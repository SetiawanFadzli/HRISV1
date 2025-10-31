<?php
// session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];
echo $grabber;
?>


<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_crypt.php"; ?>
<?php include "function_file/function_cookies.php"; ?>
<?php include "function_file/function_getsys.php"; ?>
<?php
		
		$empid=$_GET['empid'];
		$companyid=$_GET['companyid'];
		$divisionid=$_GET['divisionid'];
		$divisionid=str_replace("_", "&", $_GET["divisionid"]);		
		$deptid=$_GET['deptid'];
		$deptid=str_replace("_", "&", $_GET["deptid"]);
		$periode=$_GET['periode'];
		$startdate=$_GET['startdate'];
		$enddate=$_GET['enddate'];
		$startdateprev=$_GET['startdateprev'];
		$enddateprev=$_GET['enddateprev'];
		$wa=$_GET['wa'];	
		
		
		// echo "empid ".$empid." companyid ".$companyid." div ".$divisionid." dept ".$deptid." peri ".$periode." start ".$startdate." end ".$enddate." prev start ".$startdateprev." endprev ".$enddateprev."<br>";
		//exit;
		
	
		$conn = ewrpt_Connect();
		$sql='';
		if ($empid!="*" and $empid!=""){
			$sql=" empid='".$empid."'";
		}
		
		if ($companyid!='' and $companyid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="companyid='".$companyid."'";
		}
		
		if ($divisionid!='' and $divisionid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="divisionid='".$divisionid."'";
		}
		
		if ($deptid!='' and $deptid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="deptid='".$deptid."'";
		}
		
		if ($wa!='' and $wa!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="placeofjob='".$wa."'";
		}
		//1. DAPATKAN EMPLOYEE YANG AKAN DI CEK REPORTNYA
		$empidselect='';
		$int=0;
		
		$query="SELECT * FROM `tbempinfa` where ".$sql." and hiredate <= '".$startdate."' and (resigndate>='".$startdate."' or resigndate<='".$startdate."') order by deptid";
		// echo $query;exit;
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$int++;
			$empidxx[$int]=$r['empid'];
			$namexx[$int]=$r['firstname']." ".$r['midname']." ".$r['lastname'];
			$compxx[$int]=$r['companyid'];
			$divxx[$int]=$r['divisionid'];
			$deptxx[$int]=$r['deptid'];
			
			if ($empidselect!=''){
				$empidselect.=",";
			}
			$empidselect.="'".$r['empid']."'";
			
		}
		
		
		//2. BARU PROSES EMPLOYEE YANG SUDAH DIFILETR MULAI BULAN INI 
		if ($empidselect!=''){
			//get data berdasarkan bulan yang dipilih			
			for ($i=1;$i<=count($empidxx);$i++){
				//************************** A. BULAN YANG DIPILIH/SEKARANG *********************************************************************************/				
				//- DAPATKAN JUMLAH MASUKNYA/TOTAL KERJA
				$h_workday=0;
				$h_late=0;			
				$query="select COUNT(*) AS totalkerja from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."') and 
				(timein!='' or timeout!='')";
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_workday=$r['totalkerja'];
				$dataabsent[$empidxx[$i]]['workday']['skr']=$h_workday;
				// echo "100 ".$query."-- hasil ".$h_workday."<br>";
				
				//- DAPATKAN JUMLAH WORKING
				$query="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `totalwork` from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."')";								
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				if (isset($r['totalwork'])){
					list($a,$b,$c)=explode(":",$r['totalwork']);				
				}else{
					$a=0;
				}
				$h_work=floatval($a);
				/*if (floatval($b)>='30'){					
					$h_work.='.5';
				}*/						
				$dataabsent[$empidxx[$i]]['work']['skr']=$h_work;
				
				
				//DAPATKAN STANDARD WORKING
				list($y,$m,$d)=explode("-",$enddate);
				$bulan=strtolower(date('M',strtotime($enddate)));
				/*$query="select * from tbtstandardworka where companyid='".$companyid."' and yearfr='".$y."'";
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$jumlahhari=$r[$bulan];
				$totalwh=$jumlahhari * 8;*/
				
				$query="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `normalhour` from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."')";	
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				if (isset($r['normalhour'])){
					list($a,$b,$c)=explode(":",$r['normalhour']);
				}else{
					$a=0;
				}
				$totalwh=floatval($a);
				/*if (floatval($b)>='30'){
					$totalwh.='.5';
				}*/
				
				$dataabsent[$empidxx[$i]]['totalwhstd']['skr']=$totalwh;
				
				$prcwhstd=0;
				if ($h_work!='0' and  $totalwh!='0'){
					$prcwhstd=round($h_work/$totalwh,2) * 100; 
				}
				
				
				
				$dataabsent[$empidxx[$i]]['prcwhstd']['skr']=$prcwhstd;
				
			}
			
			
			
			
			//3. BARU TAMPILKAN DI REPORT
			$dep='';				
			for ($i=1;$i<=count($empidxx);$i++){
				if ($dep!=$deptxx[$i]){
					$no=0;	
					list($coded,$namad)=explode(",",$deptxx[$i]);
					?>
						</br></br>
						<label>Department : <?php echo $namad;?></label></br>
						<label>Working Hours Report</label></br>
						<label>Month : <?php echo strtoupper($bulan)." ".$y;?></label></br>
						<table id="latein" border="1">						
								<thead>
									<tr bgcolor="#D3D3D3">
										<th>No</th>
										<th style="width:150px">NIK</th>									
										<th style="width:400px">Nama</th>
										<th style="width:300px"># of Active Working Days</th>
										<th style="width:300px">Total Working Hours / Month</th>																			
										<th style="width:300px">Total Standard Working Hours</th>																			
										<th style="width:300px">%</th>	
									</tr>
								</thead>
					<?php
				}
									$no++;
									?>
									<tr>
										<td><?php echo "$no"?></td>
										<td><?php echo $empidxx[$i];?></td>										
										<td><?php echo $namexx[$i];?></td>
										<td><?php echo $dataabsent[$empidxx[$i]]['workday']['skr'];?></td>
										<td><?php echo $dataabsent[$empidxx[$i]]['work']['skr'];?></td>
										<td><?php echo $dataabsent[$empidxx[$i]]['totalwhstd']['skr'];?></td>
										
										<?php 
											//pemberian awarna
											$warnatr='bgcolor="#FFFFFF"';//depault putih 
											if ($dataabsent[$empidxx[$i]]['prcwhstd']['skr']>='100'){
												$warnatr='bgcolor="#00BFFF"'; //deepskyblu
											}elseif ($dataabsent[$empidxx[$i]]['prcwhstd']['skr']>='90' and $dataabsent[$empidxx[$i]]['prcwhstd']['skr']<'100'){
												$warnatr='bgcolor="#9ACD32"'; //yelowgreen
											}elseif ($dataabsent[$empidxx[$i]]['prcwhstd']['skr']>='80' and $dataabsent[$empidxx[$i]]['prcwhstd']['skr']<'90'){
												$warnatr='bgcolor="#FFFF00"'; //kuning
											}elseif ($dataabsent[$empidxx[$i]]['prcwhstd']['skr']>='70' and $dataabsent[$empidxx[$i]]['prcwhstd']['skr']<'80'){
												$warnatr='bgcolor="#FF69B4"';
											}elseif ($dataabsent[$empidxx[$i]]['prcwhstd']['skr']<='70'){
												$warnatr='bgcolor="#FF0000"'; //merah
											}
										?>
										<td <?php echo $warnatr;?>><?php echo $dataabsent[$empidxx[$i]]['prcwhstd']['skr']."%";?></td>										
									</tr>
				
				<?php			
				$dep=$deptxx[$i];
				if (isset($deptxx[$i+1])){
					if ($dep!=$deptxx[$i+1]){
						?>
							</table>
						<?php
					
					}	
				}
			}
			?>
			</br></br>
			<table id="codewarna" border="1">							
				<thead>
					<tr>
						<th>Working Hours</th>
						<th style="width:400px">: Counting from Total Working Hours in Active Working Days vs Standard Working Hours</th>																	
					</tr>
				</thead>
				
				<tr>
					<td bgcolor="#00BFFF"></td>
					<td>Equal 100%</td>
				</tr>
				<tr>
					<td bgcolor="#9ACD32"></td>
					<td>More than 90% but less than 100%</td>
				</tr>
				<tr>
					<td bgcolor="#FFFF00"></td>
					<td>More than 80% but less than 90%</td>
				</tr>
				<tr>
					<td bgcolor="#FF69B4"></td>
					<td>More than 70% but less than 80%</td>
				</tr>
				<tr>
					<td bgcolor="#FF0000"></td>
					<td>More than or equal 70%</td>
				</tr>
			</table>
			
			<br><br>	
			
			<form role="form" action="<?php echo $uri; ?>?menu=pdf_rep_awhadd.php" method="POST" target="_blank">
				  <input type="submit" name="savepdf" id="savepdf" class="button_add" value="Save to PDF"/>	
				  
				  <input type="hidden" class="form-control" id="empid1" name="empid1" value= "<?php echo $_GET['empid']?>">
				  <input type="hidden" class="form-control" id="companyid1" name="companyid1" value= "<?php echo $_GET['companyid']?>">
				  <input type="hidden" class="form-control" id="divisionid1" name="divisionid1" value= "<?php echo $_GET['divisionid']?>">
				  <input type="hidden" class="form-control" id="deptid1" name="deptid1" value= "<?php echo $_GET['deptid']?>">
				  <input type="hidden" class="form-control" id="periode1" name="periode1" value= "<?php echo $_GET['periode']?>">
				  <input type="hidden" class="form-control" id="startdate1" name="startdate1" value= "<?php echo $_GET['startdate']?>">
				  <input type="hidden" class="form-control" id="enddate1" name="enddate1" value= "<?php echo $_GET['enddate']?>">
				  <input type="hidden" class="form-control" id="startdateprev1" name="startdateprev1" value= "<?php echo $_GET['startdateprev']?>">
				  <input type="hidden" class="form-control" id="enddateprev1" name="enddateprev1" value= "<?php echo $_GET['enddateprev']?>">
				  <input type="hidden" class="form-control" id="wa1" name="wa1" value= "<?php echo $_GET['wa']?>">			
			</form>	
			<?php
		}else{
			echo '<script language="javascript">';
			echo 'alert("Data Not Founded")';					
			echo '</script>';
			
			echo '<script language="javascript">';
			echo 'window.history.go(-1);';
			echo '</script>';
		}
		
?>

