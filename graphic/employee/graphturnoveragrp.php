<?php	
	//error_reporting(0);
	//include "function_file/function_getsys.php";	
	//getSystem();
	session_start();
	ob_start();
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";
	
	session_start();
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
	
	$stsctg=$_GET['cat'];
	$startyear=$_GET['startyear'];
	$endyear=$_GET['endyear'];

	
	$min_thn=$startyear;
	$max_thn=$endyear;//date('Y');
	//$min_thn=$max_thn - 7;
	

	
	$n=0;
	for($i=$min_thn;$i<=$max_thn;$i++){		
		$n++;		
		$thn[$n]=$i;		
		$thn_prev=$i - 1;
		
		//tahun sebelumnya
		if ($n==1){
			//yang masuk
			$startcc=$thn_prev."-12-31";
			$data1=0;
			if($stsctg==""){	
				//query1		
				$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
				((`pointofdate` <='$startcc' ) AND resigndate>='$startcc' AND resigndate<>'0000-00-00')";						
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1=$drcheck['totaljoin'];

				//query2
				/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$startcc')";
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1+=$drcheck['totaljoin'];*/

				//query3
				$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$startcc' ) AND resigndate='0000-00-00')";
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1+=$drcheck['totaljoin'];
			}else{
				//query1		
				$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
				((`pointofdate` <='$startcc' ) AND resigndate>='$startcc' AND resigndate<>'0000-00-00' AND (`empcatid`='$stsctg'))";						
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1=$drcheck['totaljoin'];

				//query2
				/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$startcc' AND (`empcatid`='$stsctg'))";
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1+=$drcheck['totaljoin'];*/

				//query3
				$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$startcc' ) AND resigndate='0000-00-00' AND (`empcatid`='$stsctg'))";
				$dr=sql_query($strs);
				$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
				$data1+=$drcheck['totaljoin'];
			}
			
			
			$ttlemp_prev_thn[$n]=$data1;
			
			//echo $strs." JML ".$drcheck['totaljoin']."<br>";		
		}else{
			$ttlemp_prev_thn[$n]=$totalemp[$n-1];	
		}
		
		//total join karyawan
		if($stsctg==""){
			$str="SELECT count(*) as `totaljoin` from `tbempinfa` where date_format(`pointofdate`,'%Y')='$i'";						
		}else{
			$str="SELECT count(*) as `totaljoin` from `tbempinfa` where date_format(`pointofdate`,'%Y')='$i' and `empcatid`='$stsctg' ";						
		}
		//echo "79 ".$str."<br/>";
		$dr=sql_query($str, $str2);
		$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
		if ($drcheck){			
			$ttlemp_join_thn[$n]=$drcheck['totaljoin'];				
		}		
		
		//resign
		if($stsctg==""){
			$str="SELECT  count(*) as `totalexit` from `tbempinfa` where date_format(`resigndate`,'%Y')='$i' and 
				(`empactive`='Not Active')";
		}else{
			$str="SELECT  count(*) as `totalexit` from `tbempinfa` where date_format(`resigndate`,'%Y')='$i' and 
				(`empactive`='Not Active') and `empcatid`='$stsctg' ";
		}
		//echo "94 ".$str."<br/>";
		$dr=sql_query($str);
		$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
		if ($drcheck){	
			$ttlemp_exit_thn[$n]=$drcheck['totalexit'];			
		}


		//total sekarang
		$thh=$i."-12-31";
		$tgl_now=date('Y-m-d');			
		list($yy,$mm,$dd)=explode("-",$tgl_now);
		if ($yy==$i){
			$thh=$i."-".$mm."-".$dd;	
		}
		$data1=0;
		if($stsctg==""){	
			//query1		
			$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
			((`pointofdate` <='$thh' ) AND resigndate>='$thh' AND resigndate<>'0000-00-00')";						
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1=$drcheck['totaljoin'];

			//query2
			/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$thh')";
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1+=$drcheck['totaljoin'];*/

			//query3
			$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$thh' ) AND resigndate='0000-00-00')";
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1+=$drcheck['totaljoin'];
		}else{
			//query1		
			$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
			((`pointofdate` <='$thh' ) AND resigndate>='$thh' AND resigndate<>'0000-00-00' AND (`empcatid`='$stsctg'))";						
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1=$drcheck['totaljoin'];

			//echo "164 cek ".$strs." ==>".$data1."<br>";
			//query2
			/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$thh' AND (`empcatid`='$stsctg'))";
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1+=$drcheck['totaljoin'];*/

			//query3
			$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$thh' ) AND resigndate='0000-00-00' AND (`empcatid`='$stsctg'))";
			$dr=sql_query($strs);
			$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
			$data1+=$drcheck['totaljoin'];
			//echo "176 cek ".$strs." ==>".$drcheck['totaljoin']." TOTAL ".$data1."<br>";
		}
		
		$totalemp[$n]=$data1;
		//echo "cek ". $str." JML ".$drcheck['totalexit']."<br>";		
		//$totalemp[$n]=($ttlemp_prev_thn[$n] + $ttlemp_join_thn[$n]);// - $ttlemp_exit_thn[$n];

		//echo "jum ori ".$totalemp[$n]."=(".$ttlemp_prev_thn[$n] ."+ ".$ttlemp_join_thn[$n].") - ".$ttlemp_exit_thn[$n]."<br><br>";
		
		if ($totalemp[$n] == 0 && $ttlemp_exit_thn[$n] == 0){
			$turnover[$n]=0;			
		}else{		
			$turnover[$n]=round((intval($ttlemp_exit_thn[$n]) * 100) / $totalemp[$n]);			
		}
		$retention[$n]=100-$turnover[$n];
		
	}

	$cek=0;
	for ($i=1; $i <=$n; $i++){		
		$cek=1;
	}
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Employees Turnover</title>
<?php echo $grabber;?>
<style>
	td{
		padding: 0 10px;	
	}
