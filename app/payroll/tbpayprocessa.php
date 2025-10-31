<?php 			
	// session_start();
	ini_set('memory_limit', '-1');
	
	ob_start();
	$_SESSION["countprocess"]=0;	
	include "function_file/function_getsys.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");
	require("function_file/function_processa.php");	
	require("function_file/function_Pembulatan.php");
	require("function_file/function_set_array.php");
	

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$arremp[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"divisionid"=>$d['divisionid'],"deptid"=>$d['deptid']);
	}
	
	$valuemenu="tbpayprocessa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Payroll Process";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$fname="status/config_payroll.dat";
	
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	// Set variable error message
	if(!isset($_SESSION['message'])){
		$_SESSION["message"]="";
	}
	
	if(!isset($_POST['empstid'])){
		$_POST['empstid']="";
	}
	
	if(!isset($_POST['category'])){
		$_POST['category']="";
	}
	
	if(!isset($_POST["rollback"])){
		$_POST["rollback"]="";
	}
	if(!isset($_POST["periode"])){
		$_POST["periode"]="";
	}
	
	if(!isset($_POST["allowupdate"])){
		$_POST["allowupdate"]="";
	}
	
	
	$message=$_SESSION["message"];
	$_SESSION["message"]="";
	// -------------------------------
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$load="onLoad='changePeriode();'";
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_GET["empid"])){
		$_GET["empid"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){		
		$empid=$_GET["empid"];	
		
		$page=1;
	}

	$pphdesc=1;
	
	if (isset($_POST['save'])){
		$hasilcutof="";
		// Pendefinisian variable dari data yang dikirim melalui form
		$empid=str_replace("*","",($_POST['empid']));
		$name=str_replace("*","",ltrim($_POST['name']));
		$divisionid = str_replace("*", "", $_POST['divisionid']);
		$deptid = str_replace("*", "", $_POST['deptid']);
		$empstid=str_replace("*","",($_POST['empstid']));
		$rollback=$_POST['rollback'];
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		$allowupdate=($_POST['allowupdate']=='on')?"c":"";
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		
		
		if ($category==''){//jika belum di setting maka jangan di proses
			echo "<script language='javascript'>alert('Please select Category');</script>";	
			echo "<script language='javascript'>document.location.href='?menu=tbpayprocessa.php&action=selected&empid=".$_POST['empid']."';</script>";	
				
			exit;			
		}
		
		GetCuttOFF($from_years,$from_month,$process,$category,$cc);
		//echo "145 tbpayprocessa  jumhari ".$jum_hari_kerja."<br>";
		// exit;
		if ($hasilcutof=='0'){//jika belum di setting maka jangan di proses
			echo "<script language='javascript'>alert('Cant Process because Cut OFF Attendance not yet Set');</script>";	
			echo "<script language='javascript'>document.location.href='?menu=tbpayprocessa.php&action=selected&empid=".$_POST['empid']."';</script>";	
				
			exit;			
		}
		
		//set cookies
		setMyCookies("empid", $empid);
		setMyCookies("divisionid", $divisionid);
		setMyCookies("deptid", $deptid);
		setMyCookies("empstid", $empstid);
		setMyCookies("category", $category);
		setMyCookies("from_month", $from_month);
		setMyCookies("from_years", $from_years);
		setMyCookies("process", $process);
		setMyCookies("allowupdate", $allowupdate);
		//====================================================================================
		
		// $to_month=substr($datepicker2, 5, 2);
		// Akhir pendefinisian	
		
		$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,$from_month,$from_years);
		$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
		$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		
		
		$fname="status/config_payroll.dat";
		
		$FINPROC="true";
		if($FINPROC == "true") $FINPROC=1; else $FINPROC=0;
		// akhir penempatan
		
		
		GetLock_Payroll($datepicker,$datepicker2,$process,$companyids,$category);//baca lock payroll
		
		
		if ($field_lock_pay == 0){	
			// penempatan variable master karyawan
			$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` ";
			if(strtolower($DBTYPE)=="sql server")
				$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` IS Null)";
			else 
				$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00')";
				
			if ($empid!="") $SQL_WHERE_STATEMENT.=" AND `empid` ='$empid'";
			if ($divisionid!="") $SQL_WHERE_STATEMENT.=" AND `divisionid`='$divisionid'";
			if ($deptid!="") $SQL_WHERE_STATEMENT.=" AND `deptid` ='$deptid'";
			if ($category!="") $SQL_WHERE_STATEMENT.=" AND `empcatid` ='$category'";
			
			$dt1_dump=$datepicker;
			$dt2_dump=$datepicker2;		
			$empid_dump=$empid;		
			$process_dump=$process;	
			
			include_once("tbpayprocessexeca.php");
		}else{
			echo "<script language='javascript'>alert('Cant Process because data has been Locked..');</script>";
			$msg="Can't Process because data has been Locked";
		}
	}elseif(isset($_POST['view'])){
		
		$hasilcutof="";
		// Pendefinisian variable dari data yang dikirim melalui form
		$empid=str_replace("*","",($_POST['empid']));
		$name=str_replace("*","",ltrim($_POST['name']));
		$divisionid = str_replace("*", "", $_POST['divisionid']);
		$deptid = str_replace("*", "", $_POST['deptid']);
		$empstid=str_replace("*","",($_POST['empstid']));
		$rollback=$_POST['rollback'];
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		
		
		if ($category==''){//jika belum di setting maka jangan di proses
			echo "<script language='javascript'>alert('Please select Category');</script>";	
			echo "<script language='javascript'>document.location.href='?menu=tbpayprocessa.php&action=selected&empid=".$_POST['empid']."';</script>";	
				
			exit;			
		}
		
		GetCuttOFF($from_years,$from_month,$process,$category,$cc);
		
		
		$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,$from_month,$from_years);
		$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
		$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		
		
		/*echo "empid ".$empid." name ".$name." div ".$divisionid." deptid ".$deptid."<br>";
		echo "sts ".$empstid." cat ".$category." date ".$datepicker." date2 ".$datepicker2. " periode ".$periode." process".$process."<br>";
		die;*/
		
		
		
		
		
		// penempatan variable master karyawan		
		if ($process=='4' && $category=='1,Staff'){
			$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` inner join tbemppersinfa on `tbempinfa`.`empid`=`tbemppersinfa`.`empid`";
		}else{
			$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` ";
		}
		if(strtolower($DBTYPE)=="sql server"){
			$SQL_WHERE_STATEMENT=" WHERE (`tbempinfa`.`resigndate` > '$datepicker' OR `tbempinfa`.`resigndate` IS Null)";
		}else{ 
			$SQL_WHERE_STATEMENT=" WHERE (`tbempinfa`.`resigndate` > '$datepicker' OR `tbempinfa`.`resigndate` ='0000-00-00')";
		}
			
		
		if ($empid!="") $SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`empid` ='$empid'";
		if ($divisionid!="") $SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`divisionid`='$divisionid'";
		if ($deptid!="") $SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`deptid` ='$deptid'";
		if ($category!=""){
			if ($process=='4' && $category=='1,Staff'){
				$SQL_WHERE_STATEMENT.=" AND (`tbempinfa`.`empcatid` ='$category' OR (`tbempinfa`.`empcatid`='3,Harian Lepas' AND `tbempinfa`.`deptid`='STPM,SATPAM' AND `tbemppersinfa`.`genderid`='2,Female'))";
			}else{
				$SQL_WHERE_STATEMENT.=" AND (`tbempinfa`.`empcatid` ='$category')";
			}
		}
		
		

		$sqlquery=$SQL_FROM_STATEMENT.$SQL_WHERE_STATEMENT;
		//echo $sqlquery;die;
		$arrempid="";
		$Rquery = sql_query($sqlquery);
		while($rr = sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			$arrempid.=",".$rr['empid'];
		}
		//echo "asdad ".$arrempid."<br>";die;
		$txtContent=$arrempid.">_<".$datepicker.">+<".$datepicker2;
	
	
		if(!file_exists("empid_report_payroll_".$keico_username.".txt")){
			$fh = fopen("empid_report_payroll_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_report_payroll_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script>window.open('$uri?menu=rptadailytsarpt_pdf_payroll.php&datepicker=$datepicker&datepicker2=$datepicker2','_blank');</script>";

	}elseif(isset($_POST['viewerror'])){	
		if (file_exists('errorsendpayroll.txt')) {
			unlink('errorsendpayroll.txt');
		}
		$adadataerror=0;

		$hasilcutof="";
		// Pendefinisian variable dari data yang dikirim melalui form
		$empid=str_replace("*","",($_POST['empid']));
		$name=str_replace("*","",ltrim($_POST['name']));
		$divisionid = str_replace("*", "", $_POST['divisionid']);
		$deptid = str_replace("*", "", $_POST['deptid']);
		$empstid=str_replace("*","",($_POST['empstid']));
		$rollback=$_POST['rollback'];
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		
		
		if ($category==''){//jika belum di setting maka jangan di proses
			echo "<script language='javascript'>alert('Please select Category');</script>";	
			echo "<script language='javascript'>document.location.href='?menu=tbpayprocessa.php&action=selected&empid=".$_POST['empid']."';</script>";	
				
			exit;			
		}
		
		GetCuttOFF($from_years,$from_month,$process,$category,$cc);
		
		
		$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,$from_month,$from_years);
		$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
		$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		
		
		/*echo "empid ".$empid." name ".$name." div ".$divisionid." deptid ".$deptid."<br>";
		echo "sts ".$empstid." cat ".$category." date ".$datepicker." date2 ".$datepicker2. " periode ".$periode." process".$process."<br>";
		die;*/
		
		
		
		
		
		// penempatan variable master karyawan
		$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` ";
		if(strtolower($DBTYPE)=="sql server")
			$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` IS Null)";
		else 
			$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00')";
			
		if ($empid!="") $SQL_WHERE_STATEMENT.=" AND `empid` ='$empid'";
		if ($divisionid!="") $SQL_WHERE_STATEMENT.=" AND `divisionid`='$divisionid'";
		if ($deptid!="") $SQL_WHERE_STATEMENT.=" AND `deptid` ='$deptid'";
		if ($category!="") $SQL_WHERE_STATEMENT.=" AND `empcatid` ='$category'";
			
		$sqlquery=$SQL_FROM_STATEMENT.$SQL_WHERE_STATEMENT;
		$arrempid="";
		$Rquery = sql_query($sqlquery);
		while($rr = sql_fetch_array($Rquery, MYSQLI_ASSOC)){
			$arrempid.="'".$rr['empid']."',";			
		}
		$empid1=substr($arrempid,1,strlen($arrempid));	
		$empid1=substr_replace($arrempid,'',strlen($arrempid)-1);	

		
		$str="select  empid,datem from rpt_dailytsa_fix_payroll where empid in (".$empid1.") and datem between '".$datepicker."' and '".$datepicker2."' order by empid asc,datem asc";
		//echo $str."<br>";
		$cek = sql_query($str);
		while($r = sql_fetch_array($cek, MYSQLI_ASSOC)){
			$empidisi[$r['empid']][$r['datem']][]='1';	
		}

		//echo $empid1;die;		
		$arr_empid=explode(",",$empid1);
		// Loop between timestamps, 1 day at a time 
		$startTime = strtotime($datepicker); 
		$endTime = strtotime($datepicker2); 
		$fnd=0;
		do {		
			$dd=date('Y-m-d',$startTime);
			for ($ij=0;$ij<count($arr_empid);$ij++){			
				$UID=substr($arr_empid[$ij],1,strlen($arr_empid[$ij]));
				$UID=substr_replace($UID,'',strlen($UID)-1);	

				if(!isset($empidisi[$UID][$dd])){
					$empidisi[$UID][$dd]="";
				}
				$fnd = $empidisi[$UID][$dd]; 
				if ($fnd==0){					
					$adadataerror='1';					

					$content = "Empid ".$UID." DATE ".date('Y-m-d',$startTime)." NOT FOUND IN REPORT ATTENDANCE";								
					$fh = fopen("errorsendpayroll.txt", 'a');
					fwrite($fh,"\n". $content);
					fclose($fh);			
				}
			}
			$startTime = strtotime('+1 day',$startTime); 
		} while ($startTime <= $endTime); //tanggal
		
		if($adadataerror=='1'){
			echo "<script>window.open('errorsendpayroll.txt','_blank');</script>";			
		}else{
			echo "<script language='javascript'>alert('Not Found Error, Please process Payroll..');</script>";
		}
		
	} else {	
		if(!$_GET["action"]):			
			if(!isset($_GET["empid"])){
				$_GET["empid"]="";
			}
			if(!isset($_GET["divisionid"])){
				$_GET["divisionid"]="";
			}
			if(!isset($_GET["deptid"])){
				$_GET["deptid"]="";
			}
			if(!isset($_GET["empstid"])){
				$_GET["empstid"]="";
			}
			if(!isset($_GET["category"])){
				$_GET["category"]="";
			}
			if(!isset($_GET["from_month"])){
				$_GET["from_month"]="";
			}
			if(!isset($_GET["from_years"])){
				$_GET["from_years"]="";
			}
			if(!isset($_GET["process"])){
				$_GET["process"]="";
			}
			if(!isset($_GET["allowupdate"])){
				$_GET["allowupdate"]="";
			}
			if(!isset($_GET["rollback"])){
				$_GET["rollback"]="";
			}
			$empid=$_GET["empid"];
			$divisionid=$_GET["divisionid"];
			$deptid=$_GET["deptid"];
			$empstid=$_GET["empstid"];
			$category=$_GET["category"];
			$from_month=$_GET["from_month"];
			$from_years=$_GET["from_years"];
			$process=$_GET["process"];
			$category=$_GET["category"];
			$allowupdate=$_GET["allowupdate"];
			$rollback=$_GET["rollback"];
			
			clearCookies();
		elseif(!$_GET['empid']):
			
			$empid=str_replace("*","",($_POST['empid']));
			$name=str_replace("*","",ltrim($_POST['name']));
			//$divisionid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
			//$deptid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
			
			$divisionid =  $_POST['divisionid'];	
			$deptid = $_POST['deptid'];
			
			$empstid=str_replace("*","",($_POST['empstid']));
			$category=str_replace("*","",($_POST['category']));
			$from_month=$_POST['from_month'];
			$from_years=$_POST['from_years'];
			$month_dump=$from_month;
			$years_dump=$from_years;
			$process=$_POST['process'];
			$rollback=$_POST["rollback"];
			$category=$_POST['category'];
			$periode=$_POST['periode'];
			$allowupdate=($_POST['allowupdate']=='on')?"c":"";
			
			$cutoff='';
			if (isset($_POST['cutoff'])){
				$cutoff=$_POST['cutoff'];
			}
			
			
		endif;
	}
	
	if(!isset($_POST["clear"])){
		$_POST["clear"]="";
	}	
	
	if($_POST["clear"]){
		$empid="*";
		$name="*";
		$divisionid = "";	
		$deptid ="";
		$empstid="";
		$category="1,Monthly";
		$from_month=date("m");
		$from_years=date("Y");
		$process=1;
		$rollback=1;
		
		clearCookies();
	}
	
	if(!empty($empid)){	
		$query="select RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), 
				' ', `tbempinfa`.`lastname`)) as `fullname`, `companyid`, `divisionid`, `deptid`, `empcatid` from 
				`tbempinfa` where `empid`='$empid'";
		
	
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['fullname'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$category=$r['empcatid'];
		
		sql_free_result($mysql);
		if(sql_error($mysql)) echo sql_error($mysql)."<br />";	
	}
	
	function clearCookies(){			
		clearMyCookies("empid");
		clearMyCookies("divisionid");
		clearMyCookies("deptid");
		clearMyCookies("empstid");
		clearMyCookies("category");
		clearMyCookies("from_month");
		clearMyCookies("from_years");
		clearMyCookies("process");
		clearMyCookies("category");
		clearMyCookies("allowupdate");
	}
	
	if(trim($empid) == ""){ $name="*"; $empid="*"; }
	
  	// Pendefinisian tgl	
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	if (empty($category)) $category="1,Monthly";
?>
<html>
<head>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<title>Payroll -> Process Payroll</title>
<?php echo $grabber; ?>
<script language="javascript">
	var outdata="";
	
	function cekstdwork()
	{
		alert("Standard Working not set");
		return false;
	}
	
	function tanya(){
		// var a=document.getElementById("category").value.replace(" ", "");
		// if(a != ""){
			if(confirm("Are you sure want to process records ?!")){				
				<?php 
					
						echo "$('#save').trigger('click');";
					
				?>
			}else{
				return false;
			}
		/*}else{
			alert("Require is empty..");
			return false;
		}*/
	}
	
	function showWait(){
		if($("#container").css("display") == "block") $("#container").fadeOut("slow");
		
		$("#wait").fadeIn("slow");
	}
	
	function showBPJS(){	
		$("#container").fadeOut("slow");
		$("#bpjs_status").fadeIn("slow");
	}
	
	function hideBPJS(){
		$("#bpjs_status").fadeOut("slow");
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";
		document.getElementById("srcEMP").style.display="block";
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}   

	//            tabel lookup employee
	$(function () {	
		$('#lookup').DataTable({			
			"order": [[ 1, "asc" ], [2, "asc" ]]
			}
		);
	});

	

	//lookup
	$(document).on('click', '.pilih', function (e) {
		document.getElementById("empid").value = $(this).attr('data-empid');	
		document.getElementById("name").value=$(this).attr('nama');
		document.getElementById("divisionid").value=$(this).attr('divid');
		document.getElementById("deptid").value=$(this).attr('dept');

		//document.getElementById("titleid").value=$(this).attr('postid');
		document.getElementById("category").value=$(this).attr('empcatid');
		$('#myModal').modal('hide');
	});
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Payroll Calculation</p>

