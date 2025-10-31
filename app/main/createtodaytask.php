<?php
// error_reporting(0);
include ("../../function_file/function_cookies.php");
// echo "44 ->".getMyCookies("keico_username");
$_GET['user']=getMyCookies("keico_empid");
$_GET['userac']=getMyCookies("keico_username");
$data=$_GET['data'];
// echo $data;
$data_exp=explode(" ",$data);
$arr_month=array("Jan"=>"01","Feb"=>"02","Mar"=>"03","Apr"=>"04","May"=>"05","Jun"=>"06","Jul"=>"07","Aug"=>"08","Sep"=>"09","Oct"=>"10","Nov"=>"11","Dec"=>"12");
$datepicker=$data_exp[3]."-".$arr_month[$data_exp[1]]."-".$data_exp[2];
// echo $datepicker;
// Thu %20 Jul %20 30 %20 2020

if($_POST['save']){
	$konprocess=mysqli_connect("localhost","root","");
	
	if (mysqli_select_db($konprocess,'hr_hrms_rider')) {
		$user=$_POST['user'];
		$userac=$_POST['userac'];
		
		if($user==""){
			$user=$userac;
		}
		$date=$_POST['datepicker'];
		$descr=$_POST['desc'];
		
		mysqli_query($konprocess,"INSERT INTO `event_calendar` (`start`,`user`, `description`) VALUES('$date','$user','$descr')");
	// echo "INSERT INTO `event_calendar` (`start`,`user`, `description`) VALUES('$date','$user','$descr')";
	// exit;
		echo "<script>alert('Save Process Success');document.location.href='../../php-event-calendar/index.php?user=".getMyCookies("keico_empid")."&userac=".getMyCookies("keico_username")."'</script>";
		
	}
}
?>

	
<html>
<head>
<title>Payroll -> Attendance Table</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/jquery-ui.1.10.3.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/jquery.jOrgChart.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/jquery-ui-timepicker-addon.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/table.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/style.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../common/style/style_text.css">
<link type="text/css" media="screen" rel="stylesheet" href="../../POPUP/css/colorbox.css">
<script type="text/javascript" src="../../common/script/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../../common/script/jquery-migrate-1.1.1.min.js"></script>
<script type="text/javascript" src="../../common/script/jquery-ui.1.10.3.min.js"></script>
<script type="text/javascript" src="../../common/script/jquery.fusioncharts.js"></script>
<script type="text/javascript" src="../../POPUP/js/jquery.colorbox.js"></script>
<script type="text/javascript" src="../../common/script/jquery-ui-timepicker-addon.js"></script>
<script type="text/javascript" src="../../common/script/jquery-ui-sliderAccess.js"></script>
<script type="text/javascript" src="../../common/script/jquery-maskinput.js"></script>
<script type="text/javascript" src="../../common/script/ajax.js"></script>
<script type="text/javascript" src="../../common/script/event_keypress.js"></script>
<script type="text/javascript" src="../../common/script/script.js"></script>
<script type="text/javascript" src="../../common/script/time_refresh_text.js"></script>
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
<style>
table[Attributes Style] {
    width: 850px;
    border-top-width: 0px;
    border-right-width: 0px;
    border-bottom-width: 0px;
    border-left-width: 0px;
    -webkit-border-horizontal-spacing: 2px;
    -webkit-border-vertical-spacing: 2px;
	 display: table;
    border-collapse: separate;
    box-sizing: border-box;
    white-space: normal;
    line-height: normal;
    font-weight: normal;
    font-size: medium;
    font-style: normal;
    color: -internal-quirk-inherit;
    text-align: start;
    border-spacing: 2px;
    border-color: grey;
    font-variant: normal;
}
tbody {
    display: table-row-group;
    vertical-align: middle;
    border-color: inherit;
}
tr {
    display: table-row;
    vertical-align: inherit;
    border-color: inherit;
}
.title_in_box1 {
    height: 25px;
    line-height: 25px;
    color: #FFF;
    background: #116B8D;
    border: 1px solid #CCC;
    padding: 0 5px;
    font-weight: bold;
}
.title_in_box2 {
    height: 25px;
    line-height: 25px;
    color: #FFF;
    background: #116B8D;
    border: 1px solid #CCC;
    padding: 0 5px;
    font-weight: bold;
}
.button_add {
    min-width: 50px;
    background: url(../../images/add2.png);
    height: 28px;
    border: 1px solid #12658D;
    border-radius: 4px;
    color: #FFF;
    font-size: 13px;
    margin-left: 1%;
    padding: 0 5px;
}
.button_delete {
    min-width: 50px;
    background: url(../../images/delete2.png);
    height: 28px;
    border: 1px solid #C00;
    border-radius: 4px;
    color: #FFF;
    font-size: 13px;
    margin-left: 1%;
    padding: 0 5px;
}
</style>
</head>

<body onLoad="<?php echo $event_clear;?>">

<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" name="frmMeal">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Today Task</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
     
      
      <tr  style="display:none">
        <td><strong>Date</strong>
		</td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $disabled;?>>
			&nbsp;
			<img src="../../image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">	
			
        </td>
      </tr>
	  
	 
	  
	  <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Event Name</strong></td>
        <td width="723" style="padding-top:3px">
		
		<input type="text" value="<?php echo $_GET['user'];?>" style="display:none" name="user"/>
		<input type="text" value="<?php echo $_GET['userac'];?>" style="display:none" name="userac"/>
		<textarea name="desc" cols="25" rows="3" style="padding: 3px 8px;" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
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
          <input type="submit" name="save" class="button_add" value="Save">
          <!--<input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmMeal.reset();">-->
         <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistattendancea.php'">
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

