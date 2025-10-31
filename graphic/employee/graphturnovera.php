
<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";

	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["view"]){				

		$companyid=$_POST["companyid"];
		$filtercat=$_POST["filtercat"];
		$startyear=$_POST['yearid'];
		$endyear=$_POST['yearend'];
		
		if ($startyear>$endyear){
			$message = "Start Year not small than endyear";
			echo "<script type='text/javascript'>document.location.href='?menu=graphturnovera.php';alert('$message');</script>";
			exit;	
		}
		setMyCookies("companyid", $companyid);
		setMyCookies("criteria","turnover");
		setMyCookies("filtercat", $filtercat);
		setMyCookies("startyear", $_POST['yearid']);
		setMyCookies("endyear", $_POST['yearend']);
		header("location:".$uri."?menu=graphturnoveragrp.php&company=$companyid&cat=$filtercat&startyear=$startyear&endyear=$endyear");
	}
	if($_POST["view2"]){	
		$companyid=$_POST["companyid"];
		$yearid=$_POST['yearid'];
		header("location:".$uri."?menu=graphtorecruitterminapdf.php&company=$companyid&yearid=$yearid");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
?>
<html>
<head>
<title>Employee -> Employees Turnover Graphic</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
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
	});
	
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
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head><body id="content" <?php echo $load;?>>
<p class="title_top_content">Employees Turnover Graphic</p>
<form method="POST" action="" runat="server" name="frmEMP">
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
        <td width="123" height="27"><strong>Company</strong></td>
        <td width="713">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" size="34" readonly="readonly" />
			<?php
				}else{
			?>
		<select name="companyid" id="companyid">
          
          <?php 
		  	// echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
			
			
			$sqlquery="SELECT * FROM `tbtcompanya`";
				
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				// $find=array_search($compName,$ArrComp);
				// if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya>$compName</option>";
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
			<td><strong>Category</strong></td>
			<td>
				<select id="filtercat" name="filtercat">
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
				</select>
			</td>
	  <tr>
		<td>
			 <strong>Start Year</strong>
		</td>
		<td>
			<select name="yearid" id="yearid">
				<?php
					for($Y=date("Y");$Y>=date("Y")-30;$Y--){
				?>
						<option value="<?php echo $Y;?>"><?php echo $Y;?></option>
				<?php
					}
				?>
			 </select>

			 &nbsp;&nbsp;&nbsp;To <strong> End Year</strong>

			 <select name="yearend" id="yearend">
				<?php
					for($Y=date("Y");$Y>=date("Y")-30;$Y--){
				?>
						<option value="<?php echo $Y;?>"><?php echo $Y;?></option>
				<?php
					}
				?>
			 </select>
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
        <td class="asADS">
		<input type="submit" name="view" id="view" value="  View Report  " onClick="showWait();" class="button_add" />		
        <!--input type="button" name="clear" id="clear" value="   clear   " onClick="frmEMP.action='<?php echo $uri;?>?menu=graphturnovera.php';frmEMP.submit();" class="button_other">-->
         <!-- <input type="submit" name="view2" id="view2" value="  View TO Recruit Terminating  " onClick="showWait();" class="button_add" />-->
		</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
