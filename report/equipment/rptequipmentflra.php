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
		$toolid=$_POST["toolname"];
		
		// echo "21=".$toolid."<br/>";
		// exit;
		
		header("location:".$uri."?menu=rptequipment_pdf.php&&category=$category&&ownership=$ownership&&toolid=$toolid");
		exit;
		// setCookies("category", $category);
		// setCookies("ownership", $ownership);
		// setCookies("location", $location);
		// setCookies("condition", $condition);
		// setCookies("toolname", $toolname);
		// setCookies("display", $display);

		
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
		<title>Equipment -> Equipment Report</title>
		<?php echo $grabber;?>
		<link rel="stylesheet" href="plugins/select2/select2.min.css">
<script src="plugins/select2/select2.full.min.js"></script>
		<script language="javascript">
			$(function() {
				$(".select2").select2();
				// alert('Tes');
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
		<p class="title_top_content">Equipment List Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rptequipmentflra.php&action=change" runat="server" name="frmEMP" id="frmEMP">
			<div id='container'>
			  <div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
				  <tr>
					<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
				  </tr>

				  <tr>
					<td width="123" height="27" valign="middle"><strong>Category</strong></td>
					<td width="713">
						<?php
						if($_GET['action']=="change"){
							$category=$_POST['category'];
						}else{
							$category="";
						}
						?>
						<select name="category" id="category" onChange="frmEMP.submit();">
							<option value="">*</option>
							<option value="clothes" <?php if($category=="clothes"){echo "selected='selected'";}?>>Clothes</option>
							<option value="vehicle" <?php if($category=="vehicle"){echo "selected='selected'";}?>>Vehicle</option>
							
							<?php 
							/*$sqlquery="SELECT DISTINCT (`category`) FROM `tbequipment`";
							$Rquery=sql_query($sqlquery);
							while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
								if($category==$data['category']){
									$ya="selected='selected'";
								}else{
									$ya="";
								}
								echo "<option ".$ya." value='".$data['category']."' > ".$data['category']."</option>";
							}*/ 
							?>
						</select>
					</td>
				  </tr>
				  
				  <tr>
					<td height="27"><strong>Jenis</strong></td>
					<td>
						<?php
						if($_GET['action']=="change"){
							$ownership=$_POST['ownership'];
						}else{
							$ownership="";
						}
						?>
						<select name="ownership" id="ownership" onChange="frmEMP.submit();">
							<option value="">*</option>
							<option value="operational" <?php if($ownership=="operational"){echo "selected='selected'";}?>>Operational</option>
							<option value="endUser" <?php if($ownership=="endUser"){echo "selected='selected'";}?>>End User</option>
						</select>
					</td>
				  </tr>
				 
				 <tr>
					<td height="27"><strong>Tool Name</strong></td>
					<td>
					<select class="form-control select2" class="textbox" name="toolname" id="toolname">
						<option value="">*</option>
						<?php 
							if($category<>""){
								if($ownership<>""){
									$sqlquery="SELECT * FROM `tbequipment` WHERE `category`='$category' and `ownership`='$ownership'";
								}else{
									$sqlquery="SELECT * FROM `tbequipment` WHERE `category`='$category'";
								}
							}else{
								if($ownership<>""){
									$sqlquery="SELECT * FROM `tbequipment` WHERE `ownership`='$ownership'";
								}else{
									$sqlquery="SELECT * FROM `tbequipment`";
								}
							}
							// $sqlquery="SELECT DISTINCT `toolname` FROM `tbequipment`";
							$Rquery=sql_query($sqlquery);
							while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
								echo "<option value='".$data['toolid']."' > ".$data['toolname']."</option>";
							} 
						?>
					</select>
					</td>
				  </tr>
				  <?php
					if($category<>""){
				  ?>
				  <!-- <tr>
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
						<!--<option value="">Attachment</option>
					</select>
					</td>
				  </tr>-->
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
