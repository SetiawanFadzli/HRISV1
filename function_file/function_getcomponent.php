<?php
//1. Read Grade
function graderead($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $hiredate;
	global $basicsalary;
	global $mk_inmonth;
	global $mk_inyear;
	global $pembagigaji;
	global $salary_day_phl;
	global $salary_perhour;
	global $kenaikanbaru;
	global $salaryold;


	
	
	$desc[$h] = $r2['desc' . $i];
	GetSalaryByDate($r['empid'], $r['empcatid'], $datepicker2);


	if (floatval($r2["amount" . $i]) > 0) $amount[$h] = floatval(decrypt($r2["amount" . $i]));
	else $amount[$h] = $grade;
}

//2. Salary PerDay
function salaryperday($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $normal;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $salary_day_phl;
	global $salary_perhour;
	global $kenaikanbaru;
	global $salaryold;

	
	

	$desc[$h] = $r2['desc' . $i];
	GetSalaryByDate($r['empid'], $r['empcatid'], $datepicker2);
	// echo "81 =>".$salarynew."<br/>";
	// echo "pembagi gaji->".$pembagigaji."<br/>";
	$salperday = round($salarynew / $pembagigaji);

	//echo "84 process ".$salperday ."= round(".$salarynew ."/". $pembagigaji.")<br><br>";
	if (floatval($r2["amount" . $i]) > 0){
		$amount[$h] = floatval(decrypt($r2["amount" . $i]));
	}else{
		$amount[$h] = $salperday;
	}
	
	// echo "91 =>".$amount[$h]."<br/>";
	
}

//3. basic untuk Salary
function salary($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $feeDay;
	global $countOFF;
	global $kenaikanbaru;
	global $salaryold;
	global $salary_day_phl;
	global $salary_perhour;
	global $jmlupah;
	global $countizin;
	global $countalpha;
	global $countOFF;	
	global $ammount_grand_sal;
	global $jum_hari_kerja;
	global $jumlahhari;
	global $jumlahwaktu;
	global $addhari;
	global $addwaktu;
	global $addshift2;
	global $addshift3;
	global $adddescr;
	global $ammount_day;
	global $ammount_waktu;
	global $addharimeal;
	global $addharitransport;
	global $addmoney;


	$tgl1 = substr($datepicker2, 0, 7) . "-01";
	$lastday = date('t', strtotime($tgl1));
	$tgl2 = substr($datepicker2, 0, 7) . "-" . $lastday;


	$desc[$h] = $r2['desc' . $i];
	//echo "147 ".$desc[$h]."<br>";
	// echo "tgl ".$datepicker." to ".$datepicker2."<br>";
	GetSalaryByDate($r['empid'], $r['empcatid'], $datepicker2);
//echo "147 salday ".$salary_day_phl."<br>";
	if ($r['empcatid'] == '3,Harian Lepas') {
		//echo "cek awal<br>";
		$ammount_grand_sal=0;
		HitungSalary_HarianLepas($r['empid'], $r['empcatid'], $datepicker, $datepicker2, $pembagigaji);

		//ada tambahan manual untuk menambah atau mengurangi waktu, sehingga berpengariuh terhadap upah
		//add 30 juni 20
		
		$addhari=0;
		$addwaktu=0;
		$addshift2=0;
		$addshift3=0;
		$adddescr=0;
		$v_addhari=0;
		$addharimeal=0;
		$addharitransport=0;
		/*echo "158 jumupah awal ".$jmlupah."<br>";
		echo "159 jumhari awal".$jumlahhari."<br>";
		echo "160 jumwaktu awal". $jumlahwaktu."<br><br>";*/

		GetManualHL($r['empid'],'1',$datepicker,$datepicker2); //get function
		$v_addhari=$addhari*$salary_day_phl;
		//echo "162 hitung vaddhari ".$v_addhari."=".$addhari."*".$salary_day_phl."<br>";
		$v_addwaktu=$addwaktu*$salary_perhour;
		//echo "164 hitung v_addwaktu ".$v_addwaktu."=".$addwaktu."*".$salary_perhour."<br>";

		//echo "165 jumhari ahir".$jumlahhari." add hari ".$addhari."<br>";
		$jumlahhari=$jumlahhari+$addhari;

		//echo "170 jumhari ahir".$jumlahhari."=".$jumlahhari."+".$addhari."<br>";
		$ammount_day+=$v_addhari;
		$jmlupah+=$v_addhari;
		//echo "172 jumupah ahir".$jmlupah."+=".$v_addhari."<br>";

		$jumlahwaktu=$jumlahwaktu+$addwaktu;
		//echo "175 jumhari ahir".$jumlahwaktu."=".$jumlahwaktu."+".$addwaktu."<br>";
		$ammount_waktu+=$v_addwaktu;
		$jmlupah+=$v_addwaktu;
		//echo "177 jumupah ahir".$jmlupah."+=".$v_addwaktu."<br>";

		//echo "163 jumhari ".$jumlahhari."<br>";
		//echo "164 jumwaktu ". $jumlahwaktu."<br>";
		//echo "cek hari ".$addhari." waktu ".$addwaktu." shift2 ".$addshift2." shift3 ".$addshift3." decr ".$adddescr."<br>";
		//end add 30 juni 20

		
		$amount[$h] = pembulatanin100($jmlupah);
		$ammount_grand_sal=$amount[$h];
		//echo "138 salary " . $amount[$h] . "<br>";
	} else {		
		if ($kenaikanbaru == "1") {
			
			//pakai gaji lama dan baru
			$date1 = $datepicker;
			$date2 = date("Y-m-t", strtotime($date1));


			$start_date = strtotime($date1);
			$end_date = strtotime($date2);
			$interval = floor(($end_date - $start_date) / (60 * 60 * 24)) + 1;
//echo "datepicker ".$datepicker." kedua ".$datepicker2."<br>";

			 //echo "OLD date1 ".$date1." date2 ".$date2." selisih ".$interval."<br>";
			HitungAttForSalary($r['empid'], $date1, $date2); //yang lama dulu
//echo "tgl1 ".$date1." tgl2 ".$date2."<br>";
			$feeDayold = round($salaryold / $pembagigaji);
			$sal = ceil($salaryold / $pembagigaji) * ($interval - ($countalpha + $countizin + $countOFF));
			 //echo "HItung OLD ".$sal."=(".$salaryold."/".$pembagigaji.") * (".$interval."-(".$countalpha."+".$countizin."+".$countOFF."))<br>";
			$amount[$h] = $sal;
			 //echo "OLD ".$amount[$h]."<br>";


			//pakai tanggal awal
			$cc = explode("-", $datepicker2);
			$date1 = $cc[0] . "-" . $cc[1] . "-01";
			$date2 = $datepicker2;

			$start_date = strtotime($date1);
			$end_date = strtotime($date2);
			$interval = floor(($end_date - $start_date) / (60 * 60 * 24)) + 1;

			
			HitungAttForSalary($r['empid'], $date1, $date2); // yang baru
			$feeDay = round($salarynew / $pembagigaji);
			$sal = ceil($salarynew / $pembagigaji) * ($interval - ($countalpha + $countizin + $countOFF));
			// echo "HItung NEW ".$sal."=(".$salarynew."/".$pembagigaji.") * (".$interval."-(".$countalpha."+".$countizin."+".$countOFF."))<br>";	
			 
			 //tamabahan toto 21 jan 21
			//cek jika datepicker dan datepicker2 jika tahunnya beda maka cek gaji lama dan baru
			$y_dp1=explode("-",$datepicker);
			$y_dp2=explode("-",$datepicker2);
			
			if ($y_dp1[0]!=$y_dp2[0]){				
				$amount[$h] += $sal;
			}else{
				$amount[$h] = $sal;
			}	
			// echo "NEW ".$amount[$h]." gajinya ".$sal."<br>";
			//echo "masuksini<br>";
		} else {
			
			HitungAttForSalary($r['empid'], $datepicker, $datepicker2); // yang baru

			$feeDay = round($salarynew / $pembagigaji);
			$sal = ceil($salarynew / $pembagigaji) * ($jum_hari_kerja - ($countalpha + $countizin + $countOFF));
			//echo "238 hasil " . $sal . "= (" . $salarynew . "/" . $pembagigaji . ") * (" . $jum_hari_kerja . "- (" . $countalpha . "+" . $countizin . "+" . $countOFF . "))<br>";
			//echo "sal " . $sal . "<br>";
			$amount[$h] = $sal;
		}
	}

	// echo "hasil ".$sal;
	if ($v == 1) return $amount[$h];
	else getTxnThnD($amount[$h]);	

	//echo "249 ".$amount[$h]."<br>";
	
	//echo "194 salperjour ".$salary_perhour."<br>";
}

function pembulatanin100($uang)
{
	$ratusan = substr($uang, -2);
	if ($ratusan <= 59) {
		$akhir = $uang - $ratusan;
	} else {
		$akhir = $uang + (100 - $ratusan);
	}
	return $akhir;
}

function Pembulatan100($angka){
	$kelipatan = 100;
	$sisa = $angka % $kelipatan;
	//echo "286 sisa ".$sisa."<br>";
	if ($sisa < 50) {
	 $hasilBulat = $angka - $sisa;
	} else {
	 $kekurangan = $kelipatan - $sisa;
	 //echo "291 kek ".$kekurangan."<br>";
	 $hasilBulat = $angka + $kekurangan;
   }

   //floor($hasilBulat);

   return $hasilBulat;
} 

function HitungAttForSalary($empid, $date1, $date2)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $feeDay;
	global $kenaikanbaru;
	global $salaryold;
	global $countizin;
	global $countalpha;
	global $countOFF;
	global $countsakit;
	global $countcuti;
	global $countmasuklibur;
	global $countln;
	global $jum_hari_kerja;
	global $jumlahAtt;
	global $jum_hari_coff;
		
	// menurut dodi  tgl 8 nov 2019
	// 'untuk hitung ini Gapuok/pembagi * (pembagi)- tidak hadir
	// tidak hadir=alfa dan izin
	//cari jumlah izin
	
	//medanapatkan jumlah hari dalam cuttoff
	$tgl1 = new DateTime($date1);
	$tgl2 = new DateTime($date2);
	$jum_hari_coff = $tgl2->diff($tgl1)->days + 1;

	$jumlahAtt=0;
	$countizin = 0;
	$countsakit = 0;
	$countcuti = 0;
	$countalpha = 0;
	$countmasuklibur = 0;
	$countln = 0;
	$countOFF = 0;
	$countMasuk = 0;
	
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
	between '" . $date1 . "' and '" . $date2 . "' and ((`leaveid` like 'CDT%') and `leaveid`<>'' or `projectid`='1')";

	//echo "314" . $cekstr . "<br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countizin = $dcekg['total'];
	//echo "izin " . $countizin . "<br>";
	
	//cari jumlah sakit
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
	between '" . $date1 . "' and '" . $date2 . "' and `leaveid` like 'S%'";
	//echo "324 ".$cekstr."<br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countsakit = $dcekg['total'];
	//echo "328 jumlah izin ".$countsakit."<br>";
	
	//cari jumlah cuti kecuali CDT
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
	between '" . $date1 . "' and '" . $date2 . "' and (`leaveid` like 'C%' and `leaveid` not like 'CDT%')";
	//echo "333" . $cekstr . "<br><br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countcuti = $dcekg['total'];
	//echo "cuti ".$countcuti."<br>";
	
	//cari jumlah alpa
	//khusus untuk yang alpa cek mulai active date,jika active date > dari date1 maka sisanya alpa
	//untuk alpa jumlah cutoff harus=30  (nilai 30 diambil dari jumlah hari kerja)
	//contoh penggajian bulan maret (21 feb -20 mar) itu 29 hari, dan bayhani active tgl 24 feb
	//maka 21,22,23 dianggap alpha dan karena jumlah tgl 29 maka ditambah 1%

	//tamabahan tgl 31 aug ternyata pake tanggal kontrak juga
	$tglctrk='';
	$barucontract='';
	if ($r['empstsid']=='1,Contract'){		
		//SELECT * FROM tbempappointltra WHERE empid='51000274' AND ((datefr<='2020-07-21' AND datetl>='2020-07-21') OR (datefr<='2020-08-20' AND datetl>='2020-08-20')) ORDER BY datet DESC
		$sql="SELECT * FROM tbempappointltra WHERE empid='$empid' and ((datefr<='".$date1."' and datetl>='".$date1."') or (datefr<='".$date2."' and datetl>='".$date2."')) ";//diambil yg paling ahir  ORDER BY datet DESC
		//echo "396 ".$sql."<br>";
		$rcekg = sql_query($sql);
		$idxcon=0;
		while($dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC)){
			$idxcon++;
			$tglctrk=$dcekg['datefr'];
			$tglctrkbefore=$dcekg['datetl'];
			// echo "363 ".$tglctrkbefore."<br>";
			//jika tgl kontrak lebih besar atau = dari cuttoff awal dan lebih kecil dari cuttoff akhir.
			$adakon=0;
			//echo "banidng tglconbef ".$tglctrkbefore.">=".$date1 ."&& tglbef ".$tglctrkbefore."<=".$date2."<br>";

			if ($tglctrkbefore>=$date1 && $tglctrkbefore<=$date2){
				//echo "367 x ".$tglctrkbefore."<br>";
				$tglctrkbeforex=$dcekg['datetl']; //tgl contrak akhir sebelum kontrak baru
				$adakon=1;				
			}
			
			if($idxcon==1){
				$tanggalakhirkontraksebelumnya=$tglctrkbefore;
			}else{
				
				$mew_tgl1 = strtotime($tanggalakhirkontraksebelumnya); 
				$mew_tgl2 = strtotime($dcekg['datefr']); 
				$mew_jarak = $mew_tgl2 - $mew_tgl1;

				$mew_hari = $mew_jarak / 60 / 60 / 24;
			}

			//tamabhan baru untuk kasus kusnadi 31000239di gajian nov (21okt-20nov)
			if ($tglctrkbefore>=$date1){
				//echo "367 x ".$tglctrkbefore."<br>";
				$tglctrkbeforex=$dcekg['datefr']; //tgl contrak akhir sebelum kontrak baru
				$adakon=1;
				$barucontract='1';
			}

			//echo "383 adakon ".$adakon." barucontract ".$barucontract."<br>";
		}
		
		//echo $tglctrk."<br>";
	}	

	$actv=0;
	$actvdate=$r['hiredate'];
	// echo "440->".$mew_hari."<br/>";
	//bandingkan tgl kontrak sama tgl hire
	//jika tgl hire lebih lama dari tgl kontrak,maka yg dipake kontrak
	if ($r['empstsid']=='1,Contract'){	
		if($mew_hari<="0"){
			$actvdate=$date1;
		}else{
			if($actvdate<$tglctrk){
				// echo "434 =>".$actvdate."=".$tglctrk."--".$adakon."<br/>";
				$actvdate=$tglctrk;	
					
			}
		}
	}
	//end tambahan tgl 31 aug 	
	// echo "347 cek aktivehire ".$actvdate.">".$date1."<br>";
	if ($actvdate>$date1){
		$actv=1;	
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $actvdate . "' and '" . $date2 . "' and (`descr`='Record Not Found')";
	}else{
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $date1 . "' and '" . $date2 . "' and (`descr`='Record Not Found')";	
	}
	//echo "363 cek ".$actv."<br>";

	// echo "411 ".$cekstr."<br>";
	$actv_alpha=0;
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countalpha = $dcekg['total'];
	// echo "453 alpha ".$countalpha."<br>";
	
	if ($actv==1){		
		//get jumlah hari cuttoff
		$selisih = strtotime($date2) -  strtotime($date1);		
		$hari = ($selisih/(60*60*24))+1;	
		//echo "459 hari ".$hari." jumlahharikerja ".$jum_hari_kerja." selisih ".$selisih."<br>";
		if ($hari<$jum_hari_kerja){			
			$jumhari=$jum_hari_kerja-$hari;	
		}elseif($hari>$jum_hari_kerja){			
			$jumhari=$jum_hari_kerja-$hari;
		}else{			
			$jumhari=0;
		}
		
	
		//digunakan jika tgl akhir kontrak sebelumnya diluar cutt off, maka sisa hari jadi alpha.
		//jika didalam cutoff abaikan hari n alphanya
		if($adakon==0){
			//get jumlah hari active date sampai date awal
			$selisih1 = strtotime($actvdate) -  strtotime($date1);
			$hari1 = ($selisih1/(60*60*24)) + $jumhari;				
			//echo "494 hari2 ".$selisih1." jumhari ".$jumhari."<br>";
			
			$c_alpha = $countalpha+$hari1;
			$countalpha=$c_alpha;
			
		}else{
			if ($barucontract=="1"){ 
				$cekstr_pp = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $date1 . "' and '" . $date2 . "' and (`descr`='Record Not Found' or `descr`='Current Holiday')";
		// echo $cekstr_pp;
				
				$rcekg_pp = sql_query($cekstr_pp);
				$dcekg_pp = sql_fetch_array($rcekg_pp, MYSQLI_ASSOC);
				$countalpha_pp = $dcekg_pp['total'];
				// echo "503=>".$countalpha_pp."<br/>";
				
				if($countalpha_pp==0){
					$countalpha=$countalpha_pp;
				}else{
					//202307
					$S_CONTRACT_PERTENGAHAN="SELECT * FROM `tbempappointltra` WHERE empid='".$empid."' AND `datetl` BETWEEN '".$date1."' AND '".$date2."'";
					// echo $S_CONTRACT_PERTENGAHAN."<BR/>";
					$Q_CONTRACT_PERTENGAHAN=sql_query($S_CONTRACT_PERTENGAHAN);
					$CONTRACT_PERTENGAHAN=0;
					WHILE($D_CONTRACT_PERTENGAHAN=sql_fetch_array($Q_CONTRACT_PERTENGAHAN,1)){
						$CONTRACT_PERTENGAHAN++;
						$TANGGAL_HABIS_CONTRACT_PERTENGAHAN=$D_CONTRACT_PERTENGAHAN['datetl'];
					}
					if($CONTRACT_PERTENGAHAN<>0){
						// echo "523=>".$tglctrkbeforex."<br/>";
						// echo "524=>".$TANGGAL_HABIS_CONTRACT_PERTENGAHAN."<br/>";
						
						$selisih1_contract_pertengahan = strtotime($tglctrkbeforex) -  strtotime($TANGGAL_HABIS_CONTRACT_PERTENGAHAN);
						$hari1_contract_pertengahan = ($selisih1_contract_pertengahan/(60*60*24));
						$countalpha=$hari1_contract_pertengahan - 1;
					}else{
						// echo "481 tglb ".$tglctrkbeforex." tgl1 ".$date1."<br>";
						$selisih1 = strtotime($tglctrkbeforex) -  strtotime($date1);
						$hari1 = ($selisih1/(60*60*24));	
						$hari1=($hari1)+ $jumhari;		echo "484 hari1 ".$hari1." jumhari ".$jumhari."<br>";	
						// echo "504 =>".$countalpha."<br/>";
						// echo "505 =>".$hari1."<br/>";
						$c_alpha = $countalpha+$hari1;  //echo "485 alpa ".$countalpha." hari1 ".$hari1."<br>";
						$countalpha=$c_alpha;		
					}
				}				
				//echo "540 =>".$countalpha." jumhari ".$jumhari."<br>";
			}else{
				$selisih1 = strtotime($tglctrkbeforex) -  strtotime($date1);
				$hari1 = ($selisih1/(60*60*24));	
				
				//jika 1 hari itu anggap tidak ada, misal tgl 7 akhir kontrak tgl 8 join baru
				$hari1=($hari1-1)+ $jumhari;
				// echo "493 hari2 ".$hari1." selisih ".$selisih1." jumhari ".$jumhari."<br>";
				$c_alpha = $countalpha+$hari1;
				$countalpha=$c_alpha;
			}
		}
		
	}
	// echo "500 alpha ".$countalpha."<br>";


	//masuk dihari libur
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
	between '" . $date1 . "' and '" . $date2 . "' and (`timein`<>'' or `timeout`<>'') and `day`<>'0'";
	//echo "386 ".$cekstr."<br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countmasuklibur = $dcekg['total'];
	//echo "390 masuk libur ".$countsakit."<br>";
	
	//cari hari libur dan sabtu dan minggu
	if ($actv==1){			
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $actvdate . "' and '" . $date2 . "' and `day`<>'0'";
	}else{
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $date1 . "' and '" . $date2 . "' and `day`<>'0'";
	}
	
	//echo "395 ".$cekstr."<br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countln = $dcekg['total'];
	//echo "399 cek libur ".$cekstr." JUMLAH ".$countln."<br>";
	
	
	//cari jumlah OFF
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
	between '" . $date1 . "' and '" . $date2 . "' and (`shifid`='Off') and (`timein`='' and `timeout`='')";
	//echo "405 ".$cekstr."<br>";
	$rcekg = sql_query($cekstr);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$countOFF = $dcekg['total'];
	
	//echo "409 awal ".$cekstr." hasilnya ".$countOFF."<br>";
	if ($countOFF == 0) {
		//cek apakah dalam sebulan pernah masuk kerja?kalau tidak pernah berarti org tsb resign
		if ($actv==1){	
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
			between '" . $actvdate . "' and '" . $date2 . "' and (`timein`<>'' or `timeout`<>'')";
		}else{
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
			between '" . $date1 . "' and '" . $date2 . "' and (`timein`<>'' or `timeout`<>'')";
		}
		//echo "413 ".$cekstr."<br>";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countMasuk = $dcekg['total'];
		//echo "408 awal ".$cekstr." hasilnya countmasuk ".$countMasuk."<br>";	
	}

	$jumlahAtt = ($countizin + $countalpha + $countsakit + $countcuti + $countMasuk+$countln);

	// echo "590 ".$jumlahAtt ."= (".$countizin ."+". $countalpha ."+". $countsakit ."+". $countcuti ."+". $countMasuk."+".$countln.")<br>";
	$selisihhari=$jum_hari_coff-$jum_hari_kerja;
	//echo "611 ".$selisihhari."=".$jum_hari_coff."-".$jum_hari_kerja."<br>";
	
	if ($jum_hari_coff>$jum_hari_kerja){
		if ($jumlahAtt>$jum_hari_kerja){
//			echo "kode ".$actv."<br>";
			if ($actv!=1){				
				if ($countln!='0'){
//					echo "451 ".$countln."=".$countln."-".$selisihhari."<br>";
					$countln=$countln-$selisihhari;					
				}
			}else{//untuk karyawan baru alpha dikurang
				if ($barucontract=="1"){
				}else{
					if ($countalpha!='0'){						
						$countalpha=$countalpha-$selisihhari;							
					}
				}	
			}
		}
	}

	//echo "546 alpha ".$countalpha."<br>";
	//$countln);
	//echo "432 jumatt ".$jumlahAtt ."= ". $jum_hari_kerja ."- (".$countizin ."+". $countalpha ."+". $countsakit." + ".$countcuti ." +msk ". $countMasuk."+".$countln.")<br>";
	//tambahan toto 27 aug 20
	//untuk kasusu m yusup bagian knitting mulai aktif 18 aug 20,
	//penggajian 21 juli -20 aug, kebetulan 20 agustus hari libur nasional dan jumlah hari kerja 31
	//jadinya hari kerja harus 30 ada pengurangan 1 hari	
	/*$jumlahAtt=$countalpha+$countln+$countOFF+$countMasuk;
	echo "429 ".$jumlahAtt."<br>";
	if ($jumlahAtt>$jum_hari_kerja){
		//ditambahkan hari libur nasional
		$countMasuk=$countMasuk+$countln;
		if ($countalpha>=$countln){
			$countalpha=$countalpha-$countln;
		}
		
	}*/
	

}
//4. Overtime tarid
function overtimetarif($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $tarifot1;
	global $tarifot2;



	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;
	GetSalaryByDate($r['empid'], $r['empcatid'], $datepicker2);

	if ($tarifot1 == '') {
		$tarifot1 = round(($salarynew / 173) * $r2["perc" . $i]);
	} elseif ($tarifot2 == '') {
		$tarifot2 = round(($salarynew / 173) * $r2["perc" . $i]);
	}
}

//5. Allowance Shift
function allwshift1($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $countshift1;
	global $shift1allw;



	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$countshift1 = 0;
	$shift1allw = 0;
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$grp = $r['tunjangankendaraan']; //tunjangan shift,hehehe memanfaatkan field yg ada
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$shift1allw = floatval(($r3["fixamount1"]));
		$arrshift1 = explode(",", trim($r3['shift1']));


		$idxj = 0;
		$swhere = '(';

		if ($arrshift1[0] != '') {
			for ($jj = 0; $jj <= count($arrshift1) - 1; $jj++) {
				if ($idxj > 0) {
					$swhere .= " or ";
				}
				$swhere .= "`shiftid`='" . $arrshift1[$jj] . "'";
				$idxj++;
			}
		}
		$swhere .= ")";

		
		if ($r['empcatid'] != '3,Harian Lepas') {		
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' or `timeout`<>'')";// and `leaveid`=''";
		}else{
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' && `timeout`<>'')";// and `leaveid`=''";
		}
		if ($swhere <> "()") {
			$cekstr .= " AND   " . $swhere . ";// order by `datem` asc";
			
			$cekstr .= " AND   (`day`='0')";//tambahan 8 feb 2020, di atyendance jika libur tapi masuk, pasti ada nama shiftnya tapi secara tampilan NW
			$rcekg = sql_query($cekstr);
			$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$countshift1 = $dcekg['total'];
			$amount[$h] = $countshift1 * $shift1allw;
		} else {
			$countshift1 = 0;
			$amount[$h] = 0;
		}


		// echo "193 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		getTxnThnD($amount[$h]);
	}
}

//-6. Allowance Shift
function allwshift2($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $countshift2;
	global $shift2allw;
	global $addshift2;

	
	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$countshift2 = 0;
	$shift2allw = 0;
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {		
		$grp = $r['tunjangankendaraan']; //tunjangan shift,hehehe memanfaatkan field yg ada
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";

		//echo "FGC 216 " . $query . "<br>";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$shift2allw = floatval(($r3["fixamount2"]));
		$arrshift2 = explode(",", trim($r3['shift2']));


		$idxj = 0;
		$swhere = '(';

		if ($arrshift2[0] != '') {
			for ($jj = 0; $jj <= count($arrshift2) - 1; $jj++) {
				if ($idxj > 0) {
					$swhere .= " or ";
				}
				$swhere .= "`shiftid`='" . $arrshift2[$jj] . "'";
				$idxj++;
			}
		}
		$swhere .= ")";

		if ($r['empcatid'] != '3,Harian Lepas') {
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' or `timeout`<>'')";// and `leaveid`=''";
		}else{
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' && `timeout`<>'')";// and `leaveid`=''";
		}
		if ($swhere <> "()") {		
			$cekstr .= " AND   " . $swhere;
			$cekstr .= " AND   (`day`='0')";//tambahan 8 feb 2020, di atyendance jika libur tapi masuk, pasti ada nama shiftnya tapi secara tampilan NW
			//echo "FGC 717 " . $cekstr . "<br>";
			$rcekg = sql_query($cekstr);
			$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$countshift2 = $dcekg['total'] + $addshift2;	
			$amount[$h] = $countshift2 * $shift2allw;
		} else {
			$countshift2 = 0;
			$amount[$h] = 0;
		}


		 //echo "193 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		getTxnThnD($amount[$h]);
	}
}

//-7. Allowance Shift
function allwshift3($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $countshift3;
	global $shift3allw;	
	global $addshift3;


	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$countshift3 = 0;
	$shift3allw = 0;
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {		
		$grp = $r['tunjangankendaraan']; //tunjangan shift,hehehe memanfaatkan field yg ada
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$shift3allw = floatval(($r3["fixamount3"]));
		$arrshift3 = explode(",", trim($r3['shift3']));


		$idxj = 0;
		$swhere = '(';

		if ($arrshift3[0] != '') {
			for ($jj = 0; $jj <= count($arrshift3) - 1; $jj++) {
				if ($idxj > 0) {
					$swhere .= " or ";
				}
				$swhere .= "`shiftid`='" . $arrshift3[$jj] . "'";
				$idxj++;
			}
		}
		$swhere .= ")";

		if ($r['empcatid'] != '3,Harian Lepas') {
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' or `timeout`<>'')";// and `leaveid`=''";
		}else{
			$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
			between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' && `timeout`<>'')";// and `leaveid`=''";
		}
		if ($swhere <> "()") {		
			$cekstr .= " AND   " . $swhere;
			$cekstr .= " AND   (`day`='0')";//tambahan 8 feb 2020, di atyendance jika libur tapi masuk, pasti ada nama shiftnya tapi secara tampilan NW
			//echo "801 cek ".$cekstr."<br>";
			$rcekg = sql_query($cekstr);
			$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$countshift3 = $dcekg['total']+$addshift3;;
			$amount[$h] = $countshift3 * $shift3allw;
		} else {
			$countshift3 = 0;
			$amount[$h] = 0;
		}


		// echo "193 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		getTxnThnD($amount[$h]);
	}
}

