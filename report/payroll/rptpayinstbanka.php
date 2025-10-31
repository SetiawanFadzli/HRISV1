<?php
	set_time_limit(3600);
	include "function_file/function_getsys.php";
  	include "function_file/function_terbilang.php";
  	include "function_file/function_crypt.php";
  	include "function_file/function_paging.php";
	
	getSystem();	
	
	$username=getMyCookies("keico_username");
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$load="onLoad='changePeriode()'";
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$bank=$_POST['bank'];
		$page=1;
	}else if($_GET['action']=="change"){
		$companyid=$_POST['companyid'];
		$empid=$_POST["empid"];
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$process=$_POST['process'];
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		
	}else{		
		$deptid=getMyCookies('deptidpay');
		$titleid=getMyCookies('titleidpay');
		$date_slip=getMyCookies("datefrpay");
		$category=getMyCookies("categorypay");
		$from_month=substr($date_slip,5,2);
		$from_years=substr($date_slip,0,4);
		
		if(empty($from_month)) $from_month=date("m"); 
		if(empty($from_years)) $from_years=date("Y"); 
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_POST["view"] || $_POST["export"]){
		$empid=$_POST["empid"];	
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$process=$_POST["process"];
		$bank=$_POST['bank'];
		
		sql_query("drop table `rptpayinstbanka_".$keico_username."`");
		$query="create table `rptpayinstbanka_".$keico_username."` (empid char(15), name char(55), companyid char(51), ";
		$query.="divisionid char(39), deptid char(38), titleid char(38), datefr char(7), ";
		$query.="bankid char(30), accnumber char(30), accname char(30), salrypertrans int, ";
		$query.="bankamount char(30), terbilang char(255))";
		sql_query($query);
				
		$empid=str_replace("*","",$empid);
		$dept=str_replace("*","",$deptid);
		$title=str_replace("*","",$titleid);
		$bank=str_replace("*","",$bank);
		
		
		GetCuttOFF($from_years,$from_month,$process,$category,$cc);
		// GetCuttOFF($from_years,intval($from_month),$process);
		
		$datepicker=$cut1;
		$datepicker2=$cut2;
		
		// echo "Datepicker =>".$datepicker."<br/>";
		// echo "Datepicker2 =>".$datepicker2."<br/>";exit;
		
		if ($category<>'2,Operator'){
			$SQL_WHERE_STATEMENT="a.`typepayment`='2,transfer' ";
		}else{
			
		}
		
		if ($process==1){		
			$SQL_WHERE_STATEMENT=" b.`datefr`='$datepicker' AND b.`datetl`='$datepicker2'";
		}elseif($process==2){

			$SQL_WHERE_STATEMENT="(((a.`resigndate` BETWEEN '".$datepicker."' AND '".$datepicker2."') OR a.`resigndate` ='0000-00-00' 
				OR a.`resigndate` IS NULL) )";
		}elseif ($process==4){		
			$SQL_WHERE_STATEMENT=" b.`datestart`='$datepicker' AND b.`dateend`='$datepicker2'";
		}
		if (!empty($empid)){		    
			$SQL_WHERE_STATEMENT.=" AND a.`empid`='$empid'"; 
			
		}
				
		if (!empty($dept)){
			if (!empty($SQL_WHERE_STATEMENT)) {
				$SQL_WHERE_STATEMENT.=" AND a.`deptid`='$dept'";
			}else {
			    $SQL_WHERE_STATEMENT="a.`deptid`='$dept'";
			}
		}
		
		if (!empty($title)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND a.`titleid`='$title'";
			}else {
			    $SQL_WHERE_STATEMENT.="a.`titleid`='$title'";
			}
		}
		
		if (!empty($companyid)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND a.`companyid`='$companyid'";
			}else {
			    $SQL_WHERE_STATEMENT.="a.`companyid`='$companyid'";
			}
		}
		
		if ($category!=""){			
			if (!empty($SQL_WHERE_STATEMENT)) $SQL_WHERE_STATEMENT.=" AND ";
			$SQL_WHERE_STATEMENT.=" a.`empcatid` ='$category'";
		}

		if ($process!=2){
			$SQL_WHERE_STATEMENT.=" AND (a.`empactive`='Active')";	
		}
		
		
		// memasukan data
		$idx=0;
		$selectinproc="a.`empid`, b.`name`, b.`bankid`, b.`accnumber`, b.`accname`, b.`salrypertrans`, b.`bankamount`";
		
		$selectinemp="a.`companyid`, a.`divisionid`, a.`deptid`, ";
		$selectinemp.="a.`titleid`, a.`typepayment`";
		
		if ($process==1){		
			$query="SELECT ".$selectinproc.", ".$selectinemp." FROM `tbpayprocessa` b INNER JOIN `tbempinfa` a ON 
				b.`empid`=a.`empid` WHERE " . $SQL_WHERE_STATEMENT." ";
		}elseif ($process==2){
				$selectinproc="a.*, b.*";
				$query="SELECT ".$selectinproc.", ".$selectinemp." FROM `tbpayprocessa_thr` b INNER JOIN `tbempinfa` a ON 
					b.`empid`=a.`empid` WHERE " . $SQL_WHERE_STATEMENT . " and (datefr='".$datepicker."' and datetl='".$datepicker2."') and accnumber<>'' and b.ammount_thr<>'0'";
		}elseif ($process==4){
			if ($category=="1,Staff"){
				$query = "SELECT * FROM `tbpayprocessa_overtime_insentif_staff` a inner join `tbempinfa` b ON a.`empid`=b.`empid` INNER JOIN `tbemppersinfa` c ON a.`empid`=c.`empid` WHERE
				a.`datestart`='$datepicker' AND a.`dateend`='$datepicker2' and (a.shift2<>'0' or a.shift3<>'0' or a.shift1n2sabtu<>'0')";
				$query .= " AND (b.`empcatid`='$category' OR (b.`empcatid`='3,Harian Lepas' AND b.`deptid`='STPM,SATPAM' AND c.`genderid`='2,Female')) and b.accnumber<>''";
			}else{
				$selectinproc="a.*, b.*";
				$query="SELECT ".$selectinproc.", ".$selectinemp." FROM `tbpayprocessa_overtime` b INNER JOIN `tbempinfa` a ON 
					b.`empid`=a.`empid` WHERE " . $SQL_WHERE_STATEMENT . " and b.totalot<>'0'";
			}
		}	
		
		if ($category=="1,Staff" && $process==4){
			$query.=" ORDER BY b.`deptid`,b.`empcatid`,b.`firstname`";
		}else{
			$query.=" ORDER BY b.`deptid`,a.`firstname`";
		}
		
			//echo $query."<br><br>";die;
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql,MYSQLI_ASSOC)){
			$idx++;
			$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1,MYSQLI_ASSOC);
			if($dr) $vslry=$dr['viewsalary']; else $vslry="u";
							
			$query="SELECT * FROM `tbsecdenyviewa` a INNER JOIN `tbsecusernamea` b ON a.`grpdenyviewa` 
					= b.`grpdenyviewa` WHERE a.`empid`='$r[empid]' AND b.`username` = '$username' AND 
					b.`viewsalary`='c'";
			$sql1=sql_query($query);
			$data=sql_fetch_array($sql1,MYSQLI_ASSOC);
			$num1=sql_num_rows($sql1);
			if(strtolower($vslry) == "c"){ 
			  if($num1 > 0){ 
				  if(($data['empid']==$r['empid']) && strtolower($username)<>"admin")
					  $vslry="c"; 	
				  else
					  $vslry="u"; 
			  }else{
				  $vslry="c"; 
			  }
			}
			// echo "cek ".$vslry."<br>";
			if ($vslry=='c' || strtolower($username)=="everyone"){
				$gt_perrecord=0;
				$id=$r["empid"];
				$fullname=$r["firstname"]." ".$r["midname"]." ".$r["lastname"];
				
				list($a, $company)=explode(",",$r['companyid']);
				list($a, $division)=explode(",",$r['divisionid']);
				list($a, $dept)=explode(",",$r['deptid']);
				list($a, $title)=explode(",",$r['titleid']);
				
				$bankid=$r["bankid"];
				list($a, $b)=explode(",", $bankid);
				$accnumber=$r["accnumber"];
				$accname=$r["accname"];
				$salrypertrans=floatval($r["salrypertrans"]);
				
				
				if ($process==1){		
					$bankamount=round(floatval(decrypt($r["bankamount"])));
				}elseif ($process==4){		
					if ($category=="1,Staff"){
						$gt_perrecord=$r["val_krsama20jam_ot"]+$r["val_20smpai50jam_ot"]+$r["val_lbih50jam_ot"]+$r["val_all_transport"]+$r["val_all_meal"]+$r["val_all_shift2"]+$r["val_all_shift3"];	
					}else{
						$gt_perrecord=$r["value_ot"]+$r["val_all_transport"]+$r["val_all_meal"];
					}
					
					// echo "nama ".$fullname." hasil ".$gt_perrecord."= ".$r["value_ot"]."+".$r["val_all_transport"]."+".$r["val_all_meal"]."<br>";
					$bankamount=round(floatval(($gt_perrecord)));
				}elseif ($process==2){	
					$bankamount=round(floatval(($r['ammount_thr'])));
				}
				//echo "empid ".$data['empid']." bank ".$bankid." accname ".$accname." bankamount ".$bankamount."<br>";
				if ($process==1){		
					if (!empty($bankid) && !empty($accname)  && $bankamount > 0){
						$simpan=1;	
					}else{
						$simpan=0;
					}
				}else{
					$simpan=1;
					if ($accname==""){
						$accname=$fullname;
					}
				}
				
				if ($simpan==1){
					$query="insert into `rptpayinstbanka_".$keico_username."` values ('$id', '$fullname', ";
					$query.="'$company', '$division', '$dept', '$title', '$dateprc', '$bankid', ";
					$query.="'$accnumber', '$accname', '$salrypertrans', '".encrypt($bankamount)."', '";
					$query.=encrypt(Terbilang($bankamount))."')";					
					// echo "idx ".$idx."==>".$query."<br>";
					sql_query($query);
				}	
			}
		}
		// exit;
		// echo "selesai";exit;
		setMyCookies("empid", $empid);
		setMyCookies("from_month", $from_month);
		setMyCookies("from_years", $from_years);
		setMyCookies("category", $category);
		setMyCookies("deptid", $deptid);
		setMyCookies("titleid", $titleid);
		setMyCookies("companyid", $companyid);
		setMyCookies("process", $process);
		setMyCookies("cc", $cc);
		
		setMyCookies("datepicker", $datepicker);
		setMyCookies("datepicker2", $datepicker2);
		
		if($_POST["export"]){ 
			include "export/bankpayment.php";
			// header("location:".$uri."?menu=rptpayinstbankarpt.php&export=excel");
		}else{
			header("location:".$uri."?menu=rptpayinstbankarpt.php");
		}
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>
<title>Payroll -> Bank Payment Instruction</title>
<?php echo $grabber;?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}

	//            tabel lookup employee
	$(function () {	
		$('#lookup').DataTable({			
			"order": [[ 1, "asc" ], [2, "asc" ]]
			}
		);
	});

	

	//lookup
	$(document).on('click', '.pilih', function (e) {
		document.getElementById("empid").value = $(this).attr('data-empid');	
		document.getElementById("name").value=$(this).attr('nama');
		document.getElementById("divisionid").value=$(this).attr('divid');
		document.getElementById("deptid").value=$(this).attr('dept');

		//document.getElementById("titleid").value=$(this).attr('postid');
		document.getElementById("category").value=$(this).attr('empcatid');
		$('#myModal').modal('hide');
	});

