<?php
	$output = "";

	$query = "select `birthday`, `address1`, `hometown`, `hometelp` from `tbemppersinfa` 
					WHERE `empid` = '$empid'";

	$mysql = sql_query($query);
	$row = sql_fetch_array($mysql, MYSQLI_ASSOC);
	$birthday = $row['birthday']?? '0000-00-00';
	$address = $row['address1']?? '';
	$hometown = $row['hometown']?? '';
	$hometelp = $row['hometelp']?? '';
	// echo "baca";exit;

	//get nama company //Habis masa kontrak //Set alert
	$company = Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
	$company2 = Cek_Access_ListComp("[tbempinfa].[companyid]", $keico_username);

	$division = Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
	$division2 = Cek_Access_ListDiv("[tbempinfa].[divisionid]", $keico_username);

	$dept = Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
	$dept2 = Cek_Access_ListDept("[tbempinfa].[deptid]", $keico_username);

	$title = Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
	$title2 = Cek_Access_ListTitle("[tbempinfa].[titleid]", $keico_username);

	$pos = Cek_Access_ListPos("`tbempinfa`.`positionid`");
	$pos2 = Cek_Access_ListPos("[tbempinfa].[positionid]");

	$i = 0;$x = 0;$alert = 0;$i = 0;

	$now=date("Y-m-d");
	list($c, $a, $b)=explode("-", $now);
	$dtawal=date("Y-m-d", mktime(0, 0, 0, $a, -7 , $c));
	$dtakhir=date("Y-m-d", mktime(0, 0, 0, $a+1, 31 , $c));
	
	$dt1=date("dmy", mktime(0, 0, 0, $a, -7 , $c));
	$dt2=date("dmy", mktime(0, 0, 0, $a+1, 31 , $c));
	
	$s="SELECT count(*) as totexpr FROM `tbempinfa` INNER JOIN `tbempappointltra` ON `tbempinfa`.`empid`=`tbempappointltra`.`empid` WHERE 
	(`tbempinfa`.`empstsid`<>'2,Permanent')  AND (`tbempappointltra`.`datetl` Between '$dtawal' And '$dtakhir')
	 and ($division) and ($dept) and (`tbempinfa`.`resigndate`>='$now' OR `tbempinfa`.`resigndate`='') ORDER BY `tbempappointltra`.`datetl`"; 
	$mysql=sql_query($s);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);//echo "45 =>" . $s . "<br/>";//exit;
	$i=$r['totexpr'];

	if ($i > 0) {
		$announcement = 1;

		$link = "notification.php?menu=ntfempappointltra2.php&contract=contract";

		$output .= "<li>Contract Expired: ".$dt1. " to ".$dt2." Total: <b>$i</b> 
					   <a class='iframe' href='" . $link . "'>View</a></li>";
	}

//ulang tahun
$query = "SELECT count(`tbempinfa`.`empid`) as `ttl` FROM `tbempinfa` INNER JOIN `tbemppersinfa` 
			ON `tbempinfa`.`empid`=`tbemppersinfa`.`empid` WHERE MID(`tbemppersinfa`.`birthday`,6,5) = 
			'" . substr($now, 5, 5) . "' AND (`tbempinfa`.`resigndate`='') AND ";
$query .= "((" . $division . ") AND (" . $dept . ") AND (" . $pos . "))";
$mysql = sql_query($query);
$r = sql_fetch_array($mysql, MYSQLI_ASSOC);//echo "63 ".$query."<br/>";

if ($r['ttl'] > 0) {
	$alert = 1;

	$output .= "<li>The employment birthday: <b>" . $r['ttl'] . "</b> &nbsp;
					 <span class='aview'>
					   <a class='iframe' href='notification.php?menu=ntfempbirtha.php&ut=ulangtahun'>View</a>
					</span>
				   </li>";
}

//Memorandum
$empmemo = getMyCookies("keico_empid");
$now = date("Y-m-d");

if ($empmemo != '') {
	$s = "SELECT * FROM `tbempmemorandum` WHERE (`empid`='$empmemo') AND (`tgl`<='$now' AND `end_date`>='$now') AND (`approved`='c')";
	$q = sql_query($s);
	while ($d = sql_fetch_array($q, MYSQLI_ASSOC)) {
		$link = "notification.php?menu=ntfmemoranduma.php&notife=notife&empid=" . $d['nomemo'] . "";
		$output .= "<li>You Get : <b><a class='iframe' href='" . $link . "'>" . $d['jenismemo'] . "</a></b></li>";
	}

	//Resign of Letter		
	$now = date("Y-m-d");
	$s = "SELECT * FROM `tbempresret` WHERE (`immadiate`='$empmemo') AND (`date`<='$now') AND (`approved`='c')";
	$q = sql_query($s);

	while ($d = sql_fetch_array($q, MYSQLI_ASSOC)) {
		$link = "notification.php?menu=ntfresigna.php&notife=notife&empid=" . $d['noletter'] . "";
		$vEmpid = $d['empid'];
		$S2 = "SELECT firstname,midname,lastname FROM `tbempinfa` WHERE `empid`='$vEmpid'";
		$Q2 = sql_query($S2);
		$D2 = sql_fetch_array($Q2, MYSQLI_ASSOC);
		$VNAME = $D2['firstname'] . " " . $D2['midname'] . " " . $D2['lastname'];
		$output .= "<li>You Get Resign Letter From : <b><a class='iframe' href='" . $link . "'>" . $VNAME . "</a></b></li>";
	}
}

