<?php
	
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
  	include "function_file/function_crypt.php";	
	// require_once "Mail.php";
	
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	// require_once("vendor/autoload.php"); 
	getSystem();
	
	$valuemenu="tbalistloandaypermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Hutang Hari";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$username=$keico_username;	
			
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
	 
	$BROWS=1;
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
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		if ($_SESSION['token']!=$_POST['token_form']){
			unset($_SESSION['token']);
		}else{			
			save();
		}
	}else{
		// echo "masuk "."<br/>";
		$noletter=$_GET['id'];
		$query="SELECT * FROM `tbaloandaypermita` WHERE `id`='$noletter'";
		// echo $query;
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$empid=$r['empid'];
			$datepicker=$r['datet'];
			$during=$r['count'];
			$workday=$r['workday'];
			$leaveid=$r['leaveid'];
			$letter=$r['letter'];
			$descr=$r['descr'];
			$app1=$r['approved'];
			$app2=$r['approved2'];
			// $count=$r['count'];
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

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $uri; global $username; global $companyid;
		
		
		$S="select * from `tbaloandaypermita` WHERE `empid`='$empid' AND `date`='$datepicker'";
		//echo $S."<br/>";// exit;
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		
		if($D){
			if ($fndmenu > 0){
				if($arrmenuupd[$fndmenu] == "c"){			
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized == 1){	
				$sqlquery="UPDATE `tbaloandaypermita` SET `count`='$during', `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username'"; 	
				
				$sqlquery.="WHERE `empid` ='$empid' AND `date`='$datepicker'"; 
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
					
					$sqlquery="INSERT INTO `tbaloandaypermita`(`empid`, `date`, `count`, `descr`, `updateid`, `username`) VALUES ('$empid', '$datepicker', 
							  '$during', '$descr', '$now', '$keico_username')";
							  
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
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'Hutang Hari',0,0,$now,$keico_username,"Add Success",$noletter);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistloandaypermita.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
		
		
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	
?>	

<html>
<head>
    <title>Attendance -> Hutang Hari</title>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
	<script type="text/javascript" src="js/jquery351.min.js"></script>
	<script type="text/javascript" src="js/bootstrap341.min.js"></script>
	<?php 
	$grabber= setScriptPayroll();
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
		
        function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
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
		
		$(function () {			
			$('#lookup').DataTable({
				
				}
			);
		});
function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}

function checkAll(varObj, varCount) {
	// alert(varObj + "ssss" + varCount);
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		for (i = 1; i <= varCount; i++) {

			var box = document.getElementById(varObj + "(" + i + ")").checked;
			// alert(box);
			if (box == true) {
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}

	$(document).on('click', '.pilih', function (e) {
			document.getElementById("empid").value = $(this).attr('data-empid');	
			document.getElementById("name").value=$(this).attr('nama');
			$('#myModal').modal('hide');
		});
        
     </script>
</head>
<body <?php echo $load;?>>
<p class="title_top_content">Hutang Hari</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaloandaypermita.php&action=change" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Hutang Hari</td>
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
    	<input id="empid" name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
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
    	<input id="name" name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
		<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
	</td>
  </tr>
<tr>
  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
  <td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr, 30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
	<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistloandaypermita.php'" class="button_delete">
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

</div>
</div>
<?php printListEmp("frmTAS");?>
</form>

</body>
</html>
