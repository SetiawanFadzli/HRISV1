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
<h1>  REPORT ABSENT  <br> <?php echo $namapt;?></h1> </br>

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
		// echo "48 =>".$deptid."<br/>";
		$deptid=str_replace("_", "&", $_POST["deptid1"]);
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
		if ($empid!="*" && $empid!=""){
			$sql=" empid='".$empid."'";
		}
		
		if ($companyid!='' && $companyid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="companyid='".$companyid."'";
		}
		
		if ($divisionid!='' && $divisionid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="divisionid='".$divisionid."'";
		}
		
		// echo "81 =>".$deptid."<br/>";
		
		if ($deptid!='' && $deptid!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="deptid='".$deptid."'";
		}
		
		if ($wa!='' && $wa!='*'){
			if ($sql!=''){
				$sql.=' and ';
			}
			$sql.="placeofjob='".$wa."'";
		}
		
		$empidselect='';
		$int=0;
		$query="SELECT * FROM `tbempinfa` where ".$sql." and hiredate <= '".$startdate."' and (resigndate>='".$startdate."' or resigndate<='".$startdate."') order by deptid";
		
		// echo $query."<br/>";
		// exit;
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
				list($y,$m,$d)=explode("-",$enddate);
				$bulan=strtolower(date('M',strtotime($enddate)));
				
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
				
				
				//- DAPATKAN JUMLAH ALPHA
				$h_alpa=0;
				$query="select count(*) as totalalpa from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."') and 
				(descr='Record Not Found')";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				$h_alpa=$r['totalalpa'];
				$dataabsent[$empidxx[$i]]['alpa']['skr']=$h_alpa;	
				
				//DAPATLAN YANG izin
				$totalizin=0;
				$query="SELECT leaveid,leavename from `tbtleavea` where grouped='izin'";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
					$sqlcek="select sum(during) as total1 from tbaleavea where empid ='".$empidxx[$i]."' and (datet between '".$startdate."' and '".$enddate."') and 
				(leaveid='".$r['leaveid'].",".$r['leavename']."')";
					$mysqlcek=sql_query($sqlcek);
					$datacek=sql_fetch_array($mysqlcek,MYSQLI_ASSOC);
					$totalizin+=$datacek['total1'];
					// echo "125 ".$sqlcek." hasil ".$datacek['total1']." toal ".$totalizin."<br>";
				}
				$dataabsent[$empidxx[$i]]['izin']['skr']=$totalizin;
				
				//DAPATKAN YANG CUTI
				$totalcuti=0;
				$query="SELECT leaveid,leavename from `tbtleavea` where grouped='cuti'";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
					$sqlcek="select sum(during) as total1 from tbaleavea where empid ='".$empidxx[$i]."' and (datet between '".$startdate."' and '".$enddate."') and 
				(leaveid='".$r['leaveid'].",".$r['leavename']."')";
				
				
					$mysqlcek=sql_query($sqlcek);
					$datacek=sql_fetch_array($mysqlcek,MYSQLI_ASSOC);
					$totalcuti+=$datacek['total1'];
					
					// echo "125 ".$sqlcek." hasil ".$datacek['total1']." toal ".$totalsick."<br>";
				}
				$dataabsent[$empidxx[$i]]['cuti']['skr']=$totalcuti;
				
				
				//DAPATKAN YANG PERSONAL DINAS
				$totaldinas=0;
				$query="SELECT leaveid,leavename from `tbtleavea` where grouped='dinas'";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
					$sqlcek="select sum(during) as total1 from tbaleavea where empid ='".$empidxx[$i]."' and (datet between '".$startdate."' and '".$enddate."') and 
				(leaveid='".$r['leaveid'].",".$r['leavename']."')";
					$mysqlcek=sql_query($sqlcek);
					$datacek=sql_fetch_array($mysqlcek,MYSQLI_ASSOC);
					$totaldinas+=$datacek['total1'];
					
					// echo "125 ".$sqlcek." hasil ".$datacek['total1']." toal ".$totaldinas."<br>";
				}
				$dataabsent[$empidxx[$i]]['dinas']['skr']=$totaldinas;
				
				
				
				
				$prcabs=0;
				if ($h_alpa!='0' and  $h_workday!='0'){
					$prcabs=round($h_alpa/$h_workday,2) * 100; 
				}
				
				
				
				$dataabsent[$empidxx[$i]]['prcabs']['skr']=$prcabs;
			}
			
			$dep='';	
			$awaltable=0;	
			for ($i=1;$i<=count($empidxx);$i++){
				if ($dep!=$deptxx[$i]){
					$no=0;	
					list($coded,$namad)=explode(",",$deptxx[$i]);
					?>						
						Department : <?php echo $namad;?><br>
						Absent Report<br>
						Month : <?php echo strtoupper($bulan)." ".$y;?><br>
						<table id="latein" border="1">						
								<thead>
									<tr bgcolor="#D3D3D3">
										<th>No</th>
										<th style="width:150px;font-size: 35px;">NIK</th>									
										<th style="width:400px;font-size: 35px;">Nama</th>
										<th style="width:300px;font-size: 35px;"># of Active Working Days</th>
										<th style="width:300px;font-size: 35px;"># of Leave</th>																			
										<th style="width:300px;font-size: 35px;"># of Sick</th>																			
										<th style="width:300px;font-size: 35px;"># of Personal Matters</th>																			
										<th style="width:300px;font-size: 35px;">Total of Absenteisnm Days</th>																			
										<th style="width:300px;font-size: 35px;">% Absenteisnm</th>	
										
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
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['cuti']['skr'];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['izin']['skr'];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['dinas']['skr'];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['alpa']['skr'];?></td>
										
										<?php 
											//pemberian awarna
											$warnatr='bgcolor="#FFFFFF"';//depault putih 
											if ($dataabsent[$empidxx[$i]]['prcabs']['skr']=='0'){
												$warnatr='bgcolor="#00BFFF"'; //deepskyblu
											}elseif ($dataabsent[$empidxx[$i]]['prcabs']['skr']>'0' and $dataabsent[$empidxx[$i]]['prcabs']['skr']<'10'){
												$warnatr='bgcolor="#9ACD32"'; //yelowgreen
											}elseif ($dataabsent[$empidxx[$i]]['prcabs']['skr']>='10' and $dataabsent[$empidxx[$i]]['prcabs']['skr']<'20'){
												$warnatr='bgcolor="#FFFF00"'; //kuning
											}elseif ($dataabsent[$empidxx[$i]]['prcabs']['skr']>='20' and $dataabsent[$empidxx[$i]]['prcabs']['skr']<'30'){
												$warnatr='bgcolor="#FF69B4"';
											}elseif ($dataabsent[$empidxx[$i]]['prcabs']['skr']>='30'){
												$warnatr='bgcolor="#FF0000"'; //merah
											}
										?>
										<td <?php echo $warnatr;?> style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['prcabs']['skr']."%";?></td>										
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
			<table id="codewarna" border="1">							
				<thead>
					<tr>
						<th>Absenteisnm</th>
						<th style="width:400px">: Counting from Total Days of Leave, Sick, & Personal Matters</th>																	
					</tr>
				</thead>
				
				<tr>
					<td bgcolor="#00BFFF"></td>
					<td>Equal 0%</td>
				</tr>
				<tr>
					<td bgcolor="#9ACD32"></td>
					<td>More than 0% but less than 10%</td>
				</tr>
				<tr>
					<td bgcolor="#FFFF00"></td>
					<td>More than 10% but less than 20%</td>
				</tr>
				<tr>
					<td bgcolor="#FF69B4"></td>
					<td>More than 20% but less than 30%</td>
				</tr>
				<tr>
					<td bgcolor="#FF0000"></td>
					<td>More than or equal 30%</td>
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
$mpdf->Output($nama_dokumen.".pdf" ,'I');
exit;
?>
