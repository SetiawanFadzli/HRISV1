<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
    $empid=$_GET['empid'];
    $deptid=$_GET['deptid'];
    $posid=$_GET['posid'];
    $cat=$_GET['category'];
    $years=$_GET['year'];

    
    $WHERE="";
    
	
    
	if ($deptid!=''){        
        $WHERE.=" where `a`.`deptid`='".$deptid."'";
    }
    
    if ($empid!=''){
        if ($WHERE==""){
            $WHERE.=" WHERE ";
        }else{
            $WHERE.=" AND ";
        }
        $WHERE.=" `a`.`empid`='".$empid."'";
    }
    
    if ($posid!=''){
        if ($WHERE==""){
            $WHERE.=" WHERE ";
        }else{
            $WHERE.=" AND ";
        }
        $WHERE.=" `a`.`positionid`='".$posid."'";
    }

    if ($cat!=''){
        if ($WHERE==""){
            $WHERE.=" WHERE ";
        }else{
            $WHERE.=" AND ";
        }
        $WHERE.=" `a`.`empcatid`='".$cat."'";
    }

    if ($WHERE==""){
        $WHERE.=" WHERE ";
    }else{
        $WHERE.=" AND ";
    }
    $WHERE.=" `b`.`year`='".$years."'";

    
    $nameprm='Appraisal';
	$numberquest=5;
	$redf=2.5;
	$redt=3.4;
	$yellowf=3.5;
	$yellowt=4.4;
	$greenf=4.5;
	$greent=5;
	$query="SELECT * FROM `tbaprparamconca` where `dtyear`='".$years."' ORDER BY low_value";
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
    
    ?>

