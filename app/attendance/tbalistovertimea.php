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
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Overtime Letter";
	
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
	
	// echo "30=>".$fstatus."<br/>";
	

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

            $app="c";
			$napp="u";
			$st="accept";
            
			$type_app=$_POST['type_app'];

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];
				// echo "120 =>".$id2."<br/>";
                if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbaovertimea` WHERE `noletter` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
				
					getLockAtt($date);
					
					IF($Lock==0){
						// if($keico_username == "everyone" && $id2 != $username){
						if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
							$query = "UPDATE `tbaovertimea` SET `approved`='', `acc`='',
										`date_acc`=NOW(), `approved2`='', `acc2`='',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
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
                        $hal="Pending Request Overtime Permit";
						$yes++;						
						Log_User("Pending", $hal, "No Letter =>".$id);	
						
						$empid=$r["empid"];
																		
                        // Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
	}
	
	// echo "230 =>".$datepicker."<br/>";
	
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
		$userempid=getMyCookies("keico_empid");
		
        if ($authorized == 1){
            $yes=0;
            $no=0;

            $app="c";
			$napp="u";
			$st="accept";
            
			$type_app=$_POST['type_app'];

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];
				// echo "120 =>".$id2."<br/>";
                if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbaovertimea` WHERE `noletter` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$kryempid=$r['empid'];
					$success=false;
                    
					// echo "205 =>".$id2 ."!=". $username ."<br/>";
					getLockAtt($date);
					
					$self=0;
					//echo "273 ".$userempid." = ".$kryempid."<br/>";//exit;
					if($userempid==$kryempid && $kryempid<>""){
						echo "<script language='javascript'>alert('ID: ".$kryempid.", ".$date.", You cannot approval yourself !');</script>";
						$success=false;$Lock=1;$self=1;
					}
					if($Lock==0){
						// if($keico_username == "everyone" && $id2 != $username){
						if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
							$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW(), `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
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
                       				
						// echo $query;
						// exit;
						
						$hasil=sql_query($query);
					}else{
						if($self==0){
							echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$date." Cannot Approved, Attendance has been locked');</script>";
						}
					}
					
                    if ($hasil && $success) {
                        $hal="Approve Request Overtime Permit";
						$yes++;						
						Log_User("Approve", $hal, "No Letter =>".$id);	
						
						$empid=$r["empid"];
									
                        // Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                }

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

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];
				// echo "120 =>".$id2."<br/>";
                if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbaovertimea` WHERE `noletter` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
					// echo "205 =>".$id2 ."!=". $username ."<br/>";
					getLockAtt($date);
					
					if($Lock==0){
					// if($keico_username == "everyone" && $id2 != $username){
						if($keico_username=="admin"){
							$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW(), `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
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
                        $hal="Reject Request Overtime Permit";
						$yes++;						
						Log_User("Reject", $hal, "No Letter =>".$id);
						
						$empid=$r["empid"];
									
                        // Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                }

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
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				//$id=$_POST["noletter".$i];
				$id=$_POST["empid".$i];
				$tgl=$_POST["startdate".$i];
				
				if($_POST["chk".$i] == "on"){					
					$sqlx="SELECT * FROM `tbaovertimea` WHERE `empid`='$id' AND `startdate`='$tgl'";
					//echo "472 ".$sqlx."<br/>";
					$mysql=sql_query($sqlx);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					$inx=0;
					if($r['approved']=="" && $r['approved2']==""){
						$sqlquery="DELETE from `tbaovertimea` WHERE `empid`='$id' AND `startdate`='$tgl'";
						$inx=1;
					}else{
						echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
						$inx=0;
					}
					
					if($inx==1){
						//echo "489 ".$sqlquery."<br/>";//exit;
						$hasil=sql_query($sqlquery);
						if ($hasil){ 
						
							//histori smentara masukin ke tbahistoryleavea
							$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$id', '$tgl')";	
							//echo "102 ".$query."<br/>";//exit;
							sql_query($query);			
							

							$hal="Delete Request Overtime Permit";
							$yes++;						
							Log_User("Delete", $hal, "No Letter =>".$id);
							
						}else{
							$no++;
						}
					}
				}
			}
			
			if ($yes>0){
				//echo "507 ".$yes."<br/>";
				include "proses_daily_att.php";
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}	
	}
	
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();		
		header("location:".$uri."?menu=tbaovertimea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);		
		header("location:".$uri."?menu=tbaovertimea.php");
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		
	}else if ($_GET["action"] == "change"){
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fostatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}else if ($_GET["action"] == "publish"){
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$id=$_POST["noletter".$i];
			$id2=$_POST["empid".$i];

			if($_POST["chk".$i] == "on"){
				$query = "UPDATE `tbaovertimea` SET `approved`='', `acc`='',
								`date_acc`='' WHERE `noletter`='$id' AND `empid`='$id2'";
			
				$hasil=sql_query($query);
			}
		}
    }else{
		$tfind=getMyCookies("tfindtas");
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
    <title>Attendance -> Overtime Letter</title>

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
				"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
				"oSearch": {
					"bSmart": false, 
					"bRegex": true,
					"sSearch": ""                
				},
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

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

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
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);
		/*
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
		*/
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
		
    </script>
</head>

<body>
<p class="title_top_content">Overtime Letter List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistovertimea.php&action=change&page=1">
<?php //if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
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
    
<br /><br /></div>
<?php 
	//}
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
							<th width="50" height="30" align="center" style="<?php echo $border1;?> display:none;">
								<strong>Letter Number</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>UserID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="200" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Departement</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>In Early</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border2;?>">
								<strong>Out Early</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>In After</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border2;?>">
								<strong>Out After</strong>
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
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<!--<th width="200" align="center" style="<?php echo $border1;?>">
								<strong>Descr</strong>
							</th>-->
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>CutStart</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>CutEnd</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						//CARI KARYAWAN YANG DI APPROVE														
						$S_APP="SELECT * FROM `tbsecapprovala` WHERE `approval1`='".getMyCookies("keico_username")."' AND `type`='Overtime'";
						// echo $S_APP."<BR/>";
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
						
						$S_APP="SELECT * FROM `tbsecapprovala` WHERE `approval2`='".getMyCookies("keico_username")."' AND `type`='Overtime'";
						// ECHO "858 ".$S_APP."<br>";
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
						//
						// print_r($ATT);
						$FROM="`tbaovertimea` INNER JOIN `tbempinfa` ON `tbaovertimea`.`empid` = `tbempinfa`.`empid`";
	
						$WHERE="(`tbaovertimea`.`noletter` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbaovertimea`.`startdate` like '%$tfind%' or ";
						$WHERE.="`tbaovertimea`.`typeot` like '%$tfind%' or `tbaovertimea`.`hour_in` like '%$tfind%' or `tbaovertimea`.`hour_out` ";
						$WHERE.="like '%$tfind%' or `tbaovertimea`.`empid` like '%$tfind%')";

						// echo "940 =>".$fstatus."<br/>";
						
						if (strtolower($fstatus) == "approval"){
							$WHERE.=" AND (`tbaovertimea`.`approved`='c') ";
						}else if (strtolower($fstatus) == "pending"){
							$WHERE.=" AND (`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` IS NULL)";
						}else if (strtolower($fstatus) == "rejected"){
							$WHERE.=" AND (`tbaovertimea`.`approved`='u')";
						}
						if(!($_GET['ntf'])){
							$WHERE.=" and ((`tbaovertimea`.`startdate` between '".$datepicker."' and '".$datepicker2."'))";
						}
						
						
						if(strtolower($keico_username) != 'everyone'){
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);							
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
							
							if(!empty($WHERE))$WHERE.=" AND ";
							$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos."))) ";	
							
							// $APPROVE=1;
						} else {
							$userid=getMyCookies("keico_empid");

							$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
							if($r){
								// $APPROVE = 1;
							}

							// $WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
						}
						
						if($order=="id") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`empid`";
						if($order=="name") $ORDER="`tbaovertimea`.`startdate` DESC, `tbempinfa`.`firstname`";
						if($order=="date") $ORDER="`tbaovertimea`.`startdate`";
						if($order=="type") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`typeot`";
						if($order=="hour1") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_in`";
						if($order=="hour2") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_out`";
						if(!empty($ORDER)){ 
							$ORDER=" ORDER BY ".$ORDER." ".$sort;
						}else{
							$ORDER=" ORDER BY `tbaovertimea`.`empid` ASC, `tbaovertimea`.`startdate` DESC";
						}
						
						if(getMyCookies("keico_username")=="everyone"){//LOGIN SEBAGAI KARYAWAN
						echo "914=> <br/>";
							$WHERE.=" AND (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."')";
						}
						// akhir pendifinisian
						
						$query="SELECT `tbaovertimea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbaovertimea`.`startdate`, 
								`tbaovertimea`.`approved`, `tbaovertimea`.`approved2`, `tbaovertimea`.`acc`, `tbaovertimea`.`acc2`, `tbaovertimea`.`date_acc`, `tbaovertimea`.`date_acc2`,`tbaovertimea`.`hour_in`,
								`tbaovertimea`.`hour_out`,`tbaovertimea`.`descr`,`tbaovertimea`.`hour_in_early`,`tbaovertimea`.`hour_out_early`, 
								`tbempinfa`.`nik`,`tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`empstsid`,
								`tbaovertimea`.`cutstart`,`tbaovertimea`.`cutend`
								FROM ".$FROM." where ".$WHERE;
						
						//echo "941 ".$query;//exit;
						$i=0;	
						$Q=sql_query($query);
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){							
							$i++;		
							$cek=intval(array_search(trim($D['empid']),$ATT));								
							// if(($cek<>"") || (strtolower(getMyCookies("keico_username"))=="admin")){								
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php if(getMyCookies("keico_username")<>"everyone"){ ?>
												<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
												<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php }else{
											if($D['approved']=="c" && $D['approved2']=="c"){	
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";									
											}elseif($D['approved']=="" && $D['approved2']==""){
									?>
												<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
												<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php
											}elseif($D['approved']=='c' && $D['approved2']==''){
												if ($type_app="1"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app2="1"){
									?>
													<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php  }else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
											}
										}
										if($arrmenuupd[$fndmenu]<>"u"){
									?>
									<a href="?menu=tbaovertimea.php&action=edit&id=<?php echo $D['noletter'];?> ">
										<img src="image/edit.gif" width="20">
									</a>
									<?php
										}
									?>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?> display:none;">
									<?php echo $D['noletter'];?>
									<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?> "/>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
									<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?> "/>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['nik'];?>
								</td>
								<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php
										echo $D['fullname'];
									?>
								</td>
								<td width="150" align="LEFT" style="<?php echo $border4;?>">
									<?php $deptidx=explode(",",$D['deptid']); echo $deptidx[1];?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo date('d-M-y',strtotime($D['startdate']));
									?>
									<input type="hidden" name="startdate<?php echo $i;?>" value="<?php echo $D['startdate'];?> "/>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<?php
										if ($D['hour_in_early']=="00:00"){
											$inearly="";
										}else{
											$inearly=$D['hour_in_early'];
										}
										echo $inearly;
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										if ($D['hour_out_early']=="00:00"){
											$outearly="";
										}else{
											$outearly=$D['hour_out_early'];
										}
										echo $outearly;
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<?php
										if ($D['hour_in']=="00:00"){
											$inafter="";
										}else{
											$inafter=$D['hour_in'];
										}
										echo $inafter;
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										if ($D['hour_out']=="00:00"){
											$outafter="";
										}else{
											$outafter=$D['hour_out'];
										}
										echo $outafter;
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<strong>
										<?php
											if($D['approved']==""){
												echo "Pending";
											}else{
												if($D['approved']=="c"){
													echo "Approved";
												}else{
													echo "Rejected";
												}
											}
										?>
									</strong>
								</td>
								<td width="100" align="Left" style="<?php echo $border1;?>">
									<?php
										if($D['acc']==""){
											echo "";
										}else{
											?>
												<strong>
													<?php echo $D['acc'];?><br/>
													<?php echo $D['date_acc'];?>
												</strong>
											<?php
										}
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border1;?>">
									<strong>
									<?php
										if($D['approved2']==""){
											echo "Pending";
										}else{
											if($D['approved2']=="c"){
												echo "Approved";
											}else{
												echo "Rejected";
											}
										}
									?>
									</strong>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['acc2']==""){
											echo "";
										}else{
											?>
												<strong>
													By : <?php echo $D['acc2'];?><br/>
													<?php echo $D['date_acc2'];?>
												</strong>
											<?php
										}
									?>
								</td>
								<td width="50" align="left" style="<?php echo $border4;?>">
									<?php $empcatidx=explode(",",$D['empcatid']); echo $empcatidx[1];?>
								</td>
								<td width="50" align="left" style="<?php echo $border4;?>">
									<?php $empstsidx=explode(",",$D['empstsid']); echo $empstsidx[1];?>
								</td>
								<!--<td width="300" align="left" style="<?php echo $border1;?> font-size:8px;">
									<?php echo trim($D['descr']);
									?>
								</td>-->
								<td width="100" align="left" style="<?php echo $border1;?> font-size:8px;">
									<?php 
										if ($D['cutstart']=="0000-00-00"){
											$cutstart="";
										}else{
											$cutstart=$D['cutstart'];
										}
									
									echo trim($cutstart);
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?> font-size:8px;">
									<?php 
										if ($D['cutend']=="0000-00-00"){
											$cutend="";
										}else{
											$cutend=$D['cutend'];
										}
									
									echo trim($cutend);
									?>
								</td>
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<textarea id="txtContent" name="txtContent" style="display:none;">
					</textarea>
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
				<div onClick="checkAll('active_p', '10000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='20' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '10000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
					<img src='image/uncheck.gif' width='20' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
			<td></td>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<?php
				if($arrmenuwrt[$fndmenu]<>"u"){
				?>
					<input type="button" class="button_add" value="       Add       " name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php&&action=add'">	
				<?php
				}
				?>
			</td>
			<td></td><td></td><td></td><td></td>
			<td>
				<?php
				if($arrmenudel[$fndmenu]<>"u"){
				?>
				<input type="submit" name="Delete" id="Delete" value="       Delete      " onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
				<?php
				}
				?>
			</td>
				<?php
					// echo "1104 =>".$APPROVE."<br/>";
					//if(($APPROVE==1) || (strtolower(getMyCookies("keico_username"))=="admin")){
					if(getMyCookies("keico_username")<>"everyone"){	
				?>
			<td></td><td></td><td></td><td></td>
			<td>
				<input type="submit" name="Approve" id="Approve" value="       Approve       "  class="button_approval">	
			</td>
			<td></td><td></td><td></td><td></td>
			<td>
				<input type="submit" name="Reject" id="Reject" value="       Reject       " class="button_other">	
			</td>
			<td></td><td></td><td></td><td></td>
			<td>
				<input type="submit" name="Pending" id="Pending" value="       Pending       " class="button_pending">	
			</td>
				<?php
					}
				?>
	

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
