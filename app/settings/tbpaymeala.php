
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaylistmeala.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Meal Allowance";		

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
	
	
	// echo "m1 ".$mealgrp."<br/>";
	if($_POST["save"]){
		$mealgrp = $_POST['mealgrp'];
		$start_date=$_POST['datepicker'];
		$end_date=$_POST['datepicker2'];
		$fixamount=$_POST['fixamount'];
		$strdesc=$_POST['strdesc'];
		$def_meal=$_POST['def_meal'];
		save();
		
	}else{
		$mealgrp=$_POST['mealgrp'];
		// echo "m2 ".$mealgrp."<br/>";
		$strdesc=$_POST['strdesc'];
		$startdate_month=$_POST['startdate_month'];
		$startdate_years=$_POST['startdate_years'];
		$enddate_month=$_POST['enddate_month'];
		$enddate_years=$_POST['enddate_years'];
		$countdate_end=getCountDay($enddate_month,$enddate_years);// Mencari jumlah hari
		if (strlen($startdate_month)==1){$startdate_month="0".$startdate_month;}
		if (strlen($enddate_month)==1){$enddate_month="0".$enddate_month;}
		$start_date=$_POST['datepicker'];
		$end_date=$_POST['datepicker2'];
		$based=($_POST['based']=="on")?"c":"u";
		$bsdamount=($_POST['basedamount']);
		$fixmonth=($_POST['fixmonth']=="on")?"c":"u";
		$fixamount=($_POST['fixamount']);
		$ottrans=($_POST['ottrans']=="on")?"c":"u";
		$otday=($_POST['otamountday']);
		$othours=($_POST['minothour']);
		
		$mealgrp=getMyCookies("mealgrp");
		// echo "57 =>".$mealgrp."<br/>";
		// if(isset($_GET['mealgrp'])){
			$mysql=sql_query("select * from `tbpaymeala` where `mealgrp`='$mealgrp'");		
		// }else{
			// $mysql=sql_query("select * from `tbpaymeala` where `mealgrp`='$mealgrp' and `datefr`='$start_date' and `datetl`='$end_date'");		
		// }
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$strdesc=$r['strdesc'];
		// echo "65 =>".$strdesc."<br/>";
		$datepicker=$r['datefr'];
		$datepicker2=$r['datetl'];
		$datemenuaccessa=$start_date."&".$end_date;
		$startdate_month=substr($start_date,5,2);
		$startdate_years=substr($start_date,0,4);
		$enddate_month=substr($end_date,5,2);
		$enddate_years=substr($end_date,0,4);
		$based=$r['based'];
		$bsdamount=number_format(floatval(decrypt($r['basedamount'])), 0, ".", ",");
		$fixmonth=$r['fixmonth'];
		$fixamount=number_format(floatval($r['fixamount']), 0, ".", ",");
		$ottrans=$r['ottrans'];
		$otday=number_format(floatval(decrypt($r['otamountday'])), 0, ".", ",");
		$othours=$r['minothour'];
		$def_meal=$r['def_meal'];
	}
	
	if ($_POST["clear"]){clear();}

	function save(){
		global $mealgrp;global $strdesc;global $start_date;global $end_date;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal; global $def_meal;
	
		$bsdamounts="";
		$bsdamountss=explode(",", $bsdamount);
		for($i=0;$i<count($bsdamountss);$i++){
			$bsdamounts.=$bsdamountss[$i];
		}
		
		$bsdamount=encrypt($bsdamounts);
		
		$fixamounts="";
		$fixamountss=explode(",", $fixamount);
		for($i=0;$i<count($fixamountss);$i++){
			$fixamounts.=$fixamountss[$i];
		}
		$fixamount=$fixamounts;
		
		$otdays="";
		$otdayss=explode(",", $otday);
		for($i=0;$i<count($otdayss);$i++){
			$otdays.=$otdayss[$i];
		}
		$otday=encrypt($otdays);
		
		$sqlquery="SELECT * FROM `tbpaymeala` WHERE `mealgrp`='$mealgrp' and `datefr`='$start_date' and `datetl`='$end_date'";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if(!$r){
			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `tbpaymeala` (`mealgrp`, `datefr`, `datetl`, `strdesc`, `based`, 
						  `basedamount`, `fixmonth`, `fixamount`, `ottrans`, `otamountday`, `minothour`, `updated`, 
						  `username`,`def_meal`) values ('$mealgrp', '$start_date', '$end_date', '$strdesc', '$based', 
						  '$bsdamount', '$fixmonth', '$fixamount', '$ottrans', '$otday', '$othours', '$now', 
						  '$keico_username','$def_meal')";	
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
				$sqlquery="update `tbpaymeala` set `mealgrp`='$mealgrp', `datefr`='$start_date', `datetl`='$end_date', ";
				$sqlquery.="`strdesc`='$strdesc', `based`='$based', `basedamount`='$bsdamount', `fixmonth`='$fixmonth', `fixamount`='$fixamount', ";
				$sqlquery.="`ottrans`='$ottrans', `otamountday`='$otday', `minothour`='$othours', `updated`='$now', `username`='$keico_username',`def_meal`='$def_meal' ";
				$sqlquery.="where `mealgrp`='$mealgrp'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		$bsdamount=number_format(floatval($bsdamounts), 0, ".", ",");
		$fixamount=number_format(floatval($fixamounts), 0, ".", ",");
		$otday=number_format(floatval($otdays), 0, ".", ",");
		
		// echo "148 =>".$sqlquery."<br/>";
		
		$hasil=sql_query($sqlquery);
		  if ($hasil)  { 
			if ($def_meal==1){
				$stru="update `tbpaymeala` set `def_meal`='0'";
				$execu=sql_query($stru);
				
				//lalu set ke yang update ini
				$stru="update `tbpaymeala` set `def_meal`='1' where `mealgrp`='$mealgrp'";
				$execu=sql_query($stru);
				
			}

			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $mealgrp);
				}else{
					Log_User("Update", $hal, $mealgrp);
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistmeala.php';</script>";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function clear(){
		global $mealgrp;global $strdesc;global $startdate;global $enddate;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;
		global $startdate_month;global $startdate_years;global $enddate_month;global $enddate_years;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$mealgrp="";$strdesc="";$based="u";$fixmonth="u";$ottrans="u";$bsdamount="";$fixamount="";$otday="";
		$othours="";$msg="";$startdate_month="";$startdate_years="";$enddate_month="";$enddate_years="";
	}	
?>
<html>
<head>
<title>Payroll -> Meal Table</title>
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
	document.frmMeal.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaymeala.php&action=changelist';
	document.frmMeal.submit();
}

function saveClick(){
	var group=document.getElementById('mealgrp').value;
	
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
	var group=document.getElementById('mealgrp').value;
	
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
<p class="title_top_content">Meal Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaymeala.php" name="frmMeal">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Meal Table Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>Meal Group</strong></td>
        <td width="723">
        <input name="mealgrp" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="mealgrp" onKeyPress="return NotSpace(event)" value="<?php echo $mealgrp; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       
		
        </td>
		
      </tr>
      
      <tr>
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
        <td height="27" scope="row"><strong>Default Meal</strong></td>
        <td><select class="textbox" name="def_meal">
          <?php
	  	$def_meals=array(0 => "No","Yes");
		for ($i=0;$i<=1;$i++){
			$ya=($def_meal==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$def_meals[$i]."</option>";
		}
	  ?>
        </select class="textbox">
		<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;If Meal employee NULL, then using this (YES) with value amount Lower</span>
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
          <!--<input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmMeal.reset();">-->
          <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistmeala.php'">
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
