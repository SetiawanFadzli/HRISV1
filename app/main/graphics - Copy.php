<?php
error_reporting(0);
?>
<div class="dragbox" id="item1" style=" height:310px; width:470px;  ">
<h2 style="color:#FFF; text-align:center">Statistic</h2>
<div class="dragbox-content" style="height:265px;">
    <?php
		//echo "user ".$keico_username."<br/>";
        if($keico_username<>"everyone"){
    ?>
    
	<div id="chartContainer" style="height: 270px; width: 100%;"></div>
	<script src="js/canvasjs.min.js"></script>

    <!--<span id="myChart1Container">Loading FusionCharts!</span>	-->
    
	<?php
		$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company	
		if (empty($comp_select)){
			if (strtolower(getMyCookies("keico_username")) != "everyone" && 
			  strtolower(getMyCookies("keico_username")) != "guest"){
				$ArrComp=Cek_Access_Comp(getMyCookies('keico_username'));
				$comp_select=$ArrComp[1];
			}else{
				$qry="SELECT `companyid` FROM `tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
				$qry2="SELECT [companyid] FROM [dbo].[tbempinfa] where [empid]='".getMyCookies("keico_empid")."'";
				$x=sql_query($qry, $qry2);
				$fetch=sql_fetch_array($x,MYSQLI_ASSOC);
				
				if ($fetch){
				  $comp_select=$fetch['companyid'];					  
				}					
			}
		}
		
		$xx=explode(",",$comp_select);
		$comp_name=$xx[1];
		
		//baca hak aksesnya untuk yang login selain karyawan
		$idept=0;
		$iddiv=0;
		$deptid=array();
		if ((strtolower(getMyCookies("keico_username"))<>"everyone") && (strtolower(getMyCookies("keico_username"))<>"guest")){
			$sqlquery="SELECT `grpcompaccessa` FROM `tbsecusernamea` WHERE `username`='".getMyCookies("keico_username")."'";
			$Rquery=sql_query($sqlquery);
			$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
			$grpcompaccessa=$data['grpcompaccessa'];
			$sqlquery="SELECT `sectionid`, `sectionname`, `sectionstatus`, `active` FROM `tbseccompaccessa` 
						WHERE `grpcompaccessa`='$grpcompaccessa'";
			// echo $sqlquery."<br/>";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
				if ($data['active']=='c'){			
					if ($data['sectionstatus']=="dept") {
						$idept++; 
						if (!isset($deptid[$idept])){
							$deptid[$idept]="";
						}
						$deptid[$idept].=$data['sectionid'].",".$data['sectionname'];
						
					}
					if ($data['sectionstatus']=="division") {
						$iddiv++; 
						
						if (!isset($divid[$iddiv])){	
							$divid[$iddiv]="";
						}
						$divid[$iddiv].=$data['sectionid'].",".$data['sectionname'];
						
					}
				}
			}
			
			
			//$caption="Employees By Department of ".$comp_name;
			$cap[1]="Employees By Division";
			$cap[2]="Employees By Department";
			$cap[3]="Employees Status";
			
			$tgl1=date('Y-m')."-01";
			$tgl2=date('Y-m')."-30";
			
			$cap[4]="Recapitulation Leave Status on ".$tgl1." to ".$tgl2;
			
			$xAxis[1]="Division";
			$xAxis[2]="Department";
			$xAxis[3]="Employee Status";
			$xAxis[4]="Leave Status";
			
			
			function randid($randid){
				global $value; global $n; global $dept; global $totalC; global $comp_select; global $divid; 
				global $deptid; global $ttl_var; global $tgl1; global $tgl2; global $descrarr;
				
				
				$randid=1;
				$ttl_var=0;
				$descrarr=array();
				if($randid == 1) {
					$n=0;
					$query="select `divisionid`, `divisionname` from `tbtdivisiona` where `branchfrid`='$comp_select'";
					
					// echo "103 =>".$query;
					// exit;
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){						
						$found=array_search($r['divisionid'].",".$r['divisionname'], $divid);
						if ($found){
							$n++;
							$kode[$n]=$r['divisionid'];
							$dept[$n]=$r['divisionname'];
							$query = "SELECT count(`divisionid`) as `total` FROM `tbempinfa` where `divisionid`=
									'".$r['divisionid'].",".$r['divisionname']."' and  `companyid`='$comp_select'";
									
							$execute=sql_query($query);
							$row=sql_fetch_array($execute,MYSQLI_ASSOC);
							$ttl=$row['total'];
							$ttl=$ttl;
							$totalC[$n]=$ttl;
							array_push($descrarr, array("label"=> $r['divisionname'], "y"=> $ttl));
							
							$ttl_var+=$totalC[$n];					
						}
					}
				} else if($randid==2){
					$n=0;
					$query="select `deptid`, `deptname`,`branchfrid` from `tbtdepta` where `companyid`='$comp_select'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){		
						$found=array_search($r['deptid'].",".$r['deptname'], $deptid);
						if ($found){
							$n++;
							$kode[$n]=$r['deptid'];
							$dept[$n]=$r['deptname'];
							$branch=explode(",",$r['branchfrid']);
							$query = "SELECT count(deptid) as total FROM `tbempinfa` where `deptid`=
									'".$r['deptid'].",".$r['deptname']."' and `divisionid`='".$r['branchfrid']."'";	
							$execute=sql_query($query);
							$row=sql_fetch_array($execute,MYSQLI_ASSOC);
							$ttl=$row['total'];
							$ttl=$ttl;
							$totalC[$n]=$ttl;
							
							array_push($descrarr, array("label"=> $r['deptname']."(".$branch[1].")", "y"=> $ttl));
							
							
							$ttl_var+=$totalC[$n];
						}
					}
				} else if($randid == 3){				
					$n=0;
					$status[1]="1,Contract";
					$status[2]="2,Permanent";
					// $status[3]="3,Not Active";					
					$status[3]="3,Harian Lepas";
					for ($c=1;$c<=3;$c++){
						$n++;
						$kode[$n]=substr($status[$c],1,1);
						$dept[$n]=substr($status[$c],2,11);
						$statuskar=explode(",",$status[$c]);
							
						$query = "SELECT count(`empstsid`) as `total` FROM `tbempinfa` where `empstsid`=
								'".$status[$c]."' and `companyid`='$comp_select' and (`resigndate`>='".date('Y-m-d')."' or `resigndate`='0000-00-00')";
						
						$execute=sql_query($query);
						$row=sql_fetch_array($execute,MYSQLI_ASSOC);
						$ttl=$row['total'];
						$ttl=$ttl;
						$totalC[$n]=$ttl;	
						array_push($descrarr, array("label"=> $statuskar[1], "y"=> $ttl));
						
						$ttl_var+=$totalC[$n];				
					}
				} else if($randid==4){		//Leave status
					global $value; global $n; global $dept; global $totalC; global $comp_select; 
					global $deptid; global $ttl_var;
					
					$n=0;
					
					//baca kode2 leave			
					$query = "SELECT * FROM `tbtleavea` ";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){	
						$n++;
						$kode[$n]=$r['leaveid'];
						$dept[$n]=$r['leavename'];
						$kodecuti=$r['leaveid'].",".$r['leavename'];
						
						$query = "SELECT count(`tbaleavea`.`empid`) as total FROM `tbaleavea` inner join `tbempinfa` 
								 on `tbaleavea`.`empid`=`tbempinfa`.`empid` where `tbaleavea`.`datet` between '$tgl1' 
								 and '$tgl2' and `tbaleavea`.`leaveid`='$kodecuti' and `tbaleavea`.`approved`='c' and 
								 `tbempinfa`.`companyid`='$comp_select'";
						
						
						$execute=sql_query($query);
						$row=sql_fetch_array($execute,MYSQLI_ASSOC);
						$ttl=$row['total'];
						$ttl=$ttl;
						$totalC[$n]=$ttl;	
						$value[$n]=$ttl;
						$ttl_var+=$value[$n];
						array_push($descrarr, array("label"=> $r['leavename'], "y"=> $ttl));
					}
				}
			}
			
			for($a=1;$a<=5;$a++){
				$randid= rand(1, 4);
				randid($randid);				
								
				if(($ttl_var <> 0) || ($ttl_var <> "")){
					break;
				}else{
					$a-=1;
				}
			}
			$caption = $cap[$randid];
		}
		
	?>
	<script>
	window.onload = function () {
	 
	var chart = new CanvasJS.Chart("chartContainer", {
		animationEnabled: true,
		exportEnabled: true,
		title:{
			text: '<?php echo $caption;?>'
		},
		// subtitles: [{
			// text: "SubTitle"
		// }],
		data: [{
			type: "pie",
			// showInLegend: "true",
			// legendText: "{label}",
			indexLabelFontSize: 10,
			indexLabel: "{label} - #percent%",
			yValueFormatString: "#,##0",
			dataPoints: <?php echo json_encode($descrarr, JSON_NUMERIC_CHECK); ?>
		}]
	});
	chart.render();
	 
	}
	</script>
    <script type="text/javascript">
    // $('#myChart1Container').insertFusionCharts({
        // swfPath: "Charts/",
        // id: "chart1",
        // width: "390",
        // height: "265",		
        // type: "Pie3D",	
        // data: "graphic/statisticdash.php",
        // dataFormat: "URIData"
    // });
    </script>
    
    <?php	
    	}else{
			//echo "user ".$keico_username." stslv ".$c_leave."<br/>";
			echo "<div id='chart_div' style='width: 450px; height: 280px;'></div>";	
	?>
    
		<div style=" width:460px; height:100px;">
		
			<?php
				if($c_early==1){
			?>
			
			<span id="myChart1Container" style="float:left;">Loading FusionCharts!</span>
			
			<?php
				}
				
				if($c_late==1){
			?>
			
			<span id="myChart2Container" style="float:left;">Loading FusionCharts!</span>	
			
			<?php
				}
			?>
			
		</div>
				
		<div style="clear:both"></div>
		
		<div style=" width:460px; height:100px;">
		
			<?php
				if($c_leave == 0){
			?>
			
			<!--<span id="myChart3Container" style="float:left;">Loading FusionCharts!</span>-->
			
			<?php
				}
				
				if($c_reEntry==1){
			?>
			
			<span id="myChart4Container" style="float:left;">Loading FusionCharts!</span>	
			
			<?php
				}
			?>
			
		</div>
		 
		<script type="text/javascript">
			$('#myChart1Container').insertFusionCharts({
				swfPath: "Charts/",
				id: "chart1",
				width: "230",
				height: "130",		
				type: "Pie3D",	
				data: "graphic/statisticdashearlyout.php",
				dataFormat: "URIData"
			});
		</script>
		
		<script type="text/javascript">
			$('#myChart2Container').insertFusionCharts({
				swfPath: "Charts/",
				id: "chart1",
				width: "230",
				height: "130",		
				type: "Pie3D",	
				data: "graphic/statisticdashlate.php",
				dataFormat: "URIData"
			});
		</script>
		
		<script type="text/javascript">
			$('#myChart3Container').insertFusionCharts({
				swfPath: "Charts/",
				id: "chart1",
				width: "230",
				height: "130",		
				type: "Pie3D",	
				data: "graphic/statisticdashleave.php",
				dataFormat: "URIData"
			});
		</script>
		
		<script type="text/javascript">
			$('#myChart4Container').insertFusionCharts({
				swfPath: "Charts/",
				id: "chart1",
				width: "230",
				height: "130",		
				type: "Pie3D",	
				data: "graphic/statisticdashreentry.php",
				dataFormat: "URIData"
			});
		</script>

		<?php
			include "function_file/function_processa.php";
			$from_date = "01";
			$from_month=date("m");
			$from_years=date("Y");
			$startdate=$from_years."-".$from_month."-".$from_date;	
			$countday=cal_days_in_month(CAL_GREGORIAN, $from_month+0, $from_years+0);	
			$to_date = intval($countday);	
			$enddate=date('Y-m-d');//$from_years."-".$from_month."-".$to_date;			
			$user=getMyCookies("keico_empid");
			$datepicker=$startdate;
			$datepicker2=$enddate;
			$empid=$user;
			$deptid = "*";
			$titleid =  "*";	
			$companyid =   "*";
			$divisionid =   "*";
			$totalmasuk=0;
			$totaltidakmasuk=0;
			$totallate=0;
			//echo "start ".$datepicker." s/d ".$datepicker2." ".$empid."<br/>";//exit;
			ExecuteData("graphic", 1);
			//baca jumlah masuk,tidak masuk dari database rpt
			$sql="SELECT * FROM `rep_sum_daily` where empid='$empid' and username='$keico_username'";
			// echo "sql ".$sql."<br/>";exit;
			
			$db1=sql_query($sql);
			$data=sql_fetch_array($db1,MYSQLI_ASSOC);						
			if ($data){
				$jum_masuk=$data['masuk']+ $data['masuklibur'];
				$jum_tidak_masuk=$data['tdk_masuk'];
				$jum_late=$data['late'];
				$jum_hari_libur=$data['hari_libur'];
				
				$totalmasuk+=intval($data['masuk'])+intval($data['masuklibur']);
				$totaltidakmasuk+=intval($data['tdk_masuk']);
				$totallate+=intval($data['late']);
			}
			$n=0;
			$datashowgrpemp="['Employee','Present','Absent','Late'],"; 
			$datashowdet='';
			$ttlkolom=3;
			$datashowdet.="['".$empid."',".$jum_masuk.",".$jum_tidak_masuk.",".$jum_late."]";
			
			$showdetail=$datashowdet;//substr($datashowdet,0,strlen($datashowdet)-1);
			$tampilchart="[".$datashowgrpemp.$showdetail."]";				
			//echo $tampilchart."<br/>";
			
		?>
		
		<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
		<script type="text/javascript">
		  google.charts.load('current', {'packages':['corechart']});
		  google.charts.setOnLoadCallback(drawVisualization);

		  function drawVisualization() {
			// Some raw data (not necessarily accurate)
			var data = google.visualization.arrayToDataTable(<?php echo $tampilchart;?>);

			var options = {
			  title : 'ATTENDANCE <?php echo date("d-M-Y",strtotime($datepicker));?> To <?php echo date("d-M-Y",strtotime($datepicker2));?>',
			  vAxis: {title: 'Total'},
			  hAxis: {title: 'Employee'},
			  seriesType: 'bars',
			  series: {<?php echo $ttlkolom;?>: {type: 'line'}}
			};
			var chart = new google.visualization.ComboChart(document.getElementById('chart_div'));
			chart.draw(data, options);						
		  }
		</script>
            
	<?php
    	}
	?>
</div>		
</div>
