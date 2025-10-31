<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbequipmentlist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipmentlist.php"); 
		exit;
	}
	
	$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' AND `activestatus`='active'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$user=$row["grpcompaccessa"];
	$query="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$user' AND `active`='c' ORDER BY `sectionstatus` ASC";
	$mysql=sql_query($query);
	
	while($row=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		if(strtolower($row["sectionstatus"]) == strtolower($sectionstatus)){
			$n=0;
			$sectionstatus=$row["sectionstatus"];
		}		
		$n++;
		$ORG=strtolower($row["sectionstatus"]);
		$idORG=$row["sectionid"].",".$row["sectionname"];
		$arrORG[$ORG][$n]=$idORG;
	}
	
	
	$toolid=getMyCookies("toolid");
	
	if($_POST["save"] || $_GET["action"] == "change"){
		$toolid=$_POST['toolid'];
		$toolname=$_POST['toolname'];
		$typeofitem=$_POST['typeofitem'];
		$ownership=$_POST['ownership'];
		$location=$_POST['location'];
		$condition=$_POST['condition'];
		$category=$_POST['category'];
		$resources=$_POST['resources'];
		$periodeofuse=$_POST['periodeofuse'];
		$periodeunit=$_POST['periodeunit'];
		$companyid=$_POST['companyid'];
		$positionid=$_POST['positionid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$titleid=$_POST['titleid'];
		$username=$_POST['username'];
		$dated=$_POST['dated'];
		$imagedir=$_POST['imagedir'];
		$descr=$_POST['descr'];
		$descr=trim($descr);
		$storepurc=$_POST['storepurc'];
		$addresspurc=$_POST['addresspurc'];
		$pricepurc=$_POST['pricepurc'];
		$waranty=$_POST['waranty'];
		$colorEquip=$_POST['colorEquip'];
		$model=$_POST['model'];
		$modelnum=$_POST['modelnum'];
		$serialnum=$_POST['serialnum'];
		$barcodenum=$_POST['barcodenum'];
		$returnback=$_POST['returnback'];
		$platenumber=$_POST['platenumber'];
		$bpkb=$_POST['bpkb'];
		$stnk=$_POST['stnk'];
		$date_stnk=$_POST['date_stnk'];
		$kir=$_POST['kir'];
		$date_kir=$_POST['date_kir'];
		$empcatid=$_POST['empcatid'];
		$returned=$_POST['returned'];
		$jenis_asuransi=$_POST['jenis_asuransi'];
		$nama_asuransi=$_POST['nama_asuransi'];
		$date_asuransi=$_POST['date_asuransi'];
		//echo "72 =>".$_POST['divisionid']."<br/>";
		if ($_POST['save']) {
			save(); 
		}
		
	}else{
			
		if($toolid<>""){	
			$sqlquery="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid'";
			// echo "74=>".$sqlquery."<br/>";
			$Rquery=sql_query($sqlquery);
			
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
				// echo "135=>".$data['returnback']."<br/>";
				$toolid=$data['toolid'];
				$toolname=$data['toolname'];
				$typeofitem=$data['typeofitem'];
				$ownership=$data['ownership'];
				$location=$data['location'];
				$condition=$data['condition'];
				$category=$data['category'];
				$resources=$data['resources'];
				$periodeofuse=$data['periodeofuse'];
				$periodeunit=$data['periodeunit'];
				$companyid=$data['companyid'];
				$positionid=$data['positionid'];
				$divisionid=$data['divisionid'];
				$deptid=$data['deptid'];
				$titleid=$data['titleid'];
				$empid=$data['empid'];
				$name=$data['name'];
				$username=$data['username'];
				$dated=$data['dated'];
				$imagedir=$data['imagedir'];
				$descr=$data['descr'];
				$storepurc=$data['storepurc'];
				$addresspurc=$data['addresspurc'];
				$pricepurc=$data['pricepurc'];
				$waranty=$data['waranty'];
				$colorEquip=$data['colorEquip'];
				$model=$data['model'];
				$modelnum=$data['modelnum'];
				$serialnum=$data['serialnum'];
				$barcodenum=$data['barcodenum'];
				// $returnback=$data['returnback'];
				$img=$data['imagedir'];
				$platenumber=$data['platenumber'];
				$bpkb=$data['bpkb'];
				$stnk=$data['stnk'];
				$date_stnk=$data['date_stnk'];
				$kir=$data['kir'];
				$date_kir=$data['date_kir'];
				$empcatid=$data['empcatid'];
				// $returned=$data['returnback'];
				
				
				$jenis_asuransi=$data['jenis_asuransi'];
				$nama_asuransi=$data['nama_asuransi'];
				$date_asuransi=$data['date_asuransi'];
				$returned=$data['returnback'];
			}
			
		}
	}
	
	function save() {
		global $toolid; global $toolname; global $typeofitem; global $ownership; global $location; global $condition;
		global $category; global $resources; global $periodeofuse; global $periodeunit; global $companyid;
		global $positionid; global $divisionid; global $deptid; global $titleid; global $empid; global $name;
		global $username; global $dated; global $imagedir; global $descr;
		global $storepurc; global $addresspurc; global $pricepurc; global $waranty; global $colorEquip; global $model;
		global $modelnum; global $serialnum; global $barcodenum; global $arrmenuupd; global $fndmenu; global $arrmenuwrt;
		global $returnback; global $platenumber; global $bpkb; global $empcatid;global $stnk;global $date_stnk;
		global $kir;global $date_kir; global $returned;global $jenis_asuransi;
		global $nama_asuransi;global $date_asuransi;
		
		
		
		
		$date_kir=$_POST['date_kir'];

		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
		$destination="image/picture/employee/";
		$file_content="";
		$filesave=", ";
		
		if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				$new=$destination . $toolid . ".jpg";
				$temp=@move_uploaded_file($tmp_name, $new);
				
				if($temp){
					compress_image($new, 80);
				}
			}
		}else{
			$temp=true;	
		}
		
	  	if($temp){
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
			$id=getMyCookies("toolid");
			$access=1;
			
			if($id != $toolid){
				$query="select count(*) as ttl from `tbequipment` where `toolid` = '$toolid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
				
				if($r["ttl"] > 0){
					$msg="Employee ID has used by another employee..";
					echo "<script language='javascript'>alert('Employee ID has used by another employee..');</script>";
					$access=0;
				}
			}
			
			if ($access == 1){
				if (getMyCookies("toolid")!=""){ 
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
						
					if ($authorized==1){
						$sqlquery="UPDATE `tbequipment` SET  ";
						$sqlquery.="`toolid`='$toolid', `toolname`='$toolname', `typeofitem`='$typeofitem', `ownership`='$ownership', ";
						$sqlquery.="`location`='$location', `condition`='$condition', `category`='$category', `resources`='$resources', ";
						$sqlquery.="`periodeofuse`='$periodeofuse', `periodeunit`='$periodeunit', ";
						$sqlquery.="`companyid`='$companyid', `positionid`='$positionid', `divisionid`='$divisionid', ";
						$sqlquery.="`deptid`='$deptid', `titleid`='$titleid', `empid`='$empid', `name`='$name', ";
						$sqlquery.="`username`='$username', `dated`='$now'".$filesave."`descr`='$descr', ";
						$sqlquery.="`storepurc`='$storepurc', `addresspurc`='$addresspurc', `pricepurc`='$pricepurc', ";
						$sqlquery.="`waranty`='$waranty', `colorEquip`='$colorEquip', `model`='$model',";
						$sqlquery.="`modelnum`='$modelnum', `serialnum`='$serialnum', `barcodenum`='$barcodenum', `empcatid`='$empcatid', `platenumber`='$platenumber', `bpkb`='$bpkb', `returnback`='$returned', `jenis_asuransi`='$jenis_asuransi', `nama_asuransi`='$nama_asuransi',`date_asuransi`='$date_asuransi' WHERE `toolid`='$id'";
						//echo "update191 ".$sqlquery."<br/>";exit;
						$mysql=sql_query($sqlquery);
						
						if ($mysql){ 			
							echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbequipmentlist.php';</script>";
						}else{
							echo "<script language='javascript'>alert('Save process fail..');</script>";
							
							if(empty($msg)){
								$msg="Save process fail..";
							}
						}
						
						$aktif=1;
					}else{
						$msg="You don't have access to update data..";	
						echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
					}
				}else{
					if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
					if ($authorized==1){
						$sqlquery="INSERT INTO `tbequipment`(`toolid`, `toolname`, `typeofitem`, `ownership`, ";
						$sqlquery.="`location`, `condition`, `category`, `resources`, `periodeofuse`, `periodeunit`, `companyid`, ";
						$sqlquery.="`positionid`, `divisionid`, `deptid`, `titleid`, `empid`, `name`, `username`, `dated`, ";
						$sqlquery.="`imagedir`, `descr`, `storepurc`, `addresspurc`, `pricepurc`, `waranty`, ";
						$sqlquery.="`colorEquip`, `model`, `modelnum`, `serialnum`, `barcodenum`,  `empcatid`, `platenumber`, `bpkb`,`stnk`, `date_stnk`, `kir`, `date_kir`, `returnback`, `jenis_asuransi`,`nama_asuransi`,`date_asuransi`) ";
						$sqlquery.=" VALUES ('$toolid', '$toolname', '$typeofitem', '$ownership', ";
						$sqlquery.="'$location', '$condition', '$category', '$resources', '$periodeofuse', '$periodeunit', '$companyid', ";
						$sqlquery.="'$positionid', '$divisionid', '$deptid', '$titleid', '$empid', '$name', '$username', '$dated', ";
						$sqlquery.="'$file_content', '$descr', '$storepurc', '$addresspurc', '$pricepurc', '$waranty', ";
						$sqlquery.="'$colorEquip', '$model', '$modelnum', '$serialnum', '$barcodenum',  '$empcatid','$platenumber','$bpkb', '$stnk', '$date_stnk', '$kir', '$date_kir', '$returned', '$jenis_asuransi', '$nama_asuransi', '$date_asuransi')";
					
						// echo "252 =>".$sqlquery."<br/>";
						
						$mysql=sql_query($sqlquery);
						
						if ($mysql){ 			
							echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbequipmentlist.php';</script>";
						}else{
							echo "<script language='javascript'>alert('Save process fail..');</script>";
							if(empty($msg)){$msg="Save process fail..";}
						}//
						
						$aktif=0;
					}else{
						$msg="You don't have access to write data..";	
						echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
					}
				}
			}			
		}else{
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		}
	}
	
