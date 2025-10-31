<?php
	set_time_limit(0);
	error_reporting(0);

	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con, "hr_hrms_rider");
		
	function holidaycheck($dt,$empids,$lv)
	{	
		global $con;
		
		$n=0;	
ulang:	
		//echo "14 ".$empids." ".$dt." ".$lv." n: ".$n."<br/>";
		$s = "SELECT * FROM tbempinfa WHERE empid='$empids'"; //master employee
		//echo "16 ".$s."<br/>";
		$st = mysqli_query($con, $s);
		$d = mysqli_fetch_array($st, MYSQLI_ASSOC);
		if ($d){
			$shiftid=$d['shiftid'];
			$sch=$d['groupid'];
			$work_day =0;
			//echo "23 shift: ".$shiftid." ".$sch." work: ".$work_day."<br/>";//exit;
		}
		
		$s = "SELECT * FROM tbempinfa WHERE holidaydate='$dt'"; //holiday
		//echo "27 ".$s."<br/>";
		$st = mysqli_query($con, $s);
		$d = mysqli_fetch_array($st, MYSQLI_ASSOC);
		if ($d){
			$work_day = 2;
		}

		list($y, $m, $d)=explode("-", $dt); //$y=tahun $m=bulan $d=tgl schedule
		$dt1=date("Y-m-d", mktime(0, 0, 0, $m, 1, $y));
		$date = date('d', mktime(0, 0, 0, $m, $d, $y));
		$dy = sprintf("%02d", $date); //selalu 2 digit 
		$bolschedule = 0;
		
		$s = "SELECT * FROM tbashfscha WHERE groupid='$sch' AND datet='$dt1'";
		//echo "41 ".$s."<br/>";
		$st = mysqli_query($con, $s);
		$d = mysqli_fetch_array($st, MYSQLI_ASSOC);
		if ($d){		
			for ($i = 1; $i <= 31; $i++) {
				$idx = sprintf("%02d", $i);
				if ($idx == $dy) {
					$schshift = $d['d_'.$idx];;
					//echo "49 ".$idx." ".$schshift."<br/>";
					if (($schshift != "-/}") || ($schshift !="/}")) {
						$posisi = strpos($schshift, '/');
						$shiftid = substr($schshift, 0, $posisi);	//echo "2009 ".$shiftid." ".$i."<br/>";
						$bolschedule = 1;
						//echo "54 tbashfscha: ".$shiftid." ".$bolschedule." work: ".$work_day."<br/>";
					} 				
					break;
				}
			}
		}
		
		$bolshiftchange = 0; //shift change
		$s = "SELECT * FROM tbashfchga WHERE empid='$empids' AND datet='$dt'";
		//echo "63 ".$s."<br/>";
		$st = mysqli_query($con, $s);
		$d = mysqli_fetch_array($st, MYSQLI_ASSOC);
		if ($d){	
			$shiftid = $d['newshift'];
			$work_dayx = $d['days'];
			$normal= $d['normal'];
			
			if ($shiftid=="NW"){
				if ($work_day == '' || $work_day == 0){
					$work_day =1;
				}
			}			
			if ($work_day<>2){ //prioritas jika ada holiday maka workday auto 2, 10122020
				$work_day=$work_dayx;
			}			
			if ($normal==1){ //hr kerja biasa
				$work_day=0;
			}
			$bolshiftchange = 1;
			//echo "83 tbashfchga: ".$shiftid." ".$bolshiftchange." work: ".$work_day."<br/>";
		}
		//echo "85 ".$bolschedule." - ".$bolshiftchange." ".$shiftid."<br/>";
		if (($bolschedule <> 1) || ($bolshiftchange <>1)){
			//shift normal
			if ($shiftid<>"NW"){
				$namahari = date('l', strtotime($dt)); 
				$namahari =strtolower(substr($namahari,0,3)); 
				$s = "SELECT * FROM tbtshifta WHERE (shiftworkname='$shiftid') AND (shiftworktype='work' 
				OR shiftworktype='off') ORDER BY shiftgroup, shiftworktype"; 
				//echo "92 ".$s." ahri: ".$namahari."<br/>";
				$st = mysqli_query($con, $s);
				while ($d = mysqli_fetch_array($st, MYSQLI_ASSOC)){
					if (($d['shiftworktype']=='off') && ($d['shiftday']==$namahari)){
						$work_day=1; 
						break;
					}
				}
			}else{
				$work_day=1;
			}
		}
		
		$s = "SELECT * FROM tbaleavea WHERE empid='$empids' AND datet='$dt'";
		//echo "104 ".$s."<br/>";
		$st = mysqli_query($con, $s);
		$adlv = mysqli_num_rows($sql);
		$adlv=($adlv=="")?0:$adlv;
		
		//echo "109 tgl: ".$dt." day: ".$work_day." adlv: ".$adlv."<br/>";//exit;
		if (($work_day<>0) || ($adlv>0)){
			$n=1;
			if($work_day<>0){
				$s = "SELECT * FROM rpt_dailytsa_fix WHERE empid='$empids' AND datet='$dt'"; //cek di fix klo blumada proses
				//echo "114".$s."<br/>";
				$st = mysqli_query($con, $s);
				$d = mysqli_fetch_array($st, MYSQLI_ASSOC);
				if (!$d){
					$sr="INSERT INTO `tbahistoryleavea` (`empid`, `date`) VALUES ('$empids', '$dt')";
					//echo "119".$sr."<br/>";
					mysqli_query($con, $sr);		
				}
			}
			$dt = date ("Y-m-d", strtotime("+1 day", strtotime($dt)));//looping tambah 1 date
			goto ulang;
		}
		
		$result=$dt;
		return $result;
	} //end function
	
?>