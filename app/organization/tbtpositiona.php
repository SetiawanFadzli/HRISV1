<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbtlistpositiona.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));

	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	$hal="Table Position";
		
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistpositiona.php");exit();}
	
	$_POST["save"]=$_POST["save"]?? '';
	
	if ($_POST["save"]){
		$positionid=$_POST['positionid'];
		$_POST["grade"]=$_POST["grade"]?? '';

		$grade=$_POST['grade'];
		$descr=$_POST['descrposition'];
		$keyname=$_POST['keyname'];
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{
			save();
		}
	}else{
		$positionid = getMyCookies("positionidatts");
		$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$positionid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$grade=$data['grade'];
			$descr=$data['descr'];
			$keyname=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $uri;global $keyid; global $keyname;
	
		if (getMyCookies("positionidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("positionidatts");
				if(strtolower($keyid) != strtolower($positionid)) {
					cekID($positionid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Position ID has used by another position in list..');</script>";
						$msg="Save process fail.. Position ID has used by another position in list..";
					}else{
						//deleteROW($keyid);
						insertROW();
					}
				}else{					
					//deleteROW($keyid);
					insertROW();
				}
				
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
				cekID($positionid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Position ID has used by another position in list..');</script>";
					$msg="Save process fail.. Position ID has used by another position in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($query);
		if ($hasil)  { 
			//deleteROW2($keyid);
			//insertROW2();
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $positionid);
				}else{
					Log_User("Update", $hal, getMyCookies("positionidatts")." => ".$positionid);
					
					$keyid = getMyCookies("positionidatts");
					
					$query="update `tbempinfa` set `positionid` = '".$positionid.",".$descr."'";
					$query.=" ,`titleid`='".$positionid.",".$descr."' where `positionid` = '$keyid,$keyname'";
					sql_query($query);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistpositiona.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		$s="SELECT * FROM `tbtpositiona` WHERE `positionid`='$positionid'";
		$q=sql_query($s);
		$num=sql_num_rows($q);
		if ($num==0){
			$query="INSERT INTO `tbtpositiona` (`positionid`, `grade`, `descr`, `updated`, `username`) ";
			$query.="VALUES ('$positionid', '$grade', '$descr', '$now', '$keico_username')";
		}else{
			$query="UPDATE `tbtpositiona` SET `descr`='$descr', `grade`='$grade', ";
			$query.="`updated`='$now',`username`='$keico_username' ";
			$query.=" where `positionid`='$positionid'";
		}
	}
	
	function deleteROW($id){
		$query="delete from `tbtpositiona` where `positionid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtpositiona` where `positionid` = '$id'";
		$sql=sql_query($Rquery);
		$num=sql_num_rows($sql);
	}
	
	function insertROW2(){
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $companyid;
		
		$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `updated`, `username`, `companyid`, `division`, `branchfrid`, ";
		$query.="`positionid`) VALUES ('$positionid', '$descr', '$now', '$keico_username', '$companyid', '', '', '$positionid,$descr')";
		//echo $query;exit;
		sql_query($query);
	}
	
	function deleteROW2($id){
		$query="delete from `tbttitlea` where `titleid` = '$id'";
		sql_query($query);
	}	
?>

<html>
	<head>
		<title>Table -> Position</title>
		<?php echo $grabber; ?>
		<script language="javascript">	
			function tanyasave(){
				var frm=document.forms["frmTable"];
				var positionid=frm.positionid.value.replace(" ","");
				var descr=frm.descr.value.replace(" ","");
				if (positionid!="" || descr!=""){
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
		<p class="title_top_content">Position</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbtpositiona.php">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Position Information</td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Position ID</strong></td>
						<?php
							$_GET['action']=$_GET['action']?? '';
							$readon=($readon)?? '';
							$descr=($descr)?? '';
							
							if($_GET['action']=="edit"){
								$readon="Readonly='readonly'";
							}else{
								$readon="";
							}
							
						?>
						<td width="786"><input <?php echo $readon;?> type="text" onkeyup='CleanSpecialChar(this.value,this);' name="positionid" maxlength="8" value="<?php echo $positionid; ?>"/><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
					</tr>
					<tr>
						<td height="27" valign="top"><strong>Position Name</strong></td>
						<td>	
							<input name="descrposition" type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="50" id="descr" value="<?php echo $descr; ?>" size="50">
							<input type="hidden" name="keyname" value="<?php echo $keyname; ?>">          
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td></td>
						<td class="asADS">
							<?php 	if($fnmu=='c'){ ?>
										<input type="submit" name="save" value="     Save     " onClick="return tanyasave()" class="button_add" >
							<?php 	} ?>
							<input type="submit" name="reload" value="     Reload     " class="button_other">
							<input type="button" name="cancel" value="     Cancel     " onClick="window.location='<?php echo $uri; ?>?menu=tbtlistpositiona.php'" class="button_delete">
							<?php 	if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
				</table>
			</div>	
			
		</form>
	</body>
</html>

