<?php
// error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	require "function_file/function_paging.php";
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
	// echo "37 =>".$toolid."<br/>";
	
	if($_POST["save"] || $_GET["action"] == "change"){
		$toolid			=$_POST['toolid'];
		$toolname		=$_POST['toolname'];
		$typeofitem		=$_POST['typeofitem'];
		$ownership		=$_POST['ownership'];
		$location		=$_POST['location'];
		$condition		=$_POST['condition'];
		$category		=$_POST['category'];
		$resources		=$_POST['resources'];
		$periodeofuse	=$_POST['periodeofuse'];
		$periodeunit	=$_POST['periodeunit'];
		$companyid		=$_POST['companyid'];
		$positionid		=$_POST['positionid'];
		$divisionid		=$_POST['divisionid'];
		$deptid			=$_POST['deptid'];
		$empid			=$_POST['empid'];
		$name			=$_POST['name'];
		$titleid		=$_POST['titleid'];
		$username		=$_POST['username'];
		$dated			=$_POST['dated'];
		$imagedir		=$_POST['imagedir'];
		$descr			=$_POST['descr'];
		$descr			=trim($descr);
		$storepurc		=$_POST['storepurc'];
		$addresspurc	=$_POST['addresspurc'];
		$pricepurc		=$_POST['pricepurc'];
		$waranty		=$_POST['waranty'];
		$colorEquip		=$_POST['colorEquip'];
		$model			=$_POST['model'];
		$modelnum		=$_POST['modelnum'];
		$serialnum		=$_POST['serialnum'];
		$barcodenum		=$_POST['barcodenum'];
		$returnback		=$_POST['returnback'];
		$platenumber	=$_POST['platenumber'];
		$bpkb			=$_POST['bpkb'];
		$stnk			=$_POST['stnk'];
		$date_stnk		=$_POST['date_stnk'];
		$kir			=$_POST['kir'];
		$date_kir		=$_POST['date_kir'];
		$empcatid		=$_POST['empcatid'];
		$returned		=$_POST['returned'];
		$jenis_asuransi	=$_POST['jenis_asuransi'];
		$nama_asuransi	=$_POST['nama_asuransi'];
		$bpkb_disimpan	=$_POST['bpkb_disimpan'];
		$tipe			=$_POST['tipe'];
		//echo "72 =>".$_POST['divisionid']."<br/>";
		if ($_POST['save']) {
			if(($category<>"")&&($toolname<>"")){
				save(); 
			}else{
				echo "<script>alert('Category and tool name empty');</script>";
			}
		}
		
	}else{
			
		if($toolid<>""){	
			$sqlquery="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid'";			
			$Rquery=sql_query($sqlquery);
			
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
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
				$img=$data['imagedir'];
				$platenumber=$data['platenumber'];
				$bpkb=$data['bpkb'];
				$stnk=$data['stnk'];
				$date_stnk=$data['date_stnk'];
				$kir=$data['kir'];
				$date_kir=$data['date_kir'];
				$empcatid=$data['empcatid'];
				$bpkb_disimpan=$data['bpkb_disimpan'];
				$jenis_asuransi=$data['jenis_asuransi'];
				$nama_asuransi=$data['nama_asuransi'];
				$date_asuransi=$data['date_asuransi'];
				$returned=$data['returnback'];
				$tipe=$data['tipe'];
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
		global $nama_asuransi;global $date_asuransi; global $bpkb_disimpan;global $status_save; global $tipe;
		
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
				
				/*if($r["ttl"] > 0){
					$msg="Employee ID has used by another employee..";
					echo "<script language='javascript'>alert('Employee ID has used by another employee..');</script>";
					$access=0;
				}*/
			}
			
			if ($access == 1){
				if (getMyCookies("toolid")!=""){ 
					
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
						
					if ($authorized==1){
						$cek_jenis_lama="SELECT * FROM `tbequipment` WHERE `toolid`='$id'";
						$q_jenis_lama=sql_query($cek_jenis_lama);
						$d_jenis_lama=sql_fetch_array($q_jenis_lama,1);
						$jenis_lama=$d_jenis_lama['ownership'];
						
						$sqlquery="UPDATE `tbequipment` SET  ";
						$sqlquery.="`toolid`='$toolid', `toolname`='$toolname', `typeofitem`='$typeofitem', `ownership`='$ownership', ";
						$sqlquery.="`location`='$location', `condition`='$condition', `category`='$category', `resources`='$resources', ";
						$sqlquery.="`periodeofuse`='$periodeofuse', `periodeunit`='$periodeunit', ";
						$sqlquery.="`companyid`='$companyid', `positionid`='$positionid', `divisionid`='$divisionid', ";
						$sqlquery.="`deptid`='$deptid', `titleid`='$titleid', `empid`='$empid', `name`='$name', ";
						$sqlquery.="`username`='$username', `dated`='$now'".$filesave."`descr`='$descr', ";
						$sqlquery.="`storepurc`='$storepurc', `addresspurc`='$addresspurc', `pricepurc`='$pricepurc', ";
						$sqlquery.="`waranty`='$waranty', `colorEquip`='$colorEquip', `model`='$model',";
						$sqlquery.="`modelnum`='$modelnum', `serialnum`='$serialnum', `barcodenum`='$barcodenum', `empcatid`='$empcatid', `platenumber`='$platenumber', `bpkb`='$bpkb', `returnback`='$returned', `jenis_asuransi`='$jenis_asuransi', `nama_asuransi`='$nama_asuransi',`bpkb_disimpan`='$bpkb_disimpan', `stnk`='$stnk', `date_stnk`='$date_stnk', `kir`='$kir', `date_kir`='$date_kir', `tipe`='$tipe' WHERE `toolid`='$id'";
						// echo "update191 ".$sqlquery."<br/>";exit;
						
						
						
						$mysql=sql_query($sqlquery);
						
						
						
						if ($mysql){ 
							if($jenis_lama<>$ownership){
								sql_query("INSERT INTO `tbtjeniskendaraan` (`toolid`,`jenis_kendaraan`,`startdate`,`createby`,`createdate`) VALUES ('$toolid','$ownership','".date("Y-m-d")."','".getMyCookies('keico_username')."','".date("Y-m-d H:i:s")."')");
							}
							echo "<script language='javascript'>alert('Save process success..');</script>";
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
						$S_id_tool="SELECT * FROM `tbequipment` ORDER BY `toolid` DESC LIMIT 1";
						$Q_id_tool=sql_query($S_id_tool);
						$D_id_tool=sql_fetch_array($Q_id_tool,1);
						$toolid=$D_id_tool['toolid'] + 1;
						$sqlquery="INSERT INTO `tbequipment`(`toolid`,`toolname`, `typeofitem`, `ownership`, ";
						$sqlquery.="`location`, `condition`, `category`, `resources`, `periodeofuse`, `periodeunit`, `companyid`, ";
						$sqlquery.="`positionid`, `divisionid`, `deptid`, `titleid`, `empid`, `name`, `username`, `dated`, ";
						$sqlquery.="`imagedir`, `descr`, `storepurc`, `addresspurc`, `pricepurc`, `waranty`, ";
						$sqlquery.="`colorEquip`, `model`, `modelnum`, `serialnum`, `barcodenum`,  `empcatid`, `platenumber`, `bpkb`,`stnk`, `date_stnk`, `kir`, `date_kir`, `returnback`, `jenis_asuransi`,`nama_asuransi`,`bpkb_disimpan`, `tipe`) ";
						$sqlquery.=" VALUES ('$toolid','$toolname', '$typeofitem', '$ownership', ";
						$sqlquery.="'$location', '$condition', '$category', '$resources', '$periodeofuse', '$periodeunit', '$companyid', ";
						$sqlquery.="'$positionid', '$divisionid', '$deptid', '$titleid', '$empid', '$name', '$username', '$dated', ";
						$sqlquery.="'$file_content', '$descr', '$storepurc', '$addresspurc', '$pricepurc', '$waranty', ";
						$sqlquery.="'$colorEquip', '$model', '$modelnum', '$serialnum', '$barcodenum',  '$empcatid','$platenumber','$bpkb', '$stnk', '$date_stnk', '$kir', '$date_kir', '$returned', '$jenis_asuransi', '$nama_asuransi', '$bpkb_disimpan', '$tipe')";
					
						// echo $sqlquery;
						// exit;
						
						$mysql=sql_query($sqlquery);
						$status_save="Sudahdisave";
						// setMyCookies("toolid",$toolid);
						
						
						sql_query("INSERT INTO `tbtjeniskendaraan` (`toolid`,`jenis_kendaraan`,`startdate`,`createby`,`createdate`) VALUES ('$toolid','$ownership','".date("Y-m-d")."','".getMyCookies('keico_username')."','".date("Y-m-d H:i:s")."')");
						
						setMyCookies("toolid", $toolid);
						if ($mysql){ 			
							
							// echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbequipmentlist.php';</script>";
							echo "<script language='javascript'>alert('Save process success..');</script>";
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
	
	
	if($toolid==""){
		$S_id_tool="SELECT * FROM `tbequipment` ORDER BY `toolid` DESC LIMIT 1";
		$Q_id_tool=sql_query($S_id_tool);
		$D_id_tool=sql_fetch_array($Q_id_tool,1);
		$toolid			=$D_id_tool['toolid'] + 1;
		$toolname		=$_POST['toolname'];
		$typeofitem		=$_POST['typeofitem'];
		$ownership		=$_POST['ownership'];
		$location		=$_POST['location'];
		$condition		=$_POST['condition'];
		$category		=$_POST['category'];
		$resources		=$_POST['resources'];
		$periodeofuse	=$_POST['periodeofuse'];
		$periodeunit	=$_POST['periodeunit'];
		$companyid		=$_POST['companyid'];
		$positionid		=$_POST['positionid'];
		$divisionid		=$_POST['divisionid'];
		$deptid			=$_POST['deptid'];
		$empid			=$_POST['empid'];
		$name			=$_POST['name'];
		$titleid		=$_POST['titleid'];
		$username		=$_POST['username'];
		$dated			=$_POST['dated'];
		$imagedir		=$_POST['imagedir'];
		$descr			=$_POST['descr'];
		$descr			=trim($descr);
		$storepurc		=$_POST['storepurc'];
		$addresspurc	=$_POST['addresspurc'];
		$pricepurc		=$_POST['pricepurc'];
		$waranty		=$_POST['waranty'];
		$colorEquip		=$_POST['colorEquip'];
		$model			=$_POST['model'];
		$modelnum		=$_POST['modelnum'];
		$serialnum		=$_POST['serialnum'];
		$barcodenum		=$_POST['barcodenum'];
		$returnback		=$_POST['returnback'];
		$platenumber	=$_POST['platenumber'];
		$bpkb			=$_POST['bpkb'];
		$stnk			=$_POST['stnk'];
		$date_stnk		=$_POST['date_stnk'];
		$kir			=$_POST['kir'];
		$date_kir		=$_POST['date_kir'];
		$empcatid		=$_POST['empcatid'];
		$returned		=$_POST['returned'];
		$jenis_asuransi	=$_POST['jenis_asuransi'];
		$nama_asuransi	=$_POST['nama_asuransi'];
		$date_asuransi	=$_POST['date_asuransi'];
		$tipe			=$_POST['tipe'];
		
	}
	
	
?>
<html>
<head>
<title>Equipment -> Equipment Detail</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<link rel="stylesheet" href="common/style/w3.css">
<script language="javascript" type="text/javascript">

	$(function() {	
		// document.getElementById('text_london').value='1';
		// alert(document.getElementById("category").value);
		if(document.getElementById("category").value=="vehicle"){
			$(".bpkb").css("display","");
			$(".stnk").css("display","");
			$(".kir").css("display","");
			$(".platnomor").css("display","");
			$(".asuransi").css("display","");
			$(".date_asuransi").css("display","");

			$("#alink_london").css("display","");
			$("#alink_plat").css("display","");
			$("#alink_asuransi").css("display","");
			$("#alink_pemakai").css("display","");
			$("#alink_kir").css("display","");
			$("#alink_attach").css("display","");
			$("#alink_services").css("display","");
		}else{	
			$(".bpkb").css("display","none");
			$(".stnk").css("display","none");
			$(".kir").css("display","none");
			$(".platnomor").css("display","none");
			$(".asuransi").css("display","none");
			$(".date_asuransi").css("display","none");
			
			$("#alink_london").css("display","none");
			$("#alink_plat").css("display","none");
			$("#alink_asuransi").css("display","none");
			$("#alink_pemakai").css("display","");
			$("#alink_kir").css("display","none");
			$("#alink_attach").css("display","");
			$("#alink_services").css("display","none");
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
	/*if(document.getElementById("category").value=="vehicle"){*/
		$(".bpkb").css("display","");
		$(".stnk").css("display","");
		$(".kir").css("display","");
		$(".platnomor").css("display","");
		$(".asuransi").css("display","");
		$(".date_asuransi").css("display","");
		
		$("#alink_london").css("display","");
		$("#alink_plat").css("display","");
		$("#alink_asuransi").css("display","");
		$("#alink_pemakai").css("display","");
		$("#alink_kir").css("display","");
		$("#alink_attach").css("display","");
		$("#alink_services").css("display","");
		
	/*}else{
		$(".bpkb").css("display","none");
		$(".stnk").css("display","none");
		$(".kir").css("display","none");
		$(".platnomor").css("display","none");
		$(".asuransi").css("display","none");
		$(".date_asuransi").css("display","none");
		
		$("#alink_london").css("display","none");
		$("#alink_plat").css("display","none");
		$("#alink_asuransi").css("display","none");
		$("#alink_pemakai").css("display","");
		$("#alink_kir").css("display","none");
		$("#alink_attach").css("display","");
		$("#alink_services").css("display","none");
	}*/
}

function tes2(A){
		var count = document.getElementById('count').value;
		var superemp= document.getElementById('superemp'+A).value;
		var superemail= document.getElementById('superemail'+A).value;
		
		document.getElementById('empid').value=superemp;
		document.getElementById('name').value=superemail;
		
		hideList2();
	}
	
</script>
<style>
	img{border:0;}
	a:link, a:visited{text-decoration:none; color:#C33; line-height:18px;}
	#tabs{
	  overflow: hidden;
	  width: 1000px;
	  margin: 0;
	  padding: 0;
	  list-style: none;
	}

	#tabs li{
	  float: left;
	  margin: 0 .5em 0 0;
	}

	#tabs a{
	  position: relative;
	  background: #ddd;
	  background-image: linear-gradient(to bottom, #fff, #ddd);  
	  padding: .3em 1.5em;
	  float: left;
	  text-decoration: none;
	  color: #444;
	  text-shadow: 0 1px 0 rgba(255,255,255,.8);
	  border-radius: 5px 0 0 0;
	  box-shadow: 0 2px 2px rgba(0,0,0,.4);
	}

	#tabs a:hover,
	#tabs a:hover::after,
	#tabs a:focus,
	#tabs a:focus::after{
	  background: #fff;
	}

	#tabs a:focus{
	  outline: 0;
	}

	#tabs a::after{
	  content:'';
	  position:absolute;
	  z-index: 1;
	  top: 0;
	  right: -.5em;  
	  bottom: 0;
	  width: 1em;
	  background: #ddd;
	  background-image: linear-gradient(to bottom, #fff, #ddd);  
	  box-shadow: 2px 2px 2px rgba(0,0,0,.4);
	  transform: skew(10deg);
	  border-radius: 0 5px 0 0;  
	}

	#tabs #current a,
	#tabs #current a::after{
	  background: #fff;
	  z-index: 3;
	}

	#content
	{
		background: #fff;
		padding: 2em;
		height: 300px;
		width:940px;
		position: relative;
		z-index: 2;
		border-radius: 0 5px 5px 5px;
		box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
		background-color: #FFFFFF;
	}

	#content1
	{
		background: #fff;
		height: 10px;
		width:1000px;
		position: relative;
		z-index: 2;
		border-radius: 0 0 0 0;
		box-shadow: 0 -2px 3px -2px rgba(192, 192, 192, .5);
		background-color:#FFF;
	}
	#isi
	{
		background: #fff;
		padding: 2em;
		height: 50px;
		width:600px;
		position: relative;
		z-index: 2;
		border-radius: 0 5px 5px 5px;
		box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
		background-color:  #FFFFFF;
	}
	.component_form{
		border:1px solid #CCC;
		width:950px; 
		// overflow:auto;
		margin-left:10px;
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
	ol, ul {
    margin-top: 0;
    margin-bottom: 10px;
	}
	ol, ul {
    margin-top: 0;
    margin-bottom: 10px;
	}
	.nav {
    padding-left: 0;
    margin-bottom: 0;
    /* list-style: none; */
	}
	.nav-tabs {
    border-bottom: 1px solid #ddd;
	}
	.nav-tabs>li {
    float: left;
    margin-bottom: -1px;
	}
	.nav>li {
		position: relative;
		display: block;
	}
	
	tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #fff;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
	}
	.nav-tabs>li>a {
		margin-right: 2px;
		line-height: 1.42857143;
		border: 1px solid transparent;
		border-radius: 4px 4px 0 0;
	}
	.nav>li>a {
		position: relative;
		display: block;
		padding: 10px 15px;
	}
</style>
</head>
    
<body>
<p class="title_top_content">Equipment</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipment.php&action=change" name="frmTable" enctype="multipart/form-data" autocomplete="off">
	<div  id="container">
		<div class="component_form">
			<table width="950" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="4" class="title_in_box1">Equipment Information</td>
				</tr>
				
				<tr>
					<td><input type="text" value="<?php echo $toolid;?>" style="display:none"/></td>
				</tr>
				
				<tr>
					<td height="25">
						<strong>Kategori</strong>
					</td>
					<td>
						
						<?php
						if(getMyCookies("toolid")<>""){
						?>
							<input id="category" type="text" readonly="readonly" name="category" value="<?php echo $category;?>" required />
						<?php
						}else{
						?>
					
						<select name="category" id="category" onChange="veh_display()">
							<!--<option value=""></option>-->
						<option value="vehicle" <?php if(strtolower($category)=="vehicle"){echo "selected='selected'";}?>>Vehicle</option>
							<!--<option value="clothes" <?php if(strtolower($category)=="clothes"){echo "selected='selected'";}?>>Clothes</option>-->
							<!--<option value="computer" <?php if(strtolower($category)=="computer"){echo "selected='selected'";}?>>Computer</option>-->
						</select>
						<?php
						}
						?>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
					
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
						<strong>Equipment Name</strong>
					</td>
					<td>
						<input name="toolname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="toolname" value="<?php echo $toolname; ?>" required size="34"/>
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
						<strong>Jenis</strong>
					</td>
					<td>
						<select name="ownership" id="ownership" required >
							<option value=""></option>
							<option value="operational" <?php if($ownership=="operational"){echo "selected='selected'";}?>>Operational</option>
							<option value="endUser" <?php if($ownership=="endUser"){echo "selected='selected'";}?>>End User</option>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr>
					<td height="25">
						<strong>Tipe</strong>
					</td>
					<td>
						<select name="tipe" id="tipe" required >
							<option value=""></option>
							<option value="mobil" <?php if($tipe=="mobil"){echo "selected='selected'";}?>>Mobil</option>
							<option value="motor" <?php if($tipe=="motor"){echo "selected='selected'";}?>>Motor</option>
							<option value="box" <?php if($tipe=="box"){echo "selected='selected'";}?>>Box</option>
						</select>
						<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					</td>
				</tr>
				<tr>
				<td></td>
				<td></td>
				</tr>
				
				<tr>
					<td><strong>Description</strong></td>
					<td height="27">
						<input type="text" name="descr" style="width:250px;text-align:left; background:#FFF;" id="descr" value="<?php echo $descr;?>"/>
						<!--<textarea name="descr" id="descr" style="text-align:left; background:#FFF;" cols="50px" rows="10px"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?> >
							<?php echo $descr; ?>
						</textarea>-->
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
					<strong>Nama Pemilik</strong>					
				</td>
				<td>
					<input name="storepurc" type="text"  id="storepurc"  value="<?php echo $storepurc; ?>" required size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> />
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td>
					<strong>Warna</strong>
				</td>
				<td width="217">
					<input name="colorEquip" type="text"  id="colorEquip"  value="<?php echo $colorEquip; ?>" required size="34" maxlength="42"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Alamat Pemilik</strong>
				</td>
				<td>
					<input name="addresspurc" type="text"  id="addresspurc"  value="<?php echo $addresspurc; ?>" required size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?>/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td>
					<strong>Model</strong>
				</td>
				<td width="217">
					<input name="model" type="text" id="model"  value="<?php echo $model; ?>" required size="34" maxlength="42"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Tahun Pembuatan</strong>
				</td>
				<td width="282">
					<input name="waranty" type="number" id="waranty"  value="<?php echo $waranty; ?>" required size="15" maxlength="4"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td height="27">
					<strong>Merk / Type</strong>
				</td>
				<td width="282">
					<input name="pricepurc" type="text" id="pricepurc"  value="<?php echo $pricepurc; ?>" required  size="34" maxlength="42"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			
			<tr>
				<td class="platnomor">
					<strong>Nomor Mesin</strong>
				</td>
				<td width="217" class="platnomor">
					<input name="platenumber" type="text" id="platenumber"  value="<?php echo $platenumber; ?>" required  size="34" maxlength="42"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td class="bpkb">
					<strong>Nomor Rangka</strong>
				</td>
				<td width="217" class="bpkb">
					<input name="bpkb" type="text" id="barcodenum" value="<?php echo $bpkb; ?>" required size="34"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr class="stnk">
				<td>
					<strong>Nomor Polisi</strong>
				</td>
				<td width="217">
					<input name="stnk" type="text" id="barcodenum" value="<?php echo $stnk; ?>" required size="15"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td>
					<strong>BPKB Disimpan</strong>
				</td>
				<td width="217">
					<input name="bpkb_disimpan" type="text"  value="<?php echo $bpkb_disimpan; ?>" size="29" required maxlength="42"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
					
				</td>
			</tr>
			<tr class="kir">
				
				<td>
					<strong>Tanggal KIR</strong>
				</td>
				<td width="217">
					<input name="date_kir" type="text" id="datepicker2"  value="<?php echo $date_kir; ?>" size="29" maxlength="42"/>
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				</td>
				<td class="date_asuransi">
					<strong>Tanggal STNK</strong>
				</td>
				<td class="date_stnk" width="217">
					<input name="date_stnk" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="datepicker3"  value="<?php echo $date_stnk; ?>" required  size="29" maxlength="42"/>
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
		
			<tr>
				<td>
					<strong>Harus Dikembalikan</strong>
				</td>
				<td width="217">
					<input type="checkbox" name="returned" <?php if(($returned=="on") || (strtolower($returned)=="ya")){echo "checked='checked'";}?>/>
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
					<!--<input type="submit" name="reload" class="button_other" value="Reload">-->
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmentlist.php'">
					<!--<input type="button" class="button_other" value="Print" onClick="popup_print()"/>-->
					<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					<span class="primary_input"><br /><br />
					&nbsp;&nbsp;&nbsp;* = Required</span>
				</td>
			</tr>
		</table>
	</div>
	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2" >
			<tr>
				<td bgcolor="#F3F3F3" height="20" colspan="6" class="title_in_box1"></td>
			</tr>
			<tr>
				<td>
					<div class="w3-container">
						<div class="w3-row">
							<!--<a href="javascript:void(0)" onclick="openCity(event, 'jenisk');" id="alink_jenisk">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">Jenis Kendaraan</div>
							</a>-->	
							<a href="javascript:void(0)" onclick="openCity(event, 'London');" id="alink_london">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">STNK</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'Paris');" id="alink_plat">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">Ganti Plat</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'Tokyo');" id="alink_asuransi">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding" >Asuransi</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'Pemakai');" id="alink_pemakai">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">Pemakai</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'KIR');" id="alink_kir">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">KIR</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'SERVICE');" id="alink_services">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">Service</div>
							</a>
							<a href="javascript:void(0)" onclick="openCity(event, 'Attachment');" id="alink_attach">
							  <div class="w3-third tablink w3-bottombar w3-hover-light-grey w3-padding">Attachment</div>
							</a>
						</div>

						<div id="London" class="w3-container city" style="display:none">
							<?php
								if($_POST['btn_add_stnk_auto']){
									$tgl_now=date('Y-m-d');
									$tahun_now=date('Y');
									$tahun_stnk_last=$tahun_now;
									$tgl_stnk=date('d');
									
									$nostnk=1;

									
									$sql="SELECT * FROM tbtstnka WHERE toolid='".$toolid."' order by no_stnk desc LIMIT 1";									
									$r_sql=sql_query($sql);
									$d_sql=sql_fetch_array($r_sql,1);
									$nostnk=$d_sql['no_stnk'];
									
									if ($nostnk>4){
										while($nostnk>4){
											$nostnk=$nostnk-5;
										}
									}									
									$tgl_stnk=$d_sql['date_stnk'];
									// $tgl_stnk="01";
									$tgl_tanpa_exp=explode("-",$tgl_stnk);
									$tahun_stnk_last=$d_sql['year']+1;
									$nostnk++;//=$d_sql['no_stnk']+1;
									
									
									for ($j=$tahun_stnk_last;$j<=$tahun_now;$j++){
										
										
										$tglstnkurut=$j."-".$tgl_tanpa_exp[1]."-".$tgl_tanpa_exp[2];
										// echo "tglstnkurut=>".$tglstnkurut."<br/>";
										// echo "tgl_now=>".$tgl_now."<br/>";
										if ($tglstnkurut<=$tgl_now){
											// ECHO "SINI2";
											if ($nostnk<5){
												$cek="SELECT count(*) as total FROM tbtstnka WHERE toolid='".$toolid."' and no_stnk='".$nostnk."' and `year`='".$j."'";										
												$rs_sql=sql_query($cek);
												$s_sql=sql_fetch_array($rs_sql,1);
												
												if ($s_sql['total']==0){																					
													$tambah="insert into tbtstnka(no_stnk,year,date_stnk,toolid,username,updated) values";
													$tambah.="('".$nostnk."','".$j."','".$tglstnkurut."','".$toolid."','".$keico_username."','".date('Y-m-d H:i:s')."')";											
													$r_tbh=sql_query($tambah);
													//echo "STNK ".$tambah."<br>";
												}
											}else{
												//input ke ganti plat											
												$cekplat="SELECT * FROM tbtplata WHERE toolid='".$toolid."' order by no_stnk desc LIMIT 1";												
												$p_sql=sql_query($cekplat);												
												$ps_sql=sql_fetch_array($p_sql,1);
												$noplat=$ps_sql['no_stnk']+1;
												
												if ($noplat>5){
													$noplat=1;
												}
												if ($noplat<6){
													//insert
													$cek="SELECT count(*) as total FROM tbtplata WHERE toolid='".$toolid."' and `date_plat`='".$tglstnkurut."'";												
													$rs_sql=sql_query($cek);
													$s_sql=sql_fetch_array($rs_sql,1);
													
													if ($s_sql['total']==0){
														$tambahplat="INSERT into tbtplata(toolid,date_plat,no_stnk,username,updated) values";
														$tambahplat.="('".$toolid."','".$tglstnkurut."','".$noplat."','".$keico_username."','".date('Y-m-d H:i:s')."')";
														$r_tbh=sql_query($tambahplat);														
														//echo "plat ".$tambahplat."<br>";
													}	
													
												}
											}
										}
										$nostnk++;

										if ($nostnk>5){
											$nostnk=1;
										}
									}
								}

								if($_POST['Delete_stnk']){									
									$Arr_ex=explode(",",$_POST['txtContent_stnk']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_stnk=max(array_keys($Arr_Uniq));
									for($idxdel_stnk=1;$idxdel_stnk<=$Juml_arr_stnk;$idxdel_stnk++){
										$stnkid=$Arr_Uniq[$idxdel_stnk];
										//sql_query("DELETE FROM `tbtstnka` WHERE `id`='$stnkid'");
										$adadatanextstnk=0;
										$ceknextstnk="select * from `tbtstnka` where `id`>='".$stnkid."' and `toolid`='".$toolid."'";										
										$cekns=sql_query($ceknextstnk);
										while($dcekns=sql_fetch_array($cekns,1)){
											$adadatanextstnk=1;											
											sql_query("DELETE FROM `tbtstnka` WHERE `id`='".$dcekns['id']."'");
											$qdelete="DELETE FROM `tbtplata` WHERE `toolid`='$toolid' and Year(`date_plat`)>='".$dcekns['year']."'";											
											sql_query($qdelete);
										}										
										if($adadatanextstnk==0){
											//hapus plat saja
											$dcekns=sql_fetch_array($cekns,1);
											$qdelete="DELETE FROM `tbtplata` WHERE `toolid`='$toolid' and Year(`date_plat`)>='".$dcekns['date_stnk']."'";
										}
										
										
									}
									
									
								}
								include("app/settings/tbequipliststnk.php");
							?>
						</div>
						
						<!--<div id="jenisk" class="w3-container city" style="display:none">
							<?php
								/*if($_POST['btn_add_jenisk']){
									for($idxsv_plat=1;$idxsv_plat<=$_POST['num_plat'];$idxsv_plat++){
										if($_POST['chk_plat'.$idxsv_plat]=="on"){
											$dtplate=$_POST['dtplat'.$idxsv_plat];
											$plat_no_stnk=$_POST['plat_no_stnk'.$idxsv_plat];
											sql_query("DELETE FROM `tbtplata` WHERE `toolid`='$toolid' AND `date_plat`='$dtplate' AND `no_stnk`='$plat_no_stnk'");
											sql_query("INSERT INTO `tbtplata`(`toolid`,`date_plat`,`username`,`updated`, `no_stnk`) values('$toolid','$dtplate','$keico_username','".date("Y-m-d H:i:s")."','$plat_no_stnk')");
										}
									}
								}
								include("app/settings/tbequiplistjenisk.php");*/
							?>
						</div>-->

						<div id="Paris" class="w3-container city" style="display:none">
							<?php
								if($_POST['btn_add_plat']){
									for($idxsv_plat=1;$idxsv_plat<=$_POST['num_plat'];$idxsv_plat++){
										if($_POST['chk_plat'.$idxsv_plat]=="on"){
											$dtplate=$_POST['dtplat'.$idxsv_plat];
											$plat_no_stnk=$_POST['plat_no_stnk'.$idxsv_plat];
											sql_query("DELETE FROM `tbtplata` WHERE `toolid`='$toolid' AND `date_plat`='$dtplate' AND `no_stnk`='$plat_no_stnk'");
											sql_query("INSERT INTO `tbtplata`(`toolid`,`date_plat`,`username`,`updated`, `no_stnk`) values('$toolid','$dtplate','$keico_username','".date("Y-m-d H:i:s")."','$plat_no_stnk')");
										}
									}
								}
								include("app/settings/tbequiplistplat.php");
							?>
						</div>

						<div id="Tokyo" class="w3-container city" style="display:none">
							<?php
								if($_POST['Delete_asuransi']){
									$Arr_ex=explode(",",$_POST['txtContent_asuransi']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_asuransi=max(array_keys($Arr_Uniq));
									for($idxdel_asuransi=1;$idxdel_asuransi<=$Juml_arr_asuransi;$idxdel_asuransi++){
										$asuransiid=$Arr_Uniq[$idxdel_asuransi];
										sql_query("DELETE FROM `tbtasuransia` WHERE `id`='$asuransiid'");
									}
									// echo "aaiaiaia";
								}
								include("app/settings/tbequiplistasuransi.php");
							?>
						</div>

						<div id="Pemakai" class="w3-container city" style="display:none">
							<?php
								if($_POST['Delete_pemakai']){
									$Arr_ex=explode(",",$_POST['txtContent_pemakai']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_pemakai=max(array_keys($Arr_Uniq));
									// echo "1021 =>".$Arr_Uniq[1]."<br/>";
									for($idxdel_pemakai=1;$idxdel_pemakai<=$Juml_arr_pemakai;$idxdel_pemakai++){
										$pemakaiid=$Arr_Uniq[$idxdel_pemakai];
										sql_query("DELETE FROM `tbtpemakaia` WHERE `id`='$pemakaiid'");
									}
									
								}
								include("app/settings/tbequiplistpemakai.php");
							?>
						</div>

						<div id="KIR" class="w3-container city" style="display:none">
							<?php
								if($_POST['Delete_kir']){
									$Arr_ex=explode(",",$_POST['txtContent_kir']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_kir=max(array_keys($Arr_Uniq));
									// echo "1021 =>".$Arr_Uniq[1]."<br/>";
									for($idxdel_kir=1;$idxdel_kir<=$Juml_arr_kir;$idxdel_kir++){
										$kirid=$Arr_Uniq[$idxdel_kir];
										sql_query("DELETE FROM `tbtkira` WHERE `id`='$kirid'");
									}
									
								}
								include("app/settings/tbequiplistkir.php");
							?>
						</div>

						<div id="Attachment" class="w3-container city" style="display:none">
							<?php
								if($_POST['Delete_attach']){
									$Arr_ex=explode(",",$_POST['txtContent_attach']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_attach=max(array_keys($Arr_Uniq));
									// echo "1021 =>".$Arr_Uniq[1]."<br/>";
									for($idxdel_attach=1;$idxdel_attach<=$Juml_arr_attach;$idxdel_attach++){
										$attachid=$Arr_Uniq[$idxdel_attach];
										sql_query("DELETE FROM `tbtattacha` WHERE `id`='$attachid'");
									}
									
								}
								include("app/settings/tbequiplistattach.php");
							?>
						</div>

						<div id="SERVICE" class="w3-container city" style="display:none">
							<?php
								if($_POST['Delete_service']){
									$Arr_ex=explode(",",$_POST['txtContent_service']);
									$Arr_Uniq=array_unique($Arr_ex);
									$Juml_arr_attach=max(array_keys($Arr_Uniq));
									// echo "1021 =>".$Arr_Uniq[1]."<br/>";
									for($idxdel_service=1;$idxdel_service<=$Juml_arr_attach;$idxdel_service++){
										LIST($tgl_service,$tmpt_service)=explode("^_^",$Arr_Uniq[$idxdel_service]);
										sql_query("DELETE FROM `tbtservicea` WHERE `tanggal_service`='$tgl_service' AND `tempat_service`='$tmpt_service'");
									}
									
								}
								include("app/settings/tbequiplistservice.php");
							?>
						</div>
					</div>
				</td>
			</tr>
			<tr>
				<td></td>
			</tr>
		</table>
	</div>
	<div class="separator"></div>
	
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
<?php 
	
		// $status_save=$toolid;
		$S_cari_equip="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid'";
		$Q_cari_equip=sql_query($S_cari_equip);
		$D_cari_equip=sql_fetch_array($Q_cari_equip,1);
		if($D_cari_equip){
			$status_save="ada";
		}else{
			$status_save="";
		}
	
?>
<input type="text" id="status_save" name="status_save" value="<?php echo $status_save;?>" style="display:none" />	
	
</form>
<?php
if(getMyCookies("equip_london_".$keico_username)==1){
	// echo "ss";
		echo "<script type='text/javascript'>
			$(document).ready( function () {
				document.getElementById('alink_london').click();
			});
		
		</script>";
	}
	?>
<?php
if(getMyCookies("equip_asuransi_".$keico_username)==1){
	
		echo "<script type='text/javascript'>
			$(document).ready( function () {
				//alert('SSS');
				//document.getElementById('alink_asuransi').click();
			});
		
		</script>";
	}
	?>
<script>
function openCity(evt, cityName) {
 var status_save=document.getElementById("status_save").value;

  
	if(status_save==""){
	  alert("Save Equipment First");
	}else{
		  var i, x, tablinks;
		  x = document.getElementsByClassName("city");
		  for (i = 0; i < x.length; i++) {
			x[i].style.display = "none";
		  }
		  tablinks = document.getElementsByClassName("tablink");
		  for (i = 0; i < x.length; i++) {
			tablinks[i].className = tablinks[i].className.replace(" w3-border-red", "");
		  }
		  document.getElementById(cityName).style.display = "block";
		  evt.currentTarget.firstElementChild.className += " w3-border-red";
	}
}
</script>
</body>
</html>
