
<?php
	error_reporting(0);
	set_time_limit(9000);
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	require "function_file/function_paging.php";
	error_reporting(0);
	
	getSystem();
	
	$valuemenu="tbemplistinsurance.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistinsurance.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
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
	
	if(!isset($_GET["action"])){
		$_GET['action']="";
	}	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	if(!isset($_POST["import"])){
		$_POST["import"]="";
	}
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","rsign");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinsurance.php'</script>";
	
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
		
	} else if($_POST["import"]){	
		import();
		
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	if($_POST['download']){
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistinsurancea_excel_import.php");
		exit;
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	/*function import(){
		
		if(!isset($_FILES['files']['tmp_name'])){
			$_FILES['files']['tmp_name']="";
		}
		if(!isset($_FILES['files']['type'])){
			$_FILES['files']['type']="";
		}
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;

		if (!empty($path) || $type=="application/vnd.ms-excel"){
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=4; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}

				$query="";
				$hal="Import Data Insurance";		
				
				for ($j=0;$j<=11;$j++){
					switch ($j) {
						// 0 userid, 1 nik, 2 nama, 3 divisi, 4 dept, 5 position, 6 category, 7 status
						// 8 bpjs tk, 9 bpjs ks, 10 insurance, 11 jhsk
						case 0://userid
							$empid=trim($value[$j]); 
							break;
						case 8:	
							$bpjstk=$value[$j];
							break;									
						case 9:
							$bpjsks=$value[$j];
							break;
						case 10:
							$asrn=$value[$j];
							$asrn=ucfirst($asrn);
							break;
						case 11:
							$jshk=$value[$j];
							$jshk=ucfirst($jshk);
							break;
						default: 
							break;									
					}
				}//end for
				
				if(!empty($value[0])){
					
					$query="SELECT * FROM `tbempinfa` WHERE empid='$empid'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
					
					if(!$r){	
							//`jamsostek`,`bpjs`,`asuransi`,`jshk`	
					}else{
						$query="UPDATE `tbempinfa` SET `jamsostek`='$bpjstk', `bpjs`='$bpjsks',`asuransi`='$asrn',`jshk`='$jshk' ";
						$query.=" WHERE empid='$empid' ";
						
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query); 
					}
					if ($hasil){
						$yes++;
					}else{
						$no++;
						//echo "salah ".$query."<br/>";exit;
					}					
					
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbemplistinsurance.php'>Click Me</a> if you want go to page ''Import Insurance '' again.. <br/>";
				echo $msgErr."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	}*/ //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
	function import(){
		
		if(!isset($_FILES['files']['tmp_name'])){
			$_FILES['files']['tmp_name']="";
		}
		if(!isset($_FILES['files']['type'])){
			$_FILES['files']['type']="";
		}
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;

		if (!empty($path) || $type=="application/vnd.ms-excel"){
			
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

				$query="";
				$hal="Import Data Insurance";		
				
				for ($j=0;$j<=19;$j++){
					switch ($j) {
						// 0 userid, 1 nik, 2 nama, 3 divisi, 4 dept, 5 position, 6 category, 7 status
						// 8 bpjs tk, 9 bpjs ks, 10 insurance, 11 jhsk
						case 0://userid
							$empid=trim($value[$j]); 
							break;
						case 8:	
							$bpjstk=$value[$j];
							break;									
						case 9:
							$bpjsks=$value[$j];
							break;
						case 10:
							$asrn=$value[$j];
							$asrn=ucfirst($asrn);
							break;
						case 11:
							$jshk=$value[$j];
							$jshk=ucfirst($jshk);
							break;
						case 12:
							$jht_percent=$value[$j];
							break;
						case 13:
							$jht_multi=$value[$j];
							break;
						case 14:
							$jp_percent=$value[$j];
							break;
						case 15:
							$jp_multi=$value[$j];
							break;
						case 16:
							$kes_percent=$value[$j];
							break;
						case 17:
							$kes_multi=$value[$j];
							break;
						case 18:
							$periode=substr($value[$j],3,4)."-".substr($value[$j],0,2)."-01";
							break;
						default: 
							break;									
					}
				}//end for
				
				if((!empty($value[0])) && ($periode<>"--01")){
					
					$query="SELECT * FROM `tbempgradebpjs_detail` WHERE empid='$empid' and `monthyear`='$periode'"; 
					
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
					$mul_bpjstk_jht="";
					$mul_bpjstk_jp="";
					$mul_bpjstk_kes="";
					
					if($jht_multi<>""){
						$S_grade_jht="SELECT * FROM `tbempgradebpjs` WHERE `gradename`='$jht_multi'";
						$Q_grade_jht=sql_query($S_grade_jht);
						$D_grade_jht=sql_fetch_array($Q_grade_jht,1);
						$mul_bpjstk_jht=$D_grade_jht['gradeid'];
					}
					
					if($jp_multi<>""){
						$S_grade_jp="SELECT * FROM `tbempgradebpjs` WHERE `gradename`='$jp_multi'";
						$Q_grade_jp=sql_query($S_grade_jp);
						$D_grade_jp=sql_fetch_array($Q_grade_jp,1);
						$mul_bpjstk_jp=$D_grade_jp['gradeid'];
					}
					
					if($kes_multi<>""){
						$S_grade_kes="SELECT * FROM `tbempgradebpjs` WHERE `gradename`='$kes_multi'";
						$Q_grade_kes=sql_query($S_grade_kes);
						$D_grade_kes=sql_fetch_array($Q_grade_kes,1);
						$mul_bpjstk_kes=$D_grade_kes['gradeid'];
					}
					
					
					if(!$r){	
						$query="insert into `tbempgradebpjs_detail` (`monthyear`,`empid`,`bpjstk_jht`, `mul_bpjstk_jht`, `bpjstk_jp`, `mul_bpjstk_jp`, `bpjs_kes`, `mul_bpjs_kes`, `createby`,`createdate`) values('$periode','$empid','$jht_percent', '$mul_bpjstk_jht', '$jp_percent', '$mul_bpjstk_jp', '$kes_percent', '$mul_bpjstk_kes', '$keico_username','".date("Y-m-d H:i:s")."')";
					}else{
						/*$query="UPDATE `tbempinfa` SET `jamsostek`='$bpjstk', `bpjs`='$bpjsks',`asuransi`='$asrn',`jshk`='$jshk' ";
						$query.=" WHERE empid='$empid' ";
						$hasil_infa = @sql_query($query);*/ 
						$query="UPDATE `tbempgradebpjs_detail` SET `bpjstk_jht`='$jht_percent', `mul_bpjstk_jht`='$mul_bpjstk_jht',`bpjstk_jp`='$jp_percent',`mul_bpjstk_jp`='$mul_bpjstk_jp', `bpjs_kes`='$kes_percent',`mul_bpjs_kes`='$mul_bpjstk_kes', `createby`='$keico_username', `createdate`='".date("Y-m-d H:i:s")."' WHERE empid='$empid' and `monthyear`='$periode'";
					}
					// echo "351=>".$query;
					// exit;
					sql_query($query);
					if ($hasil){
						$yes++;
					}else{
						$no++;
						//echo "salah ".$query."<br/>";exit;
					}

					/*$query="UPDATE `tbempinfa` SET `jamsostek`='$bpjstk', `bpjs`='$bpjsks',`asuransi`='$asrn',`jshk`='$jshk' ";
					$query.=" WHERE empid='$empid' ";
					$hasil_infa = @sql_query($query);*/
					
				} //jika isi excell tidak kosong 
				
				if(!empty($value[0])){
					$query="UPDATE `tbempinfa` SET `jamsostek`='$bpjstk', `bpjs`='$bpjsks',`asuransi`='$asrn',`jshk`='$jshk' ";
					$query.=" WHERE empid='$empid' ";
					$hasil_infa = @sql_query($query);
				}
				
				if ($hasil_infa){
					$yes++;
				}
				
				
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Import has been proccess<br />";
				
				
				Log_User("-----", $hal, "-----");
			}
		}
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Insurance</title>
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
</script>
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
		"bSort" : false,
		initComplete: function () {
			this.api().columns().every(function () {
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
				
				
				column.data().unique().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				});
			});
		}
	});
	
	$("#hris_search").val("<?php echo $hris_search;?>");
	$("#hris_search").trigger("keyup");
} );
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Insurance List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistinsurance.php&page=1" enctype="multipart/form-data">
	<?php 
	if ($arrmenuwrt[$fndmenu]=="c"){
		?>
		<div class="quest">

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
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Bpjs tk</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Bpjs Ks</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Insurance</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Jshk</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Gender</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
						<?php	
						if(!isset($viewempstf)){
							$viewempstf="";
						}		
						if(!isset($viewempopr)){
							$viewempopr="";
						}
						if(!isset($viewemphl)){
							$viewemphl="";
						}
						if(isset($tfind)){	
						}else{
							$tfind="";
						}
		
						$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
						
						if($r){
							$viewempstf=$r['viewempstf'];
							$viewempopr=$r['viewempopr'];
							$viewemphl=$r['viewemphl'];
						}
		
						$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);	
						$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);	
						$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
						$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);	
						$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//

						$FROM="`tbempinfa`";//
						
						$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
						
						$WHERE="((".$division.") AND (".$dept.")) ";
						$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
		
						if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
						}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
						}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
							$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
						}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
						}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
						}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
							$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
						}
		
						if(empty($order)){
							$order="`tbempinfa`.`resigndate`";
							$sort="DESC";
						}else{		
							switch ($order){		
								case "fullname":
									$order="`tbempinfa`.`firstname`";
									$sort=$sort;
									break;
									
								case "empid" :
									$order="`tbempinfa`.`empid`";
									$sort=$sort;
									break;
									
								case "positionid" :
									$order="`tbempinfa`.`positionid`";
									$sort=$sort;
									break;

								case "division" :
									$order="`tbempinfa`.`divisionid`";
									$sort=$sort;
									break;
									
								case "dept" :
									$order="`tbempinfa`.`deptid`";
									$sort=$sort;
									break;
									
								case "companyid":
									$order="`tbempinfa`.`companyid`";
									$sort=$sort;
									break;			
							}
						}
		
						$now=date("Y-m-d");
						$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
						// $WHERE.=" and (`empactive`='Active')";
						$query="select `empid`, `NIK`,RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
								As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
								SUBSTRING(`positionid`, INSTR(`positionid`,',') + 1) as `positionid`,  SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,  
								SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`jamsostek`,`bpjs`,`asuransi`,`jshk`						
								from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
						// echo $query;	
						$Q=sql_query($query);
						$i=0;
							
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
							$i++;
							?>
							<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<a href="?menu=tbemplistinsurance.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['NIK'];?>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php
										echo $D['fullname'];//
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['divisionid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['deptid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['positionid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['empcatid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['empstsid'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['jamsostek'];
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['bpjs'];
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo ucwords($D['asuransi']);
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo ucwords($D['jshk']);
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										$S_gender="SELECT * FROM `tbemppersinfa` WHERE `empid`='".$D['empid']."'";
										$Q_gender=sql_query($S_gender);
										$D_gender=sql_fetch_array($Q_gender,1);
										
										list($gid,$gname)=explode(",",$D_gender['genderid']);
										echo $gname;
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
	<a href="?menu=tbemplistinsurancea_excel.php">Export List</a>
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<!--<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php&&action=add'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">-->
	
	<?php
	/*$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	
	$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, UserId, NIK,full name, date, Length, descr,removed");//
	$listview->print_list();*/

	?>
	<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<tr>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Import Data Insurance From MS. Excel</strong>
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
				<input type="submit" name="download" id="download" class="button_add" value="download import format" />
				<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
			</td>
			</tr>
	</table>

</form>
</body>
</html>
