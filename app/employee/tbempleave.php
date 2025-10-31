
<?php
	include "function_file/function_getsys.php";
	
	error_reporting(0);
	getSystem();
	
	if(!isset($_POST['nik'])){
		$_POST['nik']="";
	}
	if(!isset($_POST['joindt'])){
		$_POST['joindt']="";
	}
	if(!isset($_POST['yearlv'])){
		$_POST['yearlv']="";
	}
	if(!isset($yearlv)){
		$yearlv="";
	}
	if(!isset($_POST['balance'])){
		$_POST['balance']="";
	}
	if(!isset($balance)){
		$balance="";
	}
	if(!isset($_POST['take'])){
		$_POST['take']="";
	}
	if(!isset($take)){
		$take="";
	}
	if(!isset($leavethisyearbeused)){
		$leavethisyearbeused="0";
	}
	if(!isset($leaveexpr)){$leaveexpr="";}
	if(!isset($leaveexpr2)){$leaveexpr2="";}
	if(!isset($leavedt)){$leavedt="";}	
	
	$valuemenu="tbemplistleave.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];

	$hal="Master Employee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbemplistleave.php");exit();}
		
	if(empty($id_emp)){
		$id_emp=getMyCookies("empidcookies");
	}
	$empid=$id_emp;
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if($_GET['action']=='selectyear'){
		//echo "masuk1a ".$_POST['empid'].$empid."<br/>";//exit;
		$empid=$_GET['empid'];
		$yearlv=$_GET['yearlv'];
		$balance=$_GET['balance'];		
	}
	
	if(!isset($_POST['save'])){
		$_POST['save']="";
	}
	
	if($_POST['save']) {
		//echo "masuk1a "."<br/>";exit;
		$empid=$_POST['empid'];
		
		$mk=$_POST['mk'];
		$empsts=$_POST['empsts'];
		$joindt=$_POST['joindt'];
		$hire=$_POST['hire'];
		
		$cutibersama=$_POST['cutibersama'];
		
		$leavelast2yearremain=$_POST['leavelast2yearremain'];
		$leavelast1yearremain=$_POST['leavelast1yearremain'];
		$leavethisyearremain=$_POST['leavethisyearremain'];
				
		$leavelast2yearremainnow=$_POST['leavelast2yearremainnow'];
		$leavelast1yearremainnow=$_POST['leavelast1yearremainnow'];
		$leavethisyearremainnow=$_POST['leavethisyearremainnow'];

		$cutiold2=$_POST['cutiold2'];		
		$cutiold1=$_POST['cutiold1'];
		$cutiold=$_POST['cutiold'];
		
		$leaveexpr2=$_POST['leaveexpr2'];
		$leaveexpr1=$_POST['leaveexpr1'];
		$leaveexpr=$_POST['leaveexpr'];
		
		$leavedt2=$_POST['leavedt2'];
		$leavedt2=$_POST['leavedt1'];
		$leavedt=$_POST['leavedt'];
		
		$flaglv=$_POST['flaglv'];
		$flaglv=($flaglv=="on")?1:0;
		
		save();
		
	}
	//else{
		//echo "masuk1b ".$empid."<br/>";//exit;
		$sqlquery="SELECT `empid`,`nik`,`hiredate`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`,`annualleave`,`leavecredits`,`empstsid`,`cutibersama`,`pointofdate`,`oldleave`,
			`oldleaveleftover`,`flag_leave` FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		//echo "64 ".$sqlquery."<br>";
		$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
		
		if($data){
		
			$name=$data['fullname'];
			$leavethisyearbeused =0;

			$now=date("Y-m-d");
			$nik=$data['nik'];
			$empsts=$data['empstsid'];
			$empstsidx=explode(",",$data['empstsid']);
			$empstsid=$empstsidx[1];
			
			$flaglv=$data['flag_leave'];
			
			//$hire=substr($data['hiredate'],-5,5);
			if($empstsid=="Permanent") {
				if($flaglv=="1"){
					$joindt=$data['pointofdate'];
				}else{
					$joindt=$data['hiredate']; 
				}
				$hire=substr($joindt,-5,5);
								
			}elseif($empstsid=="Contract") {
				$joindt=$data['pointofdate'];
				$hire=substr($joindt,-5,5);
				$leavedt=date('Y')."-".$hire;			
			}else{
				$leavethisyear=0;
				$leavethisyearremain=0;
				$leavelast1year=0;
				$leavelast1yearbeused=0;
				$leavelast1yearremain=0;
				$leavelast2year=0;
				$leavelast2yearbeused=0;
				$leavelast2yearremain=0;
				$joindt=$data['hiredate'];
				$leavedt="";
				$leaveexpr ="";
				$cutibersama="";
				$mk=0;
			}
			
			if($empstsid<>"Harian Lepas"){
				//masa kerja karyawan
				$mk=0;
				if(!isset($joindt)){$joindt="";}
				if($joindt<>""){
					$diff  = date_diff(date_create($joindt), date_create($now));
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
							
			}			
			
			$dtold=date("Y")-2;
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "543 ".$str."<br>";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$leavelast2yearremainnow=$data['rest']; //sisa cuti 2tahun lalu
			$leavelast2yearremainnow=($leavelast2yearremainnow<0)?"":$leavelast2yearremainnow;
			$leavelast2yearremain=$leavelast2yearremainnow;
			
			$dtold=date("Y")-1;
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "543 ".$str."<br>";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$leavelast1yearremainnow=$data['rest']; //sisa cuti di tahun lalu
			$leavelast1yearremainnow=($leavelast1yearremainnow<0)?"":$leavelast1yearremainnow;
			$leavelast1yearremain=$leavelast1yearremainnow;
			
			$dtold=date("Y");
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "564 ".$str."<br>";
			$sql=sql_query($str);
			$data=sql_fetch_array($sql,MYSQLI_ASSOC);
			$leavethisyearremainnow=$data['rest'];//6-$leavethisyearbeused;
			$leavethisyearremainnow=($leavethisyearremainnow<0)?"":$leavethisyearremainnow;
			$leavethisyearremain=$leavethisyearremainnow;
			
			//warna txt default
			$bg="background-color: #F0FFFF;";
			
			//echo "300 ".$empstsid," - ".$mk."<br/>";
			if ($leavedt==$now){$leavethisyearremainnow=6;$leavethisyearremain=6;}
			if (($empstsid=="Contract") && ($mk<10)) { 
				$leavelast2yearremain=0;
				$leavelast2yearremainnow=0;
				$leavelast1yearremain=0;
				$leavelast1yearremainnow=0;
				$leavethisyearremainnow=0;
				$leavethisyearremain=0;
				$cutibersama=0;
				$leavethisyear=0;
			}
			
			//kalo tglexpired sudah lewat sisa di nol kan saja.
			$cuti2=$leavelast2yearremainnow;
			if($now>$leaveexpr2){
				$cuti2=0;
				$bg2="background-color: #FFE4E1;";
			}else{
				$bg2="background-color: #FFFFFF;";
			}
			$cuti1=$leavelast1yearremainnow;
			if($now>$leaveexpr1){
				$cuti1=0;
				$bg1="background-color: #FFE4E1;";
			}else{
				$bg1="background-color: #FFFFFF;";
			}
			$leavethisyear=$leavethisyearremain+$cuti1+$cuti2;
			$leavethisyearnow=$leavethisyearremainnow+$cuti1+$cuti2;
			//$leavethisyearbeused
			//echo "309= ".$now." - ".$leaveexpr1."<br/>";
			

		}			 
	//}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $name;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $keyname;global $num; global $uri;
		global $empsts; global $mk; global $joindt; global $hire;
		global $leavelast2yearremain; global $leavelast2yearremainnow;
		global $leavelast1yearremain; global $leavelast1yearremainnow;
		global $leavethisyearremain; global $leavethisyearremainnow; global $cutibersama;
		global $leaveexpr2; global $leaveexpr1; global $leaveexpr; 
		global $cutiold2; global $cutiold1; global $cutiold;
		global $leavedt2; global $leavedt1; global $leavedt; global $flaglv;
		
		//echo "267 flag ".$flaglv."<br/>";exit;
		
		$query="SELECT * FROM `tbempinfa` WHERE `empid` = '$empid'";
		//echo "274 ".$query."<br/>";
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
				$leavethisyear=0;
				$leavethisyearremain=0;
				$leavelast1year=0;
				$leavelast1yearbeused=0;
				$leavelast1yearremain=0;
				$leavelast2year=0;
				$leavelast2yearbeused=0;
				$leavelast2yearremain=0;
				$joindt=$data['hiredate'];
				$leavedt="";
				$leaveexpr ="";
				$cutibersama="";
				$mk=0;
			}
			
			if($empstsid<>"Harian Lepas"){
				//masa kerja karyawan
				$mk=0;
				if(!isset($joindt)){$joindt="";}
				if($joindt<>""){
					$diff  = date_diff(date_create($joindt), date_create($leavedt));
					$mk=$diff->y;
				}
				//echo "318 ".$joindt."<br/>";
				//terbit cuti
				$leavedt2=date('Y')-2 ."-".$hire;  //misal 2020-2 = 2018
				$leavedt1=date('Y')-1 ."-".$hire;  //misal 2020-1 = 2019
				$leavedt=date('Y')."-".$hire; //misal 2020 = 2019
				
				//expired cuti 2 tahun lalu
				$leavedtold=date('Y')-2 ."-".$hire;
				list($c, $a, $b) = explode("-", $leavedtold); //c=tahun a=bulan  b=hari
				$leaveexpr2 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
				//expired cuti 1 tahun lalu
				$leavedtold=date('Y')-1 ."-".$hire;
				list($c, $a, $b) = explode("-", $leavedtold);
				$leaveexpr1 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
				//expired cuti tahun ini
				$leavedtold=date('Y') ."-".$hire;
				list($c, $a, $b) = explode("-", $leavedtold);
				$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
							
			}			
			
			$query="UPDATE `tbempinfa` SET `annualleave` = '6',`leavecredits` = '$leavethisyearnow',";
			$query.="`flag_leave` = '$flaglv' WHERE `empid` = '$empid'";
			
			if(!isset($cutibersama)){$cutibersama="0";}
			if(!isset($leavelast2yearremain)){$leavelast2yearremain="0";}
			if(!isset($leavelast1yearremain)){$leavelast1yearremain="0";}
			if(!isset($cutiold2)){$cutiold2="0";}
			if (($cutiold2==0) && ($leavelast2yearremain==$leavelast2yearremainnow)){
				$cutiold2=6-$leavelast2yearremainnow;
			}
			
			//simpan perubahan cuti tahun ini, jika belum terbi cuti nolkan
			If($leavedt<=$now){
				$cuti=6;
				$cutiold=$leavethisyearremainnow;
			}else{
				$cuti=0;
				$cutiold=0;
				$leavethisyearremainnow=0;
			}
			if($leavethisyearremainnow==6){
				$cutiold=0;
			}
			//echo "356 cuti thn ini ".$leavedt." - ".$cutiold." ".$leavethisyearremainnow."<br/>";exit;

			$leavelast2yearremain=$leavelast2yearremainnow;
			$cutiold2=6-$leavelast2yearremainnow;
			//simpan perubahan cuti 2thn lalu 2018
			$leavedtold=date('Y')-2; 
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' And yearlv='$leavedtold' ";		
			$mysql2=sql_query($str);
			$r2=sql_fetch_array($mysql2, MYSQLI_ASSOC);
			if($r2){
				$qry="UPDATE `tbempleavehis` set `take` = '$cutiold2',`rest` = '$leavelast2yearremainnow',
				`balance`='$leavelast2yearremain', `expired`='$leaveexpr2',`updated`='".date('Y-m-d H:m:s')."', 
				`username`='$keico_username',`locked`='1',`joined`='$joindt',`birth`='$leavedt2',`mkth`='$mk'";				
				$qry.=" WHERE `empid` = '$empid' And yearlv='$leavedtold'";
				
				//echo "325 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}else{
				$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`joined`,`birth`,  `expired`,`locked`,`empstsid`,`mkth`, `updated`, `username`) VALUES 
				('$empid', '$leavedtold', '6', '$cutiold2', '$leavelast2yearremainnow', '$leavelast2yearremain',
				'$joindt', '$leavedt2','$leaveexpr2','1','$empsts','$mk', '".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "333 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
				
			}
			
			//simpan perubahan cuti 1thn lalu 
			$leavelast1yearremain=$leavelast1yearremainnow;
			$cutiold1=6-$leavelast1yearremainnow;
			$leavedtold=date("Y")-1; 
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' And yearlv='$leavedtold' ";		
			$mysql2=sql_query($str);
			$r2=sql_fetch_array($mysql2, MYSQLI_ASSOC);
			if($r2){
				$qry="UPDATE `tbempleavehis` set `take` = '$cutiold1',`rest` = '$leavelast1yearremainnow',
				`balance`='$leavelast1yearremain', `expired`='$leaveexpr1', `updated`='".date('Y-m-d H:m:s')."', 
				`username`='$keico_username',`locked`='1',`joined`='$joindt',`birth`='$leavedt1',`mkth`='$mk'";				
				$qry.=" WHERE `empid` = '$empid' And yearlv='$leavedtold'";
				
				//echo "351 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
			}else{
				$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
				`joined`,`birth`,  `expired`,`locked`,`empstsid`,`mkth`, `updated`, `username`) VALUES 
				('$empid', '$leavedtold', '6', '$cutiold1', '$leavelast1yearremainnow', '$leavelast1yearremain',
				'$joindt', '$leavedt1','$leaveexpr1','1','$empsts','$mk', '".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "359 ".$qry."<br/>";//exit;
				$hasil=sql_query($qry);
				
			}
			
			//simpan perubahan cuti tahun ini, jika belum terbit cuti nolkan
			If($leavedt<=$now){
				$cuti=6;
				$cutiold=$leavethisyearremainnow;
			}else{
				$cuti=0;
				$cutiold=0;
				$leavethisyearremainnow=0;
				$leavethisyearremain=0;
			}
			if($leavethisyearremainnow==6){
				$cutiold=0;
			}
			
			$leavedtnew=date("Y"); 
			$leavednew=date('Y') ."-".$hire;
			list($c, $a, $b) = explode("-", $leavednew);
			$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b, $c));
			
			$str3="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' And yearlv='$leavedtnew' ";		
			$mysql3=sql_query($str3);
			$r3=sql_fetch_array($mysql3, MYSQLI_ASSOC);
			if($r3){
				$qry3="UPDATE `tbempleavehis` set `take` = '$cutiold',`rest` = '$leavethisyearremainnow',
				`balance`='$leavethisyearremain', `bersamalv`='$cuti',`bersamarest`='$cutibersama',`expired`='$leaveexpr',
				`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username',`locked`='1', `creditlv`='$cuti',
				`joined`='$joindt',`birth`='$leavedt',`mkth`='$mk'";				
				$qry3.=" WHERE `empid` = '$empid' And yearlv='$leavedtnew'";
				
				//echo "386 ".$qry3."<br/>";//exit;
				$hasil=sql_query($qry3);
			}else{
				$qry3="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`,`bersamalv`,`bersamarest`, 
				`joined`,`birth`,  `expired`,`locked`,`empstsid`,`mkth`, `updated`, `username`) VALUES 
				('$empid', '$leavedtnew', '$cuti', '$cutiold', '$leavethisyearremainnow', '$leavethisyearremain','6', '$cutibersama',
				'$joindt', '$leavedt','$leaveexpr','1','$empsts','$mk', '".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "394 ".$qry3."<br/>";//exit;
				$hasil=sql_query($qry3);
				
			}
			
		}
		
		//echo "231 =>".$query."<br/>";exit;
	  	$hasil=sql_query($query);
	  	if(!isset($aktif)){
			$aktif="";
		}
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, getMyCookies("empid")." => ".$empid);				
			
				}
				// echo "84";
				// exit;
				echo "<script language='javascript'>alert('Save process success..'); </script>";//window.location='{$uri}?menu=tbemplistleave.php';
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}

		
?> 
<html>
<head>
<title>Employee -> leave</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return true;//validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;	
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}		
	}
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}
</script>
</head>

