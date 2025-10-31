<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");	
	require("function_file/function_Pembulatan.php");
	getSystem();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
	
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	if (!empty($companyid)){$query_company=" and companyid='$companyid'";}
	
	$valuemenu="tbpayprocessaparemeter.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$module="Payroll";
	$menu="Periode Payroll";
	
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
	
	sql_query("ALTER TABLE tbpayprocessaperiode ADD ket_tempat VARCHAR(100) NULL, ket_tanggal DATE NULL ; ");
	
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	$load="onLoad='changePeriode();'";//
	
	$from_years2=((getMyCookies("from_years2")=="")?date("Y"):getMyCookies("from_years2"));
	
	//echo $_GET['action']."<br/>";
	
	$idx_data='';
	$btnss='Save';
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	
	$process='1';
	$cut1='26';
	$cut2='25';
	$ket_tempat='';
	$ket_tanggal='';
	$pembagi='25';
	$jum_hari='30';
	$proc2=0;
	$catselect=0;
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind(); changePeriode();'";	
	}
	
	if($_GET['action']=='selectmonth'){		
		$divid=array();
		//echo "month"."<br/>";
		$idx=$_GET['idxdata'];
		$category=$_GET['category'];
		$periode=$_GET['periode'];
		$from_month=$_GET['month'];
		$from_years=$_GET['year'];
		$process=$_GET['process'];
		$dfr=$_GET['datefr2'];
		$dtl=$_GET['datetl2'];
		$btnss='Update';
		
		//cek di table
		// $str="SELECT * FROM `tbpayprocessaperiode` where `category`='$category' and `month_periode`='$from_month' 
		// and `datefr`='$dfr' and `datetl`='$dtl' and `year_periode`='$from_years' and `process`='$process'".$query_company;		
		
		$str="SELECT * FROM `tbpayprocessaperiode` where `idx_data`='$idx'";
		// echo $str;
		$cek=sql_query($str);
		//echo convert_sql($str)."<br/>";//exit; 
		$data=sql_fetch_array($cek,MYSQLI_ASSOC);
		if ($data){
			$datepicker3=$data['datefr'];
			$datepicker4=$data['datetl'];
			$idx_data=$data['idx_data'];
		}else{
			$dtinc=(date("d") > $cut1)?0:1;
	
			if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, $from_month - $dtinc, $cut1, $from_years));}
			if(empty($datepicker4)){$datepicker4=date("Y-m-d", mktime(0, 0, 0, $from_month + (1 - $dtinc), $cut2, $from_years));}

		}
		// $ket_tempat=$data['ket_tempat'];
		// $ket_tanggal=$data['ket_tanggal'];
		$pembagi=$data['pembagi'];
		$jum_hari=$data['jum_hari'];
		
		$data['divisionid']=",".$data['divisionid'];
		$divid=explode(",",$data['divisionid']);
	}
	
	if (isset($_POST['save'])){		
		// Pendefinisian variable dari data yang dikirim melalui form
		$divid='';
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$from_years2=$_POST['from_years2'];
		$proc2=$_POST['proc2'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		//$periode=$_POST['periode'];	
		//$type=$_POST['type'];
		$datepicker3=$_POST['datepicker3'];
		$datepicker4=$_POST['datepicker4'];
		
		$idx=$_POST['idx'];
		
		

		if(!isset($_POST['ket_tempat'])){
			$_POST['ket_tempat']="";
		}
		if(!isset($_POST['ket_tanggal'])){
			$_POST['ket_tanggal']="";
		}
		if(!isset($_POST['pembagi'])){
			$_POST['pembagi']="";
		}
		if(!isset($_POST['jum_hari'])){
			$_POST['jum_hari']="";
		}
		$ket_tempat=$_POST['ket_tempat'];
		$ket_tanggal=$_POST['ket_tanggal'];
		$pembagi=$_POST['pembagi'];
		$jum_hari=$_POST['jum_hari'];
		
		
		$arrdiv=$_POST['empiddiv'];	
		$ket=is_array($arrdiv) ? 'Array' : 'NonArray';	

		if ($ket=="Array") {	
			$jumlahc=count($arrdiv);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($arrdiv[$i])) {						
					list($nid,$names)=explode("=>",$arrdiv[$i]);
					$divid.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$divid=substr($divid,0,strlen($divid)-1);
			}
			
			
		}else{			
			$arrdiv=$_POST['empiddiv'];	
			list($nid,$names)=explode(" ",$arrdiv);
			$divid=$nid;
		}
		
		
		// $str="SELECT * FROM `tbpayprocessaperiode` where `category`='$category' and `datefr`='$datepicker3' and `datetl`='$datepicker4'
		// and `month_periode`='$from_month' and `year_periode`='$from_years' and `process`='$process'".$query_company;		
		
		$str="SELECT * FROM `tbpayprocessaperiode` where `idx_data`='$idx'";
		
		// echo "asda ".$str."<br>";exit;
		$cek=sql_query($str);
		//echo convert_sql($str)."<br/>";
		$data=sql_fetch_array($cek,MYSQLI_ASSOC);
		if ($data){
			$type=$_POST['type'];
			if ($type==2){
				$msg="The data has Already Lock..";
			}else{
				//lakukan update
				// $stra="UPDATE `tbpayprocessaperiode` SET `datefr`='$datepicker3',`datetl`='$datepicker4', `ket_tempat`='$ket_tempat', `ket_tanggal`='$ket_tanggal',`pembagi`='$pembagi',`divisionid`='$divid' 
				// where `category`='$category' and `type`='0' and `month_periode`='$from_month' and `year_periode`='$from_years' and `process`='$process'".$query_company;
				
				$stra="UPDATE `tbpayprocessaperiode` SET `datefr`='$datepicker3',`datetl`='$datepicker4', `ket_tempat`='$ket_tempat', `ket_tanggal`='$ket_tanggal',`pembagi`='$pembagi',`jum_hari`='$jum_hari',`divisionid`='$divid',`process`='$process',jum_hari='$jum_hari' ,category='".$category."',
				`periode`='$from_month',`month_periode`='$from_month',year_periode='$from_years' where `idx_data`='$idx'";
				
				//echo ($stra);exit;
				sql_query($stra);
				
				Log_User($module, $menu, $keico_username, "Add/Update", "-----");
				$msg="Update Finished..";
			}
		}else{
			//lakukan insertnts\Share Link
			$stra="INSERT INTO `tbpayprocessaperiode`(category,periode,datefr,datetl,month_periode,year_periode,
			process,type,code,updated,username,companyid,ket_tempat,ket_tanggal,pembagi,divisionid,jum_hari)values('$category','$from_month','$datepicker3','$datepicker4',
			'$from_month','$from_years','$process','0','','$now','$username','$companyid','$ket_tempat','$ket_tanggal','$pembagi','$divid','$jum_hari')";
			
			//echo convert_sql($stra);exit;
			sql_query($stra);
			
			Log_User($module, $menu, $keico_username, "Add/Update", "-----");
			$msg="Insert Finished..";
		}				
	}elseif (isset($_POST['delete'])){	
		
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$from_years2=$_POST['from_years2'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		$datepicker3=$_POST['datepicker3'];
		$datepicker4=$_POST['datepicker4'];
		$idx=$_POST['idx'];
		$CHNum=$_POST['CHNum'];
		
		$Log_del="";
		for($G=1;$G<=$CHNum;$G++){			
			if($_POST['chk'][$G]=="on"){
				$S_prev_del="SELECT * FROM `tbpayprocessaperiode` where `idx_data`='".$_POST['idxx'][$G]."'";
				$Q_prev_del=sql_query($S_prev_del);
				$D_prev_del=sql_fetch_array($Q_prev_del,1);
				$Log_del.="No.".$G.",proses.".$D_prev_del['process'].",monthperiode.".$D_prev_del['month_periode'].",yearperiode.".$D_prev_del['year_periode'].",datefr.".$D_prev_del['datefr'].",datetl.".$D_prev_del['datetl'].",Category.".$D_prev_del['category'];
				
				$str="DELETE FROM `tbpayprocessaperiode` where `idx_data`='".$_POST['idxx'][$G]."'";
				
				sql_query($str);
			}
		}
		
		
		
		//cek di table
		// $str="DELETE FROM `tbpayprocessaperiode` where `category`='$category' and `month_periode`='$from_month' 
		// and `year_periode`='$from_years' and `process`='$process'".$query_company;		
		
		$module.=$Log_del;
		Log_User($module, $menu, $keico_username, "Delete Record" , "-----");
		$msg="Delete Finished..";
	}
	
	if ($_GET["action"] == "change"){			
		$divid=array();
		$catselect=$_POST['catselect'];
		$proc2=$_POST['proc2'];
		$from_years2=$_POST['from_years2'];
		$from_years=$_POST['from_years'];
		$from_month=$_POST['from_month'];
		$idx=$_POST['idx'];
		setMyCookies("from_years2",$from_years2);
		
		$datepicker3="";
		$datepicker4="";
		$process=$_POST['process'];
		
		
		//cek di table
		$str="SELECT * FROM `tbpayprocessaperiode` where `category`='1,Monthly' and `month_periode`='$from_month' 
		and `datefr`='$datepicker3' and `datetl`='$datepicker4' and `year_periode`='$from_years' and `process`='$process'".$query_company." ORDER BY datetl";		
		
		// $str="SELECT * FROM `tbpayprocessaperiode` where `idx_data`='$idx'";
		
		$cek=sql_query($str);
		//echo convert_sql($str)."<br/>";//exit;
		$data=sql_fetch_array($cek,MYSQLI_ASSOC);
		if ($data){
			$datepicker3=$data['datefr'];
			$datepicker4=$data['datetl'];
		}else{
			$dtinc=(date("d") > $cut1)?0:1;
	
			if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, $from_month - $dtinc, $cut1, $from_years));}
			if(empty($datepicker4)){$datepicker4=date("Y-m-d", mktime(0, 0, 0, $from_month + (1 - $dtinc), $cut2, $from_years));}

		}
	}
	
  	// Pendefinisian tgl	
	if (isset($_POST['clear'])){	
		$divid=array();
		$from_month=date("m");
		$from_years=date("Y");
		$from_years2=date("Y");
		//cek di table
		$str="SELECT * FROM `tbpayprocessaperiode` where `category`='1,Monthly' and `month_periode`='$from_month' 
		and `year_periode`='$from_years' and `process`='$process'".$query_company ." ORDER BY datetl";			
		$cek=sql_query($str);
		//echo convert_sql($str)."<br/>";//exit;
		$data=sql_fetch_array($cek,MYSQLI_ASSOC);
		if ($data){
			$datepicker3=$data['datefr'];
			$datepicker4=$data['datetl'];
		}else{
			$dtinc=(date("d") > $cut1)?0:1;
	
			if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, $from_month - $dtinc, $cut1, $from_years));}
			if(empty($datepicker4)){$datepicker4=date("Y-m-d", mktime(0, 0, 0, $from_month + (1 - $dtinc), $cut2, $from_years));}
			$from_years2=$from_years;			
		}
	}
	
	
	if((empty($from_month)) && (empty($from_years))){
		
		$divid=array();
		if(empty($from_month)) $from_month=date("m");
		if(empty($from_years)) $from_years=date("Y");
		
		//cek di table
		$str="SELECT * FROM `tbpayprocessaperiode` where `category`='1,Monthly' and `month_periode`='$from_month' 
		and `year_periode`='$from_years' and `process`='1'".$query_company ." ORDER BY datetl";			
		$cek=sql_query($str);
		//echo convert_sql($str)."<br/>";//exit;
		$data=sql_fetch_array($cek,MYSQLI_ASSOC);
		if ($data){
			$datepicker3=$data['datefr'];
			$datepicker4=$data['datetl'];
		}else{
			if(!isset($cut1)){
				$cut1="";
			}
			$dtinc=(date("d") > $cut1)?0:1;
			
			if($from_month<>"" && $dtinc<>"" && $cut1<>"" && $from_years<>""){
				if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, $from_month - $dtinc, $cut1, $from_years));}
			}
			
			if(!isset($cut2)){
				$cut2="";
			}
			if($from_month<>"" && $dtinc<>"" && $cut2<>"" && $from_years){
				if(empty($datepicker4)){$datepicker4=date("Y-m-d", mktime(0, 0, 0, $from_month + (1 - $dtinc), $cut2, $from_years));}
			}
			$from_years2=$from_years;			
		}
		
	}
	// Akhir Pendefinisian tgl
	