//new employee	
$query = "select count(`tbempinfa`.`empid`) as ttl from `tbempinfa` where `hiredate`>='$now' and 
			`hiredate`<='$now' ";
$mysql = sql_query($query);
$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

if ($r['ttl'] > 0) {
	$alert = 1;

	$link = "notification.php?menu=ntfnewempa.php&notife=notife";

	$output .= "<li>The new employment: <b>" . $r['ttl'] . "</b> 
				 	 <span class='aview'>
					 	<a class='iframe' href='" . $link . "'>View</a>
					 </span>
				  </li>";
}
$smsfrom=($smsfrom)?? '';
//inbox Messages employee
$now = date("Y-m-d");
$query = "select count(`ID`) AS `ttl` from `tbsmsphones` where `ID`='$smsfrom'";
$mysql = sql_query($query);
$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

if ($r['ttl'] > 0) {
	$alert = 1;

	$link = $uri . "?menu=notification.php&menu=ntfmaininbox.php";

	$output .= "<li style='margin-bottom:10px'>
				      You Have Inbox : 
					  
					  <a href=javascript:Popup('" . $link . "')>" . $r['ttl'] . "</a> 
					  
					  <span class='aview'>
					    <a href=javascript:Popup('" . $link . "')>View</a>
					  </span>
				   </li>";
}

//Announcement Applicant;
$date_rc = date("Y-m-d");
$s = "select `empid`,`date_rc` from `tbrctpersinfa` where `date_rc`='$date_rc' and `flags` <> '1'";
$q = sql_query($s);
$d = sql_fetch_array($q, MYSQLI_ASSOC);
$applicant_count = sql_num_rows($q);
$applicant_id = $d['empid']?? '';
if ($d) {
	$announcement = 1;

	$link = "recruitment.php?menu=tbrctlista.php&id_emp=" . $applicant_id;

	$output .= "<li style='margin-bottom:10px'>
					 Applicant Count Today <b>$applicant_count</b>
					 
					 <a class='iframe' href='" . $link . "'>View</a>
				   </li>";
}

/*Notifikasi data not complete */
	$dtnow=date("Y-m-d");
	list($c, $a, $b) = explode("-", $dtnow);
	$dtfrom = date("Y-m-d", mktime(0, 0, 0, $a, $b-14, $c));
	$S = "SELECT count(`rpt_dailytsa_fix`.`empid`) as ttl FROM `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `tbempinfa`.`empid`=`rpt_dailytsa_fix`.`empid` 
	WHERE (`rpt_dailytsa_fix`.`datem` >='$dtfrom') AND (`rpt_dailytsa_fix`.`descr` like '%Data Not Complete%') AND 
	(`rpt_dailytsa_fix`.`leaveid`='') AND (`rpt_dailytsa_fix`.`datem`<>'$dtnow')";
	$S .= " AND ((".$company.") AND (" . $division . ") AND (" . $dept . "))";
	//echo $S."<br/>";
	$Q = sql_query($S);
	$qc = sql_fetch_array($Q, MYSQLI_ASSOC);
	$C = $qc['ttl'];//sql_num_rows($q);
	//$C = sql_num_rows($Q);//echo "172 ".$S."<br/>";
	
	if ($C > 0) {
		$alert = 1;

		$link = "notification.php?menu=ntfattnc.php&dttgl=$dtfrom";//ntfattnc

		$output .= "<li>Attendance Data not complete : <b>" . $C . "</b> 
						 <span class='aview'>
							<a class='iframe' href='" . $link . "'>View</a>
						 </span>
					  </li>";
	} 
//=====================================================


//equipment stnk, kir 14 minggu
$batasanbulan="-1";
$dtnow=date("Y-m-d");
list($c, $a, $b) = explode("-", $dtnow);
$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a, $b+14, $c));
$yrnow=date('Y');