//8. Allowance Attendance
function allwattendance($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $counthadir;
	global $countln;
	global $countizin;
	global $countcuti;
	global $countsakit;
	global $countalpha;
	global $countmasuklibur;
	global $jum_hari_kerja;
	



	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$counthadir = 0;
	/*$countln = 0;
	$countizin = 0;
	$countcuti = 0;
	$countsakit = 0;
	$countalpha = 0;
	$countmasuklibur = 0;*/
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$grp = $r['attdid'];
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpayattendance` WHERE `transgrp`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$fixammount = floatval(($r3["fixamount"]));

		//masuk dihari libur
		/*$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and (`timein`<>'' or `timeout`<>'') and `day`<>'0'";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countmasuklibur = $dcekg['total'];

		//cari jumlah sakit
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and `leaveid` like 'S%'";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countsakit = $dcekg['total'];
		// echo "346 cek sakit ".$cekstr." JUMLAH ".$countsakit."<br>";
		//cari jumlah cuti kecuali CDT
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and (`leaveid` like 'C%' and `leaveid` not like 'CDT%')";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countcuti = $dcekg['total'];
		// echo "353 cek Cuti ".$cekstr." JUMLAH ".$countcuti."<br>";

		//cari jumlah izin
		// $cekstr="select count(*) as total from rpt_dailytsa_fix_payroll where empid='".$r['empid']."' and `datem` 
		// between '".$datepicker."' and '".$datepicker2."' and (`leaveid` not like 'C%' and `leaveid` not like 'CDT%' and `leaveid` not like 'S%') and `leaveid`<>''";		
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and (`leaveid` like 'CDT%') and `leaveid`<>''";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countizin = $dcekg['total'];
		// echo "361 cek izin ".$cekstr." JUMLAH ".$countizin."<br>";

		//cari hari libur dan sabtu dan minggu
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and `day`<>'0'";

		// echo "381 ".$cekstr."<br>";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countln = $dcekg['total'];
		// echo "367 cek libur ".$cekstr." JUMLAH ".$countln."<br>";


		//cari hari libur
		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $r['empid'] . "' and `datem` 
		between '" . $datepicker . "' and '" . $datepicker2 . "' and `descr`='Record Not Found'";
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$countalpha = $dcekg['total'];
		// echo "377 cek alpha ".$cekstr." JUMLAH ".$countalpha."<br>";		


		// $cekstr="select count(*) as total from rpt_dailytsa_fix_payroll where empid='".$r['empid']."' and `datem` 
		// between '".$datepicker."' and '".$datepicker2."' and (`timein`<>'' or `timeout`<>'') and `leaveid`=''";
		// $rcekg=sql_query($cekstr);	
		// $dcekg=sql_fetch_array($rcekg, MYSQLI_ASSOC);		
		// $counthadir=$dcekg['total'];			*/		
		//$counthadir = $pembagigaji - ($countizin + $countalpha + $countsakit + $countcuti + $countln);  tadinya ini ya dirubah tgl 15 juni 20
		$counthadir = $jum_hari_kerja - ($countizin + $countalpha + $countsakit + $countcuti + $countln);
		//echo "863 jumlah hadir ".$counthadir ."= jumhari ". $jum_hari_kerja ."- (izin ".$countizin ."+ alpha ". $countalpha ." sakit + ".$countsakit ." + cuti ".$countcuti ." + ln ". $countln.")<br>";
		if ($counthadir<0){
			$counthadir=0;
		}
		//echo "782 cek jml hari ".$jum_hari_kerja ."- ( izin ".$countizin ."+ alpha ".$countalpha ."+ sakit ". $countsakit ."+ cuti ". $countcuti ."+ LN ". $countln."<br>";
		// echo "361 hadir ".$cekstr." HASIL ".$counthadir."<br>";
		
		
		if ($countizin == '0' and $countcuti == '0' and $countsakit == '0' and $countalpha == '0') {
			$amount[$h] = $fixammount;
		}
		
		
		

		// echo "380 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		getTxnThnD($amount[$h]);
	}
}

//9. Allowance Produksi
function allwproduksi($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;




	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$counthadir = 0;
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$grp = $r['grptblid'];  //prodksi
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpaycomalwa` WHERE `comid`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$fixammount = floatval(($r3["ammount"]));



		$amount[$h] = $fixammount;


		// echo "193 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		getTxnThnD($amount[$h]);
	}
}


//10. Deduction Union
function dedunion($v = 0)
{
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $countWork;
	global $totalmasuk;
	global $basicsalary;
	global $normal;
	global $cut1;
	global $cut2;
	global $gajibagi;
	global $totalHK;
	global $hasil;
	global $salarynew;
	global $grade;
	global $pembagigaji;
	global $hiredate;
	global $mk_inmonth;
	global $mk_inyear;




	$desc[$h] = $r2['desc' . $i];
	$statement[$h] = $r2['stmnt' . $i];
	$amount[$h] = 0;
	$counthadir = 0;
	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$grp = $r['unionid'];
		$amount[$h] = 0;

		$query = "SELECT * FROM `tbpayspsi` WHERE `iuran`='$grp' AND `datefr` <='$datepicker' AND
                      `datetl` >='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$fixammount = floatval(($r3["amount"]));

		//baca maskerja
		// masakerja($hiredate);

		//jika masa kerja > 3 bulan maka dipotong		
		// if ($mk_inmonth>3){
		$amount[$h] = $fixammount;
		// }


		// echo "193 FGC ".$query." hasil ".$amount[$h]."<br><br>";
		//getTxnThnD($amount[$h]);
	}
}
function proporsional($tgl1, $tgl2, $totalhk)
{
	global $gajibagi;
	global $hasil;


	// echo "89 ".$tgl1.",".$tgl2.",".$totalhk."<br>";
	$tglawal = substr($tgl2, 0, 7) . "-01";
	$lastday = date('t', strtotime($tglawal));
	$tglakhir = substr($tgl2, 0, 7) . "-" . $lastday;

	$hasil[1] = 0;
	$hasil[2] = 0;
	$hasil[3] = 0;
	// echo "<br>12 cek proporsional tgl awal ".$tglawal ."<= hire/resign". $tgl1 ."&& tglahir ". $tglakhir .">= hire/resign ". $tgl1."<br>";
	if ($tglawal <= $tgl1 && $tglakhir >= $tgl1) {
		if ($tgl1 == $tgl2) {
			$sisabulan = $totalhk;
			$jumlahkerja = $totalhk;
		} else {
			$normal = 0;
			$st = strtotime($tgl1);
			$nd = strtotime($tgl2);

			for ($n = $st; $n <= $nd; $n += 86400) {
				// echo date('d-M-Y',$n)."<br>";
				$day = strtolower(date("D", $n));
				$normal++;
				// if($day != "sun" && $day != "sat") $normal++;
			}

			$sisabulan = $totalhk - $gajibagi;
			// echo "27 ".$sisabulan."=".$totalhk."-".$gajibagi."<br>";

			$jumlahkerja = $normal - $sisabulan;
			// echo "32 ".$jumlahkerja."=".$normal."-".$sisabulan."<br>";
		}

		$hasil[1] = $sisabulan;
		$hasil[2] = $jumlahkerja;
		$hasil[3] = 1;
	}
	return $hasil;
}


//5. Other Transaction
function other()
{
	global $h;
	global $r;
	global $r2;
	global $leveltrk;
	global $desc;
	global $amount;
	global $i;
	global $FROM_date;
	global $FROM_month;
	global $FROM_years;
	global $to_date;
	global $to_month;
	global $to_years;
	global $datepicker;
	global $datepicker2;
	global $inctx;
	global $periode;
	global $inctxth;
	global $dectx;
	global $decun;
	global $keico_username;
	global $start1_daily;
	global $salary;
	global $valother;
	global $flagh;
	global $desc;
	global $leveltrk;
	global $b;
	global $rot;
	global $descP;
	global $tblhist;
	global $fieldhist;
	global $incth;
	global $now;
	global $category;
	global $bolperiode;
	global $start1_daily;
	global $upah_pokok;
	global $tunjangan_tetap;
	global $thtIuran;

	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;

	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$amount[$h] = 0;
		//baca juga ke tabel other transaksi
		$bolperiode = 0;
		$query = "SELECT * FROM `tbpayothertranska` WHERE `empid`='" . $r['empid'] . "' and
			        (`dateprocess` BETWEEN '$datepicker' AND '$datepicker2') order by `dateprocess` asc";
		// echo "560 ".$query."<br>";
		$mysql3 = sql_query($query);
		while ($r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC)) {
			for ($j = 1; $j <= 50; $j++) {
				if (($r3['desc' . $j]) <> '') {
					if (strtolower($r3['desc' . $j]) == strtolower($desc[$h])) {
						$amount[$h] += floatval(decrypt($r3['amount' . $j]));
						// echo "masuk ".$r3['desc' . $j]." hasilnya ".floatval(decrypt($r3['amount' . $j]))."<br>";
					}
				}
			} //end for
		} // $r3=sql_fetch_array($mysql3,MYSQLI_ASSOC)

	}
	// echo "291 FGC ".$query." hasil ".$amount[$h]."<br><br>";
	getTxnThnD($amount[$h]);
} //end function

//6 BPJS JHT 2 % dan 1 persen
function bpjs_jht()
{
	global $h;
	global $leveltrk;
	global $desc;
	global $amount;
	global $i;
	global $FROM_date;
	global $r2;
	global $to_month;
	global $to_years;
	global $datepicker;
	global $datepicker2;
	global $to_date;
	global $r;
	global $inctx;
	global $incth;
	global $salary;
	global $dectx;
	global $decun;
	global $salarys;
	global $fieldhist;
	global $periode;
	global $idjamsostek;
	global $tblhist;
	global $FROM_month;
	global $inctxth;
	global $category;
	global $FROM_years;
	global $maritalcid;
	global $basicsalary;

	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;

	if (floatval($r2["amount" . $i]) > 0)
		$amount[$h] = floatval(decrypt($r2["amount" . $i]));
	else {
		$prc = floatval($r2['perc' . $i]);
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2'";
		// echo "as ".$query."<br>";		
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
		if ($r3) {
			$base = $r3['jsostekbase'];

			// echo "549 ".$desc[$h]."===>".$base."<br>";
			if (strtolower($base) == "based salary") {
				$amount[$h] = (($basicsalary * $prc) / 100);
				//untuk pensiun
				//$prc=1;
				// $basicsalary=$basicsalary > $r3["pension"]? $r3["pension"]: $basicsalary;
				$amount[$h] = (($basicsalary * $prc) / 100);

				// echo "326 hasil ".$amount[$h]."+=((".$basicsalary ."*". $prc.") / 100)<br><br>";
				//---------------------------
			} elseif (strtolower($base) == "based + allowance") {
				if ($datepicker <= $r["resigndate"] && $datepicker2 >= $r["resigndate"]) {
					$amount[$h] = 0;
				} else {
					list($j, $p) = explode(".", $prc);
					if ($j <> 0) {
						$amount[$h] = round((getAllowance() * $j) / 100);	//jht	
					}

					//untuk tambahan pensiun 1 %
					//$prc=1;
					$based = getAllowance();
					// $based=$based > $r3["pension"]? $r3["pension"]: $based;
					if ($p <> 0) {
						$amount[$h] += round(($based * $p) / 100);
					}
				}

				//---------------------------------------------
			} elseif (strtolower($base) == "reg min payment umr") {
				$amount[$h] = ((floatval($r3['regminpay2']) * $prc) / 100);
				//tambahan pensiun
				$prc = 1;
				$based = floatval($r3['regminpay2']);
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-------------------------------------------
			} elseif (strtolower($base) == "grade/level") {
				$query = "SELECT * FROM `tbpaygradea` WHERE `gradeid`='" . $r['empgrade'] . "'";
				$exec = sql_query($query);
				$r2 = sql_fetch_array($exec, MYSQLI_ASSOC);

				$amount[$h] = ((floatval(decrypt($r2['gradea'])) * $prc) / 100);

				//tamabahn pensiun
				$prc = 1;
				$based = floatval(decrypt($r2['gradea']));
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-----------------------------------
			}
		}

		getTxnThnD($amount[$h]);
	}
}

function bpjs_p_limit()
{
	global $h;
	global $leveltrk;
	global $desc;
	global $amount;
	global $i;
	global $FROM_date;
	global $r2;
	global $to_month;
	global $to_years;
	global $datepicker;
	global $datepicker2;
	global $to_date;
	global $r;
	global $inctx;
	global $incth;
	global $salary;
	global $dectx;
	global $decun;
	global $salarys;
	global $fieldhist;
	global $periode;
	global $idjamsostek;
	global $tblhist;
	global $FROM_month;
	global $inctxth;
	global $category;
	global $FROM_years;
	global $maritalcid;
	global $basicsalary;

	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;

	if (floatval($r2["amount" . $i]) > 0)
		$amount[$h] = floatval(decrypt($r2["amount" . $i]));
	elseif ((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) {
		$prc = floatval($r2['perc' . $i]);
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2'";

		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
		if ($r3) {
			$base = $r3['jsostekbase'];
			if (strtolower($base) == "based salary") {
				$amount[$h] = (($basicsalary * $prc) / 100);
				//untuk pensiun
				//$prc=1;
				// echo "403 awal  ".$basicsalary."<br>";
				$basicsalarys = $basicsalary > $r3["pension"] ? $r3["pension"] : $basicsalary;

				// echo "405 banding ".$basicsalary .">". $r3["pension"]."<br>";
				$amount[$h] = (($basicsalarys * $prc) / 100);

				// echo "406 hasil ".$amount[$h]."+=((".$basicsalarys ."*". $prc.") / 100)<br><br>";
				//---------------------------
			} elseif (strtolower($base) == "based + allowance") {
				if ($datepicker <= $r["resigndate"] && $datepicker2 >= $r["resigndate"]) {
					$amount[$h] = 0;
				} else {
					list($j, $p) = explode(".", $prc);
					if ($j <> 0) {
						$amount[$h] = round((getAllowance() * $j) / 100);	//jht	
					}

					//untuk tambahan pensiun 1 %
					//$prc=1;
					$based = getAllowance();
					// $based=$based > $r3["pension"]? $r3["pension"]: $based;
					if ($p <> 0) {
						$amount[$h] += round(($based * $p) / 100);
					}
				}

				//---------------------------------------------
			} elseif (strtolower($base) == "reg min payment umr") {
				$amount[$h] = ((floatval($r3['regminpay2']) * $prc) / 100);
				//tambahan pensiun
				$prc = 1;
				$based = floatval($r3['regminpay2']);
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-------------------------------------------
			} elseif (strtolower($base) == "grade/level") {
				$query = "SELECT * FROM `tbpaygradea` WHERE `gradeid`='" . $r['empgrade'] . "'";
				$exec = sql_query($query);
				$r2 = sql_fetch_array($exec, MYSQLI_ASSOC);

				$amount[$h] = ((floatval(decrypt($r2['gradea'])) * $prc) / 100);

				//tamabahn pensiun
				$prc = 1;
				$based = floatval(decrypt($r2['gradea']));
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-----------------------------------
			}
		}

		getTxnThnD($amount[$h]);
	}
}

function bpjs_k_limit()
{
	global $h;
	global $leveltrk;
	global $desc;
	global $amount;
	global $i;
	global $FROM_date;
	global $r2;
	global $to_month;
	global $to_years;
	global $datepicker;
	global $datepicker2;
	global $to_date;
	global $r;
	global $inctx;
	global $incth;
	global $salary;
	global $dectx;
	global $decun;
	global $salarys;
	global $fieldhist;
	global $periode;
	global $idjamsostek;
	global $tblhist;
	global $FROM_month;
	global $inctxth;
	global $category;
	global $FROM_years;
	global $maritalcid;
	global $basicsalary;
	global $multibpjs_tk;
	global $multibpjs_kes;
	global $hitungdetailbpjs;
	

	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;
	
	$carikes = strpos(STRTOLOWER($desc[$h]), "kes");
	$caritk = strpos(STRTOLOWER($desc[$h]), "tk");

//echo "1346 descr ".$desc[$h]."<br>";
	//cari apakah empid ini bpjsnya dikali 2 atau 3 dll
	$multibpjs_tk = 0;
	$multibpjs_kes=0;
	$query = "SELECT * FROM `tbpaybpjstranska` WHERE `empid`='" . $r['empid'] . "' and	(`dateprocess` BETWEEN '$datepicker' AND '$datepicker2') order by `dateprocess` asc";	
	$rcek = sql_query($query);
	while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
		$multibpjs_tk = $dcek['multiple_tk'];
		$multibpjs_kes = $dcek['multiple_kes'];
	}

	//echo "1335 desc ".$desc[$h] ." tk ".$multibpjs_tk." Kes ".$multibpjs_kes."<br>";
	$hitungdetailbpjs=0; //apakah pakai yang detail tbempgradebpjs_detail, kalau iya berarti flagnya =1
	if (floatval($r2["amount" . $i]) > 0) {
		$amount[$h] = floatval(decrypt($r2["amount" . $i]));
	} else {
		if (($carikes != 0 and $r['bpjs'] != '') || ($caritk != 0 and $r['jamsostek'] != '')) {			
			$prc = floatval($r2['perc' . $i]);
//echo "1365 prc ".$prc."<br>";
			if ($r2['desc' . $i]=="BPJS TK [3%]" || $r2['desc' . $i]=="BPJS KES [1%]"){
				GetDetail_tbempgradebpjs_detail($r['empid'],$desc[$h]);
			}else{
				$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
						`datetl`>='$datepicker2'";

				$mysql3 = sql_query($query);
				$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
				if ($r3) {
					$basicsalarys = $basicsalary > $r3["jsostekjpk"] ? $r3["jsostekjpk"] : $basicsalary;
					$amount[$h] = round(($basicsalarys * $prc) / 100);
				}				
			}
			
			
			
			if ($caritk != 0 and $r['jamsostek'] != ''){
				if ($multibpjs_tk!=0){
					if ((substr($r2['parr'], $i, 1))!="T"){
						$hasilbpjs = $multibpjs_tk * $amount[$h];
						$amount[$h] = $hasilbpjs;	
					}else{
						//hitung biasa
						if ($hitungdetailbpjs==0){
							$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
							`datetl`>='$datepicker2'";

							$mysql3 = sql_query($query);
							$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
							if ($r3) {
								$basicsalarys = $basicsalary > $r3["jsostekjpk"] ? $r3["jsostekjpk"] : $basicsalary;
								$hasilbpjs = round(($basicsalarys * $prc) / 100);
							}			
							$amount[$h] = $hasilbpjs;	
						}
					}					
					//echo "1449 desc ".$desc[$h] ." hasil  ".$hasilbpjs ."= ". $multibpjs_tk ."*". $amount[$h]."<br><br>";
				}else{
					//hitung biasa
					if ($hitungdetailbpjs==0){
						$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
						`datetl`>='$datepicker2'";

						$mysql3 = sql_query($query);
						$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
						if ($r3) {
							$basicsalarys = $basicsalary > $r3["jsostekjpk"] ? $r3["jsostekjpk"] : $basicsalary;
							$hasilbpjs = round(($basicsalarys * $prc) / 100);
						}	
						$amount[$h] = $hasilbpjs;			
					}
				}
				
			}
			
			if ($carikes != 0 and $r['jamsostek'] != ''){
				if ($multibpjs_kes!=0){
					if ((substr($r2['parr'], $i, 1))!="T"){
						$hasilbpjs = $multibpjs_kes * $amount[$h];
						$amount[$h] = $hasilbpjs;	
					}else{
						//hitung biasa
						if ($hitungdetailbpjs==0){
							$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
							`datetl`>='$datepicker2'";

							$mysql3 = sql_query($query);
							$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
							if ($r3) {
								$basicsalarys = $basicsalary > $r3["jsostekjpk"] ? $r3["jsostekjpk"] : $basicsalary;
								$hasilbpjs = round(($basicsalarys * $prc) / 100);
							}	
							$amount[$h] = $hasilbpjs;		
						}
					}
					//echo "1456 desc ".$desc[$h] ." hasil  ".$hasilbpjs ."= ". $multibpjs_kes ."*". $amount[$h]."<br><br>";
				}else{
					//hitung biasa
					if ($hitungdetailbpjs==0){
						$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker' AND
						`datetl`>='$datepicker2'";

						$mysql3 = sql_query($query);
						$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
						if ($r3) {
							$basicsalarys = $basicsalary > $r3["jsostekjpk"] ? $r3["jsostekjpk"] : $basicsalary;
							$hasilbpjs = round(($basicsalarys * $prc) / 100);
						}	
						$amount[$h] = $hasilbpjs;	
					}
				}					
			}				
					
			//echo "1460 hasil ".$amount[$h]."<br>";
			getTxnThnD($amount[$h]);
		}
	}
}

function GetDetail_tbempgradebpjs_detail($empid_cek,$desc_par){
	global $datepicker;
	global $datepicker2;
	global $prc_jht;
	global $prc_jp;
	global $prc_kes;
	global $amount;
	global $h;
	global $hitungdetailbpjs;

	$adadatainrange=0;
	$prc_jht=0;
	$prc_jp=0;
	$prc_kes=0;
	$jht_detail=0;
	$jht_detail_multiplier=0;
	$jp_detail=0;
	$jp_detail_multiplier=0;
	$kes_detail=0;
	$kes_detail_multiplier=0;
	$amount[$h] = 0;

	$hasil_tk=0;
	$hasil_kes=0;
	//$sql="select * from `tbempgradebpjs_detail` where empid='".$empid_cek."' and monthyear between '".$datepicker."' and '".$datepicker2."'";	
	$sql="select * from `tbempgradebpjs_detail` where empid='".$empid_cek."' order by monthyear asc";	
	//echo $sql."<br>";
	$sqlr = sql_query($sql);
	while($read_f = sql_fetch_array($sqlr, MYSQLI_ASSOC)){
		//echo " pengecekkan ".$read_f['monthyear']."<=".$datepicker ."&& ".$read_f['monthyear']."<=".$datepicker2."<br>";
		if ($read_f['monthyear']<=$datepicker || $read_f['monthyear']<=$datepicker2){
			//echo "masuk<br>";
			$adadatainrange=1;
			$prc_jht=$read_f['bpjstk_jht'];
			$jht_detail_multiplier=$read_f['mul_bpjstk_jht'];

			$prc_jp=$read_f['bpjstk_jp'];
			$jp_detail_multiplier=$read_f['mul_bpjstk_jp'];

			$prc_kes=$read_f['bpjs_kes'];
			$kes_detail_multiplier=$read_f['mul_bpjs_kes'];
		}
	}
/*echo "hasilnya ".$adadatainrange."<br>";
echo "detail jht ".$prc_jht." mul jht ".$jht_detail_multiplier."<br>";
echo " jp ".$prc_jp." mul jp ".$jp_detail_multiplier."<br>";
echo " kes ".$prc_kes." mul kes ".$kes_detail_multiplier."<br>";*/
/*
	if($adadatainrange==0){		
		//cek ke database semuanya dan filter
		$sql="select * from `tbempgradebpjs_detail` where empid='".$empid_cek."' order by  monthyear desc";		
		echo "pengecekkan ".$sql."<br>";
		$sqlr = sql_query($sql);
		while($read_f = sql_fetch_array($sqlr, MYSQLI_ASSOC)){
			$adadatainrange=1;
			echo "cek detail ".$read_f['monthyear']."<=".$datepicker2."<br>";
			if ($read_f['monthyear']<=$datepicker2){
				echo "masusik<br>";
				$prc_jht=$read_f['bpjstk_jht'];
				$jht_detail_multiplier=$read_f['mul_bpjstk_jht'];

				$prc_jp=$read_f['bpjstk_jp'];
				$jp_detail_multiplier=$read_f['mul_bpjstk_jp'];

				$prc_kes=$read_f['bpjs_kes'];
				$kes_detail_multiplier=$read_f['mul_bpjs_kes'];
				break;
			}			
		}	
	}
*/
	$carikes = strpos(STRTOLOWER($desc_par), "kes");
	$caritk = strpos(STRTOLOWER($desc_par), "tk");
	if ($caritk>0){				
		$hasil_tk=(($prc_jht/100) * Get_Grade_BPJS($jht_detail_multiplier)) + (($prc_jp/100) * (Get_Grade_BPJS($jp_detail_multiplier)));		
		$amount[$h]=round($hasil_tk);
		$hasil_kes=0;
		$hitungdetailbpjs=1;
		//echo "maka hasilnya adalah h ".$h."==>".$amount[$h]."<br>";
	}else if($carikes>0) {
		$hasil_tk=0;		
		$hasil_kes=(($prc_kes/100) * Get_Grade_BPJS($kes_detail_multiplier));	
		//echo "hitung KES ".$hasil_kes."=((".$prc_kes."/100) * ".Get_Grade_BPJS($kes_detail_multiplier).")<br>";	
		$amount[$h]=round($hasil_kes);	
		$hitungdetailbpjs=1;	
		//echo "maka hasilnya adalah h ".$h."==>".$amount[$h]."<br>";
	}
}

