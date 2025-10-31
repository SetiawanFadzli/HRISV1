<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}elseif(strtolower($_GET["action"]) == "findemp2"){
		$findid=$_POST['tfind2'];
		$load="onLoad='showFind2();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if($_GET['action']=="change"){
		//echo "24 ".$_POST["typetra"]."<br/>";
		$typetra=$_POST["typetra"];
		$from_years=$_POST["from_years"];
		$from_month=$_POST["from_month"];
	}
	
	if($_POST['view']){
		$norequest=$_POST["norequest"];
		$typetra=$_POST["typetra"];
		$from_years=$_POST["from_years"];
		$from_month=$_POST["from_month"];
		$dtrequsest=$from_years."-".sprintf("%02d",$from_month);
		
		setMyCookies("norequesttra",$norequest);
		setMyCookies("typetra", $_POST["typetra"]);
		setMyCookies("depttra", $_POST["deptid"]);
		setMyCookies("from_month", $_POST["from_month"]);
		setMyCookies("from_years", $_POST["from_years"]);
		setMyCookies("dtrequsest", $_POST["dtrequsest"]);
		
		//echo "view ".$typetra." - ".$norequest."<br/>";
		
		if(($norequest<>"") && ($norequest<>"*")) {
			$WHERE=" `tbtrarequesta`.`norequest` = '$norequest'";
		}elseif (($norequest=="*") && ($typetra<>"")) {
			$WHERE=" `tbtratypea`.`idx_data` = '$typetra' AND LEFT(`tbtrarequesta`.`datefr`,7) = '$dtrequsest'";
		}
		
		if(empty($WHERE)){			
			$WHERE=" LEFT(`tbtrarequesta`.`datefr`,7) = '$dtrequsest' "; 
		}

		//echo "where ".$WHERE."<br/>";exit;
		/*setMyCookies("norequesttra",$norequest);
		setMyCookies("typetra", $typetra);
		setMyCookies("depttra", $depttra);
		setMyCookies("from_month", $from_month);
		setMyCookies("from_years", $from_years);
		setMyCookies("dtrequsest", $dtrequsest);
		*/
		setMyCookies("queryemp", $WHERE);
		
		//header("location:".$uri."?menu=rpttrammr_rpt.php");
		//header("location:".$uri."?menu=rpttrammr_rpt.php&&norequest=$_POST[norequest]&&dtrequsest=$dtrequsest");

		if($_POST["opt"] == "ck1" ) {			
			header("location:".$uri."?menu=rpttrammr_rpt.php&&norequest=$_POST[norequest]&&dtrequsest=$dtrequsest");
		}elseif($_POST["opt"] == "ck2" ) {
			header("location:".$uri."?menu=rpttrammr2_rpt.php&&norequest=$_POST[norequest]&&dtrequsest=$dtrequsest");
		}
	}
	
	if ($_GET["action"]=="selected"){
		setMyCookies("typetra", $_POST["typetra"]);
		setMyCookies("depttra", $_POST["deptid"]);
	}else if ($_GET["action"]=="selected2"){		
		setMyCookies("norequesttra", $_POST["norequest"]);
		setMyCookies("typetra", $_POST["typetra"]);
	}
	
	if (!empty($_GET["norequest"])){
		$norequest=$_GET["norequest"];
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$empid=$r['empid'];
		$typetra=$r['typetra'];
		$depttra=$r['dept'];
		
		$query2="select * from `tbtratypea` where `idx_data`='$typetra'";
		$mysql2=sql_query($query2);
		$r2=sql_fetch_array($mysql2,MYSQLI_ASSOC);
		$typetra=$r2['typetraining'];
		//echo "type ".$typetra."-".$r2['typetraining']."<br/>";
		setMyCookies("norequesttra",$norequest);
		
	}
		
	if(empty($norequest)){$norequest="*";$topic="*";} 
	$from_years=date('Y');
	$from_month=date('m');
	
?>
<html>
	<head>
		<title>Training -> Type Report</title>
		<?php echo $grabber;?>
		<script type="text/javascript">
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="block";
				wait.top="75px";
				content.display="none";
				container.display="none";
			}
	
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="none";	
				document.getElementById("srcEMP2").style.display="none";
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}

			function showFind2(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP2").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
			}
		</script>
	</head>
	<!--FORM=================================================================================================================-->
	<body <?php echo $load;?>>
		<p class="title_top_content">Training Request Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rpttrammr.php&action=change" runat="server" name="frmTRA">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="130" height="27"><strong>Request Number</strong></td>
							<td>
								<input name="norequest" id="norequest" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $norequest; ?>" size="22" readonly style="background:#FFF"/>
								<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
							</td>
						</tr>
						<?php
							if(strtolower(getMyCookies("keico_username"))<>"everyone"){
						?>
								<tr>
									<td height="27" valign="middle"><strong>Training Type</strong></td>
									<td>
										<?php
											
											//ECHO "149 =>".$typetra."<br/>";
											if(($norequest<>"") && ($norequest<>"*")) {
										?>
												<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="typetra" value="<?php echo $typetra;?>" size="50" readonly="readonly"/>
										<?php
											}else{												
												//echo "849 =>".$styletype."-".$typetra."<br/>";
										?>
												<select name="typetra" id="typetra" <?php echo $styletype;?> onchange='this.form.submit();'>
												<option value=""> ===Select One=== </option>
												<?php
												$query="select * from `tbtratypea` where '".date('Y-m-d')."' between `startdate` and `enddate`";
												$mysql=sql_query($query);
												while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
													$tptra=$r['idx_data'];
													$ya=(strtolower($tptra)==strtolower($typetra))?"selected":"";
													echo "<option value=\"".$r['idx_data']."\" $ya> ".$r['typetraining']."</option>";
												}
											?>
											  </select>
										<?php
											}//ECHO "167 =>".$query."<br/>";
										?>
									</td>
								</tr>
						<?php
							}
						?>
						<tr>
							<td height="27" scope="row"><strong>Date</strong></td>
							<td><select class="textbox" name="from_month" onChange="rpttrammr.submit();">
							  <?php
							for($i=1;$i<=12;$i++){
								if($i==$from_month) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
							}
						  ?>
							</select class="textbox">
							  <select class="textbox" name="from_years" onChange="rpttrammr.submit();">
								<?php
							for($i=1995;$i<=date("Y") + 1;$i++){
								if($i==$from_years) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						  ?>
							  </select class="textbox"></td>
					</tr>
					<tr>
						<td></td>
						<td>
							<table>
								<tr>
									<td><input type="radio" name="opt" value="ck1" checked="checked">&nbsp; MMR Report</td>
									<td><input type="radio" name="opt" value="ck2" >&nbsp; Training report</td>								
								</tr>
							</table>
						</td>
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
								<input type="submit" name="view" id="view" value="View" class="button_add" />
								<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri;?>?menu=rpttrammr.php';frmTRA.submit();">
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
			<?php printListTra("frmTRA");?>
		</form>
	</body>
	<!--END FORM===========================================================================================================-->
</html>
