<?php	
	
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="";//"border: 1px solid #666; $bbs";
	$brt="";//$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb="";//$br . " " . $bt . " " . $bb;
	$bg="";//"background: #CCC;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$username=getMyCookies("keico_username");
	
		
	
	$output="<style>*{ margin: 0; padding: 0; font-family: Calibri; font-size: 8px; }</style>";
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 33px; $fw;\">No.</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 90px; $fw;\">ACC.NO</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 120px; $fw;\">Trans. Ammount</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 100px; $fw;\">Emp. Number</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 120px; $fw;\">Emp. Name</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt width: 100px; $fw;\">Dept</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt width: 100px; $fw;\">Trans.Date</td>				
			</tr>";
			
			
	$NO=0;	
	$query="SELECT * FROM `rptpayinstbanka_".$keico_username."` order by deptid";	
	// echo $query;exit;
	$sql1=sql_query($query);
	while($r=sql_fetch_array($sql1,MYSQLI_ASSOC)){
		$NO++;		
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		
		$output.="
			<tr>
				<td align=\"right\" style=\"$brtbs $fn\">{$NO}</td>
				<td align=\"left\" style=\"$brtb\">" . $r["accnumber"] . "</td>
				<td align=\"right\" style=\"$brtb\">" . decrypt($r["bankamount"]) . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["empid"] . "</td>								
				<td align=\"left\" style=\"$brtb\">" . strtoupper($r["name"]) . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["deptid"] . "</td>
				<td align=\"right\" style=\"$brtb\">" . date('d-M-Y') . "</td>
			</tr>";
	}
	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=transperbank" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
exit;