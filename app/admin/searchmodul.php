<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
echo "mmmmm ".$_POST['method'];
if($_POST['method'] == 'search_item'){	
		echo "masukloh";
		$moduls=$_POST['moduls'];
		
		$output = '';
		if (strtolower($moduls)=="attendance"){
			$datanya = array('early' => 'Early Out','late' => 'Late Permite','out' => 'Out Permite','leave' => 'Leave Permite','manual' => 'Manual Input','ot' => 'Overtime','re' => 'ReEntry Permite');
		}elseif (strtolower($moduls)=="benefit"){
			$datanya = array('loan' => 'Loan Request');
		}elseif (strtolower($moduls)=="employee"){
			$datanya = array('transfer' => 'Employee Transfer');
		}elseif (strtolower($moduls)=="training"){
			$datanya = array('training' => 'Request Training');
		}
		$options = '';
		$options .= '<option>---Select Item---</option>';		
		foreach($datannya as $code => $name) {
		  $options .= "<option value=\"$code\">$name</option>\n";
		}
		$select = "<select name=\"country\">\n$options\n</select>";
		echo $select;
}
?>
