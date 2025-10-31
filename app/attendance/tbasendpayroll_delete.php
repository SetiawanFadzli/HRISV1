<?php
session_start();
error_reporting(0);
$con=mysqli_connect("localhost","root","");
mysqli_select_db($con,"hr_hrms_rider");
include "../../function_file/function_cookies.php";
date_default_timezone_set("Asia/Jakarta");

$method='';
if (isset($_POST['method'])){
	$method=$_POST['method'];
}

if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	
	if($method == 'delete_empid_payroll'){		

		$empidc=$_POST['empid'];
		$del_startdate=$_POST['del_startdate'];
		$del_enddate=$_POST['del_enddate'];
		$del_reason=$_POST['del_reason'];

		$ket=is_array($empidc) ? 'Array' : 'NonArray';
		$nid="";
		$save_nid="";
		$empids="";
		if ($ket=="Array") {	
			$jumlahc=count($empidc);			
			for ($i=0;$i<=$jumlahc;$i++){
				if(isset($empidc[$i])) {	
					$nid="'".$empidc[$i]."'";
					$save_nid=$empidc[$i];
					$empid.=$nid.",";
					$empids.=$save_nid.",";
				}
			}
			if ($jumlahc>=1){			
				$empid=substr($empid,0,strlen($empid)-1);
				$empids=substr($empids,0,strlen($empids)-1);
			}
		}else{			
			$empidc=$_POST['empid'];	
			list($nid,$names)=explode(" ",$empidc);
			$empid=$nid;
			$empids=$nid;
		}

		$str="select count(*) as total from rpt_dailytsa_fix_payroll where empid in(".$empid.") and datem BETWEEN '".$del_startdate."' AND '".$del_enddate."'";
		$mysql=MYSQLI_QUERY($con,$str);
		$r=MYSQLI_fetch_array($mysql, MYSQLI_ASSOC);
		
		if ($r['total']>0){
			$str="delete from rpt_dailytsa_fix_payroll where empid in(".$empid.") and datem BETWEEN '".$del_startdate."' AND '".$del_enddate."'";
			$Q=MYSQLI_QUERY($con,$str);

			//lalu insert ke lognya
			$str="INSERT INTO rpt_dailytsa_fix_payroll_delete(empid,startdate,enddate,reason_delete,delete_by,delete_date) values";
			$str.="('".$empids."','".$del_startdate."','".$del_enddate."','".$del_reason."','".getMyCookies('keico_username')."','".date('Y-m-d H:i:s')."')";
			$RR=MYSQLI_QUERY($con,$str);

			if ($Q){
				$data['result'] = true;
				$data['error'] = "Delete data Attendance from Payroll SUCCESS";
			}else{
				$data['result'] = false;
				$data['error'] = "Delete data Attendance from Payroll FAILED";
			}

			
		}else{
			$data['result'] = false;
			$data['error'] = "Data attendance Not found/Empty for date selected";
		}
		echo json_encode($data);
	}
	
} else {
	exit('No direct access allowed.');
}