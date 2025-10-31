
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$announcement=0;   
	$Companyc= getMyCookies("companyselect_".getMyCookies('keico_username'));
	$usernamePublish=$keico_username;										
	if($usernamePublish=="everyone"):										
		$usernamePublish="all_employee";
	elseif($usernamePublish != "guest" || $usernamePublish != "everyone"):
		$usernamePublish="admin";
	endif;

	$noann=$_GET['noann'];
	$query="SELECT `divisionid`,`publish_to`, `announcement`, `subject`, 
			`username` FROM `tbtannouncementa` WHERE `datefr` 
			<= '$now' and `datetl` >= '$now' and `company`='$Companyc' ";
	if($noann<>""){
		$query.=" AND `announcementno`='$noann' ";
	}
	$query.=" ORDER BY `announcementno` DESC";
	//echo "27 ".$query."<br/>";	
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	
	If($r){
		if((trim($r['divisionid']) == "")||($r['divisionid'] == $divisionid2)){
			$publishTo="^_^" . $r['publish_to'];										
			$ex_publishTo=array();
			$ex_publishTo=explode("^_^", $publishTo);		
			$publish=array_search($usernamePublish, $ex_publishTo);
			//echo "25 ".$publish." - ".$usernamePublish."<br/>";		
			if($publish>0){
				if(strtolower($announcement)!=strtolower($r['announcement'])){
					echo $r['subject'];
				}											
				
				echo "(<span style=\"color:#00F;\">Posted By <u>".$r["username"]."</u></span>)";
			}
		}
	}
	
	
	
?>

