<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();

	$process=0;
	if ($_POST['preview'] || $_GET['action']=='change'){
		$empid=	str_replace("*", "", $_POST['empid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$titleid =  str_replace("*", "", $_POST['titleid']);
		$from_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
		$from_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
		$wa = $_POST['workarea'];
		if($_POST['preview']){
			$from_date = "01";
			$startdate=$from_years."-".$from_month."-".$from_date;	
			$countday=cal_days_in_month(CAL_GREGORIAN, $from_month+0, $from_years+0);	
			$to_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
			$to_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
			$to_date = intval($countday);	
			$enddate=$to_years."-".$to_month."-".$to_date;
			
			$datepicker=$startdate;
			$datepicker2=$enddate;
			
			$deptids = $_POST['deptid'];
			// echo "40 =>".print_r($deptids)."<br/>";
			// echo "42 =>".count($deptids)."<br/>";
			
			$cc=0;
			$deptid='';
			$deptxx='';
			/*if (count($deptids)==1){
				echo '<script>alert("Please checklist department more than one");</script>';				
			}*/
			foreach ($deptids as $depts=>$value) {
				$cc++;
				
				if ($cc>1 && $cc<count($deptids)){
					// echo "dd";
					$deptxx.=",'".$value."'";
				}elseif($cc==1){
					if(count($deptids)==1){
						$deptxx.=$value;
					}else{
						$deptxx.=$value."'";
					}
				}else{			
					$deptxx.=",'".$value;
				}
				
				
			}
			$deptid=$deptxx;
			
			// echo "69 =>".$deptid."<br/>";
			setMyCookies("criteria", "absent");			
			setMyCookies("month_graphics", $from_month);
			setMyCookies("year_graphics", $from_years);
			setMyCookies("company_graphics", $companyid);
			
			// if (count($deptids)>1){			
				ExecuteData("graphic", 1);
				// exit;
				if(count($deptids)==1){
					$deptid=str_replace("'","");
				}
				
				// echo "75 =>".$deptid."<br/>";
				
				echo "<script>window.location='$uri?menu=graphabsentagrp.php&startdate=$startdate&enddate=$enddate&companyid=$companyid&division=$divisionid&deptid=$deptid&empid=$empid';</script>";			
				exit;
			// }
		}
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}

	if(strtolower($keico_username)=="everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `tbempinfa`.`empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	
	if ($to_years=='') $to_years = date("Y");
	if ($to_month=='') $to_month = date("m");
	if ($to_date=='') { 
		$to_date = (int)date("d");		
		$to=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	} //endif

	$from=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	if ($from_years==''){ $from_years=substr($from,0,4);}
	if ($from_month==''){ $from_month=substr($from,5,2);}
	if ($from_date=='') {
		$from_date =(int)date("d");		
		$from=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));
	}//endif
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics -> Not Present</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="block";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function Tanya(){
		var a=document.getElementById("companyid").value.replace(" ","");
		if(a ==""){
			alert('Please select Company First......');
			return false;
		}else {
			return showWait();
		}
		
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Absent (Graphic)</p>
<form action="<?php echo $uri;?>?menu=graphabsenta.php&action=change" method="post" name="frmGraph" id="frmATTS" runat="server">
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
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>

      
      <tr style="display:none;">
        <td width="150" height="27" valign="middle"><strong>Company</strong></td>
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="companyid" id="companyid" onChange="frmGraph.submit()">
        <?php 
			$comp= explode(",", $companyids);
			$i=0;
			
			$sqlquery="SELECT * FROM `tbtcompanya`";
			$Rquery=sql_query($sqlquery);
			
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				// $find=array_search($compName,$ArrComp);
				// if($find){
					$ya=($companys == $companyid)?"selected":"";
					echo "<option value='$companys' $ya>$compName</option>";
				// }
			} 
		?>
        </select><?php } else {?>
        	<input type="text" id="companyid" name="companyid" value="<?php echo $companyid;?>" readonly>
        <?php } ?>
         <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
	  <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="divisionid" id="divisionid" onChange="frmGraph.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona`";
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
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <?php
        	if((strtolower($keico_username) == "everyone") || ($empid<>"*")){
		?>
        <input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
				if ($divisionid!=''){
					$sqlquery="SELECT DISTINCT `deptname`,`deptid` FROM `tbtdepta` where `branchfrid`='$divisionid' order by deptname";
				}else{
					$sqlquery="SELECT DISTINCT `deptname`,`deptid` FROM `tbtdepta` order by deptname";
				}
				$Rquery=sql_query($sqlquery);
				echo '<table>';
				$i=0;
				while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
					$i++;
					$deptName=$data['deptname'];
					$depts=$data['deptid'].','.$data['deptname'];
					if ($i==1 || $i==4 || $i==7 || $i==10 || $i==13 || $i==16 || $i==19 || $i==22 || $i==25 || $i==28 || $i==31 || $i==34 || $i==37 || $i==40 ){
						echo '<tr>';
					}
					echo '<td><input type="checkbox" name="deptid[]" value="'.$depts.'">'.$data['deptname'].' &nbsp &nbsp</td>';
					
					if ($i==3 || $i==6 || $i==9 || $i==12 || $i==15 || $i==18 || $i==21 || $i==24 || $i==27 || $i==30 || $i==33 || $i==36 || $i==39 ){
						echo '</tr>';
					}
				}
				
				echo "</table><br>";
		?>
        <!--<select name="deptid" id="deptid" onChange="frmGraph.submit();">
        <option value="">*</option>-->
        <?php 
			/*$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} */
		?>
        <!--</select>-->
        <?php
			}
		?>
        </td>
      </tr>	
	  <tr style="display:none;">
        <td height="27"><strong>Working Area</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="workarea" id="workarea" value="<?php echo $workarea; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="workarea" id="workarea">
            <option value="">*</option>
            <?php 
				$ada=0;
				if (($divisionid<>"") && ($deptid=="")){
					$sqlquery="SELECT DISTINCT(`placeofjob`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `placeofjob` ASC";
					$ada=1;
				}else if (($divisionid<>"") && ($deptid<>"")){
					$sqlquery="SELECT DISTINCT(`placeofjob`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `placeofjob` ASC";;
					$ada=1;
				}else{
					$sqlquery="SELECT DISTINCT(`placeofjob`)  FROM `tbempinfa` ORDER BY `placeofjob` ASC";
					$ada=0;
				}
				if ($ada==1) {
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$wa=$data['placeofjob'];
							$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
							echo "<option value='$wa' $ya> ".$data['placeofjob']."</option>";
					} 
					
				}else{
					$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
					$sqlquery="SELECT DISTINCT(`placeofjob`) as worka FROM `tbempinfa` order by worka";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 				
						$wa=$data['worka'];				
						$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
						echo "<option value='$wa' $ya> ".$data['worka']."</option>";
						
					} 
				}
		?>
            </select>
        <?php
			}
		?>
        </td>
      </tr>	  
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
			for($i=1;$i<=12;$i++){
				if (empty($from_month)){$from_month=date("m")+0;}
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
				echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
			for($i=1995;$i<=date("Y");$i++){
				if (empty($from_years)){$from_years=date("Y");}
				if($i==$from_years){$ya="selected";}else{$ya="";}
				echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	?>
        </select class="textbox">
        </td>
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
        <td class="asADS"><input type="submit" name="preview" id="preview" class="button_add" value="View Graphics" onClick="return Tanya();"/ />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmATTS.action='<?php echo $uri; ?>?menu=graphabsenta.php';frmATTS.submit();">
        <input name="tag" type="hidden" id="tag" value="overtimereport"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  </div>
  <?php printListEmp("frmGraph");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
