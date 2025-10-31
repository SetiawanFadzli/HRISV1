
<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	if(!isset($_GET['empid'])){
		$_GET['empid']="";
	}
	$empid=$_GET['empid'];
	
	valSecurity();
	
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if($_GET["action"]=="add"){	
		// clearCOOKIES();	
		header("location:".$uri."?menu=tbempattch.php");
	}
	
	if(!isset($_POST['Delete'])){
		$_POST['Delete']="";
	}
	
	if($_POST['Delete']){
		
		// clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["id".$i];
				
				// echo "masuk";
				// exit;
				
				if($_POST["chk".$i] == "on"){					
					$S="SELECT * FROM `tbattacha` WHERE `id`='$id'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q,MYSQLI_ASSOC);
					unlink("image/picture/attachment/".$D['img']);
					
					$hasil=sql_query("delete from `tbattacha` where `id`='$id'");
					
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
	}
		
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		$division=$divisions[1];
		$department=$departments[1];
		
		if(!isset($titles[1])){
			$titles[1]="";
		}
		$title=$titles[1];
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee Log Data Attacment</title>
<?php echo $grabber; ?>

<script type="text/javascript">
		$(document).ready(function() {
			$(".iframe").colorbox({
					iframe:true, 
					fastIframe:true, 
					width:"75%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
		});
</script>

<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; line-height:18px;}
#tabs{
  overflow: hidden;
  width: 1000px;
  margin: 0;
  padding: 0;
  list-style: none;
}

#tabs li{
  float: left;
  margin: 0 .5em 0 0;
}

#tabs a{
  position: relative;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  padding: .3em 1.5em;
  float: left;
  text-decoration: none;
  color: #444;
  text-shadow: 0 1px 0 rgba(255,255,255,.8);
  border-radius: 5px 0 0 0;
  box-shadow: 0 2px 2px rgba(0,0,0,.4);
}

#tabs a:hover,
#tabs a:hover::after,
#tabs a:focus,
#tabs a:focus::after{
  background: #fff;
}

#tabs a:focus{
  outline: 0;
}

#tabs a::after{
  content:'';
  position:absolute;
  z-index: 1;
  top: 0;
  right: -.5em;  
  bottom: 0;
  width: 1em;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  box-shadow: 2px 2px 2px rgba(0,0,0,.4);
  transform: skew(10deg);
  border-radius: 0 5px 0 0;  
}

#tabs #current a,
#tabs #current a::after{
  background: #fff;
  z-index: 3;
}

#content
{
	background: #fff;
	padding: 2em;
	height: 300px;
	width:940px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color: #FFFFFF;
}

#content1
{
	background: #fff;
	height: 10px;
	width:1000px;
	position: relative;
	z-index: 2;
	border-radius: 0 0 0 0;
	box-shadow: 0 -2px 3px -2px rgba(192, 192, 192, .5);
	background-color:#FFF;
}
#isi
{
	background: #fff;
	padding: 2em;
	height: 50px;
	width:600px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color:  #FFFFFF;
}
</style>

<script>
	$(document).ready(function() {
		
		$("#tabs li:first").attr("id","current"); // Activate first tab
		$("#content div:first").fadeIn(); // Show first tab content
		
		$('#tabs a').click(function(e) {
			e.preventDefault();
			if ($(this).closest("li").attr("id") == "current"){ //detection for current tab
			 return       
			}
			else{             
			$("#content div").hide(); //Hide all content
			$("#tabs li").attr("id",""); //Reset id's
			$(this).parent().attr("id","current"); // Activate this
			$('#' + $(this).attr('name')).fadeIn(); // Show content for current tab
			}
		});
	});
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>

<form method="POST" name="frmTable" action="<?php echo $uri;?>?menu=tbemplogattach.php">

	<div class="box-body table-responsive no-padding">    
	<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="100" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Number</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Employee id</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Type</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Image</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>View</strong>
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						
						
						$query="SELECT * FROM `tbattacha` WHERE `empid`='".$_GET['empid']."'";
						$Q=sql_query($query);
						$i=0;
						while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){							
							$i++;		
													
													
					?>
							<tr id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/> 										
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $i;?>
									<input type="hidden" name="id<?php echo $i;?>" value="<?php echo $D['id'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="181" align="LEFT" style="<?php echo $border1;?>">
									<?php
										$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['empid']."'";
										$Q_empid=sql_query($S_empid);
										$D_empid=sql_fetch_array($Q_empid,MYSQLI_ASSOC);
										echo $D_empid['firstname']." ".$D_empid['midname']." ".$D_empid['lastname'];
									?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									<?php
										echo $D['type'];
									?>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<img width="80px" height="80px" src="image/picture/attachment/<?php echo $D['img'];?>"/>
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<a class='iframe' href="settings.php?menu=viewimg.php&id=<?php echo $D['id'];?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" title="View"></a>
								</td>
							</tr>
					<?php
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	</div>
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='<?php echo $uri; ?>?menu=tbemplogattach.php&&action=add&&empid=<?php echo $_GET['empid'];?>'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbemplogattach.php'" class="button_delete">
 
</form>
</body>
</html>
