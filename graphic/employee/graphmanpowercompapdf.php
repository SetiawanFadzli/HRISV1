<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	session_start();
	ob_start();
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";
	
	session_start();
	// sesuai kan root file mPDF anda
	$nama_dokumen='Rep_Client'; //Beri nama file PDF hasil.
	define('_MPDF_PATH','mpdf60/'); //sesuaikan dengan root folder anda
	include(_MPDF_PATH . "mpdf.php"); //includekan ke file mpdf
	$mpdf=new mPDF('utf-8', 'A4'); // Create new mPDF Document
	//Beginning Buffer to save PHP variables and HTML tags
	ob_start();

	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
	$yearid=$_GET['yearid'];
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	include('phpgraphlib.php');
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Man Power By department</title>

</head>

<body>
<?php
include('../../phpgraphlib.php');
$graph = new PHPGraphLib(500, 350,"tes.jpg");
?>

	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;" rowspan="2"><strong>No</strong></td>
			<td colspan="2" style="border:solid 1px #000; padding:5px; background-color:yellow;" width="190px;" rowspan="2"><strong>Company - Wise</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Jan</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Feb</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Mar</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Apr</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>May</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Jun</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Jul</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Aug</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Sep</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Oct</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Nov</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;" colspan="2"><strong>Dec</strong></td>
		</tr>
		<tr>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Permanent</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Contract</strong></td>
		</tr>
		
		<tr>
			<td style="border:solid 1px #000; padding:5px;">A</td>
			<td style="border:solid 1px #000; padding:5px;" colspan="2">Mitrabahtera Segara Sejati (MBSS)</td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
		</tr>
		<?php
			$arr_area=array(1=>"Head Office","East Kal","South Kal","Jasumba & Other Ind Area");
			for($W=1;$W<=count($arr_area);$W++){
				
		?>
				<tr>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $W;?></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $arr_area[$W];?></td>
					<?php
						FOR($X=1;$X<=12;$X++){
							$mnth=sprintf("%02d",$X);
							
							// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE LEFT(`hiredate`,7)='".$yearid."-".$mnth."' AND `empstsid`='2,Permanent'";
							$S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE (`hiredate`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31') AND `empstsid`='2,Permanent'";
							// $S_Emp="SELECT count(`tbempinfa`.`empid`) as `ttl` FROM `tbemptransfera` INNER JOIN `tbempinfa` ON `tbemptransfera`.`empid`=`tbempinfa`.`empid` WHERE `new_deptid`='$dept' and `approved`='C' AND (`date_active`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31')";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,MYSQLI_ASSOC);
							$Jum_permanent=$D['ttl'];
							$Tot_permanent[$X]+=$Jum_permanent;
							
							// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE (`hiredate`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31') AND `empstsid`='3,Contract'";
							$S="SELECT COUNT(`tbempinfa`.`empid`) AS `ttl` FROM `tbempinfa` INNER JOIN `tbempappointltra` ON `tbempinfa`.`empid`=`tbempappointltra`.`empid`  WHERE ((`datefr`<='".$yearid."-".$mnth."-01' OR `datetl`>='".$yearid."-".$mnth."-31') AND `resigndate`>='".$yearid."-".$mnth."-31')";
							// echo $S."<br/>";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,MYSQLI_ASSOC);
							$Jum_contract=$D['ttl'];
							$Tot_contract[$X]+=$Jum_contract;
					?>
							<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $Jum_permanent;?></td>
							<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $Jum_contract;?></td>
					<?php
						}
					?>
				</tr>
			<?php
			}
			?>
		<tr>
			<td style="border:solid 1px #000; padding:5px;">B</td>
			<td style="border:solid 1px #000; padding:5px;" colspan="2">Mitra Swire CTM (MSC)</td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
		</tr>
		<?php
			$arr_area=array(1=>"Head Office","East Kal","South Kal","Jasumba & Other Ind Area");
			for($W=1;$W<=count($arr_area);$W++){
		?>
				<tr>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $W;?></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $arr_area[$W];?></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
				</tr>
			<?php
			}
			?>
			<tr>
			<td style="border:solid 1px #000; padding:5px;">C</td>
			<td style="border:solid 1px #000; padding:5px;" colspan="2">Mitra Alam Segara Sejati (MASS)</td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
			<td style="border:solid 1px #000; padding:5px;"></td>
		</tr>
		<?php
			$arr_area=array(1=>"Head Office","East Kal","South Kal","Jasumba & Other Ind Area");
			for($W=1;$W<=count($arr_area);$W++){
		?>
				<tr>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $W;?></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $arr_area[$W];?></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
					<td style="border:solid 1px #000; padding:5px;"></td>
				</tr>
			<?php
			}
			?>
			
			<tr>
				<td style="border:solid 1px #000; padding:5px; text-align:center;" colspan="3">TOTAL BY MONTH</td>
				<?php
					FOR($X=1;$X<=12;$X++){
						$OVER['permanent']+=$Tot_permanent[$X];
						$OVER['contract']+=$Tot_contract[$X];
				?>
						<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $Tot_permanent[$X];?></td>
						<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $Tot_contract[$X];?></td>
				<?php
						$OVERALL[$X]=$Tot_permanent[$X] + $Tot_contract[$X];
					}
				?>
			</tr>
			
			<tr>
				<td style="border:solid 1px #000; padding:5px; text-align:center; background-color:yellow;" colspan="3">OVERALL</td>
				<?php
					FOR($X=1;$X<=12;$X++){
				?>
						<td colspan="2" style="border:solid 1px #000; padding:5px; background-color:yellow; text-align:center;"><?php echo $OVERALL[$X];?></td>	
				<?php
					}
				?>
			</tr>
			
			<?php
				$graph->addData($OVER);
				$graph->setTitle(' ');
				$graph->setXValuesHorizontal(true);
				$graph->setGradient('red', 'maroon');
				$graph->createGraph();
			?>
	</table>
	<br/>
	<img width="500" height="350" src="tes.jpg" />
</body>
<?php
// exit;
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
