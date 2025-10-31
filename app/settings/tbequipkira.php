<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_username=getMyCookies('keico_username');
	setMyCookies("equip_london_".$keico_username,"0");
	// if($_POST['reload']){
	if($_POST['save']){
		$kirid=$_POST['kirid'];
		$kir_toolid=$_POST['kir_toolid'];
		$perpanjangan=$_POST['perpanjangan'];
		$tahun_perpanjangan=$_POST['tahun_perpanjangan'];
		$tanggal_perpanjangan=$_POST['tanggal_perpanjangan'];

		
		//cek ke tabel equipment jika harusnya tgl perpanjnagan > tgl kir yg di equipment
		$cek="select * from `tbequipment` WHERE toolid='".$kir_toolid."'";		
		$mysc=sql_query($cek);
		$rd=sql_fetch_array($mysc,1);
		$tgl_kir=$rd['date_kir'];
		//echo "cek ".$cek ." hasil==>".$tgl_kir.">=".$tanggal_perpanjangan;die;
		if ($tanggal_perpanjangan>=$tgl_kir){
			//lihat perpanjangan yang diinput dan yang sudah ada, harus lebih besar
			$no_kirlast=0;
			$cek="select * from `tbtkira` WHERE toolid='".$kir_toolid."' order by no_kir desc";		
			$mysc=sql_query($cek);
			$rd=sql_fetch_array($mysc,1);
			$no_kirlast=$rd['no_kir'];

			//lihat tahun perpanjangan dan tgl perpanjangan harus sama
			$tglp=explode("-",$tanggal_perpanjangan);
			if ($tglp[0]==$tahun_perpanjangan){
				if ($no_kirlast<$perpanjangan){
					sql_query("DELETE FROM `tbtkira` WHERE `id`='$kirid'");
					sql_query("INSERT INTO `tbtkira` (`no_kir`,`year`,`date_kir`,`toolid`,`username`,`updated`) VALUES('$perpanjangan','$tahun_perpanjangan','$tanggal_perpanjangan','$kir_toolid','$keico_username','".date("Y-m-d H:i:s")."')");
				}else{
					echo "<script> alert('Perpanjangan must be greater than last perpanjangan');</script>";		
				}
			}else{
				echo "<script> alert('Tahun perpanjangan and Tanggal perpanjangan must be same');</script>";	
			}
		}else{
			echo "<script> alert('Date is smaller than date_kir,please look date_kir');</script>";
		}
		
		// setMyCookies("equip_london_".$keico_username,"1");
		// setMyCookies("equip_london_".$keico_username")
		echo "<script>
				// top.mainFrame.document.location.reload();
				parent.frames.document.getElementById('cboxClose').click();
			</script>";
	}else{
		$kirid=$_GET['idkir'];
		$S_kir="select * from `tbtkira` where `id`='$kirid'";
		$Q_kir=sql_query($S_kir);
		$D_kir=sql_fetch_array($Q_kir,1);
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
<p class="title_top_content">KIR</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipkira.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">KIR Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="text" value="<?php echo $_GET['toolid'];?>" name="kir_toolid" style="display:none"/>
      <tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="kirid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $kirid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Perpanjangan</strong></td>
        <td>
			<select name="perpanjangan" required>
				<option></option>
				<?php
				for($in_long=1;$in_long<=100;$in_long++){
					// if($in_long % 5 <>0){
						if($D_kir['no_kir']==$in_long){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
					<option <?php echo $ya;?> value="<?php echo $in_long;?>"><?php echo $in_long;?></option>
				<?php
					// }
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
				for($in_year=2000;$in_year<=date("Y")+10;$in_year++){
					if($D_kir['year']==$in_year){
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
			<input type="text" id="tglperpanjangan" name="tanggal_perpanjangan" value="<?php echo $D_kir['date_kir'];?>" required/>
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

