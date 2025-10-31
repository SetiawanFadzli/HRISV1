<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//===========================	

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_POST['preview'])){
		$_POST['preview']="";
	}
	
	if(!isset($_POST["clear"])){
		$_POST["clear"]="";
	}
	
	if(!isset($_POST['empid'])){
		 $_POST['empid']="";
	}
	
	if(!isset($_POST['name'])){
		$_POST['name']="";
	}
	
	if(!isset($_POST['deptid'])){
		$_POST['deptid']="";
	}
	
	if(!isset($_POST['titleid'])){
		$_POST['titleid']="";
	}
	
	if(!isset($_POST['companyid'])){
		$_POST['companyid']="";
	}
	
	if(!isset($_POST['divisionid'])){
		$_POST['divisionid']="";
	}
		
	if ($_POST["preview"]){
		
		$start=microtime(true);		
		if (isset($_POST['empid'])){
			$empid = str_replace("*", "", $_POST['empid']);
		}else{
			$empid='';
		}
		
		$deptid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"),array("","-amp-"),$_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"),array("","-amp-"), $_POST['divisionid']);
		$empcatid = $_POST['category'];
		
		
		if (isset($_POST['chkpresent'])){
			$chkpresent= $_POST['chkpresent'];
		}
		if (isset($_POST['chkabsent'])){
			$chkabsent= $_POST['chkabsent'];
		}
		
		if(isset($_POST['chknotworking'])){
			$chknotworking= $_POST['chknotworking'];
		}
		
		if (isset($_POST['chkleave'])){
			$chkleave= $_POST['chkleave'];	
		}
		
		if (isset($_POST['workarea'])){
			$wa = $_POST['workarea'];
		}
		
		$from_month=sprintf("%02d", $_POST['from_month']);			
		$from_years=$_POST['from_years'];		
		$periode=$from_years . "-" . $from_month."-01";		
		$maxdays = date('t',strtotime($periode));		
		$datepicker=$periode;
		$datepicker2=$from_years . "-" . $from_month."-".$maxdays;		
		
		$periodeprev=date('Y-m-d', strtotime($periode.' -1 MONTH'));
		$maxdaysprev = date('t',strtotime($periodeprev));		
		$startdateprev=$periodeprev;
		list($yy,$mm,$dd)=explode("-",$periodeprev);
		$enddateprev=$yy . "-" . $mm."-".$maxdaysprev;	
		
		$datepicker= $_POST['datepicker'];
		$datepicker2= $_POST['datepicker2'];
		// $startdate= $datepicker;
		// $enddate= $datepicker2;
		
		// echo "102 =>".$datepicker."<br/>";
		// echo "103 =>".$datepicker2."<br/>";
		
		$_SESSION["date1"]=$datepicker;
		$_SESSION["date2"]=$datepicker2;
		
		$TEMP=array("nik" => $empid, "company" => $companyid, "division" => $divisionid, 
					"department" => $deptid, "title" => $titleid, "wa"=>$wa);
										
		$sqlR="DELETE FROM `rep_sum_daily` WHERE `username`='$keico_username'";	
		sql_query($sqlR);
		
		ExecuteData("recap");
		// echo "masuk asd ";exit;
		
		$end=microtime(true);
		//echo "Proses report memakan waktu " . ($end - $start) . "ms<br />";
		if(isset($TEMP["empid"])){
			$empid = $TEMP["empid"];
		}
		if (isset($TEMP["company"])){
			$companyid =  $TEMP["company"];
		}
		
		if(isset($TEMP["division"])){
			$divisionid =  $TEMP["division"];	
		}
		
		if(isset($TEMP["department"])){
			$deptid =  $TEMP["department"];
		}
		
		if (isset($TEMP["title"])){
			$titleid =  $TEMP["title"];	
		}
		
		if(isset($TEMP["wa"])){
			$wa =  $TEMP["wa"];	
		}
			
		header("location:".$uri."?menu=rptarecapitulationarpt.php&empid=$empid&companyid=$companyid&divisionid=$divisionid&deptid=$deptid&periode=$periode&startdate=$startdate&enddate=$enddate&startdateprev=$startdateprev&enddateprev=$enddateprev&wa=$wa");		
	} else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['positionid'];
		$workarea = $r['placeofjob'];
		$empcatid = $r['empcatid'];
		// echo "164 =>".$category."<br/>";
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}

	if(strtolower($keico_username) == "everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyids=$r['companyid'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['positionid'];
		$workarea = $r['placeofjob'];
	}
	
	if(empty($empid)){ $empid="*"; $name="*"; } 
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	
	if(!isset($cut1)){
		$cut1="";
	}
	
	// echo "204 =>".$cut1."<br/>";
	// echo "205 =>".$cut2."<br/>";
	
	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;
	if($dtinc<>"" && $cut1<>""){
		if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
	}
	if(!isset($cut2)){
		$cut2="";
	}
	if($dtinc<>"" && $cut2<>""){
		if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	}
	
	$datepicker=date("Y-m-d");
	$datepicker2=date("Y-m-d");
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Attendance - Report Recapitulation</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$('#myTable2').DataTable({
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
						.appendTo( $(column.header()).empty() )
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
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
//		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
//		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>
<?php
	if(!isset($load)){
		$load="";
	}
?>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Recapitulation Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptarecapitulationa.php" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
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
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($ccid,$ccname)=explode(",",$companyid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ccname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
			$comp=explode(",", $companyids);
			
			$query="SELECT * FROM `tbtcompanya`";
			$Rquery=sql_query($query);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'] . ',' . $data['companyname'];
				// $find=array_search($compName, $ArrComp);
				// if($find){
					$ya=(strtolower($companys) == strtolower($companyid))? " selected": "";
					echo "<option value='$companys'{$ya}>$compName</option>";
				// }
			}
		?>
        </select>
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($dvid,$dvname)=explode(",",$deptid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dvname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY divisionname";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select>
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($dpid,$dpname)=explode(",",$deptid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dpname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' ORDER BY deptname";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				// $ono=array_search($deptName,$ArrDept);
				// if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				// }
			} 
		?>
        </select>
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
				list($ttlid,$ttlname)=explode(",",$titleid);
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ttlname; ?>" style="width: 275px;" readonly>
        <input type="hidden" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
				$ada=0;
				if (($divisionid<>"") && ($deptid=="")){
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `positionid` ASC";
					$ada=1;
				}else if (($divisionid<>"") && ($deptid<>"") ){
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `positionid` ASC";;
					$ada=1;
				}else{
					$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$ada=0;
				}
				if ($ada==1) {
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$titles=$data['positionid'];
						$titlesx=explode(",",$data['positionid']);
						$titleName=$titlesx[1];
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$titlesx[1]."</option>";
					} 
					
				}else{
					$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
					//$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$titleName=$data['descr'];
						$titles=$data['positionid'].','.$data['descr'];
						// $iso=array_search($titleName,$ArrTitle);
						// if($iso){
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$data['descr']."</option>";
						// }
					} 
				}
		?>
            </select>
        <?php
			}
		?>
        </td>
      </tr>
	  
	  <!--<tr>
        <td height="27"><strong>Working Area</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="workarea" id="workarea" value="<?php echo $workarea; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="workarea" id="workarea">
            <option value="">*</option>
            <?php 
				$ada=0;
				if (($divisionid<>"") && ($deptid=="")){
					$sqlquery="SELECT DISTINCT(`placeofjob`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `placeofjob` ASC";
					$ada=1;
				}else if (($divisionid<>"") && ($deptid<>"")){
					$sqlquery="SELECT DISTINCT(`placeofjob`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `placeofjob` ASC";;
					$ada=1;
				}else{
					$sqlquery="SELECT DISTINCT(`placeofjob`)  FROM `tbempinfa` ORDER BY `placeofjob` ASC";
					$ada=0;
				}
				if ($ada==1) {
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$wa=$data['placeofjob'];
							$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
							echo "<option value='$wa' $ya> ".$data['placeofjob']."</option>";
					} 
					
				}else{
					$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
					$sqlquery="SELECT DISTINCT(`placeofjob`) as worka FROM `tbempinfa` order by worka";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 				
						$wa=$data['worka'];				
						$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
						echo "<option value='$wa' $ya> ".$data['worka']."</option>";
						
					} 
				}
		?>
            </select>
        <?php
			}
		?>
        </td>
      </tr> -->
	  
      <!--<tr>
        <td height="27"><strong>Date</strong></td>
        <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
          <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'></td>
      </tr>-->
	  
	  
	  
	   <?php
	  if($keico_username<>"everyone"){//
	  ?>
	   <tr>
        <td height="27"><strong>Category</strong></td>
        <td><select name="category">
				<?php
				if(!isset($empcatid)){
					$empcatid="";
				}
					
				$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r){
					$viewempstf=$r['viewempstf'];
					$viewempopr=$r['viewempopr'];
					$viewemphl=$r['viewemphl'];
				}
				
				if(strtolower($keico_username)=="admin"){
				?>
				
					<option></option>
					
					<option value="1,Staff" <?php if($empcatid=="1,Staff"){echo "selected='selected'";}?>>Staff</option>
					<option value="2,Operator" <?php if($empcatid=="2,Operator"){echo "selected='selected'";}?>>Operator</option>
					<option value="3,Harian Lepas" <?php if($empcatid=="3,Harian Lepas"){echo "selected='selected'";}?>>Harian Lepas</option>
				
				<?php
				}else{
					if(strtolower($keico_username)<>"everyone"){//untuk user 
				?>
						<option></option>
				<?php
						if($viewempstf=="c"){
							?>
							<option value="1,Staff" <?php if($empcatid=="1,Staff"){echo "selected='selected'";}?>>Staff</option>
							<?php
						}
						
						if($viewempopr=="c"){
							?>
							<option value="2,Operator" <?php if($empcatid=="2,Operator"){echo "selected='selected'";}?>>Operator</option>
							<?php
						}
						
						if($viewemphl=="c"){
							?>
							<option value="3,Harian Lepas" <?php if($empcatid=="3,Harian Lepas"){echo "selected='selected'";}?>>Harian Lepas</option>
							<?php
						}
					}
				}
				?>
			</select>
        </td>
      </tr>
	  <?php
	  }
	  ?>
	  
	  
	  
	  <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
			<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" /> <strong>To</strong> <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>"/>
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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptarecapitulationa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>
