<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylisttransa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Transport Allowance";
	$comid=getMyCookies("grptrans");
	// echo "test ".$gradeid;
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylisttransa.php");exit();}
	
	$readonly='';
	$disabled='';
	if($_POST["save"]){
		$grptrans=$_POST['grptrans'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$based=($_POST['based']=="on")?"c":"u";
		$basedamount=$_POST['basedamount'];
		$fixmonth=($_POST['fixmonth']=="on")?"c":"u";
		$fixamount=$_POST['fixamount'];
		$descr=$_POST['descr'];		
		$def_transa=$_POST['def_transa'];
		save();
		
	}else{
		//edit ini
		
		if (empty($comid)){
			$comid = getMyCookies("grptrans");
		}
		$sqlquery="SELECT * FROM `tbpaytransa` WHERE `transid`='$comid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){		
			$readonly='readonly';
			// $disabled='disabled';
			
			$grptrans=$data['transgrp'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
			$based=$data['based'];
			$bsdamount=number_format(floatval(($data['basedamount'])), 0, ".", ",");
			$fixmonth=$data['fixmonth'];
			
			$fixamount=number_format(floatval(($data['fixamount'])), 0, ".", ",");
			$descr=$data['descr'];
			$def_transa=$data['def_transa'];
		}
	}
	
	function save() {
		global $keico_username;
		global $now;
		global $msg;
		global $grptrans;
		global $datepicker;
		global $datepicker2;
		global $based;
		global $basedamount;
		global $fixmonth;
		global $fixamount;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;	
		global $def_transa;
		
	    $basedamounts=explode(",", $basedamount);
		$basedamount="";
		for($i=0;$i<count($basedamounts);$i++){
			$basedamount.=$basedamounts[$i];
		}
		
		$fixamounts=explode(",", $fixamount);
		$fixamount="";
		for($i=0;$i<count($fixamounts);$i++){
			$fixamount.=$fixamounts[$i];
		}
		
		if (getMyCookies("grptrans")!=""){ 	
		
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("grptrans");
				updateROW($keyid);				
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
				$aktif=1;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}

		 //echo $query."<br/>";
		
		// exit;
		 
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if ($def_transa==1){
					$stru="update `tbpaytransa` set `def_transa`='0'";
					$execu=sql_query($stru);
					
					//lalu set ke yang update ini
					$stru="update `tbpaytransa` set `def_transa`='1' where `transgrp`='$grptrans'";
					$execu=sql_query($stru);
					
				}

				if($aktif==0){
					Log_User("Add", $hal, $grptrans);
				}else{
					Log_User("Update", $hal, getMyCookies("grptrans")." => ".$grptrans);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylisttransa.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;
		global $now;
		global $msg;
		global $grptrans;
		global $datepicker;
		global $datepicker2;
		global $based;
		global $basedamount;
		global $fixmonth;
		global $fixamount;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $def_transa;
		
		
		$query="INSERT INTO `tbpaytransa` (`transgrp`, `datefr`,`datetl`,`descr`,`based`,`basedamount`,`fixmonth`,`fixamount`, `createby`,`createdate`,`def_transa`) ";
		$query.="VALUES ('$grptrans','$datepicker','$datepicker2','$descr','$based','$basedamount','$fixmonth','$fixamount','$keico_username', '".date('Y-m-d H:i:s')."','$def_transa')";
	}
	
	function updateROW($comid){
		global $keico_username;
		global $now;
		global $msg;
		global $grptrans;
		global $datepicker;
		global $datepicker2;
		global $based;
		global $basedamount;
		global $fixmonth;
		global $fixamount;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $amount;
		global $def_transa;
		
		
		$query="UPDATE `tbpaytransa` set `datefr`='$datepicker',`datetl`='$datepicker2',`descr`='$descr',`based`='$based',`basedamount`='$basedamount',`fixmonth`='$fixmonth',`fixamount`='$fixamount',
		`modby`='$keico_username',`moddate`='".date('Y-m-d H:i:s')."',`def_transa`='$def_transa' where transid='$comid'";
		
		
		
	}
	
	
?>
<html>
<head>
<title>Payroll -> Transport Allowance</title>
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
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		var frm=document.forms["frmPayroll"];
		var grptrans=frm.grptrans.value.replace(" ","");
		var datepicker=frm.datepicker.value.replace(" ","");
		var datepicker2=frm.datepicker2.value.replace(" ","");
		var ammount=frm.ammount.value.replace(" ","");
		if (grptrans!="" && datepicker!="" && ammount!=""){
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
<p class="title_top_content">Transport Allowance</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaytransa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="hidden" name="comid" id="comid" value="<?php echo $comid; ?>"/>
      <tr>
        <td width="126" height="27"><strong><span class="asADS">Transport Name</span></strong></td>
        <td width="786">
        <input name="grptrans" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="grptrans" value="<?php echo $grptrans; ?>" <?php echo $readonly;?>/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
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
        <td height="27" valign="top"><strong><span class="asADS">Ammount</strong></td>
        <td>
			<input type="text" name="fixamount" value="<?php echo $fixamount;?>"/>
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
        <td height="27" scope="row"><strong>Default Transport</strong></td>
        <td><select class="textbox" name="def_transa">
          <?php
	  	$def_transaa=array(0 => "No","Yes");
		for ($i=0;$i<=1;$i++){
			$ya=($def_transa==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$def_transaa[$i]."</option>";
		}
	  ?>
        </select class="textbox">
		<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;If Transport employee NULL, then using this (YES) with value amount Lower</span>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
			<?php
			}
			?>
           <!-- <input type="submit" name="reload" class="button_other" value="Reload">-->
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylisttransa.php'">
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

