<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbaprcomtbla.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	$hal="KPI Competancy detail";
	
	//if($arrmenuread[$fndmenu]!="c"){ header("location:{$_SERVER['PHP_SELF']}?menu=tbaprcomlist.php"); exit;}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
		$page=1;
	}
	if ($_POST["btncancel"]){		
		//emptyCookies();
		
		echo "<script language='javascript'> window.location='".$_SERVER['PHP_SELF']."?menu=tbaprcomlistb.php';</script>";
		exit;
	}
	
	if($_POST["save"]){
		$levelusr=$_POST["levelusr"];
		$levelnm=$_POST["levelnm"];
		$totweight=$_POST["totweight"];
		$countquest=$_POST["countquest"];
		
		for($i=1;$i<=$countquest;$i++){
			$comp1=$_POST["descr".$i];
			$target1=$_POST["value1".$i];
			$weight1=$_POST["value2".$i];
			$polarity1=$_POST["value3".$i];
			if($i==1){				
				$comp=$comp1;
				$target=$target1;
				$weight=$weight1;
				$polarity=$polarity1;
			}else{
				$comp=$comp.",".$comp1;
				$target=$target.",".$target1;
				$weight=$weight.",".$weight1;
				$polarity=$polarity.",".$polarity1;
			}			
		}
				
		$query="SELECT * FROM `tbaprcomtbla` WHERE `levelusr`='$levelusr'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if ($num>0) {
			$query="DELETE FROM `tbaprcomtbla` WHERE `levelusr`='$levelusr'";
			sql_query($query);
		}

		$query="insert into `tbaprcomtbla` (`levelusr`,`levelnm`,`countcomp`,`totweight`,`competency`,`target`,`weighted`, ";
		$query.="`polarity`,`updated`,`username` ) Values ('$levelusr', '$levelnm', '$countquest', '$totweight','$comp', ";
		$query.="'$target','$weight', '$polarity', '$now','$keico_username' )";
		
		//echo $query."<br/>";exit;
		sql_query($query);

		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcomlistb.php';</script>";
		
	}else{
		
		$levelusr=getMyCookies("levelusr");
		if ($levelusr=="") {
			$levelusr=(!empty($levelusr))?$_POST["levelusr"]:$idkpix;	
		}

		$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;	
		$levelnm=(!empty($_POST["levelnm"]))?$_POST["levelnm"]:$levelnm;	
		$totweight=(!empty($_POST["totweight"]))?$_POST["totweight"]:$totweight;
		for($i=1;$i<=$countquest;$i++){
			$descr[i]==(!empty($_POST["descr".$i]))?$_POST["descr".$i]:$descr[i];
			$value1[i]==(!empty($_POST["value1".$i]))?$_POST["value1".$i]:$value1[i];
			$value2[i]==(!empty($_POST["value2".$i]))?$_POST["value2".$i]:$value2[i];
			$value3[i]==(!empty($_POST["value3".$i]))?$_POST["value3".$i]:$value3[i];
		}
		
		$query="select * from `tbaprcomtbla` WHERE `levelusr`='$levelusr' ";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if ($r) {
			$countquest=$r["countcomp"];
			$levelusr=$r["levelusr"];
			$levelnm=$r["levelnm"];
			$totweight=$r["totweight"];

			$descra=explode(",",$r['competency']);
			$value1a=explode(",",$r['target']);
			$value2a=explode(",",$r['weighted']);
			$value3a=explode(",",$r['polarity']);
			
			for ($i=1;$i<=$countquest;$i++){
				$descr[$i]=$descra[$i-1];
				$value1[$i]=$value1a[$i-1];
				$value2[$i]=$value2a[$i-1];
				$value3[$i]=$value3a[$i-1];				
			}			
		}
	}
	
	function emptyCookies1(){
		clearMyCookies("idkpi");
		clearMyCookies("namekpi");	
	}
	
	//$from_years=date('Y');
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Summary Recapitulation Table</title>
<?php echo $grabber; ?>

<script language="javascript" type="text/javascript" >
	function sumweight(a){
		//alert(a);
	  	var subweight=new Array();
		var row2=0;
	  	var ttl_compc=0;
	  
	  	row2=parseFloat(document.getElementById("row2").value);
		//alert(row2);
	  	for (i=1;i<=row2;i++){
			//alert(i);
			subweight[i]=parseFloat(document.getElementById("value2"+i).value);
			//alert(subweight[i]);
	 	 }
	  
	  	for (i=1;i<=row2;i++){
			ttl_compc=ttl_compc + subweight[i];
	  	}
	  
	  	document.getElementById("totcomp").value=ttl_compc;
	}

	function isNumber(evt) {
			  var theEvent = evt || window.event;
			  var key = theEvent.keyCode || theEvent.which;
			  key = String.fromCharCode(key);
			  if (key.length == 0) return;
			  var regex = /^[0-9.,\b]+$/;
			  if (!regex.test(key)) {
				  theEvent.returnValue = false;
				  if (theEvent.preventDefault) theEvent.preventDefault();
			  }
	}
</script>

</head>

<body onLoad="document.getElementById('countquest').focus();">

