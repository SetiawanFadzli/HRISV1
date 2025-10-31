<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$valuemenu="tbalistshiftchangea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Shift Change";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbalistshiftchangea.php");
		exit;
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbashiftchangea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbashiftchangea.php");
	}
	
	if($_POST["Delete"]){
		clearCOOKIES();
		
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				//$id=$_POST["noletter".$i];
				$id=$_POST["empid".$i];
				$tgl=$_POST["datet".$i];
				//echo "81 ".$_POST["chk".$i]."<br/>";
				if($_POST["chk".$i] == "on"){		
					$sqlx="SELECT * FROM `tbashfchga` WHERE `empid`='$id' AND `datet`='$tgl'";
					//echo "88 ".$sqlx."<br/>";
					$mysql=sql_query($sqlx);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					if($r){
						$sqlquery="DELETE from `tbashfchga` WHERE `empid`='$id' AND `datet`='$tgl'";
					}
					
					//echo "96 ".$sqlquery."<br/>";//exit;
					$hasil=sql_query($sqlquery);
					if ($hasil){ 
					
						//histori smentara masukin ke tbahistoryleavea
						$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$id', '$tgl')";	
						//echo "102 ".$query."<br/>";//exit;
						sql_query($query);			
						//include "proses_daily_att.php";

						$yes++;						
						$hal="Delete Personal Shift Change";
						Log_User("Delete", $hal, "No letter=>".$id);
						
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			include "proses_daily_att.php";
			
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else{
		// $tfind=getMyCookies("tfindtas");
	}
		
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}
	
	if ($_GET["action"] == "change"){
		// echo "masuk sini";
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fstatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
	//echo "155 ".$datepicker."<br/"; //exit;
	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Shift Change</title>
<?php echo $grabber; ?>
<!--<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>-->
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style><script language="javascript">
$(document).ready( function () {
	$( "#datepicker" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	
	$( "#datepicker2" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	
	$('#myTable').DataTable({
		"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		"oSearch": {
            "bSmart": false, 
            "bRegex": true,
            "sSearch": ""                
        },
		initComplete: function () {
			this.api().columns().every( function () {
				var column = this;
				var select = $('<select><option value=""></option></select>')
					.appendTo( $(column.footer()).empty() )
					.on( 'change', function () {
						var val = $.fn.dataTable.util.escapeRegex(
							$(this).val()
						);
 
						column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
					});
				
				column.data().unique().sort().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				} );
			} );
		}
	});
	
	$("#hris_search").val("<?php echo $hris_search;?>");
	$("#hris_search").trigger("keyup");
	
});

function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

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
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);
		/*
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
		*/
	}
	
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

	
</script>
</head>

<body>
<p class="title_top_content">Personal Shift Change List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistshiftchangea.php&&action=change">
	<div class="quest">
	
	<strong>Filter By Date : </strong>
	<?php //echo "240 ".$datepicker."<br/>";//exit;?>
	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
</div>
<br />

	<table width="1200" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Letter Number</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="200" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="200" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border2;?>">
								<strong>New Shift</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Descr</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Updated</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>User</strong>
							</th>
							
						</tr>
					</thead>
			<tbody>
			<?php
			// Pendifinisian variable pencarian	
			$FROM="`tbashfchga` INNER JOIN `tbempinfa` ON `tbashfchga`.`empid` = `tbempinfa`.`empid`";
			if(strtolower($keico_username) == "everyone"){
				$WHERE="`tbashfchga`.`empid` like '$keico_empid'";
			}else{
				$WHERE="(`tbashfchga`.`noletter` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` like ";
				$WHERE.="'%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or `tbashfchga`.`datet` like '%$tfind%' or ";
				$WHERE.="`tbempinfa`.`shiftid` like '%$tfind%' or `tbashfchga`.`oldshift` like '%$tfind%' or `tbashfchga`.`newshift` ";
				$WHERE.="like '%$tfind%' or `tbashfchga`.`empid` like '%$tfind%')";
			}
			
			$WHERE.=" and ((`tbashfchga`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
			
	
			if(strtolower($keico_username) !='everyone'){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
				$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
				$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
				
				if(!empty($WHERE))$WHERE.=" AND ";
				$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept."))) ";	
			}// akhir pendifinisian
	
			$query="SELECT `tbashfchga`.`noletter`, `tbempinfa`.`empid`, `tbempinfa`.`NIK`,
			CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
			`tbempinfa`.`deptid`, `tbashfchga`.`datet`, `tbashfchga`.`newshift`, `tbashfchga`.`descr`,
			`tbempinfa`.`empcatid`, `tbashfchga`.`updated`, `tbashfchga`.`username` FROM ".$FROM.
			" WHERE ".$WHERE." ORDER BY `tbashfchga`.`datet` Desc" ;
			
			//echo $query."<br/>";//exit;
	
			$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;

							// if((array_search($D['empid'],$ATT)) || (strtolower(getMyCookies("keico_username"))=="admin")){
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php if(getMyCookies("keico_username")<>"everyone"){ ?>
												<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" />
												<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<?php }else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
										}										
									?>
									<a href="?menu=tbashiftchangea.php&action=edit&id=<?php echo $D['noletter'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['noletter'];?>
									<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
									<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php
										echo $D['fullname'];
									?>
								</td>
								<td width="200" align="left" style="<?php echo $border1;?>">
									<?php
										LIST($DPID,$DPNAME)=explode(",",$D['deptid']);
										echo $DPNAME;
									?>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										LIST($catid,$catname)=explode(",",$D['empcatid']);
										echo $catname;
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php
										echo date("Y M d",strtotime($D['datet']));
									?>
									<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $D['datet'];?>"/>
								</td>
								<td width="50" align="center" style="<?php echo $border2;?>">
									<?php
										echo $D['newshift'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
										
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['updated'];
										
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['username'];
										
									?>
								</td>
								
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<textarea id="txtContent" name="txtContent" style="display:none">
					</textarea>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>

	<table>
		<tr>
			<td>
				<div onClick="checkAll('active_p', '10000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='20' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '10000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
					<img src='image/uncheck.gif' width='20' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
			<td></td>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistshiftchangea.php&&action=add'">	
			</td>
			<td></td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistshiftchangea.php'" class="button_delete">
			</td>
		</tr>
	</table>
	
</form>
</body>
</html>
