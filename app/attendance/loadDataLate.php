<?php
session_start();
error_reporting(0);
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");

include "../../function_file/function_cookies.php";

$FROM="`tbempinfa`";

$now=date("Y-m-d");

//$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`","admin");	
//$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`","admin");	

//$WHERE="WHERE ((".$division.") AND (".$dept.")) ";

$WHERE=" WHERE (`resigndate`>='$now' OR`resigndate`='')";
$WHERE.=" AND (`empactive`='Active')";

if(getMyCookies("keico_username")=="everyone"){ //LOGIN KARYAWAN
	$WHERE.=" AND (`empid`='".getMyCookies("keico_empid")."')";
}

if($_POST['filterdiv']<>""){
	$WHERE.=" AND (`divisionid`='".$_POST['filterdiv']."')";
}else{
	$WHERE.="";
}

if($_POST['dptFilter']<>""){
	$WHERE.=" AND (`deptid`='".$_POST['dptFilter']."')";
}else{
	$WHERE.="";
}

if($_POST['filtercat']<>""){
	$WHERE.=" AND (`empcatid`='".$_POST['filtercat']."')";
}else{
	$WHERE.="";
}

$Arr_ex=explode(",",trim($_POST['txtarea']));
$Arr_Uniq=array_unique($Arr_ex);

$query="SELECT * FROM ".$FROM.$WHERE." ORDER BY `tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";

// echo "41 ".$query."<br/>";

$Q=MYSQLI_QUERY($con,$query);
$i=0;
while($D=MYSQLI_fetch_array($Q,1)){
	$i++;
	
	if(strtolower($D['empactive'])=="not active"){
		$bgcolor="style='color:red;'";
	}else{
		$bgcolor="";
	}

?>

<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
	<td style="<?php echo $padding.";".$border4;?>" width="10">
		<?php
		if(array_search($D['empid'],$Arr_Uniq)==true){
		
			$ya_check="checked='checked'";
		}else{
			$ya_check="";
		}
		?>
		<input id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>" <?php echo $ya_check;?>  type="checkbox" name="chk_up<?php echo $i;?>"/>
		<input type='text'  name="empid_up<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none"/>
	</td>
	
	<td width="100" align="center" style="<?php echo $border4;?>">
		<?php echo $D['empid'];?>
	</td>
	
	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php echo $D['NIK'];?>
	</td>
	
	<td width="200" align="LEFT" style="<?php echo $border1;?>">
		<?php
			echo $D['firstname']." ".$D['midname']." ".$D['lastname'];
		?>
	</td>
	
	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($divid,$divname)=explode(",",$D['divisionid']);
			echo $divname;
		?>
	</td>

	<td width="200" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($DPID,$DPNAME)=explode(",",$D['deptid']);
			echo $DPNAME;
		?>
	</td>

	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($catid,$catname)=explode(",",$D['empcatid']);
			echo $catname;
		?>
	</td>

	<td width="50" align="left" style="<?php echo $border4;?>">
		<?php echo $D['shiftid'];?>
	</td>

	<td width="50" align="left" style="<?php echo $border4;?>">
		<?php echo $D['groupid'];?>
	</td>

</tr>
<?php
}
?>