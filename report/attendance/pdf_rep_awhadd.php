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
<h1>  REPORT WORKING HOURS  <br> <?php echo $namapt;?></h1> </br>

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
				// echo "100 ".$query."-- hasil ".$h_workday."<br>";
				
				//- DAPATKAN JUMLAH WORKING
				$query="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `totalwork` from rpt_dailytsa_fix where empid ='".$empidxx[$i]."' and (datem between '".$startdate."' and '".$enddate."')";				
				$mysql=sql_query($query);				
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				list($a,$b,$c)=explode(":",$r['totalwork']);				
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
				list($a,$b,$c)=explode(":",$r['normalhour']);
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
			
			$dep='';	
			$awaltable=0;	
			for ($i=1;$i<=count($empidxx);$i++){
				if ($dep!=$deptxx[$i]){
					$no=0;	
					list($coded,$namad)=explode(",",$deptxx[$i]);
					?>						
						Department : <?php echo $namad;?><br>
						Late In Report<br>
						Month : <?php echo strtoupper($bulan)." ".$y;?><br>
						<table id="latein" border="1">						
								<thead>
									<tr bgcolor="#D3D3D3">
										<th>No</th>
										<th style="width:150px;font-size: 35px;">NIK</th>									
										<th style="width:400px;font-size: 35px;">Nama</th>
										<th style="width:300px;font-size: 35px;"># of Active Working Days</th>
										<th style="width:300px;font-size: 35px;">Total Working Hours / Month</th>																			
										<th style="width:300px;font-size: 35px;">Total Standard Working Hours</th>																			
										<th style="width:300px;font-size: 35px;">%</th>	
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
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['work']['skr'];?></td>
										<td style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['totalwhstd']['skr'];?></td>
										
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
										<td <?php echo $warnatr;?> style="font-size: 35px;"><?php echo $dataabsent[$empidxx[$i]]['prcwhstd']['skr']."%";?></td>										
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
