<?php
	error_reporting(0);
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	// include "function_file/function_paging.php";
	// include "function_file/function_processa.php";
	getSystem();
	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	// echo "11 =>".$companyids."<br/>";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$filter_active="Active";
	if(!isset($_POST['preview'])){
		$_POST['preview']="";
	}
	
	if(!isset($_POST["clear"])){
		$_POST["clear"]="";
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
	
	
		
	if ($_POST['datepicker']){
		
		if(!isset($_POST['posting'])){
			$_POST['posting']="";
		}

		$start=microtime(true);
		
		$firstname = $_POST['name'];
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"),array("","-amp-"),$_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['divisionid']);
		$wa = $_POST['workarea'];
		
		$posting=$_POST['posting'];
		$category=$_POST['category'];
		$active=$_POST['filteractiv'];
		$chkpresent=$_POST['chkpresent'];
		$chkabsent=$_POST['chkabsent'];
		$chknotworking=$_POST['chknotworking'];
		$chkleave=$_POST['chkleave'];
		$chknotcomplete=$_POST['chknotcomplete'];
		$type=$_POST['type_report'];
		$format=$_POST['format_display'];
		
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
		$txtContent=$_POST['txtContent'].">_<".$startdate.">+<".$enddate;
		// echo "103 =>".$txtContent."<br/>";
		// exit;
		// $txtContent="ssse";
		
		if(!file_exists("empid_report_daily_".$keico_username.".txt")){
			$fh = fopen("empid_report_daily_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_report_daily_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
	
		$end=microtime(true);
		$time=$end - $start;
		// echo "96 =>".$type."<br/>";
		// exit;
		
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$nmakses=$r['grpmenuaccessa'];
		}

		if($format=="2"){			
			// echo "<script>window.location='$uri?menu=rptadailytsarpt2.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active';</script>";
			// echo "<script>window.open('$uri?menu=rptadailytsarpt2.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active','_blank');</script>";
			header("location:".$uri."?menu=rptadailytsarpt2.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active");
		}elseif($format=="3"){			
			// echo "<script>window.open('$uri?menu=rptadailytsarpt_pdf.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active','_blank');</script>";
			header("location:".$uri."?menu=rptadailytsarpt_pdf.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active");
		}else{	
			if(strtolower($nmakses)=='admin' || strtolower($nmakses)=='adminpersonalia'){
				header("location:".$uri."?menu=rptadailytsarpt3.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active");
			}else{
				//echo "door ".$nmakses." ".$format;exit;
				header("location:".$uri."?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active");
				//echo "<script>window.open('$uri?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&chknotcomplete=$chknotcomplete&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa&category=$category&active=$active','_blank');</script>";
			}
		}
		
		$filter_division=$_POST['filterdiv'];
		$filter_dept=$_POST['dptFilter'];
		$filter_cat=$_POST['filtercat'];
		$filter_active=$_POST['filteractiv'];
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = ""; $wa="";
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
		$workarea = $r['placeofjob'];
		$empcatid=$r['empcatid'];
		$empactive= $r['empactive'];
		// echo "159 ".$empactive."<br>";
		$page=1;
		
	}
	
	
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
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
		$workarea = $r['placeofjob'];
		$empactive= $r['empactive'];
		
	}
	
	// Pendefinisian tgl
	if(!isset($cut1)){
		$cut1="";
	}
	if($cut1<>""){
		if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
	}
	
	if(!isset($cut2)){
		$cut2="";
	}
	
	if($cut2<>""){
		if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
	}
	// Akhir Pendefinisian tgl
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	//$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	
?>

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
		
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
		
		contentList();
	});
	
	function cekDate(varID, varID2){
		/*var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");*/
		document.forms.frmTAS.submit();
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
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/attendance/loadDataDailyReport.php",
			// data:"dptFilter="+dptFilter+"&txtarea="+txt,
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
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
			url:"report/attendance/loadDataDailyReport.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&filteractiv="+filteractiv+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
</script>
<link rel="stylesheet" href="common/style/colorbox.css" />
<style>
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 550px;
  background-color: #B0C4DE;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  position: absolute;
  z-index: 1;
  bottom: 125%;
  left: 50%;
  margin-left: -60px;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}


</style>

