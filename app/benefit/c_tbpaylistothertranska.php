<?php
session_start();
echo "masuk";die;
require_once ("../model/dbconn.php");
require_once ("../model/hris.php");
include "../../library/config_prg.php"; 
require_once ("../model/function_crypt.php");

$idsmenu=$_SESSION['active_id_sub_menu'];
$ccreate='';
$create=$_SESSION['pos_h_create'];
$arraycreate=explode(",", $create);
if(in_array($idsmenu, $arraycreate)){    
	$ccreate='c';
}

$cread='';
$read=$_SESSION['pos_h_read'];
$arraycreate=explode(",", $read);
if(in_array($idsmenu, $arraycreate)){    
	$cread='c';
}

$cupdate='';
$update=$_SESSION['pos_h_update'];
$arraycreate=explode(",", $update);
if(in_array($idsmenu, $arraycreate)){    
	$cupdate='c';
}

$cdelete='';
$delete=$_SESSION['pos_h_delete'];
$arraycreate=explode(",", $delete);
if(in_array($idsmenu, $arraycreate)){    
	$cdelete='c';
}


$method='';
if (isset($_POST['method'])){
	$method=$_POST['method'];
}


if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	$pos = new pos();
	$user_ip = $pos->getUserIP();
	if($method == 'delete'){
		$empid=strtoupper($_POST['empid']);
		$name=strtoupper($_POST['name']);
		$pos = new pos();
		
		//save log events		
		$savelog = $pos->update_log_events("Employee-->Employee Data","Delete emp id ".$empid." name ".$name,$user_ip,$_SESSION['user']);



		$array = $pos->deleteEmpInfa($empid);
		$data['result'] = $array[0];
		$data['error'] = $array[1];
		echo json_encode($data);
	}
	
	if($method == 'deleteselected'){
		$empid=strtoupper($_POST['empids']);
		$pecah=explode(",",$empid);
		
		$empidtemp='';
		$empidss='';
		for($z=0;$z<=count($pecah)-1;$z++){
			if($z==0 && $z!=count($pecah)-1){
				$empidtemp=$pecah[$z]."'";
				$empidss=$pecah[$z];
			}elseif($z==0 && $z==count($pecah)-1){
				$empidtemp=$pecah[$z];
				$empidss=$pecah[$z];
			}
			
			if($z>0){				
				if ($z==count($pecah)-1){
					$empidtemp.=" or empid='".$pecah[$z];
					$empidss.=",".$pecah[$z];
				}else{
					$empidtemp.=" or empid='".$pecah[$z]."'";
					$empidss.=",".$pecah[$z];
				}
			}
			
		}
		
		
		$pos = new pos();
		//save log events		
		$savelog = $pos->update_log_events("Employee-->Employee Data","Delete Selected empid ".$empidss,$user_ip,$_SESSION['user']);


		
		$array = $pos->deleteEmpInfa($empidtemp);
		
		$data['result'] = $array[0];
		$data['error'] = $array[1];
		echo json_encode($data);
	}

	if($method == 'getdata'){
		$cmbstatus=$_POST['cmbstatus'];
		$cmbdept=$_POST['cmbdept'];
		
		// echo "status ".$cmbstatus." dept ".$cmbdept."<br>";
		$query="";
		if(isset($_POST["search"]["value"])){
			$query .= "AND (USER_ID LIKE '%".$_POST["search"]["value"]."%' ";
			$query .= "OR NAMA LIKE '%".$_POST["search"]["value"]."%' ";
			$query .= "OR Nama_Bagian LIKE '%".$_POST["search"]["value"]."%' ";
			$query .= "OR Nama_Jabatan LIKE '%".$_POST["search"]["value"]."%' ";
			$query .= "OR CARD_ID LIKE '%".$_POST["search"]["value"]."%' )";
		}
		
		$orders='';
		if(isset($_POST["order"])){
			$orders .= 'ORDER BY '.$_POST['order']['0']['column'].' '.$_POST['order']['0']['dir'].' ';
		}else{
			$orders .= 'ORDER BY Nama  ';
		}
		
		$limits='';
		if($_POST["length"] != -1){					
			$limits .= 'OFFSET ' . $_POST['start']. ' ROWS FETCH NEXT '. $_POST['length'].' ROWS ONLY ';
			
		}
		
		
		if ($cmbdept=='*'){
			if ($cmbstatus=='0'){
				$arrayc = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query.$orders.$limits);				
				$arraygtotal = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query);				
			}elseif ($cmbstatus=='1'){
				$arrayc = $pos->getCountListEmployeeInfaRegMesinListEMp("(".$_SESSION['pos_h_org'].")".$query." and BTRegMesin='1' ".$orders.$limits);
				$arraygtotal = $pos->getCountListEmployeeInfaRegMesinListEMp("(".$_SESSION['pos_h_org'].")".$query." and BTRegMesin='1'");
			}elseif ($cmbstatus=='2'){
				$arrayc = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query." and STS_PEGAWAI='1' ".$orders.$limits);
				$arraygtotal = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query." and STS_PEGAWAI='1'");
			}elseif ($cmbstatus=='3'){
				$arrayc = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query." and STS_PEGAWAI<>'1' ".$orders.$limits);
				$arraygtotal = $pos->getListEmployeeInfaByList("(".$_SESSION['pos_h_org'].")".$query." and STS_PEGAWAI<>'1'");
			}
		}else{
			if ($cmbstatus=='0'){				
				$arrayc = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query.$orders.$limits);				
				$arraygtotal = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query);				
			}elseif ($cmbstatus=='1'){
				$arrayc = $pos->getCountListEmployeeInfaRegMesinListEMp("Employees.ID_BAGIAN='".$cmbdept."'".$query." and BTRegMesin='1' ".$orders.$limits);
				$arraygtotal = $pos->getCountListEmployeeInfaRegMesinListEMp("Employees.ID_BAGIAN='".$cmbdept."'".$query." and BTRegMesin='1'");
			}elseif ($cmbstatus=='2'){
				$arrayc = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query." and STS_PEGAWAI='1' ".$orders.$limits);	
				$arraygtotal = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query." and STS_PEGAWAI='1' ");
			}elseif ($cmbstatus=='3'){
				$arrayc = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query." and STS_PEGAWAI<>'1' ".$orders.$limits);
				$arraygtotal = $pos->getListEmployeeInfaByList("Employees.ID_BAGIAN='".$cmbdept."'".$query." and STS_PEGAWAI<>'1' ");
			}
		}
		
		// exit;
		$result = $arrayc[1];		
		$i=0;			
		$output = array();	
		$data = array();
		$filtered_rows = count($result);	
		$recfilter=count($arraygtotal[1]);
		foreach ($result as $key) {	
			if($key	['STS_PEGAWAI'] == '1'){
				$status = '<span class="label label-success">Active</span>';
				$sts="Active";
			}else{
				$status = '<span class="label label-danger">Not Active</span>';
				$sts="Not Active";
			}
			
			$sub_array = array();
			
			// $sub_array[]=$i+1;
			$sub_array[]='<input type="checkbox" class="sub_chk" data-id="'.$key['USER_ID'].'">';
			$sub_array[]=strtoupper($key['USER_ID']);		
			$sub_array[]=strtoupper($key['NAMA']);
			$sub_array[]=$key['Nama_Bagian'];	
			$sub_array[]=$key['Nama_Jabatan'];
			
			if (trim($key['CARD_ID'])!=''){
				$sub_array[]=$key['FacilityCard'].",".$key['CARD_ID'];					
			}else{
				$sub_array[]='';				
			}
			$sub_array[]=$status;
			
			if($cread=='c'){
				$sub_array[]='<button type="submit" empid="'.$key['USER_ID'].'" nama="'.$key['NAMA'].'" deptid="'.$key['Nama_Bagian'].'"
			posid="'.$key['Nama_Jabatan'].'" cardid="'.$key['FacilityCard'].",".$key['CARD_ID'].'" status="'.$sts.'"	
			class="btn btn-info btnread btn-sm " id="btnread'.$key['USER_ID'].'"  ><i class="fa fa-eye"></i>
			</button>';
			}else{
				$sub_array[]='';
			}
			
			if ($cupdate=='c'){
			$sub_array[]= '<button type="submit" empid="'.$key['USER_ID'].'" class="btn btn-primary btnedit btn-sm " id="btnedit'.$key['USER_ID'].'"  ><i class="fa fa-edit"></i></button>';
			}else{
				$sub_array[]='';
			}
			
			
			if ($cdelete=="c"){
				$sub_array[]= '<button type="submit" empid="'.$key['USER_ID'].'" name="'.$key['NAMA'].'" class="btn  btn-danger btndelete  btn-sm " id="btndelete'.$key['USER_ID'].'" ><i class="fa fa-remove"></i></button>';
			}else{
				$sub_array[]='';
			}
			$i++;
			$data[] = $sub_array;
		}
		
		$output = array(
			"draw"				=>	intval($_POST["draw"]),
			"recordsTotal"		=>	$filtered_rows,
			"recordsFiltered"	=>	$recfilter,
			"data"				=>	$data
		);
		echo json_encode($output);
	}
	
	

	if($method == 'editdata')
	{	
		$empid=sprintf("%08d",$_POST["empid"]);
		
		$array = $pos->getEmployeeByEmpid($empid);
		$data = $array[1];		
		foreach ($data as $row) {
			$output['empid'] = $row['USER_ID'];
			$output['firstname'] = $row['NAMA'];
			$output['faccard'] = $row['FacilityCard'];
			$output['cardidx'] = $row['CARD_ID'];
			$output['userid'] = $row['USER_ID'];	
			$output['txtiddept'] = $row['ID_BAGIAN'];
			$output['txtidpos'] = trim($row['ID_JABATAN']);
			$output['empstatus'] = $row['STS_PEGAWAI'];
			
			// echo "asdsa ".$row['ID_JABATAN']."<br>";
		}		
		echo json_encode($output);
	}	
	
	if ($method=='getaccess'){
		$empid=$_POST["empid"];
		
		$array = $pos->getEmployeeSysAccessByEmpid($empid);
		$data = $array[1];
		$i=0;	
		$output='';
		foreach ($data as $row) {
			$output[$i]['urutan']=$i+1;
			$output[$i]['noid']=$row['NID'];
			
			//cek ip dan lokasi
			$cekh = $pos->getListHardwareKeicoSF3ByNid(intval($row['NID']));
			$arrc=$cekh[1];
			
			$ipadr="Not Found";
			$placen="Not Found";
			if (isset($arrc[0]['IPAddress'])){
				$ipadr=$arrc[0]['IPAddress'];
				$placen=$arrc[0]['Place'];
			}
			$output[$i]['ip']=$ipadr;
			$output[$i]['location']=$placen;
			$output[$i]['level']=$row['Level'];
			
			if ($row['AccessByID']=="" || $row['AccessByID']=="0"){
				$output[$i]['byid']="no";
			}else{
				$output[$i]['byid']=$row['AccessByID'];
			}
			$i++;				
		}
		$datax = array('data' => $output);
		echo json_encode($datax);
	}
	
	if($method == 'save'){			
		$firstname=($_POST['firstname']);			
		$faccard=sprintf("%03d",$_POST['faccard']);
		$cardid=($_POST['cardid']);
		$userid=sprintf("%08d",$_POST["userid"]);
		$txtiddept=($_POST['txtiddept']);
		$txtidpos=($_POST['txtidpos']);		
		$crud=$_POST['crud'];
		$txtstatus=$_POST['txtstatus'];
		
		$pos = new pos();					
		if ($crud=='N'){	
			//add new	
			
			$array = $pos->getEmployeeByEmpidPersinfa($userid);
			$cekada=count($array[1]);
			
			if ($cekada>0){
				$array[0] = false;
				$array[1] = "Failed to Save : ID Exist!";
			}else{		
				$array = $pos->saveEmployeeInfa($userid,$firstname,$faccard,$cardid,$txtiddept,$txtidpos,$txtstatus); 
				//save log events		
				$details="Save Userid ".$userid;
				//save log events					
				$savelog = $pos->update_log_events("Employee-->Employee Data",$details,$user_ip,$_SESSION['user']);
			}
		}else{
			$array = $pos->updateEmployeeInfa($userid,$firstname,$faccard,$cardid,$txtiddept,$txtidpos,$txtstatus);
			//save log events		
			$details="Update Userid ".$userid;
			$savelog = $pos->update_log_events("Employee-->Employee Data",$details,$user_ip,$_SESSION['user']);
		}
			
		
		
		$result['result'] = $array[0];
		$result['error'] = $array[1];
		echo json_encode($result);
	}
	
	if($method=='viewdata'){
		$userid=strtoupper($_POST['userid']);
		$nama=strtoupper($_POST['nama']);
		$cardid=($_POST['cardid']);	
		$deptid=($_POST['deptid']);
		$posid=($_POST['posid']);
		$status=($_POST['status']);
		if(strtolower($status) == 'active'){
			$status = '<span class="label label-success">Active</span>';			
		}else{
			$status = '<span class="label label-danger">Not Active</span>';			
		}
		
		$output='<div class="nav-tabs-custom">
					<ul class="nav nav-tabs">
					  <li class="active"><a href="#tab_11" data-toggle="tab">Employment Data</a></li>
					  <li><a href="#tab_21" data-toggle="tab">Access Authorization</a></li>                  
					</ul>
					<div class="tab-content">
						<div class="tab-pane active" id="tab_11">								
							<form class="form-horizontal">';	
						$output.= '<div class="table-responsive">
										<table class="table table-boredered">
											<tr>
												<td>User ID</td>
												<td>: '.$userid.'</td>
											</tr>
											<tr>
												<td>Nama</td>
												<td>: '.$nama.'</td>
											</tr>	
											<tr>
												<td>Card ID</td>
												<td>: '.$cardid.'</td>
											</tr>
											<tr>
												<td>Department</td>
												<td>: '.$deptid.'</td>
											</tr>
											<tr>
												<td>Position</td>
												<td>: '.$posid.'</td>
											</tr>
											<tr>
												<td>Status</td>
												<td>: '.$status.'</td>
											</tr>								
										</table>
									</div>
								</form>								
						</div>
					
						<div class="tab-pane" id="tab_21">
							<div style="overflow:auto;height:242px">         
								<table id="table_access1" class="table  table-bordered table-hover ">				
									<thead>
										<tr class="tableheader">
										  <th style="width:50px">#</th>
										  <th style="width:150px">Noid</th>
										  <th style="width:100px">IP</th>
										  <th style="width:100px">Location</th>			  
										  <th style="width:100px">Level</th>
										  <th style="width:100px">AccessByID</th>
										</tr>
									</thead>';
										$arrayc = $pos->getEmployeeSysAccessByEmpid($userid);
										$datac = $arrayc[1];
										$i=0;	
										$no=0;
										foreach ($datac as $row) {										    
											$cekh = $pos->getListHardwareKeicoSF3ByNid(intval($row['NID']));
											$arrc=$cekh[1];	
											$ipadr="Not Found";
											$placen="Not Found";
											if (isset($arrc[0]['IPAddress'])){
												$ipadr=$arrc[0]['IPAddress'];
												$placen=$arrc[0]['Place'];
											}
											$i++;	

											if ($row['AccessByID']=="" || $row['AccessByID']=="0"){
												$accessbyid="no";
											}else{
												$accessbyid=$row['AccessByID'];
											}
			
											$output.='
											<tr>
												<td>'.$i.'</td>
												<td>'.$row['NID'].'</td>
												<td>'.$ipadr.'</td>
												<td>'.$placen.'</td>
												<td>'.$row['Level'].'</td>
												<td>'.$accessbyid.'</td>
										    </tr>';
										}
										
									$output.='<tbody></tbody> 
								</table>		
							</div>	 
						</div>
					</div>
			</div>';
		echo $output;
	}
} else {
	exit('No direct access allowed.');
}