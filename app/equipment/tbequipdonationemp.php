<?php
	
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
  	include "function_file/function_crypt.php";		
	
	getSystem();

	$valuemenu="tbequipdonationlist.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Request Donation From";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}
	
	setMyCookies("token_sesi_ovt", "true");
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$filter_active="Active";
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	sql_query("ALTER TABLE `tbequipdonationemp` ADD `nominal` varchar(255)");
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		//if(strtolower($ACCESS["useraccess"]) == "admin"){ 
		if(strtolower($ACCESS["useraccess"]) == "admin" || strtolower($ACCESS["useraccess"]) == "sri" || strtolower($ACCESS["useraccess"]) == "siti" || strtolower($ACCESS["useraccess"]) == "dodi"){
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("empidcookies") != "") {
		$empid=getMyCookies("empidcookies");
		$tgl=getMyCookies("datetcookies");
	}
	 	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($_GET["action"])=="selected" ){
		$datet=$_POST['datet'];
		//$donationgrp=$_POST['donationgrp'];
		$donationgrp=$_POST['select'];
		
	}elseif($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		//$donationgrp=$_POST['donationgrp'];
		$donationgrp=$_POST['select'];
		$descr=$_POST['descr'];
		$input_edit=$_POST['input_edit'];
		$num=$_POST['numpad'];
		$nominal=$_POST['nominal'];
		//echo "93 ".$donationgrp." - ".$datepicker." -- ".$input_edit."<br/>";exit;
		$Lock=0;
		if($Lock==0){
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				if($donationgrp==""){
					echo "<script language='javascript'>alert('Donation Name Cannot Empty!');</script>";
				}else{
					if($input_edit<>""){
						save();
						echo "<script language='javascript'>window.location.href='?menu=tbequipdonationlist.php';</script>";
					}else{
						$Arr_ex=explode(",",$_POST['txtContent']);
						$Arr_Uniq=array_unique($Arr_ex);
						$Juml_arr=max(array_keys($Arr_Uniq));
						
						$date_lock="";
						$Sukses="";
						for($AA=1;$AA<=$Juml_arr;$AA++){
							$empid=trim($Arr_Uniq[$AA]);
							$datepicker=$_POST['datepicker'];
							
							save();
							$Sukses="1";
									
							list($a, $b, $c)=explode("-", $datepicker);
							$datepicker=date("Y-m-d", mktime(0, 0, 0, $b, $c + 1, $a));
								
						}
						
						$filter_division=$_POST['filterdiv'];
						$filter_dept=$_POST['dptFilter'];
						$filter_cat=$_POST['filtercat'];
						
						if($Sukses=="1"){
							echo "<script language='javascript'>alert('Save process success');</script>";
						}
					}
				}
			}
		}
		
	}else{
		//echo "masuk "."<br/>";
		$empid=$_GET['id'];
		$datepicker=$_GET['tgl'];
		$donationgrp=$_GET['donation'];
		
		$query="SELECT * FROM `tbequipdonationemp` WHERE `empid`='$empid' AND `datet`='$datepicker' AND `donationgrp`='$donationgrp'";
		//echo "143 ".$query."<br/>";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		
		if($r){
			$descr=$r['descr'];
			$descr=trim($descr);
			$app1=$r['approved'];
			$app2=$r['approved2'];
			$nominal=$r['nominal'];
		}
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_GET['action']=="change"){
		$donationgrp=$_POST['donationgrp'];
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$input_edit=$_POST['input_edit'];
		$filter_division=$_POST['filterdiv'];
		$filter_dept=$_POST['dptFilter'];
		$filter_cat=$_POST['filtercat'];
		$filtersts=$_POST['filtersts'];
	}

	function save() {
		global $msg;global $empid;global $datepicker;global $donationgrp;
		global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $nominal;
		
		
		if(getMyCookies("empidcookies") != "" && getMyCookies("datetcookies") != "" && getMyCookies("donationtcookies") != ""){ 
			if ($fndmenu > 0){
				if($arrmenuupd[$fndmenu] == "c"){			
					$query="SELECT * FROM `tbequipdonationemp` WHERE `empid`='" . getMyCookies("empidcookies") . "' AND `datet`='" . getMyCookies("datetcookies") . "' AND `donationgrp`='" . getMyCookies("donationtcookies") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);	
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized == 1){	
				/*if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}*/
				if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri" || strtolower($keico_username) == "siti" || strtolower($keico_username) == "dodi"){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";
				}
				
				$sqlquery="UPDATE `tbequipdonationemp` SET `datet`='$datepicker', `donationgrp`='$donationgrp', 
						  `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username', `empid`='$empid',`nominal`='$nominal'{$UPD}"; 	
				
				$sqlquery.=" WHERE `empid` ='$empid' AND `datet`='$datepicker'"; 
				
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
				$query="SELECT * FROM `tbequipdonationemp` WHERE `empid`='$empid' AND `datet`='$datepicker' AND `donationgrp`='$donationgrp'";
				//echo "225 ".$query."<br/>";//exit;
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){		
					/*if($APPROVED == 1){
						$INS1=", `approved`, `acc`, `date_acc`";	
						$INS2=", '', '', ''";
						// reduce_leave(); di hidden pengurangan di list saat approve
					}*/
					if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri"){
						$INS1=", `approved`, `acc`, `date_acc` , `approved2`, `acc2`, `date_acc2`";	
						$INS2=", 'c', '$keico_username', '$now', 'c', '$keico_username', '$now'";
					}
					
					$sqlquery="INSERT INTO `tbequipdonationemp`(`empid`, `datet`, `donationgrp`, 
							  `descr`, `updateid`, `username`,`nominal`{$INS1}) VALUES ('$empid', '$datepicker', 
							  '$donationgrp', '$descr', '$now', '$keico_username','$nominal'{$INS2} )";
				}else{
					if(strtolower($keico_username) == "admin" || strtolower($keico_username) == "sri"){
						$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='$keico_username', `acc2`='$now', `date_acc2`='$now'";
					}
					
					$sqlquery="UPDATE `tbequipdonationemp` SET `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username' {$UPD}"; 	
				
					$sqlquery.=" WHERE `empid` ='$empid' AND `datet`='$datepicker' AND `donationgrp`='$donationgrp'"; 
				}
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		echo "259 =>".$sqlquery."<br/>";//exit;
		
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
					$cek=send_request_approval("donation",$empid);
					
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}				
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
		
		
	}
			
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>	
<html>
<head>
    <title>Equipment -> Request Donation</title>
    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
	<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="common/script/select2.full.min.js"></script>
    <script language="javascript">
        $(function() {
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			cek_donation();
			
			$('#myTable').DataTable({
				"searching": false,
				"paging": false,
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select><option value=""> '+$(column.header()).html()+'</option></select>')
							.appendTo( $(column.footer()).empty() )
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex(
									$(this).val()
								);

								
							});
						
						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});

			contentList();
			
        });

       function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
        }
		
		
		function alert_ec(){
			alert('Please choose type Donation first!');
		}
			        
        function gotoLocation(varLink){
            window.location=varLink;	
        }
        
        function changeBG(varID, varEvent){
            var IDBG=document.getElementById(varID);
            
            if (parseInt(varEvent)==1){
                IDBG.style.background="#F5F5F5";
            }else{
                IDBG.style.background="#FFFFFF";
            }
        }
        
        function tanyasave(){
            var id=document.getElementById("empid").value.replace(" ", "");
            
            if (id!=""){
                if(confirm("are you sure want save this data ?!")){
                    return cekDate("datepicker");
                }else{
                    alert('Required is empty..');
                    return false;
                }
            }else{
                alert('Required is empty..');
                return false;
            }
        }
        
        function showDefault(){//
            document.getElementById("container").style.visibility="visible";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
        }
        
        function showFind(){//
            document.getElementById("container").style.visibility="hidden";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
        }
        
        function myOpenWindow() {
            myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
        }
		
		function checkAll(varObj, varCount){
		
		for (i=1;i<=varCount;i++){
			if (document.getElementById(varObj+"("+i+")")){	
				var box=document.getElementById(varObj+"("+i+")").checked;
				// alert(box);
				
				if (box == false){
					// alert(box);
					document.getElementById(varObj+"("+i+")").checked = true;
					var chk = document.getElementById("empid_up"+i).value;	
					var OldText=$('#txtContent').val().trim();
					var CHK2=OldText + "," + chk;
					$('#txtContent').val(CHK2);
					
				}
			}
			var ty=1;
		}
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+"("+i+")").checked;
			// alert(box);
			// if (box == true){
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj+"("+i+")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			// }
		}
	}
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		var filteractiv=$("#filteractiv").val().trim();
		var filtersts=$("#filtersts").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"app/equipment/loaddatadonation.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&filteractiv="+filteractiv+"&filtersts="+filtersts+"&txtarea="+txt,
			success:function(data){
				// alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}

	function keyUp(){
		//alert('sss');
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		var filteractiv=$("#filteractiv").val().trim();
		var filtersts=$("#filtersts").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			//alert('aa');
			type:"POST",
			url:"app/equipment/loaddatadonation.php",
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&filteractiv="+filteractiv+"&filtersts="+filtersts+"&txtarea="+txt,
			success:function(data){
				//alert(data);
				$('#tbodymytable2').html(data);
			}
		});
	}
	
	function inptotext(varCount){
		// alert(varCount);
		var T=document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText=$('#txtContent').val().trim();
		var CHK2=OldText + "," + T
		
		if(Chk==true){
			document.getElementById("txtContent").value=CHK2;
		}else{
			var rep = OldText.replace(","+T, "");
			document.getElementById("txtContent").value=rep;
		}
	}

    </script>
