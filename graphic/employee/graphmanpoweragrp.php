<?php
	session_start();
	ob_start();
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";
	
	session_start();
	// sesuai kan root file mPDF anda
	/*$nama_dokumen='Rep_Client'; //Beri nama file PDF hasil.
	define('_MPDF_PATH','mpdf60/'); //sesuaikan dengan root folder anda
	include(_MPDF_PATH . "mpdf.php"); //includekan ke file mpdf
	$mpdf=new mPDF('utf-8', 'A4'); */// Create new mPDF Document
	//Beginning Buffer to save PHP variables and HTML tags
	ob_start();
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	$company=getMyCookies("companyid");
	//$criteria=getMyCookies("criteria");	
	$criteria=$_GET["criteria"];	
	$detail=$_GET["detail"];
	$det_x=explode(",",$detail);
	
	//echo $criteria;
    $keico_username=getMyCookies("keico_username");
	$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
				
	$n=0;
	switch (strtolower($criteria)){
		case "division":				
			if(empty($company)){
				$company=Cek_Access_ListComp("`branchfrid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `branchfrid`='$company' ";
			}
			
			$div=Cek_Access_ListDiv("CONCAT(`divisionid`, ',' , `divisionname`)",$keico_username);
			
			if(!empty($div)){				
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			
			if(!empty($where))$where=" Where ".$where;	
			// end get where 1
	
			// Get Where 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			// end Where 2			
			$query="select * from `tbtdivisiona` ".$where;
			
			//total employee
			$queryemp = "SELECT count(*) as ttlemp FROM `tbempinfa`  ".$where2;		
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$queryemp=convert_query($query, 1);
			}else{
				$queryemp=$queryemp;
			}				
			$execute=sql_query($queryemp);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttlemp=$row['ttlemp'];//jumlah employee				
			//end total employee-------------------------------------


			$query.=" order by divisionname";			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){				
				if ($detail!=''){
					$det=$r['divisionid'].",".$r['divisionname'];
					$adadata=0;
					for ($jj=0;$jj<=count($det_x);$jj++){
						if ($det_x[$jj]==$r['divisionid']){
							$adadata=1;
							break;
						}
					}	
					if ($det_x[0]=="*"){
						$adadata=1;
					}			
					if ($adadata==0){						
						goto lanjutkanrecord;
					}
				}
				
				$n++;
				$kode[$n]=$r['divisionid'];
				$dept[$n]=$r['divisionname'];
				
				for ($i=1; $i <= count($arrcat); $i++){		
					$query = "SELECT count(divisionid) as total FROM `tbempinfa` ";
					$query .= "where `divisionid`='".$r['divisionid'].",".$r['divisionname']."' and `empcatid`='".$arrcat[$i]."'";	
					if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
						$query=convert_query($query, 1);
					}else{
						$query=$query;
					}				
					//convert_query($query);
					//echo $query."<br>";
					$execute=sql_query($query);
					$row=sql_fetch_array($execute,MYSQLI_ASSOC);
					$ttl=$row['total'];
					$ttl=$ttl;
					$totalC[$n][$i]=$ttl;

					if ($ttlemp==0 || intval($ttl)==0){
						$value[$n][$i]=0;
					}else{
						$value[$n][$i]=(intval($ttl) * 100) / $ttlemp;
					}	
				}
				lanjutkanrecord:
			}
			
			break;
		case "department":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`branchfrid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`deptname`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			// END WHERE 1
			
			// GET WHERE 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbtdepta`".$where;

			//total employee
			$queryemp = "SELECT count(*) as ttlemp FROM `tbempinfa`  ".$where2;		
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$queryemp=convert_query($query, 1);
			}else{
				$queryemp=$queryemp;
			}						
			$execute=sql_query($queryemp);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttlemp=$row['ttlemp'];//jumlah employee				
			//end total employee-------------------------------------

			$query.=" order by deptname";
			
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}		
			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$det=$r['deptid'].",".$r['deptname'];
				$adadata=0;
				
				
				
				for ($jj=0;$jj<=count($det_x);$jj++){
					if ($det_x[$jj]==$r['deptid']){						
						$adadata=1;
						break;
					}
				}				

				if ($det_x[0]=="*"){
					$adadata=1;
				}

				if ($adadata==0){						
					goto lanjutkan;
				}
				
				$n++;
				$kode[$n]=$r['deptid'];
				$dept[$n]=$r['deptname'];

				for ($i=1; $i <= count($arrcat); $i++){		
					$query = "SELECT count(deptid) as total FROM `tbempinfa` ";
					$query .= "where `deptid`='".$r['deptid'].",".$r['deptname']."' and `empcatid`='".$arrcat[$i]."'";	
					//echo $query."<br>";
					$execute=sql_query($query);
					$row=sql_fetch_array($execute,MYSQLI_ASSOC);
					$ttl=$row['total'];
					$ttl=$ttl;
					$totalC[$n][$i]=$ttl;

					if ($ttlemp==0 || intval($ttl)==0){
						$value[$n][$i]=0;
					}else{
						$value[$n][$i]=(intval($ttl) * 100) / $ttlemp;
						//echo "cek ".$value[$n][$i]."=(intval(".$ttl.") * 100) / ".$ttlemp."<br>";
					}	
				}	
				lanjutkan:			
			}
			
			
			break;
		case "title":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`division`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`branchfrid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			$deptid2=Cek_Access_ListDept("`deptid`",$keico_username);
			if(!empty($deptid2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$deptid2.") ";
			}
			
			
			$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where2;					
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}		
			$execute=sql_query($query);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttlemp=$row['ttlemp'];//jumlah employee		


			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbttitlea` ".$where;
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}
			//echo $query;
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$kode[$n]=$r['titleid'];
				$dept[$n]=$r['titlename'];
				$query = "SELECT count(titleid) as total FROM `tbempinfa` ".$where2;
				$query .= " AND (`titleid`='".$r['titleid'].",".$r['titlename']."')";	

				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}				
			
				$execute=sql_query($query);
				$row=sql_fetch_array($execute,MYSQLI_ASSOC);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
							
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}						
			}	
			
			break;
		case "education":
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			
			$query="select * from `tbteducationa` order by grade asc";
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}
			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				$n++;
				$kode[$n]=$r['eduid'];
				$dept[$n]=$r['eduid'];
				$query = "SELECT count(eduid) as total FROM `tbempeducationa` inner join `tbempinfa` on `tbempeducationa`.`empid`=`tbempinfa`.`empid` ".$where
				;
				$query .= " AND  `eduid`='".$r['eduid'].",".$r['descr']."'  ";	
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
	
				//convert_query($query);
				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute,MYSQLI_ASSOC);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where;				
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
				$execute=sql_query($query);
				$row=sql_fetch_array($execute,MYSQLI_ASSOC);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}
			}	
			break;
		case "gender": 	
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
				
			$query = "SELECT count(*) as ttlemp FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}			
			//echo $query;
			$execute=sql_query($query);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttlemp=$row['ttlemp'];//jumlah employee					
			
			
			$kode[1]="M";
			$dept[1]="Male";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='1,Male'";	

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}				
			//echo "</br>".$query;
			$execute=sql_query($query);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[1]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[1]=0;
			}else{
				$value[1]=(intval($ttl) * 100) / $ttlemp;
			}		

			$kode[2]="F";
			$dept[2]="Female";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='2,Female'";	

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute,MYSQLI_ASSOC);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[2]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[2]=0;
			}else{
				$value[2]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$kode[3]="Other";
			$dept[3]="Other";			
			$totalC[3]=intval($ttlemp)-($totalC[1]+$totalC[2]);
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[3]=0;
			}else{
				$value[3]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$n=3;								
			break;
	}
	
	$cek=1;
	/*for ($i=1;$i<=$n;$i++){
		if ($value[$i][1]+0>0)$cek=1;
		
	}*/

	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Man Power</title>
