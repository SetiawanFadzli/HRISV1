<?php
	error_reporting(0);
?>
<style>
#myTable {
  border-collapse: collapse; /* Collapse borders */
  width: 50%; /* Full-width */
  border: 1px solid #ddd; /* Add a grey border */
  font-size: 18px; /* Increase font-size */
}

#myTable th, #myTable td {
  text-align: left; /* Left-align text */
  padding: 12px; /* Add padding */
   border: 1px solid blue;
}

#myTable tr {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd;
}

#myTable tr.header, #myTable tr:hover {
  /* Add a grey background color to the table header and on hover */
  background-color: #f1f1f1;
}

#myTable1 {
  border-collapse: collapse; /* Collapse borders */
  width: 80%; /* Full-width */
  border: 1px solid #ddd; /* Add a grey border */
  font-size: 18px; /* Increase font-size */
}

#myTable1 th, #myTable td {
  text-align: left; /* Left-align text */
  padding: 12px; /* Add padding */
  border: 1px solid blue;
}

#myTable1 tr {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd;
}

#myTable1 tr.header, #myTable tr:hover {
  /* Add a grey background color to the table header and on hover */
  background-color: #f1f1f1;
}
</style>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	if(isset($_POST['empid'])){
		setMyCookies("empid",$_POST['empid']);
		if(!isset($_POST['companyid'])){
			$_POST['companyid']="";
		}
		if(!isset($_POST['divisionid'])){
			$_POST['divisionid']="";
		}
		if(!isset($_POST['deptid'])){
			$_POST['deptid']="";
		}
		if(!isset($_POST['titleid'])){
			$_POST['titleid']="";
		}
		if(!isset($_POST['positionid'])){
			$_POST['positionid']="";
		}
		setMyCookies("companyid",$_POST['companyid']);
		setMyCookies("divisionid",$_POST['divisionid']);
		setMyCookies("deptid",$_POST['deptid']);
		setMyCookies("titleid",$_POST['titleid']);
		setMyCookies("positionid",$_POST['positionid']);
	}else{
		setMyCookies("empid","");
		setMyCookies("companyid","");
		setMyCookies("divisionid","");
		setMyCookies("deptid","");
		setMyCookies("titleid","");
		setMyCookies("positionid","");
	}

	$valuemenu="tbemplistinsurance.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));

	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];

	$hal="Master Employee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbemplistinsurance.php");exit();}
		
	if(empty($id_emp))$id_emp=getMyCookies("empidcookies");
	$empid=$id_emp;
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if($_POST['add']){
			$monthyear=$_POST['valid_year']."-".sprintf("%02d",$_POST['valid_month'])."-01";
			$percent_jht=$_POST['percent_jht'];
			$mul_jht=$_POST['mul_jht'];
			$percent_jp=$_POST['percent_jp'];
			$mul_jp=$_POST['mul_jp'];
			$percent_kes=$_POST['percent_kes'];
			$mul_kes=$_POST['mul_kes'];
			$empid=$_POST['empid'];
			
			// if(($percent_jht<>"")&&($percent_jp<>"")&&($percent_kes<>"")&&($mul_jht<>"")&&($mul_jp<>"")&&($mul_kes<>"")  && ($_POST['valid_year']<>"") && ($_POST['valid_month']<>"")){
				$sss="INSERT INTO `tbempgradebpjs_detail` (`monthyear`, `empid`, `bpjstk_jht`, `mul_bpjstk_jht`, `bpjstk_jp`, `mul_bpjstk_jp`, `bpjs_kes`, `mul_bpjs_kes`) VALUES ('$monthyear', '$empid', '$percent_jht', '$mul_jht', '$percent_jp', '$mul_jp', '$percent_kes', '$mul_kes')";
				
				$S="DELETE FROM `tbempgradebpjs_detail` WHERE `empid`='$empid' AND `monthyear`='$monthyear'";
				
				sql_query("DELETE FROM `tbempgradebpjs_detail` WHERE `empid`='$empid' AND `monthyear`='$monthyear'");
				sql_query("INSERT INTO `tbempgradebpjs_detail` (`monthyear`, `empid`, `bpjstk_jht`, `mul_bpjstk_jht`, `bpjstk_jp`, `mul_bpjstk_jp`, `bpjs_kes`, `mul_bpjs_kes`) VALUES ('$monthyear', '$empid', '$percent_jht', '$mul_jht', '$percent_jp', '$mul_jp', '$percent_kes', '$mul_kes')");
				$percent_jht="";
				$mul_jht="";
				$percent_jp="";
				$mul_jp="";
				$percent_kes="";
				$mul_kes="";
			// }else{
				// echo "<script type='text/javascript'>alert('Require Data!');</script>";
			// }
	}
	
	if($_POST['Delete']){
		$num=$_POST['num_grade_bpjs'];
		for($i=1;$i<=$num;$i++){
			if($_POST['chk_det_'.$i]=="on"){
				sql_query("DELETE FROM `tbempgradebpjs_detail` WHERE `idx_data`='".$_POST['id_grade_bpjs'.$i]."'");
				
			}
		}
	}
	
	
	
	if($_POST['save']) {
		// echo "masuk1a "."<br/>";exit;
		$empid=$_POST['empid'];
		$jamsostek=$_POST['jamsostek'];
		$dtbpjstk=$_POST['dtbpjstk'];
		$bpjs=$_POST['bpjs'];
		$asuransi=$_POST['asuransi'];	
		$dtbpjsks=$_POST['dtbpjsks'];
		$jshk=$_POST['jshk']; 
		save();
		
	}else{
		//echo "masuk1b ".$empid."<br/>";//exit;

		$sqlquery="SELECT `empid`,`nik`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`,`jamsostek`,`bpjs`,`asuransi`,`jshk`,`registerdatejamsostek`,`registerdatebpjs` FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){//tbempgradebpjs_detail
			$name=$data['fullname'];
			$jamsostek=$data['jamsostek'];
			$dtbpjstk=$data['registerdatejamsostek'];
			$bpjs=$data['bpjs'];
			$dtbpjsks=$data['registerdatebpjs'];
			$asuransi=$data['asuransi'];
			$jshk=$data['jshk'];
			$nik=$data['nik'];
		}			 
	} 	
	
	if($_GET['action']=="update"){
			
			$S="SELECT * FROM `tbempgradebpjs_detail` WHERE `idx_data`='".$_GET['id']."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			$percent_jht=$D['bpjstk_jht'];
			$mul_jht=$D['mul_bpjstk_jht'];
			$percent_jp=$D['bpjstk_jp'];
			$mul_jp=$D['mul_bpjstk_jp'];
			$percent_kes=$D['bpjs_kes'];
			$mul_kes=$D['mul_bpjs_kes'];
			$valid_year=substr($D['monthyear'],0,4);
			$valid_month=ceil(substr($D['monthyear'],5,2));
			
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $name;global $jamsostek;global $bpjs;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $asuransi;global $jshk;
		global $query;global $keyname;global $num; global $uri;global $dtbpjstk;global $dtbpjsks;

		$query="select * from `tbempinfa` where `empid` = '$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);

		if($r){
			$query="update `tbempinfa` set `jamsostek` = '$jamsostek',`bpjs` = '$bpjs', ";
			$query.="`registerdatejamsostek` = '$dtbpjstk',`registerdatebpjs` = '$dtbpjsks',`asuransi` = '$asuransi',`jshk` = '$jshk' ";
			$query.="where `empid` = '$empid'";
		}
		
		// echo "202 =>".$query."<br/>";
		// exit;
		
	  	$hasil=sql_query($query);
	  	if(!isset($aktif)){
			$aktif="";
		}
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, getMyCookies("empid")." => ".$empid);				
			
				}
				// echo "84";
				// exit;
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbemplistinsurance.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
?> 
<html>
<head>
<title>Employee -> Insurance</title>
<?php echo $grabber; ?>
<script language="javascript">	
	$(function() {
		$( "#dtbpjstk" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#dtbpjstk" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#dtbpjsks" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#dtbpjsks" ).datepicker( "option", "showAnim", "slideDown" );
		
		$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
	});
	
	function cekDate(varID, varID2, varID3){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var el3= document.getElementById(varID3);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		var M3= el3.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		if(!M3){alert('Register date not valid..'); return false;}
	}

	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;	
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}		
	}
	
	
	
