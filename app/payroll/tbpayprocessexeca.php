<?php
ini_set('memory_limit', '-1'); // Set kisaran besaran isi variable
ini_set('max_execution_time', 0); // Set waktu maksimal eksekusi
error_reporting(0);
ob_start();

$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username'));

$awal = microtime(true);

function writeDAT($fname, $value, $value2)
{
	global $datepicker2;

	$fo = fopen($fname, "w");
	$fw = fwrite($fo, "Active: " . $value . "\nProcess: " . $datepicker2 . "\nFinal Process: " . $value2);
	fclose($fo);
}

// Pendefinisian variable dari data yang dikirim melalui form 
$msg = "";

function getCountWork($date, $companyid)
{
	global $countWork;
	global $msg;

	$nmmonth = date("M", strtotime($date));
	$year = substr($date, 0, 4);

	$query = "select `" . strtolower($nmmonth) . "` from `tbtstandardworka` where `yearfr` = '$year' and `companyid`='$companyid'";
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	$countWork = floatval($row[strtolower($nmmonth)]);

	sql_free_result($exec);
	if (sql_error($exec)) $msg .= sql_error($exec) . "<br />";
}

$query = "select TRIM(CONCAT(TRIM(CONCAT(`firstname`,' ', `midname`)), ' ',`lastname`)) as `fullname`, `companyid`, `divisionid`, `deptid` from 
			`tbempinfa` where `empid`='$empid'";
$query2 = "select RTRIM(RTRIM([firstname] + ' ' + [midname]) +' '+ [lastname]) AS [fullname], [companyid], [divisionid], [deptid] from 
			[dbo].[tbempinfa] where [empid]='$empid'";

$mysql = sql_query($query, $query2);
$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

$name = $r['fullname'];

$to_month = substr($datepicker2, 5, 2);


$tgl_akhir = cal_days_in_month(CAL_GREGORIAN, $from_month, $from_years);
$datepicker = $cut1; //date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
$datepicker2 = $cut2; //date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));



// akhir penempatan
$dtp2 = $datepicker2; //untuk bonus
$SQL_STATEMENT = '';
$SQL_WHERE_TBPAYPROCESSA = '';
// penempatan variable master karyawan
if ($process=='4' && $category=='1,Staff'){
	$SQL_FROM_STATEMENT = "SELECT * FROM `tbempinfa` inner join tbemppersinfa on tbempinfa.empid=tbemppersinfa.empid";
}else{
	$SQL_FROM_STATEMENT = "SELECT * FROM `tbempinfa` ";
}

if (strtolower($DBTYPE) == "sql server") {
	$SQL_WHERE_STATEMENT = " WHERE (`tbempinfa`.`resigndate` > '$datepicker' OR `tbempinfa`.`resigndate` IS Null) AND (`tbempinfa`.`hiredate` <= '$datepicker' OR `tbempinfa`.`hiredate` <= '$datepicker2')";
} else {
	$SQL_WHERE_STATEMENT = " WHERE";
	$SQL_WHERE_STATEMENT .= " (((`tbempinfa`.`resigndate` between '$datepicker' and '$datepicker2') OR `tbempinfa`.`resigndate` ='0000-00-00' OR `tbempinfa`.`resigndate` IS Null) ";
	if ($process!='2'){
		$SQL_WHERE_STATEMENT .= " OR (`tbempinfa`.`hiredate` <= '$datepicker' OR `tbempinfa`.`hiredate` <= '$datepicker2')";
	}
	$SQL_WHERE_STATEMENT .= ")";
}

$SQL_WHERE_STATEMENT .= " AND `tbempinfa`.`companyid`='$companyids'";
$SQL_WHERE_TBPAYPROCESSA = " `tbempinfa`.`companyid`='$companyids'";

if ($empid != "") {
	$SQL_WHERE_STATEMENT .= " AND `tbempinfa`.`empid` ='$empid'";
	$SQL_WHERE_TBPAYPROCESSA .= " AND `tbempinfa`.`empid` ='$empid'";
}
if ($divisionid != "") $SQL_WHERE_STATEMENT .= " AND `tbempinfa`.`divisionid`='$divisionid'";
if ($deptid != "") {
	$SQL_WHERE_STATEMENT .= " AND `tbempinfa`.`deptid` ='$deptid'";
	$SQL_WHERE_TBPAYPROCESSA .= " AND `tbempinfa`.`deptid` ='$deptid'";
}

$satpamHL_overtime=0;
if ($category != "") {
	if ($process=='4' && $category=='1,Staff'){
		$SQL_WHERE_STATEMENT .= " AND (`tbempinfa`.`empcatid` ='$category' OR 
		(`tbempinfa`.`empcatid`='3,Harian Lepas' AND `tbempinfa`.`deptid`='STPM,SATPAM' AND `tbemppersinfa`.`genderid`='2,Female'))";
		$satpamHL_overtime=1;
	}else{
		$SQL_WHERE_STATEMENT .= " AND `tbempinfa`.`empcatid` ='$category'";
	}
}


$div_cutt = explode(",", $cuttoff_divisionid);
$sqlRr = "";
for ($jj = 0; $jj <= count($div_cutt) - 1; $jj++) {
	if ($jj > 0) {
		$sqlRr .= " or ";
	}
	$sqlRr .= "`tbempinfa`.`divisionid` like '%" . $div_cutt[$jj] . "%'";
}
$SQL_WHERE_STATEMENT .= " and (" . $sqlRr . ")";
//$SQL_WHERE_STATEMENT .= " AND (`empactive`='Active')";
$SQL_WHERE_STATEMENT .= " ORDER BY `tbempinfa`.`firstname`";

$dt_startprocess = $datepicker; //ini awal tanggal process payroll
$dt_endprocess = $datepicker2; //ini ahir tanggal process payroll

$dt1_dump = $datepicker;
$dt2_dump = $datepicker2;
$empid_dump = $empid;
$process_dump = $process;
// echo "94 start attendance ".date('Y-m-d H:i:s')."<br>";
$rollback = 0;
//dimatikan dulu ya karena tidak terlalu berpengaruh
//by toto 30 dec 2019
// if($rollback == 1){		
// $st=microtime(true);
// ExecuteData("payroll", 0);
// $nd=microtime(true);	
// echo "Execute Data Attd " . $nd - $st . "<br />";
// }

// echo "selesai";exit;
// echo "106 end attendance ".date('Y-m-d H:i:s')."<br>";

