<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
include "function_file/function_getsys.php";
getSystem();
	/*
    $mysql=sql_query("SELECT `grpmenuaccessa`,`type` FROM `tbsecusernamea` WHERE `username`='" . $_SESSION["myusername"] . "'");
    $r=sql_fetch_array($mysql, MYSQLI_ASSOC);
    if($r["grpmenuaccessa"] != "admin"){  //($r["type"]!=1
        echo "<script>alert('You don\'t have access to this page!!')</script>";
        exit;
    }
	*/
    if(@$_POST["ajax"] == 1){
        $mysql=sql_query("DELETE FROM `tbseclogusera` WHERE `username`='" . $_POST["id"] . "'");
        $mysql->execute();

        $mysql=sql_query("DELETE FROM `tbseclogin` WHERE `username`='" . $_POST["id"] . "'");
        $mysql->execute();

        exit;
    }

    $myurls=explode("/", $_SERVER["PHP_SELF"]);
    $uris=explode("?", $myurls[count($myurls) - 1]);
    $uri=$uris[0];
?>
<html>
<head>
    <title>Admin -> User Login</title>
    <?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">User Login</p>
<table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse">
    <tr bgcolor="#116B8D" style="color: white;">
        <th height="25" width="175">Username</th>
        <th width="145">Login</th>
        <th width="125">Action</th>
    </tr>

    <?php
        $query="SELECT * FROM `tbsecusernamea` WHERE `username`<>'" . $_SESSION["myusername"] . "' AND `username`<>'everyone' order by `username`";
		$exec=sql_query($query);
        while($r=sql_fetch_array($exec, MYSQLI_ASSOC)){
            $query2="SELECT * FROM `tbseclogusera` WHERE `username`='" . $r["username"] . "' order by dt_login";
            $exec2=sql_query($query2);
            $row2=sql_fetch_array($exec2, MYSQLI_ASSOC);

            if($row2) {
                $style = " style='color: #193300; font-weight: bold;'";
                $button = "<button type=\"button\" name=\"logout\" id=\"" . $r["username"] . "\" style=\"background: red; color: white; width: 100px; height: 20px; cursor: pointer;\">Log Out</button>";
    ?>
				<tr <?php echo $style; ?>>
					<td height='15' style="padding: 0 5px 0 5px;"><?php echo $row2["username"]; ?></td>
					<td height='25' style="padding: 0 10px 0 5px;"><?php echo $row2["updated"]; ?></td>
					<td height='25' align="center"><?php echo $button; ?></td>
				</tr>
	<?php
			} else {
                $query3="SELECT * FROM `tbseclogin` WHERE `username`='" . $r["username"] . "'";
                $exec3=sql_query($query3);
                $row3=sql_fetch_array($exec3, MYSQLI_ASSOC);
                if($row3) {
                    $style = " style='color: #193300; font-weight: bold;'";
                    $button = "<button type=\"button\" name=\"logout\" id=\"" . $r["username"] . "\" style=\"background: red; color: white; width: 100px; height: 20px; cursor: pointer;\">Log Out</button>";
                } else {
                    $style = " style='color: red; font-weight: bold;'";
                    $button = "";
                }
           }
    ?>
	
 
    <?php
        }
    ?>

</table>
<script>
    $(document).ready(function(){
       $("button").click(function(){
           var id=$(this).attr("id");
           var data={id: id, ajax: 1};

           $(document).css("cursor", "wait");

           $.ajax({
               url: '<?php echo $uri; ?>?menu=tbseclogina.php',
               type: 'POST',
               data: data,
               success: function(data){
                   $(document).css("cursor", "default");

                   window.location='<?php echo $uri; ?>?menu=tbseclogina.php';
               }
           })
       });
    });
</script>
</body>
</html>
