<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	error_reporting(0);
	getSystem();
	
	$valuemenu="tbequipreqmeetingroomlsta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Equipment Meeting Room";
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	setMyCookies("token_sesi_ovt", "true");
	
	$BROWS=1;
	$ACCESS=0;
	$edit='0';
	$app1='';
	$app2='';
	$sisnoletter='';
	$username=$keico_username;	
	//echo "34 ".$BROWS." - ".$keico_username." m ".$empid."<br/>";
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
	} else if(strtolower($keico_username) != "admin" or strtolower($keico_username) != "everyone" or strtolower($keico_username) != "guest" ){		
		$ACCESS=getAccessb();
		//echo "49 ".$ACCESS["useraccess"]."<br/>";
		if(strtolower($ACCESS["useraccess"]) == "admin"){
			//echo "51 <br/>";
			$username = $ACCESS["fullname"];
		} else {
			//echo "54 <br/>";
			$BROWS=0;
			$empid=getMyCookies("keico_empid");	
		}

	}
	//echo "59 ".$BROWS." - ".$username." m ".$empid."<br/>";
		
	$sisnoletter=$_GET['id_data'];
	// echo "sisnoletter =>".$sisnoletter."<br/>";
	if(strtolower($_GET["action"])=="change" || $_POST["save"]){				
		$empidc=$_POST['empidselect'];
		$sisnoletter=$_POST['sisnoletter'];
		// echo "64 =>".$empidc."<br/>";
		$ket=is_array($empidc) ? 'Array' : 'NonArray';
		if ($ket=="Array") {	
			$jumlahc=count($empidc);
					
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($empidc[$i])) {	
					$nid=$empidc[$i];
					// list($nid,$names)=explode(" ",$empidc[$i]);
					$empid.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$empid=substr($empid,0,strlen($empid)-1);
			}
		}else{
			// echo "ket";
			$empidc=explode(",",$empidc);
			$jumlahc=count($empidc);
			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($empidc[$i])) {
					// $nid=$empidc[$i];
					list($nid,$nme)=explode(" ",trim($empidc[$i]));
					$empid.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$empid=substr($empid,0,strlen($empid)-1);
			}
		}
		
		$datepicker=$_POST['datepicker'];				
		$hour_ina=$_POST['hour_ina'];
		$hour_outa=$_POST['hour_outa'];
		
		$dtnow=date("Y-m-d");
		$tmnow=date("H:i");
		if($dtnow==$datepicker){
			if($hour_ina<$tmnow && $hour_ina<>"00:00"){
				echo "<script>alert('time < current time');</script>";
				$hour_ina=$tmnow;
				
			}
			if($hour_outa<$tmnow  && $hour_outa<>"00:00"){
				echo "<script>alert('time < current time');</script>";
				$hour_outa=$tmnow;
			}
		}
		
		$descr=$_POST['descr'];
		$r_meeting=$_POST['r_meeting'];
		$edit=$_POST['crud'];
		$meeting_update_room=$_POST['meeting_update_room'];
	}else{			
		$query="select * from `tbequipreqmeetingroom` where `idx_data` = '".$sisnoletter."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$BROWS=0;
			$edit='1';
			$empid=$r['empid_req'];	
			$expemp=explode(",",$empid);
			$empidxx="";
			
			for ($jj=0;$jj<=count($expemp)-1;$jj++){					
				$cekemp="select * from tbempinfa where empid='".$expemp[$jj]."'";				
				$Qe=sql_query($cekemp);
				$De=sql_fetch_array($Qe,MYSQLI_ASSOC);							
				
				if(($jj<=count($expemp)-1) and $jj!=0)	{
					// echo "110 <br/>";
					$empidxx.=", ";	
				}
				$empidxx.=$De['empid']." ".$De['firstname']." ".$De['midname']." ".$De['lastname'];
			}
			$empid=$empidxx;
			$datepicker=$r['datet'];		
			$hour_ina=$r['starth'];
			$hour_outa=$r['endh'];
			$descr=$r['descr'];
			$r_meeting=$r['id_meetingroom'];
			$meeting_update_room=$r['id_meetingroom'];
		}
		
		if($_POST['datepicker']){			
			$datepicker=$_POST['datepicker'];			
		}
	}
	
	
	
	if($_POST["save"]){
		// echo "142 =>".$empid."<br/>";
		// exit;
		$sisnoletter=$_POST['sisnoletter'];
		if($hour_ina>=$hour_outa){
			echo "<script type='text/javascript'>alert('Hour Out < Hour IN');</script>";
		}else{
			if($r_meeting==""){
				echo "<script type='text/javascript'>alert('Meeting room is empty');</script>";
			}else{
				if((substr($hour_ina,2,1)<>":") || (substr($hour_outa,2,1)<>":")){
					echo "<script type='text/javascript'>alert('Format time failure');</script>";
				}else{
					save();
				}
			}
		}
	}
	

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $hour_ina;global $hour_outa;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $otoutside;
		global $sisnoletter; global $edit;global $cutbreake; global $cutoff; global $r_meeting;
		
		$cek=1;
			
		if ($edit=="" || $edit==0){
			//add
			$sqtr="INSERT INTO tbequipreqmeetingroom (id_meetingroom,datet,starth,endh,empid_req,descr,createby,createdate) values(";
			$sqtr.="'".$r_meeting."','".$datepicker."','".$hour_ina."','".$hour_outa."','".$empid."','".$descr."','".$keico_username."','".date('Y-m-d H:i:s')."')";
			$rd=sql_query($sqtr);
			$Tes='Save Process';
		}else{
			//edit
			$sqtr="update tbequipreqmeetingroom set id_meetingroom='".$r_meeting."',datet='".$datepicker."',starth='".$hour_ina."',endh='".$hour_outa."',empid_req='".$empid."',descr='".$descr."' where idx_data='".$sisnoletter."'";				
			
			$rd=sql_query($sqtr);
			$Tes='Update Process';
		}					
			
		echo "<script>alert(\"" . $Tes . "\"); window.location='".$_SERVER['PHP_SELF']."?menu=tbequipreqmeetingroom.php';</script>";			
		
	}	
	
	
	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	
	// echo "212 ->".$edit."<br/>";
	
