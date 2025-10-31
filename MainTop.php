
<?php 
	session_start();
	set_time_limit(0);
	
	include 'common/function/function.php';	
	
	include 'function_file/function_pass.php';		
	include "function_file/function_crypt.php";		
	include 'function_file/function_cookies.php';		
	if(strtolower(getMyCookies('keico_username')) == "admin"){
		include "function_file/function_sec.php";	
	}	
	
	require "function_file/function_CekAccess.php";
		
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	
	$modulename=array(1 => "organization", "employee", "attendance", "payroll", "benefit", "reimburse", 
					  	   "training", "recruitment", "appraisal","equipment", "notification", "admin", 
						   "maintenance","settings","OTHERS");
    $modulelnk=array(1 => "mainLeftOrg.php", "mainLeftEmp.php", "mainLeftTas.php", "mainLeftPays.php", "mainLeftBenefit.php", 
						   "mainLeftReimburse.php", "mainLeftTraining.php", "mainLeftRecruit.php", "mainLeftAppraisal.php", 			
						   "mainLeftEquip.php", "mainLeftNotifi.php", "mainLeftAdmin.php", "mainLeftMainten.php", 
						   "mainLeftSettings.php","");	
						   
	//baca company yang dipilih
	if(isset($_GET['action'])){
		if ($_GET["action"] == "change"){
			clearMyCookies("companyselect_".getMyCookies('keico_username'));
			setMyCookies("companyselect_".getMyCookies('keico_username'), $_GET['id']);	
			
			$pageactive=getMyCookies("pageactive_".getMyCookies('keico_username'));
			echo "<script language='javascript'>parent.top.location ='Main.php'; </script>";	
			//echo "<script language='javascript'>main.frame.location.href ='$pageactive'; 
		}
	}
		
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys	
	
	
	if ($companyids!=''){
		list($idcompany, $namecompany)=explode(",", $companyids);
		
		$query="SELECT `imagedir`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop2`, `imgLeft2` FROM 
				`tbtcompanya` WHERE `companyid` = '{$idcompany}'"; 
				
		$result=sql_query($query);
		$r=sql_fetch_array($result, MYSQLI_ASSOC);
		
		$compimg=$r["imagedir"];	
		$imgWidth=$r["imgWidth"];
		$imgHeight=$r["imgHeight"];
		$imgBorder=$r["imgBorder"];
		$imgLeft2=$r["imgLeft2"];
		$imgTop2=$r["imgTop2"];
		
		if(str_replace("px", "", $imgHeight) > 100) $imgHeight="100px";	
		
		if(trim($imgWidth) == "") $imgWidth="100px";
		if(trim($imgHeight) == "") $imgHeight="100px";
		if(trim($imgLeft2) == "") $imgLeft2="60px";
		if(trim($imgTop2) == "") $imgTop2="35px";
		
		if(str_replace("px", "", $imgWidth) == 100) $imgLeft="65px"; 
		if(str_replace("px", "", $imgWidth) == 150) $imgLeft="40px"; 
		
		$imgHeight=str_replace("px", "", $imgHeight) - 10 . "px";	
		$imgWidth=str_replace("px", "", $imgWidth) - 10 . "px";	
		
		// $imgWidth="196px";
		$imgHeight="64px";
		// echo "68 =>".$imgHeight."<br/>";
		// echo "69 =>".$imgWidth."<br/>";
	}	
	
	$arrmenu=array();
	$arrmenudel=array();
	$arrmenuupd=array();
	$arrmenuread=array();
	$arrmenuwrt=array();
	$arrmenuapp=array();
	$arrmenupub=array();
	
	$sql="SELECT `viewsalary`, `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$username'";
	//echo $sql;exit;
	$result=sql_query($sql);
	$r=sql_fetch_array($result,MYSQLI_ASSOC);
	$vwsly=$r['viewsalary'];
	
	if($r['grpmenuaccessa']!=""){
		$n=0;
		$thisuser=$r['grpmenuaccessa'];
		$query="select `delete`, `update`, `read`, `write`, `approval`, `publish`, `valuemenu` from `tbsecmenuaccessa` 
				where `grpmenuaccessa`='$thisuser' and `statusmenu`='3sub' order by `grpmenuaccessa` ASC,`statusmenu` ASC,`valuemenu` ASC";
		//echo "106 =>".$query."<br/>";exit;
		$mysql=sql_query($query);
		// echo "masuk <br/>";
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$n++;
			
			$URI=$r['valuemenu'];	
					
			$find=stristr($URI , "?");
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}else{
				$menu=$URI;
			}
			
			//echo "menu ".$r['valuemenu']."<br>";
			$arrmenu[$n]=strtolower($menu);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
			$arrmenuapp[$n]=strtolower($r['approval']);
			$arrmenupub[$n]=strtolower($r['publish']);
			
		}
		//echo "menu2 ".$n."<br>";
		//print_r ($arrmenu);exit;
		// sql_free_result($mysql);
		
		$n=0;		
		$query="select `read`, `imagesmenu`, `valuemenu`, `modulename` from `tbsecmenuaccessa` where 
				`grpmenuaccessa`='$thisuser' and `statusmenu`='1module' order by `modulename` ASC";
				
		$mysql=sql_query($query);	
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$fnd=@array_search(strtolower($r['modulename']), $modulename);
			
			if($fnd > 0){
				$allowmenu[$fnd]=strtolower($r['read']);
				$imgmenu[$fnd]=$r['imagesmenu'];
				$lnkmenu[$fnd]=$r['valuemenu'];
			}
		}
		sql_free_result($mysql);	
	
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
		$_SESSION['arrmenupub_'.$username]=$arrmenupub;
	}
	
	//echo $thisuser;
	if (getMyCookies('keico_username')=="everyone" || getMyCookies('keico_username')=="guest"){
		//tambhan toto 2 maret 22
		//cek di tbsecapprovala jika ada empid ini maka recrutment boleh dikases
		//echo "cek ".getMyCookies('keico_empid')."<br>";
		$adarkt=0;
		$cekrkt="SELECT count(*) as total FROM tbsecapprovala WHERE TYPE='Recruitment->Employee Request' AND attendee LIKE '%".getMyCookies('keico_empid')."%'";
		$mysql=sql_query($cekrkt);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$adarkt=$r['total'];
		
		$n=0;
		$query="select `delete`, `update`, `read`, `write`, `approval`, `publish`, `valuemenu` from `tbsecmenuaccessa` 
				where `grpmenuaccessa`='".getMyCookies('keico_username')."' and `statusmenu`='3sub' order by `valuemenu` 
				ASC";
		
		// echo $query."<br/>";
				
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			//if ($adarkt>0){
				$n++;
				
				$URI=$r['valuemenu'];						
				$find=stristr($URI , "?");
				if(!empty($find)){
					$params=substr($find, 1, strlen($URI) - 1);
					$param=explode("&", str_replace("&amp;", "&", $params));
					
					for($i=0; $i < count($param); $i++){
						$values=explode("=", $param[$i], 2);	
						$arrParam[strtolower($values[0])]=strtolower($values[1]);
					}
					
					$menu=$arrParam["menu"];
				}else{
					$menu=$URI;
				}
				
				$arrmenu[$n]=strtolower($menu);
				$arrmenudel[$n]=strtolower($r['delete']);
				$arrmenuupd[$n]=strtolower($r['update']);
				$arrmenuread[$n]=strtolower($r['read']);
				$arrmenuwrt[$n]=strtolower($r['write']);
				$arrmenuapp[$n]=strtolower($r['approval']);
				$arrmenupub[$n]=strtolower($r['publish']);
			//}
		}
		sql_free_result($mysql);
		
		$query="select `modulename`, `read`, `imagesmenu`, `valuemenu` from `tbsecmenuaccessa` where 
				`grpmenuaccessa`='".getMyCookies('keico_username')."' and `statusmenu`='1module' order 
				by `modulename` ASC";		
		//echo $query."<br>";		
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$fnd=intval(@array_search(strtolower($r['modulename']), $modulename));
//echo "cek ".$r['modulename']." nn ".$adarkt."<br>";
			if ($r['modulename']=='RECRUITMENT'){		
				//echo "hasil ".$adarkt."<br>";	
				if($adarkt>0){	
					if($fnd > 0){
						$allowmenu[$fnd]=strtolower($r['read']);
						$imgmenu[$fnd]=$r['imagesmenu'];
						$lnkmenu[$fnd]=$r['valuemenu'];
					}
				}
			}else{
				if($fnd > 0){
					$allowmenu[$fnd]=strtolower($r['read']);
					$imgmenu[$fnd]=$r['imagesmenu'];
					$lnkmenu[$fnd]=$r['valuemenu'];
				}
			}
			
		}
		sql_free_result($mysql);
		
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
		$_SESSION['arrmenupub_'.$username]=$arrmenupub;
	}	
	$arrdate=array();
	$arrholiday=array();
	$n=0;
	$query="select `holidaydate`, `calculation`, `descr` from `tbtholidaya`";
	$mysql=sql_query($query);
	while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		if($row['holidaydate']!="0000-00-00" && $row['holidaydate'] != null){
			for($i=0;$i<intval($row['calculation']);$i++){				
				$n++;
				$y=substr($row['holidaydate'], 0, 4);
				$m=substr($row['holidaydate'], 5, 2);
				$d=substr($row['holidaydate'], 8, 2);
				$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
				$arrdate[$n]=$dtnew;
				$arrholiday[$n]=$row['descr'];
			}
		}
	}
	sql_free_result($mysql);	
	
	$_SESSION['arrdate_'.$username]=$arrdate;
	$_SESSION['arrholiday_'.$username]=$arrholiday;
	
	
	$arrcurrent=array();
	$n=0;	
	$query="select `shiftday`, `shiftworkname`, `shiftgroup` from `tbtshifta` where `tbtshifta`.`shiftworktype` 
			= 'off' order by `shiftday` asc";
	$mysql=sql_query($query);
	while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$n++;
		$arrcurrent[$n]=strtolower($row['shiftday']).strtolower($row['shiftworkname']).strtolower($row['shiftgroup']);
	}
	sql_free_result($mysql);
		
	$_SESSION['currentholiday_'.$username]=$arrcurrent;	
	$_SESSION['viewsalary_'.$username]=$vwsly;	
	
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<meta http-equiv="refresh" content="120">-->
<title>HRIS SYSTEM -&gt; HEADER</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="common/style/superfish.css" media="screen" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="common/style/colorbox.css" /> 
<link rel="stylesheet" href="common/style/bootstrap.css"/>

