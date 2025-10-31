<?php	
	$style="border:1px solid #000; padding:2px;";
	$nameprm='Appraisal';
	$numberquest=5;
	$redf=2.5;
	$redt=3.4;
	$yellowf=3.5;
	$yellowt=4.4;
	$greenf=4.5;
	$greent=5;
	$query="SELECT * FROM `tbaprparamconca` where `dtyear`='".date('Y')."' ORDER BY low_value";
	//echo $query;
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){		
		$nameprm=$r['Nameprm'];
		$numberquest=$r['numberquest'];
		if ($r['descr']=='Cukup'){
			$redf=0;
			$redt=$r['high_value'];
		}else if ($r['descr']=='Baik'){
			$yellowf=$r['low_value'];
			$yellowt=$r['high_value'];
		}else if ($r['descr']=='Baik Sekali'){
			$greenf=$r['low_value'];
			$greent=$r['high_value'];
		}
	}

	//akumulasi appraisal
	$jumlahorang=0;
	if ($keico_empid==""){
		$query="SELECT count(empid) as total FROM `tbaprcompa` where `year`='".date('Y')."'";
	}else{
		$query="SELECT count(empid) as total FROM `tbaprcompa` where `empid`='$keico_empid' and `year`='".date('Y')."'";
	}	
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$jumlahorang=$r['total']?? '0';

	if ($jumlahorang!=0){
		$totalscore=0;
		$query="SELECT sum(score) as totalscore FROM `tbaprcompa` where `year`='".date('Y')."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$totalscore=round($r['totalscore']/$jumlahorang,1);
	}
	//mendapatkan grade
	$predikat="";
	$query="SELECT * FROM tbaprparamconca WHERE `dtyear`='".date('Y')."' AND '".$totalscore."' BETWEEN `low_value` AND `high_value`";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$predikat=$r['predikat'];
	//echo "totscore ".$r['totalscore']." jumorang ".$jumlahorang." hasil ".$totalscore;	
?>

<div style="<?php echo $style; ?>">
	<div style="background-color:#116B8D; font-size:12px; color:#fff; padding:5px;">
		<?php
			$label_company=explode(",", $companyids);

			if ($keico_empid==""){?>
				<strong><?php echo $nameprm." (".$jumlahorang." employees)";?></strong>				
	<?php  }else{ ?>
		<strong>Your Performance Appraisal in this Year</strong> <?php
			}
		?>
		
	</div>
	<div class='dragbox-content'>					
		<script src="https://code.highcharts.com/highcharts.js"></script>
		<script src="https://code.highcharts.com/highcharts-more.js"></script>
		<script src="https://code.highcharts.com/modules/exporting.js"></script>

		<div id="container" style="min-width: 310px; max-width: 400px; height: 280px; margin: 0 auto"></div>
	
			<script type="text/javascript">		
				$(function () {
						$('#container').highcharts({

							chart: {
								type: 'gauge'
							},

							title: {
								text: 'Appraisal'
							},

							pane: {
								startAngle: -90,
								endAngle: 90, 
								background: null
							},

							// the value axis
							yAxis: {
								min: 0,
								max: <?php echo $numberquest;?>,

								

								tickPixelInterval: 10,
								tickWidth: 2,
								tickPosition: 'inside',
								tickLength: 5,
								tickColor: '#666',
								labels: {
									step: <?php echo $numberquest;?>,
									rotation: 'auto'
								},
								title: {
									text: 'Nilai'
								},
								plotBands: [{
									from: <?php echo $greenf;?>,
									to: <?php echo $greent;?>,
									color: '#55BF3B' // green
								}, {
									from: <?php echo $yellowf;?>,
									to: <?php echo $yellowt;?>,
									color: '#DDDF0D' // yellow
								}, {
									from: <?php echo $redf;?>,
									to: <?php echo $redt;?>,
									color: '#DF5353' // red
								}]
							},

							series: [{
								name: 'Rata-rata',
								data: [<?php echo $totalscore;?>],
								tooltip: {
									valueSuffix: '<?php echo "/".$predikat;?> '
								}
							}]

						},
						// Add some life
						function (chart) {
							if (!chart.renderer.forExport) {
								setInterval(function () {
									var point = chart.series[0].points[0],
										newVal,
										inc = Math.round((Math.random() - 0.5) * 20);

									newVal = point.y + inc;
									if (newVal < 0 || newVal > 200) {
										newVal = point.y - inc;
									}
									
									point.update(<?php echo $totalscore;?>);

								}, 3000);
							}
						});
						});				
			</script>
	</div>
</div>		