$ttl=0;
//$query = "select * from `tbequipment` a inner join tbequipempneed b on a.toolid=b.toolid where (a.`date_stnk`<>'0000-00-00' and a.`date_stnk`<='$tgl_info')";
$query = "SELECT * FROM `tbequipment` where (`date_stnk`<>'0000-00-00' and `date_stnk`<>'')";
//echo $query."<br>";
$mysql = sql_query($query);
//$r = sql_fetch_array($mysql, MYSQLI_ASSOC)
While ($r = sql_fetch_array($mysql, MYSQLI_ASSOC)){
	if($r){
		$tglstnk=$r['date_stnk'];
		list($c, $a, $b) = explode("-", $tglstnk);
		$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));
		//echo "215 stnka ".$tglstnk." stnkb ".$tglexp."<br>";
		
		if (($tglexp>=$dtnow) && ($tglexp<=$tgl_info)){
			$ttl+=1;
		}
	}
}
if ($ttl > 0) {	
	$alert = 1;

	$link = "notification.php?menu=ntfequipment.php&data=stnk&batasan=$batasanbulan&exp=$tgl_info";
	
	$S_user="SELECT username,grpmenuaccessa FROM `tbsecusernamea` WHERE `username`='".strtolower($keico_username)."'";
	$Q_user=sql_query($S_user);
	$D_user=sql_fetch_array($Q_user,1);
	if((strtolower($keico_username)=="admin") || (strtolower($D_user['grpmenuaccessa'])=="adminpersonalia") || (strtolower($D_user['grpmenuaccessa'])=="ga")){
	$output .= "<li>STNK Expired: <b>" . $ttl . "</b> 
					 <span class='aview'>
						<a class='iframe' href='" . $link . "'>View</a>
					 </span>
				  </li>";
	}
}

//equipment kir baca setinga di tbtkirnotification updae by toto 25 may 21
$batasanbulan="-1";
$dtnow=date("Y-m-d");
/*list($c, $a, $b) = explode("-", $dtnow);
$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a, $b+14, $c));
$yrnow=date('Y');*/

$ttl=0;
/*$query = "SELECT * FROM `tbequipment` where (`date_kir`<>'0000-00-00' and `date_kir`<>'')";
$mysql = sql_query($query);
While ($r = sql_fetch_array($mysql, MYSQLI_ASSOC)){
	if($r){
		$tglkir=$r['date_kir'];
		list($c, $a, $b) = explode("-", $tglkir);
		$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));
		//echo "247 stnka ".$tglkir." stnkb ".$tglexp."<br>";
		
		if (($tglexp>=$dtnow) && ($tglexp<=$tgl_info)){
			$ttl+=1;
		}
	}
}*/

$query = "SELECT * FROM `tbequipment` where (`date_kir`<>'0000-00-00' and `date_kir`<>'') order by `date_kir`";
$mysql = sql_query($query);
While ($r = sql_fetch_array($mysql, MYSQLI_ASSOC)){
	if($r){
		$tglkir=$r['date_kir'];
		//riwayat kir ambil yang paling akhir
		$cek="select * from tbtkira where toolid='".$r['toolid']."' order by date_kir DESC";
		$mysqlc = sql_query($cek);
		$rc = sql_fetch_array($mysqlc, MYSQLI_ASSOC);
		 $tglkir=$rc['date_kir'];	
		if($r['toolid']=="193"){
			// echo "265 ".$cek." ==>tgl KIR".$tglkir."<br>";
		}
		
		//cek ke tabel tbtkirnotification untuk valid date
		$cek="select * from tbtkirnotification where '".$tglkir."' between startdate and enddate";
		//echo "275 ".$cek."<br>";
		$mysqlc = sql_query($cek);
		$rc = sql_fetch_array($mysqlc, MYSQLI_ASSOC);
		$ren_periode=2 * 30; //hitungan hari '$rc['periode']
		$warning=$rc['warning'];
		$batasanbulan=$warning;
		//hitung renewal
		list($c, $a, $b) = explode("-", $tglkir);
		$ren_p=$b+$ren_periode;
		$tgl_exp = date("Y-m-d", mktime(0, 0, 0, $a, $ren_p, $c));
		if($r['toolid']=="193"){
			// echo "tgl expired ".$tgl_exp."------".$tglkir."<br>";
		}
		//hitung warning brapa hari sebelum hari H		
		// list($c, $a, $b) = explode("-", $tgl_exp);
		list($c, $a, $b) = explode("-", $tglkir);
		$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a, $b-$warning, $c));
		if($r['toolid']=="193"){
		// echo "tgl info ".$tgl_info."<br>";
		// echo "247 stnka ".$tglkir." stnkb ".$tglexp."<br>";
		// echo "hitung dulu ".$tgl_exp."<=".$tgl_info."<br>";
		}
		// if (($tgl_exp>=$dtnow) && ($tgl_info<=$dtnow)){
		if (($tglkir>=$dtnow) && ($tgl_info<=$dtnow)){
			/*echo "toolid ".$r['toolid']."<br>";
			echo "264 ".$cek."<br>";
			echo "tgl expired ".$tgl_exp."<br>";
			echo "tgl info ".$tgl_info."<br>";
			echo "masuk hitung<br>";*/
			$ttl+=1;
		}		
	}
}