// echo "108 proses payroll ".date('Y-m-d H:i:s')."<br>";
$empid = $empid_dump;
$from_month = $month_dump;
$from_years = $years_dump;
$datepicker = $dt1_dump;
$datepicker2 = $dt2_dump;
$process = $process_dump;

$tm = 0;
$tm2 = 0;
$tm4 = 0;
$tm7 = 0;
$tm9 = 0;
$n = 0;
$tm6 = 0;
$tm10 = 0;
$tm12 = 0;
$tm13 = 0;
$tm14 = 0;
$year_hire = '';
$feeDay = 0;
$workemployee = 0;
$tm15 = 0;
$tm16 = 0;
$tm17 = 0;
$pph21npwp = 0;
$pphpaidminus = 0;
$twork = 0;
$bpjs = 0;
$ot_reg = 0;
$ot_hol = 0;
$shift1 = 0;
$shift2 = 0;
$shift3 = 0;
$upahsgl = 0;


$WHERESQL = '';
$query = "SELECT `leaveid`, `leavename` FROM `tbtleavea` where `present`='0' or `present` is null or `present`=''";
$exec = sql_query($query);
while ($row = sql_fetch_array($exec, MYSQLI_ASSOC)) {
	if (!empty($WHERESQL)) $WHERESQL .= " OR ";
	$WHERESQL .= "`leaveid`='" . $row["leaveid"] . "," . $row["leavename"] . "'";
}
sql_free_result($exec);
if (sql_error($exec)) $msg .= sql_error($exec) . "<br />";
// Akhir pendeklarasian


if (!empty($WHERESQL)) $WHERESQL = " OR " . $WHERESQL;

// Memasukan data SPL berdasarkan tanggal yang ditentukan kedalam variable
$dt1 = strtotime($datepicker);
$dt2 = strtotime($datepicker2);
$arrPro = array();
$difference = $dt2 - $dt1; //Calcuates Difference
$daysago = floor($difference / 60 / 60 / 24); //Calculates Days Old

$l = 1;
$dtselect = $dt1 - 86400;
//-------------------------------------------


// Pendefinisian tanggal pemrosessan
$year_process = substr($datepicker2, 0, 4) + 0;
$month_process = substr($datepicker2, 5, 2) + 0;
$day_process = substr($datepicker2, 8, 2) + 0;

$yymm_process = $year_process . "-" . $month_process;
// Akhir pendefinisian
$processaktif = 0;
$log = 0;
getCountWork($datepicker2, $companyids);

// echo "202 ".$countWork."<br>";exit;
//lakukan penghapusan data di tbpayprocessa sebelu di proses
$str = "DELETE from `tbpayprocessa` where " . $SQL_WHERE_TBPAYPROCESSA . " AND `datefr`='$cut1' and `datetl`='$cut2'";
$sql_p = sql_query($str);
	//echo "selesai ".$str."<br>";exit;
