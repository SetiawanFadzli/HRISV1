
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	
	require_once 'PHPWord.php';// memasukan library PHPWord
	
	$empid=$_GET['empid'];
	
	$S_NO_URUT="SELECT COUNT(`empid`) as `ttl` FROM `tbemptransfera` WHERE `approved`='C'";
	$Q_NO_URUT=sql_query($S_NO_URUT);
	$D_NO_URUT=sql_fetch_array($Q_NO_URUT,1);
	$draftsk=1;
	

		$templateword="DraftSK/BUKTI PENGELUARAN KAS REALISASI.docx";
	
	
	
	if(!isset($idx)){
		$idx="";
	}
	
	$idx++;
	$PHPWord = new PHPWord(); // membuat objek PHPWord		
	$template = $PHPWord->loadTemplate($templateword); // membuka template
		
	 $S="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
	 $Q=sql_query($S);
	 $D=sql_fetch_array($Q,1);
	
	// $S_per="SELECT * FROM `tbemppersinfa` WHERE `empid`='".$_GET['empid']."'";
	// $Q_per=sql_query($S_per);
	// $D_per=sql_fetch_array($Q_per,1);
	
	// $Arr_month=array("January"=>"Januari","February"=>"Febuari","March"=>"Maret","April"=>"April","May"=>"Mei","Juny"=>"Juni","July"=>"Juli","August"=>"Agustus","September"=>"September","October"=>"Oktober","November"=>"November","December"=>"Desember");
	// $tgllahir=date("d",strtotime($D_per['birthday']))." ".$Arr_month[date("F",strtotime($D_per['birthday']))]." ".date("Y",strtotime($D_per['birthday']));
	// $ttl=$D_per['hometown'].",".$tgllahir;
	
	// $noktp=$D_per['citizenid'];
	
	// if($D_per['address2']==""){
		// $address=$D_per['address1'];
	// }else{
		// $address=$D_per['address2'];
	// }
	
	
	
	// $daftar_hari = array(
	 // 'Sunday' => 'Minggu',
	 // 'Monday' => 'Senin',
	 // 'Tuesday' => 'Selasa',
	 // 'Wednesday' => 'Rabu',
	 // 'Thursday' => 'Kamis',
	 // 'Friday' => 'Jumat',
	 // 'Saturday' => 'Sabtu'
	// );

	
	// $Arr_gender=array("1,Male"=>"Laki-laki","2,Female"=>"Perempuan");
	
	// $fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
	
	// list($positionid,$positionname)=explode(",",$D['positionid']);
	
	
	
	
	// $S_con="SELECT * FROM `tbempappointltra` WHERE `empid`='".$_GET['empid']."' and `nocontract`='".$_GET['nocontract']."' AND `datet`='".$_GET['date1']."' AND `datefr`='".$_GET['date2']."' AND `datetl`='".$_GET['date3']."'";
	// echo $S_con;
	// exit;
	// $Q_con=sql_query($S_con);
	// $D_con=sql_fetch_array($Q_con,1);
	
	// $date = $D_con['datetl'];
	// $timeStart = strtotime($D_con['datefr']);
	// $timeEnd = strtotime($date);
	// $numBulan = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
	// $numBulan += date("m",$timeEnd)-date("m",$timeStart);
	
	// $day=$daftar_hari[date("l",strtotime($D_con['datet']))];
	// $dtcontract=date("d",strtotime($D_con['datet']))." ".$Arr_month[date("F",strtotime($D_con['datet']))]." ".date("Y",strtotime($D_con['datet']));
	// $dtstart=date("d",strtotime($D_con['datefr']))." ".$Arr_month[date("F",strtotime($D_con['datefr']))]." ".date("Y",strtotime($D_con['datefr']));
	// $dtend=date("d",strtotime($D_con['datetl']))." ".$Arr_month[date("F",strtotime($D_con['datetl']))]." ".date("Y",strtotime($D_con['datetl']));
	$template->setValue('namex', $D['firstname']." ".$D['midname']." ".$D['lastname']);		
	$template->setValue('nik', $D['NIK']);	
	list($divid,$divisiname)=explode(",",$D['divisionid']);
	$template->setValue('divisi', $divisiname);
	
	$S_donation="SELECT * FROM `tbequipdonation` WHERE `donationgrp`='".$_GET['category']."'";
	$Q_donation=sql_query($S_donation);
	$D_donation=sql_fetch_array($Q_donation,1);
	$template->setValue('upah', number_format(round(floatval($D_donation['fixamount'])), 0, '.', ','));
	$dtapprove=date("d-M-Y",strtotime($_GET['dtapprove']));
	$template->setValue('dtapprove', $dtapprove);
	$terbilang=trim(penyebut($D_donation['fixamount']));
	$template->setValue('terbilang', $terbilang);
	// $tmk= hitung_umur($D['hiredate']);
	// $template->setValue('tmk', $tmk);
	// $dtnow=date("Y-m-d");
	// $template->setValue('datefr', date("d-M-Y",strtotime($dtnow)));
					
		
				
		
		$file_hasil =$empid.".docx";
		$template->save($file_hasil);
		header('Content-type: application/msword');
		header('Content-Disposition: attachment; filename="'.$file_hasil.'"');
		readfile($file_hasil);
		
	function hitung_umur($tanggal_lahir) {
    list($year,$month,$day) = explode("-",$tanggal_lahir);
    $year_diff  = date("Y") - $year;
    $month_diff = date("m") - $month;
    $day_diff   = date("d") - $day;
    
	if ($month_diff < 0){
		$month_diff=date("m")+ 12;
		$month_diff = $month_diff-$month;
		$year_diff--;
	}elseif (($month_diff==0) && ($day_diff < 0)){
		$year_diff--;
	}
    return $year_diff." Tahun ".$month_diff. " Bulan";
}

function penyebut($nilai) {
	$nilai = abs($nilai);
	$huruf = array("", "SATU", "DUA", "TIGA", "EMPAT", "LIMA", "ENAM", "TUJUH", "DELAPAN", "SEMBILAN", "SEPULUH", "SEBELAS");
	$temp = "";
	if ($nilai < 12) {
		$temp = " ". $huruf[$nilai];
	} else if ($nilai <20) {
		$temp = penyebut($nilai - 10). " BELAS";
	} else if ($nilai < 100) {
		$temp = penyebut($nilai/10)." PULUH". penyebut($nilai % 10);
	} else if ($nilai < 200) {
		$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
		$temp = penyebut($nilai/100) . " RATUS" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
		$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
		$temp = penyebut($nilai/1000) . " RIBU" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
		$temp = penyebut($nilai/1000000) . " JUTA" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
		$temp = penyebut($nilai/1000000000) . " MILYAR" . penyebut(fmod($nilai,1000000000));
	} else if ($nilai < 1000000000000000) {
		$temp = penyebut($nilai/1000000000000) . " TRILYUN" . penyebut(fmod($nilai,1000000000000));
	}     
	return $temp;
}
?>