<?php
	ob_start();
	session_start();
	//error_reporting(E_ALL & ~ E_NOTICE);
	date_default_timezone_set("Asia/Jakarta"); 

	include "common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";

	$ua=getBrowser();
	if(strtolower($ua["name"]) == "internet explorer" && intval($ua["version"]) < 9){
		$msg="Sorry, our browser not compatible for this application.\\nThis Application";
		$msg.=" support for Browser Internet Explorer 9 \\nand above.";
		echo "<script>alert('$msg');</script>";
		echo "<center><h1 style=\"font-size: 150px;\">403</h1><h4>".
			 str_replace("\\n", "<br />", $msg).
			 "</h4></center>";
		exit;
	}

	$ip=getIP();

	$_SESSION["myusername"]=$_SESSION["myusername"]?? '';
	if($_SESSION["myusername"]) session_destroy();

	$logout=0;
	$username = str_replace(" ", "", trim(getMyCookies('keico_username')));
	if($username == "everyone") $username=getMyCookies('keico_empid');

	if(isset($_GET['action'])){
		if($_GET["action"] != "logout") {
			$mysql = sql_query("SELECT * FROM `tbsecusernamea` WHERE `username`='$username'");
			$r = sql_fetch_array($mysql);
			
			if ($r){
				header("location: Main.php");
				exit;
			}
		} else {
			$logout=1;
		}
	}

	if($username == "everyone"){
		$username = str_replace(" ", "", trim(getMyCookies('keico_empid')));
		sql_query("DELETE FROM `tbseclogusera` WHERE `username`='".getMyCookies('keico_empid')."' and `ipaddr`='$ip'");
		sql_query("DELETE FROM `tbseclogin` WHERE `username`='".getMyCookies('keico_empid')."'  and `ipaddr`='$ip'");

	}else{
		$_GET['username']=$_GET['username']?? '';
		sql_query("DELETE FROM `tbseclogusera` WHERE `username`='".$_GET['username']."' and `ipaddr`='$ip'");
		sql_query("DELETE FROM `tbseclogin` WHERE `username`='".$_GET['username']."'  and `ipaddr`='$ip'");
	}
	$msg=getMyCookies("keico_message");

	if(isset($_SERVER['HTTP_COOKIE'])) {
		$cookies = explode(';', $_SERVER['HTTP_COOKIE']);
		
		foreach($cookies as $cookie) {
			$parts = explode('=', $cookie);
			$name = trim($parts[0]);
			setcookie($name, '', time()-1000);
			setcookie($name, '', time()-1000, '/');
		}
	}

	setMyCookies("via", "desktop");

	$query="SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE' AND 
				TABLE_SCHEMA='hr_hrms'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql,MYSQLI_ASSOC)){
		$_SESSION["DB"][]=" `" . $r["TABLE_NAME"] . "` ";	
		$_SESSION["DB2"][]=" [dbo].[" . $r["TABLE_NAME"] . "] ";	
	}

	if(isset($_GET['action'])){
		if($_GET['action']=="logout" || strtolower(getMyCookies("keico_username"))=="author"){
			$usr=getMyCookies("keico_username");
			$s="DELETE FROM `tbseclogusera` WHERE `username`='$usr' ";
			
			if($usr=="everyone"){
				$id=getMyCookies("keico_empid");
				$s="DELETE FROM `tbseclogin` WHERE `username`='$id'";
				$s="DELETE FROM `tbseclogusera` WHERE `username`='".getMyCookies("keico_empid")."' ";
			}		
			sql_query($s);
			
			setMyCookies("keico_username","");
			echo "<script type='text/javascript'>parent.document.location.href='index.php';</script>";
		}
	}

