<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
mysql_connect("localhost","root","");
mysql_select_db("hr_hrms_bahtera");
set_time_limit(0);

// Action = 1 tidak perlu menghapus data history daily
function ExecuteData($strreport, $action=""){			
		global $empid;	global $firstname; global $companyid; global $divisionid; global $deptid; global $p;
		global $shiftid; global $groupid; global $chkpresent; global $chkabsent; global $chknotworking; 
		global $chkleave; global $keico_username; global $arrholiday; global $arrleave; global $intholiday;
		global $intleave; global $intshiftchange; global $arrshiftchange; global $intshift; global $arrshift;
		global $intrawdata;	global $arrrawdata;	global $intovertime; global $intschedule;
		global $arrschedule; global $shiftgroup;	global $intmonthlysheet; global $arrmonthlysheet; 
		global $datepicker; global $datepicker2; global $from_years; global $from_month;global $datenow; 
		global $from_date; global $to_years; global $to_month; global $to_date; global $otid; global $arrot;
		global $arrotr;global $strreport_param;global $datatitle; global $titleid; global $leaveemp; 
		global $dataempstsid;global $overtimeemp;global $rawdataemp; global $arrrawdataemp; global $titleid; 
		global $arrrawdataemptgl; global $tblhist; global $fieldhist; global $dataempresign; global $emp_resign; 
		global $scheduleemp;  global $bolschgroup; global $dataarrshift; global $dataarrshift1; global $dataarrshift2; 
		global $groupid; global $arrschedule1;global $arrlatepermita; global $arremplatepermita; global $arroutpermita; 
		global $arrrepermita; global $arrreempoutpermita; global $datareadot; global $emp_read_ot; global $companyids;
		global $arrrawdata;global $arrrawdataemptgl;global $arrrawdataemp;global $rawdataemp;global $histdaily;
		global $arrgroupsch;global $bolapusreport; global $posting; global $dtLock; global $arrQ; 	 
		global $arrN3; global $QN; global $QN2; global $QN3; global $arrHD; global $arrHM; global $arrN;  
		global $arrempoutpermita; global $countshift; global $shiftarr; global $arrfk; global $empstsid;
		global $data; global $fieldhist; global $titleid; global $arrN2; global $intcnt; global $histmonthly;
		global $ovt; global $reader; global $cut1; global $cut2; global $selEmpid; global $arrgetDataDay;
		
		$keico_username="auto";
		
		// Set penampung query monthly sheet pertama kali 
		$arrN=1; // Variable nilai index sebuah array penampung query
		$arrN2=1; // Variable nilai index sebuah array penampung query history daily
		$arrN3=1; // Variable nilai index sebuah array penampung query history monthly
		$arrQ=array(); // Variable array penampung query
		$arrHD=array(); // Variable array penampung query history daily
		$arrHM=array(); // Variable array penampung query history monthly
		$QN=0; // Variable penjumlah data dalam satuan, Max data 1000
		$QN2=0; // Variable penjumlah data dalam satuan, Max data 1000 (history daily)
		$QN3=0; // Variable penjumlah data dalam satuan, Max data 1000 (history monthly)
		
		$strreport_param= $strreport;//definisi nama eksekusi data
		list($from_years, $from_month, $from_date) =explode("-", $datepicker);
		
		if(empty($from_years)) $from_years=$_POST['from_years'];
		if(empty($from_month)) $from_month=$_POST['from_month'];
		
		list($to_years, $to_month, $to_date) =explode("-", $datepicker2);		
		if(empty($to_years)) $to_years=$_POST['to_years'];
		if(empty($to_month)) $to_month=$_POST['to_month'];
	
		$dataemp= array();
		$datashift= array();
		$datagroup= array();
		$dataot=array();
		$arrot=array();
		$fromdate=$from_date;
		$todate=$to_date;
		$category=$_POST['category'];//baca kategori dari proses payroll

		//definisi report
		// if($strreport == 'weekly'){//weekly
			//hapus dulu di tabel cutoff
			$sqlR="DELETE FROM `cutoff` WHERE `username`='$keico_username'";	
			$hasil=mysql_query($sqlR);	
					
			
			
			$y =substr($datepicker, 0, 4);
			$m =substr($datepicker, 5, 2);
			$d =substr($datepicker, 8, 2);
			
			
			$y2 =substr($datepicker2, 0, 4);
			$m2 =substr($datepicker2, 5, 2);
			$d2=substr($datepicker2, 8, 2);
			$datefrom = mktime(0,0,0,$m,$d,$y); //Gets Unix timestamp START DATE
			$dateend = mktime(0,0,0,$m2,$d2,$y2); //Gets Unix timestamp END DATE		
			$difference = $dateend-$datefrom; //Calcuates Difference			
			$daysago = floor($difference /60/60/24); //Calculates Days Old		
			$datefrom = $datefrom - 86400;
			$datepicker2 = date("Y-m-d", $dateend);
			
			$sql="INSERT INTO `cutoff` (";
			
			for ($p=1;$p <=31;$p++){
				$sql.= "`day_".$p."`, ";
				$sql2.= "[day_".$p."], ";
			}//
			
			$sql.= "`username`) VALUES (";//
			
			for ($p=0;$p <=30;$p++){
				$today = date('d',$datefrom);	
				$arrindex[$p]=$today;//disimpan sebagai index
				if ($p != 0) { $datefrom = $datefrom + 86400; }
				$today = date('d',$datefrom);			
				$sql.= "'$today', ";		
			}//
			
			$sql.= "'$keico_username')";
			$RqueryR=mysql_query($sql);
			
			
			$from_date=$fromdate;
			$fromdate=$from_date;
			$todate=$to_date;				
			
			$to_years=substr($datepicker2, 0, 4);
			$to_month =substr($datepicker2, 5, 2);
			$to_date =substr($datepicker2, 8, 2);
		
			
		// $sqlR="DELETE FROM `tbamonthlytsa_fix` WHERE `username`='$keico_username'";
		// mysql_query($sqlR);
		
		$str="DELETE FROM `rep_sum_daily` WHERE `username`='$keico_username'";
		mysql_query($str);
	
		
		//=========================================================================
		
		//===============================================PROSES PENGOLAHAN DATA=====================================================
		
		$WH="";// Set search filter
		$WH2="";
		if($empid != "")$WH.=" AND b.`empid`='$empid'";
		if($companyid != "")$WH.=" AND b.`companyid`='$companyid'";
		if($divisionid != "")$WH.=" AND b.`divisionid`='$divisionid'";
		if($deptid != "")$WH.=" AND b.`deptid`='$deptid'";
		if($titleid != "")$WH.=" AND b.`titleid`='$titleid'";			
		
		$dtfrom=$from_years."-".$from_month."-".$from_date;
		$dtto=$to_years."-".$to_month."-".$to_date;

		$ovt=array();//load SPL overtime
		$query="SELECT a.`empid`, a.`hour_in`, a.`hour_out`, a.`startdate`, a.`cutbreak`, a.`usethistime` FROM 
				`tbaovertimea` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE a.`approved`='c' 
				AND (a.`startdate` BETWEEN '$datepicker' AND '$datepicker2'){$WH}";
				
				// echo "141 ".$query."<br>";
		$sql=mysql_query($query);		
		
		while($r=mysql_fetch_array($sql,MYSQLI_ASSOC)){
			$ovt[$r["empid"]][$r["startdate"]]=array("hour_in" => $r["hour_in"], "hour_out" => $r["hour_out"],
													 "cutbreak" => $r["cutbreak"], "usethistime" => $r["usethistime"], 
													 "flags" => 1);	
		}
		$intholiday=0;//load holiday berdasarkan tanggal dan simpan di memory
		$arrHol=array();
		$calc=0;
		// $dtfrom=date("Y")."-01-01";
		$dtfrom=$from_years."-01-01";
		$sqlR="SELECT `holidaydate`, `reoccurrence`, `calculation`, `descr` FROM `tbtholidaya` WHERE `holidaydate` 
			  BETWEEN '$dtfrom' AND '$dtto' ORDER BY `holidaydate` ASC";
			  
		$RqueryR=mysql_query($sqlR);
		
		while ($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 			
			if ($r["calculation"] <= 1){
				$intholiday++;	
				$arrholiday[$intholiday]=array("holidaydate" => $r["holidaydate"], "reoccurrence" => $r["reoccurrence"],
											   "calculation" => $r["calculation"], "descr" => $r["descr"],
											   "index" => $intholiday);
				$arrHol[$intholiday]=$r["holidaydate"];
				
			} else {				
				$intd=0;
				
				for ($calc=1; $calc <= $r["calculation"]; $calc++){				
					$intholiday++;			
								
					$tgl = $r["holidaydate"];
					$newdate = strtotime('+' . $intd . ' day', strtotime($tgl));
					$newdate = date('Y-m-d', $newdate);	
					$arrHol[$intholiday]=$newdate;
					$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $r["reoccurrence"], 
												   "calculation" => $r["calculation"], "descr" => $r["descr"], 
												   "index" => $intholiday);		 
					 
					$intd++	;
				}//end for
			}//endif
		}//end while	 
		
		//load late permit		
		$intlate=0;		
		$query="SELECT `during`, `datet`, `empid`, `passaway`, `descr` FROM `tbalatepermita` WHERE 
				(`datet` BETWEEN '{$dtfrom}' AND '{$dtto}') AND `approved`='c'";
		$mys=mysql_query($query);
		
		while($r=mysql_fetch_array($mys,MYSQLI_ASSOC)){
			$intlate++;
			$arrlatepermita[$intlate]=$r['datet'] . "^_^" . $r['empid'];
			$arremplatepermita[$intlate]=$r['during'] . "^_^" . $r['passaway'] . "^_^" . $r['descr'];
		}
		
		
		$intout=0;//load out permit
		
		$query="SELECT a.`datet`, a.`empid`, a.`during`, a.`passaway`, a.`descr` FROM `tbaoutpermita` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dtfrom' AND 
				'$dtto') AND a.`approved`='c'{$WH}";
		
		$mys=mysql_query($query);
		
		while($r=mysql_fetch_array($mys,MYSQLI_ASSOC)){
			$intout++;
			$arroutpermita[$intout]=$r['datet'] . "^_^" . $r['empid'];
			$arrempoutpermita[$intout]=$r['during'] . "^_^" . $r['passaway'] . "^_^" . $r['descr'];
		}			
		
			
		
		//load re permit//
		$inttbareentrypera=0;
		
		$query="SELECT a.`datet`, a.`empid`, a.`during`, a.`approved`, a.`descr` FROM `tbareentrypera` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` between '$dtfrom' AND 
				'$dtto') AND a.`approved`='c'{$WH}";
	
		$mys=mysql_query($query);
		
		while($r=mysql_fetch_array($mys,MYSQLI_ASSOC)){
			$intlate++;
			$arrrepermita[$inttbareentrypera]=$r['datet']."^_^".$r['empid'];
			$arrreempoutpermita[$inttbareentrypera]=$r['during']."^_^".$r['approved']."^_^".$r['descr'];
		}
		
		$intleave=0;//load leave berdasarkan tanggal dan simpan di memory		
	
		// if($strreport == "weekly"){//Perhitungan Cuti untuk Weekly Report
			$sqlRPreleave="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
					INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE a.`approved`='c'{$WH} ORDER BY a.`empid` ASC, a.`datet` DESC";
					
					
					// echo "235 ".$sqlRPreleave."<br>";
			$RqueryRX=mysql_query($sqlRPreleave);//Mencari cuti yang jumlah cuti nya melebihi 1 minggu.
			
			while($d=mysql_fetch_array($RqueryRX,MYSQLI_ASSOC)){
				$int2=0;
				$dtpre=$d['datet'];
				$ex_leave=explode(",",$d['leaveid']);
				$lvid=$ex_leave[0];
				$dm=substr($dtpre, 8, 2);
				$m=substr($dtpre, 5, 2);
				$y=substr($dtpre, 0, 4);
				
				$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
				$Q_LV=mysql_query($S_LV);
				$D_LV=mysql_fetch_array($Q_LV,MYSQLI_ASSOC);
				$LV_HOLIDAY=$D_LV['holiday'];
				
				if ($d['during'] >= 1){
					$j=0;
				
					for($i=1; $i <= $d['during']; $i++){
						$j++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $dm + ($j - 1), $y));		
						$day=strtolower(date("D", strtotime($dt)));
						
						// if(($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0 ) && (strtolower($lvid) <> "spd")){ //For SPD Leave Holiday is counted
						if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){
							$i--;
							$int2++;
						} else {
							$int2++;
						}
					}
				}
			
				list($a,$b,$c)=explode("-",$dtpre);
				
				$tmbhdate=date("Y-m-d", mktime(0, 0, 0, $b, $c + $int2, $a));
				
				if($dtfrom <= $tmbhdate){
					$dtf=$dtpre;
				}else{
					$dtf=$dtfrom;
				}
				
				
				$sqlR="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
						INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dtf' AND '$dtto') 
						AND a.`approved`='c'{$WH} ORDER BY a.`empid` ASC, a.`datet` DESC";
				// echo $sqlR."<br/>";
				$RqueryR=mysql_query($sqlR);	
				// $int=0;
				while ($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){
					// $int=0; 
					$d=substr($r["datet"], 8, 2);
					$m=substr($r["datet"], 5, 2);
					$y=substr($r["datet"], 0, 4);
						
					$value=$r['workday'] . "^_^" . $r['leaveid'] . "^_^" . $r['descr'];
					$ex_leave=explode(",",$r['leaveid']);
					$lvid=$ex_leave[0];
					$lvholiday=$r['holiday'];
					
					$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
					$Q_LV=mysql_query($S_LV);
					$D_LV=mysql_fetch_array($Q_LV,MYSQLI_ASSOC);
					$LV_HOLIDAY=$D_LV['holiday'];
					
					if ($r['during'] >= 1){
						$j=0;
						
						for($i=1; $i <= $r['during']; $i++){
							$j++;
							$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d + ($j - 1), $y));		
							$day=strtolower(date("D", strtotime($dt)));
							
							// if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0) && (strtolower($lvid) <> "spd")) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){ //For SPD Leave Holiday is counted
							if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){ //For SPD Leave Holiday is counted
							// if($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0){	
								$i--; 
							} else {
								$int++;	
								$arrleave[$int]=$r['empid'] . "^_^" . $dt;
								$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
							}
						}
					}else{
						$int++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));		
						$arrleave[$int]=$r['empid'] . "^_^" . $dt;
						$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
					}
				}//end while'
			}
		// }else{
			$sqlR="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dtfrom' AND '$dtto') 
				AND a.`approved`='c'{$WH}";
			$RqueryR=mysql_query($sqlR);
			// echo $sqlR;exit;
			
			while ($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 
				$d=substr($r["datet"], 8, 2);
				$m=substr($r["datet"], 5, 2);
				$y=substr($r["datet"], 0, 4);
					
				$value=$r['workday'] . "^_^" . $r['leaveid'] . "^_^" . $r['descr'];
				$ex_leave=explode(",",$r['leaveid']);
				$lvid=$ex_leave[0];
				
				$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
				$Q_LV=mysql_query($S_LV);
				$D_LV=mysql_fetch_array($Q_LV,MYSQLI_ASSOC);
				$LV_HOLIDAY=$D_LV['holiday'];
			
				if ($r['during']>=1){
					$j=0;
					
					for($i=1; $i <= $r['during']; $i++){
						$j++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d + ($j - 1), $y));		
						$day=strtolower(date("D", strtotime($dt)));
						
						// if($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0){
						if((($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){
							$i--;
						} else {
							$int++;								
						
							$arrleave[$int]=$r['empid'] . "^_^" . $dt;
							$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
						}
					}
				}else{
					$int++;
					
					$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));		
							
					$arrleave[$int]=$r['empid'] . "^_^" . $dt;
					$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
				}
			}//end while'
		// }
		
		
			
		//load schedule berdasarkan tanggal dan simpan di memory	
		$int=0;
				
		list($Y, $m, $d)=explode("-", $datepicker);
		$dtpck1=$Y . "-" . $m . "-01";
		
		list($Y, $m, $d)=explode("-", $datepicker2);
		$dtpck2=$Y . "-" . $m . "-01";
			  
		$sqlR="SELECT DISTINCT(`groupid`) AS `id`, `tbashfscha`.* FROM `tbashfscha` ORDER BY `datet` DESC";
		$RqueryR=mysql_query($sqlR);	
		
		while ($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){//search_group_schedule($data['groupid'],$data['datet']);
			if ($bolschgroup == 0){		  				
				$int++;		
			  
				$arrschedule[$int]=$r['groupid'];	
				$arrschedule1[$int]=$r['groupid']."^_^".$r['datet']."^_^".$r['flagcopy'];			  
				$scheduleemp[$int]=$arrschedule1[$int];
			  
				for ($i=1; $i <= 31; $i++){
					$idx= sprintf("%02d", $i);
					$scheduleemp[$int].="^_^" . $r['d_' . $idx];
				}
			  
				$dataarrshift[$int]=$r['shift1'];			
				$dataarrshift1[$int]=$r['shift2'];
				$dataarrshift2[$int]=$r['shift3'];
				$countshift[$int]=$r['countshift'] - 1;
			}
		}//end while		
		
			
		
		$intshift=0;//load shift	
		$sqlR="SELECT `shiftgroup`, `shiftname`, `shiftday`, `shiftworkname`, `shiftworktype`, `shiftin`, 
				`shiftout`, `shifttoleransi`, `shiftearlyin`, `shiftmaxout`, `shiftfkin`, `shiftfkout`, 
				`shiftcutbreak`, `shiftffwh`, `daylimit` FROM `tbtshifta`";
		$RqueryR=mysql_query($sqlR);	
		
		while($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 
			$intshift++;
			$arrshift[$intshift]=array("shiftgroup" => $r['shiftgroup'], "shiftname" => $r['shiftname'], 
									   "shiftday" => $r["shiftday"], "shiftworkname" => $r['shiftworkname'], 
									   "shiftworktype" => $r['shiftworktype'], "shiftin" => $r['shiftin'], 
									   "shiftout" => $r['shiftout'], "shifttoleransi" => $r['shifttoleransi'], 
									   "shiftearlyin" => $r['shiftearlyin'], "shiftmaxout" => $r['shiftmaxout'], 
									   "shiftfkin" => $r['shiftfkin'], "shiftfkout" => $r['shiftfkout'], 
									   "shiftcutbreak" => $r['shiftcutbreak'], "shiftffwh" => $r['shiftffwh'], 
									   "daylimit" => $r['daylimit']);		
				
			$shiftarr[$r["shiftgroup"]]=$r["shiftworkname"];		
		}//end while
		
		//baca function key		
		$sqlR="SELECT * FROM `tbtfka`";
		$RqueryR=mysql_query($sqlR);
		$r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC);
		
		if ($r){
			for ($int=0; $int <= 39; $int++){				
				$arrfk['fk' . $int]=$r['fk' . $int] ;
			}
		}
		
		//=====================================================================================================		
		$deptid=str_replace("-amp-","&",$deptid);
		// $search=searchData($empid, $companyids, $divisionid, $deptid, $titleid);//filter user sesuai dengan object2 yang dipilih dan disimpan dalam array
		
		$sql_Statement=" (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00') AND 
						(`hiredate` <= '$datepicker' AND `hiredate` <> '') AND (`empstsid` 
						<> '3,Not Active')";
						
		$sql_Statement2=" (`resigndate` > '$datepicker' OR `resigndate` IS Null) AND 
						(`hiredate` < '$datepicker' AND `hiredate` IS NOT Null) AND (`empstsid` 
						<> '3,Not Active')";
						
		if ($category!=""){$sql_Statement.=" AND `empcatid` ='$category'";}//pembacaan kategory payroll
		if ($category!=""){$sql_Statement2.=" AND `empcatid` ='$category'";}
		
		if (!empty($search)){
			$sqlR="SELECT * FROM `tbempinfa` WHERE ".$search." AND ".$sql_Statement;
			$sqlR2="SELECT * FROM [dbo].[tbempinfa] WHERE ".$search." AND ".$sql_Statement2;
		}else{
			if($empid<>""){
				if($sql_Statement<>""){
					$sql_Statement.=" AND ";
				}
				$sql_Statement.=" (`tbempinfa`.`empid`='$empid')";
			}
			if($divisionid<>""){
				if($sql_Statement<>""){
					$sql_Statement.=" AND ";
				}
				$sql_Statement.=" (`tbempinfa`.`divisionid`='$divisionid')";
			}
			if($deptid<>""){
				if($sql_Statement<>""){
					$sql_Statement.=" AND ";
				}
				$sql_Statement.=" (`tbempinfa`.`deptid`='$deptid')";
			}
			$sqlR="SELECT * FROM `tbempinfa` WHERE ".$sql_Statement;
			$sqlR2="SELECT * FROM [dbo].[tbempinfa] WHERE ".$sql_Statement2;
		}
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server") $sqlR2=convert_query($sqlR2, 1); else $sqlR2="";
		
		
		
		$intcnt=0;		
		$nt=0;	
		$nt2=0;
		$start=microtime(true);
		
		// echo "493 ".$sqlR;exit;
		$RqueryR=mysql_query($sqlR);	
		
		while($data=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){
			$SQ="delete from `rpt_dailytsa_fix` where `datem` between '$datepicker' and '$datepicker2' and `empid`='".$data['empid']."'";
			mysql_query($SQ);
			$int++;
			
			if($selEmpid != "") $selEmpid.=", ";
			$selEmpid.="'".$data['empid']."'";
			
			$reader=$data["readertype"];
			$st=microtime(true);
			
			SumMonthly();
			
			$nd=microtime(true);
			$nt+=($nd - $st);
			
			$st=microtime(true);
			$empid=$data["empid"];
			
			monthlytimesheet();		
			
			$nd=microtime(true);
			$nt2+=($nd - $st);
		}
		
		$end=microtime(true);
		
		if($selEmpid == "") $selEmpid="''";
		
		// Insert daily and monthly 
		$start=microtime(true);
		insAttd();
		$end=microtime(true);
		
		
}//end function 

