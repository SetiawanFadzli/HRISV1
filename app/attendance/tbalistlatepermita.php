
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$valuemenu="tbalistlatepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	
	$hal="Attendance Late Permit";
	
	$fstatus=$_GET['ntf'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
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
		
		header("location:".$uri."?menu=tbalatepermita.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbalatepermita.php");
		
	}else if($_POST['Delete']){//if($_GET["action"]=="delete"){
		//clearCOOKIES();
		//echo "masuk"."<br/>";		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["noletter".$i];
				//echo "->76 =>".$_POST["noletter".$i]."<br/>";
				if($_POST["chk".$i] == "on"){	
				
					$mysql=sql_query("select * from `tbalatepermita` where `noletter`='$id'");
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					$empid=$r['empid'];
					$datepicker=$r['datet'];
					
					$hasil=sql_query("delete from `tbalatepermita` where `noletter`='$id'");
					
					if ($hasil){ 
							//histori smentara masukin ke tbahistoryleavea
							$query="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empid', '$datepicker')";	
							//echo "89 ".$query."<br/>";exit;
							sql_query($query);			
							include "proses_daily_att.php";

						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["datet"]);
						update_history_sum_daily($r["empid"], $year, $r["datet"]);
					}else{
						$no++;
					}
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
		setMyCookies("tfindtas", $_POST["tfind"]);
		
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
		
	}else if ($_GET["action"] == "publish"){
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$id=$_POST["noletter".$i];
			$id2=$_POST["empid".$i];

			if($_POST["chk".$i] == "on"){
				$query = "UPDATE `tbalatepermita` SET `approved`='', `acc`='',
								`date_acc`='' WHERE `noletter`='$id' AND `empid`='$id2'";
			
				$hasil=sql_query($query);
			}
		}
		
	}else if($_GET["action"] == "approved" || $_GET["action"] == "rejected"){
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action=$_GET["action"];
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];	

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
				$authorized = 1;

				$username=$keico_username;
			}else{
				 $userid=getMyCookies("keico_empid");
				$query="SELECT `firstname`, `midname`, `lastname` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if($r) $authorized = 1;

				$username=$userid;

				if($authorized == 0){
					$username=$keico_username;

					if ($fndmenu>0){
						if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				}
			} 
        } else {
            $authorized = 1;

            $username=$keico_username;
        }

        $fullname=getMyCookies("keico_name");

        if ($authorized == 1){
            $yes=0;
            $no=0;

            if($action == "approved"){
                $app="c";
                $napp="u";
                $st="accept";
            } else {
                $app="u";
                $napp="c";
                $st="reject";
            }

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];

                if($_POST["chk".$i] == "on"){
                    $query = "SELECT * FROM `tbalatepermita` WHERE `noletter` = '$id' AND `empid`='$id2'";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);

                    $date=$r["datet"];

                    $success=false;
                    if($keico_username == "everyone" && $id2 != $username){
						$query = "UPDATE `tbalatepermita` SET `approved`='$app', `acc`='" . $fullname . "',
								`date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

						$success=true;
                     } else if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbalatepermita` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbalatepermita` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW(), `approved2`='$app', `acc2`='".$fullname."', `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else {
                        $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                  fail. You don't have access to $action2 this data.<br />";
                    }

                    sql_query("UPDATE `tbnotiinboxa` set `status`='$st', `username`='$username', `update`=NOW() where `empid`='$id2' and `tglpengajuan`='$date'");

                    $hasil=sql_query($query);

                    if ($hasil && $success) {
                        $yes++;
						
                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.<br />";
                        }
                    }
                }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
    }else{
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Late Permit</title>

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
			
			$("#hris_search").val("<?php echo $hris_search;?>");
			$("#hris_search").trigger("keyup");
		} );
    function clickIMG(linkdirect){
        window.location=linkdirect;
    }
    </script>
</head>

<body>
<p class="title_top_content">Late Permit List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistlatepermita.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status :
<select name="fstatus" id="fstatus" onChange="myFRM.submit();">
  <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
