<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	
	error_reporting(0);
	
	getSystem();
	
	
	
	$valuemenu="tbemplisttransfera.php";
	
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Transfer";
	
	if(!isset($_GET['ntf'])){
		$_GET['ntf']="";
	}
	
	$status=$_GET['ntf'];
	
	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys 
	//============================
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php");
		exit;
	}
	
	
	
	
	//$arrtptransfer[1]="Transfer";
	$arrkategori[1]="All";
	$arrkategori[2]="Promotion";
	$arrkategori[3]="Demotion";
	//$kategori=((getMyCookies("selectfor")=="")?$arrkategori[1]:getMyCookies("selectfor"));	
	
	/*if (getMyCookies("pagetitle") != $valuemenu){			
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbemplisttransfera.php");
		exit;
	}*/
	
	if(!isset($_GET['ntf'])){
		$_GET['ntf']="";
	}
	if(!isset($_GET['ktg'])){
		$_GET['ktg']="";
	}
	
	
	
	$status=$_GET['ntf']; //buat dapet status pending,approval, atau rejected
	$kategori=$_GET['ktg']; //buat dapet status pending,approval, atau rejected
	
	if(!isset($_GET["page"])){
		$_GET["page"]="";
	}
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
		
		$kategori=getMyCookies("ktg");
		$fstatus=getMyCookies("fst");
	}	
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		$kategori=getMyCookies("ktg");
		$fstatus=getMyCookies("fst");
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php'</script>";
	}
		
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_GET["action"]=="edit"){
		
		setMyCookies("empidcookies", $_GET["empid"]);
		setMyCookies("notransfercookies", $_GET["notransfer"]);
		
		
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php&action=edit'</script>";
	}else if($_GET["action"]=="delete"){		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbemptransfera` where `notransfer`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}
	}else if($_GET["action"]=="approved"){ //kalo di approve
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				if($_POST["chk".$i] == "on"){
				//1. update kedalam tabel transfera dan di ganti appronya jadi 'c'		
					//echo $id."</br>";			
					$sql = sql_query("select * from `tbemptransfera` where `notransfer` = '$id'");
					$ada = sql_fetch_array($sql,MYSQLI_ASSOC);
					$type = $ada['type_transfer'];
					$com = $ada['new_companyid'];
					$deptid = $ada['new_deptid'];
					$divisi = $ada['new_divisionid'];
					$pos = $ada['new_positionid'];
					$empid = $ada['empid'];
					$spv=$ada['new_spv'];
					$place=$ada['new_place'];
					$grade=$ada['new_grade'];
					$level=$ada['new_level'];
					$jobdesc=$ada['reason'];
					
					$S_pro="UPDATE `tbemptransfera` SET `date_active`='".date("Y-m-d")."',`approved`='C', `date_acc`='".date('Y-m-d')."', `acc_name`='".getMyCookies("keico_username")."' where `notransfer` = '$id'";
					$Q_pro=sql_query($S_pro);
					
					
					if(strtolower($type) == "mutation"){						
						if($com<>""){
							$S_emp="UPDATE `tbempinfa` SET `companyid`='$com' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($divisi<>""){
							$S_emp="UPDATE `tbempinfa` SET `divisionid`='$divisi' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($deptid<>""){
							$S_emp="UPDATE `tbempinfa` SET `deptid`='$deptid' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($jobdesc<>""){
							$S_emp="UPDATE `tbempinfa` SET `jobdesc`='$jobdesc' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($pos<>""){
							$S_emp="UPDATE `tbempinfa` SET `positionid`='$pos' WHERE `empid`='$empid'";
							
							$Q_emp=sql_query($S_emp);
						}
						
						if($spv<>""){
							$S_emp="UPDATE `tbempinfa` SET `supervisor`='$spv' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($place<>""){
							$S_emp="UPDATE `tbempinfa` SET `placeofjob`='$place' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($grade<>""){
							$S_emp="UPDATE `tbempinfa` SET `empgrade`='$grade' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($level<>""){
							$S_emp="UPDATE `tbempinfa` SET `titleid`='$level' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
					}
					
					if((strtolower($type) =="promotion") || (strtolower($type) =="demotion")){
						if($pos<>""){
							$S_emp="UPDATE `tbempinfa` SET `positionid`='$pos' WHERE `empid`='$empid'";
							
							$Q_emp=sql_query($S_emp);
						}
						
						if($spv<>""){
							$S_emp="UPDATE `tbempinfa` SET `supervisor`='$spv' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($place<>""){
							$S_emp="UPDATE `tbempinfa` SET `placeofjob`='$place' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($grade<>""){
							$S_emp="UPDATE `tbempinfa` SET `empgrade`='$grade' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($level<>""){
							$S_emp="UPDATE `tbempinfa` SET `titleid`='$level' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
						if($jobdesc<>""){
							$S_emp="UPDATE `tbempinfa` SET `jobdesc`='$jobdesc' WHERE `empid`='$empid'";
							$Q_emp=sql_query($S_emp);
						}
						
					}
		
					if ($Q_pro){ 														
						$yes++;						
						Log_User("Approve", $hal, $id);	
					}else{$no++;}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $no records fail..";
		}else{
			$msg="You don't have access to Approve data..";	
		}
	}else if($_GET["action"]=="rejected"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				if($_POST["chk".$i] == "on"){
					//1. ganti di tabel transfer ubah statusnya jadi reject					
					$hasil=sql_query("update `tbemptransfera` set `approved`='u' where `notransfer`='$id'");
					//2. hapus di tabel tbmutasiona
					$hasil=sql_query("delete from `tbempmutationa` where `notransfer`='$id'");
					//3. cari dulu data pindahan yang lama dan simpan kedalam variabel dan fungsinya untuk dikembaliin lagi ke tbempinfa karena direject ulang
					$hasil=sql_query("select * from `tbemptransfera` where `notransfer`='$id'");
					$r=sql_fetch_array($hasil,MYSQLI_ASSOC);
					if (!empty($r['notransfer'])){
						$companyid=(!empty($r['old_companyid']))?$r['old_companyid']:"";
						$positionid=(!empty($r['old_positionid']))?$r['old_positionid']:"";
						$divisionid=(!empty($r['old_divisionid']))?$r['old_divisionid']:"";
						$deptid=(!empty($r['old_deptid']))?$r['old_deptid']:"";
						$titleid=(!empty($r['old_titleid']))?$r['old_titleid']:"";
						$supervisorid=(!empty($r['old_svp']))?$r['old_svp']:"";
						$empid=(!empty($r['empid']))?$r['empid']:"";
						$jobdescid=(!empty($r['old_jobdesc']))?$r['old_jobdesc']:"";
						
					//echo $empid."--".$companyid."--".$positionid."--".$divisionid."--".$deptid."--".$titleid."--".$supervisorid."--";

					//4.baru update kedalam tbempinfa diisi dengan data transfer yang lama karena direject
						$qry="update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
						positionid='$positionid',titleid='$titleid',supervisor='$supervisorid',jobdesc='$jobdescid' where 
						empid='$empid'";
						sql_query($qry);
						//echo $qry;
					}
					if ($hasil){ 
						$yes++;						
						Log_User("Rejected", $hal, $id);	
					}else{$no++;}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $no records fail..";
		}else{
			$msg="You don't have access to Rejected data..";	
		}				
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind="";
		if(!isset($page)){
			$page="";
		}
		$page=(intval($page) == 0)?1:$page;
	}
	
	if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
		$kategori=$_POST['kategori'];
		setMyCookies("selectfor",$kategori);
		setMyCookies("ktg",$kategori);
		
		$status=$_POST['fostatus'];
		setMyCookies("selectfor",$status);
		setMyCookies("fst",$fstatus);
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		clearMyCookies("notransfercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}

	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Transfer List</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
<link href="style/table.css" rel="stylesheet" type="text/css">
</head>

<body>

<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Transfer List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplisttransfera.php&action=change">

	<div class="quest">
	Status : 
		<select name="fstatus" id="fstatus" onChange="myFRM.submit();">
			<?php
				$arrStatus=array(1=>"All","Pending","Approval","Rejected");
				for ($i=1;$i<=count($arrStatus);$i++){				
					$ya=($arrStatus[$i]==$fstatus)?"selected":"";
					echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
				}
			?>
		</select>
		
		Kategori : 
		<select name="kategori" id="kategori" onChange="myFRM.submit();">
		
			<?php
				$arrKategori=array(1=>"All","Other","Demotion","Promotion","mutation");
				for ($i=1;$i<=count($arrKategori);$i++){				
					$ya=($arrKategori[$i]==$kategori)?"selected":"";
					echo "<option value='$arrKategori[$i]' $ya> $arrKategori[$i]</option>";  
				}
			?>
		</select>
	</div>
	
<?php
	if(!isset($viewempstf)){
		$viewempstf="";
	}		
	if(!isset($viewempopr)){
		$viewempopr="";
	}
	if(!isset($viewemphl)){
		$viewemphl="";
	}
	if(isset($tfind)){	
	}else{
		$tfind="";
	}
	
	$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	if($r){
		$viewempstf=$r['viewempstf'];
		$viewempopr=$r['viewempopr'];
		$viewemphl=$r['viewemphl'];
	}

	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	$FROM="`tbemptransfera` INNER JOIN `tbempinfa` on `tbemptransfera`.`empid`=`tbempinfa`.`empid`";		
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
	
	$WHERE="(((".$company."))) ";
	$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbemptransfera`.`notransfer` LIKE '%$tfind%' OR `tbemptransfera`.`type_transfer` LIKE '%$tfind%' OR `tbemptransfera`.`new_companyid` LIKE '%$tfind%')";

	if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
		$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
	}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
		$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
	}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
		$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
	}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
		$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
	}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
		$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
	}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
		$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
	}
		
	if(!isset($fstatus)){
		$fstatus="";
	}
	
	if (strtolower($fstatus)=="pending"){
		$approval.= " AND `tbemptransfera`.`approved`=''";
	}elseif ((strtolower($fstatus)=="approval")){
		$approval.= " AND `tbemptransfera`.`approved`='c'";
	}elseif ((strtolower($fstatus)=="rejected")){
		$approval.= " AND  `tbemptransfera`.`approved`='u'";
	}elseif ((strtolower($fstatus)=="all")){
		$approval.= "";	
	}	

	if (strtolower($kategori)=="promotion"){		
		$WHERE.=" and `tbemptransfera`.`type_transfer`='Promotion'".$approval;
	}elseif ((strtolower($kategori)=="demotion")){
		$WHERE.=" and `tbemptransfera`.`type_transfer`='Demotion'".$approval;
	}elseif ((strtolower($kategori)=="mutation")){
		$WHERE.=" and `tbemptransfera`.`type_transfer`='Mutation'".$approval;
	}elseif ((strtolower($kategori)=="other")){
		// echo "masuk sini";
		$WHERE.=" and (`tbemptransfera`.`type_transfer`<>'Demotion' and `tbemptransfera`.`type_transfer`<>'Promotion' and `tbemptransfera`.`type_transfer`<>'Mutation')".$approval;
	}elseif ((strtolower($kategori)=="all")){
		if (strtolower($fstatus)=="pending"){
			$WHERE.= "and `tbemptransfera`.`approved`=''";
		}elseif ((strtolower($fstatus)=="approval")){
			$WHERE.= "and `tbemptransfera`.`approved`='c'";
		}elseif ((strtolower($fstatus)=="rejected")){
			$WHERE.= "and `tbemptransfera`.`approved`='u'";
		}	
	}

	$now=date("Y-m-d");
	$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
	
	if(!empty($WHERE)) $WHERE=" where  ".$WHERE;
	
	// akhir pendifinisian	
  	$query="select `tbemptransfera`.`notransfer`,`tbemptransfera`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', "; 	
	$query.="`tbempinfa`.`lastname`) As `fullname`,  `tbemptransfera`.`type_transfer`, `tbemptransfera`.`new_companyid`, `tbemptransfera`.`new_divisionid`, ";
	$query.="`tbemptransfera`.`new_deptid`, `tbempinfa`.`empstsid`, "; 
	$query.="`tbemptransfera`.`date_active`, CASE WHEN `tbemptransfera`.`approved` = 'c' THEN 'Accept' WHEN `tbemptransfera`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `approved`";
	$query.=" from ".$FROM.$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("empid"=>"empid", "notransfer"=>"notransfer"));
	$listview->keyapproval("approved", "accept, reject");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Transfer Number,employee id, full name, type, company, division, department, status, date, approved");
	$listview->print_list();


?>
</form>
</body>
</html>
