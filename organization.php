<?php
	ob_start();
	session_start();
	
	include "common/function/function.php";
	include "function_file/function_cookies.php";
	

	// $menuen=myDecrypt($_GET["menu"]);
	refresh_cookies();
	
	$menu=$_GET["menu"];
	
	$params=explode("?", $menu);
	
	$uri="app/organization/" . $params[0];	
	// $pos = strpos($_GET["menu"], ".php");
	// if ($pos!=''){		
		// $getmenu=myEncrypt($_GET["menu"]);
		// $params[1]=myDecrypt($getmenu);
	// }
	
			
	// Ambil nilai parameter menu dari URL
	$menu=strtolower(MenuSelected());
	
	// Set script dan style kedalam parameter 
	$grabber=setScript();	
	include($uri);
	
	ob_end_flush();