?>
<html>
<head>
<title>Equipment -> Request Meeting Room</title>

<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link rel="stylesheet" href="common/style/responsive.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	

<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>

<script language="javascript">
	$(function() {
		// alert('tes');
		$(".select2").select2();
		$('#hour_in').timepicker();
		$('#hour_out').timepicker();
		$('#hour_ina').timepicker();
		$('#hour_outa').timepicker();	
		var a;
		$( "#datepicker" ).datepicker({ 
			<?php if ($sisnoletter==''){?>
				minDate: 0,
			<?php }?>
	   			   		
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$('#usethistime').click(function(){
			if($('#usethistime').prop("checked")){
				useThisTime(1);
			}else{
				useThisTime(0);
			}
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
		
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
	
	function cekDate(varID){		
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);	
		var hour3=document.getElementById("hour_ina").value;
		var hour4= document.getElementById("hour_outa").value;
		
		
		houra=1;
		// alert ('tes');
		
		if (hour3!="00:00" && hour4!="00:00"){
			hourb=1;
			if (hour4<hour3){
				alert("Hour Out < Hour IN");
				return false;
			}
		}
		
		if(!M){alert('Date not valid..'); return false;}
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
	
	function tanyasave(){
		var id=document.getElementById("empidselect[]").value.replace(" ","");
		// alert('tes');
		if(id!=""){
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
		if(minute3.length == 1) MM3="0"+parseInt(MM3);eee
	}aasasfdasdfdas
	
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

function useThisTime(a){
		if(a==1){
			$('#rowHour').show();
			
		}else{
			$('#rowHour').hide();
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
</script>

<style> 
#myScrollTable tbody {
clear: both;

height: 300px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}

#myScrollTable2 tbody {
clear: both;

height: 350px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}





</style>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
<p class="title_top_content">Request Meeting Room</p>
<div>
<form method="POST" action="<?php echo $uri; ?>?menu=tbequipreqmeetingroom.php&action=change" name="frmTAS" id="frmTAS">

<div style="border:1px solid #CCC; width:972px; overflow:auto">	
	<table border="0">
		<tr>
			<td>
				<table width="500" border="0" cellspacing="2" cellpadding="2">			
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Request Meeting Room Information</td>
					</tr>
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
					<input type="text" style="display:none;" id="sisnoletter" name="sisnoletter"  value="<?php echo $sisnoletter;?>">
					<input type="text" style="display:none;" id="crud" name="crud"  value="<?php echo $edit;?>">
					<tr>
						<td width="136" height="25"><strong>Date</strong></td>
						<td>	
							<?php if ($sisnoletter==''){?>
								<input readonly="readonly" type="text" onChange="frmTAS.submit();"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">    	
							<?php }else{ ?>
								<input readonly="readonly" type="text" onChange="frmTAS.submit();"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top" >    	
							<?php } ?>
						</td>
						<td></td>
						<td></td>
					</tr>
				
				
					<tr >
						<td height="25"><strong>Start Meeting</strong></td>
						<td>
							<?php
							if($hour_ina==""){
								$hour_ina="00:00";
								
							}
							
							if($hour_outa==""){
								$hour_outa="00:00";
							}
							// $hour_ina=substr($hour_ina,0,5);
							// $hour_outa=substr($hour_outa,0,5);
							?>
						<input  name="hour_ina" type="text"  id="hour_ina" value="<?php echo substr($hour_ina,0,5); ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="frmTAS.submit();"  style="text-align:center" />
							&nbsp;&nbsp;&nbsp;
							TO 
							&nbsp;&nbsp;&nbsp;
							<input name="hour_outa" type="text"  id="hour_outa" value="<?php echo substr($hour_outa,0,5); ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();"  onChange="frmTAS.submit();"  style="text-align:center" />
							&nbsp;&nbsp;&nbsp;
							"HH:MM"
						</td>
						<td></td>
						<td></td>
					</tr>
				
					<tr>
						<td width="136" height="25"><strong>Employee Request</strong></td>   
						<td>						
							<?php
								// echo "536 =>".$empid."<br/>";
								if(!isset($viewempstf)){
								$viewempstf="";
								}		
								if(!isset($viewempopr)){
									$viewempopr="";
								}
								if(!isset($viewemphl)){
									$viewemphl="";
								}
								if(isset($tfind)){	
								}else{
									$tfind="";
								}
								
								$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
								if($r){
									$viewempstf=$r['viewempstf'];
									$viewempopr=$r['viewempopr'];
									$viewemphl=$r['viewemphl'];
								}
						
							if ($BROWS==1) { //login selain everyone			
								$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);			
								$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
								$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
								$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
								$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");		
								$FROM="`tbempinfa`";			
								$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								
								
								if($deptid<>""){
									$dept="`deptid`='".$deptid."'";
								}
									
								$WHERE="((".$division.") AND (".$dept.")) ";
								$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
								$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
							
								$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								$sort="ASC";
								
								
								if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
									$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
								}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
									$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
								}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
									$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
								}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
									$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
								}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
									$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
								}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
									$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
								}
								
								// echo "712 ->".$WHERE."<BR/>";

								$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, 
								`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE." order by ".$order;
								
								// echo "600 =>".$query."<br/>";
								
								// exit;
								$mysql=sql_query($query);
								
								if($edit=="1"){
									// echo "15->".$empid;
									$empid_explode=explode(" ",$empid);
								$ff=$empid_explode[0];
								$fullname="RTRIM(CONCAT(RTRIM(CONCAT(`a`.`firstname`, ' ', `a`.`midname`)), ' ', `a`.`lastname`))";			
								
								$query="SELECT a.`empid`, ".$fullname." As `fullname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
										a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE  a.`empid` = '$ff'";
								// echo "635->".$query."<br/>";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
								?>
									<input name="empidselect"  type="text" value="<?php echo $empid; ?> <?php echo $r['fullname'];?>" size="50" readonly/>
									<!--<input name="empidselect" id="empidselect" type="text" value="<?php echo $empid; ?>" size="50" readonly/>-->
								<?php
								}else{
									
								
								?>
								<select name="empidselect[]" id="empidselect[]" class="form-control select2" multiple="multiple" data-placeholder="Select Employee" style="width: 80%;" required>
								<?php while($rT=sql_fetch_array($mysql, MYSQLI_ASSOC)){
									if($rT['empid']==$empid){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
									?>	
								<option <?php echo $ya;?> value="<?php echo $rT['empid'];?>"><?php echo $rT['empid']." ".$rT['fullname'];?></option>
							<?php } ?>
								</select> <?php
								}
							}else{ //login everyone
								// echo "6445 ->".$empid."<br/>";
								$empid_explode=explode(" ",$empid);
								$ff=$empid_explode[0];
								$fullname="RTRIM(CONCAT(RTRIM(CONCAT(`a`.`firstname`, ' ', `a`.`midname`)), ' ', `a`.`lastname`))";			
								
								$query="SELECT a.`empid`, ".$fullname." As `fullname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
										a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE  a.`empid` = '$ff'";
								// echo "635->".$query."<br/>";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
								?>	
								<input name="empidselect" id="empidselect" type="text" value="<?php echo $empid; ?>" size="50" readonly/>
								
							<?php
							}?>						
						</td>
						<td></td>
						<td></td>
					</tr>
					
					<tr>
						<td width="136" height="25"><strong>Meeting Room Available</strong></td>
						<td>
							<select name="r_meeting" id="r_meeting" class="form-control" style="width: 35%;">
								<option></option>
								<?php								
									$i=0;
									$q="select * from tbequipmeetingroom order by name_room";
									$cek=sql_query($q);
									
									while($r=sql_fetch_array($cek, MYSQLI_ASSOC)){
										$i++;
										$idx_rm_available[$i] = $r['idx_data'];
										$nm_rm_available[$i] = $r['name_room'];
										$descr_rm_available[$i] = $r['descr_room'];
									}				
									
									for ($j=1;$j<=count($idx_rm_available);$j++){					
										// $q="select * from tbequipreqmeetingroom where id_meetingroom='".$idx_rm_available[$j]."' and datet='".$datepicker."' and (('".$hour_ina."' between starth and endh) or ('".$hour_outa."' between starth and endh))";		
										if($empid==""){
											$q="select * from tbequipreqmeetingroom where `status_rm` IS NULL and id_meetingroom='".$idx_rm_available[$j]."' and datet='".$datepicker."' and ((('".$hour_ina."' >= starth) and  ('".$hour_ina."' < endh)) or (('".$hour_outa."' > starth) and ('".$hour_outa."' < endh))  or ((('".$hour_ina."' < starth ) and ('".$hour_ina."'< endh)) and (('".$hour_outa."' >= starth ) and ('".$hour_outa."'>= endh)))  or ((('".$hour_ina."' >= starth ) and ('".$hour_ina."'>= endh)) and (('".$hour_outa."' <= starth ) and ('".$hour_outa."'<= endh))))";		
											// $q="select * from tbequipreqmeetingroom where  id_meetingroom='".$idx_rm_available[$j]."' and datet='".$datepicker."' and ((('".$hour_ina."' >= starth) and  ('".$hour_ina."' < endh)) or (('".$hour_outa."' > starth) and ('".$hour_outa."' < endh))  or ((('".$hour_ina."' < starth ) and ('".$hour_ina."'< endh)) and (('".$hour_outa."' >= starth ) and ('".$hour_outa."'>= endh)))  or ((('".$hour_ina."' >= starth ) and ('".$hour_ina."'>= endh)) and (('".$hour_outa."' <= starth ) and ('".$hour_outa."'<= endh))))";		
										}else{
											$q="select * from tbequipreqmeetingroom where `status_rm` IS NULL and (`empid_req` not like '%$empid%') and id_meetingroom='".$idx_rm_available[$j]."' and datet='".$datepicker."' and ((('".$hour_ina."' >= starth) and  ('".$hour_ina."' < endh)) or (('".$hour_outa."' > starth) and ('".$hour_outa."' < endh))  or ((('".$hour_ina."' < starth ) and ('".$hour_ina."'< endh)) and (('".$hour_outa."' >= starth ) and ('".$hour_outa."'>= endh)))  or ((('".$hour_ina."' >= starth ) and ('".$hour_ina."'>= endh)) and (('".$hour_outa."' <= starth ) and ('".$hour_outa."'<= endh))))";	
											// $q="select * from tbequipreqmeetingroom where  (`empid_req` not like '%$empid%') and id_meetingroom='".$idx_rm_available[$j]."' and datet='".$datepicker."' and ((('".$hour_ina."' >= starth) and  ('".$hour_ina."' < endh)) or (('".$hour_outa."' > starth) and ('".$hour_outa."' < endh))  or ((('".$hour_ina."' < starth ) and ('".$hour_ina."'< endh)) and (('".$hour_outa."' >= starth ) and ('".$hour_outa."'>= endh)))  or ((('".$hour_ina."' >= starth ) and ('".$hour_ina."'>= endh)) and (('".$hour_outa."' <= starth ) and ('".$hour_outa."'<= endh))))";	
										}
											
										// echo $q;
										$cek=sql_query($q);
										$r=sql_fetch_array($cek, MYSQLI_ASSOC);
										$booking=0;
										
										if($r){
											$booking=1;
											
											if($idx_rm_available[$j]==$meeting_update_room){
												$booking=0;
											}
										}
										
										if (!$r || ($_GET['action']=="edit")){
											if($idx_rm_available[$j]==$meeting_update_room){
												$ya="selected='selected'";
											}else{
												$ya="";
											}
											
											if($booking<>1){
												echo "<option value=\"".$idx_rm_available[$j]."\" $ya> ".$nm_rm_available[$j]."</option>";
											}
										}
									}	
								?>
							</select>
							<input type="text" value="<?php echo $meeting_update_room;?>" name="meeting_update_room" style="display:none"/>
						</td>
						<td></td>
						<td></td>
					</tr>
					<tr>
						<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						<td>
						<textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
						<td></td>
						<td></td>
					</tr>						
				</table>

				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:500px; overflow:hidden">
				<table width="500" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td> 				
								<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
								
								<!--<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroomlsta.php'" class="button_delete">-->
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Required
								</span>
							</td>						
						</tr>			
				</table>								
			</td>
			<td style="vertical-align:text-top;">
				Meeting Room in Use
				
				<table width="350" border="0" cellspacing="2" cellpadding="2" style="border:black 1px solid;">
					<thead>
						<tr>
							<th>Room</th>
							<th>Date</th>
							<th>Start</th>
							<th>End</th>
							<th>Request By</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$n=0;
							$s="select * from tbequipreqmeetingroom where datet='".$datepicker."'";
							$q=@sql_query($s);
							while($d=@sql_fetch_array($q,MYSQLI_ASSOC)){
								$n++;
								$cs="select * from tbequipmeetingroom where idx_data='".$d['id_meetingroom']."'";										
								$qs=@sql_query($cs);
								$ds=@sql_fetch_array($qs,MYSQLI_ASSOC);
								$name_room=$ds['name_room'];
								
								if ($name_room!=''){
									$empex=explode(",",$d['empid_req']);
									$empidxx="";
									
									for ($jj=0;$jj<=count($empex)-1;$jj++){
										$cekemp="select * from tbempinfa where empid='".$empex[$jj]."'";
										$Qe=sql_query($cekemp);
										$De=sql_fetch_array($Qe,MYSQLI_ASSOC);							
										
										if (($jj<=count($empex)-1) and $jj!=0)	{
											$empidxx.=", ";	
										}
										$empidxx.=$De['firstname']." ".$De['midname']." ".$De['lastname'];
									}
								?>
								<tr >
									<td style="text-align:center" width ="100"><?php echo $name_room;?></td>								
						
									<td style="text-align:center" width ="100"><?php echo date('d-M-Y',strtotime($d['datet']));?></td>								
									<td style="text-align:center" width ="100"><?php echo $d['starth'];?></td>
									<td style="text-align:center" width ="100"><?php echo $d['endh'];?></td>
									<td style="text-align:center" width ="100"><?php echo $empidxx;?></td>
									<td style="text-align:center" width ="100">
										<?php 
											if($d['status_rm']==1){
												echo "Canceled";
											}else{
												echo "Booked";
											}
										?>
									</td>
								</tr>
							<?php
								}
							}
							?>			
							
									
					</tbody>	
				</table>
			</td>
		</tr>
	</table>
