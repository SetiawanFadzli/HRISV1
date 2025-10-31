<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_history.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");	
		
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Manual Input";
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:$valuemenu");
		exit();
	}	
	
	if($_POST["save"]){
		// echo "34 =>".$_POST['empid1']."<br/>";		
		$dataFor=$_POST['data-for'];				
		$dataSet=$_POST['data-set'];
						
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$time=$_POST['time'];		
		$time3=$_POST['time3'];		
		$status=$_POST['status'];
		
		$datet2=$_POST['datet2'];
		$time2=$_POST['time2'];		
		$status2=$_POST['status2'];
		$chkenforce=$_POST['chkenforce'];
		$approved=$_POST['approved'];
		$datet3=$_POST['datet3'];
		$valid=0;		
		
		if($dataSet == 1){
			for($i=1; $i <= $_POST["count"]; $i++){
				$chks[$i]=$_POST["chk_emp" . $i];
				// echo "54 ->".$chks[$i]." i =>".$i."<br/>";
				if($chks[$i] == "on"){
					$valid=1;
				}
			}
		}
		
		//getLockAtt($datet);
		$Lock=0;
		if($Lock==0){
			if(($dataSet == 1 && $valid == 1) || ($dataSet == 0)){
				if ($_SESSION['token']!=$_POST['token_form']){
					unset($_SESSION['token']);
				}else{
					// save();
					
					
					$Arr_ex=explode(",",$_POST['txtContent']);
					$Arr_Uniq=array_unique($Arr_ex);
					// print_r($Arr_Uniq)."<br/>";
					$Juml_arr=max(array_keys($Arr_Uniq));
					
					for($AA=1;$AA<=$Juml_arr;$AA++){
						$empid=trim($Arr_Uniq[$AA]);
						save();
						// echo "79 =>".$empid."<br/>";
					}
					$filter_division=$_POST['filterdiv'];
					$filter_dept=$_POST['dptFilter'];
					$filter_cat=$_POST['filtercat'];
					// exit;
					echo "<script language='javascript'>alert('Save process success');</script>";
					
					include "proses_daily_att.php";
				}
			} else {
				echo "<script>alert('Please select employee first.');</script>";	
			}
		}else{
			echo "<script type='text/javascript'>alert('Attendance has been locked');</script>";
		}
		
		$empid = getMyCookies("empid");
		setMyCookies("id", $empid);	
		
		//fungsi clear
		$empid='';
		// $time='00:00';
		// $time2='00:00';
	} else if(strtolower($_GET["action"]) == "selected"){
		$empid = $_GET["empid"];
		$datet = date("Y-m-d");
		$datet2 = date("Y-m-d");
		$time = "00:00";
		$time2 = "00:00";
		
		$dataFor = $_COOKIE["dataFor"];
		$dataSet = $_COOKIE["dataSet"];	
		
		setMyCookies("id", $empid);
				
		$empid = getMyCookies("empid");
		$page=1;
	}else if(strtolower($_GET["action"]) == "change"){
		$dataFor=$_POST['data-for'];				
		$dataSet=$_POST['data-set'];
		$dpid=$_POST['dpid'];
		setMyCookies("dpid", $dpid);
		$datet=$_POST['datet'];
		setMyCookies("datet_manual",$datet);
		
		// echo "104 =>".$datet."<br/>";
		$datet2=$_POST['datet2'];
		$datet3=$_POST['datet3'];
		$time = $_POST["time"];
		setMyCookies("timet_manual",$time);
		$time2 = $_POST["time2"];
		// echo "masuk";
	}else {		
		$empid = $_GET['id'];	
		$status = $_GET['fk'];
		
		setMyCookies("id", $empid);	
		
		if($status == 30){ 
			$dataFor=1;
			$datet2 = $_GET['datet'];
			$time2 =  substr($_GET['time'], 0, 5);
		} else {
			$datet = $_GET['datet'];
			// echo "141 =>".$datet."<br/>";
			$datet3 = getMyCookies("datet3");
			$time = substr($_GET['time'], 0, 5);
			if($empid != "")				
				$dataFor=0;	
			else
				$dataFor=2;	
		}
		
		$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$datet' AND 
				LEFT(`time`, 5) = '$time' AND `fk` = '$status' AND `nodeid` = '0000002'";
				
		$query2="SELECT * FROM [tbarawdata] WHERE [empid] = '$empid' AND [datet] = '$datet' AND 
				LEFT(CONVERT(CHAR(8), CAST([time] AS TIME)), 5) = '$time' AND [fk] = '$status' 
				AND [nodeid] = '0000002'";
		
		$exec=sql_query($query, $query2);
		$r=sql_fetch_array($exec, MYSQLI_ASSOC);		
		$approved=$r['approved'];
		
		$msgs="";
		
		if ($approved=='Accept' or $approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	if($_POST['reload']){
		$dataFor=2;
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$time=$_POST['time'];		
		$time3=$_POST['time3'];		
		$status=$_POST['status'];
		
		$datet2=$_POST['datet2'];
		$time2=$_POST['time2'];		
		$status2=$_POST['status2'];
		$chkenforce=$_POST['chkenforce'];
		$approved=$_POST['approved'];
		$datet3=$_POST['datet3'];		
	}
	
	

	function save() {
		global $msg; global $empid; global $datet; global $username; global $time; global $arrmenuupd; 
		global $status; global $fndmenu; global $arrmenuwrt; global $approved; global $keico_username; 
		global $hal; global $datet2; global $field_lock_pay; global $uri; global $chks; global $time3;
		global $status2; global $datet3; global $updateid; global $dataSet; global $time2; global $now; 
		global $dataFor; 
		
		//buat reset $status didefault 0 '03032020
		$status=0;
		$status2=0;
		
		//GetLock_Payroll_Form('`tbarawdata`', 'empid',$empid, 'datet',$datet, "input");
		
		// echo "201 =>".$dataFor."<br/>";
			$field_lock_pay = 0;
			if ($field_lock_pay == 0){	
				if ($fndmenu > 0){
					if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0; 
				} else {
					$authorized=0;
				}
				
				if ($authorized == 1){
					$aktif=0;
					$cek=1;
				}else{
					$msg="You don't have access to write data..";	
					echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
				} // $authorized = 1
				
				if($cek == 1){
					$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
						  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
						  `date_acc3`, `fproc`)  VALUES ";
							
					if($dataFor == 0){ //IN
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
						
				
						/*$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', '', 'u', '$now', '$now')";*/
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now','1')";
						
						
						// echo "239 =>".$query."<br/>";
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User("Add", $hal, $empid);
								else
									Log_User("Update", $hal, $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					} else if($dataFor == 1){
						$dt2=$datet2;
						$dt=$datet;
						$tm=$time;
						$tm2=$time2;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						/*$query=$sql . "('$empid', '$dt2', '$tm2', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', '', 'u', '$now', '$now')";*/
				
						$query=$sql . "('$empid', '$dt2', '$tm2', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now','1')";
								
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User("Add", $hal, $empid);
								else
									Log_User("Update", $hal, $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					} else if($dataFor == 2){
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
						$time_after_save=$tm;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						/*$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', '', 'u', '$now', '$now')";*/
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now','1')";
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User("Add", $hal, $empid);
								else
									Log_User("Update", $hal, $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
						
						$dt2=$datet2;
						$dt=$datet2;
						$tm=$time2;
						$status=$status2;
					
						
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						/*$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', '', 'u', '$now', '$now')";*/
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now','1')";
						
						$hasil=sql_query($query);
						// echo "325 =>".$tm."<br/>";
						$time2_after_save=$tm;
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User("Add", $hal, $empid);
								else
									Log_User("Update", $hal, $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
					} 
					
					if(empty($msg)){
						// echo "<script language='javascript'>alert('Save process success'); window.location='$uri?menu=tbalistmanualinputsa.php';</script>";
					} else {
						echo "<script language='javascript'>alert('Save process fail');</script>";
					}
				} // $cek = 1
			}else{
				echo "<script language='javascript'>alert('Cant Process because data has been Locked..');</script>";
			} // $field_lock_pay = 0
		
	}	
	
	// if(empty($time)) $time="00:00";
  	if(empty($datet)) $datet=date("Y-m-d"); 
	// if(empty($time2)) $time2="00:00";
  	if(empty($datet2)) $datet2=date("Y-m-d");
	
?>
<html>
<head>
<title>Attendance -> Manual Input</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript">
$(document).ready( function () {
	$('#myTable').DataTable({
		initComplete: function () {
			// this.api().columns([0, 1, 9]).every( function () {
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
	
	keyUp2();
});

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

function inptotext(varCount){
	// alert(varCount);
	var T=document.getElementById(varCount).value;
	var Chk = document.getElementById(varCount).checked;
	// alert(Chk);
	var OldText=$('#txtContent').val().trim();
	var CHK2=OldText + "," + T
	
	if(Chk==true){
		document.getElementById("txtContent").value=CHK2;
	}else{
		var rep = OldText.replace(","+T, "");
		document.getElementById("txtContent").value=rep;
	}
}

function keyUp2(){
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();

		var txt=$('#txtContent').val().trim();
		// alert(txt);
		$.ajax({
			type:"POST",
			url:"app/attendance/loadDataManualInput.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Manual Input</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbamanualinputsa.php&action=change" name="frmTAS">
	<div id="container">
		<?php
			if($_GET['action']<>"edit"){
		?>
			<!--<div style="float:left; width:500px; ">-->
					<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
						&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
					</div>				
					<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; ">
						<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
					</div>
					<div>
						Filter  &nbsp;&nbsp;
						Division :
						<select onChange="keyUp2()" id="filterdiv" name="filterdiv" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$S="select * from `tbtdivisiona` ORDER BY divisionname";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$dpta=$D['divisionid'].",".$D['divisionname'];
									if($dpta==$filter_division){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $dpta;?>" <?php echo $ya;?>><?php echo $D['divisionname'];?></option>
							<?php
								}
								
								
							?>
						</select>&nbsp;&nbsp;
						Dept :
						<select onChange="keyUp2()" id="dptFilter" name="dptFilter" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$S="select * from `tbtdepta` ORDER BY deptname";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q,1)){
									$dpt=$D['deptid'].",".$D['deptname'];
									if($dpt==$filter_dept){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $dpt;?>" <?php echo $ya;?>><?php echo $D['deptname'];?></option>
							<?php
								}
							?>
						</select>&nbsp;&nbsp;
						Category :
						<select onChange="keyUp2()" id="filtercat" name="filtercat" onclick="uncheckAll('active_p', '2000');">
							<option></option>
							<?php 
								$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
								for($i=1; $i <= count($arrCategory); $i++){
									$arrCategory_e=explode(",",$arrCategory[$i]);
									$arrCategory_name=$arrCategory_e[1];
									
									if($filter_cat==$arrCategory[$i]){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
									<option value="<?php echo $arrCategory[$i];?>" <?php echo $ya;?>><?php echo $arrCategory_name;?></option>
							<?php
								}
							?>
						</select>
					</div>	
				
				
				<div style="height:200px; width:930px; overflow:auto;">
					<table width="930" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td height="30" colspan="3">
								<table width="930" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
									<thead>
										<tr bgcolor="#F3F3F3">
											<th  height="30" align="center" style="<?php echo $border1;?>"  width="10">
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
												<strong>Division</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Department</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Category</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Shift</strong>
											</th>
											<th align="center" style="<?php echo $border1;?>">
												<strong>Scedule</strong>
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
			<!--</div>-->
			<!--<textarea id="txtContent" name="txtContent" style="display:none;">-->
			<textarea id="txtContent" name="txtContent" style="display:none;">
				<?php echo $_POST['txtContent'];?>
			</textarea>
			<?php
			}else{
			?>
				<input type="text" name="input_edit" value="ada" style="display:none"/>
			<?php
			}
			?>




	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
		<table width="850" border="0" cellspacing="2" cellpadding="2" id="tblContainer">
			<tr>
				<td height="30" colspan="4" class="title_in_box1">Manual Input Information</td>
			</tr>
			<tr>
				<td height="5" colspan="4"></td>
			</tr>
			<?php
			if($_GET['action']=="edit"){
			?>
				<tr class="data-filter">
					<td width="136" height="25"><strong>Empid</strong></td>
					<td width="310">
						<input type="text" name="empid" value="<?php echo $_GET['id'];?>" readonly="readonly"/>
					</td>
				</tr>
				<?php
					$S_emp="SELECT * FROM `tbempinfa` WHERE `empid`='".$_GET['id']."'";
					$Q_emp=sql_query($S_emp);
					$D_emp=sql_fetch_array($Q_emp,1);
					$Fullname=$D_emp['firstname']." ".$D_emp['midname']." ".$D_emp['lastname'];
				?>
				<tr class="data-filter">
					<td width="136" height="25"><strong>Fullname</strong></td>
					<td width="310">
						<input type="text" value="<?php echo $Fullname;?>" readonly="readonly"/>
					</td>
				</tr>
			<?php
			}
			?>
	  
      <tr class="data-filter">
        <td width="136" height="25"><strong>Data For</strong></td>
        <td width="310">
        	<select name="data-for" onChange="changeView()" style="width: 155px;">
            <?php
				// $dataFors=array("IN", "OUT", "IN & OUT", "BREAK OUT", "BREAK IN", "BREAK OUT & BREAK IN ");
				$dataFors=array("IN", "OUT", "IN & OUT");
				for($i=0; $i < count($dataFors); $i++){
					$ya=($i == $dataFor)? " selected": "";
					echo "<option value=\"{$i}\"{$ya}>{$dataFors[$i]}</option>";
				}
			?>	
            </select> 
        </td>
        <!--<td width="62" <?php if($empid != "") echo "style=\"display: none;\""; ?>><strong>Data Set</strong></td>
        <td width="365" <?php if($empid != "") echo "style=\"display: none;\"" ;?>>           
        	<select name="data-set" onChange="changeData()" style="width: 135px;">
            <?php
				$dataSets=array("Single Data", "Multiple Data");
				for($i=0; $i < count($dataSets); $i++){
					$ya=($i == $dataSet)? " selected": "";
					echo "<option value=\"{$i}\"{$ya}>{$dataSets[$i]}</option>";
				}
			?>	
            </select>
        </td>-->
      </tr>
      
      <tr class="data-for">
        <td></td>
      </tr>
      <tr class="data-for">
        <td></td>
      </tr>
      <tr class="data-for">
        <td></td>
      </tr>
      <tr>
        <td height="5"></td>
        <td></td>
        <td></td>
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
		
      	<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
      	
	  <input type="submit" name="reload" value="Reload" class="button_other">
	  <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistmanualinputsa.php'" class="button_delete">
	  <span style="color:#F00000;font-weight:bold">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  <br /><br />
	  &nbsp;&nbsp;&nbsp;
      * = Required</span>
	  </td>
	</tr>
	<tr>
	  <td height="5"></td>
	</tr>
  </table>
  </div>
  
  <div id="list-multiple"></div>
</div>
<script>
	var dataFor=$("select[name='data-for']").val();	
	var dataSet=$("select[name='data-set']").val();	
	
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
		
		
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
		var rtgl= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var rtime= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		
		var dataFor=$("select[name='data-for']").val();	
		var dataSet=$("select[name='data-set']").val();	
		var msg="";
		var err=0;
		
		if(dataSet == 0){
			var id=$("#empid").val().replace(" ","");
			if(id == "") msg+="  - Employee Id empty.\n";
		}
		
		if(dataFor == 0){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		} else if(dataFor == 1){
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		}  else if(dataFor == 2){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="Time out not valid.\n";
			}
			
			if(msg != ""){				
				alert('Error:\n' + msg);	
				err=1;
			}
		}
		
		if(err == 1) return false;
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

	buttonClicked=false;
	function myOpenWindow() {
		myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbamanualinputmuchtsa.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
	}

	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("time").value;
		var hour2= document.getElementById("time2").value;
		
		HH1=""; MM1=""; HH2=""; MM2="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		if(hour2.replace(" ","") == "") hour2="00:00";
		
		var search1=hour1.search(":");
		var search2=hour2.search(":");
		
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
		
		if(search2 != -1){
			var times2=hour2.split(":");
			HH2=times2[0];
			MM2=times2[1];
			
			if(HH2.length==0) HH2="00";
			if(HH2.length==1) HH2="0"+HH2;
			if(MM2.length==0) MM2="00";
			if(MM2.length==1) MM2="0"+MM2;
			
			if(parseInt(HH2) > 23) HH2="23";
			//if(parseInt(HH2) < 1) HH2="00";		
			if(parseInt(MM2) > 59) MM2="59";
			if(parseInt(MM2) < 1) MM2="00";
		}else{
			HH2="00";
			if(parseFloat(hour2) > 59){MM2="59";}
			else if(parseFloat(hour2) < 1) {MM2="00";}
			else{MM2=parseFloat(hour2);}
			
			var minute2=parseFloat(MM2) + '';
			if(minute2.length == 1) MM2="0" + parseInt(MM2);
		}
		
		document.getElementById("time").value=HH1+":"+MM1;
		document.getElementById("time2").value=HH2+":"+MM2;
	}
	
	function changeView(){
		var dataFor=$("select[name='data-for']").val();	
		
		var datet='<?php echo $datet; ?>';	
		// alert(datet);
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		// alert(time);
		var data={"dataFor" : dataFor, "set" : 2, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#tblContainer tr.data-for").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
			}
		});
	
		createCookie("dataFor", dataFor);
		createCookie("dataSet", dataSet);
	}
	
	function changeData(){
		var dataSet=$("select[name='data-set']").val();	
		
		var datet='<?php echo $datet; ?>';	
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		
		var data={"dataSet" : dataSet, "set" : 1, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#list-multiple").html("");
		$("#tblContainer tr.data-set").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
				changeView();
			}
		});
		
		if(dataSet == 1){		
			var data={"dataSet" : dataSet, "set" : 3};
			
			$.ajax({
				url: "app/attendance/template-form-manual.php",
				data: data,
				type: "POST",
				success: function(data){
					$("#list-multiple").html(data);
				}
			});
		}
	
		createCookie("dataFor", dataFor);
		createCookie("dataSet", dataSet);
	}
	
	function createCookie(name, value) {
		var expires;
		var date = new Date();
		date.setTime(date.getTime() + (1 * 24 * 60 * 60 * 1000));
		expires = "; expires=" + date.toGMTString();
		document.cookie = encodeURIComponent(name) + "=" + encodeURIComponent(value) + expires + "; path=/";
	}
	
	changeData();
</script>
<?php printListEmp("frmTAS");?>
</form>
</body>
</html>
