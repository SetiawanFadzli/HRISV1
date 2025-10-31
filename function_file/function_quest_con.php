<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>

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
	$idTopicQuest=$_GET['CountQuest'];
	// echo "5 <br/>";
	//echo "6 =>".$idTopicQuest."<br/>";
	
	if(!isset($countSubQuest)){
		$countSubQuest="";
	}
	
	$countquest=(!empty($_POST["countquestion".$idTopicQuest]))?intval($_POST["countquestion".$idTopicQuest]):$countSubQuest;
	$idkpi=(!empty($_GET["idkpi"]))?($_GET["idkpi"]):$idkpi;
	
	$questindicator=array("");
	$kpimainarea=array("");
	$kpiweight=array("");
	$kpitarget=array("");
	$kpiunit=array("");
	$kpiadequacy=array("");
	$idkpix=$_GET["idkpix"];
	
	if ($countquest>0){
		$i=0;
		$ttl_kpisubweight=0;
		
		if(!empty($idkpi)){
			$query="select * from `tbaprkpia_b_kpi` where `idkpi`='$idkpi' order by `seqno` asc";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$i++;
				$questindicator[$i]=$r["kpi_indicator"];
				$kpitype[$i]=$r["kpi_type"];
				$kpiweight[$i]=$r["kpi_weight"];
				$ttl_kpisubweight+=$kpiweight[$i];
				$kpitarget[$i]=$r["kpi_target"];
				$kpiunit[$i]=$r["kpi_polarity"];
			}
		}else{
			for($i=1;$i<=$countquest;$i++){
				if (!isset($_POST["kpiindicator".$i])){
					$_POST["kpiindicator".$i]="";
				}
				if (!isset($_POST["kpitype".$i])){
					$_POST["kpitype".$i]="";
				}
				if (!isset($_POST["kpiweight".$i])){
					$_POST["kpiweight".$i]="";
				}
				if (!isset($_POST["kpitarget".$i])){
					$_POST["kpitarget".$i]="";
				}
				if (!isset($_POST["kpiunit".$i])){
					$_POST["kpiunit".$i]="";
				}
				$questindicator[$i]=$_POST["kpiindicator".$i];
				$kpitype[$i]=$_POST["kpitype".$i];
				$kpiweight[$i]=$_POST["kpiweight".$i];
				$kpitarget[$i]=$_POST["kpitarget".$i];
				$kpiunit[$i]=$_POST["kpiunit".$i];
				if (!isset($kpiweight[$i]) || $kpiweight[$i]==""){
					$kpiweight[$i]=0;
				}
				if (!isset($ttl_kpisubweight)){
					$ttl_kpisubweight=0;
				}
				$ttl_kpisubweight+=$kpiweight[$i];
			}
		}
	}

	if($countquest>0){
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
							for ($i=1;$i<=$countquest;$i++){
								$kpiweight[$i]=($kpiweight[$i]<>"")?($kpiweight[$i]):"0";
						?>
								<tr>
									<td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
									<td valign="top" style="padding-left:10px;padding-top:3px">			
										<input name="questindicator_<?php echo $idTopicQuest;?>_<?php echo $i;?>" type="text" id="questindicator_<?php echo $idTopicQuest;?>_<?php echo $i;?>" style="width:750px;background:#FFF"  value="" />
									</td>
								</tr>
						<?php
							}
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
