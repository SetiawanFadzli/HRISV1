
<?php

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_terbilang.php";
	include "function_file/function_history.php";
	
	getSystem();
	
	if(!isset($_SESSION['token'])){		
		$_SESSION['token']=encrypt(date('YmdHis'));
	}

	global $label; global $field;
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistsalarya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Log Salary Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php"); exit;}  	
	
	$empid = getMyCookies("empidcookies");
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
			  </script>";
		exit;
	}

	$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	if($r){
		$vslry=$r['viewsalary'];
	}else{
		$vslry="u";
	}
	
	
	
	$t=date("Y") - 3;
	$s="select * from `tbempprssalarya` where ";
	
	for($i=1; $i <= 5; $i++){
		$t++;
		$WHERE="empid='$empid' AND LEFT(`date`, 4)='$t' ORDER BY `date` DESC";
		$q=sql_query($s.$WHERE);
		$d=sql_fetch_array($q, MYSQLI_ASSOC);
		$samount[$t]=floatval(decrypt($d['salarynew']));
		
		$S2="SELECT * FROM `tbpaygradea` WHERE `gradeid`='".$d['gradeid']."'";
		$Q2=sql_query($S2);
		$D2=sql_fetch_array($Q2,1);
		
		// $samount[$t]=$D2['gradename'];
		$sdtreal[$t]=$d['date'];		
		$sdtnum[$t]=sql_num_rows($q);
		
		if($sdtreal[$t] == "" || $sdtreal[$t] == "0000-00-00"){
			if($t==substr(date("Y"), 0, 4)) 
				$sdtreal[$t]=date("Y-m-d");
			else
				$sdtreal[$t]=$t . "-01-01";
		}
	}

	if(!isset($_POST['save'])){
		$_POST['save']="";
	}
	
	if(!isset($_GET["action"])){
		$_GET["action"]="";
	}
	

	if ($_POST['save'] || strtolower($_GET["action"]) == "change"){
		if(!isset($_POST["salary"])){		
			$_POST['salary']="";
		}
		if(!isset($_POST["maritalcid"])){		
			$_POST['maritalcid']="";
		}
		if(!isset($_POST["mealid"])){		
			$_POST['mealid']="";
		}
		if(!isset($_POST["vehicle"])){		
			$_POST['vehicle']="";
		}
		if(!isset($_POST["leaveDateallw"])){		
			$_POST['leaveDateallw']="";
		}
		if(!isset($_POST["job"])){		
			$_POST['job']="";
		}
		if(!isset($_POST["houseallw"])){		
			$_POST['houseallw']="";
		}
		if(!isset($_POST["attdid"])){		
			$_POST['attdid']="";
		}
		if(!isset($_POST["paybonusid"])){		
			$_POST['paybonusid']="";
		}
		if(!isset($_POST["paymedicalid"])){		
			$_POST['paymedicalid']="";
		}
		if(!isset($_POST["payhostpitalid"])){		
			$_POST['payhostpitalid']="";
		}
		if(!isset($_POST["payloanid"])){		
			$_POST['payloanid']="";
		}
		if(!isset($_POST["gradeid"])){		
			$_POST['gradeid']="";
		}
		if(!isset($_POST["typesalary"])){		
			$_POST['typesalary']="";
		}
		if(!isset($_POST["attallow"])){		
			$_POST['attallow']="";
		}
		if(!isset($_POST["service"])){		
			$_POST['service']="";
		}
		if(!isset($_POST["additional"])){		
			$_POST['additional']="";
		}
		if(!isset($_POST["sppd"])){		
			$_POST['sppd']="";
		}
		
		if(!isset($_POST["mealalw"])){		
			$_POST['mealalw']="";
		}
		
		if(!isset($_POST["prodallw"])){		
			$_POST['prodallw']="";
		}
		if(!isset($_POST["attallw"])){		
			$_POST['attallw']="";
		}
		if(!isset($_POST["transallw"])){		
			$_POST['transallw']="";
		}
		if(!isset($_POST["unionded"])){		
			$_POST['unionded']="";
		}
		
		for($i=1;$i<=5;$i++){
			if(!isset($_POST["lunchid"][$i])){		
				$_POST['lunchid'][$i]="";
			}
			if(!isset($_POST["mealdt"][$i])){		
				$_POST['mealdt'][$i]="";
			}
			if(!isset($_POST["transid"][$i])){		
				$_POST['transid'][$i]="";
			}
			if(!isset($_POST["transdt"][$i])){		
				$_POST['transdt'][$i]="";
			}
		}

		$empid=$_POST['empid'];
		$nik=$_POST['nik'];
		$name=$_POST['name'];
		$salary=$_POST['salary'];
		$taxid=$_POST['taxid'];
		$jamsostek=$_POST['jamsostek'];
		$maritalcid=$_POST['maritalcid'];
		$paygrpid=$_POST['paygrpid'];
		$astekcalc=$_POST['astekcalc'];
		$taxmethodid=$_POST['taxmethodid'];
		
		// $transportid=$_POST['transportid'];
		$mealid=$_POST['mealid'];
		$attdid=$_POST['attdid'];
		$vehicle=$_POST['vehicle'];
		$leaveDateallw=$_POST['leaveDateallw'];
		$job=$_POST['job'];
		// $commun=$_POST['commun'];
		$houseallw=$_POST['houseallw'];
		$mealdeducts[1]=array("meal" => $_POST['lunchid'][1], "periode" => $_POST['mealdt'][1]);
		$mealdeducts[2]=array("meal" => $_POST['lunchid'][2], "periode" => $_POST['mealdt'][2]);
		$mealdeducts[3]=array("meal" => $_POST['lunchid'][3], "periode" => $_POST['mealdt'][3]);
		$mealdeducts[4]=array("meal" => $_POST['lunchid'][4], "periode" => $_POST['mealdt'][4]);
		$mealdeducts[5]=array("meal" => $_POST['lunchid'][5], "periode" => $_POST['mealdt'][5]);
		$transdeducts[1]=array("trans" => $_POST['transid'][1], "periode" => $_POST['transdt'][1]);
		$transdeducts[2]=array("trans" => $_POST['transid'][2], "periode" => $_POST['transdt'][2]);
		$transdeducts[3]=array("trans" => $_POST['transid'][3], "periode" => $_POST['transdt'][3]);
		$transdeducts[4]=array("trans" => $_POST['transid'][4], "periode" => $_POST['transdt'][4]);
		$transdeducts[5]=array("trans" => $_POST['transid'][5], "periode" => $_POST['transdt'][5]);
		$ovrautoid=$_POST['ovrautoid'];
		$currid=$_POST['currid'];
		
		$paymedicalid=$_POST['paymedicalid'];
		$payhostpitalid=$_POST['payhostpitalid'];
		$payloanid=$_POST['payloanid'];
		$bankid=$_POST['bankid'];
		$accnumber=$_POST['accnumber'];
		$bank2id=$_POST['bank2id'];
		$accnumber2=$_POST['accnumber2'];
		$bank3id=$_POST['bank3id'];
		$accnumber3=$_POST['accnumber3'];
		$accname=$_POST['accname'];
		$salrypertrans=floatval($_POST['salrypertrans']);
		$accname2=$_POST['accname2'];
		$salrypertrans2=floatval($_POST['salrypertrans2']);
		$accname3=$_POST['accname3'];
		$salrypertrans3=floatval($_POST['salrypertrans3']);
		$insurance=$_POST['insurance'];
		$insurance2=$_POST['insurance2'];
		$insurance3=$_POST['insurance3'];
		$insuranceid=$_POST['insuranceid'];
		$insurance2id=$_POST['insurance2id'];
		$insurance3id=$_POST['insurance3id'];
		$typepayment=$_POST['typepayment'];
		$datepicker=$_POST['datepicker'];
		$empgrade=$_POST['gradeid'];
		$typesalary=$_POST['typesalary'];
		$countdatesalary=count($_POST['sdate']);
		$countdate=count($_POST['tdate']);
		$attallow = $_POST['attallow'];
		$service = $_POST['service'];
		$additional = $_POST['additional'];
		$bpjs=$_POST['bpjs'];
		$sppd=$_POST['sppd'];		
		// $otherallw=$_POST['otherallw'];
		// $coperid=$_POST['coperid'];
		
		$mealalw=$_POST['mealalw']; //Meal Alowance Rider Toto 18 okt 2019
		$prodallw=$_POST['prodallw']; //prod allowance
		$attallw=$_POST['attallw']; //attendance allowance
		
		$transallw=$_POST['transallw'];//transport allowance
		$unionded=$_POST['unionded']; //spsi
		$paythrid=$_POST['paythrid']; //thr
		$paybonusid=$_POST['paybonusid']; //bonus
		$otid=$_POST['otid']; //overtime
		
		$rere=0;
		
		for($cds=1;$cds<=$countdatesalary;$cds++){
			if(!isset($_POST["sdate"][$cds])){		
				$_POST['sdate'][$cds]="";
			}
			if(!isset($_POST["samount"][$cds])){		
				$_POST['samount'][$cds]="";
			}
			$datesalary[$cds]=$_POST['sdate'][$cds];
			$amountsalary[$cds]=str_replace(",","",$_POST['samount'][$cds]);
			if($amountsalary[$cds]<>""){
				$rere++;
			}
		}
		$countdatesalary= $rere;
		
		for($cdsa=1;$cdsa<=$countdate;$cdsa++){
			$tdate[$cdsa]=$_POST['tdate'][$cdsa];
			$tstatus[$cdsa]=$_POST['tstatus'][$cdsa];
		}
		
		if(strtolower($_GET["action"]) == "change"){
			$samount[getMyCookies("year")]=getMyCookies("salary");
		}
		
		//getDataFromPayroll($paygrpid,$empid);
		if($_POST['save']){			
			if ($_SESSION['token']!=$_POST['token_form']){
				unset($_SESSION['token']);
			}else{
				save();
			}
		}
	}else{		
  		$query="select * from `tbempinfa` where `empid`='$empid'";
  		$mysql=sql_query($query);
		
  		$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
	  	$name=$r['firstname'];
	  	$name.=(empty($r['midname']))?"":" ".$r['midname'];
	  	$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
	  	$salary=(empty($r['salary']))?"":" ".$r['salary'];
	  	$salary=@number_format(floatval(decrypt($salary)), 0, '.', ',');
		$taxid=$r['taxid'];
		$jamsostek=$r['jamsostek'];
		$maritalcid=$r['maritalcid'];
		$paygrpid=$r['paygrpid'];
		$astekcalc=$r['astekcalc'];
		$taxmethodid=$r['taxmethodid'];
		$otid=$r['otid'];
		$transportid=$r['transportid'];
		$mealid=$r['mealid'];
		$attdid=$r['attdid'];
		$nik=$r['NIK'];
		
		if(!isset($r['tunjangankomunikasi'])){
			$r['tunjangankomunikasi']="";
		}
		
		
		$leaveDateallw=$r['leaveDateallw'];
		// $job=$r['tunjangan_jabatan'];//number_format(floatval(decrypt($r['tunjangan_jabatan'])), 0, ".", ",");
		// $commun=$r['tunjangan_komunikasi'];
		// $houseallw=number_format(floatval(decrypt($r['tunjanganrumah'])), 0, ".", ",");
		
		if(!isset($r['lunchid'])){
			$r['lunchid']="";
		}
		
		$lunchid=$r['lunchid'];
		
		if(!isset($r['transid'])){
			$r['transid']="";
		}
		
		$transid=$r['transid'];
		$ovrautoid=$r['ovrautoid'];
		$currid=$r['currid'];
		$paythrid=$r['paythrid'];
		$paybonusid=$r['paybonusid'];
		$paymedicalid=$r['paymedicalid'];
		$payhostpitalid=$r['payhostpitalid'];
		$payloanid=$r['payloanid'];
		$bankid=$r['bankid'];
		$accnumber=$r['accnumber'];
		$bank2id=$r['bank2id'];
		$accnumber2=$r['accnumber2'];
		$bank3id=$r['bank3id'];
		$accnumber3=$r['accnumber3'];
		$accname=$r['accname'];
		$salrypertrans=$r['salrypertrans'];
		$accname2=$r['accname2'];
		$salrypertrans2=$r['salrypertrans2'];
		$accname3=$r['accname3'];
		$salrypertrans3=$r['salrypertrans3'];
		$insurance=$r['insurance'];
		$insurance2=$r['insurance2'];
		$insurance3=$r['insurance3'];
		$insuranceid=$r['insuranceid'];
		$insurance2id=$r['insurance2id'];
		$insurance3id=$r['insurance3id'];
		$typepayment=$r['typepayment'];
		$datepicker=$r['registerdate'];
		$empgrade=$r['empgrade'];
		$typesalary=$r['typesalary'];
		
		$mealalw=$r['mealid']; //Meal Alowance Rider Toto 18 okt 2019
		$prodallw=$r['grptblid']; //prod allowance
		$attallw=$r['attdid']; //attendance allowance
		$transallw=$r['transportid'];//transport allowance
		$unionded=$r['unionid']; //spsi
		$paythrid=$r['paythrid']; //thr
		$paybonusid=$r['paybonusid']; //bonus
		$otid=$r['otid']; //overtime
		$vehicle=$r['tunjangankendaraan'];
		
		// $coperid=$r['coperid'];
		
		// echo "328 =>".$coperid."<br/>";
		
		if(!isset($r['attendance_allw'])){
			$r['attendance_allw']="";
		}
		
		$attallow = $r['attendance_allw'];
		if(!isset($r['masakerja_allw'])){
			$r['masakerja_allw']="";
		}
		$service = $r['masakerja_allw'];
		if(!isset($r['additional_allw'])){
			$r['additional_allw']="";//
		}
		$additional=$r['additional_allw'];
		$bpjs=$r['bpjs'];
		// $sppd=$r['sppd'];
		
		$attallw=$r['attdid'];
		$s="select * from `tbemptaxstatusa` where `empid`='$empid'";
		$q=sql_query($s);
		$y=0;
		
		while($d=sql_fetch_array($q, MYSQLI_ASSOC)){
			$y++;
			$tstatus[$y]=$d['maritalcid'];
			$tdate[$y]=$d['datet'];
		}
		
		if(isset($_GET['slyselected'])){		
			$samount[getMyCookies("year")]=getMyCookies("salary");
			echo $samount[getMyCookies("year")]."<br />";
		}
	}
	
	$query="SELECT * FROM `tbsecdenyviewa` INNER JOIN `tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` ";
	$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$empid' AND `tbsecusernamea`.`username` = ";
	$query.="'$keico_username' AND `tbsecusernamea`.`viewsalary`='c'";
		
	
	
  	$mysql=sql_query($query);
	$data=sql_fetch_array($mysql, MYSQLI_ASSOC);
  	$num=sql_num_rows($mysql);
	if(strtolower($vslry) == "c"){ 
	  if($num > 0){ 
		  if(($data['empid']==$empid) && strtolower($keico_username)<>"admin"){
			  $vslry="c"; 	
		  }else{
			  $vslry="u"; 
		  }
	  }else{
		  $vslry="c"; 
	  }
	}	
	
	if (strtolower(getMyCookies("keico_username"))=="everyone"){
		if ($empid==getMyCookies("keico_empid")){
			$vslry="c"; 	
			$ro="readonly";
		}
	}
	

	
	function getDataFromPayroll($groupname,$empid){		
		global $vslry; global $label; global $field; global $paygrpid;
		
		$n=0;
		$sql="select * from `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
		//echo $sql;
		$mys=sql_query($sql);
		while ($r=sql_fetch_array($mys, MYSQLI_ASSOC)){
			if (strtolower($groupname)==strtolower($r['leveltrk'])){			
				for ($gf=1; $gf<=35; $gf++){
					if ($r['stmnt'.$gf]=='formslyemployee'){
						$n++;
						
						$desclvl=strtolower(str_replace(" ", "", $r['desc'.$gf]));
						$query="ALTER TABLE `tbempinfa` ADD `" . $desclvl . "` varchar(50) NULL";
						$query2="ALTER TABLE [dbo].[tbempinfa] ADD [" . $desclvl . "] varchar(50) NULL";
						sql_query($query, $query2);
						
						$query="ALTER TABLE `tbempinfa` ADD `" . $desclvl . "` varchar(50) NULL";
						$query2="ALTER TABLE [dbo].[tbempinfa] ADD [" . $desclvl . "] varchar(50) NULL";
						sql_query($query, $query2);
						
						//cari ketabel tbempinfa
						$sql="select * from `tbempinfa` where `empid`='$empid'";
						$chk=sql_query($sql);
						$data=sql_fetch_array($chk, MYSQLI_ASSOC);						
						echo "<tr style=\"display:none\">
							<td height=\"27\" style=\"padding-top: 5px;\"><strong>".$r['desc'.$gf]."</strong></td>";
							
							if($_POST["save"]):
								$value=$_POST["field_". $desclvl];
							else:
								$value=decrypt($data[$desclvl]);
							endif;
							
							$values=explode(",", $value);
							$val="";
							for($i=0;$i<count($values);$i++){
								$val.=$values[$i];
							}
							
							$value=number_format(floatval($val), 0, ".", ",");
							
							if(strtolower($r['desc'.$gf]) == "pendidikan") $disable=" readonly"; else $disable="";
							
							if(strtolower($vslry)=='c'){
                           	 	echo "<td colspan=\"3\" style=\"padding-top: 5px; display:none\"><input name=\"field_{$desclvl}\" type=\"text\" id=\"field_{$desclvl}\" size=\"30\" maxlength=\"30\" value=\"{$value}\" onKeyPress=\"return CurrencyValue(event);\"{$disabled} /></td>";
							 }else{
								//echo "<input name='".$r['desc'.$gf]."' type='hidden' id='".$r['desc'.$gf]."' value='".$data_emp[$n]."'>";			
								$encsly1="";			
								for($i=1; $i <= strlen($r['desc'.$gf]); $i++){
									$encsly1.="*";
								}			
								
								echo "<td colspan=\"3\" style=\"padding-top: 5px;\"><input name=\"field_{$desclvl}\" type='text' value='$encsly1' style='background:#FFF; display:none' readonly></td>";
							}
						echo "</tr>";							
					}
				}
			}
		}
	}
	
	function save() {
		global $keico_username;global $now;global $empid;global $name;global $salary;global $taxid;global $jamsostek;global $maritalcid;
		global $paygrpid;global $astekcalc;global $taxmethodid;global $otid;global $lunchid;global $transid;global $ovrautoid;
		global $currid;global $paythrid;global $paybonusid;global $paymedicalid;global $payhostpitalid;global $payloanid;
		global $bankid;global $accnumber;global $bank2id;global $accnumber2;global $bank3id;global $accnumber3;global $accname;
		global $salrypertrans;global $accname2;global $salrypertrans2;global $accname3;global $salrypertrans3;global $insurance;
		global $insurance2;global $insurance3;global $insuranceid;global $insurance2id;global $insurance3id;global $msg;  
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $typepayment;global $datepicker;global $empgrade;
		global $typesalary; global $label; global $field; global $vslry;global $datesalary; global $countdatesalary; global $amountsalary;
		global $statussalary; global $countdate; global $tstatus; global $tdate; global $attallow; global $service; global $additional; 
		global $mealdeducts; global $transdeducts; global $mealid; global $transportid; global $attdid; global $bpjs; global $houseallw; 
		global $vehicle; global $job; global $commun; global $leaveDateallw; global $sppd; global $coperid;
		global $otherallw; global $mealalw; global $prodallw; global $attallw; global $transallw; global $unionded;
		
		$inth=0;
		$sql="select * from `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
		$mys=sql_query($sql);
		while ($r=sql_fetch_array($mys, MYSQLI_ASSOC)){
			for ($gf=1;$gf<=35;$gf++){
				if ($r['stmnt'. $gf]=='formslyemployee'){
					$inth++;
					$desclvl=strtolower(str_replace(" ", "", $r['desc'.$gf]));
					$label[$inth]="`". $desclvl ."`";
					$ff=explode(",", $_POST["field_" . $desclvl]);
					$ff1="";
					for($i=0;$i<count($ff);$i++){
						$ff1.=$ff[$i];
					}
					$field[$inth]=encrypt($ff1);
				}
			}
		}
					
		$salarys=explode(",",$salary);
		$slry="";
		for($i=0;$i<count($salarys);$i++){
			$slry.=$salarys[$i];
		}
		$gaji=encrypt($slry);
		$salary=number_format(floatval($slry), 0, ".", ",");
	
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery, MYSQLI_ASSOC);
	  	
		if ($Rfetch)
		{ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$cekBank=cekValid();
				if($cekBank){
					$yr=date("Y") - 3;
					
					if($_POST["salchange"] == 1){
						for($salaryar=1;$salaryar<=5;$salaryar++){
							$yr++;
							$sdate=$_POST['sdtreal'][$yr];
							$samount=$_POST['samount'][$yr];
							
							if($yr == date("Y")){
								$WHERE="`date` > '$sdate' and LEFT(`date`, 4)='$yr' and `empid`='$empid'";
								$WHERE2="`date` > '$sdate' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr' 
										and `empid`='$empid'";
								$s="DELETE FROM `tbempprssalarya` where ";
								sql_query($s . $WHERE, $s . $WHERE2);
							}
							
							$s="SELECT * FROM `tbempprssalarya` where `date`='$sdate' and 
								`empid`='$empid' ORDER BY `date` DESC";
							$q=sql_query($s);
							$j=sql_num_rows($q);
							
							if($j==0){//
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];
								
								if(($sdate<>"") && ($samount<>"")){
									$samount=str_replace(",","",$samount);
									$samountold=str_replace(",","",$samountold);
									$samountold=encrypt($samountold);
									$samount=encrypt($samount);
									$s="INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`, 
										`date`, `status`) VALUES ('$empid', '$samountold', '$samount', '$sdate', '1')";
									sql_query($s);
									
									if($salaryar>1){
										$olddate=$yr - 1;
										$sdateold=$_POST['sdate'][$olddate];
										$WHERE="`status`='0' where `empid`='$empid' and LEFT(`date`, 4)='$olddate'";
										$WHERE2="`status`='0' where `empid`='$empid' and LEFT(CONVERT(CHAR(4), 
												[fromdate]), 4)='$olddate'";
										$s="UPDATE `tbempprssalarya` SET `status`='0' where ";
										sql_query($s . $WHERE, $s . $WHERE2);
										echo "masuk<br>";
									}
								}
							}else{
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];							
								$samount=str_replace(",","",$samount);
								$samountold=str_replace(",","",$samountold);
								$samountold=encrypt($samountold);
								$samount=encrypt($samount);
								$s="UPDATE `tbempprssalarya` SET `salarynew`='$samount', 
									`status`='1' WHERE `empid`='$empid' and `date`='$sdate'";
								sql_query($s);
								
								$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$yr'";
								$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr'";
								$s="UPDATE `tbempprssalarya` SET `salaryold`='$samountold' WHERE ";
								sql_query($s . $WHERE, $s . $WHERE2);
								
								if($salaryar>1){
									$olddate=$yr - 1;
									$sdateold=$_POST['sdate'][$olddate];
									$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$olddate'";
									$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$olddate'";
									$s="UPDATE `tbempprssalarya` SET `status`='1' where ";
									sql_query($s . $WHERE, $s . $WHERE2);
								}
								// echo "masuk2<br>";
							}
						}
					}
					
					for($salaryar=1;$salaryar<=5;$salaryar++){
						$sdate=$_POST['tdate'][$salaryar];
						$tstatus=$_POST['tstatus'][$salaryar];
						$s="SELECT * FROM `tbemptaxstatusa` where `datet`='$sdate' and `empid`='$empid'";
						$q=sql_query($s);
						$j=sql_num_rows($q);
						
						/*if($empid=="200600071"){
							$S="DELETE FROM `tbemptaxstatusa` WHERE `datet`='$sdate' and `empid`='$empid'";
							echo $S;
							exit;
						}*/
						
						if($j==0){
							// echo "masuk sini";
							// exit;
							$oldamount=$salaryar -1;
							$samountold=$_POST['tstatus'][$oldamount];
							if(($sdate<>"") && ($tstatus<>"")){
								$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) 
									VALUES('$empid','$tstatus','$sdate','$now','$keico_username')";
								sql_query($s);
							}
						}else{
							$oldamount=$salaryar -1;
							if(!isset($_POST['tstatus'][$oldamount])){		
								$_POST['tstatus'][$oldamount]="";
							}
							$samountold=$_POST['tstatus'][$oldamount];
							// echo "475 =>".$sdate."<br/>";
							// echo "476 =>".$samount."<br/>";
							// echo "477 =>".$samountold."<br/>";
							// echo "478 =>".$tstatus."<br/>";
							// exit;
							if(($sdate<>"") && ($tstatus<>"")){
								$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$tstatus',`datet`='$sdate' WHERE `empid`='$empid' 
									and `datet`='$sdate'";
								// echo $s;
								// exit;
								sql_query($s);
							}
						}
					}
					
					//$vehicle=encrypt(str_replace(",", "", $vehicle));
					$job=$job;//encrypt(str_replace(",", "", $job));
					// $commun=encrypt(str_replace(",", "", $commun));
					$houseallw=encrypt(str_replace(",", "", $houseallw));
					
					
					
					$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `currid`='$currid', 
							`taxid`='$taxid', `maritalcid`='$maritalcid', `paygrpid`='$paygrpid', `astekcalc`='$astekcalc', 
							`jamsostek`='$jamsostek', `taxmethodid`='$taxmethodid', `ovrautoid`='$ovrautoid', `otid`='$otid', 
							`transportid`='$transallw', `mealid`='$mealalw', `attdid`='$attallw', `paythrid`='$paythrid', 
							`paybonusid`='$paybonusid', `paymedicalid`='$paymedicalid', `payhostpitalid`='$payhostpitalid', 
							`bankid`='$bankid', `accnumber`='$accnumber', `accname`='$accname', `salrypertrans`='$salrypertrans', 
							`bank2id`='$bank2id', `accnumber2`='$accnumber2', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2', 
							`bank3id`='$bank3id', `accnumber3`='$accnumber3', `salrypertrans3`='$salrypertrans3', 
							`insurance`='$insurance', `insuranceid`='$insuranceid', `insurance2`='$insurance2', 
							`insurance2id`='$insurance2id', `insurance3`='$insurance3', `insurance3id`='$insurance3id', 
							`grptblid`='$prodallw',`unionid`='$unionded',
							`tunjangankendaraan`='$vehicle', `tunjanganrumah`='$houseallw', `tunjangan_jabatan`='$job', `tunjangan_komunikasi`='$commun',`leaveDateallw`='$leaveDateallw', ";
					
					/*if(strtolower($vslry)=='c'){
						if (count($label)>0){
							for ($inth=1;$inth<=count($label);$inth++){
								$sqlquery.=$label[$inth]."='".$field[$inth]."', ";
							}
						}
						
						$sqlquery.="`salary`='$gaji', ";
                    }*/
					
					$sqlquery.="`typepayment`='$typepayment', `accname3`='$accname3', `registerdate`='$datepicker', `empgrade`='$empgrade',
								`typesalary`='$typesalary', `bpjs`='$bpjs', `sppd`='$sppd', `coperid`='$coperid' WHERE `empid`='$empid'";
					
					//$vehicle=number_format(floatval(decrypt($vehicle)), 0, ".", ",");
					$job=number_format(floatval(decrypt($job)), 0, ".", ",");
					// $commun=number_format(floatval(decrypt($commun)), 0, ".", ",");
					$houseallw=number_format(floatval(decrypt($houseallw)), 0, ".", ",");
							
					$aktif=1;
				}else{
					echo "<script language='javascript'>
						  alert('Save process fail..\\nBank transfer exceeds capacity (max value 100%)..');
						  </script>";
					$msg="Save process fail.. Bank transfer exceeds capacity (max value 100%)..";
				}
			}else{
				echo "<script language='javascript'>
					  alert('You don`t have access to update data..');
					  </script>";
				$msg="You don't have access to update data..";	
			}  
		}
		
		
		
		
		$hasil=sql_query($sqlquery);    	  
		if ($hasil)  { 
			if(empty($msg)){
				// Insert or update history employee
				$now=date("Y-m-d H:i:s");
				for($i=1; $i <= 5; $i++){
					if(!isset($arrmealdeducts[$i])){		
						$arrmealdeducts[$i]=0;
					}
					$arrmeal=array();
					$meals=$mealdeducts[$i];
					$arrmeal['periode']=0;
					$arrmeal=$arrmealdeducts[$i];
					// echo "683 =>".$arrmealdeducts[$i]."<br/>";
					// echo "684 =>".$arrmeal['periode']."<br/>";
					
					if($arrmeal["periode"] != ""){
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$arrmeal["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."', 
								'".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					} else if($meals["periode"] != "") {
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$meals["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."',
								'".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					}
					
					if(!isset($arrtransdeducts[$i])){		
						$arrtransdeducts[$i]=0;
					}
					$trans=$transdeducts[$i];
					$arrtrans=array();
					// $arrtrans = array("arrtrans" => 0);
					// echo "708 =>".$arrtransdeducts[$i]."<br/>";
					$arrtrans=$arrtransdeducts[$i];
					
					if($arrtrans["periode"]==0){		
						$arrtrans=array("periode"=>0);
					}
					
					if($arrtrans["periode"] != ""){
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$arrtrans["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."',
								'".$keico_username."','$now')";
						sql_query($query);
					} else if($trans["periode"] != "") {
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$trans["periode"]."'";
						sql_query($query);
					
						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."',
								'".$keico_username."','$now')";
						sql_query($query);
					}
				}//===============================================================================
				// echo "526 =>".$sqlquery."<br/>";
		// exit;
				if($aktif==0){
					// Log_User("Add", $hal, $empid);
				}else{
					// Log_User("Update", $hal, $empid);
				}
				
				clearMyCookies("year");
				clearMyCookies("salary");
				
				echo "<script language='javascript'>
					  alert('Save process success..');
					  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
					  </script>";
			}
		}else{
			if(empty($msg)){				
				echo "<script language='javascript'>
					  alert('Save process fail..');
					  </script>";
				$msg="Save process fail..";
			}
		}
	}
	
	function cekValid(){
		global $bankid;global $accnumber;global $bank2id;global $accnumber2;global $bank3id;global $accnumber3;
		global $accname;global $salrypertrans;global $accname2;global $salrypertrans2;global $accname3;
		global $salrypertrans3;global $empgrade;
		
		$rcdValid1=0; $rcdValid2=0; $rcdValid3=0;
		
		if (!empty($bankid) && !empty($accnumber) && !empty($accname) && !empty($salrypertrans)){
			$rcdValid1=1;
		}
		
		if (!empty($bank2id) && !empty($accnumber2) && !empty($accname2) && !empty($salrypertrans2)){
			$rcdValid2=1;
		}
		
		if (!empty($bank3id) && !empty($accnumber3) && !empty($accname3) && !empty($salrypertrans3)){
			$rcdValid3=1;
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - ($salrypertrans + $salrypertrans2);
				return true;	
			}
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2)) > 100){
				return false;
			}else{
				$salrypertrans2=100 - $salrypertrans;
				return true;	
			}
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans2;
				return true;	
			}//
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans) > 100){
				return false;
			}else{
				$salrypertrans=100;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans2) > 100){
				return false;
			}else{
				$salrypertrans2=100;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if (floatval($salrypertrans3) > 100){
				return false;
			}else{
				$salrypertrans3=100;
				return true;	
			}
		}
		
		if($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			$salrypertrans=0;$salrypertrans2=0;$salrypertrans3=0;
			return true;
		}
	}
	
	if(empty($datepicker) || $datepicker== '0000-00-00' || $datepicker=="NULL"){$datepicker="";}
	
	if(!isset($_COOKIE["salchange"])){
		$_COOKIE["salchange"]="";
	}
	$salchange=floatval($_COOKIE["salchange"]);
	
	if(!isset($_COOKIE["dtchange"])){
		$_COOKIE["dtchange"]="";
	}
	
	if($_COOKIE["dtchange"] != "") $sdtreal[date("Y")]=$_COOKIE["dtchange"];
	
	@setcookie("salchange", "", time() + 3600, "/");
	@setcookie("dtchange", "", time() + 3600, "/");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
