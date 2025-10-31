<?php
	
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprparamconcalist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019

	
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	
	list($usec, $sec) = explode(" ",microtime());
	$usec = (string)$usec;
	$usec = substr ($usec, 3, 4);
	$idkpix=date("YmdHis").$usec;
	
	$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;	
	$namekpi=(!empty($_POST["namekpi"]))?$_POST["namekpi"]:$namekpi;	
	$value1=array();
	$value2=array();
	$descr=array();

	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
		$page=1;
	}
	if ($_POST["btncancel"]){		
		//emptyCookies();
		
		echo "<script language='javascript'> window.location='".$_SERVER['PHP_SELF']."?menu=tbaprparamconcalist.php';</script>";
		exit;
	}
	
	if($_POST["save"]){
		$idkpi=$_POST["idkpi"];
		$namekpi=$_POST["namekpi"];
		$countquest=$_POST["countquest"];
		$from_years=$_POST["from_years"];
		
		for($i=1;$i<=$countquest;$i++){
			$value1[$i]=$_POST["value1".$i];
			$value2[$i]=$_POST["value2".$i];
			$descr[$i]=$_POST["descr".$i];
			$predikat[$i]=$_POST['predikat'.$i];
			
			if($value1[$i]=="" || $value2[$i]=="" || $predikat[$i]==""){
				echo "<script>alert('Please input column');document.location.href='?menu=tbaprparamconca.php';</script>";
				exit;
			}
		}
		
		if($_POST['idx_update']==""){
			$S="SELECT * FROM `tbaprparamconca`  WHERE `dtyear`='$from_years'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			if($D){
				echo "<script>alert('Year is exist');document.location.href='?menu=tbaprparamconca.php';</script>";
				exit;
			}
		}
		
		$query="DELETE from `tbaprparamconca` WHERE `id`='$idkpi'";
		//echo $query."<br/>";
		sql_query($query);
		//exit;
		for($i=1;$i<=$countquest;$i++){
			$value1[$i]=$_POST["value1".$i];
			$value2[$i]=$_POST["value2".$i];
			$descr[$i]=$_POST["descr".$i];
			$predikat[$i]=$_POST['predikat'.$i];
			
			$query="insert into `tbaprparamconca` (`id`,`nameprm`,`numberquest`,`dtyear`,`updated`,`username`,`low_value`, ";
			$query.="`high_value`,`descr`,`no`, `predikat`) Values ('$idkpi', '$namekpi', '$countquest', '$from_years','$now','$keico_username', ";
			$query.="'".$value1[$i]."', '".$value2[$i]."', '".$descr[$i]."','$i', '".$predikat[$i]."' )";
			
			// echo $query."<br/>";
			sql_query($query);
		}
		//echo "selesai";
		// exit;
		emptyCookies1();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprparamconcalist.php';</script>";
		
	}else{
		//echo "y ".$_POST["from_years"]."<br>";//exit;	

		$from_years=$_POST["from_years"];
		if($from_years==""){
			$from_years=date('Y');
		}
		$idkpi=getMyCookies("idkpiatts");
		if ($idkpi=="") {
			$idkpi=(!empty($idkpi))?$_POST["idkpi"]:$idkpix;	
		}
		$dtyear=getMyCookies("dtyearatts");
		if ($namekpi=="") {
			$namekpi=(empty($namekpi))?getMyCookies("nameprmatts"):$_POST["namekpi"];	
		}
		$i=0;
		
		$query="select * from `tbaprparamconca` WHERE `id`='$idkpi' And `dtyear`='$dtyear' Order by `NO` ASC";
		//echo "masuk ".$query." ".$namekpi."<br/>";//exit;
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$countquest=$r["numberquest"];
			//$namekpi=$r["nameprm"];
			$i++;
			$value1[$i]=$r["low_value"];
			$value2[$i]=$r["high_value"];
			$descr[$i]=$r["descr"];
			$from_years=$r["dtyear"];
			$predikat[$i]=$r["predikat"];
			//echo "isi no: ".$i." ".$value1[$i]." ".$value2[$i]." ".$descr[$i]." ".$countquest."<br/>";
		}
	}
	
	function emptyCookies1(){
		clearMyCookies("idkpi");
		clearMyCookies("namekpi");	
	}
	$countquest=5;
	//$from_years=date('Y');
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Summary Table</title>
<?php echo $grabber; ?>

