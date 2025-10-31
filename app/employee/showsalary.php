<?php
	error_reporting(0);
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_terbilang.php";
	include "function_file/function_history.php";
	
	getSystem();
	
	// if(!isset($_SESSION['token'])){		
		// $_SESSION['token']=encrypt(date('YmdHis'));
	// }

	global $label; global $field;
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistsalarya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Salary Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php"); exit;}  	
	
	$empid = getMyCookies("empidcookies");
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
			  </script>";
		exit;
	}
	?>
	<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<title>Employee -> Salary Employee <?php echo $_GET['year']?></title>
<?php 
	echo $grabber; 
	$date=$_GET['date'];

	if(!isset($_POST['save'])){
		$_POST['save']="";
	}
	
	if(!isset($_GET["event"])){
		$_GET["event"]="";
	}

	if(!isset($_GET["salchange"])){
		$_GET["salchange"]="";
	}
	
	if ($_POST['save']){
		// if ($_SESSION['token']!=$_POST['token_form']){
			// unset($_SESSION['token']);
		// }else{
			$dt=$_POST['year']."-".$_POST['month']."-".$_POST['day'];
			$sly=encrypt(floatval(str_replace(",", "", $_POST['salary'])));
			$currid='Rp';//$_POST['currid'];
			
			$s="select * from `tbempprssalarya` where `empid`='$empid' and `date`='$dt'";
			$q=sql_query($s);
			$c=sql_num_rows($q);
			
			if($c > 0){
				$s="UPDATE `tbempprssalarya` set `salarynew`='$sly', `status`='1', `gradeid`='".$_POST['gradeid']."',`kurs`='$currid' where `empid`='$empid' and `date`='$dt'";
				sql_query($s);
			}else{
				$s="select * from `tbempprssalarya` where `empid`='$empid' ORDER BY `date` DESC";
				$q=sql_query($s);
				$r=sql_fetch_array($q, MYSQLI_ASSOC);
				$slyold=$r["salaryold"];
				
				$s="INSERT INTO `tbempprssalarya` (`empid`, `date`, `salarynew`, `salaryold`, `status`, `gradeid`,`kurs`) VALUES 
					('$empid', '$dt', '$sly', '$slyold', '1', '".$_POST['gradeid']."','$currid')";
				
				// echo "68 =>".$s."<br/>";exit;
				sql_query($s);	
			}
			// echo "82 =>".$s."<br/>";
			// exit;
				
			setMyCookies("salary",$_POST['salary']);
			setMyCookies("year",$_POST['year']);
			
			if($_POST["salary"] > 0 && $_POST['salchange'] == 1){
				@setcookie("salchange", 1, time() + 3600, "/");
				@setcookie("dtchange", date("Y-m-d"), time() + 3600, "/");
			}
			
			if($dt >= $date){
				echo "<script>
					top.mainFrame.document.getElementById('samount".$_POST['year']."').value='".$_POST['salary']."';
					top.mainFrame.document.getElementById('sdtreal".$_POST['year']."').value='".$dt."';
					top.mainFrame.document.getElementById('salchange').value='1';
					parent.frames.document.getElementById('cboxClose').click();
				</script>";
			}
			echo "<script>
					top.mainFrame.document.getElementById('samount".$_POST['year']."').value='".$_POST['salary']."';
					top.mainFrame.document.getElementById('sdtreal".$_POST['year']."').value='".$dt."';
					top.mainFrame.document.getElementById('salchange').value='1';
					parent.frames.document.getElementById('cboxClose').click();
				</script>";
		// }
	} else if($_GET["event"] == "delete"){
		$query="DELETE FROM `tbempprssalarya` WHERE `empid`='{$_GET["empid"]}' and `date`='{$date}'";
		sql_query($query);
		
		$s="select * from `tbempprssalarya` where `empid`='{$_GET["empid"]}' 
			and LEFT(`date`,4)='{$_GET["year"]}' ORDER BY `date` ASC";
		$q=sql_query($s);
		$n=sql_num_rows($q);
		if($n <= 1){
			echo "<script>
				parent.frames.document.getElementById('cboxClose').click();
			</script>";
		}
	}
	
	if($_GET['action']=="change"){
		$gradeid=$_POST['gradeid'];
		$S="SELECT * FROM `tbpaygradea` WHERE `gradeid`='$gradeid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		$rangefr=$D['ammountfr'];
		$rangetl=$D['ammountl'];
		
		// echo "125 =>".$gradeid."<br/>";
	}
?>