if(getMyCookies("keico_username")==""){
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		// require_once "Mail.php";
		
		$resultmsg='';
		$email=sql_real_escape_string($_POST["emailadmin"],"");
		
		$query="SELECT `username` AS username, `password` AS `password` FROM `tbsecusernamea` WHERE `ftemail`='{$email}'";
		$query.=" UNION ALL ";
		$query.="SELECT `userid` AS username, `passid` AS `password` FROM `tbempinfa` WHERE `email`='{$email}'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
		$num=sql_num_rows($mysql);
		
		if($num > 0){			
			$perihal="Forgot Password HRIS Application";
			$header="From: HRIS Admin";
			$main_content="Thanks you for using the content forgot password. ";
			$main_content.="This is your login data :\r\n\r\n";
			$main_content.="-  Username: ".ucwords($r["username"])."\r\n";
			$main_content.="-  Password: ".ucwords(decrypt($r["password"]))."\r\n\r\n";
			$signature="---------\r\n\r\n";
			$signature.="Don't reply this email, this email is sent automatically from HRIS Applications.\r\n\r\n";
			$mailcontent=$main_content.$signature;
			
			$query="select * from `tbnotihosta` where `name`='hris system'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			
			if($r){
				$password=decrypt($r["password"]);
				$headers = array (
								'From' => $r["emailfrom"],
								'To' => $email,
								'Subject' => $perihal
							);
				$smtp = Mail::factory('smtp',
								array (
									'host' => $r["host"],
									'port' => $r["port"],
									'auth' => true,
									'username' => $r["emailfrom"],
									'password' => $password
									)
							);	
				$mail = $smtp->send($email, $headers, $email);
				if (PEAR::isError($mail)){
					$resultmsg.="0" . str_replace(array("<b>", "<br />"), array("", "\n"), $mail->getMessage());
				}else{
					$resultmsg.="1Message successfully sent!";
				}
			}else{
				$resultmsg.="0Email host HRIS System not set.";
			}

		}else{
			$resultmsg.="0Sending E-mail fail. Are you sure this email address in list.";
		}
		
		echo $resultmsg;
		
		exit();
	}
	
	$query="SELECT COUNT(*) AS `TTL` from `tbsecusernamea` WHERE `username` = 'admin'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql,MYSQLI_ASSOC);//
	
	if($row["TTL"]==0){
		$query="INSERT INTO `tbsecusernamea` (`username`, `fullname`, `password`, `activestatus`, `grpcompaccessa`, `grpmenuaccessa`, ";
		$query.="`datefr`, `datetl`, `descr`, `updated`, `userupdated`, `viewallemployee`, `viewnotcomplete`, `viewsalary`) ";
		$query.="VALUES ('admin', 'Administrator', '".encrypt("123")."', 'active', 'admin', 'admin', '1970-01-01', '2055-12-31', ";
		$query.="'Super Admin Default', '".date("Y-m-d")."', 'admin', 'c', 'c', 'c')";
		
		$query2="INSERT INTO [dbo].[tbsecusernamea] ([username], [fullname], [password], [activestatus], [grpcompaccessa], [grpmenuaccessa], ";
		$query2.="[datefr], [datetl], [descr], [updated], [userupdated], [viewallemployee], [viewnotcomplete], [viewsalary]) ";
		$query2.="VALUES ('admin', 'Administrator', '".encrypt("123")."', 'active', 'admin', 'admin', '1970-01-01', '2055-12-31', ";
		$query2.="'Super Admin Default', '".date("Y-m-d")."', 'admin', 'c', 'c', 'c')";
		
		sql_query($query, $query2);
	}
	
	if(getMyCookies("keico_username")==""){
		$pc_name=gethostname();
		
		$s="DELETE FROM `tbseclogin` where `pc_name`='$pc_name'";
		$s2="DELETE FROM [dbo].[tbseclogin] where [pc_name]='$pc_name'";
		$return=sql_query($s, $s2);
		sql_free_result($return);
		if(sql_error($return)) echo sql_error($return)."<br />";
	}
	
