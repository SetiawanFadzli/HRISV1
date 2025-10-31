<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbtlistdivisiona.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	$hal="Organization Division";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistdivisiona.php");exit();}
	
	$sqlquery_sql=($sqlquery_sql)?? '';
	$grpcompaccessa=($grpcompaccessa)?? '';
	

	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$sqlquery_sql_server="SELECT TOP 1 * FROM [dbo].[tbsecusernamea] WHERE [username]='$keico_username'";
	$Rquery=sql_query($sqlquery,$sqlquery_sql);
		
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	$ArrCompany=array();
	
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrCompany[$icompany]=$data['sectionname'];
			} 
		}
	}
	$_GET['action']=$_GET['action']?? '';
	$_POST["save"]=$_POST["save"]?? '';
	
	if($_POST["save"] || $_GET['action']=='change') {
		$divisionname=$_POST['divisionname'];
		$branchfrid=$_POST['branchfrid'];
		$divisionid2=$_POST['divisionid2'];
		$keyname=$_POST['keyname'];
		$code=$_POST['code'];
		
		if(isset($_POST['branchfrid2'])){		
		}else{
			$_POST['branchfrid2']="";
		}
		$branchfrid2=$_POST['branchfrid2'];
		
		if(empty($divisionid2)){
			$sekarang=date("Y-m-d");
			
			$query_cek="select * from tbtdivisionidsetting where `companyid`='$branchfrid' and ('$sekarang' between `datefr` and `datetl`) order by datefr desc limit 1 ";
			$exec=sql_query($query_cek);
			$ada=sql_fetch_array($exec,MYSQLI_ASSOC);
			
			if($ada){
				if(strtolower($ada['type'])=='auto'){
					if(strtolower($ada['based'])=='auto increment'){
						$length=strlen(trim($ada['desc']));
						$query_num="select count(divisionid) as total, max(substring(divisionid,1,".$length.")) as maksimum from `tbtdivisiona` where `branchfrid`='$branchfrid' ";

						$proses=sql_query($query_num);
						$ono=sql_fetch_array($proses,MYSQLI_ASSOC);
						
						if($ono['total'] > 0){
							$nil=intval($ono['maksimum'])+1;
						}else {
							$nil=1;
						}
						$divisionid=sprintf("%0".$length."d",$nil);
						
					}else {
						$nil=trim(ucwords($divisionname));
						$ketemu=strstr($nil," ");
						
						if($ketemu)$div=explode(" ",$nil);
						if(!empty($div)){
							$divisionid="";
							
							for($z=0;$z<count($div);$z++){
								if(!empty($div[$z])){
									$divisionid.=substr($div[$z],0,1);
								}
							}
						}else {
							$divisionid=substr($nil,0,1);
						}
					}
				}else {
					$divisionid=$_POST['divisionid'];					
				}
			}else {
				$divisionid=$_POST['divisionid'];
				
			}
		}else {
			$divisionid=$_POST['divisionid'];
			
		}
		$rpthide="1";
		
		if($_POST['save']){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				save();
			}
		}
	}else{
		$divisionid = getMyCookies("divisionidatts");
		$sqlquery="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='$divisionid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$divisionid=$data['divisionid'];
			$divisionname=$data['divisionname'];
			$keyname=$data['divisionname'];
			$branchfrid=$data['branchfrid'];
			$rpthide=$data['rpthide'];
			$code=$data['code']; 
		}			 
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $divisionid;global $divisionname;global $levels;
		global $rpthide;global $branchfrid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $keyname;global $num; global $uri; global $branchfrid2; global $code;
	
		if (getMyCookies("divisionidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("divisionidatts");
				
				if(strtolower($keyid) != strtolower($divisionid)) {
					cekID($divisionid);
					
					if($num > 0) {
						echo "<script language='javascript'>alert('Division ID has used by another division in list..');</script>";
						$msg="Save process fail.. Division ID has used by another division in list..";
					}else{
						//deleteROW($keyid);
						insertROW();
					}
				}else{					
					//deleteROW($keyid);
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
				cekID($divisionid);
				
				if($num > 0) {
					echo "<script language='javascript'>alert('Division ID has used by another division in list..');</script>";
					$msg="Save process fail.. Division ID has used by another division in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		//echo "172 =>".$query."<br/>";
	  	$hasil=sql_query($query);
	  	
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $divisionid);
				}else{
					Log_User("Update", $hal, getMyCookies("divisionidatts")." => ".$divisionid);				
			
					$query="select * from `tbseccompaccessa` where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					if($r){
						$query="update `tbseccompaccessa` set `sectionid` = '$divisionid', `sectionname` = '$divisionname' ";
						$query.="where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
						sql_query($query);
					}
					
					$query="select * from `tbempinfa` where `divisionid` = '$keyid,$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					if($r){
						$query="update `tbempinfa` set `divisionid` = '".$divisionid.",".$divisionname."' ";
						$query.="where `divisionid` = '$keyid,$keyname'";
						sql_query($query);
					}
					
					$query="select * from `tbtdepta` where `branchfrid` = '$keyid,$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					if($r){
						$query="update `tbtdepta` set `branchfrid` = '".$divisionid.",".$divisionname."' ";
						$query.="where `branchfrid` = '$keyid,$keyname'";
						sql_query($query);
					}
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistdivisiona.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $divisionid;global $divisionname;global $levels;
		global $rpthide;global $branchfrid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $branchfrid2; global $code;
		
		$Rquery="select * from `tbtdivisiona` where `divisionid` = '$divisionid'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
		if ($num==0){
			$query="INSERT INTO `tbtdivisiona` (`divisionid`, `divisionname`, `branchfrid`, `rpthide`, `updated`, ";
			$query.="`username`, `code`) VALUES ('$divisionid', '$divisionname', '$branchfrid', '', '$now', '$keico_username', '$code')";
		}else{
			$query="UPDATE `tbtdivisiona` SET `divisionname`='$divisionname', ";
			$query.="`branchfrid`='$branchfrid', `rpthide`='', `updated`='$now', ";
			$query.="`username`='$keico_username', `code`='$code' where `divisionid` = '$divisionid'";		
		}
	
	}
	
	function deleteROW($id){
		$query="delete from `tbtdivisiona` where `divisionid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtdivisiona` where `divisionid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	$skr=date("Y-m-d");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$query_cek="select * from tbtdivisionidsetting where `companyid`='$companyids' and ('$skr' between `datefr` and `datetl`) order by datefr desc limit 1 ";
	$exec=sql_query($query_cek);
	$ada=sql_fetch_array($exec,MYSQLI_ASSOC);
	
	if($ada){
		if(strtolower($ada['type'])=='auto'){
			$read="Readonly";
		}else {
			$read="";
		}
	}else {
		$read="";
	}
?> 

<html>
	<head>
		<title>Tabel -> Division</title>
		<?php echo $grabber; ?>
		<script language="javascript">	
			function tanyasave(){
				if(confirm("Do yo want to save data ?")){
					return validData();
				}else{			
					return false;
				}
			}
			
			function validData(){
				var a=document.getElementById("divisionid").value;	
				var b=document.getElementById("divisionname").value;		
				var c=document.getElementById("branchfrid").value;
				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ){
					alert ("Required data is empty...");
					return false;
				}		
			}
		</script>
	</head>

	<body>
		<p class="title_top_content">Division</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbtdivisiona.php&action=change">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Division Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Division ID</strong></td>
						<td width="786"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="divisionid" id="divisionid" maxlength="10" value="<?php echo $divisionid; ?>" <?php echo $read;?>/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Division Name</strong></td>
						<?php
							$divisionname=($divisionname)?? '';
						?>
						<td><input name="divisionname" id="divisionname" type="text" onkeyup='CleanSpecialChar(this.value,this);' maxlength="50" value="<?php echo $divisionname; ?>" size="40" />
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="keyname" value="<?php echo $keyname;?>">
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Branch</strong></td>
						<td>
							<select name="branchfrid" id="branchfrid">
								<option value="">== Select One ==</option>
								<?php
									if(!empty($companyids)){
										$comp=explode(",",$companyids);
										$query="select * from `tbtcompanya` where `companyname`='$comp[1]'";
									}else {
										$query="select * from `tbtcompanya`"; 
									}	
									$mysql=sql_query($query);		  
									while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
										$compName=$r['companyname'];
										$branch=$r['companyid'].",".$r['companyname'];
										$branch_name=$r['companyname'];
										$ya=($branch==$branchfrid)?"selected":"";
										echo "<option value='$branch' $ya>$branch_name</option>"; 
									}
								?>
							</select>
							<input type="hidden" name="divisionid2" id="divisionid2" value="<?php echo $divisionid2;?>">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Code for Employee</strong></td>
						<td>
							<?php	$code=($code)?? ''; ?>
							<input type="text" name="code" value="<?php echo $code;?>" id="code"/>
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
							<input type="button" name="cancel" value="     Cancel     " onClick="window.location='<?php echo $uri; ?>?menu=tbtlistdivisiona.php'" class="button_delete">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
				</table>
			</div>
			
		</form>
	</body>
</html>
