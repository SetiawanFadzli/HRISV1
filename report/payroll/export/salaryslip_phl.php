<?php
function rupiah($angka)
{

	$hasil_rupiah = number_format(round(floatval($angka)), 0, '.', ','); //number_format($angka,2,',','.');
	return $hasil_rupiah;
}

$bl = "border-left: 1px solid #666;";
$br = "border-right: 1px solid #666;";
$bt = "border-top: 1px solid #666;";
$bb = "border-bottom: 1px solid #666;";
$bbs = "border-bottom: 1px double #666;";
$brtb = "border: 1px solid #666;";
$brtbs = "border: 1px solid #666; $bbs";
$brt = $br . " " . $bt;
$brb = $br . " " . $bb;
$brtb = $br . " " . $bt . " " . $bb;
$bg = "background: #CCC;";
$bgtd = "background: #EDBB99;";
$bgtdtotal = "background: #C0C0C0;";
$bgtdbatas = "background: #FFFFFF;";
$wd = "width: 135px;";
$wd2 = "width: 25px;";
$wd3 = "width: 110px;";
$fw = "font-weight: bold;";
$fn = "mso-number-format:\#\,\#\#0";
$fs = "mso-number-format:\@";
$fp = "mso-number-format:0%";
$fd = "mso-number-format:dd\ mmmm\ yyyy";


$username = getMyCookies('keico_username');
$empid = str_replace("*", "", $_POST["empid"]);
$deptid = str_replace("*", "", $_POST['deptid']);
$titleid = str_replace("*", "", $_POST['titleid']);
$companyids = $_POST['companyid'];
$category = $_POST["category"];
// $periode=getMyCookies('periode');
$process = $_POST['process'];
$from_month = $_POST["from_month"];
$from_years = $_POST["from_years"];

$cc = '';
if (isset($_POST['cutoff'])) {
	$cc = $_POST['cutoff'];
}

// echo "empi ".$empid;exit;

$date1 = date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
$date2 = date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));

GetCuttOFF($from_years, $from_month, $process, $category, $cc);

$DT1 = $cut1; //date("Y-m-d", strtotime($date1));
$DT2 = $cut2; //date("Y-m-d", strtotime($date2));

$emp_cat = explode(",", $category);

$count = 0;
$sqlquery = "SELECT * FROM `tbpayleveltrka` WHERE `leveltrk` like '%" . $emp_cat[1] . "%'";
$Rquery = sql_query($sqlquery);
while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
	$num = 0;
	$plsDescTmp = array();
	$minDescTmp = array();
	for ($i = 1; $i <= 50; $i++) {
		if ($data["desc" . $i] != "") {
			if (substr($data["disparr"], $i, 1) == "c") {
				$num++;

				if (substr($data["parr"], $i, 1) == "+") {
					$plsDescTmp[$num] = $data["desc" . $i];
					// echo "Tambah++++++++++ ".$data["desc" . $i]."<br>";
				} else if (strtolower(substr($data["parr"], $i, 1)) == "t") {
					$plsDescTmp[$num] = $data["desc" . $i];
					$minDescTmp[$num] = $data["desc" . $i];
					// echo "TTTTTT==> ".$data["desc" . $i]."<br>";
				} else if (substr($data["parr"], $i, 1) == "-") {
					$minDescTmp[$num] = $data["desc" . $i];
					// echo "Kurang--- ".$data["desc" . $i]."<br>";
				}
			}
		}
	}

	if ($num > $count) {
		$count = $num;
		$plsDesc = $plsDescTmp;
		$minDesc = $minDescTmp;
	}
}

$output = "<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
$output .= "<span style=\"font-size: 14px; font-weight: bold;\">SALARY SLIP DETAILS</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";

$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" rowspan=\"3\" valign=\"middle\"  style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" rowspan=\"3\" valign=\"middle\"  style=\"$bg $brtb $wd $fw\">ID</td>
				<td align=\"center\" rowspan=\"3\" valign=\"middle\"  style=\"$bg $brtb width: 250px; $fw\">Name</td>
				<td align=\"center\" colspan=\"4\" valign=\"middle\"  style=\"$bg $brtb $wd $fw height: 25px;\">JUMLAH KERJA</td>
				<td align=\"center\" colspan=\"4\" valign=\"middle\"  style=\"$bg $brtb $wd $fw height: 25px;\">SHIFT II/III</td>
				<td rowspan=\"3\" align=\"center\" valign=\"middle\"  style=\"$bg $brtb width: 250px; $fw\">TOTAL</td>				
			</tr>";

