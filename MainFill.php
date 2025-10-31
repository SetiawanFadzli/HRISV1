<?php
ob_start();
session_start();

include "common/function/function.php";
include "function_file/function_getsys.php"; //
include "function_file/function_CekAccess.php";
//include "common/function/altertable.php";
//include "common/function/listaltertable.php";
include "wdCalendar/wdCalendar/php/functions.php";
include "function_file/function_crypt.php";

$myurls = explode("/", $_SERVER["PHP_SELF"]);
$uris = explode("?", $myurls[count($myurls) - 1]);
$uri = $uris[0];

getSystem(); 

date_default_timezone_set("Asia/Jakarta");

$companyids = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load companys //buat dapetin company

$en = microtime(true);
if (isset($st)) {
	$hs = $en - $st;
}

$now = date('Y-m-d');
$username = $keico_username;
$keico_empid = getMyCookies("keico_empid");
$comp_select = getMyCookies("companyselect_" . getMyCookies('keico_username')); //load company

if (empty($comp_select)) {
	$ArrComp = Cek_Access_Comp($username);
	$compname = $ArrComp[1];
	//karena dapatnya nama pt maka cek ke tabel tbtcompanya	
	if (!empty($compname)) {
		$query = "SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyname`='$compname'";
		$mysql = sql_query($query);
		$r = sql_fetch_array($mysql, MYSQLI_ASSOC);
		$comp_select = $r["companyid"] . "," . $r["companyname"];
	}
}

//looking for division for filtering notification
if ($keico_username == "everyone") {
	$id_user = getMyCookies("keico_empid");
	$s = "select divisionid from `tbempinfa` where `empid`='$id_user'";
	$q = sql_query($s);
	$d = sql_fetch_array($q, MYSQLI_ASSOC);
	$divisionid2 = $d['divisionid'];
}

list($companyid, $companyname) = explode(",", $comp_select);
$query = "SELECT `imagedir` FROM `tbtcompanya` WHERE `companyid` = '{$companyid}'";
$result = sql_query($query);
$r = sql_fetch_array($result, MYSQLI_ASSOC);
$compimg = $r["imagedir"];

// Drop table user created automatic
$tbl = "rpt_leavetsa_" . $keico_username;

if (strtolower($GLOBALS["DBTYPE"]) == "sql server") {
	$script = "SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";
	$sql = sql_query('', $script);
	$r = sql_fetch_array($sql, MYSQLI_ASSOC);
	$num = intval($r["num"]);
	// if(sql_error($return)) echo sql_error($return)."<br />";
} else {
	$script = "SHOW TABLES LIKE '{$tbl}'";
	$sql = sql_query($script);
	$r = sql_fetch_array($sql, MYSQLI_ASSOC);
	$num = sql_num_rows($sql);
}

