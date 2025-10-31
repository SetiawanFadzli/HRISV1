<!DOCTYPE html>
<?php
echo "Under Maintenance";
exit;
?>
<html>
<head>
    <meta charset='utf-8' />
    <link href='fullcalendar/packages/core/main.css' rel='stylesheet' />
    <link href='fullcalendar/packages/daygrid/main.css' rel='stylesheet' />
    <link href='fullcalendar/packages/timegrid/main.css' rel='stylesheet' />
    <link href='fullcalendar/packages/list/main.css' rel='stylesheet' />
    <script src='fullcalendar/packages/core/main.js'></script>
    <script src='fullcalendar/packages/interaction/main.js'></script>
    <script src='fullcalendar/packages/daygrid/main.js'></script>
    <script src='fullcalendar/packages/timegrid/main.js'></script>
    <script src='fullcalendar/packages/list/main.js'></script>
	
		
	<link rel="stylesheet" type="text/css" href="../common/style/jquery.ad-gallery.css">
	<link rel="stylesheet" type="text/css" href="../common/style/styles.css" />
	<link rel="stylesheet" href="../common/style/colorbox.css" />
	<link rel="stylesheet" type="text/css" href="../common/style/demo.css" />
	<link rel="stylesheet" type="text/css" href="../common/style/quake.slider.css" />
	<script type="text/javascript" src="../common/script/jquery-1.3.2.js"></script>
	<script type="text/javascript" src="../common/script/jquery-ui-1.7.2.custom.min.js"></script>
	<script type="text/javascript" src="../common/script/jquery.min.js"></script>
	<script type="text/javascript" src="../common/script/jquery.js"></script>
	<script type="text/javascript" src="../common/script/jquery.fusioncharts.js"></script>
	<script type="text/javascript" src="../common/script/FusionCharts.js"></script>
	<script type="text/javascript" src="../common/script/quake.slider-min.js"></script>
	<script type="text/javascript" src="../common/script/jquery.colorbox-min.js"></script>
	
	<!--<script src='https://unpkg.com/popper.js/dist/umd/popper.min.js'></script>
    <script src='https://unpkg.com/tooltip.js/dist/umd/tooltip.min.js'></script>-->
	<script src='fullcalendar/packages/list/popper.min.js'></script>
    <script src='fullcalendar/packages/list/tooltip.min.js'></script>
   
    <style>

        /*
        tooltip css
        */

        .popper,
        .tooltip {
            position: absolute;
            z-index: 9999;
            background: #FFC107;
            color: black;
            width: 150px;
            border-radius: 3px;
            box-shadow: 0 0 2px rgba(0,0,0,0.5);
            padding: 10px;
            text-align: center;
        }
        .style5 .tooltip {
            background: #1E252B;
            color: #FFFFFF;
            max-width: 200px;
            width: auto;
            font-size: .8rem;
            padding: .5em 1em;
        }
        .popper .popper__arrow,
        .tooltip .tooltip-arrow {
            width: 0;
            height: 0;
            border-style: solid;
            position: absolute;
            margin: 5px;
        }

        .tooltip .tooltip-arrow,
        .popper .popper__arrow {
            border-color: #FFC107;
        }
        .style5 .tooltip .tooltip-arrow {
            border-color: #1E252B;
        }
        .popper[x-placement^="top"],
        .tooltip[x-placement^="top"] {
            margin-bottom: 5px;
        }
        .popper[x-placement^="top"] .popper__arrow,
        .tooltip[x-placement^="top"] .tooltip-arrow {
            border-width: 5px 5px 0 5px;
            border-left-color: transparent;
            border-right-color: transparent;
            border-bottom-color: transparent;
            bottom: -5px;
            left: calc(50% - 5px);
            margin-top: 0;
            margin-bottom: 0;
        }
        .popper[x-placement^="bottom"],
        .tooltip[x-placement^="bottom"] {
            margin-top: 5px;
        }
        .tooltip[x-placement^="bottom"] .tooltip-arrow,
        .popper[x-placement^="bottom"] .popper__arrow {
            border-width: 0 5px 5px 5px;
            border-left-color: transparent;
            border-right-color: transparent;
            border-top-color: transparent;
            top: -5px;
            left: calc(50% - 5px);
            margin-top: 0;
            margin-bottom: 0;
        }
        .tooltip[x-placement^="right"],
        .popper[x-placement^="right"] {
            margin-left: 5px;
        }
        .popper[x-placement^="right"] .popper__arrow,
        .tooltip[x-placement^="right"] .tooltip-arrow {
            border-width: 5px 5px 5px 0;
            border-left-color: transparent;
            border-top-color: transparent;
            border-bottom-color: transparent;
            left: -5px;
            top: calc(50% - 5px);
            margin-left: 0;
            margin-right: 0;
        }
        .popper[x-placement^="left"],
        .tooltip[x-placement^="left"] {
            margin-right: 5px;
        }
        .popper[x-placement^="left"] .popper__arrow,
        .tooltip[x-placement^="left"] .tooltip-arrow {
            border-width: 5px 0 5px 5px;
            border-top-color: transparent;
            border-right-color: transparent;
            border-bottom-color: transparent;
            right: -5px;
            top: calc(50% - 5px);
            margin-left: 0;
            margin-right: 0;
        }

    </style>

    <script>
		$(document).ready(function() {
			$(".iframe").colorbox({
				iframe: true,
				fastIframe: false,
				width: "95%",
				height: "90%",
				transition: "flat",
				scrolling: true
			});
		});
		
		
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
				eventClick: function(event) {
					if (confirm("Are you sure you want to remove it?")) {
						var id=event.event.id;
						// alert(event.event.id);
						document.location.href="../app/main/deletetodaytask.php?id=" + id;
						// document.getElementById('cboxClose').click();
					}
				},
				
                plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list' ],
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth'
                },
                editable: true,
                // navLinks: true, // can click day/week names to navigate views
                eventLimit: true, // allow "more" link when too many events
                eventRender: function(info) {
                    var tooltip = new Tooltip(info.el, {
                        title: info.event.extendedProps.description,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });
                },
                events: {
                    url: 'events.php',
                    failure: function() {
                        document.getElementById('script-warning').style.display = 'block'
                    }
                },
				selectable: true,
			selectHelper: true,
			select: function(event) {
				 // var start = fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
				// var ss= formatDate(event.start, "Y-MM-DD HH:mm:ss");
				
				// alert(event.start);
				// href="../app/main/createtodaytask.php?user=<?php echo $_GET['user'];?>&userac=<?php echo $_GET['userac'];?>
				 // document.getElementById("suit").setAttribute("href", "../app/main/createtodaytask.php?user=<?php echo $_GET['user'];?>&userac=<?php echo $_GET['userac'];?>");
				 document.getElementById("suit").setAttribute("href", "../app/main/createtodaytask.php?data=" + event.start);
				document.getElementById("suit").click();
				// $('#submitButtonqqq').on('click', function(e) {
   // alert("info triggered");
   // $('#show-help').click();
// });
				
			},
				
                loading: function(bool) {
                    document.getElementById('loading').style.display =
                        bool ? 'block' : 'none';
                }
            });

            calendar.render();
        });

    </script>
    <style>

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica Neue, Helvetica, sans-serif;
            font-size: 14px;
        }

        #script-warning {
            display: none;
            background: #eee;
            border-bottom: 1px solid #ddd;
            padding: 0 10px;
            line-height: 40px;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            color: red;
        }

        #loading {
            display: none;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        #calendar {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 10px;
        }
		
		.button_add {
			min-width: 50px;
			background: url(../images/add2.png);
			height: 28px;
			border: 1px solid #12658D;
			border-radius: 4px;
			color: #FFF;
			font-size: 13px;
			margin-left: 1%;
			padding: 0 5px;
		}

    </style>
</head>
<body>

<div>
    <!--<code>php/get-events.php</code> must be running.-->
	
	<a id="suit" class="iframe"  style="text-align:left; float:left;">
	<!--<a id="suit" class="iframe" href="../app/main/createtodaytask.php?user=<?php echo $_GET['user'];?>&userac=<?php echo $_GET['userac'];?>" style="text-align:left; float:left;">-->
	<input  type="button" class="button_add" style="float:left; display:none;" value="Add Event" name="btn_add" >
	</a>
</div>

<div id='loading'>loading...</div>

<div id='calendar'></div>

</body>
</html>
