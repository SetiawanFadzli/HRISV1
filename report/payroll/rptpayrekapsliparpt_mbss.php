<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Payroll-->Recapitulation</title>
	<link rel="stylesheet" type="text/css" href="../../jeasyui/themes/default/easyui.css">
	<link rel="stylesheet" type="text/css" href="../../jeasyui/themes/icon.css">
	<link rel="stylesheet" type="text/css" href="../../jeasyui/demo.css">
	<script type="text/javascript" src="../../jeasyui/jquery.min.js"></script>
	<script type="text/javascript" src="../../jeasyui/jquery.easyui.min.js"></script>
	
	<script type="text/javascript">       
        function toPdf(){
            window.open('report/payroll/pdf_rekaplipmbss.php', '_blank');
			// window.location=<?php echo $uri;?>"?menu=rptpayslipgajiarpt.php";
        }

    </script>
</head>
<body>
	<?php
		$month=$_GET['month'];
		if ($month==1){
			$bulan="JANUARY";
		}elseif($month==2){	
			$bulan="FEBRUARY";
		}elseif($month==3){	
			$bulan="MARCH";
		}elseif($month==4){	
			$bulan="APRIL";
		}elseif($month==5){	
			$bulan="MAY";
		}elseif($month==6){	
			$bulan="JUNE";
		}elseif($month==7){	
			$bulan="JULY";
		}elseif($month==8){	
			$bulan="AUGUST";
		}elseif($month==9){	
			$bulan="SEPTEMBER";
		}elseif($month==10){	
			$bulan="OCTOBER";
		}elseif($month==11){	
			$bulan="NOVEMBER";
		}elseif($month==12){	
			$bulan="DECEMBER";
		}
		
		$thn=$_GET['thn'];
		$region=$_GET['region'];
		
		if ($region=='*'){
			$region="PT. MITRA BAHTERA SEGARA SEJATI";
		}
	?>
	<h2>Payroll <?php echo $bulan. " ".$thn;?></h2>
	<p><?php echo $region;?></p>
	<div style="margin:20px 0;"></div>
	<div style="margin:20px 0;">		
        <!--<a href="javascript:;" class="easyui-linkbutton" onclick="toPdf()">ExportToPDF</a>-->
    </div>
	<table class="easyui-datagrid" title="" style="width:1800px;height:520px"
			data-options="
				url: 'report/payroll/datagrid_data.json',
				method: 'get',
				fitColumns: true,
				singleSelect: true,
				rownumbers: true,
				showFooter: true
			">
		<thead>
			<tr>
				<th data-options="field:'nama',width:250">Name</th>
				<th data-options="field:'region',width:150">COMPANY</th>
				<th data-options="field:'position',width:350">POSITION</th>
				<th data-options="field:'grade',width:80">GRADE</th>
				<th data-options="field:'dept',width:200">DEPARTMENT</th>
				<th data-options="field:'Salary',width:150">SALARY</th>
				<th data-options="field:'Transport  Allowance',width:150">TRANSPORT</th>
				<th data-options="field:'Car Allowance',width:150">CAR</th>
				<th data-options="field:'Communication Allowance',width:150">COMM</th>
				<th data-options="field:'Others Allowance',width:150">OTHER</th>
				<th data-options="field:'thp',width:100">THP</th>
				<th data-options="field:'thpt',width:100">AMMOUNT TRANSFER</th>
			</tr>
		</thead>
	</table>

</body>
</html>