</div>

<?php printListEmp("frmTAS");?>
</form>
</div>
<?php
 if ($_GET["action"] == "changelist"){
	$hris_search=$_POST['hris_search'];
	$fstatus=$_POST['fostatus'];
	$datepicker3=$_POST['datepicker3'];
	$datepicker4=$_POST['datepicker4'];
 }
 
 if($_POST['Delete']){
	if ($fndmenu>0){
		if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	}else{
		$authorized=0;
	}
	
	$yes=0;$no=0;
	$txtContent=explode(",",$_POST["txtContent"]);
	// for($i=1;$i<=intval(@$_POST["num"]);$i++){
	for($i=1; $i <= count($txtContent);$i++){
		// $id=$_POST["id_data".$i];
		$id=$txtContent[$i];
		$mysql=sql_query("select * from `tbequipreqmeetingroom` where `idx_data`='$id'");
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$hasil=sql_query("delete from `tbequipreqmeetingroom` where `idx_data`='$id'");
				
		if ($hasil){ 
			$yes++;						
			Log_User("Delete", $hal, $id);	
			
			list($year, $month, $day)=explode("-", $r["startdate"]);
			// update_history_sum_daily($r["empid"], $year, $r["startdate"]);
		}else{
			$no++;
		}
	}
	$yes_list=$yes-1;
	$page=1;
	$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes_list records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
	echo $msg;
}

