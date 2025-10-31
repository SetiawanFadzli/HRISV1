<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	// echo $companyids;
	
	if($_POST["view"]){
		$category=$_POST["category"];
		$ownership=$_POST["ownership"];
		$location=$_POST["location"];
		$condition=$_POST["condition"];
		$toolname=$_POST["toolname"];
		$display=$_POST["display"];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$hour_ina=$_POST['hour_ina'];
		$hour_outa=$_POST['hour_outa'];
		
		// setCookies("category", $category);
		// setCookies("ownership", $ownership);
		// setCookies("location", $location);
		// setCookies("condition", $condition);
		// setCookies("toolname", $toolname);
		// setCookies("display", $display);

		if(!empty($category)){
			if(!empty($WHERE)){
				$WHERE="and `category` = '$category'";
			}else{
				$WHERE=" `category` = '$category'";	
			}
		}
		
		if(!empty($ownership)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipment`.`ownership` = '$ownership'";
			}else{
				$WHERE.=" `ownership` = '$ownership'";
			}
		}
		
		if(!empty($location)){
			if(!empty($WHERE)){
				$WHERE.=" and `location` = '$location'";
			}else{
				$WHERE.=" `location` = '$location'";
			}
		}
		
		if(!empty($condition)){
			if(!empty($WHERE)){
				$WHERE.=" and `condition` = '$condition'";
			}else{
				$WHERE.=" `condition` = '$condition'";
			}
		}
		
		if(!empty($toolname)){
			if(!empty($WHERE)){
				$WHERE.=" and `toolname` = '$toolname'";
			}else{
				$WHERE.=" `toolname` = '$toolname'";
			}
		}
		
		
			if($datepicker2<>"" && $datepicker==""){
				echo "<script type='text/javascript'>alert('Start Date cannot empty');document.location.href='?menu=rptequipmentmeetingrooma.php'</script>";
				exit;
			}
		
		
			if($datepicker<>"" && $datepicker2==""){
				echo "<script type='text/javascript'>alert('End Date cannot empty');document.location.href='?menu=rptequipmentmeetingrooma.php'</script>";
				exit;
			}
		
		
			if($hour_ina<>"" && $hour_outa==""){
				echo "<script type='text/javascript'>alert('End Hour cannot empty');document.location.href='?menu=rptequipmentmeetingrooma.php'</script>";
				exit;
			}
		
		
			if($hour_outa<>"" && $hour_ina==""){
				echo "<script type='text/javascript'>alert('Start Hour cannot empty');document.location.href='?menu=rptequipmentmeetingrooma.php'</script>";
				exit;
			}
			
		
			header("location:".$uri."?menu=rptequipmentmeetingroom.php&&roomname=$toolname&datepicker=$datepicker&datepicker2=$datepicker2&hourin=$hour_ina&hourout=$hour_outa");
			// header("location:".$uri."?menu=rptequipmentmeetingroom.php&&roomname=$toolname");
			exit;
		
	}else{
		$category=getCookies("category");
		$ownership=getCookies("ownership");
		$location=getCookies("location");
		$condition=getCookies("condition");
		$toolname=getCookies("toolname");
	}
	
	clearMyCookies("queryemp");
		$ArrComp=Cek_Access_Comp($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
	<head>
		<title>Employee -> Training Report</title>
		<?php echo $grabber;?>
		<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>
		<script language="javascript">
		$(function() {
			$('#hour_ina').timepicker();
		$('#hour_outa').timepicker();	
			$( "#datepicker" ).datepicker({ 
			// minDate: 0,
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			// minDate: 0,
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
				wait.display="block";
				wait.top="75px";
				content.display="none";
				container.display="none";
			}
			
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
		</script>
	</head>

	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Room Meeting Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rptequipmentmeetingrooma.php&action=change" runat="server" name="frmEMP" id="frmEMP">
			<div id='container'>
			  <div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
				  <tr>
					<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
				  </tr>

				  
				 
				 <tr>
					<td height="27"><strong>Room Name</strong></td>
					<td>
					<select class="textbox" name="toolname" id="toolname">
						<option value="">*</option>
						<?php 
							
							$sqlquery="SELECT * FROM `tbequipmeetingroom`";
							$Rquery=sql_query($sqlquery);
							while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
								echo "<option value='".$data['idx_data']."' > ".$data['name_room']."</option>";
							} 
						?>
					</select>
					</td>
				  </tr>
				  
				  
				  
				   <tr>
    <td width="136" height="25"><strong>Start Date</strong></td>
    <td>
		<?php
		if($APPROVED2<>"" && $APPROVED<>""){
			$ya="readonly='readonly'";
		}else{
			$ya="id='datepicker'";
		}
		?>
		<input id="datepicker" type="text" onChange="frmTAS.submit();"  name="datepicker"  value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    </td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>End Date</strong></td>
    <td>
		<?php
		if($APPROVED2<>"" && $APPROVED<>""){
			$ya="readonly='readonly'";
		}else{
			$ya="id='datepicker2'";
		}
		?>
		<input type="text" onChange="frmTAS.submit();"  name="datepicker2" id="datepicker2" onFocus="this.select();" onKeyPress="return DateValue(event)">
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
    </td>
  </tr>
  
  <tr>
    <td height="25"><strong>Start - End Hour</strong></td>
    <td>
		<?php
		if($hour_ina==""){
			$hour_ina="00:00";
			
		}
		
		if($hour_outa==""){
			$hour_outa="00:00";
		}
		
		if($APPROVED2<>"" && $APPROVED<>""){
			$ya="readonly='readonly'";
		}else{
			$ya="id='hour_ina' onFocus='cekValue();'";
		}
		?>
	   <input onChange="frmTAS.submit();"  name="hour_ina" type="text"  <?php echo $ya;?>  size="5" maxlength="5" onKeyPress="return TimeValue(event)" onChange="cekValue();" style="text-align:center" />
		&nbsp;&nbsp;&nbsp;
		TO 
		&nbsp;&nbsp;&nbsp;
		<?php
			if($APPROVED2<>"" && $APPROVED<>""){
				$ya="readonly='readonly'";
			}else{
				$ya="id='hour_outa' onFocus='cekValue();'";
			}
		?>
		<input onChange="frmTAS.submit();" name="hour_outa" type="text"  <?php echo $ya;?>  size="5" maxlength="5" onKeyPress="return TimeValue(event)"  onChange="cekValue();" style="text-align:center" />
		&nbsp;&nbsp;&nbsp;
		
		
		&nbsp;&nbsp;&nbsp;
		
    </td>
  </tr>
				  
				  
				  <?php
					if($category<>""){
				  ?>
				   <tr>
					<td height="27"><strong>Data</strong></td>
					<td>
					<select class="textbox" name="display" id="display"  >
						<option value="">*</option>
						<?php
						if($category=="vehicle"){
						?>
							<option value="stnk">STNK</option>
							<option value="pajak">Pajak/Plat</option>
							<option value="asuransi">Asuransi</option>
							<option value="pemakai">Pemakai</option>
							<option value="kir">KIR</option>
							<option value="service">Service</option>
						<?php
						}else{
						?>
							<option value="pemakai">Pemakai</option>
						<?php
						}
						?>
						<!--<option value="">Attachment</option>-->
					</select>
					</td>
				  </tr>
				  <?php
					}
				  ?>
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
					<input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
					<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptequipmentflra.php';frmEMP.submit();">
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
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
