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
	
	if ($_POST['preview']){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$year=$_POST['from_years'];
		echo "<script>window.location='$uri?menu=rpttrarequesta_eval_rpt.php&year=$year&empid=$empid&wa=$wa';</script>";
	}
	
	if($_GET['action']=="change"){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);

		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
	}
	
	if($_POST['view']){
		
	

		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		
		header("location:".$uri."?menu=rpttrarequestarpt.php&&empid=$_POST[empid]");
	}
	
	if ($_GET["action"]=="selected"){
		setMyCookies("empidtra", $_POST["empid"]);
		setMyCookies("nametra", $_POST["name"]);
		setMyCookies("companytra", $_POST["companyid"]);
		setMyCookies("divisiontra", $_POST["divisionid"]);
		setMyCookies("depttra", $_POST["deptid"]);
		setMyCookies("titletra", $_POST["titleid"]);		
	}else if ($_GET["action"]=="selected2"){		
		setMyCookies("norequesttra", $_POST["norequest"]);
		setMyCookies("topictra", $_POST["topic"]);
		setMyCookies("companytra", $_POST["companyid"]);
		setMyCookies("divisiontra", $_POST["divisionid"]);
		setMyCookies("depttra", $_POST["deptid"]);
		setMyCookies("titletra", $_POST["titleid"]);
	}
	
	if (!empty($_GET["norequest"])){
		$norequest=$_GET["norequest"];
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$empid=$r['empid'];
		$topic=$r['topic'];
		
		setMyCookies("norequesttra",$norequest);
		
	}else if (!empty($_GET["empid"])){
		$empid=$_GET["empid"];
		
		setMyCookies("empidtra",$empid);
		
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$norequest=getMyCookies("norequesttra");
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$topic=$r['topic'];
		$companyid=getMyCookies("companytra");
		$divisionid=getMyCookies("divisiontra");
		$deptid=getMyCookies("depttra");
		$titleid=getMyCookies("titletra");
	}
	
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$companyid=$r['companyid'];
			$divisionid=$r['divisionid'];
			$deptid=$r['deptid'];
			$titleid=$r['titleid'];
	}
	
	if(empty($norequest)){$norequest="*";$topic="*";} 
	if(empty($empid)){$empid="*";$name="*";} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
	<head>
		<title>Training -> Request Report</title>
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
		<p class="title_top_content">Training Evaluation Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rpttrarequesta_eval.php&action=change" runat="server" name="frmTRA">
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
							<td><strong>Employee ID</strong></td>
							<td>
								<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" size="22" readonly style="background:#FFF"/>
								<?php
									if(strtolower(getMyCookies("keico_username"))<>"everyone"){
								?>
								<input type="button" name="searchemp" id="search2" value="search" onClick="showFind2()">
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="27" valign="middle"><strong>Name</strong></td>
							<td>
								<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						
						<?php
							if(getMyCookies("keico_username")<>"everyone"){
						?>
								
								<tr>
									<td height="27">
										<strong>Year</strong>
									</td>
									<td>
										 <select class="textbox" name="from_years" onChange="frmPayroll.submit();">
													<?php
												for($i=1995;$i<=date("Y") + 1;$i++){
													if($i==date("Y")) $ya="selected"; else $ya="";
													echo "<option value=\"$i\" $ya> $i</option>";			
												}
											  ?>
												  </select class="textbox">
									</td>
								</tr>
								<!--<tr>
									<td height="27"><strong>Title</strong></td>
									<td>
										<select name="titleid" id="titleid">
											<option value="">*</option>
												<?php 
													$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid' and `division`='$divisionid'";
													$Rquery=sql_query($sqlquery);
													
													while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
														$titleName=$data['titlename'];
														$ada=array_search($titleName,$ArrTitle);
														
														if($ada){
															$titles=$data['titleid'].','.$data['titlename'];
															$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
															echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
														}
													} 
												?>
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
								<input type="submit" name="preview" id="view" value="View" class="button_add" />
								<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri;?>?menu=rpttrarequesta.php';frmTRA.submit();">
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
			<?php printListEmp("frmTRA",1);?>
		</form>
	</body>
	<!--END FORM===========================================================================================================-->
</html>
