<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylistotherallwa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Other Allowance";
	$comid=getMyCookies("grpname");
	// echo "test ".$gradeid;
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistotherallwa.php");exit();}
	$readonly='';
	$disabled='';
	if($_POST["save"]){
		$grpname=$_POST['grpname'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$ammount=$_POST['ammount'];
		$readatt=$_POST['readatt'];
		$pembagi=$_POST['pembagi'];
		$descr=$_POST['descr'];		
		save();
		
	}else{
		//edit ini
		
		if (empty($comid)){
			$comid = getMyCookies("grpname");
		}
		$sqlquery="SELECT * FROM `tbpayotherallwa` WHERE `otherid`='$comid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){		
			$readonly='readonly';
			// $disabled='disabled';
			
			$grpname=$data['othergrp'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
			$pembagi=$data['pembagi'];
			$ammount=number_format(floatval(($data['fixamount'])), 0, ".", ",");
			$readatt=$data['read_att'];
			
			$descr=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username;
		global $now;
		global $msg;
		global $grpname;
		global $datepicker;
		global $datepicker2;		
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;	
		global $ammount;
		global $readatt;
		global $pembagi;
		global $fixamounts;
		global $comid;
		
	    
		$fixamounts=explode(",", $ammount);
		$ammount="";
		for($i=0;$i<count($fixamounts);$i++){
			$ammount.=$fixamounts[$i];
		}
		
		if (getMyCookies("grpname")!=""){ 	
		
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("grpname");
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

		// echo $query."<br/>";
		
		// exit;
		 
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $gradeid);
				}else{
					Log_User("Update", $hal, getMyCookies("grpname")." => ".$comid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistotherallwa.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;
		global $now;
		global $msg;
		global $grpname;
		global $datepicker;
		global $datepicker2;		
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;	
		global $ammount;
		global $readatt;
		global $pembagi;
		global $fixamounts;
		global $comid;
		
		
		$query="INSERT INTO `tbpayotherallwa` (`othergrp`, `datefr`,`datetl`,`fixamount`,`read_att`,`pembagi`,`descr`,`createby`,`createdate`) ";
		$query.="VALUES ('$grpname','$datepicker','$datepicker2','$ammount','$readatt','$pembagi','$descr','$keico_username', '".date('Y-m-d H:i:s')."')";
	}
	
	function updateROW($comid){
		global $keico_username;
		global $now;
		global $msg;
		global $grpname;
		global $datepicker;
		global $datepicker2;		
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;	
		global $ammount;
		global $readatt;
		global $pembagi;
		global $fixamounts;
		global $comid;
		
		
		$query="UPDATE `tbpayotherallwa` set `datefr`='$datepicker',`datetl`='$datepicker2',`descr`='$descr',`fixamount`='$ammount',`read_att`='$readatt',`pembagi`='$pembagi',
		`modby`='$keico_username',`moddate`='".date('Y-m-d H:i:s')."' where otherid='$comid'";
		
		
	}
	
	
?>
<html>
<head>
<title>Payroll -> Other Allowance</title>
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
		var grpname=frm.grpname.value.replace(" ","");
		var datepicker=frm.datepicker.value.replace(" ","");
		var datepicker2=frm.datepicker2.value.replace(" ","");
		var ammount=frm.ammount.value.replace(" ","");
		if (grpname!="" && datepicker!="" && ammount!=""){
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
<p class="title_top_content">Other Allowance</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayotherallwa.php">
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
        <td width="126" height="27"><strong><span class="asADS">Group Name</span></strong></td>
        <td width="786">
        <input name="grpname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="grpname" value="<?php echo $grpname; ?>" <?php echo $readonly;?>/>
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
        <td height="27"><strong>Amount</strong></td>
        <td>
        <input name="ammount" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ammount" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $ammount; ?>" size="17" maxlength="25">        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
	  
	   <tr>
        <td height="27"><strong>Read Attendance</strong></td>
        <td>
        <select name="readatt" id="readatt">
			
			<option value="no" <?php if ($readatt=="no"){echo "selected='selected'";}?> >No</option>
			<option value="yes" <?php if ($readatt=="yes"){echo "selected='selected'";}?>>Yes</option>
		</select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		
		<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;If Yes, to calculation prorate, the divider is</span>
		<input name="pembagi" type="number" id="pembagi" value="<?php echo $pembagi; ?>"/>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
			<?php
			}
			?>
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistotherallwa.php'">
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

