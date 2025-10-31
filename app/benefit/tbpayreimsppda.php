<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
	getSystem();

	clearMyCookies("emp1");

	$valuemenu="tbpaylistresppda.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Reimburse Duty Request";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	//cek apakah bisa approved atau ngga
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` ";
	$SQL.="on `hr_sec`.`tbsecusernamea`.`grpcompaccessa` = `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=@mysql_query($SQL);
	$r=@mysql_fetch_array($mysql, MYSQLI_ASSOC);
	$useraccess=$r['grpcompaccessa'];
	$grphrd=$r['grpauthorized'];
	
//	echo strtolower($_GET["action"])."===".$_GET["empid"];
	
	if(getMyCookies("nolettercookies")!=""){
		$hals="edit";
		$noletter=getMyCookies("nolettercookies");
	}else{
		$hals="new";
		$noletter=date("YmdHis");		   } 
	
	if(strtolower($_GET["action"]) == "findemp"){
		
		$findid=$_POST["findid"];
		if(empty($empid))$empid=$_POST['empid'];
		if(empty($spv))$spv=$_POST['spv'];
		if(empty($datet))$datet=$_POST['datet'];
		if(empty($datet1))$datet1=$_POST['datet1'];
		if(empty($clockout))$clockout=$_POST['clockout'];
		if(empty($clockin))$clockin=$_POST['clockin'];
		if(empty($tugas))$tugas=$_POST['dinas'];
		if(empty($dest))$dest=$_POST['dest'];
		if(empty($need))$need=$_POST['need'];
		if(empty($transportation))$transportation=$_POST['transportation'];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "findspv"){
		$findid1=$_POST["findid1"];
		if(empty($empid))$empid=$_POST['empid'];
		if(empty($spv))$spv=$_POST['spv'];
		if(empty($datet))$datet=$_POST['datet'];
		if(empty($datet1))$datet1=$_POST['datet1'];
		if(empty($clockout))$clockout=$_POST['clockout'];
		if(empty($clockin))$clockin=$_POST['clockin'];
		if(empty($tugas))$tugas=$_POST['dinas'];
		if(empty($dest))$dest=$_POST['dest'];
		if(empty($need))$need=$_POST['need'];
		if(empty($transportation))$transportation=$_POST['transportation'];
		$load="onLoad='showFind1();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		
		
		$empid=$_GET["empid"];
		
		
		setMyCookies("emp1",$empid);
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$spv=$D['supervisor'];
		if(empty($empid))$empid=$_POST['empid'];
		if(empty($spv))$spv=$_POST['spv'];
		if(empty($datet))$datet=$_POST['datet'];
		if(empty($datet1))$datet1=$_POST['datet1'];
		if(empty($clockout))$clockout=$_POST['clockout'];
		if(empty($clockin))$clockin=$_POST['clockin'];
		if(empty($tugas))$tugas=$_POST['dinas'];
		if(empty($dest))$dest=$_POST['dest'];
		if(empty($need))$need=$_POST['need'];
		if(empty($transportation))$transportation=$_POST['transportation'];
		$page=1;
	}else if(strtolower($_GET["action"]) == "selected2"){
		$empid=getMyCookies("emp1");
		$spv=$_GET["empid"];
		if(empty($empid))$empid=$_POST['empid'];
		if(empty($spv))$spv=$_POST['spv'];
		if(empty($datet))$datet=$_POST['datet'];
		if(empty($datet1))$datet1=$_POST['datet1'];
		if(empty($clockout))$clockout=$_POST['clockout'];
		if(empty($clockin))$clockin=$_POST['clockin'];
		if(empty($tugas))$tugas=$_POST['dinas'];
		if(empty($dest))$dest=$_POST['dest'];
		if(empty($need))$need=$_POST['need'];
		if(empty($transportation))$transportation=$_POST['transportation'];
		$page=1;
	}elseif( $_POST["save"]){	
		$empid=$_POST['empid'];
		$spv=$_POST['spv'];
		$deptid=$_POST['deptid'];
		$name=$_POST['name'];
		$datet=$_POST['datet'];
		$datet1=$_POST['datet1'];
		if($datet=="" or $datet1==""){//
			echo "<script type='text/javascript'>alert('Date Cannot Empty!');document.location.href='?menu=tbpayreimsppda.php'</script>";
			
		}
		// exit;
		$clockout=$_POST['clockout'];
		$clockin=$_POST['clockin'];
		$tugas=$_POST['dinas'];
		$dest=$_POST['dest'];
		$need=$_POST['need'];
		$transportation=$_POST['transportation'];
		$approved=$_POST['approved'];
		$desc=$_POST['desc'];
		$department=$_POST['dep'];
		$mengetahuiAtasan=$_POST['mengetahuiAtasan'];
		$mengetahuiHrd=$_POST['mengetahuiHrd'];
		$mengetahuiGa=$_POST['mengetahuiGa'];
		$defaultSignHrd=$_POST['defaultSignHrd'];
		$defaultSignGa=$_POST['defaultSignGa'];
		
		if ($_POST['save']) {
			save();
		}   
	}else if($_GET['action']=='edit'){
		$noletter=$_GET['noletter'];
		$date=$_GET['tgl'];
		$query="SELECT * FROM `hr_pay`.`tbpayreimsppda` WHERE `empid`='$noletter' and `datet`='$date' and `approve`=''";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql, MYSQLI_ASSOC);
		$empid=$r['empid'];
		$spv=$r['immediatespv'];
		$datet=$r['datet'];
		$datet1=$r['datet1'];
		$clockout=$r['clockout'];
		$clockin=$r['clockin'];
		$tugas=$r['dinas'];
		$dest=$r['dest'];
		$need=$r['need'];
		$transportation=$r['transportation'];
		$approved=$r['approved'];
		$desc=$r['desc'];
		$mengetahuiAtasan=$r['mengetahuiAtasan'];
		$mengetahuiHrd=$r['mengetahuiHrd'];
		$mengetahuiGa=$r['mengetahuiGa'];
		$msgs="";
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}else{
		$empid=getMyCookies("empid");
		$datefr=getMyCookies("datefr");
		$datetl=getMyCookies("datetl");
		
		$S="SELECT * FROM `tbpayreimsppda` where `empid`='$empid' AND `datet`='$datefr' AND `datet1`='$datetl'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		
		$S_emp="SELECT * FROM `tbempinfa` WHERE `empid`='".getMyCookies("keico_empid")."'";
		$Q_emp=sql_query($S_emp);
		$D_emp=sql_fetch_array($Q_emp, MYSQLI_ASSOC);
		
		$spv=$D_emp['supervisor'];
		$datet=$datefr;
		$datet1=$datetl;
		$clockout=$D['clockout'];
		$clockin=$D['clockin'];
		$tugas=$D['dinas'];
		$dest=$D['dest'];
		$need=$D['need'];
		$transportation=$D['transportation'];
		// echo "161 =>".$spv."<br/>";
		// exit;
	}

	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$div=explode(',',$r['divisionid']);
	$divisi=$div[1];
	//$d=$div[0];
	
	$dept=explode(',',$r['deptid']);
	$department=$dept[1];
	$golid=$r['golid'];
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$spv'";
	$mysql=sql_query($query);
	$rr=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name1=$rr['firstname'];
	$name1.=(!empty($rr['midname']))?" ".$rr['midname']:"";
	$name1.=(!empty($rr['lastname']))?" ".$rr['lastname']:"";
	
	function save() {
		global $msg;global $empid;global $datet;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;global $grphrd;global $desc;
		global $clockout;global $clockin; global $dest;global $need;global $transportation;global $datet1; global $tugas; global $spv;
		global $mengetahuiAtasan; global $mengetahuiHrd; global $mengetahuiGa; global $defaultSignHrd; global $defaultSignGa;
	
		
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		/*if($_POST['golid']==""){
			echo "<script language='javascript'>alert('Group SPPD is not found, please complete employee master first');window.location='tbpayreimsppda.php';</script>";
		}*/
				
		if ($authorized==1){
			$query="DELETE FROM `tbpayreimsppda` WHERE `empid`='$empid' and `datet`='$datet' and `datet1`='$datet1'";
			$mysql=sql_query($query);

			
			//INSERT AJA
			$sqlquery="INSERT INTO `tbpayreimsppda` (`empid`, `datet`, `datet1`, `clockout`, `clockin`, `dinas`,`dest` ,`need` ,`transportation` ,`updated` ,`username` ,`approve` ,`immediatespv`,`desc`,`revisi`)";
			$sqlquery.=" values ('$empid','$datet','$datet1','$clockout','$clockin','$tugas','$dest','$need','$transportation','$now','$keico_username','','$spv','','0')";
			$aktif=1;	
			
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
		/*echo $sqlquery;
		exit;*/
		// echo $sqlquery."<br/>";
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datet);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='?menu=tbpaylistresppda.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}//end function
		
	
	function delete(){
		global $msg;global $empid;global $datet;
		global $noletter;global $descr;global $updateid;global $username;global $hal;
	  	
		$sqlquery="DELETE FROM `hr_pay`.`tbpayreimsppda` WHERE `empid`='$empid' and `datet`='$datet'";
		$hasil=sql_query($sqlquery);		
		if ($hasil){ 
			$msg="Delete process success..";
			Log_User("Delete", $hal, $empid." | ".$datet);
		}else{ 
			$msg="Delete process fail..";
		}
	}
	
	//if(empty($datet)) $datet=date("Y-m-d");
	if(empty($clockin)) $clockin="00:00";
	if(empty($clockout)) $clockout="00:00";
?>
<html>
<head>
<title>Benefit -> Duty Request</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "drop" );
	});
	
	$(function() {
		$( "#datet1" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet1" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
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
	
	function validData(){
		var a=document.getElementById("spv").value;
		var b=document.getElementById("empid").value;
		if(a.replace(" ","")=="" || b.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
	
	function tanyasave(){
		var id=document.getElementById("empid").value.replace(" ", "");
		var spv=document.getElementById("spv").value.replace(" ", "");
		
		if (id!="" && spv!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker");
				return validData();
			}else{
				alert('Require is empty..');
				return false;
			}
		}else{
			alert('Require is empty..');
			return false;
		}
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";
		document.getElementById("srcEMP1").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP1").hide("drop", { direction: "down" }, 1000);});
	}
	function showDefault1(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		document.getElementById("srcEMP1").style.visibility="visible";
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP1").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP2").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function showFind1(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP2").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="hidden";
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("clockout").value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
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
		
		document.getElementById("clockout").value=HH1+":"+MM1;
	}
	
	function cekValue1(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("clockin").value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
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
		
		document.getElementById("clockin").value=HH1+":"+MM1;
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">DUTY  Request</p>
<form method="POST" action="<?php echo $uri;?>?menu=tbpayreimsppda.php" name="frmTAS">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>DUTY  Request Information</strong></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="243" height="25"><strong>Employee ID</strong></td>
<td width="593" ><span style="color:#F00000">
<?php
	if(strtolower($keico_username) != "everyone"){
?>
<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly="readonly"/>
<?php
	if(empty($_GET['noletter'])){
?>
<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
<?php
	}
?>
<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
<?php
	}else{
?>
<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly="readonly"/>
<?php
	}
?></span></td>
</tr>
<tr>
<td height="25"><strong>Full Name</strong></td>
<td><input type="hidden" name="golid" value="<?php echo $golid?>"><input type="hidden" name="div" value="<?php echo $divisi?>"><input type="hidden" name="dept" value="<?php echo $department?>"><input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF"></td>
</tr>
<tr>
<td height="25"><strong>Immediate Supervisor Department ID</strong></td>
<td><input type="hidden" name="deptid" value="<?php echo $deptid?>">
<?php
	if($_GET['noletter']){
?>
<input name="spv" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="spv" style="background:#FFF" value="<?php echo $spv; ?>" size="34" readonly="readonly"/>
<?php
	}else{
?>
<input name="spv" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="spv" style="background:#FFF" value="<?php echo $spv; ?>" size="22" readonly="readonly"/>

<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
<?php
	}//else{
?>
<!--<input name="spv" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="spv" style="background:#FFF" value="<?php echo $spv; ?>" size="34" readonly="readonly"/> 
--><?php
	//}
?></td>
</tr>
<tr>
  <td><strong>Immerdiate Supervisor Department Name</strong></td>
  <td><input name="namedept" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly="readonly" value="<?php echo $name1;?>" style="background:#FFF"></td>
</tr>
<tr>
  <td width="243" height="25"><strong>Date</strong></td>
  <td>
  <input  type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" readonly="readonly">
  <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">&nbsp;&nbsp;&nbsp;to&nbsp;&nbsp;&nbsp;<input  type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet1" id="datet1" value="<?php echo $datet1;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" readonly="readonly">
  <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet1').focus();" align="top">
  <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
  </td>
	
</tr>
<tr>
  <td height="25"><strong>Clock OUT</strong></td>
  <td>    <input name="clockout" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="clockout" value="<?php echo $clockout;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();">
    HH:MM
	 <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
</tr>
  <tr>
    <td height="25"><strong>Clock IN</strong></td>
    <td>    <input name="clockin" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="clockin" value="<?php echo $clockin;?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue1();">
      HH:MM
	  <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span> 
	  </td>
  </tr>
  <tr>
    <td height="25"><strong>Types of Official Travel</strong></td>
    <td><select name="dinas">
    <?php
    	$dinas=array("Dinas Dalam Kota","Dinas Luar Kota");
		foreach($dinas as $dinas){
	?>
    <option value="<?php echo $dinas?>"<?php if($dinas==$tugas){ echo "selected='selected'";}?>><?php echo $dinas?></option>
    <?php } ?>
    </select></td>
  </tr>
  <tr>
    <td height="25"><strong>Destination</strong></td>
    <td><input required="required" name="dest" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="dest" size="100" value="<?php echo $dest;?>" style="background:#FFF" maxlength="255">
	<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  <tr>
    <td height="25"><strong>Need For</strong></td>
    <td><input required="required" name="need" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="need" size="100" value="<?php echo $need;?>" style="background:#FFF" maxlength="255">
	<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  <tr>
    <td height="25"><strong>Transportation</strong></td>
    <td><input name="transportation" required="required" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="transportation" size="100" value="<?php echo $transportation;?>" style="background:#FFF" maxlength="20">
	<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  <input type="hidden" name="desc" value="<?php echo $desc?>">
  <tr>
  <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top">&nbsp;</td>
  <td style="padding-top:5px;padding-bottom:5px;vertical-align:top">
  <?php
	echo $msgs;
?>&nbsp;</td>
</tr>
<?php
	//Cek apakah ada settingan default untuk hrd dan ga yang mendatangani laporan
	$s="select * from `hr_pay`.`tbpaysignreimsppda` order by updated desc limit 1";
	$q=@mysql_query($s);
	if(@mysql_num_rows($q) > 0){
		$d=mysql_fetch_array($q, MYSQLI_ASSOC);
		$signNameHrd=$d['nameHrd'];
		$signNameGa=$d['nameGa'];
		
		if($mengetahuiHrd==""){
			$mengetahuiHrd=$signNameHrd;
		}
		
		if($mengetahuiGa==""){
			$mengetahuiGa=$signNameGa;
		}
	}
	//==================================================================
?>
<tr style="display:none">
	<td height="25"><strong>Sign of Immerdiate</strong></td>
	<td><input name="mengetahuiAtasan" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34"  value="<?php echo $mengetahuiAtasan;?>" style="background:#FFF"></td>
</tr>
<?php
	// echo strtolower(getMyCookies("keico_username"));
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$sty="display:none;";
	}
?>

<tr>	
  <td height="5"></td>
  <td></td>
</tr>
</table>
</td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<?php 
	if ($hals=="edit"){
		if ($arrmenuapp[$fndmenu]=='c'){?>
			<input type="submit" name="save" value="   save   " onClick="return tanyasave()">
  <?php }}else{?>
    <input type="submit" name="save" value="   save   " onClick="return tanyasave()" class="button_add">
   <?php } ?>
<input type="submit" name="reload" value="  reload  " class="button_other">
<input type="button" name="cancel" value="  cancel  " onClick="window.location='tbpaylistresppda.php'" class="button_delete">
<span style="color:#F00000;font-weight:bold"><br /><br />
&nbsp;&nbsp;&nbsp;* = Require
</span>
</td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div>
</div>
<?php printListEmp("frmTAS");?>
<?php printListEmp2("frmTAS",1);?>
</form>
</body>
</html>
