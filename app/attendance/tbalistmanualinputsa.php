<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Manual Input";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$dateend=date('Y-m-d',mktime(0,0,0,date('m'),date('d')-30,date('Y')));
	
	$fstatus=$_GET['ntf'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	clearMyCookies("dpid");
	clearMyCookies("datet_manual");
	clearMyCookies("timet_manual");
	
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
		
	if($_GET["action"] == "add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("empid", $_GET["id"]);
		setMyCookies("datet", $_GET["datet"]);
		setMyCookies("time", $_GET["time"]);
		setMyCookies("fk", $_GET["fk"]);
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
	}
	
	if($_POST["import"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
	
		$yes=0;
		$no=0;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		$FILES=explode(".", $path);
		$EXTENSION=strtolower($FILES[count($FILES)]);
	
		if (!empty($path) && $type=="application/vnd.ms-excel" && $toprocess < 6){
			$arr=array();
			$n=0;
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				$empid=$value[0];
				$dt=formatDate($value[2]);
				$tm=$value[3];
				$now=date("Y-m-d");
				$keico_username=getMyCookies('keico_username');
				
				$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt' AND `time`='$tm'"; 
				sql_query($query);
				
				sql_query("INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
						  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
						  `date_acc3`) VALUES ('$empid', '$dt', '$tm', '-1', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')");
			}
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			echo $msg;
		} 
	}
		
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
		
	if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datefr"];
		$datetl=$_POST["datetl"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
		
	}else if ($_GET["action"] == "change"){		
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datepicker"];
		$datetl=$_POST["datepicker2"];
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
	}else{
		$tfind=getMyCookies("tfindtas");
		$fstatus=getMyCookies("fstatus");
		$datefr=getMyCookies("datefr");
		$datetl=getMyCookies("datetl");
	}
	
	if($_POST["delete"]){
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				list($id,$datet,$time)=explode("^_^",$txtContent[$i]);
				/*$id=$_POST["empid".$i];
				$datet=$_POST['datet'.$i];
				$time=$_POST['time'.$i];*/
				
				// if($_POST["chk".$i] == "on"){
					$mysql=sql_query("select * from `tbarawdata` where `empid`='$id' and `datet` = '$datet' and `time` = '$time'");
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					
					//getLockAtt($r['datet']);
					$Lock=0;
					
					if($Lock==0){
						$query="delete from `tbarawdata` where `empid`='$id' and `datet` = '$datet' and `time` = '$time'";
						$hasil=sql_query($query);
					}else{
						$hasil="";
						echo "<script type='text/javascript'>alert('Empid ".$r['empid']." Date ".$r['datet']." Cannot Delete, Attendance has been locked');</script>";
					}
					
					if ($hasil){ 
						if(trim($id)<>""){
							//histori smentara masukin ke tbahistoryleavea
							$query2="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$id', '$datet')";	
							//echo "200 ".$query."<br/>";exit;
							sql_query($query2);			
							//include "proses_daily_att.php";
						}	
						$hal="Delete Request Manual Input";
						
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
					}else{
						$no++;
					}
				// }
			}
			
			$page=1;
			$msgErr="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			include "proses_daily_att.php";
			
		}else{
			$msgErr="You don't have access to delete data..";	
		}			
	}
	
	
	function clearCOOKIES(){
		clearMyCookies("empid");
		clearMyCookies("datet");
		clearMyCookies("time");
		clearMyCookies("fk");
		clearMyCookies("status");
		setMyCookies("pagecookies", "1");
		setMyCookies("dataFor", "");
		setMyCookies("dataSet", "");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
		clearMyCookies("fstatus");
		clearMyCookies("datefr");
		clearMyCookies("datetl");
	}
	
	if(empty($datetl)):
		$dt1=date("Y-m");
		$datetl=$dt1 . "-" . date("t", strtotime($dt1));
	endif;
	
	if(empty($datefr)):		
		$datefr=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - 7, date("Y")));
	endif;
	
	// echo "294 =>".$datefr."<br/>";
	// echo "295 =>".$datetl."<br/>";
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Manual Input</title>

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
<p class="title_top_content">Manual Input List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistmanualinputsa.php&&action=change" enctype="multipart/form-data">
<?php 
if ($arrmenuwrt[$fndmenu]=="c"){
?>
<div class="quest">
	<!--Status : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
		<?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>-->
	Periode : 
	<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datefr;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" > &nbsp;
	- &nbsp;<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $datetl;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" onChange="myFRM.submit();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();">
</div>
<br />
<?php 
	}
