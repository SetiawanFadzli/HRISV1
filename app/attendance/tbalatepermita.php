<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	
	getSystem();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbalistlatepermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Late Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
		// $noletter=$_GET['id'];
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
		
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$during=($_POST['during']);
		$hour_out=$_POST['hour_out'];
		$descr=$_POST['descr'];
		$passaway=($_POST['passaway']=="on")?"c":"u";
		$display=$_POST['display'];
		$flagremoved=($_POST['flagremoved']=="on")?"1":"0";
		
	}else{
		$noletter=$_GET['id'];
		$query="select * from `tbalatepermita` where `noletter` = '$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$empid=$r['empid'];	
			$datepicker=$r['datet'];
			$during=($r['during']);
			$descr=$r['descr'];
			$passaway=$r['passaway'];
			$display=$r['display'];
			$flagremoved=$r['revisi'];
		}
	}
	
	if($_POST["save"]){
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{
			if($display=="on"){
				$display="c";
			}
			// echo "70 =>".$display."<br/>";
			// exit;
			$Arr_ex=explode(",",$_POST['txtContent']);
			$Arr_Uniq=array_unique($Arr_ex);
			// print_r($Arr_Uniq)."<br/>";
			$Juml_arr=max(array_keys($Arr_Uniq));
			
			// ECHO "Empid =>".$_POST['empid1']."<BR/>";
			// exit;
			$date_lock="";
			$Sukses="";
			for($AA=1;$AA<=$Juml_arr;$AA++){
				$empid=trim($Arr_Uniq[$AA]);
				save();
			}
		}
	};
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $now;global $keico_username; global $approved; global $uri; global $BROWS; global $username; global $APPROVED;
		global $fromhost; global $subject; global $messages; global $to; global $companyid;
		global $emailfrom; global $password; global $host; global $port; global $display;global $flagremoved;
		
		$keico_username=getMyCookies('keico_username');
		
		if(getMyCookies("nolettercookies") == ""){
			if($APPROVED == 1){
				$INS1=", `approved`, `acc`, `date_acc`";	
				$INS2=", '', '', ''";	
			}
			
			$query="INSERT INTO `tbalatepermita` (`noletter`, `empid`, `datet`, `during`, `descr`,`revisi`, `passaway`, `updated`, `username`, 
					`tgl_input`{$INS1}, `fproc`) VALUES ('$noletter', '$empid', '$datepicker', '$during', '$descr', '$flagremoved', '$passaway', 
					'$now', '$keico_username', '$now'{$INS2},'1')";
		} else {
			
			$query="UPDATE `tbalatepermita` SET `empid`='$empid', `datet`='$datepicker', `during`='$during', 
					`descr`='$descr', `revisi`='$flagremoved',`passaway`='$passaway'{$UPD}, `fproc`='1' WHERE `noletter`='$noletter'";
		}
		
		//echo "151 ".$query."<br/>";exit;
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			include "proses_daily_att.php";
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
				}else{
					Log_User("Update", $hal, $empid);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'late permit',0,0,$now,$keico_username,"waiting to approve",$noletter);	
				 echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbalistlatepermita.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
		
	if(empty($passaway)) $passaway="c";
	if(empty($during)) $during="00:00";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
	<head>
		<title>Attendance -> Late Permit</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<script language="javascript" type="text/javascript">
			$(function() {
				$('#during').timepicker(); 
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
					$('#myTable').DataTable({
					initComplete: function () {
						// this.api().columns([0, 1, 9]).every( function () {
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
				
				keyUp2();
			});
			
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
			
			function tanyasave(){
				var id=document.getElementById("empid").value.replace(" ","");
				var during = document.getElementById("during").value.replace(" ","");
				
				if(id!="" && during !=""){
					
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}
				}else{
					
					if(id==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(during==""){
						document.getElementById("during").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("during").setAttribute("style","1px solid #CCC");
					}
					alert('Require is empty..');	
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
				// document.getElementById("srcEMP").style.visibility="visible";
				document.getElementById("srcEMP").setAttribute("style","display:block");
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
				
			function cekValue(){
				var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
				var hour1=document.getElementById("during").value;
				HH1="";MM1="";
				
				if(hour1.replace(" ","") == "") hour1="00:00";
				
				var search1=hour1.search(":");
				
				if(search1 != -1){
					var times1=hour1.split(":");
					HH1=times1[0];
					MM1=times1[1];
					
					if(HH1.length==0) HH1="00";
					if(HH1.length==1) HH1="0"+HH1;
					if(MM1.length==0) MM1="00";
					if(MM1.length==1) MM1="0"+MM1;
					
					if(parseFloat(HH1) > 23) HH1="23";
					if(parseFloat(HH1) < 1) HH1="00";
					if(parseFloat(MM1) > 59) MM1="59";
					if(parseFloat(MM1) < 1) MM1="00";
				}else{
					HH1="00";
					if(parseFloat(hour1) > 59){MM1="59";}
					else if(parseFloat(hour1) < 1) {MM1="00";}
					else{MM1=parseFloat(hour1);}
					
					var minute1=parseFloat(MM1)+'';
					if(minute1.length == 1) MM1="0"+parseInt(MM1);
				}
				
				document.getElementById("during").value=HH1+":"+MM1;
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

			function keyUp2(){
				var dptFilter=$("#dptFilter").val().trim();
				var filterdiv=$("#filterdiv").val().trim();
				var filtercat=$("#filtercat").val().trim();

				var txt=$('#txtContent').val().trim();
				// alert(txt);
				$.ajax({
					type:"POST",
					url:"app/attendance/loadDataLate.php",
					data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
					success:function(data){
						// alert(data);
						$('#tbodymytable2').html(data);
					}
				});
			}
			
		</script>
	</head>
	<!--FORM===============================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Late Permit</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbalatepermita.php" name="frmTAS">
			<div id="container">
			
			
			
			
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
												<strong>Leave Credits</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Cuti Bersama</strong>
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
			<?php
			}else{
			?>
				<input type="text" name="input_edit" value="ada" style="display:none"/>
			<?php
			}
			?>
			
			
			
			
			
			
			
			
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Late Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<?php
		if($_GET['id'] <> ""){
	?>
						
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="700" >
	<?php
    	if($BROWS == 1){
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
    <?php
        }else{
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
    <?php
        }
    ?>
    <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td>
								<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<?php
		}
						?>
						<tr>
							<td width="136" height="25"><strong>Date</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							</td>
						</tr>
						<tr style="display:none;">
							<td height="25"><strong>Length</strong></td>
							<td>
								<input name="during" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="during" value="<?php echo $during; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
								HH:MM
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						
						<tr style="display:none">
							<td><strong>Not Displayed in Report</strong></td>
							<td>
								<input type="checkbox" name="display" checkbox="checkbox"/>
							</td>
						</tr>
						
						<tr style="display:none">
							<td height="25"><strong>Full Time</strong></td>
							<td><input name="passaway" type="checkbox" id="passaway" <?php if(strtolower($passaway) == "c") echo "checked";?>></td>
						</tr>
						<tr>
							<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
							<td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
						</tr>
						<tr style="display:none">
							<td height="25"><strong>late hours removed</strong></td>
							<td><input name="flagremoved" type="checkbox" id="flagremoved" <?php if(strtolower($flagremoved) == "1") echo "checked";?>></td>
						</tr>
						<tr>
							<td height="5"></td>
							<td></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php
                                    $query="SELECT `approved`, `approved2` FROM `tbalatepermita` WHERE `noletter`='$noletter'";
                                    $mysql=sql_query($query);
                                    $r=sql_fetch_array($mysql, MYSQLI_ASSOC);
                                    if($r["approved"] == "c"){
                                    } else {
                                ?>
								<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php'" class="button_delete">
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Require</span>
							</td>
						</tr>
					<tr>
						<td height="5"></td>
					</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmTAS");?>
		</form>
	</body>
	<!--END FORM===============================================================================================================-->
</html>
