<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	// $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$yuid=getMyCookies("keico_empid");
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	if($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*", "", $_POST["empid"]);
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$jenis = $_POST['jenis'];
		$status = $_POST['status'];
		$datet = $_POST['datet'];
		$datet2 = $_POST['datet21'];
		$use = $_POST['use'];
		
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE=" and `tbempinfa`.`empid` = '$empid'";
			}else{
				$WHERE="`tbempinfa`.`empid` = '$empid'";
			}
			
		}
		if(!empty($companyids)){
			$companyid = $companyids;
		}		
		
		

		if($status == "approved"){
			$statusnya = "c";
		}elseif($status == "pending"){
			$statusnya = "";
		}elseif($status == "reject"){
			$statusnya = "u";
		}
				
		if(!empty($datet) && !empty($datet2)){
			if(!empty($WHERE)){
				$WHERE.=" and (`tbempinfa`.`resigndate` BETWEEN  '".$datet."' AND '".$datet2."')";
			}else{
				$WHERE.=" (`tbempinfa`.`resigndate` BETWEEN '".$datet."' AND '".$datet2."')";
			}
		}			

		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
			
			$txtContent=$_POST['txtContent'];
			
			if(!file_exists("empid_report_empresign_".$keico_username.".txt")){
				$fh = fopen("empid_report_empresign_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}else{
				$fh = fopen("empid_report_empresign_".$keico_username.".txt", 'w');
				fwrite($fh, $txtContent);
				fclose($fh);
			}
			
		
			header("location:".$uri."?menu=rptempresretrpt.php");
			exit;
		}			
		
	}
	clearMyCookies("queryemp");
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(empty($datet2)):
		$dt1=date("Y-m");
		$datet2=$dt1 . "-" . date("t", strtotime($dt1));
	endif;
	
	if(empty($datet)):		
		$datet=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
	endif;

	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
?>
<html>
<head>
<title>Employee -> Education Report</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet21" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
		
		contentList();
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
	
	function contentList(){
		
		var dptFilter=$("#dptFilter").val().trim();
		var filterdiv=$("#filterdiv").val().trim();
		var filtercat=$("#filtercat").val().trim();
		
		var txt=$('#txtContent').val().trim();
		
		$.ajax({
			type:"POST",
			url:"report/employee/loadDataEmpresignReport.php",
			// data:"dptFilter="+dptFilter+"&txtarea="+txt,
			data:"filterdiv="+filterdiv+"&dptFilter="+dptFilter+"&filtercat="+filtercat+"&txtarea="+txt,
			success:function(data){
				// alert(data);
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

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Resign Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempresret.php&action=change" runat="server" name="frmEMP">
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
					<td height="25"><strong>Date</strong></td>
					<td>
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
						<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
						<!--<input id="datet" name="datet" type="text" onkeyup='CleanSpecialChar(this.value,this);' class="slimpicker" value="<?php echo $datet;?>" />-->
						<input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>"> 
						To 
						<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datet21" id="datet21" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
						<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
						<!-- <input id="datet2" name="datet2" type="text" onkeyup='CleanSpecialChar(this.value,this);' class="slimpicker" value="<?php echo $datet2;?>" />-->
						<input type="hidden" name="datet2" id="datet4" value="<?php echo $datet3;?>">
					</td>
				</tr>
				<tr>
					<td height="37" colspan="2"></td>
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
				<input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
				<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptempresret.php';frmEMP.submit();"></td>
			  </tr>
			  <tr>
				<td height="5"></td>
			  </tr>
			</table>
		 </div>
	</div>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
