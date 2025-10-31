<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	getSystem();
	
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Overtime Letter";
	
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
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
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
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
		
	
	
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empidc=$_POST['empidselect'];	
		// print_r($empidc);
		// exit;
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
			$empidc=$_POST['empidselect'];	
			list($nid,$names)=explode(" ",$empidc);
			$empid=$nid;
		}
		// echo "asdasd ".$empid;exit;
		$datepicker=$_POST['datepicker'];
		$typeot="S";//default
		//early
		$hour_ina=$_POST['hour_ina'];
		$hour_outa=$_POST['hour_outa'];
		
		$otoutside=($_POST['otoutside']=="on")?"c":"u";			
		
		//after
		$hour_in=$_POST['hour_in'];
		$hour_out=$_POST['hour_out'];
		
		$cutbreak=$_POST['cutbreak'];
		$cutbreake=$_POST['cutbreake'];
		$descr=$_POST['descr'];
		$sisnoletter=$_POST['sisnoletter'];
		$edit=$_POST['crud'];
		$cutoff=$_POST['cutoff'];
		$usethistime="c";
	
	}else{	
		
		$query="select * from `tbaovertimea` where `noletter` = '".$_GET['id']."'";
		// echo "73 =>".$query."<br/>";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$BROWS=0;
			$edit='1';
			$empid=$r['empid'];	
			$datepicker=$r['startdate'];
			$typeot=$r['typeot'];
			
			$hour_ina=$r['hour_in_early'];
			$hour_outa=$r['hour_out_early'];
			
			$hour_in=$r['hour_in'];
			$hour_out=$r['hour_out'];
			$cutbreak=$r['cutbreak'];
			$cutbreake=$r['cutbreake'];
			$otoutside=$r['otoutside'];
			// echo "h1 ".$hour_ina." out ".$hour_outa." cut ".$cutbreak;
			$descr=$r['descr'];
			$usethistime=$r['usethistime'];	
			$usercreated=$r['username'];
			$status_overtime=$r['approved'];
			$sisnoletter=$r['noletter'];
			$app1=$r['approved'];
			$app2=$r['approved2'];
			$cutoff=$r['idx_data_cut'];
			
			$S_EMP="select * from `tbempinfa` WHERE `empid`='$empid'";
			$Q_EMP=sql_query($S_EMP);
			$D_EMP=sql_fetch_array($Q_EMP,1);
			// $deptid=$D_EMP['deptid'];
			list($did,$deptid)=explode(",",$D_EMP['deptid']);
		}
		
		if($_POST['datepicker']){
			
			$datepicker=$_POST['datepicker'];
			
		}
		
		if($_GET['action']=="change"){
			$deptid=$_POST['deptid'];
		}
		
		// echo "masuk sini";
		// echo "104 =>".
	}
	
	
	
	if($_POST["save"]){
		getLockAtt($datepicker);
		
		if($Lock==0){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				save();
			}
		}else{
			echo "<script type='text/javascript'>alert('Attendance has been locked');</script>";
		}
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $hour_ina;global $hour_outa;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $otoutside;
		global $sisnoletter; global $edit;global $cutbreake; global $cutoff;
		
		$keico_username=getMyCookies('keico_username');	
		
		$S_cutoff="SELECT * FROM `tbpayprocessaperiode` WHERE `idx_data`='$cutoff'";
		$Q_cutoff=sql_query($S_cutoff);
		$D_cutoff=sql_fetch_array($Q_cutoff,1);
		$cutstart=$D_cutoff['datefr'];
		$cutend=$D_cutoff['datetl'];
		// exit;
					
		if($sisnoletter != ""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$aktif=1;
				$cek=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$aktif=0;
				$cek=1;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
	  	if($cek == 1){
			if($edit == "0"){					
				$expempid=explode(",",$empid);
				$sukses="";
				$gagal="";
				for ($ci=0;$ci<=count($expempid);$ci++){
					$empids=$expempid[$ci];
					
					if (isset($empids)){
						$noletter=date("Ymd", strtotime($datepicker)).$ci.$empids.rand(0,1000);
						
						$S_ovt="SELECT * FROM `tbaovertimea` WHERE `empid`='$empids' AND `startdate`='$datepicker'";
						
						$Q_ovt=sql_query($S_ovt);
						$D_ovt=sql_fetch_array($Q_ovt,1);
						
						if($D_ovt){
							$gagal.=$empids.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].'- Data Sudah Pernah Ada\n ';
							// echo "<script language='javascript'>alert('Data sudah pernah ada..');</script>";
						}else{
							//simpan deh
							$query="INSERT INTO `tbaovertimea` (`noletter`, `empid`, `startdate`, `typeot`, `hour_in`, `hour_out`, `descr`, 
								`usethistime`, `updated`, `username`, `tgl_input`{$INS1}, `cutbreak`,`hour_in_early`,`hour_out_early`,`otoutside`, `approved`, `date_acc`, `acc`, `approved2`, `date_acc2`, `acc2`,`cutbreake`, `idx_data_cut`, `cutstart`, `cutend`) VALUES ('$noletter', '$empids', '$datepicker', 
								'$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username', '$now'{$INS2}, '$cutbreak','$hour_ina', '$hour_outa','$otoutside', 'c', '$now', 'Administrator', 'c', '$now', 'Administrator','$cutbreake', '$cutoff', '$cutstart', '$cutend')";	
							// echo $query;exit;
							$hasil=sql_query($query);
							
							// flag_manual("Overtime",$empids,$datepicker,"Insert",$keico_username);
							$S_INFA="SELECT * FROM `tbempinfa` WHERE `empid`='$empids'";
							$Q_INFA=sql_query($S_INFA);
							$D_INFA=sql_fetch_array($Q_INFA,1);
							if ($hasil){
								
								$sukses.=$empids.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
								
								$hal="Insert Request Overtime Permit";
								Log_User("Add", $hal, $empids." | ".$datepicker);

							}else{
								$gagal.=$empids.' '.$D_INFA['firstname'].' '.$D_INFA['midname'].' \n ';
								
							}
						}
					}
				}

				$Tes='Save Process:\n Success: \n '.$sukses.'\n\n Fail: \n '.$gagal;
				echo "<script>alert(\"" . $Tes . "\"); </script>";
				// echo "masuk";
				// exit;
				// echo "283 =>".$sukses."<br/>";
				// exit;
				// $sukses="/nhow/nshskala";ss
				// echo '<script language="javascript">alert($sukses);</script>';
				
			} else {
				/*if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}*/
				
				
					$query="UPDATE `tbaovertimea` SET `empid`='$empid', `startdate`='$datepicker', `typeot`='$typeot', 
							`hour_in`='$hour_in', `hour_out`='$hour_out', `descr`='$descr', `usethistime`='$usethistime', 
							`updated`='$now', `username`='$keico_username',`hour_in_early`='$hour_ina',`hour_out_early`='$hour_outa',`otoutside`='$otoutside', `tgl_input`='$now',`cutbreake`='$cutbreake', `cutbreak`='$cutbreak'{$UPD}, `idx_data_cut`='$cutoff', `cutstart`='$cutstart', `cutend`='$cutend' 
							WHERE `empid`='$empid' and `startdate`='$datepicker'";
					// echo $query;exit;
					$hasil=sql_query($query);
					
					if ($hasil){ 									
						
						$hal="Update Request Overtime Permit";
						Log_User("Update", $hal, $empid." | ".$datepicker);
						Get_Data_Before_SendEmail($empid,$datepicker,$hour_in,$hour_out,$hour_ina,$hour_outa,$otoutside,$descr);
					}else{
						if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
					}
				
				
			}
			
		}else{
			$msg="Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..";
			echo "
			<script language='javascript'>
			alert('Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..');
			</script>";
		}
	}	
	
	function Get_Data_Before_SendEmail($uid,$datel,$hour_in,$hour_out,$hour_ina,$hour_outa,$outside,$descr){
		$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$uid')";
		// echo "240 ".$query."<br>";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$to=$r["email"];
		$subject="[KEICO HRMS] Overtime Notif - Please Follow Up This Email";
		
		//get smtp email
		$query="SELECT * FROM `tbnotihosta`";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$emailfrom = $r['emailfrom'];
		$host = $r['host'];
		$port = $r['port'];
		$password=decrypt($r['password']);
		$fromhost = $r['name'];
		
		
		$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$companyname=strtoupper($r["companyname"]);
		$address=str_replace(",", "\r\n", $r["address1"]);
	
		$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $uid . "'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
		
		$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
		$messages .="Notice   : Employee Overtime notification <br/>";
		$messages .="Emp id   : ".$r['empid']." <br/>";
		$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
		
		$messages .="Date     	: ".date('d-M-Y',strtotime($datel))." <br/>";
		if ($hour_ina<>"00:00" && $hour_outa<>"00:00"){
			$messages .="Early OT Hour     	: ".$hour_ina." to ".$hour_outa."<br/>";
		}
		if ($hour_in<>"00:00" && $hour_out<>"00:00"){
			$messages .="After OT Hour     	: ".$hour_in." to ".$hour_out."<br/>";
		}
		if ($outside=='c'){
			$messages .="Overtime outside working hours <br/>";
		}
		$messages .="Descr     	: ".$descr." <br/><br/>";
		$messages .="This Overtime request Submit Date on ".date('Y-m-d H:i:s')." <br/>";
		$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
		$messages .="$companyname <br/>";
		$messages .="$address <br/>";
		$messages .="DISCLAIMER <br/>";
		$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
		$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
		$messages .="received this email in error please notify the system manager. <br/> ";  
		
		// echo "cek ".$host.",".$port.",".$fromhost.",".$password.",".$emailfrom."<br>";
		// sendEmail2($host,$port,$fromhost,$password,$emailfrom,"toto@hastings.co.id",$messages);
		
		save_inbox($uid,$datel,$hour_in."-".$hour_out,$now,$keico_username,'overtime',0,0,$now,$keico_username,"waiting to approve",$noletter);
		list($year, $month, $day)=explode("-", $datepicker);
		update_history_sum_daily($empid, $year, $datepicker);	
					
		echo "<script language='javascript'>
				alert('Save process success..'); 
				window.location='".$uri."?menu=tbalistovertimea.php';
			  </script>";
		
	}
	function send_email() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
        $from = $emailfrom;
        $body = $messages;
	
        //$host = "ssl://smtp.gmail.com";
        //$port = "465";
        $username = $emailfrom;  //<> give errors
        $password = $password;

        $headers = array ('From' => $from,
          'To' => $to,
          'Subject' => $subject);
        $smtp = Mail::factory('smtp',
          array ('host' => $host,
            'port' => $port,
            'auth' => true,
            'username' => $username,
            'password' => $password));
		
        $mail = $smtp->send($to, $headers, $body);

        if (PEAR::isError($mail)) {
			echo "<script>alert('Email not sending!');</script>";
        } else {
			//echo "<script>alert('Message successfully sent!');</script>";
        }
	}
	
	function sendEmail2($host,$port,$fromhost,$password,$emailfrom,$to,$messages){
		global $keico_username; 
		global $fullname;
		
		
		// $fromhost='emipersero.hrms';
		// echo "masuk ".$host.",".$port.",".$fromhost.",".$password.",".$emailfrom.",".$to.",".$messages."<br>";
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
		$mail->SMTPDebug = 2;
		$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
		$mail->Port = $port;                              // Set the SMTP port
		$mail->SMTPAuth = true;                         // Enable SMTP authentication
		$mail->Username = $fromhost;                   // SMTP username
		$mail->Password = $password;                   // SMTP password
		$mail->SMTPSecure = 'tls';                      // Enable encryption, 'ssl' also accepted
		$mail->From = $fromhost;
		$mail->FromName = $emailfrom;
		$mail->AddAddress($to, '');  // Add a recipient
		$mail->IsHTML(true);                             // Set email format to HTML

		$mail->Subject = 'KeicoHRMS Overtime';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Overtime';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  
		
		/*if(!$mail->Send()) {
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}*/
		
		echo 'Message has been sent to :'.$to.'<br>';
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
	
	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	
	/*function flag_manual($method,$data,$date,$descr,$username){
		sql_query("INSERT INTO `tbnotimanuala` (`method`, `data`, `descr`, `flag`, `date`, `updated`, `username`) 
		VALUES ('$method', '$data', '$descr', '1', '$date', '".date("Y-m-d H:i:s")."', '$username')");
	}*/
	
?>
<html>
<head>
<title>Attendance -> Overtime Letter</title>

<?php echo $grabber; ?>
<link rel="stylesheet" href="plugins/select2/select2.min.css">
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
		
		
	});
	
	function cekDate(varID){		
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		var houra=0;
		var hourb=0;
		var hour1=document.getElementById("hour_in").value;
		var hour2= document.getElementById("hour_out").value;
		
		var hour3=document.getElementById("hour_ina").value;
		var hour4= document.getElementById("hour_outa").value;
		
		if (hour1!="00:00" && hour2!="00:00"){
			houra=1;
			
			// if (hour2<hour1){
				// alert("Hour Out < Hour IN "+ hour2+"<"+hour1);
				// return false;
			// }
		}
		
		if (hour3!="00:00" && hour4!="00:00"){
			hourb=1;
			if (hour4<hour3){
				alert("Hour Out < Hour IN");
				return false;
			}
		}
		
		
		if (houra==0 && hourb==0){
			alert("Please insert Hour_in and Hour_out"); 
			return false;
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

function useThisTime(a){
		if(a==1){
			$('#rowHour').show();
			
		}else{
			$('#rowHour').hide();
		}	
	}
</script>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
<p class="title_top_content">Overtime Letter</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaovertimea.php&action=change" name="frmTAS" id="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Overtime Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>  
  <input type="hidden" id="sisnoletter" name="sisnoletter"  value="<?php echo $sisnoletter;?>">
  <input type="hidden" id="crud" name="crud"  value="<?php echo $edit;?>">
  <tr>
	<td width="136" height="25"><strong>Department</strong></td>
	<td>
		<?php
		// print_r($ArrDept)."<br/>";
		if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){
		?>
			<input type="text" name="deptid" value="<?php echo $deptid;?>"/>
		<?php
		}else{
		?>
		<select name="deptid" id="deptid" onChange="frmTAS.submit();" class="select">
			<?php 
				
				echo "<option value=\"\"></option>";
				$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' ORDER BY deptname";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$deptName=$data['deptname'];
					$dept=$data['deptid'].','.$data['deptname'];
					$fnd=@array_search($deptName, $ArrDept);
					$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
					if($fnd<>""){
						echo "<option value=\"$dept\" $ya> $deptName</option>";
					}
				} 
			?>
		</select>
		<?php
		}
		?>
	</td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
	<?php
	$query="SELECT `approved` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){	
