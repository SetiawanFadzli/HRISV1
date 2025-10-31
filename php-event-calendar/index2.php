<div class="col-md-6">
		<div class="box box-solid box-info">
			
			<div class="box-body">
				<div id="calendar"></div>
			</div><!-- /.box-body -->
		</div><!-- /. box -->
	</div>
	<button type="submit" class="btn btn-primary" id="submitButton">Save</button>
	
id="createEventModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span> <span class="sr-only">close</span></button>
				<h4>Add an Event</h4>
			</div>

			<div class="form-horizontal">
				<div class="box-body">
					<!--<div class="form-group form-inline">
								<label class="col-sm-3 control-label">Date</label>
								<div class="col-sm-4">
									<div class="input-group date" data-provide="datepicker">
										<input type="date" class="form-control" id="start" name="start" placeholder="Due Date mm/dd/yyyy">
										<div class="input-group-addon">
											<span class="glyphicon glyphicon-calendar"></span>
										</div>
									</div>
								</div>
							</div> -->
					<input type="hidden" id="txtdate" name="txtdate" class="" value="">
					<div class="form-group">
						<label class="col-sm-3 control-label">Type</label>
						<div class="col-sm-5">
							<select class="form-control" id="tevent2" name="tevent2" onchange="showeventonchg()" style="width: 100%;" required>
								<option value="sch">Schedule</option>
								<option value="att">Attendance</option>
								<option value="hol">Holiday</option>
							</select>
						</div>
					</div>

					<div id="showempid">
						<div class="form-group">
							<label class="col-sm-3 control-label">Employee</label>
							<div class="col-sm-8">
								<select class="form-control select2" id="empids" name="empids" multiple="multiple" data-placeholder="Select Empid" style="width: 100%;" required>

									<?php
									$pos = new pos();
									$array = $pos->getListEmployee();
									$data = $array[1];
									$i = 0;
									foreach ($data as $key) {
										echo "<option value='" . $key['userid'] . "'>" . $key['userid'] . " [ " . $key['names'] . " ]</option>";
									}
									?>
								</select>
							</div>

						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-3 control-label">Event Name</label>
						<div class="col-sm-8">
							<input class="form-control" id="events" name="events" type="text" placeholder="Event Name">
						</div>
					</div>




				</div>
			</div>
			<div class="modal-footer">
				<button class="btn" data-dismiss="modal" aria-hidden="true">Cancel</button>
				<button type="submit" class="btn btn-primary" id="submitButton">Save</button>
			</div>
		</div>
	</div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.css" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
<script>
$(document).ready(function() {
var calendar = $('#calendar').fullCalendar({
			editable: true,
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'month,agendaWeek,agendaDay'
			},
			events: 'load_cal',
			eventRender: function(event, element) {

				element.attr('title', event.tooltip);
			},
			selectable: true,
			selectHelper: true,
			select: function(start, end, allDay) {
				var start = $.fullCalendar.formatDate(start, "Y-MM-DD HH:mm:ss");
				var end = $.fullCalendar.formatDate(end, "Y-MM-DD HH:mm:ss");
				$('#createEventModal').modal('show');
				$("#txtdate").val(start);
				$('#submitButton').on('click', function() {
					alert('Tes');
					/*var tevent2 = $("#tevent2").val();
					var events = $("#events").val();
					var tgl = $("#txtdate").val();
					if (tevent2 == "att") {
						var empid = $("#empids").val();
						if (empid == null || empid == '') {
							alert("please select employee");
							return false;
						}
					}

					if (events == '') {
						alert("please insert event");
						return false;
					}

					if (tgl == start) {
					    $("#submitButton").prop('disabled', true);
                        $("#submitButton").html("Wait...");
                        
						$.ajax({
							url: "insert_cal",
							type: "POST",
							data: {
								tevent2: tevent2,
								start: start,
								empid: empid,
								events: events
							},
							success: function() {
								$("#empids").val("");
								$("#events").val("");
								$("#start").val("");
                                $("#submitButton").html("Save");
                                $("#submitButton").prop('disabled', false);
								$('#createEventModal').modal('hide');
								alert("Added Successfully");
								calendar.fullCalendar('refetchEvents');
							}
						})
					}*/
				});
				/*var title = prompt("Enter Event Title");
				if(title){
				  var start = $.fullCalendar.formatDate(start, "Y-MM-DD HH:mm:ss");
				  var end = $.fullCalendar.formatDate(end, "Y-MM-DD HH:mm:ss");
				  $.ajax({
				   url:"<?php echo $sitename; ?>application/main/insert.php",
				   type:"POST",
				   data:{title:title, start:start, end:end},
				   success:function()
				   {
					calendar.fullCalendar('refetchEvents');
					alert("Added Successfully");
				   }
				  })
				}*/
			},
			editable: true,
			eventResize: function(event) {
				var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
				var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD HH:mm:ss");
				var title = event.title;
				var id = event.id;
				$.ajax({
					url: "update_cal",
					type: "POST",
					data: {
						title: title,
						start: start,
						end: end,
						id: id
					},
					success: function() {
						calendar.fullCalendar('refetchEvents');
						alert('Event Update');
					}
				})
			},

			eventDrop: function(event) {
				var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
				//var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD HH:mm:ss");
				var title = event.title;
				var id = event.id;
				$.ajax({
					url: "update_cal",
					type: "POST",
					data: {
						title: title,
						start: start,
						id: id
					},
					success: function() {
						calendar.fullCalendar('refetchEvents');
						alert("Event Updated");
					}
				});
			},
			eventClick: function(event) {
				if (confirm("Are you sure you want to remove it?")) {
					var id = event.id;
					$.ajax({
						url: "login_delete",
						type: "POST",
						data: {
							id: id
						},
						success: function() {
							calendar.fullCalendar('refetchEvents');
						}
					})
				}
			},

		});
});
</script>