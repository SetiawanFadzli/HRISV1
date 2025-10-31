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
		
		
		//2. BARU PROSES EMPLOYEE YANG SUDAH DIFILETR MULAI BULAN INI KEBELAKANG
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
				
				//- DAPATKAN JUMLAH TELATNYA
				$query="select COUNT(*) AS totaltelat from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."') and 
				(late<>'00:00')";
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_late=$r['totaltelat'];				
				
				$prcnlate="0";
				if ($h_late<>'0'){
					$prcnlate=round($h_late/$h_workday,2) * 100;
				}
				$dataabsent[$empidxx[$i]]['late']['skr']=$h_late;
				$dataabsent[$empidxx[$i]]['prclate']['skr']=$prcnlate;
				
				
				//- DAPATKAN JUMLAH ALPHA
				$h_alpa=0;
				$query="select count(*) as totalalpa from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."') and 
				(descr='Record Not Found')";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_alpa=$r['totalalpa'];
				$dataabsent[$empidxx[$i]]['alpa']['skr']=$h_alpa;	

				
				//********************************* B. PENGECEKKAN 1 BULAN KEBELAKANG ***************************************************************************/
				//- DAPATKAN JUMLAH MASUKNYA/TOTAL KERJA
				$h_workday=0;
				$h_late=0;								
				$query="select COUNT(*) AS totalkerja from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdateprev."' and '".$enddateprev."') and 
				(timein!='' or timeout!='')";
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_workday=$r['totalkerja'];
				$dataabsent[$empidxx[$i]]['workday']['prev']=$h_workday;
				
				
				//- DAPATKAN JUMLAH TELATNYA
				$query="select COUNT(*) AS totaltelat from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdateprev."' and '".$enddateprev."') and 
				(late<>'00:00')";
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_late=$r['totaltelat'];	
				
				$prcnlateprev="0";
				if ($h_late<>'0'){
					$prcnlateprev=round($h_late/$h_workday,2) * 100;					
				}
				
				
				// echo "168 yang bulan 1 ke belakang ".$lateprev1." dari ".$h_late."/".$h_workday."  hasil ".$prcnlateprev."<br>";
				$dataabsent[$empidxx[$i]]['workday']['prev']=$h_workday;
				$dataabsent[$empidxx[$i]]['late']['prev']=$h_late;
				$dataabsent[$empidxx[$i]]['prclate']['prev']=$prcnlateprev;
				
				
				//****************************** C. BULAN KEBELAKANG SAMPAI JANUARI **********************************************************************/
				list($y1,$n1,$d1)= explode("-",$startdate);
				list($yy,$nn,$dd)= explode("-",$startdateprev);
				if ($n1>1){//jika penegcekkan mulai januari gak usah dilihat kebelakang			
					$h_workday_per=0;
					$h_late_per=0;	
					$prcnlateper="0";
					$countmonth=0;
					$jumlahperlate=0;
					for ($sd=floatval($nn)-1;$sd>=1;$sd--){	
						$countmonth++;
						$ulangper=$yy . "-" . sprintf("%02d", $sd)."-01";		
						$maxdays = date('t',strtotime($ulangper));
						$endulangper=$yy . "-" . sprintf("%02d", $sd)."-".$maxdays;		
						
						//- DAPATKAN JUMLAH MASUKNYA/TOTAL KERJA
						$query="select COUNT(*) AS totalkerja from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$ulangper."' and '".$endulangper."') and 
						(timein!='' or timeout!='')";
						$mysql=sql_query($query);				
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$h_workday_per=$r['totalkerja'];
						
						
						
						//- DAPATKAN JUMLAH TELATNYA
						$query="select COUNT(*) AS totaltelat from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$ulangper."' and '".$endulangper."') and 
						(late<>'00:00')";						
						$mysql=sql_query($query);				
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$h_late_per=$r['totaltelat'];	
						if ($h_late_per<>'0'){
							$prcnlateper+=round($h_late_per/$h_workday_per,2) * 100; 							
							$hasilnya=round($h_late_per/$h_workday_per,2) * 100; 
						}
					}
					
					$jumlahperlate=round(($prcnlateper + ($prcnlateprev))/($countmonth+1),0);
					$dataabsent[$empidxx[$i]]['prclateper']=$jumlahperlate; //total late dari januari sampai n					
				}
			}
			
			
			?>
			<label><center><font size="6">Late IN Report</font></center></label></br>
			<?php
			
			//3. BARU TAMPILKAN DI REPORT
			
		  
		  
			$dep='';			
			$cekdeptada=1;			
			$isigraphic="['Month'";	
			$datagrpskr='';
			$datagrpprev='';
			for ($i=1;$i<=count($empidxx);$i++){
				if ($dep!=$deptxx[$i]){
					
					//buat graphic
					if ($dep!=""){
						$cekdeptada++;//buat graphic
						if ($datagrpskr!=''){
							$datagrpskr.=',';
						}
						
						$datagrpskr.=round($prclategrppskr/$no,0);
						// echo "makaHasilSKR ".$prclategrppskr." gabungan ".$datagrpskr."<br>";
						
						if ($datagrpprev!=''){
							$datagrpprev.=',';
						}
						$datagrpprev.=round($prclategrpprev/$no,0);
						// echo "makaHasilPrev ".$prclategrpprev." gabungan ".$datagrpprev."<br><br>";
					}
					$no=0;
					$prclategrpprev=0;
					$prclategrppskr=0;
					
					//end buat graphic
					list($coded,$namad)=explode(",",$deptxx[$i]);
					$isigraphic.=",'".$namad."'";
					?>
						</br></br>
						<label style="font-family: Calibri;">Department : <?php echo $namad;?></label></br>
						<label style="font-family: Calibri;">EMPLOYEES WORKING DAYS</label></br>
						<table id="latein" border="1" style="font-family: Calibri;">						
								<thead>
									<tr bgcolor="#D3D3D3">
										<th>No</th>
										<th style="width:150px">NIK</th>									
										<th style="width:400px">Nama</th>
										<th style="width:300px"># of Active Working Days</th>
										<th style="width:300px">% Late in Last Month</th>																			
										<th style="width:300px">% Late in This Month</th>																			
										<th style="width:300px">Status</th>	
										<th style="width:300px"># No Description This Month</th>	
										<th style="width:300px">Average Late in Up to <?php echo date('M-Y',strtotime($periode));?></th>										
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
										<?php 											
											//pemberian awarna
											$warnatr='bgcolor="#FFFFFF"';//depault putih 
											if ($dataabsent[$empidxx[$i]]['prclate']['prev']<=1){
												$warnatr='bgcolor="#00BFFF"'; //deepskyblu
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']>=5 and $dataabsent[$empidxx[$i]]['prclate']['prev']<10){												
												$warnatr='bgcolor="#9ACD32"'; //yelowgreen
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']>=10 and $dataabsent[$empidxx[$i]]['prclate']['prev']<20){
												$warnatr='bgcolor="#FFFF00"'; //kuning
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']>=20 and $dataabsent[$empidxx[$i]]['prclate']['prev']<30){
												$warnatr='bgcolor="#FF69B4"';
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']>=30){
												$warnatr='bgcolor="#FF0000"'; //merah
											}
											
										?>
										<td <?php echo $warnatr;?>><?php echo $dataabsent[$empidxx[$i]]['prclate']['prev']."%";?></td>
										<?php 
											//pemberian awarna
											$warnatr='bgcolor="#FFFFFF"';//depault putih 
											if ($dataabsent[$empidxx[$i]]['prclate']['skr']<='1'){
												$warnatr='bgcolor="#00BFFF"'; //deepskyblu
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['skr']>='5' and $dataabsent[$empidxx[$i]]['prclate']['skr']<'10'){
												$warnatr='bgcolor="#9ACD32"'; //yelowgreen
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['skr']>='10' and $dataabsent[$empidxx[$i]]['prclate']['skr']<'20'){
												$warnatr='bgcolor="#FFFF00"'; //kuning
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['skr']>='20' and $dataabsent[$empidxx[$i]]['prclate']['skr']<'30'){
												$warnatr='bgcolor="#FF69B4"';
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['skr']>='30'){
												$warnatr='bgcolor="#FF0000"'; //merah
											}
											$prclategrpprev+=$dataabsent[$empidxx[$i]]['prclate']['prev'];
											$prclategrppskr+=$dataabsent[$empidxx[$i]]['prclate']['skr'];
											// echo "grplate ".$dataabsent[$empidxx[$i]]['prclate']['prev']."<br>";
										?>
										<td <?php echo $warnatr;?>><?php echo $dataabsent[$empidxx[$i]]['prclate']['skr']."%";?></td>
										
										<td><?php 											
											if (floatval($dataabsent[$empidxx[$i]]['prclate']['prev'])>floatval($dataabsent[$empidxx[$i]]['prclate']['skr'])){
												?><strong>&#9650; <?php 
											}elseif (floatval($dataabsent[$empidxx[$i]]['prclate']['prev'])<floatval($dataabsent[$empidxx[$i]]['prclate']['skr'])){
												?><strong>&#9660; <?php 
											}elseif (floatval($dataabsent[$empidxx[$i]]['prclate']['prev'])==floatval($dataabsent[$empidxx[$i]]['prclate']['skr'])){
												?><strong>&#8660; <?php 
											}
											?></td>
										<td><?php echo $dataabsent[$empidxx[$i]]['alpa']['skr'];?></td>
										<td><?php echo $dataabsent[$empidxx[$i]]['prclateper'];?></td>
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
				if ($i==count($empidxx)){
					//buat graphic
					if ($dep!=""){
						$cekdeptada++;//buat graphic
						if ($datagrpskr!=''){
							$datagrpskr.=',';
						}
						
						$datagrpskr.=round($prclategrppskr/$no,0);
						// echo "makaHasilSKR ".$prclategrppskr." gabungan ".$datagrpskr."<br>";
						
						if ($datagrpprev!=''){
							$datagrpprev.=',';
						}
						$datagrpprev.=round($prclategrpprev/$no,0);
						// echo "makaHasilPrev ".$prclategrpprev." gabungan ".$datagrpprev."<br><br>";
					}
				}
			}
			$isigraphic.="],";
			
			$isigraphic.="['".date("M",strtotime($startdateprev))."',".$datagrpprev."],";
			$isigraphic.="['".date("M",strtotime($startdate))."',".$datagrpskr."]";
			// echo "SKR ".$datagrpskr."<br>";
						
			// echo "PREV ".$datagrpprev."<br>";
						
			//echo "isi grp ".$isigraphic."<br>";
			
			?>
			</br></br>
			
			<table style="font-family: Calibri;">
				<tr>
					<td>
							<table id="codewarna" border="1">							
				<thead>
					<tr>
						<th>Late in</th>
						<th style="width:400px; font-family: Calibri;"> Counting from # of Active Working Days (Include Business Trip)</th>											
						<th style="width:300px">Description</th>											
					</tr>
				</thead>
				
				<tr>
					<td bgcolor="#00BFFF"></td>
					<td>LATE ONCE A MONTH</td>
					<td>Less than or equal 5%</td>
				</tr>
				<tr>
					<td bgcolor="#9ACD32"></td>
					<td>LATE TWICE A MONTH</td>
					<td>More than 5% but less than 10%</td>
				</tr>
				<tr>
					<td bgcolor="#FFFF00"></td>
					<td>LATE 3-4 DAYS A MONTH</td>
					<td>More than 10% but less than 20%</td>
				</tr>
				<tr>
					<td bgcolor="#FF69B4"></td>
					<td>LATE 5-6 DAYS A MONTH</td>
					<td>More than 20% but less than 30%</td>
				</tr>
				<tr>
					<td bgcolor="#FF0000"></td>
					<td><?php echo "LATE 7 >= IN ONE MONTH" ?></td>
					<td>More than or equal 30%</td>
				</tr>
			</table>
					</td>
					<td>
						<table>
					<tr>
						<td>#NO</td>
						<td>Description means:</td>
					</tr>
					<tr>
						<td>1.</td>
						<td>No Information to HC</td>
					</tr>
					<tr>
						<td>2.</td>
						<td>Diagnose Letter from Medical Doctor</td>
					</tr>
					<tr>
						<td>3.</td>
						<td>Employee Personal Issue <br/> (without using leave permit)</td>
					</tr>
					<tr>
						<td>4.</td>
						<td>Absenteisnm</td>
					</tr>
					<tr>
						<td colspan="2">NO DESCRIPTION AMOUNT(S) WILL DEDUCT TO THE LEAVE BALANCE ACCEPTANCE EXPLANATION</td>
					</tr>
				</table>
					</td>
				</tr>
			</table>
			
			
			
			
				
			
			
			<br><br>	
			
			<form role="form" action="<?php echo $uri; ?>?menu=pdf_rep_lateinadd.php" method="POST" target="_blank">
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
		
		
		if ($cekdeptada>2){
			// echo "lebih 2";
		}else{
			// echo "cuma 1";
		}
?>	
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
	
    <script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          <?php
			echo $isigraphic;
		  ?>
        ]);

        var options = {
          chart: {
            title: 'Late IN Graphic',
            subtitle: 'By Department, From :<?php echo date("M",strtotime($startdateprev)).' to '.date("M-Y",strtotime($startdate));?>',
          }
        };

        var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
    </script>
	<br><br>
<div id="columnchart_material" style="width: 1000px; height: 500px;"></div>
