<?php
include 'includes/connect.php';

	if(isset($_POST['del'])){
		$id =$_POST['id'];
		mysqli_query($con,"delete from `doctors` where id ='$id'");
	}
?>