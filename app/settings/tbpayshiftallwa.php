<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylistshiftallwa.php";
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
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistshiftallwa.php");exit();}
	$readonly='';
	$disabled='';
	$shift1='';
	$shift2='';
	$shift3='';
	
	if($_POST["save"]){
		$grpname=$_POST['grpname'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		$arrshift1=$_POST['empidshift1'];	
		$ket=is_array($arrshift1) ? 'Array' : 'NonArray';		
		if ($ket=="Array") {	
			$jumlahc=count($arrshift1);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($arrshift1[$i])) {	
					list($nid,$names)=explode("=>",$arrshift1[$i]);
					$shift1.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$shift1=substr($shift1,0,strlen($shift1)-1);
			}
		}else{			
			$arrshift1=$_POST['empidshift1'];	
			list($nid,$names)=explode(" ",$arrshift1);
			$shift1=$nid;
		}
		
		$arrshift2=$_POST['empidshift2'];	
		// $ket=is_array($arrshift1) ? 'Array' : 'NonArray';		
		$ket=is_array($arrshift2) ? 'Array' : 'NonArray';		
		if ($ket=="Array") {	
			$jumlahc=count($arrshift2);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($arrshift2[$i])) {	
					list($nid,$names)=explode("=>",$arrshift2[$i]);
					$shift2.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$shift2=substr($shift2,0,strlen($shift2)-1);
			}
		}else{			
			$arrshift2=$_POST['empidshift2'];	
			list($nid,$names)=explode(" ",$arrshift2);
			$shift2=$nid;
		}
		
		$arrshift3=$_POST['empidshift3'];	
		// $ket=is_array($arrshift1) ? 'Array' : 'NonArray';		
		$ket=is_array($arrshift3) ? 'Array' : 'NonArray';		
		if ($ket=="Array") {	
			$jumlahc=count($arrshift3);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($arrshift3[$i])) {	
					list($nid,$names)=explode("=>",$arrshift3[$i]);
					$shift3.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$shift3=substr($shift3,0,strlen($shift3)-1);
			}
		}else{			
			$arrshift3=$_POST['empidshift3'];	
			list($nid,$names)=explode(" ",$arrshift3);
			$shift3=$nid;
		}
		
		// echo "91 =>".$shift1."<br/>";
		// echo "92 =>".$shift2."<br/>";
		// echo "93 =>".$shift3."<br/>";
		// exit;
		
		
		$ammount1=$_POST['ammount1'];
		$ammount2=$_POST['ammount2'];
		$ammount3=$_POST['ammount3'];
		$descr=$_POST['descr'];		
		save();
		
	}else{//edit ini
		if (empty($comid)){
			$comid = getMyCookies("grpname");
		}
		
		// echo "110 ".$comid."<br/>";
		$sqlquery="SELECT * FROM `tbpayshift` WHERE `shiftpaygrp`='$comid'";
		// echo $sqlquery."<br/>";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){		
			$readonly='readonly';
			// $disabled='disabled';
			
			$grpname=$data['shiftpaygrp'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
			$pembagi=$data['pembagi'];
			$ammount=number_format(floatval(($data['fixamount'])), 0, ".", ",");
			$readatt=$data['read_att'];
			
			$data['shift1']=",".$data['shift1'];
			$shift1=explode(",",$data['shift1']);
			$ammount1=$data['fixamount1'];
			
			$data['shift2']=",".$data['shift2'];
			$shift2=explode(",",$data['shift2']);
			$ammount2=$data['fixamount2'];
			
			$data['shift3']=",".$data['shift3'];
			$shift3=explode(",",$data['shift3']);
			$ammount3=$data['fixamount3'];
			
			
			$descr=$data['descr'];
		}
		// echo "asda<br>";
		// print_r($shift1);
		// echo "128 =>".array_search("1A",$shift1);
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
		global $shift1;
		global $shift2;
		global $shift3;
		global $ammount1;
		global $ammount2;
		global $ammount3;
		
	    
		$fixamounts=explode(",", $ammount);
		$ammount="";
		for($i=0;$i<count($fixamounts);$i++){
			$ammount.=$fixamounts[$i];
		}
		
		// echo "161 =>".getMyCookies("grpname")."<br/>";
		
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
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistshiftallwa.php';</script>";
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
		global $shift1;
		global $shift2;
		global $shift3;
		global $ammount1;
		global $ammount2;
		global $ammount3;
		
		
		$query="INSERT INTO `tbpayshift` (`shiftpaygrp`, `datefr`,`datetl`, `shift1`,`fixamount1`, `shift2`,`fixamount2`,`shift3`,`fixamount3`,`descr`,`updated`,`username`) ";
		$query.="VALUES ('$grpname','$datepicker','$datepicker2','$shift1','$ammount1', '$shift2', '$ammount2', '$shift3', '$ammount3','$descr','$keico_username', '".date('Y-m-d H:i:s')."')";
	
		// echo "229 =>".$query."<br/>";
		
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
		global $shift1;
		global $shift2;
		global $shift3;
		global $ammount1;
		global $ammount2;
		global $ammount3;
		
		
		$query="UPDATE `tbpayshift` set `datefr`='$datepicker',`datetl`='$datepicker2', `shift1`='$shift1', `fixamount1`='$ammount1', `shift2`='$shift2',`fixamount2`='$ammount2',`shift3`='$shift3',`fixamount3`='$ammount3',`descr`='$descr' where `shiftpaygrp`='$comid'";
		
		
	}
	
	
