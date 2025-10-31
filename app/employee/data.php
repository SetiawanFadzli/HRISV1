<?php

$conn = new mysqli("localhost", "root", "", "hr_hrms_gi");

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);

}

if($_GET['menu']=="employeedata"){
	tableEmployeeData();
}

function tableEmployeeData(){
	global $conn;

	$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM `tbempinfa`");
	$totalData = $totalQuery->fetch_assoc()['total'];
	$search=$_GET['search']['value'];
	if($search<>''){
		$S="select `empid`,`NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, 
			SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  
			SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
			SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,
			`empactive`,
			`hiredate` ,
			`pointofdate`
			 from `tbempinfa` WHERE `firstname` LIKE '%".$search."%' LIMIT ".$_GET['start'].",15";
	}else{
			$S="select `empid`,`NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, 
			SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  
			SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
			SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,
			`empactive`,
			`hiredate` ,
			`pointofdate`
			 from `tbempinfa` LIMIT ".$_GET['start'].",15";
	}
	
	$Q=$conn->query($S);
	$i=0;
	while($row = $Q->fetch_assoc()) {
		$i++;
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		if(isset($tfind)){	
		}else{
			$tfind="";
		}
							
		$query="select * from `tbsecusernamea` where `username`='".$_GET['username']."'";		
		$mysql=$conn->query($query);
		$r=$mysql->fetch_assoc();//sql_fetch_array($mysql, MYSQLI_ASSOC);
						
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$action='
			<input type="checkbox" name="chk'. $i.'" class="ckbox" id="active_p('. $i.')" onClick="inptotext(this.id);" value="'. $row['empid'].'"/>
										
			<button class="btn-edit" data-id="">Edit</button>
			<input type="textbox" name="empid'. $i.'" id="empid_up'. $i.'" value="'. $row['empid'].'"/>
		';

		
		//echo "image/picture/employee/".$D['empid'].".jpg"."<br/>";
		if(file_exists("image/picture/employee/".$row['empid'].".jpg")){
			$foto= "Available";
		}else{
			$foto= "Not Available";
		}
										

			$data[] = [
			$action,
			$row['empid'],
			$row['NIK'],
			$row['fullname'],
			$row['divisionid'],
			$row['deptid'],
			$row['positionid'],
			$row['empcatid'],
			$row['empstsid'],
			$row['empactive'],
			$row['pointofdate'],
			$row['hiredate'],
			$foto
		];
	}

	$output = [
		"data" => $data
	];
	echo json_encode($output);
}

function Cek_Access_Comp($keico_username){	
	$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
	`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
	`username`='$keico_username' and `activestatus`='active'";
	//echo $sqlquery."<br>";exit;  
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	
	$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
	$grpcompaccessa=trim($data['grpcompaccessa']?? '');
	$viewnotcomplete= trim($data['viewnotcomplete']?? '');
	$viewallemployee= trim($data['viewallemployee']?? '');
	$viewempstf= trim($data['viewempstf']?? '');
	$viewempopr= trim($data['viewempopr']?? '');
	$viewemphl= trim($data['viewemphl']?? '');
			
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	
	$sqlquery="SELECT * FROM (SELECT `tbtcompanya`.`branchfr`, `tbtcompanya`.`levels`, `tbtcompanya`.`companyid`, 
				`tbseccompaccessa`.`active`, `tbseccompaccessa`.`sectionname`, `tbseccompaccessa`.`sectionstatus` FROM 
				`tbseccompaccessa` INNER JOIN `tbtcompanya` on `tbseccompaccessa`.`sectionname`=
				`tbtcompanya`.`companyname` WHERE `grpcompaccessa`='$grpcompaccessa' and 
				`tbseccompaccessa`.`sectionstatus`='company') `A` ORDER BY `companyid` DESC";
	// echo $sqlquery."<br/>";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){			
		if ($data['active']=='c'){
			$icompany++; 
			$ArrComp[$icompany]=$data['sectionname'];
		}
	}		
	return $ArrComp;
}


function Cek_Access_Div($keico_username){
	$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
	`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
	`username`='$keico_username' and `activestatus`='active'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	
	$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
	$grpcompaccessa=trim($data['grpcompaccessa']?? '');
	$viewnotcomplete= trim($data['viewnotcomplete']?? '');
	$viewallemployee= trim($data['viewallemployee']?? '');
	$viewempstf= trim($data['viewempstf']?? '');
	$viewempopr= trim($data['viewempopr']?? '');
	$viewemphl= trim($data['viewemphl']?? '');
	
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname']?? '';
			} 
		}
	}
	
	$ArrDiv[$idivision+1]="";
	return $ArrDiv;
}


