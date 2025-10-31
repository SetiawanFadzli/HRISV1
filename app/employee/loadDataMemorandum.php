<?php
	session_start();
	error_reporting(0);
	$con=mysqli_connect("localhost","root","");
	mysqli_select_db($con,"hr_hrms_rider");
	
	$FROM="`tbempinfa`";

	$now=date("Y-m-d");
	
	$WHERE=" WHERE (`resigndate`>='$now' OR`resigndate`='')";
	$WHERE.=" AND (`empactive`='Active')";
	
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
	// echo "36 ".$query."<br/>";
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
		$sisacuti2tahunlalu="";
		if ($D['empcatid'] <> "3,Harian Lepas"){
			$empid=$D['empid'];
			$empstsid=$D['empstsid'];
			
			if($empstsid=="2,Permanent") { 
				$joindt=$D['hiredate'];
				$hire=substr($joindt,-5,5);
				$leavedt=date('Y')."-".$hire;				
			}elseif($empstsid=="1,Contract") {
				$joindt=$D['pointofdate'];
				$hire=substr($joindt,-5,5);
				$leavedt=date('Y')."-".$hire;			
			}else{
				$leavedt="";
				$leaveexpr ="";
			}
						
			$dtold=date("Y");
			$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
			//echo "543 ".$str."<br>";
			$sql=MYSQLI_QUERY($con,$str);
			$data=MYSQLI_fetch_array($sql,1);
			$sisacutitahunini=$data['rest'];//6-$leavethisyearbeused;
			$sisacutitahunini=($sisacutitahunini<0)?"":$sisacutitahunini;
				
			$dtold1=date("Y")-1;
			$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
			$sql1=MYSQLI_QUERY($con,$str1);
			$data1=MYSQLI_fetch_array($sql1,1);
			$sisacutitahunlalu=$data1['rest']; //sisa cuti di 1 tahun lalu
			$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
				
			$dtold2=date("Y")-2;
			$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
			$sql2=MYSQLI_QUERY($con,$str2);
			$data2=MYSQLI_fetch_array($sql2,1);
			$sisacuti2tahunlalu=$data2['rest']; //sisa cuti di2  tahun lalu
			$sisacutit2ahunlalu=($sisacutit2ahunlalu<0)?"":$sisacutit2ahunlalu;

			$mk=0;
			if(!isset($joindt)){$joindt="";}
			if($joindt<>""){
				$diff  = date_diff(date_create($joindt), date_create($leavedt));
				$mk=$diff->y;
			}

			if (($empstsid=="1,Contract") && ($mk<10)) {
				$sisacuti2tahunlalu="";
				$sisacutitahunlalu="";
				$sisacutitahunini="";
				$sisacutibersamatahunini="";
			}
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
	
	<td width="100" align="center" style="<?php echo $border4;?>"> <?php echo $D['empid'];?></td>	
	<td width="80" align="center" style="<?php echo $border4;?>"><?php echo $D['NIK'];?></td>
	
	<td width="200" align="LEFT" style="<?php echo $border1;?>"><?php echo $D['firstname']." ".$D['midname']." ".$D['lastname'];?></td>
	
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