<html lang="en">
<head>
  <title>Appraisal Performance Report</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Report Appraisal <?php echo $years;?></h2>  
    <table class="table table-responsive">
        <thead class="thead-dark">
        <?php
            $dept="";
            $no=1;
            $idx=0;
            $no_temp=0;
            $sum_score=0;
            $grand_score=0;
            $grand_no=0;
            $query="SELECT * FROM `tbempinfa` a inner join `tbaprcompa` b on a.empid=b.empid ".$WHERE." order by `a`.`deptid`,`a`.`firstname`";
            //echo $query;die;
            $mysql=sql_query($query);
            while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
                $deptidx=explode(",",$r['deptid']);
                $cekdept=explode(",",$dept);
                $grand_no++;
                if ($dept!=$r['deptid']){                                                          
                    $no_temp=$no;
                    $no=1;
                    $idx++;
                    if ($idx>1){?>     
                        
                        <!--
                           $rata2= round($sum_score/$no_temp,1);                            
                            $qq="SELECT * FROM tbaprparamconca WHERE `dtyear`='".$years."' AND ".$rata2." BETWEEN `low_value` AND `high_value`";
                            $mysql1=sql_query($qq);
                            $r1=sql_fetch_array($mysql1,MYSQLI_ASSOC);
                            $predikat_rata=$r1['predikat'];
                            
                            //echo "cek ".$cekdept[0]." nama ".$cekdept[1]." total ".$sum_score." rata ".$rata2." jumlah ".$no_temp."<br>";                                                    
                            ?> <tr><th>                            
                                <script src="https://code.highcharts.com/highcharts.js"></script>
                                <script src="https://code.highcharts.com/highcharts-more.js"></script>
                                <script src="https://code.highcharts.com/modules/exporting.js"></script>
                                <div id="container<?php echo $cekdept[0];?>" style="min-width: 310px; max-width: 400px; height: 280px; margin: 0 auto"></div>
                                <script type="text/javascript">		
                                    $(function () {
                                            $('#container<?php echo $cekdept[0];?>').highcharts({

                                                chart: {
                                                    type: 'gauge'
                                                },

                                                title: {
                                                    text: 'Appraisal <?php echo $cekdept[1];?>'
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
                                                    data: [<?php echo $rata2;?>],
                                                    tooltip: {
                                                        valueSuffix: '<?php echo "/".$predikat_rata;?> '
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
                                                        
                                                        point.update(<?php echo $rata2;?>);

                                                    }, 3000);
                                                }
                                            });
                                            });
                                </script>
                                </div>
                                <?php
                                $sum_score=0;
                                $no_temp=0;                               
                            ?></th></tr> -->
                                       
                        <tr>
                            <th colspan="10" class="bg-danger"></th>
                        </tr>                         
                    <?php } ?>
                    <!-- line bar -->
                    <tr>
                        <th colspan="6" class="bg-info"><?php echo "Department : ".$deptidx[1];?></th>
                    </tr>
                    <tr class="bg-info">
                        <th>No</th>
                        <th>UserID</th>
                        <th>NIK</th>
                        <th>Name</th>
                        <th>Score</th>                
                        <th>Predicat</th>
                    </tr>

          <?php }else{ 
                    $no++;?>
       <?php    } ?>

                <tr>
                <th><?php echo $no;?></th>
                <th><?php echo $r['empid'];?></th>
                <th><?php echo $r['NIK'];?></th>
                <th><?php echo $r['firstname']." " .$r['midname']." ".$r['lastname'];?></th>
                <th><?php echo $r['score']; $sum_score+=$r['score'];$grand_score+=$r['score'];?></th>
                <?php
                    $qq="SELECT * FROM tbaprparamconca WHERE `dtyear`='".$years."' AND ".$r['score']." BETWEEN `low_value` AND `high_value`";
                    $mysql1=sql_query($qq);
                    $r1=sql_fetch_array($mysql1,MYSQLI_ASSOC);
                    $predikat=$r1['predikat'];
                ?>    
                <th><?php echo $predikat;?></th>                
                </tr>

                <?php
                $dept=$r['deptid'];    
            };
            
        if ($grand_no!=0){
            $rata2= round($sum_score/$no,1);  
                $qq="SELECT * FROM tbaprparamconca WHERE `dtyear`='".$years."' AND ".$rata2." BETWEEN `low_value` AND `high_value`";
                $mysql1=sql_query($qq);
                $r1=sql_fetch_array($mysql1,MYSQLI_ASSOC);
                $predikat_rata=$r1['predikat'];
                ?> 
                <tr><th>                            
                        <script src="https://code.highcharts.com/highcharts.js"></script>
                        <script src="https://code.highcharts.com/highcharts-more.js"></script>
                        <script src="https://code.highcharts.com/modules/exporting.js"></script>
                        <div id="container" style="min-width: 310px; max-width: 800px; height: 280px; margin: 0 auto"></div>
                        <script type="text/javascript">		
                            $(function () {
                                    $('#container').highcharts({

                                        chart: {
                                            type: 'gauge'
                                        },

                                        title: {
                                            text: 'Appraisal <?php echo $deptidx[1];?>'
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
                                            data: [<?php echo $rata2;?>],
                                            tooltip: {
                                                valueSuffix: '<?php echo "/".$predikat_rata;?> '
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
                                                
                                                point.update(<?php echo $rata2;?>);

                                            }, 3000);
                                        }
                                    });
                                    });
                        </script>
                        </div>
                </th></tr> 


                <?php 
                    $rata2= round($grand_score/$grand_no,1); 
                    $qq="SELECT * FROM tbaprparamconca WHERE `dtyear`='".$years."' AND ".$rata2." BETWEEN `low_value` AND `high_value`";
                    $mysql1=sql_query($qq);
                    $r1=sql_fetch_array($mysql1,MYSQLI_ASSOC);
                    $predikat_rata=$r1['predikat'];
                    ?> 
                <tr><th>                            
                        <script src="https://code.highcharts.com/highcharts.js"></script>
                        <script src="https://code.highcharts.com/highcharts-more.js"></script>
                        <script src="https://code.highcharts.com/modules/exporting.js"></script>
                        <div id="containerall" style="min-width: 310px; max-width: 800px; height: 280px; margin: 0 auto"></div>
                        <script type="text/javascript">		
                            $(function () {
                                    $('#containerall').highcharts({

                                        chart: {
                                            type: 'gauge'
                                        },

                                        title: {
                                            text: 'Appraisal ALL'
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
                                            data: [<?php echo $rata2;?>],
                                            tooltip: {
                                                valueSuffix: '<?php echo "/".$predikat_rata;?> '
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
                                                
                                                point.update(<?php echo $rata2;?>);

                                            }, 3000);
                                        }
                                    });
                                    });
                        </script>
                        </div>
                </th></tr> -->
                      
            
        </thead>
    </table>
                                <?php } ?>
</div>

</body>
</html>