function Get_Grade_BPJS($idx){
	$multiplier_bpjs=0;
	//cek groupid
	$cekdata="select * from `tbempgradebpjs` where gradeid='".$idx."'";	
	$cekdata_r = sql_query($cekdata);
	$hasil_cek = sql_fetch_array($cekdata_r, MYSQLI_ASSOC);
	$multiplier_bpjs=$hasil_cek['ammount'];

	return $multiplier_bpjs;
}
//7. Overtime
function overtime()
{
	global $datepicker;
	global $datepicker2;
	global $r;
	global $amountot;
	global $i;
	global $leveltrk;
	global $arrSite;
	global $FROM_date;
	global $hourin;
	global $h;
	global $FROM_years;
	global $to_years;
	global $r2;
	global $m;
	global $processtax;
	global $rentangwkt;
	global $fieldhist;
	global $start1_daily;
	global $FROM_month;
	global $countWork;
	global $arrOTL;
	global $gttlot;
	global $desc;
	global $amount;
	global $to_date;
	global $EmpTax;
	global $n;
	global $category;
	global $counthour;
	global $tblhist;
	global $salary;
	global $slyemp;
	global $process;
	global $arrPro;
	global $to_month;
	global $username;
	global $fixamount;
	global $bsdamount;
	global $periode;
	global $hourout;
	global $upah_pokok;
	global $tunjangan_tetap;
	global $ot_reg;
	global $ot_hol;

	$amountot = 0;
	$counthour = 0;
	$gttlot = 0;
	$processtax = 0;
	$flagh = $h;
	$amount[$h] = 0;
	$ot_reg = 0;
	$ot_hol = 0;
	$desc[$h] = $r2['desc' . $i];

	if (strtolower($r['ovrautoid']) != "1,no") {
		$query = "SELECT `datem`, `projectid`, `overtime`, `timein`, `timeout`, `work_day` FROM `tbamonthlytsa` WHERE
                    `empid`='" . $r["empid"] . "' AND (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `username`='$username' order by `datem`";


		$stmn = sql_query($query);
		while ($exr = sql_fetch_array($stmn, MYSQLI_ASSOC)) {
			$processtax = 1;
			$dt = $exr['datem'];
			$prj = $exr['projectid'];
			$ot = $exr['overtime'];
			$tin = $exr['timein'];
			$tout = $exr['timeout'];
			$wh = intval($exr['work_day']);
			$empid = $r['empid'];

			$ot_ex = explode(":", $ot);
			$Hour = $ot_ex[0];
			$Minute = round(($ot_ex[1] / 60) * 100, 2);
			$ot = $Hour . "." . $Minute;

			if ($ot > 0) {
				if (strtolower($r['ovrautoid']) == "2,spl") {
					$fnd = intval(@array_search($empid, $arrOTL[$dt]));

					//jika di hari libur masuk maka hitung saja
					//BY Toto 19 Jan 2016
					if ($fnd > 0 || $wh != '0') {
						$cekOTL = 1;
					} else {
						$cekOTL = 0;
					}
				} else if (strtolower($r['ovrautoid']) == "3,auto")
					$cekOTL = 1;
				else
					$cekOTL = 0;

				if ($cekOTL == 1) {

					if ($wh == '0') {
						$ot_reg += $ot;
					} elseif ($wh != '0') {
						$ot_hol += $ot;
					}
					$site = 0;

					OTView($prj, $ot, $dt, $wh, $empid, $site);
					$amount[$h] = (floatval($gttlot) + $amount[$h]);
					// echo "Summary =>".$amount[$h]."<br/>";
				} // $cekOTL == 1
			} // $ot > 0
		} // while($exr=sql_fetch_array($stmn,MYSQLI_ASSOC))

		if ($periode == 2) {
			$processtax = 1;

			$mktime = mktime(0, 0, 0, $FROM_month - 1, $start1_daily, $FROM_years);
			$datefr = date("Y-m-d", $mktime);

			//cek data overtime yang sebelumnya
			$str = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r["empid"] . "' AND `datefr`='$datefr'";
			$mys = sql_query($str);
			$ff = sql_fetch_array($mys, MYSQLI_ASSOC);
			for ($j = 1; $j <= 35; $j++) {
				if (strtolower($desc[$h]) == strtolower($ff['desc' . $j]))
					$summary = pembulatan(round(decrypt($ff['amount' . $j]) + $amount[$h]));
			} // for ($j = 1; $j <= 35; $j++)
		} // $periode == 2
	}

	$summary = ($summary == "" ? $amount[$h] : $summary);

	getTxnThnD($summary);
}

function OTCalculation($prj, $OT, $DT, $ID, $MAXOT, $SITE, $WORK_DAY)
{
	global $r;
	global $row;
	global $gttlot;
	global $countWork;
	global $datepicker2;
	global $slyemp;
	global $tblhist;
	global $fieldhist;
	global $salarys;
	global $r3;
	global $TMA;
	global $rentangwkt;
	global $datepicker;
	global $upah_pokok;
	global $tunjangan_tetap;
	global $arrotreg;
	global $arrothol;

	$counthour = 0;
	$rentangwkt = 0;
	$Group_Makan = $r['lunchid'];

	if ($OT != "" || $OT != "0") {
		if (strtolower($r['ovrautoid']) == "2,spl") {
			$query = "SELECT * FROM `tbaovertimea` WHERE `startdate`='$DT' AND `empid`='$ID'";
			$mysql5 = sql_query($query);
			$r5 = sql_fetch_array($mysql5, MYSQLI_ASSOC);
			if ($r5) {
				if (strtolower($r5["cutbreak"]) == "c") $cut = 1;
				else $cut = 0;

				$jam1 = substr($r5['hour_in'], 0, 2);
				$men1 = substr($r5['hour_in'], 3, 2);
				$jam2 = substr($r5['hour_out'], 0, 2);
				$men2 = substr($r5['hour_out'], 3, 2);

				if ($r5['hour_in'] <  $r5['hour_out']) {
					$minutes = $men2 - $men1;
					$minhour = 0;

					if ($minutes < 0) {
						$minutes = 0;
						$minhour = 1;
					}

					$hours = $jam2 - $jam1 - $minhour - $cut;

					$minutes = (strlen($minutes) == 1) ? "0" . $minutes : $minutes;
					$hours = (strlen($hours) == 1) ? "0" . $hours : $hours;

					$times = mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
				} else {
					$minutes = $men1 - $men2;
					$minhour = 0;

					if ($minutes < 0) {
						$minutes = 0;
						$minhour = 1;
					}

					$hours = 24 - $jam1;
					$hours += $jam2 - $minhour - $cut;

					$minutes = (strlen($minutes) == 1) ? "0" . $minutes : $minutes;
					$hours = (strlen($hours) == 1) ? "0" . $hours : $hours;

					$times = mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
				}

				$rentangwkt = ($times) / 3600;
				$rentangwkt = (($OT + 0) > $rentangwkt) ? $rentangwkt : $OT;
			} else { //jika hari libur dapat otomatis lembur
				$rentangwkt = $OT;
			}
		} else if (strtolower($r['ovrautoid']) == "3,auto")
			$rentangwkt = $OT;
	} // $OT != "" || $OT != "0"


	if ($rentangwkt > $MAXOT) $rentangwkt = $MAXOT;

	$counthour = 0;
	$x1 = array();
	$x2 = array();
	$x3 = array();
	$x4 = array();

	for ($g = 1; $g <= 5; $g++) {
		if ($rentangwkt < 0) {
			break;
		} elseif ($row['h' . $g] < $rentangwkt) {
			if ($row['h' . $g] == (-1)) {
				$counthour += floatval($row['x' . $g]) * $rentangwkt;

				if ($g == 1) $x1[$g] = $counthour;
				elseif ($g == 2) $x2[$g] = $counthour;
				elseif ($g == 3) $x3[$g] = $counthour;
				elseif ($g == 4) $x4[$g] = $counthour;
				break;
			} else {
				$counthour += ($row['x' . $g] * $row['h' . $g]);
			}
		} elseif ($row['h' . $g] >= $rentangwkt) {
			$counthour += ($row['x' . $g] * $rentangwkt);
		}


		if ($g == 1) $x1[$g] = $counthour;
		elseif ($g == 2) $x2[$g] = $counthour;
		elseif ($g == 3) $x3[$g] = $counthour;
		elseif ($g == 4) $x4[$g] = $counthour;
		$rentangwkt = $rentangwkt - $row['h' . $g];
	}

	$counthour = round($counthour, 2);
	//echo "<br> total ot ".$counthour."<br><br>";
	if ($WORK_DAY == '0') {
		$arrotreg += $counthour;
		//echo "HARI BIASA ".$arrotreg."<br><br>";
	} else {
		$arrothol += $counthour;
		//echo "HARI LIBUR ".$arrothol."<br><br>";
	}

	//echo $DT."--".$OT."--->".$counthour."<br>";
	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2'
		        AND `datetl`>='$datepicker2'";

	$mystm2 = sql_query($query);
	$rstm2 = sql_fetch_array($mystm2, MYSQLI_ASSOC);
	if ($rstm2) {
		$otrmonthly = explode("/", $rstm2['otrmonthly']);
		$otrdaily = explode("/", $rstm2['otrdaily']);
		$vot = $rstm2['VOT'];

		if (strtolower($rstm2['jsostekbase']) == "grade/level") {
			$query = "SELECT * FROM `tbpaygradea` WHERE `gradea`='" . $r['empgrade'] . "'";
			$exec = sql_query($query);
			$r2 = sql_fetch_array($exec, MYSQLI_ASSOC);

			if (strtolower($r["empcatid"]) == "1,monthly")
				$gttlot = round((($counthour * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval(decrypt($r2['gradea'])));
			elseif (strtolower($r["empcatid"]) == "2,daily")
				$gttlot = round($counthour * ((floatval(decrypt($r2['gradea'])) / floatval($otrdaily[0])) / floatval($otrdaily[1])));
		} else {

			if (strtolower($r["empcatid"]) == "1,monthly") {
				$fee = $tunjangan_tetap + $upah_pokok;
				$fee2 = $tunjangan_tetap + $upah_pokok;
				$fee = getAllowanceforOT($DT);
				// echo "Sly =>".$fee."<br/>";
				$sly = (($fee / floatval($otrmonthly[1])) * $counthour);
				// $sly = ($fee  * $counthour);

				// echo "750 FGC ".$DT."===>".$sly ."= (( ".$fee ."/". floatval($otrmonthly[1]).") * ".$counthour."<br>";
				// echo "Sly2 =>".$sly2."<br/>";
				if ($sly > $sly2) {
					$gttlot = $sly;
				} else {
					$gttlot = $sly2;
				}
				// echo "GGL =>".$gttlot."<br/>";
			} else if (strtolower($r["empcatid"]) == "2,daily") {
				if ($vot == 0)
					$gttlot = round($counthour * ($slyemp / floatval($otrdaily[1])));
				else {
					$fee = getAllowanceforOT($DT);
					$sly = round(($fee / floatval($otrdaily[1])) * $counthour);

					$gttlot = $sly;
				}
			}
		}
	} else {
		$gttlot = 0;
	}
}

function OTView($prj, $OT, $DT, $KET, $ID, $SITE)
{
	global $r;
	global $row;
	global $gttlot;
	global $countWork;
	global $rentangwkt;
	global $slyemp;
	global $fixamount;
	global $bsdamount;

	if ($KET == 0) {
		$KET = strtolower(date("l", strtotime($DT)));

		$keth = 0;
	} else if ($KET == 1) {
		$KET = strtolower(date("l", strtotime($DT)));

		$keth = 1;
	} else if ($KET == 2) {
		$KET = "holiday";

		$keth = 1;
	} else if ($KET == 3) {
		$KET = "Religiousday";

		$keth = 1;
	}

	$query = "SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='" . $r["otid"] . "'";

	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	if ($row) {
		OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE, $keth);
	} else {
		if ($keth == 1) {
			$KET = "holiday";
			$query = "SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";
			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);
			if ($row)
				OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE, $keth);
			else {
				$KET = "everyday";
				$query = "SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";
				$exec = sql_query($query);
				$row = sql_fetch_array($exec, MYSQLI_ASSOC);
				if ($row) {
					OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE, $keth);
				}
			}
		} else if ($keth != 1) {
			$KET = "everyday";
			$query = "SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";
			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);
			if ($row) {
				OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE, $keth);
			}
		}
	}
}

function jht()
{
	global $h;
	global $leveltrk;
	global $desc;
	global $amount;
	global $i;
	global $FROM_date;
	global $r2;
	global $to_month;
	global $to_years;
	global $datepicker;
	global $datepicker2;
	global $to_date;
	global $r;
	global $inctx;
	global $incth;
	global $salary;
	global $dectx;
	global $decun;
	global $salarys;
	global $fieldhist;
	global $periode;
	global $idjamsostek;
	global $tblhist;
	global $FROM_month;
	global $inctxth;
	global $category;
	global $FROM_years;
	global $maritalcid;
	global $upah_pokok;

	$desc[$h] = $r2['desc' . $i];
	$amount[$h] = 0;

	if (floatval($r2["amount" . $i]) > 0)
		$amount[$h] = floatval(decrypt($r2["amount" . $i]));
	elseif ((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) {
		$prc = floatval($r2['perc' . $i]);
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2' AND
                    `datetl`>='$datepicker2'";
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
		if ($r3) {
			$base = $r3['jsostekbase'];

			if (strtolower($base) == "based salary") {
				$amount[$h] = (($upah_pokok * $prc) / 100);
				//untuk pensiun
				$prc = 1;
				$upah_pokok = $upah_pokok > $r3["pension"] ? $r3["pension"] : $upah_pokok;
				$amount[$h] += (($upah_pokok * $prc) / 100);
				//---------------------------
			} elseif (strtolower($base) == "based + allowance") {
				if ($datepicker <= $r["resigndate"] && $datepicker2 >= $r["resigndate"]) {
					$amount[$h] = 0;
				} else {
					//untuk jht dan ensiun
					//karena di sgl distaukan maka cek persennya
					//jika ada tanda .(titik) maka itu untuk jht dan pensiun
					list($j, $p) = explode(".", $prc);
					if ($j <> 0) {
						$amount[$h] = round((getAllowance() * $j) / 100);	//jht	
					}

					//untuk tambahan pensiun 1 %
					//$prc=1;
					$based = getAllowance();
					$based = $based > $r3["pension"] ? $r3["pension"] : $based;
					if ($p <> 0) {
						$amount[$h] += round(($based * $p) / 100);
					}
				}

				//---------------------------------------------
			} elseif (strtolower($base) == "reg min payment umr") {
				$amount[$h] = ((floatval($r3['regminpay2']) * $prc) / 100);
				//tambahan pensiun
				$prc = 1;
				$based = floatval($r3['regminpay2']);
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-------------------------------------------
			} elseif (strtolower($base) == "grade/level") {
				$query = "SELECT * FROM `tbpaygradea` WHERE `gradeid`='" . $r['empgrade'] . "'";
				$exec = sql_query($query);
				$r2 = sql_fetch_array($exec, MYSQLI_ASSOC);

				$amount[$h] = ((floatval(decrypt($r2['gradea'])) * $prc) / 100);

				//tamabahn pensiun
				$prc = 1;
				$based = floatval(decrypt($r2['gradea']));
				$based = $based > $r3["pension"] ? $r3["pension"] : $based;
				$amount[$h] += (($based * $prc) / 100);
				//-----------------------------------
			}
		}

		getTxnThnD($amount[$h]);
	}
}


function Akumulasi_GrossUp($allwTax = 0, $notacum = 0)
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $loop;
	global $incpph;
	global $binc;
	global $btax;
	global $FINPROC;
	global $bpphpaid;
	global $pphdiff;
	global $bjabatan2;
	global $ypph2;
	global $pph21bonus;
	global $taxid;

	// echo "1241  Akum gros UP bulan ini ".$inctxth." finproc ".$FINPROC." notacum ".$notacum." nilai inctx ".$inctx."<br>";
	$empresign = 0;
	$brutopph = 0;
	if ($FINPROC == 1 && $notacum == 0) {
		// echo "hitung1235<br>";
		// Ambil data-data bulan sebelumnya pada tahun yang berjalan
		list($y, $m, $d) = explode("-", $datepicker2);
		$m += 0;
		$btax = 0;
		$binc = 0;
		$bdecun = 0;
		$bdectx = 0;
		$pajak = 0;
		if ($m > 1) {
			$bloop = 3;
			for ($n = ($m - 1); $n >= 1; $n--) {
				//cek ke tabel 
				GetCuttOFF($y, $n, '1');

				$query = "SELECT * FROM `tbpayprocessa` where `empid`='" . $r['empid'] . "' 
							  AND `datefr`='$cut1' AND `datetl`='$cut1' AND `processpay`='sly'";
				$exec = sql_query($query);
				$row = sql_fetch_array($exec, MYSQLI_ASSOC);
				// echo "1462 ".$query."<br>";
				// Apabila Income bulan lalu 0
				if ($bloop != 0 && $binc == 0) {
					$binc = floatval(decrypt($row['incometxth']));
				}

				if ($bloop != 0 && $btax == 0) {
					$btax = floatval(decrypt($row['incometxnth']));
				}

				$pajak += floatval(decrypt($row['pph21paid']));

				// echo "1474 hitung ".$query."--->incometxtth ".floatval(decrypt($row['incometxth']))." incometxnth ".floatval(decrypt($row['incometxnth']))." pajak1 ".floatval(decrypt($row['pph21paid']))." hasil pajak ".$pajak."<br>";
			}
		}

		$query = "SELECT * FROM `tbpayprocessa` where `empid`='" . $r['empid'] . "' AND `datefr`='$datepicker' 
					  AND `datetl`='$datepicker2' AND `processpay`='thr'";

		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		if ($row) {
			$binc = floatval(decrypt($row['incometxth']));
			$btax = floatval(decrypt($row['incometxnth']));
			$pajak += floatval(decrypt($row['pph21paid']));
		}

		$inctx += $btax;
		$inctxth += $binc;
		// ======================================================================================
	} else {
		// echo "hitung1281  tgl ".$datepicker2." notacum ".$notacum."<br>";
		//cek apakah karyawan ini resign dibulan proses		
		if (substr($r["resigndate"], 0, 7) == substr($datepicker2, 0, 7)) {
			$empresign = 1;
		}
		//end cek resign

		if (substr($datepicker2, 5, 2) == 12 && $notacum == 0 || $empresign == 1) {
			$btax = 0;
			$binc = 0;
			$bpphpaid = 0;
			$bpph21monthly = 0;

			list($y, $m, $d) = explode("-", $datepicker2);
			$m += 0;

			for ($n = ($m - 1); $n >= 1; $n--) {
				//cek ke tabel 
				GetCuttOFF($y, $n, '1');

				$query = "SELECT * FROM `tbpayprocessa` where `empid`='" . $r['empid'] . "' 
							  AND `datefr`='$cut1' AND `datetl`='$cut2' AND `processpay`='sly'";
				// echo "1510 ".$query."<br>";
				$exec = sql_query($query);
				$row = sql_fetch_array($exec, MYSQLI_ASSOC);

				// echo "n ".$n." nial ".floatval(decrypt($row['incometxth']))."<br>";
				$binc += floatval(decrypt($row['incometxth']));
				$btax += floatval(decrypt($row['incometxnth']));
				$bpph21monthly += floatval(decrypt($row['pph21monthly']));
				$bpphpaid += floatval(decrypt($row['pph21paid']));
				$decun += floatval(decrypt($row['deducatx']));
			}

			$inctx += $btax;
			// $inctxth+=$binc - $bpph21monthly;
			$inctxth += $binc; // - $bpph21monthly;
		}
	}

	$incpph = $allwTax;

	// echo "1331 gross jan-nov ".$binc." gross sampe bulan desember ".$inctxth."<br><br>";
	// echo "1332 tunj pph ".$incpph."<br>";

	$status_tax = substr($r['taxmethodid'], 0, 1);

	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet` desc";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];


	$janak = 0;
	if (strlen($marital) == 4) {
		$janak = strtolower(substr($marital, 3, 1)) + 0;
	} elseif (strlen($marital) > 4) {
		$janak = strtolower(substr($marital, 4, 1)) + 0;
	}

	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;
	$year_hire = substr($hiredate, 0, 4);
	$month_hire = substr($hiredate, 5, 2);

	$scalemonth = 0;
	if ($year_hire == $year_process) {
		$scalemonth = intval($month_process) - intval($month_hire);
	} else {
		$scalemonth = intval($month_process);
	}

	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker' AND `datetl`>='$datepicker2'";
	$query2 = "SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='" . $taxarea . "' AND `datefr`<='$datepicker' AND `datetl`>='$datepicker2'";


	// echo $query."<br>";
	$mysql = sql_query($query, $query2);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);

	// Maksimal jumlah tanggungan
	$maxa = intval($r3['maxnumdep']);

	if ($dependent > $maxa)
		$tdependent = $maxa;
	else
		$tdependent = $dependent;

	// Menghitung PTKP WP Sendiri
	$tanak = 0;
	$tistri = 0;
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];

		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;

		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];

	// echo "1604 hire ".$r["hiredate"]." substr ".substr($r["hiredate"], 0, 7)." prose ".$datepicker2." substr ".substr($datepicker2, 0, 7)."<br>";
	if (substr($r["hiredate"], 0, 7) == substr($datepicker2, 0, 7)) {
		$hiremonth = substr($r["hiredate"], 5, 2) - 1;
		if (substr($datepicker2, 8, 2) + 0 >= 16) {
			// echo "masuk1608<br>";
			if (substr($r["hiredate"], 8, 2) >= 16) {
				$periode = 12 - $hiremonth + 1;
			} else {
				$periode = 12 - $hiremonth;
			}
		} else {
			// echo "masuk1615<br>";
			if (substr($r["hiredate"], 8, 2) >= 16) {
				$periode = 12 - $hiremonth - 1;
			} else {
				$periode = 12 - $hiremonth;
			}
		}
	} else {
		// echo "masuk1623<br>";
		$periode = 12;
	}


	// echo "1625 periode ".$periode."<br>";
	// Bulan berjalan
	$MP = substr($datepicker2, 5, 2) + 0;
	if ($MP == 0) $MP = 1;
	if ($FINPROC == 0) $MP = 1;
	if ($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1;
	else $periode2 = 0;


	$income = $inctxth + $allwTax;
	$brutopph = $income;
	// echo "1424 income ".$income."=".$inctxth ."+". $allwTax."<br>"; 
	if ($intTX <= 1) {
		$bjabatan = round($inctxth * ($posalw / 100));
	} else {
		$bjabatan = round(($inctxth + floatval($Tpph21monthly)) * ($posalw / 100));
	}
	$bjabatan = $inctxth * ($posalw / 100);

	// echo "1430 bjab ".$bjabatan." =".$inctxth." * (".$posalw ."/ 100) periode ".$periode."<br>";
	// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
	// if ($periode!='12'){			
	if ($bjabatan > floatval($r3['yposalwamo'])) {
		$bjabatan = floatval($r3['yposalwamo']);
	}
	/*}else{
			$temp_bjab=floatval($r3['yposalwamo']) * 12;
			if ($bjabatan > $temp_bjab){
				$bjabatan=$temp_bjab;}
		}*/

	$income = $inctxth - $decun - $bjabatan + $allwTax; //(penapatan neto)
	// echo "1436 income ".$income."=".$inctxth ."-". $decun." -".$bjabatan ."+". $allwTax."<br>";


	if ($empresign != '1') { //karyawan resign tidak dikalikan setahun
		$income_yearly = ($income * ($periode - $periode2)) / $MP;	//dalam setahun	
	} else {
		$income_yearly = $income;
	}
	/*}elseif ($periode=='12'){
			$income_yearly=$income;	//dalam setahun
		}*/

	// echo "1442 Yearly ".$income_yearly."=(".$income ."* (".$periode ."-". $periode2.")) / ".$MP."<br>";	

	$ptkp = $ptkpwp + $tanak + $tistri; // Menghitung PTKP	

	// echo "1471 PTKP ".$ptkp."=".$ptkpwp ."+". $tanak ."+". $tistri."<br>";

	$pkp = round($income_yearly - $ptkp); // Menghitung PKP

	//antisipasi jika hasilnya minus maka kasih 0 saja
	$pkp = pembulatan1000((substr($pkp, 0, 1) == "-" ? 0 : $pkp), $r3['otrround']);


	// echo "1476 PKP ".$pkp."=".$income_yearly ."-". $ptkp."<br>"; 
	// echo "test ".$pkp2."<br>";
	if ($pkp > 0) {
		// Perhitungan asli/normal
		$ypph = 0;
		$pkp_mirror = $pkp;
		//echo "pkpmiror ".$pkp."<br><br>";
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) {
				break;
			} else if ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
				$ypph = ($pkp_mirror * ($r3['percrate' . $t] / 100)) + $ypph;
				// echo "ratepajak0x ".$t."==>".$ypph."=(".$pkp_mirror." * (".$r3['percrate'.$t]." / 100)) + ".$ypph."<br><br>";
			} else {
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100)) + $ypph);
				// echo "ratepajak1x ".$t."==>".$ypph."=(".$r3['rate'.$t.'limit'] ."* (".$r3['percrate'.$t] ."/ 100)) + ".$ypph."<br><br>";				
			}

			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
			// echo "hasilrate1 ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate'.$t.'limit']."<br>";	
		}
		// ========================================================

		// echo "1691 ypph ".$ypph."<br>";
		//untuk yang NON NPWP maka perkaliannya beda
		if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2) {
			$query = sql_query("select * from `tbpayparama` where `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");
			$rnpwp = sql_fetch_array($query, MYSQLI_ASSOC);
			$ypph = round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
			$ypph2 = round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
		} //endif npwp

		if (substr($datepicker2, 5, 2) != 12) {
			$pph21monthly = round($ypph * $MP) / $periode;
			$pph21monthly2 = ($ypph2 * $MP) / $periode;
			// echo "hitung tax ".$pph21monthly."=round(".$ypph ."*". $MP.") / ".$periode."<br>";

			$pph21monthly = round($pph21monthly - $pajak);
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid = $pph21monthly + $pph21bonus;

			// echo "hitung ".$pph21monthly."=round(".$pph21monthly ."-". $pajak.")<br>";
			// echo "pphpaid ".$pphpaid."=".$pph21monthly ."+". $pph21bonus."<br>";
		} else {
			if ($periode == '12') {
				$pph21monthly = round($ypph) - $bpphpaid;
			} else {
				$pph21monthly = round($ypph2);
				//$pph21bonus=$ypph2 - $ypph;
				$pphpaid = round($pph21monthly + $pph21bonus);
			}
		}

		/*echo "Pajak ".$pphpaid."<br><br>";
			echo "Total Income = " . $income ." Tunj pajak ".$allwTax."<br />";
			echo "B. Jabatan = " . $bjabatan ."<br />";
			echo "Iuran THT = " . $decun ."<br />";
			echo "Net Income = " . $incmonth . "<br />";	
			echo "Annual Income = " . $annual_income . "<br />";	
			echo "PTKP = " . $ptkp . "<br />";		
			echo "PKP = " . $pkp . "<br />";		
			echo "Pph Monthly = " . $ypph . "<br />";	
			echo "Pph Paid = " . $pph21monthly . "<br />";	
			echo "<br /><br />";*/

		if ($allwTax != $pph21monthly) {
			Akumulasi_GrossUp($pph21monthly, 1);
		} else {
			$h++;
			$desc[$h] = "Tunjangan PPH21";
			$amount[$h] = $pph21monthly;
			$incpph = $income; //dibaut tgl 14 mei 2018 agar incomenya terisi
			$descP .= "+";
			$display .= "c";
			$ptdarr .= "u";

			$h++;
			$desc[$h] = "PPH21";
			$amount[$h] = $pph21monthly;
			$descP .= "-";
			$display .= "c";
			$ptdarr .= "u";

			if ($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) {
				$pphdiff = $bpphpaid;
				$pphpaid = $apph21monthly - $bpphpaid;
			}
		}
	} else {
		$ypph = 0;
		$pph21monthly = 0;

		$h++;
		$desc[$h] = "Tunjangan PPH21";
		$amount[$h] = 0;
		$descP .= "+";
		$display .= "c";
		$ptdarr .= "u";

		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = 0;
		$descP .= "-";
		$display .= "c";
		$ptdarr .= "u";
	}
}

