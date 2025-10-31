
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	error_reporting(0);
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$valuemenu="tbpaylistmeala.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Meal Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	clearCOOKIES();	
	
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	/*if($_POST["Add"]){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=setEmployee.php");
	}*/
	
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
		
	if($_GET["action"]=="edit"){	
		$mealgrp=$_GET['id'];
		// echo "m2 ".$mealgrp."<br/>";exit;
	
		setMyCookies("mealgrp", $mealgrp);	
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayattendancea.php';</script>";
	
	}
	
	if($_POST["Add"]){
		
		clearCOOKIES();		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$gradeid=$_POST['gradeid'];
			$S_gr="select * from `tbpaygradea` WHERE `gradeid`='$gradeid'";
			$Q_gr=sql_query($S_gr);
			$D_gr=sql_fetch_array($Q_gr,1);
			$dt_periode = $_POST['year']."-".$_POST['month']."-".$_POST['day'];
			$salary=$_POST['salary'];
			$tview=$_POST['tview'];
			
			// echo "81 =>".$dt_periode.">=".$D_gr['datefr'] ."&&". $dt_periode."<=".$D_gr['datetl']."<br/>";
			// exit;
			
			if($tview<>"on"){
				if($dt_periode>=$D_gr['datefr'] && $dt_periode<=$D_gr['datetl']){
					for($i=1;$i<=$_POST['count'];$i++){
						$id=$_POST["empid".$i];
					
						if($_POST["chk".$i] == "on"){
							$S="SELECT * FROM `tbempprssalarya` where `empid`='$id' and `date`='$dt_periode'";
							// echo $S;
							// exit;
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,1);
								
							if($D){
								$hasil=sql_query("UPDATE `tbempprssalarya` SET `salaryold`='$shiftgrup', `salarynew`='".encrypt($salary)."', `status`='1', `gradeid`='".$gradeid."' where `empid`='$id' AND `date`='$dt_periode'");
								// echo " 102 => UPDATE `tbempprssalarya` SET `salaryold`='$shiftgrup', `salarynew`='".encrypt($salary)."', `status`='1', `gradeid`='".$gradeid."' where `empid`='$id' <br/>";
							}else{
								$hasil=sql_query("INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`, `date`, `status`, `gradeid`) VALUES ('$id', '".$D['salarynew']."', '".encrypt($salary)."', '$dt_periode', '1', '$gradeid')");
								// echo "105 => INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`, `date`, `status`, `gradeid`) VALUES ('$id', '".$D['salarynew']."', '".encrypt($salary)."', '$dt_periode', '1', '$gradeid') <br/>";
							 }
							
							
							if ($hasil){ 
								$yes++;						
								Log_User("Save", $hal, $id);
								echo "<script>
								parent.frames.document.getElementById('cboxClose').click();
								</script>";
							}else{
								$no++;
							}
						}else{
							echo "<script>
								parent.frames.document.getElementById('cboxClose').click();
								</script>";
						}
					}
				}else{
					echo "<script>
						alert('Periode out of range');
					</script>";
				}
			}else{
				for($i=1;$i<=$_POST['count'];$i++){
					$id=$_POST["empid".$i];
				
					if($_POST["chk".$i] == "on"){
						$hasil=sql_query("DELETE FROM `tbempprssalarya` WHERE `empid`='$id' and `gradeid`='".$gradeid."' and ((`date`>='".$D_gr['datefr']."' and `date`<='".$D_gr['datetl']."'))");
					
						if ($hasil){ 
							$yes++;						
							Log_User("Save", $hal, $id);
							echo "<script>
							parent.frames.document.getElementById('cboxClose').click();
							</script>";
						}else{
							$no++;
						}
					}else{
						// $hasil=sql_query("UPDATE `tbempinfa` SET `tunjangankendaraan`='' where `empid`='$id'");
						echo "<script>
							parent.frames.document.getElementById('cboxClose').click();
							</script>";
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
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("mealgrp");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Employee</title>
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
		"paging": false,
		initComplete: function () {
			this.api().columns().every( function () {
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
				
				column.data().unique().sort().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				} );
			} );
		}
	});
	
	$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
} );
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}
function checkAll(varObj, varCount){
		// alert(varCount);
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			// alert(box);
			if (box != null){
				document.getElementById(varObj+i).checked = true;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			if (box != null){		
				document.getElementById(varObj+i).checked = false;	
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}
	
	function rangeInput(){
		
		
		
		var ammount = document.getElementById("salary").value;
		var ammount2 = parseInt(ammount.replace(/,/gi,""));
		var rangefr = parseInt(document.getElementById("rangefr").value);
		var rangetl = parseInt(document.getElementById("rangetl").value);
		// alert(ammount2);
		if(ammount2 > rangetl){
			document.getElementById("salary").value=rangefr;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Employee List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=setEmployeeGrade.php&page=1">
	<?php
		$S_grade="SELECT * FROM `tbpaygradea` WHERE `gradeid`='".$_GET['id']."'";
		$Q_grade=sql_query($S_grade);
		$D_grade=sql_fetch_array($Q_grade,1);
		$dtStart=$D_grade['datefr'];
		$dtEnd=$D_grade['datetl'];
		$rangefr=$D_grade['ammountfr'];
		$rangetl=$D_grade['ammountl'];
		$salNow=$D_grade['ammountfr'];
		
		if($_GET['view']<>"on"){
	?>
	<table>
		<tr>
				<td><strong>Range</strong></td>
				<td><?php echo $rangefr;?> - <?php echo $rangetl;?></td>
				<input style="display:none" type="text" value="<?php echo $rangefr;?>" id="rangefr" name="rangefr"/>
				<input style="display:none" type="text" value="<?php echo $rangetl;?>" id="rangetl" name="rangetl"/>
			</tr>
			<tr>
				<td>
					<strong>Amount : &nbsp; &nbsp; &nbsp;</strong>
				</td>
				<td>
					<input name="salary" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 200px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" /><br /><br />
				</td>
			</tr>
		<tr>
				<Td>
					<strong>Periode : &nbsp; &nbsp; &nbsp;</strong>  
				</td>
				<td>
					<select name="day" id="day">
						<?php
							list($a,$b,$c)=explode("-",$date);
							for($i=1; $i <= 31; $i++){
								$ya=($i==$c)? " selected" : "";
								echo "<option value=\"".sprintf('%02d',$i)."\"{$ya}>".sprintf('%02d',$i)."</option>";
							}
						?>
					</select>
					<select name="month" id="month" onChange="changeDay();">
						<?php
							$ARR=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", 
									   "Oktober", "November", "Desember");
							for($i=1; $i <= 12; $i++){
								$ya=($i==$b)? " selected" : "";
								
								echo "<option value=\"".sprintf('%02d',$i)."\"{$ya}>".$ARR[$i]."</option>";
							}
						?>
					</select>
					<select name="year" id="year">
						<?php
							for($i=substr($dtStart,0,4);$i<=substr($dtEnd,0,4);$i++){
						?>
								<option value="<?php echo $i;?>"><?php echo $i;?></option>
						<?php
							}
						?>
						
					</select>
					<!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="year" id="year" maxlength="4" size="4" value="<?php echo date("Y");?>" readonly />-->
				</td>
		</tr>	
	</table>
	<?php
		}
	?>
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Empid</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Divisi</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
						<input type="text" name="tview" value="<?php echo $_GET['view'];?>" style="display:none;"/>
						<?php
						
						
						if($_GET['view']=="on"){
							// $query="SELECT  `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid` where (`empactive`='Active') and (`gradeid`='".$_GET['id']."') AND ((`date`>='$dtStart' and `date`<='$dtEnd')) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC";
							$query="SELECT  `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid` where (`empactive`='Active') and (`gradeid`='".$_GET['id']."') AND ((`date`>='$dtStart' and `date`<='$dtEnd')) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC";
						}else{
							// $query="SELECT `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid`  where (`empactive`='Active') and (`gradeid`<>'".$_GET['id']."' or `gradeid`='' or `gradeid` is null) AND ((`date`<='$dtEnd') or (`date`='') or (`date` is null)) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC ";
							$query="SELECT `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid`  where (`empactive`='Active') and (`gradeid`<>'".$_GET['id']."' or `gradeid`='' or `gradeid` is null) AND ((`date`<='$dtEnd') or (`date`='') or (`date` is null)) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC ";
						}
						// echo $query;
						$Q=sql_query($query);
						$i=0;
						// echo $query;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							
							if($_GET['view']=="on"){
								$DRRT['empid']="";
							}else{
							$QUERYRRT="SELECT  `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid` where `tbempinfa`.`empid`='".$D['empid']."' AND (`gradeid`='".$_GET['id']."') AND ((`date`>='$dtStart' and `date`<='$dtEnd')) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC";
							// echo $QUERYRRT;
							$QRRT=sql_query($QUERYRRT);
							$DRRT=sql_fetch_array($QRRT,MYSQLI_ASSOC);
							}
							
							/*if($_GET['view']=="on"){
								$S2="SELECT * FROM `tbempprssalarya` where `empid`='".$D['empid']."' AND (`date`>='$dtStart' and `date`<='$dtEnd') AND `gradeid`='".$_GET['id']."'";
							}else{
								$S2="SELECT * FROM `tbempprssalarya` where `empid`='".$D['empid']."' AND (`date`>='$dtStart' and `date`<='$dtEnd') AND `gradeid`<>'".$_GET['id']."'";
							}*/
							
							if($DRRT['empid']==""){
							// echo "406 =>".$DRRT['empid']."<br/>";
							$Q2=sql_query($S2);
							$D2=sql_fetch_array($Q2,1);
							// if($D2){
							
						?>
								<input type="text" style="display:none;" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>"/>
								<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<?php
										if($D['tunjangankendaraan']==$_GET['id']){
											$ya="checked='checked'";
										}else{
											$ya="";
										}
										
										if($_GET['view']=="on"){
											$ya="";
										}
										?>
											<input <?php echo $ya;?> type="checkbox" name="chk<?php echo $i;?>" id="chk<?php echo $i;?>"/>
										
										
									</td>
									<td  style="<?php echo $padding.';'.$border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="174" align="Left" style="<?php echo $border4;?>">
										<?php echo $D['firstname']." ".$D['midname']." ".$D['lastname'];?>
									</td>
									<td width="181" align="center" style="<?php echo $border1;?>">
										<?php echo $D['divisionid'];?>
									</td>
									<td width="204" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['deptid'];
										?>
									</td>
									<td width="204" align="center" style="<?php echo $border1;?>">
										<?php
											echo $D['empcatid'];
										?>
									</td>
									
								</tr>
							<?php
							// }
						}
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="text" style="display:none" name="count" value="<?php echo $i;?>"/>
					<input type="text" style="display:none" value="<?php echo $_GET['id'];?>" name="gradeid"/>
				</table>
			</td>
		</tr>
	</table>
	
	<?php
	// if($_GET['view']=="on"){
		
	// }else{
	?>
		<table>
			<tr>
				<td>
					<?PHP
					if($_GET['view']=="on"){
						$val_but="Unset";
					}else{
						$val_but="Set";
					}
					?>
					<input type="submit" name="Add" id="Add" value="<?php echo $val_but;?>" onClick="#" class="button_Add">
				</td>
				<td>
					<div onClick="checkAll('chk', '<?php echo $i;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
						<img src='image/check.jpg' width='15' align='top' />
					</div>	
					Check All
				</td>
				<td>
					<div onClick="uncheckAll('chk', '<?php echo $i;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
						<img src='image/uncheck.gif' width='14' align='top' />
					</div>
					Uncheck All
				</td>
			</tr>
		</table>
	<?php
	// }
	?>
	
	

</form>
</body>
</html>
