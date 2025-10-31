<?php
	set_time_limit(0);
	include "function_file/function_getsys.php";
	// include "function_file/function_crypt.php";
	// include "function_file/function_paging.php";
	// require_once "Mail.php";
	// require ("common/function/phpmailer/class.phpmailer.php");
	// require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	// getSystem();
	
	if($_GET['modeform']=="new"){
		
		clearMyCookies("hour_ina_vehicle_".$keico_username);
		clearMyCookies("hour_outa_vehicle_".$keico_username);
		clearMyCookies("date_vehicle_".$keico_username);
		clearMyCookies("date_vehicle2_".$keico_username);
		clearMyCookies("empid_vehicle_".$keico_username);
		clearMyCookies("vehicle_vehicle_".$keico_username);
		clearMyCookies("driver_vehicle_".$keico_username);
		clearMyCookies("descr_vehicle_".$keico_username);
		clearMyCookies("id_vehicle_".$keico_username);
		
	}
	
	$valuemenu="tbequipreqvehiclelsta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Equipment Vehicle";
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$load="onLoad=''";
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_GET["empid"])){
		$_GET["empid"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){		
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($_GET["action"]) == "findvehicle"){
		$findid=$_POST["tfindVehicle"];
		$load="onLoad='showFind_vehicle();'";
	}
	
	if(strtolower($_GET["action"]) == "findempdriver"){
		$findid=$_POST["tfindDriver"];
		$load="onLoad='showFind_driver();'";
	}
	
	setMyCookies("token_sesi_ovt", "true");
	
	$BROWS=1;
	$ACCESS=0;
	$edit='0';
	$app1='';
	$app2='';
	$sisnoletter='';
	$username=$keico_username;	
	
	if($_GET['modeform']=="new"){
		clearMyCookies("descr_vehicle_".$keico_username);
	}
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccessb();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");	
			
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	// if($arrmenuread[$fndmenu]!="c"){
		/*echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();*/
	// }
	
	if(!$_GET['action']){
		setMyCookies("empid_vehicle_".$keico_username,"");
	}
	
	
	if($_GET['action']=="change"){
		$id=getMyCookies("noletter_vehicle_".$keico_username);
		$hour_ina=$_POST['hour_ina'];
		$hour_outa=$_POST['hour_outa'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("hour_ina_vehicle_".$keico_username,$hour_ina);
		setMyCookies("hour_outa_vehicle_".$keico_username,$hour_outa);
		setMyCookies("date_vehicle_".$keico_username,$_POST['datepicker']);
		setMyCookies("date_vehicle2_".$keico_username,$_POST['datepicker2']);
		$empid=getMyCookies("empid_vehicle_".$keico_username);
		$vehicle=getMyCookies("vehicle_vehicle_".$keico_username);
		
		$driver=getMyCookies("driver_vehicle_".$keico_username);
		// echo "104 =>".$driver."<br/>";
		$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='$driver'";
		$Q_driver=sql_query($S_driver);
		$D_driver=sql_fetch_array($Q_driver,1);
		$drivername=$D_driver['firstname']." ".$D_driver['midname']." ".$D_driver['lastname'];
		$descr=getMyCookies("descr_vehicle_".$keico_username);
		// echo "123 =>".$descr."<br/>";
		if($descr==""){
			$descr=$_POST['descr'];
		}
		$dtnow=date("Y-m-d");
		$tmnow=date("H:i");
		if($dtnow==$datepicker){
			if($hour_ina<$tmnow && $hour_ina<>"00:00"){
				echo "<script>alert('time < current time');</script>";
				$hour_ina=$tmnow;
			}
		}
		
		if($dtnow==$datepicker2){
			if($hour_outa<$tmnow && $hour_outa<>"00:00"){
				echo "<script>alert('time < current time');</script>";
				$hour_outa=$tmnow;
			}
		}
	}
	
	if($_POST["save"]){
		$date=$_POST['datepicker'];
		$date2=$_POST['datepicker2'];
		$starthour=$date." ".$_POST['hour_ina'];
		$endhour=$date2." ".$_POST['hour_outa'];
		
		$stringtime1=strtotime($starthour);
		$stringtime2=strtotime($endhour);
		
		$empid=$_POST['empid'];
		$toolid=$_POST['vehicle'];
		$driver=$_POST['driver'];
		$descr=$_POST['descr'];
		
		if($stringtime1>=$stringtime2){
			// echo "1";
			// exit;
			echo "<script type='text/javascript'>alert('Start time > End Time');</script>";
		}else{
			// echo "2";
			// exit;
			// if(($_POST['hour_ina']<>"00:00") && ($_POST['hour_outa']<>"00:00") && ($empid<>"") && ($toolid<>"") && ($driver<>"")){
			if(($_POST['hour_ina']<>"00:00") && ($_POST['hour_outa']<>"00:00") && ($empid<>"") && (($toolid<>"") || ($driver<>""))){
			// if(($_POST['hour_ina']<>"00:00") && ($_POST['hour_outa']<>"00:00") && ($empid<>"") && ($driver<>"")){
				save();
			}else{
				echo "<script type='text/javascript'>alert('Data is empty');</script>";
			}
		}
	}
	
	if(strtolower($_GET["action"]) == "selected" && $_GET['toolid']==""){
		$id=getMyCookies("noletter_vehicle_".$keico_username);
		// echo "<br/>";
		$empid=$_GET["empid"];	
		
		// echo "182 -";
		// exit;
		
		setMyCookies("empid_vehicle_".$keico_username,$empid);
		$hour_ina=getMyCookies("hour_ina_vehicle_".$keico_username);
		$hour_outa=getMyCookies("hour_outa_vehicle_".$keico_username);
		
		// echo "183->".$hour_ina."<br/>";
		// echo "184->".$hour_outa."<br/>";
		
		$datepicker=getMyCookies("date_vehicle_".$keico_username);
		$datepicker2=getMyCookies("date_vehicle2_".$keico_username);
		$vehicle=getMyCookies("vehicle_vehicle_".$keico_username);
		// echo "170 =>".$vehicle."<br/>";
		$driver=getMyCookies("driver_vehicle_".$keico_username);
		
		$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='$driver'";
		$Q_driver=sql_query($S_driver);
		$D_driver=sql_fetch_array($Q_driver,1);
		$drivername=$D_driver['firstname']." ".$D_driver['midname']." ".$D_driver['lastname'];
		
		$S_cek_veh="SELECT * FROM `tbtvehiclerequesta` WHERE `id`='".getMyCookies("id_vehicle_".$keico_username)."'";
		// echo $S_cek_veh;
		// echo "199->".$_POST['descr'];
		$Q_cek_veh=sql_query($S_cek_veh);
		$D_cek_veh=sql_fetch_array($Q_cek_veh,1);
		$descr=$D_cek_veh['descr'];
		// echo "194=>".$descr."<br/>";
		setMyCookies("descr_vehicle_".$keico_username,$descr);
		// $descr=getMyCookies("descr_vehicle_".$keico_username);
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	
	
	if(strtolower($_GET["action"]) == "selected" && $_GET['toolid']<>""){ // PILIH VEHICLE
		$id=getMyCookies("noletter_vehicle_".$keico_username);
		// echo "173 ->".$id."<br/>";
		$empid=getMyCookies("empid_vehicle_".$keico_username);
		$vehicle=$_GET['toolid'];
		setMyCookies("vehicle_vehicle_".$keico_username,$vehicle);
		$hour_ina=getMyCookies("hour_ina_vehicle_".$keico_username);
		$hour_outa=getMyCookies("hour_outa_vehicle_".$keico_username);
		$datepicker=getMyCookies("date_vehicle_".$keico_username);
		$datepicker2=getMyCookies("date_vehicle2_".$keico_username);
		$driver=getMyCookies("driver_vehicle_".$keico_username);
		
		$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='$driver'";
		$Q_driver=sql_query($S_driver);
		$D_driver=sql_fetch_array($Q_driver,1);
		$drivername=$D_driver['firstname']." ".$D_driver['midname']." ".$D_driver['lastname'];
		
		$descr=getMyCookies("descr_vehicle_".$keico_username);
	}
	
	if(strtolower($_GET["action"]) == "selected" && $_GET['driverid']<>""){ //PILIH DRIVER
		$id=getMyCookies("noletter_vehicle_".$keico_username);
		// echo "173 ->".$id."<br/>";
		// echo "182=>".getMyCookies("empid_vehicle_".$keico_username);
		$empid=getMyCookies("empid_vehicle_".$keico_username);
		$vehicle=getMyCookies("vehicle_vehicle_".$keico_username);
		$hour_ina=getMyCookies("hour_ina_vehicle_".$keico_username);
		$hour_outa=getMyCookies("hour_outa_vehicle_".$keico_username);
		$datepicker=getMyCookies("date_vehicle_".$keico_username);
		$datepicker2=getMyCookies("date_vehicle2_".$keico_username);
		$driver=$_GET['driverid'];
		$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='$driver'";
		$Q_driver=sql_query($S_driver);
		$D_driver=sql_fetch_array($Q_driver,1);
		$drivername=$D_driver['firstname']." ".$D_driver['midname']." ".$D_driver['lastname'];
		setMyCookies("empid_vehicle_".$keico_username,$empid);
		setMyCookies("driver_vehicle_".$keico_username,$driver);
	}
	
	if($_GET['action']=="edit"){
		$S_cek_veh="SELECT * FROM `tbtvehiclerequesta` WHERE `id`='".$_GET['id']."'";
		$Q_cek_veh=sql_query($S_cek_veh);
		$D_cek_veh=sql_fetch_array($Q_cek_veh,1);
		$id=$_GET['id'];
		setMyCookies("noletter_vehicle_".$keico_username,$id);
		$start_exp=explode(" ",$D_cek_veh['starthour']);
		$end_exp=explode(" ",$D_cek_veh['endhour']);
		// echo "204 =>".$start_exp[0]."<br/>";
		$datepicker=$start_exp[0];
		$datepicker2=$end_exp[0];
		$hour_ina=substr($start_exp[1],0,5);
		$hour_outa=substr($end_exp[1],0,5);
		$empid=$D_cek_veh['empid'];
		$vehicle=$D_cek_veh['toolid'];
		$driver=$D_cek_veh['driverid'];
		$APPROVED=$D_cek_veh['approved'];
		$APPROVED2=$D_cek_veh['approved2'];
		$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='$driver'";
		$Q_driver=sql_query($S_driver);
		$D_driver=sql_fetch_array($Q_driver,1);
		$drivername=$D_driver['firstname']." ".$D_driver['midname']." ".$D_driver['lastname'];
		$descr=$D_cek_veh['descr'];
		// $empid=getMyCookies("empid_vehicle_".$keico_username);
		setMyCookies("empid_vehicle_".$keico_username,$empid);
		setMyCookies("hour_ina_vehicle_".$keico_username,$hour_ina);
		setMyCookies("hour_outa_vehicle_".$keico_username,$hour_outa);
		setMyCookies("date_vehicle_".$keico_username,$datepicker);
		setMyCookies("date_vehicle2_".$keico_username,$datepicker2);
		setMyCookies("date_vehicle2_".$keico_username,$datepicker2);
		setMyCookies("vehicle_vehicle_".$keico_username,$vehicle);
		setMyCookies("driver_vehicle_".$keico_username,$driver);
		setMyCookies("id_vehicle_".$keico_username,$_GET['id']);
		setMyCookies("descr_vehicle_".$keico_username,$descr);
	
	}
	
	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $updateid;global $username;
		global $hour_in;global $hour_out;global $hour_ina;global $hour_outa;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $otoutside;
		global $sisnoletter; global $edit;global $cutbreake; global $cutoff; global $date; global $starthour; global $endhour;
		global $toolid; global $driver; global $descr;
		
		if(getMyCookies("id_vehicle_".$keico_username)==""){					
			
			if(strtolower($keico_username)=="admin"){
				$VALUES="'c','".date("Y-m-d")."','administrator','c','".date("Y-m-d")."','administrator',";
			}else{
				$VALUES="'','','','','','',";
			}
	
			//simpan deh
			$query="INSERT INTO `tbtvehiclerequesta` (`empid`, `toolid`, `date`, `starthour`, `endhour`, `driverid`, `descr`, `approved`,`date_acc`,`acc`,`approved2`,`date_acc2`,`acc2`,
				`updated`, `username`) VALUES ('$empid', '$toolid', '$date', 
				'$starthour', '$endhour', '$driver', '$descr',".$VALUES." '".date("Y-m-d H:i:s")."', '$keico_username')";	
			$hasil=sql_query($query);
			
		} else {
			$query="UPDATE `tbtvehiclerequesta` SET `empid`='$empid', `toolid`='$toolid', `date`='$date', 
					`starthour`='$starthour', `endhour`='$endhour', `driverid`='$driver', `descr`='$descr', 
					`updated`='$now', `username`='$keico_username'
					WHERE `id`='".getMyCookies("id_vehicle_".$keico_username)."'";
			
			$hasil=sql_query($query);
			
			if ($hasil){ 									
				// Log_User("Update", $hal, $empid);
				// Get_Data_Before_SendEmail($empid,$datepicker,$hour_in,$hour_out,$hour_ina,$hour_outa,$otoutside,$descr);
			}else{
				if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		}
		
		clearMyCookies("hour_ina_vehicle_".$keico_username);
		clearMyCookies("hour_outa_vehicle_".$keico_username);
		clearMyCookies("date_vehicle_".$keico_username);
		clearMyCookies("date_vehicle2_".$keico_username);
		clearMyCookies("empid_vehicle_".$keico_username);
		clearMyCookies("vehicle_vehicle_".$keico_username);
		clearMyCookies("driver_vehicle_".$keico_username);
		clearMyCookies("descr_vehicle_".$keico_username);
		clearMyCookies("id_vehicle_".$keico_username);
		
		echo "<script language='javascript'>
			alert('Save process success..'); 
			window.location='". $_SERVER["PHP_SELF"] . "?menu=tbavehiclea.php';
		  </script>";
		
	}	
	

	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept]=$data['sectionname'];
			}else if ($data['sectionstatus']=="title") {
				$ititle++; 
				$ArrTitle[$ititle]=$data['sectionname'];
			}
		}
	}
	
	
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
  	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	// echo "323 =>".$datepicker."<br/>";
	
