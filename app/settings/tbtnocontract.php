
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistnocontract.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));

	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];

	$hal="Table Last Number Contract";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistnocontract.php");exit();}
	
	if ($_POST["save"]){
		$nolast=$_POST['nolast'];
		$noyear=$_POST['noyear'];
		$descr=$_POST['descr'];
		$empcatid=$_POST['empcatid'];
		save();
	}else{
		// $nolast = getMyCookies("nolastatts");
		$noyear = getMyCookies("yearatts");
		$empcatid = getMyCookies("catatts");
		// echo $nolast."<br/>";
		$sqlquery="SELECT * FROM `tbtnocontract` WHERE `noyear`='$noyear' AND `empcatid`='$empcatid'";
		//echo "30 ".$sqlquery."<br/>";		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
		$nolast=$data['nolast'];
		$descr=$data['descr'];		
		//echo "32 no ".$nolast." - ".$noyear."<br/>";//exit;
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $nolast;global $noyear;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $empcatid;
		//echo "37 no ".$nolast." - ".$noyear."<br/>";exit;
		
		if ($nolast !="" && $noyear !=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$str="SELECT * FROM `tbtnocontract` WHERE `noyear`='$noyear' AND `empcatid`='$empcatid'";
				//echo "53 ".$str."<br/>";exit;
				$qry=sql_query($str);
				$r=sql_fetch_array($qry,MYSQLI_ASSOC);
				if($r){
					$query="UPDATE `tbtnocontract` set `nolast` = '$nolast',`descr` = '$descr',
					`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username' ";				
					$query.=" WHERE `noyear` = '$noyear' AND `empcatid`='$empcatid'";
					
					//echo "61 ".$query."<br/>";exit;
				}else{
					$query="INSERT INTO `tbtnocontract` (`nolast`, `noyear`, `descr`, `updated`, `username`,`empcatid`) VALUES 
					('$nolast', '$noyear', '$descr', '".date('Y-m-d H:m:s')."', '$keico_username', '$empcatid')";
					
					//echo "67 ".$query."<br/>";exit;					
				}
				
				$aktif=1;
				
				$hasil=sql_query($query);
				if ($hasil)  { 
					if(empty($msg)){
						if($aktif==0){
							Log_User("Add", $hal, $nolast);
						}else{
							Log_User("Update", $hal, getMyCookies("nolastatts")." => ".$nolast);
						}
						
						echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistnocontract.php';</script>";
					}
				}else{
					if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
				}
				
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
			
		}
		
	}
	
	if($noyear==""){
		$noyear=date('Y');
	}
		
?>
<html>
<head>
<title>Table -&gt; Number Last Contract</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var nolast=frm.nolast.value.replace(" ","");
		var noyear=frm.descr.value.replace(" ","");
		if (nolast!="" || noyear!=""){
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
<p class="title_top_content">Number Last Contract</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtnocontract.php">
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="2" class="title_in_box1">Number Last Contract Information</td>
			</tr>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
			<tr>
				<td width="126" height="27"><strong>Number Last</strong></td>
				<td width="786"><input name="nolast" type="number" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $nolast; ?>" style="width:80; height:30;text-align:center;font-weight:bold;"/>          
			</tr>
				<td height="27"><strong>Year</strong></td>
					<td>
						<select class="textbox" name="noyear">
						<?php
							for($i=2018;$i<=date("Y") + 1;$i++){
								if($i==$noyear) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						  ?>
						</select class="textbox">
					</td>
			<tr>
			</tr>
			<tr>
				<td height="27" valign="top"><strong>Description</strong></td>
				<td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
			</tr>
			<tr>
				<td height="27" ><strong>Employee Category</strong>
				<td>
					<?php list($empctid,$empctnm)=explode(",",$empcatid); ?>
					<input name="empctnm" type="empctnm"  value="<?php echo $empctnm; ?>" readonly />
					<input name="empcatid" type="textbox"  value="<?php echo $empcatid; ?>" style="display: none;"/> 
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
					<?php } ?>
					
					<input type="submit" name="reload" class="button_other" value="Reload">
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistnocontract.php'">
					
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

