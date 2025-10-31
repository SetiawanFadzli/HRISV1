
<?php
	set_time_limit(3000);
	include "function_file/function_getsys.php";
	
	getSystem();
	
	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
$keico_username=getMyCookies("keico_username");

$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active' LIMIT 1";
$Rquery=sql_query($sqlquery);

while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
	$grpmenuaccessa=$data['grpmenuaccessa'];
	$grpcompaccessa=$data['grpcompaccessa'];
	$viewnotcomplete= $data['viewnotcomplete'];
	$viewallemployee= $data['viewallemployee'];
}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
<?php
	$toprocess=$_POST["toprocess"];
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==2){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}
	
	if($_POST["download1"]){
		if($_POST['toprocess']==1){
			$myfile="common/bin/Example Format Master Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==2){
			$myfile="common/bin/Example Format Master Salary.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==3){
			$myfile="common/bin/Example Format Contract.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==4){
			$myfile="common/bin/Example Format Family.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==5){
			$myfile="common/bin/Example Format Allowance.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==6){
			$myfile="common/bin/Example Format Taxsts.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==7){
			$myfile="common/bin/Example Format Training.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==8){
			$myfile="common/bin/Example Format Shift Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==9){
			$myfile="common/bin/Example Format Transport Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==13){
			
		}elseif($_POST['toprocess']==14){
			// echo "masuk sini";
			// exit;
			$myfile="common/bin/Example Format Payroll Component.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==15){
			// echo "masuk sini";
			// exit;
			$myfile="common/bin/Example Format Employee Schedule.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}
	}else if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		
		
		$yes=0;
		$no=0;
		$onlyinsert= $_POST['check_in'];
		if (isset($_POST["check_in"])) {
			$onlyinsert = "1";	
		}else {
			$onlyinsert = "0";
		}		
		//echo "insert : ".$onlyinsert;exit;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		//echo "import2"."-".$path." ".$type."<br/>";exit;
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			$n=0;
			$arr=array();
			$arr1=array();
			$arr2=array();
			$arr3=array();
			$arr4=array();
			$arr5=array();
			$arr6=array();
			$arr7=array();
			$arr8=array();
			$arr9=array();
			$arr10=array();
			$arr11=array();
			$arr12=array();
			$arr13=array();
			$arr14=array();
			$arr15=array();
			
			
			//companylist
			$query="select * from `tbtcompanya`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr1["id"][$n]=strtolower($r["companyid"]);
				$arr1["name"][$n]=strtolower($r["companyname"]);
				$arr1["full"][$n]=$r["companyid"] . "," . $r["companyname"];
				$arr1["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
			}// End Company List
			
			// Division List
			$query="select * from `tbtdivisiona`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr2["id"][$n]=strtolower($r["divisionid"]);
				$arr2["name"][$n]=strtolower($r["divisionname"]);
				$arr2["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
				$arr2["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);	
			}// End Division List
			
			
			
			// Dept List
			$query="select * from `tbtdepta`";
			$sql=@sql_query($query);				
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr3["id"][$n]=strtolower($r["deptid"]);
				$arr3["name"][$n]=strtolower($r["deptname"]);
				$arr3["full"][$n]=$r["deptid"] . "," . $r["deptname"];
				$arr3["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
			}// End Department List				
			
			// position list
			$query="select * from `tbtpositiona`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr4["id"][$n]=strtolower($r["positionid"]);
				$arr4["name"][$n]=strtolower($r["descr"]);
				$arr4["full"][$n]=$r["positionid"] . "," . $r["descr"];
				$arr4["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
			}// End Position List
			
			// Title List
			$query="select * from `tbttitlea`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr5["id"][$n]=strtolower($r["titleid"]);
				$arr5["name"][$n]=strtolower($r["titlename"]);
				$arr5["full"][$n]=$r["titleid"] . "," . $r["titlename"];
				$arr5["str"][$n]=strtolower($r["titleid"] . "," . $r["titlename"]);
			}// End Title List
			
			// Employee Status List
			$stids=array(1=>"1","2","3");
			$stnames=array(1=>"Contract","Permanent","Harian Lepas");//,"PHL","Not Active", "Probation", "Expatriate");				
			for ($i=1;$i<=4;$i++){
				$arr6["id"][$i]=strtolower($stids[$i]);
				$arr6["name"][$i]=strtolower($stnames[$i]);
				$arr6["full"][$i]=$stids[$i] . "," . $stnames[$i];
				$arr6["str"][$i]=strtolower($stids[$i] . "," . $stnames[$i]);
			}// End Employee Status List
			
			// Employee Category List
			$catids=array(1=>"1","2","3");
			$catnames=array(1=>"Staff","Operator","Harian Lepas");//,"Honorer","Expatriat");					
			for ($i=1;$i<=3;$i++){
				$arr7["id"][$i]=strtolower($catids[$i]);
				$arr7["name"][$i]=strtolower($catnames[$i]);
				$arr7["full"][$i]=$catids[$i] . "," . $catnames[$i];
				$arr7["str"][$i]=strtolower($catids[$i] . "," . $catnames[$i]);
			}// End Employee Category List
			
			$relid=array(1 => "1", "2", "3", "4", "5");//religion list
			$relnm=array(1 => "Islam", "Christian", "Catholic", "Hindu", "Buddha");
			for($i=1;$i<=5;$i++){
				$arr8["id"][$i]=strtolower($relid[$i]);
				$arr8["name"][$i]=strtolower($relnm[$i]);
				$arr8["full"][$i]=$relid[$i] . "," . $relnm[$i];
				$arr8["str"][$i]=strtolower($relid[$i] . "," . $relnm[$i]);
			}
			
			$genid=array(1 => "1", "2");//Genre List
			$gennm=array(1 => "Male", "Female");
			for($i=1;$i<=2;$i++){
				$arr9["id"][$i]=strtolower($genid[$i]);
				$arr9["name"][$i]=strtolower($gennm[$i]);
				$arr9["full"][$i]=$genid[$i] . "," . $gennm[$i];
				$arr9["str"][$i]=strtolower($genid[$i] . "," . $gennm[$i]);
			}
			
			$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
			$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
			for($i=1;$i<=10;$i++){
				$arr10["id"][$i]=strtolower($eduid[$i]);
				$arr10["name"][$i]=strtolower($eduname[$i]);
				$arr10["full"][$i]=$eduid[$i] . "," . $eduname[$i];
				$arr10["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
			}
			
			$otid=array(1 => "1", "2", "3");//Overtime List
			$otnm=array(1 => "No", "SPL", "Auto");
			for($i=1;$i<=3;$i++){
				$arr11["id"][$i]=strtolower($otid[$i]);
				$arr11["name"][$i]=strtolower($otnm[$i]);
				$arr11["full"][$i]=$otid[$i] . "," . $otnm[$i];
				$arr11["str"][$i]=strtolower($otid[$i] . "," . $otnm[$i]);
			}

			//currencylist
			$query="select * from `tbtcurrencya`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr12["id"][$n]=strtolower($r["currid"]);
				$arr12["name"][$n]=strtolower($r["currname"]);
				$arr12["full"][$n]=$r["currid"] . "," . $r["currname"];
				$arr12["str"][$n]=strtolower($r["currid"] . "," . $r["currname"]);
			}// End currencylist
				
			//Banklist
			$query="select * from `tbtbanka`";
			$sql=@sql_query($query);					
			while ($r=@sql_fetch_array($sql,MYSQLI_ASSOC)){
				$n++;
				$arr13["id"][$n]=strtolower($r["bankid"]);
				$arr13["name"][$n]=strtolower($r["bankname"]);
				$arr13["full"][$n]=$r["bankid"] . "," . $r["bankname"];
				$arr13["str"][$n]=strtolower($r["bankid"] . "," . $r["bankname"]);
			}// End Banklist
				
			//tax List
			$taxid=array(1 => "1", "2", "3", "4", "5", "6", "7", "8");
			$taxnm=array(1 => "K0", "K1", "K2", "K3", "TK0","TK1", "TK2", "TK3");
			for($i=1;$i<=8;$i++){
				$arr14["id"][$i]=strtolower($taxid[$i]);
				$arr14["name"][$i]=strtolower($taxnm[$i]);
				$arr14["full"][$i]=$taxid[$i] . "," . $taxnm[$i];
				$arr14["str"][$i]=strtolower($taxid[$i] . "," . $taxnm[$i]);
			}

			//tax methode 
			$tax2id=array(1 => "1", "2", "3");
			$tax2nm=array(1 => "gross", "Gross Up", "Nett");
			for($i=1;$i<=3;$i++){
				$arr15["id"][$i]=strtolower($tax2id[$i]);
				$arr15["name"][$i]=strtolower($tax2nm[$i]);
				$arr15["full"][$i]=$tax2id[$i] . "," . $tax2nm[$i];
				$arr15["str"][$i]=strtolower($tax2id[$i] . "," . $tax2nm[$i]);
			}
			
			$reliid=array(1 => "1", "2", "3", "4", "5");//religi List
			$reliname=array(1 => "Islam", "Kristen", "Khatolik", "Hindu", "Budha");
			for($i=1;$i<=5;$i++){
				$arr["id"][$i]=strtolower($reliid[$i]);
				$arr["name"][$i]=strtolower($reliname[$i]);
				$arr["full"][$i]=$reliid[$i] . "," . $reliname[$i];
				$arr["str"][$i]=strtolower($reliid[$i] . "," . $reliname[$i]);
			}
						
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="1"){
					$query="";
					$hal="Import Data Master Employee";				
					$maxdata=readMax();
						
					for ($j=0;$j<=58;$j++){						
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 1://user id
								$userid=trim($value[$j]);
								break;
							case 2:	// Pecah Nama Jika Ada
								$name=$value[$j];
								$name_ex=explode(" ",$name);
								$firstname=trim($name_ex[0]);
								$midname=trim($name_ex[1]);
								$lastname=trim($name_ex[2])." ".trim($name_ex[3])." ".trim($name_ex[4]);
								
								$firstname=str_replace(",","",$firstname);
								$firstname=str_replace("'","",$firstname);
								$midname==str_replace(",","",$midname);
								$midname==str_replace("'","",$midname);
								$lastname==str_replace(",","",$lastname);
								$lastname==str_replace("'","",$lastname);
								
								break;
							case 3:	// find company
								$value[$j]=findArray(trim($value[$j]), $arr1);
								$cmpny=trim($value[$j]);
								break;									
							case 4: 	// find division
								$value[$j]=findArray(trim($value[$j]), $arr2);	
								$dvi=trim($value[$j]);
								break;									
							case 5:		// find department
								$value[$j]=findArray(trim($value[$j]), $arr3);
								$dept=trim($value[$j]);
								break;									
							case 6:		// find Position
								$value[$j]=findArray(trim($value[$j]), $arr4);
								$emppos=trim($value[$j]);
								break;																					
							case 7: //Hire Date
								// $value[$j]=formatDate($value[$j]);
								//echo "361 =>".$empid." ".$value[$j]."<br/>";
								
								$thn=substr($value[$j],0,4);
								$bln=substr($value[$j],5,2);
								$tgl=substr($value[$j],8,2);
								// $bln==str_replace("-","",$bln);
								// $tgl==str_replace("-","",$tgl);
								$hireDate=$thn."-".$bln."-".$tgl;
								//echo "dt2 ".$thn." ".$bln." ".$tgl."<br>";exit;
								//$hireDate=formatDate($value[$j]);								
								// echo "dt2 ".$hireDate."<br>";
								break;	
							
							case 8:		// find employee status
								$value[$j]=strtolower($value[$j]);
								$value[$j]=findArray($value[$j], $arr6);
								$empsts=$value[$j];
								break;									
							case 9:	// find employee category
								$value[$j]=findArray($value[$j], $arr7);
								$empctg=$value[$j];
								break;	
							
							case 10: //group shift
								$groupshift=trim($value[$j]);
								break;
							case 11: //Scedule
								$scedule=trim($value[$j]);
								break;
							case 12: //Annual Leave								
								$leaveann=($value[$j]);
								break;
							case 13: //leave credit
								$leavecrd=trim($value[$j]);
								break;
							case 14: //leave max
								$leavemax=trim($value[$j]);
								break;
							
							case 15:	// NPWP  
								if ($value[$j]=="#N/A") {
									$NPWPEmp="";
								}else{
									$NPWPEmp=trim($value[$j]);
								}
								break;
							
							case 16: //  currency
								if ($value[$j]=="IDR") {
									$curr="Rp";
								}else{
									$curr=trim($value[$j]);
								}
								$curr=findArray($curr, $arr12);
								break;
							case 17:	// find tax status
								if(substr(strtolower($value[$j]), 0, 1) == "t"){
									$numchild=intval(substr(strtolower($value[$j]), 2, 1));
									$emptaxa="TK".$numchild;
									$emptax=findArray(trim($emptaxa), $arr14);
								}else{
									$numchild=intval(substr(strtolower($value[$j]), 1, 1));
									$emptaxa="K".$numchild;
									$emptax=findArray(trim($emptaxa), $arr14);
								}
								if(substr(strtolower($value[$j]), 0, 1) == "t"){
									$maritalid="1,Single";
								}else{
									$maritalid="2,Married";
								}								
								//$value[$j]=findArray($emptax, $arr14);
								//$emptax=trim($value[$j]);
								//echo $emptax;exit;
								break;							
							case 18: //email
								$email=trim($value[$j]);
								break;
							case 19: //nama bank 1
								$value[$j]=findArray(trim($value[$j]), $arr13);
								$empbanknm1=trim($value[$j]);
								break;
							case 20:	// norek 1
								$empbankrk1=trim($value[$j]);
								break;
							case 21: //nama acc 1
								$empaccnm1=trim($value[$j]);
								break;	
							
							case 22:	// find employee tax methode
							
								$value[$j]=findArray(trim($value[$j]), $arr15);
								$taxmtd=trim($value[$j]);
								if($taxmtd==""){$taxmtd="1,gross";}
								break;

							case 23: //relid
								if (strtolower($value[$j])=="kristian") {
									$value[$j]="christian";
								}
								$religid=findArray(trim($value[$j]), $arr8);
								break;								
							case 24: //tempat lahir
								$birthplace=trim($value[$j]);
								break;
							case 25: //tgl lahir							
								if ($value[$j]=="#N/A") {
									$birthdate="";
								
									$thn=substr($value[$j],0,4);
									$bln=substr($value[$j],5,2);
									$tgl=substr($value[$j],8,2);
									$birthdate=$thn."-".$bln."-".$tgl;
									//$birthdate=formatDate($value[$j]);
								}
								break;
							case 26:	// find sex status
								if((substr(strtolower($value[$j]), 0, 1) == "m") ||(substr(strtolower($value[$j]), 0, 1) == "l")){
									$empsexa="Male";
								}else if((substr(strtolower($value[$j]), 0, 1) == "f") || (substr(strtolower($value[$j]), 0, 1) == "p")){
									$empsexa="Female";
								}
								$empsex=findArray($empsexa, $arr9);
								$empsex=trim($empsex);
								break;
							
							case 27: //current address
								$alamat=trim($value[$j]);
								$alamat==str_replace(",","",$alamat);
								$alamat==str_replace("'","",$alamat);
								break;
							
							case 28: //current address
								$alamatktp=trim($value[$j]);
								$alamatktp==str_replace(",","",$alamatktp);
								$alamatktp==str_replace("'","",$alamatktp);
								break;
							case 29: //ktp
								$empktp=trim($value[$j]);
								break;
							
							case 30: //homehp 
								$homehp=trim($value[$j]);
								break;							
							case 31: //BPJS Tenaga kerja
								if ($value[$j]=="#N/A") {
									$bpjstk="";
								}else{
									$bpjstk=trim($value[$j]);
								}
								break;	
							case 32: //Tgl kepesertaan tk
								$thn=substr($value[$j],-4);
								$bln=substr($value[$j],3,2);
								$tgl=substr($value[$j],0,2);
								$bln==str_replace("-","",$bln);
								$tgl==str_replace("-","",$tgl);
								$datetk=$thn."-".$bln."-".$tgl;
								//$datetk=formatDate($value[$j]);
								break;	
							case 33: //BPJS kesehatan
								if ($value[$j]=="#N/A") {
									$bpjsks="";
								}else{
									$bpjsks=trim($value[$j]);
								}
								break;
							case 34: //koperasi id 
								$union=trim($value[$j]);
								break;							
							case 35: //payment
								$pay=trim($value[$j]);
								if (strtolower($pay)=="transfer"){
									$pay="2,Transfer";
								}else{
									$pay="1,Cash";
								}
								
								break;							
							case 36: //TGL JOIN FIRST
								if (trim($value[$j])=="") {
									$tgljoin1=$hireDate;
								}else{
									$thn=substr($value[$j],0,4);
									$bln=substr($value[$j],5,2);
									$tgl=substr($value[$j],8,2);
									//$bln==str_replace("-","",$bln);
									//$tgl==str_replace("-","",$tgl);
									$tgljoin1=$thn."-".$bln."-".$tgl;
									//$tgljoin1=formatDate(trim($value[$j]));
								}
								break;							
							case 37: //Tgl resign
								if($value[$j]<>""){
									$thn=substr($value[$j],-4);
									$bln=substr($value[$j],3,2);
									$tgl=substr($value[$j],0,2);
									$bln==str_replace("-","",$bln);
									$tgl==str_replace("-","",$tgl);
									$resigndate=$thn."-".$bln."-".$tgl;
									//$resigndate=formatDate($value[$j]);
								}else{
									$resigndate="";
								}
								break;	
							case 38: //status pegawai
								$active=trim($value[$j]);
								break;							
							default: 
								break;									
						}
					}							

					$s="select * from tbempinfa where companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$num=sql_num_rows($q);
						
					if(($num + 1) >= $maxdata){//Pengecekan pada table MAX DATA
						$msg="Reject by system. Employee data has reached the maximum.";
					}else{
						$msg="";
						if(!empty($value[0])){
							
							$query="select * from `tbempinfa` where `tbempinfa`.`empid`='$userid'";
							$sql=@sql_query($query);
							$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
							if(!$r){						
								$query="INSERT INTO `tbempinfa` (`empid`,`NIK`,`userid`,`firstname`,`midname`,`lastname`,`companyid`,`divisionid`, ";
								$query.="`deptid`,`positionid`,`hiredate`,`empstsid`,`empcatid`,`shiftid`,`groupid`,`annualleave`, ";
								$query.="`leavecredits`,`maxcredits`,`taxid`,`currid`,`email`,`bankid`,`accnumber`,`accname`,`taxmethodid`, ";
								$query.="`jamsostek`,`bpjs`,`ovrautoid`,`readertype`,`bolattendance`,`typepayment`,`astekcalc`,`updated`, ";
								$query.="`username`,`resigndate`,`maritalcid`,`unionid`,`pointofdate`,`empactive`) VALUES (";
								$query.="'$userid','$empid','$userid','$firstname','$midname', '$lastname','$cmpny','$dvi','$dept','$emppos', ";
								$query.="'$hireDate','$empsts','$empctg','$groupshift','$scedule','$leaveann','$leavecrd','$leavemax', ";
								$query.="'$NPWPEmp','$curr','$email','$empbanknm1','$empbankrk1','$empaccnm1','$taxmtd','$bpjstk','$bpjsks', ";
								$query.="'2,SPL','3','1,Yes','$pay','PPH21-Jakarta','$now', '$keico_username', '$resigndate', ";
								$query.="'$maritalid','$unionid','$tgljoin1','$active')";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query);
							}else{
								if ($onlyinsert=="0") {
									$query="update `tbempinfa` set `firstname`='$firstname',`midname`='$midname',`lastname`='$lastname', ";
									$query.="`userid`='$userid',`NIK`='$empid',`companyid`='$cmpny',`divisionid`='$dvi',`deptid`='$dept',`positionid`='$emppos',";
									$query.="`hiredate`='$hireDate',`empstsid`='$empsts',`empcatid`='$empctg',`shiftid`='$groupshift', ";
									$query.="`groupid`='$scedule',`annualleave`='$leaveann',`leavecredits`='$leavecrd',`maxcredits`='$leavemax',";
									$query.="`maritalcid`='$emptax',`jamsostek`='$bpjstk',`taxid`='$NPWPEmp',`currid`='$curr',`taxmethodid`='$taxmtd',";
									$query.="`email`='$email',`bankid`='$empbanknm1',`accnumber`='$empbankrk1',`accname`='$empaccnm1', ";
									$query.="`ovrautoid`='2,SPL',`astekcalc`='PPH21-Jakarta',`unionid`='$unionid',`pointofdate`='$tgljoin1', ";
									$query.="`resigndate`='$resigndate',`empactive`='$active' WHERE `empid`='$userid'";
									
									//echo $query."<br/>";exit;
									$hasil = @sql_query($query); 
								}
							}

							// jika proses insert data sukses, maka counter $sukses bertambah
							// jika gagal, maka counter $gagal yang bertambah 
							if ($hasil){
								$yes++;
															
								// simpan status pajak
								if ($emptax<>"") {								
									$sdate='2019-01-01';
									$query="select * from `tbemptaxstatusa` where `empid`='$userid' and `datet`='$sdate'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) ";
										$s.=" VALUES('$userid','$emptax','$sdate','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$emptax',`datet`='$sdate',`updated`='$now' ";
											$s.=" WHERE `empid`='$userid' and `datet`='$sdate'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}//tbl tbemptaxstatusa
									
								// tbl tbemppersinfa
								$query="select * from `tbemppersinfa` where `tbemppersinfa`.`empid`='$userid'";
								$sql=@sql_query($query);
								$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
								if(!$r){
									$s="INSERT INTO `tbemppersinfa` (`empid`,`firstname`,`midname`,`lastname`,`maritalid`,`citizenid`,`birthday`, ";
									$s.="`hometown`,`genderid`,`address1`,`nationality`,`relid`,`homehp`,`height`,`weight`,`blood`, ";
									$s.="`numofchild`,`updated`, `username`,`address2`) VALUES ('$userid','$firstname','$midname','$lastname','$maritalid', ";
									$s.="'$empktp','$birthdate','$birthplace','$empsex','$alamat','Indonesia','$religid','$homehp','0', ";
									$s.="'0','0','$numchild','$now','$keico_username','$alamatktp')"; 
									//echo $s."<br/>";//exit;
									sql_query($s);	
								}else{
									if ($onlyinsert=="0") {
										$s="UPDATE `tbemppersinfa` SET `firstname`='$firstname',`midname`='$midname',`lastname`='$lastname',`birthday`='$birthdate', ";
										$s.="`genderid`='$empsex',`address1`='$alamat',`maritalid`='$maritalid',`numofchild`='$numchild', ";
										$s.="`citizenid`='$empktp',`hometown`='$birthplace',`nationality`='Indonesia',`relid`='$religid', ";
										$s.="`updated`='$now',`username`='$keico_username',`address2`='$alamatktp' WHERE `empid`='$userid'";
										//echo $s."<br/>";//exit;
										sql_query($s);	
									}
								}//tbl tbemppersinfa
								
								// tbl tbemptransfera
								$notransfer="TRA";
								$notransfer.=date('YmdHis');
								$ix++;
								$notransfer.=$ix;
								//echo "no : ".$notransfer."<br/>";//exit;
								$tptransfer="transfer";
								$query="select * from `tbemptransfera` where `tbemptransfera`.`empid`='$userid' and `tbemptransfera`.date_active='$hireDate'";
								$sql=@sql_query($query);
								$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
								if(!$r){						
									$s="INSERT INTO `tbemptransfera` (empid,notransfer,date_active,type_transfer,new_companyid,new_divisionid,
										new_deptid,new_positionid,new_level,new_grade,new_place,reason,approved,date_acc,acc_name,updated,username) 
										values ('$userid','$notransfer','$hireDate','$tptransfer','$cmpny','$dvi','$dept','$emppos','',
										'','','','C','".date('Y-m-d')."','$keico_username','".date('Y-m-d')."','$keico_username')";
									
									//echo $s."<br/>";//exit;
									sql_query($s);	
								}else{
									if ($onlyinsert=="0") {
										$s="UPDATE `tbemptransfera` SET `new_companyid`='$cmpny',`new_divisionid`='$dvi',`new_deptid`='$dept', ";
										$s.="`new_positionid`='$emppos',`new_level`='',`new_grade`='',`new_place`='', ";
										$s.="`date_acc`='".date('Y-m-d')."',`acc_name`='$keico_username', ";
										$s.="`updated`='$now',`username`='$keico_username' WHERE `empid`='$userid' and date_active='$hireDate'";
										
										//echo $s."<br/>";//exit;
										sql_query($s);	
									}
								}//tbl tbemptransfera
									
								// tbl tbempfamilya								
								if ($wife<>"" ) {								
									$query="select * from `tbempfamilya` where `empid`='$userid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempfamilya` (`empid`,`name_family`,`status_family`,`tgl_input`,`updated`,`username`) ";
										$s.=" VALUES('$userid','$wife','Wife','$now','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempfamilya` SET `name_family`='$wife',`username`='$keico_username',`updated`='$now' WHERE `empid`='$userid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}
								if ($child1<>"" ) {								
									$query="select * from `tbempfamilya` where `empid`='$userid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempfamilya` (`empid`,`name_family`,`status_family`,`tgl_input`,`updated`,`username`) ";
										$s.=" VALUES('$userid','$child1','Children','$now','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempfamilya` SET `name_family`='$child1',`username`='$keico_username',`updated`='$now' WHERE `empid`='$userid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}
								if ($child2<>"" ) {								
									$query="select * from `tbempfamilya` where `empid`='$userid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempfamilya` (`empid`,`name_family`,`status_family`,`tgl_input`,`updated`,`username`) ";
										$s.=" VALUES('$userid','$child2','Children','$now','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempfamilya` SET `name_family`='$child2',`username`='$keico_username',`updated`='$now' WHERE `empid`='$userid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}
								if ($child3<>"" ) {								
									$query="select * from `tbempfamilya` where `empid`='$empid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempfamilya` (`empid`,`name_family`,`status_family`,`tgl_input`,`updated`,`username`) ";
										$s.=" VALUES('$empid','$child3','Children','$now','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempfamilya` SET `name_family`='$child3',`username`='$keico_username',`updated`='$now' WHERE `empid`='$empid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}
								//tbl tbempfamilya
								
								//tbl tbempemergencya
								if ($emcname<>"" ) {								
									$query="select * from `tbempemergencya` where `empid`='$userid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempemergencya` (`empid`,`name_family`,`telpnum`,`updated`,`username`,`status_family`) ";
										$s.=" VALUES('$empid','$emcname','$emchp','$now','$keico_username','$stsfamily')";	
										//echo $s."<br/>";//exit;
										sql_query($s);										
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempemergencya` SET `name_family`='$emcname',telpnum`='$emchp',status_family`='$stsfamily',`username`='$keico_username',`updated`='$now' WHERE `empid`='$empid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}//tbl tbempemergencya

								//tbl  tbempeducationa
								if ($schollvl<>"" ) {								
									$query="select * from `tbempeducationa` where `empid`='$empid'";
									$sql=@sql_query($query);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
									if(!$r){									
										$s="INSERT INTO `tbempeducationa` (`empid`,`eduid`,`schooln`,`descr`,`updated`,`username`) ";
										$s.=" VALUES('$empid','$schollvl','$scholname','$scholdescr','$now','$keico_username')";	
										//echo $s."<br/>";//exit;
										sql_query($s);			
										if ($scholname2<>"") {
											$s="INSERT INTO `tbempeducationa` (`empid`,`eduid`,`schooln`,`descr`,`updated`,`username`) ";
											$s.=" VALUES('$empid','$schollvl','$scholname2','$scholdescr2','$now','$keico_username')";	
											//echo $s."<br/>";//exit;
											sql_query($s);			
										}
									}else{
										if ($onlyinsert=="0") {
											$s="UPDATE `tbempeducationa` SET `eduid`='$schollvl',schooln`='$scholname',descr`='$scholdescr',`username`='$keico_username',`updated`='$now' WHERE `empid`='$empid'";
											//echo $s."<br/>";//exit;
											sql_query($s);	
										}
									}
								}//tbl  tbempeducationa

							}//hasil
						} //jika isi excell tidak kosong
					}//max data
					
				}
				
				if ($toprocess=="2"){ //salary employee
					$query="";
					$hal="Import Data Master Employee Salary";	
					
					// echo "masuk sini";
					// exit;
					
					for ($j=0;$j<=25;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://Gaji 
								$samount=trim($value[$j]); 
								$samount=encrypt($samount);
								break;
							case 3:	//tahun
								$sdate=formatDate($value[$j]);
								break;
							case 4: //Grade Salary
								$gradeSalary=trim($value[$j]);
								break;
							case 5:
								$currency=trim($value[$j]);
								
								// echo "821 =>".$currency."<br/>";
								if(strtolower($currency)=="idr"){
									$currency="RP,Rupiah";
									$KURS="RP,Rupiah";
								}else{
									$currency="USD,United States Dollar";
									$KURS="USD,United States Dollar";
									// echo "828 =>".$currency."<br/>";
								}
								$currency="RP,Rupiah";
								break;
							case 6:
								$paymentType=trim($value[$j]);
								
								if(strtolower($paymentType)=="cash"){
									$paymentType="1,cash";
								}
								
								if(strtolower($paymentType)=="transfer"){
									$paymentType="2,transfer";
								}
								
								break;
							case 7:
								$NPWP=trim($value[$j]);
								break;
							case 8:
								$dateNpwp=formatDate($value[$j]);
								break;
							case 9:
								$bpjsKetenagakerjaan=trim($value[$j]);
								break;
							case 10:
								$bpjsKesehatan=trim($value[$j]);
								break;
							case 11:
								$taxStatus=trim($value[$j]);
								list($t1,$t2)=explode("/",$taxStatus);
								
								if($t2<>""){
									$taxStatus=$t1.$t2;
								}else{
									$taxStatus=$t1;
								}	
								break;
							case 12:
								$dateTaxStatus=formatDate($value[$j]);
								break;
							case 13:
								$payrollComponent=trim($value[$j]);
								break;
							case 14:
								$carAllowance=trim($value[$j]);
								
								$S_carAll="SELECT * FROM `tbpaycaralwa` WHERE `ammount`='$carAllowance'";
								$Q_carAll=sql_query($S_carAll);
								$D_carAll=sql_fetch_array($Q_carAll,MYSQLI_ASSOC);
								
								$carAllowance=$D_carAll['carid'];
								
								break;
							case 15:
								$pph21Parameter=trim($value[j]);
								break;
							case 16:
								$commAllowance=trim($value[$j]);
								
								$S_comAll="SELECT * FROM `tbpaycomalwa` WHERE `ammount`='$commAllowance'";
								$Q_comAll=sql_query($S_comAll);
								$D_comAll=sql_fetch_array($Q_comAll,MYSQLI_ASSOC);
								
								$commAllowance=$D_comAll['comid'];
								break;
							case 17:
								$taxMethod=trim($value[$j]);
								
								if(strtolower($taxMethod)=="gross"){
									$taxMethod="1,Gross";
								}
								if(strtolower($taxMethod)=="gross up"){
									$taxMethod="2,Gross Up";
								}
								if(strtolower($taxMethod)=="nett"){
									$taxMethod="3,Nett";
								}
								break;
							case 18:
								$transportAllowance=trim($value[$j]);
								
								$S_transAll="SELECT * FROM `tbpaytransa` WHERE `fixamount`='$transportAllowance'";
							
								$Q_transAll=sql_query($S_transAll);
								$D_transAll=sql_fetch_array($Q_transAll,MYSQLI_ASSOC);
								
								$transportAllowance=$D_transAll['transid'];
								break;
							case 19:
								$overtimeGroup=trim($value[$j]);
								break;
							case 20:
								$thrPayment=trim($value[$j]);
								list($th,$th2)=explode("THR",$thrPayment);
								$thrPayment=$th2;
								break;
							case 21:
								$bank=trim($value[$j]);
								
								$S_bank="SELECT * FROM `tbtbanka` WHERE `bankid`='$bank'";
								$Q_bank=sql_query($S_bank);
								$D_bank=sql_fetch_array($Q_bank,MYSQLI_ASSOC);
								
								$bank=$D_bank['bankid'].",".$D_bank['bankname'];
								break;
							case 22:
								$bankNumber=trim($value[$j]);
								break;
							case 23:
								$bankName=trim($value[$j]);
								break;
							default: 
								break;									
						}
					}
					
					if($empid=="201500591"){
						//echo "1004 =>".$carAllowance."<br/>";
					}
					
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					
					if($r){
						if(!empty($value[0])){
							$samountold="0";
							$samountold=encrypt($samount);
							$query="select * from `tbempprssalarya` where `date`='$sdate' and `empid`='$empid' ORDER BY `date` DESC";
							$sql=@sql_query($query);
							$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
							
							if($samount<>"" && $samount<>"0"){
								if(!$r){						
									$query="INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`,`date`, `status`, `gradeid`, `kurs`) VALUES ('$empid', '$samountold', '$samount', '$sdate', '1', '$gradeSalary', '$KURS')";
									
									$hasil = @sql_query($query);
								}else{
									if ($onlyinsert=="0") {
										$query="UPDATE `tbempprssalarya` SET `salarynew`='$samount',`status`='1', `gradeid`='$gradeSalary', `kurs`='$KURS' WHERE `empid`='$empid' and `date`='$sdate'";
										// echo $query."<br/>";exit;
										$hasil = @sql_query($query); 
									}
								}

								// jika proses insert data sukses, maka counter $sukses bertambah
								// jika gagal, maka counter $gagal yang bertambah 
								if ($hasil){
									$yes++;
									$sql="select * from `tbemppersinfa` where `empid`='$empid'";
									$sql=@sql_query($sql);
									$r=@sql_fetch_array($sql,MYSQLI_ASSOC);										
								}//hasil
							}
							
							
							
							UPDATE_TAX_STATUS($empid,$taxStatus,$dateTaxStatus);
							
							
							
							$SET="";
							
							$S="UPDATE `tbempinfa` SET ";
							
							if($currency<>"" && $currency<>"0"){
								$SET=" `currid`='".$currency."'";
							}
							
							if($paymentType<>"" && $paymentType<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `typepayment`='".$paymentType."'";
							}
							
							if($NPWP<>"" && $NPWP<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `taxid`='".$NPWP."'";
							}
							// echo "939 =>".$dateNpwp."<br/>";
							if($dateNpwp<>"" && $dateNpwp<>"0" && $dateNpwp<>"0000-00-00"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `registerdate`='".$dateNpwp."'";
							}
							
							if($bpjsKetenagakerjaan<>"" && $bpjsKetenagakerjaan<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `jamsostek`='".$bpjsKetenagakerjaan."'";
							}
							
							if($bpjsKesehatan<>"" && $bpjsKesehatan<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `bpjs`='".$bpjsKesehatan."'";
							}
							
							if($payrollComponent<>"" && $payrollComponent<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `paygrpid`='".$payrollComponent."'";
							}
							
							if($carAllowance<>"" && $carAllowance<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `carid`='".$carAllowance."'";
							}
							
							if($pph21Parameter<>"" && $pph21Parameter<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `astekcalc`='".$astekcalc."'";
							}
							
							if($commAllowance<>"" && $commAllowance<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `tunjangan_komunikasi`='".$commAllowance."'";
							}
							
							if($taxMethod<>"" && $taxMethod<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `taxmethodid`='".$taxMethod."'";
							}
							
							if($transportAllowance<>"" && $transportAllowance<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `transportid`='".$transportAllowance."'";
							}
							
							if($overtimeGroup<>"" && $overtimeGroup<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `otid`='".$overtimeGroup."'";
							}
							
							if($thrPayment<>"" && $thrPayment<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `paythrid`='".$thrPayment."'";
							}
							
							if($bank<>"" && $bank<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `bankid`='".$bank."'";
							}
							
							if($bankNumber<>"" && $bankNumber<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `accnumber`='".$bankNumber."'";
							}

							if($bankName<>"" && $bankName<>"0"){
								if($SET<>""){
									$SET.=",";
								}
								$SET.=" `accname`='".$bankName."'";
							}
							
							$S.=$SET . " ,`salrypertrans`='100' WHERE `empid`='".$empid."'";
							$hasil=sql_query($S);
							if($hasil){
								$yes++;
							}
						} //jika isi excell tidak kosong
					}//jika di employee salary ada
					
				}
				
				if ($toprocess=="3"){ //contract employee
					$query="";
					$hal="Import Data Master Employee Contract";				
					
					for ($j=0;$j<=7;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 3://in kontrak
								$thn=substr($value[$j],-4);
								$bln=substr($value[$j],3,2);
								$tgl=substr($value[$j],0,2);
								$bln==str_replace("-","",$bln);
								$tgl==str_replace("-","",$tgl);
								$datefr=$thn."-".$bln."-".$tgl;
								//$datefr=formatDate($value[$j]);
								break;
							case 4:	//out kontrak
								$thn=substr($value[$j],-4);
								$bln=substr($value[$j],3,2);
								$tgl=substr($value[$j],0,2);
								$bln==str_replace("-","",$bln);
								$tgl==str_replace("-","",$tgl);
								$datetl=$thn."-".$bln."-".$tgl;
								//$datetl=formatDate($value[$j]);
								break;									
							case 6:	//keterangan kontrak
								$descr=trim($value[$j]);
								break;									
							case 7:	//nomor kontrak
								$nocontract=trim($value[$j]);
								break;									
							default: 
								break;									
						}
					}
					
					//$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$s="select * from tbempinfa where `empid`='$empid' ";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){
						if(!empty($value[0])){
							//$empid_ex=explode("-",$empid);
							//$nocontract=str_replace("-","",$datefr)."_".$empid_ex[1];
							//$nocontract=$nocon;
							$empstsid="1,Contract";
							
							//echo " no contract : ".$datefr."<br/>";
							//echo " no contract : ".$nocontract."<br/>";exit;

							$query="select * from `tbempappointltra` where `empid`='$empid' AND `nocontract`='$nocontract' AND `datefr`='$datefr' AND `datetl`='$datetl'";
							//echo $query."<br/>";exit;
							$sql=@sql_query($query);
							$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
							if(!$r){						
								$query="INSERT INTO `tbempappointltra` (`empid`,`nocontract`, `datet`, `empstsid`, `datefr`, `datetl`,
								`updated`, `username`, `flags`, `descr`) VALUES ('$empid','$nocontract', '$datefr', '$empstsid', '$datefr',
								'$datetl','$now', '$keico_username','1','$descr')";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query);
							}else{
								$query="UPDATE `tbempappointltra` SET `empid`='$empid', `nocontract`='$nocontract', `datet`='$datefr', `datefr`='$datefr', `datetl`='$datetl', `empstsid`='$empstsid',`updated`='$now', `username`='$keico_username', `flags`='0' WHERE `empid`='$empid' AND `nocontract`='$nocontract' AND `datefr`='$datefr' AND `datetl`='$datetl'";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query); 
							}

							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada				
				
				}if ($toprocess=="4"){ //family employee
					$query="";
					$hal="Import Data Master Employee Family";				
					$isi=0;
					for ($j=0;$j<=6;$j++){
						switch ($j) {
							case 0: 	//nik
								$empid=trim($value[$j]);
								break;
							case 1 :	//nama fmly
								$namefamily=trim($value[$j]);															
								break;
							case 2 :	//status
								$statusfamily=trim($value[$j]);
								break;									
							case 3:		//tgl lahir 
								$thn=substr($value[$j],-4);
								$bln=substr($value[$j],3,2);
								$tgl=substr($value[$j],0,2);
								$bln==str_replace("-","",$bln);
								$tgl==str_replace("-","",$tgl);
								$datefamily=$thn."-".$bln."-".$tgl;
								//$datefamily=formatDate($value[$j]);
								break;									
							case 4:		//gender
								if((substr(strtolower($value[$j]), 0, 1) == "m") ||(substr(strtolower($value[$j]), 0, 1) == "l")){
									$empsexa="1,Male";
								}else if((substr(strtolower($value[$j]), 0, 1) == "f") || (substr(strtolower($value[$j]), 0, 1) == "p")){
									$empsexa="2,Female";
								}
								$sexfamily=$empsexa;//trim($value[$j]);															
								break;
							case 5 :	//hp
								$hpfamily=trim($value[$j]);
								break;									
							case 6 :	//address
								$addresfamily=trim($value[$j]);															
								break;									
							default: 
								break;									
						} //end select
					} //end for	family
					
					$s="select * from tbempinfa where `empid`='$empid'";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){	
						//echo $datefamily." - ".$sexfamily." ".$hpfamily."<br/>";
						if (($namefamily<>"") && ($statusfamily<>"")){
							$query1="select * from `tbempfamilya` where `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$statusfamily'";
							$sql=@sql_query($query1);
							$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
							if(!$r){						 
								$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `born`,
								`address`,`telpnum`,`sex`,`updated`,`username`, `tgl_input`) VALUES ('$empid', 
								'$namefamily', '$statusfamily', '$datefamily', '$addresfamily','$hpfamily',
								'$sexfamily','$now','$keico_username', '$now')";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query);
							}else{
								$query="UPDATE `tbempfamilya` SET `updated`='$now', `username`='$keico_username', 
								`name_family`='$namefamily', `status_family`='$statusfamily', `born`='$datefamily', 
								`address`='$addresfamily',`telpnum`='$hpfamily',`sex`='$sexfamily' 
								WHERE `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$statusfamily' ";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query); 
							}
						}

						if ($hasil){
							$yes++;
						}//hasil
					} //if tbempinfa									

				}if ($toprocess=="5"){ //employee trining //allowance title
					$query="";
					$hal="Import Data Master Employee Allowance";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://title 
								$payjobid=trim($value[$j]); 
								$payjobid=str_replace("0","",$payjobid);
								break;
							case 3:	//fungtion								
								$fanctgrp_allw=trim($value[$j]); 
								$fanctgrp_allw=str_replace("0","",$fanctgrp_allw);
								break;
							case 4:	//family								
								$payfamid=trim($value[$j]); 
								$payfamid=str_replace("0","",$payfamid);
								break;
							case 5:	//port office								
								$payportid=trim($value[$j]); 
								$payportid=str_replace("0","",$payportid);
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						if(!empty($value[0])){														
							$query="UPDATE `tbempinfa` SET `payjobid`='$payjobid',`fanctgrp_allw`='$fanctgrp_allw', ";
							$query.="`payfamid`='$payfamid',`portoffgrp_allw`='$payportid' WHERE `empid`='$empid' ";
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="6"){ //employee shift //tax status
					$query="";
					$hal="Import Data Master Employee tax";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://taxsts 
								$emptax=trim($value[$j]); 
								if((substr(strtolower($emptax), 0, 2) == "tk") && (strlen($emptax)==2)){
									$emptax="TK0";
								}else{
									$emptax=trim($value[$j]);
								}
								$emptax=findArray($emptax, $arr14);
								$emptax=$emptax;
								//echo $emptax." ";
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						$sdate='2016-01-01';
						$query="select * from `tbemptaxstatusa` where `empid`='$empid' and `datet`='$sdate'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
						if(!$r){									
							$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) ";
							$s.=" VALUES('$empid','$emptax','$sdate','$now','$keico_username')";
							$hasil = sql_query($s);										
						}else{
							if ($onlyinsert=="0") {
								$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$emptax',`datet`='$sdate',`updated`='$now' ";
								$s.=" WHERE `empid`='$empid' and `datet`='$sdate'";
								$hasil = sql_query($s);	
							}
						}
								
							if ($hasil){
								$yes++;
							}//hasil					
					}//jika di employee ada
				

				}if ($toprocess=="7"){ //employee religion //training
					$query="";
					$hal="Import Data Master Employee Religion";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: //nik = userid
								$empid=trim($value[$j]);
								break;
							case 2://religi 
								$value[$j]=findArray($value[$j], $arr);
								$religi=trim($value[$j]); 
								$religi=($religi=="")?"":$religi;
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbemppersinfa where `empid`='$empid'";
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						if(!empty($value[0])){
							//$empid=$r["empid"];
							$query="UPDATE `tbemppersinfa` SET `relid`='$religi' WHERE `empid`='$empid' ";
							
							//echo $query."<br/>";//exit;
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp religi
					
				}if ($toprocess=="8"){ //employee education
					$query="";
					$hal="Import Data Master Employee Education";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: //nik = userid
								$empid=trim($value[$j]);
								break;
							case 2://tamatan 
								$educateid=trim($value[$j]); 
								$educateid==($educateid=="")?"":$educateid;
								break;
							case 3://nama scool 
								$educatename=trim($value[$j]); 
								$educatename==($educatename=="")?"":$educatename;
								break;
							default: 
								break;									
						}
					}
					if(!empty($value[0])){			
						$s="select * from `tbempeducationa` where `empid`='$empid' ";
						
						$q=sql_query($s);
						$r=sql_fetch_array($q,MYSQLI_ASSOC);
						if($r){						
							
								//$empid=$r["empid"];
								$query="UPDATE `tbempeducationa` SET `eduid`='$educateid',`schooln`='$educatename' WHERE `empid`='$empid' ";
								
								//echo $query."<br/>";//exit;
								$hasil = sql_query($query); 
									
								if ($hasil){
									$yes++;
								}//hasil
						} else{
								$query="INSERT INTO `tbempeducationa` (`empid`,`eduid`, `schooln`, `updated`, `username`) VALUES ('$empid','$educateid', '$educatename', '$now', '$keico_username')";
								
								//echo $query."<br/>";exit;
								$hasil = @sql_query($query);
								if ($hasil){
									$yes++;
								}//hasil
							
						}//jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp edu

				}if ($toprocess=="9"){ //employee email
					$query="";
					$hal="Import Data Master Employee email";				
					//echo "9 ".$hal."<br/>";
					
					for ($j=0;$j<=8;$j++){ //0:empid,1:nama,2:emailempid,3:empidspv,4:namaspv,5:emailspv,6:empidnotif,7:namanotif,8;emailnotif
						switch ($j) {
							case 0: //nik = empid
								$empid=trim($value[$j]);
								break;
							case 2://emailempid 
								$emailempid=trim($value[$j]); 
								break;
							case 3://empidspv 
								$empidspv=trim($value[$j]); 
								break;
							case 5://emailspv 
								$emailspv=trim($value[$j]); 
								break;
							case 6://empidnotif 
								$empidnotif=trim($value[$j]); 
								break;
							case 8://emailnotif 
								$emailnotif=trim($value[$j]); 
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					//echo "9 ".$s."<br/>";
					
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						if(!empty($value[0])){
							$empid=$r["empid"];
							$query="UPDATE `tbempinfa` SET `email`='$emailempid',`supervisor`='$empidspv',`spv_email`='$emailspv',`notif_name`='$empidnotif', ";
							$query.="`notif_email`='$emailnotif' WHERE `empid`='$empid' ";
							
							//echo $query."<br/>";exit;
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="10"){ //employee resign
					$query="";
					$hal="Import Data Master Employee Resign";				
					//echo "9 ".$hal."<br/>";
					
					for ($j=0;$j<=8;$j++){ //1:nik,5:tgl out
						switch ($j) {
							case 1://nik = empid
								$nik=trim($value[$j]); 
								break;
							case 5://tgl out 
								$thn=substr($value[$j],-4);
								$bln=substr($value[$j],3,2);
								$tgl=substr($value[$j],0,2);
								$bln==str_replace("-","",$bln);
								$tgl==str_replace("-","",$tgl);
								$tglout=$thn."-".$bln."-".$tgl;
								//$tglout=trim($value[$j]); 
								//echo "1546 ".$tglout."<br/>";
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `NIK`='$nik'";
					//echo "1556 ".$tglout." ".$s."<br/>";exit;
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						$empid=$r["empid"];
						$query="UPDATE `tbempinfa` SET `resigndate`='$tglout' WHERE `empid`='$empid' ";
						
						echo $query."<br/>";//exit;
						$hasil = sql_query($query); 
							
						if ($hasil){
							$yes++;
						}//hasil
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="11" && $i>2){ //employee not active
					$query="";
					$hal="Import Data Master Employee Not Active or Active";				
					//echo "9 ".$hal."<br/>";
					
					for ($j=0;$j<=8;$j++){ //1:nik,5:tgl out
						switch ($j) {
							case 2://nik = empid
								$nik=trim($value[$j]); 
								break;
							case 7://aktiv, not active
								$stsactiv=trim($value[$j]); 
								if (strtolower($stsactiv)=="aktif"){
									$stsactivx="Active";
								}else{
									$stsactivx="Not Active";
								}
								//echo "1585 ".$stsactivx."<br/>";
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `NIK`='$nik'";
					//echo "1598 ".$i."<br/>";//exit;
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						$empid=$r["empid"];
						$query="UPDATE `tbempinfa` SET `empactive`='$stsactivx' WHERE `empid`='$empid' ";
						
						echo $query."<br/>";//exit;
						$hasil = sql_query($query); 
							
						if ($hasil){
							$yes++;
						}//hasil
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="12"){ //employee sex status
				
					$query="";
					$hal="Import Data Master Employee Sex Status";				
					//echo "1614 ".$hal."<br/>";//exit;
					
					for ($j=0;$j<=8;$j++){ //1:empid,5:sex
						switch ($j) {
							case 0://empid = empid
								$empid=trim($value[$j]); 
								break;
							case 5://sex
								$stssex=trim($value[$j]); 
								if((substr(strtolower($stssex), 0, 1) == "m") ||(substr(strtolower($stssex), 0, 1) == "l")){
									$empsexa="Male";
								}else if((substr(strtolower($stssex), 0, 1) == "f") || (substr(strtolower($stssex), 0, 1) == "p")){
									$empsexa="Female";
								}
								$empsex=findArray($empsexa, $arr9);
								$empsex=trim($empsex);
								//echo "1585 ".$stsactivx."<br/>";
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbemppersinfa where `empid`='$empid'";
					//echo "1638 ".$s."<br/>";//exit;
					$q=sql_query($s);
					$r=sql_fetch_array($q,MYSQLI_ASSOC);
					if($r){						
						$query="UPDATE `tbemppersinfa` SET `genderid`='$empsex' WHERE `empid`='$empid' ";
						
						echo $query."<br/>";//exit;
						$hasil = sql_query($query); 
							
						if ($hasil){
							$yes++;
						}//hasil
					}//jika di employee ada
				 //end emp allow
					
				}if ($toprocess=="13"){ //employee Leave Public 3
				
				}if ($toprocess=="14"){
				
				}if ($toprocess=="15"){

				}
				
			}//end for
			$prc=1; 
		}
	}
	
	function save() {
		global $keico_username;global $now;global $empid;global $namefamily;global $yes;					
		global $datepicker;global $status;global $status;global $fndmenu;global $isi;
		
		$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
		$q=sql_query($s);
		$r=sql_fetch_array($q,MYSQLI_ASSOC);
		if($r){
			$sql="select * from tbemppersinfa where `empid`='$empid'";
			$quary=sql_query($sql);
			$rw=sql_fetch_array($quary,MYSQLI_ASSOC);
			if($rw){ $sex=$rw['genderid'];}
			
			if ($isi==1) {
				switch ($sex) {
					case "1,Male": $status="Wife";break;
					default: $status="Husband";break;
				}
			} else { $status="Children"; }
										
			$query1="select * from `tbempfamilya` where `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status2'";
			$sql=@sql_query($query1);
			$r=@sql_fetch_array($sql,MYSQLI_ASSOC);
			if(!$r){						 
				$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `born`,`updated`,`username`, `tgl_input`) VALUES ('$empid', '$namefamily', '$status', '$datepicker', '$now','$keico_username', '$now')";
				
				//echo $query."<br/>";exit;
				$hasil = @sql_query($query);
			}else{
				$query="UPDATE `tbempfamilya` SET `updated`='$now', `username`='$keico_username', `empid` = '$empid', `name_family`='$namefamily', `status_family`='$status', `born`='$datepicker', `tgl_input`='$now' WHERE `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status' ";
				
				//echo $query."<br/>";exit;
				$hasil = @sql_query($query); 
			}

			// jika proses insert data sukses, maka counter $sukses bertambah
			// jika gagal, maka counter $gagal yang bertambah 
			if ($hasil){
				$yes++;
			}//hasil
			
		}//jika di employee ada
	} //save

	function findArray($value, $arr=""){
		$str=strtolower($value);
		if(is_array($arr)) {
            $find = array_search($str, $arr["id"]);
            if ($find > 0) {
                if ($find > 0) $str = $arr["full"][$find];
            } else {
                $find = array_search($str, $arr["name"]);
                if ($find > 0) {
                    if ($find > 0) $str = $arr["full"][$find];
                } else {
                    $find = array_search($str, $arr["str"]);
                    if ($find > 0) $str = $arr["full"][$find]; else $str = $value;
                }
            }
        }
		
		return $str;
	}
	
	function UPDATE_TAX_STATUS($empid,$taxstatus,$datetaxstatus){
		global $keico_username;
		
		if(strtolower($taxstatus)=="k0"){
			$taxstatus="1,K0";
		}
		if(strtolower($taxstatus)=="s0"){
			$taxstatus="2,S0";
		}
		if(strtolower($taxstatus)=="k1"){
			$taxstatus="3,K1";
		}
		if(strtolower($taxstatus)=="k2"){
			$taxstatus="4,K2";
		}
		if(strtolower($taxstatus)=="tk0"){
			$taxstatus="5,TK0";
		}
		if(strtolower($taxstatus)=="tk1"){
			$taxstatus="6,TK1";
		}
		if(strtolower($taxstatus)=="tk2"){
			$taxstatus="7,TK2";
		}
		if(strtolower($taxstatus)=="tk3"){
			$taxstatus="8,TK3";
		}
		if(strtolower($taxstatus)=="k3"){
			$taxstatus="9,K3";
		}
		$S="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$empid' AND `datet`='$datetaxstatus'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,MYSQLI_ASSOC);
		$now=date("Y-m-d");
		if($D){
			sql_query("UPDATE `tbemptaxstatusa` SET `maritalcid`='$taxstatus' WHERE `empid`='$empid' AND `datet`='$datetaxstatus'");
		}else{
			sql_query("INSERT INTO `tbemptaxstatusa` (`empid`, `maritalcid`, `datet`, `updated`, `username`) VALUES ('$empid', '$taxstatus', '$datetaxstatus', '$now', '$keico_username')");
		}
	
	}
	
	function formatDate($value){
		if($value<>"" && $value<>"0000-00-00" & $value<>"0"){
			$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
			return $value;
		}
	}

	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="100" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input style="width:550px" type="file" name="files" id="files" multiple></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										// $arr=array(1 => "Employee Master","Employee Salary","Log Contract", "Log Family", "Log Alowance", "Log TaxSts", "Log Training","Employee Shift","Transport Allowance","Employee Religion","Employee Education","Employee Hp","Employee leave Public3", "Employee Payroll Component", "Employee Schedule");
										if(strtolower($grpcompaccessa)=="admin"){
										//if(strtolower($keico_username)=="admin"){
											$arr=array(1 => "Employee Master","Employee Salary","Log Contract", "Log Family", "Log Training",
											"Employee Shift","Employee Religion","Employee Education","Employee Email","Employee Resign", 
											"Employee Active","Employee Sex Status");
										}else{
											$arr=array(1 => "Employee Master","Log Contract", "Log Family", "Log Training","Employee Shift",
											"Employee Religion","Employee Education","Employee Email","Employee Resign", "Employee Active"
											,"Employee Sex Status");
										}
										for ($i=1; $i <= count($arr); $i++){//
											$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
												echo "<option value=\"$i\" $ya> $arr[$i]</option>";
										}//
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td> </td>
							<td> <input type="checkbox" name="check_in" value="Check In"  /> Insert Only (for employee) </td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input type="submit" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
		</body>
		<!--END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>