<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		for(i=1; i<=5; i++){
			$( "#sdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#sdate" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#tdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#tdate" + i ).datepicker( "option", "showAnim", "slideDown" );
		}		
	});
	
	function cekDate2(varID){
		/*var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}*/
		
		var ammount = document.getElementById("salary").value;
		var ammount2 = parseInt(ammount.replace(/,/gi,""));
		
		var rangefr = parseInt(document.getElementById("rangefr").value);
		var rangetl = parseInt(document.getElementById("rangetl").value);
		// alert(ammount);
		if(ammount < rangefr){
			
			alert('Amount out of range'); return false;
		}
	}
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("currid").value;
		var d=document.getElementById("salary").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
	
	function myOpenWindow(varfile, idfile) {
		myWindowHandle = window.open(varfile ,'myWindowName','resizable,status,scrollbars=yes,width=1100,height=900,top=80,left=80');
	}

	function showSalary(){
		$('a#showSalary').trigger("click");
	}
	
	function confirmDelete(id, dt){
		if(confirm("Are you sure delete this data ?!")){
			var url="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=showsalary.php&action=change&";
			url=url + "year=<?php echo $_GET['year']?>&empid="+ id +"&date="+ dt +"&event=";
			url=url + "delete";
			
			document.location=url;
		}
	}
	function isNumber(evt) {
			  var theEvent = evt || window.event;
			  var key = theEvent.keyCode || theEvent.which;
			  key = String.fromCharCode(key);
			  if (key.length == 0) return;
			  var regex = /^[0-9\b]+$/;
			  if (!regex.test(key)) {
				  theEvent.returnValue = false;
				  if (theEvent.preventDefault) theEvent.preventDefault();
			  }
	}
	
	function rangeInput(){
		
		
		
		var ammount = document.getElementById("salary").value;
		var ammount2 = parseInt(ammount.replace(/,/gi,""));
		var rangefr = parseInt(document.getElementById("rangefr").value);
		var rangetl = parseInt(document.getElementById("rangetl").value);
		// alert(ammount2);
		if(ammount2 > rangetl){
			document.getElementById("salary").value=rangefr;
		}
	}
</script>

<style type="text/css">
.select{
	min-width: 155px;	
}
</style>
</head>

