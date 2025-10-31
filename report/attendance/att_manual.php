<?php
	error_reporting(0);
	set_time_limit(0);

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_history.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");	
		
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	$datet = @$_GET['tgl'];
	$datet2=$datet;
	$empid=$_GET['id'];
	
	if($empid==''){
		$empid=$_POST['empid'];
	}
	if($datet==''){
		$datet=$_POST['datet'];
	}
	if($datet2==''){
		$datet2=$_POST['datet2'];
	}
	//echo "29 ".$datet." - ".$empid."<br/>";

	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	if($_POST["save"]){
		// echo "34 =>".$_POST['empid1']."<br/>";		
		$dataFor=$_POST['data-for'];				
		$dataSet=$_POST['data-set'];
						
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$time=$_POST['time'];		
		$time3=$_POST['time3'];		
		$status=$_POST['status'];
		
		$datet2=$_POST['datet2'];
		$time2=$_POST['time2'];		
		$status2=$_POST['status2'];
		$chkenforce=$_POST['chkenforce'];
		$approved=$_POST['approved'];
		$datet3=$_POST['datet3'];
		$valid=0;		
		
		if($dataSet == 1){
			for($i=1; $i <= $_POST["count"]; $i++){
				$chks[$i]=$_POST["chk_emp" . $i];
				// echo "54 ->".$chks[$i]." i =>".$i."<br/>";
				if($chks[$i] == "on"){
					$valid=1;
				}
			}
		}
		
		if(($dataSet == 1 && $valid == 1) || ($dataSet == 0)){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				
				save();
				
				echo "<script language='javascript'>alert('Save process success');</script>";
				
				include "proses_daily_att.php";
			}
		} else {
			echo "<script>alert('Please select employee first.');</script>";	
		}
		
	}	

	function save() {
		global $msg; global $empid; global $datet; global $username; global $time; global $arrmenuupd; 
		global $status; global $fndmenu; global $arrmenuwrt; global $approved; global $keico_username; 
		global $hal; global $datet2; global $field_lock_pay; global $uri; global $chks; global $time3;
		global $status2; global $datet3; global $updateid; global $dataSet; global $time2; global $now; 
		global $dataFor; 
		
		$status=0;
		$aktif=0;
		$msg="-";
		
		if($dataFor == 0){ //IN
			$dt2=$datet3;
			$dt=$datet;
			$tm=$time;
			$idx=$empid.str_replace('-','',$datet).str_replace(':','',$time);
			
			$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$dt' AND 
					LEFT(`time`, 5) = '$tm' AND `nodeid` = '0000000'";
					
			//echo "118 =>".$query."<br/>";//exit;
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if(empty($r)){
				
				$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
					  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
					  `date_acc3`, `idx_data`, `fproc`)  VALUES ";
		
				$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
						'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now', '$idx','1')";
			}	
			
			//echo "131 =>".$query."<br/>";//exit;			
			$hasil=sql_query($query);
			
			if ($hasil){ 
				$msg='';
				if(empty($msg)){
					if($aktif == 0)
						Log_User("Add", $hal, $empid);
					else
						Log_User("Update", $hal, $empid);
					
				}
			}
			
		} else if($dataFor == 1){ //out
			$dt2=$datet2;
			$dt=$datet;
			$tm=$time;
			$tm2=$time2;
			$idx=$empid.str_replace('-','',$dt2).str_replace(':','',$tm2);
			
			if($status == 30){
				$status=0;
			}
			
			$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$dt2' AND 
					LEFT(`time`, 5) = '$tm2' AND `nodeid` = '0000000'";
					
			//echo "158 =>".$query."<br/>";//exit;
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if(empty($r)){
				
				$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
					  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
					  `date_acc3`, `idx_data`, `fproc`)  VALUES ";
		
				$query=$sql . "('$empid', '$dt2', '$tm2', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
						'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now', '$idx','1')";
			}
			
			//echo "171 =>".$query."<br/>";//exit;		
			$hasil=sql_query($query);
			
			if ($hasil){ 
				$msg='';
				if(empty($msg)){
					if($aktif == 0)
						Log_User("Add", $hal, $empid);
					else
						Log_User("Update", $hal, $empid);
					
				}
			}
			
		} else if($dataFor == 2){
			$dt2=$datet3;
			$dt=$datet;
			$tm=$time;
			$time_after_save=$tm;
			$idx=$empid.str_replace('-','',$dt).str_replace(':','',$tm);
			
			//in
			$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$dt' AND 
					LEFT(`time`, 5) = '$tm' AND `nodeid` = '0000000'";
					
			//echo "195 =>".$query."<br/>";//exit;
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if(empty($r)){
				
				$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
					  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
					  `date_acc3`, `idx_data`, `fproc`)  VALUES ";
		
				$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
						'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now', '$idx','1')";
			}
			
			//echo "208 =>".$query."<br/>";//exit;
			$hasil=sql_query($query);
			
			if ($hasil){ 
				if(empty($msg)){
					if($aktif == 0)
						Log_User("Add", $hal, $empid);
					else
						Log_User("Update", $hal, $empid);
					
				} // empty($msg)
			} // $hasil = true
			
			$dt2=$datet2;
			$dt=$datet2;
			$tm=$time2;
			$status=$status2;
			$idx=$empid.str_replace('-','',$dt).str_replace(':','',$tm);

			if($status == 30){
				$status=0;
			}

			//out		
			$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$dt' AND 
					LEFT(`time`, 5) = '$tm' AND `nodeid` = '0000000'";
					
			//echo "234 =>".$query."<br/>";//exit;
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if(empty($r)){
				
				$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
					  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
					  `date_acc3`, `idx_data`, `fproc`)  VALUES ";
		
				$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
					'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now', '$idx','1')";
			}
			
			//echo "247 =>".$query."<br/>";//exit;
			$hasil=sql_query($query);			
			$time2_after_save=$tm;
			if ($hasil){ 
				if(empty($msg)){
					if($aktif == 0)
						Log_User("Add", $hal, $empid);
					else
						Log_User("Update", $hal, $empid);
					
					list($year, $month, $day)=explode("-", $datet);
					
				} // empty($msg)
			} // $hasil = true
		} 
						
	}	
	
	//echo "276 ".$empid."<br/>";
	// if(empty($time)) $time="00:00";
  	//if(empty($datet)) $datet=date("Y-m-d"); 
	// if(empty($time2)) $time2="00:00";
  	//if(empty($datet2)) $datet2=date("Y-m-d");
	
