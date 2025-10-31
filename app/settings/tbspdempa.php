<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	

	$valuemenu="tbtlistovertimea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Setting Overtime";
	
	$payotid=$_GET['id'];
	setMyCookies("empid",$_GET['id']);
	
	/*if($arrmenuread[$fndmenu]!="c"){ 
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/
	
	if($_GET['action']=='selectuser' || !empty($payotid) || isset($_GET['id']) ){
		if(isset($_GET['id'])){
			$payotid=$_GET['id'];
		}elseif(getMyCookies("ID")<>""){
			$payotid=getMyCookies("ID");
			$otday=getMyCookies("otday");
		}else{
			if(empty($payotid)){
				$payotid = $_GET['payotid'];
			}
		}
		
		clearMyCookies("ID");
		
		$ok_payotid = $_GET['ok_payotid'];
		$grpday = $_GET['otday'];
	
		if(isset($_GET['id'])){
			$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid'";
		}else{
			$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid' and `otday`='".$grpday."'";
		}
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 	
			$otday=$data['otday'];
			$grpday=$data['otday'];
			$otdate=$data['otdate'];
			$maxot=$data['maxot'];
	
			$x1=$data['x1'];
			$x2=$data['x2'];
			$x3=$data['x3'];
			$x4=$data['x4'];
			$x5=$data['x5'];
	
			$h1=$data['h1'];
			$h2=$data['h2'];
			$h3=$data['h3'];
			$h4=$data['h4'];
			$h5=$data['h5'];
	
			$fixot=$data["fixot"];
			$typeot=$data["typeot"];
			$dailyrate=number_format(floatval(decrypt($data["dailyrate"])), 0, ".", ",");
			$minot=$data["minot"];
			$rateot=$data["rateot"];
			$otcal=$data["otcalculation"];
			$add_amount=number_format(floatval(decrypt($data["add_amount"])), 0, ".", ",");
			$add_minot=$data["add_minot"];
		}
	}

    if ($_POST['clear']) clear();
	
	if ($_POST['save']){
		$empid=$_POST['tempid'];
		$groupid=$_POST['groupid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$temp_groupid=$_POST['temp_groupid'];
		
		
		if($datepicker2<>""){
			if($datepicker2<$datepicker){
				echo "<script type='text/javascript'>alert('Dateto Error!');window.history.go(-1);</script>";
				
				return false;
			}else{
				save();
			}
		}else{
			save();
		}
		echo "<script type='text/javascript'>
		window.parent.location.reload();</script>";
	}
	if ($_POST['delete']) {
		for($i=1;$i<=$_POST['max'];$i++){
			if($_POST['chk'.$i]=="on"){
				$del_empid=$_GET['id'];
				$del_groupid=$_POST['cid'.$i];
				$del_datefr=$_POST['dfr'.$i];
				$del_datetl=$_POST['dtl'.$i];
				
				sql_query("DELETE FROM `tbtsppdemp` WHERE `empid`='$del_empid' AND `groupid`='$del_groupid' AND `datefr`='$del_datefr' AND `datetl`='$del_datetl'");
				sql_query("UPDATE `tbempinfa` SET `groupid`='' WHERE `empid`='$del_empid'");
			}
		}
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		// if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}

	function save() {//
		global $payotid;global $otday;global $otdate;global $maxot;global $x1;global $x2;global $x3;global $x4;global $x5;
		global $h1;global $h2;global $h3;global $h4;global $h5;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $fixot;global $typeot;global $dailyrate;global $minot;global $rateot;global $otcal;global $hal;
		global $add_amount;global $add_minot; global $module; global $menu; global $keico_username;global $empid; global $groupid;
		global $datepicker; global $datepicker2; GLOBAL $temp_groupid;
		
		
		
		
		$BOLEH_SAVE="";
		
		if($groupid<>""){
			
			$S_tl="SELECT * FROM `tbtsppdemp` WHERE `empid`='$empid' ORDER BY `datetl` DESC";
			$Q_tl=sql_query($S_tl);
			$S_count_tl="SELECT COUNT(`empid`) as `ttl` FROM `tbtsppdemp` WHERE `empid`='$empid'";
			// echo $S_count_tl;
			$Q_count_tl=sql_query($S_count_tl);
			$D_count_tl=sql_fetch_array($Q_count_tl,MYSQLI_ASSOC);
			
			
			
			if($D_count_tl['ttl']>0){
				WHILE($D_tl=sql_fetch_array($Q_tl,MYSQLI_ASSOC)){
					if(($datepicker>$D_tl['datefr'] && $datepicker>$D_tl['datetl'] && $datepicker2>$D_tl['datefr'] && $datepicker2>$D_tl['datetl']) || ($datepicker < $D_tl['datefr'] && $datepicker < $D_tl['datetl'] && $datepicker2 < $D_tl['datefr'] && $datepicker2 < $D_tl['datetl'])){
						$BOLEH_SAVE=1; // 
					}
				}
			}else{
				$BOLEH_SAVE=1;
			}
			
			// exit;
			
			
			$shft_temp=$D_tl['groupid'];
			
			// echo "if(".$datepicker.">".$D_tl['datefr'] ."&&". $datepicker2.">".$D_tl['datetl']."){ <br/>";
			// exit;
			
			if($BOLEH_SAVE==1){
				sql_query("DELETE FROM `tbtsppdemp` WHERE `empid`='$empid' AND `groupid`='$groupid' AND `datefr`='$datepicker'");
				
				$S="SELECT * FROM `tbtsppdemp` WHERE `empid`='$empid' AND `datefr`='$datepicker'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				
				if($D){ 
					sql_query("DELETE FROM `tbtsppdemp` WHERE `empid`='$empid' AND `datefr`='$datepicker'");
					$sqlquery="INSERT INTO `tbtsppdemp` (`empid`, `groupid`, `datefr`, `datetl`) VALUES ('$empid', '$groupid', '$datepicker', '$datepicker2')";
					sql_query($sqlquery);
				}else{						
					$sqlquery="INSERT INTO `tbtsppdemp` (`empid`, `groupid`, `datefr`, `datetl`) VALUES ('$empid', '$groupid', '$datepicker', '$datepicker2')";
					$hasil=sql_query($sqlquery);
				}
			}else{
				echo "<script type='text/javascript'>alert('Date In Range ".$shft_temp."');</script>";
			}
		}
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $payotid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $payotid."-".$otday."-".$otdate);
				}
				$msg="Save process success";
				
			}
		}else{
			if(empty($msg)){$msg="Save process fail";}
		}
	} 
	
	function clear(){
		global $payotid;global $otday;global $otdate;global $maxot;global $x1;global $x2;global $x3;global $x4;global $x5;
		global $h1;global $h2;global $h3;global $h4;global $h5;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $fixot;global $typeot;global $dailyrate;global $minot;global $rateot;
	
		$payotid="";$otday="";$otdate="";$maxot="";$x1="";$x2="";$x3="";$x4="";$x5="";$h1="";$h2="";$h3="";$h4="";$h5="";	
		$fixot="";$typeot="";$dailyrate="";$minot="";$rateot="";
	}
?>
<html>
<head>
<title>Card History</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		
		$("#datepicker").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker2").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
	});
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function getProperty(){
		var a=document.getElementById("fixot").checked;
		document.getElementById("typeot").disabled=!a;
		document.getElementById("dailyrate").disabled=!a;
		document.getElementById("minot").disabled=!a;
		document.getElementById("rateot").disabled=!a;
		document.getElementById("add_amount").disabled=!a;
		document.getElementById("add_minot").disabled=!a;
		document.getElementById("otcal").disabled=!a;
	}//
	
	function changeColor(){
		// alert('Tes');
		$("#datepicker2").css("background-color","#fff");//
	}
</script>
</head>

<body onLoad="getProperty();">
	<p class="title_top_content">SPPD History</p>
	<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbspdempa.php&id=<?php echo $_GET['id'];?>" name="frmOTPar">
		<div style="border:1px solid #CCC; width:850px; overflow:auto">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="2" class="title_in_box1">SPPD History Information</td>
				</tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
				<tr>
					<td width="142" height="27"><strong>SPPD Group</strong></td>
					<td width="694">
						<select val-title="groupid" class="select val-required" name="groupid" id="groupid">
						<?php
							$query="SELECT * FROM `tbpaycostsppda` ";
							$mysql=sql_query($query);
							if(sql_num_rows($mysql) > 0):
								echo "<option value=\"\"></option>";
							else:
								echo "<option value=\"\"></option>";
							endif;
							
							while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)):
								if($r['golid']==$_GET['gid']){
									$ya="selected='selected'";
								}else{
									$ya="";
								}
								echo "<option ".$ya." value=\"".$r["golid"]."\">".$r["group"]."</option>";
							endwhile;
						?>
						</select>
						<input type="hidden" name="tempid" value="<?php echo $_GET['id'];?>"/>
						<input type="hidden" name="temp_groupid"/>
					</td>
				</tr>
				<tr>
					<?php
						$S_dtfrom="SELECT * FROM `tbtsppdemp` WHERE `groupid`='".$_GET['gid']."' AND `empid`='".$_GET['id']."' ORDER BY `datefr` DESC";
						$Q_dtfrom=sql_query($S_dtfrom);
						$D_dtfrom=sql_fetch_array($Q_dtfrom,MYSQLI_ASSOC);
						
						if($_GET['datefr']=="0000-00-00" || $_GET['datefr']==""){
							$val_dtfrom=$D_dtfrom['datefr'];
							$val_dtto=$D_dtfrom['datetl'];
						}else{
							$val_dtfrom=$_GET['datefr'];
							$val_dtto=$_GET['datetl'];
						}
						
					?>
					<td height="27"><strong>Date From</strong></td>
					<td>
						<input readonly="readonly" name="datepicker" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker" onKeyPress="return DateValue(event)" value="<?php echo $val_dtfrom;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" size="34"/>
					</td>
				</tr>
				<tr>
					<td height="27"><strong>Date To</strong></td>
					<td>
						<input readonly="readonly"  name="datepicker2" id="datepicker2" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return DateValue(event)" value="<?php  echo $val_dtto;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="changeColor();" size="34"/>
					</td>
				</tr>
				<tr>
					<td height="15" colspan="2">&nbsp;</td>
				</tr>
				<tr>
					<td height="27" colspan="2">
						<table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
							<tr>
								<td bgcolor="#F3F3F3" height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC;padding:3px"><strong></strong></td>
							</tr>
							<tr>
								<td height="5" colspan="2"></td>
							</tr>
							<tr>
								<td height="27" colspan="2" class="asADS" style="padding-left:20px">
									<table width="500" height="84" style='border:1px solid #CCCCCC' cellpadding="0" cellspacing="0">
										<tr bgcolor="#F3F3F3">
											<td width="82" height="26" align="center" style="border-bottom:1px solid #CCCCCC;"><strong>Edit</strong></td>
											<td width="202" align="center" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC; border-bottom:1px solid #CCCCCC;"><strong>Group Name</strong></td>
											<td width="234" align="center" style="border-right:1px solid #CCCCCC; border-bottom:1px solid #CCCCCC;"><strong>Date From</strong></td>
											<td width="234" align="center" style="border-bottom:1px solid #CCCCCC;"><strong>Date To</strong></td>
										</tr>
										<?php
										$S="SELECT * FROM `tbtsppdemp` WHERE `empid`='".$_GET['id']."' ORDER BY `datetl` DESC";
										$Q=sql_query($S);
										$count_date="1900-01-01";
										$emp_id=$_GET['id'];
										
										while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
											$S_spd="SELECT * FROM `tbpaycostsppda` where `golid`='".$D['groupid']."'";
											$Q_spd=sql_query($S_spd);
											$D_spd=sql_fetch_array($Q_spd,MYSQLI_ASSOC);
											
											$i++;
											$dt_tl=$D['datetl'];//
											
										?>
											<tr>
												<td>
													<input type="checkbox" name="chk<?php echo $i;?>" />
													<a href="settings.php?menu=tbspdempa.php&id=<?php echo $_GET['id'];?>&gid=<?php echo $D['groupid'];?>&datefr=<?php echo $D['datefr'];?>&datetl=<?php echo $D['datetl'];?>"><img src="image/edit.gif" width="20px"/></a>
												</td>
												<td><?php echo $D_spd['group'];?>
													<input type="hidden" name="cid<?php echo $i;?>" value="<?php echo $D['groupid'];?>"/>
												</td>
												<td>
													<?php echo $D['datefr'];?><input type="hidden" name="dfr<?php echo $i;?>" value="<?php echo $D['datefr'];?>"/>
												</td>
												<td>
													<?php
													if($D['datetl']=="1900-01-01"){//
														echo "-=-";
													}else{
														echo $D['datetl'];
													}
													?><input type="hidden" name="dtl<?php echo $i;?>" value="<?php echo $D['datetl'];?>"/>
												</td>
											</tr>
										<?php
										}
										?>
										<input type="hidden" name="max" value="<?php echo $i;?>"/>
									</table>
								</td>
							</tr>
							<tr>
								<td height="5" colspan="2"></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
			</table>
		</div>
		<div style="clear:both; height:10px;"></div>
		<div style="border:1px solid #CCC; width:850px; overflow:hidden">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box2"></td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
				<tr>
					<td class="asADS">
						<?php 
							if(strtolower($keico_username)<>"admin"){
								if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";
							}
						?>
						<?php 
							if ($arrmenudel[$fndmenu]!="c")$del="disabled";
						?>
					
						<!--<input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?>>-->
						<?php
						if(strtolower($keico_username)<>"everyone"){
						?>
							<input type="submit" name="save" class="button_add" value="Save">
							<input type="submit" name="delete" class="button_delete" id="delete" value="Delete">
						<?php
						}
						?>
						<input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmOTPar.reset();">
						<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
						<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* Please Click Save Button After Delete !</span>
					</td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
			</table>
		</div>
	</form>
</body>
</html>
