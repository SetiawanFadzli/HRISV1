
<?php
	error_reporting(0);
	include "function_file/function_CekAccess.php";
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	clearMyCookies("code");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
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
	
	if(!isset($_GET["action"])){
		$_GET['action']="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_POST['Export']){
		$txtContent=$_POST['txtContent'];
		if(!file_exists("empid_export_alldata_".$keico_username.".txt")){
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbemplista_excel.php','_blank')</script>";
	}
		
	if($_GET["action"]=="add"){	
		$query="SELECT * FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
		$query_sql="SELECT * FROM [tbempinfa] WHERE LEFT([empstsid], 1) <> '3'";		
		$mysql=sql_query($query, $query_sql);
		$num=sql_num_rows($mysql);
				
		if(($num + 1) > $maxdata):
			echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";
		else:	
			clearCOOKIES();
			
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
		endif;
	}else if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
	}else if($_POST["Delete"]){
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["empid".$i];
				
				if(isset($_POST["chk".$i])){				
				}else{
					$_POST["chk".$i]="";
				}

				if($_POST["chk".$i] == "on"){
					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					/*$S="delete from `tbempinfa` where `empid`='$id'";
					echo "133=>".$S."<br/>";
					exit;*/
					
					$hasil=sql_query("delete from `tbempinfa` where `empid`='$id'");
					
					if ($hasil){ 
						$yes++;
						
						save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$id);
						$hasil=sql_query("delete from `tbemppersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Master Employee AND Master Personal", $id);	
						}
						
						@unlink($r["imagedir"]);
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
	}/*else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}*/
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Master Employee</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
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
/*$(document).ready( function () {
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
	
	$("#hris_search").val("<?php echo $hris_search;?>");
	$("#hris_search").trigger("keyup");
} );*/

