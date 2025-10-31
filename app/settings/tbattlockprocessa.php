
<?php 		
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");	
	require("function_file/function_Pembulatan.php");
	// require ("function_file/function_cutoff.php");
	
	// echo decrypt('49DY');
	
	
	getSystem();
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	if (!empty($companyid)){$query_company=" and companyid='$companyid'";}
	
	$valuemenu="tbpaylockprocessa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Lock Process";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	$load="onLoad='changePeriode();'";
	
	$from_years2=((getMyCookies("from_years2")=="")?date("Y"):getMyCookies("from_years2"));
	$proc2=0;
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind(); changePeriode();'";	
	}
	if($_GET['action']=='selectmonth'){
		$datefr=$_GET['datefr'];
		$datetl=$_GET['datetl'];
		
	}
	
	if ($_GET["action"] == "change"){		
		clearMyCookies("from_years2");	
		$proc2=$_POST['proc2'];	
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$from_years2=$_POST['from_years2'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		
		setMyCookies("from_years2",$from_years2);
		
		
	}
	
	if (isset($_POST['save'])){		
		// Pendefinisian variable dari data yang dikirim melalui form
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		$type=$_POST['type'];	
		$code=$_POST['code'];
		
		
		if ($code<>""){				
			//masukkan datanya ke tabel
			$str="SELECT * FROM `tbattlockprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2'";		
			$cek=sql_query($str);
			
			$data=sql_fetch_array($cek,MYSQLI_ASSOC);
			if ($data){
				//ada di update 				
				if (strtolower($data['type'])!=strtolower($type)){
					//cek codenya apakah sama?				
					if (decrypt($data['code'])==$code){
						//lakukan delete
						$str="DELETE FROM `tbattlockprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2'";
						// echo $str;
						sql_query($str);				
					}else{
						$msg="Sorry your code not same..";
					}
				}else{
					$msg="The data has Already Lock..";
				}
			}else{
				if ($type==2){
					$msg="No data for to UnLock";
				}else{
					$str="INSERT INTO `tbattlockprocessa`(datefr,datetl,type,code,updated,username,companyid)values('$datepicker','$datepicker2','$type','".encrypt($code)."','$now','$username','$companyid')";
					
					sql_query($str);				
						
					$msg="Lock Finished..";
					
				}
			}
			
			Log_User("Add/Update", $hal, "-----");
		}else{
			$msg="Password cant empty...";
		}
	}
	
	
	
  	// Pendefinisian tgl	
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
?>
<html>
<head>
<title>Payroll -> Process Lock Payroll</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});

	function tanya(){
		var a=document.getElementById("category").value.replace(" ", "");
		var ty=document.getElementById("type").value;
		
		if (ty==1){
			b="Lock";
		}else{
			b="UnLock";
		}
		if(a != ""){
			if(confirm("Are you sure want to "+b+ " process records ?!")){
				return showWait();
			}else{
				return false;	
			}
		}else{
			alert("Require is empty..");
			return false;
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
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
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Payroll Lock / Unlock</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbattlockprocessa.php&action=change" runat="server" method="post">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Process Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
<td width="123" height="27"><strong>Company</strong></td>
        <td width="713">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $companyid;?>" name="companyid" id="companyid" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						echo $companyid;
						$comp= explode(",",$companyid);
						$i=0;
						
						
						$sqlquery="SELECT * FROM `tbtcompanya`";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							// $find=array_search($compName,$ArrComp);
							// if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
							// }
						}
					?>
					</select>
			<?php
				}
			?>
		</td>
      <!--<tr>
        <td width="123" height="27" scope="row"><strong>Category</strong></td>
        <td width="713"><select name="category" id="category" onChange="frmPayroll.submit();">
          <option value="">==Select One==</option>
          <?php
		 $arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
		
		for ($i=1; $i <= count($arrcat); $i++){
			$categoryid=$arrcat[$i];
			$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
			echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
		}
		?>
          </select>          <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
          </td>
      </tr>-->
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
			<input type="text" name="datepicker" id="datepicker" value="<?php echo $datefr;?>" /> <strong>To</strong> <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datetl;?>"/>
		</td>
      </tr>
      <!--<tr>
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
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      </tr>
	  
	  <tr>
        <td height="27" scope="row"><strong>Cut OFF</strong></td>
        <td><select class="textbox" name="cutoff">
          <?php
		  
			$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years'";
			$RCek=sql_query($qq);
			while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
				$idx=$datac['idx_data'];
				$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']));
				$ya=($cutoff==$idx)?"selected":"";
				echo "<option value=\"$idx\" $ya> ".$cc."</option>";
			}
	  ?>
        </select class="textbox">         
      </tr>-->
	  
      <tr>
        <td height="27" scope="row"><strong>Type</strong></td>
        <td><select class="textbox" name="type" id="type">
          <?php
	  	$type=array(1 => "Lock","UnLock");
		for ($i=1;$i<=2;$i++){
			$ya=($type==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$type[$i]."</option>";
		}
	  ?>
        </select class="textbox">
          --&gt;<strong>Password 
          <input type="password" name="code" id="code">
          </strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box2">Locked Payroll List</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <table>
      <!--<tr>
        <td width="42" height="27" scope="row"><strong>Year</strong></td>
        <td width="100"><select class="textbox" name="from_years2" onChange="frmPayroll.submit();">
			  <?php
			for($i=1995;$i<=date("Y") + 1;$i++){
				if($i==$from_years2) $ya="selected"; else $ya="";
				echo "<option value=\"$i\" $ya> $i</option>";			
			}
		  ?>
			</select class="textbox">
		</td>
		
		<td width="42" height="27" scope="row"><strong>Process</strong></td>
		<td width="794">
			<select class="textbox" name="proc2" onChange="frmPayroll.submit();">
			<?php
				$processes=array(0 =>"", "Salary Slip","THR","Bonus","Overtime");
				for ($i=0;$i<=4;$i++){
					$ya=($proc2==$i)?"selected":"";
					echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
				}
			?>
			</select class="textbox">
		</td>
      </tr>-->
	  </table>
      <tr>
        <td colspan="2" scope="row"><?php
			$n=0;
			$arrmonth=array(1=>'January','February','March','April','May','June','July','August','September','October','November',
			'December');
			$arrprocess=array(1=>'Salary Slip','THR','Bonus','Overtime');
			echo "<table border='1' cellpadding='0' cellspacing='0' style='border-collapse: collapse;'><tr bgcolor='#F3F3F3'>
			<th height='25' style='min-width: 200px; padding: 5px;'>Company</th>
			<th style='min-width: 105px; padding: 5px;'>Date From</th>
			
			<th style='min-width: 75px; padding: 5px;'>Date To</th></tr>";
			if ($proc2==0){
				$str="SELECT * FROM `tbattlockprocessa`";		
			}else{
				$str="SELECT * FROM `tbattlockprocessa`";		
			}
			// echo $str."<br>";
			$sql=sql_query($str);
			while ($data=sql_fetch_array($sql,MYSQLI_ASSOC)){	
				$n++;				
				$prd=$data['periode']==""?"--":$data['periode'];								
				$month=$data['month_periode'];
				$proc=$data['process'];
				$cutoff=date('d-M-Y',strtotime($data['datefr']))." to ".date('d-M-Y',strtotime($data['datetl']));
				$link="$uri?menu=tbattlockprocessa.php&&action=selectmonth&&datefr=".$data['datefr']."&&datetl=".$data['datetl'];
				?>
                <tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" onClick="gotoLink('<?php echo $link;?>');">
                <?php
				echo "<td height='25' style='padding: 5px;'>$data[companyid]</td>
					<td style='padding: 5px;'>$data[datefr]</td>
					
					<td style='padding: 5px;'>$data[datetl]</td>
				</tr>";
			}
			echo "</table>";
        ?>&nbsp;</td>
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
      <input type="submit" name="save" id="process" value="Process" onClick="return tanya();" class="button_add" />    
      <input type="submit" name="clear" id="clear" value="Clear"  class="button_delete" />
	  <?php if(!empty($msg)){
		  echo "<script language='javascript'>alert('$msg');</script>";
		  }?>
      <br /><br />
      <span style="color:#F00; font-weight:bold;">* = Require</span>
      </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
