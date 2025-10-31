<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	
	getSystem();
	// echo "ted";
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	// echo $_GET['from'];
	
	if($_GET['action']=="selected" || $_GET['action']=="selected2"){
		$empid=getMyCookies("empid");
		$firstname=getMyCookies("firstname");
		$midname=getMyCookies("midname");
		$lastname=getMyCookies("lastname");
		$cardid=getMyCookies("cardid");
		$userid=getMyCookies("userid");
		$nik=getMyCookies("nik");
		$passid=getMyCookies("password");
		$companyid=getMyCookies("companyid");
		$positionid=getMyCookies("positionid");
		$empgrade=getMyCookies("empgrade");
		$divisionid=getMyCookies("divisionid");
		$deptid=getMyCookies("deptid");
		$jobdesc=getMyCookies("jobdesc");
		
		$empstsid=getMyCookies("empstsid");
		$empcatid=getMyCookies("empcatid");
		$datepicker=getMyCookies("datepicker");
		$ovrautoid=getMyCookies("ovrautoid");
		$reader=getMyCookies("reader");
		$shiftid=getMyCookies("shiftid");
		$groupid=getMyCookies("groupid");
		$placeofjob=getMyCookies("placeofjob");
		$area=getMyCookies("area");
		$site=getMyCookies("site");
		$email=getMyCookies("email");
		$ignatt=getMyCookies("ignatt");
		$region=getMyCookies("region");
		$emailspv=getMyCookies("emailspv");
		$dtjoin=getMyCookies("dtjoin");
		
		$S_spv="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		// echo $S_spv;
		$Q_spv=sql_query($S_spv);
		$D_spv=sql_fetch_array($Q_spv,MYSQLI_ASSOC);
		$emailspv=$D_spv['email'];
		
		setMyCookies("modersign","");
		
		//echo "58 "."<br/>";

	}else{
		//echo "61 "."<br/>";
		$empid="";
		setMyCookies("empid","");
		setMyCookies("firstname","");
		setMyCookies("midname","");
		setMyCookies("lastname","");
		setMyCookies("cardid","");
		setMyCookies("userid","");
		setMyCookies("nik","");
		setMyCookies("password","");
		setMyCookies("companyid","");
		setMyCookies("positionid","");
		setMyCookies("divisionid","");
		setMyCookies("deptid","");
		setMyCookies("titleid","");
		setMyCookies("jobdesc","");
		setMyCookies("empgrade","");
		setMyCookies("empstsid","");
		setMyCookies("empcatid","");
		setMyCookies("datepicker","");
		setMyCookies("ovrautoid","");
		setMyCookies("reader","");
		setMyCookies("shiftid","");
		setMyCookies("groupid","");
		setMyCookies("placeofjob","");
		setMyCookies("area","");
		setMyCookies("site","");
		setMyCookies("email","");
		setMyCookies("ignatt","");
		setMyCookies("region","");
		setMyCookies("emailspv","");
		setMyCookies("dtjoin","");
		$rsign=getMyCookies("modersign");
		
		// echo "90 =>".$_POST['code']."<br/>";
		
		// if(($_POST['code']<>"")){
		if(($_POST['code']<>"") && (getMyCookies("empidcookies")=="")){
			if($_POST["save"]){
				
				$empid=$_POST['empid'];
			}else{
				
				// if($_POST['code']<>""){
				// echo "masuk sini";
				//Cari Code Division
				$S="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='".$_POST['code']."'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q,1);
				$div_param=$D['divisionid'].",".$D['divisionname'];
				// echo "106 =>".$D['code'];
				
				//get last empid
				// $s="SELECT max(empid) as empidlast FROM `tbempinfa` WHERE (`divisionid`='$div_param') AND (empid REGEXP '^[0-9]+$')";
				$s="SELECT count(empid) as empidlast FROM `tbempinfa` WHERE (`divisionid`='$div_param')";
				// echo $s."<br/>";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				$val_ada = sql_fetch_array($q, MYSQLI_ASSOC);
				$empidlast=$val_ada['empidlast'] + 1;
				// echo "107 =>".$empidlast."<br/>";
				$empidyear=substr($empidlast,0,4);
				$emp_last=intval(substr($empidlast,4,8)) +1;
				
				/*$empid=$D['code'].date('Y').sprintf("%05d", $emp_last);
				$userid=$D['code'].date('Y').sprintf("%04d", $emp_last);*/
				if(strlen($D['code'])=="2"){
					$empid=$D['code'].sprintf("%06d",$empidlast);
					$userid=$D['code'].sprintf("%06d",$empidlast);
				}else{
					$empid=$D['code'].sprintf("%07d",$empidlast);
					$userid=$D['code'].sprintf("%07d",$empidlast);
				}
				$code=$_POST['code'];
			}
			
			
			// echo "124 =>".$code."<br/>";
			
			
			
			
			
			
		}else{
			$empid=getMyCookies("empidcookies");
			$userid="";
		}
		// echo "111 =>".$empid."<br/>";
		//
		// echo "101 =>".$_POST['code'];
		// $empid="";
		// $userid="";
		$firstname="";
		$midname="";
		$lastname="";
		$cardid="";		
		$passid="";
		$companyid="";
		$positionid="";
		$empgrade="";
		$divisionid="";
		$deptid="";
		$titleid="";
		$jobdesc="";
		$empstsid="";
		$empcatid="";
		$datepicker="";
		$ovrautoid="";
		$reader="";
		$shiftid="";
		$groupid="";
		$placeofjob="";
		$area="";
		$site="";
		$email="";
		$ignatt="";
		$region="";
		$emailspv="";
		$taxid="";
		$jamsostek="";
		$bpjs="";
		$dtjoin="";
	}

	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019

	$hal="Master Employee";

	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php"); exit;}
	
	$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' AND `activestatus`='active'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$user=$row["grpcompaccessa"];
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array();
	
	if(!isset($grpcompaccessa)){
		$grpcompaccessa="";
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
    
	if(!isset($_GET['empid'])){
		$_GET['empid']="";
	}
	
	if($_GET['action']=='edit2'){
		$id_emp = $_GET['idemp'];
	}else{
		$id_emp = $_GET['empid'];	
	}
	
	if(getMyCookies("keico_username")=="everyone"){		
		if(empty($id_emp))$id_emp=getMyCookies("empidcookies");
		$empid=$id_emp;
	}
	
	// echo "229 =>".$empid."<br/>";
	
	if(strtolower($_GET["action"]) == "findemp"){
		// echo " masuka "."<br/>";
		$supervisor=$_POST['supervisor'];
		$notifname=$_POST['notifname'];
		$divisionid = $_POST['divisionid'];
		$depart = $_POST['deptid'];
		$positionid = $_POST['positionid'];
		// $titleid = $_POST['titleid'];
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}
	
	if(strtolower($_GET["action"]) == "findemp2"){
		
		$notifname=$_POST['notifname'];
		$divisionid = $_POST['divisionid'];
		$depart = $_POST['deptid'];
		$positionid = $_POST['positionid'];
		// $titleid = $_POST['titleid'];
		$findid=$_POST["tfind2"];
		$load="onLoad='showFind2();'";
	}
	
	$query_cek="select * from `tbtempidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
	$cari=sql_query($query_cek);
	$ketemu=sql_fetch_array($cari, MYSQLI_ASSOC);
	
	if($ketemu){
		if(strtolower($ketemu['type'])=='manual'){
			$read=" ";
		}else{
			$read="ReadOnly";
		}
	}else {
		 $read=" ";
	}
	
	if(!isset($_POST["save"])){
		// echo "300 =>";
		
		$_POST["save"]="";
	}
	
	
	
	if($_POST["save"] or $_GET["action"] == "change"){
		// echo "311";
		$o=$_POST['userid'];
		$divisionid=$_POST['divisionid'];
		
		if(!isset($_POST["subdivid"])){		
			$_POST['subdivid']="";
		}
		if(!isset($_POST["subdeptid"])){		
			$_POST['subdeptid']="";
		}
		$subdivid=$_POST['subdivid'];
		$deptid=$_POST['deptid'];
		$subdeptid=$_POST['subdeptid'];
		$positionid=$_POST['positionid'];
		
		//VALIDASI JIKA USER IDNYA SUDAH ADA YANG MENGGUNAKAN
		// $empid=$_POST['empid'];
		$empid2=$_POST['id_emp'];
		$s="select * from `tbempinfa` where userid='$o'";
		$q=sql_query($s);
		$c=sql_num_rows($q);
		$val_ada = sql_fetch_array($q, MYSQLI_ASSOC);
		$val_empid = $val_ada['empid'];
		$count = strlen(decrypt($val_ada['passid']));
		$countnya="";
		for($b=1;$b<=$count;$b++){ $countnya.= "*";}
		
		if(!isset($_POST["passid"])){		
			$_POST['passid']="";
		}
		if(!isset($_POST["passid2"])){		
			$_POST['passid2']="";
		}
		if($countnya == $_POST['passid']){
			$passid = decrypt($_POST['passid2']);	
		}else{
			$passid = $_POST['passid'];
		}
		
		$s_cek_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$_POST['empid']."'";
		// echo "351=>".$s_cek_empid."<br/>";
		$q_cek_empid=sql_query($s_cek_empid);
		$d_cek_empid=sql_fetch_array($q_cek_empid,1);
		// echo "353 =>".$d_cek_empid['empid']."<br/>";
		if(getMyCookies("empidcookies")==""){
			if($d_cek_empid['empid']){
				echo "<script type='text/javascript'>alert('Empid Id has been used');document.location.href='?menu=tbempinfa.php&action=change';</script>";
				exit;
			}
		}
		
		if($c >= 1 && $empid!=$val_empid){
			if($_GET['action']<>"change"){
				echo "<script type='text/javascript'>alert('User Id has been used');history.go(-1);</script>";
			}
		}else{
			$query_cek="select * from `tbtempidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
			$cari=sql_query($query_cek);
			$ketemu=sql_fetch_array($cari, MYSQLI_ASSOC);
			
			if($ketemu){
				if(strtolower($ketemu['type'])=='auto'){
					$s="select count(empid) as total from `tbempinfa`";
					$q=sql_query($s);
					$total=$s['total'];
					
					for($t=1;$t<=10;$t++){
						$desc=$ketemu['desc'.$t];
						$real=$ketemu['real'.$t];
						
						if($desc<>""){
							if($desc="Fixed Character"){
								$value.=$real;
							}
							
							if($desc=="Year"){
								$value.=$real;
							}
							
							if($desc=="Month"){
								$value.=$real;
							}
							
							if($desc=="Day"){
								$value.=$real;
							}
							
							if($desc=="Separator"){
								$value.=$real;
							}
							
							if($desc=="Number"){
								//echo "Tes"."<br/>";
								$length=strlen(trim($real));
								$nomor=$total + 1;
								$value.=sprintf("%0".$length."d",$nomor);
							}
						}
					}					
				}
				$_POST['id_emp']=$value;		
			}
		
			$id_emp=$_POST['id_emp'];
			$firstname=trim($_POST['firstname']);
			$midname=trim($_POST['midname']);
			$lastname=trim($_POST['lastname']);
			$cardid=$_POST['cardid'];
			$userid=$_POST['userid'];
			$nik=$_POST['nik'];
			$companyid=$_POST['companyid'];
			$divisionid=$_POST['divisionid'];
			$subdivid=$_POST['subdivid'];
			$deptid=$_POST['deptid'];
			$subdeptid=$_POST['subdeptid'];
			$positionid=$_POST['positionid'];
			// $titleid=$_POST['titleid'];
			$jobdesc=$_POST['jobdesc'];
			$datepicker=$_POST['datepicker'];			
			$datepicker2=$_POST["datepicker2"];
			$dtjoin=$_POST['dtjoin'];
			//$chkresign=$_POST['chkresign'];
			//echo "chkresign ".$chkresign;
			if(($datepicker2=="" || $datepicker2=="0000-00-00") && ($chkresign=="on")){
				$datepicker2=DATE("Y-m-d");
			}elseif ($chkresign!="on"){
				$datepicker2=="0000-00-00";
			}
			// exit;
			
			if(!isset($_POST["dtjoin"])){		
				$_POST['dtjoin']="";
			}
			if(!isset($_POST["empclass"])){		
				$_POST['empclass']="";
			}
			if(!isset($_POST["imagedir"])){		
				$_POST['imagedir']="";
			}
			if(!isset($_POST["empgrade"])){		
				$_POST['empgrade']="";
			}
			if(!isset($_POST["region"])){		
				$_POST['region']="";
			}
			if(!isset($_POST["site"])){		
				$_POST['site']="";
			}
			$empstsid=$_POST['empstsid'];
			$shiftid=$_POST['shiftid'];
			$groupid=$_POST['groupid'];
			$email=$_POST['email'];
			$placeofjob=$_POST['placeofjob'];
			$maxcredits=$_POST['maxcredits'];
			$empcatid=$_POST['empcatid'];
			$empclass=$_POST['empclass'];
			$empgrade=$_POST['empgrade'];
			$ovrautoid=$_POST['ovrautoid'];
			$imagedir=$_POST['imagedir'];
			$supervisor=$_POST['supervisor'];
			$ignatt=$_POST['ignatt'];
			$reader=$_POST['reader'];
			$area=$_POST['area'];
			$site=$_POST['site'];
			$region=$_POST['region'];
			$emailspv=$_POST['emailspv'];
			$notifname=$_POST['notifname'];
			$notifemail=$_POST['notifemail'];
			$empactive=$_POST['empactive'];
			$empactivelog=$_POST['empactivelog'];
			$jshk=$_POST['jshk']; 
			$asuransi=$_POST['asuransi'];	
			$taxid=$_POST['taxid'];
			$jamsostek=$_POST['jamsostek'];
			$bpjs=$_POST['bpjs'];
			$reason=$_POST['reason'];
			$maxdata=readMax();
			
			$annualleave=$_POST['annualleave'];
			$leavecredits=$_POST['leavecredits'];
			
			if ($_POST['save']) {
				// echo "<script language='javascript'>alert('tes');</script>";
				
				// exit;
				if ($_SESSION['token']!=$_POST['token_form']){
					unset($_SESSION['token']);
				}else{
					$query="SELECT COUNT(*) AS ttl FROM `tbempinfa` WHERE (`resigndate`>='$now' OR `resigndate`='')";
					$query_sql="SELECT COUNT(*) AS ttl FROM [dbo].[tbempinfa] WHERE ([resigndate]>='$now' OR [resigndate]='')";
					
					$mysql=sql_query($query, $query_sql);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					if($r["ttl"] <= $maxdata || (getMyCookies("empidcookies")!="")){							
						
						//simpan tbl tbempinfa
						save();
												
					} else {
						$msg="Reject by system. Employee data has reached the maximum.";	
						echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";				
					}
				}
			}
			
		}
		 
	}else{//supervisor
		if (!empty(getMyCookies("empidcookies"))){
			$empid=getMyCookies("empidcookies");
		}
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			$firstname=trim($data['firstname']);
			$midname=trim($data['midname']);
			$lastname=trim($data['lastname']);
			$cardid=$data['cardid'];
			$userid=$data['userid'];
			$nik=$data['NIK'];
			$passid=decrypt($data['passid']);
			$count_pass = strlen($passid);
			$companyid=$data['companyid'];
			$positionid=$data['positionid']; 
			$divisionid=$data['divisionid']; 
			$deptid=$data['deptid']; 
			// $titleid=$data['titleid']; 
			$jobdesc=$data['jobdesc'];	
			$datepicker=$data['hiredate'];
			$dtjoin=$data['pointofdate'];
			$datepicker2=$data['resigndate'];
			$leaveupdate=$data['leaveupdate'];
			$leaveupdate_date=substr($leaveupdate,8,2)+0;
			$leaveupdate_month=substr($leaveupdate,5,2)+0;
			$leaveupdate_years=substr($leaveupdate,0,4);
			$empstsid=$data['empstsid'];
			$shiftid=$data['shiftid'];
			$groupid=$data['groupid'];
			$email=$data['email'];
			$placeofjob=$data['placeofjob'];
			$annualleave=$data['annualleave'];
			$leavecredits=$data['leavecredits'];
			$maxcredits=$data['maxcredits'];	
			$leave_update=$data['leaveupdate'];	
			$empcatid=$data['empcatid'];
			$empclass=$data['empclass'];
			$empgrade=$data['empgrade'];
			$ovrautoid=$data['ovrautoid'];
			$imagedir=$data['imagedir'];	
			if(isset($_GET['supervisor'])){	
			}else{
				$_GET['supervisor']="";
			}
			$supervisor=($_GET["supervisor"]==""?$data['supervisor']:$_GET["supervisor"]);	
			$img=$data['imagedir'];
			$resign_aktif=$data['resign_aktif'];
			$ignatt=$data['bolattendance'];
			$reader=$data['readertype'];
			$area=$data['area'];
			$site=$data['store'];
			$region=$data['region'];
			$emailspv=$data['spv_email'];
			$empactive=$data['empactive'];
			$empactivelog=$data['empactive'];
			if(isset($_GET['notif_name'])){	
			}else{
				$_GET['notif_name']="";
			}
			$notifname=($_GET["notif_name"]==""?$data['notif_name']:$_GET["notif_name"]);
			$notifemail=$data['notif_email'];
			$jshk=$data['JSHK'];
			if(!isset($data['Asuransi'])){
				$data['Asuransi']="";
			}
			$asuransi=$data['Asuransi'];
			$taxid=$data['taxid'];
			$jamsostek=$data['jamsostek'];
			$bpjs=$data['bpjs'];
			$reason=$data['reason'];
			
			$PROSES=1;
		
		}
		
		list($ddid,$ddname)=explode(",",$divisionid);
		$S="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='$ddid'";
		// echo "731 =>".$S."<br/>";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		$div_param=$D['divisionid'].",".$D['divisionname'];
		
		$code=$ddname;//TRACE
		setMyCookies("code",$code);
		
	}
	
	if(strtolower($_GET["action"]) == "selected"){
		
		$supervisor =$_GET["supervisor"];
		
		$S_spv="SELECT * FROM `tbempinfa` WHERE `empid`='$supervisor'";
		// echo $S_spv."<br/>";
		$Q_spv=sql_query($S_spv);
		$D_spv=sql_fetch_array($Q_spv, MYSQLI_ASSOC);
		
		$emailspv=$D_spv['email'];
		
		// echo "232 =>".$emailspv."<br/>";
		
		setMyCookies("spv",$supervisor);
		setMyCookies("emailspv",$emailspv);
		// $notifname=$_GET['notifname'];
		$page=1;
	}
	
	if(strtolower($_GET["action"]) == "selected2"){//TES SHIROI
		$notifname = $_GET["notifname"];
		$supervisor = getMyCookies("spv");
		$S_spv="SELECT * FROM `tbempinfa` WHERE `empid`='$notifname'";
		$Q_spv=sql_query($S_spv);
		$D_spv=sql_fetch_array($Q_spv, MYSQLI_ASSOC);
		
		$notifemail=$D_spv['email'];
		setMyCookies("notif",$notifname);
		
		
		// $notifname=$_GET['notifname'];
		$page=1;
	}
	
	// echo "586 =>".$empid."<br/>";//
	
	function save() {
		global $keico_username; global $now; global $msg; global $empid; global $firstname; global $midname; global $lastname;
		global $cardid; global $userid; global $passid; global $companyid; global $divisionid; global $subdivid; global $deptid;
		global $subdeptid; global $positionid; global $titleid; global $jobdesc; global $datepicker; global $datepicker2;
		global $empstsid; global $shiftid; global $groupid; global $email; global $placeofjob;global $annualleave;
		global $leavecredits; global $maxcredits; global $leaveupdate;global $empcatid; global $empclass; global $empgrade;  
		global $ovrautoid; global $logquery;global $imagedir; global $supervisor;global $fndmenu; global $arrmenuupd; 
		global $arrmenuwrt; global $hal; global $resign_aktif;global $ignatt; global $groupcutoff; global $reader; global $filesave2;
		global $area; global $site; global $region;global $emailspv;global $notifname;global $notifemail; global $empactive;
		global $nik; global $jshk; global $asuransi;global $taxid;global $jamsostek;global $bpjs;global $dtjoin;			
		global $empactivelog; global $reason;
		//echo "656 ".$empactivelog."<br/>";
		// exit;
		
		if(!isset($_FILES['image']['name'])){		
			$_FILES['image']['name']="";
		}
		if(!isset($_FILES['image']['tmp_name'])){		
			$_FILES['image']['tmp_name']="";
		}
		if(!isset($_FILES['image']['size'])){		
			$_FILES['image']['size']="";
		}
		if(!isset($_FILES['image']['type'])){		
			$_FILES['image']['type']="";
		}
		if(!isset($_FILES['image2']['name'])){		
			$_FILES['image2']['name']="";
		}
		if(!isset($_FILES['image2']['tmp_name'])){		
			$_FILES['image2']['tmp_name']="";
		}
		if(!isset($_FILES['image2']['size'])){		
			$_FILES['image2']['size']="";
		}
		if(!isset($_FILES['image2']['type'])){		
			$_FILES['image2']['type']="";
		}
		
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
		
		$file_name2 = $_FILES['image2']['name'];
		$tmp_name2  = $_FILES['image2']['tmp_name'];
		$file_size2 = $_FILES['image2']['size'];
		$file_type2 = $_FILES['image2']['type'];
	  
	  	$destination="image/picture/employee/";
		$file_content="";
		$filesave=", ";
	  	
		$destination2="image/picture/sign/";
		$file_content2="";
		$filesave2=", ";
		
		if (!empty($file_name)){
			$tempImg=$_POST["logoImg"];
			$tp=explode(".", $tempImg);
			$new=$destination . $empid . "." . $tp[count($tp) - 1];
			@rename($tempImg, $new);
			$upload=1;
			$temp=true;
		}else{
			$temp=true;	
		}
		
		if (!empty($file_name2)){
			$tempImg2=$_POST["logoImg2"];
			$tp=explode(".", $tempImg2);
			$new2=$destination2 . $empid . "." . $tp[count($tp) - 1];
			@rename($tempImg2, $new2);
			$upload=1;
			$temp=true;
		}else{
			$temp=true;	
		}
		
		if(!isset($new)){		
			$new="";
		}
		if(!isset($new2)){		
			$new2="";
		}
		if($temp):
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
			$file_content2=$new2;
			$filesave2=" `imagesignature`='$new2', ";
			$passid=encrypt($passid);
		  		  
			$id=getMyCookies("empidcookies");
			$access=1;
			
			if($datepicker2!=""){
				$empactive="Not Active";
			}
			//echo "903 ".$datepicker2."<br>";exit;
			if ($access == 1){
				if (getMyCookies("empidcookies")!=""){ 
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
					
					if ($authorized==1){
						
						//save_History('`tbempinfh`','`tbempinfa`','empid',$empid);//pindahkan data lama ke history
						if($new=="" && $new2==""){
							
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
									  `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
									  `userid`='$userid', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
									  `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
									  `titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `resigndate`='$datepicker2', 	
									  `supervisor`='$supervisor',  `empstsid`='$empstsid', `shiftid`='$shiftid', `groupid`='$groupid', 
									  `email`='$email', `placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
									  `maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `empcatid`='$empcatid', `empclass`='$empclass', 
									  `empgrade`='$empgrade',`ovrautoid`='$ovrautoid', `bolattendance`='$ignatt', `readertype`='$reader',
									  `area`='$area',`store`='$site',`region`='$region', `notif_name`='$notifname', `notif_email`='$notifemail', 
									  `spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', `nik`='$nik', `JSHK`='$jshk', 
									  `Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id'";
									   
						}else if($new!="" && $new2==""){
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', ";
							$sqlquery.="`empid`='$empid', `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', ";
							$sqlquery.="`cardid`='$cardid', `userid`='$userid', `passid`='$passid', `companyid`='$companyid', ";
							$sqlquery.="`divisionid`='$divisionid', `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', ";
							$sqlquery.="`subdeptid`='$subdeptid', `titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', ";
							$sqlquery.="`resigndate`='$datepicker2', `supervisor`='$supervisor',  `empstsid`='$empstsid', `shiftid`='$shiftid', ";
							$sqlquery.="`groupid`='$groupid', `email`='$email', `placeofjob`='$placeofjob',`annualleave`='$annualleave', ";
							$sqlquery.="`leavecredits`='$leavecredits', `maxcredits`='$maxcredits',`leaveupdate`='$leaveupdate', ";
							$sqlquery.="`empcatid`='$empcatid', `empclass`='$empclass', `empgrade`='$empgrade',`ovrautoid`='$ovrautoid', ";
							$sqlquery.="`bolattendance`='$ignatt', `readertype`='$reader',`area`='$area',`store`='$site',`notif_name`='$notifname', ";
							$sqlquery.="`notif_email`='$notifemail', `spv_email`='$emailspv', `empactive`='$empactive', ";
							$sqlquery.="`pointofdate`='$dtjoin', `nik`='$nik', `JSHK`='$jshk', `Asuransi`='$asuransi',`taxid`='$taxid', ";
							$sqlquery.="`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id'";
							
						}else if($new=="" && $new2!=""){
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username',`empid`='$empid', `firstname`='$firstname', ";
							$sqlquery.="`midname`='$midname', `lastname`='$lastname',`cardid`='$cardid', `userid`='$userid',`passid`='$passid', ";
							$sqlquery.="`companyid`='$companyid',`divisionid`='$divisionid', `subdivid`='$subdivid',`deptid`='$deptid', ";
							$sqlquery.="`positionid`='$positionid',`subdeptid`='$subdeptid', `titleid`='$titleid', `jobdesc`='$jobdesc', ";
							$sqlquery.="`hiredate`='$datepicker',`resigndate`='$datepicker2', `supervisor`='$supervisor',`empstsid`='$empstsid', ";
							$sqlquery.="`shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', `placeofjob`='$placeofjob',";
							$sqlquery.="`annualleave`='$annualleave', `leavecredits`='$leavecredits', `maxcredits`='$maxcredits', ";
							$sqlquery.="`leaveupdate`='$leaveupdate', `empcatid`='$empcatid', `empclass`='$empclass', ";
							$sqlquery.="`empgrade`='$empgrade', `ovrautoid`='$ovrautoid',`bolattendance`='$ignatt', `readertype`='$reader', ";
							$sqlquery.="`area`='$area',`store`='$site',`region`='$region', `notif_name`='$notifname', `notif_email`='$notifemail', ";
							$sqlquery.="`spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', `nik`='$nik', `JSHK`='$jshk', ";
							$sqlquery.="`Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id'";
							
						}else{
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username',`empid`='$empid', `firstname`='$firstname', ";
							$sqlquery.="`midname`='$midname', `lastname`='$lastname',`cardid`='$cardid', `userid`='$userid', `passid`='$passid', ";
							$sqlquery.="`companyid`='$companyid',`divisionid`='$divisionid', `subdivid`='$subdivid', `deptid`='$deptid', ";
							$sqlquery.=" `positionid`='$positionid',`subdeptid`='$subdeptid', `titleid`='$titleid', `jobdesc`='$jobdesc', ";
							$sqlquery.=" `hiredate`='$datepicker',`resigndate`='$datepicker2', `supervisor`='$supervisor',  `empstsid`='$empstsid', ";
							$sqlquery.="`shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', `placeofjob`='$placeofjob', ";
							$sqlquery.="`annualleave`='$annualleave',`leavecredits`='$leavecredits', `maxcredits`='$maxcredits', ";
							$sqlquery.="`leaveupdate`='$leaveupdate',`empcatid`='$empcatid', `empclass`='$empclass',`empgrade`='$empgrade', ";
							$sqlquery.="`ovrautoid`='$ovrautoid',`bolattendance`='$ignatt', `readertype`='$reader',`area`='$area', ";
							$sqlquery.="`store`='$site',`region`='$region', `notif_name`='$notifname', `notif_email`='$notifemail', ";
							$sqlquery.="`spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', `nik`='$nik', ";
							$sqlquery.="`JSHK`='$jshk',`Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id'";													
						}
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
						$sqlquery="INSERT INTO `tbempinfa`(`empid`, `firstname`, `midname`, `lastname`, `cardid`, `userid`, `passid`, 
									`companyid`, `divisionid`, `subdivid`, `deptid`, `subdeptid`, `positionid`, `titleid`, `jobdesc`,
									`hiredate`, `resigndate`, `empstsid`, `shiftid`, `groupid`, `updated`, `username`, `supervisor`, 
									`imagedir`, `imagesignature`,`resign_aktif`, `empcatid`, `annualleave`, `leavecredits`, `maxcredits`, 
									`ovrautoid`, `email`, `bolattendance`, `readertype`, `empgrade`,`area`,`store`,`region`, `spv_email`, 
									`notif_name`, `notif_email`, `placeofjob`, `empactive`, `pointofdate`,`nik`, `JSHK`, `Asuransi`,
									`taxid`,`jamsostek`,`bpjs`) 
									VALUES ('$empid','$firstname','$midname','$lastname','$cardid','$userid','$passid','$companyid',
									'$divisionid','$subdivid','$deptid','$subdeptid','$positionid','$titleid','$jobdesc','$datepicker',
									'$datepicker2','$empstsid','$shiftid','$groupid','$now','$keico_username','$supervisor','$file_content', 
									'$file_content2','c','$empcatid', '$annualleave','$leavecredits','$maxcredits','$ovrautoid','$email',
									'$ignatt', '$reader','$empgrade','$area','$site','$region', '$emailspv','$notifname','$notifemail',
									'$placeofjob', '$empactive','$dtjoin','$nik','$jshk','$asuransi','$taxid','$jamsostek','$bpjs')";				
						
						$aktif=0;
					}else{
						$msg="You don't have access to write data..";	
						echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
					}
				}
			}
			
			$passid=decrypt($passid);
			
			//echo $sqlquery."<br/>"; exit;
			$hasil="";
			
			$hasil=sql_query($sqlquery);   
			
			
			if ($hasil){//imagedir
				if(empty($msg)){				
					// Insert or Update History Employee
					$id=(getMyCookies("empidcookies") == "")? $empid: getMyCookies("empidcookies");
					checking_history($id);
					$passid=encrypt($passid);
					
					if(!isset($grpreport)){		
						$grpreport="";
					}
					
					if($new=="" && $new2==""){
						$query="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
								`firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
								`userid`='$userid', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
								`subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
								`titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `supervisor`='$supervisor', 
								`empstsid`='$empstsid', `shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', 
								`placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
								`maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `empcatid`='$empcatid', 
								`empclass`='$empclass', `empgrade`='$empgrade', `ovrautoid`='$ovrautoid',
								`bolattendance`='$ignatt', `readertype`='$reader', `grpreport`='$grpreport'".$filesave.",
								`area`='$area',`store`='$site', `notif_name`='$notifname', `notif_email`='$notifemail', 
								`spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', `nik`='$nik', 
								`JSHK`='$jshk',`Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' 
								WHERE `empid`='$id' AND `updated`='".date("Y-m-d")."'";
								
					}else if($new=="" && $new2!=""){
						$query="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
								`firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
								`userid`='$userid', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
								`subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
								`titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `supervisor`='$supervisor', 
								`empstsid`='$empstsid', `shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', 
								`placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
								`maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `empcatid`='$empcatid', 
								`empclass`='$empclass', `empgrade`='$empgrade', `ovrautoid`='$ovrautoid', 
								`bolattendance`='$ignatt', `readertype`='$reader', `grpreport`='$grpreport'".$filesave.",
								`area`='$area',`store`='$site',`region`='$region' , `notif_name`='$notifname', `notif_email`='$notifemail', 
								`spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', `nik`='$nik', 
								`JSHK`='$jshk',`Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',`bpjs`='$bpjs' , `reason`='$reason'
								WHERE `empid`='$id' AND `updated`='".date("Y-m-d")."'";
								
					}else if($new!="" && $new2){
						$query="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
								`firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
								`userid`='$userid', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
								`subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
								`titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `supervisor`='$supervisor', 
								`empstsid`='$empstsid', `shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', 
								`placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
								`maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `empcatid`='$empcatid', 
								`empclass`='$empclass', `empgrade`='$empgrade', `ovrautoid`='$ovrautoid', `bolattendance`='$ignatt',
								`readertype`='$reader', `grpreport`='$grpreport'".$filesave.",`area`='$area',`store`='$site' , 
								`notif_name`='$notifname', `notif_email`='$notifemail', `spv_email`='$emailspv', `empactive`='$empactive', 
								`pointofdate`='$dtjoin', `nik`='$nik', `JSHK`='$jshk', `Asuransi`='$asuransi',`taxid`='$taxid',
								`jamsostek`='$jamsostek',`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id' AND `updated`='".date("Y-m-d")."'";
					}else{
						$query="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
								`firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
								`userid`='$userid', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
								`subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
								`titleid`='$titleid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `supervisor`='$supervisor', 
								`empstsid`='$empstsid', `shiftid`='$shiftid', `groupid`='$groupid', `email`='$email', 
								`placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
								`maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `empcatid`='$empcatid',`empclass`='$empclass',  
								`empgrade`='$empgrade', `ovrautoid`='$ovrautoid', `bolattendance`='$ignatt', `readertype`='$reader', 
								`grpreport`='$grpreport',`area`='$area',`store`='$site',`region`='$region' , `notif_name`='$notifname', 
								`notif_email`='$notifemail', `spv_email`='$emailspv', `empactive`='$empactive', `pointofdate`='$dtjoin', 
								`nik`='$nik', `JSHK`='$jshk', `Asuransi`='$asuransi',`taxid`='$taxid',`jamsostek`='$jamsostek',
								`bpjs`='$bpjs', `reason`='$reason' WHERE `empid`='$id' AND `updated`='".date("Y-m-d")."'";
					}
					
					
					
					
					
					sql_query($query);
					//==========================================================================
					// echo "1023 =>".$id."==".$empid."<br/>";
					if($aktif==0)
						Log_User("Add", $hal, $empid);
					else
						Log_User("Update", $hal,  $empid);					
						
						//echo "940 a ".$empactivelog." - b ".$empactive."<br/>";
					// if($id != $empid){
						Log_User("Update", "Change ID", $id." To ".$empid);
						
						@rename($destination . getMyCookies("empidcookies") . ".jpg", $destination . $empid . ".jpg");
						@rename($destination2 . getMyCookies("empidcookies") . ".jpg", $destination2 . $empid . ".jpg");
						
						$query="UPDATE `tbempinfa` SET `imagedir` = '". $destination . $empid . ".jpg', `imagesignature` = 
								'".$destination2 . $empid .".jpg' WHERE `empid` = '{$empid}'";
						sql_query($query);  
						
						$query="SELECT * FROM `tbempinfa` WHERE `empid` = '{$empid}'";
						$mysql=sql_query($query);  
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC); 
						
						if(!empty($r["imagedir"])):
							if(!isset($r['imagedir'])){
								$r["imagedir"]="";
							}
							$types=explode(".", $r["imagedir"]);
							// print_r($types);
							// if(is_array($types)){
								$type="." . $types[count($types) - 1];
							// }						
							if(@file_exists($r["imagedir"]))
								@rename($r["imagedir"], $destination . $empid . $type);
							
							$query="UPDATE `tbempinfa` SET `imagedir` = '". $destination . $empid . $type . " WHERE `empid` = '{$empid}'";
							sql_query($query);  
						endif;
						
						/*if(!empty($r["imagesignature"])):
							$types2=explode(".", $r["imagesignature"]);
							$type2="." . $types2[count($types2)];
													
							if(@file_exists($r["imagesignature"]))
								@rename($r["imagesignature"], $destination2 . $empid . $type2);
							
							$query="UPDATE `tbempinfa` SET `imagesignature` = '". $destination2 . $empid . $type2 . "'";
							$query.=" WHERE `empid` = '{$empid}'";
							sql_query($query);  
						endif;*/
					// }
					
					// echo $query;
					// exit;
					
					// Ubah Emp ID yang terdapat pada data log karyawan
					$query="update `tbempappointltra` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempcareera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempcertificatea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempeducationa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempexprhista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempfamilya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempinfa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbemplanguagea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempmistakea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempmutationa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					/*$query="update `tbemppersinfa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);*/
					$query="update `tbemprecrslta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempsicksa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbempskillsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbemptraininga` set `empid` = '$empid' where `empid` = '$id'";		
					sql_query($query);		
					
					// Ubah Emp ID yang terdapat pada data absensi
					$query="update `tbalatepermita` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaleavea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbamonthlytsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaoutpermita` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaovertimea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbarawdata` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbareentrypera` set `empid` = '$empid' where `empid` = '$id'";		
					sql_query($query);
					
					// Ubah Emp ID yang terdapat pada data gaji
					$query="update `tbpaydetailsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbpayloanorda` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbpayloantrka` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbpaymissionallwnca` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbpayprocessa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbpayreimbursea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
									
					// Ubah Emp ID yang terdapat pada data penilaian
					$query="update `tbaprcoreanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaprempa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaprquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaprquesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbaprquestlistempa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
									
					// Ubah Emp ID yang terdapat pada data latihan
					$query="update `tbtraactemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraactuala` set `moderator` = '$empid' where `moderator` = '$id'";
					sql_query($query);
					
					$query="select * from `tbtraattsa`";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
						if(!isset($r['attende'])){		
							$r['attende']="";
						}
						$list=str_replace($id, $empid, $r['attende']);
						
						$query="update `tbtraattsa` set `attendee` = '$list' where `norequest` = '".$r['norequest']."'";
						sql_query($query);
					}
					
					$query="update `tbtraevalattendeea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraevalattendeea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraplana` set `moderator` = '$empid' where `moderator` = '$id'";
					sql_query($query);
					
					$query="update `tbtraplanemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtraquesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtrareqemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbtramentora` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="select * from `tbtraattsa`";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
						if(!isset($r['attende'])){		
							$r['attende']="";
						}
						$list=str_replace($id, $empid, $r['attende']);
						
						$query="update `tbtraattsa` set `attendee` = '$list', `empid` = '$empid' where `norequest` = '".$r['norequest']."'";
						sql_query($query);
					}
									
					// Ubah Emp ID yang terdapat pada data perencanaan kerja
					$query="update `tbplandetailsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplandutiesa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanjobdesca` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanjobplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbplanrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					// echo "1235 <br/>";
					
					// Ubah Emp ID yang terdapat pada data pelamar kerja
					$query="update `tbrctdutiesa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctotherreqa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplandutiesa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplanothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplanphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplanqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctplanrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctrequesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					$query="update `tbrctrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					// saveLog();
					
					//save log status activ not active
					if($empactive<>$empactivelog){
						$dtnow=date("Y-m-d H:i:sa");
						$dtsts=date("Y-m-d");
						$usr=getMyCookies("keico_username");
						$query="INSERT INTO `tbempactivelog`(`empid`,`datet`,`status`,`descr`,`updated`,
						`username`) VALUES ('$empid','$dtsts','$empactive','from employee master data','$dtnow',
						'$usr')";
						//echo "1227 ".$query."<br/>";exit;
						sql_query($query);
					}
					//==========
					
					if(!isset($upload)){		
						$upload="";
					}
					if($upload == 1){ 
						@unlink("image/picture/employee/" . $empid . "_temp." . filetype($tempImg));
						@unlink("image/picture/employee/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg));
						@unlink("image/picture/sign/" . $empid . "_temp." . filetype($tempImg2));
						@unlink("image/picture/sign/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg2));
					}
					
					//exit;
					
					echo "<script language='javascript'>
							alert('Save process success..'); 
							window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php';
						  </script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		endif;
		
		clearMyCookies("empid");
		clearMyCookies("firstname");
		clearMyCookies("midname");
		clearMyCookies("lastname");
		clearMyCookies("cardid");
		clearMyCookies("userid");
		clearMyCookies("password");
		clearMyCookies("companyid");
		clearMyCookies("positionid");
		clearMyCookies("divisionid");
		clearMyCookies("deptid");
		clearMyCookies("titleid");
		clearMyCookies("jobdesc");
	}
	
	function save_transfer(){
		global $keico_username; global $now; global $msg; global $empid; global $firstname; global $midname; global $lastname;
		global $cardid; global $userid; global $passid; global $companyid; global $divisionid; global $subdivid; global $deptid;
		global $subdeptid; global $positionid; global $titleid; global $jobdesc; global $datepicker; global $datepicker2;
		global $empstsid; global $shiftid; global $groupid; global $email;global $placeofjob;global $annualleave;  
		global $leavecredits; global $maxcredits; global $leaveupdate;global $empcatid; global $empclass; global $empgrade; 
		global $ovrautoid;global $logquery;global $imagedir; global $supervisor;global $fndmenu; global $arrmenuupd; global $arrmenuwrt; 
		global $hal; global $resign_aktif;global $ignatt; global $grpreport; global $point_hire;global $groupcutoff; global $reader; 
		global $filesave2;global $area; global $site;
		
		//simpan yg baru saja
		$noletter=date("YmdHis").$empid;
		//sql_query("DELETE FROM `tbemptransfera` WHERE `empid`='$empid'");
		sql_query("INSERT INTO `tbemptransfera` (`empid`, `notransfer`, `date_active`, `type_transfer`, 
		`new_companyid`, `new_positionid`, `new_divisionid`, `new_deptid`, `new_spv`, `new_place`, 
		`new_level`, `reason`, `updated`, `username`, `approved`, `date_acc`, `acc_name`, `new_grade`) 
		VALUES ('$empid', '$noletter', '".date("Y-m-d")."', 'NEW', '$companyid', '$positionid', 
		'$divisionid', '$deptid', '$supervisor', '$placeofjob', '$titleid', 'Inputan baru', 
		'".date("Y-m-d")."', '$keico_username', 'C', '".date('Y-m-d')."', '$keico_username', '$empgrade')");
		
	}
	
	function createQuery(){
		global $keico_username; global $now; global $msg; global $empid; global $firstname; global $midname; global $lastname;
		global $cardid; global $userid; global $passid; global $companyid; global $divisionid; global $subdivid; global $deptid;
		global $subdeptid; global $positionid; global $titleid; global $jobdesc; global $datepicker; global $datepicker2;
		global $empstsid; global $shiftid; global $groupid; global $email; 
		global $placeofjob;global $annualleave; global $leavecredits; global $maxcredits; global $leaveupdate; 
		global $empcatid; global $empclass; global $empgrade; global $ovrautoid; global $supervisor; global $resign_aktif;	
		global $logquery;global $groupcutoff;global $area; global $site;
		
		$logquery="INSERT INTO `tbempinfa`(`empid`, `firstname`, `midname`, `lastname`, `cardid`, `userid`,`passid`, `companyid`,  ";
		$logquery.="`divisionid`, `subdivid`, `deptid`, `subdeptid`, `positionid`, `titleid`, `jobdesc`, `hiredate`,  `empstsid`, ";
		$logquery.="`shiftid`, `groupid`,`updated`, `username`, `supervisor`,`resign_aktif`, `empcatid`, `annualleave`, `leavecredits`, ";
		$logquery.="`maxcredits`, `ovrautoid`, `email`,`empgrade`,`area`,`store`) VALUES ( ";
		$logquery.="'$empid', '$firstname', '$midname', '$lastname', '$cardid', '$userid', '$passid', '$companyid', '$divisionid', ";
		$logquery.="'$subdivid', '$deptid', '$subdeptid', '$positionid', '$titleid','$jobdesc', '$datepicker', '$empstsid', ";
		$logquery.="'$shiftid', '$groupid', '".date("Y-m-d H:i:s")."', '$keico_username', '$supervisor', 'c', '$empcatid', ";
		$logquery.="'$annualleave', '$leavecredits', '$maxcredits', '$ovrautoid', '$email',' '$empgrade','$area','$site')";
	}
	
	// echo "1147 =>".$empid."<br/>";
	
	function saveLog(){
		global $logquery;
		
		sql_query($logquery);
	}

	if(empty($datepicker) || $datepicker== '0000-00-00' || $datepicker=="NULL"){$datepicker="";}
	if(empty($datepicker2) || $datepicker2=="0000-00-00" || $datepicker2=="NULL"){$datepicker2="";}
	if(empty($dtjoin) || $dtjoin=="0000-00-00" || $dtjoin=="NULL"){$dtjoin="";}
	if(empty($registerdatejamsostek) || $registerdatejamsostek=='0000-00-00' || $registerdatejamsostek=='NULL'){$registerdatejamsostek="";}
	if(empty($companyid)){$companyid=$companyids;}
	
	// echo "masuk";
	// exit;
?>
<html>
<head>
	<title>Employee -> Master Employee</title>
	<?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
	<script language="javascript" type="text/javascript">
		$(function() {
			if(($("#datepicker2").val()=="2040-12-01") || ($("#datepicker2").val()=="")){
				
				$("#datepicker2").attr("style","display:none");
				$("#image_resign").attr("style","display:none");
			}else{
				$("#chkresign").prop("checked","checked");
			}
		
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
				
			$( "#datepicker4" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
		
			$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
		
			$( "#dtjoin" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
		
			$( "#dtjoin" ).datepicker( "option", "showAnim", "slideDown" );

			$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
		
		
			$("img#imgUpload").click(function(){
				$("input#image").click();
			});
		
			$("input#image").change(function(){
				var formData=new FormData($('#frmTable')[0]);
				var inputs = $("input[type=file]");
				files = [];
				
				for (var i = 0; i < inputs.length; i++){
					files.push(inputs.eq(i).prop("files")[0]);
				}
				
				formData.append("image", files);
				
				$.ajax({
					url: "common/function/uploadImg.php?action=upload&id=employee",
					type: "POST",
					data: formData,
					success: function(data){
						$("img#img").attr("src", data);
						$("input#logoImg").val(data);
					},
					contentType: false,
					processData: false
				});
			});
		
			$("img#imgUpload2").click(function(){
				$("input#image2").click();
			});
		
			$("input#image2").change(function(){
				var formData=new FormData($('#frmTable')[0]);
				var inputs = $("input[type=file]");
				files = [];
				
				for (var i = 0; i < inputs.length; i++){
					files.push(inputs.eq(i).prop("files")[0]);
				}
				
				formData.append("image2", files);
				
				$.ajax({
					url: "common/function/uploadImg.php?action=upload&id=sign",
					type: "POST",
					data: formData,
					success: function(data){
						$("img#img2").attr("src", data);
						$("input#logoImg2").val(data);
					},
					contentType: false,
					processData: false
				});
			});
		});
	
		function aurora(){
			var A=document.getElementById('empid').value;
			document.getElementById('userid').value=A;
		}
	
		function cekDate(varID, varID2, varID3){
			var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
			var el= document.getElementById(varID);
			var el2= document.getElementById(varID2);
			var el3= document.getElementById(varID3);
			var M= el.value.match(re);
			var M2= el2.value.match(re);
			var M3= el3.value.match(re);
			if(!M){alert('Date not valid..'); return false;}
			if(!M2){alert('Date not valid..'); return false;}
			if(!M3){alert('Register date not valid..'); return false;}
		}
		
		function tanyasave(){
			var empid=document.getElementById("empid").value.replace(" ","");
	  
			if (empid!=""){
				if(confirm("Do yo want to save data ?")){
					return validData();
				}else{
					return false;
				}
			}else{			
				return false;
			}
		}
		
		function validData(){
			
			var a=document.getElementById("empid").value;
			var b=document.getElementById("firstname").value;
			var c=document.getElementById("userid").value;
			var d=document.getElementById("companyid").value;
			var e=document.getElementById("deptid").value;
			var f=document.getElementById("positionid").value;
			var h=document.getElementById("divisionid").value;
			var i=document.getElementById("datepicker").value;
			var j=document.getElementById("empcatid").value;
			var k=document.getElementById("empstsid").value;
			var l=document.getElementById("ovrautoid").value;
			var m=document.getElementById("shiftid").value;
			
			//alert(l);
			
			if(b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")=="" || f.replace(" ","")==""|| h.replace(" ","")=="" || i.replace(" ","")=="" || j.replace(" ","")=="" || k.replace(" ","")=="" || l.replace(" ","")=="" || m.replace(" ","")==""){
				if(b==""){
					document.getElementById("firstname").setAttribute("style","border-color:#ff0000");
				}
				
				if(c==""){
					document.getElementById("userid").setAttribute("style","border-color:#ff0000");
				}
				
				if(d==""){
					document.getElementById("companyid").setAttribute("style","border-color:#ff0000");
				}
				
				if(e==""){
					document.getElementById("deptid").setAttribute("style","border-color:#ff0000");
				}
				
				if(f==""){
					document.getElementById("positionid").setAttribute("style","border-color:#ff0000");
				}
				
				/*if(g==""){
					document.getElementById("titleid").setAttribute("style","border-color:#ff0000");
				}*/
				
				if(h==""){
					document.getElementById("divisionid").setAttribute("style","border-color:#ff0000");
				}
				
				if(i==""){
					document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
				}
				
				if(j==""){
					document.getElementById("empcatid").setAttribute("style","border-color:#ff0000");
				}
				
				if(k==""){
					document.getElementById("empstsid").setAttribute("style","border-color:#ff0000");
				}
				
				if(l==""){
					document.getElementById("ovrautoid").setAttribute("style","border-color:#ff0000");
				}
				
				if(m==""){
					document.getElementById("shiftid").setAttribute("style","border-color:#ff0000");
				}
					
				alert ("Required data is empty...");
				return false;
			}
			
			if (document.getElementById("resign_aktif").checked == false) {
				return cekDate("datepicker", "datepicker2", "dtjoin");
			}
		}
	
		function showWait(){
			var wait=document.getElementById("wait").style;
			var content=document.getElementById("content").style;
			var container=document.getElementById("container").style;
			wait.visibility="visible";
			wait.top="75px";
			content.visibility="hidden";
			container.visibility="hidden";
		}
		
		function showDefault(){
			document.getElementById("container").style.visibility="visible";	
			document.getElementById("srcEMP").style.visibility="visible";	
			document.getElementById("srcEMP2").style.visibility="visible";
			var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
			var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
		}
		
		function showFind(){
			document.getElementById("container").style.visibility="hidden";	
			document.getElementById("srcEMP").style.visibility="visible";	
			//document.getElementById("srcEMP2").style.visibility="visible";
			var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
			var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			//var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
			var empid = $('#empid').val();
			var firstname = $('#firstname').val();
			var midname = $('#midname').val();
			var lastname = $('#lastname').val();
			var cardid = $('#cardid').val();
			var userid = $('#userid').val();
			var password = $('#password').val();
			var companyid = $('#companyid').val();
			var positionid = $('#positionid').val();
			var divisionid = $('#divisionid').val();
			var deptid = $('#deptid').val();
			// var titleid = $('#titleid').val();
			var jobdesc = $('#jobdesc').val();
			
			$.ajax({
				type:"POST",
				url:"employee.php?menu=tbempinfa.php",
				data:"empid="+empid+"&firstname="+firstname+"&midname="+midname+"&lastname="+lastname+"&cardid="+cardid+"&userid="+userid+"&password="+password+"&companyid="+companyid+"&positionid="+positionid+"&divisionid="+divisionid+"&deptid="+deptid+"&titleid="+titleid+"&jobdesc="+jobdesc
			});
		}
		
		function showFind2(){
			document.getElementById("container").style.visibility="hidden";	
			document.getElementById("srcEMP2").style.visibility="visible";
			var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
			var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
		}

		function ValidateEmail(inputText){  
			var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;  
				if(inputText.value.match(mailformat)){  
					document.frmTable.email.focus();  
					return true;  
				}else{  
					alert("You have entered an invalid email address!");  
					document.frmTable.email.focus();  
					return false;  
				}  
		}
		
		function myOpenWindow(varfile, idfile) {
			myWindowHandle = window.open(varfile ,'myWindowName','resizable,status,scrollbars=yes,width=1100,height=900,top=80,left=80');
		}

		function showUpload(){
			
			$("div#uploadImg").css("display", "block");
		}
		
		function hideUpload(){
			$("div#uploadImg").css("display", "none");
		}
		
		function showUpload2(){
			$("div#uploadImg2").css("display", "block");
		}
		
		function hideUpload2(){
			$("div#uploadImg2").css("display", "none");
		}
		
		function defaultresign(){
			var stat_check=$("#chkresign").prop("checked");
			//alert(stat_check);
			if(stat_check==true){
				 // alert('True');
				$("#datepicker2").attr("style","display:block");
				$("#image_resign").attr("style","display:block");
			}else{
				 //alert('False');
				document.getElementById('datepicker2').value="";
				$("#datepicker2").attr("style","display:none");
				$("#image_resign").attr("style","display:none");
			}
		}
		function defaultactive(){
			var stat_check=$("#chkdtactive").prop("checked");
			//alert(stat_check);
			if(stat_check==true){
				 // alert('True');
				$("#dtactive").attr("style","display:block");
				$("#image_dtactive").attr("style","display:block");
			}else{
				 //alert('False');
				document.getElementById('dtactive').value="";
				$("#dtactive").attr("style","display:none");
				$("#image_dtactive").attr("style","display:none");
			}
		}
		
		function ajax_change(){
			var empid=$("#empid").val();
			var empstsid=$("#empstsid").val();
			var empcatid=$("#empcatid").val();
			var ovrautoid=$("#ovrautoid").val();
			var reader=$("#reader").val();
			var shiftid=$("#shiftid").val();
			var groupid=$("#groupid").val();
			var placeofjob=$("#placeofjob").val();
			var area=$("#area").val();
			var site=$("#site").val();
			var email=$("#email").val();
			var ignatt=$("#ignatt").val();
			var region=$("#region").val();
			var datepicker=$("#datepicker").val();
			var dtjoin=$("#dtjoin").val();
			
			var jobdesc = CKEDITOR.instances.jobdesc.getData();
			
			// var value = editor.getData();
			
			$.ajax({
				type:"POST",
				url:"employee.php?menu=tbempinfa.php",
				data:"empid="+empid+"&empstsid="+empstsid+"&empcatid="+empcatid+"&ovrautoid="+ovrautoid+"&reader="+reader+"&shiftid="+shiftid+"&groupid="+groupid+"&placeofjob="+placeofjob+"&area="+area+"&site="+site+"&email="+email+"&ignatt="+ignatt+"&region="+region+"&datepicker="+datepicker+"&jobdesc="+jobdesc+"&dtactive="+dtactive
			});
		}
		
		$(document).ready(function(){
		});

		function viewList(A){
			// alert(A);
			document.getElementById("controlFrm").style.visibility="visible";
			$("#controlFrm").show("slow");	
			$(".btn_select_"+A).css('visibility', 'visible');
			// $("#btn_select_1").show(
			$("#dtTable").load("dataTable.php");
			document.getElementById("status_list_emp").value=A;
		}

		function viewList2(){
			// alert(A);
			document.getElementById("controlFrm2").style.visibility="visible";
			$("#controlFrm2").show("slow");	
			// $(".btn_select_"+A).css('visibility', 'visible');
			// $("#btn_select_1").show(
			
		}
		
		function hideList(){
			$("#controlFrm").hide("slow");	
			var A= document.getElementById("status_list_emp").value;
		
			$(".btn_select_"+A).css('visibility', 'hidden');
		}
		
		function hideList2(){
			$("#controlFrm2").hide("slow");	
			// var A= document.getElementById("status_list_emp").value;
		
			// $(".btn_select_"+A).css('visibility', 'hidden');
		}
				
		function tes(A){
			var count = document.getElementById('count').value;
			var superemp= document.getElementById('superemp'+A).value;
			var superemail= document.getElementById('superemail'+A).value;
			// alert(superemp);
			
			document.getElementById('supervisor').value=superemp;
			document.getElementById('emailspv').value=superemail;
			hideList();
			
		}
				
		function tes2(A){
			var count = document.getElementById('count').value;
			var superemp= document.getElementById('superemp'+A).value;
			var superemail= document.getElementById('superemail'+A).value;
			// alert(superemp);
			
			document.getElementById('notifname').value=superemp;
			document.getElementById('notifemail').value=superemail;
			hideList2();
			
		}
		function isNumber(evt) {
				  var theEvent = evt || window.event;
				  var key = theEvent.keyCode || theEvent.which;
				  key = String.fromCharCode(key);
				  if (key.length == 0) return;
				  var regex = /^[0-9\b]+$/;
				  if (!regex.test(key)) {
					  theEvent.returnValue = false;
					  if (theEvent.preventDefault) theEvent.preventDefault();
				  }
		}
		function isNumberA(evt) {
				  var theEvent = evt || window.event;
				  var key = theEvent.keyCode || theEvent.which;
				  key = String.fromCharCode(key);
				  if (key.length == 0) return;
				  var regex = /^[0-9.\b]+$/;
				  if (!regex.test(key)) {
					  theEvent.returnValue = false;
					  if (theEvent.preventDefault) theEvent.preventDefault();
				  }
		}
</script>
<script src="ckeditor/ckeditor.js"></script>
<style type="text/css">
.select{
	min-width: 155px;	
}
			#markUpload{
				position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
			}
			
			#markUpload2{
				position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
			}
			
			#imgUpload{
				position: absolute; left: 40px; top: 80px; cursor: pointer;
			}
			
			#imgUpload2{
				position: absolute; left: 40px; top: 80px; cursor: pointer;
			}
</style>
</head>
<?php
	if(!isset($load)){
		$load="";
	}
	
	
?>
<body id="content" <?php echo $load;?>>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data</div>
	<form method="POST" action="<?php echo $uri;?>?menu=tbempinfa.php&action=change" id="frmTable" name="frmTable" enctype="multipart/form-data">
		<div id='container' style="margin-top:20px; margin-top:20px;">
			<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
			<table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9;">
				<tr>
					<td height="30" style="height: 25px; line-height: 25px; color: #FFF; background: #116B8D; padding: 0px 5px; font-weight: bold;" align="center"><strong>Picture</strong></td>
				</tr>
				<tr>
					<td align="center" height="135">
						<img src="function_file/function_setimage.php?action=employee&id=<?php echo $empid;?>" alt="Employee Images" width="100" height="125" style="border:#CCC 1px solid; margin: 0 5px; border-radius: 11px;" title="  change image  " longdesc="image/default.jpg" <?php if(strtolower($keico_username)<>"everyone"){echo "onMouseover='showUpload()'";}?> id="img" />
						<div id="uploadImg" style="display: none;" onMouseOut="hideUpload();">
							<div id="markUpload"></div>
							<img id="imgUpload" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" />
						</div>
					</td>
				</tr>
			</table>
			<!--
			<table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; top:200px; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9; margin-top: 20px;">
				<tr>
					<td height="30" style="height: 25px; line-height: 25px; color: #FFF; background: #116B8D; padding: 0px 5px; font-weight: bold;" align="center"><strong>Sign</strong></td>
				</tr>
				<tr>
					<td align="center" height="95">
						<img src="function_file/function_setimage.php?action=sign&id=<?php echo $empid;?>" alt="Employee Images" width="100" height="85" style="border:#CCC 1px solid; margin: 0 5px; border-radius: 11px;" title="  change image  " longdesc="image/default.jpg" onMouseover="showUpload2()" id="img2" />
						<div id="uploadImg2" style="display: none;" onMouseOut="hideUpload2();">
							<div id="markUpload2"></div>
							<img id="imgUpload2" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" />
						</div>
					</td>
				</tr>
			</table>-->
			
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
					 if(getMyCookies("empidcookies")==""){
						 // echo "2037 =>".$code."<br/>";
					?>
					<tr>
						<td height="5">
							<strong>Division Code</strong>
						</td>
						<td>
							<select onChange="frmTable.submit()" name="code" id="code">
								<option value=""></option>
								<?php
								$S="SELECT * FROM `tbtdivisiona`";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
									if($code==$D['divisionid']){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
								?>
									<option <?php echo $ya;?> value="<?php echo $D['divisionid'];?>"><?php echo $D['divisionname'];?></option>
								<?php
								}
								?>
							</select>
						</td>
					</tr>
					<?php
					}
					?>
					<tr>
						<!--<td width="154" height="25"><strong>Employee ID</strong><span style="color:#F00000">*</span></td>-->
						<td width="154" height="25"><strong>USER ID</strong><span style="color:#F00000">*</span>
						<td width="263" >
							<input maxlength="8" onChange="aurora();" id="empid" onKeyUp="aurora();" name="empid" type="text" id="empid" onKeyPress="aurora();" value="<?php echo $empid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?> <?php echo $read;?> maxlength="20"/> 
							<input type="hidden" name="id_emp" id="id_emp" value="<?php echo $id_emp;?>">
						</td>
						<td width="153"><strong>NIK <?php echo $data['imagedir'];?></strong><span style="color:#F00000">*</span></td>
						<td>
							<?php 
								if(!isset($nik)){
									$nik="";
								}
							?>
							<input name="nik" type="text" id="nik" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NotSpace(event)" placeholder="Enter Number value only (20 max)"value="<?php echo $nik; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?> maxlength="12"/>
						</td>
					</tr>
					<tr>
						<td height="25"><strong>First Name</strong><span style="color:#F00000">*</span></td>
						<td>
							<input name="firstname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34" maxlength="16" placeholder="Enter letter only (16 max)"/>
						</td>
						<td width="153"><strong>Card ID <?php echo $data['imagedir'];?></strong></td>
						<td>
							<input name="cardid" type="text" id="cardid" onKeyPress="return isNumber(event)" placeholder="Enter Number value only (12 max)"value="<?php echo $cardid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?> maxlength="12"/>
						</td>
					</tr>
					<tr>
						<td width="154" height="25"><strong>Mid Name</strong></td>
						<td>
							<input name="midname" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34" id="midname" maxlength="16" placeholder="Enter letter only (16 max)"/>
						</td>					   
						<td style="display:none"><strong>User ID</strong><span style="color:#F00000">*</span></td>
						<td style="display:none">
							<input name="userid" type="text" id="userid" onKeyPress="return isNumber(event)" placeholder="Enter Numeric value only (12 Max)" value="<?php echo $userid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Last Name</strong></td>
						<td>
							<input name="lastname" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return StringOnly(event)" value="<?php echo $lastname; ?>" size="34" id="lastname" maxlength="16" placeholder="Enter letter only (16 max)"/>
						</td>
						<input type="file" name="image" id="image" style="display: none;" />
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="logoImg" id="logoImg" style="display: none;" />
						<!--<td><strong>Password</strong></td>
						<td valign="top">
							<input name="passid" type="password" onKeyPress="return NotSpace(event)" value="<?php for($a=1;$a<=strlen($passid);$a++){echo "*";} ?>" size="34" autocomplete="off" id="password"  />
							<input name="passid2" type="hidden" autocomplete="off" onKeyPress="return NotSpace(event)" value="<?php echo encrypt($passid); ?>" size="34" readonly  />
							
							
							<input type="file" name="image2" id="image2" style="display: none;" />
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="logoImg2" id="logoImg2" style="display: none;" />
						</td>-->
					</tr>
					<tr>
						<td height="15" colspan="4"></td>
					</tr>
					
					<tr>
						<td colspan="4">
							<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
								<tr>
									<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Company Information</strong></td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
								<tr>
									<td width="154" height="27" style="padding-left:3px;"><strong>Company</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td width="270" style="padding:0">
										<?php
											$S="SELECT * FROM `tbemptransfera` where `empid`='$empid' and `approved`='C'";
											$Q=sql_query($S);
											$C=sql_num_rows($Q);
											
											if(strtolower($keico_username)!="everyone"){
												if($C<=1){
										?>
													<select name="companyid" id="companyid" onChange="frmTable.submit();" class="select" style="width:15px;">
														
														<?php //<option value=""></option>
														  $pecah_company=explode(",",$companyids);
														  $id_company=$pecah_company[0];
														  $sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$id_company' order by `branchfr`, `branchfrid` asc";
														  $Rquery=sql_query($sqlquery);
														  while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
															  $compName=$data['companyname'];
															  $company=$data['companyid'].','.$data['companyname'];
															  $fnd=@array_search($compName, $ArrComp);
																  $ya=(strtolower($company)== strtolower($companyid))?"selected":"";
																  echo "<option value=\"$company\" $ya>$compName</option>";
														  } 
														?>
													</select>
										<?php	}else{
													list($cid,$cname)=explode(",",$companyid);
													echo "<input type=\"text\"  value=\"$cname\" size=\"34\" style=\"background:#FFF;\" readonly />";
													echo "<input type=\"hidden\" name=\"companyid\" value=\"$companyid\" size=\"34\" style=\"background:#FFF;\" readonly />";
												}
											}else{
												list($cid,$cname)=explode(",",$companyid);
												echo "<input type=\"text\" value=\"$cname\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"companyid\" value=\"$companyid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
									<td height="27" style="padding-left:3px;"><strong>Division</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td style="padding:0">
									<?php
										$positions=@explode(",", $positionid);
										$posid=$positions[0];
										//echo "1973 ".$C." - ".$companyids."<br/>";
										//$companyid=$companyids;
										if(strtolower($keico_username)!="everyone"){
											if($C<=1){
									?>
												<select name="divisionid" id="divisionid" onChange="frmTable.submit();" class="select">
									<?php 				
													echo "<option value=\"\"></option>";
													$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid' ORDER BY divisionname";
													// echo "1980 ".$sqlquery."<br/>";
													$Rquery=sql_query($sqlquery);
													while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
													  $divName=$data['divisionname'];
													  $div=$data['divisionid'].','.$data['divisionname'];
													  $fnd=@array_search($divName,$ArrDiv);
														  $ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
														  echo "<option value=\"$div\" $ya>$divName</option>";
													}
									 ?>			</select>												
									 <?php
											}else{
												list($did,$dname)=explode(",",$divisionid);
												echo "<input type=\"text\" value=\"$dname\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										}else{
											list($did,$dname)=explode(",",$divisionid);
											echo "<input type=\"text\" value=\"$dname\" size=\"34\" style=\"background:#FFF;\" readonly />";
											echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
										}
									?>
									</td>			  
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>Position</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td style="padding:0">
										<?php								
											if(strtolower($keico_username)!="everyone"){
												if($C<=1){
										?>
													<select name="positionid" id="positionid" class="select" style="width:10px;">
														<option value=""></option>
										<?php 		  
														$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `descr` asc";
														$Rquery=sql_query($sqlquery);
														$n=0;
														while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
														  $n++;
														  $arrPos[$n]=$data['positionid'].",".$data['descr'];
														}
														
														for($i=1;$i<=count($arrPos);$i++){ 
															$pos=$arrPos[$i];
															$pos_e=explode(",",$pos);
															$pos_name=$pos_e[1];
															$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
															echo "<option value=\"$pos\" $ya>$pos_name</option>";
														} 
										?>			</select>													
										<?php
												}else{
													list($pid,$pname)=explode(",",$positionid);
													echo "<input type=\"text\" value=\"$pname\" size=\"34\" style=\"background:#FFF;\" readonly />";
													echo "<input type=\"hidden\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
												}
											}else{
												list($pid,$pname)=explode(",",$positionid);
												echo "<input type=\"text\" value=\"$pname\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
									<td height="27" style="padding-left:3px;"><strong>Department</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td width="258" style="padding:0">
										<?php
											$positions=@explode(",", $positionid);
											$posid=$positions[0];
											//$companyid=$companyids;
											if(strtolower($keico_username)!="everyone"){
												if($C<=1){
										?>
													<select name="deptid" id="deptid" onChange="frmTable.submit();" class="select">
										<?php 
														$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$posid'";
														$Rquery=sql_query($sqlquery);
														while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
														  $levelpos=$data['grade'];
														}
														echo "<option value=\"\"></option>";
														$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ORDER BY deptname";
														$Rquery=sql_query($sqlquery);
														while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
															$deptName=$data['deptname'];
															$dept=$data['deptid'].','.$data['deptname'];
															$fnd=@array_search($deptName, $ArrDept);
															$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
															echo "<option value=\"$dept\" $ya> $deptName</option>";
														} 
										?>
													</select>
										<?php
												}else{
													list($deid,$dename)=explode(",",$deptid);
													echo "<input  value=\"$dename\" size=\"34\" style=\"background:#FFF;\" readonly />";
													echo "<input type='hidden' name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
												}
											}else{
												list($deid,$dename)=explode(",",$deptid);
												echo "<input type=\"text\" value=\"$dename\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
							</table>
						</td>
					</tr>
					
					<?php
					if($_GET['from']=="empresign"){
					?>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					
						<tr>
							<td colspan="4"> 
								<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
									<tr>
										<td bgcolor="#F3F3F3" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Reason of Resign</strong></td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
									<tr>
										<td height="25" align="center">
											<textarea name="reason" id="reason" cols="25" rows="10" style="width:99%; background:#FFF;"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?>><?php echo $reason; ?></textarea>
											
										</td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
								</table>
							</td>
						</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
					}
					?>
					
					
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
					if($keico_username!="everyone"){
					?>
						<tr>
							<td colspan="4"> 
								<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
									<tr>
										<td bgcolor="#F3F3F3" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Job Description</strong></td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
									<tr>
										<td height="25" align="center">
											<textarea onkeyup='CleanSpecialChar(this.value,this);ajax_change();' onKeyPress="return StringOnly(event)" name="jobdesc" id="jobdesc" cols="25" rows="10" style="width:99%; background:#FFF;"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?>><?php echo $jobdesc; ?></textarea>
											<script>
												CKEDITOR.replace('jobdesc' ,{
													toolbar: [
														{ name: 'document', groups: [ 'mode', 'document', 'doctools' ], items: ['Templates' ] },
														{ name: 'clipboard', groups: [ 'clipboard', 'undo' ], items: [] },
														{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ], items: [ 'Find', 'Replace', '-', 'SelectAll', '-' ] },
														{ name: 'forms', items: [] },
														'/',
														{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
														{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote',  '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
														{ name: 'links', items: [ 'Link', 'Unlink' ] },
														{ name: 'insert', items: [] },
														'/',
														{ name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
														{ name: 'colors', items: [ 'TextColor', 'BGColor' ] },
														{ name: 'tools', items: [] },
														{ name: 'others', items: [] },
														{ name: 'about', items: [] }
													]
												});
											</script>
										</td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
								</table>
							</td>
						</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td colspan="4"> 
							<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
								<tr>
									<td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Job Information</strong></td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>Employee Category</strong><span style="color:#F00000">*</span></td>
									<td>
									<?php
										if(strtolower($keico_username)!="everyone"){
									?>
											<select class="textbox select" name="empcatid" id="empcatid">
												<option value="">==Select One==</option>
									<?php 
												$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");//, "3,Honorer", "4,Expatriat");
												for($i=1; $i <= count($arrCategory); $i++){
													$ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
													$arrCategory_e=explode(",",$arrCategory[$i]);
													$arrCategory_name=$arrCategory_e[1];
													echo "<option value=\"".$arrCategory[$i]."\" $ya> ".$arrCategory_name."</option>";
												}
									?>		</select class="textbox">									
									<?php
										}else{
											echo "<input type=\"textbox\" name=\"empcatid\" value=\"$empcatid\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
									?>
									</td>
									<td><strong>Shift Group</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td width="258">
										<?php
											if(strtolower($keico_username)!="everyone"){ 
										?>
												<!--<select name="shiftid" id="shiftid" style="width: 140px;" onChange="ajax_change();">-->
												<select name="shiftid" id="shiftid" style="width: 140px;" onChange="frmTable.submit();">
													<option value=""></option>
										<?php 
													$sqlquery="SELECT DISTINCT(`shiftgroup`) FROM `tbtshifta` order by `shiftgroup` asc";
													$Rquery=sql_query($sqlquery);
													while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
														$ya=(strtolower($data['shiftgroup'])==strtolower($shiftid))?"selected":"";
														echo "<option value='".$data['shiftgroup']."'  $ya> ".$data['shiftgroup']."</option>";
													} 
										?>		</select>
										<?php
											}else{
												echo "<input type=\"textbox\" name=\"shiftid\" value=\"$shiftid\" size=\"34\" style=\"background:#FFF\" readonly />";
											}
										
										if (!isset($_POST['shiftid'])) {
											$_POST['shiftid']="";
										}
										
										?>
											<a class='iframe' href="settings.php?menu=tbtshifta.php&id=<?php echo trim($shiftid);?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Shift"></a>
									</td>
								</tr>
								<tr>
									<td height="32" style="padding-left:3px;">
										<strong>Employee Status</strong><span style=" color:#F00000; left: 513px; top: 488px;">*</span>
									</td>
									<td>
									<?php
										if(strtolower($keico_username)!="everyone"){
									?>
											<select class="textbox select" name="empstsid" id="empstsid" onChange="ajax_change();">
												<option value="">==Select One==</option>
									<?php 
												// $arrStatus=array(1 => "0,Contract", "1,Permanent","2,PHL", "3,Not Active");
												$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Harian Lepas");
												for($i=1; $i <= count($arrStatus); $i++){
													$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
													$arrStatus_e=explode(",",$arrStatus[$i]);
													$arrStatus_name=$arrStatus_e[1];
													echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus_name."</option>";
												}
									?>		</select class="textbox">									
									<?php
										}else{
											echo "<input type=\"textbox\" name=\"empstsid\" value=\"$empstsid\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
									?>
									</td>           
									<td height="32"><strong>Schedule Group</strong></td>
									<td>
										<select name="groupid" id="groupid" class="select" onChange="ajax_change();">
										<?php
											$query="SELECT DISTINCT(`groupid`) FROM `tbashfscha`";
											$mysql=sql_query($query);
											if(sql_num_rows($mysql) > 0):
												echo "<option value=\"\">== Select One ==</option>";
											else:
												echo "<option value=\"\"></option>";
											endif;
											
											while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)):
												$ya=($groupid == $r["groupid"])? " selected":"";
												echo "<option value=\"".$r["groupid"]."\"{$ya}>".$r["groupid"]."</option>";
											endwhile;
										?>
										</select>
									</td>
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>Active Date</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td width="270">
										<?php
											if(strtolower($keico_username)!="everyone"){
										?>
												<input onChange="ajax_change();" type="text"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" ><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">

										<?php
											}else{
												echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
									<td ><strong>Overtime Method</strong><span style="color:#F00000">*</span></td>
									<td>
									<?php
										if(strtolower($keico_username)!="everyone"){
									?>
											<select name="ovrautoid" id="ovrautoid" class="select" onChange="ajax_change();">
												<option value=""></option>
									<?php 
												$arrOT=array(1 => "1,No", "2,SPL", "3,Auto");
												for($i=1; $i <= count($arrOT); $i++){
													$ya=(strtolower($ovrautoid)==strtolower($arrOT[$i]))?"selected":"";
													$arrOT_e=explode(",",$arrOT[$i]);
													$arrOT_name=$arrOT_e[1];
													echo "<option value=\"".$arrOT[$i]."\" $ya> ".$arrOT_name."</option>";
												}
									?>		</select>									
									<?php
										}else{
											echo "<input type=\"textbox\" name=\"ovrautoid\" value=\"$ovrautoid\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
									?>
									</td>
																		
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>Resign Date</strong><span style="color:#F00; font-weight: bold"></span></td>
									<td width="270">
										<input type="checkbox" onChange="defaultresign()" id="chkresign"/>
										<?php
											//echo "2434 =>".$chkresign." - ".$stat_check."<br/>";
											//if($datepicker2=="2050-12-30"){
											//	$datepicker2="";
											//}
											if(strtolower($keico_username)!="everyone"){
										?>
												<input  size="19" type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img id="image_resign" src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">

										<?php
											}else{
												echo "<input type=\"text\" name=\"datepicker2\" size=\"22\" value=\"$datepicker2\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
									<td height="27" style="padding-left:3px;"><strong>Join Date</strong><span style="color:#F00; font-weight: bold">*</span></td>
									<td width="270">
										<?php
											if(strtolower($keico_username)!="everyone"){
										?>
												<input type="text"  name="dtjoin" id="dtjoin" value="<?php echo $dtjoin;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" ><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">

										<?php
											}else{
												echo "<input type=\"text\" name=\"dtjoin\" size=\"22\" value=\"$dtjoin\" style=\"background:#FFF;\" readonly />";
											}
										?>
									</td>
								</tr>
								
								
								
								<tr>
									<td height="32" style="padding-left:3px;">
										<strong>Employee Active</strong><span style=" color:#F00000; left: 513px; top: 488px;">*</span>
									</td>
									<td>
									<?php
										if(strtolower($keico_username)!="everyone"){
											if ($empactive==""){ $empactive="Active";}
									?>
											<select class="textbox select" name="empactive" id="empactive" onChange="ajax_change();">
												<option value=""></option>
									<?php 
												$arractive=array(1 => "Active", "Not Active");
												for($i=1; $i <= count($arractive); $i++){
													$ya=(strtolower($empactive)==strtolower($arractive[$i]))?"selected":"";
													$arractive_name=$arractive[$i];
													echo "<option value=\"".$arractive[$i]."\" $ya> ".$arractive_name."</option>";
												}
									?>		</select>									
									<?php
										}else{
											echo "<input type=\"textbox\" name=\"empactive\" value=\"$empactive\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
									?>
										<input style="display:none" id="empactivelog" name="empactivelog" type="empactivelog" value="<?php echo $empactivelog; ?>" size="10" />
									</td>           
									<td><strong>Email</strong></td>
									<td width="258">
										<input onKeyUp="ajax_change();" id="email" name="email" type="email" value="<?php echo $email; ?>" size="33" maxlength="50" onKeyPress="return EmailValue(event)" placeholder="Enter only (50 max)"/>
									</td>
								</tr>
								
								<tr style="display:none">
									<td style="display:none" height="27"  style="padding-left:3px;"><strong>Reader Type Absence</strong></td>
									<td style="display:none" width="258">
										<select name="reader" onChange="ajax_change();" id="reader">
											<option value=""></option>
										<?php 
											$arr=array(1 => "Fingerprint", "Card", "Both");
											for($i=1; $i <= count($arr); $i++){
												$ya=$i == $reader? " selected": "";
												echo "<option value=\"{$i}\"{$ya}>{$arr[$i]}</option>";
											}
										?>
										</select>
									</td>
									<td width="158"><strong>Ignore Attendance</strong></td>
									<td width="258">
									<?php
										if(strtolower($keico_username)!="everyone"){
									?>
											<select name="ignatt" id="ignatt" class="select" onChange="ajax_change();">
												<option value=""></option>
									<?php 
												$arrStatus=array(1 => "1,Yes", "2,No");
												for($i=1; $i <= count($arrStatus); $i++){
													$ya=(strtolower($ignatt)==strtolower($arrStatus[$i]))?"selected":"";
													$arrStatus_e=explode(",",$arrStatus[$i]);
													$arrStatus_name=$arrStatus_e[1];
													echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus_name."</option>";				
												} 
									?>		 </select>									 
									<?php
										}else{
											echo "<input type=\"textbox\" name=\"ignatt\" value=\"$ignatt\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
									?>
									</td>
								</tr>
								<tr>
									<td width="154" height="27" style="padding-left:3px;"><strong>Immediate Supervisor</strong></td>
									<td>
										<?php
											if(!isset($supervisor)){		
												$supervisor="";
											}
										?>
										<input name="supervisor" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="supervisor" onKeyPress="return NotCharSpecial(event)" value="<?php echo $supervisor; ?>" size="25" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> maxlength="20" placeholder="Enter only (20 max)"/>
										<input type="button" name="searchemp" id="search" value="search" onClick="showFind(); ajax_change();">
										<!--<input type="button" value="Search" name="btn_add" onClick="viewList(1);"/>-->
									</td>
									<td><strong>Email Supervisor</strong></td>
									<td width="258">
										<input name="emailspv" type="text" id="emailspv" value="<?php echo $emailspv; ?>" size="33" maxlength="50" onKeyPress="return EmailValue(event)" placeholder="Enter only (50 max)"/>
									</td>
								</tr>
								<tr>
									<td width="154" height="27" style="padding-left:3px;"><strong>Immediate Notification</strong></td>
									<td>
										<?php
											if(!isset($notifname)){		
												$notifname="";
											}
										?>
										<input name="notifname" type="text" id="notifname" maxlength="20" onKeyPress="return EmailValue(event)" value="<?php echo $notifname; ?>" size="25" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> placeholder="Enter only (20 max)"/>
										<input type="button" name="searchemp2" id="search" value="search" onClick="showFind2()">
										<!--<input type="button"  value="Search" name="btn_add" onClick="viewList2();"/>-->
									</td>
									<td><strong>Email Notification</strong></td>
									<td width="258">
										<?php
											if(!isset($notifemail)){		
												$notifemail="";
											}
										?>
										<input name="notifemail" id="notifemail" type="text" value="<?php echo $notifemail; ?>" size="33" maxlength="50" onKeyPress="return EmailValue(event)" placeholder="Enter only (50 max)"/>
									</td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td colspan="4"> 
							<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
								<tr>
									<td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Add Information</strong></td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>NPWP</strong></td>
									<td >
										<input name="taxid" type="text" onKeyPress="return isNumberA(event)" id="taxid" value="<?php echo $taxid; ?>" size="25" maxlength="25" placeholder="Enter numer only (25 max)"/>
									</td>
								
									<td width="50"><strong>Asuransi</strong></td>
									<td width="50">
										<select name="asuransi" id="asuransi" class="select">
											<option value=""></option>
											<option value="yes" <?php if(strtolower($asuransi)=="yes"){echo "selected='selected'";}?>>Yes</option>
											<option value="no"  <?php if(strtolower($asuransi)=="no"){echo "selected='selected'";}?>>No</option>
										</select>
									</td>
								</tr>
								<tr>
									<td height="27" style="padding-left:3px;"><strong>BPJS Ketenagakerjaan</strong></td>
									<td>
										<input name="jamsostek" type="text" onKeyPress="return isNumber(event)" id="jamsostek" value="<?php echo $jamsostek; ?>" size="25" maxlength="25" placeholder="Enter number only (25 max)"/>
									</td>
									<td width=""><strong>JSHK</strong></td>
									<td width="">
										<select name="jshk" id="jshk" class="select">
											<option value=""></option>
											<option value="yes" <?php if(strtolower($jshk)=="yes"){echo "selected='selected'";}?>>Yes</option>
											<option value="no" <?php if(strtolower($jshk)=="no"){echo "selected='selected'";}?>>No</option>
										</select>
									</td>
								</tr>
								<tr>
									<td height="27"><strong>BPJS Kesehatan</strong></td>
									<td>
										<input name="bpjs" type="text" onKeyPress="return isNumber(event)" id="bpjs" value="<?php echo $bpjs; ?>" size="25" maxlength="25" placeholder="Enter number only (25 max)"/>
									</td>
									<td width="158"><strong>Working Location</strong></td>
									<td>
										<input name="placeofjob" id="placeofjob" type="text" onkeyup='CleanSpecialChar(this.value,this);ajax_change();' value="<?php echo $placeofjob; ?>" size="20" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly"; ?> maxlength="25" placeholder="Enter only (25 max)"/>
									</td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td colspan="6"> 
							<table width="100%" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC;">
								<tr>
									<td bgcolor="#F3F3F3" height="30" colspan="6" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Leave Information</strong></td>
								</tr>
								<tr>
									<td style="padding-left:3px;"><strong>Max Credits</strong></td>
									<td >
										<?php
											if(!isset($maxcredits)){		
												$maxcredits="";
											}
										?>
										<input name="maxcredits" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" onKeyPress="return isNumberA(event)" placeholder="Enter number only (4 max)" data-toggle="tooltip" data-placement="right" title="Enter number only (4 max)" value="<?php echo $maxcredits; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> />times
									</td>
									<td style="padding-left:3px;"><strong>Annual Leave</strong></td>
									<td>
										<?php
											if(!isset($annualleave)){		
												$annualleave="";
											}
										?>
										<input name="annualleave" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" onKeyPress="return isNumberA(event)" placeholder="Enter numeber only (4 max)" data-toggle="tooltip" data-placement="right" title="Enter number only (4 max)" value="<?php echo $annualleave; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> />times  
									</td>
									<td style="padding-left:3px;"><strong>Leave Credits</strong></td>
									<td>
										<?php
											if(!isset($leavecredits)){		
												$leavecredits="";
											}
										?>
										<input name="leavecredits" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" onKeyPress="return isNumberA(event)" placeholder="Enter number only (4 max)" data-toggle="tooltip" data-placement="right" title="Enter number only (4 max)" value="<?php echo $leavecredits; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> />times
									</td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
       <?php 	} ?>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
				</table>
			</div>
			
			
			
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="100%" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<?php
								if(strtolower($keico_username)!="everyone"){ ?>
									<?php if($fnmu=='c'){ ?>
							<input type="submit" name="save" value="Save" class="button_add" onClick="return tanyasave();return ValidateEmail(document.frmTable.email);">
									<?php } ?>
							<?php } ?>
							<!--<input type="submit" name="reload" value="Reload" class="button_other">-->
							<?php if($rsign=='rsign'){ ?>
								<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistaresign.php'">
							<?php }	else { ?>	
								<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php'">
							<?php } ?>
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
			
		</div>  
		<?php printListSpv("frmTable");?>
		<?php printListNotif("frmTable","1");?>
</form>
	<script>
		$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});
	</script>
	<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px">
		<img src="image/wait.gif" width="64" height="64"><br />
		<strong>Please Wait until process finish...</strong>
	</div>
	<br /><br /><br /><br /><br /><br /><br /><br />
	
</body>
</html>
