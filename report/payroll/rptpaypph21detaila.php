<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$tarremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['empid']);
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$category=$_POST['category'];
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$page=1;
	}else if($_GET['action']=="change"){
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];	
		$category=$_POST['category'];
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		$process=$_POST['process'];		
	}else{	
		$divisionid=getMyCookies("divisionidpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$from_month=getMyCookies("monthpay");
		$from_years=getMyCookies("yearpay");
		$datepicker=getMyCookies("datefrpay");
		$datepicker2=getMyCookies("datetlpay");
		
		$from_month=substr($datepicker2, 5, 2);
		$from_years=substr($datepicker2, 0, 4);
		
		clearCookies();
	}
	if(strtolower($keico_username)=="everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
	if ($_POST["view"]){
		$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$companyid=$_POST['companyid'];
		$process=$_POST['process'];
		
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		include "export/pph21detail.php";
	}
	
	if(empty($empid)){ $empid="*"; $name="*"; } 
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	
	function clearCookies(){
		clearMyCookies("monthpay");
		clearMyCookies("yearpay");	
		clearMyCookies("divisionidpay");		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("periodepay");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)) $companyid=$companyids;
	
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<title>Payroll -&gt; PPH21 Report Detail</title>
<?php echo $grabber;?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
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

	//            tabel lookup employee
	$(function () {	
		$('#lookup').DataTable({			
			"order": [[ 1, "asc" ], [2, "asc" ]]
			}
		);
	});

	

	//lookup
	$(document).on('click', '.pilih', function (e) {
		document.getElementById("empid").value = $(this).attr('data-empid');	
		document.getElementById("name").value=$(this).attr('nama');
		document.getElementById("divisionid").value=$(this).attr('divid');
		document.getElementById("deptid").value=$(this).attr('dept');

		//document.getElementById("titleid").value=$(this).attr('postid');
		document.getElementById("category").value=$(this).attr('empcatid');
		$('#myModal').modal('hide');
	});

</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">PPH21 Detail Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaypph21detaila.php&action=change" runat="server" method="post">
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
        <input name="empid" id="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
		<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
        <!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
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
        <input name="name" id="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
	  <tr>
      <td height="27" scope="row"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						
						$comp= explode(",",$companyid);
						$i=0;
						
						
						$sqlquery="SELECT * FROM `tbtcompanya`";
							
						
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							// $find=array_search($compName,$ArrComp);
							// if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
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
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="divisionid" id="divisionid" value="<?php echo $tarremp[$empid]['divisionid'];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
				<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdivisiona`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$divName=$data['divisionname'];
						$divs=$data['divisionid'].','.$data['divisionname'];
						$ketemu=array_search($divName,$ArrDiv);
						if($ketemu){
							$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
							echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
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
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $tarremp[$empid]['deptid'];?>" readonly="readonly=" size="34"/>
			<?php
				}else{
			?>
					<select name="deptid" id="deptid"> <!-- onChange="frmPayroll.submit();">-->
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";// where `branchfrid`='$divisionid' ORDER BY `deptname` ASC";
						$Rquery=sql_query($sqlquery);
						
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$deptName=$data['deptname'];
							$depts=$data['deptid'].','.$data['deptname'];
							$ono=array_search($deptName,$ArrDept);
							if($ono){
								$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
								echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
							}
						} 
					?>
					</select>
			<?php
				}
			?>
        </td>
      </tr>
      <!--<tr>
        <td height="27"><strong>Position</strong></td>
        <td>
			<?php
				// if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="titleid" id="titleid" value="<?php echo $tarremp[$empid]['positionid'];?>" readonly="readonly" size="34"/>
			<?php		  
				// }else{
			?>
					 <select name="titleid" id="titleid">
						<option value="">*</option>
						<?php 
						// $sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid'";
						// $Rquery=sql_query($sqlquery);
						
						// while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							// $titleName=$data['titlename'];
							// $titles=$data['titleid'].','.$data['titlename'];
							// $iso=array_search($titleName,$ArrTitle);
							if($iso){
								// $ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
								// echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
							}
						// } 
					?>
						</select>
			<?php
				// }
			?>
          </td>
      </tr> -->
	  <tr>
			<td width="123" height="27" scope="row"><strong>Category</strong></td>
			<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();"><!--onChange="changePeriode();">-->
			  <option value="">==Select One==</option>
			  <?php
				//$arrcat=array(1 => "1,Monthly");//, "2,Daily");				
				$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
				for ($i=1; $i <= count($arrcat); $i++){
					$categoryid=$arrcat[$i];
					$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
					echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
				}
			?>
			  </select>
			  <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
			  </td>
		</tr>
      <tr>
        <td height="27" scope="row"><strong>Month</strong></td>
        <td>
        <select class="textbox" name="from_month" onChange="frmPayroll.submit();">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years" onChange="frmPayroll.submit();">
        <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
        </select class="textbox">
        </td>
      </tr>
	  <tr>
			<td height="27" scope="row"><strong>Process</strong></td>
			<td>
				<select class="textbox" name="process" onChange="frmPayroll.submit();">
					  <?php
					$processes=array(1 => "Salary Slip","THR","Bonus");
					for ($i=1;$i<=3;$i++){
						$ya=($process==$i)?"selected":"";
						echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
					}
				  ?>
				</select class="textbox">
			</td>
		</tr>
	  <tr>
        <td height="27" scope="row"><strong>Cut OFF</strong></td>
        <td><select class="textbox" name="cutoff">
          <?php
		  
			$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years' order by datetl";
			
			$RCek=sql_query($qq);
			while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
				$idx=$datac['idx_data'];
				$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']))." (".$datac['divisionid'].")";
				$ya=($cutoff==$idx)?"selected":"";
				echo "<option value=\"$idx\" $ya> ".$cc."</option>";
			}
	  ?>
        </select class="textbox">         
      </tr>
	  
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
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
						<table id="lookup" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>" divid="<?php echo $key['divisionid']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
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
        <input type="submit" name="view" id="view" class="button_add" value="Export Excell" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div><br /><br /><br /><br /><br />
</body>
</html>
