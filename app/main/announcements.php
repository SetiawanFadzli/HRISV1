
<?php	
	$alert=0;
	
	$Companyc= getMyCookies("companyselect_".getMyCookies('keico_username'));
	$usernamePublish=$keico_username;										
	if($usernamePublish=="everyone"):										
		$usernamePublish="all_employee";
	elseif($usernamePublish != "guest" || $usernamePublish != "everyone"):
		$usernamePublish="admin";
	endif;
	
	$now=date("Y-m-d");
	
	$query = "select * from `tbtannouncementa` where (`datefr`<='$now' and `datetl` >= '$now') 
	and `company`='$Companyc' ORDER BY `announcementno` DESC";
	//echo $query."<br>";
	$mysql = sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		if((trim($r['divisionid']) == "")||($r['divisionid'] == $divisionid2)){
			$publishTo="^_^" . $r['publish_to'];										
			$ex_publishTo=array();
			$ex_publishTo=explode("^_^", $publishTo);		
			$publish=array_search($usernamePublish, $ex_publishTo);
			//echo "25 ".$publish." - ".$usernamePublish."<br/>";		
			if($publish>0){
				if(strtolower($announcement)!=strtolower($r['announcement'])){
					$announcementx=$r['announcement'];
					$noannx=$r['announcementno'];
					
					if (trim($announcementx) <> "") {
						$alert = 1;

						$link = "notification.php?menu=ntfannouncement.php&noann=$noannx";

						$messageann .= "<li> ".$announcementx." : "." 
										 <span class='aview'>
											<a class='iframe' href='" . $link . "'>View</a>
										 </span>
									  </li>";
					}
				}
			}
		}
	}
	
	if ($alert>=1){
?>
		<div class='dragbox' id='item5' style="width:350px">
			<h2 style='color:#FFF; text-align:center'><?php echo $count_message?>&nbsp;Announcements</h2>
			<div class='dragbox-content'>
				<div style="min-height:100px; height:100px; overflow:auto">
					<?php echo $messageann;?>
				</div>
				<div style="clear:both;"></div>
			</div>
		</div>		
<?php
	}
?>
