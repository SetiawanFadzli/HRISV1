
<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	require_once 'PHPWord.php';// memasukan library PHPWord

	//require "function_file/function_CekAccess.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q, MYSQLI_ASSOC)){
		$arremp[$d['empid']]=array("positionid"=>$d['positionid'],"divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"supervisor"=>$d['supervisor']);
	}
	
	$valuemenu="tbemplisttransfera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	
	$hal="Employee Transfer";
	
	// if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplisttransfera.php"); exit;}

	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	$arrtptransfer[1]="Promotion";
	$arrtptransfer[2]="Mutation";
	$arrtptransfer[3]="Rotation";
	$arrtptransfer[4]="Demotion";
	$arrtptransfer[5]="Promotion - Mutation";
	//$arrtptransfer[6]="NEW";
	//$arrtptransfer[7]="transfer";
	
	$tptransfer=((getMyCookies("typetrancookies")=="")?$arrtptransfer[1]:getMyCookies("typetrancookies"));
	$empid=getMyCookies("empidcookies");
	$datepicker=getMyCookies("datetrancookies");
	//$notransfer=getMyCookies("notransfercookies");
	//echo "51 ".$tptransfer."<br/>";
	
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if($_GET['action']=="edit"){
		//echo "58 "."<br/>";
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$division_old=$D['divisionid'];
		setMyCookies("division_old",$division_old);
		$department_old=$D['deptid'];
		setMyCookies("department_old",$department_old);
		$position_old=$D['positionid'];
		setMyCookies("position_old",$position_old);
		$spv_old=$D['supervisor'];
		setMyCookies("spv_old",$spv_old);
		$empsts_old=$D['empstsid'];
		setMyCookies("empsts_old",$empsts_old);
		$empcat_old=$D['empcatid'];
		setMyCookies("empcat_old",$empcat_old);
		$empactive_old=$D['empactive'];
		setMyCookies("empactive_old",$empactive_old);
		
		$S="SELECT * FROM `tbemptransfera` WHERE `empid`='$empid' AND date_active='$datepicker'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		
		if($D['approved']=="C"){
			$apv="1";
		}
		
		$notransfer=$D['notransfer'];
		$notransfer2=$D['notransfer'];
		$tptransfer=$D['type_transfer'];
		$datepicker=$D['date_active'];
		$companyid=$D['new_companyid'];
		setMyCookies("company_new",$companyid);
		$divisionid=$D['new_divisionid'];
		setMyCookies("division_new",$divisionid);
		$deptid=$D['new_deptid'];
		setMyCookies("deptid_new",$deptid);
		$positionid=$D['new_positionid'];
		setMyCookies("position_new",$positionid);
		$empstsid=$D['new_empstsid'];
		$empstsid=(($empstsid=="")?$empsts_old:$empstsid);		
		setMyCookies("empstsid_new",$empstsid);
		$empcatid=$D['new_empcatid'];
		$empcatid=(($empcatid=="")?$empcat_old:$empcatid);
		setMyCookies("empcatid_new",$empcatid);
		$empactive=$D['new_empactive'];
		$empactive=(($empactive=="")?$empactive_old:$empactive);
		setMyCookies("empactive_new",$empactive);
		$spv=$D['new_spv'];
		setMyCookies("supervisor_new",$spv);
		if((strtolower($tptransfer)=="transfer") || (strtolower($tptransfer)=="new")){
			$reason=$tptransfer;
		}else{
			$reason=$D['reason'];
		}
		
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_POST["save"])){
		$_POST["save"]="";
	}

	if($_GET["action"] == "change" || $_POST["save"]){
		//echo "124 "."<br/>";
		$empid=$_POST['empid'];
	
		$company=$_POST['company'];
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$division_old=$D['divisionid'];
		setMyCookies("division_old",$division_old);
		$department_old=$D['deptid'];
		setMyCookies("department_old",$department_old);
		$position_old=$D['positionid'];
		setMyCookies("position_old",$position_old);
		$spv_old=$D['supervisor'];
		setMyCookies("spv_old",$spv_old);
		$empsts_old=$D['empstsid'];
		setMyCookies("empsts_old",$empsts_old);
		$empcat_old=$D['empcatid'];
		setMyCookies("empcat_old",$empcat_old);
		$empactive_old=$D['empactive'];
		setMyCookies("empactive_old",$empactive_old);
		
		
		$tptransfer=$D['type_transfer'];
		$datepicker=$D['date_active'];
		
		$companyid=$_POST['companyid'];
		//setMyCookies("company_new",$companyid);
		$divisionid=$_POST['divisionid'];
		//setMyCookies("division_new",$divisionid);
		$deptid=$_POST['deptid'];
		//setMyCookies("deptid_new",$deptid);
		$positionid=$_POST['positionid'];
		//setMyCookies("position_new",$positionid);
		$empstsid=$_POST['empstsid'];
		$empstsid=(($empstsid=="")?$empsts_old:$empstsid);		
		//setMyCookies("empstsid_new",$empstsid);
		$empcatid=$_POST['empcatid'];
		$empcatid=(($empcatid=="")?$empcat_old:$empcatid);
		//setMyCookies("empcatid_new",$empcatid);
		$empactive=$_POST['empactive'];
		$empactive=(($empactive=="")?$empactive_old:$empactive);
		//setMyCookies("empactive_new",$empactive);
		$spv=$_POST['spv'];
		//setMyCookies("supervisor_new",$spv);
		$reason=$_POST['reason'];
			
		$tptransfer=$_POST['tptransfer'];
		setMyCookies("tptransfer",$tptransfer);
		$notransfer=$_POST['notransfer'];
		$notransfer2=$_POST['notransfer2'];
		$dttransfer=$_POST['datepicker'];
		$approved=$_POST['approved'];
		
		if ( $_POST["save"]){
			save();
		}
		
	}elseif(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		
	}elseif(strtolower($_GET["action"]) == "findemp2"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind1();'";
		
	}else if(strtolower($_GET["action"]) == "selected"){
		//echo "181 "."<br/>";
		$empid=$_GET["empid"];	
		setMyCookies("emp1",$empid);
		
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$division_old=$D['divisionid'];
		setMyCookies("division_old",$division_old);
		$department_old=$D['deptid'];
		setMyCookies("department_old",$department_old);
		$position_old=$D['positionid'];
		setMyCookies("position_old",$position_old);
		$spv_old=$D['supervisor'];
		setMyCookies("spv_old",$spv_old);
		$empsts_old=$D['empstsid'];
		setMyCookies("empsts_old",$empsts_old);
		$empcat_old=$D['empcatid'];
		setMyCookies("empcat_old",$empcat_old);
		$empactive_old=$D['empactive'];
		setMyCookies("empactive_old",$empactive_old);
		
		$divisionid=$D['divisionid'];
		setMyCookies("division_new",$divisionid);
		$deptid=$D['deptid'];
		setMyCookies("deptid_new",$deptid);
		$positionid=$D['positionid'];
		setMyCookies("position_new",$positionid);
		$empstsid=$D['empstsid'];
		$empcatid=$D['empcatid'];
		$empactive=$D['empactive'];
		
		
		
		
		/*$placeid=getMyCookies("workingarea_new");
		$supervisor=getMyCookies("supervisor_new");
		$levelid=getMyCookies("level_new");*/

		setMyCookies("level_new",$level_old);
		$page=1;
		
	}else if(strtolower($_GET['action']) =="selected2"){
		//echo "196 "."<br/>";
		
		$spv=$_GET["empid2"];
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$position_old=$D['positionid'];
		$division_old=$D['divisionid'];
		$department_old=$D['deptid'];
		$spv_old=$D['supervisor'];
		$workingarea_old=$D['placeofjob'];
		$jobdesc_old=$D['jobdesc'];
		$grade_old=$D['empgrade'];
		$level_old=$D['titleid'];
		$empid=getMyCookies("emp1");
		$division_old=getMyCookies("division_old");
		// setMyCookies("division_old",$division_old);
		$department_old=getMyCookies("department_old");
		// setMyCookies("department_old",$department_old);
		$position_old=getMyCookies("position_old");
		// setMyCookies("position_old",$position_old);
		$spv_old=getMyCookies("spv_old");
		// setMyCookies("spv_old",$spv_old);
		$empsts_old=getMyCookies("empsts_old");
		// setMyCookies("empsts_old",$empsts_old);
		$empcat_old=getMyCookies("empcat_old");
		// setMyCookies("empcat_old",$empcat_old);
		$empactive_old=getMyCookies("empactive_old");
		// setMyCookies("empactive_old",$empactive_old);
				
		$companyid=getMyCookies("company_new");
		$divisionid=getMyCookies("division_new");
		$deptid=getMyCookies("deptid_new");
		$positionid=getMyCookies("position_new");
		$placeid=getMyCookies("workingarea_new");
		$supervisor=getMyCookies("supervisor_new");
		$levelid=getMyCookies("level_new");
		
	}
		

	if (!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		$name=" ".$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";


	}else{
		$company="";	
	}

	
	clearMyCookies("notransfercookies");
	$property="readonly='readonly'";
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"),date("d"), date("Y")));}

	if (empty($notransfer)){
		switch (strtolower($tptransfer)){
			case "transfer";
				$notransfer="TRA";
				break;
			case "promotion";
				$notransfer="PRO";
				break;
			case "demotion";
				$notransfer="DEM";
				break;
			case "mutation";
				$notransfer="MUT";
				break;
			case "";
				$notransfer = "";
				break;
		}
		$notransfer.=date('YmdHis');	
	}else{
		switch (strtolower($tptransfer)){
			case "transfer";
				$notransfer="TRA";
				break;
			case "promotion";
				$notransfer="PRO";
				break;
			case "demotion";
				$notransfer="DEM";
				break;
			case "mutation";
				$notransfer="MUT";
				break;				
			case "";
				$notransfer = "";
				break;
		}
		$notransfer.=date('YmdHis');	
	}
	
	if(!isset($notransfer2)){
		$notransfer2="";
	}
	
	if($notransfer2==""){
		$notransfer2=$notransfer;
	}
	
	function save(){
		global $keico_username; global $tptransfer; global $notransfer;global $dttransfer;
		global $empid; global $company; global $divisionid; global $deptid; global $positionid;
		global $empstsid; global $empcatid; global $empactive; global $spv; global $reason; 
		global $division_old;global	$department_old; global $position_old; global	$empsts_old; 
		global $empcat_old; global $empactive_old; global $spv_old; 
		global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $msg;global $approved;  global $spv;
		
		if ($empid<>''){
			if ($fndmenu>0){				
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){				
				$str="select * from `tbemptransfera` where `notransfer`='$notransfer'";			
				$cek=sql_query($str);
				$data=sql_fetch_array($cek, MYSQLI_ASSOC);
				
				if (!empty($data)){
					//update lama
					$str="UPDATE `tbemptransfera` SET date_active='$dttransfer',type_transfer='$tptransfer',
					new_companyid='$company',new_divisionid='$divisionid',new_deptid='$deptid',new_positionid='$positionid',
					new_empstsid='$empstsid',new_empcatid='$empcatid',new_empactive='$empactive',new_spv='$spv',
					reason='$reason',updated='".date('Y-m-d')."',username='$keico_username',approved='u'";
					$str.=" where `notransfer`='$notransfer'";		
					
					//echo $str;exit;
					sql_query($str);
				}else{
					//insert baru
					$str="INSERT INTO `tbemptransfera`(empid,notransfer,date_active,type_transfer,new_companyid,
					new_divisionid,new_deptid,new_positionid,new_empstsid,new_empcatid,new_empactive,new_spv,
					reason,updated,username,approved) 
					values ('$empid','$notransfer','$dttransfer','$tptransfer','$company','$divisionid',
					'$deptid','$positionid','$empstsid','$empcatid','$empactive','$spv','$reason',
					'".date('Y-m-d')."','$keico_username','u')";
				
					//echo $str;//exit;
					sql_query($str);
				}							
					
					// set ke pending dulu, approve lewat list agar ada pengecekan di perubahannya.
					// jika approve list oke simpan ke history
												
					$msg="Save process success..";
					echo "<script language='javascript'>alert('{$msg}'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplisttransfera.php'</script>";
				
			}else{$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}//endif
		}//endif
	}

		// echo "377 =>".$company."<br/>";
