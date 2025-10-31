<?php  //header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$comp1=$companyids;
	$comp= explode(",",$companyids);
	$i=1;
	$companyids=$comp[$i];
	
	if (!empty($companyids)){$companyid=$companyids;}
	
	getSystem();
	
	$noAnnouncement=$no="AN".date("YmdHis");
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Log Training Request";
	$username=getMyCookies("keico_username");
	$get_form=getMyCookies("form");
	$BROWS=1;
	
	if(strtolower($keico_username) == "everyone"){
		$userid=getMyCookies("keico_empid");
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if(!$r) $BROWS = 0;
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '9' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		
		if($r) $APPROVED = 1;
		
		$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
		
		if($BROWS == 0) $empid=getMyCookies("keico_empid");
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if (strtolower($username)!="admin"){ //cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys,MYSQLI_ASSOC);
		$empid=$dtsec['empid'];
		
		if(getMyCookies("keico_username")=="everyone"){
			$empid=getMyCookies("keico_empid");
		}
		
		setAction();
	}   
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if ($_POST["find"]){		
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$topic=$_POST["topic"];
		$typetra=$_POST["type"];
		$location=$_POST["location"];
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];	
		$organizer=$_POST["organizer"];	
		$descr=$_POST["descr"];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}
		
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		if(intval($listn) != 0){
			for($i=0;$i<$listn;$i++){
				if($i!=0) {	$list.=","; $list2.=","; $list3.=","; $list4.=",";}
				$lists[$i]=$_POST['s1'.$i];	
				$lists2[$i]=$_POST['s2'.$i];	
				$lists3[$i]=$_POST['s3'.$i];	
				$lists4[$i]=$_POST['s4'.$i];	
				$list.=$_POST['s1'.$i]; $list2.=$_POST['s2'.$i]; $list3.=$_POST['s3'.$i]; $list4.=$_POST['s4'.$i];
			}
		}
		
		$_SESSION["emplisttra_".$keico_username]=$list;
		$_SESSION["emplisttra2_".$keico_username]=$list2;
		$_SESSION["emplisttra3_".$keico_username]=$list3;
		$_SESSION["emplisttra4_".$keico_username]=$list4;
		
		
	}else if($_POST["search"]){
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$topic=$_POST["topic"];
		$typetra=$_POST["type"];
		$location=$_POST["location"];	
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];	
		$organizer=$_POST["organizer"];	
		$descr=$_POST["descr"];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}
		
		setMyCookies("norequesttra", $norequest);
		setMyCookies("datepicker1tra", $datepicker);
		setMyCookies("datepicker2tra", $datepicker2);
		setMyCookies("topictra", $topic);
		setMyCookies("typetra", $typetra);
		setMyCookies("locationtra", $location);
		setMyCookies("purposetra1", $pur1);
		setMyCookies("purposetra2", $pur2);
		setMyCookies("trafind", $tfind);
		setMyCookies("organizertra", $organizer);
		setMyCookies("descrtra", $descr);
		setMyCookies("tralistapp", $_SESSION["emplisttra_".$keico_username]);
		setMyCookies("tralistapp2", $_SESSION["emplisttra2_".$keico_username]);
		setMyCookies("tralistapp3", $_SESSION["emplisttra3_".$keico_username]);
		setMyCookies("tralistapp4", $_SESSION["emplisttra4_".$keico_username]);
		
		echo "
			<script language='javascript'>
			window.location='tblstempinfa.php?action=finduser&callphp={$uri}__menu=tbtrarequesta.php';
			</script>
			";
	}else if(strtolower($_GET["action"])=="selectuser"){
		$empid=$_GET["empid"];
		$norequest=getMyCookies("norequesttra");
		$norequest="TRA".date("YmdHis");
		$datepicker=getMyCookies("datepicker1tra");
		$datepicker2=getMyCookies("datepicker2tra");
		$topic=getMyCookies("topictra");
		$typetra=getMyCookies("typetra");
		$location=getMyCookies("locationtra");
		$pur1=getMyCookies("purposetra1");
		$pur2=getMyCookies("purposetra2");
		$tfind=getMyCookies("trafind");	
		$organizer=getMyCookies("organizertra");
		$descr=getMyCookies("descrtra");	
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		if(getMyCookies('tralistapp')!=""){
			$lists=@explode(",", getMyCookies('tralistapp'));
		}
		
		if(getMyCookies('tralistapp2')!=""){
			$lists2=@explode(",", getMyCookies('tralistapp2'));
		}
		
		if(getMyCookies('tralistapp3')!=""){
			$lists3=@explode(",", getMyCookies('tralistapp3'));
		}
		
		if(getMyCookies('tralistapp4')!=""){
			$lists4=@explode(",", getMyCookies('tralistapp4'));
		}
		
		$_SESSION["emplisttra_".$keico_username]=getMyCookies('tralistapp');
		$_SESSION["emplisttra2_".$keico_username]=getMyCookies('tralistapp2');
		$_SESSION["emplisttra3_".$keico_username]=getMyCookies('tralistapp3');
		$_SESSION["emplisttra4_".$keico_username]=getMyCookies('tralistapp4');
		
	}else if(strtolower($_GET["action"])=="edit"){
		$norequest=$_GET["norequest"];
		$act="edit";
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		
		$empid=$r['empid'];
		$name=$r['name'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$positionid=$r['positionid'];
		$datepicker=$r['datefr'];
		$datepicker2=$r['datetl'];
		$topic=$r['topic'];
		$typetra=$r['typetra'];
		
		$location=$r['location'];
		$organizer=$r['provider'];
		$descr=$r['descr'];
		$chkshow=$r['chktraininglist'];
		$traininglist=$r['topic'];
		$hour_start=$r['hour_start'];
		$hour_end=$r['hour_end'];
		$reason=$r['reasonapproved'];
		$approved=$r['approved'];
		$approved2=$r['approved2'];
		$mentorid=$r['mentorid'];
		$pur1=$r['purpose1'];
		$pur2=$r['purpose2'];
		$daystotal=$r['days'];
		$hourtotal=$r['hour'];
		$costid=$r['cost'];
		$providerid=$r['provider'];
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		$hourBox=array();
		$textBox=array();
		$depttra=$r['dept'];
		
		for($i=1; $i <= 18; $i++){
			$hourBox[]=$r["hour" . $i];
			$textBox[]=$r["descHour" . $i];
		}
		
		if(intval(count($purposes1)) != 0){
			for($i=0;$i<count($purposes1);$i++){
				$p1[$i+1]=$purposes1[$i];
				$p2[$i+1]=$purposes2[$i];				
			}
		}
		
		$location=$r['location'];
		$lists=@explode(",", $r['attendee']);
		
		$lists2=@explode(",", $r['names']);
		$lists3=@explode(",", $r['title_attendee']);
		$lists4=@explode(",", $r['position_attendee']);
		
		$_SESSION["emplisttra_".$keico_username]=$r['attendee'];
		$_SESSION["emplisttra2_".$keico_username]=$r['names'];	
		$_SESSION["emplisttra3_".$keico_username]=$r['title_attendee'];	
		$_SESSION["emplisttra4_".$keico_username]=$r['position_attendee'];	
	}else if($_POST["save"] || $_GET["action"] == "change"){
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$positionid=$_POST["positionid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$typetra=$_POST["typetra"];
		$depttra=$_POST['depttra'];
		if (!empty($companyids)){$companyid=$companyids;} //kalo data company ada yang dipilih maka yang di ambil company yang dipiih
		
		$location=$_POST["location"];
		$descr=$_POST["descr"];
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];
		$attendee=$_SESSION["emplisttra_".$keico_username];	
		$names=$_SESSION["emplisttra2_".$keico_username];	
		$positions=$_SESSION["emplisttra3_".$keico_username];	
		$titles=$_SESSION["emplisttra4_".$keico_username];	
		$tfind=$_POST["tfind"];	
		$chkshow=$_POST['chkshow'];
		$traininglist=$_POST['traininglist'];
		$topic=$_POST['topic'];
		$hour_start=$_POST['hour_start1'].":".$_POST['hour_start2'];
		$hour_end=$_POST['hour_end1'].":".$_POST['hour_end2'];
		$reason=$_POST['reason'];		
		$mentorid=$_POST['mentorid'];
		$providerid=$_POST['providerid'];
		$typetra=$_POST['typetra'];
		$approved=$_POST['status'];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		$daystotal=$_POST['daystotal'];
		$hourtotal=$_POST['hourtotal'];
		$costid=$_POST['costid'];
		
		$S_budget_cost="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
		$Q_budget_cost=sql_query($S_budget_cost);
		$D_budget_cost=sql_fetch_array($Q_budget_cost,MYSQLI_ASSOC);
		$budget_cost=$D_budget_cost['totalbudget'];
		
		$pur1="";
		$pur2="";
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}

		if($_POST["save"]){
			$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			
			if($r){
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
					
				if ($authorized==1){
					$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
						
					$query="update `tbtrarequesta` set `datefr` = '$datepicker', `datetl` = '$datepicker2', `topic` = '$topic', `typetra` = ";
					$query.="'$typetra', `location` = '$location', `empid` = '$empid', `name` = '$name', `companyid` = '$companyid', `divisionid` = ";
					$query.="'$divisionid', `deptid` = '$deptid', `positionid` = '$positionid', `updated` = '$now', `username` = ";
					$query.="'$keico_username', `attendee` = '$attendee', `names` = '$names', `title_attendee` = '$titles', `position_attendee` = '$positions', ";
					$query.="`purpose1` = '$pur1', `purpose2` = '$pur2', `provider`='$providerid', `descr`='$descr',";
					$query.="`chktraininglist`='$chkshow',`hour_start`='$hour_start',`hour_end`='$hour_end',`reasonapproved`='$reason',`mentorid`='$mentorid', `days`='$daystotal', `hour`='$hourtotal', `cost`='$costid', `dept`='$depttra' where `norequest`='$norequest'";
					$aktif=1;
					$time1= date("d-M-y",$datepicker); //simpan kedalam pengumuman==========================================================================
					$time2= date("d-M-y",$datepicker2);
					$strtime= $datepicker." to ".$datepicker2;
					$subject= "Will Be Held ".$topic.": on >> ".$strtime." << We are expected for employees are to be able to fill the attendance data.";
					
					$hasil=sql_query($query);
				}else{
					$msg="You don't have access to update data..";//
				}
			}else{
				
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
					
				if ($authorized==1){
					$empids=$attendee;//buat simpan kedalam tabel inbox.
					
					if(!empty($empids)){
						$ats=@explode(",", $empids);
						$lines=count($ats);
						$attendee_email="";
						
						for($i=0; $i < $lines; $i++){
							$fnd="";
							
							$S_att="SELECT * FROM `tbempinfa` WHERE `empid`='".$ats[$i]."'";
							$Q_att=sql_query($S_att);
							$D_att=sql_fetch_array($Q_att,MYSQLI_ASSOC);
							$fullname_att=$D_att['firstname']." ".$D_att['midname']." ".$D_att['lastname'];
							LIST($deptid_att,$deptname_att)=explode(",",$D_att['deptid']);
							LIST($titlid_att,$titlname_att)=explode(",",$D_att['titleid']);
							$attendee_email.="<tr><td>".$ats[$i]."</td><td>".$fullname_att."</td><td>".$deptname_att."</td><td>".$titlname_att."</td></tr>";
							
							$fnd=@stristr($attendee, $ats[$i]);
							$lama=(strtotime($datepicker2) - strtotime($datepicker))/(60*60*24)+1;
							
							if (!empty($fnd)){
								$emp=$ats[$i];
								
								for($a=0; $a<$lama; $a++){
									$dateinbox=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2)+$a,substr($datepicker,0,4)));
									
									save_inbox($emp,$dateinbox,$hour_start."-".$hour_end,$datepicker2,$keico_username,'training',$i,0,$now,$keico_username,"absent",$norequest);
								}
							}
						}
					}
					
					$insSch1="";
					$insSch2="";
					
					for($j=1; $j <= 18; $j++){
						$insSch1.=", `hour". $j ."`, `descHour". $j ."`";	
						$insSch2.=", '".$hourBox[$j - 1]."', '".$textBox[$j - 1]."'";
					}
					
					if(strtolower(getMyCookies("keico_username")) == "admin"){
						$INS1=", `approved`, `approvedby`, `approveddate`";	
						$INS2=", '', '', ''";	
					}
					
					$query="insert into `tbtrarequesta` (`norequest`, `empid`, `name`,  `companyid`, `divisionid`, `deptid`, ";
					$query.="`positionid`, `datefr`, `datetl`, `topic`, `typetra`, `location`, `attendee`, `names`, `position_attendee`, ";
					$query.="`purpose1`,`purpose2`,`updated`,`username`,`provider`,`descr`,`chktraininglist`,`hour_start`,`hour_end`,`reasonapproved`,`mentorid`, `days`, `hour`, `cost`, `dept`) values ('$norequest','$empid','$name','$companyid','$divisionid','$deptid','$positionid','$datepicker','$datepicker2','$topic','$typetra','$location',";
					$query.="'$attendee', '$names', '$positions', '$pur1', '$pur2', '$now', '$keico_username', '$providerid', '$descr','$chkshow'";
					$query.=",'$hour_start','$hour_end','$reason','$mentorid', '$daystotal', '$hourtotal', '$costid', '$depttra')";
					$aktif=0;
					$time1= date("d-M-y",$datepicker); //simpan kedalam pengumuman==========================================================================
					$time2= date("d-M-y",$datepicker2);
					$strtime= $datepicker." to ".$datepicker2;
					$subject= "Will Be Held ".$topic.": on >> ".$strtime." << We are expected for employees are to be able to fill the attendance data.";
					
					$hasil=sql_query($query);
					$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					$to=$r["email"];
					$username_apv=$r['empid'];
					
					if($to==""){//antisipasi jika to email nya kosong maka ia coba cari menggunakan nama
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
						$SPV=$r['supervisor'];
						
						$S="SELECT * FROM `tbsecusernamea` WHERE `empid`=(SELECT `empid` FROM `tbempinfa` WHERE CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) LIKE '%$SPV%')";
						$Q=sql_query($S);
						$D=sql_fetch_array($Q,MYSQLI_ASSOC);
						$to=$D['ftemail'];
					}
					
					$subject="Approval – HRIS Employee Training/Leave Request"; //SUBJECT APPROVAL/SUPERVISOR
					$query="SELECT * FROM `tbnotihosta`";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					$emailfrom = $r['emailfrom'];
					$host = $r['host'];
					$port = $r['port'];
					$password=decrypt($r['password']);
					$fromhost = $r['name'];
					
					$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					$companyname=strtoupper($r["companyname"]);
					$address=str_replace(",", "\r\n", $r["address1"]);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					list($emposid,$emposname)=explode(",",$r['positionid']);
					
					$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					$type_training=$D['typetraining'];
					
					$messages ="[MBSS HRMS INFORMATION] <br/>";
					$messages .="Notice   : Employee Training Request <br/><br/>";
					
					$messages .="Form Number   : ".$norequest." <br/>";
					$messages .="Emp id   : ".$r['empid']." <br/>";
					$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
					$messages .="Position : ".$emposname." <br/><br/>";
					
					$messages .="Topic     : ".$topic." <br/>";
					$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
					$messages .="Length : ".$daystotal." Days <br/>";
					$messages .="Cost : ".$costid." <BR/>";
					$messages .="Location : ".$location." <br/>";
					$messages .="Description     	: ".$descr."  <br/>";
					$messages .="Submit Date :".$now." Hours <br/>";
					$messages .="Status : Waiting  Approval <br/><br/>";
					
					$messages .="Attendee Information <br/>";
					$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
					$messages .=$attendee_email;
					$messages .="</table>";
				
					$messages .="Please follow up this email with selected button approved or rejected in this link <a href='#'>HRIS</a><br/><br/><br/>";
					$messages .="$companyname <br/>";
					$messages .="$address <br/>";
					$messages .="DISCLAIMER <br/>";
					$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
					$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
					$messages .="received this email in error please notify the system manager. \r\n ";  
					
					if($hasil){
						sendEmail2();
						
						$messages ="[MBSS HRMS INFORMATION] <br/>";
						$messages .="Notice   : Employee Training Request <br/><br/>";
						
						$messages .="Form Number   : ".$norequest." <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Position : ".$emposname." <br/><br/>";
						
						$messages .="Topic     : ".$topic." <br/>";
						$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Length : ".$daystotal." Days <br/>";
						$messages .="Cost : ".$costid." <BR/>";
						$messages .="Location : ".$location." <br/>";
						$messages .="Description     	: ".$descr."  <br/>";
						$messages .="Submit Date :".$now." Hours <br/>";
						$messages .="Status : Waiting  Approval <br/><br/>";
						
						$messages .="Attendee Information <br/>";
						$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
						$messages .=$attendee_email;
						$messages .="</table>";
					
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
						$messages .="received this email in error please notify the system manager. \r\n ";  
						
						$pecah_attendee=explode(",",$attendee);
						
						for($t=0;$t<=count($pecah_attendee);$t++){
							$subject="Employee/User – HRIS Employee Training/Leave Notification"; //SUBJECT APPROVAL/SUPERVISOR
							$emp_attendee=$pecah_attendee[$t];
							$s_attendee="select * from `tbempinfa` WHERE `empid`='".$emp_attendee."'";
							$q_attendee=sql_query($s_attendee);
							$d_attendee=sql_fetch_array($q_attendee,MYSQLI_ASSOC);
							$to=$d_attendee['email'];
							
							sendEmail_attendee();
							
						}
						
						$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
						$Q=sql_query($S);
						$D=sql_fetch_array($Q,MYSQLI_ASSOC);
						$to=$D['notif_email'];
						$subject="2nd Supervisor – HRIS Employee Training/Leave Information"; //SUBJECT APPROVAL/SUPERVISOR
						$messages ="[MBSS HRMS INFORMATION] <br/>";
						$messages .="Notice   : Employee Training Request <br/><br/>";
						
						$messages .="Form Number   : ".$norequest." <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Position : ".$emposname." <br/><br/>";
						
						$messages .="Topic     : ".$topic." <br/>";
						$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Length : ".$daystotal." Days <br/>";
						$messages .="Cost : ".$costid." <BR/>";
						$messages .="Location : ".$location." <br/>";
						$messages .="Description     	: ".$descr."  <br/>";
						$messages .="Submit Date :".$now." Hours <br/>";
						$messages .="Status : Waiting  Approval <br/><br/>";
						
						$messages .="Attendee Information <br/>";
						$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
						$messages .=$attendee_email;
						$messages .="</table>";
					
						$messages .="Please follow up this email with selected button approved or rejected in this link <a href='#'>HRIS</a><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
						$messages .="received this email in error please notify the system manager. \r\n ";

						sendEmail_notif();
						
						
						
						$messages ="[MBSS HRMS INFORMATION] <br/>";
						$messages .="Notice   : Employee Training notification <br/><br/>";
						
						$messages .="Form Number   : ".$norequest." <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Position : ".$emposname." <br/><br/>";
						
						$messages .="Topic     : ".$topic." <br/>";
						$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Length : ".$daystotal." Days <br/>";
						$messages .="Cost : ".$costid." <BR/>";
						$messages .="Location : ".$location." <br/>";
						$messages .="Description     	: ".$descr."  <br/>";
						$messages .="Submit Date :".$now." Hours <br/>";
						$messages .="Status : Waiting  Approval <br/><br/>";
						
						$messages .="Attendee Information <br/>";
						$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
						$messages .=$attendee_email;
						$messages .="</table>";
					
						$messages .="Please follow up this email <br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
						$messages .="received this email in error please notify the system manager. \r\n ";
						
						$S="SELECT * FROM `tbsecusernamea` WHERE `grpmenuaccessa` LIKE '%HCD%'";
						$Q=sql_query($S);
						
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$to=$D['ftemail'];
							// echo $to."<br/>";
							sendEmail2();
						}
						// exit;
						
					}
					// save_annauncment($noAnnouncement,'Attention',$subject,$companyids,$datepicker,$datepicker2,$now,$keico_username);
				}else{
					$msg="You don't have access to write data..";
				}
			}
			
			if ($hasil)  {
				echo "<script type='text/javascript'>alert('Save Process Complete!');document.location.href='?menu=tbtralistrequesta.php'</script>";
				
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $norequest);
					}else{
						Log_User("Update", $hal, $norequest);
					}
					
					sql_query($query2);
						
					if(!empty($attendee)){
						$ats=@explode(",", $attendee);
						$lines=count($ats);
						
						for($i=0; $i < $lines; $i++){
							$query2="insert into `tbemptraininga` (`empid`, `topic`, `typetra`,  `provider`, `address`, ";
							$query2.="`datefr`, `datetl`, `updated`, `username`, `descr`, `idtraining`) values ('".$ats[$i]."', '$topic', '$typetra', ";
							$query2.="'$organizer', '$location', '$datepicker', '$datepicker2', '$now', '$keico_username', '$descr', '$norequest')";
							
							// sql_query($query2);
						}
					}
					$msg="Save process success..";
				}
			}else{
				if(empty($msg)){
					$msg="Save process fail..";
				}
			}	
		}
		
		if($_POST['Approve']){
			$S="SELECT * FROM `tbempinfa` WHERE `empid`='".getMyCookies("keico_empid")."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			// $approve_by=$D['firstname']." ".$D['midname']." ".$D['lastname'];
			$approve_by=getMyCookies("keico_empid");
			$query="update `tbtrarequesta` set `datefr` = '$datepicker',";
			$query.="`location` = '$location',";
			$query.="`updated` = '$now', `username` = ";
			$query.="'$keico_username', `attendee` = '$attendee', `names` = '$names', `title_attendee` = '$titles', `position_attendee` = '$positions', ";
			$query.="`purpose1` = '$pur1', `purpose2` = '$pur2', `provider`='$providerid', `descr`='$descr',";
			$query.="`chktraininglist`='$chkshow',`reasonapproved`='$reason',`mentorid`='$mentorid', `approved`='c', `approvedby`='$approve_by', `approveddate`='".date('Y-m-d')."' where `norequest`='$norequest'";
			sql_query($query);
			
			$S="SELECT * FROM `tbtrarequesta` WHERE `norequest`='$norequest'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			$date_acc1=$D['approveddate'];
			$date_acc2=$D['date_acc2'];
			
			if($date_acc1>=$date_acc2){
				$date_action=$date_acc1;
			}else{
				$date_action=$date_acc2;
			}
			
			if($D['approved2']=="c"){
				$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$old_budget=$D['totalbudget'];
				$new_budget=$old_budget - $costid;
				$date=date("Y-m-d");
				
				//Add History Training
					sql_query("INSERT INTO `tbttraininghista` (`id_training`, `date`, `prev_budget`, `current_budget`, `date_action`) VALUES ('$norequest', '$date', '$old_budget', '$new_budget', '$date_action') ");
				//
				
				//UPDATE COST BUDGET=====
					sql_query("UPDATE `tbtratypea` SET `totalbudget`='$new_budget' WHERE `idx_data`='$typetra'");
				//
				
				//ADD LOG TRAINING EMPLOYEE
					sql_query("INSERT INTO `tbemptraininga` (`empid`, `typetra`, `provider`, `address`, `datefr`, `descr`, `idtraining`, `topic`) VALUES('$empid', '$typetra', '$providerid', '$location', '$datepicker', '$descr', '$norequest', '$topic')");
				//
			}
			
			
			$subject="HRIS - Employee Training notification";

			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			// $password="Keico12345678";
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
			
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
			
			$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			$type_training=$D['typetraining'];
			
			
			
			
			
			$messages ="[HRIS HRMS INFORMATION] <br/>";
			$messages .="Notice   : Employee Training notification <br/><br/>";
			
			$messages .="Form Number   : ".$norequest." <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Position : ".$emposname." <br/><br/>";
			
			$messages .="Topic     : ".$topic." <br/>";
			$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Length : ".$daystotal." Days <br/>";
			$messages .="Cost : ".$costid." <BR/>";
			$messages .="Location : ".$location." <br/>";
			$messages .="Description     	: ".$descr."  <br/>";
			$messages .="Submit Date :".$now." Hours <br/>";
			$messages .="Status : Waiting  Approval <br/><br/>";
			
			$messages .="Please follow up this email and login by username with your Admin Account<br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
			$messages .="received this email in error please notify the system manager. \r\n ";  
			
			$S="SELECT * FROM `tbsecusernamea` WHERE `grpmenuaccessa` LIKE '%HCD%'";
			$Q=sql_query($S);
			
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$to=$D['ftemail'];
				// echo $to."<br/>";
				sendEmail2();
			}
			// exit;
			/*KIRIM EMAIL KE ATTENDEE===============================================================================================================*/
			$messages ="[HRIS HRMS INFORMATION] <br/>";
			$messages .="Notice   : Employee Training Request <br/><br/>";
			
			$messages .="Form Number   : ".$norequest." <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Position : ".$emposname." <br/><br/>";
			
			$messages .="Topic     : ".$topic." <br/>";
			$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Length : ".$daystotal." Days <br/>";
			$messages .="Cost : ".$costid." <BR/>";
			$messages .="Location : ".$location." <br/>";
			$messages .="Description     	: ".$descr."  <br/>";
			$messages .="Submit Date :".$now." Hours <br/>";
			$messages .="Status : Waiting  Approval <br/><br/>";
			
			$messages .="Attendee Information <br/>";
			$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
			$messages .=$attendee_email;
			$messages .="</table>";
		
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
			$messages .="received this email in error please notify the system manager. \r\n ";  
			
			$pecah_attendee=explode(",",$attendee);
			
			for($t=0;$t<=count($pecah_attendee);$t++){
				$emp_attendee=$pecah_attendee[$t];
				$s_attendee="select * from `tbempinfa` WHERE `empid`='".$emp_attendee."'";
				$q_attendee=sql_query($s_attendee);
				$d_attendee=sql_fetch_array($q_attendee,MYSQLI_ASSOC);
				$to=$d_attendee['email'];
				
				sendEmail_attendee();
			}
			// =======================================================================================================================================================
			
			echo "<script type='text/javascript'>alert('Approve Process Complete!');document.location.href='?menu=tbtralistrequesta.php'</script>";
		}
		
		if($_POST['Verivikasi']){
			$query="update `tbtrarequesta` set `datefr` = '$datepicker',";
			$query.="`location` = '$location',";
			$query.="`updated` = '$now', `username` = ";
			$query.="'$keico_username', `attendee` = '$attendee', `names` = '$names', `title_attendee` = '$titles', `position_attendee` = '$positions', ";
			$query.="`purpose1` = '$pur1', `purpose2` = '$pur2', `provider`='$providerid', `descr`='$descr',";
			$query.="`chktraininglist`='$chkshow',`reasonapproved`='$reason',`mentorid`='$mentorid', `approved2`='c', `acc2`='".getMyCookies("keico_username")."', `date_acc2`='".date('Y-m-d')."' where `norequest`='$norequest'";
			
			$S="SELECT * FROM `tbtrarequesta` WHERE `norequest`='$norequest'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			$date_acc1=$D['approveddate'];
			$date_acc2=$D['date_acc2'];
			
			if($date_acc1>=$date_acc2){
				$date_action=$date_acc1;
			}else{
				$date_action=$date_acc2;
			}
			
			if($D['approved']=="c"){
				$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,MYSQLI_ASSOC);
				$old_budget=$D['totalbudget'];
				$new_budget=$old_budget - $costid;
				$date=date("Y-m-d");
				
				//Add History Training
					sql_query("INSERT INTO `tbttraininghista` (`id_training`, `date`, `prev_budget`, `current_budget`, `date_action`) VALUES ('$norequest', '$date', '$old_budget', '$new_budget', '$date_action') ");
				//
				
				//UPDATE COST BUDGET=====
					sql_query("UPDATE `tbtratypea` SET `totalbudget`='$new_budget' WHERE `idx_data`='$typetra'");
				//
				
				//ADD LOG TRAINING EMPLOYEE
					sql_query("INSERT INTO `tbemptraininga` (`empid`, `typetra`, `provider`, `address`, `datefr`, `descr`, `idtraining`, `topic`) VALUES('$empid', '$typetra', '$providerid', '$location', '$datepicker', '$descr', '$norequest', '$topic')");
				//
			}
			
			sql_query($query);
			
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$to=$r["email"];
			
			$subject="[KEICO HRMS] Leave - Please Follow Up This Email";

			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
			
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
			
			$S="SELECT * FROM `tbtratypea` WHERE `idx_data`='$typetra'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,MYSQLI_ASSOC);
			$type_training=$D['typetraining'];
			
			$messages ="[KEICO HRMS INFORMATION] <br/>";
			$messages .="Notice   : Employee Training notification <br/><br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Start Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Days :".$daystotal." Days <br/>";
			$messages .="Hour :".$hourtotal." Hours <br/>";
			$messages .="Cost :".$costid." <BR/>";
			$messages .="Status : Verification Completed";
			$messages .="Training Type     	: ".$type_training."  <br/>";
			$messages .="Description     	: ".$descr."  <br/>";
			$messages .="Please follow up this email <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
			$messages .="received this email in error please notify the system manager. \r\n ";  
			
			
			sendemail2();
			
			/*KIRIM EMAIL KE ATTENDEE===============================================================================================================*/
			$messages ="[MBSS HRMS INFORMATION] <br/>";
			$messages .="Notice   : Employee Training Request <br/><br/>";
			
			$messages .="Form Number   : ".$norequest." <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Position : ".$emposname." <br/><br/>";
			
			$messages .="Topic     : ".$topic." <br/>";
			$messages .="Training Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Length : ".$daystotal." Days <br/>";
			$messages .="Cost : ".$costid." <BR/>";
			$messages .="Location : ".$location." <br/>";
			$messages .="Description     	: ".$descr."  <br/>";
			$messages .="Submit Date :".$now." Hours <br/>";
			$messages .="Status : Waiting  Approval <br/><br/>";
			
			$messages .="Attendee Information <br/>";
			$messages .="<table border='1'><tr><td>Employee ID</td><td>Name</td><td>Department</td><td>Title</td><tr/>";
			$messages .=$attendee_email;
			$messages .="</table>";
		
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
			$messages .="received this email in error please notify the system manager. \r\n ";  
			
			$pecah_attendee=explode(",",$attendee);
			for($t=0;$t<=count($pecah_attendee);$t++){
				$emp_attendee=$pecah_attendee[$t];
				$s_attendee="select * from `tbempinfa` WHERE `empid`='".$emp_attendee."'";
				$q_attendee=sql_query($s_attendee);
				$d_attendee=sql_fetch_array($q_attendee,MYSQLI_ASSOC);
				$to=$d_attendee['email'];
				
				sendEmail_attendee();
				
			}
			// =======================================================================================================================================================
			
			echo "<script type='text/javascript'>alert('Verivication Process Complete!');document.location.href='?menu=tbtralistrequesta.php'</script>";	
		}
		
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		$lists=@explode(",", $_SESSION["emplisttra_".$keico_username]);
		$lists2=@explode(",", $_SESSION["emplisttra2_".$keico_username]);
		$lists3=@explode(",", $_SESSION["emplisttra3_".$keico_username]);
		$lists4=@explode(",", $_SESSION["emplisttra4_".$keico_username]);
	}else{
		$norequest="TRA".date("YmdHis");
		$_SESSION["emplisttra_".$keico_username]="";
		$_SESSION["emplisttra2_".$keico_username]="";
		$_SESSION["emplisttra3_".$keico_username]="";
		$_SESSION["emplisttra4_".$keico_username]="";
	}
	
	function setAction(){
		global $requestid;global $empid;global $name_rq;global $company_rq;global $division_rq;global $dept_rq;
		global $title_rq;global $position_rq;
		
		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name_rq=$row['firstname'];
		$name_rq.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name_rq.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company_rq=$row['companyid'];
		$position_rq=$row['positionid'];
		
		if(strtolower($position_rq) == "001,director"){
			$division_rq="===All Branch===";
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "002,head division"){
			$division_rq=$row['divisionid'];
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "003,head department"){
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq="===All Branch===";
		}else{
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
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

		$mail->Subject = 'HRIS Employee Training Request';
		$mail->Body    = $messages;
		$mail->AltBody = 'HRIS Employee Training Request';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  
		
		if(!$mail->Send()) {
		   // echo 'Message could not be sent :'.$to.'<br>';
		   // echo 'Mailer Error: ' . $mail->ErrorInfo;
		   // exit;
		}//echo "730 =>".$to."<br/>";
		// echo 'Message has been sent to :'.$to.'<br>';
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

		$mail->Subject = 'HRIS Employee Training Information ';
		$mail->Body    = $messages;
		$mail->AltBody = 'HRIS Employee Training Information ';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		
		   /*echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;*/
		}
		// echo 'Message has been sent to :'.$to.'<br>';
	}
	
	function sendEmail_attendee(){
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

		$mail->Subject = 'HRIS Employee Training Notification ';
		$mail->Body    = $messages;
		$mail->AltBody = 'HRIS Employee Training Notification ';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		
		   // echo 'Message could not be sent :'.$to.'<br>';
		   // echo 'Mailer Error: ' . $mail->ErrorInfo;
		   // exit;
		}
		// echo 'Message has been sent to :'.$to.'<br>';
	}


	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	
	if(empty($name)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}
	
	if(empty($companyid)){ $company=@explode(",", $r['companyid']); $companyid=$company[1];}
	if(empty($divisionid)){ $division=@explode(",", $r['divisionid']); $divisionid=$division[1];}
	if(empty($deptid)){ $dept=@explode(",", $r['deptid']); $deptid=$dept[1];}
	if(empty($positionid)){ $position=@explode(",", $r['positionid']); $positionid=$position[1];}
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y")));
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 3, date("Y")));
	
	
	/*if(strtolower($keico_username)=="everyone"){
		$userid=getMyCookies("keico_empid");
		// echo "User Id =>".$userid."<br/>"; 
		$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		if($r) $APPROVE = 1;
	}*/
	
	
	if(strtolower($keico_username) != "everyone"){
		if(strtolower($keico_username)<>"admin"){
			$VERIVIKASI=1;
		}
	}else{
        $userid=getMyCookies("keico_empid");

        $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql,MYSQLI_ASSOC);
        if($r) $APPROVE = 1;
	}
	
			
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Training -> Request Training</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			var isdrag=false;
			var x,y;
			var dobj;
			var ie=document.all;
			var nn6=document.getElementById&&!document.all;
			
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			});

			function cekDate(varID, varID2){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var el2= document.getElementById(varID2);
				var M= el.value.match(re);
				var M2= el2.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				if(!M2){alert('Date not valid..'); return false;}
				return compareDate("datepicker", "datepicker2");
			}
			
			function compareDate(varID, varID2){
				if(document.getElementById(varID).value > document.getElementById(varID2).value){
					alert('Cek date from and date until..'); 
					return false;
				}
			}
			
			function tanyadel(){
				var empid=document.getElementById("empid").value.replace(" ","");
		  
				if (empid!=""){
					if(confirm("Do yo want delete data ?")){
						return true;
					}else{
						return false;
					}
				}else{
					return false;
				}
			}
			
			function tanyasave(){
				var a=document.getElementById("empid").value.replace(" ","");
				var b=document.getElementById("topic").value.replace(" ","");
				var c=document.getElementById("type").value.replace(" ","");
				var d=document.getElementById("hour_start").value.replace(" ","");
				var e=document.getElementById("hour_end").value.replace(" ","");
				var f=document.getElementById("location").value.replace(" ","");
				
				if(a=="" || b=="" || c=="" || d=="" || e=="" || f==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2");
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

			function EmpListTRA(varID, varValue, varAction){
				var varIDS = document.getElementById(varID);
				var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action="+varAction;
				
				var XMLHttpRequestObject = false;
					
				if (window.XMLHttpRequest) {
					XMLHttpRequestObject = new XMLHttpRequest();
				} else if (window.ActiveXObject) {
					XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
				}
					
				if(XMLHttpRequestObject) {
					XMLHttpRequestObject.open("GET", dataSource);
					XMLHttpRequestObject.onreadystatechange = function()
					{
						if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
							varIDS.innerHTML=XMLHttpRequestObject.responseText;
						}
					}
					
					XMLHttpRequestObject.send(null);
				}
			}
			
			function movemouse(e)
			{
			  if (isdrag)
			  {
				dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
				dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
				return false;
			  }
			}//
			
			function selectmouse(e){
			  var fobj       = nn6 ? e.target : event.srcElement;
			  var topelement = nn6 ? "HTML" : "BODY";
			
			  while (fobj.tagName != topelement && fobj.className != "dragme")
			  {
				fobj = nn6 ? fobj.parentNode : fobj.parentElement;
			  }
			
			  if (fobj.className=="dragme")
			  {
				isdrag = true;
				dobj = document.getElementById("controlFrm");
				tx = parseInt(dobj.style.left+0);
				ty = parseInt(dobj.style.top+0);
				x = nn6 ? e.clientX : event.clientX;
				y = nn6 ? e.clientY : event.clientY;
				document.onmousemove=movemouse;
				return false;
			  }
			}
			
			function hideList(){
				$("#controlFrm").hide("slow");	
			}
			
			function viewList(){
				document.getElementById("controlFrm").style.visibility="visible";
				$("#controlFrm").show("slow");	
			}
			
			document.onmousedown=selectmouse;
			document.onmouseup=new Function("isdrag=false");
			
			function show_sel(a){
			  var selected = "";
			  for (var i=0; i<a.options.length; i++){
				if (a.options[i].selected){
				  selected += a.options[i].text + "\n"; 
				}
			  }
			  document.getElementById("ta").value = selected;
			}
			function show_sel2(a){
			  var selected = "";
			  for (var i=0; i<a.options.length; i++){
				if (a.options[i].selected){
				  selected += a.options[i].text +  ","; 
				}
			  }
			  document.getElementById("ta2").value = selected;
			}
			
			
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="block";
				wait.top="75px";
				content.display="none";
				container.display="none";
			}
			
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="none";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
			
			function cek_over_budget(){
				var cost_budget = parseInt($("#budget_cost").val());
				var costid = parseInt($("#costid").val());
				var costid2= $("#costid").val();
				var subcost= costid2.substr(0, 1);
				
				if(costid > cost_budget){
					alert('Over Limit Budget');
					$("#costid").val('');
				}
				
				//alert(subcost);
				if(subcost=="0"){
					alert('Cost Invalid');
					$("#costid").val('');
				}
			}
		</script>