<?php
	if(!isset($msg)){
		$msg="";
	}
	if($msg){
?>

<div class="message-error">
	<?php echo $msg; ?>
</div>

<script>
	setTimeout("$('.message-error').fadeOut(2500)", 3500);
</script>

<?php
	}
?>

<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayprocessa.php&action=change" method="post">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$empid=getMyCookies("keico_empid");
				}
			?>
			<input name="empid" id="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
			<?php
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
			?>
					<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>-->
					<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
			<?php
				}
			?>
			</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Name</strong></td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$firstname=$arremp[$empid]["firstname"];
				$midname=$arremp[$empid]["midname"];
				$lastname=$arremp[$empid]["lastname"];
				
				$name=$firstname ." ".$midname ." ".$lastname;
			}
		?>
        <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="name" id="name" value="<?php echo $name; ?>" readonly size="37" style="background:#FFF"/></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						$comp= explode(",",$companyid);
						$i=0;
						
						/*if (!empty($companyid)){
							$sqlquery="SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyid`='$comp[$i]'";
						}else{*/
							$sqlquery="SELECT `companyid`, `companyname` FROM `tbtcompanya`";
						// }
					
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							// $find=array_search($compName,$ArrComp);
							// if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
							// }
						}
					?>
					</select>
			<?php
				}
			?>
		</td>
      </tr>
	  <tr>
        <td height="27"><strong>Division</strong></td>
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="divisionid" id="divisionid"><!-- onChange="frmPayroll.submit();">-->
		
        <option value="" >*</option>
        <?php 
			$sqlquery="SELECT `branchfrid`, `divisionname`, `divisionid` FROM `tbtdivisiona` ORDER BY `divisionid` ASC";			
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ono=array_search($divName,$ArrDiv);
				if($ono){
					$ya=($divs == $divisionid)?"selected":"";
					echo "<option value='$divs' $ya> $divs</option>";
				}
			} 
		?>
        </select><?php } else {?>
        	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' id="divisionid" name="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly size="34">
        <?php } ?>
        </td>
      </tr>
	  <tr>
