


<script>
	$(document).ready( function () {
	$('#myTable_pemakai').DataTable({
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
	
	function inptotext_pemakai(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent_pemakai').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent_pemakai").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent_pemakai").value = rep;
		}
	}
</script>

<table width="800" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable_pemakai" >
	<thead>
		<tr bgcolor="#F3F3F3">
			<th width="50" height="30" align="center" style="<?php echo $border1;?>">
				<strong>Action</strong>
			</th>
			<th width="50" align="center" style="<?php echo $border1;?>">
				<strong>Tanggal</strong>
			</th>
			<th width="150" align="center" style="<?php echo $border1;?>">
				<strong>Nama Pemakai</strong>
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$S_pemakai="SELECT * FROM `tbtpemakaia` WHERE `toolid`='$toolid'";
			$Q_pemakai=sql_query($S_pemakai);
			$npemakai=0;
			while($D_pemakai=sql_fetch_array($Q_pemakai,1)){
				$npemakai++
		?>
				<tr>
					<th width="50" height="30" align="center" style="<?php echo $border1;?>">
						<input type="checkbox" name="chkpemakai<?php echo $npemakai;?>" id="active_p_pemakai(<?php echo $npemakai;?>)" onclick="inptotext_pemakai(this.id);" value="<?php echo $D_pemakai['id'];?>">
						<a class='iframe' href="settings.php?menu=tbequippemakaia.php&idpemakai=<?php echo $D_pemakai['id'];?>&toolid=<?php echo $toolid;?>" title="">
							<img src="image/edit.gif" width="20">
						</a>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<strong><?php echo $D_pemakai['date_pemakai'];?></strong>
					</th>
					<th width="50" align="center" style="<?php echo $border1;?>">
						<?php
							$S_pemakai_empid="SELECT * FROM `tbempinfa` WHERE `empid`='".$D_pemakai['empid']."'";
							$Q_pemakai_empid=sql_query($S_pemakai_empid);
							$D_pemakai_empid=sql_fetch_array($Q_pemakai_empid,1);
							$name_pemakai=$D_pemakai_empid['firstname']." ".$D_pemakai_empid['midname']." ".$D_pemakai_empid['lastname'];
						?>
						<strong><?php
							if(trim($name_pemakai)==""){
								if($D_pemakai['divisionid']<>""){
									echo "Divisi : ".$D_pemakai['divisionid']."<br/>";
								}
								if($D_pemakai['deptid']<>""){
									echo "Dept : ".$D_pemakai['deptid']."<br/>";
								}
								if($D_pemakai['positionid']<>""){
									echo "Position : ".$D_pemakai['positionid']."<br/>";
								}
								if($D_pemakai['category']<>""){
									echo "Kategory : ".$D_pemakai['category']."<br/>";
								}
								
								if($D_pemakai['divisionid']=="" && $D_pemakai['deptid']=="" && $D_pemakai['positionid']=="" && $D_pemakai['category']==""){
									echo "ALL";
								}
							}else{
								echo $name_pemakai;
							}
						?></strong>
					</th>
				</tr>
		<?php
			}
		?>
		
	</tbody>
	
	
	<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
	<textarea id="txtContent_pemakai" name="txtContent_pemakai" style="display:none">
	</textarea>
	<input type="hidden" name="num" value="<?php echo $i;?>"/>
	<input type="hidden" name="count" value="<?php echo $i;?>"/>
</table>
<table>
	<tr>
		<td>
			<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
		</td>
		<td>
			<a class='iframe' href="settings.php?menu=tbequippemakaia.php&toolid=<?php echo $toolid;?>&action=add">
			<input type="button" class="button_add" style="float:left;" value="Add" name="btn_add" >	
			</a>
		</td>
		<td>
			<input type="submit" name="reload" class="button_other" value="Reload">
		</td>
		<td>
			<input type="submit" name="Delete_pemakai" style="float:left;" id="Delete_pemakai" value="Delete"  class="button_delete">
		</td>
		<td>
			<a target="_blank" href="settings.php?menu=tbtpemakailista_excel.php&&toolid=<?php echo $toolid;?>">Export to Excel</a>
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