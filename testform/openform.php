<?php 
	include "header.php";
	include "menu.php";
?> 

<div class="app-main__outer">
	<div class="app-main__inner">
		<div class="main-card mb-3 card">
			<div class="card-body">
				<h5 class="card-title"><?php echo $_GET['menulist'];?></h5>
		
	
   
	
<?php 
	// echo "../".$_GET['menulist'];
	 include "../organization?menu=TBTLISTCOMPANYA.PHP"; ?>
	
	
			</div>
		</div>
	
<?php 	
	include "footer.php";
?>    

<script> 
	function myFunction(url) { 
		alert('masuk');
		window.open(url,'self'); 
	} 
</script> 