<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php	
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	
	$WHERE='';
	$typetraining=$_GET["filter"];
	$empidt=$_GET['empid'];
	$deptid=$_GET['deptid'];
	// echo "empidt ".$empidt."<br>";
	//antisipasi jika nama department ada tanda "&"
	//lakukan ini dulu
	//gak gunakan strpos karena tidak sempurna
	$temp_x='';
	$hasil="";
	for ($i=0;$i<=strlen($deptid);$i++){
		$a=substr($deptid,$i,1);
		if ($a=="_"){
			$a="&";
		}
		if ($a==";"){
			$a=",";
		}
		
		$temp_x.=$a;
	}
	$trainingcount=array();
	$deptid=$temp_x;
	//end process
	// echo "deptid ".$deptid."<br>";
	$from_years1=$_GET['dt1'];
	$from_years2=$_GET['dt2'];
	
	$sisa=$from_years2-$from_years1;
	
	if ($sisa>0){
		//tampilkan pertahun
		$show='Year';
		$WHERE.=" substring(`datefr`,1,4)='".$from_years1."' and '".$from_years2."'";	
		$idxy1=$from_years1;
		$idxy2=$from_years2;
		$showgrapic="From Year ".$idxy1." to ".$idxy2;
	}else{
		//tampilkan perbulan
		$show='Month';
		$WHERE.=" substring(`datefr`,1,4)='".$from_years2."'";	
		$idxy1=1;
		$idxy2=12;
		$showgrapic="From January - December ".$from_years2;
	}
	
	//echo "type ".$typetraining." tahun1 ".$from_years1." ta//hun2 ".$from_years2." sisa ".$sisa;exit;
	
	$query="select * from `tbtrarequesta` where ".$WHERE ."' and `approved`='c' and `approved2`='c'";	
	$sql=sql_query($query);
	$ttl=sql_num_rows($sql);
	
	if($ttl<0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";		
		$exe=sql_query($query);
		$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$compn[1]."' ORDER BY `branchfr`";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		}
		
		$companyid=$row['companyid'];
		$company=$row['companyname'];
		$temp="";
		if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
		
		//filter department and empid
		if ($empidt==''){
			$intY='';
			$sql="select * from tbempinfa where deptid IN(".$deptid.")";
			// echo $sql."<br>";
			$sql2=sql_query($sql);		
			while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
				$intY++;
				$arrempid[$intY]=$r['empid'];
			}			
		}else{
			$arrempid[1]=$empidt;
		}
		
		//end filter
		if ($typetraining=='1'){
			$ulang=1;
			$header="['".$show."'";
			$rec_detail='';
			$months_x='';
			// $trainingcount='';
			for ($jj=$idxy1;$jj<=$idxy2;$jj++){
				$months_x=$jj;
				if($show=='Year'){
					$wheres=" substring(`datefr`,1,4)='".$jj."'";
				}else{
					$wheres=" substring(`datefr`,1,7)='".$from_years2."-".sprintf("%02d", $jj)."'";
					$months = array('','January','February','March','April','May','June','July ','August','September','October','November','December');
					$months_x=$months[$jj];
				}
				
				if ($rec_detail!=''){ $rec_detail.=",";}
				$rec_detail.="['".$months_x."'";			
				//get tye training	
				$idxtra=0;	
				$i_temp=0;			
				$sql="select * from `tbtratypea` order by idx_data";	
				$sql2=sql_query($sql);		
				while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
					$i_temp++;
					if ($ulang==1){
						$idxtra++;
						$header.=",'".$r['typetraining']."'";
						$trainingtype[$idxtra]=$r['typetraining'];
						$trainingkode[$idxtra]=$r['idx_data'];
					}
					
					$idx=0;
					$filterx='';
					$querys="select * from `tbtrarequesta` where typetra='".$r['idx_data']."' and ".$wheres." and `approved`='c' and `approved2`='c' order by datefr";						
					// echo $querys."<br>";
					$sqls=sql_query($querys);		
					while($rs=sql_fetch_array($sqls,MYSQLI_ASSOC)){						
						$y=substr($rs['datefr'], 0, 4);
						$m=substr($rs['datefr'], 5, 2);
						$d=substr($rs['datefr'], 8, 2);
						$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
						
						$empid=@explode(",", $rs['attendee']);
						$names=@explode(",", $rs['names']);
						
						for ($intc=0;$intc<=count($empid);$intc++){
							// echo "cek empid ".$empid[$intc]."<br>";
							if (in_array($empid[$intc], $arrempid)) {								
								$idx++;
								// echo "KETEMU ".$idx."<br>";
								break;
							}
						}
						//$idx++;			
					}
					$trainingcount[$jj][$i_temp]=intval($idx);				
					$rec_detail.=",".$idx."";
				}
				if ($ulang==1){	$header.="]"; }
				$rec_detail.="]"; 				
				$ulang++;
			}				
			$gabung=$header.",".$rec_detail;
		}else{ //budget
			$ulang=1;
			$header="['".$show."'";
			$rec_detail='';
			$months_x='';
			// $trainingcount='';
			for ($jj=$idxy1;$jj<=$idxy2;$jj++){
				$months_x=$jj;
				if($show=='Year'){
					$wheres=" substring(`datefr`,1,4)='".$jj."'";
				}else{
					$wheres=" substring(`datefr`,1,7)='".$from_years2."-".sprintf("%02d", $jj)."'";
					$months = array('','January','February','March','April','May','June','July ','August','September','October','November','December');
					$months_x=$months[$jj];
				}
				
				if ($rec_detail!=''){ $rec_detail.=",";}
				$rec_detail.="['".$months_x."'";			
				//get tye training	
				$idxtra=0;	
				$i_temp=0;			
				$sql="select * from `tbtratypea` order by idx_data";	
				$sql2=sql_query($sql);		
				while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
					$i_temp++;
					if ($ulang==1){
						$idxtra++;
						$header.=",'".$r['typetraining']."'";
						$trainingtype[$idxtra]=$r['typetraining'];
						$trainingkode[$idxtra]=$r['idx_data'];
					}
					
					$idx=0;
					$filterx='';
					$cost=0;
					$querys="select * from `tbtrarequesta` where typetra='".$r['idx_data']."' and ".$wheres." and `approved`='c' and `approved2`='c' order by datefr";						
					// echo $querys."<br>";
					$sqls=sql_query($querys);		
					while($rs=sql_fetch_array($sqls,MYSQLI_ASSOC)){
						$y=substr($rs['datefr'], 0, 4);
						$m=substr($rs['datefr'], 5, 2);
						$d=substr($rs['datefr'], 8, 2);
						$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
						
						$empid=@explode(",", $rs['attendee']);
						$names=@explode(",", $rs['names']);
						for ($intc=0;$intc<=count($empid);$intc++){
							// echo "cek empid ".$empid[$intc]."<br>";
							if (in_array($empid[$intc], $arrempid)) {								
								$idx++;	
								$cost+=$rs['cost'];	
								break;
							}
						}
						
						// echo "179 ".$rs['cost']." total ".$cost."<br>";
					}
					$trainingcount[$jj][$i_temp]=$cost;				
					$rec_detail.=",".$cost."";
				}
				if ($ulang==1){	$header.="]"; }
				$rec_detail.="]"; 				
				$ulang++;
			}				
			$gabung=$header.",".$rec_detail;
		}
	}
	// echo $gabung;
	
