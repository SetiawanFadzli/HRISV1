<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylistgradea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Grade";
	$gradeid=getMyCookies("gradeid");
	//echo $gradeid;
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistgradea.php");exit();}
	$readonly='';
	$disabled='';
	if($_POST["save"]){
		$gradename=$_POST['gradename'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$gradea=$_POST['gradea'];
		$gradeb=$_POST['gradeb'];
		$descr=$_POST['descr'];	
		$def_sal=$_POST['def_sal'];
		save();
		
	}else{
		if (empty($gradeid)){
			$gradeid = getMyCookies("gradeid");
		}
		$sqlquery="SELECT * FROM `tbpaygradea` WHERE `gradeid`='$gradeid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$readonly='readonly';
			$disabled='disabled';
			$gradename=$data['gradename'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
			$gradea=number_format(floatval(($data['ammountfr'])), 0, ".", ",");			
			$gradeb=number_format(floatval(($data['ammountl'])), 0, ".", ",");
			$descr=$data['descr'];
			$def_salry=$data['def_salary'];
		}
	}
	
	function save() {
		global $keico_username;
		global $now;
		global $msg;
		global $gradename;
		global $datepicker;
		global $datepicker2;
		global $gradea;
		global $gradeb;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;
		global $amount;
		global $def_sal;
		
		$gradeas=explode(",", $gradea);
		$gradea="";
		for($i=0;$i<count($gradeas);$i++){
			$gradea.=$gradeas[$i];
		}
		
		$gradebs=explode(",", $gradeb);
		$gradeb="";
		for($i=0;$i<count($gradebs);$i++){
			$gradeb.=$gradebs[$i];
		}
		
		if (getMyCookies("gradeid")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("gradeid");				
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
				$aktif=0;				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}

		// echo $query."<br/>";
		
		// exit;
		 
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			//if def_sal yes maka update, hanya 1 yang yes
			
			if ($def_sal==1){
				$stru="update `tbpaygradea` set `def_salary`='0'";
				$execu=sql_query($stru);
				
				//lalu set ke yang update ini
				$stru="update `tbpaygradea` set `def_salary`='1' where `gradename`='$gradename'";
				$execu=sql_query($stru);
				
			}
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $gradeid);
				}else{
					Log_User("Update", $hal, getMyCookies("gradeid")." => ".$gradeid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistgradea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;
		global $now;
		global $msg;
		global $gradename;
		global $datepicker;
		global $datepicker2;
		global $gradea;
		global $gradeb;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $amount;
		global $currname;
		global $def_sal;
		
		$query="INSERT INTO `tbpaygradea` (`gradename`, `datefr`,`datetl`,`ammountfr`,`ammountl`, `descr`,`createby`, `createdate`,`def_salary`) ";
		$query.="VALUES ('$gradename','$datepicker','$datepicker2','$gradea','$gradeb','$descr', '$keico_username', '".date('Y-m-d H:i:s')."','$def_sal')";
	}
	
	function updateROW($comid){
		global $keico_username;
		global $now;
		global $msg;
		global $gradename;
		global $datepicker;
		global $datepicker2;
		global $gradea;
		global $gradeb;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $amount;
		global $currname;
		global $def_sal;
		
		$query="UPDATE `tbpaygradea` set `descr`='$descr',`ammountfr`='$gradea',`ammountl`='$gradeb',`def_salary`='$def_sal',
		`modby`='$keico_username',`moddate`='".date('Y-m-d H:i:s')."' where gradeid='$comid'";
	}
?>
<html>
<head>
<title>Payroll -> Grade Salary</title>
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
		var gradename=frm.gradename.value.replace(" ","");
		var datepicker=frm.datepicker.value.replace(" ","");
		var datepicker2=frm.datepicker2.value.replace(" ","");
		var gradea=frm.gradea.value.replace(" ","");
		if (gradename!="" && datepicker!="" && gradea!=""){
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
<p class="title_top_content">Grade Salary</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaygradea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong><span class="asADS">Grade Name</span></strong></td>
        <td width="786">
        <input name="gradename" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="gradename" value="<?php echo $gradename; ?>"  <?php echo $readonly;?>/>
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
        <td height="27"><strong>Grade Amount Start</strong></td>
        <td>        
		<input name='gradea' type='text' id="gradea" onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $gradea;?>">
        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		
		<strong>Grade Amount End</strong>
		
		<input name="gradeb" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="gradeb" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $gradeb; ?>" size="17" maxlength="25">
        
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
        <td height="27" scope="row"><strong>Default Salary</strong></td>
        <td><select class="textbox" name="def_sal">
          <?php
	  	$def_sal=array(0 => "No","Yes");
		for ($i=0;$i<=1;$i++){
			$ya=($def_salry==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$def_sal[$i]."</option>";
		}
	  ?>
        </select class="textbox">
		<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;If salary employee NULL, then using this (YES) with value amount Lower</span>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistgradea.php'">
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