<?php
	if(!isset($load)){
		$load="";
	}
?>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Daily Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptadailytsa.php" name="frmTAS" target="_blank">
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
 
		<div style="height:200px; width:900px; overflow:auto;">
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
		<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
		<textarea id="txtContent" name="txtContent" style="display:none">
			<?php echo $_POST['txtContent'];?>
		</textarea>

		<br>

  <div style="border:1px solid #CCC; width:900px; overflow:auto; margin-top:20px; float :left;">
    <table width="900" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="5" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="5"></td>
      </tr>
      <tr style="display:none;">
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
      <tr style="display:none;">
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
        </td>
      </tr>
      <tr style="display:none;">
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($cmpid,$cmpname)=explode(",",$companyid);
		?>
		<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $cmpname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
        <?php
			//$companyidx=explode(",",$companyid);
			//$companyid=$companyidx[1];
			// echo $companyid;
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
      
      
	 
	  
	 
	  <?php
	  if($keico_username<>"everyone"){
	  ?>
	   <tr style="display:none">
        <td height="27"><strong>Active</strong></td>
        <td><select name="statusactive">
				<?php
				if(!isset($empactive)){
					$empactive="";
				}					
				?>
					<option value="Active" <?php if($empactive=="Active"){echo "selected='selected'";}?>>Active</option>
					<option value="Not Active" <?php if($empactive=="Not Active"){echo "selected='selected'";}?>>Not Active</option>
			</select>
        </td>
      </tr>
	  <?php
	  }
	  ?>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
		<?php
		if($_POST['txtContent']){
		$fh = @fopen("empid_report_daily_".getMyCookies('keico_username').".txt", 'r');
		$theData = @fread($fh, @filesize("empid_report_daily_".getMyCookies('keico_username').".txt"));
		@fclose($fh);
		// echo "761 =>".$theData."<br/>";
		$date_ex=explode(">_<",$theData);
		$dt_ex=explode(">+<",$date_ex[1]);
		// echo "762 =>".$date_ex[1]."<br/>";
		}
		if($dt_ex[0]==""){
			$dt_ex[0]=date("Y-m-d");
		}
		
		if($dt_ex[1]==""){
			$dt_ex[1]=date("Y-m-d");
		}
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $dt_ex[0];?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        <!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker"  onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> -->
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $dt_ex[1];?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        <!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>-->
        </td>
      </tr>
	  
	  <tr style="display:none">
		<td height="27"><strong>Type</strong></td>
		<td>
			<input type="radio" name="type_report" value="PDF"/> PDF
			<input type="radio" name="type_report" value="Excel"/> Excel
		</td>
	  </tr>
	  
	 
	  
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td >
                    <input name="chkpresent" type="checkbox" id="chkpresent" checked>&nbsp; Present
                </td>
                <td>
                    <input name="chknotworking" type="checkbox" id="chknotworking" checked>&nbsp; Not working(Off)
                </td>
                 <td >
                    <input name="chkabsent" type="checkbox" id="chkabsent" checked>&nbsp; Absent
                </td>
                <td>
                    <input name="chkleave" type="checkbox" id="chkleave" checked>&nbsp; Leave
                </td>
                 <td >
                    <input name="chknotcomplete" type="checkbox" id="chknotcomplete" checked>&nbsp; Not Complete
                </td>
            </tr>
            </table>
        </td>
		</tr>
 	  
	  
		<tr>
			<td>
				<strong>
					Format Display :
				</strong>
			</td>
			<td>
				<input type="radio" name="format_display" value="1"/> Default
				<input type="radio" name="format_display" value="2" checked="checked"/> Custom
				<input type="radio" name="format_display" value="3" /> PDF
			</td>
		</tr>
	 
	  
      <tr style="display:none">
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130" style="display:none">
                    <input type="checkbox" name="rollback" id="rollback"  />&nbsp; Rollback Process
                </td>
                <td>
                    
                </td>
              </tr>
            </table>        
        </td>
      </tr>
      <tr style="display:none">
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  
  
  
  
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:900px; overflow:hidden">
    <table width="900" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="button" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>

		
	  </tr>
      <tr>
        <td height="5" ></td>
      </tr>
    </table>
  </div>
</div>



</form>

<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