if($_POST['Cancel']){
	$yes=0;$no=0;
	$txtContent=explode(",",$_POST["txtContent"]);
	cancel();
}
?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbequipreqmeetingroom.php&action=changelist&page=1">
		
			<div class="quest">
				Date :
					
				<input readonly="readonly" type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" > &nbsp;
				- &nbsp;<input readonly="readonly" type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();">
					
				<br /><br />
			</div>
		
		<div class="box-body table-responsive no-padding">    
			<table width="1100" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="1100" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="50" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="50" height="30" align="center" style="<?php echo $border1;?> display:none;">
										<strong>Idx Data</strong>
									</th>
									<th width="100" align="left" style="<?php echo $border1;?>">
										<strong>Request</strong>
									</th>
									<th width="90" align="center" style="<?php echo $border1;?>">
										<strong>Meeting Room</strong>
									</th>
									<th width="30" align="center" style="<?php echo $border1;?>">
										<strong>Date</strong>
									</th>

									<th width="30" align="center" style="<?php echo $border1;?>">
										<strong>Hour</strong>
									</th>
									
									<th width="100" align="center" style="<?php echo $border1;?>">
										<strong>Description</strong>
									</th>
									
									<th width="100" align="center" style="<?php echo $border1;?>">
										<strong>Status</strong>
									</th>							
								</tr>
							</thead>
							<tbody>
								<?php
								// echo "451 ->".$_POST['datepicker']."<br/>";
								// echo "452 ->".$_POST['datepicker2']."<br/>";
								
								if($_POST['datepicker3'] || $_POST['datepicker4']){
									// echo "aa";
									$where= "and `datet` between '".$_POST['datepicker3']."' and '".$_POST['datepicker4']."'";
								}									
								$query="SELECT a.idx_data,a.id_meetingroom,a.datet,a.starth,a.endh,a.descr,a.empid_req,a.status_rm,
								b.idx_data as dataem,b.name_room,b.descr_room FROM tbequipreqmeetingroom a inner join tbequipmeetingroom b where 
								a.id_meetingroom=b.idx_data ".$where." order by a.datet desc";
								// echo "453 =>".$query."<br/>";
								$Q=sql_query($query);
								$i="";
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){							
									$i++;		
									$empex=explode(",",$D['empid_req']);
									$empidxx="";
									
									for ($jj=0;$jj<=count($empex)-1;$jj++){
										$cekemp="select * from tbempinfa where empid='".$empex[$jj]."'";
										$Qe=sql_query($cekemp);
										$De=sql_fetch_array($Qe,MYSQLI_ASSOC);							
										
										if (($jj<=count($empex)-1) and $jj!=0)	{
											$empidxx.=", ";	
										}
										$empidxx.=$De['firstname']." ".$De['midname']." ".$De['lastname'];
									}
									$cek=intval(array_search(trim($D['empid']),$ATT));
									
									if($D['status_rm']==1){
										$bgcolor="style='color:red'";
									}else{
										$bgcolor="style='color:blue'";
									}
									?>
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td style="<?php echo $padding.";".$border4;?>">									
											<a href="?menu=tbequipreqmeetingroom.php&action=edit&id_data=<?php echo $D['idx_data'];?> ">
												<img src="image/edit.gif" width="20">
											</a>
											<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
											<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['idx_data'];?>" style="display:none;"/>
											<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['idx_data'];?>"/>
										</td>
										<td  style="<?php echo $padding.';'.$border4;?> display:none;">
											<?php echo $D['id_data'];?>
											<input type="hidden" name="id_data<?php echo $i;?>" value="<?php echo $D['idx_data'];?>"/>
										</td>
										<td width="100" align="left" style="<?php echo $border4;?>">
											<?php echo $empidxx;?>
										</td>
										<td width="90" align="center" style="<?php echo $border4;?>">
											<?php echo $D['name_room'];?>
										</td>
										<td width="30" align="center" style="<?php echo $border1;?>">
											<?php echo date('d-M-Y',strtotime($D['datet']));?>
										</td>
										<td width="30" align="center" style="<?php echo $border1;?>">
											<?php echo date('H:i',strtotime($D['starth']))." To ".date('H:i',strtotime($D['endh']));?>
										</td>
										<td width="100" align="center" style="<?php echo $border1;?>">
											<?php echo $D['descr']; ?>
										</td>
										<td width="100" align="center" style="<?php echo $border1;?>">
											<?php 
											if($D['status_rm']==1){
												echo "Canceled";
											}else{
												echo "Booked";
											}
											?>
										</td>
									</tr>
								<?php
									// }
								}
								?>
							</tbody>
							<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
							<input type="hidden" name="num" value="<?php echo $i;?>"/>
							<input type="hidden" name="count" value="<?php echo $i;?>"/>
						</table>
					</td>
				</tr>
			</table>
		</div>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<!--<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroomlsta.php&&action=add'">-->	
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroom.php'" class="button_delete">
			</td>
			<td>
				<input type="submit" name="Cancel" id="Cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroom.php'" class="button_other">
			</td>
			<td>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
		</tr>
	</table>

