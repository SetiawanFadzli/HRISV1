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
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	include('phpgraphlib.php');
	$Year=$_GET['yearfr'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>

</head>

<body>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td style="border:solid 1px black; padding:5px; background-color:yellow;" rowspan="2">Month</td>
			<td colspan="3" style="border:solid 1px black; background-color:yellow; padding:5px; text-align:center;">Internal Movement</td>
		</tr>
		<tr>
			<td style="border:solid 1px black; padding:5px; background-color:yellow;">Promotion</td>
			<td style="border:solid 1px black; padding:5px; background-color:yellow;">Mutation</td>
			<td style="border:solid 1px black; padding:5px; background-color:yellow;">Promotion - Mutation</td>
		</tr>
		<?php
			$Arr_month=array(1=>"Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
			for($r=1;$r<=12;$r++){
				$MONTH=sprintf("%02d",$r);
				$date_active=$Year . "-" .$MONTH;
				 $S="SELECT * FROM `tbemptransfera` WHERE LEFT(`date_active`,7)='$date_active'";
				 // echo $S;
				 // exit;
				 $Q=sql_query($S);
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					// echo "s <br/>";
					if(strtolower($D['type_transfer'])=="promotion"){
						$jumlah_pro[$r]++;
						$total_pro+=$jumlah_pro[$r];
					}
					
					if(strtolower($D['type_transfer'])=="mutation"){
						$jumlah_mut[$r]++;
						$total_mut+=$jumlah_mut[$r];
					}
					
					if(strtolower($D['type_transfer'])=="promotion - mut"){
						$jumlah_pro_mut[$r]++;
						$total_pro_mut+=$jumlah_pro_mut[$r];
					}
				}
		?>
				<tr>
					<td style="border:solid 1px black; padding:5px;"><?php echo $Arr_month[$r];?></td>
					<td style="border:solid 1px black; text-align:center;"><?php echo $jumlah_pro[$r];?></td>
					<td style="border:solid 1px black; text-align:center;"><?php echo $jumlah_mut[$r];?></td>
					<td style="border:solid 1px black; text-align:center;"><?php echo $jumlah_pro_mut[$r];?></td>
				</tr>
		<?php
			}
		?>
		<tr>
			<td style="border:solid 1px black; padding:5px;">Total</td>
			<td style="border:solid 1px black; text-align:center;"><?php echo $total_pro;?></td>
			<td style="border:solid 1px black; text-align:center;"><?php echo $total_mut;?></td>
			<td style="border:solid 1px black; text-align:center;"><?php echo $total_pro_mut;?></td>
		</tr>
	</table>
</body>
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
