<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa_auto.php";
	// include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
		
	if ($_POST['process']){
		$start=microtime(true);
			
		// $empid = "200600071";
		
		$Arr_ex=explode(",",$_POST['txtContent']);
		$Arr_Uniq=array_unique($Arr_ex);
		$Juml_arr=max(array_keys($Arr_Uniq));
		
		// echo "43 =>".$Juml_arr."<br/>";
		$emp_arr="(";
		for($AA=1;$AA<=$Juml_arr;$AA++){
			if($emp_arr<>"("){
				$emp_arr.=",";
				$ngy_arr.="_";
			}
			$empid=$Arr_Uniq[$AA];
			$emp_arr.="'".$empid."'";
			$ngy_arr.=$empid;
		}
		$emp_arr.=")";
		
			$empid=$Arr_Uniq[$AA];
			
			// $empid = str_replace("*", "", $_POST['empid']);
			$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
			$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
			
			if(($_POST['datepicker'] == "") && ($_POST['datepicker2'] == "")){			
				$datepicker=getMyCookies("datepicker");
				$datepicker2=getMyCookies("datepicker2");
			}else{
				$datepicker =$_POST['datepicker'];
				$datepicker2 =$_POST['datepicker2'];
				
				setMyCookies("datepicker",$datepicker);
				setMyCookies("datepicker2",$datepicker2);
			}
			
			if($empid<>""){
				$whj=" AND `empid`='$empid'";
			}else{
				$whj="";
			}
			// $SQ="delete from `rpt_dailytsa_fix` where `datem` between '$datepicker' and '$datepicker2'".$whj;
			// sql_query($SQ);
			$PROC="";
			$PROC2="";
			getLockAtt($datepicker);
			
			if($Lock==0){
				$PROC="1";
			}else{
				$PROC="";
			}
			
			getLockAtt($datepicker2);
			
			if($Lock==0){
				$PROC2="1";
			}else{
				$PROC2="";
			}
			IF($PROC=="1" && $PROC2=="1"){
				// echo "46 =>".$empid."<br/>";
				ExecuteData("daily");	
				// exit;	
				$end=microtime(true);
				$time=$end - $start;
				
				// $FF="insert into `tbinfomanuala` (`data`,`datefr`,`datetl`,`username`, `datetime`) VALUES ('$ngy_arr', '$datepicker', '$datepicker2', '".getMyCookies('keico_username')."', '".date('Y-m-d H:i:s')."')";
				
				// echo "105 =>".$FF."<br/>";
				// exit;
				
				sql_query("insert into `tbinfomanuala` (`data`,`datefr`,`datetl`,`username`, `datetime`) VALUES ('$ngy_arr', '$datepicker', '$datepicker2', '".getMyCookies('keico_username')."', '".date('Y-m-d H:i:s')."')");
				
				// $msg="Proses absensi memakan waktu sebanyak <u>" . round($time, 3) . "</u> microseconds.";
			}else{
				// echo "<script type='text/javascript'>alert('Empid  Cannot Delete, Attendance has been locked');</script>";
			}
		
		 echo "<script type='text/javascript'>alert('Process Success');document.location.href='?menu=tbaprocessa.php'</script>";
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$divisionid = "";
	} else {	
		if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
  		if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
		
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		
		// echo "74 =>".$divisionid."<br/>";
		// echo "75 ->".$empid."<br/>";
		if ($empid!='' && $empid<>"*"){
			$sqlquery="SELECT * FROM `tbempinfa` where `empid`='$empid'";
			$Rquery=sql_query($sqlquery);
			
			$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
			$divisionid=$data['divisionid'];
			$deptid=$data['deptid'];
		}
	}
	
	// Pendefinisian tgl
  	// if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
  	$datepicker=date("Y-m-d");
  	// if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
  	$datepicker2=date("Y-m-d");
	$empid="";
?>

