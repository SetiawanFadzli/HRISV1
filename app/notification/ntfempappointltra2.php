
<?php
	include "function_file/function_getsys.php";
	require ("function_file/function_getdate.php");	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$y=substr($now, 0, 4) + 0;
	$m=substr($now, 5, 2) + 0;
	$d=substr($now, 8, 2) + 0;
	
	if ($_GET['action']=='delete'){
		$empid=$_GET['empid'];
		$nocontract=$_GET['nocontract'];
		$date1=$_GET['date1'];
		$date2=$_GET['date2'];
		$date3=$_GET['date3'];
		$now=date('Y-m-d');
		
		$query="UPDATE `tbempappointltra` SET `flags`='1', `datetl`='$now', `updated`='$now', 
				`username`='$keico_username' WHERE `empid`='$empid' AND `nocontract`='$nocontract' 
				AND `datefr`='$date2' AND `datetl`='$date3'";
		$update=sql_query($query);
		
		//update ke tbempinfa	
		/*
		$query="UPDATE `tbempinfa` SET `resigndate`='$now', `empstsid`='3,Not Active', 
				`updated`='$now', `username`='$keico_username', `resign_aktif`='' where `empid`='$empid'";
		*/
		$query="UPDATE `tbempinfa` SET `resigndate`='$now', `empactive`='Not Active', 
				`updated`='$now', `username`='$keico_username', `resign_aktif`='' where `empid`='$empid'";
		$update=sql_query($query);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> Employment Contract</title>
<?php echo $grabber; ?>
<script language="javascript">
function changeBG(IDSelect, IDEvent){
	if(parseInt(IDEvent) == 1){
		document.getElementById(IDSelect).style.background="#F9F9F9";
	}else{
		document.getElementById(IDSelect).style.background="#FFFFFF";
	}
}


function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'addcontract'){linkPage='employee.php?menu=tbempappointltra.php?action=addcontract';
		}else if(varPage == 'viewcontract'){linkPage='employee.php?menu=tbemplogcontract.php?action=selectuser2';}
		else if(varPage == 'downloadcontract'){linkPage='employee.php?menu=frmpenilaian_excel.php?action=selectuser2';}
		window.location=linkPage + "?" + varParam;
}//end function gotolink
	
function deleteRCD(varParam, varPage){
	var linkPage='';
	window.location=linkPage + "?" + varParam;
	// if(confirm("Print contract can't be used yet?!")){
		// window.location='<?php echo $uri; ?>?menu=ntfempappointltra2.php?action=delete&form=' + varPage + "&" + varParam;
	// }
}

	function printLink(varParam, varPage){
			var linkPage='';
			
			if(varPage == 'downloadcontract'){linkPage='employee.php?menu=frmpenilaian_excel.php?action=selectuser2';}
			window.location=linkPage + "?" + varParam;
	}//end function gotolink
	
