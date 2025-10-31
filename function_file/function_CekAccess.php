<?php
if(function_exists("Cek_Access_Comp")){
}else{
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
}

if(function_exists('Cek_Access_Div')){
}else{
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
}

if(function_exists("Cek_Access_Dept")){
}else{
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
}

if(function_exists("Cek_Access_Title")){
}else{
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
}

if(function_exists("Cek_Access_ListComp")){
}else{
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
}

if(function_exists("Cek_Access_ListDiv")){
}else{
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
}

if(function_exists("Cek_Access_ListDept")){
}else{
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
}

if(function_exists("Cek_Access_ListTitle")){
}else{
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
}

if(function_exists('Cek_Access_ListPos')){
}else{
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
}
