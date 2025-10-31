
<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if (!empty($companyids)){$companyid=$companyids;}
	//============================
	
	$filter_active="Active";
	
	if($_POST['view'] || $_GET['action']=='change'){
		$empid=$_POST["empid"];
		$companyid=$_POST["companyid"];
		$positionid=$_POST["positionid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		//$titleid=$_POST["titleid"];
		$area=$_POST["area"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		setMyCookies("empid", $empid);
		if(!empty($companyids)){
			$companyid = $companyids;
		}
		setMyCookies("companyid", $companyid);
		setMyCookies("divisionid", $divisionid);
		setMyCookies("deptid", $deptid);
		//setMyCookies("titleid", $titleid);
		setMyCookies("datepicker", $datepicker);
		setMyCookies("datepicker2", $datepicker2);
		setMyCookies("positionid", $positionid);
		setMyCookies("arean", $area);
		
		$format=$_POST['format_display'];
		
		if($_POST['view']){
			
			$txtContent=$_POST['txtContent'];
			
			if(!file_exists("empid_report_empcontract_".$keico_username.".txt")){
				$fh = fopen("empid_report_empcontract_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}else{
				$fh = fopen("empid_report_empcontract_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}
			
			if($format=="1"){
				echo "<script>window.open('$uri?menu=rptempappointltrarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&page=1','_blank');</script>";
				//echo"<script language=\"javascript\">window.location='".$uri."?menu=rptempappointltrarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&page=1'</script>";
			}elseif($format=="2"){
				echo "<script>window.open('$uri?menu=rptempappointltrarpt2.php&datepicker=$datepicker&datepicker2=$datepicker2&page=1','_blank');</script>";
			}
		}
	}
	
	 if($_POST["clear"]){
		echo"<script language=\"javascript\">window.location='".$uri."?menu=rptempappointltra.php&action=change'</script>";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$empid=$_POST["empid"];
		$companyid=$_POST["companyid"];
		$positionid=$_POST["positionid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$area=$_POST["area"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$load="onLoad='showFind();'";
		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$companyid=$_POST["companyid"];
		$positionid=$_POST["positionid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$area=$_POST["area"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$page=1;
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$company =$r['companyid'];
	$divisi =$r['divisionid'];
	$dept =$r['deptid'];
	$title=$r['titleid'];
	$posisi=$r['positionid'];
	$lokasi=$r['area'];
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, 1, 1, date("Y")));
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, 1, 1, date("Y") + 1));
?>
<html>
<head>
<title>Employee -> Contract Report</title>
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
			alert('Cek date loan, receive and payment..'); 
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
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/employee/loadDataEmpAppointReport.php",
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
		//alert(filteractiv);exit;
		$.ajax({
			type:"POST",
			url:"report/employee/loadDataEmpAppointReport.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&filteractiv="+filteractiv+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
	<p class="title_top_content">Contract Report</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=rptempappointltra.php&action=change"  name="frmEMP">
		<div id='container'>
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
										<th align="left" style="<?php echo $border1;?>">
											<strong>Status</strong>
										</th>
									</tr>
								</thead>
								<tbody id="tbodymytable2"></tbody>
								<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
								<input type="hidden" name="count" value="<?php echo $i;?>"/>
							</table>
						</td>
					</tr>
				</table>
			</div>
		
			<textarea id="txtContent" name="txtContent" style="display:none" >
				<?php echo $_POST['txtContent'];?>
			</textarea>

			<div style="border:1px solid #CCC; width:850px; overflow:auto;">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="3" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="3"></td>
					</tr>
					<tr>
						<td height="27"><strong>Contract Date</strong></td>
						<td>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							&nbsp;&nbsp;&nbsp; <strong>To</strong> &nbsp;&nbsp;&nbsp;
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
						</td>
						<td>
							<input type="radio" name="format_display" value="1"/> by Start and End Contract
							<input type="radio" name="format_display" value="2" checked="checked"/> by End Contract
						</td>
					</tr>
					<tr>
						<td height="5" colspan="3"></td>
					</tr>
				</table>
			</div>
			
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box1"></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="submit" name="clear" id="clear" class="button_other" value="Clear" />
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
			
		</div>
	</form>
	
	<script>
		$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});
	</script> 
	
	<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px">
		<img src="image/wait.gif" width="64" height="64">
		<br /><strong>Please Wait until process finish...</strong>
	</div>
	
</body>
</html>
