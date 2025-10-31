<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_CekAccess.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	ini_set('memory_limit', '-1');
	
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbequipreqmeetingroomlsta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Equipment Request Meeting Room";
	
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
	
	
	
	// echo "230 =>".$datepicker."<br/>";
	
	if($_POST["Approve"]){		
        $action="approve";
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];		

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2")) || (getMyCookies("keico_username")<>"everyone")){//for admin user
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

            $app="c";
			$napp="u";
			$st="accept";
            
			$type_app=$_POST['type_app'];

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];
				// echo "120 =>".$id2."<br/>";
                if($_POST["chk".$i] == "on"){
					// echo "122=>".$id."---".$i."<br/>";
					
                    $query = "SELECT * FROM `tbaovertimea` WHERE `noletter` = '$id' ";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql, MYSQLI_ASSOC);
					$date=$r["startdate"];
					$success=false;
                    
					// echo "205 =>".$id2 ."!=". $username ."<br/>";
					getLockAtt($date);
					if($Lock==0){
						// if($keico_username == "everyone" && $id2 != $username){
						if(($keico_username=="admin") || (getMyCookies("keico_username")<>"everyone")){
							$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW(), `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
								$success=true;
						}else{
							if($type_app==1){ 
								$query = "UPDATE `tbaovertimea` SET `approved`='$app', `acc`='" . $fullname . "',
										`date_acc`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}else{
								$query = "UPDATE `tbaovertimea` SET `approved2`='$app', `acc2`='" . $fullname . "',
											`date_acc2`=NOW() WHERE `noletter`='$id' ";
								$success=true;
							}
						}
						
						$hasil=sql_query($query);
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$date." Cannot Delete, Attendance has been locked');</script>";
					}
					
                    if ($hasil && $success) {
                        $yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif ";
		
						$query="SELECT * FROM `tbnotihosta`";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$emailfrom = $r['emailfrom'];
						$host = $r['host'];
						$port = $r['port'];
						$password=decrypt($r['password']);
						$fromhost = $r['name'];
		
						$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						$companyname=strtoupper($r["companyname"]);
						$address=str_replace(",", "\r\n", $r["address1"]);
		
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: ".$action."<br/>";
						$messages .=$action." By     :  ".$fullname."<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						// sendEmail2();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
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
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["id_data".$i];
				
				if($_POST["chk".$i] == "on"){					
					$mysql=sql_query("select * from `tbequipreqmeetingroom` where `idx_data`='$id'");
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					
					
					/*if($Lock==0){
						if($r['approved']=="" && $r['approved2']==""){*/
							$hasil=sql_query("delete from `tbequipreqmeetingroom` where `idx_data`='$id'");
						/*}else{
							echo "<script type='text/javascript'>alert('Delete Fail! Data has been approved');</script>";
						}
					}else{
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$r['startdate']." Cannot Delete, Attendance has been locked');</script>";
					}*/
					
					//$hasil=sql_query("delete from `tbaovertimea` where `noletter`='$id'");
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["startdate"]);
						// update_history_sum_daily($r["empid"], $year, $r["startdate"]);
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
	}
	
	if(getMyCookies("token_sesi_ovt")=="true"){
		$hris_search=getMyCookies("tfindtas");
		clearMyCookies("token_sesi_ovt");
		
		$fstatus=getMyCookies("tfindtas_fstatus");
		$datepicker=getMyCookies("tfindtas_datepicker");
		$datepicker2=getMyCookies("tfindtas_datepicker2");
		
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();		
		header("location:".$uri."?menu=tbequipreqmeetingroom.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);		
		header("location:".$uri."?menu=tbaovertimea.php");
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		
	}else if ($_GET["action"] == "change"){
		$hris_search=$_POST['hris_search'];
		setMyCookies("tfindtas", $hris_search);
		$fstatus=$_POST['fostatus'];
		setMyCookies("tfindtas_fstatus",$fstatus);
		$datepicker=$_POST['datepicker'];
		setMyCookies("tfindtas_datepicker",$datepicker);
		$datepicker2=$_POST['datepicker2'];
		setMyCookies("tfindtas_datepicker2",$datepicker2);
	}else if ($_GET["action"] == "publish"){
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$id=$_POST["noletter".$i];
			$id2=$_POST["empid".$i];

			if($_POST["chk".$i] == "on"){
				$query = "UPDATE `tbaovertimea` SET `approved`='', `acc`='',
								`date_acc`='' WHERE `noletter`='$id' AND `empid`='$id2'";
			
				$hasil=sql_query($query);
			}
		}
    }else{
		$tfind=getMyCookies("tfindtas");
	}
	
	// if(empty($datepicker)) $datepicker=date("Y-m-d"); 
	// if(empty($datepicker2)) $datepicker2=date("Y-m-d"); 
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
	}
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Equipment -> Request Meeting Room</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link rel="stylesheet" href="common/style/responsive.dataTables.min.css">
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
			
			// $("#hris_search").attr("placeholder","<?php echo $hris_search;?>");
			$("#hris_search").val("<?php echo $hris_search;?>");
			$("#hris_search").trigger("keyup");
			
		} );
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>
<body>
	<p class="title_top_content">Request Meeting Room</p>
	<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbequipreqmeetingroomlsta.php&action=change&page=1">
		<?php 
		if ($arrmenuwrt[$fndmenu]=="c"){
		?>
			<div class="quest">
				Date :
					
				<input readonly="readonly" type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
				- &nbsp;<input readonly="readonly" type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
					
				<br /><br />
			</div>
		<?php 
		}
		?>	
		<div class="box-body table-responsive no-padding">    
			<table width="1100" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="1100" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="50" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="50" height="30" align="center" style="<?php echo $border1;?> display:none;">
										<strong>Idx Data</strong>
									</th>
									<th width="100" align="left" style="<?php echo $border1;?>">
										<strong>Request</strong>
									</th>
									<th width="90" align="center" style="<?php echo $border1;?>">
										<strong>Meeting Room</strong>
									</th>
									<th width="30" align="center" style="<?php echo $border1;?>">
										<strong>Date</strong>
									</th>

									<th width="30" align="center" style="<?php echo $border1;?>">
										<strong>Hour</strong>
									</th>
									
									<th width="100" align="center" style="<?php echo $border1;?>">
										<strong>Description</strong>
									</th>							
								</tr>
							</thead>
							<tbody>
								<?php
								// echo "451 ->".$_POST['datepicker']."<br/>";
								// echo "452 ->".$_POST['datepicker2']."<br/>";
								
								if($_POST['datepicker'] || $_POST['datepicker2']){
									$where= "and `datet` between '".$_POST['datepicker']."' and '".$_POST['datepicker2']."'";
								}									
								$query="SELECT a.idx_data,a.id_meetingroom,a.datet,a.starth,a.endh,a.descr,a.empid_req,a.status_rm,
								b.idx_data as dataem,b.name_room,b.descr_room FROM tbequipreqmeetingroom a inner join tbequipmeetingroom b where 
								a.id_meetingroom=b.idx_data ".$where." order by a.datet desc";
								// echo "453 =>".$query."<br/>";
								$Q=sql_query($query);
								
								while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){							
									$i++;		
									$empex=explode(",",$D['empid_req']);
									$empidxx="";
									
									for ($jj=0;$jj<=count($empex)-1;$jj++){
										$cekemp="select * from tbempinfa where empid='".$empex[$jj]."'";
										$Qe=sql_query($cekemp);
										$De=sql_fetch_array($Qe,MYSQLI_ASSOC);							
										
										if (($jj<=count($empex)-1) and $jj!=0)	{
											$empidxx.=", ";	
										}
										$empidxx.=$De['firstname']." ".$De['midname']." ".$De['lastname'];
									}
									$cek=intval(array_search(trim($D['empid']),$ATT));															
									?>
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td style="<?php echo $padding.";".$border4;?>">									
											<a href="?menu=tbequipreqmeetingroom.php&action=edit&id_data=<?php echo $D['idx_data'];?> ">
												<img src="image/edit.gif" width="20">
											</a>
											<input type="checkbox" name="chk<?php echo $i;?>"/>
										</td>
										<td  style="<?php echo $padding.';'.$border4;?> display:none;">
											<?php echo $D['id_data'];?>
											<input type="hidden" name="id_data<?php echo $i;?>" value="<?php echo $D['idx_data'];?>"/>
										</td>
										<td width="100" align="left" style="<?php echo $border4;?>">
											<?php echo $empidxx;?>
										</td>
										<td width="90" align="center" style="<?php echo $border4;?>">
											<?php echo $D['name_room'];?>
										</td>
										<td width="30" align="center" style="<?php echo $border1;?>">
											<?php echo date('d-M-Y',strtotime($D['datet']));?>
										</td>
										<td width="30" align="center" style="<?php echo $border1;?>">
											<?php echo date('H:i',strtotime($D['starth']))." To ".date('H:i',strtotime($D['endh']));?>
										</td>
										<td width="100" align="center" style="<?php echo $border1;?>">
											<?php echo $D['descr']; ?>
										</td>
									</tr>
								<?php
									// }
								}
								?>
							</tbody>
							<input type="hidden" name="num" value="<?php echo $i;?>"/>
							<input type="hidden" name="count" value="<?php echo $i;?>"/>
						</table>
					</td>
				</tr>
			</table>
		</div>
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroomlsta.php&&action=add'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbequipreqmeetingroomlsta.php'" class="button_delete">
	
	

<?php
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
