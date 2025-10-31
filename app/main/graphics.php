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
				global $deptid; global $ttl_var; global $tgl1; global $tgl2; global $descrarr;global $keico_username;
				
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
				$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
				$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
				$WHERE=($WHERE)?? '';
				if($WHERE<>''){
					$WHERE.=" AND ((".$company.") AND (".$division.") AND (".$dept.")) ";
				}
				//$randid=1;
				$ttl_var=0;
				$descrarr=array();
				if($randid == 1) {
					$n=0;$kode = [];$dept = [];
					$query="select `divisionid`, `divisionname` from `tbtdivisiona` where `branchfrid`='$comp_select'".$WHERE;//
					//echo "102 ".$keico_username." ".$query."<br/>";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){						
						$found=array_search($r['divisionid'].",".$r['divisionname'], $divid);
						if ($found){
							$n++;
							$kode[$n]=$r['divisionid'];
							$dept[$n]=$r['divisionname'];
							$query = "SELECT count(`divisionid`) as `total` FROM `tbempinfa` where `divisionid`=
									'".$r['divisionid'].",".$r['divisionname']."' ".$WHERE;//and  `companyid`='$comp_select'";
									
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
					$n=0;$kode = [];$dept = [];
					$query="select `deptid`, `deptname`,`branchfrid` from `tbtdepta` where `companyid`='$comp_select'";
					//echo "129 ".$query."<br/>";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){		
						$found=array_search($r['deptid'].",".$r['deptname'], $deptid);
						if ($found){
							$n++;
							$kode[$n]=$r['deptid']?? '';
							$dept[$n]=($r['deptname'])?? '';
							$branch=explode(",",$r['branchfrid']);
							$query = "SELECT count(deptid) as total FROM `tbempinfa` where `deptid`=
									'".$r['deptid'].",".$r['deptname']."' and `divisionid`='".$r['branchfrid']."' ".$WHERE;//	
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
					$n=0;$kode = [];$dept = [];
					$status[1]="1,Contract";
					$status[2]="2,Permanent";
					// $status[3]="3,Not Active";					
					$status[3]="3,Harian Lepas";
					for ($c=1;$c<=3;$c++){
						$n++;
						$status[$c]=$status[$c]?? '';
						$kode[$n]=substr($status[$c],1,1);
						if($status[$c]==''){
							$dept[$n]='';
						}else{
							$dept[$n]=substr($status[$c],2,11);
						}
						$statuskar=explode(",",$status[$c]);
							
						$query = "SELECT count(`empstsid`) as `total` FROM `tbempinfa` where `empstsid`=
								'".$status[$c]."' and `companyid`='$comp_select' and (`resigndate`>='".date('Y-m-d')."' or `resigndate`='0000-00-00') ".$WHERE;//
						//echo "164 ".$query."<br/>";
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
					
					$n=0;$kode = [];$dept = [];
					
					//baca kode2 leave			
					$query = "SELECT * FROM `tbtleavea` ";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){	
						$n++;
						$kode[$n]=$r['leaveid']?? '';
						$dept[$n]=$r['leavename']?? '';
						$kodecuti=$r['leaveid'].",".$r['leavename']?? '';
						
						$query = "SELECT count(`tbaleavea`.`empid`) as total FROM `tbaleavea` inner join `tbempinfa` 
								 on `tbaleavea`.`empid`=`tbempinfa`.`empid` where `tbaleavea`.`datet` between '$tgl1' 
								 and '$tgl2' and `tbaleavea`.`leaveid`='$kodecuti' and `tbaleavea`.`approved`='c' ".$WHERE;//
						//echo "193 ".$query."<br/>";
						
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
				//echo "216 ".$a."<br/>";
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
    
    <?php	
    	}else{
			//echo "user ".$keico_username." stslv ".$c_leave."<br/>";
			echo "<div id='chart_div' style='width: 450px; height: 280px;'></div>";	
	?>
    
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
			//ExecuteData("graphic", 1);
			
			//==========================================================================
			$x_empid=$empid;
			$query="SELECT `empid`, 
									SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `ttlworking`, 
									SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttlnormal`, 
									SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttlLate`, 
									SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late_real`, time)))) as `ttlLatereal`, 				
									SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`overtime`, time)))) AS `ttlot` 
								FROM `rpt_dailytsa_fix` 
								WHERE 
									`empid` ='$x_empid' and `datem` BETWEEN '$startdate' and '$enddate'";
						
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlwork=$row['ttlworking'];$len=strlen($ttlwork);$ttlwork=substr($ttlwork,0,$len-3);
						$ttlnormal=$row['ttlnormal'];$len=strlen($ttlnormal);$ttlnormal=substr($ttlnormal,0,$len-3);
						$ttlLatereal=$row['ttlLatereal'];$len=strlen($ttlLatereal);$ttlLatereal=substr($ttlLatereal,0,$len-3);
						$ttlLate=$row['ttlLate'];$len=strlen($ttlLate);$ttlLate=substr($ttlLate,0,$len-3);
						$ttlLate=($ttlLate=="00:00")?"":$ttlLate;
						$ttlot=$row['ttlot'];$len=strlen($ttlot);$ttlot=substr($ttlot,0,$len-3);
						$ttlot=($ttlot=="00:00")?"":$ttlot;
						
						//masuk dihari biasa
						$query="SELECT `empid`, COUNT(`empid`) AS `ttlpsr` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND `timein`<>'' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlpsr=$row['ttlpsr'];
						
						//masuk coret jadi berapa x di hari libur
						$query="SELECT `empid`, COUNT(`empid`) AS `ttlpsh` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND `day`<>'0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlpsh=$row['ttlpsh'];$ttlpsh=($ttlpsh=="")?"0":$ttlpsh;
						
						//terlambat di hari biasa
						$query="SELECT `empid`, COUNT(`empid`) AS `ttlclate` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND `late`<>'00:00' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlclate=$row['ttlclate'];$ttlclate=($ttlclate=="")?"0":$ttlclate;
						
						//tidak masuk di hari biasa
						$query="SELECT `empid`, COUNT(`empid`) AS `ttltdkmsk` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND `descr`='Record Not Found' AND `day`='0' AND `datem` BETWEEN '$startdate' AND '$enddate'";														
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttltdkmsk=$row['ttltdkmsk'];$ttltdkmsk=($ttltdkmsk=="")?"0":$ttltdkmsk;
						//echo "449 ".$query."<br/>";
						
						//SHIFT 2
						$scari_emp="select * from `tbempinfa` where `empid`='$x_empid'";
						$qcari_emp=sql_query($scari_emp);
						$dcari_emp=sql_fetch_array($qcari_emp,1);
						$shift_al=$dcari_emp['tunjangankendaraan'];
						$spay_shift="select * from `tbpayshift` where `shiftpaygrp`='$shift_al'";
						$qpay_shift=sql_query($spay_shift);
						$dpay_shift=sql_fetch_array($qpay_shift,1);
						$arr_shift2=$dpay_shift['shift2'];
						$arr_shift3=$dpay_shift['shift3'];
						$ex_shift2=explode(",",$arr_shift2);
						$ex_shift3=explode(",",$arr_shift3);
						$whereshift2="";
						$whereshift3="";
						for($idx_shift2=0;$idx_shift2<count($ex_shift2);$idx_shift2++){
							if($whereshift2<>""){
								$whereshift2.=" or ";
							}
							$whereshift2.="(`shiftid`='".$ex_shift2[$idx_shift2]."')";
						}
						for($idx_shift3=0;$idx_shift3<count($ex_shift3);$idx_shift3++){
							if($whereshift3<>""){
								$whereshift3.=" or ";
							}
							$whereshift3.="(`shiftid`='".$ex_shift3[$idx_shift3]."')";
						}
						
						$query="SELECT `empid`, COUNT(`empid`) AS `ttlshift2` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND (".$whereshift2.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$startdate' AND '$enddate'";	
						//echo "492 shift2 ".$query."<br/>";
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlshift2=$row['ttlshift2'];$ttlshift2=($ttlshift2=="0")?"":$ttlshift2;
						
						$query="SELECT `empid`, COUNT(`empid`) AS `ttlshift3` FROM `rpt_dailytsa_fix` 
								WHERE `empid` ='$x_empid' AND (".$whereshift3.") AND (`timein`<>'' AND `timeout`<>'') AND (`day`='0') AND `datem` BETWEEN '$startdate' AND '$enddate'";	
						//echo "499 shift3 ".$query."<br/>";
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttlshift3=$row['ttlshift3'];$ttlshift3=($ttlshift3=="0")?"":$ttlshift3;
						
						$during=0;																											
						//for ($i=1;$i<=$n;$i++)	{
							//leave di hari biasa
							$squery="SELECT SUM(`during`) AS `ttllv` FROM `tbaleavea` 
									WHERE `empid` ='$x_empid' AND `datet` BETWEEN '$startdate' AND '$enddate'";														
							//echo "476 ".$squery."<br/>";
							$smysql=sql_query($squery);
							$sr=sql_fetch_array($smysql,MYSQLI_ASSOC);
							//$ttllv[$i]=$sr['ttllv'];
							$during=$sr['ttllv'];
							$during=($during=="")?"0":$during;
						//}
						//jumlah hari libur saat active date ada, dan bukan masuk
						$query="SELECT `rpt_dailytsa_fix`.`empid`, COUNT(`rpt_dailytsa_fix`.`empid`) AS `ttllbr` FROM `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.`empid` = `tbempinfa`.`empid`
								WHERE `rpt_dailytsa_fix`.`empid` ='$x_empid' AND `rpt_dailytsa_fix`.`timein`='' AND `rpt_dailytsa_fix`.`day`<>'0' AND `rpt_dailytsa_fix`.`datem` BETWEEN '$startdate' AND '$enddate'
								AND `rpt_dailytsa_fix`.`datem` <='$x_activedate'";
						//echo "490 ".$during."<br/>";		
						$mysql=sql_query($query);
						$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$ttllbr=$row['ttllbr'];$ttllbr=($ttllbr=="0")?"":$ttllbr;
						//tidak masuk di tambah nw tanpa in berdasarkan active date
						$ttltdkmsk=$ttltdkmsk+$ttllbr;
						
						$jum_masuk=$ttlpsr;//+$ttlpsh;
						$jum_tidak_masuk=$ttltdkmsk;
						$jum_late=$ttlclate;
						$jum_permit=$during;
						//==========================================================================
			
			$n=0;
			$datashowgrpemp="['Employee','Present','Absent','Late','Permit'],"; 
			$datashowdet='';
			$ttlkolom=4;
			$datashowdet.="['".$empid."',".$jum_masuk.",".$jum_tidak_masuk.",".$jum_late.",".$jum_permit."]";
			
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