.select1 {	min-width: 155px;	
}
.select1 {	min-width: 155px;	
}
</style>
<head>
<title>Employee -> Salary Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	var salchange=0;
	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#leavedate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#leavedate" ).datepicker( "option", "showAnim", "slideDown" );
		
		for(i=1; i<=5; i++){
			$( "#sdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#sdate" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#tdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#tdate" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#mealdt" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#mealdt" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#transdt" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#transdt" + i ).datepicker( "option", "showAnim", "slideDown" );
		}
		
		$('#cboxClose').click(function(){
			window.location.href='employee.php?menu=tbempsalarya.php&slyselected=1';
		});
	});
	
	$(document).ready(function(){
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true,
			fixed: true
		});
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("currid").value;
		var d=document.getElementById("salary").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
	
	function myOpenWindow(varfile, idfile) {
		myWindowHandle = window.open(
							varfile, 
							'myWindowName', 
							'resizable, status, scrollbars=yes, width=1100, height=900, top=80, left=80'
						);
	}

	function showSalary(index){
		$('a#showSalary' + index).trigger("click");	
	}

	function isNumber(evt) {
			  var theEvent = evt || window.event;
			  var key = theEvent.keyCode || theEvent.which;
			  key = String.fromCharCode(key);
			  if (key.length == 0) return;
			  var regex = '/^[0-9\b]+$/';
			  if (!regex.test(key)) {
				  theEvent.returnValue = false;
				  if (theEvent.preventDefault) theEvent.preventDefault();
			  }
	}
	function isNumberA(evt) {
			  var theEvent = evt || window.event;
			  var key = theEvent.keyCode || theEvent.which;
			  key = String.fromCharCode(key);
			  if (key.length == 0) return;
			  var regex = '/^[0-9.-\b]+$/';
			  if (!regex.test(key)) {
				  theEvent.returnValue = false;
				  if (theEvent.preventDefault) theEvent.preventDefault();
			  }
	}

