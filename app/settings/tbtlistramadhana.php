<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

    include "function_file/function_getsys.php";

	getSystem();
	
	$valuemenu="tbtlistramadhana.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$menu="Ramadhan";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtramadhana.php';</script>";
	}else if($_GET["action"]=="edit"){
		$startdate=$_GET["startdate"];
		$enddate=$_GET["enddate"];
		$groupname=$_GET["groupname"];
		setMyCookies("ramadhanidatts", $_GET["startdate"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtramadhana.php&groupname=$groupname&startdate=$startdate&enddate=$enddate';</script>";
	}else if($_GET["action"]=="delete"){
		$year=$_POST["year"];
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0; $no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["fromdate" . $i];
                $id2=$_POST["enddate" . $i];
				$groupid=$_POST["groupname" . $i];
				
				
				if($_POST["chk" . $i] == "on"){
					$hasil=sql_query("delete from `tbtramadhana` where `groupname`='$groupid' and `fromdate`='$id' AND `enddate`='$id2'");
					if ($hasil){ 
						$yes++;

						Log_User($module, $menu, $keico_username, "Delete", $id . " - " . $id2);
					}else{
						$no++;

                        $msg.=" &bull; ID: <b>$id2 ($id)</b>, Query no respawn.<br />";
					}
				}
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
		$year=$_POST["year"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else if(strtolower($_GET["action"]) == "change"){
		$year=$_POST["year"];
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("ramadhanidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	if(empty($year)) $year=date("Y");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Settings -> Ramadhan</title>

    <link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
	<script type="text/javascript" src="js/jquery351.min.js"></script>
	<script type="text/javascript" src="js/bootstrap341.min.js"></script>
	<?php 
	$grabber= setScriptPayroll();
	echo $grabber;
	?>

    <script language="javascript">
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
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Ramadhan List</p>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php&page=1">
<strong>Year &nbsp; &nbsp; :</strong> &nbsp; 
<select name="year" onChange="this.form.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php&page=1&action=change'; this.form.submit();">
<?php
	for($i=date("Y") - 10; $i <= date("Y") + 1; $i++):
		$ya=($year == $i)? " selected": "";
		
		echo "<option value=\"$i\"{$ya}>$i</option>";
	endfor;
?>
</select>
	<div id='container'>
		<div class="modal-body">
			<table id="lookup" class="table table-bordered table-hover table-striped">
				<thead>
					<tr>
						<th>Action</th>
						<th>Group Name</th>
						<th>Start Date</th>	
						<th>End Date</th>	
						<th>Cut In</th>	
						<th>Cut Out</th>	
						<th>Cut Break</th>	
						<th>Impact Shift</th>	
					</tr>
				</thead>
				<tbody>
					<?php
					$i=0;
					
					$FROM="`tbtramadhana`";	
					$WHERE="(`tbtramadhana`.`groupname` like '%$tfind%' or `tbtramadhana`.`fromdate` like '%$tfind%' or `tbtramadhana`.`enddate` like '%$tfind%') and LEFT(`tbtramadhana`.`fromdate`, 4)='$year'";
					
					$FROM2="[dbo].[tbtramadhana]";	
					$WHERE2="([groupname] like '%$tfind%' or [fromdate] like '%$tfind%' or [enddate] like '%$tfind%') 
							and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$year'";
					// akhir pendifinisian
					
					$query="select `groupname`,`fromdate`, `enddate`, `cutin`,`cutout`,`cutbreak`,`shift` AS `calculation` from ".$FROM." where ".$WHERE;
					$query2="select [groupname],[fromdate], [enddate]  from ".$FROM2." where ".$WHERE2;
					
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
								<input type="checkbox" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $key['groupname'];?>^_^<?php echo $key['fromdate'];?>^_^<?php echo $key['enddate'];?>"/>
								<input type="textbox" name="empid<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $key['groupname'];?>^_^<?php echo $key['fromdate'];?>^_^<?php echo $key['enddate'];?>" style="display:none;"/>
								
								<a href="?menu=tbtlistramadhana.php&action=edit&groupname=<?php echo $key['groupname'];?>&startdate=<?php echo $key['fromdate'];?>&enddate=<?php echo $key['enddate'];?>">
									<img src="image/edit.gif" width="20">
								</a>
							</td>
							<td><?php echo $key['groupname']; ?></td>
							<td><?php echo $key['fromdate']; ?></td>										
							<td><?php echo $key['enddate']; ?></td>										
							<td><?php echo $key['cutin']; ?></td>										
							<td><?php echo $key['cutout']; ?></td>										
							<td><?php echo $key['cutbreak']; ?></td>										
							<td><?php echo $key['calculation']; ?></td>										
							
							

								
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
				<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" onClick="window.location='settings.php?menu=tbtlistramadhana.php&&action=add'">	
			</td>
			<td style="width:10px">
			
			</td>
			<td>
				<input type="submit" name="Delete" style="float:left;" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistramadhana.php'" class="button_delete">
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
	/*$FROM="`tbtramadhana`";	
	$WHERE="(`tbtramadhana`.`groupname` like '%$tfind%' or `tbtramadhana`.`fromdate` like '%$tfind%' or `tbtramadhana`.`enddate` like '%$tfind%') and LEFT(`tbtramadhana`.`fromdate`, 4)='$year'";
	
	$FROM2="[dbo].[tbtramadhana]";	
	$WHERE2="([groupname] like '%$tfind%' or [fromdate] like '%$tfind%' or [enddate] like '%$tfind%') 
			and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$year'";
	// akhir pendifinisian
	
  	$query="select `groupname`,`fromdate`, `enddate`, `cutin`,`cutout`,`cutbreak`,`shift` AS `calculation` from ".$FROM." where ".$WHERE;
  	$query2="select [groupname],[fromdate], [enddate]  from ".$FROM2." where ".$WHERE2;
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("groupname" => "groupname", "id" => "fromdate", "name" => "enddate"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Group Name,start Date, End Date, Cut In, Cut Out, Cut Break, Impact Shift");
	$listview->print_list();*/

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
