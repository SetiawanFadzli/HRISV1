
<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*", "", $_POST["empid"]);
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		//$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$jenis = $_POST['jenis'];
		$status = $_POST['status'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];		
		
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE=" and `tbempinfa`.`empid` = '$empid'";
			}else{
				$WHERE="`tbempinfa`.`empid` = '$empid'";
			}
			
		}
		if(!empty($companyids)){
			$companyid = $companyids;
		}		
		
		
		
		/*if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `titleid` = '$titleid'";
			}else{
				$WHERE.=" `titleid` = '$titleid'";
			}
		}*/
		
		

		if($status == "approved"){
			$statusnya = "c";
		}elseif($status == "pending"){
			$statusnya = "";
		}elseif($status == "reject"){
			$statusnya = "u";
		}
				
		if(!empty($datet) && !empty($datet2) && $use == "on"){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempaward`.`tgl` BETWEEN  '".$datet."' AND '".$datet2."'";
			}else{
				$WHERE.=" `tbempaward`.`tgl` BETWEEN '".$datet."' AND '".$datet2."'";
			}
		}	
		
		if($_POST['sertifikat']){
			setMyCookies("queryemp", $WHERE);
			header("location:".$uri."?menu=rptempsertaward.php");
			exit;
		}			

		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
			
			$txtContent=$_POST['txtContent'];
			
			if(!file_exists("empid_report_empaward_".$keico_username.".txt")){
				$fh = fopen("empid_report_empaward_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}else{
				$fh = fopen("empid_report_empaward_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}
		
			header("location:".$uri."?menu=rptempawardrpt.php");
			exit;
		}			
		
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$empid=$_POST["empid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$status = $_POST['status'];
		$jenis = $_POST['jenis'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
				
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$status = $_POST['status'];
		$jenis = $_POST['jenis'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
				
		$page=1;
	}
	
	clearMyCookies("queryemp");
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$company=$r['companyid'];
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(empty($datet2)):
		$dt1=date("Y-m");
		$datet2=$dt1 . "-" . date("t", strtotime($dt1));
	endif;
	
	if(empty($datet)):		
		$datet=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
	endif;		
?>
<html>
<head>
<title>Employee -> Award Report</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
		
		contentList();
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
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/employee/loadDataEmpAwardtReport.php",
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
			url:"report/employee/loadDataEmpAwardtReport.php",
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
<p class="title_top_content">Award Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempaward.php&action=change" runat="server" name="frmEMP">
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
		<textarea id="txtContent" name="txtContent" style="display:none" >
			<?php echo $_POST['txtContent'];?>
		</textarea>


  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr style="display:none">
        <td width="154" height="27"><strong>Employee ID</strong></td>
        <td width="682">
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
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr style="display:none">
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <?php if($keico_username=="everyone"){ 
			$compny=explode(",",$company);
		?>
        	<input type="hidden" name="companyid" value="<?php echo $company;?>"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="comp" value="<?php echo $compny[1]?>" size="40"?>
        <?php } else {?>
        <select name="companyid" id="companyid" onChange="frmEMP.submit();">
          <?php 
		  	echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
						
			$sqlquery="SELECT * FROM `tbtcompanya`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
				echo "<option value='$companys' $ya> $compName</option>";
			}
		?>
        </select>
        <?php } ?>
        </td>
      </tr>
	  <?php
		if(getMyCookies("keico_username")<>"everyone"){
	  ?>
      <tr style="display:none">
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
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
        </td>
      </tr>
      <tr style="display:none">
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmEMP.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid'  ";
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
      </tr>
      <tr style="display:none"a>
        <td height="27"><strong>Position</strong></td>
        <td>
        <select name="positionid" id="positionid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$descr=$data['descr'];
				$titles=$data['positionid'].','.$data['descr'];
				$ya=(strtolower($titles) == strtolower($positionid))?"selected":"";
				echo "<option value='$titles' $ya> ".$data['descr']."</option>";
			} 
		?>
            </select>
        </td>
      </tr>
	  <?php
		}
	  ?>
      <tr style="display:none">
        <td height="27"><strong>Status</strong></td>
        <td><select name="status" id="status" onChange="frmTAS.submit();">
          <option value="">*</option>
          <?php 
			$arrStatus=array(1=> "approved", "reject", "pending");
			for($i=1; $i <= count($arrStatus); $i++){
				$ya=(strtolower($status)==strtolower($arrStatus[$i]))?"selected":"";
				echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
			}                
		?>
          </select></td>
      </tr>
      <tr>
        <td height="25"><strong>Date</strong></td>
        <td><!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">-->
          <input id="datet" name="datet" type="text" onkeyup='CleanSpecialChar(this.value,this);' class="slimpicker" value="<?php echo $datet;?>" />
          <input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>"> 
          To 
<!--          <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet21" id="datet21" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">-->
          <input id="datet2" name="datet2" type="text" onkeyup='CleanSpecialChar(this.value,this);' class="slimpicker" value="<?php echo $datet2;?>" />
          <input type="hidden" name="datet4" id="datet4" value="<?php echo $datet4;?>"> <input type="checkbox" name="use" id="use"><strong>Use date</strong></td>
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptempaward.php';frmEMP.submit();"> 
        <!--<input type="submit" name="sertifikat" id="sertifikat" class="button_add" value="Process Certificate" onClick="showWait();"></td>-->
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
