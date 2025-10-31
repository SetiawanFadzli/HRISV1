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
		$S="SELECT * FROM `tbtuploadidcard` WHERE `id`='".$_GET['id']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
	?>
		<table>
			<tr>
				<td>
					<!--<input type="button" value="PRINT" class="button_delete"/>-->
				</td>
				<td>
					<img src="image/form/<?php echo $D['attach'];?>" width="500px" height="500px" style="margin-left:20%;"/>
				</td>
			</tr>
		</table>
	
	
	
</body>
</html>
        
