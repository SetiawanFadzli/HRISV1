<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbseclistapprovala.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Seting Approval";

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$username=$keico_username;	
	$idx_data=$_POST['idx_data'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	if($_GET["action"] == "change"){
		$modul=$_POST["modul"];
		$output = '';
		if (strtolower($modul)=="attendance"){
			$datanya = array('early out' => 'Early Out','late permite' => 'Late Permite','out permite' => 'Out Permite','leave permite' => 'Leave Permite','manual input' => 'Manual Input','overtime' => 'Overtime','reentry permite' => 'ReEntry Permite');
		}elseif (strtolower($modul)=="benefit"){
			$datanya = array('loan request' => 'Loan Request');
		}elseif (strtolower($modul)=="employee"){
			$datanya = array('transfer employee' => 'Employee Transfer');
		}elseif (strtolower($modul)=="training"){
			$datanya = array('training request' => 'Request Training');
		}
		$options = '';
		$options .= '<option>---Select Item---</option>';		
		foreach($datanya as $code => $name) {			
		  $options .= "<option value=\"$code\">$name</option>\n";
		}
		$select = "<select name=\"item\">\n$options\n</select>";
		
	}
	
	if($_POST['save'] || strtolower($_GET["action"]) == "selected"){	
		$val_index=$_POST['val_index'];
		$descr=$_POST['descr'];
		$modul=$_POST['modul'];
		$attendee=$_SESSION["emplisttra_".$keico_username];	
		
		$item=$_POST['item'];
		$approve1=$_POST['approve1'];
		$approve2=$_POST['approve2'];
		
		
		if($_POST['save']){
			save();
		}
	}else{
		
		$_SESSION["emplisttra_".$keico_username]="";
		
	}     

	if($_GET['id']){
		$letternum=$_GET['id'];
		$sqlquery="SELECT * FROM `tbsecapprovala` WHERE `id`='$letternum'";
		// echo "73 =>".$sqlquery;
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		$type=$data['type'];
		$lists=explode(",",$data['attendee']);
		// echo "78 =>".count($lists)."<br/>";
		$approval1=$data['approval1'];
		$approval2=$data['approval2'];
		$_SESSION["emplisttra_".$keico_username]=$data['attendee'];
		$letternum=$_GET['id'];
		$sqlquery="SELECT * FROM `tbsecapprovala` WHERE `id`='$letternum'";
		// echo "73 =>".$sqlquery;
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		$type=$data['type'];
		
		
		$lists=explode(",",$data['attendee']);
		$approval1=$data['approval1'];
		$approval2=$data['approval2'];
		$_SESSION["emplisttra_".$keico_username]=$data['attendee'];
		
		// print_r($_SESSION["emplisttra_".$keico_username]);
		// echo $_SESSION["emplisttra_".$keico_username]."<br/>";
		// $_SESSION["emplisttra2_".$username]="";
		// $_SESSION["emplisttra3_".$username]="";
		// $_SESSION["emplisttra4_".$username]="";
	}	
	
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");

	function save() {
		global $msg;global $descr; global $modul; global $item; global $approve1; global $approve2;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt; global $val_index;
		global $keico_username;global $now;global $username; global $attendee;
		
		$sql="select * from `tbsecapprovala` where id='".$val_index."'";
		$mysql=sql_query($sql);
		$num=sql_num_rows($mysql);
		
		$insert='yes';
		if ($num>0){
			$insert='no';
		}
		
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			if ($insert=='yes'){
				$query="insert into `tbsecapprovala` 
				(`type`,`attendee`,`approval1`,`approval2`,`updated`,`username`) values ('".$modul."','".$attendee."','".$approve1."','".$approve2."','".date('d-M-Y H:i:s')."','".$keico_username."')";
				
			}else{
				$query="update `tbsecapprovala` set `type`='".$modul."', `attendee`='$attendee', `approval1`='$approve1', `approval2`='".$approve2."' where id='".$val_index."'";
			}
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
		// echo "145 =>".$qquery."<br/>";
		// exit;
	
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $modul.' item '.$item);
				}else{
					Log_User("Update", $hal, $modul.' item '.$item);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbseclistapprovala.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	

?>
<html>
<head>
<title>Admin -> Setting Approval</title>
<?php echo $grabber;?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript" type="text/javascript">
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
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		
		
		$('#myTable').DataTable({
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
						.appendTo( $(column.header()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
		
		$('#myTable2').DataTable({
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value="">Filter By '+$(column.footer()).html()+'</option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
	});
	
	function hideList(){
		$("#controlFrm").hide("slow");	
	}
	
	function viewList(){
		document.getElementById("controlFrm").style.visibility="visible";
				$("#controlFrm").show("slow");	
	}
	
	function cekDate(varID, varID2, varID3){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var el3= document.getElementById(varID3);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		var M3= el3.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		if(!M3){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2", "datepicker3");
	}
	
	function compareDate(varID, varID2, varID3){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		if(document.getElementById(varID2).value > document.getElementById(varID3).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		return cekData();
	}
	
	function tanyasave(){
		var a=document.getElementById('empid').value;
		var b=document.getElementById('letternum').value;
		var c=parseInt(document.getElementById('installment').value);
		var d=document.getElementById('loantype').value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required is empty...");
			return false;
		}
		
		if (c > 60){
			alert('Installment max 60..');
			return false;
		}else if(c == 0){
			alert("Installment can't empty..");
			return false;
		}else if(isNaN(c) == true){
			alert("Installment can't be filled with string..");
			return false;
		}
		
		//return cekDate("datepicker", "datepicker2", "datepicker3");
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function tes2(A){
		var count = document.getElementById('count').value;
		var superemp= document.getElementById('superemp'+A).value;
		// alert(superemp);
		if(document.getElementById('trecord').value=="2"){
			document.getElementById('approve2').value=superemp;
		}else{
			document.getElementById('approve1').value=superemp;
		}
		
		// document.getElementById('nextspvnmkpi_name').value=superemail;
		// document.getElementById('nextspvposkpi').value=superposition;
		hideList2();
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function show_sel(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text + ";"; 
		}
	  }
	  document.getElementById("ta").value = selected;
	}
	
	function show_sel2(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text +  ";"; 
		}
	  }
	  document.getElementById("ta1").value = selected;
	}
	
	function tes(){
		var count = document.getElementById('count').value;
		
		for(A=1;A<=count;A++){	//
			var check = $("#chk" + A).prop("checked");
			
			if(check==true){
				var varIDS = "listtraining";
				var varValue = document.getElementById("chk" + A).value;
				var dataSource="function_file/function_approval.php?empid="+varValue+"&action=add";
				var XMLHttpRequestObject = false;
				
				if (window.XMLHttpRequest) {//
					XMLHttpRequestObject = new XMLHttpRequest();
				} else if (window.ActiveXObject) {
					XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
				}
					
				if(XMLHttpRequestObject) {
					XMLHttpRequestObject.open("GET", dataSource);
					XMLHttpRequestObject.onreadystatechange = function()
					{
						if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
							// varIDS.innerHTML=XMLHttpRequestObject.responseText;
							document.getElementById('listtraining').innerHTML=XMLHttpRequestObject.responseText;
						}
					}
					XMLHttpRequestObject.send(null);
				}
			}
		}
	}
	
	function viewList2(){
		document.getElementById("controlFrm2").style.visibility="visible";
		$("#controlFrm2").show("slow");	
		document.getElementById("trecord").value="1";
	}
	
	function viewList3(){
		document.getElementById("controlFrm2").style.visibility="visible";
		$("#controlFrm2").show("slow");	
		document.getElementById("trecord").value="2";
	}
	
	function hideList2(){
		$("#controlFrm2").hide("slow");	
	}
	
	function EmpListTRA(varID, varValue, varAction){
		
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_approval.php?empid="+varValue+"&action="+varAction;
		
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					varIDS.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			
			XMLHttpRequestObject.send(null);
		}
	}
	
	function checkAll(varObj, varCount){
		// alert(varCount);
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			// alert(box);
			if (box != null){
				document.getElementById(varObj+i).checked = true;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			if (box != null){		
				document.getElementById(varObj+i).checked = false;	
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
	
	function movemouse(e)
	{
	  if (isdrag)
	  {
		dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
		dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
		return false;
	  }
	}
	
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Seting Approval</p>
<form method="POST" action="<?php echo $uri;?>?menu=tbsecapprovala.php&action=change" name="frmPayroll">
  <input type="hidden" name="val_index" value="<?php echo $_GET['id'];?>"/>
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="828" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Seting</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
	</tr>
    <tr>
      <td width="161" height="27" scope="row"><strong>Type</strong></td>
	  <td>
		<select  name="modul" id="modul" class="select">
		  <?php
			$datanya = array(''=>'','Leave' => 'Leave','Overtime' => 'Overtime','Donation' => 'Donation');
			foreach($datanya as $code => $name) {
				$ya=(strtolower($code)== strtolower($type))?"selected":"";
				echo "<option value=\"$code\" $ya>$name</option>\n";
			}
		  ?>		  
		</select>
	  </td>
    </tr>
    <tr style="display:none">
		<td height="27" valign="top" style="padding:0; padding-left:20px;" colspan="2">
			<a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Attendee</strong></a>
			<br /><br />
			<div style="max-height:500px; overflow:auto" id="listtraining">
				<table width="700" border="1" cellspacing="2" cellpadding="2">
					<tr bgcolor="#F3F3F3">
						<th width="111" height="25" style="padding: 5px; font-size: 10px;">Employee  ID</th>
						<th width="195" style="padding: 5px; font-size: 10px;">Name</th>
						<th width="173" style="padding: 5px; font-size: 10px;">Department</th>
						<th width="241" style="padding: 5px; font-size: 10px;">Position</th>
						<th width="36" style="padding: 5px; font-size: 10px;">&nbsp;</th>
					</tr>
					<?php
						for($i=0;$i<count($lists);$i++){
							$s1[$i]=$lists[$i];
							$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
							$s2[$i]=$r['firstname']." ".$r['midname']." ".$r['lastname'];
							$pos=@explode(",", $r['deptid']); 
							$s3[$i]=$pos[1];
							$ttl=@explode(",", $r['positionid']);
							$s4[$i]=$ttl[1];
						}
				
						if(!empty($_SESSION["emplisttra_".$keico_username])){			
							for($i=0;$i<count($lists);$i++){
								
								
							?>
								<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
									<td height="25"style="padding:0"><input name="s1<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s1<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s1[$i];?>"></td>
									<td style="padding:0"><input name="s2<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s2<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s2[$i];?>"></td>
									<td style="padding:0"><input name="s3<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s3<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s3[$i];?>"></td>
									<td style="padding:0"><input name="s4<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s4<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s4[$i];?>"></td>
									<td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
								</tr>
							<?php		
							}
						}
					?>
				</table>
				<input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
			</div>
		</td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Approve1</strong></td>
      <td>
		<input type="text" id="approve1" name="approve1" value="<?php echo $approval1;?>"/>
		<input type="button"  value="Search" name="btn_add" onClick="viewList2();"  />
	  </td>
    </tr>
	<tr>
      <td height="27" scope="row"><strong>Approve2</strong></td>
      <td>
		<input type="text" id="approve2" name="approve2" value="<?php echo $approval2;?>"/>
		<input type="button"  value="Search" name="btn_add" onClick="viewList3();" id="approve2"/>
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
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>    
      <td class="asADS">      	
		<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
        <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbseclistapprovala.php'" class="button_delete">
		<input name="idx_data" style="visibility:hidden" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="idx_data" value="<?php echo $idx_data; ?>" size="34"/>
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
          &nbsp;&nbsp;&nbsp;* = Required
          </span>
        </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</div>

<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:900px; height:420px; top:50px; left:100px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.3%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:880px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="300" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr>
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th height="30" align="center"  style="width:3px">
										
									</th>
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<!--<th width="174" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<!--<th width="181" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<!--<th width="204" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<!--
							<thead>
								<tr bgcolor="#F3F3F3">
									
									<th style="width:3px" height="30" align="center" width="1%">
										<strong>Action</strong>
									</th>
									
									<th width="44" height="30" align="center" width="10%">
										<strong>Emp ID</strong>
									</th>
									
									<th width="44" align="center" width="10%">
										<strong>Name</strong>
									</th>
									
									<th width="50" align="center">
										<strong>Department</strong>
									</th>
									
									<th width="44" align="center">
										<strong>Position</strong>
									</th>
									
								</tr>
							</thead>-->
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									/*if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}*/				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empactive`='Active') ORDER BY `empid` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empactive`='Active') ORDER BY `empid` ASC";
								}
				
								$mysql=sql_query($query);
				
								while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
									
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr  id="tr_<?php echo $i;?>">
										<!--<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">-->
										<td style="width:3px" align="center" valign="top">
											<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">
										</td>
										<!--<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">-->
										<td align="center" valign="top">
											<?php echo $r['empid'];?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $name;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $deptidx;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								}
							?>
							</tbody>
							
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						<table>
							<tr>
								<td><input type="button" class="button_add" value="Add" name="btn_add" onClick="tes();"/></td>
								<td width="50px">
									<div onClick="checkAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
										<img src='image/check.jpg' width='15' align='top' />
									</div>	
									Check All
								</td>
								<td width="80px">
									<div onClick="uncheckAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
										<img src='image/uncheck.gif' width='14' align='top' />
									</div>
									Uncheck All
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
    </div>
</div>





<div id="controlFrm2" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:100px; left:180px; visibility:hidden;">
	<div style="clear:both; height:1px;"></div>
	<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
	</div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList2();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
	</div>
	<input type="hidden" name="tRecord" id="trecord"/>
	<div style="clear:both; height:5px;"></div>
	<div style="height:400px; background:#F9F9F9; width:600px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:400px;">
			<br />
			<table width="600" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td >
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none;" id="status_list_emp"/>
						<table width="600" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th align="center"><strong>Action</strong></th>
									<th align="center"><strong>Username</strong></th>
									<th align="center"><strong>Name</strong></th>
									<th width="200" align="center" ><strong>Descr</strong></th>
								</tr>
							</thead>
							<tbody>
								<?php							
								$query="SELECT * FROM `tbsecusernamea` ORDER BY Username";				
								$mysql=sql_query($query);												
								while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
									$n++;
							?>
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" >
											<input type="button" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
											<input type="text" id="superemp<?php echo $n;?>" name="superemp<?php echo $n;?>" value="<?php echo $r['username'];?>" style="display:none" />
										</td>
										<td align="left" ><?php echo $r['username'];?></td>
										<td width="200" align="left" ><?php echo $r['fullname'];?></td>
										<td width="300" align="left" ><?php echo $r['descr'];?></td>
									</tr>
							<?php
								}
							?>
							</tbody>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>

</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
