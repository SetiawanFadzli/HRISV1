<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$norequest=$_GET["norequest"];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	if(empty($norequest)){
		$norequest="*";
		$topic="*";
	}else{
		$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$topic=$r['topic'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	$from_years=date('Y');
	$from_month=date('m');
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Training Attendance Report</title>
<?php echo $grabber;?><script language="javascript">
	function cekForm(){
		var norequest=document.getElementById("norequest").value;	
		if(norequest.replace("*", "") == ""){
			alert ('Select No. Request First..');
			return false;
		}else{
			return true;
		}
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
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Attendance Report</p>
<form action="<?php  echo $uri;?>?menu=rpttraattendeearpt.php" method="post" name="frmTRA">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box1">Sorting Method</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" style="padding:0"><table width="843" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="121" height="27" class="asADS" scope="row"><strong>Request Number</strong></td>
          <td width="340">
          <input name="norequest" id="norequest" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $norequest; ?>" size="22" readonly="readonly" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"/>
         <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
          </td>
          <td width="362" rowspan="4" valign="top" style="color:#F00; line-height:20px; font-weight:bold">
         
          </td>
        </tr>
        <!--<tr>
			<td height="27">
				<strong>Department</strong>
			</td>
			<td>
				<select name="deptid" id="deptid" ">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' order by deptname";						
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
			</td>
		</tr>-->
        
        <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td><select class="textbox" name="from_month" onChange="frmPayroll.submit();">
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
          </select class="textbox"></td>
      </tr>
      </table></td>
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View" >
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri; ?>?menu=rpttraattsa.php';frmTRA.submit();">
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Required
        </span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
 <?php printListTra("frmTRA");?>
</form>
</body>
</html>
