<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>
<?php	

	if (!isset($idkpi)){
		$idkpi="";
	}
	$countquestc=(!empty($_POST["countquestc"]))?intval($_POST["countquestc"]):$countquestc;
	$idkpi=(!empty($_GET["idkpi"]))?($_GET["idkpi"]):$idkpi;
	$levelusr=(!empty($_POST["levelusr"]))?($_POST["levelusr"]):$levelusr;
	
	//$kpiindicatorc=array("");	
	//$kpiweightc=array("");
	//$kpitargetc=array("");
	//$kpiunitc=array("");	
	
	
	if ($countquestc>0){
		$i=0;		
		$ttl_kpisubweightc=0;
		
		if(!empty($idkpi)){
			$query="select * from `tbaprkpia_b_competency` where `idkpi`='$idkpi' order by `seqno` asc";			
			$mysql=sql_query($query);
			$num=sql_num_rows($mysql);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$i++;
				$kpiindicatorc[$i]=$r["comp_indicator"];	
				$kpitypec[$i]=$r["comp_type"];			
				$kpiweightc[$i]=$r["comp_weight"];
				$ttl_kpisubweightc+=$kpiweightc[$i];
				$kpitargetc[$i]=$r["comp_target"];
				$kpiunitc[$i]=$r["comp_polarity"];
				//echo $i." ".$kpiweightc[$i]."<br/>";
			}
			
			if ($num==0) {
				$query="select * from `tbaprcomtbla` WHERE `levelusr`='$levelusr' ";
				//echo " levelusr ".$query." ".$countquestc."<br/>";
				
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if ($r) {
					$countquestc=$r["countcomp"];
					$kpiindicatorc1=explode(",",$r['competency']);
					$kpitargetc1=explode(",",$r['target']);
					$kpiweightc1=explode(",",$r['weighted']);
					$kpiunitc1=explode(",",$r['polarity']);
					//print_r ($descra);exit;
					for ($i=1;$i<=$countquestc;$i++){
						$kpiindicatorc[$i]=$kpiindicatorc1[$i-1];
						$kpitargetc[$i]=$kpitargetc1[$i-1];
						$kpiweightc[$i]=$kpiweightc1[$i-1];
						$kpiunitc[$i]=$kpiunitc1[$i-1];
					}
				}
			}
			
		}else{
			for($i=1;$i<=$countquestc;$i++){
				if (!isset($_POST["kpiindicatorc".$i])){
					$_POST["kpiindicatorc".$i]="";
				}
				if (!isset($_POST["kpitypec".$i])){
					$_POST["kpitypec".$i]="";
				}
				if (!isset($_POST["kpiweightc".$i])){
					$_POST["kpiweightc".$i]="";
				}
				if (!isset($_POST["kpitargetc".$i])){
					$_POST["kpitargetc".$i]="";
				}
				if (!isset($_POST["kpiunitc".$i])){
					$_POST["kpiunitc".$i]="";
				}
				$kpiindicatorc[$i]=$_POST["kpiindicatorc".$i];
				$kpitypec[$i]=$_POST["kpitypec".$i];
				$kpiweightc[$i]=$_POST["kpiweightc".$i];
				$kpitargetc[$i]=$_POST["kpitargetc".$i];
				$kpiunitc[$i]=$_POST["kpiunitc".$i];
				if (!isset($kpiweightc[$i]) || $kpiweightc[$i]==""){
					$kpiweightc[$i]=0;
				}
				if (!isset($ttl_kpisubweightc)){
					$ttl_kpisubweightc=0;
				}
				$ttl_kpisubweightc+=$kpiweightc[$i];
			}
		}
	}
?>
<?php
			if($countquestc>0){
		?>
<table width="987" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
    <td width="997" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">Competency Information</span></strong></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27" scope="row" style="padding:0"><table width="983" border="1" cellpadding="0" cellspacing="0">
      <tr>
        <td width="34" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
        <td width="350" align="center" valign="top" bgcolor="#FFFFCC"><strong>Competency</strong></td>		
		<td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Target</strong></td>
        <td width="84" align="center" valign="top" bgcolor="#FFFFCC"><strong>Weight</strong></td>        
        <td width="76" align="center" valign="top" bgcolor="#FFFFCC"><strong>Polarity</strong></td>
        </tr>
    <?php
		for ($i=1;$i<=$countquestc;$i++){
			$kpiweightc[$i]=($kpiweightc[$i]<>"")?($kpiweightc[$i]):"0";
	?>
      <tr>
        <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
        <td valign="top" style="padding-left:10px;padding-top:3px">
			<input name="kpiindicatorc<?php echo $i;?>" type="text" id="kpiindicatorc<?php echo $i;?>" style="background:#FFF" size="100"   value="<?php echo $kpiindicatorc[$i];?>" />
		</td>		
		<td valign="top" style="padding-left:10px;padding-top:3px"><strong>
          <input name="kpitargetc<?php echo $i;?>" type="text" id="kpitargetc<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitargetc[$i];?>" size="4" onkeypress="return NumberOnly(event)"/>
        </strong></td>
		
        <td align="center" style="padding-left:10px;padding-top:3px"><strong>
          <input name="kpiweightc<?php echo $i;?>" type="text" id="kpiweightc<?php echo $i;?>" style="background:#FFF;text-align:center" onkeypress="return NumberOnly(event)"  onKeyDown="KPI_autoSUMC();" onKeyUp="KPI_autoSUMC();" value="<?php echo $kpiweightc[$i];?>" size="5" maxlength="5"/>
        </strong></td>
		
        
        <td valign="top" style="padding-left:10px;padding-bottom:3px">
			<strong>
				<select name="kpiunitc<?php echo $i;?>" id="kpiunitc<?php echo $i;?>">           
				<?php 

				//$arrPos=array(1=>"Min","Max");
				$arrPos=array(1=>"Max");

				for($j=1;$j<=count($arrPos);$j++){ 
					$pos=$arrPos[$j];
					$ya=(strtolower($pos) == strtolower($kpiunitc[$i]))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos</option>";
				} 

				?>
				</select>

			</strong>
		</td>
        </tr>
      <?php
		}
	  ?>
      <tr>
        <td height="25" colspan="3" align="center" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
        <td align="center" bgcolor="#F3F3F3" style="padding-left:10px;padding-top:3px">
		<span style="border:1px solid #CCCCCC; border-top:0;">
          <input name="ttl_kpisubweightc" type="text" id="ttl_kpisubweightc"  onkeypress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweightc;?>" size="4" maxlength="5" style="text-align:center" readonly="readonly" />
        </span></td>
        
        <td valign="top" bgcolor="#F3F3F3"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
          <input type="hidden" name="row2" id="row2" value="<?php echo $countquestc;?>" />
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
		//echo "i ".$kpiweightc[$i]."<br/>";
			}
?>
