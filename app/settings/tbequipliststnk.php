


<script>
	$(document).ready( function () {
	$('#myTable').DataTable({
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
	
	function inptotext_stnk(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent_stnk').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent_stnk").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent_stnk").value = rep;
		}
	}
</script>


<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
	<thead>
		<tr bgcolor="#F3F3F3">
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Action</strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Perpanjangan</strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Tahun</strong>
			</th>
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Tanggal Perpanjangan</strong>
			</th>
			
		</tr>
	</thead>
	<tbody>
		<?php
			$S_stnk="SELECT * FROM `tbtstnka` WHERE `toolid`='$toolid' ORDER BY `year`";
			$Q_stnk=sql_query($S_stnk);
			$nstnk=0;
			while($D_stnk=sql_fetch_array($Q_stnk,1)){
				$nstnk++
		?>
				<tr>
					<th width="50" height="30" align="center" style="<?php echo $border1;?>">
						<input type="checkbox" name="chkstnk<?php echo $nstnk;?>" id="active_p_stnk(<?php echo $nstnk;?>)" onclick="inptotext_stnk(this.id);" value="<?php echo $D_stnk['id'];?>">
						<a class='iframe' href="settings.php?menu=tbequipstnk.php&idstnk=<?php echo $D_stnk['id'];?>&toolid=<?php echo $toolid;?>" title="">
							<img src="image/edit.gif" width="20">
						</a>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_stnk['no_stnk'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_stnk['year'];?></strong>
					</th>
					<th width="150" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_stnk['date_stnk'];?></strong>
					</th>
				</tr>
		<?php
			}
		?>
		
	</tbody>
	
	
	<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
	<textarea id="txtContent_stnk" name="txtContent_stnk" style="display:none">
	</textarea>
	<input type="hidden" name="num" value="<?php echo $i;?>"/>
	<input type="hidden" name="count" value="<?php echo $i;?>"/>
</table>
<table>
	<tr>
		<td>
			<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
		</td>
		<?php
			if ($nstnk==0){
		?>
		<td>
			<a class='iframe' href="settings.php?menu=tbequipstnk.php&toolid=<?php echo $toolid;?>" title="">
			<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" >	
			</a>
		</td>
		<?php } ?>		

		<?php
			if ($nstnk>=1){
		?>
		<td>			
			<input type="submit" class="button_add" style="float:left;" value="Add Auto" id="btn_add_stnk_auto" name="btn_add_stnk_auto" >	
			</a>
		</td>
		<?php } ?>		

		<td>
			<input type="submit" name="reload" class="button_other" value="Reload">
		</td>
		<td>		
			<input type="submit" name="Delete_stnk" onclick="return confirm('If delete, list pajak/Ganti plat will be delete according with data stnk , Are you sure want to delete?')" style="float:left;" id="Delete" value="Delete"  class="button_delete">
		</td>
		<td>
			<a target="_blank" href="settings.php?menu=tbtstnklista_excel.php&&toolid=<?php echo $toolid;?>">Export to Excel</a>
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