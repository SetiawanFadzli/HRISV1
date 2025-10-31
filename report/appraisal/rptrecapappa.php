<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	
	getSystem();
	
	$valuemenu="rptrecapappa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Apparisal Recapitulation Report";

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:".$uri."?menu=rptrecapappa.php");exit;
	}
	
	/*
	if(isset($_POST['ajax_change'])){
		setMyCookies("aprid",$_POST['aprid']);
		setMyCookies("spvname",$_POST['spvname']);
		setMyCookies("spvposkpi",$_POST['spvposkpi']);
		
	}else{
		clearMyCookies("aprid");
		clearMyCookies("spvname");
		clearMyCookies("spvposkpi");
	}	
	*/
	//echo "masuka".$_POST['aprid']." ".$aprid."<br/>";
	$aprid=$_POST['aprid'];
	
	if(!empty($aprid)){
		$str="select * from `tbaprkpia_b` where `idkpi`='$aprid'";
		$q=sql_query($str);			
		$data=sql_fetch_array($q,MYSQLI_ASSOC);
		
		if ($data){			
			$aprname=$data['kpiname'];
			$aprdescr=$data['kpi_descr'];
		}
	}
	
		
	if($_POST['view']){
	
		if (($aprid=="*") || ($aprid=="")){
			echo "<script>alert('KPI ID Can not Empty!');</script>";
		}else{
			header("location:".$uri."?menu=rptrecapapparpt.php&&aprid=$aprid");
		}
		
		
	}
		
	//if(empty($aprid)){$aprid="*";$aprname="*";$aprdescr="*";} 
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Apparisal -> Recapitulation Report</title>
		<?php echo $grabber;?>
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
		<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
		<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="common/script/select2.full.min.js"></script>
		<script type="text/javascript">
		
			var isdrag=false;
			var x,y;
			var dobj;
			var ie=document.all;
			var nn6=document.getElementById&&!document.all;

			$(document).ready( function () {
				$('#myTable2').DataTable({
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

			function viewList(){
				document.getElementById("controlFrm").style.visibility="visible";
				$("#controlFrm").show("slow");	
			}
			
			function hideList(){
				$("#controlFrm").hide("slow");	
			}

		function EmpListTRA(varID, varValue, varAction){
			var varIDkpiS = document.getElementById(varID);
			//alert(varValue);
			//var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action="+varAction;
			
			var XMLHttpRequestObject = false;
			$("#aprid").val(varValue);
			if (window.XMLHttpRequest) {
				XMLHttpRequestObject = new XMLHttpRequest();
			} else if (window.ActiveXObject) {
				XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
			}
				
			if(XMLHttpRequestObject) {
				XMLHttpRequestObject.open("GET", dataSource);
				XMLHttpRequestObject.onreadystatechange = function()
				{
					if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
						varIDS.innerHTML=XMLHttpRequestObject.responseText;
					}
				}
				
				XMLHttpRequestObject.send(null);
			}
		}
			

			function movemouse(e){
				if (isdrag){
					dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
					dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
					return false;
				}
			}
		
			function selectmouse(e){
			  var fobj       = nn6 ? e.target : event.srcElement;
			  var topelement = nn6 ? "HTML" : "BODY";
			
			  while (fobj.tagName != topelement && fobj.className != "dragme")
			  {
				fobj = nn6 ? fobj.parentNode : fobj.parentElement;
			  }
			
			  if (fobj.className=="dragme")
			  {
				isdrag = true;
				dobj = document.getElementById("controlFrm");
				tx = parseInt(dobj.style.left+0);
				ty = parseInt(dobj.style.top+0);
				x = nn6 ? e.clientX : event.clientX;
				y = nn6 ? e.clientY : event.clientY;
				document.onmousemove=movemouse;
				return false;
			  }
			}
			document.onmousedown=selectmouse;
			document.onmouseup=new Function("isdrag=false");

			function ajax_change(){
				var aprid=$("#aprid").val();
				var aprame=$("#aprname").val();
				var aprdescr=$("#aprdescr").val();
				
				// alert('tes');
				// var value = editor.getData();
				
				$.ajax({
					type:"POST",
					url:"appraisal.php?menu=rptrecapappa.php",
					data:"ajax_change=masuk&aprid="+aprid+"&aprname="+aprname+"&aprdescr="+aprdescr
				});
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
				document.getElementById("srcEMP2").style.display="none";
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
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
			
		</script>
	</head>
	<!--FORM=================================================================================================================-->
	<body id='content' <?php echo $load;?>>
		<p class="title_top_content">Apparisal Recapoitulation Report</p>
		<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=rptrecapappa.php" name="frmAprsl">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="20%"><strong>KPI ID</strong></td>
							<td>
								<input name="aprid" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="aprid" value="<?php echo $aprid; ?>" size="22" readonly style="background:#FFF"/>
								<input type="button" name="searchemp" id="search2" value="search" onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">
							</td>
						</tr>
						<tr>
							<td height="27" valign="middle"><strong>KPI Name</strong></td>
							<td>
								<input name="aprname" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="aprname" size="34" readonly value="<?php echo $aprname;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
							<td height="27" valign="middle"><strong>KPI Descr</strong></td>
							<td>
								<input name="aprdescr" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="aprdescr" size="34" readonly value="<?php echo $aprdescr;?>" style="background:#FFF">							</td>
						</tr>
						<tr>
							<td height="27"><strong>Year</strong></td>
							<td><strong>
							<select class="textbox" name="years">
							<?php
										for ($i=2017;$i<=2038;$i++)
										{
											$years=date("Y");
											if ($i == $years) { print "<option selected>$i</option>";}
											else {print "<option>$i</option>";}
										}
									?>
							</select class="textbox">
							</strong></td>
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
								<input type="submit" name="view" id="view" value="View" class="button_add" />
								<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri;?>?menu=rptempcomparpt.php';frmTRA.submit();">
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
			
			<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:860px; height:240px; top:150px; left:480px; visibility:hidden;">
				<div style="clear:both; height:1px;"></div>
				<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<strong>List KPI Performance</strong>
				</div>
				<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
					<strong>X</strong>
				</div>
				<div style="clear:both; height:5px;"></div>
				<div style="height:180px; background:#F9F9F9; width:830px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
					<div style="overflow:auto; height:350px;">
						<br />
						<table width="800" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
							<tr bgcolor="#F3F3F3">									
								<th width="150" height="25" style="padding: 5px;">ID KPI</th>
								<th width="200" style="padding: 5px;">Name KPI</th>
								<th width="200" style="padding: 5px;">Descr KPI</th>   
								<th width="80" style="padding: 5px;">Type KPI</th>
								<th width="70" style="padding: 5px;">Start</th>
								<th width="70" style="padding: 5px;">End</th>
								<th width="30" style="padding: 5px;">Cek</th>
							</tr>
							<?php
									$n=0;
									$query="select * from `tbaprkpia_b`";
									$mysql=sql_query($query);
									
									while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
										$n++;
										$idkpis=$r['idkpi'];
										$namekpis=$r['kpiname'];
										$desckpis=$r['kpi_descr'];
										$typekpis=$r['type_apr'];
										$typekpis=($typekpis==1)?("Semester"):"Annual";
										$startdt=$r['startdate'];
										$enddt=$r['enddate'];
							?>
										<tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">											
											<td height="25" style="padding:0"><input name="t1" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t1" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $idkpis;?>"></td>
											<td style="padding:0"><input name="t2" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $namekpis;?>"></td>
											<td style="padding:0"><input name="t3" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $desckpis;?>"></td>
											<td style="padding:0"><input name="t4" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $typekpis;?>"></td>
											<td style="padding:0"><input name="t5" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t5" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $startdt;?>"></td>
											<td style="padding:0"><input name="t6" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="t6" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $enddt;?>"></td>
											<td style="padding:0" align="center" onClick="frmAprsl.submit();"><img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $idkpis;?>', 'add')" ></td>
										</tr>
							
							<?php												
									}
							?>
						</table>
					</div>
				</div>
			</div>
					
		</form>
	</body>
	<!--END FORM===========================================================================================================-->
</html>
