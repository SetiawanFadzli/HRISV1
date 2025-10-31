<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbpaylistsppda.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="SPPD List";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistsppda.php"); exit;}
	
	if(strtolower($_GET["action"])=="change" || $_POST["save"]){		
		$groupname=$_POST['groupname'];
		$hotel=$_POST['hotel'];
		$um=$_POST['um'];
		$us=$_POST['us'];
		$ut=$_POST['ut'];
		$ukb=$_POST['ukb'];
		$golid2=$_POST['golid2'];
		if ($_POST['save']) {save();}   
	}else{
		$golid2=getMyCookies("costsppda");
		$query="SELECT * FROM `tbpaycostsppda` WHERE `golid`='$golid2'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql,MYSQLI_ASSOC);		
		$groupname=$r['group'];
		$hotel=$r['hotel'];
		$um=$r['meal'];
		$us=$r['allowance'];
		$ut=$r['transday'];
		$ukb=$r['transairport'];
		$approved=$r['approved'];
		$msgs="";
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	function save(){
		global $msg;global $groupname;global $hotel;global $um;global $us;global $ut;global $ukb; global $company;global $golid2;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $query;global $num;global $keico_username;global $now;
		
		
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			if ($golid2!=''){		
				$sqlquery="UPDATE `tbpaycostsppda` set `hotel`='".$hotel."',`meal`='$um',`allowance`='$us',`transday`='$ut',`transairport`='$ukb' where golid='$golid2'";
			}else{
				//INSERT AJA
				$sqlquery="INSERT INTO `tbpaycostsppda` (`group`,`hotel`,`meal`,`allowance`,`transday`,`transairport`) values ('$groupname','$hotel', '$um','$us','$ut','$ukb')";			
			}
			$aktif=1;
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
		$hasil=sql_query($sqlquery);			
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $groupname);
				}else{
					Log_User("Update", $hal, $groupname);
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbpaylistsppda.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}  
	}

	function delete(){
		global $msg;global $golid;global $hotel;global $um;global $us;global $ut;global $ukb; global $company;global $golid2;
		global $arrmenuupd; global $fndmenu;global $keico_username;global $useraccess;
		global $noletter;global $descr;global $updateid;global $username;global $hal;
	  	
		$sqlquery="DELETE FROM `tbpaycostsppda` WHERE `golid`='$golid'";
		$hasil=@mysql_query($sqlquery);		
		if ($hasil){ 
			$msg="Delete process success..";
			Log_User("Delete", $hal, $golid);
		}else{ 
			$msg="Delete process fail..";
		}
	}
?>
<html>
<head>
<title>Benefit -> SPPD Table List</title>
<?php echo $grabber; ?>
<script language="javascript">
	function tanyasave(){
		var id=document.getElementById("empid").value.replace(" ", "");
		
		if (id!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker");
			}else{
				alert('Require is empty..');
				return false;
			}
		}else{
			alert('Require is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">SPPD Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaysppda.php" name="frmPayroll">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td height="30" colspan="2" class="title_in_box1">SPPD Table Information</td>
		</tr>
		<tr>
			<td height="5" colspan="2"></td>
		</tr>        
		<tr>
            <td width="136" height="25">Group Name</td>
            <td width="700" ><input name="groupname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="groupname" style="background:#FFF" value="<?php echo $groupname ?>" size="34" maxlength="50"/> 
              <font color="#FF0000" style="font-weight:bold">*</font>
              <input type="hidden" name="golid2" id="golid2" value="<?php echo $golid2;?>"></td>
		</tr>
		<tr>
            <td height="25">Hotel Allowance</td>
            <td><input name="hotel" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="hotel" size="20" value="<?php echo $hotel?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" maxlength="10"></td>
		</tr>
		<tr>
          <td width="136" height="25">Table Money</td>
          <td><input name="um" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="um" size="20" value="<?php echo $um?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" maxlength="10"></td>
        </tr>
        <tr>
          <td height="25">Allowance</td>
          <td><input name="us" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="us" size="20" value="<?php echo $us?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" maxlength="10"></td>
		</tr>
        <tr>
            <td height="25">Transport Allowance</td>
            <td><input name="ut" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ut" size="20" value="<?php echo $ut ?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" maxlength="10"><font color="#FF0000" style="font-weight:bold"> /day</font></td>
		</tr>
		<tr>
            <td height="25">Ofice - Airport PP</td>
            <td><input name="ukb" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ukb" size="20" value="<?php echo $ukb?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" maxlength="10"></td>
		</tr>
		<tr>
			<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top">&nbsp;</td>
			<td style="padding-top:5px;padding-bottom:5px;vertical-align:top">&nbsp;</td>
        </tr>
        <tr>
			<td height="5"></td>
			<td></td>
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
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>    
      <td class="asADS">
        <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
        <input type="submit" name="reload" class="button_other" value="Reload">
        <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistsppda.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
          &nbsp;&nbsp;&nbsp;* = Required
          </span>
        </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</div>
</form>
</body>
</html>
