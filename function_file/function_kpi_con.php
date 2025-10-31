<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>
<script language="javascript" type="text/javascript">
	function getquest_quest(A){
	
	var obj = document.getElementById("subquest" + A);
	var oForm= document.forms['frmAprsl'];
	var sBody = getRequestBody(oForm);
	
	XMLHttpRequestObject.open("POST", "function_file/function_quest_con.php?processquest=1&CountQuest="+A, true);
	XMLHttpRequestObject.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	XMLHttpRequestObject.onreadystatechange = function(){
		if (XMLHttpRequestObject.readyState == 4 &&	XMLHttpRequestObject.status == 200) {
			obj.innerHTML = XMLHttpRequestObject.responseText;	
		}
	}		
	XMLHttpRequestObject.send(sBody);
}
</script>
<?php	
	
		if (!isset($idkpi)){
			$idkpi="";
		}
		if (!isset($_GET["idkpix"])){
			$_GET["idkpix"]="";
		}
		if (!isset($idkpix)){
			$idkpix="";
		}
	//echo "masuk1 ".$_POST["idkpi"]." - ".$_GET["idkpix"]." -- ".$idkpi." ? ".$idkpix."<br/>";//exit;
	//echo "masuk2 ".$_POST["countquest"]." - ".$_GET["countquest"]." -- ".$countquest."<br/>";//exit;
	//echo "masuk3 ".$_GET["action"]." - ".$_GET["processquest"]." -- ".$_GET['actionprocess']."<br/>";//exit;
	$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;
	$idkpi=(!empty($_GET["idkpi"]))?($_GET["idkpi"]):$idkpi;
	//$idkpi=(!empty($idkpi))?($idkpi):$_POST["idkpi"];
	$kpiindicator=array("");
	$kpimainarea=array("");
	$kpiweight=array("");
	$kpitarget=array("");
	$kpiunit=array("");
	$kpiadequacy=array("");
	$idkpix=$_GET["idkpix"];
	
	if ($countquest>0){
		$i=0;
		//$ttl_kpisubweight=0;
		
		if(!empty($idkpi)){
			$query="select * from `tbaprkpicona_b_kpi` where `idkpi`='$idkpi' order by `seqno` asc";
			//echo "masukb ".$query."<br/>";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$i++;
				$kpiindicator[$i]=$r["kpi_indicator"];				
				//$ttl_kpisubweight+=$kpiweight[$i];
								
				$S="SELECT * FROM `tbaprkpicona_b_kpi_quest` where `idkpi`='$idkpi' AND `seqno`='$i'";
				$Q=sql_query($S);
				if (!isset($countSubQuest[$i])){
					$countSubQuest[$i]="";
				}
				$countSubQuest[$i]=sql_num_rows($Q);
				
				//echo $i." ".$kpiweight[$i]."<br/>";
			}
			//echo $i." total ".$ttl_kpisubweight."<br/>";
		}else{
			for($i=1;$i<=$countquest;$i++){
				if (!isset($_POST["kpiindicator".$i])){
					$_POST["kpiindicator".$i]="";
				}
				$kpiindicator[$i]=$_POST["kpiindicator".$i];
				//$ttl_kpisubweight+=$kpiweight[$i];
			}
		}
	}

	if($countquest>0){
		//echo "tot ".$ttl_kpisubweight."<br/>";
	?>
<table width="987" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
    <td width="997" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">Question</span></strong></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27" scope="row" style="padding:0"><table width="983" border="1" cellpadding="0" cellspacing="0">
      <tr>
        <td width="34" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
        <!--<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Main Work Area</strong></td>-->
        <td width="350" align="center" valign="top" bgcolor="#FFFFCC"><strong>Question Topic</strong></td>
		<td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Count Question</strong></td>

        <!--<td width="108" align="center" valign="top" bgcolor="#FFFFCC"><strong>Threshold</strong></td>-->
        </tr>
    <?php
		for ($i=1;$i<=$countquest;$i++){
			//$kpiweight[$i]=($kpiweight[$i]<>"")?($kpiweight[$i]):"0";
			$HJI=$i;
	?>
      <tr>
        <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
        <td valign="top" style="padding-left:10px;padding-top:3px">			
			<input name="kpiindicator<?php echo $i;?>" style="width:790px;" type="text" id="kpiindicator<?php echo $i;?>" style="background:#FFF" size="90"   value="<?php echo $kpiindicator[$i];?>" />
			
			<div id="subquest<?php echo $i;?>">
				<?php 
					if($idkpi<>""){
				?>
				<table width="787" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td height="27" scope="row" style="padding:0">
							<table width="783" border="1" cellpadding="0" cellspacing="0">
								<tr>
									<td width="34" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
									<td width="350" align="center" valign="top" bgcolor="#FFFFCC"><strong>Question</strong></td>
								</tr>
								<?php
									// for ($k=1;$k<=$countSubQuest[$i];$k++){
										
										$SSubQuest="SELECT * FROM `tbaprkpicona_b_kpi_quest` WHERE `idkpi`='$idkpi' AND `seqno`='$i'";
										// echo "111 =>".$SSubQuest."<br/>";
										$QSubQuest=sql_query($SSubQuest);
										while($DSubQuest=sql_fetch_array($QSubQuest, MYSQLI_ASSOC)){
										
								?>
										<tr>
											<td height="25" align="center" valign="top"><strong><?php echo $k.".";?></strong></td>
											<td valign="top" style="padding-left:10px;padding-top:3px">			
												<input name="questindicator<?php echo $k;?>" type="text" id="questindicator<?php echo $k;?>" style="width:750px;background:#FFF"  value="<?php echo $DSubQuest['kpi_indicator'];?>" />
											</td>
										</tr>
								<?php
										}
										
									// }
								?>
								<tr>
									<td height="25" colspan="4" align="center" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
									<td valign="top" bgcolor="#F3F3F3"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
										<input type="hidden" name="row1" id="row1" value="<?php echo $countquest;?>" />
										</span>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<?php
					}
				?>
				 <?php //require_once "function_file/function_quest_con.php";?>
				<!--<table border="1">
					<!--<tr>
						<td>TES QUESTION</td>
					</tr>
				</table>-->
			</div>
		
		</td>
		<td valign="top" style="padding-left:10px;padding-bottom:3px">
			<?php 
				if (!isset($countSubQuest[$i])){
					$countSubQuest[$i]="";
				}
			?>
			<input type="text" name="countquestion<?php echo $i;?>" onKeyUp="getquest_quest(<?php echo $i;?>)" value="<?php echo $countSubQuest[$i];?>"/>
		</td>
		</tr>
      <?php
		}
	  ?>
      <tr>
        <td height="25" colspan="4" align="center" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
        <!--<td align="center" bgcolor="#F3F3F3" style="padding-left:10px;padding-top:3px">
			<span style="border:1px solid #CCCCCC; border-top:0;">
			  <input name="ttl_kpisubweight" type="text" id="ttl_kpisubweight"  onkeypress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight;?>" size="3" maxlength="3" style="text-align:center" readonly="readonly" />
			</span>
		</td>-->
        
        <td valign="top" bgcolor="#F3F3F3"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
          <input type="hidden" name="row1" id="row1" value="<?php echo $countquest;?>" />
        </span></td>
      </tr>
      </table>
      </td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table>
<?php
			}
		?>
