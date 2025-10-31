<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php		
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
	$bg_orange="background: #FABF8F;";
	$bg_orange2="background: #FDE9D9;";
	$bg_blue="background: #B7DEE8;";
	$bg_purple="background:#CCC0DA; ";
	$bg_yellow="background:#FFFF00; ";
	$bg_abu="background:#DCE6F1;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",getMyCookies('empid'));	
	$deptid=str_replace("*","",getMyCookies('deptid'));
	$titleid=str_replace("*","",getMyCookies('titleid'));
	$companyids=getMyCookies('companyid');
	$category=getMyCookies('category');
	$periode=getMyCookies('periode');
	$process=getMyCookies('process');
	$from_month=getMyCookies('from_month');
	$from_years=getMyCookies('from_years');
	$grpreport=getMyCookies('grpreport');
	
	$date1=date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$date2=date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	
	switch ($from_month){
		case "1":$bulan="January";break;
		case "2":$bulan="February";break;
		case "3":$bulan="March";break;
		case "4":$bulan="April";break;
		case "5":$bulan="May";break;
		case "6":$bulan="June";break;
		case "7":$bulan="July";break;
		case "8":$bulan="August";break;
		case "9":$bulan="September";break;
		case "10":$bulan="October";break;
		case "11":$bulan="November";break;
		case "12":$bulan="December";break;
	}
	// echo "aasd ".$bulan;exit;
	GetCuttOFF($from_years,$from_month,'1');
	
	$DT1=$cut1;//date("Y-m-d", strtotime($date1));
	$DT2=$cut2;//date("Y-m-d", strtotime($date2));
	
	$count=0;
	$sqlquery="SELECT * FROM `tbpayleveltrka`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){	
		$num=0;
		$plsDescTmp=array();
		$minDescTmp=array();
		for ($i=1; $i <= 50; $i++) {
			if($data["desc" . $i] != ""){
				if(substr($data["disparr"], $i, 1) == "c"){
					$num++;
					// echo "list ".$data["desc" . $i]."<br>";
					if(substr($data["parr"], $i, 1) == "+"){
						$plsDescTmp[$num]=$data["desc" . $i];
						// echo "tambah ".$data["desc" . $i]."<br>";
					} else if(strtolower(substr($data["parr"], $i, 1)) == "t"){
						$plsDescTmp[$num]=$data["desc" . $i];
						$minDescTmp[$num]=$data["desc" . $i];
						// echo "tangaung ".$data["desc" . $i]."<br>";
					} else if(substr($data["parr"], $i, 1) == "-"){
						$minDescTmp[$num]=$data["desc" . $i];
						// echo "minus ".$data["desc" . $i]."<br>";
					} 
				}
				// echo "<br>";
			}
		}
		
		if($num > $count){
			$count=$num;
			$plsDesc=$plsDescTmp;	
			$minDesc=$minDescTmp;		
		}
	}
	
	
	// exit;
	$output="<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
	$output.="<span style=\"font-size: 14px; font-weight: bold;\">SALARY SLIP DETAILS</span><br />";
	$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $bulan $from_years</span><br /><br />";
	
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb $wd $fw\">NIP</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 250px; $fw\">Name</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 80px; $fw\">Gender</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 100px; $fw\">Civil Status</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 100px; $fw\">Grade</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 250px; $fw\">Level</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Work Location</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_blue $brtb width: 150px; $fw\">Basic Salary</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_yellow $brtb width: 150px; $fw\">Tax Allowance</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Range MAX</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Range MIN</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Red Green</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Variance From Max</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">%Variance From Max</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">Variance From MIN</td>
				<td align=\"center\" valign=\"middle\"  style=\"$bg_orange $brtb width: 150px; $fw\">%Variance From MIN</td>";
				$c=1;
				foreach($plsDesc as $index => $value){
					if ($c>1){
		$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg_blue $brtb $wd $fw font-size: 10px;\">" . $value . "</td>";
					}
					$c++;
				}
	foreach($minDesc as $index => $value){
		$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg_purple $brtb $wd $fw font-size: 10px;\">" . $value . "</td>";
		
	}
		$output.="		
				<!--<td align=\"center\" valign=\"middle\" colspan=\"".(count($plsDesc))."\" style=\"$bg_blue $brtb $wd $fw height: 25px;\">Salary Income</td>
				<td align=\"center\" valign=\"middle\" colspan=\"".(count($minDesc))."\" style=\"$bg $brtb $wd $fw\">Salary Deduction</td>-->
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">THP Bruto</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">Potongan Biaya Jabatan 5% MAX</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">Potongan Perusahaan(Asuransi Lainnya)</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">BESAR PENGHASILAN BRUTO 1 TAHUN</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">PTKP Setahun</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">PKP 1 Tahun</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">PPH21 Setahun</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">PPH21 per Bulan</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">THP </td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">PAYROLL CORRECTION</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg_orange $brtb $wd $fw\">AMOUNT TO BE TRANSFERED</td>
			";
			
	$output.="	
				
			</tr>";
			
	$NO=0;
	
	$where="";
	
	if ($empid!=""){$where.=" and b.`empid`='$empid'";}
	if ($deptid!=""){$where.=" and b.`deptid`='$deptid'";}
	if ($titleid!=""){$where.=" and b.`titleid`='$titleid'";}
	
	if($process==1){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='sly'{$where} ORDER BY a.`name` ASC";
	}
	if($process==2){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='thr'{$where} ORDER BY a.`name` ASC";
	}
	if($process==3){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='bns'{$where} ORDER BY a.`name` ASC";
	}
		// echo $query;exit;	
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$NO++;
		
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		
		$query="SELECT `maritalcid` FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' AND `datet` <= '$DT2' 
				ORDER BY `datet` DESC";
		$sql=sql_query($query);
		$row=sql_fetch_array($sql,MYSQLI_ASSOC);		
		list($maritalid, $maritalname)=explode(",", $row["maritalcid"]);
		if ($maritalname=="S0"){
			$maritalname="TK0";
		}
		
		$query1="SELECT * FROM `tbemppersinfa` WHERE `empid`='" . $r["empid"] . "'";
		$sql1=sql_query($query1);
		$row1=sql_fetch_array($sql1,MYSQLI_ASSOC);
		list($idg,$namag)=explode(",",$row1['genderid']);
		
		$query2="SELECT * FROM `tbempinfa` WHERE `empid`='" . $r["empid"] . "'";
		$sql2=sql_query($query2);
		$row2=sql_fetch_array($sql2,MYSQLI_ASSOC);
		
		$querygrade="SELEct * FROM `tbempprssalarya` WHERE `empid`='" . $r["empid"] . "' and (`date` between '".$DT1."' and '".$DT2."')";
		// echo $querygrade."<br/>";
		$sqlgrade=sql_query($querygrade);
		$rowgrade=sql_fetch_array($sqlgrade,MYSQLI_ASSOC);
		$gradeemp=$rowgrade['gradeid'];
		
		// echo "219 =>".$gradeemp."<br/>";
		// exit;
		//cek gradeemp
		$sqlcek="SELECT * FROM tbpaygradea where gradeid='".$gradeemp."' and ('".$DT2."' between `datefr` and `datetl`)";
		$querycek=sql_query($sqlcek);
		$rowcheck=sql_fetch_array($querycek,MYSQLI_ASSOC);
		
		$rangemin=$rowcheck['ammountfr'];
		$rangemax=$rowcheck['ammountl'];
		
		$inzone='INZONE';
		if ((decrypt($rowgrade['salarynew'])<$rangemin) && (decrypt($rowgrade['salarynew'])<$rangemax)){
			$inzone='GREEN';
			$BG_RANGE="background-color:green";
		}elseif((decrypt($rowgrade['salarynew'])>=$rangemin) && (decrypt($rowgrade['salarynew'])<=$rangemax)){
			$inzone='INZONE';
			$BG_RANGE="background-color:#ccc";
		}elseif(decrypt($rowgrade['salarynew'])>$rangemax){
			$inzone='RED';
			$BG_RANGE="background-color:red";
		}
		
		$varianmax='';		
		if ($inzone=='RED'){
			$varianmax=floatval(decrypt($r["amount1"]))-$rangemax;
		}
		$prcvarianmax='';
		if ($varianmax!=''){
			$prcvarianmax=($varianmax/$rangemax) * 100;
		}
		
		$varianmin='';		
		if ($inzone=='GREEN'){
			$varianmin=floatval(decrypt($r["amount1"]))-$rangemin;
		}
		$prcvarianmin='';
		if ($varianmin!=''){
			$prcvarianmin=($varianmin/$rangemin) * 100;
		}
		
		$output.="
			<tr>
				<td align=\"right\" style=\"$brtbs $fn\">{$NO}</td>
				<td align=\"left\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["name"] . "</td>
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . $namag . "</td>
				<td align=\"center\" style=\"$brtb $bg_orange2\">" . strtoupper($maritalname) . "</td>
				<td align=\"left\" style=\"$brtb\">" . $row2["empgrade"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $titlename . "</td>
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . $row2["placeofjob"] . "</td>
				
				<td align=\"left\" style=\"$brtb $bg_blue\">" . number_format(floatval(decrypt($r["amount1"])),0,',',',') . "</td>		
				<td align=\"left\" style=\"$brtb $bg_yellow\">" . number_format(floatval(decrypt($r["amount13"])),0,',',',') . "</td>	

				<td align=\"left\" style=\"$brtb $bg_orange2\">" . number_format($rangemax,0,',',',') . "</td>		
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . number_format($rangemin,0,',',',') . "</td>		
				<td align=\"left\" style=\"$brtb $BG_RANGE\">" . $inzone . "</td>		
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . number_format($varianmax,0,',',','). "</td>		
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . $prcvarianmax . "%</td>		
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . number_format($varianmin,0,',',','). "</td>		
				<td align=\"left\" style=\"$brtb $bg_orange2\">" . $prcvarianmin . "%</td>";		
				
		
		$TOTAL_PAYROLL=floatval(decrypt($r["amount1"])) * 12;
		$ARRAY=array();
		$IDX=0;
		for($i = 1; $i <= 50; $i++){
			if($r["desc" . $i] != ""){
				$IDX++;
				$ARRAY["desc"][$IDX]=strtolower($r["desc" . $i]);	
				$ARRAY["amount"][$IDX]=floatval(decrypt($r["amount" . $i]));	
			}
		}
		
		$INCOME=0;
		$PAYROLL=0;
		$cc=1;
		foreach($plsDesc as $index => $value){
			if ($cc>1){
			$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
			$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
			
			$INCOME+=$AMOUNT;
			if(strtolower(substr($value,0,4))=="bpjs"){
				$PAYROLL+=$AMOUNT;
			}
			$output.="	
				<td align=\"right\" style=\"$bg_blue $brb $fn\">" . $AMOUNT ."</td>";		
			}
			$cc++;
		}
		
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("Tunjangan PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
			
		$INCOME+=$AMOUNT;
		
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
		
		/*$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['incometxth']) . "</td>";	*/	
				
		$DEDUCT=0;		
		
		
		
		/*$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";*/
				
		foreach($minDesc as $index => $value){
			$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
			$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;	
				
			$DEDUCT+=$AMOUNT;
			
			$output.="	
				<td align=\"right\" style=\"$bg_purple $brb $fn\">" . $AMOUNT ."</td>";		
			
		}
		
		$output.="	
				<td align=\"right\" style=\"$bg_abu $brb $fn\">" . decrypt($r['bruto']) . "</td>";
				
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;		
		$PPH21=$AMOUNT;		
		$DEDUCT+=$AMOUNT;
		
		
		if($DEDUCT > intval($DEDUCT / 100) * 100)
			$ACTUAL=(intval($DEDUCT / 100) * 100) + 100;
		else
			$ACTUAL=$DEDUCT;
		
		
		$ANNUAL_PAYROLL=$INCOME * 12;
		$brutosetahun=(decrypt($r['bruto'])-decrypt($r['ptkpbiayajbt'])-decrypt($r['iuran_tht'])) * 12;
		$output.="					
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['ptkpbiayajbt']) . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['iuran_tht']) . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . $brutosetahun . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['ptkptotal']) . "</td>
				<td align=\"right\" style=\"$brb $fn\">".decrypt($r['pkp'])."</td>				
				<!--<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['pkp']) . "</td>-->				
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['pph21annual']) . "</td>				
				<td align=\"right\" style=\"$brb $fn\">".$PPH21."</td>
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['netto']) . "</td>				
				
				<td align=\"right\" style=\"$brb $fn\"></td>
				<td align=\"right\" style=\"$brb $fn\">" . decrypt($r['bankamount']) . "</td>
			</tr>";
	}
	echo $output;
	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=salaryslip" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	// echo "masuk ";
	// exit;
?>
	