?>		
<html>
	<head>
		<title>Employee - Employee Transfer</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<script language="javascript" type="text/javascript">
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
				
				
				$('#myTable2').DataTable({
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
				showDefault();
			});
			
				function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
			
		function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
	}
			
			function tanyasave(){
				var notransfer=document.getElementById("notransfer").value.replace(" ","");
		  
				if (notransfer!=""){
					if(confirm("Do yo want to save data ?")){
						return validData();
					}else{
						return false;
					}
				}else{			
					return false;
				}
			}
			
			function validData(){
				var a=document.getElementById("empid").value;
				var b=document.getElementById("notransfer").value;
				var c=document.getElementById("companyid").value;
				var d=document.getElementById("positionid").value;
				var e=document.getElementById("divisionid").value;
				var f=document.getElementById("deptid").value;
				var g=document.getElementById("titleid").value;

				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""
				|| f.replace(" ","")==""|| g.replace(" ","")==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2", "datepicker3");
			}
		</script>	
	</head>
	
	
	<?php
		if(!isset($load)){
			$load="";
		}
	?>
		
	<body id="content" <?php echo $load;?>>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Transfer</div>
		<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemptransfera.php&action=change"  name="frmTable" enctype="multipart/form-data">
			<div id='container'>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:800px; overflow:auto">
					<table width="800" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="700" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Whats To do?</strong></td>
						</tr>
						
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									
									<tr>
										<td width="152">
											<strong>Transfer Number</strong> 
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="366">
											<input name="notransfer" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="notransfer" value="<?php echo $notransfer2; ?>" size="30" readonly/>
											<input name="notransfer2" type="hidden" id="notransfer2" value="<?php echo $notransfer2; ?>" size="30" readonly/>
										</td>
									</tr>
									<tr>
										<td>
											<?php
												if((strtolower($tptransfer)=="transfer") || (strtolower($tptransfer)=="new")){
												
												}else{
											?>
													<strong>Transfer Type</strong>
													<span style="vertical-align:top;color:#F00000">*</span>
											<?php
												}
											?>
											
											
										</td>
										<td colspan="3">
											
											<?php
												if($_GET['action']=="edit"){
													if((strtolower($tptransfer)=="transfer") || (strtolower($tptransfer)=="new")){
												
													}else{
											?>
													<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $tptransfer;?>" name="tptransfer" id="tptransfer" readonly="readonly" />
											<?php
													}
												}else{
											?>
											<select name="tptransfer" id="tptransfer" >
												<?php //onChange="frmTable.submit();"
													for ($i=1;$i<=4;$i++){
													  $ya=(strtolower($arrtptransfer[$i])== strtolower($tptransfer))?"selected":"";
													  echo "<option value=\"$arrtptransfer[$i]\" $ya> $arrtptransfer[$i]</option>";
													}
												?>
											</select>
											<?php
												}
											?>
										</td>										
									</tr>
									
									
									<tr>
										<td width="141">
											<strong>Date From</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="249">
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'>
										</td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</div>
				<div style="border:1px solid #CCC; width:400px; overflow:auto; float:left;">
					<table width="400" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="700" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
								<strong>Current Employee Position</strong>
							</td>
						</tr>
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td width="140">
											<strong>Emp ID</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="350">
											<?php
												if(strtolower($keico_username) != "everyone"){
											?>
													<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
													<?php 
														if(strtolower($_GET["action"]) == "edit"){
													
														}else{
													?>	 
															<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
													<?php
														}
													?>     
											<?php
												}else{
											?>
													<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
											<?php
												}
											?>
										</td>
										
									</tr>
									<tr>
										<td scope="row">
											<strong>Full Name</strong>
										</td>
										<td width="350">
											<?php
												if(!isset($name)){
													$name="";
												}
											?>
											<input name="fullname" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $name; ?>" size="35" <?php echo $property;?>/>
										</td>
										
									</tr>
									<tr>
										<td scope="row">
											<strong>Company</strong>
										</td>
										<td width="350">
											<?php
												
												if(is_array($company)){
												list($comid,$comname)=explode(",",$company);
												}
												if(!isset($comname)){
													$comname="";
												}
												if(!isset($comid)){
													$comid="";
												}	
												if($comname==""){
													$comname=$company;
												}
											?>
											<input name="company" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $comname; ?>" size="40" <?php echo $property;?>/>
										</td>
										
									</tr>
									
									<tr>
										<td scope="row">
											<strong>Division</strong>
										</td>
										<td>
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$division=$arremp[$empid]["divisionid"];
												}
												
												if(!isset($division_old)){
													$division_old="";
												}
												
												list($dioldid,$dioldname)=explode(",",$division_old);
												
												
											?>
											<input name="division" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dioldname; ?>" size="40" <?php echo $property;?>/>
										</td>
										
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td height="22">
											<strong>Department</strong>
										</td>
										<td width="350">
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$department=$arremp[$empid]["deptid"];
												}
												
												if(!isset($department_old)){
													$department_old="";
												}
												list($doldid,$doldname)=explode(",",$department_old);
											?>
											<input name="department" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $doldname; ?>" size="40" <?php echo $property;?>/>
										</td>
										<td>&nbsp;</td>
									</tr>
									
									<tr>
										<td scope="row">
											<strong>Position</strong>
										</td>
										<td width="350">
											<?php
												
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$position=$arremp[$empid]["positionid"];
												}
												if(!isset($position_old)){
													$position_old="";
												}
												list($poldid,$poldname)=explode(",",$position_old);
											?>
											<input name="position" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $poldname; ?>" size="30" <?php echo $property;?>/>
										</td>
										
									</tr>
									<tr>
										<td width="145">
											<strong>Supervisor</strong>
										</td>
										<td>
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$supervisor=$arremp[$empid]["supervisor"];
												}
												
												if(!isset($spv_old)){
													$spv_old="";
												}
											?>
											<input name="supervisor" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $spv_old; ?>" size="35" <?php echo $property;?>/>
										</td>
									</tr>
									<tr>
										<td scope="row">
											<strong>Status</strong>
										</td>
										<td>
											<?php
												if(!isset($empsts_old)){
													$empsts_old="";
												}
												list($stsoldid,$stsoldname)=explode(",",$empsts_old);
											?>
											<input name="status" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $stsoldname; ?>" size="35" <?php echo $property;?>/>
										</td>
									</tr>
									<tr>
										<td>
											<strong>Category</strong>
										</td>
										<td>
											<?php
												if(!isset($empcat_old)){
													$empcat_old="";
												}
												list($catoldid,$catoldname)=explode(",",$empcat_old);
											?>
											<input name="category" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $catoldname; ?>" size="35" <?php echo $property;?>/>
										</td>
									</tr>
									<tr>
										<td>
											<strong>Active</strong>
										</td>
										<td>
											<?php
											if(!isset($empactive_old)){
												$empactive_old="";
											}
											?>
											<input name="active" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empactive_old; ?>" size="35" <?php echo $property;?>/>
										</td>
									</tr>
									<tr>
										<td height="6" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td height="4"></td>
						</tr>
					</table>
				</div>
				<div style="border:1px solid #CCC; width:400px; overflow:auto; float:left;">
					<table width="400" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="700" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
								<strong><?php echo $tptransfer;?> To:</strong>
							</td>
						</tr>
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td width="250">
											<strong>Company</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="350">
											<span style="padding:0">
												<?php
													if($apv=="1"){
														list($cid,$cname)=explode(",",$company);
														echo "<input type=\"text\"  value=\"$cname\" size=\"34\" style=\"background:#FFF;\" readonly />";
														echo "<input type=\"hidden\" name=\"companyid\" value=\"$company\" size=\"34\" style=\"background:#FFF;\" readonly />";
													}else{
														if(strtolower($tptransfer)=="mutation"){
													?>
														<select name="companyid" id="companyid" onChange="frmTable.submit();">
															<option value=""></option>
																<?php 
																$sqlquery="SELECT * FROM `tbtcompanya` order by `branchfr`, `branchfrid` asc";
																$Rquery=sql_query($sqlquery);
																
																while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
																	$compName=$data['companyname'];
																	$comp=$data['companyid'].','.$data['companyname'];
																	$fnd=@array_search($compName, $ArrComp);
																	if (!empty($fnd)){
																		if (strtolower($comp) == strtolower($companyid)) { $ya="selected";}else{ $ya="";}
																		echo "<option value='$comp' $ya> $comp</option>";
																	}
																} 
																?>
														</select>
											  <?php
														}else{
															echo "<input type=\"text\" name=\"company\" value=\"$company\" size=\"34\" style=\"background:#FFF;\" readonly />";
														}
													}
											?>
											</span>
										</td>
										
									</tr>
									<tr>
										<td scope="row"><strong>Division</strong>
										<span style="vertical-align:top;color:#F00000">*</span></td>
										<td width="350"><span style="padding:0">
									  <?php
										if(!isset($positionid)){
											$positionid="";
										}
										if(is_array($positionid)){
											$positions=@explode(",", $positionid);
										}
										if(!isset($positions[1])){
											$positions[1]="";
										}
										$posid=$positions[1];
										
										if($apv=="1"){
											list($diid,$diname)=explode(",",$divisionid);
											echo "<input type=\"text\" value=\"$diname\" size=\"34\" style=\"background:#FFF;\" readonly />";
											echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
										}else{
											// echo $companyid;
											// if(strtolower($tptransfer)=="mutation"){
											?>
												<select name="divisionid" id="divisionid" onChange="frmTable.submit();">
													<?php 
													if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || strtolower($posid) == "komisaris"){
														echo "<option value=\"1,All Branch\"> All Branch</option>";
													}else{
														echo "<option value=\"\"></option>";
														$sqlquery="SELECT * FROM `tbtdivisiona` order by divisionid";
														$Rquery=sql_query($sqlquery);
														while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
															$divName=$data['divisionname'];
															$div=$data['divisionid'].','.$data['divisionname'];
															$fnd=@array_search($divName, $ArrDiv);
															if (!empty($fnd)){
																$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
																echo "<option value=\"$div\" $ya> $div</option>";
															}
														}
													}
													?>
												</select>
											<?php
											// }else{
												// echo "<input type=\"text\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											// }
										}
										?>
									</span></td>
										
									  </tr>
									<tr>
										<td scope="row">
											<strong>Department</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="350"><span style="padding:0">
											<?php
											$positions=@explode(",", $positionid);
											if(!isset($positions[1])){
												$positions[1]="";
											}
											$posid=$positions[1];
											
											if($apv=="1"){
												list($did,$dname)=explode(",",$deptid);
												echo "<input type=\"text\" value=\"$dname\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}else{
												//if(strtolower($tptransfer)=="mutation"){
												?>
													<select name="deptid" id="deptid" onChange="frmTable.submit();">
														<?php 
															echo "<option value=\"\"></option>";
															$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid'";
															$Rquery=sql_query($sqlquery);
															
															while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
																$deptName= $data['deptname'];
																$dept=$data['deptid'].','.$data['deptname'];
																$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
																echo "<option value=\"$dept\" $ya>$dept</option>";
																
															} 
													
													
												?>
													</select>
												<?php
												//}else{
												//	// echo "1088 <br/>";
												//	echo "<input name=\"deptid\" value=\"$department_old\" size=\"34\" style=\"background:#FFF;\" readonly />";
												//}
											}
									?>
									</span></td>
									
									</tr>
								  <tr>
									<td scope="row"><strong>Position</strong>
											<span style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">*</span>
										</td>
										<td width="350">
											<span style="padding:0">
												<?php
													if($apv=="1"){
														list($pid,$pname)=explode(",",$positionid);
														echo "<input type=\"text\" value=\"$pname\" size=\"34\" style=\"background:#FFF;\" readonly />";
														echo "<input type=\"hidden\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
													}else{
														if(strtolower($keico_username)!="everyone"){
												?>
															<select name="positionid" id="positionid"  onChange="frmTable.submit();">
																<option value=""></option>
																<?php 	
																	//***************************************************************************************
																	$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
																	$Rquery=sql_query($sqlquery);
																	$n=0;
														
																	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
																		$n++;
																		$arrPos[$n]=$data['positionid'].",".$data['descr'];
																	}
																	//***************************************************************************************
																	global $positionid;
												
																	for($i=1;$i<=count($arrPos);$i++){ 
																		$pos=$arrPos[$i];
																		$ya=strtolower($pos) == strtolower($positionid)?"selected":"";
																		echo "<option value=\"$pos\" $ya> $pos</option>";
																	} 
																?>
															</select>
												<?php
														}else{
															echo "<input type=\"text\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
														}
													}
												?>
											</span>
										</td>
									
								  </tr>
								  <tr>
								  <td width="135">
											<strong>Supervisor</strong>
										</td>
									<td>
										<?php
											if($apv=="1"){
												$ty="readonly='readonly'";
											}else{
												$ty="";
											}
											
											if(!isset($spv)){
												$spv="";
											}
										?>	
										<input name="supervisorid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="supervisorid" value="<?php echo $spv; ?>" size="35" <?php echo $ty;?> />
											<?php
												if($apv<>"1"){
											?>
												<input type="button" name="searchemp" id="search" value="search" onClick="showFind2()">
											<?php
												}
											?>
									</td>
								  </tr>
								  
								  <tr>
								  <td width="135">
											<strong>Status</strong>
										</td>
									<td>
										<?php
											if($apv=="1"){
												list($stsoldid,$stsoldname)=explode(",",$empsts_old);
										?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $stsoldname;?>" name="empstsid" readonly="readonly" />
										<?php
											}else{
										?>
											<select name="empstsid" id="empstsid">
												<option></option>
												<?php
													$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Harian Lepas");
													for($i=1; $i <= count($arrStatus); $i++){     	
														$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
														$arrStatus_e=explode(",",$arrStatus[$i]);
														$arrStatus_name=$arrStatus_e[1];
												?>
														<option <?php echo $ya;?> value="<?php echo $arrStatus[$i];?>"><?php echo $arrStatus_name;?></option>
												<?php
													}
												?>
											</select>
										<?php
										}
										?>
										
									</td>
								  </tr>
								  
								  <tr>
										<td width="135">
											<strong>Category</strong>
										</td>
										<td>
											<?php
											if($apv=="1"){
												list($lid,$lname)=explode(",",$empcatid);
											?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $lname;?>" readonly="readonly"/>
												<input type="hidden" name="levelid" value="<?php echo $levelid;?>" readonly="readonly"/>
											<?php
											}else{
											?>
												<select name="empcatid" id="empcatid">
													<option></option>
													<?php
														$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");//, "3,Honorer", "4,Expatriat");
														for($i=1; $i <= count($arrCategory); $i++){
															$ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
															$arrCategory_e=explode(",",$arrCategory[$i]);
															$arrCategory_name=$arrCategory_e[1];
															
													?>
															<option <?php echo $ya;?> value="<?php echo $arrCategory[$i];?>"><?php echo $arrCategory_name;?></option>
													<?php
														}
													?>
												</select>
											<?php
											}
											?>
											
										</td>
								  </tr>
								  
								  
								  <tr>
										<td width="135">
											<strong>Status Active</strong>
										</td>
										<td>
											<?php
											if($apv=="1"){
											?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empactive;?>" readonly="readonly"/>
												<input type="hidden" name="levelid" value="<?php echo $levelid;?>" readonly="readonly"/>
											<?php
											}else{
											?>
												<select name="empactive" id="empactive">
													<option></option>
													<?php
														$arractive=array(1 => "Active", "Not Active");
														for($i=1; $i <= count($arractive); $i++){
															$ya=(strtolower($empactive)==strtolower($arractive[$i]))?"selected":"";
															$arractive_name=$arractive[$i];
																				
													?>
															<option <?php echo $ya;?> value="<?php echo $arractive[$i];?>"><?php echo $arractive[$i];?></option>
													<?php
														}
													?>
												</select>
											<?php
											}
											?>
											
										</td>
								  </tr>
								  
									<tr>
										<td><strong>Reason</strong></td>
										<td width="211" rowspan="5" >
											<?php
												if($apv=="1"){
													$ya="readonly='readonly'";
												}else{
													$ya="";
												}
												if(!isset($reason)){
													$reason="";
												}
											?>
											<input name="reason" type="text" id="reason" value="<?php echo $reason; ?>" size="35"/>
										</td>
									</tr>								  						  																  
								</table>
							</td>
						</tr>
						<tr>
							<td height="4"></td>
						</tr>
    </table>
  </div>
  <div style="border:1px solid #CCC; width:800px; overflow:hidden">
  <table width="800" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
		<td class="asADS">
			<p>
				<?php 
				$S="SELECT * FROM `tbemptransfera` WHERE `notransfer`='$notransfer2'";
				
				$Q=sql_query($S);
				$D=sql_fetch_array($Q, MYSQLI_ASSOC);
				if(strtolower($D['approved']) <> "c"){
					if($fnmu=='c'){
				?>
					<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
				<?php 
					}
				} 
				?>
				<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplisttransfera.php'" class="button_delete"><span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;* = Required</span>
				<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
			</p>
 		</td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
  </div>
<?php printListEmp_transfer("frmTAS");?>
<?php printListEmp_transfer2("frmTAS", 1);?>
  <?php //printListEmp("frmTable");?>
  <?php //printListEmp2("frmTable",1);?>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
