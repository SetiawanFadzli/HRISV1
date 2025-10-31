<?php
	
	error_reporting(0);
	$konprocess=mysqli_connect("localhost","root","");
	mysqli_select_db($konprocess,'hr_hrms_rider');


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
	#FFFFFF
	
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	$username=getMyCookies('keico_username');
	$periode=getMyCookies('periode');
	$grpreport=getMyCookies('grpreport');
	$toolid=$_GET['toolid'];
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>				
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">NO POLISI</td>
				<td align=\"center\" colspan=\"2\" style=\"$bg $brtb $fw width: 100px; vertical-align: middle; height: 25px;\">NAMA</td>				
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">MERK/TYPE</td>
				<td align=\"center\" colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px; vertical-align: middle;\">NOMOR</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">WARNA</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">BERLAKU STNK</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">TAHUN</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">JENIS ASURANSI</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">NOMOR ASURANSI</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL ASURANSI</td>
				<td align=\"center\" rowspan=\"2\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NAMA ASURANSI</td>
				
			</tr>
			<tr>
				<td align=\"center\" style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">PEMAKAI</td>				
				<td align=\"center\" style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">PEMILIK</td>

				<td align=\"center\" style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">RANGKA</td>
				<td align=\"center\" style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">MESIN</td>
			</tr>";
			
	$idx_p=0;
	$outp_pemakai="<td align=\"left\"  style=\"$brtb $fs\"></td>";
	$S_pemakai="SELECT * FROM `tbtpemakaia` inner join `tbempinfa` on `tbtpemakaia`.`empid`=`tbempinfa`.`empid` WHERE `tbtpemakaia`.`toolid`='".$toolid."' order by `tbtpemakaia`.`date_pemakai`";
	$mysqlp=mysqli_query($konprocess,$S_pemakai);
	while ($data_p=mysqli_fetch_array($mysqlp,MYSQLI_ASSOC)){
		// echo "64 =>";
		$idx_p++;
		if ($idx_p==1){			
			$outp_pemakai="<table cellpadding=\"0\" cellspacing=\"0\">";
		}
		$outp_pemakai.="<tr>
			<td align=\"left\" style=\"$brtb $fs; vertical-align: middle;\">" . $data_p["firstname"].' '.$data_p["midname"].' '.$data_p["lastname"].' ('.date('d-M-Y',strtotime($data_p["date_pemakai"])).')' . "</td>			
		</tr>
		";
	}
	/*if($idx_p==0){
		// $outp_pemakai="<table cellpadding=\"0\" cellspacing=\"0\">";
		$outp_pemakai.="<tr>
			<td align=\"left\" rowspan=\"20\" style=\"$brtb $fs\"></td>			
		</tr>";
	}*/
	if ($idx_p>0){		
		$outp_pemakai.="</table>";
	}


	$outp_asuransi="";		
	$query="SELECT * FROM `tbtasuransia` WHERE `toolid`='$toolid' order by date_asuransi";
	$noUrut=0;		
	$mysql=mysqli_query($konprocess,$query);
	
	while($r=mysqli_fetch_array($mysql,MYSQLI_ASSOC)){
		$noUrut++;
		if ($noUrut==1){
			$outp_asuransi.="
					<td align=\"center\" style=\"$brtb; vertical-align: middle;\">".strtoupper($r['jenis_asuransi'])."</td>
					<td align=\"center\" style=\"$brtbs $fs; vertical-align: middle;\">".strtoupper($r['no_asuransi'])."</td>
					<td align=\"center\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('d-M-Y',strtotime($r["date_asuransi"]))) . "</td>
					<td align=\"center\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($r["nama_asuransi"]) . "</td>
				</tr>";
		}else{
			$outp_asuransi.="<tr>";				
				$outp_asuransi.="
				<td align=\"center\" style=\"$brtb; vertical-align: middle;\">".strtoupper($r['jenis_asuransi'])."</td>
				<td align=\"center\" style=\"$brtbs $fs; vertical-align: middle;\">".strtoupper($r['no_asuransi'])."</td>
				<td align=\"center\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('d-M-Y',strtotime($r["date_asuransi"]))) . "</td>
				<td align=\"center\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($r["nama_asuransi"]) . "</td>
			</tr>";
		}
	}
	

	$idxX=0;
	
	if ($noUrut>=$idx_p){
		$idxX=$noUrut;
	}elseif ($noUrut<=$idx_p){
		$idxX=$idx_p;
	}
	
	if($idx_p==0){
		$outp_pemakai="<td align=\"left\" rowspan=\"$idxX\" style=\"$brtb $fs\"></td>";
	}
	// echo "119 =>".$idxX."<br/>";
	$S_equipment="SELECT * FROM `tbequipment` WHERE `toolid`='".$toolid."'";
	$mysql=mysqli_query($konprocess,$S_equipment);
	$data_equipment=mysqli_fetch_array($mysql,MYSQLI_ASSOC);
	$output.="<tr>
					<td align=\"center\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["stnk"]) . "</td>";
					if($idx_p>0){
						$output.="<td rowspan=\"".$idxX."\" style=\"$brtb $fs\">";
					}
					
					$output.=$outp_pemakai;	//menampilkan pemakai					
					
					if($idx_p>0){
						$output.="</td>";
					}
					$output.="<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["storepurc"]) . "</td> ";//pemilik	
					$output.="<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["pricepurc"]) . "</td>
					<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["bpkb"]) . "</td>
					<td align=\"center\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["platenumber"]) . "</td>
					<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["colorEquip"]) . "</td>
					<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('d-M',strtotime($data_equipment["date_stnk"]))) . "</td>
					<td align=\"center\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('Y',strtotime($data_equipment["date_stnk"]))) . "</td>
					
			  ";

	$output.=$outp_asuransi;

	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	
	
	header("Content-Disposition: attachment; filename=ASURANSI-" . $data_equipment['toolname'] . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
	

