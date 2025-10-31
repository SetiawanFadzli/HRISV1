<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}

	
	
	$valuemenu="tbtlisttitlea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019

	$hal="Table Level";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlisttitlea.php");exit();}
	//echo $_POST['titlename']." - ".$_POST['keyname']."<br/>";
	
	if(!isset($_POST["save"])){
		$_POST["save"]="";
	}
	
	if ($_POST["save"]){
		$titleid=$_POST['titleid'];
		$titlename=$_POST['titlename'];
		$keyname=$_POST['keyname'];
		//echo $titlename." - ".$keyname."<br/>";
		
		
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{
			save();
		}
	}else{
		$titleid = getMyCookies("titleidatts");
		$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$titlename=$data['titlename'];
			$keyname=$data['titlename'];
		}
	}

	
	function save() {
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $uri;global $keyid; global $keyname;
	
		if (getMyCookies("titleidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("titleidatts");
				if(strtolower($keyid) != strtolower($titleid)) {
					cekID($titleid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Level ID has used by another Level in list..');</script>";
						$msg="Save process fail.. level ID has used by another Level in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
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
				cekID($titleid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Level ID has used by another Level in list..');</script>";
					$msg="Save process fail.. Level ID has used by another Level in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		// echo "s ".$query."<br>";exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			// deleteROW2($keyid);
			// insertROW2();
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $titleid);
				}else{
					Log_User("Update", $hal, getMyCookies("titleidatts")." => ".$titleid);
					
					$keyid = getMyCookies("titleidatts");
					
					$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$keyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
						$keyname=$data['titlename'];
					}
					
					$query="update `tbempinfa` set `titleid` = '".$titleid.",".$titlename."' where `titleid` = '$keyid,$keyname'";
					//echo $query;
					sql_query($query);
					
					$query="update `tbttitlea` set `titleid` = '".$titleid."', `titlename`='".$titlename."' ";
					$query.="where `titleid` = '$keyid,$keyname' ";
					//echo $query;
					sql_query($query);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlisttitlea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `updated`, `username`) ";
		$query.="VALUES ('$titleid', '$titlename', '$now', '$keico_username')";

	}
	
	function deleteROW($id){
		$query="delete from `tbttitlea` where `titleid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbttitlea` where `titleid` = '$id'";
		$sql=sql_query($Rquery);
		$num=sql_num_rows($sql);
	}
	
	function insertROW2(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $updated;global $keyname;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $companyid;
		
		$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `updated`, `username`) VALUES ('$titleid', '$titlename', '$now', '$keico_username')";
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
<title>Organization -> Level</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var titleid=frm.titleid.value.replace(" ","");
		var titlename=frm.titlename.value.replace(" ","");
		if (titleid!="" || titlename!=""){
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
<p class="title_top_content">Level</p>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbtlevel.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
	<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Level Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Level ID</strong></td>
		<?php
			if(isset($_GET['action'])){
				if($_GET['action']=="edit"){
					$readon="Readonly='readonly'";
				}else{
					$readon="";
				}
			}
			
			if(!isset($readon)){
				$readon="";
			}
		?>
        <td width="786"><input <?php echo $readon;?> type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="8" name="titleid" value="<?php echo $titleid; ?>"/><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Level Name</strong></td>
		<?php
			if(!isset($titlename)){
				$titlename="";
			}
		?>
        <td><input name="titlename" type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="50" id="titlename" value="<?php echo $titlename; ?>" size="50">
        	<input type="hidden" name="keyname" value="<?php echo $keyname; ?>">          
        	<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
</div>
	<div style="clear:both; height:10px;"></div>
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
            <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" >
			<?php } ?>
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlisttitlea.php'" class="button_delete">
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

