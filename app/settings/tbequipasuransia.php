<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_username=getMyCookies('keico_username');
	setMyCookies("equip_asuransi_".$keico_username,"0");
	// if($_POST['reload']){
	if($_POST['save_asuransi']){
		$asuransiid=$_POST['asuransiid'];
		$jenis_asuransi=$_POST['jenis_asuransi'];
		$asuransi_toolid=$_POST['asuransi_toolid'];
		$nomor_asuransi=$_POST['nomor_asuransi'];
		$tglAsuransi=$_POST['tglAsuransi'];
		$nama_asuransi=$_POST['nama_asuransi'];
		
		$file_name = $_FILES['files']['name'];
		$file_size =$_FILES['files']['size'];
		$file_tmp =$_FILES['files']['tmp_name'];
		$file_type=$_FILES['files']['type'];

		
		move_uploaded_file($file_tmp,"image/asuransiequipment/".$file_name);
		
		if($file_size==0 && $file_name<>""){
			echo "<script type='text/javascript'>alert('Cannot upload attachment file size too big');</script>";
		}
		// 
		$S_cekasuransi="SELECT * FROM `tbtasuransia` WHERE `id`='$asuransiid'";
		$Q_cekasuransi=sql_query($S_cekasuransi);
		$D_cekasuransi=sql_fetch_array($Q_cekasuransi,1);
		
		if($D_cekasuransi){
			sql_query("UPDATE `tbtasuransia` SET `jenis_asuransi`='$jenis_asuransi', `no_asuransi`='$nomor_asuransi', `date_asuransi`='$tglAsuransi', `nama_asuransi`='$nama_asuransi', `username`='$keico_username', `updated`='".date("Y-m-d H:i:s")."', `attach`='$file_name' WHERE `id`='$asuransiid'");
		}else{
			sql_query("INSERT INTO `tbtasuransia` (`toolid`,`jenis_asuransi`,`no_asuransi`,`date_asuransi`, `nama_asuransi`,`username`,`updated`, `attach`) VALUES('$asuransi_toolid','$jenis_asuransi','$nomor_asuransi','$tglAsuransi', '$nama_asuransi','$keico_username','".date("Y-m-d H:i:s")."', '$file_name')");
		}
		// sql_query("DELETE FROM `tbtasuransia` WHERE `id`='$asuransiid'");
		// sql_query("INSERT INTO `tbtasuransia` (`toolid`,`jenis_asuransi`,`no_asuransi`,`date_asuransi`, `nama_asuransi`,`username`,`updated`, `attach`) VALUES('$asuransi_toolid','$jenis_asuransi','$nomor_asuransi','$tglAsuransi', '$nama_asuransi','$keico_username','".date("Y-m-d H:i:s")."', '$file_name')");
		
		setMyCookies("equip_asuransi_".$keico_username,"1");
		// setMyCookies("equip_london_".$keico_username")
		 echo "<script>
				//top.mainFrame.document.location.reload();
				parent.frames.document.getElementById('cboxClose').click();
			</script>";
	}else{
		$asuransiid=$_GET['idasuransi'];
		$S_asuransi="select * from `tbtasuransia` where `id`='$asuransiid'";
		
		$Q_asuransi=sql_query($S_asuransi);
		$D_asuransi=sql_fetch_array($Q_asuransi,1);
	}
?>
<html>
<head>
<?php echo $grabber; ?>
<script language="javascript">	
	$(function() {	
		$( "#tglAsuransi" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
	
		$( "#tglAsuransi" ).datepicker( "option", "showAnim", "slideDown" );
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
<p class="title_top_content">Asuransi</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipasuransia.php" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Asuransi Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="text" value="<?php echo $_GET['toolid'];?>" name="asuransi_toolid" style="display:none"/>
      <tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="asuransiid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $asuransiid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Jenis Asuransi</strong></td>
        <td><?php
		$D_asuransi['jenis_asuransi']=str_replace(" ","",$D_asuransi['jenis_asuransi']);
		?>
			<select name="jenis_asuransi" required>
				<option></option>
				<option value="komprehensif" <?php  if(trim(strtolower($D_asuransi['jenis_asuransi']))=="komprehensif"){echo "selected='selected'";}?>>Komprehensif</option/>
				<option value="allrisk" <?php if(trim(strtolower($D_asuransi['jenis_asuransi'])=="allrisk") || $D_asuransi['jenis_asuransi']=="ALL RISK"){echo "selected='selected'";}?>>All Risk</option/>
				
			</select>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Nomor Asuransi</strong></td>
        <td>
			<input type="text" name="nomor_asuransi" value="<?php echo $D_asuransi['no_asuransi'];?>" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
	  <tr>
        <td height="27" valign="top"><strong>Tanggal Asuransi</strong></td>
        <td>
			<input type="text" id="tglAsuransi" name="tglAsuransi" value="<?php echo $D_asuransi['date_asuransi'];?>" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Nama Asuransi</strong></td>
        <td>
			<input type="text" name="nama_asuransi" value="<?php echo $D_asuransi['nama_asuransi'];?>" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Attachment</strong></td>
        <td>
			 <input type="file" name="files" />
		</td>
      </tr>
      <tr><td>
			
		</td>
        <td height="27" valign="top" style="color:red"><strong>*max 2mb</strong></td>
        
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
			
            <input type="submit" name="save_asuransi" class="button_add" value="Save" onClick="return tanyasave()">
			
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

