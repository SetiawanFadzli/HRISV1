
<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	require "function_file/function_paging.php";
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	error_reporting(0);
	
	getSystem();
	
	$valuemenu="tbemplistleave.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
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
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempleave.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistleave.php");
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
	
	if(!isset($_GET['action'])){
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempleave.php'</script>";
		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);		
	} 
	
	if($_POST["import"]){
		
		import();
		
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	function import(){
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;
		$tahun=array();
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			$tahun[0]=substr($objWorksheet->getCellByColumnAndRow(5,2),-4);
			$tahun[1]=substr($objWorksheet->getCellByColumnAndRow(6,2),-4);
			$tahun[2]=substr($objWorksheet->getCellByColumnAndRow(7,2),-4);
			//echo "141 =>".$tahun[0]."<br/>";//EXIT;
			// Reader Excell End
			//echo "row: ".$highestRow."<br/>";	
			for ($i=3; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();				 
				}
				$str="";
				$query="";
				$empid="";
				$emplv=0;
				$tahunmin=array();
				$tahuntake=array();
				$tahunlock=array();
				$tahunborn=array();
				$hal="Import Data Leave History";		
				
				for ($j=0;$j<=21;$j++){
					switch ($j) {
						// 0 dept, 1 nama, 2 nik, 3 joindate, 4 born leave, 5 2thn lalu, 6 1thn lalu, 
						//7 thn skr, 21 sisa cuti tahun sekarang
						case 2:	
							$nik=$value[$j];
							$S="SELECT * FROM `tbempinfa` WHERE `NIK`='$nik'";
							//echo "166 ".$S."<br/>";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,MYSQLI_ASSOC);
							$empid=$D['empid'];
							$named=$D['firstname']." ".$D['midname']." ".$D['lastname'];
							$named=trim($named);
							$empstsid=$D['empstsid'];
							
							if($empstsid=="2,Permanent") { 
								$emplv=1; 
								$hiredate=$D['hiredate'];
								
							}elseif($empstsid=="1,Contract") { 
								$emplv=1; 
								$hiredate=$D['pointofdate'];
								
							}
							//$hiredate=$D['pointofdate'];
							$tahunborn[0]=$tahun[0]."-".substr($hiredate,5,2)."-".substr($hiredate,8,2);
							$tahunborn[1]=$tahun[1]."-".substr($hiredate,5,2)."-".substr($hiredate,8,2);
							$tahunborn[2]=$tahun[2]."-".substr($hiredate,5,2)."-".substr($hiredate,8,2);
							
							break;									
						case 5:
							$tahunmin[0]=($value[$j] == "")? 0: $value[$j]; //sisa
							$tahunlock=($tahunmin[0] == 0)? "1": "0"; //abis,angus
							$tahuntake[0]=6-$tahunmin[0]; //terambil
							break;
						case 6:
							$tahunmin[1]=($value[$j] == "")? 0: $value[$j];
							$tahunlock[1]=($tahunmin[1] == 0)? "1": "0";
							$tahuntake[1]=6-$tahunmin[1];
							break;
						case 7:
							$tahunmin[2]=6;//($value[$j] == "")? 0: $value[$j];
							$tahunlock[2]="0";//($tahunmin[2] == 0)? "1": "";
							$tahuntake[2]=0;//6-$tahunmin[2];
							break;
						case 21:
							$sisathnini=$value[$j];
							echo "210 =>".$sisathnini."<br/>";
							
						default: 
							break;									
					}
				}//end for
				
				if($empid<>"" && $emplv==1){
					for ($x=0;$x<=2;$x++){						
						$emplvx=$emplv;
						//echo "214 ".$empid." ".$emplvx."<br/>";
						$mk=0;
						$diff  = date_diff(date_create($hiredate), date_create($tahunborn[$x]));
						$mk=$diff->y;
						If($tahunborn[$x] > Date('Y-m-d')) {
							$tahunborn[$x] = ""; //jika thn lahir""
							$emplvx=0;
						}
						if($tahunmin[$x]=="0"){ //jika sisa cuti ""
							$emplvx=0;
						}
						if($empstsid=="1,Contract" && $mk < 10) {
							$emplvx=0; //jika kry kontrak mk > 10 tahun
						}
						if($tahun[$x]==date('Y') && $sisathnini<=5) {
							$tahunmin[$x]=$sisathnini;
							$tahuntake[$x]=6-$sisathnini;
						}
							
						//echo "236 ".$empid." ".Date('Y-m-d')." ".$tahunborn[$x]." ".$hiredate." ".$tahunmin[$x]." ".$mk." ".$empstsid." = ".$emplvx."<br/>";//exit;
						if ($emplvx==1){							
							
							//update sisa cuti tahun ini
							$stremp="Update `tbempinfa` SET `leavecredits`='$sisathnini' WHERE empid='$empid'";
							$hasil=sql_query($stremp);
							
							$str="SELECT * FROM tbempleavehis WHERE empid='$empid' and yearlv='$tahun[$x]'";
							$sq=sql_query($str);
							$r=sql_fetch_array($sq,MYSQLI_ASSOC);
							if($r){
								$qry="UPDATE `tbempleavehis` SET `take`='$tahuntake[$x]',`rest`='$tahunmin[$x]', 
								`balance`='$tahunmin[$x]',`birth`='$tahunborn[$x]',`join`='$hiredate', 
								`locked`='$tahunlock[$x]',`empstsid`='$empstsid',`mkth`='$mk',
								`update`='".date('Y-m-d H:m:s')."',`username`='$keico_username'";
								$qry.=" WHERE empid='$empid' and yearlv='$tahun[$x]'";
								
								//echo "218 ".$qry."<br/>";//exit;
								$hasil=sql_query($qry);
								
							}else{
								$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
								`birth`, `join`, `locked`,`empstsid`,`mkth`, `update`, `username`) VALUES 
								('$empid', '$tahun[$x]', '6', '$tahuntake[$x]', '$tahunmin[$x]', '$tahunmin[$x]','$tahunborn[$x]', 
								'$hiredate', '$tahunlock[$x]','$empstsid','$mk', '".date('Y-m-d H:m:s')."', '$keico_username')";
								
								//echo "227 ".$qry."<br/>";//exit;
								$hasil=sql_query($qry);
							}
							
							
							//$hasil=sql_query($qry);					
							if ($hasil){
								$yes++;
							}else{
								$no++;
							}
							
						} //jika tgnlhr cuti<>"" dan sisa<>""
						
					} //fortahun loop
				} //jika isi excell tidak kosong 
			} 
		}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbemplistleave.php'>Click Me</a> if you want go to page ''Import leave '' again.. <br/>";
				echo $msgErr."<br/>";
				Log_User("-----", $hal, "-----");
			}

	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Master Employee Leave</title>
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
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Leave List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistleave.php&page=1" enctype="multipart/form-data">
	<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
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
								<strong>Category</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Active</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Annual Leave</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Leave Credits</strong>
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

		$FROM="`tbempinfa`";
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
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
			$order="`tbempinfa`.`firstname`";
			$sort="ASC";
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

  	$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
			`leavecredits`, `annualleave`
			from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
						
			$Q=sql_query($query);
			$i=0;
						
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$i++;
				
				
				
			//echo $query;
			
			/*$listview=new listview();
			$listview->query($query);
			$listview->keylist("empid");
			$listview->actionlist(true, true, true);
			$listview->sortlist($order . " " . $sort);
			$listview->captionlist("userid,nik, full name,division, department,position,Category,status,active");
			$listview->print_list();*/
			?>
					<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									
									<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
									<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<a href="?menu=tbemplistleave.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['nik'];?>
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
										echo $D['empactive'];
									?>
								</td>
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['annualleave'];
									?>
								</td>
								
								<td width="150" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['leavecredits'];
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
</form>
</body>
</html>
