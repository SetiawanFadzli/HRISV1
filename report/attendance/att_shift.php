<?php
	error_reporting(0);
	set_time_limit(0);

	include "function_file/function_getsys.php";
  	getSystem();
	
	$hal="Attendance Shift Change";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	setMyCookies("token_sesi_ovt", "true");
	
	$datepicker = @$_GET['tgl'];
	$empid=$_GET['id'];
	//echo "18 ".$datepicker." - ".$empid."<br/>";
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis").$empid;		    
	
	
	if($_POST["save"] ){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$newshift=$_POST['newes'];
		$descr=$_POST['descr'];
		$currholiday=$_POST['curr_holiday'];
		$normalday=$_POST['normalday'];
		
		save();
		
	}
		
	if($_POST["delete"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$newshift=$_POST['newes'];
		$descr=$_POST['descr'];
		$currholiday=$_POST['curr_holiday'];
		$normalday=$_POST['normalday'];
		delete();
	}

	//$noletter = $_GET['id'];
	$sqlquery="SELECT * FROM `tbashfchga` WHERE `empid`='$empid' AND `datet`='$datepicker'";	
	//echo "47 ".$sqlquery."<br/>";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	if($data){
		$empid=$data['empid'];
		$datepicker=$data['datet'];		
		$oldshift=$data['oldshift'];
		$newshift=$data['newshift'];
		$descr=$data['descr'];
		$updateid=$data['updateid'];
		$days=$data['days'];
		$normalday=$data['normal'];
	}

	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$groupid=$r['shiftid'];				
	
	function save() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;global $uri; global $currholiday; global $txtedit;
		global $normalday;
		
		if(strtolower($currholiday)=="on"){
			$currholiday="1";
		}else{
			$currholiday="0";
		}
		if(strtolower($normalday)=="on"){
			$normalday="1";
		}else{
			$normalday="0";
		}
		$aktif=0;
		$query = "SELECT * FROM `tbashfchga` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					

		if(empty($num)){
			$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
			$sqlquery.="`descr`, `updated`, `username`, `days`, `normal`,`fproc`) VALUES ('$noletter', '$empid', '$datepicker', '$oldshift', ";
			$sqlquery.="'$newshift','$descr','$now','$keico_username', '$currholiday', '$normalday','1')";
		}else{
			// echo "154 ".$newshift."<br>";exit;
			$sqlquery="UPDATE `tbashfchga` SET `newshift`='$newshift', `descr`='$descr', `updated`='$now', ";
			$sqlquery.="`username`='$keico_username', `days`='$currholiday', `normal`='$normalday', `fproc`='1' ";
			$sqlquery.=" WHERE `empid`='$empid' AND `datet`='$datepicker' ";
			$aktif=1;
		}
		
		$dta=$datepicker;
		//echo "97 ".$sqlquery."<br/>";//exit;
		$hasil=sql_query($sqlquery);
		
		if ($hasil){
			include "proses_daily_att.php";
			$datepicker=$dta;
			if(empty($msg)){
				if($aktif==0){
					$hal="Insert Personal Shift Change";
					Log_User("Add", $hal, "No letter=>".$noletter);
				}else{
					$hal="Update Personal Shift Change";
					Log_User("Update", $hal, "No letter=>".$noletter);
				}
								
				 echo "<script language='javascript'>alert('Save process success..');</script>";
				 //echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
				//echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}//endif
	}//end function			

	function delete() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;global $uri; global $currholiday; global $txtedit;
		
		$query = "SELECT * FROM `tbashfchga` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
		$mysql = sql_query($query);
		$num=sql_num_rows($mysql);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);					

		if(empty($num)){
		} else {
			$query="DELETE FROM `tbashfchga` WHERE `empid`='$empid' AND `datet`='$datepicker' ";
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
				 //echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}else{
			if(empty($msg)){
				$msg="Delete process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
				//echo "<script>parent.frames.document.getElementById('cboxClose').click();</script>";
			}
		}
	}
	
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
?>
<html>
<head>
<title>Attendance -> Shift Change</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/select2.full.min.js"></script>

<script language="javascript">

	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
		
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
	
	function tanyaSave(){
		var id=document.getElementById("empid").replace(" ", "");
		
		if (id!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker");
			}else{
				return false;
			}
		}else{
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
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	

</script>
</head>

<body id="content" <?php echo $load;?>>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">
		Personal Shift Change
	</div>
	<form method="POST" action="<?php echo $uri; ?>?menu=att_shift.php" name="frmTAS">
		<div id="container" style="float:left;">
				
			<div style="border:1px solid #CCC; width:700px; overflow:auto; margin-top:20px;">
				<table width="700" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
							<strong>Personal Shift Change Information</strong>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="136" height="25"><strong>Employee ID</strong></td>
						<td width="200" >
							<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="25" readonly/>
						</td>
						<td height="25"><strong>Full Name</strong></td>
						<td>
							<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
						</td>
					</tr>
					<tr>
						<td width="136" height="25">
							<strong>Date</strong>
						</td>
						<td>
							<input type="text"  name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						</td>
						<td height="25"><strong>New Shift</strong></td>
						<td>
							<select name="newes" id="new">
								<?php 
								$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
								//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
								$Rquery=sql_query($sqlquery);
								echo"<option value=''>Off</option>";
								while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 			
									$ya=(strtolower($newshift)==strtolower($data['shiftworkname']))?"selected":"";
									$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
									echo "<option value='".$data["shiftworkname"]."' $ya> $shift</option>";
								}//end while
					
								if($newshift=="NW"){
									$ya_nw="selected='selected'";
								}else{
									$ya_nw="";
								}
								?>
								<option value="NW" <?php echo $ya_nw;?>>NW</option>
							</select>
						</td>
					</tr>
					<tr style="display:none;">
						<td height="25"><strong>Old Shift</strong></td>
						<td>
							<select name="old" id="old">
								<?php 					
								$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
								$Rquery=sql_query($sqlquery);
								echo"<option value=''>Off</option>";
								
								while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
									$ya=(strtolower($oldshift)==strtolower($data['shiftworkname']))?"selected":"";
									$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
									echo "<option value'".$data["shiftworkname"]."' $ya> $shift</option>";
								}//end whi
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Current Holiday</strong></td>
						<td>
							<input type="checkbox" name="curr_holiday" <?php if($days=="1"){echo "checked='checked'";}?>/>
							<span style="color:red" >
								*Checklist present to NW
							</span>
						</td>
						<td height="25"><strong>Normal Day</strong></td>
						<td>
							<input type="checkbox" name="normalday" <?php if($normalday=="1"){echo "checked='checked'";}?>/>
							<span style="color:red" >
								*Checklist holiday to present
							</span>
						</td>
					</tr>
					<tr>
						<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						<td style="padding-top:5px;padding-bottom:5px;vertical-align:top">
							<textarea name="descr" style="width: 200px; height: 80px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
						<td ></td>
						<td></td>
					</tr>
					<tr>
						<td height="5"></td>
						<td></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:700px; ">
				<table width="700" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong></strong></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
							<input type="submit" name="delete" value="Delete" class="button_delete">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold">
							  &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					
				</table>
			</div>
		</div>

	</form>
</body>
</html>
