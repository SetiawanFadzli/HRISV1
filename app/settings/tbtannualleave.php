
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistannualleave.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));

	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];

	$hal="Setting Annual Leave";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistannualleave.php");exit();}
	
	if ($_POST["save"]){
		$amountlv=$_POST['amountlv'];
		$yearlv=$_POST['yearlv'];
		$descr=$_POST['descr'];
		$amountlvx=$_POST['amountlvx'];
		
		save();
		
	}else{
		$amountlvx = getMyCookies("amountlvatts");
		$yearlv = getMyCookies("yearlvatts");
		//echo "29 ".$yearlv." ".$amountlvx."<br/>";exit;
		$sqlquery="SELECT * FROM `tbtannualleave` WHERE `yearlv`='$yearlv'";
		//echo "30 ".$sqlquery."<br/>";		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery,MYSQLI_ASSOC);
		$amountlv=$data['amountlv'];
		$descr=$data['descr'];		
		//echo "32 no ".$amountlv." - ".$noyear."<br/>";//exit;
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $amountlv;global $yearlv;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		global $num;global $amountlvx;

		//echo "44 ".$amountlv." - ".$yearlv." ".$amountlvx." -".getMyCookies("amountlvatts")."<br/>";exit;
		
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){
			$str="SELECT * FROM `tbtannualleave` WHERE `yearlv`='$yearlv' ";
			//echo "53 ".$str."<br/>";exit;
			$qry=sql_query($str);
			$r=sql_fetch_array($qry,MYSQLI_ASSOC);
			if($r){
				$query="UPDATE `tbtannualleave` set `amountlv` = '$amountlv',`descr` = '$descr',
				`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username' ";				
				$query.=" WHERE `yearlv` = '$yearlv' ";
				
				//echo "61 ".$query."<br/>";exit;
			}else{
				$query="INSERT INTO `tbtannualleave` (`amountlv`, `yearlv`, `descr`, `updated`, `username`) VALUES 
				('$amountlv', '$yearlv', '$descr', '".date('Y-m-d H:m:s')."', '$keico_username')";
				
				//echo "66 ".$query."<br/>";exit;					
			}
			
			$aktif=1;
			
			$hasil=sql_query($query);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $yearlv." - ".$amountlv);
					}else{
						Log_User("Update", $hal, $yearlv." - ".$amountlv);
					}
					
					//update cuti yg berubah berdasarkan tahun
					$ann="UPDATE tbempleavehis SET creditlv='$amountlv' WHERE yearlv='$yearlv'";
					sql_query($ann);
					//update sisa cuti yg berubah berdasarkan tahun dan sisa
					$ann="UPDATE tbempleavehis SET rest='$amountlv' WHERE yearlv='$yearlv' and rest='$amountlvx' ";
					//echo "87 ".$ann."<br/>";//exit;
					sql_query($ann);
					$hal="Update Employee Leave history";
					Log_User("Update", $hal, $yearlv." - ".$amountlvx." to ".$amountlv);
					
					echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistannualleave.php';</script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
			
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
	}
	
	
	if($yearlv==""){
		$yearlv=date('Y');
	}
		
?>
<html>
<head>
<title>Table -&gt; Annual Leave</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var nolast=frm.nolast.value.replace(" ","");
		var noyear=frm.descr.value.replace(" ","");
		if (nolast!="" || noyear!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{		
			alert('Required is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Annual Leave</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtannualleave.php">
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="2" class="title_in_box1">Annual Leave Information</td>
			</tr>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
			<tr>
				<td width="126" height="27"><strong>Amount of leave</strong></td>
				<td width="786">
					<input name="amountlv" type="number" min="1" max="99" onkeyup='CleanSpecialChar(this.value,this);' 
					value="<?php echo $amountlv; ?>" style="width:80; height:30;text-align:center;font-weight:bold;"
					oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
					maxlength = "2"/> 
					<input type="" name="amountlvx" id="amountlvx" value="<?php echo $amountlvx; ?>" size="1"/>
				</td>
			</tr>
				<td height="27"><strong>Year</strong></td>
					<td>
						<select class="textbox" name="yearlv">
						<?php
							for($i=2018;$i<=date("Y") + 1;$i++){
								if($i==$yearlv) $ya="selected"; else $ya="";
								echo "<option value=\"$i\" $ya> $i</option>";			
							}
						  ?>
						</select class="textbox">
					</td>
			<tr>
			</tr>
			<tr>
				<td height="27" valign="top"><strong>Description</strong></td>
				<td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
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
				<th height="5" class="asADS" scope="row"></th>
			</tr>
			<tr>
				<td class="asADS">
					<?php if($fnmu=='c'){ ?>
							<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
					<?php } ?>
					
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistannualleave.php'">
					
					<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					<span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;* = Required</span>
				</td>
			</tr>
			<tr>
				<th height="5" class="asADS" scope="row"></th>
			</tr>
		</table>
    </div>
	
</form>
</body>
</html>

