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
		$filter=getMyCookies("filter");
	}
	
	if($_GET['action']=="change"){
		$filter=$_POST['typetraining'];
		
		$name='';
		$empid=str_replace("*","",$_POST["empid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);		
		setMyCookies("filter", $filter);
		
		if ($filter=='2'){
			$empid='';
		}
	}
	
	if ($filter==''){
		$filter='1';
	}
	
	if($_POST['view']){
		$filter=$_POST['typetraining'];
		$empid=str_replace("*","",$_POST["empid"]);
		$deptids = $_POST['deptid'];
		$cc=0;
		$deptid='';
		$deptxx='';
		
		foreach ($deptids as $depts=>$value) {
			$cc++;
			$value=str_replace("&","_",$value);
			if ($cc>1 && $cc<count($deptids)){
				$deptxx.="';'".$value;
			}elseif($cc==1){
				$deptxx.="'".$value;
			}else{			
				$deptxx.="';'".$value;
			}
			
			
		}
		$deptid=$deptxx."'";
		if (count($deptids)==0){
			echo '<script>alert("Please checklist department");</script>';				
		}
		$from_years1=$_POST['from_years1'];
		$from_years2=$_POST['from_years2'];
		
		//echo "filter ".$filter." Year1 ".$from_years1." Year2 ".$from_years2." empid ".$empid." deptid ".$deptid."<br>";

		/*setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);*/
		setMyCookies("deptid_x", $deptid);
		header("location:".$uri."?menu=rpttragraphicprocess.php&filter=$_POST[typetraining]&empid=$empid&dt1=$from_years1&dt2=$from_years2&deptid=$deptid");
	}
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$deptid=$r['deptid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);	
	
	$querywhere='';
	for($i=1;$i<count($ArrDept);$i++){
		if ($i=='1'){$querywhere="("; }
		if ($i!='1'){$querywhere.=" or "; }
		$querywhere.="`deptname`='".$ArrDept[$i]."'";
	}
	$querywhere.=")";
	
	$ArrTitle=Cek_Access_Title($keico_username);
	$from_years1=date('Y');
	$from_years2=date('Y');
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Training Graphic</title>
<?php echo $grabber;?><script language="javascript">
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
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
	}
			
	function pilihsemua()
	{
		var deptid = document.getElementsByName("deptid[]");
		var jml=deptid.length;
		var b=0;
		for (b=0;b<jml;b++)
		{
			deptid[b].checked=true;
			
		}
	}

	function bersihkan()
	{
		var deptid = document.getElementsByName("deptid[]");
		var jml=deptid.length;
		var b=0;
		for (b=0;b<jml;b++)
		{
			deptid[b].checked=false;
			
		}
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Graphic</p>
<form action="<?php  echo $uri;?>?menu=rpttragraphic.php&action=change" method="post" name="frmTRA">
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
			<td height="27" scope="row"><strong>Filter</strong></td>
        <td>		  
          <select class="textbox" name="typetraining" onchange="frmTRA.submit()" class="select">
			<?php if ($filter=="1"){
					$ya1="selected";
					$ya2="";
				}elseif ($filter=="2"){
					$ya1="";
					$ya2="selected";					
				}
			?>
			<option value="1" <?php echo $ya1;?>>Type Training</option>
			<option value="2" <?php echo $ya2;?>>Budget Training</option>            
		</td>	  
		</tr>
		<?php if ($filter=="1"){ ?>
			<tr>
				<td><strong>Employee ID</strong></td>
				<td>
					<input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" size="22" readonly style="background:#FFF"/>
					<?php
						if(strtolower(getMyCookies("keico_username"))<>"everyone"){
					?>
					<input type="button" name="searchemp" id="search2" value="search" onClick="showFind()">
					<?php
						}
					?>
				</td>
			</tr>
		
			<tr>
				<td height="27" valign="middle"><strong>Name</strong></td>
				<td>
					<input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
				</td>
			</tr>
		<?php  } ?>
		<tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
				if ($name!=''){ ?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
		  <?php }else{
				$sqlquery="SELECT * FROM `tbtdepta` where ".$querywhere." order by deptname";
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
				
				if ($i>1){
					?>
				<a href="javascript:pilihsemua()">Check All</a>&nbsp;&nbsp;<a href="javascript:bersihkan()">Uncheck All</a>
				<?php
				}
				}
			}
		?>
		
        </td>
      </tr>
        <tr>
        <td height="27" scope="row"><strong>Year</strong></td>
        <td>
          <select class="textbox" name="from_years1">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years1) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
          </select> to 
		  <select class="textbox" name="from_years2">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years2) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
		  </td> 
		  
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri; ?>?menu=rpttragraphic.php';frmTRA.submit();">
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
 <?php printListEmp("frmTRA");?>
</form>
</body>
</html>
