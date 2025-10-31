<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$tarremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$category=$_POST['category'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$cc='';
		// echo "masuk sini";
		// echo "44 =>".$category."<br/>";
		if(isset($_POST['cutoff'])){
			// echo "44 =>MASUK SINI";
			$cc=$_POST['cutoff'];
		}
	}else{	
		$divisionid=getMyCookies("divisionidpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$from_month=getMyCookies("monthpay");
		$from_years=getMyCookies("yearspay");
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_POST["view"] || $_POST["download"]){
		$empid=str_replace("*","",($_POST['empid']));
		$divisionid=str_replace("*","",($_POST['divisionid']));
		$deptid=str_replace("*","",($_POST['deptid']));
		$titleid=str_replace("*","",($_POST['titleid']));	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];	
		
		setMyCookies("empidpay", $empid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("monthpay", $from_month);
		setMyCookies("yearspay", $from_years);
				
		if($_POST["view"]){
			// echo "masuk";
			header("location:".$uri."?menu=rptpaybpjsrpta.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc");	
		}
		if($_POST["download"]) header("location:".$uri."?menu=rptpaybpjsrpta.php&download=yes");
		
		exit;
	}else if($_POST["clear"]){
		$empid="*"; $name="*"; $divisionid=""; $deptid=""; $titleid=""; $from_month=date("m"); $from_years=date("Y");
		
		clearMyCookies("empidpay");
		clearMyCookies("divisionidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("date_astekpay");
		clearMyCookies("monthpay");
		clearMyCookies("yearspay");
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	if($from_month==0){$from_month=date("m")+0;}
	if($from_years==0){$from_years=date("Y");}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<title>Payroll -> Process BPJS</title>
<?php echo $grabber;?>
<script language="javascript">
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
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

		document.getElementById("titleid").value=$(this).attr('postid');
		document.getElementById("category").value=$(this).attr('empcatid');
		$('#myModal').modal('hide');
	});
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">BPJS Report</p>
<form name="frmPayroll" runat="server" method="post" action="<?php echo $uri; ?>?menu=rptpaybpjsa.php&action=change">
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
          <input name="name" id="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
     <tr>
		<td height="27" valign="middle"><strong>Company</strong></td>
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
						// echo $companyid;
						$comp= explode(",",$companyid);
						$i=0;
						
						if (!empty($companyid)){
							$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
						}else{
							$sqlquery="SELECT * FROM `tbtcompanya`";
							?><option value="" >*</option><?php
						}
						
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							$find=array_search($compName,$ArrComp);
							if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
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
						$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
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
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $tarremp[$empid]["deptid"]?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
          <select name="deptid" id="deptid"> <!-- onChange="frmPayroll.submit();">-->
        <option value="">*</option>
        <?php 
			//$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ORDER BY `deptname` ASC";
			$sqlquery="SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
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
        <tr>
          <td height="27"><strong>Position</strong></td>
          <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="titleid" id="titleid" value="<?php echo $tarremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			//$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
			$sqlquery = "SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
			$Rquery=sql_query($sqlquery);
			while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
				$key = $data['positionid'] . ',' . $data['descr'];
				$ya = (strtolower($key) == strtolower($titleid)) ? " selected" : "";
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
			<td width="123" height="27" scope="row"><strong>Category</strong></td>
			<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();"><!--onChange="changePeriode();">-->
			  <option value="">==Select One==</option>
			  <?php										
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
          <td height="27"><strong>Date</strong></td>
          <td>
          <select class="textbox" name="from_month" onChange="frmPayroll.submit();">
          <?php
			for($i=1;$i<=12;$i++){
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
                echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		  ?>
          </select class="textbox">
          <select class="textbox" name="from_years" onChange="frmPayroll.submit();">
          <?php
			for($i=1995;$i<=date("Y");$i++){
				if($i==$from_years){$ya="selected";}else{$ya="";}
                echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	  ?>
          </select class="textbox">
          </td>
        </tr>
		
		<tr>
			<td height="27" scope="row"><strong>Cut OFF</strong></td>
			<td><?php echo $cutoff;?><select class="textbox" name="cutoff">
			  <?php
			  
				$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='1' and `month_periode`='".ceil($from_month)."' and `year_periode`='$from_years' order by datetl";
				$RCek=sql_query($qq);
				while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
					$idx=$datac['idx_data'];
					$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']));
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
         <!-- <input type="submit" name="download" id="download" value="Download Excel"  class="button_delete" />-->
          <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpayjamsosteka.php';" />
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
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
