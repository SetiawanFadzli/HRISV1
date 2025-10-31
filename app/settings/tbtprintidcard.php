<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
  	include "function_file/function_crypt.php";	
	// require_once "Mail.php";
	
	// echo "ss";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	// require_once("vendor/autoload.php"); 
	// echo encrypt("Keico12345678");
	getSystem();
	
	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Leave Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	setMyCookies("token_sesi_ovt", "true");
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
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
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
	 
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($_GET["action"])=="selected" ){
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
		
	}elseif($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
		$input_edit=$_POST['input_edit'];
		$num=$_POST['numpad'];
		$templateid=$_POST['templateid'];
		$noletterawal=$noletter;
		
		if($input_edit<>""){
			save();
			echo "<script language='javascript'>alert('Save process success');document.location.href='?menu=tbtlistprintidcard.php'</script>";
			// echo "<script language='javascript'>window.location.href='?menu=tbalistleavepermita.php';</script>";
		}else{
			$Arr_ex=explode(",",$_POST['txtContent']);
			$Arr_Uniq=array_unique($Arr_ex);
			// print_r($Arr_Uniq)."<br/>";
			$Juml_arr=max(array_keys($Arr_Uniq));
			$date_lock="";
			$Sukses="";
			
			for($AA=1;$AA<=$Juml_arr;$AA++){
				$empid=trim($Arr_Uniq[$AA]);
				
				if($Lock==0){
					save();
					$Sukses="1";
				}else{
					$date_lock=$datepicker;
				}
						
				list($a, $b, $c)=explode("-", $datepicker);
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $b, $c + 1, $a));
			}
			
			$filter_division=$_POST['filterdiv'];
			$filter_dept=$_POST['dptFilter'];
			$filter_cat=$_POST['filtercat'];
			
			if($Sukses=="1"){
				echo "<script language='javascript'>alert('Save process success');</script>";
			}
		}
			
		
		
	}else{
		$S_infa="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
		$Q_infa=sql_query($S_infa);
		$D_infa=sql_fetch_array($Q_infa,1);
		$name=$D_infa['firstname']." ".$D_infa['midname']." ".$D_infa['lastname'];
		
		$id=$_GET['id'];
		$S_template="SELECT * FROM `tbtprintidcard` WHERE `id`='$id'";
		$Q_template=sql_query($S_template);
		$D_template=sql_fetch_array($Q_template,1);
		$templateid=$D_template['templateid'];
	}
	
	

	if($_GET['action']=="change"){
		$groupleave=$_POST['groupleave'];
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$input_edit=$_POST['input_edit'];
		$filter_division=$_POST['filterdiv'];
		$filter_dept=$_POST['dptFilter'];
		$filter_cat=$_POST['filtercat'];
	}

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $templateid;
		
		sql_query("DELETE FROM `tbtprintidcard` WHERE `templateid`='$templateid' AND `empid`='$empid'");
		sql_query("INSERT INTO `tbtprintidcard` (`empid`,`templateid`, `updated`,`username`) VALUES ('$empid','$templateid','".date('Y-m-d H:i:s')."', '$username')");
		
		
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>	
<html>
<head>
    <title>Print Id Card</title>
    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
    <script language="javascript">
        $(function() {
			// $('#during').timepicker(); 
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			cek_jabodetabek();
			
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
		
		function cek_jabodetabek(){			
			if(document.getElementById('groupleave').value=="izin_khusus" && document.getElementById('place').value=="2"){
				document.getElementById('maxleave').value=parseInt(document.getElementById('maxleave').value) + 2;
				$(".vmaxleave").html(document.getElementById('maxleave').value);
			}else{				
				getMaxLeave();
			}
		}
        
        function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
        }
		
		function cekLeave(){
			var leave=$("input[name='reduceleave']").val();
			
			if(leave == 1){
				available=parseInt($("input[name='leavecredit']").val());
				getleave=parseInt($("input[name='during']").val());
				
				if(isNaN(available)) available=0;
				if(isNaN(getleave)) getleave=0;
				
				if(available - getleave < 0){
					alert('Not enough leave credits.');
					
					return false;	
				}
			}
		}
		
		function alert_ec(){
			alert('Please choose type leave first!');
		}
			
		function cekMaxLeave(){
			var max=parseInt($("#maxleave").val());
			var during=parseInt($("#during").val());
				
			if(isNaN(during)) during=0;
			if(isNaN(max)) max=0;
			
			if(during > max){
				alert("Length days is greater than max days!");
				
				return false;
			}
			
			return cekLeave();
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
            var id=document.getElementById("empid").value.replace(" ", "");
            
            if (id!=""){
                if(confirm("are you sure want save this data ?!")){
                    return cekDate("datepicker");
                }else{
                    alert('Required is empty..');
                    return false;
                }
            }else{
                alert('Required is empty..');
                return false;
            }
        }
        
        function showDefault(){//
            document.getElementById("container").style.visibility="visible";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
        }
        
        function showFind(){//
            document.getElementById("container").style.visibility="hidden";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
        }
        
        function myOpenWindow() {
            myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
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

	function keyUp2(){
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();

		var txt=$('#txtContent').val().trim();
		// alert(txt);
		$.ajax({
			type:"POST",
			url:"app/employee/loadDataempprint.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
		
    </script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Print Id Card</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbtprintidcard.php&action=change&id=<?php echo $_GET['id'];?>" name="frmTAS">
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


<div style="border:1px solid #CCC; width:930px; overflow:auto">
<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
<table width="930" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Print ID Card Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
	<?php
		if($_GET['id'] <> ""){
	?>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><span style="color:#F00000">
    <?php
    	if($BROWS == 1){
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $_GET['empid']; ?>" size="22" readonly/>
		<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">-->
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
    <td width="136" height="25"><strong>Template</strong></td>
    <td>
		<select name="templateid">
			<option></option>
			<?php
			$S="SELECT * FROM `tbtuploadidcard` ORDER BY `id`";
			$Q=sql_query($S);
			WHILE($D=sql_fetch_array($Q,1)){
				if($templateid==$D['id']){
					$ya="selected='selected'";
				}else{
					$ya="";
				}
			?>
				<option <?php echo $ya;?> value="<?php echo $D['id'];?>"><?php echo $D['formname'];?></option>
			<?php
			}
			?>
		</select>
	</td>
  </tr>
  <tr style="display:none">
    <td width="136" height="25"><strong>Working Area</strong></td>
    <td>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="workingarea" id="workingarea" value="<?php echo $workingarea;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
    </td>
  </tr>
 
  <tr style="display:none">
    <td height="25"><strong>Type Leave</strong></td>
    <td>
		<select name="groupleave" id="groupleave" onChange="frmTAS.submit();">
			<option value="" <?php if ($groupleave=="") { echo "selected"; } ?> ></option>
			<option value="cuti" <?php if (STRTOLOWER($groupleave)=="cuti") { echo "selected"; } ?> >Cuti</option>
			<option value="dinas" <?php if ($groupleave=="dinas") { echo "selected"; } ?> >Dinas</option>
			<option value="izin" <?php if ($groupleave=="izin") { echo "selected"; } ?> >Izin</option>
			<option value="izin_khusus" <?php if ($groupleave=="izin_khusus") { echo "selected"; } ?> >Izin Khusus</option>
		</select>
    </td>
  </tr>
   
	 
 

<tr>
  <td height="5"></td>
  <td></td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>



<div style="border:1px solid #CCC; width:930px; overflow:hidden;">
<table width="930" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" class="title_in_box2"></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
    <?php
		$query="SELECT `approved`, `approved2` FROM `tbaleavea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){		
		} else {
	?>
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		}
	?>

	<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistprintidcard.php'" class="button_delete">
	<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
	<span style="color:#F00000;font-weight:bold"><br /><br />
	&nbsp;&nbsp;&nbsp;* = Required
</span>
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
<script>
	$(document).ready(function(e) {
        $("select[name='select']").change(function(){
			getReduceLeave();
			
		});
		
		getReduceLeave();
		getMaxLeave();
    });
	
	function getReduceLeave(){
		$.ajax({
			url: 'ajax.php?menu=leavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$("input[name='reduceleave']").val(data);
			}
		});
	}
	
	function getMaxLeave(){
		$.ajax({
			url: 'ajax.php?menu=maxleavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$(".vmaxleave").html(data);
				$("#maxleave").val(parseInt(data));//
			}
		});
	}
</script>
</body>
</html>