<body>
	<p style="text-align:center;font-weight:bold;">EMPLOYEE LEAVE</p>
	<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbempleave.php&action=change" >
	<div id="container">
		<div style="border:1px solid #CCC; width:1200px; overflow:auto">
			<table width="1200" border="0" cellspacing="2" cellpadding="2">
				<tr  style="color:#000; text-align:center; height:25px;" > 
					<td height="30" colspan="3" class="title_in_box1">EMPLOYEE LEAVE INFORMATION</td>
				</tr>
				<tr>
					<td height="1" colspan="2"></td>
					<td rowspan="15">
					
						<div class="" style="width:650px; height:450px; border:1px solid #CCC; border-radius:15px 15px 0px 0px; box-shadow:2px 1px 2px 2px rgb(204, 204, 204); overflow:auto">
							<table width="650" cellpadding="1" cellspacing="1" bgcolor="#CCCCCC" style="border-radius:13px 13px 0px 0px;">
								<tr style="color:#000; text-align:center; height:25px;" >
									<td style="font-family:Arial, Helvetica, sans-serif; background:url('<?php echo 'images/field.png'; ?>')">Date</td>
									<td style="background:url('<?php echo 'images/field.png'; ?>')">Day</td>
									<td style="background:url('<?php echo 'images/field.png'; ?>')">Name</td>
									<td width="70" style="background:url('<?php echo 'images/field.png'; ?>')">Descr</td>
									<td style="background:url('<?php echo 'images/field.png'; ?>')">Reduce</td>
								</tr>
								<?php
									$sql="select * from `tbaleavea` where `empid`='$empid'  and (`approved`='c' and `approved2`='c') And (leaveid='C,Cuti') order by `datet` DESC";
									// "363 ".$sql."<br/>";
									$exc_sql = @sql_query($sql);
									while($data = @sql_fetch_array($exc_sql,MYSQLI_ASSOC)){
										$leavex=explode(",",$data['leaveid']);
										
										$query="select * from `tbtleavea` where `leaveid` = '$leavex[0]' "; //and `reduceleave`='1'
										$mysql=sql_query($query);
										$r=sql_fetch_array($mysql, MYSQLI_ASSOC);

										if($r){
											$descrx=explode(",",$data['descr']);
											if(!isset($descrx[1])){$descrx[1]="";}
											if ($descrx[1]==""){
												$descr=$descrx[0];
											}else{
												$descr=$descrx[1];
											}
											$descr=trim(strtolower($descr));
											if($r['reduceleave']==1){
												$reduce="Yes";
											}else{
												$reduce="";
											}
											
										
								?>
											<tr style="color:#000; height:25px; background:#FFF;" >
												<td width="50" style="text-align:center;"><?php echo $data['datet'];?></td>
												<td width="30" style="text-align:center;"><?php echo $data['during'];?></td>
												<td width="80">&nbsp;&nbsp;&nbsp;<?php echo $data['leaveid'];?></td> 
												<td width="120" >&nbsp;&nbsp;&nbsp;<?php echo $descr;?></td>
												<td width="50" style="text-align:center;">&nbsp;&nbsp;&nbsp;<?php echo $reduce;?></td>
											</tr>
								<?php
										}
									}
								?>

							</table>
						</div>
						
					</td>
				</tr>
				<tr>
					<td width="200" height="27">&nbsp;&nbsp;<strong>UserID</strong></td>
					<td width="550">
						<input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" size="20" readonly style="background:#FFF"/>
					</td>	
 				</tr>
				<tr >
					<td height="27">&nbsp;&nbsp;<strong>Employee Name</strong></td>
					<td  >
						<?php	if(!isset($name)){$name="";}	?>
						<input name="name" id="name" type="text" value="<?php echo $name; ?>" size="40" readonly style="background:#FFF"/>
					</td>
 				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>NIK </strong></td>
					<td>
						<?php	if(!isset($nik)){$nik="";}	?>
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="nik" id="nik" value="<?php echo $nik; ?>" size="20" readonly style="background:#FFF"/>
					</td>	
 				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>Status</strong></td>
					<td>
						<?php	if(!isset($empstsid)){$empstsid="";}	?>
						<input type="text" name="empstsid" id="empstsid" value="<?php echo $empstsid; ?>" readonly style="background:#FFF;font-weight:bold;"/>
					</td>
				</tr>
				<tr>
					<?php 	$dtmasuk="Join Date";					
							if($empstsid=="Permanent") { 
								if($flaglv<>"1"){
									$dtmasuk="Active date";
								}
							}
					?>
					<td height="27">&nbsp;&nbsp;<strong><?php echo $dtmasuk; ?></strong></td>
					<td>
						<?php	if(!isset($joindt)){$joindt="";}	?>
						<input name="joindt" id="joindt" type="text" value="<?php echo $joindt; ?>" size="10" readonly style="background:#FFF;font-weight:bold;"/>
						&nbsp;Awal Join
					<?php 	if($empstsid=="Permanent") { ?>
								<input type="checkbox" name="flaglv" <?php if($flaglv=="1"){echo "checked='checked'";}?>/>
								<strong><?php echo "Checklist if Use Join date"; ?>								
					<?php	}	?>
					</td>
				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>Work Periode</strong></td>
					<td>
						<?php	if(!isset($mk)){$mk="";}	?>
						<input type="number" style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" name="mk" id="mk" value="<?php echo $mk; ?>" readonly style="text-align:center;background:#FFF;font-weight:bold;"/>
						&nbsp;&nbsp;&nbsp;Year / Masa Kerja
					</td>
				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>Cuti Bersama <?php echo date("Y"); ?></strong></td>
					<td>
						<input type="number" style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" name="cutibersama" id="cutibersama" value="<?php echo $cutibersama; ?>" readonly style="text-align:center;background:#FFF;font-weight:bold;"/>
						&nbsp;&nbsp;&nbsp;LeftOver: 
						<span style="font-weight:bold;"> <?php if(!isset($cutibersama)){$cutibersama="0";} echo $cutibersama;?> </span>
					</td>
				</tr>
				<tr>
					<td colspan="2";> <hr></td>
				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>leftover <?php echo date("Y")-2; ?></strong></td>
					<td>
						<?php if ($empstsid=="Contract" && $mk<10)  { ?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#DCDCDC; display:none" type="number" name="leavelast2yearremain" id="leavelast2yearremain" value="<?php echo $leavelast2yearremain; ?>" readonly step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;<?php echo $bg2; ?>" type="number" name="leavelast2yearremainnow" id="leavelast2yearremainnow" value="<?php echo $leavelast2yearremainnow; ?>" readonly step="any"/>
						<?php } else {?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#DCDCDC; display:none" type="number" name="leavelast2yearremain" id="leavelast2yearremain" value="<?php echo $leavelast2yearremain; ?>" step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;<?php echo $bg2; ?>" type="number" name="leavelast2yearremainnow" id="leavelast2yearremainnow" value="<?php echo $leavelast2yearremainnow; ?>" step="any"/>
						<?php } ?>
							&nbsp;&nbsp;&nbsp;in-exp: <span style="font-weight:bold;"> <?php echo $leavedt2." - ".$leaveexpr2; ?> </span>
					</td>
				</tr>
				<tr>
					<td height="27">&nbsp;&nbsp;<strong>leftover <?php echo date("Y")-1; ?></strong></td>
					<td>
						<?php if ($empstsid=="Contract" && $mk<10)  { ?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#DCDCDC; display:none" type="number" name="leavelast1yearremain" id="leavelast1yearremain" value="<?php echo $leavelast1yearremain; ?>" readonly step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;<?php echo $bg1; ?>" type="number" name="leavelast1yearremainnow" id="leavelast1yearremainnow" value="<?php echo $leavelast1yearremainnow; ?>" readonly step="any"/>
						<?php } else {?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#DCDCDC; display:none" type="number" name="leavelast1yearremain" id="leavelast1yearremain" value="<?php echo $leavelast1yearremain; ?>" step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;<?php echo $bg1; ?>" type="number" name="leavelast1yearremainnow" id="leavelast1yearremainnow" value="<?php echo $leavelast1yearremainnow; ?>" step="any"/>
						<?php } ?>
						&nbsp;&nbsp;&nbsp;in-exp: <span style="font-weight:bold;"> <?php echo $leavedt1." - ".$leaveexpr1; ?> </span>
					</td>
				</tr>
				<tr >
					<td height="27">&nbsp;&nbsp;<strong>leftover <?php echo date("Y"); ?></strong></td>
					<td>
						<?php if ($empstsid=="Contract" && $mk<10)  { ?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#FFFFFF; display:none" type="number" name="leavethisyearremain" id="leavethisyearremain" value="<?php echo $leavethisyearremain; ?>" readonly  step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" type="number" name="leavethisyearremainnow" id="leavethisyearremainnow" value="<?php echo $leavethisyearremainnow; ?>" readonly step="any"/>
						<?php } else {?>
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;background-color:#FFFFFF; display:none" type="number" name="leavethisyearremain" id="leavethisyearremain" value="<?php echo $leavethisyearremain; ?>" step="any"/>
							&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
							<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" type="number" name="leavethisyearremainnow" id="leavethisyearremainnow" value="<?php echo $leavethisyearremainnow; ?>" step="any"/>
						<?php } ?>
						&nbsp;&nbsp;&nbsp;in-exp: <span style="font-weight:bold;"> <?php echo $leavedt." - ".$leaveexpr; ?> </span>
					</td>
				</tr>
				<tr>
					<td colspan="2";> <hr></td>
				</tr>
				<tr >
					<td height="27">&nbsp;&nbsp;<strong>Total Leave </strong></td>
					<td><input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px; display:none" type="number" name="leavethisyear" id="leavethisyear" value="<?php echo $leavethisyear; ?>" readonly />
						&nbsp;&nbsp;Sisa:&nbsp;&nbsp;
						<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" type="number" name="leavethisyearnow" id="leavethisyearnow" value="<?php echo $leavethisyearnow; ?>" readonly />
					</td>
				</tr>
				<tr style="display:none">
					<td  height="27">&nbsp;&nbsp;<strong>be used </strong></td>
					<td>
						<input style="text-align:center;font-weight:bold;width:70px;height:30px;font-size:15px;" type="number" name="leavethisyearbeused" id="leavethisyearbeused" value="<?php echo $leavethisyearbeused; ?>" readonly />
						<span style="color:#F00000;font-weight:bold">*</span>&nbsp;dipakai
						<input name="leaveexpr2" id="leaveexpr2" type="hidden" value="<?php echo $leaveexpr2; ?>" />
						<input name="leaveexpr1" id="leaveexpr1" type="hidden" value="<?php echo $leaveexpr1; ?>" />
						<input name="leaveexpr" id="leaveexpr" type="hidden" value="<?php echo $leaveexpr; ?>" />
						<input name="leavedt2" id="leavedt2" type="hidden" value="<?php echo $leavedt2; ?>" />
						<input name="leavedt1" id="leavedt1" type="hidden" value="<?php echo $leavedt1; ?>" />
						<input name="leavedt" id="leavedt" type="hidden" value="<?php echo $leavedt; ?>" />
						<input name="cutiold2" id="cutiold2" type="hidden" value="<?php echo $cutiold2; ?>" />
						<input name="cutiold1" id="cutiold1" type="hidden" value="<?php echo $cutiold1; ?>" />
						<input name="cutiold" id="cutiold" type="hidden" value="<?php echo $cutiold; ?>" />
					</td>
				</tr>
				
			</table>
		</div>
	</div>
	
	<div style="clear:both; height:10px;"></div>
	<div style="border:1px solid #CCC; width:1100px; overflow:hidden">
		<table width="1100" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="10" colspan="3" class="title_in_box2" style="text-align:right;"> VACATION HISTORY LIST</td>
				
			</tr>
			<tr>
				<th height="5" class="asADS" scope="row"></th>
			</tr>
			<tr>
				<td class="asADS">
					<?php	if($fnmu=='c'){ ?>
								<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" style="width:150px;">
					<?php 	} ?>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input type="button" name="Close" value="Close" onClick="window.close();" class="button_delete" style="width:150px;">
					<?php 	if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Dapat di Edit</span>
				</td>
				
				<td style="float:right;">
				
					<?php
						$n=0;
						echo " <table border='1' cellpadding='0' cellspacing='0' style='border-collapse: collapse;'><tr bgcolor='#F3F3F3'>			
						<th style='min-width: 80px; padding: 5px;'>Tahun</th>
						<th style='min-width: 80px; padding: 5px;'>Cuti</th>
						<th style='min-width: 80px; padding: 5px;'>dipakai</th>
						<th style='min-width: 80px; padding: 5px;'>sisa</th>
						<th style='min-width: 80px; padding: 5px; display:none;'>Balance</th>
						<th style='min-width: 80px; padding: 5px;'>Expired </th>
						</tr>";
						
						$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' ORDER BY yearlv DESC";		
						$sql=sql_query($str);
						while ($data=sql_fetch_array($sql,MYSQLI_ASSOC)){	
							$n++;				
														
							$yearlv=$data['yearlv'];
							$balance=$data['balance'];
							$habis=$data['locked'];
							$leavelastyear=$data['yearlv'];
							$leavelastyearremain=$data['balance'];
							$leavelastyearbeused=$data['take'];
							if($habis==0){
								$habis="No";
							}else{
								$habis="Yes";
							}
							$leavedtoldx=$yearlv ."-".$hire;
							list($c, $a, $b) = explode("-", $leavedtoldx);
							$leaveexprx = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b, $c));

							$link="$uri?menu=tbempleave.php&action=selectyear&empid=".$empid."&yearlv=".$yearlv."&balance=".$balance."&take=".$take."";	
							?>
							<tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" onClick="gotoLink('<?php echo $link;?>');">
							<?php
							echo "<td height='25' style='padding: 5px;' align=center ><a href='".$link."'>$data[yearlv]</a></td>
								<td style='padding: 5px;' align=center >$data[creditlv]</td>
								<td style='padding: 5px;' align=center >$data[take]</td>
								<td style='padding: 5px;' align=center >$data[rest]</td>
								<td style='padding: 5px; display:none;' align=center >$data[balance]</td>
								<td style='padding: 5px;' align=center >$leaveexprx</td>
							</tr>";
						}
							echo "</table>";
							?>&nbsp; <br>

				</td>
			</tr>
		</table>
	</div>
	
		
</form>
</body>
</html>
