<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	// hitung total halaman
	$Rlimit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $Rlimit)-$Rlimit+1;
    }
    
	$data=$_GET['data'];
	
    //geting data toolid
    $toolid=$_GET['toolid'];
    if ($toolid!=''){
    
        setMyCookies("toolid", $toolid);
        echo "<script language='javascript'>window.location='settings.php?menu=tbequipment.php'</script>";
        
    }
    

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> Equipment List</title>
<?php echo $grabber; ?>
<style type="text/css">
	td{
		font-family: Tahoma,"Trebuchet MS",Consolas;
		font-size: 11px;
	}
	
	td a:link, td a:visited{
		text-decoration:none;
		color:#00F;
		font-weight:700;
	}
	
	td a:hover{
		text-decoration:none;
		color:#306;
	}
	
	.listheader2{
		background: url("images/header.png")repeat scroll 0% 0% transparent;
		height: 39px;
		color: rgb(255, 255, 255);
		width: 98.7%;
		border-radius: 7px 7px 0px 0px;
		text-align: right;
		padding-top: 1.5%;
		padding-right: 1.3%;

	}
	.listbawah2 {
    height: 59px;
    width: 100%;
    background: url("images/bawah.png") repeat scroll 0% 0% transparent;
    border-radius: 0px 0px 10px 10px;
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Equipment</div>
<table width="1100"  cellpadding="0" cellspacing="0" id="ntfequipment" style="margin-top:20px;">
  <tbody>
	<tr>
		<td>
			<div id="listluar">
				<table>
					<tbody>
						<tr>
							<td>
								<div class="listheader2">
									<table width="100%" cellspacing="0" cellpadding="1" border="0">
										<tbody>
											<tr>
												<td width="450"></td>
												<td width="450"></td>
												<td width="450"></td>
												</tr>
										</tbody>
									</table>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
				<table width="100%" cellspacing="0" cellpadding="0">
					<tr style="background:url(images/field.png);">						
						<td class="fieldlisth" width="196">Nama Alat</td>						
                        <td class="fieldlisth" width="169">Pemakai</td>
                        <td class="fieldlisth" width="206">BPKB Disimpan</td>
						<?php if ($data=='asuransi'){ ?>
							<!--<td class="fieldlisth" width="151">Nomor <?php echo strtoupper($data);?></td>-->
							<td class="fieldlisth" width="138">Nama <?php echo strtoupper($data);?></td>
     					<?php } ?>
						<td class="fieldlisth" width="151">Tanggal dibuat <?php echo strtoupper($data);?></td>
                        <td class="fieldlisth" width="138">Tanggal berakhir <?php echo strtoupper($data);?></td>
                        <td class="fieldlisth" width="138">Status</td>
						<td class="fieldlisth" width="138">Action</td>
					</tr>
					 <?php
						$dtnow=date("Y-m-d");
						list($c, $a, $b) = explode("-", $dtnow);
						$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a, $b+14, $c));
						$yrnow=date('Y');
					  
						//$data=$_GET['data'];
						$exp=$_GET['exp'];
						$batasan=$_GET['batasan'];
	  
						//$tgl_info=date('Y-m-d', strtotime(date('Y-m')." $batasan month"));
	  
						if ($data=='stnk'){
							//$query = "SELECT * from `tbequipment` a inner join tbequipempneed b on a.toolid=b.toolid where (a.`date_stnk`<>'0000-00-00' and a.`date_stnk`<='$tgl_info')";
							$query = "SELECT * FROM `tbequipment` WHERE (`date_stnk`<>'0000-00-00' and `date_stnk`<>'') ORDER BY date_stnk";
						}elseif ($data=='kir'){
							$query = "SELECT * FROM `tbequipment` WHERE (`date_kir`<>'0000-00-00' and `date_kir`<>'') ORDER BY date_kir";
						}elseif ($data=='asuransi'){
							$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a + 1, $b, $c));
							$query = "SELECT *,MAX(b.date_asuransi) as dtc FROM `tbequipment` a INNER JOIN `tbtasuransia` b 
							on a.toolid=b.toolid WHERE (b.`date_asuransi`<>'0000-00-00' and b.`date_asuransi`<>'') GROUP BY b.toolid";

						}
		
						// echo "132 ".$query." ".$tgl_info."<br/>";						
						$mysql = sql_query($query);
						while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
							$toolid=$r['toolid'];
							if ($data=='stnk'){
								$tglequip=$r['date_stnk'];
								list($c, $a, $b) = explode("-", $tglequip);
								$dtcreated=date('d-M-Y',strtotime($tglequip));
								$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));
								$q= "SELECT COUNT(b.`toolid`) AS ttl  FROM `tbequipment` a INNER JOIN tbtstnka b ON a.toolid=b.toolid WHERE (YEAR(b.date_stnk)='$yrnow') AND (b.toolid='$toolid')";
							}elseif ($data=='kir'){
								$datekirmasuk=0;
								$perpanjangan=0;
								$tglequip=$r['date_kir'];
								//riwayat kir ambil yang paling akhir
								$cek="select * from tbtkira where toolid='".$r['toolid']."' order by date_kir desc";
								$mysqlc = sql_query($cek);
								$rc = sql_fetch_array($mysqlc, MYSQLI_ASSOC);
								$tglequip=$rc['date_kir'];
								$perpanjangan=$rc['no_kir'];
								//echo "157 cek ".$cek." ===>tgl equip ".$tglequip."<br>";
								//cek ke tabel tbtkirnotification untuk valid date
								$cek="select * from tbtkirnotification where '".$tglequip."' between startdate and enddate";								
								$mysqlc = sql_query($cek);
								$rc = sql_fetch_array($mysqlc, MYSQLI_ASSOC);
								$ren_periode=$rc['periode'] * 30; //hitungan hari
								$warning=$rc['warning'];
								$batasanbulan=$warning;
								//echo "166 cek ".$cek." ===>periode ".$ren_periode."<br>";
								//hitung renewal
								list($c, $a, $b) = explode("-", $tglequip);
								$ren_p=$b+$ren_periode;
								$tglexp = date("Y-m-d", mktime(0, 0, 0, $a, $ren_p, $c));
								//echo "170 tgl expired ".$tglexp."<br>";

								//hitung warning brapa hari sebelum hari H		
								// list($c, $a, $b) = explode("-", $tglexp);
								list($c, $a, $b) = explode("-", $tglequip);
								$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a, $b-$warning, $c));
								//echo "175 tgl_info ".$tgl_info."<br>";
								//end-----------------------------
								
								//$tglequip=$r['date_kir'];
								//list($c, $a, $b) = explode("-", $tglequip);
								$dtcreated=date('d-M-Y',strtotime($tglequip));
								$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));

								// if (($tglexp>=$dtnow) && ($tgl_info<=$dtnow)){
								if (($tglequip>=$dtnow) && ($tgl_info<=$dtnow)){
									//echo "masuk<br>";
									$perpanjangan++;
									$datekirmasuk=1;
									$q= "SELECT COUNT(b.`toolid`) AS ttl  FROM `tbtkira` where `toolid`='".$r['toolid']."' and no_kir='".$perpanjangan."'";
								}
								//$q= "SELECT COUNT(b.`toolid`) AS ttl  FROM `tbequipment` a INNER JOIN tbtkira b ON a.toolid=b.toolid WHERE (YEAR(b.date_kir)='$yrnow') AND (b.toolid='$toolid')";
							}elseif ($data=='asuransi'){
								$tglequip=$r['dtc'];
								list($c, $a, $b) = explode("-", $tglequip);
								$dtcreated=date('d-M-Y',strtotime($tglequip));
								$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));
								$q= "SELECT COUNT(b.`toolid`) AS ttl  FROM `tbequipment` a INNER JOIN tbtasuransia b ON a.toolid=b.toolid WHERE (YEAR(b.date_asuransi)='$yrnow') AND (b.toolid='$toolid')";
								$noacc=$r['no_asuransi'];
								$nmacc=$r['nama_asuransi'];
							}
							$tglexp2=date('d-M-Y',strtotime($tglexp));							
							//echo "142 stnka ".$tglstnk." stnkb ".$tglexp." batas ".$tgl_info."<br>";
							
							if (($tglexp>=$dtnow) && ($tglexp<=$tgl_info) || $datekirmasuk==1){
								$status="Belum Diperpanjang";
								$ttl=0;
								$m = sql_query($q);
								$d = sql_fetch_array($m, MYSQLI_ASSOC);
								$ttl=$d['ttl'];
								//echo "168 ".$q." ttl ".$ttl."<br>";
								if($ttl>0){
									$status="Sudah Diperpanjang";
								}

								//cek pemakai tambahan toto 27 juli 21
								$pemakai='';
								$scek="SELECT * FROM `tbtpemakaia` inner join tbempinfa on tbempinfa.empid=tbtpemakaia.empid WHERE `toolid`='".$r['toolid']."' ORDER BY date_pemakai DESC";
								//echo $scek."<br>";
								$sm = sql_query($scek);
								$sd = sql_fetch_array($sm, MYSQLI_ASSOC);
								$pemakai=$sd['firstname']." ".$sd['midname']." ".$sd['lastname'];
								//echo "pemakai ".$pemakai."<br>";
					?>
								<tr>
									<td align="center" class="fieldvalue" width="400"><?php echo $r['toolname']."<br />";?></td>
									<!--<td align="center" class="fieldvalue" width="150"><?php echo $r['platenumber']."<br />";?></td>    -->
									<td align="center" class="fieldvalue" width="150"><?php echo $pemakai."<br />";?></td>    
									<td align="center" class="fieldvalue" width="50"><?php echo $r['bpkb_disimpan']."<br />";?></td>
									<?php if ($data=='asuransi'){ ?>
										<!--<td align="center" class="fieldvalue" width="150"><?php echo $noacc."<br />";?></td>-->
										<td align="center" class="fieldvalue" width="150"><?php echo $nmacc."<br />";?></td>
									<?php } ?>
									<td align="center" class="fieldvalue" width="100"><?php echo $dtcreated."<br />";?></td>
									<td align="center" class="fieldvalue" width="150"><?php echo $tglexp2."<br />";?></td>
									<td align="center" class="fieldvalue" width="150"><?php echo $status."<br />";?></td>
									<td align="center" class="fieldvalue" width="50"><a href="notification.php?menu=ntfequipment.php&toolid=<?php echo $r['toolid'];?>">Action</a></td>
    
								</tr>
					<?php
							}
							
						}
					?>
				</table>				
			</div>
		</td>
	</tr>
	</tbody>
	
 
</table>
<?php
	if($_GET['notife']=="notife"){
?>
<!--<div style="line-height:50px;">
<a href="javascript:window.close()" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>-->
<?php
	}
?>
</body>
</html>
