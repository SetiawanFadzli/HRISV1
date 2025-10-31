<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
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
		
	}else if(strtolower($_GET["action"])=="edit"){//#EDIT
		$norequest=$_GET["id"];
		$act="edit";
		$query="select * from `tbtrarequesta_eval` where `id`='$norequest'";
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
		$evaluationname=$r['pelatihan'];
		$providername=$r['perusahaan'];
		$datepicker=$r['date'];
		$datepicker2=$r['datetl'];
		$ins1=$r['instruktur1'];
		$ins2=$r['instruktur2'];
		$taskA1=$r['taskA1'];
		$taskA2=$r['taskA2'];
		$taskA3=$r['taskA3'];
		$taskA4=$r['taskA4'];
		$taskA5=$r['taskA5'];
		$taskB1=$r['taskB1'];
		$taskB2=$r['taskB2'];
		$taskB3=$r['taskB3'];
		$taskB4=$r['taskB4'];
		$taskB5=$r['taskB5'];
		$mutumateri=$r['mutu_materi'];
		$mutuworkshop=$r['mutu_workshop'];
		$benefit=$r['common_value1'];
		$overall=$r['common_value2'];
		$advantage=$r['advantages'];
		$deficiency=$r['deficiency'];
		$trainingothers=$r['next_training'];
		$recomendation=$r['recomendation'];
		$empid_rec=$r['empid_recomendation'];
		$reason=$r['reason_reject'];
		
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
			
			$id_transfer=date("YmdHis");
			$empid=$_POST['empid'];
			$evaluationname=$_POST['evaluationname'];
			$providername=$_POST['providername'];
			$datepicker1=$_POST['datepicker'];
			$datepicker2=$_POST['datepicker2'];
			$ins1=$_POST['ins1'];
			$ins2=$_POST['ins2'];
			$taskA1=$_POST['taskA1'];
			$taskB1=$_POST['taskB1'];
			$taskA2=$_POST['taskA2'];
			$taskB2=$_POST['taskB2'];
			$taskA3=$_POST['taskA3'];
			$taskB3=$_POST['taskB3'];
			$taskA4=$_POST['taskA4'];
			$taskB4=$_POST['taskB4'];
			$taskA5=$_POST['taskA5'];
			$taskB5=$_POST['taskB5'];
			$mutumateri=$_POST['mutumateri'];
			$mutuworkshop=$_POST['mutuworkshop'];
			$benefit=$_POST['benefit'];
			$acomodation=$_POST['acomodation'];
			$overall=$_POST['overall'];
			$advantage=$_POST['advantage'];
			$deficiency=$_POST['deficiency'];
			$trainingothers=$_POST['trainingothers'];
			$recomendation=$_POST['recomendation'];
			$empid_rec=$_POST['empid_rec'];
			$reason=$_POST['reason'];
			$act=$_POST['act'];
			
			if($act=="edit"){
				$id_transfer=$_POST['norequest'];
				$S="UPDATE `tbtrarequesta_eval` SET `date`='$datepicker1', `datetl`='$datepicker2', `pelatihan`='$evaluationname', `perusahaan`='$providername', `instruktur1`='$ins1', `instruktur2`='$ins2', `taskA1`='$taskA1', `taskB1`='$taskB1', `taskA2`='$taskA2', `taskB2`='$taskB2', `taskA3`='$taskA3', `taskB3`='$taskB3', `taskA4`='$taskA4', `taskB4`='$taskB4', `taskA5`='$taskA5', `taskB5`='$taskB5', `mutu_materi`='$mutumateri', `mutu_workshop`='$mutuworkshop', `common_value1`='$benefit', `common_value2`='$overall', `advantages`='$advantage', `deficiency`='$deficiency', `next_training`='$trainingothers', `recomendation`='$recomendation', `empid_recomendation`='$empid_rec', `reason_reject`='$reason_reject' WHERE `id`='$id_transfer'";
				// echo "384 =>".$S."<br/>";
				$Q=sql_query($S);
			}else{
				$input_date=date("Y-m-d H:i:s");
				$S="INSERT INTO `tbtrarequesta_eval` (`id`, `empid`, `date`, `datetl`, `pelatihan`, `perusahaan`, `instruktur1`, `instruktur2`, `taskA1`, `taskB1`, `taskA2`, `taskB2`, `taskA3`, `taskB3`, `taskA4`, `taskB4`, `taskA5`, `taskB5`, `mutu_materi`, `mutu_workshop`, `common_value1`, `common_value2`, `advantages`, `deficiency`, `next_training`, `recomendation`, `empid_recomendation`, `reason_reject`, `input_date`) VALUES ('$id_transfer', '$empid', '$datepicker1', '$datepicker2', '$evaluationname', '$providername', '$ins1', '$ins2', '$taskA1', '$taskB1', '$taskA2', '$taskB2', '$taskA3', '$taskB3', '$taskA4', '$taskB4', '$taskA5', '$taskB5', '$mutumateri', '$mutuworkshop', '$benefit', '$overall', '$advantage', '$deficiency', '$trainingothers', '$recomendation', '$empid_rec', '$reason', '$input_date')";
				$Q=sql_query($S);
			}
			
		
		}
		
			
			if ($Q)  {
				echo "<script type='text/javascript'>alert('Save Process Complete!');document.location.href='?menu=tbtralistrequesta_eval.php'</script>";
				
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
			}
			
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
				// alert('Tes');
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
<p class="title_top_content">Training Evaluation</p>
<form action="<?php echo $uri; ?>?menu=tbtrarequesta_eval.php&action=change" method="post" name="frmTRA">  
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
						<td height="27"><strong>Evaluation Name</strong></td>
						<td><input name="evaluationname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="evaluationname" size="34"   value="<?php echo $evaluationname;?>"></td>
					</tr>
					
					<tr>
						<td height="27"><strong>Provider Name</strong></td>
						<td><input name="providername" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="providername" size="34"   value="<?php echo $providername;?>"></td>
					</tr>
					
					<tr>
						<td height="27"><strong>Start Date</strong></td>
						<td><input name="datepicker" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker" size="34"   value="<?php echo $datepicker;?>"></td>
					</tr>
					
					<tr>
						<td height="27"><strong>End Date</strong></td>
						<td><input name="datepicker2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker2" size="34"   value="<?php echo $datepicker2;?>"></td>
					</tr>
					
					<tr>
						<td height="27"><strong>Instruktur 1</strong></td>
						<td><input name="ins1" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ins1" size="34"   value="<?php echo $ins1;?>"></td>
					</tr>
					
					<tr>
						<td height="27"><strong>Instruktur 2</strong></td>
						<td><input name="ins2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ins2" size="34"   value="<?php  echo $ins2;?>"></td>
					</tr>
				</table>
			</td>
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
				
				function viewList(){
					
					document.getElementById("controlFrm").style.visibility="visible";
					$("#controlFrm").show("slow");	
					
				}
				
				/*function hideList(){
					$("#controlFrm").hide("slow");	
					var A= document.getElementById("status_list_emp").value;
				
					$(".btn_select_"+A).css('visibility', 'hidden');
				}*/
				
				function tes(A){
					var count = document.getElementById('count').value;
					var superemp= document.getElementById('superemp'+A).value;
					var name_rec= document.getElementById('name_rec'+A).value;
					var pos_rec = document.getElementById('pos_rec'+A).value;
					var dep_rec = document.getElementById('dep_rec'+A).value;
					// alert(superemp);
					
					document.getElementById('empid_rec').value=superemp;
					document.getElementById('name_rec').value=pos_rec;
					document.getElementById('pos_rec').value=pos_rec;
					document.getElementById('dep_rec').value=dep_rec;
					
					hideList();
					
				}
			</script>
			<div id="comboBox" style="display: none; width: 165px; position: absolute;"></div>
        </td>
    </tr>
    <tr>
		<td height="5"></td>
    </tr>
	<tr>
		<td height="30" class="title_in_box2">Instruktur</td>
    </tr>
    <tr>
		<td height="5"></td>
    </tr>
    <tr>
		<td height="27" valign="top" style="padding:0; padding-left:20px;">
			<table>
				<tr>
					<td><b>Pengetahuan umum mengenai bahan pelatihan (Instruktur 1) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td>
											<input type="radio" name="taskA1" value="<?php echo $z;?>" <?php if($taskA1==$z){echo "checked";}?>>
										</td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Pengetahuan umum mengenai bahan pelatihan (Instruktur 2) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskB1" value="<?php echo $z;?>" <?php if($taskB1==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Kejelasan penyampaian materi (Instruktur 1) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskA2" value="<?php echo $z;?>" <?php if($taskA2==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Kejelasan penyampaian materi (Instruktur 2) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskB2" value="<?php echo $z;?>" <?php if($taskB2==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Cara penyampaian (Menarik atau membosankan) (Instruktur 1) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskA3" value="<?php echo $z;?>" <?php if($taskA3==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Cara penyampaian (Menarik atau membosankan) (Instruktur 2) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskB3" value="<?php echo $z;?>" <?php if($taskB3==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Respon terhadap pertanyaan dari peserta (Instruktur 1) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskA4" value="<?php echo $z;?>" <?php if($taskA4==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Respon terhadap pertanyaan dari peserta (Instruktur 2) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskB4" value="<?php echo $z;?>" <?php if($taskB4==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Pengaturan waktu yang baik (Instruktur 1) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskA5" value="<?php echo $z;?>" <?php if($taskA5==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Pengaturan waktu yang baik (Instruktur 2) *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="taskB5" value="<?php echo $z;?>" <?php if($taskB5==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				
			</table>
		</td>
    </tr>
	<tr>
		<td height="5"></td>
    </tr>
	<tr>
		<td height="30" class="title_in_box2">BAHAN MATERI</td>
    </tr>
	<tr>
		<td height="27" valign="top" style="padding:0; padding-left:20px;">
			<table>
				<tr>
					<td><b>Mutu Materi Pelatihan *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="mutumateri" value="<?php echo $z;?>" <?php if($mutumateri==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Mutu Workshop / Studi Kasus *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><?php echo $z;?></td>
								<?php
									}
								?>
							</tr>
							
							<tr>
								<?php
									for($z=1;$z<=10;$z++){
								?>
										<td><input type="radio" name="mutuworkshop" value="<?php echo $z;?>" <?php if($mutuworkshop==$z){echo "checked";}?>></td>
								<?php
									}
								?>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td height="5"></td>
    </tr>
	<tr>
		<td height="30" class="title_in_box2">PENILAIAN UMUM</td>
    </tr>
	<tr>
		<td height="27" valign="top" style="padding:0; padding-left:20px;">
			<table>
				<tr>
					<td><b>Apakah pelatihan ini bermanfaat untuk Anda? *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<td>Ya</td>
								<td>Tidak</td>
							</tr>
							
							<tr>
								<td><input type="radio" name="benefit" value="yes" <?php if($benefit=="yes"){ echo "checked";}?>></td>
								<td><input type="radio" name="benefit" value="no" <?php if($benefit=="no"){ echo "checked";}?>></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Apakah Akomodasi yang disediakan menarik bagi Anda? *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<td>Ya</td>
								<td>Tidak</td>
							</tr>
							
							<tr>
								<td><input type="radio" name="acomodation" value="yes"></td>
								<td><input type="radio" name="acomodation" value="no"></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><b>Secara Keseluruhan, apakah pelatihan ini memenuhi ekspektasi Anda *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<td>Ya</td>
								<td>Tidak</td>
							</tr>
							
							<tr>
								<td><input type="radio" name="overall" value="yes" <?php if($overall=="yes"){ echo "checked";}?>></td>
								<td><input type="radio" name="overall" value="no"  <?php if($overall=="no"){ echo "checked";}?>></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td height="27"><strong>Kelebihan dari pelatihan ini</strong></td>
				</tr>
				<tr>
					<td><textarea name="advantage"><?php echo $advantage;?></textarea></td>
				</tr>
				<tr>
					<td height="27"><strong>Kekurangan dari pelatihan ini</strong></td>
				</tr>
				<tr>
					<td><textarea name="deficiency"><?php echo $deficiency;?></textarea></td>
				</tr>
				<tr>
					<td height="27"><strong>Pelatihan-pelatihan apa yang anda ingin ikuti? *</strong></td>
				</tr>
				<tr>
					<td><textarea name="trainingothers"><?php echo $trainingothers;?></textarea></td>
				</tr>
				<tr>
					<td><b>Apakah anda ingin merekomendasikan pelatihan ini kepada rekan anda *</b></td>
				</tr>
				<tr>
					<td>
						<table>
							<tr>
								<td>Ya</td>
								<td>Tidak</td>
							</tr>
							
							<tr>
								<td><input type="radio" name="recomendation" value="yes" <?php if($recomendation=="yes"){echo "checked";}?>></td>
								<td><input type="radio" name="recomendation" value="no" <?php if($recomendation=="no"){echo "checked";}?>></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td height="5"></td>
    </tr>
	<tr>
		<td height="30" class="title_in_box2">Jika ya, silahkan diisi</td>
    </tr>
	<tr>
		<td height="27" valign="top" style="padding:0; padding-left:20px;">
			<table>
				<tr>
					<td><b>Empid</b></td>
				</tr>
				<tr>
					<td>
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid_rec" name="empid_rec" value="<?php echo $empid_rec;?>"/>
						<input type="button" value="Search" name="btn_add" onClick="viewList();"/>
					</td>
				</tr>
				<?php
				$S2="SELECT * FROM `tbempinfa` WHERE `empid`='$empid_rec'";
				$Q2=sql_query($S2);
				$D2=sql_fetch_array($Q2,MYSQLI_ASSOC);
				LIST($posid,$posname)=explode(",",$D2['positionid']);
				LIST($depid,$depname)=explode(",",$D2['deptid']);
				?>
				<tr>
					<td><b>Nama</b></td>
				</tr>
				<tr>
					<td><b><input id="name_rec" type="text" onkeyup='CleanSpecialChar(this.value,this);' size="30" value="<?php echo $D2['firstname']." ".$D2['midname']." ".$D2['lastname'];?>"/></b></td>
				</tr>
				<tr>
					<td><b>Jabatan</b></td>
				</tr>
				<tr>
					<td><b><input id="pos_rec" type="text" onkeyup='CleanSpecialChar(this.value,this);' size="30" value="<?php echo $posname;?>"/></b></td>
				</tr>
				<tr>
					<td><b>Departement</b></td>
				</tr>
				<tr>
					<td><b><input id="dep_rec" type="text" onkeyup='CleanSpecialChar(this.value,this);' size="30" value="<?php echo $depname;?>"/></b></td>
				</tr>
				<tr>
					<td><b>Jika tidak, sebutkan alasannya</b></td>
				</tr>
				<tr>
					<td>
						<b>
							<textarea name="reason">
								<?php
								echo $reason;
								?>
							</textarea>
						</b>
					</td>
				</tr>
			</table>
		</td>
	</tr>
    <tr>
		<td height="5"></td>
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
						<input type="hidden" value="<?php echo $act;?>" name="act"/>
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
<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:1060px; height:420px; top:1630px; left:10px; visibility:hidden;">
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
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								if(!isset($listarrdept)){		
									$listarrdept="";
								}
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if(!isset($depttra)){		
									$depttra="";
								}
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
								if(!isset($where)){		
									$where="";
								}
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}
				
								$mysql=sql_query($query);
				
								while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];

									if(!isset($bgcolor)){		
										$bgcolor="";
									}
									
									list($porecid,$porecname)=explode(",",$r['positionid']);
									list($derecid,$derecname)=explode(",",$r['deptid']);
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<input type="button"  class="btn_select_1" class="button_add" value="Select" name="btn_add" onClick="tes('<?php echo $n;?>');"/>
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php //echo $r['empid'];?>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
											<input type="hidden" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="name_rec<?php echo $n;?>" id="name_rec<?php echo $n;?>" value="<?php echo $r['firstname']." ".$r['midname']." ".$r['lastname'];?>"/>
											<input type="hidden" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="pos_rec<?php echo $n;?>" id="pos_rec<?php echo $n;?>" value="<?php echo $porecname;?>"/>
											<input type="hidden" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="dep_rec<?php echo $n;?>" id="dep_rec<?php echo $n;?>" value="<?php echo $derecname;?>"/>
											
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['email'];?>"/>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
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
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
							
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
