<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";

	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	//buat dapetin company
	 $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//============================
	
	$yuid=getMyCookies("keico_empid");
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}elseif(getMyCookies("keico_username")=="everyone"){
		$empid=getMyCookies("keico_empid");
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
	if(@$_POST["view"] || @$_GET["action"] == "change"){
		$empid=$_POST['empid'];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
        $month=$_POST["month"];
        $year=$_POST["year"];
        $date=$year . "-" . $month . "-" . $cut1;

		if(!empty($companyids)){
			$companyid = $companyids;
		}		
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`companyid` = '$companyid')";
			}else{
				$WHERE.=" (`companyid` = '$companyid')";
			}
		}
		
		if(!empty($divisionid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`divisionid` = '$divisionid')";
			}else{
				$WHERE.=" (`divisionid` = '$divisionid')";
			}
		}

		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`deptid` = '$deptid')";
			}else{
				$WHERE.=" (`deptid` = '$deptid')";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`titleid` = '$titleid')";
			}else{
				$WHERE.=" (`titleid` = '$titleid')";
			}
		}
		
		if(!empty($positionid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`positionid` = '$positionid')";
			}else{
				$WHERE.=" (`positionid` = '$positionid')";
			}
		}
		
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE.=" and (`empid` = '$empid')";
			}else{
				$WHERE.=" and (`empid` = '$empid')";
			}
		}

        if(!empty($WHERE)) $WHERE.=" and ";
		$WHERE.="`tbempinfa`.`resigndate` >=  '$date' AND `tbempinfa`.`empactive`='active' ";

		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
		
			header("location:".$uri."?menu=rptempattacharpt.php&empid=".$empid."&divisionid=".$divisionid."&deptid=".$deptid);
			exit;
		}
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	// print_r($ArrDiv);
	
	clearMyCookies("queryemp");
?>
<html>
<head>
<title>Employee -> Attachment Report</title>
<?php //echo $grabber;?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php $grabber= setScriptPayroll();
echo $grabber;
?>
<!--<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>-->
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet21" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	$(function () {			
			$('#lookup').DataTable({
				"order": [[ 1, "asc" ]]
				}
			);
		});

		//lookup
		$(document).on('click', '.pilih', function (e) {
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');
			document.getElementById("deptid").value=$(this).attr('dept');
			document.getElementById("titleid").value=$(this).attr('postid');
			document.getElementById("divisionid").value=$(this).attr('divisionid');
			$('#myModal').modal('hide');
		});
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Attachment Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempattachaa.php&action=change" runat="server" name="frmEMP">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  
	   <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input id="empid" name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
		<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
        <?php
			}else{
		?>
        <input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
	  
	  <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input id="name" name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
        </td>
      </tr>
	  
	  
      <tr style="display:none">
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
            <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
            <select name="companyid" id="companyid" onChange="frmEMP.submit();">
              <?php
                $comp= explode(",", $companyids);
                $sqlquery="SELECT * FROM `tbtcompanya`";
                $Rquery=sql_query($sqlquery);
                while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
                    $company=$data['companyid'] . ',' . $data['companyname'];
                    $ya=(strtolower($company) == strtolower($companyids))? " selected": "";
                    echo "<option value='$companys'{$ya}>$company</option>";
                }
            ?>
            </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
            <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34" />
		<?php
			}else{
		?>
			<select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
                <option value="">*</option>
                <?php
                $sqlquery="SELECT * FROM `tbtdivisiona`";
                $Rquery=sql_query($sqlquery);
                while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
                    $key=$data['divisionid'] . ',' . $data['divisionname'];
					$divName=$data['divisionname'];
					$ketemu=array_search($divName,$ArrDiv);
					if($ketemu){
						$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";
						echo "<option value='$key'{$ya}>$key</option>";
					}
                }
                ?>
            </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
				$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid'";
				// ECHO $sqlquery;
		?>	
				<select name="deptid" id="deptid" onChange="frmEMP.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdepta`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
                        $key=$data['deptid'] . ',' . $data['deptname'];

                        $ya=(strtolower($key) == strtolower($deptid))? " selected": "";

                        echo "<option value='$key'{$ya}>$key</option>";
					} 
				?>
				</select>
		<?php
			}
		?>	
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="titleid" id="titleid" value="<?php echo $arremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
                <select name="titleid" id="titleid">
                    <option value="">*</option>
                    <?php
                    // $sqlquery="SELECT * FROM `tbtpositiona` WHERE `companyid`='$companyids' ORDER BY `positionid` ASC";
                    $sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
                    $Rquery=sql_query($sqlquery);
                    while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
                        $key=$data['positionid'] . ',' . $data['descr'];
                        $ya=(strtolower($key) == strtolower($titleid))? " selected": "";
                        echo "<option value='$key'{$ya}>$key</option>";
                    }
                    ?>
                </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="37" colspan="2"></td>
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
        <input type="reset" name="rest" id="reset" class="button_other" value="Clear" /></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
	
	
	
	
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
									<th>Fullname</th>									
									<th>Division</th>
									<th>Department</th>
									<th>Position</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" divisionid="<?php echo $key['divisionid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$divisionid=explode(",",$key['divisionid']);
											echo $divisionid[1]; ?>
										</td>

										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>
										
										<td><?php 
											$positionid=explode(",",$key['positionid']);
											echo $positionid[1]; ?>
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
	
	
	
	
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
