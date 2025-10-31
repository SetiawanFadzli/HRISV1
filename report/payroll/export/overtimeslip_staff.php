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
		$selectopt = $_POST['selectopt'];
		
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

if ($selectopt=="1"){
	$output .= "<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF OVERTIME</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
	$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
				<tr>
					<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb $wd $fw\">ID</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>
					<td align=\"center\" valign=\"middle\" colspan=\"6\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brt $wd $fw\">Total</td>				
					<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brt $wd $fw\">TTD</td>		
				</tr>";
				$output .= "<tr><td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brb $wd $fw font-size: 10px;\"><20JAM</td>
					<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brb $wd $fw font-size: 10px;\">20-50JAM</td>
					<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brb $wd $fw font-size: 10px;\">>50JAM</td>
				</tr>";
	$output .= "	
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">JUMLAH</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.)</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">JUMLAH</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.)</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">JUMLAH</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.)</td>
				</tr>";
}elseif ($selectopt=="2"){
	$output .= "<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF MEAL & TRANSPORT</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
	$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
				<tr>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">ID</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>
					<td align=\"center\" valign=\"middle\" colspan=\"4\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">Total</td>				
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TTD</td>		
				</tr>";
	$output .= "	
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">MAKAN</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.10000/Hari)</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">TRANSPORT</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.20000/Hari)</td>
				</tr>";
}elseif ($selectopt=="3"){
	$output .= "<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF SHIFT</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
	$output .= "<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
	$output .= "<table cellpadding=\"0\" cellspacing=\"0\">
				<tr>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">ID</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>
					<td align=\"center\" valign=\"middle\" colspan=\"4\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
					<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\">UANG SHIFT I/II (SABTU)</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">Total</td>				
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TTD</td>		
				</tr>";
	$output .= "	
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">SHIFT II</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.2000/Shift)</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">SHIFT III</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.3000/Shift)</td>

					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">SHIFT I&III</td>
					<td align=\"center\" valign=\"middle\"  style=\"$bg $brb $wd $fw font-size: 10px;\">(Rp.6000/Shift)</td>

				</tr>";
}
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




