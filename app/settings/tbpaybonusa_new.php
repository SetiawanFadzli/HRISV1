<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
/**
 * Edit : Rahim Pulungan
 * Date : 09 Oct 2015
 */

    include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";

	getSystem();

    $companyids		=	getMyCookies("companyselect_".getMyCookies('keico_username'));


	$valuemenu		=	"tbpaylistbonusa.php";
	$fndmenu		=	intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$module			=	"Payroll";
	$menu			=	"THR Table";

    $myurls			=	explode("/", $_SERVER["PHP_SELF"]);
    $uris			=	explode("?", $myurls[count($myurls) - 1]);
    $uri			=	$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	$lastnumber 	=	35;  //depand on number of field array
	$lastnumber2 	= 	15;  //depand on number of field array
	

	if ($_POST["save"]) {
        $grpmenuaccessa	=	$_POST["grpmenuaccessa"];
        $datepicker 	=	$_POST['datepicker'];
        $datepicker2 	= 	$_POST['datepicker2'];
        $monthpay 		= 	$_POST['monthpay'];
        $opsi			= 	$_POST['opsi'];
        $amount 		= 	$_POST['amount'];
        $present		= 	$_POST['present'];
        $amount2 		= 	$_POST['amount2'];
        $present2 		= 	$_POST['present2'];
        $based	 		= 	$_POST['based'];
        $minwork 		= 	$_POST['minwork'];
        $multiple	 	= 	$_POST['multiple'];
        $strdesc 		= 	$_POST['strdesc'];
		$month			=	$_POST['month'];
		$year			=	$_POST['year'];
		$persentaseA	=	$_POST['persentaseA'];
		$persentaseB	=	$_POST['persentaseB'];
		$persentaseC	=	$_POST['persentaseC'];
		$persentaseD	=	$_POST['persentaseD'];
		$persentaseE	=	$_POST['persentaseE'];
		$created_date	=	date("Y-m-d");
		$created_user	=	getMyCookies("keico_username");
		$mod_date		=	date("Y-m-d");
		$mod_user		=	getMyCookies("keico_username");
		$groupname		=	$_POST['groupname'];
        save();
	} else {
		if($_POST['clear']){
			$month	=	"";
			$year	=	"";
		}else{
			$month	=	getMyCookies("month");
			$year	=	getMyCookies("year");
		}
		$query 	= 	"select * from `tbpaybonusa` where `month`='$month' and `year`='$year'";
		$mysql				=	sql_query($query);
        $r 					= 	sql_fetch_array($mysql,MYSQLI_ASSOC);

        $grpmenuaccessa		=	$r["bonusgrp"];
        $datepicker 		= 	$r['datefr'];
        $datepicker2 		= 	$r['datetl'];
        $monthpay 			= 	$r['monthpay'];
        $opsi				= 	$r['opsi'];
        $amount 			= 	number_format(floatval(decrypt($r['amount'])), 0, ".", ",");
        $present 			= 	$r['present'];
        $amount2 			= 	number_format(floatval(decrypt($r['amount2'])), 0, ".", ",");
        $present2 			= 	$r['present2'];
        $based 				= 	$r['based'];
        $minwork			= 	$r['minwork'];
        $multiple 			= 	$r['multiple'];
        $strdesc 			= 	$r['strdesc'];
		$e_month			=	$r['month'];
		$e_year				=	$r['year'];
		$PERSENTASEA		=	$r['persentaseA'];
		$PERSENTASEB		=	$r['persentaseB'];
		$PERSENTASEC		=	$r['persentaseC'];
		$PERSENTASED		=	$r['persentaseD'];
		$PERSENTASEE		=	$r['persentaseE'];
		$groupname			=	$r['bonusgrp'];
    }

	function save(){
        // Variable form
        global $grpmenuaccessa;
        global $datepicker;
        global $datepicker2;
        global $monthpay;
        global $amount;
        global $opsi;
        global $present;
        global $amount2;
        global $present2;
        global $based;
        global $minwork;
        global $multiple;
        global $strdesc;
        global $companyids;

        // Variable system, don't erase
        global $now;
        global $msg;
        global $keico_username;
        global $fndmenu;
        global $arrmenuupd;
        global $arrmenuwrt;
        global $module;
        global $menu;
        global $uri;
        global $valuemenu;
		GLOBAL $month;
		GLOBAL $year;
		GLOBAL $persentaseA;
		GLOBAL $persentaseB;
		GLOBAL $persentaseC;
		GLOBAL $persentaseD;
		GLOBAL $persentaseE;
		GLOBAL $created_date;
		GLOBAL $created_user;
		GLOBAL $mod_date;
		GLOBAL $mod_user;
		global $groupname;
		
        $amount		=	str_replace(",", "", $amount);
        $amount2	=	str_replace(",", "", $amount2);

        $id			=	getMyCookies("bonusgrp");
        $id2		=	getMyCookies("datefr");
        $id3		=	getMyCookies("datetl");
		
		$S_bonus	=	"SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='$groupname' and `companyid`='$companyids' and `month`='$month' AND `year`='$year'";
		
		$Q_bonus	=	sql_query($S_bonus);
		$C_bonus	=	sql_num_rows($Q_bonus);
		
		if($C_bonus < 1){
			$sqlquery	=	"INSERT INTO `tbpaybonusa` (`bonusgrp`,`companyid`,`datefr`,`datetl`,`month`,`year`,`persentaseA`,`persentaseB`,`persentaseC`,`persentaseD`,`persentaseE`, `created_date`, `created_user`, `mod_date`, `mod_user`, `strdesc`) VALUES ('$groupname','$companyids','$datepicker','','$month','$year','$persentaseA','$persentaseB','$persentaseC','$persentaseD','$persentaseE', '$created_date', '$created_user', '$mod_date', '$mod_user', '$strdesc')";
		}else{
			$sqlquery	=	"UPDATE `tbpaybonusa` SET	`datefr`='$datepicker', `persentaseA`='$persentaseA', `persentaseB`='$persentaseB',`persentaseC`='$persentaseC',`persentaseD`='$persentaseD',`persentaseE`='$persentaseE', `mod_date`='$mod_date', `mod_user`='$mod_user', `strdesc`='$strdesc' WHERE `bonusgrp`='$groupname' and `companyid`='$companyids' and `month`='$month' AND `year`='$year' ";
		}
		

        /*if(($id != $grpmenuaccessa || $id == "") && ($id2 != $datepicker || $id2 == "") && ($id3 != $datepicker2 || $id3 == "")){
            $sqlquery = "SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='$grpmenuaccessa' and `datefr`='$datepicker' and
                        `datetl`='$datepicker' and `companyid`='$companyids'";
            $mysql = sql_query($sqlquery);
            $r = sql_fetch_array($mysql,MYSQLI_ASSOC);
            if (!$r) {
                if ($id == "" && $id2 == "" && $id3 == "") {
                    if ($fndmenu > 0)
                        if ($arrmenuwrt[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "insert into `tbpaybonusa` (`bonusgrp`, `datefr`, `datetl`, `companyid`, `monthpay`, `opsi`,
                                    `amount`, `amount2`, `present`, `present2`, `based`, `minwork`, `multiple`, `strdesc`, `updated`,
                                    `username`) values ('$grpmenuaccessa', '$datepicker', '$datepicker2', '$companyids', '$monthpay',
                                    '$opsi', '" . encrypt($amount) . "', '$present', '" . encrypt($amount2) ."', '$present2',
                                    '$based', '$minwork', '$multiple', '$strdesc', NOW(), '$keico_username')";

                        $aktif = 0;
                    } else $msg = "You don't have access to write data..";
                } else {
                    if ($fndmenu > 0)
                        if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "update `tbpaybonusa` set `bonusgrp`='$grpmenuaccessa', `companyid`='$companyids', `datefr`='$datepicker',
                                    `datetl`='$datepicker2', `monthpay`='$monthpay', `opsi`='$opsi', `amount`='" . encrypt($amount) . "',
                                    `amount2`='" . encrypt($amount2) . "', `present`='$present', `present2`='$present2', `based`='$based',
                                    `minwork`='$minwork', `multiple`='$multiple', `strdesc`='$strdesc', `updated`=NOW(), `username`='$keico_username'
                                    WHERE `bonusgrp`='$id' and `datefr`='$id2' and `datetl`='$id3' and `companyid`='$companyids'";

                        $aktif = 1;
                    } else $msg = "You don't have access to update data..";
                }
            } else $msg = "This group already exists in list..";
        } else {
            if ($fndmenu > 0)
                if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            else $authorized = 0;

            if ($authorized == 1) {
                $sqlquery = "update `tbpaybonusa` set `bonusgrp`='$grpmenuaccessa', `companyid`='$companyids', `datefr`='$datepicker',
                            `datetl`='$datepicker2', `monthpay`='$monthpay', `opsi`='$opsi', `amount`='" . encrypt($amount) . "',
                            `amount2`='" . encrypt($amount2) . "', `present`='$present', `present2`='$present2', `based`='$based',
                            `minwork`='$minwork', `multiple`='$multiple', `strdesc`='$strdesc', `updated`=NOW(), `username`='$keico_username'
                            WHERE `bonusgrp`='$id' and `datefr`='$id2' and `datetl`='$id3' and `companyid`='$companyids'";

                $aktif = 1;
            } else $msg = "You don't have access to update data..";
        }*/

        if ($msg == "") {	
			
            $hasil = sql_query($sqlquery);
            if ($hasil) {
                if ($aktif == 0)  Log_User($module, $menu, $keico_username, "Add", $grpmenuaccessa);
                else Log_User($module, $menu, $keico_username, "Update", $grpmenuaccessa);

                if($aktif == 1) {
                    $query="UPDATE `tbempinfa` SET `paybonusid`='$grpmenuaccessa' WHERE `paybonusid`='$id'";
                    sql_query($query);
                }

                $msg = "Save process success..";

                echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=$valuemenu';</script>";
            } else $msg = "Save process fail..";
        }

        $amount=number_format(floatval($amount), 0, ".", ",");
        $amount2=number_format(floatval($amount2), 0, ".", ",");
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m") . "-01";}
    if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), cal_days_in_month(CAL_GREGORIAN,date("m"), date("Y")), date("Y")));}

    $opsi=$opsi == ""? 0: $opsi;
