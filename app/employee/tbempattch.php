<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Attacment";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplogattach.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogattach.php';
			  </script>";
		exit;
	}
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		$division=$divisions[1];
		$department=$departments[1];
		if(!isset($titles[1])){
			$titles[1]="";
		}
		$title=$titles[1];
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}
	
	if(!isset($_POST['save'])){
		$_POST['save']="";
	}
	  
	if($_POST["save"]){
				
	   $type=$_POST['type'];
	   $filename = $_FILES['attach']['name'];
	   list($tname,$ttype)=explode(".",$filename);
	   $filename = $type."_".$empid.".".$ttype;
	   
	   move_uploaded_file($_FILES['attach']['tmp_name'],'image/picture/attachment/'.$filename);
	   save();				
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid; global $hal; 
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $filename;
		global $type;
				
		$pecah_filename=explode("_",$filename);
		
		$qry="SELECT * FROM tbattacha WHERE empid='$empid' AND type='$type'";
		$mys=sql_query($qry);
		$data=sql_fetch_array($mys,mysqli_assoc);
		if($data){
			$query="UPDATE `tbattacha` SET `img`='$filename',`updated`='$now', `username`='$keico_username' ";
			$query.=" WHERE `empid`='$empid' AND `type`='$type' ";
			$aktif=1;
		}else{
			$query="INSERT INTO `tbattacha` (`empid`, `type`, `img`, `updated`, `username`)";
			$query.=" VALUES ('$empid', '$type', '$filename', '$now', '$keico_username')";
			$aktif=0;
		}
		
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$startdate);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogattach.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
  
  	$property="style='background:#FFF' readonly='readonly'"; 
?>
<html>
<head>
<title>Employee -> Log Employee Attacment</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
</script>
</head>

<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Log Attactment</div>
		<form method="POST" name="frmTable" action="<?php $_SERVER["PHP_SELF"]; ?>?menu=tbempattch.php" enctype='multipart/form-data'>
			<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td height="27"><strong>Emp ID</strong></td>
						<td ><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
						<td ><strong>Full Name</strong></td>
						<td ><input name="fullname" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Division</strong></td>
						<td><input name="division" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $division; ?>" size="30" <?php echo $property;?>/></td>
						<td><strong>Department</strong></td>
						<td><input name="department" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $department; ?>" size="30" <?php echo $property;?>/></td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Position</strong></td>
						<td ><input name="position" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
				</table>
			</div>
			
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Attachment</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="113" height="27"><strong>Type</strong></td>
						<td width="723">
							<input type="text" name="type"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="sick2" id="sick2" value="<?php echo $sicks2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="113" height="27"><strong>Attachment</strong></td>
						<td width="723"><span style="border:1px solid #CCCCCC; border-top:0;">
							<input type="file" name="attach"/>
							</span>        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="sick2" id="sick2" value="<?php echo $sicks2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" valign="top"><strong>Note</strong></td>
						<td><Strong>Format Nama File Attacment: Type_User id, &nbsp;&nbsp; Contoh : &nbsp;&nbsp; &nbsp;&nbsp; Ijazah SMA_1110001.jpg<br/><br/>
								1. Penulisan file diawali dengan nama kategori, &nbsp;&nbsp; Contoh : &nbsp;&nbsp; Ijazah, KTP, SIM, BPJS, DLL.<br/><br/>
								2. Penulisan selanjutnya sisipkan underscore "_" dan nomor UserID karyawan, &nbsp;&nbsp; Contoh : _13009001.<br/><br/>
								3. File yang disimpan berextention JPG.
							</strong>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
			</div>
			
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
							<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php $_SERVER["PHP_SELF"]; ?>?menu=tbemplogattach.php&empid=<?php echo $empid;?>'">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
			
		</form>
	</body>
</html>
