<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralisttypea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Training";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtralisttypea.php");exit();}
			 
	if($_POST["save"]) {
		$trainingid=$_POST['trainingid'];
		$trainingname=$_POST['trainingname'];
		$listdep='';
		$status_type=$_POST['status_type'];
		
		if($status_type=="on"){
			$status_type="1";
		}else{
			$status_type="0";
		}
		
		
		for ($i=0;$i<=$_POST['clistdept'];$i++){
			if ($_POST['listdept'.$i]=="on"){
				if($listdep!=''){
					$listdep.=",";
				}
				$listdep.=$_POST['deptid_'.$i];
			}
		}
		
		
		$totalbudget=$_POST['totalbudget'];
		
		$totalbudgets=explode(",", $totalbudget);
		$totalbudget="";
		for($i=0;$i<count($totalbudgets);$i++){
			$totalbudget.=$totalbudgets[$i];
		}
		
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
		
		save();
	}else{
		$trainingid = getMyCookies('trainingidtra');
		$sqlquery="SELECT * FROM `tbtratypea` WHERE `idx_data`='$trainingid'";		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
		$trainingname=$data['typetraining'];
		$listdep=$data['listdept'];
		
		$totalbudget=number_format(floatval(($data['totalbudget'])), 0, ".", ",");		
		$datepicker=$data['startdate'];
		$datepicker2=$data['enddate'];
		$descr=$data['descr'];
		$status_type=$data['status_type'];
			
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $trainingid;global $trainingname;global $descr;
		global $listdep; global $totalbudget; global $datepicker; global $datepicker2; 
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num; global $status_type;
	
		if ($trainingid!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){						
				UpdateRow();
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
				insertROW();
				$aktif=0;				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
	  	$hasil=sql_query($query);
	  	
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $trainingid);
				}else{
					Log_User("Update", $hal, getMyCookies("trainingidtra")." => ".$trainingid);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtralisttypea.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $trainingid;global $trainingname;global $descr;
		global $listdep; global $totalbudget; global $datepicker; global $datepicker2; 
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query; global $status_type;
		
		if ($trainingname<>"" or $totalbudget<>"" or $datepicker<>"" or $datepicker2<>""){
			$query="INSERT INTO `tbtratypea` (`typetraining`, `listdept`, `descr`, `totalbudget`,`startdate`,`enddate`,`createdate`,`createby`, `status_type`) ";
			$query.="VALUES ('$trainingname', '$listdep', '$descr', '$totalbudget','$datepicker','$datepicker2','$now', '$keico_username', '$status_type')";
		}
	}
	
	function UpdateRow(){
		global $keico_username;global $now;global $msg;global $trainingid;global $trainingname;global $descr;
		global $listdep; global $totalbudget; global $datepicker; global $datepicker2; 
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		if ($trainingname<>"" or $totalbudget<>"" or $datepicker<>"" or $datepicker2<>""){
			$query="update `tbtratypea` set `typetraining`='$trainingname', `listdept`='$listdep', `descr`='$descr', `totalbudget`='$totalbudget',
			`startdate`='$datepicker',`enddate`='$datepicker2',`moddate`='$now',`modby`='$keico_username' where idx_data='$trainingid' ";		
			
			sql_query($query);
		}
	}
	
	
	
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Type</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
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
	});
	
	function checkAll(varObj, varCount){
		for (i=1;i<=100;i++){
			//var box=document.getElementById(varObj+"("+i+")");
			//alert('tes');
			//if (box != null){
				document.getElementById(varObj+"("+i+")").checked = true;
				//if(varObj != "active") checkAuto(i); else parentClick(i);
			//}
		}
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=100;i++){
			//var box=document.getElementById(varObj+"("+i+")");
			//if (box != null){		
				document.getElementById(varObj+"("+i+")").checked = false;	
				//if(varObj != "active") checkAuto(i); else parentClick(i);
			//}
		}
	}

	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		var frm=document.forms["frmTRA"];
		var trainingname=frm.trainingname.value.replace(" ","");
		var datepicker=frm.datepicker.value.replace(" ","");
		var datepicker2=frm.datepicker2.value.replace(" ","");
		var totalbudget=frm.totalbudget.value.replace(" ","");
		if (trainingname!="" && datepicker!="" && totalbudget!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{			
			alert('Required is empty..');
			return false;
		}
	}
	
	
	function validData(){
		var a = document.getElementById("trainingname").value;
		var b = document.getElementBId("trainingid").value;
		
		if(a.replace(" ","")==""){
			document.getElementById("trainingname").setAttribute("style","border-color:#ff0000");
		}
		
		if(b.replace(" ","")==""){
			document.getElementById("trainingid").setAttribute("style","border-color:#ff0000");
		}
		alert ("Required data is empty...");
		return false;
	}
	function show_depart(){
		if(document.getElementById("showd").checked==true){
			checkAll("did",100);
		}else{
			uncheckAll("did",100);
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Training Type</p>
<form method="POST" name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtratypea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>      
	  <input name="trainingid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="trainingid" size="34" value="<?php echo $trainingid;?>" style="display:none">
      <tr>
        <td height="27"><strong>Type Training Name</strong></td>
        <td><input name="trainingname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="trainingname" size="104" value="<?php echo $trainingname;?>">
		&nbsp;
		<span style="color:#F00000">*</span>
		</td>
      </tr>
	  
	 <tr>
		<?php 
			if(strtolower($showd)=="on"){$ya1="checked";}else{$ya1="";}
		?> 
	   <td height="27"><strong>Manage Attendee Training</strong></td>
	   <td>
		<input id="showd" name='showd' type='checkbox' <?php echo $ya1;?> onClick="show_depart()">
	</td>
	   
	 </tr>
	 <tr id="check_depart">
		<td></td>
		<td>
			<div style="width:300px; height:200px; overflow:auto;">
			<table>
				<tr>
					<td>Checklist</td>
					<td>Department</td>
				</tr>
					<?php						
						$myArray = explode(',', $listdep);
						
						$S="SELECT * FROM `tbtdepta` order by deptname";
						$Q=sql_query($S);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
						$i++;
					?>
							<tr>
								<td>
									<?php
									foreach($myArray as $my_Array){ 
										$ceklist="";
										if (strtolower($my_Array)==strtolower($D['deptid'])){
											$ceklist="checked";
											break;
										}
									} 
									?>
						
									<input id="did(<?php echo $i;?>)" type="checkbox"  <?php echo $ceklist;?> name="listdept<?php echo $i;?>" />
								</td>
								<td><?php echo $D['deptname'];?><input type="hidden" value="<?php echo $D['deptid'];?>" name="deptid_<?php echo $i;?>"/>
							</tr>
					<?php
						}
						
					?>
					<input type="hidden" value="<?php echo $i;?>" name="clistdept">
			</table>
			</div>
		</td>
	 </tr>
	 <tr>
		<td><strong>Date Start</strong></td>
		<td >
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $disabled;?>>
			&nbsp;
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">	
			to 
			<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $disabled;?>>
			&nbsp;
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">	
		</td>
	  </tr>
	  <tr>
          <td height="27"><strong>Total Budget Rp.</strong></td>
          <td>
            <input name='totalbudget' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $totalbudget;?>">
          
          </td>
	  </tr>
	  
	  <!--<tr>
          <td height="27"><strong>Only for Everyone</strong></td>
          <td>
				<input type="checkbox" name="status_type" <?php if($status_type=="1"){echo "checked='checked'";}?> />
          </td>
	  </tr>-->
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:3px">
        <textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			<?php if($fnmu=='c'){ ?>
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();">
			<?php
			}
			?>
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralisttypea.php'">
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