function Akumulasi_Pendapatan()
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $brutopph;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $taxid;
	global $process;
	global $inctxth_x;
	global $pphpaidminus;
	global $akum_gross;
	global $plus_tax_prev;
	global $arr_tax_prev_acumm;
	global $pphpaid_rollback;
	global $lebihpajak1;
	global $taxprev1;
	global $monthprocesssal;
	global $yearprocesssal;


	// echo "1580 NILai prev ".$inctxth." potongan ".$decun."<br>";
	if ($process == 1) { //proses gaji saja
		//dapatkan nilai total overtimenya
		//karena OT sudah dibayarkan sebelumnya dan tidak masuk kedalam slip
		//tapi proses pajak masuk
		//simpan hasilnya ke tabel		
		$ot_r = 0;
		$ot_transport = 0;
		$ot_meal = 0;
		$gt_ot = 0;
		$cekstr = "select * FROM `tbpayprocessa_overtime` where `empid`='" . $r['empid'] . "' and `monthpay`='" . $monthprocesssal . "' and `yearpay`='" . $yearprocesssal . "'";
		$rcek = sql_query($cekstr);
		while ($dr = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$ot_r += $dr['value_ot'];
			$ot_transport += $dr['val_all_transport'];
			$ot_meal += $dr['val_all_meal'];
		}
		$gt_ot = $ot_r + $ot_transport + $ot_meal;
		$inctxth += $gt_ot;
	}

	// echo "OT ".$gt_ot."<br>";
	$status_tax = substr($r['taxmethodid'], 0, 1);
	// echo "sebelumnya ".$inctxth."<br>";
	$inctxth_x = $inctxth;

	$month_now = $to_month + 0;
	$binctxth = 0;
	$bjabatan = 0;
	$bincth = 0;
	$mpph = 0;
	$bdectx = 0;
	$bbjabatan = 0;
	$ptkpwp = 0;
	$tsa = 0;
	$jstk = 0;
	$ptkptunjangan = 0;
	$pkp = 0;
	$ypph = 0;
	$bruto = 0;
	$brutonml = 0;
	$jistri = 0;
	$dependent = 0;
	$ptkp = 0;
	$pkpnormal = 0;
	$ynpph = 0;
	$janak = 0;
	$bTpph21monthly = 0;
	$binctx = 0;



	///echo "gros bulan ini ".$inctxth." jht ".$amount[15]."<br>";
	// Ambil data-data bulan sebelumnya pada tahun yang berjalan
	list($y, $m, $d) = explode("-", $datepicker2);
	$m += 0;
	$btax = 0;
	$binc = 0;
	$bdecun = 0;
	$bdectx = 0;
	$jht1 = 0;
	$jht2 = 0;
	$jht3 = 0;
	$jht4 = 0;
	$bonus = 0;
	$thr = 0;

	// echo "1795 F_GC detail start ".date('Y-m-d H:i:s')." datepicker".$datepicker2."<br><br>";

	if ($m > 1) {
		// BPJS [1%] dan BPJS TK [3%]
		$arr2 = array(1 => "BPJS [1%]", "BPJS TK [3%]");
		$tahuncek = substr($datepicker, 0, 4);
		$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND left(`datetl`,4)='" . $tahuncek . "' AND
         `processpay`='sly' order by `datefr`";
		$exec = sql_query($query);
		while ($row = sql_fetch_array($exec, MYSQLI_ASSOC)) {
			if ($row['datetl'] != $datepicker2 && $row['datetl'] < $datepicker2) {
				$binc += floatval(decrypt($row['incometxth']));
				$btax += floatval(decrypt($row['pph21paid']));
				$bdecun += floatval(decrypt($row['deducatx']));
				for ($j = 1; $j <= 50; $j++) {
					if (!isset($row2['incometxth'])) {
						$row2['incometxth'] = 0;
					}
					$value = floatval(decrypt($row2['incometxth']));
					if (array_search(strtolower($row['desc' . $j]), $arr2) > 0) {

						$dectx += floatval(decrypt($row['amount' . $j])); //$value;
						$jht2 += floatval(decrypt($row['amount' . $j])); //$value;	
					}
				}
			}
		}
		// echo "1819 btax ".$btax."<br>";
		$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datetl`='" . $tahuncek . "' AND `processpay`='bns'";
		$exec2 = sql_query($query);
		while ($row2 = sql_fetch_array($exec2, MYSQLI_ASSOC)) {
			for ($j = 1; $j <= 50; $j++) {
				//$value=floatval(decrypt($row2['amount' . $j]));
				$value = floatval(decrypt($row2['incometxth']));
				switch (strtolower($row2['desc' . $j])) {
					case "bonus":
						$bonus += $value;
						$btax += floatval(decrypt($row2['pph21paid']));
						break;
				}
			}
		}



		$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datetl`='" . $tahuncek . "'  AND `periode_bonus`='" . substr($cut2, 0, 7) . "-01' AND `processpay`='thr'";
		$exec = sql_query($query);
		while ($row = sql_fetch_array($exec, MYSQLI_ASSOC)) {
			if ($row) {
				for ($c = 1; $c <= 50; $c++) {
					if (strtolower($row["desc" . $c]) == "thr") {
						$thr += floatval(decrypt($row["amount" . $c]));
						break;
					} // strtolower($row["desc" . $c]) == "thr"
				} // for($c=1; $c <= 50; $c++)
			} // $row
		}



		// Akumulasi thr pada bulan ini
		if ($process == 2) {
			$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `periode_bonus`='" . substr($datepicker2, 0, 7) . "-01' AND `processpay`='thr'";


			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);

			if ($row) $btax += floatval(decrypt($row['pph21paid']));

			for ($c = 1; $c <= 50; $c++) {
				if (strtolower($row["desc" . $c]) == "thr") {
					$thr += floatval(decrypt($row["amount" . $c]));
					break;
				}
			}
		}
		// ======================================================================================

		// Akumulasi bonus pada bulan ini
		if ($process == 3) {
			$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `periode_bonus`='" . substr($datepicker2, 0, 7) . "-01' AND `processpay`='bns'";

			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);

			if ($row) $btax += floatval(decrypt($row['pph21paid']));

			for ($c = 1; $c <= 50; $c++) {
				if (strtolower($row["desc" . $c]) == "bonus") {
					$bonus += floatval(decrypt($row["amount" . $c]));
					break;
				}
			}
		}
		// ======================================================================================

		if ($process == 2 || $process == 3) {
			$dectx = 0;
		}
	} // $m >> 1



	$inctxth += $binc + $bonus; //  + $thr;".

	// echo "1737 maka ".$inctxth." dari ".$binc ."+". $bonus."<br>";

	$pajak = $btax;
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet` desc"; //diambil yg paling akhir	
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);

	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];
	if ($marital == "") $marital = "1,S0";

	if (strlen($marital) == 4) $janak = strtolower(substr($marital, 3, 1)) + 0;
	elseif (strlen($marital) > 4) $janak = strtolower(substr($marital, 4, 1)) + 0;

	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;

	$year_hire = substr($hiredate, 0, 4);
	$year_process = substr($datepicker2, 0, 4);
	$month_hire = substr($hiredate, 5, 2) + 0;

	if ($year_hire == $year_process) $scalemonth = ($month_process - $month_hire) + 1;
	else $scalemonth = $month_process;

	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$mysql = sql_query($query);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);

	// Maksimal jumlah tanggungan
	$maxa = intval($r3['maxnumdep']);
	if ($dependent > $maxa) $tdependent = $maxa;
	else $tdependent = $dependent;

	// Menghitung PTKP WP Sendiri
	// echo "marit ".$marital."<br>";
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];
		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;
		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);

	// echo "ptkp ".decrypt($ptkptunjangan)."<br>";
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];

	// echo "1787 total income ".$inctxth."<br>";
	// digunakan untuk menghitung method gross up
	// Menghitung biaya jabatan Edit Toto
	if ($intTX <= 1) {
		$bjabatan = round($inctxth * ($posalw / 100));
	} else {
		$bjabatan = round(($inctxth + floatval($Tpph21monthly)) * ($posalw / 100));
	}


	//untuk hitung THR
	$binctx = round($inctx * ($r3['posalwperc'] / 100));

	//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
	if ($year_hire == $year_process) $D_Hire = 13 - intval($month_hire);
	else if ($year_process > $year_hire) $D_Hire = 12;

	list($vY, $vM, $vD) = explode("-", $r["hiredate"]);

	if ($year_process == $vY) {
		$calc_periode = (12 - ($vM - 1));
		$calc_pembagi = intval(substr($datepicker2, 5, 2)) - ($vM - 1);
	} else {
		$calc_periode = 12;
		$calc_pembagi = intval(substr($datepicker2, 5, 2));
	}
	// echo "1813 ".$calc_pembagi."<br>";
	// echo "1814 ".$resigndate."<br>";
	$year_resign = substr($resigndate, 0, 4);
	$year_process = substr($datepicker, 0, 4);
	$month_resign = substr($resigndate, 5, 2);

	if ($year_resign == $year_process) {
		$D_Resign = 12 - intval($month_resign);
	} elseif ($year_process != $year_resign) {
		$D_Resign = 0;
	}

	if ($resigndate >= $datepicker && $resigndate <= $datepicker2) {
		list($vY, $vM, $vD) = explode("-", $resigndate);

		if (intval(substr($resigndate, 8, 2)) <= 15) {
			$xminperiode = 0;
		} else {
			$xminperiode = 1;
		}
	} else {
		$xminperiode = 0;
	}

	$inc = 0;
	if (($calc_pembagi - $xminperiode) == 0) {
		$x_periode = (30 * $calc_periode) / (30 * 1);
	} else {
		$x_periode = (30 * $calc_periode) / (30 * ($calc_pembagi - $xminperiode));
	}
	$x_periode = 12; //
	$priode = 12; //$calc_pembagi - $xminperiode;

	// echo "1847 ".$priode."=".$calc_pembagi." - ".$xminperiode."<br>";

	$flagresign = '';
	if ($resigndate >= $cut1 && $resigndate <= $cut2) {
		$flagresign = 1;
		$bjabatan = round($inctxth * ($posalw / 100));
	}
	//end add-------------------------------------------------------------------------------
	// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
	// echo "1854 bannding Bjab ".$bjabatan .">".floatval($r3['mposalwamo'])."<br>";
	if ($bjabatan > (floatval($r3['mposalwamo']) * $priode)) {
		$bjabatan = floatval($r3['mposalwamo']) * $priode;
	}

	// echo "1859 B.Jabatan ".$bjabatan."<br>"; 
	// Biaya jabatan + deduction => Total deduct
	$bdeduct = $bjabatan + $dectx + $decun;
	// echo "1862 potongan ". $bdeduct."= B. Jabatan ".$bjabatan ." + ". "jht dan pensiun ".$dectx ."+ jhtpensiun skr ". $decun."<br>";

	if (substr($r['taxmethodid'], 0, 1) == 1 || substr($r['taxmethodid'], 0, 1) == 3) {
		// Penghitungan Gross dan Nett
		// Income saat ini - Total deduct
		$ttl_inc = $inctxth - $bdeduct;
		// echo "1868 total income  ".$ttl_inc."=".$inctxth ."-". $bdeduct."<br>";		
		$bruto = (($ttl_inc / $scalemonth) * $calc_periode) + $inc;
		$brutonml = ($ttl_inc / $scalemonth) * $calc_periode;
		$brutopph = round($ttl_inc);

		// echo "FGC 1873 bruto ". round($brutopph)."<br>";
	} else if (substr($r['taxmethodid'], 0, 1) == 2) {
		// Penghitungan Gross Up
		// Income saat ini + pph 21 bulanan => Total income month
		$incmonth = $inctxth + floatval($Tpph21monthly);
		// Before income + before pph 21 bulanan => Total before income month
		$bincmonth = $binctxth + floatval($bTpph21monthly);

		// Total income month - Total deduct
		$ttl_inc = $incmonth - $bdeduct;

		//add tgl 27 Juli 2018--------------------------------------------------------------------------------------
		//agar process pajak thr sama maka ada input manual pajak 10 Juni 2016
		list($yearr, $monthr, $dayr) = explode("-", $datepicker2);
		if ($monthr == '12') {
			$query = "SELECT * FROM `tbpayrevisigross` WHERE `empid`='" . $r['empid'] . "' AND	 `year`='$yearr'";
		} else {
			$query = "SELECT * FROM `tbpayrevisigross` WHERE `empid`='" . $r['empid'] . "' AND `month`='" . intval($monthr) . "' AND
							 `year`='$yearr'";
		}


		$revgross = 0;
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$mingross = decrypt($row['mingross']);
		$plusgross = decrypt($row['plusgross']);
		if ($mingross > '0') {
			$revgross = "-" . $mingross;
		}
		if ($plusgross > '0') {
			$revgross = $plusgross;
		}

		//add tambahan toto tgl 4 des 2018, karena bjabtana sudah dihitung diatas, sedangkan disini ada tambahan gross
		$bdeductrev = 0;
		$bdeductrev = (5 / 100) * $revgross;
		//end tamabahn
		$ttl_inc = ($ttl_inc + $revgross) - $bdeductrev;
		// echo "2211 =>".$ttl_inc."=".$ttl_inc ."+". $revgross."<br/>";
		//end add tgl 27 Juli 2018--------------------------------------------------------------------
		// Total before income month - Total before deduct
		$ttl_binc = $bincmonth;

		$bruto = ((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;
		// echo "2217 =>".$bruto."=(((".$ttl_inc ."+". $ttl_binc.") / (".$scalemonth.")) * ".$calc_periode.") + ".$inc."<br/>";
		$brutopph = $ttl_inc + $ttl_binc;
	}


	if (!isset($addincome)) {
		$addincome = 0;
	}

	if ($flagresign == 1) {
		$annual_income = round($brutopph);
		// echo "2223 bruto =>".$brutopph." <br/>";
	} else {
		$annual_income = ((round($brutopph) - $addincome) * ($x_periode) + $addincome);
	}
	// echo "1933 annualincome ".$annual_income."<br>";

	$ptkp = round($ptkpwp + $tanak + $tistri); // Menghitung PTKP
	// echo "1936 ptkp ".$ptkp."<br>";	
	$pkp = round($annual_income - $ptkp); // Menghitung PKP
	$pkp = intval($pkp / 1000) * 1000;
	$pkp_mirror = $pkp;

	$status_tax = $status_tax = "" ? 1 : $status_tax;

	// echo "1943 pkpmiror ".$pkp_mirror."<br>";

	if ($status_tax == 1) {
		//Gross
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) {
				break;
			} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
				$ypph = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
				// echo "2008 ".$ypph."=round((".$pkp_mirror ."* (".$r3['percrate' . $t] ."/ 100))) + ".$ypph."<br>";
			} else {
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;
				// echo"2011 ".$ypph."=round((".$r3['rate' . $t . 'limit'] ."* (".$r3['percrate' . $t] ."/ 100))) + ".$ypph."<br>";
			}
			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];

			// echo "kurangi ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate' . $t . 'limit']."<br><br>";
		}
	} elseif ($status_tax == 3) {
		//Nett
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) {
				break;
			} else if ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
				$ypph = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
				// echo "2023 ".$ypph."=round((".$pkp_mirror ."* (".$r3['percrate' . $t]." / 100))) + ".$ypph."<br>";
			} else {
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;
				// echo "2026 ".$ypph."=round((".$r3['rate' . $t . 'limit'] ."*(". $r3['percrate' . $t]." / 100))) + ".$ypph."<br>";
			}
			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
			// echo "2029 ulang ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate' . $t . 'limit']."<br>";
		}
	} elseif ($status_tax == 2) {
		//Gross Up
		$nilai_awal = 0;
		$temp_mid = 0;
		$temp_limit = 0;
		$rate_awal = 0;

		for ($t = 1; $t <= 4; $t++) {
			$limit = $r3['rate' . $t . 'limit'];
			$perce = $r3['percrate' . $t];
			$mid = ($limit -	$temp_limit) * ($perce / 100);
			$nilai_akhir = $limit - $mid;
			$rate_akhir = $nilai_akhir - $temp_mid;

			if ($t == 4) {
				if ($pkp_mirror > $nilai_awal)
					$ypph = round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
				// echo "2296 =>".$ypph."=round((".$pkp_mirror - $rate_awal.") * (".$perce ."/ (100 - ".$perce.")) + ".$temp_mid.") <br/>";
			} else {
				if ($pkp_mirror >= $nilai_awal && $pkp <= $rate_akhir)
					$ypph = round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
				// echo "2299 =>".$ypph."=round((".$pkp_mirror - $rate_awal.") * (".$perce ."/ (100 - ".$perce.")) + ".$temp_mid.")<br/>";
			}

			$rate_awal = $rate_akhir;
			$temp_limit = $limit;
			$temp_mid += $mid;
			$nilai_awal = $limit - $mid;
		}
	}

	// echo "2008 PPH setahun ".$ypph."<br>";
	// echo "<br>";
	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);

		$ypph = round(($row['percnonnpwp'] / 100) * $ypph);
		// echo "2319 =>".$ypph."=round((".$row['percnonnpwp'] ."/ 100) * ".$ypph.")<br/>";
	} //endif npwp


	$pph21monthly = $ypph;
	// echo "tax ".$pph21monthly."<br>";
	//echo "1576 round(".$ypph."  * ((30 * (".$calc_pembagi." - ".$xminperiode.")) / (".$calc_periode." * 30)))<BR />";
	$bol_get_tax = 0;
	if ($calc_periode != '12') {
		if ($bol_get_tax == 0) {
			$pphpaid = $pph21monthly - $pajak;
		}
	} else {
		$pphpaid = $pph21monthly;
	}


	// echo "keluar ".$resigndate."<=".$datepicker2."<br>";
	if ($resigndate <= $datepicker2) {
		// echo $resigndate."<=".$datepicker2."<br>";
		//bandingkan
		//echo "kary keluar<br>";
		//pengembalian pajak		
		if ($ttl_inc < $ptkp) {
			$pphpaid = "-" . $pajak;
		}
		// echo "ptpkp ".$ttl_inc."<".$ptkp."<br>";
		// echo "tax ".$pphpaid."<br>";
	}





	list($yearr, $monthr, $dayr) = explode("-", $datepicker2);
	//agar process pajak thr sama maka ada input manual pajak 10 Juni 2016
	// $query = "SELECT * FROM `tbpayrevisitax` WHERE `empid`='" . $r['empid'] . "' AND `month`='".intval($monthr)."' AND
	// `year`='$yearr' AND `processpay`='1'";


	// echo "2156 ".$query."<br>";
	$revtax = 0;
	// $exec=sql_query($query);
	// $row=sql_fetch_array($exec, MYSQLI_ASSOC);
	// $mintax=decrypt($row['mintax']);        
	// $plustax=decrypt($row['plustax']);   
	// if ($mintax>'0'){
	// $revtax="-".$mintax;		
	// }
	// if ($plustax>'0'){
	// $revtax=$plustax;
	// }	

	$pphpaid = ceil($pphpaid + $revtax) / $x_periode;

	$pphpaidminus = (($pajak - $pph21monthly) + $revtax) + ($pphpaid);


	// echo "tax ".$pphpaid;exit;
	//-----------------------------------------------------end tambahan 10 juni 2016
	if ($status_tax == 1) {
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "-";
		$display .= "c";
		$ptdarr .= "u";
	} elseif ($status_tax == 2) {
		$h++;
		$desc[$h] = "Tunjangan PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	} elseif ($status_tax == 3) {
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	}

	// echo "2657 =>".$pphpaid."<br/>";

	// echo "2574 F_GC end ".date('Y-m-d H:i:s')."<br>";
}

function Akumulasi_Pendapatan_Operator_Rider()
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $brutopph;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $taxid;
	global $process;
	global $inctxth_x;
	global $pphpaidminus;
	global $akum_gross;
	global $plus_tax_prev;
	global $arr_tax_prev_acumm;
	global $pphpaid_rollback;
	global $lebihpajak1;
	global $taxprev1;
	global $monthprocesssal;
	global $yearprocesssal;


	// echo "2178 NILai prev ".$inctxth." potongan ".$decun."<br>";
	if ($process == 1) { //proses gaji saja
		//dapatkan nilai total overtimenya
		//karena OT sudah dibayarkan sebelumnya dan tidak masuk kedalam slip
		//tapi proses pajak masuk
		//simpan hasilnya ke tabel		
		$ot_r = 0;
		$ot_transport = 0;
		$ot_meal = 0;
		$gt_ot = 0;
		$cekstr = "select * FROM `tbpayprocessa_overtime` where `empid`='" . $r['empid'] . "' and `monthpay`='" . $monthprocesssal . "' and `yearpay`='" . $yearprocesssal . "'";
		 
		$rcek = sql_query($cekstr);
		while ($dr = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$ot_r += $dr['value_ot'];
			$ot_transport += $dr['val_all_transport'];
			$ot_meal += $dr['val_all_meal'];			
		}
		$gt_ot = $ot_r + $ot_transport + $ot_meal;
		// echo "Total lembur ".$gt_ot."= OT ".$ot_r."+tarsnport ".$ot_transport."+ meal ".$ot_meal."<br>";
		$inctxth += $gt_ot;


		//add tambahan tgl 13 juli 20
		//adanya tambahan atau pengurangan manual tapi masuk proses pajak
		//echo "3197 awal ".$inctxth."<br>";
		$addothermanual=0;
		$cekstr = "select * FROM `tbpayaddgross` where `empid`='" . $r['empid'] . "' and `dateaddprocess` between '" . $datepicker . "' and '".$datepicker2."'";
		//echo "cek add ".$cekstr."<br>";
		$rcek = sql_query($cekstr);
		while ($dr = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$addothermanual+=$dr['ammount'];
		}
		$inctxth += $addothermanual;
		//echo "3206 ahir ".$inctxth."<br>";
	}

	// echo "OT ".$gt_ot."<br>";
	$status_tax = substr($r['taxmethodid'], 0, 1);
	$inctxth_x = $inctxth;
	// echo "intctxth ".$inctxth."<br>";

	$month_now = $to_month + 0;
	$binctxth = 0;
	$bjabatan = 0;
	$bincth = 0;
	$mpph = 0;
	$bdectx = 0;
	$bbjabatan = 0;
	$ptkpwp = 0;
	$tsa = 0;
	$jstk = 0;
	$ptkptunjangan = 0;
	$pkp = 0;
	$ypph = 0;
	$bruto = 0;
	$brutonml = 0;
	$jistri = 0;
	$dependent = 0;
	$ptkp = 0;
	$pkpnormal = 0;
	$ynpph = 0;
	$janak = 0;
	$bTpph21monthly = 0;
	$binctx = 0;



	///echo "gros bulan ini ".$inctxth." jht ".$amount[15]."<br>";
	// Ambil data-data bulan sebelumnya pada tahun yang berjalan
	list($y, $m, $d) = explode("-", $datepicker2);
	$m += 0;
	$btax = 0;
	$binc = 0;
	$bdecun = 0;
	$bdectx = 0;
	$jht1 = 0;
	$jht2 = 0;
	$jht3 = 0;
	$jht4 = 0;
	$bonus = 0;
	$thr = 0;


	$inctxth += $binc + $bonus; //  + $thr;".

	// echo "1737 maka ".$inctxth." dari ".$binc ."+". $bonus."<br>";

	$pajak = $btax;
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet` desc"; //diambil yg paling akhir	
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);

	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];
	if ($marital == "") $marital = "1,S0";

	if (strlen($marital) == 4) $janak = strtolower(substr($marital, 3, 1)) + 0;
	elseif (strlen($marital) > 4) $janak = strtolower(substr($marital, 4, 1)) + 0;

	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;

	$year_hire = substr($hiredate, 0, 4);
	$year_process = substr($datepicker2, 0, 4);
	$month_hire = substr($hiredate, 5, 2) + 0;

	if ($year_hire == $year_process) $scalemonth = ($month_process - $month_hire) + 1;
	else $scalemonth = $month_process;

	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$mysql = sql_query($query);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);

	// Maksimal jumlah tanggungan
	$maxa = intval($r3['maxnumdep']);
	if ($dependent > $maxa) $tdependent = $maxa;
	else $tdependent = $dependent;

	// Menghitung PTKP WP Sendiri
	// echo "marit ".$marital."<br>";
	if ($marital != "") {
		$ptkpwp = $r3['mptkp'];
		// Menghitung Tunjangan anak
		$tanak = $r3['mmaxamodep'] * $tdependent;
		// Menghitung Tunjangan istri
		$tistri = $r3['mmaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);

	// echo "ptkp ".decrypt($ptkptunjangan)."<br>";
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];

	//echo "3307 total income ".$inctxth."<br>";

	// Menghitung biaya jabatan   
	$bjabatan = round($inctxth * ($posalw / 100));
	if ($bjabatan > (floatval($r3['mposalwamo']))) {
		$bjabatan = floatval($r3['mposalwamo']);
	}

	// Biaya jabatan + deduction => Total deduct
	$bdeduct = $bjabatan + $decun;
	//echo "3317 potongan ". $bdeduct."= B. Jabatan ".$bjabatan ." + ". "jht dan pensiun ".$dectx ."+ jhtpensiun skr ". $decun."<br>";

	// Income saat ini - Total deduct
	$ttl_inc = $inctxth - $bdeduct;
	// echo "3321 total income  ".$ttl_inc."=".$inctxth ."-". $bdeduct."<br>";		
	$bruto = $ttl_inc;
	$brutonml = $ttl_inc;
	$brutopph = round($ttl_inc);

	if (!isset($addincome)) {
		$addincome = 0;
	}


	$annual_income = round($brutopph);
	//echo "3332 annualincome ".$annual_income."<br>";
	$ptkp = round($ptkpwp + $tanak + $tistri); // Menghitung PTKP
	// echo "3334 ptkp ".$ptkp."<br>";	
	$pkp = round($annual_income - $ptkp); // Menghitung PKP
	// $pkp=intval($pkp / 1000) * 1000; //ppembulatan ke 1000

	$pkp_mirror = $pkp;

	// echo "2307 PKP ".$pkp_mirror."<br>";
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//NPWP * 5%
	//NON NPWP * 6%

	if ($r["taxid"] == "") {
		$taxid = "";
		$ypph = round($pkp_mirror * (6 / 100));
		//echo "2317 =>6% ".$ypph."<br/>";
	} else {
		$ypph = round($pkp_mirror * (5 / 100));
		 //echo "2320 =>5% ".$ypph."<br/>";
	}
	if ($ypph < 0) {
		$ypph = 0;
	}

	$pph21monthly = $ypph;
	$pphpaid = $pph21monthly;
	list($yearr, $monthr, $dayr) = explode("-", $datepicker2);
	$revtax = 0;
	$pphpaid = ceil($pphpaid + $revtax);
	$pphpaidminus = 0;


	// echo "tax ".$pphpaid;exit;
	//-----------------------------------------------------end tambahan 10 juni 2016
	if ($status_tax == 1) {
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "-";
		$display .= "c";
		$ptdarr .= "u";
	} elseif ($status_tax == 2) {
		$h++;
		$desc[$h] = "Tunjangan PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	} elseif ($status_tax == 3) {
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	}
}

function Rollback_Calc_Prev_Tax($empid, $datefr, $datetl, $date_parama, $processpay, $maritalsts, $gross, $tax, $jht1)
{
	global $r;
	global $akum_gross;
	global $intTX;
	global $month_process;
	global $resigndate;
	global $hiredate;
	global $plus_tax_prev;
	global $cut2;
	global $arr_tax_prev_accum;
	global $pphpaid_rollback;
	global $lebihpajak1;
	global $taxprev1;


	$status_tax = substr($r['taxmethodid'], 0, 1);
	$akum_gross += $gross;
	//echo "Tax awal ".$tax."<br>";
	//echo "rollbak ".$datefr." ahir ".$datetl." status ".$status_tax." gross ".$gross." akum ".$akum_gross."<br>";
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $empid . "' order by `datet` desc";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];
	if ($marital == "") $marital = "S";

	if (strlen($marital) == 4) $janak = strtolower(substr($marital, 3, 1)) + 0;
	elseif (strlen($marital) > 4) $janak = strtolower(substr($marital, 4, 1)) + 0;

	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;

	$year_hire = substr($hiredate, 0, 4);
	$year_process = substr($datetl, 0, 4);
	$month_hire = substr($hiredate, 5, 2) + 0;

	//echo "rollback monthprocess ".$month_process." hire ".$hiredate."<br>";	
	if ($year_hire == $year_process) $scalemonth = ($month_process - $month_hire) + 1;
	else $scalemonth = $month_process;

	//echo "scale month ".$scalemonth."<br>";

	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$date_parama' AND `datetl`>='$date_parama'";
	$mysql = sql_query($query);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);

	// Maksimal jumlah tanggungan
	$maxa = intval($r3['maxnumdep']);
	if ($dependent > $maxa) $tdependent = $maxa;
	else $tdependent = $dependent;

	// Menghitung PTKP WP Sendiri
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];
		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;
		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];


	$bjabatan = round($akum_gross * ($posalw / 100));


	//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
	if ($year_hire == $year_process) $D_Hire = 13 - intval($month_hire);
	else if ($year_process > $year_hire) $D_Hire = 12;

	list($vY, $vM, $vD) = explode("-", $r["hiredate"]);

	if ($year_process == $vY) {
		$calc_periode = (12 - ($vM - 1));
		$calc_pembagi = intval(substr($datetl, 5, 2)) - ($vM - 1);
	} else {
		$calc_periode = 12;
		$calc_pembagi = intval(substr($datetl, 5, 2));
	}


	$year_resign = substr($resigndate, 0, 4);
	$year_process = substr($datefr, 0, 4);
	$month_resign = substr($resigndate, 5, 2);

	if ($year_resign == $year_process) {
		$D_Resign = 12 - intval($month_resign);
	} elseif ($year_process != $year_resign) {
		$D_Resign = 0;
	}

	if ($resigndate >= $datefr && $resigndate <= $datetl) {
		list($vY, $vM, $vD) = explode("-", $resigndate);

		if (intval(substr($resigndate, 8, 2)) <= 15) {
			$xminperiode = 0;
		} else {
			$xminperiode = 1;
		}
	} else {
		$xminperiode = 0;
	}

	$inc = 0;

	if (($calc_pembagi - $xminperiode) == 0) {
		$x_periode = (30 * $calc_periode) / (30 * 1);
	} else {
		$x_periode = (30 * $calc_periode) / (30 * ($calc_pembagi - $xminperiode));
	}

	$priode = $calc_pembagi - $xminperiode;

	if ($bjabatan > (floatval($r3['mposalwamo']) * $priode)) $bjabatan = floatval($r3['mposalwamo']) * $priode;

	$ptkp = round($ptkpwp + $tanak + $tistri); // Menghitung PTKP

	$deduction = $bjabatan + $jht1;

	$annualinc = $akum_gross - $deduction;
	/*echo "bjabatan " . $bjabatan . "<br>";
	echo "deduction " . $deduction . "=" . $bjabatan . "+" . $jht1 . "<br>";
	echo "gross " . $annualinc . "=" . $akum_gross . "-" . $deduction . "<br>";*/

	$annual_income_rol = round($annualinc) * ($x_periode);
	//echo "annual income " . $annual_income_rol . "=round(" . $annualinc . ") * (" . $x_periode . ")<br>";

	//echo "rollback PTKP =" . $ptkp . "<br>";






	$pkp = round($annual_income_rol - $ptkp); // Menghitung PKP
	$pkp = intval($pkp / 1000) * 1000;

	$pkp_mirror = $pkp;

	//echo "PKP " . $pkp_mirror . "<br>";
	$status_tax = $status_tax = "" ? 1 : $status_tax;

	if ($status_tax == 1) {
		//Gross
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) {
				break;
			} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
				$ypph = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
				//echo "2 ".$ypph."=round((".$pkp_mirror ."* (".$r3['percrate' . $t] ."/ 100))) + ".$ypph."<br>";
			} else {
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;
				//echo"3 ".$ypph."=round((".$r3['rate' . $t . 'limit'] ."* (".$r3['percrate' . $t] ."/ 100))) + ".$ypph."<br>";
			}
			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];

			//echo "kurangi ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate' . $t . 'limit']."<br><br>";
		}
	} elseif ($status_tax == 3) {
		//Nett
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) break;
			else if ($r3['rate' . $t . 'limit'] >= $pkp_mirror)
				$ypph = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
			else
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;

			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
		}
	} elseif ($status_tax == 2) {
		//Gross Up
		$nilai_awal = 0;
		$temp_mid = 0;
		$temp_limit = 0;
		$rate_awal = 0;

		for ($t = 1; $t <= 4; $t++) {
			$limit = $r3['rate' . $t . 'limit'];
			$perce = $r3['percrate' . $t];
			$mid = ($limit -	$temp_limit) * ($perce / 100);
			$nilai_akhir = $limit - $mid;
			$rate_akhir = $nilai_akhir - $temp_mid;

			if ($t == 4) {
				if ($pkp_mirror > $nilai_awal)
					$ypph = round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
			} else {
				if ($pkp_mirror >= $nilai_awal && $pkp <= $rate_akhir)
					$ypph = round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
			}

			$rate_awal = $rate_akhir;
			$temp_limit = $limit;
			$temp_mid += $mid;
			$nilai_awal = $limit - $mid;
		}
	}

	//echo "2010 pp ".$ypph."<br>";
	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);

		$ypph = round(($row['percnonnpwp'] / 100) * $ypph);
	} //endif npwp

	$pph21monthly = round($ypph  * ((30 * ($calc_pembagi - $xminperiode)) / ($calc_periode * 30)));


	list($y2, $m2, $d2) = explode("-", $datetl);
	$acum_tax = 0;
	if ($m2 > 1) {
		for ($n = ($m2 - 1); $n >= 1; $n--) {
			$dt12 = date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y2));
			$acum_tax += $arr_tax_prev_accum[$empid][$dt12];
			break;
		}
	}

	//echo "tax " . $datetl . " adalah " . $pph21monthly . " DARI " . $ypph  . "* ((30 * (" . $calc_pembagi . "-" . $xminperiode . ")) / (" . $calc_periode . "* 30)));<br>";

	$pphpaid = $pph21monthly - $acum_tax;
	$arr_tax_prev_accum[$empid][$datetl] = $pphpaid; //simpan di memory

	//echo "awal pphpaid ".$plus_tax_prev."<br>";

	//echo "pphpaid " . $datetl . " adalah " . $pph21monthly . " - " . $acum_tax . "=" . $pphpaid . "<br>";

	$taxprev1 += $tax;


	//if($datetl<='2016-02-15'){
	$lebihpajak1 = $pph21monthly - $taxprev1;

	//echo " lebih pajak " . $lebihpajak1 . " DARI " . $pph21monthly . "-" . $taxprev1 . "<br>";
	//}


	list($yearr, $monthr, $dayr) = explode("-", $datetl);
	//agar process pajak thr sama maka ada input manual pajak 10 Juni 2016
	$query = "SELECT * FROM `tbpayrevisitax` WHERE `empid`='" . $r['empid'] . "' AND `month`='" . intval($monthr) . "' AND
                         `year`='$yearr' AND `processpay`='1'";



	$revtax = 0;
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	$mintax = decrypt($row['mintax']);
	$plustax = decrypt($row['plustax']);
	if ($mintax > '0') {
		$revtax = "-" . $mintax;
	}
	if ($plustax > '0') {
		$revtax = $plustax;
	}
	$pphpaid_rollback = $pph21monthly + $revtax;
	//-----------------------------------------------------end tambahan 10 juni 2016

	//echo "rollback Finish <br><br>";
}


