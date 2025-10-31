<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php	
	$mytext="setting/setip.dat";
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	
	
	if($_GET["ajax"] == 1 && $_GET["ping"] == 1){
		$obPing="";
		
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			$loop=intval($_GET["loop"]);
			if($loop < 1) $loop=1;
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					list($no, $ipaddress)=@explode(",", $lines[$i]);
					for($j=1; $j <= $loop; $j++){
						pingAddress($ipaddress, $j);
					}
				}
			}
		}		
		
		if($obPing == ""){
			$obPing = "No data IP for pinging!!";	
		}
		
		echo $obPing;
		
		exit;	
	}

	include "function_file/function_getsys.php";
	getSystem();
	
	
	$valuemenu="tbtusermanagementa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$menu="Table Management User";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";
		exit();
	}
	
	if (file_exists("um/finish.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umfinish.php");
		exit;
	}
	
	if (file_exists("setting/um.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umwait.php");
		exit;
	}	
	
	if (file_exists($mytext)){
		$lines=array();
		$myrows=array();
			
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					$myrows[$i]=@explode(",", $lines[$i]);
					$myrows[$i][7]=$myrows[$i][5];
					$myrows[$i][5]="Offline";
				}
			}
				
			$max=count($lines);
		}		
	}
	
	if($max <= 5) $max=5;
	$countlines=intval(count($lines));
	
	$mytext="status/status.dat";
	
	if (file_exists($mytext)){
		$lines=array();
			
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					for ($j=0; $j <= count($myrows); $j++){
						$fnd=@strstr($lines[$i], $myrows[$j][0].",".$myrows[$j][1]);
						if(!empty($fnd)){
							$thisstatus=@explode(",", str_replace($myrows[$j][0].",".$myrows[$j][1].",", "", $lines[$i]));
							$thisyyyy=substr($thisstatus[1], 0, 4);
							$thismm=substr($thisstatus[1], 5, 2);
							$thisdd=substr($thisstatus[1], 8, 2);
							$thishh=substr($thisstatus[1], 11, 2);
							$thisii=substr($thisstatus[1], 14, 2);
							$thisss=substr($thisstatus[1], 17, 2);
							$thisdtmcn=date("Y-m-d H:i:s", mktime($thishh, $thisii + 3, $thisss, $thismm, $thisdd, $thisyyyy));
							$myrows[$j][5]=$thisstatus[0];
							$myrows[$j][6]=$thisstatus[1];								
							
							
							break;
						}
					}
				}
			}
		}		
	}	
	
	for($i=0; $i < $max; $i++){
		if ($myrows[$i][3] == 1)
			$myrows[$i][3] = "New";
		else if ($myrows[$i][3] == 2)
			$myrows[$i][3] = "All";
		else
			$myrows[$i][3] = "";
	}
	
	$tfind=$_POST["tfind"];
	
	if($_POST["go"]){
		for($i=1; $i <= $_POST["max"]; $i++){			
			$chk[$i]=($_POST["chk".$i]=="on")?"checked":"";
		}
		
		for($i=1; $i <= $_POST["countno"]; $i++){			
			$chk2[$i]=($_POST["chkemp".$i]=="on")?"checked":"";
		}
	}
	
	if($_POST["send"] || $_POST["receive"] || $_POST["delete"] || $_POST["delete2"] || $_POST["reguser"] || $_POST['receivesingleuser']){
		for($i=1; $i <= $_POST["max"]; $i++){			
			$chk[$i]=($_POST["chk".$i]=="on")?"checked":"";
		}
		
		for($i=1; $i <= $_POST["countno"]; $i++){			
			$chk2[$i]=($_POST["chkemp".$i]=="on")?"checked":"";
		}
	}
	
	if(!is_dir("um")){
		@mkdir("um", 0700);
	}
	
	$thisData="";
	
	$mytext="setting/um.dat";
	
	if($_POST["send"] || $_POST["receive"] || $_POST["delete"] || $_POST["delete2"] || $_POST["reguser"] || $_POST['receivesingleuser']){
		if($_POST["send"]){
			$action="senduser";
		}else if($_POST["receive"]){
			$action="receiveall";
		}else if($_POST["delete"]){
			$action="deleteuser";
		}else if($_POST["delete2"]){
			$action="deleteall";
		}else if($_POST["reguser"]){
			$action="reguser";
		}else if($_POST['receivesingleuser']){
			$action="receive";
		}

		if ($_POST["receive"] || $_POST["reguser"]){
			for($i=1; $i <= $_POST["max"]; $i++){	
				if ($_POST["chk".$i]=="on"){
					$ctrl=$_POST["ctrl".$i];
					
					if(!empty($thisData)) $thisData.="\n";
					
					
					if($_POST['receive_level']==""){
						$receive_level=",all";
					}else{
						$receive_level=",".$_POST['receive_level'];						
					}
				
					if ($_POST["receive"]){	
						$thisData="receiveall,".$_POST["no".$i].",".$_POST["ip".$i].$receive_level.",".$ctrl;
						$thisData.=",".$_POST['port'.$i];
					}
					
					if ($_POST["reguser"]){
						$user_ip=$_POST["ip".$i];
						$thisData.="reguser,".$_POST["no".$i].",".$_POST["ip".$i].$receive_level.",".$ctrl;
					}
				}
			}
		}elseif($_POST["receivesingleuser"]){
			if(isset($_GET['getMcn'])){
				$_POST['max']=1;
			}
			for($i=1; $i <= $_POST["max"]; $i++){
				if(isset($_GET['getMcn'])){
					$_POST["chk".$i]="on";
					$_POST['port'.$i]="5005";
				}
				if ($_POST["chk".$i]=="on"){
					$ctrl=$_POST["ctrl".$i];
					
					if(!empty($thisData)) $thisData.="\n";
					
					if(isset($_GET['getMcn'])){
						$_POST["no".$i]=$_GET['getMcn'];
						$_POST["ip".$i]=$_POST['ip'];
						$receive_level=",".$_POST['receive_level'.$i];		
					}else{
						if($_POST['receive_level']==""){
							$receive_level=",all";
						}else{
							$receive_level=",".$_POST['receive_level'];						
						}
					}
					
					for($j=1; $j <= $_POST["countno"]; $j++){						
						if($_POST["chkemp".$j]=="on"){
							if(!empty($thisData)) $thisData.="\n";
							$thisData.="receive,".$_POST["no".$i].",".$_POST["ip".$i].",".$_POST["userid".$j].",".$_POST['port'.$i];
							
							if(isset($_GET['getMcn'])){
								// $SGet_div_def="SELECT * FROM `tbtdivisiona` where `divisionname`='OPERATION'";
								$SGet_div_def="SELECT * FROM `tbtdivisiona` ";
								$QGet_div_def=sql_query($SGet_div_def);
								$DGet_div_def=sql_fetch_array($QGet_div_def,MYSQLI_ASSOC);
								$div_default=$DGet_div_def['divisionid'].",".$DGet_div_def['divisionname'];
								
								// $SGet_dep_def="SELECT * FROM `tbtdepta` where `deptname`='OPERATION'";
								$SGet_dep_def="SELECT * FROM `tbtdepta` ";
								$QGet_dep_def=sql_query($SGet_dep_def);
								$DGet_dep_def=sql_fetch_array($QGet_dep_def,MYSQLI_ASSOC);
								$dep_default=$DGet_dep_def['deptid'].",".$DGet_dep_def['deptname'];
								
								// $SGet_pos_def="SELECT * FROM `tbtpositiona` where `descr`='Staff'";
								$SGet_pos_def="SELECT * FROM `tbtpositiona` ";
								$QGet_pos_def=sql_query($SGet_pos_def);
								$DGet_pos_def=sql_fetch_array($QGet_pos_def,MYSQLI_ASSOC);
								$pos_default=$DGet_pos_def['positionid'].",".$DGet_pos_def['descr'];
								
								// $SGet_tit_def="SELECT * FROM `tbttitlea` where `titlename`='Staff'";
								$SGet_tit_def="SELECT * FROM `tbttitlea`";
								$QGet_tit_def=sql_query($SGet_tit_def);
								$DGet_tit_def=sql_fetch_array($QGet_tit_def,MYSQLI_ASSOC);
								$tit_default=$DGet_tit_def['titleid'].",".$DGet_tit_def['titlename'];
								
								$S="SELECT * FROM `tbempinfa` WHERE `userid`='".$_POST["userid".$j]."'";
								$Q=sql_query($S);
								$D=sql_fetch_array($Q,MYSQLI_ASSOC);
								
								if($D){
										
								}else{
									if(strlen($_POST["userid".$j])=="8"){
										$nempid=substr($_POST["userid".$j],0,4)."0".substr($_POST["userid".$j],4,4);
									}
									sql_query("INSERT INTO `tbempinfa` (`empid`, `companyid`, `divisionid`, `deptid`, `empstsid`, `userid`, `firstname`, `midname`, `lastname`, `positionid`, `hiredate`, `resigndate`, `empcatid`, `ovrautoid`, `shiftid`, `readertype`) VALUES ('".$_POST["userid".$j]."', '$companyid', '$div_default', '$dep_default', '1,Contract', '".$_POST["userid".$j]."', '-', '','', '$pos_default', '".date("Y-m-d")."', '2030-12-12', '1,Monthly', '1,No', 'Staff', '3')");
								
									$S_trf="SELECT * FROM `tbemptransfera` where `empid`='$empid' and `approved`='C'";
									$Q_trf=sql_query($S_trf);
									$C_trf=sql_num_rows($Q_trf);
									$noletter=date("YmdHis").$empid.$j;
									
									if( $C_trf<=1){
										sql_query("DELETE FROM `tbemptransfera` WHERE `empid`='$empid'");
										sql_query("INSERT INTO `tbemptransfera` (`empid`, `notransfer`, `date_active`, `type_transfer`, `new_companyid`, `new_positionid`, `new_divisionid`, `new_deptid`, `new_spv`, `new_place`, `new_level`, `reason`, `updated`, `username`, `approved`, `date_acc`, `acc_name`, `new_grade`) VALUES ('$empid', '$noletter', '".date("Y-m-d")."', 'NEW', '$companyid', '$pos_default', '$div_default', '$dep_default', '-', 'Jakarta', '$tit_default', 'User Management', '".date("Y-m-d")."', '$keico_username', 'C', '".date('Y-m-d')."', '$keico_username', 'A')");
									}
								}
								
							}
						}
					}
				}
			}
		}else{
			if ($_POST["delete2"]){
				if(!empty($thisData)) $thisData.="\n";
				
				$status="";
				
				for($i=1; $i <= $_POST["max"]; $i++){	
					if ($_POST["chk".$i]=="on"){
						$ctrl=$_POST["ctrl".$i];
						$thisData.=$action.",".$_POST["no".$i].",".$_POST["ip".$i];
						$thisData.=",".$ctrl.",".$_POST['port'.$i];
					}
				}
			} else {
				for($j=1; $j <= $_POST["countno"]; $j++){	
					$query="select `empstsid` from `tbempinfa` where `empid` = '".trim($_POST["empid".$j])."'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					$status=$r["empstsid"] == "3,Not Active"? "false": "true";
					
					$query="select * from `tbtsys_accessa` where `userid` = '".trim($_POST["userid".$j])."'";
					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					$type = $_POST['stat'];
					
					$accessid=($r || !empty($r["accessbyid"]))?$r["accessbyid"]:"no";
					
					$tz1=($r || !empty($r["timezone1"]))?$r["timezone1"]:"0";
					
					$tz2=($r || !empty($r["timezone2"]))?$r["timezone2"]:"0";
					
					if($_POST["chkemp".$j]=="on"){
						if(isset($_GET['getMcn'])){
							$_POST['max']=1;
						}
						
						for($i=1; $i <= $_POST["max"]; $i++){
							if(isset($_GET['getMcn'])){
								$_POST["chk".$i]="on";
								$_POST['port'.$i]="5005";
								$_POST["no".$i]=$_GET['getMcn'];
								$_POST["ip".$i]=$_POST['ip'];
								$type=$_POST['receive_level'.$i];	
							}
							if ($_POST["chk".$i]=="on"){
								$ctrl=$_POST["ctrl".$i];
								
								if ($_POST["chk".$i]=="on"){
									
									if ($_POST["delete"]){
										if(!empty($thisData)) $thisData.="\n";
										$thisData.=$action.",".$_POST["no".$i].",".$_POST["ip".$i].",";	
										$thisData.=trim($_POST["userid".$j]).",".trim($_POST["cardid".$j]).",$type,$accessid,";		
										$thisData.=$tz1.",".$tz2.",".$status.",".$ctrl.",".$_POST["port".$i];		
									} else {
										if(strtolower($action)=="senduser"){
										
											$query="select * from `tbtsys_accessa` where `userid` = '".trim($_POST["userid".$j])."'";
										
											$mysql=sql_query($query);
											$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
										

											$accessid=($r || !empty($r["accessbyid"]))?$r["accessbyid"]:"no";

											$tz1=(!empty($r["timezone1"]))?$r["timezone1"]:"0";

											$tz2=(!empty($r["timezone2"]))?$r["timezone2"]:"0";										
										
											if($_POST['chkfp']=="on" && $_POST['chkcd']=="on"){
												$sta = "cd+fp";
											}elseif($_POST['chkcd']=="on"){
												$sta = "cd";
											}elseif($_POST['chkfp']=="on"){
												$sta = "fp";
											}
											$type=$_POST['receive_level'];
											
											if(!empty($thisData)) $thisData.="\n";
											$thisData.=$action.",".$_POST["no".$i].",".$_POST["ip".$i].",";	
											$thisData.=trim($_POST["userid".$j]).",".trim($_POST["cardid".$j]).",";		
											$thisData.=trim($_POST["fullname".$j]).",$type,$accessid,".$tz1.",".$tz2.",";
											
											$thisData.=$status.",".$ctrl.",".$sta;
											$thisData.=",".$_POST['port'.$i];//
										}else{
											if(!empty($thisData)) $thisData.="\n";
											$thisData.=$action.",".$_POST["no".$i].",".$_POST["ip".$i].",";	
											$thisData.=trim($_POST["userid".$j]).",".trim($_POST["cardid".$j]).",";		
											$thisData.=trim($_POST["fullname".$j]).",$type,$accessid,".$tz1.",".$tz2.",";
											$thisData.=$status.",".$ctrl;
										}
									}
								}
							}
							
						}
					}
				}
			}
		}
		
		if(!empty($thisData)){
			if(file_exists($mytext)){
				@unlink($mytext);
				echo "<script language='javascript'>alert('Management processes that are running will be terminated\\nand will start a new process..');</script>";
			}
			$fh = fopen($mytext, 'w');
			fwrite($fh, $thisData);
			fclose($fh);
			
			echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=umwait.php&mcnip=".$user_ip."';</script>";
		}else{
			echo "<script language='javascript'>alert('No data selected..');</script>";
		}
	}

	if ($_GET["action"] == "change"){	
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$grpreport=$_POST['grpreport'];
		$empsts=$_POST['empsts'];
	}	
	
	function pingAddress($ip, $index=1) {
		global $obPing;
		
		$pingresult = exec("ping -n 1 " . $ip, $outcome, $status);
		
		list($rep, $status)=explode(":", $outcome[2]);
		
		if((strtolower($status) == "destination host unreachable.") || ($status == "")){			
			if($status == "") $status=$rep; else $status = $status;			
		}else{
			$status = $status;
		}
		
		if($obPing != "") $obPing .= "\n";
		
		$obPing.=$index . ". Reply from {$ip}: " . $status;
	}
	
	if($_POST['chkcd']=="" or $_POST['chkfp']==""){
		$chkcd = "checked";
		$chkfp = "checked";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> User Management</title>
<?php echo $grabber; ?>
<script language="javascript">
	function check1(){
		N=parseInt(document.getElementById("max").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = true;
		}
	}
	
	function uncheck1(){
		N=parseInt(document.getElementById("max").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = false;
		}
	}
	
	function selectall(){
		N=parseInt(document.getElementById("countno").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chkemp"+i).checked = true;
		}
	}
	
	function unselectall(){
		N=parseInt(document.getElementById("countno").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chkemp"+i).checked = false;
		}
	}
	
	
	function OpenWindow() {		
			window.open('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=reguserlist.php');		
	}

</script>
<style type="text/css">
	body{
		font-family:Tahoma, Geneva, sans-serif;
		font-size:11px;
	}
	
	td{
		padding:0;
		font-family:Tahoma, Geneva, sans-serif;
		font-size:10px;
	}
	
	td input, td select{
		font-family:Verdana, Geneva, sans-serif;
		font-size:9px;
	}
	
	input, select{
		font-family:Tahoma, Arial, "Trebuchet MS";
		font-size:11px;
	}
	
	.title{
		font-family:Georgia, "Times New Roman", Times, serif;
		font-size:11px;
		font-weight:bold;
		color:#930;
		text-decoration:underline;
		line-height:25px;
	}
</style>
</head>
<body id="content">
	<p class="title_top_content">User Management</p>
	<form name="frmATTS" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtusermanagementa.php&action=change" method="post">
		<div style='float:left;'>
			<table width="450" cellspacing="0" cellpadding="0" border="0">
				<tbody>
					<tr>
						<td>
							<div id="listluar">
								<table width="450" border="0" cellpadding="1" cellspacing="0">
									<tbody>
										<tr>
											<td>
												<div class="listheader">
													
												</div>
											</td>
										</tr>
									</tbody>
								</table>
								<table width="450" border="0" cellpadding="1" cellspacing="0">
									<tbody>
										<tr bgcolor="#F2F9FF">
											<td class="fieldlisth" width="5"><strong>Set</strong></td>
											<td class="fieldlisth" width="75"><strong>No. Machine</strong></td>
											<td class="fieldlisth" width="105"><strong>Controller</strong></td>
											<td class="fieldlisth" width="105"><strong>Machine Name</strong>
											<td class="fieldlisth" width="100"><strong>IP</strong></td></td>
											<td class="fieldlisth" width="55"><strong>Type</strong></td></td>
										</tr>
										<?php
										for ($i=1; $i <= $max; $i++){
											if (trim(strtolower($myrows[$i-1][5])) == "offline"){
												$background="background:#FFE8EB"; 
											}else if (trim(strtolower($myrows[$i-1][5])) == "online"){
												$background="background:#E8ECFF"; 
											}else{
												$background="background:#FFFFFF";
											}
											
											$tp=$myrows[$i-1][7] == "i-Tech2"? "i-Tech (Color)": $myrows[$i-1][7];
										?>
											<tr style="<?php echo $background;?>">
												<td class="fieldvalue" align="center">
													<input type="hidden" name="port<?php echo $i;?>" id="port<?php echo $i;?>" value="<?php echo $myrows[$i-1][2];?>"/>
													<input type="checkbox" name="chk<?php echo $i;?>" id="chk<?php echo $i;?>" <?php echo $chk[$i]; if($i > $countlines) echo " style='visibility:hidden;'"; ?>>
												</td>
												<td class="fieldvalue" align="center">
													<input name="no<?php echo $i;?>" type="hidden" id="no<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][0];?>" readonly /><?php echo $myrows[$i-1][0];?>&nbsp;
												</td>
												<td class="fieldvalue" align="center">
													<input name="ctrl<?php echo $i;?>" type="hidden" id="ctrl<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][7];?>" readonly /><?php echo $tp;?>&nbsp;
												</td>
												<td class="fieldvalue" align="center">
													<input name="name<?php echo $i;?>" type="hidden" id="name<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly /><?php echo $myrows[$i-1][4];?>&nbsp;
												</td>
												<td class="fieldvalue" align="center">
													<input name="ip<?php echo $i;?>" type="hidden" id="ip<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][1];?>" readonly /><?php echo $myrows[$i-1][1];?>&nbsp;
												</td>
												<td class="fieldvalue" align="center">
													<input name="tp<?php echo $i;?>" type="hidden" id="tp<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly /><?php echo $myrows[$i-1][3];?>&nbsp;
												</td>
											</tr>
										<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</td>
					</tr>
				</tbody>
				<tr>
					<td>
						<input name="max" id="max" type="hidden" value="<?php echo $max;?>">
						<div style="height:40px;line-height:40px">
							<table cellpadding="0" cellspacing="0">
								<tr>
									<td rowspan="2" style="padding:5px;">
										<input name="check" type="button" value="    Check All    " onClick="check1();">  
										<input name="uncheck" type="button" value="  UnCheck All  " onClick="uncheck1();">
									</td>
									<td align="center" style="border-top:solid 1px #ccc; border-left:solid 1px #ccc; border-right:solid 1px #ccc;">
										<strong>Privilege if send</strong>
									</td>
								</tr>
								<tr>
									<td style="border-left:solid 1px #ccc; border-right:solid 1px #ccc; border-bottom:solid 1px #ccc; border-top:solid 1px #ccc;">
										<input type="radio" name="receive_level" value="Master" id="radio1">&nbsp;&nbsp;<label for="radio1"><strong>Master</strong></label>
										<input type="radio" name="receive_level" value="User" id="radio2" checked="checked">&nbsp;&nbsp;<label for="radio1"><strong>User</strong></label>
									</td>
								</tr>
							</table>
						</div>
					</td>
				</tr>
				<tr>
					<td>
						<p><strong>Management Console :</strong></p>
						<div style="height:40px; vertical-align:top;">
							<input name="reguser" type="submit" class="button_other" value="User List" style="margin:3px;">
							<input name="send" type="submit" class="button_add" value="Send" style="margin:3px;">  
							<input name="receive" type="submit" class="button_other" value="Receive All" style="margin:3px;">
							<input name="receivesingleuser" type="submit" class="button_other" value="Receive Single User" style="margin:3px;">
							<input name="delete" type="submit" class="button_delete" value="Delete" style="margin:3px;">
							<input name="delete2" type="submit" class="button_other" value="Delete All" style="margin:3px;">
						</div>
					</td>
				</tr>
				<tr>
					<td style="padding-top:35px;">
						<table width="40%" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td height="30" colspan="4" style="background: #e0e0e0; border: 1px solid #CCCCCC; padding: 0 5px; color: #FF0000;">Filter</td>
								<td rowspan="7" style="width:300px">
									<fieldset style = "width:200px;color:#000;font-weight:bold; display:none;">
										<legend> For Send User
											
										</legend>
										<table style = "color:#000;font-weight:bold;margin-top:10px;" border="0" width="300" height="50">
											<tr style = "height:10px;">
												<td>Send</td>
												<td>:</td>
												<td style = "width:30px;">&nbsp;&nbsp;<input type = "checkbox" name = "chkcd" <?php echo $chkcd;?>></td>
												<td>Card</td>
												<td style = "width:30px;">&nbsp;&nbsp;<input type = "checkbox" name = "chkfp" <?php echo $chkfp;?>></td>
												<td>Finger</td>

											</tr>
											<tr height="10">
												<td colspan = "5"></td>
											</tr>
											<tr>
												<td height="20">Status</td>
												<td>:</td>
												<td colspan="4">&nbsp;&nbsp;
													<select name = "stat">
														<option value = "user">User</option>
														<option value = "Master">Master</option>
													</select>
												</td>
											</tr>
										</table>
									</fieldset>
								</td>
							</tr>
							<tr>
							  <td height="5" colspan="2"></td>
							</tr>
							<tr>
								<td width="103" height="25"><strong>Company</strong></td>
								<td width="327">
									<select name="companyid" id="companyid" onChange="frmATTS.submit();">
										<option value="" >*</option>
										<?php
										$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
										$companyid_ex=explode(",",$companyid);
										
										$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$companyid_ex[0]'";
										$Rquery=sql_query($sqlquery);
										while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
											$companys=$data['companyid'].','.$data['companyname'];
											$companys_name=$data['companyname'];
											$ya=($companys == $companyid)?"selected":"";
											echo "<option value='$companys' $ya> $companys_name</option>";
										} 
											
										$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$companyid_ex[0]' order by `branchfr`, `branchfrid` asc";
										$Rquery=sql_query($sqlquery);
										while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
											$companys=$data['companyid'].','.$data['companyname'];
											$companys_name=$data['companyname'];
											$fnd=@array_search($company, $arrORG["company"]);
											if (!empty($fnd)){
												$ya=(strtolower($companys)== strtolower($companyid))?"selected":"";
												echo "<option value=\"$companys\" $ya> $companys_name</option>";
											}
										} 	
										?>
									</select>
								</td>
							</tr>
							<tr>
								<td height="25"><strong>Division</strong></td>
								<td>
									<select name="divisionid" id="divisionid" onChange="frmATTS.submit();">
										<option value="" >*</option>
										<?php 
											$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid' order by `divisionname` ASC";			  
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
												$divs=$data['divisionid'].','.$data['divisionname'];
												$divs_name=$data['divisionname'];
												$ya=($divs == $divisionid)?"selected":"";
												echo "<option value='$divs' $ya> $divs_name</option>";
											} 
										?>
									</select>
								</td>
							</tr>
							<tr>
								<td height="25"><strong>Department</strong></td>
								<td>
									<select name="deptid" id="deptid" onChange="frmATTS.submit();">
										<option value="" >*</option>
										<?php 
											$sqlquery="SELECT * FROM `tbtdepta` order by `deptid` ASC";	
											
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
												$depts=$data['deptid'].','.$data['deptname'];
												$depts_name=$data['deptname'];
												$ya=($depts == $deptid)?"selected":"";
												echo "<option value='$depts' $ya> $depts_name</option>";
											} 
										?>
								  </select>
								</td>
							</tr>
							<tr>
								<td height="25"><strong>Employee Status</strong></td>
								<td>
									<select name="empsts" id="empsts" onChange="frmATTS.submit();">
										<option value="" >*</option>
										<option value="1,Contract" <?php if($empsts=="1,Contract"){echo "selected='selected'";}?>>Contract</option>
										<option value="2,Permanent" <?php if($empsts=="2,Permanent"){echo "selected='selected'";}?>>Permanent</option>
										<option value="3,Not Active" <?php if($empsts=="3,Not Active"){echo "selected='selected'";}?>>Not Active</option>
									</select>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
								<td></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
		<div style="float:left; margin-left:10px;">
			<table width="200px">
				<tr>
					<td>
						<table width="350" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td>
									<table width="200px" cellspacing="0" cellpadding="0" border="0">
										<tbody>
											<tr>
												<td>
													<div id="listluar">
														<table width="600px" border="0" cellpadding="1" cellspacing="0">
															<tbody>
																<tr>
																	<td>
																		<div class="listheader">
																			<table width="100%" border="0" cellpadding="0" cellspacing="0">
																			  <tr>
																				  <td width="5" align="center">
																					  <div style="text-align: right;">
																						  <span style="color: white"><strong>Find</strong></span>
																						  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
																						  <input name="tfind" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $tfind;?>"> <input name="go" type="submit" class="go" value="GO">
																					  </div>
																				  </td>
																			  </tr>
																			</table>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<div style="max-height:340px; overflow:auto">
															<table width="550px" border="0" cellpadding="0" cellspacing="0">
																<thead>
																	<tr>
																	  <td class="fieldlisth" >Set</td>
																	  <td class="fieldlisth">Employee ID</td>
																	  <td class="fieldlisth">User ID</td>
																	  <td class="fieldlisth">Name</td>
																	  <td class="fieldlisth">Card ID</td>
																	  <td class="fieldlisth">Division</td>
																	  <td class="fieldlisth">Department</td>
																	  <td class="fieldlisth">Status</td>
																	</tr>
																</thead>
																<tbody style="overflow: auto; max-height: 250px; height: 250px;">
																	<?php
																		$i=0; 
																		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//
																		$query="SELECT *, `firstname` , `midname`,  `lastname` FROM `tbempinfa` 
																			  WHERE (`empid` like '%$tfind%' OR CONCAT(`firstname`, ' ', `midname`, 
																			  ' ', `lastname`) like '%$tfind%' or `deptid` LIKE '%$tfind%' OR `titleid` 
																			  LIKE '%$tfind%' OR `userid` LIKE '%$tfind%') AND (`companyid`='$companyids')";
																	  
																		if ($companyid<>"")	$query.=" AND `companyid`='$companyid'";
																		list($divid,$divname)=explode(",",$divisionid);
																		if($divname==""){
																			$divname=$divid;
																		}
																		if ($divisionid<>"") $query.=" AND `divisionid` LIKE '%$divname%'";
																		
																		list($depid,$depname)=explode(",",$deptid);
																		if($depname==""){
																			$depname=$depid;
																		}
																		if ($deptid<>"") $query.=" AND `deptid` LIKE '%$depname%'";
																	  
																		if(isset($_POST['empsts']) || $_POST['empsts']<>""){
																			if($empsts<>""){ $query.=" AND `empstsid` = '$empsts'";}
																		}else{
																			$query.=" AND `empstsid` <> '3,Not Active'";
																		}
													
																		$query.=" AND (`userid`<>'' AND `userid`<>'0')";
											  
																		$query.=" ORDER BY `firstname` ASC, `midname` ASC, `lastname` ASC";
																	
																		
																		$mysql=sql_query($query);
																		
																		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
																			$s="SELECT * FROM `tbtsys_accessa` WHERE `userid`='$r[userid]'";
																			$q=sql_query($s);
																			$d=sql_fetch_array($q,MYSQLI_ASSOC);
									  
																			if($d['userid'] != ""){
																				$ket = "";
																				$bgcolor="#FFFFFF";
																			}else{
																				$ket = "nodata";
																				$bgcolor="#FFCCCC";
																			}
						  
																			$i++;	
													  
																			$fullname=trim(trim($r['firstname'] . ' ' . $r['midname']) . ' ' . $r['lastname']);
																	?>
																			<tr bgcolor="<?php echo $bgcolor;?>">
																				<td class="fieldlist" align="center">
																					<div style="text-align:center">
																						<input style="background-color:<?php echo $bgcolor;?>" type="checkbox" name="chkemp<?php echo $i;?>" id="chkemp<?php echo $i;?>" <?php echo $chk2[$i];?>>
																						<input name="chkDT<?php echo $i;?>" type="hidden" id="chkDT<?php echo $i;?>" readonly value= "<?php echo $ket;?>"/>
																					</div>
																				</td>
																				<td class="fieldvalue">
																					<input name="empid<?php echo $i;?>" type="hidden" id="empid<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['empid'];?>" readonly /><?php echo $r['empid'];?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="userid<?php echo $i;?>" type="hidden" id="userid<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['userid'];?>" readonly /><?php echo $r['userid'];?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="fullname<?php echo $i;?>" type="hidden" id="fullname<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $fullname;?>" readonly /><?php echo $fullname;?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="cardid<?php echo $i;?>" type="hidden" id="card<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['cardid'];?>" readonly /><?php echo $r['cardid'];?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="divisionid<?php echo $i;?>" type="hidden" id="divisionid<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['divisionid'];?>" readonly />
																					<?php 
																					$divisionid_ex=explode(",",$r['divisionid']);
																					if($divisionid_ex[1]==""){
																						echo $divisionid_ex[0];
																					}else{
																						echo $divisionid_ex[1];
																					}
																					?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="deptid<?php echo $i;?>" type="hidden" id="deptid<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['deptid'];?>" readonly />
																					<?php 
																					$deptid_ex=explode(",",$r['deptid']);
																					if($deptid_ex[1]==""){
																						echo $deptid_ex[0];
																					}else{
																						echo $deptid_ex[1];
																					}
																					?>&nbsp;
																				</td>
																				<td class="fieldvalue">
																					<input name="empsts<?php echo $i;?>" type="hidden" id="empsts<?php echo $i;?>" style="width:100%; background-color:<?php echo $bgcolor;?>" value="<?php echo $r['empstsid'];?>" readonly />
																					<?php 
																					$empsts_ex=explode(",",$r['empstsid']);
																				   if($empsts_ex[1]==""){
																					echo $empsts_ex[0];
																				   }else{
																					echo $empsts_ex[1];
																				   }
																					?>&nbsp;
																				</td>
																			</tr>
																	<?php
																		}
																	?>
																</tbody>
															</table>
														</div>
														<span style="color:#F00;padding-left:10px; line-height:25px;">* Background Color Red is doesnt have finger Template</span>
														<input name="countno" id="countno" type="hidden" value="<?php echo $i;?>">
														<div style="height:40px;line-height:40px; padding:5px;">
															<input name="check2" type="button" value="    Check All    " onClick="selectall();">  
															<input name="uncheck2" type="button" value="  UnCheck All  " onClick="unselectall();">
														</div>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
		<div style="clear:both;"></div>
		<hr width="1070" color="#666666" align="left" />
		<hr width="1070" color="#CCCCCC" align="left" />
	</table>
