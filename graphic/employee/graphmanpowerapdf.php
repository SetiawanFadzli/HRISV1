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
<title>Head Count</title>

</head>

<body>
<?php
include('../../phpgraphlib.php');
$graph = new PHPGraphLib(500, 350,"tes.jpg");
?>
	<span>Head Count Data by Level <?php echo $_GET['yearid'];?></span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>No</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;" width="190px;"><strong>Level</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jan</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" ><strong>Feb</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Mar</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Apr</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>May</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jun</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jul</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Aug</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Sep</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Oct</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Nov</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Dec</strong></td>
		</tr>
		<?php
			$S="Select * from `tbttitlea` where `titlename`<>'Committee' && `titlename`<>'Commissioner' && `titlename`<>'Director'";
			$Q=sql_query($S);
			$No=0;
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$No++;
				$level=$D['titlename'];
				// $level= str_replace(" ","<br/>",$level);
				$lvl=$D['titleid'].",".$level;
				echo $lvl."<br/>";
				$JUMLAH=array();
				$total_jumlah=0;
				for($a=1;$a<=12;$a++){
					$mnth=sprintf("%02d",$a);
					// $S_Emp="SELECT * FROM `tbempinfa` WHERE `titleid`='$lvl' and LEFT(`hiredate`,7)='".$yearid."-".$mnth."'";
					 // $S_Emp="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `titleid`='$lvl' and (`hiredate`>='".$yearid."-".$mnth."-01')";
					// $S_Emp="SELECT count(`empid`) as `ttl` FROM `tbemptransfera` WHERE `new_level`='$lvl' and `approved`='C' AND LEFT(`date_active`,7)'".$yearid."-".$mnth."'";
					$S_Emp="SELECT count(`tbempinfa`.`empid`) as `ttl` FROM `tbemptransfera` INNER JOIN `tbempinfa` ON `tbemptransfera`.`empid`=`tbempinfa`.`empid` WHERE `new_level`='$lvl' and `approved`='C' AND (`date_active`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31')";
					// echo $S_Emp."<br/>";
					$Q_Emp=sql_query($S_Emp);
					$D_Emp=sql_fetch_array($Q_Emp,MYSQLI_ASSOC);
					$JUMLAH[$a]=$D_Emp['ttl'];
					$total_jumlah+=$JUMLAH[$a];
					
					if(strtolower($level)=="general manager"){
						$Jumlah_general_manager[$a]+=$JUMLAH[$a];
					}
					
					if(strtolower($level)=="manager" || strtolower($level)=="senior manager"){
						$Jumlah_manager[$a]+=$JUMLAH[$a];
					}
					
					if(strtolower($level)=="senior supervisor" || strtolower($level)=="supervisor"){
						$Jumlah_supervisor[$a]+=$JUMLAH[$a];
					}
					
					if(strtolower($level)=="senior staff" || strtolower($level)=="staff"){
						$Jumlah_staff[$a]+=$JUMLAH[$a];
					}
					
					if(strtolower($level)=="non staff"){
						// echo "masuk sini";
						$Jumlah_non_staff[$a]+=$JUMLAH[$a];
					}
				}
				// exit;
				$data[substr($level,0,10)]=$total_jumlah;
		?>
			<tr>
				<td style="border:solid 1px #000; padding:5px;"><strong><?php echo $No;?></strong></td>
				<td style="border:solid 1px #000; padding:5px;" width="190px;"><strong><?php echo $level;?></strong></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[1];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[2];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[3];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[4];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[5];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[6];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[7];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[8];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[9];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[10];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[11];?></td>
				<td style="border:solid 1px #000; padding:5px;"><?php echo $JUMLAH[12];?></td>
			</tr>
		<?php
			}
			// exit;
			// print_r($data);
			$graph->addData($data);
			$graph->setTitle('Head Count Data By Level '.$_GET['yearid']);
			$graph->setXValuesHorizontal(true);
			$graph->setGradient('red', 'maroon');
			$graph->createGraph();
		?>
	</table>
	<img width="500" height="350" src="tes.jpg" />
	<br/><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p>
	<p></p><p></p><p></p><p></p><p></p><p></p><p></p><p></p>
	<span>Head Count Data by Group Level <?php echo $_GET['yearid'];?></span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>No</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;" width="190px;"><strong>Level</strong></td>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jan</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" ><strong>Feb</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Mar</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Apr</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>May</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jun</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Jul</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Aug</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Sep</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Oct</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Nov</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>Dec</strong></td>
		</tr>
		
		<tr>
			<td  style="border:solid 1px #000; padding:5px;"><strong>1</strong></td>
			<td  style="border:solid 1px #000; padding:5px;" width="190px;">General Manager</td>
			<?php
				for($x=1;$x<=12;$x++){
			?>
				<td  style="border:solid 1px #000; padding:5px;"><strong><?php echo $Jumlah_general_manager[$x];?></strong></td>
			<?php
				$data2["general manager"]+=$Jumlah_general_manager[$x];
				}
				
			?>
		</tr>
		
		<tr>
			<td  style="border:solid 1px #000; padding:5px;"><strong>2</strong></td>
			<td  style="border:solid 1px #000; padding:5px;" width="190px;">Manager</td>
			<?php
				for($x=1;$x<=12;$x++){
			?>
				<td  style="border:solid 1px #000; padding:5px;"><strong><?php echo $Jumlah_manager[$x];?></strong></td>
			<?php
					$data2["manager"]+=$Jumlah_manager[$x];
				}
			?>
		</tr>
		
		<tr>
			<td  style="border:solid 1px #000; padding:5px;"><strong>3</strong></td>
			<td  style="border:solid 1px #000; padding:5px;" width="190px;">Supervisor</td>
			<?php
				for($x=1;$x<=12;$x++){
			?>
				<td  style="border:solid 1px #000; padding:5px;"><strong><?php echo $Jumlah_supervisor[$x];?></strong></td>
			<?php
					$data2["supervisor"]+=$Jumlah_supervisor[$x];
				}
			?>
		</tr>
		
		<tr>
			<td  style="border:solid 1px #000; padding:5px;"><strong>4</strong></td>
			<td  style="border:solid 1px #000; padding:5px;" width="190px;">Staff</td>
			<?php
				for($x=1;$x<=12;$x++){
			?>
				<td  style="border:solid 1px #000; padding:5px;"><strong><?php echo $Jumlah_staff[$x];?></strong></td>
			<?php
					$data2["Staff"]+=$Jumlah_staff[$x];	
				}
				
			?>
		</tr>
		
		<tr>
			<td  style="border:solid 1px #000; padding:5px;"><strong>5</strong></td>
			<td  style="border:solid 1px #000; padding:5px;" width="190px;">Non Staff</td>
			<?php
				for($x=1;$x<=12;$x++){
					if($Jumlah_non_staff[$x]==""){
						$Jumlah_non_staff[$x]=0;
					}
			?>
				<td  style="border:solid 1px #000; padding:5px;"><strong><?php echo $Jumlah_non_staff[$x];?></strong></td>
				
			<?php
					$data2["Non Staff"]+=$Jumlah_non_staff[$x];
				}
			?>
		</tr>
		
	</table>
	<?php
	$graph = new PHPGraphLib(500, 350,"tes2.jpg");
	// $data[$level]=$total_jumlah;
	// print_r($data);
	$graph->addData($data2);
	$graph->setTitle('Head Count Data by Group Level');
	$graph->setXValuesHorizontal(true);
	$graph->setGradient('red', 'maroon');
	$graph->createGraph();
	?>
	<img width="500" height="350" src="tes2.jpg" />
	<br/>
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