function monthlytimesheet(){
	global $chkpresent; global $chkabsent; global $chknotworking; global $keico_username; global $boladatanggal; 
	global $chkleave; global $bolschedule; global $empid; global $datenow; global $datadatem; global $shiftfkin;
	global $shiftid; global $groupid; global $shiftout; global $shiftin; global $shiftearlyin; global $intleave;
	global $shifttoleransi; global $shiftmaxout; global $shiftfkout; global $shiftcutbreak_b; global $shiftffwh; 
	global $shiftcutbreak; global $leaveid; global $work_day; global $descr; global $timein; global $intholiday;
	global $timeout; global $otid; global $arrshift; global $intrawdata; global $arrrawdata; global $shiftgroup;
	global $strlate; global $strworking; global $to_date; global $strbreak; global $shiftbreakin; global $arrot;
	global $shiftbreakout; global $intshift; global $bolmonthlysheet; global $hourbreakout; global $histmonthly;
	global $intmonthlysheet; global $arrmonthlysheet; global $strovertimehour; global $from_years; global $arrQ;
	global $normalhour; global $datarecord; global $from_month; global $from_date; global $to_years; global $QN;
	global $to_month; global $arrHD; global $datepicker; global $arrgroupsch; global $datepicker2; global $arrN;
	global $hourbreakin; global $bolshiftchange;  global $bolschedule; global $strreport_param; global $titleid;
	global $tglout; global $tglin; global $emp_resign; global $arrrawdataemp; global $datadatem; global $spl_in; 
	global $daysago; global $spl_out; global $rawdataemp; global $strworking; global $totalbreak; global $arrN2;
	global $intcnt;	global $histdaily; global $dtLock; global $intloop; global $arrN3; global $QN2; global $QN3; 	
	global $arrHM; global $reader; global $latebreak;
	
	//============================================================================
	// By Rahim Pulungan
	// Pengertian variable penampung bulk data / multiple insert
	// Data Daily, Monthly, Hist Monthly selalu kosong
	// Apabila pada tanggal diproses terdapat data dalam Hist Daily maka tidak perlu diproses
	// Setiap akhir proses akan dimasukan kedalam variable array untuk dijadikan satu variable
	//     yang dibuat untuk diproses kedalam database. (tidak diproses satu-satu)
	//============================================================================
	
	$cekMonth=0;
	$datadatem=array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
	$pdatem=0;	
	$yr=""; // Variable penampung nilai berupa tahun
	
	$DAILY=""; // Variable Query penampung untuk daily
	$MONTHLY=""; // Variable Query penampung untuk monthly
	
	$cdt1=array();
	$cdt2=array();
	$query="SELECT * FROM `tbaotherleavea` WHERE `empid`='$empid' ORDER BY `datefr` DESC";
	$mysql=mysql_query($query);
	
	while($rdata=mysql_fetch_array($mysql,MYSQLI_ASSOC)){
		if($datepicker >= $rdata["datefr"] && $datepicker <= $rdata["datetl"] ||
			$datepicker2 >= $rdata["datefr"] && $datepicker2 <= $rdata["datetl"]){
			$cdt1[]=$rdata["datefr"];
			$cdt2[]= $rdata["datetl"];
		}
	}
	
	$a = $from_date; $b = $from_month; $c = $from_years;// Set variable tanggal yang di pilih oleh user
	$d = $to_date; $e = $to_month; $f = $to_years;
	
	$datefrom = mktime(0, 0, 0, $b, $a, $c); //Gets Unix timestamp START DATE
	
	
	$dateend = mktime(0, 0, 0, $e, $d, $f);//Gets Unix timestamp END DATE	
	
	
	$difference = $dateend-$datefrom;//Calcuates Difference		
	
		
	$daysago = floor($difference / 86400);//Calculates Days Old
	
	$g=0;
	
	for ($p=0;$p <=$daysago;$p++){
		$QN++; // Merupakan query Number penampung nilai array
		$g++;
		
		if ($p != 0) $datefrom += 86400; 
		
		$datenow=date('Y-m-d', $datefrom);
		
		// Menset var array tahun untuk pertama kali
		if($yr == ""){
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		if($yr != substr($datenow, 0, 4)){// Memasukan query yang sudah di set kedalam memory lalu mengosongkan kembali variable bersangkutan
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		if($histdaily[$empid][$datenow]["date"] != $datenow){			
			$datadatem    = array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
			$leaveid=''; $timein=''; $timeout=''; $projectid=''; $normalhour=''; $remark=''; $descr='';
			$strlate=''; $strworking=''; $work_day=''; $normalhour=''; $strovertimehour=''; $pdatem=0;	
			$boladatanggal=0;
		
			if ($boladatanggal==0){
				$bolmonthlysheet=0;	
				$groupid=$arrgroupsch[$datenow];
				
				//baca holiday
				holiday($datenow);
				
				
				//baca data raw
				rawdata($datenow);
				
				//baca leave
				leave($datenow);
				
				//baca overtime
				list($jam, $menit) = explode(":", ($strovertimehour));			
				$menit=(int)(empty($menit))? "00": $menit / 60;
				$jam=(int)((empty($jam))? "00": $jam);
				$totalot=($strovertimehour);
				
				$timein1=''; $timeout1='';
			
				if ($p==0){//khusus pas untuk yang cutt off
					
					if ($timein=="" && $timeout==""){
						$fnd=$arrrawdataemp[$empid][$datenow];//cek ada in apa tidak
			
						if ($fnd != 0){
							$fnd=$arrrawdataemp[$empid][$datenow];	
							
							if ($fnd == 30){
								$bacaraw=@explode("^_^", $rawdataemp[$fnd]);	
								$timein="00:00";
								$timeout=$bacaraw[2];
								
								list($y, $m, $d)=explode("-", $tglin);
								list($h, $i)=explode(":", $timein);
								list($h2, $i2)=explode(":", $timeout);
								
								$strworkin=mktime(intval($h), intval($i), 0, intval($m), intval($d), intval($y));
								$strworkout=mktime(intval($h2), intval($i2), 0, intval($m), intval($d), intval($y));
								$strworking=date("H:i", mktime(0, (($strworkout-$strworkin) / 60), 0, 0, 0, 0));
								$descr.=($descr == "")? " : Present": $descr;
							}
						}
					}
				}
			
				//============================================
				if ($emp_resign <= $datenow){//// Apabila tanggal resign karyawan dari tanggal yang diproses	
					$timein="";
					$timeout="";
					$normalhour='00:00';
					$strworking='00:00';
					$descr.=' : Resign';
				}
				//============================================
				
				if(is_array($cdt1)){
					for($no=0; $no < count($cdt1); $no++){
						if($cdt1[$no] <= $datenow && $cdt2[$no] >= $datenow){
							$descr='Other Leave no in company';
						}
					}	
				}
				
				$timein=(is_null($timein))? "": $timein;
				$timeout=(is_null($timeout))? "": $timeout;
				
				
				
				if ($tglin != '' and $tglout != ''){
					list($years, $months, $days)=explode("-", $datenow);
					
					$timein = substr($timein, 0,5);
					$timeout = substr($timeout, 0,5);
					
					// Hitung jumlah overtime perLevel jam
					//============================================
					$arrot=array();
					if(floatval($totalot) > 0 && !is_null($totalot)){ 
						calc_overtime($otid, $totalot, $work_day);
					}
					//============================================
					
					$strlate=(is_null($strlate) || trim($strlate) == "")? '00:00': $strlate;
					$strworking=(is_null($strworking) || trim($strworking) == "")? '00:00': $strworking;
					$normalhour=(is_null($normalhour) || trim($normalhour) == "")? '00:00': $normalhour;
					$totalot=floatval($totalot);
					$descr=($descr == "")? "Record Not Found": $descr;
					
					for($h=1; $h <= 4; $h++){
						$arrot[$h]=(is_null($arrot[$h]))? 0: $arrot[$h];
					}
					
					if(($timeout=="") || ($timeout=="00:00")){
						$strworking="00:00";
					}					
					
					$script="'$empid', '$datenow', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$hourbreakout', '".trim($hourbreakin)."', '".trim($strlate)."', '".trim($latebreak)."', '".trim($strworking)."', ";
					$script.="'$projectid', '".$normalhour."', '$spl_in', '$spl_out', '$arrot[1]', '$arrot[2]', '$arrot[3]', ";
					$script.="'$arrot[4]', '$totalot', '$tglout', '".intval($work_day)."', '$totalbreak', '".trim($descr)."'";
					
					$DAILY="('$keico_username', {$script})";
					
			
					$script="'$empid', '$datenow', 'c', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$tglout', '$projectid', '$normalhour', '$totalot', '".trim($descr)."', '".intval($work_day)."', ";
					$script.="'$totalbreak', '".trim($strlate)."', ''";							
										
					$MONTHLY="('$keico_username', {$script})";
					
				}
			}
		}else{
			$DAILY="('$keico_username', ". $histdaily[$empid][$datenow]["query"] . ")";
			
			if($empid <> $GLOBALS['tmpempid']){
				$GLOBALS['tmpempid']=$empid;
				$GLOBALS['countemp']++;
			}
			
			$MONTHLY="('$keico_username', ".$histmonthly[$empid][$datenow]["query"].")";
				
		}
		
		if($QN == 1001){
			$QN=1; // Mengembalikan nilai Query Number menjadi normal kembali
			$arrN++;
		}	
		$arrQ[$arrN][$QN]["daily"]=$DAILY;
		$arrQ[$arrN][$QN]["monthly"]=$MONTHLY;
	}	
}//end function

function searchdatem($datenow){
	global $boladatanggal; global $datadatem ; global $datenow;
	
	for ($i=1; $i <= 32; $i++){
		if ($datenow == $datadatem[$i]){ 
			$boladatanggal=0;	
			break;
		}
	}//end for
}//end function

function rawdata($datenow){
	global $datenow; global $groupid; global $shiftgroup; global $empid; global $timein; global $intrawdata;  
	global $datarecord; global $adadatarecord; global $intshift; global $arrshift; global $arrempoutpermita; 
	global $shiftin; global $shiftout; global $shifttoleransi; global $arrrawdataemptgl; global $arrrawdata;
	global $shiftearlyin; global $shiftmaxout; global $shiftfkin; global $shiftfkout; global $shiftcutbreak; 
	global $titleid; global $descr; global $shiftid; global $strlate; global $shiftbreakin; global $timeout; 
	global $shiftcutbreak_b; global $normalhour; global $bolschedule; global $strovertimehour; global $intr; 
	global $overtimein;	global $overtimeout; global $overtimecutbreak; global $overtimeffwh; global $spl_in; 
	global $work_day; global $hourbreakout; global $hourbreakin; global $totalbreak; global $bolshiftchange; 
	global $bolschedule; global $tglout; global $tglin; global $empstsid; global $strbreak; global $spl_out; 
	global $overtimeemp; global $shiftffwh; global $arrrawdataemp; global $datatitle; global $arroutpermita; 
	global $strworking; global $rawdataemp; global $shiftbreakout; global $normalhour; global $arrrepermita; 
	global $arrlatepermita; global $daymaxlimit; global $arrgroupsch; global $datadatem; 
	global $arremplatepermita; global $arrreempoutpermita; global $reader; global $arrholiday; global $latebreak; 
	//============================================================================
	// By Rahim Pulungan 
	// Pengertian variable penampung raw data
	// Semua penampung raw data di buat didalam fungsi sumMonthly
	// $arrrawdata berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	//        time, fk, nodeid, dan flag		
	// $arrrawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai fk
	// $arrrawdataemptgl berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai 1
	// $rawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	//        time, fk, nodeid, dan flag		
	//============================================================================
	
	
	$adadatarecord=0; $hourbreakout=""; $hourbreakin=""; $totalbreak=""; $timein=""; $timeout=""; $shiftid=""; 
	$jam_isti=""; $spl_in=''; $spl_out=''; $latebreak="";
	
	//cek ada tggl nya gak	
	//antisipasi jika tanggalnya > 1	
	$index=0;
	$rd=$rawdataemp[$empid][$datenow];
	if(is_array($rd)){
		for($i=0; $i < count($rd); $i++){
			$bacaraw=@explode("^_^", $rd[$i]);
			$mode=intval($bacaraw[4]);
			
			
			if($bacaraw[1] == '30' && (($reader==1 && $mode == 4)/*FP*/ || 
			  ($reader==2 && $mode == 2)/*CD*/ || ($reader==3 && $mode == 2) /*CD & FP*/|| 
			  ($reader==3 && $mode == 4)/*CD & FP*/ || ($mode == 0 || $mode == 1)/*Manual*/)) $index++;
					
			if ($bacaraw[1] != '30' && (($reader==1 && $mode == 4)/*FP*/ || 
			  ($reader==2 && $mode == 2)/*CD*/ || ($reader==3 && $mode == 2) /*CD & FP*/|| 
			  ($reader==3 && $mode == 4)/*CD & FP*/ || ($mode == 0 || $mode == 1)/*Manual*/)){
				$index--;
				break;
			}
		}
	}	
	// echo $index;
	// Apabila nilai index tidak bernilai kosong
	if ($index != 0){
		// Apabila group shift bukan drvier maka lihat fk data mesin karyawan tersebut
		if (strtolower($shiftgroup) != 'driver'){			
			// Dapatkan nilai fk dari variable array raw data
			$index=$arrrawdataemp[$empid][$datenow][$index];		
		}
		
		// Apabila index bernilai 0 atau group shift bernilai driver
		if($index == 0 || (strtolower($shiftgroup) == 'driver')){
			// Ambil data dari variable array raw data dengan index yang sudah ditentukan
			$bacaraw=@explode("^_^", $rd[$index]); 
			
			// Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver	
			if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){							
				$adadatarecord++;
				
				// Cari schedule code berdasarkan shift dengan tanggal yang ditentukan
				schedule($datenow);	
				  
				// Set variable berisikan data raw berupa waktu
				$timeraw=$bacaraw[0];		
				
				// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
				
				shift($datenow);
				
				// Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
				// Nilai awal variable daymaxlimit berada dalam fungsi shift
				if ($daymaxlimit == 0) $daymaxlimit=1;
				
				// Pecah tanggal
				list($a, $b, $c)=explode("-", $datenow);
				
				// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
				$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
				
				// Set nilai awal variable timein dan timeout menjadi blank 		  
				$timein=''; $timeout='';
						//echo $empid.",". $datenow.",". $tglses.",". $timeraw."<br>";
				// Proses absence untuk mendapatka waktu masuk dan waktu keluar
				def_inout($empid, $datenow, $tglses, $timeraw);
				 
			 	// Apabila in dan outnya sudah didefinisikan	
				if ($timein != ''){ //Hitung late		
					//=============================================================================
					// Pecah waktu variable timein
					list($a, $b)=explode(":", $timein);
					$mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// Pecah waktu variable shiftin
					list($a, $b)=explode(":", $shiftin);
					$mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);
				  
					if ($work_day == '0'){// Apabila variable waktu timein lebih besar dari waktu shiftin
						if ($mkin > $mksin){ // Hitung selisih waktu dari variable timein dengan shiftin
							$strlate=selisih($shiftin, $timein);
							// Perbandingan late toleransi	
							//==================================================
							// Pecah variable waktu strlate
							list($a, $b) = explode(":", $strlate);		
							// Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
							// maka set variable strlate menjadi '00:00'//
							
							/*if (intval(substr($a * 60 + $b, -2, 2)) <= intval($shifttoleransi)) 
								$strlate="00:00";*/
							
							$lt=intval($a * 60 + $b);
							if (intval(substr($lt, 0, strlen($lt))) <= intval($shifttoleransi)) 
								$strlate="00:00";// Apabila nilai variable strlate tidak sama '00:00' atau '' 
							
							if ($strlate != '00:00' || $strlate != ''){// Baca late permit
								if ($arrlatepermita != ''){// Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
									$index=array_search($datenow . "^_^" . $empid, $arrlatepermita);		
									
									if ($index){// Apabila variable index bernilai
										// Pecah variable array arremplatepermita dengan key index yang sudah
										// ditentukan sebelumnya// 
									
										list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);
										
										if (strtolower($b) == 'c'){// Apabila hasil pemecahan dengan index 1 bernilai c
										  	$strlate="00:00";
										  	$descr="LP :" . $c . "->";
										}else{
											list($hlt,$mlt)=explode(":",$a);
											list($hslt,$mslt)=explode(":",$strlate);
											
											$rslt=($hlt * 60) + $mlt;
											$rslt2=($hslt * 60) + $mslt;
											$rs=$rslt2 - $rslt;
											
											if($rs <= 0){
												$strlate="00:00";
											}else{
												$strlate=gmdate("H:i",intval($rs) * 60) ;
											}
											
											// $strlate=selisih($strlate, $a);	
											
										  	$descr="LP " . $c . "->";
										}
									}							
								}
							}//==================================================
						}else{
							$strlate="00:00";
						}
					}else{
						$strlate="00:00";
					}//=============================================================================
					
					//baca early out untuk ganti timeout
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
						
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";						  	  
						}
					}
					
					$strworkin=strtotime($tglin . " " . $timein);
					$strworkout=strtotime($tglout . " " . $timeout);
					$diff = intval($strworkout) - intval($strworkin);                 
					$diffday = intval(floor($diff / 86400));
					$modday = ($diff % 86400);
					$diffhour = intval(floor($modday / 3600));
					$diffminute = intval(floor(($modday % 3600) / 60));
					$diffsecond = ($modday % 60);
					  
					if ($diffday >= 1) $diff_day=24 * $diffday;
					  
					$strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
					
					//baca reeentry permit yg berpengaruh terhadap jumlah work//		
					if (is_array($arrreempoutpermita)){
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						
						//if ($index != ""){//
						
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							$strworking=selisih($strworking, $repermit[0]);	
							$descr="RP :" . $repermit[2] . "->";		
							
						//}						  
					}
					
					if ($shiftcutbreak_b == 'c'){//hitung break	
						$shiftbreakout=$shiftbreakout;
						$shiftbreakin=$shiftbreakin;
						$strbreak=selisih($shiftbreakout, $shiftbreakin);						
						$strworking=selisih($strworking, $strbreak);
					}else{
						$shiftbreakout='';
						$shiftbreakin='';
					}//endif
												
					list($h, $i)=explode(":", $hourbreakout);//hitung break function
					$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					list($h, $i)=explode(":", $hourbreakin);
					$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					$latebreak=selisih($shiftbreakout, $hourbreakin);
					$totalbreak=selisih($hourbreakin, $hourbreakout);
		 
					list($h ,$i)=explode(':', $strworking);	//hitung overtime	
					$work=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					list($h ,$i)=explode(':', $normalhour);	
					$normal=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					if ($work > $normal){//baca overtime leter /spl	
						readovertime();					
					}else{//baca overtime letter
						readovertime();
					}//endif
					
					
				}else{			
					schedule($datenow);
					readovertime();	
				}//endif
				  
				if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
					$tglout=$datenow;
					$descr.=" Data Not Complete";		  
				}elseif ($timein!='' and $timeout!=''){
					if ($work_day == '0'){
						$descr.=" Present";		
					}else if ($work_day == '1'){
						if (strtolower($shiftgroup)=='driver'){
							if ($timein=='') $timein="08:00";
							if ($timeout=='') $timeout="17:00";
						}				
						
						$descr.=" Current Holiday : Present";			
					}else if ($work_day == '2' && $work_day <> '1'){	
						if (strtolower($shiftgroup) == 'driver'){
							if ($timein == '') $timein="08:00";
							if ($timeout == '') $timeout="17:00";
						}
						$descr.=" : Present";			
					}
					
				}//endif	
		   	}
		}
    }elseif($index == 0){//Jika hanya ada satu data raw data di manual input// Ambil data dari variable array raw data dengan index yang sudah ditentukan
			$bacaraw=@explode("^_^", $rd[$index]); 
			
			// Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver	
			if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){			
				$adadatarecord++;
				
				schedule($datenow);	// Cari schedule code berdasarkan shift dengan tanggal yang ditentukan
				
				$timeraw=$bacaraw[0];// Set variable berisikan data raw berupa waktu
				
				shift($datenow);// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
				 
				// Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
				// Nilai awal variable daymaxlimit berada dalam fungsi shift
				if ($daymaxlimit == 0) $daymaxlimit=1;
				
				// Pecah tanggal
				list($a, $b, $c)=explode("-", $datenow);
				
				// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
				$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
				
				// Set nilai awal variable timein dan timeout menjadi blank 		  
				$timein=''; $timeout='';
						
				def_inout($empid, $datenow, $tglses, $timeraw);// Proses absence untuk mendapatka waktu masuk dan waktu keluar
				
			 	if ($timein != '' and $timeout != ''){ 	// Apabila in dan outnya sudah didefinisikan
					//Hitung late					
					//=============================================================================
					// Pecah waktu variable timein
					list($a, $b)=explode(":", $timein);
					$mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// Pecah waktu variable shiftin
					list($a, $b)=explode(":", $shiftin);
					$mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);
				  
					if ($work_day == '0'){
						// Apabila variable waktu timein lebih besar dari waktu shiftin
						if ($mkin > $mksin){ 
							// Hitung selisih waktu dari variable timein dengan shiftin
							$strlate=selisih($shiftin, $timein);
							
							// Perbandingan late toleransi	
							//==================================================
							// Pecah variable waktu strlate
							list($a, $b) = explode(":", $strlate);		
							
							// Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
							// maka set variable strlate menjadi '00:00'
							if (substr($a * 60 + $b, -2, 2) <= $shifttoleransi) 
								$strlate="00:00";	
							
							// Apabila nilai variable strlate tidak sama '00:00' atau '' 
							if ($strlate != '00:00' || $strlate != ''){
								// Baca late permit
								if ($arrlatepermita != ''){
									// Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
									$index=array_search($datenow . "^_^" . $empid, $arrlatepermita);		
									
									// Apabila variable index bernilai						  									
									if ($index){						
										// Pecah variable array arremplatepermita dengan key index yang sudah
										// ditentukan sebelumnya
										list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);
										
										// Apabila hasil pemecahan dengan index 1 bernilai c
										if (strtolower($b) == 'c'){
										  	$strlate="00:00";
										  	$descr="LP :" . $c . "->";
										}else{										
										  	$strlate=selisih($strlate, $a);	
										  	$descr="LP " . $c . "->";
										}
									}							
								}
							}
							//==================================================
						}else{
							$strlate="00:00";
						}
					}else{
						$strlate="00:00";
					}
					//=============================================================================
				
					//baca early out untuk ganti timeout
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
					   
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";						  	  
						}
					}
					
					$strworkin=strtotime($tglin . " " . $timein);
					$strworkout=strtotime($tglout . " " . $timeout);
					$diff = intval($strworkout) - intval($strworkin);                 
					$diffday = intval(floor($diff / 86400));
					$modday = ($diff % 86400);
					$diffhour = intval(floor($modday / 3600));
					$diffminute = intval(floor(($modday % 3600) / 60));
					$diffsecond = ($modday % 60);
					  
					if ($diffday >= 1) $diff_day=24 * $diffday;
					  
					$strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
				
					//baca reeentry permit yg berpengaruh terhadap jumlah work		
					if (is_array($arrreempoutpermita)){		  					
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						if ($index){
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							if ($repermit[1]=='c'){
							  $strworking="00:00"; 
							  $descr="RP :" . $repermit[2] . "->";		
							}else{
							  $strworking=selisih($strworking, $repermit[0]);	
							  $descr="RP :" . $repermit[2] . "->";		
							}
						}						  
					}
					
					if ($shiftcutbreak_b == 'c'){//hitung break		
						$shiftbreakout=$shiftbreakout;
						$shiftbreakin=$shiftbreakin;
						$strbreak=selisih($shiftbreakout, $shiftbreakin);						
						$strworking=selisih($strworking, $strbreak);
					}else{
						$shiftbreakout='';
						$shiftbreakin='';
					}//endif
					
					list($h, $i)=explode(":", $hourbreakout);//hitung break function
					$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					list($h, $i)=explode(":", $hourbreakin);
					$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					$totalbreak=selisih($hourbreakin, $hourbreakout);
					$latebreak=selisih($shiftbreakout, $hourbreakin);
		
					//hitung overtime		
					list($h ,$i)=explode(':', $strworking);	
					$work=mktime(intval($h), intval($i), 0, 0, 0, 0);
					echo "1223 =>".$normalhour."<br/>";
					list($h ,$i)=explode(':', $normalhour);	
					$normal=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					if ($work > $normal){		
						  //baca overtime leter /spl	
						  readovertime();					
					}else{
						//baca overtime letter
						  readovertime();
					}//endif
				}else{			
					schedule($datenow);
					readovertime();	
				}//endif
				
				list($h, $i)=explode(":", $hourbreakout);
				$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
				
				list($h, $i)=explode(":", $hourbreakin);
				$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
				
				if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
							
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";	
							$descr.=" Present";
						}else{
							$descr.=" Data Not Complete";	
						}
					}
					
					if (is_array($arrreempoutpermita)){
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						
						if ($index){
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							
							if ($repermit[1]=='c'){
							  $strworking="00:00"; 
							  $descr="RP :" . $repermit[2] . "->";		
							}else{
							  $strworking=selisih($strworking, $repermit[0]);	
							  $descr="RP :" . $repermit[2] . "->";		
							}
						}						  
					}
					
					$strworking=selisih($timein,$timeout);
					$tglout=$datenow;
					readovertime();
				}elseif ($timein!='' and $timeout!=''){
					if ($work_day == '0'){
						$descr.=" Present";		
					}else if ($work_day == '1'){
						if (strtolower($shiftgroup)=='driver'){
							if ($timein=='') $timein="08:00";
							if ($timeout=='') $timeout="17:00";
						}				
						
						$descr.=" Current Holiday : Present";			
					}else if ($work_day == '2' && $work_day <> '1'){	
						if (strtolower($shiftgroup) == 'driver'){
							if ($timein == '') $timein="08:00";
							if ($timeout == '') $timeout="17:00";
						}
						
						$descr.=" : Present";			
					}
				}//endif						
		   	}
		}
		
		
	
	// if (($adadatarecord==0) || ((strtolower($shiftid)=='nw' || strtolower($shiftid)=='off') || $timein=='' && $timeout=='')){
	if (($adadatarecord==0) || ((strtolower($shiftid)=='nw') || $timein=='' && $timeout=='')){
		
		$tglin=$datenow;
		$tglout=$datenow;
		$timein="";
		$timeout="";		
		$datarecord="00:00";
		
		schedule($datenow);	
		shift($datenow);				
		
		if ($work_day == '0'){
			$descr="Record Not Found";
		}else if($work_day=='1'){
			
			if (strtolower($shiftgroup) == 'driver'){
				$timein="08:00";
				$timeout="17:00";			
			}
			
			
			$descr="Current Holiday";
		}else if($work_day=='2'){
			//kalau hari libur dianggap masuk semua	kecuali PHL		
			if (strtolower($shiftgroup) == 'driver'){
				$timein="08:00";
				$timeout="17:00";			
			}
			
			$descr=$descr;
		}	
		
		$strworking="00:00";	
		
		//baca spl
		
		readovertime();		
		
	}else{
		if($work_day == '1'){
			$descr="Current Holiday";
		}elseif($work_day == '2'){
			for($intrd=1;$intrd<=count($arrholiday);$intrd++){
				$dtHoliday = $arrholiday[$intrd]['holidaydate'];
				if($dtHoliday==$datenow){
					$descr=$arrholiday[$intrd]['descr'];
					break;
				}
			}
		}
	}	
	
	if (strtolower($shiftgroup) == 'driver'){
		if($work_day=='2'){
			$timein="08:00";
			$timeout="17:00";			
			$descr=$descr;
		}
	}
}//function rawdata