function Cek_Access_Dept($keico_username){
	$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
	`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
	`username`='$keico_username' and `activestatus`='active'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	
	$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
	$grpcompaccessa=trim($data['grpcompaccessa']?? '');
	$viewnotcomplete= trim($data['viewnotcomplete']?? '');
	$viewallemployee= trim($data['viewallemployee']?? '');
	$viewempstf= trim($data['viewempstf']?? '');
	$viewempopr= trim($data['viewempopr']?? '');
	$viewemphl= trim($data['viewemphl']?? '');
	
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept]=$data['sectionname']?? '';
			}
		}
	}		
	$ArrDept[$idept+1]="";
	return $ArrDept;
}

function Cek_Access_Title($keico_username){
	$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
	`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
	`username`='$keico_username' and `activestatus`='active'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	
	$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
	$grpcompaccessa=trim($data['grpcompaccessa']?? '');
	$viewnotcomplete= trim($data['viewnotcomplete']?? '');
	$viewallemployee= trim($data['viewallemployee']?? '');
	$viewempstf= trim($data['viewempstf']?? '');
	$viewempopr= trim($data['viewempopr']?? '');
	$viewemphl= trim($data['viewemphl']?? '');
	
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="title") {
				$ititle++; 
				$ArrTitle[$ititle]=$data['sectionname']?? '';
			}
		}
	}		
	return $ArrTitle;
}


	function Cek_Access_ListComp($field,$keico_username){
		
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		//echo "159 ".$sqlquery."<br>";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
		$grpcompaccessa=trim($data['grpcompaccessa']?? '');
		$viewnotcomplete= trim($data['viewnotcomplete']?? '');
		$viewallemployee= trim($data['viewallemployee']?? '');
		$viewempstf= trim($data['viewempstf']?? '');
		$viewempopr= trim($data['viewempopr']?? '');
		$viewemphl= trim($data['viewemphl']?? '');
		
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys	
		$comp= explode(",",$companyids);
		$i=1;
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="company") {
					$icompany++; 
					if ($icompany > 1) {$company=$company." OR ";}
					
					if (!empty($companyids)){
						$company=$field." LIKE '%$comp[$i]%'";
					}else{
						$company.=" (".$field." LIKE '%".$data['sectionname']."%')";
					}
				} 
			}
		}		
		return $company;	
	}


	function Cek_Access_ListDiv($field,$keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
		$grpcompaccessa=trim($data['grpcompaccessa']?? '');
		$viewnotcomplete= trim($data['viewnotcomplete']?? '');
		$viewallemployee= trim($data['viewallemployee']?? '');
		$viewempstf= trim($data['viewempstf']?? '');
		$viewempopr= trim($data['viewempopr']?? '');
		$viewemphl= trim($data['viewemphl']?? '');
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`,`grpdiv`, `sectionname`, `sectionstatus`, `sectionid` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa' and `active`='c'";
		// echo "195 =>".$sqlquery."<br/>";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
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
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
		$grpcompaccessa=trim($data['grpcompaccessa']?? '');
		$viewnotcomplete= trim($data['viewnotcomplete']?? '');
		$viewallemployee= trim($data['viewallemployee']?? '');
		$viewempstf= trim($data['viewempstf']?? '');
		$viewempopr= trim($data['viewempopr']?? '');
		$viewemphl= trim($data['viewemphl']?? '');
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionid`,`sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="dept") {
					$idept++; 
					if ($idept > 1) {$dept=$dept." OR ";}
					$dept=$dept." (".$field." = '".$data['sectionid'].",".$data['sectionname']."')";
				} 
			}
		}
		return $dept;
	}

	function Cek_Access_ListTitle($field,$keico_username){
		
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']?? '');
		$grpcompaccessa=trim($data['grpcompaccessa']?? '');
		$viewnotcomplete= trim($data['viewnotcomplete']?? '');
		$viewallemployee= trim($data['viewallemployee']?? '');
		$viewempstf= trim($data['viewempstf']?? '');
		$viewempopr= trim($data['viewempopr']?? '');
		$viewemphl= trim($data['viewemphl']?? '');
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="title") {
					$ititle++; 
					if ($ititle > 1) {$title=$title." OR ";}
					$title=$title." (".$field." LIKE '%".$data['sectionname']."%')";
				} 
			}
		}
		 
		if ($ititle > 1) {$title=$title." OR ";}
		$title=$title." (".$field." = '')";

		return $title;
	}



	function Cek_Access_ListPos($field){
		$int=0;$arrPos=array();$pos="";
		$myquery="select `positionid`, `descr` from `tbtpositiona`";
		$execute=sql_query($myquery);
		while($sql=sql_fetch_array($execute, MYSQLI_ASSOC)){
			$int++;
			$arrPos[$int]=$sql['positionid'].",".$sql['descr'];
		}
		$pos=($pos)?? '';
		for($i=1;$i<=count($arrPos);$i++){
			if ($i > 1) {$pos=$pos." OR ";}
			$pos=$pos." (".$field." LIKE '%".$arrPos[$i]."%')";
		}		
		if ($i > 1) {$pos=$pos." OR ";}		
		$pos=$pos." (".$field." = '')";
		
		return $pos;
	}


?>