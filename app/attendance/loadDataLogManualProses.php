<?php
session_start();
error_reporting(0);
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");

$FROM="`tbempinfa`";

$now=date("Y-m-d");

$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`","admin");	
$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`","admin");	





if($_POST['filterdiv']<>""){
	if($WHERE<>""){
		$WHERE.=" AND  ";
	}ELSE{
		$WHERE=" WHERE  ";
	}
	
	$WHERE.="  (LEFT(`datetime`,4)='".$_POST['filterdiv']."')";
}else{
	$WHERE.="";
}

if($_POST['dptFilter']<>""){
	if($WHERE<>""){
		$WHERE.=" AND  ";
	}ELSE{
		$WHERE=" WHERE  ";
	}
	$_POST['dptFilter']=sprintf("%02d",$_POST['dptFilter']);
	$WHERE.=" (MID(`datetime`,6,2)='".$_POST['dptFilter']."')";
}else{
	$WHERE.="";
}

if($_POST['filtercat']<>""){
	if($WHERE<>""){
		$WHERE.=" AND  ";
	}ELSE{
		$WHERE=" WHERE  ";
	}
	$_POST['filtercat']=sprintf("%02d",$_POST['filtercat']);
	$WHERE.=" (MID(`datetime`,9,2)='".$_POST['filtercat']."')";
}else{
	$WHERE.="";
}


$query="SELECT * FROM `tbinfomanuala` ".$WHERE." ORDER BY `datetime` DESC";

echo $query."<br/>";

$Q=MYSQLI_QUERY($con,$query);
$i=0;
?>

<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
								<thead>
									<tr bgcolor="#F3F3F3">
										<th align="center" style="<?php echo $border1;?>">
											<strong>No</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Jumlah Employee</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Memproses Tanggal</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Diproses Oleh</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Diproses Tanggal</strong>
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
	
	
	<td width="100" align="center" style="<?php echo $border4;?>">
		<?php
			echo $i;
		?>
	</td>
	
	
	<td width="100" align="center" style="<?php echo $border4;?>">
		<a href="attendance_report.php?menu=rptalogmanualdetailtsarpt.php&datepicker3=<?php echo $D['datetime'];?>" target="_blank">
		<?php
			$Jumlah_employee=explode("_",$D['data']);
			echo count($Jumlah_employee);
		?>
		</a>
	</td>
	
	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php echo date("d-F-Y",strtotime($D['datefr']))." S/D ".date("d-F-Y",strtotime($D['datetl']));?>
	</td>
	
	<td width="200" align="center" style="<?php echo $border1;?>">
		<?php
			echo $D['username'];
		?>
	</td>
	
	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			$dttm=explode(" ",$D['datetime']);
			echo date("d-F-Y",strtotime($dttm[0]));
			echo " ".$dttm[1];
			// echo $D['datetime'];
		?>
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
		$sqlquery="SELECT `active`, `sectionname`,`sectionid`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=mysqli_query($con,$sqlquery);
		while($data=mysqli_fetch_array($Rquery, 1)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="dept") {
					$idept++; 
					if ($idept > 1) {$dept=$dept." OR ";}
					$dept=$dept." (".$field." = '".$data['sectionid'].",".$data['sectionname']."')";
				} 
			}
		}
		
		/*if(!empty($dept))$dept.=" OR ";
		$dept.=" (".$field." LIKE '%%')";*/
		
		
		return $dept;
	}
?>