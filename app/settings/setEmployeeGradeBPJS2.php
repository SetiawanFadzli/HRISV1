
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbemplistgradebpjs.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="BPJS Grade";
	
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
			$S_gr="select * from `tbempgradebpjs` WHERE `gradeid`='$gradeid'";
			$Q_gr=sql_query($S_gr);
			$D_gr=sql_fetch_array($Q_gr,1);
			$dt_periode = $_POST['year']."-".$_POST['month']."-01";
			$salary=$_POST['salary'];
			$tview=$_POST['tview'];
			
			if($_POST['mul_jht']=="on"){
				$mul_jht=$gradeid;
			}else{
				$mul_jht="";
			}
			
			if($_POST['mul_jp']=="on"){
				$mul_jp=$gradeid;
			}else{
				$mul_jp="";
			}
			
			if($_POST['mul_kes']=="on"){
				$mul_kes=$gradeid;
			}else{
				$mul_kes="";
			}
			
			$percent_jht=$_POST['percent_jht'];
			$percent_jp=$_POST['percent_jp'];
			$percent_kes=$_POST['percent_kes'];
			
			// echo "81 =>".$dt_periode.">=".$D_gr['datefr'] ."&&". $dt_periode."<=".$D_gr['datetl']."<br/>";
			// exit;
			
			if($tview<>"on"){
				for($i=1;$i<=$_POST['count'];$i++){
					$id=$_POST["empid".$i];
				
					if($_POST["chk".$i] == "on"){
						$S="SELECT * FROM `tbempgradebpjs_detail` where `empid`='$id' and `monthyear`='$dt_periode'";
						$Q=sql_query($S);
						$D=sql_fetch_array($Q,1);
							
						if($D){
							if($_POST['mul_jht']=="on"){
								$mul_jht_up=$gradeid;
							}else{
								$mul_jht_up=$D['mul_bpjstk_jht'];
							}
							
							if($_POST['mul_jp']=="on"){
								$mul_jp_up=$gradeid;
							}else{
								$mul_jp_up=$D['mul_bpjstk_jp'];
							}
							
							if($_POST['mul_kes']=="on"){
								$mul_kes_up=$gradeid;
							}else{
								$mul_kes_up=$D['mul_bpjstk_jp'];
							}
							$hasil=sql_query("UPDATE `tbempgradebpjs_detail` SET `bpjstk_jht`='$percent_jht', `mul_bpjstk_jht`='$mul_jht_up', `bpjstk_jp`='$percent_jp', `mul_bpjstk_jp`='$mul_jp_up', `bpjs_kes`='".$percent_kes."' , `mul_bpjs_kes`='$mul_kes_up' where `empid`='$id' AND `monthyear`='$dt_periode'");
						}else{
							$hasil=sql_query("INSERT INTO `tbempgradebpjs_detail` (`monthyear`, `empid`, `bpjstk_jht`, `mul_bpjstk_jht`, `bpjstk_jp`, `mul_bpjstk_jp`, `bpjs_kes`, `mul_bpjs_kes`) VALUES ('$dt_periode', '".$id."', '".$percent_jht."', '$mul_jht', '$percent_jp', '$mul_jp', '$percent_kes', '$mul_kes')");
						 }
						
						// echo "103 =>".$hasil."<br/>";
						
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
		exit;		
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
<title>Employee -> BPJS</title>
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

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=setEmployeeGradeBPJS.php&page=1">
	<?php
		if($_GET['id']==""){
			$_GET['id']=$_POST['gradeid'];
		}
		$S_grade="SELECT * FROM `tbempgradebpjs` WHERE `gradeid`='".$_GET['id']."'";
		$Q_grade=sql_query($S_grade);
		$D_grade=sql_fetch_array($Q_grade,1);
		$dtStart=$D_grade['datefr'];
		$dtEnd=$D_grade['datetl'];
		$rangefr=$D_grade['ammountfr'];
		$rangetl=$D_grade['ammountl'];
		$salNow=$D_grade['ammountfr'];
		$gradename=$D_grade['gradename'];
		
		if($_GET['view']<>"on"){
	?>
	<table>
		<tr>
				<td><strong>Multiplier</strong></td>
				<td>
					<select onchange="myFRM.submit()" name="multip">
						<option></option>
						<option value="jht" <?php if($_POST['multip']=="jht"){echo "selected='selected'";}else{echo"";}?>>JHT</option>
						<option value="jp" <?php if($_POST['multip']=="jp"){echo "selected='selected'";}else{echo"";}?>>JP</option>
						<option value="kes" <?php if($_POST['multip']=="kes"){echo "selected='selected'";}else{echo"";}?>>Kes</option>
						
						
					</select>
					<?php echo $gradename;?>
				<!--<input type="checkbox" name="mul_jht"/>-JHT &nbsp;
				<input type="checkbox" name="mul_jp"/>-JP &nbsp;
				<input type="checkbox" name="mul_kes"/>-Kes-->
				</td>
				<input style="display:none" type="text" value="<?php echo $rangefr;?>" id="rangefr" name="rangefr"/>
				<input style="display:none" type="text" value="<?php echo $rangetl;?>" id="rangetl" name="rangetl"/>
				<input style="display:none" type="text" value="<?php echo $_GET['id'];?>" id="gradeid" name="gradeid"/>
			</tr>
			<tr>
				<td>
					<strong>Percent : &nbsp; &nbsp; &nbsp;</strong>
				</td>
				<td>
					<input name="percent_jht" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 30px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" />
					<!--<input name="percent_jht" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 30px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" />
					<strong>Percent JP : &nbsp; &nbsp; &nbsp;</strong>
					<input name="percent_jp" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 30px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" />
					<strong>Percent Kes : &nbsp; &nbsp; &nbsp;</strong>
					<input name="percent_kes" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 30px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" />-->
				</td>
			</tr>
		<tr>
				<Td>
					<strong>Periode : &nbsp; &nbsp; &nbsp;</strong>  
				</td>
				<td>
					<select name="month" id="month" onChange="myFRM.submit();">
						<option></option>
						
						<?php
							$ARR=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", 
									   "Oktober", "November", "Desember");
							for($i=1; $i <= 12; $i++){
								$b=sprintf('%02d',$_POST['month']);
								$ya=($i==$b)? " selected" : "";
								
								echo "<option value=\"".sprintf('%02d',$i)."\"{$ya}>".$ARR[$i]."</option>";
							}
						?>
					</select>
					<select name="year" id="year"  onChange="myFRM.submit();">
						<option></option>
						<?php
							for($i=substr($dtStart,0,4);$i<=substr($dtEnd,0,4);$i++){
								if($i==$_POST['year']){
									$ya="selected='selected'";
								}else{
									$ya="";
								}
						?>
								<option value="<?php echo $i;?>" <?php echo $ya;?>><?php echo $i;?></option>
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
							$query="SELECT  `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid` where (`gradeid`='".$_GET['id']."') AND ((`date`>='$dtStart' and `date`<='$dtEnd')) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC";
						}else{
							$query="SELECT `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`empcatid`, `tbempprssalarya`.`gradeid`, `tbempprssalarya`.`date` FROM `tbempinfa` LEFT JOIN `tbempprssalarya` ON `tbempinfa`.`empid`=`tbempprssalarya`.`empid`  where (`gradeid`<>'".$_GET['id']."' or `gradeid`='' or `gradeid` is null) AND ((`date`<='$dtEnd') or (`date`='') or (`date` is null)) GROUP BY `tbempinfa`.`empid` ORDER BY `tbempinfa`.`firstname` ASC ";
							
							
						}
						// echo $query;
						$Q=sql_query($query);
						$i=0;
						// echo $query;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							/*if($_GET['view']=="on"){
								$S2="SELECT * FROM `tbempprssalarya` where `empid`='".$D['empid']."' AND (`date`>='$dtStart' and `date`<='$dtEnd') AND `gradeid`='".$_GET['id']."'";
							}else{
								$S2="SELECT * FROM `tbempprssalarya` where `empid`='".$D['empid']."' AND (`date`>='$dtStart' and `date`<='$dtEnd') AND `gradeid`<>'".$_GET['id']."'";
							}*/
							$dt_periode = $_POST['year']."-".$_POST['month']."-01";
							$s_bpjs="SELECT * FROM `tbempgradebpjs_detail` WHERE `empid`='".$D['empid']."' AND `monthyear`='".$dt_periode."'";
							// echo $s_bpjs."<br/>";
							$q_bpjs=sql_query($s_bpjs);
							$d_bpjs=sql_fetch_array($q_bpjs,1);
							$MUNCUL="";
							if($_POST['multip']=="jht"){
								if($d_bpjs['mul_bpjstk_jht']<>"" && $d_bpjs['mul_bpjstk_jht']<>0){
									$MUNCUL=1;
								}
							}
							
							if($_POST['multip']=="jp"){
								if($d_bpjs['mul_bpjstk_jp']<>"" && $d_bpjs['mul_bpjstk_jp']<>0){
									$MUNCUL=1;
								}
							}
							
							if($_POST['multip']=="kes"){
								if($d_bpjs['mul_bpjs_kes']<>"" && $d_bpjs['mul_bpjs_kes']<>0){
									$MUNCUL=1;
								}
							}
							
							
							if($MUNCUL=="" && ($_POST['month'] && $_POST['year'])){
							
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
