<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu	=	"tbtlistuploadidcard.php";
	$fndmenu	=	intval(array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	$module		=	"Employee";
	$menu		=	"Shift";

	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];	
	
	if($_GET['id']<>""){
		$id	=	$_GET['id']; 
	}else{
		$id	=	getMyCookies("ID"); 
	}
	
	
?>
<html>
	<head>
		<title>Employee -> Form ID Card</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$(".iframe").colorbox({
							iframe:true, 
							fastIframe:false, 
							width:"95%", 
							height:"90%", 
							transition:"flat", 
							scrolling : true
						});
			});
		</script>
		</head>
	<body>
	<?php 
		$_GET['empid']="31000928";
		$_GET['id']="3";
		$S="SELECT * FROM `tbtuploadidcard` WHERE `id`='".$_GET['id']."'";
		// echo $S;
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
	?>
		<div style="padding-top:150px; width:400px; height:400px; background-image:url('image/form/<?php echo $D['attach'];?>'); background-size:cover; background-repeat:no-repeat;">
			<div style="width:30px; height:30px; background-color:blue;"></div>
		</div>
		<!--<table>
			<tr>
				<td>
					
				</td>
				<td>
					<?php
					$S_emp="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
					$Q_emp=sql_query($S_emp);
					$D_emp=sql_fetch_array($Q_emp,1);
					// echo $D['imagesignature'];
					?>
					<img src="image/form/<?php echo $D['attach'];?>" width="500px" height="500px" style="margin-left:20%;"/>
					<div style="position:fixed; top:160px; left:350px;">
						<img src="<?php echo $D_emp['imagedir'];?>" width="200px;" height="200px;" />
						<table>
							<tr>
								<td style="color:black;"><h3>NIK</h3></td>
								<td style="color:black;"><h3>:</h3></td>
								<td style="color:black;"><h3><?php echo $D_emp['NIK'];?></h3></td>
							</tr>
							<tr>
								<td style="color:black;"><h3>NAMA</h3></td>
								<td style="color:black;"><h3>:</h3></td>
								<td style="color:black;"><h3><?PHP echo $D_emp['firstname']." ".$D_emp['midname']." ".$D_emp['lastname'];?></h3></td>
							</tr>	
						</table>
					</div>
				</td>
			</tr>
		</table>-->
		
	
	
	
</body>
</html>
        
