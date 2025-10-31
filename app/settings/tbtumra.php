<?php  //header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistcurrencya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Currency";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcurrencya.php");exit();}
	
	if ($_POST["save"]){
		$grpname=$_POST['grpname'];
		$amount=$_POST['amount'];
		$dt1=$_POST['datepicker'];
		$dt2=$_POST['datepicker2'];		
		
		
		save();
	}else{
		$currid = getMyCookies("curridatts");
		$datepicker = $_GET['dt1'];
		$datepicker2 = $_GET['dt2'];
		$dt1 = $_GET['dt1'];
		$dt2 = $_GET['dt2'];
		$sqlquery="SELECT * FROM `tbumra` WHERE `id`='$currid'";
		echo "34  =>".$sqlquery."<br/>";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$grpname=$data['grpname'];
			$amount=$data['amount'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
		}
	}
	
	function save(){
		global $keico_username;global $now;global $msg;global $currid;global $currname;global $currvalue;global $updated;
		global $keico_username;global $datepicker;global $datepicker2;global $conversi;global $simbol;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $dt1;global $dt2; global $grpname; global $amount;
		
		echo "49 =>".getMyCookies("curridatts")."<br/>";
		exit;
		
		if (getMyCookies("curridatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$num=0;
				
				
				// if(strtolower($currid) != strtolower(getMyCookies("curridatts")) || $dt1 != $datepicker || $dt2 != $datepicker2){
					
				$query="select * from `tbtumra` where `grpname`='$grpname'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				
				
				if($num > 0){
					// echo "<script language='javascript'>alert('Duplicate data..');</script>";
					// $msg="Save process fail.. Duplicate data..";
					$query="INSERT INTO `tbtumra` (`grpname`, `amount`, `datefr`, `datetl`, `updated`, `username`)";
					$query.=" VALUES ('$grpname', '$amount', '$dt1', '$dt2', '$now', ";
					$query.="'$keico_username')";  

					
					$aktif=1;
				}else{
					$query="UPDATE `tbtumra` SET `grpname`='$grpname', `amount`='$amount', `datefr`='$dt1', `datetl`='$dt2', ";
					$query.="`updated`='$now', `username`='$keico_username' ";
					$query.="WHERE `id` = '".getMyCookies("curridatts")."'";
					$aktif=1;
				}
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
				$query="select * from `tbtcurrencya` where `currid`='$currid' and `currname`='$currname' and ";
				$query.="`simbol`='$simbol' and `conversi`='$conversi' and `currvalue`='$currvalue' and `datefr`='$datepicker' ";
				$query.="and `datetl`='$datepicker2'";
				
				
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$query="INSERT INTO `tbumra` (`grpname`, `amount`, `datefr`, `datetl`, `updated`, `username`)";
					$query.=" VALUES ('$grpname', '$amount', '$dt1', '$dt2', '$now', ";
					$query.="'$keico_username')";    
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$conversi=number_format($conversi, 0, ".", ",");
		$currvalue=number_format($currvalue, 0, ".", ",");
		
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $currid."-".$datepicker."-".$datepicker2);
				}else{
					Log_User("Update", $hal, getMyCookies("curridatts")."-".$dt1."-".$dt2." => ".$currid."-".$datepicker."-".$datepicker2);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistcurrencya.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), 01, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, substr($datepicker, 8, 2) - 1, date("Y")));}
?>
<html>
<head>
<title>Table -> Currency</title>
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
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value >= document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var currid=frm.currid.value.replace(" ","");
		var currname=frm.currname.value.replace(" ","");
		if (currid!="" && currname!=""){
			if(confirm("Do yo want to save data ?")){
				return cekDate('datepicker', 'datepicker2');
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
<p class="title_top_content">UMR</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtumra.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">UMR</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Group Name</strong></td>
        <td width="786">
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="grpname" value="<?php echo $grpname; ?>"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
			</span>
		</td>
      </tr>
      <tr>
        <td height="27"><strong>Amount</strong></td>
        <td>
			<input name="amount" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $amount; ?>" maxlength="32" size="32">          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
        </span></td>
      </tr>
      <tr>
        <td height="27"><strong>Start Date</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        </td>
      </tr>
      <tr>
        <td height="27"><strong>End Date</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcurrencya.php'">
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

