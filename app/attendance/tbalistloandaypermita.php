<?php
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";

	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	require_once 'PHPWord.php';
	
	getSystem();
	// echo "11 masuk sini <br/>";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	$valuemenu="tbalistloandaypermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Hutang Hari";
	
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
		header("location:".$uri."?menu=tbaloandaypermita.php");
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaloandaypermita.php");
		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
		
	} else if($_POST["import"]){	
		import();
		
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
				$id=$txtContent[$i];
				$query="SELECT * FROM `tbaloandaypermita` WHERE `id`='$id'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
										
				if($r['id']<>""){

					$query2="SELECT * FROM `tbapayloandaypermita` WHERE `id_hutang`='$id'";
					$mysql2=sql_query($query2);
					$num2=sql_num_rows($mysql2);
					
					if($num>0){
						//baru dihapus						
						$hasil=sql_query("delete from `tbaloandaypermita` where `id`='$id'");
					}else{
						$hasil=false;							
					}
					
					if ($hasil){
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["date"]);
					}else{
						$no++;
					}
					
					if ($yes >=1){
						echo "<script type='text/javascript'>alert('Delete Process Success');</script>";
					}elseif ($no >=1){
						echo "<script type='text/javascript'>alert('Delete Fail! Any Transaction in Bayar Hari');</script>";
					}
				
				}else{
					echo "<script type='text/javascript'>alert('Delete Fail! ');</script>";
				}
			}

		}else{
			$msgErr="You don't have access to delete data..";	
		}		
	}
		
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Hutang Cuti</title>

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
	// alert(varObj);
	// alert(document.getElementById("active_p(2)").checked);
	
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
<p class="title_top_content">Hutang Hari List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistloandaypermita.php&&action=change" enctype="multipart/form-data">
<?php 
if ($arrmenuwrt[$fndmenu]=="c"){
?>
<div class="quest">
	
	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
</div>
<br />
<?php 
	}
?>

	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Number</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="80" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>date</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
					<?php
																		
						$query="SELECT * FROM `tbaloandaypermita`";
						
						// echo $query; 
						
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							
							$S_emp="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
							$Q_emp=sql_query($S_emp);
							$D_emp=sql_fetch_array($Q_emp,MYSQLI_ASSOC);
							$FULLNAME=$D_emp['firstname']." ".$D_emp['midname']." ".$D_emp['lastname'];
							$NIK=$D_emp['userid'];
							//if((array_search($D['empid'],$ATT)) || (strtolower(getMyCookies("keico_username"))=="admin")){
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php
										//kalau login admin selalu muncul ceklisnya
										if (strtolower(getMyCookies("keico_username"))=="admin"){ ?>
									<input type="checkbox" name="chk<?php echo $i;?>"  id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
									<?php
										}else{
											if($D['approved']=="c" && $D['approved2']=="c"){	
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";									
											}elseif($D['approved']=="" && $D['approved2']==""){
												?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
										<?php
											}elseif($D['approved']=='c' && $D['approved2']==''){
												if ($type_app="1"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
													<?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app2="1"){?>
													<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['id'];?>"/>
													<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['id'];?>" style="display:none;"/>
											<?php }else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
											}
										}
									?>
									<a href="?menu=tbaloandaypermita.php&action=edit&id=<?php echo $D['id'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td align="center" style="<?php echo $padding.';'.$border4;?>">
									<?php echo $i;?>
									<input type="hidden" name="id<?php echo $i;?>" value="<?php echo $D['id'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="80" align="center" style="<?php echo $border4;?>">
									<?php echo $NIK;?>
								</td>
								<td width="200" align="center" style="<?php echo $border1;?>">
									<?php
										echo $FULLNAME;
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border1;?>">
									<?php
										echo date("Y M d",strtotime($D['date']));
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										if($D['status']=="1"){
											echo "Sudah Dibayar";
										}else{
											echo "Belum Dibayar";
										}
									?>
								</td>
							</tr>
					<?php
							//}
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
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbaloandaypermita.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbaloandaypermita.php'" class="button_delete">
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
		if(($APPROVE==1) || (strtolower(getMyCookies("keico_username")))){
	?>
	<!--<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other">	
	<input type="submit" name="Reject" id="Reject" value="Reject" class="button_other">	
	<input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">-->	
	<?php
		}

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

		<?php 
			$ACCESS=getAccess();
			if(strtolower($ACCESS["useraccess"]) == "admin"){ ?>
		
			<!--<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Leave From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
					</td>
					</tr>
			</table>-->
			
		<?php } ?>

</form>
</body>
</html>
