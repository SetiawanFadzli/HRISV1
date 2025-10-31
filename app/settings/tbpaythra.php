
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaylistthra.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$hal="Payroll THR";
	$grpmenuaccessa=$_GET['id'];
	
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/
		
	$lastnumber = 35;  //depand on number of field array
	$lastnumber2 = 15;  //depand on number of field array
	

	$thrgrp	=getMyCookies("thrgrp");	
	$datepay =getMyCookies("datepay");

	if ($_GET['action']=="changelist" || $_GET['action']=="changelist2" || ($thrgrp!="")) {
		$grpmenuaccessa=$thrgrp;
		
		$datepicker=$datepay;
		
		$query="select * from `tbpaythra` where `idx`='$grpmenuaccessa'";		
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if($r){
			$grpmenuaccessa=$r['thrgrp'];
			$datepicker=$r['datepay'];
			$strdesc=$r['strdesc'];
			$grpleveltrka=$r['leveltrk'];
			for($i=1;$i<=$lastnumber;$i++){
				$thr[$i]=substr($r['thrarr'],$i-1,1);
				$desc[$i]=$r['desc'.$i];
			}
		}

		
		$slip=$r['separate_slip'];
		// insert variable from table multi thr
		$sqlf="select * from `tbpaymultithra` where `idx_thr`='".getMyCookies("thrgrp")."'";
		// echo $sqlf;
		$mysql=sql_query($sqlf);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		
		if($r){
			$fixthr=$r['fixthr'];
			$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
			for($i=1;$i<=$lastnumber2;$i++){
				$datefr[$i]=$r['fromdate'.$i];
				$datetl[$i]=$r['enddate'.$i];
				$multi[$i]=$r['multiply'.$i];
			}
		}
		
	}else{		
		$grpmenuaccessa=$_POST['grpmenuaccessa'];
		$strdesc=$_POST['strdesc'];
		$grpleveltrka=$_POST['grpleveltrka'];
		
		$datepicker=$_POST['datepicker'];
		$fixthr=($_POST['fixthr']=="on")?"c":"u";
		$fixamount=$_POST['fixamount'];
		for($i=1;$i<=$lastnumber;$i++){
			$thr[$i]=($_POST["thr$i"]=="on")?"c":"u";
			$desc[$i]=$_POST['desc'.$i];
		}
		for($i=1;$i<=$lastnumber2;$i++){
			$datefr[$i]=$_POST['datefr'.$i];
			$datetl[$i]=$_POST['datetl'.$i];
			$multi[$i]=$_POST['multi'.$i];
		}
		$slip=$_POST['slip'];
	}
	
	if($_GET['action']=="change"){
		$grpmenuaccessa=$_POST['grpmenuaccessa'];
		$strdesc=$_POST['strdesc'];
		$grpleveltrka=$_POST['grpleveltrka'];
		// echo "ce ".$grpleveltrka;
		$datepicker=$_POST['datepicker'];
		$fixthr=($_POST['fixthr']=="on")?"c":"u";
		$fixamount=$_POST['fixamount'];
		for($i=1;$i<=$lastnumber;$i++){
			$thr[$i]=($_POST["thr$i"]=="on")?"c":"u";
			$desc[$i]=$_POST['desc'.$i];
		}
		for($i=1;$i<=$lastnumber2;$i++){
			$datefr[$i]=$_POST['datefr'.$i];
			$datetl[$i]=$_POST['datetl'.$i];
			$multi[$i]=$_POST['multi'.$i];
		}
		$slip=$_POST['slip'];
	}
	
	if ($_POST["save"])save();
	if ($_POST["clear"])clear();
	if ($_POST["delete"]){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		
	}

	function save(){
		global $grpmenuaccessa;global $strdesc;global $desc;global $grpleveltrka;global $thr;global $thrarr;global $lastnumber;
		global $lastnumber2;global $datepicker;global $datefr;global $datetl;global $multi;global $fixthr;global $fixamount;
		global $msg;global $now;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $slip;
		
		$thrarr="";
		for($i=1;$i<=$lastnumber;$i++){
			$thrarr.=$thr[$i];
		}
			
		$amnt="";
		$amnts=explode(",", $fixamount);
		for($i=0;$i<count($amnts);$i++){
			$amnt.=$amnts[$i];
		}
		$fixamount=encrypt($amnt);
			
		$sqlquery="SELECT * FROM `tbpaythra` WHERE  `tbpaythra`.`idx` ='".getMyCookies("thrgrp")."'";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$IDX=date("YmdHis");
				$sqlquery="insert into `tbpaythra` (`thrgrp`, `datepay`, `strdesc`, `thrarr`, ";
				for ($i=1;$i<=$lastnumber;$i++){
					$sqlquery.="`desc".$i."`, ";
				}
				$sqlquery.="`updated`, `username`,`separate_slip`,`idx`) values ('$grpmenuaccessa', '$datepicker'";
				$sqlquery.=", '$strdesc', '$thrarr'";
				for($i=1;$i<=$lastnumber;$i++){
					$sqlquery.=", '".$desc[$i]."'";
				}
				$sqlquery.=", '$now', '$keico_username','$slip','$IDX')";	
				
				// Save to table Multi thr
				$sqlquery2="insert into `tbpaymultithra`";
				$sqlquery2.=" values ('$grpmenuaccessa', '$datepicker', '$fixthr', '$fixamount'";
				for($i=1;$i<=$lastnumber2;$i++){
					$sqlquery2.=", '".$datefr[$i]."'";
				}	
				
				for($i=1;$i<=$lastnumber2;$i++){
					$sqlquery2.=", '".$datetl[$i]."'";
				}	
					
				for($i=1;$i<=$lastnumber2;$i++){
					$sqlquery2.=", '".$multi[$i]."'";
				}	
				$sqlquery2.=",'$now','$keico_username', '$IDX')";//,'$slip')";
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
				$sqlquery="update `tbpaythra` set `thrgrp`='$grpmenuaccessa', `datepay`='$datepicker', ";
				$sqlquery.="`strdesc`='$strdesc', `thrarr`='$thrarr'";
				
				for($i=1;$i<=$lastnumber;$i++){
					if (!empty($desc[$i])){
						$sqlquery.=", `desc".$i."`='".$desc[$i]."'";
					}
				}
				
				$sqlquery.=", `updated`='$now', `username`='$keico_username',`separate_slip`='$slip' where `idx`";
				$sqlquery.="='".getMyCookies("thrgrp")."'";
					
				// Save to table Multi thr
				$sqlquery2="update `tbpaymultithra` set `thrgrp`='$grpmenuaccessa', `datepay`='$datepicker', `fixthr`='$fixthr', ";
				$sqlquery2.="`fixamount`='$fixamount'";
					
				for($i=1;$i<=$lastnumber2;$i++){
					$sqlquery2.=", `fromdate".$i."`='".$datefr[$i]."', `enddate".$i."`='".$datetl[$i]."', `multiply".$i."`='".$multi[$i]."'";
				}
				$sqlquery2.=", `updated`='$now', `username`='$keico_username' where `idx_thr`";
				$sqlquery2.="='".getMyCookies("thrgrp")."'";				
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
			
		$fixamount=number_format(floatval($amnt), 0, ".", ",");
		
		
		$mysql=sql_query($sqlquery);
		$mysql2=sql_query($sqlquery2);
		if ($mysql && $mysql2){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $grpmenuaccessa);
				}else{
					Log_User("Update", $hal, $grpmenuaccessa." | ".$datepicker);
				}
				echo "<script language='javascript'>alert('Save process success..');document.location.href='settings.php?menu=tbpaylistthra.php'</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
		}
	}
	
	
	
	function clear(){
		global $grpleveltrka;global $grpmenuaccessa;global $strdesc;global $desc;global $thr;global $datefr;global $datetl;		
		global $multi;global $msg;global $fixamount;global $fixthr;global $msg;global $lastnumber;global $lastnumber2;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$grpleveltrka="";$strdesc="";$desc="";$fixamount="";
		$fixthr="u";$msg="";
		
		for($i=1;$i<=$lastnumber;$i++){
			$thr[$i]="u";
		}
		
		for($i=1;$i<=$lastnumber2;$i++){
			$datefr[$i]="";
			$datetl[$i]="";
			$multi[$i]="";
		}
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
function URLSubmit(){
	document.frmTHR.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaythra.php&action=changelist';
	document.frmTHR.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var group2=document.getElementById('grpleveltrka').value;
	if (group.replace(" ","")!="" && group2.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker');
		}else{
			return false;
		}
	}else{
		if (group.replace(" ","")==""){
			alert('THR group empty..');
			return false;
		}else if (group2.replace(" ","")==""){
			alert('Level transaction empty..');
			return false;
		}
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}

function keynumbers(e){
	var unicode=e.charCode? e.charCode : e.keyCode
	if (unicode!=8){ if (unicode<48||unicode>57) return false }
}
</script>
    
<body onLoad="<?php echo $event_clear;?>">
<p class="title_top_content">THR Table</p>
        <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaythra.php&action=change" name="frmTHR">
          <div style="border:1px solid #CCC; width:850px; overflow:auto">
            <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" class="title_in_box1">THR Table Information</td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="113" height="27"><strong>THR Group</strong></td>
      <td width="723">
		<?php
			if(getMyCookies("thrgrp")<>""){
				$readonly="readonly";
			}else{
				$readonly="";
			}
		?>
		<input <?php echo $readonly;?> name="grpmenuaccessa" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="grpmenuaccessa" value="<?php echo $grpmenuaccessa; ?>" size="34"/>        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      
      
        </td>
    </tr>
    <tr>
      <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
      <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
    </tr>
    <tr>
      <td><strong>Date</strong></td>
      <td>
				 <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				
     
      (Working Periode)
	  </td>
    </tr>
	
	
    <tr>
      <td colspan="2" style="padding:0">
	  <table width="100%">
        <tr>
        
          <td width="63%" valign="top" style="padding:0;"><table width=100% border=0>
            <tr>
              <td width=20% height=10 class='style5'></td>
              <td width=80% ></td>
            </tr>
            <tr>
              <td width=20% height=25 valign='bottom' class="style5"><?php if(strtolower($fixthr)=="c"){$ya="checked";}else{$ya="";}?>
                <input name='fixthr' type='checkbox' <?php echo $ya;?>>
                &nbsp;<strong>&nbsp;Fixed THR </strong></td>
              <td width=80%></td>
            </tr>
			
            <tr>
              <td width=20% height="35" valign="top" class="style5" align="right">&nbsp;&nbsp;&nbsp;&nbsp;<strong>&nbsp;&nbsp;Amount</strong></td>
              <td width=80% valign="top">
              <input name='fixamount' type='text' maxlength='11' value="<?php echo $fixamount;?>" onKeyPress="return CurrencyValue(event);">
              </td>
            </tr>
          </table></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td colspan="2">
      <table width="600" align="left">
      <tr>
       
          <td width="54%" valign="top" align="left" class="style5"><table width="60%" border="0" cellpadding="1" cellspacing="1">
            <tr>
              <td align="left" valign="top" class="style5"><table width="295" border="1" cellpadding="2" cellspacing="0">
                <tr bgcolor='#DBDBFD'>
                  <td width="34" height="25" style="padding:0; text-align:center">No</td>
                  <td width="78" style="padding:0; text-align:center">Month</td>
                  <td width="79" style="padding:0; text-align:center">Month</td>
                  <td width="78" style="padding:0; text-align:center">Multiply ( p=proportional calculating )</td> 
                </tr>
                <?php
					$lastnumber2=7;
           for ($i=1;$i<=$lastnumber2;$i++){
        ?>
                <tr>
                  <td height="30"><?php echo $i;?></td>
                  <td style="padding:0; text-align:center"><input name="datefr<?php echo $i;?>" id="datefr<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $datefr[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="4"></td>
                  <td style="padding:0; text-align:center"><input name="datetl<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $datetl[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="4"></td>
                  <td style="padding:0; text-align:center"><input name="multi<?php echo $i;?>" type="text"  value="<?php echo $multi[$i];?>" size="7" maxlength="5" ></td>
                </tr>
                <?php
		  }
		?>
              </table></td>
            </tr>
          </table></td>
		  
        </tr>
      </table></td>
	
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
			<?php if($fnmu=='c'){ ?>
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?>  onClick="return saveClick();">
		  <?php
			}
		  ?>
          <!--<input type="submit" name="delete" class="button_delete" id="delete" value="Delete" <?php echo $del;?>  onClick="return deleteClick();">-->
          <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistthra.php'">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br />
            <br />
            &nbsp;&nbsp;&nbsp;* = Required</span></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>
