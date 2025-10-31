<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbpaylistovertimea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Overtime Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistovertimea.php");exit();}
	$disabledot='';
	if ($_POST["save"]){
		$otname=$_POST['otname'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$ammount=$_POST['ammount'];	
		$descr=$_POST['descr'];		
		save();
	}else{
		$otname =getMyCookies("idxdata");
		$sqlquery="SELECT * FROM `tbpayovertimea` WHERE `idx_data`='$otname'";		
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$otname=$data['ot_name'];
			$datepicker=$data['startdate'];
			$datepicker2=$data['enddate'];
			$ammount=$data['ammount'];
			$descr=$data['descr'];
			$disabledot='disabled';			
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $otname;global $datepicker;global $datepicker2;
		global $ammount;global $descr;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;global $num;
	
		if (getMyCookies("idxdata")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$query="update `tbpayovertimea` set `startdate`='$datepicker', `enddate`='$datepicker2', `ammount`='".$ammount."',`descr`='$descr',
				 `moddate`='$now',`modby`='$keico_username' where idx_data='".getMyCookies("idxdata")."'";
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){				
				insertROW();
				$aktif=0;				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	//echo $query;die;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $otname);
				}else{
					Log_User("Update", $hal, getMyCookies("idxdata")." => ".$otname);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistovertimea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $otname;global $datepicker;global $datepicker2;
		global $ammount;global $descr;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;
		
		$query="INSERT INTO `tbpayovertimea` (`ot_name`, `startdate`, `enddate`, `ammount`,`descr`,`createdate`, `createby`) ";
		$query.="VALUES ('$otname', '$datepicker', '$datepicker2', '".$ammount."','$descr', '$now', '$keico_username')";
	}
	

?>
<html>
<head>
<title>Table -> Overtime Allowance</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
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

	function tanyasave(){
		var frm=document.forms["frmTable"];
		var otname=frm.otname.value.replace(" ","");
		var datepicker=frm.datepicker.value.replace(" ","");
		if (otname!="" || datepicker!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{	
			alert('Required is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Overtime Alllowance</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayovertimea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Overtime Allowance Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Overtime Name</strong></td>
        <td width="786"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="otname" maxlength="20" value="<?php echo $otname; ?>" <?php echo $disabledot;?> onKeyPress="return NotSpace(event)"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
		<td><strong>Date Start</strong></td>
		<td >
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
        <td height="27"><strong>Amount</strong></td>
        <td>
        <input name="ammount" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ammount" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $ammount; ?>" size="17" maxlength="25">        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong><span class="asADS">Description</strong></td>
        <td>
        <textarea name="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			<?php if($fnmu=='c'){ ?>
            <input type="submit" name="save" class="button_add" value="   save   " onClick="return tanyasave()">
			<?php
			}
			?>
            <!--<input type="submit" name="reload" class="button_other" value="  reload  ">-->
            <input type="button" name="cancel" class="button_delete" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistovertimea.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>

