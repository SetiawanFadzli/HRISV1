<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$norequest=$_GET["norequest"];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	if(empty($norequest)){
		$norequest="*";
		$topic="*";
	}else{
		$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$topic=$r['topic'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	$from_years=date('Y');
	$from_month=date('m');
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Training Attendance Report</title>
<?php echo $grabber;?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
			<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
			<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
			<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<script language="javascript">
	$(document).ready( function () {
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
	});
	function cekForm(){
		var norequest=document.getElementById("norequest").value;	
		if(norequest.replace("*", "") == ""){
			alert ('Select No. Request First..');
			return false;
		}else{
			return true;
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function viewList(){
		
		document.getElementById("controlFrm").style.visibility="visible";
		$("#controlFrm").show("slow");	
		
	}
	
	function hideList(){
		$("#controlFrm").hide("slow");	
		var A= document.getElementById("status_list_emp").value;
	
		$(".btn_select_"+A).css('visibility', 'hidden');
	}
	
	function tes(A){
		var count = document.getElementById('count').value;
		var superemp= document.getElementById('superemp'+A).value;
		var superemail= document.getElementById('superemail'+A).value;
		// alert(superemp);
		
		document.getElementById('supervisor').value=superemp;
		document.getElementById('emailspv').value=superemail;
		hideList();
		
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Attendance Report</p>
<form action="<?php  echo $uri;?>?menu=rpttraattendeearpt.php" method="post" name="frmTRA">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box1">Sorting Method</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" style="padding:0"><table width="843" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="121" height="27" class="asADS" scope="row"><strong>Employee</strong></td>
          <td width="340">
				<!--<input name="norequest" id="norequest" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $norequest; ?>" size="22" readonly="readonly" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"/>
				<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
				<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="supervisor" onKeyPress="return NotCharSpecial(event)" value="<?php echo $supervisor; ?>" size="25" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> />
				<input type="button" value="Search" name="btn_add" onClick="viewList();"/>
		  </td>
          <td width="362" rowspan="4" valign="top" style="color:#F00; line-height:20px; font-weight:bold">
         
          </td>
        </tr>
        <!--<tr>
			<td height="27">
				<strong>Department</strong>
			</td>
			<td>
				<select name="deptid" id="deptid" ">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' order by deptname";						
						$Rquery=sql_query($sqlquery);
						
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$deptName=$data['deptname'];
							$depts=$data['deptid'].','.$data['deptname'];
							$ono=array_search($deptName,$ArrDept);
							
							if($ono){
								$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
								echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
								
							}
						} 
					?>
				</select>
			</td>
		</tr>-->
        
        <tr>
        <td height="27" scope="row"><strong>Year</strong></td>
        <td><!--
			<select class="textbox" name="from_month" onChange="frmPayroll.submit();">
			<?php
				for($i=1;$i<=12;$i++){
					if($i==$from_month) $ya="selected"; else $ya="";
					echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
				}
			?>
			</select class="textbox">-->
          <select class="textbox" name="from_years" onChange="frmPayroll.submit();">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
          </select class="textbox"></td>
      </tr>
      </table></td>
      </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
</div>
<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View" >
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri; ?>?menu=rpttraattsa.php';frmTRA.submit();">
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Required
        </span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
 <?php// printListTra("frmTRA");?>
 
 
 <div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:100px; left:180px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						
					
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none;" id="status_list_emp"/>
						<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								if(!isset($listarrdept)){		
									$listarrdept="";
								}
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if(!isset($depttra)){		
									$depttra="";
								}
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
								if(!isset($where)){		
									$where="";
								}
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}
				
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

									if(!isset($bgcolor)){		
										$bgcolor="";
									}
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<!--<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">-->
											<input type="button"  class="btn_select_1" class="button_add" value="Select" name="btn_add" onClick="tes('<?php echo $n;?>');"/>
											<!--<input type="button" style="visibility:hidden" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
											<input type="button" Value="Tes"/>-->
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php //echo $r['empid'];?>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
											<input type="text" onkeyup='CleanSpecialChar(this.value,this);' style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['email'];?>"/>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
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
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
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
