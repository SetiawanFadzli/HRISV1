<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();
	
	$valuemenu="tbpaylistbpjstranska.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll BPJS Transaction List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$tfind='';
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
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbpaylistbpjstranska.php");
	}

	if(!isset($_GET["page"])){
		$_GET["page"]="";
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
		
		setMyCookies("order", $orde);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpaybpjstranska.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("idx_datapay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpaybpjstranska.php';</script>";
	}
	
	if($_POST['Delete']){

		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i < count($txtContent);$i++){
				// if(isset($_POST["idx_data".$i])){
					$id=$_POST["idx_data".$i];
				// }
						
					$hasil=sql_query("delete from `tbpaybpjstranska` where `idx_data`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
					
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("idx_datapay");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> BPJS Transaction</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(document).ready( function () {
	$('#myTable').DataTable({
		"bSort" : false,
		initComplete: function () {
			this.api().columns().every(function () {
				var column = this;
				var select = $('<select><option value="">'+$(column.header()).html()+'</option></select>')
					.appendTo( $(column.header()).empty() )
					.on( 'change', function () {
						var val = $.fn.dataTable.util.escapeRegex(
							$(this).val()
						);
 
						column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
					});
				
				
				column.data().unique().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				});
			});
		}
	});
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

function checkAll(varObj, varCount) {
	// alert(varObj + "ssss" + varCount);
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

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
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">BPJS Transaction List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />"; ?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistbpjstranska.php&page=1">
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Dept</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Multiple TenagaKerja</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Multiple Kesehatan</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Process Date</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php	
						$FROM="`tbpaybpjstranska` INNER JOIN `tbempinfa` on `tbpaybpjstranska`.`empid`=`tbempinfa`.`empid`";	
	
						$WHERE="(`tbpaybpjstranska`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
						$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%') ";
							
						$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
						$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
						$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
						$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
						$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
						if(!empty($WHERE))$WHERE.=" AND ";
						
						if($keico_username=="everyone"){
							$WHERE.=" (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."') ";
						}else{
							$WHERE.=" (((".$division.") AND (".$dept.") AND (".$pos.")))";
						}
						
						
						if($order=="empid") $ORDER="`tbpaybpjstranska`.`empid`";
						if($order=="name") $ORDER="`tbempinfa`.`firstname`";	
						if($order=="dt") $ORDER="`tbpaybpjstranska`.`idx_data` ASC, `tbpaybpjstranska`.`dtstartpay`";
						if(!empty($ORDER)){ 
							$ORDER=" ORDER BY ".$ORDER." ".$sort;
						}else{
							$ORDER=" ORDER BY `tbpaybpjstranska`.`dateprocess` DESC, `tbpaybpjstranska`.`name` ASC";
						}
						// akhir pendifinisian
						
						$query="SELECT `tbpaybpjstranska`.`idx_data`,`tbpaybpjstranska`.`empid`,
						CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
						`tbpaybpjstranska`.`multiple_tk`,`tbpaybpjstranska`.`multiple_kes`,`tbpaybpjstranska`.`dateprocess` FROM ".$FROM." WHERE ".$WHERE." ORDER BY `createdate` DESC, `fullname` ASC";
								$Q=sql_query($query);
								$i=0;
											
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
									$i++;
									
									
									$S2="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
									$Q2=sql_query($S2);
									$D2=sql_fetch_array($Q2,1);
									
									
								//echo $query;
								
								/*$listview=new listview();
								$listview->query($query);
								$listview->keylist("empid");
								$listview->actionlist(true, true, true);
								$listview->sortlist($order . " " . $sort);
								$listview->captionlist("userid,nik, full name,division, department,position,Category,status,active");
								$listview->print_list();*/
								?>
										<tr  id="tr_<?php echo $i;?>">
											<td style="<?php echo $padding.";".$border4;?>">
												
												<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['idx_data'];?>"/>
												<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['idx_data'];?>" style="display:none;"/>
								
												<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
												<input type="textbox" name="idx_data<?php echo $i;?>" value="<?php echo $D['idx_data'];?>" style="display:none;"/>
												<a href="?menu=tbpaylistbpjstranska.php&action=edit&id=<?php echo $D['idx_data'];?>">
													<img src="image/edit.gif" width="20">
												</a>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php echo $D['empid'];?>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php echo $D2['NIK'];?>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php
													echo $D['fullname'];//
												?>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php
													LIST($dvid,$dvname)=explode(",",$D2['divisionid']);
													echo $dvname;//
												?>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php
													LIST($dpid,$dpname)=explode(",",$D2['deptid']);
													echo $dpname;//
												?>
											</td>
											<td width="50" align="center" style="<?php echo $border4;?>">
												<?php
													LIST($catid,$catname)=explode(",",$D2['empcatid']);
													echo $catname;//
												?>
											</td>
											<td width="150" align="center" style="<?php echo $border1;?>">
												<?php
													echo $D['multiple_tk'];
												?>
											</td>
											<td width="150" align="center" style="<?php echo $border1;?>">
												<?php
													echo $D['multiple_kes'];
												?>
											</td>
											<td width="150" align="center" style="<?php echo $border1;?>">
												<?php
													echo $D['dateprocess'];
												?>
											</td>
										</tr>
										<?php	
										}
										?>
										</tbody>
										<input type="hidden" name="num" value="<?php echo $i;?>"/>
										<input type="hidden" name="count" value="<?php echo $i;?>"/>
									</table>
								</td>
							</tr>
						</table>
						<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
						<table>
							<tr>
								<td>
									<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.open('<?php echo $uri; ?>?menu=tbpaylistbpjstranska.php&&action=add','_blank')" >	
								</td>
								<td>
									<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistbpjstranska.php'" class="button_delete">
								</td>
								<td>
									<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
										&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
									</div>
								</td>
								<td>
									<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
										<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
									</div>
								</td>
						</table>














<?php
  	// Pendifinisian variable pencarian	
	
	
	// echo "198 =>".$query."<br/>";
	/*
	$listview=new listview();
	$listview->query($query);	
	$listview->keylist("idx_data");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Idx_data, employee id, full name,Multiple, Process date");
	$listview->print_list();
	
	if(!isset($msg)){
		$msg="";
	}
	
	if($msg != "") $top="107px"; else $top="67px";
?>
<!--<input type="button" name="export" value="Export Template" class="button_import" style="position: absolute; top: <?php echo $top; ?>; left: 40px;" />-->
<div id="markme" style="display: none; position: absolute; top: 0; left: 0; background: #FFF; width: 100%; height: 100%;"></div>
<div style="display: none; position: absolute; top: 75px; left: 35%; border: 1px #555555 solid; background: #FFFFFF;" id="modalme">
	<div style="margin: 10px 10px 15px 10px;">
    	<!--<div style="width: 100%; text-align: center; font-size: 13px; color: #900"><strong>EXPORT TEMPLATE1</strong></div>
    	<div style="position: absolute; top: 11px; left: 92%; font-size: 12px; color: #666"><a href="javascript: closeMe();" class="modalme"><strong>X</strong></a></div> -->
        <hr />
        <div style="margin: 10px;">
            <div style="float: left; width: 100px; line-height: 25px; padding-top: 3px;"><strong>Periode</strong></div>
            <div style="float: left; width: 10px; text-align: center; line-height: 25px; padding-top: 3px;"><strong>:</strong></div>
            <div style="float: left; width: 210px;">
                <select name="monthfr" style="width: 125px;">
                <?php
					$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", 
									"September", "Oktober", "November", "Desember");
					$monthfr=date("m");
                    for($i= 1; $i <= 12; $i++){
                        $ya=$monthfr == sprintf("%02d", $i)? " selected": "";
                        echo "<option value=\"" . sprintf("%02d", $i) . "\"{$ya}>" . $arr[$i] . "</option>";	
                    }
                ?>
                </select>
                &nbsp;
                <select name="yearfr" style="width: 75px;">
                <?php
					$yearfr=date("Y");
                    for($i= 2010; $i <= date("Y") + 1; $i++){
                        $ya=$yearfr == $i? " selected": "";
                        echo "<option value=\"$i\"{$ya}>$i</option>";	
                    }
                ?>
                </select>
            </div>
            <div style="clear: both"></div>
            <div style="float: left; width: 110px; margin-top: 10px;">&nbsp;</div>
            <div style="float: left; width: 150px; margin-top: 10px;">
                <input type="button" name="process" value="Process" class="button_add" />
            </div>
            <div style="clear: both"></div>
        </div>
    </div>
</div>
<?php
*/
?>
</form>
<script>
	$(document).ready(function(e) {
        $("input[name='export']").click(function(){
			$("#markme").fadeIn("slow");
			$("#modalme").fadeIn("slow");
		});
		
        $("input[name='process']").click(function(){
			var periode=$("select[name='yearfr']").val() + '-' + $("select[name='monthfr']").val();
			window.open('benefit.php?menu=tbpayothertranskexporta.php&action=download&files=excell&periode=' + periode, '_blank');
			closeMe();
		});
    });
	
	function closeMe(){
		$("#markme").fadeOut("slow");
		$("#modalme").fadeOut("slow");
	}
</script>
</body>
</html>
