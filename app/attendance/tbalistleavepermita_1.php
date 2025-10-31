<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	//include "function_file/function_setsearch.php";
	//require "function_file/function_paging.php";
	//require "function_file/function_crypt.php";
	//require "function_file/function_CekAccess.php";

	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	require_once 'PHPWord.php';
	
	getSystem();
	
	//echo decrypt("0drTytXT2pee"); 
	// echo encrypt("Keico12345678");
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================

	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Leave Permit";
	
	$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$q=sql_query($s);
	$d=sql_fetch_array($q, MYSQLI_ASSOC);
	$acesemp=$d['grpcompaccessa'];
	$acesmen=$d['grpmenuaccessa'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
	$keico_empid=getMyCookies("keico_empid");
	$fstatus=$_GET['ntf'];

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";//
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbaleavepermita.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaleavepermita.php");
		
	}else if ($_GET["action"] == "publish"){
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$id=$_POST["noletter".$i];
			$id2=$_POST["empid".$i];

			if($_POST["chk".$i] == "on"){
				$S="SELECT * FROM `tbaleavea` WHERE `noletter`='$id' AND `empid`='$id2'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q, MYSQLI_ASSOC);
				list($typeLeaveid,$typeLeaveName)=explode(",",$D['leaveid']);
				$jumlahCuti=$D['during'];
				$empid_cuti=$D['empid'];
				
				$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid_cuti'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q, MYSQLI_ASSOC);
				$Lcredit_old=$D['leavecredits'];
				$MaxCredit=$D['maxcredits'];
			
				//Cek Jenis Cuti
				$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$typeLeaveid'";
				// ECHO $S;
				// exit;
				$Q=sql_query($S);
				$D=sql_fetch_array($Q, MYSQLI_ASSOC);
				
				if($D['reduceleave']==1){
					$Lcredit_new=$Lcredit_old + $jumlahCuti;
					if($Lcredit_new >= $MaxCredit){
						$Lcredit_new=$MaxCredit;
					}
					sql_query("UPDATE `tbempinfa` SET `leavecredits`='$Lcredit_new' WHERE `empid`='$empid_cuti'");
				}
				
				$query = "UPDATE `tbaleavea` SET `approved`='', `acc`='',
								`date_acc`='' WHERE `noletter`='$id' AND `empid`='$id2'";
			
				$hasil=sql_query($query);
				$leaveid=$D['leaveid'];
				$empid=$id2;
				
			}
		}
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){	
					//cek data sebelumnya
					$approv=0;
					$query="SELECT * FROM `tbaleavea` WHERE `noletter`='$id'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					if($r['approved']==""){
						
					
						//baru dihapus						
						$mysql=sql_query("select * from `tbaleavea` where `noletter`='$id'");
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);		
						$hasil=sql_query("delete from `tbaleavea` where `noletter`='$id'");
						
						if ($hasil){
							//Proses pengembalian cuti
							
							$yes++;						
							Log_User("Delete", $hal, $id);	
							
							list($year, $month, $day)=explode("-", $r["datet"]);
						}else{
							$no++;
						}
						echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
					}else{
						echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
					}
				}
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
		
	} else if($_POST["import"]){	
		import();
		
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
		
	}else if($_GET["action"] == "approved" || $_GET["action"] == "rejected"){
		// Updated by Rahim Pulungan (2015-10-06)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action=$_GET["action"];
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];

		$S="SELECT * FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa`='$acesmen' AND  `modulename` =  'attendance' AND submenu =  'leave permit'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		
		$ACCESS_APPROVAL=$D['approval'];
		$ACCESS_DELETE=$D['delete'];
		
		if($keico_username != "admin"){
			$authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
				$authorized = 1;

				$username=$keico_username;
			}else{
				$userid=getMyCookies("keico_empid");
				$query="SELECT `firstname`, `midname`, `lastname` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r) $authorized = 1;

				$username=$userid;

				if($authorized == 0){
					$username=$keico_username;

					if ($fndmenu>0){
						if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				}
			}
		} else {
			$authorized = 1;

			$username=$keico_username;
		}

        $fullname=getMyCookies("keico_name");
		
		if ($authorized == 1){
			$yes=0;
			$no=0;

            if($action == "approved"){
                $app="c";
                $napp="u";
            } else {
                $app="u";
                $napp="c";
            }
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];

                if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id' AND `empid`='$id2'";
					$mysql = sql_query($query);
					$num = sql_num_rows($mysql);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

                    $date=$r["datet"];
					$datepicker=$r["datet"];
					$during=$r['during'];
					$descr=$r['descr'];
					$success=false;
					// echo "id2 =>".$id2."<br/>";
					// echo "username =>".$username."<br/>";
					// exit;
                    
					if($id2 != $username){
						$query = "UPDATE `tbaleavea` SET `approved`='$app', `acc`='" . $fullname . "',
								`date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

						$success=true;
                    } else if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaleavea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.";
                        }
                    // } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($ACCESS_APPROVAL)=="c"))){
                    } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin"))){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                           $query = "UPDATE `tbaleavea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW(), `approved`='$app', `acc`='".$fullname."', `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";		

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.";
                        }
                    } else {
                        $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                  fail. You don't have access to $action2 this data.";
                    }

                    sql_query("UPDATE `tbnotiinboxa` set `status`='accept', `username`='$username', `update`=NOW() where `empid`='$id2' and `tglpengajuan`='$date'");
					
					$empid=$id2;
					$leaveid= $r['leaveid']; 
					$during = $r['during'];
					// $descr = $r['descr'];
					
					// exit;
                    $hasil=sql_query($query);
					
					reduce_leave();
					
					if ($hasil && $success) {
                        $yes++;
						$empid=$r["empid"];
						
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$to=$r["email"];
						
						if($to==""){//antisipasi jika to email nya kosong maka ia coba cari menggunakan nama
							$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
							$to=$r["email"];
						}
						$subject="[KEICO HRMS] Leave ";
		
						// $query="SELECT * FROM `tbnotihosta` WHERE `name`='keicohris2000'";
						$query="SELECT * FROM `tbnotihosta`";
						// echo $query."<br/>";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$emailfrom = $r['emailfrom'];
						$host = $r['host'];
						$port = $r['port'];
						$password=decrypt($r['password']);
						$fromhost = $r['name'];
						
						// echo "314=>".$emailfrom."<br/>";
						// echo "host =>".$host."<br/>";
						// echo "posrt =>".$port."<br/>";
						// echo "password =>".$password."<br/>";
						// echo "from host =>".$fromhost."<br/>";
						// exit;
		
						$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$companyname=strtoupper($r["companyname"]);
						$address=str_replace(",", "\r\n", $r["address1"]);
		
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						list($emposid,$emposname)=explode(",",$r['positionid']);
						list($emleaid,$emleaname)=explode(",",$leaveid);
						
						$messages ="[MBSS HRMS INFORMATION] <br/>";
						$messages .="Notice   : Employee Leave Request <br/><br/>";
						
						$messages .="Form Number   : ".$id." <br/>";
						$messages .="Emp id   : ".$empid." <br/>";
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
						
						sendEmail2();
						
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
						sendEmail_notif();
						

                        if ($action == "approved") {
                            $query = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id' AND `empid`='$id2'";
                            $mysql = sql_query($query);
                            $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
							$DESCR_DINAS=$r['descr'];
							$DATE_DINAS=$r['datet'];

                            if ($r["approved"] == "c" && $r["approved2"] == "c") {
                                $status = decrementleave($r["leaveid"], $r["during"], $r["empid"]);

                                if ($status == 0) {
                                    if ($action == "approved") {
                                        $query = "UPDATE `tbaleavea` SET `approved`='', `notapproved`='', `acc`='',
                                                WHERE `noletter`='$id' AND `empid`='$id2'";
                                    } else {
                                        $query = "UPDATE `tbaleavea` SET `approved2`='', `acc2`='' WHERE `noletter`='$id'
                                                  AND `empid`='$id2'";
                                    }

                                    sql_query($query);
								}
                            }
							
							
							if(strtolower($leaveid)=="spd,perjalanan dinas"){
								$sql="select * from tbtdraftskdinas";
								$mys=sql_query($sql);
								$data=sql_fetch_array($mys, MYSQLI_ASSOC);
								$filename=$data['file'];
								$templateword="draftsk/ContohSuratTugas.docx";
								$idx++;
								$PHPWord = new PHPWord(); // membuat objek PHPWord
								// echo "415 =>".$templateword."<br/>";
								$template = $PHPWord->loadTemplate($templateword); // membuka template
								$S_DINAS="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
								$Q_DINAS=sql_query($S_DINAS);
								$D_DINAS=sql_fetch_array($Q_DINAS, MYSQLI_ASSOC);
								
								
								$NAME_DINAS=$D_DINAS['firstname']." ".$D_DINAS['midname']." ".$D_DINAS['lastname'];
								list($POSITIONID,$POSITIONNAME)=explode(",",$D_DINAS['positionid']);
								
								$S_DINAS_SPV="SELECT * FROM `tbempinfa` WHERE `empid`='".$D_DINAS['supervisor']."'";
								$Q_DINAS_SPV=sql_query($S_DINAS_SPV);
								$D_DINAS_SPV=sql_fetch_array($Q_DINAS_SPV, MYSQLI_ASSOC);
								$FULLNAME_DINAS_SPV=$D_DINAS_SPV['firstname']." ".$D_DINAS_SPV['midname']." ".$D_DINAS_SPV['lastname'];
								list($POSITION_SPVID,$POSITION_SPVNAME)=explode(",",$D_DINAS_SPV['positionid']);
								
								$template->setValue('yearheader', date("Y"));		
								$template->setValue('nourut', "031");		
								$template->setValue('name', $NAME_DINAS);		
								$template->setValue('positionid', $POSITIONNAME);		
								$template->setValue('task', $DESCR_DINAS);		
								$template->setValue('to_name', $FULLNAME_DINAS_SPV);		
								$template->setValue('to_position', $POSITION_SPVNAME);		
								$template->setValue('startdate', $DATE_DINAS);		
										
								
								// $file_hasil =$empid.".docx";
								$file_hasil =$empid.".pdf";
								$template->save($file_hasil);
								
								
								header('Content-type: application/msword');
								header('Content-Disposition: attachment; filename="'.$file_hasil.'"');
								readfile($file_hasil);
								
							}
							/*
							
							
							
							 // echo $templateword."<br>";exit;
							*/
							
                        }

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
				}
				
				$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
			}
		} else {
            $msgErr = "You don't have access to $aaction data..";
        }
	}else{		
		$tfind=getMyCookies("tfindtas");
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
		$password="Keico12345678";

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
		   // exit;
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
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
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
		// echo "masuk sini";
		// exit;
			sql_query("UPDATE `tbempinfa` SET `leavecredits`='$leavecredits' WHERE `empid`='$empid'");
		}
		
	}
	
	function decrementleave($leaveid, $during, $empid){
		$bolleave=0;
		$status=1;
		
		list($id, $name)=explode(",", $leaveid);
				
		$strsql="SELECT * FROM `tbtleavea` WHERE `leaveid`='$id'";
		$Rquery=sql_query($strsql);
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		if (intval($data['reduceleave']) == 1){
			$strsql="select `leavecredits` from `tbempinfa` where `empid`='$empid'";
			$Rquery=sql_query($strsql);
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
				$credits=floatval($data["leavecredits"]) - floatval($during);
				
				if($credits >= 0){
					$strsql="UPDATE `tbempinfa` SET `leavecredits`='$credits' WHERE `empid`='$empid'";
					sql_query($strsql);  
				} else {
					$status=0;	
				}
			}
		}
		
		return $status;
	}
	
	function import(){
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;
		
		//echo "import2"."-".$path." ".$type."<br/>";exit;
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			//echo " masuk2 ".$keico_username;exit;
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			//echo "row: ".$highestRow."<br/>";	
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}

				$query="";
				$hal="Import Data Leave";		
				
				for ($j=0;$j<=7;$j++){
					switch ($j) {
						//0 noletter, 2 nama, 4 date end, 
						case 1://nik pake nik
							$empid=trim($value[$j]); 
							break;
						case 3:	//tanggal
							$datet=$value[$j];
							$datet=formatDate($datet);
							//echo " jam1: ".$value[$j];
							//$thn=str_replace("-","",substr($datet,-4));
							//$bln=str_replace("-","",substr($datet, 4, 2));
							//$bln=printf("%00s",$bln);
							//echo " bln: ".$bln."<br/>";		
							//$tgl=str_replace("-","",substr($datet,0,2));
							//$datet=$thn."-".$bln."-".$tgl;
							//echo " tgl: ".$tgl;
							//echo " bln: ".$bln;
							//echo " thn: ".$thn;
							//echo " jam2: ".$datet;
							//$datet=formatDate($datet);	
							//echo " tgl: ".$datet."<br/>";		
							break;									
						case 5://keterangan
							$descr=str_replace("'"," ",trim($value[$j])); 
							break;
						case 6://durasi
							$during=trim($value[$j]); 
							//echo " dur: ".$during;exit;
							$during=($during=="")?"0":$during;
							break;
						case 7://kode
							$leaveid=trim($value[$j]); 
							break;
						default: 
							break;									
					}
				}//end for
				
				$adalv=0;
				$s="SELECT * FROM `tbtleavea` Where leavename='$leaveid'";
				$q=sql_query($s);
				$sq=@sql_fetch_array($q, MYSQLI_ASSOC);
				if ($sq) {
					$leaveid=$sq['leaveid'].",".$sq['leavename'];
					$adalv=1;
				}
				//echo "import3"."-".$leaveid."<br/>";
				
				if(!empty($value[1]) && $adalv==1){
					
					$noletter=str_replace("-","",$datet);					
					$noletter=$noletter.$empid;
					
					$query="SELECT * FROM `tbaleavea` WHERE empid='$empid' and datet='$datet'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql, MYSQLI_ASSOC);
					
					if(!$r){						
						$query="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `approved`, `acc`,`date_acc`, `approved2`, `acc2`,`date_acc2`,  ";
						$query.="`leaveid`, `letter`, `descr`, `updateid`, `username`, `tgl_input`, `notapproved`) VALUES ('$noletter', ";
						$query.="'$empid', '$datet', '$during', 'c', '$keico_username', '$now', 'c', '$keico_username', '$now', '$leaveid', ";
						$query.="'c', '$descr', '$now', '$keico_username', '$now','u')";	
						
						//echo $query."<br/>";//exit;
						$hasil = @sql_query($query);
					}else{
						$query="UPDATE `tbaleavea` SET `datet`='$datet', `during`='$during',`leaveid`='$leaveid', `letter`='c', `descr`='$descr', ";
						$query.="`updateid`='$now', `username`='$keico_username', `approved`='c', `acc`='$keico_username', `date_acc`='$now'";
						$query.=" WHERE empid='$empid' and datet='$datet' ";
						
						//echo $query."<br/>";//exit;
						$hasil = @sql_query($query); 
					}
					if ($hasil){
						$yes++;
					}else{
						$no++;
						//echo "salah ".$query."<br/>";//exit;
					}					
					
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbalistleavepermita.php'>Click Me</a> if you want go to page ''Import leave '' again.. <br/>";
				echo $msgErr."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Leave Permit List</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Leave Permit List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistleavepermita.php&action=change&page=1" enctype="multipart/form-data">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
    
        <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
</div>
<br />






	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Letter Number</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Employee id</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Leave</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>Descr</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Days</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Submit Date</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Date Acc</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Download</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						
						
						$APPROVE=0;
	
  	if(strtolower(getMyCookies("keico_username")) != "everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	}
	// Pendifinisian variable pencarian	
	$FROM="`tbaleavea` INNER JOIN `tbempinfa` ON `tbaleavea`.`empid` = `tbempinfa`.`empid`";	
	
	$WHERE="(`tbaleavea`.`noletter` like '%$tfind%' or `tbaleavea`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
	$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
	$WHERE.="`tbaleavea`.`datet` like '%$tfind%' or `tbaleavea`.`during` like '%$tfind%')";

    if (strtolower($fstatus) == "approval"){
        $WHERE.=" AND (`tbaleavea`.`approved`='c') ";
    }else if (strtolower($fstatus) == "pending"){
		$WHERE.=" AND (`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` IS NULL)";
    }else if (strtolower($fstatus) == "rejected"){
        $WHERE.=" AND (`tbaleavea`.`approved`='u')";
    }
	
	// echo "acesmen =>".$acesmen."<br/>";
	
	if (strtolower(getMyCookies("keico_username")) != "everyone"){
		if(strtolower($acesmen)=="admin"){
			if(!empty($WHERE))$WHERE.=" AND ";
			$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";	
			
			$APPROVE=1;
		}else{
			$userid=getMyCookies("keico_empid");

			$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $APPROVE = 1;

			$WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
		}
	} else {
		
		// echo "masuk sini";
        $userid=getMyCookies("keico_empid");

        $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql, MYSQLI_ASSOC);
        if($r) $APPROVE = 1;

        $WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
    }
	
	if($order=="id") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`empid`";
	if($order=="name") $ORDER="`tbaleavea`.`datet` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaleavea`.`datet`";
	if($order=="during") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`during`";
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbaleavea`.`empid` ASC, `tbaleavea`.`datet` DESC";
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbaleavea`.`datet`, `tbaleavea`.`leaveid`, `tbaleavea`.`descr`, `tbaleavea`.`during`, 
	CASE WHEN `tbaleavea`.`approved` = 'c' THEN 'Accept' WHEN `tbaleavea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, `tbaleavea`.`tgl_input`, `tbaleavea`.`acc`, CASE WHEN `tbaleavea`.`date_acc` = '0000-00-00' THEN '-' ELSE `tbaleavea`.`date_acc` END AS `date_acc` FROM ".$FROM." WHERE ".$WHERE;
	$mysql=sql_query($query);				
						while($D=sql_fetch_array($mysql, MYSQLI_ASSOC)){							
							$i++;
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<a href="?menu=tbtralistrequesta.php&action=edit&id=<?php echo $D['norequest'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['norequest'];?>
									<input type="hidden" name="trainingid<?php echo $i;?>" value="<?php echo $D['norequest'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo $D['fullname'];?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									
										<?php
											echo date("d M Y",strtotime($D['datet']));
										?>
									
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['leaveid'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
										echo $D['hour'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										echo number_format($D['cost'],2,",",".");
										// echo ;
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php 
										$S2="SELECT * FROM `tbtratypea` WHERE `idx_data`='".$D['typetra']."'";
										$Q2=sql_query($S2);
										$D2=sql_fetch_array($Q2, MYSQLI_ASSOC);
										echo $D2['typetraining'];
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										$count_attendee=explode(",",$D['attendee']);
										echo count($count_attendee)." person";
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved']=="c"){
											$S_apv="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['approvedby']."'";
											$Q_apv=sql_query($S_apv);
											$D_apv=sql_fetch_array($Q_apv, MYSQLI_ASSOC);
											echo "Approved By ".$D_apv['firstname']." ".$D_apv['midname']." ".$D_apv['lastname'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved2']=="c"){
											echo "Verification By".$D['acc2'];
										}
									?>
								</td>
								<td width="172" align="center" style="<?php echo $border2;?>">
									<?php
									// if(($D['approved2']=="c") || ($D['approved']=="c")){
									?>
										<a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistrequesta_excel.php&id=<?php echo $D['norequest'];?> " target="_blank">
											<strong>Download</strong>
										</a>
									<?php
									// }
									?>
								</td>
							</tr>
					<?php
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<input type="submit" name="Add" id="Add" value="Add" onClick="window.location='<?php echo $uri; ?>?menu=tbtrarequesta.php'" class="button_Add">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_delete">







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
    <!--<div class="boxMark"></div>
    <div class="boxDialog">
        <p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
        <div class="boxErr"><?php echo $msgErr; ?></div>
        <div class="close" style="">x</div>
    </div>-->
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

		<?php 
			$ACCESS=getAccess();
			if(strtolower($ACCESS["useraccess"]) == "admin"){ ?>
		
			<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Leave From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
					</td>
					</tr>
			</table>
			
		<?php } ?>

</form>
</body>
</html>
