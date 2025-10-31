


<script>
	$(document).ready( function () {
	$('#myTable_kir').DataTable({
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
	
	});
	
	function inptotext_kir(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent_kir').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent_kir").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent_kir").value = rep;
		}
	}
</script>

<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable_kir" >
	<thead>
		<tr bgcolor="#F3F3F3">
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Action</strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Perpanjangan</strong>
			</th>
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Tahun</strong>
			</th>
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Tanggal Perpanjangan</strong>
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$S_kir="SELECT * FROM `tbtkira` WHERE `toolid`='$toolid'";
			$Q_kir=sql_query($S_kir);
			$nkir=0;
			while($D_kir=sql_fetch_array($Q_kir,1)){
				$nkir++
		?>
				<tr>
					<th width="50" height="30" align="center" style="<?php echo $border1;?>">
						<input type="checkbox" name="chkkir<?php echo $nkir;?>" id="active_p_kir(<?php echo $nkir;?>)" onclick="inptotext_kir(this.id);" value="<?php echo $D_kir['id'];?>">
						<a class='iframe' href="settings.php?menu=tbequipkira.php&idkir=<?php echo $D_kir['id'];?>&toolid=<?php echo $toolid;?>" title="">
							<img src="image/edit.gif" width="20">
						</a>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_kir['no_kir'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_kir['year'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						
						<strong><?php
							
								echo $D_kir['date_kir'];
							
						?></strong>
					</th>
				</tr>
		<?php
			}
		?>
		
	</tbody>
	
	
	<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
	<textarea id="txtContent_kir" name="txtContent_kir" style="display:none">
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
			<a class='iframe' href="settings.php?menu=tbequipkira.php&toolid=<?php echo $toolid;?>&action=add">
			<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" >	
			</a>
		</td>
		<td>
			<input type="submit" name="reload" class="button_other" value="Reload">
		</td>
		<td>
			<input type="submit" name="Delete_kir" style="float:left;" id="Delete_kir" value="Delete"  class="button_delete">
		</td>
		<td>
			<a target="_blank" href="settings.php?menu=tbtkirlista_excel.php&&toolid=<?php echo $toolid;?>">Export to Excel</a>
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