</head>

<?php if(!isset($load)){$load="";} ?>

<body <?php echo $load;?>>
<p class="title_top_content">Request Donation</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbequipdonationemp.php&action=change&id=<?php echo $_GET['id'];?>" name="frmTAS">
	<div id="container" style="float:left;">

<?php
	if($_GET['action']<>"edit"){
?>
		<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
			&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
		</div>				
		<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left;width:90%; ">
			<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;

			Filter  &nbsp;&nbsp;
			Division :
			<select onChange="keyUp()" id="filterdiv" name="filterdiv">
				<option></option>
				<?php 
					$S="select * from `tbtdivisiona` ORDER BY divisionname";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						$dpta=$D['divisionid'].",".$D['divisionname'];
						
						if($dpta==$filter_division){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $dpta;?>" <?php echo $ya;?>><?php echo $D['divisionname'];?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Dept :
			<select onChange="keyUp()" id="dptFilter" name="dptFilter">
				<option></option>
				<?php 
					$S="select * from `tbtdepta` ORDER BY deptname";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q,1)){
						$dpt=$D['deptid'].",".$D['deptname'];
						if($dpt==$filter_dept){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $dpt;?>" <?php echo $ya;?>><?php echo $D['deptname'];?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Category :
			<select onChange="keyUp()" id="filtercat" name="filtercat">
				<option></option>
				<?php 
					$arrCategory=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
					for($i=1; $i <= count($arrCategory); $i++){
						$arrCategory_e=explode(",",$arrCategory[$i]);
						$arrCategory_name=$arrCategory_e[1];
						
						if($filter_cat==$arrCategory[$i]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $arrCategory[$i];?>" <?php echo $ya;?>><?php echo $arrCategory_name;?></option>
				<?php
					}
				?>
			</select>&nbsp;&nbsp;
			Status :
			<select onChange="keyUp()" id="filtersts"  name="filtersts">
				<option></option>
				<?php 
					$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Harian Lepas");
					for($i=1; $i <= count($arrStatus); $i++){
						$arrStatus_e=explode(",",$arrStatus[$i]);
						$arrStatus_name=$arrStatus_e[1];
						
						if($filter_sts==$arrStatus[$i]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $arrStatus[$i];?>" <?php echo $ya;?>><?php echo $arrStatus_name;?></option>
				<?php
					}
				?>
			</select> &nbsp;&nbsp;
			Active :
			<select onChange="keyUp()" id="filteractiv"  name="filteractiv">
				<option></option>
				<?php 
					$arractive=array(1 => "Active", "Not Active");
					for($i=1; $i <= count($arractive); $i++){
						$arractive_name=$arractive[$i];
						
						if($filter_active==$arractive[$i]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option value="<?php echo $arractive[$i];?>" <?php echo $ya;?>><?php echo $arractive_name;?></option>
				<?php
					}
				?>
			</select>
		</div>
 
		<div style="height:300px; width:900px; overflow:auto;">
			<table width="900" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						<table width="900" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th  height="30" align="left" style="<?php echo $border1;?>" width="10">
										<strong>Action</strong>
									</th>
									
									<th align="center" style="<?php echo $border1;?>">
										<strong>USER ID</strong>
									</th>
									<th align="center" style="<?php echo $border1;?>">
										<strong>NIK</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Full name</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Division</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Category</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Status</strong>
									</th>
									<th align="left" style="<?php echo $border1;?>">
										<strong>Active</strong>
									</th>
								</tr>
							</thead>
							<tbody id="tbodymytable2">
						
								
							</tbody>
							<input  name="numpad" value="<?php echo $i;?>" style="display:none"/>
							<input type="hidden" name="count" value="<?php echo $i;?>"/>
						</table>
					</td>
				</tr>
			</table>
		</div>
		
		<textarea id="txtContent" name="txtContent" style="display:none">
			<?php echo $txtContent=$_POST['txtContent'];?>
		</textarea>
		
<?php }else{ ?>
		<input type="text" name="input_edit" value="ada" style="display:none"/>
<?php }	?>

<div style="border:1px solid #CCC; width:930px; overflow:auto">
	<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
	<table width="930" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td height="30" colspan="2" class="title_in_box1">Donation Request Information</td>
		</tr>
		<tr>
			<td height="5" colspan="2"></td>
		</tr>
		
		<?php if($_GET['id'] <> ""){ ?>
		
		<tr>
			<td width="136" height="25"><strong>Employee ID</strong></td>
			<td width="700" ><span style="color:#F00000">
			<?php if($BROWS == 1){ ?>
				<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly />
			<?php }else{ ?>
				<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly />
			<?php } ?>
				<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
			</td>
		</tr>
		<tr>
			<td height="25"><strong>Full Name</strong></td>
			<td>
				<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
			</td>
		</tr>
		
			<?php }// for $_GET['id'] ?>
	  
		<tr>
			<td width="136" height="25"><strong>Date</strong></td>
			<td>
				<?php	if(strtolower($_GET["action"]) == "edit"){	?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" readonly >
							<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" align="top" readonly type="hidden">
				<?php	}else{ ?>
							<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
							<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				<?php	}	?>
			</td>
		</tr>
		<tr>
			<td height="25"><strong>Donation Name</strong></td>
			<td>
				<?php	if(strtolower($_GET["action"]) == "edit"){	?>
							<input name="select" type="text" id="donationgrp"  value="<?php echo $donationgrp; ?>" size="50" readonly />
				<?php
							$sqlquery="SELECT * FROM `tbequipdonation` WHERE `donationgrp`='$donationgrp'";
							$Rquery=sql_query($sqlquery);					 
							$data=sql_fetch_array($Rquery, MYSQLI_ASSOC);
							$donationgrpvl=$data['fixamount'];
							
							if($nominal==""){
								$nominal=$donationgrpvl;
							}
							
				?>
							&nbsp; Nominal Donation : &nbsp; <span><input name="nominal" type="text" value="<?php echo $nominal; ?>"/></span>
				
				<?php	}else{	?>					
							<select name="select" id="donationgrp" onchange="cek_donation();">
								<option value=""></option>
				<?php
									$sqlquery="SELECT * FROM `tbequipdonation` order by donationgrp";
									$Rquery=sql_query($sqlquery);					 
									while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
										$donationgrpnm=$data['donationgrp'];
										$donationgrpvl=$data['fixamount'];						  
										$ya=strtolower($donationgrp) == strtolower($donationgrpnm)? " selected": "";							
										echo "<option value='$donationgrpnm'{$ya}>".$data['donationgrp']. "</option>";
									}	
				?>
							</select> &nbsp; Nominal Donation : &nbsp; <input class="vfixdonation" name="nominal" type="text"/>
							<input type="hidden" name="fixdonation" id="fixdonation" />
				<?php	}	?>
			</td>
		</tr>
		<tr>
			<td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;">
				<strong>Description</strong>
			</td>
			<td>
				<?php if(!isset($descr)){$descr="";} ?>
				<input name="descr" type="text" id="descr"  value="<?php echo $descr; ?>" size="100"/>
			</td>
		</tr>
		<tr>
			<td height="5"></td>
			<td></td>
		</tr>
	</table>
</div>

<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:930px; overflow:hidden;">
	<table width="930" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td height="30" class="title_in_box2"></td>
		</tr>
		<tr>
			<td height="5"></td>
		</tr>
		<tr>
			<td>
				<?php
					$query="SELECT `approved`, `approved2` FROM `tbequipdonationemp` WHERE `empid`='$empid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
					if (($app1=="c" or $app2=="c") || ($app1=="u" || $app2=="u")){		
					} else {
				?>
						<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
				<?php } ?>

				<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbequipdonationlist.php'" class="button_delete">
				<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
				<span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
			</td>
		</tr>
		<tr>
			<td height="5"></td>
		</tr>
	</table>
</div>

</div>
</form>

<script>
	$(document).ready(function(e) {
        $("select[name='select']").change(function(){
			cek_donation();
		});
		
		//cek_donation();
    });
		
	function cek_donation(){	
		//alert($("select[name='select']").val());
		$.ajax({
			url: 'ajax.php?menu=fixamountdonationgrp&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				// $(".vfixdonation").html(data);
				// alert(data);
				$("#fixdonation").val(parseInt(data));//
				$(".vfixdonation").val(data);//
			}
		});
	}
 		

</script>
</body>
</html>
