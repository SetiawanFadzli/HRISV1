
<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	//include "common/function/PHPExcel.php";
	//include "common/function/PHPExcel/IOFactory.php";
	require "function_file/function_paging.php";
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	getSystem();
	
	$valuemenu="tbemplistleave.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempleave.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistleave.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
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
	
	if(!isset($_GET['action'])){
		$_GET['action']="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if(!isset($_POST["import"])){
		$_POST["import"]="";
	}
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbempleave.php','_blank')</script>";
		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);		
	} 
	
	if($_POST["import"]){
		
		import();
		
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	function import(){
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$dtnow=date("Y-m-d");
		$yes=0;
		$no=0;
		$tahun=array();
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			$tahun[0]=substr($objWorksheet->getCellByColumnAndRow(5,2),-4);
			$tahun[1]=substr($objWorksheet->getCellByColumnAndRow(6,2),-4);
			$tahun[2]=substr($objWorksheet->getCellByColumnAndRow(7,2),-4);
			//echo "141 =>".$tahun[0]."<br/>";//EXIT;
			// Reader Excell End
			//echo "row: ".$highestRow."<br/>";	
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();				 
				}
				$str="";
				$query="";
				$empid="";
				$emplv=0;
				$tahunmin=array();
				$tahuntake=array();
				$tahunlock=array();
				$tahunborn=array();
				$hal="Import Data Leave History";		
				
				for ($j=0;$j<=14;$j++){
					switch ($j) {
						// 0 userid, 1 nik, 2 nama, 3 joindate, 10 born leave,115 2thn lalu, 12 1thn lalu, 
						//13 thn skr
						case 1:	
							$nik=$value[$j];
							$S="SELECT * FROM `tbempinfa` WHERE `NIK`='$nik'";
							//echo "170 ".$S."<br/>";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q,MYSQLI_ASSOC);
							$empid=$D['empid'];
							$named=$D['firstname']." ".$D['midname']." ".$D['lastname'];
							$named=trim($named);
							$empstsidx=explode(",",$D['empstsid']);
							$empstsid=$empstsidx[1];
							$flaglv=$D['flag_leave'];
							
							break;									
						case 11:
							$sisa2thnlalu=($value[$j] == "")? 0: $value[$j];
							//echo "182 ".$empid." - ".$sisa2thnlalu."<br/>";
							break;
						case 12:
							$sisa1thnlalu=($value[$j] == "")? 0: $value[$j];
							//echo "186 ".$empid." - ".$sisa1thnlalu."<br/>";
							break;
						//case 13:
						//	$sisathnini==($value[$j] == "")? 0: $value[$j];
						//	break;
						default: 
							break;									
					}
				}//end for
				
				if($empid<>""){
					for ($x=1;$x<=2;$x++){						
						$thn=date("Y")-$x;	
						$sisa=0;
						switch ($x) {
							case 1:$sisa=$sisa1thnlalu;$pakai=6-$sisa;break;	
							case 2:$sisa=$sisa2thnlalu;$pakai=6-$sisa;break;	
							default:
								break;
						}
						//echo "207 ".$empid." - ".$sisa." ".$empstsid."<br/>";
						if($empstsid=="Permanent") {
							if($flaglv=="1"){
								$joindt=$D['pointofdate'];
							}else{
								$joindt=$D['hiredate']; 
							}
							$hire=substr($joindt,-5,5);
											
						}elseif($empstsid=="Contract") {
							$joindt=$D['pointofdate'];
							$hire=substr($joindt,-5,5);
							$leavedt=date('Y')."-".$hire;			
						}
						if($empstsid<>"Harian Lepas"){
							//masa kerja karyawan
							$mk=0;
							if(!isset($joindt)){$joindt="";}
							if($joindt<>""){
								$diff  = date_diff(date_create($joindt), date_create($leavedt));
								$mk=$diff->y;
							}
							
							//terbit cuti
							$leavedt2=date('Y')-2 ."-".$hire;  //misal 2020-2 = 2018
							$leavedt1=date('Y')-1 ."-".$hire;  //misal 2020-1 = 2019
							$leavedt=date('Y')."-".$hire; //misal 2020 = 2019																	
						}			
						
						$dtawlthn=date('Y')-1 ."-12-01";
						
						if ($sisa==0 && $x==1){
							if($leavedt1>=$dtawlthn && $leavedt1<=$dtnow){
								//echo "240 ".$empid." ".$thn." ".$leavedt1."<br/>";//exit;
								$sisa=6;$pakai=0;
							}
						}
						
						//update sisa cuti tahun 						
						$str="SELECT * FROM tbempleavehis WHERE empid='$empid' and yearlv='$thn'";
						$sq=sql_query($str);
						$r=sql_fetch_array($sq,MYSQLI_ASSOC);
						if($r){
							$qry="UPDATE `tbempleavehis` SET `take`='$pakai',`rest`='$sisa', 
							`balance`='$sisa',`updated`='".date('Y-m-d H:m:s')."',`username`='$keico_username'";
							$qry.=" WHERE empid='$empid' and yearlv='$thn'";
							
							//echo "253".$qry."<br/>";//exit;
						
							$hasil=sql_query($qry);					
							if ($hasil){
								$yes++;
							}else{
								$no++;echo "263".$qry."<br/>";
							}
						}
							
						
					} //fortahun loop
				} //jika isi excell tidak kosong 
			} //for excell
			
		}//end for excell row
			$prc=1;	
			//exit;
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbemplistleave.php'>Click Me</a> if you want go to page ''Import leave '' again.. <br/>";
				echo $msgErr."<br/>";
				Log_User("-----", $hal, "-----");
			}

	} //end func import
	
	if($_POST["proses"]){
		$now=date("Y-m-d");
		$i=0;
		$WHERE.=" (`resigndate`>='$now' OR`resigndate`='')";
		$WHERE.=" and (`empactive`='Active')";
		$WHERE.=" and (`empcatid` = '1,Staff') "; //And (empid='10000026')
		
		$query="SELECT * FROM `tbempinfa` WHERE ".$WHERE;	
		//echo "302 ".$query."<br/>";	
		$Q=sql_query($query);					
		while($data=sql_fetch_array($Q,MYSQLI_ASSOC)){
			$name=$data['fullname'];
			$nik=$data['nik'];
			$empid=$data['empid'];
			$empsts=$data['empstsid'];
			$empstsidx=explode(",",$data['empstsid']);
			$empstsid=$empstsidx[1];
			
			//if ($empid=="10000026"){
				//echo "311 ".$empid."<br/>";
				$flaglv=$data['flag_leave'];
				
				//$hire=substr($data['hiredate'],-5,5);
				if($empstsid=="Permanent") {
					if($flaglv=="1"){
						$joindt=$data['pointofdate'];
					}else{
						$joindt=$data['hiredate']; 
					}
					$hire=substr($joindt,-5,5);
									
				}elseif($empstsid=="Contract") {
					$joindt=$data['pointofdate'];
					$hire=substr($joindt,-5,5);
					$leavedt=date('Y')."-".$hire;			
				}else{
					$leavethisyear=0;
					$leavethisyearremain=0;
					$leavelast1year=0;
					$leavelast1yearbeused=0;
					$leavelast1yearremain=0;
					$leavelast2year=0;
					$leavelast2yearbeused=0;
					$leavelast2yearremain=0;
					$joindt=$data['hiredate'];
					$leavedt="";
					$leaveexpr ="";
					$cutibersama="";
					$mk=0;
				}
				
				if($empstsid<>"Harian Lepas"){
					//masa kerja karyawan
					$mk=0;
					if(!isset($joindt)){$joindt="";}
					if($joindt<>""){
						$diff  = date_diff(date_create($joindt), date_create($leavedt));
						$mk=$diff->y;
					}
					
					//terbit cuti
					$leavedt2=date('Y')-2 ."-".$hire;  //misal 2020-2 = 2018
					$leavedt1=date('Y')-1 ."-".$hire;  //misal 2020-1 = 2019
					$leavedt=date('Y')."-".$hire; //misal 2020 = 2019
					
					//expired cuti 2018, 2 thanun lalu
					$leavedtold=date('Y')-2 ."-".$hire;
					list($c, $a, $b) = explode("-", $leavedtold); //c=tahun a=bulan  b=hari
					$leaveexpr2 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
					//expired cuti 2019, 1 thanun lalu
					$leavedtold=date('Y')-1 ."-".$hire;
					list($c, $a, $b) = explode("-", $leavedtold);
					$leaveexpr1 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
					//expired cuti 2020, tahun ini
					$leavedtold=date('Y') ."-".$hire;
					list($c, $a, $b) = explode("-", $leavedtold);
					$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
								
				}			
				
				$dtold2=date("Y")-2; //sisa cuti di 2tahun lalu
				$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
				$sql2=sql_query($str2);
				$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
				$sisacuti2tahunlalu=$data2['rest']; 
				if(!isset($sisacuti2tahunlalu)){$sisacuti2tahunlalu=0;}
				$th2=$sisacuti2tahunlalu;
				
				$dtold1=date("Y")-1; //sisa cuti di 1 tahun lalu
				$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
				$sql1=sql_query($str1);
				$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
				$sisacuti1tahunlalu=$data1['rest']; 
				if(!isset($sisacuti1tahunlalu)){$sisacuti1tahunlalu=0;}
				$th1=$sisacuti1tahunlalu;

				$dtold=date("Y"); //sisa cuti di tahun ini
				$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
				$sql=sql_query($str);
				$data=sql_fetch_array($sql,MYSQLI_ASSOC);
				$sisacutitahunini=$data['rest'];
				if(!isset($sisacutitahunini)){$sisacutitahunini=0;}
				$th0=$sisacutitahunini;
				//echo "471 ".$sisacutitahunini." - ".$data['rest']." ".$str."<br/>";
				
				if ($leavedt==$now){$leavethisyearremainnow=6;$leavethisyearremain=6;}
				if (($empstsid=="Contract") && ($mk<10)) { 
					$sisacuti2tahunlalu=0;
					$sisacuti1tahunlalu=0;
					$leavethisyearremain=0;
					$sisacutitahunini=0;
				}
				
				//echo "404lama2 ".$sisacuti2tahunlalu."<br/>";
				//echo "404lama1 ".$sisacuti1tahunlalu."<br/>";
				//echo "404lama0 ".$sisacutitahunini."<br/>";
				
				//cari di tbaleave, mulai desember
				//kalo tglexpired sudah lewat sisa di nol kan saja. cek dari 2 tahun terakhir
				$awal=$dtold1."-12-01";
				$leaveexpired=$dtold."-12-01";
				
				//jika di transaksinya gak ada gak usah proses
				//sisa cuti di 2tahun lalu sekarang
				$sisacuti2tahunlalux=0; $take2=0;
				if($th2>0){
					$leaveexpired=$leaveexpr2;
					$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
					 where (A.`empid`='$empid')  And  (B.reduceleave='1')  and (A.`approved`='c' and A.`approved2`='c') ";					
					$sql.="And (A.datet BETWEEN '$awal' and '$leaveexpired') ";
					//echo "411 ".$sql."<br/>";
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$during = $dtleave['TOTAL']; //during cuti di tahun ini
					$during=($during=="")?0:$during;
					
					$sisacuti2tahunlalu=$sisacuti2tahunlalu-$during;
					$take2=6-$sisacuti2tahunlalu;
					if($sisacuti2tahunlalu<0){
						$sisacuti2tahunlalux=$sisacuti2tahunlalu*(-1);
						$during=$sisacuti2tahunlalux;
						$sisacuti2tahunlalu=0;
						$take2=6;
					}else{
						$during=0;
					}
				}
				
				//sisa cuti di 1tahun lalu sekarang
				$sisacuti1tahunlalux=0;$take1=0;
				if(($th1>0) && ($th2==0) ){ //sisa 2 thaun lalu,s setelah di kurangi jg
					$leaveexpired=$leaveexpr1;
					$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
					 where (A.`empid`='$empid')  And  (B.reduceleave='1')  and (A.`approved`='c' and A.`approved2`='c') ";					
					$sql.="And (A.datet BETWEEN '$awal' and '$leaveexpired') ";
					//echo "436 ".$sql."<br/>";
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$duringx = $dtleave['TOTAL']; //during cuti di tahun ini
					$duringx=($duringx=="")?0:$duringx;
					
					$during=$during+$duringx;

					$sisacuti1tahunlalu=$sisacuti1tahunlalu-$during;
					$take1=6-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$during=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=6;
					}else{
						$during=0;
					}
				}elseif(($th1>0) && ($sisacuti2tahunlalux>0 || $sisacuti2tahunlalux==0)){
					list($c, $a, $b) = explode("-", $leaveexpr2);
					$awal = date("Y-m-d", mktime(0, 0, 0, $a, $b+1, $c));
					$leaveexpired=$leaveexpr1;
					$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
					 where (A.`empid`='$empid')  And  (B.reduceleave='1')  and (A.`approved`='c' and A.`approved2`='c') ";					
					$sql.="And (A.datet BETWEEN '$awal' and '$leaveexpired') ";
					//echo "461 ".$sql."<br/>";
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$duringx = $dtleave['TOTAL']; //during cuti di tahun ini
					$duringx=($duringx=="")?0:$duringx;
					
					$during=$during+$duringx;
					
					$sisacuti1tahunlalu=$sisacuti1tahunlalu-($during);
					$take1=6-$sisacuti1tahunlalu;
					if($sisacuti1tahunlalu<0){
						$sisacuti1tahunlalux=$sisacuti1tahunlalu*(-1);
						$during=$sisacuti1tahunlalux;
						$sisacuti1tahunlalu=0;
						$take1=6;
					}else{
						$during=0;
					}
				}
					
				//sisa cuti yg tahun ini
				$take=0;
				if(($th0>0) && ($th1==0) && ($th2==0)){
					
					$leaveexpired=$leaveexpr;
					$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
					 where (A.`empid`='$empid')  And  (B.reduceleave='1')  and (A.`approved`='c' and A.`approved2`='c') ";					
					$sql.="488 ".$sql."<br/>";
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$during = $dtleave['TOTAL']; //during cuti di tahun ini
					$during=($during=="")?0:$during;
					
					$sisacutitahunini=$sisacutitahunini-$during;
					$take=6-$sisacutitahunini;
					
				}elseif(($th0>0) && ($sisacuti1tahunlalux>0 || $sisacuti1tahunlalux==0)){
					
					list($c, $a, $b) = explode("-", $leaveexpr1);
					$awal = date("Y-m-d", mktime(0, 0, 0, $a, $b+1, $c));
					$leaveexpired=$leaveexpr;
					$sql="select SUM(A.`during`) AS TOTAL from `tbaleavea` A inner join tbtleavea B ON A.`leaveid`=concat(B.`leaveid`,',',B.`leavename`)
					 where (A.`empid`='$empid')  And  (B.reduceleave='1')  and (A.`approved`='c' and A.`approved2`='c') ";					
					$sql.="And (A.datet BETWEEN '$awal' and '$leaveexpired') ";
					//echo "461 ".$sql."<br/>";
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$duringx = $dtleave['TOTAL']; //during cuti di tahun ini
					$duringx=($duringx=="")?0:$duringx;
					
					$during=$during+$duringx;
					
					$exc_sql = sql_query($sql);
					$dtleave = sql_fetch_array($exc_sql,MYSQLI_ASSOC);
					$duringx = $dtleave['TOTAL']; //during cuti di tahun ini
					$duringx=($duringx=="")?0:$duringx;
					
					$during=$during+$duringx;
					
					$sisacutitahunini=$sisacutitahunini-($during);
					$take=6-$sisacutitahunini;
				}
				$sisacutitahunini=($sisacutitahunini<0)?0:$sisacutitahunini;
					
				//echo "490 cuti 2thn lalu ".$sisacuti2tahunlalu." - ".$sisacuti2tahunlalux." ".$take2."<br/>";
				//echo "491 cuti 1thn lalu ".$sisacuti1tahunlalu." - ".$sisacutitahunlalux." ".$take1."<br/>";
				//echo "492 cuti 0thn iini ".$sisacutitahunini." - ".$during."<br/>";
				//exit;
				
				$take2=($take2<0)?0:$take2;
				$take1=($take1<0)?0:$take1;
				$take=($take<0)?0:$take;
				
				$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
				$sql2=sql_query($str2);
				$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
				if($data2){
					$qry2="UPDATE `tbempleavehis` set `take` = '$take2',`rest` = '$sisacuti2tahunlalu',
					`balance`='$sisacuti2tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
					$qry2.=" WHERE `empid` = '$empid' And yearlv='$dtold2'";
					
					//echo "429 ".$qry2."<br/>";//exit;
					$hasil=sql_query($qry2);
				}else{
					$qry2="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
					`update`, `username`) VALUES ('$empid', '$dtold2', '6', '$take2', '$sisacuti2tahunlalu', '$sisacuti2tahunlalu',
					'".date('Y-m-d H:m:s')."', '$keico_username')";
					
					//echo "436 ".$qry2."<br/>";//exit;
					$hasil=sql_query($qry2);
				}
					
				$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
				$sql1=sql_query($str1);
				$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
				if($data1){
					$qry1="UPDATE `tbempleavehis` set `take` = '$take1',`rest` = '$sisacuti1tahunlalu',
					`balance`='$sisacuti1tahunlalu',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
					$qry1.=" WHERE `empid` = '$empid' And yearlv='$dtold1'";
					
					//echo "448 ".$qry1."<br/>";//exit;
					$hasil=sql_query($qry1);
				}else{
					$qry1="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
					`updated`, `username`) VALUES ('$empid', '$dtold1', '6', '$take1', '$sisacuti1tahunlalu', '$sisacuti1tahunlalu',
					'".date('Y-m-d H:m:s')."', '$keico_username')";
					
					//echo "455 ".$qry1."<br/>";//exit;
					$hasil=sql_query($qry1);
				}
				
				$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
				$sql=sql_query($str);
				$data=sql_fetch_array($sql,MYSQLI_ASSOC);
				if($data){
					$qry="UPDATE `tbempleavehis` set `take` = '$take',`rest` = '$sisacutitahunini',
					`balance`='$sisacutitahunini',`updated`='".date('Y-m-d H:m:s')."', `username`='$keico_username'";				
					$qry.=" WHERE `empid` = '$empid' And yearlv='$dtold'";
					
					//echo "467 ".$qry."<br/>";//exit;
					$hasil=sql_query($qry);
				}else{
					$qry="INSERT INTO `tbempleavehis` (`empid`, `yearlv`, `creditlv`, `take`, `rest`, `balance`, 
					`updated`, `username`) VALUES ('$empid', '$dtold', '6', '$take', '$sisacutitahunini', '$sisacutitahunini',
					'".date('Y-m-d H:m:s')."', '$keico_username')";
					
					//echo "474 ".$qry."<br/>";//exit;
					$hasil=sql_query($qry);
				}
				//exit;
			
			//}//empid
		}
		
		echo "Process Selesai "."<br/>";
	}
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Leave Employee</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(document).ready( function () {
	$( "#datepicker" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	$( "#datepicker2" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	
	$('#myTable').DataTable({
		"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		initComplete: function () {
			this.api().columns().every( function () {
				var column = this;
				var select = $('<select><option value=""></option></select>')
					.appendTo( $(column.footer()).empty() )
					.on( 'change', function () {
						var val = $.fn.dataTable.util.escapeRegex(
							$(this).val()
						);
 
						column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
					});
				
				column.data().unique().sort().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				} );
			} );
		}
	});
	
	$("#hris_search").val("<?php echo $hris_search;?>");
	$("#hris_search").trigger("keyup");
} );

