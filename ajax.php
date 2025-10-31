
<?php
	error_reporting(0);
	include "common/function/function.php";
	include "function_file/function_pass.php";
	
	if($_GET["ajax"] == 1){
		if($_GET["menu"] == "leavepermit"){		
			//list($id, $name)=explode(",", $_GET["id"]);
			$ndur=$_GET["dur"];
			
			$arrid=explode(",",$_GET["id"]);
			$arruniq=array_unique($arrid);
			$jumarr=max(array_keys($arruniq));
			
			$gagal="";
			$name="";
			$dtnow=date("Y-m-d");
			for($i=1;$i<=$jumarr;$i++){
				$empid=trim($arruniq[$i]);
				
				$query="SELECT * FROM `tbempinfa` WHERE `empid` = '$empid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				
				$leavethisyear=0;
				if($r){
					$name=$r['firstname']." ".$r['midname']." ".$r['lastname'];
					$name=trim($name);
					$empsts=$r['empstsid'];
					$empstsidx=explode(",",$r['empstsid']);
					$empstsid=$empstsidx[1];
					if($empstsid=="Permanent") {
						if($flaglv=="1"){
							$joindt=$r['pointofdate'];
						}else{
							$joindt=$r['hiredate']; 
						}
						$hire=substr($joindt,-5,5);
										
					}elseif($empstsid=="Contract") {
						$joindt=$r['pointofdate'];
						$hire=substr($joindt,-5,5);
						$leavedt=date('Y')."-".$hire;	
					}
					
					if($empstsid<>"Harian Lepas"){
						
						//terbit cuti
						$leavedt2=date('Y')-2 ."-".$hire;  //misal 2020-2 = 2018
						$leavedt1=date('Y')-1 ."-".$hire;  //misal 2020-1 = 2019
						$leavedt=date('Y')."-".$hire; //misal 2020 = 2019
						
						//expired cuti 2018
						$leavedtold=date('Y')-2 ."-".$hire;
						list($c, $a, $b) = explode("-", $leavedtold); //c=tahun a=bulan  b=hari
						$leaveexpr2 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
						//expired cuti 2019
						$leavedtold=date('Y')-1 ."-".$hire;
						list($c, $a, $b) = explode("-", $leavedtold);
						$leaveexpr1 = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
						//expired cuti 2020
						$leavedtold=date('Y') ."-".$hire;
						list($c, $a, $b) = explode("-", $leavedtold);
						$leaveexpr = date("Y-m-d", mktime(0, 0, 0, $a + 24, $b-1, $c));
						
						$sisacuti2tahunlalu=0;
						$sisacutitahunlalu=0;
						$sisacutitahunini=0;
									
						$dtold2=date("Y")-2;
						$str2="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold2' ";
						//echo "543 ".$str."<br>";
						$sql2=sql_query($str2);
						$data2=sql_fetch_array($sql2,MYSQLI_ASSOC);
						$sisacuti2tahunlalu=$data2['rest']; //sisa cuti 2tahun lalu
						$tglexpr2=$data2['expired'];
						$sisacuti2tahunlalu=($sisacuti2tahunlalu<0)?"":$sisacuti2tahunlalu;
						$bolexpr2=0;
						if ($tglexpr2<=$dtnow){$bolexpr2=1;}
						
						$dtold1=date("Y")-1;
						$str1="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold1' ";
						//echo "543 ".$str."<br>";
						$sql1=sql_query($str1);
						$data1=sql_fetch_array($sql1,MYSQLI_ASSOC);
						$sisacutitahunlalu=$data1['rest']; //sisa cuti di tahun lalu
						$tglexpr1=$data1['expired'];
						$sisacutitahunlalu=($sisacutitahunlalu<0)?"":$sisacutitahunlalu;
						$bolexpr1=0;
						if ($tglexpr1<=$dtnow){$bolexpr1=1;}
						
						$dtold=date("Y");
						$str="SELECT * FROM `tbempleavehis` WHERE `empid`='$empid' and yearlv='$dtold' ";
						//echo "564 ".$str."<br>";
						$sql=sql_query($str);
						$data=sql_fetch_array($sql,MYSQLI_ASSOC);
						$sisacutitahunini=$data['rest'];//6-$leavethisyearbeused;
						$sisacutitahunini=($sisacutitahunini<0)?"":$sisacutitahunini;
						$tgljoin=$data['birth']; //cuti terbit
						$boljoin=0;
						if ($tgljoin>$dtnow){$boljoin=1;} //jika joinnya lebih besar dr tgl sekarang jgn cek
						
						//masa kerja karyawan
						$mk=0;
						if(!isset($joindt)){$joindt="";}
						if($joindt<>""){
							$diff  = date_diff(date_create($joindt), date_create($dtnow));
							$mk=$diff->y;
						}

						$viewx=1;
						if ($leavedt==$dtnow){$sisacutitahunini=6;}
						if (($empstsid=="Contract") && ($mk<10)) {
							$sisacuti2tahunlalu="";
							$sisacutitahunlalu="";
							$sisacutitahunini="";
							$sisacutibersamatahunini="";
							$viewx=0;
						}
						
						//kalo tglexpired sudah lewat sisa di nol kan saja.
						$cuti2=$sisacuti2tahunlalu;
						if($dtnow>$tglexpr2){
							$cuti2=0;//echo "133 "."<br>";
						}
						
						$cuti1=$sisacutitahunlalu;
						if($dtnow>$tglexpr1){
							$cuti1=0;//echo "138 "."<br>";
						}
						
						$leavethisyear=$cuti2+$cuti1+$sisacutitahunini;
						$leavecredit=$leavethisyear;
						
						//if($leavethisyear==0){$viewx=0;}
					}			
				}
				$leavethisyear=$leavethisyear-$ndur;
				//echo $leavethisyear."<br/>";
				//$leavethisyear=($leavethisyear<0)?0:$leavethisyear;
				if($leavethisyear<0){
					$gagal.=$empid." [".$name." ] ".",";
				}
			}
			
			echo $gagal;
			exit;
		} else if($_GET["menu"] == "maxleavepermit"){
			if(!isset($id)){
				$id="";
			}
			if(!isset($name)){
				$name="";
			}
			if((!isset($_GET['id'])) || (empty($_GET["id"]))){
				$_GET["id"]="";
			}else{
				list($id, $name)=explode(",", $_GET["id"]);
			}
					
			$query="SELECT `maxdays` FROM `tbtleavea` WHERE `leaveid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			
			echo $r["maxdays"];
			exit;
		}else if($_GET["menu"] == "fixamountdonationgrp"){
			if((!isset($_GET['id'])) || (empty($_GET["id"]))){
				$id="";
			}else{
				$id=$_GET["id"];
			}
			
			$query="SELECT `fixamount` FROM `tbequipdonation` WHERE `donationgrp`='$id'";
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			
			echo number_format(floatval($r["fixamount"]), 0, ".", ",");//number_format(floatval($r["fixamount"]), 0, ".", ",");
			exit;
			
		}

	}