?>
<html>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );

        $( "#datepicker2" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
function URLSubmit(){
	document.frmTHR.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaybonusa.php&action=changelist';
	document.frmTHR.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var group2=document.getElementById('grpleveltrka').value;
	if (group.replace(" ","")!="" && group2.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker');
		}else{
			return false;
		}
	}else{
		if (group.replace(" ","")==""){
			alert('THR group empty..');
			return false;
		}else if (group2.replace(" ","")==""){
			alert('Level transaction empty..');
			return false;
		}
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}

function keynumbers(e){
	var unicode=e.charCode? e.charCode : e.keyCode
	if (unicode!=8){ if (unicode<48||unicode>57) return false }
}
</script>
    <style type="text/css">
       
    </style>
<body>
<p class="title_top_content">Bonus Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaybonusa.php" name="frmTHR">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
        <table width="850" border="0" cellspacing="2" cellpadding="2">
            <tr>
                <td height="30" colspan="2" class="title_in_box1">Bonus Table Information</td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
			<tr>
                <td width="125" height="27"><strong>Group Name</strong></td>
				<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $groupname;?>" size="10" name="groupname"/> </td>
			</tr>
            <tr>
                <td width="125" height="27"><strong>Month Pay</strong></td>
                <td width="175">
					<select name="month">
						<?php
							$arr_month	=	array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
							
							for($a=1;$a<=count($arr_month);$a++){
								$MONTH	=	$arr_month[$a];
								
								if($MONTH==$e_month){
									$selected	=	"selected='selected'";
								}else{
									$selected	=	"";
								}
						?>
								<option <?php echo $selected;?> value="<?php echo $MONTH;?>"><?php echo $MONTH;?></option>
						<?php
							}
						?>
					</select>
					
					<select name="year">
						<?php
							for($a=2000;$a<=date("Y")+12;$a++){
								$YEAR	=	$a;
								
								if($YEAR==$e_year){
									$selected	=	"selected='selected'";
								}else{
									$selected	=	"";
								}
						?>
								<option <?php echo $selected;?> value="<?php echo $YEAR;?>"><?php echo $YEAR;?></option>
						<?php
							}
						?>
					</select>
				</td>
            </tr>
            <tr>
                <td><strong>Date Pay</strong></td>
                <td>
                    <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
					&nbsp;
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
					&nbsp;Calc for working periode
                </td>
            </tr>
            
            <tr>
                <td><strong>Persentase Bonus</strong></td>
                <td>
                    <table>
						<tr>
							<td><input readonly type="text" onkeyup='CleanSpecialChar(this.value,this);' value="A" size="1" style="text-align:center"/> = </td>
							<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $PERSENTASEA;?>" size="2" name="persentaseA"/> %</td>
						</tr>
						<tr>
							<td><input readonly type="text" onkeyup='CleanSpecialChar(this.value,this);' value="B" size="1" style="text-align:center"/> = </td>
							<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $PERSENTASEB;?>" size="2" name="persentaseB"/> %</td>
						</tr>
						<tr>
							<td><input readonly type="text" onkeyup='CleanSpecialChar(this.value,this);' value="C" size="1" style="text-align:center"/> = </td>
							<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $PERSENTASEC;?>" size="2" name="persentaseC"/> %</td>
							<td><strong>Look for performance appraisal</strong>
						</tr>
						<tr>
							<td><input readonly type="text" onkeyup='CleanSpecialChar(this.value,this);' value="D" size="1" style="text-align:center"/> = </td>
							<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $PERSENTASED;?>" size="2" name="persentaseD"/> %</td>
						</tr>
						<tr>
							<td><input readonly type="text" onkeyup='CleanSpecialChar(this.value,this);' value="E" size="1" style="text-align:center"/> = </td>
							<td><input type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?PHP echo $PERSENTASEE;?>" size="2" name="persentaseE"/> %</td>
						</tr>
					</table>
                </td>
            </tr>
            
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            
            <tr>
                <td valign="top" style="padding-top:5px"><strong>Description</strong></td>
                <td style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
        </table>
    </div>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
        <table width="850" border="0" cellspacing="2" cellpadding="2">
            <tr>
                <td height="30" class="title_in_box2"></td>
            </tr>
            <tr>
                <td height="5"></td>
            </tr>
            <tr>
                <td class="asADS">
					<?php if($fnmu=='c'){ ?>
                    <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis; ?> onClick="return saveClick();">
                    <?php
					}
					?>
					<input type="submit" name="clear" class="button_other" value="Clear">
                    <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=<?php echo $valuemenu; ?>'" class="button_delete">
                    <?php if(!empty($msg)) echo str_repeat("&nbsp;", 3) . $msg; ?>
                    <?php echo "<span style=\"color:#F00000;font-weight: bold;\"><br /><br />" . str_repeat("&nbsp;", 3) . "* = Required</span>"; ?>
                </td>
            </tr>
            <tr>
                <td height="5"></td>
            </tr>
        </table>
    </div>
</form>
</body>
</html>
