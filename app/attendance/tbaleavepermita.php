<?php
	error_reporting(0);  
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
  	include "function_file/function_crypt.php";	
	
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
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
		if(strtolower($ACCESS["useraccess"]) == "admin" || strtolower($ACCESS["useraccess"]) == "sri" || strtolower($ACCESS["useraccess"]) == "siti_" || strtolower($ACCESS["useraccess"]) == "dodi"){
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
		
	} else if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti_" || strtolower($keico_username) == "dodi"){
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
		//$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
		$viewx=$_POST['viewx'];
	}
	
	if($_POST['datepicker']){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$during=($during=="")?0:$during;
		//$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
		$input_edit=$_POST['input_edit'];
		$num=$_POST['numpad'];
		$noletterawal=$noletter;
		$Lock=0;
		$viewx=$_POST['viewx'];
		
		if(strtolower($keico_username) == "everyone"){
			//echo "110 ".$letter." - ".$leaveid."<br/>";//exit;
			if ($leaveid <>"CDT,Potong Gaji") {
				$letter="c";
			}
		}
		//echo "115 ".$letter." - ".$leaveid."<br/>";exit;
		
		$durex=$_POST['durex'];
		$durex=($durex=="")?0:$durex;
		
		if($durex!=0 || $during==0){
			//echo "111 ".$durex." - ".$during."<br/>";exit;
			echo "<script language='javascript'>alert('Failed, length of leave cannot be used!');window.close();</script>";
			exit;
		}
		
		$sqlquery="";
		if($Lock==0){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				if($leaveid==""){
					echo "<script language='javascript'>alert('Leave Id Cannot Empty!');</script>";
				}else{
					include "function_file/function_holidaycheck.php";
					if($input_edit<>""){
						//echo "133 "."<br/>";exit;
						$v=0;
						if($during>1) {
							list($a, $b, $c)=explode("-", $datepicker); //$a=tahun $b=bulan $c=tgl
							$datepicker2=date("Y-m-d", mktime(0, 0, 0, $b, $c + ($during-1), $a));
							//echo "==> 139lv ".$datepicker." to ".$datepicker2."<br/>";//exit;
							$datetime1 =$datepicker;
							$lengthx=$during;
							while (strtotime($datetime1) <= strtotime($datepicker2)) {
								$v++;
								$lengthx--;
								list($a, $b, $c)=explode("-", $datetime1);
								$dta=date("Ymd", mktime(0, 0, 0, $b, $c, $a));
								$noletter=$noletterawal.$AA."_".$dta;
								$during=1;
								$datepicker=$datetime1;
								//echo "==> 148lv ".$datetime1." ".$empid." ".$leaveid."<br/>";
								
								$datepicker=holidaycheck($datepicker, $empid,$leaveid);
								//echo "==> 153lv ".$datepicker."<br/>";
								save();
								$datetime1 =$datepicker;
								
								$datetime1 = date ("Y-m-d", strtotime("+1 day", strtotime($datetime1)));//looping tambah 1 date
								if($lengthx>0){
									$datepicker2 =$datetime1;
								}
								//echo "==> 156lv ".$datetime1." - ".$datepicker2." - ".$lengthx."<br/>";
								//if($v==10){exit;}
							}
							//exit;
								
						}else{
							save();
						}
						
						echo '<script language="javascript">alert("Save process \n Sukses:'.$SAVE_SUKSES.' \n\n Gagal:'.$SAVE_GAGAL.' ");window.close();</script>';
					
					}else{
						//echo "174 "."<br/>";exit;
						$Arr_ex=explode(",",$_POST['txtContent']);
						$Arr_Uniq=array_unique($Arr_ex);
						$Juml_arr=max(array_keys($Arr_Uniq));
						
						$Sukses="";
						for($AA=1;$AA<=$Juml_arr;$AA++){
							$empid=trim($Arr_Uniq[$AA]);
							$datepicker=$_POST['datepicker'];
							$during=$_POST['during'];
							$v=0;
							if($during>1) {
								list($a, $b, $c)=explode("-", $datepicker); //$a=tahun $b=bulan $c=tgl
								$datepicker2=date("Y-m-d", mktime(0, 0, 0, $b, $c + ($during-1), $a));
								//echo "190 ".$empid." ".$datepicker." to ".$datepicker2."<br/>";//exit;
								$datetime1 =$datepicker;
								$lengthx=$during;
								while (strtotime($datetime1) <= strtotime($datepicker2)) {
									$v++;
									$lengthx--;
									list($a, $b, $c)=explode("-", $datetime1);
									$dta=date("Ymd", mktime(0, 0, 0, $b, $c, $a));
									$noletter=$noletterawal.$AA."_".$dta;
									$during=1;
									$datepicker=$datetime1;
									//echo "==> 148lv ".$datetime1." ".$empid." ".$leaveid."<br/>";
									
									$datepicker=holidaycheck($datepicker, $empid,$leaveid);
									//echo "==> 153lv ".$datepicker."<br/>";
									save();
									$datetime1 =$datepicker;
									
									$datetime1 = date ("Y-m-d", strtotime("+1 day", strtotime($datetime1)));//looping tambah 1 date
									if($lengthx>0){
										$datepicker2 =$datetime1;
									}
									//echo "==> 156lv ".$datetime1." - ".$datepicker2." - ".$lengthx."<br/>";
									//if($v==10){exit;}
								}
									
							}else{
								//echo "212 "."<br/>";exit;
								$noletter=$noletterawal.$AA;							
								save();	
							
							}	
							
						}
						//exit;						
						$filter_division=$_POST['filterdiv'];
						$filter_dept=$_POST['dptFilter'];
						$filter_cat=$_POST['filtercat'];
												
						echo '<script language="javascript">alert("Save process \n Sukses:'.$SAVE_SUKSES.' \n\n Gagal:'.$SAVE_GAGAL.' ");window.close();</script>';
					
						include "proses_daily_att.php";
					}
				}
			}
		}else{
			echo "<script type='text/javascript'>alert('Attendance has been locked');</script>";
		}
	}else{
		//echo "masuk "."<br/>";
		$noletter=$_GET['id'];
		$querys="SELECT * FROM `tbaleavea` WHERE `noletter`='$noletter'";
		//echo $querys."<br/>";
		$mysql=sql_query($querys);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$empid=$r['empid'];
			$datepicker=$r['datet'];
			$during=$r['during'];
			//$workday=$r['workday'];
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
	
	if($empid==""){
		$empid=getMyCookies("empidx");
	}
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$leavecredit=$r['leavecredits'];
	$workingarea=$r['placeofjob'];
	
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
		global $approved2; global $uri; global $username; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $SAVE_SUKSES; 
		global $SAVE_GAGAL;
		
		$keico_username=getMyCookies('keico_username');
		
		$S_noti="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q_noti=sql_query($S_noti);
		$D_noti=sql_fetch_array($Q_noti,1);
		$Name_noti=trim($D_noti['firstname']." ".$D_noti['midname']." ".$D_noti['lastname']);

		// Dibutuhkan 2 user untuk mengapprove request
		// 1. approve1 2. approve2		
						
		$keico_username=strtolower($keico_username);
		$query="SELECT * FROM `tbsecapprovala` Where (`type`='Leave') AND (`approval1`='$keico_username' OR `approval2`='$keico_username') ";
		//echo "465 ".$query."<br/>";EXIT;
		$qapp=sql_query($query);
		$dtapp=sql_fetch_array($qapp,MYSQLI_ASSOC);	
		$useraprov1=strtolower($dtapp['approval1']);
		$useraprov2=strtolower($dtapp['approval2']);
		
		$approved="";$approved2="";
		$date_acc="";$date_acc2="";
		$acc="";$acc2="";$procx="";
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
				if($useraprov1=="$keico_username"){
				/*	$acc=$useraprov1;
					$approved="c";
					$date_acc=date("Y-m-d");*/
					//$procx="1";
				}
				if($useraprov2=="$keico_username"){
					/*$acc2=$useraprov2;
					$approved2="c";
					$date_acc2=date("Y-m-d");
					$procx="1";  */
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
			$procx="1";
		}	
		
		$query = "SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		//echo "346 ".$query."<br/>";//exit;
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					
		$app1=$r['approved'];
		$dtapp1=$r['date_acc'];
		$usrapp1=$r['acc'];
		$app2=$r['approved2'];
		//$descr=$r['descr'];
		$success=1;
		//echo "356 ".$app1." ".$approved." ".$app2." ".$approved2."<br/>";
		if($app1=="c" || $app2=="c"){
			echo "<script language='javascript'>alert('Data has been approved !');</script>";
			$success=0;
		}
		if($app1=="c"){
			$approved=$app1;
			$acc=$usrapp1;
			$date_acc=$dtapp1;
		}
		if (getMyCookies("keico_username")=="everyone") {
			$username=getMyCookies("keico_empid");
			$procx="";
		}else{
			$username=$keico_username;
		}
		
		if($success==1){
			if(empty($num)){
				$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `leaveid`, 
						`letter`,`descr`, `approved`, `acc`, `date_acc` , `approved2`, `acc2`, `date_acc2`, 
						`updateid`, `username`, `tgl_input`, `fproc`) VALUES ('$noletter', '$empid', '$datepicker',
						'$during', '$leaveid', '$letter', '$descr', '$approved', '$acc', '$date_acc', 
						'$approved2','$acc2', '$date_acc2', '$now', '$username', '$now','$procx')";
				$aktif=0;
			}else{
				$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `leaveid`='$leaveid', 
					  `letter`='$letter', `descr`='$descr', `approved`='$approved', `acc`='$acc', 
					  `date_acc`='$date_acc', `approved2`='$approved2', `acc2`='$acc2', `date_acc2`='$date_acc2',
					  `updateid`='$now', `username`='$username', `fproc`='$procx'"; 	
			
				$sqlquery.=" WHERE `empid` ='$empid' AND `datet`='$datepicker'"; 
				$aktif=1;
			}
		}
		
		//echo "398 ".$sqlquery."<br/>";//exit;		
		$hasil=sql_query($sqlquery);   		
		if ($hasil){
			//include "proses_daily_att.php";			
			if($approved=="c" && $approved2=="c"){
				reduce_leave();
			}
			
			if(empty($msg)){				
				if($aktif==0){
					$hal="Insert Request Leave Permit";
					Log_User("Add", $hal, $empid." | ".$datepicker);
					
				}else{
					$hal="Update Request Leave Permit";
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
								
			}

			$SAVE_SUKSES.=$Name_noti ."(".$empid."),";
		}else{
			$SAVE_GAGAL.=$Name_noti."(".$empid."),";
			if(empty($msg)){
				$msg="Save process fail..";
				//echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
				
	}
	
	function reduce_leave(){
		global $leaveid; global $empid; global $during;global $keico_username;global $approved; 
		global $approved2;global $datepicker;
		
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		//echo "344 ".$approved."<br/>";exit;
		if ($reduce_leave==1 && $approved=='c'){
			$bolexpr2=0;
			$dtnow=date("Y-m-d");
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest'];
			$tglexpr2=$data2['expired'];	
			$creditlv2=$data2['creditlv'];
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			if ($tglexpr2<$dtnow){$bolexpr2=1;}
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
			if ($tglexpr1<$dtnow){$bolexpr1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$dtold=date("Y"); //sisa cuti di tahun ini
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$sisacutitahunini=$data['rest'];
			$creditlv0=$data['creditlv'];
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			//echo "471 ".$sisacutitahunini." - ".$data['rest']." ".$str."<br/>";
			
			//sisa cuti di 2tahun lalu sekarang
			$sisacuti2tahunlalux=0; $take2=0;
			if($bolexpr2==0){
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
			$sisacuti1tahunlalux=0;$take1=0;
			if($bolexpr1==0){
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
				
				$hasil=sql_query($qry2);
			}else{
				$qry2="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`update`, `username`) VALUES ('$empid', '$dtold2', '$creditlv2, '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				$hasil=sql_query($qry2);
			}
			
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			
			if($data1){
				$qry1="UPDATE `tbempleavehis` set `take` = '$take1',`rest` = '$sisacuti1tahunlalu',
				`balance`='$sisacuti1tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry1.=" WHERE `empid` = '$empid' And yearlv='$dtold1'";
				
				$hasil=sql_query($qry1);
			}else{
				$qry1="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold1', '$creditlv1', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				$hasil=sql_query($qry1);
			}
			
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			
			if($data){
				$qry="UPDATE `tbempleavehis` set `take` = '$take',`rest` = '$sisacutitahunini',
				`balance`='$sisacutitahunini',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
				$qry.=" WHERE `empid` = '$empid' And yearlv='$dtold'";
				
				$hasil=sql_query($qry);
			}else{
				$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`updated`, `username`) VALUES ('$empid', '$dtold', '$creditlv0', '$take', '$sisacutitahunini', '$sisacutitahunini',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				$hasil=sql_query($qry);
			}
			//exit;
		}
		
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
			//cek_leavecode();
			
			$('#myTable').DataTable({
				"ordering": false,
				"searching": false,
				"scrollY":        "200px",
				"scrollCollapse": true,
				"bInfo": false,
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
		
		function cek_leavecode(){	
			//alert("masuk");
			var lvnow=document.getElementById('leavethisyear').value;
			//alert(lvnow);
			var cd=document.getElementById('leavecode').value;
			//alert(cd);
			var arr=cd.split(",");
			
			//alert(arr[1]);
			if(arr[1]=="Cuti"){
				document.getElementById("maxleave").value	=lvnow;
				document.getElementById("viewx").value	=1;				
				
			}else{
				//alert("aa");
				document.getElementById("viewx").value	=0;
				
			}
			if (arr[1] =="Potong Gaji") {
				document.getElementById("letter").checked = false;
			}else{
				document.getElementById("letter").checked = true;
			}
			
		}
        
        function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} 
        }
		
		function cekLeave(){
			//var leave=$("input[name='reduceleave']").val();
			
			if(document.getElementById('leavecode').value=="Cuti"){
			//if(leave == 1){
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
			cek_leavecode();
			var max=parseInt($("#maxleave").val());
			var during=document.getElementById('during').value;
			var cd=document.getElementById('leavecode').value;
			//alert(max);
			//alert(during);
			if(isNaN(during)) during=0;
			if(isNaN(max)) max=0;
			var arr=cd.split(",");
			
			if(during==''){
				alert("Cannot be 0 or empty!");
				document.getElementById('during').value=0;
			}		
			if(arr[1]=="Cuti" && during!=0){
				if(during > max){
					alert("Not enough leave credits!");
					document.getElementById('during').value=max;
					//return false;
				}
			}
			//return cekLeave();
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
			document.forms.frmTAS.submit();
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
		//alert(varCount);
		var T=document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText=$('#txtContent').val().trim();
		var CHK2=OldText + "," + T
		
		if(Chk==true){
			document.getElementById("txtContent").value=CHK2;
			cekmaxleaveall();
		}else{
			var rep = OldText.replace(","+T, "");
			document.getElementById("txtContent").value=rep;
			cekmaxleaveall();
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
	<form method="POST" action="<?php echo $uri; ?>?menu=tbaleavepermita.php&action=change&id=<?php echo $_GET['id'];?>" name="frmTAS" target="_blank">		
		<div id="container" style="float:left;">
			<?php
				if(($_GET['action']<>"edit") && (strtolower(getMyCookies("keico_username")) != "everyone")){
			?>
					<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>				
						
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; ">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
						
					<div>
						Filter  &nbsp;&nbsp;
						Division :
						<select onChange="keyUp2()" id="filterdiv" name="filterdiv" onclick="uncheckAll('active_p', '2000');">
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
						<select onChange="keyUp2()" id="dptFilter" name="dptFilter" onclick="uncheckAll('active_p', '2000');">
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
						<select onChange="keyUp2()" id="filtercat" name="filtercat" onclick="uncheckAll('active_p', '2000');">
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
										
					<div style="height:200px; width:900px;">
						<table width="900" border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td height="30" colspan="3">
									<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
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
												<th width="100" align="center" style="<?php echo $border1;?>">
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
				
					<textarea id="txtContent" name="txtContent" style="display:none">
						<?php echo $_POST['txtContent'];?>
					</textarea>
					
		<?php	}else{ ?>
						<input type="text" name="input_edit" value="ada" style="display:none"/>
		<?php	} ?>	
			
			<div style="border:1px solid #CCC; width:900px; overflow:auto; margin-top:50px;">
				<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="900" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Leave Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
						$leavethisyear=0;  //echo "1010 ".strtolower($keico_username)."<br/>";
						if(($_GET['id'] <> "") || (getMyCookies("empidx")<>"") || (strtolower($keico_username) == "everyone")){
							$viewx=0;
							$now=date("Y-m-d");
							$query="SELECT * FROM `tbempinfa` WHERE `empid` = '$empid'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql, MYSQLI_ASSOC);

							if($r){
								$empsts=$r['empstsid'];
								$empstsidx=explode(",",$r['empstsid']);
								$empstsid=$empstsidx[1];
								if($empstsid=="Permanent") {
									if($flaglv=="1"){
										$joindt=$r['pointofdate'];
									}else{
										$joindt=$r['hiredate']; 
									}
									$hire=substr($joindt,-5,5);
													
								}elseif($empstsid=="Contract") {
									$joindt=$data['pointofdate'];
									$hire=substr($joindt,-5,5);
									$leavedt=date('Y')."-".$hire;			
								}else{
								}
								
								if($empstsid<>"Harian Lepas"){
									//masa kerja karyawan
									$mk=0;
									if(!isset($joindt)){$joindt="";}
									if($joindt<>""){
										$diff  = date_diff(date_create($joindt), date_create($leavedt));
										$mk=$diff->y;
									}
									
									//terbit cuti
									$leavedt2=date('Y')-2 ."-".$hire;  //misal 2020-2 = 2018
									$leavedt1=date('Y')-1 ."-".$hire;  //misal 2020-1 = 2019
									$leavedt=date('Y')."-".$hire; //misal 2020 = 2019
									
									//expired cuti 2018
									$leavedtold=date('Y')-2 ."-".$hire;
									list($c, $a, $b) = explode("-", $leavedtold); //c=tahun a=bulan  b=hari
									$leaveexpr2 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
									//expired cuti 2019
									$leavedtold=date('Y')-1 ."-".$hire;
									list($c, $a, $b) = explode("-", $leavedtold);
									$leaveexpr1 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
									//expired cuti 2020
									$leavedtold=date('Y') ."-".$hire;
									list($c, $a, $b) = explode("-", $leavedtold);
									$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
									
									$sisacuti2tahunlalu=0;
									$sisacutitahunlalu=0;
									$sisacutitahunini=0;
												
									$dtold2=date("Y")-2;
									$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
									//echo "543 ".$str."<br>";
									$sql2=sql_query($str2);
									$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
									$sisacuti2tahunlalu=$data2['rest']; //sisa cuti 2tahun lalu
									$tglexpr2=$data2['expired'];
									$sisacuti2tahunlalu=($sisacuti2tahunlalu<0)?"":$sisacuti2tahunlalu;
									$bolexpr2=0;
									if ($tglexpr2<$now){$bolexpr2=1;}
									
									$dtold1=date("Y")-1;
									$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
									//echo "543 ".$str."<br>";
									$sql1=sql_query($str1);
									$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
									$sisacutitahunlalu=$data1['rest']; //sisa cuti di tahun lalu
									$tglexpr1=$data1['expired'];
									$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
									$bolexpr1=0;
									if ($tglexpr1<$now){$bolexpr1=1;}
									
									$dtold=date("Y");
									$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
									//echo "564 ".$str."<br>";
									$sql=sql_query($str);
									$data=sql_fetch_array($sql,MYSQLI_ASSOC);
									$sisacutitahunini=$data['rest'];//6-$leavethisyearbeused;
									$sisacutitahunini=($sisacutitahunini<0)?"":$sisacutitahunini;
									$tgljoin=$data['birth']; //cuti terbit
									$boljoin=0;
									if ($tgljoin>$now){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek

									$mk=0;
									if(!isset($joindt)){$joindt="";}
									if($joindt<>""){
										$diff  = date_diff(date_create($joindt), date_create($leavedt));
										$mk=$diff->y;
									}
									
									$viewx=1;
									if ($leavedt==$now){$sisacutitahunini=6;}
									if (($empstsid=="Contract") && ($mk<10)) {
										$sisacuti2tahunlalu="";
										$sisacutitahunlalu="";
										$sisacutitahunini="";
										$sisacutibersamatahunini="";
										$viewx=0;
									}
									//kalo tglexpired sudah lewat sisa di nol kan saja.
									$cuti2=$sisacuti2tahunlalu;
									if($now>$tglexpr2){
										$cuti2=0;
									}else{
									}
									$cuti1=$sisacutitahunlalu;
									if($now>$tglexpr1){
										$cuti1=0;
									}else{
									}
									$leavethisyear=$sisacutitahunini+$cuti1+$cuti2;
									$leavecredit=$leavethisyear;
									
									//if($leavethisyear==0){$viewx=0;}
								}			
							}
											
							
					?>
					<tr>
							<td width="100" height="25"><strong>Employee ID</strong></td>
							<td width="200"><span style="color:#F00000">
							<?php
								if($BROWS == 1){
							?>
									<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly />
							<?php
								}else{
							?>
									<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly />
							<?php
								}
							?>
								<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
								<input type="hidden" name="viewx" id="viewx" value="<?php echo $viewx; ?>" size="1"/>
							</td>
							<?php if($viewx==1){ ?>
								<td width="600" style="<?php if($boljoin==1){echo "color:gray";}?> ">
									<?php echo date("Y"); ?> &nbsp; Terbit : <?php echo $leavedt; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr; ?> &nbsp;&nbsp; sisa : <?php echo $sisacutitahunini; ?>														
									&nbsp;&nbsp; <span style="color:#0000FF; vertical-align:top;"><b>Total Cuti : <?php echo $leavethisyear; ?>	</b></span>
								</td>
							<?php } ?>
					</tr>
					<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td>
								<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
								
							</td>
							<?php if($viewx==1){ ?>
								<td style="<?php if($bolexpr1==1){echo "color:red";} ?>">
									<?php echo date("Y")-1; ?> &nbsp; Terbit : <?php echo $leavedt1; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr1; ?> &nbsp;&nbsp; sisa : <?php echo $sisacutitahunlalu; ?>
								</td>
							<?php } ?>	
					</tr>  
					<tr>
							<td height="25"><strong>Status</strong></td>
							<td>
								<input name="empstsid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empstsid" size="34" readonly value="<?php echo $empstsid;?>" style="background:#FFF">
							</td>
							<?php if($viewx==1){ ?>
								<td style="<?php if($bolexpr2==1){echo "color:red";}?>">
									<?php echo date("Y")-2; ?> &nbsp; Terbit : <?php echo $leavedt2; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr2; ?> &nbsp;&nbsp; sisa : <?php echo $sisacuti2tahunlalu; ?> &nbsp;&nbsp; 
								</td>
							<?php } ?>		
					</tr>  
					<?php
						}
					?>
					
					<tr>
						<td height="25"><strong>Date</strong></td>
						<td>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
							<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							<input type="hidden" name="leavethisyear" id="leavethisyear" value="<?php echo $leavethisyear; ?>" size="1" />
						</td>
					</tr>
					<tr style="display:none">
						<td height="25"><strong>Working Area</strong></td>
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
						<td height="25"><strong>Leave Code</strong><?php echo $leavethisyear;?></td>
						<td>
							<select name="select" id="leavecode" onchange="cek_leavecode();">
								<option value=""></option>
								<?php
									$sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
									$Rquery=sql_query($sqlquery);
								 
									while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
										$leave=$data['leaveid'].",".$data['leavename'];
										$leavenm=$data['leavename'];
										$fct=$data['reduceleave'];
										if ($keico_username=="everyone" && ((strtolower($leavenm)=="cuti bersama"))) {
										//if (($leavethisyear==0 && $fct==1 && $keico_username=="everyone") || ($keico_username=="everyone" && ((strtolower($leavenm)=="cuti bersama")))) {
										}else{
											if ($leavethisyear<>0 && $keico_username=="everyone" && strtolower($leavenm)=="potong gaji") {
											}else{
												$ya=strtolower($leaveid) == strtolower($leave)? " selected": "";
												echo "<option value='$leave'{$ya}>".$leavenm."</option>";

											}
										}
									}
								?>
							</select> 
							<input type="hidden" name="maxleave" id="maxleave" size="1"/>
							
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
						<?php if(strtolower($keico_username) == "everyone"){ ?>
							<td>
								<input name="during" type="text"  id="during" value="<?php echo $during; ?>" size="3" maxlength="4" style="text-align:right;" onKeyPress="return NumberOnly(event);" onkeyup="cekMaxLeave(); cek_leavecode();"> days															  
							</td>
						<?php } else {?>	
							<td>
								<input name="during" type="text"  id="during" value="<?php echo $during; ?>" size="3" maxlength="4" style="text-align:right;" onkeyup="cekmaxleaveall();" onKeyPress="return NumberOnly(event)"> days
								<input name="durex" style="display:none" type="text"  id="durex" value="<?php echo $durex; ?>" size="1"> 
							</td>
						<?php } ?>
					</tr>
					<tr >
						<td height="25"><strong>Letter</strong></td>
						<?php if(strtolower($keico_username) == "everyone"){ ?>
							<td>
							<input name="letter" type="checkbox" id="letter" <?php if((strtolower($letter) == "c") || ($letter == "")) echo "checked";?> disabled > 
								&nbsp;&nbsp;&nbsp;if checked on pay (dibayar = Yes)
								
								<font style="display:none" size="+2"> <strong>Leave Credits : <?php echo $leavecredit;?></strong></font>
								<input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" />					
							</td>
						<?php } else {?>
							<td>
							<input name="letter" type="checkbox" id="letter" <?php if((strtolower($letter) == "c") || ($letter == "")) echo "checked";?>> 
								&nbsp;&nbsp;&nbsp;if checked on pay (dibayar = Yes)
								
								<font style="display:none" size="+2"> <strong>Leave Credits : <?php echo $leavecredit;?></strong></font>
								<input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" />					
							</td>
						<?php } ?>
					</tr>
					<tr>
						<td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
						<td>
							<input name="descr" type="text" onkeyup='update(descr, 30);' onKeyPress="return NotCharSpecial(event)" id="descr" size="40" value="<?php echo $descr;?>" style="background:#FFF">
						</td>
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
							<input type="button" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
							<?php 
								}
							?>

							<input type="button" name="cancel" value="Cancel" onClick="window.open(location, '_self').close();" class="button_delete">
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

	</form>
		<script>
			$(document).ready(function(e) {
				$("select[name='select']").change(function(){
					cekmaxleaveall();
					//getReduceLeave();
					//getMaxLeave();
				});
				//cekmaxleaveall();
				//getReduceLeave();
				//getMaxLeave();
			});
			
			function cekmaxleaveall(){
				var OldText=$('#txtContent').val().trim();
				var cd=document.getElementById('leavecode').value;
				var during=document.getElementById('during').value;
				var arr=cd.split(",");
				//alert(OldText);
				if(arr[1]=="Cuti"){
					$.ajax({
						url: 'ajax.php?menu=leavepermit&ajax=1&id=' + OldText +"&dur="+during,
						type: 'GET',
						cache: false,
						success: function(data){
							$("input[name='durex']").val(data);
							var dur=document.getElementById('durex').value;
							if(dur!="" && dur!=0){
								alert("Failed, leave cannot be used ...!\n" + dur);
								//$("input[name='during']").val(data);
							}
						}
					});
				}else{
					document.getElementById('durex').value=0;
				}
				
				if(during==''){
					alert("Cannot be 0 or empty!");
					document.getElementById('during').value=0;
				}		
			}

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
