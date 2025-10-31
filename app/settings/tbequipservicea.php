<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_username=getMyCookies('keico_username');
	setMyCookies("equip_london_".$keico_username,"0");
	// if($_POST['reload']){
	
	
	if($_POST['save']){
		$serviceid=$_POST['serviceid'];
		$service_toolid=$_POST['service_toolid'];		
		$tanggal_service=$_POST['tanggal_service'];
		$tempat_service=$_POST['tempat_service'];
		$kilometer=$_POST['kilometer'];
		$jumlahrow=$_POST['jumlahrow'];
		
		$file_name = $_FILES['files']['name'];
		$file_size =$_FILES['files']['size'];
		$file_tmp =$_FILES['files']['tmp_name'];
		$file_type=$_FILES['files']['type'];
		move_uploaded_file($file_tmp,"image/serviceequipment/".$file_name);
		$jumlahrowberhasil=0;		
		
		if ($jumlahrow>0){
			sql_query("DELETE FROM `tbtservicea` WHERE `tanggal_service`='$tanggal_service' and `tempat_service`='$tempat_service' and `toolid`='$service_toolid'");				
			for($idx_item=1;$idx_item<=$jumlahrow;$idx_item++){				
				$workname=$_POST['workname_'.$idx_item];
				$descr=$_POST['descr_'.$idx_item];
				$jumlah=$_POST['jumlah_'.$idx_item];
				$harga_satuan=clean($_POST['harga_satuan_'.$idx_item]);
				$total=clean($_POST['total_'.$idx_item]);							
				if($descr<>"" && $jumlah<>"" && $harga_satuan<>"" && $total<>""){
					$S="INSERT INTO `tbtservicea` (`toolid`,`tanggal_service`,`tempat_service`,`descr`,`updated`,`username`,`kilometer`,`harga_satuan`,`jumlah`,`total`,`nama_pekerjaan`, `attach`) VALUES('$service_toolid','$tanggal_service','$tempat_service','$descr','".date("Y-m-d")."','$keico_username','$kilometer','$harga_satuan','$jumlah','$total','$workname', '$file_name')";
					$jumlahrowberhasil++;
					// exit;
					// echo $S;
					// exit;
					sql_query($S);
				}else{					
					echo "<script>
					alert('Harap diisi detail pekerjaan dan item!');
				</script>";
				$gak=1;
				break;
				}
			}
			$_GET['toolid']=$service_toolid;
			$jumlahrow=$jumlahrowberhasil;
			if($gak<>1){
			echo "<script>
					// top.mainFrame.document.location.reload();
					alert('Save Process Success');
					parent.frames.document.getElementById('cboxClose').click();
				</script>";
			}
		}else{
			echo "<script>alert('Harap diisi detail pekerjaan dan item!');</script>";
		}
		
	}else{		
		$serviceid=$_GET['idservice'];
		$tanggal_service=$_GET['tanggal_service'];
		$tempat_service=$_GET['tempat_service'];
		$service_toolid=$_GET['toolid'];
		$S_service="select * from `tbtservicea` where `tempat_service`='$tempat_service' AND `tanggal_service`='$tanggal_service' and `toolid`='$service_toolid'";
		$Q_service=sql_query($S_service);
		$D_service=sql_fetch_array($Q_service,1);
		$tanggal_service=$D_service['tanggal_service'];
		$tempat_service=$D_service['tempat_service'];
		$kilometer=$D_service['kilometer'];
		$workname=$D_service['nama_pekerjaan'];
		$jumlahrow=0;
			$S_service_jumlahrow="select * from `tbtservicea` where `tempat_service`='$tempat_service' AND `tanggal_service`='$tanggal_service' and `toolid`='$service_toolid'";
			$Q_service_jumlahrow=sql_query($S_service_jumlahrow);
			while($D_service_jumlahrow=sql_fetch_array($Q_service_jumlahrow,1)){
				$jumlahrow++;
			}
	}
	
	
	if($jumlahrow==""){
		$jumlahrow=0;	
	}
	
	function rupiah($angka){	
		$hasil_rupiah = number_format($angka,0,',',',');
		return $hasil_rupiah;	 
	}
	function clean($string) {
		$string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
	 
		return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
	 }
