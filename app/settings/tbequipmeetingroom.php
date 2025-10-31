
<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipmeetingroomlist.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Unit";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipmeetingroomlist.php");exit();}


	if($_POST["save"]){
		$meetingname=$_POST['meetingname'];
		$descr=$_POST['descr'];
		$crud=$_POST['crud'];
		save();
	}else{
		$id = getMyCookies("descratts");
		$sqlquery="SELECT * FROM `tbequipmeetingroom` WHERE `idx_data`='$id'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery,MYSQLI_ASSOC)){
			$descr=$data['descr_room'];
			$meetingname=$data['name_room'];
		}
		
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $descr;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $meetingname; global $crud;
	
		if (getMyCookies("descratts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				//edit				
				//addnew
				$query="update tbequipmeetingroom set name_room='".$meetingname."',descr_room='".$descr."',modby='".$keico_username."',moddate='".date('Y-m-d H:i:s')."' where idx_data='".getMyCookies("descratts")."'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script descr='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				//addnew
				$query="INSERT INTO tbequipmeetingroom (name_room,descr_room,createby,createdate) values('".$meetingname."','".$descr."','".$keico_username."','".date('Y-m-d H:i:s')."')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script descr='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		   
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $descr);
				}else{
					Log_User("Update", $hal, getMyCookies("descratts")." => ".$descr);
				}
				
				echo "<script descr='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipmeetingroomlist.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script descr='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	
?>
<html>
<head>
<title>Table -> Unit</title>
<?php echo $grabber; ?>
<script descr="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var descr=frm.descr.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (descr!="" || descr!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{			
			alert('Required is empty..');
			return false;
		}
	}

	$(document).ready(function() {
		$("#fileUpload").on('change', function() {
		//Get count of selected files
		var countFiles = $(this)[0].files.length;
		var imgPath = $(this)[0].value;
		var extn = imgPath.substring(imgPath.lastIndexOf('.') + 1).toLowerCase();
		var image_holder = $("#image-holder");
		
		
		image_holder.empty();//
		if (extn == "gif" || extn == "png" || extn == "jpg" || extn == "jpeg") {
			if (typeof(FileReader) != "undefined") {
			//loop for each file selected for uploaded.
			for (var i = 0; i < countFiles; i++) 
			{
				var reader = new FileReader();
				reader.onload = function(e) {
				
				$("<img />", {
					"height":100,
					"width":200,
					"src": e.target.result,
					"id":"imgupload1",
					"class": "thumb-image"
				}).appendTo(image_holder);
				}
				image_holder.show();
				reader.readAsDataURL($(this)[0].files[i]);
				
				
				
				
			}
			} else {
			alert("This browser does not support FileReader.");
			}//
		} else {
			alert("Pls select only images");
		}
		})
		
	});

	/*$(document).on( "click","#save", function() {
		
		var meetingname=$("#meetingname").val();
		var descr=$("#descr").val();
		//var attach1 = $("#imgupload1").attr('src');
		
		if (meetingname!=''){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}
		
		/*var value = {  
			meetingname:meetingname,
			descr: descr,
			attach1:attach1,
			method : "save_data"
		};

		$.ajax(
		{	
		   "url": "c_equipmeetingroom.php",				
			type: 'POST',
			data: value,
			contentType: false,
			processData: false
		});
	});*/
</script>
</head>

<body>
<p class="title_top_content">Meeting Room</p>
<form method="POST" name="frmTable">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Name Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>      
	  <!--<tr>
		<td width="126" height="27"><strong><span class="asADS">Photo</span></strong></td>
		<td><div id="image-holder"></div>
			<div id="wrapper" ><input id="fileUpload" multiple="multiple" type="file"/> </div>
						
		</td>
	  </tr>-->
	  <tr>
        <td width="126" height="27"><strong><span class="asADS">Name Meeting Room</span></strong></td>
        <td width="786"><input type="text" id="meetingname" name="meetingname" maxlength="100" size="52.5" value="<?php echo $meetingname; ?>"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
	  </tr>

	  <tr>
        <td width="126" height="27"><strong><span class="asADS">Description</span></strong></td>
        <td width="786">			
			<textarea id="descr" name="descr" rows="4" cols="58"><?php echo $descr; ?></textarea><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
		</td>
	  </tr>

      <tr>
        <td height="5" colspan="2"></td>
      </tr>

	  
    </table>
</div>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" id="save" name="save" class="button_add" value="Save" onClick="return tanyasave()">            
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmeetingroomlist.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>