$st = microtime(true);
$query = $SQL_STATEMENT . $SQL_FROM_STATEMENT . $SQL_WHERE_STATEMENT;
//echo "191c" . $query . "<br>";
//exit;
//$query="SELECT * FROM `tbempinfa` WHERE (`resigndate` >= '2018-07-16' OR `resigndate` ='0000-00-00' OR `resigndate` IS Null) AND `hiredate` <= '2018-08-15' AND `companyid`='002,PT SUMISHO GLOBAL LOGISTICS INDONESIA' AND `empid` ='960520-S038' AND `divisionid`='004,WAREHOUSE' AND `deptid` ='403,WH - GIIC' AND `empcatid` ='1,Monthly' AND (`empstsid`<>'5,Expatriate' and `empstsid`<>'6,Outsourcing' ) ORDER BY `firstname`";
$sql_p = sql_query($query);
$numrows = sql_num_rows($sql_p);
while ($r = sql_fetch_array($sql_p, MYSQLI_ASSOC)) {
	$log++;
	$arrotreg = 0;
	$arrothol = 0;
	$salary = 0;
	$processaktif = 1;
	$bjabatan = 0;
	$bjabatanbonus = 0;
	$ptkpwp = 0;
	$tanakistri = 0;
	$ptkp = 0;
	$pkp = 0;
	$pkpnormal = 0;
	$ypph = 0;
	$ypph2 = 0;
	$annual_income = 0;
	$pph21bonus = 0;
	$pph21monthly = 0;
	$pph21monthlynormal = 0;
	$pph21npwp = 0;
	$pphdiff = 0;
	$pajak = 0;
	// echo "762 =>".$pphpaid."<br/>";
	$pphpaid = 0;
	$pphpaidminus = 0;
	$salary_day = 0;
	$thtIuran = 0;
	$bjabatan2 = 0;
	$ynpph = 0;

	$hiredate = $r['hiredate']; //tanggal hire
	$resigndate = $r['resigndate']; //tanggal resign
	$typepayment = $r['typepayment'];

	if ($resigndate == null || $resigndate == '0000-00-00') $resigndate = '9999-99-99';
	if ($hiredate > $datepicker2) continue;

	// echo "202 tbpayprocesexeca resign ".$resigndate."<br>";

	$bjabpph21 = $r['get_allowance']; //dapat biaya jabatan atau tidak	
	$idjamsostek = $r['jamsostek']; //nomor id jamsostek 	

	$npwp = $r['taxid']; //nomor NPWP	


	//get gender
	$sq="select * from `tbemppersinfa` where empid='".$r['empid']."'";
	$mysqlc = sql_query($sq);
	$rcekg = sql_fetch_array($mysqlc, MYSQLI_ASSOC);
	$genderstpm=explode(",",$rcekg['genderid']);

	//hitung total hari kerja dalam bulan berjalan
	$totalHK = 0;
	$c1 = strtotime($datepicker);
	$c2 = strtotime($datepicker2);
	for ($n = $c1; $n <= $c2; $n += 86400) {
		// echo date('d-M-Y',$n)."<br>";
		$day = strtolower(date("D", $n));
		$totalHK++;
		// if($day != "sun" && $day != "sat") $totalHK++;
	}

	$st2 = microtime(true);
	$nd2 = microtime(true);
	$tm2 += ($nd2 - $st2);

	//if($r['resign_aktif']=='c') $resigndate=date("Y-m-d", mktime(0,0,0,12,31,substr($datepicker,0,4) + 1));		
	// Akhir pendefinisian

	// Pendefinisian tanggal pertama kali bekerja
	$year_join = substr($hiredate, 0, 4);
	$month_join = substr($hiredate, 5, 2) + 0;
	$day_join = substr($hiredate, 8, 2) + 0;

	$yymm_join = $year_join . "-" . $month_join;
	// Akhir pendefinisian

	// Pengakumulasian nilai tanggal
	$dt1 = mktime(0, 0, 0, $month_join, $day_join, $year_join);
	$dt2 = mktime(0, 0, 0, $month_process, $day_process, $year_process);

	$ranges = round(floor(($dt2 - $dt1) / 86400) / 360, 1);

	// $query = "SELECT COUNT(`empid`) AS `ttl` FROM `rpt_dailytsa_fix` WHERE `empid`='".$r['empid']."' and `day`='0' AND `datem` between '$datepicker' AND
	// '$datepicker2' AND `timein`<>'' AND `timeout`<>''";


	// $mysql4 = sql_query($query);
	// $r4 = sql_fetch_array($mysql4,MYSQLI_ASSOC);
	// $workNormal=$r4["ttl"];


	$periode_bonus = date("Y-m-d");

	// Akhir pengakumulasian 		

	// Process = 1 --> Process Salary Slip 
	// Process = 2 --> Process THR
	// Process = 3 --> Process Bonus 

	// Pemeriksaan process dari data yang dikirim melalui form
	$separate_slip = '2,No'; //Pemisahan slip THR dan Slip Gaji jika 1,Ya=Dipisah dan sebaliknya

	//dapatkan salary yang berjalan
	// Pendefinisian Mata Uang
	$idmoneys = explode(",", $r['currid']); //digunakan untuk hasil ahir apakah ditransfer pake rupiah atau kurs
	$idmoney = $idmoneys[0];
	
	$st2 = microtime(true);
	// Mendapatkan nilai gaji
		
	GetSalaryByDate($r['empid'], $r['empcatid'], $dt_endprocess);

	if ($salarynew != '') {
		$salary = $salarynew;//echo "339 salaray ".$r['empid']." ".$salary."---".$dt_endprocess."<br>";
	} else {
		//set saja default UMR
		$scr = "SELECT * FROM `tbpaygradea` where def_salary='1'";
		$sqls = sql_query($scr);
		$rds = sql_fetch_array($sqls, MYSQLI_ASSOC);
		$salary = $rds['ammountfr']; //echo "345 salaray ".$r['empid']." ".$salary."---".$dt_endprocess."<br>";
	}
	

	// echo "348 salaray ".$r['empid']." ".$salary."---".$dt_endprocess."<br><br>";
	$nd2 = microtime(true);
	$tm4 += ($nd2 - $st2);
	if ($process == 4) {	//hitung OT saja	
		if ($r['empcatid'] != '1,Staff' && $satpamHL_overtime=="0") {						
			HitungOvertimeMingguan($r['empid'], $r['empcatid'], $dt_startprocess, $dt_endprocess, $salary, $pembagigaji, $r['mealid'], $r['transportid'], $username);

			//echo "356 =>".$realot."<br/>";
			//echo "3d6 =>".$haritransport."<br/>";

			//simpan hasilnya ke tabel
			$cekstr = "delete FROM `tbpayprocessa_overtime` where `empid`='" . $r['empid'] . "' and `datestart`='" . $dt_startprocess . "' and `dateend`='" . $dt_endprocess . "'"; // and `username`='$username'";			
			$rcek = sql_query($cekstr);

			$str = "INSERT into `tbpayprocessa_overtime`(idx_tblprocess,empid,companyid,divid,deptid,monthpay,yearpay,datestart,dateend,salary,salary_perday,pembagisalary,
				realot,hour_ot1,hour_ot2,hour_ot3,hour_ot4,totalot,value_ot,day_transport,valuetransport,val_all_transport,day_meal,valuemeal,val_all_meal,c_sakit,c_cuti,c_izin,c_hadir,c_alpha,c_ln,updated,username) values";
			$str .= "('" . $idx_dataTbl . "','" . $r['empid'] . "','" . $r['companyid'] . "','" . $r['divisionid'] . "','" . $r['deptid'] . "','" . $monthprocesssal . "','" . $yearprocesssal . "','" . $dt_startprocess . "','" . $dt_endprocess . "',
				'" . $salary . "','" . $upahperhari . "','" . $pembagigaji . "','" . $realot . "','" . $hour_ot1 . "','" . $hour_ot2 . "','" . $hour_ot3 . "','" . $hour_ot4 . "','" . $ttl_ot . "','" . $insot . "','" . $haritransport . "','" . $instransport . "','" . $instransport . "','" . $harimeal . "','" . $insmeal . "','" . $insmeal . "',
				'" . $csakit . "','" . $ccuti . "','" . $cizin . "','" . $chadir . "','" . $calpha . "','" . $cln . "','" . date('Y-m-d H:i:s') . "','$username')";

			//echo "qq ".$str."<br>";
			$rcek = sql_query($str);
		}elseif ($r['empcatid'] == '1,Staff' || $satpamHL_overtime=="1"){//} ($r['deptid']=="STPM,SATPAM" && strtolower($genderstpm[1])=="female" && $r['empcatid'] == '3,Harian Lepas')) {			
			//1. baca overtime dulu
			//2. baca shift1,2,3
			
			HitungOvertimeStaff($r['empid'], $r['empcatid'], $dt_startprocess, $dt_endprocess, $salary, $pembagigaji, $r['mealid'], $r['transportid'],$r['tunjangankendaraan'],$r['empcatid'],$genderstpm[1],$r['deptid'], $username);

			//echo "377 =>".$realot."<br/>";
			//simpan hasilnya ke tabel
			$cekstr = "delete FROM `tbpayprocessa_overtime_insentif_staff` where `empid`='" . $r['empid'] . "' and `datestart`='" . $dt_startprocess . "' and `dateend`='" . $dt_endprocess . "'"; // and `username`='$username'";			
			$rcek = sql_query($cekstr);

			$str = "INSERT into `tbpayprocessa_overtime_insentif_staff`(idx_tblprocess,empid,companyid,divid,deptid,monthpay,yearpay,datestart,dateend,empcatid,total_ot,
				krsama20jam_ot,val_krsama20jam_ot,20smpai50jam_ot,val_20smpai50jam_ot,lbih50jam_ot,val_lbih50jam_ot,day_transport,valuetransport,val_all_transport,day_meal,valuemeal,val_all_meal,shift1n2sabtu,
				value_shift1n2sabtu,val_all_shift1n2sabtu,shift2,value_shift2,val_all_shift2,shift3,value_shift3,val_all_shift3,updated,username) values";
			$str .= "('" . $idx_dataTbl . "','" . $r['empid'] . "','" . $r['companyid'] . "','" . $r['divisionid'] . "','" . $r['deptid'] . "','" . $monthprocesssal . "','" . $yearprocesssal . "','" . $dt_startprocess . "','" . $dt_endprocess . "','".$r['empcatid']."','".$ttl_ot."',
				'" . $krsama20jam_ot . "','" . $val_krsama20jam_ot . "','" . $dua0smpai50jam_ot . "','" . $val_20smpai50jam_ot . "','" . $lbih50jam_ot . "','" . $val_lbih50jam_ot . "','" . $haritransport . "','" . $instransport . "','" . $instransport . "','" . $harimeal . "','" . $insmeal . "','" . $insmeal . "','".$shift1_s."',
				'" . $shift1allw_s . "','" . $insshift1_s . "','" . $shift2 . "','" . $shift2allw . "','" . $insshift2  . "','" . $shift3  . "','".$shift3allw."','".$insshift3 ."','" . date('Y-m-d H:i:s') . "','$username')";

			 //echo "qq ".$str."<br><br>";
			$rcek = sql_query($str);

		}
	}elseif ($process == 2) {	//hitung thr	
		
		thr($r['empid'], $r['empcatid'], $dt_startprocess, $dt_endprocess, $salary, $pembagigaji, $r['paythrid'], $username,$r['empstsid'],$r['pointofdate']);

		//simpan hasilnya ke tabel
		$cekstr = "delete FROM `tbpayprocessa_thr` where `empid`='" . $r['empid'] . "' and `monthpay`='" . $monthprocesssal . "' and `yearpay`='" . $yearprocesssal . "'"; 
		$rcek = sql_query($cekstr);

		$str = "INSERT into `tbpayprocessa_thr`(idx_tblprocess,empid,companyid,divid,deptid,empcatid,monthpay,yearpay,datefr,datetl,bs_salary,grade_sal,jml_upah,pembagisalary,
			hiredate,datepay,multiply,thrgroup,ammount_thr,updated,username,masa_kerja) values";
		$str .= "('" . $idx_dataTbl . "','" . $r['empid'] . "','" . $r['companyid'] . "','" . $r['divisionid'] . "','" . $r['deptid'] . "','".$r['empcatid']."','" . $monthprocesssal . "','" . $yearprocesssal . "','" . $dt_startprocess . "','" . $dt_endprocess . "',
			'" . $basicsalary . "','".$grade."','".$salarynew."','" . $pembagigaji . "','" . $r['pointofdate'] . "','" . $datepay . "','" . $pengali . "','" . $r['paythrid'] . "','" . $ammount_thr . "','" . date('Y-m-d H:i:s') . "','$username','$masa_kerja_thr')";

		//echo "qq ".$str."<br><br>";
		$rcek = sql_query($str);
	} elseif ($process ==1) {//salary
		if ($r['empcatid'] == '3,Harian Lepas') {
			//hapus dulu
			$cekstr = "delete FROM `tbpayprocessa_phl` where `empid`='" . $r['empid'] . "' and `datefr`='" . $dt_startprocess . "' and `datetl`='" . $dt_endprocess . "'"; // and `username`='$username'";			
			//echo "415 ".$cekstr."<br>";
			$rcek = sql_query($cekstr);
		}
		//echo "417 =>".$countalpha."<br/>";

		$nd2 = microtime(true);
		$tm6 += ($nd2 - $st2);

		// Pendefinisian variable untuk perhitungan pajak
		$leveltrk = '';
		$inctxth = 0;
		$inctx = 0;
		$incth = 0;
		$dectx = 0;
		$decun = 0;
		$mpphnow = 0;
		$inctxth_x = 0;
		$leveltrk = ($tblhist == 1 ? $fieldhist['paygrpid'] : $r['paygrpid']);
		$incpph = 0;
		

		if ($leveltrk == '') {
			//set saja default 
			$scr = "SELECT * FROM `tbpayleveltrka` where def_group='1'";
			$sqls = sql_query($scr);
			$rds = sql_fetch_array($sqls, MYSQLI_ASSOC);
			$leveltrk = $rds['leveltrk'];
		}
		
		// Akhir pendefinisian		

		// Pemeriksaan melalui pencarian data dalam proses gaji sebelumnya yang ada didalam database
		$monthminus = 0;

		$st2 = microtime(true);
		$sql = "select SUBSTRING(`datetl`, 6, 2) as `monthbefore` from `tbpayprocessa` where 
						`datetl` < '$datepicker2' and SUBSTRING(`datetl`, 9, 2) = '20' and SUBSTRING(`datefr`, 
						9, 2) = '21' and SUBSTRING(`datetl`, 1, 4) = '$year_process' and `empid` = '" .
			($tblhist == 1 ? $fieldhist['empid'] : $r['empid']) . "' order by `datetl` asc";
		$sql2 = "select SUBSTRING(CAST([datetl] AS CHAR(20)), 6, 2) as [monthbefore] from 
						[dbo].[tbpayprocessa] where [datetl] < '$datepicker2' and SUBSTRING(
						CAST([datetl] AS CHAR(20)), 9, 2) = '20' and SUBSTRING(CAST([datefr] AS CHAR(20))
						, 9, 2) = '21' and SUBSTRING(CAST([datetl] AS CHAR(20)), 1, 4) = '$year_process' 
						and [empid] = '" . ($tblhist == 1 ? $fieldhist['empid'] : $r['empid']) . "' order by [datetl] 
						asc";
		// echo $sql;exit;
		$exe = sql_query($sql, $sql2);
		$rexe = sql_fetch_array($exe, MYSQLI_ASSOC);
		if ($rexe) {	// bila data sebelumnya sudah pernah ada		
			if ($month_process >= $rexe['monthbefore']) {
				if ($rexe['monthbefore'] + 0  != 1) {
					$monthminus = $rexe['monthbefore'] - 1;

					if ($process == 2 || $process == 3) {
						if ($month_process == 1) {
							$monthminus = 0;
						} else {
							if ($month_process - $rexe['monthbefore'] == 0) {
								$monthminus = 0;
							} else {
								$monthminus = $rexe['monthbefore'];
							}
						}
					}
				} else {
					if ($process == 2 || $process == 3) {
						if ($month_process - 1 == 0) {
							$monthminus = 0;
						} else {
							$monthminus = 1;
						}
					}
				}
			} else {
				$monthminus = $month_process - 1;
			}
		} else {
			$monthminus = $month_process - 1;
		}
		sql_free_result($exe);
		if (sql_error($exe)) $msg .= sql_error($exe) . "<br />";
		$nd2 = microtime(true);
		$tm9 += ($nd2 - $st2);


		// Akhir pemeriksaana

		// echo "481 =>".$datepicker."<br/>";
		// echo "482 =>".$datepicker2."<br/>";
		// exit;

		$descP = "1";
		$display = "1";
		$ptdarr = "1";
		$strArr = "1";
		$h = 0;
		$desc = array();
		$amount = array();
		$jminus = 0;

		// Melakukan pemrosessan penggajian dari component-component yang sudah ditetapkan
		// echo "494 proses get compnnen user id ".$r['empid']." start ".date('Y-m-d H:i:s')."<br>";
		$st2 = microtime(true);
		$query = "select * from `tbpayleveltrka` where `leveltrk`='$leveltrk' and 
						`companyid`='{$r["companyid"]}'";

		 
		$sql2 = sql_query($query);
		$num = sql_num_rows($sql2);
		 //echo "491 ".$num ."> 0 &&". $salary ;
		$tarifot1 = '';
		$tarifot2 = '';
		// echo "529=>".$countalpha."<br/>";
		if ($num > 0 && $salary > 0) :
			$r2 = sql_fetch_array($sql2, MYSQLI_ASSOC);
			for ($i = 1; $i <= 50; $i++) {
				if (isset($r2['desc' . $i])) {
					// echo "tbpayprocessa idx ".$i." des ".$r2['desc'.$i]." function ".$r2['stmnt'.$i]."<br>";
					if ($r2['desc' . $i] != "" && substr($r2['ynarr'], $i, 1) == "c") {
						$h++;

						$p_arr = (substr($r2['parr'], $i, 1) == "") ? "+" : (substr($r2['parr'], $i, 1));
						$descP .= $p_arr;
						$strArr .= substr($r2['starr'], $i, 1);
						$display .= (substr($r2['disparr'], $i, 1) == "") ? "+" : (substr($r2['disparr'], $i, 1));

						if ($r2['stmnt' . $i] != "") {
							if ($process == 1) {
								if (strtolower($r2['stmnt' . $i]) == "thr" || strtolower($r2['stmnt' . $i]) == "bonus") {
									$desc[$h] = $r2['desc' . $i];
									$amount[$h] = 0;
									getTxnThnD($amount[$h]);
								} else {
									$r2['stmnt' . $i]();
								}
							} else if ($process == 2) {
								if (strtolower($r2['stmnt' . $i]) == "thr") {
									$r2['stmnt' . $i]();
								} else {
									$desc[$h] = $r2['desc' . $i];
									$amount[$h] = 0;
									getTxnThnD($amount[$h]);
								}
							} else if ($process == 3) {
								if (strtolower($r2['stmnt' . $i]) == "bonus") {
									$r2['stmnt' . $i]();
								} else {
									$desc[$h] = $r2['desc' . $i];
									$amount[$h] = 0;
									getTxnThnD($amount[$h]);
								}
							}
						}
					} else if ($r2['desc' . $i] != "") {
						$h++;

						$p_arr = (substr($r2['parr'], $i, 1) == "") ? "+" : (substr($r2['parr'], $i, 1));
						$descP .= $p_arr;
						$display .= (substr($r2['disparr'], $i, 1) == "") ? "+" : (substr($r2['disparr'], $i, 1));

						$desc[$h] = $r2['desc' . $i];
						$amount[$h] = 0;
						getTxnThnD($amount[$h]);
					} //endif
				}
			} //end for($i=1;$i<=35;
			// echo "583=>".$countalpha."<br/>";
			//data detail perhitungan payroll untuk PHL disimpan
			if ($r['empcatid'] == '3,Harian Lepas') {
				//echo "tbpayprocessexeca ".$salary_perhour."<br>";
				//insert		
				
				//tamabhan 9 feb 21 cek resigndate
				//jika berada ditengah2 maka gak ikut penggajian
				//tapi kalau resign = ahir cutoff maka ikut				
				//contoh kasus abdullah(61000557) di resign tgl 29 jan 21 (cutt of 27-02) ada data absen 27-29 ke proses
				$processsal=0;
				if ($r['resigndate']>=$datepicker and $r['resigndate']<$datepicker2){
					$processsal=1;
					$salary=0;
					if ($r['resigndate']==$datepicker2){
						$processsal=0;
					}
				}

				if ($processsal==0){
					$cekstr = "INSERT INTO tbpayprocessa_phl(empid,monthpay,yearpay,datefr,datetl,
					salary,salaryperday,salaryperhour,jml_hari,amount_hari,jml_waktu,amount_waktu,jml_shift2,ammount_shift2,
					jml_shift3,ammount_shift3,processby,dateprocess,ammount_grand_sal,addmoney) values('" . $r['empid'] . "'," . $monthprocesssal . "," . $yearprocesssal . ",'" . $datepicker . "','" . $datepicker2 . "',
					'$salarynew','$salary_day_phl','$salary_perhour','$jumlahhari','$ammount_day','$jumlahwaktu','$ammount_waktu','$countshift2','$shift2allw',
					'$countshift3','$shift3allw','$username','" . date('Y-m-d H:i:s') . "','$ammount_grand_sal','$addmoney')";

					//echo "6009" . $cekstr . "<br><br>";
					$rcek = sql_query($cekstr);
				}
			}

			if (sql_error($sql2)) $msg .= sql_error($sql2) . "<br />";
			sql_free_result($sql2);
			$nd2 = microtime(true);
			$tm10 += ($nd2 - $st2);
			// Akhir pemrosessan					

			/*// Melakukan pemrosessan tambahan di luar component-component yang sudah ditetapkan	
					$st11=microtime(true);				
					latefines(); // Mendefinisikan late di jam istirahat
					$nd11=microtime(true);
					$tm11+=($nd11 - $st11);*/

			if ($process == 1) {
				$st12 = microtime(true);
				loan(); // Mendefinisikan pinjaman karyawan
				$nd12 = microtime(true);
				$tm12 += ($nd12 - $st12);

				$st13 = microtime(true);
				reimburse(); // Mendefinisikan pengembalian terpakai
				$nd13 = microtime(true);
				$tm13 += ($nd13 - $st13);
			}
		endif;

		// echo "638=>".$countalpha."<br/>";

		// Akhir pemrosessan
		$st14 = microtime(true);
		if ($process == 2) { //untuk di SGL THR menggunakan metode gross up		
			Akumulasi_Pendapatan_THR(); //tax_gaji_thr();
			//Akumulasi_GrossUp();	
		} elseif ($process == 3) { //untuk di SGL BONUS	
			Akumulasi_Pendapatan_BONUS();
		} else {
			if (substr($r['taxmethodid'], 0, 1) == 2) {
				Akumulasi_GrossUp();
			} else {	//gross		
				Akumulasi_Pendapatan_Operator_Rider();
			}
		}

		$nd14 = microtime(true);
		$tm14 += ($nd14 - $st14);

		$netto = 0;

		// Pendefinisian variable total gaji bersih
		if ($process == '1') {
			for ($i = 1; $i <= $h; $i++) {
				if (!is_numeric($amount[$i])) {
					if (!is_string($amount[$i])) {
						$amount[$i] = 0;
					}
				}
				if (substr($descP, $i, 1) == "-") {
					$netto = round($netto - $amount[$i]);
					// echo "KURANGI ".$i."==".$descP."==".$desc[$i]."==".$amount[$i]." ".substr($descP,$i,1)." ".$display[$i]."<br>";
				} else if (substr($descP, $i, 1) == "+") {
					$netto = round($netto + $amount[$i]);
					// echo "TAMBAH====> ".$i."==".$descP."==".$desc[$i]."==".$amount[$i]." ".substr($descP,$i,1)." ".$display[$i]."<br>";					
				}
			}
		} elseif ($process == '2') {
			for ($i = 1; $i <= $h; $i++) {
				if (strtolower($desc[$i]) == 'thr') {
					$netto = round($amount[$i]);	//thr tidak ada pajak (dibayar oleh perusahaan)
				}
			}
		} elseif ($process == '3') {
			//for ($i=1;$i<=$h;$i++){
			//if (strtolower($desc[$i])=='bonus'){
			//$netto=round($amount[$i]);	
			$netto = round($inctxth_x); //sudah dikurangi pajak
			//}					
			//}
		}

		// echo "639 Proses pajak user id ".$r['empid']." end ".date('Y-m-d H:i:s')."<br><br>";
		// $netto=pembulatan($netto);

		// echo "hasil Neto ".$netto."<br>";
		//echo number_format(round($netto, -2 )); 

		// Akhir pendefinisian

		// Pendefinisian variable pada transfer bank
		$bankid[1] = "";
		$bankid[2] = "";
		$bankid[3] = "";
		$accnumber[1] = "";
		$accnumber[2] = "";
		$accnumber[3] = "";
		$accname[1] = "";
		$accname[2] = "";
		$accname[3] = "";
		$pertrans[1] = 0;
		$pertrans[2] = 0;
		$pertrans[3] = 0;
		$salary_perday = '';
		if ($netto >= 0) {

			if (isset($r['bankid'])) {
				$bankid[1] = 'BCA,BCA';
			}
			$bankid[1] = $r['bankid'];
			$bankid[2] = $r['bank2id'];
			$bankid[3] = $r['bank3id'];


			$accnumber[1] = $r['accnumber'];
			$accnumber[2] = $r['accnumber2'];
			$accnumber[3] = $r['accnumber3'];
			$name22 = ($tblhist == 1 ? $fieldhist['firstname'] : $r['firstname']);
			$midname22 = ($tblhist == 1 ? trim($fieldhist['midname']) : trim($r['midname']));
			$lastname22 = ($tblhist == 1 ? trim($fieldhist['lastname']) : trim($r['lastname']));
			if ($midname22 != "") $name22 .= " " . $midname22;
			if ($lastname22 != "") $name22 .= " " . $lastname22;

			if ($r['accname'] == '') {
				$accname[1] = $name22;
			} else {
				$accname[1] = $r['accname'];
			}
			$accname[2] = $r['accname2'];
			$accname[3] = $r['accname3'];

			$pertrans[1] = $r['salrypertrans'];
			$pertrans[2] = $r['salrypertrans2'];
			$pertrans[3] = $r['salrypertrans3'];


			// echo "730 bank ".$bankid[1]." acc ".$accnumber[1]." perta ".$pertrans[1]."<br>";
			/*if($countWork > 0){
						$salary_perday=round(decrypt($r['salary']) / $countWork);//tambah ali
					}else{
						$salary_perday=0;
					}*/
			$salary_perday = $feeDay;
		}
		//tamabhan toto lihat hasil ahir apakah dikirim dalam rupiah atau selain rupiah
		$inrupiah = 0;
		if (strtolower($idmoney) <> "rp") {
			$convs = convertOther($idmoney, $netto, $datepicker2);
			$inrupiah = 1;
		}
		//endahir

		// if ($typepayment=='2,transfer'){
		for ($i = 1; $i <= 3; $i++) {
			$transbank[$i] = 0;
			//if ($bankid[$i]!="" && $accnumber[$i]!="" && $accname[$i]!=""){
			if ($bankid[$i] != "" && $accnumber[$i] != "") {
				// $transbank[$i]=encrypt(round($netto * $pertrans[$i] / 100));					
				if ($inrupiah == 0) {
					$transbank[$i] = encrypt(round($netto * 100 / 100));
				} else {
					$transbank[$i] = encrypt(round($convs[1] * 100 / 100));
				}
			} else {
				$transbank[$i] = encrypt($transbank[$i]);
			}
		}
		// }elseif ($typepayment=='1,cash'){
		// $transbank[1]=encrypt(round($netto));
		// }

		//echo "neto ".$netto." bank ".$transbank[1]."<br>";
		// Akhir pendefinisian

		$st15 = microtime(true);
		$total_kerja = $workemployee;
		$str = "select sum(`overtime`) as `total` from `tbamonthlytsa` where (`datem` 
					 between '$datepicker' AND '$datepicker2') and (`username`='$username' and `empid`
					 ='" . $r['empid'] . "' and `work_day`='0')";
		$str2 = "select sum(CONVERT(FLOAT, [overtime])) as [total] from [dbo].[tbamonthlytsa] 
					 where ([datem] between '$datepicker' AND '$datepicker2') and ([username]='$username' 
					 and [empid]='" . $r['empid'] . "' and [work_day]='0')";
		$data = sql_query($str, $str2);
		$rd = sql_fetch_array($data, MYSQLI_ASSOC);
		$lembur_biasa = $rd['total'];
		sql_free_result($data);
		if (sql_error($data)) $msg .= sql_error($data) . "<br />";
		$nd15 = microtime(true);
		$tm15 += ($nd15 - $st15);

		$st16 = microtime(true);
		$str = "select sum(`overtime`) as `total` from `tbamonthlytsa` where (`datem` 
					   between '$datepicker' AND '$datepicker2') and (`username`='$username' and `empid`
					   ='" . $r['empid'] . "' and `work_day`='1' and `work_day`='2')";
		$str2 = "select sum(CONVERT(FLOAT, [overtime])) as [total] from [dbo].[tbamonthlytsa] 
					   where ([datem] between '$datepicker' AND '$datepicker2') and ([username]='$username' 
					   and [empid]='" . $r['empid'] . "' and [work_day]='1' and [work_day]='2')";
		$data = sql_query($str, $str2);
		$r2 = sql_fetch_array($data, MYSQLI_ASSOC);
		$lembur_libur = $r2['total'];
		sql_free_result($data);
		if (sql_error($data)) echo sql_error($data) . "<br />";
		$nd16 = microtime(true);
		$tm16 += ($nd16 - $st16);

		// Pengenkripsian data variable yang sudah didefinisikan sebelum-sebelumnya	
		$netto = encrypt(floatval($netto));
		$inctxth = encrypt(floatval($inctxth_x + $incpph));

		$inctx = encrypt(floatval($inctx));
		$incth = encrypt(floatval($incth));
		$dectx = encrypt(floatval($dectx));
		$decun = encrypt(floatval($decun));
		$bjabatan = encrypt(floatval($bjabatan));
		$bjabatanbonus = encrypt(floatval($bjabatan2));
		$ptkpwp = encrypt(floatval($ptkpwp));
		$tanakistri = encrypt(floatval($tanakistri));
		$ptkp = encrypt(floatval($ptkp));
		$pkp = encrypt(floatval($pkp));
		$pkpnormal = encrypt(floatval($pkpnormal));
		$ypph = encrypt(floatval($ypph));
		$ypph2 = encrypt(floatval($ypph2));
		$annual_income = encrypt(floatval($annual_income));
		$pph21bonus = encrypt(floatval($pph21bonus));
		$pph21monthly = encrypt(floatval($pph21monthly));
		$pph21monthlynormal = encrypt(floatval($ynpph));
		$pph21npwp = encrypt(floatval($pph21npwp));
		$pphdiff = encrypt(floatval($pphdiff));
		$pajak = encrypt(floatval($pajak));
		// echo "762 =>".$pphpaid."<br/>";
		$pphpaid = encrypt(floatval($pphpaid));
		$pphpaidminus = encrypt(floatval($pphpaidminus));
		$salary_day = encrypt(floatval($salary_perday));
		$thtIuran = encrypt(floatval($thtIuran));
		// Akhir pengekripsian

		// Pendefinisian variable nama
		$name2 = ($tblhist == 1 ? $fieldhist['firstname'] : $r['firstname']);
		$midname = ($tblhist == 1 ? trim($fieldhist['midname']) : trim($r['midname']));
		$lastname = ($tblhist == 1 ? trim($fieldhist['lastname']) : trim($r['lastname']));

		if ($midname != "") $name2 .= " " . $midname;
		if ($lastname != "") $name2 .= " " . $lastname;
		// Akhir pendefinisian

		// Pendefinisian variable nama proses yang dilakukan
		if ($process == 1) {
			$nmprocess = "sly";
		} else if ($process == 2) {
			$nmprocess = "thr";
		} else if ($process == 3) {
			$nmprocess = "bns";
		}
		// Akhir pendefinisian
		$datepicker2 = $dtp2;
		// Melakukan manipulasi data pada database
		$insert = 0;
		$allowupdate = 'c';
		if ($allowupdate == 'c') {
			$st17 = microtime(true);
			$querys = "delete from `tbpayprocessa` where `empid`='" . $r['empid'] . "' and 
							`datefr`='$datepicker' and `datetl`='$datepicker2' and `processpay`=
							'$nmprocess'";

			$return = sql_query($querys);
			sql_free_result($return);
			if (sql_error($return)) $msg .= sql_error($return) . "<br />";
			$nd17 = microtime(true);
			$tm17 += ($nd17 - $st17);

			if ($nmprocess == "thr") {
				if ($netto == 'nw==') {
					$insert = 0;
				} else {
					$insert = 1;
				}
			} else {
				$insert = 1;
			}
		}

		// echo "849 =>".$salary."<br/>";
		
		// echo "890 =>".$insert."<br/>";
		// echo "890 =>".$salary."<br/>";
		
		// echo "894 =>".$countalpha."<br/>";
		
		//------------------------------------------------------------------
		if ($insert == 1 && $salary > 0) {
			$pph21param = $r['astekcalc'];
			$empsts = $r['empstsid'];
			$maritalsts = $marital;
			
			// echo "masuk sini";

			$incometxth = $inctxth;
			$incometxnth = $inctx;
			$incomentx = $incth;
			$deducbtx = $dectx;
			$deducatx = $decun;
			$ptkpbiayajbt = $bjabatan;
			$ptkpwpsendiri = $ptkpwp;
			$ptkptotal = $ptkp;
			$pph21annual = $ypph;
			$pph21annual2 = $ypph2;
			$pph21bonus = $pph21bonus;
			$pph21monthly = $pph21monthly;
			$pph21prev = $pajak;
			$pph21paid = $pphpaid;
			$pph21paidminus = $pphpaidminus;
			$pph21dec = $pphdiff;
			$work_day = $twork;
			$iuran_tht = $thtIuran;
			// echo $datepicker2;
			// exit;
			$st2 = microtime(true);
			$querys = "INSERT INTO `tbpayprocessa` (`empid`, `name`, `leveltrk`, `pph21param`, 
							`empsts`, `companyid`, `deptid`, `titleid`, `datefr`, `datetl`, `processpay`, `maritalsts`,
							`annual_income`, `incometxth`, `incometxnth`, `incomentx`, `deducbtx`, `deducatx`, 
							`ptkpbiayajbt`, `ptkpwpsendiri`, `ptkptunjangan`, `ptkptotal`, `pkp`, `pph21annual`, 
							`pph21annual2`, `pph21bonus`, `pph21monthly`, `pph21prev`, `pph21paid`, `pph21dec`, 
							`pnarr`, `netto`, `work_day`, `bankid`, `accnumber`, `accname`, `salrypertrans`, 
							`bankamount`, `bankid2`, `accnumber2`, `accname2`, `salrypertrans2`, `bankamount2`, 
							`bankid3`, `accnumber3`, `accname3`, `salrypertrans3`, `bankamount3`";

			if (strtolower($idmoney) == "rp") {
				$querys .= ", `updated`, `username`";
			} else {
				$querys .= ", `kursvalue`, `updated`, `username`";
			}

			for ($i = 1; $i <= 50; $i++) {
				if (isset($desc[$i])) {
					if ($desc[$i] != "")	$querys .= ", `desc" . $i . "`, `amount" . $i . "`";
				}
			}



			$querys .= ", `disparr`, `count_work`,`ot_reguler`,`ot_holiday`, `salary_perday`, 
							`ptkpbiayajbtbonus`, `pkpnormal`, `pph21normalannual`, `pph21npwp`, `bruto`, 
							`jhtdeduc`, `ptdarr`, `strarr`, `bpjs_plan`, `iuran_tht`, `npwp`, `periode_bonus`,`ot_reg`,`ot_hol`,
							`shift1count`,`shift2count`,`shift3count`,`shift1allw`,`shift2allw`,`shift3allw`,
							`counthadir`,`countln`,`countizin`,`countcuti`,`countsakit`,`countalpha`,`countmasuklibur`,`tarifot1`,`tarifot2`,
							`count_notwork`,`arracumotreg`,`arracumothol`,`fee`,`pph21paidminus`,`count_off`) VALUES ('" . $r['empid'] . "', '$name2',
							'$leveltrk', '$pph21param', '$empsts', '$companyids', '" . $r['deptid'] . "', '" . $r['titleid'] . "',
							'$datepicker', '$datepicker2', '$nmprocess', '$maritalsts', '$annual_income', 
							'$incometxth','$incometxnth', '$incomentx', '$deducbtx', '$decun', '$ptkpbiayajbt', 
							'$ptkpwpsendiri', '$ptkptunjangan', '$ptkptotal', '$pkp', '$pph21annual', '$pph21annual2', 
							'$pph21bonus', '$pph21monthly', '$pph21prev', '$pph21paid', '$pph21dec', '$descP', '$netto', 
							'$totalmasuk'";

			for ($i = 1; $i <= 3; $i++) {
				if (!isset($transbank[$i])) {
					$transbank[$i] = '';
					$pertrans[$i] = '';
				}
				$querys .= ", '" . $bankid[$i] . "', '" . $accnumber[$i] . "', '" . $accname[$i] . "', 
								 '" . $pertrans[$i] . "', '" . $transbank[$i] . "'";
			}

			if (strtolower($idmoney) == "rp") {
				$querys .= ", '" . date("Y-m-d") . "', '$username'";
			} else {
				$querys .= ", '$kursvalue', '" . date("Y-m-d") . "', '$username'";
			}

			for ($i = 1; $i <= 50; $i++) {
				if (isset($desc[$i])) {
					if ($desc[$i] != "") {
						$amount[$i] = (empty($amount[$i])) ? 0 : $amount[$i];
						$querys .= ", '" . $desc[$i] . "', '" . encrypt($amount[$i]) . "'";
					}
				}
			}

			$brutopph = encrypt($brutopph);
			$jminus = encrypt($jminus);

			$querys .= ", '$display', '$total_kerja', '$lembur_biasa', '$lembur_libur', '$salary_day', 
							 '$bjabatanbonus', '$pkpnormal', '$pph21monthlynormal', '$pph21npwp', '$brutopph', 
							 '$jminus', '$ptdarr', '$strArr', '$multibpjs', '$thtIuran', '$taxid', '$periode_bonus','$ot_reg','$ot_hol',
							 '$countshift1','$countshift2','$countshift3','" . encrypt($shift1allw) . "','" . encrypt($shift2allw) . "','" . encrypt($shift3allw) . "',
							 '$counthadir','$countln','$countizin','$countcuti','$countsakit','$countalpha','$countmasuklibur','" . encrypt($tarifot1) . "','" . encrypt($tarifot2) . "',
							 '$notwork','$arrotreg','$arrothol','" . encrypt($upahsgl) . "','$pph21paidminus','$countOFF')";


			// echo $querys;

			// echo "914 =>".$datepicker."<br/>";
			// echo "915 =>".$datepicker2."<br/>";
			// exit;

			 // echo $querys."<br/><br>";
			// exit;

			$return = sql_query($querys);
			if (sql_error($return)) $msg .= sql_error($return) . "<br />";
			sql_free_result($return);
			$nd2 = microtime(true);
			$tm += ($nd2 - $st2);
		}
		// Akhir manipulasi database	
		//}
	}	//endif
} //end while