<?php
    if($msgErr != ""){
?>
    <style>
        .close{
            position: absolute;
            top: 18px;
            left: 95%;
            border-radius: 50%;
            -moz-border-radius: 50%;
            -webkit-border-radius: 50%;
            -khtml-border-radius: 50%;
            border: 1px solid #e3e3e3;
            padding: 2px 7px 3px;
            font-size: 16px;
            font-family: arial;
            background: #e5e5e5;
            color: #fff;
        }

        .close:hover{
            background: #c3c3c3;
            color: #fff;
            cursor: pointer;
        }

        .boxErr{
            resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
        }

        .boxMark{
            display: block;
            opacity: 0.75;
            height: 100%;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background: #fff;
        }

        .boxDialog{
            display: block;
            height: 350px;
            width: 700px;
            position: absolute;
            top: 50px;
            left: 20%;
            background: #fff;
            border: 2px double #e3e3e3;
            box-shadow: 7px 7px 4px #888888;
            -moz-box-shadow: 7px 7px 4px #888888;
            -webkit-box-shadow: 7px 7px 4px #888888;
            -khtml-box-shadow: 7px 7px 4px #888888;
            border-radius: 10px;
            -moz-border-radius: 10px;
            -webkit-border-radius: 10px;
            -khtml-border-radius: 10px;
            padding: 5px 20px;
        }
    </style>
    <div class="boxMark"></div>
    <div class="boxDialog">
        <p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
        <div class="boxErr"><?php echo $msgErr; ?></div>
        <div class="close" style="">x</div>
    </div>
    <script>
        $(document).ready(function(e) {
            $(".close, .boxMark").click(function(){
                closeMeDialog();
            });
			
			
        });

        function closeMeDialog(){
            $(".boxMark").fadeOut("slow");
            $(".boxDialog").fadeOut("slow");
        }
    </script>
<?php } ?>
</form>

<div>

</div>







<script>
	
	<?php if(strtolower($usethistime) != "c") echo "useThisTime(0)";?>
</script>
</body>
</html>

<?php
function cancel(){
	global $txtContent;
	
	for($i=1; $i <= count($txtContent);$i++){
		$id=$txtContent[$i];
		$mysql=sql_query("select * from `tbequipreqmeetingroom` where `idx_data`='$id'");
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$hasil=sql_query("update `tbequipreqmeetingroom` SET `status_rm`='1' where `idx_data`='$id'");
				
		if ($hasil){ 
			$yes++;						
			Log_User("Delete", $hal, $id);	
			
			list($year, $month, $day)=explode("-", $r["startdate"]);
			// update_history_sum_daily($r["empid"], $year, $r["startdate"]);
		}else{
			$no++;
		}
	}
	
	$yes_list=$yes-1;
	$page=1;
	$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp; $yes_list Canceled success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Cancel $no records fail..";
	echo $msg;
	echo "<script>alert(\"" . $yes_list." Canceled Success..." . "\");window.location='".$_SERVER['PHP_SELF']."?menu=tbequipreqmeetingroom.php';</script>";	
}
?>
