<?php
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";

	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	require_once 'PHPWord.php';
	
	ini_set('memory_limit', '-1');
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	$valuemenu="tbalistaddovepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu)); 
	$hal="Attendance Leave Permit";
	
	$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$q=sql_query($s);
	$d=sql_fetch_array($q, MYSQLI_ASSOC);
	$acesemp=$d['grpcompaccessa'];
	$acesmen=$d['grpmenuaccessa'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
	$keico_empid=getMyCookies("keico_empid");
	$fstatus=$_GET['ntf'];
	if ($fsatus=="") {
		$fstatus="Pending";
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		echo "<script language='javascript'>window.location='".$uri."?menu=tbaleavepermita.php';</script>";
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
			$sort="asc";//
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		header("location:".$uri."?menu=tbaaddovepermita.php");
	}
	
	if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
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
				$id	=	$txtContent[$i];
				
				// if($_POST["chk".$i] == "on"){	
					//cek data sebelumnya
					$approv=0;
								
					$S="delete from `tbaaddovertimea` where `id`='$id'";
					// echo $S."<br/>";
								
					$hasil=sql_query("delete from `tbaaddovertimea` where `id`='$id'");
					
					if ($hasil){
						//Proses pengembalian cuti
						
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["datet"]);
					}else{
						$no++;
					}
					echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
					
				// }
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}
	
	
	
	
	
	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
	
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Leave Permit List</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
    <script language="javascript">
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
		} );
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
	}
    </script>
</head>

