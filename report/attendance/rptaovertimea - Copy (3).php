<?php
	error_reporting(0);
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	//include "function_file/function_processa.php";
	getSystem();	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$filter_active="Active";
	
	if(!isset($_POST['preview'])){
		$_POST['preview']="";
	}
	
	if(!isset($_POST["clear"])){
		$_POST['clear']="";
	}
	
	if(!isset($_POST['empid'])){
		$_POST['empid']="";
	}
	
	if(!isset($_POST['name'])){
		$_POST['name']="";
	}
	
	if(!isset($_POST['deptid'])){
		$_POST['deptid']="";
	}
	
	if(!isset($_POST['titleid'])){
		$_POST['titleid']="";
	}
	
	if(!isset($_POST['companyid'])){
		$_POST['companyid']="";
	}
	
	if(!isset($_POST['divisionid'])){
		$_POST['divisionid']="";
	}
	
	if(!isset($_POST['workarea'])){
		$_POST['workarea']="";
	}
	if(!isset($_POST['firstname'])){
		$_POST['firstname']="";
	}
	if(!isset($_POST['rollback'])){
		$_POST['rollback']="";
	}

	if ($_POST['preview']){

		$empid=$_POST["empid"];	
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$deptid = $_POST['deptid'];
		$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$category = $_POST['category'];
		$format=$_POST['format_display'];
		
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['firstname'];
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$titleid =  str_replace("*", "", $_POST['titleid']);	
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$category =  str_replace("*", "", $_POST['category']);	
			
		if(($_POST['datepicker']=="")&&($_POST['datepicker2']=="")){
			$datepicker=getMyCookies("datepicker");
			$datepicker2=getMyCookies("datepicker2");
		}else{
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			
			setMyCookies("datepicker",$datepicker);
			setMyCookies("datepicker2",$datepicker2);
		}
			
		$startdate=$datepicker;
		$enddate=$datepicker2;
		//$txtContent=$_POST['txtContent'].">_<".$startdate.">+<".$enddate;
		$txtContent=$_POST['txtContent'];
		//echo "95 =>".$txtContent."<br/>";exit;
			
		$Arr_ex=explode(",",$_POST['txtContent']);
		$Arr_Uniq=array_unique($Arr_ex);
		$Juml_arr=max(array_keys($Arr_Uniq));
		
		// echo "43 =>".$Juml_arr."<br/>";
		$emp_arr="";
		$emp_arr="(";
		for($AA=1;$AA<=$Juml_arr;$AA++){
			if($emp_arr<>"("){
				$emp_arr.=",";
				$ngy_arr.="_";
			}
			// $empid=trim($Arr_Uniq[$AA]);
			$empid=trim($Arr_Uniq[$AA]);
			$emp_arr.="'".$empid."'";
			$ngy_arr.=$empid;
		}
		$emp_arr.=")";
			
		//echo "111 =>".$emp_arr."<br/>";
		//exit;
			
			$query="DELETE FROM `rptaovertimea` where `username`='$keico_username'";
			sql_query($query);
			
			$SELECT="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`companyid`, b.`deptid`, 
					b.`titleid` FROM `rpt_dailytsa_fix` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid`";
			
			$WHERE="WHERE (a.`overtime`<>'' AND a.`overtime`<>'0') AND a.`datem` BETWEEN '$datepicker' 
					AND '$datepicker2' ";
			
			$WHERE .= " AND (`b`.`empid` IN $emp_arr)";
			
			if(!empty($companyid)) $WHERE.=" AND b.`companyid`='$companyid'";
			if(!empty($divisionid)) $WHERE.=" AND b.`divisionid`='$divisionid'";
			if(!empty($deptid)) $WHERE.=" AND b.`deptid`='$deptid'";
			if(!empty($category)) $WHERE.=" AND b.`empcatid`='$category'";
			
			$QUERY=$SELECT." ".$WHERE;					
			//echo $QUERY;exit;
			
			$mysql=sql_query($QUERY);
			while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				//echo "ada";exit;
				$empid=$row["empid"];
				$name=$row["firstname"];
				$name.=(!empty($row["midname"]))?" ".$row["midname"]:"";
				$name.=(!empty($row["lastname"]))?" ".$row["lastname"]:"";
				$companys=@explode(",", $row["companyid"]);
				$depts=@explode(",", $row["deptid"]);
				$titles=@explode(",", $row["titleid"]);
				$shiftid=$row["shiftid"];
				$company=$companys[1];
				$dept=$depts[1];
				
				// echo $row["deptid"]."--".$dept;exit;
				$title=$titles[1];
				$date=$row["datem"];
				$overtimes=@explode(".", $row["overtime"]);
				
				/*$s="SELECT * FROM `rpt_dailytsa` WHERE `username`='$keico_username' AND `empid`='$empid' AND 
					`datem`='$date'";
				$q=sql_query($s);
				$d=sql_fetch_array($q,MYSQLI_ASSOC);*/
				
				$ov1=$row['hour_ot1'];
				$ov2=$row['hour_ot2'];
				$ov3=$row['hour_ot3'];
				$ov4=$row['hour_ot4'];
				$otday=$row['day'];
				
				if(!empty($overtimes[0])){
					$overtime1=(strlen($overtimes[0])==1)?"0".$overtimes[0]:$overtimes[0];
				}else{
					$overtime1="00";
				}
				
				if(!empty($overtimes[1])){
					$overtimes[1]=$overtimes[1] * (0.1) * 60;
					$overtime2=(strlen($overtimes[1])==1)?$overtimes[1]."0":$overtimes[1];
				}else{
					$overtime2="00";
				}
				
				$overtime=$overtime1.":".$overtime2;
				
				$INSERT="INSERT INTO `rptaovertimea` (`empid`, `name`, `companyid`, `deptid`, `titleid`, `datet`, 
						`shiftids`, `overtime`, `username`, `OV1`, `OV2`, `OV3`, `OV4`, `otday`) VALUES ('$empid', '$name', 
						'$company', '$dept', '$title', '$date', '$shiftid', '$overtime', '$keico_username', '$ov1', 
						'$ov2', '$ov3', '$ov4', '$otday')";					
				// echo $INSERT;exit;
				sql_query($INSERT);
			}
			
			setcookie("datefrot", encrypt(date("d F Y", strtotime($datepicker))), time()+ 86400 * 100, "/");
			setcookie("datetlot", encrypt(date("d F Y", strtotime($datepicker2))), time()+ 86400 * 100, "/");
									
			if($format=="2"){			
				echo "<script>window.open('$uri?menu=rptaovertimearpt2.php','_blank');</script>";
			}else{			
				echo "<script>window.open('$uri?menu=rptaovertimearpt.php','_blank');</script>";
			}

			$filter_division=$_POST['filterdiv'];
			$filter_dept=$_POST['dptFilter'];
			$filter_cat=$_POST['filtercat'];
			$filter_active=$_POST['filteractiv'];
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			//echo "203 ".$datepicker."<br>";
		
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$workarea = $_POST['workarea'];
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['positionid'];
		$empcatid=$r['empcatid'];
		$page=1;
		
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(strtolower($keico_username) == "everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyids=$r['companyid'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['positionid'];
	}
	
	if(empty($empid) || $empid=="*"){$empid="*";$name="*";} 	

	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	if (empty($datepicker)){$datepicker=date("Y-m-d");}
	if (empty($datepicker2)){$datepicker2=date("Y-m-d");}
	
?>
<html>
<head>
<title>Attendance -> Overtime Details Report</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
	
		contentList();
	});
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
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
	
	
	function inptotext(varCount){
	// alert(varCount);
	var T=document.getElementById(varCount).value;
	var Chk = document.getElementById(varCount).checked;
	// alert(Chk);
	var OldText=$('#txtContent').val().trim();
	var CHK2=OldText + "," + T
	
	if(Chk==true){
		document.getElementById("txtContent").value=CHK2;
	}else{
		var rep = OldText.replace(","+T, "");
		document.getElementById("txtContent").value=rep;
	}
}
	
	function checkAll(varObj, varCount){
		
		for (i=1;i<=varCount;i++){
			if (document.getElementById(varObj+"("+i+")")){	
				var box=document.getElementById(varObj+"("+i+")").checked;
				//alert(box);
				
				if (box == false){
					// alert(box);
					document.getElementById(varObj+"("+i+")").checked = true;
					var chk = document.getElementById("empid_up"+i).value;	
					var OldText=$('#txtContent').val().trim();
					var CHK2=OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');
					
				}
			}
			var ty=1;
		}
		
	}
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/attendance/loadDataOvertimeReport.php",
			// data:"dptFilter="+dptFilter+"&txtarea="+txt,
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
				
			var box=document.getElementById(varObj+"("+i+")").checked;
			// alert(box);
			if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
	
	function keyUp(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		var filteractiv=$("#filteractiv").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/attendance/loadDataOvertimeReport.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&filteractiv="+filteractiv+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
	
</script>
<?php
	if(!isset($load)){
		$load="";
	}
?>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Overtime Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptaovertimea.php" name="frmTAS">
	<div id='container' style="float:left">
  
		<!--<div style="float:left; width:500px;">-->
		<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
			&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
		</div>				
		<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left;width:80%; ">
			<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;

			Filter  &nbsp;&nbsp;
			Division :
			<select onChange="keyUp()" id="filterdiv" name="filterdiv">
				<option></option>
				<?php 
					$S="select * from `tbtdivisiona` ORDER BY divisionname";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						$dpta=$D['divisionid'].",".$D['divisionname'];
						
						if($dpta==$filter_division){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $dpta;?>" <?php echo $ya;?>><?php echo $D['divisionname'];?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Dept :
			<select onChange="keyUp()" id="dptFilter" name="dptFilter">
				<option></option>
				<?php 
					$S="select * from `tbtdepta` ORDER BY deptname";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						$dpt=$D['deptid'].",".$D['deptname'];
						if($dpt==$filter_dept){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $dpt;?>" <?php echo $ya;?>><?php echo $D['deptname'];?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Category :
			<select onChange="keyUp()" id="filtercat" name="filtercat">
				<option></option>
				<?php 
					$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
					for($i=1; $i <= count($arrCategory); $i++){
						$arrCategory_e=explode(",",$arrCategory[$i]);
						$arrCategory_name=$arrCategory_e[1];
						
						if($filter_cat==$arrCategory[$i]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $arrCategory[$i];?>" <?php echo $ya;?>><?php echo $arrCategory_name;?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Active :
			<select onChange="keyUp()" id="filteractiv"  name="filteractiv">
				<option></option>
				<?php 
					$arractive=array(1 => "Active", "Not Active");
					for($i=1; $i <= count($arractive); $i++){
						$arractive_name=$arractive[$i];
						
						if($filter_active==$arractive[$i]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $arractive[$i];?>" <?php echo $ya;?>><?php echo $arractive_name;?></option>
				<?php
					}
				?>
			</select>
		</div>
 
		<div style="height:300px; width:900px; overflow:auto;">
			<table width="900" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th  height="30" align="left" style="<?php echo $border1;?>" width="10">
										<strong>Action</strong>
									</th>
									
									<th align="center" style="<?php echo $border1;?>">
										<strong>USER ID</strong>
									</th>
									<th align="center" style="<?php echo $border1;?>">
										<strong>NIK</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Full name</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Division</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Category</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Active</strong>
									</th>
								</tr>
							</thead>
							<tbody id="tbodymytable2">
						
								
							</tbody>
							<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
							<input type="hidden" name="count" value="<?php echo $i;?>"/>
						</table>
					</td>
				</tr>
			</table>
		</div>
		
		<textarea id="txtContent" name="txtContent" style="display:none">
			<?php echo $txtContent=$_POST['txtContent'];?>
		</textarea>
		<br>
  
		<table width="950" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
			</tr>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
 	  
			<tr>
				<td height="27"><strong>Date</strong></td>
				<td>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Format Display Order by:</strong>&nbsp;&nbsp;&nbsp;&nbsp;
					<input type="radio" name="format_display" value="1" checked="checked"/> Date
					<input type="radio" name="format_display" value="2"/> Name
				</td>
			</tr>
 
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
		</table>

  
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:950px; overflow:hidden">
    <table width="950" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <!--<td height="5" class="title_in_box2"></td>-->
      </tr>
      <!--<tr>
        <td height="5"></td>
      </tr>-->
      <tr>
        <td class="asADS">
		<input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
		</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptaovertimea.php&action=findemp" method="post">
	<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<!--<br /><br /><br /><br /><br /><br /><br /><br />-->
</body>
</html>
