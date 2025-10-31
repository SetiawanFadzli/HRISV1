<?php
	error_reporting(0);

	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(getMyCookies("nolettercookies")!=""){
		$noletter=getMyCookies("nolettercookies");
	}
	//else
	///	$noletter=date("YmdHis");	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$keico_username = getMyCookies("keico_username");
	
	$valuemenu="tbempmemorandum.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Employee Memorandum";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempmemorandum.php"); exit;}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_POST["save"])){
		$_POST["save"]="";
	}
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){	
		
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$jenis=$_POST['jenis'];
		$isi=$_POST['isi'];
		
		
		if ($_POST["save"]){
			if($input_edit<>""){
				save();
			}else{
				$Arr_ex=explode(",",$_POST['txtContent']);
				$Arr_Uniq=array_unique($Arr_ex);
				$Juml_arr=max(array_keys($Arr_Uniq));
				for($AA=1;$AA<=$Juml_arr;$AA++){
					
					$empid=trim($Arr_Uniq[$AA]);
					$nomemo=date("YmdHis").$empid.$AA;
					// echo "empid=>".$empid."<br/>";
					save();
				}
				// exit;
			}
		}
		
	}

	if($_GET['action']=="edit"){
		$empid = $_GET['empid'];
		$nomemo = $_GET['nomemo'];
		$query="select * from `tbempmemorandum` where `nomemo`='$nomemo'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$empid = $r['empid'];
		
		$dateList = $r['date'];
		$flag2=$r['flag2'];
		$datet=$r['tgl'];
		$jenis=$r['jenismemo'];
		$isi=$r['isi'];
	}
	
	if($_GET['action']=="edit"){
		$nomemo = $_GET['nomemo'];
	}else{
		if(strtolower($jenis)=="sp1"){
			$nomemo = "SP1";
		}else if(strtolower($jenis)=="sp2"){
			$nomemo = "SP2";
		}else if(strtolower($jenis)=="sp3"){
			$nomemo = "SP3";
		}else{
			$nomemo="";	
		}
		//$nomemo.=date("YmdHis");
		if($nomemo==""){
			$dtyear=date('Y');
			$str="SELECT * FROM `tbtnomemorandum` WHERE `noyear`='$dtyear'";			
			$Rqr=sql_query($str);
			$r=sql_fetch_array($Rqr, MYSQLI_ASSOC);
			$nocnt2=$r['nolast'];
			$nomemo=$nocnt2+1;
		}
	}
	
	if(!isset($_POST['reload'])){
		$_POST['reload']="";
	}

	if($_POST['reload']){
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$jenis=$_POST['jenis'];
		$nomemo=$_POST['nomemo'];
		$isi=$_POST['isi'];
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind()'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	function save() {
		if(!isset($aktif)){
			$aktif="";
		}
		if(!isset($msg)){
			$msg="";
		}
		
		if(!isset($uri)){
			$uri="";
		}
		global $msg; global $empid;global $datet;global $jenis;global $isi;global $updated;
		global $keico_username;global $nomemo;

		$updated = date("Y-m-d");
		$query = "Select * from `tbempmemorandum` where `nomemo` = '$nomemo' AND `empid`='$empid' AND `tgl`='$datet'";
		//echo "133 ".$query."<br/>";exit;
		$mysql = sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){			
			$str ="UPDATE `tbempmemorandum` SET `jenismemo`='$jenis',`isi`='$isi',
			`username`='$keico_username',`updated`='$updated' WHERE `empid`= '$empid' AND `tgl`='$datet' AND `nomemo` = '$nomemo'";			
		}else{						
			$str = "INSERT INTO `tbempmemorandum`(nomemo, empid, jenismemo, tgl, isi, updated, username, approved, flag2)VALUES(
			'$nomemo','$empid','$jenis','$datet','$isi', '$updated', '$keico_username', '', 'Manual')";			
		}		
		//echo "177 ".$str."<br/>";exit;
		$hasil=sql_query($str);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					// Log_User("Add", $hal, $empid);
				}else{
					// Log_User("Update", $hal, $empid);
				}													
				//update ke no memorandum terakhir
				$dtyear=date('Y');
				$str="SELECT * FROM `tbtnomemorandum` WHERE `noyear`='$dtyear'";			
				$Rqr=sql_query($str);
				$r=sql_fetch_array($Rqr, MYSQLI_ASSOC);
				$nocnt2=$r['nolast'];
				if($nomemo>$nocnt2){
					//echo "193 ".$nomemo." > ".$nocnt2."<br/>";//exit;
					$sqlquery="UPDATE `tbtnomemorandum` SET `nolast`='$nomemo',`descr`='created for id= $empid and date= $datet'  WHERE `noyear`='$dtyear'";												
					//echo "195 ".$sqlquery."<br/>";exit;
					sql_query($sqlquery);				
				}

				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbempmemorandum.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
	if(empty($time)) $time="00:00";
  	if(empty($datet)){$datet=date("Y-m-d");}
	
	if(empty($time2)) $time2="00:00";
  	if(empty($datet2)){$datet2=date("Y-m-d");}
	
	$arrMonth=array("01"=>"Januari","02"=>"Febuari","03"=>"Maret","04"=>"April","05"=>"Mei","06"=>"Juni","07"=>"Juli","08"=>"Agustus","09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember");
