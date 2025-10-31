<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php

include("../mpdf.php");

$mpdf=new mPDF(); 
$mpdf->SetImportUse();	

$mpdf->Thumbnail('sample_orientation2.pdf', 4, 5);	// number per row	// spacing in mm

$mpdf->WriteHTML('<pagebreak /><div>Now with rotated pages</div>');

$mpdf->Thumbnail('sample_orientation3.pdf', 4);	// number per row	// spacing in mm


$mpdf->Output();

exit;


?>
