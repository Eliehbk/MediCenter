<?php
include 'includes/connect.php';

	if(isset($_POST['del'])){
		$id =$_POST['id'];
		mysqli_query($con,"DELETE FROM `appointments` where id ='$id'");
	}
?>