?>
		  <input type="text" onChange="frmTAS.submit();"  name="datepicker"  value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
<?php		
		} else {
	?>
   <input type="text" onChange="frmTAS.submit();"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    <!--<input type="text" onChange="frmTAS.submit();"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">-->
	<?php
		}
	?>
    </td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <!--<td width="700" >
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
    </td>-->
	<td>
	
		<?php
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
			
			// echo "680-->".$viewempstf."<br/>";
			// echo "681-->".$viewempopr."<br/>";
			// echo "682-->".$viewemphl."<br/>";
		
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
			
			// exit;
			$mysql=sql_query($query);
			?>
			<select name="empidselect[]" id="empidselect[]" class="form-control select2" multiple="multiple" data-placeholder="Select Employee" style="width: 80%;" required>
			<?php while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
			?>	
			  <option value=<?php echo $r['empid'];?>><?php echo $r['NIK']." ".$r['fullname'];?></option>
		  <?php } ?>
			</select> <?php
		}else{ //login everyone	
			$fullname="RTRIM(CONCAT(RTRIM(CONCAT(`a`.`firstname`, ' ', `a`.`midname`)), ' ', `a`.`lastname`))";			
			
			$query="SELECT a.`empid`, ".$fullname." As `fullname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE  a.`empid` = '$empid'";
	
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			?>	
			<input name="empidselect" id="empidselect" type="text" value="<?php echo $r['empid']." ".$r['fullname']; ?>" size="50" readonly/>
			
		  <?php
		}?>
	
	</td>
  </tr>
  <!--<tr>
    <td height="25"><strong>Full Name</strong></td>
    <td>
    <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>-->
  
  <!--<tr>
    <td height="25"><strong>Type</strong></td>
    <td>
    <select name="typeot" id="typeot">
    <option <?php if($typeot == 'S') print 'selected '; ?> value="S"> Single</option>
    </select>
    </td>
  </tr>-->
  
  
   <tr >
    <td height="25"><strong>Early Overtime From</strong></td>
    <td>
		<?php
		if($hour_ina==""){
			$hour_ina="00:00";
			
		}
		
		if($hour_outa==""){
			$hour_outa="00:00";
		}
		?>
	   <input  name="hour_ina" type="text"  id="hour_ina" value="<?php echo $hour_ina; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
		&nbsp;&nbsp;&nbsp;
		TO 
		&nbsp;&nbsp;&nbsp;
		<input name="hour_outa" type="text"  id="hour_outa" value="<?php echo $hour_outa; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
		&nbsp;&nbsp;&nbsp;
		"HH:MM"
		
		&nbsp;&nbsp;&nbsp;
		<label>
		  <input type="checkbox" name="otoutside" id="otoutside"  <?php echo ($otoutside=='c' ? 'checked' : '');?>>	
		  Overtime outside working hours 
		</label>
    </td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Cut Break Early</strong></td>
    <td>
		
		<select name="cutbreake" id="cutbreake" class="form-control" style="width: 15%;">
			<?php
				$codebreak=array(1 => "0", "30","60","90","120");
				$namebreak=array(1 => "No", "30 Minute","60 Minute","90 Minute","120 Minute");
				for($i=1; $i <= count($codebreak); $i++){
					$ya=(strtolower($cutbreake)==strtolower($codebreak[$i]))?"selected":"";
					
					$arrStatus_name=$arrStatus_e[1];
					echo "<option value=\"".$codebreak[$i]."\" $ya> ".$namebreak[$i]."</option>";
				}
			?>
		</select>
    </td>
  </tr>
  <tr >
    <td height="25"><strong>After Overtime From</strong></td>
    <td>
	<?php
		if($hour_in==""){
			$hour_in="00:00";
		}
	?>
	<input  name="hour_in" type="text"  id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
    
    &nbsp;&nbsp;&nbsp;
    TO 
    &nbsp;&nbsp;&nbsp;
	 <input name="hour_out" type="text"  id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
   
    &nbsp;&nbsp;&nbsp;
    "HH:MM"	
    </td>
	
  </tr>
 
  
  <tr>
    <td width="136" height="25"><strong>Cut Break After</strong></td>
    <td>
		
		<select name="cutbreak" id="cutbreak" class="form-control" style="width: 15%;">
			<?php
				$codebreak=array(1 => "0", "30","60","90","120");
				$namebreak=array(1 => "No", "30 Minute","60 Minute","90 Minute","120 Minute");				
				for($i=1; $i <= count($codebreak); $i++){
					$ya=(strtolower($cutbreak)==strtolower($codebreak[$i]))?"selected":"";
					
					$arrStatus_name=$arrStatus_e[1];
					echo "<option value=\"".$codebreak[$i]."\" $ya> ".$namebreak[$i]."</option>";
				}
			?>
		</select>
    </td>
  </tr>
  
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
    <td>
    <textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
    </td>
  </tr>
  
  <tr>
					<td height="27" scope="row"><strong>Cut OFF For Payroll</strong></td>
					<td><?php /*echo $cutoff;*/
					list($a, $b, $c)=explode("-", $datepicker);
						$dateExp1=date("Y-m-d", mktime(0, 0, 0, $b-1, $c , $a));
						if(($c==30 || $c==31) &&($b==1)){
							$c=28;
							$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));
						}else {
							$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));
						}
						// echo "904 =>".$dateExp1."<br/>";
						// echo "904 =>".$dateExp2."<br/>";
						$date_p1=substr($dateExp1,0,7);
						$date_p2=substr($datepicker,0,7);
						$date_p3=substr($dateExp2,0,7);
						$y_periode=substr($datepicker,0,4);
						$y_periode2=substr($datepicker,0,4)-1;
					$qq="SELECT * from `tbpayprocessaperiode` where `process`='4'  and (`year_periode`='$y_periode' or `year_periode`='$y_periode2') AND ((LEFT(`datefr`,7)='$date_p1') or (LEFT(`datefr`,7)='$date_p2') or (LEFT(`datefr`,7)='$date_p3')) AND ((LEFT(`datetl`,7)='$date_p1') or (LEFT(`datetl`,7)='$date_p2') or (LEFT(`datetl`,7)='$date_p3')) order by datefr "; 
					//echo $datepicker." b+ ".$date_p3." tgl ".$c." ".$qq."<br>";
					?><select class="textbox" name="cutoff">
					<option></option>
					  <?php
						list($a, $b, $c)=explode("-", $datepicker);
						$dateExp1=date("Y-m-d", mktime(0, 0, 0, $b-1, $c , $a));
						if(($c==30 || $c==31) &&($b==1)){
							$c=28;
							$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));
						}else {
							$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b+1, $c , $a));
						}
						$date_p1=substr($dateExp1,0,7);
						$date_p2=substr($datepicker,0,7);
						$date_p3=substr($dateExp2,0,7);
						$y_periode=substr($datepicker,0,4);
						$y_periode2=substr($datepicker,0,4)-1;
						
						$qq="SELECT * from `tbpayprocessaperiode` where `process`='4'  AND ((LEFT(`datefr`,7)='$date_p1') or (LEFT(`datefr`,7)='$date_p2') or (LEFT(`datefr`,7)='$date_p3')) AND ((LEFT(`datetl`,7)='$date_p1') or (LEFT(`datetl`,7)='$date_p2') or (LEFT(`datetl`,7)='$date_p3')) order by datefr "; 
						//echo $qq."<br>";
						$RCek=sql_query($qq);
						
						while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
							$cat=explode(",",$datac['category']);
							$idx=$datac['idx_data'];
							$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']))." (".$datac['divisionid'].")==>".$cat[1]."";
							$ya=($cutoff==$idx)?"selected":"";
							echo "<option value=\"$idx\" $ya> ".$cc."</option>";
						}
				  ?>
					</select class="textbox"> 
					<span style="color:#F00000;font-weight:bold">
							&nbsp;&nbsp;&nbsp;if it is empty then the data will be processed cutt off based on what is running
					</span>					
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
		$query="SELECT `approved` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		/*if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){		
		} else {*/
	?>
			<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		// }
	?>
    <!--<input type="submit" name="reload" value="Reload" class="button_other">-->
    <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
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
	
	<?php if(strtolower($usethistime) != "c") echo "useThisTime(0)";?>
</script>
</body>
</html>
