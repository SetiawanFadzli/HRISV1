<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	clearMyCookies("empid");
	clearMyCookies("datefr");
	clearMyCookies("datetl");
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	//============================
	$valuemenu="tbpaylistresppda.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Reimburse Duty Request";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	$arrcriteria[1]="pending";
	$arrcriteria[2]="approve";
	$arrcriteria[3]="revise";
	$criteria=((getMyCookies("selectfor")=="")?$arrcriteria[1]:getMyCookies("selectfor"));
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");	
		setMyCookies("pagetitle", $valuemenu);
		
		
		header("location:".$uri."?menu=tbpaylistresppda.php");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayreimsppda.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("empid", $_GET["empid"]);
		setMyCookies("datefr",$_GET['datefr']);
		setMyCookies("datetl",$_GET['datetl']);
		
		
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayreimsppda.php';</script>";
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
				$date=$_POST["startdate".$i];
				$date1=$_POST["enddate".$i];
				if($_POST["chk".$i] == "on"){			
					$hasil=sql_query("delete from `tbpayreimsppda` where `empid`='$id' and `datet`='$date' and `datet1`='$date1'");
					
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
	}else if($_GET["action"] == "approved" || $_GET["action"] == "rejected"){
		
        // Updated by Rahim Pulungan (2015-10-06)
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action=$_GET["action"];
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];	

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
				$authorized = 1;

				$username=$keico_username;
			}else{
				 $userid=getMyCookies("keico_empid");
				$query="SELECT `firstname`, `midname`, `lastname` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r) $authorized = 1;

				$username=$userid;

				if($authorized == 0){
					$username=$keico_username;

					if ($fndmenu>0){
						if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				}
			} 
        } else {
            $authorized = 1;

            $username=$keico_username;
        }

        $fullname=getMyCookies("keico_name");

        if ($authorized == 1){
            $yes=0;
            $no=0;

            if($action == "approved"){
                $app="c";
                $napp="u";
                $st="accept";
            } else {
                $app="u";
                $napp="c";
                $st="reject";
            }

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["empid".$i];
				$datet=$_POST['startdate'.$i];
				$datet1=$_POST['enddate'.$i];
                
				$keico_username="admin";

                if($_POST["chk".$i] == "on"){
                    $query = "SELECT * FROM `tbpayreimsppda` WHERE `empid` = '$id' AND `datet`='$datet' AND `datet1`='$datet1'";
					$mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);

                    $date=$r["datet"];

                    $success=false;
                    if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbpayreimsppda` SET `approve`='$app', `acc_by`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `empid`='$id' AND `datet`='$datet' and `datet1`='$datet1'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else {
                        $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                  fail. Only Admin have access to $action2 this data.<br />";
                    }
					
					$hasil=sql_query($query);

                    if ($hasil && $success) {
                        $yes++;

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.<br />";
                        }
                    }
                }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
    }else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){
		$criteria=$_POST['criteria'];
		setMyCookies("selectfor",$criteria);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("noletterpay");
		setMyCookies("pagecookies", 1, time()+60*60*24*100, "/");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Request Claim</title>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Duty Request</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistresppda.php&page=1">

	<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbpayreimsppda` INNER JOIN `tbempinfa` ON `tbpayreimsppda`.`empid` = `tbempinfa`.`empid`";	
	
	$sqlname="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`))) as fullname";
	$WHERE="( `tbempinfa`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` like '%$tfind%' ";
		$WHERE.="or `tbempinfa`.`lastname` like '%$tfind%')";
	$empid=getMyCookies('keico_empid');
	
	if(strtolower($keico_username) !='everyone'){
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
				
		if(!empty($WHERE))$WHERE.=" AND ";
		//$WHERE.=" tbpayreimsppda.approve='' AND (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
		if (strtolower($criteria)=="pending"){
			
			$WHERE.=" ((`tbpayreimsppda`.`approved3`='') AND `tbpayreimsppda`.`revisi`='0' AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
		}elseif ((strtolower($criteria)=="approve")){
			$WHERE.="((`tbpayreimsppda`.`approved3`='c') AND `tbpayreimsppda`.`revisi`='0' AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
		}elseif ((strtolower($criteria)=="revise")){
			$WHERE.="((`tbpayreimsppda`.`approved3`='u') AND `tbpayreimsppda`.`revisi`='1' AND (".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
		}		
		
	//echo $WHERE;
	}else{
	
		$sql="select * from `tbempinfa` WHERE `empid`='".getMyCookies("keico_empid")."'";
		$qry=@mysql_query($sql);
		$dt=@mysql_fetch_array($qry, MYSQLI_ASSOC);
		$company1=$dt['companyid'];
		$pos=$dt['positionid'];
		
		if(!empty($WHERE))$WHERE.=" AND ";
		//$WHERE.=" tbpayreimsppda.approve='' AND `companyid` LIKE '%$company1%' AND $sqlname LIKE '%$nama%'";
		
		if (strtolower($criteria)=="pending"){
			$WHERE.=" ((`tbpayreimsppda`.`approved3`='') AND `tbpayreimsppda`.`revisi`='0' AND `companyid` LIKE '%$company1%' and tbempinfa.empid='$empid')";
		}elseif ((strtolower($criteria)=="approve")){
			$WHERE.="((`tbpayreimsppda`.`approved3`='c') AND `tbpayreimsppda`.`revisi`='0' AND `companyid` LIKE '%$company1%' and tbempinfa.empid='$empid')";
		}elseif ((strtolower($criteria)=="revise")){
			$WHERE.="((`tbpayreimsppda`.`approved3`='u') AND `tbpayreimsppda`.`revisi`='1' AND `companyid` LIKE '%$company1%' and tbempinfa.empid='$empid')";
		}
	}
	
	if($order=="empid") $ORDER="`tbpayreimsppda`.`empid`";
	if($order=="fullname") $ORDER="`tbempinfa`.`name`";
	
	$WHERE="";
	
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$WHERE=" WHERE (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."')";
	}
	
	if($tfind<>""){
		if($WHERE<>""){
			$WHERE.=" AND ";
		}else{
			$WHERE.=" WHERE ";
		}
		
		$WHERE.="(`tbempinfa`.`empid` LIKE '%$tfind%' OR `tbempinfa`.`firstname` LIKE '%$tfind%' OR `tbempinfa`.`midname` LIKE '%$tfind%' OR `tbempinfa`.`lastname` LIKE '%$tfind%')";
	}
	
	// akhir pendifinisian
	
  	$query="select `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS `fullname`, (`datet`) as `startdate`, (`datet1`) as `enddate`, CASE WHEN `tbpayreimsppda`.`approve` = 'c' THEN 'Accept' WHEN `tbpayreimsppda`.`approve` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` from ".$FROM.$WHERE;
	
	// echo $query;
	
	
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("empid"=>"empid","datefr"=>"startdate","datetl"=>"enddate"));//
	
	
	// $listview->keyapproval("status", "Accept, reject");
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$listview->actionlist(true, true, true);
	}else{
		$listview->actionlist(true, true, true, true, true);
	}
	
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0");
	$listview->captionlist("Employee id, Full name, Start Date, End Date,Status");//
	$listview->print_list();
	
  	?>

</form>
</body>
</html>
