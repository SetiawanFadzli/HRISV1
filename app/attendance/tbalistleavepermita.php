<?php
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	
	ini_set('memory_limit', '-1');
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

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
	if ($fsatus=="") {
		$fstatus="Processed";
		// echo "36 =>".$fstatus."<br/>";
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	// echo "43->".$arrmenuwrt[$fndmenu]."<br/>";
	
	$keico_username=strtolower($keico_username);
	$query="SELECT * FROM `tbsecapprovala` Where (`type`='Leave') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
	//echo "465 ".$query."<br/>";
	$qapp=sql_query($query);
	$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
	$useraprov1=strtolower($dtapp['approval1']);
	$useraprov2=strtolower($dtapp['approval2']);
	
	$approved="";$approved2="";
	$date_acc="";$date_acc2="";
	$acc="";$acc2="";
	$authorized = 0;
	if((!empty($useraprov1)) && (!empty($useraprov2)) ){
		if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
			$authorized = 1;
			if($useraprov1=="$keico_username"){
				$acc=$useraprov1;
				$approved="c";
				$date_acc=date("Y-m-d");
			}
			if($useraprov2=="$keico_username"){
				$acc2=$useraprov2;
				$approved2="c";
				$date_acc2=date("Y-m-d");
			}
		}
	}
	
	if($keico_username=="admin"){
		$acc=$keico_username;
		$approved="c";
		$date_acc=date("Y-m-d");
		$acc2=$keico_username;
		$approved2="c";
		$date_acc2=date("Y-m-d");
		$authorized = 1;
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
		//echo "105 ".getMyCookies("keico_username")."<br/>";
		if(strtolower(getMyCookies("keico_username")) == "everyone"){
			$idx=$keico_empid;
			setMyCookies("empidx", $idx);	
			//echo "109 ".$idx."<br/>";exit;
			header("location:".$uri."?menu=tbaleavepermita.php");			
		}else{
			clearCOOKIES();
			header("location:".$uri."?menu=tbaleavepermita.php");
		}
		
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		//header("location:".$uri."?menu=tbaleavepermita.php");
		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
		
	} else if($_POST["import"]){	
		import();
		
	}
		
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}
	
	if ($_GET["action"] == "change"){
		// echo "dateb ".$_POST['datepicker']; 
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fstatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		//setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	
	if($_POST['Delete']){

		//clearCOOKIES();
		//echo "215 ".$authorized."<br/>";exit;
        $action="approve";
       
		$username=$keico_username;
        $fullname=getMyCookies("keico_name");
		
		$keico_username=strtolower($keico_username);
		$query="SELECT * FROM `tbsecapprovala` Where (`type`='Leave') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
		//echo "525 ".$query."<br/>";
		$qapp=sql_query($query);
		$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
		$useraprov1=strtolower($dtapp['approval1']);
		$useraprov2=strtolower($dtapp['approval2']);
		
		$approved="";$approved2="";
		$date_acc="";$date_acc2="";
		$acc="";$acc2="";
		$authorized = 0;
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
				$authorized = 1;
				if($useraprov1=="$keico_username"){
					$acc=$useraprov1;
					$approved="c";
					$date_acc=date("Y-m-d");
				}
				if($useraprov2=="$keico_username"){
					$acc2=$useraprov2;
					$approved2="c";
					$date_acc2=date("Y-m-d");
				}
			}
		}
		
		if($keico_username=="admin"){
			$acc=$keico_username;
			$approved="c";
			$date_acc=date("Y-m-d");
			$acc2=$keico_username;
			$approved2="c";
			$date_acc2=date("Y-m-d");
			$authorized = 1;
		}	
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				//$id=$_POST["noletter".$i];
				$id=$_POST["empid".$i];
				$tgl=$_POST["datet".$i];
				
				if($_POST["chk".$i] == "on"){	
					//cek data sebelumnya
					$approv=0;
					$query="SELECT * FROM `tbaleavea` WHERE `empid`='$id' AND `datet`='$tgl'";
					// echo "masuk sini";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					if($r['approved']=="" && $r['approved2']==""){
						$query2="DELETE from `tbaleavea` WHERE `empid`='$id' AND `datet`='$tgl'";					
						//echo "269 ".$query2."<br/>";exit;
						$hasil=sql_query($query2);						
						if ($hasil){
							//histori smentara masukin ke tbahistoryleavea
							$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$id', '$tgl')";	
							//echo "275 ".$query."<br/>";exit;
							sql_query($query);			
							
							$hal="Delete Request Leave Permit";
							$yes++;						
							Log_User("Delete", $hal, "No Letter =>".$id);	
							
							//echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
						}else{
							$no++;
						}
					}else{
						$no++;
						//echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
					}
				}
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			if ($yes>0) {
				include "proses_daily_att.php";
			}
			
		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}

	if($_POST["Pending"]){
	
        $action="Cancel";
       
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
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){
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
			$type_app=$_POST['type_app'];
			//echo "453 =>".$_POST["num"]." ".$type_app."<br/>";
			//exit;
               
            for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];
				//echo "459 =>".$_POST["chk".$i]." ".$id."<br/>";
                if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
					$mysql = sql_query($query);
					$num = sql_num_rows($mysql);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$empid=$r["empid"];
                    $date=$r["datet"];
					$datepicker=$r["datet"];
					$during=$r['during'];
					$descr=$r['descr'];
					
					$leaveid=$r["leaveid"];
					$app1=$r["approved"];
					$app2=$r["approved2"];
					
					//echo "473 ".$app2." ".$app1." ".$type_app." ".$id." ".$during."<br/>";//exit;
					
					if($type_app==1){
						$query = "UPDATE `tbaleavea` SET `approved`='u', `acc`='".$username."',
								`date_acc`=NOW() WHERE `noletter`='$id'";
					}elseif($type_app==2){
						$query = "UPDATE `tbaleavea` SET `approved2`='u', `acc2`='".$username."',
								`date_acc2`=NOW(),`rejected`='".$username."', `date_reject`=NOW() WHERE `noletter`='$id'";
					}elseif($type_app==3){
						$query = "UPDATE `tbaleavea` SET `approved`='u', `approved2`='u', 
								`rejected`='".$username."', `date_reject`=NOW()  WHERE `noletter`='$id'";
					}
                   
					//echo "494 ".$query."<br/>";//exit;
                    $hasil=sql_query($query);
					
					if ($hasil) {
                       $hal="Cancel Request Leave Permit";
						$yes++;						
						Log_User("Cancel", $hal, "No Letter =>".$id);	
						
						if ($app1 == "c" && $app2 == "c") {
							reduce_leave2(); //nambah cuti
						}
						
						//jika dibatalkan kirimke tabel yg lain, tabel yg ini di hapus
						$q1 = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
						$my1 = sql_query($q1);
						$no1 = sql_num_rows($my1);
						if($no1>=1){
							$q2="INSERT INTO `tbaleavea_reject` SELECT * FROM `tbaleavea`  WHERE `tbaleavea`.`noletter` ='$id'";	
							sql_query($q2);
							
							$q3 = "DELETE FROM `tbaleavea` WHERE `noletter` = '$id'";
							sql_query($q3);

							//histori smentara masukin ke tbahistoryleavea
							$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$date')";	
							sql_query($query);	
							
						}else{
							$yes--;$no++;
						}

                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
				}
			}
			
			echo '<script language="javascript">alert("Canceled Process: '.$yes.' Success, '.$no.' failed ...!");</script>';
			$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
			if ($yes>0){
				include "proses_daily_att.php";	
			}
			
		} else {
			if (getMyCookies("keico_username")=="everyone") {
				$username=getMyCookies("keico_empid");
				$yes=0;
				$no=0;

				$app="c";
				$napp="u";
				$type_app=$_POST['type_app'];
				//echo "401 =>".$_POST["num"]." ".$type_app."<br/>";//exit;
				   
				for($i=1; $i <= intval(@$_POST["num"]); $i++){
					
					if($_POST["chk".$i] == "on"){
					$id=$_POST["noletter".$i];
					$id2=$_POST["empid".$i];
						$query = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
						//echo "410 =>".$query."<br/>";
						$mysql = sql_query($query);
						$num = sql_num_rows($mysql);
						$r = sql_fetch_array($mysql, MYSQLI_ASSOC);

						$date=$r["datet"];
						$datepicker=$r["datet"];
						$during=$r['during'];
						$descr=$r['descr'];
						
						$leaveid=$r["leaveid"];
						$app1=$r["approved"];
						$app2=$r["approved2"];
						$success=1;
						//echo "473 ".$app2." ".$app1." ".$type_app." ".$id." ".$during."<br/>";//exit;
						
						if($app1=="c" || $app2=="c"){
							echo "<script language='javascript'>alert('Data has been approved !');</script>";
							$success=0;
						}if($app1=="" && $app2==""){
							$query = "UPDATE `tbaleavea` SET `approved`='u', `acc`='".$username."',
										`date_acc`=NOW(),`approved2`='u', `acc2`='".$username."',
										`date_acc2`=NOW()  WHERE `noletter`='$id'";
						}
					   
						//echo "435 ".$query."<br/>";//exit;
						$hasil=sql_query($query);
						
						if ($hasil && $success==1) {
						   $hal="Cancel Request Leave Permit";
							$yes++;						
							Log_User("Cancel", $hal, "No Letter =>".$id);	
							
							if ($app1 == "c" && $app2 == "c") {
								reduce_leave2(); //nambah cuti
							}
							
							//jika dibatalkan kirimke tabel yg lain, tabel yg ini di hapus
							$q1 = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
							//echo "435 ".$q1."<br/>";//exit;
							$my1 = sql_query($q1);
							$no1 = sql_num_rows($my1);
							//echo "452 ".$no1."<br/>";//exit;
							if($no1>=1){
								$q2="INSERT INTO `tbaleavea_reject` SELECT * FROM `tbaleavea`  WHERE `tbaleavea`.`noletter` ='$id'";	
								//echo "455 ".$q2."<br/>";//exit;
								sql_query($q2);
								
								$q3 = "DELETE FROM `tbaleavea` WHERE `noletter` = '$id'";
								//echo "459 ".$q3."<br/>";//exit;
								sql_query($q3);
							}else{
								$yes--;$no++;
							}

						} else {
							$no++;

							if($success){
								if($msgErr != "") $msgErr.="<br />";

								$msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					}
				}
			   //$msgErr = "You don't have access to $action data..";
			   $msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
			   echo '<script language="javascript">alert("Canceled Process: '.$yes.' Success, '.$no.' failed ...!");window.close();</script>';
			}
        }
		//$datepicker="";
	}

	if($_POST["Approve"]){
		//echo "554 ".$authorized."<br/>";
        $action="approve";
       
		$username=$keico_username;
        $fullname=getMyCookies("keico_name");
		$userempid=getMyCookies("keico_empid");
		
		$keico_username=strtolower($keico_username);
		$query="SELECT * FROM `tbsecapprovala` Where (`type`='Leave') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
		//echo "499 ".$query."<br/>";
		$qapp=sql_query($query);
		$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
		$useraprov1=strtolower($dtapp['approval1']);
		$useraprov2=strtolower($dtapp['approval2']);
		
		$approved="";$approved2="";
		$date_acc="";$date_acc2="";
		$acc="";$acc2="";
		$authorized = 0;
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
				$authorized = 1;
				if($useraprov1=="$keico_username"){
					$acc=$useraprov1;
					$approved="c";
					$date_acc=date("Y-m-d");
				}
				if($useraprov2=="$keico_username"){
					$acc2=$useraprov2;
					$approved2="c";
					$date_acc2=date("Y-m-d");
				}
			}
		}		
		
		
		if($keico_username=="admin"){
			$acc=$keico_username;
			$approved="c";
			$date_acc=date("Y-m-d");
			$acc2=$keico_username;
			$approved2="c";
			$date_acc2=date("Y-m-d");
			$authorized = 1;
		}	
		
		//echo "525 ".$authorized." nm: ".$username."-".$userempid."<br/>";//exit;
		
		if ($authorized == 1){
			$yes=0;
			$no=0;

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];

                if($_POST["chk".$i] == "on"){
					$query = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
					$mysql = sql_query($query);
					$num = sql_num_rows($mysql);
					$r = sql_fetch_array($mysql, MYSQLI_ASSOC);
				
                    $date=$r["datet"];
					$datepicker=$r["datet"];
					$during=$r['during'];
					$descr=$r['descr'];
					$leaveid=$r["leaveid"];
					$app1=$r['approved'];
					$dtapp1=$r['date_acc'];
					$usrapp1=$r['acc'];
					$app2=$r['approved2'];
					$kryempid=$r['empid'];
					$success=false;
					
					//echo "559 app1: ".$app1." app2: ".$app2." prv1: ".$approved." prv2: ".$approved2."<br/>";//exit;
					
					$success=1;
					if((($app1=="c") && ($app2=="c")) || ((($app1=="c") && ($approved=="c") && ($approved2=="")))){
						echo "<script language='javascript'>alert('Data has been approved !');</script>";
						$success=0;$approved = "";$approved2 = "";
					}else if(($approved=="") && ($app1=="") && ($approved2=="c")){						
						echo "<script language='javascript'>alert('Approval 1 must be approved first!');</script>";
						$success=0;$approved = "";$approved2 = "";
					}
					
					//echo "576 ".$userempid." = ".$kryempid."<br/>";//exit;
					if($userempid==$kryempid && $kryempid<>""){
						echo "<script language='javascript'>alert('ID: ".$kryempid.", ".$date.", You cannot approval yourself !');</script>";
						$success=0;$approved = "";$approved2 = "";
					}
					
					if($app1=="c"){
						$approved=$app1;
						$acc=$usrapp1;
						$date_acc=$dtapp1;
						
						if($app2=="") {
							$qr="SELECT * FROM `tbsecapprovala` Where (`type`='Leave') AND (`approval1`='$acc' AND `approval2`='$keico_username') ";
							//echo "574 ".$qr."<br/>";
							$qrp=sql_query($qr);
							$dtqr=sql_fetch_array($qrp,MYSQLI_ASSOC);
							if($dtqr){
								$acc2=strtolower($dtqr['approval2']);
								$approved2="c";
								$date_acc2=date("Y-m-d");
							}
						}
					}
					
					if($success==1){
						$query = "UPDATE `tbaleavea` SET `approved`='$approved', `acc`='$acc',
									`date_acc`='$date_acc', `approved2`='$approved2', `acc2`='$acc2',
									`date_acc2`='$date_acc2', `fproc`='1' WHERE `noletter`='$id'";
									
						//echo "579 ".$query."<br/>"; exit;
						$hasil=sql_query($query);									
					}
					
					if ($hasil) {
						$hal="Approve Request Leave Permit";
						$yes++;						
						Log_User("Approve", $hal, "No Letter =>".$id);	
						
						if ($approved == "c" && $approved2 == "c") {
							reduce_leave();							
						}

                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
				}				
			} //for
			
			echo '<script language="javascript">alert("Approved Process: '.$yes.' Success, '.$no.' failed ...!");window.close();</script>';
			$msgErr=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";				
			if ($yes>0){
				include "proses_daily_att.php";	
			}
			
		} else {
            $msgErr = "You don't have access to $action data..";
			echo "<script language='javascript'>alert('You don`t have access to Approve data..');</script>";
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
		clearMyCookies("tfindtas");
	}
	
	function reduce_leave2(){
		global $leaveid; global $id2; global $during;global $keico_username;global $app1; 
		global $app2;global $action;global $datepicker;
				
		$empid=$id2;
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		//echo "688 ".$during." - ".$app1." - ".$app2."-- ".$reduce_leave." ".$leaveid."<br/>";//exit;
		if ($reduce_leave==1 && $app1=='c' && $app2=='c'){
			
			$bolexpr2=0;
			$boljoin2=0;
			$dtnow=date("Y-m-d");
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest']; 
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			$tgljoin2=$data2['birth']; 
			$tglexpr2=$data2['expired'];
			$creditlv2=$data2['creditlv'];			
			if ($tglexpr2<=$dtnow){$bolexpr2=1;}
			if ($tgljoin2>$dtnow){$boljoin2=1;}
			$th2=$sisacuti2tahunlalu;
			
			$bolexpr1=0;
			$boljoin1=0;
			$dtold1=date("Y")-1; //sisa cuti di 1 tahun lalu
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			$sisacuti1tahunlalu=$data1['rest']; 
			if(!isset($sisacuti1tahunlalu)){$sisacuti1tahunlalu=0;}
			$tgljoin1=$data1['birth'];
			$tglexpr1=$data1['expired'];
			$creditlv1=$data1['creditlv'];
			if ($tglexpr1<=$dtnow){$bolexpr1=1;}
			if ($boljoin1>$dtnow){$boljoin1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$boljoin=0;
			$dtold=date("Y"); //sisa cuti di tahun ini
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$sisacutitahunini=$data['rest'];
			$tglexpr=$data['expired']; //cuti expired
			$tgljoin=$data['birth']; //cuti terbit
			$creditlv0=$data['creditlv'];
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			if ($tgljoin>$dtnow){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek
			
			$now=date("Y-m-d");
			
			//echo "714 cutinow ".$boljoin." - ".$sisacutitahunini." ".$during."<br/>";
			
			//sisa cuti yg tahun ini
			$take=0;
			if($boljoin==0){
				if($sisacutitahunini<$creditlv0){					
					$sisacutitahunini=$sisacutitahunini+$during;
					$take=$creditlv0-$sisacutitahunini;
					$take=($take<0)?0:$take;
					$during=0;
				}	
				if($sisacutitahunini>$creditlv0){
					$sisacutitahuninix=$creditlv0-$sisacutitahunini;
					$sisacutitahuninix=$sisacutitahuninix *(-1);
					$sisacutitahunini=$creditlv0;
					$during=$sisacutitahuninix;
					$take=0;
				}
				
			}	
			//echo "735 cuti1old ".$boljoin1." - ".$bolexpr1." ".$sisacuti1tahunlalu." ".$during."<br/>";
			//sisa cuti di 1tahun lalu sekarang
			$sisacuti1tahunlalux=0;$take1=0;
			if($bolexpr1==0 && $boljoin1==0){
				if($sisacuti1tahunlalu<$creditlv1){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu+$during;
					$take1=$creditlv1-$sisacuti1tahunlalu;
					$take1=($take1<0)?0:$take1;
					$during=0;
				}
					
				if($sisacuti1tahunlalu>$creditlv1){
					$sisacuti1tahunlalux=$creditlv1-$sisacuti1tahunlalu;
					$sisacuti1tahunlalux=$sisacuti1tahunlalux *(-1);
					$sisacuti1tahunlalu=$creditlv1;
					$during=$sisacuti1tahunlalux;
					$take1=0;
				}
			}	
			//echo "755 cuti1old ".$boljoin2." - ".$bolexpr2." ".$sisacuti1tahunlalu." ".$during."<br/>";
			//sisa cuti di 2tahun lalu sekarang
			$sisacuti2tahunlalux=0; $take2=0;
			if($bolexpr2==0 && $boljoin2==0){
				if($sisacuti2tahunlalu<$creditlv2){
					$sisacuti2tahunlalu=$sisacuti2tahunlalu+$during;
					$take2=$creditlv2-$sisacuti2tahunlalu;
					$take2=($take2<0)?0:$take2;
					$during=0;
				}
					
				if($sisacuti2tahunlalu>$creditlv2){
					$sisacuti2tahunlalux=$creditlv2-$sisacuti2tahunlalu;
					$sisacuti2tahunlalux=$sisacuti2tahunlalux *(-1);
					$sisacuti2tahunlalu=$creditlv2;
					$during=$sisacuti2tahunlalux;
					$take2=0;
				}
			}
				
			//echo "774nambah ".$datepicker." ".$during." - ".$empid." ".$tglexpr2." ".$bolexpr2." - ".$tglexpr1." ".$bolexpr1."<br/>";
			//echo "775 cuti 2thn lalu ".$sisacuti2tahunlalu." - ".$sisacuti2tahunlalux."<br/>";
			//echo "776 cuti 1thn lalu ".$sisacuti1tahunlalu." - ".$sisacuti1tahunlalux."<br/>";
			//echo "777 cuti ini ".$sisacutitahunini." - ".$during."<br/>";
			//exit;
			
			$take2=($take2<0)?0:$take2;
			$take1=($take1<0)?0:$take1;
			$take=($take<0)?0:$take;
			
			$annlva="SELECT * FROM `tbtannualleave` WHERE yearlv BETWEEN '$dtold2' AND '$dtold' ORDER BY ";
			$annlvb=sql_query($annlva);
			while ($r = sql_fetch_array($annlvb, MYSQLI_ASSOC)) {
				$yearlvs=$r['yearlv'];
				if($yearlvs==$dtold2){
					$creditlv2=$r['amauntlv'];
				}elseif($yearlvs==$dtold1){
					$creditlv1=$r['amauntlv'];
				}elseif($yearlvs==$dtold){
					$creditlv0=$r['amauntlv'];
				}
			}
			$creditlv2=($creditlv2<=0)?6:$creditlv2;
			$creditlv1=($creditlv1<=0)?6:$creditlv1;
			$creditlv0=($creditlv0<=0)?6:$creditlv0;

			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			if($data2){
				$qry2="UPDATE `tbempleavehis` set `take` = '$take2',`rest` = '$sisacuti2tahunlalu',
				`balance`='$sisacuti2tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry2.=" WHERE `empid` = '$empid' And yearlv='$dtold2'";
				
				//echo "531 ".$qry2."<br/>";//exit;
				$hasil=sql_query($qry2);
			}else{
				$qry2="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold2', '$creditlv2', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry2."<br/>";//exit;
				$hasil=sql_query($qry2);
			}
			
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			if($data1){
				$qry1="UPDATE `tbempleavehis` set `take` = '$take1',`rest` = '$sisacuti1tahunlalu',
				`balance`='$sisacuti1tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry1.=" WHERE `empid` = '$empid' And yearlv='$dtold1'";
				
				//echo "531 ".$qry1."<br/>";exit;
				$hasil=sql_query($qry1);
			}else{
				$qry1="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold1', '$creditlv1', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry1."<br/>";//exit;
				$hasil=sql_query($qry1);
			}
			
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			if($data){
				$qry="UPDATE `tbempleavehis` set `take` = '$take',`rest` = '$sisacutitahunini',
				`balance`='$sisacutitahunini',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry.=" WHERE `empid` = '$empid' And yearlv='$dtold'";
				
				//echo "531 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}else{
				$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold', '$creditlv0', '$take', '$sisacutitahunini', '$sisacutitahunini',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}			
		}		
	}
	
	function reduce_leave(){
		global $leaveid; global $id2; global $during;global $keico_username;global $approved; 
		global $approved2;global $action;global $datepicker;
				
		$empid=$id2;
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		//echo "688 ".$during." - ".$approved." - ".$approved2."-- ".$reduce_leave." ".$leaveid."<br/>";//exit;
		if ($reduce_leave==1 && $approved=='c' && $approved=='c'){
			$bolexpr2=0;
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest']; 
			$tglexpr2=$data2['expired'];
			$creditlv2=$data2['creditlv'];			
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			if ($tglexpr2<=$datepicker){$bolexpr2=1;}
			$th2=$sisacuti2tahunlalu;
			
			$bolexpr1=0;
			$dtold1=date("Y")-1; //sisa cuti di 1 tahun lalu
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			$sisacuti1tahunlalu=$data1['rest']; 
			$tglexpr1=$data1['expired'];
			$creditlv1=$data1['creditlv'];
			if(!isset($sisacuti1tahunlalu)){$sisacuti1tahunlalu=0;}
			if ($tglexpr1<=$datepicker){$bolexpr1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$dtold=date("Y"); //sisa cuti di tahun ini
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$sisacutitahunini=$data['rest'];
			$leaveexprthnini=$data['expired']; //cuti expired
			$leavetrbtthnini=$data['birth']; //cuti terbit
			$creditlv0=$data['creditlv'];
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			
			$now=date("Y-m-d");
			
			//sisa cuti di 2tahun lalu sekarang
			if($bolexpr2==0){
				$sisacuti2tahunlalux=0; $take2=0;
				if($th2>0){
					$sisacuti2tahunlalu=$sisacuti2tahunlalu-$during;
					$take2=$creditlv2-$sisacuti2tahunlalu;
					if($sisacuti2tahunlalu<0){
						$sisacuti2tahunlalux=$sisacuti2tahunlalu*(-1);
						$during=$sisacuti2tahunlalux;
						$sisacuti2tahunlalu=0;
						$take2=$creditlv2;
					}else{
						$during=0;
					}
				}
			}
			//sisa cuti di 1tahun lalu sekarang
			if($bolexpr1==0){
				$sisacuti1tahunlalux=0;$take1=0;
				if(($th1>0) && ($th2==0)){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-$during;
					$take1=$creditlv1-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$during=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=$creditlv1;
					}else{
						$during=0;
					}
				}elseif(($th1>0) && ($sisacuti2tahunlalux>0 || $sisacuti2tahunlalux==0)){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-($sisacuti2tahunlalux+$during);
					$take1=$creditlv1-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$during=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=$creditlv1;
					}else{
						$during=0;
					}
				}
			}
			//sisa cuti yg tahun ini
			$take=0;
			if(($th0>0) && ($th1==0) && ($th2==0)){
				$sisacutitahunini=$sisacutitahunini-$during;
				$take=$creditlv0-$sisacutitahunini;
			}elseif(($th0>0) && ($sisacuti1tahunlalux>0 || $sisacuti1tahunlalux==0)){
				$sisacutitahunini=$sisacutitahunini-($sisacuti1tahunlalux+$during);
				$take=$creditlv0-$sisacutitahunini;
			}
			$sisacutitahunini=($sisacutitahunini<0)?0:$sisacutitahunini;
			
			//echo "503 ".$leaveid." - ".$empid." ".$bolexpr2." ".$bolexpr1."<br/>";
			//echo "504 cuti 2thn lalu ".$sisacuti2tahunlalu." - ".$sisacuti2tahunlalux."<br/>";
			//echo "505 cuti 1thn lalu ".$sisacuti1tahunlalu." - ".$sisacuti1tahunlalux."<br/>";
			//echo "506 cuti ini ".$sisacutitahunini." - ".$during."<br/>";
			//exit;
			
			$take2=($take2<0)?0:$take2;
			$take1=($take1<0)?0:$take1;
			$take=($take<0)?0:$take;
			
			$annlva="SELECT * FROM `tbtannualleave` WHERE yearlv BETWEEN '$dtold2' AND '$dtold' ORDER BY ";
			$annlvb=sql_query($annlva);
			while ($r = sql_fetch_array($annlvb, MYSQLI_ASSOC)) {
				$yearlvs=$r['yearlv'];
				if($yearlvs==$dtold2){
					$creditlv2=$r['amauntlv'];
				}elseif($yearlvs==$dtold1){
					$creditlv1=$r['amauntlv'];
				}elseif($yearlvs==$dtold){
					$creditlv0=$r['amauntlv'];
				}
			}
			$creditlv2=($creditlv2<=0)?6:$creditlv2;
			$creditlv1=($creditlv1<=0)?6:$creditlv1;
			$creditlv0=($creditlv0<=0)?6:$creditlv0;

			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			if($data2){
				$qry2="UPDATE `tbempleavehis` set `take` = '$take2',`rest` = '$sisacuti2tahunlalu',
				`balance`='$sisacuti2tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry2.=" WHERE `empid` = '$empid' And yearlv='$dtold2'";
				
				//echo "531 ".$qry2."<br/>";//exit;
				$hasil=sql_query($qry2);
			}else{
				$qry2="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold2', '$creditlv2', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry2."<br/>";//exit;
				$hasil=sql_query($qry2);
			}
			
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			if($data1){
				$qry1="UPDATE `tbempleavehis` set `take` = '$take1',`rest` = '$sisacuti1tahunlalu',
				`balance`='$sisacuti1tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry1.=" WHERE `empid` = '$empid' And yearlv='$dtold1'";
				
				//echo "531 ".$qry1."<br/>";exit;
				$hasil=sql_query($qry1);
			}else{
				$qry1="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold1', '$creditlv1', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry1."<br/>";//exit;
				$hasil=sql_query($qry1);
			}
			
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			if($data){
				$qry="UPDATE `tbempleavehis` set `take` = '$take',`rest` = '$sisacutitahunini',
				`balance`='$sisacutitahunini',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry.=" WHERE `empid` = '$empid' And yearlv='$dtold'";
				
				//echo "531 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}else{
				$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold', '$creditlv0', '$take', '$sisacutitahunini', '$sisacutitahunini',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}			
		}		
	}
		
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	//$type_app=0;
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Leave Permit List</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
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
			
			$('#myTable2').DataTable({
				"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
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

	function tanyapending(){
		if(confirm("Are you want to pending this data ?!")){
			return true;
		}else{				
			return false;
		}				
	}

	function tanyareject(){
		if(confirm("Are you want to reject this data ?!")){
			return true;
		}else{				
			return false;
		}				
	}

	function tanyadelete(){
		if(confirm("Are you want to delete this data ?!")){
			return true;
		}else{				
			return false;
		}				
	}

	function tanyaapprove(){
		if(confirm("Are you want to approve this data ?!")){
			//return cekDate("datepicker");
			return showWait();
		}else{				
			return false;
		}				
	}

	function showWait() {
		var wait = document.getElementById("wait").style;
		var content = document.getElementById("content").style;
		var container = document.getElementById("container").style;
		wait.display = "block";
		wait.top = "75px";
		wait.background = "#FFF";
		container.display = "none";
	}

 </script>
</head>

<body>
<p class="title_top_content">Leave Permit List</p>
<?php if(!empty($msgErr)) echo "<span style='color:#F00;font-weight:bold;'>$msgErr</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistleavepermita.php&&action=change" enctype="multipart/form-data">
<?php 
//if ($arrmenuwrt[$fndmenu]=="c"){
?>
<div class="quest">
Status : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
		<?php
            $arrStatus=array(1=>"All","Processed","Approval","Canceled");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
	
	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
</div>
<br />
<?php 
	//}
?>

	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Letter Number</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="80" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>date</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>leave</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>Descr</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Days</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Pay</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Status 1</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval 1</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Status 2</strong>
							</th>
							<th width="172" align="center" style="<?php echo $border1;?>">
								<strong>Approval 2</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						//CARI KARYAWAN YANG DI APPROVE
						$ATT=array();
						$APPROVE=0;
						$type_app=0;
						$spv1=0;
						
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval1`='".getMyCookies("keico_username")."'";
						$Q_APP=sql_query($S_APP);
						$D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC);
						if($D_APP){
							//$attendee=$D_APP['attendee'];
							//$pecah_att=explode(",",$attendee);
							
							//for($X=1;$X<=count($pecah_att);$X++){
							//	$ATT[$X]=trim($pecah_att[$X-1]);
							//}
							$APPROVE=1;
							$type_app=1;
							$spv1=1; 
						}
						$spv2=0;
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval2`='".getMyCookies("keico_username")."'";
						$Q_APP=sql_query($S_APP);
						$D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC);
						if($D_APP){
							//$attendee=$D_APP['attendee'];
							//$pecah_att=explode(",",$attendee);
							
							//for($X=1;$X<=count($pecah_att);$X++){
								$ATT[$X]=trim($pecah_att[$X-1]);
							//}
							$APPROVE=1;
							$type_app=2;
							$spv2=1; 
						}
						if(($spv1==1 && $spv2==1) || (strtolower($acesmen)=="admin")){
							$type_app=3; 
						}
						
						if(strtolower(getMyCookies("keico_username")) != "everyone"){
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
							
							
						}// Pendifinisian variable pencarian	
						
						$FROM="`tbaleavea` INNER JOIN `tbempinfa` ON `tbaleavea`.`empid` = `tbempinfa`.`empid`";	
						
						$WHERE="(`tbaleavea`.`noletter` like '%$tfind%' or `tbaleavea`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
						$WHERE.="`tbaleavea`.`datet` like '%$tfind%' or `tbaleavea`.`during` like '%$tfind%')";

						// echo "1487 =>".$fstatus."<br/>";
						
						if (strtolower($fstatus) == "approval"){
							$WHERE.=" AND (`tbaleavea`.`approved`='c' OR `tbaleavea`.`approved2`) ";
						}else if (strtolower($fstatus) == "processed"){
							$WHERE.=" AND  (`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` IS NULL OR `tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` IS NULL)";
						}else if (strtolower($fstatus) == "canceled"){
							$WHERE.=" AND (`tbaleavea`.`approved`='u' OR `tbaleavea`.`approved`='u')";
						}
						if(!($_GET['ntf'])){
							$WHERE.=" and (`tbaleavea`.`datet` between '".$datepicker."' and '".$datepicker2."')";
						}
						
						if(strtolower(getMyCookies("keico_username")) != "everyone"){
							$WHERE.=" AND ((".$company.") AND (".$division.") AND (".$dept.")) ";
						}
						
						if($order=="id") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`empid`";
						if($order=="name") $ORDER="`tbaleavea`.`datet` DESC, `tbempinfa`.`firstname`";
						if($order=="date") $ORDER="`tbaleavea`.`datet`";
						if($order=="during") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`during`";
						
						if(!empty($ORDER)){ 
							$ORDER=" ORDER BY ".$ORDER." ".$sort;
						}else{
							$ORDER=" ORDER BY `tbaleavea`.`datet` DESC,`tbaleavea`.`empid` ASC ";
						}
						// akhir pendifinisian
						
						if(getMyCookies("keico_username")=="everyone"){//LOGIN SEBAGAI KARYAWAN
							$WHERE.=" AND (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."')";
						}
						
						$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
						`tbaleavea`.`datet`, `tbaleavea`.`leaveid`,  `tbaleavea`.`during`, `tbempinfa`.`NIK`,
						SUBSTRING(tbaleavea.descr, INSTR(tbaleavea.descr, ',' ) +1 ) AS descr,
						 `tbaleavea`.`approved`, `tbaleavea`.`tgl_input`, `tbaleavea`.`letter`, `tbaleavea`.`acc`,  `tbaleavea`.`date_acc`,  
						 `tbaleavea`.`approved2`, `tbaleavea`.`acc2`,  `tbaleavea`.`date_acc2` FROM ".$FROM." WHERE ".$WHERE.$ORDER;
						
						//echo $query;
						
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;

							// if((array_search($D['empid'],$ATT)) || (strtolower(getMyCookies("keico_username"))=="admin")){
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
												if ($type_app=="1" || $type_app=="3"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app=="2" || $type_app=="3"){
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
									<a href="?menu=tbaleavepermita.php&action=edit&id=<?php echo $D['noletter'];?>" target="_blank">
										<img src="image/edit.gif" width="20">
									</a>
									<?php
										}
									?>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['noletter'];?>
									<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
									<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								</td>
								<td width="80" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php
										echo $D['fullname'];
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php
										echo date("Y M d",strtotime($D['datet']));
									?>
									<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $D['datet'];?>"/>
								</td>
								<td width="150" align="left" style="<?php echo $border1;?>">
									<?php
										list($leaveid,$leavename)=explode(",",$D['leaveid']);
										echo $leavename;
									?>
								</td>
								<td width="200" align="left 	" style="<?php echo $border2;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
								<td width="70" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['during'];
									?>
								</td>
								<td width="70" align="center" style="<?php echo $border1;?>">
									<?php
										if (($D['letter']=="") || ($D['letter']=="c")){
											$pay="Yes";
										}else{
											$pay="No";
										}
										echo $pay;
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<strong>
										<?php
											if($D['approved']==""){
												echo "Processed";
											}else{
												if($D['approved']=="c"){
													echo "Approved";
												}elseif($D['approved']=="u"){
													if(strtolower($keico_username) == "everyone"){ 
														echo "Batal";
													} else {
														echo "Canceled";
													}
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
											 echo $D['acc'];?><br/>
											<?php 
											echo $D['date_acc'];
										}
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<strong>
									<?php
										if($D['approved2']==""){
											echo "Processed";
										}else{
											if($D['approved2']=="c"){
												echo "Approved";
											}elseif($D['approved2']=="u"){
												if(strtolower($keico_username) == "everyone"){ 
													echo "Batal";
												} else {
													echo "Canceled";
												}
											}
										}
									?>
									</strong>
								</td>
								<td width="172" align="left" style="<?php echo $border1;?>">
									<?php
										if($D['acc2']==""){
											echo "";
										}else{
											echo $D['acc2'];?><br/>
											<?php 
											echo $D['date_acc2'];
										}
									?>
								</td>
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<textarea id="txtContent" name="txtContent" style="display:none">
					</textarea>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	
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
					<!--<input type="button" class="button_add" value="     Add     " name="btn_add" onClick="window.open('<?php echo $uri; ?>?menu=tbalistleavepermita.php&&action=add','_blank')" >-->	
					<input type="button" class="button_add" value="       Add       " name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbaleavepermita.php&&action=add'">
				<?php
				}
				?>
			</td>
			<td></td><td></td><td></td><td></td>
			<td>
				<!--<input type="submit" name="Pending" id="Pending" value="     Cancel     " class="button_delete">-->
				<input type="submit" name="Pending" id="Pending" value="     Cancel     " class="button_delete" onClick="return tanyapending();">					
			</td>
			<td style="display:none">
				<?php
				if($arrmenudel[$fndmenu]<>"u"){
				?>
					<input type="submit" name="Delete" id="Delete" value="     Delete     " onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
				<?php
				}
				?>
			</td>
	<?php
		//echo "1528 ".$type_app."<br/>";
		if($type_app==1 || $type_app==2 || $type_app==3){ 
	?>
			<td></td><td></td><td></td><td></td>
			<td>
				<input type="submit" name="Approve" id="Approve" value="     Approve     "  class="button_approval">	
			</td>
			<td>
				<input type="submit" style="display:none" name="Reject" id="Reject" value="Reject" class="button_other">	
			</td>
			<!--<td>
				<input type="submit" name="Pending" id="Pending" value="     cancel     " class="button_other">	
			</td>-->
		</tr>
	</table>
		
	<?php
		}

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

	<!--<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>-->
	
	<?php 	if (strtolower($fstatus) == "canceled" || strtolower($fstatus) == "all"){ ?>
				<br/><br/>
				<p class="title_top_content">Leave Permit List Status Canceled</p>
				<table width="800" border="0" cellpadding="0" cellspacing="0">
					<tr>
						<td height="30" colspan="3">
							<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
								<thead>
									<tr bgcolor="#F3F3F3">
										<!--
										<th width="100" height="30" align="center" style="<?php echo $border1;?>">
											<strong>Action</strong>
										</th>
										-->
										<th width="44" height="30" align="center" style="<?php echo $border1;?>">
											<strong>Letter Number</strong>
										</th>
										<th width="100" align="center" style="<?php echo $border1;?>">
											<strong>USER ID</strong>
										</th>
										<th width="80" align="center" style="<?php echo $border1;?>">
											<strong>NIK</strong>
										</th>
										<th width="181" align="center" style="<?php echo $border1;?>">
											<strong>Full name</strong>
										</th>
										<th width="204" align="center" style="<?php echo $border1;?>">
											<strong>date</strong>
										</th>
										<th width="185" align="center" style="<?php echo $border1;?>">
											<strong>leave</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border2;?>">
											<strong>Descr</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border1;?>">
											<strong>Days</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border1;?>">
											<strong>Pay</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border1;?>">
											<strong>Status</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border1;?>">
											<strong>Rejected By</strong>
										</th>
										<th width="172" align="center" style="<?php echo $border1;?>">
											<strong>Rejected Date</strong>
										</th>
									</tr>
								</thead>
								<tbody>
								<?php
									
									if(strtolower(getMyCookies("keico_username")) != "everyone"){
										$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
										$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
										$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
										$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
										$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
										
									}// Pendifinisian variable pencarian	
									
									$FROM="`tbaleavea_reject` INNER JOIN `tbempinfa` ON `tbaleavea_reject`.`empid` = `tbempinfa`.`empid`";	
									
									$WHERE="(`tbaleavea_reject`.`noletter` like '%$tfind%' or `tbaleavea_reject`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
									$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
									$WHERE.="`tbaleavea_reject`.`datet` like '%$tfind%' or `tbaleavea_reject`.`during` like '%$tfind%')";

									if (strtolower($fstatus) == "canceled"){
										$WHERE.=" AND (`tbaleavea_reject`.`approved`='u' OR `tbaleavea_reject`.`approved`='u')";
									}
									if(!($_GET['ntf'])){
										$WHERE.=" and ((`tbaleavea_reject`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
									}
									if(strtolower(getMyCookies("keico_username")) != "everyone"){
										$WHERE.=" AND ((".$company.") AND (".$division.") AND (".$dept.")) ";
									}
									
									if($orderx=="id") $ORDERx="`tbaleavea_reject`.`datet` DESC, `tbaleavea_reject`.`empid`";
									if($orderx=="name") $ORDERx="`tbaleavea_reject`.`datet` DESC, `tbempinfa`.`firstname`";
									if($orderx=="date") $ORDERx="`tbaleavea_reject`.`datet`";
									if($orderx=="during") $ORDERx="`tbaleavea_reject`.`datet` DESC, `tbaleavea_reject`.`during`";
									
									if(!empty($ORDERx)){ 
										$ORDERx=" ORDER BY ".$ORDERx." ".$sort;
									}else{
										$ORDERx=" ORDER BY `tbaleavea_reject`.`datet` DESC,`tbaleavea_reject`.`empid` ASC ";
									}
									
									if(getMyCookies("keico_username")=="everyone"){//LOGIN SEBAGAI KARYAWAN
										$WHERE.=" AND (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."')";
									}
									
									$query="SELECT `tbaleavea_reject`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
									`tbaleavea_reject`.`datet`, `tbaleavea_reject`.`leaveid`,  `tbaleavea_reject`.`during`, `tbempinfa`.`NIK`,
									SUBSTRING(tbaleavea_reject.descr, INSTR(tbaleavea_reject.descr, ',' ) +1 ) AS descr,
									 `tbaleavea_reject`.`approved`, `tbaleavea_reject`.`tgl_input`, `tbaleavea_reject`.`letter`, `tbaleavea_reject`.`acc`,  `tbaleavea_reject`.`date_acc`, 
									 `tbaleavea_reject`.`rejected`, `tbaleavea_reject`.`date_reject`,
									 `tbaleavea_reject`.`approved2`, `tbaleavea_reject`.`acc2`,  `tbaleavea_reject`.`date_acc2` FROM ".$FROM." WHERE ".$WHERE.$ORDERx;
									
									//echo $query;						
									$Q=sql_query($query);
									$i=0;
									while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
										$i++;
										
								?>
										<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
											<!--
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
															if ($type_app=="1" || $type_app=="3"){ ?>
																<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
																<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
												<?php
															}else{
																echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
															}											
														}elseif($D['approved']=='' && $D['approved2']=='c'){
															if ($type_app=="2" || $type_app=="3"){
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
												?>
												<a href="?menu=tbaleavepermita.php&action=edit&id=<?php echo $D['noletter'];?>" target="_blank">
													<img src="image/edit.gif" width="20">
												</a>
											</td>
											-->
											<td  style="<?php echo $padding.';'.$border4;?>">
												<?php echo $D['noletter'];?>
												<!--<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?>"/>-->
											</td>
											<td width="100" align="center" style="<?php echo $border4;?>">
												<?php echo $D['empid'];?>
												<!--<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>-->
											</td>
											<td width="80" align="center" style="<?php echo $border4;?>">
												<?php echo $D['NIK'];?>
											</td>
											<td width="200" align="LEFT" style="<?php echo $border1;?>">
												<?php
													echo $D['fullname'];
												?>
											</td>
											<td width="100" align="left" style="<?php echo $border1;?>">
												<?php
													echo date("Y M d",strtotime($D['datet']));
												?>
												<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $D['datet'];?>"/>
											</td>
											<td width="150" align="left" style="<?php echo $border1;?>">
												<?php
													list($leaveid,$leavename)=explode(",",$D['leaveid']);
													echo $leavename;
												?>
											</td>
											<td width="200" align="left 	" style="<?php echo $border2;?>">
												<?php
													echo $D['descr'];
												?>
											</td>
											<td width="70" align="center" style="<?php echo $border1;?>">
												<?php
													echo $D['during'];
												?>
											</td>
											<td width="70" align="center" style="<?php echo $border1;?>">
												<?php
													if (($D['letter']=="") || ($D['letter']=="c")){
														$pay="Yes";
													}else{
														$pay="No";
													}
													echo $pay;
												?>
											</td>
											<td width="100" align="center" style="<?php echo $border1;?>">
												<strong>
													<?php
														if(strtolower($keico_username) == "everyone"){ 
															if(is_numeric($D['acc']) ){																	
																echo "Batal";
															} else {
																echo "ditolak";
															}
														}else{
															if(is_numeric($D['acc']) ){																	
																echo "Canceled";
															} else {
																echo "Rejected";
															}
															
														}
													?>
												</strong>
											</td>
											<td width="100" align="center" style="<?php echo $border1;?>">
												<?php
													if($D['rejected']<>""){
														echo $D['rejected'];
													}else{
														if($D['acc2']<>""){
															echo $D['acc2'];
														}else{
															echo $D['acc'];
														}
													}
												?>
											</td>
											<td width="100" align="center" style="<?php echo $border1;?>">
												<strong>
												<?php
													if($D['date_reject']<>"" && $D['date_reject']<>"0000-00-00"){
														echo $D['date_reject'];
													}else{
														if($D['date_acc2']<>"" && $D['date_acc2']<>"0000-00-00"){
															echo $D['date_acc2'];
														}else{
															echo $D['date_acc'];
														}
													}
												?>
												</strong>
											</td>
										</tr>
								<?php
										// }
									}
								?>
								</tbody>
								<textarea id="txtContent" name="txtContent" style="display:none">
								</textarea>
								<input type="hidden" name="numx" value="<?php echo $i;?>"/>
								<input type="hidden" name="countx" value="<?php echo $i;?>"/>
							</table>
						</td>
					</tr>
				</table>
	<?php	}	?>
	
</form>
</body>
</html>
