<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbpaylistresppdprsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="SPPD Process";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$arrcriteria[1]="pending";
	$arrcriteria[2]="approve";
	$arrcriteria[3]="reject";
	$criteria=((getMyCookies("selectfor")=="")?$arrcriteria[1]:getMyCookies("selectfor"));

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");	
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbpaylistresppdprsa.php");
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"]=="edit"){
		setMyCookies("noletterpay", $_GET["id"]);
		setMyCookies("date",$_GET["date"]);
		if($criteria=="pending"){
			echo "<script language='javascript'>window.location='tbpayreimsppdprsa.php';</script>";
		}elseif($criteria=="approve"){
			echo "<script language='javascript'>window.location='tbpayreimsppdproa.php';</script>";
		}else{
			echo "<script language='javascript'>window.location='tbpayreimsppdproa.php';</script>";
		}
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["empid".$i];
				$dt=$_POST["date".$i];
				if($_POST["chk".$i] == "on"){					
					$hasil=@mysql_query("delete from `hr_pay`.`tbpayreimsppdprsa` where `empid`='$id' and `dateofdeparture`='$dt'");
					$hasil=@mysql_query("delete from `hr_pay`.`tbpayreimsppda` where `empid`='$id' and `datet`='$dt'");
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
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	if ($_GET["action"] == "change"){
		$criteria=$_POST['criteria'];
		setMyCookies("selectfor",$criteria);
	}else if($_GET["action"]=="approved"){
		for($i=1;$i<=1000;$i++){
			$id=$_POST["empid".$i];	
			//$date=date("Y-m-d", strtotime($_POST["date".$i]));
			$date=$_POST["date".$i];
			$time=$_POST["time".$i];
			$status=$_POST["status".$i];
			
			if($_POST["chk".$i] == "on"){
				if ((strtolower(getMyCookies("grpauthorized"))=="hrd")){
					$hasil=@mysql_query("update `hr_pay`.`tbpayreimsppdprsa` set `approved2`='c' where `empid`='$id' and `dateofdeparture`='$date'");
					@mysql_query("update `hr_pay`.`tbpayreimsppda` set `approved2`='c' where `empid`='$id' and `datet`='$date'");					
					//==buat simpan kedalam tabel inbox by yanuar
					$noreff="--";
					$empid=$_POST["empid".$i];
					$datet=$_POST["datet".$i];
					$during=$_POST["during".$i];
					$status=$_POST["status".$i];
					$name=$_POST["name".$i];
					
					$cekinbox=@mysql_query("select * from `hr_noti`.`tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
					$r=mysql_fetch_array($cekinbox, MYSQLI_ASSOC);
					
					if (!empty($r)){
						$updateinbox=@mysql_query("update `hr_noti`.`tbnotiinboxa` set status = 'accept' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
						//echo 'update';
					}else{
						//echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
						save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"accept",$noreff,$name);
					}
					//======================================================================================
				
				}elseif ((strtolower(getMyCookies("grpauthorized"))=="ga")){
					$hasil=@mysql_query("update `hr_pay`.`tbpayreimsppdprsa` set `approved3`='c' where `empid`='$id'");					
					@mysql_query("update `hr_pay`.`tbpayreimsppda` set `approved3`='c' where `empid`='$id'");
					//==buat simpan kedalam tabel inbox by yanuar
					$noreff="--";
					$empid=$_POST["empid".$i];
					$datet=$_POST["datet".$i];
					$during=$_POST["during".$i];
					$status=$_POST["status".$i];
					$name=$_POST["name".$i];
					
					$cekinbox=@mysql_query("select * from `hr_noti`.`tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
					$r=mysql_fetch_array($cekinbox, MYSQLI_ASSOC);
					
					if (!empty($r)){
						$updateinbox=@mysql_query("update `hr_noti`.`tbnotiinboxa` set status = 'accept' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
						//echo 'update';
					}else{
						//echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
						save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"accept",$noreff,$name);
					}
					//======================================================================================
				
				}else{
					$hasil=@mysql_query("update `hr_pay`.`tbpayreimsppdprsa` set `approve`='c' where `empid`='$id'");
					@mysql_query("update `hr_pay`.`tbpayreimsppda` set `approve`='c' where `empid`='$id'");
				}
									
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $id);	
				}else{
					$no++;
				}
			}
		}
	}
	
	function clearCOOKIES(){
		//clearMyCookies("noletterpay");
		setMyCookies("pagecookies", 1, time()+60*60*24*100, "/");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Duty Process</title>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Request SPPD</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="frmTAS" method="post" action="<?php echo $uri; ?>?menu=tbpaylistresppdprsa.php&action=change&page=1">
	<?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	$kode=getMyCookies("keico_empid");
	
	if(strtolower($keico_username) == "everyone"){
		$WHERE="((`tbpayreimsppda`.`immediatespv`='".getMyCookies("keico_empid")."') or (`tbpayreimsppda`.`empid` like ";
		$WHERE.="'".getMyCookies("keico_empid")."')) AND (`tbpayreimsppda`.`revisi`='1' or `tbpayreimsppda`.`approve`='' or `tbpayreimsppda`.`approved3`='')";
	}
	
	// Pendifinisian variable pencarian	
	$FROM="`tbpayreimsppda` INNER JOIN `tbempinfa` ON `tbpayreimsppda`.`empid` = `tbempinfa`.`empid`";	
	
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		if (strtolower($criteria)=="pending"){
			if(strtolower(getMyCookies("grpauthorized"))=="non hrd" and strtolower(getMyCookies("keico_username"))!="admin" ){
				$WHERE.=" ((`tbpayreimsppda`.`approve`='') AND (`tbpayreimsppda`.`approved3`='') AND `tbpayreimsppda`.`revisi`='0' )";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
			}elseif(strtolower(getMyCookies("grpauthorized"))=="ga" and strtolower(getMyCookies("keico_username"))!="admin" ){
				$WHERE.=" (((`tbpayreimsppda`.`approved3`='')) AND `tbpayreimsppda`.`revisi`='0')";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
			}
			
		}elseif ((strtolower($criteria)=="approve")){
			if(strtolower(getMyCookies("grpauthorized"))=="non hrd" and strtolower(getMyCookies("keico_username"))!="admin" ){
				$WHERE.="((`tbpayreimsppda`.`approve`='c') AND `tbpayreimsppda`.`revisi`='0' )";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
			}elseif(strtolower(getMyCookies("grpauthorized"))=="ga" and strtolower(getMyCookies("keico_username"))!="admin" ){
				$WHERE.="((`tbpayreimsppda`.`approved3`='c') AND `tbpayreimsppda`.`revisi`='0')";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
			}
			
		}elseif ((strtolower($criteria)=="reject")){
			if(strtolower(getMyCookies("grpauthorized"))=="non hrd" and strtolower(getMyCookies("keico_username"))!="admin" ){
				$WHERE.="((`tbpayreimsppda`.`approve`='u') AND `tbpayreimsppda`.`revisi`='0' )";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
			}else{
				$WHERE.="((`tbpayreimsppda`.`approved3`='u') AND `tbpayreimsppda`.`revisi`='0')";// AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
			}
		}
		
		if(strtolower(getMyCookies("grpauthorized"))=="non hrd" and strtolower(getMyCookies("keico_username"))!="admin" ){
			$WHERE.=" AND (`immediatespv`='$kode' ";
			if (strtolower($criteria)== "approve"){
				$WHERE.=" AND `tbpayreimsppda`.`approve`='c'  AND `tbpayreimsppda`.`revisi`='0')";
			}else if (strtolower($criteria)== "pending"){
				$WHERE.=" AND `tbpayreimsppda`.`approve`='' AND `tbpayreimsppda`.`revisi`='0')";
			}else{
			$WHERE.=" )";
			}		
		}	
		//$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
	//echo $WHERE;
	}
	
	if($order=="id") $ORDER="`tbpayreimsppda`.`empid`";
	if($order=="name") $ORDER="`tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbpayreimsppda`.`datet`";
	if($order=="dinas") $ORDER="`tbpayreimsppda`.`dinas`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbpayreimsppda`.`datet` DESC";
	}
	// akhir pendifinisian
	
  	$query="select `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) as `fullname`,`tbpayreimsppda`.`dinas` , `tbpayreimsppda`.`datet` , `tbpayreimsppda`.`datet1`, `tbempinfa`.`golid` from ".$FROM;
	
	// echo $query;
	
	$listview=new listview();//
	$listview->query($query);
	$listview->keylist(array("empid"=>"empid","datefr"=>"startdate","datetl"=>"enddate"));//
	// $listview->keyapproval("status", "Accept, reject");
	$listview->actionlist(false, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0");
	$listview->captionlist("Employee id, Full name, Type of Official Travel,Start Date, End Date,Status");//
	$listview->print_list();
	
	?>
</form>
</body>
</html>
