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
	
	$valuemenu="tbalistaddovepermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Leave Permit";
	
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
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
		
	}elseif($_POST["save"]){
		// if($_POST['precutoff']<>"" && $_POST['cutoff']<>""){
			$empid=$_POST['empid'];
			$from_month=$_POST['from_month'];
			$from_years=$_POST['from_years'];
			$precutoff = $_POST['precutoff'];
			list($predatefr,$predatetl)=explode("^_^",$precutoff);
			$cutoff = $_POST['cutoff'];
			list($datefr,$datetl)=explode("^_^",$cutoff);
			$ot	= $_POST['ot'];
			$meal=$_POST['meal'];
			$transport=$_POST['transport'];
			$descr=$_POST['descr'];
			$id_update=$_POST['id_update'];
			
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{			
				save();
			}
		// }else{
			// echo "<script>alert('Choose Cut Off');</script>";
		// }
	}else{
		// echo "masuk "."<br/>";
		$noletter=$_GET['id'];
		$query="SELECT * FROM `tbaaddovertimea` WHERE `id`='$noletter'";
		// echo $query;
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$empid=$r['empid'];
			$ot=$r['ot'];
			$meal=$r['meal'];
			$transport=$r['transport'];
			$descr=$r['descr'];
			$precutoff=date('d-M-Y',strtotime($r['predatefr']))." to ".date('d-M-Y',strtotime($r['predatetl']));
			$cutoff=date('d-M-Y',strtotime($r['datefr']))." to ".date('d-M-Y',strtotime($r['datetl']));
			$id_update=$_GET['id'];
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
	
	$leavecredit=0;
	$strsql="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Rquery=sql_query($strsql);	
	while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
		$leavecredit=$data['leavecredits'];
		$workingarea=$data['placeofjob'];
	}

	if($_GET['action']=="change"){
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		
		
		$ot=$_POST['ot'];
		$meal=$_POST['meal'];
		$transport=$_POST['transport'];
		$descr=$_POST['descr'];
		$cutoff = $_POST['cutoff'];
		list($datefr,$datetl)=explode("^_^",$cutoff);
		$cutoff=date('d-M-Y',strtotime($datefr))." to ".date('d-M-Y',strtotime($datetl));
		$id_update=$_POST['id_update'];
	}
	

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $from_month; global $from_years;
		global $precutoff; global $cutoff; global $ot; global $meal; global $transport; global $predatefr; global $predatetl;
		global $datefr; global $datetl; global $id_update;
		
		$predatefr="";
		$predatetl="";
		
		if($id_update != ""){ 
			$sqlquery="UPDATE `tbaaddovertimea` SET `predatefr`='$predatefr', `predatetl`='$predatetl', `datefr`='$datefr', 
					  `datetl`='$datetl', `ot`='$ot', `meal`='$meal', `transport`='$transport', `descr`='$descr'"; 	
			
			$sqlquery.="WHERE `id` ='$id_update'"; 
			
			$aktif=1;
			
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbaaddovertimea`(`empid`, `predatefr`, `predatetl`, `datefr`, `datetl`, `ot`, 
							  `meal`, `transport`, `descr`) VALUES ('$empid', '$predatefr', 
							  '$predatetl', '$datefr', '$datetl', '$ot', '$meal', '$transport', '$descr')";
				
				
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
					
					$cek=send_request_approval("leave",$empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistaddovepermita.php';</script>";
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
			// $('#during').timepicker(); 
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
        });
		
		function cek_jabodetabek(){			
			if(document.getElementById('groupleave').value=="izin_khusus" && document.getElementById('place').value=="2"){
				document.getElementById('maxleave').value=parseInt(document.getElementById('maxleave').value) + 2;
				$(".vmaxleave").html(document.getElementById('maxleave').value);
			}else{				
				getMaxLeave();
			}
		}
        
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

		//            tabel lookup employee
		$(function () {			
			$('#lookup').DataTable({
				"order": [[ 1, "asc" ]]
				}
			);
		});

		//lookup
		$(document).on('click', '.pilih', function (e) {
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');			
			$('#myModal').modal('hide');
		});

    </script>
</head>
<body <?php echo $load;?>>
<p class="title_top_content">Re Calculate Overtime</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaaddovepermita.php&action=change" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Re Calculate Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><span style="color:#F00000">
    <?php
    	if($BROWS == 1){
    ?>
    	<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">-->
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
		<select class="textbox" name="from_month" onChange="frmTAS.submit();">
			<!--<option value=""></option>-->
			<?php
				for($i=1;$i<=12;$i++){
					if($i==$from_month) $ya="selected"; else $ya="";
					echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
				}
			?>
        </select>
		<strong>
			Year
		</strong>
		<select class="textbox" name="from_years" onChange="frmTAS.submit();">
			
            <?php
				for($i=1995;$i<=date("Y") + 1;$i++){
					if($i==$from_years) $ya="selected"; else $ya="";
					echo "<option value=\"$i\" $ya> $i</option>";			
				}
			?>
        </select >
    </td>
  </tr>
  
 <!-- <tr>
    <td width="136" height="25"><strong>Pre Cut Off</strong></td>
    <td>
		<?php
		// $S="SELECT * FROM `tbpaylockprocessa` WHERE `process`='4' AND `month_periode`='$from_month' AND `year_periode`='$from_years'";
		// echo "441 =>".$S."<br/>";
		$from_month=ceil($from_month);
		?>
		<select name="precutoff" id="precutoff">
			<option></option>
			<?php
				$S="SELECT * FROM `tbpaylockprocessa` WHERE `process`='4' AND `month_periode`='$from_month' AND `year_periode`='$from_years'";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q,1)){
					$cc=date('d-M-Y',strtotime($D['datefr']))." to ".date('d-M-Y',strtotime($D['datetl']));
					if($cc==$precutoff){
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
		<span style="color:red;">
			*Cut off overtime yang sudah dilock
		</span>
	</td>
  </tr>-->
  
  <tr>
    <td width="136" height="25"><strong>Payment Cut Off</strong></td>
    <td>
		<select name="cutoff" id="cutoff">
			<option></option>
			<?php
				$S="SELECT * FROM `tbpayprocessaperiode` WHERE `process`='4'";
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
		<span style="color:red;">
			*Overtime akan dibayarkan pada cut off yang dipilih
		</span>
	</td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>OT</strong></td>
    <td>
		<input type="text" name="ot" value="<?php echo $ot;?>"/>
		<span style="color:red;">
			*Input manual nilai ot
		</span>
	</td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>Meal</strong></td>
    <td>
		<input type="text" name="meal" value="<?php echo $meal;?>"/>
		<span style="color:red;">
			*Input manual nilai meal
		</span>
	</td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>Transport</strong></td>
    <td>
		<input type="text" name="transport" value="<?php echo $transport;?>"/>
		<span style="color:red;">
			*Input manual nilai transport
		</span>
	</td>
  </tr>
 
   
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

<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistaddovepermita.php'" class="button_delete">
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

<?php printListEmp("frmTAS");?>
</form>
<script>
	$(document).ready(function(e) {
        $("select[name='select']").change(function(){
			getReduceLeave();
			getMaxLeave();
		});
		
		getReduceLeave();
		getMaxLeave();
    });
	
	function getReduceLeave(){
		$.ajax({
			url: 'ajax.php?menu=leavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$("input[name='reduceleave']").val(data);
			}
		});
	}
	
	function getMaxLeave(){
		$.ajax({
			url: 'ajax.php?menu=maxleavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$(".vmaxleave").html(data);
				$("#maxleave").val(parseInt(data));//
			}
		});
	}
</script>
</body>
</html>