?>
<html>
<head>
<title>Attendance -> Manual Input</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript">
	var dataFor=$("select[name='data-for']").val();	
	var dataSet=$("select[name='data-set']").val();	
	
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
		var rtgl= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var rtime= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		
		var dataFor=$("select[name='data-for']").val();	
		var dataSet=$("select[name='data-set']").val();	
		var msg="";
		var err=0;
		
		if(dataSet == 0){
			var id=$("#empid").val().replace(" ","");
			if(id == "") msg+="  - Employee Id empty.\n";
		}
		
		if(dataFor == 0){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		} else if(dataFor == 1){
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		}  else if(dataFor == 2){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="Time out not valid.\n";
			}
			
			if(msg != ""){				
				alert('Error:\n' + msg);	
				err=1;
			}
		}
		
		if(err == 1) return false;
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

	buttonClicked=false;
	function myOpenWindow() {
		myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbamanualinputmuchtsa.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
	}

	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("time").value;
		var hour2= document.getElementById("time2").value;
		
		HH1=""; MM1=""; HH2=""; MM2="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		if(hour2.replace(" ","") == "") hour2="00:00";
		
		var search1=hour1.search(":");
		var search2=hour2.search(":");
		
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
		
		document.getElementById("time").value=HH1+":"+MM1;
		document.getElementById("time2").value=HH2+":"+MM2;
	}
	
	function changeView(){
		var dataFor=$("select[name='data-for']").val();	
		
		var datet='<?php echo $datet; ?>';	
		// alert(datet);
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		// alert(time);
		var data={"dataFor" : dataFor, "set" : 2, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#tblContainer tr.data-for").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
			}
		});
	
		createCookie("dataFor", dataFor);
		createCookie("dataSet", dataSet);
	}
	
	function changeData(){
		var dataSet=$("select[name='data-set']").val();	
		
		var datet='<?php echo $datet; ?>';	
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		
		var data={"dataSet" : dataSet, "set" : 1, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#list-multiple").html("");
		$("#tblContainer tr.data-set").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
				changeView();
			}
		});
		
		if(dataSet == 1){		
			var data={"dataSet" : dataSet, "set" : 3};
			
			$.ajax({
				url: "app/attendance/template-form-manual.php",
				data: data,
				type: "POST",
				success: function(data){
					$("#list-multiple").html(data);
				}
			});
		}
	
		createCookie("dataFor", dataFor);
		createCookie("dataSet", dataSet);
	}
	
	function createCookie(name, value) {
		var expires;
		var date = new Date();
		date.setTime(date.getTime() + (1 * 24 * 60 * 60 * 1000));
		expires = "; expires=" + date.toGMTString();
		document.cookie = encodeURIComponent(name) + "=" + encodeURIComponent(value) + expires + "; path=/";
	}
	
	changeData();
	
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
				url:"app/attendance/loadDataManualInput.php",
				data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
				success:function(data){
					// alert(data);
					$('#tbodymytable2').html(data);
				}
			});
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Manual Input</p>
<form method="POST" action="<?php echo $uri; ?>?menu=att_manual.php" name="frmTAS">
	<div id="container">
		<div style="border:1px solid #CCC; width:700px; overflow:auto">
			<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
			<table width="700" border="0" cellspacing="2" cellpadding="2" id="tblContainer">
				<tr>
					<td height="30" colspan="4" class="title_in_box1">Manual Input Information</td>
				</tr>
				<tr>
					<td height="5" colspan="4"></td>
				</tr>
				<tr class="data-filter">
					<td width="136" height="25"><strong>Empid</strong></td>
					<td width="200">
						<input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly="readonly"/>
					</td>
					<td width="136" height="25"><strong>Fullname</strong></td>
					<td width="310">
						<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
					</td>
				</tr>	  
				<tr class="data-filter">
					<td width="136" height="25"><strong>Data For</strong></td>
					<td width="310">
						<select name="data-for" onChange="changeView()" style="width: 155px;">
						<?php
							$dataFors=array("IN", "OUT", "IN & OUT");
							for($i=0; $i < count($dataFors); $i++){
								$ya=($i == $dataFor)? " selected": "";
								echo "<option value=\"{$i}\"{$ya}>{$dataFors[$i]}</option>";
							}
						?>	
						</select> 
					</td>
				</tr>     
				<tr class="data-for"><td></td></tr>
				<tr class="data-for"><td></td></tr>
				<tr class="data-for"><td></td></tr>
				<tr>
					<td height="5"></td><td></td><td></td><td></td>
				</tr>
			</table>
		</div>
		<div style="clear:both; height:10px;"></div>
		<div style="border:1px solid #CCC; width:700px; overflow:hidden;">
			<table width="700" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box2"></td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
				<tr>
					<td>
						<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
						<input type="button" name="delete" value="Delete" class="button_delete">
					</td>
				</tr>
	<tr>
	  <td height="5"></td>
	</tr>
  </table>
  </div>
  
  <div id="list-multiple"></div>
</div>


</form>
</body>
</html>
