<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_username=getMyCookies('keico_username');
	setMyCookies("equip_london_".$keico_username,"0");
	// if($_POST['reload']){
	if($_POST['save']){
		$stnkid=$_POST['stnkid'];
		$stnk_toolid=$_POST['stnk_toolid'];
		$perpanjangan=$_POST['perpanjangan'];
		$tahun_perpanjangan=$_POST['tahun_perpanjangan'];
		$tanggal_perpanjangan=$_POST['tanggal_perpanjangan'];		
		sql_query("DELETE FROM `tbtstnka` WHERE `id`='$stnkid'");
		sql_query("INSERT INTO `tbtstnka` (`no_stnk`,`year`,`date_stnk`,`toolid`,`username`,`updated`) VALUES('$perpanjangan','$tahun_perpanjangan','$tanggal_perpanjangan','$stnk_toolid','$keico_username','".date("Y-m-d H:i:s")."')");
		
		setMyCookies("equip_london_".$keico_username,"1");
		// setMyCookies("equip_london_".$keico_username")
		echo "<script>
				alert('Add Success and then Please Select button Relod');
			</script>";

		echo "<script>
				//top.mainFrame.document.location.reload();
				parent.frames.document.getElementById('cboxClose').click();
			</script>";
	}else{
		$stnkid=$_GET['idstnk'];
		$S_stnk="select * from `tbtstnka` where `id`='$stnkid'";
		$Q_stnk=sql_query($S_stnk);
		$D_stnk=sql_fetch_array($Q_stnk,1);
	}
	
	
	
	
	
?>
<html>
<head>
<title>Table -&gt; Skill</title>
<?php echo $grabber; ?>
<script language="javascript">	
	$(function() {	
		$( "#tglperpanjangan" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
	
		$( "#tglperpanjangan" ).datepicker( "option", "showAnim", "slideDown" );
	});
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var skillid=frm.skillid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (skillid!="" || descr!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{		
			alert('Required is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">STNK</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipstnk.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">STNK Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="text" value="<?php echo $_GET['toolid'];?>" name="stnk_toolid" style="display:none"/>
      <tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="stnkid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $stnkid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Perpanjangan</strong></td>
        <td>
			<select name="perpanjangan" required>
				<option></option>
				<?php
				for($in_long=1;$in_long<=4;$in_long++){
					if($in_long % 5 <>0){
						if($D_stnk['no_stnk']==$in_long){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
					<option <?php echo $ya;?> value="<?php echo $in_long;?>"><?php echo $in_long;?></option>
				<?php
					}
				}
				?>
				
			</select>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Tahun</strong></td>
        <td>
			<select name="tahun_perpanjangan" required>
				<option></option>
				<?php
				for($in_year=1960;$in_year<=date("Y")+10;$in_year++){
					if($D_stnk['year']==$in_year){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $in_year;?>"><?php echo $in_year;?></option>
				<?php
				}
				?>
				
			</select>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
	  <tr>
        <td height="27" valign="top"><strong>Tanggal Perpanjangan</strong></td>
        <td>
			<input required type="text" id="tglperpanjangan" name="tanggal_perpanjangan" value="<?php echo $D_stnk['date_stnk'];?>"/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
			
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
			
            <!--<input type="submit" name="reload" class="button_other" value="Reload">-->
            
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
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