function Bonus()
{
	global $inctx;
	global $incth;
	global $inctxth;
	global $dectx;
	global $decun;
	global $r;
	global $r2;
	global $h;
	global $i;
	global $amount;
	global $desc;
	global $datepicker;
	global $datepicker2;
	global $notwork;
	global $companyids;
	global $periode_bonus;
	global $ammount_bonus;
	global $datewp;


	$ammount_bonus = 0;
	$desc[$h] = $r2['desc' . $i];


	if (floatval(decrypt($r2["amount" . $i])) > 0)
		$amount[$h] = floatval(decrypt($r2['amount' . $i]));
	else {
		$query = "SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='" . $r["paybonusid"] . "' AND `datefr` between '$datepicker' AND
                '$datepicker2' AND `companyid`='$companyids'";



		$exec = sql_query($query);
		$r3 = sql_fetch_array($exec, MYSQLI_ASSOC);

		$opsi = $r3["opsi"];
		$based = $r3["based"];
		$datepay = $r3['datefr'];
		$datewp = $r3["datefr"];

		//list($y, $m, $d)=explode("-", $r["hiredate"]);
		//$minPeriode=date("Y-m-d", mktime(0, 0, 0, $m + 12, $d, $y));

		list($thn1, $bln1, $tgl1) = explode("-", $datepay);
		list($thn2, $bln2, $tgl2) = explode("-", $r["hiredate"]);
		$selisihbulan = strtotime($datepay) - strtotime($r["hiredate"]);

		//echo " tgl proses ".$datepay."=".strtotime($datepay)." - Tgl hire ".$r["hiredate"]."=".strtotime($r["hiredate"])." selisih ".$selisihbulan."<br>";
		$month = number_format(($selisihbulan / 86400) / 365, 1);



		//echo $month .">". $datepicker2."<br>";
		//if($minPeriode < $datepicker2) {			
		if ($month >= 1) {
			$bonus = salary(1);
			$bonus += title_allowance(1);
			$bonus += family_allowance(1);
			$bonus += fungsional_allowance(1);
			$bonus += Port_Off_Allowance(1);

			$amount[1] = salary(1);
			$amount[2] = title_allowance(1);
			$amount[3] = fungsional_allowance(1);
			$amount[4] = family_allowance(1);
			$amount[5] = Port_Off_Allowance(1);

			//echo "kary >1tahun ".$bonus."<br>";
			//echo "2485 FGC salary ".salary(1)." title ".title_allowance(1)." family ".family_allowance(1)." fungsional ".fungsional_allowance(1)." port ".Port_Off_Allowance(1)."<br>";

			//echo "2487 FGC hasil ".$thr."=".$thr ."*". $multiple."<br>";			
		} else {
			// Jika karyawan di bawah 1 tahun maka mendapatkan perhitungan prorate
			// Dan apabila karyawan dibawah 1 bulan tidak mendapatkan bonus
			//echo "kary <1tahun ".$bonus."<br>";
			$minPeriode = date("Y-m-d", mktime(0, 0, 0, $m + 1, $d, $y));
			//echo "tgl masuk ".$r["hiredate"]." minperiode ".$minPeriode ."<= Tanggal ahir process ". $datepay."<br>";

			if ($minPeriode <= $datepay) {

				$bonus = salary(1);
				$bonus += title_allowance(1);
				$bonus += family_allowance(1);
				$bonus += fungsional_allowance(1);
				$bonus += Port_Off_Allowance(1);

				//echo "masuk ".$bonus."<br>";
				$amount[1] = salary(1);
				$amount[2] = title_allowance(1);
				$amount[3] = fungsional_allowance(1);
				$amount[4] = family_allowance(1);
				$amount[5] = Port_Off_Allowance(1);

				$month = 0;
				//abs( gregoriantojd( $bln1, $tgl1, $thn1 ) - gregoriantojd( $bln2, $tgl2, $thn2 ));
				list($thn1, $bln1, $tgl1) = explode("-", $datepay);
				list($thn2, $bln2, $tgl2) = explode("-", $r["hiredate"]);
				$selisihbulan = strtotime($datepay) - strtotime($r["hiredate"]);
				$month = number_format(($selisihbulan / 86400) / 365, 1);

				if ($month >= 0.3) {
					$bonus = $bonus * $month;
					//echo "hitung bonus ".$bonus."=".$bonus ."*". $month."<br>";			
				} else {
					$bonus = 0;
				}
				//echo "nilai bonus ".$bonus."<br>";
			} else {
				$bonus = 0;
			}
		}

		//lalu cek ke appraisal untuk nilainya
		$month = $r3['month'];
		$year = $r3['year'];

		$query = "select * from `tbaprcompa` where `empid`='" . $r['empid'] . "' and `month`='$month' and `year`='$year'";


		$exec1 = sql_query($query);
		$r4 = sql_fetch_array($exec1, MYSQLI_ASSOC);

		$S_grade		=	"SELECT * FROM `tbaprparamconca` WHERE `low_value`<=" . $r4['score'] . " AND `height_value`>=" . $r4['score'] . "";
		$Q_grade		=	sql_query($S_grade);
		$D_grade		=	sql_fetch_array($Q_grade, MYSQLI_ASSOC);
		$GRADE			=	$D_grade['rating'];



		$ammount_bonus = $bonus * ($r3['persentase' . $GRADE] / 100);

		//echo " hasilnya ".$r3['persentaseB']."--".$ammount_bonus."=".$bonus ."* (".$r3['persentase'.$GRADE]."/100)<br>";				

		//} // $length >= 1 && $r3["monthpay"] == substr($datepicker2, 5, 2) + 0
		//} // $opsi == 0

		//if($bonus != 0)  $periode_bonus=substr($datepicker2, 0, 7) . "-01";
		$datenow1 = date('Y-m-d');
		if ($ammount_bonus != 0)  $periode_bonus = substr($datenow1, 0, 7) . "-01";

		$amount[$h] = $ammount_bonus;

		// echo "3090 bonus ".$ammount_bonus."<br>";
	} // floatval(decrypt($r2["amount" . $i])) > 0

	getTxnThnD($amount[$h]);
}




function fee13()
{
	global $inctx;
	global $incth;
	global $inctxth;
	global $dectx;
	global $decun;
	global $h;
	global $i;
	global $r;
	global $r2;
	global $amount;
	global $desc;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $upah_pokok;

	$desc[$h] = $r2['desc' . $i];


	$length = floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));

	if (floatval($r2["amount" . $i]) > 0) {
		if ($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12)) $amount[$h] = floatval(decrypt($r2["amount" . $i]));
		else $amount[$h] = 0;
	} else {
		if ($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12)) $amount[$h] = getAllowance();
		else $amount[$h] = 0;
	}

	getTxnThnD($amount[$h]);
}



function getTxnThnD($summary)
{
	global $inctx;
	global $incth;
	global $inctxth;
	global $dectx;
	global $decun;
	global $desc;
	global $jminus;
	global $salary;
	global $fieldhist;
	global $r2;
	global $r;
	global $i;
	global $tblhist;
	global $h;
	global $ptdarr;
	global $thtIuran;

	$parr = substr($r2['parr'], $i, 1);
	$taxarr = substr($r2['taxarr'], $i, 1);
	$tdarr = substr($r2['tdarr'], $i, 1);
	$tharr = substr($r2['tharr'], $i, 1);
	$disparr = substr($r2['disparr'], $i, 1);

	// echo "2647 DESC getTxnThnD ".$desc[$h]." Nilai ".$summary."<br>";
	if ($taxarr == "c" && $tharr == "c") {
		$inctxth += $summary;
		// echo "2650 income ".$h."==".$summary." hasil ".$inctxth."<br><br>";
	} elseif ($taxarr == "c" && $tharr != "c") {
		$inctxth += $summary;
		// $inctx+=$summary;		
		// echo "2654 income ".$h."==".$summary." hasil ".$inctxth."<br><br>";
	}


	if ($taxarr == "c" && $tdarr == "c") {
		$dectx += $summary;
		// echo "2660 ".$h."==".$summary." hasil ".$dectx."<br><br>";
	} elseif ($taxarr != "c" && $tdarr == "c") {
		// echo "2799 cek lah ".$taxarr ."!= c && ".$tdarr."==c<br>";
		$decun += $summary;
		// echo "2664 ".$h."==".$summary." hasil ".$decun."<br><br>";
	}

	if ($tdarr == "c") {
		$ptdarr .= "c";
		$thtIuran += $summary;
	} else {
		$ptdarr .= "u";
	}
}


function loan()
{
	global $desc;
	global $amount;
	global $r;
	global $r2;
	global $r3;
	global $h;
	global $descP;
	global $inctx;
	global $incth;
	global $inctxth;
	global $dectx;
	global $decun;
	global $FROM_date;
	global $FROM_month;
	global $FROM_years;
	global $to_date;
	global $to_month;
	global $to_years;
	global $keico_username;
	global $now;
	global $salary;
	global $datepicker;
	global $datepicker2;
	global $tblhist;
	global $fieldhist;
	global $display;

	$descloan = "";
	$query = "SELECT `loantype`, `payamnt`,`principle`, `letternum`,`payseq` FROM `tbpayloantrka` WHERE `empid`='" . $r['empid'] . "' and
		        `processed`='c' AND (`dtofpay` BETWEEN '$datepicker' AND '$datepicker2') order by `loantype`, `dtofpay` asc";

	// echo "loan ".$query."<br>";
	$mysql3 = sql_query($query);
	while ($r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC)) {
		if ($descloan != $r3['loantype']) {
			$h++;

			$desc[$h] = $r3['loantype'] . " " . $r3['payseq'];

			//$amount[$h]=floatval(decrypt($r3['payamnt']));
			$amount[$h] = floatval(decrypt($r3['payamnt']));
			$descloan = $r3['loantype'] . " " . $r3['payseq'];
			$descP .= "-";
			$display .= "c";
		} // $descloan != $r3['loantype']
	} // while ($r3=sql_fetch_array($mysql3,MYSQLI_ASSOC))
}



function Pembulatan1000($angka, $rounding)
{
	$kelipatan = $rounding;
	if ($angka != 0) $sisa = $angka % $kelipatan;
	else $sisa = 0;

	$hasilBulat = floor($angka - $sisa);

	return $hasilBulat;
}


function reimburse()
{
	global $r;
	global $datepicker;
	global $datepicker2;
	global $h;
	global $desc;
	global $amount;
	global $descP;
	global $display;
	global $ptdarr;

	$WHERE = "";
	$WHERE2 = " ";

	$statement = "";
	$query = "SELECT `stmnt`, `ttl_amount`, `empid`, `date_treat`, `approved`, `processed` FROM `tbpayreimbursea` WHERE
                `empid` = '" . $r["empid"] . "' AND (`date_treat` BETWEEN '$datepicker' AND '$datepicker2') AND `approved`='c'
                ORDER BY `stmnt` ASC";
	$exec = sql_query($query);
	while ($row = sql_fetch_array($exec, MYSQLI_ASSOC)) {
		if (!empty($row['stmnt'])) {
			if (strtolower($statement) != strtolower($row['stmnt'])) {
				$h++;

				$desc[$h] = "Reimburse " . ucfirst($row['stmnt']);
				$amount[$h] += $row['ttl_amount'];
				$descP .= "-";
				$display .= "c";
				$ptdarr .= "u";
				$statement = $row['stmnt'];
			} else $amount[$h] += $row['ttl_amount'];

			if (strtolower($row["processed"]) == 'u') {
				$query = "UPDATE `tbpayreimbursea` SET `processed` = 'c',	`date_pay` = '$datepicker2' WHERE `processed`='u'";
				sql_query($query);
			}
		} // !empty($row['stmnt'])
	} // while($row=sql_fetch_array($exec,MYSQLI_ASSOC))
}

function thr($empid, $empcatid, $datefr, $datetl, $salary, $pembagi, $groupthr, $username)
{
	
	global $r;	
	global $datewp;
	global $mk_inmonth_thr;
	global $mk_inyear_thr;
	global $ammount_thr;
	global $datepay;
	global $pengali;
	global $masa_kerja_thr;
	global $max_wp_phl;
	global $jml_upah;
	global $salarynew;
	global $grade;	
	global $basicsalary;
	global $empstsidx;
	global $pointofdatex;
	global $process;
	
	$ammount_thr = 0;
	$max_wp_phl=0;
	// echo "4316=>".$pembagi."<br/>";
	if ($empcatid!= '3,Harian Lepas'){
		GetSalaryByDate($empid, $empcatid, $datetl);	
	}
	// echo "4315=>".$pembagi."<br/>";
	$salary = $salarynew;
	//echo "4277 salaryb ".$empid." ".$salary." - ".$ammount_thr." proces ".$process."<br>";
	//echo "basic sal ".$basicsalary." grade ".$grade." salanew ".$salarynew."<br>";
	//echo "THR ".$empid ." EMPCATID ".$empcatid." Start ".$datefr." end ".$datetl." Salary ".$salary." Pembagi ".$pembagi." level ".$groupthr." username ".$username."<br>";
	$query = "SELECT * FROM `tbpaythra` inner join `tbpaymultithra` on `tbpaymultithra`.`thrgrp`=`tbpaythra`.`thrgrp` WHERE `tbpaythra`.`thrgrp`='" . $r["paythrid"] . "' AND (`tbpaymultithra`.`datepay` BETWEEN '$datefr' AND '$datetl')
		        ORDER BY `tbpaythra`.`thrgrp` ASC";

	//echo "4266==>".$query."<br>";
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);

	$datewp = $row["datewp"]; //untuk hitung pajaknya, karena datpay sudah dipakai	
	$datepay = $row["datepay"]; //hitung masa kerja berapa lama kerja
	$opsi=$row['fixthr'];

	if ($empcatid== '3,Harian Lepas'){
		masakerja_thr($r["hiredate"],$datepay);
	}else{
		masakerja_thr($r["pointofdate"],$datepay);
	}
	
	
	if ($mk_inyear_thr>0){
		$masa_kerja_thr=$mk_inyear_thr." Tahun, ".$mk_inmonth_thr." Bulan";
	}else{
		$masa_kerja_thr=$mk_inmonth_thr." Bulan";
	}
	$wp_bulan=$mk_inyear_thr * 12; //lalu hitung ke jumlah bulan
	$wp_bulan+=$mk_inmonth_thr;

	//echo "4283 masuk kerja ".$r['hiredate']." lama kerja ".$wp_bulan."<br>";//die;

	if ($opsi == "c") {
		//echo "4308 "."<br/>";
		$ammount_thr = decrypt($row["fixamount"]);
	}else {
		for ($t = 1; $t <= 15; $t++) {
			//echo "datepay ".$row['datepay']." cek ".$wp_bulan.">=".$row['fromdate'.$t] ." && ".$wp_bulan."<=".$row['enddate'.$t]."<br>";
			if ($wp_bulan>=$row['fromdate'.$t] && $wp_bulan<=$row['enddate'.$t] ){
				//echo "MASUKKKKKKKKKK ".$wp_bulan.">=".$row['fromdate'.$t] ." && ".$wp_bulan."<=".$row['enddate'.$t]."<br>";
				$multiply=$row['multiply'.$t];				
				break;
			}			
		}

		//echo "MULTI ".$multiply."<br>";//die;
		if ($multiply=="p"){
			$pengali=$wp_bulan/12;
			//$salary=$salary*$pengali;
			//echo "masuk1 ".$salary."<br>";
		}elseif ($multiply!="p" && $multiply>=1){
			$pengali=$multiply;		
		}else{
			$pengali=0;
			//echo "masuk2<br>";
		}

		if ($empcatid== '3,Harian Lepas'){
			$max_wp_phl=21;//maximal 21 bulan
			$div_salary=pembulatan100(round($salary/$pembagi));
			echo "div sal ".$div_salary."=".$salary."/".$pembagi."<br>";
			//echo "badning ".$wp_bulan.">=".$max_wp_phl."<br>";

			if($pengali!=''){
				echo "if (".$wp_bulan.">=".$max_wp_phl."){ <br/>";
				if ($wp_bulan>=$max_wp_phl){
					$wp_bulan=$max_wp_phl;
					//echo "masuk max <br>";
				}
				$ammount_thr=$div_salary*$wp_bulan;
			}
			
			echo "salary ".$ammount_thr."=".$div_salary."*".$wp_bulan."<br>";
			//$ammount_thr=round($salary * $pengali,0);	

			//echo "hasilahir ".$ammount_thr."=round(".$salary ."*". $pengali.",0)<br>";
		}else{
			$ammount_thr=round($salary * $pengali,0);	
		}
		
		echo "4354 thr ".$ammount_thr."=".$salary." * ".$pengali."<br>";
	}
	//echo "4355 nilai THR ".$empid." ".$ammount_thr."<br>";
	//setelah dapat nilai thr maka hitung pph21

}

function getAllowance($str = 0)
{
	global $r;
	global $amount;
	global $temp_functallw;
	global $temp_portoffallw;
	global $upahsgl;
	global $r2;
	global $datepicker;
	global $datepicker2;
	global $basicsalary;
	global $transporthh;
	global $carallwhh;
	global $commallwhh;

	$tot_sum = 0;

	/*$query="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='" . $r["paygrpid"] . "'";	
    $exec=sql_query($query);
    $row=sql_fetch_array($exec,MYSQLI_ASSOC);

    for($i = 1; $i <= 50; $i++){
        $desc=strtolower($row["desc" . $i]);
        if($desc == "base salary" || $desc == "basic salary" || $desc == "salary" || $desc == "upah") $tot_sum+=$amount[$i];
        elseif(strtolower(substr($row["starr"], $i, 1)) == "n") $tot_sum+=$amount[$i];
    }*/


	/*if($datepicker <= $r["hiredate"] && $datepicker2 >= $r["hiredate"]){//prorata
		//tidak diambil karena memakai gaji pul (untuk upah)
		echo "masuk";
	}else{*/

	$tot_sum = $basicsalary + $transporthh + $carallwhh + $commallwhh; //upahnya MBSS		
	$upahsgl = $tot_sum;
	//}
	return $tot_sum;
}

function tax_gaji_thr()
{
	global $inctxth;
	global $dectx;
	global $decun;
	global $salary;
	global $process;
	global $h;
	global $desc;
	global $separate_slip;
	global $incth;
	global $tblhist;
	global $FROM_date;
	global $FROM_month;
	global $FROM_years;
	global $datepicker2;
	global $start1_daily;
	global $datepicker;
	global $fieldhist;
	global $leveltrk;
	global $r2;
	global $i;
	global $to_month;
	global $flagthr;
	global $amount;
	global $ranges;
	global $inctx;
	global $r;
	global $r3;
	global $to_date;
	global $to_years;
	global $periode_bonus;
	global $title_allowance;
	global $ammount_thr;


	//nulai thr ditambah dengan income dibulan sebelumnya
	//keluarkan pajaknya
	$total_salary_prev = 0;
	$salarynthr = 0;
	//lalu cek income bulan terakir
	$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `processpay`='sly' order by `datetl` desc limit 1";
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	$total_salary_prev = floatval(decrypt($row['incometxth']));

	//cek bulan thr ini bulan apa
	list($y, $m, $d) = explode("-", $row['datetl']);
	$monthlast = intval($m);
	$pengali = 12 - $monthlast;

	//total dari last month sampai desember
	$total_salary_dec = ($total_salary_prev / $monthlast) * $pengali;

	////echo $total_salary_dec."=(".$total_salary_prev."/".$monthlast.") * ".$pengali."<br>";

	//maka salary + THR
	$salarynthr = $ammount_thr + $total_salary_prev + $total_salary_dec;


	//echo $query."==".$salarynthr."<br>";exit;

	//baru hitung thr aja
	//keluarkan pajaknya
	//nilai B

	//kemudian kurangi A-b
	//lalu pajaknya di grossup



}