<script src="common/script/jquery-1.9.1.min.js" type="text/javascript"></script>
<script src="common/script/jquery-migrate-1.1.1.min.js" type="text/javascript"></script>
<script language="javascript" src="common/script/time_refresh_text.js"></script>
<script language="javascript" src="common/script/superclick.js"></script>
<script src="common/script/bootstrap-tooltip.js"></script>
<script src="common/script/bootstrap-popover.js"></script>
<script src="common/script/application.js"></script>
<script src="common/script/jquery.colorbox-min.js"></script>
<script type="text/javascript">
//mendeklarasikan variabel
var pijaronline;
var rfunc;
var module;
cek=1;
ss=0;  
ns=0;
function setCookie(c_name,value){
	var exdate = new Date();
	exdate.setDate(exdate.getDate() + 3600);
    var c_value = escape(value);
    document.cookie = c_name + "=" + c_value;
	}

//window.setTimeout("delayTitle()",2500)	
function waktu() {
   pijaronline = setTimeout( "waktu()", 1000);
   waktuku = new Date();
   
   var dayarray = new Array("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"); 
   var montharray = new Array("January","February","March","April","May","Juni","July","August","September","October","November","December"); 
   // Mengambil Nilai Waktu
   hari=waktuku.getDay();
   tgl=waktuku.getDate();
   bln=waktuku.getMonth();
   thn=waktuku.getFullYear() 
   
   jam   = waktuku.getHours();
   menit = waktuku.getMinutes();
   detik = waktuku.getSeconds();
   
   // Mengatur format waktu
   if (jam < 10)   jam   = "0" + jam;
   if (menit < 10) menit = "0" + menit;
   if (detik < 10) detik = "0" + detik;
   
   // Mengatur variabel isi/content
  $("#container .footer .curtime").html("<b>" + " <?php echo "Welcome : " . ucwords(getMyCookies('keico_name'))."&nbsp;&nbsp;&nbsp;&nbsp;| "; ?>" + dayarray[hari]+ " | "+montharray[bln] + " " + tgl + ", " + thn + " | " + jam + ":" + menit + ":" + detik + "</b>"); 
   }
   
   function fi(){
  	$("div").filter("#welcome").fadeIn("slow");
	}
	  
	function fo(){
		$("div").filter("#welcome").fadeOut("slow");
	}
   
   function delayTitle(){
	   	ss=ss+1;
		if (ss==2 && cek==0){
			cek=1;
			rfunc=fi();
			ss=0;		
			ns=ns+1;
			if (ns==1){
				document.getElementById("welcome").innerHTML="WELCOME";
			}else if(ns==2){			
				document.getElementById("welcome").innerHTML="<?php echo strtoupper(getMyCookies('keico_name'));?>";
			}else if(ns==3){			
				document.getElementById("welcome").innerHTML="Welcome : <?php echo ucwords(getMyCookies('keico_name'));?>";
				ns=0;
			}
		}else if (ss==5 && cek==1){
			cek=0;
			rfunc=fo();
			ss=0;
		}
	
		setTimeout("delayTitle()", 500);
   }  
  
   var stile = "top=150, left=250, width=400, height=800";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
	
	$(document).ready(function(){	
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
	});
	
	window.setTimeout('delayrefsystem()', 3000);
