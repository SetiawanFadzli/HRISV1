<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	session_start();
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprkpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:{$_SERVER['PHP_SELF']}?menu=tbaprkpilista.php"); exit;}
	
	if(empty($_GET["idkpi"])){
		echo "<script language='javascript'>window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpilista.php';</script>";
	}
	
	//echo "masuk3 ".$_POST["datepicker"]." 1 ".$datepicker." 2 ".$dt1." 3 ".$_POST["$dt1"]." 4 ".getMyCookies("datepicker")."<br/>";//exit;
	$keicousername=getMyCookies("keico_username");
	
	$idkpi=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$companyid=getMyCookies("companyappraisal");
	$divisionid=getMyCookies("divisionappraisal");
	$positionid=getMyCookies("positionappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	
	$kpiindicatorquest=getMyCookies("kpiindicatorquest");
	$questindicatorarr=getMyCookies("questindicatorarr");
	$jumlahsubquest=getMyCookies("jumlahsubquest");
	
	// echo "31 =>".$jumlahsubquest."<br/>";
	
	
	if(!empty($idkpi)){
		$str="select * from `tbaprkpicona_b` where `idkpi`='$idkpi'";
		$q=sql_query($str);			
		$data=sql_fetch_array($q,MYSQLI_ASSOC);
		
		// echo "41 =>".$data['kpiname']."<br/>";
		
		// $_SESSION["emplistconapr_".$keico_username]="";
		if ($data){
			// echo "40 <br/>";
			$namekpi=$data['kpiname'];
			$descrkpi=$data['kpi_descr'];
			$datepicker=$data['startdate'];
			$datepicker=($datepicker=="0000-00-00")?($_POST["datepicker"]):$datepicker;
			
			$datepicker2=$data['enddate'];
			$datepicker2=($datepicker2=="0000-00-00")?($_POST["datepicker2"]):$datepicker2;
			$appraisaltype=$data['type_apr'];
			
			$lists=@explode(",", $data['attendee']);
			// echo "56 =>".$data['attendee']."<br/>";
			// echo "57 =>".count($lists)."<br/>";
			// $attendee=$data['attendee'];
			$_SESSION["emplisttra_".$keicousername]=$data['attendee'];
			$typereport=$data['typereport'];
			//echo "kpix ".$datepicker." 2 ".$datepicker2."<br/>";
		}else{
			$namekpi=(!empty($_POST["namekpi"]))?($_POST["namekpi"]):$namekpi;
			$descrkpi=(!empty($_POST["descrkpi"]))?($_POST["descrkpi"]):$descrkpi;
			$datepicker=(!empty($_POST["datepicker"]))?($_POST["datepicker"]):$datepicker;
			$dt1=$datepicker;
			$datepicker2=(!empty($_POST["datepicker2"]))?($_POST["datepicker2"]):$datepicker2;
			$dt2=$datepicker2;
			$appraisaltype=(!empty($_POST["appraisaltype"]))?($_POST["appraisaltype"]):$appraisaltype;
			$typereport=(!empty($_POST["typereport"]))?($_POST["typereport"]):$typereport;
		}
	}
	$depttra=$_POST['depttra'];
	$namekpi=(!empty($namekpi))?($namekpi):$_POST["namekpi"];
	$descrkpi=(!empty($descrkpi))?($descrkpi):$_POST["descrkpi"];
	$datepicker=(!empty($datepicker))?($datepicker):$_POST["datepicker"];
	$dt1=$datepicker;
	$datepicker2=(!empty($datepicker2))?($datepicker2):$_POST["datepicker2"];
	$dt2=$datepicker2;
	$appraisaltype=(!empty($appraisaltype))?($appraisaltype):$_POST["appraisaltype"];
	
	if($_POST["btnsave"]){
		$tselected=1;
		$attendee=$_SESSION["emplistapr_".$keicousername];	
		//echo "kpi ".$idkpi." 1: ".$namekpi." 2: ".$datepicker." 3: ".$appraisaltype." 4: ".$attendee." 5: ".$_SESSION["emplistapr_".$keico_username]." 6: ".$s1[2]."<br/>";exit;
		
		if($tselected==0){
			$msg="No Employee selected..";
		}else{
			$dt1Ym = substr($dt1,0,7);
			$dt2Ym = substr($dt2,0,7);
			
			$querykpi="'".$keicousername."','".date('Y-m-d H:i:s')."','',''";	
			
			$str="select * from `tbaprkpicona_b` where `idkpi`='$idkpi'";
			$q=sql_query($str);			
			$data=sql_fetch_array($q,MYSQLI_ASSOC);
			if ($data){
				$querykpi="'".$data['createby']."','".$data['createdate']."','".$keicousername."','".date('Y-m-d H:i:s')."'";	
				
				$idkpi=$data['idkpi'];
										
				//Hapus KPIutama
				$str="DELETE from `tbaprkpicona_b` where `idkpi`='$idkpi'";
				//echo "str ".$str."<br>";exit;
				sql_query($str);			

				//Hapus KPIdetail
				$str="DELETE from `tbaprkpicona_b_kpi` where `idkpi`='$idkpi'";
				sql_query($str);			
								
				//Hapus Competencydetail	
				$str="DELETE from `tbaprkpicona_b_competency` where `idkpi`='$idkpi'";
				sql_query($str);			
			}
			
			if(!empty($idkpi)){
				//save KPI
				$numarr=array("");
				$kpiindicator=array("");
				$kpitype=array("");
				$kpiweight=array("");
				$kpitarget=array("");
				$kpiunit=array("");
				$numarr=explode("^%", $kpiindicatorquest);
				$kpiindicator=explode("^%", $kpiindicatorquest);
				
				$numquest=explode("^%", $questindicatorarr);
				$questindicator=explode("^%", $questindicatorarr);
				$jumlahsubquest=explode("^%", $jumlahsubquest);
				
				$indicsub=0;
				
				for($i=0;$i<count($numarr);$i++){
					$non=$i+1;
					$query="insert into `tbaprkpicona_b_kpi` (`idkpi`, `seqno`, `kpi_indicator` ";				
					$query.=") values ";
					$query.="('$idkpi', '$non','".$kpiindicator[$i]."'";
					$query.=")";
					
					for($j=1;$j<=$jumlahsubquest[$i];$j++){
						$query2="insert into `tbaprkpicona_b_kpi_quest` (`idkpi`, `seqno`, `kpi_indicator` ";				
						$query2.=") values ";
						$query2.="('$idkpi', '$non','".$questindicator[$indicsub]."' ";
						$query2.=")";
						
						sql_query($query2);
						$indicsub++;
					}
									
					sql_query($query);
				}		
									
				//Save Competency
				$numarrc=array("");
				$kpiindicatorc=array("");
				$kpiweightc=array("");
				$kpitargetc=array("");
				$kpiunitc=array("");
				$numarrc=explode("^%", $kpiindicatorcquest);
				$kpiindicatorc=explode("^%", $kpiindicatorcquest);
				$kpitargetc=explode("^%", $kpitargetcquest);
				$kpiweightc=explode("^%", $kpiweightcquest);			
				$kpiunitc=explode("^%", $kpiunitcquest);
				
				$query="insert into `tbaprkpicona_b` (`idkpi`, `kpiname`, `kpi_descr`,`empid_assesment`,`empid`,`divisionid`,
				`deptid`,`positionid`,`titleid`,`count_kpi`,`weight_kpi`,`count_competency`,`weight_competency`,
				`startdate`,`enddate`,`type_apr`,`status_kpi`,`createby`,`createdate`,`modby`,`moddate`, `attendee`, `typereport`) values ('$idkpi', ";
				$query.="'".$namekpi."', '".$descrkpi."','','".$empid."','".$divisionid."',";
				$query.="'".$deptid."','".$positionid."','".$titleid."','".count($numarr)."',";
				$query.="'".$kpitotalweight."','".count($numarrc)."','".$kpitotalweightc."','".$datepicker."','".$datepicker2."','".$appraisaltype."','1',".$querykpi.",'$attendee', '".$typereport."')";
				
				// echo $query."<br/>";
				// exit;
				
				sql_query($query);
				// echo "135 ".$query."<br>";//exit;
				// exit;
				
			
				emptyCookies1();
				echo "<script language='javascript'>window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpiconlista.php';</script>";
			}
		}
	}else if($_POST["btncancel"]){
		emptyCookies1();
		
		echo "<script language='javascript'>window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpiconlista.php';</script>";
	}
	
	function emptyCookies1(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");	
		clearMyCookies("kpiindicatorquest");
		clearMyCookies("kpitypequest");
		clearMyCookies("kpitargetquest");
		clearMyCookies("kpiweightquest");		
		clearMyCookies("kpiunitquest");
		
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Competency Editor -> Step 3</title>
<?php echo $grabber; ?>

<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>

<script language="javascript" type="text/javascript">
	var isdrag=false;
	var x,y;
	var dobj;
	var ie=document.all;
	var nn6=document.getElementById&&!document.all;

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
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}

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
					});
				});
			}
		});
	});
	
	function viewList(){
		document.getElementById("controlFrm").style.visibility="visible";
		$("#controlFrm").show("slow");	
	}
	
	function hideList(){
		$("#controlFrm").hide("slow");	
	}
	
	function emplistAPR(varID, varValue, varAction){
		
		// alert('TES');
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_aprequesta.php?empid="+varValue+"&action="+varAction;
		
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					varIDS.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			
			XMLHttpRequestObject.send(null);
		}
	}
	
	function movemouse(e){
	  if (isdrag)
	  {
		dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
		dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
		return false;
	  }
	}
	
	function selectmouse(e){
	  var fobj       = nn6 ? e.target : event.srcElement;
	  var topelement = nn6 ? "HTML" : "BODY";
	
	  while (fobj.tagName != topelement && fobj.className != "dragme")
	  {
		fobj = nn6 ? fobj.parentNode : fobj.parentElement;
	  }
	
	  if (fobj.className=="dragme")
	  {
		isdrag = true;
		dobj = document.getElementById("controlFrm");
		tx = parseInt(dobj.style.left+0);
		ty = parseInt(dobj.style.top+0);
		x = nn6 ? e.clientX : event.clientX;
		y = nn6 ? e.clientY : event.clientY;
		document.onmousemove=movemouse;
		return false;
	  }
	}
	document.onmousedown=selectmouse;
	document.onmouseup=new Function("isdrag=false");
	
	function show_sel(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text + "\n"; 
		}
	  }
	  document.getElementById("ta").value = selected;
	}
	function show_sel2(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text +  ","; 
		}
	  }
	  document.getElementById("ta2").value = selected;
	}
			
	function showCombo(id){
		if($("#comboBox").css("display") == "none"){
			var value=(parseInt(id.replace("hourBox", "")) + 5).toString();
			var splits=value.split(":", 1);
			var hour=parseInt(splits[0]) - 1;
			var hourA=(parseInt(splits[0]) - 1) + 0.25;
			var hourB=parseInt(splits[0]) + (1 - 0.25);
			
			var node=document.getElementById("comboBox");
			
			while (node.firstChild) {
				 node.removeChild(node.firstChild);
			}
			
			var h=0;
			
			for(i=hourA; i <= hourB; i+=0.25){ 
				h++;
				
				var text=i.toString();
				
				var splits2=text.split(".", 2);
				var hour2=splits2[0];
				var minute2=parseFloat("0." + splits2[1]) * 60;
				minute2=minute2.toString();
				
				if(hour2.length == 1)
					var newH="0" + hour2;
				else
					var newH=hour2;
				
				if(minute2.length == 1)
					var newM="0" + minute2;
				else
					var newM=minute2;
					
				text=newH + ":" + newM;
				var element=document.createElement("div");	
				element.id="optionBox" + h;					
				element.appendChild(document.createTextNode(text)); 
				node.appendChild(element);
				
				var onClick="document.getElementById('" + id + "').value='" + text + "';";
				onClick+="document.getElementById('comboBox').style.display='none';";
				
				$("#" + element.id).css({border: "1px solid #666", background: "#FFF", padding: "3px"});
				$("#" + element.id).attr("onMouseOver", "this.style.backgroundColor='#FFFFCC'; this.style.cursor='pointer';");
				$("#" + element.id).attr("onMouseOut", "this.style.backgroundColor='#FFF';");
				$("#" + element.id).attr("onClick", onClick);
			}
			
			node.style.display="block";
			rePostBox(id);
		} else {
			closeBox();	
		}
	}
				
		function rePostBox(id){
			var h=$("#" + id).height();
			var t=$("#" + id).offset().top;
			var l=$("#" + id).offset().left - 62;
			
			$("#comboBox").css({top: (h + t), left: l});
		}
				
		function closeBox(){
			$("#comboBox").css("display", "none");
		}
				
		function ajax_change(){
			var deptfilter=$("#deptFilter").val();
			
			alert(deptfilter);
			// var value = editor.getData();
			
			$.ajax({
				type:"POST",
				url:"training.php?menu=tbtrarequesta.php",
				data:"deptfilter="+deptfilter
			});
		}
				
		function tes(){
			var count = document.getElementById('count').value;
			
			// count =15;
			// alert('Tes');
			// alert($("#chk1").prop("checked"));
			for(A=1;A<=count;A++){	//
				// var check = document.getElementById("chk" + A).checked;
				var check = $("#chk" + A).prop("checked");
				// alert(check);
				if(check==true){
					var varIDS = "listtraining";
					var varValue = document.getElementById("chk" + A).value;
				
					var dataSource="function_file/function_aprequesta.php?empid="+varValue+"&action=add";
					var XMLHttpRequestObject = false;
					
					if (window.XMLHttpRequest) {//
						XMLHttpRequestObject = new XMLHttpRequest();
					} else if (window.ActiveXObject) {
						XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
					}
						
					if(XMLHttpRequestObject) {
						XMLHttpRequestObject.open("GET", dataSource);
						XMLHttpRequestObject.onreadystatechange = function()
						{
							if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
								// varIDS.innerHTML=XMLHttpRequestObject.responseText;
								document.getElementById('listtraining').innerHTML=XMLHttpRequestObject.responseText;
							}
						}
						XMLHttpRequestObject.send(null);
					}
				}
			}
		}
				
		function checkAll(varObj, varCount){
			// alert(varCount);
			for (i=1;i<=varCount;i++){
				var box=document.getElementById(varObj+i);
				// alert(box);
				if (box != null){
					document.getElementById(varObj+i).checked = true;
					// if(varObj != "active") checkAuto(i); else parentClick(i);
				}
			}
		}

		function uncheckAll(varObj, varCount){
			for (i=1;i<=varCount;i++){
				var box=document.getElementById(varObj+i);
				if (box != null){		
					document.getElementById(varObj+i).checked = false;	
					// if(varObj != "active") checkAuto(i); else parentClick(i);
				}
			}
		}
	</script>
