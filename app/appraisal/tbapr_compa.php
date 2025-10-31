<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$myurls			=	explode("/", $_SERVER["PHP_SELF"]);
	$uris			=	explode("?", $myurls[count($myurls) - 1]);
	$uri			=	$uris[0];

	$valuemenu		=	"tbapr_complista.php";
	$fndmenu		=	intval(@array_search($valuemenu,$arrmenu));
	$module			=	"Appraisal";
	$menu			=	"Employee Performance Assessment";	
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbapr_complista.php"); exit;}
	
	$empid			=	getMyCookies("empidcookies");
	$aprid			=	getMyCookies("apridcookies");
	$evaluator 		= 	getMyCookies("keico_username");
	$keico_username = 	getMyCookies("keico_username");
	$datepicker 	= 	date('Y-m-d');
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid		=	$_POST["tfind"];
		$load		=	"onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid		=	$_GET["empid"];	
		$page		=	1;
	}
		
	$sqlquery		=	"SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";	
	$Rquery			=	sql_query($sqlquery);	
	while($data=sql_fetch_array($Rquery,1)){		
		$firstname	=	$data['firstname'];
		$midname	=	$data['midname'];
		$lastname	=	$data['lastname'];
		$namex		=	$firstname." ".$midname." ".$lastname;
	}

	
	$S_apr			=	"SELECT * FROM `tbaprcompa` WHERE `idcomp`='$aprid'";
	$Q_apr			=	sql_query($S_apr);
	$D_apr			=	sql_fetch_array($Q_apr,1);
	
	$e_month		=	$D_apr['month'];
	$e_year			=	$D_apr['year'];	
	$e_trainingneed	=	$D_apr['training_need'];
	$e_score		=	$D_apr['score'];	
	// echo "49=>".$e_score."<br/>";

	if($_POST["save"]){
		$empid			=	$_POST['empid'];
		$month			=	$_POST['month'];
		$year			=	$_POST['year'];
		$score			=	$_POST['score'];
		$need_training	=	$_POST['need_training'];
		$aprid			=	$_POST['aprid'];
		$low_value		=	$_POST['low_value'];
		$high_value		=	$_POST['high_value'];
		if($score==""){
			echo "<script>alert('Score cannot empty!');</script>";
		}else{
			if($score>=$low_value && $score<=$high_value){
				Save();
			}else{
				echo "<script>alert('Score Out of range');</script>";
			}
		}
	}
	
	if($_GET['action']=="change"){
			$empid=$_POST['empid'];
			$namex=$_POST['name'];
	}

	// if ($e_year==""){ $e_year=date("Y");}
	function getPOST(){
		global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
		global $aprperiodeid; global $aprid; global $n; global $numberapr; global $subweightapr; global $indicatorapr;
		global $arrindicatorapr; global $idquis; global $namequis; global $askdesc; global $choicea; global $choiceb;
		global $choicec; global $choiced; global $choicee; global $Rfound; global $companyid; global $divisionid;
		global $deptid; global $titleid; global $aprname; global $aprdescr; global $durationid; global $direction; global $ans;
		global $dfr; global $dtl; global $optionA; global $optionB; global $optionC; global $optionD; global $optionE;
		global $weightA; global $weightB; global $weightC; global $weightD; global $weightE;
		
		$aprperiodeid	=	$_POST['aprPeriode'];
		$Rfound			=	0;
		$sqlquery1		=	"SELECT * FROM `tbaprcompa` WHERE `idcomp`='$aprperiodeid'";
		$sqlquery2		=	"  AND `divisionid`='$divisionid'"; 
		$sqlquery22		=	"  AND `divisionid`=''";
		$sqlquery3		=	" AND `deptid`='$deptid'"; 
		$sqlquery33		=	" AND `deptid`=''";
		$sqlquery4		=	" AND `titleid`='$titleid'"; 
		$sqlquery44		=	" AND `titleid`=''";
		
		$Rquery=sql_query($sqlquery1);
		
		while($data=sql_fetch_array($Rquery)){
			$Rfound	=	1; 
			$aprid	=	$data['aprid'];
			$dfr	=	$data['datefr'];
			$dtl	=	$data['datetl'];
		}

		if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery44);
			while($data=sql_fetch_array($Rquery)){
				$Rfound	=	1; 
				$aprid	=	$data['aprid'];
			}
		}

		if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery33.$sqlquery44);
			while($data=sql_fetch_array($Rquery)){
				$Rfound=1; $aprid=$data['aprid'];
			}
		}

		if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery22.$sqlquery33.$sqlquery44);
			while($data=sql_fetch_array($Rquery)){
				$Rfound=1; $aprid=$data['aprid'];
			}
		}
		
		
		
	} //getPOST()

	function Save(){
		global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
		global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
		global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
		global $numberapr; global $subweightapr; global $indicatorapr; global $uri; global $tQuest;  global $month; 
		global $year; global $score; global $need_training;global $fndmenu;global $arrmenuupd;
		global $disable_payroll;
		
		if($disable_payroll==1){
			
			//cek dulu autorisasi approval dengan login kalo ad
			if ($fndmenu>0){				
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}	
			
			$qr="SELECT * FROM `tbslyapprova`";
			$myqr=sql_query($qr);			
			while($r=sql_fetch_array($myqr)){
				if (strtolower($keico_username)==strtolower($r["approve"])){
					$authorized2=1;
					$levela=$r["level"];
					$typea=$r["type"];
				}
			}		
		}

		$s		=	"select * from `tbaprcompa` where `idcomp`='$aprid'";
		$q		=	sql_query($s);
		$d		=	sql_fetch_array($q);
		$c		=	sql_num_rows($q);
		
		if($c==0){
			$aprid			=	date("YmdHis");
			$created_date	=	date("Y-m-d");
			$mod_date		=	date("Y-m-d");
			$created_user	=	getMyCookies("keico_username");
			$mod_user		=	getMyCookies("keico_username");
			
			if($disable_payroll==1){
				
				if ($authorized==1){
					
					$query="INSERT INTO `tbaprcompa` (`idcomp`,`empid`,`month`,`year`,`training_need`,`created_date`,";
					$query.="`created_user`,`mod_date`,`mod_user`,`score`,`approve1`,`acc1`,`date_acc1`,`approve2`,`acc2`,";
					$query.="`date_acc2`) VALUES ('$aprid', '$empid', '$month', '$year','$need_training','$created_date',";					
					$query.="'$created_user','$mod_date','$mod_user','$score'";
					
					if ($authorized2==1){
						if ($levela==1) {
							$str.=",'c','$keico_username','".date('Y-m-d')."','','','')";
						}else if ($levela==2){
							$str.=",'','','','c','$keico_username','".date('Y-m-d')."')";
						}
						if (strtolower($typea)==strtolower('Priority')){
							$str.=",'c','$keico_username','".date('Y-m-d')."','c','$keico_username','".date('Y-m-d')."')";							
						}
					}else{
						$query.=",'','','','','','')";
					}
				}
			}else{
			
				$query			=	"INSERT INTO `tbaprcompa` (`idcomp`,`empid`, `month`, `year`, `training_need`, `created_date`";
				$query.=", `created_user`, `mod_date`, `mod_user`, `score`) VALUES ";
				$query.="('$aprid', '$empid', '$month', '$year', '$need_training', '$created_date', '$created_user', '$mod_date'";
				$query.=", '$mod_user', '$score')";
			
			}
			//echo $disable_payroll." ".$authorized." ".$query."<br>";//exit;
			
			$hasil 			= 	sql_query($query);
			
		}else{
			$mod_date		=	date("Y-m-d");
			$mod_user		=	getMyCookies("keico_username");
			
			if($disable_payroll==1){
				
				$acc1=$d["acc1"];
				$acc2=$d["acc2"];
				
				if (strtolower($keico_username)==strtolower($acc1)) {
					$sudahapproved1=1;
				}
				if (strtolower($keico_username)==strtolower($acc2)) {
					$sudahapproved2=1;
				}
				if ($authorized==1){
					
					$query="UPDATE `tbaprcompa` SET `month`='$month',`year`='$year',`training_need`='$need_training'";
					$query.=",`mod_date`='$mod_date',`mod_user`='$mod_user',`score`='$score' ";
					
					if ($authorized2==1){
						if ($levela==1){
							$str.=",approve1='c',acc1='$keico_username',date_acc1='".date('Y-m-d')."'";
						}
						if ($levela==2){
							$str.=",approve2='c',acc2='$keico_username',date_acc2='".date('Y-m-d')."'";
						}
					}
					$query.=" WHERE `idcomp`='$aprid'";
				}
			}else{

				$query			=	"UPDATE `tbaprcompa` SET `month`='$month', `year`='$year', `training_need`='$need_training'";
				$query.=", `mod_date`='$mod_date', `mod_user`='$mod_user', `score`='$score' WHERE `idcomp`='$aprid'";
			
			}
			
			//echo $query."<br>";exit;
			$hasil 			= 	sql_query($query);
			
		}
		
		if(strtolower($keico_username)<>"admin"){
			$evaluator=getMyCookies("keico_empid");
		}else{
			$evaluator=$keico_username;
		}
		
		for($n=1;$n<=$tQuest;$n++){
			$tQuestName=$_POST['tQuestName'.$n];
			$tSubQuestName=$_POST['tSubQuestName'.$n];
			$answer=$_POST['opt'.$n];
			$ansewerIndexA=$_POST['indA'.$n];
			$ansewerIndexB=$_POST['indB'.$n];
			$ansewerIndexC=$_POST['indC'.$n];
			$ansewerIndexD=$_POST['indD'.$n];
			$ansewerIndexE=$_POST['indE'.$n];
			
			//echo " masuk tbapr_quisacomp"."<br/>";exit;
			$datepickerYYYY = substr($datepicker,0,4);
			$query="SELECT * FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' and `evaluator`='$evaluator'";
			$mysql=sql_query($query);
			$num=sql_num_rows($mysql);
			
			if ($num>0) {
				 $query="DELETE FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' and `evaluator`='$evaluator'";
				sql_query($query);
			}
			
			if($ansewerIndexA<>""){
				$indc="A";
			}
			
			if($ansewerIndexB<>""){
				$indc="B";
			}
			
			if($ansewerIndexC<>""){
				$indc="C";
			}
			
			if($ansewerIndexD<>""){
				$indc="D";
			}
			
			if($ansewerIndexE<>""){
				$indc="E";
			}
			
			if(strtolower($keico_username)<>"admin"){
				$evaluator=getMyCookies("keico_empid");
			}else{
				$evaluator=getMyCookies("keico_username");
			}
			
			$query="INSERT INTO `tbapr_quisacomp` (`empid`,`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `score`";
			$query.=", `updated`, `username`, `evaluator`, `assessmentdate`) VALUES ";
			$query.="('$empid', '$aprid', '$n', '$tSubQuestName', '$indc', '$answer', '$now', '$keico_username'";
			$query.=", '$evaluator', '$datepicker')";
			$hasil = sql_query($query);
		}
		
		if($disable_payroll==0){
			$ndate=date("Y-m-d");
			$s="UPDATE `tbempinfa` set `statcompa`='$ndate' where `empid`='$empid'";
			$q=sql_query($s);
		}
		
		if(strtolower($keico_username)<>"admin"){
			$evaluator=getMyCookies("keico_empid");
		}else{
			$evaluator=getMyCookies("keico_username");
		}
		
		if($hasil){
			echo "<script>;alert('Save process success..');document.location.href='?menu=tbapr_complista.php'</script>";
		}else{
			echo "<script>;alert('Save process Fail..');document.location.href='?menu=tbapr_complista.php'</script>";
		}
	} 

	function LoadScore(){
		global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
		global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
		global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
		global $numberapr; global $subweightapr; global $indicatorapr;
		
		$n=0;
		$aprperiodeid=$_POST['aprPeriode'];
		$datepickerYYYY = substr($datepicker,0,4);
		$query="SELECT * FROM `tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$datepickerYYYY' order by `numberapr` asc";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql,1)){
			$n++;
			$quisscore[$n]=explode(",",$r['score']);
			array_unshift($quisscore[$n], "0");
			$datepicker=$r['assessmentdate'];
			$evaluator=$r['evaluator'];
		}
	}