?>
<html>
<head>
<title>Employee -> Master Employee</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript" type="text/javascript">
$(function() {
		if(document.getElementById("category").value=="Vehicle"){
			$(".bpkb").css("display","");
			$(".stnk").css("display","");
			$(".kir").css("display","");
			$(".platnomor").css("display","");
			$(".asuransi").css("display","");
			$(".date_asuransi").css("display","");

		}else{	
			$(".bpkb").css("display","none");
			$(".stnk").css("display","none");
			$(".kir").css("display","none");
			$(".platnomor").css("display","none");
			$(".asuransi").css("display","none");
			$(".date_asuransi").css("display","none");
		}
		// $(".bpkb").hide("display","none");
	$( "#datepicker" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
		
			$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
			$( "#datepicker2" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
		
			$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
			$( "#datepicker3" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
		
			$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
	
	$('#myTable2').DataTable({
			"paging": false,
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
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
	
});
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}

var s5_taf_parent = window.location;
function popup_print() {
window.print('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipment.php','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}

$("img#imgUpload").click(function(){
	// alert('Tes');
	// $("input#image").click();
});

$("input#image").change(function(){
	var formData=new FormData($('#frmTable')[0]);
	var inputs = $("input[type=file]");
	files = [];
	
	for (var i = 0; i < inputs.length; i++){
		files.push(inputs.eq(i).prop("files")[0]);
	}
	
	formData.append("image", files);
	
	$.ajax({
		url: "common/function/uploadImg.php?action=upload&id=employee",
		type: "POST",
		data: formData,
		success: function(data){
			$("img#img").attr("src", data);
			$("input#logoImg").val(data);
		},
		contentType: false,
		processData: false
	});
});

function showFind(){
	// alert('Tes');
	document.getElementById("container").style.visibility="hidden";	
	document.getElementById("srcEMP").style.visibility="visible";
	// document.getElementById("srcEMP").setAttribute("style","display:block");
	var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
	var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
}

function showDefault(){
	document.getElementById("container").style.visibility="visible";	
	document.getElementById("srcEMP").style.visibility="visible";	
	var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
	var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
}

function showUpload(){
	$("div#uploadImg").css("display", "block");
}
		
function hideUpload(){
	$("div#uploadImg").css("display", "none");
}

function viewList2(){
	document.getElementById("controlFrm2").style.visibility="visible";
	$("#controlFrm2").show("slow");	
	document.getElementById("trecord").value="1";
}

function hideList2(){
	$("#controlFrm2").hide("slow");	
}

function veh_display(){
	if(document.getElementById("category").value=="Vehicle"){
		$(".bpkb").css("display","");
		$(".stnk").css("display","");
		$(".kir").css("display","");
		$(".platnomor").css("display","");
		$(".asuransi").css("display","");
		$(".date_asuransi").css("display","");
	}else{
		$(".bpkb").css("display","none");
		$(".stnk").css("display","none");
		$(".kir").css("display","none");
		$(".platnomor").css("display","none");
		$(".asuransi").css("display","none");
		$(".date_asuransi").css("display","none");
	}
}

function tes2(A){
		var count = document.getElementById('count').value;
		var superemp= document.getElementById('superemp'+A).value;
		var superemail= document.getElementById('superemail'+A).value;
		//var superposition = document.getElementById('superposition' + A).value;
		// alert(superemp);
		document.getElementById('empid').value=superemp;
		document.getElementById('name').value=superemail;
		
		
		// document.getElementById('nextspvnmkpi_name').value=superemail;
		// document.getElementById('nextspvposkpi').value=superposition;
		hideList2();
	}
	
</script>
<style>
	.component_form{
		border:1px solid #CCC;
		width:850px; 
		overflow:auto;
	}
	
	.separator{
		clear:both;
		height:10px;
	}
	
	.primary_input{
		color:#F00000;
	}
	.select{
		min-width: 155px;	
	}
	#markUpload{
		position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
	}
	
	#markUpload2{
		position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
	}
	
	#imgUpload{
		position: absolute; left: 40px; top: 80px; cursor: pointer;
	}
	
	#imgUpload2{
		position: absolute; left: 40px; top: 80px; cursor: pointer;
	}
</style>
</head>
    
<body>
<p class="title_top_content">Equipment</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipment.php&action=change" name="frmTable" enctype="multipart/form-data">
	<div  id="container">
		<div class="component_form">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="4" class="title_in_box1">Equipment Information</td>
				</tr>
				<tr>
					<td width="148" height="25" style="display:none">
						<strong>Equipment ID</strong>
					</td>
					<td width="269" style="display:none">
						<input name="toolid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="toolid" onKeyPress="return NotSpace(event)" value="<?php echo $toolid; ?>" size="20" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
					<td height="25">
						<strong>Nama Barang</strong>
					</td>
					<td>
						<input name="toolname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="toolname" value="<?php echo $toolname; ?>" size="34"/>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr>
					<td width="148" height="25" style="display:none">
						<strong>Type of item</strong>
					</td>
					<td style="display:none">
						<select name="typeofitem" id="typeofitem">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequiptype`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($typeofitem))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
					</td>
					<td height="25">
						<strong>Kepemilikan</strong>
					</td>
					<td>
						<select name="ownership" id="ownership">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipownership`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($ownership))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr style="display:none">
					<td height="25" style="display:none">
						<strong>Location</strong>
					</td>
					<td >
						<select name="location" id="location">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequiplocation`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($location))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
					<td height="25">
						<strong>Condition</strong>
					</td>
					<td>
						<select name="condition" id="condition">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipcond`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($condition))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr>
					<td height="25">
						<strong>Kategori</strong>
					</td>
					<td>
						
						<?php
						if(getMyCookies("toolid")<>""){
						?>
							<input type="text" readonly="readonly" name="category" value="<?php echo $category;?>"/>
						<?php
						}else{
						?>
					
						<select name="category" id="category" onChange="veh_display()">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipcategory`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($category))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<?php
						}
						?>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
					
				</tr>
				<tr>
					<td height="25"><strong>Bahan Bakar</strong>
					</td>
					<td>
						<select name="resources" id="resources">
							<option value=""></option>
							<?php 
								$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipresource`";
								$Rquery=sql_query($sqlquery);
								
								while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
									$ya=(strtolower($data['descr'])==strtolower($resources))?"selected":"";
									echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
								} 
							?>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr>
					<td><strong>Description</strong></td>
					<td height="27">
						<textarea name="descr" id="descr" onKeyPress="return NotCharSpecial(event)" style="text-align:left; background:#FFF;" cols="50px" rows="10px"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?> >
							<?php echo $descr; ?>
						</textarea>
					</td>
				</tr>
			</table>
		</div>
  
 	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2" >
			<tr>
				<td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box1">Equipment Details Information</td>
			</tr>
			<tr>
				<td width="152" height="27">
					<strong>Toko Pembelian</strong>
				</td>
				<td>
					<input name="storepurc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="storepurc"  value="<?php echo $storepurc; ?>" size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> />
				</td>
				<td>
					<strong>Warna</strong>
				</td>
				<td width="217">
					<input name="colorEquip" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="colorEquip"  value="<?php echo $colorEquip; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Alamat Pembelian</strong>
				</td>
				<td>
					<input name="addresspurc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="addresspurc"  value="<?php echo $addresspurc; ?>" size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?>/>
				</td>
				<td>
					<strong>Model</strong>
				</td>
				<td width="217">
					<input name="model" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="model"  value="<?php echo $model; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Harga</strong>
				</td>
				<td width="282">
					<input name="pricepurc" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="pricepurc"  value="<?php echo $pricepurc; ?>" size="34" maxlength="42"/>
				</td>
				<td width="170">
					<strong>Nomor Model</strong>
				</td>
				<td width="217">
					<input name="modelnum" type="text"  id="modelnum"  value="<?php echo $modelnum; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Garansi</strong>
				</td>
				<td width="282">
					<input name="waranty" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="waranty"  value="<?php echo $waranty; ?>" size="34" maxlength="42"/>
				</td>
				<td>
					<strong>Nomor Serial</strong>
				</td>
				<td width="217">
					<input name="serialnum" type="text" id="serialnum"  value="<?php echo $serialnum; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td class="platnomor">
					<strong>Plat Nomor</strong>
				</td>
				<td width="217" class="platnomor">
					<input name="platenumber" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="platenumber"  value="<?php echo $platenumber; ?>" size="34" maxlength="42"/>
				</td>
				<td class="bpkb">
					<strong>Nomor BPKB</strong>
				</td>
				<td width="217" class="bpkb">
					<input name="bpkb" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="barcodenum" value="<?php echo $bpkb; ?>" size="34"/>
				</td>
			</tr>
			<tr class="stnk">
				<td>
					<strong>Nomor STNK</strong>
				</td>
				<td width="217">
					<input name="stnk" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="barcodenum" value="<?php echo $stnk; ?>" size="34"/>
				</td>
				<td>
					<strong>Tanggal STNK</strong>
				</td>
				<td width="217">
					<input name="date_stnk" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker"  value="<?php echo $date_stnk; ?>" size="29" maxlength="42"/>
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				</td>
			</tr>
			<tr class="kir">
				<td>
					<strong>Nomor KIR</strong>
				</td>
				<td width="217">
					<input name="kir" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="barcodenum" value="<?php echo $kir; ?>" size="34"/>
				</td>
				<td>
					<strong>Tanggal KIR</strong>
				</td>
				<td width="217">
					<input name="date_kir" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker2"  value="<?php echo $date_kir; ?>" size="29" maxlength="42"/>
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				</td>
			</tr>
			<tr class="asuransi">
				<td>
					<strong>Jenis Asuransi</strong>
				</td>
				<td width="217">
					<input name="jenis_asuransi" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="barcodenum" value="<?php echo $jenis_asuransi; ?>" size="34"/>
				</td>
				<td>
					<strong>Nama Asuransi</strong>
				</td>
				<td width="217">
					<input name="nama_asuransi" type="text" onkeyup='CleanSpecialChar(this.value,this);'  value="<?php echo $nama_asuransi; ?>" size="29" maxlength="42"/>
					
				</td>
			</tr>
			<tr>
				<td>
					<strong>Harus Dikembalikan</strong>
				</td>
				<td width="217">
					<input type="checkbox" name="returned" <?php if($returned=="on"){echo "checked='checked'";}?>/>
				</td>
				<td class="date_asuransi">
					<strong>Tanggal Berlaku Asuransi</strong>
				</td>
				<td class="date_asuransi" width="217">
					<input name="date_asuransi" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker3"  value="<?php echo $date_asuransi; ?>" size="29" maxlength="42"/>
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
				</td>
				
				
			</tr>
			
		</table>
	</div>
	
	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2" >
			<tr>
				<td bgcolor="#F3F3F3" height="20" colspan="6" class="title_in_box1">Default to</td>
			</tr>
			<tr>
				
				<td height="15"><strong>Division</strong></td>
				<td>
					<?php
						if(strtolower($keico_username) == "everyone"){
							list($ddid,$ddname)=explode(",",$deptid);
					?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ddname; ?>" style="width: 275px;" readonly>
							<input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
					<?php
						} else {
					?>
							<select name="divisionid" id="divisionid" onChange="frmTable.submit();">
								<option value="" >* </option>
								<?php 
									
									$sqlquery="SELECT * FROM `tbtdivisiona` ORDER BY divisionname";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
										$divName=$data['divisionname'];
										$divs=$data['divisionid'].','.$data['divisionname'];
										/*$ketemu=array_search($divName,$ArrDiv);
										if($ketemu){*/
											$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
											echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
										// }
									} 
								?>
							</select>
							
					<?php
						}
					?>
				</td>

				<td height="15"><strong>Department</strong></td>
				<td>
					<?php
						if(strtolower($keico_username) == "everyone"){
							list($dpid,$dpname)=explode(",",$deptid);
					?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $dpname; ?>" style="width: 275px;" readonly>
							<input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
					<?php
						} else {
					?>
							<select name="deptid" id="deptid" onChange="frmTable.submit();">
								<option value="">*</option>
								<?php 

									$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' ORDER BY deptname";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
										$deptName=$data['deptname'];
										$depts=$data['deptid'].','.$data['deptname'];
										$ono=array_search($deptName,$ArrDept);
										// if($ono){
											$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
											echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
										// }
									} 
								?>
							</select>
					<?php
						}
					?>
				</td>
			</tr>
			<tr>
				<td bgcolor="#F3F3F3" height="1" colspan="6" class="title_top_content"></td>
			</tr>
			<tr>
				<td height="27"><strong>Position</strong></td>
				<td>
					<?php
						if(strtolower($keico_username) == "everyone"){
							list($ttlid,$ttlname)=explode(",",$titleid);
					?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $ttlname; ?>" style="width: 275px;" readonly>
							<input type="hidden" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
					<?php
						} else {
					?>
							<select name="titleid" id="titleid">
								<option value="">*</option>
								<?php 
									$ada=0;
									if (($divisionid<>"") && ($deptid=="")){
										$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `positionid` ASC";
										$ada=1;
									}else if (($divisionid<>"") && ($deptid<>"") ){
										$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `positionid` ASC";;
										$ada=1;
									}else{
										$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
										$ada=0;
									}
									if ($ada==1) {
										$Rquery=sql_query($sqlquery);
										while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
											$titles=$data['positionid'];
											$titlesx=explode(",",$data['positionid']);
											$titleName=$titlesx[1];
												$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
												echo "<option value='$titles' $ya> ".$titlesx[1]."</option>";
										} 
										
									}else{
										$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
										//$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
										$Rquery=sql_query($sqlquery);
										while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
											$titleName=$data['descr'];
											$titles=$data['positionid'].','.$data['descr'];
											// $iso=array_search($titleName,$ArrTitle);
											// if($iso){
												$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
												echo "<option value='$titles' $ya> ".$data['descr']."</option>";
											// }
										} 
									}
								?>
							</select>
					<?php
						} //echo "po2s ".$titleid." ".$sqlquery." ".$ada."<br/>";
					?>
				</td>
				<td height="27"><strong>Category</strong></td>
				<td>
					<select class="textbox select" name="empcatid" id="empcatid">
						<option value=""></option>
						<?php 
							$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");//, "3,Honorer", "4,Expatriat");
							for($i=1; $i <= count($arrCategory); $i++){
								$ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
								$arrCategory_e=explode(",",$arrCategory[$i]);
								$arrCategory_name=$arrCategory_e[1];
								echo "<option value=\"".$arrCategory[$i]."\" $ya> ".$arrCategory_name."</option>";
							}
						?>		
					</select>	
				</td>
			</tr>
			<tr>
			<tr>
				<td bgcolor="#F3F3F3" height="1" colspan="6" class="title_top_content"></td>
			</tr>
			<tr>
				<td height="27"><strong>Emp ID</strong></td>
				<td height="27">
					<input type="text" id="empid" name="empid" value="<?php echo $empid;?>"/>
					<input type="button"  value="Search" name="btn_add" onClick="viewList2();"  />
				</td>				
				<td height="27"><strong>Name</strong></td>
				<td height="27">
					<?php
						if($_GET['empid']==""){
							
							$_GET['empid']=$empid;
						}
						$S_NAME="select * from `tbempinfa` WHERE `empid`='".$_GET['empid']."'";
						
						$Q_NAME=sql_query($S_NAME);
						$D_NAME=sql_fetch_array($Q_NAME,1);
						$name_x=$D_NAME['firstname']." ".$D_NAME['midname']." ".$D_NAME['lastname'];
					?>
					<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" onKeyPress="return EmailValue(event)" value="<?php echo $name_x; ?>" size="34" maxlength="42"/>
				</td>
				</tr>
        
        </table>
	</div>

	
	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" class="title_in_box2"></td>
			</tr>
			<tr>
				<td>
					<input type="submit" name="save" class="button_add" value="Save">
					<input type="submit" name="reload" class="button_other" value="Reload">
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmentlist.php'">
					<!--<input type="button" class="button_other" value="Print" onClick="popup_print()"/>-->
					<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					<span class="primary_input"><br /><br />
					&nbsp;&nbsp;&nbsp;* = Required</span>
				</td>
			</tr>
		</table>
	</div>
	</div>
	
	
	<div id="controlFrm2" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:100px; left:180px; visibility:hidden;">
	<div style="clear:both; height:1px;"></div>
	<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
	</div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList2();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
	</div>
	<input type="hidden" name="tRecord" id="trecord"/>
	<div style="clear:both; height:5px;"></div>
	<div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						
					
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none;" id="status_list_emp"/>
						<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Userid</strong>
									</th>
									<th width="104" align="Left" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<!--<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>-->
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
								$where="";
								
				
								
								
								$query="SELECT * FROM `tbempinfa` WHERE `empactive`<>'Not Active'";
				
								$mysql=sql_query($query);
								
								// echo $query;
				
								while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									
									<?php //echo $r['empid'];?>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);'style="display:none"  readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['firstname']." ".$r['midname']." ".$r['lastname'];?>"/>
									<?php
										list($sposid,$sposname)=explode(",",$r['positionid']);
									?>
									<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superposition<?php echo $n;?>" value="<?php echo $sposname;?>"/>
									
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<input type="button" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php echo $r['userid'];?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										
									</tr>
							<?php
								}
							?>
							</tbody>
							<tfoot>
								<tr>
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
	
	
</form>
</body>
</html>
