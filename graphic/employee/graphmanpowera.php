<?php
	include "function_file/function_getsys.php";
	

	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	

	
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["view"]){			
		$companyid=$_POST["companyid"];
		$criteria=$_POST["criteria"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$detail=$_POST["detail"];
		$ket=is_array($detail) ? 'Array' : 'NonArray';
		if ($ket=="Array") {	
			$jumlahc=count($detail);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($detail[$i])) {	
					$nid=$detail[$i];
					// list($nid,$names)=explode(" ",$empidc[$i]);
					$empid.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$empid=substr($empid,0,strlen($empid)-1);
			}
		}else{			
			$empidc=$_POST["detail"];	
			list($nid,$names)=explode(" ",$empidc);
			$empid=$nid;
		}
		//setMyCookies("companyid", $companyid);
		setMyCookies("criteria", $criteria);
		
		header("location:".$uri."?menu=graphmanpoweragrp.php&criteria=$criteria&detail=$empid&startdate=$datepicker&enddate=$datepicker2");
	}
	
	if($_POST['view2']){
		$companyid=$_POST["companyid"];
		$criteria=$_POST["criteria"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$detail=$_POST["detail"];
		$ket=is_array($detail) ? 'Array' : 'NonArray';
		if ($ket=="Array") {	
			$jumlahc=count($detail);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($detail[$i])) {	
					$nid=$detail[$i];
					// list($nid,$names)=explode(" ",$empidc[$i]);
					$empid.=$nid.",";
				}
			}
			if ($jumlahc>=1){			
				$empid=substr($empid,0,strlen($empid)-1);
			}
		}else{			
			$empidc=$_POST["detail"];	
			list($nid,$names)=explode(" ",$empidc);
			$empid=$nid;
		}
		setMyCookies("companyid", $companyid);
		setMyCookies("criteria", $criteria);
		
		$url="empid=$empid&name=$name&dept=$deptid&title=$titleid&process=$process&from_month=$from_month&from_years=$from_years&download=yes";
		
		header("location:".$uri."?menu=rptempmanpowerarpt_excell.php&criteria=$criteria&detail=$empid&startdate=$datepicker&enddate=$datepicker2");
		
		exit;
	}
	
	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;
	$ArrComp=Cek_Access_Comp($keico_username);
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}

	// Akhir pendefinisan
?>
<html>
<head>
<title>Employee -> Graphic</title>
<?php echo $grabber;?>
<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>
<script language="javascript">
	$(function() {
		$(".select2").select2();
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
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		var detail=document.getElementById("detail").value;
		

		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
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
</head><body id="content" <?php echo $load;?>>
<p class="title_top_content">Manpower Graphic</p>
<form method="POST" action="<?php echo $uri;?>?menu=graphmanpowera.php" runat="server" name="frmEMP">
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
        <td width="123" height="27"><strong>Company</strong></td>
        <td width="713"><select name="companyid" id="companyid">
          <?php 
		  	$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya>$compName</option>";
				}
			}
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Criteria</strong></td>
        <td><select name="criteria" id="criteria" onChange="frmEMP.submit();">
          <option value="Division" <?php if($_POST['criteria']=="Division"){echo "selected";}?>>Division</option>
          <option value="Department" <?php if($_POST['criteria']=="Department"){echo "selected";}?>>Department</option>
          <!--<option value="Title">Position</option>-->
          <!-- <option value="Education">Education</option> -->
          <!-- <option value="Gender">Gender</option>-->
        </select></td>
      </tr>

	  <tr>
        <td height="27"><strong>Detail</strong></td>
			<td>
			<select name="detail[]" id="detail[]" class="form-control select2" multiple="multiple" data-placeholder="Select" style="width: 80%;" required>	
			<!-- <select name="detail" id="detail" >		-->
					<option value='*'> *</option>
					<?php 
						if(($_POST['criteria']=="") || ($_POST['criteria']=="Division")){
							$sqlquery="SELECT `branchfrid`, `divisionname`, `divisionid` FROM `tbtdivisiona` ORDER BY `divisionid` ASC";			
							$Rquery=sql_query($sqlquery); 						
							while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
								$divName=$data['divisionname'];
								$divs=$data['divisionid'];//.','.$data['divisionname'];
								
								
								echo "<option value='$divs'> $divName</option>";
							}
						}else{
							$sqlquery="SELECT * FROM `tbtdepta` ORDER BY `deptid` ASC";			
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
								$deptName=$data['deptname'];
								$deps=$data['deptid'];//.','.$data['deptname'];
								
								echo "<option value='$deps'> $deptName</option>";
							}	
								
						}							
					?>
					</select>
				
			</td>
      </tr>

      <tr>
        <td height="27" valign="middle" style="visibility:hidden"><strong>Periode</strong></td>
        <td style="visibility:hidden"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();">
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'"> &nbsp;&nbsp;&nbsp;<strong>To</strong> &nbsp;&nbsp;&nbsp;
          <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();">
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'"></td>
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
        <input type="submit" name="view" id="view" value="  View Report  " onClick="showWait();" class="button_add" />
        <input type="submit" name="view2" id="view" value="  View Excel  " onClick="showWait();" class="button_delete" />
        <!--<input type="button" name="clear" id="clear" value="   clear   " onClick="frmEMP.action='<?php echo $uri;?>?menu=graphmanpowera.php';frmEMP.submit();" class="button_other">-->
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>