if ($selectopt=="1"){
	$query = "SELECT a.*, b.* FROM `tbpayprocessa_overtime_insentif_staff` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE
          (b.`empcatid`='$category') and	(a.`datestart`='$DT1' AND a.`dateend`='$DT2') {$where} and total_ot<>'0'";
}elseif ($selectopt=="2"){
	$query = "SELECT a.*, b.* FROM `tbpayprocessa_overtime_insentif_staff` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE
		  (b.`empcatid`='$category') and	(a.`datestart`='$DT1' AND a.`dateend`='$DT2') {$where} and (a.day_meal<>'0' or a.day_transport<>'0')";
}elseif ($selectopt=="3"){
	$query = "SELECT a.*, b.* FROM `tbpayprocessa_overtime_insentif_staff` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` INNER JOIN `tbemppersinfa` c ON a.`empid`=c.`empid` WHERE
	(a.`datestart`='$DT1' AND a.`dateend`='$DT2') {$where} and (a.shift2<>'0' or a.shift3<>'0' or a.shift1n2sabtu<>'0')";
	$query .= " AND (b.`empcatid`='$category' OR (b.`empcatid`='3,Harian Lepas' AND b.`deptid`='STPM,SATPAM' AND c.`genderid`='2,Female'))";
}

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
			if ($selectopt=="1"){
				if ($tot_krsama20 <> 0) {				
					$output .= "
						<tr>
							<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam1."jam ".$tot_menit1." menit </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_krsama20) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam2."jam ".$tot_menit2." menit </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_20smpai50) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam3."jam ".$tot_menit3." menit </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_lbih50) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_gt_record) . "</td>
						</tr>";

					$output .= "
						<tr>
							<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
						</tr>";
				}

				$tot_krsama20 =0;
				$tot_20smpai50 =0;
				$tot_lbih50 =0;
				$tot_gt_record =0;
				$tot_jam1=0;
				$tot_menit1=0;
				$tot_jam2=0;
				$tot_menit2=0;
				$tot_jam3=0;
				$tot_menit3=0;
			}elseif ($selectopt=="2"){
				if ($tot_meal <> 0) {				
					$output .= "
						<tr>
							<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_meal ."</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_meal) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_transport ." </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_transport ) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_gt_record) . "</td>
						</tr>";

					$output .= "
						<tr>
							<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
						</tr>";
				}
				$tot_meal =0;
				$tot_val_meal =0;
				$tot_all_val_meal =0;
				$tot_transport =0;
				$tot_val_transport =0;
				$tot_all_val_transport =0;
				$tot_gt_record =0;
			}elseif ($selectopt=="3"){
				if ($tot_shift2  <> 0) {				
					$output .= "
						<tr>
							<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift2  ."</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift2 ) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift3  ." </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift3) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift1n2sabtu   ." </td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift1n2sabtu ) . "</td>
							<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_gt_record) . "</td>
						</tr>";

					$output .= "
						<tr>
							<td align=\"left\" colspan=\"10\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
						</tr>";
				}
				$tot_shift2 =0;
				$tot_all_val_shift2 =0;
				$tot_shift3 =0;
				$tot_all_val_shift3 =0;
				$tot_shift1n2sabtu =0;
				$tot_all_val_shift1n2sabtu =0;
				$tot_gt_record = 0;
			}

			$buatbaru = 1;
			$noUrut = 1;
		} else {
			$buatbaru = 0;
			$noUrut++;
		}


		if ($selectopt=="1"){
			$gt_perrecord = $r["val_krsama20jam_ot"] + $r["val_20smpai50jam_ot"] + $r["val_lbih50jam_ot"];
			$cekj= strpos($r["krsama20jam_ot"], "jam");
			$cekm= strpos($r["krsama20jam_ot"], "menit");		
			$temp_tot_jam1=intval(substr($r["krsama20jam_ot"],0,2));
			$temp_tot_menit1=(substr($r["krsama20jam_ot"],$cekm-3,2));
			if ($cekj<>0){
				$tot_jam1+=$temp_tot_jam1;
			}
			if ($cekm<>0){
				$tot_menit1+=$temp_tot_menit1;

				if ($tot_menit1>=60){
					$tot_jam1++;
					$tot_menit1=$tot_menit1-60;
				}
			}

			$cekj= strpos($r["20smpai50jam_ot"], "jam");
			$cekm= strpos($r["20smpai50jam_ot"], "menit");		
			$temp_tot_jam2=intval(substr($r["20smpai50jam_ot"],0,2));
			$temp_tot_menit2=(substr($r["20smpai50jam_ot"],$cekm-3,2));
			if ($cekj<>0){
				$tot_jam2+=$temp_tot_jam2;
			}
			if ($cekm<>0){
				$tot_menit2+=$temp_tot_menit2;

				if ($tot_menit2>=60){
					$tot_jam2++;
					$tot_menit2=$tot_menit2-60;
				}
			}

			$cekj= strpos($r["lbih50jam_ot"], "jam");
			$cekm= strpos($r["lbih50jam_ot"], "menit");		
			$temp_tot_jam3=intval(substr($r["lbih50jam_ot"],0,2));
			$temp_tot_menit3=(substr($r["lbih50jam_ot"],$cekm-3,2));
			if ($cekj<>0){
				$tot_jam3+=$temp_tot_jam3;
			}
			if ($cekm<>0){
				$tot_menit3+=$temp_tot_menit3;

				if ($tot_menit3>=60){
					$tot_jam3++;
					$tot_menit3=$tot_menit3-60;
				}
			}


			$tot_krsama20 += $r["val_krsama20jam_ot"];
			$tot_20smpai50 += $r["val_20smpai50jam_ot"];
			$tot_lbih50 += $r["val_lbih50jam_ot"];
			
			/*echo "krsama20 ".$r["val_krsama20jam_ot"]." total ".$tot_krsama20."<br>";
			echo "20smpe50 ". $r["val_20smpai50jam_ot"]." total ".$tot_20smpai50."<br>";
			echo "lebih50 ".$r["val_lbih50jam_ot"]." total ".$tot_lbih50."<br>";*/
			$tot_gt_record += $gt_perrecord;

			$gtot_tot_krsama20 += $r["val_krsama20jam_ot"];
			$gtot_20smpai50 += $r["val_20smpai50jam_ot"];
			$gtot_lbih50 += $r["val_lbih50jam_ot"];		

			/*echo "GT_krsama20 ".$r["val_krsama20jam_ot"]." total ".$gtot_tot_krsama20."<br>";
			echo "GT_20smpe50 ". $r["val_20smpai50jam_ot"]." total ".$gtot_20smpai50."<br>";
			echo "GT_lebih50 ".$r["val_lbih50jam_ot"]." total ".$gtot_lbih50."<br><br>";*/

			$gtot_gt_record += $gt_perrecord;

			$gtot_jam1+=$tot_jam1;			
			$gtot_menit1+=$tot_menit1;
			if ($gtot_menit1>=60){
				while($gtot_menit1>60){
					$gtot_jam1++;
					$gtot_menit1=$gtot_menit1-60;
				}
				
			}

			/*echo "GTOT JAM1 ".$tot_jam1." total ".$gtot_jam1."<br>";
			echo "GTOT menit1 ".$tot_menit1." total ".$gtot_menit1."<br><br>";*/

			$gtot_jam2+=$tot_jam2;
			$gtot_menit2+=$tot_menit2;
			if ($gtot_menit2>=60){
				while($gtot_menit2>60){
					$gtot_jam2++;
					$gtot_menit2=$gtot_menit2-60;
				}
				
			}

			$gtot_jam3+=$tot_jam3;
			$gtot_menit3+=$tot_menit3;
			if ($gtot_menit3>=60){
				while($gtot_menit3>60){
					$gtot_jam3++;
					$gtot_menit3=$gtot_menit3-60;
				}			
			}
		}elseif ($selectopt=="2"){
			$gt_perrecord = $r["val_all_meal"] + $r["val_all_transport"];
			

			$tot_meal += $r["day_meal"];
			$tot_val_meal += $r["valuemeal"];
			$tot_all_val_meal += $r["val_all_meal"];

			$tot_transport += $r["day_transport"];
			$tot_val_transport += $r["valuetransport"];
			$tot_all_val_transport += $r["val_all_transport"];

			$tot_gt_record += $gt_perrecord;

			$gtot_gt_record += $gt_perrecord;

			$gtot_tot_meal += $r["day_meal"];
			$gtot_val_tot_meal += $r["valuemeal"];
			$gtot_val_all_tot_meal += $r["val_all_meal"];

			$gtot_tot_transport += $r["day_transport"];
			$gtot_val_tot_transport += $r["valuetransport"];
			$gtot_val_all_tot_transport += $r["val_all_transport"];
		}elseif ($selectopt=="3"){	
			$gt_perrecord = $r["val_all_shift2"] + $r["val_all_shift3"] + $r["val_all_shift1n2sabtu"];
			

			$tot_shift2 += $r["shift2"];			
			$tot_all_val_shift2 += $r["val_all_shift2"];

			$tot_shift3 += $r["shift3"];			
			$tot_all_val_shift3 += $r["val_all_shift3"];

			$tot_shift1n2sabtu += $r["shift1n2sabtu"];			
			$tot_all_val_shift1n2sabtu += $r["val_all_shift1n2sabtu"];

			$tot_gt_record += $gt_perrecord;
			

			$gtot_tot_shift2 += $r["shift2"];
			$gtot_val_all_tot_shift2 += $r["val_all_shift2"];

			$gtot_tot_shift3 += $r["shift3"];
			$gtot_val_all_tot_shift3 += $r["val_all_shift3"];

			$gtot_tot_shift1n2sabtu += $r["shift1n2sabtu"];
			$gtot_val_all_tot_shift1n2sabtu += $r["val_all_shift1n2sabtu"];
			
			$gtot_gt_record += $gt_perrecord;
		}

		if ($buatbaru == 1) {
			$output .= "
				<tr>
					<td align=\"left\" colspan=\"11\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">(" . $div_detail[1] . ") " . $deptname . "</td>
				</tr>";
		}

		if ($selectopt=="1"){
				$output .= "
						<tr>
							<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
							<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
							<td align=\"left\" style=\"$brtb\">" . $r["firstname"] . " " . $r["midname"] . " " . $r["lastname"] . "</td>
							<td align=\"middle\" style=\"$brtb\">" . $r["krsama20jam_ot"] . "</td>
							<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_krsama20jam_ot"]) . "</td>
							<td align=\"middle\" style=\"$brtb\">" . $r["20smpai50jam_ot"] . "</td>
							<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_20smpai50jam_ot"]) . "</td>
							<td align=\"middle\" style=\"$brtb\">" . $r["lbih50jam_ot"] . "</td>
							<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_lbih50jam_ot"]) . "</td>
							<td align=\"middle\" style=\"$brtb\">" . rupiah($gt_perrecord) . "</td>
							<td align=\"middle\" style=\"$brtb\"></td>
						</tr>";
		}elseif ($selectopt=="2"){
			$output .= "
					<tr>
						<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
						<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
						<td align=\"left\" style=\"$brtb\">" . $r["firstname"] . " " . $r["midname"] . " " . $r["lastname"] . "</td>
						<td align=\"middle\" style=\"$brtb\">" . $r["day_meal"] . "</td>
						<td align=\"middle\" style=\"$brtb\">" . rupiah($r["valuemeal"]) . "</td>
						<td align=\"middle\" style=\"$brtb\">" . $r["day_transport"] . "</td>
						<td align=\"middle\" style=\"$brtb\">" . rupiah($r["valuetransport"]) . "</td>						
						<td align=\"middle\" style=\"$brtb\">" . rupiah($gt_perrecord) . "</td>
						<td align=\"middle\" style=\"$brtb\"></td>
					</tr>";
		}elseif ($selectopt=="3"){
					$output .= "
							<tr>
								<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
								<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
								<td align=\"left\" style=\"$brtb\">" . $r["firstname"] . " " . $r["midname"] . " " . $r["lastname"] . "</td>
								<td align=\"middle\" style=\"$brtb\">" . $r["shift2"] . "</td>
								<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_all_shift2"]) . "</td>
								<td align=\"middle\" style=\"$brtb\">" . $r["shift3"] . "</td>
								<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_all_shift3"]) . "</td>						
								<td align=\"middle\" style=\"$brtb\">" . $r["shift1n2sabtu"] . "</td>
								<td align=\"middle\" style=\"$brtb\">" . rupiah($r["val_all_shift1n2sabtu"]) . "</td>						
								<td align=\"middle\" style=\"$brtb\">" . rupiah($gt_perrecord) . "</td>
								<td align=\"middle\" style=\"$brtb\"></td>
							</tr>";
		}

		$deptidfilter = $r['deptid'];
	}
} //ahir while