</div>
  
</form>

<script>
	$(document).ready(function(e) {     	   
		$("#mark").css("height", $(document).innerHeight());
		
		$("#ping").click(function(){
			$("#mark").fadeIn(1500);
			$(".valMark").fadeIn(1500);
			
			var loop=$("#loopping").val();
			
			$.ajax({
				url: "settings.php?menu=tbtusermanagementa.php&ajax=1&ping=1&loop=" + loop,
				type: "GET",
				success: function(data){			
					$("#mark").fadeOut(1500);
					$(".valMark").fadeOut(1500);
					
					alert(data);	
				}
			});
		});
    });
</script>
<div id="mark"></div>
<div class="valMark"><span class="t1">Process Ping</span><br /><span class="t2">Please Wait!!</span></div>
<style>
	#mark{
		display: none; background: #cccccc; opacity: 0.5; height: 100%; top: 0; left: 0; position: absolute; 
		width: 100%; cursor: progress;
	}
	.valMark{
		display: none; height: 75px; background: #fff; width: 200px; position: absolute; top: 50px; left: 40%; 
		text-align:center; padding-top: 10px; cursor: progress; border: 2px solid #933;
	}
	.t1{font-size: 12px; font-weight: bold; color: #000; line-height: 30px;}
	.t2{font-size: 16px; font-weight: bold; color: #000; line-height: 30px;}
</style>
</body>
</html>
