<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipretrnlsta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Needed By Employees";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipretrnlsta.php"); exit;}
	
	// $empid=getMyCookies("empidcookies");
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
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}

	if($_POST["save"]){
		$empid=$_POST['empid'];
		// sql_query("DELETE FROM `tbequipempneed` WHERE `empid`='$empid'");
		$keico_username=getMyCookies("keico_username");
		$quantity=1;
		$num=$_POST['num'];
		$sukses=0;
		for($c=1;$c<=$num;$c++){
			if($_POST['chk'.$c]=="on"){
				$file_name = $_FILES['files'.$c]['name'];
				$file_size =$_FILES['files'.$c]['size'];
				$file_tmp =$_FILES['files'.$c]['tmp_name'];
				$file_type=$_FILES['files'.$c]['type'];		
				$toolid=$_POST['toolid'.$c];
				$toolname=$_POST['toolname'.$c];
				$category=$_POST['category'.$c];
				$condition=$_POST['condition'.$c];
				$ownership=$_POST['ownership'.$c];
				$dtsubmit=$_POST['dtsubmit'.$c];
				$file_name=$empid."^_^".$toolid."^_^".$file_name;
				// echo "52 =>".$file_name."<br/>";
				move_uploaded_file($file_tmp,"image/returnequipment/".$file_name);
				sql_query("INSERT INTO `tbequipempneed` (`toolid`,`datereturned`,`condition_returned`,`empid`, `username`,`dated`,`attach`) VALUES('$toolid','$dtsubmit','$condition','$empid', '$keico_username','".date("Y-m-d")."','$file_name')");
				// sql_query("UPDATE `tbequipempneed` SET `returned`='1', `datereturned`='$dtsubmit', `condition_returned`='$condition' WHERE `empid`='$empid' AND `toolid`='$toolid'");
				$sukses++;
			}
		}
		
		if($sukses==0){
			echo "<script language='javascript'>alert('Choose 1 item');window.location.href='?menu=tbequipreturna.php&id=".$empid."';</script>";
		}else{
			echo "<script language='javascript'>alert('Save Process Success');window.location.href='?menu=tbequipretrnlsta.php';</script>";
		}
		// echo "<script language='javascript'>alert('Save Process Success');window.location.href='?menu=tbequipretrnlsta.php';</script>";
	}
	
	

	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
	
	$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid'";
	$Rquery=sql_query($query);
	$counttable=sql_num_rows($Rquery);

	$countrec=0;
	$arrtoolid=array();
	$arrtoolname=array();
	$arrownership=array();
	$arrcategory=array();
	$arrcondition=array();
	
	
	 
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
		// alert('Tes');
		j=parseInt(document.getElementById("num").value);
		// alert(j);
		for (i=1;i<=j;i++){
			$( "#dtsubmit" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#dtsubmit" + i ).datepicker( "option", "showAnim", "slideDown" );
			X=document.getElementById("chk"+ i);
			
			// alert('s');
			if(X.checked == true){
				document.getElementById("dtsubmit" + i).disabled = false;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "white"; 
			}else{
				document.getElementById("dtsubmit" + i).disabled = true;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "grey"; 
			}
		}
	});
	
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
	
	function gotoLink(varParam, varPage){
		window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipretedta.php&action=edit&form=' + varPage + "&" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipreturna.php&action=delete&form=' + varPage + "&" + varParam;
		}
	}
</script>	
</head>

