<?php
	error_reporting(0);
	set_time_limit(0);
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	getSystem();
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}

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
	
	$datepicker = @$_GET['tgl'];
	$empid=$_GET['id'];
	//echo "43 ".$_GET['action']." - ".$_POST["save"]."<br/>";
		
	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
		// $noletter=$_GET['id'];
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15).$empid;
		
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$during=($_POST['during']);
		$hour_out=$_POST['hour_out'];
		$descr=$_POST['descr'];
		$passaway=($_POST['passaway']=="on")?"c":"u";
		$display=$_POST['display'];
		$flagremoved=($_POST['flagremoved']=="on")?"1":"0";
		
	}else{
		//$noletter=$_GET['id'];
		$query="select * from `tbalatepermita` WHERE `empid`='$empid' AND `datet`='$datepicker'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$empid=$r['empid'];	
			$datepicker=$r['datet'];
			$during=($r['during']);
			$descr=$r['descr'];
			$passaway=$r['passaway'];
			$display=$r['display'];
			$flagremoved=$r['revisi'];
		}
	}
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$descr=$_POST['descr'];
		save();
	}
	
	if($_POST["delete"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$descr=$_POST['descr'];
		delete();
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $now;global $keico_username; global $approved; global $uri; global $BROWS; global $username; global $APPROVED;
		global $fromhost; global $subject; global $messages; global $to; global $companyid;
		global $emailfrom; global $password; global $host; global $port; global $display;global $flagremoved;
		
		$query = "SELECT * FROM `tbalatepermita` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					

		if(empty($num)){
			if($APPROVED == 1){
				$INS1=", `approved`, `acc`, `date_acc`";	
				$INS2=", '', '', ''";	
			}
			
			$query="INSERT INTO `tbalatepermita` (`noletter`, `empid`, `datet`, `during`, `descr`,`revisi`, `passaway`, `updated`, `username`, 
					`tgl_input`{$INS1}, `fproc`) VALUES ('$noletter', '$empid', '$datepicker', '$during', '$descr', '$flagremoved', 'c', 
					'$now', '$keico_username', '$now'{$INS2},'1')";
		} else {

			$query="UPDATE `tbalatepermita` SET `empid`='$empid', `datet`='$datepicker', `during`='$during', 
					`descr`='$descr', `revisi`='$flagremoved',`passaway`='c'{$UPD}, `fproc`='1' WHERE `noletter`='$noletter'";
		}
		
		$dta=$datepicker;
		//echo "128 ".$query."<br/>";//exit;
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			include "proses_daily_att.php";
			$datepicker=$dta;
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);					
				}else{
					Log_User("Update", $hal, $empid);
				}				
					save_inbox($empid,$datepicker,"-",$now,$keico_username,'late permit',0,0,$now,$keico_username,"waiting to approve",$noletter);	
				 echo "<script language='javascript'>alert('Save process success..');</script>";
				 echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
				echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}
	}

	function delete() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $now;global $keico_username; global $approved; global $uri; global $BROWS; global $username; global $APPROVED;
		global $fromhost; global $subject; global $messages; global $to; global $companyid;
		global $emailfrom; global $password; global $host; global $port; global $display;global $flagremoved;
		
		$query = "SELECT * FROM `tbalatepermita` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					

		if(empty($num)){
		} else {
			$query="DELETE FROM `tbalatepermita` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		}
		//echo "164 ".$query."<br/>";//exit;
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			//histori smentara masukin ke tbahistoryleavea
			$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$datepicker')";	
			//echo "175 ".$query."<br/>";exit;
			sql_query($query);			
			include "proses_daily_att.php";
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);					
				}else{
					Log_User("Update", $hal, $empid);
				}				
					save_inbox($empid,$datepicker,"-",$now,$keico_username,'delete late permit',0,0,$now,$keico_username,"Delete",$noletter);	
				 echo "<script language='javascript'>alert('Delete process success..');</script>";
				 echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{
			if(empty($msg)){
				$msg="Delete process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
				echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}
	}
		
	if(empty($passaway)) $passaway="c";
	if(empty($during)) $during="00:00";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
	<head>
		<title>Attendance -> Late Permit</title>
		<?php echo $grabber; ?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<script language="javascript" type="text/javascript">
			$(function() {
				$('#during').timepicker(); 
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
				var id=document.getElementById("empid").value.replace(" ","");
				var during = document.getElementById("during").value.replace(" ","");
				
				if(id!="" && during !=""){
					
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}
				}else{
					
					if(id==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(during==""){
						document.getElementById("during").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("during").setAttribute("style","1px solid #CCC");
					}
					alert('Require is empty..');	
					return false;
				}
			}
			
			function showDefault(){
				document.getElementById("container").style.visibility="visible";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.visibility="hidden";	
				// document.getElementById("srcEMP").style.visibility="visible";
				document.getElementById("srcEMP").setAttribute("style","display:block");
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
				
			function cekValue(){
				var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
				var hour1=document.getElementById("during").value;
				HH1="";MM1="";
				
				if(hour1.replace(" ","") == "") hour1="00:00";
				
				var search1=hour1.search(":");
				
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
				
				document.getElementById("during").value=HH1+":"+MM1;
			}
			
			
		</script>
	</head>
	
	<!--FORM===============================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Late Permit</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=att_late.php" name="frmTAS">
			<div id="container">				
				<div style="border:1px solid #CCC; width:700px; overflow:auto; margin-top:20px;">
					<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
					<table width="700" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Late Information</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>						
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="200" >
							<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
  							</td>
							<td height="25"><strong>Full Name</strong></td>
							<td>
								<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Date</strong></td>
							<td>
								<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							</td>
						</tr>
						<tr>
							<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
							<td><textarea name="descr" style="width: 250px; height: 80px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
						</tr>
						<tr>
							<td height="5"></td>
							<td></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:700px; overflow:hidden;">
					<table width="700" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php
                                    $query="SELECT `approved`, `approved2` FROM `tbalatepermita` WHERE `noletter`='$noletter'";
                                    $mysql=sql_query($query);
                                    $r=sql_fetch_array($mysql, MYSQLI_ASSOC);
                                    if($r["approved"] == "c"){
                                    } else {
                                ?>
								<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php
									}
								?>
								<input type="submit" name="delete" value="Delete" class="button_delete">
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
	<!--END FORM===============================================================================================================-->
</html>
