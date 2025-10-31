<?php
ini_set('max_execution_time', 0); // to get unlimited php script execution time
ini_set('memory_limit', '-1');
class hris extends dbconn {
	public function __construct()
	{
		$this->initDBO();
	}
 
	public function loadgrpmenuaccessa($user){
		$db = $this->dblocal;
		try
		{  
		  $query="SELECT `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$user'";	
		  $stmt=$db->prepare($query);
		  $stmt->execute();
		  $stat[0] = true;
		  $stat[1] = $stmt->fetchAll(PDO::FETCH_ASSOC);
		  $stat[2] = $stmt->rowCount();
		  return $stat;
		}
		catch(PDOException $ex)
		{
		  $stat[0] = false;
		  $stat[1] = $ex->getMessage();
		  $stat[2] = 0;
		  return $stat;
		}
	}
	
	public function loadtbsecmenulista($statusmenu,$modulename){
		$db = $this->dblocal;
		try
		{  
		  $query="SELECT DISTINCT(`mainmenu`) FROM `tbsecmenulista` WHERE `statusmenu`='$statusmenu' AND `modulename`='$modulename'"; 			 
		  
		  
		  $stmt=$db->prepare($query);
		  $stmt->execute();
		  $stat[0] = true;
		  $stat[1] = $stmt->fetchAll(PDO::FETCH_ASSOC);
		  $stat[2] = $stmt->rowCount();
		  return $stat;
		}
		catch(PDOException $ex)
		{
		  $stat[0] = false;
		  $stat[1] = $ex->getMessage();
		  $stat[2] = 0;
		  return $stat;
		}
	}
	
	public function loadtbsecmenuaccessa($modulename,$mainmenu,$user){
		$db = $this->dblocal;
		try
		{  
		  $query="SELECT DISTINCT(`submenu`), `valuemenu`, `countmenu` FROM `tbsecmenuaccessa` WHERE 
				(`read`='c' OR `read`='che') AND `modulename`='$modulename' AND `mainmenu`='$mainmenu' 
				AND `grpmenuaccessa`='$user' AND `submenu` <> '' ORDER BY `countmenu` ASC";
			// echo $query."<br>";
		  $stmt=$db->prepare($query);
		  $stmt->execute();
		  $stat[0] = true;
		  $stat[1] = $stmt->fetchAll(PDO::FETCH_ASSOC);
		  $stat[2] = $stmt->rowCount();
		  return $stat;
		}
		catch(PDOException $ex)
		{
		  $stat[0] = false;
		  $stat[1] = $ex->getMessage();
		  $stat[2] = 0;
		  return $stat;
		}
	}
	
	public function saveCRUD(){
		$db = $this->dblocal;
		try
		{
		  $sql="insert into HardwareKeicoSF3 (NID,IPAddress,IPPort,Place,Status,Type,Rejected,Password,GroupTerName) VALUES";
		  $sql.="('".$txtnid."','".$txtip."','".$txtport."','".$txtlocation."','1','".$txtstatus."','0','0','".$txtgroup."')";
		  
		  $stmt = $db->prepare($sql);
		  
		  $stmt->execute();
		  $stat[0] = true;
		  $stat[1] = "Save Success!";
		  return $stat;
		}
		catch(PDOException $ex)
		{
		  $stat[0] = false;
		  $stat[1] = $ex->getMessage();
		  return $stat;
		}
	}
	
}

  ?>