<body>
<p class="title_top_content">Re Calculate Overtime List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistaddovepermita.php&&action=change" enctype="multipart/form-data">
	<table width="1000" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<!--<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Pre Cut Off</strong>
							</th>-->
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Cut Off</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Overtime</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Meal</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Transport</strong>
							</th>
							
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Descr</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						//CARI KARYAWAN YANG DI APPROVE
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval1`='".getMyCookies("keico_username")."'";
						$Q_APP=sql_query($S_APP);
						$ATT=array();
						$APPROVE=0;
						
						while($D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC)){
							$attendee=$D_APP['attendee'];
							$pecah_att=explode(",",$attendee);
							
							for($X=1;$X<=count($pecah_att);$X++){
								$ATT[$X]=trim($pecah_att[$X-1]);
							}
							$APPROVE=1;
							$type_app=1;
						}
						
						$S_APP="SELECT * FROM `hr_hrms_rider`.`tbsecapprovala` WHERE `approval2`='".getMyCookies("keico_username")."'";
						$Q_APP=sql_query($S_APP);
						while($D_APP=sql_fetch_array($Q_APP,MYSQLI_ASSOC)){
							$attendee=$D_APP['attendee'];
							$pecah_att=explode(",",$attendee);
							
							for($X=1;$X<=count($pecah_att);$X++){
								$ATT[$X]=trim($pecah_att[$X-1]);
							}
							$APPROVE=1;
							$type_app=2;
						}//
						
						if(strtolower(getMyCookies("keico_username")) != "everyone"){
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
						}// Pendifinisian variable pencarian	
						
						$FROM="`tbaleavea` INNER JOIN `tbempinfa` ON `tbaleavea`.`empid` = `tbempinfa`.`empid`";	
						
						$WHERE="(`tbaleavea`.`noletter` like '%$tfind%' or `tbaleavea`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
						$WHERE.="`tbaleavea`.`datet` like '%$tfind%' or `tbaleavea`.`during` like '%$tfind%')";

						if (strtolower($fstatus) == "approval"){
							$WHERE.=" AND (`tbaleavea`.`approved`='c' OR `tbaleavea`.`approved2`) ";
						}else if (strtolower($fstatus) == "pending"){
							$WHERE.=" AND  (`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` IS NULL OR `tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` IS NULL)";
						}else if (strtolower($fstatus) == "rejected"){
							$WHERE.=" AND (`tbaleavea`.`approved`='u' OR `tbaleavea`.`approved`='u')";
						}
						$WHERE.=" and ((`tbaleavea`.`datet` between '".$datepicker."' and '".$datepicker2."'))";
						// echo "acesmen =>".$acesmen."<br/>";
						
						if (strtolower(getMyCookies("keico_username")) != "everyone"){
							if(strtolower($acesmen)=="admin"){
								// if(!empty($WHERE))$WHERE.=" AND ";
								// $WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") )) ";	
								// $WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") )) ";	
								
								$APPROVE=1;
							}else{
								$userid=getMyCookies("keico_empid");

								$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
								if($r) $APPROVE = 1;

								
							}
						} else {
							
							// echo "masuk sini";
							$userid=getMyCookies("keico_empid");

							$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
							if($r) $APPROVE = 1;

							
						}
						
						if($order=="id") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`empid`";
						if($order=="name") $ORDER="`tbaleavea`.`datet` DESC, `tbempinfa`.`firstname`";
						if($order=="date") $ORDER="`tbaleavea`.`datet`";
						if($order=="during") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`during`";
						
						if(!empty($ORDER)){ 
							$ORDER=" ORDER BY ".$ORDER." ".$sort;
						}else{
							$ORDER=" ORDER BY `tbaleavea`.`empid` ASC, `tbaleavea`.`datet` DESC";
						}
						// akhir pendifinisian
						
						$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
						`tbaleavea`.`datet`, `tbaleavea`.`leaveid`,  `tbaleavea`.`during`, `tbempinfa`.`NIK`,
						SUBSTRING(tbaleavea.descr, INSTR(tbaleavea.descr, ',' ) +1 ) AS descr,
						 `tbaleavea`.`approved`, `tbaleavea`.`tgl_input`, `tbaleavea`.`acc`,  `tbaleavea`.`date_acc`,  
						 `tbaleavea`.`approved2`, `tbaleavea`.`acc2`,  `tbaleavea`.`date_acc2` FROM ".$FROM." WHERE ".$WHERE;
						
						// echo $query;
						$query="SELECT * FROM `tbaaddovertimea`";
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;

							// if((array_search($D['empid'],$ATT)) || (strtolower(getMyCookies("keico_username"))=="admin")){
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<!--<input type="checkbox" name="chk<?php echo $i;?>"/>
									<input type="text" name="noletter<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none"/>-->
									<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
									
									<a href="?menu=tbaaddovepermita.php&action=edit&id=<?php echo $D['id'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="80" align="center" style="<?php echo $border4;?>">
									<?php
										$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
										$Q_empid=sql_query($S_empid);
										$D_empid=sql_fetch_array($Q_empid,1);
										echo $D_empid['firstname']." ".$D_empid['midname']." ".$D['lastname'];
									?>
								</td>
								<!--<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php
										echo date("d-M-Y",strtotime($D['predatefr']))." To ".date("d-M-Y",strtotime($D['predatetl']));
									?>
								</td>-->
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php
										echo date("d-M-Y",strtotime($D['datefr']))." To ".date("d-M-Y",strtotime($D['datetl']));
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['ot'];
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['meal'];
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['transport'];
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['descr'];
									?>
								</td>
							</tr>
					<?php
							// }
						}
					?>
					</tbody>
					<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistaddovepermita.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistaddovepermita.php'" class="button_delete">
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
		</tr>
	</table>
	<?php
	/*	if(($APPROVE==1) || (strtolower(getMyCookies("keico_username")))){
	?>
	<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other">	
	<input type="submit" name="Reject" id="Reject" value="Reject" class="button_other">	
	<input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">	
	<?php
		}*/

	if($msgErr != ""){
?>

    <style>
        .close{
            position: absolute;
            top: 18px;
            left: 95%;
            border-radius: 50%;
            -moz-border-radius: 50%;
            -webkit-border-radius: 50%;
            -khtml-border-radius: 50%;
            border: 1px solid #e3e3e3;
            padding: 2px 7px 3px;
            font-size: 16px;
            font-family: arial;
            background: #e5e5e5;
            color: #fff;
        }

        .close:hover{
            background: #c3c3c3;
            color: #fff;
            cursor: pointer;
        }

        .boxErr{
            resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
        }

        .boxMark{
            display: block;
            opacity: 0.75;
            height: 100%;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background: #fff;
        }

        .boxDialog{
            display: block;
            height: 350px;
            width: 700px;
            position: absolute;
            top: 50px;
            left: 20%;
            background: #fff;
            border: 2px double #e3e3e3;
            box-shadow: 7px 7px 4px #888888;
            -moz-box-shadow: 7px 7px 4px #888888;
            -webkit-box-shadow: 7px 7px 4px #888888;
            -khtml-box-shadow: 7px 7px 4px #888888;
            border-radius: 10px;
            -moz-border-radius: 10px;
            -webkit-border-radius: 10px;
            -khtml-border-radius: 10px;
            padding: 5px 20px;
        }
    </style>
    
    <script>
        $(document).ready(function(e) {
            $(".close, .boxMark").click(function(){
                closeMeDialog();
            });
        });

        function closeMeDialog(){
            $(".boxMark").fadeOut("slow");
            $(".boxDialog").fadeOut("slow");
        }
    </script>
<?php } ?>

		

</form>
</body>
</html>