<script language="javascript" type="text/javascript" src="../js/event_keypress.js">

</script>

</head>

<body onLoad="document.getElementById('countquest').focus();">

<p class="title_top_content">
Appraisal -> Summary Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprparamconca.php" name="frmAprsl">
	<div id="container">
		<table width="730" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
			<tr>
				<td colspan="2" height="30" class="title_in_box1">Summary KPI Table</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td height="27"><strong>ID Table</strong></td>
				<td width="361">
					<strong><input name="idkpi" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="idkpi" style="background:#FFF" value="<?php echo $idkpi;?>" size="32" readonly /></strong>
				</td>
			</tr>
			<tr>
				<td><strong>Name</strong></td>
				<td>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="namekpi" value="<?php echo $namekpi; ?>" size="32" style="background:#FFF"/>
				</td>
			</tr>
				<tr>
					<td height="27" scope="row"><strong>Year</strong></td>
					<td>
						<select class="textbox" name="from_years">
						<?php
							for($i=2015;$i<=date("Y") + 1;$i++){
								if($i==$from_years) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						  ?>
						</select class="textbox">
					</td>
				</tr>
				<tr>
					<td height="27" scope="row" style="padding:0"> <strong>Count Table</strong></td>
					<td width="" bgcolor="#FFFFCC">
						<input name="countquest" type="text" onkeyup='CleanSpecialChar(this.value,this);frmAprsl.submit();' id="countquest"  value="<?php echo $countquest;?>" size="7" maxlength="1" style="text-align:right" onKeyPress="return NumberOnly(event)">
						
						
					</td>
				</tr>		
				
				<?php	if($countquest>0){	?>
							<table width="520" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
								<tr>
									<td width="520" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">Summary KPI Table</span></strong></td>
								</tr>
								<tr>
									<td height="5"></td>
								</tr>
								<tr>
									<td height="27" scope="row" style="padding:0">
										<table width="520" border="1" cellpadding="0" cellspacing="0">
											<tr>
												<td width="50" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
												<td width="50" align="center" valign="top" bgcolor="#FFFFCC"><strong>Low Value</strong></td>
												<td width="50" align="center" valign="top" bgcolor="#FFFFCC"><strong>High Value</strong></td>
												<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Indicator</strong></td>
												<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Predikat</strong></td>
											</tr>
											<?php
												$descr=array(1=>"Kurang Sekali","Kurang","Cukup","Baik","Baik Sekali");
												for ($i=1;$i<=$countquest;$i++){
											?>
												<tr>
													<td width="50" height="20" align="center" valign="top">
														<strong><?php echo $i.".";?></strong>
													</td>
													<td width="50" align="center">
														<strong><input name="value1<?php echo $i;?>" type="text"  id="value1<?php echo $i;?>" style="background:#FFF" value="<?php echo $value1[$i];?>" size="5" maxlength="5"/></strong>
													</td>
													<td width="50" align="center">
														<strong><input name="value2<?php echo $i;?>" type="text"  id="value2<?php echo $i;?>" style="background:#FFF" value="<?php echo $value2[$i];?>"  size="5" maxlength="5"/></strong>
													</td>
													<td width="180">
														<strong><input name="descr<?php echo $i;?>" type="text"  id="descr<?php echo $i;?>" readonly style="background:#FFF" value="<?php echo $descr[$i];?>" size="50"/></strong>
													</td>
													<td width="180">
														<strong><input name="predikat<?php echo $i;?>" type="text"  id="predikat<?php echo $i;?>" style="background:#FFF" value="<?php echo $predikat[$i];?>" size="50"/></strong>
													</td>
												</tr>
										  <?php	}	?>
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
					 if($fnmu=='c'){ 
					?>
						<input name="save" type="submit" class="button_add" value="Save" >
					<?php
					 }
					?>
					<input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel">
					<input type="submit" name="btnclear" id="btnclear" class="button_other" value="Clear" >
					<input type="text" name="idx_update" value="<?php echo $_GET['action'];?>" style="display:none"/>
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