?>
<html>
<head>
<title>Payroll -> Shift Allowance</title>
<?php echo $grabber; ?>
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>
<script language="javascript">
	function maxLengthCheck(object) {
		if (object.value.length > object.maxLength){
		  object.value = object.value.slice(0, object.maxLength)
		}
	}
	
	$(function() {
		$(".select2").select2();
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
<p class="title_top_content">Shift Allowance</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayshiftallwa.php">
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
        <input name="grpname" type="text" onkeyup='CleanSpecialChar(this.value,this);' oninput="maxLengthCheck(this)" maxlength="50"  id="grpname" value="<?php echo $grpname; ?>" <?php echo $readonly;?>/>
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
		<td width="136" height="25"><strong>Shift 1</strong></td>
		<td>
			<?php
				$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`),`tbtshifta`.`shiftin`,`tbtshifta`.`shiftout` FROM `tbtshifta` where shiftworktype='work' and shiftday='eve' order by shiftworkname asc";				
				$Rquery=sql_query($sqlquery);
			?>
			<select name="empidshift1[]" id="empidshift1[]" class="form-control select2" multiple="multiple" data-placeholder="Select Multiple Shift" style="width: 80%;" >
			<?php while($r=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			?>	
			  <option <?php if(array_search($r['shiftworkname'],$shift1)){echo "selected='selected'";}?>><?php echo $r['shiftworkname']."=>[".$r['shiftin']." - ".$r['shiftout']."]";?></option>
		  <?php } ?>
			</select>
		</td>
	  </tr>
	   <tr>
        <td height="27"><strong>Amount Shift 1 (Rp.)</strong></td>
        <td>
        <input name="ammount1" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ammount1" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $ammount1; ?>" size="17" maxlength="25">        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
	  <tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr>
	  <tr>
		<td width="136" height="25"><strong>Shift 2</strong></td>
		<td>
			<?php
				$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`),`tbtshifta`.`shiftin`,`tbtshifta`.`shiftout` FROM `tbtshifta` where shiftworktype='work' and shiftday='eve' order by shiftworkname asc";				
				$Rquery=sql_query($sqlquery);
			?>
			<select name="empidshift2[]" id="empidshift2[]" class="form-control select2" multiple="multiple" data-placeholder="Select Multiple Shift" style="width: 80%;" >
			<?php while($r=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			?>	
			  <option <?php if(array_search($r['shiftworkname'],$shift2)){echo "selected='selected'";}?>><?php echo $r['shiftworkname']."=>[".$r['shiftin']." - ".$r['shiftout']."]";?></option>
		  <?php } ?>
			</select>
		</td>
	  </tr>
	   <tr>
        <td height="27"><strong>Amount Shift 2 (Rp.)</strong></td>
        <td>
        <input name="ammount2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ammount2" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $ammount2; ?>" size="17" maxlength="25">        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
	  
	  <tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr><tr></tr>
	  <tr>
		<td width="136" height="25"><strong>Shift 3</strong></td>
		<td>
			<?php
				$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`),`tbtshifta`.`shiftin`,`tbtshifta`.`shiftout` FROM `tbtshifta` where shiftworktype='work' and shiftday='eve' order by shiftworkname asc";				
				$Rquery=sql_query($sqlquery);
			?>
			<select name="empidshift3[]" id="empidshift3[]" class="form-control select2" multiple="multiple" data-placeholder="Select Multiple Shift" style="width: 80%;" >
			<?php while($r=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			?>	
			  <option <?php if(array_search($r['shiftworkname'],$shift3)){echo "selected='selected'";}?>><?php echo $r['shiftworkname']."=>[".$r['shiftin']." - ".$r['shiftout']."]";?></option>
		  <?php } ?>
			</select>
		</td>
	  </tr>
	   <tr>
        <td height="27"><strong>Amount Shift 3 (Rp.)</strong></td>
        <td>
        <input name="ammount3" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ammount3" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $ammount3; ?>" size="17" maxlength="25">        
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
			<?php
			}
			?>
            <!--<input type="submit" name="reload" class="button_other" value="Reload">-->
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistshiftallwa.php'">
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

