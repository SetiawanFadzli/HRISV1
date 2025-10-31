<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipneedlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Needed By Employees";
	
	if($arrmenuread[$fndmenu]!="c"){
		// echo "Tes";
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipneedlista.php"); 
		exit;
	}
	
	/*echo "Empid=>".getMyCookies("empidcookies");
	exit;*/
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		// sql_query("DELETE FROM `tbequipempneed` WHERE `empid`='$empid'");
		$keico_username=getMyCookies("keico_username");
		$quantity=1;
		$num=$_POST['num'];
		$sukses=0;
		for($c=1;$c<=$num;$c++){
			if($_POST['chk'.$c]=="on"){
				$toolid=$_POST['toolid'.$c];
				$toolname=$_POST['toolname'.$c];
				$category=$_POST['category'.$c];
				$condition=$_POST['condition'.$c];
				$ownership=$_POST['ownership'.$c];
				$dtsubmit=$_POST['dtsubmit'.$c];
				sql_query("DELETE FROM `tbequipempneed` WHERE `empid`='$empid' AND `toolid`='$toolid'");
				sql_query("INSERT INTO `tbequipempneed`(`toolid`, `toolname`, `quantity`, `category`, `condition`, `ownership`, `empid`, `username`, `dated`, `datesubmit`) VALUES('$toolid', '$toolname', '$quantity', '$category', '$condition', '$ownership', '$empid', '$keico_username', '".date("Y-m-d")."', '$dtsubmit')");
				$sukses++;
			}
		}
		if($sukses==0){
			echo "<script language='javascript'>alert('Choose 1 item');window.location.href='?menu=tbequipneeda.php&id=".$empid."';</script>";
		}else{
			echo "<script language='javascript'>alert('Save Process Success');window.location.href='?menu=tbequipneedlista.php';</script>";
		}
		
		// echo "masuk sini";
		// exit;
	}
	
	$empid=$_GET['id'];
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=($r['companyid']==""?"All Branch":$r['companyid']);
		$positionid=($r['positionid']==""?"All Branch":$r['positionid']);
		$divisionid=($r['divisionid']==""?"All Branch":$r['divisionid']);
		$deptid=($r['deptid']==""?"All Branch":$r['deptid']);
		$titleid=($r['titleid']==""?"All Branch":$r['titleid']);
		$empcatid=$r['empcatid'];
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}	
	
	

	

	 
?>
<html>
<head>
<title>Employee - All Log Employee</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
	$(document).ready( function () {
		j=parseInt(document.getElementById("num").value);
		
		for (i=1;i<=j;i++){
			$( "#dtsubmit" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#dtsubmit" + i ).datepicker( "option", "showAnim", "slideDown" );
			X=document.getElementById("chk"+ i);
			// alert(X.checked);
			if(X.checked == true){
				document.getElementById("dtsubmit" + i).disabled = false;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "white"; 
			}else{
				document.getElementById("dtsubmit" + i).disabled = true;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "grey"; 
			}
		}
	});
	function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'equipment'){linkPage='<?php echo $_SERVER["PHP_SELF"];?>?menu=tbequipadda.php&id=<?php echo $_GET['id'];?>';}
		window.location=linkPage + "&" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneeda.php&action=delete&form=' + varPage + "&" + varParam;
		}
	}
	
	function chgstatus(varid){
		X=document.getElementById("chk"+ varid);
			
		if(X.checked == true){
			document.getElementById("dtsubmit" + varid).disabled = false;
			document.getElementById("dtsubmit" + varid).style.backgroundColor = "white"; 
		}else{
			document.getElementById("dtsubmit" + varid).disabled = true;
			document.getElementById("dtsubmit" + varid).style.backgroundColor = "grey"; 
		}
	}
	
	function tanyasave(){
		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{
			return false;
		}
		
	}
	
	function validData(){
		j=parseInt(document.getElementById("num").value);
		for (i=1;i<=j;i++){
			
			X=document.getElementById("chk"+ i);
			
			if(X.checked == true){
				Z=document.getElementById("dtsubmit" + i).value;
				
				if(Z==""){
					document.getElementById("dtsubmit" + i).style.borderColor = "red";
					alert('Please Input Date Submit');
					return false;
				}				
			}
		}
	}
</script>	
</head>

<body><p class="title_top_content">Equipment Needed by Employees</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneeda.php">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Sorting Method</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
    <tr>
      <td width="123"><strong>Emp ID</strong></td>
      <td width="270"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
      <td width="161"><strong style="display:none">Immediate Supervisor</strong></td>
      <td><input style="display:none" name="supervisor" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
    </tr>
    <tr>
      <td scope="row"><strong>Full Name</strong></td>
      <td width="270"><input name="fullname" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
      <td scope="row"><strong style="display:none">Place Of Job</strong></td>
      <td><input style="display:none" name="place" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
    </tr>
    <tr>
      <td scope="row"><strong>Company</strong></td>
      <td width="270"><input name="companyid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="companyid" value="<?php echo $companyid; ?>" size="40" <?php echo $property;?>/></td>
      <td><strong style="display:none">Job Description</strong></td>
      <td width="270" rowspan="5" valign="top"><textarea style="display:none" name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
    </tr>
    <tr>
      <td scope="row"><strong>Position</strong></td>
      <td width="270"><input name="positionid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="positionid" value="<?php echo $positionid; ?>" size="30" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Division</strong></td>
      <td><input name="divisionid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="divisionid" value="<?php echo $divisionid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="22"><strong>Department</strong></td>
      <td width="270"><input name="deptid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="deptid" value="<?php echo $deptid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Category</strong></td>
      <td width="270"><input name="empcatid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empcatid" value="<?php echo $empcatid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
  </table>
