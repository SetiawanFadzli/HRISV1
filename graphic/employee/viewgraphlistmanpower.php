<?php	
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";

	getSystem();
	//echo "6 ".getMyCookies("criteria")." 1- ".$_GET['data']." 2- ".$_GET['cat']." 3- ".$_GET['list']."<br/>";
	$criteria=getMyCookies("criteria");		
	$keico_username=getMyCookies("keico_username");
	$company=getMyCookies("companyid");
	$data=$_GET['data'];
	$cat=$_GET['cat'];
	$list=$_GET['list'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />

</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>List <?php echo $data;?></span></p><br />
	<table width="625" height="100" border="0">
	<?php

		switch (strtolower($criteria)){
			case "division":
				
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`branchfrid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `branchfrid`='$company' ";
					}	
					if(!empty($where))$where=" AND ".$where;
					$strsql="SELECT * from `tbtdivisiona` where divisionid='$data' ".$where;				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,divisionid,empcatid FROM `tbempinfa` ";
					$query .= "where `divisionid`='".$dr['divisionid'].",".$dr['divisionname']."'";	

					if ($cat!=''){
						$query.=" and empcatid='".$cat."'";
					}
					$query.=" order by empcatid,firstname";

				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					if(!empty($where))$where=" AND ".$where;
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,divisionid FROM `tbempinfa` ";
					$query .= "where (`divisionid` = '' or divisionid is null) ".$where;	
				}
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
						<td>Division</td>
						<td>Category</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					list($diid,$diname)=explode(",",$dr['divisionid']);
					$empcat=explode(",",$dr['empcatid']);
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$diname</td>
							<td>$empcat[1]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "department":	
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`branchfrid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					
					$strsql="SELECT * from `tbtdepta` where deptid='$data' ".$where;				
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,deptid,empcatid FROM `tbempinfa` ";
					$query .= "where `deptid`='".$dr['deptid'].",".$dr['deptname']."'";	
					if ($cat!=''){
						$query.=" and empcatid='".$cat."'";
					}
					$query.=" order by empcatid,firstname";
				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,deptid FROM `tbempinfa` ";
					$query .= "where (`deptid`='' or deptid is null) ".$where;	
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
						<td>Department</td>
						<td>Category</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					list($deid,$dename)=explode(",",$dr['deptid']);
					$empcat=explode(",",$dr['empcatid']);
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dename</td>
							<td>$empcat[1]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "title":	
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`division`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;

					$strsql="SELECT * from `tbttitlea` where titleid='$data' ".$where;
					$db=sql_query($strsql);
					$dr=sql_fetch_array($db,MYSQLI_ASSOC);
					
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where1=" (".$company.")";
					}else {
						$where1=" (".$company.")";
					}	
					
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where1))$where1.=" and ";
						$where1.=" (".$divisi.")";
					}
					if(!empty($where1))$where1=" AND ".$where1;
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='".$dr['titleid'].",".$dr['titlename']."' ".$where1;	
				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" (".$company.")";
					}	
					
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where1.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='' or titleid is null ".$where;		
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Title</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[titleid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "gender":				
				if($data<>"NULL"){	
					if(empty($company)){
						$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `tbempinfa`.`companyid`='$company' ";
					}
					$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
					if(!empty($div)){
						if(!empty($where))$where.=" AND ";
						$where.=" (".$div.") ";
					}
					$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
					if(!empty($deptid)){
						if(!empty($where))$where.=" AND ";
						$where.=" (".$deptid.") ";
					}
					$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
					if(!empty($title)){
						if(!empty($where))$where.=" AND ";
						$where.=" (".$title.") ";
					}
					if(!empty($where))$where=" Where ".$where;	
						
					$query = "SELECT * FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			
						//echo $query;
					$execute=sql_query($query);
					$row=sql_fetch_array($execute,MYSQLI_ASSOC);

					$kode[1]="M";
					$dept[1]="Male";
					$query = "SELECT * FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
					$query .= " AND substr(`genderid`,3,1)='$data' ";
					//=====================================
				}else{
					//cek ke employee
					$query = "SELECT `tbemppersinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,`tbemppersinfa`.`genderid` FROM `tbemppersinfa` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` ";
					$query .= "where `tbemppersinfa`.`genderid`=''".$where;
					//echo $query;
				}
				
				$db=sql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Gender</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[genderid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "turnover":	
				//cek ke employee
				if (strtolower($list)=='resign'){
					$jumdata=strlen($data);
					if ($jumdata==4){
						$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
								As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
								SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
								`resigndate`, `hiredate`, `pointofdate`
								from `tbempinfa` WHERE date_format(resigndate,'%Y')='$data' ";
					}else{
						//perbulan
						list($yy,$mm,$dd)=explode("-",$data);
						if ($mm==1){
							$startb=$yy."-01-01";
							$endb=$yy."-03-31";	
						}elseif ($mm==4){
							$startb=$yy."-04-01";
							$endb=$yy."-06-30";	
						}elseif ($mm==7){
							$startb=$yy."-07-01";
							$endb=$yy."-09-30";	
						}elseif ($mm==10){
							$startb=$yy."-10-01";
							$endb=$yy."-12-31";	
						}

						$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
								As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
								SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
								`resigndate`, `hiredate`, `pointofdate`
								from `tbempinfa` WHERE `resigndate` between '".$startb."' and '".$endb."'";							  
					}
					if ($cat<>""){
						$query.=" AND `empcatid`='$cat' ";
					}
					$query.=" order by resigndate";
					//$query="SELECT  * from `tbempinfa` where date_format(resigndate,'%Y')='$data' 
					//and (resign_aktif='u' or resign_aktif='') order by resigndate";
				}elseif (strtolower($list)=='join'){
					$jumdata=strlen($data);
					if ($jumdata==4){
						$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
								As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
								SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
								`resigndate`, `hiredate`, `pointofdate`
								from `tbempinfa` WHERE date_format(pointofdate,'%Y')='$data' ";	
					}else{
						//perbulan
						list($yy,$mm,$dd)=explode("-",$data);
						if ($mm==1){
							$startb=$yy."-01-01";
							$endb=$yy."-03-31";	
						}elseif ($mm==4){
							$startb=$yy."-04-01";
							$endb=$yy."-06-30";	
						}elseif ($mm==7){
							$startb=$yy."-07-01";
							$endb=$yy."-09-30";	
						}elseif ($mm==10){
							$startb=$yy."-10-01";
							$endb=$yy."-12-31";	
						}

						$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
								As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
								SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
								`resigndate`, `hiredate`, `pointofdate`
								from `tbempinfa` WHERE `pointofdate` between '".$startb."' and '".$endb."'";							  
					}
					if ($cat<>""){
						$query.=" AND `empcatid`='$cat' ";
					}
					$query.=" order by pointofdate";
					//$query="SELECT  * from `tbempinfa` where date_format(hiredate,'%Y')='$data' order by hiredate";	
				}
				//echo "327 ".$query."<br/>";
				$db=sql_query($query);
				?><table width="1000" height="10" border="1">
					<tr bgcolor="#F3F3F3">
                    	<td align="center">No</td>
                    	<td align="center">Empid</td>
                        <td align="center">Name</td>
						<td align="center">Division</td>
                        <td align="center">Department</td>
						<td align="center">Status</td>
						<td align="center">Category</td>
						<td align="center">Active</td>
                        <?php if (strtolower($list)=='resign'){
							?><td align="center">Resign Date</td><?php
						}else{?>
                        <td align="center">Join Date</td><?php }?>
                    </tr>
				<?php
				$n=0;
				while ($dr=sql_fetch_array($db,MYSQLI_ASSOC)){
					$n++;					
						echo "<tr bgcolor=\"#F3F3F3\">
								<td>$n</td>
								<td>$dr[empid]</td>
								<td>$dr[fullname]</td>
								<td>$dr[divisionid]</td>
								<td>$dr[deptid]</td>
								<td>$dr[empstsid]</td>
								<td>$dr[empcatid]</td>
								<td>$dr[empactive]</td>";
								if (strtolower($list)=='resign'){
						echo "
								<td>$dr[resigndate]</td>";
								}else{
						echo "									
								<td>$dr[pointofdate]</td>
							</tr>";
								}
				}?></table><?php
				
				
				break;
		}
	?>
	</table><br><br><br>
    <input type="button" name="btnclose" id="btnclose" onClick="window.close();" value="     close     " />
</body>
</html>
