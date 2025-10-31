<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

	include "function_file/function_getsys.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbtlistshifta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$menu="Standard Work";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistshifta.php");
	}
	clearMyCookies("ID");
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
		// clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtshifta.php';</script>";
	}else if($_GET["action"]=="edit"){
		
		setMyCookies("ID", $_GET["id"]);
		setMyCookies("yearatts", $_GET["yearfr"]);
		
		
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtshifta.php';</script>";
		
	}else if($_POST["Delete"]){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0; $no=0;
			$txtContent=explode(",",$_POST["txtContent"]);
			
			for($i=1; $i <= count($txtContent);$i++){
				$id=$txtContent[$i];
								
				// if($_POST["chk" . $i] == "on"){
					
					$empshift=0;					
					$qr="Select * from `tbempinfa` where `shiftid`='$id'";
					$hqr=sql_query($qr);
					$rq=sql_fetch_array($hqr,MYSQLI_ASSOC);					
					if ($rq){ 
						//echo $id;
						$empshift=1;
					}
					
					if ($empshift==0) {
						// echo "delete from `tbtshifta` where `shiftgroup`='$id'";
						$r=sql_query("delete from `tbtshifta` where `shiftgroup`='$id'");
						if ($r){
							$yes++;

							Log_User($module, $menu, $keico_username, "Delete", $id." - ".$year);	
						}else{
							$no++;

							$msg.=" &bull; Year: <b>$id</b>, Query no respawn.<br />";
						}
					}else {
						//echo "ada ";
						$msg.="Data is still used by the employee master data ! ";
					}
				// }
			}

            if($yes > 0 || $no > 0){
                $msg="Yes : $yes<br />No : $no<br />";

                if($no > 0) $msg.="Details Process:<br />" . $msg;
            }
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
		clearMyCookies("ID");
		clearMyCookies("yearatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Settings -> Group Shift</title>

    <link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
	<script type="text/javascript" src="js/jquery351.min.js"></script>
	<script type="text/javascript" src="js/bootstrap341.min.js"></script>
	<?php 
	$grabber= setScriptPayroll();
	echo $grabber;
	?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
		
		
$(function () {			
			$('#lookup').DataTable({
				
				}
			);
		});
function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}

function checkAll(varObj, varCount) {
	// alert(varObj + "ssss" + varCount);
		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				

				if (box == false) {
					// alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		for (i = 1; i <= varCount; i++) {

			var box = document.getElementById(varObj + "(" + i + ")").checked;
			// alert(box);
			if (box == true) {
				// alert(box);
				$('#txtContent').val('');
				document.getElementById(varObj + "(" + i + ")").checked = false;
				// if(varObj != "active") checkAuto(i); else parentClick(i);
			}
		}
	}	
    </script>
</head>

<body>
<p class="title_top_content">Group Shift List</p>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistshifta.php&page=1">
	<div id='container'>
		<div class="modal-body">
			<table id="lookup" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th>Group ID</th>
						<th>Description</th>
						<th>In</th>	
						<th>Out</th>	
						<th>Early In</th>	
						<th>Max Out</th>	
					</tr>
				</thead>
				<tbody>
					<?php
					$i=0;
					
					$FROM="`tbtshifta`";	
					$WHERE="(`shiftgroup` like '%$tfind%' OR `shiftworkname` like '%$tfind%')";
					$order="`tbtshifta`.`shiftgroup`";
					// akhir pendifinisian //
					
					$query="select DISTINCT(`shiftgroup`), `shiftname`, `shiftin`, `shiftout`, `shiftearlyin` , `shiftmaxout`  
					from ".$FROM." WHERE (shiftworktype='work') AND (shiftday='eve') AND ".$WHERE;
					// setMyCookies("nolastatts", $_GET["id"]);
			// setMyCookies("yearatts", $_GET["yr"]);
					
					// $query="select * from `tbempinfa`";							
					$sql = sql_query ($query);
					while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){
						$i++;
						?>
						<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>"
						dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" divisionid="<?php echo $key['divisionid']; ?>">
							<td>
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['shiftgroup'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['shiftgroup'];?>" style="display:none;"/>
								
								<a href="?menu=tbtlistshifta.php&action=edit&id=<?php echo $key['shiftgroup'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['shiftgroup']; ?></td>
							<td><?php echo $key['shiftname']; ?></td>										
							<td><?php echo $key['shiftin']; ?></td>										
							<td><?php echo $key['shiftout']; ?></td>										
							<td><?php echo $key['shiftearlyin']; ?></td>										
							<td><?php echo $key['shiftmaxout']; ?></td>										
							
							

								
						</tr>
						<?php
					}
					?>
				</tbody>
			</table>  
		</div>
	</div>
	<textarea id="txtContent" name="txtContent" style="display:none"></textarea>
	<table>
		<tr>
			<td>
				<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
			</td>
			<td>
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbtlistshifta.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistshifta.php'" class="button_delete">
			</td>
			
			<td>
				<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
					&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
				</div>
			</td>
			<td>
				<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
					<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
				</div>
			</td>
		</tr>
	</table>
<?php
  	// Pendifinisian variable pencarian	
	/*$FROM="`tbtshifta`";	
	$WHERE="(`shiftgroup` like '%$tfind%' OR `shiftworkname` like '%$tfind%')";
	$order="`tbtshifta`.`shiftgroup`";
	// akhir pendifinisian //
	
  	$query="select DISTINCT(`shiftgroup`), `shiftname`, `shiftin`, `shiftout`, `shiftearlyin` , `shiftmaxout`  
	from ".$FROM." WHERE (shiftworktype='work') AND (shiftday='eve') AND ".$WHERE;
	//echo "shift ".$query."<br>";
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "shiftgroup"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Group ID, Description, in, out, ealyin, maxout");
	$listview->print_list();
	*/
    if($msg != ""){
?>

    <style>
        .close{
            position: absolute;
            top: 18px;
            left: 95%;
            border-radius: 50%;
            -moz-border-radius: 50%;
            -webkit-border-radius: 50%;
            -khtml-border-radius: 50%;
            border: 1px solid #e3e3e3;
            padding: 2px 7px 3px;
            font-size: 16px;
            font-family: arial;
            background: #e5e5e5;
            color: #fff;
        }

        .close:hover{
            background: #c3c3c3;
            color: #fff;
            cursor: pointer;
        }

        .boxErr{
            resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px;
            font-size: 12px; line-height: 18px; color: #000;
        }

        .boxMark{
            display: block;
            opacity: 0.75;
            height: 100%;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background: #fff;
        }

        .boxDialog{
            display: block;
            height: 350px;
            width: 700px;
            position: absolute;
            top: 50px;
            left: 20%;
            background: #fff;
            border: 2px double #e3e3e3;
            box-shadow: 7px 7px 4px #888888;
            -moz-box-shadow: 7px 7px 4px #888888;
            -webkit-box-shadow: 7px 7px 4px #888888;
            -khtml-box-shadow: 7px 7px 4px #888888;
            border-radius: 10px;
            -moz-border-radius: 10px;
            -webkit-border-radius: 10px;
            -khtml-border-radius: 10px;
            padding: 5px 20px;
        }
    </style>

    <div class="boxMark"></div>
    <div class="boxDialog">
        <p style="font-size: 16px; font-family: helvetica; color: red; font-weight: bold;">Message System</p>
        <div class="boxErr"><?php echo $msg; ?></div>
        <div class="close" style="">x</div>
    </div>
	
    <script>
        $(document).ready(function(e) {
            $(".close, .boxMark").click(function(){
                closeMeDialog();
            });
        });

        function closeMeDialog(){
            $(".boxMark").fadeOut("slow");
            $(".boxDialog").fadeOut("slow");
        }
    </script>
<?php } ?>
</form>
</body>
</html>