</style>
</head>

<body>
<form method="POST" action="" runat="server" name="frmEMP">	
<p><span class='organization'>Employees Turnover <?php echo $startyear; ?> to <?php echo $endyear;?></span></p>
	<?php	
	if($_POST['download']==''){ ?>
		<input type="submit" name="download" id="download" class="button_import" value="Export Excel" style="width: 145px;" />
	<?php } ?>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for All Years.</b></p>";
	}else{
		$exp_excel="";
?>
<center>
    <?php
		echo "<span style='font-size: 14px; font-weight: bold;'>".$company."</span><br />";
	?>
	<!--<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "300",		
		type: "Column3D",		
		data: "employee_graphic.php?menu=viewgraphturnovera.php?companyid=<?php echo $company;?>",
		dataFormat: "URIData"
	});
	</script> 
	<br /><br />-->
	
	<!--Table-->
	<table class="table table-bordered">
		<thead class="thead-dark">
			<tr>				
				<th scope="col" style="text-align:center">PERIODE</th>
				<th scope="col" style="text-align:center">PREVIOUS EMPLOYEES</th>
				<th scope="col" style="text-align:center">CURRENT EMPLOYEES</th>
				<th scope="col" style="text-align:center">NEW JOIN</th>
				<th scope="col" style="text-align:center">EXIT</th>
				<th scope="col" style="text-align:center">TURNOVER RATE</th>
			</tr>
		</thead>


		<?php	$exp_excel="<table class=\"table table-bordered\">
		<thead class=\"thead-dark\">
			<tr>				
				<th scope=\"col\" style=\"text-align:center\">PERIODE</th>
				<th scope=\"col\" style=\"text-align:center\">PREVIOUS EMPLOYEES</th>
				<th scope=\"col\" style=\"text-align:center\">CURRENT EMPLOYEES</th>
				<th scope=\"col\" style=\"text-align:center\">NEW JOIN</th>
				<th scope=\"col\" style=\"text-align:center\">EXIT</th>
				<th scope=\"col\" style=\"text-align:center\">TURNOVER RATE</th>
			</tr>
		</thead>
		
		<tbody>";
		
		?>

		<tbody>
			<?php
				$jml=$n;
				$no=0;

				
				//for ($i=$jml; $i >=1; $i--){	
				for ($i=1; $i<=$jml; $i++){
					$tot_jummasuk=0;
					$tot_jumexit=0;		
					$tot_turnoveremp=0;
					$no=0;	
					$tgl_now=date('Y-m-d');					
					for ($ib=1;$ib<=4;$ib++){
						$no++;
						if($ib==1){							
							$label="Jan-Mar ".$thn[$i];
							$startb=$thn[$i]."-01-01";
							$endb=$thn[$i]."-03-31";	
							list($yy,$mm,$dd)=explode("-",$tgl_now);

							if ($yy==$thn[$i]){
								if ($mm==1 || $mm==2 || $mm==3 ){
									$endb=$thn[$i]."-".$mm."-".$dd;	
								}
							}
						}elseif($ib==2){							
							$label="Apr-Jun ".$thn[$i];  
							$startb=$thn[$i]."-04-01";
							$endb=$thn[$i]."-06-30";
							list($yy,$mm,$dd)=explode("-",$tgl_now);

							if ($yy==$thn[$i]){
								if ($mm==4 || $mm==5 || $mm==6 ){
									$endb=$thn[$i]."-".$mm."-".$dd;	
								}
							}	
						}elseif($ib==3){							
							$label="Jul-Sep ".$thn[$i];  
							$startb=$thn[$i]."-07-01";
							$endb=$thn[$i]."-09-30";
							list($yy,$mm,$dd)=explode("-",$tgl_now);

							if ($yy==$thn[$i]){
								if ($mm==7 || $mm==8 || $mm==9 ){
									$endb=$thn[$i]."-".$mm."-".$dd;	
								}
							}	
						}elseif($ib==4){
							$label="Okt-Dec ".$thn[$i];  
							$startb=$thn[$i]."-10-01";
							$endb=$thn[$i]."-12-31";								

							list($yy,$mm,$dd)=explode("-",$tgl_now);
							if ($yy==$thn[$i]){
								if ($mm==10 || $mm==11 || $mm==12 ){
									$endb=$thn[$i]."-".$mm."-".$dd;	
								}
							}
						}
						if ($no==1){						
							$data1=0;
							$startbb=($thn[$i]-1)."-10-01";
							$startcc=($thn[$i]-1)."-12-31";
							if($stsctg==""){	
								//query1		
								$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
								((`pointofdate` <='$startcc' ) AND resigndate>='$startcc' AND resigndate<>'0000-00-00')";						
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1=$drcheck['totaljoin'];

								//query2
								/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$startcc')";
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1+=$drcheck['totaljoin'];*/

								//query3
								$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$startcc' ) AND resigndate='0000-00-00')";
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1+=$drcheck['totaljoin'];
							}else{
								//query1		
								$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
								((`pointofdate` <='$startcc' ) AND resigndate>='$startcc' AND resigndate<>'0000-00-00' AND (`empcatid`='$stsctg'))";						
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1=$drcheck['totaljoin'];

								//query2
								/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$startcc' AND (`empcatid`='$stsctg'))";
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1+=$drcheck['totaljoin'];*/

								//query3
								$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$startcc' ) AND resigndate='0000-00-00' AND (`empcatid`='$stsctg'))";
								$dr=sql_query($strs);
								$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
								$data1+=$drcheck['totaljoin'];
							}
							$ttlemp_prev_thn1[$ib]=$data1;							
						}else{
							$ttlemp_prev_thn1[$ib]=$totalemp1[$ib-1];// - $ttlemp_exit_thn[$n-1];	
						}
						
						//join
						if($stsctg==""){
							$strs="SELECT count(*) as `totaljoin` from `tbempinfa` where `pointofdate` between '".$startb."' and '".$endb."'";							  								
						}else{
							$strs="SELECT count(*) as `totaljoin` from `tbempinfa` where `pointofdate` between '".$startb."' and '".$endb."' and (`empcatid`='$stsctg')";						    								
						}

						//echo "JOIN ".$strs."<br>";
						$dr=sql_query($strs);
						$jcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
						$jummasuk=$jcheck['totaljoin'];
						$tot_jummasuk+=$jummasuk;
						
						//resign
						if($stsctg==""){
							$strs="SELECT  count(*) as `totalexit` from `tbempinfa` where `resigndate` between '".$startb."' and '".$endb."' and (`empactive`='Not Active')";  								
						}else{
							$strs="SELECT  count(*) as `totalexit` from `tbempinfa` where `resigndate` between '".$startb."' and '".$endb."' and (`empactive`='Not Active') and `empcatid`='$stsctg' ";								
						}

						//echo "exit ".$strs."<br>";
						$dr=sql_query($strs);
						$jcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
						$jumexit=$jcheck['totalexit'];
						$tot_jumexit+=$jumexit;

						//total emp
						$data1=0;
						if($stsctg==""){	
							//query1		
							$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
							((`pointofdate` <='$endb' ) AND resigndate>='$endb' AND resigndate<>'0000-00-00')";						
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1=$drcheck['totaljoin'];

							//query2
							/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$endb')";
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1+=$drcheck['totaljoin'];*/

							//query3
							$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$endb' ) AND resigndate='0000-00-00')";
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1+=$drcheck['totaljoin'];
						}else{
							//query1		
							$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE 
							((`pointofdate` <='$endb' ) AND resigndate>='$endb' AND resigndate<>'0000-00-00' AND (`empcatid`='$stsctg'))";						
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1=$drcheck['totaljoin'];

							//query2
							/*$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` ='0000-00-00' ) AND resigndate>='$endb' AND (`empcatid`='$stsctg'))";
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1+=$drcheck['totaljoin'];*/

							//query3
							$strs="SELECT count(*) as `totaljoin` FROM `tbempinfa` WHERE ((`pointofdate` <='$endb' ) AND resigndate='0000-00-00' AND (`empcatid`='$stsctg'))";
							$dr=sql_query($strs);
							$drcheck=sql_fetch_array($dr,MYSQLI_ASSOC);
							$data1+=$drcheck['totaljoin'];
						}
						$totalemp1[$ib]=$data1;
						
						//to						
						$turnoveremp=round((intval($jumexit) * 100) / $totalemp1[$ib]);	
						$tot_turnoveremp+=$turnoveremp;		
						echo "<tr>								
								<td style='text-align:center'>".$label."</td>
								<td style='text-align:center'>".$ttlemp_prev_thn1[$ib]."</td>
								<td style='text-align:center'>".$totalemp1[$ib]."</td>
								<td style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=join&data=$startb&cat=$stsctg')\">
									$jummasuk</a></td>	
								
								<td  style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=resign&data=$startb&cat=$stsctg')\">
									$jumexit</a></td>  
								<td style='text-align:center'>".$turnoveremp."%</td>
						</tr>";

						$exp_excel.="<tr>								
						<td style='text-align:center'>".$label."</td>
						<td style='text-align:center'>".$ttlemp_prev_thn1[$ib]."</td>
						<td style='text-align:center'>".$totalemp1[$ib]."</td>
						<td style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=join&data=$startb&cat=$stsctg')\">
							$jummasuk</a></td>	
						
						<td  style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=resign&data=$startb&cat=$stsctg')\">
							$jumexit</a></td>  
						<td style='text-align:center'>".$turnoveremp."%</td>
						</tr>";

					}
					$tot_turnoveremp=round($tot_turnoveremp/4);

					echo "<tr bgcolor='yellow'>	
						<td style='text-align:center'><strong style='font-size:13px;'>Year ".$thn[$i]."</strong></td>
						<td style='text-align:center'><strong style='font-size:13px;'>".$ttlemp_prev_thn[$i]."</strong></td>
						<td style='text-align:center'><strong style='font-size:13px;'>".$totalemp[$i]."</strong></td>
						<td style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=join&data=$thn[$i]&cat=$stsctg')\">
						<strong style='font-size:13px;'>".$tot_jummasuk."</strong></a></td>					 
					  
					  <td style='text-align:center' width=\"75\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=resign&data=$thn[$i]&cat=$stsctg')\">
					  <strong style='font-size:13px;'>".$tot_jumexit."</strong></a></td>
					  <td style='text-align:center'><strong style='font-size:13px;'>".$tot_turnoveremp."%</strong></td>
					</tr>";

					$exp_excel.="<tr bgcolor='yellow'>	
						<td style='text-align:center'><strong style='font-size:13px;'>Year ".$thn[$i]."</strong></td>
						<td style='text-align:center'><strong style='font-size:13px;'>".$ttlemp_prev_thn[$i]."</strong></td>
						<td style='text-align:center'><strong style='font-size:13px;'>".$totalemp[$i]."</strong></td>
						<td style='text-align:center' width=\"85\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=join&data=$thn[$i]&cat=$stsctg')\">
						<strong style='font-size:13px;'>".$tot_jummasuk."</strong></a></td>					 
					
					<td style='text-align:center' width=\"75\" align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&criteria=turnover&list=resign&data=$thn[$i]&cat=$stsctg')\">
					<strong style='font-size:13px;'>".$tot_jumexit."</strong></a></td>
					<td style='text-align:center'><strong style='font-size:13px;'>".$tot_turnoveremp."%</strong></td>
					</tr>";	

					echo "<tr>
						<td colspan=6></td>
					</tr>";

					$exp_excel.="<tr>
						<td colspan=6></td>
					</tr>";
					  
					
				}
			?>
			
		</tbody>
	</table>
	<?php $exp_excel.="</tbody>
	</table>"; ?>			
	
	</div>
    <br /><br />
	</center>
<?php
	}
?>

<?php
	if ($_POST['download']) {
		$timefile = "turnoverEmployees_".$startyear."_".$endyear;

		header("Content-Disposition: attachment; filename=". $timefile . ".xls");
		header("Content-Type: application/vnd.ms-excel");
		
		//echo $exp_excel;
	}
?>

<script type="text/javascript"> 
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     } 
</script>
</form>
</body>
</html>