<?php echo $grabber;?>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Man Power</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for $criteria.</b></p>";
	}else{
?>
<center>
	
    <?php
		echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))."&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
	?>

	
	
	<script type="text/javascript">
		window.onload = function () {

		var chart = new CanvasJS.Chart("chartContainer", {
			animationEnabled: true,
			title:{
				text: "Percentage By <?php echo $criteria;?>"
			},
			axisY: {
				title: "Total",
				includeZero: true
			},
			legend: {
				cursor:"pointer",
				itemclick : toggleDataSeries
			},
			toolTip: {
				shared: true,
				content: toolTipFormatter
			},
			data: [
			{
				type: "bar",
				showInLegend: true,
				name: "<?php 
					$dataemp=explode(",",$arrcat[1]);
					echo $dataemp[1];?>",
				color: "Gold",
				dataPoints: [	
					<?php
					for ($i=1;$i<=$n;$i++){
						if ($i<$n){ ?>
							{ y: <?php echo $totalC[$i][1];?>, label: "<?php echo $dept[$i];?>" },
				 <?php }else{ ?>												
						{ y: <?php echo $totalC[$i][1];?>, label: "<?php echo $dept[$i];?>" }
				<?php } 
					} ?>
				
				]
			},

			{
				type: "bar",
				showInLegend: true,
				name: "<?php 
					$dataemp=explode(",",$arrcat[2]);
					echo $dataemp[1];?>",
				color: "Silver",
				dataPoints: [	
					<?php
					for ($i=1;$i<=$n;$i++){
						if ($i<$n){ ?>
							{ y: <?php echo $totalC[$i][2];?>, label: "<?php echo $dept[$i];?>" },
				 <?php }else{ ?>												
						{ y: <?php echo $totalC[$i][2];?>, label: "<?php echo $dept[$i];?>" }
				<?php } 
					} ?>
				
				]
			},
			{
				type: "bar",
				showInLegend: true,
				name: "<?php 
					$dataemp=explode(",",$arrcat[3]);
					echo $dataemp[1];?>",
				color: "#A57164",
				dataPoints: [	
					<?php
					for ($i=1;$i<=$n;$i++){
						if ($i<$n){ ?>
							{ y: <?php echo $totalC[$i][3];?>, label: "<?php echo $dept[$i];?>" },
				 <?php }else{ ?>												
						{ y: <?php echo $totalC[$i][3];?>, label: "<?php echo $dept[$i];?>" }
				<?php } 
					} ?>
				
				]
			}
			
			]
		});
		chart.render();

		function toolTipFormatter(e) {
			var str = "";
			var total = 0 ;
			var str3;
			var str2 ;
			for (var i = 0; i < e.entries.length; i++){
				var str1 = "<span style= \"color:"+e.entries[i].dataSeries.color + "\">" + e.entries[i].dataSeries.name + "</span>: <strong>"+  e.entries[i].dataPoint.y + "</strong> <br/>" ;
				total = e.entries[i].dataPoint.y + total;
				str = str.concat(str1);
			}
			str2 = "<strong>" + e.entries[0].dataPoint.label + "</strong> <br/>";
			str3 = "<span style = \"color:Tomato\">Total: </span><strong>" + total + "</strong><br/>";
			return (str2.concat(str)).concat(str3);
		}

		function toggleDataSeries(e) {
			if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
				e.dataSeries.visible = false;
			}
			else {
				e.dataSeries.visible = true;
			}
			chart.render();
		}

		}
	</script>

	
	
    <!--<span id="myChart1Container">Loading FusionCharts!</span>-->
    <table width="500" height="100" border="1">
    	<tr bgcolor="#F3F3F3">
        	<td style="color:#000; font-weight:bold; width:20px">No</td>
            <td style="color:#000; font-weight:bold ">Code</td>
			<td style="color:#000;font-weight:bold"><?php echo $criteria;?></td>
			<?php
				for ($j=1;$j<=count($arrcat);$j++){ 
					$dataemp=explode(",",$arrcat[$j])	?>
					<td style="color:#000;font-weight:bold"><?php echo $dataemp[1];?></td>
		  <?php }
			?>   
			<td style="color:#000;font-weight:bold">Total</td>         
        </tr>
		<?php		
			$totalbye=0;
			for ($i=1;$i<=$n;$i++){		
				//$totaldiv=0;	
				$totalbyc=0;
				if ($dept[$i]<>"NULL"){	
					if (($i==$n) && ($dept[$i]=="NULL")){
						for ($j=1;$j<=count($arrcat);$j++){							
							$total+=intval($totalC[$i][$j]);
							echo "";
							echo "<tr bgcolor=\"#FFF9FA\">
									<td height=\"25\">$i</td>
									<td>$kode[$i]</td>
									<td>$dept[$i]</td>";
									for ($j=1;$j<=count($arrcat);$j++){	
										$totaldeptx=$totalC[$i][$j];							
										echo "<td><a class=\"iframe\" href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]&cat=$arrcat[$j]')\">$totaldeptx</a></td>";							
									}		
									echo "</tr>";
						}
					}else{	
						echo "<tr>
							<td height=\"25\">$i</td>
							<td>$kode[$i]</td>
							<td>$dept[$i]</td>";
						for ($j=1;$j<=count($arrcat);$j++){	
							$totaldeptx=$totalC[$i][$j];
							$totaldiv[$j]+=$totaldeptx;		
							$totalbyc+=$totaldeptx;	
							$totalbye+=	$totaldeptx;		
							echo "<td><a class=\"iframe\" href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]&cat=$arrcat[$j]')\">$totaldeptx</a></td>";							
						}		
						echo "
							<td><a class=\"iframe\" href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]&cat=')\">$totalbyc</a></td>							
						</tr>";
					}
				}
					
				if ($i==$n){
				echo "<tr bgcolor=\"#F3F3F3\">
					<td colspan=3 height=\"25\">Total $criteria</td>";
					for ($j=1;$j<=count($arrcat);$j++){	
						echo "<td >".$totaldiv[$j]."</td>";	
					}
				echo "
					<td>$totalbye</td>
				</tr>";	

				echo "<tr bgcolor=\"#F3F3F3\">
					<td colspan=3 height=\"25\">Total Employee</td>
					<td>$ttlemp</td>	
				</tr>";	
				}
			}
		?>
    </table>
    </center>
<?php
	}
?>

<div id="chartContainer" style="height: 300px; width: 100%;"></div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>

<script type="text/javascript">
 <!--
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
 //-->
</script>
</body>
<?php
//Batas file sampe sini
/*$html = ob_get_contents(); //Proses untuk mengambil hasil dari OB..
ob_end_clean();
//$stylesheet = file_get_contents('css/zebra.css');
//Here convert the encode for UTF-8, if you prefer the ISO-8859-1 just change for $mpdf->WriteHTML($html);
$mpdf->WriteHTML($stylesheet,1);
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen.".pdf" ,'I');*/
exit;
?>
</html>
