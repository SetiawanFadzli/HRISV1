<?php
	date_default_timezone_set('Asia/Jakarta');// Set timezone
	session_start();
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
  	getSystem();
	
	$valuemenu="tbalistshiftchangea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Shift Change";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	setMyCookies("token_sesi_ovt", "true");
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbalistshiftchangea.php"); exit;}
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");		    
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=$_POST['empid'];
	}
	
	if($_POST["save"] || strtolower($_GET["action"])=="selected"){
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$oldshift=$_POST['old'];
		$newshift=$_POST['newshift'];
		$descr=$_POST['descr'];
		$num=$_POST['numpad'];
		$currholiday=$_POST['curr_holiday'];
		$input_edit=$_POST['input_edit'];
		$noletterawal=$noletter;
		$txtedit=$_POST['txtedit'];
		$normalday=$_POST['normalday'];

		if(strtolower($currholiday)=="on"){
			$currholiday="1";
		}else{
			$currholiday="0";
		}
		if(strtolower($normalday)=="on"){
			$normalday="1";
		}else{
			$normalday="0";
		}
		
		if($_POST["save"]){
			if($datepicker>$datepicker2){
				echo "<script language='javascript'>alert('Invalid Date');</script>";
			}else{															
				if($input_edit<>""){
					save();
					echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistshiftchangea.php';</script>";
				}else{
					
					$dta=$datepicker;
					$dtb=$datepicker2;;	
					$descrx=$descr;
					//echo "60 ".$dta." - ".$dtb." - ".$descrx."<br/>";

					$sukses='';
					$gagal='';
					$Arr_ex=explode(",",$_POST['txtContent']);
					$Arr_Uniq=array_unique($Arr_ex);
					$Juml_arr=max(array_keys($Arr_Uniq));
					
					for($AA=1;$AA<=$Juml_arr;$AA++){
						
						$empid=trim($Arr_Uniq[$AA]);
						//$noletter=date("YmdHis").$AA;
							
						$datetime1 =$datepicker;
						//echo "75 ".strtotime($datetime1)." ".$datepicker." - ".$datepicker2." ".strtotime($datepicker2)."<br/>";
						
						while (strtotime($datetime1) <= strtotime($datepicker2)) {
						//for($datetime1=$datepicker;$datetime1<=$datepicker2;$datetime1++){
							$noletter=str_replace('-','',$datetime1).$empid;
							//echo "76 ".$datetime1." ".$datepicker." - ".$datepicker2."<br/>";//exit;
							save();
							
							//$_SESSION["emp_r".$empid]=$empid;
							//echo "76 ".$datetime1." ".$datepicker." - ".$datepicker2."<br/>";
							$datetime1 = date ("Y-m-d", strtotime("+1 day", strtotime($datetime1)));//looping tambah 1 date
						}
									
					}
					//exit;
					//$Tes='Save Process:\n Success: \n '.$sukses.'\n\n Fail: \n '.$gagal;
					echo '<script language="javascript">alert("Save process \n Sukses:'.$sukses.' \n\n Gagal:'.$gagal.' ");window.close();</script>';
					//echo "<script>alert(\"" . $Tes . "\"); window.close();</script>";
					include "proses_daily_att.php";
					
					$datepicker=$dta;
					$datepicker2=$dtb;
					$descr=$descrx;
					//echo "94 ".$dta." - ".$dtb." - ".$descrx."<br/>";
				}
			}
			 //echo "<script language='javascript'>alert('Save process success');</script>";
			 $filter_division=$_POST['filterdiv'];
			 $filter_dept=$_POST['dptFilter'];
			 $filter_cat=$_POST['filtercat'];
			 
		}
	}else{
		$noletter = $_GET['id'];
		$sqlquery="SELECT * FROM `tbashfchga` WHERE `noletter`='$noletter'";	
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		$empid=$data['empid'];
		$datepicker=$data['datet'];		
		$oldshift=$data['oldshift'];
		$newshift=$data['newshift'];
		$descr=$data['descr'];
		$updateid=$data['updateid'];
		$days=$data['days'];
		$normalday=$data['normal'];
		
	}//endif
	//echo "120 ".$datepicker." - ".$datepicker2."<br/>";	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$groupid=$r['shiftid'];				
	
	function save() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;global $uri; global $currholiday; global $txtedit;
		global $datepicker2;global $sukses;global $gagal;global $datetime1;global $normalday;
		
		$keico_username=getMyCookies('keico_username');	
			
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$sqlquery="SELECT * FROM `tbashfchga` WHERE `empid`='$empid' and `datet`='$datetime1'";	
			//echo "146 ".$sqlquery."<br/>";//exit;
			$Rquery=sql_query($sqlquery);
			$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
			if($data){
				$sqlquery="UPDATE `tbashfchga` SET `oldshift`='$oldshift', `newshift`='$newshift', ";
				$sqlquery.="`descr`='$descr', `updated`='$now', `username`='$keico_username', ";
				$sqlquery.="`days`='$currholiday',`normal`='$normalday', `fproc`='1' WHERE `empid`='$empid' and `datet`='$datetime1'";
				$aktif=1;
			}else{
				$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
				$sqlquery.="`descr`, `updated`, `username`, `days`, `normal`,`tgl_input`, `fproc`) VALUES ('$noletter', ";
				$sqlquery.="'$empid', '$datetime1', '$oldshift', '$newshift','$descr','$now','$keico_username', ";
				$sqlquery.="'$currholiday','$normalday','$now','1')";
				if($txtedit<>""){
					$aktif=1;
				}else{
					$aktif=0;
				}
			}
			
		}else{
			$msg="You don't have access ...";	
			echo "<script language='javascript'>alert('You don`t have access ...');</script>";
		}
				
		//$dt=$datetime1;
		$dt1=$datetime1;
		//$dt2=$datepicker2;
		$str=$descr;
		//echo "179 ".$sqlquery."<br/>";//exit;
		$hasil=sql_query($sqlquery);
		
		if ($hasil){
			list($c, $a, $b) = explode("-", $dt1);
			$sukses.=$empid.'['.$b.']'.', ';
			$datetime1=$dt1;
			//echo "186 ".$sukses."<br/>";//exit;
			if(empty($msg)){
				if($aktif==0){
					$hal="Insert Personal Shift Change";
					Log_User("Add", $hal, "No letter=>".$noletter);
				}else{
					$hal="Update Personal Shift Change";
					Log_User("Update", $hal, "No letter=>".$noletter);
				}
				//echo "<script language='javascript'>alert('Save process success..');</script>";							
				/*echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistshiftchangea.php';</script>";*/
			}
		}else{ 
			if(empty($msg)){
				list($c, $a, $b) = explode("-", $dt1);
				$gagal.=$empid.'['.$b.']'.', ';
				//$msg="Save process fail..";
				//echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function			
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
	$datepicker3=$datepicker;
	$datepicker4=$datepicker2;
?>
<html>
<head>
<title>Attendance -> Shift Change</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>

<script language="javascript">

	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
		
		$('#myTable').DataTable({
			"searching": false,
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);

							
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
		
		
		$('#myTable2').DataTable({
			"searching": false,
			"paging":   false,
			"ordering": false,
			"info":     false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""></option></select>')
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
		
		
		keyUp1();
		keyUp2();
	});
	
	function keyUp1(){
		var tSearchId=$("#tSearchId").val();
		
		var dtp1=$("#datepicker3").val();
		var dtp2=$("#datepicker4").val();
		
		$.ajax({
			type:"POST",
			url:"app/attendance/loadDataShiftChange.php",
			data:"DTP1="+dtp1+"&DTP2="+dtp2+"&tSearchId="+tSearchId,
			success:function(data){
				// alert(data);
				$('#tbodymytable').html(data);
			}
		});
	}
	
	function keyUp2(){
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();

		var txt=$('#txtContent').val().trim();
		// alert(txt);
		$.ajax({
			type:"POST",
			url:"app/attendance/loadDataShiftChange2.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyaSave(){
		var id=document.getElementById("empid").replace(" ", "");
		
		if (id!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker");
			}else{
				return false;
			}
		}else{
			return false;
		}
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
			// if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			// }
		}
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
	
	/*function inptotext(varCount){
		var OldText=$('#txtContent').val().trim();
	
		for (i=1;i<=varCount;i++){
			var chk = document.getElementById("empid_up"+i).value;	
			var box=document.getElementById("active_p("+i+")").checked;
			
			
			if (box == true){
				
				var CHK2=OldText + "," + document.getElementById("empid_up"+i).value;	
				alert(CHK2);
				// $('#txtContent').val(CHK2);
				document.getElementById("txtContent").value=CHK2;
				// return false;
			}
		}
	}*/
	
	
</script>
</head>

<body id="content" <?php echo $load;?>>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px; ">
		Personal Shift Change
	</div>
	<form method="POST" action="<?php echo $uri; ?>?menu=tbashiftchangea.php" name="frmTAS" target="_blank">
	<input type="Text" style="display:none" value="<?php echo $_GET['id'];?>" name="txtedit"/>
		<div id="container" style="float:left;">
		
			<?php
			if($_GET['action']<>"edit"){
			?>
			<!--<div style="float:left; width:500px; ">-->
					<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>				
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; ">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
					<div>
						Filter  &nbsp;&nbsp;
						Division :
						<select onChange="keyUp2()" id="filterdiv" name="filterdiv">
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
						<select onChange="keyUp2()" id="dptFilter" name="dptFilter">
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
						<select onChange="keyUp2()" id="filtercat" name="filtercat">
							<option></option>
							<?php 
								$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
								for($i=1; $i <= count($arrCategory); $i++){
									$arrCategory_e=explode(",",$arrCategory[$i]);
									$arrCategory_name=$arrCategory_e[1];
									
									if($arrCategory[$i]==$filter_cat){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $arrCategory[$i];?>" <?php echo $ya;?>><?php echo $arrCategory_name;?></option>
							<?php
								}
							?>
						</select>
					</div>	
				
				
				<div style="height:200px; width:930px; overflow:auto;">
					<table width="930" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td height="30" colspan="3">
								<table width="930" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
									<thead>
										<tr bgcolor="#F3F3F3">
											<th  height="30" align="center" style="<?php echo $border1;?>"  width="10">
												<strong>Action</strong>
											</th>
											
											<th align="center" style="<?php echo $border1;?>">
												<strong>USER ID</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>NIK</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Full name</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Division</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Department</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Category</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Shift</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Scedule</strong>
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
			<!--<textarea id="txtContent" name="txtContent" style="display:none;">-->
			<textarea id="txtContent" name="txtContent" style="display:none;">
				<?php echo $_POST['txtContent'];?>
			</textarea>
			<?php
			}else{
			?>
				<input type="text" name="input_edit" value="ada" style="display:none"/>
			<?php
			}
			?>
		
			<div style="border:1px solid #CCC; width:930px; overflow:auto; margin-top:20px;">
				<table width="930" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
							<strong>Personal Shift Change Information</strong>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
					if($_GET['action'] == "edit"){
					?>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="700" >
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
							</td>
						</tr>
					<?php
					}
					?>
					<tr style="display:none">
						<td height="25"><strong>Full Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
						</td>
					</tr>
					<tr style="display:none">
						<td height="25"><strong>Group Shift</strong></td>
						<td>
							<input name="groupid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="groupid" value="<?php echo $groupid; ?>" size="34" style="background:#FFF" readonly>
						</td>
					</tr>
					<tr>
						<td width="136" height="25">
							<strong>Date From</strong>
						</td>
						<td>
							<input type="text"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						</td>
						<?php
						if($_GET['action']=="edit"){
							$display_row="style='display:none;'";
						}else{
							$display_row="";
						}
						?>
						<td width="136" height="25" <?php echo $display_row;?> style="display:none"><strong>Date To</strong></td>
						<td <?php echo $display_row;?> style="">
							<input type="text"  name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
						</td>
					</tr>
					<tr style="display:none;">
						<td height="25"><strong>Old Shift</strong></td>
						<td>
							<select name="old" id="old">
								<?php 					
								$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
								$Rquery=sql_query($sqlquery);
								echo"<option value=''>Off</option>";
								
								while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
									$ya=(strtolower($oldshift)==strtolower($data['shiftworkname']))?"selected":"";
									$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
									echo "<option value'".$data["shiftworkname"]."' $ya> $shift</option>";
								}//end whi
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="25"><strong>New Shift</strong></td>
						<td>
							<select name="newshift" id="new">
								<?php 
								$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
								//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
								$Rquery=sql_query($sqlquery);
								echo"<option value=''>Off</option>";
								while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 			
									$ya=(strtolower($newshift)==strtolower($data['shiftworkname']))?"selected":"";
									$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
									echo "<option value='".$data["shiftworkname"]."' $ya> $shift</option>";
								}//end while
					
								if($newshift=="NW"){
									$ya_nw="selected='selected'";
								}else{
									$ya_nw="";
								}
								?>
								<option value="NW" <?php echo $ya_nw;?>>NW</option>
							</select>
						</td>
						<td height="25"><strong>Current Holiday</strong></td>
						<td>
							<input type="checkbox" name="curr_holiday" <?php if($days=="1"){echo "checked='checked'";}?>/>
							<span style="color:red">
								*Checklist if in the schedule NW/OFF but presen.
							</span>
						</td>
					</tr>

					<tr>
						<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						<td style="padding-top:5px;padding-bottom:5px;vertical-align:top">
							<textarea name="descr" cols="40" rows="3" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
						<td height="25"><strong>Normal Day</strong></td>
						<td>
							<input type="checkbox" name="normalday" <?php if($normalday=="1"){echo "checked='checked'";}?>/>
							<span style="color:red">
								*Checklist if in holiday but present / normal day.
							</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
						<td></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:930px; ">
				<table width="930" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong></strong></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
							<input type="submit" name="reload" value="Reload" class="button_other">
							<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistshiftchangea.php'" class="button_delete">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold">
							  &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					
					<tr>
						<td height="5" colspan="3">
							<br/><br />
							<div class="quest">
								&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
								<strong>Result save shift in periode : </strong>
								<input type="text" placeholder="Search" onkeyup="keyUp1();" id="tSearchId"/>
								
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="keyUp1();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" > &nbsp;
								
								- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="keyUp1();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();">
							</div>
							<div style="height:150px; overflow:auto; width:930px;">
								<table width="930" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
									<thead>
										<tr bgcolor="#F3F3F3">
											<th  align="center" style="<?php echo $border1;?>">												
											</th>
											<th  align="center" style="<?php echo $border1;?>">
												<strong>USER ID</strong>
											</th>
											<th  align="center" style="<?php echo $border1;?>">
												<strong>NIK</strong>
											</th>
											<th  align="center" style="<?php echo $border1;?>">
												<strong>FULLNAME</strong>
											</th>
											<th  align="center" style="<?php echo $border1;?>">
												<strong>DATE</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>NEW SHIFT</strong>
											</th>
										</tr>
									</thead>
									<tbody id="tbodymytable">
										
									</tbody>
								</table>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>


		<?php printListEmp("frmTAS");?>
	</form>
</body>
</html>