?>
<html>
  <head>
	<style>
	table {
	  border-collapse: collapse;
	  border-spacing: 0;
	  width: 100%;
	  border: 1px solid #ddd;
	}

	th, td {
	  text-align: left;
	  padding: 8px;
	}

	tr:nth-child(even){background-color: #f2f2f2}
	</style>

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
	  //google.charts.load('current', {'packages':['corechart']});
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);
	  
	  	
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          <?php echo $gabung; ?>
        ]);

        var options = {
		  isStacked: true,	
          chart: {
            title: 'Training Type',
            subtitle: '<?php echo $showgrapic;?>',
          }
        };
		
		//var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_material'));
        var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
	  
	  <!--
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
 //-->
    </script>
  </head>
  <body>
    <div id="columnchart_material" style="width: 800px; height: 500px;"></div>
	</br></br>
	
	<div style="overflow-x:auto;">
		<table>
			<tr>
				<th class="fieldname" width="10">No</th>
				<?php
					if($show!='Year'){ ?>
						<th class="fieldname">Month <?php echo $from_years2;?></th>
			  <?php }else{ ?>
						<th class="fieldname">Year</th>
			  <?php }
				for ($i=1;$i<=count($trainingtype);$i++){?>
					<th class="fieldname"><?php echo $trainingtype[$i];?></th>	
				<?php } ?>
			</tr>
			
			
			<?php			
			$no=0;
			for ($jj=$idxy1;$jj<=$idxy2;$jj++){ 
				$no++;?>
				<tr>
					<td><?php echo $no;?> </td>
				<?php
				$months_x=$jj;
				if($show!='Year'){					
					$months = array('','January','February','March','April','May','June','July ','August','September','October','November','December');
					$months_x=$months[$jj];
				}
				?>
				<td><?php echo $months_x;?></td>
				<?php
				for ($i=1;$i<=count($trainingtype);$i++){
					$hreff='';
					if ($trainingcount[$jj][$i]>0){
						$xx=$jj;
						if($show!='Year'){	
							$xx=$from_years2."-".sprintf("%02d", $jj);
						}
						
						$hreff="<a href=\"javascript:Popup('training_report.php?menu=viewdetailtraining.php&typetra=$trainingkode[$i]&dt=$xx&cal=$show&ff=$typetraining&empid=$empidt')\">";
						//$hreff="<a href='training_report.php?menu=viewdetailtraining.php&typetra=$trainingkode[$i]&dt=$xx&cal=$show&ff=$typetraining&dept=$deptid' target='_blank'>";
					}	
					if ($typetraining=='2'){?>
						<td><?php echo $hreff;?><?php echo number_format(round(floatval($trainingcount[$jj][$i])), 0, '.', ',');?></a></td>	
		  <?php     }else{ ?>
						<td><?php echo $hreff;?><?php echo $trainingcount[$jj][$i];?></a></td>	
		  <?php		} 
				}  ?>
				
				</tr>
	  <?php }?>
			
		</table>
	</div>
	
  </body>
  
  
</html>
