


<script>
	$(document).ready( function () {
		$('#myTable_plat').DataTable({
			"searching": false,
			"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
	
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
				
		j=parseInt(document.getElementById("num_plat").value);
		// alert(j);
		for (i=1;i<=j;i++){
			$( "#dtsubmit" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#dtsubmit" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			X=document.getElementById("chk_plat"+ i);
			// alert(X.checked);
			if(X.checked == true){
				document.getElementById("dtsubmit" + i).disabled = false;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "white"; 
			}else{
				// alert('tes');
				document.getElementById("dtsubmit" + i).disabled = true;
				document.getElementById("dtsubmit" + i).style.backgroundColor = "grey"; 
			}
		}	
	});
	
	function inptotext_plat(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent_plat').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent_plat").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent_plat").value = rep;
		}
	}
	
	function chgstatus(varid){
		X=document.getElementById("chk_plat"+ varid);
			
		if(X.checked == true){
			document.getElementById("dtsubmit" + varid).disabled = false;
			document.getElementById("dtsubmit" + varid).style.backgroundColor = "white"; 
		}else{
			document.getElementById("dtsubmit" + varid).disabled = true;
			document.getElementById("dtsubmit" + varid).style.backgroundColor = "grey"; 
		}
	}
</script>

<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable_plat" >
	<thead>
		<tr bgcolor="#F3F3F3">
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Action</strong>
			</th>
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Perpanjangan ke </strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Tanggal Ganti Plat</strong>
			</th>
			
			
		</tr>
	</thead>
	
	<?php
		$S_stnk="SELECT * FROM `tbtstnka` WHERE `toolid`='$toolid'";
		$Q_stnk=sql_query($S_stnk);
		$nstnk=0;
		while($D_stnk=sql_fetch_array($Q_stnk,1)){
			$new_plat=$D_stnk['no_stnk'];
		}
		$new_plat++;
	?>
	<tbody>
		<?php
			$S_plat="SELECT * FROM `tbtplata` WHERE `toolid`='$toolid' ORDER BY `no_stnk` ASC";
			$Q_plat=sql_query($S_plat);
			$idx_plat=0;
			while($D_plat=sql_fetch_array($Q_plat,1)){
				$idx_plat++;
		?>
				<tr>
					<th width="50" height="30" align="center" style="<?php echo $border1;?>">
						<input onChange="chgstatus(<?php echo $idx_plat;?>)" id='chk_plat<?php echo $idx_plat;?>' type="checkbox" name="chk<?php echo $idx_plat;?>" <?php echo $CQ;?>/>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_plat['no_stnk'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<input  type="text" id="dtsubmit<?php echo $idx_plat;?>" name="dtsubmit<?php echo $idx_plat;?>" value="<?php echo $D_plat['date_plat'];?>"/>
					</th>
				</tr>
		<?php
			}
			$prev_tot_stnk=$new_plat;
			$idx_plat++;
		?>
	</tbody>
	
	<?php
	//
	/*$S_search_plat_5="SELECT * FROM `tbtplata` WHERE `toolid`='$toolid' AND `no_stnk`='$new_plat'";
	$Q_search_plat_5=sql_query($S_search_plat_5);
	$D_search_plat_5=sql_fetch_array($Q_search_plat_5,1);
	//
	if(($D_search_plat_5=="") && ($new_plat % 5==0)){
	?>
	<tr>
		<th width="50" height="30" align="center" style="<?php echo $border1;?>">
			<input onChange="chgstatus(<?php echo $idx_plat;?>)" id='chk_plat<?php echo $idx_plat;?>' type="checkbox" name="chk_plat<?php echo $idx_plat;?>" <?php echo $CQ;?>/>
		</th>
		<th width="50" align="center" style="<?php echo $border1;?>">
			<strong><?php echo $new_plat;?><input style="display:none" type="text" name="plat_no_stnk<?php echo $idx_plat;?>" value="<?php echo $new_plat;?>"/></strong>
		</th>
		<th width="50" align="center" style="<?php echo $border1;?>">
			<input  type="text" id="dtsubmit<?php echo $idx_plat;?>" name="dtplat<?php echo $idx_plat;?>" value="<?php echo $DQ['datesubmit'];?>"/>
		</th>
	</tr>
	<?php
	}*/
	?>	
	<textarea id="txtContent_plat" name="txtContent_plat" style="display:none">
	</textarea>
	<input type="hidden" id="num_plat" name="num_plat" value="<?php echo $idx_plat;?>"/>
	<input type="hidden" name="count" value="<?php echo $i;?>"/>
</table>
<table>
	<tr>
		<td>
			<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
		</td>
		<!--<td>
			<input type="submit" class="button_add" style="float:left;" value="Save" name="btn_add_plat" >	
		</td>-->
		<td>
			<input type="submit" name="reload" class="button_other" value="Reload">
		</td>
	</tr>
</table>