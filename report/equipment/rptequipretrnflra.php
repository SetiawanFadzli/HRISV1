<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	

	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		$deptid=$D['deptid'];
		$titleid=$D['positionid'];
		setAction();
	}
	
	if($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);
		$name=$_POST["name"];
		$category=$_POST["category"];
		$ownership=$_POST["ownership"];
		$location=$_POST["location"];
		$condition=$_POST["condition"];
		$toolname=$_POST["toolname"];
		$DEPTID=$_POST['deptid'];
		$TITLEID=$_POST['titleid'];
		
		setMyCookies("empid", $empid);
		setMyCookies("name", $name);
		setMyCookies("category", $category);
		setMyCookies("ownership", $ownership);
		setMyCookies("location", $location);
		setMyCookies("condition", $condition);
		setMyCookies("toolname", $toolname);
		
		//$WHERE=" `tbequipsubmita`.`returndate` = '0000-00-00'";
		
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE=" and `tbequipsubmita`.`empid` = '$empid'";
			}else{
				$WHERE=" `tbempinfa`.`empid` = '$empid'";
			}
		}

		

		if(!empty($DEPTID)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`deptid` = '$DEPTID'";
			}else{
				$WHERE.=" `deptid` = '$DEPTID'";
			}
		}

		if(!empty($TITLEID)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`positionid` = '$TITLEID'";
			}else{
				$WHERE.=" `positionid` = '$TITLEID'";
			}
		}

		if(!empty($category)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipempneed`.`category` = '$category'";
			}else{
				$WHERE.=" `category` = '$category'";
			}
		}

		if(!empty($ownership)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipempneed`.`ownership` = '$ownership'";
			}else{
				$WHERE.=" `ownership` = '$ownership'";
			}
		}
		
		if(!empty($condition)){
			if(!empty($WHERE)){
				$WHERE.=" and `condition` = '$condition'";
			}else{
				$WHERE.=" `condition` = '$condition'";
			}
		}
		
		if(!empty($toolname)){
			if(!empty($WHERE)){
				$WHERE.=" and `toolname` = '$toolname'";
			}else{
				$WHERE.=" `toolname` = '$toolname'";
			}
		}
		
		
		// echo "82 =>".$WHERE."<br/>";
		// exit;
		//getMyCookies("queryemp", $WHERE);
		setMyCookies("queryemp", $WHERE);
		
		// echo "93=>".$TITLEID;
		// exit;
		header("location:".$uri."?menu=rptequipretrna.php");
		exit;
	}else{
		$category=getCookies("category");
		$ownership=getCookies("ownership");
		$location=getCookies("location");
		$condition=getCookies("condition");
		$toolname=getCookies("toolname");
	}
	
	clearMyCookies("queryemp");


	function setAction(){
		global $requestid;global $empid;global $name;global $company;global $division;global $dept;
		global $title;global $position; global $countemp;
		
		$query="select `empid` from `tbempinfa`";		
		$mysql=sql_query($query);
		$countemp=sql_num_rows($mysql);

		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company=$row['companyid'];
		$position=$row['positionid'];
		$division=$row['divisionid'];
		$dept=$row['deptid'];
		$title=$row['titleid'];
	}
	$ArrComp=Cek_Access_Comp($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$empid=getMyCookies("keico_empid");
		$s="select * from `tbempinfa` WHERE `empid`='$empid'";
		$q=sql_query($s);
		$d=sql_fetch_array($q,MYSQLI_ASSOC);
		$firstname=$d['firstname'];
		$midname=$d['midname'];
		$lastname=$d['lastname'];
		
		$name=$firstname . " " . $midname ." ". $lastname;
		
	}
?>
<html>
<head>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<title>Employee -> Training Report</title>
<?php 
$grabber= setScriptPayroll();
echo $grabber; ?>
<script language="javascript">
	$(function() {	
		/*$( "#date_pemakai" ).datepicker({ 
			changeYear:false,                        
			changeMonth:false,
			dateFormat: 'yy-mm-dd'
		});*/
	
		// $( "#date_pemakai" ).datepicker( "option", "showAnim", "slideDown" );
		
		$('#lookup').DataTable({});
	});
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Returned Equipment Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptequipretrnflra.php" runat="server" name="frmEMP">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>

      <tr>
        <td height="27" valign="middle"><strong>Employee ID</strong></td>
        <td>
			<input name="empid"  type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" value="<?php echo $empid; ?>" size="22" readonly="readonly">
			<?php
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
			?>
				<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()" />-->
				<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
			<?php
				}
			?>
			</td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Name</strong></td>
        <td><input name="name"  type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" value="<?php echo $name; ?>" size="34" readonly="readonly" style="background:#FFF"/></td>
      </tr>
	  
	  <tr>
							<td height="27" valign="middle"><strong>Department</strong></td>
							<td>
								<select name="deptid" id="deptid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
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
								<select name="titleid" id="titleid">
									<option value="">*</option>
									<?php
									$sqlquery = "SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
									$Rquery = sql_query($sqlquery);

									while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
										$key = $data['positionid'] . ',' . $data['descr'];
										$ya = (strtolower($key) == strtolower($titleid)) ? " selected" : "";
										echo "<option value='$key'{$ya}>$key</option>";
									}
									?>
								</select>
							</td>
						</tr>
      <!--<tr>
        <td width="123" height="27" valign="middle"><strong>Category</strong></td>
        <td width="713">
          <select name="category" id="category">
            <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `category` FROM `tbequipment`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				echo "<option value='".$data['category']."' > ".$data['category']."</option>";
			} 
		?>
            </select>
          </td>
      </tr>-->
     <!-- <tr>
        <td height="27"><strong>Owership</strong></td>
        <td>
        <select name="ownership" id="ownership">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `ownership` FROM `tbequipment`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				echo "<option value='".$data['ownership']."' > ".$data['ownership']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      
      <tr>
        <td height="27"><strong>Condition</strong></td>
        <td>
        <select name="condition" id="condition">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `condition` FROM `tbequipment`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				echo "<option value='".$data['condition']."' > ".$data['condition']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Tool Name ss</strong></td>
        <td>
        <select class="textbox" name="toolname" id="toolname">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `toolname` FROM `tbequipment`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				echo "<option value='".$data['toolname']."' > ".$data['toolname']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Data Display</strong></td>
        <td>
        <select class="textbox" name="toolname" id="toolname">
			<option value="">*</option>
			<option value="">STNK</option>
			<option value="">Pajak/Plat</option>
			<option value="">Asuransi</option>
			<option value="">Pemakai</option>
			<option value="">KIR</option>
			<option value="">Service</option>
			<option value="">Attachment</option>
        </select>
        </td>
      </tr>-->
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
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptequipretrnflra.php';frmEMP.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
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
										<th width="20px">Empid</th>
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
										<tr class="pilih"  onClick="window.location='equipment_report.php?menu=rptequipretrnflra.php&action=selected&empid=<?php echo $key['empid'];?>'">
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

<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
