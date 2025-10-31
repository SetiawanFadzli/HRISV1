<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_CekAccess.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	ini_set('memory_limit', '-1');
	
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbequipreqvehiclelsta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Equipment Vehicle List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$msgErr="";
	
	$fstatus=$_GET['ntf'];
	
	if($fstatus<>""){
		$datepicker=date("y")."-01-01";
	}
	
	if ($fstatus==''){
		$fstatus= "Pending";
	}
	
	setMyCookies("hour_ina_vehicle_".$keico_username,"");
	setMyCookies("hour_outa_vehicle_".$keico_username,"");
	setMyCookies("date_vehicle_".$keico_username,"");
	setMyCookies("date_vehicle2_".$keico_username,"");
	setMyCookies("date_vehicle2_".$keico_username,"");
	setMyCookies("vehicle_vehicle_".$keico_username,"");
	setMyCookies("driver_vehicle_".$keico_username,"");
	setMyCookies("id_vehicle_".$keico_username,"");
	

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
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if($_POST["Pending"]){
		 $action="approve";
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];		

        if(($keico_username != "admin") || (getMyCookies("keico_username")<>"everyone")){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){//for admin user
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
			$txtContent=explode(",",$_POST["txtContent"]);
			
            $app="c";
			$napp="u";
			$st="accept";
            
			$type_app=$_POST['type_app'];

			for($i=1; $i < count($txtContent);$i++){
                $id=$txtContent[$i];
                
				// echo "120 =>".$id2."<br/>";
                // if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbtvehiclerequesta` WHERE `id` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
				
					getLockAtt($date);
					
					IF($Lock==0){
						// if($keico_username == "everyone" && $id2 != $username){
						if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
							$query = "UPDATE `tbtvehiclerequesta` SET `approved`='', `acc`='',
										`date_acc`=NOW(), `approved2`='', `acc2`='',
											`date_acc2`=NOW() WHERE `id`='$id' ";
								$success=true;
						}else{
							if($type_app==1){ 
								$query = "UPDATE `tbaovertimea` SET `approved`='', `acc`='',
										`date_acc`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}else{
								$query = "UPDATE `tbaovertimea` SET `approved2`='', `acc2`='',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}
						}
						// echo $query;
						// exit;
						$hasil=sql_query($query);
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$date." Cannot Delete, Attendance has been locked');</script>";
					}
                    if ($hasil && $success) {
                        $yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif ";
		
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
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: ".$action."<br/>";
						$messages .=$action." By     :  ".$fullname."<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						// sendEmail2();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                // }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
	}
	
	if($_POST["Approve"]){
		
		// echo "masuk";
		// exit;
        // Updated by Rahim Pulungan (2015-10-06)
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action="approve";
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];		

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){//for admin user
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
			$txtContent=explode(",",$_POST["txtContent"]);
            $app="c";
			$napp="u";
			$st="accept";
            
			$type_app=$_POST['type_app'];

			for($i=1; $i < count($txtContent);$i++){
               $id=$txtContent[$i];
              
				// echo "120 =>".$id2."<br/>";
                // if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbtvehiclerequesta` WHERE `id` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
					// echo "205 =>".$id2 ."!=". $username ."<br/>";
					
					if($Lock==0){
						// if($keico_username == "everyone" && $id2 != $username){
						if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
							$query = "UPDATE `tbtvehiclerequesta` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW(), `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `id`='$id' ";
								$success=true;
						}else{
							if($type_app==1){ 
								$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}else{
								$query = "UPDATE `tbaovertimea` SET `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}
						}
                       
					   /* } else if($keico_username == "admin"){
							if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
								$query = "UPDATE `tbaovertimea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
										`date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

								$success=true;
							} else {
								$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
										  fail. You already $action2 this data.<br />";
							}
						} else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
							if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
								$query = "UPDATE `tbaovertimea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
										`date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

								$success=true;
							} else {
								$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
										  fail. You already $action2 this data.<br />";
							}
						} else {
							$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
									  fail. You don't have access to $action2 this data.<br />";
						}

						sql_query("UPDATE `tbnotiinboxa` set `status`='$st', `username`='$username', `update`=NOW() where `empid`='$id2' and `tglpengajuan`='$date'");
						*/
					
						// echo $query;
						// exit;
						
						$hasil=sql_query($query);
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$date." Cannot Delete, Attendance has been locked');</script>";
					}
					
                    if ($hasil && $success) {
                        $yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif ";
		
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
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: ".$action."<br/>";
						$messages .=$action." By     :  ".$fullname."<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						// sendEmail2();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                // }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
	}

	if($_POST["Reject"]){
		// echo "masuk";
		// exit;
        // Updated by Rahim Pulungan (2015-10-06)
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action="reject";
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];		

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){//for admin user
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

            $app="u";
			$napp="c";
			$st="accept";
            
			$type_app=$_POST['type_app'];
			$txtContent=explode(",",$_POST["txtContent"]);
			
            for($i=1; $i < count($txtContent);$i++){
				$id=$txtContent[$i];
				// echo "120 =>".$id2."<br/>";
                // if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbtvehiclerequesta` WHERE `id` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
					// echo "205 =>".$id2 ."!=". $username ."<br/>";
					
					
					if($Lock==0){
					// if($keico_username == "everyone" && $id2 != $username){
						if($keico_username=="admin"){
							$query = "UPDATE `tbtvehiclerequesta` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW(), `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `id`='$id' ";
							$success=true;
						}else{
							if($type_app==1){ 
								$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}else{
								$query = "UPDATE `tbaovertimea` SET `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}
						}
						$hasil=sql_query($query);
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$date." Cannot Delete, Attendance has been locked');</script>";
					}
					
                    if ($hasil && $success) {
                        $yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif ";
		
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
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: ".$action."<br/>";
						$messages .=$action." By     :  ".$fullname."<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						// sendEmail2();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                // }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
	}
	
	if($_POST['Delete']){
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				$id=$txtContent[$i];
				
					
					$mysql=sql_query("select * from `tbtvehiclerequesta` where `id`='$id'");
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					if($r['approved']=="" && $r['approved2']==""){
						$hasil=sql_query("delete from `tbtvehiclerequesta` where `id`='$id'");
						
						sql_query("DELETE FROM `tbtstnka` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtplata` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtasuransia` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtpemakaia` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtkira` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtattacha` WHERE `toolid`='$id'");
						sql_query("DELETE FROM `tbtservicea` WHERE `toolid`='$id'");
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$r['startdate']." Cannot Delete, Request has been locked');</script>";
					}
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["startdate"]);
						update_history_sum_daily($r["empid"], $year, $r["startdate"]);
					}else{
						$no++;
					}
				
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}	
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();		
		header("location:".$uri."?menu=tbavehiclea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);		
		header("location:".$uri."?menu=tbaovertimea.php");
	}else if ($_GET["action"] == "change"){
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fostatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
	}
	
	function sendEmail2(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		// $fromhost='emipersero.hrms';	
		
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

		$mail->Subject = 'KeicoHRMS Leave';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Leave';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		echo 'Message has been sent to :'.$to.'<br>';
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Equipment -> Vehicle Request List</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link rel="stylesheet" href="common/style/responsive.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
    <script language="javascript">
		$(document).ready( function () {
			$( "#datepicker" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker2" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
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
			
			// $("#hris_search").attr("placeholder","<?php echo $hris_search;?>");
			$("#hris_search").val("<?php echo $hris_search;?>");
			$("#hris_search").trigger("keyup");
			
		} );
        function clickIMG(linkdirect){
            window.location=linkdirect;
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
	// alert(varObj + "ssss" + varCount);
	// alert(varObj);
	// alert(document.getElementById("active_p(2)").checked);
	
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
    </script>
</head>

<body>
<p class="title_top_content">Vehicle Request List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbequipreqvehiclelsta.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<!--<div class="quest">
Status : 
    <select name="fostatus" id="fostatus" onChange="myFRM.submit();">
    
        <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select> &nbsp;&nbsp;&nbsp; Date :
	
    <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
    
<br /><br /></div>-->
<?php 
	}
?>	
	<div class="box-body table-responsive no-padding">    
	<table width="1500" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1500" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Request By</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Mobil</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Driver</strong>
							</th>
							
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Start - End</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Keperluan</strong>
							</th>
							
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status 1</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Approval 1</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status 2</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Approval 2</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
					<?php
						//CARI KARYAWAN YANG DI APPROVE														
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval1`='".getMyCookies("keico_username")."' AND `type`='Overtime'";
						$Q_APP=sql_query($S_APP);
						$ATT=array();
						$APPROVE=0;
						
						while($D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC)){
							$attendee=$D_APP['attendee'];
							$pecah_att=explode(",",$attendee);
							
							for($X=1;$X<=count($pecah_att);$X++){
								$ATT[$X]=trim($pecah_att[$X-1]);								
							}
							$APPROVE=1;
							$type_app=1;
						}
						
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval2`='".getMyCookies("keico_username")."' AND `type`='Overtime'";
						$Q_APP=sql_query($S_APP);
						
						while($D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC)){
							$attendee=$D_APP['attendee'];
							$pecah_att=explode(",",$attendee);
							
							for($X=1;$X<=count($pecah_att);$X++){
								$ATT[$X]=trim($pecah_att[$X-1]);
							}
							$APPROVE=1;
							$type_app=2;
						}
						
						$FROM="`tbtvehiclerequesta`";
						
						if(getMyCookies("keico_username")=="everyone"){
							$WHERE=" WHERE `empid`='".getMyCookies("keico_empid")."'";
						}else{
							$WHERE="";
						}
						$query="SELECT * FROM ".$FROM.$WHERE;
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){							
							$i++;		
							$cek=intval(array_search(trim($D['empid']),$ATT));								
							// if(($cek<>"") || (strtolower(getMyCookies("keico_username"))=="admin")){								
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php
										//kalau login admin selalu muncul ceklisnya
										if(getMyCookies("keico_username")<>"everyone"){	
										//if (strtolower(getMyCookies("keico_username"))=="admin"){ ?>
											<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
											<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
									<?php
										}else{
											if($D['approved']=="c" && $D['approved2']=="c"){	
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";									
											}elseif($D['approved']=="" && $D['approved2']==""){
												?>
												<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
												<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/> <?php
											}elseif($D['approved']=='c' && $D['approved2']==''){
												if ($type_app="1"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/> 
												<?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app2="1"){?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
										  <?php }else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
											}
										}
										
									?>
									<a href="?menu=tbavehiclea.php&action=edit&id=<?php echo $D['id'];?> ">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php
										$S_Reqby="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
										$Q_Reqby=sql_query($S_Reqby);
										$D_Reqby=sql_fetch_array($Q_Reqby,1);
										
										echo $D_Reqby['firstname']." ".$D_Reqby['midname']." ".$D_Reqby['lastname'];
									?>
									<input type="hidden" name="id<?php echo $i;?>" value="<?php echo $D['id'];?> "/>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php $S_tool="SELECT * FROM `tbequipment` WHERE `toolid`='".$D['toolid']."'";
									$Q_tool=sql_query($S_tool);
									$D_tool=sql_fetch_array($Q_tool,1);
									echo $D_tool['toolname'];?>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php 
									$S_driver="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['driverid']."'";
									$Q_driver=sql_query($S_driver);
									$D_driver=sql_fetch_array($Q_driver,1);
									echo $D_driver['firstname']." ". $D_driver['midname']." ". $D_driver['lastname'];
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border4;?>">
									<?php 
									echo date("d-M-Y H:i",strtotime($D['starthour']))." To ".date("d-M-Y H:i",strtotime($D['endhour']));
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved']=="c"){
											echo "Approved";
										}
										
										if($D['approved']=="u"){
											echo "Rejected";
										}
										
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										if($D['approved']==""){
											echo "";
										}else{
											echo $D['acc']."<br/>".$D['date_acc'];
										}
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['approved2']=="c"){
											echo "Approved";
										}
										if($D['approved2']=="u"){
											echo "Rejected";
										}
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										if($D['approved2']==""){
											echo "";
										}else{
											echo $D['acc2']."<br/>".$D['date_acc2'];
										}
									?>
								</td>
								
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	</div>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqvehiclelsta.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
			</td>
			<?php
				// echo "1104 =>".$APPROVE."<br/>";
				//if(($APPROVE==1) || (strtolower(getMyCookies("keico_username"))=="admin")){
				if(getMyCookies("keico_username")=="admin"){	
			?>
					<td>
						<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other">	
					</td>
					<td>
						<input type="submit" name="Reject" id="Reject" value="Reject" class="button_other">	
					</td>
					<td>
						<input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">
					</td>
			<?php
				}
			?>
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
</body>
</html>