if ($num > 0) {
	$query = "DROP TABLE `{$tbl}`";
	sql_query($query);
} // End Drop table user created automatic

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="common/style/jquery.ad-gallery.css">
	<link rel="stylesheet" type="text/css" href="common/style/styles.css" />
	<link rel="stylesheet" href="common/style/colorbox.css" />
	<link rel="stylesheet" type="text/css" href="common/style/demo.css" />
	<link rel="stylesheet" type="text/css" href="common/style/quake.slider.css" />
	<script type="text/javascript" src="common/script/jquery-1.3.2.js"></script>
	<script type="text/javascript" src="common/script/jquery-ui-1.7.2.custom.min.js"></script>
	<script type="text/javascript" src="common/script/jquery.min.js"></script>
	<script type="text/javascript" src="common/script/jquery.js"></script>
	<script type="text/javascript" src="common/script/jquery.fusioncharts.js"></script>
	<script type="text/javascript" src="common/script/FusionCharts.js"></script>
	<script type="text/javascript" src="common/script/quake.slider-min.js"></script>
	<script type="text/javascript" src="common/script/jquery.colorbox-min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('.quake-slider').quake({
				effects: ['swirlFadeIn', 'swirlFadeOut'],
				thumbnails: true,
				captionOpacity: '0.7'
			});

			$(".iframe").colorbox({
				iframe: true,
				fastIframe: false,
				width: "95%",
				height: "90%",
				transition: "flat",
				scrolling: true
			});
		});

		function showcolorbox() {
			$("a#clrbox").trigger("click");
		}

		function tes() {
			alert('Tes');
		}
	</script>
	<style type="text/css">
		* {
			margin: 0;
			padding: 0;
			font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", Verdana, Arial, sans-serif;
			line-height: 140%;
		}

		html {
			max-width: 1366px;
		}

		select,
		input,
		textarea {
			font-size: 1em;
		}

		body {
			font-size: 15px;
			width: 100%;
			height: 100%;
			margin: auto auto;
			background: url('images/BckMain 2.jpg');
			background-repeat: no-repeat;
			background-attachment: fixed;
			/*background-size: 100%;*/
			background-size: cover;
			/*background-position: cover;*/
			background-position: center center;
		}

		h2 {
			margin-top: 1.2em;
			margin-bottom: 0;
			padding: 0;
			border-bottom: 1px dotted #dedede;
		}

		h3 {
			margin-top: 1.2em;
			margin-bottom: 0;
			padding: 0;
		}

		.example {
			border: 1px solid #CCC;
			background: #f2f2f2;
			padding: 10px;
		}

		ul {
			list-style-image: url('images/list-style.gif');
		}

		pre {
			font-family: "Lucida Console", "Courier New", Verdana;
			border: 1px solid #CCC;
			background: #f2f2f2;
			padding: 10px;
		}

		code {
			font-family: "Lucida Console", "Courier New", Verdana;
			margin: 0;
			padding: 0;
		}

		#gallery {
			padding: 30px;
			background: #333;
		}

		#descriptions {
			position: relative;
			height: 500px;
			background: #EEE;
			margin-top: 10px;
			width: 640px;
			padding: 10px;
			overflow: hidden;
		}

		#descriptions .ad-image-description {
			position: absolute;
		}

		#descriptions .ad-image-description .ad-description-title {
			display: block;
		}

		#ukuran {
			height: 70px;
			width: 100px;
			-moz-transition: 1s;
		}

		.informasi {
			font-size: 24px;
		}

		.quake-nav-container {
			margin-left: 180px;
			clear: both;
			display: none;
		}
	</style>
</head>