?>

	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="20" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>UserID</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="80" align="center" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Time</strong>
							</th>
							<th width="20" align="center" style="<?php echo $border1;?>">
								<strong>FK</strong>
							</th>
							<th width="20" align="center" style="<?php echo $border1;?>">
								<strong>Update</strong>
							</th>
							<th width="20" align="center" style="<?php echo $border1;?>">
								<strong>User</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
						$FROM="`tbarawdata` INNER JOIN `tbempinfa` ON `tbarawdata`.`empid` = `tbempinfa`.`empid`";	
						
						$WHERE="(`tbarawdata`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
						$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
						$WHERE.="`tbarawdata`.`datet` like '%$tfind%' or `tbarawdata`.`time` like '%$tfind%')";
						
						// echo "419 =>".$fstatus."<br/>";
						
						if (strtolower($fstatus) == "approval"){
							$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND `tbarawdata`.`approved`='c'";
						}else if (strtolower($fstatus)== "pending"){
							if(isset($_GET["ntf"]))
								$WHERE="(`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` IS NULL)";
							else
								$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND (`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` IS NULL)";
						}else if (strtolower($fstatus)== "rejected"){
							$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND `tbarawdata`.`approved`='u'";
						}else{
							$WHERE.=" AND (`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}')";
						}
						
						if(strtolower($keico_username) == "everyone"){
							$WHERE.=" AND (`tbarawdata`.`empid` like '%$tfind%' OR $SQLNAME like '%$tfind%')";
						}

						if(strtolower($keico_username) !='everyone'){
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
							
							if(!empty($WHERE))$WHERE.=" AND ";
							$WHERE.="((".$division.") AND (".$dept."))";	
						}
						
						if(!empty($WHERE))$WHERE.=" AND ";
							$WHERE.="`nodeid` = '0000000'";
						
						if($order == "") $order=" `datet` DESC";
						// akhir pendifinisian
						
						$query="SELECT `tbempinfa`.`empid`, `tbarawdata`.`fk`, `tbempinfa`.`NIK`, 
						CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
						`tbarawdata`.`datet`, `tbarawdata`.`time`,`tbarawdata`.`updateid`,`tbarawdata`.`username` FROM ";
						$query.=$FROM." WHERE ".$WHERE;
						// echo $query;
						
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;

							// if((array_search($D['empid'],$ATT)) || (strtolower(getMyCookies("keico_username"))=="admin")){
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['time'];?>^_^<?php echo $D['fk'];?>"/>
									<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>^_^<?php echo $D['datet'];?>^_^<?php echo $D['time'];?>^_^<?php echo $D['fk'];?>" style="display:none;"/>
									<a href="?menu=tbamanualinputsa.php&action=edit&id=<?php echo $D['empid'];?>&&datet=<?php echo $D['datet'];?>&&time=<?php echo $D['time'];?>&&fk=<?php echo $D['fk'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['empid'];?>
									<input type="hidden" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
									<input type="hidden" name="datet<?php echo $i;?>" value="<?php echo $D['datet'];?>"/>
									<input type="hidden" name="time<?php echo $i;?>" value="<?php echo $D['time'];?>"/>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="200" align="left" style="<?php echo $border4;?>">
									<?php echo $D['fullname'];?>
								</td>
								<td width="80" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['datet'];
									?>
								</td>
								<td width="100" align="Center" style="<?php echo $border1;?>">
									<?php
										echo $D['time'];
									?>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['fk'];?>
								</td>
								<td width="100" align="center" style="<?php echo $border4;?>">
									<?php echo $D['updateid'];?>
								</td>
								<td width="100" align="left" style="<?php echo $border4;?>">
									<?php echo $D['username'];?>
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
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
				<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistmanualinputsa.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="delete" id="delete" value="delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistmanualinputsa.php'" class="button_delete">
			</td>
			<td>
				<div onClick="checkAll('active_p', '10000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '10000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
		</tr>
	</table>
	
	<?php
		if(($APPROVE==1) || (strtolower(getMyCookies("keico_username")))){
	?>
	<!--<input type="submit" name="Approve" id="Approve" value="Approve"  class="button_other">-->	
	<!--<input type="submit" name="Reject" id="Reject" value="Reject" class="button_other">-->	
	<!--<input type="submit" name="Pending" id="Pending" value="Pending" class="button_other">-->	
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
			
			if($_POST['download']){
				header("location:common/bin/Manual Input.xls");
				
			}
			//if(strtolower($ACCESS["useraccess"]) == "admin"){ ?>
		
			<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Manual Input From MS. Excel</strong>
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
						<input type="submit" name="download" id="download" class="button_delete" value="Download Example Format" />
						<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
					</td>
					</tr>
			</table>
			
		<?php //} ?>

</form>
</body>
</html>
