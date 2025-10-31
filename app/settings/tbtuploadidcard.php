
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistuploadidcard.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	$hal="Employee External";
	
	//if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistuploadidcard.php");exit();}
	
	//$username=getMyCookies("keico_username");
	
	if ($_POST["save"]){
		$id=$_POST['id'];
		$category=$_POST['category'];
		$formname=$_POST['formname'];
		$categoryname=$_POST['categoryname'];
		$descr=$_POST['descr'];
		$attach=$_POST['up_attach_hidden'];

		save();
	}else{
		$id = $_GET["id"];//getMyCookies("id");
		$sqlquery="SELECT * FROM `tbtuploadidcard` WHERE `id`='$id'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$id=$data['id'];
			$formname=$data['formname'];
			$category=$data['categoryname'];
			$attach=$data['attach'];
			$descr=$data['descr'];
			//$up_attach_hidden=$attach;
			//echo "38 ".$attach."<br/";exit;
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $id;global $category;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $file_name; global $formname; global $attach;
		
		if ($id!=""){ 			
			/*
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			*/
			$authorized=1;
			
			$file_name = $_FILES['doc']['name'];
			$tmp_name  = $_FILES['doc']['tmp_name'];
			$file_size = $_FILES['doc']['size'];
			$file_type = $_FILES['doc']['type'];
			
			$file_content="";
			$filesave=", ";
			
			if (!empty($file_name)){
				$destination="image/form/".$file_name;
				$new=$destination;
				$temp=@move_uploaded_file($tmp_name, $new);
			}
			// exit;
			
			if($file_name==""){
				$attach=$attach;
			}else{
				$attach=$file_name;
			}
		
			if ($authorized==1){
				$keyid=$id;
				cekID($id);
				if($num > 1) {
					echo "<script language='javascript'>alert('ID Card has used by another in list..');</script>";
					$msg="Save process fail.. ID card has used by another in list..";
				}else{
					updateRow($keyid);
				
				}
								
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{ 
			$file_name = $_FILES['doc']['name'];
			$tmp_name  = $_FILES['doc']['tmp_name'];
			$file_size = $_FILES['doc']['size'];
			$file_type = $_FILES['doc']['type'];
			
			$file_content="";
			$filesave=", ";
			
			if (!empty($file_name)){
				$destination="image/form/".$file_name;
				$new=$destination;
				$temp=@move_uploaded_file($tmp_name, $new);
			}
			
			/*
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			*/
			$authorized=1;
			if ($authorized==1){
				cekID($id);
				if($num > 0) {
					echo "<script language='javascript'>alert('ID Card has used by another in list..');</script>";
					$msg="Save process fail.. ID Card has used by another in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		//echo "131 ".$query."<br/>";exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $id);
				}else{
					Log_User("Update", $hal, getMyCookies("tbtuploadidcards")." => ".$id);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistuploadidcard.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $id; global $category; global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $file_name;
		global $formname;
		
		if($file_name<>""){
			$query="INSERT INTO `tbtuploadidcard` (`categoryname`, `formname`, `attach`, `descr`, `updated`, `username`) ";
			$query.="VALUES ('$category', '$formname', '$file_name', '$descr', '".date("Y-m-d")."', '$username')";
		}else{
			echo "<script language='javascript'>alert('Required is empty..');window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistuploadidcard.php';</script>";
		}
	}
	
	function updateRow($id){
		global $category; global $formname; global $attach; global $descr;
		$query="UPDATE `tbtuploadidcard` SET `categoryname`='$category', `formname`='$formname', `attach`='$attach', `descr`='$descr' where `id` = '$id'";
		//echo "160 ".$query."<br/>";exit;
		sql_query($query);
	}
	
	
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtuploadidcard` where `id` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Employee -&gt; Attachment Upload</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var id=frm.id.value.replace(" ","");
		var formname=frm.formname.value.replace(" ","");
		if (id!="" || formname!=""){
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
<p class="title_top_content">Upload Template Form</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtuploadidcard.php" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto" >
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Upload Template Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <tr style="display:none">
		<td height="27" valign="top"><strong>ID</strong></td>
		<td>
			<input type="text" name="id" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" value="<?php echo $id;?>"/>
		</td>
	  </tr>
      <tr>
        <td height="27" valign="top"><strong>Template Name</strong></td>
        <td>     
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="formname" value="<?php echo $formname;?>"/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr style="display:none">
        <td height="27" valign="top"><strong>Category</strong></td>
        <td>
			<select name="category">
			<option>ID Card</option>
		
			</select><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Template</strong></td>
        <td><input type="file" name="doc"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			<input type="hidden" name="up_attach_hidden" value="<?php echo $attach;?>"/>
		</td>
      </tr>
	  <tr>
		<td height="27" valign="top"><strong>Description</strong></td>
		<td><textarea name="descr" onkeyup='CleanSpecialChar(this.value,this);'><?php echo $descr;?></textarea></td>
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
            <!--<input type="submit" name="reload" class="button_other" value="Reload">-->
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistuploadidcard.php'">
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

