
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//===========================	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	IF(!isset($_POST['preview'])){
		$_POST['preview']="";
	}
	
	if(!isset($_POST["clear"])){
		$_POST["clear"]="";
	}
	
	IF(!isset($_POST['empid'])){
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
	
	if ($_POST['preview']){	
		$firstname = $_POST['firstname'];
		$empid = str_replace("*", "", $_POST['empid']);
		/*
		$deptid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"),array("","-amp-"),$_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['divisionid']);
		*/
		$deptid =  $_POST['deptid'];
		$titleid =  $_POST['titleid'];	
		$companyid =  $_POST['companyid'];
		$divisionid =  $_POST['divisionid'];
		$leavename = $_POST['type_leave'];
		$empcatid = $_POST['category'];
		$datepicker =$_POST['datepicker'];
		$datepicker2 =$_POST['datepicker2'];
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		
		$query="DELETE FROM `rptadetailleavea` WHERE `username`='$keico_username'";
		sql_query($query);
		
		//ExecuteData("leave");
		
		$SELECT_TABLE="SELECT `tbaleavea`.*, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, 
					  `tbempinfa`.`lastname`, `tbempinfa`.`companyid`, `tbempinfa`.`deptid`, 
					  `tbempinfa`.`positionid` FROM `tbaleavea` INNER JOIN `tbempinfa` ON 
					  `tbaleavea`.`empid`=`tbempinfa`.`empid`";
		
		$WHERE_QUERY="WHERE `tbaleavea`.`datet` BETWEEN '$datepicker' AND '$datepicker2' AND 
					 `tbaleavea`.`leaveid`<>'' AND `tbaleavea`.`approved`='c'";
		
		if(!empty($empid)) $WHERE_QUERY.=" AND `tbempinfa`.`empid`='$empid'";
		if(!empty($companyid)) $WHERE_QUERY.=" AND `tbempinfa`.`companyid`='$companyid'";
		if(!empty($divisionid)) $WHERE_QUERY.=" AND `tbempinfa`.`divisionid`='$divisionid'";
		if(!empty($deptid)) $WHERE_QUERY.=" AND `tbempinfa`.`deptid`='$deptid'";
		if(!empty($titleid)) $WHERE_QUERY.=" AND `tbempinfa`.`positionid`='$titleid'";
		if(!empty($leavename)) $WHERE_QUERY.=" AND `tbaleavea`.`leaveid`='$leavename'";
		if(!empty($empcatid)) $WHERE_QUERY.=" AND `tbempinfa`.`empcatid`='$empcatid'";
		
		
		$QUERY=$SELECT_TABLE." ".$WHERE_QUERY;
		// echo $QUERY."<br/>";		
		// exit;
		$mysql=sql_query($QUERY);
		while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$empid=$row["empid"];
			$name=$row["firstname"];
			$name.=(!empty($row["midname"]))?" ".$row["midname"]:"";
			$name.=(!empty($row["lastname"]))?" ".$row["lastname"]:"";
			$companys=@explode(",", $row["companyid"]);
			$depts=@explode(",", $row["deptid"]);
			$titles=@explode(",", $row["positionid"]);
			$company=$companys[1];
			$dept=$depts[1];
			$title=$titles[1];
			$date=$row["datet"];
			$leaves=@explode(",", $row["leaveid"]);
			$leave=$leaves[0];
			$descr=$leaves[1];
			$app=$row["approved"];
			$notapp=$row["notapproved"];
			if(strtolower($app)=="c"){
				$status="Accept";
			}else if(strtolower($app)!="c" && strtolower($notapp)=="c"){
				$status="Reject";
			}else if(strtolower($app)!="c" && strtolower($notapp)!="c"){
				$status="Pending";
			}
			
			$during=intval($row['during']);
			
			if ($during != 0){
				list($a, $b, $c)=explode("-", $date);
				$datefrom = mktime(0, 0, 0, $b, $c, $a); 				
				for ($p=0; $p <= ($during - 1); $p++){					
					if ($p != 0) $datefrom = $datefrom + 86400; 
							
					$datenow=date('Y-m-d',$datefrom);
										
					$INSERT_TABLE="INSERT INTO `rptadetailleavea` (`empid`, `name`, `companyid`, `deptid`, `titleid`, 
								  `datet`, `leaveid`, `descr`, `username`) VALUES ('$empid', '$name', '$company', 
								  '$dept', '$title', '$datenow', '$leave', '$descr', '$keico_username')";
					//echo $INSERT_TABLE."<br/>";		  
					sql_query($INSERT_TABLE);
				}
			}
		}
		//exit;
		setcookie("datefrleave", encrypt(date("d F Y", strtotime($datepicker))), time()+60*60*24*100, "/");
		setcookie("datetlleave", encrypt(date("d F Y", strtotime($datepicker2))), time()+60*60*24*100, "/");
	
		header("location:".$uri."?menu=rptadetailleavearpt.php");
		
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = ""; 
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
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
		$workarea = $r['placeofjob'];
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
	
	if(!isset($cut1)){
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
<title>Attendance -> Details Leave Report</title>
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
		wait.display="block";
		wait.top="75px";
		wait.background="#FFF";
		container.display="none";
//		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
//		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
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
	<p class="title_top_content">Leave Report</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=rptadetailleavetsa.php" name="frmTAS">
		<div id='container'>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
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
									list($cid,$cname)=explode(",",$companyid);
							?>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);'  value="<?php echo $cname; ?>" style="width: 275px;" readonly>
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
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dvname; ?>" style="width: 275px;" readonly>
									<input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
								} else {
							?>
									<select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
										<option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY divisionname";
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
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dpname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' ORDER BY deptname";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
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
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$titleName=$data['descr'];
						$titles=$data['positionid'].','.$data['descr'];
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$data['descr']."</option>";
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
				<?PHP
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
		<td><strong>Leave</strong></td>
		<td>
			<select name="type_leave">
				<option value="">*</option>
				<?php
				$S="SELECT * FROM `tbtleavea` ORDER BY leavename";
				$Q=sql_query($S);
				WHILE($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				?>
					<option value="<?php echo $D['leaveid'].",".$D['leavename'];?>"><?php echo $D['leavename'];?></option>
				<?php
				}
				?>
			</select>
		</td>
	  </tr>
	  
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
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
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadetailleavetsa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
</head>
