<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistuploadforma.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Skill";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistuploadforma.php");exit();}
	
	$username=getMyCookies("keico_username");
	
	if ($_POST["save"]){
		$countfiles = count($_FILES['attach']['name']);
		for($i=0;$i<$countfiles;$i++){
			   $filename = $_FILES['attach']['name'][$i];
			   move_uploaded_file($_FILES['attach']['tmp_name'][$i],'image/picture/attachment/'.$filename);
			   save();
				
		}
		echo "<script language='javascript'>alert('Process Finish..');</script>";
		// save();
	}else{
		$id = getMyCookies("idForm");
		$sqlquery="SELECT * FROM `tbdownloadforma` WHERE `id`='$id'";
		// echo $sqlquery."<br/>";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$Id=$data['id'];
			$formname=$data['formname'];
			$category=$data['categoryname'];
			$attach=$data['attach'];
			$descr=$data['descr'];
			
		}
	}
	
	
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $skillid; global $category; global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $file_name;
		global $formname;
		
		$query="INSERT INTO `tbdownloadforma` (`categoryname`, `formname`, `attach`, `descr`, `updated`, `username`) ";
		$query.="VALUES ('$category', '$formname', '$file_name', '$descr', '".date("Y-m-d")."', '$username')";
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $sicks;global $address;global $datepicker;
		global $datepicker2;global $descr;global $sicks2;global $address2;global $date1;global $date2;global $descr2;
		global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal; global $filename;
		
		$pecah_filename=explode("_",$filename);
		$type=$pecah_filename[0];
		$empid=$pecah_filename[1];
		list($empid,$extension)=explode(".",$empid);
		
		if(!empty($sicks2) || !empty($address2) || !empty($date1) || !empty($date2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$query="UPDATE `tbempsicksa` SET updated='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`sicks`='$sicks', `address`='$address', `startdate`='$datepicker', `enddate`='$datepicker2', ";
				$query.="`descr`='$descr', `weighting`='$weight' WHERE `empid`='$empid' AND `sicks`='$sicks2' AND ";
				$query.="`startdate`='$date1' AND `enddate`='$date2'";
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
				$query="INSERT INTO `tbattacha` (`empid`, `type`, `img`, `updated`, `username`)";
				$query.=" VALUES ('$empid', '$type', '$filename', '$now', '$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		//convert_query($query);exit;
		$hasil=sql_query($query);
		$msg="";
		// exit;
		if ($hasil)  { 
			// $msg="Upload Success!";
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$startdate);
				}
			
				
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			// echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	function updateRow($id){
		global $category; global $formnamel; global $attach; global $descr;
		$query="UPDATE `tbdownloadforma` SET `categoryname`='$category', `formname`='$formname', `attach`='$attach', `descr`='$descr' where `id` = '$id'";
		sql_query($query);
	}
	
	
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtskilla` where `skillid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -&gt; Skill</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var skillid=frm.skillid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (skillid!="" || descr!=""){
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
<p class="title_top_content">Upload Form</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtuploadforma.php" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto" >
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Upload Form Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <!--<tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="skillid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $skillid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>-->
      <tr>
        <td height="27" valign="top"><strong>Attachment</strong></td>
        <td><input type="file" name="attach[]" multiple/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			<input type="hidden" name="up_attach_hidden" value="<?php echo $attach;?>"/>
		</td>
      </tr>
	  <tr>
		<td height="27" valign="top"><strong>Note</strong></td>
		<td><Strong>Format Nama File Attacment: Type_User id, &nbsp;&nbsp; Contoh : &nbsp;&nbsp; &nbsp;&nbsp; Ijazah SMA_1110001.jpg<br/><br/>
				1. Penulisan file diawali dengan nama kategori, &nbsp;&nbsp; Contoh : &nbsp;&nbsp; Ijazah, KTP, SIM, BPJS, DLL.<br/><br/>
				2. Penulisan selanjutnya sisipkan underscore "_" dan nomor UserID karyawan, &nbsp;&nbsp; Contoh : _13009001.<br/><br/>
				3. File yang disimpan berextention JPG.
			</strong>
		</td>
	  </tr>
      <tr style="display:none;">
        <td height="27"><strong>Grade</strong></td>
        <td><input name="grade" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $grade; ?>" maxlength="1" size="3" style="text-align:center" onKeyPress="return NumberOnly(event)"> 
        1-4 point</td>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistuploadforma.php'">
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