function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Leave List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistleave.php&page=1" enctype="multipart/form-data">
	<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">

</div>
<br />
<?php
	}
?>	
		<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1300" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="20" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>USER ID</strong>
							</th>
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>NIK</strong>
							</th>
							<th width="100" align="left" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="50" align="left" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="100" align="left" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
							<th width="25" align="left" style="<?php echo $border1;?>">
								<strong>Category</strong>
							</th>
							<th width="25" align="left" style="<?php echo $border1;?>">
								<strong>Status</strong>
							</th>
							<th width="25" align="left" style="<?php echo $border1;?>">
								<strong>Active</strong>
							</th>
							<th width="25" align="left" style="<?php echo $border1;?>">
								<strong>Terbit Cuti <?php echo date("Y"); ?></strong>
							</th>
							<th width="25" align="left" style="<?php echo $border1;?>">
								<strong>MK </strong>
							</th>
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>Sisa Cuti <?php echo date("Y")-2; ?></strong>
							</th>
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>Sisa Cuti <?php echo date("Y")-1; ?></strong>
							</th>
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>Sisa Cuti <?php echo date("Y"); ?></strong>
							</th>
							<!--
							<th width="25" align="center" style="<?php echo $border1;?>">
								<strong>Sisa Cuti Bersama<?php echo date("Y"); ?></strong>
							</th>
							-->
						</tr>
					</thead>
					<tbody>
					
					<?php	
							if(!isset($viewempstf)){
			$viewempstf="";
		}		
		if(!isset($viewempopr)){
			$viewempopr="";
		}
		if(!isset($viewemphl)){
			$viewemphl="";
		}
		if(isset($tfind)){	
		}else{
			$tfind="";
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
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//

		$FROM="`tbempinfa`";
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$WHERE.="((".$company.") and (".$division.") AND (".$dept.")) ";
		//$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		//$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		//$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		//$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";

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
	
		if(empty($order)){
			$order="`tbempinfa`.`firstname`";
			$sort="ASC";
		}else{		
			switch ($order){		
				case "fullname":
					$order="`tbempinfa`.`firstname`";
					$sort=$sort;
					break;
					
				case "empid" :
					$order="`tbempinfa`.`empid`";
					$sort=$sort;
					break;
					
				case "positionid" :
					$order="`tbempinfa`.`positionid`";
					$sort=$sort;
					break;

				case "division" :
					$order="`tbempinfa`.`divisionid`";
					$sort=$sort;
					break;
					
				case "dept" :
					$order="`tbempinfa`.`deptid`";
					$sort=$sort;
					break;
					
				case "companyid":
					$order="`tbempinfa`.`companyid`";
					$sort=$sort;
					break;			
			}
		}

	$now=date("Y-m-d");
	$WHERE.=" and (`resigndate`>='$now' OR`resigndate`='')";
	$WHERE.=" and (`empactive`='Active')";
	$WHERE.=" and (`tbempinfa`.`empcatid` <> '3,Harian Lepas')";

  	$query="select `empid`,`nik`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, SUBSTRING(`divisionid`, INSTR(`divisionid`,',') + 1) as `divisionid`, SUBSTRING(`deptid`, INSTR(`deptid`, ',') + 1) as `deptid`, 
			SUBSTRING(`empcatid`, INSTR(`empcatid`,',') + 1) as `empcatid`,SUBSTRING(`empstsid`, INSTR(`empstsid`,',') + 1) as `empstsid`,`empactive`, 
			`leavecredits`, `annualleave`, `hiredate`, `pointofdate`,`flag_leave`
			from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
			//echo "846 ".$query."<br/>";			
			$Q=sql_query($query);
			$i=0;
						
			while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
				$i++;
				
				$empid=$D['empid'];
				$empstsid=$D['empstsid'];
				$flaglv=$D['flag_leave'];
				
				if($empstsid=="Permanent") { 
					if($flaglv=="1"){
						$joindt=$D['pointofdate'];
					}else{
						$joindt=$D['hiredate']; 
					}
					$hire=substr($joindt,-5,5);
					$leavedt=date('Y')."-".$hire;				
				}elseif($empstsid=="Contract") {
					$joindt=$D['pointofdate'];
					$hire=substr($joindt,-5,5);
					$leavedt=date('Y')."-".$hire;			
				}else{
					$leavedt="";
					$leaveexpr ="";
				}
								
				$dtold2=date("Y")-2;
				$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
				//echo "543 ".$str."<br>";
				$sql2=sql_query($str2);
				$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
				$sisacuti2tahunlalu=$data2['rest']; //sisa cuti 2tahun lalu
				$tglexpr2=$data2['expired'];
				$sisacuti2tahunlalu=($sisacuti2tahunlalu<0)?"":$sisacuti2tahunlalu;
				$bolexpr2=0;
				if ($tglexpr2<$now){$bolexpr2=1;}
				
				$dtold1=date("Y")-1;
				$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
				//echo "543 ".$str."<br>";
				$sql1=sql_query($str1);
				$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
				$sisacutitahunlalu=$data1['rest']; //sisa cuti di tahun lalu
				$tglexpr1=$data1['expired'];
				$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
				$bolexpr1=0;
				if ($tglexpr1<$now){$bolexpr1=1;}
				
				$dtold=date("Y");
				$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
				//echo "564 ".$str."<br>";
				$sql=sql_query($str);
				$data=sql_fetch_array($sql,MYSQLI_ASSOC);
				$sisacutitahunini=$data['rest'];//6-$leavethisyearbeused;
				$sisacutitahunini=($sisacutitahunini<0 || $sisacutitahunini=="")?"0":$sisacutitahunini;

				$dtnow=date("Y-m-d");
				$mk=0;
				if(!isset($joindt)){$joindt="";}
				if($joindt<>""){
					$diff  = date_diff(date_create($joindt), date_create($dtnow));
					$mk=$diff->y;
				}
				
				if ($leavedt==$now){$sisacutitahunini=6;}
				if (($empstsid=="Contract") && ($mk<10)) {
					$sisacuti2tahunlalu="";
					$sisacutitahunlalu="";
					$sisacutitahunini="0";
					$sisacutibersamatahunini="0";
				}
				//if($empid==="10000127"){echo "599 ".$empstsid." ".$sisacutit2ahunlalu."<br/>";}
				
			?>
					<tr  id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<!--<input type="checkbox" name="chk<?php echo $i;?>"/>-->
									<input type="textbox" name="empid<?php echo $i;?>" value="<?php echo $D['empid'];?>" style="display:none;"/>
									<a href="?menu=tbemplistleave.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="25" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="25" align="center" style="<?php echo $border4;?>">
									<?php echo $D['nik'];?>
								</td>
								<td width="100" align="left" style="<?php echo $border4;?>">
									<?php
										echo $D['fullname'];//
									?>
								</td>
								<td width="50" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['divisionid'];
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['deptid'];
									?>
								</td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['empcatid'];
									?>
								</td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['empstsid'];
									?>
								</td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php
										echo $D['empactive'];
									?>
								</td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php
										echo $leavedt;
									?>
								</td>
								<td width="25" align="left" style="<?php echo $border1;?>">
									<?php
										echo $mk;
									?>
								</td>
								<td width="25" align="center" style="<?php if($bolexpr2==1){echo "color:red";}?>">
									<?php
										echo $sisacuti2tahunlalu;
									?>
								</td>
								<td width="25" align="center" style="<?php if($bolexpr1==1){echo "color:red";}?>"> 	
									<?php
										echo $sisacutitahunlalu;
									?>
								</td>
								
								<td width="25" align="center" style="<?php echo $border1;?>">
									<?php
										echo $sisacutitahunini;
									?>
								</td>
								<!--
								<td width="25" align="center" style="<?php echo $border1;?>">
									<?php
										echo $sisacutibersamatahunini;
									?>
								</td>
								-->
							</tr>
			<?php	
			} //while			
			?>
	</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<!--<a href="?menu=tbemplistleavea_excel.php">Export to Excel</a>-->
	<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	
	<?php if(strtolower($grpcompaccessa) == "admin") { ?>
	
	<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<tr>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Import Data Leave From MS. Excel</strong>
			</td>
			<td height="30" align="center" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
			</td>
		</tr>
		<tr>
			<td height="10" colspan="3"></td>
		</tr>      
		<tr > 
			<td width="20" style="padding-left:10px;">
				<input style="width:350px" type="file" name="files" id="files" >
			</td>					
			<td width="15" style="padding-left:10px;">
				<input type="submit" name="import" id="import" class="button_add" value="          import          " />			
			</td >
			<td width="30" class="button_other" align="center" >
				<a style="color:white;"href="?menu=tbemplistleavea_excel.php" >Export to Excel</a>																				
			</td>
			<td width="20"></td>
			
			<?php	if(strtolower($keico_username) == "dodi"){ ?>
						<td width="30">
							<input type="submit" name="proses" id="proses" value="          Proses          " class="button_delete">																			
						</td>
			<?php	} ?>
			<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
		</tr>
		<tr>
			<td height="10" colspan="3"></td>
		</tr>      
	</table>
	
	<?php }?>
</form>
</body>
</html>