<body>
<p class="title_top_content">Returned Equipment List</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipreturna.php" enctype="multipart/form-data">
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
      <td width="270"><input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" value="<?php echo $empid; ?>" size="45" <?php echo $property;?>/></td>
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
    <tr style="display:none">
      <td scope="row"><strong>Title</strong></td>
      <td width="270"><input name="titleid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="titleid" value="<?php echo $titleid; ?>" size="40" <?php echo $property;?>/></td>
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
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>History Returned</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							
							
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
								<strong>Date Returned</strong>
							</th>
							<th  width="250" align="center" style="<?php echo $border1;?>">
								<strong>Attachment</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php	
						$FROM="`tbequipempneed`";//
						$now=date("Y-m-d");
						

						$query="select * from ".$FROM." WHERE `empid`='$empid'";
						// echo $query;
						$Q=sql_query($query);
						$i=0;
									
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$S_quip="SELECT * FROM `tbequipment` where `toolid`='".$D['toolid']."'";
							$Q_quip=sql_query($S_quip);
							$D_quip=sql_fetch_array($Q_quip,1);
							$i++;
						?>
					<tr  id="tr_<?php echo $i;?>">
								
								<td align="center" style="<?php echo $border4;?>">
									<?php echo $D_quip['toolname'];?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php echo $D['condition_returned'];?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php
										echo $D_quip['category'];//
									?>
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<?php echo date("d-M-Y",strtotime($D['datereturned']));?>
									<!--<input  type="text" id="dtsubmit<?php echo $i;?>" name="dtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>"/>-->
								</td>
								<td align="center" style="<?php echo $border4;?>">
									<a href="image/returnequipment/<?php echo $D['attach'];?>" target="_blank">
										<?php
											$pecah_attach=explode("^_^",$D['attach']);
											echo $pecah_attach[2];
										?>
									</a>
									<!--<input  type="text" id="dtsubmit<?php echo $i;?>" name="dtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>"/>-->
								</td>
							</tr>
						<?php	
						}
						?>
						</tbody>
					<input type="hidden" name="numhistory" value="<?php echo $i;?>" id="numhistory"/>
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







  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>List of Returned Equipment</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><table width="800" border="0" cellpadding="0" cellspacing="0">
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
								<strong>Date Returned</strong>
							</th>
							<th  width="250" align="center" style="<?php echo $border1;?>">
								<strong>Attachment</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php	
						$FROM="`tbequipment`";//
						$now=date("Y-m-d");
						$query="select * from ".$FROM." WHERE `toolid` in (SELECT `toolid` FROM `tbtpemakaia` WHERE ((`category`='' || `category`='".$empcatid."') AND (`titleid`='' || `titleid`='".$positionid."') AND (`deptid`='' || `deptid`='".$deptid."') AND (`divisionid`='' || `divisionid`='".$divisionid."') and (`empid`='')) OR (`empid`='".$empid."'))";
						$Q=sql_query($query);
						$i=0;
						
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
						
							if(strtolower($D['returnback'])=="ya" || strtolower($D['returnback'])=="on"){
						?>
								<tr  id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input onChange="chgstatus(<?php echo $i;?>)" id='chk<?php echo $i;?>' type="checkbox" name="chk<?php echo $i;?>"/>
										<input type="textbox" name="toolid<?php echo $i;?>" value="<?php echo $D['toolid'];?>" style="display:none;"/>
										<input type="textbox" name="toolname<?php echo $i;?>" value="<?php echo $D['toolname'];?>" style="display:none;"/>
										<input type="textbox" name="category<?php echo $i;?>" value="<?php echo $D['category'];?>" style="display:none;"/>
										<input type="textbox" name="condition<?php echo $i;?>" value="<?php echo $D['condition'];?>" style="display:none;"/>
										<input type="textbox" name="ownership<?php echo $i;?>" value="<?php echo $D['ownership'];?>" style="display:none;"/>
									</td>
									<td align="center" style="<?php echo $border4;?>">
										<?php echo $D['toolname'];?>
									</td>
									<td align="center" style="<?php echo $border4;?>">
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
									</td>
									<td align="center" style="<?php echo $border4;?>">
										<?php
											echo $D['category'];//
										?>
									</td>
									<td align="center" style="<?php echo $border4;?>">
										<input  type="text" id="dtsubmit<?php echo $i;?>" name="dtsubmit<?php echo $i;?>" value="<?php echo $DQ['datesubmit'];?>"/>
									</td>
									<td align="center" style="<?php echo $border4;?>">
										 <input type="file" name="files<?php echo $i;?>" multiple />
									</td>
								</tr>
						<?php	
							}
						}
						?>
						 <tr>
							<Td colspan="2" style="height:10px;"></td>
						 </tr>
						 <tr>
						  <td class="asADS" colspan="5">
							<input type="submit" name="save" value="   Save   " class="button_other" onClick="return tanyasave();">
							<input type="button" name="back" value=" back to list" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipretrnlsta.php'" class="button_add">
							<span style="color:red"> *Centang terlebih dahulu untuk input tanggal pengembalian</span>
							</td>
						</tr>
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
  <!--<table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
		<input type="submit" name="save" value="   Save   " class="button_other" onClick="return tanyasave();">
        <input type="button" name="back" value=" back to list" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipretrnlsta.php'" class="button_add">
	</td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>-->
  </div>
</form>
<br /><br />
</body>
</html>