function Akumulasi_Pendapatan_THR()
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $brutopph;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $taxid;
	global $process;
	global $inctxth_x;
	global $salry_thr;
	global $datewp;
	global $ammount_thr;


	$status_tax = substr($r['taxmethodid'], 0, 1);
	$inctxth_x = $inctxth;
	$month_now = $to_month + 0;
	$binctxth = 0;
	$bjabatan = 0;
	$bincth = 0;
	$mpph = 0;
	$bdectx = 0;
	$bbjabatan = 0;
	$ptkpwp = 0;
	$tsa = 0;
	$jstk = 0;
	$ptkptunjangan = 0;
	$pkp = 0;
	$ypph = 0;
	$bruto = 0;
	$brutonml = 0;
	$jistri = 0;
	$dependent = 0;
	$ptkp = 0;
	$pkpnormal = 0;
	$ynpph = 0;
	$janak = 0;
	$bTpph21monthly = 0;
	$binctx = 0;
	$intulang = 0;


	// Ambil data-data bulan sebelumnya pada tahun yang berjalan
	list($y, $m, $d) = explode("-", $datepicker2);
	$m += 0;
	$btax = 0;
	$binc = 0;
	$bdecun = 0;
	$bdectx = 0;
	$jht1 = 0;
	$jht2 = 0;
	$jht3 = 0;
	$jht4 = 0;
	$bonus = 0;
	$thr = 0;

	if ($m > 1) {
		// JHT 2% dan pensiun
		$arr2 = array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]", "jht & pensiun");

		$bloop = 3;
		for ($n = ($m - 1); $n >= 1; $n--) {
			$intulang++;
			// $dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
			// $dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));


			//cek ke tabel 
			GetCuttOFF($y, $n, '1');

			// echo "cek tgl ".$dt1."-".$dt2."<br>";
			//cek dulu di tabel lockprocessa
			$query = "select count(category) as total from `tbpaylockprocessa` where `datefr`='$cut1' AND
                         `datetl`='$cut2' AND `process`='1'";
			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);
			// echo "cek lock payroll ".$query."<br>";
			if ($row['total'] >= 1) {
				$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$cut1' AND
							 `datetl`='$cut2' AND `processpay`='sly'";
				// echo "  MASUK     3725 ". $query."<br>";			 
				$exec = sql_query($query);
				$row = sql_fetch_array($exec, MYSQLI_ASSOC);

				$binc += floatval(decrypt($row['incometxth']));


				// echo "2777 ".$query."<br>";
				// echo "incomtxth ".floatval(decrypt($row['incometxth']))." total Income ".$binc."<br>";
				// Apabila pajak bulan lalu ke-n lebih besar dari bulan lalu            
				//if($bloop != 0 && $btax < floatval(decrypt($row['pph21monthly'])))
				$btax += floatval(decrypt($row['pph21paid']));

				$bdecun += floatval(decrypt($row['deducatx']));

				// echo "pajak ".floatval(decrypt($row['pph21paid']))." total ".$btax."<br>";
				// echo "jht ".floatval(decrypt($row['deducatx']))." total ".$bdecun."<br><br>";
				for ($j = 1; $j <= 50; $j++) {
					$value = floatval(decrypt($row['amount' . $j]));
					if (array_search(strtolower($row['desc' . $j]), $arr2) > 0) {
						$dectx += $value;
						$jht2 += $value;
					}
				}
				$bloop--;
			}
		} // for ($n=($m - 1); $n >= 1; $n--)
	} // $m > 1

	// echo "<br>";	
	//1. Hitung Gaji dan THR lalu hitung total pajak setahun tanpa thr
	//Gros salary total last	
	//lalu next month sampai bulan des
	//cari nexyt month dengan melihat thr ini dibayarkan dibulan apa?
	if ($datewp <> '') {
		list($y, $m, $d) = explode("-", $datewp);
		$nextlast = (12 - $m);
	}
	$salnextlast = ($binc / ($intulang)) * $nextlast;
	$grossalbonthr = $binc + $salnextlast; //dalam setahun

	/* echo "gross (jan-mei) ".$binc."<br>";
	 echo "gros salary (jun-des ".$salnextlast." dari ".$binc."/(".$intulang."-1))*".$nextlast."<br>";
	 echo "gros salary (bonus+thr) ".$grossalbonthr." = ".$binc."+".$salnextlast."<br>";*/
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet` desc";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];
	if ($marital == "") $marital = "1,S0";
	if (strlen($marital) == 4) $janak = strtolower(substr($marital, 3, 1)) + 0;
	elseif (strlen($marital) > 4) $janak = strtolower(substr($marital, 4, 1)) + 0;
	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;
	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$mysql = sql_query($query);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);
	$maxa = intval($r3['maxnumdep']);
	if ($dependent > $maxa) $tdependent = $maxa;
	else $tdependent = $dependent;
	// Menghitung PTKP WP Sendiri
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];
		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;
		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];
	$bjabatan = round($grossalbonthr * ($posalw / 100));
	if ($bjabatan > (floatval($r3['mposalwamo']) * 12)) $bjabatan = floatval($r3['mposalwamo']) * 12;

	// echo "B.Jabatan ".$bjabatan."<br>";
	//end biaya jabatan
	$grosminjabatan = $grossalbonthr - $bjabatan;

	//lalu cari jht2%
	$jhta = $bdecun + ($bdecun / ($intulang)) * $nextlast;
	// echo "jhta ".$jhta."<br>";
	$brutoa = $grosminjabatan - $jhta;
	// echo "bruto a ".$brutoa."<br>";

	$ptkp = round($ptkpwp + $tanak + $tistri); // Menghitung PTKP		
	$pkpa = round($brutoa - $ptkp); // Menghitung PKP	
	$pkpa = intval($pkpa / 1000) * 1000;

	$yppha = 0;
	$pkp_mirror = $pkpa;
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	for ($t = 1; $t <= 5; $t++) {
		if ($pkp_mirror <= 0) {
			break;
		} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
			$yppha = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $yppha;
		} else {
			$yppha = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $yppha;
		}
		$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
	}

	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$yppha = round(($row['percnonnpwp'] / 100) * $yppha);
	} //endif npwp
	// echo "Total Pajak 1 Tahun A ".$yppha."<br><br>";
	//2. GROSS salary jan-des ditambah nilai thr untuk mendapatkan tunjangan pajaknya	
	$grosssalthrb = $grossalbonthr + $ammount_thr;
	/*echo "Nilai THR B =".$ammount_thr."<br>";
	 echo "Gross B -->".$grosssalthrb."=".$grossalbonthr."+".$ammount_thr."<br>";*/
	//lalu cari biaya jabatan seperti diatas	
	$bjabatanb = round($grosssalthrb * ($posalw / 100));
	// echo "B. Jabatan B =".$bjabatanb."<br>";
	if ($bjabatanb > (floatval($r3['mposalwamo']) * 12)) $bjabatanb = floatval($r3['mposalwamo']) * 12;
	$grosminjabatanb = $grosssalthrb - $bjabatanb;

	//lalu cari jht2%	
	$brutob = $grosminjabatanb - $jhta;

	// echo "bruto B =".$brutob."=".$grosminjabatanb."-".$jhta."<br>";	
	$pkpb = round($brutob - $ptkp); // Menghitung PKP	
	$pkpb = intval($pkpb / 1000) * 1000;
	// echo "pkpb =".$pkpb."=round(".$brutob ."-". $ptkp."<br>"; // Menghitung PKP	
	$ypphb = 0;
	$pkp_mirror = $pkpb;
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	for ($t = 1; $t <= 5; $t++) {
		if ($pkp_mirror <= 0) {
			break;
		} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
			$ypphb = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypphb;
		} else {
			$ypphb = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypphb;
		}
		$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
	}
	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		// echo "npwp<br>";
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$ypphb = round(($row['percnonnpwp'] / 100) * $ypphb);
	} //endif npwp
	// echo "Total Pajak 1 Tahun B ".$ypphb."<br>";
	$tunj_tax = $ypphb - $yppha;

	//echo "Tunj pajak " . $tunj_tax . "<br>";

	//3. Sekarang baru hitung pajaknya thr ditamah dengan tunj pajaknya
	$grosssalthrc = $grossalbonthr + $ammount_thr + $tunj_tax;

	// echo "<br> Gros salary bonus thr ".$grosssalthrc." = ".$grossalbonthr."+".$ammount_thr."+".$tunj_tax."<br>";
	//lalu cari biaya jabatan seperti diatas	
	$bjabatanc = round($grosssalthrc * ($posalw / 100));
	if ($bjabatanc > (floatval($r3['mposalwamo']) * 12)) $bjabatanc = floatval($r3['mposalwamo']) * 12;

	// echo "B jabatan c= ".$bjabatanc."<br>";

	$grosminjabatanc = $grosssalthrc - $bjabatanc;

	// echo "gros-jabatan= ".$grosminjabatanc."<br>";
	//lalu cari jht2%	
	$brutoc = $grosminjabatanc - $jhta;

	// echo "bruto c = ".$brutoc."=".$grosminjabatanc."-".$jhta."<br>";
	$pkpc = round($brutoc - $ptkp); // Menghitung PKP	
	$pkpc = intval($pkpc / 1000) * 1000;

	// echo "PKP ".$pkpc."=round(".$brutoc ."-". $ptkp.")<br>";
	$ypphc = 0;
	$pkp_mirror = $pkpc;
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	for ($t = 1; $t <= 5; $t++) {
		if ($pkp_mirror <= 0) {
			break;
		} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
			$ypphc = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypphc;
		} else {
			$ypphc = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypphc;
		}
		$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
	}

	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$ypphc = round(($row['percnonnpwp'] / 100) * $ypphc);
	} //endif npwp

	$hasil_tax = $ypphc - $yppha;

	list($yearr, $monthr, $dayr) = explode("-", $datepicker2);

	//agar process pajak thr sama maka ada input manual pajak 10 Juni 2016
	$query = "SELECT * FROM `tbpayrevisitax` WHERE `empid`='" . $r['empid'] . "' AND `month`='" . intval($monthr) . "' AND
                         `year`='$yearr' AND `processpay`='2'";

	$revtax = 0;
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	$mintax = decrypt($row['mintax']);
	$plustax = decrypt($row['plustax']);
	if ($mintax > '0') {
		$revtax = "-" . $mintax;
	}
	if ($plustax > '0') {
		$revtax = $plustax;
	}

	$hasil_tax = $hasil_tax + $revtax;
	//-------------------------------------------------end tambahan 10 Juni 2016
	// echo "Pajaknya ".$hasil_tax." dari ".$hasil_tax."-".$revtax."<br>";
	$h++;
	$desc[$h] = "THR Tax";
	$amount[$h] = $hasil_tax;
}
function Akumulasi_GrossUp_THR($allwTax = 0, $notacum = 0)
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $brutopph;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $loop;
	global $incpph;
	global $binc;
	global $btax;
	global $FINPROC;
	global $bpphpaid;
	global $pphdiff;
	global $bjabatan2;
	global $ypph2;
	global $pph21bonus;
	global $taxid;
	global $salry_thr;


	$incpph = $ypph;

	//echo "3848 TUNJ PPH ".$r['empid']."--".$incpph."<br>";
	//echo "tunjangan pphp ".$incpph."<br>";	
	$status_tax = substr($r['taxmethodid'], 0, 1);
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet` desc";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];

	if (strlen($marital) == 4) {
		$janak = strtolower(substr($marital, 3, 1)) + 0;
	} elseif (strlen($marital) > 4) {
		$janak = strtolower(substr($marital, 4, 1)) + 0;
	}

	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;

	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$query2 = "SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$mysql = sql_query($query, $query2);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);

	// Maksimal jumlah tanggungan
	$maxa = intval($r3['maxnumdep']);

	if ($dependent > $maxa)
		$tdependent = $maxa;
	else
		$tdependent = $dependent;

	// Menghitung PTKP WP Sendiri
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];

		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;

		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];


	$periode = 12;
	// Bulan berjalan
	$MP = substr($datepicker2, 5, 2) + 0;
	if ($MP == 0) $MP = 1;
	if ($FINPROC == 0) $MP = 1;
	if ($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1;
	else $periode2 = 0;

	//untuk hitung THR
	$income = $salry_thr + $allwTax;
	$income_yearly = ($income * ($periode - $periode2)) / $MP;

	$bjabatan = round($income * ($posalw / 100));	//$income_yearly * ($posalw / 100);		


	$bjabatan2 = $inctx * ($posalw / 100);

	// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
	if ($bjabatan > (floatval($r3['yposalwamo']) * 12)) {
		$bjabatan = floatval($r3['yposalwamo']) * 12;
	}

	// Penghitungan Gross Up
	// Income saat ini + pph 21 bulanan => Total income month		
	$incmonth = $income - $bjabatan - $bdecun; //$income_yearly - $bjabatan - $decun;

	//echo "income ".$incmonth."=".$income_yearly."-". $bjabatan ."-" .$decun."<br>";
	$brutopph = round($incmonth);

	//$annual_income=($incmonth * ($periode - $periode2)) / $MP;	;//$income_yearly;

	//echo "annualincome ".$annual_income."=".$incmonth ."* (".$periode ."-". $periode2.")) / ".$MP."<br>";//$income_yearly;

	//$annual_income2=$income_yearly + $inctx;
	$ptkp = $ptkpwp + $tanak + $tistri; // Menghitung PTKP	

	$pkp = $brutopph - $ptkp; //$incmonth - $ptkp; // Menghitung PKP
	$pkp = intval($pkp / 1000) * 1000;
	//echo "PKP ".$pkp."=".$incmonth." - ".$ptkp."<br>";

	$pkp2 = $income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP

	if ($pkp > 0) {

		// Perhitungan asli/normal
		$ypph = 0;
		$pkp_mirror = $pkp;
		//echo "pkpmiror ".$pkp."<br><br>";
		for ($t = 1; $t <= 5; $t++) {
			if ($pkp_mirror <= 0) {
				break;
			} else if ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
				$ypph = ($pkp_mirror * ($r3['percrate' . $t] / 100)) + $ypph;
				//echo "ratepajak0x ".$t."==>".$ypph."=(".$pkp_mirror." * (".$r3['percrate'.$t]." / 100)) + ".$ypph."<br><br>";
			} else {
				$ypph = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100)) + $ypph);
				//echo "ratepajak1x ".$t."==>".$ypph."=(".$r3['rate'.$t.'limit'] ."* (".$r3['percrate'.$t] ."/ 100)) + ".$ypph."<br><br>";				
			}

			$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
			//echo "hasilrate1 ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate'.$t.'limit']."<br>";	
		}
		// ========================================================

		//untuk yang NON NPWP maka perkaliannya beda
		if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2) {
			$query = sql_query("select * from `tbpayparama` where `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");
			$rnpwp = sql_fetch_array($query, MYSQLI_ASSOC);
			$ypph = round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
			$ypph2 = round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
		} //endif npwp

		if (substr($datepicker2, 5, 2) != 12) {
			$pph21monthly = round($ypph * $MP) / $periode;
			$pph21monthly2 = ($ypph2 * $MP) / $periode;

			$pph21monthly = round($pph21monthly - $pajak);
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid = $pph21monthly + $pph21bonus;
		} else {
			$pph21monthly = round($ypph2);
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid = round($pph21monthly + $pph21bonus);
		}
		//echo "Pajak ".$pphpaid."<br><br>";
		/*echo "Total Income = " . $income ."<br />";
		echo "B. Jabatan = " . $bjabatan ."<br />";
		echo "Iuran THT = " . $bdecun ."<br />";
		echo "Net Income = " . $incmonth . "<br />";	
		echo "Annual Income = " . $annual_income . "<br />";	
		echo "PTKP = " . $ptkp . "<br />";		
		echo "PKP = " . $pkp . "<br />";		
		echo "Pph Monthly = " . $ypph . "<br />";	
		echo "Pph Paid = " . $pph21monthly . "<br />";	
		echo "<br /><br />";*/

		if ($allwTax != $pph21monthly) {
			Akumulasi_GrossUp_THR($pph21monthly, 1);
		} else {
			$amount[$h] = $pph21monthly;
			if ($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) {
				//$pphdiff=$bpphpaid;
				//$pphpaid=$apph21monthly - $bpphpaid;
			}
		}
	}
}

function Akumulasi_Pendapatan_BONUS()
{
	global $r;
	global $datefr;
	global $calc_periode;
	global $FROM_years;
	global $bln;
	global $inctxth;
	global $bjabatan;
	global $taxarea;
	global $brutopph;
	global $r2;
	global $inctx;
	global $incth;
	global $fieldhist;
	global $bdecun;
	global $display;
	global $amount;
	global $binctx;
	global $binctxth;
	global $bincth;
	global $bdectx;
	global $pkp;
	global $ptkp;
	global $ptkpwp;
	global $tanakistri;
	global $bjabpph21;
	global $jstk;
	global $ypph;
	global $desc;
	global $descP;
	global $h;
	global $mpph;
	global $month_now;
	global $calc_periode;
	global $pkpnormal;
	global $pph21monthly;
	global $datepicker2;
	global $datepicker;
	global $dependent;
	global $brutonml;
	global $bjabatan;
	global $ptkptunjangan;
	global $Tpph21monthly;
	global $salary;
	global $jminus;
	global $ynpph;
	global $hiredate;
	global $flagthr;
	global $dectx;
	global $tblhist;
	global $to_month;
	global $resigndate;
	global $r3;
	global $intTX;
	global $bruto;
	global $joindate;
	global $taxarea;
	global $pphdesc;
	global $brutopph;
	global $to_years;
	global $decun;
	global $bonus;
	global $cut1;
	global $year_process;
	global $monthminus;
	global $month_process;
	global $marital;
	global $thr;
	global $annual_income;
	global $pphpaid;
	global $pajak;
	global $cut2;
	global $display;
	global $ptdarr;
	global $taxid;
	global $process;
	global $inctxth_x;
	global $salry_thr;
	global $datewp;
	global $ammount_bonus;


	$incpph = 0;
	$inctxth_x = 0;
	$status_tax = substr($r['taxmethodid'], 0, 1);
	$inctxth_x = $inctxth;
	$month_now = $to_month + 0;
	$binctxth = 0;
	$bjabatan = 0;
	$bincth = 0;
	$mpph = 0;
	$bdectx = 0;
	$bbjabatan = 0;
	$ptkpwp = 0;
	$tsa = 0;
	$jstk = 0;
	$ptkptunjangan = 0;
	$pkp = 0;
	$ypph = 0;
	$bruto = 0;
	$brutonml = 0;
	$jistri = 0;
	$dependent = 0;
	$ptkp = 0;
	$pkpnormal = 0;
	$ynpph = 0;
	$janak = 0;
	$bTpph21monthly = 0;
	$binctx = 0;
	$intulang = 0;


	// Ambil data-data bulan sebelumnya pada tahun yang berjalan
	list($y, $m, $d) = explode("-", $datepicker2);
	$m += 0;
	$btax = 0;
	$binc = 0;
	$bdecun = 0;
	$bdectx = 0;
	$jht1 = 0;
	$jht2 = 0;
	$jht3 = 0;
	$jht4 = 0;
	$bonus = 0;
	$thr = 0;


	// echo "4387 sad ".$ammount_bonus."<br>";

	if ($m > 1) {
		// JHT 2% dan pensiun
		$arr2 = array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]", "jht & pensiun");

		$bloop = 3;
		for ($n = ($m); $n >= 1; $n--) {
			$intulang++;
			//cek ke tabel 
			GetCuttOFF($y, $n, '1');


			// echo "4397 cut1 ".$cut1." cut2 ".$cut2."<br>";
			//cek dulu di tabel lockprocessa
			$query = "select count(category) as total from `tbpaylockprocessa` where `datefr`='$cut1' AND
                         `datetl`='$cut2' "; //AND `process`='1'";
			// echo "4401 ".$query."<br>";
			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);
			//echo "QQQQQQQ ".$query."<br>";

			// echo "4405 ".$row['total']."<br>";
			if ($row['total'] >= 1) {
				$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$cut1' AND
							 `datetl`='$cut2'"; // AND `processpay`='sly'";
				// echo "1377 ". $query."<br>";	

				$exec = sql_query($query);
				$row = sql_fetch_array($exec, MYSQLI_ASSOC);

				$binc += floatval(decrypt($row['incometxth']));

				// echo "4412 =>".floatval(decrypt($row['incometxth']))." cut 1=>".$cut1."== cut2 =>".$cut2." == total bin =>".$binc."<br/>";

				//echo "2777 ".$query."<br>";
				//echo "incomtxth ".floatval(decrypt($row['incometxth']))." total Income ".$binc."<br>";
				// Apabila pajak bulan lalu ke-n lebih besar dari bulan lalu            
				//if($bloop != 0 && $btax < floatval(decrypt($row['pph21monthly'])))
				$btax += floatval(decrypt($row['pph21paid']));

				$bdecun += floatval(decrypt($row['deducatx']));

				//echo "pajak ".floatval(decrypt($row['pph21paid']))." total ".$btax."<br>";
				//echo "jht ".floatval(decrypt($row['deducatx']))." total ".$bdecun."<br><br>";
				for ($j = 1; $j <= 50; $j++) {
					$value = floatval(decrypt($row['amount' . $j]));
					if (array_search(strtolower($row['desc' . $j]), $arr2) > 0) {
						$dectx += $value;
						$jht2 += $value;
					}
				}
				$bloop--;
			}
		} // for ($n=($m - 1); $n >= 1; $n--)
	} // $m > 1

	//echo "<br>";	

	// echo "4443 bonus ".$ammount_bonus."<br>";
	//1. Hitung Gaji dan bonus lalu hitung total pajak setahun tanpa bonus
	//Gros salary total last	
	//lalu next month sampai bulan des
	//cari nexyt month dengan melihat bonus ini dibayarkan dibulan apa?
	//echo "DATEWP ".$datewp."<br>";
	/*if ($datewp<>''){
		list($y,$m,$d)=explode("-",$datewp);
		$nextlast=(12-$m);//+1;
	}
	
	echo "4457 nextlast ".$nextlast."--".$m." ulang ".$intulang."<br>";
	//$salnextlast=($binc/($intulang-1))*$nextlast;
	$salnextlast=($binc/$intulang)*$nextlast;*/

	// $grossalbonthr=$binc+$salnextlast;//dalam setahun
	$grossalbonthr = $binc + $ammount_bonus; //dalam setahun
	// echo "4449 =>".$binc."<br/>";
	// $grossalbonthr=126933081;
	// /*echo "grossalbonthr ".$grossalbonthr."=".$binc."+".$salnextlast."<br>";

	// echo "salnext ".$salnextlast."=(".$binc."/(".$intulang."-1))*".$nextlast."<br>";
	// echo "gross (jan-des) ".$binc."<br>";
	// echo "gros salary (jun-des ".$salnextlast." dari ".$binc."/(".$intulang."-1))*".$nextlast."<br>";
	// echo "gros salary (bonus+thr) ".$grossalbonthr."<br>";
	//lalu hitung biaya jabatan
	$s = "SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet` desc";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$taxarea = $r['astekcalc'];
	$marital = $d['maritalcid'];
	if ($marital == "") $marital = "1,S0";
	if (strlen($marital) == 4) $janak = strtolower(substr($marital, 3, 1)) + 0;
	elseif (strlen($marital) > 4) $janak = strtolower(substr($marital, 4, 1)) + 0;
	$jistri = strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t") ? 0 : 1;
	$dependent = (int) $janak;
	$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$mysql = sql_query($query);
	$r3 = sql_fetch_array($mysql, MYSQLI_ASSOC);
	$maxa = intval($r3['maxnumdep']);
	if ($dependent > $maxa) $tdependent = $maxa;
	else $tdependent = $dependent;
	// Menghitung PTKP WP Sendiri
	if ($marital != "") {
		$ptkpwp = $r3['yptkp'];
		// Menghitung Tunjangan anak
		$tanak = $r3['ymaxamodep'] * $tdependent;
		// Menghitung Tunjangan istri
		$tistri = $r3['ymaxamodep'] * $jistri;
	}

	$ptkptunjangan = encrypt($tanak + $tistri);
	$str_pph = strtolower($bjabpph21) == "1,yes" ? 5 : 0;
	$posalw = $r3['posalwperc'] == "0" ? $str_pph : $r3['posalwperc'];
	// echo "4485 =>".$grossalbonthr."<br/>";
	$bjabatan = round($grossalbonthr * ($posalw / 100));
	if ($bjabatan > (floatval($r3['mposalwamo']) * 12)) $bjabatan = floatval($r3['mposalwamo']) * 12;

	//echo "B.Jabatan ".$bjabatan."<br>";
	// echo "4489 =>".$bjabatan."<br/>";
	//end biaya jabatan
	$grosminjabatan = $grossalbonthr - $bjabatan;

	//lalu cari jht2%

	// echo "4495 =>".$intulang."<br/>";	
	$intulang = 12;
	$jhta = $bdecun + ($bdecun / ($intulang)) * $nextlast;
	// $jhta=2341938;//ngak sama 
	// echo "4497 =>".$jhta."=".$bdecun ."+(".$bdecun."/(".$intulang."-1))*".$nextlast."<br>";


	//echo "jhta ".$jhta."<br>";
	$brutoa = $grosminjabatan - $jhta;
	//echo "bruto a ".$brutoa."<br>";

	$ptkp = round($ptkpwp + $tanak + $tistri); // Menghitung PTKP		
	$pkpa = round($brutoa - $ptkp); // Menghitung PKP	
	$pkpa = intval($pkpa / 1000) * 1000;



	$yppha = 0;
	$pkp_mirror = $pkpa;
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	// echo "4528 pkp ".$pkp_mirror."<br>";
	for ($t = 1; $t <= 5; $t++) {
		if ($pkp_mirror <= 0) {
			break;
		} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
			$yppha = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $yppha;
			// echo "4518 =>".$yppha."=round((".$pkp_mirror ."* (".$r3['percrate' . $t] ."/ 100))) + ".$yppha."<br/>";
			// echo "4517 =>".$yppha."<br/>";
		} else {
			$yppha = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $yppha;
			// echo "4520 =>".$yppha."<br/>";
		}
		$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
	}

	// echo "4538 pajaknya ".$yppha."<br>";


	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$yppha = round(($row['percnonnpwp'] / 100) * $yppha);
	} //endif npwp
	//echo "Total Pajak 1 Tahun A ".$yppha."<br><br>";
	//2. GROSS salary jan-des ditambah nilai thr untuk mendapatkan tunjangan pajaknya 
	// $grossalbonthr=126933081;//ngak sama
	/*echo"<br>";
	echo "4534 =>".$binc." -- ini nilai jumlah gaji dari jan-des : SAMA (coba hardcode) <br/>";
	echo "4535 =>".$ammount_bonus." -- ini nilai jumlah bonus             : SAMA  <br/>";*/
	$grosssalthrb = $binc;
	// echo "4540 =>".$grosssalthrb." -- ini nilai total bonus  dan gaji            : SAMA  <br/>";
	//echo "Nilai THR B =".$ammount_bonus."<br>";
	//echo "Gross B -->".$grosssalthrb."=".$grossalbonthr."+".$ammount_bonus."<br>";
	//lalu cari biaya jabatan seperti diatas
	// echo "4544 =>".$posalw."<br/>";
	$bjabatanb = round($grosssalthrb * ($posalw / 100));

	//echo "B. Jabatan B =".$bjabatanb."<br>";
	if ($bjabatanb > (floatval($r3['mposalwamo']) * 12)) $bjabatanb = floatval($r3['mposalwamo']) * 12;
	$grosminjabatanb = $grosssalthrb - $bjabatanb;
	// echo "4546 =>".$bjabatanb." -- ini nilai biaya jabatan            : SAMA  <br/>";
	// echo "4549 =>".$jhta."<br/>";

	//lalu cari jht2%	
	$brutob = $grosminjabatanb - $jhta;
	// $brutob=$grosminjabatanb;		

	// echo "4558 =>".$ptkp." -- ini nilai ptkp            : SAMA  <br/>";

	//echo "bruto B =".$brutob."=".$grosminjabatanb."-".$jhta."<br>";	
	$pkpb = round($brutob - $ptkp); // Menghitung PKP	
	$pkpb = intval($pkpb / 1000) * 1000;
	//echo "pkpb =".$pkpb."=round(".$brutob ."-". $ptkp."<br>"; // Menghitung PKP	
	$ypphb = 0;
	$pkp_mirror = $pkpb;
	// echo "4555 =>".$pkp_mirror." -- ini nilai pkp            : SAMA  <br/>";
	$status_tax = $status_tax = "" ? 1 : $status_tax;
	for ($t = 1; $t <= 5; $t++) {
		if ($pkp_mirror <= 0) {
			break;
		} elseif ($r3['rate' . $t . 'limit'] >= $pkp_mirror) {
			// echo "4561 =>".$pkp_mirror."<br/>";
			// echo "4562 =>". $ypphb."=round((".$pkp_mirror ."* (".$r3['percrate' . $t] ."/ 100))) + ".$ypphb."<br/>";
			$ypphb = round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypphb;
		} else {
			$ypphb = round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypphb;
		}
		$pkp_mirror = $pkp_mirror - $r3['rate' . $t . 'limit'];
	}
	$taxid = $r["taxid"];
	//untuk yang NON NPWP maka perkaliannya beda
	//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	// echo "4566 =>".$r["taxid"]."<br/>";
	if ($r["taxid"] == "") {
		$taxid = "";
		$query = "SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec = sql_query($query);
		$row = sql_fetch_array($exec, MYSQLI_ASSOC);
		$ypphb = round(($row['percnonnpwp'] / 100) * $ypphb);
	} //endif npwp
	// echo "4573 Total Pajak 1 Tahun B ".$ypphb."<br>";
	// echo "4574 =>".$yppha."<br/>";

	// echo "4594 =>".$ypphb." -- ini nilai pajak B           : SAMA  <br/><br>";
	// echo "4595 =>".$yppha."<br/>";

	$hasil_tax = $yppha - $ypphb;

	//echo "hasil pajak ".$hasil_tax."<br>";

	//agar process pajak thr sama maka ada input manual pajak 10 Juni 2016
	$query = "SELECT * FROM `tbpayrevisitax` WHERE `empid`='" . $r['empid'] . "' AND `month`='" . intval($monthr) . "' AND
                         `year`='$yearr' AND `processpay`='3'";

	$revtax = 0;
	$exec = sql_query($query);
	$row = sql_fetch_array($exec, MYSQLI_ASSOC);
	$mintax = decrypt($row['mintax']);
	$plustax = decrypt($row['plustax']);
	if ($mintax > '0') {
		$revtax = "-" . $mintax;
	}
	if ($plustax > '0') {
		$revtax = $plustax;
	}

	// echo "4594 =>".$hasil_tax."<br/>";

	$hasil_tax = $hasil_tax + $revtax;
	$pph21monthly = round($hasil_tax);
	$pphpaid = $pph21monthly;
	//-------------------------------------------------end tambahan 10 Juni 2016

	// echo "4599 =>".$status_tax."<br/>";

	//tambahan 19 des 2016
	if ($status_tax == 1) {
		$inctxth_x = $inctxth_x - $pph21monthly;
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "-";
		$display .= "c";
		$ptdarr .= "u";
	} elseif ($status_tax == 2) {

		$inctxth_x = $inctxth_x;
		$h++;
		$desc[$h] = "Tunjangan Bonus PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	} elseif ($status_tax == 3) {
		$inctxth_x = $inctxth_x - $pph21monthly;
		$h++;
		$desc[$h] = "PPH21";
		$amount[$h] = $pphpaid;
		$descP .= "T";
		$display .= "u";
		$ptdarr .= "u";
	}

	// echo "4641 =>".$pphpaid."<br/>";

	//echo "Pajaknya ".$hasil_tax." dari ".$hasil_tax."-".$revtax."<br>";
	/*$h++;
    $desc[$h]="Bonus Tax";	
	$amount[$h]=$hasil_tax;   
	
	echo "hasil tax ". 	$hasil_tax." nn ".$h."nilai ".$amount[$h]."<br>";*/
	// echo "4633 =>".$pphpaid."<br/>";
}
function getAllowanceforOT($dateot)
{
	global $r;
	global $amount;
	global $temp_titleallw;
	global $temp_familyallw;
	global $temp_functallw;
	global $temp_portoffallw;
	global $upahsgl;
	global $r2;
	global $datepicker;
	global $datepicker2;
	global $basicsalary;
	global $cut1;
	global $cut2;

	$tot_sum = 0;

	list($y, $m, $d) = explode("-", $datepicker);
	list($yot, $mot, $dot) = explode("-", $dateot);

	if ($m == 12) { //khusus bulan januari ada pembacaan ke bulan desember untuk gajinya
		if ($mot == 12) {
			GetCuttOFF($y, $m, '1');
			$date1 = $cut1; //$y."-".intval($m-1)."-".$d;
			$date2 = $cut2; //$y."-12-".intval($d-1);
			$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' and `datefr`='$date1' and `datetl`='$date2' and `processpay`='sly'";
			// echo "BAca lama ".$query." dec =>".decrypt("op2bnJmfmZo=")."<br>";
			// echo "4720 ".$query."<br>";
			$exec = sql_query($query);
			$row = sql_fetch_array($exec, MYSQLI_ASSOC);
			// echo $date1."<br/>";
			// echo $date2."<br/>";

			for ($i = 1; $i <= 50; $i++) {
				$desc = strtolower($row["desc" . $i]);
				if ($desc == "base salary" || $desc == "basic salary" || $desc == "salary" || $desc == "upah") {
					$S = "SELECT * FROM `tbempprssalarya` WHERE `empid`='$r[empid]' AND left(`date`,4)='$y' order by date";
					$Q = sql_query($S);
					$gajinya = '';
					while ($D = sql_fetch_array($Q, MYSQLI_ASSOC)) {
						$gajinya = decrypt($D['salarynew']);
					}

					//bandingkan jika prorata<>$gajinya maka yang diambil gajinya
					if (decrypt($row['amount' . $i]) <> $gajinya) {
						$tot_sum += $gajinya; //gaji asli terakhir
					} else {
						$tot_sum += decrypt($row['amount' . $i]);
					}
				} elseif ($desc == "title allowance") {
					$S = "select * from tbpayjobalwa where jobgroup='" . $r['payjobid'] . "' and '" . $date1 . "' between datefr and datetl";
					$Q = sql_query($S);
					$allfam = '';
					while ($D = sql_fetch_array($Q, MYSQLI_ASSOC)) {
						$allfam = decrypt($D['fixamount']);
					}
					if (decrypt($row['amount' . $i]) <> $allfam) {
						$tot_sum += $allfam;
					} else {
						$tot_sum += decrypt($row['amount' . $i]);
					}
				} elseif ($desc == "fungsional allowance") {
					$S = "select * from tbpayfunctionalwa where functiongrp='" . $r['fanctgrp_allw'] . "' and '" . $date1 . "' between datefr and datetl";
					$Q = sql_query($S);
					$allfam = '';
					while ($D = sql_fetch_array($Q, MYSQLI_ASSOC)) {
						$allfam = decrypt($D['fixamount']);
					}
					if (decrypt($row['amount' . $i]) <> $allfam) {
						$tot_sum += $allfam;
					} else {
						$tot_sum += decrypt($row['amount' . $i]);
					}
				} elseif ($desc == "family allowance") {
					$S = "select * from tbpayfamilyalwa where famgroup='" . $r['payfamid'] . "' and '" . $date1 . "' between datefr and datetl";
					$Q = sql_query($S);
					$allfam = '';
					while ($D = sql_fetch_array($Q, MYSQLI_ASSOC)) {
						$allfam = decrypt($D['fixamount']);
					}
					if (decrypt($row['amount' . $i]) <> $allfam) {
						$tot_sum += $allfam;
					} else {
						$tot_sum += decrypt($row['amount' . $i]);
					}
				} elseif ($desc == "port_office_allowance") {
					$S = "select * from tbpayportalwa where portgrp='" . $r['portoffgrp_allw'] . "' and '" . $date1 . "' between datefr and datetl";
					$Q = sql_query($S);
					$allfam = '';
					while ($D = sql_fetch_array($Q, MYSQLI_ASSOC)) {
						$allfam = decrypt($D['fixamount']);
					}
					if (decrypt($row['amount' . $i]) <> $allfam) {
						$tot_sum += $allfam;
					} else {
						$tot_sum += decrypt($row['amount' . $i]);
					}
				}
			}
			// echo "4736 dateot ".$dateot." sal ".$tot_sum."<br>";		
		} else {
			$tot_sum = $basicsalary + $temp_titleallw + $temp_familyallw + $temp_functallw + $temp_portoffallw; //upahnya sgl	

		}
		$upahsgl = $tot_sum;
	} else {
		$tot_sum = $basicsalary + $temp_titleallw + $temp_familyallw + $temp_functallw + $temp_portoffallw; //upahnya sgl		
		$upahsgl = $tot_sum;
	}



	/*if($datepicker <= $r["hiredate"] && $datepicker2 >= $r["hiredate"]){//prorata
		//tidak diambil karena memakai gaji pul (untuk upah)
		echo "masuk";
	}else{*/


	//}
	// echo $tot_sum."<br/>";
	return $tot_sum;
}
function HitungOvertimeMingguan($empid, $empcatid, $datefr, $datetl, $salary, $pembagi, $groupmeal, $grouptrans, $username)
{
	global $insmeal;
	global $instransport;
	global $harimeal;
	global $haritransport;
	global $insot;
	global $ttl_ot;
	global $valtrans;
	global $valmeal;
	global $upahperhari;
	global $hour_ot1;
	global $hour_ot2;
	global $hour_ot3;
	global $hour_ot4;
	global $realot;
	global $salarynew;
	global $grade;
	global $csakit;
	global $ccuti;
	global $cizin;
	global $chadir;
	global $calpha;
	global $cln;
	global $ot_susulan;
	global $meal_susulan;
	global $tran_susulan;
	global $desc_susulan;
	global $AdaSusulanOT;
	global $datacutoff;
	global $idx_data;
	global $cutstart;
	global $cutend;
	global $addwaktu;
	global $addharimeal;
	global $addharitransport;
	global $hasil;
	
	$insmeal = 0;
	$instransport = 0;
	$harimeal = 0;
	$haritransport = 0;
	$insot = 0;
	$upahperhari = 0;
	$hour_ot1 = 0;
	$hour_ot2 = 0;
	$hour_ot3 = 0;
	$hour_ot4 = 0;
	$realot = 0;
	$addwaktu=0;
	$addharimeal=0;
	$addharitransport=0;
	$salarynew = $salary;
	//get meal table
	
	//tamabhan toto 14 des 20.dapatkan default jika kosong 
	if ($groupmeal==''){
		//get default
		$cekstr = "select * from tbpaymeala where def_meal='1'";			
		$rcek = sql_query($cekstr);
		$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
		$groupmeal = $dcek['mealgrp'];
	}
	//end tambahan toto 14 des 20

	$valmeal = 0;
	$cekstr = "select * from tbpaymeala where mealgrp='" . $groupmeal . "' and ('" . $datefr . "' between `datefr` and `datetl`) and ('" . $datetl . "' between `datefr` and `datetl`)";		
	$rcek = sql_query($cekstr);
	$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
	$valmeal = $dcek['fixamount'];

	//echo "5767 hasil meal ".$valmeal."<br>";
		
	//get transport table
	//tamabhan toto 14 des 20.dapatkan default jika kosong 
	if ($grouptrans==''){
		//get default
		$cekstr = "select * from tbpaytransa where def_transa='1'";			
		$rcek = sql_query($cekstr);
		$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
		$grouptrans = $dcek['transid'];
	}
	//end tambahan toto 14 des 20

	$valtrans = 0;
	$cekstr = "select * from tbpaytransa where transid='" . $grouptrans . "' and ('" . $datefr . "' between `datefr` and `datetl`) and ('" . $datetl . "' between `datefr` and `datetl`)";
	$rcek = sql_query($cekstr);
	$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
	$valtrans = $dcek['fixamount'];

	//tambahan 9 juli 20 untuk deprtment satpam dan supir jika ot hari libur dapat uang makan dan transport
	$dapat_meal_transport=0;
	$cekstr = "select * from `tbempinfa` where empid='" . $empid . "'";
	$rcek = sql_query($cekstr);
	$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
	$deptid_pay=$dcek['deptid'];
	list($kodedept,$namadept)=explode(",",$deptid_pay);
	if (strtolower($namadept)=='satpam' || strtolower($namadept)=='supir'){
		$dapat_meal_transport=1;
	}
	//end tambahan 9 juli 20

	//mendapatkan total lembur
	$cekstr = "select * from rep_sum_daily where empid='" . $empid . "'";
	$rcek = sql_query($cekstr);
	while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
		$totalot = $dcek['real_overtime'];
		$vtot = $dcek['vt_overtime'];
		$masuk = $dcek['masuk'];
		$masuklibur = $dcek['masuklibur'];
		$alpha = $dcek['tdk_masuk'];
	}

	//mendapatkan lembur pertgl
	$tgl = '';
	$overtime = 0;
	$ttl_ot = 0;
	$csakit = 0;
	$ccuti = 0;
	$cizin = 0;
	$chadir = 0;
	$calpha = 0;
	$cln = 0;
	$process = 0;

	cek_susulan_Overtime_by_cuttoff("1", $empid, $datefr, $datetl,'pay'); //get overtimenya tanggal brapa saja	
	$cekstr = "select * from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and (`datem` between '" . $datefr . "' and '" . $datetl . "'" . $datacutoff . ") order by `datem` asc";
	//echo $cekstr."<br>";
	
	$rcek = sql_query($cekstr);
	while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
		if ($tgl <> $dcek['datem']) {
			// echo "4126 tanggal ".$dcek['datem']."<br>";
			$process = 0;
			cek_susulan_Overtime_by_cuttoff("2", $empid, $dcek['datem'], $datetl,'pay');

			if ($cutstart == '' and $cutend == '') {
				// echo "masuk1<br>";
				$process = 1;
			}

			if ($cutstart == '0000-00-00' and $cutend == '0000-00-00') {
				// echo "masuk11<br>";
				$process = 1;
			}


			if ($cutstart == $datefr and $cutend == $datetl) {
				// echo "masuk2<br>";
				$process = 1;
			}
			// echo "4128 hasilnya idx ".$idx_data." cutstart ".$cutstart." cutend ".$cutend." process ".$process."<br>";

			if ($process == 1) {
				// echo "4134 yangdiprocess ".$dcek['datem']."<br><br>";
				if ($dcek['leaveid'] != '') {
					$arrleaveid = explode(",", $dcek['leaveid']);
					if ($arrleaveid[0] == "S") { //sakit
						$csakit++;
					} elseif ($arrleaveid[0] == "C") { //cuti
						$ccuti++;
						// }elseif ($arrleaveid[0]!="C" and $arrleaveid[0]!="S" and $arrleaveid[0]!="CDT"){ //izin
					} elseif ($arrleaveid[0] == "CDT" || $dcek['projectid']=='1') { //izin
						$cizin++;
					}
				}

				if ($dcek['timein'] != '' or $dcek['timeout'] != '') {
					$chadir++;
				} elseif (strtolower($dcek['descr']) == 'record not found') {
					$calpha++;
				}

				if ($dcek['day'] != '0') {
					$cln++;
				}

				$hour_ot1 += $dcek['hour_ot1'];
				$hour_ot2 += $dcek['hour_ot2'];
				$hour_ot3 += $dcek['hour_ot3'];
				$hour_ot4 += $dcek['hour_ot4'];

				$hms = explode(":", $dcek['overtime']);
				if ($hms[1] >= 25 and $hms[1] <= 54) {
					$hms[1] = 30;
				} elseif ($hms[1] >= 55 and $hms[1] <= 59) {
					$hms[1] = 0;
					$hms[0] += 1;
				} else {
					$hms[1] = 0;
				}
				//echo "5618 ".$hms[0]."--".$hms[1]."--".$hms[2]."<br>";
				$Hasilhms = ($hms[0] + ($hms[1] / 60) + ($hms[2] / 3600));
				// $overtime=$dcek['overtime'];//$dcek['hour_ot1'] + $dcek['hour_ot2'] + $dcek['hour_ot3'] + $dcek['hour_ot4'];
				$overtime = $Hasilhms; //$dcek['hour_ot1'] + $dcek['hour_ot2'] + $dcek['hour_ot3'] + $dcek['hour_ot4'];

				// $realot+=$dcek['overtime'];
				$realot += $Hasilhms;

				//echo "5895 =>".$Hasilhms."<br/>";

				//echo "datem ".$dcek['datem']." ot ".$overtime." real ".$realot." OT ".$dcek['overtime']."<br>";
				if ($overtime != 0) {
					// echo "masukkkkk<br>";
					// echo "ot ".$dcek['datem']."==>".$dcek['overtime']."<br>";
					//get gajinya
					GetSalaryByDate($empid, $empcatid, $dcek['datem']);
					$upahperhari = round($salarynew / $pembagi);
					$ttl_ot += $overtime;

					// echo "nila i".$ttl_ot."<br>";
					//get nilai meal
					$insot += $overtime * GetNilaiOvertime($dcek['datem']);//24000; //$upahperhari;
					//$vot=GetNilaiOvertime($dcek['datem']);
					//echo "5911 insot->".$insot." vot: ".$vot."<br/>";
					//echo "5910 tgl ".$dcek['datem']." nilai OT ".$overtime." upahperhari ".$upahperhari."=".$salarynew."/".$pembagi."<br>";
					//echo "5911 total OT ".$dcek['datem']." =====> ".$insot."=".$overtime ."*". $upahperhari. " vot: ".GetNilaiOvertime($dcek['datem'])."<br>";
					//echo "5443 cek tgl ".$dcek['datem']." day ".$dcek['day']." empcatid ".$empcatid." ot ".$overtime." day ".$dayname."<br>";
					/*$days='0';
					$dayname=date('D',strtotime($dcek['datem']));					
					if ($dapat_meal_transport=='1'){
						//cek hari sabtu dan minggu
						if (strtolower($dayname)=='sat' || strtolower($dayname)=='sun' ){
							$days='1';
						}
					}*/
					//if ($dcek['day'] <> 0 || $days=='1') { //hari libur dan libur nasional						
					if ($dcek['day'] <> 0) { //hari libur dan libur nasional						
						if ($empcatid == '1,Staff' || $dapat_meal_transport=='1') {
							if ($overtime >= 5) {
								echo "5924 masuk sini";
								$harimeal++;
								$haritransport++;
								$insmeal += $valmeal;
								$instransport += $valtrans;
							}
						} else {							
							if ($overtime >= 5) {
								echo "5933 masuk sini";
								$haritransport++;
								$instransport += $valtrans;								
							}
						}
					} else { //hari biasa		
						//untuk dapat uang makan untuk ot early overtime					
						$spldatem = $dcek['datem'];
						$earlyinspl = $dcek['splin_early'];
						$earlyoutspl = $dcek['splout_early'];
						$break = 0;
						//cek ke tabel overtime untuk dapat breaknya
						$cekstr1 = "select * from tbaovertimea where empid='" . $empid . "' and `startdate`='$spldatem' order by `startdate` asc";
						//echo "5328 cek early " . $cekstr1 . "<br>";
						$rcek1 = sql_query($cekstr1);
						$dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC);
						$break = $dcek1['cutbreak'] * 60; //dalam menit

						if ($earlyinspl <> "" and $earlyoutspl <> "") {		
												
							list($yy, $mm, $dd) = explode("-", $spldatem);
							$spline = mktime(substr($earlyinspl, 0, 2), substr($earlyinspl, 3, 2), 0, $mm, $dd, $yy);
							$sploute = mktime(substr($earlyoutspl, 0, 2), substr($earlyoutspl, 3, 2), 0, $mm, $dd, $yy);


							if ($spline > $sploute) {
								//tanggal esok
								$nexttgl = date('Y-m-d', strtotime('+1 days', strtotime($spldatem))); //tgl esoknya
								list($yy1, $mm1, $dd1) = explode("-", $nexttgl);
								$sploute = mktime(substr($earlyoutspl, 0, 2), substr($earlyoutspl, 3, 2), 0, $mm1, $dd1, $yy1);
							}

							$totalotaftere = $sploute - $spline;							
							$totalotbaftere = $totalotaftere - $break;
							//echo "hasilbreak ".$totalotbaftere."<br>";
							if ($totalotbaftere >= 10080) { //3 jam lah (10800)
								$harimeal++;
								$insmeal += $valmeal;
							}
						}

						//untuk dapat uang makan jika ada ot tapi yang diambil yang after overtime					
						$spldatem = $dcek['datem'];
						$afterinspl = $dcek['splin'];
						$afteroutspl = $dcek['splout'];
						$break = 0;
						//cek ke tabel overtime untuk dapat breaknya
						$cekstr1 = "select * from tbaovertimea where empid='" . $empid . "' and `startdate`='$spldatem' order by `startdate` asc";
						//echo "5361 cek after " . $cekstr1 . "<br>";
						$rcek1 = sql_query($cekstr1);
						$dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC);
						$break = $dcek1['cutbreak'] * 60; //dalam menit

						if ($afterinspl <> "" and $afteroutspl <> "") {
							list($yy, $mm, $dd) = explode("-", $spldatem);
							$splin = mktime(substr($afterinspl, 0, 2), substr($afterinspl, 3, 2), 0, $mm, $dd, $yy);
							$splout = mktime(substr($afteroutspl, 0, 2), substr($afteroutspl, 3, 2), 0, $mm, $dd, $yy);


							if ($splin > $splout) {
								//tanggal esok
								$nexttgl = date('Y-m-d', strtotime('+1 days', strtotime($spldatem))); //tgl esoknya
								list($yy1, $mm1, $dd1) = explode("-", $nexttgl);
								$splout = mktime(substr($afteroutspl, 0, 2), substr($afteroutspl, 3, 2), 0, $mm1, $dd1, $yy1);
							}

							$totalotafter = $splout - $splin;
							//echo "sda ".$spldatem."==>".$totalotafter."<br>";
							$totalotbafter = $totalotafter - $break;
							//echo "hasil ".$totalotbafter."<br>";
							if ($totalotbafter >= 10080) { //3 jam lah (10800)-->toleransi 2.80
								$harimeal++;
								$insmeal += $valmeal;
							}
						}
					}
				}
			}
		}
		$tgl = $dcek['datem'];
	}


	// echo "hitung OT ".$insot."=".$ttl_ot ."*". $upahperhari."--".$overtime."<br>";
	// echo "insmeal ".$insmeal." instrans ".$instransport." harimeal ".$harimeal." haritrans ".$haritransport." OT ".$insot."<br>";

	//baca yang susulan ot
	Get_Susulan_Hitung_Overtime($empid, $datefr, $datetl);
	if ($AdaSusulanOT == 1) {
		// echo "MASUK ot ".$ot_susulan."<br>";

		$ttl_ot += $ot_susulan;
		// echo "MASUK totalot ".$ttl_ot."<br>";
		$insot += $ot_susulan * GetNilaiOvertime($datefr);//24000;

		// echo "MASUK hasilot ".$insot."<br>";
		if ($meal_susulan <> '0') {
			$harimeal = $harimeal + $meal_susulan;
			$insmeal += ($valmeal * $meal_susulan);

			// echo "MASUK meal ".$harimeal."<br>";
			// echo "nilaimeal ".$insmeal+=($valmeal * $meal_susulan);
		}

		if ($tran_susulan <> '0') {
			$haritransport = $haritransport + $tran_susulan;
			$instransport += ($valtrans * $tran_susulan);
		}
	}


	//tambahan toto untuk yang get manual
	//30 juni 20	
	GetManualHL($empid,'4',$datefr,$datetl); //get function manual 
	if ($addwaktu!='0'){
		$ttl_ot += $addwaktu;	
		$insot += $addwaktu * GetNilaiOvertime($datefr);//24000;
	}
		
	if ($addharimeal <> '0') {
		$harimeal = $harimeal + $addharimeal;
		$insmeal += ($valmeal * $addharimeal);
	}

	if ($addharitransport <> '0') {
		$haritransport = $haritransport + $addharitransport;
		$instransport += ($valtrans * $addharitransport);
	}

	// exit;
}

