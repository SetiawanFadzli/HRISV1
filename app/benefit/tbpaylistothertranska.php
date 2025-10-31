
<?php
// ECHO "MASIH MAINTENANCE";
	error_reporting(0);
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();
	
	$valuemenu="tbpaylistothertranska.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll Other Transaction List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$tfind='';
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbpaylistothertranska.php");
	}

	if(!isset($_GET["page"])){
		$_GET["page"]="";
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
		
		setMyCookies("order", $orde);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayothertranska.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("letternumpay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayothertranska.php&empid=".$_GET['empid']."&dateprocess=".$_GET['dateprocess']."';</script>";
	}else if($_POST["Delete"]){
	
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				$id=$txtContent[$i];						
				$hasil=sql_query("delete from `tbpayothertranska` where `letternum`='$id'");
				if ($hasil){ 
					$yes++;						
					Log_User("Delete", $hal, $id);	
				}else{
					$no++;
				}
					
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	/*}else if($_POST["Delete"]){

		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id=$txtContent[$i];						
				$hasil=sql_query("delete from `tbpayothertranska` where `letternum`='$id'");
				if ($hasil){ 
					$yes++;						
					Log_User("Delete", $hal, $id);	
				}else{
					$no++;
				}
					
			}
			$yes=$yes-1;
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		*/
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
	
	function clearCOOKIES(){
		clearMyCookies("letternumpay");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Loan Order</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">

<!--<link type="text/css" media="screen" rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="https://cdn.datatables.net/scroller/2.0.3/css/scroller.dataTables.min.css">-->
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<!--<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/scroller/2.0.3/js/dataTables.scroller.min.js"></script>-->

<?php 
$grabber= setScriptPayroll();
echo $grabber;
?>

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
$(document).ready(function() {
	var data = [];
	
	<?php
		$i=0;
					
		$WHERE="";
		$FROM="`tbpayothertranska` INNER JOIN `tbempinfa` on `tbpayothertranska`.`empid`=`tbempinfa`.`empid`";		
			
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		if(!empty($WHERE))$WHERE.=" AND ";
		
		if($keico_username=="everyone"){
			$WHERE.=" (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."') ";
		}else{
			$WHERE.=" (((".$division.") AND (".$dept.") AND (".$pos."))) AND `company`='$companyids' ";
		}
		
		
		$query="SELECT `tbpayothertranska`.`letternum`, `tbempinfa`.`empid`, 
		CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
		`tbpayothertranska`.`dateprocess`, `tbempinfa`.`companyid` FROM ".$FROM." WHERE ".$WHERE;

		$sql = sql_query ($query);
		while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
			$i++;
	?>
	// for ( var i=0 ; i<50000 ; i++ ) {
            data.push( [ "<input type='checkbox' name='chk<?php echo $i;?>' id='active_p(<?php echo $i;?>)'  onClick='inptotext(this.id);' value='<?php echo $key['letternum'];?>'/> <input type='textbox' name='empid<?php echo $i;?>' id='empid_up<?php echo $i;?>' value='<?php echo $key['letternum'];?>' style='display:none;'/> <a href='?menu=tbpaylistothertranska.php&action=edit&id=<?php echo $key['letternum'];?>&empid=<?php echo $key['empid'];?>&dateprocess=<?php echo $key['dateprocess'];?>'><img src='image/edit.gif' width='20'></a>", <?php echo $key['letternum'];?>, <?php echo $key['empid'];?>, "<?php echo $key['fullname'];?>", "<?php echo $key['dateprocess'];?>" ] );
     // }
	 <?php
		}
	 ?>

         
        $('#example').DataTable( {
            data:           data,
            deferRender:    true,
            scrollY:        200,
            scrollCollapse: true,
            scroller:       true
        } );

    
} );



function checkAll(varObj, varCount) {
	// alert(varObj + "ssss" + varCount);
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		for (i = 1; i <= varCount; i++) {

			var box = document.getElementById(varObj + "(" + i + ")").checked;
			// alert(box);
			if (box == true) {
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}	

	function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}

</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Other Transaction List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />"; ?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistothertranska.php&page=1">
<div class="modal-body">

	
			<table id="example" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th>Letter Number</th>
						<th>Employee ID</th>	
						<th>Full Name</th>	
						<th>Process Date</th>
						<!--<th>Check All <input type="checkbox" class='checkall' id='checkall'><input type="button" id='delete_record' value='Delete' ></th>-->	
						<!--<th>Company</th>	-->
					</tr>
				</thead>
				<tbody>
					<?php
					/*$i=0;
					
					$WHERE="";
					$FROM="`tbpayothertranska` INNER JOIN `tbempinfa` on `tbpayothertranska`.`empid`=`tbempinfa`.`empid`";		
						
					$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
					$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
					$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
					$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
					$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
					if(!empty($WHERE))$WHERE.=" AND ";
					
					if($keico_username=="everyone"){
						$WHERE.=" (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."') ";
					}else{
						$WHERE.=" (((".$division.") AND (".$dept.") AND (".$pos."))) AND `company`='$companyids' ";
					}
					
					
					$query="SELECT `tbpayothertranska`.`letternum`, `tbempinfa`.`empid`, 
					CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
					`tbpayothertranska`.`dateprocess`, `tbempinfa`.`companyid` FROM ".$FROM." WHERE ".$WHERE;

					$sql = sql_query ($query);
					while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
						$i++;
						?>


						<tr class="pilih" data-empid="<?php echo $key['letternum']; ?>">
							<td>
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['letternum'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['letternum'];?>" style="display:none;"/>
								
								<a href="?menu=tbpaylistothertranska.php&action=edit&id=<?php echo $key['letternum'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['letternum']; ?></td>
							<td><?php echo strtoupper($key['empid']); ?></td>										
							<td><?php echo strtoupper($key['fullname']); ?></td>										
							<td><?php echo strtoupper($key['dateprocess']); ?></td>
							<td><?php echo strtoupper($key['companyid']); ?></td>										
							
							</td>

								
						</tr>
						<?php
					}*/
					?>
				</tbody>
			</table>  
		</div>
	</div>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='benefit.php?menu=tbpaylistothertranska.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistothertranska.php'" class="button_delete">
			</td>
			
			<td>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
		</tr>
	</table>



</body>
</html>
