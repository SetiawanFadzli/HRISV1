<?php	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="border: 1px solid #666; $bbs";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$bgtd="background: #EDBB99;";
	$bgtdtotal="background: #C0C0C0;";
	$bgtdbatas="background: #FFFFFF;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_POST["empid"]);	
	$deptid=str_replace("*","",$_POST['deptid']);
	$titleid=str_replace("*","",$_POST['titleid']);
	$companyids=$_POST['companyid'];
	$category=$_POST["category"];
	$process=$_POST['process'];
	$from_month=$_POST["from_month"];
	$from_years=$_POST["from_years"];
	$cc='';
	if (isset($_POST['cutoff'])){
		$cc=$_POST['cutoff'];
	}
	$date1=date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$date2=date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	GetCuttOFF($from_years,$from_month,$process,$category,$cc);
	
	$datepicker=$cut1;//date("Y-m-d", strtotime($date1));
	$datepicker2=$cut2;//date("Y-m-d", strtotime($date2));

	/*echo "empid ".$empid." deptid ".$deptid." titleid ".$titleid." companyid".$companyids."<br>";
	echo " category ".$category." periode ".$periode." process ".$process."<br>";
	echo " from_month ".$from_month." from_years ".$from_years." grpreport ".$grpreport." grp ".$grp." cc ".$cc." selectopt ".$selectopt."<br>";
	echo " cutoff ".$datepicker."-".$datepicker2."<br>";*/
	// $periode=getMyCookies('periode');
	
	
	
		
	// echo "empi ".$empid;exit;	
	$emp_cat=explode(",",$category);	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid` like'%$deptid%'";}
	if ($titleid!=""){$mytitle=" and b.`titleid`='$titleid'";}
	
	$cekcompany=0;
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	
	if ($selectopt=="1"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
						a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and a.total_ot<>'0'";
		$query .= " AND (b.`empcatid`='$category')";
	}elseif ($selectopt=="2"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` WHERE
		a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and (a.day_meal<>'0' or a.day_transport<>'0')";
		$query .= " AND (b.`empcatid`='$category')";
	}elseif ($selectopt=="3"){
		$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` INNER JOIN `tbemppersinfa` c ON a.`empid`=c.`empid` WHERE
		a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and (a.shift2<>'0' or a.shift3<>'0' or a.shift1n2sabtu<>'0')";
		$query .= " AND (b.`empcatid`='$category' OR (b.`empcatid`='3,Harian Lepas' AND b.`deptid`='STPM,SATPAM' AND c.`genderid`='2,Female'))";
	}

	if (!empty($companyids))$query .= " AND b.`companyid`='$companyids'";
	
	if ($email=='yes'){
		$query .= " AND b.`email`<>''";
	}
	
	
	$query .= " AND (b.`empactive`='Active')";
	$query .= $myemp . $mydept . $mytitle;

	if ($selectopt=="3"){
		$query.=" ORDER BY b.`deptid`,b.`empcatid`,b.`firstname`";
	}else{
		$query.=" ORDER BY b.`deptid`,b.`firstname`";
	}
	
	//echo $query."<br>";
	//exit;
	// 1DD+++++++++-----TTTT--
	// 1DD+++++++++-----TTTT---
	// echo $query;exit;
	
	$buat_phl=0;
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql,MYSQLI_ASSOC);
	if ($r['empid']==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{		
		$noUrut=0;		
		$cekdata=0;
		$cekdata1=0;
		$cekdata2=0;

		//header
		
		
		
		


		if($selectopt==1){	
			$output="<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
			$output.="<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";

			$output.="<table cellpadding=\"0\" cellspacing=\"0\">
					<tr>
						<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtbs width: 30px; $fw\">NO.</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb $wd $fw\">BAGIAN</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>";

			$output.="<td align=\"center\" valign=\"middle\" colspan=\"6\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brt $wd $fw\">TOTAL</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"3\" style=\"$bg $brt $wd $fw\">TTD</td>						
					</tr>
					<tr>";

				$output.="<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\"><20JAM</td>
				<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\">20-50JAM</td>
				<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\">>50JAM</td><tr>";

				$output.="
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">JUMLAH</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">JUMLAH</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">JUMLAH</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.)</td>				
				<tr>";
		}elseif ($selectopt==2){
			$output="<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
			$output.="<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
			
			$output.="<table cellpadding=\"0\" cellspacing=\"0\">
					<tr>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">NO.</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">BAGIAN</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>";
			$output.="<td align=\"center\" valign=\"middle\" colspan=\"4\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>					
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TOTAL</td>
					<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TTD</td>						
				</tr>
				<tr>";

			$output.="
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">MAKAN</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.10000/Hri)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">TRANSPORT</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.20000/Hri)</td>
			<tr>";

		}elseif ($selectopt==3){
			$output="<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
			$output.="<span style=\"font-size: 14px; font-weight: bold;\">INSENTIF SHIFT</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
			$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";

			$output.="<table cellpadding=\"0\" cellspacing=\"0\">
					<tr>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">NO.</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">BAGIAN</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>";

			$output.="<td align=\"center\" valign=\"middle\" colspan=\"4\" style=\"$bg $brtb $wd $fw height: 25px;\">INSENTIF</td>
					  <td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\">SABTU</td>	
						<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt $wd $fw\">TOTAL</td>
						<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TTD</td>						
					</tr>
					<tr>";

				$output.="
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">SHIFT2</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.2000/Hri)</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">SHIFT3</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.3000/Hri)</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">SHIFT I & II</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.6000/Hri)</td>
				<tr>";
		
		}

		$output_phl="";
		$output_total="";
		$total_1="";
		$total_2="";
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql,MYSQLI_ASSOC)){
			if ($selectopt=="1"){
				$cekdata=$r['total_ot'];
			}elseif ($selectopt=="2"){
				$cekdata=$r['day_meal'];
				$cekdata1=$r['day_transport'];
			}elseif ($selectopt=="3"){
				$cekdata=$r['shift2'];
				$cekdata1=$r['shift3'];
				$cekdata2=$r['shift1n2sabtu'];
			}
			//echo $cekdata."!=0 || ".$cekdata1."!=0 || ".$cekdata2."!=0<br>";
			if ($cekdata!=0 || $cekdata1!=0 || $cekdata2!=0){
				//if ($BAG_DEP!=$r['deptid']){
				//	$noUrut=0;
				//}else{
					$noUrut++;
				//}
				$namecompany="";
				$empid=$r['empid'];
				$positionid=$r['positionid'];
				$nama=$r['firstname']." ".$r['midname']." ".$r['lastname'];
				
				

				if ($selectopt=="1"){
					$output.="<tr>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$noUrut}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['deptid']}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$nama}</td>";

					$total_record=$r['val_krsama20jam_ot']+$r['val_20smpai50jam_ot']+$r['val_lbih50jam_ot'];
					$gtot_record+=$total_record;
					$output.="
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['krsama20jam_ot']}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_krsama20jam_ot']), 0, '.', ',')."</td>

						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['20smpai50jam_ot']}</td>
						<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_20smpai50jam_ot']), 0, '.', ',')."</td>

						<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['lbih50jam_ot']}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_lbih50jam_ot']), 0, '.', ',')."</td>
						<td align=\"left\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_record), 0, '.', ',')."</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\"></td>";
					
				}elseif ($selectopt=="2"){
					$output.="<tr>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$noUrut}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['deptid']}</td>
						<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$nama}</td>";

					$total_record=$r['val_all_meal']+$r['val_all_transport'];
					$gtot_record+=$total_record;

					$output.="
						<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['day_meal']}</td>
						<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_meal']), 0, '.', ',')."</td>

						<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['day_transport']}</td>
						<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_transport']), 0, '.', ',')."</td>

						
						<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_record), 0, '.', ',')."</td>
						<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\"></td>";

				}elseif ($selectopt=="3"){
					$total_record=$r['val_all_shift2']+$r['val_all_shift3']+$r['val_all_shift1n2sabtu'];
					$gtot_record+=$total_record;
					
					if ($noUrut>1){
						if ($temp_empcatid!=$r['empcatid']){
							$buat_phl=1;							
							$output_phl="<table cellpadding=\"0\" cellspacing=\"0\">
									<tr>
										<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">NO.</td>
										<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">BAGIAN</td>
										<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">NAMA</td>";

							$output_phl.="
										<td align=\"center\" valign=\"middle\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px;\">SABTU</td>	
										<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt $wd $fw\">TOTAL</td>
										<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brt $wd $fw\">TTD</td>						
									</tr>
									<tr>";
							$output_phl.="
									<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">SHIFT I & II</td>
									<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">(Rp.6000/Hari)</td>
								</tr>";

							$noUrut=1;
						}
					}
					
					if($buat_phl==0){
						$total_1+=$total_record;
						$output.="<tr>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$noUrut}</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['deptid']}</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$nama}</td>";

						$output.="
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['shift2']}</td>
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_shift2']), 0, '.', ',')."</td>

							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['shift3']}</td>
							<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_shift3']), 0, '.', ',')."</td>";
						$output.="
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['shift1n2sabtu']}</td>
							<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_shift1n2sabtu']), 0, '.', ',')."</td>
							<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_record), 0, '.', ',')."</td>							
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\"></td></tr>";
					}else{
						$total_2+=$total_record;
						$output_phl.="<tr>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$noUrut}</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['deptid']}</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$nama}</td>";

							
						$output_phl.="
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$r['shift1n2sabtu']}</td>
							<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($r['val_all_shift1n2sabtu']), 0, '.', ',')."</td>
							<td align=\"middle\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_record), 0, '.', ',')."</td>							
							<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\"></td></tr>";
					}
					

					$temp_empcatid=$r['empcatid'];
				}	

				
				
				
				
				
				$BAG_DEP=$r['deptid'];
			}
		}		
	}

	//total record
	if ($selectopt=="1"){
		$output.="<tr>
							<td align=\"center\" valign=\"middle\"  colspan=\"9\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($gtot_record), 0, '.', ',')."</td>

							<tr></table>";
	}elseif ($selectopt=="2"){
		$output.="<tr>
							<td align=\"center\" valign=\"middle\"  colspan=\"7\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>
							<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($gtot_record), 0, '.', ',')."</td>

							<tr></table>";
	}elseif ($selectopt=="3"){	
		$output.="
			<tr>
				<td align=\"center\" valign=\"middle\"  colspan=\"9\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">TOTAL</td>
				<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_1), 0, '.', ',')."</td>
			<tr></table>";
		$output_phl.="<tr>
		<td align=\"center\" valign=\"middle\"  colspan=\"5\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">TOTAL</td>
		<td align=\"left\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($total_2), 0, '.', ',')."</td>
		<tr></table>";

		$output_total="
			<table cellpadding=\"0\" cellspacing=\"0\">
				
				<tr>
					<td align=\"middle\"  colspan=\"5\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>
					<td align=\"middle\"  style=\"$bgtd $brb $wd $fw font-size: 10px;\">".number_format(floatval($gtot_record), 0, '.', ',')."</td>
				</tr>
			</table>";
	}
	/*echo $output."<br>";
	echo $output_phl."<br>";
	echo $output_total;
	die;*/
	
	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=rekapslip" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output."<br>";
	echo $output_phl;
	echo $output_total;
	exit;
