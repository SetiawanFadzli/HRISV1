


<script>
	$(document).ready( function () {
	$('#myTable_service').DataTable({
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
					});//
				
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
	
	});
	
	function inptotext_service(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent_service').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent_service").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent_service").value = rep;
		}
	}
</script>

<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable_service" >
	<thead>
		<tr bgcolor="#F3F3F3">
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Action</strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Tanggal Service</strong>
			</th>
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Tempat Service</strong>
			</th>			
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Kilometer</strong>
			</th>			
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Attachment</strong>
			</th>			
		</tr>
	</thead>
	<tbody>
		<?php
			$S_service="SELECT * FROM `tbtservicea` WHERE `toolid`='$toolid' GROUP BY `tanggal_service`,`tempat_service`";
			// echo $S_service;
			$Q_service=sql_query($S_service);
			$nservice=0;
			while($D_service=sql_fetch_array($Q_service,1)){
				$nservice++
		?>
				<tr>
					<th width="50" height="30" align="center" style="<?php echo $border1;?>">
						<input type="checkbox" name="chkservice<?php echo $nservice;?>" id="active_p_service(<?php echo $nservice;?>)" onclick="inptotext_service(this.id);" value="<?php echo $D_service['tanggal_service'];?>^_^<?php echo $D_service['tempat_service'];?>">
						<a class='iframe' href="settings.php?menu=tbequipservicea.php&idservice=<?php echo $D_service['id'];?>&toolid=<?php echo $toolid;?>&tanggal_service=<?php echo $D_service['tanggal_service'];?>&tempat_service=<?php echo $D_service['tempat_service'];?>" title="">
							<img src="image/edit.gif" width="20">
						</a>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_service['tanggal_service'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_service['tempat_service'];?></strong>
					</th>
					<th width="150" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_service['kilometer'];?></strong>
					</th>
					<th width="150" align="center" style="<?php echo $border1;?>">
						<strong>
							<?php
								if($D_service['attach']){
							?>
									<a target="_blank" href="image/serviceequipment/<?php echo $D_service['attach'];?>">File</a>
									
							<?php
								}
							?>
						</strong>
					</th>					
				</tr>
		<?php
			}
		?>
		
	</tbody>
	
	
	<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
	<textarea id="txtContent_service" name="txtContent_service" style="display:none">
	</textarea>
	<input type="hidden" name="num" value="<?php echo $i;?>" style="display:none"/>
	<input type="hidden" name="count" value="<?php echo $i;?>"/>
</table>
<table>
	<tr>
		<td>
			<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
		</td>
		<td>
			<a class='iframe' href="settings.php?menu=tbequipservicea.php&toolid=<?php echo $toolid;?>&action=add">
			<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" >	
			</a>
		</td>
		<td>
			<input type="submit" name="reload" class="button_other" value="Reload">
		</td>
		<td>
			<input type="submit" name="Delete_service" style="float:left;" id="Delete_service" value="Delete"  class="button_delete">
		</td>
		<td>
			<a target="_blank" href="settings.php?menu=tbtservicelista_excel.php&&toolid=<?php echo $toolid;?>">Export to Excel</a>
		</td>
		<!--<td>
			<div onClick="checkAll('active_p', '2000');" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; text-align:right;">
				&nbsp;&nbsp;&nbsp;&nbsp;<img src='image/check.jpg' width='18' align='bottom' />&nbsp;&nbsp;CheckAll&nbsp;&nbsp;
			</div>
		</td>
		<td>
			<div onClick="uncheckAll('active_p', '2000')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:80%;">
				<img src='image/uncheck.gif' width='18' align='bottom' />&nbsp;&nbsp;UncheckAll&nbsp;&nbsp;&nbsp;&nbsp;
			</div>
		</td>-->
	</tr>
</table>