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
<title>Graphics - Man Power By Department</title>

</head>

<body>
<?php
include('../../phpgraphlib.php');
$graph = new PHPGraphLib(500, 350,"tes.jpg");
?>
	<span>Head Count Data by Dept Year : <?php echo $_GET['yearid'];?></span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>No</strong></td>
			<td colspan="2" style="border:solid 1px #000; padding:5px; background-color:yellow;" width="190px;"><strong>Directorate - Department</strong></td>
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
			$S="Select * from `tbtdivisiona`";
			$Q=sql_query($S);
			$No=0;
			$arr_no=array(1=>"A","B","C","D","E","F","G");
			
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$No++;
				
				$division=$D['divisionname'];
				$div=$D['divisionid'].",".$division;
				
				for($w=1;$w<=12;$w++){
					$mnth=sprintf("%02d",$w);
					$S_Emp="SELECT * FROM `tbemptransfera` WHERE `divisionid`='$div' and approved='C' order by date_active";					
					$Q_Emp=sql_query($S_Emp);
					while ($D_Emp=sql_fetch_array($Q_Emp,MYSQLI_ASSOC)){
						
						$jum_div[$w]=$D_Emp['ttl'];
					}
				}
				
				
		?>
			<tr>
				<td style="border:solid 1px #000; padding:5px;"><strong><?php echo $arr_no[$No];?></strong></td>
				<td style="border:solid 1px #000; padding:5px;" width="190px;" colspan="2"><strong><?php echo $D['divisionname'];?></strong></td>
				<?php
					for($w=1;$w<=12;$w++){
				?>
					<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_div[$w];?></td>
				<?php
					}
				?>
			</tr>
				<?php
					$S_dept="SELECT * FROM `tbtdepta` WHERE `branchfrid`='$div'";
					$Q_dept=sql_query($S_dept);
					$no_dept=0;
					$jum_emp=array();
					while($D_dept=sql_fetch_array($Q_dept,MYSQLI_ASSOC)){
						$no_dept++;
						$dept=$D_dept['deptid'].",".$D_dept['deptname'];
						for($w=1;$w<=12;$w++){
							$mnth=sprintf("%02d",$w);
							// $S_Emp="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `deptid`='$dept' and LEFT(`hiredate`,7)='".$yearid."-".$mnth."'";
							// $S_Emp="SELECT count(`empid`) as `ttl` FROM `tbemptransfera` WHERE `new_level`='$lvl' and `approved`='C' AND LEFT(`date_active`,7)='".$yearid."-".$mnth."'";
							$S_Emp="SELECT count(`tbempinfa`.`empid`) as `ttl` FROM `tbemptransfera` INNER JOIN `tbempinfa` ON `tbemptransfera`.`empid`=`tbempinfa`.`empid` WHERE `new_deptid`='$dept' and `approved`='C' AND (`date_active`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31')";
							// echo $S_Emp."<br/>";
							// exit;
							$Q_Emp=sql_query($S_Emp);
							$D_Emp=sql_fetch_array($Q_Emp,MYSQLI_ASSOC);
							$jum_emp[$w]=$D_Emp['ttl'];
							// echo $w."==".$D_Emp['ttl']."<br/>";//
						}
						
					?>
						<tr>
							<td style="border:solid 1px #000; padding:5px;"></td>
							<td style="border:solid 1px #000; padding:5px;"><?php echo $no_dept;?></td>
							<td style="border:solid 1px #000; padding:5px;" width="190px;"><?php echo $D_dept['deptname'];?></td>
							<?php
								for($w=1;$w<=12;$w++){
							?>
									<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_emp[$w];?></td>
							<?php
								}
							?>
						</tr>
					<?php
					}
				
			}
			// exit;
			// print_r($data);
			
		?>
	</table>
	
	
	<br/><br/><br/>
	
	<span>Head Count Data by Directorate</span>
	<table cellpadding="0" cellspacing="0">
		<tr>
			<td  style="border:solid 1px #000; padding:5px; background-color:yellow;"><strong>No</strong></td>
			<td style="border:solid 1px #000; padding:5px; background-color:yellow;" width="190px;"><strong>Directorate</strong></td>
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
			$S="Select * from `tbtdivisiona`";
			$Q=sql_query($S);
			$No=0;
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$No++;
				$div=$D['divisionid'].",".$D['divisionname'];
				
				for($w=1;$w<=12;$w++){
					$mnth=sprintf("%02d",$w);
					// $S_Emp="SELECT count(`empid`) as `ttl` FROM `tbempinfa` WHERE `divisionid`='$div' and LEFT(`hiredate`,7)='".$yearid."-".$mnth."'";
					$S_Emp="SELECT count(`tbempinfa`.`empid`) as `ttl` FROM `tbemptransfera` INNER JOIN `tbempinfa` ON `tbemptransfera`.`empid`=`tbempinfa`.`empid` WHERE `new_divisionid`='$div' and `approved`='C' AND (`date_active`<='".$yearid."-".$mnth."-01' AND `resigndate`>='".$yearid."-".$mnth."-31')";
					$Q_Emp=sql_query($S_Emp);
					$D_Emp=sql_fetch_array($Q_Emp,MYSQLI_ASSOC);
					$jum_div[$w]=$D_Emp['ttl'];
				}
		?>
			<tr>
				<td style="border:solid 1px #000; padding:5px;"><strong><?php echo $No;?></strong></td>
				<td style="border:solid 1px #000; padding:5px;" width="190px;" ><strong><?php echo $D['divisionname'];?></strong></td>
				<?php
					for($w=1;$w<=12;$w++){
				?>
						<td style="border:solid 1px #000; padding:5px;"><?php echo $jum_div[$w];?></td>
				<?php
					}
				?>
			</tr>
		<?php
				$data[substr($D['divisionname'],0,9)]=$jum_div[ceil(date("m"))];
			}
			$graph->addData($data);
			$graph->setTitle('Head Count Data By Directorate');
			$graph->setXValuesHorizontal(true);
			$graph->setGradient('red', 'maroon');
			$graph->createGraph();
		?>
	</table>
	
	<img width="500" height="350" src="tes.jpg" />
	<br/>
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