<body>
	<a class="iframe" id="clrbox" href="notification.php?menu=ntfmain.php&data=request"></a>
	<div style="position:fixed; background:#116B8D; height:10px; width:100%; box-shadow:2px 1px 1px 2px #116B8D; z-index: 999;"></div>
	<div style="margin-bottom: 20px; height: 10px;"></div>
	<table width="1236" border="0" cellpadding="0" cellspacing="0" style="position: absolute; left: 50%; transform: translate(-50%, 0);">
		<tr>
			<td valign="top">				
				<?php 				
					//cek jumlah org yang appraisal pada tahun berjalan, jika ada tampilkan
					//jika tidak ada maka munculkan visi dan misi perusahaan aja						
					if (strtolower($username)=="admin")				{
						$query="SELECT count(empid) as total FROM `tbaprcompa` where `year`='".date('Y')."'";
					}else{//everyone
						$query="SELECT count(empid) as total FROM `tbaprcompa` where  `empid`='$keico_empid' and `year`='".date('Y')."'";
					}
					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					if ($r['total']!=0){
						include "app/main/appraisal.php"; 
					}else{
						include "app/main/organization.php"; 
					}
					
					
				?>
			</td>
			
			<td valign="top">
				<div style="float:left; margin-left:0px;">
					<?php
					//echo "user1 ".$keico_username." us: ".$user."<br/>";
					if ($user == "everyone") {
						if ($keico_username == "everyone") {
							$user = getMyCookies("keico_empid");
							$datenow = date("Y-m-d");
							$date_exp = date("Y-m-d", mktime(0, 0, 0, substr($datenow, 5, 2), substr($datenow, 8, 2) - 30));
							$yeara = date("Y") . "-01-01";

							$s_early = "select * from `tbaoutpermita` where empid='$user' and ";
							$s_early .= "(((datet between '$yeara' and '$datenow') and (approved='c')) ";
							$s_early .= "or ((datet between '$yeara' and '$datenow') and (notapproved='c'";
							$s_early .= ")) or (approved='' and notapproved=''))";
							$q_early = sql_query($s_early);
							$c_early = sql_num_rows($q_early); echo "279 ".$s_early."<br/>";

							if ($c_early > 0) $c_early = 1;
							else $c_early = 0;

							$s_late = "SELECT * FROM `tbalatepermita` WHERE `empid`='$user' AND (((`datet` BETWEEN 
											'$yeara' AND '$datenow') AND (approved='c')) OR ((`datet` BETWEEN '$yeara' 
											AND '$datenow') AND (notapproved='c')) OR ((approved='' AND notapproved='')))";
							$q_late = sql_query($s_late);
							$c_late = sql_num_rows($q_late);echo "287 ".$s_late."<br/>";

							if ($c_late > 0) $c_late = 1;
							else $c_late = 0;

							$yeara = date("Y") . "-01-01";
							$s_leave = "select * from `tbaleavea` where `empid`='$user' AND (((`datet` BETWEEN '$yeara' 
											AND '$datenow') and (`approved`='c')) OR ((`datet` BETWEEN '$yeara' and '$datenow') 
											AND (`notapproved`='c')) OR ((`approved`='' AND `notapproved`='')))";
							//echo "lv ".$s_leave."<br/>";
							$q_leave = sql_query($s_leave);
							$c_leave = sql_num_rows($q_leave);echo "299 ".$s_leave."<br/>";

							if ($c_leave > 0) $c_leave = 1;
							else $c_leave = 0;

							$s_reEntry = "select * from `tbareentrypera` where empid='$user' and (((`datet` BETWEEN '$yeara' 
												AND '$datenow') AND (`approved`='c')) OR ((`datet` BETWEEN '$yeara' and '$datenow') 
												AND (`notapproved`='c')) OR ((approved='' AND `notapproved`='')))";
							$q_reEntry = sql_query($s_reEntry);
							$c_reEntry = sql_num_rows($q_reEntry);echo "308 ".$s_reEntry."<br/>";
							$dept[0] = "Approve";
							if ($c_reEntry > 0) $c_reEntry = 1;
							else $c_reEntry = 0;

							if ((($c_early == 1) || ($c_late == 1) || ($c_leave == 1) || ($c_reEntry == 1)) || ($keico_username != "everyone")) {

								?>
								<div class="column" id="column2" style="height:500px;">
									<?php include "app/main/graphics.php"; ?>
									<?php include "app/main/companypolicy.php"; ?>
								</div>
								
								<?php
							} else {

								?>
								<div class="column" id="column2" style="height:500px;" style="display:none" >
									<?php include "app/main/graphics.php"; ?>

								</div>
								
						<?php
							}
						}
					} else { ?>
						<div class="column" id="column2" style="height:500px;">
							<?php
 
							include "app/main/graphics.php";//exit;
							?>
							<?php include "app/main/companypolicy.php";

							?>
						</div>

						
					<?php
					}
					?>
				</div>
			</td>

			<td valign="top">				
				<div style="width:350px; height: 100px; margin-left:5px;">
					<?php
					if ($keico_username != "guest") {
					?>
						<div class="column" id="column1" style="margin-left:0px; position:relative;">
							<?php
							include "app/main/calendartask.php";

							if (strtolower($keico_username) != "everyone") {
								$S_user="SELECT * FROM `tbsecusernamea` WHERE `username`='".strtolower($keico_username)."'";
								$Q_user=sql_query($S_user);
								$D_user=sql_fetch_array($Q_user,1);
								
								if((strtolower($keico_username)=="admin") || (strtolower($D_user['grpmenuaccessa'])=="adminpersonalia") || (strtolower($D_user['grpmenuaccessa'])=="administrasi") || (strtolower($D_user['grpmenuaccessa'])=="ga")){
									include "app/main/alert.php";
								}
							}
							include "app/main/announcements.php";
							?>
						</div>
					<?php
					}

					if ($keico_username == "guest") {
						include "app/main/guestannouncements.php";
					}
					?>
				</div>
			</td>
		</tr>						
	</table>
</body>

</html>
<?php
ob_end_flush();
?>