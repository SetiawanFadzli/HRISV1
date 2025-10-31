<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
  	include "function_file/function_crypt.php";	
	// require_once "Mail.php";
	
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	// require_once("vendor/autoload.php"); 
	// echo encrypt("Keico12345678");
	getSystem();
	
	$valuemenu="tbalistmanualhla.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Manual Input Hari/Waktu Payroll";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($_GET['action']=="change"){
		$groupleave=$_POST['groupleave'];
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];			
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
	 
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];			
		$page=1;
	}
	
	if(strtolower($_GET["action"])=="selected" ){		
		$datepicker=$_POST['datepicker'];		
		
	}elseif($_POST["save"]){		
		$empid=$_POST['empid'];
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$cutoff = $_POST['cutoff'];
		list($datefr,$datetl)=explode("^_^",$cutoff);

		$hari=$_POST['hari'];
		$waktu=$_POST['waktu'];
		$shift2=$_POST['shift2'];
		$shift3=$_POST['shift3'];
		$descr=$_POST['descr'];
		$id_update=$_POST['id_update'];
		$process=$_POST['process'];
		$jht=$_POST['jht'];
		$jhm=$_POST['jhm'];
		$addmoney=$_POST['addmoney'];
		
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{			
			save();
		}
	
	}else{
		// echo "masuk "."<br/>";
		$noletter=$_GET['id'];
		$query="SELECT * FROM `tbamanualhla` WHERE `id`='$noletter'";
		// echo $query;
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$empid=$r['empid'];
			$hari=$r['hari'];
			$waktu=$r['waktu'];
			$shift2=$r['shift2'];
			$shift3=$r['shift3'];
			$descr=$r['descr'];			
			$cutoff=date('d-M-Y',strtotime($r['datefr']))." to ".date('d-M-Y',strtotime($r['datetl']));
			$process=$r['processid'];
			$id_update=$_GET['id'];
			$jht=$r['jml_hari_transport'];
			$jhm=$r['jml_hari_meal'];
			$addmoney=$r['addmoney'];
			$_POST['process']=$process;
		}

		$leaveidxa=explode(",",$leaveid);
		$leaveidx=$leaveidxa[0];
		$leaveidx2=$leaveidxa[1];
		$query="SELECT * FROM `tbtleavea` WHERE `leaveid`='$leaveidx'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$groupleave=$r['grouped'];
			//echo "masuka ".$query." ".$groupleave."<br/>";
		}
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$empcatid=$r['empcatid'];
	
	

	if($_GET['action']=="change"){
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$process=$_POST['process'];
		$cutoff=$_POST['cutoff'];
		
		
		$hari=$_POST['hari'];
		$waktu=$_POST['waktu'];
		$shift2=$_POST['shift2'];
		$shift3=$_POST['shift3'];
		$descr=$_POST['descr'];
		
		list($datefr,$datetl)=explode("^_^",$cutoff);
		$cutoff=date('d-M-Y',strtotime($datefr))." to ".date('d-M-Y',strtotime($datetl));
		$id_update=$_POST['id_update'];
	}
	

	function save() {
		global $msg;global $empid;global $datepicker;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $empid; global $password; global $host; global $port; global $from_month; global $from_years;
		global $cutoff; global $hari; global $waktu; global $shift2; global $shift3; global $descr;
		global $datefr; global $datetl; global $id_update; global $process; global $jht; global $jhm; global $addmoney;
		
		
		
		if($id_update != ""){ 
			$sqlquery="UPDATE `tbamanualhla` SET `hari`='$hari', `waktu`='$waktu', `shift2`='$shift2',`shift3`='$shift3', `descr`='$descr', `jml_hari_transport`='$jht', `jml_hari_meal`='$jhm',`addmoney`='$addmoney'"; 	
			
			$sqlquery.=" WHERE `id` ='$id_update'"; 
			
			$aktif=1;
			
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbamanualhla`(`empid`, `month_process`, `year_process`, `datefr`, `datetl`, `hari`, 
							  `waktu`, `shift2`,`shift3`, `descr`,`create_by`,`create_date`, `processid`, `jml_hari_transport`, `jml_hari_meal`,`addmoney`) VALUES ('$empid', '$from_month', 
							  '$from_years', '$datefr', '$datetl', '$hari', '$waktu', '$shift2','$shift3', '$descr','".getMyCookies('keico_username')."','".date('Y-m-d H:i:s')."', '$process', '$jht', '$jhm','$addmoney')";
				
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);   		
		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
					//$cek=send_request_approval("leave",$empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				//save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistmanualhla.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
		
		
	}
	
	
	
	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
?>	
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">	  	
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
	<script type="text/javascript" src="js/jquery351.min.js"></script>
	<script type="text/javascript" src="js/bootstrap341.min.js"></script>

    <title>Attendance -> Leave Permit</title>
    <?php $grabber= setScriptPayroll();
	echo $grabber;
	?>
	
    <script language="javascript">
        $(function() {
			
			$('#lookup').DataTable({
				"order": [[ 1, "asc" ]]
				}
			);
			// $('#during').timepicker(); 
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
        });
		
		//lookup
		$(document).on('click', '.pilih', function (e) {
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');			
			$('#myModal').modal('hide');
		});
		
        function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
        }
		
		function cekLeave(){
			var leave=$("input[name='reduceleave']").val();
			
			if(leave == 1){
				available=parseInt($("input[name='leavecredit']").val());
				getleave=parseInt($("input[name='during']").val());
				
				if(isNaN(available)) available=0;
				if(isNaN(getleave)) getleave=0;
				
				if(available - getleave < 0){
					alert('Not enough leave credits.');
					
					return false;	
				}
			}
		}
			
		function cekMaxLeave(){
			var max=parseInt($("#maxleave").val());
			var during=parseInt($("#during").val());
				
			if(isNaN(during)) during=0;
			if(isNaN(max)) max=0;
			
			if(during > max){
				alert("Length days is greater than max days!");
				
				return false;
			}
			
			return cekLeave();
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
            var id=document.getElementById("empid").value.replace(" ", "");
            
            if (id!=""){
                if(confirm("are you sure want save this data ?!")){
                    return cekDate("datepicker");
                }else{
                    alert('Required is empty..');
                    return false;
                }
            }else{
                alert('Required is empty..');
                return false;
            }
        }
        
        function showDefault(){//
            document.getElementById("container").style.visibility="visible";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
        }
        
        function showFind(){//
            document.getElementById("container").style.visibility="hidden";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
        }
        
        function myOpenWindow() {
            myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
        }
		
		function viewList2(){
			document.getElementById("controlFrm2").style.visibility="visible";
			$("#controlFrm2").show("slow");	
			document.getElementById("trecord").value="1";
		}

		function hideList2(){
			$("#controlFrm2").hide("slow");	
		}

		function tes2(A){
			var count = document.getElementById('count').value;
			var superemp= document.getElementById('superemp'+A).value;
			var superemail= document.getElementById('superemail'+A).value;
			// var superdept= document.getElementById('superdept'+A).value;
			
			document.getElementById('empid').value=superemp;
			document.getElementById('name').value=superemail;
			// document.getElementById('deptid').value=superdept;
			
			hideList2();
		}
    </script>
</head>
<body <?php echo $load;?>>
<p class="title_top_content">Input Manual Hari/Waktu</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbamanualhla.php&action=change" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Manual Hari/Waktu</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><span style="color:#F00000">
    <?php
    	if($_GET['action'] <> "edit"){
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">-->
		<!--<input type="button"  value="Search" name="btn_add" onClick="viewList2();"  />-->
		<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
    <?php
        }else{
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
    <?php
        }
    ?>
    <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>Full Name</strong></td>
    <td>
    	<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>
  
  
  <tr>
    <td height="25"><strong>Month</strong></td>
    <td>
		<?php
		if($_GET['action'] <> "edit"){
		?>
			<select class="textbox" name="from_month" onChange="frmTAS.submit();">
				<!--<option value=""></option>-->
				<?php
					for($i=1;$i<=12;$i++){
						if($i==$from_month) $ya="selected"; else $ya="";
						echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
					}
				?>
			</select>
		<?php
		}else{
		?>
			<input type="text" name="from_month_dis" readonly="readonly" value="<?php echo date('F', mktime(0,0,0,$from_month,1));?>" size="10px"/>
			<input type="text" name="from_month" readonly="readonly" value="<?php echo $from_month;?>" style="display:none"/>
		<?php
		}
		?>
		<strong>
			Year
		</strong>
		<?php
		if($_GET['action'] <> "edit"){
		?>
		<select class="textbox" name="from_years" onChange="frmTAS.submit();">
			
            <?php
				for($i=1995;$i<=date("Y") + 1;$i++){
					if($i==$from_years) $ya="selected"; else $ya="";
					echo "<option value=\"$i\" $ya> $i</option>";			
				}
			?>
        </select >
		<?php
		}else{
		?>
			<input type="text" name="from_years_dis" readonly="readonly" value="<?php echo $from_years;?>" size="10px"/>
			<input type="text" name="from_years" readonly="readonly" value="<?php echo $from_years;?>" style="display:none"/>
		<?php
		}
		?>
    </td>
  </tr>
  
  <tr>
        <td height="27" scope="row"><strong>Process</strong></td>
        <td>
			<?php
			if($_GET['action'] <> "edit"){
			?>
			<select class="textbox" name="process" onChange="frmTAS.submit();">
          <?php
		  	echo "<option>*</option>";
			$processes=array(1 => "Salary Slip","","","Overtime");
			for ($i=1;$i<=4;$i++){
				if ($i==1 || $i==4){
					$ya=($process==$i)?"selected":"";
					echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
				}
			}
		  ?>
        </select class="textbox">
		<?php
			}else{
				$Arr_process_dis=array(1=>"Salary Slip","","","Overtime");
		?>
				<input type="text" name="process_dis" readonly="readonly" value="<?php echo $Arr_process_dis[$process];?>"/>
				<input type="text" name="process" readonly="readonly" value="<?php echo $process;?>" size="10px" style="display:none"/>
		<?php
			}
		?>
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <!--<input name="allowupdate" type="checkbox" checked>
          &nbsp;&nbsp;&nbsp;Allow Update Record &nbsp; &nbsp; &nbsp;
          <input name="rollback" type="checkbox" value="1" <?php if ($rollback == 1 || $_POST["rollback"] == "on") echo "checked"; ?>>
          &nbsp;&nbsp;&nbsp;Rollback Process Absence </td>-->
      </tr>
  
  <tr>
    <td width="136" height="25"><strong>Payment Cut Off</strong></td>
    <td>
		<?php
		if($_GET['action'] <> "edit"){
		?>
		<select name="cutoff" id="cutoff" onChange="frmTAS.submit();">
			<option></option>
			<?php
				$S="SELECT * FROM `tbpayprocessaperiode` WHERE `process`='".$process."' and category='".$empcatid."' and periode='".$from_month."' and year_periode='".$from_years."'";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q,1)){
					$cc=date('d-M-Y',strtotime($D['datefr']))." to ".date('d-M-Y',strtotime($D['datetl']));
					if($cc==$cutoff){
						$selected="selected='selected'";
					}else{
						$selected="";
					}
			?>
					<option <?php echo $selected;?> value="<?php echo $D['datefr']."^_^".$D['datetl'];?>"><?php echo $cc;?></option>
			<?php
				}
			?>
		</select>
		<?php
		}else{
		?>
			<input type="text" name="cutoff" readonly="readonly" value="<?php echo $cutoff;?>" size="30px"/>
			<!--<input type="text" name="from_years" readonly="readonly" value="<?php echo $from_years;?>" style="display:none"/>-->
		<?php
		}
		?>
	</td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Waktu</strong></td>
    <td>
		<input type="text" name="waktu" value="<?php echo $waktu;?>"/>
		<span style="color:red;">
			*Input manual Jumlah WAKTU ( jika pengurang pakai -)
		</span>
	</td>
  </tr>
  <?php
	if(strtolower($_POST['process'])=="1" || strtolower($_POST['process'])==""){
  ?>
		<tr>
			<td width="136" height="25"><strong>Hari </strong></td>
				<td>
					<input type="text" name="hari" value="<?php echo $hari;?>"/>
					<span style="color:red;">
						*Input manual Jumlah HARI ( jika pengurang pakai -)
					</span>
				</td>
		</tr>
  
		<tr>
			<td width="136" height="25"><strong>Shift2</strong></td>
			<td>
				<input type="text" name="shift2" value="<?php echo $shift2;?>"/>
				<span style="color:red;">
				*Input manual Jumlah SHIFT2 ( jika pengurang pakai -)
				</span>
			</td>
		</tr>
		<tr>
			<td width="136" height="25"><strong>Shift3</strong></td>
			<td>
				<input type="text" name="shift3" value="<?php echo $shift3;?>"/>
				<span style="color:red;">
				*Input manual Jumlah SHIFT3 ( jika pengurang pakai -)
				</span>
			</td>
		</tr>

		<tr>
			<td width="136" height="25"><strong>Tambahan Uang</strong></td>
			<td>
				<input type="number" name="addmoney" value="<?php echo $addmoney;?>"/>
				<span style="color:red;">
				*Input manual Uang Tambahan
				</span>
			</td>
		</tr>

   <?php
	}elseif(strtolower($_POST['process'])=="4"){
   ?>
		<tr>
			<td width="136" height="25"><strong>Jumlah Hari Transport</strong></td>
			<td>
				<input type="text" name="jht" value="<?php echo $jht;?>"/>
				<span style="color:red;">
				*Input manual Jumlah Hari Transport ( jika pengurang pakai -)
				</span>
			</td>
		</tr>
		<tr>
			<td width="136" height="25"><strong>Jumlah Hari Meal</strong></td>
			<td>
				<input type="text" name="jhm" value="<?php echo $jhm;?>"/>
				<span style="color:red;">
				*Input manual Jumlah Hari Meal ( jika pengurang pakai -)
				</span>
			</td>
		</tr>
   <?php
	}
   ?>
<tr style="display:none">
  <td height="25"><strong>Letter</strong></td>
  <td>
	<input name="letter" type="checkbox" id="letter" <?php if(strtolower($letter) == "c") echo "checked";?>> 
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		
		<font size="+2"> <strong>Leave Credits : <?php echo $leavecredit;?></strong></font>
		<input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" />
		
	</td>
</tr>
<tr>
  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
  <td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr, 30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
</tr>
<input type="text" value="<?php echo $id_update;?>" name="id_update" style="display:none"/>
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
		$query="SELECT `approved`, `approved2` FROM `tbaleavea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){		
		} else {
	?>
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		}
	?>

<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistmanualhla.php'" class="button_delete">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
&nbsp;&nbsp;&nbsp;* = Required
</span>
</td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div>
</div>




		<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    		<div class="modal-dialog" style="width:800px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Look UP Employee</h4>
					</div>

					<div class="modal-body">
						<table id="lookup" class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>

										<td><?php 
											$post=explode(",",$key['positionid']);
											echo $post[1]; ?>
										</td>
										
										<td><?php 
											$empc=explode(",",$key['empcatid']);
											echo $empc[1]; ?>
										</td>			
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>  
					</div>


					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				  </div>
			</div>
		</div>
		<!--- end modal -->

<?php //printListEmpHL("frmTAS");?>
</form>

</body>
</html>
