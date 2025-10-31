<?php
	error_reporting(0);
	set_time_limit(0);

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";		
	getSystem();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	setMyCookies("token_sesi_ovt", "true");
	
	$datepicker = @$_GET['tgl'];
	$empid=$_GET['id'];
	//echo "22 ".$datepicker." - ".$empid."<br/>";
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis").$empid;	
	
	$BROWS=1;
	$ACCESS=0;
	$edit='0';
	$app1='';
	$app2='';
	$sisnoletter='';
	$username=$keico_username;	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");	
			
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
		
	if($_POST["save"] || $_POST["delete"]){	
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$typeot="S";//default		
		$hour_ina=$_POST['hour_ina']; //early
		$hour_outa=$_POST['hour_outa'];		
		$otoutside=($_POST['otoutside']=="on")?"c":"u";			
		$hour_in=$_POST['hour_in']; //after
		$hour_out=$_POST['hour_out'];		
		$cutbreak=$_POST['cutbreak'];
		$cutbreake=$_POST['cutbreake'];
		$descr=$_POST['descr'];
		$sisnoletter=$_POST['sisnoletter'];
		$edit=$_POST['crud'];
		$cutoff=$_POST['cutoff'];
		$usethistime="c";
		
		if($_POST["save"]){
			save();
		}
		if($_POST["delete"]){
			delete();
		}		
	}
			
	$query="select * from `tbaovertimea` WHERE `empid`='$empid' AND `startdate`='$datepicker'";
	//echo "71 =>".$query."<br/>";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	
	if($r){
		$empid=$r['empid'];	
		$datepicker=$r['startdate'];
		$typeot=$r['typeot'];
		
		$hour_ina=$r['hour_in_early'];
		$hour_outa=$r['hour_out_early'];
		
		$hour_in=$r['hour_in'];
		$hour_in=($hour_in=="")?"00:00":$hour_in;
		$hour_out=$r['hour_out'];
		$hour_out=($hour_out=="")?"00:00":$hour_out;
		$cutbreak=$r['cutbreak'];
		$cutbreake=$r['cutbreake'];
		$otoutside=$r['otoutside'];
		$descr=$r['descr'];
		$usethistime=$r['usethistime'];	
		$usercreated=$r['username'];
		$status_overtime=$r['approved'];
		$sisnoletter=$r['noletter'];
		$app1=$r['approved'];
		$app2=$r['approved2'];
		$cutoff=$r['idx_data_cut'];
		//echo "103 ".$hour_ina." out ".$hour_outa." cut ".$cutbreak;
	}
					
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $hour_ina;global $hour_outa;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $otoutside;
		global $sisnoletter; global $edit;global $cutbreake; global $cutoff;
		
		$S_cutoff="SELECT * FROM `tbpayprocessaperiode` WHERE `idx_data`='$cutoff'";
		$Q_cutoff=sql_query($S_cutoff);
		$D_cutoff=sql_fetch_array($Q_cutoff,1);
		$cutstart=$D_cutoff['datefr'];
		$cutend=$D_cutoff['datetl'];

		$S_ovt="SELECT * FROM `tbaovertimea` WHERE `empid`='$empid' AND `startdate`='$datepicker'";	
		//echo "132 ".$S_ovt."<br/>";		
		$Q_ovt=sql_query($S_ovt);
		$D_ovt=sql_fetch_array($Q_ovt,1);		
		if($D_ovt){
			$query="UPDATE `tbaovertimea` SET `empid`='$empid', `startdate`='$datepicker', `typeot`='$typeot', 
					`hour_in`='$hour_in', `hour_out`='$hour_out', `descr`='$descr', `usethistime`='$usethistime', 
					`updated`='$now', `username`='$keico_username',`hour_in_early`='$hour_ina',
					`hour_out_early`='$hour_outa',`otoutside`='$otoutside', `tgl_input`='$now',
					`cutbreake`='$cutbreake', `cutbreak`='$cutbreak'{$UPD}, `idx_data_cut`='$cutoff', 
					`cutstart`='$cutstart', `cutend`='$cutend', `fproc`='1' 
					WHERE `empid`='$empid' and `startdate`='$datepicker'";

		}else{
			$query="INSERT INTO `tbaovertimea` (`noletter`, `empid`, `startdate`, `typeot`, `hour_in`, 
					`hour_out`, `descr`, `usethistime`, `updated`, `username`, `tgl_input`{$INS1}, 
					`cutbreak`,`hour_in_early`,`hour_out_early`,`otoutside`, `approved`, `date_acc`, `acc`, 
					`approved2`, `date_acc2`, `acc2`,`cutbreake`, `idx_data_cut`, `cutstart`, `cutend`, `fproc`) 
					VALUES ('$noletter', '$empid', '$datepicker', '$typeot', '$hour_in', '$hour_out', 
					'$descr', '$usethistime', '$now', '$keico_username', '$now'{$INS2}, '$cutbreak',
					'$hour_ina', '$hour_outa','$otoutside', 'c', '$now', 'Administrator', 'c', '$now', 
					'Administrator','$cutbreake', '$cutoff', '$cutstart', '$cutend','1')";	
		}
		
		$dta=$datepicker;
		//echo "148 ".$query."<br/>";//exit;
		$hasil=sql_query($query);
		
		$S_INFA="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q_INFA=sql_query($S_INFA);
		$D_INFA=sql_fetch_array($Q_INFA,1);

		if ($hasil){
			include "proses_daily_att.php";
			$datepicker=$dta;
			$sukses.=$empid.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
			if(empty($msg)){
				if($aktif==0){
					$hal="Request Overtime Permit";
					Log_User("Add", $hal, $empid." | ".$datepicker);
				}else{
					$hal="Update Request Overtime Permit";
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
								
				 //echo "<script language='javascript'>alert('Save process success..');</script>";
				 //echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{ 
			$gagal.=$empid.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
			if(empty($msg)){
				$msg="Save process fail..";
				//echo "<script language='javascript'>alert('Save process fail..');</script>";
				//echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}//endif
		$Tes='Save Process:\n Success: \n '.$sukses.'\n\n Fail: \n '.$gagal;
		echo "<script>alert(\"" . $Tes . "\"); </script>";
	
	}	
			
	function delete() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $hour_ina;global $hour_outa;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $otoutside;
		global $sisnoletter; global $edit;global $cutbreake; global $cutoff;
		
		$S_cutoff="SELECT * FROM `tbpayprocessaperiode` WHERE `idx_data`='$cutoff'";
		$Q_cutoff=sql_query($S_cutoff);
		$D_cutoff=sql_fetch_array($Q_cutoff,1);
		$cutstart=$D_cutoff['datefr'];
		$cutend=$D_cutoff['datetl'];

		$S_ovt="SELECT * FROM `tbaovertimea` WHERE `empid`='$empid' AND `startdate`='$datepicker'";	
		//echo "207 ".$S_ovt."<br/>";		
		$Q_ovt=sql_query($S_ovt);
		$D_ovt=sql_fetch_array($Q_ovt,1);		
		if($D_ovt){
			$query="DELETE FROM `tbaovertimea` WHERE `empid`='$empid' and `startdate`='$datepicker'";
		}
		
		$dta=$datepicker;
		//echo "215 ".$query."<br/>";//exit;
		$hasil=sql_query($query);
		
		$S_INFA="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q_INFA=sql_query($S_INFA);
		$D_INFA=sql_fetch_array($Q_INFA,1);

		if ($hasil){
			$sukses.=$empid.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
			//histori smentara masukin ke tbahistoryleavea
			$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$datepicker')";	
			//echo "175 ".$query."<br/>";exit;
			sql_query($query);			
			include "proses_daily_att.php";
			$datepicker=$dta;
			if(empty($msg)){
				if($aktif==0){
					$hal="Request Overtime Permit";
					Log_User("Add", $hal, $empid." | ".$datepicker);
				}else{
					$hal="Update Request Overtime Permit";
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				 //echo "<script language='javascript'>alert('Delete process success..');</script>";
				 //echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{ 
			$gagal.=$empid.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
			if(empty($msg)){
				$msg="Delete process fail..";
				//echo "<script language='javascript'>alert('Delete process fail..');</script>";
				//echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}//endif
		$Tes='Delete Process:\n Success: \n '.$sukses.'\n\n Fail: \n '.$gagal;
		echo "<script>alert(\"" . $Tes . "\"); </script>";
	
	}	

	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
		
?>
<html>
<head>
<title>Attendance -> Overtime Letter</title>

<?php echo $grabber; ?>
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>

<script language="javascript">
	$(function() {
		$(".select2").select2();
		$('#hour_in').timepicker();
		$('#hour_out').timepicker();
		$('#hour_ina').timepicker();
		$('#hour_outa').timepicker();	
		var a;
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$('#usethistime').click(function(){
			if($('#usethistime').prop("checked")){
				useThisTime(1);
			}else{
				useThisTime(0);
			}
		});
		
		
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		
	});
	
	function cekDate(varID){		
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		var houra=0;
		var hourb=0;
		var hour1=document.getElementById("hour_in").value;
		var hour2= document.getElementById("hour_out").value;
		
		var hour3=document.getElementById("hour_ina").value;
		var hour4= document.getElementById("hour_outa").value;
		
		if (hour1!="00:00" && hour2!="00:00"){
			houra=1;
			
			// if (hour2<hour1){
				// alert("Hour Out < Hour IN "+ hour2+"<"+hour1);
				// return false;
			// }
		}
		
		if (hour3!="00:00" && hour4!="00:00"){
			hourb=1;
			if (hour4<hour3){
				alert("Hour Out < Hour IN");
				return false;
			}
		}
		
		
		if (houra==0 && hourb==0){
			alert("Please insert Hour_in and Hour_out"); 
			return false;
		}
		
		
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		// document.getElementById("srcEMP").style.visibility="visible";	
		document.getElementById("srcEMP").setAttribute("style","display:block");
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function tanyasave(){
		var id=document.getElementById("empidselect[]").value.replace(" ","");
		
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}else{				
				return false;
			}
		}else{
			alert('Required is empty..');	
			return false;
		}
	}
	
function cekValue(){
	var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
	var hour1=document.getElementById("hour_in").value;
	var hour2= document.getElementById("hour_out").value;
	var hour3=document.getElementById("hour_ina").value;
	var hour4= document.getElementById("hour_outa").value;
	HH1="";MM1="";HH2="";MM2="";HH3="";MM3="";HH4="";MM4="";
	
	if(hour1.replace(" ","") == "") hour1="00:00";
	if(hour2.replace(" ","") == "") hour2="00:00";
	if(hour3.replace(" ","") == "") hour3="00:00";
	if(hour4.replace(" ","") == "") hour4="00:00";
	
	var search1=hour1.search(":");
	var search2=hour2.search(":");
	var search3=hour3.search(":");
	var search4=hour4.search(":");
	
	if(search1 != -1){
		var times1=hour1.split(":");
		HH1=times1[0];
		MM1=times1[1];
		
		if(HH1.length==0) HH1="";
		if(HH1.length==1) HH1="0"+HH1;
		if(MM1.length==0) MM1="00";
		if(MM1.length==1) MM1="0"+MM1;
		
		if(parseFloat(HH1) > 23) HH1="23";
		if(parseFloat(HH1) < 1) HH1="00";
		if(parseFloat(MM1) > 59) MM1="59";
		if(parseFloat(MM1) < 1) MM1="00";
	}else{
		HH1="00";
		if(parseFloat(hour1) > 59){MM1="59";}
		else if(parseFloat(hour1) < 1) {MM1="00";}
		else{MM1=parseFloat(hour1);}
		
		var minute1=parseFloat(MM1)+'';
		if(minute1.length == 1) MM1="0"+parseInt(MM1);
	}
	
	if(search2 != -1){
		var times2=hour2.split(":");
		HH2=times2[0];
		MM2=times2[1];
		
		if(HH2.length==0) HH2="00";
		if(HH2.length==1) HH2="0"+HH2;
		if(MM2.length==0) MM2="00";
		if(MM2.length==1) MM2="0"+MM2;
		
		if(parseInt(HH2) > 23) HH2="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM2) > 59) MM2="59";
		if(parseInt(MM2) < 1) MM2="00";
	}else{
		HH2="00";
		if(parseFloat(hour2) > 59){MM2="59";}
		else if(parseFloat(hour2) < 1) {MM2="00";}
		else{MM2=parseFloat(hour2);}
		
		var minute2=parseFloat(MM2) + '';
		if(minute2.length == 1) MM2="0" + parseInt(MM2);
	}
	
	if(search3 != -1){
		var times3=hour3.split(":");
		HH3=times3[0];
		MM3=times3[1];
		
		if(HH3.length==0) HH3="00";
		if(HH3.length==1) HH3="0"+HH3;
		if(MM3.length==0) MM3="00";
		if(MM3.length==1) MM3="0"+MM3;
		
		if(parseFloat(HH3) > 23) HH3="23";
		if(parseFloat(HH3) < 1) HH3="00";
		if(parseFloat(MM3) > 59) MM3="59";
		if(parseFloat(MM3) < 1) MM3="00";
	}else{
		HH3="00";
		if(parseFloat(hour3) > 59){MM3="59";}
		else if(parseFloat(hour3) < 1) {MM3="00";}
		else{MM1=parseFloat(hour3);}
		
		var minute3=parseFloat(MM3)+'';
		if(minute3.length == 1) MM3="0"+parseInt(MM3);eee
	}aasasfdasdfdas
	
	if(search4 != -1){
		var times4=hour4.split(":");
		HH4=times4[0];
		MM4=times4[1];
		
		if(HH4.length==0) HH4="00";
		if(HH4.length==1) HH4="0"+HH4;
		if(MM4.length==0) MM4="00";
		if(MM4.length==1) MM4="0"+MM4;
		
		if(parseInt(HH4) > 23) HH4="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM4) > 59) MM4="59";
		if(parseInt(MM4) < 1) MM4="00";
	}else{
		HH4="00";
		if(parseFloat(hour4) > 59){MM4="59";}
		else if(parseFloat(hour4) < 1) {MM4="00";}
		else{MM2=parseFloat(hour4);}
		
		var minute4=parseFloat(MM4) + '';
		if(minute4.length == 1) MM4="0" + parseInt(MM4);
	}
	
	document.getElementById("hour_in").value=HH1+":"+MM1;
	document.getElementById("hour_out").value=HH2+":"+MM2;
	
	document.getElementById("hour_ina").value=HH3+":"+MM3;
	document.getElementById("hour_outa").value=HH4+":"+MM4;
}

function useThisTime(a){
		if(a==1){
			$('#rowHour').show();
			
		}else{
			$('#rowHour').hide();
		}	
	}
</script>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
	<p class="title_top_content">Overtime Letter</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=att_ot.php" name="frmTAS" id="frmTAS">
		<div id="container" style="float:left;">
			<div style="border:1px solid #CCC; width:950px; overflow:auto;">
				<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="950" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Overtime Information</td>
					<tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>  
					<tr>
					</tr>
					<tr>
						<td width="136" height="25"><strong>Employee ID</strong></td>
						<td width="200">
							<input name="empid" id="empid" type="text" value="<?php echo $empid; ?>" size="15" readonly/>			
						</td>
						<td height="25"><strong>Full Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
						</td>
					</tr>
					<tr>
						<td width="136" height="25"><strong>Date</strong></td>
						<td>
							<?php
								$query="SELECT `approved` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql, MYSQLI_ASSOC);		
								if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){	
							?>
									<input type="text" onChange="frmTAS.submit();"  name="datepicker"  value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
							<?php		
								} else {
							?>
									<input type="text" onChange="frmTAS.submit();"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							<?php
								}
							?>
						</td>
					</tr>  
					<tr >
						<td height="25"><strong>Early Overtime From</strong></td>
						<td>
							<?php
								if($hour_ina==""){
									$hour_ina="00:00";			
								}		
								if($hour_outa==""){
									$hour_outa="00:00";
								}
							?>
						   <input  name="hour_ina" type="text"  id="hour_ina" value="<?php echo $hour_ina; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
							&nbsp;&nbsp;&nbsp;TO &nbsp;&nbsp;&nbsp;
							<input name="hour_outa" type="text"  id="hour_outa" value="<?php echo $hour_outa; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
							&nbsp;&nbsp;&nbsp;"HH:MM"

							<label style="display:none">
							  <input type="checkbox" name="otoutside" id="otoutside"  <?php echo ($otoutside=='c' ? 'checked' : '');?>>	
							  Overtime outside working hours 
							</label>
						</td>
						<td height="25"><strong>Cut Break Early</strong></td>
						<td>		
							<select name="cutbreake" id="cutbreake" class="form-control" style="width: 15%;">
								<?php
									$codebreak=array(1 => "0", "30","60","90","120");
									$namebreak=array(1 => "No", "30 Minute","60 Minute","90 Minute","120 Minute");
									for($i=1; $i <= count($codebreak); $i++){
										$ya=(strtolower($cutbreake)==strtolower($codebreak[$i]))?"selected":"";
										$arrStatus_name=$arrStatus_e[1];
										echo "<option value=\"".$codebreak[$i]."\" $ya> ".$namebreak[$i]."</option>";
									}
								?>
							</select>
						</td>
					</tr>
					<tr >
						<td height="25"><strong>After Overtime From</strong></td>
						<td>
							<?php
								if($hour_in==""){
									$hour_in="00:00";
								}
							?>
								<input  name="hour_in" type="text"  id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
								&nbsp;&nbsp;&nbsp;TO &nbsp;&nbsp;&nbsp;
								<input name="hour_out" type="text"  id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
								&nbsp;&nbsp;&nbsp; "HH:MM"	
						</td>
						<td height="25"><strong>Cut Break After</strong></td>
						<td>		
							<select name="cutbreak" id="cutbreak" class="form-control" style="width: 15%;">
								<?php
									$codebreak=array(1 => "0", "30","60","90","120");
									$namebreak=array(1 => "No", "30 Minute","60 Minute","90 Minute","120 Minute");				
									for($i=1; $i <= count($codebreak); $i++){
										$ya=(strtolower($cutbreak)==strtolower($codebreak[$i]))?"selected":"";
										$arrStatus_name=$arrStatus_e[1];
										echo "<option value=\"".$codebreak[$i]."\" $ya> ".$namebreak[$i]."</option>";
									}
								?>
							</select>
						</td>
	
					</tr> 
					<tr>
						<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						<td>
							<textarea name="descr" style="width: 250px; height: 75px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
						<td height="27" scope="row"><strong>Cut OFF For Payroll</strong></td>
						<td>
							<?php /*echo $cutoff;*/
								list($a, $b, $c)=explode("-", $datepicker);
								$dateExp1=date("Y-m-d", mktime(0, 0, 0, $b-1, $c , $a));
								//echo "c ".$c."<br>";
								if(($c==30 || $c==31) &&($b==1)){
									$c=28;
									$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));							
								}else {
									$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));
								}

								 //tamabahn toto 25 nov 20
								switch ($b){
									case "01":
										$tgl=$a-1;
										$date_p1=$tgl."-12";
										$date_p3=$a."-02";
									break;
									case "02":
										$date_p1=$a."-01";
										$date_p3=$a."-03";
									break;
									case "03":
										$date_p1=$a."-02";
										$date_p3=$a."-04";
									break;
									case "04":
										$date_p1=$a."-03";
										$date_p3=$a."-05";
									break;
									case "05":
										$date_p1=$a."-04";
										$date_p3=$a."-06";
									break;
									case "06":
										$date_p1=$a."-05";
										$date_p3=$a."-07";
									break;
									case "07":
										$date_p1=$a."-06";
										$date_p3=$a."-08";
									break;
									case "08":
										$date_p1=$a."-07";
										$date_p3=$a."-09";
									break;
									case "09":
										$date_p1=$a."-08";
										$date_p3=$a."-10";
									break;
									case "10":
										$date_p1=$a."-09";
										$date_p3=$a."-11";
									break;
									case "11":
										$date_p1=$a."-10";
										$date_p3=$a."-12";
									break;
									case "12":
										$tgl=$a+1;
										$date_p1=$a."-11";
										$date_p3=$tgl."-01";
									break;
								}
								//$date_p1=substr($dateExp1,0,7);
								$date_p2=substr($datepicker,0,7);
								//$date_p3=substr($dateExp2,0,7);

								//echo "datepicker ".$datepicker." date1 ".$date_p1." date2 ".$date_p2." date3 ".$date_p3."<br><br>";
								$y_periode=substr($datepicker,0,4);
								$y_periode2=substr($datepicker,0,4)-1;							?>
							<select class="textbox" name="cutoff">
								<option></option>
							<?php
								
								$qq="SELECT * from `tbpayprocessaperiode` where `process`='4'  AND ((LEFT(`datefr`,7)='$date_p1') or (LEFT(`datefr`,7)='$date_p2') or (LEFT(`datefr`,7)='$date_p3')) AND ((LEFT(`datetl`,7)='$date_p1') or (LEFT(`datetl`,7)='$date_p2') or (LEFT(`datetl`,7)='$date_p3')) order by datefr "; 
								//echo $qq."<br>";
								$RCek=sql_query($qq);
								
								while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
									$cat=explode(",",$datac['category']);
									$idx=$datac['idx_data'];
									$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']))." (".$datac['divisionid'].")==>".$cat[1]."";
									$ya=($cutoff==$idx)?"selected":"";
									echo "<option value=\"$idx\" $ya> ".$cc."</option>";
								}
							?>
							</select class="textbox"> 
						</td>
					</tr>
					<tr> <td></td>  <td></td> <td></td>
					<td>
							<span style="color:#F00000;font-weight:bold">
							if it is empty then the data will be processed cutt off based on what is running
							</span>	
					</td>
					</tr>
					<tr>
						<td height="5"></td>
						<td></td>
					</tr>
				</table>
			</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:950px; overflow:hidden;">
<table width="950" border="0" cellspacing="2" cellpadding="2">
  <tr>
	<td height="30" class="title_in_box2"></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
    <td> 
    <?php
		$query="SELECT `approved` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		/*if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){		
		} else {*/
	?>
			<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		// }
	?>
    <!--<input type="submit" name="reload" value="Reload" class="button_other">-->
    <input type="submit" name="delete" value="Delete" class="button_delete">
    <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
    <span style="color:#F00000;font-weight:bold"><br /><br />
    &nbsp;&nbsp;&nbsp;* = Required
    </span>
    </td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
</table>
</div>
</div>
</form>
<script>
	
	<?php if(strtolower($usethistime) != "c") echo "useThisTime(0)";?>
</script>
</body>
</html>
