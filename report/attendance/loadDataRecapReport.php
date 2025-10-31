<?php
	session_start();
	error_reporting(0);
	set_time_limit(0);
	
	$con=mysqli_connect("localhost","root","");
	mysqli_select_db($con,"hr_hrms_rider");
	
	include "../../function_file/function_cookies.php"; 
	
	$FROM="`tbempinfa`";

	$now=date("Y-m-d");

	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",getMyCookies('keico_username'));	
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",getMyCookies('keico_username'));	
	
	if($division<>""){
		$WHERE="WHERE ((".$division.") AND (".$dept.")) ";

		$WHERE.=" AND (`resigndate`>='$now' OR`resigndate`='')";
	}else{
		$WHERE=" WHERE (`resigndate`>='$now' OR`resigndate`='')";
	}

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

	if($_POST['filtersts']<>""){
		$WHERE.=" AND (`empstsid`='".$_POST['filtersts']."')";
	}else{
		$WHERE.="";
	}

	if($_POST['filteractiv']<>""){
		$WHERE.=" AND (`empactive`='".$_POST['filteractiv']."')";
	}else{
		$WHERE.=" AND (`empactive`='Active')";
	}

	$Arr_ex=explode(",",trim($_POST['txtarea']));
	$Arr_Uniq=array_unique($Arr_ex);

	$query="SELECT * FROM ".$FROM.$WHERE."  order by `tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";

	//echo $query."<br/>";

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
		
		// echo getMyCookies('keico_username');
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

	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($stsid,$stsname)=explode(",",$D['empstsid']);
			echo $stsname;
		?>
	</td>
	<td width="100" align="left" style="<?php echo $border4;?>">
		<?php echo $D['empactive'];?>
	</td>
</tr>
<?php
}
?>
<tr style="position:fixed; top:50px;left:1050px;">
	<td>Jumlah Record : </td>
	<td><?php echo $i;?></td>
</tr>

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