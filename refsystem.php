<?php
	include 'common/function/function.php';
	include "function_file/function_pass.php";	
	include "function_file/function_crypt.php";
	include 'function_file/function_cookies.php';	
	require "function_file/function_CekAccess.php";	
		
	$keico_empid=getMyCookies("keico_empid");
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	if (strtolower(getMyCookies("keico_username")) != "everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");					
	}
		
	$company="";
	if (strtolower(getMyCookies("keico_username"))=="admin"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username);	
		if (empty($company)) { $company="`tbtcomppolicya`.`company`='".$company."'"; $company2="[tbtcomppolicya].[company]='".$company."'";}
	}
	
	if (!empty($companyids)){ //untuk otorisasi kalo hanya pilih department itu aja...
		$company=" (`tbempinfa`.`companyid`='$companyids')";
		$company2=" ([tbempinfa].[companyid]='$companyids')";
	}	
	
	$request ="";
	

	
	//baca yang request
	//1. baca yang leave
	
	$sql="SELECT * from `tbempinfa` inner join `tbaleavea` on `tbempinfa`.`empid`=`tbaleavea`.`empid` where 
		( ((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND 
		(`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
		(`tbaleavea`.`approved`='c' AND (`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
		((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND `tbaleavea`.`approved2`='c') )";
	
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
	//echo "45 ".$sql."<br>";
	$Rquery=sql_query($sql);
	$request=sql_num_rows($Rquery);
	//$lv=sql_num_rows($Rquery);
	//echo "49 ".$lv." - ".$request."<br/>";
	//if ($request!=0) SendSMS("Leave", $sql);
	
 	//3. baca overtime
	$sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbaovertimea` on `tbempinfa`.`empid`=`tbaovertimea`.`empid` where 
		(((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND
		(`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
		(`tbaovertimea`.`approved`='c' AND (`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
		((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND `tbaovertimea`.`approved2`='c') )";

     if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    //if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
 	//$ot=sql_num_rows($Rquery);
	//echo "67 ".$ot." - ".$request."<br/>";
	//if (sql_num_rows($Rquery)!=0) SendSMS("Overtime", $sql);

		
	/*	
	//2. baca manual input
    if (strtolower(getMyCookies("keico_username")) == 'admin'){
        $sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid`
            where `tbarawdata`.`nodeid`='0000000' AND (`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` is null)";

        if (!empty($division)){ $sql.=" AND (".$division.")";}
        if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
        if (!empty($title)){ $sql.=" AND (".$title.")"; }
		
       $Rquery=sql_query($sql);
        $request+=sql_num_rows($Rquery);
         if (sql_num_rows($Rquery)!=0) SendSMS("ManualInput", $sql);
    }
	
		
	
	//4. baca outpermit
	$sql="SELECT `tbempinfa`.`empid`,`tbaoutpermita`.`datet` from `tbempinfa` inner join `tbaoutpermita` on `tbempinfa`.`empid`=`tbaoutpermita`.`empid` WHERE 
		(`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` is null)";
		
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }

	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
 
 if (sql_num_rows($Rquery)!=0) SendSMS("OutPermit", $sql);
	
	//5. baca latepermit
	$sql="SELECT * from `tbempinfa` inner join `tbalatepermita` on `tbempinfa`.`empid`=`tbalatepermita`.`empid` where 
		(`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` is null)";
		
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);

	if (sql_num_rows($Rquery)!=0) SendSMS("LatePermit", $sql);
	
	//5. baca reentry
	$sql="SELECT * from `tbempinfa` inner join `tbareentrypera` on `tbempinfa`.`empid`=`tbareentrypera`.`empid` where 
		(`tbareentrypera`.`approved`='' OR `tbareentrypera`.`approved` is null)";
		
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
 	if (sql_num_rows($Rquery)!=0) SendSMS("ReEntry", $sql);

    //6. baca other leave
    $sql="SELECT * from `tbempinfa` inner join `tbaotherleavea` on `tbempinfa`.`empid`=`tbaotherleavea`.`empid` where
		(`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` is null)";
		
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
 
	//7. baca transfer
	$sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbemptransfera` on
		`tbempinfa`.`empid`=`tbemptransfera`.`empid` where `tbemptransfera`.`approved` = '' OR 
		`tbemptransfera`.`approved` is null";

	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$request += sql_num_rows($Rquery);
 	if (sql_num_rows($Rquery) != 0) SendSMS("Transfer", $sql);

    if (strtolower(getMyCookies("keico_username")) == 'admin') {
        //award
        $sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempaward` on
            `tbempinfa`.`empid`=`tbempaward`.`empid` where `tbempaward`.`approved` = '' OR 
			`tbempaward`.`approved` is null";

        if (!empty($division)) $sql .= " AND (" . $division . ")";
        if (!empty($dept)) $sql .= " AND (" . $dept . ")";
        if (!empty($title)) $sql .= " AND (" . $title . ")";

        $Rquery = sql_query($sql);
        $ada = sql_fetch_array($Rquery, MYSQLI_ASSOC);
        $request += sql_num_rows($Rquery);
        if (sql_num_rows($Rquery) != 0) SendSMS("Leave", $sql);
 		
		// memorandum
        $sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempmemorandum` on
            `tbempinfa`.`empid`=`tbempmemorandum`.`empid` where `tbempmemorandum`.`approved` = '' OR 
			`tbempmemorandum`.`approved` is null";

        if (!empty($division)) $sql .= " AND (" . $division . ")";
        if (!empty($dept)) $sql .= " AND (" . $dept . ")";
        if (!empty($title)) $sql .= " AND (" . $title . ")";
		
        $Rquery = sql_query($sql);
        $ada = sql_fetch_array($Rquery, MYSQLI_ASSOC);
        $request+= sql_num_rows($Rquery);
    }

	//training
	$sql = "select * from `tbempinfa` inner join `tbtrarequesta` on `tbempinfa`.`empid`=`tbtrarequesta`.`empid` where
		(((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND
		(`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
		(`tbtrarequesta`.`approved`='c' AND (`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
		((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND `tbtrarequesta`.`approved2`='c'))";

	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$ada = sql_fetch_array($Rquery, MYSQLI_ASSOC);
	$request += sql_num_rows($Rquery);
	if (sql_num_rows($Rquery) != 0) SendSMS("Training", $sql);

	//recruitment
	$sql = "select * from `tbempinfa` inner join `tbrctrequesta` on `tbempinfa`.`empid`=`tbrctrequesta`.`empid`
		  where `tbrctrequesta`.`flags` = '' OR `tbrctrequesta`.`flags` is NULL";

	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$ada = sql_fetch_array($Rquery, MYSQLI_ASSOC);
	$request += sql_num_rows($Rquery);
	if (sql_num_rows($Rquery) != 0) SendSMS("Recruitment", $sql);

	//karena suka ada data yang kosong maka cek deh, klo ada hapus
	$query5 = "delete from `tbsmsoutbox` where `TextDecoded`=''";
	$Rquery = sql_query($query5);
	
	
	if($request<>0){
		$bg_color_active_records="#ffffff";
	}else{
		$bg_color_active_records="#116B8D";	
	}
	
	*/
	
	//Jika ada proses
	$s="Select * from `tbinfomanuala` WHERE id=1";
	//echo "224 ".$s."<br/>";
	$mys = sql_query($s);
	$request2=sql_num_rows($mys);
	$r = sql_fetch_array($mys, MYSQLI_ASSOC);
	if ($r){
		$adax=1;
		$usrx=$r['username'];
		$dtstartx=$r['dtstart'];
		//echo "232 "."<br/>";
	}
	
	
	
?>
<div style="float: left; width: 1px; line-height: 28px; color: #fff;"></div>
<div style="float: left; width:95%">
	<marquee  behavior="scroll" loop="-1" direction="left" scrolldelay="30" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()">
		<div id='request'>
			<a class="iframe"  href="javascript:Popup('notification.php?menu=ntfmain.php&data=request')" >
				<?php 	if (strtolower(getMyCookies("keico_username"))!="guest"){ 
							if ($request<>0) { ?> 
								<font style="font-size:16px"><b><?php echo $request;?> Active Request</font> </b>
				<?php 		}
						} ?>
			</a>
			<?php	if ($request2<>0) { ?> 
						<font style="font-size:16px"><b>  << Daily Processing is ongoing by <?php echo $usrx; ?> on <?php echo $dtstartx; ?> >> </font> </b>
			<?php 	}	?>
		</div>
	</marquee>
</div>
<div style="float: right; width: 1px; line-height: 28px; color: #fff;">:.</div>
<div style="clear: both;"></div>	

						
						
	