<body id="showsalary">
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Salary Information <?php echo $_GET['year']?></div>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=showsalary.php&action=change&year=<?php echo $_GET['year']?>" method="POST" name="frmList">
  <div style="margin-top:20px;">
	<input type="hidden" name="token_form" id="token_form" value="<?php echo $_SESSION['token'];?>">
		<table width="500" border="0" cellpadding="0" cellspacing="0" style="margin-top:20px">
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td>
											<div class="listheader">
												<table width="100%" border="0" cellpadding="0" cellspacing="0">
													<tbody>
														<tr>
															<td width="5" align="center"></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
														</tr>
													</tbody>
												</table>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<table width="100%" border="0" cellpadding="0" cellspacing="0">
								<tbody>
									<tr>
										<td class="fieldlisth">&nbsp;</td>
										<td class="fieldlisth">Date</td>
										<!--<td class="fieldlisth">Kurs</td>-->
										<td class="fieldlisth">Grade</td>
										<td class="fieldlisth">Amount</td>
									</tr>
									<?php
									$years=$_GET['year'];
									$s="select * from `tbempprssalarya` where `empid`='$empid' 
										and LEFT(`date`,4)='$years' ORDER BY `date` ASC";
									
									$q=sql_query($s);
									$n=sql_num_rows($q);
									$a=0;
									// $gradeid="";
									while($d=sql_fetch_array($q, MYSQLI_ASSOC, MYSQLI_ASSOC)){
										
										if($a == $n - 1){
											
											$sal=floatval(decrypt($d['salarynew']));
											
											if(stristr($sal, "."))
												$salNow=number_format($sal, 2, ".", ",");
											else
												$salNow=number_format($sal, 0, ".", ",");
												
											// break;
										}
										
										$a++;
										if($d['salarynew']<>""){
											$salary=floatval(decrypt($d['salarynew']));
											
											if(stristr($salary, "."))
												$salary=number_format($salary, 2, ".", ",");
											else
												$salary=number_format($salary, 0, ".", ",");
										}else{
											$salary="0";
										}
										
										$S2="SELECT * FROM `tbpaygradea` WHERE `gradeid`='".$d['gradeid']."'";
										$Q2=sql_query($S2);
										$D2=sql_fetch_array($Q2,1);
									?>
										<tr>
											<td class="fieldvalue" style="text-align:center; width: 22px; padding-left: 5px;"><img src="images/closed.jpg" width="20" height="20" onClick="confirmDelete('<?php echo $d['empid'];?>', '<?php echo $d['date'];?>');" title="Delete Row" onMouseOver="this.style.cursor='pointer'" /></td>
											<td class="fieldvalue" style="text-align:center"><?php echo $d['date'];?></td>
											<!--<td class="fieldvalue" style="text-align:center"><?php echo $d['kurs'];?></td>-->
											<td class="fieldvalue" style="text-align:center"><?php echo $D2['gradename'];?></td>
											<td class="fieldvalue" style="text-align:center"><?php echo number_format(floatval(decrypt($d['salarynew'])), 0, ".", ",");?></td>
										</tr>
									<?php
										if($_GET['action']=="change"){
											$gradeid=$_POST['gradeid'];
											$S3="SELECT * FROM `tbpaygradea` WHERE `gradeid`='".$gradeid."'";
											$Q3=sql_query($S3);
											$D3=sql_fetch_array($Q3,1);
											
											$salNow=$D3['ammountfr'];
											// echo "Salnow =>".$salNow."<br/>";
										}else{
											$rangefr=$D2['ammountfr'];
											$rangetl=$D2['ammountl'];
											if($salary=="" || $salary==0){
												$salNow=$D2['ammountfr'];
											}else{
												$salNow=$salary;
											}
												$gradeid=$d['gradeid'];
												$currid=$d['kurs'];
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</td>
				</tr>	
			</tbody>
			
			
		</table>
 </form>
		<br/>
		<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=showsalary.php&action=change&year=<?php echo $_GET['year']?>&date=<?php echo $_GET['date']?>" method="POST" name="frmEMP">
		
		
		
		<table>
			
			<tr>
				<td>
					<strong>Grade Salary : &nbsp; &nbsp; &nbsp;</strong>
				</td>
				<td>
					<select name="gradeid" onChange="frmEMP.submit();">
						<option></option>
						<?php
						$S="SELECT * FROM `tbpaygradea`";
						$Q=sql_query($S);
						while($D=sql_fetch_array($Q, MYSQLI_ASSOC)){
							if($gradeid==$D['gradeid']){
								$ya = "selected='selected'";
							}else{
								$ya = "";
							}
						?>
							<option <?php echo $ya;?> value="<?php echo $D['gradeid'];?>"><?php echo $D['gradename'];?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td><strong>Range</strong></td>
				<td><?php echo $rangefr;?> - <?php echo $rangetl;?></td>
				<input style="display:none" type="text" value="<?php echo $rangefr;?>" id="rangefr" name="rangefr"/>
				<input style="display:none" type="text" value="<?php echo $rangetl;?>" id="rangetl" name="rangetl"/>
			</tr>
			<tr>
				<td>
					<strong>Amount : &nbsp; &nbsp; &nbsp;</strong>
				</td>
				<td>
					<input name="salary" value="<?php echo $salNow;?>" type="text" onKeyPress="return isNumber(event)" style="width: 200px;" onChange="document.getElementById('salchange').value='1';" onKeyUp="rangeInput()" id="salary" /><br /><br />
				</td>
			</tr>
			
			<tr>
				<Td>
					<strong>Periode : &nbsp; &nbsp; &nbsp;</strong>  
				</td>
				<td>
					<select name="day" id="day">
						<?php
							list($a,$b,$c)=explode("-",$date);
							for($i=1; $i <= 31; $i++){
								$ya=($i==$c)? " selected" : "";
								echo "<option value=\"".sprintf('%02d',$i)."\"{$ya}>".sprintf('%02d',$i)."</option>";
							}
						?>
					</select>
					<select name="month" id="month" onChange="changeDay();">
						<?php
							$ARR=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", 
									   "Oktober", "November", "Desember");
							for($i=1; $i <= 12; $i++){
								$ya=($i==$b)? " selected" : "";
								
								echo "<option value=\"".sprintf('%02d',$i)."\"{$ya}>".$ARR[$i]."</option>";
							}
						?>
					</select>
					<input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="year" id="year" maxlength="4" size="4" value="<?php echo $_GET['year']?>" readonly />
				</td>
			</tr>
			
			<tr>
				<td><input name="save" type="submit" value="Save" class="button_add" style="margin: 0;" onClick="return cekDate2();" /></td>
				<td><input type="hidden" name="date" id="date" value="<?php echo date("Y-m-d", strtotime(date("Y-m-d")) + (86400 * 7)); ?>" /></td>
			</tr>
		</table>
		
		
		
		
        
		
        
  </div>
  <br /><br />
  </form>
<script>
function cekDate(){
	var dt=$("#date").val();
	var y=$("#year").val();
	var m=$("#month").val();
	var e=$("#day").val();
	var dt2=y + "-" + m + "-" + e;
	
	if(dt2 > dt){
		alert("Date can not be greater than " + dt);
		
		return false;
	}
	
	return true;	
}

function changeDay(){
	var y=$("#year").val();
	var m=$("#month").val();
	var e=$("#day").val();
	var dt=new Date(y, m, 0, 23, 59, 59);
	var d=dt.getDate();
	
	e=e >= d? d: e;
		
	var out="";
	
	for(i=1; i <= d; i++){
		f=i.toString().length == 1? "0" + i: i;
		g=e == f? " selected": "";
		
		out+="<option value=\"" + f + "\"" + g + ">" + f + "</option>";
	}
	
	$("#day").html(out);
}

$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});
</script>
</body>
</html>
