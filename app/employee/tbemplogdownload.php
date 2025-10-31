
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	
	require_once 'PHPWord.php';// memasukan library PHPWord
	
	$empid=$_GET['empid'];
	
	$S_NO_URUT="SELECT COUNT(`empid`) as `ttl` FROM `tbemptransfera` WHERE `approved`='C'";
	$Q_NO_URUT=sql_query($S_NO_URUT);
	$D_NO_URUT=sql_fetch_array($Q_NO_URUT,1);
	$draftsk=1;
	//$templateword="DraftSK/SuratKontract.docx";
		
	if(!isset($idx)){
		$idx="";
	}
			
	$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q,1);
	$empcatid = $D['empcatid'];
	
	if($empcatid=="2,Operator"){
		$templateword="DraftSK/SuratKontract.docx";
	}elseif($empcatid=="1,Staff"){
		$templateword="DraftSK/SuratContract_Staff.docx";
	}
	
	$idx++;
	$PHPWord = new PHPWord(); // membuat objek PHPWord		
	$template = $PHPWord->loadTemplate($templateword); // membuka template
	
	$fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
	
	list($positionid,$positionname)=explode(",",$D['positionid']);
	list($deptid,$deptname)=explode(",",$D['deptid']);
	
	$positionname=strtolower($positionname);
	$deptname=strtolower($deptname);
	
	$positionname=ucfirst($positionname)." ".ucfirst($deptname);
	if(strtolower($deptname)=="supir"){
		$positionname=ucfirst($deptname);
	}
	if((strtolower($deptname)=="satpam") || (strtolower($deptname)=="satpam wanita")){
		$positionname=ucfirst($deptname);
	}
	if((strtolower($deptname)=="kurir")){
		$positionname=ucfirst($deptname);
	}
		
	$S_per="SELECT * FROM `tbemppersinfa` WHERE `empid`='".$_GET['empid']."'";
	$Q_per=sql_query($S_per);
	$D_per=sql_fetch_array($Q_per,1);
	
	$Arr_month=array("January"=>"Januari","February"=>"Febuari","March"=>"Maret","April"=>"April","May"=>"Mei","June"=>"Juni","July"=>"Juli","August"=>"Agustus","September"=>"September","October"=>"Oktober","November"=>"November","December"=>"Desember");
	$tgllahir=date("d",strtotime($D_per['birthday']))." ".$Arr_month[date("F",strtotime($D_per['birthday']))]." ".date("Y",strtotime($D_per['birthday']));
	if(($D_per['birthday']=="0000-00-00") || ($D_per['birthday']=="")){
		$tgllahir="-";
	}else{
		// $tgllahir=date("d F Y",strtotime($D_per['birthday']));
		$tgllahir=$tgllahir;
	}
	//echo "67: ".$D_per['birthday']." - ".$Arr_month[date("F",strtotime($D_per['birthday']))]."<br/>";
	//echo "68: ".$tgllahir."<br/>";exit;
	
	$tmptlahir=strtolower($D_per['hometown']);
	$ttl=ucfirst($tmptlahir).",".$tgllahir;
	
	$noktp=$D_per['citizenid'];
	
	if($D_per['address2']==""){
		$address=$D_per['address1'];
	}else{
		$address=$D_per['address2'];
	}
	
	list($religid,$religname)=explode(",",$D_per['relid']);
	
	$daftar_hari = array(
	 'Sunday' => 'Minggu',
	 'Monday' => 'Senin',
	 'Tuesday' => 'Selasa',
	 'Wednesday' => 'Rabu',
	 'Thursday' => 'Kamis',
	 'Friday' => 'Jumat',
	 'Saturday' => 'Sabtu'
	);
	
	$Arr_gender=array("1,Male"=>"Laki-laki","2,Female"=>"Perempuan");
	
	$S_con="SELECT * FROM `tbempappointltra` WHERE `empid`='".$_GET['empid']."' and `nocontract`='".$_GET['nocontract']."' AND `datet`='".$_GET['date1']."' AND `datefr`='".$_GET['date2']."' AND `datetl`='".$_GET['date3']."'";
	// echo $S_con;
	// exit;
	$Q_con=sql_query($S_con);
	$D_con=sql_fetch_array($Q_con,1);
	
	$date = $D_con['datetl'];
	$timeStart = strtotime($D_con['datefr']);
	$timeEnd = strtotime($date);
	// $numBulan = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
	$numBulan = (date("Y",$timeEnd)-date("Y",$timeStart))*12;
	$numBulan += date("m",$timeEnd)-date("m",$timeStart);
	
	$day=$daftar_hari[date("l",strtotime($D_con['datet']))];
	$dtcontract=date("d",strtotime($D_con['datet']))." ".$Arr_month[date("F",strtotime($D_con['datet']))]." ".date("Y",strtotime($D_con['datet']));
	$dtstart=date("d",strtotime($D_con['datefr']))." ".$Arr_month[date("F",strtotime($D_con['datefr']))]." ".date("Y",strtotime($D_con['datefr']));
	$dtend=date("d",strtotime($D_con['datetl']))." ".$Arr_month[date("F",strtotime($D_con['datetl']))]." ".date("Y",strtotime($D_con['datetl']));
	
	$nocontract=sprintf("%03d",$D_con['nocontract']);
	$nomonth=ceil(substr($D_con['datet'],5,2));
	
	$array_bln = array(1=>"I","II","III", "IV", "V","VI","VII","VIII","IX","X", "XI","XII");
	$bln = $array_bln[$nomonth];
	
	$template->setValue('nocontract',$nocontract);
	$template->setValue('nomonth',$bln);
	$template->setValue('namex', $fullname);		
	$template->setValue('ttl', $ttl);
	$template->setValue('noktp', $noktp);
	$template->setValue('gender', $Arr_gender[$D_per['genderid']]);		
	$template->setValue('address', $address);			
	$template->setValue('day', $day);		
	$template->setValue('datecontract', $dtcontract);		
	$template->setValue('noyear', substr($D_con['datet'],0,4));		
	$template->setValue('position', $positionname);		
	$template->setValue('month', $numBulan." bulan");		
	$template->setValue('datefr', $dtstart);		
	$template->setValue('datetl', $dtend);
	$template->setValue('agama', $religname);				
		
		$file_hasil =$empid.".docx";
		$template->save($file_hasil);
		header('Content-type: application/msword');
		header('Content-Disposition: attachment; filename="'.$file_hasil.'"');
		readfile($file_hasil);
?>