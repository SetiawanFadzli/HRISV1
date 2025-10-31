<?php
	
	include "function_file/function_getsys.php";
	//include "function_file/function_leaveprocess.php";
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
		//if(strtolower($ACCESS["useraccess"]) == "admin"){ 
		if(strtolower($ACCESS["useraccess"]) == "admin" || strtolower($ACCESS["useraccess"]) == "sri" || strtolower($ACCESS["useraccess"]) == "siti" || strtolower($ACCESS["useraccess"]) == "dodi"){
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
	} else if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti" || strtolower($keico_username) == "dodi"){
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
		$noletterawal=$noletter;
		
		getLockAtt($datepicker);
		
		if($Lock==0){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				if($leaveid==""){
					echo "<script language='javascript'>alert('Leave Id Cannot Empty!');</script>";
				}else{
					if($input_edit<>""){
						save();
						echo "<script language='javascript'>window.location.href='?menu=tbalistleavepermita.php';</script>";
					}else{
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
							// echo "131 =>".$empid."<br/>";
							// exit;
								$datepicker=$_POST['datepicker'];
								// $empid=$_POST['empid'.$AA];
								$noletter=$noletterawal.$AA;
								getLockAtt($datepicker);
								
								if($Lock==0){
									save();
									$Sukses="1";
								}else{
									$date_lock=$datepicker;
								}
									
								list($a, $b, $c)=explode("-", $datepicker);
								$datepicker=date("Y-m-d", mktime(0, 0, 0, $b, $c + 1, $a));
								
							// }
						}
						
						if($date_lock<>""){
							echo "<script type='text/javascript'>alert(' Date ".$date_lock." Cannot Add, Attendance has been locked');</script>";
						}
						
						$filter_division=$_POST['filterdiv'];
						$filter_dept=$_POST['dptFilter'];
						$filter_cat=$_POST['filtercat'];
						
						if($Sukses=="1"){
							echo "<script language='javascript'>alert('Save process success');</script>";
						}
					}
				}
			}
		}else{
			echo "<script type='text/javascript'>alert('Attendance has been locked');</script>";
		}
	}else{
		//echo "masuk "."<br/>";
		$noletter=$_GET['id'];
		$query="SELECT * FROM `tbaleavea` WHERE `noletter`='$noletter'";
		// echo $query;
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$empid=$r['empid'];
			$datepicker=$r['datet'];
			$during=$r['during'];
			$workday=$r['workday'];
			$leaveid=$r['leaveid'];
			$letter=$r['letter'];
			$descr=$r['descr'];
			$app1=$r['approved'];
			$app2=$r['approved2'];
		}

		$leaveidxa=explode(",",$leaveid);
		$leaveidx=$leaveidxa[0];
		$leaveidx2=$leaveidxa[1];
		$query="SELECT * FROM `tbtleavea` WHERE `leaveid`='$leaveidx'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$groupleave=$r['grouped'];
			//echo "masuka ".$query." ".$groupleave."<br/>";
		}
	}
	
	$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
	 where A.`empid`='$empid'  And YEAR(A.datet)=".date("Y")." and B.reduceleave='1'  and (A.`approved`='c' and A.`approved2`='c')";
	
	$exc_sql = sql_query($sql);
	$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
	$leavethisyearbeused = $dtleave['TOTAL']; //summary cuti di tahun ini
	$sisacutitahunini=6-$leavethisyearbeused;

	$dtnew=date("Y");
	$str="SELECT SUM(`during`) AS TOTCB FROM `tbaleavea` WHERE `empid`='$empid' and year(datet)='$dtnew' and leaveid='CBM,Cuti Bersama'";
	//echo "550 ".$str."<br>";
	$sql=sql_query($str);
	$data=sql_fetch_array($sql,MYSQLI_ASSOC);
	$sisacutibersamatahunini=6-$data['TOTCB'];

	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	$leavecredit=0;
	$strsql="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Rquery=sql_query($strsql);	
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		$leavecredit=$data['leavecredits'];
		$workingarea=$data['placeofjob'];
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
		global $emailfrom; global $password; global $host; global $port;
	
		if(getMyCookies("nolettercookies") != ""){ 
			if ($fndmenu > 0){
				if($arrmenuupd[$fndmenu] == "c"){			
					$query="SELECT * FROM `tbaleavea` WHERE `noletter`='" . getMyCookies("nolettercookies") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);	
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized == 1){	
				/*if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}*/
				if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti" || strtolower($keico_username) == "dodi"){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";
				}
				
				$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `workday`='$workday', 
						  `leaveid`='$leaveid', `letter`='$letter', `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username', `empid`='$empid'{$UPD}"; 	
				
				$sqlquery.=" WHERE `noletter` ='$noletter'"; 
				
				$aktif=1;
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
				$query="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){		
					/*if($APPROVED == 1){
						$INS1=", `approved`, `acc`, `date_acc`";	
						$INS2=", '', '', ''";
						// reduce_leave(); di hidden pengurangan di list saat approve
					}*/
					if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti" || strtolower($keico_username) == "dodi"){
						$INS1=", `approved`, `acc`, `date_acc` , `approved2`, `acc2`, `date_acc2`";	
						$INS2=", 'c', '$keico_username', '$now', 'c', '$keico_username', '$now'";
					}
					
					$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `workday`, `leaveid`, `letter`, 
							  `descr`, `updateid`, `username`{$INS1}, `tgl_input`) VALUES ('$noletter', '$empid', '$datepicker', 
							  '$during', '$workday', '$leaveid', '$letter', '$descr', '$now', '$keico_username'{$INS2}, '$now')";
				}else{
					if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti" || strtolower($keico_username) == "dodi"){
						$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='$keico_username', `acc2`='$now', `date_acc2`='$now'";
					}
					
					$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `workday`='$workday', 
						  `leaveid`='$leaveid', `letter`='$letter', `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username', `empid`='$empid'{$UPD}"; 	
				
					$sqlquery.=" WHERE `empid` ='$empid' AND `datet`='$datepicker'"; 
				}
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		//echo "333 =>".$sqlquery."<br/>";
		
		$hasil=sql_query($sqlquery);   		
		
		
		//exit;
		
		/*if($leaveid=="SPD,Perjalanan Dinas"){//Setiap Code Leave yang perjalanan dinas akan di hyperlink ke form untuk mengisi peminjaman dana
			echo "<script type='text/javascript'>window.open('Https://webapps.mbss.co.id/xPress/','_blank'); win.focus();</script>";
		}*/
		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
					$cek=send_request_approval("leave",$empid);
					
					
					$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					$to=$r["email"];
					
					if($to==""){//antisipasi jika to email nya kosong maka ia coba cari menggunakan nama
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$SPV=$r['supervisor'];
						
						$S="SELECT * FROM `tbsecusernamea` WHERE `empid`=(SELECT `empid` FROM `tbempinfa` WHERE CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) LIKE '%$SPV%')";
						$Q=sql_query($S);
						$D=sql_fetch_array($Q, MYSQLI_ASSOC);
						$to=$D['ftemail'];
					}
					
					
					
					$subject="[KEICO HRMS] Leave - Please Follow Up This Email";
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
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					list($emposid,$emposname)=explode(",",$r['positionid']);
					list($emleaid,$emleaname)=explode(",",$leaveid);
					
					$messages ="[MBSS HRMS INFORMATION] <br/>";
					$messages .="Notice   : Employee Leave Request <br/><br/>";
					
					$messages .="Form Number   : ".$noletter." <br/>";
					$messages .="Emp id   : ".$r['empid']." <br/>";
					$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
					$messages .="Position : ".$emposname." <br/><br/>";
					
					$messages .="Leave Code : ".$emleaname." <br/>";
					$messages .="Leave Date     	: ".date('d-M-Y',strtotime($datepicker))." <br/>";
					$messages .="Length     	: ".$during." Days  <br/>";
					$messages .="Reason     	: ".$descr."  <br/>";
					$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
					$messages .="Please follow up this email with selected button approved or rejected in this link <a href='#'>HRIS</a> <br/><br/><br/>";
					$messages .="$companyname <br/>";
					$messages .="$address <br/>";
					$messages .="DISCLAIMER <br/>";
					$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
					$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
					$messages .="received this email in error please notify the system manager. \r\n ";  
					
					// send_email();
					// sendEmail2();
					
					$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q, MYSQLI_ASSOC);
					$to=$D['notif_email'];
					
					/*Ini untuk message yang notif */
					
					$messages ="[MBSS HRMS INFORMATION] <br/>";
					$messages .="Notice   : Employee Leave Request <br/><br/>";
					
					$messages .="Form Number   : ".$noletter." <br/>";
					$messages .="Emp id   : ".$r['empid']." <br/>";
					$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
					$messages .="Position : ".$emposname." <br/><br/>";
					
					$messages .="Leave Code : ".$emleaname." <br/>";
					$messages .="Leave Date     	: ".date('d-M-Y',strtotime($datepicker))." <br/>";
					$messages .="Length     	: ".$during." Days  <br/>";
					$messages .="Reason     	: ".$descr."  <br/>";
					$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
					$messages .="This is only employee leave notification, please contact direct manager for more info  <br/><br/><br/>";
					$messages .="$companyname <br/>";
					$messages .="$address <br/>";
					$messages .="DISCLAIMER <br/>";
					$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
					$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
					$messages .="received this email in error please notify the system manager. \r\n ";  
					
					/*------------------------------*/
					// sendEmail_notif();
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
				// echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistleavepermita.php';</script>";
				//echo "<script language='javascript'>alert('Save process success..');'</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
		
		
	}
	
	function reduce_leave(){
		global $leaveid; global $empid; global $during;
		
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$sisa_leavecredits=$D['leavecredits'];
		$leavecredits = $sisa_leavecredits - $during;
		
		if($reduce_leave==1){
			sql_query("UPDATE `tbempinfa` SET `leavecredits`='$leavecredits' WHERE `empid`='$empid'");
		}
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
		// $password="Keico12345678";
		
		// echo "327 =>".$to."<br/>";
		// exit;
		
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
	

	
	function sendEmail2(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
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

		$mail->Subject = 'HRIS Employee Leave Request';
		$mail->Body    = $messages;
		$mail->AltBody = 'HRIS Employee Leave Request';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		echo 'Message has been sent to :'.$to.'<br>';
	}
	
	
	function sendEmail_notif(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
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

		$mail->Subject = 'HRIS Employee Leave Information';
		$mail->Body    = $messages;
		$mail->AltBody = 'HRIS Employee Leave Information';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		echo 'Message has been sent to :'.$to.'<br>';
	}
	
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>	
<html>
<head>
    <title>Attendance -> Leave Permit</title>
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
				"searching": false,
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
			url:"app/attendance/loadDataLeave.php",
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
<p class="title_top_content">Leave Permit</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaleavepermita.php&action=change&id=<?php echo $_GET['id'];?>" name="frmTAS">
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
											<th align="center" style="<?php echo $border1;?>">
												<strong>Cuti <?php echo date("Y")-2; ?></strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Cuti <?php echo date("Y")-1; ?></strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Cuti <?php echo date("Y"); ?></strong>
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
    <td height="30" colspan="2" class="title_in_box1">Leave Information</td>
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
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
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
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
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
    <td height="25"><strong>Leave Code</strong></td>
    <td>
        <select name="select" id="leavecode" onchange="cek_jabodetabek();">
        	<option value=""></option>
            <?php
				// $sqlquery="SELECT * FROM `tbtleavea` WHERE `grouped`='$groupleave' order by leaveid";
				$sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
				$Rquery=sql_query($sqlquery);
             
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$leave=$data['leaveid'].",".$data['leavename'];
				  
				  $ya=strtolower($leaveid) == strtolower($leave)? " selected": "";
				  if($keico_username=="everyone" && strtolower($data['leavename'])=="cuti bersama"){
				  }else{
					echo "<option value='$leave'{$ya}>".$data['leavename']."</option>";
				  }
			  }
            ?>
        </select> &nbsp; max days : &nbsp; <span class="vmaxleave"></span>
		<input type="hidden" name="maxleave" id="maxleave" />
   </td>
  </tr>
   
	<?php
		if(strtolower($_POST['groupleave'])=="izin_khusus"){
	?>
		  <tr>
			<td height="25"><strong>Place</strong></td>
			<td>
				<select name="place" id="place" >
					<option value="1">In Site</option>
					<option value="2">Out Site</option>
				</select>
			</td>
		  </tr>
	<?php
		}
	?> 
  <tr>
    <td height="25"><strong>Length</strong></td>
    <td>
        <input name="during" type="text"  id="during" value="<?php echo $during; ?>" size="3" maxlength="3" style="text-align:right;" onKeyPress="return NumberOnly(event)"> 
      days
    </td>
  </tr>
<tr >
  <td height="25"><strong>Letter</strong></td>
  <td>
	<input name="letter" type="checkbox" id="letter" <?php if((strtolower($letter) == "c") || ($letter == "")) echo "checked";?>> 
		&nbsp;&nbsp;&nbsp;if checked on pay (dibayar = Yes)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		
		<font style="display:none" size="+2"> <strong>Leave Credits : <?php echo $leavecredit;?></strong></font>
		<input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" />
		
	</td>
</tr>
<tr>
  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
  <td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr, 30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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

	<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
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
			getMaxLeave();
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
