<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	error_reporting(0);
	$valuemenu="tbempaward.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Award";
	
	if(!isset($_GET['ntf'])){
		$_GET['ntf']="";
	}
	
	$status=$_GET['ntf'];
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempaward.php");
		header("location:hrms_bahtera/employee.php?menu=tbempaward.php");
		exit;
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
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempawarda.php'</script>";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_GET["action"]=="edit"){
		$empidget=$_GET["empid"];
		$noawardget = $_GET["noaward"];
		$awardget = $_GET["awardget"];
		$tgl = $_GET["datet"];
		$isi = $_GET["descr1"];
		$namapem = $_GET["namapem"];
		
		setMyCookies("namapemget", $namapem);		
		setMyCookies("empidget", $empidget);
		setMyCookies("descr1", $isi);
		setMyCookies("datet", $tgl);
		setMyCookies("award", $awardget);
		setMyCookies("noaw", $noawardget);
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbempawarda.php&action=edit&empid=$empidget&noaward=$noawardget'</script>";
	
	}else if($_POST['Delete']){	
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			// echo $_POST['txtContent'];
			$TXTCONTENT=$_POST['txtContent'];
			$pecah_delete=explode(",",$TXTCONTENT);
			for($i=1;$i<=count($pecah_delete);$i++){
				
				if(!isset($_POST["noaward".$i])){		
					$_POST["noaward".$i]="";
				}
				if(!isset($_POST["chk".$i])){		
					$_POST["chk".$i]="";
				}
				$id=$_POST["noaward".$i];
				
				
				
					$hasil=sql_query("delete from `tbempaward` where `noaward`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				
			}
			$page=1;
			$deleteyes=intval($yes) - 1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $deleteyes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}
	}else if($_POST['Approve']){ //kalo di approve
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$TXTCONTENT=$_POST['txtContent'];
			$pecah_delete=explode(",",$TXTCONTENT);
			for($i=1;$i<=count($pecah_delete);$i++){
				$id=$_POST["noaward".$i];
				
				
					$hasil=sql_query("update `tbempaward` set `approved`='c' where `noaward`='$id'");					
					if ($hasil){ 														
						$yes++;						
						Log_User("Approve", $hal, $id);	
					}else{$no++;}
				
			}
			$page=1;
			$deleteyes=intval($yes) - 1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $deleteyes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $no records fail..";
		}else{
			$msg="You don't have access to Approve data..";	
		}
	}else if($_POST["Pending"]){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$TXTCONTENT=$_POST['txtContent'];
			$pecah_delete=explode(",",$TXTCONTENT);
			for($i=1;$i<=count($pecah_delete);$i++){
				$id=$_POST["noaward".$i];
				
					$hasil=sql_query("update `tbempaward` set `approved`='' where `noaward`='$id'");

					if ($hasil){ 
						$yes++;						
						Log_User("Pending", $hal, $id);	
					}else{$no++;}
				
			}
			$deleteyes=intval($yes) - 1;
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Pending $deleteyes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Pending $no records fail..";
		}else{
			$msg="You don't have access to Rejected data..";	
		}				
	}else if($_POST["Reject"]){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$TXTCONTENT=$_POST['txtContent'];
			$pecah_delete=explode(",",$TXTCONTENT);
			for($i=1;$i<=count($pecah_delete);$i++){
				$id=$_POST["noaward".$i];
				
					$hasil=sql_query("update `tbempaward` set `approved`='u' where `noaward`='$id'");

					if ($hasil){ 
						$yes++;						
						Log_User("Rejected", $hal, $id);	
					}else{$no++;}
				
			}
			$deleteyes=intval($yes) - 1;
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $deleteyes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $no records fail..";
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
		$tfind=getMyCookies("tfindcookies");
		if(!isset($page)){
			$page="";
		}
		$page=(intval($page) == 0)?1:$page;
	}
	//notifikasi yg pending
	if($_GET['ntf']=="pending"){
		$tfind = "pending";
	}
	
	if ($_GET["action"] == "change"){
		$kategori=$_POST['kategori'];
		setMyCookies("selectfor",$kategori);
		
		$status=$_POST['fostatus'];
		setMyCookies("selectfor",$status);
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		clearMyCookies("notransfercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		clearMyCookies("empidawal");
		clearMyCookies("empid2");
		clearMyCookies("empidget");
		clearMyCookies("noaw");
		clearMyCookies("award");
		clearMyCookies("datet");
		clearMyCookies("descr1");
		clearMyCookies("namapemget");		
	}

	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Award Employee</title>
<?php echo $grabber; ?>

<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(document).ready( function () {
	$('#myTable').DataTable({
		"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		"oSearch": {
            "bSmart": false, 
            "bRegex": true,
            "sSearch": ""                
        },
		initComplete: function () {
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
});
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
	
function checkAll(varObj, varCount){
		
		for (i=1;i<=varCount;i++){
			if (document.getElementById(varObj+"("+i+")")){	
				var box=document.getElementById(varObj+"("+i+")").checked;
				// alert(box);
				
				if (box == false){
					// alert(box);
					document.getElementById(varObj+"("+i+")").checked = true;
					var chk = document.getElementById("noaward_up"+i).value;	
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
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);
		/*
		for (i=1;i<=varCount;i++){
				
			var box=document.getElementById(varObj+"("+i+")").checked;
			// alert(box);
			if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
		*/
	}
</script>
<link href="style/table.css" rel="stylesheet" type="text/css">
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Award List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempaward.php&action=change"><?php //if ($arrmenuwrt[$fndmenu]=="c"){?>
	<table width="1200" border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td height="30" colspan="3">
					<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
						<thead>
							<tr bgcolor="#F3F3F3">
								<th width="50" height="30" align="center" style="<?php echo $border1;?>">
									<strong>Action</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Award Number</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Emp. ID</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Full name</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Award Name</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Emp. Giver</strong>
								</th>
								<th width="100" align="center" style="<?php echo $border2;?>">
									<strong>Award Presenter</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>date</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>status</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Description</strong>
								</th>
							</tr>
						</thead>
						<tbody>
								<?php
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
									
									// Pendifinisian variable pencarian	
									$FROM="`tbempaward` INNER JOIN `tbempinfa` on `tbempaward`.`empid`=`tbempinfa`.`empid`";		
									$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
									
									if(!isset($viewallemployee)){
										$viewallemployee="";
									}

									if(!isset($viewnotcomplete)){
										$viewnotcomplete="";
									}
									
									if(!isset($viewnotcomplete)){
										$viewnotcomplete="";
									}
									if(!isset($tfind)){
										$tfind="";
									}
									
									if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
										$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`positionid` LIKE '%$tfind%' OR";
										$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempaward`.`namaaward` LIKE '%$tfind%' OR `tbempaward`.`namapemberi` LIKE '%$tfind%' OR 
										`tbempaward`.`tgl` LIKE '%$tfind%' OR `tbempaward`.`noaward` LIKE '%$tfind%'";
									} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
										$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
										$WHERE.="OR `tbempinfa`.`positionid`<>'' OR ((".$company.") AND (";
										$WHERE.=$division.") AND (".$dept.") AND (".$pos."))) AND (";
										$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`positionid` LIKE '%$tfind%' OR";
										$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempaward`.`namaaward` LIKE '%$tfind% OR `tbempaward`.`namapemberi` LIKE '%$tfind%' OR 
										`tbempaward`.`tgl` LIKE '%$tfind%' OR `tbempaward`.`noaward` LIKE '%$tfind%'";
									} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){	
										$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
										$WHERE.="OR `tbempinfa`.`positionid`<>'' OR ((".$company.") AND (";
										$WHERE.=$division.") AND (".$dept.") AND (".$pos."))) AND (";
										$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`positionid` LIKE '%$tfind%' OR";
										$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempaward`.`namaaward` LIKE '%$tfind%' OR `tbempaward`.`namapemberi` LIKE '%$tfind%' OR 
										`tbempaward`.`tgl` LIKE '%$tfind%' OR `tbempaward`.`noaward` LIKE '%$tfind%'";
									}else{
										
										if($keico_username=="everyone"){
											$WHERE="(`tbempinfa`.`empid` = '".getMyCookies("keico_empid")."' ) ";
										}else{
											$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos."))) ";
										}
										
									  
										
										$WHERE.="AND ((`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
										$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempaward`.`namaaward` LIKE '%$tfind%' OR `tbempaward`.`namapemberi` LIKE '%$tfind%' OR 
										`tbempaward`.`tgl` LIKE '%$tfind%' OR `tbempaward`.`noaward` LIKE '%$tfind%')";
									}
									
									// echo "331 =>".$tfind."<br/>";
									
									if (strtolower($tfind)=="pending"){
										$WHERE.= " OR (`tbempaward`.`approved`='' OR `tbempaward`.`approved` IS NULL)";
									}elseif ((strtolower($tfind)=="accept")){
										$WHERE.= " OR `tbempaward`.`approved`='c'";
									}elseif ((strtolower($tfind)=="reject")){
										$WHERE.= " OR `tbempaward`.`approved`='u'";
									}elseif ((strtolower($tfind)=="")){
										$WHERE.= "";	
									}	
									
									if(!empty($WHERE)) $WHERE=" where  ".$WHERE;
									
									// akhir pendifinisian	
									$S="select `tbempaward`.`noaward`,`tbempaward`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ' , `tbempinfa`.`midname`, ' ' , "; 	
									$S.="`tbempinfa`.`lastname`) As `fullname`, `tbempaward`.`namaaward`,`tbempaward`.`pemberiaward`,`tbempaward`.`namapemberi`, `tbempaward`.`tgl`, 
									CASE WHEN `tbempaward`.`approved` = 'c' THEN 'Accept' WHEN `tbempaward`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `statusnya`, 
									`tbempaward`.`descr`";
									$S.=" from ".$FROM.$WHERE;
									$Q=sql_query($S);
									//echo "344 =>".$query."<br/>";
									
									/*$listview=new listview();
									$listview->query($query);
									$listview->keylist(array("empid"=>"empid", "noaward"=>"noaward","awardget"=>"namaaward","datet"=>"tgl","descr1"=>"descr","namapem"=>"pemberiaward"));
									$listview->keyapproval("status", "Accept, reject");
									$listview->actionlist(true, true, true, true, true);
									$listview->sortlist($order . " " . $sort);
									$listview->hiddenlist("0, 0, 0, 0, 1, 0, 0, 0,0");
									
									$listview->captionlist("Award Number, Emp. ID, full name, Award Name, Emp. Giver , Award Presenter, date, status, Description");
									$listview->print_list();*/
									$i=0;
						
									while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
										$i++;
								?>
							<tr id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>"/>
										<input type="textbox" name="noaward<?php echo $i;?>" id="noaward_up<?php echo $i;?>" value="<?php echo $D['noaward'];?>" style="display:none;"/>
										<a href="?menu=tbempaward.php&action=edit&empid=<?php echo $D['empid'];?>&noaward=<?php echo $D['noaward'];?>&datet=<?php echo $D['tgl'];?>&descr1=<?php echo $D['descr'];?>&namapem=<?php echo $D['pemberiaward'];?>&awardget=<?php echo $D['namaaward'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['noaward'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['fullname'];//
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['namaaward'];
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['pemberiaward'];
										?>
									</td>
									<td width="100" align="center" style="<?php echo $border2;?>">
										<?php
											echo $D['namapemberi'];
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['tgl'];
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border1;?>">
										
											<?php
												echo $D['statusnya'];
											?>
										
									</td>
									<td width="50" align="center" style="<?php echo $border1;?>">
										<?php
												echo $D['descr'];
											?>
									</td>
								</tr>
							<?php
							}
							?>
						</tbody>
						<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</table>
				</td>
			</tr>
		</table>
		<table>
			<tr>
				<td>
					<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				</td>
				<td>
					<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='employee.php?menu=tbempaward.php&&action=add'">	
				</td>
				<td>
					<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbempaward.php'" class="button_delete">
				</td>
				
				<?php
					//if(($APPROVE==1) || (strtolower(getMyCookies("keico_username")))){
					if(getMyCookies("keico_username")<>"everyone"){
				?>
				<td>
				<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other">	</td>
				<td><input type="submit" name="Reject" id="Reject" value="Reject" class="button_other">	</td>
				<td><input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">	</td>
				<?php
					}
				?>
				<!--<td>
					<input type="submit" name="Export" style="float:left;" id="Export" value="Export to Excel" class="button_other">	
				</td>-->
				<td>
					<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>
				</td>
				<td>
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
				</td>
			</tr>
		</table>
</form>
</body>
</html>
