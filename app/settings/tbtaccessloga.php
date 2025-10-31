
<?php
	//error_reporting(0);
	set_time_limit(0);
	
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbtaccessloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Access Log";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$myFile = "setting/tbt.dat";
	
	if ($_POST["save"]){
		$choice	=	$_POST["choice"];
		$fh 	= 	@fopen($myFile, 'w');
		$data 	= 	@fwrite($fh, $choice);
		@fclose($fh);	
	}
	
	$datepicker	=	$_POST["datepicker"];
	$datepicker2=	$_POST["datepicker2"];
	$datepicker3=	$_POST["datepicker3"];
	
	if ($_POST["export"]){
		echo "<script>window.open('app/settings/tbtaccesslogexporta.php?date1=$datepicker2&date2=$datepicker3', '_blank');</script>";
	}else if ($_POST["restart"]){
		exec("C:\\xampp\htdocs\hrms_emi\setting\shellService.exe");
		exec('Taskkill /IM KeicoHRMS.exe /F');
	}else if($_POST['repair']){
		$S="REPAIR TABLE `tbarawdata`";
		sql_query($S);
		echo "<script type='text/javascript'>alert('Repair Success!');</script>";
	}else if ($_POST["get"]){
		$dt=str_replace("-", "", $_POST["datepicker"]);
		
		$myfile="rd/".$dt.".dat";
		$thisline=0;
		
		if (file_exists($myfile)){			
			$fh 		= @fopen($myfile, 'r');
			$thefile 	= @fread($fh, @filesize($myfile));
			@fclose($fh);
				
			if(!empty($thefile)){
				$thislines	=	@explode("\n", $thefile);		
				$thisline	=	count($thislines);
			}		
		} 
		
		for ($i=0; $i < $thisline; $i++){
			if(!empty($thislines[$i])){
				$row	=	@explode(",", $thislines[$i]);
				$no		=	$row[0];
				$no		=	substr("0000000", 0, 7 - strlen($no)).$no;
				$id		=	$row[1];
				$fk		=	$row[2];
				$dt		=	$row[3];
				$time	=	$row[4];
				$mode	=	$row[5];
					
				// Pencarian user ID untuk mendapatkan No Induk Karyawan 
				$thisquery		=	"select * from `tbempinfa` where `userid` = '$id'";
				$thismysql		=	sql_query($thisquery);
				$thisexe		=	sql_fetch_array($thismysql,MYSQLI_ASSOC);
				if($thisexe) $id	=	$thisexe['empid'];
					
				$thisquery		=	"delete from `tbarawdata` where `datet` = '$dt' and `time`='$time' and `empid`='$id'";
				sql_query($thisquery);
					
				// Memasukan data dari mesin kedalam database
				$thisquery="insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, 
							`mode`, `proc`, `updateid`, `username`, `approved`, `notapproved`, `acc`) values ('$id', 
							'$dt', '$time', '$fk', '0', '$no', 'E104', '$mode', '0', '$now', '$keico_username', 'c', 
							'u', 'System')";
				
				sql_query($thisquery);
			}
		}
		
		if ($datepicker==date("Y-m-d")) $_SESSION["linesrows"]=$thisline - 1;
		
		$datepicker	=	$_POST["datepicker"];
	}
	
	if(!file_exists($myFile)){
		$fh 	= @fopen($myFile, 'w');
		$data 	= @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh 	= @fopen($myFile, 'r');
	$text 	= fread($fh, filesize($myFile));
	@fclose($fh);	
	
	if($text!="1"){ $ya1="checked"; $ya2=""; } else { $ya1=""; $ya2="checked"; }
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	$mytext	=	"setting/setip.dat";
	
	getFileTextStatus();
	
	if (strtolower($_GET["action"]) == "viewemployee"){
		setMyCookies("empidemp", $_GET["id"]);
		
		header("location:employee.php?menu=tbempinfa.php");
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");//
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtaccessloga.php");
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
	if(intval($_GET["page"])>0){
		$page	=	intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order	=	strtolower($_GET["order"]);
		
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order	=	getMyCookies("order");
		$sort	=	getMyCookies("sort");
	}
		
	if($_POST["go"]){
		$tfind	=	$_POST["tfind"];
		$order	=	"";
		$sort	=	"";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	if ($_POST["get_backup"]){ //LOG-20161124A
		$datepicker_from	=	$_POST['datepicker4'];
		$datepicker_to		=	$_POST['datepicker5'];
		$fromMachine		=	$_POST['fromMachine'];
		$dir    			= 	'RD/Backup_GLOG/';
		$files1 			=	scandir($dir);
		
		for($count_arr=0;$count_arr<=count($files1);$count_arr++){
			$nm_file=$files1[$count_arr];
			echo $nm_file."<br/>";
			list($gLOG,$noMchn,$dtatime)=explode("_",$nm_file);
			
			if(strlen($fromMachine)==1){
				$fromMachine	=	"00".$fromMachine;
			}elseif(strlen($fromMachine)==2){
				$fromMachine	=	"0".$fromMachine;
			}else{
				$fromMachine	=	$fromMachine;
			}
			
			$dtatime_new		=	"20".substr($dtatime,4,2)."-".substr($dtatime,2,2)."-".substr($dtatime,0,2);
			// echo "Dtatime_new =>".$dtatime_new."<br/>";
			// echo "Datepicker from =>".$datepicker_from."<br/>";
			// echo "Datepicker to =>".$datepicker_to."<br/>";
			if($dtatime_new>=$datepicker_from && $dtatime_new <= $datepicker_to){
				// echo "Masuk  Sini";
				if($noMchn==$fromMachine){
					$NAMA_FILE	=	$files1[$count_arr];
					$myfile		=	"RD/Backup_GLOG/".$NAMA_FILE;
					$thisline	=	0;
					
					if (file_exists($myfile)){	//
						$fh 	 =	@fopen($myfile, 'r');
						$thefile = @fread($fh, @filesize($myfile));
						@fclose($fh);
							
						if(!empty($thefile)){
							$thislines	=	@explode("\n", $thefile);		
							$thisline	=	count($thislines);
						}		
					}
		
					for ($i=0; $i < $thisline; $i++){
						if(!empty($thislines[$i])){
							$row	=	preg_split("/[\t]/", $thislines[$i]);
							$id		=	$row[1];
							$acess	=	$row[3];
							$mode	=	$row[4];
							$fk		=	$row[6];
							$dtTime	=	$row[8];
							
							$dtTime_e		=	explode(" ",$dtTime);
							$dt				=	$dtTime_e[0];
							$time			=	$dtTime_e[1];
							$now			=	date(Y-m-d);
							$keico_username	=	getMyCookies("keico_username");
							$no				=	substr("0000000", 0, 7 - strlen($Nopid[1])).$Nopid[1];
							
							if($acess=="1"){ 
								// Pencarian user ID untuk mendapatkan No Induk Karyawan
								$thisquery	=	"select * from `tbempinfa` where `userid` = '$id'";
								$thismysql	=	sql_query($thisquery);
								$thisexe	=	sql_fetch_array($thismysql,MYSQLI_ASSOC);
								if($thisexe) $id=$thisexe['empid'];
									
								$thisquery	=	"delete from `tbarawdata` where `datet` = '$dt' and `time`='$time' and `empid`='$id'";
								sql_query($thisquery);
								
								// Memasukan data dari mesin kedalam database
								$thisquery	=	"insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, ";
								$thisquery.=	"`mode`, `proc`, `updateid`, `username`, `approved`, `approved2`, `approve3`) values ('$id', '$dt', '$time', '$fk', ";
								$thisquery.=	"'0', '$no', 'E104', '$mode', '0', '$now', '$keico_username', 'c', 'c', 'c')";
								// echo $thisquery."<br/>";
								sql_query($thisquery);
							}
						}
					}
				}
			}
		}
		// exit;
		if ($datepicker==date("Y-m-d")) $_SESSION["linesrows"]=$thisline - 1;
		echo  "<script type='text/javascript'>alert('Process Success');</script>";
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidemp");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	function getFileTextStatus(){	
		global $thisrowtext;global $mytext;
		
		if (file_exists($mytext)){
			$lines		=	array();
			$myrows		=	array();
			
			$fh 		= 	@fopen($mytext, 'r');
			$theData	= 	@fread($fh, @filesize($mytext));
			@fclose($fh);
			$max		=	0;
			
			if(!empty($theData)){
				$lines	=	@explode("\n", $theData);
				
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[0])){
						$max++;
						$myrows[$i]			=	@explode(",", $lines[$i]);
						$thisrowtext[$max]	=	substr("0000000", 0, 7 - strlen($myrows[$i][0])).$myrows[$i][0].",".$myrows[$i][4];
					}
				}
			}		
		}
	}
	
	if($_POST['Export']){
		//echo "293 ".$txtContent."<br>";exit;
		$txtContent=$_POST['txtContent'];
		if(!file_exists("empid_export_accesslg_".$keico_username.".txt")){
			$fh = fopen("empid_export_accesslg_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_export_accesslg_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		//echo "302 ".$txtContent."<br>";exit;
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbtaccessloga_excell.php','_blank')</script>";
	}
	if($_POST['Export2']){
		//echo "302 ".$txtContent."<br>";exit;
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbtaccessloga_excell2.php&dt1=$datepicker&dt2=$datepicker2','_blank')</script>";
	}
	if ($_GET["action"] == "change"){
		// echo "masuk sini";
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fstatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
	if(empty($datepicker3)) $datepicker3=date("Y-m-d");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Table -> Access Log</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<style type="text/css">
			img{border:0;}
			.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
			
			.title{
				font-family:Georgia, "Times New Roman", Times, serif;
				font-size:11px;
				font-weight:bold;
				color:#930;
				text-decoration:underline;
				line-height:25px;
			}
		</style>
		<script language="javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
				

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

			});
	
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				return showWait();
			}
	
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				wait.visibility="visible";
				wait.top="75px";
				content.visibility="hidden";
			}
	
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
	
			function cekSelected(){
				h=0;
				i=0;
				j=parseInt(document.getElementById("num").value);
				
				for (i=1;i<=j;i++){
					if(document.getElementById("chk"+i).checked == true){
						h=1;
						if(confirm("Are your sure for delete selected records..?!")){
							document.forms["frmAccLog"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&action=delete'; document.forms["frmAccLog"].submit();
						}else{
							break;
						}
					}
				}
				
				if(h==0){alert ("No Records selected for delete..");}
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
							//alert(CHK2);
							// $('#'+varObj+"("+i+")").trigger('click');

						}
					}
					var ty = 1;
				}

			}

			function uncheckAll(varObj, varCount) {
				var myclassname="ckbox";
				var count = $('.' + myclassname).length;
				$('#txtContent').val('');
				$('.' + myclassname).attr('checked', false);
				/*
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
				*/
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
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Data List Access Log</div>
	<?php 
	if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";
	?>
	<form name="frmAccLog" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&&action=change" enctype="multipart/form-data">
		<div class="quest">
			<strong>Filter By Date : </strong>
			<?php //echo "240 ".$datepicker."<br/>";//exit;?>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" ><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
			- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
			<input type="text" name="txtSearch" value="<?php echo $_POST['txtSearch'];?>"/><input type="submit" value="Search" name="btnsearch"/>
		</div>
		<br />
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
									<strong>USER ID</strong>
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
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Category</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Date</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Time</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>FK</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Mode</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>NID</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Update</strong>
								</th>
							</tr>
						</thead>
						<tbody>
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

							$FROM="`tbempinfa` INNER JOIN `tbarawdata` on `tbempinfa`.`empid` = `tbarawdata`.`empid` ";
						
							$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								
							//$WHERE="((".$division.") AND (".$dept.")) ";
							$WHERE.=" (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
							$WHERE.="`tbempinfa`.`empcatid` LIKE '%$tfind%' OR `tbarawdata`.`datet` LIKE '%$tfind%' OR ";
							$WHERE.="`tbarawdata`.`nodeid` LIKE '%$tfind%')";
							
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
										
									case "division" :
										$order="`tbempinfa`.`divisionid`";
										$sort=$sort;
										break;
										
									case "dept" :
										$order="`tbempinfa`.`deptid`";
										$sort=$sort;
										break;
										
								}
							}
						
							$now=date("Y-m-d");
							//$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
							
							
							if($_POST['btnsearch']){
								
								$WHERE.=" and ((`tbempinfa`.`firstname` like '%".$_POST['txtSearch']."%') OR (`tbempinfa`.`midname` like '%".$_POST['txtSearch']."%') OR (`tbempinfa`.`lastname` like '%".$_POST['txtSearch']."%'))";
								// $WHERE.=" and ((`tbarawdata`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
								$WHERE.=" and ((`tbarawdata`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
							}ELSE{
								$WHERE.=" and ((`tbarawdata`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
							}
							
							// echo $WHERE;
							// exit;
						
							$query="select `tbempinfa`.`empid`, `tbempinfa`.`NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
									As `fullname`, SUBSTRING(`tbempinfa`.`divisionid`, INSTR(`tbempinfa`.`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`tbempinfa`.`deptid`, INSTR(`tbempinfa`.`deptid`, ',') + 1) as `deptid`, 
									SUBSTRING(`tbempinfa`.`positionid`, INSTR(`tbempinfa`.`positionid`,',') + 1) as `positionid`,  SUBSTRING(`tbempinfa`.`empcatid`, INSTR(`tbempinfa`.`empcatid`,',') + 1) as `empcatid`,  
									SUBSTRING(`tbempinfa`.`empstsid`, INSTR(`tbempinfa`.`empstsid`,',') + 1) as `empstsid`,`empactive`,`tbarawdata`.`datet` ,`tbarawdata`.`time`,  			
									`tbarawdata`.`fk` ,`tbarawdata`.`nodeid`,`tbarawdata`.`mode` ,`tbarawdata`.`updateid`,`tbarawdata`.`username`
									from ".$FROM." where ".$WHERE;
							$query=$query." ORDER BY `tbarawdata`.`datet` desc, `tbarawdata`.`time` desc";
							// echo $query;
							$Q=sql_query($query);
							$i=0;
						
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
								
								$mode=$D['mode'];
								switch ($mode) {
									case 0:
										$mode	=	"by CD2";
										break;
									case 1:
										$mode	=	"by ID";
										break;
									case 2:
										$mode	=	"by CD";
										break;
									case 3:
										$mode	=	"by ID&CD";
										break;
									case 4:
										$mode	=	"by FP";
										break;
									case 5:
										$mode	=	"by ID&FP";
										break;
									case 6:
										$mode	=	"by CD&FP";
										break;
									case 7:
										$mode	=	"by ID&CD&FP";
										break;
									case 8:
										$mode	=	"Access by Limit Time";
										break;
									case 9:
										$mode	=	"Anti pass back";
										break;
									case 10:
										$mode	=	"Time Zone";
										break;
									case 11:
										$mode	=	"Area";
										break;
								}
								
								//echo $query;
								
								?>
								<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" 
										id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" 
										value="<?php echo $D['empid']."v".$D['datet']."v".$D['time']."v".$D['fk']."v".$mode."v".$D['nodeid']."v".$D['updateid']."v".$D['username'];?>"/>
										<input type="textbox" style="display:none;" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" 
										value="<?php echo $D['empid']."v".$D['datet']."v".$D['time']."v".$D['fk']."v".$mode."v".$D['nodeid']."v".$D['updateid']."v".$D['username'];?>"/>
										<!--
										<a href="?menu=tbtaccessloga.php&action=edit&id=<?php echo $D['empid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
										-->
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
											echo $D['empcatid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['datet'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										
											<?php
												echo $D['time'];
											?>
										
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $D['fk'];
											?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $mode;
											?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['nodeid'];
										?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['updateid'];
										?>
									</td>
								</tr>
								<?php
							}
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
									<strong>Category</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Date</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Time</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>FK</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Mode</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>NID</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Update</strong>
								</th>
							</tr>
						</tfoot>
						<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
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
					<div onClick="checkAll('active_p', '50000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>
				</td>
				<td>
					<div onClick="uncheckAll('active_p', '50000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
				</td>
				<td></td>
				<td>
					<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				</td>
				<td>
					<input type="hidden" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtaccessloga.php'" class="button_delete">
				</td>
				<td></td>
				<td>
					<input type="submit" name="Export" style="float:left;" id="Export" value="Export to Excel by Cheklist" class="button_other">	
				</td>
				<td></td>
				<td>
					<input type="submit" name="Export2" style="float:left;" id="Export2" value="Export to Excel All" class="button_other">	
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
</form>
</html>