</script>
</head>

<body>
<p class="title_top_content">Employee Insurance</p>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbempinsurance.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Employee Insurance Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="326" height="27"><strong>UserID</strong></td>
        <td width="286">
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empid" id="empid" value="<?php echo $empid; ?>" size="10" readonly style="background:#FFF"/>
			NIK
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="nik" id="nik" value="<?php echo $nik; ?>" size="10" readonly style="background:#FFF"/>
		</td>
        <td  height="27"><strong>Employee Name</strong></td>
        <td><input name="name" id="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $name; ?>" size="40" readonly style="background:#FFF"/>
	  </tr>
      <tr>
        <td height="27"><strong>BPJS KETENAGAKERJAAN</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="jamsostek" id="jamsostek" value="<?php echo $jamsostek; ?>"/>
		</td>
        <td width="12%" style="padding-left:3px;" width="10px"><strong>Registered Date</strong></td>
		<td>
			<input type="text" name="dtbpjstk" id="dtbpjstk" value="<?php echo $dtbpjstk;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('dtbpjstk').focus();" align="top">
		</td>
	  </tr>
      <tr>
        <td height="27"><strong>BPJS KESEHATAN</strong></td>
        <td>
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="bpjs" id="bpjs" value="<?php echo $bpjs; ?>"/>
		</td>
         <td width="12%" style="padding-left:3px;" width="10px"><strong>Registered Date</strong></td>
		<td>
			<input type="text" name="dtbpjsks" id="dtbpjsks" value="<?php echo $dtbpjsks;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('dtbpjsks').focus();" align="top">
		</td>
     </tr>
      <tr>
        <td height="27"><strong>Insurance</strong></td>
		<td >
			<select name="asuransi" id="asuransi" class="select">
				<option value=""></option>
				<option value="yes" <?php if(strtolower($asuransi)=="yes"){echo "selected='selected'";}?>>Yes</option>
				<option value="no"  <?php if(strtolower($asuransi)=="no"){echo "selected='selected'";}?>>No</option>
			</select>
		</td>
		<td ><strong>JSHK</strong></td>
		<td >
			<select name="jshk" id="jshk" class="select">
				<option value=""></option>
				<option value="yes" <?php if(strtolower($jshk)=="yes"){echo "selected='selected'";}?>>Yes</option>
				<option value="no" <?php if(strtolower($jshk)=="no"){echo "selected='selected'";}?>>No</option>
			</select>
		</td>
	</tr>
	 	  
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Calculate BPJS</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td>
		
		<table id="myTable">
		  <tr class="header">
			<th style="align='middle'"></th>
			<th colspan="2" style="align='middle';">BPJS KETENAGAKERJAAN</th>
			<th style="align='middle'; width:60%;"rowspan="2">BPJS KESEHATAN</th>
		  </tr>
		  
		  <tr class="header">
			<th style="width:60%;"></th>
			<th style="width:60%;">JHT</th>
			<th style="width:40%;">JP</th>
			<!--<th style="width:60%;"></th>-->
		  </tr>
		  
		  <tr>
			<td>Percent</td>
			<td><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="percent_jht" id="percent_jht" value="<?php echo $percent_jht;?>" style="width:40px;" maxlength="3"/></td>
			<td><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="percent_jp" id="percent_jp" value="<?php echo $percent_jp;?>" style="width:40px;" maxlength="3"/></td>
			<td><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="percent_kes" id="percent_kes" value="<?php echo $percent_kes;?>" style="width:40px;" maxlength="3"/></td>
		  </tr>
		  <tr>
			<td>Multiplier</td>
			<td>
				<select name="mul_jht">
					<option></option>
					<?php
					$S="SELECT * FROM `tbempgradebpjs`";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						if($D['gradeid']==$mul_jht){
							$selected="selected='selected'";
						}else{
							$selected="";
						}
					?>
						<option value="<?php echo $D['gradeid'];?>" <?php echo $selected;?>><?php echo $D['gradename'];?></option>
					<?php
					}
					?>
				</select>
			</td>
			<td>
				<select name="mul_jp">
					<option></option>
					<?php
					$S="SELECT * FROM `tbempgradebpjs`";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						if($D['gradeid']==$mul_jp){
							$selected="selected='selected'";
						}else{
							$selected="";
						}
					?>
						<option value="<?php echo $D['gradeid'];?>" <?php echo $selected;?>><?php echo $D['gradename'];?></option>
					<?php
					}
					?>
				</select>
			</td>
			<td>
				<select name="mul_kes">
					<option></option>
					<?php
					$S="SELECT * FROM `tbempgradebpjs`";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						if($D['gradeid']==$mul_kes){
							$selected="selected='selected'";
						}else{
							$selected="";
						}
					?>
						<option value="<?php echo $D['gradeid'];?>" <?php echo $selected;?>><?php echo $D['gradename'];?></option>
					<?php
					}
					?>
				</select>
			</td>
		  </tr>
		  <tr>
			<td>
				Date
			</td>
			<?php
				$arr_month=array(1=>"January","February","March","April","May","June","July","August","September","October","November","December");
			?>
			<td>
				<select name="valid_month">
					<option></option>
					<?php
						for($i=1;$i<=count($arr_month);$i++){
							if($i==$valid_month){
								$selected="selected='selected'";
							}else{
								$selected="";
							}
							?>
							<option value="<?php echo $i;?>" <?php echo $selected;?>><?php echo $arr_month[$i];?></option>
							<?php
						}
					?>
				</select>
			</td>
			<td>
				<select name="valid_year">
					<option></option>
					<?php
						for($i=date("Y")-5;$i<=date("Y")+5;$i++){
							if($i==$valid_year){
								$selected="selected='selected'";
							}else{
								$selected="";
							}
							?>
						<option value="<?php echo $i;?>" <?php echo $selected;?>><?php echo $i;?></option>
							<?php
						}
					?>
				</select>
			</td>
			<td>
				<input onCLick="ValidData2();" type="submit" value="Add" name="add" class="button_add"  />
			</td>
		  </tr>
		 
		</table>
        </td>
		<td>
			<table id="myTable1">
				<tr class="header">
					<th width="300px">Date Valid</th>
					<th style="width:20%;align=middle">JHT %</th>
					<th style="width:20%;">JP %</th>
					<th style="width:20%;">Kes %</th>
					<th style="width:20%;">Action</th>
				</tr>
				<?php
					$S="SELECT * FROM `tbempgradebpjs_detail` WHERE `empid`='$empid' order by monthyear desc";
					$Q=sql_query($S);
					$i="";
					while($D=sql_fetch_array($Q,1)){
						$i++;
				?>
						<tr>
							<td style="width:300px;"><?php echo date('d-M-Y',strtotime($D['monthyear']));?></th>
							<td style="width:20%;">
								<?php
									if($D['bpjstk_jht']<>""){
										echo $D['bpjstk_jht']."%";
									}
								?></th>
							<td style="width:20%;">
								<?php 
									if($D['bpjstk_jp']<>""){
										echo $D['bpjstk_jp']."%";
									}
								?>
							</th>
							<td style="width:20%;">
								<?php 
									if($D['bpjs_kes']<>""){
										echo $D['bpjs_kes']."%";
									}
								?>
							</th>
							<td style="width:20%;">
								<input type='checkbox' name='chk_det_<?php echo $i;?>'/>
								<input style="display:none" type="text" name="id_grade_bpjs<?php echo $i;?>" value="<?php echo $D['idx_data'];?>"/>
								<a href="?menu=tbempinsurance.php&&id=<?php echo $D['idx_data'];?>&&action=update"><img src="image/edit.gif" width="18" height="18" title="Select"></a>
							</th>
						</tr>
				<?php
					}
				?>
				<input type="text" style="display:none" name="num_grade_bpjs" value="<?php echo $i;?>"/>
			</table>
			<input type="submit" value="Delete" name="Delete" class="button_add" />
		</td>
		
		</tr>
		
		<tr>
        <td>
		
		
        </td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			<?php if($fnmu=='c'){ ?>
            <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" >
			<?php } ?>
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbemplistinsurance.php'" class="button_delete">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