function readovertime(){
	global $datenow; global $overtimeemp; global $strovertimehour; global $empid; global $spl_in;
	global $emp_read_ot; global $timein; global $timeout; global $shiftin; global $shiftout;
	global $spl_out; global $tglout; global $work_day;
	
	$ovt=$GLOBALS["ovt"][$empid][$datenow];
	
	if (strtolower($emp_read_ot) == "3,auto"){
		if($datenow == $tglout){
			// echo "Timeout =>".$timeout."<br/>";
			// echo "Shiftout =>".$shiftout."<br/>";
			// exit; 
			if($timeout > $shiftout){
				if(!($timein == "" || $timeout == "")){
					if($work_day != 0){
						$overtime=selisihnormal($timein, $timeout);
					}else{
						$overtime_awal = selisihnormal($timein,$shiftin);
						echo "1334 =>".$overtime_awal."<br/>";
						echo "1333 =>".$shiftout."<br/>";
						echo "1334 =>".$timeout."<br/>";
						$overtime=selisihnormal($shiftout, $timeout);
						echo "1336 =>".$overtime."<br/>";
					}
					
					if($ovt['cutbreak'] == 'c' && $overtime > 0){
						$overtime=selisih($overtime, "01:00");
					}
					
					$strovertimehour=acumOT($overtime);
				}
			}
		}
	}elseif(strtolower($emp_read_ot) == "2,spl"){	
		if($ovt["flags"] == 1){		
			if($timein != "" && $timeout != ""){
				$spl_in=$ovt['hour_in'];
				$spl_out=$ovt['hour_out'];
						
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $timein);		
				$vartimein=mktime(intval($d), intval($e), 0, $b, $c, $a);	
										
				list($a, $b, $c)=explode("-", $tglout);
				list($d, $e)=explode(":", $timeout);		
				$vartimeout=mktime(intval($d), intval($e), 0, $b, $c, $a);							
				
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $spl_in);
				$tmpspl_in=mktime(intval($d), intval($e), 0, $b, $c, $a);	
						
				if(strtolower($ovt["usethistime"]) == "u"){	
					$overtime=selisihnormal($timein, $timeout);
				} else {
					if (($tmpspl_in < $vartimeout)&& ($tmpspl_in > $vartimein)){
						if (strtotime($spl_in) > strtotime($spl_out)){//cek tanggal date out yang diliha dari splout
							list($a, $b, $c)=explode("-", $datenow);
							$dateoutsplout=date('Y-m-d',mktime(0, 0, 0, $b, $c + 1, $a));	
						}else{
							$dateoutsplout=$datenow;
						}
						
						list($a, $b, $c)=explode("-", $dateoutsplout);
						list($d, $e)=explode(":", $spl_out);
						$varspl_out=mktime(intval($d), intval($e), 0, $b, $c, $a);
						
						if ($varspl_out <= $vartimeout){
							$overtime=selisihnormal($spl_in, $spl_out);
						}elseif ($varspl_out>$vartimeout){
							$overtime=selisihnormal($spl_in, $timeout);
						}	
					}elseif ($tmpspl_in>$vartimeout){
						$overtime=0;
					}
				}
				
				if($ovt['cutbreak'] == 'c' && $overtime > 0){//dipotong 1 jam istirahat
					$overtime=selisih($overtime, "01:00"); 
				}
					
				$strovertimehour=acumOT($overtime);
			}		
		}//endif spl jika ada
	}//endif status ot
}