$(document).ready(function() {
	var data = [];
	
	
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

							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);	
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);	
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);	
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//

							$FROM="`tbempinfa`";
						
							$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								
							$WHERE="((".$division.") AND (".$dept.")) ";
							$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							
							if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
							}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
							}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
							}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
							}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
							}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
							}

							if(empty($order)){
								$order="`tbempinfa`.`firstname`";
								$sort="ASC";
							}else{		
								switch ($order){		
									case "fullname":
										$order="`tbempinfa`.`firstname`";
										$sort=$sort;
										break;
										
									case "empid" :
										$order="`tbempinfa`.`empid`";
										$sort=$sort;
										break;
										
									case "positionid" :
										$order="`tbempinfa`.`positionid`";
										$sort=$sort;
										break;

									case "division" :
										$order="`tbempinfa`.`divisionid`";
										$sort=$sort;
										break;
										
									case "dept" :
										$order="`tbempinfa`.`deptid`";
										$sort=$sort;
										break;
										
									case "companyid":
										$order="`tbempinfa`.`companyid`";
										$sort=$sort;
										break;			
								}
							}
						
							$now=date("Y-m-d");
							$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
							//list($c, $a, $b)=explode("-", $now);
							//$dtakhir=date("Y-m-d", mktime(0, 0, 0, $a-1, 1 , $c));
							//$WHERE.=" and (`resigndate`>'$dtakhir' OR `resigndate`='')";
							//$WHERE.=" and `empstsid` <>'3,Not Active'";
						
							$query="select `empid`, `NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
									As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
									SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
									SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`,`hiredate` ,`pointofdate`  			
									from ".$FROM." where ".$WHERE;
							$query=$query." ORDER BY `empcatid`,`divisionid`,`deptid`,`empstsid`,`firstname`";
							// echo $query;
							$Q=sql_query($query);
							$i=0;
						
							while($key=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
								
								if($key['empactive']=="Not Active"){
									$bgColor="Style='color:red;'";
								}else{
									$bgColor="";
								}
								$imgavai="";
								if(file_exists("image/picture/employee/".$D['empid'].".jpg")){
									$imgavai= "Available";
								}else{
									$imgavai= "Not Available";
								}
	?>
	// for ( var i=0 ; i<50000 ; i++ ) {
            data.push( [ "<input type='checkbox' name='chk<?php echo $i;?>' id='active_p(<?php echo $i;?>)'  onClick='inptotext(this.id);' value='<?php echo $key['empid'];?>'/> <input type='textbox' name='empid<?php echo $i;?>' id='empid_up<?php echo $i;?>' value='<?php echo $key['empid'];?>' style='display:none;'/> <a href='?menu=tbpaylistothertranska.php&action=edit&id=<?php echo $key['letternum'];?>&empid=<?php echo $key['empid'];?>&dateprocess=<?php echo $key['dateprocess'];?>'><img src='image/edit.gif' width='20'></a>", <?php echo $key['empid'];?>, "<?php echo $key['NIK'];?>","<?php echo $key['fullname'];?>","<?php echo $key['divisionid'];?>","<?php echo $key['deptid'];?>","<?php echo $key['positionid'];?>","<?php echo $key['empcatid'];?>","<?php echo $key['empstsid'];?>","<?php echo $key['empactive'];?>","<?php echo $key['pointofdate'];?>","<?php echo $key['hiredate'];?>","<?php echo $imgavai;?>" ] );
     // }
	 <?php
		}
	 ?>

         
        $('#example').DataTable( {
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
		},
            data:           data,
            deferRender:    true,
            scrollY:        200,
            scrollCollapse: true,
            scroller:       true
        } );

    
} );
				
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

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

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
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data List</div>
	<?php 
	if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";
	?>
	<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&page=1">
		<div class="modal-body">
					<table id="example" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th align="center" style="width:80px">
									<strong>Action</strong>
								</th>
								<th align="center">
									<strong>USER ID</strong>
								</th>
								<th  align="center">
									<strong>NIK</strong>
								</th>
								<th align="center">
									<strong>Full name</strong>
								</th>
								<th align="center">
									<strong>division</strong>
								</th>
								<th align="center">
									<strong>department</strong>
								</th>
								<th align="center">
									<strong>position</strong>
								</th>
								<th  align="center">
									<strong>Category</strong>
								</th>
								<th align="center" >
									<strong>status</strong>
								</th>
								<th align="center">
									<strong>active</strong>
								</th>
								<th align="center" style="width:100px">
									<strong>Join Date</strong>
								</th>
								<th  align="center" style="width:100px">
									<strong>Active Date</strong>
								</th>
								<th  align="center" >
									<strong>Foto</strong>
								</th>
							</tr>
						</thead>
						<tbody>
							<?php	
							/*if(!isset($viewempstf)){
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

							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);	
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);	
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);	
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//

							$FROM="`tbempinfa`";
						
							$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								
							$WHERE="((".$division.") AND (".$dept.")) ";
							$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							
							if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
							}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
							}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
								$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
							}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
							}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
							}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
								$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
							}

							if(empty($order)){
								$order="`tbempinfa`.`firstname`";
								$sort="ASC";
							}else{		
								switch ($order){		
									case "fullname":
										$order="`tbempinfa`.`firstname`";
										$sort=$sort;
										break;
										
									case "empid" :
										$order="`tbempinfa`.`empid`";
										$sort=$sort;
										break;
										
									case "positionid" :
										$order="`tbempinfa`.`positionid`";
										$sort=$sort;
										break;

									case "division" :
										$order="`tbempinfa`.`divisionid`";
										$sort=$sort;
										break;
										
									case "dept" :
										$order="`tbempinfa`.`deptid`";
										$sort=$sort;
										break;
										
									case "companyid":
										$order="`tbempinfa`.`companyid`";
										$sort=$sort;
										break;			
								}
							}
						
							$now=date("Y-m-d");
							$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
							//list($c, $a, $b)=explode("-", $now);
							//$dtakhir=date("Y-m-d", mktime(0, 0, 0, $a-1, 1 , $c));
							//$WHERE.=" and (`resigndate`>'$dtakhir' OR `resigndate`='')";
							//$WHERE.=" and `empstsid` <>'3,Not Active'";
						
							$query="select `empid`, `NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
									As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
									SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
									SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`,`hiredate` ,`pointofdate`  			
									from ".$FROM." where ".$WHERE;
							$query=$query." ORDER BY `empcatid`,`divisionid`,`deptid`,`empstsid`,`firstname`";
							// echo $query;
							$Q=sql_query($query);
							$i=0;
						
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
								
								if($D['empactive']=="Not Active"){
									$bgColor="Style='color:red;'";
								}else{
									$bgColor="";
								}
								
								//echo $query;
								
								/*$listview=new listview();
								$listview->query($query);
								$listview->keylist("empid");
								$listview->actionlist(true, true, true);
								$listview->sortlist($order . " " . $sort);
								$listview->captionlist("userid,nik, full name,division, department,position,Category,status,active");
								$listview->print_list();*/
								?>
								<!--<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>"/>
										<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
										<a href="?menu=tbemplista.php&action=edit&id=<?php echo $D['empid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['fullname'];//
										?>
									</td>
									<td width="150" align="left" style="<?php echo $border1;?>">
										<?php
											echo $D['divisionid'];
										?>
									</td>
									<td width="150" align="left" style="<?php echo $border1;?>">
										<?php
											echo $D['deptid'];
										?>
									</td>
									<td width="100" align="left" style="<?php echo $border2;?>">
										<?php
											echo $D['positionid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['empcatid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										
											<?php
												echo $D['empstsid'];
											?>
										
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $D['empactive'];
											?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $D['pointofdate'];
											?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['hiredate'];
										?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
											//echo "image/picture/employee/".$D['empid'].".jpg"."<br/>";
											if(file_exists("image/picture/employee/".$D['empid'].".jpg")){
												echo "Available";
											}else{
												echo "Not Available";
											}
										?>
									</td>
								</tr>
								<?php
							//}
							?>
						</tbody>
						<tfoot>
							<tr bgcolor="#F3F3F3">
								<th width="50" height="30" align="center" style="<?php echo $border1;?>">
									<strong>Action</strong>
								</th>
								
								<th width="50" align="center" style="<?php echo $border1;?>">
									USER ID
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>NIK</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Full name</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>division</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>department</strong>
								</th>
								<th width="100" align="center" style="<?php echo $border2;?>">
									<strong>position</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Category</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>status</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>active</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Join Date</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Active Date</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Foto</strong>
								</th>
							</tr>
						</tfoot>
						<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
						</tbody>
						<tfoot>
							<tr bgcolor="#F3F3F3">
								<th >
									<strong>Action</strong>
								</th>
								
								<th >
									USER ID
								</th>
								<th >
									<strong>NIK</strong>
								</th>
								<th style="width:10px;">
									<strong>Full name</strong>
								</th>
								<th >
									<strong>division</strong>
								</th>
								<th >
									<strong>department</strong>
								</th>
								<th >
									<strong>position</strong>
								</th>
								<th >
									<strong>Category</strong>
								</th>
								<th >
									<strong>status</strong>
								</th>
								<th>
									<strong>active</strong>
								</th>
								<th >
									<strong>Join Date</strong>
								</th>
								<th>
									<strong>Active Date</strong>
								</th>
								<th >
									<strong>Foto</strong>
								</th>
							</tr>
						</tfoot>
						<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</table>
				
		<table>
			<tr>
				<td>
					<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				</td>
				<td>
					<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='employee.php?menu=tbemplista.php&&action=add'">	
				</td>
				<td>
					<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
				</td>
				<td>
					<input type="submit" name="Export" style="float:left;" id="Export" value="Export to Excel" class="button_other">	
				</td>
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
		<?php
		if(!isset($msg)){
			$msg="";
		}
	
		if($msg != ""){
		?>
			<style>
				.close{
					position: absolute; 
					top: 18px; 
					left: 95%; 
					border-radius: 50%; 
					-moz-border-radius: 50%; 
					-webkit-border-radius: 50%; 
					-khtml-border-radius: 50%; 
					border: 1px solid #e3e3e3;
					padding: 2px 7px 3px; 
					font-size: 16px; 
					font-family: arial; 
					background: #e5e5e5; 
					color: #fff;	
				}

				.close:hover{
					background: #c3c3c3; 
					color: #fff;	
					cursor: pointer;
				}

				.boxErr{
					resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
				}

				.boxMark{
					display: block; 
					opacity: 0.75; 
					height: 100%; 
					width: 100%; 
					position: absolute; 
					top: 0; 
					left: 0; 
					background: #fff;
				}

				.boxDialog{
					display: block; 
					height: 350px; 
					width: 700px; 
					position: absolute; 
					top: 50px; 
					left: 20%; 
					background: #fff; 
					border: 2px double #e3e3e3; 
					box-shadow: 7px 7px 4px #888888;
					-moz-box-shadow: 7px 7px 4px #888888;
					-webkit-box-shadow: 7px 7px 4px #888888;
					-khtml-box-shadow: 7px 7px 4px #888888;
					border-radius: 10px; 
					-moz-border-radius: 10px; 
					-webkit-border-radius: 10px; 
					-khtml-border-radius: 10px; 
					padding: 5px 20px;
				}
			</style>
			<div class="boxMark"></div>
			<div class="boxDialog">
				<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
				<div class="boxErr"><?php 
				if(isset($msgErr)){	
				}else{
					$msgErr="";
				}
				
				echo $msgErr; ?></div>
				<div class="close" style="">x</div>
			</div>
			<script>
				$(document).ready(function(e) {
					$(".close, .boxMark").click(function(){
						closeMeDialog();
					});
				});

				function closeMeDialog(){
					$(".boxMark").fadeOut("slow");
					$(".boxDialog").fadeOut("slow");
				}
			</script>
<?php } ?>
</div>
</form>
</body>
</html>
