<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_username=getMyCookies('keico_username');
	setMyCookies("equip_asuransi_".$keico_username,"0");
	setMyCookies("toolid_pemakai_".$keico_username,$_GET['toolid']);
	// clearMyCookies("id_pemakai_".$keico_username);
	
	// echo getMyCookies("id_pemakai_".$keico_username);
	
	if($_POST['save_pemakai']){
		$pemakaiid=$_POST['pemakaiid'];
		$pemakai_toolid=$_POST['pemakai_toolid'];
		$empid=$_POST['empid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$positionid=$_POST['positionid'];
		$category = $_POST["category"];
		$date_pemakai=$_POST['date_pemakai'];
		sql_query("DELETE FROM `tbtpemakaia` WHERE `id`='$pemakaiid'");
		sql_query("INSERT INTO `tbtpemakaia` (`toolid`,`empid`,`divisionid`,`deptid`, `positionid`,`category`,`date_pemakai`, `updated`,`username`) VALUES('$pemakai_toolid','$empid','$divisionid','$deptid', '$positionid','$category','$date_pemakai', '".date("Y-m-d H:i:s")."','$keico_username')");
		
		setMyCookies("equip_pemakai_".$keico_username,"1");
		// setMyCookies("equip_london_".$keico_username")
		echo "<script>
				//top.mainFrame.document.location.reload();
				parent.frames.document.getElementById('cboxClose').click();
			</script>";
	}else{
		$pemakaiid=$_GET['idpemakai'];
		if($pemakaiid==""){
			if($_GET['action']=="add"){
				setMyCookies("id_pemakai_".$keico_username,"");
			}else{
				$pemakaiid=getMyCookies("id_pemakai_".$keico_username);
			}
		}
		if($pemakaiid<>""){
			setMyCookies("id_pemakai_".$keico_username,$pemakaiid);
			$S_pemakai="select * from `tbtpemakaia` where `id`='$pemakaiid'";
			$Q_pemakai=sql_query($S_pemakai);
			$D_pemakai=sql_fetch_array($Q_pemakai,1);
			$empid=$D_pemakai['empid'];
			$S_pemakai_empid="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			$Q_pemakai_empid=sql_query($S_pemakai_empid);
			$D_pemakai_empid=sql_fetch_array($Q_pemakai_empid,1);
			$name_pemakai=$D_pemakai_empid['firstname']." ".$D_pemakai_empid['midname']." ".$D_pemakai_empid['lastname'];
			$divisionid=$D_pemakai['divisionid'];
			$deptid = $D_pemakai['deptid'];
			$positionid=$D_pemakai['positionid'];
			$category = $D_pemakai["category"];
			$date_pemakai = $D_pemakai['date_pemakai'];
		}
	}
	
	if (strtolower($_GET["action"]) == "findemp") {
		$findid = $_POST["tfind"];
		$load = "onLoad='showFind(); changePeriode();'";
	} else if (strtolower($_GET["action"]) == "selected") {
		$empid = $_GET["empid"];
		$_GET['toolid']=getMyCookies("toolid_pemakai_".$keico_username);
		$S_pemakai_empid="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q_pemakai_empid=sql_query($S_pemakai_empid);
		$D_pemakai_empid=sql_fetch_array($Q_pemakai_empid,1);
		$name_pemakai=$D_pemakai_empid['firstname']." ".$D_pemakai_empid['midname']." ".$D_pemakai_empid['lastname'];
		$divisionid=$D_pemakai_empid['divisionid'];
		$deptid = $D_pemakai_empid['deptid'];
		$positionid=$D_pemakai_empid['positionid'];
		$category = $D_pemakai_empid["empcatid"];
		$page = 1;
	} else if ($_GET['action'] == "change") {
		$empid = $_POST["empid"];
		$divisionid=$_POST["divisionid"];
		$category = $_POST["category"];
		$_GET['toolid']=getMyCookies("toolid_pemakai_".$keico_username);
	}
	
	
	
	
	
?>
<html>
<head>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<?php 
$grabber= setScriptPayroll();
echo $grabber; ?>

<script language="javascript">	
	$(function() {	
		$( "#date_pemakai" ).datepicker({ 
			changeYear:false,                        
			changeMonth:false,
			dateFormat: 'yy-mm-dd'
		});
	
		$( "#date_pemakai" ).datepicker( "option", "showAnim", "slideDown" );
		
		$('#lookup').DataTable({});
	});
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var skillid=frm.skillid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (skillid!="" || descr!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{		
			alert('Required is empty..');
			return false;
		}
	}
	
	function showWait() {
			var wait = document.getElementById("wait").style;
			var container = document.getElementById("container").style;
			wait.display = "block";
			wait.top = "75px";
			container.display = "none";
		}

		function showBack() {
			var wait = document.getElementById("wait").style;
			var container = document.getElementById("container").style;
			wait.display = "none";
			container.display = "block";
		}

		function showDefault() {
			document.getElementById("container").style.display = "block";
			document.getElementById("srcEMP").style.display = "none";
			document.getElementById("wait").style.display = "none";
		}

		function showFind() {
			document.getElementById("container").style.display = "none";
			document.getElementById("srcEMP").style.display = "block";
			var likeslide = $(function() {
				$("#container").hide("drop", {
					direction: "down"
				}, 1000);
			});
			var likeslide = $(function() {
				$("#srcEMP").show("drop", {
					direction: "down"
				}, 1000);
			});
		}
		
		$(document).on('click', '.pilih', function (e) {
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');
			
			$('#myModal').modal('hide');
		});
	
</script>
</head>

<body <?php echo $load; ?>>
<p class="title_top_content">Pemakai</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequippemakaia.php&action=change&toolid="<?php echo $_GET['toolid'];?>>
  <div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Pemakai Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="text" value="<?php echo $_GET['toolid'];?>" name="pemakai_toolid" style="display:none"/>
      <!--<tr style="display:none;">-->
     <tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="pemakaiid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $pemakaiid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
						<td width="123" height="27"><strong>Employee ID</strong></td>
						<td width="713">
							<?php
							if (strtolower($keico_username) != "everyone") {
							?>
								<input id="empid" name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
								<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
								<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
							<?php
							} else {
							?>
								<input id="empid" name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
							<?php
							}
							?>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name_pemakai; ?>" style="background:#FFF">
						</td>
					</tr>
					<tr style="display:none">
						<td height="27" valign="middle"><strong>Company</strong></td>
						<td>
							<?php
							if (strtolower($keico_username) == "everyone") {
							?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
							<?php
							} else {
							?>
								<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
									<?php
									$comp = explode(",", $companyids);

									/*if (!empty($companyids)){
												$query="SELECT * FROM `tbtcompanya` where `companyid`='$comp[0]'";
											}else{*/
									$query = "SELECT * FROM `tbtcompanya`";
									/*echo "<option value=\"\" >*</option>";
											}*/
									$Rquery = sql_query($query);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$compName = $data['companyname'];
										$companys = $data['companyid'] . ',' . $data['companyname'];
										// $find=array_search($compName, $ArrComp);
										// if($find){
										$ya = (strtolower($companys) == strtolower($companyid)) ? " selected" : "";
										echo "<option value='$companys'{$ya}>$compName</option>";
										// }
									}
									?>
								</select>
							<?php
							}
							?>
						</td>
					</tr>
					
					<tr>
						<td height="15"><strong>Division</strong></td>
						<td>
							<?php
								if(strtolower($keico_username) == "everyone"){
									list($ddid,$ddname)=explode(",",$deptid);
							?>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ddname; ?>" style="width: 275px;" readonly>
									<input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
								} else {
							?>
									<select name="divisionid" id="divisionid" onChange="frmTable.submit();">
										<option value="" >* </option>
										<?php 
											
											$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY divisionname";
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
												$divName=$data['divisionname'];
												$divs=$data['divisionid'].','.$data['divisionname'];
												
												$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
												echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
												
											} 
										?>
									</select>
									
							<?php
								}
							?>
						</td>
					</tr>
					<?php
					if (getMyCookies("keico_username") <> "everyone") {
					?>
						<tr>
							<td height="27" valign="middle"><strong>Department</strong></td>
							<td>
								<select name="deptid" id="deptid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtdepta` WHERE `branchfrid`='$divisionid' ORDER BY `deptname` ASC";
									$Rquery = sql_query($sqlquery);
									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$key = $data['deptid'] . ',' . $data['deptname'];

										$ya = (strtolower($key) == strtolower($deptid)) ? " selected" : "";

										echo "<option value='$key'{$ya}>$key</option>";
									}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Position</strong></td>
							<td>
								<select name="positionid" id="positionid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
									$Rquery = sql_query($sqlquery);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$key = $data['positionid'] . ',' . $data['descr'];
										$ya = (strtolower($key) == strtolower($positionid)) ? " selected" : "";
										echo "<option value='$key'{$ya}>$key</option>";
									}
									?>
								</select>
							</td>
						</tr>
					<?php
					}
					?>
					<tr>
						<td width="123" height="27" scope="row"><strong>Category</strong></td>
						<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();">
								<!--onChange="changePeriode();">-->
								<option value="">==Select One==</option>
								<?php
								$arrcat = array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
								for ($i = 1; $i <= count($arrcat); $i++) {
									$categoryid = $arrcat[$i];
									$ya = (strtolower($category) == strtolower($categoryid)) ? "selected" : "";
									echo "<option value=\"$categoryid\" $ya>$categoryid</option>";
								}
								?>
							</select>
							
						</td>
					</tr>
					<tr>
						<td width="123" height="27" scope="row"><strong>Tanggal Pemakaian</strong></td>
						<td width="713">
							<input type="text" id="date_pemakai" required name="date_pemakai" value="<?php echo $date_pemakai;?>"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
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
          <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			
            <input type="submit" name="save_pemakai" class="button_add" value="Save" onClick="return tanyasave()">
			
            <!--<input type="submit" name="reload" class="button_other" value="Reload">-->
            
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
	
	</div>
	
	<!-- Modal -->
			<div class="modal fade" id="myModal" role="dialog">
				<div class="modal-dialog" style="width:800px">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Look UP Employee</h4>
						</div>

						<div class="modal-body">
							<table id="lookup" class="table table-bordered table-hover table-striped">
								<thead>
									<tr>
										<th>Empid</th>
										<th>NIK</th>
										<th>Fullname</th>									
										<th>Department</th>
										<th>Position</th>
										<th>Category</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;		
									$query=setQueryeqprequestby($keico_username);														
									$sql = sql_query ($query);
									while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
										<tr class="pilih"  onClick="window.location='settings.php?menu=tbequippemakaia.php&action=selected&empid=<?php echo $key['empid'];?>'">
											<td><?php echo $key['empid']; ?></td>
											<td><?php echo $key['NIK']; ?></td>
											<td><?php echo strtoupper($key['fullname']); ?></td>										
											<td><?php 
												$dept=explode(",",$key['deptid']);
												echo $dept[1]; ?>
											</td>

											<td><?php 
												$post=explode(",",$key['positionid']);
												echo $post[1]; ?>
											</td>
											
											<td><?php 
												$empc=explode(",",$key['empcatid']);
												echo $empc[1]; ?>
											</td>			
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>  
						</div>


						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					  </div>
				</div>
			</div>
			<!--- end modal -->
	
</form>

<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptpayslipgajia.php&action=findemp" method="post">
	<?php printListEmp("frmsearch"); ?>
</form>

</body>
</html>

