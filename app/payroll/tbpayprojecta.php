<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();
	
	// echo "masuk sini";
	$letternum='';
	$bungaawal='';
	$descr='';
	$loantype='';
	$totalloan=0;
	$interest=0;
	$installment=0;
	$datepicker=date('Y-m-d');
	$datepicker2=date('Y-m-d');
	$datepicker3=date('Y-m-d');
	$interest_type=0;
	$presentCount=0;
	$month=0;
	$year=date('Y');
	$type='';

	$valuemenu="tbpaylistprojecta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan Order";
	
	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(!isset($_POST['empid'])){
		$_POST['empid']="";
	}
	
	$empid=$_POST['empid'];
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	function HakAccess($id){  
		global $noactive; 
		global $keico_username;
	
		$query="select * from `tbsecusernamea` where `username`='".getMyCookies("keico_username")."'";
    //convert_query($query);
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$secure=$r["grpcompaccessa"];
		if(strtolower($secure) == "admin" || strtolower($keico_username)=="admin"){
			$noactive=1;
		}else{
			$query="select * from `tbempinfa` where `empid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$mycomp=@explode(",", $r['companyid']);
			$mydiv=@explode(",", $r['divisionid']);
			$mytitle=@explode(",", $r['titleid']);
			$mydept=@explode(",", $r['deptid']);
			$positions=@explode(",", $r['positionid']);
			$position=$positions[1];
			
			$SQL="select * from `tbsecusernamea` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpcompaccessa` 
				 = `tbseccompaccessa`.`grpcompaccessa` where `tbsecusernamea`.`username` = '$keico_username'";
			$company=array();
			$n=0;
			$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='company'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$company[$n]=$r['sectionname'];
			}
				
			$division=array();
			$n=0;
			$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='division'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$division[$n]=$r['sectionname'];
			}
					
			$dept=array();
			$n=0;
			$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='dept'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$dept[$n]=$r['sectionname'];
			}
				
			$title=array();
			$n=0;
			$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='title'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$title[$n]=$r['sectionname'];
			}
			
			$fndcompany=intval(array_search($mycomp[1],$company));
			if($fndcompany==0 || empty($fndcompany)){
				$noactive=0;
			}else{
				if(strtolower($position)=="director"){
					$noactive=1;
				}else{
					$fnddivision=array_search($mydiv[1],$division);			
					if($fnddivision==0 || empty($fnddivision)){
						$noactive=0;
					}else{
						if (strtolower($position)=="head division"){
							$noactive=1;
						}else{
							$fnddept=array_search($mydept[1],$dept);
							if($fnddept==0 || empty($fnddept)){
								$noactive=0;
							}else{
								if (strtolower($position)=="head department" || strtolower($position)=="manager" || strtolower($position)=="project manager" || strtolower($position)=="commissioning site leader" || strtolower($position)=="superintendent" || strtolower($position)=="supervisor"){
									$noactive=1;
								}else{
									$fndtitle=array_search($mytitle[1],$title);
									if($fndtitle==0 || empty($fndtitle)){
										$noactive=0;
									}else{
										$noactive=1;
									} // end if fndtitle
								}
							} // end if fnddept
						}
					} // end if fnddivision
				}
			} // end if fndcompany
		}		
	}

	if(!isset($_POST['save'])){
		$_POST['save']="";
	}

	if($_POST['save'] || strtolower($_GET["action"]) == "selected"){		
		HakAccess($empid);
		
		$letternum=$_POST['letternum'];
		
		/*if($noactive==1){
			$approved=($_POST['approved'] == 'on')?"c":"u";
		}else{
			$approved=$_POST['approved'];
		}*/
		
		if($noactive==1){
			$bungaawal=($_POST['bungaawal'] == 'on')?"c":"u";
		}else{
			$bungaawal=$_POST['bungaawal'];
		}
		
		$descr=$_POST['descr'];
		$loantype=$_POST['loantype'];
		
		$totalloan=$_POST['totalloan'];
		$interest=floatval($_POST['interest']);
		$installment=intval($_POST['installment']);
	
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datepicker3=$_POST['datepicker3'];
		$interest_type=$_POST['interest_type'];
		$presentCount=$_POST['presentCount'];
		$month=$_POST['month'];
		$year=$_POST['year'];
		$type=$_POST['type'];
		
		if($_POST['save']) save();
	}else{
		$id=getMyCookies("id");
		$sqlquery="SELECT * FROM `tbpayprojecta` WHERE `id`='$id'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
		$empid=$data['empid'];	
		$presentCount=$data['presentcount'];
		$month=$data['month'];
		$descr=$data['descr'];
		$year=$data['year'];
		$type=$data['type'];
		
			
		$interest=$data['interest'];
		$installment=$data['installment'];
	
		$datepicker=$data['dtloandate'];	
		$datepicker2=$data['dtmoneyrcv'];
		$datepicker3=$data['dtstartpay'];	
		$interest_type=$data['interest_type'];
		$bungaawal=$data['bunga_diawal'];
	}            
	
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";

	function save(){
		global $msg;global $empid;global $name;global $letternum;global $approved;global $descr;
		global $loantype;global $totalloan;global $interest;global $installment;global $datepicker;
		global $datepicker2;global $datepicker3;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $keico_username;global $now;global $query;global $num;global $nullenc1;global $interest_type;
		global $bungaawal; global $username; global $APPROVED; GLOBAL $presentCount; global $month; global $id;
		global $year; global $type;
		
		
		
		if(getMyCookies("letternumpay") != ""){
			$letternum=getMyCookies("letternumpay");
		}else{
			$letternum=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
		}
	
		if($installment < 1) $installment=1; else if ($installment > 60) $installment=60;
		
		
		$totalloans=explode(",",$totalloan);
		$ttlloan="";
		for($i=0;$i<count($totalloans);$i++){
			$ttlloan.=$totalloans[$i];
		}
		$totalloan=encrypt($ttlloan);
		$totalloans=number_format(floatval($ttlloan), 0, ".", ",");
		
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";    
		$Rquery=sql_query($sqlquery);
		$r=sql_fetch_array($Rquery,MYSQLI_ASSOC);
		
		
		
		
		if ($r){
			$mycomp=explode (",", $r['companyid']);
			$mydiv=explode (",", $r['divisionid']);
			$mydept=explode (",", $r['deptid']);
			$mytitle=explode (",", $r['titleid']);
			$position=explode (",", $r['positionid']);
		}
		
		$null=round(($ttlloan * $interest) / 100);
		$otal=$ttlloan + $null; 
		$nullenc1=encrypt($otal);
		$nullenc=encrypt(0);
		
		if (getMyCookies("id") != ""){
			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="UPDATE `tbpayprojecta` SET  `descr`='$descr', `presentcount`='$presentCount', `month`='$month', `year`='$year', `type`='$type' WHERE `id`='".getMyCookies("id")."'";
							
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		} else {
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="INSERT INTO `tbpayprojecta` (`empid`, `presentCount`, `month`, `descr`, `year`, `type`) VALUES ('$empid', '$presentCount', '$month', '$descr', '$year', '$type')";
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			} 
		}
		
		$totalloan=$totalloans;
		//echo $query."<br/>";
		//exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $letternum);
				}else{
					Log_User("Update", $hal, getMyCookies("letternumpay")." => ".$letternum);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbpaylistpayprojecta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbpayloanorda` where `letternum` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=$datepicker;}
  	if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 7, date("Y")));}
?>
<html>
<head>
<title>Benefit -> Loan Order</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2, varID3){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var el3= document.getElementById(varID3);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		var M3= el3.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		if(!M3){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2", "datepicker3");
	}
	
	function compareDate(varID, varID2, varID3){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		if(document.getElementById(varID2).value > document.getElementById(varID3).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		return cekData();
	}
	
	function tanyasave(){
		var a=document.getElementById('empid').value;
		var b=document.getElementById('letternum').value;
		var c=parseInt(document.getElementById('installment').value);
		var d=document.getElementById('loantype').value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required is empty...");
			return false;
		}
		
		if (c > 60){
			alert('Installment max 60..');
			return false;
		}else if(c == 0){
			alert("Installment can't empty..");
			return false;
		}else if(isNaN(c) == true){
			alert("Installment can't be filled with string..");
			return false;
		}
		
		//return cekDate("datepicker", "datepicker2", "datepicker3");
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<?php
if(!isset($load)){
	$load="";
}
?>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Attendance Project</p>
<form method="POST" action="<?php echo $uri;?>?menu=tbpayprojecta.php" name="frmPayroll">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="828" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Attendance Project Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="161" height="27" scope="row"><strong>Employee ID</strong></td>
      <td width="653">
      	<?php
			if($BROWS == 1){
		?>
			<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
			<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
		<?php
			}else{
		?>
			<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
		<?php
			}
		?>
		<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
      </td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Name</strong></td>
      <td><input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" style="background:#FFF" value="<?php echo $name; ?>" size="34" readonly/></td>
    </tr>
    
    <tr>
      <td height="27" scope="row" ><strong>Month</strong></td>
      <td>
		<select name="month">
			<option value="1" <?php if($month=="1"){echo "selected='selected'";}?>>Januari</option>
			<option value="2" <?php if($month=="2"){echo "selected='selected'";}?>>Febuari</option>
			<option value="3" <?php if($month=="3"){echo "selected='selected'";}?>>Maret</option>
			<option value="4" <?php if($month=="4"){echo "selected='selected'";}?>>April</option>
			<option value="5" <?php if($month=="5"){echo "selected='selected'";}?>>Mei</option>
			<option value="6" <?php if($month=="6"){echo "selected='selected'";}?>>Juni</option>
			<option value="7" <?php if($month=="7"){echo "selected='selected'";}?>>Juli</option>
			<option value="8" <?php if($month=="8"){echo "selected='selected'";}?>>Agustus</option>
			<option value="9" <?php if($month=="9"){echo "selected='selected'";}?>>September</option>
			<option value="10" <?php if($month=="10"){echo "selected='selected'";}?>>Oktober</option>
			<option value="11" <?php if($month=="11"){echo "selected='selected'";}?>>November</option>
			<option value="12" <?php if($month=="12"){echo "selected='selected'";}?>>Desember</option>
		</select>
	  </td>
    </tr>
	
	<tr>
		<td height="27" scope="row"><strong>Year</strong></td>
		<td>
			<select name="year">
				<option></option>
				<?php
				FOR($i=1990;$i<=date("Y") + 5;$i++){
				?>
					<option value="<?php echo $i;?>" <?php if($i==$year){echo "selected='selected'";} ?>><?php echo $i;?></option>
				<?php
				}
				?>
			</select>
		</td>
	</tr>
	
	<tr>
		<td height="27" scope="row"><strong>Type</strong></td>
		<td>
			<input type="radio" name="type" value="prorata" <?php if(strtolower($type)=="prorata"){ echo "checked='checked'";}?>/>Prorata
			<input type="radio" name="type" value="full" <?php if(strtolower($type)=="prorata"){ echo "selected='checked'";}?>/>Full
		</td>
	</tr>
	
    <tr>
      <td height="27" scope="row"  ><strong>Present Count</strong></td>
      <td><strong>
        <input name="presentCount" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="presentCount" value="<?php echo $presentCount; ?>" size="15" maxlength="15" onKeyPress="return CurrencyValue(event)">
      </strong></td>
    </tr>
 
    <tr>
      <td height="27" scope="row"><span style="padding-top:5px"><strong>Description</strong></span></td>
      <td>
      	<span style="padding-top:3px">
        <textarea name="descr" cols="25" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
        <span style="visibility:hidden"><strong>Loan Date</strong></span>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="visibility:hidden" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" style="visibility:hidden" onClick="document.getElementById('datepicker').focus();" align="top">
        </span>
      </td>
    </tr>
    <tr>
      <td height="27" scope="row"></td>
      <td>
      <?php
		if(!isset($noactive)){
			$noactive="";
		}
	  
	  if($noactive==1){
		  $dis="";
	  }else {
		  $dis="disabled";
	  }?>
	   <!--<input name="bungaawal" type="checkbox" <?php if($bungaawal=='c') echo "checked";?> <?php echo $dis;?>>&nbsp;&nbsp;<strong>Interest Paid in Advance</strong>--></td>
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
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>    
      <td class="asADS">
      	<?php
			if(!isset($letternum)){
				$letternum="";
			}
			$query="SELECT `approved`, `approved2` FROM `tbpayloanorda` WHERE `letternum`='$letternum'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			if($r["approved"] == "c"){
			} else {
		?>
		<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
		<?php 
			}
		?> 
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbpaylistloanorda.php'" class="button_delete">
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
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