// exit;

sql_free_result($sql_p);
if (sql_error($sql_p)) $msg .= sql_error($sql_p) . "<br />";
$nd = microtime(true);

/*echo "Get Count Work " . $tm2 . "<br />";
	echo "Cek Bonus THR " . $tm3 . "<br />";
	echo "Set Salary " . $tm4 . "<br />";
	echo "Set Change Attd " . $tm5 . "<br />";
	echo "Get Change Attd " . $tm6 . "<br />";
	echo "Get Status Tax " . $tm7 . "<br />";
	echo "Convert Currency " . $tm8 . "<br />";
	echo "Get Month Hire " . $tm9 . "<br />";
	echo "Get Compononent Process " . $tm10 . "<br />";
	//echo "Process denda late " . $tm11 . "<br />";
	echo "Process loan " . $tm12 . "<br />";
	echo "Process reimburse " . $tm13 . "<br />";
	echo "Process PPh21 " . $tm14 . "<br />";
	echo "Calculate OT weekday " . $tm15 . "<br />";
	echo "Calculate OT holiday " . $tm16 . "<br />";
	echo "Delete data payroll " . $tm17 . "<br />";
	echo "Proses data payroll " . ($nd - $st) . "<br />";*/

$akhir = microtime(true);
$time = ($akhir - $awal);
// echo "927 proses payroll end ".date('Y-m-d H:i:s')."<br>";
$msg = "Waktu proses " . $time . "<br />";
