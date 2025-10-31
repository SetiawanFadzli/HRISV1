<?php
session_start();
error_reporting(0);
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");

$FROM="`tbempinfa`";

$now=date("Y-m-d");

$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`","admin");	
$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`","admin");	

$WHERE="WHERE ((".$division.") AND (".$dept.")) ";

//mendapatkan tanggal cuttoff
$cutoff=$_POST['cutoff'];
$sql="SELECT * FROM `tbpayprocessaperiode` WHERE `idx_data`='$cutoff'";
$Q=MYSQLI_QUERY($con,$sql);
$D=MYSQLI_fetch_array($Q,1);
$c_datefr=$D['datefr'];
$c_datetl=$D['datetl'];



$WHERE.=" AND ((`tbempinfa`.`resigndate` between '$c_datefr' and '$c_datetl') OR `tbempinfa`.`resigndate`='')";

$stsemp=$_POST['stsemp'];

if ($stsemp!=''){
	$WHERE.=" AND (`empactive`='".$_POST['stsemp']."')";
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
	if($_POST['process']=="4" && $_POST['filtercat']=='1,Staff'){
		$WHERE.=" AND (`tbempinfa`.`empcatid`='".$_POST['filtercat']."' OR (`tbempinfa`.`empcatid`='3,Harian Lepas' AND `tbempinfa`.`deptid`='STPM,SATPAM' AND `tbemppersinfa`.`genderid`='2,Female'))";
	}else{
		$WHERE.=" AND (`tbempinfa`.`empcatid`='".$_POST['filtercat']."')";
	}
}else{
	$WHERE.="";
}





$Arr_ex=explode(",",trim($_POST['txtarea']));
$Arr_Uniq=array_unique($Arr_ex);

if($_POST['process']=="4" && $_POST['filtercat']=='1,Staff'){
	$query="SELECT * FROM ".$FROM."INNER JOIN tbemppersinfa ON tbempinfa.empid=tbemppersinfa.empid ".$WHERE." ORDER BY `tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";	
}else{
	$query="SELECT * FROM ".$FROM.$WHERE." ORDER BY `tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";
}

//echo $query."<br/>";

$Q=MYSQLI_QUERY($con,$query);
$i=0;
?>

<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
								<thead>
									<tr bgcolor="#F3F3F3">
										<th  height="30" align="center" style="<?php echo $border1;?>" width="10">
											<strong>Action</strong>
										</th>
										
										<th align="center" style="<?php echo $border1;?>">
											<strong>USER ID</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>NIK</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Full name</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Division</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Department</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Category</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Shift</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Scedule</strong>
										</th>
									</tr>
								</thead>
								<tbody>
							
									
								
								
								

<?php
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
	
	<td width="100" align="left" style="<?php echo $border4;?>">
		<?php echo $D['empid'];?>
	</td>
	
	<td width="80" align="left" style="<?php echo $border4;?>">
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

	<td width="80" align="left" style="<?php echo $border4;?>">
		<?php echo $D['groupid'];?>
	</td>

</tr>
<?php
}
?>
	<tr style="position:fixed; top:30px; left:750px;">
		<Td colspan="2">Jumlah Record : </td>
		<td><?php echo $i;?></td>
	</tr>
</tbody>
	<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
	<input type="hidden" name="count" value="<?php echo $i;?>"/>
</table>

<?php
function Cek_Access_ListDiv($field,$keico_username){
	global $con;
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		
		// echo "184 =>".$sqlquery."<br/>";
		
		$Rquery=mysqli_query($con,$sqlquery);
		$data=mysqli_fetch_array($Rquery, 1);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		$viewempstf= trim($data['viewempstf']);
		$viewempopr= trim($data['viewempopr']);
		$viewemphl= trim($data['viewemphl']);
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`,`grpdiv`, `sectionname`, `sectionstatus`, `sectionid` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa' and `active`='c'";
		// echo "195 =>".$sqlquery."<br/>";
		$Rquery=mysqli_query($con,$sqlquery);
		while($data=mysqli_fetch_array($Rquery, 1)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="division") {
					if($data['sectionname']<>" "){
						$idivision++; 
						
						if ($idivision > 1) {$division=$division." OR ";}
						$division.=" (".$field." LIKE '%".$data['sectionid'].",".$data['sectionname']."%') "; 
						
					}
				} 
			}
		}
		
		return $division;
}

function Cek_Access_ListDept($field,$keico_username){
	global $con;
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		$Rquery=mysqli_query($con,$sqlquery);
		$data=mysqli_fetch_array($Rquery, 1);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		$viewempstf= trim($data['viewempstf']);
		$viewempopr= trim($data['viewempopr']);
		$viewemphl= trim($data['viewemphl']);
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=mysqli_query($con,$sqlquery);
		while($data=mysqli_fetch_array($Rquery, 1)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="dept") {
					$idept++; 
					if ($idept > 1) {$dept=$dept." OR ";}
					$dept=$dept." (".$field." LIKE '%".$data['sectionname']."%')";
				} 
			}
		}
		
		/*if(!empty($dept))$dept.=" OR ";
		$dept.=" (".$field." LIKE '%%')";*/
		
		
		return $dept;
	}
?>