</select>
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
								<strong>Letter Number</strong>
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
							<th width="172" align="center" style="<?php echo $border2;?>">
								<strong>Descr</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
					
					<?php
					
					$APPROVE=0;

					if (strtolower(getMyCookies("keico_username")) != "everyone"){
						$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
						$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
						$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
						$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
						$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
					}
					
					// Pendifinisian variable pencarian	
					$FROM="`tbalatepermita` INNER JOIN `tbempinfa` ON `tbalatepermita`.`empid` = `tbempinfa`.`empid`";	
					if(strtolower($keico_username) == "everyone"){
						$WHERE="((`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') or (`tbalatepermita`.`empid` like '".getMyCookies("keico_empid")."'))";
					}else{
						$WHERE="(`tbalatepermita`.`noletter` like '%$tfind%' or `tbalatepermita`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbalatepermita`.`datet` ";
						$WHERE.="like '%$tfind%' or `tbalatepermita`.`during` like '%$tfind%')";
					}

					if (strtolower($fstatus) == "approval"){
						$WHERE.=" AND (`tbalatepermita`.`approved`='c') ";
					}else if (strtolower($fstatus) == "pending"){
						$WHERE.=" AND (((`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` IS NULL)) OR 
								(`tbalatepermita`.`approved`='c') OR ((`tbalatepermita`.`approved`='' OR 
								`tbalatepermita`.`approved` IS NULL)))";
					}else if (strtolower($fstatus) == "rejected"){
						$WHERE.=" AND (`tbalatepermita`.`approved`='u')";
					}
					
					if (strtolower(getMyCookies("keico_username")) != "everyone" && $dept<>""){
						if(!empty($WHERE))$WHERE.=" AND ";
						$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept."))) ";	
						
						$APPROVE=1;
					} else {
						$userid=getMyCookies("keico_empid");
						
						$query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						if($r) $APPROVE = 1;

						$WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
					}// akhir pendifinisian
					
					if(getMyCookies("keico_empid")<>""){
						$WHERE.=" AND (`tbempinfa`.`empid`='".getMyCookies("keico_empid")."')";
					}
					
					$query="SELECT `tbalatepermita`.`noletter`, `tbempinfa`.`empid`,`tbempinfa`.`NIK`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, 
							' ', `tbempinfa`.`lastname`) AS fullname, `tbalatepermita`.`datet`, `tbalatepermita`.`during`,`tbalatepermita`.`descr`,
							CASE WHEN `tbalatepermita`.`revisi` = '1' THEN 'Yes' WHEN `tbalatepermita`.`revisi` = '0' THEN 'No' ELSE 'No' END AS `removed`
							FROM ".$FROM." WHERE ".$WHERE;
					
					//echo "440 ".$query."<br/>";
					$Q=sql_query($query);
					$i=0;
					while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
						$i++;
					?>
					<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<?php
										//kalau login admin selalu muncul ceklisnya
										if (strtolower(getMyCookies("keico_username"))=="admin"){ ?>
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<?php
										}else{
											if($D['approved']=="c" && $D['approved2']=="c"){	
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";									
											}elseif($D['approved']=="" && $D['approved2']==""){
												?>
													<input type="checkbox" name="chk<?php echo $i;?>"/><?php
											}elseif($D['approved']=='c' && $D['approved2']==''){
												if ($type_app="1"){ ?>
													<input type="checkbox" name="chk<?php echo $i;?>"/><?php
												}else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}elseif($D['approved']=='' && $D['approved2']=='c'){
												if ($type_app2="1"){?>
													<input type="checkbox" name="chk<?php echo $i;?>"/>
											<?php }else{
													echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
												}											
											}else{
												echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
											}
										}
									?>
									<a href="?menu=tbalatepermita.php&action=edit&id=<?php echo $D['noletter'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['noletter'];?>
									<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="80" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="200" align="LEFT" style="<?php echo $border1;?>">
									<?php
										echo $D['fullname'];
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php
										echo date("Y M d",strtotime($D['datet']));
									?>
								</td>
								<td width="200" align="left 	" style="<?php echo $border2;?>">
									<?php
										echo $D['descr'];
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
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php&&action=add'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php'" class="button_delete">
	
	<?php
	/*$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	
	$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, UserId, NIK,full name, date, Length, descr,removed");//
	$listview->print_list();*/

	if($msgErr != ""){//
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
<div class="boxMark"></div>
<div class="boxDialog">
	<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
    <div class="boxErr"><?php echo $msgErr; ?></div>
    <div class="close" style="">x</div>
</div>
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