</div>

  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>List of Submited Equipment</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <!--<a href="javascript:void();" onClick="gotoLink('', 'equipment')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EQUIPMENT</span></a><br />-->
        <br />
        
		<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="10" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="250" align="center">
								<strong>Equipment Name</strong>
							</th>
							<th width="250" align="center" style="<?php echo $border1;?>">
								<strong>Condition</strong>
							</th>
							<th  width="250" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th  width="250" align="center" style="<?php echo $border1;?>">
								<strong>Date Submit</strong>
							</th>
							<th  width="250" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php	
						$FROM="`tbequipment`";//
						$now=date("Y-m-d");
						

						$query="select * from ".$FROM." WHERE ((`empcatid`='' || `empcatid`='".$empcatid."') AND (`titleid`='' || `titleid`='".$positionid."') AND (`deptid`='' || `deptid`='".$deptid."') AND (`divisionid`='' || `divisionid`='".$divisionid."') && (`empid`='')) OR (`empid`='".$empid."')";
						// echo "364 =>".$query."<br/>";
						$Q=sql_query($query);
						$i=0;
									
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							
							$SQ="select * from `tbequipempneed` WHERE `empid`='$empid' AND `toolid`='".$D['toolid']."'";
							$QQ=sql_query($SQ);
							$DQ=sql_fetch_array($QQ,1);
							
							if($DQ){
								if($DQ['returned']<>'1'){
									$CQ="checked='checked'; disabled";
									$EQ="readonly";
								}else{
									$CQ="";
									$EQ="";
								}
							}else{
								$CQ="";
								$EQ="";
							}
						?>
					<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									
									<input onChange="chgstatus(<?php echo $i;?>)" id='chk<?php echo $i;?>' type="checkbox" name="chk<?php echo $i;?>" <?php echo $CQ;?>/>
									<input type="textbox" name="toolid<?php echo $i;?>" value="<?php echo $D['toolid'];?>" style="display:none;"/>
									<input type="textbox" name="toolname<?php echo $i;?>" value="<?php echo $D['toolname'];?>" style="display:none;"/>
									<input type="textbox" name="category<?php echo $i;?>" value="<?php echo $D['category'];?>" style="display:none;"/>
									<!--<input type="textbox" name="condition<?php echo $i;?>" value="<?php echo $D['condition'];?>" style="display:none;"/>-->
									<input type="textbox" name="ownership<?php echo $i;?>" value="<?php echo $D['ownership'];?>" style="display:none;"/>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php echo $D['toolname'];?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php
										if(($DQ['toolid']<>"") && ($DQ['returned']<>"1")){
									?>
											<input size="10px"  type="text" id="condition<?php echo $i;?>" name="condition<?php echo $i;?>" value="<?php echo $DQ['condition'];?>" readonly="readonly"/>
									<?php
										}else{
											
											if($DQ['toolid']<>""){
												if($DQ['returned']=="1"){
													$DQ['condition']="";
												}
											}
									?>
											<select name="condition<?php echo $i;?>">
												<option></option>
												<?php
												$S_con="SELECT * FROM `tbequipcond`";
												$Q_con=sql_query($S_con);
												while($D_con=sql_fetch_array($Q_con,1)){
													if($D_con['descr']==$DQ['condition']){
														$ya="selected='selected'";
													}else{
														$ya="";
													}
												?>
													<option <?php echo $ya;?> value="<?php echo $D_con['descr'];?>"><?php echo $D_con['descr'];?></option>
												<?php
												}
												?>
											</select>
									<?php
										}
									?>
									
								
									
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php
										echo $D['category'];//
									?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php
										
										if(($DQ['toolid']<>"") && ($DQ['returned']<>"1")){
											
									?>
											<input style="display:none"  type="text" id="dtsubmit<?php echo $i;?>" name="dpdtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>" readonly="readonly"/>
											<input  type="text" id="stdtsubmit<?php echo $i;?>" name="dtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>" readonly="readonly"/>
									<?php
										}else{
											if($DQ['toolid']<>""){
												if($DQ['returned']=="1"){
													$DQ['datesubmit']="";
												}
											}
									?>
											<input  type="text" id="dtsubmit<?php echo $i;?>" name="dtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>"/>
									<?php
										}
									?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php
									if($DQ['toolid']<>""){
										if($DQ['returned']=="1"){
											// echo "Sudah dipinjam dan dikembalikan pada tanggal ".$DQ['datereturned'];
											echo "";
										}else{
											echo "Belum dikembalikan";
										}
									}else{
										echo "";
									}
									?>
								</td>
							</tr>
						<?php	
						}
						?>
						</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>" id="num"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
		
		
		
		
        </td>
      </tr>
      <tr>
        <td height="5"></td>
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
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
		<input type="submit" name="save" value="   Save   " class="button_other" onClick="return tanyasave();">
        <input type="button" name="back" value=" back to list" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneedlista.php'" class="button_add">
       <!-- <input type="button" name="reset" value="    reset    " id="reset" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneeda.php&id=<?php echo $_GET['id'];?>'"></td>-->
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
<br /><br />
</body>
</html>
