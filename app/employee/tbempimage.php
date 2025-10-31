<?php 
error_reporting(0);
set_time_limit(0);
include "function_file/function_getsys.php";
getSystem();

$keico_username=getMyCookies('keico_username');

if($_POST['process']){
	
	$cntusr=count($_FILES['files']['tmp_name']);
	// echo $cntusr;exit;
	if ($cntusr>20){
		echo "<script language='javascript'>alert('File image must be less than 20 file ..');</script>";
	}else{
		$y=0;
		if(isset($_FILES['files'])){
			$errors= array();
			$suksesimport=0;
			$gagalimport=0;
			$datasukses="(";
			$datagagal="(";
			foreach($_FILES['files']['tmp_name'] as $key => $tmp_name ){
				$file_name = $_FILES['files']['name'][$key];
				$file_size =$_FILES['files']['size'][$key];
				$file_tmp =$_FILES['files']['tmp_name'][$key];
				$file_type=$_FILES['files']['type'][$key];				
				$y++;
				
				if($file_size > 2097152){
					$errors[]='File size must be less than 2 MB '.$file_name;
				}else {
					//echo $file_name;exit;
					$Employee=explode(".",$file_name);
					$s="SELECT userid FROM `tbempinfa` WHERE `userid`='".strtoupper($Employee[0])."'";
					$q=sql_query($s);
					$c=sql_num_rows($q);
					$val_ada = sql_fetch_array($q, MYSQLI_ASSOC);
					// echo $y." ".$Employee; //exit;
					//cek jika file tidak kosong dan useid ada simpan
					if (!empty($file_name) && $c<>0){
						if($file_type=="image/jpeg"){
							// move_uploaded_file($_FILES['files']['tmp_name'], "/web/image/picture/employee/".$file_name);
							 move_uploaded_file($file_tmp,"image/picture/employee/".$file_name);
							$filesave=" `imagedir`='image/picture/employee/".$file_name ."'";
							// fclose($fp);
						}
						
						$Employee=explode(".",$file_name);
						$query_update="update `tbempinfa` set ".$filesave." where `userid`='".strtoupper($Employee[0])."'";
						
						// echo $query_update."</br>";//exit;
						$hasil=sql_query($query_update);
						if(!$hasil){
							$errors[]=" Failed Import Image : ".$file_name;
							$datagagal.=strtoupper($Employee[0])." , ";
							$gagalimport++;
						}else{
							
							$datasukses.=strtoupper($Employee[0])." , ";
							$suksesimport++;
						}
						
					}else {
						$errors[]=" Failed Import Image : ".$file_name;
						$datagagal.=strtoupper($Employee[0])." , ";
						$gagalimport++;
					}
				}
				
			}
			$datasukses.=")";
			$datagagal.=")";
			if(empty($error)){
				echo "Sukses ".$suksesimport." Data = ".$datasukses."<br/>";
				echo "Gagal ".$gagalimport." Data = ".$datagagal."<br/>";
			}else {
				for($x=0;$x<count($errors);$x++){
					echo" ".$errors[$x]."</br>";
				}
			}
		}

	}//count
	
}
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee - Import Image Employee</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Import Image Employee</div>
<form action="<?php echo  $_SERVER["PHP_SELF"];?>?menu=tbempimage.php" method="post" name="frmImp" enctype="multipart/form-data">
<div id='container'>
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="836" height="30" style="color:#F00;background:#116B8D;border:1px solid #CCC"><strong>Import</strong></td>
        </tr>
        <tr>
          <td height="41">
			<input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
            <input type="file" name="files[]" multiple />
			<?php echo "filexs ".$_FILES['files']; ?>
            )* image.jpg</td>
        </tr>
        <tr>
          <td height="36"><input type="submit" name="process" id="process" value="process" class="button_add" ></td>
        </tr>
      </table>
	  <br/>
	  <span style="color:red">* 20 Max images upload in folder</span>
	  <br/>
	  <span style="color:red">* Image name based on user id</span>
	  <br/>
	  <span style="color:red">* Image file must be less than 2mb</span>
	</div>
</div>
</form>
</body>
</html>