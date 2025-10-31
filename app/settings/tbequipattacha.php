<?php 
error_reporting(0);
include "function_file/function_getsys.php";
getSystem();

if($_POST['process']){
	set_time_limit(7200);
	if(isset($_FILES['files'])){
		$errors= array();
		$n_attach_file=0;
		foreach($_FILES['files']['tmp_name'] as $key => $tmp_name ){
			$file_name = $_FILES['files']['name'][$key];
			$file_size =$_FILES['files']['size'][$key];
			$file_tmp =$_FILES['files']['tmp_name'][$key];
			$file_type=$_FILES['files']['type'][$key];				
			$n_attach_file++;
			// if($file_size > 2097152){
				// $errors[]='File size must be less than 2 MB '.$file_name;
			// }else {
				//echo $file_name;exit;
			if (!empty($file_name)){
					$attach_toolid=$_POST['attach_toolid'];
					$attachid=$_POST['attachid'];
					$pecah=explode("_",$file_name);
					// $file_name=$pecah[1];
					// $type=$pecah[0];
					// $file_name=date("YmdHis").$n_attach_file."^_^".$file_name.".jpg";
					
					
					
					// move_uploaded_file($_FILES['files']['tmp_name'], "/web/image/picture/employee/".$file_name);
					 move_uploaded_file($file_tmp,"image/equipment/".$file_name);
						
					
					
					sql_query("DELETE FROM `tbtattacha` WHERE `id`='$attachid'");
					sql_query("INSERT INTO `tbtattacha` (`toolid`,`name`,`updated`,`username`,`type`) VALUES('$attach_toolid','$file_name','".date("Y-m-d H:i:s")."','$keico_username','$type')");
					
					// ECHO "33=>"."INSERT INTO `tbtattacha` (`toolid`,`name`,`updated`,`username`,`type`) VALUES('$attach_toolid','$file_name','".date("Y-m-d H:i:s")."','$keico_username','$type') <br/>";
					// EXIT;
					//echo $query_update."</br>";
					// $hasil=sql_query($query_update);
					echo "<script>
						//top.mainFrame.document.location.reload();
						alert('success');
						parent.frames.document.getElementById('cboxClose').click();
					</script>";
					
				}	
			// }
			
		}
		if(empty($error)){
			echo "Success";
		}else {
			for($x=0;$x<count($errors);$x++){
				echo" ".$errors[$x]."</br>";
			}
		}
	}

	
	
}
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee - Import Attachment Equipment</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Import Attachment Equipment</div>
<form action="<?php echo  $_SERVER["PHP_SELF"];?>?menu=tbequipattacha.php" method="post" name="frmImp" enctype="multipart/form-data">
<div id='container'>
	 <input type="text" value="<?php echo $_GET['toolid'];?>" name="attach_toolid" style="display:none"/>
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="836" height="30" style="color:#F00;background:#116B8D;border:1px solid #CCC"><strong>Import</strong></td>
        </tr>
        <tr>
          <td height="41"><input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
            <input type="file" name="files[]" multiple/>
            </td>
        </tr>
        <tr>
          <td height="36"><input type="submit" name="process" id="process" value="process" class="button_add" ></td>
        </tr>
      </table>
	  <br/>
	  <span style="color:red">* 20 Max File upload in folder</span>
	  <br/>
	  <span style="color:red">* Format Name : type_name attachment, ex (STNK_STNK MOBIL AVANZA)</span>
	  <br/>
	  <span style="color:red">* File must be less than 2mb</span>
	</div>
</div>
</form>
</body>
</html>