<p class="title_top_content">
Appraisal -> Detail Competancy Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprcomtbla.php" name="frmAprsl">
	<div id="container">
		<table width="550" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
			<tr>
				<td colspan="2" height="30" class="title_in_box1">Detail Competancy Table</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td height="30" scope="row" style="padding:0"> <strong>Count Table</strong></td>
				<td width="" bgcolor="#FFFFCC" >
					<input valign="center" name="countquest" type="text" onkeyup='CleanSpecialChar(this.value,this);frmAprsl.submit();' id="countquest" value="<?php echo $countquest;?>" size="7" maxlength="1" style="text-align:right" onKeyPress="return NumberOnly(event)">
					
					<span style="color:#F00">&nbsp;&nbsp;&nbsp;* Max input 1 digit</span>
				</td>
			</tr>		
			<tr>
				<td height="30" scope="row"><strong>Total Weight</strong></td>
				<td valign="center">
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="totweight" value="<?php echo $totweight; ?>" size="7" style="background:#FFF"/>
				</td>
			</tr>
			<tr>
				<td height="30"> <strong> level User</strong> </td>
				<td valign="top" style="padding-bottom:3px"><strong>

					<select name="levelusr" id="levelusr">
					<?php 

					$arrPos=array(1=>"SpvUp","Staff");

					for($j=1;$j<=count($arrPos);$j++){ 
						$pos=$arrPos[$j];
						$ya=(strtolower($pos) == strtolower($levelusr))?"selected":"";
						echo "<option value=\"$pos\" $ya> $pos</option>";
					} 

					?>
					</select>

					</strong>
				</td>
			</tr>
			<tr>
				<td height="30"><strong>Level Name</strong></td>
				<td>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="levelnm" value="<?php echo $levelnm; ?>" size="20" style="background:#FFF"/>
				</td>
			</tr>
				
				<?php	if($countquest>0){	?>
							<table width="550" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
								<tr>
									<td width="550" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">Detail Competency Table</span></strong></td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
								<tr>
									<td height="27" scope="row" style="padding:0">
										<table width="500" border="1" cellpadding="0" cellspacing="0">
											<tr>
												<td width="50" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
												<td width="50" align="center" valign="top" bgcolor="#FFFFCC"><strong>Competency</strong></td>
												<td width="50" align="center" valign="top" bgcolor="#FFFFCC"><strong>Target</strong></td>
												<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Weighted</strong></td>
												<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Polarity</strong></td>
											</tr>
											<?php
												for ($i=1;$i<=$countquest;$i++){
													$value1[$i]=($value1[$i]<>"")?($value1[$i]):"0";
													$value2[$i]=($value2[$i]<>"")?($value2[$i]):"0";
											?>
												<tr>
													<td width="50" height="20" align="center" valign="top">
														<strong><?php echo $i.".";?></strong>
													</td>
													<td width="300">
														<strong><input name="descr<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="descr<?php echo $i;?>" style="background:#FFF " value="<?php echo $descr[$i];?>" size="50"/></strong>
													</td>
													<td width="50" align="center">
														<strong><input name="value1<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="value1<?php echo $i;?>" style="background:#FFF" value="<?php echo $value1[$i];?>" onkeypress="return NumberOnly(event)" size="5" maxlength="5"/></strong>
													</td>
													<td width="50" align="center">
														<strong><input name="value2<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);sumweight(this.value);' id="value2<?php echo $i;?>" style="background:#FFF" value="<?php echo $value2[$i];?>" onkeypress="return NumberOnly(event)" size="5" maxlength="5" /></strong>
													</td>
													<td width="50" align="center">
														<?php /*<strong><input name="value3<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="value3<?php echo $i;?>" style="background:#FFF" value="<?php echo $value3[$i];?>" onkeypress="return NumberOnly(event)" size="5" maxlength="5"/></strong> */ ?>
														<strong>
															<select name="value3<?php echo $i;?>" id="value3<?php echo $i;?>">           
															<?php 

															//$arrPos=array(1=>"Min","Max");
															$arrPos=array(1=>"Max");

															for($j=1;$j<=count($arrPos);$j++){ 
																$pos=$arrPos[$j];
																$ya=(strtolower($pos) == strtolower($value3[$i]))?"selected":"";
																echo "<option value=\"$pos\" $ya> $pos</option>";
															} 

															?>
															</select>

														</strong>
													</td>
										  <?php	
												$comp=($comp<>"")?($comp):"0";
												$comp+=($value2[$i]<>"")?($value2[$i]):"0";
												}	?>
												</tr>
													<td width="50" height="20" align="center" colspan="3"></td>
													<td width="50" align="center">
														<strong><input name="totcomp" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="totcomp" style="background:#FFF" value="<?php echo $comp;?>" onkeypress="return NumberOnly(event)" size="5" maxlength="5"/></strong>
														<input type="hidden" name="row2" id="row2" value="<?php echo $countquest;?>" />
													</td>
													<td width="50" align="center"></td>
												<tr>
													
										</table>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
							</table>
				<?php	}	?>

			<tr>
				<td height="40">&nbsp;</td>
				<td bgcolor="#FFFFFF">
					<?php
					 if(($fnmu=='c') ||(($fnmu==''))){ 
					?>
					<input name="save" type="submit" class="button_add" value="Save" >
					<?php
					 }
					?>
					<input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel">
					<input type="submit" name="btnclear" id="btnclear" class="button_other" value="Clear" >
				</td>
			</tr>
		</table>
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
