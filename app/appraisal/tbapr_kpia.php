<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	// include "function_file/function_alllist.php";
	getSystem();
	
	$valuemenu="tbapr_kpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Employee Performance Assessment";
	
	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	/*if($arrmenuread[$fndmenu]!="c"){ 
		echo "masuk ";
		exit;
		header("location:".$uri."?menu=tbapr_kpilista.php");exit;
	}*/
	
	$empid=getMyCookies("empidcookies");
	$evaluator = getMyCookies("keico_username");
	$keico_username = getMyCookies("keico_username");
	$datepicker = date('Y-m-d');

	if(isset($_POST['ajax_change'])){
		setMyCookies("aprid",$_POST['aprid']);
		setMyCookies("spvname",$_POST['spvname']);
		setMyCookies("spvposkpi",$_POST['spvposkpi']);
		
	}else{
		clearMyCookies("aprid");
		clearMyCookies("spvname");
		clearMyCookies("spvposkpi");
	}	
		
	//echo "masuk0: ".$aprid." 1: ".$_POST['aprid']." 2: ".$empid." 3: ".$_POST['empid']."<br/>";//exit;
	
	if(empty($aprid)){
		$aprid=$_GET['aprid'];
	}
	if(empty($aprid)){
		$aprid=$_POST['aprid'];
	}
	if(empty($empid)){
		$empid=$_GET['empid'];
	}
	if(empty($empid)){
		$empid=$_POST['empid'];
	}
	//echo "masukb: ".$aprid." 1: ".$_POST['aprid']." 2: ".$empid." 3: ".$_POST['empid']."<br/>";
	
	if(strtolower($_GET["action"]) == "findemp"){		
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
		$page=1;
	}
	
		
	$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	
	if ($data){	
		$firstname=$data['firstname'];
		$midname=$data['midname'];
		$lastname=$data['lastname'];
		$name=$firstname." ".$midname." ".$lastname;
		$companyid=$data['companyid'];
		$position=explode(",",$data['positionid']); 
		$positionid=$position[1];
		$division=explode(",",$data['divisionid']); 
		$divisionid=$division[1];
		$dept=explode(",",$data['deptid']); 
		$deptid=$dept[1]; 
		$titleid=$data['titleid']; 
		$joindt=$data['hiredate']; 
	}	
		
	
	if(!empty($aprid)){
		//echo "masukbe: ".$aprid."<br/>";		
		$str="select * from `tbaprkpia_b` where `idkpi`='$aprid'";
		$q=sql_query($str);			
		$data=sql_fetch_array($q, MYSQLI_ASSOC);
		
		if ($data){			
			$spvnmkpi=$data['kpiname'];
			$spvposkpi=$data['positionid'];
			$countkpi=$data['count_kpi'];
			$countkpiw=$data['weight_kpi'];
			$countcomp=$data['count_competency'];
			$countcompw=$data['weight_competency'];
			$dtyear=substr($data['enddate'],0,4);
			$empidspv=$data['empid'];
			
			$sqlspv="SELECT * FROM `tbempinfa` WHERE `empid`='$empidspv'";
			$Rspv=sql_query($sqlspv);
			$dspv=sql_fetch_array($Rspv, MYSQLI_ASSOC);
			
			if ($dspv){	
				$spvfirstname=$dspv['firstname'];
				$spvmidname=$dspv['midname'];
				$spvlastname=$dspv['lastname'];
				$spvname=$spvfirstname." ".$spvmidname." ".$spvlastname;
			}	
			//echo "tahun ".$dtyear." ".$data['enddate']."<br/>";
			
			$i=0;
			$l=0;
			$k=0;
			$query="select * from `tbaprkpia_b_kpi` where `idkpi`='$aprid' order by `seqno` asc";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$i++;
				$kpiindicator[$i]=$r["kpi_indicator"];
				$kpitype[$i]=$r["kpi_type"];
				$kpiweight[$i]=$r["kpi_weight"];
				//$ttl_kpisubweight+=$kpiweight[$i];
				$kpitarget[$i]=$r["kpi_target"];
				$kpiunit[$i]=$r["kpi_polarity"];
				//echo $i." ".$kpiweight[$i]."<br/>";
				if ($kpitype[$i]=="Main") {
					//echo "146 => test<br/>";
					$l++;
				}else{
					$k++;
					if ($k==1){$s=$i;}
					$k=$i;
				}
			}
			
			$j=0;
			$queryb="select * from `tbaprkpia_b_competency` where `idkpi`='$aprid' order by `seqno` asc";			
			$mysqlb=sql_query($queryb);
			
			while($rb=sql_fetch_array($mysqlb, MYSQLI_ASSOC)){
				$j++;
				$kpiindicatorc[$j]=$rb["comp_indicator"];	
				$kpitypec[$j]=$rb["comp_type"];			
				$kpiweightc[$j]=$rb["comp_weight"];
				//$ttl_kpisubweightc+=$kpiweightc[$j];
				$kpitargetc[$j]=$rb["comp_target"];
				$kpiunitc[$j]=$rb["comp_polarity"];
				//echo $j." ".$kpiweightc[$j]."<br/>";
			}
			
			$ix=0;
			$query="select * from `tbaprparamconca` WHERE `dtyear`='$dtyear' Order by `NO` ASC";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$prfmcount=$r["numberquest"];
				$prfmindicator=$r["Nameprm"];
				$ix++;
				$vallowa[$ix]=$r["low_value"];
				$valhigha[$ix]=$r["high_value"];
				$descra[$ix]=$r["descr"];
				//echo "kpi ".$ix." max ".$vallowa[$ix]." ".$descra[$ix]."<br/>";
			}
			
			$ij=0;
			$query="select * from `tbaprcomtbl` WHERE `dtyear`='$dtyear' Order by `NO` ASC";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$comptcycount=$r["numberquest"];
				$comptcy=$r["Namecom"];
				$ij++;
				$vallowb[$ij]=$r["low_value"];
				$valhighb[$ij]=$r["high_value"];
				$descrb[$ij]=$r["descr"];
				//echo "kpi ".$ij." max ".$vallowb[$j]." ".$descrb[$ij]."<br/>";
			}

			$il=0;
			$query="select * from `tbaprecaptbl` WHERE `dtyear`='$dtyear' Order by `NO` ASC";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$il++;
				$vallowc[$il]=$r["low_value"];
				$valhighc[$il]=$r["high_value"];
				$descrc[$il]=$r["descr"];
				//echo "kpi ".$il." max ".$vallowc[$j]." ".$descrc[$il]."<br/>";
			}
		
		}
		
		$str="SELECT * FROM `tbapredita` WHERE `empid`='$empid' AND `aprid`='$aprid'";
		$q=sql_query($str);			
		$data=sql_fetch_array($q, MYSQLI_ASSOC);
		if ($data){	
			$kpiact=explode(",",$data['kpi_actual']);
			$kpiach=explode(",",$data['kpi_achiev']);
			$kpisco=explode(",",$data['kpi_score']);
			for ($i=1;$i<=$countkpi;$i++){				
				$kpiactual[$i]=$kpiact[$i-1];
				$kpiachiev[$i]=$kpiach[$i-1];
				$kpiscore[$i]=$kpisco[$i-1];
				//echo "kpi ".$i." ".$kpi_actual[$i]."<br/>";
			}
			$compact=explode(",",$data['comp_actual']);
			$compach=explode(",",$data['comp_achiev']);
			$compsco=explode(",",$data['comp_score']);
			for ($i=1;$i<=$countcomp;$i++){
				$kpiactualc[$i]=$compact[$i-1];
				$kpiachievc[$i]=$compach[$i-1];
				$kpiscorec[$i]=$compsco[$i-1];
				//echo "comp ".$i." ".$kpi_actualc[$i]."<br/>";		
			}
			$kpi_scorettl=explode(",",$data['kpi_scorettl']);
			$ttl_kpisubweighta=$kpi_scorettl[0];
			$ttl_kpisubweightb=$kpi_scorettl[1];
			$ttl_kpisubweightc=$data['comp_scorettl'];
			
			for ($i=1;$i<=2;$i++){ 
				switch ($i) {
					case 1:
						$recrscorekpi[$i]=$data['kpirec_score'];
						$kpirec_score=$recrscorekpi[$i];
						$recdescrkpi[$i]=$data['kpirec_descr'];
						//echo "a ".$i." ".$recrscorekpi[$i]." ".$recdescrkpi[$i]."<br/>";	
						break;
					case 2:
						$recrscorekpi[$i]=$data['comprec_score'];
						$comprec_score=$recrscorekpi[$i];
						$recdescrkpi[$i]=$data['comprec_descr'];
						//echo "b ".$i." ".$recrscorekpi[$i]." ".$recdescrkpi[$i]."<br/>";	
						break;
					default : break;
				}
			
			}
			//$kpirec_score=$data['kpirec_score'];
			//$recrscorekpi[1]=$kpirec_score;
			//$recrscorekpi[2]=$data['comprec_score'];
			//$recdescrkpi[1]=$data['kpirec_descr'];
			//$recdescrkpi[2]=$data['comprec_descr'];
			//echo "a ".$recrscorekpi[2]." ".$kpirec_score."<br/>";		
			$ttl_recscore=$data['ttl_score'];
			$ttl_recdesc=$data['ttl_descr'];
			
			$nextspvnmkpi_name=$data['nextspvname'];
			$nextspvposkpi=$data['nextspvpos'];

			$devarea=$data['devarea'];
			$devmethod=$data['devmethod'];
			$empidcmt=$data['empidcmt'];
			$empidcmt_dt=$data['empidcmt_dt'];
			$spvcmt=$data['spvcmt'];
			$spvcmt_dt=$data['spvcmt_dt'];
		
		}
		
	}	

	if($_POST["btnsave"]){ 
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$positionid=$_POST['positionid'];
		$joindt=$_POST['joindt'];
		$deptid=$_POST['deptid'];
		$divisionid=$_POST['divisionid'];
		
		$aprid=$_POST['aprid'];
		$datepicker=$_POST['datepicker'];
		$spvname=$_POST['spvname'];
		$spvposkpi=$_POST['spvposkpi'];
		$nextspvnmkpi_name=$_POST['nextspvnmkpi_name'];
		$nextspvposkpi=$_POST['nextspvposkpi'];

		$devarea=$_POST['devarea'];
		$devmethod=$_POST['devmethod'];

		$empidcmt=$_POST['empidcmt'];
		$empidcmt_dt=$_POST['empidcmt_dt'];

		$spvcmt=$_POST['spvcmt'];
		$spvcmt_dt=$_POST['spvcmt_dt'];
		
		$countkpi=$_POST['countkpi'];
		$ttl_kpisubweighta=$_POST['ttl_kpisubweighta'];
		$ttl_kpisubweightb=$_POST['ttl_kpisubweightb'];
		echo "a1 ".$ttl_kpisubweighta."<br/>";
		echo "a2 ".$ttl_kpisubweightb."<br/>";
		$kpi_scorettl=$ttl_kpisubweighta.",".$ttl_kpisubweightb;
		$ttl_kpisubweightc=$_POST['ttl_kpisubweightc'];
		
		$recrscorekpi=$_POST['recrscorekpi1'];//$recrscorekpi[1];
		$recrscorecomp=$_POST['recrscorekpi2'];//$recrscorekpi[2];
		$recdescrkpi=$_POST['recdescrkpi1'];//$recdescrkpi[1];
		$recdescrcomp=$_POST['recdescrkpi2'];//$recdescrkpi[2];
		
		$ttl_recscore=$_POST['ttl_recscore'];
		$ttl_recdesc=$_POST['ttl_recdesc'];
		
		$l=$_POST['l'];		
		$k=$_POST['k'];
		
		for ($i=1;$i<=$countkpi;$i++){
			$ta1=$_POST['kpiactual'.$i];
			$ta1a=$_POST['kpiachiev'.$i];	
			$ta1b=$_POST['kpiscore'.$i];			
			//echo "a ".$i." ".$ta1."<br/>";			
			if($i==1){				
				$ta2=$ta1;
				$ta2a=$ta1a;
				$ta2b=$ta1b;
			}else{
				$ta2=$ta2.",".$ta1;
				$ta2a=$ta2a.",".$ta1a;
				$ta2b=$ta2b.",".$ta1b;
			}			
		}
		//echo "a ".$ta2a." - ".$ta2b."<br/>";
		$kpi_actual=$ta2;
		$kpi_achiev=$ta2a;
		$kpi_score=$ta2b;
		
		$countcomp=$_POST['countcomp'];
		for ($i=1;$i<=$countcomp;$i++){
			$ta3=$_POST['kpiactualc'.$i];
			$ta3a=$_POST['kpiachievc'.$i];
			$ta3b=$_POST['kpiscorec'.$i];
			if($i==1){				
				$ta4=$ta3;
				$ta4a=$ta3a;
				$ta4b=$ta3b;
			}else{
				$ta4=$ta4.",".$ta3;
				$ta4a=$ta4a.",".$ta3a;
				$ta4b=$ta4b.",".$ta3b;
			}			
		}
		//echo "a2 ".$ta4a." - ".$ta4b."<br/>";
		$comp_actual=$ta4;
		$comp_achiev=$ta4a;
		$comp_score=$ta4b;
		
		$companyidx=explode(",",$companyids);
		$companyid=$companyidx[1];
		
		//echo "228=>".$name.",".$positionid.",".$joindt.",".$deptid.",".$divisionid.",".$countkpi.",".$l.",".$k.",".$aprid.",".$datepicker.",".$spvname."<br/>";
		//echo "229=>".$spvposkpi.",".$nextspvnmkpi_name.",".$nextspvposkpi.",".$devarea.",".$devmethod.",".$empidcmt.",".$empidcmt_dt.",".$spvcmt.",".$spvcmt_dt."<br/>";
		//echo "230=>".$empid.",".$companyid.",".$spvnmkpi.",".$kpi_scorettl.",".$ttl_kpisubweightc.",".$recrscorekpi.",".$recrscorecomp."<br/>";
		//echo "231=>".$recdescrkpi.",".$recdescrcomp.",".$ttl_recscore.",".$ttl_recdesc."<br/>";

	
		$query="SELECT * FROM `tbapredita` WHERE `empid`='$empid' AND `aprid`='$aprid'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if ($num>0) {
			$query="DELETE FROM `tbapredita` WHERE `empid`='$empid' AND `aprid`='$aprid'";
			//echo "masuka ".$query."<br/>";
			sql_query($query);
		}

		$query="INSERT INTO `tbapredita` (`empid`,`aprid`, `name`, `companyid`, `divisionid`, `deptid`,`positionid`, `spvname`, `spvpos`";
		$query.=",`nextspvname`, `nextspvpos`, `nextspvwork`, `aprname`,`aprdescr`, `durationid`, `kpi_actual`,`kpi_achiev`,`kpi_score`,`kpi_scorettl`";
		$query.=",`comp_actual`,`comp_achiev`,`comp_score`,`comp_scorettl`,`kpirec_score`,`kpirec_descr`,`comprec_score`,`comprec_descr`";
		$query.=",`ttl_score`,`ttl_descr`,`devarea`,`devmethod`,`empidcmt`,`empidcmt_dt`,`spvcmt`,`spvcmt_dt`,`empidaprov`,`empidaprov_dt`";
		$query.=",`spvaprov`,`spvaprov_dt`,`nextspvaprov`,`nextspvaprov_dt`,`username`,`updated`) VALUES ";
		$query.="('$empid', '$aprid', '$name', '$companyid', '$divisionid', '$deptid','$positionid','$spvname','$spvposkpi','$nextspvnmkpi_name'";
		$query.=",'$nextspvposkpi','','$spvnmkpi','','$datepicker','$kpi_actual','$kpi_achiev','$kpi_score','$kpi_scorettl','$comp_actual'";
		$query.=",'$comp_achiev','$comp_score','$ttl_kpisubweightc','$recrscorekpi','$recdescrkpi','$recrscorecomp','$recdescrcomp'";
		$query.=",'$ttl_recscore','$ttl_recdesc','$devarea','$devmethod','$empidcmt','$empidcmt_dt','$spvcmt','$spvcmt_dt','c','$empidaprov_dt'";
		$query.=",'c','$spvaprov_dt','c','$nextspvaprov_dt','$keico_username', '$now')";
		//echo "masukb ".$query."<br/>";exit;
		$hasil=sql_query($query);
		if ($hasil)  {
			echo "<script type='text/javascript'>alert('Save Process Complete!');document.location.href='?menu=tbapr_kpilista.php'</script>";
		}else{
			$msg="Save process fail..";
		}		
	}


	if($_GET['action']=="selected"){
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q, MYSQLI_ASSOC);
		$nextspvnmkpi=$_GET['empid'];
		$nextspvnmkpi_name=$D['firstname']." ".$D['midname']." ".$D['lastname'];
		list($llid,$llname)=explode(",",$D['positionid']);
		$nextspvposkpi=$llname;
		$aprid=getMyCookies("aprid");
		$spvname=getMyCookies("spvname");
		$spvposkpi=getMyCookies("spvposkpi");
		
		// echo "153 =>".$nextspvnmkp."<br/>";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>KPI -&gt; Performance Evaluation</title>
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

		$(function() { 
			$( "#datepicker" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#empidcmt_dt" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#empidcmt_dt" ).datepicker( "option", "showAnim", "slideDown" );

			$( "#spvcmt_dt" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#spvcmt_dt" ).datepicker( "option", "showAnim", "slideDown" );

		});
		
		$(document).ready( function () {
			$('#myTable2').DataTable({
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
		
		function tanyasave(){
			var empid=document.getElementById("empid").value.replace(" ","");
	  
			if (empid!=""){
				if(confirm("Do yo want to save data ?")){
	//				return validData();
				}else{
					return false;
				}
			}else{			
				return false;
			}
		}
		
		function validData(){
			var a=0; var n=1; var i=1;
			for (n=1;n<=4;n++) {
			  for (i=1;i<=4;i++) {
				a=document.getElementById("kpiscore"+n+i).value;
				if(a.replace(" ","")==""){
					alert ("Require data (score) table: "+n+" coloum: "+i+" is empty...");
					n=100; i=100;
					return false;
				}
			  }
			}
		}
					
		function viewList(){
			document.getElementById("controlFrm").style.visibility="visible";
			$("#controlFrm").show("slow");	
		}
		function hideList(){
			$("#controlFrm").hide("slow");	
		}
		
		function EmpListTRA(varID, varValue, varAction){
			var varIDkpiS = document.getElementById(varID);
			
			//var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action="+varAction;
			
			var XMLHttpRequestObject = false;
			$("#aprid").val(varValue);
			  
			//('buka puasa');
			//exit;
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
			if (isdrag){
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
		
		function showFind(){
			// alert('Tes');
			document.getElementById("container").style.display="none";	
			document.getElementById("srcEMP").style.display="block";	
			var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
			var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
		}
	
	function KPI_A1_Actual(a,b,c){
		var targeta=0;
		var actuala=0;
		var achieva=0;
		var polaritya="";
		var weighta=0;
		var typea="";
		var n=0;
		var n1=0;
		var na=0;
		var nb=0;
		var score=0;
		var kpiscora=new Array();
		var kpiscorb=new Array();
		var ttl_kpisubscora=0;
		var ttl_kpisubscorb=0;
		var nab=0;
		var x=0;
		var xlow=0;
		var xdesc="";
		var bola=0;
		var bolc=0;
		
		targeta=document.getElementById("kpitarget"+a).value;
		actuala=document.getElementById("kpiactual"+a).value;
		polaritya=document.getElementById("kpiunit"+a).value;
		weighta=document.getElementById("kpiweight"+a).value;
		typea=document.getElementById("kpitype"+a).value;
		//alert(c);
		//alert(b);
		//alert(actuala);
		//alert(targeta);
		//alert(weighta);
		/*
		if (parseFloat(targeta)<parseFloat(actuala)){
			alert("Actual value cannot be greater than Target value!");
			actuala=0
			document.getElementById("kpiactual"+a).value=actuala;
		}
		*/
		if (actuala!=0){
			if (targeta==actuala){
				achieva=1;
			}else if (actuala<0){
				achieva=0;			
			}else if (polaritya=="Max") {
				achieva=(1+((actuala-targeta)/(targeta))*1);			
			}else if (polaritya=="Min") {
				achieva=(1-((actuala-targeta)/(targeta))*1);			
			}
		}
		achieva=achieva*100;		
		n = achieva.toFixed(2);
	
		document.getElementById("kpiachiev"+a).value=n;
		score=(weighta/100)*n;
		n1 = score.toFixed(2);
		document.getElementById("kpiscore"+a).value=n1;
		
		if (typea=="Main") {
			for (i=1;i<=b;i++){				
					if(document.getElementById("kpiscore"+i)==""){
						kpiscora[i]=0;
					}else{
						kpiscora[i]=parseFloat(document.getElementById("kpiscore"+i).value);
					}
			 }
			for (i=1;i<=b;i++){
				ttl_kpisubscora=ttl_kpisubscora + kpiscora[i];
			}
			na = ttl_kpisubscora.toFixed(2);
			document.getElementById("ttl_kpisubweighta").value=na;
		}else{
			for (i=c;i<=b;i++){
				if(document.getElementById("kpiscore"+i)==""){
					kpiscorb[i]=0;
				}else{
					kpiscorb[i]=parseFloat(document.getElementById("kpiscore"+i).value);
				}
				//alert(kpiscorb[i]);
			}
			for (i=c;i<=b;i++){
				ttl_kpisubscorb=ttl_kpisubscorb + kpiscorb[i];
			}
			nb = ttl_kpisubscorb.toFixed(2);
			document.getElementById("ttl_kpisubweightb").value=nb;
		}	
				
		if (na==0){na=document.getElementById("ttl_kpisubweighta").value;}
		if (na==""){na=0;}
		if (nb==0){nb=document.getElementById("ttl_kpisubweightb").value;}
		if (nb==""){nb=0;}
		
		nab=parseFloat(na)+parseFloat(nb);
		nab = nab.toFixed(2);
		z=1;
		document.getElementById("recrscorekpi"+z).value=nab;		
		
		x=parseFloat(document.getElementById("ix").value);
		//alert(x);
		
		xdesc="";
		for (i=1;i<=x;i++){
			
			xlow=parseFloat(document.getElementById("vallowa"+i).value);
			//alert(xlow);
			
			switch (i) {
				case 1:
					if (parseFloat(nab)>parseFloat(xlow)){
						xdesc=document.getElementById("descra"+i).value;
						bola=1;
					}
					xlow2a=xlow;
					//alert(parseFloat(nab)+" "+xlow+" "+i);
					break;
				case 2:
					if ((parseFloat(nab)>parseFloat(xlow)) && (parseFloat(nab)<xlow2a)){
						xdesc=document.getElementById("descra"+i).value;
						bola=1;
					}
					//alert(parseFloat(nab)+" "+xlow+" "+i);
					xlow2=xlow;
					break;
				case 3:
					if (parseFloat(nab)<parseFloat(xlow2)){
						xdesc=document.getElementById("descra"+i).value;
						bola=1;
					}
					//alert(parseFloat(nab)+" "+xlow+" "+i);
					break;
				default : break;
			}
			
		}
		
		if (bola==1){
			document.getElementById("recdescrkpi"+z).value	=xdesc;
		}
		
		ttl_scorekpi()
	}
	
	function KPI_B_Actual(a,b){
		var targetca=0;
		var actualca=0;
		var achievca=0;
		var polarityca="";
		var weightca=0;
		var typeca="";
		var nc=0;
		var nc1=0;
		var nca=0;
		var scorec=0;
		var kpiscorca=new Array();
		var ttl_kpisubscorca=0;
		var xb=0;
		var xlowb=0;
		var xdescb="";
		var bolb=0;
		
		targetca=document.getElementById("kpitargetc"+a).value;
		actualca=document.getElementById("kpiactualc"+a).value;
		polarityca=document.getElementById("kpiunitc"+a).value;
		weightca=document.getElementById("kpiweightc"+a).value;
		
		//alert(actualca);
		//alert(polarityca);
		//alert(weightca);
		
		if (targetca==actualca){
			achievca=1;
		}else if (actualca<0){
			achievca=0;			
		}else if (polarityca=="Max") {
			achievca=(1+((actualca-targetca)/(targetca))*1);			
		}else if (polarityca=="Min") {
			achievca=(1-((actualca-targetca)/(targetca))*1);			
		}
		
		achievca=achievca*100;		
		nc = achievca.toFixed(2);
		document.getElementById("kpiachievc"+a).value=nc;
		
		scorec=(weightca/100)*nc;
		nc1 = scorec.toFixed(2);
		document.getElementById("kpiscorec"+a).value=nc1;
		
		for (i=1;i<=b;i++){				
			if(document.getElementById("kpiscorec"+i)==""){
				kpiscorca[i]=0;
			}else{
				kpiscorca[i]=parseFloat(document.getElementById("kpiscorec"+i).value);
			}
		}
		for (i=1;i<=b;i++){
			ttl_kpisubscorca=ttl_kpisubscorca + kpiscorca[i];
		}
		nca = ttl_kpisubscorca.toFixed(2);
		document.getElementById("ttl_kpisubweightc").value=nca;

		z=2;
		document.getElementById("recrscorekpi"+z).value=nca;		

		xb=parseFloat(document.getElementById("ij").value);
		//alert(xb);
		
		xdescb="";
		for (i=1;i<=xb;i++){
			
			xlowb=parseFloat(document.getElementById("vallowb"+i).value);
			//alert(xlowb);
			
			switch (i) {
				case 1:
					if (parseFloat(nca)>parseFloat(xlowb)){
						xdescb=document.getElementById("descrb"+i).value;
						bolb=1;
					}
					//alert(parseFloat(nca)+" "+xlowb+" "+i);
					xlow2b2=xlowb;
					break;
				case 2:
					if ((parseFloat(nca)>parseFloat(xlowb)) && (parseFloat(nca)<parseFloat(xlow2b2))){
						xdescb=document.getElementById("descrb"+i).value;
						bolb=1;
					}
					//alert(parseFloat(nca)+" "+xlowb+" "+i);
					xlow2b=xlowb;
					break;
				case 3:
					if (parseFloat(nca)<parseFloat(xlow2b)){
						xdescb=document.getElementById("descrb"+i).value;
						bolb=1;
					}
					//alert(parseFloat(nca)+" "+xlowb+" "+i);
					break;
				default : break;
			}
			
		}
		
		if (bolb==1){
			document.getElementById("recdescrkpi"+z).value	=xdescb;
		}
		
		ttl_scorekpi()
	}
	
	function ttl_scorekpi(){
		var A1=0;
		var B1=0;
		var total=0;
		var xldesc=""
		var bolc=0
		
		//total score
		z1=1
		z2=2
		A1=document.getElementById("recrscorekpi"+z1).value
		B1=document.getElementById("recrscorekpi"+z2).value
		//alert(A1)
		//alert(B1)
		if (A1==""){A1=0;}
		if (B1==""){B1=0;}
		total=parseFloat(A1)+parseFloat(B1);
		//alert(total)
		total = total.toFixed(2);
		document.getElementById("ttl_recscore").value=total;		
		
		xl=parseFloat(document.getElementById("il").value);
		//alert(xl);
		
		xldesc="";
		for (i=1;i<=xl;i++){
			
			xlowc=parseFloat(document.getElementById("vallowc"+i).value);
			//alert(xlowc);
			
			switch (i) {
				case 1:
					if (parseFloat(total)>parseFloat(xlowc)){
						xldesc=document.getElementById("descrc"+i).value;
						bolc=1;
					}
					xlowc1=xlowc;
					//alert(parseFloat(total)+" "+xlowc+" "+i);
					break;
				case 2:
					if ((parseFloat(total)>parseFloat(xlowc)) && (parseFloat(total)<xlowc1)){
						xldesc=document.getElementById("descrc"+i).value;
						bolc=1;
					}
					//alert(parseFloat(total)+" "+xlowc+" "+i);
					xlowc2=xlowc;
					break;
				case 3:
					if ((parseFloat(total)>parseFloat(xlowc)) && (parseFloat(total)<xlowc2)){
						xldesc=document.getElementById("descrc"+i).value;
						bolc=1;
					}
					//alert(parseFloat(total)+" "+xlowc+" "+i);
					xlowc3=xlowc;
					break;
				case 4:
					if ((parseFloat(total)>parseFloat(xlowc)) && (parseFloat(total)<xlowc3)){
						xldesc=document.getElementById("descrc"+i).value;
						bolc=1;
					}
					//alert(parseFloat(total)+" "+xlowc+" "+i);
					xlowc4=xlowc;
					break;
				case 5:
					if (parseFloat(total)<parseFloat(xlowc4)){
						xldesc=document.getElementById("descrc"+i).value;
						bolc=1;
					}
					//alert(parseFloat(total)+" "+xlow+" "+i);
					break;
				default : break;
			}
			
		}
		
		if (bolc==1){
			document.getElementById("ttl_recdesc").value	=xldesc;
		}
	}
	
	function ajax_change(){
		var aprid=$("#aprid").val();
		var spvname=$("#spvname").val();
		var spvposkpi=$("#spvposkpi").val();
		
		// alert('tes');
		// var value = editor.getData();
		
		$.ajax({
			type:"POST",
			url:"appraisal.php?menu=tbapr_kpia.php",
			data:"ajax_change=masuk&aprid="+aprid+"&spvname="+spvname+"&spvposkpi="+spvposkpi
		});
	}
	
	function tes2(A){
		var count = document.getElementById('count').value;
		var superemp= document.getElementById('superemp'+A).value;
		var superemail= document.getElementById('superemail'+A).value;
		var superposition = document.getElementById('superposition' + A).value;
		// alert(superemp);
		// alert(superemp);
		
		document.getElementById('nextspvnmkpi').value=superemp;
		document.getElementById('nextspvnmkpi_name').value=superemail;
		document.getElementById('nextspvposkpi').value=superposition;
		hideList2();
	}
	
	function viewList2(){
		document.getElementById("controlFrm2").style.visibility="visible";
		$("#controlFrm2").show("slow");	
	}
	
	function hideList2(){
		$("#controlFrm2").hide("slow");	
	}
		
		</script>
</head>

<body id='content' <?php echo $load;?>>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">KPI - Performance Evaluation</div>
	<br>
	<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbapr_kpia.php" name="frmAprsl">
		<div id="container">
		<table width="950" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
			<tr>
				<td width="950" height="23" valign="top">
					<table border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td height="5" colspan="2" valign="top" bgcolor="#116B8D" style="color:#FFF;"><strong>Employee Information :</strong></td>
							<td colspan="2" valign="top" bgcolor="#116B8D" style="color:#FFF;"><strong>Appraisal Information :</strong></td>
						</tr>
						<tr>
							<td width="110" height="25"><strong>Name</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="name" value="<?php echo $name; ?>" readonly size="37"/ style="background:#FFF">
							</td>
							<td width="210"><strong>Evaluation Period</strong></td>
							<td bgcolor="#FFFFFF">	<?php
								if(strtolower($keico_username)!="everyone"){	?>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
									<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						<?php	}else{
										echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
								}	?>
							</td>
						</tr>
						<tr>
							<td ><strong>Employee ID</strong></td>
							<td width="300">
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
								<?php
									if ((getMyCookies("keico_username")<>"everyone") && ($act<>"edit")){
								?>	
										<input type="button" name="searchemp" id="search" value="search" onClick="showFind()"> 
								<?php	}		?>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
							</td>
							<td><strong> Appraisal ID</strong></td>
							<td >
								<input name="aprid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="aprid" style="background:#FFF" value="<?php echo $aprid;?>" size="30" readonly/>
								<a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">
								<strong>KPI list</strong></a>
							</td>
						</tr>
						<tr>
							<td><strong>Position</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="positionid" value="<?php echo $positionid; ?>" readonly size="40" style="background:#FFF"/>
							</td>
							<td><strong>Superior Name</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="spvname" id="spvname" value="<?php echo $spvname; ?>" readonly size="30" style="background:#FFF"/>
							</td>
						</tr>
						<tr>
							<td><strong>Join date</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="joindt" value="<?php echo $joindt; ?>" readonly size="37" style="background:#FFF"/>
							</td>
							<td><strong>Superior Position Title</strong></td>
							<td >
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' id="spvposkpi" name="spvposkpi" value="<?php echo $spvposkpi; ?>" readonly size="40" style="background:#FFF"/>
							</td>
						</tr>
						<tr>
							<td><strong>Department</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
							</td>
							<td><strong>Next Level Superior Name</strong></td>
							<td >
								<input type="hidden" name="nextspvnmkpi" id="nextspvnmkpi" value="<?php echo $nextspvnmkpi; ?>" readonly size="30" style="background:#FFF"/>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="nextspvnmkpi_name" id="nextspvnmkpi_name" value="<?php echo $nextspvnmkpi_name; ?>" readonly size="30" style="background:#FFF"/>
								<input type="button"  value="Search" name="btn_add" onClick="viewList2();"/>
								<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind(); ajax_change();">-->
							</td>
						</tr>
						<tr>
							<td height="23"><strong>Division</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
							</td>
							<td><strong>Next Level Superior Position Title</strong></td>
							<td>
								<input id="nextspvposkpi" type="text" onkeyup='CleanSpecialChar(this.value,this);' name="nextspvposkpi" value="<?php echo $nextspvposkpi; ?>" readonly size="40" style="background:#FFF"/>
							</td>
						</tr>
						<tr>
						</tr>

					</table>
				</td>
			</tr>
		</table>
		<br>
<?php
		//for ($n=1;$n<=$countkpi;$n++){
?>
			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>A1</strong></td>
					<td width="45" height="25" valign="middle" colspan="7">&nbsp;&nbsp;<strong>Main /  Shared / Regular KPI - Total Weight = <?php echo $countkpiw;?> %</strong></td>
				</tr>
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>No.</strong></td>
					<td width="130" align="center" valign="middle"><strong>KPI</strong></td>
					<td width="90" align="center" valign="middle"><strong>Target</strong></td>
					<td width="90" align="center" valign="middle"><strong>Weighted</strong></td>
					<td width="90" align="center" valign="middle"><strong>Actual</strong></td>
					<td width="58" align="center" valign="middle"><strong>Polarity</strong></td>
					<td width="76" align="center" valign="middle"><strong>Achievement</strong></td>
					<td width="76" align="center" valign="middle"><strong>Score</strong></td>
				</tr>
				<input type="hidden" name="countkpi" id="countkpi" value="<?php echo $countkpi;?>" />
				<input type="hidden" name="l" id="l" value="<?php echo $l;?>" />
				<input type="hidden" name="k" id="k" value="<?php echo $k;?>" />
				<input type="hidden" name="countcomp" id="countcomp" value="<?php echo $countcomp;?>" />
				<?php	
					for ($i=1;$i<=$l;$i++){
						if ($kpitype[$i]=="Main") {
							$kpiscore[$i]=($kpiscore[$i]<>"")?($kpiscore[$i]):"0";
						
				?>
				<tr>
					<td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
					<td valign="top">
					<input name="kpiindicator<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiindicator<?php echo $i;?>" style="background:#FFF" size="70"   value="<?php echo $kpiindicator[$i];?>"  readonly/>
					
					<td valign="top" align="center"><strong>
						<input name="kpitarget<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpitarget<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitarget[$i];?>" size="3" readonly/>
						%</strong></td>
					<td valign="top" align="center"><strong>
						<input name="kpiweight<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiweight<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiweight[$i];?>" size="4" readonly/>
						%</strong></td>
						
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiactual<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);KPI_A1_Actual(<?php echo $i.",".$l.",1";?>)' onKeyPress="return NumberOnly(event)" id="kpiactual<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiactual[$i];?>"  size="4"/>
						%</strong>
						<input name="kpitype<?php echo $i;?>" type="hidden" id="kpitype<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitype[$i];?>" size="4" readonly/>
						</td>						  					
					<td valign="top"><p><strong>
						<input name="kpiunit<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiunit<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiunit[$i];?>" size="5" readonly/>
						</strong></p></td>
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiachiev<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiachiev<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiachiev[$i];?>" size="4"/>
						%</strong></td>
					<td align="center" valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiscore<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiscore<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiscore[$i];?>" size="4"/>
						</strong></td>
				</tr>
			<?php	}}	?>
			
				<tr>
					<td height="25" colspan="7" align="right" valign="top" bgcolor="#F9F9F9"><strong>SCORE A1</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center" valign="top" bgcolor="#40E0D0"><span style="border:1px solid #CCCCCC; border-top:0;">
						<input name="ttl_kpisubweighta" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ttl_kpisubweighta"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweighta;?>" size="4" maxlength="5" style="text-align:center" readonly>
						</span></td>
					
				</tr>
			</table> 
			<br>
			
			<?php if ($k>0) {?>
			
			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>A2</strong></td>
					<td width="45" height="25" valign="middle" colspan="7">&nbsp;&nbsp;<strong>Support KPI - Not Applicable</strong></td>
				</tr>
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>No.</strong></td>
					<td width="130" align="center" valign="middle"><strong>KPI</strong></td>
					<td width="90" align="center" valign="middle"><strong>Target</strong></td>
					<td width="90" align="center" valign="middle"><strong>Weighted</strong></td>
					<td width="90" align="center" valign="middle"><strong>Actual</strong></td>
					<td width="58" align="center" valign="middle"><strong>Polarity</strong></td>
					<td width="76" align="center" valign="middle"><strong>Achievement</strong></td>
					<td width="76" align="center" valign="middle"><strong>Score</strong></td>
				</tr>
				<?php	// echo "459 =>".$countquest[$n]."<br/>";
					for ($i=$s;$i<=$k;$i++){
						if ($kpitype[$i]=="Support") {
							$kpiscore[$i]=($kpiscore[$i]<>"")?($kpiscore[$i]):"0";
				?>
				<tr>
					<td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
					<td valign="top">
					<input name="kpiindicator<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiindicator<?php echo $i;?>" style="background:#FFF" size="70"   value="<?php echo $kpiindicator[$i];?>"  readonly/>
					
					<td valign="top" align="center"><strong>
						<input name="kpitarget<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpitarget<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitarget[$i];?>" size="3" readonly/>
						%</strong></td>
					<td valign="top" align="center"><strong>
						<input name="kpiweight<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiweight<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiweight[$i];?>" size="4" readonly/>
						%</strong></td>
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiactual<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiactual<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiactual[$i];?>" onKeyUp="KPI_A1_Actual(<?php echo $i.",".$k.",".$s;?>)" size="4"/>
						%</strong>
						<input  type="hidden" name="kpitype<?php echo $i;?>"id="kpitype<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitype[$i];?>" size="4" readonly/>
						<input type="hidden" name="ix" id="ix" value="<?php echo $ix;?>" />
						<?php	for ($n=1;$n<=$ix;$n++){	?>
								<input type="hidden" name="vallowa<?php echo $n;?>" id="vallowa<?php echo $n;?>" value="<?php echo $vallowa[$n];?>" />
								<input type="hidden" name="descra<?php echo $n;?>" id="descra<?php echo $n;?>" value="<?php echo $descra[$n];?>" />
						<?php	}	?>
						</td>					
					<td valign="top"><p><strong>
						<input name="kpiunit<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiunit<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiunit[$i];?>" size="5" readonly/>
						</strong></p></td>
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiachiev<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiachiev<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiachiev[$i];?>" size="4"/>
						%</strong></td>
					<td align="center" valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiscore<?php echo $i;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiscore<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiscore[$i];?>" size="4"/>
						</strong></td>
				</tr>
			<?php	}}	?>
			
				<tr>
					
					<td height="25" colspan="7" align="right" valign="top" bgcolor="#F9F9F9"><strong>SCORE A2</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center" valign="top" bgcolor="#40E0D0"><span style="border:1px solid #CCCCCC; border-top:0;">
						<input name="ttl_kpisubweightb" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ttl_kpisubweightb"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweightb;?>" size="4" maxlength="5" style="text-align:center" readonly>
						</span></td>
					
				</tr>
			</table> 
			
			<?php } // $k>0?> 
			<br>

			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>B</strong></td>
					<td width="45" height="25" valign="middle" colspan="7">&nbsp;&nbsp;<strong>Leadership Competency - Total Weight = <?php echo $countcompw;?> %</strong></td>
				</tr>
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>No.</strong></td>
					<td width="130" align="center" valign="middle"><strong>Kompetency</strong></td>
					<td width="90" align="center" valign="middle"><strong>Target</strong></td>
					<td width="90" align="center" valign="middle"><strong>Weighted</strong></td>
					<td width="90" align="center" valign="middle"><strong>Actual</strong></td>
					<td width="58" align="center" valign="middle"><strong>Polarity</strong></td>
					<td width="76" align="center" valign="middle"><strong>Achievement</strong></td>
					<td width="76" align="center" valign="middle"><strong>Score</strong></td>
				</tr>
				<?php	// echo "459 =>".$countquestc[$n]."<br/>";
					for ($j=1;$j<=$countcomp;$j++){	
						$kpiscorec[$j]=($kpiscorec[$j]<>"")?($kpiscorec[$j]):"0";
				?>
				<tr>
					<td height="25" align="center" valign="top"><strong><?php echo $j.".";?></strong></td>
					<td valign="top">
					<input name="kpiindicatorc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiindicatorc<?php echo $j;?>" style="background:#FFF" size="70"   value="<?php echo $kpiindicatorc[$j];?>"  readonly/>
					
					<td valign="top" align="center"><strong>
						<input name="kpitargetc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpitargetc<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitargetc[$j];?>" size="3" readonly/>
						%</strong></td>
					<td valign="top" align="center"><strong>
						<input name="kpiweightc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiweightc<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiweightc[$j];?>" size="4" readonly/>
						%</strong></td>
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiactualc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiactualc<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiactualc[$j];?>" onKeyUp="KPI_B_Actual(<?php echo $j.",".$countcomp;?>)" size="4"/>
						%</strong>
						<input type="hidden" name="ij" id="ij" value="<?php echo $ij;?>" />
						<?php	for ($n=1;$n<=$ij;$n++){	?>
								<input type="hidden" name="vallowb<?php echo $n;?>" id="vallowb<?php echo $n;?>" value="<?php echo $vallowb[$n];?>" />
								<input type="hidden" name="descrb<?php echo $n;?>" id="descrb<?php echo $n;?>" value="<?php echo $descrb[$n];?>" />
						<?php	}	?>
						</td>
					<td valign="top"><p><strong>
						<input name="kpiunitc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="kpiunitc<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiunitc[$j];?>" size="5" readonly/>
						</strong></p></td>
					<td valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiachievc<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiachievc<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiachievc[$j];?>" size="4"/>
						%</strong></td>
					<td align="center" valign="top" bgcolor="#40E0D0"><strong>
						<input name="kpiscorec<?php echo $j;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" id="kpiscorec<?php echo $j;?>" style="background:#FFF;text-align:center" value="<?php echo $kpiscorec[$j];?>" size="4"/>
						</strong></td>
				</tr>
			<?php	}	?>
			
				<tr>
					<td height="25" colspan="7" align="right" valign="top" bgcolor="#F9F9F9"><strong>SCORE B</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center" valign="top" bgcolor="#40E0D0"><span style="border:1px solid #CCCCCC; border-top:0;">
						<input name="ttl_kpisubweightc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ttl_kpisubweightc"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweightc;?>" size="4" maxlength="5" style="text-align:center" readonly>
						</span></td>
					
				</tr>
			</table> 
			<br>

			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="45" height="25" align="center" valign="middle"><strong>C</strong></td>
					<td width="45" height="25" valign="middle" colspan="7">&nbsp;&nbsp;<strong>Recapitulation</strong></td>
				</tr>
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="265" height="25" align="center" valign="middle" colspan="2"><strong>PERFORMANCE</strong></td>
					<td width="76" align="center" valign="middle"><strong>SCORE</strong></td>
					<td width="180" align="center" valign="middle" colspan="5"><strong>EXPLANATION</strong></td>
				</tr>
				<?php	
					for ($n=1;$n<=2;$n++){														
						$recnamekpi=($n==1)?($prfmindicator):$comptcy;
						if (($kpirec_score<>"") && ($n==1)) {$recrscorekpi[$n]=$kpirec_score;}
						if (($comprec_score<>"") && ($n==2)) {$recrscorekpi[$n]=$comprec_score;}
						 // echo "1221 =>".$recrscorekpi[$n]." ".$kpirec_score."<br/>";
						
				?>
				<tr>
					<td height="25" align="center" valign="top"><strong><?php echo ($n==1)?("A"):"B";?></strong></td>
					<td valign="top" ><strong>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="recnamekpi" value="<?php echo $recnamekpi; ?>" readonly size="90" style="background:#FFF"/>
					</strong></td>
					
					<td align="center" valign="top" bgcolor="#40E0D0"><strong>
						<input name="recrscorekpi<?php echo $n;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="recrscorekpi<?php echo $n;?>" style="background:#FFF;text-align:center" value="<?php echo $recrscorekpi[$n];?>" size="5" readonly/>
						</strong>
						</td>
						
					
					</td>
					<td align="center" valign="top" colspan="3" bgcolor="#40E0D0"><strong>
						<input name="recdescrkpi<?php echo $n;?>" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="recdescrkpi<?php echo $n;?>" style="background:#FFF;text-align:center" value="<?php echo $recdescrkpi[$n];?>" size="30" readonly/>
						</strong></td>
				</tr>
			<?php	}	?>
			
				<tr>
					<td height="25" colspan="2" align="right" valign="top" bgcolor="#DCDCDC"><strong>TOTAL SCORE</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center" valign="top" bgcolor="#DCDCDC"><strong>
						<input name="ttl_recscore" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ttl_recscore" style="background:#FFF;text-align:center" value="<?php echo $ttl_recscore;?>" size="5" readonly>
						</strong></td>
						<input type="hidden" name="il" id="il" value="<?php echo $il;?>" />
						<?php	for ($n=1;$n<=$il;$n++){	?>
								<input type="hidden" name="vallowc<?php echo $n;?>" id="vallowc<?php echo $n;?>" value="<?php echo $vallowc[$n];?>" />
								<input type="hidden" name="descrc<?php echo $n;?>" id="descrc<?php echo $n;?>" value="<?php echo $descrc[$n];?>" />
						<?php	}	?>
					<td align="center" valign="top" bgcolor="#DCDCDC"><strong>
						<input name="ttl_recdesc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="ttl_recdesc" style="background:#FFF;text-align:center" value="<?php echo $ttl_recdesc;?>" size="30" readonly/>
						</strong></td>
					
				</tr>
			</table> 
			<br>
			
			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				
					<td height="25" valign="middle" colspan="7" bgcolor="#116B8D" style="color:#FFF;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>D&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;   Development Area</strong></td>
				
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="486" height="25" align="center" valign="middle" ><strong>AREA NEED FOR DEVELOPMENT</strong></td>
					<td width="486" align="center" valign="middle"><strong>DEVELOPMENT METHOD</strong></td>
				</tr>
				
				<tr>
					<td valign="top" >
						<strong>
							<textarea style="width:500px;" name="devarea" id="devarea" rows="4"><?php echo $devarea;?></textarea>
						</strong>
					</td>
					<td valign="top" >
						<strong>
							<textarea style="width:450px;" name="devmethod" id="devmethod" cols="65" rows="4">
								<?php echo $devmethod;?>
							</textarea>
						</strong>
					</td>
				</tr>
			</table>
			<br/>
			
			<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td height="25" valign="middle" colspan="7" bgcolor="#116B8D" style="color:#FFF;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>E&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;   Comments</strong></td>
				</tr>
				<tr bgcolor="#116B8D" style="color:#FFF;">
					<td width="486" height="25" align="center" valign="middle" ><strong>EMPLOYEE</strong></td>
					<td width="486" align="center" valign="middle"><strong>SUPERIOR</strong></td>
				</tr>
				
				<tr>
					<td valign="top" ><strong><textarea style="width:500px;" name="empidcmt" id="empidcmt" cols="85" rows="4"><?php echo $empidcmt;?></textarea></strong></td>
					<td valign="top" ><strong><textarea style="width:450px;" name="spvcmt" id="spvcmt" cols="65" rows="4"><?php echo $spvcmt;?></textarea></strong></td>
				</tr>
				<tr>
					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empidcmt_dt" id="empidcmt_dt" value="<?php echo $empidcmt_dt;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
						<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('empidcmt_dt').focus();" align="top">
					</td>
					<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="spvcmt_dt" id="spvcmt_dt" value="<?php echo $spvcmt_dt;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
						<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('spvcmt_dt').focus();" align="top">
					</td>
				</tr>
			</table>
			<br/>
			<p>
			<table width="956" height="50" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
				<tr>
					<td>
						<input type="button" name="btnback" id="btnback" value="   back   " onClick="window.location='<?php echo $uri; ?>?menu=tbapr_kpilista.php'" class="button_other">
						<?php
						if($fnmu=='c'){ 
						?>
						<input type="submit" name="btnsave" id="btnsave" value="    save   " onClick="return tanyasave()" class="button_add">
						<?php
						}
						?>
					</p>
					</td>
				</tr>
			</table>
  
			<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:240px; top:150px; left:480px; visibility:hidden;">
				<div style="clear:both; height:1px;"></div>
				<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<strong>List KPI Performance</strong>
				</div>
				<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
					<strong>X</strong>
				</div>
				<div style="clear:both; height:5px;"></div>
				<div style="height:180px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
					<div style="overflow:auto; height:350px;">
						<br />
						<table width="600" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
							<tr bgcolor="#F3F3F3">
								<th width="106" height="25" style="padding: 5px;">ID KPI</th>
								<th width="131" style="padding: 5px;">Name KPI</th>
								<th width="133" style="padding: 5px;">Descr KPI</th>   
								<th width="100" style="padding: 5px;">Type KPI</th>
								<th width="29" style="padding: 5px;">Cek</th>
							</tr>
							<?php
								$n=0;

								if (!empty($empid)){				
									$query="select * from `tbaprkpia_b`";
									$mysql=sql_query($query);
									
									while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
										$lists=@explode(",", $r['attendee']);
										
										for($i=0;$i<count($lists);$i++){
											$s1[$i]=$lists[$i];
											
											if ($s1[$i]==$empid){
												$n++;
												$idkpis=$r['idkpi'];
												$namekpis=$r['kpiname'];
												$desckpis=$r['kpi_descr'];
												$typekpis=$r['type_apr'];
												$typekpis=($typekpis==1)?("Semester"):"Annual";
							?>
												<tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
													<td height="25" style="padding:0"><input name="t1" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t1" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $idkpis;?>"></td>
													<td style="padding:0"><input name="t2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $namekpis;?>"></td>
													<td style="padding:0"><input name="t3" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $desckpis;?>"></td>
													<td style="padding:0"><input name="t4" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $typekpis;?>"></td>
													<td style="padding:0" align="center" onClick="frmAprsl.submit();"><img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $idkpis;?>', 'add')" ></td>
												</tr>
							
							<?php
											}
										}
									}
								}
							?>
						</table>
					</div>
				</div>
			</div>
	</div>
	<?php //printListEmp("frmAprsl");?>
	
	
	
	
	<div id="controlFrm2" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:100px; left:180px; visibility:hidden;">
		<div style="clear:both; height:1px;"></div>
		<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
		  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee 22</strong>
		</div>
		<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList2();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
			<strong>X</strong>
		</div>
		<div style="clear:both; height:5px;"></div>
		<div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
			<div style="overflow:auto; height:350px;">
				<br />
				<table width="800" border="0" cellpadding="0" cellspacing="0">
					<tr>
						<td height="30" colspan="3">
							
						
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none;" id="status_list_emp"/>
							<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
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
									$where="";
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
										
										if (!empty($comp)){
											$where.= "`companyid` like '%$comp%'";		
										}
										
										if (!empty($deptid)){
											if (!empty($comp)){$where.=" and ";}
											// $where.= "(`deptid`='$deptid')";
											$where.= "($deptid)";
										}				
									}else{
										$where=" where `empid`='$empid'";
									}
					
									if (!empty($where)){				
										$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
									}else{
										$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
									}
					
									$mysql=sql_query($query);
									
									// echo $query;
					
									while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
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
												<!--<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">-->
												<!--<input type="button"  class="btn_select_1" class="button_add" value="Select" name="btn_add" onClick="tes('<?php echo $n;?>');"/>-->
												<input type="button" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
									
											</td>
											<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
												<?php //echo $r['empid'];?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['firstname']." ".$r['midname']." ".$r['lastname'];?>"/>
												<?php
													list($sposid,$sposname)=explode(",",$r['positionid']);
												?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superposition<?php echo $n;?>" value="<?php echo $sposname;?>"/>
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
										<td width="44" height="30" align="center" style="<?php echo $border1;?>">
											
										</td>
										<td width="44" height="30" align="center" style="<?php echo $border1;?>">
											
										</td>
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
							
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
	
	<?php printListEmp("frmAprsl");?>
	
</form>
</body>
</html>
