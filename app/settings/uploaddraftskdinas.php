<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	echo $grabber;
if(isset($_POST['save']))
{     
	// mysql_connect('localhost','root','123');
    // mysql_select_db("hr_hrms_bahtera");
	
	$idnumber = getMyCookies("idnumber");
	$draftname=$_POST['draftname'];	
	$datepicker=$_POST['datepicker'];	
	$datepicker2=$_POST['datepicker2'];	
	$file = rand(1000,100000)."-".$_FILES['file']['name'];
    $file_loc = $_FILES['file']['tmp_name'];
	$file_size = $_FILES['file']['size'];
	$file_type = $_FILES['file']['type'];	
	// $folder="E:/xampp_old/xampp/htdocs/hrms_bahtera/app/settings/DraftSK/";
	
	
	list($a,$b)=explode("/",$_SERVER["PHP_SELF"]);
	$folder=$_SERVER['DOCUMENT_ROOT']."/".$b."/DraftSK/";
	
	// new file size in KB
	$new_size = $file_size/1024;  
	// new file size in KB
	
	// make file name in lower case
	$new_file_name = strtolower($file);
	// make file name in lower case
	
	$final_file=str_replace(' ','-',$new_file_name);
	
	//cek dulu apakah nama draft sudah ada apa belum
	//	kalau sudah ada direject	
	
	
	if ($idnumber<>''){
		//edit
		$sql="update `tbtdraftsk` set `draftname`='$draftname',`startdate`='$datepicker',
		`enddate`='$datepicker2',`moddate`='".date('Y-m-d')."',`modusername`='".strtolower(getMyCookies('keico_username'))."'
		where `id`='$idnumber'";
		$mys=sql_query($sql);
		if ($file_type<>''){			
			if(move_uploaded_file($file_loc,$folder.$final_file)){
				$sql="update `tbtdraftsk` set `file`='$final_file',`type`='$file_type',
				`size`='$new_size' where `id`='$idnumber'";
				$mys=sql_query($sql);
			}			
		}
		?>
		<script>
		alert('Edit Success');
		window.location.href='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdrafsk.php';
		</script>
		<?php
		break;		
	}else{
		$sql="select * from `tbtdraftsk` where `draftname`='$draftname'
		and '".$datepicker."' between `startdate` and `enddate`";
		// echo $sql;exit;
		$mys=sql_query($sql);
		$rdf=sql_fetch_array($mys,MYSQLI_ASSOC);
		if ($rdf){
			// echo "mmm 59<br>";exit;
			?>
			<script>
			alert('Date Start between exist, Please choiche another Date Start ');
			window.location.href='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdrafsk.php';
			</script>
			<?php
			break;
		}
	}	
	
	if ($idnumber==''){	
		// echo "asd ".$file_loc.",".$folder."-->".$final_file;exit;
		if(move_uploaded_file($file_loc,$folder.$final_file))
		{
			$sql="INSERT INTO `tbtdraftskdinas`(file,type,size,draftname,startdate,enddate,createdate,createusername) VALUES('$final_file','$file_type','$new_size','$draftname','$datepicker','$datepicker2','".date('Y-m-d')."','".strtolower(getMyCookies('keico_username'))."')";					
			sql_query($sql);
			?>
			<script>
			alert('successfully uploaded');
			window.location.href='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdrafskdinas.php';
			</script>
			<?php
		}
		else
		{
			?>
			<script>
			alert('error while uploading file');
			window.location.href='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdrafskdinas.php';
			</script>
			<?php
		}
	}
}
?>
