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


$output = "<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
$output .= "<span style=\"font-size: 14px; font-weight: bold;\">SALARY SLIP THR DETAILS</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $emp_cat[1]</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";

$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb $wd $fw\">ID</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 250px; $fw\">Name</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">Tanggal Masuk</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">Tanggal THR</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">Masa Kerja</td>";
				if ($category != '3,Harian Lepas') {
					$output .= "<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 50px; $fw\">Grade</td> ";
				}

				$output .= "<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">JML UPAH</td>
				<td align=\"center\"  valign=\"middle\"  style=\"$bg $brtb width: 150px; $fw\">Total THR</td>		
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

$query = "SELECT * FROM `tbpayprocessa_thr` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE  a.`datefr`='$DT1' AND a.`datetl`='$DT2'";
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
$noUrut = 0;
$Total_JML_UPAH =0;
$Total_JML_THR =0;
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
		$sql2 = "select * from tbpayprocessa_thr where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";            
		$sqlc2 = sql_query($sql2);
		$rc2 = sql_fetch_array($sqlc2, MYSQLI_ASSOC);
		//end filter		
		if ($rc2['ammount_thr']!='0' || $rc2['ammount_thr']!=''){
			list($deptid, $deptname) = explode(",", $r["deptid"]);
			list($titleid, $titlename) = explode(",", $r["titleid"]);

			// echo $deptidfilter . "!=" . $r['deptid'] . "<br>";
			if ($deptidfilter != $r['deptid']) {
				if ($Total_JML_THR <> 0) {

					if ($category != '3,Harian Lepas') {
						$output .= "<tr><td align=\"left\" colspan=\"7\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";							
					}else{
						$output .= "<tr><td align=\"left\" colspan=\"6\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";							
					}
					

					$output .= "<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($Total_JML_UPAH) . "</td>							
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($Total_JML_THR) . "</td>
						</tr>";

					$output .= "
						<tr>
							<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
						</tr>";
				}
				$Total_JML_UPAH =0;
				$Total_JML_THR =0;


				$buatbaru = 1;
				$noUrut = 1;
			} else {
				$buatbaru = 0;
				$noUrut++;
			}

			//mendapatkan detail dari tbpayprocess_phl
			$sqlrr = "select * from tbpayprocessa_thr where empid='" . $r['empid'] . "' and datefr='" . $r['datefr'] . "' and datetl='" . $r['datetl'] . "'";
			//echo $sqlrr . "<br>";
			$sqlc = sql_query($sqlrr);
			$rc = sql_fetch_array($sqlc, MYSQLI_ASSOC);


			$jml_upah = $rc['jml_upah'];
			$jml_thr=$rc['ammount_thr'];
			
			$Total_JML_UPAH += $jml_upah;			
			$Total_JML_THR += $jml_thr;

			$GTotal_JML_UPAH += $jml_upah;			
			$GTotal_JML_THR += $jml_thr;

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
						<td align=\"left\" style=\"$brtb\">" . $r["firstname"]." ".$r["midname"]." ".$r["lastname"]."</td>
						<td align=\"center\" style=\"$brtb\">" . date('d-M-Y',strtotime($rc['hiredate'])) . " fdhjks</td>				
						<td align=\"center\" style=\"$brtb\">" . date('d-M-Y',strtotime($rc['datepay'])) . "</td>				
						<td align=\"left\" style=\"$brtb\">" . $r["masa_kerja"]."</td>";

						if ($category != '3,Harian Lepas') {
							$output .= "<td align=\"left\" style=\"$brtb\">" . $r["grade_sal"]."</td>";						
						}
						$output .= "<td align=\"center\" style=\"$brtb\">" . number_format(floatval($jml_upah), 0, '.', ',') . "</td>
						<td align=\"center\" style=\"$brtb\">" . number_format(floatval($jml_thr), 0, '.', ',') . "</td>";
	$deptidfilter = $r["deptid"];
		}
	
	}
}

if ($Total_JML_THR <> 0) {
	if ($category != '3,Harian Lepas') {
		$output .= "<tr><td align=\"left\" colspan=\"7\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";							
	}else{
		$output .= "<tr><td align=\"left\" colspan=\"6\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";							
	}
	

	$output .= "<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($Total_JML_UPAH) . "</td>							
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($Total_JML_THR) . "</td>
		</tr>";

	$output .= "
		<tr>
			<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
		</tr>";
}


if ($category != '3,Harian Lepas') {
	$output .= "<tr><td align=\"left\" colspan=\"7\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>";							
}else{
	$output .= "<tr><td align=\"left\" colspan=\"6\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>";							
}


$output .= "<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTotal_JML_UPAH) . "</td>							
		<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($GTotal_JML_THR) . "</td>
	</tr>";


$timefile = $from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);

header("Content-Disposition: attachment; filename=salaryslip_thr" . $timefile . ".xls");
header("Content-Type: application/vnd.ms-excel");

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