</head>

<body>
<p class="title_top_content">
Add KPI &nbsp;(Step 3 / 3)</p>
<form action="<?php echo $_SERVER["PHP_SELF"];?>?menu=tbaprkpiconstep3a.php&idkpi=<?php echo $idkpi;?>" method="post" name="frmAprsl">
	<table width="800" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td height="25"><strong>KPI Information</strong></td>
		</tr>
		<tr>
			<td valign="top">
				<table width="583" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td valign="top" ><strong>KPI ID</strong></td>
						<td valign="top"><?php echo $idkpi;?></td>
					</tr>
					
					<!--
					<tr>
						<td height="27"><strong>For Department</strong></td>
						<td>
							<select name="depttra" id="depttra" onchange="frmAprsl.submit();" >
								<option value="*">*</option>
								<?php //
								
								$S="SELECT * FROM `tbtdepta` order by deptname";
								$Q=sql_query($S);
								
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){	
									$deptName=$D['deptname'];
									$dept=$D['deptid'].','.$D['deptname'];
									$ya=(strtolower($dept)== strtolower($depttra))?"selected":"";
									//$listarrdept.=$D['deptid'].",".$D['deptname'];
									echo "<option value=\"$dept\" $ya> $deptName</option>";
								}
								?>
							</select>
						</td>
					</tr>
					-->
					<tr>
						<td height="26">KPI Name</td>
						<td><strong>
							<input name="namekpi" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="namekpi" style="background:#FFF" value="<?php echo $namekpi;?>" size="50"/>
							</strong>
						</td>
					</tr>
					<tr>
						<td height="26">Description</td>
						<td><strong>
						  <textarea name="descrkpi" cols="60" id="descrkpi" style="background:#FFF"><?php echo $descrkpi;?></textarea>
						</strong></td>
					</tr>
					<tr>
						<td height="26"><strong>Valid date </strong></td>
						<td>
							<?php	
							if(strtolower($keico_username)!="everyone"){	?>
								<input name="datepicker" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker" style="background:#FFF" onFocus="this.select();" value="<?php echo $datepicker;?>" size="15" readonly/>
								<img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'">
								<input name="datepicker2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker2" style="background:#FFF" onFocus="this.select();" value="<?php echo $datepicker2;?>" size="15" readonly/>
								<img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'">
							<?php	}else{
								echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
								echo "<input type=\"text\" name=\"datepicker2\" size=\"22\" value=\"$datepicker2\" style=\"background:#FFF;\" readonly />";
							}
							?>
						</td>
					</tr>
					<tr>
						<td height="26"><strong>Type Report</strong></td>
						<td>
							<select name="typereport">
								<option></option>
								<option value="spv" <?php if(strtolower($typereport)=="spv"){ echo "selected='selected'";}?>>Spv</option>
								<option value="staff" <?php if(strtolower($typereport)=="staff"){ echo "selected='selected'";}?>>Staff</option>
							</select>
						</td>
					</tr>
					<!--<tr>
						<td><strong>Appraisal Type </strong></td>
						<td bgcolor="#FFFFFF"><strong>
							<select class="textbox" name="appraisaltype">
								<option value="1">Semester</option>
								<option value="2">Annual</option>
							</select class="textbox"></strong>
						</td>
					</tr>-->
				</table>				
			</td>	 
		</tr>
	</table>


	<div id="comboBox" style="display: none; width: 165px; position: absolute;"></div>
		<table width="846" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td>
					<style type="text/css">
						*{font-family: arial; font-size: 11px;}
						.box{
							height: 30px; line-height: 30px; font-weight: bold; font-size: 14px; 
							text-align: center; background: #F3FDAC;
						}
						.box1{width:200px; height:75px;}
						.box2{
							width:200px; height:24px; border-bottom: 1px solid #CCC; 
							text-align: center; font-family: arial; font-size: 11px;
							line-height: 24px; background: #EFF5F5; cursor: pointer;
						}
						.box3{width:194px; max-width:200px; height:44px; max-height:50px; padding: 3px;}
					</style>
					<script type="text/javascript">
						function showCombo(id){
							if($("#comboBox").css("display") == "none"){
								var value=(parseInt(id.replace("hourBox", "")) + 5).toString();
								var splits=value.split(":", 1);
								var hour=parseInt(splits[0]) - 1;
								var hourA=(parseInt(splits[0]) - 1) + 0.25;
								var hourB=parseInt(splits[0]) + (1 - 0.25);
								
								var node=document.getElementById("comboBox");
								while (node.firstChild) {
									 node.removeChild(node.firstChild);
								}
								
								var h=0;
								for(i=hourA; i <= hourB; i+=0.25){ 
									h++;
									
									var text=i.toString();
									
									var splits2=text.split(".", 2);
									var hour2=splits2[0];
									var minute2=parseFloat("0." + splits2[1]) * 60;
									minute2=minute2.toString();
									
									if(hour2.length == 1)
										var newH="0" + hour2;
									else
										var newH=hour2;
									
									if(minute2.length == 1)
										var newM="0" + minute2;
									else
										var newM=minute2;
										
									text=newH + ":" + newM;
									var element=document.createElement("div");	
									element.id="optionBox" + h;					
									element.appendChild(document.createTextNode(text)); 
									node.appendChild(element);
									
									var onClick="document.getElementById('" + id + "').value='" + text + "';";
									onClick+="document.getElementById('comboBox').style.display='none';";
									
									$("#" + element.id).css({border: "1px solid #666", background: "#FFF", padding: "3px"});
									$("#" + element.id).attr("onMouseOver", "this.style.backgroundColor='#FFFFCC'; this.style.cursor='pointer';");
									$("#" + element.id).attr("onMouseOut", "this.style.backgroundColor='#FFF';");
									$("#" + element.id).attr("onClick", onClick);
								}
								
								node.style.display="block";
								rePostBox(id);
							} else {
								closeBox();	
							}
						}
						
						function rePostBox(id){
							var h=$("#" + id).height();
							var t=$("#" + id).offset().top;
							var l=$("#" + id).offset().left - 62;
							
							$("#comboBox").css({top: (h + t), left: l});
						}
						
						function closeBox(){
							$("#comboBox").css("display", "none");
						}
					</script>
				</td>
			</tr>
			<tr>
				<td height="30" class="title_in_box2">Attendee Information</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td height="27" valign="top" style="padding:0; padding-left:20px;">
					<a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">
						<strong>Manage Attendee</strong>
					</a>
					<br /><br />
					<div style="max-height:500px; overflow:auto" id="listtraining">
						<table width="700" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
							<tr bgcolor="#F3F3F3">
								<th width="111" height="25" style="padding: 5px; font-size: 10px;">Employee  ID</th>
								<th width="195" style="padding: 5px; font-size: 10px;">Name</th>
								<th width="173" style="padding: 5px; font-size: 10px;">Department</th>
								<th width="241" style="padding: 5px; font-size: 10px;">Position</th>
								<th width="36" style="padding: 5px; font-size: 10px;">&nbsp;</th>
							</tr>
							<?php
							// echo "720".count($lists)."<br/>";
						for($i=0;$i<count($lists);$i++){
							$s1[$i]=$lists[$i];
							$s2[$i]=$lists2[$i];
							$s3[$i]=$lists3[$i];
							$s4[$i]=$lists4[$i];
							
							$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
							
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
							
							if(empty($s2)){	
								$s2[$i]=$r['firstname'];
								$s2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
								$s2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
							}						
								
							if(empty($s3[$i])){ $dep=@explode(",", $r['deptid']); $s3[$i]=$dep[1];}
							//if(empty($s4[$i])){ $ttl=@explode(",", $r['titleid']); $s4[$i]=$ttl[1];}
						}
						
						// echo "755 =>".$_SESSION["emplisttra_".$keico_username]."<br/>";
						
						if(!empty($_SESSION["emplisttra_".$keico_username])){			
							for($i=0;$i<count($lists);$i++){
								$S_edit_list="SELECT * FROM `tbempinfa` WHERE `empid`='".$s1[$i]."'";
								$Q_edit_list=sql_query($S_edit_list);
								$D_edit_list=sql_fetch_array($Q_edit_list,MYSQLI_ASSOC);
								$Name_edit_list=$D_edit_list['firstname'] ." ".$D_edit_list['midname']." ". $D_edit_list['lastname'];
								list($titleid_edit_list,$titlename_edit_list)=explode(",",$D_edit_list['titleid']);
							?>
								<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
									<td height="25"style="padding:0"><input name="s1<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s1<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s1[$i];?>"></td>
									<td style="padding:0"><input name="s2<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s2<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $Name_edit_list;?>"></td>
									<td style="padding:0"><input name="s3<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s3<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s3[$i];?>"></td>
									<td style="padding:0"><input name="s4<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="s4<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $titlename_edit_list;?>"></td>
									<td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
								</tr>
							<?php		
							}
						}
					?>
						</table>
						<input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
					</div>
				</td>
			</tr>
			<div style="clear:both; height:10px;"></div>
		</table>
	</div>

	<!--<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:450px; left:180px; visibility:hidden;">
		<div style="clear:both; height:1px;"></div>
		<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<strong>List Employee</strong>
		</div>
		<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
			<strong>X</strong>
		</div>
		<div style="clear:both; height:5px;"></div>
		<div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
			<div style="overflow:auto; height:350px;">
				<br />
				<table width="600" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
					<tr bgcolor="#F3F3F3">
						<th width="106" height="25" style="padding: 5px;">Emp ID</th>
						<th width="131" style="padding: 5px;">Name</th>
						<th width="133" style="padding: 5px;">Department</th>
						<th width="133" style="padding: 5px;">Position</th>        
						<th width="29" style="padding: 5px;">ADD</th>
					</tr>
					<?php
						$n=0;
						$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
						
						if (!empty($depttra)){							
							$where.= "`deptid`='$depttra'";
						}				

						if (!empty($where)){				
							$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
						}else{
							$query="select * from `tbempinfa` where (`empstsid`<>'3,Not Active') ORDER BY `Deptid` ASC";
						}
						//echo "s1 "." ".$query." - ".$where."<br/>";//exit;
						$mysql=sql_query($query);
						while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
							$n++;
							//echo "ss".$companyid;exit;
							$name=$r['firstname'];
							$name.=(!empty($r['midname']))?" ".$r['midname']:"";
							$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
							
							$positions=@explode(",", $r['positionid']);
							$positionid=$positions[1];
							$deptid=@explode(",", $r['deptid']);
							$deptidx=$deptid[1];
							
					?>
							<tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
								<td height="25" style="padding:0"><input name="t1" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t1" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>"></td>
								<td style="padding:0"><input name="t2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>"></td>
								<td style="padding:0"><input name="t3" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>"></td>
								<td style="padding:0"><input name="t4" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>"></td>
								<td style="padding:0" align="center"><img src="image/add.gif" width="18" height="18" title="Add" onClick="emplistAPR('listtraining', '<?php echo $r['empid'];?>', 'add')"></td>
							</tr>
				<?php	}	?>
				</table>
			</div>
		</div>
	</div>-->
	
	
	
	
	
	<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:450px; left:180px; visibility:hidden;">
	    <div style="clear:both; height:1px;"></div>
	    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
	      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
	    </div>
		<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
			<strong>X</strong>
	    </div>
	    <div style="clear:both; height:5px;"></div>
	    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if(!empty($where)){
										$where.=" AND ";
									}
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									/*if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}*/				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `empid` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `empid` ASC";
								}
								
								
				
								$mysql=sql_query($query);
				
								while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php echo $r['empid'];?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								}
							?>
							</tbody>
							<tfoot>
								<tr>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						<table>
							<tr>
								<td><input type="button" class="button_add" value="Add" name="btn_add" onClick="tes();"/></td>
								<td width="50px">
									<div onClick="checkAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
										<img src='image/check.jpg' width='15' align='top' />
									</div>	
									Check All
								</td>
								<td width="80px">
									<div onClick="uncheckAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
										<img src='image/uncheck.gif' width='14' align='top' />
									</div>
									Uncheck All
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
	    </div>
	</div>
	<div style="clear:both; height:10px;"></div>
		<div style="border:1px solid #CCC; width:850px; overflow:hidden">
			<table width="846" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" class="title_in_box2"></td>
				</tr>
				<tr>
					<td height="5"></td>
				</tr>
							<tr>
								
								<td height="40" colspan="2" valign="bottom">
									<?php
									 if($fnmu=='c'){ 
									?>
										<input type="submit" name="btnsave" id="btnsave" class="button_add" value="Save">
									<?php
									 }
									?>
								  <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onClick="window.location='<?php echo $_SERVER["PHP_SELF"];?>?menu=tbaprkpistep2a.php&actionprocess=back&idkpi=<?php echo $idkpi;?>'">
								  <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel">
								</td>
							</tr>
							<tr>
								<td colspan="2">
									<?php if(!empty($msg)){echo "<span style='color:#F00; text-decoration:blink;'> &nbsp;&nbsp;&nbsp;* ".$msg."</span>";}?>
								</td>
							</tr>
				<tr>
					<td height="5"></td>
				</tr>
			</table>
		</div>
	</div>
</form>
</body>
</html>
