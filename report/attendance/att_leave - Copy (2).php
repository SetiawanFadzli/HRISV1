<?php	
	error_reporting(0);
	set_time_limit(0);

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}	
	setMyCookies("token_sesi_ovt", "true");
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$username=$keico_username;	
	
	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15).$noletter;

	$datepicker = @$_GET['tgl'];
	$empid=$_GET['id'];
	//echo "23 ".$_GET['action']." - ".$_POST["save"]."<br/>";
	
	$query="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker'";
	//echo "32 ".$query."<br/>";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);	
	
	if($r){
		$empid=$r['empid'];
		$datepicker=$r['datet'];
		$during=$r['during'];
		$leaveid=$r['leaveid'];
		$letter=$r['letter'];
		$descr=$r['descr'];
		$app1=$r['approved'];
		$app2=$r['approved2'];
		//echo "51 ".$leaveid." out ".$descr." cut ".$during;
	}
	
	if($_POST["save"]){
		//echo "42 ".$noletter." - ".$_POST['noletter']."<br/>";
		$empid=$_POST['empid'];
		//$noletter=$_POST['noletter'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		
		save();
	}

	if($_POST["delete"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$descr=$_POST['descr'];
		delete();
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $SAVE_SUKSES; 
		global $SAVE_GAGAL;global $duringx;
		
		$hal="Approve Request Leave Permit";
				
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
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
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
		}	
				
			$query = "SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
			//echo "518 ".$query."<br/>";//exit;
			$mysql = sql_query($query);
			$num=sql_num_rows($mysql);
			$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					
			$app1=$r['approved'];
			$dtapp1=$r['date_acc'];
			$usrapp1=$r['acc'];
			$app2=$r['approved2'];
			
			$success=1;
		
			if(($app1=="c" && $approved=="c") || ($app2=="c" && $approved2=="c")){
				echo "<script language='javascript'>alert('Data has been approved !');</script>";
				$success=0;
			}
			if($app1=="c"){
				$approved=$app1;
				$acc=$usrapp1;
				$date_acc=$dtapp1;
			}
			if($success==1){
				if(empty($num)){
					$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `leaveid`, 
							`letter`,`descr`, `approved`, `acc`, `date_acc` , `approved2`, `acc2`, `date_acc2`, 
							`updateid`, `username`, `tgl_input`, `fproc`) VALUES ('$noletter', '$empid', '$datepicker',
							'$during', '$leaveid', '$letter', '$descr', '$approved', '$acc', '$date_acc', 
							'$approved2','$acc2', '$date_acc2', '$keico_username', '$now', '$now','1')";
					$aktif=0;
				}else{
					$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `leaveid`='$leaveid', 
						  `letter`='$letter', `descr`='$descr', `approved`='$approved', `acc`='$acc', 
						  `date_acc`='$date_acc', `approved2`='$approved2', `acc2`='$acc2', `date_acc2`='$date_acc2',
						  `updateid`='$now', `username`='$keico_username', `fproc`='1' "; 	
				
					$sqlquery.=" WHERE `empid` ='$empid' AND `datet`='$datepicker'"; 
					$aktif=1;
				}
			}
		
		$tglx=$datepicker;
		$idx=$empid;
		$duringx=$during;
		
		$hasil=sql_query($sqlquery);   		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid." | ".$datepicker);
					
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
				echo "<script language='javascript'>alert('Save process success..');</script>";
			}
			reduce_leave();
			include "proses_daily_att.php";	

			$datepicker=$tglx;
			$empid=$idx;

		}else{
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
				
			$datepicker=$tglx;
			$empid=$idx;
	}
	
	function reduce_leave(){
		global $leaveid; global $empid; global $duringx;global $keico_username;global $approved; 
		global $approved2;global $datepicker;
		
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		//echo "344 ".$approved."<br/>";exit;
		if ($reduce_leave==1 && $approved=='c'){
			$dtnow=date("Y-m-d");
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest'];
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			$tglexpr2=$data2['expired'];			
			$bolexpr2=0;
			if ($tglexpr2<=$dtnow){$bolexpr2=1;}
			$th2=$sisacuti2tahunlalu;
			
			$dtold1=date("Y")-1; //sisa cuti di 1 tahun lalu
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			$sisacuti1tahunlalu=$data1['rest'];
			if(!isset($sisacuti1tahunlalu)){$sisacuti1tahunlalu=0;}
			$tglexpr1=$data1['expired'];
			$bolexpr1=0;
			if ($tglexpr1<=$dtnow){$bolexpr1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$dtold=date("Y"); //sisa cuti di tahun ini
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$sisacutitahunini=$data['rest'];
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			//echo "471 ".$sisacutitahunini." - ".$data['rest']." ".$str."<br/>";
			
			//sisa cuti di 2tahun lalu sekarang
			$sisacuti2tahunlalux=0; $take2=0;
			if($bolexpr2==0){
				if($th2>0){
					$sisacuti2tahunlalu=$sisacuti2tahunlalu-$duringx;
					$take2=6-$sisacuti2tahunlalu;
					if($sisacuti2tahunlalu<0){
						$sisacuti2tahunlalux=$sisacuti2tahunlalu*(-1);
						$duringx=$sisacuti2tahunlalux;
						$sisacuti2tahunlalu=0;
						$take2=6;
					}else{
						$duringx=0;
					}
				}
			}
			//sisa cuti di 1tahun lalu sekarang
			$sisacuti1tahunlalux=0;$take1=0;
			if($bolexpr1==0){
				if(($th1>0) && ($th2==0)){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-$duringx;
					$take1=6-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$duringx=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=6;
					}else{
						$duringx=0;
					}
				}elseif(($th1>0) && ($sisacuti2tahunlalux>0 || $sisacuti2tahunlalux==0)){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-($sisacuti2tahunlalux+$duringx);
					$take1=6-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$duringx=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=6;
					}else{
						$duringx=0;
					}
				}
			}
			//sisa cuti yg tahun ini
			$take=0;
			if(($th0>0) && ($th1==0) && ($th2==0)){
				$sisacutitahunini=$sisacutitahunini-$duringx;
				$take=6-$sisacutitahunini;
			}elseif(($th0>0) && ($sisacuti1tahunlalux>0 || $sisacuti1tahunlalux==0)){
				$sisacutitahunini=$sisacutitahunini-($sisacuti1tahunlalux+$duringx);
				$take=6-$sisacutitahunini;
			}
			$sisacutitahunini=($sisacutitahunini<0)?0:$sisacutitahunini;
			
			//echo "503 ".$leaveid." - ".$empid." ".$bolexpr2." ".$bolexpr1."<br/>";
			//echo "504 cuti 2thn lalu ".$sisacuti2tahunlalu." - ".$sisacuti2tahunlalux."<br/>";
			//echo "505 cuti 1thn lalu ".$sisacuti1tahunlalu." - ".$sisacuti1tahunlalux."<br/>";
			//echo "506 cuti ini ".$sisacutitahunini." - ".$duringx."<br/>";
			//exit;
			
			$take2=($take2<0)?0:$take2;
			$take1=($take1<0)?0:$take1;
			$take=($take<0)?0:$take;
			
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
				`update`, `username`) VALUES ('$empid', '$dtold2', '6', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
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
				`updated`, `username`) VALUES ('$empid', '$dtold1', '6', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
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
				`updated`, `username`) VALUES ('$empid', '$dtold', '6', '$take', '$sisacutitahunini', '$sisacutitahunini',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				$hasil=sql_query($qry);
			}
			//exit;
		}
		
	}

	function delete() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $SAVE_SUKSES; 
		global $SAVE_GAGAL;global $duringx;global $app1;global $app2;
		
		$hal="Delete Request Leave Permit";
				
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
		if((!empty($useraprov1)) && (!empty($useraprov2)) ){
			if(($useraprov1=="$keico_username") || ($useraprov2=="$keico_username")){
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
		}	
				
		$query = "SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		//echo "412 ".$query."<br/>";//exit;
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					
		$app1=$r['approved'];
		$dtapp1=$r['date_acc'];
		$usrapp1=$r['acc'];
		$app2=$r['approved2'];
		$leaveid=$r["leaveid"];
		$during=$r['during'];
		
		if(($app1=="c" && $approved=="c") || ($app2=="c" && $approved2=="c")){
			$sqlquery="DELETE FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		}elseif($app1=="" || $app2==""){
			$sqlquery="DELETE FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		}

		$tglx=$datepicker;
		$idx=$empid;
		$duringx=$during;
		
		$hasil=sql_query($sqlquery);   		
		if ($hasil){
			if(empty($msg)){				
				Log_User("delete", $hal, $empid." | ".$datepicker);
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
			}
			echo "<script language='javascript'>alert('Delete  success..');</script>";
			
			reduce_leave2();
			
			//histori smentara masukin ke tbahistoryleavea
			$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$datepicker')";	
			//echo "175 ".$query."<br/>";exit;
			sql_query($query);	
			
			include "proses_daily_att.php";	

			$datepicker=$tglx;
			$empid=$idx;

		}else{
			if(empty($msg)){
				$msg="Delete process fail..";
				echo "<script language='javascript'>alert('Delete process fail..');</script>";
				//echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}
				
	}

	function reduce_leave2(){
		global $leaveid; global $empid; global $duringx;global $keico_username;global $app1; 
		global $app2;global $action;global $datepicker;
				
		list($lid,$lname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$reduce_leave=$D['reduceleave'];
		echo "470 ".$duringx." - ".$app1." - ".$app2."-- ".$reduce_leave." ".$leaveid." ".$empid."<br/>";//exit;
		if ($reduce_leave==1 && $app1=='c' && $app2=='c'){
			
			$dtnow=date("Y-m-d");
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest']; 
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			$tgljoin2=$data2['birth']; 
			$tglexpr2=$data2['expired'];			
			$bolexpr2=0;
			$boljoin2=0;
			if ($tglexpr2<=$dtnow){$bolexpr2=1;}
			if ($tgljoin2>$dtnow){$boljoin2=1;}
			$th2=$sisacuti2tahunlalu;
			
			$dtold1=date("Y")-1; //sisa cuti di 1 tahun lalu
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=sql_query($str1);
			$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
			$sisacuti1tahunlalu=$data1['rest']; 
			if(!isset($sisacuti1tahunlalu)){$sisacuti1tahunlalu=0;}
			$tgljoin1=$data2['birth'];
			$tglexpr1=$data1['expired'];
			$bolexpr1=0;
			$boljoin1=0;
			if ($tglexpr1<=$dtnow){$bolexpr1=1;}
			if ($boljoin1>$dtnow){$boljoin1=1;}
			$th1=$sisacuti1tahunlalu;
			
			$dtold=date("Y"); //sisa cuti di tahun ini
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$sisacutitahunini=$data['rest'];
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			$tglexpr=$data['expired']; //cuti expired
			$tgljoin=$data['birth']; //cuti terbit
			$boljoin=0;
			if ($tgljoin>$dtnow){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek
			
			$now=date("Y-m-d");
			
			//echo "714 cutinow ".$boljoin." - ".$sisacutitahunini." ".$duringx."<br/>";
			
			//sisa cuti yg tahun ini
			$take=0;
			if($boljoin==0){
				if($sisacutitahunini<6){					
					$sisacutitahunini=$sisacutitahunini+$duringx;
					$take=6-$sisacutitahunini;
					$take=($take<0)?0:$take;
					$duringx=0;
				}	
				if($sisacutitahunini>6){
					$sisacutitahuninix=6-$sisacutitahunini;
					$sisacutitahuninix=$sisacutitahuninix *(-1);
					$sisacutitahunini=6;
					$duringx=$sisacutitahuninix;
					$take=0;
				}
				
			}	
			//echo "735 cuti1old ".$boljoin1." - ".$bolexpr1." ".$sisacuti1tahunlalu." ".$duringx."<br/>";
			//sisa cuti di 1tahun lalu sekarang
			$sisacuti1tahunlalux=0;$take1=0;
			if($bolexpr1==0 && $boljoin1==0){
				if($sisacuti1tahunlalu<6){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu+$duringx;
					$take1=6-$sisacuti1tahunlalu;
					$take1=($take1<0)?0:$take1;
					$duringx=0;
				}
					
				if($sisacuti1tahunlalu>6){
					$sisacuti1tahunlalux=6-$sisacuti1tahunlalu;
					$sisacuti1tahunlalux=$sisacuti1tahunlalux *(-1);
					$sisacuti1tahunlalu=6;
					$duringx=$sisacuti1tahunlalux;
					$take1=0;
				}
			}	
			//echo "755 cuti1old ".$boljoin2." - ".$bolexpr2." ".$sisacuti1tahunlalu." ".$duringx."<br/>";
			//sisa cuti di 2tahun lalu sekarang
			$sisacuti2tahunlalux=0; $take2=0;
			if($bolexpr2==0 && $boljoin2==0){
				if($sisacuti2tahunlalu<6){
					$sisacuti2tahunlalu=$sisacuti2tahunlalu+$duringx;
					$take2=6-$sisacuti2tahunlalu;
					$take2=($take2<0)?0:$take2;
					$duringx=0;
				}
					
				if($sisacuti2tahunlalu>6){
					$sisacuti2tahunlalux=6-$sisacuti2tahunlalu;
					$sisacuti2tahunlalux=$sisacuti2tahunlalux *(-1);
					$sisacuti2tahunlalu=6;
					$duringx=$sisacuti2tahunlalux;
					$take2=0;
				}
			}
				
			//echo "774nambah ".$datepicker." ".$duringx." - ".$empid." ".$tglexpr2." ".$bolexpr2." - ".$tglexpr1." ".$bolexpr1."<br/>";
			//echo "775 cuti 2thn lalu ".$sisacuti2tahunlalu." - ".$sisacuti2tahunlalux."<br/>";
			//echo "776 cuti 1thn lalu ".$sisacuti1tahunlalu." - ".$sisacuti1tahunlalux."<br/>";
			//echo "777 cuti ini ".$sisacutitahunini." - ".$duringx."<br/>";
			//exit;
			
			$take2=($take2<0)?0:$take2;
			$take1=($take1<0)?0:$take1;
			$take=($take<0)?0:$take;
			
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
				`updated`, `username`) VALUES ('$empid', '$dtold2', '6', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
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
				`updated`, `username`) VALUES ('$empid', '$dtold1', '6', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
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
				`updated`, `username`) VALUES ('$empid', '$dtold', '6', '$take', '$sisacutitahunini', '$sisacutitahunini',
				'".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "344 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}			
		}		
	}
		
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>	
<html>
<head>
    <title>Leave Permit</title>
    <?php echo $grabber; ?>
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
		
		
    </script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Leave Permit</p>
<form method="POST" action="<?php echo $uri; ?>?menu=att_leave.php" name="frmTAS">
	<div id="container" style="float:left;">
		<div style="border:1px solid #CCC; width:700px; overflow:auto">
			<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="700" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Leave Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="136" height="25"><strong>Employee ID</strong></td>
						<td width="200" ><span style="color:#F00000">
							<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" />
						</td>
						<td width="100" height="25"><strong>Full Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
						</td>
					</tr>
					<tr>
						<td width="136" height="25"><strong>Date</strong></td>
						<td>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
							<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						</td>
						<td height="25"><strong>Leave Code</strong></td>
						<td>
							<select name="select" id="leavecode" onchange="cek_jabodetabek();">
								<option value=""></option>
								<?php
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
							</select> 							
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Length</strong></td>
						<td>
							<input name="during" type="text"  id="during" value="<?php echo $during; ?>" size="3" maxlength="4" style="text-align:right;" onKeyPress="return NumberOnly(event)"> 
						  days &nbsp; max days : &nbsp; <span class="vmaxleave"></span>
						  <input type="hidden" name="maxleave" id="maxleave" />
						</td>
					  <td height="25"><strong>Letter</strong></td>
					  <td>
						<input name="letter" type="checkbox" id="letter" <?php if((strtolower($letter) == "c") || ($letter == "")) echo "checked";?>> 
							&nbsp;&nbsp;&nbsp;if checked on pay (dibayar = Yes)
							
							<font style="display:none" size="+2"> <strong>Leave Credits : <?php echo $leavecredit;?></strong></font>
							<input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" />
							
						</td>
					</tr>
					<tr>
					  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
					  <td><textarea name="descr" style="width: 150px; height: 50px;" id="descr" onKeyUp="update(descr, 30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
					</tr>
					<tr>
					  <td height="5"></td>
					  <td></td>
					</tr>
				</table>
		</div>
		<div style="clear:both; height:10px;"></div>

		<div style="border:1px solid #CCC; width:700px; overflow:hidden;">
			<table width="700" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box2"></td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
				<tr>
					<td>
						<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
						<input type="submit" name="delete" value="delete" onClick="return tanyasave();" class="button_delete" >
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
