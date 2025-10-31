<?php
session_start();
error_reporting(0);
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");
?>

<?php
$FROM="`tbempinfa`";

$now=date("Y-m-d");

$WHERE=" WHERE (`resigndate`>='$now' OR`resigndate`='')";

if($_POST['filterdiv']<>""){
	$WHERE.=" AND (`divisionid`='".$_POST['filterdiv']."')";
}else{
	$WHERE.="";
}

if($_POST['dptFilter']<>""){
	$WHERE.=" AND (`deptid`='".$_POST['dptFilter']."')";
}else{
	$WHERE.="";
}

if($_POST['filtercat']<>""){
	$WHERE.=" AND (`empcatid`='".$_POST['filtercat']."')";
}else{
	$WHERE.="";
}

$Arr_ex=explode(",",trim($_POST['txtarea']));
$Arr_Uniq=array_unique($Arr_ex);

$query="SELECT * FROM ".$FROM.$WHERE." ORDER BY `tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbempinfa`.`empcatid`,`tbempinfa`.`firstname`";

// echo "41 ".$query."<br/>";

$Q=MYSQLI_QUERY($con,$query);
$i=0;
while($D=MYSQLI_fetch_array($Q,1)){
	$i++;
	
	if(strtolower($D['empactive'])=="not active"){
		$bgcolor="style='color:red;'";
	}else{
		$bgcolor="";
	}
		$sisacutitahunini="";
		$sisacutitahunlalu="";
		$sisacutibersamatahunini="";
		if ($D['empcatid'] <> '3,Harian Lepas'){
			$empid=$D['empid'];
			
			$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
			 where A.`empid`='$empid'  And YEAR(A.datet)=".date("Y")." and B.reduceleave='1'  and (A.`approved`='c' and A.`approved2`='c')";
			
			$exc_sql = MYSQLI_QUERY($con,$sql);
			$dtleave = MYSQLI_fetch_array($exc_sql,1);
			$leavethisyearbeused = $dtleave['TOTAL']; //summary cuti di tahun ini
			$sisacutitahunini=6-$leavethisyearbeused;
			
			$dtold=date("Y")-1;
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "543 ".$str."<br>";
			$sql=MYSQLI_QUERY($con,$str);
			$data=MYSQLI_fetch_array($sql,1);
			$sisacutitahunlalu=$data['rest']; //sisa cuti di tahun lalu
			
			$dtnew=date("Y");
			$str="SELECT SUM(`during`) AS TOTCB FROM `tbaleavea` WHERE `empid`='$empid' and year(datet)='$dtnew' and leaveid='CBM,Cuti Bersama'";
			//echo "550 ".$str."<br>";
			$sql=MYSQLI_QUERY($con,$str);
			$data=MYSQLI_fetch_array($sql,1);
			$sisacutibersamatahunini=6-$data['TOTCB'];
		}
		
?>

<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
	<td style="<?php echo $padding.";".$border4;?>" width="10">
		<?php
		if(array_search($D['empid'],$Arr_Uniq)==true){
		
			$ya_check="checked='checked'";
		}else{
			$ya_check="";
		}
		?>
		<input id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);" value="<?php echo $D['empid'];?>" <?php echo $ya_check;?>  type="checkbox" name="chk_up<?php echo $i;?>"/>
		<input type='text'  name="empid_up<?php echo $i;?>" id="empid_up<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none"/>
	</td>
	
	<td width="100" align="center" style="<?php echo $border4;?>"> <?php echo $D['empid'];?>
		<?php /*
		<div class="tooltip"> 
			<?php $x_empid=$D['empid']; echo $D['empid'];?>
			<span class="tooltiptext">
				<?php
				$S_dep="SELECT * FROM tbaleavea where empid='$x_empid' order by `datet` DESC";																																						
				$Q_dep=MYSQLI_QUERY($con,$S_dep);
				?>
				<table>
					<tr>
					  <th>Date</th>
					  <th>Day</th>
					  <th>Name</th>
					  <th>Descr</th>
					  <th>Approved</th>
					</tr>
					<?php
						$no=0;	
						$appov='';			
						while($dty=MYSQLI_fetch_array($Q_dep,1)){
							$no++;
							if ($dty['approved']=='c'){
								$appov="v";
							}
							?>
							<tr>
								<td><?php echo $dty['datet'];?></td>
								<td><?php echo $dty['during'];?></td>
								<td><?php echo $dty['leaveid'];?></td>
								<td><?php echo $dty['descr'];?></td>
								<td><?php echo $appov;?></td>
								
							</tr>
							<?php
						}
					?>
				</table>
			</span>
		</div>
		*/?>
	</td>
	
	<td width="80" align="center" style="<?php echo $border4;?>">
		<?php echo $D['NIK'];?>
	</td>
	
	<td width="200" align="LEFT" style="<?php echo $border1;?>">
		<?php
			echo $D['firstname']." ".$D['midname']." ".$D['lastname'];
		?>
	</td>
	
	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($divid,$divname)=explode(",",$D['divisionid']);
			echo $divname;
		?>
	</td>

	<td width="200" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($DPID,$DPNAME)=explode(",",$D['deptid']);
			echo $DPNAME;
		?>
	</td>

	<td width="100" align="left" style="<?php echo $border1;?>">
		<?php
			LIST($catid,$catname)=explode(",",$D['empcatid']);
			echo $catname;
		?>
	</td>


</tr>
<?php
}
?>

<style>
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 300px;
  background-color: #B0C4DE;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  position: absolute;
  z-index: 1;
  bottom: 125%;
  left: 50%;
  margin-left: -60px;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}
</style>