$output .= "<tr>
				
				
				
				
				<td align=\"left\" rowspan=\"2\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">HARI</td>
				<td align=\"left\" rowspan=\"2\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">(Rp.)</td>
				<td align=\"left\" rowspan=\"2\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">WAKTU</td>
				<td align=\"left\" rowspan=\"2\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">(Rp.)</td>
				<td align=\"left\" colspan=\"2\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">JUMLAH_HARI</td>
				<td align=\"left\" colspan=\"2\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">(Rp.)</td>
				
			</tr>";

$output .= "<tr>
				
				<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">SHIFT II</td>
				<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">SHIFT III</td>
				<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">SHIFT II</td>
				<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">SHIFT III</td>
				
				
				
				
			</tr>";




$NO = 0;



if ($empid != "") {
	$where .= " and b.`empid`='$empid'";
}
if ($deptid != "") {
	$where .= " and b.`deptid`='$deptid'";
}
if ($mytitle != "") {
	$where .= " and b.`titleid`='$titleid'";
}

$query = "SELECT * FROM `tbpayprocessa` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
			a.`datefr`='$DT1' AND a.`datetl`='$DT2'";
//$query .= " AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active') and b.`empactive`='Active' and b.`empcatid`='$category'";
$query .= " AND (b.`empstsid`<>'5,Expatriate' and b.`empstsid`<>'6,Outsourcing' and b.`empstsid`<>'3,Not Active') and b.`empcatid`='$category'";


if (!empty($companyids)) $query .= " AND b.`companyid`='$companyids'";
if ($email == 'yes') {
	$query .= " AND b.`email`<>''";
}
$query .= $myemp . $mydept . $mytitle;

//echo "awal ".$query."<br>";die;
$div_cutt = explode(",", $cuttoff_divisionid);
$sqlRr = "";
for ($jj = 0; $jj <= count($div_cutt) - 1; $jj++) {
	if ($jj > 0) {
		$sqlRr .= " or ";
	}
	$sqlRr .= "b.`divisionid` like '%" . $div_cutt[$jj] . "%'";
}
$query .= " and (" . $sqlRr . ")";
$querygrpby = $query . " group by b.`divisionid`";
$querydetail = $query;
// echo $query;
// exit;
$deptdetail = '';
$GT_totalot = 0;
$GT_valueot = 0;
$GT_daytransport = 0;
$GT_valuetransport = 0;
$GT_daymeal = 0;
$GT_total = 0;
$GT_valuemeal = 0;
$noUrut = 0;

$GTot_hari = 0;
$GTot_salperday = 0;
$GTot_waktu = 0;
$GTot_salperwaktu = 0;
$GTot_shift2 = 0;
$GTot_shift3 = 0;
$GTot_allwshift2 = 0;
$GTot_allwshift3 = 0;
$GTot_total = 0;

