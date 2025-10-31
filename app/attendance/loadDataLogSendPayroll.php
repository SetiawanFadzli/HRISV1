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
	
	$WHERE.="  (LEFT(`send_date`,4)='".$_POST['filterdiv']."')";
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
	$WHERE.=" (MID(`send_date`,6,2)='".$_POST['dptFilter']."')";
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
	$WHERE.=" (MID(`send_date`,9,2)='".$_POST['filtercat']."')";
}else{
	$WHERE.="";
}


$query="SELECT * FROM `tbalogsendpayroll`".$WHERE." ORDER BY `send_date` DESC";

 //echo $query."<br/>";

$Q=MYSQLI_QUERY($con,$query);
$i=0;
?>

<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
								<thead>
									<tr bgcolor="#F3F3F3">
										<th align="center" style="<?php echo $border1;?>">
											<strong>Jumlah Employee</strong>
										</th>

										<th align="center" style="<?php echo $border1;?>">
											<strong>Bulan/Tahun</strong>
										</th>
										<th align="center" style="<?php echo $border1;?>">
											<strong>Process</strong>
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
$a=array("red","green");
array_push($a,"blue","yellow");
print_r($a);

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
		<a href="attendance_report.php?menu=rptalogsendpayrolldetailtsarpt.php&datepicker3=<?php echo $D['send_date'];?>" target="_blank">
		<?php
			$Jumlah_employee=explode(",",$D['empid']);
			echo count($Jumlah_employee);
		?>
		</a>
	</td>
	
	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php 
			$mmdy=explode("-",$D['send_month']);
			if ($mmdy[0]=='1'){
				$bulan ="Januari";
			}elseif ($mmdy[0]=='2'){
				$bulan ="Februari";
			}elseif ($mmdy[0]=='3'){
				$bulan ="Maret";
			}elseif ($mmdy[0]=='4'){
				$bulan ="April";
			}elseif ($mmdy[0]=='5'){
				$bulan ="Mei";
			}elseif ($mmdy[0]=='6'){
				$bulan ="Juni";
			}elseif ($mmdy[0]=='7'){
				$bulan ="Juli";
			}elseif ($mmdy[0]=='8'){
				$bulan ="Agustus";
			}elseif ($mmdy[0]=='9'){
				$bulan ="September";
			}elseif ($mmdy[0]=='10'){
				$bulan ="Oktober";
			}elseif ($mmdy[0]=='11'){
				$bulan ="November";
			}elseif ($mmdy[0]=='12'){
				$bulan ="Desember";
			}	
			
			echo $bulan." ".$mmdy[1];
		?>
	</td>
	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php 
			if ($D['send_process']=='1'){
				$procs='Salary';
			}elseif ($D['send_process']=='2'){
				$procs='THR';
			}elseif ($D['send_process']=='3'){
				$procs='Bonus';
			}elseif ($D['send_process']=='4'){
				$procs='Overtime';
			}

			echo $procs;
		?>
	</td>

	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php echo date("d-F-Y",strtotime($D['send_datestart']))." S/D ".date("d-F-Y",strtotime($D['send_dateend']));?>
	</td>
	
	<td width="200" align="center" style="<?php echo $border1;?>">
		<?php
			echo $D['send_by'];
		?>
	</td>
	
	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			echo date('d-M-Y H:i:s',strtotime($D['send_date']));
		?>
	</td>
</tr>

<tr bgcolor="#F3F3F3">
		<th align="center" style="<?php echo $border1;?>">
											
		</th>

		<th align="center" style="<?php echo $border1;?>" colspan="2">
			<strong>Count</strong>
		</th>
		<th align="center" style="<?php echo $border1;?>" colspan="3">
			<strong>Dept</strong>
		</th>
	<?php
	$Jumlah_employee=explode(",",$D['empid']);
	$emp_dept=array($D['idx_data']);
	for($pecah_emp=0;$pecah_emp<count($Jumlah_employee);$pecah_emp++){
		CariDept($Jumlah_employee[$pecah_emp]);
		/*$S_cari_dept="SELECT * FROM `tbempinfa` WHERE `empid`='".$Jumlah_employee[$pecah_emp]."'";
		
		$Q_cari_dept=mysqli_query($con,$S_cari_dept);
		
		
		while($D_cari_dept=mysqli_fetch_array($Q_cari_dept,1)){
			
			
			array_push($emp_dept[$D['idx_data']],$D_cari_dept['deptid']);
			echo "208 =>".print_r($emp_dept[$D['idx_data']])."<br/>";
		}*/
	}
	
	echo "2012=>".count($emp_dept)."<br/>";
	
	for($row_dept=1;$row_dept<=5;$row_dept++){
	?>
		<Tr>
		<td align="center">
											
		</td>
		<td align="center" colspan="2">
			<?php 
			echo "215->".print_r($emp_dept)."<br/>";
			?>
		</td>
		<td align="center" colspan="3">
			Dept Tes
		</td>
		</tr>
	<?php
	}
	?>
		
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
		$sqlquery="SELECT `active`, `sectionname`, `sectionid`,`sectionstatus` FROM `tbseccompaccessa` WHERE 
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
	
	function CariDept($empid){
		global $con;
		$S_cari_dept="SELECT `empid`,`deptid` FROM `tbempinfa` WHERE `empid`='".$empid."'";
		$Q_cari_dept=mysqli_query($con,$S_cari_dept);
		$D_cari_dept=mysqli_fetch_array($Q_cari_dept,1);
		
		return $D_cari_dept['deptid'];
	}
?>