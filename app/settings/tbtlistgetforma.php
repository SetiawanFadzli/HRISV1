<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistgetforma.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Skill";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistgetforma.php");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtdownloadforma.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("skillidatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtdownloadforma.php';</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["skillid".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbtskilla` where `skillid`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("skillidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	$border1="border:1px solid #CCCCCC; border-right:0;";
	$border2="border:1px solid #CCCCCC;";
	$border3="border:1px solid #CCCCCC; border-top:0; border-right:0;";
	$border4="border:1px solid #CCCCCC; border-top:0;";
	$padding="padding-top:5px; padding-bottom:5px;";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -&gt; Skill</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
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
<p class="title_top_content">Download Form</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdowonloadforma.php&page=1">
	<div>
	
	</div>
	<table width="800" border="0" cellpadding="0" cellspacing="0">
								<tr>
									<td height="30" colspan="3">
										<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
											<thead>
												<tr bgcolor="#F3F3F3">
													<th width="44" height="30" align="center" style="<?php echo $border1;?>">
														<strong>Category</strong>
													</th>
													<th width="174" align="center" style="<?php echo $border1;?>">
														<strong>Nama Sub</strong>
													</th>
													<th width="181" align="center" style="<?php echo $border1;?>">
														<strong>Description</strong>
													</th>
													<th width="204" align="center" style="<?php echo $border1;?>">
														<strong>Type</strong>
													</th>
													<th width="185" align="center" style="<?php echo $border1;?>">
														<strong>Ukuran</strong>
													</th>
													<th width="172" align="center" style="<?php echo $border2;?>">
														<strong>Download</strong>
													</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$S="SELECT * FROM `tbdownloadforma`";
												$Q=sql_query($S);
												$i=0;
												while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
													$i++;
											?>
													<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
														<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
															<?php
																list($idCategori,$nameCategori)=explode(",",$D['categoryname']);
																echo $nameCategori;
															?>
														</td>
														<td valign="top" style="<?php echo $padding.';'.$border3;?>">
															<?php echo $D['formname']; ?>
														</td>
														<td valign="top" style="<?php echo $padding.';'.$border3;?>">
															<?php echo $D['descr']; ?>	
														</td>
														<td valign="top" style="<?php echo $padding.';'.$border3;?>">
															<?php 
																list($nameFile,$extension)=explode(".",$D['attach']);
																echo $extension; 
															?>
														</td>
														<td valign="top" style="<?php echo $padding.';'.$border3;?>">
															<?php
																$Byte=filesize("image/form/".$D['attach']);
																$Byte_convert=formatSizeUnits($Byte);
																echo $Byte_convert;
															?>
														</td>
														<td valign="top" style="<?php echo $padding.';'.$border4;?>">
															<a href="image/form/<?php echo $D['attach']; ?>" target="_blank">Download</a>
														</td>
													</tr>
											<?php
												}
											?>
											</tbody>
											
											<input type="hidden" name="count" value="<?php echo $i;?>"/>
										</table>
									</td>
								</tr>
							</table>
</form>
</body>
</html>
<?php
function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
}
?>