?>
<html>
	<head>
		<title>Appraisal -> Personal Evaluation</title>
		<link href="common/style/jquery-ui.1.10.3.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/jquery-ui-timepicker-addon.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style_text.css" type="text/css" media="screen" rel="stylesheet" />
		
		
		<script type="text/javascript">
			
			
			function limit_value(){
				var limVal=document.getElementById('score').value;
				
				if(limVal!=100){
					if(limVal.length>=3){
						document.getElementById('score').value=100;
					}
				}
			}
		</script>
	</head>
	<!--FORM===============================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Evaluation Personal</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbapr_compa.php&action=change" name="frmTAS" id="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Evaluation Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td><input name="aprid" type="hidden" value="<?php echo $aprid;?>"/></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="700" >
								<?php
									if(strtolower($keico_username) != "everyone"){	
								?>
										<input name="empid" type="text" id="empid" val-title="Employee ID" class="val-required" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
										<?php 
											if(getMyCookies("nolettercookies")==""){
										?>
												<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
										<?php 
											} 
										?>
											<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
								<?php
									}else{
								?>
										<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="25">
								<strong>Full Name</strong>
							</td>
							<td>
								<input name="name" type="text" id="name" size="34" readonly value="<?php echo $namex;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
							<td width="136" height="25">
								<strong>Date Periode</strong>
							</td>
							<td>
								<select name="month">
									
									<?php
										$arr_month	=	array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
										
										for($a=1;$a<=count($arr_month);$a++){
											$MONTH	=	$arr_month[$a];
											
											if($MONTH==$e_month){
												$selected	=	"selected='selected'";
											}else{
												$selected	=	"";
											}
									?>
											<option <?php echo $selected;?> value="<?php echo $MONTH;?>"><?php echo $MONTH;?></option>
									<?php
										}
									?>
								</select>
								<select name="year" onchange="frmTAS.submit();">
									<option></option>
									<?php
										if($_GET['action']){
											$e_year=$_POST['year'];
										}
										for($a=2019;$a<=date("Y")+3;$a++){
											$YEAR	=	$a;
											
											if($YEAR==$e_year){
												$selected	=	"selected='selected'";
											}else{
												$selected	=	"";
											}
									?>
											<option <?php echo $selected;?> value="<?php echo $YEAR;?>"><?php echo $YEAR;?></option>
									<?php
										}
									?>
								</select>
								<span style="color:red;">*</span>
							</td>
						</tr>
						<tr>
							<td height="25">
								<strong>Score</strong>
							</td>
							<td>
								<input id="score" type="text" name="score"  maxlength="3" size="8" value="<?php echo $e_score;?>"/>
								<span style="color:red;">*</span>
							
									<?php
										// echo $_GET['action'];
										if($_GET['action']=="change"){
											$S="SELECT (Min(`low_value`)) as `low_value`, (Max(`high_value`)) as `high_value` FROM `tbaprparamconca` WHERE `dtyear`='".$_POST['year']."'";
											// echo $S;
											$Q=sql_query($S);
											$D=sql_fetch_array($Q,1);
											if($D['low_value']<>""){
												echo "(Min : ".$D['low_value']." - Max :".$D['high_value'].")";
											}else{
												echo "Not Available";
											}
										}
									?>
									<input style="display:none" type="text" name="low_value" value="<?php echo $D['low_value'];?>"/>
									<input style="display:none" type="text" name="high_value" value="<?php echo $D['high_value'];?>"/>
							</td>
						</tr>
						<tr style="display:none">
							<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top">
								<strong>Need Training</strong>
							</td>
							<td>
								<textarea name="need_training" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $e_trainingneed; ?></textarea>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
							<td></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php 
									$query="SELECT * FROM `tbaprcompa` where `idcomp`='$aprid'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);	
									
									if($r["approve1"] == '' || $r["approve2"] == ''){
								?>
										<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbapr_complista.php'" class="button_delete">
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Require</span>
							</td>
						</tr>
					<tr>
						<td height="5"></td>
					</tr>
					</table>
				</div>
			</div>
			<?php //printListEmp("frmTAS");?>
			<?php printListEmp_appraisal("frmTAS");?>
		</form>
<script src="common/script/jquery-2.1.1.min.js" language="javascript"></script>
<script src="common/script/jquery-ui.1.10.3.min.js" language="javascript"></script>
<script src="common/script/jquery-ui-timepicker-addon.js" language="javascript"></script>
<script src="common/script/jquery-ui-sliderAccess.js" language="javascript"></script>
<script src="common/script/jquery-maskinput.js" language="javascript"></script>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script>
	$(function()
	{
		// alert('tes');
		$('#during').timepicker();
		
		$("#datepicker").datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
		$("#datepicker").mask('9999-99-99', {placeholder: '_'});
		
		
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
		showDefault();
	});
			
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;} else { return validate("frmATS"); }
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyasave(){
		if(confirm("Are you want to save this data ?!")){
			return cekDate("datepicker");
		}
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		// alert('Tes');
		/*document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});*/
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
		
	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("during").value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
			if(HH1.length==1) HH1="0"+HH1;
			if(MM1.length==0) MM1="00";
			if(MM1.length==1) MM1="0"+MM1;
			
			if(parseFloat(HH1) > 23) HH1="23";
			if(parseFloat(HH1) < 1) HH1="00";
			if(parseFloat(MM1) > 59) MM1="59";
			if(parseFloat(MM1) < 1) MM1="00";
		}else{
			HH1="00";
			if(parseFloat(hour1) > 59){MM1="59";}
			else if(parseFloat(hour1) < 1) {MM1="00";}
			else{MM1=parseFloat(hour1);}
			
			var minute1=parseFloat(MM1)+'';
			if(minute1.length == 1) MM1="0"+parseInt(MM1);
		}
		
		document.getElementById("during").value=HH1+":"+MM1;
	}
</script>
	</body>
	<!--END FORM===============================================================================================================-->
</html>
<?php
//LAST EDITED 2015 MAY 27
//By Shiroi Qiliq
//Custom EMI
?>