<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbtlistdepta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];

	$hal="Table Department";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:{$uri}?menu=tbtlistdepta.php");
		exit();
	}
			
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$sqlquery_sql_server="SELECT TOP 1 * FROM [dbo].[tbsecusernamea] WHERE [username]='$keico_username'";
	$Rquery=sql_query($sqlquery,$sqlquery_sql_server);
	
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $title='';
	if(!isset($grpcompaccessa)){
		$grpcompaccessa="";
	}
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++;
				$ArrDept[$idept]=$data['sectionname'];
			} 
		}
	}
	
	if($keico_username=="everyone"){
		$S="SELECT  * FROM `tbempinfa` WHERE `empid`='".getMyCookies("keico_empid")."'";
		$Q=sql_Query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		list($evdivid,$evdivname)=explode(",",$D['divisionid']);
		$ArrDiv[1]=$evdivname;
	}
	$_GET['action']=$_GET['action']?? '';
	$_POST["save"]=$_POST["save"]?? '';

	if ($_POST["save"] || $_GET['action']=='change'){			
		$deptid=$_POST['deptid'];
		$deptname=$_POST['deptname'];
		$branchfrid=$_POST['branchfrid'];
		$companyid=$_POST['companyid'];
		$keyname=$_POST['keyname'];
		$rpthide="1";
		
	}else{
		$deptid = getMyCookies("deptidatts");
		$S="select * from `tbtdepta` WHERE `deptid`='".$deptid."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		$companyid=$D['companyid']?? '';
		$divisi =$D["branchfrid"]?? '';
		$kodediv=explode(",",$divisi);
		$kodediv[1]=($kodediv[1])?? '';
		$branch=$kodediv[1];
		
		$query="SELECT * FROM `tbtdivisiona` WHERE `divisionname`='$branch' and `branchfrid`='$companyid'";
		$r=sql_query($query);
		while($f=sql_fetch_array($r,MYSQLI_ASSOC)){
			$branchfrid =$f['divisionid'].",".$f['divisionname'];
		}
		$branchfrid=($branchfrid)?? '';

		$sqlquery="SELECT * FROM `tbtdepta` WHERE `deptid`='$deptid' and `companyid`='$companyid' and `branchfrid` like '%$branchfrid%'";
		$Rquery=sql_query($sqlquery);		
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$deptname=$data['deptname'];
			$rpthide=$data['rpthide'];
			$keyname=$data['deptname'];	
		}
	}
	
	if ($_POST['save']){
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{
			save();
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $deptid;global $deptname;global $branchfrid;
		global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $keyname;global $num;global $companyid; global $uri;
	
		if (getMyCookies("deptidatts")!="" && getMyCookies("companyid") !="" && getMyCookies("cabang") !=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("deptidatts");
				$companys=getMyCookies("companyid");
				$kodediv=explode(",",getMyCookies("cabang"));
				$branch=$kodediv[0];
				
				$query="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='$branch' and `branchfrid`='$companys'";
				
				$r=sql_query($query);
				while($f=sql_fetch_array($r,MYSQLI_ASSOC)){
					$cabang =$f['divisionid'].",".$f['divisionname'];
				}
				$sqlquery="SELECT * FROM `tbtdepta` WHERE `deptid`='$keyid' and `companyid`='$companys' and
				branchfrid='$cabang'";
				
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
					$keyname=$data['deptname'];
				}
				
				if(strtolower($keyid) != strtolower($deptid) && strtolower($companys) != strtolower($companyid) && strtolower($cabang) != strtolower($branchfrid)) {
					cekID($deptid,$companyid,$branchfrid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Department ID has used by another department in list..');</script>";
						$msg="Save process fail.. Department ID has used by another department in list..";
					}else{
						//deleteROW($keyid,$companys,$cabang);
						insertROW();
					}
				}else{					
					//deleteROW($keyid,$companys,$cabang);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($deptid,$companyid,$branchfrid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Department ID has used by another department in list..');</script>";
					$msg="Save process fail.. Department ID has used by another department in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $deptid);
				}else{
					Log_User("Update", $hal, getMyCookies("deptidatts")." => ".$deptid);
					
					//tbseccompaccessa
					$query="select * from `tbseccompaccessa` where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if($r){
						$query="update `tbseccompaccessa` set `sectionid` = '$deptid', `sectionname` = '$deptname',`grppt`='$companyid' ";
						$query.="where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
						sql_query($query);
					}
										
					$query="select * from `tbempinfa` where `deptid` = '$keyid,$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if($r){
						$query="update `tbempinfa` set `deptid` = '".$deptid.",".$deptname."',`divisionid` ='$branchfrid' ";
						$query.="where `deptid` = '$keyid,$keyname' ";
						sql_query($query);
					}
					
					//tbtsubdepta
					$query="select * from `tbtsubdepta` where `branchfrid` = '$keyid,$keyname'";
					$mysql=sql_query($query);					
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if($r){
						$query="update `tbtsubdepta` set `branchfrid` = '".$deptid.",".$deptname."' ";
						$query.="where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid'";
						sql_query($query);
					}
					
					//tbttitlea
					$query="select * from `tbttitlea` where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid' 
					and `division` ='$branchfrid'";					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if($r){
						$query="update `tbttitlea` set `branchfrid` = '".$deptid.",".$deptname."' ";
						$query.="where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid' and `divisionid` ='$branchfrid'";
						sql_query($query);
					}
					
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistdepta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $deptid;global $deptname;global $branchfrid;
		global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $companyid;
		
		$query="INSERT INTO `tbtdepta` (`deptid`, `deptname`, `branchfrid`, `rpthide`, `updated`, ";
		$query.="`username`,`companyid`) VALUES ('$deptid', '$deptname', '$branchfrid', '$rpthide', '$now', '$keico_username','$companyid')";
	}
	
	function deleteROW($id,$company,$divisi){
		$query="delete from `tbtdepta` where `deptid` = '$id' and `companyid`='$company' and `branchfrid`='$divisi'";
		sql_query($query);
	}
	
	function cekID($id,$company,$divisi){
		global $num;
		
		$Rquery="select * from `tbtdepta` where `deptid` = '$id' and `companyid`='$company' and `branchfrid`='$divisi'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
?>

<html>
	<head>
		<title>Tabel -> Department</title>
		<?php echo $grabber; ?>
		<script type = "text/javascript" language="javascript">		
			function tanyasave(){
				if(confirm("Do yo want to save data ?")){
					return validData();
				}else{			
					return false;
				}
			}
			
			function validData(){
				var a=document.getElementById("deptid").value;	
				var b=document.getElementById("deptname").value;		
				var c=document.getElementById("branchfrid").value;
				var d=document.getElementById("companyid").value;
				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")==""){
					alert ("Required data is empty...");
					return false;
				}
			}
		</script>
	</head>

	<body>
		<p class="title_top_content">Department</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbtdepta.php&action=change">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Department Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Department ID</strong></td>
						<td width="786"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="10" name="deptid" id="deptid" value="<?php echo $deptid; ?>" />
							<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Department Name</strong></td>
						<?php	$deptname=($deptname)?? ''; ?>
						<td>
							<input name="deptname" id="deptname" type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="50" value="<?php echo $deptname;?>" size="40" />
							<input type="hidden" name="keyname" value="<?php echo $keyname;?>">
							<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Company</strong></td>
						<td>
							<select name="companyid" id="companyid">
							<?php 
								if(!empty($companyids)){			
									$comp=explode(",",$companyids);
									$query="select * from `tbtcompanya` where `companyname`='$comp[1]'";			  
								}else {
									$query="select * from `tbtcompanya`"; 			  
								}	  
								$mysql=sql_query($query);		  
								while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
									$comName=$r['companyname'];
									$branch=$r['companyid'].",".$r['companyname'];
									$branch_name=$r['companyname'];
									$ya=($branch==$companyid)?"selected":"";
									$ya="";
									echo "<option value='$branch' $ya>$branch_name</option>";  
								}
							?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
						</tr>
						<tr>
							<td height="27"><strong>Division</strong></td>		
							<td>		
								<select name="branchfrid" id="branchfrid">        
								<?php 
									$query="select * from `tbtdivisiona` where `branchfrid` ='$companyids'";				  
									$mysql=sql_query($query);
									while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
										$divName=$r['divisionname'];
										$branch=$r['divisionid'].",".$r['divisionname'];
										$branch_name=$r['divisionname'];
										$ketemu=array_search($divName,$ArrDiv);
										if($ketemu<>""){
											$ya=($branch==$branchfrid)?"selected":"";
											echo "<option value='$branch' $ya>$branch_name</option>";  
										}
									}
								?>
								</select>
								<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td></td>
							<td class="asADS">			
								<?php	if($fnmu=='c'){ ?>
											<input type="submit" name="save" value="     Save     " onClick="return tanyasave()" class="button_add" >
								<?php 	} ?>
								<input type="submit" name="reload" value="     Reload     " class="button_other">
								<input type="button" name="cancel" value="     Cancel     " onClick="window.location='<?php echo $uri; ?>?menu=tbtlistdepta.php'" class="button_delete">
								<?php	if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Required</span>
							</td>
						</tr>
					</table>
				</div>
		</form>
	</body>
</html>