if ($selectopt=="1"){
		if ($tot_krsama20 <> 0) {
			$output .= "
					<tr>
					<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam1."jam ".$tot_menit1." menit </td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_krsama20) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam2."jam ".$tot_menit2." menit </td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_20smpai50) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_jam3."jam ".$tot_menit3." menit </td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_lbih50) . "</td>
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
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_tot_krsama20) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_20smpai50) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_lbih50) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_gt_record) . "</td>
				</tr>";
}elseif ($selectopt=="2"){
	if ($tot_meal <> 0) {				
		$output .= "
			<tr>
				<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_meal ."</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_meal) . "</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_transport ."</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_val_transport ) . "</td>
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
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$gtot_tot_meal ."</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_tot_meal ) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$gtot_tot_transport ."</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_tot_transport ) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_gt_record) . "</td>";
}elseif ($selectopt=="3"){
	if ($tot_shift2  <> 0) {				
		$output .= "
			<tr>
				<td align=\"left\" colspan=\"3\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift2  ."</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift2 ) . "</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift3  ." </td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift3) . "</td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$tot_shift1n2sabtu   ." </td>
				<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($tot_all_val_shift1n2sabtu ) . "</td>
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
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$gtot_tot_shift2  ."</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_all_tot_shift2 ) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$gtot_tot_shift3  ."</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_all_tot_shift3  ) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$gtot_tot_shift1n2sabtu   ."</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_val_all_tot_shift1n2sabtu ) . "</td>
					<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">" . rupiah($gtot_gt_record) . "</td>";
}


$timefile = $from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);

header("Content-Disposition: attachment; filename=overtimeslip" . $timefile . ".xls");
header("Content-Type: application/vnd.ms-excel");

echo $output;
