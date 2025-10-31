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
#FFFFFF

$wd = "width: 135px;";
$wd2 = "width: 25px;";
$wd3 = "width: 110px;";
$fw = "font-weight: bold;";
$fn = "mso-number-format:\#\,\#\#0";
$fs = "mso-number-format:\@";
$fp = "mso-number-format:0%";
$fd = "mso-number-format:dd\ mmmm\ yyyy";


/*$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$companyid=$_POST['companyid'];
		$process=$_POST['process'];
		$shfilter=$_POST['shfilter'];*/

$username = getMyCookies('keico_username');
// $empid=str_replace("*","",getMyCookies('empid'));	
// $deptid=str_replace("*","",getMyCookies('deptid'));
// $titleid=str_replace("*","",getMyCookies('titleid'));
// $companyids=getMyCookies('companyid');
// $category=getMyCookies('category');
$periode = getMyCookies('periode');
// $process=getMyCookies('process');
// $from_month=getMyCookies('from_month');
// $from_years=getMyCookies('from_years');
$grpreport = getMyCookies('grpreport');
// $shfilter=getMyCookies('shfilter');
// $cc=getMyCookies('cc');
// echo "cek ".$from_years.",".$from_month.",".$process.",".$category.",".$cc."<br>";


// echo "empi ".$empid;exit;

$date1 = date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
$date2 = date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));

GetCuttOFF($from_years, $from_month, $process, $category, $cc);

$DT1 = $cut1; //date("Y-m-d", strtotime($date1));
$DT2 = $cut2; //date("Y-m-d", strtotime($date2));

// echo $DT1."--".$DT2;
// EXIT;

$output = "<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
$output .= "<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF DETAILS</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";

$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb $wd $fw\">ID</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>
				<td align=\"center\" valign=\"middle\" colspan=\"6\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brt $wd $fw\">Total</td>				
			</tr>
			<tr>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brb $wd $fw height: 25px;\">WAKTU</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brb $wd $fw height: 25px;\">(Rp.)</td>";


$output .= "	
				<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brb $wd $fw font-size: 10px;\">TRANSPORT</td>
				<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brb $wd $fw font-size: 10px;\">KONSUMSI</td>
			</tr>";

$output .= "	
				<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">JLH_HARI</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.)</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">JLH_HARI</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.)</td>
			</tr>";

$NO = 0;

$where = "";

if ($empid != "" && $empid <> "*") {
	$where .= " and b.`empid`='$empid'";
}
if ($deptid != "") {
	$where .= " and b.`deptid`='$deptid'";
}
if ($titleid != "") {
	$where .= " and b.`titleid`='$titleid'";
}


$query = "SELECT a.*, b.* FROM `tbpayprocessa_overtime` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE
          (b.`empcatid`='$category') and	(a.`datestart`='$DT1' AND a.`dateend`='$DT2') {$where} and totalot<>'0'";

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
// $query.=" ORDER BY b.`deptid`,b.`firstname`";


//echo $query;
//exit;
$gt_perrecord = 0;
$deptidfilter = "";
$gtot_ot = 0;
$gtot_val_ot = 0;
$gtot_day_tran = 0;
$gtot_val_tran = 0;
$gtot_day_meal = 0;
$gtot_val_meal = 0;
$gtot_gt_record = 0;

$mysql1 = sql_query($querygrpby);
while ($r1 = sql_fetch_array($mysql1, MYSQLI_ASSOC)) {
	$div_detail = explode(",", $r1['divisionid']);

	//buat looping per divisi
	$querydetail1 = $querydetail . " and b.`divisionid`='" . $r1['divisionid'] . "' order by b.`deptid`,b.`firstname`";
	// echo $querydetail1."<br>";
	$sql = sql_query($querydetail1);
	while ($r = sql_fetch_array($sql, MYSQLI_ASSOC)) {
		list($deptid, $deptname) = explode(",", $r["deptid"]);
		list($titleid, $titlename) = explode(",", $r["titleid"]);

		if ($deptidfilter != $r['deptid']) {
			if ($tot_ot <> 0) {
				$output .= "
					<tr>
						<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_ot}</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_ot) . "</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_day_tran}</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_tran) . "</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_day_meal}</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_meal) . "</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_gt_record) . "</td>
					</tr>";

				$output .= "
					<tr>
						<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
					</tr>";
			}

			$tot_ot = 0;
			$tot_val_ot = 0;
			$tot_day_tran = 0;
			$tot_val_tran = 0;
			$tot_day_meal = 0;
			$tot_val_meal = 0;
			$tot_gt_record = 0;

			$buatbaru = 1;
			$noUrut = 1;
		} else {
			$buatbaru = 0;
			$noUrut++;
		}



		$valtransport = '0';
		if ($r["day_transport"] > 0) {
			$valtransport = rupiah($r["valuetransport"]);
			$tot_val_tran += $r["valuetransport"];
			$gtot_val_tran += $r["valuetransport"];
		}

		$valmeal = '0';
		if ($r["day_meal"] > 0) {
			$valmeal = rupiah($r["valuemeal"]);
			$tot_val_meal += $r["valuemeal"];
			$gtot_val_meal += $r["valuemeal"];
		}


		$gt_perrecord = $r["value_ot"] + $r["val_all_transport"] + $r["val_all_meal"];

		$tot_ot += $r["totalot"];
		$tot_val_ot += $r["value_ot"];
		$tot_day_tran += $r["day_transport"];
		$tot_day_meal += $r["day_meal"];
		$tot_gt_record += $gt_perrecord;

		$gtot_ot += $r["totalot"];
		$gtot_val_ot += $r["value_ot"];
		$gtot_day_tran += $r["day_transport"];
		$gtot_day_meal += $r["day_meal"];
		$gtot_gt_record += $gt_perrecord;

		if ($buatbaru == 1) {

			$output .= "
				<tr>
					<td align=\"left\" colspan=\"10\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">(" . $div_detail[1] . ") " . $deptname . "</td>
				</tr>";
		}


		$output .= "
				<tr>
					<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
					<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
					<td align=\"left\" style=\"$brtb\">" . $r["firstname"] . " " . $r["midname"] . " " . $r["lastname"] . "</td>
					<td align=\"middle\" style=\"$brtb\">" . $r["totalot"] . "</td>
					<td align=\"middle\" style=\"$brtb\">" . rupiah($r["value_ot"]) . "</td>
					<td align=\"middle\" style=\"$brtb\">" . $r["day_transport"] . "</td>
					<td align=\"middle\" style=\"$brtb\">" . $valtransport . "</td>
					<td align=\"middle\" style=\"$brtb\">" . $r["day_meal"] . "</td>
					<td align=\"middle\" style=\"$brtb\">" . $valmeal . "</td>
					<td align=\"middle\" style=\"$brtb\">" . rupiah($gt_perrecord) . "</td>
				</tr>";
		$deptidfilter = $r['deptid'];
	}
} //ahir while

if ($tot_ot <> 0) {
	$output .= "
		<tr>
			<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_ot}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_ot) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_day_tran}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_tran) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$tot_day_meal}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_meal) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_gt_record) . "</td>
		</tr>";

	$output .= "
		<tr>
			<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
		</tr>";
}

$output .= "
		<tr>
			<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRANDTOTAL</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$gtot_ot}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_ot) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$gtot_day_tran}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_tran) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">{$gtot_day_meal}</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_meal) . "</td>
			<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_gt_record) . "</td>
		</tr>";



$timefile = $from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);

header("Content-Disposition: attachment; filename=overtimeslip" . $timefile . ".xls");
header("Content-Type: application/vnd.ms-excel");

echo $output;
