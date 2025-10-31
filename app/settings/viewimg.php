<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	// print_r($arrmenu);
	
	$valuemenu	=	"tbtlistshifta.php";
	$fndmenu	=	intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	// echo "13 =>".$fnmc."<br/>";
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$module		=	"Setting";
	$menu		=	"Shift";

	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];	
	
	$str="SELECT * FROM `tbattacha` WHERE `id`='".$_GET['id']."'";
	$qry=sql_query($str);
	$d=sql_fetch_array($qry,MYSQLI_ASSOC);
	$empid=$d['empid'];
	$nmfile=$d['type'];
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	//echo "35 ".$empid." ".$name;
?>
<html>
	<head>
		<title> 
			<?php echo $empid." ".$name." ".$nmfile; ?>
		</title>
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
		$S="SELECT * FROM `tbattacha` WHERE `id`='".$_GET['id']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
	?>
		<table>
			<tr>
				<td>
					<img src="image/picture/attachment/<?php echo $D['img'];?>" width="500px" height="500px" style="margin-left:20%;"/>
				</td>
			</tr>
		</table>
	
	
	
</body>
</html>
        