//echo $querygrpby;
//die;
$mysql = sql_query($querygrpby);
while ($r1 = sql_fetch_array($mysql, MYSQLI_ASSOC)) {
	$div_detail = explode(",", $r1['divisionid']);
	$buatbaru=0;
	//buat looping per divisi
	$querydetail1 = $querydetail . " and b.`divisionid`='" . $r1['divisionid'] . "' order by b.`deptid`,b.`firstname`";
	//echo $querydetail1 . "<br>";
	$sql = sql_query($querydetail1);
	while ($r = sql_fetch_array($sql, MYSQLI_ASSOC)) {
		//echo "empid " . $r["empid"] . "<br>";
		//untuk memfilter jika datanya kosong gak usah ditampilkan
		$sql2 = "select * from tbpayprocessa_phl where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";            
		$sqlc2 = sql_query($sql2);
		//echo $sql2."<br>";
		$rc2 = sql_fetch_array($sqlc2, MYSQLI_ASSOC);
		//end filter		
		if ($rc2['jml_hari']!='0' || $rc2['jml_waktu']!='0'){
			list($deptid, $deptname) = explode(",", $r["deptid"]);
			list($titleid, $titlename) = explode(",", $r["titleid"]);

			// echo $deptidfilter . "!=" . $r['deptid'] . "<br>";
			if ($deptidfilter != $r['deptid']) {
				if ($GT_total <> 0) {
					$output .= "
						<tr>
							<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_hari}</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_salperday) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . ($GT_waktu) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_salperwaktu) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_shift2}</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_shift3}</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_allwshift2) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_allwshift3) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_total) . "</td>
						</tr>";

					$output .= "
						<tr>
							<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
						</tr>";
				}

				$GT_hari = 0;
				$GT_salperday = 0;
				$GT_waktu = 0;
				$GT_salperwaktu = 0;
				$GT_shift2 = 0;
				$GT_shift3 = 0;
				$GT_allwshift2 = 0;
				$GT_allwshift3 = 0;

				$GT_total = 0;


				$buatbaru = 1;
				$noUrut = 1;
			} else {
				$buatbaru = 0;
				$noUrut++;
			}

			//mendapatkan detail dari tbpayprocess_phl
			$sqlrr = "select * from tbpayprocessa_phl where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";
			//echo "265 ".$sqlrr . "<br>";
			$sqlc = sql_query($sqlrr);
			$rc = sql_fetch_array($sqlc, MYSQLI_ASSOC);

			$salaryperday = $rc['amount_hari'] ;//$rc['jml_hari'] * $rc['salaryperday'];

			$salary = $rc['jml_waktu'] * $rc['salaryperhour'];


			//if ($r['empid']=='61000597'){
			//	echo "sal total ".$salaryperday ."=". $rc['jml_hari'] ."*". $rc['salaryperday']."<br>";
			//}
			$allw_shift2 = $rc['jml_shift2'] * $rc['ammount_shift2'];
			$allw_shift3 = $rc['jml_shift3'] * $rc['ammount_shift3'];

			$allw_shift = ($rc['jml_shift2'] * $rc['ammount_shift2']) + ($rc['jml_shift3'] * $rc['ammount_shift3']);
			$totalterima = round($rc['ammount_grand_sal'] + $allw_shift + $rc['addmoney']);//round($salaryperday + $salary + $allw_shift);
			$TOTAL = pembulatanin100($totalterima);

			//echo "grands ".$rc['ammount_grand_sal'] ." + allw shift ".$allw_shift." total ".$TOTAL."<br>";


			$GT_hari +=  $rc['jml_hari'];
			$GT_salperday += $salaryperday;
			$GT_waktu += $rc['jml_waktu'];
			$GT_salperwaktu += $salary;
			$GT_shift2 += $rc['jml_shift2'];
			$GT_shift3 += $rc['jml_shift3'];
			$GT_allwshift2 += $allw_shift2;
			$GT_allwshift3 += $allw_shift3;
			$GT_total += $TOTAL;


			$GTot_hari +=  $rc['jml_hari'];
			$GTot_salperday += $salaryperday;
			$GTot_waktu += $rc['jml_waktu'];
			$GTot_salperwaktu += $salary;
			$GTot_shift2 += $rc['jml_shift2'];
			$GTot_shift3 += $rc['jml_shift3'];
			$GTot_allwshift2 += $allw_shift2;
			$GTot_allwshift3 += $allw_shift3;
			$GTot_total += $TOTAL;



			if ($buatbaru == 1) {

				$output .= "
					<tr>
						<td align=\"left\" colspan=\"12\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">(" . $div_detail[1] . ") " . $deptname . "</td>
					</tr>";
			}

			$NO++;
			$output .= "
					<tr>
						<td align=\"right\" style=\"$brtbs $fn\">{$noUrut}</td>
						<td align=\"left\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
						<td align=\"left\" style=\"$brtb\">" . $r["name"]."</td>
						<td align=\"center\" style=\"$brtb\">" . $rc['jml_hari'] . "</td>				
						<td align=\"center\" style=\"$brtb\">" . number_format(floatval($salaryperday), 0, '.', ',') . "</td>
						<td align=\"center\" style=\"$brtb\">" . $rc['jml_waktu'] . "</td>
						<td align=\"center\" style=\"$brtb\">" .  number_format(floatval($salary), 0, '.', ',') . "</td>

						<td align=\"center\" style=\"$brtb\">" . $rc['jml_shift2'] . "</td>
						<td align=\"center\" style=\"$brtb\">" . $rc['jml_shift3'] . "</td>
						<td align=\"center\" style=\"$brtb\">" .  number_format(floatval($allw_shift2), 0, '.', ',') . "</td>
						<td align=\"center\" style=\"$brtb\">" .  number_format(floatval($allw_shift3), 0, '.', ',') . "</td>
						<td align=\"center\" style=\"$brtb\">" .  number_format(floatval($TOTAL), 0, '.', ',') . "</td>";
	$deptidfilter = $r["deptid"];
		}
	
	}
}
if ($GT_total <> 0) {
	$output .= "
		<tr>
			<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_hari}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_salperday) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . ($GT_waktu) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_salperwaktu) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_shift2}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GT_shift3}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_allwshift2) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_allwshift3) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GT_total) . "</td>
		</tr>";

	$output .= "
		<tr>
			<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
		</tr>";
}


$output .= "
		<tr>
			<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRANDTOTAL</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GTot_hari}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTot_salperday) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GTot_waktu}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTot_salperwaktu) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GTot_shift2}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$GTot_shift3}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTot_allwshift2) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTot_allwshift3) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTot_total) . "</td>
		</tr>";



$timefile = $from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
//die;
//header("Content-Disposition: attachment; filename=salaryslip" . $timefile . ".xls");
//header("Content-Type: application/vnd.ms-excel");

echo $output;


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
