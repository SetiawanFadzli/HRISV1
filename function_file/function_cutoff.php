<?php
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	
	
	// if(function_exists('GetCuttOFF')){		
		function GetCuttOFF($yearselect,$monthselect,$process,$category,$idx){
			
			global $cut1;global $cut2;
			global $start1_daily; global $end1_daily; global $start2_daily; global $end2_daily;
			global $hasilcutof; global $yearprocesssal; global $monthprocesssal; global $processsal; global $ket_tanggal; global $ket_tempat;
			global $pembagigaji; global $idx_dataTbl; global $cuttoff_divisionid;global $jum_hari_kerja;
			// echo "masuk sini";
			
			
			$hasilcutof=0;
			$cut1='';
			$cut2='';
			$idx_dataTbl=0;
			$pembagigaji=25;
			$jum_hari_kerja=30;
			$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
		
			// $query="SELECT * from `tbpayprocessaperiode` where `year_periode`='$yearselect' and `month_periode`='$monthselect' and `process`='$process' and `category`='$category'";
			if ($idx!='noidx'){
				$query="SELECT * from `tbpayprocessaperiode` where `idx_data`='$idx'";
			}else{
				$query="SELECT * from `tbpayprocessaperiode` where `category`='$category' and `year_periode`='$yearselect'";
			}
			
			 
			
			// echo $query."<br>";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
			if ($r){
				$cut1=$r["datefr"];
				$cut2=$r["datetl"];
				$ket_tempat=$r['ket_tempat'];
				$ket_tanggal=$r['ket_tanggal'];
				$yearprocesssal=$r['year_periode'];
				$monthprocesssal=$r['month_periode'];
				$processsal=$r['process'];
				$pembagigaji=$r['pembagi'];
				$jum_hari_kerja=$r['jum_hari'];
				$idx_dataTbl=$r['idx_data'];
				$cuttoff_divisionid=$r['divisionid'];
				if ($cut1!='') $hasilcutof=1;
			}else{
				$query="SELECT `start_monthly`, `end_monthly`, `start1_daily`, `end1_daily`, `start2_daily`, `end2_daily` FROM 
						 `tbtcutoffa` where `companyid`='$company'";	

				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql, MYSQLI_ASSOC);
				if ($r){
					$cut1=$r["start_monthly"];
					$cut2=$r["end_monthly"];
					
					$start1_daily=$r["start1_daily"];
					$end1_daily=$r["end1_daily"];
					
					$start2_daily=$r["start2_daily"];
					$end2_daily=$r["end2_daily"];
					
					//$yearselect."-".$monthselect."-".$cut2;
					if ($monthselect==1) {
						$cut1=date("Y-m-d", mktime(0, 0, 0, 12, $cut1, $yearselect-1));
						$cut2=date("Y-m-d", mktime(0, 0, 0, $monthselect, $cut2, $yearselect));
					
					}else{
						$cut1=date("Y-m-d", mktime(0, 0, 0, $monthselect - 1, $cut1, $yearselect));
						$cut2=date("Y-m-d", mktime(0, 0, 0, $monthselect, $cut2, $yearselect));
					}
				}else{
					if(empty($cut1)) $cut1="16";
					if(empty($cut2)) $cut2="15";
					if ($monthselect==1) {
						$cut1=date("Y-m-d", mktime(0, 0, 0, 12, $cut1, $yearselect-1));
						$cut2=date("Y-m-d", mktime(0, 0, 0, $monthselect, $cut2, $yearselect));
					
					}else{
						$cut1=date("Y-m-d", mktime(0, 0, 0, $monthselect - 1, $cut1, $yearselect));
						$cut2=date("Y-m-d", mktime(0, 0, 0, $monthselect, $cut2, $yearselect));
					}
					
					if(empty($start1_daily)) $start1_daily="26";
					if(empty($end1_daily)) $end1_daily="10";	
					if(empty($start2_daily)) $start2_daily="11";
					if(empty($end2_daily)) $end2_daily="25";
				}
			}
			// echo "cut1 ".$cut1." cut2 ".$cut2."<br>";
		}
		
		function getLockAtt($date){
			global $Lock;
			$S="SELECT * FROM `tbattlockprocessa` WHERE `datefr`<='$date' and `datetl`>='$date'";
			// ECHO $S;
			$Q=sql_query($S);
			$D=sql_fetch_array($Q,1);
			
			if($D){
				$Lock=1;
				$DATEFRLOCK=$D['datefr'];
				$DATETLLOCK=$D['datetl'];
			}else{
				$Lock=0;
				$DATEFRLOCK="";
				$DATETLLOCK="";
			}
		}
		
	// }
