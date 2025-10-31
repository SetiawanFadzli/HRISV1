<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	// echo "9 =>".$companyid."<br/>";
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q,MYSQLI_ASSOC)){
		$tarremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){		
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];	
		// $category=$_GET["category"];
		// $category=$_POST['category'];
		
		$SQ="select * from `tbempinfa` WHERE `empid`='$empid'";
		$QQ=sql_query($SQ);
		$DQ=sql_fetch_array($QQ,1);
		
		$category=$DQ['empcatid'];
		
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_POST["empid"];
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$category=$_POST['category'];
		$empstsid=$_POST['empstsid'];
		$process=$_POST['process'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$selectopt=$_POST["selectopt"];	
		
		$cc='';
		// echo "44 =>".$category."<br/>";
		if (isset($_POST['cutoff'])){//echo "44 =>MASUK SINI";
			$cc=$_POST['cutoff'];
		}
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$datepicker=getMyCookies("datefrpay");
		$datepicker2=getMyCookies("datetlpay");
		
		$from_month=substr($datepicker2, 5, 2);
		$from_years=substr($datepicker2, 0, 4);
		
		clearCookies();
	}
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql,MYSQLI_ASSOC);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if ($_POST["view_PDF"]){
		$periode=$_POST['periode'];
		if($process==2){
			echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayslipthrarecaprpt.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc'</script>";			
		}elseif($process==3){
			echo "belum tersedia";die;
			//echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayslipbonusarpt.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$procss'</script>";
		}elseif($process==1){
			echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayslipgajiarecaprpt.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc'</script>";
		}elseif($process==4){
			if ($process == "4" && $category == "1,Staff") {
				echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayrekap_ovt_staff.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc&selectopt=$selectopt'</script>";
			}else{
				echo "belum tersedia";die;
				//echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayslipgajiarpt_ovt.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc'</script>";
			}
		}
		
		// ECHO "72 =>";exit;
		
		$empid=str_replace("*","",$_POST["empid"]);
		
		$divid=str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$regionid=$_POST['regionid'];
		$filterid=$_POST['filterid'];
		
		// echo "masuk sini";
		
		GetCuttOFF($from_years,intval($from_month),'1',$category,'noidx');
		$datepicker=$cut1;
		$datepicker2=$cut2;
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);	
		setMyCookies("datefrpay", $datepicker);		
		setMyCookies("datetlpay", $datepicker2);
		setMyCookies("periodepay", $datepicker . " to ". $datepicker2);	
		
		
		
		add_Tables();
		
		$db="`rptrekap_".$keico_username."`";
		
		$_SESSION["arrCom"]=$arrCom;
		$_SESSION["arrComponent"]=$arrComponent;
		
		$LOANNAME=array("");
		$query="SELECT * FROM `tbpayloanlsta`";
		$mysql=sql_query($query);
		$i=0;
		
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$i++;
			$LOANNAME[$i]=$r["loantype"];
		}
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){
			$SQL_PARAMETER_WHERE.=" AND b.`empid`='$empid'";
		}
		
		// echo "div ".$divid." dept ".$deptid."<br>";
		if(!empty($divid)){
			$SQL_PARAMETER_WHERE.=" AND b.`divisionid`='$divid'";
		}
		
		if(!empty($deptid)){
			$SQL_PARAMETER_WHERE.=" AND b.`deptid`='$deptid'";
		}
		
		if(!empty($titleid)){
			$SQL_PARAMETER_WHERE.=" AND b.`titleid`='$titleid'";
		}
		
		if($regionid!='*' && $regionid!=''){
			$SQL_PARAMETER_WHERE.=" AND b.`region`='$regionid'";
		}
		
		$SQL_PARAMETER_WHERE.=" AND b.`companyid`='$companyid'";
		
		$n=0;		
		
		
		
		$query="SELECT a.*, b.`positionid`,`b`.`empgrade`,`b`.`region` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
				(a.`datefr` = '$datepicker' AND a.`datetl` = '$datepicker2') AND `processpay` = 'sly'" . $SQL_PARAMETER_WHERE 
				. "ORDER BY a.`name` ASC, a.`datefr` ASC, b.`deptid` ASC";
		// echo $query."<br>";exit;	
		$sql=sql_query($query);	
		$datajson='';
		$totalemp=0;
		$totalbs=0;
		$totaltrs=0;
		$totalcar=0;
		$totalcom=0;
		$totaloth=0;
		$totalthp=0;
		
		
		while($r=sql_fetch_array($sql,MYSQLI_ASSOC)){
			$totalemp++;
			$position=$r['positionid'];
			
			list($kodep,$namap)=explode(",",$position);
			list($koded,$namad)=explode(",",$r['deptid']);
			list($a, $marital)=@explode(",", $r['maritalsts']);			
			
			$SQL="insert into $db (`Datefr`, `Datetl`, `Emp_ID`, `Name`, `Department`, `Position`, `Marital_Status`, `ProcessPay`, ";
				  
			$INSERT="'" . $r['datefr'] . "', '" . $r['datetl'] . "', '" . $r['empid'] . "', '" . $r['name'] . "', '" . $r['deptid'] . 
					"', '$position', '$marital', '" . $r['processpay'] . "', ";		
						
			$ttlreimburse=0;
			$ttlloan=0;
			$parr="";
			
			$datajson.='{"empid":"'.$r['empid'].'","nama":"'.$r['name'].'","region":"'.$r['region'].'","position":"'.$namap.'","grade":"'.$r['empgrade'].'","dept":"'.$namad.'",';
			
			for($i=1; $i <= 50; $i++){
				$value[$i]=decrypt(0);
				
				if(trim($r['desc' . $i]) != ""){
					$parr=substr(strtolower($r["pnarr"]), $i, 1);
					if($parr == "t") $loop=2; else $loop=1;
					
					$desc="";
					for($j=1; $j <= $loop; $j++){ 
						if($loop == 2){
							if($j == 1) $desc=$r['desc' . $i] . " (+)"; else $desc=$r['desc' . $i] . " (-)";
						} else {
							if($parr == "+") $desc=$r['desc' . $i] . " (+)";
							if($parr == "-") $desc=$r['desc' . $i] . " (-)";
						}
						
						if($desc != ""){
						
							$find=array_search($desc, $arrComponent);
							if($find > 0){								
								$SQL.="`" . $arrCom[$find] . "`, ";
								$INSERT.="'" . $r['amount'.$i] . "', ";
								
								
								if ($i<=5){	
									if ($i==1){
										$datajson.='"Salary":"'.number_format(decrypt($r['amount'.$i]), 0, '.', ',').'"';
										$totalbs+=decrypt($r['amount'.$i]);
									}else{
										$datajson.='"'.$r['desc' . $i].'":"'.number_format(decrypt($r['amount'.$i]), 0, '.', ',').'"';
										switch ($i){
											case "2":
												$totaltrs+=decrypt($r['amount'.$i]);
												break;		
											case "3":
												$totalcar+=decrypt($r['amount'.$i]);
												break;		
											case "4":
												$totalcom+=decrypt($r['amount'.$i]);
												break;
											case "5";
												$totaloth+=decrypt($r['amount'.$i]);
												break;
										}
									}
									
									if ($i<=5){
										$datajson.=",";									
									}
									
								}
								if(stristr(strtolower($desc), "reimburse") != ""){
									$ttlreimburse+=floatval(decrypt($r['amount'.$i]));
								}
								
								$find=array_search($desc, $LOANNAME);
								if($find > 0) $ttlloan+=floatval(decrypt($r['amount'.$i]));
							}
						}
					}
				}
			}						
			$datajson.='"thp":"'.number_format(decrypt($r['bankamount']), 0, '.', ',').'",';
			$datajson.='"thpt":"'.number_format(decrypt($r['bankamount']), 0, '.', ',').'"},';
			$totalthp+=decrypt($r['bankamount']);
			
			$ttlreimburse=encrypt($ttlreimburse);	
			$ttlloan=encrypt($ttlloan);			
			$deduction=floatval(decrypt($r['deducatx']));
			$deduction=encrypt($deduction);
			
			$INSERT.="'". $ttlreimburse ."', '". $ttlloan ."', '" . $deduction . "', '" . $r['netto'] . "', '" . $arrmn . "')";
			$SQL.="`Total_Reimburse`, `Total_Loan`, `Total_Deduction`, `Net_Salary`, `pnarr`) VALUES (" . $INSERT;
			
			sql_query($SQL);
		}
		
		
		list($a,$b)=explode("/",$_SERVER["PHP_SELF"]);
		$file = $_SERVER['DOCUMENT_ROOT']."/".$b.'/report/payroll/datagrid_data.json';
		
		echo "<script language=\"javascript\">window.location='".$uri."?menu=pdf_rekaplipmbss.php&month=$from_month&thn=$from_years&region=$regionid'</script>";
		
		exit;
	}
	
	if ($_POST['view_excel']){
		$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$companyid=$_POST['companyid'];
		$process=$_POST['process'];
		
		
		$cc='';
		if (isset($_POST['cutoff'])){
			$cc=$_POST['cutoff'];
		}
		//echo "masuk sini ".$process;exit;
		// setMyCookies("empid", $empid);
		// setMyCookies("from_month", $from_month);
		// setMyCookies("from_years", $from_years);
		// setMyCookies("category", $category);
		// setMyCookies("deptid", $deptid);
		// setMyCookies("titleid", $titleid);
		// setMyCookies("companyid", $companyid);
		// setMyCookies("process", $process);
		// setMyCookies("cc", $cc);
		if($process==1){
			include "export/rekapslip.php";
		}else if($process==2){
			// echo "masuk sini";
			// exit;
			include "export/rekapslip_thr.php";
		}else if($process==4){
			//echo "<script language=\"javascript\">window.location='".$uri."?menu=rptpayrekap_ovt_staff.php&empid=$empid&deptid=$deptid&titleid=$titleid&companyid=$companyid&category=$category&periode=$periode&process=$process&from_month=$from_month&from_years=$from_years&grpreport=$grpreport&grp=$grp&cc=$cc&selectopt=$selectopt'</script>";
			include "export/rekap_ovt_staff.php";
		}	
	}
	
	if ($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);
		
		$divid=str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$regionid=$_POST['regionid'];
		$filterid=$_POST['filterid'];
		
		
		GetCuttOFF($from_years,intval($from_month),'1',$cc,'noidx');
		$datepicker=$cut1;
		$datepicker2=$cut2;
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);	
		setMyCookies("datefrpay", $datepicker);		
		setMyCookies("datetlpay", $datepicker2);
		setMyCookies("periodepay", $datepicker . " to ". $datepicker2);	
		
		add_Tables();
		
		$db="`rptrekap_".$keico_username."`";
		
		$_SESSION["arrCom"]=$arrCom;
		$_SESSION["arrComponent"]=$arrComponent;
		
		$LOANNAME=array("");
		$query="SELECT * FROM `tbpayloanlsta`";
		$mysql=sql_query($query);
		$i=0;
		while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
			$i++;
			$LOANNAME[$i]=$r["loantype"];
		}
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){
			$SQL_PARAMETER_WHERE.=" AND b.`empid`='$empid'";
		}
		
		// echo "div ".$divid." dept ".$deptid."<br>";
		if(!empty($divid)){
			$SQL_PARAMETER_WHERE.=" AND b.`divisionid`='$divid'";
		}
		
		if(!empty($deptid)){
			$SQL_PARAMETER_WHERE.=" AND b.`deptid`='$deptid'";
		}
		
		if(!empty($titleid)){
			$SQL_PARAMETER_WHERE.=" AND b.`titleid`='$titleid'";
		}
		
		if($regionid!='*' && $regionid!=''){
			$SQL_PARAMETER_WHERE.=" AND b.`region`='$regionid'";
		}
		
		$SQL_PARAMETER_WHERE.=" AND b.`companyid`='$companyid'";
		
		$n=0;		
		
		$query="SELECT a.*, b.`positionid`,`b`.`empgrade`,`b`.`region` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
				(a.`datefr` = '$datepicker' AND a.`datetl` = '$datepicker2') AND `processpay` = 'sly'" . $SQL_PARAMETER_WHERE 
				. "ORDER BY a.`name` ASC, a.`datefr` ASC, b.`deptid` ASC";
		 echo $query."<br>";exit;	
		$sql=sql_query($query);	
		$datajson='';
		$totalemp=0;
		$totalbs=0;
		$totaltrs=0;
		$totalcar=0;
		$totalcom=0;
		$totaloth=0;
		$totalthp=0;
		while($r=sql_fetch_array($sql,MYSQLI_ASSOC)){
			$totalemp++;
			$position=$r['positionid'];
			list($kodep,$namap)=explode(",",$position);
			list($koded,$namad)=explode(",",$r['deptid']);
			list($a, $marital)=@explode(",", $r['maritalsts']);			
			
			$SQL="insert into $db (`Datefr`, `Datetl`, `Emp_ID`, `Name`, `Department`, `Position`, `Marital_Status`, `ProcessPay`, ";
				  
			$INSERT="'" . $r['datefr'] . "', '" . $r['datetl'] . "', '" . $r['empid'] . "', '" . $r['name'] . "', '" . $r['deptid'] . 
					"', '$position', '$marital', '" . $r['processpay'] . "', ";		
						
			$ttlreimburse=0;
			$ttlloan=0;
			$parr="";
			
			$datajson.='{"empid":"'.$r['empid'].'","nama":"'.$r['name'].'","region":"'.$r['region'].'","position":"'.$namap.'","grade":"'.$r['empgrade'].'","dept":"'.$namad.'",';
			for($i=1; $i <= 50; $i++){
				$value[$i]=decrypt(0);
				
				if(trim($r['desc' . $i]) != ""){
					$parr=substr(strtolower($r["pnarr"]), $i, 1);
					if($parr == "t") $loop=2; else $loop=1;
					
					$desc="";
					for($j=1; $j <= $loop; $j++){ 
						if($loop == 2){
							if($j == 1) $desc=$r['desc' . $i] . " (+)"; else $desc=$r['desc' . $i] . " (-)";
						} else {
							if($parr == "+") $desc=$r['desc' . $i] . " (+)";
							if($parr == "-") $desc=$r['desc' . $i] . " (-)";
						}
						
						if($desc != ""){
							$find=array_search($desc, $arrComponent);
							if($find > 0){
								$SQL.="`" . $arrCom[$find] . "`, ";
								$INSERT.="'" . $r['amount'.$i] . "', ";
								
								
								if ($i<=5){	
									if ($i==1){
										$datajson.='"Salary":"'.number_format(decrypt($r['amount'.$i]), 0, '.', ',').'"';
										$totalbs+=decrypt($r['amount'.$i]);
									}else{
										$datajson.='"'.$r['desc' . $i].'":"'.number_format(decrypt($r['amount'.$i]), 0, '.', ',').'"';
										switch ($i){
											case "2":
												$totaltrs+=decrypt($r['amount'.$i]);
												break;		
											case "3":
												$totalcar+=decrypt($r['amount'.$i]);
												break;		
											case "4":
												$totalcom+=decrypt($r['amount'.$i]);
												break;
											case "5";
												$totaloth+=decrypt($r['amount'.$i]);
												break;
										}
									}
									
									if ($i<=5){
										$datajson.=",";									
									}
									
								}
								if(stristr(strtolower($desc), "reimburse") != ""){
									$ttlreimburse+=floatval(decrypt($r['amount'.$i]));
								}
								
								$find=array_search($desc, $LOANNAME);
								if($find > 0) $ttlloan+=floatval(decrypt($r['amount'.$i]));
							}
						}
					}
				}
			}						
			$datajson.='"thp":"'.number_format(decrypt($r['bankamount']), 0, '.', ',').'",';
			$datajson.='"thpt":"'.number_format(decrypt($r['bankamount']), 0, '.', ',').'"},';
			$totalthp+=decrypt($r['bankamount']);
			
			$ttlreimburse=encrypt($ttlreimburse);	
			$ttlloan=encrypt($ttlloan);			
			$deduction=floatval(decrypt($r['deducatx']));
			$deduction=encrypt($deduction);
			
			$INSERT.="'". $ttlreimburse ."', '". $ttlloan ."', '" . $deduction . "', '" . $r['netto'] . "', '" . $arrmn . "')";
			$SQL.="`Total_Reimburse`, `Total_Loan`, `Total_Deduction`, `Net_Salary`, `pnarr`) VALUES (" . $INSERT;
			
			sql_query($SQL);
		}
		
		
		$datajson1=substr($datajson,0,strlen($datajson)-1);
		$showjson='{"total":"'.$totalemp.'","rows":['.$datajson1.'],"footer":[';	
		$showjson.='{"Salary":"'.number_format($totalbs, 0, '.', ',').'","Transport  Allowance":"'.number_format($totaltrs, 0, '.', ',').'",
		"Car Allowance":"'.number_format($totalcar, 0, '.', ',').'","Communication Allowance":"'.number_format($totalcom, 0, '.', ',').'",
		"Others Allowance":"'.number_format($totaloth, 0, '.', ',').'","thp":"'.number_format($totalthp, 0, '.', ',').'",
		"thpt":"'.number_format($totalthp, 0, '.', ',').'","dept":"Total:"}]}';
		
		// echo $showjson;exit;
		
		/*$rootPath = $_SERVER['DOCUMENT_ROOT'];
$thisPath = dirname($_SERVER['PHP_SELF']);
$onlyPath = str_replace($rootPath, '', $thisPath);*/

		
		list($a,$b)=explode("/",$_SERVER["PHP_SELF"]);
		$file = $_SERVER['DOCUMENT_ROOT']."/".$b.'/report/payroll/datagrid_data.json';
		// echo $file;exit;
		// if(!is_file($file)){	
			// echo "masuklah";exit;
			file_put_contents($file, $showjson);     // Save our content to the file.
		// }
		
		if (strtolower($filterid)=='mbss'){
			header("location:".$uri."?menu=rptpayrekapsliparpt_mbss.php?month=$from_month&thn=$from_years&region=$regionid");
		}else{
			header("location:".$uri."?menu=rptpayrekapsliparpt.php");
		}
		
		exit;
	}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$datepicker="";$datepicker2="";
		
		clearCookies();
	}
	
	function add_Tables(){
		global $keico_username;
		global $arrmn;
		global $arrComponent;
		global $arrCom;
		global $arrRpl;
		global $arrBgt;
		global $arrLoan;
		global $arrLoan2;
		global $datepicker;
		global $datepicker2;
		
		$db="`rptrekap_".$keico_username."`";
		
		$query="DROP TABLE $db";
		
		sql_query($query);
		
		$n=0; $x=0; $y=0; $j=0;
		$arrComponent=array();
		$parr=array();
		$pnarr="";
		$query="SELECT * FROM `tbpayprocessa` WHERE `datefr` = '$datepicker' AND `datetl` = '$datepicker2' AND `processpay` = 'sly'";
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql,MYSQLI_ASSOC)){
			$n++;
			$parr[$n]=$r['pnarr'];
			$arrPlus=array();
			$arrMin=array();
			
			for($i = 1; $i <= 50; $i++){	
				if($r['desc' . $i] != ""){		
					$pn=substr(strtolower($parr[$n]), $i, 1);
					
					if($pn == "+"){
						$x++;
						$arrPlus[$x]= $r['desc'.$i] . " (+)";
					} else if($pn == "-"){
						$y++;
						$arrMin[$y]= $r['desc'.$i] . " (-)";
					} else if($pn == "t"){
						$x++; $y++;
						$arrPlus[$x]= $r['desc'.$i] . " (+)";
						$arrMin[$y]= $r['desc'.$i] . " (-)";
					}
				}
			}	
			
			for($i=1; $i <= count($arrPlus); $i++){		
				if($arrMin[$i] != ""){	
					$find=array_search($arrPlus[$i], $arrComponent);
					if($find == 0){
						$j++;
						$arrComponent[$j]=$arrPlus[$i];
						$pnarr.="+";
					}
				}
			}
			
			for($i=1; $i <= count($arrMin); $i++){	
				if($arrMin[$i] != ""){	
					$find=array_search($arrMin[$i], $arrComponent);
					if($find == 0){
						$j++;
						$arrComponent[$j]=$arrMin[$i];
						$pnarr.="-";
					}
				}
			}	
		}
		
		$arrmn="111111111" . $pnarr;
		$arrCom=array();
		$fields="";
		for($i=1; $i <= count($arrComponent); $i++){
			if($arrComponent[$i] != ""){
				$COMPONENT=$arrComponent[$i];
				
				$COMPONENT=str_replace(" ", "_", $COMPONENT);
				$COMPONENT=str_replace("[", "-kr", $COMPONENT);
				$COMPONENT=str_replace("]", "kr-", $COMPONENT);
				$COMPONENT=str_replace("%", "-pr", $COMPONENT);
				$COMPONENT=str_replace("/", "-or", $COMPONENT);
				
				$arrCom[$i]=$COMPONENT;
				
				
				
				$fields.="`".$COMPONENT."` VARCHAR(35) NULL, ";
			}
		}
		
		$n=0;		
		
		$query="CREATE TABLE $db(`Emp_ID` VARCHAR(15) NULL, `Name` VARCHAR(75) NULL, `Department` VARCHAR(50) 
				NULL, `Position` VARCHAR(50) NULL, `Marital_Status` VARCHAR(5) NULL, `pnarr` VARCHAR(50) NULL, 
				`ProcessPay` VARCHAR(3) NULL,`Datefr` VARCHAR(15), `Datetl` VARCHAR(15), " . $fields . 
				"`Total_Reimburse` VARCHAR(35) NULL, `Total_Loan` VARCHAR(35) NULL, `Total_Deduction` VARCHAR(35) 
				NULL, `Net_Salary` VARCHAR(35) NULL)";
		sql_query($query);
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
  	// Pendefinisian tgl	
  	if(empty($from_month))$from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	// Akhir Pendefinisian tgl
	
	function clearCookies(){
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");	
		clearMyCookies("datefrpay");		
		clearMyCookies("datetlpay");
		clearMyCookies("periodepay");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	// echo "586 =>".print_r($ArrComp)."<br/>";
	
	if (!empty($companyids)){$companyid=$companyids;}
	// echo "587 =>".$companyid."<br/>";
	
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link type="text/css" media="screen" rel="stylesheet" href="common/style/bootstrap.min.css">
<script type="text/javascript" src="js/jquery351.min.js"></script>
<script type="text/javascript" src="js/bootstrap341.min.js"></script>

<title>Payroll -> Process Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}

	//            tabel lookup employee
	$(function () {	
		$('#lookup').DataTable({			
			"order": [[ 1, "asc" ], [2, "asc" ]]
			}
		);
	});

	

	//lookup
	$(document).on('click', '.pilih', function (e) {
		document.getElementById("empid").value = $(this).attr('data-empid');	
		document.getElementById("name").value=$(this).attr('nama');
		//document.getElementById("divisionid").value=$(this).attr('divid');
		document.getElementById("deptid").value=$(this).attr('dept');

		document.getElementById("titleid").value=$(this).attr('postid');
		document.getElementById("category").value=$(this).attr('empcatid');
		$('#myModal').modal('hide');
	});

