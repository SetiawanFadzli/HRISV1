<?php

	set_time_limit(0);
	include "function_file/function_cookies.php";
	require "function_file/function_CekAccess.php";
	require ("function_file/function_crypt.php");	
	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_hrms_sgl", $koneksi);
		
	require ("function_file/function_cutoff.php");
	//include PHPExcel library 
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";

	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$dd=explode(",",$companyids);	

	$query="select * from `tbtcompanya` where `companyid`='$dd[0]'";
	$exe=mysql_query($query);
	$row=mysql_fetch_array($exe);
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	//sign2
	$sign2="";
	$spv2="";
	
	if ($r['approved2']=='c'){
		$spv2=$r['acc2'];
		$sql=@mysql_query("select * from `tbsecusernamea` inner join `tbempinfa` on `tbsecusernamea`.`empid`=`tbempinfa`.`empid` where `tbsecusernamea`.`username`='".$r['acc2']."'");
		$tt=@mysql_fetch_array($sql);
		
		if(!empty($tt['imagesignature'])){
			$image1 = ImageCreateFromString($tt['imagesignature']); 
			$sign2 = 'logocompany2.jpg'; 
			ImageJPEG($image1,$sign2,75); 
		}		
	}///
	
	$empid=$_GET['empid'];
	$dept=$_GET['dept'];
	$title=$_GET['title'];
	$from_month=$_GET['from_month'];
	$from_years=$_GET['from_years'];
	
	$arrmonth=array(1 => "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
	$mth=$arrmonth[$from_month - 0];
	
	
	GetCuttOFF($from_years,intval($from_month),'1');
	
	// $datefr=date('Y-m',strtotime(cut2));//$from_years."-".$from_month;
	$datepicker=$cut1;//date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	// echo "datepicker=".$datepicker."<br/>";
	// echo "datepicker2 =>".$datepicker2."<br/>";exit;
	$bulan=date("M-Y", strtotime($cut2));//mktime(0, 0, 0, $from_month, $cut2, $from_years));

	$ind_array_stay=0;//cek ke tabel tbpayprocessa
	$ind_array_hire=0;
	$ind_array_resign=0;
	$total_salary_stay=0;
	$total_salary_hire=0;
	$total_salary_resign=0;
	$jml_maried_hire=0;
	$jml_lajang_hire=0;
	$jml_maried_stay=0;
	$jml_lajang_stay=0;
	$jml_maried_resign=0;
	$jml_lajang_resign=0;
	$total_salary_lajang_stay=0;
	$total_salary_lajang_hire=0;
	$total_salary_lajang_resign=0;
	$total_salary_maried_stay=0;
	$total_salary_maried_hire=0;
	$total_salary_maried_resign=0;
	$Z=0;					
	$EMPID=array();
	$EMPNAME=array();
	$EMPSALARY=array();
	$EMPTITLE=array();
	$EMPFUNGSIONAL=array();
	$EMPPORTOFF=array();
	$EMPFAMILY=array();
	$EMPTOTAL=array();
	$total_perubahan_upah=0;
	$src="";
	$str="select *, TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) as `name` from `tbempinfa`
		  WHERE `empcatid`<>'4,Expatriat' order by TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) ASC";
	$mysql=@mysql_query($str);
	
	while ($rd=@mysql_fetch_array($mysql)){	
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='{$rd["astekcalc"]}'";	
		$query.="AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$exec=@mysql_query($query);
		$r=@mysql_fetch_array($exec);
		
		$pension=floatval($r["pension"]);		
		$startcontract=""; $endcontract="";	$ymcontract1=""; $ymcontract2=""; $startcontract2=""; $endcontract2="";//Cek Kontrak
		$ymcontract3=""; $ymcontract4=""; $jeda=0; $jangka=0; $jeda2=0;
		$n=0;
		$str1="select * from `tbempappointltra` where `empid`='".$rd['empid']."' ORDER BY `datetl` DESC, `datefr` DESC";
		$my=@mysql_query($str1);
		
		while($rd1=@mysql_fetch_array($my)){
			$n++;
			
			if($n == 1){
				$startcontract=$rd1['datefr'];
				$endcontract=$rd1['datetl'];		
				$ymcontract1=substr($startcontract, 0, 7);
				$ymcontract2=substr($endtcontract, 0, 7);				
			} else if($n == 2) {
				$startcontract2=$rd1['datefr'];
				$endcontract2=$rd1['datetl'];		
				$ymcontract3=substr($startcontract2, 0, 7);
				$ymcontract4=substr($endtcontract2, 0, 7);
			}
			
			if($n == 3){
				$jangka=(strtotime($startcontract) - strtotime($endcontract2)) / 86400;
				
				if($jangka > 28){
					list($YI1, $MI1, $DI1)=explode("-", $startcontract);
					list($YI2, $MI2, $DI2)=explode("-", $endcontract2);
					
					if(substr($startcontract, 0, 4) != substr($endcontract2, 0, 4)){
						$month=(12 - ($MI2 + 1)) + $MI1;
					}else{
						$month=$MI1 - ($MI2 + 1);
					}
					
					if(substr($datepicker2, 0, 7) == substr($endcontract2, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					if(substr($datepicker, 0, 7) == substr($endcontract2, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					if(substr($datepicker2, 0, 7) == substr($startcontract, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					$monthPro=substr($datepicker2, 5, 2) + 0;
					$yearPro=substr($datepicker2, 0, 4) + 0;
					
					if(substr($startcontract, 0, 4) == substr($endcontract2, 0, 4)){
						if(($MI2 + 1) < $monthPro && ($MI1 + 0) > $monthPro && $yearPro == substr($endcontract2, 0, 4)) $jeda=2;
					} else {
						$nwDT=date("Y-m", mktime(0, 0, 0, $MI2 + 1, 1, $YI2));
						 
						 if($nwDT < substr($datepicker2, 0, 7) && substr($startcontract, 0, 7) > 
						   substr($datepicker2, 0, 7)) $jeda=2;
					}
				}
			}
		}
		
		if($n == 2){
			$startcontract=""; $endcontract="";	$ymcontract1=""; $ymcontract2=""; $startcontract2=""; $endcontract2="";		
			$ymcontract3=""; $ymcontract4=""; $jeda=0;
		}
		
		
		
		$ymcutoff1=substr($datepicker, 0, 7);
		$ymcutoff2=substr($datepicker2, 0, 7);
		$ymhire=substr($rd['hiredate'], 0, 7);
		$ymresign=substr($rd['resigndate'], 0, 7);
		
		//cek tgl lahir
		$str1="select * from `tbemppersinfa` where `empid`='".$rd['empid']."'";
		$my=@mysql_query($str1);
		$rd1=@mysql_fetch_array($my);
		$tgllahir=$rd1['birthday'];
		$jeniskelamin=$rd1['genderid'];
		$address1=$rd1['address1'];
		$tempatlahir=$rd1['hometown'];
		if($tgllahir != "0000-00-00") {
			list($bY, $bM, $bD)=explode("-", $tgllahir);
			$BIRTHDAY=$bD . "-" . $arrmonth[$bM - 0] . "-" . substr($bY, 2, 2);
		}else{
			$BIRTHDAY="";
		}
		
		//cek ibu kandung
		$ibukandung='';
		$str11="select * from `tbempfamilya` where `empid`='".$rd['empid']."' and status_family='Mother'";
		$my1=@mysql_query($str11);
		$rd11=@mysql_fetch_array($my1);
		$ibukandung=$rd11['name_family'];
		
		
		$maritalid=$rd1['maritalid'];
		
		$str1="select * from `tbemppersinfa` where `empid`='".$rd['empid']."'";
		$my=@mysql_query($str1);
		$rd1=@mysql_fetch_array($my);
		$citizenid=$rd1["citizenid"];
		$citizenexp=$rd1["duedate"];
		list($Y1, $M1, $D1)=explode("-", $rd['resigndate']);
		list($Y2, $M2, $D2)=explode("-", $datepicker);
		list($Y3, $M3, $D3)=explode("-", $datepicker2);
		if($D1 >= 28) $D1=28;
		if($dtcon )
		$resign=date("Y-m", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
		$dtresign=date("Y-m", mktime(0, 0, 0, $M1, $D1, $Y1));
		$date=date("Y-m", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
		$dpicker1=date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
		$dpicker2=date("Y-m-d", mktime(0, 0, 0, $M3 - 1, $D3, $Y3));
		
		
		// echo $datepicker."==".$dpicker1."--".$datepicker2."==".$dpicker2."<br>";exit;
		//if ($rd['hiredate']>=$datepicker && $rd['hiredate']<=$datepicker2){		
		//	echo $rd['name']."-->".$rd['hiredate'].">=".$datepicker ."&&". $rd['hiredate']."<=".$datepicker2." jeda ".$jeda."<br>";
		//}
		//if ((substr($rd['hiredate'], 0, 7) == substr($datepicker2, 0, 7)) || (substr($startcontract, 0, 7) == substr($datepicker2, 0, 7) && $jeda == 1)){
		if (($rd['hiredate']>=$datepicker && $rd['hiredate']<=$datepicker2)&& ($rd['resigndate']>=$datepicker2)){//  || (substr($startcontract, 0, 7) == substr($datepicker2, 0, 7) && $jeda == 1)){
			
			$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";
			
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
			
			//echo $rd['name']."-->".$rd['hiredate'].">=".$datepicker ."&&". $rd['hiredate']."<=".$datepicker2." gaji ".floatval(decrypt($r['fee']))." QUERY ".$query."<br>";
			if(floatval(decrypt($r['fee'])) != 0){
				$ind_array_hire++;
				$Z++;
				$kpj_hire[$ind_array_hire]=$rd['jamsostek'];
				$nama_hire[$ind_array_hire]=$rd['name'];
				
				//echo "masuk ".$rd['name']."--".$rd['hiredate']."<br>";
				$ktp_hire[$ind_array_hire]=$citizenid;
				// echo $rd['empid']."CitizenId =>".$citizenid;
				

				$npwp_hire[$ind_array_hire]=$rd['taxid'];
				$empid_hire[$ind_array_hire]=$rd['empid'];
				$ktpexp_hire[$ind_array_hire]=$citizenexp;
				$tgllahir_hire[$ind_array_hire]=$tgllahir;
				$jk_hire[$ind_array_hire]=$jeniskelamin;
				$tl_hire[$ind_array_hire]=$tempatlahir;
				$address_hire[$ind_array_hire]=$address1;
				$ik_hire[$ind_array_hire]=$ibukandung;
				//echo "masuk ".$str1."==>".$rd['name']." tl ".$tempatlahir." tgl ".$tgllahir." jk ".$jeniskelamin." status ".$maritalid."<br>";
				$bulan_hire[$ind_array_hire]=$bulan;
				$upah_hire[$ind_array_hire]=floatval(decrypt($r['fee']));
				$total_salary_hire+=floatval(decrypt($r['fee']));
				
				if ($maritalid=='2,Married'){
					$jml_maried_hire++;	
					$total_salary_maried_hire+=floatval(decrypt($r['fee']));
					$statusmarrried_hire[$ind_array_hire]="KAWIN";					
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_hire++;
					$total_salary_lajang_hire+=floatval(decrypt($r['fee']));
					$statusmarrried_hire[$ind_array_hire]="LAJANG";	
				}else{
					$jml_lajang_hire++;
					$total_salary_lajang_hire+=floatval(decrypt($r['fee']));
					$statusmarrried_hire[$ind_array_hire]="LAJANG";	
				}
				
				$EMPID[$Z]=$rd["jamsostek"];
				$EMPNAME[$Z]=$rd["name"];
				
				$spension=0;
				
				for($i=1; $i <= 50; $i++){
					if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "title allowance") $EMPTITLE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "fungsional allowance") $EMPFUNGSIONAL[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "port office allowance") $EMPPORTOFF[$Z]=floatval(decrypt($r['amount' . $i]));
					
					
					if(stristr($r["desc" . $i], "jht & pensiun") != ""){
						if(floatval(decrypt($r['amount' . $i])) > 0){
							$spension=1;
						}
					}
				} 
				
				$EMPTOTAL[$Z]=floatval(decrypt($r['fee']));
				
				if($spension == 0){
					$PENSIONHIRE[$ind_array_hire]=0;
				}else{	
					$PENSIONHIRE[$ind_array_hire]=round($upah_hire[$ind_array_hire]) > $pension? $pension: round($upah_hire[$ind_array_hire]);					
				}
				$TOTALPENSIONHIRE+=$PENSIONHIRE[$ind_array_hire];
			}
		//}else if((substr($rd['resigndate'], 0, 7) == substr($datepicker, 0, 7)) || (substr($endcontract2, 0, 7) == substr($datepicker, 0, 7) && $jeda == 1)){
		}else if($rd['resigndate']>=$datepicker && $rd['resigndate']<=$datepicker2){// || (substr($endcontract2, 0, 7) == substr($datepicker, 0, 7) && $jeda == 1)){
			$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";
			
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
			
			if(floatval(decrypt($r['fee'])) != 0){
				// echo "masuk sini <br/>";//
				$ind_array_resign++;
				$Z++;
				$kpj_resign[$ind_array_resign]=$rd['jamsostek'];
				$nama_resign[$ind_array_resign]=$rd['name'];
				
				//echo "resign ".$rd['name']."--".$rd['resigndate']."<br>";
				$empid_resign[$ind_array_resign]=$rd['empid'];
				$ktp_resign[$ind_array_resign]=$citizenid;
				$ktpexp_resign[$ind_array_resign]=$citizenexp;
				$tgllahir_resign[$ind_array_resign]=$tgllahir;
				$bulan_resign[$ind_array_resign]=$bulan;
				
				//edit 26 May 2016
				list($Y1, $M1, $D1)=explode("-", $datepicker);
				list($Y2, $M2, $D2)=explode("-", $datepicker2);
				
				GetCuttOFF($Y2,intval($M2),'1');
				
				$dtsal1=$cut1;//date("Y-m-d", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
				$dtsal2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
				//cek kebulan lalu
				$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$dtsal1' AND `datetl`='$dtsal2'";
				// echo "338 ".$query."<br>";
				$exec2=@mysql_query($query);
				$r2=@mysql_fetch_array($exec2);	
				
				$upahprevr=0;
				$upahprev_xr=floatval(decrypt($r2['fee']));
				
				if ($upahprev_xr=='0'){
					//gabungkan basic salary dan tunjangan
					$upahprevr=floatval(decrypt($r2['amount1']));	
					//lalu tunjangan
					for ($intf=2;$intf<=5;$intf++){
						$upahprevr+=floatval(decrypt($r2['amount'.$intf]));	
					}
					$upahprev_xr=$upahprevr;
				}
				
				//baca tabel tbempprssalarya
				//berarti ini kary baru, yang diambil dari gaji asli
				$strsd="select * from tbempprssalarya where empid='".$rd["empid"]."' and substr(date,1,4)='$Y2' order by [date] desc";
				
				$exec2=@mysql_query($strsd);
				$r22=@mysql_fetch_array($exec2);	
				
				//if ($rd["empid"]=='111116-R4712'){
				//	echo $strsd."<br>";
				//	echo "banding ".floatval(decrypt($r22['salarynew'])).">".$upahprev_x."<br>";
				//}
				
				//echo $strsd." BANDING ".floatval(decrypt($r22['salarynew'])).">".$upahprev_x."<br>";
				if (floatval(decrypt($r22['salarynew']))>$upahprev_x){
					$upahprev_xr=floatval(decrypt($r22['salarynew']));
					
					if ($rd['payjobid']<>''){
						//title
						 $sqlquery22="SELECT * FROM `tbpayjobalwa` WHERE `jobgroup`='".$rd['payjobid']."' AND `datefr` <='$dtsal1' AND
					`datetl` >='$dtsal2' `companyid`='$companyids'";
						 $Rquery22=sql_query($sqlquery22);
						 $data22=sql_fetch_array($Rquery22);
						 $upahprev_xr+=$data22['fixamount'];
					}
					 
					//family
					if ($rd['payfamid']<>''){						
						 $sqlquery22="SELECT * FROM `tbpayfamilyalwa` WHERE `famgroup`='".$rd['payfamid']."' AND `datefr` <='$dtsal1' AND
					`datetl` >='$dtsal2' `companyid`='$companyids'";
						 $Rquery22=sql_query($sqlquery22);
						 $data22=sql_fetch_array($Rquery22);
						 $upahprev_xr+=$data22['fixamount'];
					}
					//port off
					if ($rd['portoffgrp_allw']<>''){						
						 $sqlquery22="SELECT * FROM `tbpayportalwa` WHERE `portgrp`='".$rd['portoffgrp_allw']."' AND `datefr` <='$dtsal1' AND
					`datetl` >='$dtsal2' `companyid`='$companyids'";
						 $Rquery22=sql_query($sqlquery22);
						 $data22=sql_fetch_array($Rquery22);
						 $upahprev_xr+=$data22['fixamount'];
					}
					//funct all
					if ($rd['fanctgrp_allw']<>''){						
						 $sqlquery22="SELECT * FROM `tbpayfunctionalwa` WHERE `tbpayfunctionalwa`='".$rd['fanctgrp_allw']."' AND `datefr` <='$dtsal1' AND
					`datetl` >='$dtsal2' `companyid`='$companyids'";
						 $Rquery22=sql_query($sqlquery22);
						 $data22=sql_fetch_array($Rquery22);
						 $upahprev_xr+=$data22['fixamount'];
					}
				}
				//---------------------end baca ----------------------------------------------------------------------
				//if ($rd["empid"]=='111116-R4712'){
				//	echo "salary ".$upahprev_xr."<br>";
				//}
				$upah_resign[$ind_array_resign]=$upahprev_xr;//floatval(decrypt($r['fee']));
				$total_salary_resign+=$upahprev_xr;//floatval(decrypt($r['fee']));
				
				if ($maritalid=='2,Married'){
					$jml_maried_resign++;	
					$total_salary_maried_resign+=$upahprev_xr;//floatval(decrypt($r['fee']));
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_resign++;
					$total_salary_lajang_resign+=$upahprev_xr;//floatval(decrypt($r['fee']));
				}	
				
				$EMPID[$Z]=$rd["jamsostek"];
				$EMPNAME[$Z]=$rd["name"];
				
				for($i=1; $i <= 50; $i++){
					if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "title allowance") $EMPTITLE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "fungsional allowance") $EMPFUNGSIONAL[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "port office allowance") $EMPPORTOFF[$Z]=floatval(decrypt($r['amount' . $i]));
				}
				
				$EMPTOTAL[$Z]=$upahprev_xr;//floatval(decrypt($r['fee']));
					
				$PENSION[$Z]=0;
			}
		}else if(($rd['resigndate'] > $datepicker2 || ($datepicker <= $rd['resigndate'] && $datepicker2 >= $rd['resigndate']))){
			
			//add toto 27 aug 2018----------------------------------
			list($Y2, $M2, $D2)=explode("-", $datepicker2);
			GetCuttOFF($Y2,intval($M2),'1');
				
			$datepicker=$cut1;
			$datepicker2=$cut2;
			//end add 27 aug 2018----------------------------------	
			$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";			

			
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
				
			$query2="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";	
// echo "444 ==> ".$query2."<br>";					
			$exec2=@mysql_query($query2);
			$r2=@mysql_fetch_array($exec2);
			
			if((floatval(decrypt($r['fee'])) != 0 || floatval(decrypt($r['amount1'])) != 0) && $jeda != 2){
				// echo "masuk ".$rd["empid"]."<br>";
				$ind_array_stay++;
				$Z++;
				$rapel_stay[$ind_array_stay]=floatval(decrypt($r['rapel_salary']));
				// $rapel_stay[$ind_array_stay]=floatval(decrypt($r['fee'])) - floatval(decrypt($r2['fee']));
				
				/*// Hardcode untuk proses bulan Mei dikarenakan kesalahan gaji 
				if($datepicker == "2014-04-16"){
					if($r["empid"] == "1404146") $rapel_stay[$ind_array_stay]=1000;
					if($r["empid"] == "1404145") $rapel_stay[$ind_array_stay]=330;
					if($r["empid"] == "1404144") $rapel_stay[$ind_array_stay]=330;
					if($r["empid"] == "1404143") $rapel_stay[$ind_array_stay]=330;
				}*/
				$total_rapel_stay+=$rapel_stay[$ind_array_stay];
				$empid_stay[$ind_array_stay]=$rd['empid'];
				$kpj_stay[$ind_array_stay]=$rd['jamsostek'];
				$nama_stay[$ind_array_stay]=$rd['name'];
				$ktp_stay[$ind_array_stay]=$citizenid;
				$ktpexp_stay[$ind_array_stay]=$citizenexp;
				$tgllahir_stay[$ind_array_stay]=$tgllahir;
				$bulan_stay[$ind_array_stay]=$bulan;
				
				if(floatval(decrypt($r["amount1"])) == 0){
					list($Y1, $M1, $D1)=explode("-", $datepicker);
					list($Y2, $M2, $D2)=explode("-", $datepicker2);
					
					$dtsal1=date("Y-m-d", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
					$dtsal2=date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
					
					
					
					$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
							AND `datefr`='$dtsal1' AND `datetl`='$dtsal2'";
					
					// echo "482 ==> ".$query."<br>";
					$exec2=@mysql_query($query);
					$r2=@mysql_fetch_array($exec2);	
					
					$upah_stay[$ind_array_stay]=floatval(decrypt($r['fee'])) + floatval(decrypt($r2["amount1"]));
				
					$EMPID[$Z]=$rd["jamsostek"];//
					$EMPNAME[$Z]=$rd["name"];
					
					$spension=0;
					
					for($i=1; $i <= 50; $i++){
						if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "title allowance") $EMPTITLE[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "fungsional allowance") $EMPFUNGSIONAL[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "port office allowance") $EMPPORTOFF[$Z]=floatval(decrypt($r['amount' . $i]));
					
						if(stristr($r["desc" . $i], "jht & pensiun") != ""){
							if(floatval(decrypt($r['amount' . $i])) > 0) $spension=1;
						}
					}
					
					$EMPTOTAL[$Z]=$upah_stay[$ind_array_stay];
					
					if($spension == 0){
						$PENSIONSTAY[$ind_array_stay]=0;
					}else{	
						$PENSIONSTAY[$ind_array_stay]=round($upah_stay[$ind_array_stay]) > $pension? $pension: round($upah_stay[$ind_array_stay]);
					}
					
					$PENSIONSTAY[$ind_array_stay]+=$rapel_stay[$ind_array_stay];
					$TOTALPENSIONSTAY+=$PENSIONSTAY[$ind_array_stay];
	
				} else {
					
					$upah_stay[$ind_array_stay]=floatval(decrypt($r['fee']));
					// echo "upah ".floatval(decrypt($r['fee']))."<br>";
				
					$EMPID[$Z]=$rd["jamsostek"];
					$EMPNAME[$Z]=$rd["name"];
					
					$spension=0;
					
					for($i=1; $i <= 50; $i++){
						if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "title allowance") $EMPTITLE[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "fungsional allowance") $EMPFUNGSIONAL[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "port office allowance") $EMPPORTOFF[$Z]=floatval(decrypt($r['amount' . $i]));
					
						if(stristr($r["desc" . $i], "jht & pensiun") != ""){
							if(floatval(decrypt($r['amount' . $i])) > 0) $spension=1;
						}
					}
					
					$EMPTOTAL[$Z]=$upah_stay[$ind_array_stay];
					
					if($spension == 0){
						$PENSIONSTAY[$ind_array_stay]=0;
					}else{
						$PENSIONSTAY[$ind_array_stay]=round($upah_stay[$ind_array_stay]) > $pension? $pension: round($upah_stay[$ind_array_stay]);
					}
					
					$PENSIONSTAY[$ind_array_stay]+=$rapel_stay[$ind_array_stay];
					$TOTALPENSIONSTAY+=$PENSIONSTAY[$ind_array_stay];
				}
				
				$total_salary_stay+=$upah_stay[$ind_array_stay];
				
				if ($maritalid=='2,Married'){
					$jml_maried_stay++;	
					$total_salary_maried_stay+=$upah_stay[$ind_array_stay];
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_stay++;
					$total_salary_lajang_stay+=$upah_stay[$ind_array_stay];
				}
				
				//jika ada perubahan upah untuk bulan >1
				list($a,$b,$c)=explode("-",$datepicker2);
				// echo "B =>".floatval($b)."<br/>";
				// if (floatval($b)>1){
					
					
					
					list($Y1, $M1, $D1)=explode("-", $datepicker);
					list($Y2, $M2, $D2)=explode("-", $datepicker2);
					
					
					GetCuttOFF($Y2,$M2 - 1,'1');
					
					$dtsal1=$cut1;//date("Y-m-d", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
					$dtsal2=$cut2;//date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
					//cek kebulan lalu
					$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
						AND `datefr`='$dtsal1' AND `datetl`='$dtsal2'";
					// echo "575 ".$query."<br>";
					$exec2=@mysql_query($query);
					$r2=@mysql_fetch_array($exec2);	
					$upahprev=0;
					$upahprev_x=floatval(decrypt($r2['fee']));
					
					if ($upahprev_x=='0'){
						//gabungkan basic salary dan tunjangan
						$upahprev=floatval(decrypt($r2['amount1']));	
						//lalu tunjangan
						for ($intf=2;$intf<=5;$intf++){
							$upahprev+=floatval(decrypt($r2['amount'.$intf]));	
						}
						$upahprev_x=$upahprev;
					}
					
					//baca tabel tbempprssalarya
					//berarti ini kary baru, yang diambil dari gaji asli
					$strsd="select * from tbempprssalarya where empid='".$rd["empid"]."' and substr(date,1,4)='$Y2' order by [date] desc";
					// echo $strsd;
					$exec2=@mysql_query($strsd);
					$r22=@mysql_fetch_array($exec2);	
					
					//echo $strsd." BANDING ".floatval(decrypt($r22['salarynew'])).">".$upahprev_x."<br>";
					if (floatval(decrypt($r22['salarynew']))>$upahprev_x){
						$upahprev_x=floatval(decrypt($r22['salarynew']));
						
						if ($rd['payjobid']<>''){
							//title
							 $sqlquery22="SELECT * FROM `tbpayjobalwa` WHERE `jobgroup`='".$rd['payjobid']."' AND `datefr` <='$dtsal1' AND
						`datetl` >='$dtsal2' `companyid`='$companyids'";
							 $Rquery22=sql_query($sqlquery22);
							 $data22=sql_fetch_array($Rquery22);
							 $upahprev_x+=$data22['fixamount'];
						}
						 
						//family
						if ($rd['payfamid']<>''){						
							 $sqlquery22="SELECT * FROM `tbpayfamilyalwa` WHERE `famgroup`='".$rd['payfamid']."' AND `datefr` <='$dtsal1' AND
						`datetl` >='$dtsal2' `companyid`='$companyids'";
							 $Rquery22=sql_query($sqlquery22);
							 $data22=sql_fetch_array($Rquery22);
							 $upahprev_x+=$data22['fixamount'];
						}
						//port off
						if ($rd['portoffgrp_allw']<>''){						
							 $sqlquery22="SELECT * FROM `tbpayportalwa` WHERE `portgrp`='".$rd['portoffgrp_allw']."' AND `datefr` <='$dtsal1' AND
						`datetl` >='$dtsal2' `companyid`='$companyids'";
							 $Rquery22=sql_query($sqlquery22);
							 $data22=sql_fetch_array($Rquery22);
							 $upahprev_x+=$data22['fixamount'];
						}
						//funct all
						if ($rd['fanctgrp_allw']<>''){						
							 $sqlquery22="SELECT * FROM `tbpayfunctionalwa` WHERE `tbpayfunctionalwa`='".$rd['fanctgrp_allw']."' AND `datefr` <='$dtsal1' AND
						`datetl` >='$dtsal2' `companyid`='$companyids'";
							 $Rquery22=sql_query($sqlquery22);
							 $data22=sql_fetch_array($Rquery22);
							 $upahprev_x+=$data22['fixamount'];
						}
					}
					//---------------------end baca ----------------------------------------------------------------------
					$upah_stay1[$ind_array_stay]=$upahprev_x;
								
					
					if (floatval(decrypt($r['fee']))!= $upahprev_x){
						$sisa=floatval(decrypt($r['fee']))-$upahprev_x;
						$total_perubahan_upah+=$sisa;						
					}
					$upah_stay1_month_prev="UPAH ".$arrmonth[$M2 - 1]." ".$Y1;
					$upah_stay1_month_curr="UPAH ".$arrmonth[$M2-0]." ".$Y1;
				// }//end cek perubahan upah
			}
		}
	}
// exit; //Shiroi 
	
	$fileType = 'Excel5';
	$fileName = 'SGL_Jamsostek.xls';
	// $fileName = 'sgl_bonus.xls';
	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$objPHPExcel->getSheetByName('SGL '.$bulan.' '.$from_years);
	// echo "650 datepicker =>".$datepicker."<br/>";
	$QUERY="SELECT * FROM `tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
			'".substr($datepicker, 0, 7)."'";
	$MYSQL=@mysql_query($QUERY);//
	$NUM=@mysql_num_rows($MYSQL);
	if($NUM > 0){
		$R=@mysql_fetch_array($MYSQL);
		$tk_bln_lalu=$R["count_employee"];
		$upah_bln_lalu=floatval(decrypt($R["total_summary"]));
	} else {
		$tk_bln_lalu=0;
		
		$dtlast1=date("Y-m-d", mktime(0, 0, 0, $from_month - 2, $cut1, $from_years));
		$dtlast2=date("Y-m-d", mktime(0, 0, 0, $from_month -1, $cut2, $from_years));
	
		$str="select `tbpayprocessa`.`fee`, `tbpayprocessa`.`rapel_salary`, `tbempinfa`.`resigndate` 
			 from `tbpayprocessa` inner join `tbempinfa` on `tbpayprocessa`.`empid`
			 =`tbempinfa`.`empid` where (`tbpayprocessa`.`datefr`='$dtlast1' and `tbpayprocessa`.`datetl`
			 ='$dtlast2') and `processpay`='sly'";
		$exec=@mysql_query($str);
		while($row=@mysql_fetch_array($exec)){
			if(substr($row["resigndate"], 0, 7) != substr($dtlast1, 0, 7)) $tk_bln_lalu++;
			$upah_bln_lalu+=floatval(decrypt($row['fee'])) + floatval(decrypt($row['rapel_salary']));
		}
	}
	
	//harcode untuk bulan januari 2016
	if ($datepicker2=='2016-02-15'){
		$tk_bln_lalu=439;
		$upah_bln_lalu="2013507548,43";
	}//end harcode
	
	//harcode untuk bulan mei
	//dengan upah dan tenaga kerja bulan april
	if ($datepicker2=='2016-05-15'){
		$tk_bln_lalu=436;
		$upah_bln_lalu="2017910801";
	}//end harcode 
	
	
	//harcode untuk bulan oktober 2018 karena untuk lap jasmosteksempat tidak melalui program
	//dengan upah dan tenaga kerja bulan oktober
	if ($datepicker2=='2018-10-15'){
		$tk_bln_lalu=463;
		$upah_bln_lalu="2593229047";
	}//end harcode 
	
	//
	$total_tk=($tk_bln_lalu + $ind_array_hire) - $ind_array_resign;
	
	
	$total_upah=$total_salary_stay + $total_rapel_stay + $total_salary_hire;
	$total_pension=$TOTALPENSIONHIRE + $TOTALPENSIONSTAY;
	$total_resalary=$total_upah - ($upah_bln_lalu + $total_salary_hire - $total_salary_resign);
	//
	$QUERY="SELECT * FROM `tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
			'".substr($datepicker2, 0, 7)."'";
			
	$MYSQL=@mysql_query($QUERY);
	$NUM=@mysql_num_rows($MYSQL);
	if($NUM > 1){
		$QUERY="DELETE FROM `tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
				'".substr($datepicker2, 0, 7)."'";
		@mysql_query($QUERY);	
		
		insertJamsostek();	
	} else if($NUM == 0){
		insertJamsostek();
	} else {
		updateJamsostek();
	}
	
	
	
	$baris=11;
	$nourut=0;
	$totalJTP1n2=0;
	//Untuk Sheet 1 STAY EMPLOYEE
	for($i=1;$i<=$ind_array_stay;$i++){
		$baris++;
		$nourut++;	

		$TOTALUPAH+=round($upah_stay[$i]);
		
		$jkk1=(0.24/100) * round($upah_stay[$i]);		
		$TOTALEMPJKK1+=$jkk1;
		
		$jkm1=(0.3/100) * round($upah_stay[$i]);
		$TOTALEMPJKM1+=$jkm1;
		
		$jht1=(2/100) * round($upah_stay[$i]);
		$TOTALEMPJHT1+=$jht1;
		
		$jht2=(3.7/100) * round($upah_stay[$i]);
		$TOTALEMPJHT2+=$jht2;
		
		
		//untuk menadapatkan jht dan pensiun cek ke employee
		//lalu cek ke grup transaksi table apakah ikut pensiun atau ngga
		$jtp1=0;
		$jtp2=0;
		$strs1="select `tbempinfa`.`empid`,`tbempinfa`.`paygrpid`,`tbpayleveltrka`.`leveltrk`,`tbpayleveltrka`.`perc15` from `tbempinfa` inner join `tbpayleveltrka` on `tbempinfa`.`paygrpid`=`tbpayleveltrka`.`leveltrk` where `tbempinfa`.`empid`='$empid_stay[$i]'";
		$exe1=mysql_query($strs1);
		$row1=mysql_fetch_array($exe1);
		$perc15=$row1['perc15'];
		if (strlen($perc15)==3){
			list($x1,$y1)=explode(".",$perc15);
			
			$jtp1=($x1/100) * round($PENSIONSTAY[$i]);
			$TOTALEMPJTP1+=$jtp1;
			
			$jtp2=($y1/100 ) * round($PENSIONSTAY[$i]) ;
			$TOTALEMPJTP2+=$jtp2;	
		}elseif(strlen($perc15)==1){//hanya jht saja, pensiun ngga
			$jtp1=0;
			$TOTALEMPJTP1+=$jtp1;
		}
		
		$totalJTP1n2+=($jtp1+$jtp2);
		$TOTALIURANEMP=($jkk1+$jkm1+$jht1+$jht2+$jtp1+$jtp2);
		$GRANDTOTALEMP+=$TOTALIURANEMP;
		
		$objPHPExcel->setActiveSheetIndex(1)
			->setCellValue('D8', $company)
			->setCellValue('J8', $mth)//bulan setor				
			->setCellValue('K8', $from_years)//bulan setor		
			->setCellValue('A'.$baris, $nourut)
			->setCellValue('B'.$baris, $kpj_stay[$i])
			->setCellValue('C'.$baris, $empid_stay[$i])
			->setCellValue('D'.$baris, stripslashes($nama_stay[$i]))
			->setCellValue('E'.$baris, $tgllahir_stay[$i])		
			->setCellValue('F'.$baris, round($upah_stay[$i]))
			
			
			->setCellValue('G'.$baris, $jkk1) //jkk 0.24/100
			->setCellValue('H'.$baris, $jkm1) //jkm 0.3/100
			->setCellValue('J'.$baris, $jht1) //jhtemp 2/100
			->setCellValue('K'.$baris, $jht2) //jhtcomp 3.7/100
			->setCellValue('L'.$baris, $jtp1) //jpcomp 2/100
			->setCellValue('M'.$baris, $jtp2) //jpemp 1/100 
			->setCellValue('N'.$baris, $TOTALIURANEMP); //jpemp 1/100 
			
	}
	
	//ditambah dengan karyawan baru masuk		
	for($i=1;$i<=$ind_array_hire;$i++){
		$baris++;
		$nourut++;	

		$TOTALUPAH+=round($upah_hire[$i]);
		
		$jkk1=(0.24/100) * round($upah_hire[$i]);		
		$TOTALEMPJKK1+=$jkk1;
		
		$jkm1=(0.3/100) * round($upah_hire[$i]);
		$TOTALEMPJKM1+=$jkm1;
		
		$jht1=(2/100) * round($upah_hire[$i]);
		$TOTALEMPJHT1+=$jht1;
		
		$jht2=(3.7/100) * round($upah_hire[$i]);
		$TOTALEMPJHT2+=$jht2;
		
		
		//untuk menadapatkan jht dan pensiun cek ke employee
		//lalu cek ke grup transaksi table apakah ikut pensiun atau ngga
		$jtp1=0;
		$jtp2=0;
		$strs1="select `tbempinfa`.`empid`,`tbempinfa`.`paygrpid`,`tbpayleveltrka`.`leveltrk`,`tbpayleveltrka`.`perc15` from `tbempinfa` inner join `tbpayleveltrka` on `tbempinfa`.`paygrpid`=`tbpayleveltrka`.`leveltrk` where `tbempinfa`.`empid`='$empid_hire[$i]'";
		$exe1=mysql_query($strs1);
		$row1=mysql_fetch_array($exe1);
		$perc15=$row1['perc15'];
		if (strlen($perc15)==3){
			list($x1,$y1)=explode(".",$perc15);
			
			$jtp1=($x1/100) * round($PENSIONHIRE[$i]);
			$TOTALEMPJTP1+=$jtp1;
			
			$jtp2=($y1/100 ) * round($PENSIONHIRE[$i]) ;
			$TOTALEMPJTP2+=$jtp2;	
		}elseif(strlen($perc15)==1){//hanya jht saja, pensiun ngga
			$jtp1=0;
			$TOTALEMPJTP1+=$jtp1;
		}
		
		$totalJTP1n2+=($jtp1+$jtp2);
		$TOTALIURANEMP=($jkk1+$jkm1+$jht1+$jht2+$jtp1+$jtp2);
		$GRANDTOTALEMP+=$TOTALIURANEMP;
		
		$objPHPExcel->setActiveSheetIndex(1)
			->setCellValue('D8', $company)
			->setCellValue('J8', $mth)//bulan setor				
			->setCellValue('K8', $from_years)//bulan setor		
			->setCellValue('A'.$baris, $nourut)
			->setCellValue('B'.$baris, $kpj_hire[$i])
			->setCellValue('C'.$baris, $empid_hire[$i])
			->setCellValue('D'.$baris, stripslashes($nama_hire[$i]))
			->setCellValue('E'.$baris, $tgllahir_hire[$i])		
			->setCellValue('F'.$baris, round($upah_hire[$i]))
			
			
			->setCellValue('G'.$baris, $jkk1) //jkk 0.24/100
			->setCellValue('H'.$baris, $jkm1) //jkm 0.3/100
			->setCellValue('J'.$baris, $jht1) //jhtemp 2/100
			->setCellValue('K'.$baris, $jht2) //jhtcomp 3.7/100
			->setCellValue('L'.$baris, $jtp1) //jpcomp 2/100
			->setCellValue('M'.$baris, $jtp2) //jpemp 1/100 
			->setCellValue('N'.$baris, $TOTALIURANEMP); //jpemp 1/100 
	}
	//end baru masuk--------------------------------------------
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('B'.$baris, "Total")
				->setCellValue('F'.$baris, $TOTALUPAH)
				->setCellValue('G'.$baris, $TOTALEMPJKK1)
				->setCellValue('H'.$baris, $TOTALEMPJKM1)
				->setCellValue('J'.$baris, $TOTALEMPJHT1)
				->setCellValue('K'.$baris, $TOTALEMPJHT2)
				->setCellValue('L'.$baris, $TOTALEMPJTP1)
				->setCellValue('M'.$baris, $TOTALEMPJTP2)
				->setCellValue('N'.$baris, $GRANDTOTALEMP);
				
	$baris=11;
	$totalrow=$ind_array_stay+$ind_array_hire+1;
	for($i=1;$i<=$totalrow;$i++){
		$baris++;
		$objPHPExcel->getActiveSheet()->getStyle('A' . $baris . ':A' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('B' . $baris . ':B' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('C' . $baris . ':C' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('D' . $baris . ':D' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('E' . $baris . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('F' . $baris . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('G' . $baris . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('H' . $baris . ':H' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('J' . $baris . ':J' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('K' . $baris . ':K' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('L' . $baris . ':L' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('M' . $baris . ':M' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('N' . $baris . ':N' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		$objPHPExcel->getActiveSheet()->getStyle('F' . $baris  . ':N' . $baris)->getNumberFormat()->setFormatCode('#,##0');
	}
	
	$baris=$baris+2;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('J'.$baris, "CIKARANG, ".$bulan);
				
	$baris=$baris+8;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('J'.$baris, "NASRIL KAMARUDDIN");
	$objPHPExcel->getActiveSheet()->getStyle("J" . $baris)->getFont()->setBold(true);
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('J'.$baris, "(Nama dan Tanda Tangan Pimpinan Perusahaan)");
	$objPHPExcel->getActiveSheet()->getStyle("J" . $baris)->getFont()->setBold(true);
	
	//--------END STAY
	
	
	//untuk sheet 0 terpaksa disimpan dibawah employee stay
	//karena untuk mendapatkan nilai JHT pensiun
	$jkk=(0.24/100) * $total_upah;
	$jht=(5.70/100) * $total_upah;
	$jkm=(0.30/100) * $total_upah;
	//$jtp1=(3/100) * $total_pension;
	
	//$d40=$total_upah * 3;
	$g40=$jkk+$jht+$jkm+$totalJTP1n2;//+$jtp2;

	$objPHPExcel->setActiveSheetIndex(0)				
				->setCellValue('C6', $company)
				->setCellValue('C8', $bulan)//bulan setor
				->setCellValue('C16', $tk_bln_lalu)//tenaga kerja bulan lalu
				->setCellValue('C17', $ind_array_hire)//tenaga kerja tambahan
				->setCellValue('C18', $ind_array_resign)//tenaga kerja berkurang
				->setCellValue('C19', '')
				->setCellValue('C20', number_format(round($total_tk,2),0,'.',','))//jumlah tenaga kerja 
				
				->setCellValue('G16', number_format(round($upah_bln_lalu,2),0,'.',','))//UPAH bulan lalu
				->setCellValue('G17', number_format(round($total_salary_hire,2),0,'.',','))//UPAH tambahan
				->setCellValue('G18', number_format(round($total_salary_resign,2),0,'.',','))//UPAH berkurang  //->setCellValue('G19', number_format(round($total_resalary,2),0,'.',','))//PERUBAHAN UPAH
				->setCellValue('G19', number_format(round($total_perubahan_upah,2),0,'.',','))//PERUBAHAN UPAH
				->setCellValue('G20', number_format(round($total_upah,2),0,'.',','))//jumlah (A+B+D)-C
				
				->setCellValue('D33', number_format(round($total_upah,2),0,'.',','))//JKK
				->setCellValue('D34', number_format(round($total_upah,2),0,'.',','))//JHT
				->setCellValue('D35', number_format(round($total_upah,2),0,'.',','))//JKM
				->setCellValue('D38', number_format(round($total_upah,2),0,'.',','))//JPK
				
				->setCellValue('G33', number_format(round($jkk,2),0,'.',','))//JKK
				->setCellValue('G34', number_format(round($jht,2),0,'.',','))//JHT
				->setCellValue('G35', number_format(round($jkm,2),0,'.',','))//JKM	
				->setCellValue('G38', number_format(round($totalJTP1n2,2),0,'.',','))//total JPK
				
				->setCellValue('G39', number_format(round($g40,2),0,'.',','))//total JPK
				//->setCellValue('D38', round($total_pension, 0))//JPK
				
				//->setCellValue('H50', number_format(round($g40,2),0,'.',','))//JUMLAH TOTAL SELURUHNYA
				->setCellValue('H55', $bulan)//JUMLAH TOTAL SELURUHNYA
				->setCellValue('H56',date('d-M-Y'));//TANGGAL SKR
	
	//end sheet 0
	
	
	//untuk karyawan keluar---------------------------------------------------------------------
	$baris=12;
	$nourut=0;
	$TOTALUPAH=0;
	for($i=1;$i<=$ind_array_resign;$i++){		
		$baris++;
		$nourut++;	
		$TOTALUPAH+=round($upah_resign[$i]);		
		$objPHPExcel->setActiveSheetIndex(2)
			->setCellValue('C6', "Nama Perusahaan : ".$company)
			->setCellValue('F10', "Periode : ".$bulan)//bulan setor				
			->setCellValue('A'.$baris, $nourut)						
			->setCellValue('B'.$baris, $empid_resign[$i])
			->setCellValue('C'.$baris, $kpj_resign[$i])
			
			->setCellValue('D'.$baris, stripslashes($nama_resign[$i]))
			->setCellValue('E'.$baris, round($upah_resign[$i]));	
		
	}
	
	
	
	if ($nourut=='0'){
		$objPHPExcel->setActiveSheetIndex(2)
		->setCellValue('C6', "Nama Perusahaan : ".$company)
		->setCellValue('F10', "Periode : ".$bulan);
	}
	
	//$objPHPExcel->getActiveSheet()->getStyle("C6"->getFont()->setBold(true);
	//$objPHPExcel->getActiveSheet()->getStyle("F10"->getFont()->setBold(true);
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(2)
			->setCellValue('B'.$baris, "Jumlah Seluruhnya ")
			->setCellValue('E'.$baris, $TOTALUPAH);
	
	$baris=$baris+2;
	$objPHPExcel->setActiveSheetIndex(2)
				->setCellValue('F'.$baris, "CIKARANG, ".$bulan);
				
	$baris=$baris+7;
	$objPHPExcel->setActiveSheetIndex(2)
				->setCellValue('F'.$baris, "NASRIL KAMARUDDIN");
	$objPHPExcel->getActiveSheet()->getStyle("J" . $baris)->getFont()->setBold(true);
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(2)
				->setCellValue('F'.$baris, "SENIOR MANAGER");
				
	//end resign---------------------------------------------------------------------------------
	

	//untuk karyawan masuk--------------------------------------------------------------------------	
	$baris=11;
	$nourut=0;
	$TOTALUPAH=0;
	for($i=1;$i<=$ind_array_hire;$i++){
		$baris++;
		$nourut++;	
		$TOTALUPAH+=round($upah_hire[$i]);	
		/*echo 	"upah ".round($upah_hire[$i])." toatal ".$TOTALUPAH."<br>";	
		echo "kpj ".$kpj_hire[$i]." npwp ".$npwp_hire[$i]." empid ".$empid_hire[$i]." ktp ".$ktpexp_hire[$i]."<br>";
		echo "nama ".stripslashes($nama_hire[$i])." tmpt lhair ".stripslashes($tl_hire[$i])."tgl lahir ".$tgllahir_hire[$i]."<br>";
		echo "jk ".$jk_hire[$i]." ibu kand ".$ik_hire[$i]." merit ".$statusmarrried_hire[$i]." adres ".$address_hire[$i]."<br><br>";	
		*/
	
		// echo "ID =>".$ktp_hire[$i]."<br/>";//
		$objPHPExcel->setActiveSheetIndex(3)
			->setCellValue('A7', "Nama Perusahaan : ".$company)
			->setCellValue('K9', "Periode : ".$bulan)//bulan setor	
			->setCellValue('A'.$baris, $nourut)
			->setCellValue('B'.$baris, $kpj_hire[$i])
			->setCellValue('C'.$baris, $npwp_hire[$i])
			->setCellValue('D'.$baris, $empid_hire[$i])
			->setCellValue('E'.$baris, " ".$ktp_hire[$i])
			->setCellValue('F'.$baris, $ktpexp_hire[$i])
			->setCellValue('G'.$baris, stripslashes($nama_hire[$i]))
			->setCellValue('H'.$baris, stripslashes($tl_hire[$i]))//tempat lahir
			->setCellValue('I'.$baris, $tgllahir_hire[$i])
			->setCellValue('J'.$baris, $jk_hire[$i])
			->setCellValue('K'.$baris, $ik_hire[$i])//nama ibu kandung
			->setCellValue('N'.$baris, $statusmarrried_hire[$i])
			->setCellValue('O'.$baris, $address_hire[$i]);
	
	
		if ($statusmarrried_hire[$i]=='KAWIN'){
			$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('M'.$baris, $upah_hire[$i]);
		}else{
			$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('L'.$baris, $upah_hire[$i]);
		}
	}
	// exit;		
	$baris++;
	$objPHPExcel->setActiveSheetIndex(3)
			->setCellValue('L'.$baris, $total_salary_lajang_hire)
			->setCellValue('M'.$baris, $total_salary_maried_hire);
			
	$baris++;	
	$objPHPExcel->setActiveSheetIndex(3)
			->setCellValue('C'.$baris, "TOTAL UPAH")
			->setCellValue('M'.$baris, $TOTALPENSIONHIRE);
	
	$baris=$baris+2;
	$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('L'.$baris, "CIKARANG, ".$bulan);
				
	$baris=$baris+6;
	$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('L'.$baris, "NASRIL KAMARUDDIN");
	$objPHPExcel->getActiveSheet()->getStyle("J" . $baris)->getFont()->setBold(true);
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('L'.$baris, "SENIOR MANAGER");
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(3)
				->setCellValue('L'.$baris, "(Nama dan Tanda Tangan Pimpinan Perusahaan)");
	
	
	//end karyawan masuk----------------------------------------------------------------------------
	
	
	//untuk sheet 4 perubahan Upah
	//bandingkan dengan upah bulan lalu	
	$objPHPExcel->setActiveSheetIndex(4)
				->setCellValue('D2', "Nama Perusahaan : ".$company)
				->setCellValue('D3', "PERIODE :".$bulan)//bulan setor				
				->setCellValue('E6', $upah_stay1_month_prev)
				->setCellValue('F6', $upah_stay1_month_curr);
	$baris=7;
	$nourut=0;
	$totalmutasi=0;
	$jumlahmutasi=0;
	for($i=1;$i<=$ind_array_stay;$i++){			
		$mutasi=0;
		if 	(round($upah_stay[$i])!=round($upah_stay1[$i])){
			$baris++;
			$nourut++;
			$jumlahmutasi++;
			$mutasi=round($upah_stay[$i])-round($upah_stay1[$i]);
			$totalmutasi+=$mutasi;
			$objPHPExcel->setActiveSheetIndex(4)				
				->setCellValue('A'.$baris, $nourut)
				->setCellValue('B'.$baris, $kpj_stay[$i])
				->setCellValue('C'.$baris, $empid_stay[$i])
				->setCellValue('D'.$baris, stripslashes($nama_stay[$i]))
				->setCellValue('E'.$baris, round($upah_stay1[$i]))//upah prev
				->setCellValue('F'.$baris, round($upah_stay[$i]))//upah curr
				->setCellValue('G'.$baris, $mutasi);//mutasi
				
		}			
	}
	
	$baris++;
	$objPHPExcel->setActiveSheetIndex(4)
				->setCellValue('B'.$baris, "Total")
				->setCellValue('G'.$baris, $totalmutasi);
	
	$baris=7;	
	for ($i=1;$i<=$jumlahmutasi+1;$i++){
		$baris++;
		$objPHPExcel->getActiveSheet()->getStyle('E' . $baris  . ':G' . $baris)->getNumberFormat()->setFormatCode('#,##0');
	}
	
	// echo $ind_array_hire."<br/>";
	// echo $ind_array_resign."<br/>";
	// echo $ind_array_stay."<br/>";

	
	//prepare download
	if ($ind_array_hire<>0 || $ind_array_resign<>0 || $ind_array_stay<>0){
		$filename="Jamsostek_".$mth."_".$from_years."_".mt_rand(1,100000).'.xls'; //just some random filename
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		 
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
		$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
		 
		if(!empty($sign1)){unlink($sign1);}
		if(!empty($sign2)){unlink($sign2);}
		exit; 
	}else{
		echo "No Records Data";
	}
	
	function insertJamsostek(){
		$QUERY="INSERT INTO `tbpayjamsosteka` (`periode`, `count_employee`, `total_stay`, 
				`total_rapel`, `total_hire`, `total_resign`, `total_change_fee`, `total_summary`) 
				VALUES ('".$GLOBALS["datepicker2"]."', '".$GLOBALS["total_tk"]."', 
				'".encrypt($GLOBALS["total_salary_stay"])."', '".encrypt($GLOBALS["total_rapel_stay"])."', 
				'".encrypt($GLOBALS["total_salary_hire"])."', '".encrypt($GLOBALS["total_salary_resign"])."', 
				'".encrypt($GLOBALS["total_resalary"])."', '".encrypt($GLOBALS["total_upah"])."')";
		
		@mysql_query($QUERY);
	}
	
	function updateJamsostek(){
		$QUERY="UPDATE `tbpayjamsosteka` SET `count_employee`='".$GLOBALS["total_tk"]."', 
				`total_stay`='".encrypt($GLOBALS["total_salary_stay"])."', `total_rapel`=
				'".encrypt($GLOBALS["total_rapel_stay"])."', `total_hire`=
				'".encrypt($GLOBALS["total_salary_hire"])."', `total_resign`=
				'".encrypt($GLOBALS["total_salary_resign"])."', `total_change_fee`=
				'".encrypt($GLOBALS["total_resalary"])."', `total_summary`=
				'".encrypt($GLOBALS["total_upah"])."' WHERE `periode`=
				'".$GLOBALS["datepicker2"]."'";
		
		@mysql_query($QUERY);
	}
?>