?>
<html>
<head>
<title>Equipment -> Vehicle Letter</title>

<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<?php 
$grabber= setScriptPayroll();
echo $grabber;
?>
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script src="plugins/select2/select2.full.min.js"></script>

<script language="javascript">
	$(function() {
		$(".select2").select2();
		$('#hour_in').timepicker();
		$('#hour_out').timepicker();
		$('#hour_ina').timepicker();
		$('#hour_outa').timepicker();	
		var a;
		
		$( "#datepicker" ).datepicker({ 
			<?php if($id==""){?>
			minDate: 0,
			<?php }?>
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			<?php if($id==""){?>
			minDate: 0,
			<?php }?>
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$('#myTable').DataTable({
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
	});
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault_Driver(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		document.getElementById("srcDriver").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcDriver").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault_Vehicle(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		document.getElementById("srcVehicle").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcVehicle").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").setAttribute("style","display:block");
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function showFind_vehicle(){
		document.getElementById("container").style.visibility="hidden";		
		document.getElementById("srcVehicle").setAttribute("style","display:block");
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcVehicle").show("drop", { direction: "down" }, 1000);});
	}
	
	function showFind_driver(){
		document.getElementById("container").style.visibility="hidden";		
		document.getElementById("srcDriver").setAttribute("style","display:block");
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcDriver").show("drop", { direction: "down" }, 1000);});
	}
	
	function tanyasave(){
		var id=document.getElementById("empidselect[]").value.replace(" ","");
		
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return true;
			}else{				
				return false;
			}
		}else{
			alert('Required is empty..');	
			return false;
		}
	}
	
	function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}
	
	function checkAll(varObj, varCount) {
	
	
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		// alert('Tes');
		for (i = 1; i <= varCount; i++) {

			var box = document.getElementById(varObj + "(" + i + ")").checked;
			// alert(box);
			if (box == true) {
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
	
function cekValue(){
	var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
	var hour1=document.getElementById("hour_in").value;
	var hour2= document.getElementById("hour_out").value;
	var hour3=document.getElementById("hour_ina").value;
	var hour4= document.getElementById("hour_outa").value;
	HH1="";MM1="";HH2="";MM2="";HH3="";MM3="";HH4="";MM4="";
	
	if(hour1.replace(" ","") == "") hour1="00:00";
	if(hour2.replace(" ","") == "") hour2="00:00";
	if(hour3.replace(" ","") == "") hour3="00:00";
	if(hour4.replace(" ","") == "") hour4="00:00";
	
	var search1=hour1.search(":");
	var search2=hour2.search(":");
	var search3=hour3.search(":");
	var search4=hour4.search(":");
	
	if(search1 != -1){
		var times1=hour1.split(":");
		HH1=times1[0];
		MM1=times1[1];
		
		if(HH1.length==0) HH1="";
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
	
	if(search2 != -1){
		var times2=hour2.split(":");
		HH2=times2[0];
		MM2=times2[1];
		
		if(HH2.length==0) HH2="00";
		if(HH2.length==1) HH2="0"+HH2;
		if(MM2.length==0) MM2="00";
		if(MM2.length==1) MM2="0"+MM2;
		
		if(parseInt(HH2) > 23) HH2="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM2) > 59) MM2="59";
		if(parseInt(MM2) < 1) MM2="00";
	}else{
		HH2="00";
		if(parseFloat(hour2) > 59){MM2="59";}
		else if(parseFloat(hour2) < 1) {MM2="00";}
		else{MM2=parseFloat(hour2);}
		
		var minute2=parseFloat(MM2) + '';
		if(minute2.length == 1) MM2="0" + parseInt(MM2);
	}
	
	if(search3 != -1){
		var times3=hour3.split(":");
		HH3=times3[0];
		MM3=times3[1];
		
		if(HH3.length==0) HH3="00";
		if(HH3.length==1) HH3="0"+HH3;
		if(MM3.length==0) MM3="00";
		if(MM3.length==1) MM3="0"+MM3;
		
		if(parseFloat(HH3) > 23) HH3="23";
		if(parseFloat(HH3) < 1) HH3="00";
		if(parseFloat(MM3) > 59) MM3="59";
		if(parseFloat(MM3) < 1) MM3="00";
	}else{
		HH3="00";
		if(parseFloat(hour3) > 59){MM3="59";}
		else if(parseFloat(hour3) < 1) {MM3="00";}
		else{MM1=parseFloat(hour3);}
		
		var minute3=parseFloat(MM3)+'';
		if(minute3.length == 1) MM3="0"+parseInt(MM3);
	}
	
	if(search4 != -1){
		var times4=hour4.split(":");
		HH4=times4[0];
		MM4=times4[1];
		
		if(HH4.length==0) HH4="00";
		if(HH4.length==1) HH4="0"+HH4;
		if(MM4.length==0) MM4="00";
		if(MM4.length==1) MM4="0"+MM4;
		
		if(parseInt(HH4) > 23) HH4="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM4) > 59) MM4="59";
		if(parseInt(MM4) < 1) MM4="00";
	}else{
		HH4="00";
		if(parseFloat(hour4) > 59){MM4="59";}
		else if(parseFloat(hour4) < 1) {MM4="00";}
		else{MM2=parseFloat(hour4);}
		
		var minute4=parseFloat(MM4) + '';
		if(minute4.length == 1) MM4="0" + parseInt(MM4);
	}
	
	document.getElementById("hour_in").value=HH1+":"+MM1;
	document.getElementById("hour_out").value=HH2+":"+MM2;
	
	document.getElementById("hour_ina").value=HH3+":"+MM3;
	document.getElementById("hour_outa").value=HH4+":"+MM4;
}

//tabel lookup employee
$(function () {			
	$('#lookup').DataTable({});
	$('#lookup2').DataTable({});
	$('#lookup3').DataTable({});
});

</script>
</head>
<body <?php echo $load;?>>
<p class="title_top_content">Vehicle Letter</p>

<!--<input id="tesuang" type="text" value="<?php echo number_format(round(floatval($rrr)), 0, '.', ',');?>" onfocus="focusss()" onfocusout="focusss2()"/>-->
	<form method="POST" action="<?php echo $uri; ?>?menu=tbavehiclea.php&action=change" name="frmTAS" id="frmTAS">
		<div id="container">
			<div style="border:1px solid #CCC; width:1050px; overflow:auto; margin-top:20px;">
				<table border="0">
					<tr>
						<td>
							<table width="500" border="0" cellspacing="2" cellpadding="2">
								<tr>
									<td height="30" colspan="2" class="title_in_box1">Vehicle Information</td>
								</tr>
								<tr>
									<td height="5" colspan="2"></td>
								</tr>  
								<input type="hidden" id="sisnoletter" name="sisnoletter"  value="<?php echo $sisnoletter;?>">
								<input type="hidden" id="crud" name="crud"  value="<?php echo $edit;?>">
								<tr>
									<td width="136" height="25"><strong>Start Date</strong></td>
									<td>
										<?php
										// echo "574 =>".$datepicker."<br/>";
										if($APPROVED2<>"" && $APPROVED<>""){
											$ya="readonly='readonly'";
										}else{
											$ya="id='datepicker'";
										}
										?>
										<input <?php echo $ya;?> type="text" onChange="frmTAS.submit();" size="7"  name="datepicker"  value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
										<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
										<strong>End Date</strong>
										<?php
										if($APPROVED2<>"" && $APPROVED<>""){
											$ya="readonly='readonly'";
										}else{
											$ya="id='datepicker2'";
										}
										?>
										<input type="text" onChange="frmTAS.submit();" size="7"  name="datepicker2" <?php echo $ya;?> value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
										<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
								   </td>
								</tr>
							  
								<tr>
									<td height="25"><strong>Start Hour</strong></td>
									<td>
										<?php
										if($hour_ina==""){
											$hour_ina="00:00";
											
										}
										
										if($hour_outa==""){
											$hour_outa="00:00";
										}
										
										if($APPROVED2<>"" && $APPROVED<>""){
											$ya="readonly='readonly'";
										}else{
											$ya="id='hour_ina' onFocus='cekValue();'";
										}
										?>
									   <input readonly="readonly" onChange="frmTAS.submit(); cekValue();"  name="hour_ina" type="text"  <?php echo $ya;?> value="<?php echo $hour_ina; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" style="text-align:center" />
										&nbsp;&nbsp;&nbsp;
										<strong>
										 End Hour
										 </strong>
										&nbsp;&nbsp;&nbsp;
										<?php
											if($APPROVED2<>"" && $APPROVED<>""){
												$ya="readonly='readonly'";
											}else{
												$ya="id='hour_outa' onFocus='cekValue();'";
											}
										?>
										<input onChange="frmTAS.submit();" name="hour_outa" type="text"  <?php echo $ya;?> value="<?php echo $hour_outa; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)"  onChange="cekValue();" style="text-align:center" />
										&nbsp;&nbsp;&nbsp;
										"HH:MM"
										&nbsp;&nbsp;&nbsp;
									</td>
								</tr>
								<tr>
									<td width="123" height="27"><strong>Request By</strong></td>
									<td width="713">
										<?php
											if(strtolower(getMyCookies("keico_username"))=="everyone"){
												$empid=getMyCookies("keico_empid");
											}
										?>
										<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
										<?php
											if(strtolower(getMyCookies("keico_username"))<>"everyone"){
												if($APPROVED2<>"" && $APPROVED<>""){
													//--//
												}else{
										?>
												<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>-->
												<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
										<?php
												}
											}
										?>
									</td>
								</tr>
								<tr>
									<td height="27" scope="row"><strong>Name</strong></td>
									<?php
										$S_name="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
										$Q_name=sql_query($S_name);
										$D_name=sql_fetch_array($Q_name,1);
										$name=$D_name['firstname']." ".$D_name['midname']." ".$D_name['lastname'];
									?>
									<td><input type="text" name="name" value="<?php echo $name; ?>" readonly size="37" style="background:#FFF"/></td>
								</tr>
								<tr >
									<td height="25"><strong>Vehicle</strong></td>
									<td>
										<?php
										$S_name_veh="SELECT * FROM `tbequipment` WHERE `toolid`='$vehicle'";
										// echo $S_name_veh."<br/>";
										$Q_name_veh=sql_query($S_name_veh);
										$D_name_veh=sql_fetch_array($Q_name_veh,1);
										$toolname=$D_name_veh['toolname'];
										?>
										<input readonly="readonly" type="text" value="<?php echo $toolname;?>"/>
										<input style="display:none" name="vehicle" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="vehicle" style="background:#FFF" value="<?php echo $vehicle;?>" size="25" readonly/>
										<?php
										if($APPROVED2<>"" && $APPROVED<>""){
											//--//
										}else{
										?>
											<!--<input type="button" name="searchvehicle" id="searchvehicle" value="search" onClick="showFind_vehicle();"/>-->
											<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal2">...</button>
										<?php
										}
										?>
									</td>
								</tr>
								<tr>
									<td width="136" height="25"><strong>Driver</strong></td>
									<td>
										<input name="driver" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="driver" style="background:#FFF" value="<?php echo $driver;?>" size="25" readonly/>
										<?php
										if($APPROVED2<>"" && $APPROVED<>""){
											//--//
										}else{
										?>
											<!--<input type="button" name="searchdriver" id="driver" value="search" onClick="showFind_driver();"/>-->
											<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal3">...</button>
										<?php
										}
										?>
									</td>
								</tr>
							  
								<tr>
								   <td height="27" scope="row"><strong>Driver Name</strong></td>
									<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
										$firstname=$arremp[$empid]["firstname"];
										$midname=$arremp[$empid]["midname"];
										$lastname=$arremp[$empid]["lastname"];
										
										$name=$firstname ." ".$midname ." ".$lastname;
									}
									?>
									<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="drivername" value="<?php echo $drivername; ?>" readonly size="37" style="background:#FFF"/></td>
							  </tr>
							  
							  <tr>
								<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Keperluan</strong></td>
								<td>
									<?php
									if($APPROVED2<>"" && $APPROVED<>""){
										$ya="readonly='readonly'";
									}else{
										$ya="";
									}
									?>
									<textarea <?php echo $ya;?> name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
								</td>
							  </tr>
							  <tr>
								<td height="5"></td>
								<td></td>
							  </tr>
							</table>
						</td>
						<td style="vertical-align:text-top;">
							Vehicle in Use
				
							<table width="550" border="1" cellspacing="2" cellpadding="2" style="border:black 1px solid;">
								<thead>
									<tr>
										<th style="text-align:center">Vehicle</th>
										<th style="text-align:center">Driver</th>
										<th style="text-align:center">Start Time</th>
										<th style="text-align:center">End Time</th>
										<th style="text-align:center">Request By</th>
									</tr>
								</thead>
								<tbody>
									<?php
										// echo "909 =>".$datepicker."<br/>";
										// echo "910 =>".$datepicker2."<br/>";
										$n=0;
										$s="select * from tbtvehiclerequesta where `starthour` LIKE '%".$datepicker."%' OR `endhour` LIKE '%".$datepicker2."%' OR (`starthour`<='$datepicker' AND `endhour`>='$datepicker2')";
										// echo $s;				
										$q=@sql_query($s);
										while($d=@sql_fetch_array($q,MYSQLI_ASSOC)){
											$n++;
											$cs="select * from tbtvehiclerequesta where id='".$d['id']."'";										
											$qs=@sql_query($cs);
											$ds=@sql_fetch_array($qs,MYSQLI_ASSOC);
											$toolid=$ds['toolid'];
											
											// if ($toolid!=''){
												$toolid=$ds['toolid'];
												$S_cari_veh="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid'";
												$Q_cari_veh=@sql_query($S_cari_veh);
												$D_cari_veh=@sql_fetch_array($Q_cari_veh,1);
												$toolname=$D_cari_veh['toolname'];
												
												$S_cari_req="SELECT * FROM `tbempinfa` WHERE `empid`='".$d['empid']."'";
												$Q_cari_req=sql_query($S_cari_req);
												$D_cari_req=sql_fetch_array($Q_cari_req,1);
												$fullname=$D_cari_req['firstname']." ".$D_cari_req['midname']." ".$D_cari_req['lastname'];
												
												$S_cari_dri="SELECT * FROM `tbempinfa` WHERE `empid`='".$d['driverid']."'";
												$Q_cari_dri=sql_query($S_cari_dri);
												$D_cari_dri=sql_fetch_array($Q_cari_dri,1);
												$drivername=$D_cari_dri['firstname']." ".$D_cari_dri['midname']." ".$D_cari_dri['lastname'];
											?>
											<tr >
												<td style="text-align:center" width ="300">
													<?php echo $toolname;?>
												</td>	
												<td style="text-align:center" width ="300">
													<?php echo $drivername;?>
												</td>								
												<td style="text-align:center" width ="300">
													<?php
														echo date("d-F-Y H:i:s",strtotime($d['starthour'])); 
													?>
												</td>								
												<td style="text-align:center" width ="300">
													<?php
														echo date("d-F-Y H:i:s",strtotime($d['endhour'])); 
													?>
												</td>
												<td style="text-align:center" width ="280">
													<?php
														echo $fullname;
													?>
												</td>
											</tr>
										<?php
											// } 
										}
										?>				
								</tbody>	
							</table>
						</td>
					</tr>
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
							$query="SELECT `approved` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
							
							if($APPROVED2<>"" && $APPROVED<>""){		
								//--//
							} else {
							?>
								<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
							<?php 
							 }
							?>
							<!--<input type="submit" name="reload" value="Reload" class="button_other">-->
							<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbavehiclea.php'" class="button_delete">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
								<?php
								if($APPROVED2=="c" && $APPROVED=="c"){		
									echo "Approved Complete, Cannot Data Update";
								}else{
								?>
								&nbsp;&nbsp;&nbsp;* = Required
								<?php
								}
								?>
							</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>



			<!-- Modal -->
			<div class="modal fade" id="myModal" role="dialog">
				<div class="modal-dialog" style="width:800px">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Look UP Employee</h4>
						</div>

						<div class="modal-body">
							<table id="lookup" class="table table-bordered table-hover table-striped">
								<thead>
									<tr>
										<th>Empid</th>
										<th>NIK</th>
										<th>Fullname</th>									
										<th>Department</th>
										<th>Position</th>
										<th>Category</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=0;		
									$query=setQueryeqprequestby($keico_username);														
									$sql = sql_query ($query);
									while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
										<tr class="pilih" onClick="window.location='equipment.php?menu=tbavehiclea.php&action=selected&empid=<?php echo $key['empid'];?>'">
											<td><?php echo $key['empid']; ?></td>
											<td><?php echo $key['NIK']; ?></td>
											<td><?php echo strtoupper($key['fullname']); ?></td>										
											<td><?php 
												$dept=explode(",",$key['deptid']);
												echo $dept[1]; ?>
											</td>

											<td><?php 
												$post=explode(",",$key['positionid']);
												echo $post[1]; ?>
											</td>
											
											<td><?php 
												$empc=explode(",",$key['empcatid']);
												echo $empc[1]; ?>
											</td>			
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>  
						</div>


						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					  </div>
				</div>
			</div>
			<!--- end modal -->
		
		
		
			<!-- Modal -->
			
			<!--- end modal -->
			</div>
		</div>
</form>
</body>
</html>