</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Salary Recapitulation Detail Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayrekapslipa.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
       <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" id="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' style="background:#FFF" value="<?php echo $empid; ?>" readonly>
		<!--<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">-->
		<button type="button" class="btn btn-info btn-small" data-toggle="modal" data-target="#myModal">...</button>

        <?php
			}else{
		?>
        <input name="empid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" id="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
	  <tr>
      	<td height="27" scope="row"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="companyid" id="companyid" value="<?php echo $company;?>" readonly="readonly" size="34"/>
			<?php
				}else{
					
				
					
					
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
				  <?php 
					echo $companyid;
					$comp= explode(",",$companyid);
					$i=0;
					
					if (!empty($companyid)){
						$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
					}else{
						$sqlquery="SELECT * FROM `tbtcompanya`";
						?><option value="" >*</option><?php
					}
					
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
						$compName=$data['companyname'];
						$companys=$data['companyid'].','.$data['companyname'];
						// $find=array_search($compName,$ArrComp);
						// if($find){
							$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
							echo "<option value='$companys' $ya> $compName</option>";
						// }
					}
				?>
				</select>
			<?php
				}
			?>
		</td></tr> 
<!--	<tr>
        <td height="27"><strong>Division</strong></td>
        <td>
			<?php
				// if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="divisionid" id="divisionid" value="<?php echo $tarremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
			<?php
				// }else{
			?>
					<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
					<option value="">*</option>
					<?php 
						// $sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
						// $Rquery=sql_query($sqlquery);
						// while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
							// $divName=$data['divisionname'];
							// $divs=$data['divisionid'].','.$data['divisionname'];
							// $ketemu=array_search($divName,$ArrDiv);
							// if($ketemu){
								// $ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
								// echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
							// }
						// } 
					?>
					</select>
			<?php
				// }
			?>
        </td>
      </tr>	  -->
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="deptid" id="deptid" value="<?php  echo $tarremp[$empid]['deptid'];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
        <select name="deptid" id="deptid"> <!-- onChange="frmPayroll.submit();">-->
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` ORDER BY `deptname` ASC";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="titleid" id="titleid" value="<?php echo $tarremp[$empid]['positionid'];?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			
			//$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea`  ORDER BY `titlename` ASC";
			$sqlquery = "SELECT * FROM `tbtpositiona` ORDER BY `positionid` ASC";
			$Rquery=sql_query($sqlquery);
			while ($data = sql_fetch_array($Rquery, MYSQLI_ASSOC)) {
				$key = $data['positionid'] . ',' . $data['descr'];
				$ya = (strtolower($key) == strtolower($titleid)) ? " selected" : "";
				echo "<option value='$key'{$ya}>$key</option>";
			}
		?>
            </select>
			<?php
				}
			?>
          </td>
      </tr>
	  <tr>
			<td height="27" scope="row"><strong>Process</strong></td>
			<td>
				<select class="textbox" name="process" onChange="frmPayroll.submit();">
					  <?php
					$processes=array(1 => "Salary Slip","THR","Bonus","Overtime");
					for ($i=1;$i<=4;$i++){
						$ya=($process==$i)?"selected":"";
						echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
					}
				  ?>
				</select class="textbox">
			</td>
		</tr>

		<tr>
			<td width="123" height="27" scope="row"><strong>Category</strong></td>
			<td width="713">
				<select name="category" id="category" onChange="frmPayroll.submit();"><!--onChange="changePeriode();">-->
					<option value="">==Select One==</option>
					<?php	
					if ($process == "4") {
						$arrcat=array(1 => "1,Staff");
					}else{
						$arrcat=array(1 => "1,Staff", "2,Operator", "3,Harian Lepas");
					}
					for ($i=1; $i <= count($arrcat); $i++){								
						$categoryid=$arrcat[$i];
						$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
						echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
					}
					?>
				</select>
				<span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
			</td>
		</tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month" onChange="frmPayroll.submit();">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
        </select class="textbox">
        </td>
      </tr>
	  
		
	  
		
		
		
		<tr>
			<td height="27" scope="row"><strong>Cut OFF</strong></td>
			<td>
			<?php
			// echo "SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years'";
			?>
			<select class="textbox" name="cutoff">
			  <?php
			  
				$qq="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `process`='$process' and `month_periode`='$from_month' and `year_periode`='$from_years' order by datetl";
				$RCek=sql_query($qq);
				while($datac=sql_fetch_array($RCek,MYSQLI_ASSOC)){
					$idx=$datac['idx_data'];
					$cc=date('d-M-Y',strtotime($datac['datefr']))." to ".date('d-M-Y',strtotime($datac['datetl']));
					$ya=($cutoff==$idx)?"selected":"";
					echo "<option value=\"$idx\" $ya> ".$cc."</option>";
				}
		  ?>
			</select class="textbox">         
		  </tr>
	  
	  
      
	  	<?php
	   	if ($process == "4" && $category == "1,Staff") {?>
				<tr class="show-row">
				<td height="27" scope="row"><strong>Select This</strong></td>
				<td><select class="textbox" name="selectopt">
					<?php
					$processese = array(1 => "Insentif", "Meal & Transport","Shift");
					for ($i = 1; $i <= 3; $i++) {
						$ya = ($selectopt == $i) ? "selected" : "";
						echo "<option value=\"$i\" $ya> " . $processese[$i] . "</option>";
					}
					?>
				</select class="textbox"> </td>
			</tr>
	<?php } ?>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <!--<input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return showWait();" />-->
		<input type="submit" name="view_excel" id="view_excel" class="button_add" value="View Report Excel" />        
		<input type="submit" name="view_PDF" id="view" class="button_add" value="View Report PDF" onClick="return showWait();" />
		<input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>

  