</script>
<style type="text/css" media="screen">	
	#wrap{
		min-width: 1350px;
		height: 114px;
		overflow: hidden;
		background-color: #116B8D;
		color: #FFF;
	}
	
	#container{
		width: 1340px;
		height: 105px;	
		margin-left: 10px;
	}
	
	#container:after{
		clear: both;	
	}
	
	#container .logo{
		float: left;
		width: 220px;
		height: 97px;
		line-height: 90px;
		text-align: center;
		background-color: #FFF; 	
		position: relative;
		-moz-border-radius: 0 0 0 15px;
		-webkit-border-radius: 0 0 0 15px;
		-khtml-border-radius: 0 0 0 15px;
		border-radius: 0 0 0 15px;
		behavior: url('js/PIE.js');
	}
	
	#container .logo img{
		border: 1px solid #E9E9E9;
	}
	
	#container .content{
		float: left;
		width: 1040px;
		height: 100px;	
	}
	
	#container .header .menu{
		width: 1040px;
		height: 60px;
		background-color: #FFF;		
		position: relative;
		-moz-border-radius: 0 0 15px 0;
		-webkit-border-radius: 0 0 15px 0;
		-khtml-border-radius: 0 0 15px 0;
		border-radius: 0 0 15px 0;
		behavior: url('js/PIE.js');
	}
	
	#container .header .menu:after{
		clear: both;
	}
	
	#container .header .menu .nav{
		width: 900px;
		padding-top: 2px;
		height: 38px;
		float: left;
	}
	
	#container .header .menu .nav ul{
		margin: 0;
		width: 900px;
		list-style: none;
	}
	
	#container .header .menu .nav li{
		line-height: 50px;
		height: 57px;
		width: 80px;
		text-align: center;
		float: left;
	}
	
	#container .header .menu .nav li:hover{
		background-color: #D0D0D0;
		border-radius:10px;
	}
	
	#container .header .menu .nav-logo{
		padding-top: 3px;
		height: 57px;
		float: right;
	}
	
	#container .header .menu .nav-logo img{
		width: 130px;
		height: 40px;
		float: right;
	}
	
	#container .footer{
		float: left;
		height: 40px;
	}
	
	#container .footer:after{
		clear: both;
	}
	
	#container .footer .notif{
		float: left;
		width: 270px;
		height: 37px;
		background-color: #FFF;	
		color: #000;
		text-align: center;
		position: relative;
		-moz-border-radius: 0 0 15px 0;
		-webkit-border-radius: 0 0 15px 0;
		-khtml-border-radius: 0 0 15px 0;
		border-radius: 0 0 15px 0;
		behavior: url('js/PIE.js');
	}
	
	#container .footer .notif #refsystem{
		margin: auto auto;
		margin-top: 5px;
		width: 95%;
	}
	
	#container .footer .notif #refsystem marquee{
		width: 97%;
		padding-top: 3px;
	}
	
	#container .footer .space{
		float: left;
		width: 15px;
		height: 15px;
		background-color: #FFF;
	}
	
	#container .footer .space .blank{
		width: 15px;
		height: 15px;
		background-color: #116B8D;
		position: relative;
		-moz-border-radius: 15px 0 0 0;
		-webkit-border-radius: 15px 0 0 0;
		-khtml-border-radius: 15px 0 0 0;
		border-radius: 15px 0 0 0;
		behavior: url('js/PIE.js');
	}
	
	#container .footer .curtime{
		float: left;
		width: 570px;
		height: 37px;
		line-height: 40px;
		text-align: center;
		color: #FFF;
	}
	
	#container .footer .menu-right{
		float: left;
		width: 165px;
		height: 37px;
		line-height: 40px;
		padding: 0 10px 0 0;
		text-align: right;
	}
	
	#container .footer .menu-right a{
		text-decoration: none;
	}
	#request{
		height:30px;
	}