function HitungOvertimeStaff($empid, $empcatid, $datefr, $datetl, $salary, $pembagi, $groupmeal, $grouptrans,$groupshift,$statusemp,$gender,$deptid, $username)
{
	global $insmeal;
	global $instransport;
	global $harimeal;
	global $haritransport;
	global $insot;
	global $ttl_ot;
	global $valtrans;
	global $valmeal;
	
	global $realot;
	global $salarynew;
	global $grade;
	
	global $ot_susulan;
	global $meal_susulan;
	global $tran_susulan;
	global $desc_susulan;
	global $AdaSusulanOT;
	global $datacutoff;
	global $idx_data;
	global $cutstart;
	global $cutend;
	global $addwaktu;
	global $addharimeal;
	global $addharitransport;

	global $krsama20jam_ot;
	global $val_krsama20jam_ot;
	global $dua0smpai50jam_ot;
	global $val_20smpai50jam_ot;
	global $lbih50jam_ot;
	global $val_lbih50jam_ot;

	global $shift1_s;
	global $shift1allw_s;
	global $insshift1_s;
	global $shift2;
	global $shift2allw;
	global $insshift2; 
	global $shift3 ;
	global $shift3allw;
	global $insshift3; 
	global $swheres1;

	$insmeal = 0;
	$instransport = 0;
	$harimeal = 0;
	$haritransport = 0;
	$insot = 0;
	$upahperhari = 0;	
	$realot = 0;
	$addwaktu=0;
	$addharimeal=0;
	$addharitransport=0;
	$salarynew = $salary;
	$krsama20jam_ot=0;
	$val_krsama20jam_ot=0;
	$dua0smpai50jam_ot=0;
	$val_20smpai50jam_ot=0;
	$lbih50jam_ot=0;
	$val_lbih50jam_ot=0;
	$shift1_s=0;
	$shift1allw_s=0;
	$insshift1_s=0;
	$shift2=0;
	$shift2allw=0;
	$insshift2=0;
	$shift3=0;
	$shift3allw=0;
	$insshift3=0;
	
	if ($statusemp=="1,Staff"){
		//get meal table
		$valmeal = 0;
		$cekstr = "select * from tbpaymeala where mealgrp='" . $groupmeal . "' and ('" . $datefr . "' between `datefr` and `datetl`) and ('" . $datetl . "' between `datefr` and `datetl`)";
		// echo "mal ".$cekstr."<br>";
		$rcek = sql_query($cekstr);
		$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
		$valmeal = $dcek['fixamount'];
		// echo "hasil meal ".$valmeal."<br>";

		//get transport table
		$valtrans = 0;
		$cekstr = "select * from tbpaytransa where transid='" . $grouptrans . "' and ('" . $datefr . "' between `datefr` and `datetl`) and ('" . $datetl . "' between `datefr` and `datetl`)";

		// echo $cekstr."<br>";
		$rcek = sql_query($cekstr);
		$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
		$valtrans = $dcek['fixamount'];

		//tambahan 9 juli 20 untuk deprtment satpam dan supir jika ot hari libur dapat uang makan dan transport
		$dapat_meal_transport=0;
		$cekstr = "select * from `tbempinfa` where empid='" . $empid . "'";
		$rcek = sql_query($cekstr);
		$dcek = sql_fetch_array($rcek, MYSQLI_ASSOC);
		$deptid_pay=$dcek['deptid'];
		list($kodedept,$namadept)=explode(",",$deptid_pay);
		if (strtolower($namadept)=='satpam' || strtolower($namadept)=='supir'){
			$dapat_meal_transport=1;
		}
		//end tambahan 9 juli 20

		//mendapatkan total lembur
		$cekstr = "select * from rep_sum_daily where empid='" . $empid . "'";
		$rcek = sql_query($cekstr);
		while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$totalot = $dcek['real_overtime'];
			$vtot = $dcek['vt_overtime'];
			$masuk = $dcek['masuk'];
			$masuklibur = $dcek['masuklibur'];
			$alpha = $dcek['tdk_masuk'];
		}

		//mendapatkan lembur pertgl
		$tgl = '';
		$overtime = 0;
		$ttl_ot = 0;
		$csakit = 0;
		$ccuti = 0;
		$cizin = 0;
		$chadir = 0;
		$calpha = 0;
		$cln = 0;
		$process = 0;

		cek_susulan_Overtime_by_cuttoff("1", $empid, $datefr, $datetl,'pay'); //get overtimenya tanggal brapa saja	
		$cekstr = "select * from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and (`datem` between '" . $datefr . "' and '" . $datetl . "'" . $datacutoff . ") order by `datem` asc";
		//echo "5553 asda " . $cekstr . "<br>";
		$rcek = sql_query($cekstr);
		while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			if ($tgl <> $dcek['datem']) {			
				$process = 0;
				cek_susulan_Overtime_by_cuttoff("2", $empid, $dcek['datem'], $datetl,'pay');

				if ($cutstart == '' and $cutend == '') {
					$process = 1;
				}

				if ($cutstart == '0000-00-00' and $cutend == '0000-00-00') {
					$process = 1;
				}


				if ($cutstart == $datefr and $cutend == $datetl) {
					// echo "masuk2<br>";
					$process = 1;
				}		

				if ($process == 1) {								
					//echo "datem ".$dcek['datem']." real ".$realot." OT ".$dcek['overtime']."<br>";
					if ($dcek['overtime'] != 0) {
						$nilai_ot_permenit=GetNilaiOvertime($dcek['datem'])/60;//24000/60;
						$lst_ot=explode(":",$dcek['overtime']);

						$jam_ot=($lst_ot[0] * 60) * $nilai_ot_permenit;
						$mnt_ot=$lst_ot[1] * $nilai_ot_permenit;

						
						$real_ot_jam+=$lst_ot[0];
						$real_ot_menit+=$lst_ot[1];					
						if ($real_ot_menit>=60){
							$real_ot_jam++;
							$real_ot_menit-=60;
						}


						// echo "nila i".$ttl_ot."<br>";
						//get nilai meal
						$insot += $jam_ot + $mnt_ot; //$upahperhari;
						
						//echo "nilai ins ot ".$insot ."+= ".$jam_ot ."*". $mnt_ot."  day ".$dcek['day']."<br>";die;
						if ($dcek['day'] <> 0) { //hari libur dan libur nasional						
							if ($empcatid == '1,Staff' || $dapat_meal_transport=='1') {
								if ($lst_ot[0] >= 5) {
									$harimeal++;
									$haritransport++;
									$insmeal += $valmeal;
									$instransport += $valtrans;
								}
							}
						} else { //hari biasa		
							//untuk dapat uang makan untuk ot early overtime					
							$spldatem = $dcek['datem'];
							$earlyinspl = $dcek['splin_early'];
							$earlyoutspl = $dcek['splout_early'];
							$break = 0;
							//cek ke tabel overtime untuk dapat breaknya
							$cekstr1 = "select * from tbaovertimea where empid='" . $empid . "' and `startdate`='$spldatem' order by `startdate` asc";
							//echo "5328 cek early " . $cekstr1 . "<br>";
							$rcek1 = sql_query($cekstr1);
							$dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC);
							$break = $dcek1['cutbreak'] * 60; //dalam menit

							if ($earlyinspl <> "" and $earlyoutspl <> "") {		
													
								list($yy, $mm, $dd) = explode("-", $spldatem);
								$spline = mktime(substr($earlyinspl, 0, 2), substr($earlyinspl, 3, 2), 0, $mm, $dd, $yy);
								$sploute = mktime(substr($earlyoutspl, 0, 2), substr($earlyoutspl, 3, 2), 0, $mm, $dd, $yy);


								if ($spline > $sploute) {
									//tanggal esok
									$nexttgl = date('Y-m-d', strtotime('+1 days', strtotime($spldatem))); //tgl esoknya
									list($yy1, $mm1, $dd1) = explode("-", $nexttgl);
									$sploute = mktime(substr($earlyoutspl, 0, 2), substr($earlyoutspl, 3, 2), 0, $mm1, $dd1, $yy1);
								}

								$totalotaftere = $sploute - $spline;							
								$totalotbaftere = $totalotaftere - $break;
								//echo "hasilbreak ".$totalotbaftere."<br>";
								if ($totalotbaftere >= 10680) { //3 jam lah (10800),58 menit baru genap 1 jam
									$harimeal++;
									$insmeal += $valmeal;
								}
							}

							//untuk dapat uang makan jika ada ot tapi yang diambil yang after overtime					
							$spldatem = $dcek['datem'];
							$afterinspl = $dcek['splin'];
							$afteroutspl = $dcek['splout'];
							$break = 0;
							//cek ke tabel overtime untuk dapat breaknya
							$cekstr1 = "select * from tbaovertimea where empid='" . $empid . "' and `startdate`='$spldatem' order by `startdate` asc";
							//echo "5361 cek after " . $cekstr1 . "<br>";
							$rcek1 = sql_query($cekstr1);
							$dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC);
							$break = $dcek1['cutbreak'] * 60; //dalam menit

							if ($afterinspl <> "" and $afteroutspl <> "") {
								list($yy, $mm, $dd) = explode("-", $spldatem);
								$splin = mktime(substr($afterinspl, 0, 2), substr($afterinspl, 3, 2), 0, $mm, $dd, $yy);
								$splout = mktime(substr($afteroutspl, 0, 2), substr($afteroutspl, 3, 2), 0, $mm, $dd, $yy);


								if ($splin > $splout) {
									//tanggal esok
									$nexttgl = date('Y-m-d', strtotime('+1 days', strtotime($spldatem))); //tgl esoknya
									list($yy1, $mm1, $dd1) = explode("-", $nexttgl);
									$splout = mktime(substr($afteroutspl, 0, 2), substr($afteroutspl, 3, 2), 0, $mm1, $dd1, $yy1);
								}

								$totalotafter = $splout - $splin;
								//echo "sda ".$spldatem."==>".$totalotafter."<br>";
								$totalotbafter = $totalotafter - $break;
								//echo "hasil ".$totalotbafter."<br>";
								if ($totalotbafter >= 10080) { //3 jam lah (10800)-->toleransi 2.80
									$harimeal++;
									$insmeal += $valmeal;
								}
							}
						}
						$ttl_ot =$real_ot_jam.":".$real_ot_menit;					
					}
				}
			}
			$tgl = $dcek['datem'];		
		}


		//echo "6200 awal ot ".$ttl_ot."<br>";

		//baca yang susulan ot
		Get_Susulan_Hitung_Overtime($empid, $datefr, $datetl);
		if ($AdaSusulanOT == 1) {

			$nilai_ot_permenit=GetNilaiOvertime($datefr)/60;//24000/60;
			$lst_ot=explode(":",$ot_susulan);
			//echo "6208 ot susualn ".$ot_susulan."<br>";

			$jam_ot=($lst_ot[0] * 60) * $nilai_ot_permenit;
			$mnt_ot=$lst_ot[1] * $nilai_ot_permenit;

			$real_ot_jam+=$lst_ot[0];
			$real_ot_menit+=$lst_ot[1];					
			if ($real_ot_menit>=60){
				$real_ot_jam++;
				$real_ot_menit-=60;
			}
			//get nilai meal
			$insot += $jam_ot + $mnt_ot;
			$ttl_ot =$real_ot_jam.":".$real_ot_menit;		
			

			// echo "MASUK hasilot ".$insot."<br>";
			if ($meal_susulan <> '0') {
				$harimeal = $harimeal + $meal_susulan;
				$insmeal += ($valmeal * $meal_susulan);
			}

			if ($tran_susulan <> '0') {
				$haritransport = $haritransport + $tran_susulan;
				$instransport += ($valtrans * $tran_susulan);
			}
		}

		//pembagian kolom total ot
		//echo "total ot ".$ttl_ot."<br>";
		$c_ot=explode(":",$ttl_ot);


		$sisa20=$c_ot[0]-20;
		//echo "cek ot ".$sisa20."=".$ttl_ot."<br>";
		if ($sisa20>0){
			$krsama20jam_ot="20jam";			
			$val_krsama20jam_ot=($krsama20jam_ot * 60) * $nilai_ot_permenit;

			//echo "cek 20 ",$val_krsama20jam_ot." sisa20 ".$sisa20."<br>";
			$sisalbih20=$sisa20-30;
			if ($sisalbih20>0){
				$dua0smpai50jam_ot="30jam ";
				$val_20smpai50jam_ot=(30 * 60 ) * $nilai_ot_permenit;


				$n_sisa20=explode(":",$sisalbih20);
				//echo "sisa20 ".$sisalbih20."<br>";
				$lbih50jam_ot=$n_sisa20[0]."jam ".$c_ot[1]." menit";
				$val_lbih50jam_ot=($n_sisa20[0] * 60 ) * $nilai_ot_permenit + ($c_ot[1] * $nilai_ot_permenit);
			}else{
				$n_sisa20=explode(":",$sisa20);
				//echo "cek ".$sisa20."<br>";
				$dua0smpai50jam_ot=$n_sisa20[0]."jam ".$c_ot[1]." menit";
				$val_20smpai50jam_ot=($n_sisa20[0] * 60 ) * $nilai_ot_permenit + ($c_ot[1] * $nilai_ot_permenit);
			}
		}else{
			$n_ttl_ot=explode(":",$ttl_ot);
			$krsama20jam_ot=$n_ttl_ot[0]."jam ".$n_ttl_ot[1]." menit";
			$val_krsama20jam_ot=($krsama20jam_ot * 60) * $nilai_ot_permenit + ($n_ttl_ot[1] * $nilai_ot_permenit);
		}

		
		
		
		

		//sekarang cek tunjangan shift2
		$shift2 = 0;
		$insshift2 = 0;
		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$groupshift' AND `datefr` <='$datefr' AND `datetl` >='$datetl'";			
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$shift2allw = floatval(($r3["fixamount2"]));
		$arrshift2 = explode(",", trim($r3['shift2']));


		$idxj = 0;
		$swhere = '(';
		if ($arrshift2[0] != '') {
			for ($jj = 0; $jj <= count($arrshift2) - 1; $jj++) {
				if ($idxj > 0) {
					$swhere .= " or ";
				}
				$swhere .= "`shiftid`='" . $arrshift2[$jj] . "'";
				$idxj++;
			}
		}
		$swhere .= ")";


		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $datefr . "' and '" . $datetl . "' and (`timein`<>'' or `timeout`<>'')";
		if ($swhere <> "()") {
			$cekstr .= " AND   " . $swhere;
			$cekstr .= " AND   (`day`='0')";//tambahan 8 feb 2020, di atyendance jika libur tapi masuk, pasti ada nama shiftnya tapi secara tampilan NW
			//$cekstr .= " AND   (`day`='0' AND `overtime`='0')";//tamabahn 30 sept 20
			//echo "FGC 717 " . $cekstr . "<br>";die;
			$rcekg = sql_query($cekstr);
			$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$shift2 = $dcekg['total'];
			$insshift2 = $shift2 * $shift2allw;	
		}


		//shift3
		$shift3 = 0;
		$insshift3 = 0;
		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$groupshift' AND `datefr` <='$datefr' AND `datetl` >='$datetl'";	
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);
		$shift3allw = floatval(($r3["fixamount3"]));
		$arrshift3 = explode(",", trim($r3['shift3']));


		$idxj = 0;
		$swhere = '(';
		if ($arrshift3[0] != '') {
			for ($jj = 0; $jj <= count($arrshift3) - 1; $jj++) {
				if ($idxj > 0) {
					$swhere .= " or ";
				}
				$swhere .= "`shiftid`='" . $arrshift3[$jj] . "'";
				$idxj++;
			}
		}
		$swhere .= ")";


		$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` 
		between '" . $datefr . "' and '" . $datetl . "' and (`timein`<>'' or `timeout`<>'')";// and `leaveid`=''";
		if ($swhere <> "()") {
			$cekstr .= " AND   " . $swhere;
			$cekstr .= " AND   (`day`='0')";//tambahan 8 feb 2020, di atyendance jika libur tapi masuk, pasti ada nama shiftnya tapi secara tampilan NW
			//$cekstr .= " AND   (`day`='0' AND `overtime`='0')";//tamabahn 30 sept 20
			//echo "801 cek ".$cekstr."<br>";
			$rcekg = sql_query($cekstr);
			$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
			$shift3 = $dcekg['total'];
			$insshift3 = $shift3 * $shift3allw;
		} 
	}



	//get shift 1 dan 2 di hari sabtu-------------------------------------------------------------------
	//cek apakah 
	$startTime = strtotime($datefr." 12:00" );
	$endTime = strtotime($datetl." 12:00");

	$date_sat="";
	$idx_sat=0;
	for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
		$thisDate = date( 'Y-m-d', $i ); // 2010-05-01, 2010-05-02, etc
		$dayname=date('D', strtotime($thisDate));
		if ($dayname=="Sat"){
			$idx_sat++;
			if ($idx_sat==1){
				$date_sat="`datem`='".$thisDate."'";
			}else{
				$date_sat.=" OR `datem`='".$thisDate."'";
			}
		}		
	}

	$shift1_s = 0;
	$insshift1_s = 0;
	//echo "status emp ".$statusemp."<br>";
	if ($statusemp!="3,Harian Lepas"){
		$query = "SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$groupshift' AND `datefr` <='$datefr' AND `datetl` >='$datetl'";	
		$mysql3 = sql_query($query);
		$r3 = sql_fetch_array($mysql3, MYSQLI_ASSOC);

		$shift1allw_s = floatval(($r3["fixamount1"]));
		$arrshift1_s = explode(",", trim($r3['shift1']));
		$arrshift2_s = explode(",", trim($r3['shift2']));


		$idxj = 0;
		$swheres1 = '(';
		if ($arrshift1_s[0] != '') {
			for ($jj = 0; $jj <= count($arrshift1_s) - 1; $jj++) {
				if ($idxj > 0) {
					$swheres1 .= " or ";
				}
				$swheres1 .= "`shiftid`='" . $arrshift1_s[$jj] . "'";
				$idxj++;
			}
		}


		if ($arrshift2_s[0] != '') {
			for ($jj = 0; $jj <= count($arrshift2_s) - 1; $jj++) {
				if ($idxj > 0) {
					$swheres1 .= " or ";
				}
				$swheres1 .= "`shiftid`='" . $arrshift2_s[$jj] . "'";
				$idxj++;
			}
		}

		$swheres1 .= ")";
	}	

	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and (".$date_sat. ") and (`timein`<>'' or `timeout`<>'')";
	if ($swheres1 <> "()") {
		$cekstr .= " AND   " . $swheres1;
		$cekstr .= " AND   (`day`='0')";// AND `overtime`='0')";//tamabahn 30 sept 20
		//echo "FGC 717 " . $cekstr . "<br>";//die;
		$rcekg = sql_query($cekstr);
		$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
		$shift1_s = $dcekg['total'];

		if (strtolower($gender)=="female" && $deptid=="STPM,SATPAM"){
			$shift1allw_s=8000;
		}
		$insshift1_s = $shift1_s * $shift1allw_s;	

		//echo "nilai shift1sabtu ".$shift1_s." niali ".$insshift1_s."<br><br>";
	}


}
function cek_susulan_Overtime_by_cuttoff($cekcutoff, $empid, $datet1, $datet2,$par)
{
	global $datacutoff;
	global $idx_data;
	global $cutstart;
	global $cutend;

	$datacutoff = '';
	$idx_data = '';
	$cutstart = '';
	$cutend = '';
	$empidxx='';
	$hasilc='';
	
	$dataemp=explode(",",$empid);	
	
	

	if ($cekcutoff == "1") {
		$hasilcutoff = '';

		if (count($dataemp)>'1'){
			$str = "SELECT * FROM `tbaovertimea` where `empid` IN ".$empid." and cutstart='$datet1' and cutend='$datet2'";
		}else{
			//pastikan didalam empid tidak ada tanda()
			$posisi=strpos($empid,"(");			
			if ($posisi=='0'){				
				$posisi=strpos($empid,")");
				if ($posisi>0){					
					$empid=substr($empid,2,strlen($empid)-4);
				}
			}
			
			$str = "SELECT * FROM `tbaovertimea` where `empid`='$empid' and cutstart='$datet1' and cutend='$datet2'";
		}
		//echo "5817 FGC ".$str."<br>";
		$rcek2 = sql_query($str);
		$idxc = 0;
		while ($dcek2 = sql_fetch_array($rcek2, MYSQLI_ASSOC)) {
			$idxc++;
			if ($par=='sendatt'){
				if ($idxc == 1) {
					$empidxx=" empid IN ('".$dcek2['empid']."'";	
					$hasilc = " and `datem`='" . $dcek2['startdate'] . "'";
				} else {
					$empidxx.=",'".$dcek2['empid']."'";		
					$hasilc .= " or `datem`='" . $dcek2['startdate'] . "'";
				}
			}else{
				if ($idxc == 1) {
					$hasilc = "`datem`='" . $dcek2['startdate'] . "'";
				} else {
					$hasilc .= " or `datem`='" . $dcek2['startdate'] . "'";
				}
			}
		}

		if ($empidxx!=''){
			$empidxx.=")";
		}

		if ($hasilc!=''){
			$hasilcutoff=$empidxx. " ".$hasilc;
		}
		
		if ($hasilcutoff != '') {
			$datacutoff = " OR (" . $hasilcutoff . ")";
		}

		
	} else {
		$str = "SELECT * FROM `tbaovertimea` where `empid`='$empid' and startdate='$datet1'";
		// echo "4293 ".$str."<br>";
		$rcek2 = sql_query($str);
		$dcek2 = sql_fetch_array($rcek2, MYSQLI_ASSOC);
		$idx_data = $dcek2['idx_data_cut'];
		$cutstart = $dcek2['cutstart'];
		$cutend = $dcek2['cutend'];
	}
}

function Get_Susulan_Hitung_Overtime($empid, $datefr, $datetl)
{
	global $ot_susulan;
	global $meal_susulan;
	global $tran_susulan;
	global $desc_susulan;
	global $AdaSusulanOT;

	$AdaSusulanOT = 0;
	$ot_susulan = 0;
	$meal_susulan = 0;
	$tran_susulan = 0;
	$desc_susulan = 0;
	$str = "SELECT * FROM `tbaaddovertimea` where `empid`='$empid' and datefr='$datefr' and datetl='$datetl'";
	//echo "4344 " . $str . "<br>";
	$rcek = sql_query($str);
	while ($dcek = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
		$ot_susulan = $dcek['ot'];
		$meal_susulan = $dcek['meal'];
		$tran_susulan = $dcek['transport'];
		$desc_susulan = $dcek['descr'];
		$AdaSusulanOT = 1;
	}

	// echo "hasil ".$ot_susulan."<br>";

}
function HitungSalary_HarianLepas($empid, $empcatid, $datefr, $datetl, $pembagi)
{
	global $salarynew;
	global $grade;
	global $csakit;
	global $ccuti;
	global $cizin;
	global $chadir;
	global $calpha;
	global $cln;
	global $salary_day_phl;
	global $salary_perhour;
	global $jmlupah;
	global $jumlahhari;
	global $jumlahwaktu;
	global $shiftins;
	global $strbreak;
	global $shiftbreakin;
	global $shiftbreakout;
	global $ammount_grand_sal;
	global $ammount_day;
	global $ammount_waktu;

	//mendapatkan kehadiran pertgl
	$jumlahhari = 0;
	$jumlahwaktu = 0;
	$salary_perhour = '';
	$salary_day_phl = '';
	$tgl = '';
	$jmlupah = 0;
	$csakit = 0;
	$ccuti = 0;
	$cizin = 0;
	$chadir = 0;
	$calpha = 0;
	$cln = 0;
	$ammount_day=0;
	$ammount_waktu=0;
	
	//tambahan 22 sept 21
	//ada kasus periode oktober overtime 11-17 sept sudah didkirim
	//lalu dinonaktifkan tgl 20 sept 21
	//kemudian send payroll untuk oktober 21 (15-20 sept) tapi yang aktif saja yang dikirim, atik tidak dikirim
	//artinya data absen masih ada yaitu 15,16 dan 17 (ada 3 hari)
	//nah artinya kalau hitung attendance harus ada semua tgl contoh poses gaji 15-20 (berarti ada 6 hari)
	//kalau ada yang kurang hari berarti jangan di proses
	$tgl1 = new DateTime($datefr);
	$tgl2 = new DateTime($datetl);
	$hari = $tgl2->diff($tgl1)->days + 1;
	
	$cekstr = "select count(*) as total from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` between '" . $datefr . "' and '" . $datetl . "'";	
	$rcek1 = sql_query($cekstr);
	$dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC);
	$jum_hari=$dcek1['total'];
	
	if($jum_hari==$hari){ //end tambahan 22 sept 21
		$cekstr = "select * from rpt_dailytsa_fix_payroll where empid='" . $empid . "' and `datem` between '" . $datefr . "' and '" . $datetl . "'  order by `datem` asc";
		// echo "5931 asda " . $cekstr . "<br>";
		$rcek1 = sql_query($cekstr);
		while ($dcek1 = sql_fetch_array($rcek1, MYSQLI_ASSOC)) {
			if ($tgl <> $dcek1['datem']) {			
				// echo "6598 jumupah ".$jmlupah."<br>";
				//dibayar perjam
				//salary/30 (dapat hariannya)
				//kemudian harian/8 (dapat perjamnya)
				//untuk non shift dan shift 3 bayar 1 hari (8 jam), shift 1 dan 2 dibayar (7Jam) 

				//hitungan hari nonshift sama shift3 (8 kerja full)
				//hitungan waktu selain itu
				//sabtu kerja (5 jam)	
				if (($dcek1['totalworking']<>'00:00' || ($dcek1['timein']<>'00:00' && $dcek1['timein']<>'') || ($dcek1['leaveid']!='' ) && $dcek1['projectid']=='0')){//ditambahkan ini tgl 20 juli 20		
					
					
					//dirubah 22 maret 2021 kasus evinda tgl 9 maret 2021
					//1. kalau di centang dibayar (tentunya cek shift2 segala ya), cek :
					//- kalau ada in outnya maka apakah memenuhi jam kerja, kalau memenuhi maka bayar sesuai dengan jam kerjanya, tapi kalau nggak hitung waktu
					//- kalau tidak ada in out maka dibayar sesuai dengan yang seharusnya (full)
					//2. kalau tidak di centang berarti tidak dibayar
					if ($dcek1['projectid']=='0'){						
						GetSalaryByDate($empid, $empcatid, $dcek1['datem']);
						
						// echo  "6740 ->masuk if sini".$dcek1['datem']."<br/>";
						
						//dapatkan jam normal shiftnya
						$normalshift = $dcek1['normalhour']; 
						$diffworknormal = substr($normalshift, 0, 2);
						$difworkminute=substr($normalshift, 3, 2);
						if ($difworkminute>=25 && $difworkminute<='50'){
							$difworkminute=0.5;
						}elseif ($difworkminute>='51'){
							$difworkminute=1;
						}
						$diffworknormal+=$difworkminute;
						list($tgy, $tgm, $tgd) = explode("-", $dcek1['datem']);
						$difnormal = mktime(substr($normalshift, 0, 2), substr($normalshift, 3, 2), 0, $tgm, $tgd, $tgy);
						//edit by toto 23 nov 20
						//Sebelum diedit tgl 23 NOV 20 pake ini
						$working_jam = substr($dcek1['totalworking_bck'], 0, 2);
						$working_minute = substr($dcek1['totalworking_bck'], 3, 2);
						
						//lalu hitung dalam menit
						if ($working_minute >= 25 && $working_minute <= 54) {
							$working_time = sprintf('%02d', $working_jam) . ":30";
							$working_jam += 0.5; //30 menit				
						} elseif ($working_minute >= 55 && $working_minute <= 59) {
							$working_jam += 1; //60 menit
							$working_time = sprintf('%02d', $working_jam) . ":00";
						} else {
							$working_time = sprintf('%02d', $working_jam) . ":00";
						}
						
						list($tgy, $tgm, $tgd) = explode("-", $dcek1['datem']);
						$difworking = mktime(substr($working_time, 0, 2), substr($working_time, 3, 2), 0, $tgm, $tgd, $tgy);					
						if (($dcek1['day']=='0')) {	//diganti ini tgl 30 sept 20									
							$cekshift = strstr(strtolower($dcek1['shiftid']), "n");
							$cekshift = substr(strtolower($dcek1['shiftid']),0,1);
							if($cekshift<>"n"){
								$cekshift="";
							}
							$cekshift3 = strstr(strtolower($dcek1['shiftid']), "3a");
							$hitungharian = 0;	
							
							// echo "6787 checkshift=>".$dcek1['shiftid']."<br/>";
							
							if ($cekshift == "") {					
								if ($cekshift3 != "") {										
									$hitungharian = 1;
								}
							} elseif ($cekshift != "") {					
								if ($cekshift3 == "") {						
									$hitungharian = 1;
								}
							}
							// $hitungharian=0;

							//tamabahan tgl 27 juli 20
							//jika hitung harian cek lagi apakah jam kerjanya kurang dari normal?
							//kalau kurang maka hitung waktu, contoh dia pulang sebelm jam 12 siang
							//kejadian siti fatimah PACKING BOTTOM B agustsu, 15 juli 20- 21 juli 20 di tanggal (20 dan 21 dengan shift NK4)
							if ($hitungharian == 1) {
								if ($difworking<$difnormal)	{
									//ada kasus kurniawan tgl 28-4 aug tugas luar dan itu harus dibayar
									//untuk shift yang ada n dan ada 3
									if ($cekshift!='' || $cekshift3!=''){
										$hitungharian=1;
									}else{
										$hitungharian=0;
									}								
								}
							}
							//end tamabhan 27 juli 20						
							if ($working_jam=='00'){						
								//ini artinya tidak ada data in dan outnya atau ada in saja sehingga jam kerja 0
								//nah kalau masuk kesini kan artinya di bayar, berarti bayar penuh
								//penambahan tgl 22 maret 2021
								//cek ada inputan di leave atau ngga, kalau ada berarti dibayar							
								if ($dcek1['leaveid']!=''){
									$working_jam=$diffworknormal;
									$difworking = $difnormal;								
								}
							}

							if ($hitungharian == 1) {
								
								if ($difworking >= $difnormal){
									
									if ($dcek1['timein']<>'00:00' || $dcek1['timein']<>''){																				
										if ($hitungharian == 1) {
											// echo "6824 ".$salary_day_phl."<br/>";
											$jumlahhari++;
											$jmlupah += $salary_day_phl;
											$ammount_day+=$salary_day_phl;
										} else {
											$jumlahwaktu += $working_jam;
											$ammount_waktu+=($working_jam) * $salary_perhour;
											$jmlupah += ($working_jam) * $salary_perhour;										
										}
									}
								} else {													
									$jumlahwaktu += $working_jam;
									$jmlupah += ($working_jam) * $salary_perhour;
									$ammount_waktu+=($working_jam) * $salary_perhour;//lupa baru diisi tgl 12 okt 20																					
								}
							} else {							
								//hitung waktu			
								if ($dcek1['timein']<>'00:00' || $dcek1['timein']<>'' ){													
									if ($difworking >= $difnormal) {
										$jumlahwaktu += $diffworknormal;
										$jmlupah += ($diffworknormal) * $salary_perhour;
										$ammount_waktu+=($diffworknormal) * $salary_perhour;									
									} else {
										$jumlahwaktu += $working_jam;
										$jmlupah += ($working_jam) * $salary_perhour;
										$ammount_waktu+=($working_jam) * $salary_perhour;
									}
								}
							}
						}
					}				
				}
			}
			$tgl = $dcek1['datem'];
		}
	}
	
	// echo "masuk sini->".$ammount_waktu;
}




