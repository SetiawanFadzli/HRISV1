<?php
	set_time_limit(0);

$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");

if($_POST['tSearchId']<>""){
	$WHERE=" AND ((CONCAT(`tbempinfa`.`firstname`,' ',`tbempinfa`.`midname`, ' ',`tbempinfa`.`lastname`) LIKE '%".$_POST['tSearchId']."%') OR (`tbempinfa`.`empid` LIKE '%".$_POST['tSearchId']."%'))";
}else{
	$WHERE="";
}

$FROM="`tbashfchga` INNER JOIN `tbempinfa` ON `tbashfchga`.`empid` = `tbempinfa`.`empid`";
$S="SELECT  * FROM ".$FROM." WHERE `datet` BETWEEN '".$_POST['DTP1']."' AND '".$_POST['DTP2']."' ".$WHERE ." ORDER BY `firstname` ASC";
$Q=MYSQLI_QUERY($con,$S);
while($D=MYSQLI_fetch_array($Q,1)){
?>
	<tr bgcolor="#F3F3F3">
		<td width="3" align="center"></td>
		<td width="100"align="center"><?php echo $D['empid'];?>	</td>
		<td width="100" align="center"><?php echo $D['NIK'];?>	</td>
		<td width="200" align="LEFT"><?php echo $D['firstname']." ".$D['midname']." ".$D['lastname'];?>	</td>
		<td width="100" align="center"><?php echo $D['datet'];?> </td>
		<td width="50" align="center"><?php echo $D['newshift'];?> </td>
	</tr>
<?php
}
?>