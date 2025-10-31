<?php
	session_start(); 
	include "../common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";

	$keico_username=getMyCookies("keico_username");
	

	$modulename = "ORGANIZATION";
?>

<?php
	if(getMyCookies("keico_username")==""){
		echo"<script type='text/javascript'>alert('Your session has been expired. Please login again!');parent.document.location.href='index.php?action=logout';</script>";
	}


	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
	$sql="SELECT `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$username'";	
	$sql2="SELECT [grpmenuaccessa] FROM [dbo].[tbsecusernamea] WHERE [username]='$username'";	
	$result=sql_query($sql, $sql2);
	$r=sql_fetch_array($result, MYSQLI_ASSOC);
	if(empty($r['grpmenuaccessa'])) $thisuser=trim(getMyCookies('keico_username')); else $thisuser=$r['grpmenuaccessa'];

	echo "<ul class='menu'>";
	$query="SELECT DISTINCT(`mainmenu`) FROM `tbsecmenulista` WHERE `statusmenu`='2main' AND `modulename`='organization'";
	$query2="SELECT DISTINCT([mainmenu]) FROM [dbo].[tbsecmenulista] WHERE [statusmenu]='2main' AND [modulename]='organization'";
	$mysql=sql_query($query, $query2);

	while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)):
		$query="SELECT DISTINCT(`submenu`), `valuemenu`, `countmenu` FROM `tbsecmenuaccessa` WHERE 
				(`read`='c' OR `read`='che') AND `modulename`='organization' AND `mainmenu`='" . $r["mainmenu"] . "' 
				AND `grpmenuaccessa`='$thisuser' AND `submenu` <> '' ORDER BY `countmenu` ASC";
		$query2="SELECT DISTINCT([submenu]), [valuemenu], [countmenu] FROM [dbo].[tbsecmenuaccessa] WHERE 
				[read]='c' AND [modulename]='organization' AND [mainmenu]='" . $r["mainmenu"] . "' 
				AND [grpmenuaccessa]='$thisuser' AND [submenu] <> '' ORDER BY [countmenu] ASC";
		$sql=sql_query($query, $query2);
		$num=sql_num_rows($sql);	
		
		if(isset($r["mainmenu"])){
		
		}else{
			$r["mainmenu"]="";
		}
		if(isset($submenu)){
		
		}else{
			$submenu="";
		}	
		if($num > 0){
			$submenu.="<li class=\"current\"><a href=\"#\" id=\"0\">" . $r["mainmenu"] . "</a><ul>";
		}	
			if(isset($data["submenu"])){
			
			}else{
				$data["submenu"]="";
			}
		
			
			
		while($data=sql_fetch_array($sql, MYSQLI_ASSOC)):
			// $arrmn = explode("?", $data["valuemenu"]);  	
			// $fnm=explode("=",$arrmn[1]);
			// $enc_menu=$arrmn[0]."?".$fnm[0]."=".myEncrypt($arrmn[1]);
			// $enc_menu=$arrmn[0]."?".$fnm[0]."=".myEncrypt($arrmn[1]);
			$submenu.="<li><a href=\"" . ($data["valuemenu"]) . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
		endwhile;
		if($num > 0) $submenu.="</ul>";
		$submenu.="</li>";
	endwhile;
	echo $submenu."<ul>";
?>
