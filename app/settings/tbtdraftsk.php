<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistdrafsk.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	//untuk CRUD	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	//end CRUD BY TOTO 30 JULI 2019
	$hal="Table Draft SK";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlistdrafsk.php");exit();}
	
	
	$idnumber = getMyCookies("idnumber");
	
	$readonly='';
	$sqlquery="SELECT * FROM `tbtdraftsk` WHERE `id`='$idnumber'";	
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
		$draftname=$data['draftname'];		
		$startdate=$data['startdate'];
		$enddate=$data['enddate'];
		$filename=$data['file'];
		$readonly="readonly";
	}
?>
<html>
<head>
<title>Table ->Draft SK</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>

<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var category=frm.draftname.value.replace(" ","");
		if (category!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{		
			alert('Require is empty..');
			return false;
		}
	}
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "drop" );
	});
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Contract Draft SK</span></p>
  <form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=uploaddraftsk.php" method="post" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Draft Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong> Draft Name</strong></td>
        <td width="786">
        <input name="draftname" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $draftname; ?>"  size="35" <?php echo $readonly;?>/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
		<?php if ($readonly!=''){ ?>
		<td><a href="draftsk/<?php echo $filename ?>" target="_blank">view file</a></td>
		<?php } ?>
      </tr>
      <tr>
		<td width="126" height="27">
		<input type="file" name="file" />
		</td> 
	  </tr>
	  <tr>	
		<td><label>Please choice document with extention .DOC or DOCX <?php echo "(".$filename.")"; ?> </label></td>
      </tr>
	  
	  <tr>
	  <td width="126" height="27"><strong>Start Date</strong></td>
      <td width="786">
	  <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker" id="datepicker" value="<?php echo $startdate;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      
	  </tr>
	  <tr>
	  <td width="126" height="27"><strong>End Date</strong></td>
      <td width="786">
      <input type="text" onkeyup='CleanSpecialChar(this.value,this);' name="datepicker2" id="datepicker2" value="<?php echo $enddate;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
	  </tr>
	   <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>Variable Defined in Document DOC/DOCX :</label></td>
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>1. ${nourut}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>7. ${monthheader}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>13. ${yearheader}</label></td>				
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>2. ${name}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>8. ${date_active}</label></td>		
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>14. ${new_divisionid}</label></td>
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>3. ${new_positionid}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>9. ${new_deptid}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>15. ${new_spv}</label></td>
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>4. ${new_place}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>10. ${new_level}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>16. ${reason}</label></td>
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>5. ${new_grade}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>11. ${empstsid}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>17. ${notransfer}</label></td>
      </tr>
	  <tr>
        <td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>6. ${empid}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>12. ${datenow}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>18. ${old_positionid}</label></td>
		<td style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><label>19. ${old_place}</label></td>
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
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			<?php if($fnmu=='c'){ ?>
				<input type="submit" name="save" value="   save   " onClick="return tanyasave()">
			<?php
			}
			?>
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistdrafsk.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Require</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
