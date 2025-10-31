<?php	
	ob_end_clean();
	
function rupiah($angka){
	
	$hasil_rupiah = number_format(round(floatval($angka)), 0, '.', ',');//number_format($angka,2,',','.');
	return $hasil_rupiah;
 
}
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
	// $grpreport=getMyCookies('grpreport');
	$cc=$_POST['cutoff'];
	
	
	// echo "empi ".$empid;exit;
	
	$date1=date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$date2=date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	GetCuttOFF($from_years,$from_month,$process,$category,$cc);
	
	$DT1=$cut1;//date("Y-m-d", strtotime($date1));
	$DT2=$cut2;//date("Y-m-d", strtotime($date2));
	
	$emp_cat=explode(",",$category);
	
	$count=0;
	$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk` like '%".$emp_cat[1]."%'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){	
		$num=0;
		$plsDescTmp=array();
		$minDescTmp=array();
		for ($i=1; $i <= 50; $i++) {
			if($data["desc" . $i] != ""){
				if(substr($data["disparr"], $i, 1) == "c"){
					$num++;
					
					if(substr($data["parr"], $i, 1) == "+"){						
						if (strtolower($data["desc" . $i])<>"lembur 1" and strtolower($data["desc" . $i])<>"lembur 2" and strtolower($data["desc" . $i])<>"s1"){			
							$plsDescTmp[$num]=$data["desc" . $i];							
						}
						// echo "Tambah++++++++++ ".$data["desc" . $i]."<br>";
					} else if(strtolower(substr($data["parr"], $i, 1)) == "t"){
						$plsDescTmp[$num]=$data["desc" . $i];
						$minDescTmp[$num]=$data["desc" . $i];
						// echo "TTTTTT==> ".$data["desc" . $i]."<br>";
					} else if(substr($data["parr"], $i, 1) == "-"){
						$minDescTmp[$num]=$data["desc" . $i];
						// echo "Kurang--- ".$data["desc" . $i]."<br>";
					} 
				}
			}
		}
		
		if($num > $count){
			$count=$num;
			$plsDesc=$plsDescTmp;	
			$minDesc=$minDescTmp;		
		}
	}
	$c_desincome=count($plsDesc)+2;
	$output="<style>*{ margin: 0; padding: 0; font-family: arial; font-size: 12px; }</style>";
	$output.="<span style=\"font-size: 14px; font-weight: bold;\">SALARY RECAPITULATION</span><br />";
	//$output.="<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $category</span><br />";
	$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
	
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 80px; $fw\">NIK</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 150px; $fw\">Nama</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 100px; $fw\">Tgl Masuk</td>				
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 50px; $fw\">HD</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">S</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">C</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">LN</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">I</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">A</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">Upah Sehari</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 50px; $fw\">Off</td>
				<td align=\"center\" valign=\"middle\" colspan=\"".$c_desincome."\" style=\"$bg $brtb $wd $fw height: 25px;\">Salary Income</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Jumlah</td>				
				<td align=\"center\" valign=\"middle\" colspan=\"".(count($minDesc)+1)."\" style=\"$bg $brtb $wd $fw\">Salary Deduction</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Jumlah</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Jumlah</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS</td> 
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS TK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS TK</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">BPJS TK</td>
				
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt $wd $fw\">Department</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt $wd $fw\">User ID</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt $wd $fw\">Bank</td>
			</tr>
			<tr> ";
				
			
	foreach($plsDesc as $index => $value){	
		if (strtolower($value)<>"lembur 1" and strtolower($value)<>"lembur 2" and strtolower($value)<>"s1"){			
			if (strtolower($value)=="s2"){
				$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">" . $value . "</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">TARIF " . $value . "</td>";
			}elseif (strtolower($value)=="s3"){
				$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">" . $value . "</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">TARIF " . $value . "</td>";
			}else{
				$output.="	
					<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">" . $value . "</td>";
			}	
		}	
	}	
	
	$output.="<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Bruto</td>";				
			
	foreach($minDesc as $index => $value){		
		$output.="<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">" . $value . "</td>";		
	}
	$output.="<td align=\"center\" valign=\"middle\" style=\"$bg $brb width: 100px; $fw font-size: 10px;\">PPH21</td>";
	
	$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Potongan</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Total</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">[4%]</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">JKK [0.24%]</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">JKM [0.3%]</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">JKT [3.7%]</td>				
			</tr>";
			
	$NO=0;	
	$where="";	
	if ($empid!=""){$where.=" and b.`empid`='$empid'";}
	if ($deptid!=""){$where.=" and b.`deptid`='$deptid'";}
	if ($titleid!=""){$where.=" and b.`titleid`='$titleid'";}
	$where.=" and b.`empcatid`='$category'";
	$where.=" AND (b.`empactive`='Active')";	
	
	if($process==1){
	$query="SELECT a.*, b.`typepayment`,b.`hiredate`,b.`userid`,b.`NIK`,b.`bankid`,b.`accnumber`,b.`deptid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='sly'{$where} ORDER BY b.`deptid` asc,a.`name` ASC";
	}
	if($process==2){
	$query="SELECT a.*, b.`typepayment`,b.`hiredate`,b.`NIK` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='thr'{$where} ORDER BY a.`name` ASC";
	}
	if($process==3){
	$query="SELECT a.*, b.`typepayment`,b.`NIK` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='bns'{$where} ORDER BY b.`deptid` asc,a.`name` ASC";
	}
		 //echo $query;exit;	
	$idxrow=0;
	$chadir=0;
	$csakit=0;
	$ccuti=0;
	$cln=0;
	$cizin=0;
	$calpha=0;
	$total_count_off=0;
	$c_upahharian=0;
	$pls_am=array();
	$min_am	=array();
	$bpjs=array();
	$ttl_deduct=0;
	$ttl_income=0;
	$ttl_actual=0;
	$ttl_bpjs_kes4=0;
	$ttl_bpjstkjkk=0;
	$ttl_bpjstkjkm=0;
	$ttl_bpjstkjkt=0;
	$ttl_lain=0;
	$deptdetail="";
	$total_pph21=0;
	$total_amount_s2=0;
	$total_amount_s3=0;
	$ttl_deduction=0;
	$total_amount_inc=array();
	$total_amount_ded=array();
	$GrandTotalEMP=0;
	
	// echo $query;exit;
	$mysql=sql_query($query);
	$countc=sql_num_rows($mysql);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$idxrow++;
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		list($cdbank, $namabank)=explode(",", $r["bankid"]);
		
		$query="SELECT `maritalcid` FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' AND `datet` <= '$DT2' 
				ORDER BY `datet` DESC";
		$sql=sql_query($query);
		$row=sql_fetch_array($sql,MYSQLI_ASSOC);
		
		list($maritalid, $maritalname)=explode(",", $row["maritalcid"]);
		
		if ($idxrow==1 || $deptdetail==$deptname) {
			$chadir+=$r['counthadir'];
			$csakit+=$r['countsakit'];
			$ccuti+=$r['countcuti'];
			$cln+=$r['countln'];
			$cizin+=$r['countizin'];
			$calpha+=$r['countalpha'];
			$c_upahharian+=decrypt($r['amount2']);
			$total_count_off+=$r['count_off'];			
		}else{
			if (($deptdetail!=$deptname)){
				if ($total_amount_inc[1]<>0){
					$GRAND_chadir+=$chadir;
					$GRAND_csakit+=$csakit;
					$GRAND_ccuti+=$ccuti;
					$GRAND_cln+=$cln;
					$GRAND_cizin+=$cizin;
					$GRAND_calpha+=$calpha;
					$GRAND_c_upahharian+=$c_upahharian;
					$GRAND_total_count_off+=$total_count_off;
					$GrandTotalEMP+=$NO;
					$output.="
					<tr>
						<td align=\"left\" colspan=\"2\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$NO</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\"></td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$chadir</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$csakit</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$ccuti</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$cln</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$cizin</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$calpha</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">".rupiah($c_upahharian)."</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_count_off."</td>";
						for ($idx=1;$idx<=count($total_amount_inc);$idx++){	
							if ($idx==2){
								//ttalshift2
								$GRAND_total_amount_s2+=$total_amount_s2;
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_amount_s2."</td>";
							}elseif($idx==3){
								//ttlshift3
								$GRAND_total_amount_s3+=$total_amount_s3;
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_amount_s3."</td>";		
							}
							$GRAND_total_amount_inc[$idx]+=$total_amount_inc[$idx];
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_inc[$idx])."</td>";
						}		
						$GRAND_ttl_income+=$ttl_income;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_income)."</td>";
						for ($idx=1;$idx<=count($total_amount_ded);$idx++){
							$GRAND_total_amount_ded[$idx]+=$total_amount_ded[$idx];
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_ded[$idx])."</td>";
						}
						$GRAND_total_pph21+=$total_pph21;
						$GRAND_ttl_deduction+=$ttl_deduction;
						$GRAND_ttl_actual+=$ttl_actual;
						$GRAND_ttl_bpjs_kes4+=$ttl_bpjs_kes4;
						$GRAND_ttl_bpjstkjkk+=$ttl_bpjstkjkk;
						$GRAND_ttl_bpjstkjkm+=$ttl_bpjstkjkm;
						$GRAND_ttl_bpjstkjkt+=$ttl_bpjstkjkt;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_pph21)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_deduction)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_actual)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkt)."</td>
								  ";
						
					$output.="</tr>";
					
					$output.="<tr>
						<td align=\"left\" colspan=\"40\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
					</tr>";
					
					$chadir=0;
					$csakit=0;
					$ccuti=0;
					$cln=0;
					$cizin=0;
					$calpha=0;
					$total_count_off=0;
					$c_upahharian=0;
			
					$ttl_income=0;
					$ttl_deduction=0;
					$ttl_actual=0;
					$ttl_bpjs_kes4=0;
					$ttl_bpjstkjkk=0;
					$ttl_bpjstkjkm=0;
					$ttl_bpjstkjkt=0;
					$ttl_lain=0;
					$total_amount_inc=array();
					$total_amount_ded=array();
					
					$total_pph21=0;
					$total_amount_s2=0;
					$total_amount_s3=0;				
				}
				
				
				$output.="<tr>
					<td align=\"left\" colspan=\"40\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$deptname}</td>
				</tr>";
				$NO=0;			
			}
			
			
			$chadir+=$r['counthadir'];
			$csakit+=$r['countsakit'];
			$ccuti+=$r['countcuti'];
			$cln+=$r['countln'];
			$cizin+=$r['countizin'];
			$calpha+=$r['countalpha'];
			$c_upahharian+=decrypt($r['amount2']);
			$total_count_off+=$r['count_off'];			
		}
		
		
		
		$NO++;
		$output.="
			<tr>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brtbs $fn\">{$NO}</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb\">" . $r["name"] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb\">" . date('d-M-Y',strtotime($r['hiredate'])) . "</td>								
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['counthadir'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['countsakit'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['countcuti'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['countln'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['countizin'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . $r['countalpha'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">" . number_format(round(floatval(decrypt($r['amount2']))), 0, '.', ','). "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"middle\" style=\"$brtb\">".$r['count_off']."</td>";
				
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
		$plsi=0;		
		foreach($plsDesc as $index => $value){				
			if (strtolower($value)<>"lembur 1" and strtolower($value)<>"lembur 2" and strtolower($value)<>"s1"){				
				$plsi++;	
				$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
				$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;			
				$pls_am[$plsi]+=$AMOUNT;
				$total_amount_inc[$plsi]+=$AMOUNT;
				// echo "masuk ".$total_amount_inc[$plsi]."<br>";
				$INCOME+=$AMOUNT;
				
				if (strtolower($value)=="s2"){
					$output.="<td style=\"font-size: 9px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" .  $r['shift2count'] . "</td>";					
					$total_amount_s2+=$r['shift2count'];
				}elseif (strtolower($value)=="s3"){
					$output.="<td style=\"font-size: 9px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" .  $r['shift3count'] . "</td>";					
					$total_amount_s3+=$r['shift3count'];
				}	
			
				$output.="<td style=\"font-size: 9px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";		
			}			
		}	
		// print_r($total_amount_inc);
		// echo "<br><br>";
		
			
		
		// echo "hasil ".$INCOME."<br>";
		$ttl_income+=$INCOME;		
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $INCOME . "</td>";		
				
		$DEDUCT=0;				
		// $DEDUCT+=$AMOUNT;		
		$plsi=0;
		foreach($minDesc as $index => $value){
			$plsi++;
			$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
			$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;					
			$DEDUCT+=$AMOUNT;	
			$min_am[$plsi]+=$AMOUNT;
			$total_amount_ded[$plsi]+=$AMOUNT;			
			$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";					
		}
		$ttl_deduction+=$DEDUCT;	
		
		$pph21=0;
		for($ipph=1;$ipph<=50;$ipph++){
			if (strtolower($r['desc'.$ipph])=="pph21"){
				$pph21=decrypt($r['amount'.$ipph]);	
				break;
			}
		}
		$total_pph21+=$pph21;
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $pph21 . "</td>";					
		$plsi++;
		$min_am[$plsi]+=$pph21;	
		$DEDUCT+=$pph21;			
		$ttl_deduct+=$DEDUCT;
		
		
		for ($zz=1;$zz<=4;$zz++){
			$idxc=16+$zz;
			$bpjs[$zz]+=floatval(decrypt($r["amount".$idxc]));			
		}
		
		$ACTUAL=$INCOME-$DEDUCT;
		$ttl_actual+=$ACTUAL;
		$output.="	
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $DEDUCT . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $ACTUAL . "</td>";
		
		$bpjs_kes4=0;
		$bpjstkjkk=0;
		$bpjstkjkm=0;
		$bpjstkjkt=0;
		$lain=0;
		//bpjs
		for ($ibp=1;$ibp<=50;$ibp++){
			if (strtolower($r["desc".$ibp])=="bpjs kes [4%]"){
				$bpjs_kes4=floatval(decrypt($r["amount".$ibp]));
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkk [0,24%]"){
				$bpjstkjkk=floatval(decrypt($r["amount".$ibp]));
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkm [0,3%]"){
				$bpjstkjkm=floatval(decrypt($r["amount".$ibp]));
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkt [5,7%]"){
				$bpjstkjkt=floatval(decrypt($r["amount".$ibp]));
			}elseif (strtolower($r["desc".$ibp])=="potongan lain"){
				$lain=floatval(decrypt($r["amount".$ibp]));
			}
		}
		$ttl_bpjs_kes4+=$bpjs_kes4;
		$ttl_bpjstkjkk+=$bpjstkjkk;
		$ttl_bpjstkjkm+=$bpjstkjkm;
		$ttl_bpjstkjkt+=$bpjstkjkt;
		$ttl_lain+=$lain;
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $bpjs_kes4 . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $bpjstkjkk . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $bpjstkjkm . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $bpjstkjkt . "</td>
				
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $deptname . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb\">" . $r['userid'] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $namabank . "</td>
			</tr>";
			
			$deptdetail=$deptname;
			
			
			//_--------------------------------record terakhir ada totalnya
			if($idxrow==$countc){ 
				if ($total_amount_inc[1]<>0){
					$GRAND_chadir+=$chadir;
					$GRAND_csakit+=$csakit;
					$GRAND_ccuti+=$ccuti;
					$GRAND_cln+=$cln;
					$GRAND_cizin+=$cizin;
					$GRAND_calpha+=$calpha;
					$GRAND_c_upahharian+=$c_upahharian;
					$GrandTotalEMP+=$NO;
					$output.="
					<tr>
						<td align=\"left\" colspan=\"2\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$NO</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\"></td>						
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$chadir</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$csakit</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$ccuti</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$cln</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$cizin</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$calpha</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">".rupiah($c_upahharian)."</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_count_off."</td>";
						for ($idx=1;$idx<=count($total_amount_inc);$idx++){	
							if ($idx==2){
								//ttalshift2
								$GRAND_total_amount_s2+=$total_amount_s2;
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_amount_s2."</td>";
							}elseif($idx==3){
								//ttlshift3
								$GRAND_total_amount_s3+=$total_amount_s3;
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$total_amount_s3."</td>";		
							}
							$GRAND_total_amount_inc[$idx]+=$total_amount_inc[$idx];
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_inc[$idx])."</td>";
						}		
						$GRAND_ttl_income+=$ttl_income;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_income)."</td>";
						for ($idx=1;$idx<=count($total_amount_ded);$idx++){
							$GRAND_total_amount_ded[$idx]+=$total_amount_ded[$idx];
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_ded[$idx])."</td>";
						}
						$GRAND_total_pph21+=$total_pph21;
						$GRAND_ttl_deduction+=$ttl_deduction;
						$GRAND_ttl_actual+=$ttl_actual;
						$GRAND_ttl_bpjs_kes4+=$ttl_bpjs_kes4;
						$GRAND_ttl_bpjstkjkk+=$ttl_bpjstkjkk;
						$GRAND_ttl_bpjstkjkm+=$ttl_bpjstkjkm;
						$GRAND_ttl_bpjstkjkt+=$ttl_bpjstkjkt;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_pph21)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_deduction)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_actual)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkt)."</td>
								 
								  ";
						
					$output.="</tr>";
					
					
					
					$output.="
					<tr>
						<td align=\"left\" colspan=\"2\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GrandTotalEMP</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\"></td>						
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_chadir</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_csakit</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_ccuti</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_cln</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_cizin</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GRAND_calpha</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">".rupiah($GRAND_c_upahharian)."</td>
						<td align=\"middle\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$GRAND_total_count_off."</td>";
						for ($idx=1;$idx<=count($total_amount_inc);$idx++){	
							if ($idx==2){
								//ttalshift2
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$GRAND_total_amount_s2."</td>";
							}elseif($idx==3){
								//ttlshift3
								$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".$GRAND_total_amount_s3."</td>";		
							}
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_total_amount_inc[$idx])."</td>";
						}		
						
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_income)."</td>";
						for ($idx=1;$idx<=count($total_amount_ded);$idx++){
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_total_amount_ded[$idx])."</td>";
						}	
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_total_pph21)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_deduction)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_actual)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkt)."</td>
								  ";
						
					$output.="</tr>";
					
					
				}
			}
			//_--------------------------------record terakhir ada totalnya
	}

	
	// exit;
	$output.="</tr>";
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=salaryslip" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
