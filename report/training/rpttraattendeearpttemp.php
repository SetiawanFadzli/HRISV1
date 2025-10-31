<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	
	$WHERE='';
	$norequest=$_POST["norequest"];
	$deptid=$_POST['deptid'];
	$from_month= sprintf("%02d", $_POST['from_month']);
	$from_years=$_POST['from_years'];
	
	$WHERE.=" substring(`datefr`,1,7)='".$from_years."-".$from_month."'";	
	
	if ($norequest!='*' and $norequest!=''){
		if ($WHERE!=''){
			$WHERE.=' and ';
		}
		$WHERE.="`norequest`='$norequest'";	
	}
	
	
	if ($norequest!='*' and $norequest!=''){
		if ($WHERE!=''){
			$WHERE.=' and ';
		}
		$WHERE.="`norequest`='$norequest'";	
	}
	
	if ($deptid!='*' and $deptid!=''){
		if ($WHERE!=''){
			$WHERE.=' and ';
		}
		$WHERE.="`dept`='$deptid'";	
	}
	
	$query="select * from `tbtrarequesta` where ".$WHERE;
	// echo $query;exit;
	$sql=sql_query($query);
	$ttl=sql_num_rows($sql);
	
	if($ttl<0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		
		
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
		//echo $query;exit;
		$exe=sql_query($query);
		$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$compn[1]."' ORDER BY `branchfr`";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe,MYSQLI_ASSOC);
		}
		
		$companyid=$row['companyid'];
		$company=$row['companyname'];
		$temp="";
		if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
		
		$query2="select * from `tbtrarequesta` where ".$WHERE;
		$sql2=sql_query($query2);		
		while($r=sql_fetch_array($sql2,MYSQLI_ASSOC)){
			$y=substr($r['datefr'], 0, 4);
			$m=substr($r['datefr'], 5, 2);
			$d=substr($r['datefr'], 8, 2);
			$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
			
									   
			$location1=trim(substr($r['location'], 0, 100));
			$location2=trim(substr($r['location'], 101, 75));
			
			
			
			$empid=@explode(",", $r['attendee']);
			$names=@explode(",", $r['names']);
			
			if(count($empid)>18){
				$numrecords=count($empid);
			}else{
				$numrecords=18;
			}
			$page=intval(count($empid) / $numrecords) + 1;
		
			$w=190;
			
				
			// for($j=1;$j<=$page;$j++){	
				?>
				<div style="margin-left:250px;"><h2 style="page-break-before:always"><?php echo $company;?></h2></div>
				<div style="margin-left:300px;"><h4>Attendance Training</h4></div>
				<div style="border:solid 1px #000">
					<table>
						<tr>
							<td>No. Request</td>
							<Td>:</td>
							<td width="400"><?php echo $r['norequest'];?></td>
							<Td>Date</td>
							<td>:</td>
							<td><?php echo $date;?></td>
						</tr>
						<tr>
							<td>Topic</td>
							<Td>:</td>
							<td><?php echo substr($r['topic'],0,50);?></td>
						</tr>
						<tr>
							<td>Mentor</td>
							<td>:</td>
							<td><?php echo $r['mentorid'];?></td>
							<Td>Type</td>
							<Td>:</td>
							<Td>
								<?php 
								$sqlc="select * from `tbtratypea` where `idx_data`='".$r['typetra']."'";
								$sqlqc=sql_query($sqlc);		
								$rc=sql_fetch_array($sqlqc,MYSQLI_ASSOC);
								
								
								if(strlen($rc['typetraining'])>26){
									echo substr($rc['typetraining'],0,26)."<br/>";
									echo substr($rc['typetraining'],26.100);
								}else{
									echo $rc['typetraining'];
								}
								// echo $rc['typetraining'];
								?>
							</td>
						</tr>
						<tr>
							<td>Location</td>
							<td>:</td>
							<td><?php echo $location1;?></td>
							<td>No. Pages</td>
							<td>:</td>
							<td><?php echo "Page ".$j." of ".$page;?></td>
						</tr>
					</table>
				</div>
				<!--<br/>-->
				<!--<div style="border:solid 1px #000; width:450px">-->
				<div style="background-color:#999; color:#fff">
					<table>
						<tr>
							<td align="center" width="80">Attendees</td>
							<td align="center" width="230">Full Name</td>
							<td align="center" width="130">Division</td>
							<td align="center" width="100">Department</td>
							<td align="center" width="180">Position</td>
						</tr>
					</table>
				</div>
				
				<table cellpadding="0" cellspacing="0">
					<?php
					$names=explode(",",$r['names']);
					// echo $empid;
					
					for($i=1;$i<=$numrecords;$i++){
						$empid_emp=$empid[$i - 1];
						$names_emp=$names[$i - 1];
						$chkarr_emp=$chkarr[$i - 1];
						
						$s="select `positionid`,`divisionid`,`deptid` from `tbempinfa` where `empid`='$empid_emp'";
						// echo $s;exit;
						$q=sql_query($s);
						$d=sql_fetch_array($q,MYSQLI_ASSOC);
						
						list($posid,$posname)=explode(",",$d['positionid']);
						list($deptids,$deptname)=explode(",",$d['deptid']);
						list($divs,$divsname)=explode(",",$d['divisionid']);
						
					?>
						<tr>
							<Td border="1px" align="center" width="80" height="40"><?php echo $i;?></td>
							<Td border="1px" align="left" width="230"><?php echo $names_emp;?></td>
							<td border="1px" align="center" width="130"><?php echo $divsname;?></td>
							<td border="1px" align="center" width="100"><?php echo $deptname;?></td>
							<td border="1px" align="center" width="170"><?php echo $posname;?></td>
						</tr>
				<?php
					}
				?>
				</table>
				
				
				
					<!--<p></p>
					<p></p>
					<p></p>
					<p></p>
					<p></p>
					<p></p>
					<p></p>
					<p></p>
					<p></p>-->
				<!--</div>-->
				<!--<div style="width:1px; height:5px"></div>
				<p></p>
				<p></p>
				<p></p>
				<p></p>
				<p></p>
				<p></p>
				<p></p>
				<p></p>
				<p></p>-->
				
				<!--<div style="border:solid 1px #000; height:200px">
					Attachments
				</div>-->
				<?php
			// }
		}
	}	
?>