?>
<html>
	<head>
		<title>Employee -> Memorandum</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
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
				
				$('#myTable').DataTable({
				"searching": false,
				"scrollY":        "200px",
				"scrollCollapse": true,
				"bInfo": false,
				"paging": false,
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
				var jenis=document.getElementById("jenis").value.replace(" ","");
				
				if(id!="" && jenis!=""){
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}else{
						return false;	
					}
				}else{
					alert('Required is empty..');	
					return false;
				}
			}
			
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="none";	
				document.getElementById("srcEMP2").style.display="none";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}

			buttonClicked=false;

			
			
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

				function keyUp2(){
					var dptFilter=$("#dptFilter").val().trim();
					var filterdiv=$("#filterdiv").val().trim();
					var filtercat=$("#filtercat").val().trim();
					
					
					var txt=$('#txtContent').val().trim();
					// alert(txt);
					$.ajax({
						type:"POST",
						url:"app/employee/loadDataMemorandum.php",
						data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
						success:function(data){
							// alert(data);
							$('#tbodymytable2').html(data);
						}
					});
				}
		</script>
	</head>
	<?php
		if(!isset($load)){
			$load="";
		}
	?>
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Memorandum Employee</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbempmemoranduma.php" name="frmTAS">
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
				
				
				<div style="height:200px; width:930px;">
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
			
			
			
			
			
			
			
			
			
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Memorandum Information</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						
						<?php
							if($_GET['action']=="edit"){
						?>
						<tr>
							<td width="162" height="25"><strong>Employee ID</strong>
								<span style="color:#F00000">*</span>
							</td>
							<td colspan="2" >
								<?php
									if(strtolower($keico_username) != "everyone"){		
								?>
										<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
										
								<?php		
									}else{
										?>
										<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td colspan="3">
								<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>>
							</td>
						</tr>
						<?php
							}
						?>
						<tr>
							<td height="25"><strong>Memorandum Type</strong>
								<span style="color:#F00000">*</span>
							</td>
							<td>
								<select name="jenis" id="jenis" >
									<option value=""></option>
									<?php 
										$arrJenis=array(1 => "SP1", "SP2", "SP3");
										
										for($i=1; $i <= count($arrJenis); $i++){
											$ya=(strtolower($jenis)==strtolower($arrJenis[$i]))?"selected":"";
											echo "<option value=\"".$arrJenis[$i]."\" $ya> ".$arrJenis[$i]."</option>";
										}                
									?>
								</select>					
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Number</strong></td>
							<td>
								<input name="nomemo" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="nomemo" size="34" value="<?php echo $nomemo;?>" style="background:#FFF" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>>
							</td>
						</tr>

						<tr>
							<td width="162" height="25">
								<strong>Date</strong>
							</td>
							<td width="409">
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet" value="<?php if($flag2=='SYSTEM'){ echo $arrMonth[substr($datet,5,2)]; }else{ echo $datet; }?>" <?php if($flag2<>'SYSTEM'){ echo " id='datet' onFocus='this.select();'";}else{ echo "readonly='readonly'";} ?> onKeyPress="return DateValue(event)">
								<?php
									if($flag2<>'SYSTEM'){
								?>
										<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
								<?php
									}
								?>
								
							</td>
							<td width="1">&nbsp;</td>
							<td width="252">&nbsp;</td>
						</tr>
						<tr>
							<td height="25" valign="top" style="padding-top: 8px;"><strong>Description</strong></td>
							<td>
								<label for="isi"></label>
								<textarea name="isi" id="isi" cols="45" rows="5" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>><?php echo $isi;?></textarea>
							</td>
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
									$query="select * from `tbempmemorandum` where `nomemo`='".$nomemo."'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
							
									if($r["approved"] != 'c'){
										if($flag2<>'SYSTEM'){
								?>
									<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php 
										}
									}

									if($flag2<>'SYSTEM'){
								?>
										<input type="submit" name="reload" value="Reload" class="button_other">
								<?php
									}
								?>
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbempmemorandum.php'" class="button_delete">
								<?php 
									if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}
								?>
								<span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<br /><br />
								&nbsp;&nbsp;&nbsp;* = Required</span>
								<?php
									if($flag2=='SYSTEM'){
								?>
										<span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										<br /><br />
										&nbsp;&nbsp;&nbsp;This memorandum is created by system</span>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
		<?php //printListEmp_memorandum("frmTAS");?>
	</form>
	<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
	</body>
</html>