</script>

<style type="text/css">
.select{
	min-width: 155px;	
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Salary Information</div>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempsalarya.php&action=change" method="POST" name="frmEMP">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
	<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="120" height="25"><strong>Employee ID</strong></td>
        <td width="275" ><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="empid" id="empid" value="<?php echo $empid; ?>" readonly style="background:#FFF"/></td>
        <td width="120"><strong>NIK</strong></td>
        <td><input name="nik" type="text" onKeyPress="return isNumberA(event)" id="nik" value="<?php echo $nik; ?>" size="35" readonly style="background:#FFF"/></td>
      </tr>
      <tr>
        <td height="25"><strong>Full Name</strong></td>
        <td><input name="name" type="text" onkeyup='CleanSpecialChar(this.value,this);' id="name" size="35" maxlength="48" readonly value="<?php echo $name;?>" style="background:#FFF"/></td>
         <td width="120"><strong>NPWP</strong></td>
        <td>
			<input name="taxid" type="text" onKeyPress="return isNumberA(event)" id="taxid" value="<?php echo $taxid; ?>" size="35" maxlength="25" placeholder="Enter numer only (25 max)"/>
        </td>
		<td style='display:none'>
			<input type="hidden" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img style="" src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
        </td>
      </tr>
      <tr>
        <td width="155" height="25"><strong>Currency</strong>
          <span style="vertical-align:top;color:#F00000">*</span></td>
        <td>
        	<select class="select" name="currid" id="currid" <?php echo $ro;?>>
          <option value="">==Select One==</option>
          <?php 
			$query="select * from `tbtcurrencya` order by `currid`, `datefr`, `datetl` ASC";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
				if ($idcurr<>$r['currid']){
					$idcurr=$r['currid'];
					$nmcurr=$r['currid'].",".$r['currname'];
					$ya=(strtolower($nmcurr)==strtolower($currid))?"selected":"";
					echo "<option value='$nmcurr' $ya> ".$r['currname']."</option>";
				}
			}
      ?>
        </select class="select"></td>
        <td><strong>BPJS Ketenagakerjaan</strong></td>
        <td>
        	<input name="jamsostek" type="text" onKeyPress="return isNumber(event)" id="jamsostek" value="<?php echo $jamsostek; ?>" size="35" maxlength="25" placeholder="Enter number only (25 max)"/>
        </td>
      </tr>
      <tr>
        <td width="155" height="25"><strong>Payment Type</strong></td>
        <td><select class="select" name="typepayment" id="typepayment">
          <option value=""></option>
          <?php 
		  	$arrpayment=array(1 => "1,Cash", "2,Transfer");
			for($i=1; $i <= count($arrpayment); $i++){
				$ya=(strtolower($typepayment)==strtolower($arrpayment[$i]))?"selected":"";
				$arrpayment_e=explode(",",$arrpayment[$i]);
				$arrpayment_name=$arrpayment_e[1];
				echo "<option value=\"".strtolower($arrpayment[$i])."\" $ya> ".$arrpayment_name."</option>";
			}
		  ?>
        </select class="select"></td>
        <td><strong>BPJS Kesehatan</strong></td>
        <td>
        	<input name="bpjs" type="text" onKeyPress="return isNumber(event)" id="bpjs" value="<?php echo $bpjs; ?>" size="35" maxlength="25" placeholder="Enter number only (25 max)"/>
        </td>
      </tr>
      <tr>
        <td height="25"><strong>Salary</strong></td>
	    <td></td>
        <td><strong>Tax Status</strong></td>
        <td>
          <input type="hidden" name="ovrautoid" id="ovrautoid" value="<?php echo $ovrautoid;?>"></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td height="25" colspan="2" valign="top">
        	<table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
            	<tr bgcolor="#116B8D">
                	<td width="135" height="25" align="center"><strong>Date</strong></td>
                    <td align="center"><strong>Amount</strong></td>
                </tr>
                <?php
					if(strtolower($vslry)=='c') $typeBox="type=\"text\""; else $typeBox="type=\"password\"";
					
					$output="";
					$OutSal="";
					$a=date("Y") - 3;
					$yr=date("Y");
					for($i=1; $i <= 5; $i++):
						$a++;
						$date_year=$a;
						
						$samount[$a]=str_replace(",", "", $samount[$a]);
						
						/*if(stristr($samount[$a], "."))
							$samount[$a]=number_format($samount[$a], 2, ".", ",");
						else
							$samount[$a]=number_format($samount[$a], 0, ".", ",");
						*/	
						
						
						// if($sdtnum[$a] > 1){
						if(strtolower($keico_username<>"everyone")){
							$onClick=" readonly=\"readonly\" onClick=\"showSalary({$i})\" "; 
							setMyCookies("sdtreal", $sdtreal[$a]);
						}
						// }else{ 
							// $onClick="";
						// }
						
						if(!isset($onClick)){
							$onClick="";
						}
						
						$output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"sdate[$a]\" value=\"{$date_year}\" style=\"width: 90%; height: 25px; border: none; text-align: left;\" readonly=\"readonly\" /><input type=\"hidden\" name=\"sdtreal[$a]\" id=\"sdtreal{$a}\" value=\"{$sdtreal[$a]}\" />
							</td>
							<td align=\"center\">
								<input $typeBox name=\"samount[$a]\" id=\"samount{$a}\" value=\"{$samount[$a]}\" style=\"width: 90%; height: 100%; border: none; text-align: right;\" maxlength=\"12\" onKeyPress=\"return CurrencyValue(event)\" onChange=\"if('{$samount[$a]}' != this.value){ document.getElementById('salchange').value=1; document.getElementById('sdtreal{$a}').value='".date("Y-m-d")."';}else{ document.getElementById('salchange').value=0; document.getElementById('sdtreal{$a}').value='".$sdtreal[$a]."'}\"$onClick/>
							</td>
						</tr>";
						
						$OutSal.="<a class='iframe' href='employee.php?menu=showsalary.php&year={$date_year}&date={$sdtreal[$a]}' tyle='text-align:left; float:left;' id='showSalary{$i}'></a>";
					endfor;
					
					echo $output;
				?>
				
            </table><input type="hidden" name="salchange" id="salchange" value="<?php echo $salchange; ?>" /><?php echo $OutSal; ?>
            <div style="margin-top: 10px; font-weight: bold;"><a class='iframe' href="employee.php?menu=historysalary.php&id=<?php echo $empid;?>" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>  
        </td>
        <td colspan="2">
        	<table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
            	<tr bgcolor="#116B8D">
                	<td width="135" height="25" align="center"><strong>Date</strong></td>
                    <td align="center"><strong>Status</strong></td>
                </tr>
                <?php 
					$output="";
					$arrmarital=array(1 => "1,K0", "2,K1", "3,K2", "4,K3", "5,TK0","6,TK1","7,TK2","8,TK3");
					$query="SELECT `date`, `salarynew` FROM `tbempprssalarya` ORDER BY `date` DESC LIMIT 5";
					// print_r($tstatus);
					for($i=1; $i <= 5; $i++):
						if(!isset($tdate[$i])){
							$tdate[$i]="";
						}
						$output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"tdate[$i]\" id=\"tdate{$i}\" value=\"{$tdate[$i]}\" style=\"width: 90%; height: 100%; border: none; text-align: left;\" />
							</td>
							<td align=\"center\">
								<select name=\"tstatus[$i]\" style=\"width: 100%; margin-top: 0;border: none;\">";
								
						$output.="<option value=\"\"></option>";
						
						for($j=1; $j <= count($arrmarital); $j++){
							if(!isset($tstatus[$i])){
								$tstatus[$i]="";
							}
							$ya=(strtolower($arrmarital[$j]) == strtolower($tstatus[$i]))?"selected":"";
							$output.="<option value=\"".$arrmarital[$j]."\" $ya> ".$arrmarital[$j]."</option>";
						}  
						
						$output.="</select>
							</td>
						</tr>";
					endfor;
					
					echo $output;
				?>
            </table>
            <div style="margin-top: 10px; font-weight: bold;"><a href="javascript:void();" class="linkquest" onClick="myOpenWindow ('employee.php?menu=historystatus.php&id=<?php echo $empid;?>','<?php echo $empid; ?>')" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td colspan="4" height="30" class="title_in_box2">Payroll Group</td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
          <tr>
            <td width="147" height="27"><strong>Payroll Component</strong></td>
            <td width="285"><select class="select" name="paygrpid" id="paygrpid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`leveltrk`) FROM `tbpayleveltrka` where `companyid`='$company'";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){
					$ya=(strtolower($data['leveltrk'])==strtolower($paygrpid))?"selected":"";
		  			echo "<option value='".$data['leveltrk']."' $ya> ".$data['leveltrk']."</option>";
				}
		  ?>
              </select class="select">
              <!--<a href="javascript:void();" class="linkquest" onClick="clickIMG('tbemplista.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Payroll Component" onClick="myOpenWindow ('settings.php?menu=tbpayleveltrka.php&id=<?php echo $paygrpid;?>','<?php echo $paygrpid; ?>')"></a>--></td>
            <td height="27"><strong>Attendance Allow.</strong></td>
            <td><select name="attallw" id="attallw" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
				$S="SELECT * FROM `tbpayattendance`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
					if($attallw==$D['transgrp']){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $D['transgrp'];?>"><?php echo $D['transgrp'];?></option>
				<?php
				}			
		?>
            </select></td>
            </tr>
          <tr>
            <td height="27"><strong>PPH21 Parameter</strong></td>
            <td><select class="select" name="astekcalc" id="astekcalc">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`taxarea`) FROM `tbpayparama`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$ya=(strtolower($data['taxarea'])==strtolower($astekcalc))?"selected":""; 
					echo "<option value='".$data['taxarea']."' $ya> ".$data['taxarea']."</option>";
				}
		  ?>
            </select class="select"></td>
            
			<td><strong>Meal Allow.</strong></td>
            <td>
				<select class="select" name="mealalw">
					<option></option>
					<?php
						$S="SELECT * FROM `tbpaymeala`";
						$Q=sql_query($S);
						while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
							if($mealalw==$D['mealgrp']){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
					?>
							<option value="<?php echo $D['mealgrp'];?>" <?php echo $ya;?>><?php echo $D['mealgrp'];?></option>
					<?php
						}
					?>
				</select>
				<!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' size="24" name="commun" value="<?php echo $commun?>"/>-->
			</td> 
			
            </tr>
          <tr>
            <td height="27"><strong>Tax Method</strong></td>
            <td><select class="select" name="taxmethodid" id="taxmethodid">
              <option value=""></option>
              <?php 
				if(strtolower($taxmethodid)=="1,gross"){$ya1="";$ya1="selected";}
				if(strtolower($taxmethodid)=="2,gross up"){$ya2="";$ya2="selected";}
				if(strtolower($taxmethodid)=="3,nett"){$ya3="";$ya3="selected";}
				
				if(!isset($ya1)){
					$ya1="";
				}
				if(!isset($ya2)){
					$ya2="";
				}
				
				if(!isset($ya3)){
					$ya3="";
				}
		  ?>
              <option value="1,Gross" <?php echo $ya1;?>>Gross</option>
              <option value="2,Gross Up" <?php echo $ya2;?>>Gross Up</option>
              <option value="3,Nett" <?php echo $ya3;?>>Nett</option>
            </select class="select"></td>
            <!--<td><strong>Vehicle Allow.</strong></td>
            <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' size="24" name="vehicle" value="<?php echo $vehicle?>"/></td> Vehicle Allow-->
			
			<td height="27"><strong>Shift Allow.</strong></td>
            <td><select name="vehicle" id="vehicle" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
			$sqlquery="SELECT *  FROM `tbpayshift`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
				$ya=(strtolower($data["shiftpaygrp"]) == strtolower($vehicle))?"selected":"";
				echo "<option value=\"".$data["shiftpaygrp"]."\" $ya> ".$data["shiftpaygrp"]."</option>";
			} 
		?>
            </select></td>
			
			
			
            </tr>
          <tr>
            <td height="27"><strong>Overtime Group</strong></td>
            <td><select class="select" name="otid" id="otid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$ya=(strtolower($data['payotid'])==strtolower($otid))?"selected":"";
					echo "<option value='".$data['payotid']."' $ya> ".$data['payotid']."</option>";
				}
		  ?>
            </select class="select"></td>
            <!--<td><span id="result_box" lang="en"><strong>House Allow.</strong></span></td>
            <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' size="24" name="houseallw" value="<?php echo $houseallw?>"/></td> House Allow--> 
			
			<td><strong>Production Allow.</strong></td>
            <td><select class="select" name="prodallw" id="prodallw">
              <option></option>
              <?php 
				$sqlquery="SELECT * FROM `tbpaycomalwa`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$ya=(strtolower($data['comid'])==strtolower(trim($prodallw)))?"selected":"";
					echo "<option value='".$data['comid']."' $ya> ".$data['comname']."</option>";
				}
		  ?>
            </select class="select"></td>
			
            </tr>
			
		  <tr>   
			<td><strong>THR Payment</strong></td>
            <td><select class="select" name="paythrid" id="paythrid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`thrgrp`) FROM `tbpaythra`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$ya=(strtolower($data['thrgrp'])==strtolower(trim($paythrid)))?"selected":"";
					echo "<option value='".$data['thrgrp']."' $ya> ".$data['thrgrp']."</option>";
				}
		  ?>
            </select class="select"></td>
			
			
			 <td height="27"><strong>Transport Allow.</strong></td>
            <td><select name="transallw" id="transallw" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
				$S="SELECT * FROM `tbpaytransa`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
					if($transallw==$D['transid']){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $D['transid'];?>"><?php echo $D['transgrp'];?></option>
				<?php
				}			
		?>
            </select></td>
			<!--<td>
				<input type="text" name="coperid" id="coperid" value="<?php echo $coperid;?>"/>
			</td>-->
			
            </tr>
			
          <tr>
            
            
            </tr>
			<tr>
				<td><strong>BONUS Payment</strong></td>
				<td>
				<select class="select" name="paybonusid">
					<option></option>
					<?php
						$S="SELECT distinct(bonusgrp) FROM `tbpaybonusa`";
						$Q=sql_query($S);
						while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
							if($paybonusid==$D['bonusgrp']){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
					?>
							<option value="<?php echo $D['bonusgrp'];?>" <?php echo $ya;?>><?php echo $D['bonusgrp'];?></option>
					<?php
						}
					?>
				</select>
				<!--<input type="text" onkeyup='CleanSpecialChar(this.value,this);' size="24" name="commun" value="<?php echo $commun?>"/>-->
				</td> 
				
				<td><strong>Union Deduct.</strong></td>
            <td><select class="select" name="unionded" id="unionded">    
				<option></option>
              <?php 
				$sqlquery="SELECT * FROM `tbpayspsi`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
					$ya=(strtolower($data['iuran'])==strtolower(trim($unionded)))?"selected":"";
					echo "<option value='".$data['iuran']."' $ya> ".$data['iuran']."</option>";
				}
		  ?>
            </select class="select"></td>
			</tr>
			<!--<tr>
				 <td height="27"><strong>Leave Allow Date</strong></td>
				 <td>
					<input  type="text" onkeyup='CleanSpecialChar(this.value,this);' id="leavedate" name="leaveDateallw" value="<?php echo $leaveDateallw;?>"/>
				 </td>
				 <td height="27"><strong>SPPD</strong></td>
				 <td>
				<?php
					if($sppd==""){
						$dt_cari_sch=date("Y-m-d");
						$S_cari_sch="SELECT * FROM `tbtsppdemp` WHERE `empid`='$empid' and `datefr`<='$dt_cari_sch' and `datetl`>='$dt_cari_sch'";
						
						$Q_cari_sch=sql_query($S_cari_sch);
						$D_cari_sch=sql_fetch_array($Q_cari_sch, MYSQLI_ASSOC);
						
						$S_sppd="SELECT * FROM `tbpaycostsppda` WHERE `golid`='".$D_cari_sch['groupid']."'";
						$Q_sppd=sql_query($S_sppd);
						$D_sppd=sql_fetch_array($Q_sppd, MYSQLI_ASSOC);
						$placeholder=$D_sppd['group'];
					}
				?>
				 
					<input  type="text" onkeyup='CleanSpecialChar(this.value,this);' id="sppd" name="sppd" value="<?php echo $sppd;?>" placeholder="<?php echo $placeholder;?>"/>
					 <a class='iframe' onclick="this.href='settings.php?menu=tbspdempa.php&id=' + document.getElementById('empid').value + '&gid=<?php echo $groupid;?>'" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Shift"></a>
				 </td>
			</tr>-->
         <tr>
            <td height="5" colspan="4"></td>
          </tr>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="8" class="title_in_box2">Transfer Payment</td>
    </tr>
    <tr>
      <td height="5" colspan="8"></td>
    </tr>
    <tr>
      <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 1</strong></td>
      <td width="207" style="padding:0">
      <select name="bankid" id="bankid" class="select">
      <option value=""></option>
      <?php 
		  $sqlquery="SELECT * FROM `tbtbanka`";//
		  $Rquery=sql_query($sqlquery);
		  while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
			  $bank=$data['bankid'].",".$data['bankname'];
			  $bank_name=$data['bankname'];
			  $ya=(strtolower($bank)==strtolower($bankid))?"selected":""; 
			  echo "<option value='$bank' $ya>$bank_name</option>";
		  }
	  ?>
      </select>
      </td>
      <td width="59" align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td width="116" style="padding:0"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accnumber" value="<?php echo $accnumber; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="63" align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td width="113" style="padding:0"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accname" value="<?php echo $accname; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="89" align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td width="97" style="padding:0"><strong>
        <input name="salrypertrans" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px; display:none;" scope="row"><strong>Bank 2</strong></td>
      <td style="padding:0; display:none;" ><select name="bank2id" id="bank2id" class="select">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
				$bank=$data['bankid'].",".$data['bankname'];
				$bank_name=$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank2id))?"selected":""; 
				echo "<option value='$bank' $ya>$bank_name</option>";
			}
		?>
      </select></td>
      <td align="right" style="padding:0;display:none;"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td  style="padding:0;display:none;"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accnumber2" value="<?php echo $accnumber2; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0;display:none;"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0; display:none;"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accname2" value="<?php echo $accname2; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0; display:none;"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0; display:none;"><strong>
        <input name="salrypertrans2" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans2; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px;display:none;" scope="row"><strong>Bank 3</strong></td>
      <td style="padding:0; display:none;"><select name="bank3id" id="bank3id" class="select">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery, MYSQLI_ASSOC)){ 
				$bank=$data['bankid'].",".$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank3id))?"selected":""; 
				echo "<option value='$bank' $ya> $bank</option>";
			}
		?>
      </select></td>
      <td align="right" style="padding:0; display:none;"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td style="padding:0; display:none;"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accnumber3" value="<?php echo $accnumber3; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0; display:none;"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0; display:none;"><strong>
        <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="accname3" value="<?php echo $accname3; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0; display:none;"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0; display:none;"><strong>
        <input name="salrypertrans3" type="text" onkeyup='CleanSpecialChar(this.value,this);' onKeyPress="return NumberOnlyevent()" value="<?php echo $salrypertrans3; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="5" colspan="8"></td>
    </tr>
  </table>
</div>
<div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
  <table width="850" border="0" cellspacing="2" cellpadding="2" style="display:none;">
    <tr>
      <td height="30" colspan="4" class="title_in_box2">Insurance Information</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
    <tr>
      <td width="125" height="27"><strong>Insurance 1</strong></td>
      <td width="273"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insurance" value="<?php echo $insurance; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td width="162" style="padding:0"><strong>Insurance ID</strong></td>
      <td width="264" style="padding:0"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insuranceid" value="<?php echo $insuranceid; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 2</strong></td>
      <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insurance2" value="<?php echo $insurance2; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insurance2id" value="<?php echo $insurance2id; ?>" size="30" onKeyPress="return NumberNstring(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 3</strong></td>
      <td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insurance3" value="<?php echo $insurance3; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="insurance3id" value="<?php echo $insurance3id; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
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
			<?php
				if(strtolower($keico_username)<>"everyone"){
			?>
				<?php if($fnmu=='c'){ ?>
			<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();"/>
				<?php } ?>
			<?php
				}
			?>
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="back" value="Back to list" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistsalarya.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br />
        <br />
        <span style="color:#F00000;font-weight:bold;">* = Required
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Transfer Bank should value 100</span></span></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
  <br /><br />
  </form>
<script>$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>
