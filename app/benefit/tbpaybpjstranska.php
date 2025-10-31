<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_crypt.php");
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbpaylistbpjstranska.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Fix Other Transaction";
	
	$idx_data=getMyCookies("idx_datapay");		


	$descr='';
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q, MYSQLI_ASSOC)){
		$arremp[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"deptid"=>$d['deptid']);
	}
	
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if(!isset($_POST['save'])){
		$_POST['save']="";
	}
	
	if ($_GET['action'] == "selected"){	
		$datepicker=date('Y-m-d');
		if(isset($_POST['datepicker'])){
			$datepicker=$_POST['datepicker'];
		}
		$empid=$_GET['empid'];
		
		$str="select * from `tbempinfa` where empid='$empid'";		
		$query=sql_query($str);
		$r=sql_fetch_array($query, MYSQLI_ASSOC);
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=(!empty($r['deptid']))?" ".$r['deptid']:"";
			$paygrpid=$r['paygrpid'];
		}		
		$ok_grpmenulista = "ok";
		
	}else if ($_POST['save']){
		if (isset($_POST['empid'])){
			$empid=$_POST['empid'];
		}
		if(isset($_POST['letternum'])){
			$letternum=$_POST['letternum'];
		}
		
		if(isset($_POST['name'])){
			$name=$_POST['name'];
		}
		
		if(isset($_POST['department'])){
			$department=$_POST['department'];
		}
		
		if(isset($_POST['datepicker'])){
			$datepicker=$_POST['datepicker'];
		}
		
		if(isset($_POST['paygrpid'])){
			$paygrpid = $_POST['paygrpid'];		
		}
		
		if(isset($_POST['descr'])){
			$descr = $_POST['descr'];
		}		
		
		if(isset($_POST['multibpjs'])){
			$multibpjs = $_POST['multibpjs'];
		}		
		
		if ($idx_data==''){
			$idx_data=$empid.date('YmdHis').generateRandomString(5);
		}
		
		$multiple_ket=$_POST['multiple_ket'];
		$multiple_kes=$_POST['multiple_kes'];
		
	 	save();
	}else{		
		
		$str="select * from `tbpaybpjstranska` where `idx_data`='$idx_data'";
		$query=sql_query($str);
		$data=sql_fetch_array($query, MYSQLI_ASSOC);
		
		$empid=$data['empid'];		
		$str="select * from `tbempinfa` where `empid` = '$empid'";
		$query=sql_query($str);
		$r=sql_fetch_array($query, MYSQLI_ASSOC);
		$nobpjstk=$r['jamsostek'];
		$nobpjskes=$r['bpjs'];
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=$r['deptid'];
		}	
			
		if($idx_data != ""){
			$datepicker=$data['dateprocess'];	
			$multibpjs = $data['multiple'];	
			$descr = $data['descr'];	
		} else {			
			$paygrpid=$r['paygrpid'];	
		}
		
		$multiple_ket=$data['multiple_tk'];
		$multiple_kes=$data['multiple_kes'];
		
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}
	
	if(!isset($_POST['delete'])){
		$_POST['delete']="";
	}
	
	if ($_POST['delete']) {		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}

	
	
	function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	function save() {
		global $empid;global $strdesc;global $desc;global $datepicker;global $amount;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;global $msg;
		global $arrmenuwrt; global $name; global $idx_data; global $companyids; global $uri;
		global $multibpjs; global $descr; global $multiple_ket; global $multiple_kes;
		
		$sqlquery="SELECT * FROM `tbpaybpjstranska` WHERE `idx_data`='$idx_data'";
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery, MYSQLI_ASSOC);    
		
		if ($Rfetch){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){		
				$sqlquery="UPDATE `tbpaybpjstranska` SET `descr` = '$descr',
				`dateprocess`='$datepicker', `updatedate`='".date('Y-m-d H:i:s')."', `updateby`='$keico_username', `multiple_tk`='$multiple_ket', `multiple_kes`='$multiple_kes' WHERE `idx_data`='$idx_data'";
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to update data..\\nSave process fail..')</script>";
			}
		} else {
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbpaybpjstranska` (`idx_data`,`empid`, `dateprocess`,`multiple`,`descr`,`createby`,`createdate`, `multiple_tk`, `multiple_kes`)";				
				$sqlquery.=" VALUES ('$idx_data','$empid','$datepicker','$multibpjs','$descr','$keico_username','".date('Y-m-d H:i:s')."', '$multiple_ket', '$multiple_kes')";								
				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to write data..\\nSave process fail..')</script>";
			}
		} 
		
		$hasil=sql_query($sqlquery);
		
		if ($hasil){
			$msg="Save process success..";
			echo "<script language=\"javascript\">alert('Save process success..'); window.location='$uri?menu=tbpaylistbpjstranska.php';</script>";
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language=\"javascript\">alert('Save process fail..');</script>";
			}
		}
	} 
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $stmntlst;global $astek;global $desc;global $stmnt;
		global $yn;global $p;global $perc;global $amount;global $tax;global $th;global $td;global $disp;
		global $ynarr;global $parr;global $taxarr;global $tharr;global $tdarr;global $disparr;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;
		
		$desc=array();$stmnt==array();$yn==array();$p==array();$perc==array();$amount==array();
		
		for($i=1; $i <= $lastnumber; $i++){
			$amount[$i]="";
		}
	}
	
	$idx_data='';
	
	if (empty($datepicker)){$datepicker=date('Y-m-d');}
	if ($idx_data==''){$idx_data=date("YmdHis");};
	
?>
<html>
<head>
	<title>Payroll -> Fix Other Transaction</title>
	<?php echo $grabber;?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
	<script language="javascript" type="text/javascript">
		var stile = "top=450, left=400, width=500, height=450, location=1,status=1,scrollbars=1";
		function Popup(apri) {
			window.open(apri, "", stile);	
			
		}
		 
		$(function() {
			$('#myTable2').DataTable({
				"paging": true,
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
		
		function tanyasave(){
			var empid=document.getElementById("empid").value.replace(" ","");
			// var multibpjs=document.getElementById("multibpjs").value.replace(" ","");
	  
			if (empid==""){			
				alert ("Required data is empty...");
				return false;
			}
			
			/*if (multibpjs>5){			
				if (confirm("Are you Sure want to Save because Multiple BPJS > 5")) {
					return true;
				} else {
					return false;
				}
			}*/
		}
		
		function validData(){
			var a=document.getElementById("empid").value;
			var b=document.getElementById("notransfer").value;
			var c=document.getElementById("companyid").value;
			var d=document.getElementById("positionid").value;
			var e=document.getElementById("divisionid").value;
			var f=document.getElementById("deptid").value;
			var g=document.getElementById("titleid").value;

			
			if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""
			|| f.replace(" ","")==""|| g.replace(" ","")==""){
				alert ("Required data is empty...");
				return false;
			}
			
			return cekDate("datepicker", "datepicker2", "datepicker3");
		}
		
		
		function viewList2(){
			document.getElementById("controlFrm2").style.visibility="visible";
			$("#controlFrm2").show("slow");	
			document.getElementById("trecord").value="1";
		}

		function hideList2(){
			$("#controlFrm2").hide("slow");	
		}

		function tes2(A){
			var count = document.getElementById('count').value;
			var superemp= document.getElementById('superemp'+A).value;
			var superemail= document.getElementById('superemail'+A).value;
			var superdept= document.getElementById('superdept'+A).value;
			var bpjstk_emp= document.getElementById('bpjstk_emp'+A).value;
			var bpjskes_emp= document.getElementById('bpjskes_emp'+A).value;
			
			document.getElementById('empid').value=superemp;
			document.getElementById('name').value=superemail;
			document.getElementById('deptid').value=superdept;
			document.getElementById('nobpjstk').value=bpjstk_emp;
			document.getElementById('nobpjskes').value=bpjskes_emp;
			
			hideList2();
		}	
	</script>	
</head>

<?php
if(!isset($load)){
	$load="";
}
?>
<body id="content" <?php echo $load;?>>
	<p class="title_top_content">Other Transaction</p>
	<form method="POST" action="<?php echo $uri;?>?menu=tbpaybpjstranska.php&action=change" name="frmLvlTrk">
		<div id='container'>
			<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td height="27"><strong>Employee ID</strong></td>
						<td>
							<?php
							if(getMyCookies("idx_datapay") != ""){
							?>
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
							<?php
							} else {
								if(strtolower(getMyCookies("keico_username"))=="everyone"){
									$empid=getMyCookies("keico_empid");
								}
								?>
								<input type="text" id="empid" name="empid" value="<?php echo $empid;?>"/>
								<?php
								if(strtolower(getMyCookies("keico_username"))<>"everyone"){
								?>
										<input type="button"  value="Search" name="btn_add" onClick="viewList2();"  />
								<?php
								}
							} 
							?>
							<input name="idx_data" style="visibility:hidden" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="idx_data" onKeyPress="return NumberOnly(event)" value="<?php echo $idx_data; ?>" size="34"/>
							</strong></strong></strong></strong>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Name</strong></td>
						<td>
							<?php
							if(strtolower(getMyCookies("keico_username"))=="everyone"){
								$firstname=$arremp[$empid]["firstname"];
								$midname=$arremp[$empid]["midname"];
								$lastname=$arremp[$empid]["lastname"];
								
								$name=$firstname ." ". $midname ." " .$lastname;
							}
							
							if(!isset($name)){
								$name="";
							}
							?>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" style="background:#FFF" value="<?php echo $name;?>" size="45" readonly/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Department</strong></td>
						<td>
							<?php
							if(strtolower(getMyCookies("keico_username"))=="everyone"){
								$department=$arremp[$empid]["deptid"];
							}
								
							if(!isset($department)){
								$department="";
							}
							?>
							<input name="department" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $department; ?>" id="deptid" size="40" readonly/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>No. BPJS TK</strong></td>
						<td>
							<input name="nobpjstk" type="text" style="background:#FFF" value="<?php echo $nobpjstk; ?>" id="nobpjstk" size="40" readonly/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>No. BPJS Kesehatan</strong></td>
						<td>
							<input name="nobpjskes" type="text" style="background:#FFF" value="<?php echo $nobpjskes; ?>" id="nobpjskes" size="40" readonly/>
						</td>
					</tr>
					<tr>
						<td width="144" height="27"><strong>Process Date</strong></td>
						<td width="692">    
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						</td>
					</tr>
					<tr style="display:none">
						<td height="27"><input type="radio"/><strong>Default Multiple BPJS </strong></td>
						<td>
							<input name="multibpjs" type="number" id="multibpjs" style="background:#FFF" onKeyPress="return NotSpace(event)" value="<?php echo $multibpjs; ?>">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp; * Example : 2 / 3 /4 /5 or other number</span>
						</td>
					</tr>
					
					<TR>
						<td >
							<strong>Multiple BPJS</strong>
						</td>
						<td>
							<table>
								  <tr>
									<th style="align='middle'; width:40px;">BPJS KETENAGAKERJAAN</th>
									<th style="align='middle';">BPJS KESEHATAN</th>
								  </tr>
								  
								 </tr>
										  
								  <tr>
									<td style="text-align:center"><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="multiple_ket" id="multiple_ket" value="<?php echo $multiple_ket;?>" style="width:40px;" maxlength="3"/></td>
									<td style="text-align:center"><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="multiple_kes" id="multiple_kes" value="<?php echo $multiple_kes;?>" style="width:40px;" maxlength="3"/></td>
								  </tr>
							</table>
							
						</td>
					</TR>
					
					<tr>
						<td height="27" valign="top"><strong><span class="asADS">Description</strong></td>
						<td>
							<textarea name="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>	
						</td>
					</tr>
					<tr>
						<td height="15" colspan="2"></td>
					</tr>
					<tr> 
						<td height="27" colspan="2" valign="top"></td>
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
							<input type="submit" name="save" value="Save" class="button_add" onClick="return tanyasave()">
							<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistbpjstranska.php'">
							<input type="button" name="clear" value="Clear" onClick="document.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbpaybpjstranska.php'" class="button_other">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</div>
		<div id="controlFrm2" style="position:absolute; background:#CCCCCC; width:770px; height:520px; top:95px; left:320px; visibility:hidden;">
			<div style="clear:both; height:1px;"></div>
			<div class="dragme" style="float:left; width:93%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px;">
			  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
			</div>
			<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList2();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
				<strong>X</strong>
			</div>
			<input type="hidden" name="tRecord" id="trecord"/>
			<div style="clear:both; height:5px;"></div>
			<div style="height:450px; background:#F9F9F9; width:730px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
				<div style="overflow:auto; height:450px;">
					<br />
					<table width="600" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td height="30" colspan="3">
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none;" id="status_list_emp"/>
								<table width="600" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
									<thead>
										<tr bgcolor="#F3F3F3">
											<th width="4" height="30" align="center" style="width:30px;">
												<strong>Action</strong>
											</th>
											<th width="44" height="30" align="center" style="<?php echo $border1;?>">
												<strong>Userid</strong>
											</th>
											<th width="44" height="30" align="center" style="<?php echo $border1;?>">
												<strong>NIK</strong>
											</th>
											<th width="104" align="Left" style="<?php echo $border1;?>">
												<strong>Name</strong>
											</th>
											<th width="104" align="Left" style="<?php echo $border1;?>">
												<strong>Division</strong>
											</th>
											<th width="104" align="Left" style="<?php echo $border1;?>">
												<strong>Department</strong>
											</th>
											<th width="104" align="Left" style="<?php echo $border1;?>">
												<strong>Category</strong>
											</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$n=0;
										$myArray = explode('=>', $listarrdept);
										$datadept='';
										$where="";
										
										$query="SELECT * FROM `tbempinfa` WHERE `empactive`<>'Not Active' ORDER BY `firstname` ASC";
										$mysql=sql_query($query);
										
										while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
											$n++;
											
											$name=$r['firstname'];
											$name.=(!empty($r['midname']))?" ".$r['midname']:"";
											$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
											
											$positions=@explode(",", $r['positionid']);
											$positionid=$positions[1];
											$deptid=@explode(",", $r['deptid']);
											$deptidx=$deptid[1];
											$bpjstk_emp=$r['jamsostek'];
											$bpjskes_emp=$r['bpjs'];
											?>
											<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
											<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
											<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
											<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
											
											
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);'style="display:none"  readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['firstname']." ".$r['midname']." ".$r['lastname'];?>"/>
											
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superdept<?php echo $n;?>" value="<?php echo $deptidx;?>"/>
											
											<input type="text" id="bpjstk_emp<?php echo $n;?>" style="display:none" size="30" readonly value="<?php echo $bpjstk_emp;?>">
											<input type="text" id="bpjskes_emp<?php echo $n;?>" style="display:none" size="30" readonly value="<?php echo $bpjskes_emp;?>">
											<?php
											list($sposid,$sposname)=explode(",",$r['positionid']);
											?>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superposition<?php echo $n;?>" value="<?php echo $sposname;?>"/>
											
											<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
												<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
													<input type="button" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
												</td>
												<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
													<?php echo $r['userid'];?>
												</td>
												<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
													<?php echo $r['NIK'];?>
												</td>
												<td valign="top" style="<?php echo $padding.';'.$border3;?>">
													<?php echo $name;?>
												</td>
												<td valign="top" style="<?php echo $padding.';'.$border3;?>">
													<?php 
													LIST($dvid,$dvname)=explode(",",$r['divisionid']);
													echo $dvname;
													?>
												</td>
												<td valign="top" style="<?php echo $padding.';'.$border3;?>">
													<?php 
													LIST($dpid,$dpname)=explode(",",$r['deptid']);
													echo $dpname;
													?>
												</td>
												<td valign="top" style="<?php echo $padding.';'.$border3;?>">
													<?php 
													LIST($catid,$catname)=explode(",",$r['empcatid']);
													echo $catname;
													?>
												</td>
											</tr>
										<?php
										}
										?>
									</tbody>
									<tfoot>
										<tr>
											<td width="44" height="30" align="center" style="<?php echo $border1;?>">
												
											</td>
											<td width="44" height="30" align="center" style="<?php echo $border1;?>">
												
											</td>
											<th width="174" align="center" style="<?php echo $border1;?>">
												<strong></strong>
											</th>
										</tr>
									</tfoot>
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
