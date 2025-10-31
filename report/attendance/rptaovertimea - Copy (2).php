<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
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

		if($_POST['preview']){
			$empid = str_replace("*", "", $_POST['empid']);
			$firstname = $_POST['firstname'];
			$deptid =  str_replace("*", "", $_POST['deptid']);
			$titleid =  str_replace("*", "", $_POST['titleid']);	
			$companyid =  str_replace("*", "", $_POST['companyid']);
			$divisionid =  str_replace("*", "", $_POST['divisionid']);	
			$category =  str_replace("*", "", $_POST['category']);	
				
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			
			if($_POST["rollback"] == "on" ){			
				$id=$empid;
				$dept=$deptid;
				$title=$titleid;
				$company=$companyid;
				$division=$divisionid;
				$category=$category;
				
				// ExecuteData("daily");
				
				$empid=$id;
				$deptid=$dept;
				$titleid=$title;
				$companyid=$company;
				$divisionid=$division;
			}
			
			$txtContent=$_POST['txtContent'];
			
			$Arr_ex=explode(",",$_POST['txtContent']);
			$Arr_Uniq=array_unique($Arr_ex);
			$Juml_arr=max(array_keys($Arr_Uniq));
			
			// echo "43 =>".$Juml_arr."<br/>";
			$emp_arr="(";
			for($AA=1;$AA<=$Juml_arr;$AA++){
				if($emp_arr<>"("){
					$emp_arr.=",";
					$ngy_arr.="_";
				}
				$empid=$Arr_Uniq[$AA];
				$emp_arr.="'".$empid."'";
				$ngy_arr.=$empid;
			}
			$emp_arr.=")";
			
			// echo "99 =>".$emp_arr."<br/>";
			// exit;
			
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
			
			// echo "112 =>".$category."<br/>";
			// exit;
			
			// if(!empty($titleid)) $WHERE.=" AND b.`titleid`='$titleid'";			
			
			$QUERY=$SELECT." ".$WHERE;		
			
			// echo $QUERY;exit;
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
			
			header("location:".$uri."?menu=rptaovertimearpt.php");
		}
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
	
	// Pendefinisian tgl
	$dtinc=(date("d") > "21")?0:1;

	if(!isset($cut1)){//
		$cut1="";
	}
	
	if($dtinc<>"" && $cut1<>""){
		if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
	}
	
	if(!isset($cut2)){
		$cut2="";
	}
	
	if($dtinc<>"" && $cut2<>""){
		if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	}
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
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
				// alert(box);
				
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
<div id='container'>
  <div style="border:1px solid #CCC; width:950px; overflow:auto">
	
	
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
 
		<div style="height:120px; width:900px; overflow:auto;">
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
		
		<!--</div>-->
		
		<textarea id="txtContent" name="txtContent" style="display:none">
			<?php echo $_POST['txtContent'];?>
		</textarea>

		<br>
  
  
  
  
    <table width="950" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr style="display:none">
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
      <tr style="display:none">
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($ccid,$ccname)=explode(",",$companyid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ccname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
			$comp=explode(",", $companyids);
			
			/*if (!empty($companyids)){
				$query="SELECT * FROM `tbtcompanya` where `companyid`='$comp[0]'";
			}else{*/
				$query="SELECT * FROM `tbtcompanya`";
			/*	echo "<option value=\"\" >*</option>";
			}*/
			
			$Rquery=sql_query($query);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'] . ',' . $data['companyname'];
				// $find=array_search($compName, $ArrComp);
				// if($find){
					$ya=(strtolower($companys) == strtolower($companyid))? " selected": "";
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
        <td height="27"><strong>Division</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($dvid,$dvname)=explode(",",$deptid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);'  value="<?php echo $dvname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY `divisionname`";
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
        <td height="27"><strong>Department</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($dpid,$dpname)=explode(",",$deptid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);'  value="<?php echo $dpname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' ORDER BY `deptname`";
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
        	if(strtolower($keico_username) == "everyone"){
				list($ttlid,$ttlname)=explode(",",$titleid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ttlname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
				$ada=0;
				if (($divisionid<>"") && ($deptid=="")){
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `positionid` ASC";
					$ada=1;
				}else if (($divisionid<>"") && ($deptid<>"") ){
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `positionid` ASC";;
					$ada=1;
				}else{
					$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$ada=0;
				}
				if ($ada==1) {
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$titles=$data['positionid'];
						$titlesx=explode(",",$data['positionid']);
						$titleName=$titlesx[1];
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$titlesx[1]."</option>";
					} 
					
				}else{
					$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
					//$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$titleName=$data['descr'];
						$titles=$data['positionid'].','.$data['descr'];
						// $iso=array_search($titleName,$ArrTitle);
						// if($iso){
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$data['descr']."</option>";
						// }
					} 
				}
		?>
            </select>
        <?php
			}
		?>
        </td>
      </tr>
	  	  
	   <?php
	  if($keico_username<>"everyone"){//
	  ?>
	   <tr>
        <td height="27"><strong>Category</strong></td>
        <td><select name="category">
				<?php
				if(!isset($empcatid)){
					$empcatid="";
				}
					
				$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r){
					$viewempstf=$r['viewempstf'];
					$viewempopr=$r['viewempopr'];
					$viewemphl=$r['viewemphl'];
				}
				
				if(strtolower($keico_username)=="admin"){
				?>				
					<option></option>
					
					<option value="1,Staff" <?php if($empcatid=="1,Staff"){echo "selected='selected'";}?>>Staff</option>
					<option value="2,Operator" <?php if($empcatid=="2,Operator"){echo "selected='selected'";}?>>Operator</option>
					<option value="3,Harian Lepas" <?php if($empcatid=="3,Harian Lepas"){echo "selected='selected'";}?>>Harian Lepas</option>
				
				<?php
				}else{
					if(strtolower($keico_username)<>"everyone"){//untuk user 
				?>
						<option></option>
				<?php
						if($viewempstf=="c"){
							?>
							<option value="1,Staff" <?php if($empcatid=="1,Staff"){echo "selected='selected'";}?>>Staff</option>
							<?php
						}
						
						if($viewempopr=="c"){
							?>
							<option value="2,Operator" <?php if($empcatid=="2,Operator"){echo "selected='selected'";}?>>Operator</option>
							<?php
						}
						
						if($viewemphl=="c"){
							?>
							<option value="3,Harian Lepas" <?php if($empcatid=="3,Harian Lepas"){echo "selected='selected'";}?>>Harian Lepas</option>
							<?php
						}
					}
				}
				?>
			</select>
        </td>
      </tr>
	  <?php
	  }
	  ?>
	  
	  
	  
	  
	  
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr style="display:none">
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input type="checkbox" name="rollback" id="rollback"  />&nbsp; Rollback Process
                </td>
                <td>
                    
                </td>
              </tr>
            </table>        
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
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
        <td class="asADS"><input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport"></td>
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
