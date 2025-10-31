
<?php
	include "function_file/function_getsys.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	
	error_reporting(0);
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys 

	$valuemenu="tbemplisttransfera.php";	
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Transfer";
		
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$keico_empid=getMyCookies("keico_empid");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	if(!isset($_GET['ntf'])){
		$_GET['ntf']="";
	}
	if(!isset($_GET['ktg'])){
		$_GET['ktg']="";
	}
	
	$fstatus=$_GET['ntf']; //buat dapet status pending,approval
	if ($fsatus=="") {
		$fstatus="Pending";
	}
	$kategori=$_GET['ktg']; //buat dapet status mutasi,promosi, atau rotasi
	
	$arrkategori[1]="All";
	$arrkategori[2]="Mutation";
	$arrkategori[3]="Rotation";
	$arrkategori[4]="Demotion";
	$arrkategori[5]="Promotion - Mutation";
		
	if($_GET["action"]=="add"){	
		setMyCookies("empidcookies", "");
		setMyCookies("datetrancookies", "");
		setMyCookies("typetrancookies", "");
		clearCOOKIES();
		echo "<script language='javascript'>window.location='".$uri."?menu=tbemptransfera.php';</script>";
	}

	if(!isset($_GET["page"])){
		$_GET["page"]="";
	}
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
		
		$kategori=getMyCookies("ktg");
		$fstatus=getMyCookies("ntf");
	}	
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		$kategori=getMyCookies("ktg");
		$fstatus=getMyCookies("ntf");
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();				
		header("location:".$uri."?menu=tbemptransfera.php");
		
	}else if($_GET["action"]=="edit"){
		//echo "87 ".$notransfer."<br/>";exit;
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("datetrancookies", $_GET["datetran"]);
		setMyCookies("typetrancookies", $_GET["typetran"]);
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php&action=edit'</script>";
	
	}else if(($_GET["action"]=="delete") || ($_POST['Delete'])){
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
				
				// if($_POST["chk".$i] == "on"){					
					$query="SELECT * FROM `tbemptransfera` where `notransfer`='$id'";					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
										
					if($r['approved']=="" || strtolower($r['approved'])=="u"){						
						$hasil=sql_query("delete from `tbemptransfera` where `notransfer`='$id'");
						
						if ($hasil){ 
							$yes++;						
							Log_User("Delete", $hal, $id);	
						}else{
							$no++;
						}
					}else{
						$no++;
						echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
					}
				// }
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}
		
	}else if(($_GET["action"]=="Approve") || ($_POST['Approve'])){ 
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;$now=date('Y-m-d');	
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){	
				$id=$txtContent[$i];	
				
				// if($_POST["chk".$i] == "on"){
					//cek date active transfer sebelumnya, jika lebih kecil atau =, maka approve, 
					//ganti date active = date approved.
					//jika date active lebih besar dari date active jgn rubah jadi date approve.
					//simpan ke history.
					// jika date active= date approve = date sekarang, langsung update ke tbempinfa.
							
					$sql = sql_query("select * from `tbemptransfera` where `notransfer` = '$id'");
					$ada = sql_fetch_array($sql,MYSQLI_ASSOC);
					if($ada['approved']=="" || strtolower($ada['approved'])=="u"){
						$type = $ada['type_transfer'];
						$companyid = $ada['new_companyid'];
						$divisionid = $ada['new_divisionid'];
						$deptid = $ada['new_deptid'];
						$positionid = $ada['new_positionid'];
						$empid = $ada['empid'];
						$spv=$ada['new_spv'];
						$empstsid=$ada['new_empstsid'];
						$empcatid=$ada['new_empcatid'];
						$empactive=$ada['new_empactive'];
						$reason=$ada['reason'];
						$dateactive=$ada['date_active'];
						if ($dateactive<=$now){
							$dateactive=$now;
						}
						$emp = sql_query("select * from `tbempinfa` where `empid` = '$empid'");
						$empx = sql_fetch_array($emp,MYSQLI_ASSOC);
						$old_companyid = $empx['companyid'];
						$old_divisionid = $empx['divisionid'];
						$old_deptid = $empx['deptid'];
						$old_positionid = $empx['positionid'];
						$old_spv=$empx['supervisor'];
						$old_empstsid=$empx['empstsid'];
						$old_empcatid=$empx['empcatid'];
						$old_empactive=$empx['empactive'];
						
						$S_pro="UPDATE `tbemptransfera` SET `date_active`='$dateactive',`approved`='c', `date_acc`='$now', `acc_name`='".getMyCookies("keico_username")."' where `notransfer` = '$id'";
						$Q_pro=sql_query($S_pro);
					
						if ($Q_pro){ 														
							$yes++;						
							Log_User("Approve", $hal, $id);	
						}else{$no++;}
						
						echo "<script type='text/javascript'>alert('Approved Process Success');</script>";
						
						//simpan ke history yg lama dan yg baru
						$str="select * from `tbemptransferahis` where `notransfer`='$id'";			
						$cek=sql_query($str);
						$data=sql_fetch_array($cek, MYSQLI_ASSOC);
						
						if (!empty($data)){
							//update lama
							$str="UPDATE `tbemptransferahis` SET datet_transfer='$dateactive',type_transfer='$type',
							old_companyid='$old_companyid',old_divisionid='$old_divisionid',old_deptid='$old_deptid',
							old_positionid='$old_positionid',old_empstsid='$old_empstsid',old_empcatid='$old_empcatid',
							old_empactive='$old_empactive',
							old_spv='$old_spv',new_companyid='$company',new_divisionid='$divisionid',new_deptid='$deptid',
							new_positionid='$positionid',new_empstsid='$empstsid',new_empcatid='$empcatid',
							new_empactive='$empactive',new_spv='$spv',reason='$reason',updated='".date('Y-m-d')."',
							username='$keico_username'";
							$str.=" WHERE `notransfer`='$id'";	
							
							//echo $str;exit;
							$hasil=sql_query($str);
						}else{
							//insert baru
							$str="INSERT INTO `tbemptransferahis`(empid,notransfer,datet_transfer,type_transfer,
							old_companyid,old_divisionid,old_deptid,old_positionid,old_empstsid,old_empcatid,
							old_empactive,old_spv,new_companyid,new_divisionid,new_deptid,new_positionid,new_empstsid,
							new_empcatid,new_empactive,new_spv,reason,updated,username) values ('$empid','$id','$dateactive',
							'$type','$old_companyid','$old_divisionid','$old_deptid','$old_positionid','$old_empstsid',
							'$old_empcatid','$old_empactive','$old_spv','$company','$divisionid','$deptid','$positionid',
							'$empstsid','$empcatid','$empactive','$spv','$reason','".date('Y-m-d')."','$keico_username')";
							
							//echo $str;exit;
							$hasil=sql_query($str);
						}		

						if ($dateactive<=$now){
							$S_emp="UPDATE `tbempinfa` SET companyid='$company',divisionid='$divisionid',deptid='$deptid',
							positionid='$positionid',empstsid='$empstsid',empcatid='$empcatid',
							empactive='$empactive',supervisor='$spv',updated='".date('Y-m-d')."',
							username='$keico_username'";
							$S_emp.=" WHERE `empid`='$empid'";
							//echo $S_emp;exit;
							$Q_emp=sql_query($S_emp);

							$S_tro="UPDATE `tbemptransfera` SET `setx`='1',`date_acc`='$now', `acc_name`='".getMyCookies("keico_username")."' where `notransfer` = '$id'";
							$Q_tro=sql_query($S_tro);
							$S_trox="UPDATE `tbemptransferahis` SET `setx`='1',`date_acc`='$now', `acc_name`='".getMyCookies("keico_username")."' where `notransfer` = '$id'";
							$Q_trox=sql_query($S_trox);
						}
							
					}else{
						$no++;
						echo "<script type='text/javascript'>alert('Action Fail! Data $id has been approved');</script>";
					}					
				// }
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $no records fail..";
		}else{
			$msg="You don't have access to Approve data..";	
		}
		
	}else if(($_GET["action"]=="Pending") || ($_POST['Pending'])){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id=$txtContent[$i];
				
				// if($_POST["chk".$i] == "on"){
					//ubah status approved jadi pending					
					//cek jika tgl active sudah update maka pending tidak boleh, kasih notif
					
					$sql = sql_query("select * from `tbemptransfera` where `notransfer` = '$id'");
					$ada = sql_fetch_array($sql,MYSQLI_ASSOC);
					if((strtolower($ada['approved'])=="c") && ($ada['setx']=="")){
						
						$hasil=sql_query("update `tbemptransfera` set `approved`='u', `date_acc`='$now', `acc_name`='".getMyCookies("keico_username")."' where `notransfer`='$id'");

						if ($hasil){ 
							$yes++;						
							Log_User("Pending", $hal, $id);	
						}else{$no++;}
						
						echo "<script type='text/javascript'>alert('Pending Process Success');</script>";
						
					}else{
						$no++;
						echo "<script type='text/javascript'>alert('Action Fail! Data $id has been approved And Update');</script>";
					}
				// }
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Pending $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Pending $no records fail..";
		}else{
			$msg="You don't have access to Pending data..";	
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
	
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$kategori=getMyCookies("tfindtas_kategori");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}

	if ($_GET["action"] == "change"){
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fstatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$kategori=$_POST['kategori'];
		setMyCookies("tfindtas_kategori",$kategori);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		clearMyCookies("notransfercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}

	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<title>Employee -> Employee Transfer List</title>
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
					$( "#datepicker" ).datepicker({ 
						changeYear:true,                        
						changeMonth:true,
						dateFormat: 'yy-mm-dd'
					});
					$( "#datepicker2" ).datepicker({ 
						changeYear:true,                        
						changeMonth:true,
						dateFormat: 'yy-mm-dd'
					});
					$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
					$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
					
					$('#myTable').DataTable({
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
			</script>
			<link href="style/table.css" rel="stylesheet" type="text/css">
		</head>

		<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Transfera List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbemplisttransfera.php&&action=change" enctype="multipart/form-data">
	<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
	<div class="quest">
	Status : 
		<select name="fstatus" id="fstatus" onChange="myFRM.submit();">
			<?php
				$arrStatus=array(1=>"All","Pending","Approval");
				for ($i=1;$i<=count($arrStatus);$i++){				
					$ya=($arrStatus[$i]==$fstatus)?"selected":"";
					echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
				}
			?>
		</select>&nbsp;&nbsp;&nbsp;
		
		Kategori : 
		<select name="kategori" id="kategori" onChange="myFRM.submit();">
		
			<?php
				$arrKategori=array(1=>"All","Other","Promotion","Mutation","Rotation","Demotion","Promotion - Mutation");
				for ($i=1;$i<=count($arrKategori);$i++){				
					$ya=($arrKategori[$i]==$kategori)?"selected":"";
					echo "<option value='$arrKategori[$i]' $ya> $arrKategori[$i]</option>";  
				}
			?>
		</select>&nbsp;&nbsp;&nbsp;
		
		Periode:
		<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
		- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
		
	</div>
<br />
<?php
	}
?>	
		<table width="1350" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1350" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="25" height="30" align="center" style="<?php echo $border1;?>"><strong>Action</strong>		</th>
							
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>No Tranfer</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>UserID</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>NIK</strong></th>
							<th width="300" align="center" style="<?php echo $border1;?>"><strong>Full Name</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>Type</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>Date Active</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>New Division</strong></th>
							<th width="200" align="center" style="<?php echo $border1;?>"><strong>New Departement</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>New Position</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>New Status </strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>New Category </strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>New Active</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>Reason</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>Status</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>Update</strong></th>
							<th width="25" align="center" style="<?php echo $border1;?>"><strong>User</strong></th>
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

		$FROM="`tbemptransfera` INNER JOIN `tbempinfa` on `tbemptransfera`.`empid`=`tbempinfa`.`empid`";
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbemptransfera`.`new_divisionid` LIKE '%$tfind%' OR `tbemptransfera`.`new_deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbemptransfera`.`new_positionid` LIKE '%$tfind%' OR `tbemptransfera`.`new_empstsid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbemptransfera`.`new_empcatid` LIKE '%$tfind%')";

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

		if (strtolower($fstatus) == "approval"){
			$WHERE.=" AND (`tbemptransfera`.`approved`='c' OR `tbemptransfera`.`approved`='C') ";
		}else if (strtolower($fstatus) == "pending"){
			$WHERE.=" AND  (`tbemptransfera`.`approved`='' OR `tbemptransfera`.`approved` IS NULL OR `tbemptransfera`.`approved`='u')";
		}
		if (strtolower($kategori) == "promotion"){
			$WHERE.=" AND (`tbemptransfera`.`type_transfer`='Promotion') ";
		}else if (strtolower($kategori) == "mutation"){
			$WHERE.=" AND (`tbemptransfera`.`type_transfer`='Mutation') ";
		}else if (strtolower($kategori) == "rotation"){
			$WHERE.=" AND (`tbemptransfera`.`type_transfer`='Rotation') ";
		}else if (strtolower($kategori) == "demotion"){
			$WHERE.=" AND (`tbemptransfera`.`type_transfer`='Demotion') ";
		}else if (strtolower($kategori) == "promotion - mutation"){
			$WHERE.=" AND (`tbemptransfera`.`type_transfer`='Promotion - Mutation') ";
		}
		
		if(!($_GET['ntf'])){
			$WHERE.=" and (`tbemptransfera`.`date_active` between '".$datepicker."' and '".$datepicker2."')";
		}
		
	$now=date("Y-m-d");
	$WHERE.=" and (`tbempinfa`.`resigndate` >='$now' OR `tbempinfa`. `resigndate`='')";

  	$query="select `tbempinfa`.`empid`,`tbempinfa`.`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`tbemptransfera`.`new_divisionid`, INSTR(`tbemptransfera`.`new_divisionid`,',') + 1) as `divisionid`, 
			SUBSTRING(`tbemptransfera`.`new_deptid`, INSTR(`tbemptransfera`.`new_deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`tbemptransfera`.`new_positionid`, INSTR(`tbemptransfera`.`new_positionid`, ',') + 1) as `positionid`, 
			SUBSTRING(`tbemptransfera`.`new_empcatid`, INSTR(`tbemptransfera`.`new_empcatid`,',') + 1) as `empcatid`,
			SUBSTRING(`tbemptransfera`.`new_empstsid`, INSTR(`tbemptransfera`.`new_empstsid`,',') + 1) as `empstsid`,
			`tbemptransfera`.`new_empactive`,`tbemptransfera`.`notransfer`,`tbemptransfera`.`date_active`,`tbemptransfera`.`reason`,
			`tbemptransfera`.`type_transfer`,`tbemptransfera`.`approved`,`tbemptransfera`.`updated`,
			`tbemptransfera`.`date_acc`,`tbemptransfera`.`acc_name`,`tbemptransfera`.`username`
			from ".$FROM." where ".$WHERE." ORDER BY `tbemptransfera`.`date_active` DESC,divisionid,deptid,fullname";
					
			//echo "615 ".$kategori." ".$query."<br/>";
			$Q=sql_query($query);
			$i=0;
						
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$i++;
											
			?>
					<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['notransfer'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['notransfer'];?>" style="display:none;"/>
									
									<a href="?menu=tbemplisttransfera.php&action=edit&id=<?php echo $D['empid'];?>&datetran=<?php echo $D['date_active'];?>&typetran=<?php echo $D['type_transfer'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								
								<td width="25" align="left" style="<?php echo $border4;?>">
									<?php echo $D['notransfer'];?>
									<input type="hidden" name="notransfer<?php echo $i;?>" value="<?php echo $D['notransfer'];?>"/>
								</td>
								
								<td width="25" align="center" style="<?php echo $border4;?>"><?php echo $D['empid'];?></td>
								<td width="25" align="center" style="<?php echo $border4;?>"><?php echo $D['nik'];?></td>
								<td width="300" align="left" style="<?php echo $border1;?>"><?php echo $D['fullname'];?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['type_transfer'];?></td>
								<td width="25" align="center" style="<?php echo $border1;?>"><?php echo $D['date_active']; ?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['divisionid']; ?></td>
								<td width="200" align="left" style="<?php echo $border1;?>"><?php echo $D['deptid']; ?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['positionid']; ?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['empstsid']; ?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['empcatid'];?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['new_empactive'];?></td>
								<td width="25" align="left" style="<?php echo $border1;?>"><?php echo $D['reason'];?></td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php 	if (strtolower($D['approved'])== "u" || $D['approved']== ""){
												$sts="Pending";
											}else{
												$sts="Approved";
											}
											echo $sts;
									?>
								</td>
								<td width="15" align="center" style="<?php echo $border1;?>">
									<?php	if ($D['acc_name']== ""){
												echo $D['updated'];
											}else{
												echo $D['date_acc'];
											}										
									?>
								</td>
								<td width="15" align="left" style="<?php echo $border1;?>">
									<?php	if ($D['acc_name']== ""){
												echo $D['username'];
											}else{
												echo $D['acc_name'];
											}										
									?>
								</td>
							</tr>
						<?php	
						}
						
						?>
	</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/> <?php /*onClick="window.open('<?php echo $uri; ?>?menu=tbemplisttransfera.php&&action=add','_blank')" */?>
				<input type="button" class="button_add" name="btn_add" value="Add" onClick="window.location='<?php echo $uri; ?>?menu=tbemplisttransfera.php&&action=add'" >	
			</td>
			<td>
				<input type="submit" class="button_delete" name="Delete" value="Delete" id="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbemplisttransfera.php'" >
			</td>
			<?php
				if(getMyCookies("keico_username")<>"everyone"){
			?>
				<td>
					<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other" >
				</td>
				<td>
					<input type="submit" name="Reject" id="Reject" value="Reject" class="button_other" style="display:none">
				</td>
				<td>
					<input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">
				</td>
			<?php } ?>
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
