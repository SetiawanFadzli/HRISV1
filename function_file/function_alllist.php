
<?php	
	require "function_file/function_CekAccess.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	function printListEmp($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		
		
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	
	
	
	function printListEmp_new($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="700" border="0" cellpadding="0" cellspacing="0" id="srcEMP">
		<tr>
			<td height="30" colspan="3">
				<table width="700" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='employee.php?menu=tbempawarda.php&action=selected&empid=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php 
										list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;
										?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php
										list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($positionid,$positionname)=explode(",",$D['positionid']);
										echo $positionname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
										list($empcatid,$empcatname)=explode(",",$D['empcatid']);
										echo $empcatname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($empstsid,$empsname)=explode(",",$D['empstsid']);
										echo $empsname;
										?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	function printListEmp_transfer($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="1000" border="0" cellpadding="0" cellspacing="0" id="srcEMP">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='employee.php?menu=tbemptransfera.php&action=selected&empid=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="250" align="Left" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php
										list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
										list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php
										list($posid,$posname)=explode(",",$D['positionid']);
										
										echo $posname;
										
										?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
										list($catid,$catname)=explode(",",$D['empcatid']);
										echo $catname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
										list($stsid,$stsname)=explode(",",$D['empstsid']);
										echo $stsname;
										?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	
	
	
	
	function printListEmp_memorandum($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="700" border="0" cellpadding="0" cellspacing="0" id="srcEMP">
		<tr>
			<td height="30" colspan="3">
				<table width="700" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='employee.php?menu=tbempmemoranduma.php&action=selected&empid=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php 
										list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;
										?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php
										list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($positionid,$positionname)=explode(",",$D['positionid']);
										echo $positionname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
										list($empcatid,$empcatname)=explode(",",$D['empcatid']);
										echo $empcatname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($empstsid,$empsname)=explode(",",$D['empstsid']);
										echo $empsname;
										?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	
	
	
	function printListEmp_appraisal($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="700" border="0" cellpadding="0" cellspacing="0" id="srcEMP">
		<tr>
			<td height="30" colspan="3">
				<table width="700" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='appraisal.php?menu=tbapr_compa.php&action=selected&empid=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php 
										list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;
										?>
									</td>
									<td width="50" align="left" style="<?php echo $border4;?>">
										<?php
										list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($positionid,$positionname)=explode(",",$D['positionid']);
										echo $positionname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
										list($empcatid,$empcatname)=explode(",",$D['empcatid']);
										echo $empcatname;
										?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
										list($empstsid,$empsname)=explode(",",$D['empstsid']);
										echo $empsname;
										?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	
	function printListEmp_new2($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="700" border="0" cellpadding="0" cellspacing="0" id="srcEMP2">
		<tr>
			<td height="30" colspan="3">
				<table width="700" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='employee.php?menu=tbempawarda.php&action=selected2&empid2=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
											list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
											list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
											list($posid,$posname)=explode(",",$D['positionid']);
										echo $posname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php 
											list($empcatid,$empcatname)=explode(",",$D['empcatid']);
										echo $empcatname;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php
											list($empstsid,$empstsname)=explode(",",$D['empstsid']);
										echo $empstsname;?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	function printListEmp_transfer2($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		//echo $query;
		?>
		<table width="1000" border="0" cellpadding="0" cellspacing="0" id="srcEMP2">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>User ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Fullname</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
						</tr>
					</thead>
					<tbody>
		<?php
				$Q=sql_query($query);
				$i=0;
				while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
					$i++;
					?>
					<tr id="tr_<?php echo $i;?>" onClick="window.location='employee.php?menu=tbemptransfera.php&action=selected2&empid2=<?php echo $D['empid'];?>'" style="cursor: -webkit-grab; cursor: grab;">
									
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="250" align="Left" style="<?php echo $border4;?>">
										<?php echo $D['fullname'];?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
											list($divid,$divname)=explode(",",$D['divisionid']);
										echo $divname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
											list($deptid,$deptname)=explode(",",$D['deptid']);
										echo $deptname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
											list($posid,$posname)=explode(",",$D['positionid']);
										echo $posname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php 
											list($empcatid,$empcatname)=explode(",",$D['empcatid']);
										echo $empcatname;?>
									</td>
									<td width="150" align="center" style="<?php echo $border4;?>">
										<?php
											list($empstsid,$empstsname)=explode(",",$D['empstsid']);
										echo $empstsname;?>
									</td>
								</tr>
							<?php
				}?>
				
				<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</tbody>
				</table>
			</td>
		</tr>
	</table>
				<?php
		/*$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");*/
		// echo "Idlist =>".$idList."<br/>";
		/*echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";*/
	}
	
	
	
	
	
	
	
	function printListVehicle($form, $a=""){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		global $empid;
		global $hour_ina;
		global $hour_outa;
		
		
		$hour_ina=getMyCookies("date_vehicle_".$keico_username)." ".getMyCookies("hour_ina_vehicle_".$keico_username);
		$hour_outa=getMyCookies("date_vehicle2_".$keico_username)." ".getMyCookies("hour_outa_vehicle_".$keico_username);

		// echo "139 =>".$empid;
		
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcVehicle";
			$setaction="findVehicle";
			$secondaction=1;		
		}else{
			$idList="srcVehicle";
			$setaction="findVehicle";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		// echo "160 =>".$findid."<br/>";
		// echo "161 =>".$_POST["tfindVehicle"]."<br/>";
		if($_POST["tfindVehicle"]){
			$findid = $_POST["tfindVehicle"];
			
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		
		$WHERE="(`tbequipment`.`toolname` LIKE '%$findid%')";
		
		$WHERE.=" AND (`category`='vehicle' and `ownership`='operational' and (`toolid` NOT IN (SELECT `toolid` FROM `tbtvehiclerequesta` WHERE ('$hour_ina' BETWEEN `starthour` AND `endhour`) or ('$hour_outa' BETWEEN `starthour` AND `endhour`))))";
	
		
		
		if(empty($order)):
			$order="`toolname`";
			$sort="ASC";
		endif;

		$query="select `toolid`,`toolname`  from `tbequipment` where ".$WHERE;
		
		getMyCookies("tfindcookies","aa");
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("toolid" => "toolid","empid"=>$empid));
		$listview->modelist(1,"tfindVehicle"); // 0 show button action, 1 show view only
		// $listview->line(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("ID, Vehicle Name");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault_Vehicle();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListDriver($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		global $empid;
		global $hour_ina;
		global $hour_outa;

		$hour_ina=getMyCookies("date_vehicle_".$keico_username)." ".getMyCookies("hour_ina_vehicle_".$keico_username);
		$hour_outa=getMyCookies("date_vehicle2_".$keico_username)." ".getMyCookies("hour_outa_vehicle_".$keico_username);
		// echo "139 =>".$empid;
		
		// echo "269 =>".$findid."<br/>";
		
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcDriver";
			$setaction="findempDriver";
			$secondaction=1;		
		}else{
			$idList="srcDriver";
			$setaction="findempDriver";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		
		if($_POST["tfindDriver"]){
			$findid = $_POST["tfindDriver"];
			$hour_ina=getMyCookies("hour_ina_vehicle_".$keico_username);
			$hour_outa=getMyCookies("hour_outa_vehicle_".$keico_username);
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		
		$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
		$WHERE.=" AND (`tbempinfa`.`deptid` = 'SPR,SUPIR') ";
		
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='') and (`empid` NOT IN (SELECT `driverid` FROM `tbtvehiclerequesta` WHERE ('$hour_ina' BETWEEN `starthour` AND `endhour`) or ('$hour_outa' BETWEEN `starthour` AND `endhour`)))";
		
		if(empty($order)):
			$order="`empid`";
			$sort="ASC";
		endif;

		//$query="select (`tbempinfa`.`empid`) AS `driverid`, `tbempinfa`.`firstname`  from `tbempinfa`";
		$query="select (`tbempinfa`.`empid`) AS `driverid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		
		
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("driverid" => "driverid"));
		$listview->modelist(1,"tfindDriver"); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Empid, NIK, Fullame, Division, Department, Position,  Category, Status");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault_Driver();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	
	function printListEmpHL($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		// ECHO "MASUK";
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
					
		$WHERE="((".$division.") AND (".$dept.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') or (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}//else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '3,Harian Lepas'))";
		// }
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid`  from ".$FROM." where ".$WHERE;
		
		// echo $query;
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	
	function printListEmp2($form, $a=""){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `NIK`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListEmp3($form, $a=""){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR  `tbempinfa`.`NIK` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";

		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
	
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, `nik`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, 
		`positionid`,`empcatid`, `empstsid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid2"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("userid, nik, fullname, division, department, postition, category,status");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
		
	function printListTra($form, $a=""){
		global $findid;
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$FROM="`tbtrarequesta`";
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		$compn = explode(',',$companyids);
		$WHERE.="`tbtrarequesta`.`companyid` ='$compn[1]'";
		$WHERE.=" AND (`tbtrarequesta`.`approved`<>'0' and `tbtrarequesta`.`approved`<>'') AND (`tbtrarequesta`.`approved2`<>'0' and `tbtrarequesta`.`approved2`<>'' and `tbtrarequesta`.`approved2` IS NOT NULL)";
		$WHERE.=" AND (`tbtrarequesta`.`norequest` LIKE '%$findid%' OR `tbtrarequesta`.`topic` LIKE '%$findid%' OR `tbtratypea`.`typetraining` LIKE '%$findid%' OR `tbtrarequesta`.`location` LIKE '%$findid%')";
		
		if(strtolower($keico_username)=="everyone"){
			$id=getMyCookies("keico_empid");
			$WHERE.=" AND (`empid` LIKE '%$id%')";
		}
		
		$query="select `tbtrarequesta`.`norequest`, `tbtratypea`.`typetraining`,`tbtrarequesta`.`topic`, `tbtrarequesta`.`datefr`, `tbtrarequesta`.`location` from ".$FROM." inner join `tbtratypea` ON  `tbtratypea`.`idx_data` =  `tbtrarequesta`.`typetra`  where ".$WHERE;
		// echo $query;
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("norequest" => "norequest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("No Request,Type, Topic/Module,Date,Location");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListTra2($form, $a=""){
		global $findid;
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$FROM="`tbtrarequesta`";
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		$compn = explode(',',$companyids);
		$WHERE.="`companyid` ='$compn[1]'";
		$WHERE.=" AND (`approved`<>'0' and `approved`<>'') AND (`approved2`<>'0' and `approved2`<>'')";
		$WHERE.=" AND (`norequest` LIKE '%$findid%' OR `topic` LIKE '%$findid%' OR `typetra` LIKE '%$findid%' OR `location` LIKE '%$findid%')";
		
		if(strtolower($keico_username)=="everyone"){
			$id=getMyCookies("keico_empid");
			$WHERE.=" AND (`attendee` LIKE '%$id%')";
		}
		
		$query="select `norequest`, `topic`, `typetra`, `location` from ".$FROM." where ".$WHERE;

		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();		
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("norequest" => "norequest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("No Request,Type, Topic/Module,Date,Location");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListMent($form, $a=""){
		global $findid;
		global $tr;
		
		$FROM="`tbtramentora`";
		$query="select `mentorid`, `status`, `empid`, `name` from ".$FROM." WHERE `name` like '%$findid%'";
		
		if($tr<>""){
			
			$ex_ment=explode(",",$tr);
			$j=0;
			$query.=" and ";
			for($r=0;$r<count($ex_ment);$r++){
				
				if($ex_ment[$r]<>""){
					$j++;
					$ex_type_ment = explode("[",$ex_ment[$r]);
					if($j>1){
						$query.=" or ";
					}
					$query.=" (`name` like '%".$ex_type_ment[0]."%')";
				}
			}
		}
		 
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		// echo $query."<br/>";
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("mentorid" => "mentorid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Mentor ID, Status, Emp ID, Name");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
		
	}
	
	function printListReqPlan($form,$a="",$b=""){
		$query="SELECT `tbrctrequesta`.`requestid`,`tbrctrequesta`.`company`,`tbrctrequesta`.`division`,`tbrctrequesta`.`title_rq` 
				FROM `tbrctrequesta` WHERE (`tbrctrequesta`.`requestid` like '%$findid%' or `tbrctrequesta`.`empid` like '%$findid%' 
				or `tbrctrequesta`.`title_rq` like '%$findid%' or `tbrctrequesta`.`division` like '%$findid%' or `tbrctrequesta`.`company` 
				like '%$findid%') and `tbrctrequesta`.`requestid` NOT IN (select `tbrctrequesta`.`requestid` from `tbrctplana`) ORDER 
				BY `tbrctrequesta`.`requestid` desc";
		if($b <> ""){
			$WHERE="where `empid`='$b'";
		}else{
			$WHERE="";
		}
		
		$query="select `tbrctrequesta`.`requestid`,`tbrctrequesta`.`request_name`,`tbrctrequesta`.`company` from `tbrctrequesta` ".$WHERE;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("requestid" => "requestid","empid"=>"empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->hiddenlist("0, 0, 0, 0,1");
		$listview->captionlist("Request ID, Vacancy Name, Company");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListPlanRCT($form){
		global $findid;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];	
	
		$query="SELECT `requestid`, `companyid`, `divisionid`, `title_req` FROM `tbrctplana` where `requestid` like '%$findid%' or 
				`empid` like '%$findid%' or `title_req` like '%$findid%' or `divisionid` like '%$findid%' or `companyid` like 
				'%$findid%' ORDER BY `requestid` desc";
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions("findemp");
		$listview->keylist(array("requestid" => "requestid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Request ID, Company, Division, Title");
		
  		echo"<div id=\"srcREQ\" style=\"display: none; top:58px; position:absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		echo $listview->print_list();
		echo"</div>";
	}
	
	function printList($form, $defintion = "employee"){
		global $findid1; 
		global $findid2; 
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];			
		
echo "
	<div id=\"srcREQ\" style=\"display: none; top: 50px; position:absolute;\">
		<table width=\"800\" border=\"0\">
			<tr>
				<td width=\"85\" height=\"27\"><strong>Find</strong></td>
				<td width=\"705\" style=\"padding:0\">
					<div style=\"float:left; line-height:27px; padding-top:5px; width:18%;\">
						<input name=\"findid1\" type=\"text\" value=\"$findid1\" />
					</div>
					<div style=\"float:left; padding-top:4px; width:22%;\">
						<input type=\"button\" name=\"search\" id=\"search\" value=\"  search  \" onClick=\"".$form.".action='".$uri."?action=findreq'; ".$form.".submit();\">
					</div>
					<div style=\"float:left; width:60%; text-align:right; padding-top:4px;\">
						<input name=\"cancel\" type=\"button\" value=\"  cancel \" onClick=\"showDefault();\">
					</div>
				</td>
			</tr>
		</table>
		<br />
		<table border=\"1\" cellpadding=\"2\" cellspacing=\"2\" width=\"800\">
			<tr>
				<td bgcolor=\"#F9F9F9\" colspan=\"5\" height=\"25\"><b>Request Accept List</b></td>
			</tr>
			<tr bgcolor=\"#F9F9F9\">
				<td height=\"25\" width=\"107\"><b>Request ID</b></td>
				<td width=\"210\"><b>Company</b></td>
				<td align=\"center\" width=\"229\"><b>Division</b></td>
				<td align=\"center\" width=\"246\"><b>Title</b></td>
			</tr>";
	
			$Rlimit=$_REQUEST["limits"];
			if(empty($Rlimit)) $Rlimit=15;
			$page=@$_GET['page'];
			 
			$company=Cek_Access_ListComp("`tbrctjobsvacancya`.`company_rq`",$keico_username);
			$division=Cek_Access_ListDiv("`tbrctjobsvacancya`.`division_rq`",$keico_username);
			$dept=Cek_Access_ListDept("`tbrctjobsvacancya`.`dept_rq`",$keico_username);
			$title=Cek_Access_ListTitle("`tbrctjobsvacancya`.`title_rq`",$keico_username);
			$pos=Cek_Access_ListPos("`tbrctjobsvacancya`.`position_rq`",$keico_username);

			if (empty($page)){
				$position=1;
				$page=1;
			}else{
				$position=($page * $Rlimit)-$Rlimit+1;
			}
			
			if($position > $page) $position=$page;

		
			$query="SELECT * FROM `tbrctjobsvacancya` where (".$company.") and (". $division.") and (". $dept.")  and 
					(". $title.") and (".$pos.") ORDER BY `requestid` desc";
			$mysql=sql_query($query);
			while($data=sql_fetch_array($mysql, MYSQLI_ASSOC)){
				$inccolor+=1; $modcolor=$inccolor%2;
			
				if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
				{	
					$n++;
					
					$companys=@explode(",", $data["company_rq"]);
					$divisions=@explode(",", $data["division_rq"]);
					$titlelist=str_replace("^", "<br />", $data["title_rq"]);
					if(empty($titlelist)) $titlelist="&nbsp;";
echo "
			<tr id=\"list".$n."\" onClick=\"showDefault(); ".$form.".action='".$uri."?action=selected&reqid=".$data["requestid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer'\" bgcolor=\"#FFFFFF\">
				<td height=\"25\" style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$data["requestid"]."<br /></td>
				<td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$companys[1]."<br /></td>
				<td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$divisions[1]."<br /></td>
				<td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$titlelist."<br /></td>
			</tr>";
				}
			}
echo "
		</table>
	";
  
		$Rcount=sql_num_rows($mysql);
		$Rpages=ceil($Rcount/$Rlimit);	
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->setLink("findreq");
		$PagingPage->PrintLinkPage();	
	
echo "
	</div>
	
	<div id=\"srcEMP\" style=\"display: none; top: 50px; position:absolute;\">
		<table width=\"800\" border=\"0\">
			<tr>
				<td width=\"85\" height=\"27\"><strong>Find</strong></td>
				<td width=\"705\" style=\"padding:0\">
					<div style=\"float:left; line-height:27px; padding-top:5px; width:18%;\">
						<input name=\"findid2\" type=\"text\" value=\"$findid2\" />
					</div>
					<div style=\"float:left; padding-top:4px; width:22%;\">
						<input type=\"button\" name=\"search\" id=\"search\" value=\"  search  \" onClick=\"".$form.".action='".$uri."?action=findEMP'; ".$form.".submit();\">
					</div>
					<div style=\"float:left; width:60%; text-align:right; padding-top:4px;\">
						<input name=\"cancel\" type=\"button\" value=\"  cancel  \" onClick=\"showDefault2();\">
					</div>
				</td>
			</tr>
		</table>
		<br />
		<table border=\"1\" id=\"InputInfA\"> ";
  
			if (strtolower($defintion) == "employee"){  
echo "
			<tr>
				<td height=\"25\" colspan=\"6\" bgcolor=\"#F3F3F3\"><b>Employee List</b></td>
			</tr>
			<tr bgcolor=\"#F3F3F3\">
				<td width=\"86\" height=\"25\"><b>Employee ID</b></td>
				<td width=\"171\"><b>Name</b></td>
				<td width=\"146\"><b>Company</b></td>
				<td width=\"160\"><b>Division</b></td>
				<td width=\"139\"><b>Department</b></td>
				<td width=\"139\"><b>Title</b></td>
			</tr>";
			}else{
echo "
			<tr>
				<td height=\"25\" colspan=\"5\" bgcolor=\"#F3F3F3\"><b>Employee List</b></td>
			</tr>
			<tr bgcolor=\"#F3F3F3\">
				<td width=\"86\" height=\"25\"><b>Request ID</b></td>
				<td width=\"171\"><b>Employee ID</b></td>
				<td width=\"171\"><b>Name</b></td>
				<td width=\"139\"><b>Position</b></td>
				<td width=\"139\"><b>Title</b></td>
			</tr>";
			}
		
			$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
			$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`",$keico_username);
			//echo $division;exit;
			if (empty($page)){
				$position=1;
				$page=1;
			}else{
				$position=($page * $Rlimit)-$Rlimit+1;
			}
		
			if($position > $page) $position=$page;

			$n=0;
			if(strtolower($defintion) == "employee"){
				
				$sqlquery="SELECT * FROM `tbempinfa` WHERE (".$company.") and (". $division.") and (". $dept.")  and (". $title.") and (".$pos.")";		
				$mysql=sql_query($sqlquery);
				while($data=sql_fetch_array($mysql, MYSQLI_ASSOC)){
					$inccolor+=1; $modcolor=$inccolor%2;
				  
					$n++;
				  
					$link="$callphp?action=selectuser&empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
				  
					if (($inccolor>=$position) && ($inccolor<($position+$Rlimit))){	
						$companys=@explode(",", $data['companyid']);
						$companyid=$companys[1];
					
						$positions=@explode(",", $data['positionid']);
						$positionid=strtolower($positions[1]);
					
						if($positionid=="director"){
							$divisionid="===All Branch===";
							$deptid="===All Branch===";
							$titleid="===All Branch===";
		echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#C4FFC4\">";
						}else{
							$divisions=@explode(",", $data['divisionid']);
							$divisionid=$divisions[1];
							$depts=@explode(",", $data['deptid']);
							$deptid=$depts[1];
							$titles=@explode(",", $data['titleid']);
							$titleid=$titles[1];
						
							if($positionid=="head division"){
								$deptid="===All Branch===";
								$titleid="===All Branch===";
	echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFE1\">";
							}else if($positionid=="head department"){
								$titleid="===All Branch===";
echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#F0FBFF\">";
							}else if($positionid=="supervisor" || $positionid=="superintendent"){
echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action=".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#F7F0FF\">";
							}else{
echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFFF\">";
							}
						}
                          
						$name=$data['firstname'];
						$name.=(!empty($data['midname']))?" ".$data['midname']:"";
						$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";       
	echo "
				<td height=\"25\">".$data["empid"]."<br></td>
				<td>".$name."<br /></td>
				<td>".$companyid."<br /></td>
				<td>".$divisionid."<br /></td>
				<td>".$deptid."<br /></td>
				<td>".$titleid."<br /></td>
			</tr>";
					}
				}		
			}else{

				$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				$sqlquery="SELECT * FROM `tbrctpersinfa` WHERE `company_dest` = '$companyids'";

				$mysql=sql_query($sqlquery);
				while($data=sql_fetch_array($mysql, MYSQLI_ASSOC)){
					$inccolor1+=1; $modcolor1=$inccolor1%2;
				
					$n++;

					$link="$callphp?action=selectuser&empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
				
					if (($inccolor1>=$position) && ($inccolor1<($position+$Rlimit))){	
						$companys=@explode(",", $data['companyid']);
						$companyid=$companys[1];
						$positions=@explode(",", $data['positionid']);
						$positionid=$positions[1];
						$titles=@explode(",", $data['titleid']);
						$titleid=$titles[1];
					
echo "
			<tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFFF\">";
						$name=$data['firstname'];
						$name.=(!empty($data['midname']))?" ".$data['midname']:"";
						$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";
    
echo "
				<td height=\"25\">".$data["requestid"]."<br></td>
				<td>".$data["empid"]."<br></td>
				<td>".$name."<br></td>
				<td>".$positionid."<br></td>
				<td>".$titleid."<br></td>
			</tr>";
					}
				}
			}
echo "
		</table>";
			
		$Rcount=sql_num_rows($mysql);
		$Rpages=ceil($Rcount/$Rlimit);
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->setLink("findemp");
		$PagingPage->PrintLinkPage();	
		
echo "
	</div>";
	}
	
	function printListSpv($form){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		$keico_username=getMyCookies("keico_username");
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
		if(!isset($a)){
			$a="";
		}
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";

		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;
		
		$query="select `empid`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, `positionid`
		, `empcatid`, `empstsid` from ".$FROM." where (".$WHERE.")";
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("supervisor" => "empid","notifname" => "empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, division, department, position,category,status");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";

	}
		
	function printListNotif($form,$a){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		$keico_username=getMyCookies("keico_username");
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP3";
			$setaction="findemp3";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
		
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		$now=date("Y-m-d");
		$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";

		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;
		
		$query="select `empid`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, `positionid`, 
		`empcatid`, `empstsid`, `email` from ".$FROM." where (".$WHERE.")";
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("notifname" => "empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, division, department, position, category,status,email");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";

	}	
	function printListApp($form, $a="",$b=""){
		if($b<>"*"){
			$WHERE="where `tbrctpersinfa`.`requestid`='$b'";
		}else{
			$WHERE="";
		}
	
		$FROM="`tbrctpersinfa`";
		$query="select `tbrctpersinfa`.`empid`, CONCAT(`tbrctpersinfa`.`firstname` , ' ' , `tbrctpersinfa`.`midname` , ' ' , `tbrctpersinfa`.`lastname`) as `name`, `tbrctpersinfa`.`requestid`, `tbrctpersinfa`.`company_dest`, `tbrctpersinfa`.`positionid` from ".$FROM.$WHERE."" ;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","name"=>"name","company"=>"company_dest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Empid, Name, Request Id, Company, Position");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
		
	}
	function printListEmpAll($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
				
		$keico_username=getMyCookies("keico_username");
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if(!isset($_POST['tfind'])){
			$_POST['tfind']="";
		}
		
		if(!isset($_POST['tfind2'])){
			$_POST['tfind2']="";
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
		if($r){
			$viewempstf=$r['viewempstf'];
			$viewempopr=$r['viewempopr'];
			$viewemphl=$r['viewemphl'];
		}

		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			
		$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`positionid` LIKE '%$findid%')";
	
		if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '1,Staff') ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '2,Operator') ";
		}else if ($viewempstf <> "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND (`tbempinfa`.`empcatid` = '3,Harian Lepas') ";
		}else if ($viewempstf == "c" && $viewempopr == "c" && $viewemphl <> "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '2,Operator')) ";
		}else if ($viewempstf == "c" && $viewempopr <> "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '1,Staff') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}else if ($viewempstf <> "c" && $viewempopr == "c" && $viewemphl == "c"){
			$WHERE.=" AND ((`tbempinfa`.`empcatid` = '2,Operator') And (`tbempinfa`.`empcatid` = '3,Harian Lepas')) ";
		}
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, ".$SQLNAME." As `fullname`, `divisionid`, `deptid`, `positionid`, `empcatid`  
		, `empstsid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, division, department, position, category, status");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
