<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
	session_start();
	include "../common/function/function.php";
	include "function_cookies.php";
	
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	$username=getMyCookies("keico_username");
	
	$fnd=stristr($_SESSION["emplisttra_".$username], $_GET["empid"]);
	$i=0;
	if(empty($fnd)){
		if($_GET["action"]=="add"){
			if(!empty($_SESSION["emplisttra_".$username])){
				$_SESSION["emplisttra_".$username].=",";		
			}
			$_SESSION["emplisttra_".$username].=$_GET["empid"];
			
			if(!isset($ttl[1])){
				$ttl[1]="";
			}
			
		}
		
		$lists=@explode(",", $_SESSION["emplisttra_".$username]);
	}else{
		if($_GET["action"]=="remove"){
			if(!empty($_SESSION["emplisttra_".$username])){
				$lists=@explode(",", $_SESSION["emplisttra_".$username]);
			
				if(!isset($list)){
					$list="";
				}
				
				for($i=0;$i<count($lists);$i++){
					if(!empty($lists[$i])){
						if($_GET["empid"] != $lists[$i]){
							if(!empty($list)){$list.=",";} 
							
							
							if(!isset($lists[$i])){
								$lists[$i]="";
							}
							
							$list.=$lists[$i];
						}
					}
				}
				$_SESSION["emplisttra_".$username]=$list;
				
			}
		}
		
		$lists=@explode(",", $_SESSION["emplisttra_".$username]);
		
	}
?>
<table width="700" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3" style="font-family:Verdana, Geneva, sans-serif; font-size:12px; background:#CCC; border:1;">
    <td width="111" height="25"><strong>Employee ID</strong></td>
    <td width="195"><strong>Name</strong></td>
    <td width="173"><strong>Department</strong></td>
    <td width="241"><strong>Position</strong></td>
    <td width="24">&nbsp;</td>
  </tr>
  <?php
  	if(!empty($_SESSION["emplisttra_".$username])){
		for($i=0;$i<count($lists);$i++){
			if(!isset($lists4[$i])){
				$lists4[$i]="";
			}
			$s1[$i]=$lists[$i];
			
			$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
			
			
				

			if(!isset($ttl[1])){
				$ttl[1]="";
			}
			
			IF(!isset($s2[$i])){
				$s2[$i]="";
			}
			
			$s2[$i]=$r['firstname']." ".$r["midname"]." ".$r['lastname'];
			
			if(empty($s3[$i])){ 
				$pos=@explode(",", $r['deptid']); 
				$s3[$i]=$pos[1];
			}
			$ttl=@explode(",", $r['positionid']);
			$s4[$i]=$ttl[1];	
			
		
		}
				
		for($i=0;$i<count($lists);$i++){
  ?>
  <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
    <td height="25"><input name="s1<?php echo $i;?>" type="text" id="s1<?php echo $i;?>" style="font-size:11px; background:#FFF; width:100%; border:0;" size="18" readonly="readonly" value="<?php echo $s1[$i];?>"></td>
    <td><input name="s2<?php echo $i;?>" type="text" id="s2<?php echo $i;?>" style="font-size:11px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $s2[$i];?>"></td>
    <td><input name="s3<?php echo $i;?>" type="text" id="s3<?php echo $i;?>" style="font-size:11px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $s3[$i];?>"></td>
    <td><input name="s4<?php echo $i;?>" type="text" id="s4<?php echo $i;?>" style="font-size:11px; background:#FFF; width:100%; border:0;" size="30" readonly="readonly" value="<?php echo $s4[$i];?>"></td>
    <td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
  </tr>
  <?php		  			
	 	}
	}
  ?>
</table>
  <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>" />
