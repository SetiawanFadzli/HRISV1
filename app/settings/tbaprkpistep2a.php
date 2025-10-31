<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprkpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:{$_SERVER['PHP_SELF']}?menu=tbaprkpilista.php"); exit;}
	
	$idkpi=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$companyid=getMyCookies("companyappraisal");
	$divisionid=getMyCookies("divisionappraisal");
	$positionid=getMyCookies("positionappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	$dt1=getMyCookies("dt1appraisal");
	$dt2=getMyCookies("dt2appraisal");
	$dt2=getMyCookies("dt2appraisal");
	$appraisaltype=getMyCookies("appraisaltype");
	
	if(!empty($idkpi)){
		$str="select * from `tbaprkpia_b` where `idkpi`='$idkpi'";
		$q=sql_query($str);			
		$data=sql_fetch_array($q,MYSQLI_ASSOC);
		if ($data){
			$countquest=$data['count_kpi'];
			$totalweight=$data['weight_kpi'];
			$countquestc=$data['count_competency'];
			$totalweightc=$data['weight_competency'];
			
		}else{
		
			$levelusr=$_POST['levelusr'];
			if(!empty($levelusr)){
				if ($levelusr=='SpvUp') {
					$totalweight="70";
				}elseif ($levelusr=='Staff') {
					$totalweight="80";
				}				
				$str="select * from `tbaprcomtbla` WHERE `levelusr`='$levelusr' ";
				$q=sql_query($str);			
				$data=sql_fetch_array($q,MYSQLI_ASSOC);
				if ($data){
					$countquestc=$data['countcomp'];
					$totalweightc=$data['totweight'];
				}
			}
			
		}
	}
	
	if(empty($idkpi)){
		echo "<script language='javascript'>window.location='{$_SERVER['PHP_SELF']}?menu=tbaprkpilista.php';</script>";
	}
	
	if ($_POST["btncancel"]){		
		emptyCookies();
		
		echo "<script language='javascript'>window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpilista.php';</script>";
		exit;
	}
	
	if ($_POST["btnnext"]){
		$terr=0;		
		
		//KPI SET
		//$countquest=(!empty($_POST["countquest"]))?($_POST["countquest"]):$countquest;
		$countquest=$_POST["countquest"];		
		if($countquest>100)$countquest=100;
		$totalweight=intval($_POST['totalweight']);
		$ttl_kpisubweight=intval($_POST['ttl_kpisubweight']);
		if ($totalweight<1){
			$msg.="   Total Weight KPI Threat ...\\n";
			$terr++;
		}
		
		if ($ttl_kpisubweight>$totalweight){
			$msg.="   Cek Total KPI Weight...\\n";
			$terr++;
		}elseif ($ttl_kpisubweight<$totalweight){
			$msg.="   Total KPI Weight < ".$totalweight."..\\n";
			$terr++;
		}
		
		
		$kpiindicator=array("");
		$kpitype=array("");	
		$kpitarget=array("");
		$kpiweight=array("");	
		$kpiunit=array("");

		$kpiindicatorquest="";	
		$kpitypequest="";
		$kpitargetquest="";
		$kpiweightquest="";
		$kpiunitquest="";

		for($i=1;$i<=$countquest;$i++){	
			$kpiindicator[$i]=$_POST["kpiindicator".$i];
			$kpitype[$i]=$_POST["kpitype".$i];
			$kpitarget[$i]=$_POST["kpitarget".$i];
			$kpiweight[$i]=$_POST["kpiweight".$i];
			$kpiunit[$i]=$_POST["kpiunit".$i];			
			
			$kpiindicatorquest.=$kpiindicator[$i]."^%";
			$kpitypequest.=$kpitype[$i]."^%";
			$kpitargetquest.=$kpitarget[$i]."^%";
			$kpiweightquest.=$kpiweight[$i]."^%";
			$kpiunitquest.=$kpiunit[$i]."^%";

			if (empty($kpiindicator[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Indicator threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpitype[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Type threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpitarget[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Target threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpiweight[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Weight threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			
		}
				
		//competency
		$countquestc=$_POST["countquestc"];		
		if($countquestc>100)$countquestc=100;
		$ttl_kpisubweightc=intval($_POST['ttl_kpisubweightc']);
		$totalweightc=intval($_POST['totalweightc']);
		if ($totalweightc<1){
			$msg.="   Total Weight Competency Threat ...\\n";
			$terr++;
		}
		
		if ($ttl_kpisubweightc>$totalweightc){
			$msg.="   Cek Total Competency Weight...\\n";
			$terr++;
		}elseif ($ttl_kpisubweightc<$totalweightc){
			$msg.="   Total Competency Weight < ".$totalweightc."..\\n";
			$terr++;
		}
		
		$dtotalweight=$totalweight+$totalweightc;
		if ($dtotalweight>100){
			$msg.="   Cek Sum Total KPI and Total Competency more than 100%...\\n";
			$terr++;
		}elseif ($dtotalweight<100){
			$msg.="   Cek Sum Total KPI and Total Competency smaller than 100%...\\n";
			$terr++;
		}
		

		$kpiindicatorc=array("");		
		$kpitargetc=array("");
		$kpiweightc=array("");	
		$kpiunitc=array("");

		$kpiindicatorcquest="";			
		$kpitargetcquest="";
		$kpiweightcquest="";
		$kpiunitcquest="";

		for($i=1;$i<=$countquestc;$i++){	
			$kpiindicatorc[$i]=$_POST["kpiindicatorc".$i];			
			$kpitargetc[$i]=$_POST["kpitargetc".$i];
			$kpiweightc[$i]=$_POST["kpiweightc".$i];
			$kpiunitc[$i]=$_POST["kpiunitc".$i];			
			
			$kpiindicatorcquest.=$kpiindicatorc[$i]."^%";			
			$kpitargetcquest.=$kpitargetc[$i]."^%";
			$kpiweightcquest.=$kpiweightc[$i]."^%";
			$kpiunitcquest.=$kpiunitc[$i]."^%";

			if (empty($kpiindicatorc[$i])){
				if($non!=$i){
					$msg.="   No. $i Competency threat...\\n";
					$non=$i;$terr++;
				}
			}			
			
			if (empty($kpitargetc[$i])){
				if($non!=$i){
					$msg.="   No. $i Competency Target threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpiweightc[$i])){
				if($non!=$i){
					$msg.="   No. $i Competency Weight threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			
		}
		if (!empty($msg)){	
			
			if($terr>4){
				echo "<script language='javascript'>alert ('Save Error :\\n   Require is empty..\\n   $terr No. Quest threat..');</script>";
			}else{
				echo "<script language='javascript'>var msg='Save Error :\\n';msg=msg + '".$msg."';alert (msg);</script>";
			}

		}else{
			$success=1;	
			$kpiindicatorquest=substr($kpiindicatorquest, 0, strlen($kpiindicatorquest) - 2);
			$kpitypequest=substr($kpitypequest, 0, strlen($kpitypequest) - 2);
			$kpitargetquest=substr($kpitargetquest, 0, strlen($kpitargetquest) - 2);
			$kpiweightquest=substr($kpiweightquest, 0, strlen($kpiweightquest) - 2);
			$kpiunitquest=substr($kpiunitquest, 0, strlen($kpiunitquest) - 2);
			
			$kpiindicatorcquest=substr($kpiindicatorcquest, 0, strlen($kpiindicatorcquest) - 2);		
			$kpitargetcquest=substr($kpitargetcquest, 0, strlen($kpitargetcquest) - 2);
			$kpiweightcquest=substr($kpiweightcquest, 0, strlen($kpiweightcquest) - 2);
			$kpiunitcquest=substr($kpiunitcquest, 0, strlen($kpiunitcquest) - 2);
						
			setMyCookies("kpiindicatorquest", $kpiindicatorquest);
			setMyCookies("kpitotalweight", $totalweight);
			setMyCookies("kpitypequest", $kpitypequest);
			setMyCookies("kpitargetquest", $kpitargetquest);
			setMyCookies("kpiweightquest", $kpiweightquest);			
			setMyCookies("kpiunitquest", $kpiunitquest);
			
			setMyCookies("kpiindicatorcquest", $kpiindicatorcquest);			
			setMyCookies("kpitotalweightc", $totalweightc);
			setMyCookies("kpitargetcquest", $kpitargetcquest);
			setMyCookies("kpiweightcquest", $kpiweightcquest);			
			setMyCookies("kpiunitcquest", $kpiunitcquest);

			echo "<script language='javascript'>window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpistep3a.php&idkpi=$idkpi';</script>"; 
		}
	}
	
	if($_GET["actionprocess"]=="back"){
		$numarr=explode("^%", getMyCookies("kpiindicatorquest"));
		$kpiindicatorarr=explode("^%", getMyCookies("kpiindicatorquest"));
		$kpitypearr=explode("^%", getMyCookies("kpitypequest"));
		$kpitargetarr=explode("^%", getMyCookies("kpitargetquest"));
		$kpiweightarr=explode("^%", getMyCookies("kpiweightquest"));
		$kpiunitarr=explode("^%", getMyCookies("kpiunitquest"));
		
		for($i=1;$i<=count($numarr);$i++){
			$kpiindicator[$i]=$kpiindicatorarr[$i - 1];
			$kpitype[$i]=$kpitypearr[$i - 1];
			$kpitarget[$i]=$kpitargetarr[$i - 1];
			$kpiweight[$i]=$kpiweightarr[$i - 1];
			$kpiunit[$i]=$kpiunitarr[$i - 1];
		}
		
		$countquest=count($numarr);
		
		clearMyCookies("kpiindicatorquest");
		clearMyCookies("kpitypequest");
		clearMyCookies("kpitargetquest");
		clearMyCookies("kpiweightquest");		
		clearMyCookies("kpiunitquest");

	}
	
	function emptyCookies(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");	
		clearMyCookies("appraisaltype");	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Competency Editor -> Step 2</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
var XMLHttpRequestObject = false;
if (window.XMLHttpRequest) {
	XMLHttpRequestObject = new XMLHttpRequest();
} else if (window.ActiveXObject) {
	XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
}

function getquest()
{
	var obj = document.getElementById("quest");
	var oForm= document.forms['frmAprsl'];
	var sBody = getRequestBody(oForm);
	XMLHttpRequestObject.open("POST", "function_file/function_kpi.php?processquest=1", true);
	XMLHttpRequestObject.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	XMLHttpRequestObject.onreadystatechange = function(){
		if (XMLHttpRequestObject.readyState == 4 &&	XMLHttpRequestObject.status == 200) {
			obj.innerHTML = XMLHttpRequestObject.responseText;	
		}
	}		
	XMLHttpRequestObject.send(sBody);
}

function getquestc()
{
	var obj = document.getElementById("questc");
	var oForm= document.forms['frmAprsl'];
	var sBody = getRequestBody(oForm);
	XMLHttpRequestObject.open("POST", "function_file/function_competency.php?processquest=1", true);
	XMLHttpRequestObject.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	XMLHttpRequestObject.onreadystatechange = function(){
		if (XMLHttpRequestObject.readyState == 4 &&	XMLHttpRequestObject.status == 200) {
			obj.innerHTML = XMLHttpRequestObject.responseText;	
		}
	}		
	XMLHttpRequestObject.send(sBody);
}

function encodeNameAndValue(sName, sValue) {
	var sParam = encodeURIComponent(sName);
	sParam += "=";
	sParam += encodeURIComponent(sValue);
	return sParam;
}

function getRequestBody(oForm) {
	//array to hold the params
	var aParams = new Array();
	
	//get your reference to the form
	var oForm = oForm;
	//iterate over each element in the form
	for (var i=0 ; i < oForm.elements.length; i++) {
	//get reference to the field
	var oField = oForm.elements[i];
	//different behavior based on the type of field
	switch (oField.type) {
	//buttons - we don’t care
		case "button":
		case "submit":
		case "reset":
			break;
		//checkboxes/radio buttons - only return the value if the control is checked.
		case "checkbox":
		case "radio":
			if (!oField.checked) {
				break;
			}
		//text/hidden/password all return the value
		case "text":
		case "hidden":
		case "password":
			aParams.push(encodeNameAndValue(oField.name, oField.value));
			break;
		//everything else
			default:
			switch(oField.tagName.toLowerCase()) {
			case "select":
				aParams.push(encodeNameAndValue(oField.name, oField.options[oField.selectedIndex].value));
				break;
				default:
				aParams.push(encodeNameAndValue(oField.name, oField.value));
			}
		}
	}
	return aParams.join("&");
}

	function KPI_autoSUM(){
	  	var kpisubweight=new Array();
		var row1=0;
	  	var ttl_kpisubweight=0;
	  
	  	row1=parseFloat(document.getElementById("row1").value);
		
	  	for (i=1;i<=row1;i++){
			if(document.getElementById("kpiweight"+i)==""){
				kpisubweight[i]=0;
			}else{
				kpisubweight[i]=parseFloat(document.getElementById("kpiweight"+i).value);
			}
	 	 }
	  
	  	for (i=1;i<=row1;i++){
			ttl_kpisubweight=ttl_kpisubweight + kpisubweight[i];
	  	}
		
	  	document.getElementById("ttl_kpisubweight").value=ttl_kpisubweight;
	}
	
	function KPI_autoSUMC(){
	  	var kpisubweightc=new Array();
		var row2=0;
	  	var ttl_kpisubweightc=0;
	  
	  	row2=parseFloat(document.getElementById("row2").value);
		
	  	for (i=1;i<=row2;i++){
			if(document.getElementById("kpiweightc"+i)==""){
				kpisubweightc[i]=0;
			}else{
				kpisubweightc[i]=parseFloat(document.getElementById("kpiweightc"+i).value);
			}
	 	 }
	  
	  	for (i=1;i<=row2;i++){
			ttl_kpisubweightc=ttl_kpisubweightc + kpisubweightc[i];
	  	}
	  
	  	document.getElementById("ttl_kpisubweightc").value=ttl_kpisubweightc;
	}

	function ajax_change(){
		var levelusr=$("#levelusr").val();
		
		$.ajax({
			type:"POST",
			url:"Setting.php?menu=tbaprkpistep2a.php",
			data:"levelusr="+levelusr
		});
	}
	
</script>
</head>

<body onLoad="document.getElementById('countquest').focus();">
<?php	
	if ($success!=1){
?>
<p class="title_top_content">
Add KPI &nbsp;(Step 2 / 3)</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprkpistep2a.php&idkpi=<?php echo $idkpi;?>" name="frmAprsl">
  	
  <table width="580" border="0" cellpadding="" cellspacing="2" style="border:1px solid #CCC">
	<tr>
		<td height="27" scope="row" style="padding:0">
			<table width="100%" border="0" cellpadding="2" cellspacing="2">
				<tr>
					<td height="30" > <strong> level User</strong> </td>
					<td valign="top" style="padding-bottom:3px"><strong>

						<select name="levelusr" id="levelusr" class="select" onChange="frmAprsl.submit();">
							<option value=""></option>
						<?php 

						$arrPos=array(1=>"SpvUp","Staff");

						for($j=1;$j<=count($arrPos);$j++){ 
							$pos=$arrPos[$j];
							$ya=(strtolower($pos) == strtolower($levelusr))?"selected":"";
							echo "<option value=\"$pos\" $ya> $pos</option>";
						} 

						?>
						</select>

						</strong>
					</td>
				</tr>
			</table>
		<td>
	</tr>
    <tr>
      <td height="30" class="title_in_box1">Configuration KPI</td>
   </tr>
    <tr>
      <td height="5"></td>
    </tr>
	
    <tr>
		<td height="27" scope="row" style="padding:0">
			<table width="100%" border="0" cellpadding="2" cellspacing="2">
				<tr>
					<td width="80" height="25" bgcolor="#FFFFCC"><strong>Count KPI</strong></td>
					<td width="" bgcolor="#FFFFCC"><input name="countquest" type="text" onkeyup='CleanSpecialChar(this.value,this);getquest();' id="countquest" onChange="getquest();" value="<?php echo $countquest;?>" size="3" maxlength="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
					</td>
					<td width="80" height="25" bgcolor="#FFFFCC"><strong>KPI Weight</strong></td>
					<td width="" bgcolor="#FFFFCC"><input name="totalweight" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="totalweight" value="<?php echo $totalweight;?>" size="3" maxlength="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
					 </td>
				</tr>
			</table>
		</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
</table>
<br />
<div id="quest">
  <?php include "function_file/function_kpi.php";?>
</div>

<table width="580" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
    <tr>
      <td height="30" class="title_in_box1">Configuration Competency</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
	
    <tr>
    <td height="27" scope="row" style="padding:0">
		<table width="100%" border="0" cellpadding="2" cellspacing="2">
			<tr>
				<td width="130" height="5" bgcolor="#FFFFCC"><strong>Count Competency</strong></td>
				<td width="" bgcolor="#FFFFCC"><input name="countquestc" type="text" onkeyup='CleanSpecialChar(this.value,this);getquestc();' id="countquestc" onChange="getquestc();" value="<?php echo $countquestc;?>" size="3" maxlength="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
				</td>
				<td width="130" height="5" bgcolor="#FFFFCC"><strong>Competency Weight</strong></td>
				<td width="" bgcolor="#FFFFCC"><input name="totalweightc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="totalweightc" value="<?php echo $totalweightc;?>" size="3" maxlength="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
				</td>
			</tr>
		</table>
	</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
</table>
<br />
<div id="questc">
  <?php include "function_file/function_competency.php";?>
</div>

<table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <td height="40"><input type="submit" name="btnnext" id="btnnext" class="button_add" value="Next" />
            <?php
		  	if ($_GET['action']=="edit"){
		  ?>
            <input type="button" name="btnback" id="btnback" value="Back" class="button_other" onclick="window.location='settings.php?menu=tbaprkpieditstep1a.php&idkpi=<?php echo $idkpi;?>&amp;action=back'" />
            <?php
			}else{
		 ?>
            <input type="button" name="btnback" id="btnback" value="Back" class="button_other" onclick="window.location='settings.php?menu=tbaprkpistep1a.php&action=back'" />
            <?php
			}
		 ?>
            <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel" />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#F00">* Required &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
    </table>
	
</form>
<?php
	}else{
		echo "<span style='line-height:18px;'>The Questioner for ID Questioner <strong>$idkpi</strong> has been save... <br />
		klik <a href='settings.php?menu=tbaprkpilista.php'>finish</a> for back to list...</span>";
	}
?>


</body>
</html>
