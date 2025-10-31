<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
// session_start();
// sesuai kan root file mPDF anda
$nama_dokumen='LateIN'; //Beri nama file PDF hasil.
define('_MPDF_PATH','mpdf60/'); //sesuaikan dengan root folder anda
include(_MPDF_PATH . "mpdf.php"); //includekan ke file mpdf
$mpdf=new mPDF('utf-8', 'A4'); // Create new mPDF Document
//Beginning Buffer to save PHP variables and HTML tags
ob_start();


$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
list($idpt,$namapt)=explode(",",$companyid);
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
echo $grabber;

?>

<table border='0' align='LEFT'>
<tr>
<th width="900px">
<h1 style="font-family: Calibri;">  EMPLOYEES WORKING DAYS  <br> <?php echo $namapt;?></h1> </br>

</th>
</tr>
</table>
<hr style="height:3px;" />

<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_crypt.php"; ?>
<?php include "function_file/function_cookies.php"; ?>
<?php include "function_file/function_getsys.php"; ?>
<?php
		
		$empid=$_POST['empid1'];
		$companyid=$_POST['companyid1'];
		$divisionid=$_POST['divisionid1'];
		$divisionid=str_replace("_", "&", $_POST["divisionid1"]);	
		$deptid=$_POST['deptid1'];
		$deptid=str_replace("_", "&", $_POST["deptid"]);
		$periode=$_POST['periode1'];
		$startdate=$_POST['startdate1'];
		
		$enddate=$_POST['enddate1'];
		$startdateprev=$_POST['startdateprev1'];
		$enddateprev=$_POST['enddateprev1'];
		$wa=$_POST['wa1'];		
		
		// echo "perd ".date('M-Y',strtotime($periode));exit;
		// echo "empid ".$empid." companyid ".$companyid." div ".$divisionid." dept ".$deptid." peri ".$periode." start ".$startdate." end ".$enddate." prev start ".$startdateprev." endprev ".$enddateprev;exit;
		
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
			
			$dep='';	
			$awaltable=0;	
			for ($i=1;$i<=count($empidxx);$i++){
				if ($dep!=$deptxx[$i]){					
					$no=0;	
					list($coded,$namad)=explode(",",$deptxx[$i]);
					?>						
						<span style="font-family: Calibri;">Department : <?php echo $namad;?></span><br>
						<span style="font-family: Calibri;">EMPLOYEES WORKING DAYS</span><br>
						<table id="latein" border="1" style="font-family: Calibri;">						
								<thead>
									<tr bgcolor="#D3D3D3">
										<th style="font-size: 35px;">No</th>
										<th style="width:150px;font-size: 35px;">NIK</th>									
										<th style="width:400px;font-size: 35px;">Nama</th>
										<th style="width:300px;font-size: 35px;"># of Active Working Days</th>
										<th style="width:300px;font-size: 35px;">% Late in Last Month</th>																			
										<th style="width:300px;font-size: 35px;">% Late in This Month</th>																			
										<th style="width:300px;font-size: 35px;">Status</th>	
										<th style="width:300px;font-size: 35px;"># No Description This Month</th>	
										<th style="width:300px;font-size: 35px;">Average Late in Up to <?php echo date('M-Y',strtotime($periode));?></th>										
									</tr>
								</thead>
					<?php
				}
									$no++;
									?>
									<tr>
										<td style="font-size: 35px;"><?php echo "$no"?></td>
										<td style="font-size: 35px;"><?php echo $empidxx[$i];?></td>										
										<td style="font-size: 35px;"><?php echo $namexx[$i];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['workday']['skr'];?></td>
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
										<td <?php echo $warnatr;?> style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['prclate']['prev']."%";?></td>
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
										?>
										<td <?php echo $warnatr;?> style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['prclate']['skr']."%";?></td>
										
										<td style="font-size: 35px;"><?php 
											if ($dataabsent[$empidxx[$i]]['prclate']['prev']>$dataabsent[$empidxx[$i]]['prclate']['skr']){
												?><strong>&#9650; <?php 
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']<$dataabsent[$empidxx[$i]]['prclate']['skr']){
												?><strong>&#9660; <?php 
											}elseif ($dataabsent[$empidxx[$i]]['prclate']['prev']==$dataabsent[$empidxx[$i]]['prclate']['skr']){
												?><strong>&#8660; <?php 
											}
											?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['alpa']['skr'];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['prclateper'];?></td>
									</tr>
				
				<?php			
				$dep=$deptxx[$i];
				if ($dep!=$deptxx[$i+1]){
					?>
						</table>
						<br><br>
					<?php
				
				}
			}
			?>
			<br><br>
			<table style="font-size:10px; font-family: Calibri;">
				<tr>
					<td>
							<table id="codewarna" border="1">							
				<thead>
					<tr>
						<th>Late in</th>
						<th style="width:200px; font-family: Calibri;"> Counting from # of Active Working Days (Include Business Trip)</th>											
						<th style="width:100px">Description</th>											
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
					<td valign="top">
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
<?php

//Batas file sampe sini
$html = ob_get_contents(); //Proses untuk mengambil hasil dari OB..
ob_end_clean();

//$stylesheet = file_get_contents('css/zebra.css');
//Here convert the encode for UTF-8, if you prefer the ISO-8859-1 just change for $mpdf->WriteHTML($html);
$mpdf->WriteHTML($stylesheet,1);

$mpdf->WriteHTML(utf8_encode($html));
// echo "masuk";exit;
$mpdf->Output($nama_dokumen.".pdf" ,'I');
exit;
?>
