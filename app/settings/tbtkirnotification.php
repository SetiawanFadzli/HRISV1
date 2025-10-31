
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbtlistkir.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="KIR Notification";		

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
	
	//$idx_data=$_GET['id'];		 
	if($_POST["save"]){		
		$idx_data=$_POST['idx_data'];
		$group_name = $_POST['group_name'];
		$start_date=$_POST['datepicker'];
		$end_date=$_POST['datepicker2'];
		$periode=$_POST['periode'];
		$descr=$_POST['descr'];
		$warning=$_POST['warning'];
		save();
		
	}else{			
		$cek="select * from `tbtkirnotification` where `idx_data`='".$_GET['id']."'";		
		$mysql=sql_query($cek);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);

		$group_name=$r['group_name'];		
		$datepicker=$r['startdate'];
		$datepicker2=$r['enddate'];
		$periode=($r['periode']);
		$descr=$r['descr'];
		$warning=$r['warning'];
		
	}
	
	if ($_POST["clear"]){clear();}

	function save(){
		global $group_name;global $descr;global $start_date;global $end_date;global $based;global $bsdamount;global $fixmonth;
		global $periode;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal; global $idx_data; global $warning;
	
		
		
		//echo "idx ".$idx_data."<br>";
		/*$sqlquery="SELECT * FROM `tbtkirnotification` WHERE `group_name`='$group_name' ";
		echo "91 ".$sqlquery."<br>";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);*/
		if($idx_data==0){			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			//echo "102 ".$authorized."<br>";
			if ($authorized==1){
				$sqlquery="insert into `tbtkirnotification` (`group_name`,`type_notification`, `startdate`, `enddate`,`periode`,`warning`,
						  `descr`,`createby`,`createdate`) values ('$group_name','KIR','$start_date', '$end_date','$periode','$warning',
						  '$descr','$keico_username', '$now')";	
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
				$sqlquery="update `tbtkirnotification` set `group_name`='$group_name', `startdate`='$start_date', `enddate`='$end_date', ";
				$sqlquery.="`descr`='$descr', `periode`='$periode',`warning`='$warning', ";
				$sqlquery.="`moddate`='$now', `modby`='$keico_username' ";
				$sqlquery.="where `idx_data`='$idx_data'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		
		// echo "131 =>".$sqlquery."<br/>";
		 
		$hasil=sql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $group_name);
				}else{
					Log_User("Update", $hal, $group_name);
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistkir.php';</script>";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function clear(){
		global $group_name;global $descr;global $startdate;global $enddate;global $based;global $bsdamount;global $fixmonth;
		global $periode;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;
		global $startdate_month;global $startdate_years;global $enddate_month;global $enddate_years;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$group_name="";$descr="";$based="u";$periode="";
	}	
?>
<html>
<head>
<title>Notification -> KIR</title>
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
	document.frmMeal.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtkirnotification.php&action=changelist';
	document.frmMeal.submit();
}

function saveClick(){
	var group=document.getElementById('group_name').value;
	var startdate=document.forms['frmMeal']['datepicker'].value;
	var enddate=document.forms['frmMeal']['datepicker2'].value;
	var peri=document.forms['frmMeal']['periode'].value;
	var warning=document.forms['frmMeal']['warning'].value;

	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			if (startdate.replace(" ","") != ""){						
			}else{
				alert('StartDate not null');
				return false;
			}

			if (enddate.replace(" ","") != ""){		
			}else{
				alert('EndDate not null');
				return false;
			}

			if (peri.replace(" ","") != ""){
				if (peri>12){
					alert('Periode no more than 12');
					return false;
				}
			}else{
				alert('Renewal not null');
				return false;
			}

			if (warning.replace(" ","") != ""){						
			}else{
				alert('Warning not null');
				return false;
			}

			if (enddate<startdate){
				alert("EndDate is smaller than StartDate")
				return false;	
			}
			return true;
		}else{
			alert('Required is empty..');
			return false;
		}
	}else{
		alert('KIR Name Not NULL');
		return false;
	}

	
}

function deleteClick(){
	var group=document.getElementById('group_name').value;
	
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
<p class="title_top_content">KIR Notification Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtkirnotification.php" name="frmMeal">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
  	<input type="text" style="display:none;" name="idx_data" id="idx_data" value="<?php echo $_GET['id'];?>"/>
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">KIR Table Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>KIR Name*</strong></td>
        <td width="723">
        <input name="group_name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="group_name" onKeyPress="return NotSpace(event)" value="<?php echo $group_name; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       
		
        </td>
		
      </tr>
      
      <tr>
        <td><strong>Valid Date*</strong></td>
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
        <td width="113" valign="top" style="padding-top:5px"><strong>Renewal every month*</strong></td>
        <td width="723" style="padding-top:3px">
			<input type="text" name="periode"  value="<?php echo $periode;?>" maxlength="2" size="2"/> month  * 30 days
		</td>
      </tr>

	  <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Warning every*</strong></td>
        <td width="723" style="padding-top:3px">
			<input type="text" name="warning"  value="<?php echo $warning;?>" maxlength="2" size="2"/> days before date expired
		</td>
      </tr>
	  
	  <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="723" style="padding-top:3px"><textarea name="descr" cols="25" rows="3" style="padding: 3px 8px;" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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
         <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistkir.php'">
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