?>
<html>
<head>
<title>Table -&gt; Equipment Service</title>
<?php echo $grabber; ?>
<script language="javascript">	
	$(function() {	
		$( "#tanggal_service" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
	
		$( "#tanggal_service" ).datepicker( "option", "showAnim", "slideDown" );
		var jmlrow=parseInt(document.getElementById('jumlahrow').value);
		grandTotalx(jmlrow);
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
		}//
	}
	
	function hitungtotal(idx){
		
		var harga_satuan=parseFloat(document.getElementById('harga_satuan_'+idx).value.replace(/,/g, ""));
		var jumlah=parseFloat(document.getElementById('jumlah_'+idx).value);
		var total = parseFloat(harga_satuan) * parseFloat(jumlah);
		var grandTotal = parseFloat(document.getElementById("grandtotal").value);
		var jmlrow=parseInt(document.getElementById('jumlahrow').value);
		// alert(jmlrow);
		
		if(jumlah<1 && jumlah!=""){
			alert('Tidak boleh kurang dari 1');
			document.getElementById('jumlah_'+idx).value=1;
			var harga_satuan=parseFloat(document.getElementById('harga_satuan_'+idx).value);
			var jumlah=parseFloat(document.getElementById('jumlah_'+idx).value);
			var total = parseFloat(harga_satuan) * parseFloat(jumlah);
		}
		
		if(jumlah==0){
			alert('Tidak boleh kurang dari 1');
			document.getElementById('jumlah_'+idx).value=1;
			var harga_satuan=parseFloat(document.getElementById('harga_satuan_'+idx).value);
			var jumlah=parseFloat(document.getElementById('jumlah_'+idx).value);
			var total = parseFloat(harga_satuan) * parseFloat(jumlah);
		}
		
		if(harga_satuan<1 && harga_satuan!=""){
			alert('Tidak boleh kurang dari 1');
			document.getElementById('harga_satuan_'+idx).value="";
			var harga_satuan=parseFloat(document.getElementById('harga_satuan_'+idx).value);
			var jumlah=parseFloat(document.getElementById('jumlah_'+idx).value);
			var total = parseFloat(harga_satuan) * parseFloat(jumlah);
		}
		
		if(harga_satuan==0){
			alert('Tidak boleh kurang dari 1');
			document.getElementById('harga_satuan_'+idx).value="";
			var harga_satuan=parseFloat(document.getElementById('harga_satuan_'+idx).value);
			var jumlah=parseFloat(document.getElementById('jumlah_'+idx).value);
			var total = parseFloat(harga_satuan) * parseFloat(jumlah);
		}
		
		
		if(jumlah==""){
			total=0;
			
		}
		
		// alert(grandTotal);
		document.getElementById('total_'+idx).value=total;
		grandTotalx(jmlrow);
		// alert(harga_satuan);
	}
	
	function grandTotalx(jmlrow){
		// var totalrrr="1,250,000,did";
		// totalrrr=totalrrr.replace(/,/gi,"");
		// alert(totalrrr);
		var total=0;
		var grandTotal="";
		// var grandTotal=document.getElementById("grandTotal").value;
		// var idxgrandtotal=0;
		for (let i = 1; i <= jmlrow; i++) {
		  total = document.getElementById("total_" + i).value;
		  total=total.replace(/,/gi,"");
		  // alert(" hasil total replace->" + total);
		  total = parseInt(total);
		  // total =document.getElementById("total_" + i).value;
		  if(isNaN(total)){
			 total=0;
		  }
		  
		  // alert("total ->" + grandTotal);
		  // alert(grand
		 
		  
		  
		  grandTotal=parseInt(grandTotal + total);
		  // alert("rer");
		}
		
		
		// alert(grandTotal);
		
		var	number_string2 = grandTotal.toString(),
		sisa2 	= number_string2.length % 3,
		rupiah2 	= number_string2.substr(0, sisa2),
		ribuan2 	= number_string2.substr(sisa2).match(/\d{3}/g);
		// alert(ribuan2);	
		
		
		if (ribuan2) {
			separator2 = sisa2 ? ',' : '';
			rupiah2 += separator2 + ribuan2.join(',');
		}else{
			rupiah2=number_string2;
		}
		
		
		
		document.getElementById("grandtotal").value=rupiah2;
		// alert(grandTotal);
		
	}
	
	function addrow(){
			var jumlahrow=parseInt(document.getElementById('jumlahrow').value);
			jumlahrow=jumlahrow + 1;
			document.getElementById('jumlahrow').value=jumlahrow;
			// alert("masukk");
			var tableID = "rowTable";
			var table = document.getElementById(tableID);
			var rowCount = table.rows.length;
			var row = table.insertRow(rowCount);
			var jmlrow=parseInt(document.getElementById('jumlahrow').value);
			// alert(jmlrow);
			if(rowCount>50){
				alert('Max item 50');
			}else{
				//var element1 = "<tr><td><input name='descr_" + rowCount + "' type='text'/></td><td><input onKeyup='hitungtotal("+rowCount+")' value='1' id='jumlah_" + rowCount + "' name='jumlah_" + rowCount + "' type='text'/></td><td><input onKeyup='hitungtotal("+rowCount+")' id='harga_satuan_" + rowCount + "' name='harga_satuan_" + rowCount + "' type='text'/></td><td><input readonly='readonly' id='total_" + rowCount + "' name='total_" + rowCount + "' type='text'/></td></tr>";
				var element1 = "<tr><td width='100px'><select name='workname_" + rowCount + "' id='workname_" + rowCount + "'><option value='1'>Nama Pekerjaan</option><option value='2'>Barang-Barang</option></select></td><td width='200px'><input size='60' name='descr_" + rowCount + "' type='text' maxlength='33'/></td><td width='50px'><input size='10' onkeypress='return NumberOnly2(event)' onfocusout='losfocussstotal("+rowCount+")' onfocus='focussstotal("+rowCount+")'  onKeyup='hitungtotal("+rowCount+")' value='1' id='jumlah_" + rowCount + "' name='jumlah_" + rowCount + "' type='text'/></td><td width='50px'><input size='10' onkeypress='return NumberOnly(event)' onKeyup='hitungtotal("+rowCount+")' id='harga_satuan_" + rowCount + "' name='harga_satuan_" + rowCount + "' onfocus='focusss("+ rowCount +")' onfocusout='losfocusss("+ rowCount +")' type='text'/></td><td width='50px'><input size='10' readonly='readonly' id='total_" + rowCount + "' name='total_" + rowCount + "' type='text'/></td></tr>";
				row.innerHTML = element1; 
			}
			grandTotal(jumlahrow);
		
	}
	
	function deletsseRow(){
		var jumlahrow=parseInt(document.getElementById('jumlahrow').value);
			jumlahrow=jumlahrow - 1;
			document.getElementById('jumlahrow').value=jumlahrow;
			
		var tableID = "rowTable";
		var table = document.getElementById(tableID);
		var rowCount = table.rows.length;
		console.log(rowCount);
		
		if(rowCount != 1) {   
			rowCount = rowCount - 1;
			table.deleteRow(rowCount);
		} 
	}
	
	function focusss(idx){
		var sss=document.getElementById("harga_satuan_"+idx).value;
		var sss2=document.getElementById("total_"+idx).value;
		document.getElementById("harga_satuan_"+idx).value=sss.replace(/,/g, "");
		document.getElementById("total_"+idx).value=sss2.replace(/,/g, "");
	}

	function losfocusss(idx){
		var sss=document.getElementById("harga_satuan_"+idx).value;
		var totals=document.getElementById("total_"+idx).value;
		var	number_string = sss.toString(),
		sisa 	= number_string.length % 3,
		rupiah 	= number_string.substr(0, sisa),
		ribuan 	= number_string.substr(sisa).match(/\d{3}/g);
		
		var	number_string2 = totals.toString(),
		sisa2 	= number_string2.length % 3,
		rupiah2 	= number_string2.substr(0, sisa2),
		ribuan2 	= number_string2.substr(sisa2).match(/\d{3}/g);
		// alert(ribuan2);	
		if (ribuan) {
			separator = sisa ? ',' : '';
			rupiah += separator + ribuan.join(',');
		}
			
		if (ribuan2) {
			separator2 = sisa2 ? ',' : '';
			rupiah2 += separator2 + ribuan2.join(',');
		}else{
			rupiah2=number_string2;
		}
		
		document.getElementById("harga_satuan_"+idx).value=rupiah;
		document.getElementById("total_"+idx).value=rupiah2;
	}
	
	function focussstotal(idx){
		var sss2=document.getElementById("total_"+idx).value;
		document.getElementById("total_"+idx).value=sss2.replace(/,/g, "");
	}
	
	function losfocussstotal(idx){
		// alert('sini');
		var totals=document.getElementById("total_"+idx).value;	
		var	number_string2 = totals.toString(),
		sisa2 	= number_string2.length % 3,
		rupiah2 	= number_string2.substr(0, sisa2),
		ribuan2 	= number_string2.substr(sisa2).match(/\d{3}/g);
		// alert(ribuan2);	
		
			
		if (ribuan2) {
			separator2 = sisa2 ? ',' : '';
			rupiah2 += separator2 + ribuan2.join(',');
		}else{
			rupiah2=number_string2;
		}
		document.getElementById("total_"+idx).value=rupiah2;
		
	}
	
	function NumberOnly(evt){
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		
		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}
	
	function NumberOnly2(evt){
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		
		if ((charCode > 31 && (charCode < 48 || charCode > 57)) && (charCode!=46)) {
			return false;
		}
		return true;
	}


</script>
</head>

<body>
<p class="title_top_content">Service</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipservicea.php" autocomplete="off" enctype="multipart/form-data">
  <input type="text" id="jumlahrow" name="jumlahrow" value="<?php echo $jumlahrow;?>" style="display:none"/>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Service Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  <input type="text" id="service_toolid" name="service_toolid" value="<?php echo $_GET['toolid'];?>"  style="display:none"/>
      <tr style="display:none;">
        <td width="126" height="27"><strong>Skill ID</strong></td>
        <td width="786"><input name="serviceid" type="text" onkeyup='CleanSpecialChar(this.value,this);' value="<?php echo $serviceid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      
	  <tr>
        <td height="27" valign="top"><strong>Tanggal Service</strong></td>
        <td>
			<input type="text" id="tanggal_service" name="tanggal_service" value="<?php echo $tanggal_service;?>" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      
	  <tr>
        <td height="27" valign="top"><strong>Tempat Service</strong></td>
        <td>
			<input type="text" style="width: 50%;" id="tempat_service" name="tempat_service" value="<?php echo $tempat_service;?>" maxlength="50" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;* (50 character)</span>
		</td>
      </tr>
      
	  <tr>
        <td height="27" valign="top"><strong>Kilometer</strong></td>
        <td>
			<input type="number" style="width: 20%;" id="kilometer" name="kilometer" value="<?php echo $kilometer;?>" required/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      
	  <tr>
        <td height="27" valign="top"><strong>Attachment</strong></td>
        <td>
			<input type="file" name="files" />
		</td>
      </tr>
	   
	  
      </tr>
     
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>

	<input onClick="addrow()" id="addRow" type="button" value="Tambah Baris (+)" /> 
	<input onClick="deletsseRow()" id="deleteRow" type="button" value="Hapus Baris (-)" />
	<table border="1" id="rowTable" style="width: 100%;">
		<tbody>
			<tr>
				<td>Nama Pekerjaan</td>
				<td>Keterangan (33 karakter)</td>
				<td>Jumlah</td>
				<td>Harga Satuan</td>
				<td>Total</td>
			</tr>
			
			<?php
				$S_service_edit="select * from `tbtservicea` where `tempat_service`='$tempat_service' AND `tanggal_service`='$tanggal_service' and `toolid`='$service_toolid' order by nama_pekerjaan,id";
				// echo $S_service_edit;
				$idx_item=0;
				$Q_service_edit=sql_query($S_service_edit);
				// $D_service_edit=sql_fetch_array($Q_service_edit,1);
				while($D_service_edit=sql_fetch_array($Q_service_edit,1)){
					$idx_item++;
			?>
					<tr> 
						<td width="100px">
						<select name="workname_<?php echo $idx_item;?>" id="workname_<?php echo $idx_item;?>" required>
							<option value="" <?php echo $ya1;?>></option> 
							<?php
							$ya1='';
							$ya2='';
							if($D_service_edit['nama_pekerjaan']=='1'){
										$ya1="selected='selected'"; 
							}elseif($D_service_edit['nama_pekerjaan']=='2'){
								$ya2="selected='selected'"; 
							}?>
							<option value="1" <?php echo $ya1;?>>Nama Pekerjaan</option> 
							<option value="2" <?php echo $ya2;?>>Barang-Barang</option> 							
						</select>
						</td>      
						<td width="200px"><input size="60" type="text" name="descr_<?php echo $idx_item;?>"  value="<?php echo $D_service_edit['descr'];?>" /></td>    
						<td width="50px"><input size="10" type="text" onkeypress='return NumberOnly2(event)' onfocusout="losfocussstotal(<?php echo $idx_item;?>)" onfocus="focussstotal(<?php echo $idx_item;?>)" onkeyup="hitungtotal(<?php echo $idx_item;?>)" id="jumlah_<?php echo $idx_item;?>" name="jumlah_<?php echo $idx_item;?>" value="<?php echo $D_service_edit['jumlah'];?>"/></td>    
						<td width="50px"><input size="10" type="text" onkeypress="return NumberOnly(event)" onkeyup="hitungtotal(<?php echo $idx_item;?>)" id="harga_satuan_<?php echo $idx_item;?>" name="harga_satuan_<?php echo $idx_item;?>" value="<?php echo rupiah($D_service_edit['harga_satuan']);?>" onfocus="focusss(<?php echo $idx_item;?>)" onfocusout="losfocusss(<?php echo $idx_item;?>)"/></td>    
						<td width="50px"><input size="10" type="text" readonly="readonly" name="total_<?php echo $idx_item;?>" id="total_<?php echo $idx_item;?>"  value="<?php echo rupiah($D_service_edit['total']);?>"/></td>    
					</tr>
			<?php
				}
			$idx_item++;
			?>
			<!--<tr>   
				<td><input type="text" name="descr_<?php echo $idx_item;?>"/></td>    
				<td><input type="text" name="jumlah_<?php echo $idx_item;?>"/></td>    
				<td><input type="text" name="harga_satuan_<?php echo $idx_item;?>"/></td>    
				<td><input type="text" name="total_<?php echo $idx_item;?>"/></td>    
			</tr>-->
			
		</tbody>
		
	</table>
	<table>
		<tr>
				<td style="width:790px" colspan="4">Total</td>
				<td><input type="text" size="13px" id="grandtotal" value="0" /></td>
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

