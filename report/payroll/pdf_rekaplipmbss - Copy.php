<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
ini_set('memory_limit', '1024M');
session_start();

set_time_limit(500000);
// sesuai kan root file mPDF anda
$nama_dokumen='Rekap_slip'; //Beri nama file PDF hasil.
define('_MPDF_PATH','../../mpdf60/'); //sesuaikan dengan root folder anda
include(_MPDF_PATH . "mpdf.php"); //includekan ke file mpdf
$mpdf=new mPDF('utf-8', 'A4-L'); // Create new mPDF Document kalau tidak landscape hurup L dibuang
//Beginning Buffer to save PHP variables and HTML tags
ob_start();

//Tuliskan file HTML di bawah sini , sesuai File anda .
?>
<!--sekarang Tinggal Codeing seperti biasanya. HTML, CSS, PHP tidak
masalah.-->
<!--CONTOH Code START-->
<table border='0' align='LEFT'>
<tr>
<th>
<!--<img src="../../image/logo.png"  alt="" width="200" height="140" />-->
</th>
<th width="900px">
<h1>PAYROLL  <br> PT. MITRA BAHTERA SEGARA SEJATI </h1> </br>

</th>
</tr>
</table>
<hr style="height:3px;" />



<table id="rep_pur" class="table table-bordered table-striped" cellspacing="0" cellpadding="0" border="1">	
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
			// define( 'WP_MAX_MEMORY_LIMIT' , '512M' );
			var_dump($total);
			$total=70;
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
                     <p style="margin: 50px 8px 5px 510px;"> <?php echo $_SESSION['user'];?> </p>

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