function acumOT($hour){
	list($Hour,$Menit)=@explode(":",$hour);
	
	list($h, $m)=@explode(":", $strovertimehour);
	
	if(intval($Menit) > 0){ //Kelipatan 15 Menit
		if($Menit >= 45){
			$Menit = 45;
		}elseif($Menit >= 30){
			$Menit=30;
		}elseif($Menit >= 15){
			$Menit=15;
		}else{
			$Menit = 0;
		}
	}
	
	$Hour_str=$Hour;//
	$Minute_str=$Menit;
	
	$intM=$Minute_str / 60;					
	$intHM=$Minute_str % 60;
	
	$strovertimehour=str_pad($Hour_str + $intM, 2, "0", STR_PAD_RIGHT) . ":" . str_pad($intHM, 2, "0", STR_PAD_RIGHT);
	$overtime=$Hour + $intM;
	$strovertimehour=floatval($overtime);	
	
	return $strovertimehour;
}



function def_inout($uid, $tglawal, $tglahir, $record){
	global $shiftin; global $shiftfkin; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
	global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata; global $bolschedule; 
	global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $work_day;
	global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $tglout; global $tglin;
	global $arrrawdataemp; global $daymaxlimit; global $nodein; global $nodeout; global $shiftid; 
	global $shiftout; global $reader;
			
	$timein='';
	$timeout='';
	$nodein="";
	$nodeout="";
	$data_temp='';
	$node_temp="";
	
	if($shiftearlyin == '' || (strtolower($shiftid) == 'nw' || strtolower($shiftid) == 'off' || 
	   strtolower($shiftid) == 'ls1_libur')) $shiftearlyin="05:00";
	if(strtolower($shiftid) == 'shift2_libur' ||  strtolower($shiftid) == 'ls2_libur' ||  
	   strtolower($shiftid) == 'ov2_libur') $shiftearlyin="10:00";
	if(strtolower($shiftid) == 'non shift' || strtolower($shiftid) == 'off') $shiftmaxout="23:59"; 
	if($daymaxlimit == 0 || empty($daymaxlimit)) $daymaxlimit=1;
	
	$tawal = strtotime($tglawal);
	$takhir = strtotime($tglahir);
	// print_r($arrrawdata)."<br/>";
	for ($intrd=$tawal; $intrd <= $takhir; $intrd += 86400){
		$dtint=date("Y-m-d", $intrd);
		$rdata=$arrrawdata[$uid][$dtint];
		$rdataemp=$arrrawdataemp[$uid][$dtint];
		
		for($hcount=0; $hcount < count($rdata); $hcount++){
			//echo "date ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
			$a=$dtint;
			$b=$uid;	
			$flag=$rdata[$hcount]['flag'];	
			
			list($h, $m)=explode(":", $rdata[$hcount]['time']);
			$time=mktime($h, $m, 0, 0, 0, 0);	
			
			$time_maxout=$shiftmaxout . ":00";
			$time_minin=$shiftearlyin . ":00";
			if($a == $tglahir){
				//echo "masukdong ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
				if ($timein != '' && $timeout == ''){
					
					if(substr($timein, 0, 2) == substr($data_temp, 0, 2)){
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$tglout=$dtint;
					}else {					
						if(!empty($data_temp)){
							if($daymaxlimit == 1){
								if($dtint == $tglout){
									$timeout=$data_temp;
									$nodeout=$node_temp;								
								}else {
									$tglout=$dtint;
									$timeout=$rdata[$hcount]['time'];
									$nodeout=$rdata[$hcount]['nodeid'];
								}							
							}else{							
								$timeout="";
								$nodeout="";
							}
						}else {		
							if($daymaxlimit == 0){
								$timeout="";
								$nodeout="";
							}else {
								if($a != $tglawal){
									
								} else {
									$tglout=$dtint;
									$timeout=$rdata[$hcount]['time'];
									$nodeout=$rdata[$hcount]['nodeid'];
									$fk_flag=$rdata[$hcount]['fk'];
									$awal_1=substr($time_minin, 0, 1);
									$akhir_1=substr($time_maxout, 0, 1);
									
									if($awal_1 == '0' && $akhir_1 >= '1'){
										if ($tglawal==$tglahir){
											if($timeout >= $time_minin && $timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;										
											}else {
												$timeout="";
												$nodeout="";
											}
										}else {
											if($timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;
											}else {
												$timeout="";
												$nodeout="";
											}									
										}								
									}else {
										if($tglahir == $tglout){
											if($timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;
											}else {
												$timeout="";
												$nodeout="";
											}
										}else {
											$timeout=$timeout;
											$nodeout=$nodeout;
										}								
									}								
								}									
							}						
						}							
					}//
				}elseif($timein == '' && $timeout != ''){						
					//$timein=$timeout;
					//$nodein=$nodeout;				
				}
				break;				
			}else if ($a > $tglahir){				
				if ($timein != '' && $timeout == ''){	
					if(substr($timein, 0, 2) == substr($data_temp, 0, 2)){
						$timeout="";
						$nodeout="";					
					}else {					
						if(!empty($data_temp)){
							if($tglout == $tglawal){
								$timeout=$data_temp;
								$nodeout=$node_temp;							
							}else {
								$timeout="";
								$nodeout="";
							}					
						}else {		
							$tglout=$dtint;
							$timeout=$rdata[$hcount]['time'];
							$nodeout=$rdata[$hcount]['nodeid'];
							
							if($timeout <= $time_maxout && $tglout <= $tglahir){
								$timeout=$timeout;
								$nodeout=$nodeout;
							}else {
								$timeout="";
								$nodeout="";
							}	
						}							
					}
				}elseif($timein == '' && $timeout != ''){				
					$timein=$timeout;
					$nodein=$nodeout;
				}
				break;
			}
			
			
			if (($a >= $tglawal) && ($a <= $tglahir) && ($flag == 0) && ($b == $uid)) {					
				$tm=$rdata[$hcount]['time'];
				$lngv1=date1_diff($a . " " . $tm, $tglawal . " " . $shiftearlyin);	
				$lngvalue= date1_diff($a . " " . $tm, $tglahir . " " . $shiftmaxout);
				
				//jika sudah mencapai batasan max out gak ada out juga maka data in yang di temporary dipake out
				if ($lngvalue == ''){
					if ($timein != '' && $timeout == ''){					
						$timeout=$data_temp;
						$nodeout=$node_temp;
					}
				}
				
				if ($lngvalue<>'' or $lngv1<>''){				
					$datafk= $arrfk["fk".$rdata[$hcount]['fk']];//baca function key		
					
					if ((strtolower($datafk) == 'in' || $datafk == '') && ($timein != '' && $timeout != '')){
						$jam1=strtotime($tglout . " " . $timeout);
						$jam2=strtotime($a . " " . $rdata[$hcount]["time"]);
						
						$diff = intval($jam2) - intval($jam1);                 
						$diffday = intval(floor($diff / 86400));
						$modday = ($diff % 86400);
						$diffhour = intval(floor($modday / 3600));
						$diffminute = intval(floor(($modday % 3600) / 60));
						$diffsecond = ($modday % 60);
						
						if ($diffday >= 1) $diff_day=24 * ($diffday);
												
						$strdiff=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
						
						//jika > 5 jam maka selesai			
						// if ($strdiff > '05:00') break;
						if ($strdiff > '05:00');
					}
					//echo "out ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
					if (($timein == '') && (strtolower($datafk) == 'in' || $datafk == '')&& ($a >= $tglawal)){  
						//echo "1<br>";
						if ($bolschedule == 1){
							list($y, $m, $d)=explode("-", $datenow);
							list($h, $i, $s)=explode(":", $shiftin);
							$lngshift1=mktime(intval($h), intval($i), 0, $m, $d, $y);
							
							list($h, $i, $s)=explode(":", $rdata[$hcount]['time']);
							$lngtime1= mktime(intval($h), intval($i), 0, $m, $d, $y);
							$sumlng=($lngshift1 - $lngtime1) / 60;
							
							list($a, $b, $c)=explode("-", $datenow);//
							list($d, $e)=explode(":", $shiftearlyin);
							$earlylng=mktime(intval($d), intval($e), 0, $b, $c, $a);
							
							$sumearly_in=($lngshift1 - $earlylng) / 60;
							
							if ($sumlng <= $sumearly_in){
								$tglin=$dtint;							
								$timein=$rdata[$hcount]['time'];	
								$nodein=$rdata[$hcount]['nodeid'];
								$rdata[$hcount]['flag']='1';
								$rdataemp[$hcount]="1";							
								$intr=$dtint;										
							}
						}else{
							$tglin=$dtint;							
							$timein=$rdata[$hcount]['time'];	
							$rdata[$hcount]['flag']='1';
							$nodein=$rdata[$hcount]['nodeid'];
							$rdataemp[$hcount]="1";							
							$intr=$dtint;										
						}
					}elseif(($timein != '') && (strtolower($datafk) == 'in' || $datafk == '') && ($a >= $tglawal || $a <= $tglahir)){						
						$cek_in=substr($timein, 0, 2);
						$cek_out=sprintf("%02d", intval($cek_in) + 4);	
						list($h, $i, $s)=explode(":", $rdata[$hcount]['time']);
						
						if($h < $cek_in || $h > $cek_out){
							$tglout=$dtint;	
							$timeout=$rdata[$hcount]['time'];
							$nodeout=$rdata[$hcount]['nodeid'];
							$rdata[$hcount]['flag']='1';
							$rdataemp[$hcount]="1";	
						} else {
							$timeout=$rdata[$hcount]['time'];
							$tglout=$dtint;	
							$data_temp=$rdata[$hcount]['time'];
							$node_temp=$rdata[$hcount]['nodeid'];	
							$rdata[$hcount]['flag']='1';		
							$rdataemp[$hcount]="1";	
						}
									
						$intr=$dtint;				
					}elseif ($timein != '' && strtolower($datafk) == 'out' && ($a >= $tglawal || $a <= $tglahir)){
						//echo "3<br>";
						$tglout=$dtint;	
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;						
					}elseif ($timein == '' && strtolower($datafk) == 'out' && ($a >= $tglawal || $a <= $tglahir)){
						//echo "4<br>";
						$tglin=$dtint;							
						$timein="";
						$tglout=$dtint;	
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;						
					}
						
					if((strtolower($datafk) == 'break out') && ($hourbreakout == '') && ($a >= $tglawal || $a <= $tglahir)){
						$hourbreakout=$rdata[$hcount]['time'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;					
					}else if((strtolower($datafk) == 'break in') && ($hourbreakin == '') && ($a >= $tglawal || $a <= $tglahir)){	
						$hourbreakin=$rdata[$hcount]['time'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;	
					}//endif	
				}//endif							
			}//endif tanggal
		}//end for
	}
	// echo "hasil date ".$datenow." IN ".$timein." out ".$timeout."<br><br>";
}//end function

function schedule($datenow){
	global $bolschedule; global $datepicker2; global $dataarrshift2; global $scheduleemp; global $arrgroupsch;
	global $intschedule; global $arrschedule; global $shiftgroup; global $bolshiftchange; global $bolschedule; 
	global $dataarrshift; global $dataarrshift1; global $countshift; global $datepicker; global $arrschedule1; 		
	global $intshift; global $arrshift; global $groupid; global $shiftid; global $reader;
	
	$bolschedule=1;
	
	list($y, $m, $d)=explode("-", $datenow);
	$date=date('d',mktime(0,0,0, $m, $d, $y));
	$d=sprintf("%02d", $date); //selalu 2 digit 	
	
	if ($arrschedule != ''){
		$fnd=array_search($groupid, $arrschedule);
		if ($fnd){
			//schedule biasa
			$schdata=@explode("^_^", $scheduleemp[$fnd]);
			
			$fnd2=array_search($groupid . "^_^" . substr($datenow,0,7) . "-01^_^0", $arrschedule1);
			if ($fnd2){
				$schdata=@explode("^_^", $scheduleemp[$fnd2]);
				
				if ($schdata[2] != '1'){
					for ($i=1; $i <= 31; $i++){
						$intg=sprintf("%02d", $i); //selalu 2 digit 
						if (sprintf("%02d", $i) == $d){
							$schshift=$schdata[$i + 2];
							
							if ($schshift != "-/-}-"){
								$posisi=strpos($schshift, '/');
								$shiftid=substr($schshift, 0, $posisi);	
						
								$bolschedule=1;
							}else{
								$bolschedule=0;
							}//endif						
							break;
						}
					}
				}
			} else if ($schdata[1] <= $datenow){
				$t=0;
				$idx=$countshift[$fnd];			
				$expshift=explode("^_^", $dataarrshift[$fnd]);
				$expshift1=explode("^_^", $dataarrshift1[$fnd]);
				$expshift2=explode("^_^", $dataarrshift2[$fnd]);
				
				for ($i=0; $i<=$idx;$i++){	
					$t++;
					$shift_x[$i+1]=$expshift[$i];
					$shiftsatu_x[$i+1]=$expshift1[$i];
					$shiftdua_x[$i+1]=$expshift2[$i];
				}		
					
				$idx++;		
				
				$dt1 = strtotime($schdata[1]);
				$dt2 = strtotime($datenow);
				$diff = abs($dt2 - $dt1);
				$days = $diff / 86400; // 86400 detik sehari
				list($thn, $bln, $tgl)=explode("-", $schdata[1]);
				
				$bolschedule=1;
				$new=0;	
				$awal=0;
				$selesai=0;	
				
				for ($intd=0; $intd <= $days; $intd++){
					$tglt=$tgl + $intd;				
					$ftgl=mktime(0,0,0, $bln, $tglt, $thn);
					$hasil=date("Y-m-d", $ftgl);	
					
					list($y,$m,$d)=explode("-", $hasil);					
					$num_of_days = date("t", mktime(0,0,0, $m, $d, $y)); 
	
					if ($new=='1')$awal=0;
					
					$awal++;
					
					if ($awal==$t)$awal=1;
					
					for($int=$awal; $int <= $t; $int++){
						$new=0;//
						$shift[$intd]=$shift_x[$int];
						$shiftsatu[$intd]=$shiftsatu_x[$int];
						$shiftdua[$intd]=$shiftdua_x[$int];	
						$shiftid=$shift[$intd];//yang dipakai hanya 1 shift dulu ya	
						if ($hasil == $datenow) $selesai=1;	
										
						break;
					}	
					
					if ($num_of_days == $intd){
						$new=1;	
						$awal=$int;	
					}
					if ($selesai==1) break;
				}
			}
		}
	}
	shiftchange($datenow);		
}//function schedule

function shiftchange($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $intshiftchange; global $bolschedule; 
	global $arrshiftchange; global $bolshiftchange;	

	for ($ints=1; $ints <= $intshiftchange; $ints++){
		if ($arrshiftchange[$ints]['empid'] == '$empid'){
			if ($arrshiftchange[$ints]['datet'] == $datenow){				
				$shiftid=$arrshiftchange[$ints]['newshift'];		
				$bolshiftchange=1;
				break;
			}//endif
		}//endif
	}//end for
}//function schedule

function shift($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $shiftin; global $shiftout;
	global $daymaxlimit; global $shiftarr; global $shiftearlyin; global $shiftfkout; global $overtimein;
	global $descr; global $shiftcutbreak; global $shiftbreakin; global $shiftbreakout; global $intshift;
	global $work_day; global $bolschedule; global $hour_diff; global $shiftid; global $overtimecutbreak; 
	global $shiftfkin; global $bolmonthlysheet; global $shiftffwh; global $datarecord; global $arrshift;
	global $overtimeout; global $bolschedule; global $shiftmaxout; global $normalhour; global $shiftgroup; 
	global $overtimeffwh; global $shifttoleransi; global $bolshiftchange; global $shiftcutbreak_b;  
	global $reader;global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
	global $cutbreak_rmd; global $shift_rmd; global $shift_choice; global $bol_cut_rmd; global $count_shift_rmd;
	
	
	
	read_ramadhan($datenow);
	
	$bol_cut_rmd=0;
	if ($shiftid == '' || strtolower($shiftid) == 'nw'){
		$shiftid=$shiftarr[$shiftgroup];
		if(!empty($shiftid)){
			$bolschedule=($bolschedule === 1)? 0: 1;// Apabila nilai variable identic sama dengan 1 
		}
	}//endif		
	
	$datahari=getdatadate($datenow);//mendapatkan shiftday	
	
	if($work_day == '') $work_day=0;
	
	$intst=0;	
	$intshift=count($arrshift);	
	
	//yang ada schedule (shift sudah fix)
	
	if ($bolschedule == 1 && $shiftid != ''){	
		for ($ints=1; $ints <= $intshift; $ints++){			
			$rshift=$arrshift[$ints];	
			
			if(strtolower($rshift['shiftworkname']) == strtolower($shiftid) && 
			   strtolower($groupid) == strtolower($rshift['shiftgroup'])) {
				//batasan hari untuk outnya
				$daymaxlimit=$rshift['daylimit'];
				
				// Apabila shift type bernilai work
				if (strtolower($rshift['shiftworktype']) == 'work'){
					$shiftday=$rshift["shiftday"];
					$shiftid=$rshift["shiftworkname"];					
					$shiftin=$rshift["shiftin"];					
					$shiftout=$rshift["shiftout"];
					$shifttoleransi=$rshift["shifttoleransi"];
					$shiftearlyin=$rshift["shiftearlyin"];
					// echo "2186 =>".$shiftday."<br/>";
					// Penambahan oleh bon,
					// Ambil terlebih dahulu data hari every day sebagai default
					// Apabila pada hari tertentu tidak ada data maka data default yang dipakai
					if(strtolower($shiftday) == "eve") $GLOBALS["temp_early"]=$shiftearlyin;
					if(trim($shiftearlyin) == "") $shiftearlyin=$GLOBALS["temp_early"];
					
					$shiftmaxout=$rshift["shiftmaxout"];
					$shiftfkin=$rshift["shiftfkin"];
					$shiftcutbreak=$rshift["shiftcutbreak"];
					$shiftfkout=$rshift["shiftfkout"];
					$shiftffwh=$rshift["shiftffwh"];
					// echo "2261 =>".$shiftin."--".$shiftout."<br/>";
					
					if ($work_day=='0'){
						$normalhour=selisihnormal($shiftin, $shiftout);// 
					}
					
					// if($shiftcutbreak == "c") $normalhour=selisih($normalhour, "01:00"); 
					
					$work_day=($work_day == ""? 0: $work_day);		
					
					$indrmd=0;
					if ($bolramadhan=='1'){
						$bol_cut_rmd=0;
						$arr_shift_rmd=explode(",",$shift_rmd);	
						for ($rmd=0;$rmd<=count($arr_shift_rmd);$rmd++){
							$ind=substr($shift_rmd,$rmd,1);
							$indrmd++;
							// echo "1901 =>".$arrshiftworkname."--".$rshift['shiftworkname']."--".$shf_r."--".$bol_cut_rmd."<br/>";
							
							if (($rshift['shiftworkname']==$arr_shift_rmd[$rmd]) && $bol_cut_rmd=='0'){	
								
								$bol_cut_rmd='1';
								$count_shift_rmd++;
								//echo "2222 ".$datenow."==>".$shf_r." in ".$shiftin." out ".$shiftout." jumlah ".$count_shift_rmd."<br>";
								$shift_choice=$arrshiftworkname;
								$time_in_rmd=intval(substr($shiftin,0,2)*3600)+intval(substr($shiftin,3,2)*60)+($cutin_rmd * 60);
								$time_out_rmd=intval(substr($shiftout,0,2)*3600)+intval(substr($shiftout,3,2)*60)+($cutout_rmd * 60);
							
								$shiftin=gmdate("H:i", $time_in_rmd);
								
								$shiftout=gmdate("H:i", $time_out_rmd);
								//$time_in_rmd=mktime(substr($shiftin,0,2),substr($shiftin,3,2),0,0,0,0);	
								
								//echo "2225 ".$datenow."==>".$shf_r." in ".$shiftin." out ".$shiftout." cutin ".$cutin_rmd." cutout ".$cutout_rmd."<br>";
								break;
							}
							
							$shf_r="";
							
						}
					}
				}//end work	
				
				// Apabila ada potongan istirahat pada shift yang ditentukan
				if ($shiftcutbreak == "c"){
					if (strtolower($rshift["shiftworktype"]) == 'break'){
						$shiftbreakin=$rshift["shiftin"];
						// echo "2207 =>".$shiftbreakin."<br/>";
						$shiftbreakout=$rshift["shiftout"];
						$shiftcutbreak_b=$rshift["shiftcutbreak"];		
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				
				// Apabila shift type bernilai overtime
				if (strtolower($rshift["shiftworktype"]) == 'overtime'){
					$overtimein=$rshift["shiftin"];
					$overtimeout=$rshift["shiftout"];
					$overtimecutbreak=$rshift["shiftcutbreak"];					
					$overtimeffwh=$rshift["shiftffwh"];	
				}//end ot
			}
 			
			if (strtolower($shiftid) == 'off'){// Apabila shift id bernilai off
				$work_day=1; 
				
				break; 
			}//end off
		}				
	}else{	
		if ($bolmonthlysheet == 0){
			//tentukan shiftnya lebih dekat ke mana sesuai record
			if ($datarecord != 0) findingshift($datarecord);
		}
		
		for ($ints=1; $ints <= $intshift; $ints++){				
			$rshift=$arrshift[$ints];		
			$shiftworktype=strtolower($rshift['shiftworktype']);
			$arrshiftworkname=$rshift['shiftworkname'];
			$arrshiftday=$rshift['shiftday'];
			$arrshiftgroup=$rshift['shiftgroup'];
			
			if(((strtolower($arrshiftgroup) == strtolower($shiftgroup)) && (strtolower($arrshiftday) == strtolower($datahari))) && (strtolower($arrshiftworkname) == strtolower($shiftid))) {
				//batasan hari untuk outnya
				$daymaxlimit=$rshift['daylimit'];
				
				// Apabila shift type bernilai work
				if ($shiftworktype == 'work'){
					$shiftid=$rshift["shiftworkname"];					
					$shiftin=$rshift["shiftin"];
					$shiftout=$rshift["shiftout"];
					$shifttoleransi=$rshift["shifttoleransi"];
					$shiftearlyin=$rshift["shiftearlyin"];
					$shiftmaxout=$rshift["shiftmaxout"];
					$shiftfkin=$rshift["shiftfkin"];
					$shiftcutbreak=$rshift["shiftcutbreak"];
					$shiftfkout=$rshift["shiftfkout"];
					$shiftffwh=$rshift["shiftffwh"];
					
					if ($work_day=='0'){
						$normalhour=selisihnormal($shiftin, $shiftout);	
					}
					$work_day=($work_day == ""? 0: $work_day);					
				}//end work	//shiroi
				
				if ($shiftcutbreak == "c"){
					if ($shiftworktype == 'break'){
						$shiftbreakin=$rshift["shiftin"];
						$shiftbreakout=$rshift["shiftout"];
						// echo "2266 =>".$shiftbreakin."<br/>";
						$shiftcutbreak_b=$rshift["shiftcutbreak"];
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				
				// Apabila shift type bernilai overtime
				if ($shiftworktype == 'overtime'){
					$overtimein=$rshift["shiftin"];
					$overtimeout=$rshift["shiftout"];
					$overtimecutbreak=$rshift["shiftcutbreak"];					
					$overtimeffwh=$rshift["shiftffwh"];	
				}//end ot
				
				$shiftday=strtolower($rshift['shiftday']);
				
				// Apabila shift type bernilai off
				if($shiftworktype == 'off' && $shiftday == strtolower($datahari)) $work_day=1; //end off
			}
		}
	}		
	$bol_cut_rmd=0;
	if ($shiftcutbreak == 'c'){			
		if ($work_day == 0){
			$jam_isti=selisih($shiftbreakout, $shiftbreakin);
			
			//khusus untuk ramadahan
			$indrmd=0;
			if ($bolramadhan=='1'){
				for ($rmd=0;$rmd<=strlen($shift_rmd);$rmd++){
					$ind=substr($shift_rmd,$rmd,1);
					if ($ind=="," or $rmd==strlen($shift_rmd)){
						$indrmd++;						
						if (($shift_choice==$shf_r) && $bol_cut_rmd=='0'){	
							$bol_cut_rmd='1';
							$break_rmd=intval(substr($jam_isti,0,2)*3600)+intval(substr($jam_isti,3,2)*60)+($cutbreak_rmd * 60);	
							$jam_isti=gmdate("H:i", $break_rmd);							
							//echo "2274 ".$datenow."==>".$shf_r." in ".$shiftin." out ".$shiftout." cutin ".$cutbreak_rmd." cutout ".$jam_isti."<br>";
							break;
						}
						$shf_r="";
					}else{
						$shf_r.=$ind;
					}
				}
			}
			//end ramadhan		
			
			if ($work_day=='0'){
				$jamnormal=selisih($normalhour, $jam_isti);
				$normalhour=$jamnormal;		
			}
		}	
	}
	
	if ($bolschedule == 0){
		if ($work_day == 1 || $work_day == 2){
			$normalhour="00:00";
			$shiftid="NW";
		}	
	}	
}//function schedule





function FindingShift($datarecord){
	global $intshift; global $arrshift; global $datarecor; global $defaultdiff;	
	global $shiftgroup; global $deff_hour; global $datenow; global $shiftid;
	
	$arr=$arrshift[$intst];
	$datahari=getdatadate($datenow);//mendapatkan shiftday
	$defaultdiff="400";//pendekatan 1 jam tadinya 200
	
	for ($intst=1;$intst<=$intshift;$intst++){	
		if (($arr["shiftworkname"] == $shiftid) || ($arr["shiftgroup"] == $shiftgroup)){
			if (($arr["shiftworktype"] == 'work' && $arr["shiftday"] == $datahari) or $datahari == 'sun'){	
				$hdr=mktime(substr($datarecord, 0, 2), substr($datarecord, 3, 2), 0, 0, 0, 0);				
				$hdf=mktime(substr($arr["shiftin"], 0, 2), substr($arr["shiftin"], 3, 2), 0, 0, 0, 0); 
				$hour_diff1=($hdr - $hdf) / 60;	
				$hour_diff=abs($hour_diff1);				
				
				if ($datarecord == "00:00"){
					$shiftid=$arr["shiftworkname"];		
					break;
				}
				if ($hour_diff <= $defaultdiff){	
					$defaultdiff=$hour_diff;
					$shiftid=$arr["shiftworkname"];	
				}//endif				
			}//endif work		
		}//endif
	}//end for	
}//end function

function getdatadate($tgl){
	global $work_day; global $shiftid; global $shiftgroup; global $intshift;
	global $arrshift; global $bolschedule;	
	
	$data=date("D", strtotime($tgl));
	if ($work_day=='2') $data="hol";
	
	$ketemu=0;//pastikan di shift ada	
	
	foreach ($arrshift as $key => $val) {
	  if(($val['shiftgroup'] == $shiftgroup) && (strtolower($val['shiftday']) == strtolower($data))){		
		  $ketemu=1;		 		  	  		
		  return strtolower($data);
	  }
	}
	
	if ($ketemu == 0 && $work_day != '2') $data="eve";
	
	return strtolower($data);	
}

function holiday($datenow){
	global $datenow; global $work_day; global $descr; global $timein; global $timeout; 
	global $intholiday; global $arrholiday; global $normalhour; global $strlate; 
	global $shiftid; 
	
	if(count($arrholiday) > 0){
		
		
		foreach ($arrholiday as $key => $val):
			if ($val['holidaydate'] == $datenow):
				$work_day=2;
				
				if ($timein=='' && $timeout=='') {
					$timein="";
					$timeout="";
					$projectid="";
				}			
				
				$normalhour="00:00";
				$strlate="";
				$reoccurrence =$val["reoccurrence"];
				$calculation=$val["calculation"];
				$descr=$val["descr"];
				break;
		   endif;
	   endforeach;
	}
	
	
}//function holiday

function leave($datenow){
	global $datenow; global $empid; global $work_day; global $descr; global $get_date_add; global $work_day;
	global $leaveid; global $intleave; global $arrleave; global $during; global $duringw; global $normalhour;
	global $leaveemp;
						
	// var_dump($arrleave);
	$fnd=@array_search($empid . "^_^" . $datenow, $arrleave);	
	if(!empty($fnd)){
		$normalhour="00:00";
		
		$leaves=@explode("^_^", $leaveemp[$fnd]);
		if ($leaves[2] != 2 && $leaves[2] != 1){
			$leaveid=$leaves[3];
			
			if(empty($leaves[4])) $descr=$leaves[3]." (Leave)";
			else $descr=$leaves[4];
		}else{
			$leaveid="------";
			$descr="";
		}
	}
	
	// echo "2182 Descr =>".$datenow."--".$descr."<br/>";
}//function holiday

function dateadd($jam, $menit, $detik, $bulan, $tanggal, $tahun, $interval, $param, $format, $separator){
	global $get_date_add;	
	
	$t = mktime($jam, $menit, $detik, $bulan, $tanggal, $tahun);
	$get_date = date('d M Y H:i:s', $t);
	
	switch($param){
		case "detik": $param="second"; break;
		case "menit": $param="minute"; break;
		case "jam": $param="hour"; break;
		case "hari": $param="day"; break;
		case "bulan": $param="month"; break;
		case "tahun": $param="year";// H:i:s
	}//end switch
	
	$add_time = strtotime($get_date . ' +' . $interval . ' ' . $param);
	
	switch($format){		
		case "short": $get_date_add = date('Y' . $separator . 'm' . $separator . 'd', $add_time); break;
		case "long": $get_date_add = date('Y' . $separator . 'm' . $separator . 'Y H:i:s', $add_time); break;
	}//end switch
	
	return $get_date_add;
}

function selisih($jam_masuk, $jam_keluar) {  
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$m2=(empty($m))? "00": $m;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($y, $m, $d) = explode(":", $tglmasuk);
	list($h, $i, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$i1=(empty($i))? "00": $i;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $i1, $s1, $m, $d, $y);
		
	list($y, $m, $d) = explode(":", $tglkeluar);
	list($h, $i, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$i2=(empty($i))? "00": $i;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $i2, $s2, $m, $d, $y);
	
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function selisihnormal($jam_masuk, $jam_keluar) {
	global $datenow;
	
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	if($dtAkhir < $dtAwal){//pulang pagi
		$totaljam=date("H:s", (mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir - $dtAwal;	
	}

	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisih1($timeAwal, $timeAkhir){	
   list($h, $m, $s) = explode(":", $timeAwal);  
   $dAwal = mktime($h, $m, $s, "0", "0", "0");  
   
   list($h, $m, $s) = explode(":",$timeAkhir);  
   $dAkhir = mktime($h, $m, $s, "0", "0", "0");  
   
   $dSelisih = $dAkhir - $dAwal;  
   $dJum = ($dSelisih / 60) / 60;  
   if ($dJum < 0) $dJum = 24 - abs($dJum);  
     
   return sprintf("%02d",$dJum);
}

function convertdectotime($data){
	$hours = floor($data);
	$mins = round(($data - $hours) * 60);
	return $hours . ":" . $mins;
}

function date1_diff($start, $end){
        $sdate = strtotime($start);
        $edate = strtotime($end);

        $time = $edate - $sdate;
		
        if($time >= 0 && $time <= 59) {
    	    $timeshift = $time.' seconds ';  // Seconds
        } elseif($time >= 60 && $time <= 3599) {
			$pmin = ($edate - $sdate) / 60; // Minutes + Seconds
			$premin = explode('.', $pmin);               
			$presec = $pmin-$premin[0];
			$sec = $presec * 60;
			$timeshift = $premin[0].' min '.round($sec,0).' sec ';
        } elseif($time >= 3600 && $time <= 86399) {
			$phour = ($edate - $sdate) / 3600; // Hours + Minutes
			$prehour = explode('.', $phour);               
			$premin = $phour - $prehour[0];
			$min = explode('.', $premin * 60);               
			$presec = '0.' . $min[1];
			$sec = $presec * 60;
			$timeshift = $prehour[0]. ' hrs ' . $min[0] . ' min ' . round($sec,0) . ' sec ';
        } elseif($time >= 86400) {
			$pday = ($edate - $sdate) / 86400; // Days + Hours + Minutes
			$preday = explode('.', $pday);
			$phour = $pday-$preday[0];
			$prehour = explode('.', $phour * 24);
			$premin = ($phour * 24) - $prehour[0];
			$min = explode('.', $premin * 60);               
			$presec = '0.' . $min[1];
			$sec = $presec * 60;               
			$timeshift = $preday[0] . ' days ' . $prehour[0] . ' hrs ' . $min[0] . ' min ' . round($sec,0) . ' sec ';
        }
        return $timeshift;
}

function search_group_schedule($groupid, $datet){
	global $arrschedule; global $bolschgroup;
	
	$bolschgroup=0;	
	if ($arrschedule != ''){
		$fnd=array_search($groupid, $arrschedule);
		if ($fnd) $bolschgroup=1;
	}
}
	
function calc_overtime($otid, $realot, $kode_hari){
	global $arrot; global $arrotr;
	
	//dipisahkan antara jam dan menitnya
	list($jam, $menit) = explode(":", $realot);

	//$menit=($menit * 60) / 100;
	$menit=(int)(empty($menit))?"00":$menit;
	
	$jam=(int)((empty($jam))?"00":$jam)*60;	
	$totalot=$jam+$menit;
	// echo "2383 otid ".$otid." ral ".$realot." kodehari ".$kode_hari."<br>";
	if ($kode_hari=='0'){					
		$strsql="SELECT `payotid` FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";			
		// echo $strsql;
		$ex=mysql_query($strsql);
		$adadata=mysql_fetch_array($ex,MYSQLI_ASSOC);
		if ($adadata)
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";
		else
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";	
	}else {
		$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='holiday'";	
	}
	
	$ex=mysql_query($strsql);
	
	while ($data=mysql_fetch_array($ex,MYSQLI_ASSOC)){		
		for ($i=1;$i<=5;$i++){					
			if (($data['h'.$i])>0) {
				for ($t=1;$t<=$data['h'.$i];$t++){
					if(($totalot/60)>=1){						
						$arrot[$i]=$arrot[$i]+60;						
						$totalot=$totalot-60;							
					}else{						
						$arrot[$i]=$arrot[$i]+$totalot;
						$totalot=0;	//															
						if ($totalot<=0){ break;}
					}
				}
			}elseif (($data['h'.$i])=="-1") {												
				$arrot[$i]=$totalot;	
				$totalot=0;						
				if ($totalot<=0){ break;}				
			}
		}//end for		

		//lalu kalikan dengan multiple pengalian
		for ($i=1;$i<=5;$i++){			
			if ($data['h'.$i]<>"0"){ 				
				$arrot[$i]=round(($arrot[$i]/60)*($data['x'.$i]),2);			
			}
		}			
	}//end while	
}//end function

function SumMonthly(){
	global $dataemp; global $dataempresign; global $fieldhist; global $datagroup; global $datashift;
	global $tblhist; global $datareadot; global $datatitle; global $dataempstsid; global $from_date;
	global $fromdate; global $dataot; global $data; global $from_date2; global $groupid; global $mk; 	
	global $arrrawdata; global $shiftgroup; global $titleid; global $datepicker; global $emp_resign; 
	global $strreport; global $from_years; global $from_month; global $datepicker2; global $shiftid;
	global $arrrawdataemptgl; global $empstsid; global $to_month; global $otid; global $arrgroupsch; 
	global $to_years; global $rawdataemp; global $dttglrecord; global $groupid; global $emp_read_ot; 
	global $arrrawdataemp; global $int; global $to_date; global $reader;
	
	$dataemp[$int] = $data['empid'];	
	$datagroup[$int] = $data['groupid'];	//schedule
	$datashift[$int] = $data['shiftid'];	//shift	
	$dataot[$int]= $data['otid'];//overtime ID
	$datareadot[$int]= $data['ovrautoid'];//baca status overtime(no,spl,auto)
	$datatitle[$int]= $data['titleid'];//baca titleid
	$dataempstsid[$int]= $data['empstsid'];//employee status (kontrak,permanen,daily)
	$dataempresign[$int]= $data['resigndate'];//resign status (kontrak,permanen,daily)
	
	if(is_null($dataempresign[$int]) || $dataempresign[$int]=="0000-00-00")
		$dataempresign[$int]="9999-99-99"; 
	else 
		$dataempresign[$int]=$dataempresign[$int]; 
	
	$empid=$dataemp[$int];
	
	$from_date2= $fromdate;	
	
	$datestart=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, 1, $from_years));
	$dateuntil=date("Y-m-d", mktime(0, 0, 0, $from_month + 1, 1, $from_years));
	
	$datestart2=date("Y-m-d", mktime(0, 0, 0, $to_month - 1, 1, $to_years));
	$dateuntil2=date("Y-m-d", mktime(0, 0, 0, $to_month + 1, 1, $to_years));
	
	$arrgroupsch=array();
	$num=0;
	
	if($num == 0){
		$groupid=$data["groupid"];
		$datefr=strtotime($datepicker);
		$datetl=strtotime($datepicker2) + 86400;
		$duration=$datetl - $datefr;
		for($i = $datefr; $i <= $datetl; $i++):
			$arrgroupsch[date("Y-m-d", $i)]=$groupid;
			$i+=86400;
		endfor;
	}
	
	//cari shiftchange berdasarkan data yang diambil dari user tsb
	$dt1=date("Y-m-d", strtotime($from_years."-".$from_month."-".$from_date));
	$dt2=date("Y-m-d", strtotime($to_years."-".$to_month."-".$to_date));
	
	$intshiftchange=0;	
	$sqlR="SELECT `empid`, `datet`, `newshift`, `descr` FROM `tbashfchga` WHERE `empid`='$empid' 
		  AND (datet BETWEEN '$dt1' AND '$dt2')";	
	$RqueryR=mysql_query($sqlR);
	
	
	
	$intshiftchange++;
	$arrshiftchange[$intshiftchange]=array("empid" => $r['empid'], "datet" => $r['datet'], 
										   "newshift" => $r['newshift'], "descr" => $r['descr']);
			
	//load raw data	
	//cek dulu schedule yang hari kemarin ada yang pulang lewat hari	
	list($a, $b, $c)=explode("-", $datepicker);		
	$mk=date('Y-m-d', mktime(0, 0, 0, $b, $a - 1, $c));
	
	//schedule ($mk); //cek schedulenya dulu (antisipasi kalau data yang pulang pagi)			
	if ($shiftid != '')	shift($mk);
	
	$titleid=strtolower($datatitle[$int]);//di set jabatannya
							
	$dt1=date("Y-m-d", strtotime($from_years . "-" . $from_month . "-" . $from_date) - 86400);
	$dt2=date("Y-m-d", strtotime($to_years . "-" . $to_month . "-" . $to_date) + 86400);	
	
	$h=0;
	$j=0;	
	
	$sqlR="SELECT `empid`, `datet`, `time`, `fk`, `nodeid`, `mode` FROM `tbarawdata` WHERE 
			`empid`='$empid' AND (`datet` BETWEEN '$dt1' AND '$dt2') ORDER BY `datet` 
			ASC, `time` ASC";
	$sqlR="SELECT `empid`, `datet`, `time`, `fk`, `nodeid`, `mode` FROM `tbarawdata` WHERE 
			`empid`='$empid' AND (`flag`='') ORDER BY `datet` 
			ASC, `time` ASC";
	
	$RqueryR=mysql_query($sqlR);
	
	while($r=mysql_fetch_array($RqueryR,MYSQLI_ASSOC)){ 
		$h++;
		
		$drv1="dlv-drv,delivery driver";
		$drv2="dlv-hlp,delivery helper";
		
		if (strtolower($datatitle[$int])==$drv1 || strtolower($datatitle[$int])==$drv2){
			if ($r['fk']<>"-1"){
				if ((($reader==1 && $r['mode'] == 4)/*FP*/ || 
				  ($reader==2 && $r['mode'] == 2)/*CD*/ || ($reader==3 && $r['mode'] == 2) /*CD & FP*/|| 
				  ($reader==3 && $r['mode'] == 4)/*CD & FP*/ || ($r['mode'] == 1 || $r['mode'] == 0/*Manual*/))){
					$j++;	
					
					$value=$r['time']."^_^".$r['fk']."^_^".$r['nodeid']."^_^".$r['flag']."^_^".$r['mode'];
					
					$arrrawdata[$r['empid']][$r['datet']][]=array("time" => $r["time"], "fk" => $r['fk'], 
																  "nodeid" => $r['nodeid'], "flag" => '0', 
																  "mode"=>$r['mode']);				
					$arrrawdataemptgl[$r['empid']][$r['datet']][]=1;		
					$arrrawdataemp[$r['empid']][$r['datet']][]=$r['fk'];			
					$rawdataemp[$r['empid']][$r['datet']][]=$value;	
				}
			}
		}else{				
			//antisipasi jika data yang pertama adalah out maka gak diambil
			if (($data['fk']=='31') && ($j=='0')){
			}else{
				if ((($reader==1 && $r['mode'] == 4)/*FP*/ || 
				  ($reader==2 && $r['mode'] == 2)/*CD*/ || ($reader==3 && $r['mode'] == 2) /*CD & FP*/|| 
				  ($reader==3 && $r['mode'] == 4)/*CD & FP*/ || ($r['mode'] == 1 || $r['mode'] == 0/*Manual*/))){
					$j++;	
					
					$combStr=$r['empid']."^_^".$r['datet'];
					$fk=$r['fk'] == "-1"? "0": $r['fk'];
					$value=$r['time']."^_^".$fk."^_^".$r['nodeid']."^_^".$r['flag']."^_^".$r['mode'];
					
					$arrrawdata[$r['empid']][$r['datet']][]=array("time" => $r["time"], "fk" => $r['fk'], 
																  "nodeid" => $r['nodeid'], "flag"=>'0', 
																  "mode" => $r['mode']);
					$arrrawdataemptgl[$r['empid']][$r['datet']][]=1;					
					$arrrawdataemp[$r['empid']][$r['datet']][]=$r['fk'];			
					$rawdataemp[$r['empid']][$r['datet']][]=$value;		
					
				}
			}					
		}
	}	
	
	//================================END Raw Data==========================================================			
	//baru lakukan pemprosesan									
	$empid=$dataemp[$int]; //nomor empid
	$shiftgroup=$datashift[$int]; //nama grup shift	
	$groupid=$datagroup[$int];	//nama grup id schedule
	$otid=$dataot[$int]; //nama group overtime
	$titleid=$datatitle[$int];
	$empstsid=$dataempstsid[$int];//employee status
	$emp_resign=$dataempresign[$int];//tanggal resign
	$emp_read_ot=$datareadot[$int];//baca status overtimenya
}

function insAttd(){
	global $arrQ;
	
	$tdaily="";
	$tmonthly="";
		
	// Template Query daily and monthly 
	$tQD="INSERT INTO `rpt_dailytsa_fix` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, 
		  `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, 
		  `projectid`, `normalhour`, `splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`) VALUES ";
		  
	$tQM="INSERT INTO `tbamonthlytsa_fix` (`username`, `empid`, `datem`, `autom`, `shiftid`, 
		 `leaveid`, `timein`, `timeout`, `datem_out`, `projectid`, `normalhour`, `overtime`, 
		 `remark`, `work_day`,  `latebreak`, `late`, `driving`) VALUES ";
		 
	foreach($arrQ as $idxs => $a){
		$daily="";
		$monthly="";
		
		if(is_array($arrQ[$idxs])){
			foreach($arrQ[$idxs] as $idx => $b){
				$QD=$arrQ[$idxs][$idx]["daily"];
				$QM=$arrQ[$idxs][$idx]["monthly"];
				if($daily != "") $daily.=", ";
				$daily.=$QD;
				
				if($monthly != "") $monthly.=", ";
				$monthly.=$QM;
				
			} // foreach $arrQ[$idxs]
		} // is_array($arrQ[$idxs])
		
		if($daily != ""){
			$query=$tQD . $daily;
			// echo $query."<br/>";
			$mysql=mysql_query($query);			
		} // $daily != ""
		
		if($monthly != ""){
			$query=$tQM . $monthly;	
			// echo $query."<br/>";
			$mysql=mysql_query($query);	
		} // $monthly != ""
	} // foreach $arrQ	
}


function read_ramadhan($tglskr){
	global $datenow; global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
	global $cutbreak_rmd; global $shift_rmd; global $fromdate_rmd;global $enddate_rmd;	
	
	
	$bolramadhan='0';
	$cutin_rmd='0';
	$str="SELECT * FROM `tbtramadhana` where fromdate<='$tglskr' and enddate>='$tglskr'";
	
	$mys=mysql_query($str);
	$rd=mysql_fetch_array($mys,MYSQLI_ASSOC);
	if ($rd){
		$bolramadhan='1';
		$fromdate_rmd=$rd['fromdate'];
		$enddate_rmd=$rd['enddate'];
		$cutin_rmd=$rd['cutin'];
		$cutout_rmd=$rd['cutout'];
		$cutbreak_rmd=$rd['cutbreak'];
		$shift_rmd=$rd['shift'];
		//echo "awal puasa ".$rd['fromdate']." ahir ".$rd['enddate']."====> ".$datenow."<br>";
	}
	
}
