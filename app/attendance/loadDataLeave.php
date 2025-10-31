<?php
	session_start();
	error_reporting(0);
	include "../../function_file/function_cookies.php";
	$con=mysqli_connect("localhost","root","");
	mysqli_select_db($con,"hr_hrms_rider");
		
	$FROM="`tbempinfa`";
	
	$now=date("Y-m-d");
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",getMyCookies('keico_username'));
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",getMyCookies('keico_username'));
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",getMyCookies('keico_username'));
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",getMyCookies('keico_username'));
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$WHERE="WHERE (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."') ";
		
	}else{
		$WHERE="WHERE ((".$company.") and (".$division.") AND (".$dept.")) ";
		
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		$WHERE.=" AND (`empactive`='Active')";
	}
	
	if($_POST['filterdiv']<>""){
		$_POST['filterdiv']=str_replace("_","&",$_POST['filterdiv']);
		$WHERE.=" AND (`divisionid`='".$_POST['filterdiv']."')";
	}else{
		$WHERE.="";
	}

	if($_POST['dptFilter']<>""){
		$_POST['dptFilter']=str_replace("_","&",$_POST['dptFilter']);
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
	// echo "44 ".$query."<br/>";
	$Q=MYSQLI_QUERY($con,$query);
	$i=0;
	while($D=MYSQLI_fetch_array($Q,1)){
		$i++;
		
		if(strtolower($D['empactive'])=="not active"){
			$bgcolor="style='color:red;'";
		}else{
			$bgcolor="";
		}
		
		$now=date("Y-m-d");
		$sisacutitahunini="";
		$sisacutitahunlalu="";
		$sisacutibersamatahunini="";
		$sisacuti2tahunlalu="";
		if ($D['empcatid'] <> "3,Harian Lepas"){
			$empid=$D['empid'];
			$empstsid=$D['empstsid'];
			
			if($empstsid=="2,Permanent") { 
				$joindt=$D['hiredate'];
				$hire=substr($joindt,-5,5);
				$leavedt=date('Y')."-".$hire;				
			}elseif($empstsid=="1,Contract") {
				$joindt=$D['pointofdate'];
				$hire=substr($joindt,-5,5);
				$leavedt=date('Y')."-".$hire;			
			}else{
				$leavedt="";
				$leaveexpr ="";
			}
						
			$boljoin=0;
			$dtold=date("Y");
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "543 ".$str."<br>";
			$sql=MYSQLI_QUERY($con,$str);
			$data=MYSQLI_fetch_array($sql,1);
			$sisacutitahunini=$data['rest'];//6-$leavethisyearbeused;
			$tgljoin=$data['birth']; //cuti terbit
			$sisacutitahunini=($sisacutitahunini<0)?"":$sisacutitahunini;
			if ($tgljoin>$now){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek
			$th0=$sisacutitahunini;
			
			$bolexpr1=0;
			$dtold1=date("Y")-1;
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=MYSQLI_QUERY($con,$str1);
			$data1=MYSQLI_fetch_array($sql1,1);
			$sisacutitahunlalu=$data1['rest']; //sisa cuti di 1 tahun lalu
			$tglexpr1=$data1['expired'];
			$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
			if ($tglexpr1<$now){$bolexpr1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$bolexpr2=0;
			$dtold2=date("Y")-2;
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=MYSQLI_QUERY($con,$str2);
			$data2=MYSQLI_fetch_array($sql2,1);
			$sisacuti2tahunlalu=$data2['rest']; //sisa cuti di2  tahun lalu
			$tglexpr2=$data2['expired'];
			$sisacutit2ahunlalu=($sisacutit2ahunlalu<0)?"":$sisacutit2ahunlalu;
			if ($tglexpr2<$now){$bolexpr2=1;}
			$th2=$sisacuti2tahunlalu;
			
			$mk=0;
			if(!isset($joindt)){$joindt="";}
			if($joindt<>""){
				$diff  = date_diff(date_create($joindt), date_create($leavedt));
				$mk=$diff->y;
			}

			if (($empstsid=="1,Contract") && ($mk<10)) {
				$sisacuti2tahunlalu="";
				$sisacutitahunlalu="";
				$sisacutitahunini="";
				$sisacutibersamatahunini="";
			}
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
	
	<td width="100" align="center" style="<?php echo $border4;?>"> <?php echo $D['empid'];?></td>	
	<td width="80" align="center" style="<?php echo $border4;?>"><?php echo $D['NIK'];?></td>
	
	<td width="250" align="LEFT" style="<?php echo $border1;?>"><?php echo $D['firstname']." ".$D['midname']." ".$D['lastname'];?></td>
	
	<td width="60" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($divid,$divname)=explode(",",$D['divisionid']);
			echo $divname;
		?>
	</td>

	<td width="250" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($DPID,$DPNAME)=explode(",",$D['deptid']);
			echo $DPNAME;
		?>
	</td>

	<td width="60" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($catid,$catname)=explode(",",$D['empcatid']);
			echo $catname;
		?>
	</td>

	<td width="50" align="center" style="<?php if($bolexpr2==1){echo "color:red";}?>">
		<?php echo $sisacuti2tahunlalu;?>
	</td>

	<td width="50" align="center" style="<?php if($bolexpr1==1){echo "color:red";}?>">
		<?php echo $sisacutitahunlalu;?>
	</td>

	<td width="50" align="center" style="<?php echo $border4;?>">
		<?php echo $sisacutitahunini;?>
	</td>

</tr>
<?php
	}

	function Cek_Access_ListComp($field,$keico_username){		
		global $con;
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee`, 
		`viewempstf`, `viewempopr`, `viewemphl` FROM `tbsecusernamea` WHERE 
		`username`='$keico_username' and `activestatus`='active'";
		//echo "159 ".$sqlquery."<br>";
		$Rquery=mysqli_query($con,$sqlquery);
		$data=mysqli_fetch_array($Rquery, 1);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		$viewempstf= trim($data['viewempstf']);
		$viewempopr= trim($data['viewempopr']);
		$viewemphl= trim($data['viewemphl']);
		
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys	
		
		$comp= explode(",",$companyids);
		$i=1;
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=mysqli_query($con,$sqlquery);
		while($data=mysqli_fetch_array($Rquery, 1)){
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
			// echo "258 =>".$field."<br/>";
			while($data=mysqli_fetch_array($Rquery, 1)){
				if ($data['active']=='c'){
					if ($data['sectionstatus']=="division") {
						if($data['sectionname']<>" "){
							$idivision++; 
							
							if ($idivision > 1) {$division=$division." OR ";}
							$division.=" (".$field." = '".$data['sectionid'].",".$data['sectionname']."') "; 
							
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
	
	
		function Cek_Access_ListTitle($field,$keico_username){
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
			global $con;
			$myquery="select `positionid`, `descr` from `tbtpositiona`";
			$Rquery=mysqli_query($con,$myquery);
			$data=mysqli_fetch_array($Rquery, 1);
	
			$int=0;
			$arrPos=array();
			$pos="";
			while($sql=mysqli_fetch_array($Rquery, MYSQLI_ASSOC)){
				$int++;
				$arrPos[$int]=$sql['positionid'].",".$sql['descr'];
			}
			for($i=1;$i<=count($arrPos);$i++){
				if(isset($pos)){
				
				}else{
					$pos="";
				}
				if ($i > 1) {$pos=$pos." OR ";}
				$pos=$pos." (".$field." LIKE '%".$arrPos[$i]."%')";
			}
			
			if ($i > 1) {$pos=$pos." OR ";}		
			$pos=$pos." (".$field." = '')";
			
			return $pos;
		}	
?>

<style>
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 300px;
  background-color: #B0C4DE;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  position: absolute;
  z-index: 1;
  bottom: 125%;
  left: 50%;
  margin-left: -60px;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}
</style>