</style>
</head>

<body onload="waktu();">
<form method="post" action="MainTop.php?action=change" name="frmTop" id="frmTop" enctype="multipart/form-data">
<div id="wrap">
	<div id="container">
        <div class="logo">
        	<a style="" href="" data-toggle="popover" title=""  data-html="true" data-content="<ul> 
				<?php 
				$comp = explode(",", $companyids);
				$compan = $comp[1];
				//if($username == 'everyone'){
				if($username != 'everyone'){
					// $query="SELECT `companyid`, `companyname` FROM `tbtcompanya` ORDER BY `branchfr`, `levels` ASC"; 			
					$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` ORDER BY `companyid` DESC"; 			
				}else{
					$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyname` = '$compan' ORDER 
							BY `branchfr`, `levels` ASC"; 
				}
				
				$mysql=sql_query($query);
				
				while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
					$value=$r["companyid"].",".$r["companyname"];
					$valuename=$r["companyname"];
					$ya=($value == $companyids)?" selected": ""; 
					echo "<li><a href='mainTop.php?action=change&id={$value}' >".$valuename."</a></li>";	
				}
			?></ul>">
        	<img src="<?php echo $compimg; ?>" alt="Company Logo" style="width: <?php echo $imgWidth; ?>; height: <?php echo $imgHeight; ?>; border-radius:  <?php echo $imgBorder; ?>; border-color: #FFFFFF;" />
			<div id="hover_company" style=""></div>
        </div>
        <div class="content">
        	<div class="header">
            	<div class="menu">
                	<div class="nav">
                	<?php 
						$n=0;
						if(empty($thisuser)) $thisuser=getMyCookies("keico_username");
						echo "<ul>";
						foreach($modulename as $module):
							
							 //echo $module."<br/>";
							
							$n++;
							if(isset($allowmenu[$n])){
							
							}else{
								$allowmenu[$n]="";
							}
							if($allowmenu[$n] == "c" || $allowmenu[$n]="che"):
								$query="SELECT `valuemenu` FROM `tbsecmenuaccessa` WHERE `statusmenu`='1Module' 
										AND `modulename`='$module' AND `grpmenuaccessa`='$thisuser' AND (`read`='c' OR `read`='che')";
								// echo $query."<br/>";
								if($module=="OTHERS"){
									// echo $query."<br/>";
								}
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
								
								if(!isset($modulelnk[$n])){
									$modulelnk[$n]="";
								}
								
								if(!isset($r["valuemenu"])){
									$r["valuemenu"]="";
								}
								
								if(!isset($imgmenu[$n])){
									$imgmenu[$n]="";
								}
								// echo "617 =>".$r["valuemenu"]."<br/>";
								// echo "N =>".$n." == ".$modulelnk[$n] . " == ".$r["valuemenu"] ." == ".$imgmenu."<br/>";
								
								if(getMyCookies("keico_username")=="everyone"){
									$S="select * from `tbempinfa` WHERE `empid`='".getMyCookies("keico_empid")."'";
									$Q=sql_query($S);
									$D=sql_fetch_array($Q,1);
									// echo "258 =>".$D['passid']."<br/>";
									
									if($D['passid']==""){
										$RR="main.php";
										if( $imgmenu[$n]<>""){
											echo "<li>
											<a class=\"modulemenu\" href=\"#\" onClick=\"parent.leftFrame.location='{$modulelnk[$n]}';parent.mainFrame.location='{$r["valuemenu"]}'\"><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
											</li> ";
											/*echo "<li>
											<a class=\"modulemenu\" href=\"{$RR}\" ><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
											</li> ";*/
										}
									}else{
										if( $imgmenu[$n]<>""){
											echo "<li>
											<a class=\"modulemenu\" href=\"#\" onClick=\"parent.leftFrame.location='{$modulelnk[$n]}';parent.mainFrame.location='{$r["valuemenu"]}'\"><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
											</li> ";
											/*echo "<li>
											<a class=\"modulemenu\" href=\"{$RR}\" ><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
											</li> ";*/
										}
									}
								}else{
									if( $imgmenu[$n]<>""){
										echo "<li>
										<a class=\"modulemenu\" href=\"#\" onClick=\"parent.leftFrame.location='{$modulelnk[$n]}';parent.mainFrame.location='{$r["valuemenu"]}'\"><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
										</li> ";
										/*echo "<li>
										<a class=\"modulemenu\" href=\"{$RR}\" ><img src=\"{$imgmenu[$n]}\" width=\"80\" height=\"100\" border=\"0\"  /></a>
										</li> ";*/
									}
								}
							endif;
						endforeach;
						
						/*echo "<li> 
								<a href=\"https://whistleblower.mbss.co.id\" target=\"_blank\"><img  src=\"images/OTHER 2.PNG\" width=\"50\" height=\"50\" border=\"0\" /></li>";
						
						echo "</ul>";*/
					?>
                    </div>
                    <div class="nav-logo">
                   		<!--<img src="images/keico2.png"/>--> 
                    </div>                   
                </div>
            </div>
            <div class="footer">
                <div class="notif">
					<div id="refsystem" style="height:30px"></div>
                </div>
                <div class="space"><div class="blank"></div></div>
               
                <div class="menu-right">
                	<a href="main.php" target="_top" style="color:#fff;">Home</a>
					&nbsp; 
                    <img src="images/home.gif" style="width:18px; height:18px" title="Home" align="absmiddle" /> 
                    &nbsp; || &nbsp;
					<a href="index.php?action=logout" target="_top" style="color:#fff">
						Logout
					</a>
					&nbsp;
                    <img src="images/closed.png" style="width:18px; height:18px" title="Log Out" align="absmiddle" />
					
                </div>
				 <div class="curtime"></div>
            </div>
        </div>
    </div>
</div>
<div id="eventrefreshtimerows"></div>
</form>
</body>
</html>
<?php 
	ob_end_flush();
?>