<?php echo $grabber;?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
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
			"searching": false,
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);

							
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
		
		keyUp();
	});
	
	
	function keyUp(){
		
		var dptFilter=$("#dptFilter").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"app/attendance/loadDataManualProses.php",
			data:"dptFilter="+dptFilter+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
	
	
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
		wait.background="#FFF";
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
	
	function inptotext(varCount){
		var OldText=$('#txtContent').val().trim();
		 	
		for (i=1;i<=varCount;i++){
			var chk = document.getElementById("empid_up"+i).value;	
			var box=document.getElementById("active_p("+i+")").checked;
			
			
			if (box == true){
				var CHK2=OldText + "," + chk;
				$('#txtContent').val(CHK2);
			}
		}
	}
	
	function checkAll(varObj, varCount){
		
		for (i=1;i<=varCount;i++){
			if (document.getElementById(varObj+"("+i+")")){	
				var box=document.getElementById(varObj+"("+i+")").checked;
				// alert(box);
				
				if (box == false){
					// alert(box);
					document.getElementById(varObj+"("+i+")").checked = true;
					var chk = document.getElementById("empid_up"+i).value;	
					var OldText=$('#txtContent').val().trim();
					var CHK2=OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');
					
				}
			}
			var ty=1;
		}
		
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
				
			var box=document.getElementById(varObj+"("+i+")").checked;
			// alert(box);
			if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Attendance Process</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaprocessa.php" name="frmTAS">
<div id='container' style="float:left">
  <div style="border:1px solid #CCC; width:550px; overflow:auto; margin-top:20px;">
    <table width="550" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  
	  
	  
	   <tr style="display:none">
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
      <tr style="display:none">
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
			<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
        </td>
      </tr>
	  
	  <tr style="display:none">
        <td height="27"><strong>Division</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
				// echo "206 =>".$divisionid."<br/>";
		?>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				
			} 
		?>
        </select>
        <?php
			}
		?>
        </td>
      </tr>
	  
	  <tr style="display:none">
        <td height="27"><strong>Department</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ";
			$Rquery=sql_query($sqlquery);
			
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
				echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
			} 
		?>
        </select>
        <?php
			}
		?>
        </td>
      </tr>
	  
      <tr>
        <td height="27"><strong>Periode</strong></td>
        <td>
        	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:550px; overflow:hidden">
    <table width="550" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="process" id="process" class="button_add" value="Process" onClick="return cekDate('datepicker', 'datepicker2');" />
        <input type="reset" name="clear" id="clear" class="button_other" value="Clear" />
        <?php
			if($msg != ""){
				echo "<br /><p style=\"padding-left: 10px; color: red; font-size: 10px;\"><b><i>$msg</i></b></p>";
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>




	Filter Dept :
	<select onChange="keyUp()" id="dptFilter">
		<option></option>
		<?php 
			$S="select * from `tbtdepta`";
			$Q=sql_query($S);
			while($D=sql_fetch_array($Q,1)){
				$dpt=$D['deptid'].",".$D['deptname'];
		?>
				<option value="<?php echo $dpt;?>"><?php echo $D['deptname'];?></option>
		<?php
			}
		?>
	</select>

 <div style="float:left; width:500px;">
	<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
		<img src='image/check.jpg' width='15' align='top' />CheckAll&nbsp;&nbsp;
	</div>				
	<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
		&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />UncheckAll
	</div>
	<div style="height:500px; width:450px; overflow:auto;">
		<table width="300" border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td height="30" colspan="3">
					<table width="300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
						<thead>
							<tr bgcolor="#F3F3F3">
								<th  height="30" align="center" style="<?php echo $border1;?>">
									<strong>Action</strong>
								</th>
								
								<th align="center" style="<?php echo $border1;?>">
									<strong>USER ID</strong>
								</th>
								<th align="center" style="<?php echo $border1;?>">
									<strong>NIK</strong>
								</th>
								<th align="center" style="<?php echo $border1;?>">
									<strong>Full name</strong>
								</th>
								<th align="center" style="<?php echo $border1;?>">
									<strong>Department</strong>
								</th>
							</tr>
						</thead>
						<tbody id="tbodymytable2">
					
							
						</tbody>
						
						<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</table>
				</td>
			</tr>
		</table>
	</div>
</div>
<textarea id="txtContent" name="txtContent" style="display:none">
	<?php echo $_POST['txtContent'];?>
</textarea>

</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=tbaprocessa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