function GetSalaryByDate($empid, $empcatids, $datet)
{
	global $salarynew;
	global $grade;
	global $hiredate;
	global $basicsalary;
	global $mk_inmonth;
	global $mk_inyear;
	global $pembagigaji;
	global $salary_day_phl;
	global $salary_perhour;
	global $kenaikanbaru;
	global $salaryold;
	global $empstsidx;
	global $pointofdatex;
	global $process;
	
	$S_ty="SELECT empstsid,pointofdate FROM `tbempinfa` WHERE `empid`='".$empid."'";
	$Q_ty=sql_query($S_ty);
	$D_ty=sql_fetch_array($Q_ty,1);
	$empstsidx=$D_ty['empstsid']; 
	$pointofdatex=$D_ty['pointofdate'];
	
	$salarynew = '';
	$salaryold = '';
	$salary_day_phl = '';
	$salary_perhour = '';
	$kenaikanbaru = '0';
	$grade = 'UMR';
	$mk_inyear = '';

	$idxsal = 0;
	$cekstrg = "select * from tbempprssalarya where empid='" . $empid . "' and `date`<='" . $datet . "' order by date desc";

	// echo "cek 6850 ".$empid." ".$cekstrg."<br>";
	$rcekg = sql_query($cekstrg);
	while ($dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC)) {
		$idxsal++;
		if ($idxsal == 1) {
			$salarynew = decrypt($dcekg['salarynew']);
			$tglnaik = explode("-", $dcekg['date']);
			$tglprocess = explode("-", $datet);
			if (($tglnaik[0] . "-" . $tglnaik[1]) == ($tglprocess[0] . "-" . $tglprocess[1])) {
				$kenaikanbaru = '1';
			}
		}

		if ($kenaikanbaru == "1") {
			if ($idxsal == 2) {
				//gaji lama pakai ini
				$salaryold = decrypt($dcekg['salarynew']);
			}
		}
	}
	//echo "6870 sal ".$empid." new ".$salarynew." old ".$salaryold." grd ".$$dcekg['gradeid']."<br>";
	//cek namagrade
	$cekstrg = "select * from tbpaygradea where gradeid='" . $dcekg['gradeid'] . "'";
	$rcekg = sql_query($cekstrg);
	$dcekg = sql_fetch_array($rcekg, MYSQLI_ASSOC);
	$grade = $dcekg['gradename'];
	if ($salarynew == '') {
		//ambil grade default		
		$scr = "SELECT * FROM `tbpaygradea` where def_salary='1'";
		$sqls = sql_query($scr);
		$rds = sql_fetch_array($sqls, MYSQLI_ASSOC);
		$salarynew = $rds['ammountfr'];
		$grade = $rds['gradename'];
	}
	$basicsalary = $salarynew;
	//echo "6885 cat ".$empid." ".$empcatids." sly ".$salarynew." sts ".$empstsidx." mk ".$mk_inyear." dt ".$datet." procs ".$process."<br>";
	if ($empcatids == '2,Operator') {
		//echo "6882 =>".$hiredate."<br/>";
		if ($process == 2) { //baca masa kerja
			masakerja($pointofdatex,$datet); 
		}else{
			masakerja($hiredate,$datet);
		}
		//fix dulu deh setiap tahun tambah 3000
		//in bulan 0-1 tahun pakai UMR
		//>1 thn - 2 thn = +3000
		//>2 thn - 5 thn = 6000
		//>5 thn - 10 thn = 9000
		//>10 thn - 20 thn = 12000
		//>20 thn = 15000
		$grade = "A";
		 //echo "6141 hire ".$hiredate." mk ".$mk_inyear."<br>";
		if (($mk_inyear >= 1) && ($empstsidx=="2,Permanent")) {
			//hitung tahun
			if ($mk_inyear > 1 && $mk_inyear < 2) {
				$salarynew += 3000;
				if ($salaryold <> '') {
					$salaryold += 3000;
				}
				// echo "masuk sini".$mk_inyear;

				$grade = "B";
			} elseif ($mk_inyear >= 2 && $mk_inyear < 5) {
				$salarynew += 6000;
				if ($salaryold <> '') {
					$salaryold += 6000;
				}
				$grade = "C";
			} elseif ($mk_inyear >= 5 && $mk_inyear < 10) {
				$salarynew += 9000;
				if ($salaryold <> '') {
					$salaryold += 9000;
				}
				$grade = "D";
			} elseif ($mk_inyear >= 10 && $mk_inyear <= 20) {
				$salarynew += 12000;
				if ($salaryold <> '') {
					$salaryold += 12000;
				}
				$grade = "E";
			} elseif ($mk_inyear > 20) {
				$salarynew += 15000;
				if ($salaryold <> '') {
					$salaryold += 15000;
				}
				$grade = "F";
			}
		}

		// echo "Jumlahhari ".$hasil." Bilan ".$inmonth." thun ".$inyear."<br>";
		// echo "Salarynew ".$salarynew."<br><br>";
	} elseif ($empcatids == '3,Harian Lepas') {
		// echo "6949 ->".$salarynew."<br/>";
		$salary_day_phl = round($salarynew / $pembagigaji);
		//echo "5900 salperday ".$salary_day_phl."<br>";
		//echo "6000 pembagi ".$pembagigaji."<br>";
		//$salary_perhour = ceil($salary_day_phl / 8); //pembulatan keatas
		$salary_perhour = round($salary_day_phl / 8);

		//tamabahan toto 13 jan 21
		if ($salary_perhour==0){
			$salary_perhour=17818;
		}
	}

	//echo "6955 hasil ".$empid." grd ".$grade." sly ".$salarynew." sts ".$empstsidx." mk ".$mk_inyear."<br>";

}

function masakerja($hiredate,$akhir)
{
	global $mk_inmonth;
	global $mk_inyear;

	$tanggal = new DateTime($hiredate);
	$sekarang = new DateTime();

	$tanggal=date_create($hiredate);
	$sekarang=date_create($akhir);
	$hasil=date_diff($tanggal,$sekarang);

	//echo "6023 hire ".$hiredate." akhir ".$akhir." hasilnya tahun ".$hasil->y." bukan ".$hasil->m." hari ".$hasil->days." <br>";

	//echo "6019 hiredate ".$tanggal." skr
	//$perbedaan = $tanggal->diff($sekarang);
	$mk_inyear = $hasil->y.".".$hasil->m;//$perbedaan->y;

	 //echo "hire ".$hiredate." tahun ".$mk_inyear."<br>";
}

function masakerja_thr($hiredate,$akhir)
{
	global $mk_inmonth_thr;
	global $mk_inyear_thr;

	$tanggal = new DateTime($hiredate);
	$sekarang = new DateTime();

	$tanggal=date_create($hiredate);
	$sekarang=date_create($akhir);
	$hasil=date_diff($tanggal,$sekarang);

	$mk_inyear_thr=$hasil->y;
	$mk_inmonth_thr=$hasil->m;
}

function GetManualHL($empid,$processid,$datefr,$datetl){
	global $addhari;
	global $addwaktu;
	global $addshift2;
	global $addshift3;
	global $adddescr;
	global $addharimeal;
	global $addharitransport;
	global $addmoney;

	$sqlhl="select * from `tbamanualhla` where empid='".$empid."' and processid='".$processid."' and datefr='".$datefr."' and datetl='".$datetl."'";
	//echo "QUERY ".$sqlhl."<br>";
	$sqlshl = sql_query($sqlhl);
	$rhl = sql_fetch_array($sqlshl, MYSQLI_ASSOC);
	$addhari = $rhl['hari'];
	$addwaktu = $rhl['waktu'];
	$addshift2 = $rhl['shift2'];
	$addshift3 = $rhl['shift3'];
	$addharimeal=$rhl['jml_hari_meal'];
	$addharitransport=$rhl['jml_hari_transport'];
	$adddescr = $rhl['descr'];
	$addmoney = $rhl['addmoney'];

	//echo "5995 hasil addhari ".$addhari." adwaktu ".$addwaktu." addshift2 ".$addshift2." addshift3 ".$addshift3." descr ".$adddescr."<br><br>";

}

function GetNilaiOvertime($datecheck){
	$hasil=0;
	$sqlhl="SELECT * FROM `tbpayovertimea` WHERE '$datecheck' BETWEEN `startdate` AND `enddate`";	
	//echo "7085 ".$sqlhl."<br>";
	$sqlshl = sql_query($sqlhl);
	$rhl = sql_fetch_array($sqlshl, MYSQLI_ASSOC);
	$hasil=$rhl['ammount'];
	// echo "7089 ".$hasil."<br>";
	return $hasil;    
}