</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Bank Payment Instruction Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayinstbanka.php&action=change" runat="server" method="post">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
       <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" id="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
		<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
		<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>
        <?php
			}else{
		?>
        <input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" id="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
	  <tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $compName</option>";
				}
			}
		?>
        </select>
		<?php
			}
		?>
        </td>
		</tr>
		<?php
			if(getMyCookies("keico_username")<>"everyone"){
		?>
			  <tr>
				<td height="27"><strong>Division</strong></td>
				<td>
				<select name="divisionid" id="divisionid"><!-- onChange="frmPayroll.submit();">-->
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$divName=$data['divisionname'];
						$divs=$data['divisionid'].','.$data['divisionname'];
						$ketemu=array_search($divName,$ArrDiv);
						if($ketemu){
							$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
							echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
						}
					} 
				?>
				</select>
				</td>
			  </tr>	  
			  <tr>
				<td height="27" valign="middle"><strong>Department</strong></td>
				<td>
				<select name="deptid" id="deptid"><!-- onChange="frmPayroll.submit();">-->
				<option value="">*</option>
				<?php 
					//$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ORDER BY `deptname` ASC";
					$sqlquery = "SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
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
			  </tr>
			  
		<?php
			}
		?>
      <tr>
		<td width="123" height="27" scope="row"><strong>Category</strong></td>
		<td width="713"><select name="category" id="category" onChange="frmPayroll.submit();"><!--onChange="changePeriode();">-->
		  <option value="">==Select One==</option>
		  <?php										
			$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
			for ($i=1; $i <= count($arrcat); $i++){								
				$categoryid=$arrcat[$i];
				$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
				echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
			}
		?>
		  </select>
		  <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
		  </td>
	</tr>
      <tr>
					<td height="27" scope="row"><strong>Process</strong></td>
					<td><select class="textbox" name="process" onChange="frmPayroll.submit();">
					  <?php
					$processes=array(1 => "Salary Slip","THR","Bonus","Overtime");
					for ($i=1;$i<=4;$i++){
						$ya=($process==$i)?"selected":"";
						echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
					}
				  ?>
					</select class="textbox">
				  
				  </tr>
				  
				  <tr>
					<td height="27" scope="row"><strong>Date</strong></td>
					<td>
					<select class="textbox" name="from_month" onChange="frmPayroll.submit();">
					<?php
					for($i=1;$i<=12;$i++){
						if($i==$from_month) $ya="selected"; else $ya="";
						echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
					}
					?>
					</select class="textbox">
					<select class="textbox" name="from_years" onChange="frmPayroll.submit();">
					<?php
					for($i=1995;$i<=date("Y") + 1;$i++){
						if($i==$from_years) $ya="selected"; else $ya="";
						echo "<option value=\"$i\" $ya> $i</option>";			
					}
					?>
					</select class="textbox">
					</td>
				  </tr>
				  
				  <tr>
					<td height="27" scope="row"><strong>Cut OFF</strong></td>
					<td><?php echo $cutoff;?><select class="textbox" name="cutoff">
					  <?php
					  
						$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years' order by datetl";
						$RCek=sql_query($qq);
						while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
							$idx=$datac['idx_data'];
							$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']));
							$ya=($cutoff==$idx)?"selected":"";
							echo "<option value=\"$idx\" $ya> ".$cc."</option>";
						}
				  ?>
					</select class="textbox">         
				  </tr>
      <tr>
        <td height="5" colspan="2"></td>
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return validData();" />
        <input type="submit" name="export" id="export" value="Export to Excel"  class="button_delete" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpayinstbanka.php';">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    		<div class="modal-dialog" style="width:800px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Look UP Employee</h4>
					</div>

					<div class="modal-body">
						<table id="lookup" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>" divid="<?php echo $key['divisionid']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>

										<td><?php 
											$post=explode(",",$key['positionid']);
											echo $post[1]; ?>
										</td>
										
										<td><?php 
											$empc=explode(",",$key['empcatid']);
											echo $empc[1]; ?>
										</td>			
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>  
					</div>


					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				  </div>
			</div>
		</div>
		<!--- end modal -->

<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
