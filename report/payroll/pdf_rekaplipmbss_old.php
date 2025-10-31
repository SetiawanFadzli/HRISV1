<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php

	require ("../../function_file/function_convertmoney.php");	
	include "../../function_file/function_cookies.php"; 
	require ("../../function_file/function_terbilang.php");	
	
	require ("../../function_file/function_crypt.php");	
	 require ("../../common/function/function.php");	
	require ("../../function_file/function_pass.php");	
		
	require ("../../function_file/function_CekAccess.php");		
	require ("../../function_file/function_cutoff.php");
	require ("../../common/function/phpmailer/class.phpmailer.php");
	require_once ("../../common/function/phpmailer/PHPMailerAutoload.php");
	require ("../../function_file/function_Pembulatan.php");
	
	require_once ("../../report/fpdf16/fpdf.php");	
	require_once ("../../report/fpdf16/fpdf_protection.php");
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	

	
	$pdf = new FPDF('P','mm', 'A4');	
	$pdf = new FPDF('P','mm',array(210,157.05));//ini yang diapakai
	$pdf=new FPDF_Protection();
	$pdf->SetProtection(array('print'), $passpay);	

//Tuliskan file HTML di bawah sini , sesuai File anda .
?>
<!--sekarang Tinggal Codeing seperti biasanya. HTML, CSS, PHP tidak
masalah.-->
<!--CONTOH Code START-->
<!--<table border='0' align='LEFT'>
<tr>
<th>
<!--<img src="../../image/logo.png"  alt="" width="200" height="140" />
</th>
<th width="900px">
<h1>PAYROLL  <br> PT. MITRA BAHTERA SEGARA SEJATI </h1> </br>-->
<?php
$pdf->Cell(55, 8, "PAYROLL", '0', 0, 'R', false);
?>
<!--</th>
</tr>
</table>
<hr style="height:3px;" />-->



<!--<table id="rep_pur" class="table table-bordered table-striped" cellspacing="0" cellpadding="0" border="1">	
			<thead>
				<tr>
					<th style="border-right:solid 1px #666; border-left:solid 1px #666; border-top:solid 1px #666; padding:5px; background-color:#DCDCDC;">No</th>
					<th style="width:300px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">NAME</th>									
					<th style="width:150px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">COMPANY</th>
					<th style="width:300px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">POSITION</th>
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">GRADE</th>						
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">DEPARTMENT</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">SALARY</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">TRANSPORT</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">CAR</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">COMMUNICATION</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">OTHER</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">THP</th>																			
					<th style="width:200px; text-align:left; border-right:solid 1px #666; padding:5px; border-top:solid 1px #666; background-color:#DCDCDC;">AMMOUNT TRANSFER</th>																			
					
				</tr>
			</thead>
		<thead>
	
			<?php			
			$str = file_get_contents('datagrid_data.json');
			$json = json_decode($str, true);
			
			$total=count($json["rows"])-1;			
			$no=0;
			for ($p=0;$p<=$total;$p++){
				$no++;
				?>
				<tr>
					<td><?php echo $no;?></td>
					<td><?php echo $json["rows"][$p]["nama"];?></td>
					<td><?php echo $json["rows"][$p]["region"];?></td>
					<td><?php echo $json["rows"][$p]["position"];?></td>
					<td><?php echo $json["rows"][$p]["grade"];?></td>
					<td><?php echo $json["rows"][$p]["dept"];?></td>
					<td><?php echo $json["rows"][$p]["Salary"];?></td>
					<td><?php echo $json["rows"][$p]["Transport  Allowance"];?></td>
					<td><?php echo $json["rows"][$p]["Car Allowance"];?></td>
					<td><?php echo $json["rows"][$p]["Communication Allowance"];?></td>
					<td><?php echo $json["rows"][$p]["Others Allowance"];?></td>
					<td><?php echo $json["rows"][$p]["thp"];?></td>
					<td><?php echo $json["rows"][$p]["thpt"];?></td>
				</tr>
			<?php }?>			
		</thead>
		
		<thead>
			<tr>
				<td colspan="6">Total</td>
				<td><?php echo $json["footer"][0]["Salary"];?></td>
				<td><?php echo $json["footer"][0]["Transport  Allowance"];?></td>
				<td><?php echo $json["footer"][0]["Car Allowance"];?></td>
				<td><?php echo $json["footer"][0]["Communication Allowance"];?></td>
				<td><?php echo $json["footer"][0]["Others Allowance"];?></td>
				<td><?php echo $json["footer"][0]["thp"];?></td>
				<td><?php echo $json["footer"][0]["thpt"];?></td>
				
			</tr>			
		</thead>
	</table>
                      
                      <br> <br>
                      <?php 
                      $tanggal =date('d-M-Y');
                      ?>
                      <p style="margin: 50px 8px 5px 460px;"> Jakarta, <?php echo "$tanggal"?>
                      <br><br></p>
                     <p style="margin: 50px 8px 5px 510px;"> <?php echo $_SESSION['user'];?> </p>-->

<?php
//Batas file sampe sini
$pdf->Output();
$pdf->Close();
?>