?>
<html>
<head>
<title>Payroll -> Periode Cut Off Process Payroll</title>

<?php $grabber= setScript();
echo $grabber;
?>


<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>
<script language="javascript">
	function maxLengthCheck(object) {
		if (object.value.length > object.maxLength){
		  object.value = object.value.slice(0, object.maxLength)
		}
	}
	
	function tanya(){
		var a=document.getElementById("category").value.replace(" ", "");
		var ty=document.getElementById("process").value;
		
		if (ty==1){
			b="Lock";
		}else{
			b="UnLock";
		}
		if(a != ""){
			if(confirm("Are you sure want to "+ty+ " Periode records ?!")){
				return showWait();
			}else{
				return false;	
			}
		}else{
			alert("Require is empty..");
			return false;
		}
	}
	
	function tanyadelete(){
		var a=document.getElementById("category").value.replace(" ", "");
		
		/*if(a != ""){
			if(confirm("Are you sure want to Delete Periode records ?!")){
				return showWait();
			}else{
				return false;	
			}
		}else{
			alert("Require is empty..");
			return false;
		}*/
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}
	$(function() {
		$(".select2").select2();
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#ket_tanggal" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#ket_tanggal" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker3", "datepicker4");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}

</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Periode Cut Off Payroll </p>

<?php
	if(!isset($msg)){
		$msg="";
	}
	if($msg){
?>

<div class="message-error">
	<?php echo $msg; ?>
</div>

<script>
	setTimeout("$('.message-error').fadeOut(2500)", 3500);
</script>

<?php
	}
?>

<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayprocessaparemeter.php&action=change" runat="server" method="post">
	<div id="container">
		<div style="border:1px solid #CCC; width:850px; overflow:auto">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="2" class="title_in_box1">Process Information</td>
				</tr>
				<input type="hidden"  value="<?php echo $idx_data;?>" name="idx" id="idx"/>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
					<td width="123" height="27"><strong>Company</strong></td>
					<td width="713">
						<?php
							if(strtolower(getMyCookies("keico_username"))=="everyone"){
						?>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $companyid;?>" name="companyid" id="companyid" readonly size="34"/>
						<?php
							}else{
						?>
								<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
								  <?php 
									//echo $companyid;
									$comp= explode(",",$companyid);
									$i=0;
									
									if (!empty($companyid)){
										$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
									}else{
										$sqlquery="SELECT * FROM `tbtcompanya`";
										?><option value="" >*</option><?php
									}
									
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
										$compName=$data['companyname'];
										$companys=$data['companyid'].','.$data['companyname'];
										$find=array_search($compName,$ArrComp);
										if($find){
											$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
											echo "<option value='$companys' $ya> $compName</option>";
										}
									}
								?>
								</select>
						<?php
							}
						?>
					</td>
				
				
				<tr>
					<td height="27" scope="row"><strong>Periode</strong></td>
					<td>
						<!--<select class="textbox" name="from_month" onChange="frmPayroll.submit();">-->
						<select class="textbox" name="from_month">
						<?php
							for($i=1;$i<=12;$i++){
								if($i==$from_month) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
							}
							?>
							</select class="textbox">
							  <!--<select class="textbox" name="from_years" onChange="frmPayroll.submit();">-->
							  <select class="textbox" name="from_years">
								<?php
							for($i=1995;$i<=date("Y") + 1;$i++){
								if($i==$from_years) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						?>
					  </select class="textbox"> </td>
				</tr>
				<tr>
					<td height="27"><strong>Cut Off</strong></td>
					<td>
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align='top'> 
						&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();" align='top'>
					</td>
				</tr>
				
				<tr>
					<td height="27" scope="row"><strong>Process</strong></td>
					<td><select class="textbox" name="process" >
						<?php
							$processes=array(1 => "Salary Slip","THR","Bonus","Overtime");
							for ($i=1;$i<=4;$i++){
								$ya=($process==$i)?"selected":"";
								echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
							}
						?>
					</select class="textbox">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
				</tr>

				
				
				<tr>
					<td width="123" height="27" scope="row"><strong>Category</strong></td>
					<td width="713"><select name="category" id="category" onChange="changePeriode();">
					  <option value="">==Select One==</option>
					  <?php
						//$arrcat=array(1 => "1,Monthly");//, "2,Daily");
						$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
						for ($i=1; $i <= count($arrcat); $i++){
							$categoryid=$arrcat[$i];
							$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
							echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
						}
					?>
					  </select>
					  <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
					  </td>
				</tr>
				
				<tr>
					<td width="136" height="25"><strong>Division</strong></td>
					<td>
						<?php
							$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY `tbtdivisiona`.`divisionname` ASC";				
							$Rquery=sql_query($sqlquery);
						?>
						<select name="empiddiv[]" id="empiddiv[]" class="form-control select2" multiple="multiple" data-placeholder="Select Multiple Division" style="width: 80%;" >
						<?php while($r=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
						?>	
						  <option <?php if(array_search($r['divisionid'],$divid)){echo "selected='selected'";}?>><?php echo $r['divisionid']."=>".$r['divisionname'];?></option>
						  
					  <?php } ?>
						</select>
					</td>
				</tr>
				
				<tr>
					<td><strong>Proportional Salary</strong></td>
					<td><input type="number" onkeyup='CleanSpecialChar(this.value,this);' oninput="maxLengthCheck(this)" maxlength="2" name="pembagi" value="<?php echo $pembagi;?>"/>Pembagi dalam gaji proportional</td>
				</tr>

				<tr>
					<td><strong>Number of Days</strong></td>
					<td><input type="number" onkeyup='CleanSpecialChar(this.value,this);' oninput="maxLengthCheck(this)" maxlength="2" name="jum_hari" value="<?php echo $jum_hari;?>"/>Jumlah Hari dalam Cutoff</td>
				</tr>
				
				<!--<tr>
					<td><strong>Keterangan Tempat</strong></td>
					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="ket_tempat" value="<?php echo $ket_tempat;?>"/></td>
				</tr>
				
				<!--<tr>
					<td><strong>Keterangan Tanggal</strong></td>
					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="ket_tanggal" id="ket_tanggal" value="<?php echo $ket_tanggal;?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align='top'></td>
				</tr>-->
				
				<tr style="display:none">
					<td height="27" scope="row"><strong>Type</strong></td>
					<td><select class="textbox" name="type" id="type">
						<?php
							$type=array(1 => "Lock","UnLock");
							
							for ($i=1;$i<=2;$i++){
								$ya=($type==$i)?"selected":"";
								echo "<option value=\"$i\" $ya> ".$type[$i]."</option>";
							}
						?>
						</select class="textbox">
					  --&gt;<strong>Password 
					  <input type="password" name="code" id="code">
					  </strong></td>
				</tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
			</table>
		</div>
		<div style="border:1px solid #CCC; width:850px; overflow:auto">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="2" class="title_in_box2">Periode Payroll List</td>
				</tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
				<table>
				<tr>
					<td width="42" height="27" scope="row"><strong>Month</strong></td>
					<td width="100">
						<select class="textbox" name="from_month2" onChange="frmPayroll.submit();">
						<?php
							if(isset($_GET['month'])){
								$from_month2=$_GET['month'];
							}

							
							for($i=1;$i<=12;$i++){
								if($i==$from_month2) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
							}
							
						 ?>
						</select class="textbox">
					</td>

					<td width="42" height="27" scope="row"><strong>Year</strong></td>
					<td width="100">
						<select class="textbox" name="from_years2" onChange="frmPayroll.submit();">
						<?php
							if(isset($_GET['year'])){
								$from_years2=$_GET['year'];
							}
							for($i=1995;$i<=date("Y") + 1;$i++){
								if($i==$from_years2) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						 ?>
						</select class="textbox">
					</td>
					
					
					<td width="42" height="27" scope="row"><strong>Process</strong></td>
					<td width="150">
						<select class="textbox" name="proc2" onChange="frmPayroll.submit();">
						<?php
							if(isset($_GET['process'])){
								$proc2=$process;
							}
							$processes=array(0 =>"", "Salary Slip","THR","Bonus","Overtime");
							for ($i=0;$i<=4;$i++){
								$ya=($proc2==$i)?"selected":"";
								echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
							}
						?>
						</select class="textbox">
					</td>
					
					<td width="42" height="27" scope="row"><strong>Category</strong></td>
					<td width="400">
						<select class="textbox" name="catselect" onChange="frmPayroll.submit();">
						<?php
							if(isset($_GET['category'])){
								$catselect=$_GET['category'];
							}
							$cat_s=array(0 =>"", "Staff","Operator","Harian Lepas");
							for ($i=0;$i<=3;$i++){
								$ya=($catselect==$i)?"selected":"";
								echo "<option value=\"$i\" $ya> ".$cat_s[$i]."</option>";
							}
						?>
						</select class="textbox">
					</td>

					
					
				</tr>
				</table>
				<tr>
					<td colspan="2" scope="row"><?php
						$n=0;
						$arrmonth=array(1=>'January','February','March','April','May','June','July','August','September','October','November',
						'December');
						$arrprocess=array(1=>'Salary Slip','THR','Bonus','Overtime');
						echo "<table border='1' cellpadding='0' cellspacing='0' style='border-collapse: collapse;'><tr bgcolor='#F3F3F3'>
						<th height='25' style='min-width: 100px; padding: 5px;'>Action</th>
						<th height='25' style='min-width: 100px; padding: 5px;'>Company</th>										
						<!--<th style='min-width: 125px; padding: 5px;'>Periode</th>-->
						
						<th style='min-width: 35px; padding: 5px;'>Month</th>
						<th style='min-width: 55px; padding: 5px;'>Year</th>
						<th style='min-width: 55px; padding: 5px;'>Cut in</th>
						<th style='min-width: 55px; padding: 5px;'>Cut Out</th>
						<th style='min-width: 75px; padding: 5px;'>Process</th>		
						<th style='min-width: 75px; padding: 5px;'>Category</th>
						<th style='min-width: 190px; padding: 5px;'>Division</th>
						<th style='min-width: 55px; padding: 5px;'>Prop Salary</th>
						<th style='min-width: 55px; padding: 5px;'>Jum Hari</th>
						</tr>";
						
						if(isset($_GET['year'])){
							$from_years2=$_GET['year'];
						}
						
						if(isset($_GET['process'])){
							$proc2=$_GET['process'];
						}
						// echo "767 =>".$proc2."<br/>";
						if(isset($_GET['category'])){
							$catselect=$_GET['category'];
						}
						
						
						if ($proc2>0){
							$str="SELECT * FROM `tbpayprocessaperiode` where `year_periode`='$from_years2' ".$query_company." and `process`='$proc2'";

							if ($catselect>0){
								if ($catselect==1){
									$datas="1,Staff";
								}elseif ($catselect==2){
									$datas="2,Operator";
								}elseif ($catselect==3){
									$datas="3,Harian Lepas";
								}

								$str.=" and `category`='$datas'";
							}
						}else{
							$str="SELECT * FROM `tbpayprocessaperiode` where `year_periode`='$from_years2' ".$query_company." ";
							if ($catselect>0){
								if ($catselect==1){
									$datas="1,Staff";
								}elseif ($catselect==2){
									$datas="2,Operator";
								}elseif ($catselect==3){
									$datas="3,Harian Lepas";
								}

								$str.=" and `category`='$datas'";
							}
						}
						$str.=" ORDER BY datetl";
						
						$sql=sql_query($str);
						while ($data=sql_fetch_array($sql,MYSQLI_ASSOC)){	
							$n++;				
							$prd=$data['periode']==""?"--":$data['periode'];								
							$month=$data['month_periode'];
							$proc=$data['process'];
							$pembagi=$data['pembagi'];
							$jum_hari=$data['jum_hari'];
							$div=explode(",",$data['divisionid']);
							$divname='';
							for ($jj=0;$jj<=count($div)-1;$jj++){
								$sqlcek="SELECT * FROM `tbtdivisiona` where `divisionid`='".$div[$jj]."'";				
								$rcek=sql_query($sqlcek);
								$dcek=sql_fetch_array($rcek,MYSQLI_ASSOC);
								
								if ($jj==0){
									$divname.=$dcek['divisionname'];
								}else{
									$divname.=",".$dcek['divisionname'];
								}
							}
							$link="$uri?menu=tbpayprocessaparemeter.php&action=selectmonth&category=".$data['category']."&periode=".$data['periode']."&month=".$month."&year=".$data['year_periode']."&process=".$proc."&datefr2=".$data['datefr']."&datetl2=".$data['datetl']."&idxdata=".$data['idx_data'];	
							?>
							<!--<tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" onClick="gotoLink('<?php echo $link;?>');">-->
							<tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" >
								<?php
								list($idcompany,$nmcompany)=explode(",",$data['companyid']);
								list($idcategory,$nmcategory)=explode(",",$data['category']);
								?>
								<td height="25" style="padding: 5px;">
									<input type="checkbox" name="chk[<?php echo $n;?>]"/>
								
									<input type="text" name="idxx[<?php echo $n;?>]" value="<?php echo $data['idx_data'];?>" style="display:none;"/>
								</td>	
								<td height="25" style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $nmcompany;?></td>	
									<!--<td style='padding: 5px;'>$prd</td>-->
									
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $arrmonth[$month];?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $data['year_periode'];?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo date('d-M-Y',strtotime($data['datefr']));?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo date('d-M-Y',strtotime($data['datetl']));?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $arrprocess[$proc];?></td>	
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $nmcategory;?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $divname;?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $pembagi;?></td>
								<td style="padding: 5px;" onClick="gotoLink('<?php echo $link;?>');"><?php echo $jum_hari;?></td>
							</tr>
							<?php
						}
						echo "</table>";
						?>&nbsp;
						<input type="text" name="CHNum" value="<?php echo $n;?>" style="display:none;"/>
					</td>
				 </tr>
				<tr>
					<td height="5" colspan="2"></td>
				</tr>
			</table>
		</div>
		<div style="clear:both; height:10px;"></div>
		<div style="border:1px solid #CCC; width:850px; overflow:hidden">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box2"></td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
				<tr>
					<td class="asADS">
						<?php if($fnmu=='c'){ ?>
						<input type="submit" name="save" id="process" value="<?php echo $btnss;?>" onClick="return tanya();" class="button_add" /> 
						<?php
						}
						?>
						
						<?php if($fnmd=='c'){ ?>
						<input type="submit" name="delete" id="delete" value="Delete" onClick="return tanyadelete();" class="button_delete" /> 
						<?php
						}
						?>
						
						<input type="submit" name="clear" id="clear" value="Clear"  class="button_delete" />
						<span style="color:#F00; font-weight:bold;">* = Require</span>
					</td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
			</table>
		</div>
	</div>
	<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
