<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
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
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$page=1;
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else if($_GET['action']=="change"){
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];		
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
		$empid=str_replace("*", "", $_POST["empid"]);
		$companyid=str_replace("*", "", $_POST["companyid"]);
		$divisionid=str_replace("*", "", $_POST["divisionid"]);
		$divisionid=str_replace("&", "_", $_POST["divisionid"]);
		$deptid=str_replace("*", "", $_POST["deptid"]);		
		$deptid=str_replace("&", "_", $_POST["deptid"]);		
		$from_month=sprintf("%02d", $_POST['from_month']);			
		$from_years=$_POST['from_years'];
		$wa = $_POST['workarea'];			
		$periode=$from_years . "-" . $from_month."-01";		
		$maxdays = date('t',strtotime($periode));		
		$startdate=$periode;
		$enddate=$from_years . "-" . $from_month."-".$maxdays;		
		
		
		$periodeprev=date('Y-m-d', strtotime($periode.' -1 MONTH'));
		$maxdaysprev = date('t',strtotime($periodeprev));		
		$startdateprev=$periodeprev;
		list($yy,$mm,$dd)=explode("-",$periodeprev);
		$enddateprev=$yy . "-" . $mm."-".$maxdaysprev;		
		
		
		echo "<script>window.location='$uri?menu=rptawhaddrpt.php&empid=$empid&companyid=$companyid&divisionid=$divisionid&deptid=$deptid&periode=$periode&startdate=$startdate&enddate=$enddate&startdateprev=$startdateprev&enddateprev=$enddateprev&wa=$wa';</script>";
		
		// exit;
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
<title>Attendance -&gt; Working Hours Report</title>
<?php echo $grabber;?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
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
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Working Hour Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptawhadd.php&action=change" runat="server" method="post">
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
        <input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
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
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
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
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $tarremp[$empid]['deptid'];?>" readonly="readonly=" size="34"/>
			<?php
				}else{
			?>
					<select name="deptid" id="deptid" onChange="frmPayroll.submit();">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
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
        <td height="27"><strong>Working Area</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="workarea" id="workarea" value="<?php echo $workarea; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="workarea" id="workarea">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`placeofjob`) as worka FROM `tbempinfa` order by worka";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 				
				$wa=$data['worka'];				
				$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
				echo "<option value='$wa' $ya> ".$data['worka']."</option>";
				
			} 
		?>
            </select>
        <?php
			}
		?>
        </td>
      </tr>  
      <tr>
        <td height="27" scope="row"><strong>Month</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return showWait();" />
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