if ($ttl > 0) {
	$alert = 1;

	$link = "notification.php?menu=ntfequipment.php&data=kir&batasan=$batasanbulan&exp='".$tgl_info."'";

	$output .= "<li>KIR Expired: <b>" . $ttl . "</b> 
				 	 <span class='aview'>
					 	<a class='iframe' href='" . $link . "'>View</a>
					 </span>
				  </li>";
}

//equipment asuransi 1 bulan
$ttl=0;
$dtnow=date("Y-m-d");
list($c, $a, $b) = explode("-", $dtnow);
$tgl_info = date("Y-m-d", mktime(0, 0, 0, $a+1, $b, $c));

$query = "SELECT *,MAX(b.date_asuransi) AS dtc FROM `tbequipment` a INNER JOIN `tbtasuransia` b ON a.toolid=b.toolid WHERE (b.`date_asuransi`<>'0000-00-00' AND b.`date_asuransi`<>'') GROUP BY b.toolid";
$mysql = sql_query($query);
While ($r = sql_fetch_array($mysql, MYSQLI_ASSOC)){
	if($r){
		$tglasuransi=$r['dtc'];
		list($c, $a, $b) = explode("-", $tglasuransi);
		$tglexp=date("Y-m-d", mktime(0, 0, 0, $a, $b, $yrnow));
		
		if (($tglexp>=$dtnow) && ($tglexp<=$tgl_info)){
			$ttl+=1;
		}
	}
}
if ($ttl > 0) {
	$alert = 1;

	$link = "notification.php?menu=ntfequipment.php&data=asuransi&batasan=$batasanbulan&exp='".$tgl_info."'";

	$output .= "<li>Asuransi Expired: <b>" . $ttl . "</b> 
				 	 <span class='aview'>
					 	<a class='iframe' href='" . $link . "'>View</a>
					 </span>
				  </li>";
}


//notif reject leave permit jika yg reject <> yg approved
	$dtnow=date("Y-m-d");
	list($c, $a, $b) = explode("-", $dtnow);
	$dtfrom = date("Y-m-d", mktime(0, 0, 0, $a-2, 1, $c));
	//$s="SELECT * FROM tbaleavea_reject WHERE ((rejected<>acc) || (rejected<>acc2)) AND ((acc='$keico_username') || (acc2='$keico_username'))";
	if (strtolower($keico_username)=="admin"){
		$s="SELECT count(empid) as ttl FROM tbaleavea_reject WHERE (`date_reject` >='$dtfrom' or `tgl_input` >='$dtfrom') ";
	}else{
		$s="SELECT count(empid) as ttl FROM tbaleavea_reject WHERE (rejected='$keico_username' OR username='$keico_username') AND (`date_reject` >='$dtfrom' or `tgl_input` >='$dtfrom') ";
	}
	$q = sql_query($s);//echo "360 ".$s." - ".$c."<br/>";
	$qc = sql_fetch_array($q, MYSQLI_ASSOC);
	$c = $qc['ttl'];//sql_num_rows($q);
	
	if ($c > 0) {
		$alert = 1;

		$link = "notification.php?menu=ntfattlvrjc.php";//ntfattnc

		$output .= "<li>Leave Rejected : <b>" . $c . "</b> 
						 <span class='aview'>
							<a class='iframe' href='" . $link . "'>View</a>
						 </span>
					  </li>";
	} 

if ($output != "") {
	if (getMyCookies("via") == "mobile")
		$wd = "";
	else
		$wd = " style=\"width:350px\"";
?>

	<div class="dragbox" id="item2" <?php echo $wd; ?>>
		<?php
		if (getMyCookies("via") == "mobile") {
		?>
			<div class="notif-ico h2">Alert</div>
			<div>
				<ol style="margin-left: 20px; width: 100%;">
					<?php
					echo $output;
					?>
				</ol>
			</div>
			<div style="clear:both;"></div>
		<?php
		} else {
		?>
			<h2 style="color:#FFF; text-align:center;">Alert</h2>
			<div class="dragbox-content" style="text-align:left;">
				<div style=" min-height:100px;">
					<ol style="margin-left: 20px; width: 100%; list-style-image:url('<?php echo "images/warning.gif"; ?>');">
						<?php
						echo $output;
						?>
					</ol>
				</div>
				<div style="clear:both;"></div>
			</div>
		<?php
		}
		?>
	</div>

<?php
}
