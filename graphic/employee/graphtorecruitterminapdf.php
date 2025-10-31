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

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$yearid=$_GET['yearid'];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	include('phpgraphlib.php');
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Turn Over Ratio <?php echo $_GET['yearid'];?></title>

</head>

<body>
<?php
include('../../phpgraphlib.php');
$graph = new PHPGraphLib(500, 350,"tes.jpg");
/*$data = array(12124, 5535, 43373, 22223, 90432, 23332, 15544, 24523, 32778, 
	38878, 28787, 33243, 34832, 32302);
$graph->addData($data);
$graph->setTitle('Widgets Produced');
$graph->setGradient('red', 'maroon');
$graph->createGraph();*/
?>

	<span>Turn Over Ration <?php echo $_GET['yearid'];?></span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Month</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>In</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Out</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" ><strong>Number of Employee</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>TO Ration</strong></td>
		</tr>
		<?php
			$Arr_month=array(1=>"Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
			for($a=1;$a<=12;$a++){
				$bulan=sprintf("%02d",$a);
				$hiringdate=$yearid."-".$bulan;
				// (`date_active`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31')
				$S="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `hiredate`<='".$yearid."-".$bulan."-01'";
				// echo $S."<br/>";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$jumin[$a]=$D['ttl'];
				$total_jumin+=$jumin[$a];
				
				$S="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `resigndate`<='".$yearid."-".$bulan."-31'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$jumout[$a]=$D['ttl'];
				$total_jumout+=$jumout[$a];
				
				$S="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active' && LEFT(`resigndate`,7)<>'$hiringdate'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$jumemp[$a]=$D['ttl'];
				$total_jumemp+=$jumemp[$a];
				
				$ratio[$a]=($jumout[$a] / $jumemp[$a]) * 100;
				$total_ratio+=$ratio[$a];
		?>
			<tr>
				<td  style="border:solid 1px #000; padding:5px;"><?php echo $Arr_month[$a];?></td>
				<td  style="border:solid 1px #000; padding:5px;"><?php echo $jumin[$a];?></td>
				<td  style="border:solid 1px #000; padding:5px;"><?php echo $jumout[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;" ><?php echo $jumemp[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $ratio[$a];?>%</td>
			</tr>
		<?php
			}
			$ave_jumin=$total_jumin/12;
			$ave_jumout=$total_jumout/12;
			$ave_jumemp=$total_jumemp/12;
			$ave_jumratio=$total_ratio/12;
		?>
		<tr>
			<td  style="border:solid 1px #000; padding:5px;">Average</td>
			<td  style="border:solid 1px #000; padding:5px;"><?php echo $ave_jumin;?></td>
			<td  style="border:solid 1px #000; padding:5px;"><?php echo $ave_jumout;?></td>
			<td style="border:solid 1px #000; padding:5px;" ><?php echo $ave_jumemp;?></td>
			<td style="border:solid 1px #000; padding:5px;"><?php echo $ave_jumratio;?>%</td>
		</tr>
		<tr>
			<td  style="border:solid 1px #000; padding:5px;">Total</td>
			<td  style="border:solid 1px #000; padding:5px;"><?php echo $total_jumin;?></td>
			<td  style="border:solid 1px #000; padding:5px;"><?php echo $total_jumout;?></td>
			<td style="border:solid 1px #000; padding:5px;" ><?php echo $total_jumemp;?></td>
			<td style="border:solid 1px #000; padding:5px;"><?php echo $total_ratio;?>%</td>
		</tr>
	</table>
	<br/>
	<span>Hiring</span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" rowspan="2">Hired - Month</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" colspan="2">Manager Up</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" colspan="2">Supervisor</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" colspan="2">Staff</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" >Non Staff</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" rowspan="2">Total</td>
		</tr>
		<tr>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">From IEG</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">External</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">From IEG</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">External</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">From IEG</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">External</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Local Hired</td>
		</tr>
		<?php
			$Arr_month=array(1=>"Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
			for($a=1;$a<=12;$a++){
				$bulan=sprintf("%02d",$a);
				$hiringdate=$yearid."-".$bulan;
				// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` LIKE '%manager%' AND LEFT(`hiredate`,7)='$hiringdate'";
				$S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` LIKE '%manager%' AND `hiredate`<='".$yearid."-".$bulan."-01'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);//
				$jum_manager[$a]=$D['ttl'];
				
				// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` LIKE '%supervisor%' AND LEFT(`hiredate`,7)='$hiringdate'";
				$S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` LIKE '%supervisor%' AND `hiredate`<='".$yearid."-".$bulan."-01'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);//
				$jum_supervisor[$a]=$D['ttl'];
				
				// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` =  'STF,Staff' AND LEFT(`hiredate`,7)='$hiringdate'";
				$S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` =  'STF,Staff' AND `hiredate`<='".$yearid."-".$bulan."-01'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);//
				$jum_staff[$a]=$D['ttl'];
				
				// $S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` =  'NSTF,Non Staff' AND LEFT(`hiredate`,7)='$hiringdate'";
				$S="SELECT COUNT(`empid`) AS `ttl` FROM `tbempinfa` WHERE `titleid` =  'NSTF,Non Staff' AND `hiredate`<='".$yearid."-".$bulan."-01'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);//
				$jum_non_staff[$a]=$D['ttl'];
				
				$TOTAL_JUM=$jum_manager[$a] + $jum_supervisor[$a] + $jum_staff[$a] + $jum_non_staff[$a];
		?>
			<tr>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $Arr_month[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;">0</td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_manager[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;">0</td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_supervisor[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;">0</td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_staff[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_non_staff[$a];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $TOTAL_JUM;?></td>
			</tr>
		<?php
			}
		?>
	</table>
	<br/><br/><br/><br/>
	<span>Terminating</span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Month</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Pension</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Resign</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Rationalization</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Discplinary Action</td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;">Total</td>
		</tr>
		<?php
			for($a=1;$a<=12;$a++){
				$bulan=sprintf("%02d",$a);
				$hiringdate=$yearid."-".$bulan;
				$S="SELECT COUNT(`empid`) as `ttl` FROM `tbempresret` WHERE LEFT(`date`,7)='$hiringdate' AND `type`='Retired'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$D_retired[$a]+=$D['ttl'];
				
				$S="SELECT COUNT(`empid`) as `ttl` FROM `tbempresret` WHERE LEFT(`date`,7)='$hiringdate' AND `type`='Resign'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$D_resign[$a]+=$D['ttl'];
				
				$S="SELECT COUNT(`empid`) as `ttl` FROM `tbempresret` WHERE LEFT(`date`,7)='$hiringdate' AND `type`='Rationalization'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$D_rationalization[$a]+=$D['ttl'];
				
				$S="SELECT COUNT(`empid`) as `ttl` FROM `tbempresret` WHERE LEFT(`date`,7)='$hiringdate' AND `type`='Discplinary Action'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$D_disc[$a]+=$D['ttl'];
				
				$Total[$a]=$D_retired[$a] + $D_resign[$a] + $D_rationalization[$a] + $D_disc[$a];
				
		?>
				<tr>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $Arr_month[$a];?></td>
					<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $D_retired[$a];?></td>
					<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $D_resign[$a];?></td>
					<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $D_rationalization[$a];?></td>
					<td style="border:solid 1px #000; padding:5px; text-align:center;"><?php echo $D_disc[$a];?></td>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $Total[$a];?></td>
				</tr>
		<?php
			}
		?>
	</table>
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
