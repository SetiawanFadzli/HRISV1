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
	//$viewx=$_POST['viewx'];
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
		$during=($during=="")?0:$during;
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$noletterawal=$noletter;
		
		if($during==0 || $leaveid==''){
			echo "<script language='javascript'>alert('Check leave code and duration.!');history.go(-1);</script>";
			exit;
		}
		
		include "function_file/function_holidaycheck.php";
		$v=0;
		if($during>1) {
			list($a, $b, $c)=explode("-", $datepicker); //$a=tahun $b=bulan $c=tgl
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $b, $c + ($during-1), $a));
			//echo "71 ".$datepicker." to ".$datepicker2."<br/>";//exit;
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
				
				$datepicker=holidaycheck($datepicker, $empid,$leaveid);
				//echo "==> 84lv ".$datepicker."<br/>";
				save();
				
				$datetime1 =$datepicker;
				
				$datetime1 = date ("Y-m-d", strtotime("+1 day", strtotime($datetime1)));//looping tambah 1 date
				if($lengthx>0){
					$datepicker2 =$datetime1;
				}
				//echo "==> 93lv ".$datetime1." - ".$datepicker2." - ".$lengthx." ".$v."<br/>";
				//if($v==15){exit;}
			}
			
			//exit;	
		}else{
			
			save();
		}
		echo '<script language="javascript">alert("Save process! \n Sukses: '.$yes." => ".$SAVE_SUKSES.' \n\n Gagal: '.$no." => ".$SAVE_GAGAL.' ");</script>';
		include "proses_daily_att.php";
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
		global $SAVE_GAGAL;global $duringx;global $yes;global $no;
		
		$hal="Report Request Leave Permit";
				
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
							`username`, `updateid`, `tgl_input`, `fproc`) VALUES ('$noletter', '$empid', '$datepicker',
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
		//echo "204 ".$sqlquery."<br/>";//exit;
		$tglx=$datepicker;
		$idx=$empid;
		$duringx=$during;
		
		$hasil=sql_query($sqlquery);   		
		if ($hasil){
			$yes++;
			$SAVE_SUKSES.=$datepicker.", ";
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid." | ".$datepicker);
					
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				//save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit Report',0,0,$now,$keico_username,"waiting to approve",$noletter);

				//echo "<script language='javascript'>alert('Save process success..');</script>";
			}
			reduce_leave();
			//include "proses_daily_att.php";	

			$datepicker=$tglx;
			$empid=$idx;

		}else{
			$no++;
			$SAVE_GAGAL.=$datepicker.", ";
			if(empty($msg)){
				$msg="Save process fail..";
				//echo "<script language='javascript'>alert('Save process fail..');</script>";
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
			$bolexpr2=0;
			$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=sql_query($str2);
			$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
			$sisacuti2tahunlalu=$data2['rest'];
			$tglexpr2=$data2['expired'];
			$creditlv2=$data2['creditlv'];			
			if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
			if ($tglexpr2<=$dtnow){$bolexpr2=1;}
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
			if ($tglexpr1<=$dtnow){$bolexpr1=1;}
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
					$sisacuti2tahunlalu=$sisacuti2tahunlalu-$duringx;
					$take2=$creditlv2-$sisacuti2tahunlalu;
					if($sisacuti2tahunlalu<0){
						$sisacuti2tahunlalux=$sisacuti2tahunlalu*(-1);
						$duringx=$sisacuti2tahunlalux;
						$sisacuti2tahunlalu=0;
						$take2=$creditlv2;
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
					$take1=$creditlv1-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$duringx=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=$creditlv1;
					}else{
						$duringx=0;
					}
				}elseif(($th1>0) && ($sisacuti2tahunlalux>0 || $sisacuti2tahunlalux==0)){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-($sisacuti2tahunlalux+$duringx);
					$take1=$creditlv1-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$duringx=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=$creditlv1;
					}else{
						$duringx=0;
					}
				}
			}
			//sisa cuti yg tahun ini
			$take=0;
			if(($th0>0) && ($th1==0) && ($th2==0)){
				$sisacutitahunini=$sisacutitahunini-$duringx;
				$take=$creditlv0-$sisacutitahunini;
			}elseif(($th0>0) && ($sisacuti1tahunlalux>0 || $sisacuti1tahunlalux==0)){
				$sisacutitahunini=$sisacutitahunini-($sisacuti1tahunlalux+$duringx);
				$take=$creditlv0-$sisacutitahunini;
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
				`update`, `username`) VALUES ('$empid', '$dtold2', '$creditlv2', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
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
		$id=$r['noletter'];
		
		//if(($app1=="c" && $approved=="c") || ($app2=="c" && $approved2=="c")){
		//	$sqlquery="DELETE FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		//}elseif($app1=="" || $app2==""){
		//	$sqlquery="DELETE FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		//}
		
		$sqlquery = "UPDATE `tbaleavea` SET `approved`='u', `acc`='".$keico_username."',`date_acc`=NOW(),
		`approved2`='u', `acc2`='".$keico_username."',`date_acc2`=NOW()  WHERE `noletter`='$id'";

		$tglx=$datepicker;
		$idx=$empid;
		$duringx=$during;
		
		$hasil=sql_query($sqlquery);   		
		if ($hasil){
			if(empty($msg)){				
				Log_User("Canceled", $hal, $empid." | ".$datepicker);
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
			}
			
			reduce_leave2();
			
			//jika dibatalkan kirimke tabel yg lain, tabel yg ini di hapus
			$q1 = "SELECT * FROM `tbaleavea` WHERE `noletter` = '$id'";
			$my1 = sql_query($q1);
			$no1 = sql_num_rows($my1);
			if($no1>=1){
				$q2="INSERT INTO `tbaleavea_reject` SELECT * FROM `tbaleavea`  WHERE `tbaleavea`.`noletter` ='$id'";	
				sql_query($q2);
				
				$q3 = "DELETE FROM `tbaleavea` WHERE `noletter` = '$id'";
				sql_query($q3);
			}

			//histori smentara masukin ke tbahistoryleavea
			$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$datepicker')";	
			//echo "175 ".$query."<br/>";exit;
			sql_query($query);	
			
			include "proses_daily_att.php";	

			$datepicker=$tglx;
			$empid=$idx;

			echo "<script language='javascript'>alert('Delete  success..');window.close();</script>";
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
		//echo "470 ".$duringx." - ".$app1." - ".$app2."-- ".$reduce_leave." ".$leaveid." ".$empid."<br/>";//exit;
		if ($reduce_leave==1 && $app1=='c' && $app2=='c'){
			
			$dtnow=date("Y-m-d");
			$bolexpr2=0;
			$boljoin2=0;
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
			if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
			$th0=$sisacutitahunini;
			$tglexpr=$data['expired']; //cuti expired
			$tgljoin=$data['birth']; //cuti terbit
			$creditlv0=$data['creditlv'];
			if ($tgljoin>$dtnow){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek
			
			$now=date("Y-m-d");
			
			//echo "714 cutinow ".$boljoin." - ".$sisacutitahunini." ".$duringx."<br/>";
			
			//sisa cuti yg tahun ini
			$take=0;
			if($boljoin==0){
				if($sisacutitahunini<$creditlv0){					
					$sisacutitahunini=$sisacutitahunini+$duringx;
					$take=$creditlv0-$sisacutitahunini;
					$take=($take<0)?0:$take;
					$duringx=0;
				}	
				if($sisacutitahunini>$creditlv0){
					$sisacutitahuninix=$creditlv0-$sisacutitahunini;
					$sisacutitahuninix=$sisacutitahuninix *(-1);
					$sisacutitahunini=$creditlv0;
					$duringx=$sisacutitahuninix;
					$take=0;
				}
				
			}	
			//echo "735 cuti1old ".$boljoin1." - ".$bolexpr1." ".$sisacuti1tahunlalu." ".$duringx."<br/>";
			//sisa cuti di 1tahun lalu sekarang
			$sisacuti1tahunlalux=0;$take1=0;
			if($bolexpr1==0 && $boljoin1==0){
				if($sisacuti1tahunlalu<$creditlv1){
					$sisacuti1tahunlalu=$sisacuti1tahunlalu+$duringx;
					$take1=$creditlv1-$sisacuti1tahunlalu;
					$take1=($take1<0)?0:$take1;
					$duringx=0;
				}
					
				if($sisacuti1tahunlalu>$creditlv1){
					$sisacuti1tahunlalux=$creditlv1-$sisacuti1tahunlalu;
					$sisacuti1tahunlalux=$sisacuti1tahunlalux *(-1);
					$sisacuti1tahunlalu=$creditlv1;
					$duringx=$sisacuti1tahunlalux;
					$take1=0;
				}
			}	
			//echo "755 cuti1old ".$boljoin2." - ".$bolexpr2." ".$sisacuti1tahunlalu." ".$duringx."<br/>";
			//sisa cuti di 2tahun lalu sekarang
			$sisacuti2tahunlalux=0; $take2=0;
			if($bolexpr2==0 && $boljoin2==0){
				if($sisacuti2tahunlalu<$creditlv2){
					$sisacuti2tahunlalu=$sisacuti2tahunlalu+$duringx;
					$take2=$creditlv2-$sisacuti2tahunlalu;
					$take2=($take2<0)?0:$take2;
					$duringx=0;
				}
					
				if($sisacuti2tahunlalu>$creditlv2){
					$sisacuti2tahunlalux=$creditlv2-$sisacuti2tahunlalu;
					$sisacuti2tahunlalux=$sisacuti2tahunlalux *(-1);
					$sisacuti2tahunlalu=$creditlv2;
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
			//cek_leavecode();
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
		
		
    </script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Leave Permit</p>
<form method="POST" action="<?php echo $uri; ?>?menu=att_leave.php" name="frmTAS">
	<div id="container" style="float:left;">
		<div style="border:1px solid #CCC; width:750px; overflow:auto">
			<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
				<table width="750" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Leave Information																		
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<?php
						$leavethisyear=0;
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
								$joindt=$r['pointofdate'];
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
								if ($tglexpr2<=$now){$bolexpr2=1;}
								
								$dtold1=date("Y")-1;
								$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
								//echo "543 ".$str."<br>";
								$sql1=sql_query($str1);
								$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
								$sisacutitahunlalu=$data1['rest']; //sisa cuti di tahun lalu
								$tglexpr1=$data1['expired'];
								$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
								$bolexpr1=0;
								if ($tglexpr1<=$now){$bolexpr1=1;}
								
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
						<td width="136" height="25"><strong>Employee ID</strong></td>
						<td width="200" ><span style="color:#F00000">
							<input type="text" name="empid" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" />
							<input type="hidden" name="viewx" id="viewx" value="<?php echo $viewx; ?>" size="1"/>	
							<input type="hidden" name="leavethisyear" id="leavethisyear" value="<?php echo $leavethisyear; ?>" size="1" />	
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
							<select name="select" id="leavecode" onchange="cek_leavecode();">
								<option value=""></option>
								<?php
									$sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
									$Rquery=sql_query($sqlquery);
								 
									while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
										$leave=$data['leaveid'].",".$data['leavename'];
										$leavenm=$data['leavename'];
										$fct=$data['reduceleave'];
									  
										if (($leavethisyear==0 && $fct==1) || (strtolower($leavenm)=="cuti bersama")) {
										}else{
											$ya=strtolower($leaveid) == strtolower($leave)? " selected": "";
											echo "<option value='$leave'{$ya}>".$leavenm."</option>";
										}
									}
								?>
							</select> 
							<input type="hidden" name="maxleave" id="maxleave" />	
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Length</strong></td>
						<td>
							<input name="during" type="text"  id="during" value="<?php echo $during; ?>" size="3" maxlength="4" style="text-align:right;" onKeyPress="return NumberOnly(event)" onkeyup="cekMaxLeave();"> 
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
						<td colspan="2" style="<?php if($viewx==0){echo "display:none";}?> "> 
							<?php if($viewx==1){ ?>
							<span style="<?php if($boljoin==1){echo "color:gray";}?> ">
								<?php echo date("Y"); ?> &nbsp; Terbit : <?php echo $leavedt; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr; ?> &nbsp;&nbsp; sisa : <?php echo $sisacutitahunini; ?>								
							</span> <br>
							<span style="<?php if($bolexpr1==1){echo "color:red";} ?>">
								<?php echo date("Y")-1; ?> &nbsp; Terbit : <?php echo $leavedt1; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr1; ?> &nbsp;&nbsp; sisa : <?php echo $sisacutitahunlalu; ?>
							</span> <br>
							<span style="<?php if($bolexpr2==1){echo "color:red";}?>">
								<?php echo date("Y")-2; ?> &nbsp; Terbit : <?php echo $leavedt2; ?> &nbsp;&nbsp; Hangus : <?php echo $leaveexpr2; ?> &nbsp;&nbsp; sisa : <?php echo $sisacuti2tahunlalu; ?> &nbsp;&nbsp; Total Cuti : <?php echo $leavethisyear; ?>									
							</span>
							<?php } ?>
						</td> 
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
						<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>&nbsp;&nbsp;&nbsp;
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
			//getReduceLeave();
			//getMaxLeave();
			//cek_leavecode();
		});
		
		//cek_leavecode();
		//getReduceLeave();
		//getMaxLeave();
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
