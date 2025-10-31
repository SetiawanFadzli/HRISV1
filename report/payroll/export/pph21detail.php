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
	$output.="<span style=\"font-size: 14px; font-weight: bold;\">PPH21 DETAIL</span><br />";
	$output.="<span style=\"font-size: 12px; font-weight: bold;\">CATEGORY : $emp_cat[1]</span><br />";
	$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $from_month-$from_years ($cut1 TO $cut2)</span><br /><br />";
	
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 80px; $fw\">NIK</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 80px; $fw\">User ID</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 150px; $fw\">Nama</td>";

				foreach($plsDesc as $index => $value){		
					$output.="	
							<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs font-size: 10px;\">" . $value . "</td>";					
				}
				$output.="	
							<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs font-size: 10px;\">Overtime</td>";					
				$output.="	
							<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs font-size: 10px;\">ADD Manual GROSS</td>";								

				$output.="
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">Gaji Bruto</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS [4%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS TK JKK[0.24%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS TK JKM[0.3%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS TK JKT[5.7%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">Brutto2</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">JABATAN</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS[3%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">BPJS[1%]</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">NETTO</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">STATUS TAX</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">PTKP</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">PPH21</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">Department</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\"style=\"$bg $brt width: 100px; $fw\">Bank</td>
			</tr>
			<tr> ";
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
		// echo $query;exit;	
	$idxrow=0;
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
	$bpjs_tk3prc=0;
	$bpjkes1prc=0;
	$ttl_bruto2=0;
	$ttl_bjab=0;
	$ttl_bpjs_tk3prc=0;
	$ttl_bpjs_kes1prc=0;
	$ttl_neto=0;
	$ttl_ptkp=0;
	// echo $query;exit;
	$mysql=sql_query($query);
	$countc=sql_num_rows($mysql);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$idxrow++;
		$ttl_lain=0;
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		list($cdbank, $namabank)=explode(",", $r["bankid"]);
		
		$query="SELECT `maritalcid` FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' AND `datet` <= '$DT2' 
				ORDER BY `datet` DESC";
		$sql=sql_query($query);
		$row=sql_fetch_array($sql,MYSQLI_ASSOC);
		
		list($maritalid, $maritalname)=explode(",", $row["maritalcid"]);
		
		if ($idxrow==1) {
			$output.="
					<tr>
					<td align=\"left\" colspan=\"19\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$deptname}</td>
				</tr>";
				$NO=0;	
		}else{
			if (($deptdetail!=$deptname)){
				if ($total_amount_inc[1]<>0){						
					$GRAND_c_upahharian+=$c_upahharian;					
					$GrandTotalEMP+=$NO;
					$output.="
					<tr>
						<td align=\"left\" colspan=\"4\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";	
						
						for ($i=1;$i<=count($total_amount_inc);$i++){
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_inc[$i])."</td>";
							$GRAND_ttl_idx_inc[$i]+=$total_amount_inc[$i];
						}
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_ot_dep)."</td>";
						$GRAND_ttl_ot+=$total_ot_dep;

						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_manualgross_dep)."</td>";
						$GRAND_ttl_manualgross+=$total_manualgross_dep;
						
						

						$GRAND_ttl_income+=$ttl_income;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_income)."</td>";
						
						$GRAND_total_pph21+=$total_pph21;
						$GRAND_ttl_deduction+=$ttl_deduction;
						$GRAND_ttl_actual+=$ttl_actual;
						$GRAND_ttl_bpjs_kes4+=$ttl_bpjs_kes4;
						$GRAND_ttl_bpjstkjkk+=$ttl_bpjstkjkk;
						$GRAND_ttl_bpjstkjkm+=$ttl_bpjstkjkm;
						$GRAND_ttl_bpjstkjkt+=$ttl_bpjstkjkt;	

						$GRAND_ttl_bruto2+=$ttl_bruto2;						
						$GRAND_ttl_bjab+=$ttl_bjab;
						$GRAND_ttl_bpjs_tk3prc+=$ttl_bpjs_tk3prc;
						$GRAND_ttl_bpjs_kes1prc+=$ttl_bpjs_kes1prc;
						$GRAND_ttl_netto+=$ttl_neto;
						$GRAND_ttl_ptkp+=$ttl_ptkp;
						$GRAND_ttl_pph21+=$total_pph21;	
						
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkt)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bruto2)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bjab)."</td>								  
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_tk3prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes1prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_neto)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_ptkp)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_pph21)."</td>
								  ";
						
					$output.="</tr>";
					
					$output.="<tr>
						<td align=\"left\" colspan=\"19\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
					</tr>";
					
					$total_pph21=0;
					$ttl_ptkp=0;
					$ttl_neto=0;
					$ttl_bpjs_tk3prc=0;
					$ttl_bpjs_kes1prc=0;
					$ttl_bjab=0;
					$c_upahharian=0;
					$ttl_bruto2=0;
					$ttl_income=0;
					$ttl_deduction=0;
					$ttl_actual=0;
					$ttl_bpjs_kes4=0;
					$ttl_bpjstkjkk=0;
					$ttl_bpjstkjkm=0;
					$ttl_bpjstkjkt=0;
					
					$total_amount_inc=array();
					$total_amount_ded=array();
					$bpjs_tk3prc=0;
					$bpjkes1prc=0;					
					$total_amount_s2=0;
					$total_amount_s3=0;	
					$total_ot_dep=0;
					$total_manualgross_dep=0;			
				}
				
				
				$output.="<tr>
					<td align=\"left\" colspan=\"19\" style=\"$bgtd $brb $wd $fw font-size: 10px;\">{$deptname}</td>
				</tr>";
				$NO=0;			
			}
		}
		
		
		
		$NO++;
		$output.="
			<tr>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brtbs $fn\">{$NO}</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb $fs\">" . $r["NIK"] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb $fs\">" . $r["userid"] . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"left\" style=\"$brtb\">" . $r["name"] . "</td>";
				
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

				$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";		
				$INCOME+=$AMOUNT;
			}			
		}	

		//tamabahan toto 10 juli 20
		//tambahan komponen overtime
		$cekstr=0;
		$ot_r=0;
		$ot_transport=0;
		$ot_meal=0;
		$gt_ot=0;
		
		$cekstr = "select * FROM `tbpayprocessa_overtime` where `empid`='" . $r['empid'] . "' and `monthpay`='" . $from_month . "' and `yearpay`='" . $from_years . "'";		
		$rcek = sql_query($cekstr);
		while ($dr = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$ot_r += $dr['value_ot'];			
			$ot_transport += $dr['val_all_transport'];			
			$ot_meal += $dr['val_all_meal'];			
		}
		$gt_ot = $ot_r + $ot_transport + $ot_meal;		
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $gt_ot . "</td>";		
		$INCOME+=$gt_ot;
		$total_ot_dep+=$gt_ot;
		//end tambahan 10 juli 20
		
		//tambahan 13 juli 20 add manual gross
		$addmanualgross=0;
		$cekstr = "select * FROM `tbpayaddgross` where `empid`='" . $r['empid'] . "' and `dateaddprocess` between '" . $DT1 . "' and '".$DT2 . "'";		
		$rcek = sql_query($cekstr);
		while ($dr = sql_fetch_array($rcek, MYSQLI_ASSOC)) {
			$addmanualgross += $dr['ammount'];		
		}			
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $addmanualgross . "</td>";		
		$INCOME+=$addmanualgross;
		$total_manualgross_dep+=$addmanualgross;


		$ttl_income+=$INCOME;	
		$ttl_lain+=	$INCOME;
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $INCOME . "</td>";		
				
		
		for ($zz=1;$zz<=4;$zz++){
			$idxc=16+$zz;
			$bpjs[$zz]+=floatval(decrypt($r["amount".$idxc]));			
		}
		
		$bpjs_kes4=0;
		$bpjstkjkk=0;
		$bpjstkjkm=0;
		$bpjstkjkt=0;
		$lain=0;
		//bpjs
		for ($ibp=1;$ibp<=50;$ibp++){
			if (strtolower($r["desc".$ibp])=="bpjs kes [4%]"){
				$bpjs_kes4=floatval(decrypt($r["amount".$ibp]));
				$ttl_lain+=	$bpjs_kes4;				
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkk [0,24%]"){
				$bpjstkjkk=floatval(decrypt($r["amount".$ibp]));
				$ttl_lain+=	$bpjstkjkk;
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkm [0,3%]"){
				$bpjstkjkm=floatval(decrypt($r["amount".$ibp]));
				$ttl_lain+=	$bpjstkjkm;
			}elseif (strtolower($r["desc".$ibp])=="bpjs tk jkt [5,7%]"){
				$bpjstkjkt=floatval(decrypt($r["amount".$ibp]));			
				$ttl_lain+=	$bpjstkjkt;
			}
		}
		$ttl_bpjs_kes4+=$bpjs_kes4;
		$ttl_bpjstkjkk+=$bpjstkjkk;
		$ttl_bpjstkjkm+=$bpjstkjkm;
		$ttl_bpjstkjkt+=$bpjstkjkt;
		$ttl_bruto2+=$ttl_lain;
		//$ttl_bjab+=decrypt($r['ptkptotal']);

		//echo "lain ".$ttl_lain;" bjab ".$ttl_bjab;die;
		$ttl_bjab=($ttl_lain) * (5/100);// decrypt($r['ptkptotal']);
		
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjs_kes4) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjstkjkk) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjstkjkm) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjstkjkt) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($ttl_lain) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb\">" . rupiah($ttl_bjab) . "</td>";
		
		//bpjs
		for ($ibp=1;$ibp<=50;$ibp++){
			if (strtolower($r["desc".$ibp])=="bpjs tk [3%]"){
				$bpjs_tk3prc=floatval(decrypt($r["amount".$ibp]));	
				$ttl_bpjs_tk3prc+=$bpjs_tk3prc;
			}elseif (strtolower($r["desc".$ibp])=="bpjs kes [1%]"){
				$bpjkes1prc=floatval(decrypt($r["amount".$ibp]));				
				$ttl_bpjs_kes1prc+=$bpjkes1prc;
			}
		}
		
		$sts_tax=explode(",",$r['maritalsts']);
		$ttl_neto+=decrypt($r['annual_income']);
		$selislihptkp=decrypt($r['annual_income'])-decrypt($r['ptkptotal']);
		if ($selislihptkp<=0){
			$selislihptkp=0;
		}
		//$ttl_ptkp+=decrypt($r['ptkptotal']);
		$ttl_ptkp+=$selislihptkp; //yang dipake ini
		$total_pph21+=decrypt($r['pph21monthly']);
		$output.="<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjs_tk3prc) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($bpjkes1prc) . "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah(decrypt($r['annual_income'])). "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $sts_tax[1]. "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah($selislihptkp). "</td>
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . rupiah(decrypt($r['pph21monthly'])). "</td>
				
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $deptname . "</td>				
				<td style=\"font-size: 10px;font-weight: bold; align=\"right\" style=\"$brb $fn\">" . $namabank . "</td>
			</tr>";
			
			$deptdetail=$deptname;
			//_--------------------------------record terakhir ada totalnya
			if($idxrow==$countc){ 
				if ($total_amount_inc[1]<>0){					
					$GRAND_c_upahharian+=$c_upahharian;
					$GrandTotalEMP+=$NO;
					$output.="
					<tr>
						<td align=\"left\" colspan=\"4\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">TOTAL</td>";		
	
						for ($i=1;$i<=count($total_amount_inc);$i++){
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_amount_inc[$i])."</td>";
							$GRAND_ttl_idx_inc[$i]+=$total_amount_inc[$i];
						}
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_ot_dep)."</td>";
						$GRAND_ttl_ot+=$total_ot_dep;

						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_manualgross_dep)."</td>";
						$GRAND_ttl_manualgross+=$total_manualgross_dep;

						$GRAND_ttl_income+=$ttl_income;
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_income)."</td>";
						
						$GRAND_total_pph21+=$total_pph21;
						$GRAND_ttl_deduction+=$ttl_deduction;
						$GRAND_ttl_actual+=$ttl_actual;
						$GRAND_ttl_bpjs_kes4+=$ttl_bpjs_kes4;
						$GRAND_ttl_bpjstkjkk+=$ttl_bpjstkjkk;
						$GRAND_ttl_bpjstkjkm+=$ttl_bpjstkjkm;
						$GRAND_ttl_bpjstkjkt+=$ttl_bpjstkjkt;
						
						$GRAND_ttl_bruto2+=$ttl_bruto2;						
						$GRAND_ttl_bjab+=$ttl_bjab;
						$GRAND_ttl_bpjs_tk3prc+=$ttl_bpjs_tk3prc;
						$GRAND_ttl_bpjs_kes1prc+=$ttl_bpjs_kes1prc;
						$GRAND_ttl_netto+=$ttl_neto;
						$GRAND_ttl_ptkp+=$ttl_ptkp;
						$GRAND_ttl_pph21+=$total_pph21;
						
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjstkjkt)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bruto2)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bjab)."</td>								  
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_tk3prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_bpjs_kes1prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_neto)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($ttl_ptkp)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($total_pph21)."</td>
								  ";
						
					$output.="</tr>";
					
					$output.="<tr>
						<td align=\"left\" colspan=\"19\" style=\"$bgtdbatas $brb $wd $fw font-size: 10px;\"></td>					
					</tr>";					
					
					$output.="
					<tr>
						<td align=\"left\" colspan=\"2\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">GRAND TOTAL</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\">$GrandTotalEMP</td>
						<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $fw\"></td>";
						
						for ($i=1;$i<=count($total_amount_inc);$i++){
							$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_idx_inc[$i])."</td>";
						}
						
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_ot)."</td>";

						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_manualgross)."</td>";

						$output.="
						<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_income)."</td>";
						
						$output.="<td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjs_kes4)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkk)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkm)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjstkjkt)."</td>
								  
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bruto2)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bjab)."</td>								  
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjs_tk3prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_bpjs_kes1prc)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_netto)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\"></td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_ptkp)."</td>
								  <td align=\"right\" style=\"$bgtdtotal $brb $wd $fw font-size: 10px;\">".rupiah($GRAND_ttl_pph21)."</td>
								  ";
						
					$output.="</tr>";
					
					
				}
			}
			//_--------------------------------record terakhir ada totalnya
	}

	
	// exit;
	$output.="</tr>";
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=pph21detail" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