?>
	<html>
		<head>
			<meta http-equiv="refresh" content="18000" />
			<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
			<title>HRIS Software</title>
			<style type="text/css">
		
			* {
				margin: 0;
				padding: 0;
				font-family: arial, tahoma, 'times';
				font-size: 11px;
			}

			body {
				width: 100%;
				height: 100%;
				background-size:100%;
				/*background: url('images/BckMain.jpg') no-repeat;*/
				background-size: cover;
				
			}
			.bg-main{
				background: url('images/BckMain.jpg') no-repeat;
				width:100%;
				height:100%;
				background-size: cover;
			}
			span{
				color:#116B8D;	
			}
			.forgot a:link, .forgot a:visited{
				color: #137193;
				text-decoration: none;
			}

			.forgot a:hover{
				color: #C60;
				text-decoration: none;
			}

			#boxlogin.text{
				color: #137193;
			}

			#boxlogin.forgot{
				font-size: 10px;
				color: #fff;
			}

			#container_table{
				background-color:#116B8D;
				border-radius:10px 10px 10px 10px;
			}

			#container_table #top .globe{
				float: left;
				position: relative;
				width: 80px;
				height: 80px;
				top: -30px;
				left: -10px;
				/*background-color:green;*/
			}
			
			#container_table #top .logo-right{
				float:left;
				/*background-color:blue;*/
				margin-left:125px;
			}

			#container_table #top .text{
				/*float: left;*/
				position: relative;
				color: #fff;
				font-family: Tahoma, "Trebuchet MS", Consolas;
				letter-spacing: 5px;
				font-size: 54px;
				font-weight: bold;
				width: 138px;
				height: 40px;
				valign-text:top;
				padding-top:-50px;
			}

			#container_table #top .keico{
				/*float: left;*/
				position: relative;
				/*top: 6px;*/
				/*left: 108px;*/
				/*background-color:red;*/
			}

			#container_table hr{
				background: #FFFFFF;
				height: 2px;	
				border: 1px solid #FFFFFF;
			}

			#container_table #center{
				margin: 18px 0 0 22px;
				width:355px; 
				height:200px; 
				background-color:#DBEAF9;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			}

			#container_table #center .text{
				width: 100%;
				padding: 0 0 10px 0;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center .input{
				width: 100%;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center .forgot{
				float: left;
				font-size: 14px;
				padding: 10px 0 0 39px;
			}

			#container_table #center .submit{
				float: left;
				text-align: right;
				width: 188px;
				font-size: 14px;
				padding: 2px 0 0 0;
			}

			#container_table #center2{
				margin: 18px 0 0 22px;
				width:355px; 
				height:120px; 
				background-color:#DBEAF9;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			}

			#container_table #center2 .text{
				width: 100%;
				padding: 0 0 10px 0;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center2 .input{
				width: 100%;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center2 .submit{
				float: left;
				text-align: right;
				width: 188px;
				font-size: 14px;
				padding: 2px 0 0 0;
			}

			input[type="text"],
			input[type="password"]{
			  background-color: #ffffff;
			  border: 1px solid #cccccc;
			  display: inline-block;
			  height: 28px;
			  width: 280px;
			  padding: 4px 6px;
			  margin-bottom: 10px;
			  font-size: 14px;
			  line-height: 20px;
			  color: #555555;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			  -webkit-transition: border linear 0.2s, box-shadow linear 0.2s;
				 -moz-transition: border linear 0.2s, box-shadow linear 0.2s;
				   -o-transition: border linear 0.2s, box-shadow linear 0.2s;
					  transition: border linear 0.2s, box-shadow linear 0.2s;
			}

			input[type="text"]:focus,
			input[type="password"]:focus{
			  border-color: rgba(82, 168, 236, 0.8);
			  outline: 0;
			  outline: thin dotted \9;
			  /* IE6-9 */

			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
			}
			
			</style>
			<script>
				function refreshCaptcha() {
					const img = document.getElementById('captcha_img');
					img.src = 'captcha.php?rand=' + Math.random();
				}
			</script>
		</head>
		<body>		
			<?php if(!empty($msg)) echo "<script>alert('{$msg}')</script>"; ?>
			<div class="bg-main">
				<form name="frmLogin" action="login-admin.php" method="POST" runat="server">
					<table cellpadding="0" cellspacing="0" border="0" width="100%" height="100%">
						<tr>
							<td align="center">
								<table id="container_table" cellpadding="0" cellspacing="0" border="0" width="400" height="250">
									<tr>
										<td valign="top">
											<div id="top">
												<div class="globe"><img src="images/globe.png" width="190" height="150"/></div>
												<div class="logo-right">
													
													<div class="keico"><img src="images/keico.png" width="182px" height="60px"/></div>
													<div class="text" style="font-size:35px; Text-align:CENTER;">
														LOGIN 
													</div>
												</div>
												
												<div style="clear: both;"></div>
											</div>
											<div><hr style="width:350px; margin-left:25px;" /></div>
											<div id="center">
												<div style="height: 13px;"></div>
												<div class="text">
													<span>USERNAME</span>
												</div>
												<div class="input"><input type="text" name="useradmin" id="useradmin" value="" required></div>
												<div class="text">
													<span>PASSWORD</span>
												</div>
												<div class="input">
													<input type="password" name="passadmin" id="passadmin" value="" autocomplete="off" />
												</div>
												
												<div class="text">
													
												</div>
												<div class="forgot" style="display:none">
												  <?php require_once 'captcha/securimage.php';
												  $options = array();
												  $options['input_name']             = 'ct_captcha'; // change name of input element for form post
												  $options['disable_flash_fallback'] = false; // allow flash fallback

												  if (!empty($_SESSION['ctform']['captcha_error'])) {
													$options['error_html'] = $_SESSION['ctform']['captcha_error'];
												  }

												  echo "<div id='captcha_container_1'>\n";
												  echo Securimage::getCaptchaHtml($options);
												  echo "\n</div>\n"; ?>
												</div>
												
												
												<div class="forgot">
													<a href="javascript: showDialog(this);">Forgot Password?</a>
												</div>
												<div class="submit">
													<input type="submit" name="Submit" id="submit" style="border: none; background: url('images/btn_signin.png') no-repeat; width: 75px; height: 27px;" onMouseOver="this.style.cursor='pointer'" value="" />
												</div>
												<div style="clear: both;"></div>
											</div>
											<div style="text-align: center; color: #FFFFFF; padding: 6px 0 0 0;"><!--Keico HRMS &nbsp; Version 2.1<?php if(strtolower($DBTYPE) == "sql server") echo " &nbsp; SQL Server"; elseif(strtolower($DBTYPE) == "mysql") echo " &nbsp; MySql";?> &nbsp; DB 1.0--></div>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</form>
				<div id="eventrefreshtimerows"></div>
				<div id="mask" style="background:#F0F0F0; display:none; position: absolute;"></div>
				<div id="formdialog" style="display:none; position: absolute;">
					<form name="frmForgot" id="frmForgot" method="post" runat="server" onSubmit="return false;">
						<table cellpadding="0" cellspacing="0" border="0" width="400" height="220" id="container_table">
							<tr>
								<td valign="top">
									<div id="top">
										<div style="font-size: 18px; font-weight: bold; margin: 20px 0; text-align: center; color: #FFF;">FORGOT PASSWORD</div>
									</div>
									<div>
										<hr style="width:350px; margin-left:25px;" />
									</div>
									<div id="center2">
										<div style="height: 13px;"></div>
										<div class="text"><span>E-mail</span></div>
										<div class="input">
											<input type="text" name="emailadmin" id="emailadmin" value=""/>
										</div>
										<div style="width: 89px; float: left; padding: 10px 0 0 39px">&nbsp;</div>
										<div class="submit">
											<input type="button" name="send" id="send" style="border: none; background: url('images/btn_sending.png') no-repeat; width: 75px; height: 27px;" onClick="showAnime(); sendEmail()" onMouseOver="this.style.cursor='pointer'" />
										</div>
										<div style="clear: both;"></div>
									</div>
									<div id="imgwait" style="display: none; position: absolute; top: 38%; left: 6%; width: 353px; background: #FFFFFF; text-align: center; padding-top: 27px; height: 91px;"><img src="image/wait.gif" /></div> 
								</td>
							</tr>
						</table>
					</form>
				</div>
				
				<script language="javascript" src="common/script/jquery-1.9.1.min.js"></script>
				<script language="javascript" src="common/script/jquery-migrate-1.1.1.min.js"></script>
				<script language="javascript" src="common/script/script.js"></script>
				<script language="javascript" type="text/javascript">
					function valEmail(){
						var email=document.getElementById("emailadmin").value;
						var regex=/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
						var isvalid = regex.test(email); 
					 
						if (!isvalid){
							return false;
						}else{ 
							return true;
						}
					}

					function showAnime(){
						document.getElementById("imgwait").style.display='block';
					}

					function closeAnime(){
						document.getElementById("imgwait").style.display='none';
					}

					function sendEmail(){
						if(valEmail() == false){
							alert("Email not valid.");
							// $("#formdialog").hide;
							$("#emailadmin").focus();
							closeAnime();
							return;
							// document.getElementById("emailadmin").focus();
							
						}else{
							$.ajax({
								url: 'index.php',
								type: "POST",
								data: $("#frmForgot").serialize(),
								async: false,
								success: function(data){
									var str1=data.substr(0, 1);
									var str2=data.substr(1, data.length - 1);
									
									if(str1 == "1"){
										alert(str2);
										closeDialog();
									}else{
										alert(str2);
									}
								}
							});
							
							closeAnime();
						}
					}
					
					$(document).ready(function(){
						$("input[name='useradmin']").keypress(function(e){
							if(e.which == 13) $("input[name='passadmin']").focus();
						});
						
						$("input[type='password']").keypress(function(e){
							if(e.which == 13) $("input[type='submit']").trigger('click');
						});
					});
				</script>
			</div>
		</body>
	</html>
<?php
}else{
	echo "<script type='text/javascript'>parent.document.location.href='main.php';</script>";
}

function getIP(){
	$ipaddress = '';

	if (getenv('HTTP_CLIENT_IP'))
		$ipaddress = getenv('HTTP_CLIENT_IP');
	else if(getenv('HTTP_X_FORWARDED_FOR'))
		$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
	else if(getenv('HTTP_X_FORWARDED'))
		$ipaddress = getenv('HTTP_X_FORWARDED');
	else if(getenv('HTTP_FORWARDED_FOR'))
		$ipaddress = getenv('HTTP_FORWARDED_FOR');
	else if(getenv('HTTP_FORWARDED'))
	   $ipaddress = getenv('HTTP_FORWARDED');
	else if(getenv('REMOTE_ADDR'))
		$ipaddress = getenv('REMOTE_ADDR');
	else
		$ipaddress = 'UNKNOWN';
		
	return trim($ipaddress);
}

?>

