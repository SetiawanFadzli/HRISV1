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
	$brtbs="border: 1px solid #666;";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$bgtd="background: #EDBB99;";
	$bgtdtotal="background: #C0C0C0;";
	$bgtdbatas="background: #FFFFFF;";
	#FFFFFF
	
	$fh = @fopen("empid_export_equip_".getMyCookies('keico_username').".txt", 'r');
	$theData = @fread($fh, @filesize("empid_export_equip_".getMyCookies('keico_username').".txt"));
	@fclose($fh);
			
	if(!empty($theData)){
		$num=0;
		$max_receive="";
		
		// $lines=@explode("", $theData);
	}

	// echo "90 =>".$theData."<br/>";
	//EXPLODE TANGGAL
	// $date_ex=explode(">_<",$theData);
	// $theData=trim($date_ex[0]);

	$Arr_ex=explode(",",$theData);
	$Arr_Uniq=array_unique($Arr_ex);
	$Juml_arr=max(array_keys($Arr_Uniq));

	// echo "43 =>".$Juml_arr."<br/>";
	$emp_arr=" `toolid` IN ( ";
	for($AA=1;$AA<=$Juml_arr;$AA++){
		if($emp_arr<>" `toolid` IN ( "){
			$emp_arr.=",";
		}
		$empid=$Arr_Uniq[$AA];
		$emp_arr.="'".$empid."'";
	}
	$emp_arr.=")";
	
	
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
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">NO.</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs $fw; vertical-align: middle;\">NAMA BARANG</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $fw width: 100px; height: 25px; vertical-align: middle;\">KATEGORI</td>				
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">JENIS</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw height: 25px; vertical-align: middle;\">TIPE</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 500px; $fw; vertical-align: middle;\">DESCRIPTION</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">NAMA PEMILIK</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">ALAMAT PEMILIK</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">TAHUN PEMBUATAN</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtbs width: 100px; $fw; vertical-align: middle;\">NOMOR MESIN</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NOMOR POLISI</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw;  vertical-align: middle;\">TANGGAL KIR</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw;  vertical-align: middle;\">WARNA</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">MODEL</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">MERK</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NOMOR RANGKA</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">BPKB DISIMPAN</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL STNK</td>
				<td rowspan=\"2\" align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">HARUS DIKEMBALIKAN</td>
				<td align=\"center\" colspan=\"3\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">STNK</td>
				<td align=\"center\" colspan=\"2\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">GANTI PLAT</td>
				<td align=\"center\" colspan=\"4\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">ASURANSI</td>
				<td align=\"center\" colspan=\"2\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">PEMAKAI</td>
				<td align=\"center\" colspan=\"3\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">KIR</td>
				<td align=\"center\" colspan=\"3\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">SERVICE</td>
				
			</tr>
			<tr>		
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">PERPANJANGAN</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TAHUN</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL PERPANJANGAN</td>
				
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">PERPANJANGAN KE</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL GANTI PLAT</td>
				
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">JENIS ASURANSI</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NOMOR ASURANSI</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL ASURANSI</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NAMA ASURANSI</td>
				
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">Tanggal</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">NAMA PEMAKAI</td>
				
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">PERPANJANGAN</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TAHUN</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL PERPANJANGAN</td>
				
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TANGGAL SERVICE</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">TEMPAT SERVICE</td>
				<td align=\"center\" style=\"$bg $brtb $wd $fw; vertical-align: middle;\">KILOMETER</td>
				
				
			</tr>";
			
	$S_equipment="SELECT * FROM `tbequipment` WHERE ".$emp_arr." ORDER BY `storepurc` ASC";
	$Q_equipment=mysqli_query($konprocess,$S_equipment);
	$no=0;
	while($D_equipment=mysqli_fetch_array($Q_equipment,MYSQLI_ASSOC)){
		// echo "60 <br/>";
		$no++;
		$toolname=$D_equipment['toolname'];
		$category=$D_equipment['category'];
		$jenis=$D_equipment['ownership'];
		$tipe=$D_equipment['tipe'];
		$descr=$D_equipment['descr'];
		$nama_pemilik=$D_equipment['storepurc'];
		$alamat_pemilik=$D_equipment['addresspurc'];
		$tahun_pembuatan=$D_equipment['waranty'];
		$nomor_mesin=$D_equipment['platenumber'];
		$nomor_polisi=$D_equipment['stnk'];
		$tanggal_kir=$D_equipment['date_kir'];
		$warna=$D_equipment['colorEquip'];
		$model=$D_equipment['model'];
		$merk=$D_equipment['pricepurc'];
		$nomor_rangka=$D_equipment['bpkb'];
		$bpkb_disimpan=$D_equipment['bpkb_disimpan'];
		$tanggal_stnk=$D_equipment['date_stnk'];
		$returnback=$D_equipment['returnback'];
		
		if(strtolower($returnback)=="on"){
			$returnback="YA";
		}
		
		$output.="<tr>				
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($no)."</td>
				<td align=\"center\" style=\" $brtbs $fs; vertical-align: middle;\">".strtoupper($toolname)."</td>
				<td align=\"center\" style=\" $brtb width: 100px; height: 25px; vertical-align: middle;\">".strtoupper($category)."</td>				
				<td align=\"center\" style=\" $brtbs width: 100px; $fw; vertical-align: middle;\">".strtoupper($jenis)."</td>
				<td align=\"center\" style=\" $brtb $wd height: 25px; vertical-align: middle;\">".strtoupper($tipe)."</td>
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($descr)."</td>
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($nama_pemilik)."</td>
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($alamat_pemilik)."</td>
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($tahun_pembuatan)."</td>
				<td align=\"center\" style=\" $brtbs width: 100px; vertical-align: middle;\">".strtoupper($nomor_mesin)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($nomor_polisi)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($tanggal_kir)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($warna)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($model)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($merk)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($nomor_rangka)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($bpkb_disimpan)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($tanggal_stnk)."</td>
				<td align=\"center\" style=\" $brtb $wd; vertical-align: middle; \">".strtoupper($returnback)."</td>
				<td colspan=\"3\" align=\"center\" valign=\"middle\" style=\" $brtb $wd \">
					<table>";
					$S_STNK_ex="SELECT * FROM `tbtstnka` where `toolid`='".$D_equipment['toolid']."'";
					$Q_STNK_ex=mysqli_query($konprocess,$S_STNK_ex);
					while($D_STNK_ex=mysqli_fetch_array($Q_STNK_ex,1)){
						$output.="<tr>
							<td align=\"center\">".strtoupper($D_STNK_ex['no_stnk'])."</td>
							<td align=\"center\">".strtoupper($D_STNK_ex['year'])."</td>
							<td align=\"left\">".strtoupper($D_STNK_ex['date_stnk'])."</td>
						</tr>";
					}
				
				$output.="</table>
				</td>
				<td colspan=\"2\" align=\"center\" valign=\"middle\" style=\" $brtb $wd $fw\">
					<table>";
					$S_PLAT_ex="SELECT * FROM `tbtplata` where `toolid`='".$D_equipment['toolid']."'";
					$Q_PLAT_ex=mysqli_query($konprocess,$S_PLAT_ex);
					
					while($D_PLAT_ex=mysqli_fetch_array($Q_PLAT_ex,1)){
						$output.="<tr>
							<td>".strtoupper($D_PLAT_ex['no_stnk'])."</td>
							<td>".strtoupper($D_PLAT_ex['date_plat'])."</td>
						</tr>";
					}
				$output.="</table>
				</td>
				<td colspan=\"4\" align=\"center\" valign=\"middle\" style=\" $brtb $wd $fw\">
					<table>";
					
					$S_ASURANSI_ex="SELECT * FROM `tbtasuransia` WHERE `toolid`='".$D_equipment['toolid']."'";
					$Q_ASURANSI_ex=mysqli_query($konprocess,$S_ASURANSI_ex);
					
					while($D_ASURANSI_ex=mysqli_fetch_array($Q_ASURANSI_ex,1)){
						$output.="<tr>
							<td align=\"left\">".strtoupper($D_ASURANSI_ex['jenis_asuransi'])."</td>
							<td align=\"left\" style=\"$fs\">".strtoupper($D_ASURANSI_ex['no_asuransi'])."</td>
							<td align=\"left\">".strtoupper($D_ASURANSI_ex['date_asuransi'])."</td>
							<td align=\"left\">".strtoupper($D_ASURANSI_ex['nama_asuransi'])."</td>
						</tr>";
					}	
					$output.="</table>
				</td>
				<td colspan=\"2\" align=\"center\" valign=\"middle\" style=\" $brtb $wd $fw\">
					<table>";
					
					$S_PEMAKAI_ex="SELECT * FROM `tbtpemakaia` where `toolid`='".$D_equipment['toolid']."'";
					$Q_PEMAKAI_ex=mysqli_query($konprocess,$S_PEMAKAI_ex);
					
					while($D_PEMAKAI_ex=mysqli_fetch_array($Q_PEMAKAI_ex,1)){
						$output.="<tr>
							<td align=\"left\">".strtoupper($D_PEMAKAI_ex['date_pemakai'])."</td>";
						
						$S_pemakai_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$D_PEMAKAI_ex['empid']."'";
						$Q_pemakai_empid=mysqli_query($konprocess,$S_pemakai_empid);
						$D_pemakai_empid=mysqli_fetch_array($Q_pemakai_empid,1);
						$name_pemakai=$D_pemakai_empid['firstname']." ".$D_pemakai_empid['midname']." ".$D_pemakai_empid['lastname'];
						$PEMAKAI="";
						
						if(trim($name_pemakai)==""){
							if($D_pemakai['divisionid']<>""){
								$PEMAKAI.= "Divisi : ".$D_pemakai['divisionid']."<br/>";
							}
							
							if($D_pemakai['deptid']<>""){
								$PEMAKAI.= "Dept : ".$D_pemakai['deptid']."<br/>";
							}
							
							if($D_pemakai['positionid']<>""){
								$PEMAKAI.= "Position : ".$D_pemakai['positionid']."<br/>";
							}
							
							if($D_pemakai['category']<>""){
								$PEMAKAI.= "Kategory : ".$D_pemakai['category']."<br/>";
							}
							
							if($D_pemakai['divisionid']=="" && $D_pemakai['deptid']=="" && $D_pemakai['positionid']=="" && $D_pemakai['category']==""){
								$PEMAKAI.= "ALL";
							}
						}else{
							$PEMAKAI.= $name_pemakai;
						}
						$output.="<td align=\"left\">".strtoupper($PEMAKAI)."</td></tr>";
					}	
					$output.="</table>
				</td>
				<td colspan=\"3\" align=\"center\" valign=\"middle\" style=\" $brtb $wd $fw\">
					<table>";
					$S_KIR_ex="SELECT * FROM `tbtkira` WHERE `toolid`='".$D_equipment['toolid']."'";
					$Q_KIR_ex=mysqli_query($konprocess,$S_KIR_ex);
					WHILE($D_KIR_ex=mysqli_fetch_array($Q_KIR_ex,1)){
						$output.="<tr>
							<td align=\"center\">".strtoupper($D_KIR_ex['no_kir'])."</td>
							<td align=\"center\">".strtoupper($D_KIR_ex['year'])."</td>
							<td align=\"left\">".strtoupper($D_KIR_ex['date_kir'])."</td>
						</tr>";
					}
					$output.="</table>
				</td>
				<td colspan=\"3\" align=\"center\" valign=\"middle\" style=\" $brtb $wd $fw\">
					<table>";
					$S_SERVICE_ex="SELECT * FROM `tbtservicea` WHERE `toolid`='".$D_equipment['toolid']."' GROUP BY `tanggal_service`,`tempat_service`";
					$Q_SERVICE_ex=mysqli_query($konprocess,$S_SERVICE_ex);
					WHILE($D_SERVICE_ex=mysqli_fetch_array($Q_SERVICE_ex,1)){
						$output.="<tr>
							<td align=\"left\">".strtoupper($D_SERVICE_ex['tanggal_service'])."</td>
							<td align=\"left\">".strtoupper($D_SERVICE_ex['tempat_service'])."</td>
							<td align=\"left\">".strtoupper($D_SERVICE_ex['kilometer'])."</td>
						</tr>";
					}
					$output.="</table>
				</td>
			</tr>";
	}
			
	

	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=EQUIPMENT.xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
	exit;
	

