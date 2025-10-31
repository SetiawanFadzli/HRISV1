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
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">NO POLISI</td>
				<td align=\"center\"  colspan=\"2\" style=\"$bg $brtb $fw width: 100px; vertical-align: middle; height: 25px;\">NAMA</td>				
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">MERK/TYPE</td>
				<td align=\"center\"  colspan=\"2\" style=\"$bg $brtb $wd $fw height: 25px; vertical-align: middle;\">NOMOR</td>
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">WARNA</td>
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">BERLAKU STNK</td>
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">TAHUN</td>
				<td align=\"center\"  rowspan=\"2\" style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">DETAIL SERVICE</td>
			</tr>
			<tr>
				<td align=\"center\"  style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">PEMAKAI</td>				
				<td align=\"center\"  style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">PEMILIK</td>

				<td align=\"center\"  style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">RANGKA</td>
				<td align=\"center\"  style=\"$bg $brb $wd $fw height: 25px; vertical-align: middle;\">MESIN</td>
			</tr>";
			
	$idx_p=0;
	$outp_pemakai="<td align=\"left\" style=\"$brtb $fs\"></td>";
	$S_pemakai="SELECT * FROM `tbtpemakaia` inner join `tbempinfa` on `tbtpemakaia`.`empid`=`tbempinfa`.`empid` WHERE `tbtpemakaia`.`toolid`='".$toolid."' order by `tbtpemakaia`.`date_pemakai`";
	$mysqlp=mysqli_query($konprocess,$S_pemakai);
	while ($data_p=mysqli_fetch_array($mysqlp,MYSQLI_ASSOC)){
		$idx_p++;
		if ($idx_p==1){			
			$outp_pemakai="<table cellpadding=\"0\" cellspacing=\"0\">";
		}
		$outp_pemakai.="<tr>
			<td align=\"left\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_p["firstname"].' '.$data_p["midname"].' '.$data_p["lastname"].' ('.date('d-M-Y',strtotime($data_p["date_pemakai"])).')' ). "</td>			
		</tr>
		";
	}
	if ($idx_p>0){		
		$outp_pemakai.="</table>";
	}


	$outp_asuransi="";		
	$query="SELECT * FROM `tbtservicea` WHERE `toolid`='$toolid' order by tanggal_service,nama_pekerjaan,id";
	$noUrut=0;		
	$mysql=mysqli_query($konprocess,$query);
	$tglservice='';
	$totalall=0;
	$totalpertgl=0;
	$jumlahdataservice=0;
	$jumlahsemuadata=mysqli_num_rows($mysql);	
	if ($jumlahsemuadata>0){
		$noUrut++;
		$outp_asuransi="<td rowspan=\"2\" style=\"$brtb $fs\">";
		$outp_asuransi.="<table cellpadding=\"0\" cellspacing=\"0\">
		<tr>
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">TANGGAL SERVICE</td>
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">TEMPAT SERVICE</td>
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">KM</td>
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">KATEGORI</td>
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">ITEM</td>
			
			<td align=\"center\"   style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">QTY</td>
			<td align=\"center\"  style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">UNIT PRICE</td>
			<td align=\"center\"  style=\"$bg $brtbs width: 100px; vertical-align: middle; $fw\">AMMOUNT</td></tr>
		";
	}

	//$query="SELECT * FROM `tbtservicea` WHERE `toolid`='$toolid' order by tanggal_service,nama_pekerjaan,id";	
	$query="SELECT * FROM `tbtservicea` WHERE `toolid`='$toolid' group by tanggal_service";	
	$mysql=mysqli_query($konprocess,$query);
	$gt_total=0;
	$whileidx=0;
	$totalk=array();
	while($r=mysqli_fetch_array($mysql,MYSQLI_ASSOC)){
		$whileidx++;
		//echo "data ".$r["tanggal_service"]."<br>";
		//untuk mendapatkan rowspan
		$cek="select count(*) as total from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."'";
		$d=mysqli_query($konprocess,$cek);
		$rr=mysqli_fetch_array($d,MYSQLI_ASSOC);
		$jj=$rr['total'];
		// echo "tgl ".$r['tanggal_service']." jumlah ".$jj."<br>";
		//end rowspan

		
		$totalall+=$r['total'];	
		$totalpertgl+=$r['total'];		
		
			
		$outp_asuransi.="<tr>
				<td align=\"middle\" valign=\"top\" rowspan=\"".$jj."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('d-M-Y',strtotime($r["tanggal_service"]))) . "</td>					
				<td align=\"middle\"  valign=\"top\" rowspan=\"".$jj."\" style=\"$brtb; vertical-align: middle;\">".strtoupper($r['tempat_service'])."</td>
				<td align=\"middle\"   valign=\"top\" rowspan=\"".$jj."\" style=\"$brtbs $fn; vertical-align: middle;\">".strtoupper($r['kilometer'])."</td>";
		
		//untuk mendapatkan rowspan
		// $kj=2;
		
		for ($k=1;$k<=3;$k++){
			$cek_data=1;
			$cek="select count(*) as total from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."' and `nama_pekerjaan`='".$k."'";
			$d=mysqli_query($konprocess,$cek);
			$rr=mysqli_fetch_array($d,MYSQLI_ASSOC);
			$jj=$rr['total'];
			//echo "pekerjaan ".$k." jumlah ".$jj."<br>";
			//end rowspan
			
			if($k=='1'){
				$cek_nama_pekerja="select * from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."' and (`nama_pekerjaan`='".$k."')";
				$d_nama_pekerja=mysqli_query($konprocess,$cek_nama_pekerja);
				$rr_nama_pekerja=mysqli_fetch_array($d_nama_pekerja,MYSQLI_ASSOC);
				$kat_tipe=1;
				if($rr_nama_pekerja){
					$outp_asuransi.="<td align=\"left\"  valign=\"top\" rowspan=\"".$jj."\" style=\"$brtbs $fn; vertical-align: middle;\">NAMA PEKERJAAN</td>";
				}else{
					$cek_data="";
				}
			}elseif($k=='2'){
				$cek_nama_barang="select * from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."' and (`nama_pekerjaan`='".$k."')";
				$d_nama_barang=mysqli_query($konprocess,$cek_nama_barang);
				$rr_nama_barang=mysqli_fetch_array($d_nama_barang,MYSQLI_ASSOC);
				$kat_tipe=2;
				if($rr_nama_barang){
					$outp_asuransi.="<tr><td align=\"left\"   valign=\"top\" rowspan=\"".$jj."\" style=\"$brtbs $fn; vertical-align: middle;\">BARANG-BARANG</td>";
				}else{
					$cek_data="";
				}
			}else{
				$cek_nama_kosong="select count(*) as total from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."' and (`nama_pekerjaan` IS NULL or `nama_pekerjaan`='')";
				$d_nama_kosong=mysqli_query($konprocess,$cek_nama_kosong);
				$rr_nama_kosong=mysqli_fetch_array($d_nama_kosong,MYSQLI_ASSOC);
				$rowspan=$rr_nama_kosong['total'];
				$kat_tipe=3;
				if($rr_nama_kosong['total']<>0){
					$outp_asuransi.="<td align=\"left\"  valign=\"top\" rowspan=\"".$rowspan."\" style=\"$brtbs $fn\"></td>";
				}else{
					$cek_data="";
				}
			}

			//cari detailnya
			$jk=0;
			$cek="select * from `tbtservicea` where `toolid`='".$r['toolid']."' and `tanggal_service`='".$r['tanggal_service']."' and (`nama_pekerjaan`='".$k."' or `nama_pekerjaan` IS NULL or `nama_pekerjaan`='')";
			// echo "cekkk ".$cek."<br>";
			// $totalk[$kat_tipe]=0;
			$d=mysqli_query($konprocess,$cek);
			if($cek_data<>""){
				while($rr=mysqli_fetch_array($d,MYSQLI_ASSOC)){
					$totalk[$whileidx]+=$rr['total'];
					// echo $totalk[$whileidx]."+=".$rr['total']."-".$whileidx."<br/>"; 
					$gt_total+=$rr['total'];
					$jk++;
					if ($jk>1){
						$outp_asuransi.="<tr>";	
					}
					$outp_asuransi.="<td align=\"left\"  style=\"$brtbs $fn; vertical-align: middle;\">".strtoupper($rr['descr'])."</td>";				
					$outp_asuransi.="<td align=\"right\"  style=\"$brtbs $fn; vertical-align: middle;\">".strtoupper($rr['jumlah'])."</td>";
					$outp_asuransi.="<td align=\"right\"  style=\"$brtbs $fn; vertical-align: middle;\">".strtoupper($rr['harga_satuan'])."</td>";
					$outp_asuransi.="<td align=\"right\"  style=\"$brtbs $fn; vertical-align: middle;\">".strtoupper($rr['total'])."</td>";
					$outp_asuransi."</tr>";
				}
			}
		}
		
		// print_r($totalk);
		// echo "<br/>";
		$outp_asuransi.="<tr>
			<td align=\"left\" colspan=\"7\"  style=\"$brtbs $fn\">TOTAL SERVICE</td>
			<td align=\"right\"   style=\"$brtbs $fn\">".strtoupper($totalk[$whileidx])."</td>
			</tr>";
	}
	// echo "165=>".$totalall."<br/>";
	if ($noUrut>0){	
		$outp_asuransi.="<tr>
			<td align=\"left\" colspan=\"7\"  style=\"$brtbs $fn\">GRAND TOTAL SERVICE</td>
			<td align=\"right\"   style=\"$brtbs $fn\">".strtoupper($gt_total)."</td>
			</tr>";	
		
		$outp_asuransi.="</table>";
	}

	$idxX=0;
	
	if ($noUrut>=$idx_p){
		$idxX=$noUrut;
	}elseif ($noUrut<=$idx_p){
		$idxX=$idx_p;
	}
	
	$S_equipment="SELECT * FROM `tbequipment` WHERE `toolid`='".$toolid."'";
	$mysql=mysqli_query($konprocess,$S_equipment);
	$data_equipment=mysqli_fetch_array($mysql,MYSQLI_ASSOC);
	$output.="<tr>
					<td align=\"center\"    rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["stnk"]) . "</td>";
					if($idx_p>0){
						$output.="<td rowspan=\"".$idxX."\" style=\"$brtb $fs\">";
					}
					
					$output.=$outp_pemakai;	//menampilkan pemakai					
					if($idx_p>0){
						$output.="</td>";
					}
					$output.="<td align=\"center\"  valign=\"bottom\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["storepurc"]) . "</td> ";//pemilik	
					$output.="<td align=\"center\"  valign=\"middle\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["pricepurc"]) . "</td>
					<td align=\"center\"   valign=\"middle\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["bpkb"]) . "</td>
					<td align=\"center\"  valign=\"middle\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["platenumber"]) . "</td>
					<td align=\"center\"   valign=\"middle\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper($data_equipment["colorEquip"]) . "</td>
					<td align=\"center\"   valign=\"middle\" rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('d-M',strtotime($data_equipment["date_stnk"]))) . "</td>
					<td align=\"center\"  valign=\"middle\"  rowspan=\"".$idxX."\" style=\"$brtb $fs; vertical-align: middle;\">" . strtoupper(date('Y',strtotime($data_equipment["date_stnk"]))) . "</td>

			  ";
			  	  
	$output.=$outp_asuransi;

	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	
	header("Content-Disposition: attachment; filename=Service-" . $data_equipment['toolname'] . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
	