<style>
	th{background:#328aa4 url(tr_back.gif) repeat-x;color:#FFFFFF;}
</style>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Request</p>
<form action="<?php echo $uri; ?>?menu=tbtrarequesta.php&action=change" method="post" name="frmTRA">  
<div id="container">  
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<table width="846" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" class="title_in_box1">Sorting Method</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td height="27" valign="top" style="padding:0"><table width="100%" border="0" cellspacing="2" cellpadding="2">
					<tr>
					  <td width="140" height="28"><strong>Request Number</strong></td>
					  <td width="688"><input name="norequest" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="norequest" size="34" readonly  value="<?php echo $norequest;?>"></td>
					</tr>
					<tr>
						<?php
						//$username="admin";
						?>
					  <td height="27"><strong>Employee ID</strong></td>
					  <td><input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" size="22" readonly  value="<?php echo $empid;?>">
						<?php
							// echo $username;
							if ((getMyCookies("keico_username")<>"everyone") && ($act<>"edit")){
								// if((strtolower($username)=="admin") || (getMyCookies("keico_empid")==$empid && $act=-"edit")){
						?>	
								<input type="button" name="searchemp" id="search" value="search" onClick="showFind()"> 
						<?php 
								// }
							}
						?>
						<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
					</tr>
					<tr>
						<td height="27"><strong>Name</strong></td>
						<td><input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly  value="<?php echo $name;?>"></td>
					</tr>
					<tr>
						<td height="27"><strong>Company</strong></td>
						<td><input name="companyid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="companyid" size="34" readonly  value="<?php echo $companyid;?>"></td>
					</tr>
					<tr>
						<td height="27"><strong>Division</strong></td>
						<td><input name="divisionid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="divisionid" size="34" readonly  value="<?php echo $divisionid;?>"></td>
					</tr>
					<tr>
						<td height="27"><strong>Department</strong></td>
						<td><input name="deptid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="deptid" size="34" readonly  value="<?php echo $deptid;?>"></td>
					</tr>
					<!--<tr>
					  <td height="27"><strong>Title</strong></td>
					  <td><input name="titleid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="titleid" size="34" readonly value="<?php echo $titleid;?>"></td>
					</tr>-->
					<tr>
						<td height="27"><strong>Position</strong></td>
						<td><input name="positionid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="positionid" size="34" readonly  value="<?php echo $positionid;?>"></td>
					</tr>
					<tr>
						<td height="27"><strong>Budget</strong></td>
						<td>
							<?php
							if(($APPROVE==1 && $act=="edit") || ($VERIVIKASI==1 && $act=="edit")){
								$query="select * from `tbtratypea` where `idx_data`='$typetra' AND '".date('Y-m-d')."' between `startdate` and `enddate` ";
								// echo "849 =>".$query."<br/>";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
							?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $r['typetraining'];?>" readonly="readonly"/>
								<input type="hidden" name="typetra" value="<?php echo $typetra;?>" readonly="readonly"/>
								
							<?php
							}else{
							?>
								<select name="typetra" id="typetra" <?php echo $styletype;?> onchange='this.form.submit();'>
									<option value=""> ===Select One=== </option>
										<?php
										// if(getMyCookies("keico_username")=="everyone"){
											// $query="select * from `tbtratypea` where '".date('Y-m-d')."' between `startdate` and `enddate` AND `status_type`='1'";
										// }else{
											$query="select * from `tbtratypea` where '".date('Y-m-d')."' between `startdate` and `enddate`";
										// }
										if(strtolower($keico_username)<>"admin"){
											if(strtolower($keico_username)=="everyone"){
												$every_empid=getMyCookies("keico_empid");
												$S_ev="select * from `tbempinfa` WHERE `empid`='$every_empid'";
												$Q_ev=sql_query($S_ev);
												$D_ev=sql_fetch_array($Q_ev,MYSQLI_ASSOC);
												LIST($ev_deptid,$ev_deptname)=explode(",",$D_ev['deptid']);
												
												if(strtolower($ev_deptname)=="human capital"){
													$query.=" AND ((`typetraining` LIKE '%$ev_deptname%') OR (`typetraining` LIKE '%general%') OR (`typetraining` LIKE '%mandatory%'))";
												}else{
													$query.=" AND `typetraining` LIKE '%$ev_deptname%'";
												}
											}else{
												// echo "1488 =>".getMyCookies("keico_empid")."<br/>";
												$every_empid=getMyCookies("keico_empid");
												$S_ev="select * from `tbempinfa` WHERE `empid`='$every_empid'";
												$Q_ev=sql_query($S_ev);
												$D_ev=sql_fetch_array($Q_ev,MYSQLI_ASSOC);
												LIST($ev_deptid,$ev_deptname)=explode(",",$D_ev['deptid']);
												
												if(strtolower($ev_deptname)=="human capital"){
													$query.=" AND ((`typetraining` LIKE '%$ev_deptname%') OR (`typetraining` LIKE '%general%') OR (`typetraining` LIKE '%mandatory%'))";
												}else{
													$query.=" AND `typetraining` LIKE '%$ev_deptname%'";
												}
											}
										}
										
										
										$mysql=sql_query($query);
										while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
											$tptra=$r['idx_data'];
											$ya=(strtolower($tptra)==strtolower($typetra))?"selected":"";
											echo "<option value=\"".$r['idx_data']."\" $ya> ".$r['typetraining']."</option>";
										}
										?>
								</select>
								<input type="hidden" name="budget_cost" value="<?php echo $budget_cost;?>" id="budget_cost"/>
							<?php
							}
							?>
						<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
					</tr>
					<?php
					/*if (((isset($_POST['typetra'])) && ($_POST['typetra'] != "")) || $APPROVE==1 || $VERIVIKASI==1 || $act=="edit"){ // checks if a course is selected
						$sql = "SELECT * from tbtratypea where idx_data='$typetra' and '".date('Y-m-d')."' between `startdate` and `enddate`";
						$mysql=sql_query($sql);
						$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			
						if ($r['listdept']<>''){
							$myArray = explode(',', $r['listdept']);
				
							if (count($myArray)>0){ 
					?>
								<tr>
									<td height="27"><strong>For Department</strong></td>
									<td>
										<select name="depttra" id="depttra" onchange='this.form.submit();'>
											<option value="*">*</option>
							<?php 
							}
				
											$S="SELECT * FROM `tbtdepta` order by deptname";
											$Q=sql_query($S);
											$i=0;
											$listarrdept='';
							
											while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){						
												foreach($myArray as $my_Array){ 
													$ceklist="";
													if (strtolower($my_Array)==strtolower($D['deptid'])){
														$ceklist="masuk";
														break;
													}
												} 
												$hasilselect='';
												
												if ($ceklist<>''){
													if ($listarrdept!=''){
														$listarrdept.="=>";
													}
													$listarrdept.=$D['deptid'].",".$D['deptname'];
													
													if ($depttra==$D['deptid'].",".$D['deptname']){
														$hasilselect="selected='selected'";
													}
													$showc=$D['deptid'].",".$D['deptname'];
													echo "<option value='$showc' $hasilselect>$D[deptname]</option> ";}
											}
						}
						?>
										</select>
									</td>
								</tr>
			<?php 
				}*/
			?>

		<!--<tr>
			<td></td>
			<td>
				<textarea style="width:250px" id="topic" name="topic" readonly>
					<?php	
					if(isset($_POST['traininglist'])){						
						echo $_POST['traininglist'];
					}elseif($_GET['action']=="edit"){
						echo $traininglist;
					}else{
						echo $traininglist;
					}
					?>
				</textarea>
			</td>
		</tr>-->
        <tr>
          <td height="27"><strong>Start Date</strong></td>
          <td>
			<input  type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="vertical-align:top;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong></td>
		</tr>
		<tr>
			<td height="27"><strong>Topic/Module</strong></td>
			<td>
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="topic" id="topic" value="<?php echo $topic;?>" size="50" />
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Days Total</strong></td>
			<td>
				<input name="daystotal" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="daystotal" size="5" value="<?php echo $daystotal;?>">Days
			</td>
        </tr>
		
		<tr>
          <td height="27"><strong>Hour Total</strong></td>
          <td>
			<input name="hourtotal" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="hourtotal" size="5" value="<?php echo $hourtotal;?>">Hours / Day</td>
        </tr>
        
        <tr>
          <td height="27"><strong>Cost (Rp.)</strong></td>
			<td>
				<input name="costid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="costid" size="20" value="<?php echo $costid;?>" onKeyUp="cek_over_budget()" onClick="cek_over_budget()">
			</td>
        </tr>
        <tr>
			<td height="27"><strong>Trainer</strong></td>
			<td>
				<textarea name="mentorid" cols="30" rows="3" id="mentorid" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px;"><?php echo $mentorid;?></textarea>
				<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
        </tr>
        <tr>
          <td height="28" valign="top" style="padding-top:5px;"><strong>Location</strong></td>
          <td style="padding-top:3px;">
			<textarea name="location" cols="30" rows="3" id="location" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px;"><?php echo $location;?></textarea>
			 <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
        </tr>
        <tr>
          <td height="27"><strong>Training Provider</strong></td>
          <td><textarea name="providerid" cols="30" rows="3" id="providerid" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px;"><?php echo $providerid;?></textarea>
			 <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
			<td height="27" valign="top" style="padding-top:5px;"><strong>Description</strong></td>
			<td style="padding-top:3px;"><textarea name="descr" cols="30" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"><?php echo $descr;?></textarea>
				<span style="padding-top:5px;visibility:hidden">Status
				  <input type="radio" name="status" id="radio3" value="0"  <?php if ($approved=="0") echo "checked";?>>
				  Pending
				  <input type="radio" name="status" id="radio2" value="1" <?php if ($approved=="1") echo "checked";?>>
				  Rejected
				  <input type="radio" name="status" id="radio" value="2" <?php if ($approved=="2") echo "checked";?>>
				  Approved Reason
				  <textarea name="reason" cols="5" rows="2" id="reason"><?php echo $reason;?></textarea>
				  </span></td>
        </tr>
        
        </table></td>
      </tr>
    <tr>
      <td height="10"></td>
    </tr>    
       
    <tr>
    	<td>
        	<style type="text/css">
				*{font-family: arial; font-size: 11px;}
				.box{
					height: 30px; line-height: 30px; font-weight: bold; font-size: 14px; 
					text-align: center; background: #F3FDAC;
				}
				.box1{width:200px; height:75px;}
				.box2{
					width:200px; height:24px; border-bottom: 1px solid #CCC; 
					text-align: center; font-family: arial; font-size: 11px;
					line-height: 24px; background: #EFF5F5; cursor: pointer;
				}
				.box3{width:194px; max-width:200px; height:44px; max-height:50px; padding: 3px;}
			</style>
			<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
			<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
			<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
			<script type="text/javascript" src="common/script/select2.full.min.js"></script>
			<script type="text/javascript">
				$(document).ready( function () {
					$('#myTable').DataTable({
						"paging": false,
						initComplete: function () {
							this.api().columns().every( function () {
								var column = this;
								var select = $('<select><option value="">Filter By '+$(column.footer()).html()+'</option></select>')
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
				} );
				
				function showCombo(id){
					if($("#comboBox").css("display") == "none"){
						var value=(parseInt(id.replace("hourBox", "")) + 5).toString();
						var splits=value.split(":", 1);
						var hour=parseInt(splits[0]) - 1;
						var hourA=(parseInt(splits[0]) - 1) + 0.25;
						var hourB=parseInt(splits[0]) + (1 - 0.25);
						
						var node=document.getElementById("comboBox");
						
						while (node.firstChild) {
							 node.removeChild(node.firstChild);
						}
						
						var h=0;
						
						for(i=hourA; i <= hourB; i+=0.25){ 
							h++;
							
							var text=i.toString();
							
							var splits2=text.split(".", 2);
							var hour2=splits2[0];
							var minute2=parseFloat("0." + splits2[1]) * 60;
							minute2=minute2.toString();
							
							if(hour2.length == 1)
								var newH="0" + hour2;
							else
								var newH=hour2;
							
							if(minute2.length == 1)
								var newM="0" + minute2;
							else
								var newM=minute2;
								
							text=newH + ":" + newM;
							var element=document.createElement("div");	
							element.id="optionBox" + h;					
							element.appendChild(document.createTextNode(text)); 
							node.appendChild(element);
							
							var onClick="document.getElementById('" + id + "').value='" + text + "';";
							onClick+="document.getElementById('comboBox').style.display='none';";
							
							$("#" + element.id).css({border: "1px solid #666", background: "#FFF", padding: "3px"});
							$("#" + element.id).attr("onMouseOver", "this.style.backgroundColor='#FFFFCC'; this.style.cursor='pointer';");
							$("#" + element.id).attr("onMouseOut", "this.style.backgroundColor='#FFF';");
							$("#" + element.id).attr("onClick", onClick);
						}
						
						node.style.display="block";
						rePostBox(id);
					} else {
						closeBox();	
					}
				}
				
				function rePostBox(id){
					var h=$("#" + id).height();
					var t=$("#" + id).offset().top;
					var l=$("#" + id).offset().left - 62;
					
					$("#comboBox").css({top: (h + t), left: l});
				}
				
				function closeBox(){
					$("#comboBox").css("display", "none");
				}
				
				function ajax_change(){
					var deptfilter=$("#deptFilter").val();
					
					alert(deptfilter);
					// var value = editor.getData();
					
					$.ajax({
						type:"POST",
						url:"training.php?menu=tbtrarequesta.php",
						data:"deptfilter="+deptfilter
					});
				}
				
				function tes(){
					var count = document.getElementById('count').value;
					
					// count =15;
					// alert('Tes');
					// alert($("#chk1").prop("checked"));
					for(A=1;A<=count;A++){	//
						// var check = document.getElementById("chk" + A).checked;
						var check = $("#chk" + A).prop("checked");
						// alert(check);
						
						
						if(check==true){
							var varIDS = "listtraining";
							var varValue = document.getElementById("chk" + A).value;
							var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action=add";
							var XMLHttpRequestObject = false;
							
							if (window.XMLHttpRequest) {//
								XMLHttpRequestObject = new XMLHttpRequest();
							} else if (window.ActiveXObject) {
								XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
							}
								
							if(XMLHttpRequestObject) {
								XMLHttpRequestObject.open("GET", dataSource);
								XMLHttpRequestObject.onreadystatechange = function()
								{
									if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
										// varIDS.innerHTML=XMLHttpRequestObject.responseText;
										document.getElementById('listtraining').innerHTML=XMLHttpRequestObject.responseText;
									}
								}
								XMLHttpRequestObject.send(null);
							}
						}
					}
				}
				
				function checkAll(varObj, varCount){
					// alert(varCount);
					for (i=1;i<=varCount;i++){
						var box=document.getElementById(varObj+i);
						// alert(box);
						if (box != null){
							document.getElementById(varObj+i).checked = true;
							// if(varObj != "active") checkAuto(i); else parentClick(i);
						}
					}
				}

				function uncheckAll(varObj, varCount){
					for (i=1;i<=varCount;i++){
						var box=document.getElementById(varObj+i);
						if (box != null){		
							document.getElementById(varObj+i).checked = false;	
							// if(varObj != "active") checkAuto(i); else parentClick(i);
						}
					}
				}
			</script>
			<div id="comboBox" style="display: none; width: 165px; position: absolute;"></div>
        </td>
    </tr>
    <tr>
		<td height="5"></td>
    </tr>
	<tr>
		<td height="30" class="title_in_box2">Attendee Information</td>
    </tr>
    <tr>
		<td height="5"></td>
    </tr>
    <tr>
		<td height="27" valign="top" style="padding:0; padding-left:20px;">
			<a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Attendee</strong></a>
			<br /><br />
			<div style="max-height:500px; overflow:auto" id="listtraining">
				<table width="600" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
					<tr bgcolor="#F3F3F3">
						<th width="111" height="25" style="padding: 5px; font-size: 10px;">Employee  ID</th>
						<th width="195" style="padding: 5px; font-size: 10px;">Name</th>
						<th width="173" style="padding: 5px; font-size: 10px;">Department</th>
						<th width="241" style="padding: 5px; font-size: 10px;">Position</th>
						<th width="36" style="padding: 5px; font-size: 10px;">&nbsp;</th>
					</tr>
					<?php
						for($i=0;$i<count($lists);$i++){
							$s1[$i]=$lists[$i];
							$s2[$i]=$lists2[$i];
							$s3[$i]=$lists3[$i];
							$s4[$i]=$lists4[$i];
							
							$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
							
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
							
							if(empty($s2)){	
								$s2[$i]=$r['firstname'];
								$s2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
								$s2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
							}						
								
							if(empty($s3[$i])){ $dep=@explode(",", $r['deptid']); $s3[$i]=$dep[1];}
							//if(empty($s4[$i])){ $ttl=@explode(",", $r['titleid']); $s4[$i]=$ttl[1];}
						}
				
						if(!empty($_SESSION["emplisttra_".$keico_username])){			
							for($i=0;$i<count($lists);$i++){
							?>
								<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
									<td height="25"style="padding:0"><input name="s1<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s1<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s1[$i];?>"></td>
									<td style="padding:0"><input name="s2<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s2<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s2[$i];?>"></td>
									<td style="padding:0"><input name="s3<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s3<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s3[$i];?>"></td>
									<td style="padding:0"><input name="s4<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s4<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s4[$i];?>"></td>
									<td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
								</tr>
							<?php		
							}
						}
					?>
				</table>
				<input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
			</div>
		</td>
    </tr>
    <div style="clear:both; height:10px;"></div>
		<?php 
			$query="select * from `tbtrapurposea` where `tracode`='$tracode' order by `noid`";
			$mysql=sql_query($query);
			$num=sql_num_rows($mysql);		
			
			if($num > 0){
		?>
				<tr>
					<td height="20"></td>
				</tr>
				<tr>
					<td height="30" class="title_in_box2">Request Purpose</td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>   
				<tr>
				  <td>
					<tr>
						<td colspan="2" valign="top" style="padding:0; padding-left:10px;">
							<table width="100%" border="0" cellspacing="0" cellpadding="0">
								<?php
									/*if(!empty($pur1)){
										for($n=0;$n<count($purposes1);$n++){
											$p1[$n]=$purposes1[$n];
											$p2[$n]=$purposes2[$n];
										}
									}else{*/
									$n=0;
									while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
										$p1[$n]=$r['purpose'];
										$p2[$n]="";
										$n++;
									}
									//}
									
									$num=$n;
									
									for($n=0;$n<$num;$n++){
								?>
										<tr>
											<td width="5%" valign="top" style="padding:0"><?php echo $n + 1;?></td>
											<td width="95%" style="padding:0"><textarea name="purpose1<?php echo $n;?>" rows="2" readonly style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:95%;"><?php echo $p1[$n];?></textarea></td>
										</tr>
										<tr>
											<td style="padding:0">&nbsp;</td>
											<td style="padding:0"><textarea name="purpose2<?php echo $n;?>" rows="2" style="width:95%;" onKeyPress="return NotCharSpecial(event)"><?php echo $p2[$n];?></textarea></td>
										</tr>
								<?php
									}
								?>
								<input name="purn" type="hidden" value="<?php echo $n;?>">
							</table>
						</td>
					</tr>
				  </td>
				</tr>
			<?php
			}
			?>
			<tr>
				<td height="5"></td>
			</tr>
		</table>
	</div>
	<div style="clear:both; height:10px;"></div>
	<div style="border:1px solid #CCC; width:850px; overflow:hidden">
		<table width="846" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" class="title_in_box2"></td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td class="asADS">
					<span style="padding:0">
						<?php
							// if((strtolower($username)<>"everyone")){
								// if($approved<>"c" && $approved2<>"c"){
								// if(($APPROVE<>1 && $VERIVIKASI<>1) || ($act<>"edit")){
								// echo "1967 =>".$fnmu."<br/>";
								if($fnmu=='c'){ 
						?>
									<input type="submit" name="save" id="save" value="Save" onClick="return tanyasave();" class="button_add">
						<?php
								}
								// }
							// }
						?>
						<input type="button" name="back" id="back" value="Back" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_other">
						<?php
							if($APPROVE==1 && $act=="edit" && ($empid<>getMyCookies("keico_empid"))){
						?>
								<input type="submit" name="Approve" id="Approve" value="Approve" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_delete">
						<?PHP
							}
							
							IF($VERIVIKASI==1 && $act=="edit"){
						?>
								<input type="submit" name="Verivikasi" id="Verivikasi" value="Verification" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_delete">
						<?PHP
							}
						?>
					</span>
					
					<?php 
						if(!empty($msg)){
							echo "&nbsp;&nbsp;&nbsp;$msg";
						}
					?>
					<span style="color:#F00000;font-weight:bold"><br /><br />
						&nbsp;&nbsp;&nbsp;* = Required <br/>
						<?php
						if($approved=="c" && $approved2=="c"){
							// echo "Note! : Approval has been complete, Cannot Save!";
						}
						?>
					</span>
				</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
		</table>
	</div>
</div>




<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:1060px; height:420px; top:450px; left:10px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.3%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:1040px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="300" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th style="width:3px" height="30" align="center" width="1%">
										<strong>Action</strong>
									</th>
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th width="44" height="30" align="center" width="10%">
										<strong>Emp ID</strong>
									</th>
									<!--<th width="44" align="center" style="<?php echo $border1;?>">-->
									<th width="44" align="center" width="10%">
										<strong>Name</strong>
									</th>
									<!--<th width="50" align="center" style="<?php echo $border1;?>">-->
									<th width="50" align="center">
										<strong>Department</strong>
									</th>
									<!--<th width="44" align="center" style="<?php echo $border1;?>">-->
									<th width="44" align="center">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									/*if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}*/				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `empid` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `empid` ASC";
								}
				
								$mysql=sql_query($query);
				
								while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
									
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr  id="tr_<?php echo $i;?>">
										<!--<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">-->
										<td style="width:3px" align="center" valign="top">
											<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">
										</td>
										<!--<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">-->
										<td align="center" valign="top">
											<?php echo $r['empid'];?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $name;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $deptidx;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">-->
										<td valign="top">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								}
							?>
							</tbody>
							<tfoot>
								<tr>
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th height="30" align="center"  style="width:3px">
										
									</th>
									<!--<th width="44" height="30" align="center" style="<?php echo $border1;?>">-->
									<th height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<!--<th width="174" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<!--<th width="181" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<!--<th width="204" align="center" style="<?php echo $border1;?>">-->
									<th align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						<table>
							<tr>
								<td><input type="button" class="button_add" value="Add" name="btn_add" onClick="tes();"/></td>
								<td width="50px">
									<div onClick="checkAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
										<img src='image/check.jpg' width='15' align='top' />
									</div>	
									Check All
								</td>
								<td width="80px">
									<div onClick="uncheckAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
										<img src='image/uncheck.gif' width='14' align='top' />
									</div>
									Uncheck All
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
    </div>
</div>
  <?php printListEmp("frmTRA");?>
</form>
</body>
</html>
