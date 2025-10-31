<?php
###########################################################
/*
Event Calendar Script
Copyright (C) 2012 StivaSoft ltd. All rights Reserved.


This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see http://www.gnu.org/licenses/gpl-3.0.html.

For further information visit:
http://www.phpjabbers.com/
info@phpjabbers.com

Version:  2.0
Released: 2020-06-12
*/
###########################################################

//Set the Content-Type header to application/json.
header('Content-Type: application/json');

error_reporting(0);
include("config.php");

$sql = "SELECT * FROM ".$SETTINGS["data_table"]." WHERE `user`='".getMyCookies("keico_username")."' AND UNIX_TIMESTAMP(`start`) >=".strtotime($mysqli->real_escape_string($_GET['start']))." AND UNIX_TIMESTAMP(`start`)<=".strtotime($mysqli->real_escape_string($_GET['end']));
$arr = array();
if ($result = $mysqli->query($sql)) {
    $counter = 0;
    while ($row = $result->fetch_assoc()) {
        $arr[$counter]=$row;
        $counter++;
    }

	echo json_encode($arr);
} else {
    printf("Error: %s\n", $mysqli->sqlstate);
    exit;
}

function getMyCookies($name=""){
			
if (isset($name)){
	$name=mychangeChar1(myEncrypt($name));
	if(isset($_COOKIE[$name])){
		$value=myDecrypt($_COOKIE[$name]);
	}else{
		$value="";
	}
}
// echo "Get mycookies ".$name . "=" . $value."<br>";
return $value;
}

function myDecrypt($sData, $sKey='hastings'){			
	$sResult = '';
	$sData   = my_decode_base64($sData);
	for($i=0;$i<strlen($sData);$i++){
		$sChar    = substr($sData, $i, 1);
		$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
		$sChar    = chr(ord($sChar) - ord($sKeyChar));
		$sResult .= $sChar;
	}
	return $sResult;
}

function mychangeChar1($value){
	if(!empty($value)){
		$value=str_replace("=", "__equ", $value);
		$value=str_replace(",", "__com", $value);
		$value=str_replace(";", "__ttkk", $value);
		$value=str_replace("\n", "__brk", $value);
		$value=str_replace("\r", "__nln", $value);
		$value=str_replace("\t", "__tab", $value);
		$value=str_replace("\013", "__13", $value);
		$value=str_replace("\014", "__14", $value);
	}
	
	return $value;
}
function myEncrypt($sData, $sKey='hastings'){
	$sResult = '';
	for($i=0;$i<strlen($sData);$i++){
		$sChar    = substr($sData, $i, 1);
		$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
		$sChar    = chr(ord($sChar) + ord($sKeyChar));
		$sResult .= $sChar;
	}
	return my_encode_base64($sResult);
}

function my_encode_base64($sData){
	$sBase64 = base64_encode($sData);
	return strtr($sBase64, '+/', '-_');
}

function my_decode_base64($sData){
	$sBase64 = strtr($sData, '-_', '+/');
	return base64_decode($sBase64);
}
?>