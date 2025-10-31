<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>
<?php	
	
	if (!isset($_GET["idkpi"])){
		$_GET["idkpi"]="";
	}
	if (!isset($idkpi)){
		$idkpi="";
	}
	if (!isset($_GET["idkpix"])){
		$_GET["idkpix"]="";
	}
	if (!isset($idkpix)){
		$idkpix="";
	}
	if (!isset($countquest)){
		$countquest="";
	}
		
	$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;
	$idkpi=(!empty($_GET["idkpi"]))?($_GET["idkpi"]):$idkpi;
	$idkpix=$_GET["idkpix"];
	
	//echo "masuk1 ".$_POST["idkpi"]." - ".$_GET["idkpix"]." -- ".$idkpi." ? ".$idkpix."<br/>";//exit;
	//echo "masuk2 ".$_POST["countquest"]." - ".$_GET["countquest"]." -- ".$countquest."<br/>";//exit;
	//echo "masuk3 ".$_GET["action"]." - ".$_GET["processquest"]." -- ".$_GET['actionprocess']."<br/>";//exit;
	//$idkpi=(!empty($idkpi))?($idkpi):$_POST["idkpi"];
	//$kpiindicator=array("");
	//$kpimainarea=array("");
	//$kpiweight=array("");
	//$kpitarget=array("");
	//$kpiunit=array("");
	//$kpiadequacy=array("");
	
	if ($countquest>0){
		$i=0;
		$ttl_kpisubweight=0;
		
		if(!empty($idkpi)){
			$query="select * from `tbaprkpia_b_kpi` where `idkpi`='$idkpi' order by `seqno` asc";
			//echo "masukb ".$query."<br/>";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$i++;
				$kpiindicator[$i]=$r["kpi_indicator"];
				$kpitype[$i]=$r["kpi_type"];
				$kpiweight[$i]=$r["kpi_weight"];
				$ttl_kpisubweight+=$kpiweight[$i];
				$kpitarget[$i]=$r["kpi_target"];
				$kpiunit[$i]=$r["kpi_polarity"];
				//echo $i." ".$kpiweight[$i]."<br/>";
			}
			//echo $i." total ".$ttl_kpisubweight."<br/>";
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
				$kpiindicator[$i]=$_POST["kpiindicator".$i];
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
?>
<?php
			if($countquest>0){
				//echo "tot ".$ttl_kpisubweight."<br/>";
		?>
<table width="987" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
    <td width="997" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">KPI Information</span></strong></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27" scope="row" style="padding:0"><table width="983" border="1" cellpadding="0" cellspacing="0">
      <tr>
        <td width="34" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
        <!--<td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Main Work Area</strong></td>-->
        <td width="350" align="center" valign="top" bgcolor="#FFFFCC"><strong>Key Performance Indicator</strong></td>
		<td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Type</strong></td>
		<td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Target</strong></td>
        <td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Weight</strong></td>        
        <td width="76" align="center" valign="top" bgcolor="#FFFFCC"><strong>Polarity</strong></td>
        <<td width="108" align="center" valign="top" bgcolor="#FFFFCC"><strong>Unit</strong></td>
        </tr>
    <?php
		for ($i=1;$i<=$countquest;$i++){
			$kpiweight[$i]=($kpiweight[$i]<>"")?($kpiweight[$i]):"0";
	?>
      <tr>
        <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
         <td valign="top" style="padding-left:10px;padding-top:3px">			
			<input name="kpiindicator<?php echo $i;?>" type="text" id="kpiindicator<?php echo $i;?>" style="background:#FFF" size="90"   value="<?php echo $kpiindicator[$i];?>" />
		</td>
		<td valign="top" style="padding-left:10px;padding-bottom:3px"><strong>

			<select name="kpitype<?php echo $i;?>" id="kpitype<?php echo $i;?>">
            <?php 

			$arrPos=array(1=>"Main","Support","Shared");

			for($j=1;$j<=count($arrPos);$j++){ 
				$pos=$arrPos[$j];
				$ya=(strtolower($pos) == strtolower($kpitype[$i]))?"selected":"";
				echo "<option value=\"$pos\" $ya> $pos</option>";
			} 

			?>
            </select>

        </strong></td>
		<td valign="top" style="padding-left:10px;padding-top:3px"><strong>
          <input name="kpitarget<?php echo $i;?>" type="text" id="kpitarget<?php echo $i;?>" style="background:#FFF;text-align:center" value="<?php echo $kpitarget[$i];?>" size="4" onkeypress="return NumberOnly(event)"/>
        </strong></td>
		
        <td align="center" style="padding-left:10px;padding-top:3px"><strong>
          <input name="kpiweight<?php echo $i;?>" type="text" id="kpiweight<?php echo $i;?>" style="background:#FFF;text-align:center" onkeypress="return NumberOnly(event)"  onKeyDown="KPI_autoSUM();" onKeyUp="KPI_autoSUM();" value="<?php echo $kpiweight[$i];?>" size="3" maxlength="3"/>
        </strong></td>
	       
        <td valign="top" style="padding-left:10px;padding-bottom:3px">
			<strong>
				<select name="kpipolarity<?php echo $i;?>" id="kpipolarity<?php echo $i;?>">           
				<?php 				
				$arrPos=array(1=>"Min","Max");
				//$arrPos=array(1=>"Max");

				for($j=1;$j<=count($arrPos);$j++){ 
					$pos=$arrPos[$j];
					$ya=(strtolower($pos) == strtolower($kpipolarity[$i]))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos</option>";
				} 
				?>
				</select>
			</strong>
		</td>

        <td valign="top" style="padding-left:10px;padding-bottom:3px">
			<strong>
				<select name="kpiunit<?php echo $i;?>" id="kpiunit<?php echo $i;?>">           
				<?php 				
				$arrPos2=array(1=>"%","$", "Rp", "USD", "kg", "km", "s");

				for($j=1;$j<=count($arrPos2);$j++){ 
					$pos2=$arrPos2[$j];
					$ya=(strtolower($pos2) == strtolower($kpiunit[$i]))?"selected":"";
					echo "<option value=\"$pos2\" $ya> $pos2</option>";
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
        <td height="25" colspan="4" align="center" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
        <td align="center" bgcolor="#F3F3F3" style="padding-left:10px;padding-top:3px">
		<span style="border:1px solid #CCCCCC; border-top:0;">
          <input name="ttl_kpisubweight" type="text" id="ttl_kpisubweight"  onkeypress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight;?>" size="3" maxlength="3" style="text-align:center" readonly="readonly" />
        </span></td>
        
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