<td height="27" scope="row"><strong>Department</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly size="34" />
			<?php
				}else{
			?>
					<select name="deptid" id="deptid"><!-- onChange="frmEMP.submit();">-->
					<option value="">*</option>
					<?php 
						//$sqlquery="SELECT `companyid`, `deptid`, `deptname` FROM `tbtdepta` where  `branchfrid`='$divisionid'";
						$sqlquery = "SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$deptidName=$data['deptname'];
							$deptids=$data['deptid'].','.$data['deptname'];
							// $ono=array_search($deptidName,$ArrDept);
							// if($ono){
								$ya=(strtolower($deptids) == strtolower($deptid))?"selected":"";
								echo "<option value='$deptids' $ya> ".$data['deptname']."</option>";
							// }
						} 
					?>
					</select>
				<?php
				}
				?>
		</td>
		</tr>
      <tr>
			<td width="123" height="27" scope="row"><strong>Category</strong></td>
			<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();"><!--onChange="changePeriode();">-->
			  <option value="">==Select One==</option>
			  <?php
				//$arrcat=array(1 => "1,Monthly");//, "2,Daily");				
				$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
				for ($i=1; $i <= count($arrcat); $i++){
					$categoryid=$arrcat[$i];
					$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
					echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
				}
			?>
			  </select>
			  <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
			  </td>
		</tr>
		<tr>
        <td height="27" scope="row"><strong>Process</strong></td>
        <td><select class="textbox" name="process" onChange="frmPayroll.submit();">
		<option value="">==Select One==</option>
          <?php
	  	$processes=array(1 => "Salary Slip","THR","Bonus","Overtime");
		for ($i=1;$i<=4;$i++){
			$ya=($process==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
		}
	  ?>
        </select class="textbox">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <!--<input name="allowupdate" type="checkbox" checked>
          &nbsp;&nbsp;&nbsp;Allow Update Record &nbsp; &nbsp; &nbsp;
          <input name="rollback" type="checkbox" value="1" <?php if ($rollback == 1 || $_POST["rollback"] == "on") echo "checked"; ?>>
          &nbsp;&nbsp;&nbsp;Rollback Process Absence </td>-->
      </tr>
	  
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td><select class="textbox" name="from_month" onChange="frmPayroll.submit();">
          <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
	  ?>
        </select class="textbox">
          <select class="textbox" name="from_years" onChange="frmPayroll.submit();">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
          </select class="textbox"></td>
      </tr>
      
	  <tr>
        <td height="27" scope="row"><strong>Cut OFF</strong></td>
        <td><select class="textbox" name="cutoff" onChange="frmPayroll.submit();">
          <?php
		  
			$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years' order by datetl";
			echo $qq;
			$RCek=sql_query($qq);
			while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
				$idx=$datac['idx_data'];
				$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']))." (".$datac['divisionid'].")";
				$ya=($cutoff==$idx)?"selected":"";
				echo "<option value=\"$idx\" $ya> ".$cc."</option>";
			}
	  ?>
        </select class="textbox">         
	  </tr>
	  
	  
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box2"></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td class="asADS">
      <input type="button" name="save" id="process" class="button_add" value="Process" onClick="return tanya();" />    
	  <input type="submit" name="view" id="view" class="button_other" value="View Data Attendance" onClick="return cekDate('datepicker', 'datepicker2');" />
	  <input type="submit" name="viewerror" id="viewerror" class="button_delete" value="View Data Error" onClick="return cekDate('datepicker', 'datepicker2');" />
      <input type="submit" name="clear" id="clear" class="button_delete" value="Clear" />
	  <strong>
		<?php
			if(!isset($finish)){
				$finish="";
			}
		?>
		<?php echo $finish;?>
	  </strong>
	  <span id="msgprocess"><?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?></span>
      <br /><br />
      <span style="color:#F00; font-weight:bold;">* = Require</span>
	  <br /><br />
	  <span style="color:#000; font-weight:bold;">*Sebelum lakukan process payroll, perlu diperhatikan:</span>
	  <br />
	  
	  <span style="color:#000; font-weight:bold;">1. Pastikan di menu Employee-->Employee Salary untuk semua orang datanya terisi</span>
	  <br />

	  <span style="color:#000; font-weight:bold;">2. Pastikan data attendance berdasarkan cuttoff sudah ada dengan click button View Data Attendance, jika belum ada minta datanya ke Bagian HRD</span>
	  <br />


	  <span style="color:#000; font-weight:bold;">3. Setting Cutoff penggajian di Payroll-->Setting-->SetCutofPayroll</span>
	  <br />
	  
	  
	  <span style="color:#000; font-weight:bold;">4. Pastikan yang Other Allowance untuk orang2 yang diisi manual sudah terisi datanya di menu, Benefit-->Compens and Benefit-->Other Transaction</span>
	  <br />
	  
	  <span style="color:#000; font-weight:bold;">5. Lakukan Process Pinjaman di Benefit-->Compens and Benefit-->Loan Transaction</span>
	  <br />
	  
	  <span style="color:#000; font-weight:bold;">6. Masukkan Data Income/Deduction yang berpengaruh terhadap GROSS(Pajak) tapi tidak sebagai income atau deduction di Benefit-->Compens and Benefit-->Other Inc/Ded GROSS</span>
	  <br />

	  <span style="color:#000; font-weight:bold;">7. Kemudian Lakukan Process Payroll</span>
	  <br />
	  
	  <span style="color:#000; font-weight:bold;">8. Lihat report2 payroll yang dihasilkan</span>
	  <br />
	  
	  <span style="color:#000; font-weight:bold;">9. Jika data sudah benar, maka pastikan di kunci hasilnya di menu Payroll-->Payroll and Tax-->Payroll Lock</span>
	  <br />
      </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  
  <?php
	if(!isset($_SESSION["timeprocess"])){
		$_SESSION["timeprocess"]="";
	}
  	if($_SESSION["timeprocess"] != ""){
		//echo $_SESSION["timeprocess"];
		$_SESSION["timeprocess"]=0;
	}
  ?>

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    		<div class="modal-dialog" style="width:800px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Look UP Employee</h4>
					</div>

					<div class="modal-body">
						<table id="lookup" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>" divid="<?php echo $key['divisionid']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>

										<td><?php 
											$post=explode(",",$key['positionid']);
											echo $post[1]; ?>
										</td>
										
										<td><?php 
											$empc=explode(",",$key['empcatid']);
											echo $empc[1]; ?>
										</td>			
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>  
					</div>


					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				  </div>
			</div>
		</div>
		<!--- end modal -->
  </div>


  
</div>
<?php printListEmp("frmPayroll");?>
<!--<div id="bpjs_status" style="width: 250px; background: #fff; height: 60px; border: 2px solid #CCC; padding: 20px 20px; text-align:center; position: absolute; top: 20%; left: 37%; display: none;">
	<strong>Do you want to enable the calculation BPJS</strong>
    <input type="hidden" name="bpjs_active" id="bpjs_active" value="<?php echo $bpjs_active; ?>" />
    <br /><br />
    <input type="button" name="btn1" value="Yes" style="width: 85px; height: 30px;" onClick="document.getElementById('bpjs_active').value='1';   hideBPJS(); $('#save').trigger('click');" />
    <input type="button" name="btn2" value="No" style="width: 85px; height: 30px;" onClick="document.getElementById('bpjs_active').value='0'; hideBPJS();  $('#save').trigger('click');" />
</div>-->
<input type="submit" name="save" id="save" value="   save   " onClick="showWait();" style="display: none;" />

</form>
<div id="wait" style="position: absolute; display: none; top: 20%; left:42%; color:#F00; text-align:center; line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