</script>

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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employment Contracts</div>
<table width="1200"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;">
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
						 <tr bgcolor="#116B8D">
	
	<td class="fieldlisth" width="80" height="25">Seting</td>
    <td class="fieldlisth" width="80" height="25">USER ID</td>
	<td class="fieldlisth" width="80" height="25">NIK</td>
    <td class="fieldlisth" width="167">Full Name</td>
    <td class="fieldlisth" width="80">Contract No.</td>
    <td class="fieldlisth" width="135">Departement</td>
	<td class="fieldlisth" width="105">Category</td>
    <td class="fieldlisth" width="130">Contract Expire</td>
    <td class="fieldlisth" width="105">Status</td>
	<td class="fieldlisth" width="105">Information</td>
	<td class="fieldlisth" width="5">No</td>
  </tr>
  <?php
	$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	
	if($r){
		$nmakses=$r['grpmenuaccessa'];
	}
	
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
	
    $n=0;
	$now=date("Y-m-d");
	list($c, $a, $b)=explode("-", $now);
	//$dtawal=date("Y-m-d", mktime(0, 0, 0, $a, 1 , $c));
	//$dtakhir=date("Y-m-d", mktime(0, 0, 0, $a+1, 31 , $c));
	$dtawal=date("Y-m-d", mktime(0, 0, 0, $a, -7 , $c));
	$dtakhir=date("Y-m-d", mktime(0, 0, 0, $a+1, 31 , $c));
	
	/*$s="SELECT * FROM `tbempinfa` INNER JOIN `tbempappointltra` ON `tbempinfa`.`empid`=`tbempappointltra`.`empid` WHERE 
	`tbempinfa`.`empstsid`<>'2,Permanent'  AND `tbempappointltra`.`flags`<>'1' And `tbempappointltra`.`datetl` Between '$dtawal' And '$dtakhir'
	 and (`tbempinfa`.`resigndate`>='$now' OR `tbempinfa`.`resigndate`='') ORDER BY `tbempappointltra`.`datetl` "; 
	*/
	$s="SELECT * FROM `tbempinfa` INNER JOIN `tbempappointltra` ON `tbempinfa`.`empid`=`tbempappointltra`.`empid` WHERE 
	`tbempinfa`.`empstsid`<>'2,Permanent' AND `tbempappointltra`.`datetl` Between '$dtawal' And '$dtakhir'
	 and (`tbempinfa`.`resigndate`>='$now' OR `tbempinfa`.`resigndate`='') AND ($division) AND ($dept) ORDER BY `tbempappointltra`.`datetl` "; 
	//echo "181 =>" . $s . "<br/>";//exit;
	$mysql=sql_query($s);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){		
		$mysql2="select * from `tbempappointltra` where 
		`empid`='".$r['empid']."' And `datetl` Between '$dtawal' And '$dtakhir' order by `datetl` desc";		
		/*`empid`='".$r['empid']."' And `datetl` Between '$dtawal' And '$dtakhir' AND (`flags`='0' 
											or `flags`='')order by `datetl` desc";*/		
		/*$mysql2="select `empid`, `flags`, `datetl`, `nocontract`, `empstsid` from `tbempappointltra` 
											where `empid`='".$r['empid']."' AND (`flags`='0' 
											or `flags`='') order by `datetl` desc";*/
		//echo "191 ".$mysql2."<br>";
		$aksimysql = sql_query($mysql2);
		$z=sql_fetch_array($aksimysql,MYSQLI_ASSOC);
		if($z){
			//ada peringatan -30 hari sebelum tanggal end
			list($c, $a, $b)=explode("-", $z["datetl"]);
			$dateExp=date("Y-m-d", mktime(0, 0, 0, $a, $b - 30, $c));
			//if ($now >= $dateExp){
				$n++;
				//echo $n." ".$r["empcatid"]."<br/>";
				$name=$r['firstname'];
				if(!empty($r['midname'])){$name.=" ".$r['midname'];}
				if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
				list($deptid, $deptname)=explode(",", $r["deptid"]);
				list($stsid, $stsname)=explode(",", $r["empstsid"]);
				list($catid, $catname)=explode(",", $r["empcatid"]);
				
				if ($now > $z['datetl']){//jika tanggalnya sudah jatuh tempo dan tetep gak diupdate maka status jadi not active
					if ($z['flags'] != '1'){//klo flags =1 maka sudah gak berlaku kontraknya
						//update tbempappointltra
						$query="UPDATE `tbempappointltra` SET flags='1',`updated`='$now', 
						`username`='$keico_username' WHERE `empid`='".$r['empid']."' 
						AND `nocontract`='".$z['nocontract']."'";
						$updatetable=sql_query($query);
						
						//update di tabel tbempinfa
						//$query="UPDATE `tbempinfa` SET `resigndate`='".$now."'
						//$query="UPDATE `tbempinfa` SET `empactive`=='Not Active'
						//		`updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'";
						//$updatetable=sql_query($query);						
					}
				}
  ?>
  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
  	<td class="fieldvalue" align="center" style="padding:0">
		<a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $z['empid'];?>&nocontract=<?php echo $z['nocontract']?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $z['datetl'];?>', 'addcontract')" onMouseOver="this.cursor.style='pointer'">
			<img src="image/add.gif" width="17" height="17" title="Add Contract" style="vertical-align:middle"></a> 
		&nbsp; 
		<a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $z['empid'];?>&nocontract=<?php echo $z['nocontract'];?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $z['datetl'];?>', 'viewcontract')" onMouseOver="this.cursor.style='pointer'">
			<img src="image/view.gif" width="19" height="19" title="View Contract" style="vertical-align:middle"></a>
		&nbsp; 
		<a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $z['empid'];?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $r['datetl'];?>', 'downloadcontract')"  onMouseOver="this.cursor.style='pointer'" > 
			<img src="image/print.gif" width="19" height="19" title="Print Penilaian Karyawan" style="vertical-align:middle"></a>
	</td>
    <td class="fieldvalue" height="28"><?php echo $z['empid'];?></td>
	<td class="fieldvalue" height="28"><?php echo $r['NIK'];?></td>
    <td class="fieldvalue"><?php echo $name."<br />";?></td>
    <td class="fieldvalue" valign="center"><?php echo $z['nocontract']."<br />";?></td>
    <td class="fieldvalue"><?php echo $deptname."<br />";?></td>
	<td class="fieldvalue"><?php echo $catname."<br />";?></td>
    <td class="fieldvalue"> <blink><?php echo date("d F Y", strtotime($z['datetl']))."<br />";?></blink></td>
    <td class="fieldvalue"><?php echo $stsname."<br />";?></td>
	<td class="fieldvalue"><?php echo $z['descr']."<br />";?></td>
	<td class="fieldvalue"><?php echo $n;?></td>
  </tr>
  <?php
  
			//}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
		}//Pencarian data Contract Employee berdasarkan ID Employee
	}
	?><tr>

    <td colspan="8">
        <div class="listbawah2">
            <div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
            <div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
            <div style="clear: both;"></div>
        </div>
    </td>

</tr>
					</table>
					
				</div>	
			</td>
		</tr>
	</tbody>
</table>
 
<?php 
 //Pencarian data Master Employee berdasarkan status karyawan

	function expireDate($count, $maxDay){
		global $d;
		global $m;
		global $y;
		$maxDay=$maxDay+0;
		$d=$maxDay + $d;
		if ($d>$count){
			$d=$d-$count;
			$m++;
			if ($m>12){
				$m=1;
				$y++;
			}
		}
		if (strlen($d)==1){ $to_day="0".$d;}else{$to_day=$d;}
		if (strlen($m)==1){ $to_month="0".$m;}else{$to_month=$m;}
		$to_year=$y;
		$expDate=$to_year."-".$to_month."-".$to_day;
		return $expDate;
	}
?>
</table>

</body>
</html>