</div>


<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    		<div class="modal-dialog" style="width:800px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Look UP Employee</h4>
					</div>

					<div class="modal-body">
						<table id="lookup" class="table table-bordered table-hover">
							<thead>
								<tr>
									<th>Empid</th>
									<th>Fullname</th>									
									<th>Department</th>
									<th>Position</th>
									<th>Category</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;		
								$query=setQueryPayroll($keico_username);							
								$sql = sql_query ($query);
								while($key = sql_fetch_array($sql,MYSQLI_ASSOC)){?>
									<tr class="pilih" data-empid="<?php echo $key['empid']; ?>" nama="<?php echo $key['fullname']; ?>" divid="<?php echo $key['divisionid']; ?>"
									dept="<?php echo $key['deptid']; ?>" postid="<?php echo $key['positionid']; ?>" empcatid="<?php echo $key['empcatid']; ?>">
										<td><?php echo $key['empid']; ?></td>
										<td><?php echo strtoupper($key['fullname']); ?></td>										
										<td><?php 
											$dept=explode(",",$key['deptid']);
											echo $dept[1]; ?>
										</td>

										<td><?php 
											$post=explode(",",$key['positionid']);
											echo $post[1]; ?>
										</td>
										
										<td><?php 
											$empc=explode(",",$key['empcatid']);
											echo $empc[1]; ?>
										</td>			
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>  
					</div>


					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				  </div>
			</div>
		</div>
		<!--- end modal -->


<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div><br /><br /><br /><br /><br />
</body>
</html>
