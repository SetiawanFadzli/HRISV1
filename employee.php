<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	ob_start();session_start();
	
	include "common/function/function.php";
	
	refresh_cookies();
	
	$menu=$_GET["menu"];
	
	$params=explode("?", $menu);
	
	$uri="app/employee/" . $params[0];	
			
	// Ambil nilai parameter menu dari URL
	$menu=strtolower(MenuSelected());
	
	// Set script dan style kedalam parameter 
	$grabber=setScript();
	// echo $uri."<br>";
	include($uri);
	
	ob_end_flush();
