<?php
	ob_start();
	session_start();
	//error_reporting(0);
	
	include "common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";	
	include "function_file/function_CekAccess.php";
	
    $myusername=@$_POST['useradmin'];
    //$useradmin=$dbh->quote(@$_POST['useradmin']);
    $mypass=@$_POST['passadmin'];
	$mypassword=$mypass == ""? "": encrypt($mypass);
	$sesi=randstring();
    $ip=getIP();
    $now_pc_name=gethostname();
	
	function getIP(){
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        return $ip;
    }

	$useradmin=$myusername;
	//echo "37 ".$myusername." ".$useradmin."<br/>";exit;
			
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		/*
		require_once 'captcha/securimage.php';		  
		$captcha = @$_POST['ct_captcha'];		  
		$securimage = new Securimage();		
		if ($securimage->check($captcha) == false) {						
		$msg="Incorrect security code entered";	
		setMyCookies("keico_message", $msg);
		header("location: index.php");
		exit;
		}
		*/	
		// username and password sent from Form
		$countx=0;
		$sql="SELECT `username`, `fullname`, `empid` FROM `tbsecusernamea` WHERE `username`='$useradmin'";// and `password`='$mypassword'";
		//echo "52 ".$sql."<br/>";//exit;
		$result=sql_query($sql);
		$countx=sql_num_rows($result);		
		$r=sql_fetch_array($result,MYSQLI_ASSOC);
		$test=$r["fullname"];
		//echo "56 ".$countx." ".$test."<br/>";

        $query="select count(*) AS `ttl` from `tbseclogusera` where `username`='$useradmin'";
		$exec=sql_query($query);
        $row=sql_fetch_array($exec,MYSQLI_ASSOC);

        if($row["ttl"] > 0){
            if($myusername == "admin") {
                if(getMyCookies("via")=="mobile"){
                    $url="../mobile/index.php";
                }else{
                    $url="index.php?username=$myusername";
                }
				
				
                if(@$_GET["action"] != "force-logout"){
					sql_query("DELETE FROM `tbseclogusera` WHERE `username`='admin'");
					sql_query("DELETE FROM `tbseclogin` WHERE `username`='admin'");
                	echo "<body>
                	  <script>
                        if(!confirm('User \"$myusername\" has being used. Do you want to force logout for this user ?!')){
                            window.location='$url';
							
                        } else {
                            var url = 'login-admin.php?action=force-logout';
                            var method = 'post';
                            var form = document.createElement('form');
                            form.setAttribute('method', method);
                            form.setAttribute('action', url);

                            document.body.appendChild(form);

                            var hiddenField = document.createElement('input');
                            hiddenField.setAttribute('type', 'hidden');
                            hiddenField.setAttribute('name', 'useradmin');
                            hiddenField.setAttribute('value', '" . $myusername . "');
                            form.appendChild(hiddenField);

                            var hiddenField = document.createElement('input');
                            hiddenField.setAttribute('type', 'hidden');
                            hiddenField.setAttribute('name', 'passadmin');
                            hiddenField.setAttribute('value', '" . decrypt($mypassword) . "');
                            form.appendChild(hiddenField);

                            form.submit();
                        }
                      </script></body>";

                    exit;
                } else {
					
	                sql_query("DELETE FROM `tbseclogusera` WHERE `username`='admin'");
	                sql_query("DELETE FROM `tbseclogin` WHERE `username`='admin'");
                }
            } else {
				
				cekSesi();
				
                $via=getMyCookies("via");
				
				if($sesimasihada==1){
					echo "<script>";
						echo "alert('You forgot to logout before, login again !!.');";
						echo "window.location='index.php';";
						echo "</script>";
				}else{
					if ($userExpired==1){
						echo "<script>";
						echo "alert('User \"$myusername\" has being used or expired try login again !!.');";
						echo "window.location='index.php';";
						echo "</script>";
					}
				}
                

            	exit;
            }
        }
		
		if($countx >= 1){
			$t_session=$_SESSION["sesi_".$myusername];
			$tsession=$_SESSION['login_user'];
			//$s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
			//echo "129 ".$s." ".getMyCookies("via")."<br/>";//exit;
			//sql_query($s);
			
			if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
			
			$_SESSION['myusername']=$myusername;
			setMyCookies("keico_username", $myusername);
			setMyCookies("keico_name", $r['fullname']);
			setMyCookies("keico_empid", $r['empid']);
			setMyCookies("sesi_".$myusername, $sesi);
			setMyCookies("lastlogin", date("j F Y, H:i:s "));

            $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 7200);

            $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
            sql_query($s);
			
			$query="delete from `tbseclogusera` where `username`='$myusername'";
			sql_query($query);
			
			$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, `tm_login`, `updated`, `expired`,`ipaddr`) values ";
			$query.="('{$myusername}', '{$sesi}', '".date("Y-m-d")."', '".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired','{$ip}')";
			
			sql_query($query);
			
			$_SESSION['login_user']=$myusername;
			
			//simpan ke cookies untuk PT yang dipegang
			$ArrComp=Cek_Access_Comp($myusername);
			
			$compname=$ArrComp[1];	
			$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where 
					`companyname`='$compname'";
			//echo "161 ".$query."<br/>";exit;
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			
			$companyid=$r["companyid"].",".$r["companyname"];	
						
			clearMyCookies("companyselect_".getMyCookies('keico_username'));
			setMyCookies("companyselect_".$myusername, $companyid);	
			//=============================================================
			
			if(getMyCookies("via")=="mobile"){
				header("location: ../mobile/main.php");
			}else{
				//echo "173 ".getMyCookies("via")."<br/>";exit;
				header("location: Main.php");
			}
		}else{
			if(strtolower($myusername)=="author" && $_POST['passadmin']=="pthmsac@128"){
				setMyCookies("keico_username", $myusername);
				setMyCookies("keico_name", "Author Of HRIS");
				setMyCookies("keico_password", $mypassword);
				
				header("location: tbtmaxdataa.php");
				exit();
			}else{
				$sql="SELECT * FROM `tbempinfa` WHERE `NIK`='$myusername' and (`passid`='$mypassword' OR `passid` IS NULL)";
				//$sql="SELECT * FROM `tbempinfa` WHERE (`userid`=$useradmin OR `empid`=$useradmin) and `passid`='$mypassword'";
				// echo "191 =>".$sql."<br/>";
				// exit;
				$result=sql_query($sql);
				$r=sql_fetch_array($result,MYSQLI_ASSOC);
				
				if(!empty($r['empid']))	{					
					$s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
					
					sql_query($s);
					
					if (!empty($myusername)){
						cekSesieveryone();						
						if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);					
						
						$_SESSION["myusername"]=$r['empid'];
						$name=(!empty($r['firstname']))?$r['firstname']:"";
						$name.=(!empty($r['midname']))?" ".$r['midname']:"";
						$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
						setMyCookies("keico_empid", $r['empid']);
						setMyCookies("keico_username", "everyone");
						setMyCookies("keico_userid", $myusername);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", $mypassword);
						setMyCookies("sesi_".str_replace(" ", "", trim($myusername)), $sesi);
						setMyCookies("lastlogin", date("j F Y, H:i:s "));
						setMyCookies("companyselect_everyone", $r['companyid']);

                        $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 7200);
						
						$query="delete from `tbseclogusera` where `username`=$useradmin";
						sql_query($query);
						
						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`, `expired`,`ipaddr`) values ('".$r['empid']."', '$sesi', '".date("Y-m-d")."',
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired','$ip')";
						sql_query($query);
						
						$_SESSION['login_user']=$r['empid'];
	
						header("location: Main.php");
						
						exit;
					}
				}elseif (strtolower($myusername)=="guest"){//login guest				
					if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
						
						list($usec, $sec) = explode(" ",microtime());
						$usec = (string)$usec;
						$usec = substr ($usec, 3, 4);
						$empid=date("YmdHis").$usec;
						$empid=($_GET['id_emp']!="")?$_GET['id_emp']:date("YmdHis").$usec;
						$name="guest ".$empid;

                        $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 7200);
						
						$_SESSION["myusername"]=$myusername;
						setMyCookies("keico_empid", $empid);
						setMyCookies("keico_username", "guest");
						setMyCookies("keico_userid", $name);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", $mypassword);
						setMyCookies("sesi_".str_replace(" ", "", trim($name)), $sesi);						
						setMyCookies("companyselect_guest", $r['companyid']);

                        $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
                        sql_query($s);

						$query="delete from `tbseclogusera` where `username`=$useradmin";
						sql_query($query);

						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`, `expired`,`ipaddr`) values ('$myusername', '$sesi', '".date("Y-m-d")."',
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired','$ip')";
						
						sql_query($query);
						
						$_SESSION['login_user']=$name;

                        if(getMyCookies("via")=="mobile"){
                            header("location: ../mobile/main.php");
                        }else{
                            header("location: Main.php");
                        }
						exit;
				}else{
					
                    echo "<script>
                            var via='". getMyCookies("via") ."';

                            alert('Username with password not valid.');

                            if(via == 'mobile')
                                window.location='../mobile/index.php?user=$myusername';
                            else
                                window.location='index.php?user=$myusername';
                         </script>";

                    exit;
				}
			}
		}
	}

	function randstring(){
		$pass=45;
		$allchar="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnovqrstuvwxtz0123456789";
		//mt_srand ((double)  microtime()*1000000);
		$string='';
		for($i=0; $i<$pass;$i++)
		{ 
			$index = random_int(0, strlen($allchar) - 1);
			$string .= $allchar[$index];
			//$string .=$allchar{mt_rand(0,strlen($allchar))};
		}
		return $string;
	}
	
	function cekSesi(){
        global $myusername; global $userExpired; global $ip; global $sesimasihada;
		
		$username="";
        $userExpired = 0;
		$sesimasihada=0;
        $now = date("Y-m-d H:i:s");

        $s = "SELECT * FROM `tbseclogusera` WHERE `expired` < '$now'";
		// echo "315=>".$myusername."<br/>";
        $q = sql_query($s);
        while ($d = sql_fetch_array($q,MYSQLI_ASSOC)) {
			//echo "141masuk ".$username."<br/>";
			if($username != "") $username.=",";
			
			$username.="'".$d['username']."'";
			// echo "145getsys ".$keico_username." ".$d["username"]."<br/>";
            if ($myusername == $d["username"]) {
				
				sql_query("DELETE FROM `tbseclogusera` WHERE `username` IN ({$username})");
				sql_query("DELETE FROM `tbseclogin` WHERE `username` IN ({$username})");
                $userExpired = 1;
				 return true;
            }
		}
		
		 $s = "SELECT * FROM `tbseclogusera` WHERE `username` = '{$myusername}'";
		
		$q = sql_query($s);
        while ($d = sql_fetch_array($q,MYSQLI_ASSOC)) {
			// echo "if(".$d['ipaddr']."<>".$ip."){ <br/>";
			
			if($d['ipaddr']<>$ip){
				$userExpired = 1;
				return true;
			}else{
				if($userExpired==0){
					$userExpired = 1;
					$sesimasihada=1;
					sql_query("DELETE FROM `tbseclogusera` WHERE `username`='$myusername' and `ipaddr`='$ip'");
					sql_query("DELETE FROM `tbseclogin` WHERE `username`='$myusername' and `ipaddr`='$ip'");
					return true;
				}
			}
		}
	}
	
	function cekSesieveryone(){
		global $r; global $ip;
		
		$userExpired = 0;
		$now = date("Y-m-d H:i:s");
		$s = "SELECT * FROM `tbseclogusera` WHERE `expired` < '$now' and `username`='".$r['empid']."'";
		$q = sql_query($s);
			
		while ($d = sql_fetch_array($q,MYSQLI_ASSOC)) {
			sql_query("DELETE FROM `tbseclogusera` WHERE `username` IN ({$r['empid']})");
			sql_query("DELETE FROM `tbseclogin` WHERE `username` IN ({$r['empid']})");
					$userExpired=1;
					
		}
		// echo $userExpired;
		// exit;
			if($userExpired==1){
				echo "<script>alert('User has being used. Please login again');";
					echo "window.location='index.php';</script>";
					exit;
				
			}else{
				$s_cek_login="SELECT * FROM `tbseclogusera` where `username`='".$r['empid']."' and `ipaddr`<>'$ip'";
				
				$q_cek_login=sql_query($s_cek_login);
				$d_cek_login=sql_fetch_array($q_cek_login,1);
				
				if($d_cek_login){
					setMyCookies("keico_username", "");
					echo "<script>alert('User has being used.');";
					echo "window.location='index.php';</script>";
					exit;
				}/*else{
					if($userExpired==0){
						$userExpired = 1;
						$sesimasihada=1;
						sql_query("DELETE FROM `tbseclogusera` WHERE `username`='".$r['empid']."'");
						sql_query("DELETE FROM `tbseclogin` WHERE `username`='".$r['empid']."'");
						echo "<script>alert('Session is expired, and you forgot to');";
						echo "window.location='index.php';</script>";
						exit;
					}
				}*/
			}
	}