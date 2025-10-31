<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbequipmentlist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_POST['import']){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=getMyCookies('keico_username');
		import();
		// exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipmentlist.php");
	}
	
	$tfind=$_POST['tfind'];
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if($_POST['download']){
		
		header("location:common/bin/Import_Equipment.xls");
		exit;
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
	
	if($_POST['Export']){
		$txtContent=$_POST['txtContent'];
		
		if(trim($txtContent)==""){
			echo "<script type='text/javascript'>alert('No Data Selected! Please checklist 1 item');document.location.href='?menu=tbequipmentlist.php';</script>";
			exit;
		}
		
		if(!file_exists("empid_export_equip_".$keico_username.".txt")){
			$fh = fopen("empid_export_equip_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_export_equip_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		
		header("location:settings.php?menu=tbtequipmentlista_excel.php");
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipment.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("toolid", $_GET["id"]);
		setMyCookies("toolname", $_GET["toolname"]);
		setMyCookies("condition", $_GET["condition"]);
		setMyCookies("category", $_GET["category"]);
		setMyCookies("company", $_GET["company"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipment.php'</script>";
	}else if($_POST["Delete"]){
		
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
				$id=$txtContent[$i];
				$toolname=$_POST['toolname'.$i];
				$condition=$_POST['condition'.$i];
				$category=$_POST['category'.$i];
				$company=$_POST['companyid'.$i];
				
				sql_query("DELETE FROM `tbtstnka` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtplata` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtasuransia` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtpemakaia` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtkira` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtattacha` WHERE `toolid`='$id'");
				sql_query("DELETE FROM `tbtservicea` WHERE `toolid`='$id'");
				
				$hasil=sql_query("delete from `tbequipment` where `toolid`='$id'");
				
				if ($hasil){ 
					$yes++;						
					Log_User("Delete", $hal, $id);	
				}else{
					$no++;
				}
				
			}
			$yesnotif=$yes-1;
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yesnotif records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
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
		//$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("toolid");
		clearMyCookies("toolname");
		clearMyCookies("company");
		clearMyCookies("condition");
		clearMyCookies("category");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Equipment -> List Equipment</title>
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
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				
				if (box == false) {
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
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
		/*const foo = { bar: undefined };
		for (i = 1; i <= varCount; i++) {
			if($("#"+ varObj + "(" + i + ")").is(":checked")){
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
			}
			/*var box = document.getElementById(varObj + "(" + i + ")");
			
			if (box.checked) {
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
			}
		}*/
	}	
</script>
</head>

<body>
<p class="title_top_content">List of Equipment</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmentlist.php&page=1"  enctype="multipart/form-data">
	<table width="700" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="700" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="20" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="10" align="center" style="<?php echo $border1;?>">
								<strong>ToolID</strong>
							</th>
							<th width="590" align="center" style="<?php echo $border1;?>">
								<strong>Tipe</strong>
							</th>
							<th width="590" align="center" style="<?php echo $border1;?>">
								<strong>Equipment Name</strong>
							</th>
							<th width="590" align="center" style="<?php echo $border1;?>">
								<strong>Owner</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Description</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Year Production</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Age of the Vehicle</strong>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
							// Pendifinisian variable pencarian	
							$FROM="`tbequipment`";	
							$WHERE="`tbequipment`.`toolid` like '%$tfind%' or `tbequipment`.`toolname` like '%$tfind%' or `tbequipment`.`condition` ";
							$WHERE.="like '%$tfind%' or `tbequipment`.`category` like '%$tfind%' or `tbequipment`.`companyid` like '%$tfind%'";
							$WHERE.=" ORDER BY `tbequipment`.`toolid`";
							// akhir pendifinisian
							
							$query="select `toolid`, `tipe`, `toolname`, `storepurc`, `category`, `descr`,`waranty` from ".$FROM." where ".$WHERE;
							$Q=sql_query($query);
							
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$i++;
						?>
								<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<input type="checkbox" name="chk<?php echo $i;?>" class="ckbox" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['toolid'];?>"/>
										<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['toolid'];?>" style="display:none;"/>
										<a href="?menu=tbequipmentlist.php&action=edit&id=<?php echo $D['toolid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="10" align="center" style="<?php echo $border4;?>">
										<?php echo $D['toolid'];?>
									</td>
									<td width="590" align="left" style="<?php echo $border4;?>">
										<?php echo $D['tipe'];?>
									</td>
									<td width="590" align="left" style="<?php echo $border4;?>">
										<?php echo $D['toolname'];?>
									</td>
									<td width="100" align="left" style="<?php echo $border4;?>">
										<?php echo $D['storepurc'];?>
									</td>
									<td width="100" align="left" style="<?php echo $border4;?>">
										<?php echo $D['category'];?>
									</td>
									<td width="500" align="left" style="<?php echo $border4;?>">
										<?php echo $D['descr'];?>
									</td>
									<td width="500" align="center" style="<?php echo $border4;?>">
										<?php 											
											$thnv=$D['waranty'];
											echo $thnv;
											?>
									</td>

									<td width="500" align="center" style="<?php echo $border4;?>">
										<?php 
											$nowd=date('Y');
											$thnv=$D['waranty'];
											$umurv=$nowd-$thnv;
											echo $umurv." year ";
											?>
									</td>
								</tr>
							<?php
							}
							?>
						<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
					<tfoot>
						<tr bgcolor="#F3F3F3">
							<th width="20" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="10" align="center" style="<?php echo $border1;?>">
								<strong>ToolID</strong>
							</th>
							<th width="590" align="center" style="<?php echo $border1;?>">
								<strong>Equipment Name</strong>
							</th>
							<th width="590" align="center" style="<?php echo $border1;?>">
								<strong>Owner</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Description</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Year Production</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border1;?>">
								<strong>Age of the Vehicle</strong>
							</th>
						</tr>
					</tfoot>
				</table>
			</td>
		</tr>
	</table>
	<table>
		<tr>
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
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbequipmentlist.php&&action=add'">	
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbequipmentlist.php'" class="button_delete">
			</td>
			<td>
			<!--<a target="_blank" href="settings.php?menu=tbtequipmentlista_excel.php&&toolid=<?php echo $toolid;?>">Export to Excel</a>-->
			<input type="submit" name="Export" style="float:left;" id="Export" value="Export" onClick="window.location='<?php echo $uri; ?>?menu=tbequipmentlist.php'" class="button_other">
		</td>
		</tr>
	</table>
	<br><br>
	<table width="65%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<tr>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Import Data Equipment From MS. Excel</strong>
			</td>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
			</td>
		</tr>
		<tr > 
			<td width="30%" height="60" valign="center">
				<input style="width:400px" type="file" name="files" id="files" >
			</td>					
			<td width="30%" height="60" valign="center">
				<input type="submit" name="import" id="import" class="button_add" value="import" />
				<input type="submit" name="download" id="download" class="button_add" value="download import format" />
				<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
			</td>
			</tr>
	</table>
</form>
</body>
</html>


<?php
function import(){
	global $path;global $type;global $date; global $user; global $company; global $keico_username;
	
	if (!empty($path) || $type=="application/vnd.ms-excel"){
			
			$n=0;
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(0);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=17;$j++){						
					switch ($j) {
						case 0: //Kategori
							$category=strtolower($value[$j]);
							break;
						case 1://Tool Name
							$toolname=$value[$j];
							break;
						case 2:	//Jenis
							$jenis=strtolower($value[$j]);
							
							if(strtolower(rtrim($jenis)=="end user")){
								$jenis="endUser";
								
							}
							
							if(strtolower(rtrim($jenis))=="inventaris"){
								$jenis="operational";
							}
							
							if(strtolower(rtrim($jenis))=="operational"){
								$jenis="operational";
							}
							
							if(strtolower(rtrim($jenis))=="operasional"){
								$jenis="operational";
							}
							break;
						case 3:	//Deskripsi
							$descr=$value[$j];
							break;									
						case 4: //nama_pemilik
							$nama_pemilik=$value[$j];
							break;									
						case 5:	//alamat pemilik
							$alamat_pemilik=$value[$j];
							break;									
						case 6:		// find Position
							$tahun_pembuatan=$value[$j];
							break;																					
						case 7: //Hire Date
							$nomor_mesin=$value[$j];
							break;	
						case 8:		// find employee status
							$nomor_polisi=$value[$j];
							break;									
						case 9:	// find employee category
							$tanggal_kir=formatDate($value[$j]);
							break;	
						case 10: //group shift
							$nomor_rangka=$value[$j];
							break;
						case 11: //Scedule
							$tanggal_stnk=formatDate($value[$j]);
							break;
						case 12: //Annual Leave								
							$bpkb_disimpan=$value[$j];
							break;
						case 13: //leave credit
							$merk=$value[$j];
							break;
						case 14: //leave max
							$warna=$value[$j];
							break;
						case 15:	// NPWP  
							$model=$value[$j];
							break;
						
						case 16: //  Return Back
							$harus_dikembalikan=$value[$j];
							break;	
						
						case 17: //  Tipe
							$tipe=$value[$j];
							break;						
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolname<>""){
					$S_cektool="SELECT * FROM `tbequipment` WHERE `toolname`='$toolname'";
					$Q_cektool=sql_query($S_cektool);
					$D_cektool=sql_fetch_array($Q_cektool,1);
					
					if($D_cektool){
						$sqlquery="UPDATE `tbequipment` SET  `ownership`='$jenis', `location`='$location',`condition`='$condition',`category`='$category',`resources`='$resources',`periodeofuse`='$periodeofuse',`periodeunit`='$periodeunit',`companyid`='$companyid'";
						$sqlquery.=",`positionid`='$positionid',`divisionid`='$divisionid',`deptid`='$deptid',`titleid`='$titleid',`empid`='$empid',`name`='$name',`username`='$username',`dated`='$dated',";
						$sqlquery.="`imagedir`='$file_content',`descr`='$descr',`storepurc`='$nama_pemilik',`addresspurc`='$alamat_pemilik',`pricepurc`='$merk',`waranty`='$tahun_pembuatan',";
						$sqlquery.="`colorEquip`='$warna',`model`='$model',`modelnum`='$modelnum',`serialnum`='$serialnum',`barcodenum`='$barcodenum',`empcatid`='$empcatid',`platenumber`='$nomor_mesin',`bpkb`='$nomor_rangka',`stnk`='$nomor_polisi',`date_stnk`='$tanggal_stnk',`kir`='$kir',`date_kir`='$tanggal_kir',`returnback`='$harus_dikembalikan',`jenis_asuransi`='$jenis_asuransi',`nama_asuransi`='$nama_asuransi',`bpkb_disimpan`='$bpkb_disimpan', `tipe`='$tipe' WHERE `toolname`='$toolname'";
					}else{
						$sqlquery="INSERT INTO `tbequipment`(`toolname`, `ownership`, ";
						$sqlquery.="`location`, `condition`, `category`, `resources`, `periodeofuse`, `periodeunit`, `companyid`, ";
						$sqlquery.="`positionid`, `divisionid`, `deptid`, `titleid`, `empid`, `name`, `username`, `dated`, ";
						$sqlquery.="`imagedir`, `descr`, `storepurc`, `addresspurc`, `pricepurc`, `waranty`, ";
						$sqlquery.="`colorEquip`, `model`, `modelnum`, `serialnum`, `barcodenum`,  `empcatid`, `platenumber`, `bpkb`,`stnk`, `date_stnk`, `kir`, `date_kir`, `returnback`, `jenis_asuransi`,`nama_asuransi`,`bpkb_disimpan`, `tipe`) ";
						$sqlquery.=" VALUES ('$toolname', '$jenis', ";
						$sqlquery.="'$location', '$condition', '$category', '$resources', '$periodeofuse', '$periodeunit', '$companyid', ";
						$sqlquery.="'$positionid', '$divisionid', '$deptid', '$titleid', '$empid', '$name', '$username', '$dated', ";
						$sqlquery.="'$file_content', '$descr', '$nama_pemilik', '$alamat_pemilik', '$merk', '$tahun_pembuatan', ";
						$sqlquery.="'$warna', '$model', '$modelnum', '$serialnum', '$barcodenum',  '$empcatid','$nomor_mesin','$nomor_rangka', '$nomor_polisi', '$tanggal_stnk', '$kir', '$tanggal_kir', '$harus_dikembalikan', '$jenis_asuransi', '$nama_asuransi', '$bpkb_disimpan', '$tipe')";
					}
					
					$hasil_equipment=sql_query($sqlquery);
					
					if($hasil_equipment){
						$yes_equipment++;
					}
				}
				// exit;
			}//end for
			
			$n=0;
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(1);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=2;$j++){						
					switch ($j) {
						case 0: //Kategori
							$toolname=$value[$j];
							$S_cari_tool="SELECT * FROM `tbequipment` WHERE `toolname` = '$toolname'";
							$Q_cari_tool=sql_query($S_cari_tool);
							$D_cari_tool=sql_fetch_array($Q_cari_tool,1);
							$toolid=$D_cari_tool['toolid'];
							break;
						case 1://Tool Name
							$nik=trim($value[$j]);
							$S_infa="SELECT * FROM `tbempinfa` WHERE `NIK`='$nik'";
							$Q_infa=sql_query($S_infa);
							$D_infa=sql_fetch_array($Q_infa,1);
							$empid=$D_infa['empid'];
							$divisionid=$D_infa['divisionid'];
							$deptid=$D_infa['deptid'];
							$positionid=$D_infa['positionid'];
							$empcatid=$D_infa['empcatid'];
							
							break;
						case 2:	//Jenis
							$tanggal_pemakaian=formatDate($value[$j]);
							break;
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolid<>"" && $empid<>""){
					$S_pemakai="SELECT * FROM `tbtpemakaia` WHERE `toolid`='$toolid' and `date_pemakai`='$tanggal_pemakaian'";
					$Q_pemakai=sql_query($S_pemakai);
					$D_pemakai=sql_fetch_array($Q_pemakai,1);
					
					if($D_pemakai){
						$sqlquery="UPDATE `tbtpemakaia` SET `empid`='$empid',`divisionid`='$divisionid',`deptid`='$deptid',`positionid`='$positionid',`category`='$empcatid' WHERE `toolid`='$toolid' and `date_pemakai`='$tanggal_pemakaian'";
					}else{
						$sqlquery="INSERT INTO `tbtpemakaia`(`toolid`, `empid`, ";
						$sqlquery.="`divisionid`, `deptid`, `positionid`, `category`, `date_pemakai`, `updated`, `username`) ";
						$sqlquery.=" VALUES ('$toolid', '$empid', ";
						$sqlquery.="'$divisionid', '$deptid', '$positionid', '$empcatid', '$tanggal_pemakaian', '".date("Y-m-d H:i:s")."', '$keico_username')";
					}
					// echo $sqlquery."<br/>";
					$hasil_pemakai=sql_query($sqlquery);
					if($hasil_pemakai){
						$yes_pemakai++;
					}
				}
			}//end for
			
			$n=0;
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(2);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=3;$j++){						
					switch ($j) {
						case 0: //Kategori
							$toolname=rtrim($value[$j]);
							$S_cari_tool="SELECT * FROM `tbequipment` WHERE `toolname` = '$toolname'";
							$Q_cari_tool=sql_query($S_cari_tool);
							$D_cari_tool=sql_fetch_array($Q_cari_tool,1);
							$toolid=$D_cari_tool['toolid'];
							break;
						case 1://Tool Name
							$perpanjangan=$value[$j];
							break;
						case 2:	//Jenis
							$tahun_perpanjangan=$value[$j];
							break;
						case 3:	//Jenis
							$tanggal_perpanjangan=formatDate($value[$j]);
							break;
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolid<>""){
					$S_stnk="SELECT * FROM `tbtstnka` WHERE `toolid`='$toolid' and `date_stnk`='$tanggal_perpanjangan'";
					$Q_stnk=sql_query($S_stnk);
					$D_stnk=sql_fetch_array($Q_stnk,1);
					
					if($D_stnk){
						$sqlquery="UPDATE `tbtstnka` SET `no_stnk`='$perpanjangan',`year`='$tahun_perpanjangan',`username`='$keico_username',`updated`='".date("Y-m-d H:i:s")."' WHERE `toolid`='$toolid' and `date_stnk`='$tanggal_perpanjangan'";
					}else{
						$sqlquery="INSERT INTO `tbtstnka`(`no_stnk`, `year`, ";
						$sqlquery.="`date_stnk`, `toolid`, `username`, `updated`) ";
						$sqlquery.=" VALUES ('$perpanjangan', '$tahun_perpanjangan', ";
						$sqlquery.="'$tanggal_perpanjangan', '$toolid', '$keico_username', '".date("Y-m-d H:i:s")."')";
					}
					$hasil_stnk=sql_query($sqlquery);
					
					if($hasil_stnk){
						$yes_stnk++;
					}
				}
			}//end for
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(3);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=4;$j++){						
					switch ($j) {
						case 0: //Kategori
							$toolname=$value[$j];
							$S_cari_tool="SELECT * FROM `tbequipment` WHERE `toolname` = '$toolname'";
							$Q_cari_tool=sql_query($S_cari_tool);
							$D_cari_tool=sql_fetch_array($Q_cari_tool,1);
							$toolid=$D_cari_tool['toolid'];
							break;
						case 1://Jenis Asuransi
							$jenis_asuransi=$value[$j];
							
							if(strtolower(rtrim($jenis_asuransi))=="all risk"){
								$jenis_asuransi=="allrisk";
							}
							break;
						case 2:	//Jenis
							$nomor_asuransi=$value[$j];
							break;
						case 3:	//Jenis
							$tanggal_asuransi=formatDate($value[$j]);
							break;
						case 4:	//Jenis
							$nama_asuransi=$value[$j];
							break;
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolid<>""){
					$S_asuransi="SELECT * FROM `tbtasuransia` WHERE `toolid`='$toolid' AND `date_asuransi`='$tanggal_asuransi'";
					$Q_asuransi=sql_query($S_asuransi);
					$D_asuransi=sql_fetch_array($Q_asuransi,1);
					
					if($D_asuransi){
						$sqlquery="UPDATE `tbtasuransia` SET `$jenis_asuransi`='$jenis_asuransi',`no_asuransi`='$nomor_asuransi',`nama_asuransi`='$nama_asuransi',`username`='$keico_username',`updated`='".date("Y-m-d H:i:s")."' WHERE `toolid`='$toolid' AND `date_asuransi`='$tanggal_asuransi'";
					}else{
						$sqlquery="INSERT INTO `tbtasuransia`(`toolid`, `jenis_asuransi`, ";
						$sqlquery.="`no_asuransi`, `date_asuransi`, `nama_asuransi`,`username`, `updated`) ";
						$sqlquery.=" VALUES ('$toolid', '$jenis_asuransi', ";
						$sqlquery.="'$nomor_asuransi', '$tanggal_asuransi', '$nama_asuransi','$keico_username', '".date("Y-m-d H:i:s")."')";
					}
					$hasil_asuransi=sql_query($sqlquery);
					
					if($hasil_asuransi){
						$yes_asuransi++;
					}
				}
			}//end for
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(4);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=8;$j++){						
					switch ($j) {
						case 0: //Kategori
							$toolname=$value[$j];
							$S_cari_tool="SELECT * FROM `tbequipment` WHERE `toolname` = '$toolname'";
							$Q_cari_tool=sql_query($S_cari_tool);
							$D_cari_tool=sql_fetch_array($Q_cari_tool,1);
							$toolid=$D_cari_tool['toolid'];
							break;
						case 1://Jenis Asuransi
							$tanggal_service=formatDate($value[$j]);
							break;
						case 2:	//Jenis
							$tempat_service=$value[$j];
							break;
						case 3:	//Jenis
							$kilometer=$value[$j];
							break;
						case 4:	//Nama pekerjaan
							$nama_pekerjaan=rtrim($value[$j]);
							break;	
						case 5:	//Jenis
							$nama_komponent=rtrim($value[$j]);
							break;
						case 6:	//Jenis
							$harga_satuan=$value[$j];
							break;
						case 7:	//Jenis
							$jumlah=$value[$j];
							break;
						case 8:	//Jenis
							$total=$value[$j];
							break;
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolid<>"" && $tanggal_service<>"" && $tanggal_service<>"0000-00-00"){
					$S_service="SELECT * FROM `tbtservicea` WHERE `toolid`='$toolid' AND `tanggal_service`='$tanggal_service'";
					$Q_service=sql_query($S_service);
					$D_service=sql_fetch_array($Q_service,1);
					// echo "DELETE FROM `tbtservicea` WHERE `tanggal_service`='$tanggal_service' and `tempat_service`='$tempat_service' and `toolid`='$toolid' and `kilometer`='$kilometer' and `descr`='$nama_komponent' and `nama_pekerjaan`='$nama_pekerjaan'";
					// exit;
					sql_query("DELETE FROM `tbtservicea` WHERE `tanggal_service`='$tanggal_service' and `tempat_service`='$tempat_service' and `toolid`='$toolid' and `kilometer`='$kilometer' and `descr`='$nama_komponent' and `nama_pekerjaan`='$nama_pekerjaan'");	
					// if($D_service){
						// $sqlquery="UPDATE `tbtservicea` SET `descr`='$nama_komponent',`updated`='$keico_username',`kilometer`='$kilometer',`harga_satuan`='$harga_satuan',`jumlah`='$jumlah',`total`='$total' WHERE `toolid`='$toolid' AND `tanggal_service`='$tanggal_service' and `tempat_service`='$tempat_service'";
					// }else{
						$sqlquery="INSERT INTO `tbtservicea` (`toolid`,`tanggal_service`,`tempat_service`,`descr`,`updated`,`username`,`kilometer`,`harga_satuan`,`jumlah`,`total`,`nama_pekerjaan`) VALUES('$toolid','$tanggal_service','$tempat_service','$nama_komponent','".date("Y-m-d")."','$keico_username','$kilometer','$harga_satuan','$jumlah','$total','$nama_pekerjaan')";
					// }	
					// echo $sqlquery."<br/>";
					$hasil_service=sql_query($sqlquery);
					
					if($hasil_service){
						$yes_service++;
					}
				}
			}//end for
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getSheet(5);
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				for ($j=0;$j<=3;$j++){						
					switch ($j) {
						case 0: //Kategori
							$toolname=$value[$j];
							$S_cari_tool="SELECT * FROM `tbequipment` WHERE `toolname` = '$toolname'";
							$Q_cari_tool=sql_query($S_cari_tool);
							$D_cari_tool=sql_fetch_array($Q_cari_tool,1);
							$toolid=$D_cari_tool['toolid'];
							break;
						case 1://Jenis Asuransi
							$tahun_perpanjangan=$value[$j];
							break;
						case 2:	//Jenis
							$tanggal_perpanjangan=formatDate($value[$j]);
							break;
						case 3:	//Jenis
							$perpanjangan=$value[$j];
							break;
						default: 
							break;									
					}
				}							

				$msg="";
				
				if($toolid<>""){
					$S_kir="SELECT * FROM `tbtkira` WHERE `toolid`='$toolid' AND `date_kir`='$tanggal_perpanjangan'";
					$Q_kir=sql_query($S_kir);
					$D_kir=sql_fetch_array($Q_kir,1);
					
					if($D_kir){
						$sqlquery="UPDATE `tbtkira` SET `no_kir`='$perpanjangan',`year`='$tahun_perpanjangan',`username`='$keico_username',`updated`='".date("Y-m-d H:i:s")."' WHERE `toolid`='$toolid' AND `date_kir`='$tanggal_perpanjangan'";
					}else{
						$sqlquery="INSERT INTO `tbtkira` (`no_kir`,`year`,`date_kir`,`toolid`,`username`,`updated`) VALUES('$perpanjangan','$tahun_perpanjangan','$tanggal_perpanjangan','$toolid','$keico_username','".date("Y-m-d H:i:s")."')";
					}
					
					
					$hasil_kir=sql_query($sqlquery);
					
					if($hasil_kir){
						$yes_kir++;
					}
				}
			}//end for
		}
		echo "<label style='color:red'>";
		echo "Equipment Success :".$yes_equipment."<br/>";
		echo "Pemakai Success :".$yes_pemakai."<br/>";
		echo "STNK Success :".$yes_stnk."<br/>";
		echo "Asuransi Success :".$yes_asuransi."<br/>";
		echo "Service Success :".$yes_service."<br/>";
		echo "KIR Success :".$yes_kir."<br/>";
		echo "</label>";
}

function formatDate($value){
		if($value<>"" && $value<>"0000-00-00" && $value<>"0" && $value<>"-"){
			$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
			return $value;
		}
	}
?>
