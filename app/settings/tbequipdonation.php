
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbequipdonationlist.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Equipment Setting donation";		

	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	if(empty($id_donation)){
		$id_donation=getMyCookies("donationcookies");
	}
	$donationgrp=$id_donation;
	
	if($_POST["save"]){
		$donationgrp = $_POST['donationgrp'];
		$start_date=$_POST['datepicker'];
		$end_date=$_POST['datepicker2'];
		$fixamount=$_POST['fixamount'];
		$strdesc=$_POST['strdesc'];
		save();
		
	}else{
		
		//echo "38 ".$donationgrp."<br/>";
		$strdesc=$_POST['strdesc'];
		$start_date=$_POST['datepicker'];
		$end_date=$_POST['datepicker2'];
		$fixamount=($_POST['fixamount']);
		
		$mysql=sql_query("select * from `tbequipdonation` where `donationgrp`='$donationgrp'");		
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$strdesc=$r['strdesc'];
		$datepicker=$r['datefr'];
		$datepicker2=$r['datetl'];
		$fixamount=number_format(floatval($r['fixamount']), 0, ".", ",");
	}
	
	if ($_POST["clear"]){clear();}

	function save(){
		global $donationgrp;global $strdesc;global $start_date;global $end_date;
		global $fixamount;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;
	
		$fixamounts="";
		$fixamountss=explode(",", $fixamount);
		for($i=0;$i<count($fixamountss);$i++){
			$fixamounts.=$fixamountss[$i];
		}
		// echo "101 =>".$fixamounts."<br/>";
		$fixamount=$fixamounts;
		
		$sqlquery="SELECT * FROM `tbequipdonation` WHERE `donationgrp`='$donationgrp' ";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if(!$r){
			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `tbequipdonation` (`donationgrp`, `datefr`, `datetl`, `strdesc`, 
						  `fixamount`, `template`, `updated`, `username`) values ('$donationgrp', 
						  '$start_date', '$end_date', '$strdesc', '$fixamount', '', '$now', '$keico_username')";	
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else{
			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="update `tbequipdonation` set `donationgrp`='$donationgrp', `datefr`='$start_date', `datetl`='$end_date', ";
				$sqlquery.="`strdesc`='$strdesc', `fixamount`='$fixamount', `template`='',";
				$sqlquery.="`updated`='$now', `username`='$keico_username' ";
				$sqlquery.="where `donationgrp`='$donationgrp'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		$fixamount=number_format(floatval($fixamounts), 0, ".", ",");
		
		//echo "148 =>".$sqlquery."<br/>";
		//exit;
		
		$hasil=sql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $donationgrp);
				}else{
					Log_User("Update", $hal, $donationgrp);
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipdonationlist.php';</script>";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function clear(){
		global $donationgrp;global $strdesc;global $startdate;global $enddate;
		global $fixamount;global $msg;global $now;global $keico_username;		
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$donationgrp="";$strdesc="";$fixamount="";$msg="";
	}	
?>
<html>
<head>
<title>Equipment -> Donation Form</title>
<?php echo $grabber; ?>
<script language="javascript">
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
});
function URLSubmit(){
	document.frmdonation.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipdonation.php&action=changelist';
	document.frmdonation.submit();
}

function saveClick(){
	var group=document.getElementById('donationgrp').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return true;
		}else{
			alert('Required is empty..');
			return false;
		}
	}else{
		alert('Required is empty..');
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('donationgrp').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p class="title_top_content">Donation Form</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipdonation.php" name="frmdonation">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Donation Form Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>Donation Group</strong></td>
        <td width="723">
        <input name="donationgrp" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="donationgrp" onKeyPress="return NotSpace(event)" value="<?php echo $donationgrp; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       
		
        </td>
		
      </tr>
      
      <tr style="display:none;">
        <td><strong>Date</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $disabled;?>>
			&nbsp;
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">	
			to 
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $disabled;?>>
			&nbsp;
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">	
        </td>
      </tr>
	  
	  <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Ammount</strong></td>
        <td width="723" style="padding-top:3px">
			<input type="text" name="fixamount" value="<?php echo $fixamount;?>"/>
		</td>
      </tr>
	  
	  <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" style="padding: 3px 8px;" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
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
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
 	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>		
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?> onClick="return saveClick();">
          <!--<input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmdonation.reset();">-->
         <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipdonationlist.php'">
		  <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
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
